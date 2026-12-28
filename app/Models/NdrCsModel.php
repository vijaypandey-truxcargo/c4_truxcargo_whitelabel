<?php
namespace App\Models;

use Config\Database;

class NdrCsModel
{
    private \CodeIgniter\Database\BaseConnection $db;
    public function __construct() { $this->db = Database::connect(); }
    private function source()
    {
        return " FROM tracking_exception_report t
            JOIN (SELECT login_id, awb_no, MAX(id) AS id FROM tracking_exception_report
                  WHERE entry_type = 'NDR' GROUP BY login_id, awb_no) latest ON latest.id = t.id
            JOIN registration r ON r.id = t.login_id
            LEFT JOIN users cs ON cs.id = r.cs_person
            LEFT JOIN order_waybills shipment ON shipment.lrnum = CONVERT(t.awb_no USING utf8) COLLATE utf8_general_ci AND shipment.login_id = t.login_id
            LEFT JOIN service s ON s.id = shipment.service_id
            WHERE NOT EXISTS (SELECT 1 FROM order_waybills o
                WHERE o.lrnum = CONVERT(t.awb_no USING utf8) COLLATE utf8_general_ci
                  AND o.login_id = t.login_id AND o.awb_status = 'Delivered')";
    }

    private function state()
    {
        return "CASE WHEN LOWER(TRIM(t.status)) IN ('close','closed') THEN 'Closed'
            WHEN LOWER(TRIM(t.status)) = 'pending' THEN 'Pending' ELSE 'Open' END";
    }

    public function summary($restrictedCs = null)
    {
        $where = $restrictedCs === null ? '' : ' AND r.cs_person = '.(int)$restrictedCs;
        return $this->db->query("SELECT COALESCE(r.cs_person,0) AS cs_id,
            COALESCE(cs.userName,'Unassigned') AS cs_name, COUNT(*) AS assigned,
            SUM(".$this->state()." = 'Open') AS open_count,
            SUM(".$this->state()." = 'Pending') AS pending_count,
            SUM(".$this->state()." = 'Closed') AS closed_count"
            .$this->source().$where.' GROUP BY COALESCE(r.cs_person,0), cs.userName ORDER BY cs_name')->getResult();
    }

    public function lr_list($csId, $state, $offset, $limit = 20, array $filters = [])
    {
        $where = ' AND COALESCE(r.cs_person,0) = '.(int)$csId;
        if (in_array($state, ['Open','Pending','Closed'], true)) $where .= ' AND '.$this->state().' = '.$this->db->escape($state);
        foreach (['lr'=>'t.awb_no', 'service'=>'s.name', 'customer'=>"CONCAT_WS(' ', r.first, r.last, r.code, t.customer_name)"] as $key=>$column) {
            $value = trim((string)($filters[$key] ?? ''));
            if ($value !== '') {
                $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $value).'%';
                $where .= ' AND '.$column.' LIKE '.$this->db->escape($pattern)." ESCAPE '!'";
            }
        }
        $total = $this->db->query('SELECT COUNT(*) AS total'.$this->source().$where)->getRow()->total;
        $rows = $this->db->query("SELECT t.*, r.code AS customer_code, s.name AS service_name, ".$this->state().' AS request_status'
            .$this->source().$where." ORDER BY COALESCE(STR_TO_DATE(t.event_datetime, '%d/%m/%Y %h:%i %p'), STR_TO_DATE(t.created_date, '%Y-%m-%d %H:%i:%s')) ASC, t.id ASC LIMIT "
            .max(0,(int)$offset).','.max(1,(int)$limit))->getResult();
        return ['rows'=>$rows, 'total'=>(int)$total];
    }
}
