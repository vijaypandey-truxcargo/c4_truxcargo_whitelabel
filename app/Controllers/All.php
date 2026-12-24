<?php include("Secure.php");
class All extends Secure{
    function __construct() {   parent::__construct(); }
       public function index($status='manifested',$count=0){ 
        $this->upper('Your Orders'); 
        if($this->user->status==0){   return redirect('dashboard/profile');}
        if($status=='manifested'){ $con="='Manifested'";  $this->job_process();}
        else if($status=='manifested'){ $con="='Manifested'";}
        else if($status=='transit'){ $con="In ('In Transit','Picked')";}
        else if($status=='dispatched'){ $con="IN ('Dispatched','Out For Delivery')";}
        else if($status=='pending'){ $con="IN ('Pending','Undelivered')";}
        else if($status=='delivered'){ $con="='Delivered'";}
        else if($status=='returned'){ $con="IN ('RTO','Returned')";}
        else if($status=='notpicked'){ $con="='Not Picked'";}
        else if($status=='lost'){ $con="='LOST'";}
        
        $condition = "login_id = '".$this->session->userdata('login_id')."' and status = 'Complete' and awb_status ".$con;
        $condition1 = "login_id = '".$this->session->userdata('login_id')."' and status ".$con;
        
        $arr = $this->search_con($this->input->post('payment'),$this->input->post('partner'),$this->input->post('awb'),$this->input->post('reset'));
        $condition.=$arr['condition'];
        $condition1.=$arr['condition1'];
                
        $b2b_total  = $this->supportmodel->getRows('order_waybills',$condition);
        $b2c_total  = $this->supportmodel->getRows('b2c_waybills',$condition1);
        if($b2b_total>$b2c_total){$total = $b2b_total;}else{$total = $b2c_total;}
        $data['total'] = $b2b_total + $b2c_total;
        if($b2b_total==0 || $b2c_total==0){$per=20;}else{$per=10;}
        $config = array();
        $config["base_url"] = base_url() . "all/index/".$status;
        $config["total_rows"] = $total;
        $config["per_page"] = $per;
        $config["uri_segment"] = 4;    
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['services'] = $this->supportmodel->show_condition('service','ASC',['status'=>1]);
        
        $data['b2b'] = $this->supportmodel->show_limit_col('order_waybills','lrnum,pickup,date,panel,id,order_id,d_mode,topay,ftopay,count,customer_id,statusLocation,remark,statusDate,pickupDate',$config["per_page"], $page,'DESC',$condition); 
        $data["b2c"] = $this->supportmodel->show_limit_col('b2c_waybills','id,pickup,waybill,order_id,quantity,date,topay,ftopay,payment_mode,state,pin,name,tracking_id,img_link,order_pk,ship_with,statusLocation,remark,pickupDate,statusDate,zone',$config["per_page"], $page,'DESC',$condition1); 
        $data['status']=$status;
        $data['customer']= function($id){
           $p = $this->supportmodel->find_col('address','name,state,pincode',$id);   
           return $p->name.'<br> '.$p->state.'-'.$p->pincode;
        };
        $data['print'] = function($lr){
           return $this->delhivery_label($lr);
        };
        $data['bluedart_print'] = function($lr){
           return $this->bluedart_labels($lr);
        }; 
         $data['day'] = function($partner_id,$zone){
            return    $this->supportmodel->search_col('zone','day',array('partner_id'=>$partner_id,'zone'=>$zone,'login_id'=>''))->day;  
        };
        $data['origin']= function($id){
           $p = $this->supportmodel->find_col('pickup','nickname,pincode,state',$id);
            return $p->nickname.'<br> '.$p->state.'-'.$p->pincode;
        };
        $this->load->view('all_manifest', $data);   
        $this->load->view('footer');   
    }    
  
    public function search_con($payment,$partner,$awb,$reset){
        $condition=$condition1='';
        if(!empty($reset)){ 
            $this->session->unset_userdata('payment');$this->session->unset_userdata('partner'); 
            $payment=$partner=$awb='';
        }
        ///-------------payment mode------------///
        if(!empty($payment)){ $this->session->set_userdata('payment',$payment); }
        else { $payment = $this->session->userdata('payment');}   
        if(!empty($payment) && $payment!='All'){
             if($payment=='To-Pay'){$condition.= " and topay='Yes'"; $condition1.= " and topay='Yes'";   }
             else if($payment=='Franchise-ToPay'){$condition.= " and ftopay='Yes'"; $condition1.= " and ftopay='Yes'";   }
             else { $condition.= " and d_mode like '%".$payment."%' and topay='' and ftopay=''"; $condition1.= " and payment_mode like '%".$payment."%' and topay='' and ftopay=''"; } 
        }
        else {$this->session->unset_userdata('payment'); }
        ///--------------- shipping partner----------------//
        if(!empty($partner)){ $this->session->set_userdata('partner',$partner);  }
        else { $partner = $this->session->userdata('partner');}   
         if(!empty($partner) && $partner!='All'){
                $condition.= " and service_id like '%".$partner."%'"; 
                $condition1.=" and status='3'";
        }
        // if(!empty($partner) && $partner!='All'){
        //     if($partner=='Delhivery B2B' || $partner=='Gati' || $partner=='Rivigo' || $partner=='Oxyzen' || $partner=='Smartr' || $partner=='DTDC B2B'  || $partner=='Ekart B2B' || $partner=='Bluedart'){
        //         if($partner=='Delhivery B2B'){$condition.= " and panel IN ('Delhivery Cargo','Delhivery Lite','Delhivery Dense')"; }
        //         else {$condition.= " and panel like '%".$partner."%'"; }
        //         $condition1.=" and status='3'";
        //     }
        //     else{
        //         $condition.=" and status='3'";
        //         if($partner=='Amazon'){$condition1.= " and ship_with IN (27,28,29)";   }
        //         else if($partner=='Ecom'){$condition1.= " and ship_with IN (33,38)";   }
        //         else if($partner=='Xpressbees'){$condition1.= " and ship_with IN (22,23,24,25)";   }
        //         else if($partner=='DTDC'){$condition1.= " and ship_with IN (31,32,39,40)";   }
        //         else if($partner=='Ekart'){$condition1.= " and ship_with IN (34,35,36,37)";   }
        //         else if($partner=='Shree Maruti'){$condition1.= " and ship_with IN (41)";   }
        //         else { $condition1.= " and ship_with IN (10,11,12,13,15,16,46)"; }
        //     }
        // }
        else {$this->session->unset_userdata('partner'); }
         
         ///-------------tracking id------------///
        if(!empty($awb)){  
            $condition.= " and (order_id like '%".$awb."%' or lrnum='".$awb."')";
            $condition1.= " and (order_id like '%".$awb."%' or waybill='".$awb."')";
        }
       return array('condition'=>$condition,'condition1'=>$condition1);
    }      

