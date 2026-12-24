<?php include("Secure.php");
class Billing extends Secure{
    function __construct() {
        parent::__construct();        
    }
    
   public function b2c($count=0){
        $this->upper('B2C Billing');
        if($count==='all'){ $count=0; $this->session->unset_userdata('status');} 
        $condition = "login_id='".$this->session->userdata('login_id')."'"; 
        if(!empty($this->input->post('status')) || !empty($this->session->userdata('status'))){
          if(!empty($this->input->post('status'))){ $status = $this->input->post('status');}
          else { $status= $this->session->userdata('status');}  
          $this->session->set_userdata('status',$status);
          if($status!='All'){$condition.= " and status='".$status."'";}
        } 
        if(!empty($this->input->post('awb'))){$condition.= " and awb  like '%".$this->input->post('awb')."%'";}
        $config = array();   
         $total  = $this->supportmodel->getRows('b2c_billing',$condition);
       $per=10;
        $config["base_url"] = base_url() . "billing/b2c"; 
        $config["total_rows"] = $total;
        $config["per_page"] = $per;
        $config["uri_segment"] = 3;
     
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $key["count"] = $count;
        $key["links"] = $this->pagination->create_links();
        $key['bill'] = $this->supportmodel->show_limit_col('b2c_billing','id,title,invoice_no,end_date,amount,unpaid,status',$config["per_page"], $page,'DESC',$condition);
        
        $amount = $this->supportmodel->invoice('b2c_billing','amount',array('login_id'=> $this->session->userdata('login_id')));
        $unpaid = $this->supportmodel->invoice('b2c_billing','unpaid',array('login_id'=> $this->session->userdata('login_id')));
        $key['total'] = $amount;
        $key['paid'] = $amount-$unpaid;
        $key['unpaid'] = $unpaid;         
        $this->load->view('b2c_invoice',$key);     
        $this->load->view('footer');    
    }  
    
    public function b2c_invoice_info($id) {
        $this->upper('B2C Invoice'); 
        $data['invoice'] = $this->supportmodel->find('b2c_invoice',$id);
        $data['user'] = function($id){ return  $this->register_user($id); };
        $this->load->view('b2c_invoice_view',$data);
        $this->load->view('footer');  
    } 
    public function b2c_pvt_info($id) {
        $this->upper('B2C Invoice'); 
        $data['invoice'] = $this->supportmodel->find('b2c_billing',$id);
        $data['user'] = function($id){ return  $this->register_user($id); };         
        $this->load->view('b2c_pvt_view',$data);
        $this->load->view('footer');  
    } 
    
    //----------------B2B-------------------//
    
    public function b2b($count=0){
        $this->upper('B2B Invoices');
         if($count==='all'){ $count=0; $this->session->unset_userdata('status');} 
        $condition = "login_id='".$this->session->userdata('login_id')."'";
        if(!empty($this->input->post('status')) || !empty($this->session->userdata('status'))){
          if(!empty($this->input->post('status'))){ $status = $this->input->post('status');}
          else { $status= $this->session->userdata('status');}  
          $this->session->set_userdata('status',$status);
          if($status!='All'){$condition.= " and status='".$status."'";}
        } 
        if(!empty($this->input->post('awb'))){$condition.= " and lr  like '%".$this->input->post('awb')."%'";}        
        $config = array();
        $total  = $this->supportmodel->getRows('b2b_billing',$condition);
        $per=10;
        $config["base_url"] = base_url() . "billing/b2b";
        $config["total_rows"] = $total;
        $config["per_page"] = $per;
        $config["uri_segment"] = 3;
     
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $key["count"] = $count;
        $key["links"] = $this->pagination->create_links();
        $key['billing'] = $this->supportmodel->show_limit_col('b2b_billing','id,title,invoice_no,end_date,amount,unpaid,status,paid,pdf_file',$config["per_page"], $page,'DESC',$condition);
        
        $key['total'] = $this->supportmodel->invoice('b2b_billing','amount',$condition);
        $key['paid'] = $this->supportmodel->invoice('b2b_billing','paid',$condition);
        $key['unpaid'] = $this->supportmodel->invoice('b2b_billing','unpaid',$condition);
        
        $this->load->view('b2b_invoice',$key);     
        $this->load->view('footer');    
    }
    public function third_party($count=0){
        $this->upper('Third Party Invoice');
        if($count==='all'){ $count=0; $this->session->unset_userdata('status');} 
        $condition = "login_id='".$this->session->userdata('login_id')."' and live='1' and note='Third Party'"; 
        if(!empty($this->input->post('status')) || !empty($this->session->userdata('status'))){
          if(!empty($this->input->post('status'))){ $status = $this->input->post('status');}
          else { $status= $this->session->userdata('status');}  
          $this->session->set_userdata('status',$status);
          if($status!='All'){$condition.= " and status='".$status."'";}
        } 
        if(!empty($this->input->post('awb'))){$condition.= " and lr  like '%".$this->input->post('awb')."%'";}
        $total  = $this->supportmodel->getRows('b2b_billing',$condition);
         $per=10;
        $config = array();
        $config["base_url"] = base_url() . "billing/third_party";
        $config["total_rows"] = $total;
        $config["per_page"] = $per;
        $config["uri_segment"] = 3;
     
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $key["count"] = $count;
        $key["links"] = $this->pagination->create_links();
        $key['billing'] = $this->supportmodel->show_limit_col('b2b_billing','id,title,invoice_no,end_date,amount,unpaid,status,paid',$config["per_page"], $page,'DESC',$condition);
        
        $key['total'] =  $this->supportmodel->invoice('b2b_billing','amount',$condition);
        $key['paid'] =  $this->supportmodel->invoice('b2b_billing','paid',$condition);
        $key['unpaid'] =  $this->supportmodel->invoice('b2b_billing','unpaid',$condition);
        
        $this->load->view('b2b_invoice',$key);     
        $this->load->view('footer');    
    }    
   
