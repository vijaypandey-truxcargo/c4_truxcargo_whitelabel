<?php
namespace App\Controllers\Admin;

class AccountsInvoice extends AccountsReportsBase
{

    protected function hasMasterPermission(): bool { $permission=session()->get("admin_permission")??[]; return in_array('View Billing',$permission,true) && (!in_array(service('router')->methodName(),['edit_b2b_invoice_new','update_b2b_invoice_new','delete_b2b_invoice_new','reminder','send_reminder','payment','payment_record','transfer','delete_memo','delete_memob2c','edit_b2c_invoice','update_b2c_invoice'],true)||in_array('Add Billing',$permission,true)); }
    public function b2b($count=0){
        if(!in_array("View Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}

        $filters = array(
            'search' => trim((string)$this->request->getGet('search')),
            'status' => trim((string)$this->request->getGet('status')),
            'live' => trim((string)$this->request->getGet('live')),
            'from_date' => trim((string)$this->request->getGet('from_date')),
            'to_date' => trim((string)$this->request->getGet('to_date'))
        );

        $apply_filters = function() use ($filters){
            $this->db->from('b2b_billing');
            $this->db->join('registration', 'registration.id=b2b_billing.login_id', 'left');
            $this->db->where("b2b_billing.note!='Third Party'");

            if($filters['search'] !== ''){
                $search = $filters['search'];
                $full_invoice_search = $this->db->escape(
                    '%'.$this->db->escape_like_str($search).'%'
                );
                $this->db->group_start();
                $this->db->where(
                    "CONCAT(b2b_billing.title,b2b_billing.invoice_no) LIKE ".$full_invoice_search,
                    NULL,
                    FALSE
                );
                $this->db->or_like('b2b_billing.invoice_no', $search);
                $this->db->or_like('b2b_billing.title', $search);
                $this->db->or_like('b2b_billing.lr', $search);
                $this->db->or_like('registration.code', $search);
                $this->db->or_like('registration.first', $search);
                $this->db->or_like('registration.last', $search);
                $this->db->or_like('registration.email', $search);
                $this->db->group_end();
            }
            if($filters['status'] !== ''){
                $this->db->where('b2b_billing.status', $filters['status']);
            }
            if($filters['live'] !== ''){
                $this->db->where('b2b_billing.live', (int)$filters['live']);
            }
            if($filters['from_date'] !== ''){
                $this->db->where('b2b_billing.created_at >=', $filters['from_date'].' 00:00:00');
            }
            if($filters['to_date'] !== ''){
                $this->db->where('b2b_billing.created_at <=', $filters['to_date'].' 23:59:59');
            }
        };

        $apply_filters();
        $total_rows = $this->db->count_all_results();

        $config = array();
        $config['base_url'] = site_url('admin/invoice/b2b');
        $config['total_rows'] = $total_rows;
        $config['per_page'] = 25;
        $config['uri_segment'] = 4;
        $query_string = http_build_query(array_filter($filters, function($value){ return $value !== ''; }));
        if($query_string !== ''){
            $config['query'] = $filters;
            $config['first_url'] = $config['base_url'].'?'.$query_string;
        }
        $this->masterPagination($config);
        $page = is_numeric($count) ? (int)$count : 0;

        $this->db->select(
            "b2b_billing.*, registration.code AS customer_code,"
            ." registration.first AS customer_first, registration.last AS customer_last,"
            ." registration.email AS customer_email, registration.phone AS customer_phone,"
            ." CASE WHEN TRIM(b2b_billing.lr)='' THEN 0"
            ." ELSE LENGTH(b2b_billing.lr)-LENGTH(REPLACE(b2b_billing.lr, ',', ''))+1"
            ." END AS awb_count",
            FALSE
        );
        $apply_filters();
        $this->db->order_by('b2b_billing.id', 'DESC');
        $this->db->limit($config['per_page'], $page);
        $invoices = $this->db->get()->getResult();

        $this->db->select(
            'COALESCE(SUM(CAST(b2b_billing.amount AS DECIMAL(15,2))),0) AS total_amount,'
            .'COALESCE(SUM(CAST(b2b_billing.paid AS DECIMAL(15,2))),0) AS total_paid,'
            .'COALESCE(SUM(CAST(b2b_billing.unpaid AS DECIMAL(15,2))),0) AS total_unpaid',
            FALSE
        );
        $apply_filters();
        $totals = $this->db->get()->getRow();

        $data = array(
            'invoices' => $invoices,
            'filters' => $filters,
            'totals' => $totals,
            'total_rows' => $total_rows,
            'page_start' => $page,
            'links' => $this->masterLinks()
        );

        $this->masterView('admin/header', array('page_title'=>'B2B Invoices'));
        $this->reportView('admin/invoice/b2b_index',$data);
        return $this->masterView('admin/footer');
    }
    public function edit_b2b_invoice_new($id){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}

        $invoice = $this->supportmodel->find('b2b_billing', (int)$id);
        if(empty($invoice)){
            session()->setFlashdata('error', 'Invoice was not found.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/invoice/b2b');
        }

        $customer = $this->supportmodel->find_col(
            'registration',
            'id,code,first,last,email,phone,gst,address,city,state,pincode',
            $invoice->login_id
        );

        $orders = array();
        $lr_numbers = array_values(array_filter(array_map('trim', explode(',', (string)$invoice->lr))));
        if(!empty($lr_numbers)){
            $this->db->select(
                'order_waybills.id,order_waybills.lrnum,order_waybills.date,'
                .'order_waybills.customer_id,order_waybills.description,order_waybills.qty,'
                .'order_waybills.cweight,order_waybills.freight,order_waybills.fsc,'
                .'order_waybills.gst,order_waybills.lastpay,order_waybills.awb_status,'
                .'order_waybills.d_mode,order_waybills.panel,address.city AS destination'
            );
            $this->db->from('order_waybills');
            $this->db->join('address', 'address.id=order_waybills.customer_id', 'left');
            $this->db->where_in('order_waybills.lrnum', $lr_numbers);
            $this->db->order_by('order_waybills.date', 'ASC');
            $orders = $this->db->get()->getResult();
            foreach($orders as $order){
                $order->invoice_amount = round((float)$order->lastpay, 2);
                if($order->awb_status === 'RTO'){
                    $order->invoice_amount *= 2;
                    if($order->panel === 'Rivigo'){ $order->invoice_amount += 150; }
                }
            }
        }

        $this->masterView('admin/header', array('page_title'=>'Edit B2B Invoice'));
        $this->masterView('admin/invoice/edit_b2b_invoice_new', array(
            'invoice'=>$invoice,
            'customer'=>$customer,
            'orders'=>$orders
        ));
        return $this->masterView('admin/footer');
    }

    public function update_b2b_invoice_new(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}

        $id = (int)$this->masterPost('id');
        $invoice = $this->supportmodel->find('b2b_billing', $id);
        if(empty($invoice)){
            session()->setFlashdata('error', 'Invoice was not found.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/invoice/b2b');
        }

        $post = array(
            'due_date'=>trim((string)$this->masterPost('due_date')),
            'note'=>trim((string)$this->masterPost('note')),
            'add_by'=>session()->get('admin_user')->userName,
            'pdf_file'=>NULL
        );

        if(!$this->supportmodel->update('b2b_billing', $post, $id)){
            session()->setFlashdata('error', 'Invoice update failed.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/invoice/edit_b2b_invoice_new/'.$id);
        }
        $updated_invoice = $this->supportmodel->find('b2b_billing', $id);
        $this->save_b2b_invoice_activity('UPDATE', $invoice, $updated_invoice);
        session()->setFlashdata('error', 'Invoice updated successfully.');
        session()->setFlashdata('error_class', 'alert-success');
        return $this->masterRedirect('admin/invoice_customer/generate_multiple_pdfs?ids='.$id);
    }

