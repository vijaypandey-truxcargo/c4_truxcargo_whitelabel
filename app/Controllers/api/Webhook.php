<?php  
include("Apic.php");   
use Restserver\Libraries\REST_Controller;

class Webhook extends Apic{
    function __construct() {
        parent::__construct();  
    }
    public function index_post(){  
        $jsonobj = file_get_contents('php://input');
        $data = json_decode($jsonobj);
        $awb = $data->Shipment->AWB;   
        $view = $this->supportmodel->search_col('b2c_waybills','ofd,id,login_id,status,ship_with,waybill,topay,ftopay,ship_with,pickup,city,order_pk,payment_mode,cod_amount,rto,total' ,"(waybill='".$awb."'  or mps like '%".$awb."%')");  
         $header = $this->input->get_request_header('Authorization');
        if($view && $header=='pafexA82Hx111pV'){
            $user = $this->supportmodel->find_col('registration','b2c_wallet,gstpercentage',$view->login_id);
            $wallet_type = $user->b2c_wallet;  
            $id = $view->id;
            $ship_with = $view->ship_with;
            $waybill = $view->waybill;
            $topay = $view->topay;
            $ftopay = $view->ftopay;
            $partner = $this->supportmodel->find_col('partner','percentage,charge',$ship_with);      
            $status1= $view->status;
            $post = array();
            $status = $data->Shipment->Status->Status;
            $type = $data->Shipment->Status->StatusType;
            
            $post['remark'] = $data->Shipment->Status->Instructions;
            $post['statusLocation'] = $data->Shipment->Status->StatusLocation;
            $post['statusDate'] = date('d-m-Y',strtotime(explode(',',$data->Shipment->Status->StatusDateTime)[0]));
            if(!empty($data->Shipment->PickUpDate) && empty($view->pickupDate) && $status!='Manifested' && $status!='Not Picked'){ $post['pickupDate'] =date('d-m-Y',strtotime(explode(',',$data->Shipment->PickUpDate)[0]));}
            else if($status=='Manifested' || $status=='Not Picked'){$post['pickupDate'] ='';}
            else if($status=='Dispatched' && empty($view->ofd)){$post['ofd'] = date('Y-m-d',strtotime(explode(',',$data->Shipment->Status->StatusDateTime)[0]));}
            
            if($type=='RT'){ $post['rto_status']='RTO_INTRANSIT';}  
            else if($status=='RTO'){ $post['rto_status']='RTO_Delivered';}
            
            if($post['remark']=='Seller cancelled the order (UD)'){$status='Not Picked';}
            if($status!=$status1){
                $post['status'] = $status;
                if($wallet_type=='Prepaid'){ 
                    
                    if($status!='RTO' && $status1=='RTO'){ 
                        $reason1=  'Debit For Order Return AWB NO : '.$waybill;
                        $this->supportmodel->delete_condition('wallet',array('reason'=>$reason1));
                    }
                    
                    if($status=='RTO' || $status=='Returned'){
                        if($view->payment_mode=='Prepaid'){$minus=0;}
                        else{
                            $cod = $view->cod_amount*$partner->percentage/100;
                            if($cod>$partner->charge){$minus=$cod;}else{$minus=$partner->charge;}
                        }
                        $rto = $view->rto + $view->rto*$user->gstpercentage/100 - $minus;
               
                       if($view->ftopay=='Yes' || $view->topay=='Yes'){$rto = $view->total + $rto;}
                       $wal['reason']=  'Debit For Order Return AWB NO : '.$waybill;
                       $num = $this->supportmodel->getRows('wallet',array('reason'=>$wal['reason']));
                       if($rto>0 && $num==0 && $wallet_type=='Prepaid'){ 
                           $wal['login_id'] = $view->login_id;
                           $wal['amount']= '-'.$rto; 
                           $wal['date']= date('Y-m-d H:i:s');
                           $wal['status']= 'Confirm';
                           $wal['add_by']= 'Auto';
                           $this->supportmodel->insert('wallet',$wal);
                        }
                    }
                    if($status=='Not Picked' && $topay!='Yes' && $ftopay!='Yes'){
                        $wal['reason']=  'Refund For Order cancellation AWB NO : '.$waybill;
                        $num = $this->supportmodel->getRows('wallet',array('reason'=>$wal['reason']));
                        if($num==0){
                            $wal['login_id']=$view->login_id;
                            $wal['amount']= $view->total;
                            $wal['date']= date('Y-m-d H:i:s');
                            $wal['status']= 'Confirm';
                            $wal['add_by']= 'Auto';
                            $this->supportmodel->insert('wallet',$wal); 
                       }
                       $this->supportmodel->delete_condition('wallet',array('reason'=>'Debit For Order Connect Again AWB NO :'.$waybill));
                        $this->supportmodel->delete_condition('wallet',array('reason'=>'Debit For Order Return AWB NO : '.$waybill));
                    }
                    if($view->status=='Not Picked' && $topay!='Yes' && $ftopay!='Yes'){
                       $reason = 'Refund For Order cancellation AWB NO : '.$waybill;
                       $rcon = "reason like '%".$reason."%'";
                       $wnum = $this->supportmodel->getRows('wallet',$rcon);
                       $wal['reason']=  'Debit For Order Connect Again AWB NO :'.$waybill;
                       $wnum1 = $this->supportmodel->getRows('wallet',array('reason'=>$wal['reason'],'login_id'=>$view->login_id));
                       if($wnum==1 && $wnum1==0){
                         $wal['login_id']=$view->login_id;
                         $wal['amount']= '-'.$view->total;
                         $wal['date']= date('Y-m-d H:i:s');
                         $wal['status']= 'Confirm';
                         $wal['add_by']= 'Auto';  
                         $this->supportmodel->insert('wallet',$wal);
                       }  
                    }
                  }
            }
            if(!empty($post)){  $this->supportmodel->update('b2c_waybills',$post,$id);}
            // $file = "/home/kavitech/public_html/b2b/assets/Delhivery.txt";
            // $log = "\n\n".'GUID - '.date('Y-m-d H:i')."================================================================\n";
            // $log .= 'REQUEST - '.$awb." - ".json_encode($post). "\n\n";
           //  file_put_contents($file, $log, FILE_APPEND | LOCK_EX);
             $this->response(['status' => TRUE,'message' => "Successfully Updated"], REST_Controller::HTTP_OK);
            
        }
        else {
            if($header!='pafexA82Hx111pV'){$msg='Invalid Authorization Token';}
            else {$msg ="This AWB ".$awb." is not belongs to TRUXCARGO's Account";}
             $this->response(['status' => FALSE,'message' => $msg], REST_Controller::HTTP_OK);
        }
    }
     
