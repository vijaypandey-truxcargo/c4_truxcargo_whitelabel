<?php include("Secure.php");
class Wallet extends Secure{
    function __construct() {
        parent::__construct();        
    }
    public function index($mode='deduction',$count=0){
        $this->upper('Wallet Recharge');
        $condition = $con = "login_id= '".$this->session->userdata('login_id')."' and status!='Cancelled'";
        if($mode=='deduction' || $mode=='all'){$mode='deduction';$condition.= " and amount<0 and  reason not like '%Weight%' ";}
        else if($mode=='recharge'){$condition.= " and reason like '%Wallet Recharge%'";}
        else if($mode=='refund'){$condition.= " and amount>0 and reason like '%Refund%' and  reason not like '%Weight%' ";}
        else if($mode=='cashback'){$condition.= " and reason like '%Cashback%' and amount>0";}
        else if($mode=='cod'){$condition.= " and reason like '%COD%' and amount>0";}
        else if($mode=='reconciliation'){$condition.= " and reason like '%Weight%'";}
       
        if(!empty($this->input->post('clear')) || $count==='all'){  $count=0;
           $this->session->unset_userdata('date');
           $this->session->unset_userdata('search');
           $this->session->unset_userdata('submit'); 
        }
       else if(!empty($this->input->post('submit')) || !empty($this->session->userdata('submit'))){  
            $this->session->set_userdata('submit','submit');            
            
            ///--------- search------------//            
            if(!empty($this->input->post('search'))){  $search = $this->input->post('search'); $this->session->set_userdata('search',$search);}
            else { $search = $this->session->userdata('search');} 
            if(!empty($search)){   $condition.= " and reason like '%".$search."%'"; $con.= " and reason like '%".$search."%'";     }            
            
             //--------- Date----------//
            if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
            else { $date = $this->session->userdata('date');  }
            
            if(!empty($date) && $date!='All'){    
               if($date=='Today'){ $order_date = date('Y-m-d');   $condition.= " and date like '%".$order_date."%'";  $con.= " and date like '%".$order_date."%'"; }
               else if($date=='Yesterday'){$order_date = date('Y-m-d',strtotime("-1 days")); $condition.= " and date like '%".$order_date."%'";$con.=" and date like '%".$order_date."%'"; } 
               else if($date=='7 Days'){$order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-7 days"));  }  
               else if($date=='30 Days'){ $order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-30 days"));  } 
               else if($date=='This Month'){ $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';   $order_date2 = date('Y').'-'.$m.'-31';  }  
               else if($date=='Last Month'){  $order_date1 = date('Y-m-d', strtotime('first day of last month'));  $order_date2 = date('Y-m-d', strtotime('last day of last month'));}       
               else {  
                 $order_date1 = $this->input->post('date1');             
                 $order_date2 = $this->input->post('date2');  
                
                 $this->session->set_userdata('date1',$order_date1);
                 $this->session->set_userdata('date2',$order_date2);
                 $order_date2 = date('Y-m-d',strtotime($order_date2."+1 days"));
               }  
                if(!empty($order_date1) && !empty($order_date2)){
                   $condition.= " and date between  '".$order_date1."' and '".$order_date2."'"; 
                    $con.=" and date between  '".$order_date1."' and '".$order_date2."'"; 
                }
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }            
        }
        else {
           $this->session->unset_userdata('date');
           $this->session->unset_userdata('search');
           $this->session->unset_userdata('submit');          
        } 
        $config = array();
        $config["base_url"] = base_url() . "wallet/index/".$mode;
        $config["total_rows"] = $this->supportmodel->getRows('wallet',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	         
        $data["links"] = $this->pagination->create_links();
        $data['code'] = $this->supportmodel->show_limit('wallet',$config["per_page"], $page,'DESC',$condition);      
        $data['total'] = $this->supportmodel->wallet($condition);
         if(empty($data['total'])){$data['total']=0;}
        $data['condition'] =$con;
        $data['mode']=$mode;
        $data['balance'] = function($id){
            return $this->supportmodel->wallet("login_id= '".$this->session->userdata('login_id')."' and status!='Cancelled' and id<=".$id."");
        };
        if($mode=='passbook'){$viewp ='passbook';}else{$viewp ='wallet';}
        $this->load->view($viewp, $data);
        $this->load->view('footer');
    }
     
    public function recharge() {
        $this->upper('Recharge Wallet');
        $this->load->view('recharge');
        $this->load->view('footer');
    }
    
    public function order_request() {  
        $amount = $this->input->post('amount')*100;   
        $data = ['amount' => $amount,'currency' => 'INR','receipt' => $this->rand_string(8),'payment_capture' => 1];
        $data_json = json_encode($data);
        $apiurl= 'https://prod-api-static.razorpay.com/v1/orders'; 
        $accesstoken = 'Basic '.$this->wconfig->razar_token;
        $output = $this->curl_post($apiurl,$accesstoken,$data_json);
        echo $output['id']; 
    }
    
    public function pay() { 
        $data = [
            'login_id' => $this->session->userdata('login_id'),
            'transaction' => $this->input->post('razorpay_payment_id'),
            'order_id' => $this->input->post('razorpay_order_id'),
            'amount' => $this->input->post('totalAmount'),
            'reason' => 'Wallet Recharge',
            'status' => 'Confirm',
            'add_by' => 'Self',
            'date' =>date('Y-m-d H:i:s')
        ];
        $this->supportmodel->insert('wallet', $data);
       
        //--------------scratch card----------------//
         $con = "login_id='".$this->session->userdata('login_id')."' and (date like '%2024-07%')";
         $rnum = $this->supportmodel->getRows('reward',$con); 
         if($this->input->post('totalAmount')>=10000 && 20240701<=date('Ymd') && date('Ymd')<=20240703 && $rnum<2){
            $per = rand(3,10);
            $amt =$this->input->post('totalAmount')*$per/100;
            if($amt>1000){$amt=1000;}
            $data1 = [
               'login_id' => $this->session->userdata('login_id'),
               'amount' => $amt,
               'status' => '1',
               'date' =>date('Y-m-d')
            ];
             $this->supportmodel->insert('reward', $data1);            
         }
        
        //-----------coupan code-----------------//
        $coupan = $this->input->post('coupan');
        $num1 = $this->supportmodel->getRows('coupan',array('login_id'=>$this->session->userdata('login_id'),'code'=>$coupan)); 
        $discount = $this->supportmodel->search('payment_code',array('code'=>$coupan,'status'=>'Wallet','recharge<='=>$this->input->post('totalAmount'))); 
        if($discount && $num1==0){
            if($this->input->post('totalAmount')>=$discount->recharge && $discount->date>=date('Ymd')){
              if(!empty($coupan)){  $this->supportmodel->insert('coupan', array('login_id'=>$this->session->userdata('login_id'),'code'=>$coupan));  }
              $amt = $this->input->post('totalAmount')*$discount->percent/100;
              if($amt>$discount->amt){$amt = $discount->amt;}
              $cash = [
                'login_id' => $this->session->userdata('login_id'),
                'transaction' => $coupan,
                'order_id' => $this->input->post('razorpay_payment_id'),
                'amount' => $amt,
                'reason' => 'Credit For Cashback',
                'status' => 'Confirm',
                'add_by' => 'Auto',
                'date' =>date('Y-m-d H:i:s')
              ];
              $this->supportmodel->insert('wallet', $cash);
            }
        }    
        echo 'Payment successfully credited';  
    }    
    
    public function success() {
        $this->upper('Success');
        $condition ="login_id= '".$this->session->userdata('login_id')."' and status=1";       
        $data['num'] = $this->supportmodel->getRows('reward',$condition);  
        $this->load->view('success',$data);
        $this->load->view('footer');
    }
    
    public function failure() {
        $this->upper('Failed');
        $this->load->view('failure');
        $this->load->view('footer');
    }
  
    public function rand_string( $length ) {
        $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        return substr(str_shuffle($chars),0,$length);
    }
    
    public function paytm() {
        header("Pragma: no-cache");
        header("Cache-Control: no-cache");
        header("Expires: 0"); 
        $this->upper('Paytm Recharge');
        $this->load->view('paytm_recharge');
        $this->load->view('footer');
    }
    
    public function pgRedirect(){
        header("Pragma: no-cache");
        header("Cache-Control: no-cache");
        header("Expires: 0");

        require_once(APPPATH . "/third_party/paytmlib/config_paytm.php");
        require_once(APPPATH . "/third_party/paytmlib/encdec_paytm.php");
        $checkSum = '';
        $paramList = array();
        $coupan = $this->input->post('coupan');
        $ORDER_ID = $this->input->post('ORDER_ID');
        $CUST_ID = $this->input->post('CUST_ID');
        $INDUSTRY_TYPE_ID = $this->input->post('INDUSTRY_TYPE_ID');
        $CHANNEL_ID = $this->input->post('CHANNEL_ID');
        $TXN_AMOUNT = $this->input->post('TXN_AMOUNT');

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
       $paramList["CALLBACK_URL"] = base_url("invoice/pgResponse_paytm/{$CUST_ID}/{$coupan}"); 
 
       $checkSum = getChecksumFromArray($paramList,PAYTM_MERCHANT_KEY);
       echo "<html><head><title>Merchant Check Out Page</title></head><body>
            <center><h1>Please do not refresh this page...</h1></center>
            <form method='post' action='".PAYTM_TXN_URL."' name='f1'>
            <table border='1'><tbody>";

        foreach($paramList as $name => $value) { echo '<input type="hidden" name="' . $name .'" value="'.$value .'">';}

       echo "<input type='hidden' name='CHECKSUMHASH' value='".$checkSum ."'> </tbody></table>
            <script type='text/javascript'>document.f1.submit();</script>
           </form></body></html>";
    }
    
    public function report(){              
        $arr= array('deduction','recharge','refund','cod','reconciliation','cashback');
        $i=0;
        foreach($arr as $arr){$i++;
          $mode=$arr;
            $condition= $this->input->post('condition');  
          if($mode=='deduction' || $mode=='all'){$mode='deduction';$condition.= " and amount<0 and  reason not like '%Weight%' ";}
          else if($mode=='recharge'){$condition.= " and reason like '%Wallet Recharge%'";}
          else if($mode=='refund'){$condition.= " and amount>0 and reason not like '%Wallet Recharge%' and reason not like '%Cashback%' and reason not like '%COD%' and  reason not like '%Weight%' ";}
          else if($mode=='cashback'){$condition.= " and reason like '%Cashback%' and amount>0";}
          else if($mode=='cod'){$condition.= " and reason like '%COD%' and amount>0";}
          else if($mode=='reconciliation'){$condition.= " and reason like '%Weight%'";}
         
         echo '<table class="table table-bordered" id="tbl'.$i.'">
              <tr>
                  <th>Date & Time</th>
                  <th>Particulars</th>
                  <th>Transaction ID</th>
                  <th>Amount</th>
              </tr>'; 
         $key  =   $this->supportmodel->show_condition('wallet','DESC',$condition); 
         foreach ($key as $key){  
           echo '<tr>
                <td>'.date('d M Y h:i', strtotime($key->date)).'</td>
                <td>'.$key->reason.'</td>
                <td>'.$key->transaction.'</td> 
                <td>'.round($key->amount,2).'</td>
              </tr>  ';
        }
        echo '</table>';
        } 
         $tab = "['Deduction','Recharge','Refund','COD Remittance','Weight Reconciliation','Cashback']";
         $table =  "['tbl1','tbl2','tbl3','tbl4','tbl5','tbl6']";
        $this->multicsv('wallet');
       echo "<script>tablesToExcel(".$table.",".$tab." , 'Wallet.xls', 'Excel');</script>";
       echo "<script> setTimeout(function() {  window.close()}, 1000);</script>";
    }  
    
    public function coupon_check() { 
        $amt = $this->input->post('amount');
        $coupan = $this->input->post('coupan');
        $num1 = $this->supportmodel->getRows('coupan',array('login_id'=>$this->session->userdata('login_id'),'code'=>$coupan)); 
        $discount = $this->supportmodel->search('payment_code',array('code'=>$coupan,'status'=>'Wallet','recharge<='=>$amt)); 
        if($discount && $num1==0){
            if($amt>=$discount->recharge && $discount->date>=date('Ymd')){
              echo 1;
            }
            else{ echo 0;}
        }    
        else {echo 0; }
    }
     public function coupons(){       
        $this->upper('All Coupons');
        $this->load->view('coupons');
        $this->load->view('footer');
    }
    
    public function reward(){       
        $this->upper('Rewards');
        $condition ="login_id= '".$this->session->userdata('login_id')."'";       
        $data['code'] = $this->supportmodel->show_condition('reward','DESC',$condition);  
        $data['total'] = $this->supportmodel->invoice('reward','amount',$condition." and status=0");
        $this->load->view('reward', $data);
        $this->load->view('footer');
    }
    public function getReward() {
        $id = $this->input->post('id');
        $data = $this->supportmodel->find('reward',$id); 
        if($data->amount>0 && $data->status==1){
            $cash = [
                'login_id' => $this->session->userdata('login_id'),
                'transaction' => 'Scratch Card',
                'amount' => $data->amount,
                'reason' => 'Credit For Cashback',
                'status' => 'Confirm',
                'add_by' => 'Auto',
                'date' =>date('Y-m-d H:i:s')
            ];
            $this->supportmodel->insert('wallet', $cash);
        }
        $this->supportmodel->update('reward',array('status'=>0),$id); 
        $this->session->set_flashdata('error','Successfully credit cashback in your wallet');
        $this->session->set_flashdata('error_class','alert-success');            
        return redirect('wallet/');         
    }
    public function sorry() {
        $id = $this->input->post('id');        
        $data = $this->supportmodel->find('reward',$id); 
        if($data->amount>0 && $data->status==1){
         $cash = [
                'login_id' => $this->session->userdata('login_id'),
                'transaction' => 'Scratch Card',
                'amount' => $data->amount,
                'reason' => 'Credit For Cashback',
                'status' => 'Confirm',
                'add_by' => 'Auto',
                'date' =>date('Y-m-d H:i:s')
              ];
        $this->supportmodel->insert('wallet', $cash); 
        }
        $this->supportmodel->update('reward',array('status'=>0),$id); 
       echo '1';        
    }
 } 