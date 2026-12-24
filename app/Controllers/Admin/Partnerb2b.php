<?php include 'Secure.php';
class Partnerb2b extends Secure{
    function __construct() { parent::__construct(); }
     
    public function index($count=0){  
         if(!in_array("View Additional Section", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = base_url() . "admin/partnerb2b/index";
        $config["total_rows"] = $this->supportmodel->getRows('b2b-partner');
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
         $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('b2b-partner',$config["per_page"], $page,'ASC');
      
      $this->load->view('admin/header',['page_title'=>'B2B Partner']);
      $this->load->view('admin/view_partnerb2b', $data);
      $this->load->view('admin/footer');
    }
      
    public function add(){ 
         if(!in_array("Add Additional Section", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $this->load->view('admin/add_partnerb2b');
      $this->load->view('admin/footer');
    }
    public function insert(){
        $post = $this->input->post();
        unset($post['submit']); 
        $partnerId = $this->supportmodel->insert('b2b-partner', $post);
        if($partnerId){
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/partnerb2b/');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/partnerb2b/add');            
        }
    }
    public function delete(){
        $id = (int)$this->input->post('id');
        $oldData = $this->supportmodel->find('b2b-partner', $id);
        $deleted = $this->supportmodel->delete('b2b-partner', $id);
        if ($deleted) {
            $this->activitylogger->log('B2B Partner', 'DELETE', $id, $oldData, null);
        }
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/partnerb2b/');  
    }
    public function edit($id){ 
          if(!in_array("Add Additional Section", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
          $this->load->view('admin/header');
        $data = $this->supportmodel->find('b2b-partner',$id);
        $this->load->view('admin/edit_partnerb2b', compact('data'));
         $this->load->view('admin/footer');
    }
    
    public function update($id){
        $post = $this->input->post();
         unset($post['submit']);
         $oldData = $this->supportmodel->find('b2b-partner', $id);
         if($this->supportmodel->update('b2b-partner',$post,$id)){ 
             $this->activitylogger->log('B2B Partner', 'UPDATE', $id, $oldData, $post);
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/partnerb2b/');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/partnerb2b/edit/{$id}");            
        }
    }
     
    //------------Other Partner -----------------//
    public function other($count=0){  
        if(!in_array("View Additional Section", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = base_url() . "admin/partnerb2b/other";
        $config["total_rows"] = $this->supportmodel->getRows('partner-other');
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('partner-other',$config["per_page"], $page,'ASC');
        $data['user'] = function($id){
           $regis = $this->supportmodel->select_rows('registration','first,last,username','ASC',array('id'=> $id))[0];
          return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; 
       };
        $this->load->view('admin/header',['page_title'=>'B2B Other Partner']);
        $this->load->view('admin/view_partner_other', $data);
        $this->load->view('admin/footer');
    }
    public function add_other(){ 
        if(!in_array("Add Additional Section", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/add_partnerb2b_other',$data);
        $this->load->view('admin/footer');
    } 
    public function insert_other(){
        $post['login_id'] = $this->input->post('login_id');
        $post['partner'] = $this->input->post('partner');
        $post['mode'] = $this->input->post('mode');
        $post['charge'] = $this->input->post('charge');
        $post['percentage'] = $this->input->post('percentage');
        $post['kg'] = $this->input->post('kg');
        $post['fuel'] = $this->input->post('fuel');
        $post['divisor'] = $this->input->post('divisor');
        $post['client'] = $this->input->post('client');
        $post['api'] = $this->input->post('api');
        $partner_id = $this->supportmodel->insert('partner-other',$post);
        if($partner_id){ 
             $zone1['partner_id'] = $partner_id;
            $zone1['zone'] = 'A';
            $zone1['upto'] = $this->input->post('upto1');
            $zone1['additional'] = $this->input->post('additional1');
            $zone1['rto'] = $this->input->post('rto1');
            $zone1['rto1'] = $this->input->post('rto11'); 
            $zone1['login_id'] = $this->input->post('login_id');
              
            $zone2['partner_id'] = $partner_id;
            $zone2['zone'] = 'B';
            $zone2['upto'] = $this->input->post('upto2');
            $zone2['additional'] = $this->input->post('additional2');
            $zone2['rto'] = $this->input->post('rto2');
            $zone2['rto1'] = $this->input->post('rto21');
            $zone2['login_id'] = $this->input->post('login_id');
              
            $zone3['partner_id'] = $partner_id;
            $zone3['zone'] = 'C';
            $zone3['upto'] = $this->input->post('upto3');
            $zone3['additional'] = $this->input->post('additional3');
            $zone3['rto'] = $this->input->post('rto3');
            $zone3['rto1'] = $this->input->post('rto31'); 
            $zone3['login_id'] = $this->input->post('login_id');
            
            $zone4['partner_id'] = $partner_id;
            $zone4['zone'] = 'D';
            $zone4['upto'] = $this->input->post('upto4');
            $zone4['additional'] = $this->input->post('additional4');
            $zone4['rto'] = $this->input->post('rto4');
            $zone4['rto1'] = $this->input->post('rto41'); 
            $zone4['login_id'] = $this->input->post('login_id');
            
            $zone5['partner_id'] = $partner_id;
            $zone5['zone'] = 'E';
            $zone5['upto'] = $this->input->post('upto5');
            $zone5['additional'] = $this->input->post('additional5');
            $zone5['rto'] = $this->input->post('rto5');
            $zone5['rto1'] = $this->input->post('rto51'); 
            $zone5['login_id'] = $this->input->post('login_id');
            
            $this->supportmodel->insert('zone-other',$zone1);
            $this->supportmodel->insert('zone-other',$zone2);
            $this->supportmodel->insert('zone-other',$zone3);
            $this->supportmodel->insert('zone-other',$zone4);
            $this->supportmodel->insert('zone-other',$zone5);
             
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/partnerb2b/other');  
        }
        else{
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/partnerb2b/add_other');            
        }
    }
    public function delete_other(){
        $id = $this->input->post('id');
        $this->supportmodel->delete('partner-other',$id); 
        $this->supportmodel->delete_condition('zone-other',array('partner_id'=>$id)); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/partnerb2b/other');  
    }
    public function edit_other($id){ 
        if(!in_array("Add Partner", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
        $data['partner'] = $this->supportmodel->find('partner-other',$id);
        $data['zone1'] = $this->supportmodel->search('zone-other',array('partner_id'=>$id,'zone'=> 'A'));
        $data['zone2'] = $this->supportmodel->search('zone-other',array('partner_id'=>$id,'zone'=> 'B'));
        $data['zone3'] = $this->supportmodel->search('zone-other',array('partner_id'=>$id,'zone'=> 'C'));
        $data['zone4'] = $this->supportmodel->search('zone-other',array('partner_id'=>$id,'zone'=> 'D'));
        $data['zone5'] = $this->supportmodel->search('zone-other',array('partner_id'=>$id,'zone'=> 'E'));
        $this->load->view('admin/edit_partnerb2b_other',$data);
        $this->load->view('admin/footer');
    }
    public function update_other($id){
        $post['login_id'] = $this->input->post('login_id');
        $post['partner'] = $this->input->post('partner');
        $post['mode'] = $this->input->post('mode');
        $post['charge'] = $this->input->post('charge');
        $post['percentage'] = $this->input->post('percentage');
        $post['kg'] = $this->input->post('kg');
        $post['fuel'] = $this->input->post('fuel');
        $post['divisor'] = $this->input->post('divisor');        
        $post['client'] = $this->input->post('client');
        $post['api'] = $this->input->post('api');
        if($this->supportmodel->update('partner-other',$post,$id)){ 
            $zone1['upto'] = $this->input->post('upto1');
            $zone1['additional'] = $this->input->post('additional1');
            $zone1['rto'] = $this->input->post('rto1');
            $zone1['rto1'] = $this->input->post('rto11'); 
            $zone1['login_id'] = $this->input->post('login_id');
             
            $zone2['upto'] = $this->input->post('upto2');
            $zone2['additional'] = $this->input->post('additional2');
            $zone2['rto'] = $this->input->post('rto2');
            $zone2['rto1'] = $this->input->post('rto21'); 
            $zone2['login_id'] = $this->input->post('login_id');
            
            $zone3['upto'] = $this->input->post('upto3');
            $zone3['additional'] = $this->input->post('additional3');
            $zone3['rto'] = $this->input->post('rto3');
            $zone3['rto1'] = $this->input->post('rto31'); 
            $zone3['login_id'] = $this->input->post('login_id');
            
            $zone4['upto'] = $this->input->post('upto4');
            $zone4['additional'] = $this->input->post('additional4');
            $zone4['rto'] = $this->input->post('rto4');
            $zone4['rto1'] = $this->input->post('rto41');
            $zone4['login_id'] = $this->input->post('login_id');
            
            $zone5['upto'] = $this->input->post('upto5');
            $zone5['additional'] = $this->input->post('additional5');
            $zone5['rto'] = $this->input->post('rto5');
            $zone5['rto1'] = $this->input->post('rto51');
            $zone5['login_id'] = $this->input->post('login_id');
            
            $this->supportmodel->update_condition('zone-other',$zone1,array('partner_id'=>$id,'zone'=>'A'));
            $this->supportmodel->update_condition('zone-other',$zone2,array('partner_id'=>$id,'zone'=>'B'));
            $this->supportmodel->update_condition('zone-other',$zone3,array('partner_id'=>$id,'zone'=>'C'));
            $this->supportmodel->update_condition('zone-other',$zone4,array('partner_id'=>$id,'zone'=>'D'));
            $this->supportmodel->update_condition('zone-other',$zone5,array('partner_id'=>$id,'zone'=>'E'));
             
            $this->session->set_flashdata('error','Successfully Updated.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/partnerb2b/other');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/partnerb2b/edit_other/{$id}");            
        }
    }
}