    public function documents($count=0){ 
        $this->upper('Manage Documents');       
        $condition = array('login_id'=> $this->session->userdata('login_id'));
        $data['total'] = $total = $this->supportmodel->getRows('documents',$condition);
        $per=10;
        $config = array();
        $config["base_url"] = base_url() . "all/documents";
        $config["total_rows"] = $total;
        $config["per_page"] = $per;
        $config["uri_segment"] = 3;
     
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        
        $data['b2b'] = $this->supportmodel->show_limit('documents',$per, $page,'DESC',$condition); 
        $data['order'] = $this->supportmodel->select_rows('order_waybills','lrnum','Desc',"login_id='".$this->session->userdata('login_id')."' and awb_status NOT IN ('Not Picked','Delivered','RTO','LOST')"); 
           
        $this->load->view('manage_documents', $data);   
        $this->load->view('footer');   
    }
    
    public function save_docs(){
         $post['lrnum']= $this->input->post('lrnum');
        $upload1='';  
        $config =['upload_path' => './uploads/docs', 'max_size'=>'200', 'allowed_types' => 'jpg|jpeg|png|pdf'];
        $this->load->library('upload', $config);  
        
        if(!empty($_FILES["doc"]["name"]) && !empty($post['lrnum'])){
          if(!empty($_FILES["doc"]["name"])){
            if($this->upload->do_upload('doc')){ $data = $this->upload->data();  $post['doc']=$data["file_name"];    }
            else {  $upload1.= 'Documents : '.$this->upload->display_errors();}
          } 
          if(empty($upload1)){
             $post['login_id'] = $this->session->userdata('login_id');
             $num = $this->supportmodel->getRows('documents',array('lrnum'=>$post['lrnum']));
             if($num==0){$this->supportmodel->insert('documents',$post); }
             else {$this->supportmodel->update_condition('documents',$post,array('lrnum'=>$post['lrnum'])); }
             $this->session->set_flashdata('error','Successfully Uploaded');         
             $this->session->set_flashdata('error_class','alert-success');
          }
          else{
            $this->session->set_flashdata('error',$upload1);         
            $this->session->set_flashdata('error_class','alert-danger');
          }  
        }
        else{
            $this->session->set_flashdata('error',"Enter LR No.");         
            $this->session->set_flashdata('error_class','alert-danger');
        }
        return redirect('all/documents'); 
    }
   
    public function draft($count=0){ 
        $this->upper('Draft Shipments'); 
        if($this->user->status==0){   return redirect('dashboard/profile');}
        $condition = "login_id = '".$this->session->userdata('login_id')."'";
            
        $total  = $this->supportmodel->getRows('draft',$condition);
        $per=10;
        $config = array();
        $config["base_url"] = base_url() . "all/draft";
        $config["total_rows"] = $total;
        $config["per_page"] = $per;
        $config["uri_segment"] = 3;    
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();        
        $data['order'] = $this->supportmodel->show_limit('draft',$config["per_page"], $page,'DESC',$condition); 
        $data['pickup'] = function ($id){ return $this->supportmodel->find('pickup',$id);};         
        $this->load->view('draft_orders', $data);   
        $this->load->view('footer');   
    } 
    
