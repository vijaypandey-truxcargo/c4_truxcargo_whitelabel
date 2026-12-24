<?php include 'Secure.php';
class Profit extends Secure{
    function __construct() { parent::__construct();}
    
    public function index($count=0){  
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'Profit & Loss']);
         $condition = $con =  $cond2="1=1"; $coni='';
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
            $this->session->set_userdata('apply','apply');
            //-----login --------///
            if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
            else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'"; $con.= " and login_id='".$login_id."'";$coni.= " and login_id='".$login_id."'"; $cond2.= " and login_id='".$login_id."'"; }
                     
            ///----------- month-------///
            if(!empty($this->input->post('month'))){ $month = $this->input->post('month'); $this->session->set_userdata('month',$month);}
            else { $month = $this->session->userdata('month');}  
            if(!empty($month) && $month != 'All'){$condition.= " and month='".$month."'"; $cond2.= " and month='".$month."'";}
             
            ///----------- panel-------///
            if(!empty($this->input->post('panel'))){ $panel = $this->input->post('panel'); $this->session->set_userdata('panel',$panel);}
            else { $panel = $this->session->userdata('panel');}  
            if(!empty($panel) && $panel != 'All'){  $condition.= " and panel='".$panel."'";  $con.= " and panel='".$panel."'";}          
        }
        else { 
            $month = date('Y-m',strtotime('-1 months'));           
            $condition= "month='".$month."'";
            $cond2= "month='".$month."'";
            $this->session->set_userdata('month',$month);
            $this->session->unset_userdata('panel');
            $this->session->unset_userdata('lrn');
            $this->session->unset_userdata('login_id');
        }
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        // Booking stores vendor.name in profit.panel; use the same active master.
        $vendors = $this->supportmodel->select_rows('vendor','name','ASC',array('status'=>1));
        $data['partner'] = array();
        $seen = array();
        foreach($vendors as $vendor){
            $name = trim($vendor->name);
            $key = strtolower($name);
            if(!preg_match('/Delhivery|Bluedart|DTDC|Critical Log|Xpressbees/i',$name) || isset($seen[$key])){ continue; }
            $seen[$key] = true;
            $data['partner'][] = (object)array('title'=>$name);
        }
        
        $data['amt'] = (float)$this->supportmodel->invoice('profit','amt',$condition);
        $data['tamt'] = (float)$this->supportmodel->invoice('profit','tamt',$condition);
        
         
        $data['pro'] = function($month,$table,$con){
            $is_b2c = $table === 'profit_b2c';
            $bill=$is_b2c ? 'b2c_billing' : 'b2b_billing';
            $memo=$is_b2c ? 'b2c_memo_billing' : 'b2b_memo_billing';
            $slab=$is_b2c ? 'B2C' : 'B2B';
            $cn= $this->supportmodel->inner_join_sum($memo,$bill,$memo.'.amount',$bill.'.id='.$memo.'.invoice_no',$memo.".method like '%Credit Note%' and ".$memo.".notes like '%Weight Settlement%' and ".$bill.".end_date like '%".$month."%'"); 
            $dn= $this->supportmodel->inner_join_sum('debit_note',$bill,'debit_note.amount',''.$bill.'.id=debit_note.invoice_no',"debit_note.slab='".$slab."' and ".$bill.".end_date like '%".$month."%'"); 
       
            $sale = $this->supportmodel->invoice($table,'tamt',$con." and month='".$month."'");
            $pur = $this->supportmodel->invoice($table,'amt',$con." and month='".$month."'");
           return  round((($sale-$pur-$cn+$dn)/100000),2);
        };
        $data['con'] = $con;
        $data['cond2'] = $cond2;
        
        $b2b_cn= $this->supportmodel->inner_join_sum('b2b_memo_billing','b2b_billing','b2b_memo_billing.amount','b2b_billing.id=b2b_memo_billing.invoice_no',"b2b_memo_billing.method like '%Credit Note%' and b2b_memo_billing.notes like '%Weight Settlement%' and b2b_billing.end_date like '%".$month."%'".str_replace('login_id','b2b_billing.login_id',$coni)); 
        
        $b2b_dn= $this->supportmodel->inner_join_sum('debit_note','b2b_billing','debit_note.amount','b2b_billing.id=debit_note.invoice_no',"debit_note.slab='B2B' and b2b_billing.end_date like '%".$month."%'".str_replace('login_id','b2b_billing.login_id',$coni)); 
        $data['b2b_cn'] = $b2b_cn;
        $data['b2b_dn'] = $b2b_dn;
        $data['b2b_partner']= function($panel,$cond2){
            $condi = $cond2.' and panel='.$this->db->escape($panel);
            $purchase= (float)$this->supportmodel->invoice('profit','amt',$condi);
            $sale = (float)$this->supportmodel->invoice('profit','tamt',$condi);
            return array('sale'=>$sale,'purchase'=>$purchase);
        };
        $this->load->view('admin/profit_loss',$data);
        $this->load->view('admin/footer');
    }
    
    public function b2b($count=0){  
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'B2B P&L']);
        $config = array();
        $config["base_url"] = base_url()."admin/profit/b2b";   
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
            $this->session->set_userdata('apply','apply');
             $condition="1=1"; $coni="";
            //-----login --------///
            if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
            else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'"; $coni.=" and b2b_billing.login_id='".$login_id."'"; }
            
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
                $condition.= " and lrnum in (".$lrnum.")";
                $coni.= " and b2b_billing.lr like '%".$lrn."%'";
            }
            else {$this->session->unset_userdata('lrn');}            
            ///----------- month-------///
            if(!empty($this->input->post('month'))){ $month = $this->input->post('month'); $this->session->set_userdata('month',$month);}
            else { $month = $this->session->userdata('month');}  
            if(!empty($month) && $month != 'All'){$condition.= " and month='".$month."'"; $coni.= " and b2b_billing.end_date like '%".$month."%'";}
             
            ///----------- panel-------///
            if(!empty($this->input->post('panel'))){ $panel = $this->input->post('panel'); $this->session->set_userdata('panel',$panel);}
            else { $panel = $this->session->userdata('panel');}  
            if(!empty($panel) && $panel != 'All'){  $condition.= " and panel='".$panel."'"; $coni="0";}          
        }
        else { 
            $month = date('Y-m',strtotime('-1 months'));           
            $condition= "month='".$month."'";
            $coni= " and b2b_billing.end_date like '%".$month."%'";
            $this->session->set_userdata('month',$month);
            $this->session->unset_userdata('panel');
            $this->session->unset_userdata('lrn');
            $this->session->unset_userdata('login_id');
        }
       
        $config["total_rows"] = $this->supportmodel->getRows('profit',$condition);
        $config["per_page"] = 20;
        $config["uri_segment"] = 4; 
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['arr'] = $this->supportmodel->show_limit('profit',$config["per_page"], $page,'DESC',$condition);   
       
        $data['weight'] = $this->supportmodel->invoice('profit','weight',$condition);
        $data['tweight'] = $this->supportmodel->invoice('profit','tweight',$condition);
        $data['amt'] = $this->supportmodel->invoice('profit','amt',$condition);
        $data['tamt'] = $this->supportmodel->invoice('profit','tamt',$condition);
        $ord = $this->supportmodel->distinct_rows('profit','login_id','DESC',$condition);  
        $top['weight']= []; 
        $top['profit']= []; 
        $top['loss']= []; 
        foreach($ord as $ord){
           $we = $this->supportmodel->invoice('profit','tweight',$condition." and login_id='".$ord->login_id."'");
           $tamt = $this->supportmodel->invoice('profit','tamt',$condition." and login_id='".$ord->login_id."'");
           $amt = $this->supportmodel->invoice('profit','amt',$condition." and login_id='".$ord->login_id."'");
           $loss = $tamt-$amt;
           if($loss>0){
               array_push($top['profit'], array("login_id" =>$ord->login_id,'amt'=>round($loss,2))); 
           }
           else {$loss1= str_replace('-','',$loss);array_push($top['loss'], array("login_id" =>$ord->login_id,'amt'=>round($loss1,2))); }
           array_push($top['weight'], array("login_id" =>$ord->login_id,'kg'=>round($we,2))); 
        }
        
        ///-------------------ton----------------------///
        $array_size = count($top['weight']);
        for($i = 0; $i < $array_size; $i ++) {
            for($j = 0; $j < $array_size; $j ++) { 
                if($top['weight'][$i]['kg'] <  $top['weight'][$j]['kg']) {
                    $tem = $top['weight'][$i]['kg'];
                    $user1 = $top['weight'][$i]['login_id'];
                    $top['weight'][$i]['kg']=$top['weight'][$j]['kg'];
                    $top['weight'][$i]['login_id']=$top['weight'][$j]['login_id'];
                    $top['weight'][$j]['kg']= $tem;
                    $top['weight'][$j]['login_id']= $user1;
                }
            }
        }
        $size = sizeof($top['weight']);$data['topwt']=[];
        for($i=$size-1;$i>$size-6;$i--){
          if($i<0){break;}
          array_push($data['topwt'], array("login_id" =>$top['weight'][$i]['login_id'],'kg'=>round($top['weight'][$i]['kg'],2))); 
        }
        ///-------------------profit----------------------///
        $array_size = count($top['profit']);
        for($i = 0; $i < $array_size; $i ++) {
            for($j = 0; $j < $array_size; $j ++) { 
                if($top['profit'][$i]['amt'] <  $top['profit'][$j]['amt']) {
                    $tem = $top['profit'][$i]['amt'];
                    $user1 = $top['profit'][$i]['login_id'];
                    $top['profit'][$i]['amt'] = $top['profit'][$j]['amt'];
                    $top['profit'][$i]['login_id'] = $top['profit'][$j]['login_id'];
                    $top['profit'][$j]['amt'] = $tem;
                    $top['profit'][$j]['login_id']= $user1;
                }
            }
        }
        $size = sizeof($top['profit']);$data['profit']=[];
        for($i=$size-1;$i>$size-6;$i--){
          if($i<0){break;}
          array_push($data['profit'], array("login_id" =>$top['profit'][$i]['login_id'],'amt'=>round($top['profit'][$i]['amt'],2))); 
        }
      ///-------------------loss----------------------///
        $array_size = count($top['loss']);
        for($i = 0; $i < $array_size; $i ++) {
            for($j = 0; $j < $array_size; $j ++) { 
                if($top['loss'][$i]['amt'] <  $top['loss'][$j]['amt']) {
                    $tem = $top['loss'][$i]['amt'];
                    $user1 = $top['loss'][$i]['login_id'];
                    $top['loss'][$i]['amt'] = $top['loss'][$j]['amt'];
                    $top['loss'][$i]['login_id'] = $top['loss'][$j]['login_id'];
                    $top['loss'][$j]['amt'] = $tem;
                    $top['loss'][$j]['login_id']= $user1;
                }
            }
        }
        $size = sizeof($top['loss']);$data['loss']=[];
        for($i=$size-1;$i>$size-6;$i--){
          if($i<0){break;}
          array_push($data['loss'], array("login_id" =>$top['loss'][$i]['login_id'],'amt'=>round($top['loss'][$i]['amt'],2))); 
        }
        $data['user'] = function($id){
           $regis1 = $this->supportmodel->select_rows('registration','first,last,username','ASC',array('id'=> $id));
           if($regis1){ $regis =$regis1[0];
           return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; }
           else{ return 'NA';}
        };
        
        $cn= $this->supportmodel->inner_join_sum('b2b_memo_billing','b2b_billing','b2b_memo_billing.amount','b2b_billing.id=b2b_memo_billing.invoice_no',"b2b_memo_billing.method like '%Credit Note%' and b2b_memo_billing.notes like '%Weight Settlement%' ".$coni); 
        $dn= $this->supportmodel->inner_join_sum('debit_note','b2b_billing','debit_note.amount','b2b_billing.id=debit_note.invoice_no',"debit_note.slab='B2B' ".$coni); 
        
        $data['cn'] = $cn;
        $data['dn'] = $dn;
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $data['partner'] = $this->supportmodel->select_rows('b2b-partner','title','ASC',' title NOT Like "%Startup%" and title NOT Like "%Small%" and title NOT Like "%Enterprise%"');  
         $data['condition'] = $condition;
        $this->load->view('admin/profit_b2b',$data);
        $this->load->view('admin/footer');
    }
   
    public function b2c($count=0){  
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'B2C P&L']);
        $config = array();
        $config["base_url"] = base_url()."admin/profit/b2c";   
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
            $this->session->set_userdata('apply','apply');
            $condition = " 1=1"; $coni='';
            //-----login --------///
            if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
            else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";  $coni.= " and b2c_billing.login_id='".$login_id."'"; }
            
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
                $coni.= " and b2c_billing.awb like '%".$lrn."%'";
            }
            else {$this->session->unset_userdata('lrn');}            
            ///----------- month-------///
            if(!empty($this->input->post('month'))){ $month = $this->input->post('month'); $this->session->set_userdata('month',$month);}
            else { $month = $this->session->userdata('month');}  
            if(!empty($month) && $month != 'All'){$condition.= " and month='".$month."'";  $coni.= " and b2c_billing.end_date like '%".$month."%'";}
             
            ///----------- panel-------///
            if(!empty($this->input->post('panel'))){ $panel = $this->input->post('panel'); $this->session->set_userdata('panel',$panel);}
            else { $panel = $this->session->userdata('panel');}  
            if(!empty($panel) && $panel != 'All'){  $condition.= " and panel='".$panel."'"; $coni="0";}          
        }
        else { 
            $month = date('Y-m',strtotime('-1 months'));           
            $condition= "month='".$month."'";
            $coni= " and b2c_billing.end_date like '%".$month."%'";
             $this->session->set_userdata('month',$month);
            $this->session->unset_userdata('panel');
            $this->session->unset_userdata('lrn');
            $this->session->unset_userdata('login_id');
        }
       
        $config["total_rows"] = $this->supportmodel->getRows('profit_b2c',$condition);
        $config["per_page"] = 20;
        $config["uri_segment"] = 4; 
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['arr'] = $this->supportmodel->show_limit('profit_b2c',$config["per_page"], $page,'DESC',$condition);   
       
        $data['amt'] = $this->supportmodel->invoice('profit_b2c','amt',$condition);
        $data['tamt'] = $this->supportmodel->invoice('profit_b2c','tamt',$condition);
        $ord = $this->supportmodel->distinct_rows('profit_b2c','login_id','DESC',$condition);  

        $top['profit']= []; 
        $top['loss']= []; 
        foreach($ord as $ord){
           $tamt = $this->supportmodel->invoice('profit_b2c','tamt',$condition." and login_id='".$ord->login_id."'");
           $amt = $this->supportmodel->invoice('profit_b2c','amt',$condition." and login_id='".$ord->login_id."'");
           $loss = $tamt-$amt;
           if($loss>0){  array_push($top['profit'], array("login_id" =>$ord->login_id,'amt'=>round($loss,2)));  }
           else {$loss1= str_replace('-','',$loss);array_push($top['loss'], array("login_id" =>$ord->login_id,'amt'=>round($loss1,2))); }
        }
        ///-------------------profit----------------------///
        $array_size = count($top['profit']);
        for($i = 0; $i < $array_size; $i ++) {
            for($j = 0; $j < $array_size; $j ++) { 
                if($top['profit'][$i]['amt'] <  $top['profit'][$j]['amt']) {
                    $tem = $top['profit'][$i]['amt'];
                    $user1 = $top['profit'][$i]['login_id'];
                    $top['profit'][$i]['amt'] = $top['profit'][$j]['amt'];
                    $top['profit'][$i]['login_id'] = $top['profit'][$j]['login_id'];
                    $top['profit'][$j]['amt'] = $tem;
                    $top['profit'][$j]['login_id']= $user1;
                }
            }
        }
        $size = sizeof($top['profit']);$data['profit']=[];
        for($i=$size-1;$i>$size-6;$i--){
          if($i<0){break;}
          array_push($data['profit'], array("login_id" =>$top['profit'][$i]['login_id'],'amt'=>round($top['profit'][$i]['amt'],2))); 
        }
      ///-------------------loss----------------------///
        $array_size = count($top['loss']);
        for($i = 0; $i < $array_size; $i ++) {
            for($j = 0; $j < $array_size; $j ++) { 
                if($top['loss'][$i]['amt'] <  $top['loss'][$j]['amt']) {
                    $tem = $top['loss'][$i]['amt'];
                    $user1 = $top['loss'][$i]['login_id'];
                    $top['loss'][$i]['amt'] = $top['loss'][$j]['amt'];
                    $top['loss'][$i]['login_id'] = $top['loss'][$j]['login_id'];
                    $top['loss'][$j]['amt'] = $tem;
                    $top['loss'][$j]['login_id']= $user1;
                }
            }
        }
        $size = sizeof($top['loss']);$data['loss']=[];
        for($i=$size-1;$i>$size-6;$i--){
          if($i<0){break;}
          array_push($data['loss'], array("login_id" =>$top['loss'][$i]['login_id'],'amt'=>round($top['loss'][$i]['amt'],2))); 
        }
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','first,last,username',$id);
           if($regis){ return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; }
           else{ return 'NA';}
        };
        $data['ship'] = function($id){
           $regis = $this->supportmodel->find_col('partner','partner', $id);
           return $regis->partner; 
        };
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $data['partner'] = $this->supportmodel->select_rows('partner','partner,id','ASC');  
        
        $cn= $this->supportmodel->inner_join_sum('b2c_memo_billing','b2c_billing','b2c_memo_billing.amount','b2c_billing.id=b2c_memo_billing.invoice_no',"b2c_memo_billing.method like '%Credit Note%' and b2c_memo_billing.notes like '%Weight Settlement%'".$coni); 
        $dn= $this->supportmodel->inner_join_sum('debit_note','b2c_billing','debit_note.amount','b2c_billing.id=debit_note.invoice_no',"debit_note.slab='B2C' ".$coni); 
        
        $data['cn'] = $cn;
        $data['dn'] = $dn;
        $data['condition'] = $condition;
        $this->load->view('admin/profit_b2c',$data);
        $this->load->view('admin/footer');
    }
    
    public function add(){
       $this->load->view('admin/header',['page_title'=>'Import Billing File']);
       $this->load->view('admin/import_profit');
       $this->load->view('admin/footer');
    } 
    public function import_list() {     
         $key['order'] = [];
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount  = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $post['month'] = $this->input->post('month');
               
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $post['lrnum'] = $row[0];                    
                    $num = $this->supportmodel->getRows('profit',array('lrnum'=>$post['lrnum']));
                    if($num==0){  
                       $post['weight'] = $row[1];
                       $post['amt'] = $row[2]; 
                       $order = $this->supportmodel->search_col('order_waybills','cweight,lastpay,panel,login_id,awb_status,lrnum',array('lrnum'=>$post['lrnum']));
                       if($order){
                           $wnum=   $this->supportmodel->getRows('weight_recon',"awb like '%".$order->lrnum."%'"); 
                           if($wnum>0){
                               $wdata =   $this->supportmodel->search_col('weight_recon','charged_weight,amount',"awb like '%".$order->lrnum."%'");
                               $charged_weight = $wdata->charged_weight;
                               $amt = $wdata->amount;
                           }
                           else {
                              $charged_weight = $order->cweight;
                              $amt = $order->lastpay; 
                           }
                         if($order->awb_status=='RTO'){$aa=2*$amt;}else {$aa=$amt;}
                           $post['tweight'] = $charged_weight;
                           $post['tamt'] = $aa; 
                           $post['panel'] = $order->panel;
                           $post['login_id'] = $order->login_id;
                           $ins = $this->supportmodel->insert('profit',$post);
                           if($ins){ $insertCount++;}
                           else { array_push($key['order'], array("lr" =>$post['lrnum'],'reason'=>"NotI nserted"));  } 
                       }
                       else{   array_push($key['order'], array("lr" =>$post['lrnum'],'reason'=>"Not exist LR"));}
                        
                    }   
                    else {
                        array_push($key['order'], array("lr" =>$post['lrnum'],'reason'=>"Already Inserted"));  }                  
                    $notAddCount = ($rowCount - $insertCount);                       
                    $successMsg = 'File imported successfully. Total Rows ('.$rowCount.') | Listed ('.$insertCount.') | Non Listed ('.$notAddCount.')';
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
         $this->load->view('admin/header',['page_title'=>'Billing List']);
         $this->load->view('admin/import_profit',$key);
         $this->load->view('admin/footer');
    } 
    
    public function import_b2c() {     
        $key['order'] = [];
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
           $insertCount  = $rowCount = $notAddCount = 0; 
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
               $file = $_FILES['file']['tmp_name'];
               $handle = fopen($file, "r");  
               $post['month'] = $this->input->post('month');               
                while(($row = fgetcsv($handle, 1000, ",")) !== false){
                  if($rowCount<>0 && !empty($row)){ 
                    $post['awb'] = $row[0];                    
                    $num = $this->supportmodel->getRows('profit_b2c',array('awb'=>$post['awb']));
                    if($num==0){
                       $post['amt'] = round($row[1],2); 
                       $order = $this->supportmodel->search_col('b2c_waybills','lastpay,ship_with,login_id',array('waybill'=>$post['awb']));
                       if($order){
                           $post['tamt'] = round($order->lastpay,2);
                           $post['panel'] = $order->ship_with;
                           $post['login_id'] = $order->login_id;
                           $ins = $this->supportmodel->insert('profit_b2c',$post);
                           if($ins){ $insertCount++;}
                           else { array_push($key['order'], array("lr" =>$post['awb'],"reason"=>"Not Inserted"));  }   
                       }
                       else {
                           array_push($key['order'], array("lr" =>$post['awb'],"reason"=>"Not exist"));
                       }
                      
                    }   
                    else {
                        $b2c = $this->supportmodel->search('profit_b2c',array('awb'=>$post['awb']));
                        if($b2c->month!=$post['month']){
                            $amt= $b2c->amt + $row[1];
                            $update = $this->supportmodel->update_condition('profit_b2c',array('amt'=>round($amt,2)), array('awb'=>$post['awb']));
                            array_push($key['order'], array("lr" =>$post['awb'],"reason"=>"Updated ".$b2c->month));
                        }
                        else{ array_push($key['order'], array("lr" =>$post['awb'],"reason"=>"Dublicate in same sheet"));}
                    }                  
                    $notAddCount = ($rowCount - $insertCount);                       
                    $successMsg = 'File imported successfully. Total Rows ('.$rowCount.') | Listed ('.$insertCount.') | Non Listed ('.$notAddCount.')';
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
         $this->load->view('admin/header',['page_title'=>'Billing List']);
         $this->load->view('admin/import_profit',$key);
         $this->load->view('admin/footer');
     } 
     
     public function report_b2c(){ 
      if(!empty($this->input->post('con'))){ $condition= $this->input->post('con');}
      else {$condition='1=1';}   
        $csvData[] =array("User ID", "User Name","Party Name","AWB NO.","Shipping Panel", "Shipping Partner","Service Type","Supplier Amount","Panel Amount","Gross Profit","Billing Month");

       $key  =   $this->supportmodel->select_rows('profit_b2c','*','DESC',$condition); 
      foreach ($key as $key){
       if(!empty($key->panel)){
         $p = $this->supportmodel->find_col('registration','username,first,last,company',$key->login_id);
         $ship = $this->supportmodel->find_col('partner','partner,client',$key->panel);
         $uname=$p->first.' '.$p->last;
         $gm= $key->tamt-$key->amt;
         $part=explode(' ',$ship->partner)[0];
         if($part=='Shree'){$part='Shree Maruti';} else if($part=='India'){$part='India Post';} else if(strpos($ship->client, 'Intargos')!==false){$part='Intargos';}
         $csvData[]=array($p->username, $uname, $p->company,$key->awb,$ship->partner,$part,'B2C', round($key->amt,2),round($key->tamt,2),round($gm,2),  date('M Y',strtotime($key->month)));
       }
      }
        $this->csv_new($csvData,'b2c_pl');    
   } 
    public function report_b2b(){
      if(!empty($this->input->post('con'))){ $condition= $this->input->post('con');}
      else {$condition='1=1';}   
        $csvData[] =array("User ID", "User Name","Party Name","LR NO.", "Shipping Panel","Shipping Partner","Service Type","Supplier Weight","Panel Weight","Supplier Amount","Panel Amount","Gross Profit","Billing Month");

       $key  =   $this->supportmodel->select_rows('profit','*','DESC',$condition); 
      foreach ($key as $key){
          if(!empty($key->panel)){
        $p = $this->supportmodel->find_col('registration','username,first,last,company',$key->login_id);
        $uname=$p->first.' '.$p->last;
        $gm= $key->tamt-$key->amt;
        $part=explode(' ',$key->panel)[0];
        $csvData[]=array($p->username, $uname, $p->company,$key->lrnum,$key->panel,$part,'B2B', round($key->weight,2),round($key->tweight,2), round($key->amt,2),round($key->tamt,2),round($gm,2),  date('M Y',strtotime($key->month)));
       } 
      }
        $this->csv_new($csvData,'b2b_p&l');    
    } 
   
}   
 