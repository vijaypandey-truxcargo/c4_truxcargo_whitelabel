<?php include 'Secure.php';
class Cn extends Secure{
    function __construct() {
        parent::__construct();
        $this->load->model('admin/supportmodel');
        $this->load->helper('file');
    }
    public function index($count=0){  
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $condition = "b2b_memo_billing.method='Credit Note' and  b2b_memo_billing.prefix!=''";
        $condition1 = "b2c_memo_billing.method='Credit Note' and  b2c_memo_billing.prefix!=''";
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply'); 
               //-----login --------///
            if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
            else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){
                $condition.= " and b2b_billing.login_id='".$login_id."'";
                $condition1.= " and b2c_billing.login_id='".$login_id."'";                
            }
            
            //-----notes --------///
            if(!empty($this->input->post('notes'))){                 
                $condition.= " and b2b_memo_billing.notes like '%".$this->input->post('notes')."%' ";
                $condition1.= " and b2c_memo_billing.notes like '%".$this->input->post('notes')."%' ";
            } 

             ///--------- invoice no------------//
             if(!empty($this->input->post('inv'))){
                  $ina = explode('/',$this->input->post('inv'));
                  $size = sizeof($ina); 
                  if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $condition.= " and b2b_billing.invoice_no like '%".$inv_no."%' and b2b_billing.title like '%".$title."%' ";
                  $condition1.= " and b2c_billing.invoice_no like '%".$inv_no."%' and b2c_billing.title like '%".$title."%' ";
              } 
              
             ///--------- cno------------//
             if(!empty($this->input->post('cno'))){
                  $ina = explode('/',$this->input->post('cno'));
                  $size = sizeof($ina); 
                  if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $condition.= " and b2b_memo_billing.cno like '%".$inv_no."%' and b2b_memo_billing.prefix like '%".$title."%' ";
                  $condition1.= " and b2c_memo_billing.cno like '%".$inv_no."%' and b2c_memo_billing.prefix like '%".$title."%' ";
              }   
            //--------- Date----------//
            if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else { $date = $this->session->userdata('date');  }
            
