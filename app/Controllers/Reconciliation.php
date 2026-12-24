<?php include("Secure.php");
class Reconciliation extends Secure{
    function __construct() {
        parent::__construct();  
    }
    public function index($mode='Open',$count=0){  
        $this->upper('Weight Reconciliation'); 
        if($this->user->status==0){   return redirect('dashboard/profile');}       
        $condition= "login_id= '".$this->session->userdata('login_id')."'"; 
        $this->session->set_userdata('status',$mode);
        if($mode=='Open' || $mode=='all'){$mode='Open';$condition.= "  and status=''"; }
        else if($mode=='Pending'){$condition.= " and status IN ('Open','Pending')";}
        else {$condition.= " and status='Close'";}
        
        if(!empty($this->input->post('clear')) || $count==='all'){ $count=0; 
           $this->session->unset_userdata('date');
            $this->session->unset_userdata('status'); 
              $this->session->unset_userdata('submit'); 
        }       
        else if(!empty($this->input->post('submit')) || !empty($this->session->userdata('submit'))){  
            $this->session->set_userdata('submit','submit');  
            
             ///----------- awb-------///
            if(!empty($this->input->post('awb'))){$condition.= " and awb='".$this->input->post('awb')."'"; }
           
             //--------- Date----------//
            if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
            else { $date = $this->session->userdata('date');  }
            
            if(!empty($date) && $date!='All'){    
               if($date=='Today'){ $order_date = date('Y-m-d');   $condition.= " and date like '%".$order_date."%'"; }
               else if($date=='Yesterday'){$order_date = date('Y-m-d',strtotime("-1 days")); $condition.= " and date like '%".$order_date."%'"; } 
               else if($date=='7 Days'){$order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-7 days"));  }  
               else if($date=='30 Days'){ $order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-30 days"));  } 
               else if($date=='This Month'){ $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';   $order_date2 = date('Y').'-'.$m.'-31';  }  
               else if($date=='Last Month'){  $order_date1 = date('Y-m-d', strtotime('first day of last month'));  $order_date2 = date('Y-m-d', strtotime('last day of last month'));}       
               else {  
                 $order_date1 = $this->input->post('date1');             
                 $order_date2 = $this->input->post('date2');  
                
                 $this->session->set_userdata('date1',$order_date1);
                 $this->session->set_userdata('date2',$order_date2);
                 $order_date2 = date('Y-m-d',strtotime($order_date2."+1 days"));
               }  
                if(!empty($order_date1) && !empty($order_date2)){
                   $condition.=" and date between  '".$order_date1."' and '".$order_date2."'"; 
                }
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }  
        } 
         else {
            $order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-30 days")); 
            $condition.= " and date between  '".$order_date1."' and '".$order_date2."'";        
            $this->session->set_userdata('date','30 Days');
            $this->session->unset_userdata('status');
            $this->session->unset_userdata('submit');          
        } 
        
        $config = array();
        $config["base_url"] = base_url() . "reconciliation/index/".$mode;
        $config["total_rows"] = $data['total']=$this->supportmodel->getRows('weight_recon',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
     
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data["key"] = $this->supportmodel->show_limit('weight_recon',$config["per_page"], $page,'DESC',$condition); 
        $data['order'] = function($awb,$wallet){ 
             return $this->order_info($awb,$wallet);
        };     
        $data['top']= $this->discrepancy($condition);
        $this->load->view('weight_reconciliation',$data);  
        $this->load->view('footer');   
    }
    
    public function dispute(){
        $id = $this->input->post('id');
        $data =  $this->supportmodel->find('weight_recon',$id); 
        echo '
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="color: #7939CC"><b>Create Dispute</b></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>'. form_open_multipart('reconciliation/create_dispute',['class'=>'rate_form']).'
                 <input type="hidden" name="id" value="'.$id.'">
             <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group">
                           <label class="control-label mb-1">Subject</label>
                           <p>Weight Exception raised against the tracking no- '.$data->awb.'</p>
                        </div>
                        <div class="form-group">
                            <label class="control-label mb-1">Description</label>
                            <textarea class="form-control mt-1" rows="5" placeholder="Please Enter Description" name="detail" required="required"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="control-label mt-1">Attachment</label>
                            <input type="file" name="image" class="form-control w-100 rounded-pill lh-lg">
                             <small>(Max size: 100KB)</small>
                        </div>
                    </div> 
                 </div>    
            </div>
            <div class="modal-footer">
                <input type="submit" id="submit" value="Submit" class="btn btn-primary">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>                
            </div>'. form_close().'
            </div>';
    }   
     
    public function create_dispute() {
        $id = $this->input->post('id');
        $post['detail'] = $this->input->post('detail');
        $post['status'] = 'Open';
        $config =['upload_path' => './uploads/weight', 'max_size'=>'100', 'allowed_types' => 'jpg|jpeg|png|gif'];
        $this->load->library('upload',$config);
        $upload1='';
        if(!empty($_FILES["image"]["name"])) {             
            $this->load->library('upload', $config);  
            if($this->upload->do_upload('image')){ 
               $data = $this->upload->data();  
               $post['uimage']=$data["file_name"]; 
             }
             else {  $upload1= $this->upload->display_errors();}
        } 
        if(empty($upload1)){ 
           $this->supportmodel->update('weight_recon',$post,$id); 
           $this->session->set_flashdata('error','Successfully Create Dispute.');
           $this->session->set_flashdata('error_class','alert-success');
        }
        else {
            $this->session->set_flashdata('error',$upload1);
           $this->session->set_flashdata('error_class','alert-danger');           
        }        
        return redirect("reconciliation/"); 
    }
    
    public function reply($id){
        $this->upper('Dispute Reply');
        $key['data'] = $this->supportmodel->search('weight_recon',array('id'=> $id));
        $key['reply'] = $this->supportmodel->show_condition('wreply','ASC',array('ticket_id'=> $id));
        $this->load->view('weight_reply',$key); 
        $this->load->view('footer'); 
    }
    public function submit_reply(){
        $post['ticket_id'] = $this->input->post('ticket_id'); 
        $post['user'] = $this->input->post('user'); 
        $post['answer'] = $this->input->post('answer');
        $post['date'] = date('Y-m-d H:i:s');
        $config =['upload_path' => './uploads/weight','max_size'=>'100', 'allowed_types' => 'jpg|jpeg|png'];
        $this->load->library('upload',$config);
        $upload1='';
        if(!empty($_FILES["image"]["name"])) {           
            if($this->upload->do_upload('image')){ $data = $this->upload->data(); $post['image']=$data["file_name"]; }
             else {  $upload1= $this->upload->display_errors();}
        }
        if(!empty($post['answer']) && empty($upload1)){
           $this->supportmodel->insert('wreply',$post);
           $this->supportmodel->update('weight_recon',array('status'=>'Open'),$post['ticket_id']);
           $msg = 'Successfully Submit Reply !'; $color='green';
           $img = '<img src="'.base_url('assets/images/tick-green.jpg').'">';
        }
        else { $msg = $upload1;  $color='red';$img = '<img src="'.base_url('assets/images/cross.png').'">';}   
        $msg1= $img.'<h6 class="text-center mb-3" style="color:'.$color.'">'.$msg.'</h6>';  
        echo '<div class="modal-content">
                <div class="modal-header"><h4 class="modal-title"><strong> </strong></h4> </div>             
                <div class="modal-body">
                 <div class="row">
                    <div class="col-lg-12"> <div class="form-group">'.$msg1.'</div></div>                       
                 </div>    
                </div>
                <div class="modal-footer my-2">
                    <a href="'.base_url("reconciliation/reply/{$post['ticket_id']}").'" class="btn btn-success m-auto lh-lg w-50 btn-green-gradient">Close</a>
                </div>
             </div>'; 
    }
    
    
    public function discrepancy($condition='') {
        if(empty($condition)){ 
            $order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-30 days")); 
            $condition= "login_id= '".$this->session->userdata('login_id')."'  and date between  '".$order_date1."' and '".$order_date2."'"; 
        }       
        $res = $this->supportmodel->select_rows('weight_recon','charged_weight,weight,awb,wallet,previous','Desc',$condition);
        $total = $acc=$accept=0;
        foreach ($res as $res){
          if(empty($res->wallet)){ $w = $res->charged_weight/1000 -$res->weight/1000; }
          else{
              $num = $this->supportmodel->getRows('b2b_billing',"lr like '%".$res->awb."%'");
              $order = $this->supportmodel->search_col('order_waybills','cweight',"lrnum ='".$res->awb."'");  
              
              if($num>0){ $acc = $res->charged_weight - $order->cweight;} 
              if(!empty($res->previous)){
                  $pp= explode('Weight :',$res->previous);
                  $p = $pp[1];
                  if(!empty($p)){
                      if(sizeof($pp)==2){$pre= str_replace(')','',$p); }
                      else { $pre = explode(')',$p)[0];}
                     if(is_numeric($pre)){
                      $w = trim($pre)- $res->weight;                      
                     $acc = $pre - $res->charged_weight;
                     } else { echo $p;}
                  }
                  else {  $w = $res->charged_weight -$res->weight;  }
              }
              else {  $w = $res->charged_weight -$res->weight;   }
              $accept = $accept +$acc;
          }
          $total = $total + $w;
        }
        $show['total']= round($total,2);
        $show['acc']= round($accept,2);
        $show['reject']= round(($total-$accept),2);
        return $show;
    }
     public function sop(){
        $this->upper('SOP Of Weight Reconciliation');
        $this->load->view('weight_sop'); 
        $this->load->view('footer'); 
    }
   
    public function report(){
        $condition = "login_id='".$this->session->userdata('login_id')."'";
        $key = $this->supportmodel->show_condition('weight_recon','DESC',$condition);        
        echo '<table class="table table-bordered" id="report">
                <tr>
                    <th width="10%">Date</th>
                    <th>AWB/LR Number</th> 
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Order Id</th>
                     <th>Payment Mode</th>
                    <th> Order Total</th>
                    <th> Shipping Details</th>
                    <th> Weight</th>
                    <th> Dimensions </th>
                    <th>Vol. Weight  </th>
                    <th>Initial Amt  </th>
                    <th> Charged  Weight</th>
                    <th> Charged  Amt</th>
                    <th>Shipment Status</th> 
                     <th>Previous Info</th> 
                    <th>Ticket Status</th> 
                 </tr>'; 
        $i=0; 
        foreach ($key as $key){$i++; 
        $info = $this->order_info($key->awb,$key->wallet);
        $count = explode(',',$info['count']); $length = explode(',',$info['length']); $width = explode(',',$info['width']); $height = explode(',',$info['height']);
        $vol=$qty=0; $dimension='';
        for($j=0;$j<sizeof($count);$j++){
           if(!empty($count[$j])){
             $qty = $qty + $count[$j];
             $dimension.=$count[$j].':'.$length[$j].'x'.$width[$j].'x'.$height[$j].'-'; 
             $vol= $vol + $count[$j]*$length[$j]*$width[$j]*$height[$j]/$info['divisor']; 
          }
        }  
        echo '<tr> 
                    <td>'.date('d-m-Y',strtotime($key->date)).'</td>
                    <td>'.$key->awb.'</td>
                    <td>'.str_replace(',',' ',$info['name']).'</td>
                    <td>'.$qty.'</td> 
                    <td>'.str_replace(',',' ',$info['order_id']).'</td>
                    <td>'.$info['mode'].'</td> 
                     <td> Rs. '.round($info['order_total'],2).'</td>     
                    <td>'.$info['panel'].'</td>
                    <td>'.round($key->weight,2).' '.$info['unit'].'</td> 
                    <td>'.$dimension.' cm</td>    
                    <td>'.round($vol,2).' '.$info['unit'].'</td>     
                     <td>'.$key->pre_amt.'</td>
                    <td>'.round($key->charged_weight,2).' '.$info['unit'].'</td>
                    <td>'.round($key->amount,2).'</td>
                    <td>'.$info['status'].'</td>
                    <td>'.$key->previous.'</td>
                    <td>'.$key->status.'</td>
                </tr>  ';
        }
        echo '</table>';         
        $this->csv('weight');       
   } 
}