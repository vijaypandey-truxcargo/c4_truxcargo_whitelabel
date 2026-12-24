<?php include 'Secure.php';
class Billing extends Secure{
    function __construct() {
        parent::__construct();
        $this->load->model('admin/supportmodel');
        $this->load->helper('file');
    }
    public function report(){
       if(!empty($this->input->post('condition'))){ $condition= $this->input->post('condition');}
       else {$condition='1=1';}   
       $table = $this->input->post('table');
       echo '<table class="table table-bordered" id="report">
               <tr>
                  <th>UserID</th>
                  <th>Party Name   </th> 
                  <th>Invoice No.</th>
                  <th>Invoice Date</th>                 
                  <th>Invoice Value</th>  
                  <th>Paid</th> 
                  <th>Amount Due</th> 
                  <th>Credit Note</th> 
                  <th>Status</th>  
                  <th>Type</th> 
                  <th>User Type</th> 
               </tr>'; 
        $invoice  =   $this->supportmodel->show_condition($table,'DESC',$condition); 
        $j=0; 
        foreach ($invoice as $invoice){ $j++;
          $p = $this->supportmodel->find_col('registration','username,wallet',$invoice->login_id);
          $con = 'invoice_no="'.$invoice->id.'" and method like "%Credit Note%"';
           if($table=='b2c_billing'){$memo='b2c_memo_billing';}
           else if($table=='b2b_billing'){$memo='b2b_memo_billing';}
           else if($table=='b2c_invoice'){$memo='b2c_memo';}
           else {$memo='b2b_memo';}
          
          $cn  = $this->supportmodel->invoice($memo,'amount',$con);   
          if($table=='b2c_invoice' || $table=='b2c_billing'){$type='Live';}
          else { if($invoice->live==0){ $type='Unlive';} else {$type='Live';}}
           echo '<tr> 
                    <td>'.$p->username.'</td>
                    <td>'.$invoice->company.'</td>
                    <td>'.$invoice->title.$invoice->invoice_no.'</b></td>
                    <td>'.date('d-M-Y',strtotime($invoice->end_date)).'</b></td>
                    <td>'.round($invoice->amount,2).'</td> 
                    <td>'.round($invoice->paid,2).'</td> 
                    <td>'.round($invoice->unpaid,2).'</td> 
                    <td>'.round($cn,2).'</td> 
                    <td>'.$invoice->status.'</td> 
                    <td>'.$type.'</td>   
                    <td>'.$p->wallet.'</td>
                 </tr>  ';
        }
         echo '</table>';
         $this->csv();       
   } 
    
    public function gstreport(){
       if(!empty($this->input->post('condition'))){ $condition= $this->input->post('condition');}
       else {$condition='1=1';}   
       $table = $this->input->post('table');
       echo '<table class="table table-bordered" id="report">
               <tr>
                  <th>Invoice No.</th>
                  <th>Invoice Date</th>
                  <th>Party Name</th> 
                   <th>Gst Number  </th> 
                  <th>Taxable Value  </th>
                  <th>IGST </th>
                  <th>CGST</th> 
                  <th>SGST</th> 
                  <th>Invoice Value</th> 
               </tr>'; 
        $invoice  =   $this->supportmodel->show_condition($table,'DESC',$condition); 
        $j=0; 
        foreach ($invoice as $invoice){ $j++;
          $p = $this->supportmodel->find_col('registration','gstpercentage,company,state,gst',$invoice->login_id);
          $gstpr = $p->gstpercentage + 100;
          $taxable = $invoice->amount*100/$gstpr; $gst= $invoice->amount- $taxable;
          if($table=='b2c_billing'){
               if(!empty($invoice->address)){
               $company = $invoice->company;
                $state = $invoice->state;
               $gstno = $invoice->gst;
            }
            else {
                $company = $p->company;
                 $state = $p->state;
                $gstno = $p->gst;   
            }
          }
          else {
           if(!empty($invoice->address1)){
               $company = $invoice->company;
                $state = $invoice->state;
               $gstno = $invoice->gst;
            }
            else if(!empty($invoice->address)){
                $add = $this->supportmodel->find('address',$invoice->address);  
                $company = $add->company;
                 $state = $add->state;
                $gstno = $invoice->gst; 
            }
            else {
                $company = $p->company;
                 $state = $p->state;
                $gstno = $p->gst;   
            }
          }    
          
           if(trim($state)=='Delhi' || trim($state)=='delhi' || trim($state)=='DELHI'){$cgst =$gst/2; $igst = 0;}
           else {$igst =$gst; $cgst = 0;}
           echo '<tr> 
                    <td>'.$invoice->title.$invoice->invoice_no.'</b></td>
                    <td>'.date('d-M-Y',strtotime($invoice->end_date)).'</b></td>     
                    <td>'.str_replace(',','',$company).'</td>
                    <td>'.$gstno.'</td>
                    <td>'.round($taxable,2).'</td> 
                    <td>'.round($igst,2).'</td> 
                    <td>'.round($cgst,2).'</td> 
                    <td>'.round($cgst,2).'</td> 
                    <td>'.round($invoice->amount).'</td> 
                 </tr>  ';
        }
         echo '</table>';
        $this->csv();       
   } 
   