    public function lrcopy_post(){  
        $jsonobj = file_get_contents('php://input');
        $data = json_decode($jsonobj);
        $status = $data->success;   
         $header = $this->input->get_request_header('Authorization');
        if($status && $header=='pafexA82Hx111pV'){
            $pdf = $data->data->presigned_url; 
            $job_id = $data->data->job_id; 
            $this->supportmodel->update_condition('lr_lable',array('pdf'=>$pdf),array('job_id'=>$job_id));
            $this->response(['status' => TRUE,'message' => "Successfully Updated"], REST_Controller::HTTP_OK);
        }
        else {
            if($header!='pafexA82Hx111pV'){$msg='Invalid Authorization Token';}
            else {$msg =$status;}
            $this->response(['status' => FALSE,'message' => $msg], REST_Controller::HTTP_OK);
        }
    }
    
    public function podupdate_post()
    {
        $json=file_get_contents('php://input');
    
        $headers=function_exists('getallheaders')?getallheaders():[];
    
        file_put_contents( FCPATH.'uploads/expressbees_pod_log.txt', json_encode([ 'time'=>date('Y-m-d H:i:s'), 'headers'=>$headers, 'body'=>json_decode($json,true) ]).PHP_EOL, FILE_APPEND );
    
        $data=json_decode($json,true);
    
        if(empty($data['AWBNO'])){
            $this->response([ 'status'=>FALSE, 'message'=>'AWB Missing' ],REST_Controller::HTTP_OK); return;
        }
    
        $token=$this->input->get_request_header('XBKey');
    
        if($token=='Basav39523TiJya'){
    
            $awb=trim($data['AWBNO']);
            $view=$this->supportmodel->search('order_waybills',['lrnum'=>$awb]);
    
            if($view){
                
                if(!empty($data['PODLink'])){
                   $this->supportmodel->update('order_waybills',['pod_link'=>$data['PODLink']],$view->id);
                }
    
                $this->curlget('https://mypafex.in/Jobstatus/status/'.$awb,''); 
    
                $this->response([ 'status'=>TRUE, 'message'=>'Webhook Updated Successfully' ],REST_Controller::HTTP_OK);
    
            }else{
    
                $this->response([ 'status'=>FALSE, 'message'=>'AWB Not Found' ],REST_Controller::HTTP_OK);
    
            }
    
        }else{
    
           $this->response([ 'status'=>FALSE, 'message'=>'Invalid Authorization Token' ],REST_Controller::HTTP_OK);
    
        }
    }
    