    public function clone($lr) { 
        $num = $this->supportmodel->getRows('order_waybills',array('lrnum'=>$lr));
        if($num){
            $order = $this->supportmodel->search('order_waybills',array('lrnum'=>$lr)); 
            $address =  $this->supportmodel->find('address',$order->customer_id); 
            $slab='B2B';
             $invoice_value=0;
             $iv= explode(',', $order->n_value);
             for($i=0;$i<sizeof($iv);$i++){ $invoice_value = (float)$iv[$i] + $invoice_value; } 
       
            $post['description'] = $order->description;
            $post['weight'] = $order->weight;
            if($order->ftopay=='Yes'){$mode='Franchise-ToPay';}else if($order->topay=='Yes'){$mode='To-Pay';}else if($order->d_mode=='Prepaid'){$mode='Prepaid';}else{$mode='COD';}
            $post['cod_amount'] = $order->amount;
            $post['ewaybill'] = $order->ewaybill;
            $post['n_value'] = $order->n_value;
            $post['inv'] = $order->inv;
            $post['seller_gst_tin'] = $order->seller_gst_tin;
            $post['consignee_gst_tin'] = $order->consignee_gst_tin;
            $post['hsn'] = $order->hsn;
            $post['company'] = $address->company;
            $post['name'] = $address->name;
            $post['phone'] = $address->phone;
            $post['email'] = '';
            $post['phone'] = $address->phone;
            $post['city'] = $address->city;
            $post['state'] = $address->state;
            $post['address'] = $address->address;
            $post['pincode2'] = $address->pincode;
            $post['invoice'] = $invoice_value;
        }
        else{
            $order = $this->supportmodel->search('b2c_waybills',array('waybill'=>$lr));
            $slab='B2C';
            $post['description'] = $order->products_desc;
            $post['seller_add'] = $order->seller_add;
            $post['seller_name'] = $order->seller_name;
            $post['weight'] = $order->weight/1000;
            if($order->ftopay=='Yes'){$mode='Franchise-ToPay';}else if($order->topay=='Yes'){$mode='To-Pay';}else if($order->payment_mode=='Prepaid'){$mode='Prepaid';}else{$mode='COD';}
            $post['cod_amount'] = $order->cod_amount;
            $post['ewaybill'] = $order->ewbn;
            $post['n_value'] = $order->total_amount;
            $post['inv'] = $order->seller_inv;
            $post['hsn'] = $order->hsn_code;
            $post['company'] = '';
            $post['name'] = $order->name;
            $post['email'] = $order->email;
            $post['phone'] = $order->phone;
            $post['city'] = $order->city;
            $post['state'] = $order->state;
            $post['address'] = $order->address;
            $post['pincode2'] = $order->pin;
            $post['invoice'] = $order->total_amount;
        }
        $pick =  $this->supportmodel->find_col('pickup','pincode',$order->pickup); 
        $post['login_id'] = $order->login_id;
        $post['count'] = $order->count;
        $post['width'] = $order->width;
        $post['length'] = $order->length; 
        $post['height'] = $order->height;        
        $post['pickup'] = $order->pickup;
        $post['order_id'] = $order->order_id;        
        $post['mode'] = $mode;
        $post['insurance'] = $order->insurance;
        $post['profit'] = $order->profit;
        $post['pincode1'] = $pick->pincode;
        $post['slab'] = $slab;
        $post['date'] = date('Y-m-d');
        $post['weight_slab'] = $order->weight_slab;
       // print_r($post);
        $id = $this->supportmodel->insert('draft',$post); 
        return redirect("shipment/index/{$id}");   
     }
    
//   public function ship(){ 
//         $this->upper('Ready To Ship'); 
//         $condition = "login_id = '".$this->session->userdata('login_id')."' and status = 'Complete' and awb_status='Manifested' ";
//         $condition1 = "login_id = '".$this->session->userdata('login_id')."' and status ='Manifested'";
        
//         $data['b2b'] = $this->supportmodel->distinct_rows('order_waybills','panel','DESC',$condition); 
        
//         $data['b2b_info'] = function($service_id){
//           // $b=    $this->supportmodel->search_col('matrix_charge','weight',array('panel'=>$partner_id)); 
//             $num = $this->supportmodel->invoice('order_waybills','qty',array('login_id'=>$this->session->userdata('login_id'),'awb_status'=>'Manifested','panel'=>$partner_id)); 
//             return array('kg'=>'','mode'=>'Surface','num'=>$num);
//         };
       
//         $this->load->view('ready_to_ship', $data);   
//         $this->load->view('footer');   
//     }

     public function ship(){ 
        $this->upper('Ready To Ship'); 
        $condition = "login_id = '".$this->session->userdata('login_id')."' and status = 'Complete' and awb_status='Manifested' ";
        //$condition1 = "login_id = '".$this->session->userdata('login_id')."' and status ='Manifested'";
        
        $data['b2b'] = $this->db
            ->select('panel, ANY_VALUE(service_id) as service_id')
            ->from('order_waybills')
            ->where('login_id', $this->session->userdata('login_id'))
            ->where('status', 'Complete')
            ->where('awb_status', 'Manifested')
            ->group_by('panel')
            ->get()
            ->result();
        
        $data['b2b_info'] = function($service_id){ 
    
        $CI =& get_instance();
    
        $num = $CI->supportmodel->invoice( 'order_waybills', 'qty', array( 'login_id'  => $CI->session->userdata('login_id'), 'awb_status' => 'Manifested', 'service_id' => $service_id ) );
    
        $service_name = $CI->supportmodel->search_col( 'service', 'name', array('id' => $service_id) );
        return array(
            'num'          => $num,
            'service_name' => $service_name ?? ''
        ); 
    };
        
       
        $this->load->view('ready_to_ship', $data);   
        $this->load->view('footer');   
    } 
    
