 <?php include("Secure.php");
class Order extends Secure{
    function __construct() {
        parent::__construct();
     }

    public function bulk_order(){
        $this->upper('Bulk Order');
        $key['pickup'] = $this->supportmodel->show_condition('pickup','ASC',array('login_id'=> $this->session->userdata('login_id')));
        $this->load->view('bulk_order',$key);
        $this->load->view('footer');
    }

    public function add_bulk(){
        $post['login_id'] = $this->session->userdata('login_id');
        $post['pickup'] = $this->input->post('pickup');
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        $msg='';
        if($this->form_validation->run() == true){
           $insertCount = $updateCount = $rowCount = $notAddCount = 0;
           if(is_uploaded_file($_FILES['file']['tmp_name'])){
              $file = $_FILES['file']['tmp_name'];
	          $handle = fopen($file, "r");
              $suffix=$this->suffix($this->session->userdata('login_id'));
 	          while(($row = fgetcsv($handle, 1000, ",")) !== false){
		        if($rowCount<>0 && !empty($row)){
                    $post['description'] = $row[15];
                    $weight1 =  $post['weight'] = $row[8];
                    $post['order_id'] = $row[9];
                    $post['qty'] = $row[10];
                    $post['count'] = $row[11];
                    $post['length'] = $row[13];
                    $post['height'] = $row[14];
                    $post['width'] = $row[12];
                    $post['ewaybill'] = $row[22];
                    $post['insurance'] = $row[23];
                    $post['profit'] = $row[24];
                    $post['n_value'] =  $row[21];
                    $post['inv'] = $row[20];
                    $post['hsn'] = $row[25];
                    $post['seller_gst_tin'] = $row[18];
                    $post['consignee_gst_tin'] = $row[19];
                    $post['date'] = date('Y-m-d H:i:s');
                    $post['awb_status']='Manifested';
                    if($post['insurance']=='Yes'){ $rov_insurance=false;}else{ $rov_insurance=true;}
                    $pickway =$this->supportmodel->find('pickup',$post['pickup']);
                    $pickup_location = trim($pickway->nickname);
                    $pincode1 =  $pickway->pincode;
                    $state1 =  $pickway->state;
                    $city1 =  $pickway->city;

                    $pincode2 =  $row[4];
                    $cs2 =  $this->getState($pincode2);
                    $city2 =  $cs2['city'];
                    $state2 = $cs2['state'];

                    $result = $this->b2bmatrix($this->user->panel);
                    $matrix = $result['matrix'];
                    $pname = $result['pname'];
                    $pp = $result['pp'];
                    $post['panel']=$this->user->panel;
                    $service = $this->b2bservice($pincode1,$pincode2, $pp,'',$state2,$pname,$this->user->bihar);

                    if($service=='Yes'){
                       $zon = $this->b2b_zone($state1, $state2,$city1,$city2,$post['panel'],$matrix,$pp,$pincode1,$pincode2,$this->session->userdata('login_id'));
                       $zone1= $zon['zone1']; $zone2= $zon['zone2'];
                       if(!empty($zone1) && !empty($zone2)){
                         if($pp=='Delhivery' && !empty($suffix)){$b2bpanel= $post['panel']." ".$suffix;}
                         else {$b2bpanel= $post['panel'];}
                         $price = $this->price($zone1, $zone2,$b2bpanel,$zon['table'],$this->session->userdata('login_id'));

                         $invoice= array();    $invoice_value=0;
                         $inv = explode(',',$post['inv']);
                         $n_value = explode(',',$post['n_value']);
                         $ewaybill = explode(',',$post['ewaybill']);
                         for($i=0;$i<sizeof($n_value);$i++){
                           $invoice_value = (float)$n_value[$i] + $invoice_value;
                           if(!array_key_exists($i, $ewaybill)){ $ewaybill[$i]='';}
                           $item = array ('inv_num' => $inv[$i], 'inv_amt' => (float)$n_value[$i], 'ewaybill' => $ewaybill[$i],'inv_qr_code'=>"");
                            array_push($invoice, $item);
                         }
                         $suborders= array();
                         $item1 =   array ('order_id' => $post['order_id'],'box_count' => $post['qty'], 'description' => $post['description']);
                         array_push($suborders, $item1);

                         $info = $this->divisor($b2bpanel,$this->session->userdata('login_id'));
                         $oda_charge = explode(',',$info->oda);
                         $hand_charge = explode(',',$info->handling);
                         $fm_charge = explode(',',$info->fm);
                         $green_charge = explode(',',$info->green);
                         $dimensions= array();
                         $weight2=$cqty= $handling=0;
                         $warray = explode(',',$post['width']);
                         $larray = explode(',',$post['length']);
                         $harray = explode(',',$post['height']);
                         $carray = explode(',',$post['count']);

                         for($i=0;$i<sizeof($warray);$i++){
                           $w = (float)$warray[$i]*(float)$larray[$i]*(float)$harray[$i]/$info->divisor;
                           $weight2 = (float)$carray[$i]*$w + $weight2;

                           $item2 =   array ('width' => (float)$warray[$i], 'length' => (float)$larray[$i],'height' => (float)$harray[$i],'box_count' => (float)$carray[$i],);
                           array_push($dimensions, $item2);

                           if($pp=='Gati' || $pp=='Ekart B2B' || $pp=='Delhivery'){$hand_charge2=$hand_charge[2];}
                           else {$hand_charge2=0;}
                           $handling =  $handling + $this->handling($w,$pname,(float)$carray[$i],$hand_charge[0],$hand_charge[1],$hand_charge2);
                        }

                        if($weight1>$weight2){$weight3 = $weight1;} else {$weight3 = $weight2;}
                        if($weight3>$info->weight){$weight = ceil($weight3);} else {$weight = $info->weight;}

                         if($handling==0){
                           $w= $weight/$post['qty'];
                           if($pp=='Gati' || $pp=='Ekart B2B' || $pp=='Delhivery'){$hand_charge2=$hand_charge[2];}
                           else {$hand_charge2=0;}
                           $handling1 = $this->handling($w,$pname,$post['qty'],$hand_charge[0],$hand_charge[1],$hand_charge2);
                           if($handling1>$handling){$handling=$handling1;}
                        }

                        $charge = $price*$weight;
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

                        if(($post['panel']=='Rivigo' || $post['panel']=='Vxpress' || $post['panel']=='Gati' || $post['panel']=='DP World' || $pp=='Delhivery') && substr($pincode2, 0,2)=='11'){
                            if(sizeof($green_charge)>1 && !empty($green_charge[1]) && $green_charge[1]>$green_charge[0]*$weight){$green=$green_charge[1];}
                            else { $green=$green_charge[0]*$weight;}
                        }
                        else {$green=0;}

                        $oda= $this->b2boda($pincode2,$pp, $weight,$oda_charge,'',$pname);
                        $subtotal = $charge + $fuel + $rov + $oda + $info->docket + +$fm + $handling + $green;

                        if($row[16]!='Prepaid'){
                            $post['d_mode']='CoD';
                             $topay = $info->topay;
                            $total1 = $subtotal + $topay;
                         }
                        else {$topay=0; $post['d_mode'] = $row[16]; $post['amount'] = 0; $total1 = $subtotal;   }

                        $min = $this->mincost($b2bpanel,$this->session->userdata('login_id'));
                        if($total1<$min){$total1=$min;}

                        if($this->user->gstpre=='No'){ $gst=0;}
                        else {  $gst = $total1*$this->user->gstpercentage/100;}

                        $total = $total1 +  $gst;
                        if($row[16]=='To-Pay'){ $post['topay']='Yes'; $post['ftopay']=''; $post['amount'] = round($total,2); }
                        else if($row[16]=='Franchise-ToPay'){  $post['topay']=''; $post['ftopay']='Yes'; $famount=$total+$post['profit']; $post['amount'] = round($famount,2); }
                        else  if($row[16]=='Prepaid'){ $post['topay']=$post['ftopay']=''; $post['amount'] = 0; }
                        else{$post['topay']=$post['ftopay']=''; $post['amount'] = $row[17];}

                        if(empty($post['amount'])){$amount=0;}else{$amount = (float)$post['amount'];}

                        $output = array('message'=>'');
                        $post['total']=$post['lastpay']= round($total,2);
                        $post['gst'] = round($gst,2);
                        $post['rate'] = $price;
                        $post['cweight'] = $weight;
                        $post['fsc'] = round($fuel,2);
                        $post['freight'] = round($charge,2);
                        $post['cod'] = round($topay,2);
                        $post['rov'] = round($rov,2);
                        $post['docket'] = $info->docket;
                        $post['oda'] = round($oda,2);
                        $post['awb_status'] ='Manifested';
                        $post['handling'] = $handling;
                        $post['fm'] = $fm;
                        $post['abc'] =  0;
                        $post['green'] = $green;

                        $num = $this->supportmodel->getRows('address',array('login_id'=>$post['login_id'],'company'=>$row[1],'name'=>$row[2],'address'=>$row[3],'city'=>$city2,'state'=>$state2,'pincode'=>$row[4],'phone'=>$row[7]));
                       if($num==0){ $post['customer_id'] = $this->supportmodel->insert('address',array('login_id'=>$post['login_id'],'company'=>$row[1],'name'=>$row[2],'address'=>$row[3],'city'=>$city2,'state'=>$state2,'pincode'=>$row[4],'phone'=>$row[7]));  }
                       else {$data = $this->supportmodel->search_col('address','id',array('login_id'=>$post['login_id'],'company'=>$row[1],'name'=>$row[2],'address'=>$row[3],'city'=>$city2,'state'=>$state2,'pincode'=>$row[4],'phone'=>$row[7])); $post['customer_id']= $data->id;  }
                       $customer =  $this->supportmodel->find('address',$post['customer_id']);

                       $consignee = array ('consignee_name' => $customer->name,'address' =>$customer->address,'city' => $customer->city,'state' => $customer->state,'zip' => $customer->pincode, 'phone' => $customer->phone,'email' => '');
                       $billing = array ('name' => 'ARVIND','company' => 'ARVIND ENTERPRISES','consignor' => 'ARVIND','address' => 'FLOOR, PLOT NO-817,HOUSE NO-58 KH NO- 1251,, NEAR OLD SHIV MANDIR, NEW DELHI, South Delhi, 110037','city' =>'Delhi','state' => 'Delhi','pin' => '110037', 'phone' => '9015265401','gst_number'=>'07DIQPS5445L1ZD');

                        $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$post['panel']));
                        $apiurl='https://ltl-clients-api.delhivery.com/manifest';
                        $accesstoken = 'Bearer '. $api->jwt;

                        if($post['fm']>0){$fm='TRUE';}else {$fm='False';}
                        if($post['d_mode']=='Prepaid'){$pmode='prepaid';}else{$pmode='cod';}

                        $pdata = array(
                            'lrn' => '',
                            'pickup_location_name' => $pickup_location,
                            'payment_mode' => $pmode,
                            'cod_amount' => (float)round($post['amount']),
                            'weight' => (float)$post['weight']*1000,
                            'dropoff_location' =>  json_encode($consignee),
                            'rov_insurance' => $rov_insurance,
                            'invoices' => json_encode($invoice),
                            'shipment_details' => json_encode($suborders),
                            'dimensions' => json_encode($dimensions),
                            'fm_pickup' => $fm,
                            'freight_mode' => 'fop',
                            'billing_address' => json_encode($billing)
                        );

                        $wal_bal = round($this->wallet-$total);
                        if($this->user->capping>0){$wal_bal= $wal_bal + $this->user->capping; }

                      //  $wal_bal=10000;

                        if($this->user->wallet=='Prepaid' && $wal_bal<0 && $row[16]!='To-Pay' && $row[16]!='Franchise-ToPay'){
                          $msg.= '<h6 class="text-center mb-3" style="color:red"><b>Insufficient Balance</b></h6>';
                        }
                        else if(($wal_bal+$total)<0 && ($row[16]=='Franchise-ToPay' || $row[16]=='To-Pay')){$msg.='<h6 class="text-center mb-3" style="color:red"><b>Your account balance is low.</b></h6><br><a href="'.base_url().'wallet" target="_blank" class="btn btn-success btn-sm">Recharge Now</a>';}
                        else {
                            $output = $this->form_post($apiurl, $accesstoken, $pdata);
                            }
                         $post['job_id']='';
                        if(array_key_exists("job_id",$output) && array_key_exists("success",$output) && $output['success'] && !empty($output['job_id'])){
                           $job_id= $output['job_id'];
                           $post['status'] = 'Processing';
                           $post['job_id'] = $job_id;
                           $post['lrnum'] = rand();
                           $post['waybills'] = '';

                            $this->supportmodel->insert('order_waybills',$post);

                            if($this->user->wallet=='Prepaid' && $row[16]!='To-Pay' && $row[16]!='Franchise-ToPay'){
                              $wdata['login_id'] =$this->session->userdata('login_id');
                              $wdata['amount'] = '-'.$total;
                              $wdata['reason'] = "Debit For Order Creation LR No : ".$post['lrnum'];
                              $wdata['status'] = 'Confirm';
                              $wdata['order_id'] = $job_id;
                              $wdata['add_by'] = 'Bulk';
                              $wdata['date'] = date('Y-m-d H:i:s');
                              $this->supportmodel->insert('wallet',$wdata);
                            }
                            $insertCount++;

                        }
                        else{ $msg.= '<h6 class="text-center mb-3" style="color:red">'.$output['error']['message'].'</h6>'; }
                    }
                       else { $msg.= '<h6 class="text-center mb-3" style="color:red">'.$post['order_id'].'<b>Failed due to rate is not mapped with pincode</b></h6>';  }
                    }
                    else { $msg.= '<h6 class="text-center mb-3" style="color:red">'.$pincode1.'<b>Not In Service</b></h6>';  }
                    $notAddCount = ($rowCount - $insertCount);
                    $msg1= 'Imported successfully. Total Orders ('.$rowCount.') | Inserted ('.$insertCount.') |  Not Inserted ('.$notAddCount.')';
                    $button = '<a href="'.base_url("all/").'" class="btn btn-secondary">OK</a>';
                }
                else{
                    $msg1 = '<p class="red">Error on file upload, please try again.</p>';
                    $button = '<button type="button" class="btn btn-secondary" data-dismiss="modal">OK</button>';
                }
                $rowCount = $rowCount + 1;
 	          }
           }
           else{
               $msg1 = '<p class="red">Error on file upload, please try again.</p>';
               $button = '<button type="button" class="btn btn-secondary" data-dismiss="modal">OK</button>';
           }
        }
        else{
            $msg1 = '<p class="red">Invalid file, please select only CSV file.</p>';
            $button = '<button type="button" class="btn btn-secondary" data-dismiss="modal">OK</button>';
        }
        echo '<div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title"><strong> Order Info</strong></h4>
                </div>
                <div class="modal-body">
                  <div class="row">
                    <div class="col-lg-12">
                       <div class="form-group">'.$msg.'<br>'.$msg1.'</div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">'.$button.'</div>
             </div>';
     }

    public function track($id){
        $this->upper('Order Track');
        $data1 = $this->supportmodel->find_col('order_waybills','login_id,awb_status,lrnum,total,pickupDate,d_mode,gst,cod,ftopay,topay,lastpay,panel,service_id',$id);

        if($data1->login_id!=$this->session->userdata('login_id')){   return redirect('all/');}
        $total = $data1->total;
        $print = function($lr){ return $this->delhivery_label($lr); };
        $bluedart_print = function($lr){ return $this->bluedart_labels($lr); };
        $find='';
        $ostatus=$status=$data1->awb_status;
        $post=array();
        $page='b2b_track';

        $output= $this->curl_get(base_url("api/truxapi/tracking/{$data1->lrnum}"), '');
         if(!empty($output) && $output['status']){
          $status= $output['data']['status'];
            $post['awb_status'] = $status;
          if(sizeof($output['data']['scaninfo'])>0){
            $post['remark'] = $output['data']['scaninfo'][0]['remark'];
            $post['statusLocation'] = $output['data']['scaninfo'][0]['location'];
            $post['statusDate'] = date('d-m-Y',strtotime($output['data']['scaninfo'][0]['date']));

            if(!empty($output['data']['pickupDate']) && empty($data1->pickupDate)){$post['pickupDate'] = $output['data']['pickupDate'];}
             if($status=='Delivered' && date('Y-m-d',strtotime($output['data']['deliveredDate']))!='1970-01-01'){  $post['delivered'] = date('Y-m-d',strtotime($output['data']['deliveredDate']));}

          }
          //---------end update waybill-----------///

          if($status=='Delivered' || $status=='In Transit'){
              $reason1=  'Debit For Order Return LR NO : '.$data1->lrnum;
              $this->supportmodel->delete_condition('wallet',array('reason'=>$reason1));
          }
          else if($status=='Not Picked'){
              $reason1=  'Debit For Order Connect Again LR No : '.$data1->lrnum; 
              $this->supportmodel->delete_condition('wallet',array('reason'=>$reason1));
          }
        

        if(!empty($status) && $ostatus!=$status){
            if($data1->awb_status=='Not Picked' && $this->user->wallet=='Prepaid'){
              $reason = 'Refund For Order Cancellation LR No : '.$data1->lrnum;
              $rcon = "reason like '%".$reason."%'";

              $wnum = $this->supportmodel->getRows('wallet',$rcon);
              $wnum1 = $this->supportmodel->getRows('wallet',"reason like '%Debit For Order Connect Again LR No : ".$data1->lrnum."%'");
              if($wnum==1 && $wnum1==0){
                 $wal['login_id']=$data1->login_id;
                 $wal['amount']= '-'.$total;
                 $wal['reason']=  'Debit For Order Connect Again LR No : '.$data1->lrnum;
                 $wal['date']= date('Y-m-d H:i:s');
                 $wal['status']= 'Confirm';
                 $wal['add_by']= 'Auto';
                 $this->supportmodel->insert('wallet',$wal);
              }
            }
            if(($post['awb_status']=='RTO' || $post['awb_status']=='Returned') && !empty($total) && $this->user->wallet=='Prepaid'){
                if($data1->d_mode=='CoD'){
                    $post['cod']=0;
                    $new_amt= $data1->lastpay-$data1->gst-$data1->cod;
                    $post['gst'] = $new_amt*$this->user->gstpercentage/100;
                    $post['lastpay']= $post['total']= $new_amt + $post['gst'];
                    $total=$post['total'];
                }
                 $debit= $total - $data1->cod - $data1->cod*$this->user->gstpercentage/100;
               
                if($data1->panel=='Rivigo'){$debit = $debit+150; }
                $wnum = $this->supportmodel->getRows('wallet',array('reason'=>'Debit For Order Return LR No : '.$data1->lrnum));
                $amt=0;
                $num1 = $this->supportmodel->getRows('weight_recon',"awb='$data1->lrnum' and status!='Close'");
                if($num1>0){
                    $amt = str_replace('-','',$this->supportmodel->search_col('wallet','amount',array('reason'=>'Debit For Weight Reconciliation of AWB No : '.$data1->lrnum))->amount);
                }
                $debit = $debit +$amt;

                if($wnum==0){
                   $wal['login_id']=$data1->login_id;
                   $wal['amount']= '-'.$debit;
                   $wal['reason']=  'Debit For Order Return LR No : '.$data1->lrnum;
                   $wal['date']= date('Y-m-d H:i:s');
                   $wal['status']= 'Confirm';
                   $wal['add_by']= 'Auto';
                   $this->supportmodel->insert('wallet',$wal);
                }
            }
            if($post['awb_status']=='Not Picked' && !empty($total) && $this->user->wallet=='Prepaid'){
                $wnum2 = $this->supportmodel->getRows('wallet',array('reason'=>'Refund For Order Cancellation LR No : '.$data1->lrnum));
                if($wnum2==0){
                  $wal['login_id']=$data1->login_id;
                  $wal['amount']= $total;
                  $wal['reason']=  'Refund For Order Cancellation LR No : '.$data1->lrnum;
                  $wal['date']= date('Y-m-d H:i:s');
                  $wal['status']= 'Confirm';
                  $wal['add_by']= 'Auto';
                  $this->supportmodel->insert('wallet',$wal);
                }
            }
          }
            $service_id = $data1->service_id; 
            $service = $this->supportmodel->get_service_name($service_id);
           
            if ($service) {
                $service_name = $service->name;
            } else {
                $service_name = 'Not Found';
            }
          
          if(!empty($post) && !empty($post['awb_status'])){$this->supportmodel->update('order_waybills',$post,$id);}
          $this->load->view($page, compact('output','data1','find','service_name','print','bluedart_print'));
          $this->load->view('footer');
        }
         else {
            $this->session->set_flashdata('error','This '.$data1->lrnum.' tracking history is not traceble right now. Try after sometime.');
            $this->session->set_flashdata('error_class','alert-danger');
           return redirect('all/');
        }
    }

    public function label($size,$lrnum) {
        $this->supportmodel->update('registration',array('label'=>$size), $this->session->userdata('login_id'));
        $order = $this->supportmodel->search_col('order_waybills','panel',array('lrnum'=>$lrnum));

        $panel=$order->panel;
        $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$panel));
       // echo '<pre>'; print_r($api); die();
        $token = $api->jwt;
        $accesstoken = 'Bearer '.$token;
        $label = $this->supportmodel->getRows('lr_lable',array('lrnum'=>$lrnum));
        if($label){
          $this->supportmodel->delete_condition('lr_lable',array('lrnum'=>$lrnum,'login_id'=>$this->session->userdata('login_id')));
        }
        $url='https://ltl-clients-api.delhivery.com/generate/shipping_label';
        $params = array('lrns' => array($lrnum),'size'=>$size,'callback'=>array('uri'=>base_url('api/webhook/lrcopy'),'method'=>'POST','authorization'=>'pafexA82Hx111pV'));
        $data_json = json_encode($params);
        $response = $this->curl_post($url, $accesstoken,$data_json);

        if(array_key_exists("success",$response) && $response['success']){
            $job_id=trim($response['data']['job_id']);
            $this->supportmodel->insert('lr_lable',array('job_id'=>$job_id,'lrnum'=>$lrnum,'size'=>$size,'login_id'=>$this->session->userdata('login_id')));
            return redirect("order/label_download/");
        }
        else { echo 'No Data Found';}

    }

    public function label_download($count=0){
        $this->upper('Shipping Labels');
        $con = "login_id='".$this->session->userdata('login_id')."'";
        if(!empty($this->input->post('lrnum'))){
             $lrnum = $this->input->post('lrnum');
             $con.= " and lrnum like '%".$lrnum."%'";
        }

        $config = array();
        $config["base_url"] = base_url() . "order/label_download";
        $config["total_rows"] = $this->supportmodel->getRows('lr_lable',$con);
        $config["per_page"] = 10;
        $config["uri_segment"] = 3;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;
        $key["count"] = $count;
        $key["links"] = $this->pagination->create_links();
        $key['data'] = $this->supportmodel->show_limit('lr_lable',$config["per_page"], $page,'DESC',$con);
        $this->load->view('label_download',$key);
        $this->load->view('footer');
    }
    public function pdf_request($size,$lrnum) {
        $order = $this->supportmodel->search_col('order_waybills','panel',array('lrnum'=>$lrnum));
        $panel=$order->panel;
        $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$panel));
        $token = $api->jwt;
        $accesstoken = 'Bearer '.$token;
        $label = $this->supportmodel->search('lr_lable',"lrnum like '%".$lrnum."%' and size='".$size."'");
        if($label){
            $uri ='https://ltl-clients-api.delhivery.com/generate/shipping_label/status/'.$label->job_id;
            $res = $this->curl_get($uri, $accesstoken);
             if(array_key_exists("success",$res) && $res['success']){
               if($res['data']['job_status']=='success'){
                   $pdf= $res['data']['presigned_url'];
                   $this->supportmodel->update_condition('lr_lable',array('pdf'=>$pdf),array('job_id'=>$label->job_id));
               }
            }
        }
        return redirect("order/label_download/");
    }
     public function lr_cancel(){
        $lrnum = $this->input->post('lrnum');
        $create_url= base_url('api/ship/b2b_cancel/');
        $data = array('tracking_id'=> $lrnum);
        $data_json = json_encode($data);
        $output = $this->curl_post($create_url,'',$data_json);

        if(!empty($output['message']) && is_string($output['message'])){ $msg = $output['message']; }
        else {$msg = 'Package '.$lrnum.' has not been cancelled, Please Try Again.';}
        $msg = html_escape($msg);
        echo '<div class="modal fade none-border show in" id="canc" style="display:block" >
                 <div class="modal-dialog modal-sm"> <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title"><strong>Cancel Order</strong></h4>
                      <button type="button" class="btn-close" onClick="window.location.reload();"></button>
                    </div>
                    <div class="modal-body">
                       <div class="row"><div class="col-lg-12">
                          <div class="form-group">
                            <label class="control-label mb-1"> '.$msg.' </label>
                          </div>
                       </div> </div>
                    </div>
                     <div class="modal-footer"><a class="btn btn-danger" href="'.base_url('all').'">Ok</a> </div>
                 </div> </div>
             </div> ';
    }
    
    public function bluedart_mps($lrnum) {
        return $this->mps_label($lrnum);
    }
    // public function bluedart_label($lrnum) {
    //     $this->load->view('head', ['page_title'=>'Shipping Label','body'=> '']);
    //     $data['order'] = $order = $this->supportmodel->search_col('order_waybills','qty,weight,n_value,description,customer_id,pickup,order_id,waybills,lrnum,d_mode,job_id,panel',array('lrnum'=>$lrnum));
    //     $data['address'] = $this->supportmodel->find_col('address','name,pincode,address,city,phone',$data['order']->customer_id);
    //     $data['pickup'] = $this->supportmodel->find_col('pickup','name,pincode,address,city,phone',$data['order']->pickup);
    //     $data['code'] = $this->supportmodel->search_col('bluedart_pins','code,code1',array('pincode'=>$data['pickup']->pincode));

    //     $this->load->view('bluedart_label',$data);
    //  	$this->load->view('footer1');
    // }
    
    public function mps_label($lrnum) {
       $size='md3';
        $data['order'] = $order = $this->supportmodel->search_col('order_waybills','customer_id,pickup,order_id,waybills,lrnum,panel,count',array('lrnum'=>$lrnum, 'login_id'=>$this->session->userdata('login_id')));
        if (!$order) {
            show_404();
            return;
        }
        $this->load->helper('mps');
        $data['pieces'] = mps_pieces($order);
        $this->load->view('head', ['page_title'=>'MPS Label','body'=> '']);
        $data['address'] = $this->supportmodel->find_col('address','city',$data['order']->customer_id);
        $data['pickup'] = $this->supportmodel->find_col('pickup','city',$data['order']->pickup);

        $data['page'] = $size;
        $this->load->view('bluedart_mps',$data);
     	$this->load->view('footer1');
    } 
    
    public function bluedart_label($lrnum, $size='a4') {
        $sizes = array(
            'a4'  => array('width' => 8.27, 'height' => 11.69, 'title' => 'A4'),
            'sm'  => array('width' => 4, 'height' => 2, 'title' => '4x2'),
            'md'  => array('width' => 4, 'height' => 2.5, 'title' => '4x2.5'),
            'std' => array('width' => 3, 'height' => 2, 'title' => '3x2')
        );
        if (!isset($sizes[$size])) {
            $size = 'a4';
        }
        $this->load->view('head', ['page_title'=>'Shipping Label','body'=> '']);
        $data['order'] = $order = $this->supportmodel->search_col('order_waybills','qty,weight,n_value,description,ewaybill,customer_id,pickup,order_id,waybills,lrnum,d_mode,job_id,panel',array('lrnum'=>$lrnum));
        if($data['order']->panel == 'Bluedart Surface'){
            $table = 'bluedart_surface';
        }else if($data['order']->panel == 'Bluedart DP'){
            $table = 'bluedart_dp';
        }else{
             $table = 'bluedart_air';
        }

        $data['address'] = $this->supportmodel->find_col('address','name,pincode,address,city,phone',$data['order']->customer_id);
        $data['pickup'] = $this->supportmodel->find_col('pickup','name,pincode,address,city,phone',$data['order']->pickup);
        $data['code'] = $this->supportmodel->search_col($table,'code,code1',array('pincode'=>$data['pickup']->pincode));
        $data['code1'] = $this->supportmodel->search_col($table,'code,code1',array('pincode'=>$data['address']->pincode));
        $data['label_size'] = $size;
        $data['label_width'] = $sizes[$size]['width'];
        $data['label_height'] = $sizes[$size]['height'];
        $data['label_size_title'] = $sizes[$size]['title'];

        $this->load->view('bluedart_label',$data);
     	$this->load->view('footer1');
    }
    
    public function critical_log_label($lrnum) {

        $this->load->view('head', ['page_title'=>'Shipping Label','body'=> '']);
    
        $data['order'] = $order = $this->supportmodel->search_col(
            'order_waybills',
            'qty,weight,n_value,description,customer_id,pickup,order_id,waybills,lrnum,d_mode,job_id,panel',
            ['lrnum'=>$lrnum]
        );
    
        $data['address'] = $this->supportmodel->find_col(
            'address','name,pincode,address,city,phone',$data['order']->customer_id
        );
    
        $data['pickup'] = $this->supportmodel->find_col(
            'pickup','name,pincode,address,city,phone',$data['order']->pickup
        );
    
        $city = $this->supportmodel->search_col('critical_log_city_image','city_image',['order_id' => $lrnum]);
            $data['city_pdf'] = '';
        
            if(!empty($city) && !empty($city->city_image)){
                $pdf = base64_decode($city->city_image);
            
                $file = FCPATH."uploads/city_label_".$lrnum.".pdf";
            
                if(!file_exists($file)){
                    file_put_contents($file,$pdf);
                }
            
                $data['city_pdf'] = base_url("uploads/city_label_".$lrnum.".pdf");
            }
    
        $this->load->view('critical_log_label',$data);
        $this->load->view('footer1');
    }
    
    public function xpressbees_label($lrnum) {
        $this->load->view('head', ['page_title'=>'Shipping Label','body'=> '']);
        $data['order'] = $order = $this->supportmodel->search_col('order_waybills','qty,weight,n_value,description,customer_id,pickup,order_id,waybills,lrnum,d_mode,job_id,panel,amount',array('lrnum'=>$lrnum));
     

        $data['address'] = $this->supportmodel->find_col('address','name,pincode,address,city,phone',$data['order']->customer_id);
        $data['pickup'] = $this->supportmodel->find_col('pickup','name,pincode,address,city,phone',$data['order']->pickup);
        $data['code'] = $this->supportmodel->search_col('xpressbees_pincode','sale_zone',array('pincode'=>$data['pickup']->pincode));

        $this->load->view('xpressbees_label',$data);
     	$this->load->view('footer1');
    }
    
      public function bulk_slip($panel,$count=0){
        $this->upper('Bulk Shipping Label');
        $panel = str_replace('%20',' ',$panel);
        $condition = "login_id = '".$this->session->userdata('login_id')."' and status = 'Complete' and awb_status='Manifested' and panel='".$panel."' ";

        $total  = $this->supportmodel->getRows('order_waybills',$condition);
        $data['total'] = $total;
        $per=20;
        $config = array();
        $config["base_url"] = base_url() . "order/bulk_slip/";
        $config["total_rows"] = $total;
        $config["per_page"] = $per;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();

        $data['b2b'] = $this->supportmodel->show_limit_col('order_waybills','lrnum,pickup,date,panel,id,d_mode,topay,ftopay,count,customer_id',$config["per_page"], $page,'DESC',$condition);
        $data['customer']= function($id){
           $p = $this->supportmodel->find_col('address','name,state,pincode',$id);
           return $p->name.'<br> '.$p->state.'-'.$p->pincode;
        };
        $data['origin']= function($id){
           $p = $this->supportmodel->find_col('pickup','nickname,pincode,state',$id);
            return $p->nickname.'<br> '.$p->state.'-'.$p->pincode;
        };
        $this->load->view('bulk_slip_delhivery', $data);
        $this->load->view('footer');
    }

    public function bulk_slip_request() {
        $waybill = $this->input->post('waybill');
        $size= $this->user->label;
        $order = $this->supportmodel->search_col('order_waybills','panel',array('lrnum'=>$waybill[0]));

        $panel=$order->panel;
        $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$panel));
        $token = $api->jwt;
        $accesstoken = 'Bearer '.$token;

        $url='https://ltl-clients-api.delhivery.com/generate/shipping_label';
        $params = array('lrns' => $waybill,'size'=>$size,'callback'=>array('uri'=>'https://b2b.truxcargo.com/api/webhook/lrcopy','method'=>'POST','authorization'=>'TRUXeyA82Hx111pV'));
        $data_json = json_encode($params);
        $response = $this->curl_post($url, $accesstoken,$data_json);

        if(array_key_exists("success",$response) && $response['success']){
            $job_id=trim($response['data']['job_id']);
            $this->supportmodel->insert('lr_lable',array('job_id'=>$job_id,'lrnum'=>implode(',',$waybill),'size'=>$size,'login_id'=>$this->session->userdata('login_id')));
            $msg= '<h6 class="control-label mt-4 text-bold mb-4" style="color:#009926">Successfully Created Shipping Label Request! </h6>';
            $button = '<a href="'.base_url("order/label_download/").'" class="btn btn-primary">Go</a>';
        }
        else {
            $msg= ' <h6 class="control-label mt-4 text-bold mb-4" style="color:red"> No Data Found </h6>';
             $button = '<a href="'.base_url("all/ship").'" class="btn btn-primary">Go</a>';
        }


         echo '
          <div class="modal-body text-center">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="form-group mt-4">'.$msg.'</div>
                    </div>
                </div>
              </div>
              <div class="modal-footer">'.$button.'</div>';
    }

    public function smartr_label($lrnum) {
        $url='https://api.smartr.in/api/v1/shippingLabel/?awbs='.$lrnum;
        $show = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>'Smartr'));
        $accesstoken = 'Bearer '.$show->jwt;
        $output = $this->curl_get($url, $accesstoken, '');
        if($output['success']){
            redirect($output['data'][0]['packageStickerURL']);
        }
        else{echo '<h2>No Label Found! Try After Sometime</h2>';}
    }

    public function gati_label($lrnum) {
        $size='md3';
        $this->load->view('head', ['page_title'=>'Shipping Label','body'=> '']);
        $data['order'] = $order = $this->supportmodel->search_col('order_waybills','customer_id,pickup,order_id,waybills,lrnum,d_mode',array('lrnum'=>$lrnum));
        $data['address'] = $this->supportmodel->find('address',$data['order']->customer_id);
        $data['pickup'] = $this->supportmodel->find_col('pickup','pincode',$data['order']->pickup);
        $data['ou'] = function($pin){
           $ace = $this->supportmodel->search_col('b2b-partner','apikey',array('title'=>'Gati'));
           $url = $this->gatiurl.'GKEPincodeserviceablity.jsp?reqid='.$ace->apikey.'&pincode='.$pin;
           $res = $this->curl_post($url, '','');
           return $res['serviceDtls'][0]['ou'];
        };
        $data['page'] = $size;
        $this->load->view('gati_label',$data);
     	$this->load->view('footer1');
    }
 
    public function dtdc_label($lrnum, $size = '4x6') {
        $order = $this->supportmodel->search_col('order_waybills','login_id,lrnum,panel', ['lrnum'=>$lrnum, 'login_id'=>$this->session->userdata('login_id')]);
        if (!$order || stripos($order->panel, 'DTDC') === false) { show_404(); return; }
        $codes = ['4x6'=>'SHIP_LABEL_4X6', 'a4'=>'SHIP_LABEL_A4', 'a6'=>'SHIP_LABEL_A6', 'pod'=>'SHIP_LABEL_POD', 'route_a4'=>'ROUTE_LABEL_A4', 'route_4x4'=>'ROUTE_LABEL_4X4'];
        $size = strtolower($size);
        if (!isset($codes[$size])) { show_error('Unsupported DTDC label size.', 400); return; }
        $this->config->load('dtdc');
        $settings = $this->config->item('dtdc');
        $api = $this->supportmodel->search_col('b2b-partner','apikey',['title'=>$order->panel]);
        if (!$api || empty($api->apikey)) { show_error('DTDC label API key is not configured.', 503); return; }
        $url = $settings['label_url'].'?'.http_build_query(['reference_number'=>$order->lrnum,'label_code'=>$codes[$size],'label_format'=>'pdf']);
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_HTTPHEADER=>['api-key: '.$api->apikey,'Accept: application/pdf'], CURLOPT_RETURNTRANSFER=>true, CURLOPT_CONNECTTIMEOUT=>10, CURLOPT_TIMEOUT=>40, CURLOPT_SSL_VERIFYPEER=>true, CURLOPT_SSL_VERIFYHOST=>2]);
        $pdf = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($pdf === false || $http !== 200 || strncmp($pdf, '%PDF-', 5) !== 0) {
            $this->output->set_status_header(502)->set_content_type('text/html');
            $this->load->view('dtdc_label_unavailable', ['lrnum'=>$order->lrnum]);
            return;
        }
        $filename = preg_replace('/[^A-Za-z0-9_-]/', '', $order->lrnum).'-'.$size.'.pdf';
        if ($this->input->get('download') !== '1') {
            $titles = ['a4'=>'A4', 'a6'=>'A6', 'pod'=>'POD', '4x6'=>'4x6', 'route_a4'=>'Routing A4', 'route_4x4'=>'Routing 4x4'];
            $this->output->set_header('Cache-Control: private, no-store');
            $this->load->view('dtdc_label_preview', ['pdf_base64'=>base64_encode($pdf), 'filename'=>$filename, 'label_title'=>$titles[$size]]);
            return;
        }
        $disposition = $this->input->get('download') === '1' ? 'attachment' : 'inline';
        $this->output->set_content_type('application/pdf')
            ->set_header('Content-Disposition: '.$disposition.'; filename="'.$filename.'"')
            ->set_header('Cache-Control: private, no-store')
            ->set_output($pdf);
    }

    public function custom_label($size,$lrnum) {
        $this->load->view('head', ['page_title'=>'Shipping Label','body'=> '']);
        $this->supportmodel->update('registration',array('label'=>$size), $this->session->userdata('login_id'));
        $data['order'] = $order = $this->supportmodel->search_col('order_waybills','lrnum,waybills,panel,customer_id,pickup,description,count,order_id',array('lrnum'=>$lrnum));
        $data['address'] = $this->supportmodel->find('address',$data['order']->customer_id);
        $data['page'] = $size;
        $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$order->panel));
        $token = $api->jwt;
        $accesstoken = 'Bearer '.$token;

        $url='https://btob.api.delhivery.com/v2/get-label-urls/a4/'.$lrnum.'?document=true';
        $response = $this->curl_get($url, $accesstoken);
        $data['img']=array();
        if(!array_key_exists("message",$response)){
            $img=$response['data'];
            foreach($img as $img){
              $a = explode('?',explode('a4/',$img)[1])[0];
               array_push($data['img'], $a);
            }
        }
        $this->load->view('custom_label',$data);
	$this->load->view('footer1');
    }

    public function waybill($lrnum){
        $this->load->view('head', ['page_title'=>'Waybill Copy','body'=> '']);
        $data = $this->supportmodel->search('order_waybills',array('lrnum'=>$lrnum));
         $ship = $this->pickhouse($data->pickup);
        $customer = $this->b2b_address($data->customer_id);
        $value = explode(',', $data->n_value);
        $ivalue =0;
        foreach ($value as $value){if($value>0){ $ivalue = $ivalue + $value;}}
         if(empty($data->amount)){$cod =0;} else{$cod=$data->amount;}
         $qty = explode(',', $data->count);
         $quantity =0;
        foreach ($qty as $qty){ $quantity = $quantity + $qty;}
          $output['date'] = $data->date;
          $output['sgst'] = $data->seller_gst_tin;
          $output['cgst'] = $data->consignee_gst_tin;
          $output['lrnum'] = $data->lrnum;
          $output['waybill'] = explode(',',$data->waybills)[0];
          $output['sname'] = $ship->name;
          $output['scompany'] = $ship->nickname;
          $output['sphone'] = $ship->phone;
          $output['saddress'] = $ship->address;
          $output['scity'] = $ship->city;
          $output['sstate'] = $ship->state;
          $output['spincode'] = $ship->pincode;
          $output['inv'] = $data->inv;
          $output['ivalue'] = $ivalue;
          $output['ewaybill'] = $data->ewaybill;
          $output['length'] = explode(',',$data->length);
          $output['width'] = explode(',',$data->width);
          $output['height'] = explode(',',$data->height);
          $output['count'] = explode(',',$data->count);
          $output['description'] = $data->description;
          $output['order_id'] = $data->order_id;
          $output['weight'] = $data->weight;
          $output['cweight'] = $data->cweight;
          $output['qty'] = $quantity;
          $output['cname'] = $customer->name;
          $output['ccompany'] = $customer->company;
          $output['cphone'] = $customer->phone;
          $output['caddress'] = $customer->address;
          $output['ccity'] = $customer->city;
          $output['cstate'] = $customer->state;
          $output['cpincode'] = $customer->pincode;
          $output['cstore'] = '';
          $output['topay'] = $data->topay;
          $output['ftopay'] = $data->ftopay;
          $output['cod'] = $cod;
          $this->load->view('waybill',['output'=>$output]);
          $this->load->view('footer1');
    }

    public function epod() {
        $lrnum = $this->input->post('lrnum');
        $panel = $this->supportmodel->search_col('order_waybills','panel,awb_status',array('lrnum'=>$lrnum))->panel;
        if (!$podOrder) { echo '<div class="modal-body">Order not found.</div>'; return; }
        $panel = $podOrder->panel;
        
        $api = $this->supportmodel->search_col('b2b-partner','jwt,apikey',array('title'=>$panel));
        $link='';
        $token = $api->jwt ?? ''; 
        $accesstoken = 'Bearer '.$token;
         if (stripos($panel, 'DTDC') !== false) {
            if ($podOrder->awb_status === 'Delivered' && !empty($api->apikey)) {
                $this->config->load('dtdc');
                $settings = $this->config->item('dtdc');
                $ch = curl_init($settings['epod_url']);
                curl_setopt_array($ch, [CURLOPT_POST=>true, CURLOPT_POSTFIELDS=>json_encode(['reference_number_list'=>[(string)$lrnum]]), CURLOPT_HTTPHEADER=>['Content-Type: application/json','api-key: '.$api->apikey], CURLOPT_RETURNTRANSFER=>true, CURLOPT_CONNECTTIMEOUT=>10, CURLOPT_TIMEOUT=>40, CURLOPT_SSL_VERIFYPEER=>true, CURLOPT_SSL_VERIFYHOST=>2]);
                $raw = curl_exec($ch);
                $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                if ($raw !== false && $http === 200 && strncmp($raw, '%PDF-', 5) === 0) {
                    $link = 'data:application/pdf;base64,'.base64_encode($raw);
                    $pd = '<a class="btn btn-primary" href="'.$link.'" download="DTDC-ePOD.pdf">Download ePOD</a>';
                } elseif ($raw !== false && $http === 200) {
                    // The supplied document omits the successful JSON schema.
                    // Do not treat an arbitrary JSON value or error as a POD file.
                    $response = json_decode($raw, true);
                    $keys = is_array($response) ? implode(',', array_keys($response)) : 'non-json';
                    log_message('error', 'DTDC ePOD response requires validation; top-level fields: '.$keys);
                }
            }
        }else if($panel=='Smartr'){
            $apiurl='https://api.smartr.in/api/v1/downloadEpod/?awbs='.$lrnum;
            $output = $this->curl_get($apiurl, $accesstoken);
            if($output['success']){
                $link= $output['data'][0]['epod'];
                if(strpos($link, 'pdf')!==false){$pd ='Click on it to download. <br><a type="" class="btn" href="'.$link.'" download><img src="'.base_url('assets/images/pdf.png').'" style="width:32%"></a>';}
                else { $pd= '<img src="'.$link.'" class="epod">';}
            }
        }
        else if($panel=='Vxpress'){
            $url='https://vxpress.vijayant.in/integration/pods/list.json';
	        $accesstoken = 'X-ShipX-API-Key: '.$api->apikey;
            $params = array('lr'=>array('service_provider_code'=>'VX','number'=>$lrnum));
            $data_json = json_encode($params);
            $output = $this->curl_post($url, '', $data_json,$accesstoken);
          //  print_r($output);
            if(sizeof($output['lrs'])>0){
                $link= $output['lrs'][0]['pod_image_url']['scheme']."://".$output['lrs'][0]['pod_image_url']['host'].$output['lrs'][0]['pod_image_url']['path'];
                if(strpos($link, 'pdf')!==false){$pd ='Click on it to download. <br><a type="" class="btn" href="'.$link.'" download><img src="'.base_url('assets/images/pdf.png').'" style="width:32%"></a>';}
                else { $pd= '<img src="'.$link.'" class="epod">';}
            }
        }
        else if($panel=='Ekart B2B' || $panel=='Gati' || $panel=='Oxyzen'){ }
        else if(stripos($panel, 'Bluedart') !== false){
            $order = $this->supportmodel->search_col('order_waybills', 'pod_link', array('lrnum'=>$lrnum));
            if(!empty($order) && !empty($order->pod_link)){
                $storedPod = trim($order->pod_link);
                $decodedPod = json_decode($storedPod, true);
                $base64 = is_string($decodedPod) ? $decodedPod : $storedPod;
                $base64 = preg_replace('#^data:image/[^;]+;base64,#i', '', trim($base64));
                $imageData = base64_decode($base64, true);

                if($imageData !== false){
                    $safeAwb = preg_replace('/[^A-Za-z0-9_-]/', '', $lrnum);
                    $fileName = 'uploads/epod/bluedart_'.$safeAwb.'.jpg';
                    $absoluteFile = FCPATH.$fileName;

                    if(!is_dir(FCPATH.'uploads/epod')){
                        mkdir(FCPATH.'uploads/epod', 0777, true);
                    }

                    if(!file_exists($absoluteFile) || md5_file($absoluteFile) !== md5($imageData)){
                        file_put_contents($absoluteFile, $imageData);
                    }

                    if(file_exists($absoluteFile)){
                        $link = base_url($fileName);
                        $pd = '<img src="'.$link.'" class="epod" style="max-width:100%;height:auto;">';
                    }
                }
            }
        }
        else if(strpos($panel, 'Critical Log')!==false){ 
             $url = 'https://www.ecritica.co/eFreightLive/api/tracking.php';
            $api = $api->apikey;
        
            $params = array(
                "Auth" => $api,
                "DocketNo" => $lrnum
            );
        
            $data_json = json_encode($params);
            $output = $this->curl_post($url, '', $data_json, '');
        
            if(
                !empty($output['data']['docketDetails']['pod_base64_encoded'])
                && $output['data']['docketDetails']['pod_base64_encoded'] != 'dfhkdsfshfkjhdkjfhsdh='
            ){
        
                $base64 = $output['data']['docketDetails']['pod_base64_encoded'];
        
                // Save file
                $fileName = 'uploads/epod/'.$lrnum.'.jpg';
        
                if(!is_dir(FCPATH.'uploads/epod')){
                    mkdir(FCPATH.'uploads/epod',0777,true);
                }
        
                file_put_contents(
                    FCPATH.$fileName,
                    base64_decode($base64)
                );
        
                $link = base_url($fileName);
        
                $pd = '<img src="'.$link.'" class="epod">';
            }

        }
        else if(strpos($panel, 'Xpressbees') !== false){
            $order = $this->supportmodel->search_col( 'order_waybills', 'awb_status,pod_link', array('lrnum' => $lrnum) );
            if ( !empty($order->pod_link) && $order->awb_status == 'Delivered' ) {

                $link = trim($order->pod_link);

                $pd = '<a href="'.$link.'" target="_blank" class="btn btn-primary">
                    Download POD
                </a>';
            }
        }      
        else {
         $apiurl='https://ltl-clients-api.delhivery.com/document/download?lrn='.$lrnum.'&doc_type=LM_POD&audo_download=false&version=latest';
         $output = $this->curl_get($apiurl, $accesstoken);
       //  print_r($output);
         if(array_key_exists("success",$output) && $output['success']){
              $link =$output['data']['files'][0]['url'];
              $pd ='Click on it to download. <br><a type="" class="btn" href="'.$link.'" download><img src="'.base_url('assets/images/pdf.png').'" style="width:32%"></a>';

         }
        }
        if(!empty($link)){
          echo '<div class="modal-header">
                <div class="pull-left">
                  <h4 class="modal-title"><strong>Proof of delivery</strong></h4>
                </div>
                <div class="pull-right">
                  <a type="" class="btn" href="'.$link.'" download><i class="fa fa-download"></i></a>
                </div>
              </div>
              <div class="modal-body">
                <div class="row"> <div class="col-lg-12">'.$pd.'</div> </div>
              </div>';
        }
        else {  echo '<div class="modal-header"> <div class="pull-left"> <h4 class="modal-title"><strong>Proof of delivery is not available..</strong></h4></div></div>';}
        echo '<div class="modal-footer"><button type="button" class="btn btn-danger" data-bs-dismiss="modal">Ok</button></div>';
    }
    public function smartr_cancel(){
        $lrnum = $this->input->post('lrnum');
        $order = $this->supportmodel->search_col('order_waybills','awb_status,topay,ftopay,total',array('lrnum'=>$lrnum));
        $url='https://api.smartr.in/api/v1/cancellation/';
        $show = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>'Smartr'));
        $accesstoken = 'Bearer '.$show->jwt;
        $data = array(array('waybillNumber'=>$lrnum,'WaybillStatus'=> 'Cancelled','cancelledRemarks'=>'Cancel by Seller'));
        $data_json = json_encode($data);
        $output = $this->curl_post($url,$accesstoken, $data_json);

        if($output[0]['success']==true){
             $post['login_id'] = $this->session->userdata('login_id');
            if($order->awb_status=='Manifested'){
               $post['reason'] = 'Refund For Order Cancellation LR No : '.$lrnum;
               $num = $this->supportmodel->getRows('wallet',array('reason'=>$post['reason']));
               if($num==0 && $order->topay!='Yes' && $order->ftopay!='Yes' && $this->user->wallet=='Prepaid'){
                   $post['date']= date('Y-m-d H:i:s');
                   $post['amount'] = $order->total;
                   $post['status']= 'Confirm';
                   $post['add_by']= 'Self';
                   $this->supportmodel->insert('wallet',$post);
               }
               $this->supportmodel->update_condition('order_waybills', ['awb_status'=>'Not Picked',], ['lrnum'=>$lrnum]);
            }
            $msg = 'Package '.$lrnum.' has been cancelled, If you wish to create the order again, Go to create order.';
        }
        else {$msg = 'Package '.$lrnum.' has not been cancelled, Please Try Again.';}

        echo '<div class="modal fade none-border show in" id="canc" style="display:block" >
                 <div class="modal-dialog modal-sm"> <div class="modal-content">
                    <div class="modal-header">
                      <h4 class="modal-title"><strong>Cancel Order</strong></h4>
                      <button type="button" class="btn-close" onClick="window.location.reload();"></button>
                    </div>
                    <div class="modal-body">
                       <div class="row"><div class="col-lg-12">
                          <div class="form-group">
                            <label class="control-label mb-1"> '.$msg.' </label>
                          </div>
                       </div> </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-danger" onClick="window.location.reload();">Ok</button> </div>
                 </div> </div>
             </div> ';
    }

    public function search($count=0) {
        $this->upper('Order Search');
        $login_id = $this->session->userdata('login_id');
        $condition=  "login_id= '".$login_id."' and status='Complete'";
        $condition1= "login_id= '".$login_id."'";
         if($count==='all'){ $count=0; $this->session->unset_userdata('submit');}
        if(!empty($this->input->post('submit')) || !empty($this->session->userdata('submit')) || !empty($this->input->post('lrn'))){
            $this->session->set_userdata('submit','submit');
             ///-------- payment ---------///
            if(!empty($this->input->post('payment'))){ $payment = $this->input->post('payment'); $this->session->set_userdata('payment',$payment);}
            else { $payment = $this->session->userdata('payment');}
            if(!empty($payment) && $payment!='All'){
               if($payment=='To-Pay'){$condition.= " and topay='Yes'"; $condition1.= " and topay='Yes'";   }
               else if($payment=='Franchise-ToPay'){$condition.= " and ftopay='Yes'"; $condition1.= " and ftopay='Yes'"; }
               else if($payment=='Prepaid'){$condition.= " and d_mode like '%".$payment."%'"; $condition1.= " and payment_mode like '%".$payment."%'"; }
               else{$condition.= " and d_mode='CoD' and topay='' and ftopay=''"; $condition1.= " and payment_mode='COD' and topay='' and ftopay=''"; }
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
            if(!empty($status) && $status != 'All'){$condition.= " and awb_status='".$status."'"; $condition1.= " and status='".$status."'";}
             //--------- Date----------//
            if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
            else { $date = $this->session->userdata('date');  }

            if(!empty($date) && $date!='All'){
               if($date=='Today'){ $order_date = date('Y-m-d');   $condition.= " and date like '%".$order_date."%'"; $condition1.= " and date like '%".$order_date."%'";  }
               else if($date=='Yesterday'){$order_date = date('Y-m-d',strtotime("-1 days")); $condition.= " and date like '%".$order_date."%'"; $condition1.= " and date like '%".$order_date."%'";  }
               else if($date=='7 Days'){$order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-7 days"));  }
               else if($date=='30 Days'){ $order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-30 days"));  }
               else if($date=='This Month'){ $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';   $order_date2 = date('Y').'-'.$m.'-31';  }
               else if($date=='Last Month'){  $order_date1 = date('Y-m-d', strtotime('first day of last month'));  $order_date2 = date('Y-m-d', strtotime('last day of last month'));}
               else {
                 $order_date1 = $this->input->post('date1');
                 $order_date2 = $this->input->post('date2');
               }
               if(!empty($order_date1) && !empty($order_date2)){
                   $condition.=" and date between  '".$order_date1."' and '".$order_date2."'";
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
           $condition.= " and date between  '".$order_date2."' and '".$order_date1."'";
           $condition1.= " and date between  '".$order_date2."' and '".$order_date1."'";
        }

        $b2b_total  = $this->supportmodel->getRows('order_waybills',$condition);
        $b2c_total  = $this->supportmodel->getRows('b2c_waybills',$condition1);
        if($b2b_total>$b2c_total){$total = $b2b_total;}else{$total = $b2c_total;}
        if($b2b_total==0 || $b2c_total==0){$per=10;}else{$per=5;}

        $config = array();
        $config["base_url"] = base_url()."order/search";
        $config["total_rows"] = $total;
        $config["per_page"] = $per;
        $config["uri_segment"] = 3;

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $key_b2b = $this->supportmodel->show_limit_col('order_waybills','lrnum,id,order_id,awb_status,date,statusLocation,d_mode,topay,ftopay',$config["per_page"], $page,'DESC',$condition);
        $key_b2c = $this->supportmodel->show_limit_col('b2c_waybills','waybill,id,order_id,status,date,statusLocation,payment_mode,topay,ftopay',$config["per_page"], $page,'DESC',$condition1);

        $data["view"] = [];
        foreach ($key_b2b as $view){
            if($view->ftopay=='Yes'){$mode='Franchise-ToPay';}
            else if($view->topay=='Yes'){$mode='To_Pay';}
            else { $mode=$view->d_mode; if($mode=='CoD'){$mode='COD';}}
            $item = array(
			"lrnum"    => $view->lrnum,
 			"id"    => $view->id,
                        "order_id"    => explode(',',$view->order_id)[0],
                        "status"    => $view->awb_status,
                        "date"    => $view->date,
                        "location"    => $view->statusLocation,
                        "mode"    => $mode,
                        "page" => 'order'
 	    );
            array_push($data["view"], $item);
       }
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
       $data['condition'] = $condition;
       $data['condition1'] = $condition1;
       $this->load->view('all_orders',$data);
       $this->load->view('footer');
    }

    public function pickup_request($count=0){
        if($this->user->status==0){ return redirect('dashboard/');}
        $this->upper('Pickup Request');
        $pickup_id=$date='';
         if((!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))) && empty($this->input->post('clear'))){
            $this->session->set_userdata('apply','apply');
            ///-------- pur id ---------///
            if(!empty($this->input->post('pur'))){ $pickup_id =$this->input->post('pur'); }

            ///-------- date ---------///
            if(!empty($this->input->post('date'))){$date = $this->input->post('date'); $this->session->set_userdata('date',$date);}
             else { $date= $this->session->userdata('date');}
             if(!empty($date) && $date!='All'){$date= $date;}
         }
         else {
               $this->session->unset_userdata('apply');
               $this->session->unset_userdata('date');
          }
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;
        $req= array('userid'=>$this->session->userdata('login_id'),'page'=>$page/10+1,'pickup_id'=>$pickup_id,'date'=>$date);
        $api = $this->curl_post(base_url("api/pickup/pickup_list"), '',json_encode($req));
        $list = is_array($api) && is_array($api['data'] ?? null) ? $api['data'] : array();
        $key['pickup_list_unavailable'] = empty($list) || (isset($api['status']) && !$api['status']);
        if($key['pickup_list_unavailable']){ log_message('error','Pickup list API response unavailable or invalid.'); }
        $config = array();
        $config["base_url"] = base_url()."order/pickup_request";
        $config["total_rows"] = max(0,(int)($list['total_rows'] ?? 0));
        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
        $this->pagination->initialize($config);
        $key["count"] = $count;
        $key["links"] = $this->pagination->create_links();
        $key['pickup'] = $this->supportmodel->select_rows('pickup','id,nickname,address,pincode','ASC',array('login_id'=> $this->session->userdata('login_id'),'status'=>'On'));

        $key['data'] = !$key['pickup_list_unavailable'] && is_array($list['data'] ?? null) ? $list['data'] : array();
        $waybill = $this->curl_post(base_url('api/pickup/partner'), '',json_encode(array('userid'=>$this->session->userdata('login_id'))));
        $key['waybill'] = is_array($waybill) ? $waybill : array();
        $key['waybill']['data'] = (!isset($key['waybill']['status']) || $key['waybill']['status']) && is_array($key['waybill']['data'] ?? null)
            ? $key['waybill']['data'] : array();
        $slot = $this->curl_get(base_url('api/pickup/slot'), '');
        $key['slot'] = array('data'=>is_array($slot) && is_array($slot['data'] ?? null) ? $slot['data'] : array());

        // Client pickup choices must come from this customer's service assignment
        // and that assignment's configured pickup vendor only.
        $customerId = (int) $this->session->userdata('login_id');
        $this->db->select('service.*, customer_service_charge.pickup_request_vendor_id, pickup_vendor.name AS pickup_vendor_name');
        $this->db->from('customer_service_charge');
        $this->db->join('service', 'service.id = customer_service_charge.service_id', 'inner');
        $this->db->join('vendor pickup_vendor', 'pickup_vendor.id = customer_service_charge.pickup_request_vendor_id', 'left');
        $this->db->where('customer_service_charge.status', 1);
        $this->db->where("FIND_IN_SET(".$customerId.", customer_service_charge.customer_id) !=", 0);
        $this->db->order_by('customer_service_charge.id', 'DESC');
        $assignedCharges = $this->db->get()->result();

        $final_services = [];
        $seenServiceIds = [];
        foreach ($assignedCharges as $service) {
            $serviceId = (int) $service->id;
            $pickupVendorId = (int) $service->pickup_request_vendor_id;
            $serviceVendorIds = array_filter(array_map('intval', explode(',', (string) $service->vendor)));
            if (isset($seenServiceIds[$serviceId])) {
                continue;
            }
            $seenServiceIds[$serviceId] = true;
            if ($pickupVendorId < 1 || empty($service->pickup_vendor_name) || !in_array($pickupVendorId, $serviceVendorIds, true)) {
                continue;
            }
            $service->vendor_array = [$service->pickup_vendor_name];
            $final_services[] = $service;
        }

        $key['services'] = $final_services;

        $this->load->view('pickup_request',$key);
        $this->load->view('footer');
        $wal_bal = round($this->wallet+$this->user->capping);
        if($this->user->wallet=='Prepaid' && $wal_bal<=0){
          echo '<div class="modal fade none-border show in" id="pp" style="display:block; background: rgb(0 0 0 / 51%);" >
                <div class="modal-dialog modal-sm">
                   <div class="modal-content"> <div class="modal-header"> </div>
                      <div class="modal-body"> <div class="row">
                         <div class="col-lg-12"> <div class="form-group">
                            <h6 class="control-label mt-4 text-center mb-1">Your wallet amount <span class="red text-bold"><i class="fa fa-inr"></i> '.number_format($this->wallet,2).'</span> is insufficient to create Pickup Request.</h6>
                         </div> </div>
                      </div>  </div>
                  <div class="modal-footer"> <a type="button" class="btn btn-danger" href="'. base_url("wallet/").'">Ok</a>  </div>
                </div> </div></div> ';
        }
    }

    public function send_request_new(){
        $req= array(
               'userid'=>$this->session->userdata('login_id'),
               'pickup_point'=>$this->input->post('pickup_point'),
               'panel'=>$this->input->post('panel'),
               'pickup_date'=>$this->input->post('pickup_date'),
               'pickup_time'=>$this->input->post('pickup_time'),
               'package_count'=>$this->input->post('package_count'),
               'weight'=>$this->input->post('weight'),
               'service'=>$this->input->post('service')
             );
            
        $output = $this->curl_post(base_url('api/pickup/request'), '',json_encode($req));
       if(array_key_exists("status",$output) && $output['status']==true ){ echo '<span class="text-success">Successfully Created Pickup Request.</span>';}
        else{ echo '<span class="text-danger">'.$output['message'].'</span>'; }

    }
    
    public function mail_send_request_new()
    {
        
        $this->load->library('email');
    
        $config = array(
            'protocol'      => 'smtp',
            'smtp_host'     => 'mail.mypafex.in',
            'smtp_port'     => 465,
            'smtp_user'     => '_mainaccount@mypafex.in',
            'smtp_pass'     => 'pafex@#2026',
            'smtp_crypto'   => 'ssl',
            'smtp_timeout'  => 30,
    
            'mailtype'      => 'html',
            'charset'       => 'utf-8',
            'wordwrap'      => TRUE,
    
            'newline'       => "\r\n",
            'crlf'          => "\r\n",
    
            'validation'    => TRUE
        );
    
        $this->email->initialize($config);
    
        // Dummy Request Data
        $req = array(
            'userid'=> 562,
                   'pickup_point'=>32,
                   'panel'=> 'Bluedart Surface',
                   'pickup_date'=>'2026-05-20',
                   'pickup_time'=>'13:00',
                   'package_count'=>1,
                   'service'=>1
        );
    
        // Pickup Details
        $pickway = $this->supportmodel->find_col(
            'pickup',
            'name,address,pincode,city,state,phone',
            $req['pickup_point']
        );
    
        // Customer Details
        $cus_details = $this->supportmodel->find_col( 'registration', 'email,company', $req['userid'] );
         
         // service Details
         $ser_details = $this->supportmodel->find_col( 'service', 'name,mode', $req['service'] );
    
        // Company Name
        $company_name = 'NA';
    
        if (!empty($cus_details->company)) {
    
            $company = $this->supportmodel->find_col(
                'company',
                'name',
                $cus_details->company
            );
    
            if (!empty($company)) {
                $company_name = $company->name;
            }
        }
    
    
        // Email Table Message
        $message = '
        <p>
            Dear Sir/Madam,
        </p>
        
        <p>
            Kindly arrange a Pick up for the below details urgently.
            Please make sure the pickups are done as per the confirmed scheduled date,
            also request you to share the AWB details for the same.
        </p>
        
        <p>
            In case of any query, you may please write back to us or alternatively can
            contact our customer support team.
        </p>
        
        <br>

        <table border="1" cellspacing="0" cellpadding="6" width="100%" style="border-collapse:collapse; font-family:Arial; font-size:13px;">
    
            <tr>
                <td colspan="4" style="background:#f2f2f2;">
                    <strong>PICK UP REQUEST:-</strong>
                </td>
            </tr>
    
            <tr>
                <td colspan="2"><strong>CONSIGNOR</strong></td>
                <td colspan="2"><strong>CONSIGNEE</strong></td>
            </tr>
    
            <tr>
                <td><strong>PERSON NAME</strong></td>
                <td>'.$pickway->name.'</td>
    
                <td><strong>PERSON NAME</strong></td>
                <td></td>
            </tr>
    
            <tr>
                <td><strong>COMPANY NAME</strong></td>
                <td>'.$company_name.'</td>
    
                <td><strong>COMPANY NAME</strong></td>
                <td></td>
            </tr>
    
            <tr>
                <td><strong>ADDRESS 1</strong></td>
                <td>'.$pickway->address.'</td>
    
                <td><strong>ADDRESS 1</strong></td>
                <td></td>
            </tr>
    
            <tr>
                <td><strong>ZIP / PIN CODE</strong></td>
                <td>'.$pickway->pincode.'</td>
    
                <td><strong>ZIP / PIN CODE</strong></td>
                <td></td>
            </tr>
    
            <tr>
                <td><strong>CITY</strong></td>
                <td>'.$pickway->city.'</td>
    
                <td><strong>CITY</strong></td>
                <td></td>
            </tr>
    
            <tr>
                <td><strong>STATE</strong></td>
                <td>'.$pickway->state.'</td>
    
                <td><strong>STATE</strong></td>
                <td></td>
            </tr>
    
            <tr>
                <td><strong>PHONE NUMBER</strong></td>
                <td>'.$pickway->phone.'</td>
    
                <td><strong>PHONE NUMBER</strong></td>
                <td></td>
            </tr>
    
            <tr>
                <td><strong>EMAIL ADDRESS</strong></td>
                <td>'.$cus_details->email.'</td>
    
                <td><strong>EMAIL ADDRESS</strong></td>
                <td></td>
            </tr>
    
            <tr>
                <td><strong>PICK UP DATE</strong></td>
                <td>'.date('d/m/Y', strtotime($req['pickup_date'])).'</td>
    
                <td><strong>BOOKING NUMBER</strong></td>
                <td></td>
            </tr>
    
            <tr>
                <td><strong>NO OF BOXES</strong></td>
                <td>'.$req['package_count'].'</td>
    
                <td><strong>SERVICE TYPE</strong></td>
                <td>'.$ser_details->name.'</td>
            </tr>
    
            <tr>
                <td><strong>MODE</strong></td>
                <td>'.$ser_details->mode.'</td>
    
                <td><strong>REFERENCE #</strong></td>
                <td></td>
            </tr>
    
            <tr>
                <td><strong>PICK UP TIME</strong></td>
                <td>'.date('h:i A', strtotime($req['pickup_time'])).'</td>
    
                <td><strong>E WAY BILL NUMBER</strong></td>
                <td></td>
            </tr>
    
        </table>
        ';
    
        // Mail Setup
        $this->email->from(
            '_mainaccount@mypafex.in',
            'PRAKASH AIR FREIGHT INDIA PVT LTD'
        );
    
        $this->email->to('vp.vijaypandey123@gmail.com');
    
        $this->email->subject('Pickup Request Mail');
    
        $this->email->message($message);
        $this->email->send();
        // Send Mail
//         if ($this->email->send()) {
    
//             echo "Mail Sent Successfully";
    
//         } else {
//             echo "<pre>";
//             print_r($this->email->print_debugger());
//             echo "</pre>";
//         }
} 
     
    public function challan($lrnum){
        $this->upper('Delivery Challan');
        $data['order'] = $this->supportmodel->search_col('order_waybills','lrnum,customer_id,pickup,qty,n_value,description,inv,date,consignee_gst_tin,hsn,cweight',array('lrnum'=>$lrnum));
        $data['pickup'] = $this->supportmodel->find('pickup',$data['order']->pickup);
        $data['address'] = $this->supportmodel->find('address',$data['order']->customer_id);
        $this->load->view('delivery_challan',$data);
        $this->load->view('footer');
    }

    public function file_check($str){
        $allowed_mime_types = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
        if(isset($_FILES['file']['name']) && $_FILES['file']['name'] != ""){
            $mime = get_mime_by_extension($_FILES['file']['name']);
            $fileAr = explode('.', $_FILES['file']['name']);
            $ext = end($fileAr);
            if(($ext == 'csv') && in_array($mime, $allowed_mime_types)){ return true;  }
            else{ $this->form_validation->set_message('file_check', 'Please select only CSV file to upload.');  return false; }
        }
        else{ $this->form_validation->set_message('file_check', 'Please select a CSV file to upload.');  return false; }
    }
}
