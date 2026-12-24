<?php  
class Inv extends CI_Controller{
    function __construct() {
        parent::__construct();  
    }
   
    public function b2c_report($id) {
        $invoice = $this->supportmodel->find_col('b2c_billing','awb,login_id',$id);
        $awb = explode(',', $invoice->awb);
        echo '<table class="table table-bordered" id="report" style="display:none"><thead> <tr>
                    <th>Master Waybill</th>
                    <th>Order Id</th>
                    <th>Boxes</th>
                    <th>Client Name</th>
                    <th>Consignee Name</th>
                    <th>Pick up Date</th>
                    <th>Final Status Date</th>
                    <th>Origin City</th>
                    <th>Destination City</th>
                    <th>Pin</th>
                    <th>Order Type</th>
                    <th>Product Name</th>
                    <th>Product Value</th>
                    <th>COD</th>
                    <th>Shipment Status</th>
                    <th>Chargeble Weight</th>
                    <th>Chargeble Amount</th>
                    </tr></thead><tbody>';
         $total=0;
         foreach ($awb as $awb){
             $condition= "login_id=".$invoice->login_id." and waybill='".$awb."'";  
             $order = $this->supportmodel->search_col('b2c_waybills','status,payment_mode,products_desc,order_id,quantity,lastpay,name,statusDate,pickupDate,pickup,charged_weight,city,pin,total_amount,cod_amount',$condition);
             $user = $this->supportmodel->find_col('registration','username',$invoice->login_id);
             $pickup = $this->supportmodel->find_col('pickup','city',$order->pickup);
             if($pickup){$ocity = $pickup->city;} else {$ocity = '';}      
             $recon = $this->supportmodel->search_col('weight_recon','charged_weight',array('awb'=>$awb));
             if($recon){$weight = $recon->charged_weight;} else {$weight = $order->charged_weight;}      
               $sum = $order->lastpay;
               $total = $total + $sum;
               $cweight = $weight/1000;
         echo '<tr>
                     <td>'.$awb.'</td>
                    <td>'.$order->order_id.'</td>
                    <td>'.$order->quantity.'</td>
                    <td>'.$user->username.'</td>
                    <td>'.str_replace(',', ' ',$order->name).'</td>
                    <td>'.$order->pickupDate.'</td>
                    <td>'.date('d-m-Y',strtotime($order->statusDate)).'</td> 
                    <td>'.str_replace(',', ' ',$ocity).'</td>     
                    <td>'.str_replace(',', ' ',$order->city).'</td>     
                    <td>'.$order->pin.'</td>    
                    <td>'.$order->payment_mode.'</td>    
                    <td>'.str_replace(',', ' ',$order->products_desc).'</td>        
                    <td>'.$order->total_amount.'</td> 
                    <td>'.$order->cod_amount.'</td>  
                    <td>'.$order->status.'</td> 
                    <td>'.$cweight.' Kg</td> 
                    <td>'.round($sum,2).'</td>      
                </tr>  ';
        }
        echo '</tbody><tfoot><tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td><b>Total</b></td> <td><b>'.round($total,2).'</b></td></tr></tfoot>';
         echo '</table>';
     
         $this->csv('b2c_invoice');     
    }
    
