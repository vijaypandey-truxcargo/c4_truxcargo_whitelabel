<?php
namespace App\Controllers\Admin;
class AccountsBilling extends AccountsBase
{
    protected function hasMasterPermission(): bool { return in_array("View Billing",session()->get("admin_permission")??[],true); }
    public function ledger($id){
       if(!in_array("View Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/dashboard");}
        $this->masterView('admin/header',['page_title'=>'Billing Ledger']);
        $id=(int)$id;
        $filters=$this->accountListFilters('accounts_ledger_'.$id,0,['title','date','date1','date2']);
        $condition=$condition1='login_id='.$id;
        $db=\Config\Database::connect();
        $title=$filters['title']??'';
        if ($title && $title!=='All') {
            $condition.=' AND title LIKE '.$db->escape('%'.$title.'%');
            $condition1.=' AND title LIKE '.$db->escape('%'.str_replace('TC','DN',$title).'%');
        }
        $condition.=$this->dateCondition($filters,'end_date');
        $condition1.=$this->dateCondition($filters,'date');
        $data=['filters'=>$filters,'wconfig'=>$this->supportmodel->find('config',1)];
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
              
        $this->masterView('admin/ledger',$data);
        return $this->masterView('admin/footer');
    }  
    
}
