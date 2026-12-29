<?php
namespace App\Controllers\Admin;

class DtdcPincode extends MasterController
{
    private $fields = ['origin_city', 'pincode', 'city', 'state', 'zone'];
    private $headers = ['ORIGIN CITY', 'DEST. PINCODE', 'DEST. CITY', 'DEST. STATE', 'ZONE'];

    protected function hasMasterPermission(): bool
    {
        $permissions = session()->get('admin_permission') ?? [];
        $write = in_array(service('router')->methodName(),['save','delete','import'],true);
        return in_array('View Pincode',$permissions,true) && (!$write || in_array('Add Pincode',$permissions,true));
    }
    private function message($text, $success = false)
    {
        session()->setFlashdata('error', $text);
        session()->setFlashdata('error_class', $success ? 'alert-success' : 'alert-danger');
    }

    private function normalize($input)
    {
        $data = [];
        foreach ($this->fields as $field) {
            $value = isset($input[$field]) && is_scalar($input[$field]) ? trim((string)$input[$field]) : '';
            if ($field !== 'pincode') $value = strtoupper($value);
            if ($value === '' || strlen($value) > 100) return false;
            $data[$field] = $value;
        }
        return preg_match('/^[0-9]{6}$/D', $data['pincode']) ? $data : false;
    }

    public function index($offset = 0)
    {
        $search = $this->request->getGet('pincode');
        $search = is_string($search) ? trim($search) : '';
        $condition = $search !== '' ? ['pincode'=>$search] : [];
        $offset = max(0, (int)$offset);
        $this->masterPagination([
            'base_url'=>site_url('admin/DtdcPincode/index'),
            'total_rows'=>$this->db->where($condition)->count_all_results('dtdc_pincode'),
            'per_page'=>10, 'uri_segment'=>4, 'query'=>['pincode'=>$search]
        ]);
        $edit = null;
        if ($this->request->getGet('edit') && in_array('Add Pincode', $GLOBALS['permission'])) {
            $edit = $this->db->get_where('dtdc_pincode', ['id'=>(int)$this->request->getGet('edit')])->getRow();
        }
        $data = [
            'rows'=>$this->db->where($condition)->order_by('id', 'DESC')->limit(10, $offset)->get('dtdc_pincode')->getResult(),
            'search'=>$search, 'count'=>$offset, 'edit'=>$edit,
            'links'=>$this->masterLinks(),
            'can_write'=>in_array('Add Pincode', $GLOBALS['permission'])
        ];
        $this->masterView('admin/header', ['page_title'=>'DTDC Pincodes']);
        $this->masterView('admin/dtdc_pincode', $data);
        return $this->masterView('admin/footer');
    }

    public function save()
    {
        if (strtolower($this->request->getMethod()) !== 'post') { return $this->response->setStatusCode(405)->setBody('Method not allowed'); }
        $id = (int)$this->masterPost('id');
        $data = $this->normalize((array)$this->masterPost());
        $old = $id ? $this->db->get_where('dtdc_pincode', ['id'=>$id])->getRow() : null;
        if (!$data || ($id && !$old)) {
            $this->message('Enter all five fields and a valid six-digit destination pincode.');
        } else {
            $duplicate = $this->db->where(['origin_city'=>$data['origin_city'], 'pincode'=>$data['pincode']])->where('id !=', $id)->count_all_results('dtdc_pincode');
            if ($duplicate) {
                $this->message('This origin city and destination pincode already exist. Edit the existing record or import to update it.');
            } else {
                $ok = $id ? $this->db->where('id', $id)->update('dtdc_pincode', $data) : $this->db->insert('dtdc_pincode', $data);
                if ($ok) {
                    $recordId = $id ?: $this->db->insert_id();
                    $this->activitylogger->log('DTDC Pincode', $id ? 'UPDATE' : 'INSERT', $recordId, $old, $data);
                }
                $this->message($ok ? 'DTDC pincode saved successfully.' : 'Unable to save DTDC pincode.', (bool)$ok);
            }
        }
        return $this->masterRedirect('admin/DtdcPincode');
    }