    public function b2b_report($id) {
         $invoice = $this->supportmodel->find_col('b2b_billing','lr,login_id,title,invoice_no',$id);
         $lr = explode(',', $invoice->lr);
         echo '<script src="'.base_url("backend/js/jquery.min.js").'"></script><table class="table table-bordered" id="report" style="display:none1">
                  <thead> <tr>
                    <th>LR No.</th>
                    <th>Master Waybill</th>
                    <th>Order Id</th>
                    <th>Count of Boxes</th>
                    <th> Weight</th>
                    <th>Vol. Weight</th>
                    <th>Shipping Partner</th>
                    <th>Client Name</th>
                    <th>Consignee Name</th>
                    <th>Pick up Date</th>
                    <th>Final Status Date</th>
                    <th>Origin City</th>
                    <th>Destination City</th>
                    <th>Pin</th>
                    <th>Order Type</th>
                    <th>Product Name</th>
                    <th>Product Value</th>
                    <th>COD Collectable</th>
                    <th>Shipment Status</th>
                    <th>Rates</th>                    
                    <th>Final Billable Weight</th>
                    <th>Freight Charges</th>
                    <th>FSC Charges</th>
                    <th>Forwards Frt Charges (Frt + FSC)</th>
                    <th>RTO Frt Charges (Frt + FSC)</th>
                    <th>Total FRT (FWD+RTO)</th>
                    <th>ROV</th>
                    <th>Green Tax</th>
                    <th>Insurance</th>
                    <th>COD</th>
                    <th>Waybill Charge</th>
                    <th>ODA</th>
                    <th>Handling Charge</th>
                    <th>FM Charge</th>
                    <th>Appointment Charge</th>
                    <th>Green Charge</th>
                    <th>LM Charge</th>
                    <th>Discount</th>
                    <th>GST</th>
                    <th>Total Total</th>
                    </tr></thead><tbody>';
         $total=0;
         foreach ($lr as $lr){
             $condition= "login_id=".$invoice->login_id." and lrnum='".$lr."'";  
             $order = $this->supportmodel->search('order_waybills',$condition);
          if($order){
             $user = $this->supportmodel->find_col('registration','username,gstpercentage',$invoice->login_id);
             $pickup = $this->supportmodel->find_col('pickup','city',$order->pickup);
             $address = $this->supportmodel->find_col('address','pincode,city,name,state',$order->customer_id);
             if($pickup){$ocity = $pickup->city;} else {$ocity = '';}
               
             if($order->topay=='Yes'){$payment_mode='To-Pay';} else {$payment_mode=$order->d_mode;}
             $nval = explode(',',$order->n_value);
             $n_value=0;
             foreach ($nval as $nval){$n_value = $n_value + $nval; }
             
             $qty = explode(',',$order->qty);
             $quantity=0;
             foreach ($qty as $qty){ $quantity = $quantity + $qty; }
             
             $count = explode(',',$order->count);
             $width = explode(',',$order->width);
             $height = explode(',',$order->height);
             $length = explode(',',$order->length);
             $dweight=0; 
             
             $num = $this->supportmodel->getRows('matrix_charge',array('login_id'=> $order->login_id,'panel'=>$order->panel));
             $panel = $order->panel;
             
             if($num>0){$mcon = "login_id='".$order->login_id."' and panel='".$panel."'";}
             else{$mcon = "panel='".$panel."' and login_id=''";}
             $info = $this->supportmodel->search('matrix_charge',$mcon);
             
             if($info){$divisor = $info->divisor;} else {$divisor=4500;}             
                
             for($i=0;$i<sizeof($length);$i++){ $dweight = $dweight + $count[$i]*$length[$i]*$width[$i]*$height[$i]/$divisor; }
              
             $fwrd = $order->freight + $order->fsc;
             if($order->awb_status=='RTO'){
                 $rto=$fwrd; $sum = 2*$order->lastpay;
                 if($order->panel=='Rivigo'){$sum = $sum+150; $rto = $rto+127.12;}
              }
             else{$rto=0;   $sum = $order->lastpay;}
             if($order->panel=='Rivigo' && substr($address->pincode, 0,2)=='11'){if($order->cweight<150){ $green=150;} else {$green= round($weight);}  }
             else {$green=0;}
             $total = $total + $sum;
             $tfr= $fwrd +$rto;
             
             if($order->insurance=='Yes'){$rov =0; $insurance = $order->rov;}
             else { $rov = $order->rov; $insurance=0;}
             $gstpr = $user->gstpercentage + 100;
             $taxable = $sum*100/$gstpr; $gst= $sum- $taxable;
             $pro = str_replace(',', ' ',$order->description);
             echo '<tr>
                    <td>'.$lr.'</td>
                    <td>'. explode(',', $order->waybills)[0].'</td>    
                    <td>'. explode(',', $order->order_id)[0].'</td>  
                    <td>'.$quantity.'</td>
                    <td>'.round($order->weight,2).'</td>  
                    <td>'.round($dweight,2).'</td>  
                     <td>'. $order->panel.'</td>  
                    <td>'.$user->username.'</td>
                    <td>'.str_replace(',', '-',$address->name).'</td>
                    <td>'.$order->pickupDate.'</td>
                    <td>'.date('d-m-Y',strtotime($order->statusDate)).'</td> 
                    <td>'.$ocity.'</td>     
                    <td>'.$address->city.'</td>     
                    <td>'.$address->pincode.'</td>    
                    <td>'.$payment_mode.'</td>    
                    <td>'.preg_replace('/[^A-Za-z0-9\-]/', ' ',$pro).'</td>        
                    <td>'.round($n_value,2).'</td> 
                    <td>'.$order->amount.'</td>  
                    <td>'.$order->awb_status.'</td> 
                    <td>'.$order->rate.'</td>   
                    <td>'.$order->cweight.'</td> 
                    <td>'.round($order->freight,2).'</td> 
                    <td>'.round($order->fsc,2).'</td> 
                    <td>'.round($fwrd,2).'</td>  
                    <td>'.round($rto,2).'</td>
                    <td>'.round($tfr,2).'</td>
                    <td>'.round($rov,2).'</td>
                    <td>'.round($green,2).'</td>
                    <td>'.round($insurance,2).'</td>
                    <td>'.round($order->cod,2).'</td>
                    <td>'.round($order->docket,2).'</td>   
                    <td>'.round($order->oda,2).'</td>   
                    <td>'.round($order->handling,2).'</td>     
                    <td>'.round($order->fm,2).'</td>
                    <td>'.round($order->abc,2).'</td>
                    <td>'.round($order->green,2).'</td>
                    <td>'.round($order->lm,2).'</td>  
                    <td>'.round($order->discount,2).'</td>    
                    <td>'.round($gst,2).'</td>       
                    <td>'.round($sum).'</td>      
                </tr>  ';
        }
        else {
            echo '<tr>
                    <td>'.$lr.'</td> <td></td><td></td><td></td><td></td><td></td><td></td> <td></td><td></td><td></td><td></td> <td></td><td></td> <td></td><td></td> <td></td><td></td>  <td></td> <td></td> <td></td> <td></td>  <td></td> <td></td>  <td></td>  <td></td>  <td></td>  <td></td>  <td></td>   <td></td><td></td> <td></td><td></td><td></td> <td></td><td></td><td></td> <td></td><td></td> <td></td>      
                </tr>  '; 
        }         
         }
        
        echo '</tbody><tfoot><tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td> <td></td>  <td></td>  <td></td> <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td><b>Total</b></td> <td><b>'.round($total).'</b></td></tr></tfoot>';
        echo '</table>';  
        $this->csv($invoice->title.$invoice->invoice_no);  
     }
    
