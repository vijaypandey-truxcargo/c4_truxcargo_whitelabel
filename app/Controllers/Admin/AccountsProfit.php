<?php
namespace App\Controllers\Admin;

class AccountsProfit extends AccountsReportsBase
{

    protected function hasMasterPermission(): bool { $permission=session()->get("admin_permission")??[]; return in_array('Profit & Loss',$permission,true); }
    public function index($count=0){
        $this->beginReport('index',$count);  
        if($count==='all'){ $count=0; $this->clearFilter('apply');} 
        $this->masterView('admin/header',['page_title'=>'Profit & Loss']);
         $condition = $con =  $cond2="1=1"; $coni='';
        if(!empty($this->filterPost('apply')) || !empty($this->getFilter('apply'))){  
            $this->putFilter('apply','apply');
            //-----login --------///
            if(!empty($this->filterPost('login_id'))){$login_id = $this->filterPost('login_id'); $this->putFilter('login_id',$login_id);}
            else { $login_id= $this->getFilter('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'"; $con.= " and login_id='".$login_id."'";$coni.= " and login_id='".$login_id."'"; $cond2.= " and login_id='".$login_id."'"; }
                     
            ///----------- month-------///
            if(!empty($this->filterPost('month'))){ $month = $this->filterPost('month'); $this->putFilter('month',$month);}
            else { $month = $this->getFilter('month');}  
            if(!empty($month) && $month != 'All'){$condition.= " and month='".$month."'"; $cond2.= " and month='".$month."'";}
             
            ///----------- panel-------///
            if(!empty($this->filterPost('panel'))){ $panel = $this->filterPost('panel'); $this->putFilter('panel',$panel);}
            else { $panel = $this->getFilter('panel');}  
            if(!empty($panel) && $panel != 'All'){  $condition.= " and panel='".$panel."'";  $con.= " and panel='".$panel."'";}          
        }
        else { 
            $month = date('Y-m',strtotime('-1 months'));           
            $condition= "month='".$month."'";
            $cond2= "month='".$month."'";
            $this->putFilter('month',$month);
            $this->clearFilter('panel');
            $this->clearFilter('lrn');
            $this->clearFilter('login_id');
        }
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        // Booking stores vendor.name in profit.panel; use the same active master.
        $vendors = $this->supportmodel->select_rows('vendor','name','ASC',array('status'=>1));
        $data['partner'] = array();
        $seen = array();
        foreach($vendors as $vendor){
            $name = trim($vendor->name);
            $key = strtolower($name);
            if(!preg_match('/Delhivery|Bluedart|DTDC|Critical Log|Xpressbees/i',$name) || isset($seen[$key])){ continue; }
            $seen[$key] = true;
            $data['partner'][] = (object)array('title'=>$name);
        }
        
        $data['amt'] = (float)$this->supportmodel->invoice('profit','amt',$condition);
        $data['tamt'] = (float)$this->supportmodel->invoice('profit','tamt',$condition);
        
         
        $data['pro'] = function($month,$table,$con){
            $is_b2c = $table === 'profit_b2c';
            $bill=$is_b2c ? 'b2c_billing' : 'b2b_billing';
            $memo=$is_b2c ? 'b2c_memo_billing' : 'b2b_memo_billing';
            $slab=$is_b2c ? 'B2C' : 'B2B';
            $cn= $this->supportmodel->inner_join_sum($memo,$bill,$memo.'.amount',$bill.'.id='.$memo.'.invoice_no',$memo.".method like '%Credit Note%' and ".$memo.".notes like '%Weight Settlement%' and ".$bill.".end_date like '%".$month."%'"); 
            $dn= $this->supportmodel->inner_join_sum('debit_note',$bill,'debit_note.amount',''.$bill.'.id=debit_note.invoice_no',"debit_note.slab='".$slab."' and ".$bill.".end_date like '%".$month."%'"); 
       
            $sale = $this->supportmodel->invoice($table,'tamt',$con." and month='".$month."'");
            $pur = $this->supportmodel->invoice($table,'amt',$con." and month='".$month."'");
           return  round((($sale-$pur-$cn+$dn)/100000),2);
        };
        $data['con'] = $con;
        $data['cond2'] = $cond2;
        
        $b2b_cn= $this->supportmodel->inner_join_sum('b2b_memo_billing','b2b_billing','b2b_memo_billing.amount','b2b_billing.id=b2b_memo_billing.invoice_no',"b2b_memo_billing.method like '%Credit Note%' and b2b_memo_billing.notes like '%Weight Settlement%' and b2b_billing.end_date like '%".$month."%'".str_replace('login_id','b2b_billing.login_id',$coni)); 
        
        $b2b_dn= $this->supportmodel->inner_join_sum('debit_note','b2b_billing','debit_note.amount','b2b_billing.id=debit_note.invoice_no',"debit_note.slab='B2B' and b2b_billing.end_date like '%".$month."%'".str_replace('login_id','b2b_billing.login_id',$coni)); 
        $data['b2b_cn'] = $b2b_cn;
        $data['b2b_dn'] = $b2b_dn;
        $data['b2b_partner']= function($panel,$cond2){
            $condi = $cond2.' and panel='.$this->db->escape($panel);
            $purchase= (float)$this->supportmodel->invoice('profit','amt',$condi);
            $sale = (float)$this->supportmodel->invoice('profit','tamt',$condi);
            return array('sale'=>$sale,'purchase'=>$purchase);
        };
        $this->reportView('admin/profit_loss',$data);
        return $this->masterView('admin/footer');
    }

    public function b2b($count=0){
        $this->beginReport('b2b',$count);  
        if($count==='all'){ $count=0; $this->clearFilter('apply');} 
        $this->masterView('admin/header',['page_title'=>'B2B P&L']);
        $config = array();
        $config["base_url"] = site_url('admin/profit/b2b');   
        if(!empty($this->filterPost('apply')) || !empty($this->getFilter('apply'))){  
            $this->putFilter('apply','apply');
             $condition="1=1"; $coni="";
            //-----login --------///
            if(!empty($this->filterPost('login_id'))){$login_id = $this->filterPost('login_id'); $this->putFilter('login_id',$login_id);}
            else { $login_id= $this->getFilter('login_id');} 
            if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'"; $coni.=" and b2b_billing.login_id='".$login_id."'"; }
            
            ///--------- lr no------------//
            if(!empty($this->filterPost('lrn'))){  $lrn = $this->filterPost('lrn'); $this->putFilter('lrn',$lrn);}
            else { $lrn = $this->getFilter('lrn');}
            if(!empty($lrn)){ 
                $ee= explode(' ',$lrn);
                $lrnum='';
                foreach ($ee as $ee){
                  if(empty($lrnum)){ $lrnum= "'".$ee."'";}
                  else { $lrnum= $lrnum.",'".$ee."'";} 
                }
                $condition.= " and lrnum in (".$lrnum.")";
                $coni.= " and b2b_billing.lr like '%".$lrn."%'";
            }
            else {$this->clearFilter('lrn');}            
            ///----------- month-------///
            if(!empty($this->filterPost('month'))){ $month = $this->filterPost('month'); $this->putFilter('month',$month);}
            else { $month = $this->getFilter('month');}  
            if(!empty($month) && $month != 'All'){$condition.= " and month='".$month."'"; $coni.= " and b2b_billing.end_date like '%".$month."%'";}
             
            ///----------- panel-------///
            if(!empty($this->filterPost('panel'))){ $panel = $this->filterPost('panel'); $this->putFilter('panel',$panel);}
            else { $panel = $this->getFilter('panel');}  
            if(!empty($panel) && $panel != 'All'){  $condition.= " and panel='".$panel."'"; $coni=" AND 1=0";}          
        }
        else { 
            $month = date('Y-m',strtotime('-1 months'));           
            $condition= "month='".$month."'";
            $coni= " and b2b_billing.end_date like '%".$month."%'";
            $this->putFilter('month',$month);
            $this->clearFilter('panel');
            $this->clearFilter('lrn');
            $this->clearFilter('login_id');
        }
       
        $config["total_rows"] = $this->supportmodel->getRows('profit',$condition);
        $config["per_page"] = 20;
        $config["uri_segment"] = 4; 
        $this->masterPagination($config);        
        $page = max(0,(int)$count);	
        $data["count"] = max(0,(int)$count);
        $data["links"] = $this->masterLinks();
        $data['arr'] = $this->supportmodel->show_limit('profit',$config["per_page"], $page,'DESC',$condition);   
       
        $data['weight'] = $this->supportmodel->invoice('profit','weight',$condition);
        $data['tweight'] = $this->supportmodel->invoice('profit','tweight',$condition);
        $data['amt'] = $this->supportmodel->invoice('profit','amt',$condition);
        $data['tamt'] = $this->supportmodel->invoice('profit','tamt',$condition);
        $ord = $this->supportmodel->distinct_rows('profit','login_id','DESC',$condition);  
        $top['weight']= []; 
        $top['profit']= []; 
        $top['loss']= []; 
        foreach($ord as $ord){
           $we = $this->supportmodel->invoice('profit','tweight',$condition." and login_id='".$ord->login_id."'");
           $tamt = $this->supportmodel->invoice('profit','tamt',$condition." and login_id='".$ord->login_id."'");
           $amt = $this->supportmodel->invoice('profit','amt',$condition." and login_id='".$ord->login_id."'");
           $loss = $tamt-$amt;
           if($loss>0){
               array_push($top['profit'], array("login_id" =>$ord->login_id,'amt'=>round($loss,2))); 
           }
           else {$loss1= str_replace('-','',$loss);array_push($top['loss'], array("login_id" =>$ord->login_id,'amt'=>round($loss1,2))); }
           array_push($top['weight'], array("login_id" =>$ord->login_id,'kg'=>round($we,2))); 
        }
        
        ///-------------------ton----------------------///
        $array_size = count($top['weight']);
        for($i = 0; $i < $array_size; $i ++) {
            for($j = 0; $j < $array_size; $j ++) { 
                if($top['weight'][$i]['kg'] <  $top['weight'][$j]['kg']) {
                    $tem = $top['weight'][$i]['kg'];
                    $user1 = $top['weight'][$i]['login_id'];
                    $top['weight'][$i]['kg']=$top['weight'][$j]['kg'];
                    $top['weight'][$i]['login_id']=$top['weight'][$j]['login_id'];
                    $top['weight'][$j]['kg']= $tem;
                    $top['weight'][$j]['login_id']= $user1;
                }
            }
        }
        $size = sizeof($top['weight']);$data['topwt']=[];
        for($i=$size-1;$i>$size-6;$i--){
          if($i<0){break;}
          array_push($data['topwt'], array("login_id" =>$top['weight'][$i]['login_id'],'kg'=>round($top['weight'][$i]['kg'],2))); 
        }
        ///-------------------profit----------------------///
        $array_size = count($top['profit']);
        for($i = 0; $i < $array_size; $i ++) {
            for($j = 0; $j < $array_size; $j ++) { 
                if($top['profit'][$i]['amt'] <  $top['profit'][$j]['amt']) {
                    $tem = $top['profit'][$i]['amt'];
                    $user1 = $top['profit'][$i]['login_id'];
                    $top['profit'][$i]['amt'] = $top['profit'][$j]['amt'];
                    $top['profit'][$i]['login_id'] = $top['profit'][$j]['login_id'];
                    $top['profit'][$j]['amt'] = $tem;
                    $top['profit'][$j]['login_id']= $user1;
                }
            }
        }
        $size = sizeof($top['profit']);$data['profit']=[];
        for($i=$size-1;$i>$size-6;$i--){
          if($i<0){break;}
          array_push($data['profit'], array("login_id" =>$top['profit'][$i]['login_id'],'amt'=>round($top['profit'][$i]['amt'],2))); 
        }
      ///-------------------loss----------------------///
        $array_size = count($top['loss']);
        for($i = 0; $i < $array_size; $i ++) {
            for($j = 0; $j < $array_size; $j ++) { 
                if($top['loss'][$i]['amt'] <  $top['loss'][$j]['amt']) {
                    $tem = $top['loss'][$i]['amt'];
                    $user1 = $top['loss'][$i]['login_id'];
                    $top['loss'][$i]['amt'] = $top['loss'][$j]['amt'];
                    $top['loss'][$i]['login_id'] = $top['loss'][$j]['login_id'];
                    $top['loss'][$j]['amt'] = $tem;
                    $top['loss'][$j]['login_id']= $user1;
                }
            }
        }
        $size = sizeof($top['loss']);$data['loss']=[];
        for($i=$size-1;$i>$size-6;$i--){
          if($i<0){break;}
          array_push($data['loss'], array("login_id" =>$top['loss'][$i]['login_id'],'amt'=>round($top['loss'][$i]['amt'],2))); 
        }
        $data['user'] = function($id){
           $regis1 = $this->supportmodel->select_rows('registration','first,last,username','ASC',array('id'=> $id));
           if($regis1){ $regis =$regis1[0];
           return  $created_by = '<b>'.$regis->username.'</b><br>'.$regis->first.' '.$regis->last; }
           else{ return 'NA';}
        };
        
        $cn= $this->supportmodel->inner_join_sum('b2b_memo_billing','b2b_billing','b2b_memo_billing.amount','b2b_billing.id=b2b_memo_billing.invoice_no',"b2b_memo_billing.method like '%Credit Note%' and b2b_memo_billing.notes like '%Weight Settlement%' ".$coni); 
        $dn= $this->supportmodel->inner_join_sum('debit_note','b2b_billing','debit_note.amount','b2b_billing.id=debit_note.invoice_no',"debit_note.slab='B2B' ".$coni); 
        
        $data['cn'] = $cn;
        $data['dn'] = $dn;
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
        $data['partner'] = $this->supportmodel->select_rows('b2b-partner','title','ASC',' title NOT Like "%Startup%" and title NOT Like "%Small%" and title NOT Like "%Enterprise%"');  
         $data['condition'] = $condition;
        $this->reportView('admin/profit_b2b',$data);
        return $this->masterView('admin/footer');
    }
    public function report_b2b(){
       $export=$this->exportData('b2b'); if (!$export) return $this->masterRedirect('admin/profit/b2b/all');
       
      if(!empty(($export['condition']??'1=0'))){ $condition= ($export['condition']??'1=0');}
      else {$condition='1=1';}   
        $csvData[] =array("User ID", "User Name","Party Name","LR NO.", "Shipping Panel","Shipping Partner","Service Type","Supplier Weight","Panel Weight","Supplier Amount","Panel Amount","Gross Profit","Billing Month");

       $key  =   $this->supportmodel->select_rows('profit','*','DESC',$condition); 
      foreach ($key as $key){
          if(!empty($key->panel)){
        $p = $this->supportmodel->find_col('registration','username,first,last,company',$key->login_id);
        $uname=$p->first.' '.$p->last;
        $gm= $key->tamt-$key->amt;
        $part=explode(' ',$key->panel)[0];
        $csvData[]=array($p->username, $uname, $p->company,$key->lrnum,$key->panel,$part,'B2B', round($key->weight,2),round($key->tweight,2), round($key->amt,2),round($key->tamt,2),round($gm,2),  date('M Y',strtotime($key->month)));
       } 
      }
        $stream=fopen('php://temp','r+'); foreach($csvData as $row) $this->accountCsvRow($stream,$row); return $this->masterCsvResponse($stream,'b2b-profit-loss.csv');    
    }


    public function add(){return $this->accountPage('Import Billing File','import_profit');}
    public function import_list(){return $this->importProfit(false);}
    public function import_b2c(){return $this->importProfit(true);}
    private function importProfit(bool $b2c)
    {
        $month=$this->masterPost('month');$file=$this->masterCsvUpload();
        if (!$file||!is_string($month)||!preg_match('/^\d{4}-\d{2}$/D',$month)) return $this->accountFeedback(false,'Select a month and valid CSV file.','admin/profit/add');
        $handle=fopen($file->getTempName(),'r');fgetcsv($handle,0,',','"','');$failed=[];$inserted=0;
        while(($row=fgetcsv($handle,0,',','"',''))!==false){
            $lr=trim((string)($row[0]??''));$table=$b2c?'profit_b2c':'profit';$column=$b2c?'awb':'lrnum';
            $amount=$row[$b2c?1:2]??null;
            if ($lr===''||!is_numeric($amount)||(!$b2c&&!is_numeric($row[1]??null))){$failed[]=['lr'=>$lr,'reason'=>'Invalid CSV row'];continue;}
            if ($this->supportmodel->getRows($table,[$column=>$lr])){$failed[]=['lr'=>$lr,'reason'=>'Already Inserted'];continue;}
            $order=$this->supportmodel->search($b2c?'b2c_waybills':'order_waybills',[$b2c?'waybill':'lrnum'=>$lr]);
            if (!$order){$failed[]=['lr'=>$lr,'reason'=>'Not exist LR'];continue;}
            $post=[$column=>$lr,'month'=>$month,'amt'=>round((float)$amount,2),'login_id'=>$order->login_id,'panel'=>$b2c?$order->ship_with:$order->panel,'tamt'=>round((float)$order->lastpay,2)];
            if (!$b2c){
                $recon=$this->supportmodel->search('weight_recon',['awb'=>$lr]);
                $post['weight']=$row[1];$post['tweight']=$recon->charged_weight??$order->cweight;
                $post['tamt']=(float)($recon->amount??$order->lastpay)*($order->awb_status==='RTO'?2:1);
            }
            if ($this->supportmodel->insert($table,$post)) $inserted++;else $failed[]=['lr'=>$lr,'reason'=>'Not Inserted'];
        }
        fclose($handle);
        session()->setFlashdata(['error'=>"Listed ($inserted) | Non Listed (".count($failed).")",'error_class'=>'alert-success']);
        return $this->accountPage('Billing List','import_profit',['order'=>$failed]);
    }
}
