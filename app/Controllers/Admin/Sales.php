<?php include 'Secure.php';
class Sales extends Secure{
    function __construct() {
        parent::__construct();
    }  
     
    public function target($count=0){  
        $condition='1=1';
        if(!empty($this->input->post('userid'))){$condition= "userid='".$this->input->post('userid')."'";}
        $config = array();
        $config["base_url"] = base_url() . "admin/sales/target";        
        $config["total_rows"] = $this->supportmodel->getRows('sales_target',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('sales_target',$config["per_page"], $page,'Desc',$condition);
        
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('users','userName', $id);
           if($regis){return  $regis->userName; } else {return 'NA';}
        };
        $data['key'] = $this->supportmodel->distinct_rows('sales_target','userid','ASC'); 
      
        $this->load->view('admin/header',['page_title'=>'Sales Target']);
        $this->load->view('admin/view_target', $data);
        $this->load->view('admin/footer');
    }
    
    public function add_target(){ 
        $this->load->view('admin/header');
        $data['user'] = $this->supportmodel->select_rows('users','id,userName','ASC');  
        $this->load->view('admin/add_target',$data);
        $this->load->view('admin/footer');
    }
    
    public function insert_target(){
        $post = $this->input->post();
        unset($post['submit']); 
        $num = $this->supportmodel->getRows('sales_target',array('userid'=>$post['userid'],'month'=>$post['month']));
        
        if($num==0){ 
            $this->supportmodel->insert('sales_target',$post);
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/sales/target');  
        }
        else {
            $this->session->set_flashdata('error','Already Exist Target For this month.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/sales/add_target');            
        }
    }
     
    public function edit_target($id){ 
        $this->load->view('admin/header');
        $data['data'] = $this->supportmodel->find('sales_target',$id);
        $data['user'] = $this->supportmodel->select_rows('users','id,userName','ASC');  
        $this->load->view('admin/edit_target', $data);
        $this->load->view('admin/footer');
    }
    
    public function update_target($id){
        $post = $this->input->post();
        unset($post['submit']);
        if($this->supportmodel->update('sales_target',$post,$id)){ 
            $this->session->set_flashdata('error','Successfully Updated.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/sales/target');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/sales/edit_target/{$id}");            
        }
    }
    
