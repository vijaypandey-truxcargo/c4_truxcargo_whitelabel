<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Registration_login
{
    private $ci;

    public function __construct()
    {
        $this->ci =& get_instance();
    }

    private function prepare()
    {
        $this->ci->load->dbforge();
        $this->ci->dbforge->add_field([
            'token_hash' => ['type' => 'VARCHAR', 'constraint' => 64],
            'customer_id' => ['type' => 'INT', 'unsigned' => true],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 64],
            'expires_at' => ['type' => 'INT', 'unsigned' => true],
        ]);
        $this->ci->dbforge->add_key('token_hash', true);
        return $this->ci->dbforge->create_table('registration_login_tokens', true);
    }

    public function create_url($customer_id, $password)
    {
        if (!$this->prepare()) {
            return site_url('login');
        }
        $token = bin2hex(random_bytes(32));
        $this->ci->db->where('expires_at <', time())->delete('registration_login_tokens');
        $saved = $this->ci->db->insert('registration_login_tokens', [
            'token_hash' => hash('sha256', $token),
            'customer_id' => (int) $customer_id,
            'password_hash' => hash('sha256', (string) $password),
            'expires_at' => time() + 86400,
        ]);
        return $saved ? site_url('login/registration_link/'.$token) : site_url('login');
    }

    public function consume($token)
    {
        if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/D', $token)
            || !$this->ci->db->table_exists('registration_login_tokens')) {
            return false;
        }
        $hash = hash('sha256', $token);
        $record = $this->ci->db->get_where('registration_login_tokens', ['token_hash' => $hash])->row();
        if (!$record || (int) $record->expires_at <= time()) {
            return false;
        }
        $user = $this->ci->db->get_where('registration', ['id' => $record->customer_id])->row();
        if (!$user || (int) $user->status === 2
            || !hash_equals($record->password_hash, hash('sha256', (string) $user->password))) {
            return false;
        }
        // Only one concurrent request may consume this link.
        $this->ci->db->where('token_hash', $hash)->delete('registration_login_tokens');
        return $this->ci->db->affected_rows() === 1 ? $user : false;
    }
}
