<?php
namespace App\Controllers\Admin;
class AccountsGstr extends AccountsReportsBase
{
    protected function hasMasterPermission(): bool { $permission=session()->get("admin_permission")??[]; return in_array('View Billing',$permission,true); }
    public function gstr1($count=0){
        $this->beginReport('gstr1',$count);     
        if($count==='all'){ $count=0; $this->clearFilter('apply');} 
        $this->masterView('admin/header',['page_title'=>'GSTR1']);
        $config = array();
        $config["base_url"] = site_url('admin/report/gstr1'); 
        $condition = 'live=1'; $condition1 = "1=1";
        if(!empty($this->filterPost('apply')) || !empty($this->getFilter('apply'))){  
           $this->putFilter('apply','apply');           
            
             //-----login --------///
             if(!empty($this->filterPost('login_id'))){$login_id = $this->filterPost('login_id'); $this->putFilter('login_id',$login_id);}
             else { $login_id= $this->getFilter('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'"; $condition1.= " and login_id='".$login_id."'";}
             
              //-----year --------///
             if(!empty($this->filterPost('year'))){$year = $this->filterPost('year'); $this->putFilter('year',$year);}
             else { $year= $this->getFilter('year');} 
             if(!empty($year) && $year!='All'){$condition.= " and title='".$year."'"; $condition1.= " and title='".$year."'";}
             
              //-----month --------///
             if(!empty($this->filterPost('month'))){$month = $this->filterPost('month'); $this->putFilter('month',$month);}
             else { $month = $this->getFilter('month');} 
             if(!empty($month) && $month!='All'){$condition.= " and end_date like '%-".$month."-%'"; $condition1.= " and end_date like '%-".$month."-%'";}
            
              //-----quater --------///
             if(!empty($this->filterPost('quater'))){$quater = $this->filterPost('quater'); $this->putFilter('quater',$quater);}
             else { $quater = $this->getFilter('quater');} 
             if(!empty($quater) && !empty($year) && $year!='All' && $quater!='All'){ 
                 $date = explode('-',$quater);
                 $y = explode('-',explode('/',$year)[1]); 
                 if($date[0]==1){ 
                     $order_date1 = '20'.$y[1].'-'.$date[0].'-01';
                     $d1 = '20'.$y[1].'-'.$date[1].'-01';
                 }
                 else{ 
                     $order_date1 = $y[0].'-'.$date[0].'-01';
                     $d1 = $y[0].'-'.$date[1].'-01';
                 }
                 $d = new \DateTime($d1); 
                 $date2 = $d->format('Y-m-t');
                 $order_date2 = date('Y-m-d',strtotime($date2. ' + 1 days'));
                 $condition.= " and (end_date between '".$order_date1."' and '".$order_date2."')";
                 $condition1.= " and end_date between '".$order_date1."' and '".$order_date2."'";
             }
         }
          else {   
               $month = date('Y-m');
               $condition= "live=1 and end_date like '%".$month."%'"; 
               $condition1= "end_date like '%".$month."%'"; 
               $this->putFilter('month',date('m')); 
               $this->clearFilter('status');
              $this->clearFilter('login_id');
          }
        $num1  = $this->supportmodel->distinct_getRows('b2b_billing','gst',$condition);
        $num2  = $this->supportmodel->distinct_getRows('b2c_billing','gst',$condition1); 
        if($num1>$num2){$total = $num1;}else{$total = $num2;}
        if($num1==0 || $num2==0){$per=20;}else{$per=10;}

        $config["total_rows"] =  $total;
        $config["per_page"] = $per;
        $config["uri_segment"] = 4;          
       
        $this->masterPagination($config);        
        $page = max(0,(int)$count);	
        $data["count"] = max(0,(int)$count);
        $data["links"] = $this->masterLinks();
        $order1 = $this->supportmodel->show_limit_distinct('b2b_billing','gst',$config["per_page"], $page,'DESC',$condition); 
        $order2 = $this->supportmodel->show_limit_distinct('b2c_billing','gst',$config["per_page"], $page,'DESC',$condition1); 

        $invoice=[];
        foreach($order1 as $order1){
            $inv = $this->supportmodel->search_col('b2b_billing','company,login_id',$condition." and gst='".$order1->gst."'");
           if($inv){
            $regis = $this->supportmodel->find_col('registration','gstpercentage,state,company, username,gst', $inv->login_id);
            $per = $regis->gstpercentage;
            $gstpr = $per + 100;
            $state = $regis->state;
            $gstno='';
            if(!empty($inv->company)){ $company=$inv->company; $gstno=$order1->gst;}else{$company= $regis->company; $gstno=$regis->gst;}
            
            if($regis){ $party = '<b>'.$regis->username.'</b><br>'.$company; $per = $regis->gstpercentage;} 
            else {$party=$order1->login_id; $per=18;}
            if(empty($order1->gst) || $order1->gst=='NA' || $order1->gst=='URP' || $order1->gst==' '){$party='URP';}
             $b2b = $this->supportmodel->getRows('b2b_billing',$condition." and gst='".$order1->gst."' and  note!='Third Party'");
             $third = $this->supportmodel->getRows('b2b_billing',$condition." and gst='".$order1->gst."' and note='Third Party'");
            
            if($b2b>0){ 
              $b2b_ord = $this->supportmodel->select_rows('b2b_billing','amount,state','Desc',$condition." and gst='".$order1->gst."' and  note!='Third Party'");
              $cgst=$igst=$b2b_inv=$b2b_taxable=0;
              foreach($b2b_ord as $b2b_ord){
                   $taxable = $b2b_ord->amount*100/$gstpr;
                   $gst= $b2b_ord->amount- $taxable;
                   $b2b_taxable = $b2b_taxable + $taxable;
                   $b2b_inv = $b2b_inv + $b2b_ord->amount;
                  if(!empty($b2b_ord->state)){$state = $b2b_ord->state;}
                  if(trim($state)=='Delhi' || trim($state)=='delhi' || trim($state)=='DELHI'){$cgst=$cgst + $gst;}
                  else {$igst=$igst + $gst;}
              }
              $item = array('party' => $party,'gst'=>$gstno,'particular'=>'B2B Billing','taxable'=>round($b2b_taxable,2),'igst'=>round($igst,2),'cgst'=>round($cgst,2),'count'=>$b2b,'inv_amt'=>round($b2b_inv,2));
              array_push($invoice, $item);
            } 
            if($third>0){ 
              $b2b_ord = $this->supportmodel->select_rows('b2b_billing','amount,state,address','Desc',$condition." and gst='".$order1->gst."' and note='Third Party'");
              $cgst=$igst=$b2b_inv=$b2b_taxable=0;
              foreach($b2b_ord as $b2b_ord){
                   $taxable = $b2b_ord->amount*100/$gstpr;
                   $gst= $b2b_ord->amount- $taxable;
                   $b2b_taxable = $b2b_taxable + $taxable;
                   $b2b_inv = $b2b_inv + $b2b_ord->amount;
                  if(!empty($b2b_ord->state)){$state = $b2b_ord->state;}
                  else if(!empty($b2b_ord->address)){$add = $this->supportmodel->find('address',$b2b_ord->address);$state = $add->state;}
                  if(trim($state)=='Delhi' || trim($state)=='delhi' || trim($state)=='DELHI'){$cgst=$cgst + $gst;}
                  else {$igst=$igst + $gst;}
              }
              $item = array('party' => $party,'gst'=>$gstno,'particular'=>'B2B Third-Party Billing','taxable'=>round($b2b_taxable,2),'igst'=>round($igst,2),'cgst'=>round($cgst,2),'count'=>$third,'inv_amt'=>round($b2b_inv,2));
              array_push($invoice, $item);
            } 
        }
    }
        foreach($order2 as $order2){
            $inv = $this->supportmodel->search_col('b2c_billing','company,login_id',$condition1." and gst='".$order2->gst."'");
            if($inv){
            $regis = $this->supportmodel->find_col('registration','gstpercentage,state,company, username,gst',$inv->login_id);
            $per = $regis->gstpercentage;
            $gstpr = $per + 100;
            $state = $regis->state;
            $gstno='';
            if(!empty($inv->company)){ $company=$inv->company; $gstno=$order2->gst;}else{$company= $regis->company; $gstno=$regis->gst;}
            
            if($regis){ $party = '<b>'.$regis->username.'</b><br>'.$company; $per = $regis->gstpercentage;} 
            else {$party=$order2->login_id; $per=18;}
            if(empty($order2->gst) || $order2->gst=='NA' || $order2->gst=='URP' || $order2->gst==' '){$party='URP';}
            $b2c = $this->supportmodel->getRows('b2c_billing',$condition1." and gst='".$order2->gst."'");
            
            if($b2c>0){ 
              $b2c_ord = $this->supportmodel->select_rows('b2c_billing','amount,state','Desc',$condition1." and gst='".$order2->gst."'");
              $cgst=$igst=$b2c_inv=$b2c_taxable=0;
              foreach($b2c_ord as $b2c_ord){
                   $taxable = $b2c_ord->amount*100/$gstpr;
                   $gst= $b2c_ord->amount- $taxable;
                   $b2c_taxable = $b2c_taxable + $taxable;
                   $b2c_inv = $b2c_inv + $b2c_ord->amount;
                  if(!empty($b2c_ord->state)){$state = $b2c_ord->state;}
                  if(trim($state)=='Delhi' || trim($state)=='delhi' || trim($state)=='DELHI'){$cgst=$cgst + $gst;}
                  else {$igst=$igst + $gst;}
              }
              $item = array('party' => $party,'gst'=>$gstno,'particular'=>'B2C Billing','taxable'=>round($b2c_taxable,2),'igst'=>round($igst,2),'cgst'=>round($cgst,2),'count'=>$b2c,'inv_amt'=>round($b2c_inv,2));
              array_push($invoice, $item);
            }
        }}
        $data['invoice']= $invoice;
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
        $data['condition'] = $condition;
        $data['condition1'] = $condition1;
        $this->reportView('admin/gstr1',$data);
        return $this->masterView('admin/footer');
    }
    public function gstr1_info($gst='',$count=0){
        $gst=rawurldecode($gst);
        $this->beginReport('gstr1_info',$count);
        if (!preg_match('/^[A-Za-z0-9 _-]*$/D',$gst)) return $this->masterRedirect('admin/report/gstr1/all');
        $this->masterView('admin/header',['page_title'=>'GSTR1']);
        $config = array();
        $config["base_url"] = site_url('admin/report/gstr1_info/'.$gst); 
        $base=$this->exportData('gstr1');
        $condition=($base['condition']??'live=1').' AND gst='.\Config\Database::connect()->escape($gst);
        $condition1=($base['condition1']??'1=1').' AND gst='.\Config\Database::connect()->escape($gst);
       
        $num1  = $this->supportmodel->getRows('b2b_billing',$condition);
        $num2  = $this->supportmodel->getRows('b2c_billing',$condition1); 
        if($num1>$num2){$total = $num1;}else{$total = $num2;}
        if($num1==0 || $num2==0){$per=20;}else{$per=10;}

        $config["total_rows"] =  $total;
        $config["per_page"] = $per;
        $config["uri_segment"] = 5;          
       
        $this->masterPagination($config);        
        $page = $count;	
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['invoice'] = $this->supportmodel->show_limit_col('b2b_billing','login_id,id,end_date,invoice_no,title,note,amount,paid,unpaid,status',$config["per_page"], $page,'DESC',$condition); 
        $data['invoice1'] = $this->supportmodel->show_limit_col('b2c_billing','login_id,id,end_date,invoice_no,title,amount,paid,unpaid,status',$config["per_page"], $page,'DESC',$condition1); 
          
        $data['gst']= $gst; $data['condition']=$condition; $data['condition1']=$condition1;
        $data['user'] = function($id){
          return $this->supportmodel->find_col('registration','username,company,wallet',$id);
        };
        $data['credit'] = function($id,$slab){ 
            if($slab=='B2B'){$table='b2b_memo_billing';}else{$table='b2c_memo_billing';}
            $con = 'invoice_no="'.$id.'" and method like "%Credit Note%"';
            return  $this->supportmodel->invoice($table,'amount',$con);            
        };
        
        $data['debit'] = function($id,$slab){ 
            return  $this->supportmodel->invoice('debit_note','amount',array('invoice_no'=>$id,'slab'=>$slab));            
        };
        
        $data['tax'] = function($id,$slab){ 
              if($slab=='B2B'){$table='b2b_memo_billing';}else{$table='b2c_memo_billing';}
            $con = 'invoice_no="'.$id.'" and method like "%TDS%"';
            return  $this->supportmodel->invoice($table,'amount',$con);            
        };
        
        $this->reportView('admin/gstr1_info',$data);
        return $this->masterView('admin/footer');
    }
   
   public function report_gstr1(){
       $export=$this->exportData('gstr1'); if (!$export) return $this->masterRedirect('admin/report/gstr1/all');
       ob_start();
       $condition= ($export['condition']??'1=0');
       $condition1=($export['condition1']??'1=0');
       echo '<table class="table table-bordered" id="report">
               <tr>
                   <th>UserID</th>
                  <th>Invoice No.</th>
                  <th>Invoice Date</th>
                  <th>Party Name</th> 
                   <th>Gst Number  </th> 
                  <th>State  </th> 
                  <th>Taxable Value  </th>
                  <th>IGST </th>
                  <th>CGST</th> 
                  <th>SGST</th> 
                  <th>Invoice Value</th>   
               </tr>'; 
       $res  =   $this->supportmodel->union('b2c_billing','b2b_billing','invoice_no',$condition1,$condition); 
        foreach ($res as $res){
          $num=  $this->supportmodel->getRows('b2b_billing',$condition." and invoice_no='".$res->invoice_no."'");
          if($num>0){$table='b2b_billing'; $con=$condition;}else {$table='b2c_billing'; $con=$condition1;}
          
          $invoice = $this->supportmodel->search($table,$con." and invoice_no='".$res->invoice_no."'");
          $p = $this->supportmodel->find_col('registration','company,first,last,state,gst,gstpercentage,username',$invoice->login_id);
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
                $add = $this->supportmodel->find_col('address','company,state',$invoice->address);  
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
                    <td>'.$p->username.'</td>
                    <td>'.$invoice->title.$invoice->invoice_no.'</td>
                    <td>'.date('d-M-Y',strtotime($invoice->end_date)).'</td>     
                     <td>'.str_replace(',',' ',$company).'</td>
                    <td>'.$gstno.'</td>
                     <td>'.$state.'</td>
                    <td>'.round($taxable,2).'</td> 
                    <td>'.round($igst,2).'</td> 
                    <td>'.round($cgst,2).'</td> 
                    <td>'.round($cgst,2).'</td> 
                    <td>'.round($invoice->amount).'</td> 
                 </tr>  ';
        }
        echo '</table>';
        return $this->csvMarkup('GSTR1');       
   }
    
    public function report_gstr1_info(){
       ob_start();
       $gst=$this->exportData('gstr1_info')['gst']??'';
       if (!preg_match('/^[A-Za-z0-9 _-]*$/D',$gst)) $gst='';
       $condition=$this->exportData('gstr1_info')['condition']??'1=0';  
       $condition1=$this->exportData('gstr1_info')['condition1']??'1=0';  
       echo '<table class="table table-bordered" id="report">
               <tr>
                  <th>UserID </th> 
                  <th>Party Name </th> 
                  <th>GST  </th> 
                   <th>Particular</th> 
                   <th>Date </th>
                   <th>Invoice No </th>                          
                   <th>Invoice Value</th> 
                   <th>TDS</th> 
                   <th>CN</th> 
                   <th>DN</th> 
                   <th>Paid</th> 
                   <th>Unpaid</th>
                   <th>Status</th>    
               </tr>'; 
           $invoice= $this->supportmodel->select_rows('b2b_billing','login_id,id,end_date,invoice_no,title,note,amount,paid,unpaid,status,company,gst','DESC',$condition); 
           $invoice1 = $this->supportmodel->select_rows('b2c_billing','login_id,id,end_date,invoice_no,title,amount,paid,unpaid,status,company,gst','DESC',$condition1); 
           foreach ($invoice as $invoice){
           $p = $this->supportmodel->find_col('registration','username',$invoice->login_id);
           $cn =  $this->supportmodel->invoice('b2b_memo_billing','amount','invoice_no="'.$invoice->id.'" and method like "%Credit Note%"');  
           $dn =  $this->supportmodel->invoice('debit_note','amount','invoice_no="'.$invoice->id.'" and slab="B2B"');  
           $tax =  $this->supportmodel->invoice('b2b_memo_billing','amount','invoice_no="'.$invoice->id.'" and method like "%TDS%"');
           echo '<tr> 
                    <td>'.$p->username.'</td>
                     <td>'.$invoice->company.'</td>
                    <td>'.$invoice->gst.'</td> 
                    <td>B2B '.$invoice->note.'</td> 
                    <td>'.date('d-M-Y',strtotime($invoice->end_date)).'</td>    
                    <td>'.$invoice->title.$invoice->invoice_no.'</b></td>                    
                    <td>'.round($invoice->amount,2).'</td> 
                    <td>'.round($tax,2).'</td>   
                    <td>'.round($cn,2).'</td>   
                    <td>'.round($dn,2).'</td>   
                    <td>'.round($invoice->paid,2).'</td> 
                    <td>'.round($invoice->unpaid,2).'</td> 
                    <td>'.$invoice->status.'</td> 
                 </tr>  ';
        }
        foreach ($invoice1 as $invoice1){ 
            $cn =  $this->supportmodel->invoice('b2c_memo_billing','amount','invoice_no="'.$invoice1->id.'" and method like "%Credit Note%"');  
            $dn =  $this->supportmodel->invoice('debit_note','amount','invoice_no="'.$invoice1->id.'" and slab="B2C"');  
            $tax =  $this->supportmodel->invoice('b2c_memo_billing','amount','invoice_no="'.$invoice1->id.'" and method like "%TDS%"');
            echo '<tr>
                    <td>'.$p->username.'</td>
                     <td>'.$invoice1->company.')</td>
                    <td>'.$invoice1->gst.'</td>     
                    <td>B2C</td>
                    <td width="15%">'.date('d-M-Y',strtotime($invoice1->end_date)).'</td>
                    <td width="15%">'.$invoice1->title.$invoice1->invoice_no.'</td>                    
                    <td>'.round($invoice1->amount).'</td>
                    <td>'.round($tax,2).'</td>   
                    <td>'.round($cn,2).'</td>   
                    <td>'.round($dn,2).'</td>   
                    <td>'.round($invoice1->amount-$invoice1->unpaid).'</td>
                    <td>'.round($invoice1->unpaid).'</td>
                    <td>'.$invoice1->status.'</td>                     
                </tr>';  
                }
         echo '</table>';
         return $this->csvMarkup('GSTR1');       
   }

}
