<?php include("Secure.php");
class Remittance extends Secure{
    function __construct() {
        parent::__construct(); 
      }
    public function index($count=0){    
        if($this->user->cpin && empty($this->session->userdata('rpin'))){ return redirect('remittance/cpin/index');}
        $this->upper('COD Remittance'); 
        if($count==='all'){ $count=0; $this->session->unset_userdata('date');} 
        $condition = "status='Processed' and login_id='".$this->session->userdata('login_id')."'";
        
        if(!empty($this->input->post('awb'))){$condition.= " and waybill like '%".$this->input->post('awb')."%'";  } 
        
        if(!empty($this->input->post('date'))){ $date = $this->input->post('date'); $this->session->set_userdata('date',$date);}
        else { $date = $this->session->userdata('date');} 
        
        if(!empty($date) && $date!='All'){
           if($date=='Today'){ $order_date = date('Y-m-d'); $condition.= " and due_date like '%".$order_date."%'";  }
           else if($date=='Yesterday'){ $order_date = date('Y-m-d',strtotime("-1 days")); $condition.= " and due_date like '%".$order_date."%'";  } 
           else if($date=='7 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days")); $order_date2 = date('Y-m-d',strtotime("-7 days"));  $condition.= " and due_date between  '".$order_date2."' and '".$order_date1."'";  }  
           else if($date=='30 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days"));  $order_date2 = date('Y-m-d',strtotime("-30 days"));  $condition.= " and due_date between  '".$order_date2."' and '".$order_date1."'";  } 
           else if($date=='This Month'){  $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';    $order_date2 = date('Y').'-'.$m.'-31';    $condition.= " and due_date between  '".$order_date1."' and '".$order_date2."'";  }  
           else if($date=='Last Month'){ $order_date1 = date('Y-m-d', strtotime('first day of last month'));  $order_date2 = date('Y-m-d', strtotime('last day of last month'));   $condition.= " and due_date between  '".$order_date1."' and '".$order_date2."'";  }       
           else { $order_date1 = $this->input->post('date1');  $order_date2 = $this->input->post('date2');  $condition.= " and due_date between  '".$order_date1."' and '".$order_date2."'";  $this->session->set_userdata('date1',$order_date1); $this->session->set_userdata('date2',$order_date2);   } 
        }
       
        $config = array();
        $config["base_url"] = base_url() . "remittance/index";
        $config["total_rows"] = $this->supportmodel->getRows('remittance',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
        
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $key["count"] = $count;
        $key["links"] = $this->pagination->create_links();
        $key['remittance'] = $this->supportmodel->show_limit_col('remittance','prefix,rnumber,amount,id,due_date,status,transaction,charges',$config["per_page"], $page,'DESC',$condition);
        $key["pro"] = $this->supportmodel->getRows('remittance',array('login_id'=>$this->session->userdata('login_id'),'status'=>'Processing'));  
        $key['amount'] = $this->supportmodel->invoice('remittance','amount',$condition);
        $key['remitted'] = $this->supportmodel->invoice('remittance','amount',$condition." and transaction!=''");
        $key['charges'] = $this->supportmodel->invoice('remittance','charges',$condition);
        $key['condition'] = $condition;
        $this->load->view('cod_remittance',$key);     
        $this->load->view('footer');    
    }
    
    public function cod_processing($count=0){        
        $this->upper('Processing COD Remittance');   
        $condition = "status='Processing' and login_id='".$this->session->userdata('login_id')."'";
        $config = array();
        $config["base_url"] = base_url() . "remittance/cod_processing";
        $config["total_rows"] = $this->supportmodel->getRows('remittance',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
        
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $key["count"] = $count;
        $key["links"] = $this->pagination->create_links();
        $key['remittance'] = $this->supportmodel->show_limit_col('remittance','prefix,rnumber,amount,id,due_date,status,transaction',$config["per_page"], $page,'DESC',$condition);
        $key['amount'] = $this->supportmodel->invoice('remittance','amount',$condition);
        $key['condition'] = $condition;   
        $this->load->view('cod_processing',$key);     
        $this->load->view('footer');    
    }
     
    public function cod_upcoming(){        
        $this->upper('Upcoming COD Remittance');   
        $start = date('Y-m-d',strtotime("-30 days"));  $end = date('Y-m-d',strtotime("-1 days"));
        $start_date = date('d-m-Y',strtotime($start));     $end_date = date('d-m-Y',strtotime($end)); 
        $key['order'] = [];
        $condition= "login_id=".$this->session->userdata('login_id')." and status='Delivered' and payment_mode='COD' and topay!='Yes' and ftopay!='Yes' and  STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')";  
        $b2c = $this->supportmodel->select_rows('b2c_waybills','waybill,id,date,cod_amount,statusDate','Asc',$condition);
        $total=0;
        foreach ($b2c as $b2c){ 
           $dnum=   $this->supportmodel->getRows('remittance',"waybill like '%".$b2c->waybill."%'"); 
           $cnum=   $this->supportmodel->getRows('cheque',"waybill like '%".$b2c->waybill."%'"); 
           if($dnum==0 && $cnum==0){
               $item = array("date" => date('d M, Y',strtotime($b2c->date)), "waybill" => $b2c->waybill, "id" => $b2c->id, "ddate" => date('d M, Y',strtotime($b2c->statusDate)),"page" => 'orderb2c', "amount" => $b2c->cod_amount);
               array_push($key['order'], $item); 
               $total = $total + $b2c->cod_amount;
           } 
        }
        $condition1= "login_id=".$this->session->userdata('login_id')." and awb_status='Delivered' and d_mode='CoD' and topay!='Yes' and ftopay!='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')";  
        $b2b = $this->supportmodel->select_rows('order_waybills','lrnum,date,id,statusDate,amount','Asc',$condition1);
        foreach ($b2b as $b2b){ 
           $dnum1 =   $this->supportmodel->getRows('remittance',"waybill like '%".$b2b->lrnum."%'"); 
           $cnum1 =   $this->supportmodel->getRows('cheque',"waybill like '%".$b2b->lrnum."%'"); 
           if($dnum1==0 && $cnum1==0){
             $item = array("date" => date('d M, Y',strtotime($b2b->date)), "waybill" => $b2b->lrnum, "id" => $b2b->id, "ddate" => date('d M, Y',strtotime($b2b->statusDate)),"page" => 'order', "amount" => $b2b->amount);
             array_push($key['order'], $item); 
              $total = $total + $b2b->amount;
           } 
        }
        $key["pro"] = $this->supportmodel->getRows('remittance',array('login_id'=>$this->session->userdata('login_id'),'status'=>'Processing'));  
        $key["total"] = $total;
        $this->load->view('cod_upcoming',$key);     
        $this->load->view('footer');    
    }
    
    public function info($id){        
        $this->upper('COD Remittance');   
        $key['remittance'] = $this->supportmodel->find('remittance',$id);
        $login_id= $key['remittance']->login_id;
        $waybill= explode(',',$key['remittance']->waybill);
        $key['order'] = [];
        foreach ($waybill as $b2c){
            $condition= "login_id=".$login_id." and status='Delivered' and payment_mode='COD' and topay!='Yes' and ftopay!='Yes' and waybill= '".$b2c."'";  
            $order = $this->supportmodel->search_col('b2c_waybills','waybill,id,status,cod_amount',$condition);
            if(!empty($order)){
                $item = array(
	            "waybill"    => $order->waybill,
 		    "id"    => $order->id,
                    "status"    => $order->status,
                    "mode"    => 'COD',
                    "page"    => 'orderb2c',
                    "amount"    => $order->cod_amount
 		);
               array_push($key['order'], $item);  
            }
        }
        foreach ($waybill as $waybill){
            $condition= "login_id=".$login_id." and awb_status='Delivered' and d_mode='CoD' and topay!='Yes' and ftopay!='Yes' and lrnum='".$waybill."'";  
            $order1 = $this->supportmodel->search_col('order_waybills','lrnum,id,awb_status,amount',$condition);
            if(!empty($order1)){
                $item = array(
	            "waybill"    => $order1->lrnum,
 		    "id"    => $order1->id,
                    "status"    => $order1->awb_status,
                    "mode"    => 'COD',
                    "page"    => 'order',
                    "amount"    => $order1->amount
 		);
               array_push($key['order'], $item);  
            }
        }
        $this->load->view('remittance_info',$key);     
        $this->load->view('footer');    
    }
    
    public function report($id){       
        $key['remittance'] = $this->supportmodel->find('remittance',$id);
        $waybill= explode(',',$key['remittance']->waybill);
        $login_id= $key['remittance']->login_id;
        $key['order'] = [];
        foreach ($waybill as $b2c){
            $condition= "login_id=".$login_id." and status='Delivered' and payment_mode='COD' and topay!='Yes' and ftopay!='Yes' and waybill= '".$b2c."'";  
            $order = $this->supportmodel->search_col('b2c_waybills','waybill,order_id,status,products_desc,cod_amount,city,pin',$condition);
            if(!empty($order)){
                $item = array(
	            "waybill"    => $order->waybill,
 		    "order_id"    => $order->order_id,
                    "status"    => $order->status,
                    "mode"    => 'COD',
                    "description"    => $order->products_desc,
                    "amount"    => $order->cod_amount,
                    "city"    => $order->city,
                    "pin"    => $order->pin
 		);
               array_push($key['order'], $item);  
            }
        }            
        foreach ($waybill as $waybill){
            $condition= "login_id=".$login_id." and awb_status='Delivered' and d_mode='CoD' and topay!='Yes' and ftopay!='Yes' and lrnum='".$waybill."'";  
            $order1 = $this->supportmodel->search_col('order_waybills','lrnum,order_id,awb_status,description,amount,customer_id',$condition);
            if(!empty($order1)){
              $address = $this->b2b_address($order1->customer_id);
              $item = array(
	        "waybill"    => $order1->lrnum,
 		"order_id"    => $order1->order_id,
                "status"    => $order1->awb_status,
                "mode"    => 'COD',
                "description"    => $order1->description,
                "amount"    => $order1->amount,
                "city"    => $address->city,
                "pin"    => $address->pincode
              );
               array_push($key['order'], $item);  
            }
        }
        echo '<table class="table table-bordered" id="report">
                <tr>
                    <th>LR/Waybill</th>
                    <th>Order Id</th>
                    <th>Product</th>
                    <th>Payment Mode</th>
                    <th>Pincode</th>
                    <th>City</th>
                    <th>Status</th>
                    <th>COD Amount</th>
                   </tr>';
         foreach ($key['order'] as $order){
            echo '<tr>
                <td>'.$order['waybill'].'</td> 
                <td>'.str_replace(',',' ',$order['order_id']).'</td>
                <td>'.str_replace(',',' ',$order['description']).'</td>
                <td>'.$order['mode'].'</td>
                <td>'.$order['pin'].'</td>
                <td>'.$order['city'].'</td>
                <td>'.$order['status'].'</td>
                <td>'.$order['amount'].'</td>
                
            </tr>';
        }
        echo '</table>'; 
        $this->csv();       
    }  
    
    ///////////------ franchise remittance---------///////////
    public function franchise($count=0){      
          if($this->user->cpin && empty($this->session->userdata('rpin'))){ return redirect('remittance/cpin/index');}
        $this->upper('Franchise Remittance');  
        if($count==='all'){ $count=0; $this->session->unset_userdata('date');} 
        $condition = "status='Processed' and login_id='".$this->session->userdata('login_id')."'";
        if(!empty($this->input->post('awb'))){$condition.= " and waybill like '%".$this->input->post('awb')."%'";  } 
        if(!empty($this->input->post('date'))){ $date = $this->input->post('date'); $this->session->set_userdata('date',$date);}
        else { $date = $this->session->userdata('date');} 
        if(!empty($date) && $date!='All'){
           if($date=='Today'){ $order_date = date('Y-m-d'); $condition.= " and due_date like '%".$order_date."%'";  }
           else if($date=='Yesterday'){ $order_date = date('Y-m-d',strtotime("-1 days")); $condition.= " and due_date like '%".$order_date."%'";  } 
           else if($date=='7 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days")); $order_date2 = date('Y-m-d',strtotime("-7 days"));  $condition.= " and due_date between  '".$order_date2."' and '".$order_date1."'";  }  
           else if($date=='30 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days"));  $order_date2 = date('Y-m-d',strtotime("-30 days"));  $condition.= " and due_date between  '".$order_date2."' and '".$order_date1."'";  } 
           else if($date=='This Month'){  $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';    $order_date2 = date('Y').'-'.$m.'-31';    $condition.= " and due_date between  '".$order_date1."' and '".$order_date2."'";  }  
           else if($date=='Last Month'){ $order_date1 = date('Y-m-d', strtotime('first day of last month'));     $order_date2 = date('Y-m-d', strtotime('last day of last month'));   $condition.= " and due_date between  '".$order_date1."' and '".$order_date2."'";  }       
           else { $order_date1 = $this->input->post('date1');  $order_date2 = $this->input->post('date2');  $condition.= " and due_date between  '".$order_date1."' and '".$order_date2."'";  $this->session->set_userdata('date1',$order_date1); $this->session->set_userdata('date2',$order_date2);   } 
        }
        
        $config = array();
        $config["base_url"] = base_url() . "remittance/franchise";
        $config["total_rows"] = $this->supportmodel->getRows('remittance_franchise',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
        
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $key["count"] = $count;
        $key["links"] = $this->pagination->create_links();
        $key['remittance'] = $this->supportmodel->show_limit_col('remittance_franchise','prefix,rnumber,amount,id,due_date,status,transaction,charges',$config["per_page"], $page,'DESC',$condition);
        $key["pro"] = $this->supportmodel->getRows('remittance_franchise',array('login_id'=>$this->session->userdata('login_id'),'status'=>'Processing'));   
        $key['amount'] = $this->supportmodel->invoice('remittance_franchise','amount',$condition);
        $key['charges'] = $this->supportmodel->invoice('remittance_franchise','charges',$condition);
        $key['remitted'] = $this->supportmodel->invoice('remittance_franchise','amount',$condition." and transaction!=''");
        $key['condition'] = $condition;   
        $this->load->view('franchise_remittance',$key);     
        $this->load->view('footer');    
    }
    
    public function franchise_processing($count=0){        
        $this->upper('Processing Franchise Remittance');   
        $condition = "status='Processing' and login_id='".$this->session->userdata('login_id')."'";
        
        $config = array();
        $config["base_url"] = base_url() . "remittance/franchise_processing";
        $config["total_rows"] = $this->supportmodel->getRows('remittance_franchise',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
        
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $key["count"] = $count;
        $key["links"] = $this->pagination->create_links();
        $key['remittance'] = $this->supportmodel->show_limit_col('remittance_franchise','prefix,rnumber,amount,id,due_date,status,transaction',$config["per_page"], $page,'DESC',$condition);
         $key['amount'] = $this->supportmodel->invoice('remittance_franchise','amount',$condition);
        $key['condition'] = $condition;  
        $this->load->view('franchise_processing',$key);     
        $this->load->view('footer');    
    }
     
    public function franchise_upcoming(){        
        $this->upper('Upcoming Franchise Remittance');   
        $start = date('Y-m-d',strtotime("-30 days")); $end = date('Y-m-d',strtotime("-2 days"));
        $start_date = date('d-m-Y',strtotime($start));$end_date = date('d-m-Y',strtotime($end)); 
        $key['order'] = [];
        $condition= "login_id=".$this->session->userdata('login_id')." and status='Delivered' and payment_mode='COD' and  ftopay='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')";  
        $b2c = $this->supportmodel->select_rows('b2c_waybills','waybill,date,id,statusDate,profit','Asc',$condition);
        $total=0;
        foreach ($b2c as $b2c){ 
            $dnum = $this->supportmodel->getRows('remittance_franchise',"waybill like '%".$b2c->waybill."%'"); 
            $cnum = $this->supportmodel->getRows('cheque',"waybill like '%".$b2c->waybill."%'"); 
            if($dnum==0 && $cnum==0){
              $item = array("date" => date('d M, Y',strtotime($b2c->date)), "waybill" => $b2c->waybill, "id" => $b2c->id, "ddate" =>  date('d M, Y',strtotime($b2c->statusDate)),"page" => 'orderb2c', "amount" => $b2c->profit);
              array_push($key['order'], $item); 
              $total = $total + $b2c->profit;
            } 
        }
        $condition1= "login_id=".$this->session->userdata('login_id')." and awb_status='Delivered' and d_mode='CoD' and ftopay='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')";  
        $b2b = $this->supportmodel->select_rows('order_waybills','lrnum,date,id,statusDate,profit','Asc',$condition1);
        foreach ($b2b as $b2b){ 
            $dnum1 = $this->supportmodel->getRows('remittance_franchise',"waybill like '%".$b2b->lrnum."%'"); 
            $cnum1 = $this->supportmodel->getRows('cheque',"waybill like '%".$b2b->lrnum."%'"); 
            if($dnum1==0 && $cnum1==0){
                $item = array("date" => date('d M, Y',strtotime($b2b->date)), "waybill" => $b2b->lrnum, "id" => $b2b->id, "ddate" => date('d M, Y',strtotime($b2b->statusDate)),"page" => 'order', "amount" => trim($b2b->profit));
                array_push($key['order'], $item); 
                $total = $total + trim($b2b->profit);
            }  
        }
        $key["pro"] = $this->supportmodel->getRows('remittance_franchise',array('login_id'=>$this->session->userdata('login_id'),'status'=>'Processing'));   
        $key['total'] = $total;
        $this->load->view('franchise_upcoming',$key);     
        $this->load->view('footer');    
    }
    
    public function fshow($id){        
        $this->upper('Franchise Remittance');   
        $key['remittance'] = $this->supportmodel->find('remittance_franchise',$id);
        $login_id= $key['remittance']->login_id;
        $waybill= explode(',',$key['remittance']->waybill); 
         
        $key['order'] = [];
        foreach ($waybill as $b2c){
            $condition= "login_id=".$login_id." and status='Delivered' and payment_mode='COD' and ftopay='Yes' and waybill='".$b2c."'";  
            $order = $this->supportmodel->search_col('b2c_waybills','waybill,id,status,profit',$condition);
            if(!empty($order)){ 
                $item = array(
	            "waybill"    => $order->waybill,
 		    "id"    => $order->id,
                    "status"    => $order->status,
                    "page"    => 'orderb2c',
                    "amount"    => $order->profit
 		);
               array_push($key['order'], $item);  
            } 
        }
        foreach ($waybill as $waybill){
            $condition= "login_id=".$login_id." and awb_status='Delivered' and d_mode='CoD' and  ftopay='Yes' and lrnum='".$waybill."'";  
            $order = $this->supportmodel->search_col('order_waybills','lrnum,id,awb_status,profit',$condition);
            if(!empty($order)){ 
                $item = array(
		    "waybill"    => $order->lrnum,
 		    "id"    => $order->id,
                    "status"    => $order->awb_status,
                    "page"    => 'order',
                    "amount"    => $order->profit
 		);
               array_push($key['order'], $item);  
            }
        }           
        $this->load->view('remittance_info_franchise',$key);     
        $this->load->view('footer');    
    }
    
    public function report_franchise($id){
        $key['remittance'] = $this->supportmodel->find('remittance_franchise',$id);
        $login_id= $key['remittance']->login_id;
        $waybill= explode(',',$key['remittance']->waybill);
        
        $key['order'] = [];
        foreach ($waybill as $b2c){
            $condition= "login_id=".$login_id." and status='Delivered' and payment_mode='COD' and ftopay='Yes' and waybill='".$b2c."'";  
            $order = $this->supportmodel->search_col('b2c_waybills','waybill,order_id,status,products_desc,profit,city,pin',$condition);
            if(!empty($order)){
                $item = array(
		    "waybill"    => $order->waybill,
 		    "order_id"    => $order->order_id,
                    "status"    => $order->status,
                    "description"    => $order->products_desc,
                    "amount"    => $order->profit,
                    "city"    => $order->city,
                    "pin"    => $order->pin
 		);
               array_push($key['order'], $item);  
            }
        }
        foreach ($waybill as $waybill){
            $condition1= "login_id=".$login_id." and awb_status='Delivered' and d_mode='CoD' and ftopay='Yes' and lrnum='".$waybill."'";  
            $order = $this->supportmodel->search_col('order_waybills','lrnum,order_id,awb_status,description,profit,customer_id',$condition1);
            $address = $this->b2b_address($order->customer_id);
            if(!empty($order)){  
                $item = array(
		    "waybill"    => $order->lrnum,
 		    "order_id"    => $order->order_id,
                    "status"    => $order->awb_status,
                    "description"    => $order->description,
                    "amount"    => $order->profit,
                    "city"    => $address->city,
                    "pin"    => $address->pincode
  		);
               array_push($key['order'], $item);  
            }
        }         
        echo '<table class="table table-bordered" id="report"> <tr>
                <th>LR/Waybill NO.</th> <th>Order Id</th>
                <th>Description</th>
                <th>Payment Mode</th>
                <th>Pincode</th>
                <th>City</th>
                <th>Status</th>
                <th>Profit Amount</th>
                 </tr>';
        foreach ($key['order'] as $order){
        echo '<tr>
                <td>'.$order['waybill'].'</td> 
                <td>'.$order['order_id'].'</td>    
                <td>'.$order['description'].'</td>
                <td> Franchise ToPay</td>
                <td>'.$order['pin'].'</td>
                <td>'.$order['city'].'</td>
                <td>'.$order['status'].'</td>
                <td>'.$order['amount'].'</td>
            </tr>  ';
        }
        echo '</table>';
        $this->csv();       
    } 
    public function cpin($method){
        $this->upper('Remittance Pin');
        $this->load->view('verify_pin', compact('method'));  
        $this->load->view('footer');          
    }
    public function verify_pin(){
        $pin = $this->input->post('pin');
        $method = $this->input->post('method'); 
        if($pin==$this->user->cpin){
            $this->session->set_userdata('rpin',$pin);    
            return redirect("remittance/{$method}/all");
        }
        else { 
            $this->session->set_flashdata('error','Wrong Pin');
            $this->session->set_flashdata('error_class','alert-danger');
            return $this->cpin($method);
        }        
    }
    public function export_report(){
        $condition = $this->input->post('condition');
        $table = $this->input->post('table');
        $data = $this->supportmodel->select_rows($table,'prefix,rnumber,due_date,amount,status,transaction,charges','Desc',$condition);      
                
        echo '<table class="table table-bordered" id="report"> <tr>
                <th>Number</th> 
                <th>Settlement Date</th>
                <th>Estimated Amount </th>
                <th>Charges Amount (Inclusive GST) </th>
                <th>Payable Amount </th>
                <th>Status</th> 
                <th>Transaction ID</th>
                 </tr>';
        foreach ($data as $data){
        echo '<tr>
                <td>'.$data->prefix.$data->rnumber.'</td> 
                <td>'.date('d-M-Y', strtotime("+1 days $data->due_date")).'</td>    
                <td>'.round($data->amount,2).'</td>
                <td>'.round($data->charges,2).'</td>
                 <td>'.round($data->amount-$data->charges,2).'</td>     
                 <td>'.$data->status.'</td>
                <td>'.$data->transaction.'</td>
            </tr>  ';
        }
        echo '</table>';
        $this->csv($table);       
    } 
    
      public function upcoming_report(){        
        $type = $this->input->post('type');
        $start = date('Y-m-d',strtotime("-30 days"));  $end = date('Y-m-d',strtotime("-1 days"));
        $start_date = date('d-m-Y',strtotime($start));  $end_date = date('d-m-Y',strtotime($end)); 
        if($type=='cod'){
            $cod_amount='cod_amount'; $amount = 'amount';
            $condition= "login_id=".$this->session->userdata('login_id')." and status='Delivered' and payment_mode='COD' and topay!='Yes' and ftopay!='Yes' and statusDate between  '".$start."' and '".$end."'";  
            $condition1= "login_id=".$this->session->userdata('login_id')." and awb_status='Delivered' and d_mode='CoD' and topay!='Yes' and ftopay!='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')";  
            $table='remittance';            
        }
        else {
            $cod_amount=$amount='profit';
            $condition= "login_id=".$this->session->userdata('login_id')." and status='Delivered' and payment_mode='COD' and ftopay='Yes' and statusDate between  '".$start."' and '".$end."'";  
            $condition1= "login_id=".$this->session->userdata('login_id')." and awb_status='Delivered' and d_mode='CoD' and ftopay='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')";  
            $table='remittance_franchise';            
        }       
        $key['order'] = [];
        $b2c = $this->supportmodel->select_rows('b2c_waybills','waybill,profit,date,cod_amount,statusDate','Asc',$condition);
         foreach ($b2c as $b2c){ 
           $dnum=   $this->supportmodel->getRows($table,"waybill like '%".$b2c->waybill."%'"); 
           $cnum=   $this->supportmodel->getRows('cheque',"waybill like '%".$b2c->waybill."%'"); 
           if($dnum==0 && $cnum==0){
               $item = array("date" => date('d-M-Y',strtotime($b2c->date)), "waybill" => $b2c->waybill, "ddate" => date('d-M-Y',strtotime($b2c->statusDate)), "amount" => $b2c->$cod_amount);
               array_push($key['order'], $item); 
            } 
        }
        $b2b = $this->supportmodel->select_rows('order_waybills','lrnum,date,profit,statusDate,amount','Asc',$condition1);
        foreach ($b2b as $b2b){ 
           $dnum1 =   $this->supportmodel->getRows($table,"waybill like '%".$b2b->lrnum."%'"); 
           $cnum1 =   $this->supportmodel->getRows('cheque',"waybill like '%".$b2b->lrnum."%'"); 
           if($dnum1==0 && $cnum1==0){
             $item = array("date" => date('d-M-Y',strtotime($b2b->date)), "waybill" => $b2b->lrnum, "ddate" => date('d-M-Y',strtotime($b2b->statusDate)), "amount" => $b2b->$amount);
             array_push($key['order'], $item); 
            } 
        }
          echo '<table class="table table-bordered" id="report"> <tr>
                 <th>LR/AWB No</th> 
                 <th>Manifested Date</th>
                 <th>Delivered Date</th> 
                 <th>Amount</th>
                 </tr>';
        foreach ($key['order'] as $key){
        echo '<tr>
                <td>'.$key['waybill'].'</td> 
                <td>'.$key['date'].'</td>    
                <td>'.$key['ddate'].'</td>
                 <td>'.$key['amount'].'</td>
            </tr>  ';
        }
        echo '</table>';
        $this->csv('upcoming_'.$type); 
    }
    
    public function early_cod(){
        $this->upper('Early COD');
        $d = $this->supportmodel->search_col('cod_request','plan',array('login_id'=>$this->session->userdata('login_id')));
        if($d){$key['plan']=$d->plan;}else { $key['plan']='';}

        $this->load->view('early_cod',$key);  
        $this->load->view('footer');          
    }
    public function cod_request() {
        $num = $this->supportmodel->getRows('cod_request',array('login_id'=>$this->session->userdata('login_id')));
        if($num>0){$this->supportmodel->delete_condition('cod_request',array('login_id'=>$this->session->userdata('login_id')));}
        $post['plan'] = $this->input->post('plan');
        $post['date'] = date('Y-m-d');
        $post['login_id'] = $this->session->userdata('login_id');
        $res = $this->supportmodel->insert('cod_request',$post);
        if($res){echo '<span style="color:green">Your Early COD request has been submitted successfully. We will update you on email once plan is activated in your account</span>';}
        else { echo '<span style="color:red">There is some technical issue. Try it sometime</span>';}
    }
    public function terms(){
        $this->upper('Terms & Condition');
        $this->load->view('cod_terms');  
        $this->load->view('footer');          
    }    
}
