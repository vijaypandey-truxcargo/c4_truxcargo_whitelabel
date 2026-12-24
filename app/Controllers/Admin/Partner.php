<?php include 'Secure.php';
class Partner extends Secure{
    function __construct() { parent::__construct();}
    public function index($count=0){   
        if(!in_array("View Partner", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
       $config = array();
       $config["base_url"] = base_url() . "admin/partner/index";
       $config["total_rows"] = $this->supportmodel->getRows('partner');
       $config["per_page"] = 10;
       $config["uri_segment"] = 4;
       $this->pagination->initialize($config);        
       $page = ($this->uri->segment(3))? $this->uri->segment(4) : 0;	
       $data["count"] = $count;
       $data["links"] = $this->pagination->create_links();
       $data['code'] = $this->supportmodel->show_limit('partner',$config["per_page"], $page,'ASC');      
       
       $this->load->view('admin/header',['page_title'=>'B2C Partners']);
       $this->load->view('admin/view_partner', $data);
       $this->load->view('admin/footer');
    }
    public function add(){    
        if(!in_array("Add Partner", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $this->load->view('admin/add_partner');
        $this->load->view('admin/footer');
    }
    public function insert(){
        $post['partner'] = $this->input->post('partner');
        $post['mode'] = $this->input->post('mode');
        $post['charge'] = $this->input->post('charge');
        $post['percentage'] = $this->input->post('percentage');
        $post['kg'] = $this->input->post('kg');
        $post['fuel'] = $this->input->post('fuel');
        $post['divisor'] = $this->input->post('divisor');        
        $post['client'] = $this->input->post('client');
        $post['api'] = $this->input->post('api');
        $post['username'] = $this->input->post('username');
        $post['password'] = $this->input->post('password');
        $post['business'] = $this->input->post('business');
         
        $config =['upload_path' => './uploads', 'allowed_types' => 'jpg|jpeg|png|gif'];
        $this->load->library('upload',$config);
        if(isset($_FILES["image"]["name"])) {
            $config['upload_path'] = './upload/';  
            $config['allowed_types'] = 'jpg|jpeg|png|gif';  
            $this->load->library('upload', $config);  
            if($this->upload->do_upload('image')){  $data = $this->upload->data(); $post['image']=$data["file_name"];    }
        }
        $partner_id = $this->supportmodel->insert('partner',$post);
          
          if($partner_id){ 
              $zone1['partner_id'] = $partner_id;
              $zone1['zone'] = 'A';
              $zone1['upto'] = $this->input->post('upto1');
              $zone1['additional'] = $this->input->post('additional1');
              $zone1['dto'] = $this->input->post('dto1');
              $zone1['day'] = $this->input->post('day1');
              
              $zone2['partner_id'] = $partner_id;
              $zone2['zone'] = 'B';
              $zone2['upto'] = $this->input->post('upto2');
              $zone2['additional'] = $this->input->post('additional2');
              $zone2['dto'] = $this->input->post('dto2');
              $zone2['day'] = $this->input->post('day2');
              
              $zone3['partner_id'] = $partner_id;
              $zone3['zone'] = 'C1';
              $zone3['upto'] = $this->input->post('upto3');
              $zone3['additional'] = $this->input->post('additional3');
              $zone3['dto'] = $this->input->post('dto3');
              $zone3['day'] = $this->input->post('day3');
              
              $zone6['partner_id'] = $partner_id;
              $zone6['zone'] = 'C2';
              $zone6['upto'] = $this->input->post('upto6');
              $zone6['additional'] = $this->input->post('additional6');
              $zone6['dto'] = $this->input->post('dto6');
              $zone6['day'] = $this->input->post('day6');
              
              $zone4['partner_id'] = $partner_id;
              $zone4['zone'] = 'D1';
              $zone4['upto'] = $this->input->post('upto4');
              $zone4['additional'] = $this->input->post('additional4');
              $zone4['dto'] = $this->input->post('dto4');
              $zone4['day'] = $this->input->post('day4');
              
              $zone7['partner_id'] = $partner_id;
              $zone7['zone'] = 'D2';
              $zone7['upto'] = $this->input->post('upto7');
              $zone7['additional'] = $this->input->post('additional7');
              $zone7['dto'] = $this->input->post('dto7');
              $zone7['day'] = $this->input->post('day7');
              
              $zone5['partner_id'] = $partner_id;
              $zone5['zone'] = 'E';
              $zone5['upto'] = $this->input->post('upto5');
              $zone5['additional'] = $this->input->post('additional5');
              $zone5['dto'] = $this->input->post('dto5');
              $zone5['day'] = $this->input->post('day5');              
              
              $zone8['partner_id'] = $partner_id;
              $zone8['zone'] = 'F';
              $zone8['upto'] = $this->input->post('upto8');
              $zone8['additional'] = $this->input->post('additional8');
              $zone8['dto'] = $this->input->post('dto8');
              $zone8['day'] = $this->input->post('day8');
              
              $this->supportmodel->insert('zone',$zone1);
              $this->supportmodel->insert('zone',$zone2);
              $this->supportmodel->insert('zone',$zone3);
              $this->supportmodel->insert('zone',$zone6);
              $this->supportmodel->insert('zone',$zone4);
              $this->supportmodel->insert('zone',$zone7);
              $this->supportmodel->insert('zone',$zone5);
              $this->supportmodel->insert('zone',$zone8);
              
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/partner');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/partner/add');            
        }
    }
    public function delete(){
        $id = $this->input->post('id');
        $this->supportmodel->delete('partner',$id); 
        $this->supportmodel->delete_condition('zone',array('partner_id'=>$id)); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/partner');  
    }
    public function edit($id){ 
        if(!in_array("Add Partner", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $data['partner'] = $this->supportmodel->find('partner',$id);
        $data['zone1'] = $this->supportmodel->search('zone',array('partner_id'=>$id,'login_id'=>'','zone'=> 'A'));
        $data['zone2'] = $this->supportmodel->search('zone',array('partner_id'=>$id,'login_id'=>'','zone'=> 'B'));
        $data['zone3'] = $this->supportmodel->search('zone',array('partner_id'=>$id,'login_id'=>'','zone'=> 'C1'));
        $data['zone6'] = $this->supportmodel->search('zone',array('partner_id'=>$id,'login_id'=>'','zone'=> 'C2'));
        $data['zone4'] = $this->supportmodel->search('zone',array('partner_id'=>$id,'login_id'=>'','zone'=> 'D1'));
        $data['zone7'] = $this->supportmodel->search('zone',array('partner_id'=>$id,'login_id'=>'','zone'=> 'D2'));
        $data['zone5'] = $this->supportmodel->search('zone',array('partner_id'=>$id,'login_id'=>'','zone'=> 'E'));
        $data['zone8'] = $this->supportmodel->search('zone',array('partner_id'=>$id,'login_id'=>'','zone'=> 'F'));
        $this->load->view('admin/edit_partner',$data);
         $this->load->view('admin/footer');
    }
    public function update($id){
        $post['partner'] = $this->input->post('partner');
        $post['mode'] = $this->input->post('mode');
        $post['charge'] = $this->input->post('charge');
        $post['percentage'] = $this->input->post('percentage');
        $post['kg'] = $this->input->post('kg');
        $post['fuel'] = $this->input->post('fuel');
        $post['divisor'] = $this->input->post('divisor'); 
        $post['client'] = $this->input->post('client');
        $post['api'] = $this->input->post('api');
        $post['username'] = $this->input->post('username');
        $post['password'] = $this->input->post('password');
        $post['business'] = $this->input->post('business');
         
        $config =['upload_path' => './uploads', 'allowed_types' => 'jpg|jpeg|png|gif|docx|pdf|csv|xlsx'];
        $this->load->library('upload',$config);
        if(isset($_FILES["image"]["name"])) {
            $config['upload_path'] = './upload/';  
                $config['allowed_types'] = 'jpg|jpeg|png|gif';  
                $this->load->library('upload', $config);  
                if($this->upload->do_upload('image')){ 
                     $data = $this->upload->data();  
           $post['image']=$data["file_name"];    }
        }

         if($this->supportmodel->update('partner',$post,$id)){ 
              $zone1['upto'] = $this->input->post('upto1');
              $zone1['additional'] = $this->input->post('additional1');
              $zone1['dto'] = $this->input->post('dto1');
              $zone1['day'] = $this->input->post('day1');
             
              $zone2['upto'] = $this->input->post('upto2');
              $zone2['additional'] = $this->input->post('additional2');
              $zone2['dto'] = $this->input->post('dto2');
              $zone2['day'] = $this->input->post('day2');
              
              $zone3['upto'] = $this->input->post('upto3');
              $zone3['additional'] = $this->input->post('additional3');
              $zone3['dto'] = $this->input->post('dto3');
              $zone3['day'] = $this->input->post('day3');
              
              $zone6['upto'] = $this->input->post('upto6');
              $zone6['additional'] = $this->input->post('additional6');
              $zone6['dto'] = $this->input->post('dto6');
              $zone6['day'] = $this->input->post('day6');
              
              $zone4['upto'] = $this->input->post('upto4');
              $zone4['additional'] = $this->input->post('additional4');
              $zone4['dto'] = $this->input->post('dto4');
              $zone4['day'] = $this->input->post('day4');
              
              $zone7['upto'] = $this->input->post('upto7');
              $zone7['additional'] = $this->input->post('additional7');
              $zone7['dto'] = $this->input->post('dto7');
              $zone7['day'] = $this->input->post('day7');
              
              $zone5['upto'] = $this->input->post('upto5');
              $zone5['additional'] = $this->input->post('additional5');
              $zone5['dto'] = $this->input->post('dto5');
              $zone5['day'] = $this->input->post('day5');
              
              $zone8['upto'] = $this->input->post('upto8');
              $zone8['additional'] = $this->input->post('additional8');
              $zone8['dto'] = $this->input->post('dto8');
              $zone8['day'] = $this->input->post('day8');
              
              $this->supportmodel->update_condition('zone',$zone1,array('partner_id'=>$id,'login_id'=>'','zone'=>'A'));
              $this->supportmodel->update_condition('zone',$zone2,array('partner_id'=>$id,'login_id'=>'','zone'=>'B'));
              $this->supportmodel->update_condition('zone',$zone3,array('partner_id'=>$id,'login_id'=>'','zone'=>'C1'));
              $this->supportmodel->update_condition('zone',$zone6,array('partner_id'=>$id,'login_id'=>'','zone'=>'C2'));
              $this->supportmodel->update_condition('zone',$zone4,array('partner_id'=>$id,'login_id'=>'','zone'=>'D1'));
              $this->supportmodel->update_condition('zone',$zone7,array('partner_id'=>$id,'login_id'=>'','zone'=>'D2'));
              $this->supportmodel->update_condition('zone',$zone5,array('partner_id'=>$id,'login_id'=>'','zone'=>'E'));
              $this->supportmodel->update_condition('zone',$zone8,array('partner_id'=>$id,'login_id'=>'','zone'=>'F'));
             
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/partner');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/partner/edit/{$id}");            
        }
    }
    public function report(){
         $table = $this->input->post('table');
        $partner = $this->supportmodel->show_condition($table,'ASC');        
        
         echo '<table class="table table-bordered" id="report"> <tr>
                  <th>Zone</th>
                          <th>Partner</th> 
                          <th>Mode</th>                           
                          <th>Fuel Charge</th>
                          <th>COD Charge</th>
                          <th>Upto Weight</th>
                 </tr>'; 
       $i=0; 
        foreach ($partner as $partner){$i++;  
        $zone = $this->supportmodel->show_condition('zone','ASC',array('partner_id'=>$partner->id));
         echo '<tr> <td> </td>
                    <td>'.$partner->partner.'</b></td>
                    <td>'.$partner->mode.'</td>
                    <td>'.$partner->fuel.'%</td>    
                    <td>Rs. '.$partner->charge.' ('.$partner->percentage.'%)</td>
                    <td>'.$partner->kg.' kg</td>    
                 </tr>  ';
        
        foreach($zone as $zone){
            echo '<tr><td>'.$zone->zone.'</td>
                <td>Upto Price - <b> Rs. '.$zone->upto.'</b></td>
                <td>Addition - '.$zone->additional.'</td>
                <td>Upto RTO - '.$zone->rto.'</td>
                <td>RTO/Kg - '.$zone->rto1.'</td>
                <td>Estimate Delivery -'.$zone->day.' Day</td>
                 </tr>';
        }
      }
         echo '</table>';
       $this->csv();       
   } 
   
   public function pricing($count=0){   
       if(!in_array("View Partner", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
        else { $login_id= $this->session->userdata('login_id');} 
        if(!empty($login_id) && $login_id!='All'){$condition= "login_id='".$login_id."' and zone='A'";}
         else{$condition= "login_id!='' and zone='A'";}
       $config = array();
       $config["base_url"] = base_url() . "admin/partner/pricing";
       $config["total_rows"] = $this->supportmodel->getRows('zone',$condition);
       $config["per_page"] = 10;
       $config["uri_segment"] = 4;
       $this->pagination->initialize($config);        
       $page = ($this->uri->segment(3))? $this->uri->segment(4) : 0;	
       $data["count"] = $count;
       $data["links"] = $this->pagination->create_links();
       $data['code'] = $this->supportmodel->show_limit('zone',$config["per_page"], $page,'ASC',$condition);      
       $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
       $data['panel']= function($id){
           return $this->supportmodel->find_col('partner','partner',$id)->partner; 
       };
       $data['user']= function($id){
           return $this->supportmodel->find_col('registration','username',$id)->username; 
       };
       $this->load->view('admin/header',['page_title'=>'B2C Pricing']);
       $this->load->view('admin/view_pricing', $data);
       $this->load->view('admin/footer');
    }
    public function add_price(){    
      if(!in_array("Add Partner", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $data['key'] = $this->supportmodel->select_rows('partner','id,partner','ASC'); 
      $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
      $this->load->view('admin/add_b2cprice',$data);
      $this->load->view('admin/footer');
    }
    public function insert_pricing(){
        $partner_id = $this->input->post('partner_id');
        $login_id = $this->input->post('login_id'); 
          if($partner_id){ 
              $zone1['partner_id'] = $partner_id;
              $zone1['login_id'] = $login_id;
              $zone1['zone'] = 'A';
              $zone1['upto'] = $this->input->post('upto1');
              $zone1['additional'] = $this->input->post('additional1');
              
              $zone2['partner_id'] = $partner_id;
              $zone2['login_id'] = $login_id;
              $zone2['zone'] = 'B';
              $zone2['upto'] = $this->input->post('upto2');
              $zone2['additional'] = $this->input->post('additional2');
              
              $zone3['partner_id'] = $partner_id;
              $zone3['login_id'] = $login_id;
              $zone3['zone'] = 'C1';
              $zone3['upto'] = $this->input->post('upto3');
              $zone3['additional'] = $this->input->post('additional3');
              
              $zone6['partner_id'] = $partner_id;
              $zone6['login_id'] = $login_id;
              $zone6['zone'] = 'C2';
              $zone6['upto'] = $this->input->post('upto6');
              $zone6['additional'] = $this->input->post('additional6');
              
              $zone4['partner_id'] = $partner_id;
              $zone4['login_id'] = $login_id;
              $zone4['zone'] = 'D1';
              $zone4['upto'] = $this->input->post('upto4');
              $zone4['additional'] = $this->input->post('additional4');
              
              $zone7['partner_id'] = $partner_id;
              $zone7['login_id'] = $login_id;
              $zone7['zone'] = 'D2';
              $zone7['upto'] = $this->input->post('upto7');
              $zone7['additional'] = $this->input->post('additional7');
              
              $zone5['partner_id'] = $partner_id;
              $zone5['login_id'] = $login_id;
              $zone5['zone'] = 'E';
              $zone5['upto'] = $this->input->post('upto5');
              $zone5['additional'] = $this->input->post('additional5');
              
              $zone8['partner_id'] = $partner_id;
              $zone8['login_id'] = $login_id;
              $zone8['zone'] = 'F';
              $zone8['upto'] = $this->input->post('upto8');
              $zone8['additional'] = $this->input->post('additional8');
              
              $this->supportmodel->insert('zone',$zone1);
              $this->supportmodel->insert('zone',$zone2);
              $this->supportmodel->insert('zone',$zone3);
              $this->supportmodel->insert('zone',$zone6);
              $this->supportmodel->insert('zone',$zone4);
              $this->supportmodel->insert('zone',$zone7);
              $this->supportmodel->insert('zone',$zone5);
              $this->supportmodel->insert('zone',$zone8);
              
             $this->session->set_flashdata('error','Successfully Added.');
             $this->session->set_flashdata('error_class','alert-success');
             return redirect('admin/partner/pricing');  
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/partner/add_price');            
        }
    }
    public function edit_price($id){ 
        if(!in_array("Add Partner", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header');
        $p = $this->supportmodel->find('zone',$id);
        $data['zone1'] = $this->supportmodel->search('zone',array('partner_id'=>$p->partner_id,'login_id'=>$p->login_id,'zone'=> 'A'));
        $data['zone2'] = $this->supportmodel->search('zone',array('partner_id'=>$p->partner_id,'login_id'=>$p->login_id,'zone'=> 'B'));
        $data['zone3'] = $this->supportmodel->search('zone',array('partner_id'=>$p->partner_id,'login_id'=>$p->login_id,'zone'=> 'C1'));
        $data['zone6'] = $this->supportmodel->search('zone',array('partner_id'=>$p->partner_id,'login_id'=>$p->login_id,'zone'=> 'C2'));
        $data['zone4'] = $this->supportmodel->search('zone',array('partner_id'=>$p->partner_id,'login_id'=>$p->login_id,'zone'=> 'D1'));
        $data['zone7'] = $this->supportmodel->search('zone',array('partner_id'=>$p->partner_id,'login_id'=>$p->login_id,'zone'=> 'D2'));
        $data['zone5'] = $this->supportmodel->search('zone',array('partner_id'=>$p->partner_id,'login_id'=>$p->login_id,'zone'=> 'E'));
        $data['zone8'] = $this->supportmodel->search('zone',array('partner_id'=>$p->partner_id,'login_id'=>$p->login_id,'zone'=> 'F'));
        
        
        $data['key'] = $this->supportmodel->select_rows('partner','id,partner','ASC'); 
        $data['user'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
        $this->load->view('admin/edit_b2cprice',$data);
        $this->load->view('admin/footer');
    }
    public function update_pricing(){
        $partner_id = $this->input->post('partner_id');
        $login_id = $this->input->post('login_id'); 
        
        $zone1['upto'] = $this->input->post('upto1');
        $zone1['additional'] = $this->input->post('additional1');
             
        $zone2['upto'] = $this->input->post('upto2');
        $zone2['additional'] = $this->input->post('additional2');
              
        $zone3['upto'] = $this->input->post('upto3');
        $zone3['additional'] = $this->input->post('additional3');
              
        $zone6['upto'] = $this->input->post('upto6');
        $zone6['additional'] = $this->input->post('additional6');
              
        $zone4['upto'] = $this->input->post('upto4');
        $zone4['additional'] = $this->input->post('additional4');
              
        $zone7['upto'] = $this->input->post('upto7');
        $zone7['additional'] = $this->input->post('additional7');
              
        $zone5['upto'] = $this->input->post('upto5');
        $zone5['additional'] = $this->input->post('additional5');
              
        $zone8['upto'] = $this->input->post('upto8');
        $zone8['additional'] = $this->input->post('additional8');
              
        $this->supportmodel->update_condition('zone',$zone1,array('partner_id'=>$partner_id,'login_id'=>$login_id,'zone'=>'A'));
        $this->supportmodel->update_condition('zone',$zone2,array('partner_id'=>$partner_id,'login_id'=>$login_id,'zone'=>'B'));
        $this->supportmodel->update_condition('zone',$zone3,array('partner_id'=>$partner_id,'login_id'=>$login_id,'zone'=>'C1'));
        $this->supportmodel->update_condition('zone',$zone6,array('partner_id'=>$partner_id,'login_id'=>$login_id,'zone'=>'C2'));
        $this->supportmodel->update_condition('zone',$zone4,array('partner_id'=>$partner_id,'login_id'=>$login_id,'zone'=>'D1'));
        $this->supportmodel->update_condition('zone',$zone7,array('partner_id'=>$partner_id,'login_id'=>$login_id,'zone'=>'D2'));
        $this->supportmodel->update_condition('zone',$zone5,array('partner_id'=>$partner_id,'login_id'=>$login_id,'zone'=>'E'));
        $this->supportmodel->update_condition('zone',$zone8,array('partner_id'=>$partner_id,'login_id'=>$login_id,'zone'=>'F'));
             
        $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/partner/pricing');           
    }
    public function delete_price(){
        $id = $this->input->post('partner_id');
        $login_id = $this->input->post('login_id');
        $this->supportmodel->delete_condition('zone',array('partner_id'=>$id,'login_id'=>$login_id)); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/partner/pricing');  
    }
}