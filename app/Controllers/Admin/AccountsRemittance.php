<?php
namespace App\Controllers\Admin;
class AccountsRemittance extends AccountsReportsBase
{
    protected function hasMasterPermission(): bool { $permission=session()->get("admin_permission")??[]; return in_array('View Remittance',$permission,true) && (!in_array(service('router')->methodName(),['update','save','import_csv','import_b2b','save_remit','remittance_update','update_amount','remittance_notification'],true)||in_array('Add Remittance',$permission,true)) && (!in_array(service('router')->methodName(),['cod_calc','update_cod'],true)||in_array('Tech',$permission,true)); }
    
    public function index($count=0){
        $this->beginReport('index',$count); 
        if(!in_array("View Remittance", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        if($count==='all'){$count=0; $this->clearFilter('apply');} 
        $this->masterView('admin/header',['page_title'=>'COD Remittance']);
        $config = array();
        $config["base_url"] = site_url('admin/remittance/index');      
      
      if(!empty($this->filterPost('apply')) || !empty($this->getFilter('apply'))){
             $this->putFilter('apply','apply');
             $condition = "status='Processed'";             
             //-----login --------///
             if(!empty($this->filterPost('login_id'))){$login_id = $this->filterPost('login_id'); $this->putFilter('login_id',$login_id);}
             else { $login_id= $this->getFilter('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
            
            //-----waybill --------///
             if(!empty($this->filterPost('waybill'))){$waybill = $this->filterPost('waybill'); $this->putFilter('waybill',$waybill);}
             else { $waybill= $this->getFilter('waybill');} 
            if(!empty($waybill)){$condition.= " and waybill like '%".$waybill."%'";}
            
            //-----early cod --------///
            if(!empty($this->filterPost('early'))){$early = $this->filterPost('early'); $this->putFilter('early',$early);}
            else { $early = $this->getFilter('early');} 
            if($early=='Early COD'){$condition.= " and charges>0";}
            else if($early=='Weekly'){$condition.= " and charges=0";}
             
             //------- Date -------//
             if(!empty($this->filterPost('date'))){  $date =$this->filterPost('date');  $this->putFilter('date',$date); }
             else {$date = $this->getFilter('date');}
           
             if(!empty($date)){    
                 if($date=='Custom Range'){  
                     if(!empty($this->filterPost('date1'))){
                         $order_date1 = $this->filterPost('date1');  
                         $order_date2 = $this->filterPost('date2');
                         $this->putFilter('date1',$order_date1);
                         $this->putFilter('date2',$order_date2);
                         }
                     else {
                         $order_date1 = $this->getFilter('date1');             
                         $order_date2 = $this->getFilter('date2');                         
                     }    
                     $date1 = date('Y-m-d',strtotime("-1 days".$order_date1));   
                     $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));   
                     $condition.= " and due_date between  '".$date1."' and '".$date2."'";   
                } else { $condition.= $this->reportDate($date,'due_date');}
                if($date!='Custom Range'){  $this->clearFilter('date1'); $this->clearFilter('date2');}
             }
          }
         else {
            $date1 = date('Y-m-d');  $date2 = date('Y-m-d',strtotime("-7 days"));
            $this->putFilter('date','7 Days'); 
            $condition= "status='Processed' and due_date between  '".$date2."' and '".$date1."'"; 
            $this->clearFilter('login_id');
            $this->clearFilter('waybill');
            $this->clearFilter('date1'); $this->clearFilter('date2');
         }   
         
         $config["total_rows"] = $this->supportmodel->getRows('remittance',$condition);
         $config["per_page"] = 10;
         $config["uri_segment"] = 4;  
         $this->masterPagination($config);        
         $page = max(0,(int)$count);	
         $data["count"] = max(0,(int)$count);
         $data["links"] = $this->masterLinks();
         $data['arr'] = $this->supportmodel->show_limit_col('remittance','login_id,amount,id,prefix,due_date,rnumber,status,transaction,user,udate,charges',$config["per_page"], $page,'DESC',$condition);   
 
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last',$id);
           if(!empty($regis)){ $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
           else {$created_by = $id;}
           return  $created_by;
       };
        $data['condition'] = $condition;
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $data['amount'] = $this->supportmodel->invoice('remittance','amount',$condition);
        $data['charges'] = $this->supportmodel->invoice('remittance','charges',$condition);
        $this->reportView('admin/cod_remittance',$data);
        return $this->masterView('admin/footer');
    }

     
    public function cod_processing($count=0){
        $this->beginReport('cod_processing',$count); 
        if(!in_array("View Remittance", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        if($count==='all'){$count=0; $this->clearFilter('apply');} 
        $this->masterView('admin/header',['page_title'=>'COD Remittance']);
        
      if(!empty($this->filterPost('apply')) || !empty($this->getFilter('apply'))){
             $this->putFilter('apply','apply');
             $condition = "status='Processing'";             
             //-----login --------///
             if(!empty($this->filterPost('login_id'))){$login_id = $this->filterPost('login_id'); $this->putFilter('login_id',$login_id);}
             else { $login_id= $this->getFilter('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
             
             //------- Date -------//
             if(!empty($this->filterPost('date'))){ $date =$this->filterPost('date');  $this->putFilter('date',$date); }
             else {$date = $this->getFilter('date');}
           
             if(!empty($date)){    
                  if($date=='Custom Range'){  
                     if(!empty($this->filterPost('date1'))){
                         $order_date1 = $this->filterPost('date1');  
                         $order_date2 = $this->filterPost('date2');
                         $this->putFilter('date1',$order_date1);
                         $this->putFilter('date2',$order_date2);
                         }
                     else {
                         $order_date1 = $this->getFilter('date1');             
                         $order_date2 = $this->getFilter('date2');                         
                     }    
                     $date1 = date('Y-m-d',strtotime("-1 days".$order_date1)); 
                     $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));   
                     $condition.= " and due_date between  '".$date1."' and '".$date2."'";   
                }else { $condition.= $this->reportDate($date,'due_date');}
                if($date!='Custom Range'){  $this->clearFilter('date1'); $this->clearFilter('date2');}
             }
          }
         else {
            $date1 = date('Y-m-d');  $date2 = date('Y-m-d',strtotime("-7 days"));
            $this->putFilter('date','7 Days'); 
            $condition= "status='Processing' and due_date between  '".$date2."' and '".$date1."'";  
           $this->clearFilter('login_id');
           $this->clearFilter('date1'); $this->clearFilter('date2');
         }   
          
        $data['arr'] = $this->supportmodel->select_rows('remittance','login_id,amount,id,prefix,due_date,rnumber,status','DESC',$condition);
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last',$id);
           if(!empty($regis)){ $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
           else {$created_by = $id;}
           return  $created_by;
       };
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->reportView('admin/cod_processing',$data);
        return $this->masterView('admin/footer');
    }

    
    public function upcoming_cod($count=0){
        $this->beginReport('upcoming_cod',$count); 
        if(!in_array("View Remittance", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        if($count==='all'){$count=0; $this->clearFilter('apply');} 
        $this->masterView('admin/header',['page_title'=>'COD Remittance']);
        $start = date('Y-m-d',strtotime("-180 days")); $end = date('Y-m-d'); 
        $start_date = date('d-m-Y',strtotime($start));     $end_date = date('d-m-Y',strtotime($end)); 
        $key['order'] = [];
        $condition= "status='Delivered' and payment_mode='COD' and topay!='Yes' and ftopay!='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')";  
        $condition1= "awb_status='Delivered' and d_mode='CoD' and topay!='Yes' and ftopay!='Yes' and STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$start_date."', '%d-%m-%Y') and STR_TO_DATE('".$end_date."', '%d-%m-%Y')"; 
      
        if(!empty($this->filterPost('apply')) || !empty($this->getFilter('apply'))){
             $this->putFilter('apply','apply');
              //-----login --------///
             if(!empty($this->filterPost('login_id'))){$login_id = $this->filterPost('login_id'); $this->putFilter('login_id',$login_id);}
             else { $login_id= $this->getFilter('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'"; $condition1.= " and login_id='".$login_id."'";}
           }
         else {$this->clearFilter('login_id'); }   
         
         $key['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last',$id);
           if(!empty($regis)){ $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
           else {$created_by = $id;}
           return  $created_by;
         };
         $b2c = $this->supportmodel->select_rows('b2c_waybills','waybill,date,id,statusDate,login_id,cod_amount','Asc',$condition);
         foreach ($b2c as $b2c){ 
          $dnum=   $this->supportmodel->getRows('remittance',"waybill like '%".$b2c->waybill."%'"); 
          $cnum=   $this->supportmodel->getRows('cheque',"waybill like '%".$b2c->waybill."%'"); 
          if($dnum==0 && $cnum==0){
            $item = array("date" => date('d M, Y',strtotime($b2c->date)), "waybill" => $b2c->waybill, "id" => $b2c->id, "ddate" => date('d M, Y',strtotime($b2c->statusDate)),"login_id" => $b2c->login_id, "amount" => $b2c->cod_amount);
            array_push($key['order'], $item); 
          } 
         }
         $b2b = $this->supportmodel->select_rows('order_waybills','id,lrnum,date,amount,statusDate,login_id','Asc',$condition1);
         foreach ($b2b as $b2b){ 
          $dnum1 =   $this->supportmodel->getRows('remittance',"waybill like '%".$b2b->lrnum."%'"); 
          $cnum1 =   $this->supportmodel->getRows('cheque',"waybill like '%".$b2b->lrnum."%'"); 
          if($dnum1==0 && $cnum1==0){
            $item = array("date" => date('d M, Y',strtotime($b2b->date)), "waybill" => $b2b->lrnum, "id" => $b2b->id, "ddate" =>  date('d M, Y',strtotime($b2b->statusDate)),"login_id" => $b2b->login_id, "amount" => $b2b->amount);
            array_push($key['order'], $item); 
          } 
         }
        $key['data'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $this->reportView('admin/upcoming_cod',$key);
        return $this->masterView('admin/footer');
    }
    
    public function switch() {
        if($this->masterPost('status')=='Processed'){return $this->masterRedirect('admin/remittance/index/all');}
        else if($this->masterPost('status')=='Upcoming'){return $this->masterRedirect('admin/remittance/upcoming_cod');}
        else{ return $this->masterRedirect('admin/remittance/cod_processing');}
    }

 
    public function info($id){
        if (!$this->supportmodel->find('remittance',(int)$id)) return $this->masterRedirect('admin/remittance/index/all');        
       $this->masterView('admin/header',['page_title'=>'COD Remittance']); 
        $key['remittance'] = $this->supportmodel->find('remittance',$id);
        $login_id= $key['remittance']->login_id;
        $waybill= explode(',',$key['remittance']->waybill);
        $key['order'] = [];
              foreach ($waybill as $b2c){
               $condition= "login_id=".$login_id." and status='Delivered' and payment_mode='COD' and topay!='Yes' and ftopay!='Yes' and waybill= '".$b2c."'";  
               $order = $this->supportmodel->search_col('b2c_waybills','waybill,id,status,cod_amount,statusDate',$condition);
               
                $condition1= "login_id=".$login_id." and awb_status='Delivered' and d_mode='CoD' and topay!='Yes' and ftopay!='Yes' and lrnum='".$b2c."'";  
                $order1 = $this->supportmodel->search_col('order_waybills','lrnum,id,awb_status,amount,statusDate',$condition1);
               
               
               if(!empty($order)){
                  $item = array(
			          "waybill" => $order->waybill,
 	            		"id"      => $order->id,
                         "status"  => $order->status,
                        "amount"  => $order->cod_amount,
                          "date"    => date('d-M-Y',strtotime($order->statusDate))
 		          );
               }
               else if(!empty($order1)){  
                    $item = array(
                        "waybill"    => $order1->lrnum,
 		                 "id"    => $order1->id,
                        "status"    => $order1->awb_status,
                        "amount"    => $order1->amount,
                         "date"    => date('d-M-Y',strtotime($order1->statusDate))
 		           );
                
               } 
                else{
                  $item = array(
			          "waybill" => $b2c,
 	            		"id"      => '',
                         "status"  => '',
                        "amount"  => '',
                        "date"  => ''
 		       );
               }
                array_push($key['order'], $item);  

              } 
           
            
            $key['update'] = static function($amount,$id){};
        
         $this->masterView('admin/remittance_info',$key);     
        return $this->masterView('admin/footer');  
    }

     public function remittance_update(){
       $this->masterView('admin/header',['page_title'=>'Remittance & Wallet Update']);
       $this->masterView('admin/remittance_update');
       return $this->masterView('admin/footer');
    }

     public function cod_calc(){
       $this->masterView('admin/header',['page_title'=>'COD CALC For B2B']);
       $this->masterView('admin/cod_calc');
       return $this->masterView('admin/footer');
    }

    
    public function cod_lrs(){ 
        if(!in_array("View Remittance", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'Early COD Lrs']);
        $date2= date('d-m-Y', strtotime('-1 days'));
        $date1 = date('d-m-Y', strtotime('-4 days'));
        $condition = "kyc='1' and cod_plan!='Weekly'";
        $data = $this->supportmodel->select_rows('registration','id','asc' ,$condition);  
        $key['order'] = [];
        foreach ($data as $data){
            $login_id= $data->id; 
            $condition2 = "login_id=".$login_id." and awb_status='Delivered' and d_mode='CoD' and topay!='Yes'  and  STR_TO_DATE(statusDate, '%d-%m-%Y') between  STR_TO_DATE('".$date1."', '%d-%m-%Y') and STR_TO_DATE('".$date2."', '%d-%m-%Y')"; 
            $b2b = $this->supportmodel->select_rows('order_waybills','lrnum,amount,statusDate,ftopay,date,login_id','ASC',$condition2); 
            foreach($b2b as $b2b){
                if($b2b->ftopay=='Yes'){$table='remittance_franchise'; $mode='franchise';}else {$table='remittance'; $mode='COD';}
                $num1 = $this->supportmodel->getRows($table,"waybill like '%".$b2b->lrnum."%'");
                if($num1==0){ 
                    $item = array("date" => date('d M, Y',strtotime($b2b->date)), "waybill" => $b2b->lrnum, "ddate" => date('d M, Y',strtotime($b2b->statusDate)),"login_id" => $b2b->login_id, "mode" => $mode);
                    array_push($key['order'], $item); 
                }
            }
        }
         $key['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,first,last',$id);
           if(!empty($regis)){ $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last;}
           else {$created_by = $id;}
           return  $created_by;
        };        
        $this->masterView('admin/cod_lrs',$key);
        return $this->masterView('admin/footer');
    }
    
     /////-------------------- cod Reconcilliation -----------------///

    
    public function update_amount(){
        $id = $this->masterPost('id'); 
        $amount = $this->masterPost('amount'); 
        $table = 'remittance';
        if (!is_numeric($amount)||(float)$amount<0||!$this->supportmodel->find($table,(int)$id)) return $this->accountFeedback(false,'Invalid amount.','admin/remittance/index/all');
        $this->supportmodel->update($table,array('amount'=>$amount),$id);
        if($table=='remittance'){ return $this->masterRedirect("admin/remittance/info/{$id}");}
        else { return $this->masterRedirect("admin/remittance/fshow/{$id}");}        
    }
    public function remit_report(){
       $export=$this->exportData('index'); if (!$export) return $this->masterRedirect('admin/remittance/index/all');
       ob_start();
       if(!empty(($export['condition']??'1=0'))){ $condition= ($export['condition']??'1=0');}
       else {$condition='1=1';}   
       $table = 'remittance';
       echo '<table class="table table-bordered" id="report">
               <tr>
                  <th>UserId  </th>
                  <th>Company Name  </th> 
                  <th>Remittance No.</th>
                  <th>Settlement Date</th>                 
                  <th>Estimated Amount</th>  
                  <th>Charge Amount</th>  
                  <th>Payable Amount</th>  
                  <th>Transaction Id</th> 
                  <th>Bank Name</th> 
                  <th>Holder Name</th> 
                  <th>Account No</th>  
                  <th>Ifsc</th> 
                  <th>Wallet Balance</th> 
               </tr>'; 
        $key  =   $this->supportmodel->select_rows($table,'login_id,due_date,prefix,rnumber,amount,transaction,charges','DESC',$condition); 
        $j=0; 
        foreach ($key as $key){ $j++;
          $p = $this->supportmodel->find_col('registration','username,company',$key->login_id);
          $bank = $this->supportmodel->search('bank',array('login_id'=>$key->login_id));
          if($bank){
              $name=$bank->holder_name;
              $bname=$bank->bname;
              $acc= $bank->account;
              $ifsc=$bank->ifsc;              
          }else {$name=$bname=$acc=$ifsc='';}
          $wallet = $this->supportmodel->invoice('wallet','amount',array('login_id'=>$key->login_id));
           echo '<tr> 
                    <td>'.$p->username.'</td>
                    <td>'.$p->company.'</td>
                    <td>'.$key->prefix.$key->rnumber.'</b></td>
                    <td>'.date('d-m-Y', strtotime("1 days $key->due_date")).'</b></td>
                    <td>'.round($key->amount,2).'</td> 
                    <td>'.round($key->charges,2).'</td> 
                    <td>'.round($key->amount-$key->charges,2).'</td> 
                    <td>'.$key->transaction.'</td> 
                    <td>'.$bname.'</td> 
                    <td>'.$name.'</td> 
                    <td>"Acc/ '.$acc.'"</td> 
                    <td>'.$ifsc.'</td>  
                    <td>'.round($wallet,2).'</td>  
                 </tr>  ';
        }
         echo '</table>';
       return $this->csvMarkup("remittance");       
    } 
     
      /////-------------------- remittance update -----------------///


    public function update()
    {
        $row=$this->supportmodel->find('remittance',(int)$this->masterPost('id'));
        if (!$row) return $this->accountAjax('Remittance not found.',404);
        return $this->accountAjax('<div class="modal-header"><button class="close" data-dismiss="modal">&times;</button><h4>Update '.esc($row->prefix.$row->rnumber).'</h4></div><div class="modal-body">'.csrf_field().form_hidden('id',$row->id).'<label>Transaction Id</label>'.form_input(['name'=>'transaction','id'=>'transaction','class'=>'form-control','value'=>$row->transaction]).'</div><div class="modal-footer"><button type="submit" id="submit" class="btn btn-primary">Submit</button></div>');
    }
    public function save()
    {
        $id=(int)$this->masterPost('id');$transaction=trim((string)$this->masterPost('transaction'));
        if (!$id||$transaction===''||!$this->supportmodel->find('remittance',$id)) return $this->accountAjax('0',400);
        $ok=$this->supportmodel->update('remittance',['transaction'=>$transaction,'status'=>'Processed','user'=>session()->get('admin_user')->userName,'udate'=>date('Y-m-d H:i:s')],$id);
        return $this->accountAjax($ok?'1':'0');
    }
    private function codCsvRows(): array
    {
        $file=$this->masterCsvUpload();if (!$file) return [];
        $stream=fopen($file->getTempName(),'r');fgetcsv($stream,0,',','"','');
        $rows=[];while(($row=fgetcsv($stream,0,',','"',''))!==false) $rows[]=$row;
        fclose($stream);return $rows;
    }
    public function import_csv(){return $this->importCod(false);}
    public function import_b2b(){return $this->importCod(true);}
    private function importCod(bool $b2b)
    {
        $rows=$this->codCsvRows();$inserted=$updated=$skipped=0;$db=\Config\Database::connect();
        $existing=$this->supportmodel->search_col('remittance','start_date,due_date',['status'=>'Processing']);
        $start=$existing->start_date??date('Y-m-d',strtotime('previous Friday'));
        $due=$existing->due_date??(date('D')==='Fri'?date('Y-m-d',strtotime('previous Thursday')):(date('D')==='Thu'?date('Y-m-d'):date('Y-m-d',strtotime('next Thursday'))));
        foreach($rows as $row){
            $lr=trim((string)($row[0]??''));if ($lr===''){$skipped++;continue;}
            $db->transBegin();
            try {
                $table=$b2b?'order_waybills':'b2c_waybills';$column=$b2b?'lrnum':'waybill';
                $order=$db->query("SELECT * FROM $table WHERE $column=? FOR UPDATE",[$lr])->getRow();
                if (!$order||$order->topay==='Yes'||$order->ftopay==='Yes'||($b2b?($order->d_mode!=='CoD'||$order->awb_status!=='Delivered'):$order->payment_mode!=='COD')||
                    $db->table('remittance')->where('FIND_IN_SET('.$db->escape($lr).',waybill)>0',null,false)->countAllResults()||
                    $db->table('cheque')->where('FIND_IN_SET('.$db->escape($lr).',waybill)>0',null,false)->countAllResults()){$db->transRollback();$skipped++;continue;}
                $amount=(float)($b2b?$order->amount:$order->cod_amount);
                $found=$db->query("SELECT * FROM remittance WHERE login_id=? AND start_date=? AND due_date=? AND status='Processing' FOR UPDATE",[$order->login_id,$start,$due])->getRow();
                if ($found) $this->supportmodel->update('remittance',['amount'=>(float)$found->amount+$amount,'waybill'=>$found->waybill.','.$lr],$found->id);
                else{
                    $last=$db->query('SELECT rnumber FROM remittance ORDER BY id DESC LIMIT 1 FOR UPDATE')->getRow();
                    $this->supportmodel->insert('remittance',['login_id'=>$order->login_id,'start_date'=>$start,'due_date'=>$due,'status'=>'Processing','prefix'=>'TR','rnumber'=>(int)($last->rnumber??0)+1,'amount'=>$amount,'waybill'=>$lr]);
                }
                if (!$db->transStatus()||!$db->transCommit()) throw new \RuntimeException('Import failed.');
                $found?$updated++:$inserted++;
            }catch(\Throwable $e){$db->transRollback();$db->resetTransStatus();$skipped++;}
        }
        return $this->accountFeedback($inserted+$updated>0,"Inserted ($inserted) | Updated ($updated) | Skipped ($skipped)",'admin/remittance/index/all');
    }
    public function save_remit()
    {
        $updated=$skipped=0;
        foreach($this->codCsvRows() as $row){
            $number=trim((string)($row[0]??''));$transaction=trim((string)($row[1]??''));
            if (!preg_match('/^(TFR|TR)(\d+)$/D',$number,$m)||$transaction===''){$skipped++;continue;}
            $table=$m[1]==='TFR'?'remittance_franchise':'remittance';
            $remit=$this->supportmodel->search($table,['rnumber'=>$m[2],'prefix'=>$m[1]]);
            if (!$remit){$skipped++;continue;}
            $ok=$this->supportmodel->update($table,['transaction'=>$transaction,'status'=>'Processed','user'=>session()->get('admin_user')->userName,'udate'=>date('Y-m-d H:i:s')],$remit->id);
            $ok?$updated++:$skipped++;
        }
        return $this->accountFeedback($updated>0,"Updated ($updated) | Skipped ($skipped)",'admin/remittance/remittance_update');
    }
    public function update_cod()
    {
        $data=[];$db=\Config\Database::connect();
        foreach($this->codCsvRows() as $row){
            $lr=trim((string)($row[0]??''));$amount=$row[1]??null;
            if ($lr===''||!is_numeric($amount)||(float)$amount<0) continue;
            $db->transBegin();
            try{
                $order=$db->query("SELECT * FROM order_waybills WHERE lrnum=? AND d_mode='CoD' FOR UPDATE",[$lr])->getRow();
                if (!$order){$db->transRollback();continue;}
                $table=$order->ftopay==='Yes'?'remittance_franchise':'remittance';
                if ($db->table($table)->where('login_id',$order->login_id)->like('waybill',$lr)->countAllResults()){$db->transRollback();continue;}
                $profit=$order->ftopay==='Yes'?round(max(0,(float)$amount-round((float)$order->lastpay)-(float)$order->discount*1.18)):0;
                $cod=round((float)$order->amount);
                if ($cod!=(float)$amount||round((float)$order->profit)!=$profit){
                    $this->supportmodel->update('order_waybills',['amount'=>$amount,'profit'=>$profit,'instruction'=>'COD: '.$cod.' & profit :'.$order->profit],$order->id);
                    $data[]=['lr'=>$lr,'cod_old'=>$cod,'cod_new'=>$amount,'profit_old'=>$order->profit,'profit_new'=>$profit];
                }
                if (!$db->transStatus()||!$db->transCommit()) throw new \RuntimeException('COD update failed.');
            }catch(\Throwable $e){$db->transRollback();$db->resetTransStatus();}
        }
        return $this->accountPage('COD CALC','cod_calc',['order'=>$data]);
    }
    public function report()
    {
        $row=$this->supportmodel->find('remittance',(int)$this->masterPost('id'));
        if (!$row) return $this->accountAjax('Remittance not found.',404);
        $stream=fopen('php://temp','r+');
        $this->accountCsvRow($stream,['Description','Payment Mode','Pincode','City','Status','COD Amount','LR/Waybill','Order Id']);
        foreach(explode(',',$row->waybill) as $lr){
            $lr=trim($lr);
            $order=$this->supportmodel->search('order_waybills',['lrnum'=>$lr,'login_id'=>$row->login_id,'awb_status'=>'Delivered','d_mode'=>'CoD','topay !='=>'Yes','ftopay !='=>'Yes']);
            if ($order){
                $address=$this->supportmodel->find('address',$order->customer_id);
                $this->accountCsvRow($stream,[$order->description,'COD',$address->pincode??'',$address->city??'',$order->awb_status,$order->amount,$lr,$order->order_id]);
            }else{
                $order=$this->supportmodel->search('b2c_waybills',['waybill'=>$lr,'login_id'=>$row->login_id,'status'=>'Delivered','payment_mode'=>'COD','topay !='=>'Yes','ftopay !='=>'Yes']);
                if ($order) $this->accountCsvRow($stream,[$order->products_desc,'COD',$order->pin,$order->city,$order->status,$order->cod_amount,$lr,$order->order_id]);
            }
        }
        return $this->masterCsvResponse($stream,$row->prefix.$row->rnumber.'.csv');
    }

    public function remittance_notification($table)
    {
        if (!in_array($table,['remittance','remittance_franchise'],true)) return $this->masterRedirect('admin/remittance/remittance_update');
        $last=$this->supportmodel->search_col($table,'due_date',['status'=>'Processed']);
        if (!$last) return $this->accountFeedback(false,'No processed remittances.','admin/remittance/remittance_update');
        $sent=$failed=0;
        foreach($this->supportmodel->show_condition($table,'ASC',['due_date'=>$last->due_date,'status'=>'Processed']) as $row){
            if ((float)$row->amount<=0) continue;
            $user=$this->supportmodel->find('registration',$row->login_id);if (!$user){$failed++;continue;}
            $code=$row->prefix.$row->rnumber;
            $body='<p>Dear '.esc($user->first).',</p><p>COD remittance '.esc($code).' has been released.</p><p>Amount: '.esc($row->amount).'<br>Charges: '.esc($row->charges).'<br>Payable: '.esc((float)$row->amount-(float)$row->charges).'<br>Transaction: '.esc($row->transaction).'</p><p><a href="'.site_url('inv/remittance/'.$code).'">Remittance report</a></p>';
            $this->accountMail($user->email,'COD Remittance | '.$user->username.' | '.date('d-M-Y'),$body)?$sent++:$failed++;
        }
        return $this->accountFeedback($sent>0,"Notifications sent ($sent) | Failed ($failed)",'admin/remittance/remittance_update');
    }
}
