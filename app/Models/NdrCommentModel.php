<?php
namespace App\Models;

use Config\Database;

class NdrCommentModel
{
    private \CodeIgniter\Database\BaseConnection $db;
    public function __construct() { $this->db = Database::connect(); }
    public function customer_count($record, $customer)
    {
        $names = array_filter(array_map('strtolower', [
            trim($customer->first ?? ''),
            trim(($customer->first ?? '').' '.($customer->last ?? '')),
            trim($customer->username ?? '')
        ]));
        $count = 0;
        foreach (json_decode($record->comments ?? '', true) ?: [] as $comment) {
            $isCustomer = isset($comment['author_type'])
                ? $comment['author_type'] === 'customer'
                : in_array(strtolower(trim($comment['updated_by'] ?? '')), $names, true);
            if ($isCustomer) $count++;
        }
        return $count;
    }

    public function support_count($record, $customer)
    {
        return count(json_decode($record->comments ?? '', true) ?: []) - $this->customer_count($record, $customer);
    }

    public function unread_counts(array $records, $userId, $client = false)
    {
        if (!$records) return [];
        $customers = [];
        foreach ($this->db->table('registration')->whereIn('id', array_unique(array_column($records, 'login_id')))->get()->getResult() as $customer) {
            $customers[$customer->id] = $customer;
        }
        $read = [];
        $table = $client ? 'ndr_client_comment_reads' : 'ndr_comment_reads';
        $countField = $client ? 'support_comment_count' : 'customer_comment_count';
        foreach ($this->db->table($table)->where($client ? 'login_id' : 'user_id', (int)$userId)->whereIn('exception_id', array_column($records, 'id'))->get()->getResult() as $row) {
            $read[$row->exception_id] = (int)$row->$countField;
        }
        $unread = [];
        foreach ($records as $record) {
            $method = $client ? 'support_count' : 'customer_count';
            $unread[$record->id] = max(0, $this->$method($record, $customers[$record->login_id] ?? null) - ($read[$record->id] ?? 0));
        }
        return $unread;
    }

    public function mark_read($record, $customer, $userId, $client = false)
    {
        $table = $client ? 'ndr_client_comment_reads' : 'ndr_comment_reads';
        $reader = $client ? 'login_id' : 'user_id';
        $field = $client ? 'support_comment_count' : 'customer_comment_count';
        $method = $client ? 'support_count' : 'customer_count';
        return $this->db->query(
            'INSERT INTO '.$table.' (exception_id, '.$reader.', '.$field.') VALUES (?, ?, ?) '
            .'ON DUPLICATE KEY UPDATE '.$field.' = GREATEST('.$field.', VALUES('.$field.'))',
            [(int)$record->id, (int)$userId, $this->$method($record, $customer)]
        );
    }
}