    public function delete()
    {
        if (strtolower($this->request->getMethod()) !== 'post') { return $this->response->setStatusCode(405)->setBody('Method not allowed'); }
        $id = (int)$this->masterPost('id');
        $old = $this->db->get_where('dtdc_pincode', ['id'=>$id])->getRow();
        $ok = $old && $this->db->delete('dtdc_pincode', ['id'=>$id]);
        if ($ok) $this->activitylogger->log('DTDC Pincode', 'DELETE', $id, $old, null);
        $this->message($ok ? 'DTDC pincode deleted.' : 'Record not found or could not be deleted.', (bool)$ok);
        return $this->masterRedirect('admin/DtdcPincode');
    }

    public function import()
    {
        if (strtolower($this->request->getMethod()) !== 'post') { return $this->response->setStatusCode(405)->setBody('Method not allowed'); }
        $file = $this->masterCsvUpload();
        if (!$file) {
            $this->message('Upload a CSV file using the sample format.');
            return $this->masterRedirect('admin/DtdcPincode');
        }
        $stream = fopen($file->getTempName(), 'r');
        if (!$stream) {
            $this->message('Unable to read CSV file.');
            return $this->masterRedirect('admin/DtdcPincode');
        }
        $header = fgetcsv($stream,0,',','"','');
        if (is_array($header)) {
            $header = array_map(function ($value) { return strtoupper(trim(preg_replace('/^\xEF\xBB\xBF/', '', $value))); }, $header);
        }
        if ($header !== $this->headers) {
            fclose($stream);
            $this->message('CSV headers must be: '.implode(', ', $this->headers));
            return $this->masterRedirect('admin/DtdcPincode');
        }
        $inserted = $updated = $skipped = 0;
        while (($row = fgetcsv($stream,0,',','"','')) !== false) {
            if ($row === [null]) continue;
            if (count($row) !== 5 || !($data = $this->normalize(array_combine($this->fields, $row)))) { $skipped++; continue; }
            $old = $this->db->get_where('dtdc_pincode', ['origin_city'=>$data['origin_city'], 'pincode'=>$data['pincode']])->getRow();
            $ok = $old ? $this->db->where('id', $old->id)->update('dtdc_pincode', $data) : $this->db->insert('dtdc_pincode', $data);
            if (!$ok) { $skipped++; continue; }
            $id = $old ? $old->id : $this->db->insert_id();
            $this->activitylogger->log('DTDC Pincode', $old ? 'UPDATE WHILE IMPORT' : 'INSERT WHILE IMPORT', $id, $old, $data);
            if ($old) $updated++; else $inserted++;
        }
        fclose($stream);
        $this->message("Import finished. Inserted: $inserted | Updated: $updated | Skipped invalid rows: $skipped", ($inserted + $updated) > 0);
        return $this->masterRedirect('admin/DtdcPincode');
    }

    public function export($sample = '')
    {
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, $this->headers);
        if ($sample === 'sample') {
            fputcsv($stream, ['DELHI', '110001', 'DELHI', 'DELHI', 'WITHIN CITY']);
        } else {
            $query = $this->db->select(implode(',', $this->fields))->order_by('id', 'ASC')->get('dtdc_pincode');
            while ($row = $query->getUnbufferedRow('array')) {
                $values = [];
                foreach ($this->fields as $field) {
                    $value = $row[$field];
                    $values[] = preg_match('/^[=+@\-\t\r]/', $value) ? "'".$value : $value;
                }
                fputcsv($stream, $values);
            }
        }
        return $this->masterCsvResponse($stream,($sample === 'sample' ? 'DTDC_Pincode_Sample' : 'DTDC_Pincodes_'.date('Ymd_His')).'.csv');
    }
}
