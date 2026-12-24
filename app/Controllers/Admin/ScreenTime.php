<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ScreenTime extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('user_id')) {
            exit('Session expired');
        }
    }

    public function heartbeat()
    {
        $user_id           = $this->session->userdata('user_id');
        $login_activity_id = $this->session->userdata('login_activity_id');

        $module_name = trim($this->input->post('module_name', true));
        $page_title  = trim($this->input->post('page_title', true));
        $page_url    = trim($this->input->post('page_url', true));
        $screen_id   = (int) $this->input->post('screen_id');

        if (empty($module_name)) {
            $module_name = 'Other';
        }

        $now = date('Y-m-d H:i:s');

        if (empty($screen_id)) {

            $insert_data = array(
                'user_id'           => $user_id,
                'login_activity_id' => $login_activity_id,
                'module_name'       => $module_name,
                'page_title'        => $page_title,
                'page_url'          => $page_url,
                'start_time'        => $now,
                'last_active_time'  => $now,
                'duration_seconds'  => 0,
                'status'            => 'ACTIVE'
            );

            $this->db->insert('user_screen_time', $insert_data);

            echo json_encode(array(
                'status'    => true,
                'screen_id' => $this->db->insert_id()
            ));
            return;
        }

      
        $screen = $this->db
            ->where('id', $screen_id)
            ->where('user_id', $user_id)
            ->where('status', 'ACTIVE')
            ->get('user_screen_time')
            ->row();

        if (empty($screen)) {
            echo json_encode(array(
                'status'  => false,
                'message' => 'Screen session not found'
            ));
            return;
        }

        $last_active_timestamp = strtotime($screen->last_active_time);
        $current_timestamp     = time();

        $difference = $current_timestamp - $last_active_timestamp;

     
        // if ($difference > 180) {
        //     $add_seconds = 60;
        // } else {
        //     $add_seconds = min($difference, 60);
        // }
        if ($difference > 30) {
            $add_seconds = 10;
        } else {
            $add_seconds = min($difference, 10);
        }

        $this->db->where('id', $screen_id);
        $this->db->update('user_screen_time', array(
            'last_active_time' => $now,
            'duration_seconds' => $screen->duration_seconds + $add_seconds,
            'status'           => 'ACTIVE'
        ));

        echo json_encode(array(
            'status'    => true,
            'screen_id' => $screen_id
        ));
    }

    public function close_screen()
    {
        $user_id   = $this->session->userdata('user_id');
        $screen_id = (int) $this->input->post('screen_id');

        if (empty($screen_id)) {
            exit;
        }

        $screen = $this->db
            ->where('id', $screen_id) 
            ->where('user_id', $user_id)
            ->where('status', 'ACTIVE')
            ->get('user_screen_time')
            ->row();

        if (!empty($screen)) {

            $now        = date('Y-m-d H:i:s');
            $difference = time() - strtotime($screen->last_active_time);

            $add_seconds = min(max($difference, 0), 60);

            $this->db->where('id', $screen_id);
            $this->db->update('user_screen_time', array(
                'end_time'         => $now,
                'last_active_time' => $now,
                'duration_seconds' => $screen->duration_seconds + $add_seconds,
                'status'           => 'CLOSED'
            ));
        }

        echo json_encode(array('status' => true));
    }
}