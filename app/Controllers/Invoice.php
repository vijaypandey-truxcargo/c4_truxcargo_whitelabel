<?php  
class Invoice extends CI_Controller{
    function __construct() {
        parent::__construct();  
    }
    ////---------------- paytm wallet response -------------//
   
    public function pgResponse_paytm($id,$coupan='') {
        header("Pragma: no-cache");
        require_once(APPPATH."/third_party/paytmlib/config_paytm.php");
        require_once(APPPATH."/third_party/paytmlib/encdec_paytm.php");
        $paytmChecksum = "";  $paramList = array();  $isValidChecksum = "FALSE";

        $paramList = $_POST;
        $paytmChecksum = isset($_POST["CHECKSUMHASH"]) ? $_POST["CHECKSUMHASH"] : ""; 
        $isValidChecksum = verifychecksum_e($paramList, PAYTM_MERCHANT_KEY, $paytmChecksum); 
        if($isValidChecksum == "TRUE") {
 	    if ($_POST["STATUS"] == "TXN_SUCCESS") {
		      $data = [
                 'login_id' => $id,
                 'transaction' => $this->input->post('TXNID'),
                 'order_id' => $this->input->post('ORDERID'),
                 'amount' => $this->input->post('TXNAMOUNT'),
                 'reason' => 'Wallet Recharge',
                 'status' => 'Confirm',
                 'add_by' => 'Self',
                 'date' =>date('Y-m-d H:i:s')
                ];
                $num = $this->supportmodel->getRows('wallet',array('transaction'=>$this->input->post('TXNID')));        
                if($num==0){ 
                    $this->supportmodel->insert('wallet', $data);
                    
                     //--------------percentage discount---------------//
                     $txamt = $this->input->post('TXNAMOUNT');
                      if($txamt>=5000 && 20250130<=date('Ymd') && date('Ymd')<=20250131){
                          if($txamt>=5000 && $txamt<=10000){$pp=2.5;}
                          else if($txamt>10000 && $txamt<=25000){$pp=5;}
                          else if($txamt>25000 && $txamt<=50000){$pp=7;}
                          else if($txamt>50000){$pp=10;}
                          $cas = $txamt*$pp/100;
                          $cash1 = [
                            'login_id' => $id,
                            'transaction' => $this->input->post('TXNID'),
                            'order_id' => '',
                            'amount' => $cas,
                            'reason' => 'Credit For Cashback',
                            'status' => 'Confirm',
                            'add_by' => 'Auto',
                            'date' =>date('Y-m-d H:i:s')
                           ];
                           $this->supportmodel->insert('wallet', $cash1);
                      }
                   
                    //--------------scratch card----------------// 
                    $con = "login_id='".$id."' and (date like '%2024-07%')";
                    $rnum = $this->supportmodel->getRows('reward',$con); 
                    if($this->input->post('TXNAMOUNT')>=10000 && 20240701<=date('Ymd') && date('Ymd')<=20240703 && $rnum<2){
                        $per = rand(3,10);
                        $amt =  $this->input->post('TXNAMOUNT')*$per/100;
                         if($amt>1000){$amt=1000;}
                        $data1 = [
                            'login_id' => $id,
                            'amount' => $amt,
                            'status' => '1',
                            'date' =>date('Y-m-d')
                        ];
                        $this->supportmodel->insert('reward', $data1);            
                    }
                    //-----------coupan code-----------------//
                    
                    $num1 = $this->supportmodel->getRows('coupan',array('login_id'=>$id,'code'=>$coupan)); 
                    $discount = $this->supportmodel->search('payment_code',array('code'=>$coupan,'status'=>'Wallet','recharge<='=>$this->input->post('TXNAMOUNT'))); 
                    if($discount && $num1==0){
                        if($this->input->post('TXNAMOUNT')>=$discount->recharge && $discount->date>=date('Ymd')){
                          if(!empty($coupan)){   $this->supportmodel->insert('coupan', array('login_id'=>$id,'code'=>$coupan));  }
                           $amt = $this->input->post('TXNAMOUNT')*$discount->percent/100;
                           if($amt>$discount->amt){$amt = $discount->amt;}
                           $this->supportmodel->insert('coupan', array('login_id'=>$id,'code'=>$coupan));  
                           $cash = [
                            'login_id' => $id,
                            'transaction' => $coupan,
                            'order_id' => $this->input->post('ORDERID'),
                            'amount' => $amt,
                            'reason' => 'Credit For Cashback',
                            'status' => 'Confirm',
                            'add_by' => 'Auto',
                            'date' =>date('Y-m-d H:i:s')
                           ];
                           $this->supportmodel->insert('wallet', $cash);
                        }
                    }
                }
                $this->session->set_userdata('login_id',$id);    
                redirect('wallet/success');
	    }
	    else { redirect('wallet/failure');}
        }
        else {redirect('wallet/failure');}
    }    
    
     public function scratch_paytm($id,$coupan='') {
       $amount=10000;
                    //--------------scratch card----------------// 
                    $con = "login_id='".$id."' and (date like '%2024-07%')";
                    $rnum = $this->supportmodel->getRows('reward',$con); 
                    if($amount>=10000 && $rnum<2){
                        $per = 2;
                        $amt =  $amount*$per/100;
                         if($amt>1000){$amt=1000;}
                        $data1 = [
                            'login_id' => $id,
                            'amount' => $amt,
                            'status' => '1',
                            'date' =>date('Y-m-d')
                        ];
                        $this->supportmodel->insert('reward', $data1);            
                    }
    }
   
     public function pgResponse_shop($login_id,$id) {
       header("Pragma: no-cache");
       header("Cache-Control: no-cache");
       header("Expires: 0"); 
       require_once(APPPATH . "/third_party/paytmlib/config_paytm.php");
       require_once(APPPATH . "/third_party/paytmlib/encdec_paytm.php");
       
       $paytmChecksum = "";
       $paramList = array();
       $isValidChecksum = "FALSE";

      $paramList = $_POST;
      $paytmChecksum = isset($_POST["CHECKSUMHASH"]) ? $_POST["CHECKSUMHASH"] : ""; 
      $isValidChecksum = verifychecksum_e($paramList, PAYTM_MERCHANT_KEY, $paytmChecksum);  

       if($isValidChecksum == "TRUE") {
 	if($_POST["STATUS"] == "TXN_SUCCESS") {
           $this->supportmodel->update('shop',array('status'=>1,'order_id'=>$this->input->post('ORDERID')),$id);
           $this->session->set_userdata('login_id',$login_id);    
           $this->session->set_userdata('business','B2B'); 
           redirect('wallet/success');
	}
	else { $this->supportmodel->delete('shop',$id); redirect('wallet/failure');}
     }
     else { $this->supportmodel->delete('shop',$id); redirect('wallet/failure');}
   }
   
