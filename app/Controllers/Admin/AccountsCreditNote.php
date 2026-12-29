<?php
namespace App\Controllers\Admin;

class AccountsCreditNote extends AccountsReportsBase
{

    protected function hasMasterPermission(): bool { $permission=session()->get("admin_permission")??[]; return in_array('View Billing',$permission,true) && (!in_array(service('router')->methodName(),['create_cn','loadinv','loadgst','save_cn'],true)||in_array('Add Billing',$permission,true)); }
    public function index($count=0){
        $this->beginReport('index',$count);  
        if($count==='all'){ $count=0; $this->clearFilter('apply');} 
        $condition = "b2b_memo_billing.method='Credit Note' and  b2b_memo_billing.prefix!=''";
        $condition1 = "b2c_memo_billing.method='Credit Note' and  b2c_memo_billing.prefix!=''";
        if(!empty($this->filterPost('apply')) || !empty($this->getFilter('apply'))){  
           $this->putFilter('apply','apply'); 
               //-----login --------///
            if(!empty($this->filterPost('login_id'))){$login_id = $this->filterPost('login_id'); $this->putFilter('login_id',$login_id);}
            else { $login_id= $this->getFilter('login_id');} 
            if(!empty($login_id) && $login_id!='All'){
                $condition.= " and b2b_billing.login_id='".$login_id."'";
                $condition1.= " and b2c_billing.login_id='".$login_id."'";                
            }
            
            //-----notes --------///
            if(!empty($this->filterPost('notes'))){                 
                $condition.= " and b2b_memo_billing.notes like '%".$this->filterPost('notes')."%' ";
                $condition1.= " and b2c_memo_billing.notes like '%".$this->filterPost('notes')."%' ";
            } 

             ///--------- invoice no------------//
             if(!empty($this->filterPost('inv'))){
                  $ina = explode('/',$this->filterPost('inv'));
                  $size = sizeof($ina); 
                  if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $condition.= " and b2b_billing.invoice_no like '%".$inv_no."%' and b2b_billing.title like '%".$title."%' ";
                  $condition1.= " and b2c_billing.invoice_no like '%".$inv_no."%' and b2c_billing.title like '%".$title."%' ";
              } 
              
             ///--------- cno------------//
             if(!empty($this->filterPost('cno'))){
                  $ina = explode('/',$this->filterPost('cno'));
                  $size = sizeof($ina); 
                  if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $condition.= " and b2b_memo_billing.cno like '%".$inv_no."%' and b2b_memo_billing.prefix like '%".$title."%' ";
                  $condition1.= " and b2c_memo_billing.cno like '%".$inv_no."%' and b2c_memo_billing.prefix like '%".$title."%' ";
              }   
            //--------- Date----------//
            if(!empty($this->filterPost('date'))){$date =$this->filterPost('date');  $this->putFilter('date',$date); }
             else { $date = $this->getFilter('date');  }
            
            if(!empty($date) && $date!='All'){
                if($date=='Today'){ $order_date1 = date('Y-m-d'); $condition.= " and b2b_memo_billing.date like '%".$order_date1."%'"; $condition1.= " and b2c_memo_billing.date like '%".$order_date1."%'";  }
                else if($date=='Yesterday'){ $order_date1 = date('Y-m-d',strtotime("-1 days")); $condition.= " and b2b_memo_billing.date like '%".$order_date1."%'";$condition1.= " and b2c_memo_billing.date like '%".$order_date1."%'";  } 
                else if($date=='7 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days")); $order_date2 = date('Y-m-d',strtotime("-7 days"));  $condition.= " and b2b_memo_billing.date between  '".$order_date2."' and '".$order_date1."'"; $condition1.= " and b2c_memo_billing.date between  '".$order_date2."' and '".$order_date1."'";  }  
                else if($date=='30 Days'){ $order_date1 = date('Y-m-d',strtotime("+1 days"));  $order_date2 = date('Y-m-d',strtotime("-30 days"));  $condition.= " and b2b_memo_billing.date between  '".$order_date2."' and '".$order_date1."'";  $condition1.= " and b2c_memo_billing.date between  '".$order_date2."' and '".$order_date1."'";  } 
                else if($date=='This Month'){  $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';    $order_date2 = date('Y').'-'.$m.'-31';  $condition.= " and b2b_memo_billing.date between  '".$order_date1."' and '".$order_date2."'";  $condition1.= " and b2c_memo_billing.date between  '".$order_date1."' and '".$order_date2."'"; }  
                else if($date=='Last Month'){ $order_date1 = date('Y-m-d', strtotime('first day of last month'));     $order_date2 = date('Y-m-d', strtotime('last day of last month'));   $condition.= " and b2b_memo_billing.date between  '".$order_date1."' and '".$order_date2."'"; $condition1.= " and b2c_memo_billing.date between  '".$order_date1."' and '".$order_date2."'";  }       
                else { $order_date1 = ($this->filterPost('date1')?:$this->getFilter('date1')); $order_date2=($this->filterPost('date2')?:$this->getFilter('date2')); 
                  $condition.= " and b2b_memo_billing.date between  '".$order_date1."' and '".$order_date2."'";
                  $condition1.= " and b2c_memo_billing.date between  '".$order_date1."' and '".$order_date2."'";
                  $this->putFilter('date1',$order_date1); $this->putFilter('date2',$order_date2); 
                } 
                $month = date('Y-m',strtotime($order_date1)); 
            }
            else {$month = date('Y-m');  }
        }
        else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-30 days"));
              $this->putFilter('date','30 Days');
              $condition.= " and b2b_memo_billing.date between  '".$order_date2."' and '".$order_date1."' ";
              $condition1.= " and b2c_memo_billing.date between  '".$order_date2."' and '".$order_date1."' ";
              $this->clearFilter('login_id');
              $this->clearFilter('notes');
              $this->clearFilter('cn');
              $this->clearFilter('date1'); $this->clearFilter('date2');
        }
      
        $config = array();
        $config["base_url"] = site_url('admin/cn/index');        
        $config["total_rows"] = $this->supportmodel->getRows_inner('b2b_billing','b2b_memo_billing','b2b_memo_billing.id','b2b_memo_billing.invoice_no=b2b_billing.id',$condition); 
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);        
        $page = max(0,(int)$count);	
        $data["count"] = max(0,(int)$count);
        $data["links"] = $this->masterLinks();
        $data['memo'] = $this->supportmodel->show_limit_inner('b2b_billing','b2b_memo_billing','b2b_memo_billing.invoice_no,b2b_memo_billing.amount,b2b_memo_billing.notes,b2b_memo_billing.date,b2b_memo_billing.id,b2b_memo_billing.cno,b2b_memo_billing.prefix,b2b_billing.login_id,b2b_billing.title,b2b_billing.invoice_no,b2b_billing.company',$config["per_page"], $page,'b2b_memo_billing.id','DESC','b2b_memo_billing.invoice_no=b2b_billing.id',$condition); 
        $data['memo1'] = $this->supportmodel->show_limit_inner('b2c_billing','b2c_memo_billing','b2c_memo_billing.invoice_no,b2c_memo_billing.amount,b2c_memo_billing.notes,b2c_memo_billing.date,b2c_memo_billing.id,b2c_memo_billing.cno,b2c_memo_billing.prefix,b2c_billing.login_id,b2c_billing.title,b2c_billing.invoice_no,b2c_billing.company',$config["per_page"], $page,'b2c_memo_billing.id','DESC','b2c_memo_billing.invoice_no=b2c_billing.id',$condition1); 
       
        $data["total"] = $this->supportmodel->inner_join_sum('b2b_billing','b2b_memo_billing','b2b_memo_billing.amount','b2b_memo_billing.invoice_no=b2b_billing.id',$condition) +$this->supportmodel->inner_join_sum('b2c_billing','b2c_memo_billing','b2c_memo_billing.amount','b2c_memo_billing.invoice_no=b2c_billing.id',$condition1);
      
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,company', $id);
           return  $regis; 
        };
        $data['condition'] = $condition;
        $data['condition1'] = $condition1;
        $data['key'] = $this->supportmodel->select_rows('registration','id,username,company','ASC'); 
        $this->masterView('admin/header',['page_title'=>'Credit Note']);
        $this->reportView('admin/credit_note',$data);
        return $this->masterView('admin/footer');
    }

    public function debit_note($count=0){
        $this->beginReport('debit_note',$count);
         if($count==='all'){$this->clearFilter('apply');$count=0;} 
         $this->masterView('admin/header',['page_title'=>'Debit Note']);          
         if(!empty($this->filterPost('apply')) || !empty($this->getFilter('apply'))){
             $this->putFilter('apply','apply');
             $condition = "1=1";
             //-----login --------///
             if(!empty($this->filterPost('login_id'))){$login_id = $this->filterPost('login_id'); $this->putFilter('login_id',$login_id);}
             else { $login_id= $this->getFilter('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";} 
             
            //-----notes --------///
            if(!empty($this->filterPost('notes'))){                 
                $condition.= " and particular like '%".$this->filterPost('notes')."%' ";
            } 
             ///--------- invoice no------------//
             if(!empty($this->filterPost('inv'))){
                  $ina = explode('/',$this->filterPost('inv'));
                  $size = sizeof($ina); 
                   if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $d = $this->supportmodel->search_col('b2b_billing','id',array('title'=>$title,'invoice_no'=>$inv_no)); 
                  if($d){ $inv_id=$d->id;}
                  else{$d = $this->supportmodel->search_col('b2c_billing','id',array('title'=>$title,'invoice_no'=>$inv_no));$inv_id=$d->id;}
                  $condition.= " and invoice_no like '%".$inv_id."%'";
              } 
              
             ///--------- dno------------//
             if(!empty($this->filterPost('cno'))){
                  $ina = explode('/',$this->filterPost('cno'));
                  $size = sizeof($ina); 
                  if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $condition.= " and debit_no like '%".$inv_no."%' and title like '%".$title."%' ";
              }   
             
             //--------- Date----------//
             if(!empty($this->filterPost('date'))){ $date =$this->filterPost('date');  $this->putFilter('date',$date); }
             else {$date = $this->getFilter('date');}
           
             if(!empty($date)){    
                 if($date=='Custom Range'){  
                     if(!empty($this->filterPost('date1'))){
                         $order_date1 = ($this->filterPost('date1')?:$this->getFilter('date1')); $order_date2=($this->filterPost('date2')?:$this->getFilter('date2'));
                         $this->putFilter('date1',$order_date1);
                         $this->putFilter('date2',$order_date2);
                         }
                     else {
                         $order_date1 = $this->getFilter('date1');             
                         $order_date2 = $this->getFilter('date2');                         
                     }   
                     $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));                     
                     $condition.= " and date between  '".$order_date1."' and '".$date2."'";   
                } else { $condition.= $this->reportDate($date,'date');}
                if($date!='Custom Range'){  $this->clearFilter('date1'); $this->clearFilter('date2');}
             } 
         }  
       else { 
              $order_date1 = date('Y-m-d',strtotime("+1 days"));           
              $order_date2 = date('Y-m-d',strtotime("-30 days"));
              $this->putFilter('date','30 Days');
              $condition= "date between  '".$order_date2."' and '".$order_date1."'";
              $this->clearFilter('login_id');
              $this->clearFilter('date1'); $this->clearFilter('date2');
       }
        
        $config = array();
        $config["base_url"] = site_url('admin/cn/debit_note');
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $page = max(0,(int)$count);
        $config["total_rows"] = $this->supportmodel->getRows('debit_note',$condition);
        $data['code'] = $this->supportmodel->show_limit('debit_note',$config["per_page"], $page, 'DESC',$condition);
        
        $this->masterPagination($config);   	
        $data["count"] = max(0,(int)$count);
        $data["links"] = $this->masterLinks();
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC'); 
        $data["total"] = $this->supportmodel->invoice('debit_note','amount',$condition) ;
      
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,company', $id);
           return  $regis; 
        };
        $data['inv'] = function($id,$slab){
            if($slab=='B2C'){$table='b2c_billing';}else{$table='b2b_billing';}
           $sh = $this->supportmodel->find_col($table,'title,invoice_no', $id);
           return  $sh; 
        };
        $data['condition'] = $condition;
        $data['key'] = $this->supportmodel->select_rows('registration','id,username,company','ASC'); 
        $data['condition'] = $condition;
        $this->reportView('admin/debit_note',$data);
        return $this->masterView('admin/footer');
    }
    public function create_cn(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'Create CN']); 
        $key['cn'] = $this->supportmodel->search_col('b2b_memo_billing','cno',array('method'=>'Credit Note','prefix!='=>''));
        $key['cn1'] = $this->supportmodel->search_col('b2c_memo_billing','cno',array('method'=>'Credit Note','prefix!='=>''));
        $key['bill'] = $this->supportmodel->select_rows('b2b_billing','invoice_no,id,title,login_id','DESC');
        $key['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username', $id);
           return  $regis->username; 
        };
        $this->reportView('admin/create_cn', $key);
        return $this->masterView('admin/footer');  
    }

    public function cn_info($id,$service) {
        if (!in_array($service,['b2b','b2c'],true)) return $this->masterRedirect('admin/cn/index/all');
        $this->masterView('admin/header',['page_title'=>'Credit Note']);
        $data['memo'] = $memo = $this->supportmodel->find($service.'_memo_billing',$id);
        $data['invoice'] = $this->supportmodel->find($service.'_billing',$memo->invoice_no);
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','gstpercentage',$id);
         return  $regis; 
        };
        $data['code'] = function($state){
           $add = $this->supportmodel->search_col('state_code','scode',"state='".$state."' and scode!=''");
           if(!empty($add)){$code = $add->scode;}else {$code = 'NA';}
           return  $code; 
        };
        $data['service']=$service;
        $this->reportView('admin/cn_info',$data);
        return $this->masterView('admin/footer');
    }

    public function dn_info($id) {
        $this->masterView('admin/header',['page_title'=>'Debit Note']);
        $data['memo'] = $memo = $this->supportmodel->find('debit_note',$id);
         if($memo->slab=='B2C'){$table='b2c_billing';}else{$table='b2b_billing';}
        
        $data['invoice'] = $this->supportmodel->find($table,$memo->invoice_no);
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','gstpercentage',$id);
         return  $regis; 
        };
        $data['code'] = function($state){
           $add = $this->supportmodel->search_col('state_code','scode',"state='".$state."' and scode!=''");
           if(!empty($add)){$code = $add->scode;}else {$code = 'NA';}
           return  $code; 
        };
        $data['previous'] = $this->supportmodel->search_col('debit_note','id',array('id<'=>$id)); 
        $data['next'] = $this->supportmodel->search_col('debit_note','id',array('id>'=>$id),'ASC'); 
        $this->reportView('admin/dn_info',$data);
        return $this->masterView('admin/footer');
    }
    public function report(){
       $export=$this->exportData('index'); if (!$export) return $this->masterRedirect('admin/cn/index/all');
       ob_start();
        $condition = ($export['condition']??'1=0');
        $condition1 = ($export['condition1']??'1=0');
        echo '<table class="table table-bordered" id="report">
               <tr>
                    <th>UserId</th> 
                     <th>Party Name</th> 
                    <th>Date </th>
                    <th>CN No</th>
                    <th>Particulars</th>
                    <th>Amount</th>
                    <th>Invoice No </th>    
               </tr>'; 
        $memo = $this->supportmodel->inner_join('b2b_billing','b2b_memo_billing','b2b_memo_billing.invoice_no,b2b_memo_billing.amount,b2b_memo_billing.notes,b2b_memo_billing.date,b2b_memo_billing.id,b2b_memo_billing.cno,b2b_memo_billing.prefix,b2b_billing.login_id,b2b_billing.title,b2b_billing.invoice_no,b2b_billing.company','b2b_memo_billing.invoice_no=b2b_billing.id',$condition); 
        $memo1 = $this->supportmodel->inner_join('b2c_billing','b2c_memo_billing','b2c_memo_billing.invoice_no,b2c_memo_billing.amount,b2c_memo_billing.notes,b2c_memo_billing.date,b2c_memo_billing.id,b2c_memo_billing.cno,b2c_memo_billing.prefix,b2c_billing.login_id,b2c_billing.title,b2c_billing.invoice_no,b2c_billing.company','b2c_memo_billing.invoice_no=b2c_billing.id',$condition1); 
       
        foreach ($memo1 as $res){
             $regis = $this->supportmodel->find_col('registration','username',$res->login_id);
            echo '<tr> 
                    <td>'.$regis->username.'</td>
                    <td>'.str_replace(',',' ',$res->company).'</td>
                    <td>'.date('d-M-Y',strtotime($res->date)).'</td>     
                    <td>'.$res->prefix.$res->cno.'</td>
                    <td>'.str_replace(',',' ',$res->notes).'</td>
                    <td>'.$res->amount.'</td>  
                    <td>'.$res->title.$res->invoice_no.'</td>    
                 </tr>  ';
        }
        foreach ($memo as $res){
             $regis = $this->supportmodel->find_col('registration','username',$res->login_id);
            echo '<tr> 
                    <td>'.$regis->username.'</td>
                    <td>'.str_replace(',',' ',$res->company).'</td>
                    <td>'.date('d-M-Y',strtotime($res->date)).'</td>     
                    <td>'.$res->prefix.$res->cno.'</td>
                    <td>'.str_replace(',',' ',$res->notes).'</td>
                    <td>'.$res->amount.'</td>  
                    <td>'.$res->title.$res->invoice_no.'</td>    
                 </tr>  ';
        }
        echo '</table>';
        return $this->csvMarkup('CN');       
   } 
   ////------------------ Debit Note ----------------------------//
    public function report_debit_note(){
       $export=$this->exportData('debit_note'); if (!$export) return $this->masterRedirect('admin/cn/debit_note/all');
       ob_start();
        $condition = ($export['condition']??'1=0');
        echo '<table class="table table-bordered" id="report">
               <tr>
                    <th>UserId</th> 
                    <th>Party Name</th> 
                    <th>Date </th>
                    <th>DN No</th>
                    <th>Particulars</th>
                    <th>Amount</th>
                    <th>Invoice No </th>    
               </tr>'; 
        $memo = $this->supportmodel->show_condition('debit_note','DESC',$condition); 
        foreach ($memo as $res){
            if($res->slab=='B2C'){$table='b2c_billing';}else{$table='b2b_billing';}
            $inv = $this->supportmodel->find_col($table,'title,invoice_no',$res->invoice_no);
             $regis = $this->supportmodel->find_col('registration','username,company',$res->login_id);
            echo '<tr> 
                    <td>'.$regis->username.'</td>
                    <td>'.str_replace(',',' ',$regis->company).'</td>
                    <td>'.date('d-M-Y',strtotime($res->date)).'</td>     
                    <td>'.$res->title.$res->debit_no.'</td>
                    <td>'.str_replace(',',' ',$res->particular).'</td>
                    <td>'.$res->amount.'</td>  
                    <td>'.$inv->title.$inv->invoice_no.'</td>    
                 </tr>  ';
        }
       
        echo '</table>';
       return $this->csvMarkup('Debit_Note');       
   }


    public function loadinv()
    {
        $service=$this->masterPost('service');
        if (!in_array($service,['b2b','b2c'],true)) return $this->accountAjax('Invalid service',400);
        $html='<option value="">Select Any One</option>';
        foreach($this->supportmodel->select_rows($service.'_billing','invoice_no,id,title,login_id','DESC') as $bill) $html.='<option value="'.(int)$bill->id.'">'.esc($bill->title.$bill->invoice_no.' ('.$this->wconfig->uprefix.$bill->login_id.')').'</option>';
        return $this->accountAjax($html);
    }
    public function loadgst()
    {
        $service=$this->masterPost('service');
        if (!in_array($service,['b2b','b2c'],true)) return $this->accountAjax('Invalid service',400);
        $bill=$this->supportmodel->find($service.'_billing',(int)$this->masterPost('bill'));
        $user=$bill?$this->supportmodel->find('registration',$bill->login_id):null;
        return $this->accountAjax((string)($user->gstpercentage??0));
    }
    public function save_cn()
    {
        $service=$this->masterPost('tservice');$invoiceId=(int)$this->masterPost('invoice_no');
        $prefix=trim((string)$this->masterPost('prefix'));$number=trim((string)$this->masterPost('cno'));
        $amount=$this->masterPost('total');$date=$this->masterPost('date');$notes=$this->masterPost('service');
        if (!in_array($service,['b2b','b2c'],true)||!$invoiceId||$prefix===''||$number===''||!is_numeric($amount)||(float)$amount<=0||!is_string($date)||!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date)||!is_array($notes)) return $this->accountAjax('Invalid credit note.',400);
        $db=\Config\Database::connect();$table=$service.'_billing';$memoTable=$service.'_memo_billing';$db->transBegin();
        try{
            $invoice=$db->query("SELECT * FROM $table WHERE id=? FOR UPDATE",[$invoiceId])->getRow();
            if (!$invoice||$db->table($memoTable)->where(['prefix'=>$prefix,'cno'=>$number])->countAllResults()) throw new \RuntimeException('Invoice missing or CN already exists.');
            $user=$this->supportmodel->find('registration',$invoice->login_id);
            if (!$user) throw new \RuntimeException('Customer not found.');
            $amount=round((float)$amount,2);$note=implode(',',array_map('strval',$notes));$walletId='';
            if ($user->wallet==='Prepaid'||$service==='b2c'){
                $walletId=$this->supportmodel->insert('wallet',['login_id'=>$invoice->login_id,'reason'=>$note,'amount'=>$amount,'date'=>date('Y-m-d H:i:s'),'status'=>'Confirm','transaction'=>$prefix.$number,'add_by'=>session()->get('admin_user')->userName]);
            }else{
                $unpaid=round((float)$invoice->unpaid)-round($amount);
                $update=['paid'=>(float)$invoice->paid+$amount,'unpaid'=>$unpaid];if ($unpaid==0) $update['status']='Paid';
                $this->supportmodel->update($table,$update,$invoiceId);
            }
            $id=$this->supportmodel->insert($memoTable,['invoice_no'=>$invoiceId,'prefix'=>$prefix,'cno'=>$number,'date'=>$date,'notes'=>$note,'amount'=>$amount,'method'=>'Credit Note','tinv'=>$walletId]);
            if (!$id||!$db->transStatus()||!$db->transCommit()) throw new \RuntimeException('Save failed.');
        }catch(\Throwable $e){$db->transRollback();$db->resetTransStatus();return $this->accountAjax('Unable to create credit note.',400);}
        $sent=$this->accountMail($user->email,'CN against Invoice NO :'.$invoice->title.$invoice->invoice_no,'<p>Dear '.esc($user->first).',</p><p>We issued CN '.esc($prefix.$number).' for Rs. '.esc($amount).' against invoice '.esc($invoice->title.$invoice->invoice_no).'.</p>');
        return $this->accountAjax('<div class="modal-content"><div class="modal-header"><h4>Credit Note Created</h4></div><div class="modal-body">'.($sent?'Notification sent.':'Credit note saved. Email could not be sent.').'</div><div class="modal-footer"><a class="btn btn-primary" href="'.site_url('admin/cn/cn_info/'.$id.'/'.$service).'">View CN</a></div></div>');
    }
}