    public function bluedartUat_post()
    {
        $json = file_get_contents('php://input');
    
        $headers = function_exists('getallheaders') ? getallheaders() : [];
    
        file_put_contents(
            FCPATH.'uploads/bluedart_uat_log_new.txt',
            json_encode([
                'time'    => date('Y-m-d H:i:s'),
                'headers' => $headers,
                'body'    => json_decode($json, true)
            ]).PHP_EOL,
            FILE_APPEND
        );
      
        $data = json_decode($json, true); 

        if(!is_array($data) || empty($data['statustracking']) || !is_array($data['statustracking'])){
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid Bluedart payload'
            ], REST_Controller::HTTP_OK);
            return;
        }

        $updated = array();
        $not_found = array();
        $without_pod = array();

        foreach($data['statustracking'] as $tracking){
            $shipment = isset($tracking['Shipment']) && is_array($tracking['Shipment'])
                ? $tracking['Shipment']
                : array();
            $awb = isset($shipment['WaybillNo']) ? trim((string)$shipment['WaybillNo']) : '';
            if($awb === ''){ continue; }

            $pod_images = isset($shipment['Scans']['PODDCImages']['PODImage'])
                ? $shipment['Scans']['PODDCImages']['PODImage']
                : array();
            if(!is_array($pod_images)){ $pod_images = array($pod_images); }
            $pod_image = isset($pod_images[0]) ? trim((string)$pod_images[0]) : '';
            if($pod_image === ''){
                $without_pod[] = $awb;
                continue;
            }

            $base64_image = preg_replace('#^data:image/[^;]+;base64,#i', '', $pod_image);
            if(base64_decode($base64_image, TRUE) === FALSE){
                $without_pod[] = $awb;
                continue;
            }

            $view = $this->supportmodel->search('order_waybills', array('lrnum'=>$awb));
            if(!$view){
                $not_found[] = $awb;
                continue;
            }

            
            if($this->supportmodel->update('order_waybills',array('pod_link'=>json_encode($pod_image)),$view->id)){
                $updated[] = $awb;
            }
        }

        $this->response([
            'status' => !empty($updated),
            'message' => !empty($updated)
                ? 'Bluedart POD image saved successfully'
                : 'No POD image was saved',
            'updated_awb' => $updated,
            'awb_not_found' => $not_found,
            'pod_image_missing' => $without_pod
        ], REST_Controller::HTTP_OK);
    }

    public function bluedartPro_post()
    {
        $json = file_get_contents('php://input');
    
        $headers = function_exists('getallheaders') ? getallheaders() : [];
    
        file_put_contents(
            FCPATH.'uploads/bluedart_pro_log_new.txt',
            json_encode([
                'time'    => date('Y-m-d H:i:s'),
                'headers' => $headers,
                'body'    => json_decode($json, true)
            ]).PHP_EOL,
            FILE_APPEND
        );
      
        $data = json_decode($json, true);

        if(!is_array($data) || empty($data['statustracking']) || !is_array($data['statustracking'])){
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid Bluedart payload'
            ], REST_Controller::HTTP_OK);
            return;
        }

        $updated = array();
        $not_found = array();
        $without_pod = array();

        foreach($data['statustracking'] as $tracking){
            $shipment = isset($tracking['Shipment']) && is_array($tracking['Shipment'])
                ? $tracking['Shipment']
                : array();
            $awb = isset($shipment['WaybillNo']) ? trim((string)$shipment['WaybillNo']) : '';
            if($awb === ''){ continue; }

            $pod_images = isset($shipment['Scans']['PODDCImages']['PODImage'])
                ? $shipment['Scans']['PODDCImages']['PODImage']
                : array();
            if(!is_array($pod_images)){ $pod_images = array($pod_images); }
            $pod_image = isset($pod_images[0]) ? trim((string)$pod_images[0]) : '';
            if($pod_image === ''){
                $without_pod[] = $awb;
                continue;
            }

            $base64_image = preg_replace('#^data:image/[^;]+;base64,#i', '', $pod_image);
            if(base64_decode($base64_image, TRUE) === FALSE){
                $without_pod[] = $awb;
                continue;
            }

            $view = $this->supportmodel->search('order_waybills', array('lrnum'=>$awb));
            if(!$view){
                $not_found[] = $awb;
                continue;
            }

            
            if($this->supportmodel->update('order_waybills',array('pod_link'=>json_encode($pod_image)),$view->id)){
                $updated[] = $awb;
            }
        }

        $this->response([
            'status' => !empty($updated),
            'message' => !empty($updated)
                ? 'Bluedart POD image saved successfully'
                : 'No POD image was saved',
            'updated_awb' => $updated,
            'awb_not_found' => $not_found,
            'pod_image_missing' => $without_pod
        ], REST_Controller::HTTP_OK);
    } 
     
    // public function podupdate_post(){
    //     $json = file_get_contents('php://input');
    //     // file_put_contents( FCPATH.'uploads/expressbees_pod_log.txt', date('Y-m-d H:i:s')." => ".$json.PHP_EOL, FILE_APPEND );

    //     $headers = function_exists('getallheaders') ? getallheaders() : [];
        
    //     $logData = [
    //         'time'    => date('Y-m-d H:i:s'),
    //         'headers' => $headers,
    //         'body'    => json_decode($json, true)
    //     ];
        
    //     file_put_contents(
    //         FCPATH.'uploads/expressbees_pod_log.txt',
    //         json_encode($logData).PHP_EOL,
    //         FILE_APPEND
    //     );
        
    //     $data = json_decode($json, true); 
    //     if(empty($data['AWBNO'])){
    //         $this->response([
    //             'status' => FALSE,
    //             'message' => 'AWB Missing'
    //         ], REST_Controller::HTTP_OK);
    //         return;
    //     } 
    //     $token = $this->input->get_request_header('XBKey');
    //     if ($token == 'Basav39523TiJya') {
    //         $awb = trim($data['AWBNO']);
    //         $view  = $this->supportmodel->search('order_waybills',array('lrnum'=>$awb));
            
    //         if ($view) {
    //             $user = $this->supportmodel->search( 'registration', array('id' => $view->login_id) );
    //             $total = $view->total;
    //             $statusCode = trim($data['StatusCode']);
    //             $ostatus = $view->awb_status;
    //             $post = [
    //                 'remark'         => $data['Remarks'] ?? '',
    //                 'statusLocation' => $data['CurrentLocation'] ?? '',
    //                 'statusDate'     => ($data['StatusDate'] ?? '').' '.($data['StatusTime'] ?? '')
    //             ];
    //             $rto_status = '';
    //             if($statusCode == 'DLVD'){
    //                 $post['awb_status'] = 'Delivered';
    //                 $post['delivered']  = date('Y-m-d');
    //             }else if($statusCode == 'OFD'){
    //                 $post['awb_status'] = 'Dispatched';
    //             }else if($statusCode == 'IT' || $statusCode == 'STD'){
    //                 $post['awb_status'] = 'In Transit';
    //             }else if($statusCode == 'UD' || $statusCode == 'UAD'){
    //                 $post['awb_status'] = 'Undelivered';
    //             }else if($statusCode == 'RTO' || $statusCode == 'RTD'){
    //                 $post['awb_status'] = 'RTO';
    //             }else if($statusCode == 'LOST'){
    //                 $post['awb_status'] = 'LOST';
    //             }else{
    //                  $post['awb_status'] = 'Pending';
    //             }
    //             if(!empty($data['PODLink'])){
    //                 $post['pod_link'] = $data['PODLink'];
    //             }
    //             $status = $post['awb_status'];

    //             if($status == 'Delivered' || $status == 'In Transit'){
    //                 $reason1 = 'Debit For Order Return LR NO : '.$view->lrnum;
    //                 $this->supportmodel->delete_condition( 'wallet', array('reason' => $reason1) );

    //             }else if($status == 'Not Picked'){
    //                 $reason1 = 'Debit For Order Connect Again LR No : '.$view->lrnum;
    //                 $this->supportmodel->delete_condition( 'wallet', array('reason' => $reason1) );
    //             }

    //             if(!empty($status) && $ostatus != $status){

    //                 if($view->awb_status == 'Not Picked' && $user->wallet == 'Prepaid'){

    //                     $reason = 'Refund For Order Cancellation LR No : '.$view->lrnum;

    //                     $wnum = $this->supportmodel->getRows( 'wallet', "reason like '%".$reason."%'" );

    //                     $wnum1 = $this->supportmodel->getRows( 'wallet', "reason like '%Debit For Order Connect Again LR No : ".$view->lrnum."%'" );

    //                     if($wnum == 1 && $wnum1 == 0){

    //                         $wal['login_id'] = $view->login_id;
    //                         $wal['amount']   = '-'.$total;
    //                         $wal['reason']   = 'Debit For Order Connect Again LR No : '.$view->lrnum;
    //                         $wal['date']     = date('Y-m-d H:i:s');
    //                         $wal['status']   = 'Confirm';
    //                         $wal['add_by']   = 'Auto';

    //                         $this->supportmodel->insert('wallet',$wal);
    //                     }
    //                 }

    //                 if(($status == 'RTO' || $status == 'Returned')  && !empty($total)   && $user->wallet == 'Prepaid'){
    //                      if($view->d_mode == 'CoD'){
    //                         $post['cod'] = 0;
    //                         $new_amt = $view->lastpay - $view->gst - $view->cod;
    //                         $post['gst'] = $new_amt * $user->gstpercentage / 100;
    //                         $post['lastpay'] = $post['total'] = $new_amt + $post['gst'];
    //                         $total = $post['total'];
    //                     }
    //                     $debit = $total - $view->cod - ($view->cod * $user->gstpercentage / 100);
    //                     $wnum = $this->supportmodel->getRows( 'wallet', array( 'reason' => 'Debit For Order Return LR No : '.$view->lrnum ) );
    //                     $amt = 0;
    //                     $num1 = $this->supportmodel->getRows( 'weight_recon', "awb='$view->lrnum' and status!='Close'" );
    //                     if($num1 > 0){
    //                         $wallet = $this->supportmodel->search_col( 'wallet', 'amount', array( 'reason' => 'Debit For Weight Reconciliation of AWB No : '.$view->lrnum ) );
    //                         if($wallet){
    //                             $amt = str_replace('-','',$wallet->amount);
    //                         }
    //                     }
    //                     $debit += $amt;

    //                     if($wnum == 0){

    //                         $wal['login_id'] = $view->login_id;
    //                         $wal['amount']   = '-'.$debit;
    //                         $wal['reason']   = 'Debit For Order Return LR No : '.$view->lrnum;
    //                         $wal['date']     = date('Y-m-d H:i:s');
    //                         $wal['status']   = 'Confirm';
    //                         $wal['add_by']   = 'Auto';

    //                         $this->supportmodel->insert('wallet',$wal);
    //                     }
                    
    //                 }
    //                 if($status == 'Not Picked' && !empty($total) && $user->wallet == 'Prepaid'){
    //                     $wnum2 = $this->supportmodel->getRows( 'wallet', array( 'reason' => 'Refund For Order Cancellation LR No : '.$view->lrnum ) );
    //                      if($wnum2 == 0){
    //                         $wal['login_id'] = $view->login_id;
    //                         $wal['amount']   = $total;
    //                         $wal['reason']   = 'Refund For Order Cancellation LR No : '.$view->lrnum;
    //                         $wal['date']     = date('Y-m-d H:i:s');
    //                         $wal['status']   = 'Confirm';
    //                         $wal['add_by']   = 'Auto';
    //                         $this->supportmodel->insert('wallet',$wal);
    //                     }
    //                 }

    //             }

    //             $this->supportmodel->update('order_waybills',$post,$view->id);
    //             $this->response(['status' => TRUE,'message' => 'Webhook Updated Successfully'], REST_Controller::HTTP_OK);  

    //         }else{
    //             $this->response(['status' => FALSE,'message' => 'AWB Not Found'], REST_Controller::HTTP_OK);  
    //         }

    //     }else{
    //          $this->response(['status' => FALSE,'message' => 'Invalid Authorization Token'], REST_Controller::HTTP_OK);  
    //     }

    // }
    
  }