    public function b2b_pvt_info($id) {
        $this->upper('B2B Invoice'); 
        $data['invoice'] = $this->supportmodel->find('b2b_billing',$id);
        $data['memo'] = $this->supportmodel->show_condition('b2b_memo_billing','DESC',array('invoice_no'=>$id));
        $data['user'] = function($id){return  $this->register_user($id);  };
        $data['address'] = function($id){ return  $this->b2b_address($id);  };
        $data['memo_amt'] = $this->supportmodel->invoice('b2b_memo_billing','amount',array('id'=>$id));
        $this->load->view('b2b_pvt_view',$data);
        $this->load->view('footer');  
    }     
    
     public function receipt($id,$amount,$method,$table) {
        $this->load->helper('email_configuration');
        $invoice = $this->supportmodel->find_col($table,'title,invoice_no,login_id',$id);
        $user = $this->register_user($invoice->login_id);
        $mailOptions = [];
        $logoName = basename((string) $this->wconfig->logo);
        $logoPath = FCPATH.'uploads/profile/'.$logoName;
        $mailLogo = base_url('uploads/profile/'.rawurlencode($logoName));
        if (is_file($logoPath) && is_readable($logoPath)) {
            $mailOptions['inline_attachments']['receipt_logo'] = $logoPath;
            $mailLogo = 'cid:receipt_logo';
        }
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
                     <img src="'. html_escape($mailLogo).'" style="margin:0 0 20px 0;width:180px" width="180" class="CToWUd a6T" tabindex="0"><div class="a6S" dir="ltr" style="opacity: 0.01; left: 514.405px; top: 391.478px;"><div id=":1dq" class="T-I J-J5-Ji aQv T-I-ax7 L3 a5q" title="Download" role="button" tabindex="0" aria-label="Download attachment " data-tooltip-class="a1V"><div class="wkMEBb"><div class="aSK J-J5-Ji aYr"></div></div></div></div>
 	          </td>
		   <td width="40"></td></tr>
		  <tr><td width="40"></td>
		  <td width="460" style="font-size:16px;color:#b8b9c1;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
				<span style="text-decoration:none;color:#2f2f36;font-weight:bold;font-size:32px;line-height:32px">Payment receipt</span><br>
		 </td><td width="40"></td></tr>
	        <tr><td width="40"></td>
		<td width="460" style="font-size:16px;color:#a0a0a5;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;vertical-align:top">
		  <p style="font-size:18px;color:#444;font-weight:bold;font-family:Helvetica,Arial,sans-serif;text-align:center;margin:0px 0 5px 0">Invoice #'.$invoice->title.$invoice->invoice_no.'</p>
		      for '.$user->company.'<br> Paid  on '.date('M d, Y').'<br><br>
		<span style="font-weight:bold;font-size:12px;line-height:12px">'.$this->wconfig->company.'<br>
                 '.$this->wconfig->address.'<br><br> +91 '.$this->wconfig->phone.'<br>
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
	          <tbody><tr><td style="text-align:center"><img src="'. base_url("assets/images/tick.jpg").'" alt="" border="0" class="CToWUd"></td></tr></tbody>
                      </table>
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
					Hi '.$user->company.',<br><br>Here is your payment receipt  for Invoice #'.$invoice->title.$invoice->invoice_no.', for ₹'.$amount.' INR.<br><br>If you have  any questions, please let us know.<br><br>Thanks,
                                            <br>'.$this->wconfig->company.'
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
		</td>
		</tr>
	</tbody>
	</table>
	<table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1">
	<tbody> <tr><td width="460">
              <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody>	<tr>
		   <td width="40"></td>
		    <td width="510" style="font-size:14px;color:#a0a0a5;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
			<div>
			 <a href="'.base_url("invoice/receipt/{$id}").'" style="background-color:#FFB300;border-radius:200px;color:#ffffff;display:inline-block;font-family:sans-serif;font-size:16px;font-weight:bold;line-height:40px;text-align:center;text-decoration:none;width:200px" target="_blank" data-saferedirecturl="'.base_url("inv/receipt/{$id}").'">View invoice</a>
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
				<p>Thanks for your business.   If this invoice was sent in error, please contact <a href="mailto:'.$this->wconfig->email.'" style="text-decoration:none;color:#FFB300;font-weight:bold" target="_blank">'.$this->wconfig->email.'</a></p>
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
 	 
        $sent = send_configured_email(
            $user->email,
            'Payment Receipt for Invoice #'.$invoice->title.$invoice->invoice_no,
            $htmlContent,
            $mailOptions
        );
        if (!$sent) {
            log_message('error', 'Payment receipt email failed for invoice ID '.(int) $id.'.');
        }
        return $sent;
    }
    //------------- pvt ltd pay invoice ----------///
    
