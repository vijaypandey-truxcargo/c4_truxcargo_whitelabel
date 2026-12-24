<?php include("Secure.php");
class Orderb2c extends Secure{
    function __construct() {
        parent::__construct(); 
     }      
    public function track($id){ 
        $this->upper('Order Track'); 
        $res = $this->supportmodel->find_col('b2c_waybills','id,waybill,rto,status,ship_with,zone,login_id,pickupDate,payment_mode,cod_amount,topay,ftopay,total',$id); 
      if($res){
        $partner = $this->supportmodel->find_col('partner','partner,percentage,charge,client,id',$res->ship_with);
        
        if($partner->partner=='Borzo'){$edd = 0;}
        else {$edd = $this->supportmodel->search_col('zone','day',array('partner_id'=>$res->ship_with,'zone'=>$res->zone,'login_id'=>''))->day;}  
        
        $waybill = $res->waybill;  
        $status = $status1 = $res->status;        
        $post=[]; 
        $atype = 'AWB NO';  
        $page='b2c_track';
        $output= $this->curl_get(base_url('api/truxapi/tracking/').trim($waybill), '');
        if(!empty($output) && $output['status']){
          $status= $output['data']['status']; 
          if(sizeof($output['data']['scaninfo'])>0){
            $post['remark'] = $output['data']['scaninfo'][0]['remark'];
            $post['statusLocation'] = $output['data']['scaninfo'][0]['location'];
            $post['statusDate'] = date('d-m-Y',strtotime(explode(',',$output['data']['scaninfo'][0]['date'])[0]));
            if(!empty($output['data']['pickupDate']) && empty($res->pickupDate)){$post['pickupDate'] = $output['data']['pickupDate'];}
            if($post['remark']=='Seller cancelled the order (UD)'){$status='Not Picked';}
          }         
           //-------- end update waybills-----////         
         if($status!=$status1){
            $post['status'] = $status;           
         if($this->user->b2c_wallet=='Prepaid'){   
            if($status!='RTO' && $res->status=='RTO'){ 
              $reason1=  'Debit For Order Return AWB NO : '.$waybill;
              $this->supportmodel->delete_condition('wallet',array('reason'=>$reason1));
            }
            
            if($status=='RTO' || $status=='Returned'){
               if($res->payment_mode=='Prepaid'){$minus=0;}
               else{
                  $cod = $res->cod_amount*$partner->percentage/100;
                  if($cod>$partner->charge){$minus=$cod;}else{$minus=$partner->charge;}
                } 
                $rto = $res->rto + $res->rto*18/100 - $minus;
               
                if($res->ftopay=='Yes' || $res->topay=='Yes'){$rto = $res->total + $rto;}
                $wal['reason']=  'Debit For Order Return '.$atype.' : '.$waybill;
                $num = $this->supportmodel->getRows('wallet',array('reason'=>$wal['reason']));
                $num1 = $this->supportmodel->getRows('weight_recon',"awb='$waybill' and status!='Close'");
                $amt=0;
                if($num1>0){
                    $ww = $this->supportmodel->search_col('wallet','amount',array('reason'=>'Debit For Weight Reconciliation of AWB No : '.$waybill));
                   if($ww){ $amt = str_replace('-','',$ww->amount);}
                }
                $rto = $rto + $amt;
               
                if($rto>0 && $num==0 && $this->user->b2c_wallet=='Prepaid'){ 
                   $wal['login_id'] = $res->login_id;
                   $wal['amount']= '-'.$rto;                  
                   $wal['date']= date('Y-m-d H:i:s');
                   $wal['status']= 'Confirm';
                   $wal['add_by']= 'Auto';
                   $this->supportmodel->insert('wallet',$wal);
                } 
            }
            if($res->status=='Not Picked' && $res->ftopay!='Yes' && $res->topay!='Yes'){
               $rcon = "reason like '%Refund For Order cancellation ".$atype." : ".$waybill."%'";
                $wnum = $this->supportmodel->getRows('wallet',$rcon);
                $wnum1 = $this->supportmodel->getRows('wallet',array('reason'=>'Debit For Order Connect Again AWB NO :'.$waybill,'login_id'=>$res->login_id));
                if($wnum==1 && $wnum1==0){
                   $wal['login_id']=$res->login_id;
                   $wal['amount']= '-'.$res->total;
                   $wal['reason']=  'Debit For Order Connect Again AWB NO :'.$waybill;
                   $wal['date']= date('Y-m-d H:i:s');
                   $wal['status']= 'Confirm';
                   $wal['add_by']= 'Auto';  
                   $this->supportmodel->insert('wallet',$wal);}              
            }
            if($status=='Not Picked' && $res->ftopay!='Yes' && $res->topay!='Yes' && $this->user->b2c_wallet=='Prepaid'){
                $wal['reason']=  'Refund For Order cancellation '.$atype.' : '.$waybill;
                $num = $this->supportmodel->getRows('wallet',array('reason'=>$wal['reason']));
                if($num==0){ 
                    $wal['login_id']=$res->login_id;
                    $wal['amount']= $res->total;
                    $wal['date']= date('Y-m-d H:i:s');
                    $wal['status']= 'Confirm';
                    $wal['add_by']= 'Auto';
                    $this->supportmodel->insert('wallet',$wal);                    
                }
                $this->supportmodel->delete_condition('wallet',array('reason'=>'Debit For Order Connect Again AWB NO :'.$waybill));
                $this->supportmodel->delete_condition('wallet',array('reason'=>'Debit For Order Return AWB NO : '.$waybill));
            }
          } 
             
         }
           if(!empty($post)){  $this->supportmodel->update('b2c_waybills',$post,$id);}
           $this->load->view($page, compact('output','res','edd','partner'));
           $this->load->view('footer');     
        }
        else {
            $this->session->set_flashdata('error','This '.$waybill.' tracking history is not traceble right now. Try after sometime.');
            $this->session->set_flashdata('error_class','alert-danger');
           return redirect('all/');
        }
      }
      else {
            $this->session->set_flashdata('error','This '.$waybill.' tracking history is not traceble right now. Try after sometime.');
            $this->session->set_flashdata('error_class','alert-danger');
           return redirect('all/');
        }
  }
  
