<?php include 'Secure.php';
class NDR extends Secure{
    function __construct() {  parent::__construct(); }     
     
    public function index($count=0){  
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'All NDR']);
        $config = array();
        $config["base_url"] = base_url()."admin/ndr/index";   
        $condition = "status='Open'";
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
            $this->session->set_userdata('apply','apply');           
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
             
             ///--------- lr no------------//
             if(!empty($this->input->post('lrn'))){  $lrn = $this->input->post('lrn'); $this->session->set_userdata('lrn',$lrn);}
             else { $lrn = $this->session->userdata('lrn');}
             if(!empty($lrn)){ 
                $ee= explode(' ',$lrn);
                $lrnum='';
                foreach ($ee as $ee){
                  if(empty($lrnum)){ $lrnum= "'".$ee."'";}
                  else { $lrnum= $lrnum.",'".$ee."'";} 
                }
                $condition.= " and awb in (".$lrnum.")";
              }
              else {$this->session->unset_userdata('lrn');}
             ///----------- status-------///
             if(!empty($this->input->post('status'))){ $status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status = $this->session->userdata('status');}  
             if(!empty($status) && $status != 'All'){$condition.= " and status='".$status."'";}
            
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
            $date1 = date('Y-m-d');
            $this->session->set_userdata('date','Today');
            $condition.= " and date like '%".$date1."%'";
            $this->session->unset_userdata('lrn');
            $this->session->unset_userdata('status');
            $this->session->unset_userdata('login_id');
            $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }       
        $config["total_rows"] = $this->supportmodel->getRows('ndr',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4; 
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['res'] = $this->supportmodel->show_limit('ndr',$config["per_page"], $page,'DESC',$condition);   
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,username',$id);
           if($regis){ return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; }
           else{ return 'NA';}
       };
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/ndr',$data);
        $this->load->view('admin/footer');
    } 
    
     
    
    public function pending($count=0){  
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'All NDR']);
        $config = array();
        $config["base_url"] = base_url()."admin/ndr/pending";   
        $condition = "status='Pending'";
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
            $this->session->set_userdata('apply','apply');           
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
             
             ///--------- lr no------------//
             if(!empty($this->input->post('lrn'))){  $lrn = $this->input->post('lrn'); $this->session->set_userdata('lrn',$lrn);}
             else { $lrn = $this->session->userdata('lrn');}
             if(!empty($lrn)){ 
                $ee= explode(' ',$lrn);
                $lrnum='';
                foreach ($ee as $ee){
                  if(empty($lrnum)){ $lrnum= "'".$ee."'";}
                  else { $lrnum= $lrnum.",'".$ee."'";} 
                }
                $condition.= " and awb in (".$lrnum.")";
              }
              else {$this->session->unset_userdata('lrn');}
             ///----------- status-------///
             if(!empty($this->input->post('status'))){ $status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status = $this->session->userdata('status');}  
             if(!empty($status) && $status != 'All'){$condition.= " and status='".$status."'";}
            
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
            $date1 = date('Y-m-d');
            $this->session->set_userdata('date','Today');
            $condition.= " and date like '%".$date1."%'";
            $this->session->unset_userdata('lrn');
            $this->session->unset_userdata('status');
            $this->session->unset_userdata('login_id');
            $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }       
        $config["total_rows"] = $this->supportmodel->getRows('ndr',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4; 
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['res'] = $this->supportmodel->show_limit('ndr',$config["per_page"], $page,'DESC',$condition);   
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,username',$id);
           if($regis){ return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; }
           else{ return 'NA';}
       };
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/ndr',$data);
        $this->load->view('admin/footer');
    } 
    
    public function reply(){
        $id = $this->input->post('id');
        $data = $this->supportmodel->find('ndr',$id); 
        if($data->status=='Open'){ $se = '<option value="Open">Open</option><option value="Pending">Pending</option><option value="Closed">Closed</option>  ';}
        else {$se = '<option value="Pending">Pending</option><option value="Reopen">Re-Open</option><option value="Closed">Closed</option>  ';}             
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> Tracking ID : #'.$data->awb.'</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                   <div class="row">                                        
                        <div class="col-md-12">                          
                         <label class=" mt-20">Status</label>
                          <select class="form-control form-white" name="status" id="status" required="required">'.$se.'
                            </select>
                            <span class="alert-danger mt-20" id="error"></span>
                        </div>
                        <div class="col-md-12">                          
                         <label class=" mt-20">Remark</label>
                          <textarea class="form-control form-white" id="remark" name="remark">'.$data->remark.'</textarea>
                            <span class="alert-danger mt-20" id="error1"></span>
                        </div>
                    </div>                
            </div>';
        echo ' <div class="modal-footer">                
                 <input type="button" onclick="submit('.$data->id.')" value="Submit" class="btn btn-primary">
                 <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>    
            </div>';        
    }
    
    public function submit(){
       $status = $this->input->post('status');
       $post['remark'] = $this->input->post('status');
       $id = $this->input->post('id');        
       if($status=='Closed'){ $this->supportmodel->delete('ndr',$id); }
       else { 
           if($status=='Reopen'){$post['status']='Open'; $post['comment']='';}
           else {$post['status']=$status;}
            $this->supportmodel->update('ndr',$post,$id);
       }      
       echo 'Successfully Updated.';
    }
}