     public function pay_pvt($id){
        $this->upper('Pay Invoice');
        $data= $this->supportmodel->find('b2b_billing',$id);
        $this->load->view('pay_invoice_pvt', compact('data'));
        $this->load->view('footer');
    }
    public function pay_invoice_pvt() { 
        $id = $this->input->post('id');
        $invoice = $this->supportmodel->find_col('b2b_billing','paid,unpaid',$id);         
        $post['invoice_no'] = $id;
        $post['date'] = date('Y-m-d');
        $post['amount'] = $this->input->post('totalAmount');
        $post['method'] = 'Razar Pay';
        $post['notes'] =  'Transaction Id '.$this->input->post('razorpay_payment_id');
        $this->supportmodel->insert('b2b_memo_billing',$post);
        
        $data['paid'] = $invoice->paid + $this->input->post('totalAmount');
        $data['unpaid'] = round($invoice->unpaid) - round($post['amount']);
        if($data['unpaid']==0 ||$data['unpaid']<1){$data['status']='Paid';}
        $this->supportmodel->update('b2b_billing',$data,$id);
        $this->receipt($id,$this->input->post('totalAmount'),'RAZARPAY','b2b_billing');
        echo 'Payment successfully credited';  
    }
    
    public function paytm_pvt($id) {
        header("Pragma: no-cache");
        header("Cache-Control: no-cache");
        header("Expires: 0"); 
        $this->upper('Pay Invoice');
        $key['data']= $this->supportmodel->find('b2b_billing',$id);
        $key['page']= 'pgRedirect_pvt';
        $this->load->view('paytm_invoice', $key);
        $this->load->view('footer');
    }
     public function pgRedirect_pvt(){
        header("Pragma: no-cache");
        header("Cache-Control: no-cache");
        header("Expires: 0"); 
        // following files need to be included
        require_once(APPPATH . "/third_party/paytmlib/config_paytm.php");
        require_once(APPPATH . "/third_party/paytmlib/encdec_paytm.php");
        $checkSum = '';
        $paramList = array();

        $ORDER_ID = $this->input->post('ORDER_ID');
        $CUST_ID = $this->input->post('CUST_ID');
        $INDUSTRY_TYPE_ID = $this->input->post('INDUSTRY_TYPE_ID');
        $CHANNEL_ID = $this->input->post('CHANNEL_ID');
        $TXN_AMOUNT = $this->input->post('TXN_AMOUNT');
        // Create an array having all required parameters for creating checksum.
        $paramList["MID"] = PAYTM_MERCHANT_MID;
        $paramList["ORDER_ID"] = $ORDER_ID;
        $paramList["CUST_ID"] = $CUST_ID;
        $paramList["INDUSTRY_TYPE_ID"] = $INDUSTRY_TYPE_ID;
        $paramList["CHANNEL_ID"] = $CHANNEL_ID;
        $paramList["TXN_AMOUNT"] = $TXN_AMOUNT;
        $paramList["WEBSITE"] = PAYTM_MERCHANT_WEBSITE;
        $paramList["MSISDN"] = $this->user->phone; //Mobile number of customer
        $paramList["EMAIL"] = $this->user->email; //Email ID of customer
        $paramList["VERIFIED_BY"] = "EMAIL"; //
        $paramList["IS_USER_VERIFIED"] = "YES"; //
        $paramList["CALLBACK_URL"] = base_url("inv/pgResponse_invoice/{$this->input->post('invoice_id')}"); 
 
        //Here checksum string will return by getChecksumFromArray() function.
        $checkSum = getChecksumFromArray($paramList,PAYTM_MERCHANT_KEY);
        echo "<html>
              <head><title>Merchant Check Out Page</title></head>
              <body>
                 <center><h1>Please do not refresh this page...</h1></center>
                <form method='post' action='".PAYTM_TXN_URL."' name='f1'>
                 <table border='1'> <tbody>";
                  foreach($paramList as $name => $value) { echo '<input type="hidden" name="'. $name .'" value="'. $value .'">'; }
                 echo "<input type='hidden' name='CHECKSUMHASH' value='". $checkSum . "'>
                </tbody></table>
                <script type='text/javascript'> document.f1.submit();</script>
                </form>
             </body>
            </html>";
    }
    
    ///------------on demand invoice -----------------------///
    public function gst_invoice() {
        $this->upper('GST INVOICE');
        $this->load->view('gst_invoice');     
        $this->load->view('footer');    
    }
    