    public function packaging_slip(){
       $waybill = $this->input->post('waybill');      
       $url=base_url('api/ship/b2cslip');
       $data_json = json_encode(array('tracking_id'=>$waybill));
       $output = $this->curl_post($url, '',$data_json); 
     //  print_r($output);
       if($output['status'] && array_key_exists("type",$output['data'])){
          if($output['data']['type']=='image'){
               echo '<img src="data:image/png;base64,'.$output['data']['data'].'" width="384">';
          }
          else if($output['data']['type']=='pdf'){
              if(strpos($output['data']['data'], "https://") !== false){
                  echo ' <embed src="'.$output['data']['data'].'" style="width:100%; height: 750px" />';
                  
              }
              else { echo ' <embed src="data:application/pdf;base64,'.$output['data']['data'].'" style="width:100%; height: 750px" />';}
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
               echo '<div class="slip"><div class="row"><div class="col-lg-6">';
               if(!empty($output['data']['logo'])){echo '<img src="'.$output['data']['logo'].'" style="max-height:90px;margin:auto;display:block">'; } echo '</div>
               <div class="col-lg-6 border-left">';
              if(!empty($output['data']['brand_logo'])){ echo '<img src="'.$output['data']['brand_logo'].'" class="logo">';}
               echo '</div>';
               if($mps_count>1){
                   if($i==0){$mp='Master Package';}
                   else {$mp='Child Package';
                       $barcode1 ='<img class="" alt="'.$mps[$i].'" src="'.base_url('barcode.php').'?text='.$mps[$i].'"/>';                   
                   }
                   echo '<div class="col-lg-6 pd-6 border-top"><span class="para">'.$mp.'</span></div>
                   <div class="col-lg-6 pd-6 border-top border-left"><span class="para">Master AWB: '.$waybill.'</span></div>';
               }
              echo'<div class="col-lg-12">
              <div class="barcode border-top">'.$barcode1.'</div>
              <div class="wd-50 text-left"><span class="para">'.$output['data']['pincode'].'</span></div>
              <div class="wd-50 text-right"><span class="code">'.$output['data']['order_id'].'</span></div>
              </div><div class="col-lg-8 ship pd-6 border-top"><p><strong>Shipping Address</strong></p>';
                if(!empty($output['data']['consignee_name'])){ echo '<p class="code">'.$output['data']['consignee_name'].'</p>';}
                 if(!empty($output['data']['address'])){ echo '<p>'.$output['data']['address'].'</p>
                <p>'.$output['data']['city'].'</p>
                 <p><strong>PIN : '.$output['data']['pincode'].'</strong></p>'; }
              echo '</div><div class="col-lg-4 pt border-top border-left">'.$output['data']['payment_mode'].$cod.$mode.$multi.'</div>                         
              <div class="col-lg-7 pd-6 border-top">';
                 if(!empty($output['data']['seller_name'])){
                     echo '<p>Seller : '.$output['data']['seller_name'].'</p>
                     <p>Address : '.$output['data']['seller_address'].'</p>';
                 }    
              echo '</div>                         
              <div class="col-lg-5 pd-6 border-top border-left"><p>Invoice No. : '.$output['data']['invoice_no'].'</p></div>
              <div class="col-lg-12">
                  <table class="table">
                    <tr>
                      <td>Product</td>
                      <td>Price</td>
                      <td>Total</td>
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
              </div><div class="col-lg-12 pd-6 border-bottom">'.$barcode2.'</div>';
                 if(!empty($output['data']['return_add'])){
                  echo '<div class="col-lg-12">
                  <p class="ft"> Return Address : '.$output['data']['return_add'].'</p>
                 </div>';}                      
             echo '</div></div>';   if($mps_count>1){echo '<div class="page-break"></div>';}
             }        
          }           
        }
        else { echo 'Not Available';}
    }
    
    public function slip($waybill) {
        $this->load->view('head', ['page_title'=>'Shipping Label','body'=> '']);
        $url=base_url('api/ship/b2cslip');
        $data_json = json_encode(array('tracking_id'=>$waybill,'size'=>'custom'));
        $data['output'] = $this->curl_post($url, '',$data_json); 
        $data['waybill']= $waybill;
        $this->load->view('b2c_label',$data);          
	$this->load->view('footer1'); 
    }  
    
    public function ekart_mps($waybill) {
        $size='a4';
        $this->load->view('head', ['page_title'=>'Shipping Label','body'=> '']);
        $data['order'] =  $order = $this->supportmodel->search_col('b2c_waybills','*',array('waybill'=>$waybill));
        $data['pickup'] = $this->supportmodel->find_col('pickup','*',$data['order']->pickup); 
        $data['page'] = $size; 
        $this->load->view('ekart_mps',$data);          
     	$this->load->view('footer1');  
    } 
     
    public function dtdc_slip($waybill,$ship_with) {
        $partner = $this->supportmodel->find_col('partner','api',$ship_with);
        $apiurl = 'https://dtdcapi.shipsy.io/api/customer/integration/consignment/label/multipiece';
        $params = array('reference_number'=>$waybill);
        $data_json = json_encode($params);  
        $token = 'api-key: '.$partner->api;   
        $output = $this->curl_post($apiurl, '', $data_json,$token);
       //    print_r($output);    
        if(array_key_exists("status",$output) && $output['status']=='OK'){
           foreach ($output['data'] as $data){
              echo ' <embed src="data:application/pdf;base64,'.$data['label'].'" style="width:100%; height: 750px" />';
           }
        }
        else { echo 'Not Availabel';}  
    }
   
    public function shree_maruti($waybill) {
        $url=base_url('api/ship/b2cslip');
        $data_json = json_encode(array('tracking_id'=>$waybill));
        $output = $this->curl_post($url, '',$data_json); 
        if($output['status'] && array_key_exists("type",$output['data']) && !empty($output['data']['data'])){
            echo ' <embed src="'.$output['data']['data'].'" style="width:100%; height: 750px" />';
        }
        else { echo 'Not Availabel';}  
     }
  
    public function order_cancel(){
      $waybill = $this->input->post('waybill');
      $create_url= base_url('api/ship/b2c_cancel/');
      $data = array('tracking_id'=> $waybill);            
      $data_json = json_encode($data);
      $output = $this->curl_post($create_url,'',$data_json);  
      
      if(!empty($output) && $output['status']){
         $msg = $output['message'];
      }
      else {$msg = 'Package '.$waybill.' has not been cancelled, Please Try Again.';}
      echo '<div class="modal fade none-border show in" id="canc" style="display:block" >
            <div class="modal-dialog modal-sm"> <div class="modal-content">
             <div class="modal-header">                
                <h4 class="modal-title"><strong>Cancel Order</strong></h4>
                <button type="button" class="btn-close" onClick="window.location.reload();"></button>
             </div>             
             <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group">
                            <label class="control-label mb-1"> '.$msg.' </label>
                         </div>
                    </div>                       
                 </div>    
            </div>
            <div class="modal-footer"> <button type="button" class="btn btn-primary" onClick="window.location.reload();">Ok</button> </div>            
        </div></div></div> ';
     }
   
    public function cancel(){
        $waybill = $this->input->post('waybill');
        $data =  $this->supportmodel->select_rows('b2c_waybills','status,rto,total,ship_with','DESC',array('waybill'=>$waybill))[0]; 
        $cancel = "'".$data->ship_with."','".$waybill."','".$data->status."','".$data->total."','".$data->rto."'";
        echo '<div class="modal fade none-border show in" id="canc" style="display:block"><div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong>Cancel Order</strong></h4>
            </div>
             <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group">
                            <label class="control-label mb-1">Do you want to cancel this order?</label>
                         </div>
                    </div> 
                 </div>    
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">No, Dont Cancel</button>
                <button type="button"  class="btn btn-primary" onclick="cancel_order('.$cancel.');">Yes, Cancel</button>
            </div>
            </div> </div>  </div>';
     } 
      
    public function report(){
        $waybill = $this->input->post('waybill');
         echo '<table class="table table-bordered" id="report"> <tr>
                     <th>Waybill</th>
                    <th>Order Id</th>
                    <th>No of Boxes</th>
                    <th>Actual Weight (gms)</th>
                    <th>Dimension Weight(gms)</th>
                    <th>Charged Weight (gms)</th>
                    <th>Client</th>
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
              $mis1 = $this->supportmodel->search('b2c_waybills',array('waybill'=> $awb));  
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
         $pick = $this->supportmodel->select_rows('pickup','nickname,address,city,state,pincode','ASC',array('id'=> $mis1->pickup))[0];
         $dcount = $this->supportmodel->search_col('zone','day',array('partner_id'=>$mis1->ship_with,'zone'=>$mis1->zone,'login_id'=>''))->day; 
         $days = $dcount*24 +24;
         if($mis1->status=='Delivered'){ $ud= 'Delivered';} else{ $ud= 'Undelivered';}
         if($mis1->status=='Delivered'){ $remark = 'Delivered To Consignee';} else{ $remark =  $mis1->remark;}
         if($mis1->status=='Delivered'){ $ddate = $mis1->statusDate;} else{ $ddate = 'NA';}
         $ship = $this->supportmodel->select_rows('partner','partner','ASC',array('id'=> $mis1->ship_with))[0]->partner; 
         echo '<tr>
                    <td>'.$mis1->waybill.'</td>
                    <td>'.$mis1->order_id.'</td>
                    <td>'.$mis1->quantity.'</td>
                    <td>'.$mis1->weight.'</td>
                    <td>'.$dweight.'</td>
                    <td>'.$mis1->charged_weight.'</td>
                    <td>'.$ship.'</td>
                    <td>'.date('d-m-Y',strtotime($mis1->date)).'</td>
                    <td>'.$mis1->pickupDate.'</td> 
                    <td>'.date("d-m-Y", strtotime("+$days hours $mis1->pickupDate")).'</td>
                    <td>'.$mis1->name.'</td>
                    <td>'.$mis1->city.'('.$mis1->state.')</td>
                    <td>'.$pick->nickname.'</td>
                    <td>'.str_replace(',','-',$pick->address).'</td>
                    <td>'.$mis1->pin.'</td>
                    <td>'.$mis1->statusLocation.'</td>
                    <td>'.$mis1->statusDate.'</td>
                    <td>'.$mis1->status.'</td>
                    <td>'.$ud.'</td>
                    <td>'.$remark.'</td>
                    <td>'.$mis1->payment_mode.'</td>                    
                </tr>  ';
        }
         echo '</table>';
         $this->csv();      
   }
    
    public function epod($id){         
        $this->upper('EPOD');
        $data['res'] = $this->supportmodel->find_col('b2c_waybills','ship_with,waybill,order_id,id,name,address,statusDate,city,state,pin',$id);  
        $data['partner'] = $this->supportmodel->find_col('partner','partner',$data['res']->ship_with); 
        $data['epod']='';        
        $this->load->view('b2c_epod', $data);
        $this->load->view('footer');
    }
     