    public function receipt($id){
        $wconfig = $this->supportmodel->find_col('config','email,password,company,gst,cin,pan,tan,address,phone,holder_name,account,ifsc',1);  
      
        $invoice = $this->supportmodel->find('b2b_billing',$id);
        $customer = $this->supportmodel->find_col('registration','gstpercentage',$invoice->login_id);
        $gstpr = $customer->gstpercentage + 100;
        $amount = $invoice->amount*100/$gstpr; $gst= $invoice->amount- $amount;
        $htmlContent = '<script src="'.base_url('backend/js/jquery.min.js').'"></script><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">'.link_tag('assets/css/style.css').'<link rel="stylesheet" href="'.base_url('assets/css/print.css').'" media="print"><div class="container"><div class="row">
            <div class="col-lg-12"><div class="col-lg-12"><h3 class="text-center" style="margin:26px; font-weight:700">Request for Payment from '.$wconfig->company.'</h3>
            <button class="pull-right btn btn-primary" onclick="printDiv()" style="margin-left:10%"><i class="fa fa-print"></i> Print</button>
             <button onclick="DownloadPdf()"  class="btn btn-success pull-right ml-1"><i class="fa fa-download"></i> Download</button></div><div id="invoice" class="invoice" style="margin:1% auto 4%">
                  <div class="invoice-body row">
                      <div class="col-lg-5">
                          <div class="invoice-logo">
                              <img src="'.base_url('assets/images/logo.png').'">
                          </div>
                      </div>
                      <div class="col-lg-7">
                          <div class="invoice-header-info">
                              <h3>TAX INVOICE</h3>
                              <span class="status '.$invoice->status.'">'.$invoice->status.'</span>
                           </div>
                      </div>
                      <div class="clearfix"></div>
                      <div class="col-lg-6">
                          <p class="mt-1"><b>'.$wconfig->company.'</b><br>
                               CIN : '.$wconfig->cin.'<br>
                              PAN : '.$wconfig->pan.'<br>
                              GST : '.$wconfig->gst.'<br>
                              TAN : '.$wconfig->tan.'<br>
                              ORIGINAL FOR RECIPIENT</p>
                       </div>    
                      <div class="col-lg-6">
                          <p class="mt-1 text-right"><b> Address:</b><br>
                               '.$wconfig->address.'<br>
                              +91 '.$wconfig->phone.'</p>
                       </div>   
                      <div class="clearfix"></div>
                      <hr>
                      <div class="col-lg-8">                          
                          <p><b>Bill To,</b></p>
                          <p style="font-weight: 500">'.$invoice->company.'</p>
                           <p>'.$invoice->address1.' </p>
                          <p>'.$invoice->state.'</p>
                      </div>
                      <div class="col-lg-4 text-right">
                          <p><b>Invoice Number :</b> &nbsp; &nbsp; '.$invoice->title.$invoice->invoice_no.'</p>
                          <p><b>Invoice Date : </b> &nbsp; &nbsp; '.date('d-M-Y', strtotime($invoice->end_date)).'</p>';
                     if($invoice->unpaid>0){
                  $htmlContent.=  '<p><b>Amount Due (INR) : </b> &nbsp; &nbsp; '.number_format(($invoice->unpaid),2).'</p>';
                        }
                    $htmlContent.='</div><div class="col-lg-12 mt-1">
                          <table class="table table-bordered mt-1">
                              <tr>
                                  <th>Item</th>
                                  <th>Description</th>
                                  <th>Unit Cost</th>
                                  <th>Quantity</th>
                                  <th>Line Total</th>
                               </tr>
                                <tr>
                                   <td>B2B Services</td>
                                   <td>B2B Services for the date from '.date('d-M-Y', strtotime($invoice->start_date)).' to  '.date('d-M-Y', strtotime($invoice->end_date)).'</td>
                                   <td>'.number_format(round($amount),2).'</td>
                                   <td>1</td>
                                   <td>'.number_format(round($amount),2).'</td>
                               </tr>
                               <tr>
                                   <td colspan="4" class="text-right">Sub Total </td>
                                   <td>'.number_format(round($amount),2).'</td>
                               </tr>';
                                if($invoice->state=='delhi' || $invoice->state=='Delhi'|| $invoice->state=='DELHI'){
                              $htmlContent .=  '<tr>
                                   <td colspan="4" class="text-right">CGST @'.($customer->gstpercentage/2).'% </td>
                                   <td>'.number_format($gst/2,2) .'</td>
                               </tr>
                                <tr>
                                   <td colspan="4" class="text-right">SGST @'.($customer->gstpercentage/2).'% </td>
                                   <td>'.number_format($gst/2,2).'</td>
                               </tr>';
                               } else {
                                 $htmlContent .= '<tr>
                                   <td colspan="4" class="text-right">IGST @'.$customer->gstpercentage.'% </td>
                                   <td>'.number_format($gst,2).'</td>
                               </tr>';
                                }
                                $htmlContent .= '<tr>
                                   <td colspan="4" class="text-right"><b> Total</b> </td>
                                   <td><b>'.number_format(round($invoice->amount),2).'</b></td>
                               </tr>';
                                 if($invoice->unpaid>0){
                                 $htmlContent .= '<tr>
                                   <td colspan="4" class="text-right"><b> Amount Due (INR)</b> </td>
                                   <td><b>'.number_format(round($invoice->unpaid),2).'</b></td>
                               </tr>';
                                 }
                    $htmlContent.=  '</table> </div>
                      <div class="col-lg-12 mt-1">
                          <p><b>Terms :</b></p>
                          <p>Please make all cheques/DD payable to'.$wconfig->company.'<br>
                              Remittance to be made to the following accounts<br>
                               A/C Holder Name: '.$wconfig->holder_name.'<br>
                              A/C Number: '.$wconfig->account.'<br>
                              IFSC Code: '.$wconfig->ifsc.'</p>                            
                          <p class="mt-1">Please download the charge calculator from given link: <a href="'.base_url("inv/b2b_report/{$invoice->id}").'" target="_blank"><b>Report</b></a> </p>
                      </div>  
                      <div class="col-lg-12">
                          <p class="fcopy">This is computer generated invoice and does not require any stamp or signature</p>
                       </div>
                   </div>
              </div> </div></div>
              </div> <script src="'.base_url("backend/js/pdf.js").'"></script>	
        <script>
         function DownloadPdf(){ 
         kendo.drawing.drawDOM("#invoice", { 
          forcePageBreak: ".page-break", 
          paperSize: "A4",
          margin: { top: ".8cm", bottom: ".8cm", left: ".8cm", right: ".8cm" },
          scale: 0.6,
          height: 500, 
          template: $("#page-template").html(),
          keepTogether: ".prevent-split"
        })
         .then(function(group){
          kendo.drawing.pdf.saveAs(group, "'.$invoice->title.$invoice->invoice_no.'.pdf")
         });
        }
        function printDiv() {
          var divName="invoice";
          var printContents = document.getElementById(divName).innerHTML;
          var originalContents = document.body.innerHTML;
          document.body.innerHTML = printContents;
          window.print();
          document.body.innerHTML = originalContents;
        }
         </script> '; 
       echo  $htmlContent;
    }     
     ///-------- Paytm response for invoice--------------////////
    public function pgResponse_invoice($id) {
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
           $invoice = $this->supportmodel->find('b2b_billing',$id);
           $post['invoice_no'] = $id;
           $post['date'] = date('Y-m-d');
           $post['amount'] = $this->input->post('TXNAMOUNT');
           $post['method'] = 'PayTm';
           $post['notes'] =  'Transaction Id '.$this->input->post('ORDERID');           
            $num = $this->supportmodel->getRows('b2b_memo_billing',array('notes'=>$post['notes']));  
           if($num==0){
             $this->supportmodel->insert('b2b_memo_billing',$post);
             $data['paid'] = $invoice->paid +$this->input->post('TXNAMOUNT');
             $data['unpaid'] = round($invoice->unpaid) - round($post['amount']);
             if($data['unpaid']==0 ||$data['unpaid']<1){$data['status']='Paid';}
             $this->supportmodel->update('b2b_billing',$data,$id);
             $this->receipt_copy($id,$this->input->post('TXNAMOUNT'),'PAYTM');
           }
         $this->session->set_userdata('login_id',$invoice->login_id);  
         redirect('wallet/success');
	}
	else { redirect('wallet/failure');}
     }
     else {redirect('wallet/failure');}
    }
   
     ///-------- invoice receipt pay --------------////////
    public function receipt_copy($id,$amount,$method) {
       $this->load->library('email');
       $wconfig = $this->supportmodel->find_col('config','email,password,company,address,phone',1);  
      
       $invoice = $this->supportmodel->find('b2b_billing',$id);
       $user = $this->supportmodel->find_col('registration','email',$invoice->login_id);
       $htmlContent = '<div marginwidth="0" marginheight="0">	
	<table width="100%" border="0" cellpadding="0" cellspacing="0" align="center">
	<tbody><tr>
	<td width="100%" valign="top" bgcolor="#f8f8f8">
 	<table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1;border-top:1px solid #e1e1e1;margin-top:50px">
	<tbody><tr><td width="460">
 	   <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody><tr><td height="30"></td></tr></tbody>
            </table>
            <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody><tr><td width="40"></td>
	           <td width="460" style="font-size:16px;color:#b8b9c1;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
                     <img src="'. base_url("assets/images/logo.png").'" style="margin:0 0 20px 0;width:180px" width="180" class="CToWUd a6T" tabindex="0"><div class="a6S" dir="ltr" style="opacity: 0.01; left: 514.405px; top: 391.478px;"><div id=":1dq" class="T-I J-J5-Ji aQv T-I-ax7 L3 a5q" title="Download" role="button" tabindex="0" aria-label="Download attachment " data-tooltip-class="a1V"><div class="wkMEBb"><div class="aSK J-J5-Ji aYr"></div></div></div></div>
 	          </td>
		   <td width="40"></td></tr>
		  <tr><td width="40"></td>
		  <td width="460" style="font-size:16px;color:#b8b9c1;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
				<span style="text-decoration:none;color:#2f2f36;font-weight:bold;font-size:32px;line-height:32px">Payment receipt</span><br>
		 </td><td width="40"></td></tr>
	        <tr><td width="40"></td>
		<td width="460" style="font-size:16px;color:#a0a0a5;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;vertical-align:top">
		  <p style="font-size:18px;color:#444;font-weight:bold;font-family:Helvetica,Arial,sans-serif;text-align:center;margin:0px 0 5px 0">Invoice #'.$invoice->title.$invoice->invoice_no.'</p>
		      for '.$invoice->company.'<br>	Paid  on '.date('M d, Y').'<br><br>
		<span style="font-weight:bold;font-size:12px;line-height:12px">'.$wconfig->company.'<br>
                 '.$wconfig->address.'<br> +91 '.$wconfig->phone.'<br>
		</span>
	</td>
        <td width="40"></td></tr>
	<tr>	<td width="40"></td><td width="512" height="20"></td><td width="40"></td></tr>
        </tbody></table>
 		</td>
	</tr>
	</tbody></table>
 	<table width="460" border="0" cellpadding="0" cellspacing="0" align="center" bgcolor="#ffffff" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1">
	<tbody><tr>
		<td width="209">
 		<table width="209" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody><tr><td width="209" height="5" bgcolor="#ffffff"></td></tr>
			<tr><td width="209" height="1" bgcolor="#e1e1e1"></td></tr>
			<tr><td width="209" height="10" bgcolor="#ffffff"></td>	</tr>
		</tbody></table>
 		</td>
		<td width="42">
 		<table width="42" border="0" cellpadding="0" cellspacing="0" align="center">
			<tbody><tr>
			<td style="text-align:center">
				<img src="'. base_url("assets/images/tick.jpg").'" alt="" border="0" class="CToWUd">
			</td>
			</tr>
		</tbody></table>
 		</td>
		<td width="209">
 		<table width="209" border="0" cellpadding="0" cellspacing="0" align="center">
			<tbody><tr>
			<td width="209" height="5" bgcolor="#ffffff"></td>
			</tr>
			<tr>
			<td width="209" height="1" bgcolor="#e1e1e1"></td>
			</tr>
			<tr>
			<td width="209" height="10" bgcolor="#ffffff"></td>
			</tr>
		</tbody></table>
 		</td>
	</tr>
	</tbody></table>
	<table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1">
	<tbody><tr><td width="460">
  	<table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
	  <tbody><tr>	<td height="20"></td></tr></tbody>
	</table>
        <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
         <tbody><tr><td width="40"></td>
					<td width="510" style="font-size:14px;color:#444;font-weight:normal;text-align:left;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
					Hi '.$invoice->company.',<br><br>Here is your payment receipt  for Invoice #'.$invoice->title.$invoice->invoice_no.', for ₹'.$amount.' INR.<br><br>If you have  any questions, please let us know.<br><br>Thanks,
                                            <br>'.$wconfig->company.'
					</td>
					<td width="40"></td>
				</tr>
 				</tbody>
			</table>
 			<table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
			<tbody><tr><td height="20" colspan="3"></td></tr>
 				<tr>
				<td width="40"></td>
				<td width="510" style="font-size:14px;color:#444;font-weight:normal;text-align:left;font-family:Helvetica,Arial,sans-serif;vertical-align:top">
 					<p style="font-size:18px;border-bottom:1px solid #ffffff;border-top:1px solid #e1e1e1;border-bottom:1px solid #e1e1e1;padding-top:15px;padding-bottom:15px;background:#fefefe;text-align:center;margin:0">
					Payment Amount:	<span style="white-space:nowrap;font-weight:bold;font-size:18px">₹ '.$amount.'</span></p>
					<br>
				</td>
				<td width="40"></td>
				</tr>
 				<tr>
				<td width="40"></td>
				<td width="510" style="font-size:14px;color:#444;font-weight:normal;text-align:left;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
 					<p style="font-size:12px;background:#fefefe;text-align:center;margin:0;font-weight:bold;border-bottom:1px solid #ffffff;border-top:1px solid #ffffff">PAYMENT METHOD:
						<span style="white-space:nowrap;font-weight:normal;font-size:12px">'.$method.'</span>
					</p>
 					<br>
				</td>
				<td width="40"></td>
				</tr>
 			</tbody>
			</table>
		</td></tr>
	</tbody>
	</table>
	<table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1">
	<tbody> <tr><td width="460">
              <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody>	<tr>
		   <td width="40"></td>
		    <td width="510" style="font-size:14px;color:#a0a0a5;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
			<div>
			 <a href="'.base_url("invoice/receipt/{$id}").'" style="background-color:#FFB300;border-radius:200px;color:#ffffff;display:inline-block;font-family:sans-serif;font-size:16px;font-weight:bold;line-height:40px;text-align:center;text-decoration:none;width:200px" target="_blank" data-saferedirecturl="'.base_url("invoice/receipt/{$id}").'">View invoice</a>
			</div>
                    </td>
                    <td width="40"></td></tr>
		    <tr><td width="40"></td><td width="512" height="20"></td>	<td width="40"></td></tr>
		</tbody>
                </table>
		</td>
		</tr>
	</tbody>
	</table>
        <table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1">
	<tbody><tr><td width="460">
           <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody><tr><td width="460" height="10"></td></tr></tbody></table></td></tr></tbody>
           </table>
	<table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#f9f9f9" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1;border-top:1px solid #e1e1e1">
	<tbody><tr><td width="460">
 		<table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
	           <tbody><tr><td height="10"></td></tr></tbody>
                </table>
 		<table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		    <tbody><tr>
			<td width="40"></td>
			<td width="460" style="font-size:16px;color:#b8b9c1;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top"></td>
			<td width="40"></td>
			</tr>
			<tr>
			<td width="40"></td>
			<td width="460" style="font-size:14px;color:#959599;font-weight:normal;font-family:Helvetica,Arial,sans-serif;line-height:20px;text-align:center">
				<p>Thanks for your business.   If this invoice was sent in error, please contact <a href="mailto:'.$wconfig->email.'" style="text-decoration:none;color:#FFB300;font-weight:bold" target="_blank">'.$wconfig->email.'</a></p>
			</td>
			<td width="40"></td>
			</tr>
			<tr>
			<td width="40"></td>
			<td width="512" height="10"></td>
			<td width="40"></td>
			</tr>
		</tbody></table>
 		</td>
	</tr>
	</tbody></table>
	<table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
	<tbody><tr><td width="460" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1;border-bottom:1px solid #e1e1e1;border-radius:0 0 10px 10px;background:#f0f0f0">
             <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody><tr><td height="14"></td></tr></tbody>
              </table>
              </td></tr>
	</tbody></table>
 	<table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
	<tbody><tr><td height="20"></td></tr>
 	<tr><td height="40" style="line-height:1px"></td></tr>
	</tbody></table>
	</td>
	</tr>
	</tbody></table>
 	 </div>';
        $email= $user->email;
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
        $this->email->to($email);
        $this->email->cc('gauravsh334@gmail.com');
        $this->email->from($wconfig->email,$wconfig->company);
        $this->email->subject('Payment Receipt for Invoice #'.$invoice->title.$invoice->invoice_no);
        $this->email->message($htmlContent);
       $this->email->send();
    }
    
    public function reminder(){
       $data = $this->supportmodel->show_condition('b2b_billing','Asc',array('status'=>'Unpaid','live'=>1));
       foreach ($data as $data){
         $user = $this->supportmodel->find('registration',$data->login_id); 
         $due= (strtotime(date('Y-m-d')) - strtotime($data->due_date))/60/60/24;
         if($due%5==0 && $user->wallet=='Postpaid'){
           $this->send_reminder($data->id); 
         }
       }
    }
   
    public  function send_reminder($id){
        $wconfig = $this->supportmodel->find_col('config','email,password,company',1);  
      
        $this->load->library('email');
        $subject = 'Reminder from '.$wconfig->company;
        $data = $this->supportmodel->find('b2b_billing',$id);
        $user = $this->supportmodel->find_col('registration','company,email',$data->login_id);
        $htmlContent = '<div marginwidth="0" marginheight="0">
 	<table width="100%" border="0" cellpadding="0" cellspacing="0" align="center">
	  <tbody>
          <tr>
         	<td width="100%" valign="top" bgcolor="#f8f8f8">
 	          <table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1;border-top:1px solid #e1e1e1;margin-top:50px">
	            <tbody><tr><td width="460">
 	           <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody><tr><td height="30"></td></tr></tbody>
            </table>
            <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody><tr><td width="40"></td>
	           <td width="460" style="font-size:16px;color:#b8b9c1;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
                     <img src="'. base_url("assets/images/logo.png").'" style="margin:0 0 20px 0;width:180px" width="180" class="CToWUd a6T" tabindex="0"><div class="a6S" dir="ltr" style="opacity: 0.01; left: 514.405px; top: 391.478px;"><div id=":1dq" class="T-I J-J5-Ji aQv T-I-ax7 L3 a5q" title="Download" role="button" tabindex="0" aria-label="Download attachment " data-tooltip-class="a1V"><div class="wkMEBb"><div class="aSK J-J5-Ji aYr"></div></div></div></div>
 	          </td>
		   <td width="40"></td></tr>
		  <tr><td width="40"></td>
		  <td width="460" style="font-size:16px;color:#b8b9c1;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
				<span style="text-decoration:none;color:#E53935;font-weight:bold;font-size:22px;line-height:32px">Payment Overdue</span><br>
		 </td><td width="40"></td></tr>
	        <tr><td width="40"></td>
		<td width="460" style="font-size:16px;color:#a0a0a5;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;vertical-align:top">
 	    </td><td width="40"></td></tr>
	<tr>	<td width="40"></td><td width="512" height="20"></td><td width="40"></td></tr>
        </tbody></table>
        <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
         <tbody><tr><td width="40"></td>
	<td width="510" style="font-size:14px;color:#444;font-weight:normal;text-align:left;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
	Hi '.$user->company.',<br><br> Just a friendly reminder that payment on an invoice issued on '.date('M d, Y',strtotime($data->end_date)).' is overdue. This invoice was due on '.date('M d, Y',strtotime($data->due_date)).'. Please submit payment for this invoice as soon as possible.
       <br><br> Thanks,<br> '.$wconfig->company.'</td>
	<td width="40"></td></tr>
 	</tbody>
	</table>
        </td></tr>
	</tbody></table>
 	 <table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1">
	<tbody> <tr><td width="460">
              <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody>	<tr>
		   <td width="40"></td>
		    <td width="510" style="font-size:14px;color:#a0a0a5;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
			<div>
			 <a href="'.base_url("invoice/receipt/{$id}").'" style="background-color:#FFB300;border-radius:200px;color:#ffffff;display:inline-block;font-family:sans-serif;font-size:16px;font-weight:bold;line-height:40px;text-align:center;text-decoration:none;width:200px" target="_blank" data-saferedirecturl="'.base_url("invoice/receipt/{$id}").'">View invoice</a>
			</div>
                    </td>
                    <td width="40"></td></tr>
		    <tr><td width="40"></td><td width="512" height="20"></td>	<td width="40"></td></tr>
		</tbody>
                </table>
		</td>
		</tr>
	</tbody>
	</table>
	<table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1">
	<tbody><tr><td width="460">
  	<table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
	  <tbody><tr>	<td height="20"></td></tr></tbody>
	</table></td>
		</tr>
	</tbody>
	</table>
	<table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1">
	<tbody> <tr><td width="460">
 		</td>
		</tr>
	</tbody>
	</table>
        <table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1">
	<tbody><tr><td width="460">
           <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody><tr><td width="460" height="10"></td></tr></tbody></table></td></tr></tbody>
           </table>
	<table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#f9f9f9" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1;border-top:1px solid #e1e1e1">
	<tbody><tr><td width="460">
 		<table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
	           <tbody><tr><td height="10"></td></tr></tbody>
                </table>
 		<table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		    <tbody><tr>
			<td width="40"></td>
			<td width="460" style="font-size:16px;color:#b8b9c1;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top"></td>
			<td width="40"></td>
			</tr>
			<tr>
			<td width="40"></td>
			<td width="460" style="font-size:14px;color:#959599;font-weight:normal;font-family:Helvetica,Arial,sans-serif;line-height:20px;text-align:center">
				<p>Thanks for your business.  Please contact <a href="mailto:'.$wconfig->email.'" style="text-decoration:none;color:#FFB300;font-weight:bold" target="_blank">'.$wconfig->email.'</a></p>
			</td>
			<td width="40"></td>
			</tr>
			<tr>
			<td width="40"></td>
			<td width="512" height="10"></td>
			<td width="40"></td>
			</tr>
		</tbody></table>
 		</td>
	</tr>
	</tbody></table>
	<table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
	<tbody><tr><td width="460" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1;border-bottom:1px solid #e1e1e1;border-radius:0 0 10px 10px;background:#f0f0f0">
             <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody><tr><td height="14"></td></tr></tbody>
              </table>
              </td></tr>
	</tbody></table>
 	<table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
	<tbody><tr><td height="20"></td></tr>
 	<tr><td height="40" style="line-height:1px"></td></tr>
	</tbody></table>
	</td>
	</tr>
	</tbody></table>
 	 </div>';
        $email= $user->email;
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
        $this->email->to($email);
        $this->email->from($wconfig->email,$wconfig->company);
        $this->email->subject($subject);
        $this->email->message($htmlContent);
        $mail=   $this->email->send();   
    }
    
    public function remittance($code){
        $prefix= substr($code, 0,3);
        if($prefix=='TFR'){$table= 'remittance_franchise'; $rno= str_replace('TFR','', $code); $mode='Franchise-Topay';}
        else{$table= 'remittance';$rno= str_replace('TR','', $code); $mode='COD';}
        $key = $this->supportmodel->search($table,array('rnumber'=>$rno));
       
        $waybill= explode(',',$key->waybill);
         echo '<table class="table table-bordered" id="report" style="display:none"><thead> <tr>
                    <th>Tracking No</th>
                    <th>Order Id</th>
                    <th>Boxes</th>
                    <th>Warehouse Name</th>
                    <th>Consignee Name</th>
                    <th>Destination City</th>
                    <th>Destination Pincode</th>
                    <th>Manifest Date</th>                    
                    <th>Payment Mode</th>
                    <th>Product Name</th>
                    <th>Product Value</th>
                    <th>COD Amount</th>
                    <th>Profit Amount</th>
                    <th>Shipment Status</th>
                    <th>Final Status Date</th>                   
                    </tr></thead><tbody>';
        foreach ($waybill as $waybill){
            $num = $this->supportmodel->getRows('b2c_waybills',array('waybill'=>$waybill)); 
            if($num){ $type='b2c';  $order = $this->supportmodel->search_col('b2c_waybills','count,order_id,pickup,status,products_desc,cod_amount,city,pin,name,date,total_amount,profit,statusDate',array('waybill'=>$waybill));  }
            else{ $type='b2b';    $order = $this->supportmodel->search_col('order_waybills','count,order_id,pickup,awb_status,description,amount,customer_id,date,n_value,profit,statusDate',array('lrnum'=>$waybill));}
            if($order){
                if($type=='b2c'){
                    $name= $order->name;
                    $pin= $order->pin;
                    $city= $order->city;
                    $product=$order->products_desc;
                    $ivalue= $order->total_amount;
                    $cod= $order->cod_amount;
                    $status= $order->status;
                }
                else{ 
                    $consignee= $this->supportmodel->find_col('address','name,city,pincode',$order->customer_id); 
                    $name= $consignee->name;
                    $pin= $consignee->pincode;
                    $city= $consignee->city;
                    $product=$order->description;
                    $value = explode(',', $order->n_value);
                    $ivalue =0;
                    foreach ($value as $value){if($value>0){ $ivalue = $ivalue + $value;}}
                    $cod= $order->amount; 
                    $status= $order->awb_status;
                }
                
                $qty = explode(',', $order->count); $quantity =0;
                foreach ($qty as $qty){ $quantity = $quantity + $qty;}
                $pick= $this->supportmodel->find_col('pickup','nickname',$order->pickup); 
                if($mode=='COD'){$profit=0;}else{$profit=$order->profit;}
                echo '<tr>
                    <td>'.$waybill.'</td>
                    <td>'.$order->order_id.'</td>
                    <td>'.$quantity.'</td>
                    <td>'.str_replace(',', ' ',$pick->nickname).'</td>
                    <td>'.str_replace(',', ' ',$name).'</td>
                    <td>'.$city.'</td>
                    <td>'.$pin.'</td>    
                    <td>'.date('d-m-Y',strtotime($order->date)).'</td> 
                    <td>'.$mode.'</td>     
                    <td>'.str_replace(',', ' ',$product).'</td>     
                    <td>'.$ivalue.'</td>    
                    <td>'.$cod.'</td>    
                    <td>'.$profit.'</td> 
                    <td>'.$status.'</td> 
                    <td>'.date('d-m-Y',strtotime($order->statusDate)).'</td>    
                </tr>  ';
            }
        } 
        echo '</tbody><tfoot>
         <tr> <td></td> <td></td><td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> </tr>    
        <tr> <td><b>Remittance Date</b></td> <td><b>'.date('d-M-Y', strtotime("+1 days $key->due_date")).'</b></td><td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> </tr>
        <tr> <td><b>Remittance Number</b></td> <td><b>'.$code.'</b></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td></tr>
        <tr> <td><b>Remittance Amount</b></td> <td><b>'.$key->amount.'</b></td><td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> </tr>
        <tr> <td><b>Tax + GST</b></td> <td><b>'.$key->charges.'</b></td><td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> </tr> 
        <tr> <td><b>Payable Amount</b></td> <td><b>'.($key->amount-$key->charges).'</b></td><td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> </tr>
        <tr> <td><b>Transaction ID</b></td> <td><b>'.$key->transaction.'</b></td><td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> <td></td> </tr>     
        </tfoot>';
         echo '</table>';
     
        $this->csv('remittance');  
    }
    
    public function csv($name=''){
        if(empty($name)){$title ='report';}else {$title = $name.'_report';}      
        echo '<script>
            function downloadCSV(csv, filename) {
                var csvFile;  var downloadLink;
                csvFile = new Blob([csv], {type: "text/csv"});
                downloadLink = document.createElement("a");
                downloadLink.download = filename;
                downloadLink.href = window.URL.createObjectURL(csvFile);
                downloadLink.style.display = "none";
                document.body.appendChild(downloadLink);
                downloadLink.click();
            }
            function exportTableToCSV(filename) {
                var table_id ="report"; var csv = [];
                var rows = document.querySelectorAll("table#" + table_id + " tr");    
                for (var i = 0; i < rows.length; i++) {
                    var row = [], cols = rows[i].querySelectorAll("td, th");  
                    for (var j = 0; j < cols.length; j++) 
                       row.push(cols[j].innerText);        
                    csv.push(row.join(","));        
                }
                downloadCSV(csv.join("\n"), filename);
            }
            exportTableToCSV("'.$title.'.csv"); window.close();
        </script> ';
    }     
}