    public function generate_invoice() {
        $post['lr'] = $lr = $this->input->post('lrnum'); 
        $con = "lrnum='".$lr."' and login_id='".$this->session->userdata('login_id')."' and awb_status NOT IN ('Manifested','Not Picked','Cancel')";
        $num1 = $this->supportmodel->getRows('order_waybills',$con);
        $num2 = $this->supportmodel->getRows('b2b_billing',"lr like '%".$lr."%'");
        if($num1>0 && $num2==0){
            $order = $this->supportmodel->search('order_waybills',$con);
            $customer = $this->b2b_address($order->customer_id);
           
            if(!empty($this->input->post('gst'))){$gst = $this->input->post('gst');}
            else if($order->topay=='Yes' || $order->ftopay=='Yes'){ $gst= $order->consignee_gst_tin; }
            else{$gst= $this->user->gst;}
            
            if(!empty($this->input->post('company'))){$company = $this->input->post('company');}
            else if($order->topay=='Yes' || $order->ftopay=='Yes'){ $company = $customer->company; }
            else{$customer= $this->user->company;}
            
            if($order->topay=='Yes' || $order->ftopay=='Yes'){ $address = $customer->address; }
            else{$address= $this->user->address;}
            
            if(!empty($gst) && !empty($company)){
               $bill = $this->supportmodel->search('b2b_billing');
               $post['login_id'] = $this->session->userdata('login_id');
               if(date('m')>3){$post['title'] = $this->wconfig->inv.date('Y')."-".substr((date('Y')+1),2,3)."/";}
               else { $post['title'] = $this->wconfig->inv.(date('Y')-1)."-".substr((date('Y')),2,3)."/"; }
               $post['end_date'] = $post['start_date'] = date('Y-m-d');
               $post['due_date'] = date("Y-m-d", strtotime("+15 days"));
               $post['invoice_no'] = $bill->invoice_no+1;
               $post['address1']= $address;
               $post['gst']= $gst;
               $post['company']= $company;
               
               $total = trim($order->lastpay);
               if($order->awb_status=='RTO'){$sum = 2*$total; if($order->panel=='Rivigo'){$sum = $sum+150;}} 
               else {$sum = $total;}               
               
               $con = "login_id='".$order->login_id."' and amount<0 and reason like '%".$order->lrnum."'";
               $paid = str_replace('-','',$this->supportmodel->wallet($con));
               if(empty($paid)){$paid=0;}
               $wnum=   $this->supportmodel->getRows('weight_recon',"awb like '%".$order->lrnum."%'"); 
               if($wnum>0){
                  $wdata =   $this->supportmodel->search_col('weight_recon','charged_weight',"awb like '%".$order->lrnum."%'");
                  $charged_weight = $wdata->charged_weight;
                  $suffix= " ".$this->suffix_date($this->session->userdata('login_id'),$order->date);
                  $info = $this->divisor($order->panel.$suffix,$this->session->userdata('login_id'));                       
                  $res['cweight'] = $charged_weight;
                  $res['freight'] = $charged_weight*$order->rate;
                  $res['fsc'] = $res['freight']*$info->fsc/100;
                  if(!empty($order->fm)){ 
                      $fm_charge = explode(',',$info->fm); 
                      $fm = $charged_weight*$fm_charge[0];
                      if(sizeof($fm_charge)>1 && !empty($fm_charge[1]) && $fm_charge[1]>$fm){$fm=$fm_charge[1];}
                  }
                  else{$fm=0;}
                  if(!empty($order->abc)){ 
                      $abc_charge = explode(',',$info->abc); 
                      $abc = $charged_weight*$abc_charge[0];
                      if(sizeof($abc_charge)>1 && !empty($abc_charge[1]) && $abc_charge[1]>$abc){$abc=$abc_charge[1];}
                  }
                  else{$abc=0;}
                  $res['fm'] = $fm;
                  $res['abc'] = $abc;
                  $last =  $res['freight'] + $res['fsc'] + $order->rov + $order->docket + $order->cod + $order->oda + $fm + $order->green + $abc + $order->handling + $order->lm - $order->discount;
                  $gst = $last*$this->user->gstpercentage/100;
                  $end = round($last,2) + round($gst,2);
                  $res['gst'] = round($gst,2);
                  $res['total'] = $res['lastpay'] = round($end);                
                  $this->supportmodel->update('order_waybills',$res,$order->id);
                  if($order->awb_status=='RTO'){$sum = 2*$end;} 
                  else {$sum = $end;}
               }
               $unpaid= round($sum)-round($paid);
               if($unpaid<=0){$status='Paid';} else {$status='Unpaid';}
               $post['amount'] = round($sum);
               $post['paid'] = round($paid);
               $post['unpaid'] = round($unpaid);
               $post['status'] = $status;
               $post['live'] = 1;
             
               $id = $this->supportmodel->insert('b2b_billing',$post);
               $this->session->unset_userdata('lr');
               $this->session->unset_userdata('gst');
               $this->session->unset_userdata('company');
               redirect("billing/b2b_pvt_info/{$id}");              
            }
            else {
                $this->session->set_userdata('lr',$lr);
                if(empty($gst)){ $this->session->set_userdata('gst','Enter GST NO');}
                if(empty($company)){ $this->session->set_userdata('company','Enter Company Name');}
               $this->session->set_flashdata('error',"<span style='color:red'>Provide below details</span>"); 
               redirect('billing/gst_invoice'); 
            }
        }
        else if($num2>0){
            $this->session->unset_userdata('lr');
            $this->session->unset_userdata('gst');
            $this->session->unset_userdata('company');
            $data = $this->supportmodel->search('b2b_invoice',"lr like '%".$lr."%'");
            if(empty($data)){$data = $this->supportmodel->search('b2b_billing',"lr like '%".$lr."%'");}  
            $this->session->set_flashdata('error',"This LR No. ".$lr." invoice was already generated i.e <b style='color:black'>".$data->title.$data->invoice_no."</b>"); 
            redirect('billing/gst_invoice');
        }
        else { 
            $this->session->unset_userdata('lr');
            $this->session->unset_userdata('gst');
            $this->session->unset_userdata('company');
            $this->session->set_flashdata('error',"<span style='color:red'>We can't be generate invoice for this LR No. ".$lr."</span>"); 
            redirect('billing/gst_invoice');
        }        
    }
    