            if(!empty($date) && $date!='All'){
                if($date=='Today'){ $order_date1 = date('Y-m-d'); $condition.= " and b2b_memo_billing.date like '%".$order_date1."%'"; $condition1.= " and b2c_memo_billing.date like '%".$order_date1."%'";  }
                else if($date=='Yesterday'){ $order_date1 = date('Y-m-d',strtotime("-1 days")); $condition.= " and b2b_memo_billing.date like '%".$order_date1."%'";$condition1.= " and b2c_memo_billing.date like '%".$order_date1."%'";  } 
                else if($date=='7 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days")); $order_date2 = date('Y-m-d',strtotime("-7 days"));  $condition.= " and b2b_memo_billing.date between  '".$order_date2."' and '".$order_date1."'"; $condition1.= " and b2c_memo_billing.date between  '".$order_date2."' and '".$order_date1."'";  }  
                else if($date=='30 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days"));  $order_date2 = date('Y-m-d',strtotime("-30 days"));  $condition.= " and b2b_memo_billing.date between  '".$order_date2."' and '".$order_date1."'";  $condition1.= " and b2c_memo_billing.date between  '".$order_date2."' and '".$order_date1."'";  } 
                else if($date=='This Month'){  $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';    $order_date2 = date('Y').'-'.$m.'-31';  $condition.= " and b2b_memo_billing.date between  '".$order_date1."' and '".$order_date2."'";  $condition1.= " and b2c_memo_billing.date between  '".$order_date1."' and '".$order_date2."'"; }  
                else if($date=='Last Month'){ $order_date1 = date('Y-m-d', strtotime('first day of last month'));     $order_date2 = date('Y-m-d', strtotime('last day of last month'));   $condition.= " and b2b_memo_billing.date between  '".$order_date1."' and '".$order_date2."'"; $condition1.= " and b2c_memo_billing.date between  '".$order_date1."' and '".$order_date2."'";  }       
                else { $order_date1 = $this->input->post('date1');  $order_date2 = $this->input->post('date2'); 
                  $condition.= " and b2b_memo_billing.date between  '".$order_date1."' and '".$order_date2."'";
                  $condition1.= " and b2c_memo_billing.date between  '".$order_date1."' and '".$order_date2."'";
                  $this->session->set_userdata('date1',$order_date1); $this->session->set_userdata('date2',$order_date2); 
                } 
                $month = date('Y-m',strtotime($order_date1)); 
            }
            else {$month = date('Y-m');  }
        }
        else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-30 days"));
              $this->session->set_userdata('date','30 Days');
              $condition.= " and b2b_memo_billing.date between  '".$order_date2."' and '".$order_date1."' ";
              $condition1.= " and b2c_memo_billing.date between  '".$order_date2."' and '".$order_date1."' ";
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('notes');
              $this->session->unset_userdata('cn');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }
      
        $config = array();
        $config["base_url"] = base_url() . "admin/cn/index";        
        $config["total_rows"] = $this->supportmodel->getRows_inner('b2b_billing','b2b_memo_billing','b2b_memo_billing.id','b2b_memo_billing.invoice_no=b2b_billing.id',$condition); 
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['memo'] = $this->supportmodel->show_limit_inner('b2b_billing','b2b_memo_billing','b2b_memo_billing.invoice_no,b2b_memo_billing.amount,b2b_memo_billing.notes,b2b_memo_billing.date,b2b_memo_billing.id,b2b_memo_billing.cno,b2b_memo_billing.prefix,b2b_billing.login_id,b2b_billing.title,b2b_billing.invoice_no,b2b_billing.company',$config["per_page"], $page,'b2b_memo_billing.id','DESC','b2b_memo_billing.invoice_no=b2b_billing.id',$condition); 
        $data['memo1'] = $this->supportmodel->show_limit_inner('b2c_billing','b2c_memo_billing','b2c_memo_billing.invoice_no,b2c_memo_billing.amount,b2c_memo_billing.notes,b2c_memo_billing.date,b2c_memo_billing.id,b2c_memo_billing.cno,b2c_memo_billing.prefix,b2c_billing.login_id,b2c_billing.title,b2c_billing.invoice_no,b2c_billing.company',$config["per_page"], $page,'b2c_memo_billing.id','DESC','b2c_memo_billing.invoice_no=b2c_billing.id',$condition1); 
       
        $data["total"] = $this->supportmodel->inner_join_sum('b2b_billing','b2b_memo_billing','b2b_memo_billing.amount','b2b_memo_billing.invoice_no=b2b_billing.id',$condition) +$this->supportmodel->inner_join_sum('b2c_billing','b2c_memo_billing','b2c_memo_billing.amount','b2c_memo_billing.invoice_no=b2c_billing.id',$condition1);
      
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,company', $id);
           return  $regis; 
        };
        $data['condition'] = $condition;
        $data['condition1'] = $condition1;
        $data['key'] = $this->supportmodel->select_rows('registration','id,username,company','ASC'); 
        $this->load->view('admin/header',['page_title'=>'Credit Note']);
        $this->load->view('admin/credit_note', $data);
        $this->load->view('admin/footer');
    }
    
    public function loadinv() {
        $service = $this->input->post('service');
        $key =  $this->supportmodel->select_rows($service.'_billing','invoice_no,id,title,login_id','DESC');
        echo '<option value=""> Select Any One</option>';
        foreach($key as $key){
            echo '<option value="'.$key->id.'">'.$key->title.$key->invoice_no.'('.$this->wconfig->uprefix.$key->login_id.')</option>';
        }
    }
    
    public function loadgst() {
        $service = $this->input->post('service');
        $id = $this->input->post('bill');
        $key =  $this->supportmodel->find_col($service.'_billing','login_id',$id);
        $user =  $this->supportmodel->find_col('registration','gstpercentage',$key->login_id);
        echo $user->gstpercentage;
    }
    
    public function create_cn(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Create CN']); 
        $key['cn'] = $this->supportmodel->search_col('b2b_memo_billing','cno',array('method'=>'Credit Note','prefix!='=>''));
        $key['cn1'] = $this->supportmodel->search_col('b2c_memo_billing','cno',array('method'=>'Credit Note','prefix!='=>''));
        $key['bill'] = $this->supportmodel->select_rows('b2b_billing','invoice_no,id,title,login_id','DESC');
        $key['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username', $id);
           return  $regis->username; 
        };
        $this->load->view('admin/create_cn', $key);
        $this->load->view('admin/footer');  
    }
    public function save_cn() {
        $service = $this->input->post('tservice'); 
        $post['invoice_no'] = $this->input->post('invoice_no');
        $post['prefix'] = $prefix = $this->input->post('prefix');
        $post['cno'] = $cn = $this->input->post('cno');
        $post['date'] = $this->input->post('date');
        $post['notes'] = implode(',',$this->input->post('service'));
        $post['amount'] = $this->input->post('total');
        $post['method'] = 'Credit Note';
        
        $invoice =  $this->supportmodel->find_col($service.'_billing','id,unpaid,paid,login_id,title,invoice_no',$post['invoice_no']);
        $user = $this->supportmodel->find_col('registration','gstpercentage,gstpre,wallet,first,last,email',$invoice->login_id); 
        $debit = $post['amount'];          
        $tinv='';
        if($user->wallet=='Prepaid' || $service=='b2c'){
            ////--------wallet CN----////
            $wal['reason']=  $post['notes'];
            $wal['login_id']= $invoice->login_id;
            $wal['amount']= $debit;
            $wal['date']= date('Y-m-d H:i:s');
            $wal['status']= 'Confirm';
            $wal['transaction'] = $prefix.$cn;
            $wal['add_by']=  $this->session->userdata('admin_user')->userName; 
            $tinv=  $this->supportmodel->insert('wallet',$wal);
          }
          else{              
            $data['paid'] = $invoice->paid + $debit;
            $data['unpaid'] = round($invoice->unpaid) - round($debit);
            if($data['unpaid']==0){$data['status']='Paid';}
            $this->supportmodel->update('b2b_billing',$data,$invoice->id);
          }
         $post['tinv'] = $tinv;
         $id= $this->supportmodel->insert($service.'_memo_billing',$post);
          $this->load->helper('email_configuration');
            $subject = 'CN against Invoice NO :'.$invoice->title.$invoice->invoice_no;
            $htmlContent = '<p>Dear '.html_escape((string) $user->first).',</p>';
            $htmlContent .= '<p>We issued CN number '.html_escape((string) $prefix).html_escape((string) $cn).' for the sum of Rs. '.html_escape((string) $debit).' with reference to invoice number '.html_escape((string) $invoice->title).html_escape((string) $invoice->invoice_no).'.</p>';
             $htmlContent .= '<p>You are requested to acknowledge the receipt of the letter.</p><p>Please feel free to contact us @ +91-'. html_escape((string) $this->wconfig->phone).'</p><br><p>Thank You,<br> Warm Regards,<br> '. html_escape((string) $this->wconfig->company).' TEAM</p>';

            $sent = false;
            if ($id) {
                $sent = send_configured_email($user->email, $subject, $htmlContent);
                if (!$sent) {
                    log_message('error', 'Credit note notification email failed for CN ID '.(int) $id.'.');
                }
            }
            if (!$id) {
                $msg1 = 'Credit note could not be saved. No notification email was sent.';
            } elseif ($sent) {
                $msg1 = 'Credit note created and notification email accepted by server.';
            } else {
                $msg1 = 'Credit note created, but notification email could not be sent.';
            }
             $msg = '<h6 class="text-center mb-3">'.$msg1.'</h6>';
              $button = $id ? '<a href="'.base_url("admin/cn/cn_info/{$id}/{$service}").'" class="btn btn-primary">View CN</a>' : '<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>'; 
             echo '<div class="modal-content">
                   <div class="modal-header">
                     <h4 class="modal-title"><strong> Order Info</strong></h4>
                   </div>             
                   <div class="modal-body">
                      <div class="row">
                        <div class="col-lg-12"><div class="form-group">'.$msg.'</div></div>                       
                      </div>    
                   </div>
                   <div class="modal-footer">'.$button.'</div> </div>';
    }
    
    public function cn_info($id,$service) {
        $this->load->view('admin/header',['page_title'=>'Credit Note']);
        $data['memo'] = $memo = $this->supportmodel->find($service.'_memo_billing',$id);
        $data['invoice'] = $this->supportmodel->find($service.'_billing',$memo->invoice_no);
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','gstpercentage',$id);
         return  $regis; 
        };
        $data['code'] = function($state){
           $add = $this->supportmodel->search_col('state_code','scode',"state='".$state."' and scode!=''");
           if(!empty($add)){$code = $add->scode;}else {$code = 'NA';}
           return  $code; 
        };
        $data['service']=$service;
        $this->load->view('admin/cn_info',$data);
        $this->load->view('admin/footer');
    }
    
    public function weight_recon(){
        $id = $this->input->post('id');
        $weight = $this->input->post('weight');
        $data = $this->supportmodel->find('weight_recon',$id); 
        $post['charged_weight'] =$weight;
        $order = $this->supportmodel->search_col('order_waybills','awb_status,login_id,panel,rate,fsc,freight,rov,oda,cod,handling,docket,lastpay,gst,fm,abc,green,lm,discount,date,cweight,id',array('lrnum'=>$data->awb));
        $invoice =  $this->supportmodel->search_col('b2b_billing','id,unpaid,paid',"lr like '%".$data->awb."%'");
        
        $user = $this->supportmodel->find_col('registration','gstpercentage,gstpre,wallet,first,last,email',$order->login_id); 
        $price= $order->rate;  
        $fsc = $order->fsc*100/$order->freight;
        $charge = $price*$post['charged_weight'];
        $fuel = $charge*$fsc/100;
        if(empty($order->rov)){$rov=0;}else{$rov=$order->rov;}
        if(empty($order->oda)){$oda=0;}else{$oda=$order->oda;}
        if(empty($order->cod)){$cod=0;}else{$cod=$order->cod;}
        if(empty($order->fm)){$fm=0;}else{$fm=$order->fm;}
        if(empty($order->abc)){$abc=0;}else{$abc=$order->abc;}
        if(empty($order->green)){$green=0;}else{$green=$order->green;}
        if(empty($order->lm)){$lm=0;}else{$lm=$order->lm;}
        if(empty($order->discount)){$discount=0;}else{$discount=$order->discount;}
        if(empty($order->handling)){$handling=0;}else{$handling=$order->handling;}
        $subtotal = $charge + $fuel + $rov + $oda + $order->docket + $handling + $cod + $green + $fm + $abc + $lm -$discount;
        $suffix= $this->suffix_date( $order->login_id,$order->date);
        if(!empty($suffix)){$b2bpanel= $order->panel." ".$suffix;}
        else {$b2bpanel= $order->panel;}
                        
        $min = $this->mincost($b2bpanel, $order->login_id);
        if($subtotal<$min){$subtotal=$min;} 
        
        if($order->gst>0 || !empty($order->gst)){ $gst = $subtotal*$user->gstpercentage/100;} else {$gst=0;}
        $total1 = $subtotal +  $gst;
        $total = round($total1);          
        
        $debit= round($order->lastpay -$total); 
        if($order->awb_status=='RTO'){$debit = 2*$debit;}
        ///-----------------------weight recon-----------------------////
          $post['amount'] = $total; 
          $post['reply'] = 'Settle';
          $post['previous'] = $data->previous.'(Amt : '.$data->amount.' Weight : '.$data->charged_weight.')';
          $post['add_by']=  $this->session->userdata('admin_user')->userName;
          $this->supportmodel->update('weight_recon',$post,$id);   
          ////--------wallet deduction----////
          $wal['login_id']= $order->login_id;
          $wal['amount']= $debit;
          $wal['date']= date('Y-m-d H:i:s');
          $wal['status']= 'Confirm';
          $wal['transaction'] = $data->awb;
          $wal['add_by']= $this->session->userdata('admin_user')->userName;
        if($debit>0){
          $tinv='';
          if($user->wallet=='Prepaid'){
            ////--------wallet CN----////
            $wal['reason']=  'Refund For CN of LR No : '.$data->awb;            
            $tinv=  $this->supportmodel->insert('wallet',$wal);
          }
          
          $memo['invoice_no'] = $invoice->id;
          $memo['date'] = date('Y-m-d');
          $memo['amount'] = $debit;
          $memo['tinv'] = $tinv;
          $memo['lr'] =  $data->awb;        
          $this->supportmodel->insert('cn_pro',$memo);     
          $this->supportmodel->update('order_waybills',array('cweight'=>$weight),$order->id); 
          
          $msg = 'Successfully Created CN !';         
          $this->session->set_flashdata('error', $msg);
          $this->session->set_flashdata('error_class','alert-success');
        }
        else if($weight>$order->cweight || round($total)>round($order->lastpay)){
            if(date('m')>3){$title = "DN/".date('Y')."-".substr((date('Y')+1),2,3)."/";} 
            else {  $title = "DN/".(date('Y')-1)."-".substr((date('Y')),2,3)."/";}
            $de = $this->supportmodel->search_col('debit_note','debit_no'); 
            $num3 = $this->supportmodel->getRows('debit_note',array('title'=>$title,'debit_no'=>1)); 
            if($num3==0){$debit_no=1;}
            else{ $debit_no = $de->debit_no+1; } 
            if($user->wallet=='Prepaid'){$unpaid=0;$status='Paid';}
            else{$unpaid=$$debit;$status='Unaid';}
            
            $post1['login_id'] = $order->login_id;
            $post1['invoice_no'] = $invoice->id;
            $post1['debit_no'] = $debit_no;
            $post1['title'] = $title;
            $post1['particular'] = "Weight Settlement For LR No :".$post['awb'];
            $post1['amount'] = $debit;
            $post1['unpaid'] = $unpaid;
            $post1['status'] = $status;
            $post1['date'] = date('Y-m-d');
            $post1['slab'] = 'B2B';
            $this->supportmodel->insert('debit_note',$post1); 
            
            if($user->wallet=='Prepaid'){
              ////--------wallet CN----////
              $wal['reason']=  'Debit For Debit Note of LR No : '.$data->awb;            
              $tinv=  $this->supportmodel->insert('wallet',$wal);
            }
            $this->supportmodel->update('order_waybills',array('cweight'=>$weight),$order->id); 
            $msg = 'Successfully Created Debit Note !';         
            $this->session->set_flashdata('error', $msg);
            $this->session->set_flashdata('error_class','alert-success');
        }
        else {
            $this->session->set_flashdata('error', "Cant Create CN for This LR");
           $this->session->set_flashdata('error_class','alert-danger');
        }        
      return redirect("admin/weight/reply/{$id}");
    }
    public function cn_pro($count=0){  
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $condition = "cn_pro.amount>0";
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply'); 
               //-----login --------///
            if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
            else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and b2b_billing.login_id='".$login_id."'";}
            
            //-----notes --------///
            if(!empty($this->input->post('lr'))){                 
                $condition.= " and cn_pro.lr like '%".$this->input->post('lr')."%' ";
            } 
             ///--------- invoice no------------//
             if(!empty($this->input->post('inv'))){
                  $ina = explode('/',$this->input->post('inv'));
                  $size = sizeof($ina); 
                  if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $condition.= " and b2b_billing.invoice_no like '%".$inv_no."%' and b2b_billing.title like '%".$title."%' ";
              } 
               
            //--------- Date----------//
            if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else { $date = $this->session->userdata('date');  }
            
            if(!empty($date) && $date!='All'){
                if($date=='Today'){ $order_date1 = date('Y-m-d'); $condition.= " and cn_pro.date like '%".$order_date1."%'";  }
                else if($date=='Yesterday'){ $order_date1 = date('Y-m-d',strtotime("-1 days")); $condition.= " and cn_pro.date like '%".$order_date1."%'";  } 
                else if($date=='7 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days")); $order_date2 = date('Y-m-d',strtotime("-7 days"));  $condition.= " and cn_pro.date between  '".$order_date2."' and '".$order_date1."'";  }  
                else if($date=='30 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days"));  $order_date2 = date('Y-m-d',strtotime("-30 days"));  $condition.= " and cn_pro.date between  '".$order_date2."' and '".$order_date1."'";  } 
                else if($date=='This Month'){  $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';    $order_date2 = date('Y').'-'.$m.'-31';    $condition.= " and cn_pro.date between  '".$order_date1."' and '".$order_date2."'";  }  
                else if($date=='Last Month'){ $order_date1 = date('Y-m-d', strtotime('first day of last month'));     $order_date2 = date('Y-m-d', strtotime('last day of last month'));   $condition.= " and cn_pro.date between  '".$order_date1."' and '".$order_date2."'";  }       
                else { $order_date1 = $this->input->post('date1');  $order_date2 = $this->input->post('date2');  $condition.= " and cn_pro.date between  '".$order_date1."' and '".$order_date2."'";  $this->session->set_userdata('date1',$order_date1); $this->session->set_userdata('date2',$order_date2);   } 
                $month = date('Y-m',strtotime($order_date1));                
            }
            else {$month = date('Y-m');  }
        }
        else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-30 days"));
              $this->session->set_userdata('date','30 Days');
              $condition.= " and cn_pro.date between  '".$order_date2."' and '".$order_date1."' ";
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('lr');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }
        $config = array();
        $config["base_url"] = base_url() . "admin/cn/cn_pro";        
        $config["total_rows"] = $this->supportmodel->getRows_inner('b2b_billing','cn_pro','cn_pro.id','cn_pro.invoice_no=b2b_billing.id',$condition); 
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['memo'] = $this->supportmodel->show_limit_inner('b2b_billing','cn_pro','cn_pro.invoice_no,cn_pro.amount,cn_pro.lr,cn_pro.date,cn_pro.id,b2b_billing.login_id,b2b_billing.title,b2b_billing.invoice_no',$config["per_page"], $page,'cn_pro.id','DESC','cn_pro.invoice_no=b2b_billing.id',$condition); 
        $data["total"] = $this->supportmodel->inner_join_sum('b2b_billing','cn_pro','cn_pro.amount','cn_pro.invoice_no=b2b_billing.id',$condition); 
      
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,company', $id);
           return  $regis; 
        };
        $data['condition'] = $condition;
        $data['key'] = $this->supportmodel->select_rows('registration','id,username,company','ASC'); 
        $this->load->view('admin/header',['page_title'=>'Credit Note Processing']);
        $this->load->view('admin/cn_pro', $data);
        $this->load->view('admin/footer');
    }
    
    public function delete_cnpro(){
        $id = $this->input->post('id');
        $memo = $this->supportmodel->find_col('cn_pro','tinv',$id); 
        $tinv = $memo->tinv;
        if(!empty($tinv)){ $this->supportmodel->delete('wallet',$tinv);   }          
        $this->supportmodel->delete('cn_pro',$id);          
        
         $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect("admin/cn/cn_pro/");  
    } 
    
    public function report(){
        $condition = $this->input->post('condition');
        $condition1 = $this->input->post('condition1');
        echo '<table class="table table-bordered" id="report">
               <tr>
                    <th>UserId</th> 
                     <th>Party Name</th> 
                    <th>Date </th>
                    <th>CN No</th>
                    <th>Particulars</th>
                    <th>Amount</th>
                    <th>Invoice No </th>    
               </tr>'; 
        $memo = $this->supportmodel->inner_join('b2b_billing','b2b_memo_billing','b2b_memo_billing.invoice_no,b2b_memo_billing.amount,b2b_memo_billing.notes,b2b_memo_billing.date,b2b_memo_billing.id,b2b_memo_billing.cno,b2b_memo_billing.prefix,b2b_billing.login_id,b2b_billing.title,b2b_billing.invoice_no,b2b_billing.company','b2b_memo_billing.invoice_no=b2b_billing.id',$condition); 
        $memo1 = $this->supportmodel->inner_join('b2c_billing','b2c_memo_billing','b2c_memo_billing.invoice_no,b2c_memo_billing.amount,b2c_memo_billing.notes,b2c_memo_billing.date,b2c_memo_billing.id,b2c_memo_billing.cno,b2c_memo_billing.prefix,b2c_billing.login_id,b2c_billing.title,b2c_billing.invoice_no,b2c_billing.company','b2c_memo_billing.invoice_no=b2c_billing.id',$condition1); 
       
        foreach ($memo1 as $res){
             $regis = $this->supportmodel->find_col('registration','username',$res->login_id);
            echo '<tr> 
                    <td>'.$regis->username.'</td>
                    <td>'.str_replace(',',' ',$res->company).'</td>
                    <td>'.date('d-M-Y',strtotime($res->date)).'</td>     
                    <td>'.$res->prefix.$res->cno.'</td>
                    <td>'.str_replace(',',' ',$res->notes).'</td>
                    <td>'.$res->amount.'</td>  
                    <td>'.$res->title.$res->invoice_no.'</td>    
                 </tr>  ';
        }
        foreach ($memo as $res){
             $regis = $this->supportmodel->find_col('registration','username',$res->login_id);
            echo '<tr> 
                    <td>'.$regis->username.'</td>
                    <td>'.str_replace(',',' ',$res->company).'</td>
                    <td>'.date('d-M-Y',strtotime($res->date)).'</td>     
                    <td>'.$res->prefix.$res->cno.'</td>
                    <td>'.str_replace(',',' ',$res->notes).'</td>
                    <td>'.$res->amount.'</td>  
                    <td>'.$res->title.$res->invoice_no.'</td>    
                 </tr>  ';
        }
        echo '</table>';
        $this->csv('CN');       
   } 
   ////------------------ Debit Note ----------------------------//
   
    public function debit_note($count=0){
         if($count==='all'){$this->session->unset_userdata('apply');$count=0;} 
         $this->load->view('admin/header',['page_title'=>'Debit Note']);          
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
             $condition = "1=1";
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";} 
             
            //-----notes --------///
            if(!empty($this->input->post('notes'))){                 
                $condition.= " and particular like '%".$this->input->post('notes')."%' ";
            } 
             ///--------- invoice no------------//
             if(!empty($this->input->post('inv'))){
                  $ina = explode('/',$this->input->post('inv'));
                  $size = sizeof($ina); 
                   if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $d = $this->supportmodel->search_col('b2b_billing','id',array('title'=>$title,'invoice_no'=>$inv_no)); 
                  if($d){ $inv_id=$d->id;}
                  else{$d = $this->supportmodel->search_col('b2c_billing','id',array('title'=>$title,'invoice_no'=>$inv_no));$inv_id=$d->id;}
                  $condition.= " and invoice_no like '%".$inv_id."%'";
              } 
              
             ///--------- dno------------//
             if(!empty($this->input->post('cno'))){
                  $ina = explode('/',$this->input->post('cno'));
                  $size = sizeof($ina); 
                  if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $condition.= " and debit_no like '%".$inv_no."%' and title like '%".$title."%' ";
              }   
             
             //--------- Date----------//
             if(!empty($this->input->post('date'))){ $date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else {$date = $this->session->userdata('date');}
           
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
                     $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));                     
                     $condition.= " and date between  '".$order_date1."' and '".$date2."'";   
                } else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             } 
         }  
       else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-30 days"));
              $this->session->set_userdata('date','30 Days');
              $condition= "date between  '".$order_date2."' and '".$order_date1."'";
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
       }
        
        $config = array();
        $config["base_url"] = base_url() . "admin/cn/debit_note";
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $config["total_rows"] = $this->supportmodel->getRows('debit_note',$condition);
        $data['code'] = $this->supportmodel->show_limit('debit_note',$config["per_page"], $page, 'DESC',$condition);
        
        $this->pagination->initialize($config);   	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
        $data["total"] = $this->supportmodel->invoice('debit_note','amount',$condition) ;
      
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,company', $id);
           return  $regis; 
        };
        $data['inv'] = function($id,$slab){
            if($slab=='B2C'){$table='b2c_billing';}else{$table='b2b_billing';}
           $sh = $this->supportmodel->find_col($table,'title,invoice_no', $id);
           return  $sh; 
        };
        $data['condition'] = $condition;
        $data['key'] = $this->supportmodel->select_rows('registration','id,username,company','ASC'); 
        $data['condition'] = $condition;
        $this->load->view('admin/debit_note', $data);
        $this->load->view('admin/footer');
    }
    public function dn_info($id) {
        $this->load->view('admin/header',['page_title'=>'Debit Note']);
        $data['memo'] = $memo = $this->supportmodel->find('debit_note',$id);
         if($memo->slab=='B2C'){$table='b2c_billing';}else{$table='b2b_billing';}
        
        $data['invoice'] = $this->supportmodel->find($table,$memo->invoice_no);
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','gstpercentage',$id);
         return  $regis; 
        };
        $data['code'] = function($state){
           $add = $this->supportmodel->search_col('state_code','scode',"state='".$state."' and scode!=''");
           if(!empty($add)){$code = $add->scode;}else {$code = 'NA';}
           return  $code; 
        };
        $data['previous'] = $this->supportmodel->search_col('debit_note','id',array('id<'=>$id)); 
        $data['next'] = $this->supportmodel->search_col('debit_note','id',array('id>'=>$id),'ASC'); 
        $this->load->view('admin/dn_info',$data);
        $this->load->view('admin/footer');
    }
    public function report_debit_note(){
        $condition = $this->input->post('condition');
        echo '<table class="table table-bordered" id="report">
               <tr>
                    <th>UserId</th> 
                    <th>Party Name</th> 
                    <th>Date </th>
                    <th>DN No</th>
                    <th>Particulars</th>
                    <th>Amount</th>
                    <th>Invoice No </th>    
               </tr>'; 
        $memo = $this->supportmodel->show_condition('debit_note','DESC',$condition); 
        foreach ($memo as $res){
            if($res->slab=='B2C'){$table='b2c_billing';}else{$table='b2b_billing';}
            $inv = $this->supportmodel->find_col($table,'title,invoice_no',$res->invoice_no);
             $regis = $this->supportmodel->find_col('registration','username,company',$res->login_id);
            echo '<tr> 
                    <td>'.$regis->username.'</td>
                    <td>'.str_replace(',',' ',$regis->company).'</td>
                    <td>'.date('d-M-Y',strtotime($res->date)).'</td>     
                    <td>'.$res->title.$res->debit_no.'</td>
                    <td>'.str_replace(',',' ',$res->particular).'</td>
                    <td>'.$res->amount.'</td>  
                    <td>'.$inv->title.$inv->invoice_no.'</td>    
                 </tr>  ';
        }
       
        echo '</table>';
       $this->csv('Debit_Note');       
   } 
}