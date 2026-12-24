<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Appointment_csv
{
    public function columns(){ return ['lrn','date','start_time','end_time','appointment_id','po_number','asn','po_expiry_date','remark']; }

    public function normalize(array $row)
    {
        foreach($this->columns() as $key){
            if(!isset($row[$key]) || !is_scalar($row[$key])) throw new RuntimeException('Missing CSV field: '.$key);
            $row[$key]=trim((string)$row[$key]);
            if(strlen($row[$key])>2000 || !preg_match('//u',$row[$key]) || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F]/',$row[$key])) throw new RuntimeException('Invalid CSV field: '.$key);
        }
        require_once __DIR__.'/Delhivery_appointment.php';
        $appointment=(object)['lrnum'=>$row['lrn'],'date'=>$row['date'],'start'=>strtoupper($row['start_time']),'end'=>strtoupper($row['end_time']),'aid'=>$row['appointment_id'],'po'=>$row['po_number']];
        $payload=(new Delhivery_appointment())->payload($appointment,$row['po_expiry_date']);
        $row['date']=DateTimeImmutable::createFromFormat('!d/m/Y',$payload['date'])->format('Y-m-d');
        $row['po_expiry_date']=DateTimeImmutable::createFromFormat('!d/m/Y',$payload['po_expiry_date'])->format('Y-m-d');
        $row['start_time']=$appointment->start; $row['end_time']=$appointment->end;
        return $row;
    }
    public function read(array $file)
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Select a CSV file to upload.');
        }
        if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'csv' || filesize($file['tmp_name']) > 262144) {
            throw new RuntimeException('Upload a CSV file up to 256 KB.');
        }
        $stream = fopen($file['tmp_name'], 'r');
        if (!$stream) throw new RuntimeException('CSV could not be read.');
        try { return $this->parse($stream); } finally { fclose($stream); }
    }

    public function parse($stream)
    {
        $header = fgetcsv($stream);
        if (!$header) throw new RuntimeException('CSV is empty.');
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $header = array_map('trim', $header);
        if ($header !== $this->columns()) throw new RuntimeException('Use the latest sample CSV columns: '.implode(', ',$this->columns()).'.');
        $rows = []; $seen = []; $line = 1;
        while (($values = fgetcsv($stream)) !== false) {
            $line++;
            if ($values === [null] || !array_filter($values, function($v){return trim((string)$v)!=='';})) continue;
            if (count($rows) >= 25) throw new RuntimeException('Upload at most 25 appointments per CSV.');
            if (count($values) !== count($header)) throw new RuntimeException('CSV row '.$line.' must contain nine columns. Quote PO numbers or remarks that contain commas.');
            $values = array_map('trim', $values);
            try { $row=$this->normalize(array_combine($header,$values)); }
            catch(RuntimeException $exception){ throw new RuntimeException('CSV row '.$line.': '.$exception->getMessage()); }
            if(isset($seen[$row['lrn']])) throw new RuntimeException('Duplicate LR number at row '.$line.'.');
            $seen[$row['lrn']] = true;
            $rows[] = $row;
        }
        if (!$rows) throw new RuntimeException('CSV has no appointment rows.');
        return $rows;
    }
}
