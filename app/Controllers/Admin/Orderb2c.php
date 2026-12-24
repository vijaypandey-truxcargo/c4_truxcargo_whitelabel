<?php include 'Secure.php';
class Orderb2c extends Secure{
    function __construct() { parent::__construct(); }
    
    public function index($count=0){    
        if(!in_array("B2C Order", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}            
        if($count==='all'){$count=0; $this->session->unset_userdata('apply');} 
        if($count==='today'){$count=0; $this->session->set_userdata('apply','filter'); } 
        $this->load->view('admin/header',['page_title'=>'All Order']);
          if(is_array($this->session->userdata('status'))){$this->session->set_userdata('status','All');}
          if(is_array($this->session->userdata('panel'))){$this->session->set_userdata('panel','All');}
        $config = array();
        $config["base_url"] = base_url()."admin/orderb2c/index";      
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
          if($this->session->userdata('apply')=='filter' && empty($this->input->post('apply'))){ 
              $date = 'Today';  $this->session->set_userdata('date',$date);
              $this->session->unset_userdata('payment');
              $this->session->unset_userdata('panel');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('status');
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
          }
          else if($this->input->post('apply')=='Search'){ 
              $this->session->unset_userdata('date');
              $this->session->unset_userdata('panel');
              $this->session->unset_userdata('payment');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('status');
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
              
          }
          else{   $this->session->set_userdata('apply','apply');}
             $condition = "1=1";
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
             ///-------- payment ---------///
             if(!empty($this->input->post('payment'))){ $payment = $this->input->post('payment'); $this->session->set_userdata('payment',$payment);}
             else { $payment = $this->session->userdata('payment');}          
             if(!empty($payment) && $payment!='All'){
                 if($payment=='To-Pay'){$condition.= " and payment_mode='COD' and ftopay!='Yes' and topay='Yes'";}
                 else if($payment=='Franchise-ToPay'){$condition.= " and payment_mode='COD' and ftopay='Yes' and topay!='Yes'";}
                 else if($payment=='COD'){$condition.= " and payment_mode like '%".$payment."%' and ftopay!='Yes' and topay!='Yes'";}
                 else {$condition.= " and payment_mode like '%".$payment."%'";}
             }
            
             ///--------- lr no------------//
              if(!empty($this->input->post('lrn'))){  $lrn = $this->input->post('lrn'); $this->session->set_userdata('lrn',$lrn);}
             else { $lrn = $this->session->userdata('lrn');}
             if(!empty($lrn)){ $condition.= " and waybill like '%".$lrn."%'";  }
             
             ///----------- status-------///
             if(!empty($this->input->post('status'))){ $status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status = $this->session->userdata('status');}  
             if(!empty($status) && $status != 'All'){$condition.= " and status='".$status."'";}
             
               //-----ship with --------///
             if(!empty($this->input->post('panel'))){$panel = $this->input->post('panel'); $this->session->set_userdata('panel',$panel);}
             else { $panel= $this->session->userdata('panel');} 
             if(!empty($panel) && $panel!='All'){$condition.= " and ship_with='".$panel."'";}
             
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
              $condition= "date like '%".$date1."%'";
              $this->session->unset_userdata('panel');
              $this->session->unset_userdata('payment');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('status');
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }      
       $config["total_rows"] = $this->supportmodel->getRows('b2c_waybills',$condition);
       $config["per_page"] = 10;
       $config["uri_segment"] = 4;      
       
       $this->pagination->initialize($config);        
       $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
       $data["count"] = $count;
       $data["links"] = $this->pagination->create_links();
       $data['arr'] = $this->supportmodel->show_limit_col('b2c_waybills','waybill,payment_mode,ftopay,topay,cod_amount,login_id,status,date,pickup,city,state,profit,img_link,tracking_id',$config["per_page"], $page,'DESC',$condition); ;    
       
       $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,username',$id);
           if($regis){ return '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; }
           else { return 'NA';}
       };
       $data['warehouse'] = function($id){
           $w = $this->supportmodel->find_col('pickup','city,state',$id);
           return   $w->city.','.$w->state; 
       };
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $data['panel'] = $this->supportmodel->select_rows('partner','id,partner','ASC');  
      
        $data['delivered'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="Delivered"') ;
        $data['rto'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="RTO"');
        $data['ofd'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="Dispatched"');
        $data['pending'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="Pending"') ;
        $data['transit'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="In Transit"');
        $data['manifested'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="Manifested"');
        $data['not_picked'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="Not Picked"');
         $data['lost'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="LOST"');
        $this->load->view('admin/b2c_orders',$data);
        $this->load->view('admin/footer');
    }
    
    public function mis($count=0){    
        if(!in_array("B2C MIS", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}            
        if($count==='all'){$count=0; $this->session->unset_userdata('apply');} 
        if($count==='today'){$count=0; $this->session->set_userdata('apply','filter'); } 
        $this->load->view('admin/header',['page_title'=>'MIS Report']);
        $config = array();
        $config["base_url"] = base_url()."admin/orderb2c/mis";      
      
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
           if($this->session->userdata('apply')=='filter' && empty($this->input->post('apply'))){ 
              $date = 'Today';  $this->session->set_userdata('date',$date);
              $this->session->unset_userdata('payment');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('login_id');
               $this->session->set_userdata('panel',array('All')); 
              $this->session->set_userdata('status',array('All'));  
           }
          else{   
             $this->session->set_userdata('apply','apply');}
             $condition = "1=1";
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
             ///-------- payment ---------///
             if(!empty($this->input->post('payment'))){ $payment = $this->input->post('payment'); $this->session->set_userdata('payment',$payment);}
             else { $payment = $this->session->userdata('payment');}          
             if(!empty($payment) && $payment!='All'){
                if($payment=='To-Pay'){$condition.= " and payment_mode='COD' and ftopay!='Yes' and topay='Yes'";}
                 else if($payment=='Franchise-ToPay'){$condition.= " and payment_mode='COD' and ftopay='Yes' and topay!='Yes'";}
                 else if($payment=='COD'){$condition.= " and payment_mode like '%".$payment."%' and ftopay!='Yes' and topay!='Yes'";}
                 else {$condition.= " and payment_mode like '%".$payment."%'";} 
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
                $condition.= " and waybill in (".$lrnum.")";
              }
              else {$this->session->unset_userdata('lrn');}
             
             ///----------- status-------///
             if(!empty($this->input->post('status'))){ $status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status = $this->session->userdata('status');}  
            
             if(!empty($status) && $status[0] != 'All'){
                  $ss =''; foreach($status as $status){ if(empty($ss)){$ss.= "'".$status."'";} else { $ss.= ",'".$status."'";} }
                 $condition.= " and status IN (".$ss.")";
             }             
             
              //-----ship with --------///
             if(!empty($this->input->post('panel'))){$panel = $this->input->post('panel'); $this->session->set_userdata('panel',$panel);}
             else { $panel= $this->session->userdata('panel');} 
            
             if(!empty($panel) && $panel[0] != 'All'){
                 $pp =''; foreach($panel as $panel){ if(empty($pp)){$pp.= "'".$panel."'";} else { $pp.= ",'".$panel."'";} }
                 $condition.= " and ship_with IN (".$pp.")";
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
              $this->session->set_userdata('date','Today');
              $condition= "date like '%".$date1."%'";
              $this->session->unset_userdata('payment');
              $this->session->unset_userdata('lrn');
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
              $this->session->set_userdata('panel',array('All')); 
              $this->session->set_userdata('status',array('All'));  
         }
         
       $config["total_rows"] = $this->supportmodel->getRows('b2c_waybills',$condition);
       $config["per_page"] = 20;
       $config["uri_segment"] = 4; 
       $this->pagination->initialize($config);        
       $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
       $data["count"] = $count;
       $data["links"] = $this->pagination->create_links();
       $col ='*';
       $data['mis'] = $this->supportmodel->show_limit_col('b2c_waybills',$col,$config["per_page"], $page,'DESC',$condition);  
      
       $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,username',$id);
           if($regis){ return '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; }
           else { return 'NA';}
       };
        $data["condition"] = $condition;
        $data['pickup'] = function($id){
           $pick= $this->supportmodel->find('pickup', $id);  
          return  $pick;
       };
        $data['ship'] = function($id){
         return  $this->supportmodel->find_col('partner','partner,divisor',$id);  
        };
        $data['day'] = function($ship,$zone){
             $dd =$this->supportmodel->search_col('zone','day',array('partner_id'=>$ship,'zone'=>$zone,'login_id'=>''));
             if($dd){   return $dd->day;  } else { return 3;} 
        };         
        $data['update'] =function($w,$id){
          $this->supportmodel->update('b2c_waybills',array('charged_weight'=>round($w)),$id);
        };
        $data['delivered'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="Delivered"') ;
        $data['rto'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="RTO"');
        $data['ofd'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="Dispatched"');
        $data['pending'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="Pending"') ;
        $data['transit'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="In Transit"');
        $data['manifested'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="Manifested"');
        $data['not_picked'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="Not Picked"');
         $data['lost'] = $this->supportmodel->getRows('b2c_waybills',$condition.' and status="LOST"');
        
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $data['panel'] = $this->supportmodel->select_rows('partner','id,partner','ASC');  
        $this->load->view('admin/b2c_mis',$data);
        $this->load->view('admin/footer');
    }
     
    public function pickup($count=0){
         if(!in_array("B2C Pickup", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}            
         if($count==='all'){ $this->session->unset_userdata('apply');$count=0;} 
         if($count==='today'){$count=0; $this->session->set_userdata('apply','filter'); } 
         $this->load->view('admin/header',['page_title'=>'All Pickup Request']);
          
          if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
              if($this->session->userdata('apply')=='filter'){
                  $date = 'Today';  $this->session->set_userdata('date',$date);
                  $this->session->unset_userdata('login_id');
                 $this->session->unset_userdata('pick');
              }
          else{   $this->session->set_userdata('apply','apply');}
             $condition = " panel >0 and panel!=''";
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
             ///--------- pickup id------------//
              
             if(!empty($this->input->post('pick'))){  $pick = $this->input->post('pick'); $this->session->set_userdata('pick',$pick);}
             else { $pick = $this->session->userdata('pick');}
             if(!empty(trim($pick))){ 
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
                     $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));  
                     $condition.= " and pickup_date between  '".$order_date1."' and '".$date2."'";   
                } else { $condition.= $this->condition($date,'pickup_date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }
         else {
              $date1 = date('Y-m-d');    
              $this->session->set_userdata('date','Today');
              $condition= "pickup_date like '%".$date1."%' and panel >0 and panel!=''";             
              $this->session->unset_userdata('pick');
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }
         
        $config = array();
        $config["base_url"] = base_url() . "admin/orderb2c/pickup";
        $config["total_rows"] = $this->supportmodel->getRows('pickup_request',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('pickup_request',$config["per_page"], $page, 'DESC',$condition);
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
       
        $data['detail'] = function($id){
             $show = $this->supportmodel->search_col('registration','first,last,username',array('id'=>$id)); 
             return $show->first.' '.$show->last.'<br><b>'.$show->username.'</b>';             
        };
        $data['point'] = function($id){
           $k = $this->supportmodel->find_col('pickup','address,city',$id);
           return $k->address.', '.$k->city; 
        };
        $data['panel'] = function($id){
           $k = $this->supportmodel->find_col('partner','partner',$id);
           return $k->partner; 
        };
         $data['condition'] = $condition;
        $this->load->view('admin/b2c_request', $data);
        $this->load->view('admin/footer');
    }    
    
    public function report_all(){
       if(!empty($this->input->post('panel'))){ $condition= array('panel'=>$this->input->post('panel'));}
       else if(!empty($this->input->post('condition'))){ $condition= $this->input->post('condition');}
       else {$condition='1=1';}   
       
        $csvData[] =array("User ID", "User Name","AWB NO","cAWB/Tracking NO", "No of Boxes","Actual Weight (gms)","Dimensional Weight (gms)","Charged Weight (gms)","Product Description","Shipping Partner","Manifest Date","Pickup Date","Expected Date","Client Warehouse","Pickup Contact","Pickup Address","Pickup City","Pickup Pincode","Consignee Name","Consignee Phone","Destination Address","Destination City","Destination Pincode","Last Scan Location","Last Scan Date","Current Status","Remarks","Payment Type","Invoice Value","Ewaybill","Insurance","Collectable COD","Profit Amount","Zone","Charged Amt");

       $key  =   $this->supportmodel->select_rows('b2c_waybills','count,height,width,length,ship_with,zone,pickupDate,topay,ftopay,profit,ewbn,statusLocation,statusDate,products_desc,quantity,phone,login_id,waybill,weight,charged_weight,tracking_id,pickup,date,remark,status,payment_mode,cod_amount,lastpay,insurance,total_amount,name,city,state,pin,address','DESC',$condition); 
      foreach ($key as $key){
        $p = $this->supportmodel->find_col('registration','username,first,last',$key->login_id);
        $pick = $this->supportmodel->find_col('pickup','city,nickname,phone,address,pincode',$key->pickup);
        $ship = $this->supportmodel->find_col('partner','partner,divisor',$key->ship_with);
        
        $z= $this->supportmodel->search_col('zone','day',array('partner_id'=>$key->ship_with,'zone'=>$key->zone,'login_id'=>''));
        if($z){$zone = $z->day;}else {$zone=2;}
        $days = $zone*24 +24;
        if(!empty($key->pickupDate)){$now=$now1=$key->pickupDate;} else {$now=''; $now1=$key->date;}
        $edate= date("d-M-Y", strtotime("+$days hours $now1"));  
        
        if($key->topay=='Yes'){ $mode= 'To-Pay';}
        else if($key->ftopay=='Yes'){$mode= 'Franchise-ToPay';} 
        else { $mode= $key->payment_mode; }
         if(!empty($key->cod_amount) && $key->cod_amount>0){$cod = trim($key->cod_amount);} else { $cod=0;}
        if(!empty($key->profit)){$profit =$key->profit;} else { $profit=0;}
        $pr = str_replace(',', ' ',$key->products_desc);
        
        if($key->total_amount>=50000){ $ewbn = $key->ewbn; }else{$ewbn ='';}
        $count = explode(',',$key->count);
        $width = explode(',',$key->width);
        $height = explode(',',$key->height);
        $length = explode(',',$key->length);
        $divisor=$ship->divisor/1000; 
        $dweight=0;
        for($i=0;$i<sizeof($width);$i++){
             $dweight = $dweight + (float)$count[$i]*(float)$length[$i]*(float)$width[$i]*(float)$height[$i]/$divisor;
        }
        
        
        //  echo $key->waybill;
         $uname=$p->first.' '.$p->last;
        $csvData[]=array($p->username, $uname, $key->waybill,str_replace(',', ' ',$key->tracking_id),$key->quantity, round($key->weight,2), round($dweight,2),  round($key->charged_weight,2),  
                    str_replace('"', ' ',substr($pr,0,20)),$ship->partner,  date('d-m-Y h:i A',strtotime($key->date)),  $now, $edate, str_replace(',', ' ',$pick->nickname),  str_replace(',', ' ',$pick->phone), 
                    str_replace(',', ' ',$pick->address), str_replace(',', ' ',$pick->city),str_replace(',', ' ',$pick->pincode),  str_replace(',', ' ',$key->name), 
                    $key->phone,   str_replace(',', ' ',$key->address), str_replace(',', ' ',$key->city), $key->pin,  str_replace(',', ' ',$key->statusLocation), 
                    $key->statusDate, $key->status,  str_replace(',', ' ',$key->remark),  $mode,  str_replace(',', ' ',$key->total_amount), $ewbn, 
                     str_replace(',', ' ',$key->insurance), round($cod,2), round($profit,2),  $key->zone,$key->lastpay);
        
        }

        $this->csv_new($csvData,'b2c_mis');    
   } 
   
     /*----------------- Change Payment------------*/
   
    public function payment_mode(){   
      if(!in_array("Payment Mode", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
      $this->load->view('admin/header');
      $this->load->view('admin/payment_modeb2c');
      $this->load->view('admin/footer');
      
    }
    public function change_payment(){
        $awb = $this->input->post('awb');
        $mode = $this->input->post('d_mode');
        $condition="waybill='".$awb."'";  
         $data = $this->supportmodel->search('b2c_waybills',$condition);
       
        if((!empty($data) && $data->status!='Delivered' && $data->status!='Out For Delivery') || $this->session->userdata('user')->userName=='kavita'){
            $user = $this->supportmodel->find_col('registration','gstpercentage,gstpre,b2c_wallet',$data->login_id);
            $partner = $this->supportmodel->find('partner',$data->ship_with);             
            $freight = $data->freight; 
            $b2cfuel = $this->supportmodel->search_col('b2cfuel','per',array('login_id'=>$data->login_id,'partner'=>explode(' ',$partner->partner)[0]));
            if(!empty($b2cfuel) && $partner->id!='13'){$fuel = $freight*$b2cfuel->per/100;}           
            else{  $fuel = $freight*$partner->fuel/100;}
           
           $total_freight = $freight + $fuel;            
            if($mode=='Prepaid'){$cod_amount=  $post['cod_amount']=0;}
            else if($mode=='Franchise-ToPay'){
                $cod_amount= $this->input->post('amount') + $this->input->post('profit');
                $post['cod_amount']=$this->input->post('amount');
                $post['profit']=$this->input->post('profit');
                $post['ftopay']='Yes';
                $post['topay']='';
            }
            else{ $cod_amount= $this->input->post('amount'); $post['cod_amount']=$this->input->post('amount');} 
            
            if($mode!='Prepaid'){ 
                $post['payment_mode']='COD';
                $cod = $cod_amount*$partner->percentage/100;
                if($cod>$partner->charge){$cod_charge=$cod;}else{$cod_charge=$partner->charge;}
            } 
            else {
                $post['payment_mode']='Prepaid';
                $post['profit'] =  $post['ftopay'] = $post['topay']='';
                $cod_charge=0;                
            }
              
            $subtotal = $total_freight + $cod_charge;              
            if($user->gstpre=='No'){ $gst = 0;}
            else {  $gst = $subtotal*$user->gstpercentage/100;}
            $grand = $subtotal + $gst;
            $post['total']= $post['lastpay']=  round($grand,2);
            
            if($mode=='To-Pay'){               
                $post['profit']= $post['ftopay']='';
                $post['topay']='Yes';                
            }            
            else if($mode=='COD'){ 
                $post['profit']= $post['ftopay']=$post['topay']='';
            }
             
             if($data->ftopay=='Yes'){$old='Franchise-ToPay';}
             else if($data->topay=='Yes'){$old='ToPay';}
             else {$old=$data->payment_mode;}
             
             $post['instruction'] = $old.' To '.$mode.' by '.$this->session->userdata('user')->userName.date('d-m-Y');
             
             $this->supportmodel->update_condition('b2c_waybills',$post,array('waybill'=>$awb)); 
             $wnum = $this->supportmodel->getRows('wallet',"reason like 'Refund For Amount settle in Topay of AWB No : ".$awb."'"); 
             if($wnum>0){
                  $this->supportmodel->insert('mode_change',array('lr'=>$awb,'date'=>date('d-m-Y'),'add_by'=>$this->session->userdata('user')->userName,'mode'=>$old.' To '.$mode,'type'=>'B2C')); 
             }
             
             $con = "login_id ='".$data->login_id."' and reason like '%Debit For Order Creation AWB No : ".$awb."%'";
             if($mode=='Franchise-ToPay' || $mode=='To-Pay'){                   
                $this->supportmodel->delete_condition('wallet',$con);
             }
             else {
                $num =  $this->supportmodel->getRows('wallet',$con);
                if($num>0){ 
                    $wdata['amount'] = '-'.$post['total']; 
                    $this->supportmodel->update_condition('wallet',$wdata,$con); 
                }
                else {
                  if($user->b2c_wallet=='Prepaid'){
                    $new['login_id']=$data->login_id;
                    $new['status'] = 'Confirm';
                    $new['transaction'] = $awb;
                    $new['amount'] = '-'.$post['total'];
                    $new['reason'] = "Debit For Order Creation AWB No : ".$awb;
                    $new['add_by'] =  $this->session->userdata('admin_user')->userName;
                    $new['date'] = date('Y-m-d H:i:s');
                    $this->supportmodel->insert('wallet',$new); 
                  }  
                }
            }             
            $this->session->set_flashdata('error','Successfully Update');
            $this->session->set_flashdata('error_class','alert-success');
        }
        else {  $this->session->set_flashdata('error','This AWB is not exist. or You Cant Change it');
            $this->session->set_flashdata('error_class','alert-danger');
         }
      return redirect('admin/orderb2c/payment_mode');      
    }
    
     ///------------------mark not picked---------------------//
     public function not_picked() {
        $this->load->view('admin/header',['page_title'=>'Not Picked']);
        $condition ="status IN ('Manifested')";
        $data['order'] = $this->supportmodel->select_rows('b2c_waybills','waybill','DESC',$condition);
        $this->load->view('admin/b2cnot_picked',$data);
        $this->load->view('admin/footer');
    }
    public function update_notpicked() {
        $lrnum = $this->input->post('lrnum');              
        $data = $this->supportmodel->search_col('b2c_waybills','id,ftopay,topay,login_id,total',array('waybill'=>$lrnum));
        if(!empty($data)){
            $user = $this->supportmodel->find_col('registration','b2c_wallet',$data->login_id);
            $order['status'] = 'Not Picked';
            $order['remark'] =  'Package not picked'; 
            $order['statusDate']  = date('d-m-Y');
            $this->supportmodel->update('b2c_waybills',$order,$data->id);
            if(!empty($data->total) && $data->topay!='Yes' && $data->ftopay!='Yes' && $user->b2c_wallet=='Prepaid'){
                $wal['login_id']=$data->login_id;
                $wal['amount']= $data->total;
                $wal['reason']=  'Refund For Order Cancellation AWB No : '.$lrnum;
                $wal['date']= date('Y-m-d H:i:s');
                $wal['status']= 'Confirm'; 
                $wal['add_by']= $this->session->userdata('admin_user')->userName;
                $rr = 'Debit For Order Creation AWB No : '.$lrnum;
                $rnum = $this->supportmodel->getRows('wallet',array('reason'=>$wal['reason']));
                if($rnum==0){ $this->supportmodel->insert('wallet',$wal);}
            }
            
            $this->session->set_flashdata('error','Successfully Updated.');
            $this->session->set_flashdata('error_class','alert-success');           
        }       
        else{
            $this->session->set_flashdata('error','This Lr is not exist.');
            $this->session->set_flashdata('error_class','alert-danger');
        }     
         return redirect('admin/orderb2c/not_picked');
    }    
}