   public function outstanding(){
        if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Outstanding']);
        $data=$this->supportmodel->select_rows('registration','id,username','ASC');
        $prepaid=array();
        $postpaid=array();
        foreach ($data as $data){
            $sum =  $this->supportmodel->wallet(array('login_id'=>$data->id));
            if($sum<-10000 && !empty($sum)){ 
                array_push($prepaid,array('username'=>$data->username,'balance'=>str_replace('-','',round($sum))));
            }
            $inv =  $this->supportmodel->invoice('b2b_billing','unpaid',array('login_id'=>$data->id,'live'=>'1'));
            if($inv>=10000 && !empty($inv)){ 
                array_push($postpaid,array('username'=>$data->username,'balance'=>str_replace('-','',round($inv))));
            }
        }
        $key['user'] = function($id){
            return  $this->supportmodel->search_col('registration','first,last,first,company,id',array('username'=>$id));           
        };
        $key['companyNames'] = array_column($this->db->select('id, name')->get('company')->result_array(), 'name', 'id');
        $key['prepaid']=$prepaid;
        $key['postpaid']=$postpaid;
 
        $this->load->view('admin/outstanding',$key);
        $this->load->view('admin/footer');
    }  
       
    
    public function ledger($id){
       if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Billing Ledger']);
        $condition= $condition1 = "login_id='".$id."'";
        $config = array();
        $config["base_url"] = base_url()."admin/billing/ledger/".$id;
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');    
             //--------- year------------//
              $t = $this->input->post('title');
             if(!empty($t) && $t!='All'){
                 $this->session->set_userdata('title',$t);                
                  if($t=="'BCI','BBI'"){$condition.= " and title IN (".$t.")";}
                  else { $condition.= " and title like '%".$t."%'";    
                      $tt = str_replace('TC','DN',$t);  $condition1.= " and title like '%".$tt."%'";    
                  }                 
              }             
             //--------- Date----------//
             if(!empty($this->input->post('date'))){ $date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else {$date = $this->session->userdata('date');}
           
             if(!empty($date)){    
                if($date=='Custom Range'){  
                     if(!empty($this->input->post('date1'))){
                         $order_date1 = $this->input->post('date1');  
                         $order_date2 = $this->input->post('date2');
                         $this->session->set_userdata('date1',$order_date1);
                         $this->session->set_userdata('date2',$order_date2);
                         }
                     else {
                         $order_date1 = $this->session->userdata('date1');             
                         $order_date2 = $this->session->userdata('date2');                         
                     }           
                     $condition.= " and end_date between  '".$order_date1."' and '".$order_date2."'";  
                     $condition1.= " and date between  '".$order_date1."' and '".$order_date2."'";  
                }
                  else { $condition.= $this->condition($date,'end_date'); $condition1.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }
         else {
            $this->session->unset_userdata('date');
            $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }
        
        $data['b2b_pvt'] = $this->supportmodel->show_condition('b2b_billing','DESC',$condition); 
        $data["b2c_pvt"] = $this->supportmodel->show_condition('b2c_billing','DESC',$condition); 
        
        $data['user'] =  $this->supportmodel->find_col('registration','company,first,last,address,state,gst,username',$id);
        
        $data['b2c_total'] = $this->supportmodel->invoice('b2c_billing','amount',$condition);
        $data['total'] =$this->supportmodel->invoice('b2b_billing','amount',$condition);
        
        $data['paid'] =$this->supportmodel->invoice('b2b_billing','paid',$condition);
        $data['unpaid'] =  $this->supportmodel->invoice('b2b_billing','unpaid',$condition);
        
        $data['id'] =$id;
        $data['wallet'] = $this->supportmodel->wallet(array('login_id'=>$id));
       
        //-----------------PVT ------------//
        $inv1  = $this->supportmodel->show_condition('b2b_billing','DESC',$condition);
        $cn1 = $tds1=0;
        foreach($inv1 as $inv1){
             $con = 'invoice_no="'.$inv1->id.'" and method like "%Credit Note%"';
             $cn1 = $cn1 + $this->supportmodel->invoice('b2b_memo_billing','amount',$con); 
             
             $con1 = 'invoice_no="'.$inv1->id.'" and method like "%TDS%"';
             $tds1 = $tds1 + $this->supportmodel->invoice('b2b_memo_billing','amount',$con1);             
        } 
        
        $inv2  = $this->supportmodel->show_condition('b2c_billing','DESC',$condition);
        $cn2 = $tds2=0;
        foreach($inv2 as $inv2){
             $con = 'invoice_no="'.$inv2->id.'" and method like "%Credit Note%"';
             $cn2 = $cn2 + $this->supportmodel->invoice('b2c_memo_billing','amount',$con);
             
             $con1 = 'invoice_no="'.$inv2->id.'" and method like "%TDS%"';
             $tds2 = $tds2 + $this->supportmodel->invoice('b2c_memo_billing','amount',$con1);    
        } 
        $data['cnote'] =$cn1 + $cn2;
        $data['tds'] =  $tds1 + $tds2;
         $data['dnote'] = $this->supportmodel->invoice('debit_note','amount',$condition1);
        
        $data['credit'] = function($table,$id){ 
            $con = 'invoice_no="'.$id.'" and method like "%Credit Note%"';
            return  $this->supportmodel->invoice($table,'amount',$con);            
        };
         $data['debit'] = function($id,$slab){ 
            return  $this->supportmodel->invoice('debit_note','amount',array('invoice_no'=>$id,'slab'=>$slab));            
        };
        $data['tax'] = function($table,$id){ 
            $con = 'invoice_no="'.$id.'" and method like "%TDS%"';
            return  $this->supportmodel->invoice($table,'amount',$con);            
        };
              
        $this->load->view('admin/ledger',$data);
        $this->load->view('admin/footer');
    }  
    
    public function memo($count=0){
       if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
       if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'B2B Memo']);
        $config = array();
        $config["base_url"] = base_url()."admin/billing/memo";  
          $condition = "1=1";
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
             //-----method --------///
             if(!empty($this->input->post('method'))){$method = $this->input->post('method'); $this->session->set_userdata('method',$method);}
             else { $method= $this->session->userdata('method');} 
             if(!empty($method) && $method!='All'){$condition.= " and method='".$method."'"; }
             
             //-----notes --------///
             if(!empty($this->input->post('notes'))){$notes = $this->input->post('notes'); $this->session->set_userdata('notes',$notes);}
             else { $notes= $this->session->userdata('notes');} 
             if(!empty($notes)){$condition.= " and notes like '%".$notes."%'"; }
              
             //--------- Date----------//
             if(!empty($this->input->post('date'))){ $date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
             else {$date = $this->session->userdata('date');}
           
             if(!empty($date)){    
                if($date=='Custom Range'){  
                     if(!empty($this->input->post('date1'))){
                         $order_date1 = $this->input->post('date1');  
                         $order_date2 = $this->input->post('date2');
                         $this->session->set_userdata('date1',$order_date1);
                         $this->session->set_userdata('date2',$order_date2);
                         }
                     else {
                         $order_date1 = $this->session->userdata('date1');             
                         $order_date2 = $this->session->userdata('date2');                         
                     }           
                     $condition.= " and date between  '".$order_date1."' and '".$order_date2."'";   
                }
                else { $condition.= $this->condition($date,'end_date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }
         else {
               $condition= "1=1";
               $this->session->unset_userdata('date');
               $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }
        $config["total_rows"] = $this->supportmodel->getRows('b2b_memo',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;      
       
       $this->pagination->initialize($config);        
       $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
       $data["count"] = $count;
       $data["links"] = $this->pagination->create_links();
        $data['invoice'] = $this->supportmodel->show_limit('b2b_memo',$config["per_page"], $page,'DESC',$condition);   
       $data['user'] = function($id){
         return  $regis = $this->supportmodel->find('registration',$id);          
       };
       $data['inv_info'] = function($id){
         return $this->supportmodel->find('b2b_invoice',$id);          
       };
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username,company','ASC');  
         $this->load->view('admin/b2b_memo',$data);
        $this->load->view('admin/footer');
    } 
}
