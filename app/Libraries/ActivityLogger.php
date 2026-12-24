<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ActivityLogger
{
    private $CI;
    private $excludedFields = ['id','created_at','updated_at','updated_date','created_by','updated_by','deleted_at','deleted_by','submit','update'];
    private $sensitiveFields = ['password','confirm_password','confirm_passowrd','login_token','access_token','refresh_token','session_id','jwt','secret','client_secret','apikey','api_key'];

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    public function log($module, $action, $oldTableId, $oldData = null, $newData = null)
    {
        $action = strtoupper(trim((string)$action));
        $old = $this->sanitize($this->toArray($oldData));
        $new = $this->sanitize($this->toArray($newData));

        if (strpos($action, 'UPDATE') === 0) {
            list($old, $new) = $this->changedFields((array)$old, (array)$new);
            if (empty($old) && empty($new)) {
                return false;
            }
        } elseif (strpos($action, 'INSERT') === 0) {
            $old = null;
        } elseif (strpos($action, 'DELETE') === 0) {
            $new = null;
        }

        $adminUser = $this->CI->session->userdata('admin_user');
        $userName = is_object($adminUser) && isset($adminUser->userName) ? $adminUser->userName : null;

        return $this->CI->db->insert('activity_logs', [
            'user_id' => $this->CI->session->userdata('user_id'),
            'user_name' => $userName,
            'module_name' => trim((string)$module),
            'old_table_id' => $oldTableId !== null ? (int)$oldTableId : null,
            'action_type' => $action,
            'old_data' => $old !== null ? json_encode($old) : null,
            'new_data' => $new !== null ? json_encode($new) : null,
            'ip_address' => $this->CI->input->ip_address(),
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function logLegacy(array $activityData, $fallbackTableId = null)
    {
        $old = $this->decodeData(isset($activityData['old_data']) ? $activityData['old_data'] : null);
        $new = $this->decodeData(isset($activityData['new_data']) ? $activityData['new_data'] : null);
        $recordId = isset($activityData['old_table_id']) ? $activityData['old_table_id'] : $this->extractRecordId($old, $new, $fallbackTableId);

        return $this->log(
            isset($activityData['module_name']) ? $activityData['module_name'] : '',
            isset($activityData['action_type']) ? $activityData['action_type'] : '',
            $recordId,
            $old,
            $new
        );
    } 

    private function extractRecordId($old, $new, $fallback)
    {
        if (is_array($old) && isset($old['id'])) return $old['id'];
        if (is_array($new) && isset($new['id'])) return $new['id'];
        return $fallback ?: null;
    } 

    private function decodeData($value)
    {
        if ($value === null || $value === '') return null;
        if (is_array($value) || is_object($value)) return $this->toArray($value);
        $decoded = json_decode($value, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : ['value' => $value];
    }

    private function toArray($value)
    {
        return $value === null ? null : json_decode(json_encode($value), true);
    }

    private function sanitize($data)
    {
        if (!is_array($data)) return $data;
        $clean = [];
        foreach ($data as $key => $value) {
            $lowerKey = strtolower((string)$key);
            if (in_array($lowerKey, $this->excludedFields, true) || in_array($lowerKey, $this->sensitiveFields, true)) continue;
            $clean[$key] = is_array($value) ? $this->sanitize($value) : $value;
        }
        return $clean;
    }

    private function changedFields(array $old, array $new)
    {
        $oldChanged = $newChanged = [];
        foreach (array_unique(array_merge(array_keys($old), array_keys($new))) as $key) {
            $oldValue = array_key_exists($key, $old) ? $old[$key] : null;
            $newValue = array_key_exists($key, $new) ? $new[$key] : null;
            if ($oldValue != $newValue) {
                $oldChanged[$key] = $oldValue;
                $newChanged[$key] = $newValue;
            }
        }
        return [$oldChanged, $newChanged];
    }
}
