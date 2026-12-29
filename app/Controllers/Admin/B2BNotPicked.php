<?php

namespace App\Controllers\Admin;

use Config\Database;
use RuntimeException;
use Throwable;

class B2BNotPicked extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        return in_array('Tech', session()->get('admin_permission') ?? [], true);
    }

    public function index()
    {
        $this->masterView('admin/header', ['page_title'=>'Not Picked']);
        $this->masterView('admin/not_picked');
        return $this->masterView('admin/footer');
    }

    public function lr_search()
    {
        $term = trim((string) $this->request->getGet('q'));
        $page = max(1, (int) $this->request->getGet('page'));
        $builder = Database::connect()->table('order_waybills')
            ->select('lrnum, MAX(id) AS latest_id', false)
            ->where('awb_status', 'Manifested')
            ->groupStart()->like('panel', 'DTDC')->orLike('panel', 'Bluedart')
            ->orLike('panel', 'Delhivery')->groupEnd();
        if ($term !== '') {
            $builder->like('lrnum', $term, 'after');
        }
        $rows = $builder->groupBy('lrnum')->orderBy('latest_id', 'DESC')
            ->limit(31, ($page - 1) * 30)->get()->getResult();
        $results = [];
        foreach (array_slice($rows, 0, 30) as $row) {
            $results[] = ['id'=>(string)$row->lrnum, 'text'=>(string)$row->lrnum];
        }
        return $this->response->setJSON(['results'=>$results, 'pagination'=>['more'=>count($rows)>30]]);
    }

    public function update_notpicked()
    {
        $numbers = array_filter((array)$this->masterPost('lrnum'), 'is_scalar');
        $numbers = array_values(array_unique(array_filter(array_map('trim', $numbers), 'strlen')));
        $updated = 0;
        $skipped = 0;
        $failed = 0;
        foreach ($numbers as $lr) {
            try {
                if ($this->markNotPicked($lr)) {
                    $updated++;
                } else {
                    $skipped++;
                }
            } catch (Throwable $exception) {
                $failed++;
                log_message('error', 'Not Picked update failed for LR {lr}: {error}', ['lr'=>$lr, 'error'=>$exception->getMessage()]);
            }
        }
        $message = $numbers ? "$updated LR(s) updated successfully." : 'Select at least one LR number.';
        if ($skipped) {
            $message .= " $skipped LR(s) are missing or no longer eligible.";
        }
        if ($failed) {
            $message .= " $failed LR(s) could not be updated.";
        }
        session()->setFlashdata([
            'error'=>$message,
            'error_class'=>$updated && !$skipped && !$failed ? 'alert-success' : 'alert-danger',
        ]);
        return $this->masterRedirect('admin/order/not_picked');
    }

    private function markNotPicked(string $lr): bool
    {
        $db = Database::connect();
        $db->transBegin();
        try {
            $order = $db->query('SELECT id, order_id, login_id, lastpay, awb_status, panel FROM order_waybills WHERE lrnum = ? ORDER BY id DESC LIMIT 1 FOR UPDATE', [$lr])->getRow();
            if (!$order || $order->awb_status !== 'Manifested' || !preg_match('/DTDC|Bluedart|Delhivery/i', $order->panel)) {
                $db->transRollback();
                return false;
            }
            if (!$db->table('order_waybills')->where('id', $order->id)->update([
                'awb_status'=>'Not Picked', 'remark'=>'Package not picked', 'statusDate'=>date('d-m-Y'),
            ])) {
                throw new RuntimeException('Shipment update failed.');
            }
            $reason = 'Refund For Order Cancellation LR No : '.$lr;
            if (!empty($order->lastpay) && !$db->table('wallet')->where('reason', $reason)->countAllResults()) {
                if (!$db->table('wallet')->insert([
                    'login_id'=>$order->login_id,
                    'order_id'=>$order->order_id,
                    'amount'=>$order->lastpay,
                    'reason'=>$reason,
                    'date'=>date('Y-m-d H:i:s'),
                    'status'=>'Confirm',
                    'add_by'=>session()->get('admin_user')->userName,
                ])) {
                    throw new RuntimeException('Refund could not be saved.');
                }
            }
            if (!$db->transStatus() || !$db->transCommit()) {
                throw new RuntimeException('Not Picked transaction failed.');
            }
            return true;
        } catch (Throwable $exception) {
            $db->transRollback();
            $db->resetTransStatus();
            throw $exception;
        }
    }
}
