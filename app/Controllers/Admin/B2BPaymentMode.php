<?php

namespace App\Controllers\Admin;

use Config\Database;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class B2BPaymentMode extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        return in_array('Payment Mode',session()->get('admin_permission')??[],true);
    }

    public function index()
    {
        $this->masterView('admin/header',['page_title'=>'Change Payment Mode']);
        $this->masterView('admin/payment_mode');
        return $this->masterView('admin/footer');
    }

    public function change_payment()
    {
        try {
            $this->applyPaymentModeChange($this->masterPost('lr'),$this->masterPost('d_mode'),$this->masterPost('amount'));
            session()->setFlashdata(['error'=>'Payment mode updated successfully.','error_class'=>'alert-success']);
        } catch (InvalidArgumentException $e) {
            session()->setFlashdata(['error'=>$e->getMessage(),'error_class'=>'alert-danger']);
        } catch (Throwable $e) {
            log_message('error','B2B payment mode update failed.');
            session()->setFlashdata(['error'=>'Payment update failed; no changes were saved.','error_class'=>'alert-danger']);
        }
        return $this->masterRedirect('admin/order/payment_mode');
    }

    public function import_mode()
    {
        $file=$this->masterCsvUpload();
        $updated=0;
        $errors=[];
        if ($file && ($handle=fopen($file->getTempName(),'r'))) {
            fgetcsv($handle,0,',','"','');
            $line=1;
            while (($row=fgetcsv($handle,0,',','"',''))!==false) {
                $line++;
                if (!array_filter($row,static fn($cell)=>trim((string)$cell)!=='')) continue;
                try {
                    $this->applyPaymentModeChange($row[0]??'',$row[1]??'',$row[2]??0,true);
                    $updated++;
                } catch (InvalidArgumentException $e) {
                    $errors[]='Row '.$line.': '.$e->getMessage();
                } catch (Throwable $e) {
                    log_message('error','B2B payment mode CSV row update failed.');
                    $errors[]='Row '.$line.': Payment update failed.';
                }
            }
            fclose($handle);
        } else {
            $errors[]='Please upload a valid CSV file.';
        }
        session()->setFlashdata([
            'error'=>'Updated: '.$updated.'. Failed: '.count($errors).'. '.implode(' ',array_slice($errors,0,10)),
            'error_class'=>$errors?'alert-danger':'alert-success',
        ]);
        return $this->masterRedirect('admin/order/payment_mode');
    }

    private function applyPaymentModeChange($lr, $mode, $amount, bool $isImport=false): void
    {
        if (!is_scalar($lr) || !is_scalar($mode)) throw new InvalidArgumentException('Provide an LR and Prepaid or COD payment mode.');
        $lr=trim((string)$lr);
        $mode=strcasecmp(trim((string)$mode),'COD')===0?'CoD':trim((string)$mode);
        if ($lr==='' || !in_array($mode,['Prepaid','CoD'],true)) throw new InvalidArgumentException('Provide an LR and Prepaid or COD payment mode.');
        if ($mode==='CoD' && (!is_numeric($amount) || !is_finite((float)$amount) || (float)$amount <= 0)) {
            throw new InvalidArgumentException('Enter a valid positive COD collection amount.');
        }

        $db=Database::connect();
        $db->transBegin();
        try {
            $order=$db->query('SELECT * FROM order_waybills WHERE lrnum = ? FOR UPDATE',[$lr])->getRow();
            if (!$order || $order->status!=='Complete' || in_array($order->awb_status,['Not Picked','Delivered','RTO','LOST'],true)) {
                throw new InvalidArgumentException('Order is missing or its status does not allow a payment change.');
            }
            if ($db->table('b2b_billing')->like('lr',$lr)->countAllResults()>0) {
                throw new InvalidArgumentException('Payment mode cannot be changed for a billed order.');
            }
            if ($order->topay==='Yes' || $order->ftopay==='Yes') throw new InvalidArgumentException('To-Pay orders require settlement review before conversion.');
            $customer=$db->query('SELECT id, wallet, gstpercentage, gstpre FROM registration WHERE id = ? FOR UPDATE',[$order->login_id])->getRow();
            if (!$customer) throw new InvalidArgumentException('Customer was not found.');

            $subtotal=0;
            foreach (['freight','fsc','rov','oda','docket','fm','abc','green','handling','lm'] as $field) {
                $subtotal+=(float)($order->$field??0);
            }
            $subtotal-=(float)($order->discount??0);
            $cod=$mode==='CoD'?(float)($order->cod??0):0;
            $total=$subtotal+$cod;
            $taxable=$isImport?$customer->gstpre!=='No':!empty($order->gst);
            $gst=$taxable?round($total*(float)$customer->gstpercentage/100,2):0;
            $grand=round($total+$gst,2);
            $actor=session()->get('admin_user')->userName;
            $post=[
                'd_mode'=>$mode,'amount'=>$mode==='CoD'?round((float)$amount,2):0,
                'cod'=>$cod,'gst'=>$gst,'total'=>$grand,'lastpay'=>$grand,
                'topay'=>'','ftopay'=>'','profit'=>0,
                'instruction'=>$order->d_mode.' To '.$mode.' by '.$actor.'-'.date('d-m-Y'),
            ];

            if (in_array($customer->wallet,['Prepaid','Postpaid'],true)) {
                $entries=$db->table('wallet')->select('amount,reason')->where('login_id',$order->login_id)->where('status','Confirm')
                    ->groupStart()->where('transaction',$lr)->orWhereIn('reason',[
                        'Debit For Order Creation LR No : '.$lr,
                        'Debit For Payment Mode Change LR No : '.$lr,
                        'Refund For Payment Mode Change LR No : '.$lr,
                    ])->groupEnd()->get()->getResult();
                $netWallet=0;
                foreach ($entries as $entry) $netWallet+=(float)$entry->amount;
                $delta=round($grand+$netWallet,2);
                if ($delta!=0) {
                    $reason=empty($entries)&&$delta>0?'Debit For Order Creation LR No : '.$lr:($delta>0?'Debit':'Refund').' For Payment Mode Change LR No : '.$lr;
                    $db->table('wallet')->insert([
                        'login_id'=>$order->login_id,'status'=>'Confirm','transaction'=>$lr,
                        'amount'=>-$delta,'reason'=>$reason,'add_by'=>$actor,'date'=>date('Y-m-d H:i:s'),
                    ]);
                }
            }

            $db->table('order_waybills')->where('id',$order->id)->update($post);
            $db->table('mode_change')->insert(['lr'=>$lr,'date'=>date('d-m-Y'),'add_by'=>$actor,'mode'=>$order->d_mode.' To '.$mode,'type'=>'B2B']);
            if (!$db->transStatus() || !$db->transCommit()) throw new RuntimeException('Payment update failed; no changes were saved.');
        } catch (Throwable $e) {
            $db->transRollback();
            $db->resetTransStatus();
            throw $e;
        }
    }
}