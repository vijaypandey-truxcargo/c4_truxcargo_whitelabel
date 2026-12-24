<?php
class Loginmodel extends CI_Model{
    public function login_valid($username,$password){
       $q= $this->db->select('id')
                     ->where(['userName'=>$username,'password'=>$password])
                    ->get('users');
       if($q->num_rows()){
           return $q->row()->id;
       }
       else {
           return FALSE;    
       }
    }     
    
    public function change($password){
            $data=array('password'=>$password);
            return $this->db->where('id',$this->session->userdata('user_id'))
                            -> update('users',$data);
    }
    public function profile($id){
        $q = $this->db->where('id',$id)
                      ->get('users');     
        return $q->row();
    }
    
    public function permission($type){
        $q = $this->db->select('permission')
                      ->where('type',$type)
                      ->get('control');     
        return $q->row();
    }
    
}