    public function getslip($partner){
        $this->upper('Ready To Ship'); 
          $partner = str_replace('%20',' ',$partner);
        if(is_numeric($partner)){
            $ship =    $this->supportmodel->search_col('partner','partner,kg,mode',array('id'=>$partner,)); 
            $order = $this->supportmodel->select_rows('b2c_waybills','waybill,order_id,sku,products_desc,pickup','Desc',array('login_id'=>$this->session->userdata('login_id'),'status'=>'Manifested','ship_with'=>$partner)); 
            $data['partner'] = $ship->partner;
            $data['kg'] = $ship->kg;
            $data['mode'] = $ship->mode;
            $data['title'] = 'AWB';
            $data['pickup'] = $this->supportmodel->find('pickup',$order[0]->pickup); 
            $data["order"]=[];            
            foreach($order as $order){
                $item = array(
		             "awb"  => $order->waybill,
                    "order_id"  => $order->order_id,
                    "sku"    => $order->sku,
                    "product"    => $order->products_desc
 	        ); 
                array_push($data["order"], $item);   
            }            
        }
        else{
            $ship = $this->supportmodel->search_col('matrix_charge','weight',array('panel'=>$partner,)); 
            $order = $this->supportmodel->select_rows('order_waybills','lrnum,order_id,sku,description,pickup','Desc',array('login_id'=>$this->session->userdata('login_id'),'awb_status'=>'Manifested','panel'=>$partner)); 
            $data['partner'] = $partner;
            $data['kg'] = $ship->weight;
            $data['mode'] = 'Surface';
            $data['title'] = 'LR';
            $data['pickup'] = $this->supportmodel->find('pickup',$order[0]->pickup); 
            $data["order"]=[];            
            foreach($order as $order){
                $item = array(
		    "awb"  => $order->lrnum,
                    "order_id"  => $order->order_id,
                    "sku"    => $order->sku,
                    "product"    => $order->description
 	        ); 
                array_push($data["order"], $item);   
            }   
        }
        $this->load->view('getslip', $data);   
        $this->load->view('footer');          
    }
   