    public function delete_target(){
        $this->supportmodel->delete('sales_target',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/sales/target');  
    }
    
    ///////-----------client--------------////
    public function client($count=0){  
        if(in_array("Sales Head", $GLOBALS['permission'])) { $condition='1=1';}
        else {$condition= "userid='".$this->session->userdata('user_id')."'";}
        
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply');  
             //-----userid --------///
             if(!empty($this->input->post('userid'))){$userid = $this->input->post('userid'); $this->session->set_userdata('userid',$userid);}
             else { $userid= $this->session->userdata('userid');} 
             if(!empty($userid) && $userid!='All'){$condition.= " and userid='".$userid."'";}
             
               //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
             //-----status --------///
             if(!empty($this->input->post('status'))){$status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status = $this->session->userdata('status');} 
             if(!empty($status) && $status!='All'){$condition.= " and status='".$status."'";}
             //--------- Date----------//
             if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else { $date = $this->session->userdata('date');  }
            
             if(!empty($date)){    
                if($date=='Custom Range'){  
                     if(!empty($this->input->post('date1'))){
                         $order_date1 = $this->input->post('date1');  
                         $order_date2 = $this->input->post('date2');
                         $this->session->set_userdata('date1',$order_date1);
                         $this->session->set_userdata('date2',$order_date2);
                         }
                     else {
                         $order_date1 = $this->session->userdata('date1');             
                         $order_date2 = $this->session->userdata('date2');                         
                     }           
                     $condition.= " and date between  '".$order_date1."' and '".$order_date2."'";   
                }else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             } 
        }
        else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-30 days"));
              $this->session->set_userdata('date','30 Days');
              $condition.= " and date between  '".$order_date2."' and '".$order_date1."' ";
              
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('userid');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }
        $config = array();
        $config["base_url"] = base_url() . "admin/sales/client";        
        $config["total_rows"] = $this->supportmodel->getRows('sales_client',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('sales_client',$config["per_page"], $page,'DESC',$condition);
        
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('users','userName', $id);
           if($regis){return  $regis->userName; } else {return 'NA'; }
        };
        $data['client'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last,phone,email,date', $id);
           return  $regis; 
        };
        $data['emp'] = $this->supportmodel->distinct_rows('sales_client','userid','ASC'); 
        $data['res'] = $this->supportmodel->distinct_rows('sales_client','login_id','ASC'); 
        $data['wallet'] = function($id){
           $regis = $this->supportmodel->wallet(array('login_id'=>$id,'status!='=>'Cancelled'));
           return  $regis; 
        };
        $data['page']=$page;
        $data['condition']=$condition;
        $this->load->view('admin/header',['page_title'=>'Listed Clients']);
        $this->load->view('admin/sales_client', $data);
        $this->load->view('admin/footer');
    }
    
    public function add_client(){ 
        $this->load->view('admin/header');
        $data['user'] = $this->supportmodel->select_rows('registration','id,username,first,last','ASC',"status='1'");  
        $this->load->view('admin/add_client',$data);
        $this->load->view('admin/footer');
    }
    
    public function insert_client(){
        $post['login_id'] = $this->input->post('login_id');
        $post['status'] = 'Pending';
        $post['date'] = date('Y-m-d');
        $post['userid'] = $this->session->userdata('user_id');
        $num = $this->supportmodel->getRows('sales_client',array('login_id'=>$post['login_id']));
        
        if($num==0){ 
            $this->supportmodel->insert('sales_client',$post);
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/sales/client');  
        }
        else {
            $this->session->set_flashdata('error','Already Exist userid.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/sales/add_client');            
        }
    }    
    
    public function delete_client(){
        $this->supportmodel->delete('sales_client',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect("admin/sales/client/{$this->input->post('page')}");  
    }
    
    public function client_approve(){        
        $this->supportmodel->update('sales_client',array('status'=>'Approved'),$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Approved.');
        $this->session->set_flashdata('error_class','alert-success');
         return redirect("admin/sales/client/{$this->input->post('page')}");  
    }
    
    public function performance($count=0){  
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $condition = "sales_client.status='Approved' and order_waybills.status='Complete' and order_waybills.awb_status NOT IN ('Not Picked')";
        $acon = "status='Complete' and awb_status NOT IN ('Not Picked')";
        $emp='0';
        if(!in_array("Sales Head", $GLOBALS['permission'])) { $emp= $this->session->userdata('user_id');  $condition.= " and sales_client.userid='".$emp."'";}
         
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply'); 
               //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and order_waybills.login_id='".$login_id."'";}
            
             //-----userid --------///
             if(!empty($this->input->post('userid'))){$userid = $this->input->post('userid'); $this->session->set_userdata('userid',$userid);}
             else { $userid= $this->session->userdata('userid');} 
             if(!empty($userid) && $userid!='All'){$condition.= " and sales_client.userid='".$userid."'"; $emp=$userid;}
            
                //-----lrnum --------///
             if(!empty($this->input->post('lrn'))){  $lrn = $this->input->post('lrn'); $this->session->set_userdata('lrn',$lrn);}
            else { $lrn = $this->session->userdata('lrn');}
            if(!empty($lrn)){ 
                $condition.= " and order_waybills.lrnum like '%".$lrn."%' ";
            }             
             //--------- Date----------//
             if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else { $date = $this->session->userdata('date');  }
             
            if(!empty($date) && $date!='All'){
                if($date=='Today'){ $order_date1 = date('Y-m-d'); }
                else if($date=='Yesterday'){ $order_date1 = date('Y-m-d',strtotime("-1 days")); } 
                else if($date=='7 Days'){ $order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-7 days")); }  
                else if($date=='30 Days'){ $order_date2 = date('Y-m-d',strtotime("+1 days"));  $order_date1 = date('Y-m-d',strtotime("-30 days")); } 
                else if($date=='This Month'){  $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';    $order_date2 = date('Y-m-d', strtotime('first day of next month'));; }  
                else if($date=='Last Month'){ $order_date1 = date('Y-m-d', strtotime('first day of last month')); $order_date2 = date('Y-m-d', strtotime('first day of this month'));  }       
                else {  $order_date1 = $this->input->post('date1');  $orde2 = $this->input->post('date2'); 
                        $order_date2 = date('Y-m-d',strtotime("+1 days $orde2")); 
                       $this->session->set_userdata('date1',$order_date1); $this->session->set_userdata('date2',$orde2);   } 
                $month = date('Y-m',strtotime($order_date1));  
                if($date=='Today' || $date=='Yesterday'){
                    $condition.= " and order_waybills.date like '%".$order_date1."%'";
                    $acon.= " and date like '%".$order_date1."%'";
                }
                else {
                     $condition.= " and order_waybills.date between  '".$order_date1."' and '".$order_date2."'";
                     $acon.= " and date between  '".$order_date1."' and '".$order_date2."'";
                }
            }
            else {$month = date('Y-m');  }
        }
        else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-30 days"));
              $this->session->set_userdata('date','30 Days');
              $condition.= " and order_waybills.date between  '".$order_date2."' and '".$order_date1."' ";
              $acon.= " and date between  '".$order_date2."' and '".$order_date1."' ";
              $month = date('Y-m',strtotime("-30 days"));
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('userid');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }
        $config = array();
        $config["base_url"] = base_url() . "admin/sales/performance";        
        $config["total_rows"] = $this->supportmodel->getRows_inner('sales_client','order_waybills','order_waybills.id','sales_client.login_id=order_waybills.login_id',$condition); 
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['order'] = $this->supportmodel->show_limit_inner('sales_client','order_waybills','sales_client.login_id,order_waybills.lrnum,order_waybills.date,order_waybills.awb_status,order_waybills.d_mode,order_waybills.ftopay,order_waybills.topay,order_waybills.cweight,order_waybills.lastpay',$config["per_page"], $page,'order_waybills.id','DESC','sales_client.login_id=order_waybills.login_id',$condition); 
        
        $data['client'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last', $id);
           return  $regis; 
        };
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('users','userName', $id);
           if($regis){return  $regis->userName; } else {return 'NA';}
        };
        if(!empty($emp)){$con= "userid='".$emp."'";}
        else {$con="1=1";}
        $data['emp'] = $this->supportmodel->distinct_rows('sales_client','userid','ASC'); 
        $data['res'] = $this->supportmodel->distinct_rows('sales_client','login_id','ASC',$con); 
        $data["sales"] = $this->supportmodel->inner_join_sum('sales_client','order_waybills','order_waybills.lastpay','sales_client.login_id=order_waybills.login_id',$condition); 
        $data["total"] = $this->supportmodel->inner_join_sum('sales_client','order_waybills','order_waybills.cweight','sales_client.login_id=order_waybills.login_id',$condition); 
        $data["month"] = $month;
        
        $data["asales"] = $this->supportmodel->invoice('order_waybills','lastpay',$acon); 
        $data["atotal"] = $this->supportmodel->invoice('order_waybills','cweight',$acon); 
        
        $data["target"] = $this->supportmodel->invoice('sales_target','target',array('userid'=>$emp,'month'=>$month));
        
        $this->load->view('admin/header',['page_title'=>'B2B Performance']);
        $this->load->view('admin/b2b_performance', $data);
        $this->load->view('admin/footer');
    }
    
    public function b2c_performance($count=0){  
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $condition = "sales_client.status='Approved' and  b2c_waybills.status NOT IN ('Not Picked')";
        $acon = "status NOT IN ('Not Picked')";
         $emp='0';
        if(!in_array("Sales Head", $GLOBALS['permission'])) { $emp= $this->session->userdata('user_id');  $condition.= " and sales_client.userid='".$emp."'";}
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply'); 
               //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and b2c_waybills.login_id='".$login_id."'";}
             
              //-----userid --------///
             if(!empty($this->input->post('userid'))){$userid = $this->input->post('userid'); $this->session->set_userdata('userid',$userid);}
             else { $userid= $this->session->userdata('userid');} 
             if(!empty($userid) && $userid!='All'){$condition.= " and sales_client.userid='".$userid."'"; $emp=$userid;}
            
                //-----lrnum --------///
             if(!empty($this->input->post('lrn'))){  $lrn = $this->input->post('lrn'); $this->session->set_userdata('lrn',$lrn);}
            else { $lrn = $this->session->userdata('lrn');}
            if(!empty($lrn)){ 
                $condition.= " and b2c_waybills.waybill like '%".$lrn."%' ";
            }             
             //--------- Date----------//
             if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else { $date = $this->session->userdata('date');  }
            
             if(!empty($date) && $date!='All'){
                if($date=='Today'){ $order_date1 = date('Y-m-d'); }
                else if($date=='Yesterday'){ $order_date1 = date('Y-m-d',strtotime("-1 days")); } 
                else if($date=='7 Days'){ $order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-7 days")); }  
                else if($date=='30 Days'){ $order_date2 = date('Y-m-d',strtotime("+1 days"));  $order_date1 = date('Y-m-d',strtotime("-30 days")); } 
                else if($date=='This Month'){  $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';    $order_date2 = date('Y-m-d', strtotime('first day of next month'));; }  
                else if($date=='Last Month'){ $order_date1 = date('Y-m-d', strtotime('first day of last month')); $order_date2 = date('Y-m-d', strtotime('first day of this month'));  }       
                else {  $order_date1 = $this->input->post('date1');  $orde2 = $this->input->post('date2'); 
                        $order_date2 = date('Y-m-d',strtotime("+1 days $orde2")); 
                       $this->session->set_userdata('date1',$order_date1); $this->session->set_userdata('date2',$orde2);   } 
                $month = date('Y-m',strtotime($order_date1));  
                if($date=='Today' || $date=='Yesterday'){
                    $condition.= " and b2c_waybills.date like '%".$order_date1."%'";
                    $acon.= " and date like '%".$order_date1."%'";
                }
                else {
                     $condition.= " and b2c_waybills.date between  '".$order_date1."' and '".$order_date2."'"; 
                     $acon.= " and date between  '".$order_date1."' and '".$order_date2."'"; 
                }
            }
            else {$month = date('Y-m');  }
        }
        else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-30 days"));
              $this->session->set_userdata('date','30 Days');
              $condition.= " and b2c_waybills.date between  '".$order_date2."' and '".$order_date1."' ";
              $month = date('Y-m',strtotime("-30 days"));
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('userid');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }
        $config = array();
        $config["base_url"] = base_url() . "admin/sales/b2c_performance";        
        $config["total_rows"] = $this->supportmodel->getRows_inner('sales_client','b2c_waybills','b2c_waybills.id','sales_client.login_id=b2c_waybills.login_id',$condition); 
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['order'] = $this->supportmodel->show_limit_inner('sales_client','b2c_waybills','sales_client.login_id,b2c_waybills.waybill,b2c_waybills.date,b2c_waybills.status,b2c_waybills.payment_mode,b2c_waybills.ftopay,b2c_waybills.topay,b2c_waybills.charged_weight,b2c_waybills.lastpay',$config["per_page"], $page,'b2c_waybills.id','DESC','sales_client.login_id=b2c_waybills.login_id',$condition); 
        
         $data['client'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last', $id);
           return  $regis; 
        };
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('users','userName', $id);
          if($regis){return  $regis->userName; } else {return 'NA';}
        };
        if(!empty($emp)){$con= "userid='".$emp."'";}
        else {$con="1=1";}
        $data['emp'] = $this->supportmodel->distinct_rows('sales_client','userid','ASC'); 
        $data['res'] = $this->supportmodel->distinct_rows('sales_client','login_id','ASC',$con); 
        $data["sales"] = $this->supportmodel->inner_join_sum('sales_client','b2c_waybills','b2c_waybills.lastpay','sales_client.login_id=b2c_waybills.login_id',$condition); 
        $data["total"] = $this->supportmodel->inner_join_sum('sales_client','b2c_waybills','b2c_waybills.charged_weight','sales_client.login_id=b2c_waybills.login_id',$condition); 
        
        $data["asales"] = $this->supportmodel->invoice('b2c_waybills','lastpay',$acon); 
        $data["atotal"] = $this->supportmodel->invoice('b2c_waybills','charged_weight',$acon); 
        
        $data["month"] = $month;
        $data["target"] = $this->supportmodel->invoice('sales_target','target',array('userid'=>$emp,'month'=>$month));
        $this->load->view('admin/header',['page_title'=>'B2C Performance']);
        $this->load->view('admin/b2c_performance', $data);
        $this->load->view('admin/footer');
    }
    
    public function summary($count=0){ 
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $condition = "sales_client.status='Approved' and order_waybills.awb_status NOT IN ('Not Picked')";
        $condition1 = "sales_client.status='Approved' and b2c_waybills.status NOT IN ('Not Picked')";
        $condition2 = "sales_client.status='Approved' and wallet.reason like '%Wallet Recharge%'";
        
        $econ=$tcon='1=1';
        $emp='0';
       
        if(!in_array("Sales Head", $GLOBALS['permission'])){
            $emp= $this->session->userdata('user_id');  
            $condition.= " and sales_client.userid='".$emp."'";
            $condition1.= " and sales_client.userid='".$emp."'";
            $condition2.= " and sales_client.userid='".$emp."'";
        }
        
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply'); 
               //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){
                 $condition.= " and order_waybills.login_id='".$login_id."'";
                 $condition1.= " and b2c_waybills.login_id='".$login_id."'";
                 $condition2.= " and wallet.login_id='".$login_id."'";
             }
               //-----userid --------///
             if(!empty($this->input->post('userid'))){$userid = $this->input->post('userid'); $this->session->set_userdata('userid',$userid);}
             else { $userid= $this->session->userdata('userid');} 
             if(!empty($userid) && $userid!='All'){
                 $condition.= " and sales_client.userid='".$userid."'";
                 $condition1.= " and sales_client.userid='".$userid."'";
                 $condition2.= " and sales_client.userid='".$userid."'";
                 $emp=$userid;
             }
            
             //--------- Date----------//
             if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else { $date = $this->session->userdata('date');  }
            
            if(!empty($date) && $date!='All'){
                if($date=='Today'){ $order_date1 = date('Y-m-d'); }
                else if($date=='Yesterday'){ $order_date1 = date('Y-m-d',strtotime("-1 days")); } 
                else if($date=='7 Days'){ $order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-6 days")); }  
                else if($date=='30 Days'){ $order_date2 = date('Y-m-d',strtotime("+1 days"));  $order_date1 = date('Y-m-d',strtotime("-29 days")); } 
                else if($date=='This Month'){  $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';    $order_date2 = date('Y-m-d', strtotime('first day of next month'));; }  
                else if($date=='Last Month'){ $order_date1 = date('Y-m-d', strtotime('first day of last month')); $order_date2 = date('Y-m-d', strtotime('first day of this month'));  }       
                else {  $order_date1 = $this->input->post('date1');  $orde2 = $this->input->post('date2'); 
                        $order_date2 = date('Y-m-d',strtotime("+1 days $orde2")); 
                       $this->session->set_userdata('date1',$order_date1); $this->session->set_userdata('date2',$orde2);   } 
                $month = date('Y-m',strtotime($order_date1));  
                if($date=='Today' || $date=='Yesterday'){
                    $condition.= " and order_waybills.date like '%".$order_date1."%'";
                    $condition1.= " and b2c_waybills.date like '%".$order_date1."%'";
                    $condition2.= " and wallet.date like '%".$order_date1."%'";
                    
                    $econ= " date like '%".$order_date1."%'";
                    $tcon= " date like '%".$order_date1."%'";
                }
                else {
                     $condition.= " and order_waybills.date between  '".$order_date1."' and '".$order_date2."'";  
                     $condition1.= " and b2c_waybills.date between  '".$order_date1."' and '".$order_date2."'"; 
                     $condition2.= " and wallet.date between  '".$order_date1."' and '".$order_date2."'";
                    
                     $econ= "date between  '".$order_date1."' and '".$order_date2."'"; 
                     $tcon= " date between  '".$order_date1."' and '".$order_date2."'"; 
                }
            }
            else {$month = date('Y-m');  }
        }
        else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-30 days"));
              $this->session->set_userdata('date','30 Days');
              $condition.= " and order_waybills.date between  '".$order_date2."' and '".$order_date1."' ";
              $condition1.= " and b2c_waybills.date between  '".$order_date2."' and '".$order_date1."' ";
              $condition2.= " and wallet.date between  '".$order_date2."' and '".$order_date1."' ";
              
              $econ= "date between  '".$order_date1."' and '".$order_date2."'"; 
              $tcon= " date between  '".$order_date1."' and '".$order_date2."'"; 
              
              $month = date('Y-m',strtotime("-30 days"));
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('userid');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }

        $data['client'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last', $id);
           return  $regis; 
        };
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('users','userName', $id);
           if($regis){$n=$regis->userName;} else {$n='NA';}
           return  $n; 
        };
        if(!empty($emp)){$con= "userid='".$emp."'";}
        else {$con="1=1";}
       
        $data['emp'] = $employ= $this->supportmodel->distinct_rows('sales_client','userid','ASC'); 
        $data['res'] = $this->supportmodel->distinct_rows('sales_client','login_id','ASC',$con); 
        
        $data["b2b_sales"] = $this->supportmodel->inner_join_sum('sales_client','order_waybills','order_waybills.lastpay','sales_client.login_id=order_waybills.login_id',$condition); 
        $data["b2c_sales"] = $this->supportmodel->inner_join_sum('sales_client','b2c_waybills','b2c_waybills.lastpay','sales_client.login_id=b2c_waybills.login_id',$condition1); 
        
        $data["wallet"] = $this->supportmodel->inner_join_sum('sales_client','wallet','wallet.amount','sales_client.login_id=wallet.login_id',$condition2);
        
        $data["b2b"] = $this->supportmodel->inner_join_sum('sales_client','order_waybills','order_waybills.cweight','sales_client.login_id=order_waybills.login_id',$condition); 
        $data["b2c"] = $this->supportmodel->inner_join_sum('sales_client','b2c_waybills','b2c_waybills.charged_weight','sales_client.login_id=b2c_waybills.login_id',$condition1); 
        
        $data["month"] = $month;
        $data["target"] = $this->supportmodel->invoice('sales_target','target',array('userid'=>$emp,'month'=>$month));
        
        $b2b_total = $this->supportmodel->invoice('order_waybills','cweight', $tcon." and awb_status NOT IN ('Not Picked')");
        $b2c_total = $this->supportmodel->invoice('b2c_waybills','charged_weight', $tcon." and status NOT IN ('Not Picked')");
         
        $data["awallet"] = $this->supportmodel->invoice('wallet','amount', $tcon." and reason like '%Wallet Recharge%'");
        $data["ab2b_sales"] = $this->supportmodel->invoice('order_waybills','lastpay', $tcon." and awb_status NOT IN ('Not Picked')");
        $data["ab2c_sales"] = $this->supportmodel->invoice('b2c_waybills','lastpay', $tcon." and status NOT IN ('Not Picked')");
        
        $data['all'] =   round(($b2c_total/1000000 + $b2b_total/1000),2);
        
        $data["arr"] = [];   
        foreach($employ as $employ){
            $t = $this->supportmodel->invoice('sales_target','target',array('userid'=>$employ->userid,'month'=>$month));
            $res= $this->supportmodel->show_condition('sales_client','ASC',array('userid'=>$employ->userid,'status'=>'Approved'));
            $total1= $sales=0;
            foreach($res as $res){
                $tcon= "login_id='".$res->login_id."' and ".$econ;
                $sales = $sales + $this->revenue($tcon);
                $total1 = $total1 + $this->load($tcon);
            }  
            if($t){ $per =  round($total1,2)*100/$t;}
            else{$per=0;}
             if($per>100){$per=100;}
             $item = array(
                      "id"  => $employ->userid,
                      "target" => $t,
                      "sales" =>round($sales,2),
                      "gain" =>round($total1,2),
                      'per' => round($per)
 		     );            
            array_push($data["arr"], $item); 
        } 
        $this->load->view('admin/header',['page_title'=>'Overall Performance']);
        $this->load->view('admin/summary', $data);
        $this->load->view('admin/footer');
    }
    
    public function report_client(){
        if(!empty($this->input->post('condition'))){ $condition= $this->input->post('condition');}
        else {$condition='1=1';}   
        echo '<table class="table table-bordered" id="report">
                <tr>
                 <th>Emp</th>
                    <th>Userid</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>status</th>
                    <th>Wallet Balance</th>
                </tr>'; 
        $key = $this->supportmodel->show_condition('sales_client','ASC',$condition); 
        foreach ($key as $key){ 
          $p = $this->supportmodel->find_col('registration','first,last,username,phone,email,date',$key->login_id);
          $u = $this->supportmodel->find_col('users','userName', $key->userid);
          $sum= $this->supportmodel->wallet(array('login_id'=>$key->login_id,'status!='=>'Cancelled')); 
          echo '<tr> 
                    <td>'.$u->userName.'</b></td> 
                    <td>'.$p->username.'</b></td>                        
                    <td>'.$p->first.' '.$p->last.'</td>     
                    <td>'.$p->phone.'</b></td> 
                    <td>'.$p->email.'</b></td> 
                    <td>'.date('d-M-Y',strtotime($p->date)).'</td> 
                    <td>'.$key->status.'</td> 
                    <td>'.round($sum,2).'</td>                     
                </tr>  ';
        }
         echo '</table>';
       $this->csv();       
   } 
   
   public function report($count=0){  
       if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        if(in_array("Sales Head", $GLOBALS['permission']) || in_array("Sales Report", $GLOBALS['permission'])) { $condition='1=1'; $table='registration';}
        else {$condition= "userid='".$this->session->userdata('user_id')."'"; $table='sales_client';}
        
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply');  
             //-----emp --------///
             if(!empty($this->input->post('userid'))){$userid = $this->input->post('userid'); $this->session->set_userdata('userid',$userid);}
             else { $userid= $this->session->userdata('userid');} 
             if(!empty($userid) && $userid!='All'){
                 $table='sales_client'; $condition= " userid='".$userid."'";}
             
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition= "id='".$login_id."'";}
             
             //-----month --------///
             if(!empty($this->input->post('month'))){ $this->session->set_userdata('month',$this->input->post('month'));}
        }
        else { $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('userid');
              $this->session->set_userdata('month',date('Y-m'));
             }
        $config = array();
        $config["base_url"] = base_url() . "admin/sales/report";        
        $config["total_rows"] = $this->supportmodel->getRows($table,$condition);
        $config["per_page"] = 20;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        if($table=='registration'){
          $data['code'] = $this->supportmodel->show_limit_col($table,'id,username',$config["per_page"], $page,'ASC',$condition);
        }
        else {$data['code'] = $this->supportmodel->show_limit_col($table,'*',$config["per_page"], $page,'ASC',$condition);
       }
        $data['user'] = function($id){
          $regis = $this->supportmodel->search_col('sales_client','userid', array('login_id'=>$id));
           if($regis){
                $reg = $this->supportmodel->find_col('users','userName',$regis->userid);
                if($reg){ return  $reg->userName;}else {return 'NA'; }
            }
           else {return 'NA'; }
        };
        $data['useremp'] = function($id){
            $reg = $this->supportmodel->find_col('users','userName',$id);
            if($reg){ return  $reg->userName;}else {return 'NA'; }
        };
        $data['plan'] = function($id){
            $reg = $this->supportmodel->search_col('buy_plan','plan,date,status',array('login_id'=>$id,'status'=>'Active'));
            if($reg){ return  array('plan'=>$reg->plan,'status'=>$reg->status,'date'=>date('d-M-Y',strtotime($reg->date)));}else {return array('plan'=>'NA','date'=>'NA','status'=>'NA');}
        };
        $data['client'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last,date,phone,state,email,wallet,capping', $id);
           return  $regis; 
        };
        $data['wallet'] = function($id){
           $regis = $this->supportmodel->wallet(array('login_id'=>$id,'status!='=>'Cancelled'));
           return  round($regis,2); 
        };
        $data['emp'] = $this->supportmodel->distinct_rows('sales_client','userid','ASC'); 
         if(in_array("Sales Head", $GLOBALS['permission'])) {$data['res'] = $this->supportmodel->distinct_rows('registration','id','ASC');}
         else { $data['res'] = $this->supportmodel->distinct_rows('sales_client','login_id','ASC',array('userid'=>$this->session->userdata('user_id'))); }
        
        $data['revenue'] = function($tcon){
            return $this->revenue($tcon);
        };
        $data['nrevenue'] = function($tcon){
            return $this->nrevenue($tcon);
        };
        $data['load'] = function($tcon){           
            return $this->load($tcon);
        };
        $data['ship'] = function($tcon){           
            return $this->ship($tcon);
        };
        $data['nload'] = function($tcon){           
            return $this->nload($tcon);
        };
        $data['first'] = function($tcon){            
            return $this->first($tcon);
        };
        $data['table']=$table;
        $data['condition']=$condition;
        $this->load->view('admin/header',['page_title'=>'Sales Reports']);
        $this->load->view('admin/sales_report', $data);
        $this->load->view('admin/footer');
    }
    public function report_download(){
       $condition = $this->input->post('condition');
       $table = $this->input->post('table');
       $month = $this->input->post('month');
       if($month==date('Y-m')){ $tm='this';}else{$tm=  date('M Y',strtotime($month));}
        echo '<table class="table table-bordered" id="report">
                <tr>';
                    if(in_array("Sales Head", $GLOBALS['permission'])) {echo '<th>Emp</th>';  }
                    echo '<th>Userid</th>
                           <th>Type</th>
                           <th>Capping</th>
                          <th>Name</th>
                          <th>Contact No</th>
                          <th>Email Id</th>
                          <th>State</th>
                          <th>Joining Date</th>
                          <th>Active Plan</th>
                          <th>Plan Activated On</th>
                          <th>Plan Status</th>
                          <th>First Shipped on	</th>
                          <th>Wallet Balance</th>
                           <th>Yesterdays Revenue</th>
                          <th>Revenue in last 7 days</th>
                          <th>Revenue in '.$tm.' month</th>
                          
                          <th>Yesterdays Load (In Ton)</th>
                          <th>Load in last 7 days(In Ton)</th>
                          <th>Load in '.$tm.' month(In Ton)</th>
                          <th>Shipments in '.$tm.' month</th>
                          
                          <th>Not Picked Load in '.$tm.' month(In Ton)</th>
                          <th>Not Picked Revenue in '.$tm.' month</th>
                </tr>'; 
                 $yesterday= date("Y-m-d", strtotime("yesterday")); 
                 $day= date('d');
                 $mon = "date like '%".date('Y-m')."%'";
                 if($day>7){ $date1 = date('Y-m-d',strtotime("+1 days"));  $date2 = date('Y-m-d',strtotime("-6 days")); 
                       $con7= " date between '".$date2."' and '".$date1."'"; 
                 } else { $con7=$mon;} 
                 if($table=='registration'){ $key = $this->supportmodel->select_rows('registration','id','ASC',$condition);  $log='id';}
                 else {$key = $this->supportmodel->select_rows('sales_client','login_id','ASC',$condition);  $log='login_id';}
                 
                 if($month!=date('Y-m')){ $mon = "date like '%".$month."%'";}
                 foreach ($key as $key){ 
                   $p = $this->supportmodel->find_col('registration','username,first,last,date,phone,state,email,wallet,capping',$key->$log);
              
               $u1 = $this->supportmodel->search_col('sales_client','userid', array('login_id'=>$key->$log));
               if($u1){
                    $u = $this->supportmodel->find_col('users','userName', $u1->userid);
                     if($u){$emp=$u->userName;}else {$emp='NA';}
               }
               else {$emp='NA';}
              
               $sum= $this->supportmodel->wallet(array('login_id'=>$key->$log,'status!='=>'Cancelled'));
               if($sum!=0){$sum= round($sum);}
               
               $reg = $this->supportmodel->search_col('buy_plan','plan,date,status',array('login_id'=>$key->$log,'status'=>'Active'));
              if($reg){ $plan =  $reg->plan; $pdate =  date('d-M-Y',strtotime($reg->date));$pstatus =  $reg->status;} 
              else {$plan =$pstatus= $pdate = 'NA'; }
               
               echo '<tr>'; 
                    if(in_array("Sales Head", $GLOBALS['permission'])) {echo ' <td>'.$emp.'</b></td> ';  }
                    echo '<td>'.$p->username.'</b></td>  
                    <td>'.$p->wallet.'</b></td>  
                    <td>'.$p->capping.'</b></td>  
                    <td>'.$p->first.' '.$p->last.'</td>     
                    <td>'.$p->phone.'</b></td> 
                    <td>'.$p->email.'</b></td> 
                    <td>'.$p->state.'</b></td> 
                    <td>'.date('d-M-Y',strtotime($p->date)).'</td> 
                    <td>'. $plan.'</td> 
                    <td>'. $pdate.'</td> 
                      <td>'. $pstatus.'</td> 
                    <td>'.$this->first("login_id='".$key->$log."'").'</td>  
                    <td>'. $sum.'</td> 
                    <td>'. $this->revenue("login_id='".$key->$log."' and date like '%".$yesterday."%'").'</td>    
                    <td>'. $this->revenue("login_id='".$key->$log."' and ".$con7).'</td>    
                    <td>'. $this->revenue("login_id='".$key->$log."' and ".$mon).'</td>   
                    <td>'. $this->load("login_id='".$key->$log."' and date like '%".$yesterday."%'").'</td>    
                    <td>'. $this->load("login_id='".$key->$log."' and ".$con7).'</td>    
                    <td>'. $this->load("login_id='".$key->$log."' and ".$mon).'</td> 
                    <td>'. $this->ship("login_id='".$key->$log."' and ".$mon).'</td> 
                    <td>'. $this->nload("login_id='".$key->$log."' and ".$mon).'</td>
                    <td>'. $this->nrevenue("login_id='".$key->$log."' and ".$mon).'</td>  
                </tr>  '; 
        }
         echo '</table>';
       $this->csv('sales_report');       
   } 
   public function datewise($count=0){  
       if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $condition='1=1';
        $table='sales_client';
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply');  
             //-----emp --------///
             if(!empty($this->input->post('userid'))){$userid = $this->input->post('userid'); $this->session->set_userdata('userid',$userid);}
             else { $userid= $this->session->userdata('userid');} 
             if(!empty($userid) && $userid!='All'){
              $condition= " userid='".$userid."'";}
              
             //-----date --------///
             if(!empty($this->input->post('date1')) && !empty($this->input->post('date2'))){ 
                 $this->session->set_userdata('date1',$this->input->post('date1'));
                 $this->session->set_userdata('date2',$this->input->post('date2'));
             }
        }
        else {
              $this->session->unset_userdata('userid');
              $this->session->set_userdata('date1',date('Y-m-d'));
              $this->session->set_userdata('date2',date('Y-m-d'));
        }
        $config = array();
        $config["base_url"] = base_url() . "admin/sales/datewise";        
        $config["total_rows"] = $this->supportmodel->distinct_getRows($table,'userid',$condition);
        $config["per_page"] = 20;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit_distinct($table,'userid',$config["per_page"], $page,'ASC',$condition);
        $data['emp'] = $this->supportmodel->distinct_rows('sales_client','userid','ASC'); 

        $data['user'] = function($id){
           $reg = $this->supportmodel->find_col('users','userName',$id);
            if($reg){ return  $reg->userName;}else {return 'NA'; }            
        };
        $data['load'] = function($emp,$date){
            $res= $this->supportmodel->show_condition('sales_client','ASC',array('userid'=>$emp,'status'=>'Approved'));
            $total=0;
            foreach($res as $res){
                $tcon= "login_id='".$res->login_id."' and date like '%".$date."%'";
                $total = $total + $this->load($tcon);
            }  
            return round($total,2);
        }; 
        
        $data['ship'] = function($emp,$date){
            $res= $this->supportmodel->show_condition('sales_client','ASC',array('userid'=>$emp,'status'=>'Approved'));
            $total=0;
            foreach($res as $res){
                $tcon= "login_id='".$res->login_id."' and date like '%".$date."%'";
                $total = $total + $this->ship($tcon);
            }  
            return round($total,2);
        };
        $data['target'] = function($emp,$date){
            $res= $this->supportmodel->search_col('daily_target','ton',array('userid'=>$emp,'date'=>$date));
            if($res){$ton=$res->ton;}else{$ton=0;} 
            return $ton;
        };
        $data['condition']=$condition;
        $this->load->view('admin/header',['page_title'=>'Datewise Sales Reports']);
        $this->load->view('admin/datewise', $data);
        $this->load->view('admin/footer');
    }
    public function datewise_download(){
       $condition = $this->input->post('condition');
       $start = $this->input->post('date1');
       $end = $this->input->post('date2');
        echo '<table class="table table-bordered" id="report">
                <tr>
                    <th>Emp</th>
                    <th>Date</th>
                    <th>Target</th>
                    <th>Tonnage</th>
                    <th>LR/AWB No</th>
                </tr>'; 
                $key = $this->supportmodel->distinct_rows('sales_client','userid','ASC',$condition); 
                foreach($key as $key){
                   $u = $this->supportmodel->find_col('users','userName', $key->userid);
                   if($u){$emp=$u->userName;}else {$emp='NA';}
                      
                   echo '<tr>
                     <td>'.$emp.'</b></td>
                      <td colspan="4"></td>
                    </tr>  '; 
                   $date= date ("Y-m-d", strtotime("-1 day", strtotime($start)));
                   while (strtotime($date) < strtotime($end)) {
                       $date = date ("Y-m-d", strtotime("+1 day", strtotime($date)));
                       $res= $this->supportmodel->show_condition('sales_client','ASC',array('userid'=>$key->userid,'status'=>'Approved'));
                       $total=$ship=0;
                       foreach($res as $res){
                          $tcon= "login_id='".$res->login_id."' and date like '%".$date."%'";
                          $total = $total + $this->load($tcon);
                          $ship = $ship + $this->ship($tcon);
                       }  
                       $res1= $this->supportmodel->search_col('daily_target','ton',array('userid'=>$key->userid,'date'=>$date));
                       if($res1){$ton=$res1->ton;}else{$ton=0;} 
                       echo '<tr><td></td>
                       <td>'.$date.'</b></td>
                        <td>'.$ton.'</b></td>
                       <td>'.round($total,2).'</td>
                       <td>'.round($ship,2).'</td>   
                       </tr>  ';   
                   }
                }
         echo '</table>';
       $this->csv('datewise_report');       
   } 
    public function first($tcon) {
        $date='';
        $b2b = $this->supportmodel->search_col('order_waybills','date', $tcon." and awb_status NOT IN ('Not Picked')",'ASC');
        if($b2b){ $date = date('d M Y',strtotime($b2b->date));}
        else {
            $b2c = $this->supportmodel->search_col('b2c_waybills','date', $tcon." and status NOT IN ('Not Picked')",'ASC');
            if($b2c){$date = date('d M Y',strtotime($b2c->date));   }            
        }
        return $date;       
    }
    
    public function load($tcon){
        $b=$c=0;
        $b2b_total = $this->supportmodel->invoice('order_waybills','cweight', $tcon." and awb_status NOT IN ('Not Picked')");
        $b2c_total = $this->supportmodel->invoice('b2c_waybills','charged_weight', $tcon." and status NOT IN ('Not Picked')");
        if($b2b_total){ $b = $b2b_total/1000;}
        if($b2c_total){ $c = $b2c_total/1000000;}
        return round($b+$c,2);
    }
    public function nload($tcon){
        $b=$c=0;
        $b2b_total = $this->supportmodel->invoice('order_waybills','cweight', $tcon." and awb_status IN ('Not Picked')");
        $b2c_total = $this->supportmodel->invoice('b2c_waybills','charged_weight', $tcon." and status IN ('Not Picked')");
        if($b2b_total){ $b = $b2b_total/1000;}
        if($b2c_total){ $c = $b2c_total/1000000;}
        return round($b+$c,2);
    }
    
    public function ship($tcon){
        $b2b_total = $this->supportmodel->getRows('order_waybills', $tcon." and awb_status NOT IN ('Not Picked')");
        $b2c_total = $this->supportmodel->getRows('b2c_waybills', $tcon." and status NOT IN ('Not Picked')");
        return round($b2b_total+$b2c_total,2);
    }
    public function revenue($tcon){
        $b2b_total = $this->supportmodel->invoice('order_waybills','lastpay', $tcon." and awb_status NOT IN ('Not Picked')");
        $b2c_total = $this->supportmodel->invoice('b2c_waybills','lastpay', $tcon." and status NOT IN ('Not Picked')");
        return round($b2b_total+$b2c_total,2);
    }
    public function nrevenue($tcon){
        $b2b_total = $this->supportmodel->invoice('order_waybills','lastpay', $tcon." and awb_status IN ('Not Picked')");
        $b2c_total = $this->supportmodel->invoice('b2c_waybills','lastpay', $tcon." and status IN ('Not Picked')");
        return round($b2b_total+$b2c_total,2);
    }
    
    ///---------------- Daily Target -------------//
     public function daily_target($count=0){  
        $condition= "userid='".$this->session->userdata('user_id')."'";
        $config = array();
        $config["base_url"] = base_url() . "admin/sales/daily_target";        
        $config["total_rows"] = $this->supportmodel->getRows('daily_target',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('daily_target',$config["per_page"], $page,'Desc',$condition);
        
        $this->load->view('admin/header',['page_title'=>'Daily Sales Target']);
        $this->load->view('admin/daily_target', $data);
        $this->load->view('admin/footer');
    }
    
    public function add_daily_target(){ 
        $this->load->view('admin/header');
        $this->load->view('admin/add_daily_target');
        $this->load->view('admin/footer');
    }
    
    public function insert_daily_target(){
        $post['ton'] = $this->input->post('ton');
        $post['date'] = date('Y-m-d');
        $post['userid'] = $this->session->userdata('user_id');
        $num = $this->supportmodel->getRows('daily_target',array('userid'=>$post['userid'],'date'=>$post['date']));
        
        if($num==0){ 
            $this->supportmodel->insert('daily_target',$post);
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/sales/daily_target');  
        }
        else {
            $this->session->set_flashdata('error','Already Exist Target For this date.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/sales/add_daily_target');            
        }
    }   
}