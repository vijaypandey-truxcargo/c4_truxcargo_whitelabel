<?php

class Usermodel extends CI_Model{    
     function __construct() {
        $this->tableName = 'registration';
        $this->primaryKey = 'id';
    }
    public function username(){
       $q= $this->db->select('id')
                    ->order_by('id','DESC')
                    ->get('registration');
        return $q->row()->id;  
    }
    
    public function insert($data){
         $this->db->insert('registration',$data);     
         return  $this->db->insert_id();
    }
    public function login_valid($username,$password){
       $q= $this->db->select('id')
                    ->where(['username'=>$username,'password'=>$password,'status!='=>2])
                    ->get('registration');
       if($q->num_rows()){ return $q->row()->id;     }
       else {   return FALSE;  }
    }
    
    public function profile($id){
        $q = $this->db->where('id',$id)
                      ->get('registration');     
        return $q->row();
    }
     
    public function forgot($username){
        $q = $this->db->select('id')
                       ->where('username',$username)
                      ->get('registration');
        return $q->num_rows();
    }
     public function password($username){
        $q = $this->db->select('password')
                      ->where('username',$username)
                      ->get('registration');
        return $q->row()->password;
    }
    public function email($username){
        $q = $this->db->select('email')
                      ->where('username',$username)
                      ->get('registration');
        return $q->row()->email;
    }
     public function update_password($password,$id){
       $data=array('password'=>$password);
       return $this->db->where('id',$id)
                       -> update('registration',$data);
    }
    public function profile_update($post){
        $q = $this->db->where('id', $this->session->userdata('login_id'))
                  ->update('registration',$post);
          return $q;
    }
    public function wallet($id){
        $condition ="login_id= '".$id."' and status!='Cancelled'";
       $q= $this->db->select('SUM(AMOUNT) AS AMOUNT')
               ->where($condition)
                     ->get('wallet');
       return $q->row()->AMOUNT;        
    }
    public function checkUser($email){
             $q= $this->db->select('id')
                     ->where(array('email'=>$email))
                    ->get('registration');       
           $num = $q->num_rows();
             if($num > 0){
                $prevResult = $q->row_array();
              return $prevResult['id'];
            }
             else {   return FALSE;  }
    }
     
}