     ///------------reports -----------------------///
    
    public function report_b2b(){
       $condition="login_id='".$this->session->userdata('login_id')."'";
       echo '<table class="table table-bordered" id="report">
               <tr>
                  <th>Invoice No.</th>
                  <th>Invoice Date</th>                 
                  <th>Invoice Value</th>  
                  <th>Paid</th> 
                  <th>Amount Due</th> 
                  <th>Credit Note</th> 
                  <th>Status</th>  
               </tr>'; 
        $bill  =   $this->supportmodel->show_condition('b2b_billing','DESC',$condition); 
        $j=0; 
        foreach ($bill as $bill){ $j++;
          $con = 'invoice_no="'.$invoice->id.'" and method like "%Credit Note%"';
          $cn  = $this->supportmodel->invoice('b2b_memo_billing','amount',$con);   
           echo '<tr> 
                    <td>'.$bill->title.$bill->invoice_no.'</b></td>
                    <td>'.date('d-M-Y',strtotime($bill->end_date)).'</b></td>
                    <td>'.round($bill->amount,2).'</td> 
                    <td>'.round($bill->paid,2).'</td> 
                    <td>'.round($bill->unpaid,2).'</td> 
                    <td>'.round($cn,2).'</td> 
                    <td>'.$bill->status.'</td> 
                 </tr>  ';        }
             
         echo '</table>';
         $this->csv('billing');       
   } 
   public function report_b2c(){
       $condition="login_id='".$this->session->userdata('login_id')."'";
       echo '<table class="table table-bordered" id="report">
               <tr>
                  <th>Invoice No.</th>
                  <th>Invoice Date</th>                 
                  <th>Invoice Value</th>  
                  <th>Paid</th> 
                  <th>Amount Due</th> 
                  <th>Status</th>  
               </tr>'; 
        $bill  =   $this->supportmodel->show_condition('b2c_billing','DESC',$condition); 
        $j=0; 
        foreach ($bill as $bill){ $j++;
           echo '<tr> 
                    <td>'.$bill->title.$bill->invoice_no.'</b></td>
                    <td>'.date('d-M-Y',strtotime($bill->end_date)).'</b></td>
                    <td>'.round($bill->amount,2).'</td> 
                    <td>'.round($bill->paid,2).'</td> 
                    <td>'.round($bill->unpaid,2).'</td> 
                    <td>'.$bill->status.'</td> 
                 </tr>  ';        }        
              
         echo '</table>';
         $this->csv('billing');       
   } 
   
   //----------------CN-------------------//
    
    public function cn($count=0){
        $this->upper('Credit Notes');
        if($count==='all'){ $count=0; $this->session->unset_userdata('status');} 
        $condition = "b2b_memo_billing.method='Credit Note' and  b2b_memo_billing.prefix!='' and b2b_billing.login_id='".$this->session->userdata('login_id')."'"; 
        
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply'); 
            //----- type --------///
           if(!empty($this->input->post('type')) || !empty($this->session->userdata('type'))){
               if(!empty($this->input->post('type'))){ $type = $this->input->post('type');}
               else { $type = $this->session->userdata('type');}  
               $this->session->set_userdata('type',$type);
               if($type!='All'){   $condition.= " and b2b_memo_billing.notes like '%".$type."%' ";}
        } 
            //-----notes --------///
            if(!empty($this->input->post('notes'))){                 
                $condition.= " and b2b_memo_billing.notes like '%".$this->input->post('notes')."%' ";
            } 
             ///--------- invoice no------------//
             if(!empty($this->input->post('inv'))){
                  $ina = explode('/',$this->input->post('inv'));
                  $size = sizeof($ina); 
                  if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $condition.= " and b2b_billing.invoice_no like '%".$inv_no."%' and b2b_billing.title like '%".$title."%' ";
              } 
              
             ///--------- cno------------//
             if(!empty($this->input->post('cno'))){
                  $ina = explode('/',$this->input->post('cno'));
                  $size = sizeof($ina); 
                  if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $condition.= " and b2b_memo_billing.cno like '%".$inv_no."%' and b2b_memo_billing.prefix like '%".$title."%' ";
              }   
            //--------- Date----------//
            if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else { $date = $this->session->userdata('date');  }
            
            if(!empty($date) && $date!='All'){
                if($date=='Today'){ $order_date1 = date('Y-m-d'); $condition.= " and b2b_memo_billing.date like '%".$order_date1."%'";  }
                else if($date=='Yesterday'){ $order_date1 = date('Y-m-d',strtotime("-1 days")); $condition.= " and b2b_memo_billing.date like '%".$order_date1."%'";  } 
                else if($date=='7 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days")); $order_date2 = date('Y-m-d',strtotime("-7 days"));  $condition.= " and b2b_memo_billing.date between  '".$order_date2."' and '".$order_date1."'";  }  
                else if($date=='30 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days"));  $order_date2 = date('Y-m-d',strtotime("-30 days"));  $condition.= " and b2b_memo_billing.date between  '".$order_date2."' and '".$order_date1."'";  } 
                else if($date=='This Month'){  $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';    $order_date2 = date('Y').'-'.$m.'-31';    $condition.= " and b2b_memo_billing.date between  '".$order_date1."' and '".$order_date2."'";  }  
                else if($date=='Last Month'){ $order_date1 = date('Y-m-d', strtotime('first day of last month'));     $order_date2 = date('Y-m-d', strtotime('first day of this month'));   $condition.= " and b2b_memo_billing.date between  '".$order_date1."' and '".$order_date2."'";  }       
                else { $order_date1 = $this->input->post('date1');  $order_date2 = $this->input->post('date2');  $condition.= " and b2b_memo_billing.date between  '".$order_date1."' and '".$order_date2."'";  $this->session->set_userdata('date1',$order_date1); $this->session->set_userdata('date2',$order_date2);   } 
                $month = date('Y-m',strtotime($order_date1));                
            }
            else {$month = date('Y-m');  }
        }
        else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-30 days"));
              $this->session->set_userdata('date','30 Days');
              $condition.= " and b2b_memo_billing.date between  '".$order_date2."' and '".$order_date1."' ";
               $this->session->unset_userdata('notes');
              $this->session->unset_userdata('cn');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }      
        $config = array();
        $config["base_url"] = base_url() . "billing/cn/";        
        $config["total_rows"] = $this->supportmodel->getRows_inner('b2b_billing','b2b_memo_billing','b2b_memo_billing.id','b2b_memo_billing.invoice_no=b2b_billing.id',$condition); 
        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
        $condition1 = str_replace('b2b','b2c',$condition);
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['memo'] = $this->supportmodel->show_limit_inner('b2b_billing','b2b_memo_billing','b2b_memo_billing.invoice_no,b2b_memo_billing.amount,b2b_memo_billing.notes,b2b_memo_billing.date,b2b_memo_billing.id,b2b_memo_billing.cno,b2b_memo_billing.prefix,b2b_billing.login_id,b2b_billing.title,b2b_billing.invoice_no',$config["per_page"], $page,'b2b_memo_billing.id','DESC','b2b_memo_billing.invoice_no=b2b_billing.id',$condition); 
        $data['memo1'] = $this->supportmodel->show_limit_inner('b2c_billing','b2c_memo_billing','b2c_memo_billing.invoice_no,b2c_memo_billing.amount,b2c_memo_billing.notes,b2c_memo_billing.date,b2c_memo_billing.id,b2c_memo_billing.cno,b2c_memo_billing.prefix,b2c_billing.login_id,b2c_billing.title,b2c_billing.invoice_no',$config["per_page"], $page,'b2c_memo_billing.id','DESC','b2c_memo_billing.invoice_no=b2c_billing.id',$condition1); 
       
        $this->load->view('credit_note',$data);     
        $this->load->view('footer');    
    }
     public function processing_cn($count=0){
        $this->upper('Processing Credit Notes');
        if($count==='all'){ $count=0; $this->session->unset_userdata('status');} 
        $condition = "b2b_billing.login_id='".$this->session->userdata('login_id')."'"; 
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply'); 
           
            //-----notes --------///
            if(!empty($this->input->post('notes'))){                 
                $condition.= " and cn_pro.lr like '%".$this->input->post('notes')."%' ";
            } 
             ///--------- invoice no------------//
             if(!empty($this->input->post('inv'))){
                  $ina = explode('/',$this->input->post('inv'));
                  $size = sizeof($ina); 
                  if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $condition.= " and b2b_billing.invoice_no like '%".$inv_no."%' and b2b_billing.title like '%".$title."%' ";
              } 
                
            //--------- Date----------//
            if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else { $date = $this->session->userdata('date');  }
            
            if(!empty($date) && $date!='All'){
                if($date=='Today'){ $order_date1 = date('Y-m-d'); $condition.= " and cn_pro.date like '%".$order_date1."%'";  }
                else if($date=='Yesterday'){ $order_date1 = date('Y-m-d',strtotime("-1 days")); $condition.= " and cn_pro.date like '%".$order_date1."%'";  } 
                else if($date=='7 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days")); $order_date2 = date('Y-m-d',strtotime("-7 days"));  $condition.= " and cn_pro.date between  '".$order_date2."' and '".$order_date1."'";  }  
                else if($date=='30 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days"));  $order_date2 = date('Y-m-d',strtotime("-30 days"));  $condition.= " and cn_pro.date between  '".$order_date2."' and '".$order_date1."'";  } 
                else if($date=='This Month'){  $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';    $order_date2 = date('Y').'-'.$m.'-31';    $condition.= " and cn_pro.date between  '".$order_date1."' and '".$order_date2."'";  }  
                else if($date=='Last Month'){ $order_date1 = date('Y-m-d', strtotime('first day of last month'));     $order_date2 = date('Y-m-d', strtotime('first day of this month'));   $condition.= " and cn_pro.date between  '".$order_date1."' and '".$order_date2."'";  }       
                else { $order_date1 = $this->input->post('date1');  $order_date2 = $this->input->post('date2');  $condition.= " and cn_pro.date between  '".$order_date1."' and '".$order_date2."'";  $this->session->set_userdata('date1',$order_date1); $this->session->set_userdata('date2',$order_date2);   } 
                $month = date('Y-m',strtotime($order_date1));                
            }
            else {$month = date('Y-m');  }
        }
        else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-30 days"));
              $this->session->set_userdata('date','30 Days');
              $condition.= " and cn_pro.date between  '".$order_date2."' and '".$order_date1."' ";
               $this->session->unset_userdata('notes');
              $this->session->unset_userdata('cn');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }      
        $config = array();
        $config["base_url"] = base_url() . "billing/processing_cn/";        
        $config["total_rows"] = $this->supportmodel->getRows_inner('b2b_billing','cn_pro','cn_pro.id','cn_pro.invoice_no=b2b_billing.id',$condition); 
        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
        
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['memo'] = $this->supportmodel->show_limit_inner('b2b_billing','cn_pro','cn_pro.invoice_no,cn_pro.amount,cn_pro.lr,cn_pro.date,cn_pro.id,b2b_billing.login_id,b2b_billing.title,b2b_billing.invoice_no',$config["per_page"], $page,'cn_pro.id','DESC','cn_pro.invoice_no=b2b_billing.id',$condition); 
       
        $this->load->view('cn_pro',$data);     
        $this->load->view('footer');    
    }
    
     public function cn_info($id,$service) {
        $this->upper('Credit Note'); 
        $data['memo'] = $memo = $this->supportmodel->find($service.'_memo_billing',$id);
        $data['invoice'] = $this->supportmodel->find($service.'_billing',$memo->invoice_no);
        $data['code'] = function($state){
           $add = $this->supportmodel->search_col('state_code','scode',"state='".$state."' and scode!=''");
           if(!empty($add)){$code = $add->scode;}else {$code = 'NA';}
           return  $code; 
        };  
        $data['service']=$service;
        $this->load->view('cn_info',$data);
        $this->load->view('footer');  
    }
     public function report_cn(){
        $condition = "b2b_memo_billing.method='Credit Note' and  b2b_memo_billing.prefix!='' and b2b_billing.login_id='".$this->session->userdata('login_id')."'"; 
        $bill = $this->supportmodel->inner_join('b2b_billing','b2b_memo_billing','b2b_memo_billing.invoice_no,b2b_memo_billing.amount,b2b_memo_billing.notes,b2b_memo_billing.date,b2b_memo_billing.id,b2b_memo_billing.cno,b2b_memo_billing.prefix,b2b_billing.login_id,b2b_billing.title,b2b_billing.invoice_no','b2b_memo_billing.invoice_no=b2b_billing.id',$condition); 
       
       echo '<table class="table table-bordered" id="report">
               <tr>
                  <th> Date</th>                 
                  <th>CN No</th>  
                  <th>Amount</th> 
                  <th>Invoice No.</th> 
               </tr>'; 
        $j=0; 
        foreach ($bill as $bill){ $j++;
           echo '<tr> 
                    <td>'.date('d-M-Y',strtotime($bill->date)).'</td>
                     <td>'.$bill->prefix.$bill->cno.'</td>
                    <td>'.round($bill->amount,2).'</td> 
                    <td>'.$bill->title.$bill->invoice_no.'</td> 
                 </tr>  ';        }        
               
         echo '</table>';
         $this->csv('cn');       
   } 
    //----------------Debit Note-------------------//
    
    public function dn($count=0){
        $this->upper('Debit Notes');
        if($count==='all'){ $count=0; $this->session->unset_userdata('status');} 
        $condition = "login_id='".$this->session->userdata('login_id')."'"; 
        
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
           $this->session->set_userdata('apply','apply'); 
            //----- type --------///
           
            //-----notes --------///
            if(!empty($this->input->post('notes'))){                 
                $condition.= " and particular like '%".$this->input->post('notes')."%' ";
            } 

             ///--------- invoice no------------//
             if(!empty($this->input->post('inv'))){
                  $ina = explode('/',$this->input->post('inv'));
                  $size = sizeof($ina); 
                  if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $d = $this->supportmodel->search_col('b2b_billing','id',array('title'=>$title,'invoice_no'=>$inv_no)); 
                  if($d){ $inv_id=$d->id;}
                  else{$d = $this->supportmodel->search_col('b2c_billing','id',array('title'=>$title,'invoice_no'=>$inv_no));$inv_id=$d->id;}
                  $condition.= " and invoice_no like '%".$inv_id."%'";
              } 
              
             ///--------- dno------------//
             if(!empty($this->input->post('cno'))){
                  $ina = explode('/',$this->input->post('cno'));
                  $size = sizeof($ina); 
                  if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $condition.= " and debit_no like '%".$inv_no."%' and title like '%".$title."%' ";
              }   
            //--------- Date----------//
            if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else { $date = $this->session->userdata('date');  }
            
            if(!empty($date) && $date!='All'){
                if($date=='Today'){ $order_date1 = date('Y-m-d'); $condition.= " and date like '%".$order_date1."%'";  }
                else if($date=='Yesterday'){ $order_date1 = date('Y-m-d',strtotime("-1 days")); $condition.= " and date like '%".$order_date1."%'";  } 
                else if($date=='7 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days")); $order_date2 = date('Y-m-d',strtotime("-7 days"));  $condition.= " and date between  '".$order_date2."' and '".$order_date1."'";  }  
                else if($date=='30 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days"));  $order_date2 = date('Y-m-d',strtotime("-30 days"));  $condition.= " and date between  '".$order_date2."' and '".$order_date1."'";  } 
                else if($date=='This Month'){  $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';    $order_date2 = date('Y').'-'.$m.'-31';    $condition.= " and date between  '".$order_date1."' and '".$order_date2."'";  }  
                else if($date=='Last Month'){ $order_date1 = date('Y-m-d', strtotime('first day of last month'));     $order_date2 = date('Y-m-d', strtotime('first day of this month'));   $condition.= " and date between  '".$order_date1."' and '".$order_date2."'";  }       
                else { 
                    $order_date1 = $this->input->post('date1'); 
                    $order_date2 = $this->input->post('date2');  
                    $condition.= " and date between  '".$order_date1."' and '".$order_date2."'"; 
                    $this->session->set_userdata('date1',$order_date1); $this->session->set_userdata('date2',$order_date2);   } 
                    $month = date('Y-m',strtotime($order_date1));                
            }
            else {$month = date('Y-m');  }
        }
        else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-30 days"));
              $this->session->set_userdata('date','30 Days');
              $condition.= " and date between  '".$order_date2."' and '".$order_date1."' ";
               $this->session->unset_userdata('notes');
              $this->session->unset_userdata('cn');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }      
        $config = array();
        $config["base_url"] = base_url() . "billing/dn/";        
        $config["total_rows"] = $this->supportmodel->getRows('debit_note',$condition); 
        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['memo'] = $this->supportmodel->show_limit('debit_note',$config["per_page"], $page,'DESC',$condition); 
        $data['inv'] = function($id,$slab){
            if($slab=='B2C'){$table='b2c_billing';}else{$table='b2b_billing';}
           $sh = $this->supportmodel->find_col($table,'title,invoice_no', $id);
           return  $sh; 
        };
        $this->load->view('debit_note',$data);     
        $this->load->view('footer');    
    }
    
    public function dn_info($id) {
        $this->upper('Debit Note'); 
        $data['memo'] = $memo = $this->supportmodel->find('debit_note',$id);
        if($memo->slab=='B2C'){$table='b2c_billing';}else{$table='b2b_billing';}
        
        $data['invoice'] = $this->supportmodel->find($table,$memo->invoice_no);
        $data['code'] = function($state){
           $add = $this->supportmodel->search_col('state_code','scode',"state='".$state."' and scode!=''");
           if(!empty($add)){$code = $add->scode;}else {$code = 'NA';}
           return  $code; 
        };  
        $this->load->view('debit_info',$data);
        $this->load->view('footer');  
    }
      public function report_dn(){
        $condition = "login_id='".$this->session->userdata('login_id')."'"; 
        $bill = $this->supportmodel->show_condition('debit_note','DESC',$condition); 
       echo '<table class="table table-bordered" id="report">
               <tr>
                  <th>Date</th>                 
                  <th>DN No</th>  
                  <th>Amount</th> 
                  <th>Invoice No.</th>
 
               </tr>'; 
        $j=0; 
        foreach ($bill as $bill){ $j++;
            if($bill->slab=='B2C'){$table='b2c_billing';}else{$table='b2b_billing';}
           $inv = $this->supportmodel->find_col($table,'title,invoice_no', $bill->invoice_no);
           echo '<tr> 
                    <td>'.date('d-M-Y',strtotime($bill->date)).'</td>
                     <td>'.$bill->title.$bill->debit_no.'</td>
                    <td>'.round($bill->amount,2).'</td> 
                    <td>'.$inv->title.$inv->invoice_no.'</td> 
                 </tr>  ';        }        
               
         echo '</table>';
         $this->csv('Debit_Note');       
   }
    
    public function send_test_mail()
    {
        $this->load->helper('email_configuration');
        $sent = send_configured_email(
            'vp.vijaypandey123@gmail.com',
            'Test Mail',
            '<h2>Hello Vijay</h2><p>This is test mail from server.</p>'
        );
        $this->output->set_content_type('text/plain', 'utf-8')->set_output(
            $sent
                ? 'Mail accepted by server. Check the recipient inbox and spam folder to confirm delivery.'
                : 'Mail sending failed. Please check the application logs and central email configuration.'
        );
    }
}