    public function  automis(){
        $wconfig = $this->supportmodel->find_col('config','email,password,company',1);  
      
        $body ='<p>Dear Client,<br><br>
            Greetings from '.$wconfig->company.'!<br><br>
            Please find attached consolidated data of weight & dimensions of your shipments picked by '.$wconfig->company.' in the last 15 days (excluding today).<br><br>
            Should you have any questions or concerns around the measured weight & dimensions of any shipment, please Reply All to this email.<br><br>
            We will address disputes around weight & dimensions if raised based on this email, however, please note that we will not consider any weight related disputes after the invoices are raised.<br><br>
            Note: Please note that weight & dimensions of these shipments may get updated before final billing based on any disputes raised by the clients and/or based on any inaccuracy identified internally <br><br>
            For your better understanding, following is the meaning of various weight sources mentioned in the report:<br><br></p>
            <ul>
             <li>Profiler,Machine : Highly accurate machine for capturing weight and dimensions</li>
             <li>QC_weight: Manual weight measurements by the Weight QC team deployed at Delhivery centers for monitoring and auditing the weight measurement process</li>
             <li>Final: Weight updates by the Central Billing team in exceptional scenarios where Profiler or QC weights have to be corrected in case of a system glitch/manual error</li>
             <li>Client: Weight & dimensions shared by the client for order manifestation</li>
             <li>Field: Weight & dimensions entered by Shipping Partner Pick-up Executive during the blind pick-up process.</li>
            </ul>
            <br><br>
            <p>Regards,<br>'.$wconfig->company.' Team</p>';
        
        $this->load->library('email');
        $config = array(
          'protocol'  => 'ssmtp',
          'smtp_host' => 'ssl://ssmtp.googlemail.com',
          'smtp_port' => 465,
          'smtp_user' => $wconfig->email,
          'smtp_pass' => $wconfig->password,
          'mailtype'  => 'html',
          'charset'   => 'utf-8',
          'starttls'  => true,
          'newline'   => "\r\n"
        );
        $this->email->initialize($config);
        $this->email->set_mailtype("html");
        $this->email->set_newline("\r\n");
        $res = $this->supportmodel->select_rows('automis','login_id,email','ASC');
        $html='';
        foreach ($res as $res){
            $html = "LRN,Master Waybill,Order Id,No of Boxes,Actual Weight,Dimension Weight,Charged Weight,Dimension(cms),Manifest Date,Pickup Date,Invoice Number,Invoice Value,Client Location/warehouse,Pickup Address,Origin City,Consignee name,Destination City,Pincode,Last Scan Location, Last Scan Date,Current Status,Remarks,Delivered Date,Payment Mode,Collectable COD,Profit Amount\n"; 
       
            $login = $res->login_id;
            $user =  $this->supportmodel->find_col('registration','id,username,email',$login);
            $subject ='MIS Report '.$user->username.' for '.date('d-m-Y');
            $order_date1 = date('Y-m-d',strtotime("+0 days"));           
            $order_date2 = date('Y-m-d',strtotime("-15 days"));
            $condition= "login_id='".$login."' and status='Complete' and date between '".$order_date2."' and '".$order_date1."'";
            $order = $this->supportmodel->show_condition('order_waybills','DESC',$condition); 
            $num =  $this->supportmodel->getRows('order_waybills',$condition);
            
            foreach ($order as $order){ 
               $pick = $this->supportmodel->find('pickup',$order->pickup);
               $customer = $this->supportmodel->find('address',$order->customer_id);
               $count = explode(',',trim($order->count));
               $width = explode(',',trim($order->width));
               $height = explode(',',trim($order->height));
               $length = explode(',',trim($order->length));
               $qty=$dweight=0; $dimension='';
               
               $num1 = $this->supportmodel->getRows('matrix_charge',array('login_id'=> $order->login_id,'panel'=>$order->panel));
               if($num1>0){$mcon = "login_id='".$order->login_id."' and panel='".$order->panel."'";}
               else{$mcon = "panel='".$order->panel."' and login_id=''";}
               $info = $this->supportmodel->search_col('matrix_charge','divisor',$mcon);
               $divisor = $info->divisor;
                
               for($i=0;$i<sizeof($length);$i++){
                   if(!empty($count[$i]) && !empty($length[$i]) && !empty($width[$i]) && !empty($height[$i])){
                   $qty = $qty + $count[$i];
                   $dweight = $dweight + $count[$i]*$length[$i]*$width[$i]*$height[$i]/$divisor;
                   $dimension.= $count[$i].':'.$length[$i].'x'.$width[$i].'x'.$height[$i].'-'; }
               }
               $n_value = explode(',',$order->n_value);
               $invoice_value =0;
               foreach ($n_value as $n_value){  $invoice_value = $invoice_value + $n_value; }
               if($order->awb_status=='Delivered'){ $ddate= $order->statusDate;}  else {$ddate='';}
               $profit=0;
               if($order->topay=='Yes'){ $mode= 'To-Pay';}
               else if($order->ftopay=='Yes'){$mode= 'Franchise-ToPay'; $profit = round($order->profit,2);} 
               else { $mode= $order->d_mode; }
               if($mode=='Prepaid'){$amt=0;}else{$amt=round($order->amount,2);}
               
                $html.= $order->lrnum.",".explode(',',$order->waybills)[0].",".explode(',',$order->order_id)[0].",".$qty.","
                        .round($order->weight,2).",".round($dweight,2).",".round($order->cweight,2).",".$dimension.","
                        .date('d-m-Y',strtotime($order->date)).",".$order->pickupDate.",".explode(',',$order->inv)[0].","
                        .round($invoice_value,2).",".str_replace(',',' ',$pick->nickname).",".str_replace(',',' ',$pick->address).","
                        .$pick->city.",".str_replace(',',' ',$customer->name).",".$customer->city.",".$customer->pincode.","
                        .str_replace(',',' ',$order->statusLocation).",".$order->statusDate.",".$order->awb_status.",".$order->remark.",".$ddate.","
                        .$mode.",".$amt.",".$profit."\n";
            }
            if($num>0){
             $file = 'mis-'.$login.'.csv';
             chmod($file, 0777);
             file_put_contents($file, $html);
             $path = base_url().$file;
             $this->email->clear(TRUE);
             
             if(!empty($res->email)){
                $e= explode(',',$res->email);
                $email="";
                foreach ($e as $e){ 
                    if(empty($email)){$email.= "".$e."";}
                    else {$email.= ",".$e."";}
                    }
             }
             else {$email = $user->email;}
             $this->email->to($email);
             $this->email->from($wconfig->email,$wconfig->company);
             $this->email->subject($subject);
             $this->email->message($body);
             $this->email->attach($path);
             if($this->email->send()){echo $email.'<br>';}
            }            
        } 
    }
    
