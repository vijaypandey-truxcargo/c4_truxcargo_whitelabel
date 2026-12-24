<?php
include 'Secure.php';

class DtdcPincode extends Secure
{
    private $fields = ['origin_city', 'pincode', 'city', 'state', 'zone'];
    private $headers = ['ORIGIN CITY', 'DEST. PINCODE', 'DEST. CITY', 'DEST. STATE', 'ZONE'];

    private function allowed($write = false)
    {
        if (!in_array('View Pincode', $GLOBALS['permission']) ||
            ($write && !in_array('Add Pincode', $GLOBALS['permission']))) {
            redirect('admin/login/dashboard');
            return false;
        }
        return true;
    }

    private function message($text, $success = false)
    {
        $this->session->set_flashdata('error', $text);
        $this->session->set_flashdata('error_class', $success ? 'alert-success' : 'alert-danger');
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
        if (!$this->allowed()) return;
        $search = $this->input->get('pincode');
        $search = is_string($search) ? trim($search) : '';
        $condition = $search !== '' ? ['pincode'=>$search] : [];
        $offset = max(0, (int)$offset);
        $this->pagination->initialize([
            'base_url'=>base_url('admin/DtdcPincode/index'),
            'total_rows'=>$this->db->where($condition)->count_all_results('dtdc_pincode'),
            'per_page'=>10, 'uri_segment'=>4, 'reuse_query_string'=>true
        ]);
        $edit = null;
        if ($this->input->get('edit') && in_array('Add Pincode', $GLOBALS['permission'])) {
            $edit = $this->db->get_where('dtdc_pincode', ['id'=>(int)$this->input->get('edit')])->row();
        }
        $data = [
            'rows'=>$this->db->where($condition)->order_by('id', 'DESC')->limit(10, $offset)->get('dtdc_pincode')->result(),
            'search'=>$search, 'count'=>$offset, 'edit'=>$edit,
            'links'=>$this->pagination->create_links(),
            'can_write'=>in_array('Add Pincode', $GLOBALS['permission'])
        ];
        $this->load->view('admin/header', ['page_title'=>'DTDC Pincodes']);
        $this->load->view('admin/dtdc_pincode', $data);
        $this->load->view('admin/footer');
    }

    public function save()
    {
        if (!$this->allowed(true)) return;
        if ($this->input->method() !== 'post') { show_error('Method not allowed', 405); return; }
        $id = (int)$this->input->post('id');
        $data = $this->normalize((array)$this->input->post());
        $old = $id ? $this->db->get_where('dtdc_pincode', ['id'=>$id])->row() : null;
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
        redirect('admin/DtdcPincode');
    }

    public function delete()
    {
        if (!$this->allowed(true)) return;
        if ($this->input->method() !== 'post') { show_error('Method not allowed', 405); return; }
        $id = (int)$this->input->post('id');
        $old = $this->db->get_where('dtdc_pincode', ['id'=>$id])->row();
        $ok = $old && $this->db->delete('dtdc_pincode', ['id'=>$id]);
        if ($ok) $this->activitylogger->log('DTDC Pincode', 'DELETE', $id, $old, null);
        $this->message($ok ? 'DTDC pincode deleted.' : 'Record not found or could not be deleted.', (bool)$ok);
        redirect('admin/DtdcPincode');
    }

    public function import()
    {
        if (!$this->allowed(true)) return;
        if ($this->input->method() !== 'post') { show_error('Method not allowed', 405); return; }
        $file = isset($_FILES['file']) ? $_FILES['file'] : [];
        if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK ||
            strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'csv' || !is_uploaded_file($file['tmp_name'])) {
            $this->message('Upload a CSV file using the sample format.');
            redirect('admin/DtdcPincode'); return;
        }
        $stream = fopen($file['tmp_name'], 'r');
        $header = fgetcsv($stream);
        if (is_array($header)) {
            $header = array_map(function ($value) { return strtoupper(trim(preg_replace('/^\xEF\xBB\xBF/', '', $value))); }, $header);
        }
        if ($header !== $this->headers) {
            fclose($stream);
            $this->message('CSV headers must be: '.implode(', ', $this->headers));
            redirect('admin/DtdcPincode'); return;
        }
        $inserted = $updated = $skipped = 0;
        while (($row = fgetcsv($stream)) !== false) {
            if ($row === [null]) continue;
            if (count($row) !== 5 || !($data = $this->normalize(array_combine($this->fields, $row)))) { $skipped++; continue; }
            $old = $this->db->get_where('dtdc_pincode', ['origin_city'=>$data['origin_city'], 'pincode'=>$data['pincode']])->row();
            $ok = $old ? $this->db->where('id', $old->id)->update('dtdc_pincode', $data) : $this->db->insert('dtdc_pincode', $data);
            if (!$ok) { $skipped++; continue; }
            $id = $old ? $old->id : $this->db->insert_id();
            $this->activitylogger->log('DTDC Pincode', $old ? 'UPDATE WHILE IMPORT' : 'INSERT WHILE IMPORT', $id, $old, $data);
            if ($old) $updated++; else $inserted++;
        }
        fclose($stream);
        $this->message("Import finished. Inserted: $inserted | Updated: $updated | Skipped invalid rows: $skipped", ($inserted + $updated) > 0);
        redirect('admin/DtdcPincode');
    }

    public function export($sample = '')
    {
        if (!$this->allowed()) return;
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="'.($sample === 'sample' ? 'DTDC_Pincode_Sample' : 'DTDC_Pincodes_'.date('Ymd_His')).'.csv"');
        $stream = fopen('php://output', 'w');
        fputcsv($stream, $this->headers);
        if ($sample === 'sample') {
            fputcsv($stream, ['DELHI', '110001', 'DELHI', 'DELHI', 'WITHIN CITY']);
        } else {
            $query = $this->db->select(implode(',', $this->fields))->order_by('id', 'ASC')->get('dtdc_pincode');
            while ($row = $query->unbuffered_row('array')) {
                $values = [];
                foreach ($this->fields as $field) {
                    $value = $row[$field];
                    $values[] = preg_match('/^[=+@\-\t\r]/', $value) ? "'".$value : $value;
                }
                fputcsv($stream, $values);
            }
        }
        fclose($stream);
    }
}