    public function upload_bulk(){
     $post['login_id'] = $this->session->userdata('login_id');
     $post['pickup'] = $this->input->post('pickup');     
     $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
     if($this->form_validation->run() == true){
       $insertCount = $updateCount = $rowCount = $notAddCount = 0; 
        if(is_uploaded_file($_FILES['file']['tmp_name'])){
         $file = $_FILES['file']['tmp_name'];
         $handle = fopen($file, "r");
           while(($row = fgetcsv($handle, 1000, ",")) !== false){ 
              if($rowCount<>0 && !empty($row) && !empty($row[30]) && !empty($row[31]) && !empty($row[32]) && !empty($row[1]) && !empty($row[2]) && !empty($row[13]) && !empty($row[29]) && !empty($row[11]) &&  $row[11]>10 && is_numeric($row[11]) && !empty($row[10]) && $row[10]>0 ){
                  $mode= $row[0];
                  $post['pin']= $row[1];
                  $post['state']= $row[2];
                  $post['city']= $row[3];
                  $post['address']= $row[4];
                  $post['name']= $row[5];
                  $post['phone']= $row[6];
                  $post['email']= $row[7];
                  $post['order_id']= $row[8];
                  $post['quantity']= $row[9];
                  $weight1=$post['weight']= $row[10]*1000;
                  $post['length']= $row[30];
                  $post['width']= $row[31];
                  $post['height']= $row[32];
                  $post['count']= 1;
                  $post['total_amount']= $row[11];
                  $post['cod_amount']= $row[12];
                  $post['products_desc']= $row[13];
                  $post['hsn_code']= $row[15];
                  $post['seller_name']= $row[16];
                  $post['seller_add']= $row[17];
                  $post['seller_tin']= $row[18];
                  $post['seller_inv']= $row[19];
                  $post['return_phone']= $row[21];
                  $post['return_add']= $row[22];
                  $post['return_pin']= $row[23];
                  $post['return_city']= $row[24];
                  $post['return_state']= $row[25];     
                  $post['profit'] = $row[27]; 
                  $post['insurance'] = $row[28]; 
                  $post['tracking_id']= $row[26];
                  $post['ewbn']= '';
                  $shipping_partner = $row[29];
                  $post['channel']= 'bulk';
                  $post['img_link'] = '';  
                  if($mode=='COD' && empty($post['cod_amount'])){ $post['cod_amount']= $post['total_amount']; }
                  $wallet_amount = round($this->usermodel->wallet($this->session->userdata('login_id')),2);
                  $pickway =$this->supportmodel->find('pickup',$post['pickup']);
                  $opin= $pickway->pincode;
                  $dpin= $post['pin'];
                  $zone = $this->surface_zone($weight1,$opin,$dpin);
                  $msg='';
                   $cond ="api!='' and partner LIKE '".$shipping_partner."'"; 
                  $partner = $this->supportmodel->search('partner',$cond); 
                
                  if($partner){
                  $active = $this->b2c_active($partner->partner,$opin,$dpin,$mode,$post['total_amount'],$post['cod_amount']);
                 $state1=$pickway->state;
                 $state2=$row[2];
                  if($active && !empty($zone) && $zone!='NA'){
                     if($zone=='B' && $state1!=$state2 && strpos($partner->partner, 'Bluedart')!==false){$zone='D1';}   
                   $divisor=$partner->divisor/1000; 
                  
                  $weight2 = round($row[30]*$row[31]*$row[32]/$divisor);
                  if($weight1>$weight2){$weight=$weight1;}else {$weight=$weight2;}
                
                  $area = $this->supportmodel->search('zone',array('partner_id'=>$partner->id,'login_id'=>'','zone'=>$zone));
                  $area1 = $this->supportmodel->search('zone',array('partner_id'=>$partner->id,'login_id'=>$this->session->userdata('login_id'),'zone'=>$zone));
                  if($area1){$upto =$area1->upto; $additional=$area1->additional;}
                  else{$upto =$area->upto;$additional=$area->additional;}     
                  
                  $kg = $partner->kg;
                 if($kg>0.5){$weight_kg = ceil($weight/1000);}
                  else { $skg=$kg*1000; $weight_kg =  (ceil($weight/$skg)*$skg)/1000;  }
                
                 if($weight_kg<$kg){$weight_net=$kg;} else{$weight_net=$weight_kg;}          
                  $weight=$weight_net*1000;
                  $gm = ceil(($weight-500)/500);
                  $post['charged_weight']= $weight;
              
                  if($kg>0.5){$freight = $upto + ($weight_net -$kg)*$additional;}  
                  else if($kg<0.5){ $skg=$kg*1000;
                    $gm = ceil(($weight-$skg)/$skg);
                    $freight = $upto + $gm*$additional;                    
                  } 
                  else{
                    if($partner->id==10){                
                      if($weight<=3000){ $freight = $upto + $gm*$additional;}
                      else{ $freight = $upto + 5*$additional + ceil($weight/1000 - 3)*$additional;} 
                    }   
                    else if(strpos($partner->partner, 'Ecom')!==false){ 
                         if($weight<=4000){ $freight = $upto + $gm*$additional ;}
                         else{ $freight = $upto + 7*$additional + ceil($weight/1000 - 4)*$area->dto ;} 
                    } 
                    else if($weight>500){    $freight = $upto + $gm*$additional;}
                    else {   $freight = $upto ;} 
                  }   
                  
                  if($post['insurance']=='Yes'){$insurance=$post['total_amount']/100;} else{$insurance=0;}
                        
                  $b2cfuel = $this->supportmodel->search('b2cfuel',array('login_id'=>$this->session->userdata('login_id')));
                  if(!empty($b2cfuel) && $partner->id!='13'){$fuel = $freight*$b2cfuel->per/100;}           
                  else{  $fuel = $freight*$partner->fuel/100;}
           
                 $total_freight = $rto = $freight + $fuel;  
                  
                  if($mode=='To-Pay'){$cod_amount= $total_freight;}
                  else if($mode=='Franchise-ToPay'){$cod_amount= $total_freight + $post['profit'];}
                  else {$cod_amount=$post['cod_amount'];}
                        
                  if($mode!='Prepaid'){ 
                     $cod = $cod_amount*$partner->percentage/100;
                     if($cod>$partner->charge){$cod_charge=$cod;}else{$cod_charge=$partner->charge;}
                  } else {$cod_charge=0;}
           
                  $subtotal = $total_freight + $cod_charge + $insurance;
                           
                  if($this->user->gstpre=='No'){$gst=0;} else {   $gst = $subtotal*$this->user->gstpercentage/100;}
                  $total = $subtotal + $gst;  
                  $post['ship_with'] =$partner->id;
                  $post['zone'] =$zone;
                  $post['rto'] =$rto;
                  $post['total'] = $post['lastpay'] =$total;
                  $post['freight'] =$total_freight;
                  
                  if($mode=='To-Pay'){ $post['payment_mode']='COD'; $post['topay']='Yes'; $post['ftopay']=''; $post['cod_amount']= $total;}
                  else if($mode=='Franchise-ToPay'){ $post['payment_mode']='COD'; $post['ftopay']='Yes'; $post['topay']=''; $post['cod_amount']= $total + $post['profit'];  }
                  else if($mode=='COD'){ $post['payment_mode']='COD'; $post['ftopay']='';$post['topay']=''; }
                  else {$post['payment_mode']=$mode; $post['ftopay']=''; $post['topay']=''; $post['cod_amount']= 0;} 
                  
                  if($wallet_amount<$post['total']  && $wallet_amount<0 && $this->user->b2c_wallet=='Prepaid' && $mode!='Franchise-ToPay' && $mode!='To-Pay'){  
                       $msg= '<h6 class="text-center mb-3" style="color:red"><b>Insufficient Balance</b></h6><h6 class="mb-3"><b>Payable Amount : '.round($post['total'],2).'</b></h6><a href="'.base_url().'wallet/recharge" target="_blank" class="btn btn-success">Recharge Now</a><br>';
                  }
                  else{
                      $post['date'] = date('Y-m-d H:i:s');   
                      if(strpos($partner->partner, 'Xpressbees')!==false){
                        if($post['payment_mode']=='Prepaid'){$order_amt=$post['total_amount'];}else {$order_amt=$post['cod_amount'];}
                          if($partner->client!='Prepaid'){                            
                            $bussname= $partner->business;
                            $apiurl ='https://apishipmentmanifestation.xbees.in/shipmentmanifestation/forward';
                            $xpress = $this->supportmodel->search('xprestoken',array('title'=>$partner->username));
                            $token = 'token: '.$xpress->token;
                            $vol =0;
                            $w = (float)$post['width']*(float)$post['length'] * (float)$post['height']/5000;
                            $vol = $post['count']*$w + $vol;  
                            if(!empty($post['seller_tin'])){$segst='Yes';}else{$segst='No';}
                            $tax = round(($post['total_amount']*.18),2);
                            $params = array(
                                'AirWayBillNO' =>'',
                                'BusinessAccountName' =>$bussname,
                                'OrderNo' => $post['order_id'],
                                'SubOrderNo' => $post['order_id'],
                                'OrderType' => $post['payment_mode'],
                                'CollectibleAmount' => floatval($order_amt),
                                'DeclaredValue' => floatval($post['total_amount']),
                                'PickupType' =>'Vendor',
                                'Quantity' =>'1',
                                'ServiceType'=>'SD',
                                'DropDetails' => array(
                                    'Addresses'=>array(array('Address'=>$post['address'],'City'=>$post['city'],'EmailID'=>$post['email'],'Name'=>$post['name'],'State'=>$post['state'],'PinCode'=>$post['pin'],'Type'=>'Primary')),
                                    'ContactDetails'=>array(array('PhoneNo'=>$post['phone'],'Type'=>'Primary','VirtualNumber'=>null))
                                ),
                                'PickupDetails' => array(
                                    'Addresses'=>array(array('Address'=>$pickway->address,'City'=>$pickway->city,'EmailID'=>$this->user->email,'Name'=>$pickway->name,'State'=>$pickway->state,'PinCode'=>$pickway->pincode,'Type'=>'Primary')),
                                    'ContactDetails'=>array(array('PhoneNo'=>$pickway->phone,'Type'=>'Primary','VirtualNumber'=>null)),
                                    'PickupVendorCode'=> 'ORUF1THL3Y0SJ'
                                ),
                                'RTODetails' => array(
                                    'Addresses'=>array(array('Address'=>$pickway->address,'City'=>$pickway->city,'EmailID'=>$this->user->email,'Name'=>$pickway->name,'State'=>$pickway->state,'PinCode'=>$pickway->pincode,'Type'=>'Primary')),
                                    'ContactDetails'=>array(array('PhoneNo'=>$pickway->phone,'Type'=>'Primary','VirtualNumber'=>null))
                                ),
                                'ManifestID'=>$post['order_id'],
                                'SenderName'=>$post['seller_name'],
                                'IsEssential'=>false,
                                'IsSecondaryPacking'=>false,
                                'PackageDetails'=>array(
                                    'Dimensions'=>array('Length' => $post['length'],'Width' => $post['width'],'Height' => $post['height'],),
                                    'Weight'=>array('BillableWeight' => floatval($post['charged_weight']/1000),'PhyWeight' => floatval($post['weight']/1000),'VolWeight' => floatval($vol))  
                                ),
                                'GSTMultiSellerInfo' => array(array(
                                    'BuyerGSTRegNumber'=>null,
                                    'EBNExpiryDate'=>null,
                                    'EWayBillSrNumber'=>$post['ewbn'],
                                    'InvoiceDate'=>date('d-m-Y'),
                                    'InvoiceNumber'=>$post['seller_inv'],
                                    'InvoiceValue'=>$post['total_amount'],
                                    'IsSellerRegUnderGST'=>$segst,
                                    'ProductUniqueID'=> null,
                                    'SellerAddress'=>$post['seller_add'],
                                    'SellerGSTRegNumber'=>$post['seller_tin'],
                                    'SellerName'=>$post['seller_name'],
                                    'SellerPincode'=>$this->user->pincode,
                                    'SupplySellerStatePlace'=>$this->user->state,
                                    'HSNDetails'=>array(array(
                                        'ProductCategory'=>$post['products_desc'],
                                        'ProductDesc'=>$post['products_desc'],
                                        'CGSTAmount'=>null,
                                        'Discount'=>null,
                                        'GSTTaxTotal'=>$tax,
                                        'HSNCode'=>$post['hsn_code'],
                                        'ProductQuantity'=>$post['quantity'],
                                        'TaxableValue'=>$post['total_amount']
                                    ))
                                    ))
                                );
                            $data_json = json_encode($params);  
                            $output = $this->curl_post($apiurl, '', $data_json,$token);
                            if($output['ReturnCode']==100){
                                $post['waybill'] = $output['AWBNo']; 
                                 $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>'; 
                                $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
                            }
                            else {
                                $msg = '<h6 class="text-center mb-3" style="color:red">'.$output['ReturnMessage'].'</h6>';
                                $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';                                
                            }                
                          }
                          else{
                            $apiurl = 'https://shipment.xpressbees.com/api/shipments2';                          
                            $xpress = $this->supportmodel->search('xprestoken',array('title'=>$partner->username));
                            $token = 'Token '.$xpress->token;
                            $courier_id = $partner->api;
                           
                            $params = array(
                             'order_number' => $post['order_id'],
                             'payment_type' => strtolower($post['payment_mode']), 
                             'order_amount' => $order_amt,
                             'package_weight' => $post['weight'],
                             'package_length' => $post['length'],  
                             'package_breadth' => $post['width'],
                             'package_height' => $post['height'],
                             'request_auto_pickup' => 'yes',
                             'consignee' => array('name'=>$post['name'],'address'=>$post['address'],'city'=>$post['city'],'state'=>$post['state'],'pincode'=>$post['pin'],'phone'=>$post['phone']),
                             'pickup' => array('warehouse_name'=>$pickway->nickname,'name'=>$pickway->name,'address'=>$pickway->address,'city'=>$pickway->city,'state'=>$pickway->state,'pincode'=>$pickway->pincode,'phone'=>$pickway->phone),
                             'order_items' => array(array('name'=>$post['products_desc'],'qty'=>$post['quantity'],'price'=>$post['total_amount'])), 
                             'courier_id' => $courier_id);
                             $data_json = json_encode($params);  
                             $output = $this->curl_post($apiurl, $token, $data_json);
               
                             if($output['status'] && array_key_exists("status",$output)){
                                $post['waybill'] = $output['data']['awb_number']; 
                                $post['order_pk'] = $output['data']['shipment_id']; 
                                $post['img_link'] = $output['data']['label'];                 
                 
                                $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>'; 
                                $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
                             }
                             else { 
                                 $msg = '<h6 class="text-center mb-3" style="color:red">'.$output['message'].'</h6>';
                                 $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
                              }
                           }  
                        }
                      else if(strpos($partner->client, 'Intargos')!==false){ 
                          $carrier_id = str_replace('Intargos-','',$partner->client);
                          $warehouse= str_replace(' ','-',trim($pickway->nickname).$pickway->id);
                          $htoken = "signature: ".$partner->api;
                          $url= 'https://app.intargos.com/Api/GetWarehouseDetails?warehouse_title='.$warehouse;
                          $result = $this->curl_get($url,'',$htoken); 
                          $address_id='';
                          if($result['status']){ $address_id = $result['warehouse_details']['address_id']; }
                          else{
                            $url='https://app.intargos.com/api/AddWarehouse';
                            $params = array(
                             'address_title' => $warehouse,
                             'addressee' => $pickway->name, 
                             'full_address' => $pickway->address,
                             'phone' => $pickway->phone,
                             'pincode' => $pickway->pincode
                            );
                            $dataj = json_encode($params); 
                            $out = $this->curl_post($url, '', $dataj,$htoken);
                            if($out['status']){ $address_id = $out['address_id'];}
                          }   
                          if(!empty($address_id)){
                            if($post['payment_mode']=='Prepaid'){ $paymentType = 'PPD'; $cod=0;}
                            else {$paymentType = 'COD'; $cod = $post['cod_amount'];}
                            if($post['total_amount']>=50000){$ewy=$post['ewbn'];}else{$ewy='';}
                            $apiurl1='https://app.intargos.com/api/CreateOrder';
                            $params1 = array(
                             'consignee_name' => $post['name'],
                             'consignee_mobile' => $post['phone'], 
                             'consignee_phone' => $post['phone'],
                             'consignee_emailid' => $post['email'],
                             'consignee_address1' => $post['address'],
                             'consignee_address2' => '',
                             'address_type' => '',
                             'consignee_pincode' => $post['pin'],
                             'consignee_city' => $post['city'],
                             'consignee_state' => $post['state'],
                             'consignee_country' => 'India',
                             'invoice_number' => $post['seller_inv'],
                             'payment_mode' => $paymentType,
                             'express_type' => 'surface',
                             'is_ndd' => 0,
                             'order_amount' => floatval($post['total_amount']),
                             'cod_amount' => $cod,
                             'shipment_weight' => floatval($post['weight']/1000),
                             'shipment_length' => $post['length'],
                             'shipment_width' => $post['width'],
                             'shipment_height' => $post['height'],
                             'pick_address_id' => $address_id,
                             'return_address_id' => $address_id,
                             'seller_id' => '',
                             'ewaybill_number' => $ewy,
                             'carrier_id'=>$carrier_id,
                             'products' => array(array(
                               'product_name'=> $post['products_desc'],
                               'product_quantity'=> floatval($post['quantity']),
                               'product_value'=> floatval($post['total_amount']),
                               'product_category'=> '',
                               'product_description'=> floatval($post['total_amount']),
                               'product_sku'=> '',
                               'product_hsnsac'=> '',
                               'product_taxper'=> ''
                              )));
                            $data_json = json_encode($params1);  
                            $output = $this->curl_post($apiurl1, '', $data_json,$htoken);
                            if($output['status']){
                              $post['waybill'] = $output['waybill']; 
                              $post['img_link'] = 'intargos'; 
                              $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>'; 
                              $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';                        
                            }
                            else{
                                $msg = '<h6 class="text-center mb-3" style="color:red">'.$output['response'].'</h6>';
                                $button = '<button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>';
                            }
                          }
                          else{
                            $msg = '<h6 class="text-center mb-3" style="color:red">Invalid Info</h6>'; 
                            $button = '<button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>';
                          }                          
                       }  
                      else if(strpos($partner->partner, 'Shree Maruti')!==false){ 
                          if($post['payment_mode']=='Prepaid'){ $paymentType = 'ONLINE'; $paymentStatus='PAID'; $amt = $post['total_amount']; }
                          else {$paymentType = 'COD';  $paymentStatus='PENDING'; $amt = $post['cod_amount'];}
                          
                          $dimensions= array();      
                          $dval = round(($post['total_amount']),2);
                          $item2 =   array ('name'=>$post['products_desc'],'price'=>floatval($post['total_amount']), 'weight' => (float)$post['weight'],'quantity'=>floatval(1),'sku'=>$post['hsn_code'],'unitPrice' => (float)$dval);
                          array_push($dimensions, $item2);
                
                        $apiurl = 'https://apis.delcaper.com/fulfillment/public/seller/order/ecomm/push-order';
                         $xpress = $this->supportmodel->search('xprestoken',array('title'=>$partner->username));
                         $accesstoken = 'Bearer '.$xpress->token;
                         $params =array(
                             'orderId'=>$post['order_id'],
                             'orderSubtype'=> 'FORWARD',
                             'orderCreatedAt' => date('Y-m-d\TH:i:s'),
                             'currency'=> 'INR',
                             'amount' => floatval($amt),
                             'weight' =>floatval($post['weight']),
                             'lineItems'=>$dimensions,
                             'paymentType'=> $paymentType,
                             'paymentStatus' => $paymentStatus,
                             'shippingAddress'=>array(
                                 'name'=>$post['name'],
                                 'phone'=>$post['phone'],
                                 'address1'=>$post['address'],
                                 'address2'=>'',
                                 'city'=>$post['city'],
                                 'state'=>$post['state'],
                                 'country'=>'India',
                                 'zip'=>$post['pin']  
                              ),
                              'billingAddress'=>array(
                                  'name'=>$post['name'],
                                  'phone'=>$post['phone'],
                                  'address1'=>$post['address'],
                                  'address2'=>'',
                                  'city'=>$post['city'],
                                  'state'=>$post['state'],
                                  'country'=>'India',
                                  'zip'=>$post['pin']                           
                              ),
                              'pickupAddress' =>array(
                                  'name'=>$pickway->name,
                                  'phone'=>$pickway->phone,
                                  'address1'=>$pickway->address,
                                  'address2'=>'',
                                  'city'=>$pickway->city,
                                  'state'=>$pickway->state,
                                  'country'=>'India',
                                  'zip'=>$pickway->pincode                            
                              ),
                              'returnAddress' =>array(
                                  'name'=>$pickway->name,
                                  'phone'=>$pickway->phone,
                                  'address1'=>$pickway->address,
                                  'address2'=>'',
                                  'city'=>$pickway->city,
                                  'state'=>$pickway->state,
                                  'country'=>'India',
                                  'zip'=>$pickway->pincode                            
                               ),
                               'deliveryPromise'=>'SURFACE',
                               'length' => floatval($post['length']),
                               'width' => floatval($post['width']),
                               'height' => floatval($post['height'])
                              );
                           //   print_r($params);
                              $data_json = json_encode($params);  
                              $output = $this->curl_post($apiurl, $accesstoken, $data_json,'');
                           //   print_r($output);
                              if(array_key_exists("status",$output) && $output['status']==200){
                                  $post['waybill'] = $output['data']['awbNumber']; 
                                  $post['tracking_id'] = $output['data']['cAwbNumber']; 
                                  $post['img_link'] = 'Maruti';  
                                  
                                  $url='https://apis.delcaper.com/fulfillment/public/seller/order/create-manifest';
                                  $param =array('awbNumber'=>array($output['data']['awbNumber']),'cAwbNumber'=>array($output['data']['cAwbNumber']));
                                  $datajs = json_encode($param);  
                                  $output1 = $this->curl_post($url, $accesstoken, $datajs,'');
                                  if(array_key_exists("status",$output1) && $output1['status']==200){  $post['order_pk'] = $output1['data'][0]['manifestId'];  }
                                       $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>'; 
                                       $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
                                  }
                                  else {  
                                      if(is_array($output['message'])){ $tt ='';foreach($output['message'] as $ou){ $tt.=', '.$ou;} }
                                      else {$tt=$output['message'];}    
                                      $msg = '<h6 class="text-center mb-3" style="color:red">'.$tt.'</h6>';
                                      $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
                                  }
                        }
                      else if(strpos($partner->partner, 'Ekart')!==false){
                            if($partner->partner=='Ekart Express'){$service_code='REGULAR';}
                            else {$service_code='ECONOMY';}
                            $tlen = strlen($post['address']);
                            if($tlen>200){$address1= substr($post['address'],0,200);$address2= substr($post['address'],200,255);}
                            else {$address1= $post['address'];$address2='';} 
                            
                            $flen = strlen($pickway->address);
                            if($flen>220){$paddress1= substr($pickway->address,0,200);$paddress2= substr($pickway->address,200,255);}
                            else{$paddress1= $pickway->address;$paddress2= '';}
                  
                            if(!empty($post['seller_tin'])){$sgst=$post['seller_tin'];}
                            else {$sgst = $this->user->gst;}
                    
                            if($mode=='Prepaid'){ $emode= 'P';$cod_amt=0;}
                            else {$emode= 'C'; $cod_amt=$post['cod_amount'];}
              
                            $ecode =$partner->client;
                            $b2c= $this->supportmodel->search('b2c_waybills',"waybill like '%".$ecode."%'");
                            if($b2c){$id = substr($b2c->waybill,4,10) +1;}
                            else { $id= 1 ;}
                            $awb= $ecode.$emode.sprintf("%010d", $id);
                            
                            $params = array(
                                'client_name'=>$ecode,
                                'goods_category' =>'ESSENTIAL',
                                'services'=>array(array(
                                    'service_code'=>$service_code,
                                    'service_details'=>array(array(
                                        'service_leg'=>'FORWARD',
                                        'service_data'=>array(
                                            'service_types'=>array(
                                                array('name'=>'regional_handover','value'=>true)
                                            ),
                                            'vendor_name'=>'Ekart',
                                            'amount_to_collect'=> $cod_amt,
                                            'dispatch_date'=> date('Y-m-d H:i:s'),
                                            'customer_promise_date'=> '',
                                            'delivery_type'=> 'SMALL',
                                            'source'=>array(
                                                'address'=>array(
                                                    'first_name'=> $pickway->name,
                                                    'address_line1'=> $paddress1,
                                                    'address_line2'=> $paddress2,
                                                    'pincode'=> $pickway->pincode,
                                                    'city'=> $pickway->city,
                                                    'state'=> $pickway->state,
                                                    'primary_contact_number'=> $pickway->phone,
                                                    'email_id'=> $this->user->email
                                                )
                                            ),
                                            'destination'=>array(
                                                'address'=>array(
                                                    'first_name'=> $post['name'],
                                                    'address_line1'=> $address1,
                                                    'address_line2'=> $address2,
                                                    'pincode'=> $post['pin'],
                                                    'city'=> $post['city'],
                                                    'state'=> $post['state'],
                                                    'primary_contact_number'=> $post['phone'],
                                                    'email_id'=> $post['email']
                                                )
                                            ),
                                            'return_location'=>array(
                                                'address'=>array(
                                                    'first_name'=> $pickway->name,
                                                    'address_line1'=> $paddress1,
                                                    'address_line2'=> $paddress2,
                                                    'pincode'=> $pickway->pincode,
                                                    'city'=> $pickway->city,
                                                    'state'=> $pickway->state,
                                                    'primary_contact_number'=> $pickway->phone,
                                                    'email_id'=> ''
                                                )
                                            )
                                        ),
                                        'shipment'=>array(
                                            'tracking_id'=> $awb,
                                            'shipment_value'=>$post['total_amount'],
                                            'shipment_dimensions'=>array(
                                                'length'=>array('value'=>$post['length']),
                                                'breadth'=>array('value'=>$post['width']),
                                                'height'=>array('value'=>$post['height']),
                                                'weight'=>array('value'=>floatval($post['weight']/1000)),
                                            ),
                                            'return_label_desc_1'=> "",
                                            'return_label_desc_2'=> "",
                                            'shipment_items'=>array(array(
                                                'product_title'=> $post['products_desc'],
                                                'quantity'=> 1, 
                                                'seller_details'=> array(
                                                    'seller_reg_name'=> "Seller Registered Legal Name",
                                                    'gstin_id'=> $sgst
                                                ),
                                                'hsn'=> $post['hsn_code'],
                                                'ern'=> $post['ewbn'],
                                                'discount'=> 0,
                                                'item_attributes'=>array(
                                                    array('name'=>'order_id','value'=>$post['order_id']),
                                                    array('name'=>'invoice_id','value'=>$post['seller_inv']),
                                                ),
                                                'handling_attributes'=>array(
                                                    array('name'=>'isFragile','value'=>false),
                                                    array('name'=>'isDangerous','value'=>false),
                                                )
                                            ))
                                        ) 
                                    ))
                                ))
                            );
                            $data_json = json_encode($params);  
                            $apiurl = 'https://api.ekartlogistics.com/v2/shipments/create';
                            $ekart = $this->supportmodel->search_col('xprestoken','token',array('title'=>$partner->client));
                            $token = $ekart->token;
                            $htoken = "HTTP_X_MERCHANT_CODE: ".$ecode;
                            $output = $this->curl_post($apiurl, $token,$data_json,$htoken); 
                            if(array_key_exists("response",$output) && $output['response'][0]['status']=='REQUEST_REJECTED'){  
                                $msg = '<h6 class="text-center mb-3" style="color:red">'.$output['response'][0]['message'][0].'</h6>';
                                $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
                            }
                            else { 
                                $post['waybill'] = $awb;
                                $post['img_link'] = 'Ekart'; 
                                $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>'; 
                                $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
                            }
                        }
                      else if(strpos($partner->partner, 'DTDC')!==false){
                            if($post['payment_mode']=='Prepaid'){$cash = '';}else {$cash = 'cash';}
                            $tlen = strlen($post['address']);
                            if($tlen>60){$shipto1=substr($post['address'],0,60); $shipto2= substr($post['address'],60,100);}
                            else {$shipto1 = $post['address']; $shipto2='';} 
                   
                            $flen = strlen($pickway->address);
                            if($flen>60){$shipfrom1=substr($pickway->address,0,60); $shipfrom2= substr($pickway->address,60,100);}
                            else {$shipfrom1 = $pickway->address; $shipfrom2='';} 
                
                            $apiurl = 'https://dtdcapi.shipsy.io/api/customer/integration/consignment/softdata';
                            $token = 'api-key: '.$partner->api;      
                            if($partner->partner=='DTDC' || $partner->partner=='DTDC 2Kg'){$code='GL7718';}
                            else {$code= 'GL5143';}
               
                            $params =array(
                            'consignments'=>array(array(
                            'customer_code'=>$code,
                            'reference_number' =>'',
                            'service_type_id'=>$partner->client,
                            'load_type'=> 'NON-DOCUMENT',
                            'consignment_type' => 'Forward',
                            'description'=>$post['products_desc'],
                            'dimension_unit'=>'cm',
                            'length' => $post['length'],
                            'width' => $post['width'],
                            'height' => $post['height'],
                            'weight_unit'=>'kg',
                            'weight' =>floatval($post['weight']/1000),
                            'declared_value'=>$post['total_amount'],
                            'cod_collection_mode' => $cash,
                            'cod_amount' =>$post['cod_amount'],
                            'commodity_id' =>$post['products_desc'],
                            'invoice_number'=>$post['seller_inv'],
                            'invoice_date' => date('d M Y'),
                            'num_pieces'=>1,
                            'customer_reference_number'=>$post['order_id'],
                            'origin_details' =>array(
                              'name'=>$pickway->name,
                              'phone'=>$pickway->phone,
                              'address_line_1'=>$shipfrom1,
                              'address_line_2'=>$shipfrom2,
                              'pincode'=>$pickway->pincode,
                              'city'=>$pickway->city,
                              'state'=>$pickway->state
                            ),
                            'return_details' =>array(
                              'name'=>$pickway->name,
                              'phone'=>$pickway->phone,
                              'address_line_1'=>$shipfrom1,
                              'address_line_2'=>$shipfrom2,
                              'pincode'=>$pickway->pincode,
                              'city'=>$pickway->city,
                              'state'=>$pickway->state
                            ),
                            'destination_details'=>array(
                              'name'=>$post['name'],
                              'phone'=>$post['phone'],
                              'address_line_1'=>$shipto1,
                              'address_line_2'=>$shipto2,
                              'pincode'=>$post['pin'],
                              'city'=>$post['city'],
                              'state'=>$post['state']
                            )
                           )));               
                           $data_json = json_encode($params);  
                           $output = $this->curl_post($apiurl, '', $data_json,$token);
                      //     print_r($output);
                           if(array_key_exists("status",$output) && array_key_exists("data",$output) && $output['status']=='OK' && $output['data'][0]['success']){
                               $post['waybill'] = $output['data'][0]['reference_number']; 
                               $post['order_pk'] = $output['data'][0]['pieces'][0]['reference_number']; 
                               $post['img_link'] = 'DTDC';  
                               foreach ($output['data'][0]['pieces'] as $piece){
                                  if(empty($post['tracking_id'])){$post['tracking_id']= $piece['reference_number'];}
                                  else{$post['tracking_id'].=','.$piece['reference_number'];}
                              }
                              $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>'; 
                              $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
                            }
                            else { 
                                if(!empty($output['data'][0]['reason'])){$t=$output['data'][0]['reason'];} else {$t=$output['error']['message'];}            
                                $msg = '<h6 class="text-center mb-3" style="color:red">'.$t.'</h6>';
                                $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
                            }
                        }
                      else if(strpos($partner->partner, 'Ecom')!==false){  
                            if($post['payment_mode']=='Prepaid'){$ptype = 'PPD';}else {$ptype = 'COD';}  
                            $data =array('username' => $partner->client,'password' => $partner->api,'count' => '1','type'=>$ptype);
                            $url = 'https://api.ecomexpress.in/apiv2/fetch_awb/'; 
                            $put = $this->ecom_post($url,$data);
                            if(!empty($put) && $put['success']){
                                $awb = $put['awb'][0];         
                                $tlen = strlen($post['address']);
                                if($tlen>200){$shipto1=substr($post['address'],0,200); $shipto2= substr($post['address'],200,200);}
                                else {$shipto1 = $post['address']; $shipto2='';} 
                   
                                $flen = strlen($pickway->address); 
                                if($flen>200){$shipfrom1=substr($pickway->address,0,200); $shipfrom2= substr($pickway->address,200,200);}
                                else {$shipfrom1 = $pickway->address; $shipfrom2='';} 
                   
                                 $vol =0;
                                 $w = (float)$post['width']*(float)$post['length'] * (float)$post['height']/5000;
                                 $vol = $post['count']*$w + $vol;  
                        
                                if(!empty($post['seller_tin'])){$sgst=$post['seller_tin'];}
                                 else {$sgst = $this->user->gst;}
                    $params =array(array(
                        'AWB_NUMBER'=>"$awb",
                        'ORDER_NUMBER' =>$post['order_id'],
                        'PRODUCT'=>$ptype,
                        'CONSIGNEE'=> $post['name'],
                        'CONSIGNEE_ADDRESS1'=> $shipto1,
                        'CONSIGNEE_ADDRESS2'=> $shipto2,
                        'CONSIGNEE_ADDRESS3'=> $post['city'],
                        'DESTINATION_CITY'=> $post['city'],
                        'PINCODE'=> $post['pin'],
                        'STATE'=> $post['state'],
                        'MOBILE' => $post['phone'],
                        'TELEPHONE' => $post['phone'],
                        'ITEM_DESCRIPTION'=>$post['products_desc'],
                        'PIECES'=>$post['quantity'],
                        'COLLECTABLE_VALUE' =>$post['cod_amount'],
                        'DECLARED_VALUE'=>$post['total_amount'],
                        'ACTUAL_WEIGHT' =>floatval($post['weight']/1000),
                        'VOLUMETRIC_WEIGHT' =>floatval($vol),
                        'LENGTH' => $post['length'],
                        'BREADTH' => $post['width'],
                        'HEIGHT' => $post['height'],
                        'PICKUP_NAME'=>$pickway->name,
                        'PICKUP_ADDRESS_LINE1'=>$shipfrom1,
                        'PICKUP_ADDRESS_LINE2'=>$shipfrom2,
                        'PICKUP_PINCODE'=>$pickway->pincode,
                        'PICKUP_PHONE'=>$pickway->phone,
                        'PICKUP_MOBILE'=>$pickway->phone,
                        'RETURN_NAME'=>$pickway->name,
                        'RETURN_ADDRESS_LINE1'=> $shipfrom1,
                        'RETURN_ADDRESS_LINE2'=> $shipfrom2,
                        'RETURN_PINCODE'=>$pickway->pincode,
                        'RETURN_PHONE'=>$pickway->phone,
                        'RETURN_MOBILE'=>$pickway->phone,                         
                        'DG_SHIPMENT'=> false,
                        'ADDITIONAL_INFORMATION'=>array(
                            'SELLER_GSTIN'=> $sgst,
                            'INVOICE_DATE' => date('d-m-Y'),
                            'INVOICE_NUMBER' =>$post['seller_inv'],
                            'GST_HSN' => $post['hsn_code'],
                            'GST_ERN' => $post['ewbn'],
                            'ESSENTIALPRODUCT' =>'Y',
                            'OTP_REQUIRED_FOR_DELIVERY'=>'Y'
                        )
                    ));               
                    $data_json = json_encode($params);
                    $data1 =array('username' => $partner->client,'password' => $partner->api,'json_input' => $data_json);
                  
                    $url1 = 'https://api.ecomexpress.in/apiv2/manifest_awb/'; 
                    $output = $this->ecom_post($url1,$data1);  
                    
                    if(array_key_exists("success",$output['shipments'][0]) && $output['shipments'][0]['success']){
                      $post['waybill'] = $output['shipments'][0]['awb']; 
                      $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>'; 
                      $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
                    }
                    else {           
                         if(array_key_exists("reason",$output['shipments'][0])){$er=$output['shipments'][0]['reason'];}else{$er='Failed from Ecom Side. Try later';}
                      $msg = '<h6 class="text-center mb-3" style="color:red">'.$er.'</h6>';
                       $button = '<button type="button" class="btn btn-secondary" data-dismiss="modal">OK</button>';
                    }                
                }
                else{
                   $msg = '<h6 class="text-center mb-3" style="color:red">Technical issue from ECOM Side</h6>';
                   $button = '<button type="button" class="btn btn-secondary" data-dismiss="modal">OK</button>';
                }               
            }
                      else if(strpos($partner->partner, 'Shadowfax')!==false){ 
                        $vol =0;
                        $w = (float)$post['width']*(float)$post['length']*(float)$post['height']/5000;
                        $vol = $post['count']*$w + $vol;  
                        $apiurl = $this->shadowurl.'v3/clients/orders/';
                        $token = 'Token '.$partner->api;
                        $order_service='regular';
                        $params = array(
                           'order_type' => 'marketplace',
                           'order_details' =>  array('client_order_id'=>$post['order_id'],'actual_weight'=>$post['weight'],'volumetric_weight'=>round($vol,2),'product_value'=>$post['total_amount'],'payment_mode'=>$post['payment_mode'],'cod_amount'=>$post['cod_amount'],'total_amount'=>$post['total_amount'],'eway_bill'=>$post['ewbn'],'order_service'=>$order_service),
                           'customer_details' => array('name'=>$post['name'],'contact'=>$post['phone'],'address_line_1'=>$post['address'],'city'=>$post['city'],'state'=>$post['state'],'pincode'=>$post['pin']),
                           'pickup_details' => array('name'=>$pickway->name,'contact'=>$pickway->phone,'address_line_1'=>$pickway->address,'city'=>$pickway->city,'state'=>$pickway->state,'pincode'=>$pickway->pincode),
                           'rts_details' => array('name'=>$pickway->name,'contact'=>$pickway->phone,'address_line_1'=>$pickway->address,'city'=>$pickway->city,'state'=>$pickway->state,'pincode'=>$pickway->pincode),
                           'product_details' => array(array('sku_name'=>$post['products_desc'],'hsn_code'=>$post['hsn_code'],'invoice_no'=>$post['seller_inv'],'price'=>$post['total_amount'],'seller_details'=>array('seller_name'=> $this->wconfig->company,'seller_address'=>$this->wconfig->state,'seller_state'=>$this->wconfig->state,'gstin_number'=>$this->wconfig->gst),'additional_details'=>array('quantity'=>1,'requires_extra_care'=>false))));
                        $data_json = json_encode($params);  
                        $output = $this->curl_post($apiurl, $token, $data_json);
                
                        if($output['message']=='Success'){
                            $post['waybill'] = $output['data']['awb_number']; 
                            $post['order_pk'] = $output['data']['id'];  
                            $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>'; 
                            $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
                        }
                        else {    
                            if(array_key_exists("message",$output)){ $message =$output['message'];} else {  $message =$output['errors'];}
                            $msg = '<h6 class="text-center mb-3" style="color:red">'.$message.'</h6>';
                            $button = '<button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>';
                        }
                      }
                      else { 
                           // api detail
                           $apiurl = 'https://track.delhivery.com/api/cmu/create.json'; 
                           $token = 'Token '.$partner->api;
                           $client = $partner->client;  
                           if(!empty($post['return_pin'])){
                             $return_phone= $post['return_phone'];
                             $return_pin= $post['return_pin'];
                             $return_add= $post['return_add'];
                             $return_city= $post['return_city'];
                             $return_state= $post['return_state'];
                           }
                           else {
                             $return_phone= $pickway->phone;
                             $return_pin= $pickway->pincode;
                             $return_add= $pickway->address;
                             $return_city= $pickway->city;
                             $return_state= $pickway->state;
                           }
                           //// order creation
                           $ashipment = array();
	                       $ashipment['return_name'] = $client;
                           $ashipment['return_pin'] = $return_pin;
                           $ashipment['return_add'] = $return_add;
	                       $ashipment['return_city'] = $return_phone;
                           $ashipment['return_phone'] = $return_phone;
                           $ashipment['return_state'] = $return_city;
                           $ashipment['return_country'] = 'India';                                                
	                       $ashipment['phone'] = $post['phone']; // consignee name
	                       $ashipment['order'] = $post['order_id']; // client order number
	                       $ashipment['products_desc'] = $post['products_desc'];
                           $ashipment['cod_amount'] = $post['cod_amount'];
                           $ashipment['name'] = $post['name'];
                           $ashipment['country'] = 'India';  
                           $ashipment['weight'] = $post['weight'];
	                       $ashipment['seller_inv_date'] = date('Y-m-d'); // ISO Format
                           $ashipment['order_date'] = $post['date']; // ISO Format
	                   $ashipment['payment_mode'] = $post['payment_mode'];
	                   $ashipment['total_amount'] = $post['total_amount']; // in INR
	                   $ashipment['seller_add'] = $post['seller_add']; 
                           $ashipment['ewbn'] = '';   
                           $ashipment['add'] = $post['address'];  
                           $ashipment['seller_name'] = $post['seller_name'];
	                   $ashipment['seller_inv'] = $post['seller_inv'];
                           $ashipment['seller_gst_tin'] = $post['seller_tin'];
                           $ashipment['pin'] = $post['pin'];
                           $ashipment['state'] = $post['state'];
                           $ashipment['quantity'] = $post['quantity'];
                           $ashipment['city'] = $post['city'];
                           $ashipment['waybill'] = '';
                           $ashipment['client'] = $client;
    	                   $shipments = array($ashipment);
                       
                           //------------ Add Pickup Location 
                           $pickupLocation = array();
                           $pickupLocation['add'] = $pickway->address;
                           $pickupLocation['city'] = $pickway->city;
                           $pickupLocation['country'] = 'India';
                           $pickupLocation['name'] = trim($pickway->nickname);
                           $pickupLocation['phone'] = $pickway->phone;
                           $pickupLocation['pin'] = $pickway->pincode;
                       
                           $package_data['pickup_location'] = $pickupLocation;
	                   $package_data['shipments'] = $shipments;	 
                           $params['format'] = 'json';
	                   $params['data'] = $package_data;
	                   $data_json = 'format=json&data='.json_encode($package_data);                        
                           $output = $this->curl_post($apiurl,$token,$data_json); 
                         
                           if($output['success']){
                            $post['waybill'] = $output['packages'][0]['waybill']; 
                            
                             ///---------Auto Pickup -------------///
                             $pickup['panel'] = $post['ship_with']; 
                             if(date('Hi')>1400){
                               $pickup['pickup_date'] = date('Y-m-d', strtotime('+1 days')); 
                               $pickup['pickup_time'] = '10:00:00';
                             }
                             else{
                               $pickup['pickup_date'] = date('Y-m-d'); 
                               $pickup['pickup_time'] = date('H:i:s', strtotime('+1 hour'));
                             }
                              $num = $this->supportmodel->getRows('pickup_request',array('panel'=>$pickup['panel'],'pickup_date'=>$pickup['pickup_date'],'login_id'=>$this->session->userdata('login_id')));
                             
                             if($num==0 && $partner->id!=46){
                               $pickup['pickup_point'] = $post['pickup']; 
                               $pickup['package_count'] = $post['quantity']; 
                               $pickup['login_id'] = $this->session->userdata('login_id');
                               $pickup['date'] = date('Y-m-d h:i:s');
                               $pickup['pickup_location'] = trim($pickway->nickname);
                              
                               $create_url= 'https://track.delhivery.com/fm/request/new/';   
                               $data = array('pickup_time'=> $pickup['pickup_time'], 'pickup_date'=> $pickup['pickup_date'],'pickup_location'=>$pickup['pickup_location'],'expected_package_count'=> $pickup['package_count']);  
                               $json = json_encode($data);
                                
                              $show  = $this->curl_post($create_url,$token,$json); 
                             $show['pr_exist']=1;
                               if(isset($show['pr_exist'])==1){         }
                               else {
                                 $pickup['pickup_id'] = $show['pickup_id'];
                                 $pickup['incoming_center_name'] = $show['incoming_center_name'];
                                 $pickup['pickup_date'] = $show['pickup_date'];
                                 $pickup['pickup_time'] = $show['pickup_time'];
                                $this->supportmodel->insert('pickup_request',$pickup);  
                               }
                              } 
                              $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>';
                              $button = '<a href="'.base_url("all/").'" class="btn btn-secondary">OK</a>';
                           }
                           else {   
                               if(sizeof($output['packages'])>0){$e =$output['packages'][0]['remarks'][0];}else{$e='';}
                              $msg = '<h6 class="text-center mb-3" style="color:red">'.$output['rmk'].'<br>'.$e.'</h6>';  
                            $button = '<button type="button" class="btn btn-secondary" data-dismiss="modal">OK</button>';
                           }
                       }
                      
                       if(!empty($post['waybill'])){
                          $this->supportmodel->insert('b2c_waybills',$post);
                          if($this->user->b2c_wallet=='Prepaid' && $mode!='Franchise-ToPay' && $mode!='To-Pay'){ 
                             $wdata['login_id'] =$this->session->userdata('login_id');
                             $wdata['amount'] = '-'.$post['total']; 
                             $wdata['reason'] = "Debit For Order Creation AWB No : ".$post['waybill'];
                             $wdata['status'] = 'Confirm';
                             $wdata['order_id'] = $post['order_id'];
                             $wdata['add_by'] = 'Self';
                             $wdata['date'] = date('Y-m-d H:i:s');
                             $this->supportmodel->insert('wallet',$wdata); 
                          }
                          $insertCount++;
                        $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Added Order</h6>';
                        $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
                       }
                    }
                    $notAddCount = ($rowCount - $insertCount);
                    $msg.= 'Imported successfully. Total Orders ('.$rowCount.') | Inserted ('.$insertCount.') |  Not Inserted ('.$notAddCount.')';
                    $button = '<a href="'.base_url("all/").'" class="btn btn-primary">OK</a>';
                }                
                  else{
                    $msg = '<p class="red">Pincode is not serviceable</p>';
                    $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
                  }
                 }
                 else {
                     $msg = '<p class="red">Wrong Partner Name</p>';
                    $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
                 }
              }   
              else{
                  $field='';
                   if(empty($row) ){$field='empty row';}
           else if(empty($row[30])){$field='length';}
           else if(empty($row[31])){$field='width';}
           else if(empty($row[32])){$field='height';}
           else if(empty($row[13])){$field='description';}
           else if(empty($row[11])){$field='total amt';}
            else if(empty($row[10])){$field='weight';}
           else if(empty($row[29])){$field='partner';}
           else if(empty($row[1])){$field='pincode';}
           else if(empty($row[2])){$field='state';}
                 $msg = '<p class="red">'.$field.' Missing Parameters</p>';
                 $button = '<button type="button" class="btn btn-secondary" data-dismiss="modal">OK</button>';
               }
	      $rowCount = $rowCount + 1;               
           }
        }
        else{
           $msg = '<p class="red">Error on file upload, please try again.</p>';
           $button = '<button type="button" class="btn btn-secondary" data-dismiss="modal">OK</button>';
        }
     }
     else{
        $msg = '<p class="red">Invalid file, please select only CSV file.</p>';
        $button = '<button type="button" class="btn btn-secondary" data-dismiss="modal">OK</button>';
     } 
     echo '<div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title"><strong> Order Info</strong></h4>
                </div>             
                <div class="modal-body">
                  <div class="row">
                    <div class="col-lg-12">     
                       <div class="form-group">'.$msg.'</div>
                    </div>                       
                  </div>    
                </div>
                <div class="modal-footer">'.$button.'</div>            
             </div>';
  }
  
