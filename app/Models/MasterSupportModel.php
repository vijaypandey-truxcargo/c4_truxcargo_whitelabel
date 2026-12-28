<?php

namespace App\Models;

class MasterSupportModel extends SupportModel
{
    public function select_rows($table, $col, $order = 'ASC', $condition = [])
    {
        return parent::select_rows($table, $col, $order, $condition);
    }

    public function inner_join($table1, $table2, $columns, $join, $condition = [])
    {
        return $this->db->table($table1)->select($columns)->join($table2, $join)
            ->where($condition)->get()->getResult();
    }

    public function select_rows_where($table, $select = '*', $order = 'ASC', $where = [], $limit = '', $whereIn = [])
    {
        $builder = $this->db->table($table)->select($select)->where($where)->orderBy('id', $order);
        if ($whereIn) {
            $builder->whereIn('id', $whereIn);
        }
        if ($limit) {
            $builder->limit((int) $limit);
        }
        return $builder->get()->getResult();
    }

    public function getRateModifiers($limit, $start, $condition)
    {
        return $this->db->table('rate_modifier')->select('rate_modifier.*, charge.name')
            ->join('charge', 'charge.id = rate_modifier.charge_id', 'left')->where($condition, null, false)
            ->orderBy('rate_modifier.id', 'DESC')->get((int) $limit, (int) $start)->getResult();
    }

    public function getCustomerServiceCharge($limit, $start, $condition = [])
    {
        return $this->db->table('customer_service_charge')
            ->select("customer_service_charge.*, CONCAT(registration.first, ' ', registration.last) AS customer_name, service.name AS service_name, vendor.name AS vendor_name", false)
            ->join('registration', 'registration.id = customer_service_charge.customer_id', 'left')
            ->join('service', 'service.id = customer_service_charge.service_id', 'left')
            ->join('vendor', 'vendor.id = customer_service_charge.vendor_id', 'left')
            ->where($condition, null, false)->orderBy('customer_service_charge.id', 'DESC')
            ->get((int) $limit, (int) $start)->getResult();
    }

    public function save_activity_log(array $data): bool
    {
        $recordId = $data['old_table_id'] ?? $this->db->insertID();
        $old = isset($data['old_data']) ? json_decode($data['old_data'], true) : null;
        $new = isset($data['new_data']) ? json_decode($data['new_data'], true) : null;
        return $this->log($data['module_name'], $data['action_type'], $old['id'] ?? $new['id'] ?? $recordId, $old, $new);
    }

    public function log($module, $action, $id, $old = null, $new = null): bool
    {
        $sanitize = static function ($value) {
            if ($value === null) {
                return null;
            }
            $data = (array) $value;
            foreach (['password', 'confirm_passowrd', 'login_token', 'api_key', 'apikey', 'secret', 'client_secret'] as $field) {
                unset($data[$field]);
            }
            return $data;
        };
        $old = $sanitize($old);
        $new = $sanitize($new);
        if ($action === 'UPDATE' && $old !== null && $new !== null) {
            $changed = array_filter($new, static fn ($value, $key) => ! array_key_exists($key, $old) || $old[$key] != $value, ARRAY_FILTER_USE_BOTH);
            if ($changed === []) {
                return true;
            }
            $old = array_intersect_key($old, $changed);
            $new = $changed;
        }
        return $this->db->table('activity_logs')->insert([
            'user_id' => session()->get('admin_login_id'),
            'user_name' => session()->get('admin_user')->userName ?? '',
            'module_name' => $module,
            'old_table_id' => $id ?: null,
            'action_type' => $action,
            'old_data' => $old === null ? null : json_encode($old),
            'new_data' => $new === null ? null : json_encode($new),
            'ip_address' => service('request')->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
