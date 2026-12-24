<?php include 'Secure.php';
class Order extends Secure{
    function __construct() { parent::__construct();}
    public function bulk_mps() {
        if (!in_array('B2B Order', $GLOBALS['permission'])) {
            return redirect('admin/login/dashboard');
        }
        $data = ['lrnums'=>'', 'error'=>''];
        if ($this->input->method() === 'post') {
            $input = $this->input->post('lrnums');
            $data['lrnums'] = is_string($input) ? trim($input) : '';
            $numbers = array_values(array_unique(array_filter(array_map('trim', explode(',', $data['lrnums'])), 'strlen')));
            if (empty($numbers)) {
                $data['error'] = 'Enter at least one LR number.';
            } else {
                $this->load->helper('mps');
                $shipments = [];
                $missing = [];
                foreach ($numbers as $lrnum) {
                    $order = $this->supportmodel->search_col('order_waybills', 'customer_id,pickup,order_id,waybills,lrnum,panel,count', ['lrnum'=>$lrnum]);
                    if (!$order) {
                        $missing[] = $lrnum;
                        continue;
                    }
                    $shipments[] = [
                        'order'=>$order,
                        'pieces'=>mps_pieces($order),
                        'address'=>$this->supportmodel->find_col('address', 'city', $order->customer_id),
                        'pickup'=>$this->supportmodel->find_col('pickup', 'city', $order->pickup)
                    ];
                }
                if (!empty($missing)) {
                    $data['error'] = 'LR numbers not found: '.implode(', ', $missing).'. Please correct these and generate again.';
                } else {
                    $this->load->view('admin/bulk_mps_labels', ['shipments'=>$shipments]);
                    return;
                }
            }
        }
        $this->load->view('admin/header', ['page_title'=>'Bulk MPS Generate']);
        $this->load->view('admin/bulk_mps', $data);
        $this->load->view('admin/footer');
    }
    public function index($count=0){  
        $this->job_process();
        if(!in_array("B2B Order", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        if($count==='today'){$count=0; $this->session->set_userdata('apply','filter'); } 
        $this->load->view('admin/header',['page_title'=>'All Order']);
          if(is_array($this->session->userdata('status'))){$this->session->set_userdata('status','All');}
          if(is_array($this->session->userdata('panel'))){$this->session->set_userdata('panel','All');}
        $config = array();
        $config["base_url"] = base_url()."admin/order/index";   
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
          if($this->session->userdata('apply')=='filter' && empty($this->input->post('apply'))){ $date = 'Today';  $this->session->set_userdata('date',$date); 
              $this->session->unset_userdata('payment');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('panel');
              $this->session->unset_userdata('status');
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
          }
          else if($this->input->post('apply')=='Search'){ $this->session->unset_userdata('date');
              $this->session->unset_userdata('payment');
              $this->session->unset_userdata('status');
              $this->session->unset_userdata('panel');
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
          else{ $this->session->set_userdata('apply','apply');}
           $condition = "status='Complete'";
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
             ///-------- payment ---------///
             if(!empty($this->input->post('payment'))){ $payment = $this->input->post('payment'); $this->session->set_userdata('payment',$payment);}
             else { $payment = $this->session->userdata('payment');}          
             if(!empty($payment) && $payment!='All'){
               if($payment=='To-Pay'){$condition.= " and topay='Yes'";   }
               else if($payment=='Franchise-ToPay'){$condition.= " and ftopay='Yes'";   }
               else { $condition.= " and d_mode like '%".$payment."%' and topay='' and ftopay=''"; } 
             }
           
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
                $condition.= " and (lrnum in (".$lrnum.") or waybills like '%".$lrn."%' )";
              }
              else {$this->session->unset_userdata('lrn');}
             ///----------- status-------///
             if(!empty($this->input->post('status'))){ $status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status = $this->session->userdata('status');}  
             if(!empty($status) && $status != 'All'){$condition.= " and awb_status='".$status."'";}
             
             ///----------- panel-------///
             if(!empty($this->input->post('panel'))){ $panel = $this->input->post('panel'); $this->session->set_userdata('panel',$panel);}
             else { $panel = $this->session->userdata('panel');}  
             if(!empty($panel) && $panel != 'All'){ $condition.= " and panel='".$panel."'"; }
             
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
                     $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));  
                     $condition.= " and date between  '".$order_date1."' and '".$date2."'";  
                }else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }            
         }
         
         else { 
              $date1 = date('Y-m-d');
             // $this->session->set_userdata('date','Today');
               $this->session->set_userdata('date','All');
               $condition = "status='Complete'";
            //$condition= "date like '%".$date1."%' and status='Complete'";
               $this->session->unset_userdata('panel');
              $this->session->unset_userdata('payment');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('status');
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }
       
       $config["total_rows"] = $this->supportmodel->getRows('order_waybills',$condition);
       $config["per_page"] = 20;
       $config["uri_segment"] = 4; 
       $this->pagination->initialize($config);        
       $page = is_numeric($count) ? max(0, (int) $count) : 0;	
       $data["count"] = $count;
       $data["links"] = $this->pagination->create_links();
       $col ='inv,waybills,login_id,id,lrnum,awb_status,date,order_id,d_mode,pickup,amount,topay,ftopay,panel,profit,service_id,add_by';
       $key = $this->supportmodel->show_limit_col('order_waybills',$col,$config["per_page"], $page,'DESC',$condition);   
      
      $data["arr"] = [];              
       foreach ($key as $view){    
              if($view->topay=='Yes'){$mode= 'To-Pay';} 
              else  if($view->ftopay=='Yes'){$mode= 'Franchise-ToPay';} 
              else if($view->d_mode=='Prepaid'){ $mode='Prepaid';} else{$mode='COD';}
              $pick = $this->supportmodel->find_col('pickup','city,state', $view->pickup); 
              $service = $this->supportmodel->find_col('service','name', $view->service_id);
              $item = array(
                      "lrnum"    => $view->lrnum,
                      "id"    => $view->id,
                      "waybill"    => explode(',',$view->waybills)[0],
                      "order_id"    => explode(',',$view->order_id)[0],
                      "status"    => $view->awb_status,
                      "date"    => $view->date,
                      "manifested"    => $pick->city,
                      "origin"    => $pick->state,
                      "d_mode"    => $mode,
                      "cod"    => $view->amount,
                      "profit"    => $view->profit,
                      "panel"    => $view->panel,
                      "login_id"  =>$view->login_id,
                     "booking_by" => $view->add_by === 'Self' ? 'API' : $view->add_by,
                      "service_name" => !empty($service->name) ? $service->name : 'NA',
 		);            
            array_push($data["arr"], $item);    
       }
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,code',$id);
           if($regis){
               $code = html_escape(trim((string)$regis->code) !== '' ? $regis->code : 'NA');
               $customer_name = html_escape(trim($regis->first.' '.$regis->last));
               $customer_name = $customer_name !== '' ? $customer_name : 'NA';
               return '<span class="mis-customer-code"><b>'.$code.'</b><br><span class="mis-customer-name" role="button" tabindex="0" title="'.$customer_name.'">'.$customer_name.'</span></span>';
           }
           else{ return 'NA';}
       };
        $data['delivered'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="Delivered"') ;
        $data['rto'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="RTO"');
        $data['ofd'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="Dispatched"');
        $data['pending'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="Pending"') ;
        $data['transit'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="In Transit"');
        $data['manifested'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="Manifested"');
        $data['not_picked'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="Not Picked"');
        $data['lost'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="LOST"');
        
        $data['key'] = $this->supportmodel->select_rows('registration','id,code,first','ASC');  
        $data['partner'] = $this->supportmodel->select_rows('b2b-partner','title','ASC',' title NOT Like "%Startup%" and title NOT Like "%Small%" and title NOT Like "%Enterprise%"');  
        $this->load->view('admin/orders',$data);
        $this->load->view('admin/footer');
    }
    
    public function mis($count=0){    
        if(!in_array("B2B MIS", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
           
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');  } 
        if($count==='today'){ $count=0;    $this->session->set_userdata('apply','filter');} 
        
        $this->load->view('admin/header',['page_title'=>'MIS Report']);
        $config = array();
        $config["base_url"] = base_url()."admin/order/mis";      
        
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
              if($this->session->userdata('apply')=='filter' && empty($this->input->post('apply'))){ 
                  $date = 'Today';  $this->session->set_userdata('date',$date);
                  $this->session->unset_userdata('payment');
                  $this->session->unset_userdata('lrn');
                  $this->session->unset_userdata('login_id');
                  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
                  $this->session->set_userdata('panel',array('All')); 
                  $this->session->set_userdata('status',array('All')); 
              }
              else{   $this->session->set_userdata('apply','apply');}
              $condition = "status='Complete'";
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
             ///-------- payment ---------///
             if(!empty($this->input->post('payment'))){ $payment = $this->input->post('payment'); $this->session->set_userdata('payment',$payment);}
             else { $payment = $this->session->userdata('payment');}          
             if(!empty($payment) && $payment!='All'){
               if($payment=='To-Pay'){$condition.= " and topay='Yes'";   }
               else if($payment=='Franchise-ToPay'){$condition.= " and ftopay='Yes'";   }
               else { $condition.= " and d_mode like '%".$payment."%' and topay=''"; } 
             }
                ///-------- cut off ---------///
             if(!empty($this->input->post('cutoff'))){ $cutoff = $this->input->post('cutoff'); $this->session->set_userdata('cutoff',$cutoff);}
             else { $cutoff = $this->session->userdata('cutoff');}          
             if(!empty($cutoff) && $cutoff!='All'){
               if($cutoff=='Before'){$condition.= " and CAST(date as time) <= CAST('14:00' as time)";   }
               else { $condition.= " and CAST(date as time) > CAST('14:00' as time)"; } 
             }
             ///--------- lr no------------//
               if(!empty($this->input->post('lrn'))){  $lrn = $this->input->post('lrn'); $this->session->set_userdata('lrn',$lrn);}
             else { $lrn = $this->session->userdata('lrn');}
             if(!empty(trim($lrn))){ 
                $ee= explode(' ',$lrn);
                $lrnum='';
                foreach ($ee as $ee){
                  if(empty($lrnum)){ $lrnum= "'".$ee."'";}
                  else { $lrnum= $lrnum.",'".$ee."'";} 
                }
                $condition.= " and (lrnum in (".$lrnum.") or waybills  in (".$lrnum."))";
              }
               else {$this->session->unset_userdata('lrn');}
             ///----------- status-------///
             if(!empty($this->input->post('status'))){ $status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status = $this->session->userdata('status');}  
            
             if(!empty($status) && $status[0] != 'All'){
                  $ss =''; foreach($status as $status){ if(empty($ss)){$ss.= "'".$status."'";} else { $ss.= ",'".$status."'";} }
                 $condition.= " and awb_status IN (".$ss.")";
             } 
             
              ///----------- panel-------///
             if(!empty($this->input->post('panel'))){ $panel = $this->input->post('panel'); $this->session->set_userdata('panel',$panel);}
             else { $panel = $this->session->userdata('panel');}  
             
             if(!empty($panel) && $panel[0] != 'All'){
                 $pp =''; foreach($panel as $panel){ if(empty($pp)){$pp.= "'".$panel."'";} else { $pp.= ",'".$panel."'";} }
                 $condition.= " and panel IN (".$pp.")";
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
                }else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }          
         else {
              $date1 = date('Y-m-d'); 
              $this->session->set_userdata('date','All');
              $condition = "status='Complete'";
            
            //   $this->session->set_userdata('date','Today');
            //   $condition= "date like '%".$date1."%' and status='Complete'";
              $this->session->unset_userdata('payment');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('status');
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
              $this->session->set_userdata('panel',array('All')); 
              $this->session->set_userdata('status',array('All')); 
         }
       
       $config["total_rows"] = $this->supportmodel->getRows('order_waybills',$condition);
       $config["per_page"] = 20;
       $config["uri_segment"] = 4;      
       $data['condition']=$condition;
       $this->pagination->initialize($config);        
       $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
       $data["count"] = $count;
       $data["links"] = $this->pagination->create_links();
       $col ='*';       
       $data['mis'] = $this->supportmodel->show_limit_col('order_waybills',$col,$config["per_page"], $page,'DESC',$condition); 
          if(!empty($data['mis'])){
            foreach($data['mis'] as $row){
               $service = $this->supportmodel->find_col( 'service', 'name', $row->service_id );
                $row->service_name = !empty($service->name) ? $service->name : 'NA';
            }
        }
        $data['partner'] = $this->supportmodel->select_rows('b2b-partner','title','ASC',' title NOT Like "%Startup%" and title NOT Like "%Small%" and title NOT Like "%Enterprise%"');  
         $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,code', $id);
        //   if($regis){
        //       $code = html_escape(trim((string)$regis->code) !== '' ? $regis->code : 'NA');
        //       $details = html_escape(trim($regis->first.' '.$regis->last));
        //       return '<span class="mis-customer-code" tabindex="0" title="'.$details.'" aria-label="'.$code.': '.$details.'"><b>'.$code.'</b></span>';
        //   }
        if($regis){
               $code = html_escape(trim((string)$regis->code) !== '' ? $regis->code : 'NA');
               $customer_name = html_escape(trim($regis->first.' '.$regis->last));
               $customer_name = $customer_name !== '' ? $customer_name : 'NA';
               return '<span class="mis-customer-code"><b>'.$code.'</b><br><span class="mis-customer-name" role="button" tabindex="0" title="Click to view full customer name">'.$customer_name.'</span></span>';
           }
           else{ return 'NA';}
       };
       $data['divisor'] = function($panel,$id){ return $this->divisor($panel, $id);  };
        
       $data['pickup'] = function($id){
           $pick= $this->supportmodel->find_col('pickup','nickname,address,city,state,pincode,phone',$id); 
           if($pick){ return  $pick;}  
       };
       $data['consignee'] = function($id){
           $cust = $this->supportmodel->find_col('address','name,address,city,state,pincode,phone',$id);
           return $cust;
        };
        $data['delivered'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="Delivered"') ;
        $data['rto'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="RTO"');
        $data['ofd'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="Dispatched"');
        $data['pending'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="Pending"') ;
        $data['transit'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="In Transit"');
        $data['manifested'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="Manifested"');
        $data['not_picked'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="Not Picked"');
         $data['lost'] = $this->supportmodel->getRows('order_waybills',$condition.' and awb_status="LOST"');
        
        $data['key'] = $this->supportmodel->select_rows('registration','id,code,first','ASC');
        $this->load->view('admin/mis',$data);
        $this->load->view('admin/footer');
    }
    
     public function pickup($count=0){
        if(!in_array("B2B Pickup", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}            
        if($count==='all'){$count=0;$this->session->unset_userdata('apply');}
        if($count==='today'){$count=0; $this->session->set_userdata('apply','filter'); } 
        $this->load->view('admin/header',['page_title'=>'All Pickup Request']);
        
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             if($this->session->userdata('apply')=='filter'){
                 $date = 'Today';  $this->session->set_userdata('date',$date);
                 $this->session->unset_userdata('login_id');
                 $this->session->unset_userdata('pick');
             }
          else{   $this->session->set_userdata('apply','apply');}
             $condition = "((panel REGEXP '[a-zA-Z]' or panel=''))";
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
             ///--------- pickup id------------//
             if(!empty($this->input->post('pick'))){  $pick = $this->input->post('pick'); $this->session->set_userdata('pick',$pick);}
             else { $pick = $this->session->userdata('pick');}
             if(!empty($pick)){ 
                $ee= explode(' ',$pick);
                $lrnum='';
                foreach ($ee as $ee){
                  if(empty($lrnum)){ $lrnum= "'".$ee."'";}
                  else { $lrnum= $lrnum.",'".$ee."'";} 
                }
                $condition.= " and pickup_id in (".$lrnum.")";
              }
              else {$this->session->unset_userdata('pick');}
             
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
                     $condition.= " and pickup_date between  '".$order_date1."' and '".$order_date2."'";
                   
                }else { $condition.= $this->condition($date,'pickup_date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }
         else {
            $this->session->set_userdata('date','All');
            $condition = "((panel REGEXP '[a-zA-Z]' or panel=''))";
            $this->session->unset_userdata('pick');
            $this->session->unset_userdata('login_id');
            $this->session->unset_userdata('date1'); 
            $this->session->unset_userdata('date2');
         }
             
        $config = array();
        $config["base_url"] = base_url() . "admin/order/pickup";
        $config["total_rows"] = $this->supportmodel->getRows('pickup_request',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);        
        $page = is_numeric($count) ? max(0, (int) $count) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('pickup_request',$config["per_page"], $page, 'DESC',$condition);
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,code','ASC');
       
        $data['detail'] = function($id){
             $show = $this->supportmodel->search('registration',array('id'=>$id)); 
             return html_escape($show->first.' '.$show->last).'<br><b>'.html_escape($show->code).'</b>';
        };
        $data['point'] = function($id){
         $k = $this->supportmodel->find_col('pickup','city,phone,address',$id);
          return $k->address.', '.$k->city.'<br>ph. '.$k->phone; 
        };
        $data['condition']=$condition;
        $this->load->view('admin/pickup_request', $data);
        $this->load->view('admin/footer');
    }
    
    // public function add_pickup() {
    //     if(!in_array("Add Pickup", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
    //     $this->load->view('admin/header',['page_title'=>'Add Pickup Request']);
    //     $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
    //     $data['b2c'] = $this->supportmodel->select_rows('partner','partner,id','ASC',"partner like '%DELHIVERY%'");
    //     $this->load->view('admin/add_pickup', $data);
    //     $this->load->view('admin/footer');     
    // }
    
     public function branch_pickup_mail_preview($id = '')
    {
        if (!in_array('B2B Pickup', $GLOBALS['permission'])) {
            show_error('Access denied.', 403);
            return;
        }
        $pickup = ctype_digit((string) $id) ? $this->supportmodel->search('pickup_request', ['id'=>(int) $id]) : null;
        if (!$pickup || empty($pickup->service_id)
            || !$this->supportmodel->find_col('service', 'id', $pickup->service_id)
            || !$this->supportmodel->find_col('pickup', 'id', $pickup->pickup_point)
            || !$this->supportmodel->find_col('registration', 'id', $pickup->login_id)) {
            show_error('Pickup details are missing. Unable to preview mail.', 404);
            return;
        }
        $this->load->library('pickup_mail');
        $html = $this->pickup_mail->render($pickup->login_id, $pickup->pickup_point,
            $pickup->panel, $pickup->package_count, $pickup->pickup_date,
            $pickup->pickup_time, $pickup->service_id, $pickup->pickup_id, $pickup->weight ?? null);
        $this->output->set_header('Cache-Control: no-store')->set_content_type('text/html')
            ->set_output('<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Pickup Mail Preview</title><style>html{background:#f4f6f8}body{box-sizing:border-box;max-width:900px;margin:0 auto;padding:24px;background:#fff;color:#263238;font:14px/1.6 Arial,sans-serif}p{margin:0 0 14px}body>br{display:none}table{float:none!important;width:100%!important;max-width:100%!important;table-layout:fixed;border-collapse:collapse!important;font:12px/1.5 Arial,sans-serif!important;margin:18px 0}td{border:1px solid #ccd3da;padding:9px 10px;vertical-align:top;overflow-wrap:anywhere}tr:first-child td{background:#eaf0f6!important;font-size:14px;font-weight:bold;padding:12px}tr:nth-child(2) td{background:#f4f6f8;font-weight:bold;text-align:center}td:nth-child(odd):not([colspan]){color:#526170;font-size:11px;font-weight:bold}body>p:last-child{padding-top:8px!important;font-size:12px!important;color:#64748b}@media(max-width:520px){body{padding:12px}td{padding:6px 4px;font-size:11px}}</style></head><body>'.$html.'</body></html>');
    }
     
    public function send_branch_pickup_mail()
    {
        if (!in_array('B2B Pickup', $GLOBALS['permission'])) {
            if ($this->input->is_ajax_request()) {
                return $this->output->set_status_header(403)->set_content_type('application/json')->set_output(json_encode(['sent'=>false, 'message'=>'You do not have permission to send pickup mail.']));
            }
            return redirect('admin/login/dashboard');
        }
        if ($this->input->method() !== 'post') {
            return redirect('admin/order/pickup');
        }
        $email = $this->input->post('branch_email');
        $id = $this->input->post('pickup_request_id');
        $email = is_string($email) ? trim($email) : '';
        $message = 'Enter a valid branch email address.';
        $sent = false;
        if (filter_var($email, FILTER_VALIDATE_EMAIL) && is_scalar($id) && ctype_digit((string) $id)) {
            $pickup = $this->supportmodel->search('pickup_request', ['id'=>(int) $id]);
            if (!$pickup) {
                $message = 'Pickup request not found.';
            } elseif (empty($pickup->service_id)
                || !$this->supportmodel->find_col('service', 'id', $pickup->service_id)
                || !$this->supportmodel->find_col('pickup', 'id', $pickup->pickup_point)
                || !$this->supportmodel->find_col('registration', 'id', $pickup->login_id)) {
                $message = 'Pickup customer, warehouse or service details are missing. Unable to send mail.';
            } else {
                $this->load->library('pickup_mail');
                try {
                $sent = $this->pickup_mail->send($pickup->login_id, $pickup->pickup_point,
                    $pickup->panel, $pickup->package_count, $pickup->pickup_date,
                    $pickup->pickup_time, $pickup->service_id, $pickup->pickup_id,
                    $pickup->weight ?? null, $email);
                } catch (Throwable $error) {
                    $sent = false;
                    log_message('error', 'Branch pickup email transport failed for pickup request '.(int) $id);
                }
                $message = $sent ? 'Pickup information sent to branch email.' : 'Mail could not be sent. Please check the branch email address and SMTP/mail server settings, then try again.';
                if (!$sent) {
                    log_message('error', 'Branch pickup email failed for pickup request '.(int) $id);
                }
            }
        }
        if ($this->input->is_ajax_request()) {
            return $this->output->set_content_type('application/json')->set_output(json_encode([
                'sent'=>(bool) $sent, 'message'=>$message,
                'csrf_name'=>$this->security->get_csrf_token_name(),
                'csrf_hash'=>$this->security->get_csrf_hash()
            ]));
        }
        $this->session->set_flashdata('branch_mail_message', $message);
        $this->session->set_flashdata('branch_mail_sent', $sent);
        return redirect('admin/order/pickup');
    }
    
    public function add_pickup()
    {
        if (!in_array("Add Pickup", $GLOBALS['permission'])) {
            return redirect("admin/login/dashboard");
        }

        $this->load->view('admin/header', ['page_title' => 'Add Pickup Request']);

        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');

        // SERVICE LIST (example: Delhivery, Xpressbees etc.)
        $data['services'] = $this->supportmodel->select_rows('service   ', '*', 'ASC');

        $this->load->view('admin/add_pickup', $data);
        $this->load->view('admin/footer');
    }

    public function get_vendors()
    {
        $service_id = $this->input->post('service_id');
        $service = $this->supportmodel->search('service', [ 'id' => $service_id ]);
        $html = '<option value="">Select Vendor</option>';

        if (!empty($service)) {
            $vendor_ids = array_filter(array_map('intval', explode(',', (string) $service->vendor)));
            if (!empty($vendor_ids)) {
                $this->db->select('id, name');
                $this->db->from('vendor');
                $this->db->where_in('id', $vendor_ids);
                $vendors = $this->db->get()->result();
                foreach ($vendors as $v) {
                    $html .= '<option value="'.html_escape($v->name).'">'.html_escape($v->name).'</option>';
                }
            }
        }

        echo $html;
    }
    
    public function user_warehouse() {
        $login_id = $this->input->post('login_id');
        $key = $this->supportmodel->select_rows('pickup','id,nickname,address','ASC',array('login_id'=> $login_id));
        echo '<option value=""> Select Any One</option>';
        foreach($key as $key){
            echo '<option value="'.$key->id.'">'.$key->nickname.' ('.$key->address.')</option>';
        }
    }
    
    public function insert_pickup()
    {
        if (empty($this->input->post('login_id')) || empty($this->input->post('service_id')) || trim((string) $this->input->post('panel')) === '') {
            $this->session->set_flashdata('error', 'Select customer, service, and vendor.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/order/add_pickup');
        }

        $req = array(
            'userid'         => $this->input->post('login_id'),
            'pickup_point'   => $this->input->post('pickup_point'),
            'panel'          => $this->input->post('panel'), 
            'pickup_date'    => $this->input->post('pickup_date'),
            'pickup_time'    => $this->input->post('pickup_time'),
            'package_count'  => $this->input->post('package_count'),
            'weight'         => $this->input->post('weight'),
            'service'        => $this->input->post('service_id'),
            'vendor_source'  => 'admin_service',
            'vendor_signature' => hash_hmac(
                'sha256',
                $this->input->post('login_id').'|'.$this->input->post('service_id'),
                (string) config_item('encryption_key')
            )
        );

        $output = $this->curl_post(base_url('api/pickup/request'), '', json_encode($req));

        if (array_key_exists("status", $output) && $output['status'] == true) {
            $this->session->set_flashdata('error', 'Successfully Created Pickup Request.');
            $this->session->set_flashdata('error_class', 'alert-success');
        } else {
            $msg = isset($output['message']) ? $output['message'] : 'Something went wrong';
            $this->session->set_flashdata('error', $msg);
            $this->session->set_flashdata('error_class', 'alert-danger');
        }

        return redirect('admin/order/add_pickup');
    }
    
    // public function insert_pickup() {
    //     $point=  $post['pickup_point'] = $this->input->post('pickup_point'); 
    //     $post['panel'] = $this->input->post('panel'); 
    //     $post['package_count'] = $this->input->post('package_count'); 
    //     $post['pickup_date'] = $this->input->post('pickup_date'); 
    //     $post['pickup_time'] = $this->input->post('pickup_time').":00";
    //     $post['login_id'] = $this->input->post('login_id');
    //     $post['date'] = date('Y-m-d H:i:s');
    //     $dateime =date('YmdHi');
    //     $picktime = date('Ymd', strtotime($post['pickup_date'])).date('Hi', strtotime($post['pickup_time']));
         
    //     if($picktime>$dateime){ 
    //         $pickway = $this->supportmodel->find_col('pickup','nickname',$point);
    //         $post['pickup_location'] = $pickway->nickname; 
    //         $num=0;
    //         $output=[];
    //         if(is_numeric($post['panel'])){
    //             $create_url= 'https://track.delhivery.com/fm/request/new/';
    //             $key = $this->supportmodel->find_col('partner','api',$post['panel'])->api;
    //             $accesstoken ='Token '.$key;  
    //             $data = array('pickup_time'=> $post['pickup_time'],'pickup_date'=> $post['pickup_date'], 'pickup_location'=> trim($post['pickup_location']),'expected_package_count'=> $post['package_count']);  
    //             $data_json = json_encode($data);
    //             $output = $this->curl_post($create_url, $accesstoken, $data_json);   
                
    //         }
    //         else {                
    //             $key = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$post['panel']))->jwt; 
    //             $create_url='https://ltl-clients-api.delhivery.com/pickup_requests/';
    //             $accesstoken = 'Bearer '.$key;
    //             $data = array('start_time'=> $post['pickup_time'],'pickup_date'=> $post['pickup_date'], 'client_warehouse'=> trim($post['pickup_location']),'expected_package_count'=> $post['package_count']);  
    //             $data_json = json_encode($data);
    //             $output1 = $this->curl_post($create_url, $accesstoken, $data_json);    
               
    //             if($output1['success']){$output= $output1['data'];}
    //             else { $output['data']['message']=$output1['error']['message'];  }
    //         }               
           
            
    //         if(array_key_exists("pr_exist",$output) && $output['pr_exist']==1){ 
    //             $num=  $this->supportmodel->getRows('pickup_request',array('pickup_id'=>$output['pickup_id'])); 
    //             if($num==0){
    //                 $post['pickup_id'] = $output['pickup_id'];  
    //                 $post['incoming_center_name'] = '';
    //                 $this->supportmodel->insert('pickup_request',$post); 
    //                 $this->session->set_flashdata('error','Successfully Add Pickup Request.<br> NOTED* - '.$output['data']['message']);
    //                 $this->session->set_flashdata('error_class','alert-success');
    //             }
    //             else {
    //                 $this->session->set_flashdata('error',$output['data']['message']);
    //                 $this->session->set_flashdata('error_class','alert-danger');
    //             }                  
    //         }
    //         else if(array_key_exists("pickup_id",$output)){ 
    //             $post['pickup_id'] = $output['pickup_id'];
    //             $post['incoming_center_name'] = $output['incoming_center_name'];
    //             $post['pickup_date'] = $output['pickup_date'];
    //             $post['pickup_time'] = $output['pickup_time'];
    //             $this->supportmodel->insert('pickup_request',$post);  
    //             $this->session->set_flashdata('error','Successfully Add Pickup Request');
    //             $this->session->set_flashdata('error_class','alert-success');
    //         } 
    //         else{  
    //             if(array_key_exists("pickup_location",$output)){$msg = $output['pickup_location'];}
    //             else {$msg=$output['data']['message'];}
    //             $this->session->set_flashdata('error',$msg);
    //             $this->session->set_flashdata('error_class','alert-danger');
    //         }             
    //     }
    //     else {
    //         $this->session->set_flashdata('error','Pickup time should be higher than current time');
    //         $this->session->set_flashdata('error_class','alert-danger');
    //     }
    //   return redirect('admin/order/add_pickup');
    // }
    
    public function new_address() {
        $this->load->view('admin/header',['page_title'=>'Update Address']);
        $this->load->view('admin/new_address');
        $this->load->view('admin/footer');     
    }
    
    public function update_address() {
        $lrnum = $this->input->post('lrnum'); 
        $order = $this->supportmodel->search_col('order_waybills','customer_id',array('lrnum'=>$lrnum));

        if($order){ 
            $customer= $order->customer_id;
            $post['company'] = $this->input->post('company'); 
            $post['name'] = $this->input->post('name'); 
            $post['phone'] = $this->input->post('phone'); 
            $post['address'] = $this->input->post('address');
            $post['pincode'] = $this->input->post('pincode');
            $post['city'] = $this->input->post('city');
            $post['state'] = $this->input->post('state');
            $this->supportmodel->update('address',$post,$customer);
            $this->session->set_flashdata('error','Successfully Update');
            $this->session->set_flashdata('error_class','alert-success');
        }
        else {
            $this->session->set_flashdata('error','Wrong LR No.');
            $this->session->set_flashdata('error_class','alert-danger');
        }
       return redirect('admin/order/new_address');
    }
    
    public function bluedart($count=0){
        if(!in_array("B2B Pickup", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}            
        if($count==='all'){$count=0;$this->session->unset_userdata('apply');}
        $this->load->view('admin/header',['page_title'=>'All Bluedart Pickup']);
          $condition = "panel like '%Bluedart%' and remark=''";
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             if($this->session->userdata('apply')=='filter'){
                 $date = 'Today';  $this->session->set_userdata('date',$date);
                 $this->session->unset_userdata('login_id');
                 $this->session->unset_userdata('pick');
             }
            else{   $this->session->set_userdata('apply','apply');}
            
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
             ///--------- pickup id------------//
              if(!empty($this->input->post('pick'))){$pick = $this->input->post('pick'); $condition.= " and lrnum like '%".$pick."%'";  }
             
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
                     $condition.= " and date between  '".$order_date1."' and '".$order_date2."'";
                   
                }else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }
         else {
            $this->session->set_userdata('date','All');
            $condition = "panel like '%Bluedart%' and remark=''";
            $this->session->unset_userdata('pick');
            $this->session->unset_userdata('login_id');
            $this->session->unset_userdata('date1'); 
            $this->session->unset_userdata('date2');
         }
            
        $config = array();
        $config["base_url"] = base_url() . "admin/order/bluedart";
        $config["total_rows"] = $this->supportmodel->getRows('order_waybills',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('order_waybills',$config["per_page"], $page, 'DESC',$condition);
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
       
        $data['detail'] = function($id){
             $show = $this->supportmodel->search('registration',array('id'=>$id)); 
            //  return $show->first.' '.$show->last.'<br><b>'.$show->username.'</b>';      
            //  return html_escape($show->first.' '.$show->last).'<br><b>'.html_escape($show->username.' - '.$show->code).'</b>';
             return html_escape($show->first.' '.$show->last).'<br><b>'.html_escape($show->code).'</b>';
        };
        $data['point'] = function($id){
         $k = $this->supportmodel->find('pickup',$id);
          return $k; 
        };
        $data['condition']=$condition;
        $this->load->view('admin/bluedart_pickup', $data);
        $this->load->view('admin/footer');
    }  
    
    public function bulk_pickup(){
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount  = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               while(($row = fgetcsv($handle, 1000, ",")) !== false){
                   if($rowCount<>0 && !empty($row)){
                       $username =  $row[0];
                       $panel = $row[1];
                       $location = $row[2];
                       
                       $user = $this->supportmodel->search_col('registration','id',array('username'=>$username));
                       $pickway = $this->supportmodel->search_col('pickup','id,nickname',array('nickname'=>$location));
                       $partner = $this->supportmodel->search_col('partner','id,api',array('partner'=>$panel));
                       
                       if(!empty($user) && !empty($pickway) && !empty($partner)){
                          $post['pickup_point'] = $pickway->id; 
                          $post['panel'] = $partner->id; 
                          $post['package_count'] = 1; 
                          $post['pickup_date'] = date('Y-m-d'); 
                          $post['pickup_time'] = "15:00:00";
                          $post['login_id'] = $user->id;
                          $post['date'] = date('Y-m-d H:i:s'); 
                          $post['pickup_location'] = $pickway->nickname; 
                          $create_url= 'https://track.delhivery.com/fm/request/new/';
                          $data = array('pickup_time'=> $post['pickup_time'],'pickup_date'=> $post['pickup_date'], 'pickup_location'=> trim($post['pickup_location']),'expected_package_count'=> $post['package_count']);  
                          
                          $accesstoken ='Token '.$partner->api;                       
                          $data_json = json_encode($data);
                          $output = $this->curl_post($create_url, $accesstoken, $data_json);  
                          if(isset($output['pr_exist'])==1){ 
                            $num=  $this->supportmodel->getRows('pickup_request',array('pickup_id'=>$output['pickup_id'])); 
                            if($num==0){
                                $post['pickup_id'] = $output['pickup_id'];  
                                $post['incoming_center_name'] = '';
                                $this->supportmodel->insert('pickup_request',$post);
                            }
                               $insertCount++;
                          }
                          else if(isset($output['pickup_id'])){ 
                              $post['pickup_id'] = $output['pickup_id'];
                              $post['incoming_center_name'] = $output['incoming_center_name'];
                              $post['pickup_date'] = $output['pickup_date'];
                              $post['pickup_time'] = $output['pickup_time'];
                              $this->supportmodel->insert('pickup_request',$post);  
                              $insertCount++;
                          }
                         
                        } 
                        $notAddCount = ($rowCount - $insertCount);                       
                        $successMsg = 'PUR imported successfully. Total Rows ('.$rowCount.') | Updated ('.$insertCount.') Not Updated ('.$notAddCount.')';
                        $this->session->set_flashdata('error', $successMsg);
                        $this->session->set_flashdata('error_class','alert-success');
                    }
                    else{
                       $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                       $this->session->set_flashdata('error_class','alert-danger');
                    }
		   $rowCount = $rowCount + 1;
		 }                        
              }
              else{
                   $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                   $this->session->set_flashdata('error_class','alert-danger');
                }
        }
        else{
             $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
             $this->session->set_flashdata('error_class','alert-danger');
        }         
       redirect('admin/order/add_pickup');
    } 
        
    public function add_order(){
        if(!in_array("Add Order", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Add Order']);
        $key['login'] = $this->supportmodel->search_col('registration','id,username,first,last,company',array('id'=>$login_id)); 
        $key['state']= $this->supportmodel->show('state','ASC');
        $key['pickup'] = $this->supportmodel->select_rows('pickup','id,nickname,address','ASC',array('login_id'=> $login_id));
       
        $this->load->view('admin/add_order', $key);
        $this->load->view('admin/footer');        
    }
    
    public function get_vendor_by_service(){

        $service_id = $this->input->post('service_id');

        $vendors = $this->supportmodel->inner_join(
            'service',
            'vendor',
            'vendor.id, vendor.name',
            'vendor.id = service.vendor',
            ['service.id' => $service_id]
        );
        echo '<option value="">Select Vendor</option>';
        foreach($vendors as $v){
            echo '<option value="'.$v->id.'">'.$v->name.'</option>';
        }
    }
    
    public function save_order(){        
        $post['login_id'] = $this->input->post('login_id');
        $post['lrnum'] = $this->input->post('lrnum');
        $post['waybills'] = $this->input->post('waybills');
        $user = $this->supportmodel->find_col('registration','panel,matrix,gstpre,gstpercentage,wallet',$post['login_id']);
        if(substr($post['waybills'], 0,3)==$this->wconfig->dense){$post['panel'] = 'Delhivery Dense';}
        else if(substr($post['waybills'], 0,3)==$this->wconfig->lite){$post['panel'] = 'Delhivery Lite';}       
        else if(substr($post['waybills'], 0,3)==$this->wconfig->cargo){$post['panel'] = 'Delhivery Cargo';}
        else {  $post['panel'] = 'wrong';}
       if($post['panel']!='wrong'){
        $post['pickup'] = $this->input->post('pickup');
        $post['description'] = $this->input->post('description');
        $weight1 =  $post['weight'] = $this->input->post('weight');
        $post['order_id'] = implode(',',$this->input->post('order_id'));
        $post['qty'] = implode(',',$this->input->post('qty'));
        $post['count'] = implode(',',$this->input->post('count'));
        $post['length'] = implode(',',$this->input->post('length'));
        $post['height'] = implode(',',$this->input->post('height')); 
        $post['width'] = implode(',',$this->input->post('width'));
        $post['ewaybill'] = implode(',',$this->input->post('ewaybill'));
        $post['n_value'] = implode(',',$this->input->post('n_value'));
        $post['inv'] = implode(',',$this->input->post('inv'));
        $post['profit'] = $this->input->post('profit');
        $post['seller_gst_tin'] = $this->input->post('seller_gst_tin');
        $post['consignee_gst_tin'] = $this->input->post('consignee_gst_tin');
        $post['customer_id'] = $this->input->post('customer_id');
        $post['insurance'] = $this->input->post('insurance');
        $post['job_id']=    $this->rand_string(18); 
        $post['date'] = date('Y-m-d H:i:s');
        $post['awb_status'] = 'Manifested';
        $customer =  $this->supportmodel->find('address',$post['customer_id']); 
        $pickway =$this->supportmodel->find('pickup',$post['pickup']);  
        $state1 =  $pickway->state;
        $city1 =  $pickway->city;
        $state2 =  $customer->state;
        $city2 =  $customer->city;
        $pincode2 =  $customer->pincode;
        $pincode1 =  $pickway->pincode;
        $result = $this->b2bmatrix($post['panel']);
        $matrix = $result['matrix'];
        $pname = $result['pname'];
        $pp = $result['pp'];   
        $weight2=0; $handling=$qty=0;
        
        $suffix= $this->suffix($post['login_id']);
        if(!empty($suffix)){$b2bpanel= $post['panel']." ".$suffix;}
        else {$b2bpanel= $post['panel'];}
       
        $info = $this->divisor($b2bpanel,$post['login_id']);  
        $hand_charge = explode(',',$info->handling); 
        $oda_charge = explode(',',$info->oda);
        $fm_charge = explode(',',$info->fm); 
        $abc_charge = explode(',',$info->abc); 
        $green_charge = explode(',',$info->green);
        
        for($i=0;$i<sizeof($this->input->post('width'));$i++){
            $w = (float)$this->input->post('width')[$i]*(float)$this->input->post('length')[$i] * (float)$this->input->post('height')[$i]/$info->divisor;
            $weight2 = (float)$this->input->post('count')[$i]*$w + $weight2;
             if($post['panel']=='Gati' || $post['panel']=='Ekart B2B'  || $pp=='Delhivery'){$hand_charge2=$hand_charge[2];}
            else {$hand_charge2=0;}
             $handling =  $handling + $this->handling($w,$pname,(float)$this->input->post('count')[$i],$hand_charge[0],$hand_charge[1],$hand_charge2);
            $qty = (float)$this->input->post('count')[$i] + $qty;  
        }
        
        $invoice_value=0;
        for($i=0;$i<sizeof($this->input->post('n_value'));$i++){
            $invoice_value = (float)$this->input->post('n_value')[$i] + $invoice_value;
        }
        $msg ='';
        $zon = $this->b2b_zone($state1, $state2,$city1,$city2,$post['panel'],$matrix,$pp,$pincode1,$pincode2,$post['login_id']);     
        $zone1= $zon['zone1']; $zone2= $zon['zone2'];  
        if(!empty($zone1) && !empty($zone2)){ 
            $price = $this->price($zone1, $zone2,$b2bpanel,$zon['table'],$post['login_id']);
            if($weight1>$weight2){$weight3 = $weight1;} else {$weight3 = $weight2;}
            if($weight3>$info->weight){$weight = ceil($weight3);} else {$weight = $info->weight;}      
           
            if($handling==0){
              $w= $weight/$qty; 
              if($pname=='Gati' || $pname=='Ekart B2B' || $pname=='Rivigo'  || $pp=='Delhivery'){$hand_charge2=$hand_charge[2];}
              else {$hand_charge2=0;}
              $handling1 = $this->handling($w,$pname,$qty,$hand_charge[0],$hand_charge[1],$hand_charge2);
              if($handling1>$handling){$handling=$handling1;}
            }           
            $charge = $price*$weight ;
            $fuel = $charge*$info->fsc/100;           
            if($post['insurance']=='Yes'){
                $ins_charge = explode(',',$info->insurance); 
                $rov = $invoice_value*$ins_charge[0]/100;
                if(sizeof($ins_charge)>1 && !empty($ins_charge[1]) && $ins_charge[1]>$rov){$rov=$ins_charge[1];}                
            }
            else { 
                $rov_charge = explode(',',$info->rov);
                $rov = $invoice_value*$rov_charge[0]/100;
                if(sizeof($rov_charge)>1 && !empty($rov_charge[1]) && $rov_charge[1]>$rov){$rov=$rov_charge[1];}
            }
            if(sizeof($fm_charge)>0 && !empty($fm_charge[0])){ 
                  $fm = $weight*$fm_charge[0];
                  if(sizeof($fm_charge)>1 && !empty($fm_charge[1]) && $fm_charge[1]>$fm){$fm=$fm_charge[1];}
            }
            else { $fm=0; }
            
            if($post['panel'] == 'Smartr'){
               $fm = $weight*$fm_charge[0];
               if(sizeof($fm_charge)>1 && !empty($fm_charge[1]) && $fm_charge[1]>$fm){$fm=$fm_charge[1];}
            }
            
            if($this->input->post('abd')=='Yes' && sizeof($abc_charge)>0 && !empty($abc_charge[0])){
                  $abc = $weight*$abc_charge[0];
                  if(sizeof($abc_charge)>1 && !empty($abc_charge[1]) && $abc_charge[1]>$abc){$abc=$abc_charge[1];}
            }
            else { $abc=0; }
            
            if(($post['panel']=='Rivigo' || $post['panel']=='Vxpress' || $post['panel']=='Gati' || $post['panel']=='DP World'  || $pp=='Delhivery') && substr($pincode2, 0,2)=='11'){
                  if(sizeof($green_charge)>1 && !empty($green_charge[1]) && $green_charge[1]>$green_charge[0]*$weight){$green=$green_charge[1];}
                  else { $green=$green_charge[0]*$weight;}
            } 
            else {$green=0;}
            
            if($post['panel']=='Rivigo'){
               $fuel = ($charge + $rov  + $info->docket + $handling + $green)*$info->fsc/100;
            }
        
            $oda= $this->b2boda($pincode2,$pp, $weight,$oda_charge,'',$pname);
            $subtotal = $charge + round($fuel,2) + round($rov,2) + $oda + $info->docket + $fm + $abc + $handling+$green;
            $post['amount'] = $this->input->post('amount'); 
            $post['handling'] = round($handling,2);
            $post['rate'] = $price;
            $post['freight'] = round($charge,2);
            $post['cweight'] = $weight;
            $post['fsc'] = round($fuel,2);
            $post['rov'] = round($rov,2);
            $post['docket'] = $info->docket;
            $post['fm'] = round($fm,2);
            $post['abc'] = round($abc,2);
            $post['green'] = $green;
            
            if($this->input->post('d_mode')!='Prepaid'){ 
              $post['d_mode']='CoD';
              $topay =$info->topay;
               $total1 = $subtotal + $topay;
               $pmsg ='<br>'.$this->input->post('d_mode').' Charge: '.round($topay,2);
              }
              else { $post['d_mode'] = $this->input->post('d_mode'); $pmsg=''; $total1=$subtotal; $topay=0;}
                            
              $min = $this->mincost($b2bpanel, $post['login_id']);
              if($total1<$min){$total1=$min;}
              if($user->gstpre=='No'){ $post['gst']=0;}
              else {  $gst = $total1*$user->gstpercentage/100;  $post['gst']= round($gst,2);}
              $total = $total1 +  $post['gst'];
              
              if($this->input->post('d_mode')=='To-Pay'){  $post['topay']='Yes'; $post['ftopay']=''; $post['amount'] = round($total,2);}
              else if($this->input->post('d_mode')=='Franchise-ToPay'){ $post['topay']=''; $post['ftopay']='Yes'; $post['amount'] = round($total,2) + $post['profit'];}
                           
              $post['cod'] = $topay;
              $post['oda'] = $oda;
              $post['total'] =  round($total);
              $post['lastpay'] = round($total);
              $post['status']='Complete'; 

               $post['add_by'] = $this->session->userdata('admin_user')->userName;
              $insert= $this->supportmodel->insert('order_waybills',$post);
      
              if($insert){
                if($user->wallet=='Prepaid' && $this->input->post('d_mode')!='To-Pay' && $this->input->post('d_mode')!='Franchise-ToPay'){
                   $wdata['login_id'] =$post['login_id'];
                   $wdata['amount'] = '-'.round($total); 
                   $wdata['reason'] = "Debit For Order Creation LR No : ".$post['lrnum'];
                   $wdata['status'] = 'Confirm';
                   $wdata['order_id'] = $post['job_id'];
                   $wdata['add_by'] = $this->session->userdata('admin_user')->userName;
                   $wdata['date'] = date('Y-m-d H:i:s');
                   $this->supportmodel->insert('wallet',$wdata); 
                 }
                $msg = '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>';
                if($post['d_mode']=='Prepaid'){ $msg = $msg."<p><b>".$post['d_mode']." Amount : ".$post['total']."</b></p>";}
                $button = '<a href="'.base_url("admin/order/index").'" class="btn btn-primary">OK</a>';
             }
            }
           else {$msg = '<h6 class="text-center mb-3" style="color:red">Failed To Add Order</h6>';
                 $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';}
      }
        else {$msg = '<h6 class="text-center mb-3" style="color:red">Please Check Waybill No.</h6>';
                 $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';}
      
           echo '<div class="modal-content">
                   <div class="modal-header">
                     <h4 class="modal-title"><strong> Order Info</strong></h4>
                   </div>             
                   <div class="modal-body">
                      <div class="row">
                        <div class="col-lg-12"><div class="form-group">'.$msg.'</div></div>                       
                      </div>    
                   </div>
                   <div class="modal-footer">'.$button;
                   echo form_open('admin/order/add_order'),
                        form_hidden('id',$post['login_id']),
                        form_submit(['name'=>'submit','value'=>'+Add Order','class'=>'btn btn-warning pull-left ml-1','title'=>'Add Order']),
                        form_close();
                   echo '</div> </div>';
    }
    
    
    ///----------------- bulk order ------------------//
   
    public function bulk_lr(){
        $this->load->view('admin/header',['page_title'=>'Add Order']);
        $key['login'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
        $key['panel']='B2B';
        $this->load->view('admin/bulk_order', $key);
        $this->load->view('admin/footer');        
    } 
    
    public function upload_order(){
      $post['login_id'] = $this->input->post('login_id');
      $user = $this->supportmodel->search_col('registration','panel,matrix,gstpre,gstpercentage,wallet',array('id'=>$post['login_id'])); 
       $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
              $file = $_FILES['file']['tmp_name'];
	          $handle = fopen($file, "r");
	          $msg=$msg1='';
 	          while(($row = fgetcsv($handle, 1000, ",")) !== false){
		        if($rowCount<>0 && !empty($row)){
                    $post['lrnum']= $row[0];
                    $post['waybills'] = $row[1];
                     if(substr($post['waybills'], 0,3)==$this->wconfig->dense){$post['panel'] = 'Delhivery Dense';}
                     else if(substr($post['waybills'], 0,3)==$this->wconfig->lite){$post['panel'] = 'Delhivery Lite';}       
                     else if(substr($post['waybills'], 0,3)==$this->wconfig->cargo){$post['panel'] = 'Delhivery Cargo';}
                     else {  $post['panel'] = 'wrong';}                
                    $pickup = $row[2];
                    $pickway =$this->supportmodel->search('pickup',"nickname like '%".$pickup."%' and login_id='".$post['login_id']."'"); 
                    $onum =$this->supportmodel->search('order_waybills',array('lrnum'=>$post['lrnum'])); 
                    if($onum==0){
                      if($post['panel']!='wrong' && $pickway){
                    $post['pickup'] = $pickway->id; 
                    $post['description'] = $row[3];
                    $weight1 =  $post['weight'] = $row[4];
                    $post['order_id'] = $row[5];                    
                    $post['count'] = $row[6];
                    $post['length'] = $row[7];
                    $post['width'] = $row[8];
                    $post['height'] = $row[9]; 
                    $mode = $row[10];
                    
                    $post['job_id']=    $this->rand_string(18); 
                    $post['date'] = date('Y-m-d H:i:s');
                    $post['amount'] = $row[11];
                    $post['profit'] = $row[12];
                    $post['insurance'] = $row[13];
                    $post['ewaybill'] = $row[14];
                    $post['n_value'] =  $row[15];
                    $post['inv'] = $row[16];
                    $post['seller_gst_tin'] = $row[17];
                    $post['consignee_gst_tin'] = $row[18];
                    
                    $state1 =  $pickway->state;
                    $city1 =  $pickway->city;
                    $pincode1  =  $pickway->pincode;
                    
                    $pincode2 =  $row[23];
                    $cs2 =  $this->getState($pincode2);
                    $city2 = $cs2['city'];
                    $state2 = $cs2['state']; 
                    $matrix = $user->matrix;
                    $weight2=0; $handling=0;
                    $result = $this->b2bmatrix($post['panel']);
                    $matrix = $result['matrix'];
                    $pname = $result['pname'];
                    $pp = $result['pp'];   
                    $weight2=0; $handling=$qty=0;
                    
                    $suffix= $this->suffix($post['login_id']);
                    if(!empty($suffix)){$b2bpanel= $post['panel']." ".$suffix;}
                    else {$b2bpanel= $post['panel'];}
                   
                    $info = $this->divisor($post['panel'],$post['login_id']); 
                   $hand_charge = explode(',',$info->handling);
                   $oda_charge = explode(',',$info->oda);
                   $rov_charge = explode(',',$info->rov);         
                   $abc_charge = explode(',',$info->abc);  
                   $fm_charge = explode(',',$info->fm);  
                   $green_charge = explode(',',$info->green);
                    
                    $warray = explode(',',$post['width']);
                    $larray = explode(',',$post['length']);
                    $harray = explode(',',$post['height']);
                    $carray = explode(',',$post['count']);
                    $qty=0;
                    for($i=0;$i<sizeof($warray);$i++){
                        $qty = $qty + (float)$carray[$i];
                        $w = (float)$warray[$i]*(float)$larray[$i] * (float)$harray[$i]/$info->divisor;
                        $weight2 = (float)$carray[$i]*$w + $weight2;  
                        if($post['panel']=='Gati' || $post['panel']=='Ekart B2B'  || $pp=='Delhivery'){$hand_charge2=$hand_charge[2];}
                        else {$hand_charge2=0;}
                        $handling =  $handling + $this->handling($w,$pname,(float)$carray[$i][$i],$hand_charge[0],$hand_charge[1],$hand_charge2);
                    }
                    $post['qty'] = $qty; 
                    $invoice_value=0;
                    $narray = explode(',',$post['n_value']);
                    for($i=0;$i<sizeof($narray);$i++){ $invoice_value = (float)$narray[$i] + $invoice_value; }
                    
                    $zon = $this->b2b_zone($state1, $state2,$city1,$city2,$post['panel'],$matrix,$pp,$pincode1,$pincode2,$post['login_id']);     
                    $zone1= $zon['zone1']; $zone2= $zon['zone2'];  
                    
                     if(!empty($zone1) && !empty($zone2)){
                        $price = $this->price($zone1, $zone2,$b2bpanel,$zon['table'],$post['login_id']);
            
                        $num = $this->supportmodel->getRows('address',array('login_id'=>$post['login_id'],'company'=>$row[19],'name'=>$row[20],'address'=>$row[22],'city'=>$row[24],'state'=>$row[25],'pincode'=>$row[23],'phone'=>$row[21]));
                        if($num==0){ $post['customer_id'] = $this->supportmodel->insert('address',array('login_id'=>$post['login_id'],'company'=>$row[19],'name'=>$row[20],'address'=>$row[22],'city'=>$row[24],'state'=>$row[25],'pincode'=>$row[23],'phone'=>$row[21]));  }
                        else {$data = $this->supportmodel->search('address',array('login_id'=>$post['login_id'],'company'=>$row[19],'name'=>$row[20],'address'=>$row[22],'city'=>$row[24],'state'=>$row[25],'pincode'=>$row[23],'phone'=>$row[21])); $post['customer_id']= $data->id;  } 
                   
                        if($weight1>$weight2){$weight3 = $weight1;} else {$weight3 = $weight2;}
                        if($weight3>$info->weight){$weight = ceil($weight3);} else {$weight = $info->weight;}
                        
                        if($handling==0){
                          $w= $weight/$qty; 
                          if($pname=='Gati' || $pname=='Ekart B2B' || $pname=='Rivigo'){$hand_charge2=$hand_charge[2];}
                          else {$hand_charge2=0;}
                          $handling1 = $this->handling($w,$pname,$qty,$hand_charge[0],$hand_charge[1],$hand_charge2);
                           if($handling1>$handling){$handling=$handling1;}
                        } 
                        $charge = $price*$weight ;
                        $fuel = $charge*$info->fsc/100;           
                        if($post['insurance']=='Yes'){
                           $ins_charge = explode(',',$info->insurance); 
                           $rov = $invoice_value*$ins_charge[0]/100;
                           if(sizeof($ins_charge)>1 && !empty($ins_charge[1]) && $ins_charge[1]>$rov){$rov=$ins_charge[1];}                
                        }
                        else { 
                          $rov_charge = explode(',',$info->rov);
                          $rov = $invoice_value*$rov_charge[0]/100;
                          if(sizeof($rov_charge)>1 && !empty($rov_charge[1]) && $rov_charge[1]>$rov){$rov=$rov_charge[1];}
                        }
                        
                        if(sizeof($fm_charge)>0){ 
                           $fm = $weight*$fm_charge[0];
                           if(sizeof($fm_charge)>1 && !empty($fm_charge[1]) && $fm_charge[1]>$fm){$fm=$fm_charge[1];}
                        }
                        else { $fm=0; }
            
                        if($post['panel'] == 'Smartr'){
                             $fm = $weight*$fm_charge[0];
                             if(sizeof($fm_charge)>1 && !empty($fm_charge[1]) && $fm_charge[1]>$fm){$fm=$fm_charge[1];}
                        }
                        $abc=0;
            
                       if(($post['panel']=='Rivigo' || $post['panel']=='Vxpress' || $post['panel']=='Gati' || $post['panel']=='DP World'  || $pp=='Delhivery') && substr($pincode2, 0,2)=='11'){
                        if(sizeof($green_charge)>1 && !empty($green_charge[1]) && $green_charge[1]>$green_charge[0]*$weight){$green=$green_charge[1];}
                        else { $green=$green_charge[0]*$weight;}
                       }
                       else {$green=0;}
            
                       if($post['panel']=='Rivigo'){
                          $fuel = ($charge + $rov  + $info->docket + $handling + $green)*$info->fsc/100;
                        }
        
                       $oda= $this->b2boda($pincode2,$pp, $weight,$oda_charge,'',$pname);
                       $subtotal = $charge + round($fuel,2) + round($rov,2) + $oda + $info->docket + $fm + $abc + $handling + $green;
                       $post['handling'] = round($handling,2);
                       $post['rate'] = $price;
                       $post['freight'] = round($charge,2);
                       $post['cweight'] = $weight;
                       $post['fsc'] = round($fuel,2);
                       $post['rov'] = round($rov,2);
                       $post['docket'] = $info->docket;
                       $post['fm'] = round($fm,2);
                       $post['abc'] = round($abc,2);
                       $post['green'] = $green;
            
                        if($mode!='Prepaid'){ 
                            $post['d_mode']='CoD';
                            $topay =$info->topay;
                            $total1 = $subtotal + $topay;
                        }
                        else {$post['d_mode']=$mode; $pmsg=''; $total1=$subtotal; $topay=0;} 
                            
                       $min = $this->mincost($b2bpanel, $post['login_id']);
                       if($total1<$min){$total1=$min;}
                       if($user->gstpre=='No'){ $post['gst']=0;}
                       else {  $gst = $total1*$user->gstpercentage/100;  $post['gst']= round($gst,2);}
                       $total = $total1 +  $post['gst'];
              
                       if($mode=='To-Pay'){  $post['topay']='Yes'; $post['ftopay']=''; $post['amount'] = round($total,2);}
                       else if($mode=='Franchise-ToPay'){ $post['topay']=''; $post['ftopay']='Yes'; $post['amount'] = round($total,2) + $post['profit'];}
                       else {$post['topay']='';$post['ftopay']='';}
                           
                       $post['cod'] = $topay; 
                       $post['oda'] = $oda;
                       $post['total'] =  round($total); 
                       $post['lastpay'] = round($total);
                       $post['status']='Complete';  
                       $post['awb_status']='Manifested'; 

                       $post['add_by'] = $this->session->userdata('admin_user')->userName;
              
                        $insert= $this->supportmodel->insert('order_waybills',$post);
                        
                        if($insert){ $insertCount++;
                            if($user->wallet=='Prepaid' && $post['topay']!='Yes' && $post['ftopay']!='Yes'){
                                 $wdata['login_id'] =$post['login_id'];
                                 $wdata['amount'] = '-'.$total; 
                                 $wdata['reason'] = "Debit For Order Creation LR No : ".$post['lrnum'];
                                 $wdata['status'] = 'Confirm';
                                 $wdata['order_id'] = $post['job_id'];
                                 $wdata['add_by'] = $this->session->userdata('admin_user')->userName;
                                 $wdata['date'] = date('Y-m-d H:i:s');
                                 $this->supportmodel->insert('wallet',$wdata); 
                            }
                            $msg.= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order '.$post['lrnum'].'</h6>';
                         }
                         else{$msg.= '<h6 class="text-center mb-3" style="color:red">Failed To Add Lr. '.$post['lrnum'].'</h6>';  }  
                  }
                     else { $msg.= '<h6 class="text-center mb-3" style="color:red">'.$row[0].'<b>Failed Due to Pincodes</b></h6>';  }
                  
                }
                      else { $msg.= '<h6 class="text-center mb-3" style="color:red">'.$row[0].' - <b>Wrong Warehouse or panel</b></h6>';  }
                    }
                    else { $msg.= '<h6 class="text-center mb-3" style="color:red">'.$row[0].' - <b>Already exist</b></h6>';  }
                    $notAddCount = ($rowCount - $insertCount);
                    $msg1 = 'Imported successfully. Total Orders ('.$rowCount.') | Inserted ('.$insertCount.') |  Not Inserted ('.$notAddCount.')';
                }
                else{ $msg1= '<p class="red">Error on file upload, please try again.</p>'; }
		        $rowCount = $rowCount + 1;
		      }                        
           }
           else{ $msg1 = '<p class="red">Error on file upload, please try again.</p>';}
        }
        else{ $msg1 = '<p class="red">Invalid file, please select only CSV file.</p>';}
        $this->session->set_flashdata('error', $msg.'<br>'.$msg1);
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/order/bulk_lr');        
     }

    
    public function add_address(){
       $post = $this->input->post();  
       unset($post['submit']);  
        $post['login_id'] = $this->input->post('login_id');
        $num = $this->supportmodel->getRows('address',$post);
        if($num==0){$id= $this->supportmodel->insert('address',$post);  $detail = $this->supportmodel->find('address',$id);}
        else { $detail = $this->supportmodel->search('address',$post);}
       
       echo '<div class="courier">
                <div class="row">
                    <div style=" padding: 15px; width: 5%;">
                        <input type="radio" name="customer_id" value="'.$detail->id.'" checked="checked" class="pull-left">                       
                    </div>				
                    <div class="col-lg-11">
                          <p> <b>Contact Person :</b> '.$detail->name.'</p>
                         <p> <b>Company :</b> '.$detail->company.'</p>
                         <p> <b>Address :</b> '.$detail->address.' '.$detail->city.', '.$detail->state.'- '.$detail->pincode.'</p>    
                    </div>                                         
                </div>  
            </div>';
    }
    
    public function search_address(){
        $search = $this->input->post('search');
        $login_id = $this->input->post('login_id');
        $condition ="pincode like '%".$search."%' and login_id='".$login_id."'";
        $data = $this->supportmodel->show_condition('address','Desc',$condition);
        $u=0;
        foreach ($data as $detail){
               $u++;
           echo '<div class="courier">
                <div class="row">
                    <div style=" padding: 15px; width: 5%;">
                        <input type="radio" name="customer_id" value="'.$detail->id.'" class="pull-left">                       
                    </div>				
                    <div class="col-lg-11">
                         <p> <b>Contact Person :</b> '.$detail->name.'</p>
                         <p> <b>Company :</b> '.$detail->company.'</p>
                         <p> <b>Address :</b> '.$detail->address.' '.$detail->city.', '.$detail->state.'- '.$detail->pincode.'</p>    
                    </div>                                         
                </div>  
            </div>';
        }  if($u==0) { echo '<span class="red">Not Found!</span>';}
    }
    
    ///-----------------warehouse -------------------///
    public function warehouse($count=0){
          if(!in_array("View Warehouse", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
            
         if($count==='all'){$count=0;$this->session->unset_userdata('apply');} 
         $this->load->view('admin/header',['page_title'=>'All Warehouse']);
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
             $condition = "1=1";
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
             ///-------- customer ---------///
             if(!empty($this->input->post('customer'))){ $customer = str_replace("'","",$this->input->post('customer')); $this->session->set_userdata('customer',$customer);}
             else { $customer= $this->session->userdata('customer');} 
             if(!empty($customer)){  $condition.= " and (name like '%".$customer."%' || phone like '%".$customer."%'  || pincode like '%".$customer."%'|| nickname like '%".$customer."%')"; }
         }
         else {
              $condition= "1=1";
               $this->session->unset_userdata('customer');
               $this->session->unset_userdata('login_id');
          }          
        $config = array();
        $config["base_url"] = base_url() . "admin/order/warehouse";
        $config["total_rows"] = $this->supportmodel->getRows('pickup',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('pickup',$config["per_page"], $page, 'DESC',$condition);
        $data['customer'] = $this->supportmodel->select_rows('registration','id,first,last,email,phone,code','ASC');
       
        $data['detail'] = function($id){
             $show = $this->supportmodel->search_col('registration','first,last,code',array('id'=>$id));
             if(empty($show)){ return 'NA';} else { return html_escape($show->first.' '.$show->last).'<br><b>'.html_escape($show->code).'</b>'; }
        };
        $data['state']= $this->supportmodel->show('state','ASC');
        $data['condition']=$condition;
        $this->load->view('admin/all_warehouse', $data);
        $this->load->view('admin/footer');
    }
    
    public function show_warehouse(){
       $id = $this->input->post('id');
        $data = $this->supportmodel->find('pickup',$id);
        
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> PICKUP POINT DETAILS</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                    <div class="row">                                        
                        <div class="col-md-4"><label class="control-label mb-1">Pickup Point Name</label><br>'.$data->nickname.'</div>
                        <div class="col-md-4"><label class="control-label mb-1">Contact Name</label><br>'.$data->name.'</div>
                        <div class="col-md-4"><label class="control-label mb-1">Phone Number</label><br>'.$data->phone.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Address</label><br>'.$data->address.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Pincode</label><br>'.$data->pincode.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">City</label><br>'.$data->city.'</div> 
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">State</label><br>'.$data->state.'</div>
                     </div>                
            </div>';
        echo ' <div class="modal-footer">
            <a href="'. base_url("admin/order/edit_warehouse/{$id}").'" class="btn btn-primary">Edit</a>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>                
            </div>';
    }    
    public function warehouse_submit(){
        $post = $this->input->post();  
        unset($post['submit']);  
        $cond = "title IN ('Delhivery Dense','Delhivery Cargo','Delhivery Lite')";
        $api = $this->supportmodel->select_rows('b2b-partner','jwt','ASC',$cond);   
        $url='https://ltl-clients-api.delhivery.com/client-warehouse/create/';
        $param = array(
            'pin_code'=> $post['pincode'],
            'city'=> $post['city'],
            'state'=> $post['state'],
            'country'=> 'India',
            'address_details'=>array(
                'address'=> $post['address'],
                'contact_person'=> $post['name'],
                'phone_number'=> $post['phone'],
            ),
            'name'=> $post['nickname'],
            'ret_address'=>array(
                'address'=> $post['address'],
                'pin'=> $post['pincode'],
            )
        );  
        $json = json_encode($param);
       
        foreach ($api as $api){
            $token = $api->jwt;
            $accesstoken = 'Bearer '.$token;
            $output = $this->curl_post($url,$accesstoken,$json);
        }
        
         ///--------------B2C--------------------//
          $apiurl = 'https://track.delhivery.com/api/backend/clientwarehouse/create/';
          $data = array(
                    'phone'=> $post['phone'],
                     'city'=> $post['city'],
                     'name'=> $post['nickname'],
                     'pin'=> $post['pincode'],
                     'address'=> $post['address'],
                     'country'=> 'India',
                     'email'=> $post['email'],
                     'registered_name'=> $post['nickname'],
                     'return_address'=> $post['address'],
                     'return_pin'=> $post['pincode'],
                     'return_city'=> $post['city'],
                     'return_state'=> $post['state'],
                     'return_country'=> 'India');  
        $data_json = json_encode($data);
        $condition = "api!='' and partner like '%DELHIVERY%'";
        $key = $this->supportmodel->select_rows('partner','api','ASC',$condition); 
        
        foreach ($key as $key){
          $k = $key->api;
          $accesstoken1 ='Token '.$k; 
           $output = $this->curl_post($apiurl,$accesstoken1,$data_json);  
        }        
        
        if(array_key_exists("success",$output) && $output['success']==true){
            echo 1; 
            unset($post['email']); 
            unset($post['type']); 
            $this->supportmodel->insert('pickup',$post); 
            }
        else{print_r($output['error'][0]); }
    }
    
    public function edit_warehouse($id){ 
        $this->load->view('admin/header',['page_title'=>'Edit Warehouse']);
        $data['data'] = $this->supportmodel->find('pickup',$id);
         $this->load->view('admin/edit_warehouse', $data);
        $this->load->view('admin/footer');
    }
    
    public function update_warehouse($id){
        $post = $this->input->post();
        unset($post['submit']);
        if($this->supportmodel->update('pickup',$post,$id)){ 
            $this->session->set_flashdata('error','Successfully Updated.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/order/warehouse/all');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/order/edit_warehouse/{$id}");            
        }
    }
     
    public function rand_string($length) {
        $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        return substr(str_shuffle($chars),0,$length);
    }
    
    
   
    public function import_warehouse()
    {
        $redirect = 'admin/order/warehouse';
        if (!in_array('Add Warehouse', $GLOBALS['permission'])) {
            return redirect('admin/login/dashboard');
        }

        $setMessage = function ($message, $class = 'alert-danger') use ($redirect) {
            $this->session->set_flashdata('error', $message);
            $this->session->set_flashdata('error_class', $class);
            redirect($redirect);
        };

        if ($this->input->method() !== 'post' || !$this->input->post('importSubmit')) {
            return redirect($redirect);
        }

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK || strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION)) !== 'csv') {
            return $setMessage('Please choose a valid CSV file to import.');
        }

        $handle = fopen($_FILES['file']['tmp_name'], 'r');
        if (!$handle) {
            return $setMessage('Could not read the uploaded CSV file.');
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return $setMessage('CSV file is empty.');
        }
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $header = array_map(function ($name) { return strtoupper(trim($name)); }, $header);
        $required = ['CUSTOMER_CODE', 'PICKUP_POINT_NAME', 'CONTACT_NAME', 'PHONE', 'PINCODE', 'CITY', 'ADDRESS', 'STATE'];
        $missing = array_diff($required, $header);
        if (!empty($missing)) {
            fclose($handle);
            return $setMessage('CSV is missing required columns: ' . html_escape(implode(', ', $missing)));
        }

        $csvRows = [];
        $lineNumber = 1;
        while (($values = fgetcsv($handle)) !== false) {
            $lineNumber++;
            if (count($values) !== count($header)) {
                $csvRows[] = ['_line' => $lineNumber, '_raw_values' => $values, '_error' => 'Column count does not match the header.'];
                continue;
            }
            $csvRows[] = array_merge(array_combine($header, $values), ['_line' => $lineNumber]);
        }
        fclose($handle);
        if (empty($csvRows)) {
            return $setMessage('CSV file has no warehouse rows.');
        }

        $b2bAccounts = $this->supportmodel->select_rows(
            'b2b-partner', 'title,jwt', 'ASC', "title LIKE '%Delhivery%'"
        );
        $b2bUrl = 'https://ltl-clients-api.delhivery.com/client-warehouse/create/';
        $callWarehouseApi = function ($url, $jwt, $payload) {
            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $url,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Accept: application/json',
                    'Authorization: Bearer ' . $jwt
                ],
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $payload,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_SSL_VERIFYHOST => 0,
                CURLOPT_SSL_VERIFYPEER => 0
            ]);
            $body = curl_exec($curl);
            $curlError = curl_error($curl);
            $httpCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            return [
                'body' => $body,
                'response' => is_string($body) ? json_decode($body, true) : null,
                'curl_error' => $curlError,
                'http_code' => $httpCode
            ];
        };
        $apiErrorText = function ($result) {
            if (!empty($result['curl_error'])) {
                return 'cURL error: ' . $result['curl_error'];
            }

            $response = $result['response'];
            $details = '';
            if (is_array($response)) {
                foreach (['message', 'error', 'errors', 'detail', 'description'] as $key) {
                    if (isset($response[$key]) && $response[$key] !== '') {
                        $value = $response[$key];
                        $details = is_string($value) ? $value : json_encode($value);
                        break;
                    }
                }
                if ($details === '') {
                    $details = json_encode($response);
                }
            } elseif (is_string($result['body']) && trim($result['body']) !== '') {
                $details = trim($result['body']);
            }

            $details = preg_replace('/\\s+/', ' ', (string) $details);
            if (strlen($details) > 500) {
                $details = substr($details, 0, 500) . '...';
            }
            $httpCode = !empty($result['http_code']) ? 'HTTP ' . $result['http_code'] : 'No HTTP response';
            return $httpCode . ($details !== '' ? ': ' . $details : ': Empty or unreadable API response');
        };
        $rowResults = [];

        foreach ($csvRows as $row) {
            $line = (int) $row['_line'];
            if (isset($row['_error'])) {
                $rowResults[$line] = $row['_error'];
                continue;
            }

            $values = [];
            foreach ($required as $field) {
                $values[$field] = trim((string) $row[$field]);
            }
            $emptyFields = array_filter($required, function ($field) use ($values) { return $values[$field] === ''; });
            if (!empty($emptyFields)) {
                $rowResults[$line] = 'Missing required fields: ' . implode(', ', $emptyFields);
                continue;
            }

            $customer = $this->supportmodel->search('registration', ['code' => $values['CUSTOMER_CODE']]);
            if (!$customer) {
                $rowResults[$line] = 'Customer not found: ' . $values['CUSTOMER_CODE'];
                continue;
            }

            $registrationId = $customer->id;
            $duplicate = $this->supportmodel->search('pickup', [
                'pincode' => $values['PINCODE'],
                'login_id' => $registrationId
            ]);
            if ($duplicate) {
                $rowResults[$line] = 'Pincode already exists for this customer.';
                continue;
            }

            $b2bPayload = json_encode([
                'pin_code' => $values['PINCODE'],
                'city' => $values['CITY'],
                'state' => $values['STATE'],
                'country' => 'India',
                'address_details' => [
                    'address' => $values['ADDRESS'],
                    'contact_person' => $values['CONTACT_NAME'],
                    'phone_number' => $values['PHONE']
                ],
                'name' => $values['PICKUP_POINT_NAME'],
                'ret_address' => ['address' => $values['ADDRESS'], 'pin' => $values['PINCODE']]
            ]);

            $attempts = 0;
            $successfulApis = 0;
            $successfulApiAccounts = [];
            $apiErrors = [];
            foreach ($b2bAccounts as $account) {
                if (empty($account->jwt)) continue;
                $attempts++;
                $result = $callWarehouseApi($b2bUrl, $account->jwt, $b2bPayload);
                if (is_array($result['response']) && !empty($result['response']['success'])) {
                    $successfulApis++;
                    $successfulApiAccounts[] = trim($account->title);
                } else {
                    $apiErrors[] = trim($account->title) . ': ' . $apiErrorText($result);
                }
            }

            if ($attempts === 0) {
                $rowResults[$line] = 'No Delhivery B2B account has a JWT configured.';
                continue;
            }
            if ($successfulApis === 0) {
                $rowResults[$line] = implode(' | ', $apiErrors);
                continue;
            }

            $pickupId = $this->supportmodel->insert('pickup', [
                'login_id' => $registrationId,
                'nickname' => $values['PICKUP_POINT_NAME'],
                'name' => $values['CONTACT_NAME'],
                'phone' => $values['PHONE'],
                'address' => $values['ADDRESS'],
                'city' => $values['CITY'],
                'state' => $values['STATE'],
                'pincode' => $values['PINCODE']
            ]);
            if (!$pickupId) {
                $rowResults[$line] = 'Delhivery API succeeded, but saving the warehouse locally failed.';
            } elseif (!empty($apiErrors)) {
                $rowResults[$line] = 'SUCCESS: Warehouse saved locally; API succeeded for ' . implode(', ', $successfulApiAccounts) . '. Partial API failure: ' . implode(' | ', $apiErrors);
            } else {
                $rowResults[$line] = 'SUCCESS: Warehouse saved locally and API succeeded for ' . implode(', ', $successfulApiAccounts) . '.';
            }
        }

        $filename = 'warehouse-import-results-' . date('Ymd-His') . '.csv';
        $csvOutput = fopen('php://temp', 'w+');
        fputcsv($csvOutput, array_merge($header, ['IMPORT_RESULT']));
        foreach ($csvRows as $row) {
            if (isset($row['_raw_values'])) {
                $values = $row['_raw_values'];
            } else {
                $values = [];
                foreach ($header as $column) {
                    $values[] = $row[$column] ?? '';
                }
            }
            $values[] = $rowResults[$row['_line']] ?? 'Not processed.';
            fputcsv($csvOutput, $values);
        }
        rewind($csvOutput);
        $csvContent = stream_get_contents($csvOutput);
        fclose($csvOutput);

        $successCount = 0;
        $partialCount = 0;
        foreach ($rowResults as $resultMessage) {
            if (strpos($resultMessage, 'SUCCESS:') === 0) $successCount++;
            if (strpos($resultMessage, 'Partial API failure:') !== false) $partialCount++;
        }
        $failedCount = count($csvRows) - $successCount;
        if ($failedCount === 0 && $partialCount === 0) {
            $summaryMessage = 'SUCCESS: All ' . $successCount . ' warehouse row(s) imported successfully.';
            $summaryClass = 'alert-success';
        } else {
            $summaryMessage = 'Import result: ' . $successCount . ' successful, ' . $failedCount . ' failed or skipped, ' . $partialCount . ' partially successful.';
            $summaryClass = 'alert-warning';
        }

        $details = [];
        foreach ($csvRows as $row) {
            $line = (int) $row['_line'];
            $warehouseName = isset($row['PICKUP_POINT_NAME']) ? trim((string) $row['PICKUP_POINT_NAME']) : '';
            $label = 'CSV line ' . $line . ($warehouseName !== '' ? ' (' . $warehouseName . ')' : '');
            $details[] = html_escape($label) . ': ' . html_escape($rowResults[$line] ?? 'Not processed.');
        }
        $previousResultFile = $this->session->userdata('warehouse_import_result_path');
        if (is_string($previousResultFile) && is_file($previousResultFile)) {
            @unlink($previousResultFile);
        }
        $resultPath = tempnam(sys_get_temp_dir(), 'warehouse-import-');
        if ($resultPath === false || file_put_contents($resultPath, $csvContent) === false) {
            $summaryMessage .= ' Result CSV could not be prepared on the server.';
            $summaryClass = 'alert-danger';
        } else {
            $this->session->set_userdata([
                'warehouse_import_result_path' => $resultPath,
                'warehouse_import_result_filename' => $filename,
                'warehouse_import_result_pending' => true
            ]);
        }
        $message = html_escape($summaryMessage);
        if (!empty($details)) {
            $message .= '<br>' . implode('<br>', $details);
        }
        $this->session->set_flashdata('error', $message);
        $this->session->set_flashdata('error_class', $summaryClass);
        redirect($redirect);
    }

    public function download_warehouse_import_result()
    {
        if (!in_array('View Warehouse', $GLOBALS['permission'])) {
            return redirect('admin/login/dashboard');
        }
        $path = $this->session->userdata('warehouse_import_result_path');
        $filename = $this->session->userdata('warehouse_import_result_filename');
        if (!is_string($path) || !is_file($path)) {
            $this->session->set_flashdata('error', 'Warehouse import result file is no longer available. Please import the CSV again.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/order/warehouse');
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . basename($filename ?: 'warehouse-import-results.csv') . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        @unlink($path);
        $this->session->unset_userdata([
            'warehouse_import_result_path',
            'warehouse_import_result_filename',
            'warehouse_import_result_pending'
        ]);
        exit;
    }
    
      public function export_sample_warehouse(){
           $this->load->helper('download');
            $file_path = FCPATH . 'assets/sample-import-warehouse.csv';
            if (file_exists($file_path)) {
                force_download($file_path, NULL);
            } else {
                $this->session->set_flashdata('error', 'Some thing went wrong. Please try again.');
                $this->session->set_flashdata('error_class','alert-danger');
                redirect('admin/order/warehouse');
            }
    }
    
   
    public function report_warehouse(){
         if(!empty($this->input->post('condition'))){ $condition= $this->input->post('condition');}
       else {$condition='1=1';}  
        $order = $this->supportmodel->show_condition('pickup','Desc',$condition);
        $csvData[] =array("User Id","User Name","Customer Code", "Pickup Point", "Address","City", "State", "Pincode","Contact Person ", "Contact No","Status");

        foreach ($order as $order){
            $p = $this->supportmodel->find_col('registration','first,last,username,code',$order->login_id);
            $csvData[]=array($p->username,$p->first.' '.$p->last, str_replace(',', ' ',$p->code), str_replace(',', ' ',$order->nickname), str_replace(',', ' ',$order->address), str_replace(',', ' ',$order->city), $order->state,$order->pincode, $order->name, $order->phone,$order->status);
        }
       $this->csv_new($csvData,"warehouse");       
   }
   
    public function lrcheck(){
       $lr = $this->input->post('lrnum');
       echo $this->supportmodel->getRows('order_waybills',array('lrnum'=> $lr));
    }
    public function payment_mode(){   
      if(!in_array("Payment Mode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $this->load->view('admin/payment_mode');
      $this->load->view('admin/footer');
    }
//     public function change_payment(){
//         $lr = $lrnum = $this->input->post('lr');
//         $mode = $this->input->post('d_mode');
//         $condition ="lrnum='".$lrnum."' and awb_status!='Not Picked'";
//         $data = $this->supportmodel->search('order_waybills',$condition);
//         $num=  $this->supportmodel->getRows('b2b_billing',"lr like '%".$lrnum."%'");
//         if((!empty($data) && $num==0) ||  $this->session->userdata('admin_user')->userName=='kavita'){
//             $user = $this->supportmodel->find_col('registration','gstpre,gstpercentage,wallet',$data->login_id);
//             $suffix= $this->suffix_date($data->login_id,$data->date);
//             if(!empty($suffix)){$b2bpanel= $data->panel." ".$suffix;}
//             else {$b2bpanel= $data->panel;}
            
//             if(empty($data->freight)){$freight=0;} else{$freight = $data->freight;}
//             if(empty($data->fsc)){$fsc=0;}else {$fsc = $data->fsc;}
//             if(empty($data->rov)){$rov=0;}else {$rov = $data->rov;}
//             if(empty($data->oda)){$oda=0;}else {$oda = $data->oda;}
//             if(empty($data->fm)){$fm=0;}else {$fm = $data->fm;}
//             if(empty($data->abc)){$abc=0;}else {$abc = $data->abc;}
//             if(empty($data->green)){$green=0;}else {$green = $data->green;}
//             if(empty($data->docket)){$docket=0;}else {$docket=$data->docket;}
//             if(empty($data->handling)){$handling=0;}else {$handling = $data->handling;}
//             if(empty($data->lm)){$lm=0;}else {$lm=$data->lm;}
//             if(empty($data->discount)){$discount=0;}else {$discount=$data->discount;}
                           
//             $subtotal = $freight + $fsc + $rov + $oda + $docket + $fm + $abc + $green + $handling + $lm - $discount;
//             if($mode=='Prepaid'){$topay=0; $post['d_mode']='Prepaid';}
//             else{ 
//                 $post['d_mode']='CoD';
//                 $info = $this->divisor($b2bpanel,$data->login_id);  
//                 $topay =$info->topay;
//                 $post['amount']= $this->input->post('amount');
//                 $post['cod']=$topay;
//             } 
//             $total = $subtotal + $topay;
           
//             $min=$this->mincost($b2bpanel, $data->login_id);
//             if($total<$min){$total=$min;}
//             if(empty($data->gst) || $data->gst==0){ $post['gst']=0;}
//             else { $gst = $total*$user->gstpercentage/100;  $post['gst'] = round($gst,2);}
//             $grand = $total + $post['gst'];
//             $post['cod']=$topay;
//             $post['total']= $post['lastpay']= round($grand,2);
          
//              if($mode=='Prepaid'){$post['profit'] = $post['amount'] = $post['ftopay'] = $post['topay']='';}
//              else if($mode=='To-Pay'){
//                 $post['profit']= $post['ftopay']='';
//                 $post['topay']='Yes';
//             }
//              else if($mode=='Franchise-ToPay'){
//                 $post['profit']= $this->input->post('profit');
//                 $post['ftopay']='Yes';
//                 $post['topay']='';
//               }
//             else{
//                 $post['profit']= $post['ftopay']=$post['topay']='';
//               }
             
//              if($data->ftopay=='Yes'){$old='Franchise-ToPay';}
//              else if($data->topay=='Yes'){$old='ToPay';}
//              else {$old=$data->d_mode;}
//              $post['instruction'] = $old.' To '.$mode.' by '.$this->session->userdata('admin_user')->userName.'-'.date('d-m-Y');
             
//              $this->supportmodel->update_condition('order_waybills',$post,array('lrnum'=>$lr)); 
//               $wnum = $this->supportmodel->getRows('wallet',"reason like 'Refund For Amount settle in Topay of LR No : ".$lr."'"); 
//              if($wnum>0){
//                   $this->supportmodel->insert('mode_change',array('lr'=>$lr,'date'=>date('d-m-Y'),'add_by'=>$this->session->userdata('admin_user')->userName,'mode'=>$old.' To '.$mode,'type'=>'B2B')); 
//              }
             
//              if($user->wallet=='Prepaid'){
//                 $con = "login_id ='".$data->login_id."' and reason like '%Debit For Order Creation LR No : ".$lr."%'";
                
//                 if($mode=='Franchise-ToPay' || $mode=='To-Pay'){
//                     $con1 = "login_id ='".$data->login_id."' and reason like '%Debit For Payment Mode Change LR No : ".$lr."%'";
//                     $this->supportmodel->delete_condition('wallet',$con);
//                     $this->supportmodel->delete_condition('wallet',$con1);
//                 }
//                 else {
//                     $num =  $this->supportmodel->getRows('wallet',$con);
//                     if($num>0){ 
//                       $wallet = $this->supportmodel->wallet("reason like '%".$lr."%'");
//                       if($wallet<0){ $wallet = str_replace('-', '', $wallet); }
            
//                       $debit = $post['total']-$wallet; 
//                       if($debit>0 && $debit!=0){
//                         $new['login_id']=$data->login_id;
//                         $new['status'] = 'Confirm';
//                         $new['transaction'] = $lr;
//                         $new['amount'] = '-'.$debit;
//                         $new['reason'] = "Debit For Payment Mode Change LR No : ".$lr;
//                         $new['add_by'] =  $this->session->userdata('admin_user')->userName;
//                         $new['date'] = date('Y-m-d H:i:s');
//                         $this->supportmodel->insert('wallet',$new);
//                       }
//                       else if($debit<0 && $debit!=0){
//                         $new['login_id']=$data->login_id;
//                         $new['status'] = 'Confirm';
//                         $new['transaction'] = $lr;
//                         $new['amount'] = str_replace('-','',$debit);
//                         $new['reason'] = "Refund For Payment Mode Change LR No : ".$lr;
//                         $new['add_by'] =  $this->session->userdata('admin_user')->userName;
//                         $new['date'] = date('Y-m-d H:i:s');
//                       // $this->supportmodel->insert('wallet',$new); 
//                       }
//                     }
//                     else {
//                         $new['login_id']=$data->login_id;
//                         $new['status'] = 'Confirm';
//                         $new['transaction'] = $lr;
//                         $new['amount'] = '-'.$post['total'];
//                         $new['reason'] = "Debit For Order Creation LR No : ".$lr;
//                         $new['add_by'] =  $this->session->userdata('admin_user')->userName;
//                         $new['date'] = date('Y-m-d H:i:s');
//                         $this->supportmodel->insert('wallet',$new); 
//                     }
//                 }
//              }
//              $this->session->set_flashdata('error','Successfully Update');
//              $this->session->set_flashdata('error_class','alert-success');
//         }
//         else {  $this->session->set_flashdata('error','This Lr is not exist. or You Cant Change it');
//             $this->session->set_flashdata('error_class','alert-danger');
//          }
//       return redirect('admin/order/payment_mode');     
//     }
    
//      public function import_mode(){
//         $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
//         if($this->form_validation->run() == true){
//           $insertCount  = $rowCount = $notAddCount = 0; 
//           if(is_uploaded_file($_FILES['file']['tmp_name'])){
//               $file = $_FILES['file']['tmp_name'];
//               $handle = fopen($file, "r");  
//               while(($row = fgetcsv($handle, 1000, ",")) !== false){
//                   if($rowCount<>0 && !empty($row)){
//                       $lr = $lrnum = $row[0];
//                       $mode = $row[1];
//                       $condition ="lrnum='".$lrnum."'";
//                       $data = $this->supportmodel->search('order_waybills',$condition);
//                       $num=  $this->supportmodel->getRows('b2b_billing',"lr like '%".$lrnum."%'");
//                       $suffix = $this->suffix_date($data->login_id,$data->date);
//                       if(!empty($suffix)){$b2bpanel= $data->panel." ".$suffix;}
//                       else {$b2bpanel= $data->panel;}
                       
//                       if(!empty($data) && $num==0 && !empty($mode)){
//                           $user = $this->supportmodel->find_col('registration','wallet,gstpercentage,gstpre',$data->login_id);
//                           if(empty($data->freight)){$freight=0;} else{$freight = $data->freight;}
//                           if(empty($data->fsc)){$fsc=0;}else {$fsc = $data->fsc;}
//                           if(empty($data->rov)){$rov=0;}else {$rov = $data->rov;}
//                           if(empty($data->oda)){$oda=0;}else {$oda = $data->oda;}
//                           if(empty($data->docket)){$docket=0;}else {$docket=$data->docket;}
//                           if(empty($data->fm)){$fm=0;}else {$fm = $data->fm;}
//                           if(empty($data->abc)){$abc=0;}else {$abc = $data->abc;}
//                           if(empty($data->green)){$green=0;}else {$green = $data->green;}
//                           if(empty($data->handling)){$handling=0;} else {$handling = $data->handling;}
//                           if(empty($data->lm)){$lm=0;}else {$lm=$data->lm;}
//                           if(empty($data->discount)){$discount=0;}else {$discount=$data->discount;}
           
                           
//                           $subtotal = $freight + $fsc + $rov + $oda + $docket + $fm + $abc + $green + $handling + $lm - $discount;
                           
//                           if($mode=='Prepaid'){$topay=0; $post['d_mode']='Prepaid'; }
//                           else{ 
//                               $post['d_mode']='CoD'; 
//                               $info = $this->divisor($b2bpanel,$data->login_id); 
//                               $topay =$info->topay;
//                               $post['amount']= $row[2];
//                               $post['cod']=$topay;
//                           }
//                           $total = $subtotal + $topay; 
                          
//                           $min= $this->mincost($b2bpanel, $data->login_id);
//                           if($total<$min){$total=$min;}
                           
//                           if($user->gstpre=='No'){ $post['gst']=0;}
//                           else { $gst = $total*$user->gstpercentage/100;  $post['gst'] = round($gst,2);}
//                           $grand = $total + $post['gst'];
//                           $post['cod']=$topay;
//                           $post['total']= $post['lastpay']= round($grand,2);
                           
//                           if($mode=='Prepaid'){ $post['profit'] = $post['amount'] = $post['ftopay'] = $post['topay']='';  }
//                           else if($mode=='To-Pay'){
//                               $post['profit']= $post['ftopay']='';
//                               $post['topay']='Yes';
//                           }
//                           else if($mode=='Franchise-ToPay'){
//                               $post['profit']= $row[3];
//                               $post['ftopay']='Yes';
//                               $post['topay']='';
//                           }
//                           else if($mode=='CoD'){
//                               $post['profit']= $post['ftopay']=$post['topay']='';
//                           }
             
//                           if($data->ftopay=='Yes'){$old='Franchise-ToPay';}
//                           else if($data->ftopay=='Yes'){$old='ToPay';}
//                           else {$old=$data->d_mode;}
//                           $post['instruction'] = $old.' To '.$mode.' by '.$this->session->userdata('admin_user')->userName.'-'.date('d-m-Y');
                           
//                           $this->supportmodel->update_condition('order_waybills',$post,array('lrnum'=>$lr));
//                           $wnum = $this->supportmodel->getRows('wallet',"reason like 'Refund For Amount settle in Topay of LR No : ".$lr."'"); 
//                           if($wnum>0){
//                               $this->supportmodel->insert('mode_change',array('lr'=>$lr,'date'=>date('d-m-Y'),'add_by'=>$this->session->userdata('admin_user')->userName,'mode'=>$old.' To '.$mode,'type'=>'B2B')); 
//                           }
                           
//                           if($user->wallet=='Prepaid'){
//                               $con = "login_id ='".$data->login_id."' and reason like '%Debit For Order Creation LR No : ".$lr."%'";
//                               if($mode=='Franchise-ToPay' || $mode=='To-Pay'){
//                                   $con1 = "login_id ='".$data->login_id."' and reason like '%Debit For Payment Mode Change LR No : ".$lr."%'";
//                                   $this->supportmodel->delete_condition('wallet',$con);
//                                   $this->supportmodel->delete_condition('wallet',$con1);                                   
//                               }
//                               else {
//                                   $num =  $this->supportmodel->getRows('wallet',$con);
//                                   if($num>0){ 
//                                         $debit = $post['total']-$data->total;
//                                          if($debit>0 && $debit!=0){
//                                         $new['login_id']=$data->login_id;
//                                         $new['status'] = 'Confirm';
//                                         $new['transaction'] = $lr;
//                                         $new['amount'] = '-'.$debit;
//                                         $new['reason'] = "Debit For Payment Mode Change LR No : ".$lr;
//                                         $new['add_by'] =  $this->session->userdata('admin_user')->userName;
//                                         $new['date'] = date('Y-m-d H:i:s');
//                                         $this->supportmodel->insert('wallet',$new); 
//                                          }
//                                   }
//                                   else {
//                                       $new['login_id']=$data->login_id;
//                                       $new['status'] = 'Confirm';
//                                       $new['transaction'] = $lr;
//                                       $new['amount'] = '-'.$post['total'];
//                                       $new['reason'] = "Debit For Order Creation LR No : ".$lr;
//                                       $new['add_by'] =  $this->session->userdata('admin_user')->userName;
//                                       $new['date'] = date('Y-m-d H:i:s');
//                                       $this->supportmodel->insert('wallet',$new); 
//                                   }
//                               }
//                           }
//                           $insertCount++;
//                         } 
//                         $notAddCount = ($rowCount - $insertCount);                       
//                         $successMsg = 'LR imported successfully. Total Rows ('.$rowCount.') | Updated ('.$insertCount.') Not Updated ('.$notAddCount.')';
//                         $this->session->set_flashdata('error', $successMsg);
//                         $this->session->set_flashdata('error_class','alert-success');
//                     }
//                     else{
//                       $this->session->set_flashdata('error', 'Error on file upload, please try again.');
//                       $this->session->set_flashdata('error_class','alert-danger');
//                     }
// 		   $rowCount = $rowCount + 1;
// 		 }                        
//               }
//               else{
//                   $this->session->set_flashdata('error', 'Error on file upload, please try again.');
//                   $this->session->set_flashdata('error_class','alert-danger');
//                 }
//         }
//         else{
//              $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
//              $this->session->set_flashdata('error_class','alert-danger');
//         }         
//       redirect('admin/order/payment_mode');
//     } 

     public function change_payment()
    {
        if (!in_array('Payment Mode', $GLOBALS['permission'])) return redirect('admin/login/dashboard');
        try {
            $this->apply_payment_mode_change($this->input->post('lr'), $this->input->post('d_mode'), $this->input->post('amount'));
            $this->session->set_flashdata('error', 'Payment mode updated successfully.');
            $this->session->set_flashdata('error_class', 'alert-success');
        } catch (Exception $e) {
            $this->session->set_flashdata('error', html_escape($e->getMessage()));
            $this->session->set_flashdata('error_class', 'alert-danger');
        }
        return redirect('admin/order/payment_mode');
    }

    public function import_mode()
    {
        if (!in_array('Payment Mode', $GLOBALS['permission'])) return redirect('admin/login/dashboard');
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        $updated = 0;
        $errors = [];
        if ($this->form_validation->run() && isset($_FILES['file']['tmp_name']) && is_uploaded_file($_FILES['file']['tmp_name'])) {
            $handle = fopen($_FILES['file']['tmp_name'], 'r');
            if ($handle) {
                fgetcsv($handle);
                $line = 1;
                while (($row = fgetcsv($handle)) !== false) {
                    $line++;
                    if (!array_filter($row, function ($cell) { return trim((string)$cell) !== ''; })) continue;
                    try {
                        $this->apply_payment_mode_change($row[0] ?? '', $row[1] ?? '', $row[2] ?? 0, true);
                        $updated++;
                    } catch (Exception $e) {
                        $errors[] = 'Row '.$line.': '.$e->getMessage();
                    }
                }
                fclose($handle);
            } else { $errors[] = 'Unable to read CSV file.'; }
        } else { $errors[] = 'Please upload a valid CSV file.'; }
        $this->session->set_flashdata('error', html_escape('Updated: '.$updated.'. Failed: '.count($errors).'. '.implode(' ', array_slice($errors, 0, 10))));
        $this->session->set_flashdata('error_class', $errors ? 'alert-danger' : 'alert-success');
        return redirect('admin/order/payment_mode');
    }

    private function apply_payment_mode_change($lr, $mode, $amount, $isImport = false)
    {
        $lr = trim((string)$lr);
        $mode = strcasecmp(trim((string)$mode), 'COD') === 0 ? 'CoD' : trim((string)$mode);
        if ($lr === '' || !in_array($mode, ['Prepaid', 'CoD'], true)) throw new InvalidArgumentException('Provide an LR and Prepaid or COD payment mode.');
        $this->db->trans_begin();
        try {
            $order = $this->db->query('SELECT * FROM order_waybills WHERE lrnum = ? FOR UPDATE', [$lr])->row();
            if (!$order || $order->status !== 'Complete' || in_array($order->awb_status, ['Not Picked', 'Delivered', 'RTO', 'LOST'], true)) throw new InvalidArgumentException('Order is missing or its status does not allow a payment change.');
            if ($this->db->from('b2b_billing')->like('lr', $lr)->count_all_results() > 0) throw new InvalidArgumentException('Payment mode cannot be changed for a billed order.');
            if ($order->topay === 'Yes' || $order->ftopay === 'Yes') throw new InvalidArgumentException('To-Pay orders require settlement review before conversion.');
            $customer = $this->db->query('SELECT id, wallet, gstpercentage, gstpre FROM registration WHERE id = ? FOR UPDATE', [$order->login_id])->row();
            if (!$customer) throw new InvalidArgumentException('Customer was not found.');
            if ($mode === 'CoD' && (!is_numeric($amount) || !is_finite((float)$amount) || (float)$amount <= 0)) {
                throw new InvalidArgumentException('Enter a valid positive COD collection amount.');
            }
            // Payment changes use the charges already saved with the order.
            $subtotal = 0;
            foreach (['freight', 'fsc', 'rov', 'oda', 'docket', 'fm', 'abc', 'green', 'handling', 'lm'] as $field) {
                $subtotal += (float)($order->$field ?? 0);
            }
            $subtotal -= (float)($order->discount ?? 0);
            $cod = $mode === 'CoD' ? (float)($order->cod ?? 0) : 0;
            $total = $subtotal + $cod;
            // Preserve each original entry point's GST rule.
            $taxable = $isImport ? $customer->gstpre !== 'No' : !empty($order->gst);
            $gst = $taxable ? round($total * (float)$customer->gstpercentage / 100, 2) : 0;
            $grand = round($total + $gst, 2);
            $post = ['d_mode' => $mode, 'amount' => $mode === 'CoD' ? round((float)$amount, 2) : 0,
                'cod' => $cod, 'gst' => $gst, 'total' => $grand, 'lastpay' => $grand,
                'topay' => '', 'ftopay' => '', 'profit' => 0];
            $actor = $this->session->userdata('admin_user')->userName;
            $post['instruction'] = $order->d_mode.' To '.$mode.' by '.$actor.'-'.date('d-m-Y');
            if (in_array($customer->wallet, ['Prepaid', 'Postpaid'], true)) {
                // Include previous debits/refunds for this customer's exact LR only.
                $entries = $this->db->select('amount, reason')->from('wallet')
                    ->where('login_id', $order->login_id)->where('status', 'Confirm')
                    ->group_start()->where('transaction', $lr)
                    ->or_where_in('reason', [
                        'Debit For Order Creation LR No : '.$lr,
                        'Debit For Payment Mode Change LR No : '.$lr,
                        'Refund For Payment Mode Change LR No : '.$lr
                    ])->group_end()->get()->result();
                $netWallet = 0;
                foreach ($entries as $entry) $netWallet += (float)$entry->amount;
                $delta = round((float)$post['total'] + $netWallet, 2);
                if ($delta != 0) {
                    $reason = empty($entries) && $delta > 0
                        ? 'Debit For Order Creation LR No : '.$lr
                        : ($delta > 0 ? 'Debit' : 'Refund').' For Payment Mode Change LR No : '.$lr;
                    $this->db->insert('wallet', [
                    'login_id' => $order->login_id, 'status' => 'Confirm', 'transaction' => $lr,
                    'amount' => -$delta, 'reason' => $reason,
                    'add_by' => $actor, 'date' => date('Y-m-d H:i:s')
                    ]);
                }
            }
            $this->db->where('id', $order->id)->update('order_waybills', $post);
            $this->db->insert('mode_change', ['lr' => $lr, 'date' => date('d-m-Y'), 'add_by' => $actor,
                'mode' => $order->d_mode.' To '.$mode, 'type' => 'B2B']);
            if (!$this->db->trans_status()) throw new RuntimeException('Payment update failed; no changes were saved.');
            $this->db->trans_commit();
        } catch (Exception $e) {
            $this->db->trans_rollback();
            throw $e;
        }
    }
    
    public function show_pickup(){
       $id = $this->input->post('id');
        $data = $this->supportmodel->find_col('order_waybills','id,lrnum,login_id,status,pickup,,qty,date',$id);
        $pick = $this->supportmodel->find('pickup',$data->pickup);
          $se = '<option value="Open">Open</option> <option value="Not_Picked">Not_Picked</option> <option value="Picked">Picked</option> ';
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> Pickup Request Details</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                    <div class="row"> 
                        <div class="col-md-4"><label class="control-label mb-1">LR No</label><br>'.$data->lrnum.'</div>
                        <div class="col-md-4"><label class="control-label mb-1">Pickup Date </label><br>'.date('d M, Y', strtotime($data->date)).'</div>
                        <div class="col-md-4"><label class="control-label mb-1">Package Count</label><br>'.$data->qty.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Pickup Point Name</label><br>'.$pick->nickname.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Contact Name</label><br>'.$pick->name.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Phone Number</label><br>'.$pick->phone.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Address</label><br>'.$pick->address.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">Pincode</label><br>'.$pick->pincode.'</div>
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">City</label><br>'.$pick->city.'</div> 
                        <div class="col-md-4"><label class="control-label mb-1 mt-4">State</label><br>'.$pick->state.'</div>'; 
                       
        
                 echo   '<div class="col-md-6">                          
                         <label class=" mt-20">Status</label>
                          <select class="form-control form-white" name="status" id="status" onclick="check_pick()"  required="required">'.$se.'</select>
                         </div>
                        <div class="col-md-6" id="reason" style="display:none">                          
                         <label class=" mt-20">Reason</label>
                           <input type="text" name="detail" id="detail" placeholder="Enter the reason of not picked" class="form-control form-white">
                           <span class="red" id="rerror"></span>
                         </div> 
                       <div class="col-md-6" id="show_info">  
                       <div id="addmore" style="display:none">  
                             <label class=" mt-20">Docket Nos</label>
                               <div id="pay-invoice">
                                 <div class="row" id="row0"> 
                                   <div class="col-lg-6"> <input type="text" name="lr" id="lr"  class="form-control form-white" onkeyup="checkInput(this)"></div>
                                 </div> 
                             </div> <span class="red" id="lerror"></span>
                         </div>
                        </div> 
                         
                    </div>                
            </div>';
                 $button ='<input type="button" onclick="submit('.$data->id.')" value="Submit" id="update" class="btn btn-primary">';
       
        echo '<div class="modal-footer col-md-12 mt-4">'.$button.' 
                <input type="button" onclick="lr('.$pick->id.')" value="Mark Picked UP" id="add" class="btn btn-primary" style="opacity:0">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>';
    }
    public function submit(){
        $status = $this->input->post('status');
        if($status!='Open'){
            if($status=='Picked'){ $post['remark']= $post['awb_status']  = $this->input->post('status'); 
                if(!empty($this->input->post('lr'))){ $post['lrnum']  = $this->input->post('lr'); }
            }
            else {$post['remark'] = $this->input->post('status').'-'.$this->input->post('detail');}
            $post['statusDate'] = $post['pickupDate'] = date('d-m-Y');
            $id = $this->input->post('id');
       $this->supportmodel->update('order_waybills',$post,$id);
       }
      echo 'Successfully Updated.';
    }
   
    
    public function non_listed(){
       if(!in_array("Non Listed LRs", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
       $this->load->view('admin/header',['page_title'=>'Find Non Listed LRs']);
       $this->load->view('admin/non_listed');
       $this->load->view('admin/footer');
    } 
    public function import_nonlisted() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $key['order'] = [];
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $lr = $row[0];
                //  $this->supportmodel->insert('truxwaybill',array('waybill'=>$row[0]));
                    $num = $this->supportmodel->getRows('order_waybills',array('lrnum'=>$lr));
                     if($num==0 ){
                      array_push($key['order'], array("lr"    => $lr));   
                      $insertCount++;
                     }
                     else{$updateCount++;}
                     
                    $notAddCount = ($rowCount - $insertCount - $updateCount);                       
                    $successMsg = 'File imported successfully. Total Rows ('.$rowCount.') | Non Listed ('.$insertCount.') | Listed ('.$updateCount.')';
                    $this->session->set_flashdata('error', $successMsg);
                    $this->session->set_flashdata('error_class','alert-success');
                  }
                  else{
                     $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                  }
		   $rowCount = $rowCount + 1;
		 } 
                 $this->load->view('admin/header',['page_title'=>'Find Non Listed LRs']);
                     $this->load->view('admin/non_listed',$key);
                     $this->load->view('admin/footer');
           }
           else{
              $this->session->set_flashdata('error', 'Error on file upload, please try again.');
              $this->session->set_flashdata('error_class','alert-danger');
               return redirect('admin/order/non_listed');
           }
        }
        else{
           $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
           $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/order/non_listed');
        }         
     }
     ///------ dtdc -------------//
     
    public function dtdc($count=0){
        if($count==='all'){$count=0;$this->session->unset_userdata('apply');}       
        $this->load->view('admin/header',['page_title'=>'DTDC']);
        $condition = "panel='DTDC B2B' and awb_status='manifested'";
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
            $this->session->set_userdata('apply','apply');
             
             //-----login --------///
            if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
            else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
            ///--------- lr------------//
            if(!empty($this->input->post('lr'))){$lr = $this->input->post('lr'); $condition.= " and lrnum like '%".$lr."%'";  }
            
            ///--------- DTDC lr------------//
            if(!empty($this->input->post('dlr'))){$dlr = $this->input->post('dlr'); $condition.= " and waybills like '%".$dlr."%'";  }
            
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
                }else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }
         else {
              $date1 = date('Y-m-d'); 
              $this->session->set_userdata('date','Today');
              $condition.= " and date like '%".$date1."%'";             
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }           
        $config = array();
        $config["base_url"] = base_url() . "admin/order/dtdc";
        $config["total_rows"] = $this->supportmodel->getRows('order_waybills',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit_col('order_waybills','id,login_id,lrnum,waybills,date',$config["per_page"], $page, 'DESC',$condition);
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
       
        $data['user'] = function($id){
            $show = $this->supportmodel->find_col('registration','username',$id); 
            return $show->username;
         };
        
        $data['condition'] = $condition;
        $this->load->view('admin/dtdc', $data);
        $this->load->view('admin/footer');
    }   
    public function dtdc_update(){
        $id = $this->input->post('id');
        $data = $this->supportmodel->find_col('order_waybills','id,lrnum,waybills',$id); 
         echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> Update LR</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                   <input type="hidden" name="'.$this->security->get_csrf_token_name().'" value="'.$this->security->get_csrf_hash().'" /> 
                   <div class="row">                                        
                        <div class="col-md-12">  <label style="width: 100%;color: #3f51b5;font-size: 16px;">LR No : '.$data->lrnum.'</label></div>
                        <div class="col-md-6"> 
                         <input type="hidden" name="id" id="id" value="'.$data->id.'">
                         <label class=" mt-20">DTDC LR</label>
                           <input type="text" class="form-control" name="waybills" value="'.$data->waybills.'">   
                        </div>                        
                    </div>                
            </div>';
        echo ' <div class="modal-footer">
                 <input type="submit" id="submit" value="Submit" class="btn btn-primary">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>                
            </div>';        
    }
    public function dtdc_save(){
        $post['waybills'] = $this->input->post('waybills');
        $post['add_by'] = $this->session->userdata('admin_user')->userName;
        $id = $this->input->post('id');        
        echo $this->supportmodel->update('order_waybills',$post,$id);        
    }
    
    public function report_all(){
        if(!empty($this->input->post('panel'))){ $condition= array('panel'=>$this->input->post('panel'));}
        else if(!empty($this->input->post('condition'))){ $condition= $this->input->post('condition');}
        else {$condition='1=1';}
        $csvData[]=array("User Id","User Name", "LRN","Master Waybill","Product","Order Id","No of Boxes","Actual Weight","Charged Weight","Courier Partner","Manifest Date","Pickup Date","Expected Date","Invoice Number","Invoice Value","Ewaybill",  "Insurance",  "Client Location/warehouse","Pickup Address","Pickup City","Pickup State","Pickup Pincode","Pickup Contact No","Consignee Name","Consignee Phone", "Consignee Address","Destination City","Destination State","Destination Pincode","Last Scan Location","Last Scan Date","Current Status","Remarks","Delivered Date","Payment Type","Collectable COD","Profit Amount","Rates","Final Billable Weight","Freight Charges","FSC Charges","Forwards Frt Charges (Frt + FSC)","RTO Frt Charges (Frt + FSC)","Total FRT (FWD+RTO)","ROV","Insurance","COD","Waybill Charge","ODA","Handling Charge","FM Charge","Appointment Charge","Green Charge","GST",  "Charged Amount");
       
        $key  =   $this->supportmodel->select_rows('order_waybills','panel,pickupDate,topay,ftopay,profit,ewaybill,statusLocation,statusDate,description,qty,customer_id,login_id,lrnum,weight,cweight,order_id,pickup,date,remark,waybills,awb_status,freight,inv,fsc,abc,rov,rate,cod,lm,discount,gst,handling,fm,docket,oda,green,d_mode,amount,lastpay,insurance,n_value','DESC',$condition); 
        foreach ($key as $key){ 
          $p = $this->supportmodel->find_col('registration','first,last,username,gstpercentage',$key->login_id);
          $pick = $this->supportmodel->find_col('pickup','city,nickname,phone,address,pincode,state',$key->pickup);
          $customer = $this->supportmodel->find_col('address','city,name,phone,address,pincode,state',$key->customer_id);
          if($p){$username = $p->username; $name=$p->first.' '.$p->last; } 
          else {$username = $name= 'NA'; }
          if(!empty($key->pickupDate)){$date =$date1 = $key->pickupDate;} else {$date=''; $date1=$key->date;}
        
          if($customer && $pick && $customer->city==$pick->city){ $edate= date("d-m-Y", strtotime("+1 days $date1"));}
          else if($customer && $pick && $customer->state==$pick->state){ $edate= date("d-m-Y", strtotime("+3 days $date1"));}
          else{ $edate= date("d-m-Y", strtotime("+7 days $date1"));}
         
          $n_value = explode(',',$key->n_value);
          $invoice_value =0;

            foreach ($n_value as $value) {
                if (is_numeric($value)) {
                    $invoice_value += (float)$value;
                }
            }
        //   foreach ($n_value as $n_value){ 
        //       if(!is_numeric($n_value)){$invoice_value = $invoice_value + $n_value;   }
        //   }
          if($key->awb_status=='Delivered'){ $ddate= $key->statusDate;}  else {$ddate='';}
        
          if($key->topay=='Yes'){ $mode= 'To-Pay';}
          else if($key->ftopay=='Yes'){$mode= 'Franchise-ToPay';} 
          else { $mode= $key->d_mode; }
        
          $panel = $key->panel;
          $fwrd = $key->freight + $key->fsc;
          if($key->awb_status=='RTO'){$rto=$fwrd; $sum = 2*$key->lastpay;}
          else{$rto=0;   $sum = $key->lastpay;}
          $tfr= $fwrd +$rto;
             
          if($key->insurance=='Yes'){$rov =0; $insurance = $key->rov;}
          else { $rov = $key->rov; $insurance=0;}
          $gstpr = $p->gstpercentage + 100;
          $taxable = $sum*100/$gstpr; $gst= $sum- $taxable;
          if(!empty($key->amount)){$cod =$key->amount;} else { $cod=0;}
          if(!empty($key->profit)){$profit =$key->profit;} else { $profit=0;}
          $csvData[]= array(
            $username,
            $name,
            $key->lrnum,
            explode(',',$key->waybills)[0],
            str_replace(',','',$key->description),
            explode(',',$key->order_id)[0],
            $key->qty,
        
            round((float)$key->weight,2),
            round((float)$key->cweight,2),
        
            $panel,
            date('d-m-Y h:i A',strtotime($key->date)),
            $date,
            $edate,
        
            explode(',',$key->inv)[0],
        
            round((float)$invoice_value,2),
        
            str_replace(',','',$key->ewaybill),
            $key->insurance,
        
            str_replace(',','',$pick->nickname),
            str_replace(',','',$pick->address),
            str_replace(',','',$pick->city),
            str_replace(',','',$pick->state),
            str_replace(',','',$pick->pincode),
            str_replace(',','',$pick->phone),
        
            str_replace(',','',$customer->name),
            str_replace(',','',$customer->phone),
            str_replace('"','',str_replace(',','',$customer->address)),
            str_replace(',','',$customer->city),
            str_replace(',','',$customer->state),
        
            $customer->pincode,
        
            str_replace(',','',$key->statusLocation),
            $key->statusDate,
            $key->awb_status,
            str_replace(',','',$key->remark),
        
            $ddate,
            $mode,
        
            round((float)$cod,2),
            round((float)$profit,2),
        
            (float)$key->rate,
            (float)$key->cweight,
        
            round((float)$key->freight,2),
            round((float)$key->fsc,2),
            round((float)$fwrd,2),
            round((float)$rto,2),
            round((float)$tfr,2),
        
            round((float)$rov,2),
            round((float)$insurance,2),
        
            round((float)$key->cod,2),
            round((float)$key->docket,2),
            round((float)$key->oda,2),
            round((float)$key->handling,2),
            round((float)$key->fm,2),
            round((float)$key->abc,2),
            round((float)$key->green,2),
        
            round((float)$gst,2),
            round((float)$sum,2)
        );
        
        //  $csvData[]= array($username,$name,$key->lrnum,explode(',',$key->waybills)[0],str_replace(',','',$key->description),explode(',',$key->order_id)[0],$key->qty,round($key->weight,2),round($key->cweight,2),$panel,date('d-m-Y h:i A',strtotime($key->date)),$date,$edate,explode(',',$key->inv)[0],round($invoice_value,2),
        //  str_replace(',','',$key->ewaybill),$key->insurance,str_replace(',','',$pick->nickname),str_replace(',','',$pick->address),str_replace(',','',$pick->city),str_replace(',','',$pick->state),str_replace(',','',$pick->pincode),str_replace(',','',$pick->phone),str_replace(',','',$customer->name),str_replace(',','',$customer->phone),str_replace('"','',str_replace(',','',$customer->address)),
        //  str_replace(',','',$customer->city),str_replace(',','',$customer->state),$customer->pincode,str_replace(',','',$key->statusLocation),$key->statusDate,$key->awb_status,str_replace(',','',$key->remark),$ddate,$mode,round($cod,2),round($profit,2),$key->rate,$key->cweight,round($key->freight,2),round($key->fsc,2),round($fwrd,2),round($rto,2),round($tfr,2),round($rov,2),round($insurance,2),
        //  round($key->cod,2),round($key->docket,2),round($key->oda,2),round($key->handling,2),round($key->fm,2),round($key->abc,2),round($key->green,2),round($gst,2),  round($sum,2) );
        }
      $this->csv_new($csvData,'b2b_mis');       
   } 
     
    public function report_pickup(){
       if(!empty($this->input->post('condition'))){ $condition= $this->input->post('condition');}
       else {$condition='1=1';}   
       echo '<table class="table table-bordered" id="report"> <tr>
                  <th>User Name</th>
                  <th>User Id</th>
                  <th>Request Date</th> 
                  <th>Request ID</th> 
                  <th>Pickup Point </th>
                  <th>Pickup Address </th>
                  <th>Contact No </th>
                  <th>Pickup Date</th> 
                  <th>Pickup Time</th> 
                  <th>Package</th> 
                  <th>Center</th> 
                  <th>Panel</th> </tr>'; 
        $key  =   $this->supportmodel->show_condition('pickup_request','DESC',$condition); 
        $j=0; 
        foreach ($key as $key){ $j++;
          $p = $this->supportmodel->find_col('registration','first,last,username',$key->login_id);
          $pick = $this->supportmodel->find('pickup',$key->pickup_point);
         if(is_numeric($key->panel)){
              $partner = $this->supportmodel->find_col('partner','partner',$key->panel);
              $panel= $partner->partner;
         }
         else{$panel=$key->panel;}
          echo '<tr> 
                    <td>'.$p->first.' '.$p->last.'</b></td>
                    <td>'.$p->username.'</b></td>     
                    <td>'.date('d-m-Y', strtotime($key->date)).'</td>
                    <td>'.$key->pickup_id.'</td>
                    <td>'.str_replace(',', ' ',$key->pickup_location).'</td>
                    <td>'.str_replace(',',' ',$pick->address).' '.str_replace(',', ' ',$pick->city).'</td>
                    <td>'.str_replace(',', ' ',$pick->phone).'</td>
                    <td>'.date('d-m-Y', strtotime($key->pickup_date)).'</td>
                    <td>'.date('H:i A', strtotime($key->pickup_time)).'</td> 
                    <td>'.$key->package_count.'</td> 
                    <td>'.$key->incoming_center_name.'</td> 
                    <td>'.$panel.'</td> 
                 </tr>  ';
        }
         echo '</table>';
         $this->csv();       
   } 
   
   
   
   ////---------------------- challan------------------///
   
    public function challan() {       
        $this->load->view('admin/header',['page_title'=>'Add Challan']);
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->load->view('admin/bulk_challan', $data);
        $this->load->view('admin/footer');     
    }
    
    public function import_challan(){  
        $key['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
        $key['pickup'] = $this->supportmodel->find('pickup',$this->input->post('pickup_point'));
        $key['user'] = $this->supportmodel->find('registration',$this->input->post('login_id'));
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $key['order'] = [];
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                     $item =   array ('name' => $row[0],'address' => $row[1],'pincode' => $row[2],'city' => $row[3],'state' => $row[4],'phone' => $row[5],'weight' => $row[6],'qty' => $row[7],'product' => $row[8],'sgst' => $row[9],'cgst' => $row[10],'inv' => $row[11],'value' => $row[12],'hsn' => $row[13],'consignor' => $row[14]);
                    array_push($key['order'], $item);
                     
                    $notAddCount = ($rowCount - $insertCount - $updateCount);                       
                    $successMsg = 'File imported successfully. Total Rows ('.$rowCount.') | Non Listed ('.$insertCount.') | Listed ('.$updateCount.')';
                    $this->session->set_flashdata('error', $successMsg);
                    $this->session->set_flashdata('error_class','alert-success');
                  }
                  else{
                     $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                  }
		   $rowCount = $rowCount + 1;
		 } 
                 $this->load->view('admin/header',['page_title'=>'Delivery Challan']);
                 $this->load->view('admin/bulk_challan',$key);
                 $this->load->view('admin/footer');
           }
           else{
              $this->session->set_flashdata('error', 'Error on file upload, please try again.');
              $this->session->set_flashdata('error_class','alert-danger');
               return redirect('admin/order/challan');
           }
        }
        else{
           $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
           $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/order/challan');
        }  
                
     }
    public function import_weight() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $key['order'] = [];
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $lr = $row[0];
                       $cweight = str_replace(',','',$row[1]);
                       $num = $this->supportmodel->getRows('order_waybills',array('lrnum'=>$lr));
                        $order = $this->supportmodel->search_col('order_waybills','count,panel,login_id,width,height,length,weight,rate',array('lrnum'=>$lr));
                     if($num==1){
                           $info = $this->divisor($order->panel,$order->login_id);
                           if($info){$div = $info->divisor;} else {$div=4500;}

                           $count = explode(',',$order->count);
                           $width = explode(',',$order->width);
                           $height = explode(',',$order->height);
                           $length = explode(',',$order->length);
                           $weight2=0;
                           for($i=0;$i<sizeof($width);$i++){
                              $w = (float)$width[$i]*(float)$length[$i] * (float)$height[$i]/$div;
                              $weight2 = (float)$count[$i]*$w + $weight2;      
                           }
                           if($order->weight>$weight2){$weight3 = $order->weight;} else {$weight3 = $weight2;}
                            if($weight3>$info->weight){$weight = ceil($weight3);} else {$weight = $info->weight;}                           
                           $price= $order->rate;
                           if($price>0 && round($cweight,2)>round($weight,2)){
                               echo $lr.'<br>';
                           }                              
                        }
                    $notAddCount = ($rowCount - $insertCount - $updateCount);
                  }
                  else{  echo 'Error on file upload, please try again.';}
		          $rowCount = $rowCount + 1;
		        }
		        echo   $successMsg = 'File imported successfully. Total Rows ('.$rowCount.') | Inserted Listed ('.$insertCount.') | Listed ('.$updateCount.')';
            }
           else{ echo 'Error on file upload';}
        }
        else{echo 'Invalid file, please select only CSV file.'; }         
     }
        ///------------------mark not picked---------------------//
    // public function not_picked() {
    //     $this->load->view('admin/header',['page_title'=>'Not Picked']);
    //     $condition ="awb_status IN ('Manifested')";
    //     $data['order'] = $this->supportmodel->select_rows('order_waybills','lrnum','DESC',$condition);
    //     $this->load->view('admin/not_picked',$data);
    //     $this->load->view('admin/footer');
    // }
    // public function update_notpicked() {
    //     $lrnum = $this->input->post('lrnum');              
    //     $data = $this->supportmodel->search_col('order_waybills','id,ftopay,topay,login_id,lastpay',array('lrnum'=>$lrnum));
    //   // echo '<pre>'; print_r($data);die();
    //     if(!empty($data)){
    //         $user = $this->supportmodel->find_col('registration','wallet',$data->login_id);
    //         $order['awb_status'] = 'Not Picked';
    //         $order['remark'] =  'Package not picked'; 
    //         $order['statusDate']  = date('d-m-Y');
    //         $this->supportmodel->update('order_waybills',$order,$data->id);
    //       // if(!empty($data->lastpay) && $data->topay!='Yes' && $data->ftopay!='Yes' && $user->wallet=='Prepaid'){
    //         if(!empty($data->lastpay) && $data->topay!='Yes' && $data->ftopay!='Yes'){
    //             $wal['login_id']=$data->login_id;
    //             $wal['amount']= $data->lastpay;
    //             $wal['reason']=  'Refund For Order Cancellation LR No : '.$lrnum;
    //             $wal['date']= date('Y-m-d H:i:s');
    //             $wal['status']= 'Confirm';
    //             $wal['add_by']= $this->session->userdata('admin_user')->userName;
    //             $rnum = $this->supportmodel->getRows('wallet',array('reason'=>$wal['reason']));
    //             if($rnum==0){ $this->supportmodel->insert('wallet',$wal);}
    //         }
            
    //         $this->session->set_flashdata('error','Successfully Updated.');
    //         $this->session->set_flashdata('error_class','alert-success');           
    //     }       
    //     else{
    //         $this->session->set_flashdata('error','This Lr is not exist.');
    //         $this->session->set_flashdata('error_class','alert-danger');
    //     }     
    //      return redirect('admin/order/not_picked');
    // }
    
    public function not_picked() {
        $this->load->view('admin/header',['page_title'=>'Not Picked']);
        $this->load->view('admin/not_picked');
        $this->load->view('admin/footer');
    }
    public function not_picked_lr_search() {
        $term = trim((string) $this->input->get('q', true));
        $page = max(1, (int) $this->input->get('page'));
        $results = [];
         $this->db 
            ->select('lrnum, MAX(id) AS latest_id', false)
            ->from('order_waybills')
            ->where('awb_status', 'Manifested')
            ->group_start()
                ->like('panel', 'DTDC')
                ->or_like('panel', 'Bluedart')
                ->or_like('panel', 'Delhivery')
            ->group_end();
        if ($term !== '') {
            $this->db->like('lrnum', $term, 'after');
        }
        $rows = $this->db
            ->group_by('lrnum')
            ->order_by('latest_id', 'DESC')
            ->limit(31, ($page - 1) * 30)
            ->get()
            ->result();

        $hasMore = count($rows) > 30;
        foreach (array_slice($rows, 0, 30) as $row) {
            $results[] = ['id' => $row->lrnum, 'text' => $row->lrnum];
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['results' => $results, 'pagination' => ['more' => $hasMore]]));
    }
    public function update_notpicked() {
        $lrnums = $this->input->post('lrnum');
        $lrnums = array_values(array_unique(array_filter(array_map('trim', (array) $lrnums))));
        $updated = 0;
        $missing = 0;

        foreach ($lrnums as $lrnum) {
            $data = $this->supportmodel->search_col('order_waybills','id,order_id,login_id,lastpay',array('lrnum'=>$lrnum));
            if (empty($data)) {
                $missing++;
                continue;
            }

            $order['awb_status'] = 'Not Picked';
            $order['remark'] = 'Package not picked';
            $order['statusDate'] = date('d-m-Y');
            $this->supportmodel->update('order_waybills', $order, $data->id);

            if (!empty($data->lastpay)) {
                $wal['login_id'] = $data->login_id;
                $wal['order_id'] = $data->order_id;
                $wal['amount'] = $data->lastpay;
                $wal['reason'] = 'Refund For Order Cancellation LR No : ' . $lrnum;
                $wal['date'] = date('Y-m-d H:i:s');
                $wal['status'] = 'Confirm';
                $wal['add_by'] = $this->session->userdata('admin_user')->userName;
                $rnum = $this->supportmodel->getRows('wallet', array('reason' => $wal['reason']));
                if ($rnum == 0) {
                    $this->supportmodel->insert('wallet', $wal);
                }
            }
            $updated++;
        }

        if ($updated > 0) {
            $message = $updated . ' LR(s) updated successfully.';
            if ($missing > 0) $message .= ' ' . $missing . ' LR(s) were not found.';
            $this->session->set_flashdata('error', $message);
            $this->session->set_flashdata('error_class', 'alert-success');
        } else {
            $this->session->set_flashdata('error', empty($lrnums) ? 'Select at least one LR number.' : 'Selected LR number(s) were not found.');
            $this->session->set_flashdata('error_class', 'alert-danger');
        }
        return redirect('admin/order/not_picked');
    }
    
    public function waybill(){
        $this->load->view('admin/header',['page_title'=>'Find LR against Waybill']);
       $this->load->view('admin/lr_waybill');
       $this->load->view('admin/footer');
    } 
    public function import_waybill() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $key['order'] = [];
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $waybill = $row[0];
                    $data = $this->supportmodel->search_col('order_waybills','topay,ftopay,d_mode,lrnum',"waybills like '%".$waybill."%'");
                     if($data){
                         if($data->topay=='Yes'){$dmode='To-Pay';} 
                         else if($data->ftopay=='Yes'){$dmode='Franchise To-Pay';}
                         else {$dmode=$data->d_mode;}
                         
                      array_push($key['order'], array("lr" => $data->lrnum,"waybill" => $waybill,"mode" => $dmode,));   
                      $insertCount++;
                     }
                     else{$updateCount++;}
                     
                    $notAddCount = ($rowCount - $insertCount - $updateCount);                       
                    $successMsg = 'File imported successfully. Total Rows ('.$rowCount.') | Non Listed ('.$insertCount.') | Listed ('.$updateCount.')';
                    $this->session->set_flashdata('error', $successMsg);
                    $this->session->set_flashdata('error_class','alert-success');
                  }
                  else{
                     $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                  }
		          $rowCount = $rowCount + 1;
		 } 
                 $this->load->view('admin/header',['page_title'=>'Find LR against Waybill']);
                     $this->load->view('admin/lr_waybill',$key);
                     $this->load->view('admin/footer');
           }
           else{
              $this->session->set_flashdata('error', 'Error on file upload, please try again.');
              $this->session->set_flashdata('error_class','alert-danger');
               return redirect('master/order/waybill');
           }
        }
        else{
           $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
           $this->session->set_flashdata('error_class','alert-danger');
            return redirect('master/order/waybill');
        }         
     }  
     
    public function import_awb() {        
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $key['order'] = [];
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $waybill = $row[0];
                    $data = $this->supportmodel->search_col('b2c_waybills','topay,ftopay,payment_mode,waybill',"tracking_id like '%".$waybill."%'");
                     if($data){
                        if(empty($row[1])){
                         if($data->topay=='Yes'){$dmode='To-Pay';} 
                         else if($data->ftopay=='Yes'){$dmode='Franchise To-Pay';}
                         else {$dmode=$data->payment_mode;}
                        }
                        else {$dmode= $row[1];}
                      array_push($key['order'], array("lr" => $data->waybill,"waybill" => $waybill,"mode" => $dmode));   
                      $insertCount++;
                     }
                     else{$updateCount++;}
                     
                    $notAddCount = ($rowCount - $insertCount - $updateCount);                       
                    $successMsg = 'File imported successfully. Total Rows ('.$rowCount.') | Non Listed ('.$insertCount.') | Listed ('.$updateCount.')';
                    $this->session->set_flashdata('error', $successMsg);
                    $this->session->set_flashdata('error_class','alert-success');
                  }
                  else{
                     $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                     $this->session->set_flashdata('error_class','alert-danger');
                  }
		          $rowCount = $rowCount + 1;
		 } 
                 $this->load->view('admin/header',['page_title'=>'Find LR against Waybill']);
                     $this->load->view('admin/lr_waybill',$key);
                     $this->load->view('admin/footer');
           }
           else{
              $this->session->set_flashdata('error', 'Error on file upload, please try again.');
              $this->session->set_flashdata('error_class','alert-danger');
               return redirect('master/order/waybill');
           }
        }
        else{
           $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
           $this->session->set_flashdata('error_class','alert-danger');
            return redirect('master/order/waybill');
        }         
     }
     public function add_order_client(){
        if(!in_array("Add Order", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        
        $this->load->view('admin/header',['page_title'=>'Add Order']);
        $key['state']= $this->supportmodel->show('state','ASC');
        $key['customer_list']=  $this->supportmodel->show_condition('registration','ASC',['status'=>1]);
        $key['service']=  $this->supportmodel->show_condition('service','ASC',['status'=>1]);
       
        $this->load->view('admin/add_order_client', $key);
        $this->load->view('admin/footer');   

    }
    public function serach_pickup(){

        $login_id = $this->input->post('cus_id');

        $pickup = $this->supportmodel->select_rows('pickup','id,nickname,address','ASC',array('login_id'=> $login_id));

        echo '<option value="" label="Pickup Point"></option>';
        foreach($pickup as $pick){
            echo '<option value="'.$pick->id.'">'.$pick->nickname. ''.$pick->address. '</option>';
        }
        
    }

      public function client_search_address(){
        $search = $this->input->post('search');
        $login_id = $this->input->post('login_id');
        $condition ="pincode like '%".$search."%' and login_id='".$login_id."'";
        $data = $this->supportmodel->show_condition('address','Desc',$condition);
        $u=0;
        foreach ($data as $detail){
               $u++;
           echo '<div class="courier">
                <div class="row">
                    <div style=" padding: 15px; width: 5%;">
                        <input type="radio" name="customer_id" value="'.$detail->id.'" class="pull-left">                       
                    </div>				
                    <div class="col-lg-11">
                         <p> <b>Contact Person :</b> '.$detail->name.'</p>
                         <p> <b>Company :</b> '.$detail->company.'</p>
                         <p> <b>Address :</b> '.$detail->address.' '.$detail->city.', '.$detail->state.'- '.$detail->pincode.'</p>    
                    </div>                                         
                </div>  
            </div>';
        }  if($u==0) { echo '<span class="red">Not Found!</span>';}
    }

    public function client_add_address(){
        $post = $this->input->post();  
        unset($post['submit']);  
        $post['login_id'] = $this->input->post('login_id');
        $num = $this->supportmodel->getRows('address',$post); 
       
        if($num==0){$id= $this->supportmodel->insert('address',$post);  $detail = $this->supportmodel->find('address',$id);}
        else { $detail = $this->supportmodel->search('address',$post);}
       
       echo '<div class="courier">
                <div class="row">
                    <div style=" padding: 15px; width: 5%;">
                        <input type="radio" name="customer_id" value="'.$detail->id.'" checked="checked" class="pull-left">                       
                    </div>				
                    <div class="col-lg-11">
                          <p> <b>Contact Person :</b> '.$detail->name.'</p>
                         <p> <b>Company :</b> '.$detail->company.'</p>
                         <p> <b>Address :</b> '.$detail->address.' '.$detail->city.', '.$detail->state.'- '.$detail->pincode.'</p>    
                    </div>                                         
                </div>  
            </div>';
    }

     public function client_save_order(){
         
        $post['login_id'] = $this->input->post('client_id');
        $post['lrnum'] = $this->input->post('lrnum');
        $post['waybills'] = $this->input->post('waybills');
        $user = $this->supportmodel->find_col('registration','panel,matrix,gstpre,gstpercentage,wallet',$this->input->post('client_id'));

        if(!empty($this->input->post('service_id')) && !empty($this->input->post('vendor_id'))){

            $post['pickup'] = $this->input->post('pickup');
            $post['description'] = $this->input->post('description');
            $actual_weight_arr[] = $this->input->post('weight');
            $count  = $this->input->post('count');
            $appointment_base_delhivery  = $this->input->post('abd');
            $insurance     = strtoupper(trim($this->input->post('insurance')));
            $mode = $this->input->post('d_mode');
            $shipment_mode = strtoupper(trim($mode));   
            $width  = $this->input->post('width');
            $length = $this->input->post('length');
            $height = $this->input->post('height');

            $invoice_value = array_sum($this->input->post('n_value'));
            $cod_amount = (float)$this->input->post('amount');

            $post['weight'] = array_sum($this->input->post('weight'));
            $post['order_id'] = implode(',',$this->input->post('order_id'));
            $post['qty'] = implode(',',$this->input->post('qty'));
            $post['count'] = implode(',',$this->input->post('count'));
            $post['length'] = implode(',',$this->input->post('length'));
            $post['height'] = implode(',',$this->input->post('height')); 
            $post['width'] = implode(',',$this->input->post('width'));
            $post['ewaybill'] = implode(',',$this->input->post('ewaybill'));
            $post['n_value'] = implode(',',$this->input->post('n_value'));
            $post['inv'] = implode(',',$this->input->post('inv'));
            $post['profit'] = $this->input->post('profit');
            $post['seller_gst_tin'] = $this->input->post('seller_gst_tin');
            $post['consignee_gst_tin'] = $this->input->post('consignee_gst_tin');
            $post['customer_id'] = $this->input->post('customer_id');
            $post['insurance'] = $this->input->post('insurance');
            $post['job_id']=    $this->rand_string(18); 
            $post['date'] = date('Y-m-d H:i:s');
            $post['awb_status'] = 'Manifested';
            $customer =  $this->supportmodel->find('address',$post['customer_id']); 
            $pickway =$this->supportmodel->find('pickup',$post['pickup']);  
            $state1 =  $pickway->state;
            $city1 =  $pickway->city;
            $state2 =  $customer->state;
            $city2 =  $customer->city;
            $pincode1 =  $pickway->pincode;
            $pincode2 =  $customer->pincode;

            $cs =  $this->customerServiceGet($this->input->post('service_id'),$this->input->post('client_id'));
                
            $divisor    = $cs->divisor ?: 5000;
            $min_weight = (float)$cs->min_weight;
            
            $min_charge = (float)$cs->min_charge;
            $fuel_percent = (float) $cs->fuel_percent;

            $min_charge =  ($cs->min_charge > 0) ? $cs->min_charge  : 300;

            $dim_wt = 0;
            $max_dimension = 0;

            $volumetric_dim = [];

            for ($i = 0; $i < count($count); $i++) {

                $l = $length[$i];
                $w = $width[$i];
                $h = $height[$i];
                $c = $count[$i];

                $volumetric = ($l * $w * $h * $c) / $divisor;

                $volumetric_dim[] = $volumetric;
            }

            $total_actual_weight   = 0;
            $total_charged_weight = 0;

            for ($i = 0; $i < count($count); $i++) {
                $aw = isset($actual_weight_arr[$i]) ? (float)$actual_weight_arr[$i] : 0;
                $cw = isset($volumetric_dim[$i]) ? (float)$volumetric_dim[$i] : 0;
                if ($aw <= 0 && $cw <= 0) continue;

                $total_actual_weight  += $aw;
                $total_charged_weight += $cw;
            }
        
            $charged_weight = max($total_actual_weight, $total_charged_weight); 

            $zones = $this->supportmodel->getSaleZonesByPincode($pincode1,$pincode2,$this->input->post('service_id'));
            if (!$zones) {
                $msg = '<h6 class="text-center mb-3" style="color:red">Pincode not serviceable</h6>';
                $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
            }

            $found_pincodes = array_column($zones, 'pincode');
        
            if (!in_array($pincode1, $found_pincodes)) {
                $msg = '<h6 class="text-center mb-3" style="color:red">Origin pincode not serviceable. </h6>';
                $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
            
            }

            if (!in_array($pincode2, $found_pincodes)) {
                $msg = '<h6 class="text-center mb-3" style="color:red">Destination pincode not serviceable.</h6>';
                $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
            }

            $service_name = $this->supportmodel->find('service',$this->input->post('service_id'));
        
            $vendor_name = $this->supportmodel->find('vendor',$this->input->post('vendor_id'));
            $origin_state = strtoupper(trim($zones[0]->state)); 
            $destination_state = strtoupper(trim($zones[1]->state));
            $origin_edl = 'N';
            $destination_edl = 'N';  
            if ($zones[0]->oda == 1) {
                $origin_edl = 'Y';
            }
            if ($zones[1]->oda == 1) {
                $destination_edl = 'Y';
            }
            

            $rate = $this->price($zones[0]->sale_zone, $zones[0]->sale_zone, $service_name->name, 'matrix', $this->input->post('client_id'));
            $freight = round($charged_weight * $rate, 2); 

            $addon_total    = 0;
            $gst_base       = $freight;
            $fsc_base       = $freight;
            $charges_list = [];

            $green_charge = 0;
            $oda = 0;
            $risk_charge = 0;
            $docket = 0;
            $handling_charge = 0;
            $charge = 0;
            $charge_amount = 0;
            $handling_applied = false;
            $cod_charge = 0;
            $ras_states = array_map('strtoupper', ['Bihar','Jharkhand','Orissa','Odisha', 'Kerala', 'J&K', 'Jammu & Kashmir', 'Leh', 'Ladakh' ]);
            $modifiers = $this->getRateModifierByServiceCustomer($this->input->post('service_id'), $this->input->post('client_id'));

            foreach ($modifiers as $m) {
                $charge_name = $m->charge_name;
                $oda_applied = false;                    
                if ($m->status != 1) continue;
                if ($m->apply_on_order_creation != 1) continue;
            
                $allowed_pincodes = ['110020'];
                if (strtoupper(trim($m->charge_name)) == 'REVERSE PICKUP CHARGES' && !in_array(trim($pincode1), $allowed_pincodes)) {
                    continue;
                }

                if($charge_name == 'APPOINTMENT DELIVERY'){
                    if($appointment_base_delhivery != 'Yes'){
                        continue; // skip if not Yes
                    }
                }

                if ($m->charge_name === 'ODA') {
                    
                    if ($origin_edl !== 'Y' && $destination_edl !== 'Y') {
                        continue;
                    }
                }
                
                $mode_based = ['DIA','TDD','CRITICAL ( PASSPORT)','NFO','TBB(TOPAY)','COD','DOD'];

                if (in_array($charge_name, $mode_based)) {

                    if ($charge_name != $shipment_mode) {
                        continue;
                    }
                }
                
                if ($m->charge_name === 'FOV - OWNERS RISK' && $insurance === 'YES') {
                    continue;
                }
                if ($m->charge_name === 'FOV - CARRIERS RISK' && $insurance === 'NO') {
                    continue;
                }

                
                if ($charge_name === 'REMOTE AREA SURCHARGE (RAS)') {
                        if (!in_array(strtoupper($destination_state), $ras_states)) {
                            continue;
                        }
                    }
                if ($charge_name === 'GREEN TAX' && strtoupper($destination_state) !== 'DELHI') {
                    continue; 
                }

                if ($charge_name === "FOV - CARRIERS RISK" || $charge_name === "FOV - OWNERS RISK") {
                    
                    if ($charge_name === "FOV - CARRIERS RISK" && $insurance === 'NO') {
                        continue;
                    }
                
                    // Owner Risk  only when insurance = NO
                    if ($charge_name === "FOV - OWNERS RISK" && $insurance === 'YES') {
                        continue;
                    }
                
                    /* ---------- CALCULATION ---------- */
                
                    if ($m->percentage_on_freight > 0) {
                
                        // ALWAYS invoice pe %
                        $percent_charge = ($invoice_value * $m->percentage_on_freight) / 100;
                
                        if ($percent_charge > $m->min_amount) {
                            $charge = $percent_charge;
                        } else {
                            $charge = $m->min_amount;
                        }
                
                    } else {
                
                        // FIXED / MIN CASE
                        $charge = $m->min_amount;
                    }
                
                    $charge = round($charge, 2);
                
                    if ($charge <= 0) continue;
                
                    /* ---------- ADD ---------- */
                
                    $addon_total += $charge;
                    
                    $risk_charge += $charge; 
                
                    if ($m->is_fsc_applicable_sales == 1) {
                        $fsc_base += $charge;
                    }
                
                    if ($m->is_gst_applicable == 1) {
                        $gst_base += $charge;
                    }
                
                    continue;
                }

            
                    if (strpos($m->charge_name, 'HANDLING') !== false) {
                    if ($handling_applied) continue;
                    
                    $charge = 0;
                    $apply_handling = false;

                    foreach ($count as $i => $qty) {

                        // echo $m->charge_name;
                        // echo '<b>';

                        if ($qty <= 0) continue;

                        $aw = isset($actual_weight_arr[$i]) ? (float)$actual_weight_arr[$i] : 0;
                        $vw = isset($volumetric_dim[$i]) ? (float)$volumetric_dim[$i] : 0;  

                        if ($aw <= 0 && $vw <= 0) continue;

                        /* ================= PER BOX ================= */
                            $per_box_actual = $aw / $qty;
                    
                            $per_box_vol    = $vw / $qty;
                        
                            $per_box_weight = max($per_box_actual, $per_box_vol);

                            /* ================= DIMENSION CHECK ================= */
                            $min_dim = (float)$m->min_dimension;
                            $max_dim = (float)$m->max_dimension;
                            $min_vol = (float)$m->min_volume_weight;
                            $max_vol = (float)$m->max_volume_weight;

                            $min_per = (float)$m->min_per_box_actual_weight;
                            $max_per = (float)$m->max_per_box_actual_weight;

                            $w = isset($width[$i]) ? (float)$width[$i] : 0;
                        
                            $l = isset($length[$i]) ? (float)$length[$i] : 0;
                        
                            $h = isset($height[$i]) ? (float)$height[$i] : 0;
                        

                            $dimension_match = true;

                            if (!($min_dim == 0 && $max_dim == 0)) {

                            $max_dimension_value = max($w, $l, $h);

                            $dimension_match = ($max_dimension_value >= $min_dim && $max_dimension_value <= $max_dim);
                        
                            }

                        $matched = false;

                            $use_weight = 0;
                        
                            $matched = false;

                            /* ===== PRIORITY 1: PER BOX ACTUAL ===== */
                            if (!($min_per == 0 && $max_per == 0)) {

                                if ($per_box_weight >= $min_per && $per_box_weight <= $max_per) {
                                    $matched = true;
                                }
                            }

                            /* ===== PRIORITY 2: VOLUME ===== */
                            if (!$matched && !($min_vol == 0 && $max_vol == 0)) {

                                if ($per_box_weight >= $min_vol && $per_box_weight <= $max_vol) {
                                    $matched = true;
                                }
                            }

                            /* ===== PRIORITY 3: DIMENSION ONLY (NEW) ===== */
                            if (!$matched && !($min_dim == 0 && $max_dim == 0)) {

                                if ($dimension_match) {
                                    $matched = true;
                                }
                            }
                    
                            if (!$matched) continue;

                            /* ================= MATCH ================= */
                            $apply_handling = true;

                                switch ((int)$m->rate_mod) {

                                    case 1:
                                        $charge = $m->fixed_amount * $qty;
                                        break;

                                    case 2:
                                        $charge = $use_weight * $m->fixed_amount;
                                        break;

                                    case 3:
                                        $charge = ceil($use_weight * 2) * $m->fixed_amount;
                                        break;

                                    case 6:
                                        $charge = $m->fixed_amount;
                                        break;

                                    default:
                                        $charge = $m->fixed_amount * $qty;
                                }

                        }

                        if (!$apply_handling) continue;

                        $charge = round($charge, 2);
                        if ($charge <= 0) continue;

                        $handling_applied = true;
                        $handling_charge += $charge;
                    }


                    /* ---------- NORMAL CHARGES ---------- */
                    else {
                    
                        switch ((int)$m->rate_mod) {

                            case 1: // PER PCS
                                $charge = $m->fixed_amount * array_sum($count);
                                break;

                            case 2: // PER KG
                                $charge = $charged_weight * $m->fixed_amount;
                                break;

                            case 3: // PER HALF KG
                                $charge = ceil($charged_weight * 2) * $m->fixed_amount;
                                break;

                            case 6: // PER AWB
                                $charge = $m->fixed_amount;
                                break;

                            default:
                                $charge = $m->fixed_amount;
                        }
                    }

                    if ($m->min_amount > 0 && $charge < $m->min_amount) {
                        $charge = $m->min_amount;
                    }

                    $charge = round($charge, 2);
                    if ($charge <= 0) continue;
            
                    if ($charge_name === 'ODA') {
                        $oda_applied = true;
                    }
                    
                    if ($charge_name === "FOV - CARRIERS RISK" || $charge_name === "FOV - OWNERS RISK") {
                        $rov += $charge;
                    }else if ($m->charge_name === 'GREEN TAX') {
                        $green_charge += $charge;
                    
                    } elseif ($m->charge_name === 'AWB FEE (DOCKET CHARGE)') {
                        $docket += $charge;
                    }else if ($m->charge_name === 'ODA') {
                        $oda += $charge;
                    }

                    $addon_total += $charge;

                    if ($m->is_fsc_applicable_sales == 1){
                        $fsc_base += $charge;
                    }
                    if ($m->is_gst_applicable == 1){
                        $gst_base += $charge;
                    }
                
            }
            if($mode==='COD' && $cod_amount>0){
                $post['d_mode']='COD';
                $post['amount'] = $cod_amount;
                $addon_total+=$cod_amount;
                $gst_base+=$cod_amount;
            }else{
                 $post['d_mode'] = 'Prepaid';
                 $post['amount'] = '';
            }

            $fuel_charge = 0;
            if ($fuel_percent > 0) {
                $fuel_charge = round(($fsc_base * $fuel_percent) / 100, 2);
                $gst_base += $fuel_charge;
            }

            /* ============ GST ============ */
            $gst = round(($gst_base * 18) / 100, 2);

            /* ============ GRAND TOTAL ============ */
            $grand_total = round($freight + $addon_total + $fuel_charge + $gst,2); 

            $post['amount'] = $this->input->post('amount'); 
            $post['handling'] = round($handling_charge,2);
            $post['rate'] = $rate;
            $post['freight'] = round($freight,2);
            $post['cweight'] = $charged_weight;
            $post['fsc'] = $fuel_charge;
            $post['rov'] = round($risk_charge,2);
            $post['docket'] = $docket;
            $post['oda'] = $oda;
            $post['green'] = $green_charge;
            $post['gst'] = $gst;
            
            $post['total'] =  round($grand_total);
            $post['lastpay'] = round($grand_total);
            $post['status']='Complete';
            $post['panel']=$vendor_name->name;
            $post['add_by'] = $this->session->userdata('admin_user')->userName;
            $post['service_id'] = $this->input->post('service_id');
            $post['weight_slab'] = implode(',',$this->input->post('weight'));
             
            $check_duplicate = $this->supportmodel->search('order_waybills', ['lrnum'=>$post['lrnum']]);
            if(empty($check_duplicate)){
                $insert= $this->supportmodel->insert('order_waybills',$post);            
                if($insert){
                    if($user->wallet=='Prepaid'){
                    $wdata['login_id'] =$post['login_id'];
                    $wdata['amount'] = '-'.round($grand_total); 
                    $wdata['reason'] = "Debit For Order Creation LR No : ".$post['lrnum'];
                    $wdata['status'] = 'Confirm';
                    $wdata['order_id'] = $post['job_id'];
                    $wdata['add_by'] = $this->session->userdata('admin_user')->userName;
                    $wdata['date'] = date('Y-m-d H:i:s');
                    $this->supportmodel->insert('wallet',$wdata); 
                    }
                    $msg = '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>';
                    if($post['d_mode']=='Prepaid'){
                        $msg = $msg."<p><b>".$post['d_mode']." Amount : ".$post['total']."</b></p>";}
                        $button = '<a href="'.base_url("admin/order/index").'" class="btn btn-primary">OK</a>';
                    }
                    else {
                        $msg = '<h6 class="text-center mb-3" style="color:red">Failed To Add Order</h6>';
                        $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
                    }
                                
            }else{
                $msg = '<h6 class="text-center mb-3" style="color:red">Duplicate lrnum found. Please check </h6>';
                $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
            }
        }
    
        else {
           
        $msg = '<h6 class="text-center mb-3" style="color:red">Please Check Waybill No.</h6>';
                 $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';}
      
           echo '<div class="modal-content">
                   <div class="modal-header">
                     <h4 class="modal-title"><strong> Order Info</strong></h4>
                   </div>             
                   <div class="modal-body">
                      <div class="row">
                        <div class="col-lg-12"><div class="form-group">'.$msg.'</div></div>                       
                      </div>    
                   </div>
                   <div class="modal-footer">'.$button;
                   echo form_open('admin/order/add_order'),
                        form_hidden('id',$post['login_id']),
                        form_submit(['name'=>'submit','value'=>'+Add Order','class'=>'btn btn-warning pull-left ml-1','title'=>'Add Order']),
                        form_close();
                   echo '</div> </div>';
    }
    
    public function save_upload_order()
      {
        set_time_limit(0);
        ini_set('max_execution_time', 0);
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
    
        $errorMessages = [];
        $rowNumber = 0;
        $exportRows = [];
    
        if($this->form_validation->run() == true){
    
            $insertCount = $rowCount = 0;
            $msg = '';
    
            if(is_uploaded_file($_FILES['file']['tmp_name'])){
    
                $handle = fopen($_FILES['file']['tmp_name'], "r");
    
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                    $cleanRow = array_map('trim', $row);
    
                    if(count(array_filter($cleanRow)) == 0){
                        continue;
                    }
    
                    $rowNumber++;
    
                    if ($rowNumber == 1) {

                        $header = $row;

                        $header[] = 'Import Status';
                        $header[] = 'Error Message';

                        $exportRows[] = $header;

                        continue;
                    }
                    if(empty(array_filter($row))) continue;
                    
                    /* ================= LOGIN ID ================= */

                    $login_id = $this->input->post('login_id');
                    
                    if(empty($login_id)){
                    
                        $customer_code = isset($row[30]) ? trim($row[30]) : '';
                    
                       if(empty($customer_code)){

                            $row[] = 'Failed';
                            $row[] = 'Customer Code missing';

                            $exportRows[] = $row;

                            $errorMessages[] = "Row $rowNumber: Customer Code missing";

                            continue;
                        }
                    
                        $customer = $this->supportmodel->search( 'registration', ['code' => $customer_code] );
                    
                        if(!$customer){

                            $row[] = 'Failed';
                            $row[] = "Invalid Customer Code ($customer_code)";

                            $exportRows[] = $row;

                            $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Invalid Customer Code ($customer_code)";

                            continue;
                        }
                    
                        $login_id = $customer->id;
                    }
                    
                    /* assign row wise */
                    $post['login_id'] = $login_id;
                    
                    /* user data */
                    $user = $this->supportmodel->search_col( 'registration', 'gstpre,gstpercentage,wallet', ['id'=>$login_id] );
    
                    $rowCount++;
    
                    /* ================= BASIC ================= */
                    $post['lrnum'] = trim($row[0]);

                    if(empty(trim($row[4]))){

                        $row[] = 'Failed';
                        $row[] = 'Order ID can not be blank';

                        $exportRows[] = $row;

                        $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Order ID can not be blank";

                        continue;
                    }

                    $lr_nm = $post['lrnum'];
                    $pickup_name   = trim($row[2]);
                    $service_code  = strtoupper(trim($row[5]));
                    $vendor_code   = strtoupper(trim($row[6]));
    
                    /* ================= SERVICE ================= */
                    $service = $this->supportmodel->search('service',['code'=>$service_code]);
                    if(!($service)){

                        $row[] = 'Failed';
                        $row[] = 'Service not found';

                        $exportRows[] = $row;

                        $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Service not found";

                        continue;
                    }
    
                    /* ================= VENDOR ================= */
                    $vendor = $this->supportmodel->search('vendor',['code'=>$vendor_code]);
                    
                    if(!$vendor){

                        $row[] = 'Failed';
                        $row[] = 'Vendor not found';

                        $exportRows[] = $row;

                        $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Vendor not found";

                        continue;

                    }
    
                    /* ================= VENDOR MAPPING ================= */
                     $vendorIds = array_map('intval', array_map('trim', explode(',', $service->vendor)));
    
                    if(!in_array((int)$vendor->id, $vendorIds)){
                        
                        $row[] = 'Failed';
                        $row[] = 'Vendor not mapped with Service';

                        $exportRows[] = $row;

                        $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Vendor not mapped with Service";

                        continue;

                    }
    
                    /* ================= PICKUP ================= */
                    $pickway = $this->supportmodel->search('pickup',"nickname like '%".$pickup_name."%' and login_id='".$post['login_id']."'");

                    if(!$pickway){

                        $row[] = 'Failed';
                        $row[] = 'Wrong Warehouse';

                        $exportRows[] = $row;

                        $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Wrong Warehouse";

                        continue;
                    }
                    
                    $origin_pincode = trim($row[28]);

                    if(preg_match('/^[0-9]{6}$/', $origin_pincode)){
                        $pincode1 = $origin_pincode;
                    }else{
                        $pincode1 = $pickway->pincode;
                    }
                    
                    /* ================= DUPLICATE ================= */

                    if($this->supportmodel->search('order_waybills',['lrnum'=>$post['lrnum']])){

                        $row[] = 'Failed';
                        $row[] = 'Duplicate LR';

                        $exportRows[] = $row;

                        $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Duplicate LR";

                        continue;
                    }
    
                    /* ================= MULTI PIECE ================= */
                    $weight_arr = explode(',', $row[8]);
                    $count_arr  = explode(',', $row[9]);
                    $length_arr = explode(',', $row[10]);
                    $width_arr  = explode(',', $row[11]);
                    $height_arr = explode(',', $row[12]);
                    $appointment_base_delhivery = 'No';
                    $shipment_mode = strtoupper(trim($row[13]));
                    $insurance = strtoupper(trim($row[15] ?? 'NO'));
    
                    //echo '<pre>'; print_r($length_arr);print_r($width_arr);print_r($height_arr);
    
                    $n_value_arr = explode(',', $row[17]);
                    $cod_amount = (float)$row[14]; 
                    $invoice_value = array_sum($n_value_arr);
    
                    $length =  $row[10];
                    $width = $row[11];
                    $height = $row[12];
             
    
                    /* ================= SERVICE CONFIG ================= */
                    $cs = $this->customerServiceGet($service->id, $post['login_id']);
              
                    $divisor = $cs->divisor ?: 5000;
                    $fuel_percent = (float)$cs->fuel_percent;
    
                    /* ================= VOLUMETRIC ================= */
                    $volumetric_dim = [];
    
                    for ($i = 0; $i < count($count_arr); $i++) {
    
                        $l = isset($length_arr[$i]) ? (float)$length_arr[$i] : 0;
                        $w = isset($width_arr[$i])  ? (float)$width_arr[$i]  : 0;
                        $h = isset($height_arr[$i]) ? (float)$height_arr[$i] : 0;
                        $c = isset($count_arr[$i])  ? (float)$count_arr[$i]  : 0;
    
                        $volumetric = ($l * $w * $h * $c) / $divisor;
    
                        $volumetric_dim[] = $volumetric;
                    }
    
    
                    $total_actual_weight   = 0;
                    $total_charged_weight = 0;
    
                    for ($i = 0; $i < count($count_arr); $i++) {
                         $aw = isset($weight_arr[$i]) ? (float)$weight_arr[$i] : 0;
                        $cw = isset($volumetric_dim[$i]) ? (float)$volumetric_dim[$i] : 0;
                        if ($aw <= 0 && $cw <= 0) continue;
    
                        $total_actual_weight  += $aw;
                        $total_charged_weight += $cw;
                    }
                               
                    $charged_weight = max($total_actual_weight, $total_charged_weight);
    
                    /* ================= PINCODE ================= */
    
                    $pincode2 = $row[25];
    
                    $zones = $this->supportmodel->getSaleZonesByPincode($pincode1,$pincode2,$service->id);
    
                    if(!$zones){
                        $row[] = 'Failed';
                        $row[] = 'Pincode not serviceable';

                        $exportRows[] = $row;
                        $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Pincode not serviceable";
                        continue;
                    }
    
                    $found = array_column($zones,'pincode');
    
                    if(!in_array($pincode1,$found)){
                       
                        $row[] = 'Failed';
                        $row[] = 'Origin not serviceable';

                        $exportRows[] = $row;
                        $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Origin not serviceable";
                        continue;
                    }
    
                    if(!in_array($pincode2,$found)){
                        $row[] = 'Failed';
                        $row[] = 'Destination not serviceable';

                        $exportRows[] = $row;
                        $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Destination not serviceable";
                        continue;
                    }
                    
                    $addressData = [
                    'login_id' => $post['login_id'],
                    'company'  => trim($row[21]),
                    'name'     => trim($row[22]),
                    'address'  => trim($row[24]),
                    'city'     => trim($row[26]),
                    'state'    => trim($row[27]),
                    'pincode'  => trim($row[25]),
                    'phone'    => trim($row[22])
                ];
    
                /* ================= DEBUG VALIDATION ================= */
    
                // optional check
                if(empty($addressData['name']) || empty($addressData['phone'])){
                    $row[] = 'Failed';
                    $row[] = 'Customer name or phone missing';

                    $exportRows[] = $row;
                    $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Customer name or phone missing";
                    continue;
                }
    
                /* ================= EXIST CHECK ================= */
    
                $data = $this->supportmodel->search('address', $addressData);
    
                if(empty($data)){
    
                    $insertId = $this->supportmodel->insert('address', $addressData);
    
                    if($insertId){
                        $post['customer_id'] = $insertId;
                    }else{
                          $row[] = 'Failed';
                        $row[] = 'Failed to insert customer';

                        $exportRows[] = $row;
                        $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Failed to insert customer";
                        continue;
                    }
    
                }else{
    
                    $post['customer_id'] = $data->id;
                }
                
    
                    $origin_state = strtoupper(trim($zones[0]->state)); 
                    $destination_state = strtoupper(trim($zones[1]->state));
    
                    $origin_edl = 'N';
                    $destination_edl = 'N';  
                    if ($zones[0]->oda == 1) {
                        $origin_edl = 'Y';
                    }
                    if ($zones[1]->oda == 1) {
                        $destination_edl = 'Y';
                    }
    
                    /* ================= RATE ================= */
                    $rate = $this->price($zones[0]->sale_zone,$zones[0]->sale_zone,$service->name,'matrix',$post['login_id']); 
                    $freight = round($charged_weight * $rate,2); 
    
                    /* ================= RATE MODIFIER ================= */
                    $addon_total = 0;
                    $gst_base = $freight;
                    $fsc_base = $freight;
    
                    $green_charge = 0;
                    $oda = 0;
                    $risk_charge = 0;
                    $docket = 0;
                    $handling_charge = 0;
                    $handling_applied = false;
    
                    $modifiers = $this->getRateModifierByServiceCustomer($service->id,$post['login_id']);
                    $ras_states = array_map('strtoupper', ['Bihar','Jharkhand','Orissa','Odisha', 'Kerala', 'J&K', 'Jammu & Kashmir', 'Leh', 'Ladakh' ]);
    
                    foreach ($modifiers as $m) 
                    {
                        $charge_name = $m->charge_name;
                        $oda_applied = false;                    
                        if ($m->status != 1) continue;
                        if ($m->apply_on_order_creation != 1) continue;
                    
                        $allowed_pincodes = ['110020'];
                        if (strtoupper(trim($m->charge_name)) == 'REVERSE PICKUP CHARGES' && !in_array(trim($pincode1), $allowed_pincodes)) {
                            continue;
                        }
    
                        if($charge_name == 'APPOINTMENT DELIVERY'){
                            if($appointment_base_delhivery != 'Yes'){
                                continue; // skip if not Yes
                            }
                        }
    
                        if ($m->charge_name === 'ODA') {
                            
                            if ($origin_edl !== 'Y' && $destination_edl !== 'Y') {
                                continue;
                            }
                        }
                        
                        $mode_based = ['DIA','TDD','CRITICAL ( PASSPORT)','NFO','TBB(TOPAY)','COD','DOD'];
    
                        if (in_array($charge_name, $mode_based)) {
    
                            if ($charge_name != $shipment_mode) {
                                continue;
                            }
                        }
                        
                        if ($m->charge_name === 'FOV - OWNERS RISK' && $insurance === 'YES') {
                            continue;
                        }
                        if ($m->charge_name === 'FOV - CARRIERS RISK' && $insurance === 'NO') {
                            continue;
                        }
    
                        
                        if ($charge_name === 'REMOTE AREA SURCHARGE (RAS)') {
                                if (!in_array(strtoupper($destination_state), $ras_states)) {
                                    continue;
                                }
                            }
                        if ($charge_name === 'GREEN TAX' && strtoupper($destination_state) !== 'DELHI') {
                            continue; 
                        }
    
                        if ($charge_name === "FOV - CARRIERS RISK" || $charge_name === "FOV - OWNERS RISK") {
                        
                            if ($charge_name === "FOV - CARRIERS RISK" && $insurance === 'NO') {
                                continue;
                            }
                        
                            // Owner Risk  only when insurance = NO
                            if ($charge_name === "FOV - OWNERS RISK" && $insurance === 'YES') {
                                continue;
                            }
                        
                            /* ---------- CALCULATION ---------- */
                        
                            if ($m->percentage_on_freight > 0) {
                        
                                // ALWAYS invoice pe %
                                $percent_charge = ($invoice_value * $m->percentage_on_freight) / 100;
                        
                                if ($percent_charge > $m->min_amount) {
                                    $charge = $percent_charge;
                                } else {
                                    $charge = $m->min_amount;
                                }
                        
                            } else {
                        
                                // FIXED / MIN CASE
                                $charge = $m->min_amount;
                            }
                        
                            $charge = round($charge, 2);
                        
                            if ($charge <= 0) continue;
                        
                            /* ---------- ADD ---------- */
                        
                            $addon_total += $charge;
                            
                            $risk_charge += $charge; 
                        
                            if ($m->is_fsc_applicable_sales == 1) {
                                $fsc_base += $charge;
                            }
                        
                            if ($m->is_gst_applicable == 1) {
                                $gst_base += $charge;
                            }
                        
                            continue;
                        }
    
                
                        if (strpos($m->charge_name, 'HANDLING') !== false) {
                        if ($handling_applied) continue;
                        
                        $charge = 0;
                        $apply_handling = false;
    
                        foreach ($count_arr as $i => $qty) {
    
                            if ($qty <= 0) continue;
    
                            $aw = isset($weight_arr[$i]) ? (float)$weight_arr[$i] : 0; 
                            $vw = isset($volumetric_dim[$i]) ? (float)$volumetric_dim[$i] : 0;
    
                            if ($aw <= 0 && $vw <= 0) continue;
    
                            /* ================= PER BOX ================= */
                                $per_box_actual = $aw / $qty;
                        
                                $per_box_vol    = $vw / $qty;
                            
                                $per_box_weight = max($per_box_actual, $per_box_vol);
    
                                /* ================= DIMENSION CHECK ================= */
                                $min_dim = (float)$m->min_dimension;
                                $max_dim = (float)$m->max_dimension;
                                $min_vol = (float)$m->min_volume_weight;
                                $max_vol = (float)$m->max_volume_weight;
    
                                $min_per = (float)$m->min_per_box_actual_weight;
                                $max_per = (float)$m->max_per_box_actual_weight;
    
                                $w = isset($width_arr[$i]) ? (float)$width_arr[$i] : 0;
                            
                                $l = isset($length_arr[$i]) ? (float)$length_arr[$i] : 0;
                            
                                $h = isset($height_arr[$i]) ? (float)$height_arr[$i] : 0;
                            
    
                                $dimension_match = true;
    
                                if (!($min_dim == 0 && $max_dim == 0)) {
    
                                $max_dimension_value = max($w, $l, $h);
    
                                $dimension_match = ($max_dimension_value >= $min_dim && $max_dimension_value <= $max_dim);
                            
                                }
    
                               $matched = false;
    
                                $use_weight = 0;
                            
                                $matched = false;
    
                                /* ===== PRIORITY 1: PER BOX ACTUAL ===== */
                                if (!($min_per == 0 && $max_per == 0)) {
    
                                    if ($per_box_weight >= $min_per && $per_box_weight <= $max_per) {
                                        $matched = true;
                                    }
                                }
    
                                /* ===== PRIORITY 2: VOLUME ===== */
                                if (!$matched && !($min_vol == 0 && $max_vol == 0)) {
    
                                    if ($per_box_weight >= $min_vol && $per_box_weight <= $max_vol) {
                                        $matched = true;
                                    }
                                }
    
                                /* ===== PRIORITY 3: DIMENSION ONLY (NEW) ===== */
                                if (!$matched && !($min_dim == 0 && $max_dim == 0)) {
    
                                    if ($dimension_match) {
                                        $matched = true;
                                    }
                                }
                        
                                if (!$matched) continue;
    
                                /* ================= MATCH ================= */
                                $apply_handling = true;
    
                                    switch ((int)$m->rate_mod) {
    
                                        case 1:
                                            $charge = $m->fixed_amount * $qty;
                                            break;
    
                                        case 2:
                                            $charge = $use_weight * $m->fixed_amount;
                                            break;
    
                                        case 3:
                                            $charge = ceil($use_weight * 2) * $m->fixed_amount;
                                            break;
    
                                        case 6:
                                            $charge = $m->fixed_amount;
                                            break;
    
                                        default:
                                            $charge = $m->fixed_amount * $qty;
                                    }
    
                            }
    
                            if (!$apply_handling) continue;
    
                            $charge = round($charge, 2);
                            if ($charge <= 0) continue;
    
                            $handling_applied = true;
                            $handling_charge += $charge;
                        }
    
    
                        /* ---------- NORMAL CHARGES ---------- */
                        else {
                        
                            switch ((int)$m->rate_mod) {
    
                                case 1: // PER PCS
                                    $charge = $m->fixed_amount * array_sum($count_arr);
                                    break;
    
                                case 2: // PER KG
                                    $charge = $charged_weight * $m->fixed_amount;
                                    break;
    
                                case 3: // PER HALF KG
                                    $charge = ceil($charged_weight * 2) * $m->fixed_amount;
                                    break;
    
                                case 6: // PER AWB
                                    $charge = $m->fixed_amount;
                                    break;
    
                                default:
                                    $charge = $m->fixed_amount;
                            }
                        }
    
                        if ($m->min_amount > 0 && $charge < $m->min_amount) {
                            $charge = $m->min_amount;
                        }
    
                        $charge = round($charge, 2);
                        if ($charge <= 0) continue;
                
                        if ($charge_name === 'ODA') {
                            $oda_applied = true;
                        }
                        
                        if ($charge_name === "FOV - CARRIERS RISK" || $charge_name === "FOV - OWNERS RISK") {
                            $rov += $charge;
                        }else if ($m->charge_name === 'GREEN TAX') {
                            $green_charge += $charge;
                        
                        } elseif ($m->charge_name === 'AWB FEE (DOCKET CHARGE)') {
                            $docket += $charge;
                        }else if ($m->charge_name === 'ODA') {
                            $oda += $charge;
                        }
    
                        $addon_total += $charge;
    
                        if ($m->is_fsc_applicable_sales == 1){
                            $fsc_base += $charge;
                        }
                        if ($m->is_gst_applicable == 1){
                            $gst_base += $charge;
                        }
                }
                if($shipment_mode==='COD' && $cod_amount>0){
                    $post['d_mode']='COD';
                    $post['amount'] = $cod_amount;
                    $addon_total+=$cod_amount;
                    $gst_base+=$cod_amount;
    
                }else{
                    $post['d_mode'] = 'Prepaid';
                    $post['amount'] = '';
                }
    
                $fuel_charge = 0;
                if ($fuel_percent > 0) {
                    $fuel_charge = round(($fsc_base * $fuel_percent) / 100, 2);
                    $gst_base += $fuel_charge;
                }
    
    
                $fuel_charge = 0;
                if ($fuel_percent > 0) {
                    $fuel_charge = round(($fsc_base * $fuel_percent) / 100, 2);
                    $gst_base += $fuel_charge;
                }
    
                /* ============ GST ============ */
                $gst = round(($gst_base * 18) / 100, 2);
    
                /* ============ GRAND TOTAL ============ */
                $grand_total = round($freight + $addon_total + $fuel_charge + $gst,2);  
    
                    /* ================= SAVE ================= */
                    $post['pickup'] = $pickway->id ?? '';
                    $post['service_id'] = $service->id;
                    $post['panel']      = $vendor->name;
                    $post['freight'] = $freight;
                    $post['handling'] = $handling_charge;
                    $post['fsc'] = $fuel_charge;
                    $post['rov'] = $risk_charge;
                    $post['docket'] = $docket;
                    $post['oda'] = $oda;
                    $post['green'] = $green_charge;
                    $post['gst'] = $gst;
                    $post['total'] = $grand_total;
                    $post['lastpay'] = $grand_total;
                    $post['cweight'] = $charged_weight;
                    $post['weight_slab'] = $row[8];
    
                    $post['status']='Complete';
                    $post['awb_status']='Manifested';
                    $post['job_id']=$this->rand_string(18);
                    
                //     $date = trim($row[29]);

                //     /* ================= DATE VALIDATION ================= */
                    
                //     if(empty($date)){
                    
                //         $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Date missing";
                //         continue;
                //     }
                    
                //    if(!preg_match("/^\d{1,2}\/\d{1,2}\/\d{4}$/", $date)){

                //         $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Invalid Date Format ($date)";
                //         continue;
                //     }
                    
                //     /* save with time */
                //     $post['date'] = date('Y-m-d 00:00:00', strtotime($date));

                $date = trim($row[29]);

                if(empty($date)){

                    $row[] = 'Failed';
                    $row[] = 'Date missing';

                    $exportRows[] = $row;

                    $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Date missing";

                    continue;
                }

                /* ONLY allow d/m/Y format like 2/5/2026 */

                if(!preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $date, $matches)){

                    $row[] = 'Failed';
                    $row[] = "Invalid Date Format ($date)";

                    $exportRows[] = $row;

                    $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Invalid Date Format ($date)";

                    continue;
                }

                /* extract values */
                $day   = (int)$matches[1];
                $month = (int)$matches[2];
                $year  = (int)$matches[3];

                /* validate real date */
                if(!checkdate($month, $day, $year)){

                    $row[] = 'Failed';
                    $row[] = "Invalid Date ($date)";

                    $exportRows[] = $row;

                    $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Invalid Date ($date)";

                    continue;
                }

                /* FINAL SAVE FORMAT */
                    $post['date'] = date('Y-m-d 00:00:00', strtotime("$year-$month-$day"));
                    
                    $post['add_by']=$this->session->userdata('admin_user')->userName;
                    $post['description'] = $row[3];
                    $post['weight'] = array_sum($weight_arr);
                    $post['order_id'] = $row[4];
                    $post['qty'] = $row[9];
    
                    $post['count'] = $row[9];
                    $post['length'] = $row[10];
                    $post['width'] = $row[11];
                    $post['height'] = $row[12];
                    $eway_arr = !empty($row[9]) ? array_map('trim', explode(',', $row[16])) : [];
                    $nval_arr = !empty($row[17]) ? array_map('trim', explode(',', $row[17])) : [];
                    $inv_arr  = !empty($row[18]) ? array_map('trim', explode(',', $row[18])) : [];
                    $wgt_arr  = !empty($row[8]) ? array_map('trim', explode(',', $row[8])) : [];
                    $post['ewaybill'] = implode(',', $eway_arr);
                    $post['n_value']  = implode(',', $nval_arr);
                    $post['inv']      = implode(',', $inv_arr);
                    $post['weight_slab'] = implode(',', $wgt_arr);
                    $post['rate'] = $rate;
    
                    if($this->supportmodel->insert('order_waybills',$post)){
                        $insertCount++;
                        
                        $row[] = 'Success';
                        $row[] = 'Inserted Successfully';

                        $exportRows[] = $row;
    
                        if($user->wallet=='Prepaid'){
                            $this->supportmodel->insert('wallet',[
                                'login_id'=>$post['login_id'],
                                'amount'=>'-'.$grand_total,
                                'reason'=>"Debit For Order Creation LR No : ".$post['lrnum'],
                                'status'=>'Confirm',
                                'order_id'=>$post['job_id'],
                                'add_by'=>$post['add_by'],
                                'date'=>date('Y-m-d H:i:s')
                            ]);
                        }
    
                    }else{
                        $row[] = 'Failed';
                        $row[] = 'Insert failed';
                        $exportRows[] = $row;
                        $errorMessages[] = "Row $rowNumber (LR: {$post['lrnum']}): Insert failed";
                    }
                }
    
                /* ================= SUMMARY ================= */
                $msg = "<b>Import Summary:</b><br>";
                $msg .= "Total ($rowCount) | Inserted ($insertCount) | Failed (".count($errorMessages).")";
    
                if(!empty($errorMessages)){
                    $msg .= "<br><br><b>Errors:</b><br>";
                    foreach($errorMessages as $e){
                        $msg .= "<span style='color:red;'>$e</span><br>";
                    }
                }
    
            }else{
                $msg = "File upload error";
            }
    
        }else{
            $msg = "Invalid CSV";
        }
    
        $this->session->set_flashdata('error',$msg);
        $this->session->set_flashdata('error_class','alert-success');


        $filename = 'Order_Import_Result_' . date('Ymd_His') . '.csv';

        $folder = FCPATH . 'uploads/bulk_lr_report/';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $filepath = $folder . $filename;

        $output = fopen($filepath, 'w');

        foreach ($exportRows as $exportRow) {

            fputcsv($output, $exportRow);
        }

        fclose($output);

        $fileurl = base_url('uploads/bulk_lr_report/' . $filename);

        /* ================= AUTO DOWNLOAD + REDIRECT ================= */

        echo "
        <script>

            // auto download
            window.location.href = '".$fileurl."';

            // redirect after 2 sec
            setTimeout(function(){

                window.location.href = '".base_url('admin/order/bulk_lr')."';

            }, 2000);

        </script>
        ";

        exit;
    }
    
    public function pod($count = 0)
    {
        if(!in_array("B2B MIS", $GLOBALS['permission'])){
            return redirect("admin/login/dashboard");
        }
        
        if ($count === 'all') {
            $count = 0;
            $this->session->unset_userdata([
                'pod_login_id', 'pod_awb', 'pod_service_id',
                'pod_date_type', 'pod_from_date', 'pod_to_date'
            ]);
        }

        $login_id   = $this->input->post('login_id');
        $awb        = $this->input->post('awb');
        $service_id = $this->input->post('service_id');
        $date_type  = $this->input->post('date_type');
        $from_date  = $this->input->post('from_date');
        $to_date    = $this->input->post('to_date');
 
        if (!empty($this->input->post('apply'))) {

            $this->session->set_userdata('pod_login_id', $login_id);
            $this->session->set_userdata('pod_awb', $awb);
            $this->session->set_userdata('pod_service_id', $service_id);
            $this->session->set_userdata('pod_date_type', $date_type);
            $this->session->set_userdata('pod_from_date', $from_date);
            $this->session->set_userdata('pod_to_date', $to_date);
        }

        $filter_login_id   = $this->session->userdata('pod_login_id');
        $filter_awb        = $this->session->userdata('pod_awb');
        $filter_service_id = $this->session->userdata('pod_service_id');
        $filter_date_type  = $this->session->userdata('pod_date_type');
        $filter_from_date  = $this->session->userdata('pod_from_date');
        $filter_to_date    = $this->session->userdata('pod_to_date');

        $condition = "1=1 AND awb_status='Delivered'";

        if (!empty($filter_login_id)) {
            $condition .= " AND login_id='".$filter_login_id."'";
        }

        if (!empty($filter_awb)) {
            $condition .= " AND lrnum LIKE '%".$filter_awb."%'";
        }

        if (!empty($filter_service_id)) {
            $condition .= " AND service_id='".$filter_service_id."'";
        }

        if ($filter_date_type == 'Today') {
            $condition .= " AND DATE(delivered)=CURDATE()";
        }

        if ($filter_date_type == 'Yesterday') {
            $condition .= " AND DATE(delivered)=DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
        }

        if ($filter_date_type == 'Custom'
            && !empty($filter_from_date)
            && !empty($filter_to_date)) {

            $condition .= " AND DATE(delivered) BETWEEN '"
                        .$filter_from_date.
                        "' AND '"
                        .$filter_to_date.
                        "'";
        }

        // Pagination
        $config["base_url"] = base_url("admin/order/pod");
        $config["total_rows"] = $this->supportmodel->getRows('order_waybills', $condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();

        $data['code'] = $this->supportmodel->show_limit(
            'order_waybills',
            $config["per_page"],
            $page,
            'DESC',
            $condition
        );

        // Customer List
        $data['registration_list'] = $this->supportmodel->show('registration');

        $registration_map = [];
        foreach ($data['registration_list'] as $r) {
            $registration_map[$r->id] = $r;
        }
        $data['registration_map'] = $registration_map;

        // Pickup
        $pickup_list = $this->supportmodel->show('pickup');
        $pickup_map = [];
        foreach ($pickup_list as $p) {
            $pickup_map[$p->id] = $p;
        }
        $data['pickup_map'] = $pickup_map;

        // Service
        $data['service_list'] = $this->supportmodel->show('service');

        $service_map = [];
        foreach ($data['service_list'] as $s) {
            $service_map[$s->id] = $s;
        }
        $data['service_map'] = $service_map;

        // Consignee
        $address_list = $this->supportmodel->show('address');
        $address_map = [];
        foreach ($address_list as $a) {
            $address_map[$a->id] = $a;
        }
        $data['address_map'] = $address_map;

        // Selected Values
        $data['selected_login_id'] = $filter_login_id;
        $data['selected_awb'] = $filter_awb;
        $data['selected_service_id'] = $filter_service_id;
        $data['selected_date_type'] = $filter_date_type;
        $data['selected_from_date'] = $filter_from_date;
        $data['selected_to_date'] = $filter_to_date;

        $this->load->view('admin/header', ['page_title' => 'POD Report']);
        $this->load->view('admin/pod_report', $data);
        $this->load->view('admin/footer');
    }
    
    public function customer_report_all(){
        if(!empty($this->input->post('panel'))){ $condition= array('panel'=>$this->input->post('panel'));}
        else if(!empty($this->input->post('condition'))){ $condition= $this->input->post('condition');}
        else {$condition='1=1';}
        $csvData[]=array("AWB NUMBER","CONSIGNEE NAME", "BOOKING DATE","EXPECTED DATE","VENDOR NAME","CONSIGNEE ADDRESS 1","DESTINATION PINCODE","ORIGIN NAME","ORIGIN ZONE","DESTINATION NAME","DESTINATION ZONE","CONSIGNEE CITY","MODE","EVENT DESCRIPTION","EVENT DATE",  "EVENT DELIVERY LOCATION", "AWB STATE","CONSIGNEE PHONE","CUSTOMER NAME","CS PERSON NAME","INVOICE NUMBER");
        $key  =   $this->supportmodel->select_rows('order_waybills','panel,pickupDate,topay,ftopay,profit,ewaybill,statusLocation,statusDate,description,qty,customer_id,login_id,lrnum,weight,cweight,order_id,pickup,date,remark,waybills,awb_status,freight,inv,fsc,abc,rov,rate,cod,lm,discount,gst,handling,fm,docket,oda,green,d_mode,amount,lastpay,insurance,n_value,service_id','DESC',$condition); 
        foreach ($key as $key){ 
            $p = $this->supportmodel->find_col('registration','first,last,username,gstpercentage,cs_person',$key->login_id);
            $pick = $this->supportmodel->find_col('pickup','city,nickname,phone,address,pincode,state',$key->pickup);
            $customer = $this->supportmodel->find_col('address','city,name,phone,address,pincode,state',$key->customer_id);
            $service = $this->supportmodel->find_col( 'service', 'mode', $key->service_id );
            $cs_person = $this->supportmodel->find_col( 'registration', 'first,last', $p->cs_person );

            $zone = $this->get_origin_destination_zone( $pick->pincode, $customer->pincode );
            

            $origin_zone      = $zone->origin_zone ?? '';
            $destination_zone = $zone->destination_zone ?? '';

            $orign_pincode = $this->supportmodel->find_col('sales_pincode','sale_zone',$pick->pincode);
            $destination_pincode = $this->supportmodel->find_col('sales_pincode','sale_zone',$customer->pincode);
            if($p){$username = $p->username; $name=$p->first.' '.$p->last; } 
            else {$username = $name= 'NA'; }
            if(!empty($key->pickupDate)){$date =$date1 = $key->pickupDate;} else {$date=''; $date1=$key->date;}
        
            if($customer && $pick && $customer->city==$pick->city){ $edate= date("d-m-Y", strtotime("+1 days $date1"));}
            else if($customer && $pick && $customer->state==$pick->state){ $edate= date("d-m-Y", strtotime("+3 days $date1"));}
            else{ $edate= date("d-m-Y", strtotime("+7 days $date1"));}
            $edate= date("d-m-Y", strtotime("+7 days $date1"));
            $current_date =  date("d-m-Y");

            $n_value = explode(',',$key->n_value);
            
            // $delay_days = '';
            // if($key->awb_status=='Delivered'){
            //     $ddate= $key->statusDate;
            // }  else {
            //     $ddate='';
            //     if (strtotime($current_date) > strtotime($edate)) {
            //         $delay_days = floor((strtotime($current_date) - strtotime($edate)) / 86400);
            //     }
            // }

            $cs_person_name = '';
            if($cs_person){
                $cs_person_name = trim($cs_person->first.' '.$cs_person->last);
            }
        
        $panel = $key->panel;
    
        $csvData[]= array(
            $key->lrnum,
            $customer->name,
            $key->date,
            $edate,
            $key->panel,
            $customer->address,
            str_replace(',','',$customer->pincode),
            $pick->state,
            $origin_zone,
            $customer->state,
            $destination_zone,
            $customer->city,
            $service->mode,
            //$delay_days,
            str_replace(',','',$key->remark),
            $key->statusDate,
            str_replace(',','',$key->statusLocation),
            $key->awb_status,
            str_replace(',','',$customer->phone),
            $pick->nickname,
            $cs_person_name,
            explode(',',$key->inv)[0]
        );
        
      }
      $this->csv_new($csvData,'b2b_mis');       
    } 


    public function get_origin_destination_zone($pickup_pincode, $customer_pincode)
    {
        $this->db->select("
            sp1.sale_zone as origin_zone,
            sp2.sale_zone as destination_zone
        ");
        $this->db->from('sales_pincode sp1');
        $this->db->join(
            'sales_pincode sp2',
            "sp2.pincode = '".$customer_pincode."'",
            'left'
        );
        $this->db->where('sp1.pincode', $pickup_pincode);

        return $this->db->get()->row();
    }
    
    public function report(){ 
        $waybill = $this->input->post('id');
         echo '<table class="table table-bordered" id="report"> <tr>
                     <th>Waybill</th>
                    <th>Order Id</th>
                    <th>No of Boxes</th>
                    <th>Actual Weight</th>
                    <th>Charged Weight</th>
                    <th>Service</th>
                    <th>Manifest Date</th>
                    <th>Pickup Date</th>
                    <th>Expected Date</th>
                    <th>Consignee name</th>
                    <th>Destination City</th>
                    <th>Client Location/warehouse</th>
                    <th>Pick up Address</th>
                    <th>Pin code</th>
                    <th>Last Scan Location</th>
                    <th>Last Scan Date</th>
                    <th>Current Status</th>
                    <th>Status Type</th>
                    <th>Remarks</th>
                    <th>Payment Type</th></tr>';    
        
            foreach ($waybill as $awb){
              $mis1 = $this->supportmodel->search('order_waybills',array('id'=> $awb));  
          
              if(!empty($mis1->width) && !empty($mis1->height) && !empty($mis1->length)){
                       $count = explode(',', $mis1->count);
                       $width = explode(',', $mis1->width);
                       $length = explode(',', $mis1->length);
                       $height = explode(',', $mis1->height);
                       $weight=0;
                       for($i=0;$i<sizeof($width);$i++){
                          $weight = $weight + $count[$i]*$width[$i]*$length[$i]*$height[$i]/4;   
                       }
                    $dweight = number_format($weight,2);
                   } else {$dweight='';}
            $pick = $this->supportmodel->search('pickup',array('id'=> $mis1->pickup),'ASC');
            if($mis1->status=='Delivered'){ $ud= 'Delivered';} else{ $ud= 'Undelivered';}
            if($mis1->status=='Delivered'){ $remark = 'Delivered To Consignee';} else{ $remark =  $mis1->remark;}
            if($mis1->status=='Delivered'){ $ddate = $mis1->statusDate;} else{ $ddate = 'NA';}
            $ship = $this->supportmodel->search('service',array('id'=> $mis1->service_id)); 
            $destination_details = $this->supportmodel->search('address',array('id'=> $mis1->customer_id)); 
            echo '<tr>
                    <td>'.$mis1->waybill.'</td>
                    <td>'.$mis1->order_id.'</td>
                    <td>'.$mis1->qty.'</td>
                    <td>'.$mis1->weight.'</td>]
                    <td>'.$mis1->cweight.'</td>
                    <td>'.$ship->name.'</td>
                    <td>'.date('d-m-Y',strtotime($mis1->date)).'</td>
                    <td>'.$mis1->pickupDate.'</td> 
                     <td>'.$mis1->edd.'</td> 
                    <td>'.$pick->name.'</td>
                    <td>'.$destination_details->address.'</td>
                    <td>'.$pick->nickname.'</td>
                    <td>'.str_replace(',','-',$pick->address).'</td>
                    <td>'.$pick->pincode.'</td>
                    <td>'.$mis1->statusLocation.'</td>
                    <td>'.$mis1->statusDate.'</td>
                    <td>'.$mis1->status.'</td>
                    <td>'.$ud.'</td>
                    <td>'.$remark.'</td>
                    <td>'.$mis1->d_mode.'</td>                    
                </tr>  ';
        }
         echo '</table>';
         $this->csv();      
   }
    
}   