    public function bulk_slip(){
        $waybill = $this->input->post('waybill');  
        $slip='';
        foreach ($waybill as $waybill){$slip='';
            echo '<div class="slabel "> <div class="container">';
            $con ="lrnum='".$waybill."' and panel NOT IN ('Oxyzen','Ekart B2B','DTDC B2B','Bluedart Surface','Bluedart Air')";
            $num = $this->supportmodel->getRows('order_waybills',$con);
            if($num>0){$order = $this->supportmodel->search_col('order_waybills','panel',array('lrnum'=>$waybill));$section='B2B';}
            else { $order = $this->supportmodel->search_col('b2c_waybills','pickup,cod_amount,payment_mode,pin,order_id,name,city,address,seller_name,seller_add,seller_inv,hsn_code,total_amount,products_desc,ship_with,tracking_id,img_link',array('waybill'=>$waybill));$section='B2C';}
            if(!empty($order)){  
                if($section=='B2B'){ 
                   $panel=$order->panel;
                      $size = $this->user->label;
                      $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$panel)); 
                      $token = $api->jwt;
                      $accesstoken = 'Bearer '.$token;
                      $url='https://btob.api.delhivery.com/v2/get-label-urls/'.$size.'/'.$waybill.'?document=true'; 
                      $response = $this->curl_get($url, $accesstoken); 
                      
                      if(array_key_exists("message",$response)){  $output=$response;}
                      else if(array_key_exists("data",$response)){ $output=$response['data'];}
                      
                      if(!array_key_exists('message',$output)){
                        foreach ($output as $output){
                                $data1 = file_get_contents($output);  
                                if(!empty($data1)){ 
                                     echo '<div class="print '.$size.'"> <img src="'.$data1.'"  style="width:auto"> </div>';
                               }
                        }
                      }
               }
               else {
                  $url=base_url('api/ship/b2cslip');
                  $data_json = json_encode(array('tracking_id'=>$waybill));
                  $output = $this->curl_post($url, '',$data_json); 
                  
                  echo '<div class="wd1-50" id="slip">';
                   if($output['status'] && array_key_exists("type",$output['data'])){
                       if($output['data']['type']=='image'){
                           $slip= '<div class="slip"><img src="data:image/png;base64,'.$output['data']['data'].'" width="384"></div>';
                       }
                       else if($output['data']['type']=='pdf'){
                           $slip= '<div class="slip"> <embed src="data:application/pdf;base64,'.$output['data']['data'].'" style="width:100%; height: 750px" /></div>';
                       }
                       else { 
                           if(!empty($output['data']['barcode'])){
                              $barcode1='<img src="'.$output['data']['barcode'].'" >';
                              $barcode2='<img src="'.$output['data']['barcode1'].'" class="barcode1">';
                           }
                           else{
                              $barcode1 ='<img class="" alt="'.$waybill.'" src="'.base_url('barcode.php').'?text='.$waybill.'"/>';
                              $barcode2 ='<img style="margin: auto; display: block; height: 60px;" alt="'.$waybill.'" src="'.base_url('barcode.php').'?text='.$waybill.'"/>';
                           }
                           $mode='<br>'.$output['data']['mode'];
                           if(!empty($output['data']['cod'])){$cod='<br><i class="fa fa-inr code"> '.$output['data']['cod'].'</i>';} else{$cod='';}
                           if(empty($output['data']['mps'])){$mps_count=1; $multi='';}
                           else{$mps= explode(',',$output['data']['mps']); $mps_count= sizeof($mps); $multi='<hr>MULTI-PIECE<br>Count:'.$mps_count;}
                         
                          for($i=0;$i<$mps_count;$i++){ 
                           $slip.='<div class="slip"><div class="row"><div class="col-lg-6">';
                           if(!empty($output['data']['logo'])){$slip.='<img src="'.$output['data']['logo'].'" style="max-height:90px;margin:auto;display:block">'; }
                           $slip.='</div> <div class="col-lg-6 border-left">';
                           if(!empty($output['data']['brand_logo'])){ $slip.='<img src="'.$output['data']['brand_logo'].'" class="logo">';}
                           $slip.='</div>';
                             if($mps_count>1){
                              if($i==0){$mp='Master Package';}
                              else {$mp='Child Package'; $barcode1 ='<img class="" alt="'.$mps[$i].'" src="'.base_url('barcode.php').'?text='.$mps[$i].'"/>'; }
                                $slip.='<div class="col-lg-6 pd-6 border-top"><span class="para">'.$mp.'</span></div>
                                <div class="col-lg-6 pd-6 border-top border-left"><span class="para">Master AWB: '.$waybill.'</span></div>';
                               }
                            $slip.='  <div class="col-lg-12">
                                 <div class="barcode border-top">'.$barcode1.'</div> 
                                 <div class="wd-50 text-left"><span class="para">'.$output['data']['pincode'].'</span></div>
                                 <div class="wd-50 text-right"><span class="code">'.$output['data']['order_id'].'</span></div>
                               </div>
                               <div class="col-lg-8 ship pd-6 border-top">
                                  <p><strong>Shipping Address</strong></p>';
                                  if(!empty($output['data']['consignee_name'])){ $slip.= '<p class="code">'.$output['data']['consignee_name'].'</p>';}
                                  if(!empty($output['data']['address'])){ $slip.= '<p>'.$output['data']['address'].'</p><p>'.$output['data']['city'].'</p><p><strong>PIN : '.$output['data']['pincode'].'</strong></p>'; }
                                  $slip.= '</div><div class="col-lg-4 pt border-top border-left">'.$output['data']['payment_mode'].$cod.$mode.$multi.'</div>                         
                               <div class="col-lg-7 pd-6 border-top">';
                                if(!empty($output['data']['seller_name'])){
                                  $slip.= '<p>Seller : '.$output['data']['seller_name'].'</p><p>Address : '.$output['data']['seller_address'].'</p>';
                                }
                                $slip.= '</div>                         
                                <div class="col-lg-5 pd-6 border-top border-left"><p>Invoice No. : '.$output['data']['invoice_no'].'</p></div>
                                <div class="col-lg-12">
                                 <table class="table">
                                  <tr>
                                    <td>Product</td> <td>Price</td><td>Total</td>
                                  </tr>
                                  <tr>
                                    <td style="height:85px;">'.$output['data']['product'].'<br>HSN : '.$output['data']['hsn_code'].'</td>
                                    <td><i class="fa fa-inr"></i> '.$output['data']['total_amount'].'</td>
                                    <td><i class="fa fa-inr"></i> '.$output['data']['total_amount'] .'</td>
                                  </tr>
                                  <tr>
                                    <td><strong>Total</strong></td>
                                    <td><strong><i class="fa fa-inr"></i> '.$output['data']['total_amount'].'</strong></td>
                                    <td><strong><i class="fa fa-inr"></i> '.$output['data']['total_amount'].'</strong></td>
                                  </tr>
                                 </table>
                                </div>
                              <div class="col-lg-12 pd-6 border-bottom">'.$barcode2.'</div>';
                              if(!empty($output['data']['return_add'])){
                                $slip.= '<div class="col-lg-12"><p class="ft"> Return Address : '.$output['data']['return_add'].'</p></div>';
                              } 
                         $slip.= '</div></div>'; if($mps_count>1){$slip.='<div class="page-break"></div>';} 
                         $slip.='<div class="page-break"></div>';
                              
                          }       
                        }
                    }
                  echo $slip.'</div>';
                }
            } 
            echo '</div></div>';          
        }        
    }
    public function getZip($section,$ship=''){
         $ship = str_replace('%20',' ',$ship);
         $this->load->view('head', ['page_title'=>'Shipping Label','body'=> '']);
        if($section=='B2B'){ 
          $con ="awb_status='Manifested' and panel NOT IN ('Oxyzen','Ekart B2B','DTDC B2B','Bluedart','Bluedart Air') and login_id='".$this->session->userdata('login_id')."'";
          if(!empty($ship)){$con.=" and panel='".$ship."'";}
          $order = $this->supportmodel->select_rows('order_waybills','lrnum,waybills,panel,customer_id,pickup,description,count,order_id','DESC',$con);
        }
        else{
            $con ="status='Manifested' and login_id='".$this->session->userdata('login_id')."'";
            if(!empty($ship)){$con.=" and ship_with='".$ship."'";}
            $order = $this->supportmodel->select_rows('b2c_waybills','waybill,img_link','DESC',$con);
        }  
        foreach ($order as $order){
                if($section=='B2B'){ 
                    $waybill=$order->lrnum;
                    $url=base_url('api/ship/b2bslip');
                   $data_json = json_encode(array('tracking_id'=>$waybill,'size'=>'a4'));
                   $output = $this->curl_post($url, '',$data_json); 
                  // print_r($output); 
                   if($output['status'] && array_key_exists("type",$output['data'])){
                      echo '<embed type="application/pdf" src="'.$output['data']['output'].'#toolbar=1&navpanes=1&scrollbar=0" style="width:100%; height: 700px" />';
                   }
               }
                else {
                   $waybill= $order->waybill;
                   $url=base_url('api/ship/b2cslip');
                     $data_json = json_encode(array('tracking_id'=>$waybill));
                     $output = $this->curl_post($url, '',$data_json); 
                     if($output['status'] && array_key_exists("type",$output['data'])){
                       echo '<embed type="application/pdf" src="'.$output['data']['data'].'#toolbar=1&navpanes=1&scrollbar=0" style="width:100%; height: 700px" />';
                     }
                   
                } 
        }
       $this->load->view('footer1');   
    }
   
    public function bulk_slip_both(){
        $section = $this->input->post('section'); 
        echo '$section';
        die();
        if($section=='B2B'){ 
          $con ="awb_status='Manifested' and panel NOT IN ('Oxyzen','Ekart B2B','DTDC B2B','Bluedart Surface','Bluedart Air') and login_id='".$this->session->userdata('login_id')."'";
          $order = $this->supportmodel->select_rows('order_waybills','lrnum,waybills,panel,customer_id,pickup,description,count,order_id','DESC',$con);
        }
        else{
            $con ="status='Manifested' and img_link NOT IN ('DTDC','Maruti','intargos')  and login_id='".$this->session->userdata('login_id')."'";
            $order = $this->supportmodel->select_rows('b2c_waybills','waybill','DESC',$con);
        } 
        $slip=''; $i=0;
        foreach ($order as $order){$slip=''; 
            echo '<div class="slabel "> <div class="container">';
            if(!empty($order)){  
                if($section=='B2B'){ 
                    $waybill=$order->lrnum;
                    $panel=$order->panel;
                      $size = $this->user->label;
                      $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$panel)); 
                      $token = $api->jwt;
                      $accesstoken = 'Bearer '.$token;
                      $url='https://btob.api.delhivery.com/v2/get-label-urls/'.$size.'/'.$waybill.'?document=true'; 
                      $response = $this->curl_get($url, $accesstoken); 
                      
                      if(array_key_exists("message",$response)){  $output=$response;}
                      else if(array_key_exists("data",$response)){ $output=$response['data'];}
                      
                      if(!array_key_exists('message',$output)){
                        foreach ($output as $output){
                                $data1 = file_get_contents($output);  
                                if(!empty($data1)){
                                    echo '<div class="print '.$size.'"> <img src="'.$data1.'"  style="width:auto"> </div>';
                                    }
                        }
                      }
               }
               else {
                   $waybill= $order->waybill;
                  $url=base_url('api/ship/b2cslip');
                  $data_json = json_encode(array('tracking_id'=>$waybill));
                  $output = $this->curl_post($url, '',$data_json); 
                  echo '<div class="wd1-50" id="slip">';
                   if($output['status'] && array_key_exists("type",$output['data'])){
                       if($output['data']['type']=='image'){
                           $slip= '<div class="slip"><img src="data:image/png;base64,'.$output['data']['data'].'" width="384"></div>';
                       }
                       else if($output['data']['type']=='pdf'){
                           $slip= '<div class="slip"> <embed src="data:application/pdf;base64,'.$output['data']['data'].'" style="width:100%; height: 750px" /></div>';
                       }
                       else { 
                           if(!empty($output['data']['barcode'])){
                              $barcode1='<img src="'.$output['data']['barcode'].'" >';
                              $barcode2='<img src="'.$output['data']['barcode1'].'" class="barcode1">';
                           }
                           else{
                              $barcode1 ='<img class="" alt="'.$waybill.'" src="'.base_url('barcode.php').'?text='.$waybill.'"/>';
                              $barcode2 ='<img style="margin: auto; display: block; height: 60px;" alt="'.$waybill.'" src="'.base_url('barcode.php').'?text='.$waybill.'"/>';
                           }
                           $mode='<br>'.$output['data']['mode'];
                           if(!empty($output['data']['cod'])){$cod='<br><i class="fa fa-inr code"> '.$output['data']['cod'].'</i>';} else{$cod='';}
                           if(empty($output['data']['mps'])){$mps_count=1; $multi='';}
                           else{$mps= explode(',',$output['data']['mps']); $mps_count= sizeof($mps); $multi='<hr>MULTI-PIECE<br>Count:'.$mps_count;}
                         
                          for($i=0;$i<$mps_count;$i++){
                              
                           $slip.='<div class="slip"><div class="row"><div class="col-lg-6">';
                           if(!empty($output['data']['logo'])){$slip.='<img src="'.$output['data']['logo'].'" style="max-height:90px;margin:auto;display:block">'; }
                           $slip.='</div> <div class="col-lg-6 border-left">';
                           if(!empty($output['data']['brand_logo'])){ $slip.='<img src="'.$output['data']['brand_logo'].'" class="logo">';}
                           $slip.='</div>';
                             if($mps_count>1){
                              if($i==0){$mp='Master Package';}
                              else {$mp='Child Package'; $barcode1 ='<img class="" alt="'.$mps[$i].'" src="'.base_url('barcode.php').'?text='.$mps[$i].'"/>'; }
                                $slip.='<div class="col-lg-6 pd-6 border-top"><span class="para">'.$mp.'</span></div>
                                <div class="col-lg-6 pd-6 border-top border-left"><span class="para">Master AWB: '.$waybill.'</span></div>';
                               }
                            $slip.='  <div class="col-lg-12">
                                 <div class="barcode border-top">'.$barcode1.'</div> 
                                 <div class="wd-50 text-left"><span class="para">'.$output['data']['pincode'].'</span></div>
                                 <div class="wd-50 text-right"><span class="code">'.$output['data']['order_id'].'</span></div>
                               </div>
                               <div class="col-lg-8 ship pd-6 border-top">
                                  <p><strong>Shipping Address</strong></p>';
                                  if(!empty($output['data']['consignee_name'])){ $slip.= '<p class="code">'.$output['data']['consignee_name'].'</p>';}
                                  if(!empty($output['data']['address'])){ $slip.= '<p>'.$output['data']['address'].'</p><p>'.$output['data']['city'].'</p><p><strong>PIN : '.$output['data']['pincode'].'</strong></p>'; }
                                  $slip.= '</div><div class="col-lg-4 pt border-top border-left">'.$output['data']['payment_mode'].$cod.$mode.$multi.'</div>                         
                               <div class="col-lg-7 pd-6 border-top">';
                                if(!empty($output['data']['seller_name'])){
                                  $slip.= '<p>Seller : '.$output['data']['seller_name'].'</p><p>Address : '.$output['data']['seller_address'].'</p>';
                                }
                                $slip.= '</div>                         
                                <div class="col-lg-5 pd-6 border-top border-left"><p>Invoice No. : '.$output['data']['invoice_no'].'</p></div>
                                <div class="col-lg-12">
                                 <table class="table">
                                  <tr>
                                    <td>Product</td> <td>Price</td><td>Total</td>
                                  </tr>
                                  <tr>
                                    <td style="height:85px;">'.$output['data']['product'].'<br>HSN : '.$output['data']['hsn_code'].'</td>
                                    <td><i class="fa fa-inr"></i> '.$output['data']['total_amount'].'</td>
                                    <td><i class="fa fa-inr"></i> '.$output['data']['total_amount'] .'</td>
                                  </tr>
                                  <tr>
                                    <td><strong>Total</strong></td>
                                    <td><strong><i class="fa fa-inr"></i> '.$output['data']['total_amount'].'</strong></td>
                                    <td><strong><i class="fa fa-inr"></i> '.$output['data']['total_amount'].'</strong></td>
                                  </tr>
                                 </table>
                                </div>
                              <div class="col-lg-12 pd-6 border-bottom">'.$barcode2.'</div>';
                              if(!empty($output['data']['return_add'])){
                                $slip.= '<div class="col-lg-12"><p class="ft"> Return Address : '.$output['data']['return_add'].'</p></div>';
                              } 
                         $slip.= '</div></div>'; if($mps_count>1){$slip.='<div class="page-break"></div>';}  
                         $slip.='<div class="page-break"></div>';
                              
                          }       
                        }
                    }
                  echo $slip.'</div>';
                }
            } 
            echo '</div></div>';          
        }        
    }
   
    public function bulk_challan(){
        $waybill = $this->input->post('waybill');
        
        foreach ($waybill as $waybill){
            echo '<div class="slabel "> <div class="container">';
            $num = $this->supportmodel->getRows('order_waybills',array('lrnum'=>$waybill));
            if($num>0){
               $order = $this->supportmodel->search('order_waybills',array('lrnum'=>$waybill)); 
               $pickup = $this->pickhouse($order->pickup);  
               $address = $this->b2b_address($order->customer_id);            
                echo '<div id="invoice" class="invoice">
                  <div class="invoice-body" style="min-height: auto; padding: 0">
                      <table class="table table-bordered">
                          <tr><td colspan="6"><h2 class="text-center text-bold">DELIVERY CHALLAN</h2></td></tr>
                          <tr>
                              <td colspan="6"><b>LR No : '.$order->lrnum.'</b></td>
                           </tr>
                           <tr>
                              <td colspan="3" width="50%">Challan No : '.explode(',',$order->inv)[0].'</td>
                              <td colspan="3">Date: '. date('d-m-Y').'</td>
                          </tr>
                          <tr>
                              <td colspan="3">Consignor : '. $this->user->company.'</td>
                              <td colspan="3">Consignee: '. $address->name.'</td>
                          </tr>
                           <tr>
                              <td colspan="3">Address : '. $pickup->address.', '.$pickup->city.', '.$pickup->state.'- '. $pickup->pincode.'</td>
                              <td colspan="3">Address: '. $address->address.', '.$address->city.', '. $address->state.'- '.$address->pincode.'</td>
                          </tr>
                          <tr>
                              <td colspan="3">GST No : '; if(empty($order->seller_gst_tin)){ echo $this->user->gst;} else { echo $order->seller_gst_tin;} echo '</td>
                              <td colspan="3">GST No:  '.$order->consignee_gst_tin.' </td>
                          </tr>
                           <tr>
                              <td colspan="3">Contact No : '. $pickup->phone.'</td>
                              <td colspan="3">Contact No: '. $address->phone.' </td>
                          </tr>';
                           $qty= explode(',', $order->qty); $quantity=0;foreach($qty as $qty){$quantity=$quantity+$qty;}
                          $value= explode(',', $order->n_value); $invoice_value=0;foreach($value as $value){$invoice_value=$invoice_value+$value;}
                          echo '<tr><th>Sr. No.</th><th>Description</th><th>Qty</th><th>Rate</th><th>HSN Code</th><th>Amount</th></tr>
                          <tr><td>1.</td><td>'. $order->description.'</td><td>'.$quantity.'</td><td>'. $invoice_value.'</td><td>'. $order->hsn.'</td><td>'. $invoice_value.'</td></tr>
                          <tr><td>2.</td><td></td><td></td><td></td><td></td><td></td></tr>
                          <tr><td>3.</td><td></td><td></td><td></td><td></td><td></td></tr>
                          <tr><td>4.</td><td></td><td></td><td></td><td></td><td></td></tr>
                          <tr><td>5.</td><td></td><td></td><td></td><td></td><td></td></tr>
                          <tr><td>6.</td><td></td><td></td><td></td><td></td><td></td></tr>
                          <tr><td></td><td>Total</td><td></td><td></td><td></td><td>'. $invoice_value.'</td></tr>
                          <tr><td colspan="6"><h5 class="text-bold">Vehicle No: By Courier</h5></td></tr>
                          <tr><td colspan="6"><p> &nbsp;</p></td></tr>
                          <tr><td colspan="6"><p>This is inform you that, we are sending '.$quantity.' Parcel it is containing '. $order->description.' items to our center
                            for shifting purpose. This is containing'. $order->description.' and its weight '.$order->cweight.' kg. It does not have any commercial value. It is for family purpose only.</p></td></tr>';
                      echo '</table>
                       
                  </div>
              </div>';               
            }  echo '</div></div>';echo '<div class="page-break"></div>';          
        }        
    }
    
    public function channel($count=0) {
        $this->upper('Channel Order');
        $login_id = $this->session->userdata('login_id');
        $condition1= "login_id= '".$login_id."'";
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        if(!empty($this->input->post('submit')) || !empty($this->session->userdata('submit')) || !empty($this->input->post('lrn'))){  
            $this->session->set_userdata('submit','submit');            
             ///-------- payment ---------///
            if(!empty($this->input->post('payment'))){ $payment = $this->input->post('payment'); $this->session->set_userdata('payment',$payment);}
            else { $payment = $this->session->userdata('payment');}          
            if(!empty($payment) && $payment!='All'){
               if($payment=='To-Pay'){ $condition1.= " and topay='Yes'";   }
               else if($payment=='Franchise-ToPay'){ $condition1.= " and ftopay='Yes'"; }
               else if($payment=='Prepaid'){ $condition1.= " and payment_mode like '%".$payment."%'"; }
               else{ $condition1.= " and payment_mode='COD' and topay='' and ftopay=''"; } 
            }            
            ///--------- lr no------------//
            if(!empty($this->input->post('lrn'))){  $lrn = $this->input->post('lrn');
                $condition1.= " and waybill='".$lrn."'";
            }            
            ///----------- status-------///
            if(!empty($this->input->post('status'))){ $status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
            else { $status = $this->session->userdata('status');}  
            if(!empty($status) && $status != 'All'){$condition1.= " and status='".$status."'";}
            
             ///----------- channel-------///
            if(!empty($this->input->post('channel'))){ $channel = $this->input->post('channel'); $this->session->set_userdata('channel',$channel);}
            else { $channel = $this->session->userdata('channel');}  
            if(!empty($channel) && $channel != 'All'){$condition1.= " and channel='".$channel."'";}
            else{ $condition1.= " and channel IN ('Magento','Woocommerce','Shopify','API')";}
             
             //--------- Date----------//
            if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
            else { $date = $this->session->userdata('date');  }
            
            if(!empty($date) && $date!='All'){    
               if($date=='Today'){ $order_date = date('Y-m-d');  $condition1.= " and date like '%".$order_date."%'";  }
               else if($date=='Yesterday'){$order_date = date('Y-m-d',strtotime("-1 days"));  $condition1.= " and date like '%".$order_date."%'";  } 
               else if($date=='7 Days'){$order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-7 days"));  }  
               else if($date=='30 Days'){ $order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-30 days"));  } 
               else if($date=='This Month'){ $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';   $order_date2 = date('Y').'-'.$m.'-31';  }  
               else if($date=='Last Month'){  $order_date1 = date('Y-m-d', strtotime('first day of last month'));  $order_date2 = date('Y-m-d', strtotime('last day of last month'));}       
               else {  
                 $order_date1 = $this->input->post('date1');             
                 $order_date2 = $this->input->post('date2');                  
               }  
               if(!empty($order_date1) && !empty($order_date2)){
                   $condition1.=" and date between  '".$order_date1."' and '".$order_date2."'"; 
               }
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }            
        }
        else {
           $this->session->unset_userdata('date');
           $this->session->unset_userdata('lrn');
           $this->session->unset_userdata('payment');
           $this->session->unset_userdata('status');
           $this->session->unset_userdata('submit');
           $order_date1 = date('Y-m-d',strtotime("+1 days"));             
           $order_date2 = date('Y-m-d',strtotime("-30 days"));
           $this->session->set_userdata('date','30 Days');
           $condition1.= " and date between  '".$order_date2."' and '".$order_date1."' and channel IN ('Magento','Woocommerce','Shopify','API')";
        }  
        
        $total  = $this->supportmodel->getRows('b2c_waybills',$condition1);       
        $config = array();
        $config["base_url"] = base_url()."all/channel";
        $config["total_rows"] = $total;
        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
     
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();       
        $key_b2c = $this->supportmodel->show_limit_col('b2c_waybills','*',$config["per_page"], $page,'DESC',$condition1);
       
        $data["view"] = [];      
       foreach ($key_b2c as $view){
            if($view->ftopay=='Yes'){$mode='Franchise-ToPay';}
            else if($view->topay=='Yes'){$mode='To_Pay';}
            else { $mode=$view->payment_mode;}
            $item = array(
			"lrnum"    => $view->waybill,
 			"id"    => $view->id,
                         "order_id"    => explode(',',$view->order_id)[0],
                        "status"    => $view->status,
                        "date"    => $view->date,
                        "location"    => $view->statusLocation,
                        "mode"    => $mode,
                        "page" => 'orderb2c'
 	    ); 
            array_push($data["view"], $item);       
       }
       $data['condition'] = $condition1;
       $this->load->view('channel_orders',$data);   
       $this->load->view('footer'); 
    }   }