    public function delete_b2b_invoice_new(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}

        $id = (int)$this->masterPost('id');
        $invoice = $this->supportmodel->find('b2b_billing', $id);
        if(empty($invoice)){
            session()->setFlashdata('error', 'Invoice was not found.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/invoice/b2b');
        }

        if(!$this->supportmodel->delete('b2b_billing', $id)){
            session()->setFlashdata('error', 'Invoice delete failed.');
            session()->setFlashdata('error_class', 'alert-danger');
            return $this->masterRedirect('admin/invoice/b2b');
        }
        $this->save_b2b_invoice_activity('DELETE', $invoice, NULL);
        session()->setFlashdata('error', 'Invoice deleted successfully.');
        session()->setFlashdata('error_class', 'alert-success');
        return $this->masterRedirect('admin/invoice/b2b');
    }

    private function save_b2b_invoice_activity($action, $old_data = NULL, $new_data = NULL){
        $admin_user = session()->get('admin_user');
        $activity_data = array(
            'user_id' => session()->get('admin_login_id'),
            'user_name' => !empty($admin_user->userName) ? $admin_user->userName : '',
            'module_name' => 'B2B Invoice',
            'action_type' => $action,
            'old_data' => $old_data === NULL ? NULL : json_encode((array)$old_data),
            'new_data' => $new_data === NULL ? NULL : json_encode((array)$new_data),
            'ip_address' => $this->request->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->supportmodel->save_activity_log($activity_data);
    } 

    public function b2b_invoice_info($id) {
        if(!in_array("View Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'B2B Invoice ']);
        $data['invoice'] = $this->supportmodel->find('b2b_billing',$id);
        $data['memo'] = $this->supportmodel->show_condition('b2b_memo_billing','DESC',array('invoice_no'=>$id));
        $data['debit'] = $this->supportmodel->show_condition('debit_note','DESC',array('invoice_no'=>$id,'slab'=>'B2B')); 
        $data['unpaid'] = $this->supportmodel->show_condition('b2b_billing','DESC',array('login_id'=>$data['invoice']->login_id,'status'=>'Unpaid')); 
        
        $data['user'] = function($id){
           $regis = $this->supportmodel->find_col('registration','username,company,address,state,pincode,gst,gstpercentage',$id);
         return  $regis; 
        };
        $data['address'] = function($id){
           $add = $this->supportmodel->find('address',$id);
           return  $add; 
        };
         $data['code'] = function($state){
           $add = $this->supportmodel->search('state_code',"state='".$state."' and scode!=''");
           if(!empty($add)){$code = $add->scode;}else {$code = 'NA';}
           return  $code; 
        };
        $data['previous'] = $this->supportmodel->search_col('b2b_billing','id',array('id<'=>$id)); 
        $data['next'] = $this->supportmodel->search_col('b2b_billing','id',array('id>'=>$id),'ASC'); 
        $this->reportView('admin/b2b_info_pvt',$data);
        return $this->masterView('admin/footer');
    }

    public function b2c_invoice_info($id) {
        if(!in_array("View Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'B2C Invoice ']);
        $data['invoice'] = $this->supportmodel->find('b2c_billing',$id);
        $data['memo'] = $this->supportmodel->show_condition('b2c_memo_billing','DESC',array('invoice_no'=>$id));
        $data['debit'] = $this->supportmodel->show_condition('debit_note','DESC',array('invoice_no'=>$id,'slab'=>'B2C'));
        $data['user'] = function($id){
            $regis = $this->supportmodel->find_col('registration','username,company,address,state,pincode,gst,gstpercentage',$id);
         return  $regis; 
        };
        $data['code'] = function($state){
           $add = $this->supportmodel->search_col('state_code','scode',"state='".$state."' and scode!=''");
           if(!empty($add)){$code = $add->scode;}else {$code = 'NA';}
           return  $code; 
        };
        $data['previous'] = $this->supportmodel->search_col('b2c_billing','id',array('id<'=>$id)); 
        $data['next'] = $this->supportmodel->search_col('b2c_billing','id',array('id>'=>$id),'ASC'); 
        $this->reportView('admin/b2c_info_pvt',$data);
        return $this->masterView('admin/footer');
    }
    public function sale($count=0){
        $this->beginReport('sale',$count);
        if(!in_array("View Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        if($count==='all'){ $count=0; $this->clearFilter('apply');} 
        $this->masterView('admin/header',['page_title'=>'Overall Sales']);
       
        $condition =$condition2= "1=1";  
        $condition1 ="b2b_billing.service not like '%Subscription%'";
        $condition3 ="service like '%Subscription%'";
        $con1="1=1";       
        
        if(!empty($this->filterPost('apply')) || !empty($this->getFilter('apply'))){
            $this->putFilter('apply','apply');
               
            //----- type --------///
             if($this->filterPost('type')!==''){$type = $this->filterPost('type');$this->putFilter('type',$type);}
             else { $type= $this->getFilter('type');} 
             if(is_numeric($type)){ 
                 if($type==3){$type=0; $condition='b2c_billing.status="0"';}
                 $condition1.= " and b2b_billing.live='".$type."'";
                  $condition3.= " and live='".$type."'";
                  
                 if($type==1){$condition='1=1';}else{$condition='status="s"';}
             }
             else { $condition1.= " and b2b_billing.live!='2'";  $condition3.= " and live!='2'";}
            
              //-----login --------///
            if(!empty($this->filterPost('login_id'))){$login_id = $this->filterPost('login_id'); $this->putFilter('login_id',$login_id);}
            else { $login_id= $this->getFilter('login_id');} 
            if(!empty($login_id) && $login_id!='All'){
                $condition.= " and b2c_billing.login_id='".$login_id."'";
                $condition1.= " and b2b_billing.login_id='".$login_id."'";
                $condition2.= " and login_id='".$login_id."'";
                $condition3.= " and login_id='".$login_id."'";
                
                $con1.= " and login_id='".$login_id."'";
            }
           
            //-----status --------///
             if(!empty($this->filterPost('status'))){$status = $this->filterPost('status'); $this->putFilter('status',$status);}
             else { $status= $this->getFilter('status');} 
             if(!empty($status) && $status!='All'){
                 $condition.= " and b2c_billing.status='".$status."'";
                 $condition1.= " and b2b_billing.status='".$status."'";
                 $condition2.= " and status='".$status."'";
                 $condition3.= " and status='".$status."'";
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
                    $condition.= " and b2c_billing.end_date between  '".$order_date1."' and '".$order_date2."'"; 
                    $condition1.= " and b2b_billing.end_date between  '".$order_date1."' and '".$order_date2."'";
                    $condition3.= " and end_date between  '".$order_date1."' and '".$order_date2."'";
                    $condition2.= " and date between  '".$order_date1."' and '".$order_date2."'";
                    $con1.= " and date between  '".$order_date1."' and '".$order_date2."'";
                }
                else { 
                    $condition.= $this->reportDate($date,'b2c_billing.end_date'); 
                    $condition1.= $this->reportDate($date,'b2b_billing.end_date'); 
                    $condition3.= $this->reportDate($date,'end_date'); 
                    $condition2.= $this->reportDate($date,'date');
                    $con1.= $this->reportDate($date,'date');
                }
                if($date!='Custom Range'){  $this->clearFilter('date1'); $this->clearFilter('date2');}
            } 
          }
        else {
            $date='30 Days';
            $this->putFilter('date','30 Days'); 
             $condition.= $this->reportDate($date,'b2c_billing.end_date'); 
                    $condition1.= $this->reportDate($date,'b2b_billing.end_date'); 
                    $condition3.= $this->reportDate($date,'end_date'); 
                    $condition2.= $this->reportDate($date,'date');
                    $con1.= $this->reportDate($date,'date');
           
            $this->clearFilter('status');
            $this->clearFilter('login_id');
            $this->clearFilter('date1'); $this->clearFilter('date2');
         }
        $data['total'] = $this->supportmodel->invoice('b2c_billing','amount',$condition) ;
        $data['unpaid'] = $this->supportmodel->invoice('b2c_billing','unpaid',$condition) ;
        
        $data['btotal'] = $this->supportmodel->invoice('b2b_billing','amount',$condition1);
        $data['bpaid'] = $this->supportmodel->invoice('b2b_billing','paid',$condition1) ;
        $data['bunpaid'] = $this->supportmodel->invoice('b2b_billing','unpaid',$condition1) ;
        
        $data['sub'] = $this->supportmodel->invoice('b2b_billing','amount',$condition3) ;
        $cn =$this->supportmodel->inner_join_sum('b2b_billing','b2b_memo_billing','b2b_memo_billing.amount','b2b_billing.id=b2b_memo_billing.invoice_no',$condition1.' and b2b_memo_billing.method like "%Credit Note%"');
        $cn2= $this->supportmodel->inner_join_sum('b2c_billing','b2c_memo_billing','b2c_memo_billing.amount','b2c_billing.id=b2c_memo_billing.invoice_no',$condition.' and b2c_memo_billing.method like "%Credit Note%"');
        
        $data['cnote'] = $cn ;
        $data['cn_b2c'] = $cn2;
        $data['dn_b2c'] = $this->supportmodel->invoice('debit_note','amount',$condition2." and slab='B2C'");
        $data['dn_b2b'] = $this->supportmodel->invoice('debit_note','amount',$condition2." and slab='B2B'");
       
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username','ASC');  
      
        $wal_user = $this->supportmodel->distinct_rows('wallet','login_id' , 'Asc',$con1);
        $neg=0;
        foreach($wal_user as $wal_user){
            $wal = $this->supportmodel->invoice('wallet','amount',$con1." and login_id='".$wal_user->login_id."'");
            if($wal<0){$neg = $neg + $wal;  }
        }   
        $data['wal_due'] =$neg;
        $this->reportView('admin/sales',$data);
        return $this->masterView('admin/footer');
    }


    public function reminder()
    {
        $id=(int)$this->masterPost('id');$invoice=$this->supportmodel->find('b2b_billing',$id);
        if (!$invoice) return $this->accountAjax('Invoice not found.',404);
        $user=$this->supportmodel->find('registration',$invoice->login_id);
        $message='Dear '.$user->company.', Please submit payment for invoice '.$invoice->title.$invoice->invoice_no.' due on '.$invoice->due_date.'.';
        return $this->accountAjax('<div class="modal-header"><button class="close" data-dismiss="modal">&times;</button><h4>Send a payment reminder</h4></div>'.form_open('admin/invoice/send_reminder').csrf_field().form_hidden('id',$id).'<div class="modal-body"><p>To: '.esc($user->email).'</p><label>Subject</label>'.form_input(['name'=>'subject','value'=>'Reminder from '.$this->wconfig->company,'class'=>'form-control']).'<label>Message</label>'.form_textarea(['name'=>'message','value'=>$message,'class'=>'form-control','rows'=>8]).'</div><div class="modal-footer"><button class="btn btn-primary">Send Now</button></div>'.form_close());
    }
    public function send_reminder()
    {
        $invoice=$this->supportmodel->find('b2b_billing',(int)$this->masterPost('id'));
        if (!$invoice||!preg_match('~^uploads/invoices/[A-Za-z0-9_-]+\.pdf$~D',(string)$invoice->pdf_file)||!is_file(FCPATH.$invoice->pdf_file)) return $this->accountFeedback(false,'Generate the invoice PDF before sending a payment reminder.','admin/invoice/b2b');
        $user=$this->supportmodel->find('registration',$invoice->login_id);
        $sent=$this->accountMail($user->email,(string)$this->masterPost('subject'),nl2br(esc((string)$this->masterPost('message'))),[FCPATH.$invoice->pdf_file]);
        return $this->accountFeedback($sent,$sent?'Reminder sent.':'Reminder email failed.','admin/invoice/b2b');
    }
    
     
   
    
    
    
    

    public function payment(){return $this->recordPayment('b2b');}
    public function payment_record(){return $this->recordPayment('b2c');}
    private function recordPayment(string $service)
    {
        $id=(int)$this->masterPost('id');$amount=$this->masterPost('amount');
        $target='admin/invoice/'.$service.'_invoice_info/'.$id;
        if (!is_numeric($amount)||(float)$amount<=0) return $this->accountFeedback(false,'Invalid amount.',$target);
        $db=\Config\Database::connect();$table=$service.'_billing';$db->transBegin();
        try{
            $invoice=$db->query("SELECT * FROM $table WHERE id=? FOR UPDATE",[$id])->getRow();
            if (!$invoice) throw new \RuntimeException('Invoice not found.');
            $this->supportmodel->insert($service.'_memo_billing',['invoice_no'=>$id,'date'=>$this->masterPost('date'),'amount'=>$amount,'method'=>$this->masterPost('method'),'notes'=>$this->masterPost('notes')]);
            $unpaid=round((float)$invoice->unpaid)-round((float)$amount);
            $this->supportmodel->update($table,['paid'=>(float)$invoice->paid+(float)$amount,'unpaid'=>$unpaid,'status'=>$unpaid<=0?'Paid':'Unpaid'],$id);
            if (!$db->transStatus()||!$db->transCommit()) throw new \RuntimeException('Save failed.');
            return $this->accountFeedback(true,'Successfully Updated.',$target);
        }catch(\Throwable $e){$db->transRollback();$db->resetTransStatus();return $this->accountFeedback(false,'Payment could not be saved.',$target);}
    }

    public function transfer()
    {
        $id=(int)$this->masterPost('id');$amount=$this->masterPost('amount');$method=$this->masterPost('method');$date=$this->masterPost('date');
        $target='admin/invoice/b2b_invoice_info/'.$id;
        if (!is_numeric($amount)||(float)$amount<=0) return $this->accountFeedback(false,'Invalid transfer amount.',$target);
        $db=\Config\Database::connect();$db->transBegin();
        try{
            $invoice=$db->query('SELECT * FROM b2b_billing WHERE id=? FOR UPDATE',[$id])->getRow();
            if (!$invoice||(float)$invoice->paid<(float)$amount) throw new \RuntimeException('Insufficient paid balance.');
            if ($method==='Wallet') {
                $tinv=$this->supportmodel->insert('wallet',['login_id'=>$invoice->login_id,'status'=>'Confirm','transaction'=>$invoice->title.$invoice->invoice_no,'amount'=>$amount,'reason'=>'Credit Against Invoice No. '.$invoice->title.$invoice->invoice_no,'add_by'=>session()->get('admin_user')->userName,'date'=>$date]);
            }else{
                $other=$db->query('SELECT * FROM b2b_billing WHERE id=? FOR UPDATE',[(int)$this->masterPost('tinv')])->getRow();
                if (!$other||$other->id===$invoice->id||$other->login_id!==$invoice->login_id) throw new \RuntimeException('Invalid destination invoice.');
                $tinv=$this->supportmodel->insert('b2b_memo_billing',['invoice_no'=>$other->id,'date'=>$date,'amount'=>$amount,'method'=>'Invoice Transfer','notes'=>'Transfer From Invoice No. '.$invoice->title.$invoice->invoice_no]);
                $unpaid=(float)$other->unpaid-(float)$amount;
                $this->supportmodel->update('b2b_billing',['paid'=>(float)$other->paid+(float)$amount,'unpaid'=>$unpaid,'status'=>$unpaid<=0?'Paid':'Unpaid'],$other->id);
            }
            $unpaid=(float)$invoice->unpaid+(float)$amount;
            $this->supportmodel->update('b2b_billing',['paid'=>(float)$invoice->paid-(float)$amount,'unpaid'=>$unpaid,'status'=>$unpaid<=0?'Paid':'Unpaid'],$id);
            $this->supportmodel->insert('b2b_memo_billing',['invoice_no'=>$id,'date'=>$date,'amount'=>$amount,'method'=>$method,'notes'=>$this->masterPost('notes'),'tinv'=>$tinv]);
            if (!$db->transStatus()||!$db->transCommit()) throw new \RuntimeException('Transfer failed.');
            return $this->accountFeedback(true,'Successfully Updated.',$target);
        }catch(\Throwable $e){$db->transRollback();$db->resetTransStatus();return $this->accountFeedback(false,'Transfer failed.',$target);}
    }

    public function delete_memo(){return $this->removeMemo('b2b');}
    public function delete_memob2c(){return $this->removeMemo('b2c');}
    private function removeMemo(string $service)
    {
        $memo=$this->supportmodel->find($service.'_memo_billing',(int)$this->masterPost('id'));
        if (!$memo) return $this->masterRedirect('admin/invoice/b2b');
        $target='admin/invoice/'.$service.'_invoice_info/'.$memo->invoice_no;
        $db=\Config\Database::connect();$db->transBegin();
        try{
            $invoice=$db->query('SELECT * FROM '.$service.'_billing WHERE id=? FOR UPDATE',[$memo->invoice_no])->getRow();
            if (!$invoice) throw new \RuntimeException('Invoice not found.');
            if (!empty($memo->tinv)) throw new \RuntimeException('Linked transaction requires reversal.');
            $unpaid=(float)$invoice->unpaid+(float)$memo->amount;
            $this->supportmodel->delete($service.'_memo_billing',$memo->id);
            $this->supportmodel->update($service.'_billing',['paid'=>(float)$invoice->paid-(float)$memo->amount,'unpaid'=>$unpaid,'status'=>$unpaid<=0?'Paid':'Unpaid'],$invoice->id);
            if (!$db->transStatus()||!$db->transCommit()) throw new \RuntimeException('Delete failed.');
            return $this->accountFeedback(true,'Successfully Updated.',$target);
        }catch(\Throwable $e){$db->transRollback();$db->resetTransStatus();return $this->accountFeedback(false,'Unable to remove memo.',$target);}
    }
    public function edit_b2c_invoice($id) {
        if(!in_array("View Billing", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'B2C Invoice ']);
        $data['invoice'] = $this->supportmodel->find('b2c_billing',$id); 
        $data['login'] = $this->supportmodel->find_col('registration','username,first,last,state,company,gst,address,pincode',$data['invoice']->login_id);
        $data['detail'] = function($waybill){
            return $this->supportmodel->search_col('b2c_waybills','waybill,date,lastpay,status,topay,ftopay,payment_mode,pin,state,charged_weight,cod_amount,pickup,total',array('waybill'=>$waybill));
        }; 
        $data['pickup'] = function($id){
            $p= $this->supportmodel->find_col('pickup','state,pincode',$id);
            return $p->pincode.','.$p->state;
        }; 
        $data['wallet'] = function($id,$lr){
           $con = "login_id='".$id."' and reason like '%".$lr."%' and reason not like '%Refund For CN of AWB No : ".$lr."%'";
            return $psum = str_replace('-','',$this->supportmodel->wallet($con));
        };
         $data['weight'] = function($lr){
            return $num = $this->supportmodel->getRows('weight_recon',array('awb'=>$lr)); 
        };
        $data['previous'] = $this->supportmodel->search_col('b2c_billing','id',array('id<'=>$id)); 
        $data['next'] = $this->supportmodel->search_col('b2c_billing','id',array('id>'=>$id),'ASC'); 
        $data['state_code'] = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');
        $this->reportView('admin/edit_b2c_billing',$data);
        return $this->masterView('admin/footer');
    }
    
    public function update_b2c_invoice() {
        $invoice_id = $this->masterPost('invoice_id');
        $awb = $this->masterPost('awb');
        $lastpay  = $this->masterPost('lastpay');
        $invoice=$this->supportmodel->find('b2c_billing',(int)$invoice_id);
        if (!$invoice||!is_array($awb)||!is_array($lastpay)||count($awb)!==count($lastpay)) return $this->masterRedirect('admin/billing/outstanding');
        $allowed=array_map('trim',explode(',',(string)$invoice->awb));
        foreach($awb as $i=>$lr) if(!is_string($lr)||!in_array($lr,$allowed,true)||!preg_match('/^[A-Za-z0-9_-]+$/D',$lr)||!is_numeric($lastpay[$i])||(float)$lastpay[$i]<0) return $this->accountFeedback(false,'Invalid shipment data.','admin/invoice/edit_b2c_invoice/'.$invoice_id);
        $size = sizeof($awb);
        $amount=$topay_amt= $paid=0;
        for($i=0;$i<$size;$i++){
            $awbs = $awb[$i];            
            $b2c = $this->supportmodel->search_col('b2c_waybills','topay,ftopay,login_id,status',array('waybill'=>$awbs)); 
            $con  = "login_id='".$b2c->login_id."' and reason like '%".$awbs."%'";
            $sum = $wsum= str_replace('-','',$this->supportmodel->wallet($con)); 
            $num = $this->supportmodel->getRows('wallet',$con); 
           
            if(($b2c->topay=='Yes' || $b2c->ftopay=='Yes') && $b2c->status=='Delivered'){$sum=$lastpay[$i];}
            else if(empty($sum)){$sum=0;}            
            if(empty($wsum)){$wsum=0;}
            
            if(($b2c->topay=='Yes' || $b2c->ftopay=='Yes') && $b2c->status=='Delivered'){
               $topay_amt = $topay_amt + round($lastpay[$i])-$wsum;
            }  
            $total =  $lastpay[$i];  
            
            $amount = $amount + $total;  
            $paid = $paid + round($sum,2); 
            $post['lastpay']=$post['total']=  round($total,2);
            $this->supportmodel->update_condition('b2c_waybills',$post,array('waybill'=>$awbs));
        }
        $invoice = $this->supportmodel->find_col('b2c_billing','id,login_id,invoice_no,title,end_date',$invoice_id);
       
         if($topay_amt>0){
            $num = $this->supportmodel->getRows('topay_amt',array('login_id'=>$invoice->login_id,'inv'=>$invoice->title.$invoice->invoice_no));
            if($num==0){ $this->supportmodel->insert('topay_amt',array('login_id'=>$invoice->login_id,'inv'=>$invoice->title.$invoice->invoice_no,'amount'=>$topay_amt,'date'=>$invoice->end_date)); }
            else { $this->supportmodel->update_condition('topay_amt',array('amount'=>$topay_amt),array('login_id'=>$invoice->login_id,'inv'=>$invoice->title.$invoice->invoice_no,'date'=>$invoice->end_date));}
        }
        
        $reg = $this->supportmodel->find_col('registration','b2c_wallet',$invoice->login_id);
        
        if($reg->b2c_wallet=='Prepaid'){  
           $memo = $this->supportmodel->invoice('b2c_memo_billing','amount',array('invoice_no'=>$invoice->id,'prefix'=>'')); 
          //$memo=0;
            $res = $this->supportmodel->select_rows('b2c_memo_billing','amount,notes','DESC',array('invoice_no'=>$invoice->id,'prefix!='=>'','method'=>'Credit Note'));
            foreach($res  as $res){
                $track = explode(':',$res->notes)[1]; 
                $tnum = $this->supportmodel->getRows('b2c_waybills',"waybill='".$track."' ");
                if($tnum>0){ $memo = $memo + $res->amount;}
               // else { $memo=0;}               
            }
        }
        else {    $memo = $this->supportmodel->invoice('b2c_memo_billing','amount',array('invoice_no'=>$invoice->id)); }
     
         $memo = $this->supportmodel->invoice('b2c_memo_billing','amount',array('invoice_no'=>$invoice->id)); 
        $data['awb']= implode(',', $this->masterPost('awb'));
        $data['amount'] = round($amount);
        $data['paid'] = round($paid)+round($memo); 
        $unpaid = round($amount-$paid-$memo,2); 
        $data['unpaid'] = round($unpaid);
        $data['company'] = $this->masterPost('company');
        $data['address'] = $this->masterPost('address');
        $data['gst'] = $this->masterPost('gst');
        $data['state'] = $this->masterPost('state');
        $data['add_by'] =  session()->get('admin_user')->userName;
        if($unpaid==0 || $unpaid<0 || $unpaid<1){$data['status']='Paid';}else {$data['status']='Unpaid';}
         
        $this->supportmodel->update_condition('b2c_billing',$data,array('id'=>$invoice_id));
        session()->setFlashdata('error','Successfully Updated.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect("admin/invoice/edit_b2c_invoice/{$invoice_id}");  
    }
     
}