    public function remittance(){
        $wconfig = $this->supportmodel->find_col('config','email,password,company,website,logo',1);  
        $date = date('Y-m-d', strtotime("-1 day"));
        $this->load->library('email');
        $config = array(
          'protocol'  => 'ssmtp',
          'smtp_host' => 'ssl://ssmtp.googlemail.com',
          'smtp_port' => 465,
          'smtp_user' => $wconfig->email,
          'smtp_pass' => $wconfig->password,
          'mailtype'  => 'html',
          'charset'   => 'utf-8',
          'starttls'  => true,
          'newline'   => "\r\n"
        );
        $this->email->initialize($config);
        $this->email->set_mailtype("html");
        $this->email->set_newline("\r\n");
        $data = $this->supportmodel->show_condition('remittance','ASC',array('due_date'=>$date));
        foreach ($data as $data){
            $user = $this->supportmodel->find_col('registration','email,comapny,first,last',$data->login_id);
            $email = $user->email;
            $waybill= explode(',',$data->waybill); ;
             $htmlContent = '<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head> 
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="x-apple-disable-message-reformatting">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title></title>  
    <style type="text/css">
      @media only screen and (min-width: 620px) {
  .u-row {
    width: 600px !important;
  }
  .u-row .u-col {
    vertical-align: top;
  }
  .u-row .u-col-100 {
    width: 600px !important;
  }
}
@media (max-width: 620px) {
  .u-row-container {
    max-width: 100% !important;
    padding-left: 0px !important;
    padding-right: 0px !important;
  }
  .u-row .u-col {
    min-width: 320px !important;
    max-width: 100% !important;
    display: block !important;
  }
  .u-row {
    width: calc(100% - 40px) !important;
  }
  .u-col {
    width: 100% !important;
  }
  .u-col > div {
    margin: 0 auto;
  }
}
body {
  margin: 0;
  padding: 0;
}

table,
tr,
td {
  vertical-align: top;
  border-collapse: collapse;
}

p {
  margin: 0;
}

.ie-container table,
.mso-container table {
  table-layout: fixed;
}

* {
  line-height: inherit;
}

a[x-apple-data-detectors="true"] {
  color: inherit !important;
  text-decoration: none !important;
}

@media (max-width: 480px) {
  .hide-mobile {
    max-height: 0px;
    overflow: hidden;
    display: none !important;
  }
}
table, td { color: #000000; } a { color: #0000ee; text-decoration: underline; } @media (max-width: 480px) { #u_content_image_1 .v-src-width { width: auto !important; } #u_content_image_1 .v-src-max-width { max-width: 44% !important; } #u_content_heading_2 .v-container-padding-padding { padding: 50px 22px 10px !important; } #u_content_heading_2 .v-text-align { text-align: left !important; } #u_content_text_2 .v-container-padding-padding { padding: 10px 22px !important; } #u_content_text_3 .v-container-padding-padding { padding: 10px 22px 60px !important; } #u_content_menu_2 .v-padding { padding: 6px 20px !important; } }
    </style>
<link href="https://fonts.googleapis.com/css?family=Lato:400,700&display=swap" rel="stylesheet" type="text/css"><link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700&display=swap" rel="stylesheet" type="text/css">
</head>
<body class="clean-body u_body" style="margin: 0;padding: 0;-webkit-text-size-adjust: 100%;background-color: #f1f1f1;color: #000000">
   <table style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;min-width: 320px;Margin: 0 auto;background-color: #f1f1f1;width:100%" cellpadding="0" cellspacing="0">
  <tbody>
  <tr style="vertical-align: top">
    <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top">
   <div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #000000;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
      <div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
  <div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">
  
<table id="u_content_image_1" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 10px 20px 33px;font-family:arial,helvetica,sans-serif;" align="left">
        
<table width="100%" cellpadding="0" cellspacing="0" border="0">
  <tr>
    <td class="v-text-align" style="padding-right: 0px;padding-left: 0px;" align="left">
      <a href="'.$wconfig->website.'" target="_blank">
      <img align="left" border="0" src="'. base_url("uploads/profile/{$wconfig->logo}").'" alt="Logo" title="Logo" style="outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;clear: both;display: inline-block !important;border: none;height: auto;float: none;width: 31%;max-width: 172.67px;" width="172.67" class="v-src-width v-src-max-width"/>
      </a>
    </td>
  </tr>
</table>
      </td>
    </tr>
  </tbody>
</table></div>
  </div>
</div> 
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #fff;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
   <div style="width: 100% !important;">
<div style="padding: 0px;">  
<table style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:0px;font-family:arial,helvetica,sans-serif;" align="left">
        
<table width="100%" cellpadding="0" cellspacing="0" border="0">
  <tr>
    <td class="v-text-align" style="padding-right: 0px;padding-left: 0px;" align="left" width="50%">      
       <h1 style="display: block;margin: 16% 12%; color: #674afe;">COD REMITTANCE</h1>    
    </td>
    
  </tr>
</table>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
 </div>
 </div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #ffffff;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">    
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
<div style="padding: 0px;">  
<table id="u_content_heading_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 44px 10px;font-family:arial,helvetica,sans-serif;" align="left">
  <h1 class="v-text-align" style="margin: 0px; color: #333333; line-height: 140%; text-align: left; word-wrap: break-word; font-weight: normal; font-family: Lato,sans-serif; font-size: 20px;">
    <strong style="text-transform: capitalize;">Dear '.$user->first.',</strong>
  </h1>
      </td>
    </tr>
  </tbody>
</table>
<table id="u_content_text_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px 44px;font-family:arial,helvetica,sans-serif;" align="left">        
  <div class="v-text-align" style="line-height: 170%; text-align: left; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 170%;"><span style="font-family: Lato, sans-serif; font-size: 18px; line-height: 30.6px;">COD Remittance has been generated for this week. <br />  <strong>Remittance No. </strong>- '.$data->prefix.$data->rnumber.'<br /> <strong>Estimated Amount </strong>: Rs. '.$data->amount.'/- <br /><strong> Settlement Date</strong> : '.date('d M, Y', strtotime("1 days $data->due_date")).'  </span></p>
	<table width="100%" border="1" cellpadding="5" cellspacing="0">
	<thead><tr><th>LR NO</th><th>Amount</th></tr></thead>
	<tbody>';
	foreach($waybill as $waybill){
	  $condition= "login_id=".$data->login_id." and awb_status='Delivered' and d_mode='CoD' and topay!='Yes' and ftopay!='Yes' and lrnum='".$waybill."'";    
	  $order = $this->supportmodel->search('order_waybills',$condition);
	  $amt=0;
	  if(!empty($order)){ $amt = $order->amount;} 
	  else {
	      $condition= "login_id=".$data->login_id." and status='Delivered' and payment_mode='COD' and topay!='Yes' and ftopay!='Yes' and waybill= '".$waybill."'"; 
	      $order = $this->supportmodel->search('b2c_waybills',$condition);
	       $amt = $order->cod_amount;
	  }
	  if($amt>0){ $htmlContent.='<tr><td>'.$waybill.'</td><td>'.$amt.'/-</td></tr>';}
	}
	$htmlContent.='</tbody>
	</table>
  </div>
      </td>
    </tr>
  </tbody>
</table>
<table style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
     <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:arial,helvetica,sans-serif;" align="left">
<div class="v-text-align" align="center"> 
    <a href="'.base_url().'/remittance/index/all" target="_blank" style="box-sizing: border-box;display: inline-block;font-family:arial,helvetica,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #674afe; border-radius: 25px;-webkit-border-radius: 25px; -moz-border-radius: 25px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
      <span class="v-padding" style="display:block;padding:15px 20px;line-height:120%;"><span style="font-size: 14px; line-height: 16.8px;">CLICK HERE</span></span>
    </a>
</div>
      </td>
    </tr>
  </tbody>
</table>
<table id="u_content_text_3" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px 44px 60px;font-family:arial,helvetica,sans-serif;" align="left">
  <div class="v-text-align" style="line-height: 140%; text-align: left; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 140%;"><span style="font-family: Lato, sans-serif; font-size: 18px; line-height: 25.2px;">With '.$wconfig->company.' get COD remittance every Friday, Improve cash flow and grow your business with '.$wconfig->company.'`s early COD remittance.</span></p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #525254;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
      
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
  <div style="padding: 0px;">
<table id="u_content_menu_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 10px;font-family:arial,helvetica,sans-serif;" align="left">
        
<div class="menu" style="text-align:center">
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    24500+ Pincodes
  </span>  
    <span style="padding:10px 10px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding hide-mobile">
      |
    </span>
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    Early COD
  </span>
    <span style="padding:10px 10px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding hide-mobile">
      |
    </span> 
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    Multiple Partners
  </span>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #000000;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
     
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
 <div style="padding: 0px;">
  
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:32px 10px 0px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #ffffff; line-height: 140%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 140%;"><span style="font-size: 18px; line-height: 25.2px;"><strong>'.$wconfig->company.'</strong></span></p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #b0b1b4; line-height: 180%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 180%;">801, 8th Floor KLJ Tower,</p>
<p style="font-size: 14px; line-height: 180%;">Netaji Subhash Palace Pitampura, Delhi 110034</p>
  </div>
      </td>
    </tr>
  </tbody>
</table>

<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Montserrat,sans-serif;" align="left">
        
  <table height="0px" align="center" border="0" cellpadding="0" cellspacing="0" width="82%" style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;border-top: 1px solid #9495a7;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%">
    <tbody>
      <tr style="vertical-align: top">
        <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top;font-size: 0px;line-height: 0px;mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%">
          <span>&#160;</span>
        </td>
      </tr>
    </tbody>
  </table>
      </td>
    </tr>
  </tbody>
</table>

<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:0px 10px 13px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #b0b1b4; line-height: 180%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 180%;">&copy; '.date('Y').' All Rights Reserved</p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div> 
  </div>
</div> 
    </div>
  </div>
</div>
  </td>
  </tr>
  </tbody>
  </table> 
</body>
</html>';

             $subject = 'COD Remittance '.$data->prefix.$data->rnumber;
             $this->email->to($email);
             $this->email->from($wconfig->email,$wconfig->company);
             $this->email->subject($subject);
             $this->email->message($htmlContent);
             if($this->email->send()){echo 'Successfully Send Mail';    }
             else{ echo 'Failed';}
        }
    }
    public function remittance_franchise(){
        $wconfig = $this->supportmodel->find_col('config','email,password,company,website,logo',1);  
        
        $date = date('Y-m-d', strtotime("-1 day"));
        $this->load->library('email');
        $config = array(
          'protocol'  => 'ssmtp',
          'smtp_host' => 'ssl://ssmtp.googlemail.com',
          'smtp_port' => 465,
          'smtp_user' => $wconfig->email,
          'smtp_pass' => $wconfig->password,
          'mailtype'  => 'html',
          'charset'   => 'utf-8',
          'starttls'  => true,
          'newline'   => "\r\n"
        );
        $this->email->initialize($config);
        $this->email->set_mailtype("html");
        $this->email->set_newline("\r\n");
        $data = $this->supportmodel->show_condition('remittance_franchise','ASC',array('due_date'=>$date));
        foreach ($data as $data){
            $user = $this->supportmodel->find_col('registration','email,comapny,first,last',$data->login_id);
            $email = $user->email;
            $waybill= explode(',',$data->waybill);
             $htmlContent = '<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head> 
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="x-apple-disable-message-reformatting">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title></title>  
    <style type="text/css">
      @media only screen and (min-width: 620px) {
  .u-row {
    width: 600px !important;
  }
  .u-row .u-col {
    vertical-align: top;
  }
  .u-row .u-col-100 {
    width: 600px !important;
  }
}
@media (max-width: 620px) {
  .u-row-container {
    max-width: 100% !important;
    padding-left: 0px !important;
    padding-right: 0px !important;
  }
  .u-row .u-col {
    min-width: 320px !important;
    max-width: 100% !important;
    display: block !important;
  }
  .u-row {
    width: calc(100% - 40px) !important;
  }
  .u-col {
    width: 100% !important;
  }
  .u-col > div {
    margin: 0 auto;
  }
}
body {
  margin: 0;
  padding: 0;
}

table,
tr,
td {
  vertical-align: top;
  border-collapse: collapse;
}

p {
  margin: 0;
}

.ie-container table,
.mso-container table {
  table-layout: fixed;
}

* {
  line-height: inherit;
}

a[x-apple-data-detectors="true"] {
  color: inherit !important;
  text-decoration: none !important;
}

@media (max-width: 480px) {
  .hide-mobile {
    max-height: 0px;
    overflow: hidden;
    display: none !important;
  }
}
table, td { color: #000000; } a { color: #0000ee; text-decoration: underline; } @media (max-width: 480px) { #u_content_image_1 .v-src-width { width: auto !important; } #u_content_image_1 .v-src-max-width { max-width: 44% !important; } #u_content_heading_2 .v-container-padding-padding { padding: 50px 22px 10px !important; } #u_content_heading_2 .v-text-align { text-align: left !important; } #u_content_text_2 .v-container-padding-padding { padding: 10px 22px !important; } #u_content_text_3 .v-container-padding-padding { padding: 10px 22px 60px !important; } #u_content_menu_2 .v-padding { padding: 6px 20px !important; } }
    </style>
<link href="https://fonts.googleapis.com/css?family=Lato:400,700&display=swap" rel="stylesheet" type="text/css"><link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700&display=swap" rel="stylesheet" type="text/css">
</head>
<body class="clean-body u_body" style="margin: 0;padding: 0;-webkit-text-size-adjust: 100%;background-color: #f1f1f1;color: #000000">
   <table style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;min-width: 320px;Margin: 0 auto;background-color: #f1f1f1;width:100%" cellpadding="0" cellspacing="0">
  <tbody>
  <tr style="vertical-align: top">
    <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top">
   <div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #000000;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
      <div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
  <div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">
  
<table id="u_content_image_1" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 10px 20px 33px;font-family:arial,helvetica,sans-serif;" align="left">
        
<table width="100%" cellpadding="0" cellspacing="0" border="0">
  <tr>
    <td class="v-text-align" style="padding-right: 0px;padding-left: 0px;" align="left">
      <a href="'.$wconfig->website.'" target="_blank">
      <img align="left" border="0" src="'. base_url("uploads/profile/{$wconfig->logo}").'" alt="Logo" title="Logo" style="outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;clear: both;display: inline-block !important;border: none;height: auto;float: none;width: 31%;max-width: 172.67px;" width="172.67" class="v-src-width v-src-max-width"/>
      </a>
    </td>
  </tr>
</table>
      </td>
    </tr>
  </tbody>
</table></div>
  </div>
</div> 
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #fff;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
   <div style="width: 100% !important;">
<div style="padding: 0px;">  
<table style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:0px;font-family:arial,helvetica,sans-serif;" align="left">
        
<table width="100%" cellpadding="0" cellspacing="0" border="0">
  <tr>
    <td class="v-text-align" style="padding-right: 0px;padding-left: 0px;" align="left" width="50%">      
       <h1 style="display: block;margin: 16% 12%; color: #674afe;">FRANCHISE REMITTANCE</h1>    
    </td>
  </tr>
</table>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
 </div>
 </div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #ffffff;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">    
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
<div style="padding: 0px;">  
<table id="u_content_heading_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 44px 10px;font-family:arial,helvetica,sans-serif;" align="left">
  <h1 class="v-text-align" style="margin: 0px; color: #333333; line-height: 140%; text-align: left; word-wrap: break-word; font-weight: normal; font-family: Lato,sans-serif; font-size: 20px;">
    <strong style="text-transform: capitalize;">Dear '.$user->first.',</strong>
  </h1>
      </td>
    </tr>
  </tbody>
</table>
<table id="u_content_text_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px 44px;font-family:arial,helvetica,sans-serif;" align="left">        
  <div class="v-text-align" style="line-height: 170%; text-align: left; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 170%;"><span style="font-family: Lato, sans-serif; font-size: 18px; line-height: 30.6px;">Franchise Remittance has been generated for this week. <br />  <strong>Remittance No. </strong>- '.$data->prefix.$data->rnumber.'<br /> <strong>Estimated Amount </strong>: Rs. '.$data->amount.'/- <br /><strong> Settlement Date</strong> : '.date('d M, Y', strtotime("1 days $data->due_date")).'  </span></p>
	<table width="100%" border="1" cellpadding="5" cellspacing="0">
	<thead><tr><th>LR NO</th><th>Amount</th></tr></thead>
	<tbody>';
	foreach($waybill as $waybill){
	  $condition= "login_id=".$data->login_id." and awb_status='Delivered' and d_mode='CoD' and topay!='Yes' and ftopay='Yes' and lrnum='".$waybill."'";    
	  $order = $this->supportmodel->search_col('order_waybills','profit',$condition);
	  $amt=0;
	  if(!empty($order)){ $amt = $order->profit;} 
	  else {
	      $condition= "login_id=".$data->login_id." and status='Delivered' and payment_mode='COD' and topay!='Yes' and ftopay='Yes' and waybill= '".$waybill."'"; 
	      $order = $this->supportmodel->search_col('b2c_waybills','profit',$condition);
	       $amt = $order->profit;
	  }
	  if($amt>0){ $htmlContent.='<tr><td>'.$waybill.'</td><td>'.$amt.'/-</td></tr>';}
	}
	$htmlContent.='</tbody>
	</table>
  </div>
      </td>
    </tr>
  </tbody>
</table>
<table style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
     <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:arial,helvetica,sans-serif;" align="left">
<div class="v-text-align" align="center"> 
    <a href="'. base_url().'remittance/index/all" target="_blank" style="box-sizing: border-box;display: inline-block;font-family:arial,helvetica,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #674afe; border-radius: 25px;-webkit-border-radius: 25px; -moz-border-radius: 25px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
      <span class="v-padding" style="display:block;padding:15px 20px;line-height:120%;"><span style="font-size: 14px; line-height: 16.8px;">CLICK HERE</span></span>
    </a>
</div>
      </td>
    </tr>
  </tbody>
</table>
<table id="u_content_text_3" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px 44px 60px;font-family:arial,helvetica,sans-serif;" align="left">
  <div class="v-text-align" style="line-height: 140%; text-align: left; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 140%;"><span style="font-family: Lato, sans-serif; font-size: 18px; line-height: 25.2px;">With '.$wconfig->company.' get COD remittance every Friday, Improve cash flow and grow your business with '.$wconfig->company.'`s early COD remittance.</span></p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #525254;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
      
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
  <div style="padding: 0px;">
<table id="u_content_menu_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 10px;font-family:arial,helvetica,sans-serif;" align="left">
        
<div class="menu" style="text-align:center">
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    24500+ Pincodes
  </span>  
    <span style="padding:10px 10px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding hide-mobile">
      |
    </span>
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    Early COD
  </span>
    <span style="padding:10px 10px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding hide-mobile">
      |
    </span> 
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    Multiple Partners
  </span>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #000000;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
     
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
 <div style="padding: 0px;">
  
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:32px 10px 0px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #ffffff; line-height: 140%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 140%;"><span style="font-size: 18px; line-height: 25.2px;"><strong>'.$wconfig->company.'</strong></span></p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #b0b1b4; line-height: 180%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 180%;">801, 8th Floor KLJ Tower,</p>
<p style="font-size: 14px; line-height: 180%;">Netaji Subhash Palace Pitampura, Delhi 110034</p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
 
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Montserrat,sans-serif;" align="left">
        
  <table height="0px" align="center" border="0" cellpadding="0" cellspacing="0" width="82%" style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;border-top: 1px solid #9495a7;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%">
    <tbody>
      <tr style="vertical-align: top">
        <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top;font-size: 0px;line-height: 0px;mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%">
          <span>&#160;</span>
        </td>
      </tr>
    </tbody>
  </table>
      </td>
    </tr>
  </tbody>
</table>

<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:0px 10px 13px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #b0b1b4; line-height: 180%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 180%;">&copy; '.date('Y').' All Rights Reserved</p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div> 
  </div>
</div> 
    </div>
  </div>
</div>
  </td>
  </tr>
  </tbody>
  </table> 
</body>
</html>';
           //  $email = 'tech@digitalcargos.com';   
             $subject = 'Franchise Remittance '.$data->prefix.$data->rnumber;
             $this->email->to($email);
             $this->email->from($wconfig->email,$wconfig->company);
             $this->email->subject($subject);
             $this->email->message($htmlContent);
             if($this->email->send()){echo 'Successfully Send Mail';    }
             else{ echo 'Failed';}
        }
    }
    
    public function weight_recon(){
        $wconfig = $this->supportmodel->find_col('config','email,password,company,website,logo',1);  
        
        $date = date('Y-m-d');
        $this->load->library('email');
        $config = array(
          'protocol'  => 'ssmtp',
          'smtp_host' => 'ssl://ssmtp.googlemail.com',
          'smtp_port' => 465,
          'smtp_user' => $wconfig->email,
          'smtp_pass' => $wconfig->password,
          'mailtype'  => 'html',
          'charset'   => 'utf-8',
          'starttls'  => true,
          'newline'   => "\r\n"
        );
        $this->email->initialize($config);
        $this->email->set_mailtype("html");
        $this->email->set_newline("\r\n");
        $data = $this->supportmodel->distinct_rows('weight_recon','login_id','ASC',"date like '%".$date."%'");
        foreach ($data as $data){
            $user = $this->supportmodel->find('registration',$data->login_id);
            $email = $user->email;
            $htmlContent = '<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head> 
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="x-apple-disable-message-reformatting">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title></title>  
    <style type="text/css">
      @media only screen and (min-width: 620px) {
  .u-row {
    width: 600px !important;
  }
  .u-row .u-col {
    vertical-align: top;
  }

  .u-row .u-col-100 {
    width: 600px !important;
  }
}

@media (max-width: 620px) {
  .u-row-container {
    max-width: 100% !important;
    padding-left: 0px !important;
    padding-right: 0px !important;
  }
  .u-row .u-col {
    min-width: 320px !important;
    max-width: 100% !important;
    display: block !important;
  }
  .u-row {
    width: calc(100% - 40px) !important;
  }
  .u-col {
    width: 100% !important;
  }
  .u-col > div {
    margin: 0 auto;
  }
}
body {
  margin: 0;
  padding: 0;
}

table,
tr,
td {
  vertical-align: top;
  border-collapse: collapse;
}

p {
  margin: 0;
}

.ie-container table,
.mso-container table {
  table-layout: fixed;
}

* {
  line-height: inherit;
}

a[x-apple-data-detectors="true"] {
  color: inherit !important;
  text-decoration: none !important;
}

@media (max-width: 480px) {
  .hide-mobile {
    max-height: 0px;
    overflow: hidden;
    display: none !important;
  }

}
table, td { color: #000000; } a { color: #0000ee; text-decoration: underline; } @media (max-width: 480px) { #u_content_image_1 .v-src-width { width: auto !important; } #u_content_image_1 .v-src-max-width { max-width: 44% !important; } #u_content_heading_2 .v-container-padding-padding { padding: 50px 22px 10px !important; } #u_content_heading_2 .v-text-align { text-align: left !important; } #u_content_text_2 .v-container-padding-padding { padding: 10px 22px !important; } #u_content_text_3 .v-container-padding-padding { padding: 10px 22px 60px !important; } #u_content_menu_2 .v-padding { padding: 6px 20px !important; } }
    </style>
<link href="https://fonts.googleapis.com/css?family=Lato:400,700&display=swap" rel="stylesheet" type="text/css"><link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700&display=swap" rel="stylesheet" type="text/css">
</head>
<body class="clean-body u_body" style="margin: 0;padding: 0;-webkit-text-size-adjust: 100%;background-color: #f1f1f1;color: #000000">
   <table style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;min-width: 320px;Margin: 0 auto;background-color: #f1f1f1;width:100%" cellpadding="0" cellspacing="0">
  <tbody>
  <tr style="vertical-align: top">
    <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top">
   <div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #000000;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
      <div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
  <div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">
  
<table id="u_content_image_1" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 10px 20px 33px;font-family:arial,helvetica,sans-serif;" align="left">
        
<table width="100%" cellpadding="0" cellspacing="0" border="0">
  <tr>
    <td class="v-text-align" style="padding-right: 0px;padding-left: 0px;" align="left">
      <a href="'.$wconfig->website.'" target="_blank">
      <img align="left" border="0" src="'. base_url("uploads/profile/{$wconfig->logo}").'" alt="Logo" title="Logo" style="outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;clear: both;display: inline-block !important;border: none;height: auto;float: none;width: 31%;max-width: 172.67px;" width="172.67" class="v-src-width v-src-max-width"/>
      </a>
    </td>
  </tr>
</table>
      </td>
    </tr>
  </tbody>
</table></div>
  </div>
</div> 
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #fff;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
   <div style="width: 100% !important;">
<div style="padding: 0px;">  
<table style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:0px;font-family:arial,helvetica,sans-serif;" align="left">
        
<table width="100%" cellpadding="0" cellspacing="0" border="0">
  <tr>
    <td class="v-text-align" style="padding-right: 0px;padding-left: 0px;" align="left" width="50%">      
       <h1 style="display: block;margin: 16% 12%; color: #674afe;">Weight Discrepancy</h1>    
    </td>
    
  </tr>
</table>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
 </div>
 </div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #ffffff;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">    
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
<div style="padding: 0px;">  
<table id="u_content_heading_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 44px 10px;font-family:arial,helvetica,sans-serif;" align="left">
        
  <h1 class="v-text-align" style="margin: 0px; color: #333333; line-height: 140%; text-align: left; word-wrap: break-word; font-weight: normal; font-family: Lato,sans-serif; font-size: 20px;">
    <strong style="text-transform: capitalize;">Dear '.$user->first.',</strong>
  </h1>
      </td>
    </tr>
  </tbody>
</table>

<table id="u_content_text_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px 44px;font-family:arial,helvetica,sans-serif;" align="left">        
  <div class="v-text-align" style="line-height: 170%; text-align: left; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 170%;"><span style="font-family: Lato, sans-serif; font-size: 18px; line-height: 30.6px;">
	There are some shipments that have weight discrepancies. You can check weight discrepancies against all your orders.  </span></p>
	<table width="100%" border="1" cellpadding="5" cellspacing="0">
	<thead><tr><th>LR NO</th><th>Previous Weight</th><th>Charged Weight</th></tr></thead>
	<tbody>';
	 $show = $this->supportmodel->show_condition('weight_recon','ASC'," login_id='".$data->login_id."' and date like '%".$date."%'"); 
     foreach($show as $show){
          if(empty($show->wallet)){ $unit ='gms';} else {$unit = 'kg';}
	     $htmlContent.='<tr><td>'.$show->awb.'</td><td>'.$show->weight.' '.$unit.'</td><td>'.$show->charged_weight.' '.$unit.'</td></tr>';
	}
	$htmlContent.='</tbody>
	</table>
  </div>
      </td>
    </tr>
  </tbody>
</table>
<table style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
     <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:arial,helvetica,sans-serif;" align="left">
<div class="v-text-align" align="center"> 
    <a href="'.base_url().'reconciliation" target="_blank" style="box-sizing: border-box;display: inline-block;font-family:arial,helvetica,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #674afe; border-radius: 25px;-webkit-border-radius: 25px; -moz-border-radius: 25px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
      <span class="v-padding" style="display:block;padding:15px 20px;line-height:120%;"><span style="font-size: 14px; line-height: 16.8px;">CLICK HERE</span></span>
    </a>
</div>
      </td>
    </tr>
  </tbody>
</table>

<table id="u_content_text_3" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px 44px 60px;font-family:arial,helvetica,sans-serif;" align="left">
        
  <div class="v-text-align" style="line-height: 140%; text-align: left; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 140%;"><span style="font-family: Lato, sans-serif; font-size: 18px; line-height: 25.2px;">Now no need to worry, With our tech-enabled logistics solution you will be able to manage weight discrepancy, If you have been charged incorrectly from courier partner and estimated the exact weight and dimension of the shipment, you can raise a dispute from the '.$wconfig->company.'`s panel.</span></p>
  </div>

      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #525254;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
      
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
  <div style="padding: 0px;">
  
<table id="u_content_menu_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 10px;font-family:arial,helvetica,sans-serif;" align="left">
<div class="menu" style="text-align:center">
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    24500+ Pincodes
  </span>  
    <span style="padding:10px 10px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding hide-mobile">
      |
    </span>
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    Early COD
  </span>
    <span style="padding:10px 10px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding hide-mobile">
      |
    </span> 
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    Multiple Partners
  </span>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #000000;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
     
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
 <div style="padding: 0px;">
  
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:32px 10px 0px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #ffffff; line-height: 140%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 140%;"><span style="font-size: 18px; line-height: 25.2px;"><strong>'.$wconfig->company.'</strong></span></p>
  </div>
      </td>
    </tr>
  </tbody>
</table>

<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #b0b1b4; line-height: 180%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 180%;">801, 8th Floor KLJ Tower,</p>
<p style="font-size: 14px; line-height: 180%;">Netaji Subhash Palace Pitampura, Delhi 110034</p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
 
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Montserrat,sans-serif;" align="left">
        
  <table height="0px" align="center" border="0" cellpadding="0" cellspacing="0" width="82%" style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;border-top: 1px solid #9495a7;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%">
    <tbody>
      <tr style="vertical-align: top">
        <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top;font-size: 0px;line-height: 0px;mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%">
          <span>&#160;</span>
        </td>
      </tr>
    </tbody>
  </table>
      </td>
    </tr>
  </tbody>
</table>
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:0px 10px 13px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #b0b1b4; line-height: 180%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 180%;">&copy; '.date('Y').' All Rights Reserved</p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div> 
  </div>
</div> 
    </div>
  </div>
</div>
  </td>
  </tr>
  </tbody>
  </table> 
</body>
</html>';
 
          //   $email = 'tech@digitalcargos.com';   
             $subject = 'Weight Discrepancy : '.date('d M Y');
             $this->email->to($email);
             $this->email->from($wconfig->email,$wconfig->company);
             $this->email->subject($subject);
             $this->email->message($htmlContent);
             if($this->email->send()){echo 'Successfully Send Mail';    }
             else{ echo 'Failed';}
        }
}
    public function no_order(){
        $wconfig = $this->supportmodel->find_col('config','email,password,company,website,logo',1);  
        
        $user = $this->supportmodel->select_rows('registration', 'id,first,email','ASC',array('status'=>1) ); 
        $order_date1 = date('Y-m-d',strtotime("+1 days")); $order_date2 = date('Y-m-d',strtotime("-7 days"));  
         $this->load->library('email');
        $week=0;
        foreach($user as $user){
          $condition = "awb_status!='Not Picked' and login_id='".$user->id."' and date between '".$order_date2."' and '".$order_date1."'";        
          $b2b = $this->supportmodel->getRows('order_waybills', array('awb_status!='=>'Not Picked','login_id'=>$user->id));
          $week = $this->supportmodel->getRows('order_waybills', $condition);
          if($b2b>10 && $week <2){
             $name = $user->first;  
             $email = $user->email;
             $htmlContent ='<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head> 
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="x-apple-disable-message-reformatting">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title></title>  
    <style type="text/css">
      @media only screen and (min-width: 620px) {
  .u-row {
    width: 600px !important;
  }
  .u-row .u-col {
    vertical-align: top;
  }

  .u-row .u-col-100 {
    width: 600px !important;
  }
}

@media (max-width: 620px) {
  .u-row-container {
    max-width: 100% !important;
    padding-left: 0px !important;
    padding-right: 0px !important;
  }
  .u-row .u-col {
    min-width: 320px !important;
    max-width: 100% !important;
    display: block !important;
  }
  .u-row {
    width: calc(100% - 40px) !important;
  }
  .u-col {
    width: 100% !important;
  }
  .u-col > div {
    margin: 0 auto;
  }
}
body {
  margin: 0;
  padding: 0;
}

table,
tr,
td {
  vertical-align: top;
  border-collapse: collapse;
}

p {
  margin: 0;
}

.ie-container table,
.mso-container table {
  table-layout: fixed;
}

* {
  line-height: inherit;
}

a[x-apple-data-detectors="true"] {
  color: inherit !important;
  text-decoration: none !important;
}

@media (max-width: 480px) {
  .hide-mobile {
    max-height: 0px;
    overflow: hidden;
    display: none !important;
  }

}
table, td { color: #000000; } a { color: #0000ee; text-decoration: underline; } @media (max-width: 480px) { #u_content_image_1 .v-src-width { width: auto !important; } #u_content_image_1 .v-src-max-width { max-width: 44% !important; } #u_content_heading_2 .v-container-padding-padding { padding: 50px 22px 10px !important; } #u_content_heading_2 .v-text-align { text-align: left !important; } #u_content_text_2 .v-container-padding-padding { padding: 10px 22px !important; } #u_content_text_3 .v-container-padding-padding { padding: 10px 22px 60px !important; } #u_content_menu_2 .v-padding { padding: 6px 20px !important; } }
    </style>
  
<link href="https://fonts.googleapis.com/css?family=Lato:400,700&display=swap" rel="stylesheet" type="text/css"><link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700&display=swap" rel="stylesheet" type="text/css">
</head>

<body class="clean-body u_body" style="margin: 0;padding: 0;-webkit-text-size-adjust: 100%;background-color: #f1f1f1;color: #000000">
   <table style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;min-width: 320px;Margin: 0 auto;background-color: #f1f1f1;width:100%" cellpadding="0" cellspacing="0">
  <tbody>
  <tr style="vertical-align: top">
    <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top">
   <div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #000000;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
      <div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
  <div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">
  
<table id="u_content_image_1" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 10px 20px 33px;font-family:arial,helvetica,sans-serif;" align="left">
        
<table width="100%" cellpadding="0" cellspacing="0" border="0">
  <tr>
    <td class="v-text-align" style="padding-right: 0px;padding-left: 0px;" align="left">
      <a href="'.$wconfig->website.'" target="_blank">
        <img align="left" border="0" src="'. base_url("uploads/profile/{$wconfig->logo}").'" alt="Logo" title="Logo" style="outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;clear: both;display: inline-block !important;border: none;height: auto;float: none;width: 31%;max-width: 172.67px;" width="172.67" class="v-src-width v-src-max-width"/>
      </a>
    </td>
  </tr>
</table>
      </td>
    </tr>
  </tbody>
</table></div>
  </div>
</div> 
    </div>
  </div>
</div>

<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #ffffff;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">    
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
<div style="padding: 0px;">  
<table id="u_content_heading_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 44px 10px;font-family:arial,helvetica,sans-serif;" align="left">
        
  <h1 class="v-text-align" style="margin: 0px; color: #333333; line-height: 140%; text-align: left; word-wrap: break-word; font-weight: normal; font-family: Lato,sans-serif; font-size: 20px;">
    <strong>Hello '.$name.',</strong>
  </h1>
      </td>
    </tr>
  </tbody>
</table>

<table id="u_content_text_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px 44px;font-family:arial,helvetica,sans-serif;" align="left">        
  <div class="v-text-align" style="line-height: 170%; text-align: left; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 170%;"><span style="font-family: Lato, sans-serif; font-size: 18px; line-height: 30.6px;">
	 Hope your week is going well!<br />
	We noticed that you did not ship any consignments from the last 7 days. We just wanted to know if you are facing any kind of issues by using the panel or you have any query related to network then reach out to us, We will be ready to serve you in a better manner.  <br /><br />
	If you’d like then we can also arrange a call to describe you the most loved features and offer you best rate for your upcoming shipments.<br />
Awaiting your response. Have a great day!<br/>
	 
	 Should you have any questions, feel free to reach me.<br /><br />
	 Thanks and regards,<br /> '.$wconfig->company.' Team<br /></span></p> 
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #525254;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
      
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
  <div style="padding: 0px;">  
<table id="u_content_menu_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 10px;font-family:arial,helvetica,sans-serif;" align="left">        
<div class="menu" style="text-align:center">

  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    24500+ Pincodes
  </span>  
    <span style="padding:10px 10px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding hide-mobile">
      |
    </span>  
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    Early COD
  </span>
    <span style="padding:10px 10px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding hide-mobile">
      |
    </span> 
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    Multiple Partners
  </span>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #000000;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
     
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
 <div style="padding: 0px;">
  
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:32px 10px 0px;font-family:Montserrat,sans-serif;" align="left">        
  <div style="color: #ffffff; line-height: 140%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 140%;"><span style="font-size: 18px; line-height: 25.2px;"><strong> '.$wconfig->company.'</strong></span></p>
  </div>
      </td>
    </tr>
  </tbody>
</table>

<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #b0b1b4; line-height: 180%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 180%;">801, 8th Floor KLJ Tower,</p>
<p style="font-size: 14px; line-height: 180%;">Netaji Subhash Palace Pitampura, Delhi 110034</p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Montserrat,sans-serif;" align="left">
        
  <table height="0px" align="center" border="0" cellpadding="0" cellspacing="0" width="82%" style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;border-top: 1px solid #9495a7;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%">
    <tbody>
      <tr style="vertical-align: top">
        <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top;font-size: 0px;line-height: 0px;mso-line-height-rule: exactly;-ms-text-size-adjust: 100%;-webkit-text-size-adjust: 100%">
          <span>&#160;</span>
        </td>
      </tr>
    </tbody>
  </table>
      </td>
    </tr>
  </tbody>
</table>
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:0px 10px 13px;font-family:Montserrat,sans-serif;" align="left">
  <div style="color: #b0b1b4; line-height: 180%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 180%;">&copy; '.date('Y').' All Rights Reserved</p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div> 
  </div>
</div> 
    </div>
  </div>
</div>

  </td>
  </tr>
  </tbody>
  </table> 
</body>
</html>';
             $config = array(
                 'protocol'  => 'ssmtp',
                 'smtp_host' => 'ssl://ssmtp.googlemail.com',
                 'smtp_port' => 465,
                 'smtp_user' =>  $wconfig->email,
                 'smtp_pass' =>  $wconfig->password,
                 'mailtype'  => 'html',
                 'charset'   => 'utf-8',
                 'starttls'  => true,
                 'newline'   => "\r\n"
             );
             $this->email->initialize($config);
             $this->email->set_mailtype("html");
             $this->email->set_newline("\r\n");
             $this->email->to($email);
             $this->email->from($wconfig->email,$wconfig->company);
             $this->email->subject('|| IMPORTANT || 7 Days passed with No Booking');
             $this->email->message($htmlContent);
             if($this->email->send()){echo 'Successfully Send Mail';    }
             else{ echo 'Failed';}  
          }
        } 
    }
}