    public function file_check($str){
      $allowed_mime_types = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
      if(isset($_FILES['file']['name']) && $_FILES['file']['name'] != ""){
       $mime = get_mime_by_extension($_FILES['file']['name']);
       $fileAr = explode('.', $_FILES['file']['name']);
       $ext = end($fileAr);
       if(($ext == 'csv') && in_array($mime, $allowed_mime_types)){ return true;}
       else{ $this->form_validation->set_message('file_check', 'Please select only CSV file to upload.');  return false;}
     }
     else{ $this->form_validation->set_message('file_check', 'Please select a CSV file to upload.');  return false; }
    }
     public function shipping_partners(){
        $this->upper('Shipping Partners');
        $url = 'https://b2b.truxcargo.com/api/orderb2c/vendor';
        $key['res'] = $this->curl_get($url,'');
        $this->load->view('shipping_partners',$key);
        $this->load->view('footer'); 
    }
    public function bulk_slip($panel,$count=0){ 
        $this->upper('Bulk Shipping Label'); 
        $condition = "login_id = '".$this->session->userdata('login_id')."' and status='Manifested' and ship_with='".$panel."' ";
                
        $total  = $this->supportmodel->getRows('b2c_waybills',$condition);
        $data['total'] = $total;
        $per=15;
        $config = array();
        $config["base_url"] = base_url()."orderb2c/bulk_slip/";
        $config["total_rows"] = $total;
        $config["per_page"] = $per;
        $config["uri_segment"] = 4;    
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        
        $data['b2c'] = $this->supportmodel->show_limit_col('b2c_waybills','waybill,pickup,date,ship_with,id,payment_mode,topay,ftopay,name,state,pin,quantity',$config["per_page"], $page,'DESC',$condition); 
        $data['partner']= function($id){
           $p = $this->supportmodel->find_col('partner','partner',$id);   
           return $p->partner;
        };
        $data['origin']= function($id){
           $p = $this->supportmodel->find_col('pickup','nickname,pincode,state',$id);
            return $p->nickname.'<br> '.$p->state.'-'.$p->pincode;
        };
        $this->load->view('bulk_slip_b2c', $data);   
        $this->load->view('footer');   
    } 
 }                            