<?php include 'Secure.php';
class Invoice extends Secure{
    function __construct() {  parent::__construct(); }
    
    public function b2c($count=0){
       if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
       if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'B2C Invoices ']);
        $config = array();
        $config["base_url"] = base_url()."admin/invoice/b2c";  
          $condition = "1=1";
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
              //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and b2c_billing.login_id='".$login_id."'";}
             ///--------- lr no------------//
             if(!empty($this->input->post('lrn'))){
                 $lrn = $this->input->post('lrn');  
                 $condition.= " and b2c_billing.awb like '%".$lrn."%' ";
              }
               //-----status --------///
             if(!empty($this->input->post('status'))){$status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status= $this->session->userdata('status');} 
             if(!empty($status) && $status=='Paid'){ $condition.= " and b2c_billing.unpaid='0'";}
             else  if(!empty($status) && $status=='Unpaid'){ $condition.= " and b2c_billing.unpaid!='0'";}
               //-----add_by --------///
             if(!empty($this->input->post('add_by'))){$add_by = $this->input->post('add_by'); $this->session->set_userdata('add_by',$add_by);}
             else { $add_by= $this->session->userdata('add_by');} 
             if(!empty($add_by) && $add_by!='All'){
                 if($add_by=='Auto'){ $condition.= " and b2c_billing.add_by='".$add_by."'";}
                 else {  $condition.= " and b2c_billing.add_by!='Auto'";}                 
             }
             ///--------- invoice no------------//
             if(!empty($this->input->post('inv'))){
                  $inv = str_replace('BCI','/',$this->input->post('inv'));
                  $ina = explode('/',$inv);
                  $size = sizeof($ina); 
                  if($size==2){$title='BCI';}else if($size>2) {$title=$ina[0].'/'.$ina[1].'/';} else{$title='';}
                  $inv_no = $ina[$size-1]; 
                  $condition.= " and b2c_billing.invoice_no = '".$inv_no."' and b2c_billing.title like '%".$title."%' ";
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
                     $condition.= " and b2c_billing.end_date between  '".$order_date1."' and '".$order_date2."'";   
                }
                else { $condition.= $this->condition($date,'b2c_billing.end_date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }
         else {
             $condition.= $this->condition('30 Days','b2c_billing.end_date');
              $this->session->set_userdata('date','30 Days'); 
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('add_by');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }
        
        $config["total_rows"] = $this->supportmodel->getRows('b2c_billing',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;      
       
       $this->pagination->initialize($config);        
       $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
       $data["count"] = $count;
       $data["links"] = $this->pagination->create_links();
       $col ='*';
       $data['invoice'] = $this->supportmodel->show_limit_col('b2c_billing',$col,$config["per_page"], $page,'DESC',$condition);   
       $data['user'] = function($id){
         return  $regis = $this->supportmodel->find_col('registration','company,username',$id);
          
       };
        $data['credit'] = function($id){ 
            $con = 'invoice_no="'.$id.'" and method like "%Credit Note%"';
            return  $this->supportmodel->invoice('b2c_memo_billing','amount',$con);            
        };
        $data['debit'] = function($id){ 
            return  $this->supportmodel->invoice('debit_note','amount',array('invoice_no'=>$id,'slab'=>'B2C'));            
        };
        $data['tax'] = function($id){ 
            $con = 'invoice_no="'.$id.'" and method like "%TDS%"';
            return  $this->supportmodel->invoice('b2c_memo_billing','amount',$con);            
        };
       $inv  = $this->supportmodel->select_rows('b2c_billing','id,','DESC',$condition);
       
       $cn = $this->supportmodel->inner_join_sum('b2c_billing','b2c_memo_billing','b2c_memo_billing.amount','b2c_billing.id=b2c_memo_billing.invoice_no',$condition.' and b2c_memo_billing.method like "%Credit Note%"');
       $tds = $this->supportmodel->inner_join_sum('b2c_billing','b2c_memo_billing','b2c_memo_billing.amount','b2c_billing.id=b2c_memo_billing.invoice_no',$condition.' and b2c_memo_billing.method like "%TDS%"');
       $dn = $this->supportmodel->inner_join_sum('b2c_billing','debit_note','debit_note.amount','b2c_billing.id=debit_note.invoice_no',$condition.' and debit_note.slab="B2C"');
       
       $data['cnote'] = $cn; 
       $data['tds'] = $tds; 
       $data['dnote'] = $dn; 
       $data['total'] = $this->supportmodel->invoice('b2c_billing','amount',$condition);
       $data['unpaid'] = $this->supportmodel->invoice('b2c_billing','unpaid',$condition);
        
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username,company','ASC');  
        $data['condition']= $condition;
        $this->load->view('admin/b2c_invoice_pvt',$data);
        $this->load->view('admin/footer');
    }  
    
    public function b2c_invoice_info($id) {
        if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'B2C Invoice ']);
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
        $this->load->view('admin/b2c_info_pvt',$data);
        $this->load->view('admin/footer');
    }
    
    public function edit_b2c_invoice($id) {
        if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'B2C Invoice ']);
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
        $this->load->view('admin/edit_b2c_billing',$data);
        $this->load->view('admin/footer');
    }
    
    public function update_b2c_invoice() {
        $invoice_id = $this->input->post('invoice_id');
        $awb = $this->input->post('awb');
        $lastpay  = $this->input->post('lastpay');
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
           $memo = $this->supportmodel->sum('b2c_memo_billing',array('invoice_no'=>$invoice->id,'prefix'=>'')); 
          //$memo=0;
            $res = $this->supportmodel->select_rows('b2c_memo_billing','amount,notes','DESC',array('invoice_no'=>$invoice->id,'prefix!='=>'','method'=>'Credit Note'));
            foreach($res  as $res){
                $track = explode(':',$res->notes)[1]; 
                $tnum = $this->supportmodel->getRows('b2c_waybills',"waybill='".$track."' ");
                if($tnum>0){ $memo = $memo + $res->amount;}
               // else { $memo=0;}               
            }
        }
        else {    $memo = $this->supportmodel->sum('b2c_memo_billing',array('invoice_no'=>$invoice->id)); }
     
         $memo = $this->supportmodel->sum('b2c_memo_billing',array('invoice_no'=>$invoice->id)); 
        $data['awb']= implode(',', $this->input->post('awb'));
        $data['amount'] = round($amount);
        $data['paid'] = round($paid)+round($memo); 
        $unpaid = round($amount-$paid-$memo,2); 
        $data['unpaid'] = round($unpaid);
        $data['company'] = $this->input->post('company');
        $data['address'] = $this->input->post('address');
        $data['gst'] = $this->input->post('gst');
        $data['state'] = $this->input->post('state');
        $data['add_by'] =  $this->session->userdata('admin_user')->userName;
        if($unpaid==0 || $unpaid<0 || $unpaid<1){$data['status']='Paid';}else {$data['status']='Unpaid';}
         
        $this->supportmodel->update_condition('b2c_billing',$data,array('id'=>$invoice_id));
        $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect("admin/invoice/edit_b2c_invoice/{$invoice_id}");  
    }
     
    public function payment_record(){
        $id = $this->input->post('id');
        $post['invoice_no'] = $id;
        $post['date'] = $this->input->post('date');
        $post['amount'] = $this->input->post('amount');
        $post['method'] = $this->input->post('method');
        $post['notes'] = $this->input->post('notes');
        $this->supportmodel->insert('b2c_memo_billing',$post);
        
        $invoice = $this->supportmodel->find('b2c_billing',$id);
        $data['paid'] = $invoice->paid + $post['amount'];
        $data['unpaid'] = round($invoice->unpaid) - round($post['amount']);
        if($data['unpaid']==0){$data['status']='Paid';}
        $this->supportmodel->update('b2c_billing',$data,$id);
         $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect("admin/invoice/b2c_invoice_info/{$id}");  
    }
    
    public function delete_memob2c(){
        $id = $this->input->post('id');
        $memo = $this->supportmodel->find('b2c_memo_billing',$id); 
        $invoice_no = $memo->invoice_no;
        $amount = $memo->amount; 
        $this->supportmodel->delete('b2c_memo_billing',$id); 
         
        $invoice = $this->supportmodel->search('b2c_billing',array('id'=>$invoice_no));
        $data['paid'] = $invoice->paid - $amount;
        $data['unpaid'] = $invoice->unpaid + $amount;
        
        if($data['unpaid']==0 || $data['unpaid']<0){$data['status']='Paid';} else{$data['status']='Unpaid';}
        $this->supportmodel->update('b2c_billing',$data,$invoice->id);
        
         $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect("admin/invoice/b2c_invoice_info/{$invoice->id}");  
    }
     
    ///----------------- b2b billing------------------//
    public function b2b($count=0){
        if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}

        $filters = array(
            'search' => trim((string)$this->input->get('search')),
            'status' => trim((string)$this->input->get('status')),
            'live' => trim((string)$this->input->get('live')),
            'from_date' => trim((string)$this->input->get('from_date')),
            'to_date' => trim((string)$this->input->get('to_date'))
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
        $config['base_url'] = base_url('admin/invoice/b2b');
        $config['total_rows'] = $total_rows;
        $config['per_page'] = 25;
        $config['uri_segment'] = 4;
        $query_string = http_build_query(array_filter($filters, function($value){ return $value !== ''; }));
        if($query_string !== ''){
            $config['suffix'] = '?'.$query_string;
            $config['first_url'] = $config['base_url'].'?'.$query_string;
        }
        $this->pagination->initialize($config);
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
        $invoices = $this->db->get()->result();

        $this->db->select(
            'COALESCE(SUM(CAST(b2b_billing.amount AS DECIMAL(15,2))),0) AS total_amount,'
            .'COALESCE(SUM(CAST(b2b_billing.paid AS DECIMAL(15,2))),0) AS total_paid,'
            .'COALESCE(SUM(CAST(b2b_billing.unpaid AS DECIMAL(15,2))),0) AS total_unpaid',
            FALSE
        );
        $apply_filters();
        $totals = $this->db->get()->row();

        $data = array(
            'invoices' => $invoices,
            'filters' => $filters,
            'totals' => $totals,
            'total_rows' => $total_rows,
            'page_start' => $page,
            'links' => $this->pagination->create_links()
        );

        $this->load->view('admin/header', array('page_title'=>'B2B Invoices'));
        $this->load->view('admin/invoice/b2b_index', $data);
        $this->load->view('admin/footer');
    }

    public function edit_b2b_invoice_new($id){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}

        $invoice = $this->supportmodel->find('b2b_billing', (int)$id);
        if(empty($invoice)){
            $this->session->set_flashdata('error', 'Invoice was not found.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/invoice/b2b');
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
            $orders = $this->db->get()->result();
            foreach($orders as $order){
                $order->invoice_amount = round((float)$order->lastpay, 2);
                if($order->awb_status === 'RTO'){
                    $order->invoice_amount *= 2;
                    if($order->panel === 'Rivigo'){ $order->invoice_amount += 150; }
                }
            }
        }

        $this->load->view('admin/header', array('page_title'=>'Edit B2B Invoice'));
        $this->load->view('admin/invoice/edit_b2b_invoice_new', array(
            'invoice'=>$invoice,
            'customer'=>$customer,
            'orders'=>$orders
        ));
        $this->load->view('admin/footer');
    }

    public function update_b2b_invoice_new(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}

        $id = (int)$this->input->post('id');
        $invoice = $this->supportmodel->find('b2b_billing', $id);
        if(empty($invoice)){
            $this->session->set_flashdata('error', 'Invoice was not found.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/invoice/b2b');
        }

        $post = array(
            'due_date'=>trim((string)$this->input->post('due_date')),
            'note'=>trim((string)$this->input->post('note')),
            'add_by'=>$this->session->userdata('admin_user')->userName,
            'pdf_file'=>NULL
        );

        if(!$this->supportmodel->update('b2b_billing', $post, $id)){
            $this->session->set_flashdata('error', 'Invoice update failed.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/invoice/edit_b2b_invoice_new/'.$id);
        }
        $updated_invoice = $this->supportmodel->find('b2b_billing', $id);
        $this->save_b2b_invoice_activity('UPDATE', $invoice, $updated_invoice);
        $this->session->set_flashdata('error', 'Invoice updated successfully.');
        $this->session->set_flashdata('error_class', 'alert-success');
        return redirect('admin/invoice_customer/generate_multiple_pdfs?ids='.$id);
    }

    public function delete_b2b_invoice_new(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}

        $id = (int)$this->input->post('id');
        $invoice = $this->supportmodel->find('b2b_billing', $id);
        if(empty($invoice)){
            $this->session->set_flashdata('error', 'Invoice was not found.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/invoice/b2b');
        }

        if(!$this->supportmodel->delete('b2b_billing', $id)){
            $this->session->set_flashdata('error', 'Invoice delete failed.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('admin/invoice/b2b');
        }
        $this->save_b2b_invoice_activity('DELETE', $invoice, NULL);
        $this->session->set_flashdata('error', 'Invoice deleted successfully.');
        $this->session->set_flashdata('error_class', 'alert-success');
        return redirect('admin/invoice/b2b');
    }

    private function save_b2b_invoice_activity($action, $old_data = NULL, $new_data = NULL){
        $admin_user = $this->session->userdata('admin_user');
        $activity_data = array(
            'user_id' => $this->session->userdata('user_id'),
            'user_name' => !empty($admin_user->userName) ? $admin_user->userName : '',
            'module_name' => 'B2B Invoice',
            'action_type' => $action,
            'old_data' => $old_data === NULL ? NULL : json_encode((array)$old_data),
            'new_data' => $new_data === NULL ? NULL : json_encode((array)$new_data),
            'ip_address' => $this->input->ip_address(),
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->supportmodel->save_activity_log($activity_data);
    } 

    /*
     * Legacy B2B listing retained for reference while the new b2b() index is
     * in use. It is no longer mapped to /admin/invoice/b2b.
     */
    public function b2b_legacy($count=0){
        if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'B2B Billing ']); 
        $config = array();
        $config["base_url"] = base_url()."admin/invoice/b2b";  
        $condition = "b2b_billing.note!='Third Party'";
        if(is_array($this->session->userdata('status'))){$this->session->set_userdata('status','All');}
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');             
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and b2b_billing.login_id='".$login_id."'";}
             
             //-----status --------///
             if(!empty($this->input->post('status'))){$status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status= $this->session->userdata('status');} 
             if(!empty($status) && $status!='All'){$condition.= " and b2b_billing.status='".$status."'";}
             
             //-----add_by --------///
             if(!empty($this->input->post('add_by'))){$add_by = $this->input->post('add_by'); $this->session->set_userdata('add_by',$add_by);}
             else { $add_by= $this->session->userdata('add_by');} 
             if(!empty($add_by) && $add_by!='All'){
                 if($add_by=='Auto'){ $condition.= " and b2b_billing.add_by='".$add_by."'";}
                 else {  $condition.= " and b2b_billing.add_by!='Auto'";}                 
             }             
             ///--------- lr no------------//
             if(!empty($this->input->post('lrn'))){
                 $lrn = $this->input->post('lrn');  
                 $condition.= " and b2b_billing.lr like '%".$lrn."%' ";
              } 
               ///--------- invoice no------------//
             if(!empty($this->input->post('inv'))){  
                  $inv = str_replace('BBI','/',$this->input->post('inv'));
                  $ina = explode('/',$inv);
                  $size = sizeof($ina);
                 if($size==1){$title='';} else if($size==2){$title='BBI';}else {$title=$ina[0].'/'.$ina[1].'/';}
                  $inv_no = $ina[$size-1];
                  $condition.= " and b2b_billing.invoice_no = '".$inv_no."' and b2b_billing.title like '%".$title."%' ";
              }
             //----- type --------///
             if(!empty($this->input->post('type'))){$type = $this->input->post('type');$this->session->set_userdata('type',$type);}
             else { $type= $this->session->userdata('type');} 
             if(is_numeric($type)){ if($type==3){$type=0;} $condition.= " and b2b_billing.live='".$type."'";}
             else if($type=='All') { $condition.= " and b2b_billing.live!=''";}
             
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
                     $condition.= " and b2b_billing.end_date between  '".$order_date1."' and '".$order_date2."'";   
                }
                else { $condition.= $this->condition($date,'b2b_billing.end_date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }
         else {
             $condition.= $this->condition('30 Days','b2b_billing.end_date');
              $this->session->set_userdata('date','30 Days'); 
              $this->session->unset_userdata('add_by');
              $this->session->unset_userdata('status');
              $this->session->unset_userdata('type');
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }
         
        $config["total_rows"] = $this->supportmodel->getRows('b2b_billing',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;      
       
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['invoice'] = $this->supportmodel->show_limit_col1('b2b_billing','*',$config["per_page"], $page,'DESC','id',$condition);  
        $data['user'] = function($id){
          return $this->supportmodel->find_col('registration','username,company,wallet',$id);
        };
        
        $data['total'] = $this->supportmodel->invoice('b2b_billing','amount',$condition);
        $data['paid'] = $this->supportmodel->invoice('b2b_billing','paid',$condition);
        $data['unpaid'] = $this->supportmodel->invoice('b2b_billing','unpaid',$condition);
        $data['credit'] = function($id){ 
            return  $this->supportmodel->invoice('b2b_memo_billing','amount','invoice_no="'.$id.'" and method like "%Credit Note%"');            
        };
        $data['debit'] = function($id){ 
            return  $this->supportmodel->invoice('debit_note','amount',array('invoice_no'=>$id,'slab'=>'B2B'));            
        };
        $data['tax'] = function($id){ 
            $con = 'invoice_no="'.$id.'" and method like "%TDS%"';
            return  $this->supportmodel->invoice('b2b_memo_billing','amount',$con);            
        };
        $inv  = $this->supportmodel->show_condition('b2b_billing','DESC',$condition);
       
        $cn =$this->supportmodel->inner_join_sum('b2b_billing','b2b_memo_billing','b2b_memo_billing.amount','b2b_billing.id=b2b_memo_billing.invoice_no',$condition.' and b2b_memo_billing.method like "%Credit Note%"');
        $dn =$this->supportmodel->inner_join_sum('b2b_billing','debit_note','debit_note.amount','b2b_billing.id=debit_note.invoice_no',$condition.' and debit_note.slab="B2B"');
        $tds =$this->supportmodel->inner_join_sum('b2b_billing','b2b_memo_billing','b2b_memo_billing.amount','b2b_billing.id=b2b_memo_billing.invoice_no',$condition.' and b2b_memo_billing.method like "%TDS%"');
        
        $data['cnote'] = $cn;
        $data['dnote'] = $dn;
        $data['tds'] = $tds; 
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username,company','ASC');  
        $data['condition']= $condition;
        $this->load->view('admin/b2b_billing',$data);
        $this->load->view('admin/footer');
    } 
    
    public function third_party($count=0){
        if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'Third Party Billing ']);
        $config = array();
        $config["base_url"] = base_url()."admin/invoice/third_party";  
        $condition = "b2b_billing.note='Third Party'";
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');             
             //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and b2b_billing.login_id='".$login_id."'";}
             
             //-----status --------///
             if(!empty($this->input->post('status'))){$status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status= $this->session->userdata('status');} 
             if(!empty($status) && $status!='All'){$condition.= " and b2b_billing.status='".$status."'";}
              //-----add_by --------///
             if(!empty($this->input->post('add_by'))){$add_by = $this->input->post('add_by'); $this->session->set_userdata('add_by',$add_by);}
             else { $add_by= $this->session->userdata('add_by');} 
             if(!empty($add_by) && $add_by!='All'){
                 if($add_by=='Auto'){ $condition.= " and b2b_billing.add_by='".$add_by."'";}
                 else {  $condition.= " and b2b_billing.add_by!='Auto'";}                 
             }
             ///--------- lr no------------//
             if(!empty($this->input->post('lrn'))){
                 $lrn = $this->input->post('lrn');  
                 $condition.= " and b2b_billing.lr like '%".$lrn."%' ";
              } 
               ///--------- invoice no------------//
             if(!empty($this->input->post('inv'))){  
                  $inv = str_replace('BBI','/',$this->input->post('inv'));
                  $ina = explode('/',$inv);
                  $size = sizeof($ina);
                 if($size==1){$title='';} else if($size==2){$title='BBI';}else {$title=$ina[0].'/'.$ina[1].'/';}
                  $inv_no = $ina[$size-1];
                  $condition.= " and b2b_billing.invoice_no ='".$inv_no."' and b2b_billing.title like '%".$title."%' ";
              } 
               
             //----- type --------///
             if(!empty($this->input->post('type'))){$type = $this->input->post('type');$this->session->set_userdata('type',$type);}
             else { $type= $this->session->userdata('type');} 
             if(is_numeric($type)){ if($type==3){$type=0;} $condition.= " and b2b_billing.live='".$type."'";}  
              else if($type=='All') { $condition.= " and b2b_billing.live!=''";}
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
                     $condition.= " and b2b_billing.end_date between  '".$order_date1."' and '".$order_date2."'";   
                }
                else { $condition.= $this->condition($date,'b2b_billing.end_date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }
         else {
              $this->session->set_userdata('date','30 Days'); 
              $condition.= $this->condition('30 Days','b2b_billing.end_date');
              $this->session->unset_userdata('add_by');
              $this->session->unset_userdata('status');
              $this->session->unset_userdata('type');
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
          }
        $config["total_rows"] = $this->supportmodel->getRows('b2b_billing',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;      
       
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['invoice'] = $this->supportmodel->show_limit_col1('b2b_billing','*',$config["per_page"], $page,'DESC','id',$condition);  
        $data['user'] = function($id){
          return $this->supportmodel->find_col('registration','username,company,wallet',$id);
        };
        
        $data['total'] = $this->supportmodel->invoice('b2b_billing','amount',$condition);
        $data['paid'] = $this->supportmodel->invoice('b2b_billing','paid',$condition);
        $data['unpaid'] = $this->supportmodel->invoice('b2b_billing','unpaid',$condition);
        $data['credit'] = function($id){ 
            $con = 'invoice_no="'.$id.'" and method like "%Credit Note%"';
            return  $this->supportmodel->invoice('b2b_memo_billing','amount',$con);            
        };
        $data['debit'] = function($id){ 
            return  $this->supportmodel->invoice('debit_note','amount',array('invoice_no'=>$id,'slab'=>'B2B'));            
        };
        $data['tax'] = function($id){ 
            $con = 'invoice_no="'.$id.'" and method like "%TDS%"';
            return  $this->supportmodel->invoice('b2b_memo_billing','amount',$con);            
        };
        $cn =$this->supportmodel->inner_join_sum('b2b_billing','b2b_memo_billing','b2b_memo_billing.amount','b2b_billing.id=b2b_memo_billing.invoice_no',$condition.' and b2b_memo_billing.method like "%Credit Note%"');
        $dn =$this->supportmodel->inner_join_sum('b2b_billing','debit_note','debit_note.amount','b2b_billing.id=debit_note.invoice_no',$condition.' and debit_note.slab="B2B"');
        $tds =$this->supportmodel->inner_join_sum('b2b_billing','b2b_memo_billing','b2b_memo_billing.amount','b2b_billing.id=b2b_memo_billing.invoice_no',$condition.' and b2b_memo_billing.method like "%TDS%"');
        
        $data['cnote'] = $cn;
        $data['dnote'] = $dn;
        $data['tds'] = $tds; 
       
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username,company','ASC');  
        $data['condition']= $condition;
        $this->load->view('admin/third_party',$data);
        $this->load->view('admin/footer');
    } 
    
    public function b2b_invoice_info($id) {
        if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'B2B Invoice ']);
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
        $this->load->view('admin/b2b_info_pvt',$data);
        $this->load->view('admin/footer');
    }
    
    public function payment(){
        $id = $this->input->post('id');
        $post['invoice_no'] = $id;
        $post['date'] = $this->input->post('date');
        $post['amount'] = $this->input->post('amount');
        $post['method'] = $this->input->post('method');
        $post['notes'] = $this->input->post('notes');
        $this->supportmodel->insert('b2b_memo_billing',$post);
        
        $invoice = $this->supportmodel->find('b2b_billing',$id);
        $data['paid'] = $invoice->paid + $post['amount'];
        $data['unpaid'] = round($invoice->unpaid) - round($post['amount']);
        if($data['unpaid']==0){$data['status']='Paid';}
        $this->supportmodel->update('b2b_billing',$data,$id);
         $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect("admin/invoice/b2b_invoice_info/{$id}");  
    }
   
    public function transfer(){
        $id = $this->input->post('id');
        $invoice = $this->supportmodel->find('b2b_billing',$id);
        $post['invoice_no'] = $id;
        $post['date'] = $this->input->post('date');
        $post['amount'] = $this->input->post('amount');
        $post['method'] = $this->input->post('method');
        $post['notes'] = $this->input->post('notes');
        $data['paid'] = $invoice->paid -  $post['amount'];
        $data['unpaid'] = $invoice->unpaid + $post['amount'];
        if($data['unpaid']<=0){$data['status']='Paid';} 
        $this->supportmodel->update('b2b_billing',$data,$id);
        
        if($post['method']=='Wallet'){
             $wal['login_id'] = $invoice->login_id;
             $wal['status'] = 'Confirm'; 
             $wal['transaction'] = $invoice->title.$invoice->invoice_no; 
             $wal['amount'] = $post['amount'];
             $wal['reason'] = 'Credit Against Invoice No. '.$wal['transaction'];
             $wal['add_by'] =  $this->session->userdata('admin_user')->userName;
             $wal['date'] = $this->input->post('date');
            $current= $this->supportmodel->insert('wallet',$wal);
        }
        else {
            $inv = $this->input->post('tinv');            
            $find = $this->supportmodel->find('b2b_billing',$inv);
            $post1['invoice_no'] = $find->id; 
            $post1['date'] = $this->input->post('date');
            $post1['amount'] = $this->input->post('amount');
            $post1['method'] = 'Invoice Transfer';
            $post1['notes'] =  'Transfer From Invoice No. '.$invoice->title.$invoice->invoice_no;
            $current = $this->supportmodel->insert('b2b_memo_billing',$post1);
        
            $data1['paid'] = $find->paid +  $post['amount'];
            $data1['unpaid'] = $find->unpaid - $post['amount'];
            if($data1['unpaid']<=0){$data1['status']='Paid';} else {$data1['status']='Unpaid';}
            $this->supportmodel->update('b2b_billing',$data1,$find->id);
        }         
        $post['tinv']= $current;
        $this->supportmodel->insert('b2b_memo_billing',$post);
        $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect("admin/invoice/b2b_invoice_info/{$id}");  
    }
    
    public function edit_invoice($id) {
        if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'B2B Invoice ']);
        $data['invoice'] = $this->supportmodel->find('b2b_billing',$id); 
        $data['login'] = $this->supportmodel->find_col('registration','username,company,,wallet,address,pincode,state,gst,gstpercentage',$data['invoice']->login_id);
        if(!empty($data['invoice']->lr)){          
          $data['detail'] = function($lr){
            return $this->supportmodel->search_col('order_waybills','n_value,pickup,customer_id,rate,cweight,freight,fsc,cod,rov,docket,fm,abc,green,lm,discount,insurance,oda,topay,handling,gst,lastpay,awb_status,amount,ftopay,d_mode',array('lrnum'=>$lr));
          }; 
          $data['wallet'] = function($id,$lr){
           $con = "login_id='".$id."' and reason like '%".$lr."%'";
            return $psum = str_replace('-','',$this->supportmodel->wallet($con));
          };
          $data['pickup'] = function($id){
            $p= $this->supportmodel->find_col('pickup','state,pincode',$id);
            return $p->pincode.', '.$p->state;
          };
          $data['address'] = function($id,$type=0){
            $p= $this->supportmodel->find('address',$id);
            if($type==0){if($p){return $p->pincode.', '.$p->state;} else {return $id;}} else { return $p;}
          };
          $data['previous'] = $this->supportmodel->search_col('b2b_billing','id',array('id<'=>$id)); 
          $data['next'] = $this->supportmodel->search_col('b2b_billing','id',array('id>'=>$id),'ASC'); 
          $data['state_code'] = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');
          $this->load->view('admin/edit_invoice_pvt',$data);
        }
        else {
            $data['customer'] = $this->supportmodel->select_rows('registration','id,username,first,last','ASC');
            $this->load->view('admin/edit_service_pvt',$data); 
        }
        $this->load->view('admin/footer');
    }
    
    public function update_invoice() {
        $invoice_id = $this->input->post('invoice_id');
        $lr = $this->input->post('lr'); 
        $rate = $this->input->post('rate');
        $cweight = $this->input->post('cweight');
        $freight = $this->input->post('freight');
        $fsc = $this->input->post('fsc');
        $rov = $this->input->post('rov');
        $docket = $this->input->post('docket');
        $cod = $this->input->post('cod');
        $oda = $this->input->post('oda');
        $handling = $this->input->post('handling');
        $fm = $this->input->post('fm');
        $abc = $this->input->post('abc');
        $green = $this->input->post('green');
        $lm = $this->input->post('lm');
        $discount = $this->input->post('discount');
        $lastpay  = $this->input->post('lastpay');
        
        $size = sizeof($lr);
        $amount=$paid=$unpaid=$t=$topay_amt=0;
        for($i=0;$i<$size;$i++){
            $lrnum = $lr[$i];
            $post['rate'] = $rate[$i];
            $post['cweight'] = $cweight[$i];
            $post['freight'] = $freight[$i];
            $post['fsc'] = $fsc[$i];
            $post['rov'] = $rov[$i];
            $post['docket'] = $docket[$i];
            $post['cod'] = $cod[$i];
            $post['oda'] = $oda[$i];
            $post['handling'] = $handling[$i];
            $post['fm'] = $fm[$i];
            $post['abc'] = $abc[$i];
            $post['green'] = $green[$i];
            $post['lm'] = $lm[$i];
            $post['discount'] = $discount[$i];
            $post['lastpay'] = $lastpay[$i];
            $order = $this->supportmodel->search_col('order_waybills','panel,awb_status,topay,ftopay,login_id,profit,amount',array('lrnum'=>$lrnum));
            
            if($order->awb_status=='Delivered'){$sum = round($post['lastpay'],2);}
            else if($order->awb_status=='RTO'){$sum = 2*round($post['lastpay'],2);if($order->panel=='Rivigo'){$sum = $sum+150;}} 
            else {$sum = round($post['lastpay'],2);}
            
            $amount = $amount + round($sum);
            
            $con = "login_id='".$order->login_id."' and reason like '%".$lrnum."%'";
            $psum = $wsum = str_replace('-','',$this->supportmodel->wallet($con));
            if(empty($psum)){$psum=$wsum=0;}
         
           //----------for topay receive------------//
            if(($order->topay=='Yes' || $order->ftopay=='Yes') && $order->awb_status=='Delivered'){
                 if(round($post['lastpay'])>round($order->amount)){
                    if(empty($order->profit)){$profit=0; }
                    else {$profit=$order->profit;}
                    $psum= round($order->amount) + $wsum - $profit;  
                    if($psum>round($post['lastpay'],2)){$psum=round($post['lastpay'],2);}
                 }
                 else{  $psum=round($post['lastpay'],2);}
                
               $topay_amt = $topay_amt + $psum - $wsum;
            }
            $paid = $paid + round($psum); 
            
             $this->supportmodel->update_condition('order_waybills',$post,array('lrnum'=>$lrnum));
        }  
        
        $invoice = $this->supportmodel->find_col('b2b_billing','id,login_id,invoice_no,title,end_date',$invoice_id);
        if($topay_amt>0){
            $num = $this->supportmodel->getRows('topay_amt',array('login_id'=>$invoice->login_id,'inv'=>$invoice->title.$invoice->invoice_no));
            if($num==0){ $this->supportmodel->insert('topay_amt',array('login_id'=>$invoice->login_id,'inv'=>$invoice->title.$invoice->invoice_no,'amount'=>$topay_amt,'date'=>$invoice->end_date)); }
            else { $this->supportmodel->update_condition('topay_amt',array('amount'=>$topay_amt),array('login_id'=>$invoice->login_id,'inv'=>$invoice->title.$invoice->invoice_no,'date'=>$invoice->end_date));}
        }   
        $reg = $this->supportmodel->find_col('registration','wallet',$invoice->login_id);
       /* 
        if($reg->wallet=='Prepaid'){  
           $memo = $this->supportmodel->sum('b2b_memo_billing',array('invoice_no'=>$invoice->id,'prefix'=>'')); 
          //$memo=0;
            $res = $this->supportmodel->select_rows('b2b_memo_billing','amount,notes','DESC',array('invoice_no'=>$invoice->id,'prefix!='=>'','method'=>'Credit Note'));
            foreach($res  as $res){
                $track = explode(':',$res->notes)[1]; 
                $tnum = $this->supportmodel->getRows('order_waybills',"lrnum='".$track."' and (topay='Yes' || ftopay='Yes')");
                if($tnum>0){ $memo = $memo + $res->amount;}
                else { $memo=0;}
                
            }
        }
        else {   $memo = $this->supportmodel->sum('b2b_memo_billing',array('invoice_no'=>$invoice->id)); }*/
         $memo = $this->supportmodel->sum('b2b_memo_billing',array('invoice_no'=>$invoice->id)); 
        // $amount.' '.$paid.' '.$memo; die; 
        $unpaid = round($amount,2)- round($paid,2) - round($memo,2);
        $data['lr']= implode(',', $this->input->post('lr'));
        $data['amount'] = round($amount,2);
        $data['paid'] = round($paid,2) + round($memo,2);
        $data['unpaid'] = round($unpaid,2);       
        $data['company'] = $this->input->post('company');
        $data['address1'] = $this->input->post('address1');
        $data['gst'] = $this->input->post('gst');
        $data['state'] = $this->input->post('state');
        $data['address'] = '';
        $data['add_by'] =  $this->session->userdata('admin_user')->userName;
        
        if($unpaid==0 || $unpaid<0 || $unpaid<1){$data['status']='Paid';}else {$data['status']='Unpaid';}
        $this->supportmodel->update_condition('b2b_billing',$data,array('id'=>$invoice_id));
        $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect("admin/invoice/edit_invoice/{$invoice_id}");  
    }
    
    public function b2b_delete() {
        $invoice = $this->supportmodel->find_col('b2b_billing','id,note',$this->input->post('id')); 
        $this->supportmodel->update_condition('b2b_billing',array('live'=>2),array('id'=>$invoice->id));
        $this->session->set_flashdata('error','Successfully Cancel.');
        $this->session->set_flashdata('error_class','alert-success');
        if($invoice->note=='Third Party'){return redirect('admin/invoice/third_party'); }
        else { return redirect('admin/invoice/b2b'); }
    }
      
    public function save() {
      $id = $this->input->post('id');  
      $this->supportmodel->update('b2b_billing',array('live'=>1),$id); 
      $invoice = $this->supportmodel->find_col('b2b_billing','title,invoice_no,start_date,end_date,login_id',$id);
      $customer = $this->supportmodel->find_col('registration','first,phone',$invoice->login_id);    
      $this->send_invoice_onmail($id);
       $contacts=$customer->phone;
            if($contacts!='9999999999' && !empty($contacts) &&  $contacts!='9999999990'){
              $event='Invoice';
              if(!empty($event)){
                 $params = array(
                 'phone'=> '+91'.$contacts,
                 'event'=>$event,
                 'name'=> $customer->first,
                 'inv'=> $invoice->title.$invoice->invoice_no,
                 'date1'=> date('d-M-Y',strtotime($invoice->start_date)),
                 'date2'=> date('d-M-Y',strtotime($invoice->end_date))
                );
                $data_json = json_encode($params); 
                $wurl ='https://api.quickreply.ai/webhook/company/xJJPmTJBeyw93pkCz_c/key/aNvtSPJcCryiPJtK4';
                $output = $this->curl_post($wurl, '', $data_json); 
              }      
            }
        echo 1;
    }
    
    public function live_all() {
        $id = $this->input->post('id');
        foreach ($id as $id){
            $this->supportmodel->update('b2b_billing',array('live'=>1),$id); 
            $invoice = $this->supportmodel->find_col('b2b_billing','title,invoice_no,start_date,end_date,login_id',$id);
            $customer = $this->supportmodel->find_col('registration','first,phone',$invoice->login_id);   
            $this->send_invoice_onmail($id);
            $contacts=$customer->phone;
            if($contacts!='9999999999' && !empty($contacts) &&  $contacts!='9999999990'){
               $event='Invoice';
              if(!empty($event)){
                 $params = array(
                 'phone'=> '+91'.$contacts,
                 'event'=>$event,
                 'name'=> $customer->first,
                 'inv'=> $invoice->title.$invoice->invoice_no,
                 'date1'=> date('d-M-Y',strtotime($invoice->start_date)),
                 'date2'=> date('d-M-Y',strtotime($invoice->end_date))
                );
                $data_json = json_encode($params); 
                $wurl ='https://api.quickreply.ai/webhook/company/xJJPmTJBeyw93pkCz_c/key/aNvtSPJcCryiPJtK4';
                $output = $this->curl_post($wurl, '', $data_json); 
              }      
            }
        }
        echo 'Successfully Live. <br> <button type="button" class="btn btn-warning mt-1" onclick="location.reload()">Done</button>';
    }
    
    public function send_invoice_onmail($id) {
        $invoice = $this->supportmodel->find('b2b_billing',$id);
        if (!$invoice) {
            log_message('error', 'Invoice mail: invoice not found.');
            return false;
        }
        $user = $this->supportmodel->find_col('registration','username,email',$invoice->login_id);
        if (!$user || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            log_message('error', 'Invoice mail: customer email is missing or invalid.');
            return false;
        }    
        $subject ='Invoice NO. '.$invoice->title.$invoice->invoice_no;
        $body ="<p>Dear ".$user->username.",<br><br>
            Greetings from ".$this->wconfig->company."!<br><br>
            Please find attached Invoice From ".date('d-m-Y',strtotime($invoice->start_date))." To ".date('d-m-Y',strtotime($invoice->end_date))."<br><br><br><br>
            <p>Regards,<br>".$this->wconfig->company." Team</p>";
      
        $this->load->helper('email_configuration');
        $html='';
        $html = "LR No,Master Waybill,Order Id,No of Boxes,Actual Weight,Shipping Partner,Manifest Date,Final Status Date,Origin City,Consignee name,Destination City,Destination Pincode,Current Status,Product Name,Product Value,Payment Mode,Collectable COD,Profit Amount,Rates,Final Billable Weight,Freight Charges,FSC Charges,ROV,Green Tax,Insurance,COD Charge,Docket Charge,ODA,Handling,FM Charge,Appointment Charge,LM Charge,Discount,GST,RTO,Total Forward,Final Total\n"; 
        $lr = explode(',', $invoice->lr);
        foreach ($lr as $lr){
            $condition= "login_id=".$invoice->login_id." and lrnum='".$lr."'";  
            $order = $this->supportmodel->search('order_waybills',$condition);
            if($order){
               $pick = $this->supportmodel->find_col('pickup','city',$order->pickup);
               $customer = $this->supportmodel->find_col('address','city,name,pincode',$order->customer_id);
                $n_value = explode(',',$order->n_value);
               $invoice_value =0;
               foreach ($n_value as $n_value){  $invoice_value = $invoice_value + $n_value; }
               $profit=0;
               if($order->topay=='Yes'){ $mode= 'To-Pay';}
               else if($order->ftopay=='Yes'){$mode= 'Franchise-ToPay'; $profit = round($order->profit,2);} 
               else { $mode= $order->d_mode; }
               if($mode=='Prepaid'){$amt=0;}else{$amt=round($order->amount,2);}
               $panel = $order->panel;
               
               if($order->insurance=='Yes'){$rov =0; $insurance = $order->rov;}
               else { $rov = $order->rov; $insurance=0;}
                $fwrd = $order->lastpay;
               if($order->awb_status=='RTO'){ $rto = 2*$order->lastpay;}else{$rto=0;  }
                $grand =$rto+$fwrd;
               
                $html.= $order->lrnum.",".explode(',',$order->waybills)[0].",".explode(',',$order->order_id)[0].",".$order->qty.",".round($order->weight,2).",".$panel.",".date('d-m-Y',strtotime($order->date)).",".date('d-m-Y',strtotime($order->statusDate)).",".$pick->city.",".str_replace(',',' ',$customer->name).",".$customer->city.",".$customer->pincode.",".$order->awb_status.",".$order->description.",".$n_value.",".$mode.",".$amt.",".$profit.",".$order->rate.",".$order->cweight.",".$order->freight.",".$order->fsc.",".$rov.",".$order->green.",".$insurance.",".$order->cod.",".$order->docket.",".$order->oda.",".$order->handling.",".$order->fm.",".$order->abc.",".$order->lm.",".$order->discount.",".$order->gst.",".$rto.",".$fwrd.",".$grand."\n";
            }
        }
        // Use a unique local file so concurrent sends cannot overwrite attachments.
        $path = tempnam(sys_get_temp_dir(), 'pafex_invoice_');
        if ($path === false) {
            log_message('error', 'Invoice mail: unable to create MIS attachment for invoice ID '.(int) $id.'.');
            return false;
        }
        try {
            if (file_put_contents($path, $html) === false) {
                log_message('error', 'Invoice mail: unable to write MIS attachment for invoice ID '.(int) $id.'.');
                return false;
            }
            $sent = send_configured_email($user->email, $subject, $body, [
                'attachments' => [[
                    'path' => $path,
                    'name' => 'mis-'.(int) $invoice->login_id.'.csv',
                    'mime' => 'text/csv',
                ]],
            ]);
            if ($sent) {
                echo html_escape($user->email).'<br>';
            } else {
                log_message('error', 'Invoice delivery email failed for invoice ID '.(int) $id.'.');
            }
            return $sent;
        } finally {
            unlink($path);
        }
    }
    public function update_all() {
        $id = $this->input->post('id');
        foreach ($id as $id){
            $invoice_id = $id;
            $invoice = $this->supportmodel->find_col('b2b_billing','id,login_id,invoice_no,title,end_date,lr',$invoice_id);
            $reg = $this->supportmodel->find_col('registration','wallet,gstpercentage',$invoice->login_id);
            $lr = explode(',',$invoice->lr);
            $size = sizeof($lr);
            $amount=$paid=$unpaid=$t=$topay_amt=0;
            for($i=0;$i<$size;$i++){
               $sub=$end=0;
              $lrnum = $lr[$i];
              $order = $this->supportmodel->search_col('order_waybills','id,freight,fsc,rov,docket,cod,oda,handling,fm,green,abc,lm,discount,,panel,awb_status,topay,ftopay,login_id,profit,amount,lastpay,date',array('lrnum'=>$lrnum));
              $sub= $order->freight + $order->fsc + $order->rov + $order->docket + $order->cod + $order->oda + $order->handling + $order->fm + $order->abc + $order->green + $order->lm -$order->discount;
              $suffix= $this->suffix_date($order->login_id,$order->date);
              if(!empty($suffix)){$b2bpanel= $order->panel." ".$suffix;}
               else {$b2bpanel= $order->panel;}
               $min = $this->mincost($b2bpanel, $order->login_id);
              
               if($min>$sub){$sub= $min;}
               $gst = $sub*$reg->gstpercentage/100;
               $end= $sub + $gst;
               $post['gst']=round($gst,2);
               $post['lastpay']= $post['total']=$lastpay=round($end,2);
               $this->supportmodel->update('order_waybills',$post,$order->id);
             
              if($order->awb_status=='Delivered'){$sum = round($lastpay,2);}
              else if($order->awb_status=='RTO'){$sum = 2*round($lastpay,2);if($order->panel=='Rivigo'){$sum = $sum+150;}} 
              else {$sum = round($lastpay,2);}
            
              $amount = $amount + round($sum);
            
              $con = "login_id='".$order->login_id."' and reason like '%".$lrnum."%'";
              $psum = $wsum = str_replace('-','',$this->supportmodel->wallet($con));
              if(empty($psum)){$psum=$wsum=0;}
         
              //----------for topay receive------------//
              if(($order->topay=='Yes' || $order->ftopay=='Yes') && $order->awb_status=='Delivered'){
                 if(round($lastpay)>round($order->amount)){
                    if($order->topay=='Yes'){$profit=0; }
                    else if(empty($order->profit)){$profit=0; }
                    else {$profit=$order->profit;}
                    $psum= round($order->amount) + $wsum - $profit;  
                    if($psum>round($lastpay,2)){$psum=round($lastpay,2);}
                 }
                 else{  $psum=round($lastpay,2);}
                $topay_amt = $topay_amt + $psum - $wsum;
              }
              $paid = $paid + round($psum); 
            }  
            if($topay_amt>0){
               $num = $this->supportmodel->getRows('topay_amt',array('login_id'=>$invoice->login_id,'inv'=>$invoice->title.$invoice->invoice_no));
               if($num==0){ $this->supportmodel->insert('topay_amt',array('login_id'=>$invoice->login_id,'inv'=>$invoice->title.$invoice->invoice_no,'amount'=>$topay_amt,'date'=>$invoice->end_date)); }
               else { $this->supportmodel->update_condition('topay_amt',array('amount'=>$topay_amt),array('login_id'=>$invoice->login_id,'inv'=>$invoice->title.$invoice->invoice_no,'date'=>$invoice->end_date));}
            }  
        
           /* if($reg->wallet=='Prepaid'){  
               $memo = $this->supportmodel->sum('b2b_memo_billing',array('invoice_no'=>$invoice->id,'prefix'=>'')); 
               $res = $this->supportmodel->select_rows('b2b_memo_billing','amount,notes','DESC',array('invoice_no'=>$invoice->id,'prefix!='=>'','method'=>'Credit Note'));
               foreach($res  as $res){
                  $track = explode(':',$res->notes)[1]; 
                  $tnum = $this->supportmodel->getRows('order_waybills',"lrnum='".$track."' and (topay='Yes' || ftopay='Yes')");
                  if($tnum==0){ $memo = $memo + $res->amount;}
               }
            }
           else {   $memo = $this->supportmodel->sum('b2b_memo_billing',array('invoice_no'=>$invoice->id)); }*/
         $memo = $this->supportmodel->sum('b2b_memo_billing',array('invoice_no'=>$invoice->id));
           $unpaid = round($amount,2)- round($paid,2) - round($memo,2);
           $data['amount'] = round($amount,2);
           $data['paid'] = round($paid,2) + round($memo,2);
           $data['unpaid'] = round($unpaid,2);  
           $data['add_by'] =  $this->session->userdata('admin_user')->userName;
        
           if($unpaid==0 || $unpaid<0 || $unpaid<1){$data['status']='Paid';}else {$data['status']='Unpaid';}
           $this->supportmodel->update_condition('b2b_billing',$data,array('id'=>$invoice_id)); 
        }
        echo 'Successfully Updated. <br> <button type="button" class="btn btn-warning mt-1" onclick="location.reload()">Done</button>';
    }
    public function reminder(){
       $this->config->load('email_configuration');
       $id = $this->input->post('id');
       $data = $this->supportmodel->find_col('b2b_billing','login_id,end_date,due_date',$id);
       $info = $this->supportmodel->find_col('registration','email,company',$data->login_id);
        
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong> Send a payment reminder</strong></h4>
            </div>';
        echo form_open('admin/invoice/send_reminder').' <div class="modal-body"> 
             <input name="id" type="hidden" value="'.$id.'">
                    <div class="row">                                        
                        <div class="col-md-4 mb-2  text-center"><span>From : </span></div>
                        <div class="col-md-8 mb-2"><span>'.html_escape($this->config->item('email_configuration_from')).'</span></div>
                        <div class="col-md-4 mb-2  text-center"><span>To : </span></div>
                        <div class="col-md-8 mb-2"><span>'.$info->email.'</span></div>
                        <div class="col-md-4 mb-2  text-center"><span>Subject : </span></div>   
                        <div class="col-md-8 mb-2"><span> <input  name="subject" type="text" placeholder="Enter Your Subject" value="Reminder from '.$this->wconfig->company.'" class="form-control" ></span></div>   
                        <div class="col-md-4 mb-2  text-center"><span>Message : </span></div>   
                        <div class="col-md-8 mb-2"><span> <textarea name="message" rows="10" placeholder="Enter Your Message" class="form-control">'.$info->company.',

Just a friendly reminder that payment on an invoice issued on '.date('M d, Y',strtotime($data->end_date)).' is overdue. This invoice was due on '.date('M d, Y',strtotime($data->due_date)).'. Please submit payment for this invoice as soon as possible.

Thanks,
'.$this->wconfig->company.'</textarea></span></div>     
                    </div>                
            </div>';
        echo ' <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <input type="submit" id="submit" value="Send Now" class="btn btn-primary">
            </div>'. form_close();
    } 
    public  function send_reminder(){
        $this->load->helper('email_configuration');
        $id = $this->input->post('id');
        $subject = $this->input->post('subject');
        $message = $this->input->post('message');
        $data = $this->supportmodel->find_col('b2b_billing','login_id,note,pdf_file',$id);
        $pdfPath = $data ? (string) ($data->pdf_file ?? '') : '';
        if (!preg_match('~\Auploads/invoices/[A-Za-z0-9_-]+\.pdf\z~D', $pdfPath)
            || !is_file(FCPATH.$pdfPath) || !is_readable(FCPATH.$pdfPath)) {
            $this->session->set_flashdata('error', 'Generate the invoice PDF before sending a payment reminder.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect($data && $data->note === 'Third Party' ? 'admin/invoice/third_party' : 'admin/invoice/b2b');
        }
        $invoicePdfUrl = html_escape(base_url($pdfPath));
        $user = $this->supportmodel->find_col('registration','email',$data->login_id);
        $mailOptions = [];
        $logoName = basename((string) $this->wconfig->logo);
        $logoPath = FCPATH.'uploads/profile/'.$logoName;
        $mailLogo = base_url('uploads/profile/'.rawurlencode($logoName));
        if (is_file($logoPath) && is_readable($logoPath)) {
            $mailOptions['inline_attachments']['invoice_reminder_logo'] = $logoPath;
            $mailLogo = 'cid:invoice_reminder_logo';
        }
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
                     <img src="'. html_escape($mailLogo).'" style="margin:0 0 20px 0;width:180px" width="180" class="CToWUd a6T" tabindex="0"><div class="a6S" dir="ltr" style="opacity: 0.01; left: 514.405px; top: 391.478px;"><div id=":1dq" class="T-I J-J5-Ji aQv T-I-ax7 L3 a5q" title="Download" role="button" tabindex="0" aria-label="Download attachment " data-tooltip-class="a1V"><div class="wkMEBb"><div class="aSK J-J5-Ji aYr"></div></div></div></div>
 	          </td>
		   <td width="40"></td></tr>
		  <tr><td width="40"></td>
		  <td width="460" style="font-size:16px;color:#b8b9c1;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
				<span style="text-decoration:none;color:#E53935;font-weight:bold;font-size:22px;line-height:32px">Payment Overdue</span><br>
		 </td><td width="40"></td></tr>
	        <tr><td width="40"></td>
		<td width="460" style="font-size:16px;color:#a0a0a5;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;vertical-align:top">
 	</td>
        <td width="40"></td></tr>
	<tr>	<td width="40"></td><td width="512" height="20"></td><td width="40"></td></tr>
</tbody></table>
<table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
         <tbody><tr><td width="40"></td>
	<td width="510" style="font-size:14px;color:#444;font-weight:normal;text-align:left;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
	'.$message.'</td>
	<td width="40"></td></tr>
 	</tbody>
	</table>
 		</td>
	</tr>
	</tbody></table>
 	 <table width="460" border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff" align="center" style="border-left:1px solid #e1e1e1;border-right:1px solid #e1e1e1">
	<tbody> <tr><td width="460">
              <table width="460" border="0" cellpadding="0" cellspacing="0" align="center">
		<tbody>	<tr>
		   <td width="40"></td>
		    <td width="510" style="font-size:14px;color:#a0a0a5;font-weight:normal;text-align:center;font-family:Helvetica,Arial,sans-serif;line-height:24px;vertical-align:top">
			<div>
			 <a href="'.$invoicePdfUrl.'" style="background-color:#FFB300;border-radius:200px;color:#ffffff;display:inline-block;font-family:sans-serif;font-size:16px;font-weight:bold;line-height:40px;text-align:center;text-decoration:none;width:200px" target="_blank" data-saferedirecturl="'.$invoicePdfUrl.'">View invoice</a>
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
				<p>Thanks for your business.  Please contact <a href="mailto:'.$this->wconfig->email.'" style="text-decoration:none;color:#FFB300;font-weight:bold" target="_blank">'.$this->wconfig->email.'</a></p>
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
        $mail = send_configured_email($email, $subject, $htmlContent, $mailOptions);
        if (!$mail) {
            log_message('error', 'Payment reminder email failed for invoice ID '.(int) $id.'.');
        }
        if($mail){  $this->session->set_flashdata('error','Successfully Send Reminder');
        $this->session->set_flashdata('error_class','alert-success');}
        else {   $this->session->set_flashdata('error','Failed To Send Reminder.');
        $this->session->set_flashdata('error_class','alert-danger');}
        if($data->note=='Third Party'){return redirect('admin/invoice/third_party'); }
      else { return redirect('admin/invoice/b2b'); }
    }
    
    public function create_invoice(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Create Invoice']); 
        $key['customer'] = $this->supportmodel->select_rows('registration','id,company,username','ASC');
        $key['bill'] = $this->supportmodel->search_col('b2b_billing','invoice_no');
        $this->load->view('admin/create_invoice', $key);
        $this->load->view('admin/footer');  
    }
    public function bill_to() {
        $id = $this->input->post('id');
        $customer = $this->supportmodel->find_col('registration','company,first,last,address,city,state,pincode',$id);
        echo '<p style="font-weight: 500">'.$customer->company.'</p>
              <p>'.$customer->first.' '.$customer->last.'</p>
              <p>'.$customer->address.'</p>
              <p>'.$customer->city.', '.$customer->state.'-<span id="pin">'.$customer->pincode.'</span></p>';
     }
     
    public function save_invoice() {
        $post['login_id'] = $this->input->post('login_id');
        $post['invoice_no'] = $this->input->post('invoice_no');
        $post['title'] = $this->input->post('title');
        $post['end_date'] = $this->input->post('end_date');
        $post['due_date'] = $this->input->post('due_date');
        $post['service'] = implode(',',$this->input->post('service'));
        $post['qty'] = implode(',',$this->input->post('qty'));
        $post['price'] = implode(',',$this->input->post('price'));
        $post['amount'] = $this->input->post('total');
        $post['unpaid'] = $this->input->post('total');
        $post['status'] = 'Unpaid';
        $post['paid'] = 0;
        
        $post['title'] = $this->input->post('title');
        $post['live'] = '0';
        $num = $this->supportmodel->getRows('b2b_billing',array('invoice_no'=>$post['invoice_no'],'title'=>$post['title']));
        $num1 = $this->supportmodel->getRows('b2c_billing',array('invoice_no'=>$post['invoice_no'],'title'=>$post['title']));
        if($num==0 && $num1==0){
           $id= $this->supportmodel->insert('b2b_billing',$post);
           if($id){
              $msg = '<h6 class="text-center mb-3" style="color:red">Successfully Add Invoice</h6>';
              $button = '<a href="'.base_url("admin/invoice/b2b_invoice_info/{$id}").'" class="btn btn-primary">View Invoice</a>'; 
           }
           else {
              $msg = '<h6 class="text-center mb-3" style="color:red">Failed To Create Invoice</h6>';
              $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
           }
        }
        else {
              $msg = '<h6 class="text-center mb-3" style="color:red">Invoice No Already Exist</h6>';
              $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
        }
        echo '<div class="modal-content">
                   <div class="modal-header">
                     <h4 class="modal-title"><strong> Order Info</strong></h4>
                   </div>             
                   <div class="modal-body">
                      <div class="row">
                        <div class="col-lg-12"><div class="form-group">'.$msg.'</div></div>                       
                      </div>    
                   </div>
                   <div class="modal-footer">'.$button.'</div> </div>';
    }
     
    public function update_service_invoice($id) {
        $post['login_id'] = $this->input->post('login_id');
        $post['invoice_no'] = $this->input->post('invoice_no');
        $post['end_date'] = $this->input->post('end_date');
        $post['due_date'] = $this->input->post('due_date');
        $post['service'] = implode(',',$this->input->post('service'));
        $post['qty'] = implode(',',$this->input->post('qty'));
        $post['price'] = implode(',',$this->input->post('price'));
        $post['amount'] = $this->input->post('total');
        $post['company'] = $this->input->post('company');
        $post['address1'] = $this->input->post('address1');
        $post['gst'] = $this->input->post('gstno');
        $post['state'] = $this->input->post('state');  
        
        $memo = $this->supportmodel->sum('b2b_memo_billing',array('invoice_no'=>$id));
        $paid = round($memo);
        $unpaid = round( $post['amount'])-round($memo);
        $post['paid'] = round($paid); 
        $post['unpaid'] = round($unpaid);  
        $post['add_by'] = $this->session->userdata('admin_user')->userName; 
         
         if($unpaid==0 || $unpaid<0 || $unpaid<1){$post['status']='Paid';}else {$post['status']='Unpaid';}
        
        
        $this->supportmodel->update('b2b_billing',$post,$id);
        if($id){
          $msg = '<h5 class="text-center mb-3" style="color:green">Successfully Update Invoice</h5>';
          $button = '<a href="'.base_url("admin/invoice/b2b_invoice_info/{$id}").'" class="btn btn-primary">View Invoice</a>'; 
        }
        else {
            $msg = '<h5 class="text-center mb-3" style="color:red">Failed To Create Invoice</h5>';
            $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
        }
        echo '<div class="modal-content">
                   <div class="modal-header">
                     <h4 class="modal-title"><strong> Order Info</strong></h4>
                   </div>             
                   <div class="modal-body">
                      <div class="row">
                        <div class="col-lg-12"><div class="form-group">'.$msg.'</div></div>                       
                      </div>    
                   </div>
                   <div class="modal-footer">'.$button.'</div> </div>';  
    }
    
    public function delete_memo(){
        $id = $this->input->post('id');
        $memo = $this->supportmodel->find('b2b_memo_billing',$id); 
        $invoice_no = $memo->invoice_no;
        $amount = $memo->amount;
        
        $tinv = $memo->tinv;
        if(!empty($tinv) && $memo->method=='Credit Note'){
         $this->supportmodel->delete('wallet',$tinv); 
        }          
        $this->supportmodel->delete('b2b_memo_billing',$id);          
        $invoice = $this->supportmodel->find_col('b2b_billing','paid,unpaid,id',$invoice_no);
        $data['paid'] = $invoice->paid - $amount;
        $data['unpaid'] = $invoice->unpaid + $amount;
        
        if($data['unpaid']==0 || $data['unpaid']<0){$data['status']='Paid';} else{$data['status']='Unpaid';}
        $this->supportmodel->update('b2b_billing',$data,$invoice->id);
        
         $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect("admin/invoice/b2b_invoice_info/{$invoice->id}");  
    }    

    public function sale($count=0){
        if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'Overall Sales']);
       
        $condition =$condition2= "1=1";  
        $condition1 ="b2b_billing.service not like '%Subscription%'";
        $condition3 ="service like '%Subscription%'";
        $con1="1=1";       
        
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
            $this->session->set_userdata('apply','apply');
               
            //----- type --------///
             if(!empty($this->input->post('type'))){$type = $this->input->post('type');$this->session->set_userdata('type',$type);}
             else { $type= $this->session->userdata('type');} 
             if(is_numeric($type)){ 
                 if($type==3){$type=0; $condition='b2c_billing.status="0"';}
                 $condition1.= " and b2b_billing.live='".$type."'";
                  $condition3.= " and live='".$type."'";
                  
                 if($type==1){$condition='1=1';}else{$condition='status="s"';}
             }
             else { $condition1.= " and b2b_billing.live!='2'";  $condition3.= " and live!='2'";}
            
              //-----login --------///
            if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
            else { $login_id= $this->session->userdata('login_id');} 
            if(!empty($login_id) && $login_id!='All'){
                $condition.= " and b2c_billing.login_id='".$login_id."'";
                $condition1.= " and b2b_billing.login_id='".$login_id."'";
                $condition2.= " and login_id='".$login_id."'";
                $condition3.= " and login_id='".$login_id."'";
                
                $con1.= " and login_id='".$login_id."'";
            }
           
            //-----status --------///
             if(!empty($this->input->post('status'))){$status = $this->input->post('status'); $this->session->set_userdata('status',$status);}
             else { $status= $this->session->userdata('status');} 
             if(!empty($status) && $status!='All'){
                 $condition.= " and b2c_billing.status='".$status."'";
                 $condition1.= " and b2b_billing.status='".$status."'";
                 $condition2.= " and status='".$status."'";
                 $condition3.= " and status='".$status."'";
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
                    $condition.= " and b2c_billing.end_date between  '".$order_date1."' and '".$order_date2."'"; 
                    $condition1.= " and b2b_billing.end_date between  '".$order_date1."' and '".$order_date2."'";
                    $condition3.= " and end_date between  '".$order_date1."' and '".$order_date2."'";
                    $condition2.= " and date between  '".$order_date1."' and '".$order_date2."'";
                    $con1.= " and date between  '".$order_date1."' and '".$order_date2."'";
                }
                else { 
                    $condition.= $this->condition($date,'b2c_billing.end_date'); 
                    $condition1.= $this->condition($date,'b2b_billing.end_date'); 
                    $condition3.= $this->condition($date,'end_date'); 
                    $condition2.= $this->condition($date,'date');
                    $con1.= $this->condition($date,'date');
                }
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
            } 
          }
        else {
            $date='30 Days';
            $this->session->set_userdata('date','30 Days'); 
             $condition.= $this->condition($date,'b2c_billing.end_date'); 
                    $condition1.= $this->condition($date,'b2b_billing.end_date'); 
                    $condition3.= $this->condition($date,'end_date'); 
                    $condition2.= $this->condition($date,'date');
                    $con1.= $this->condition($date,'date');
           
            $this->session->unset_userdata('status');
            $this->session->unset_userdata('login_id');
            $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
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
        $this->load->view('admin/sales',$data);
        $this->load->view('admin/footer');
    }  
    
    public function memo($count=0){
       if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
       if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'B2B Memo']);
        $config = array();
        $config["base_url"] = base_url()."admin/invoice/memo";  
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
                else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }
         else {
               $condition= "1=1";
               $this->session->unset_userdata('date');
               $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }
        $config["total_rows"] = $this->supportmodel->getRows('b2b_memo_billing',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;      
       
       $this->pagination->initialize($config);        
       $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
       $data["count"] = $count;
       $data["links"] = $this->pagination->create_links();
       $data['invoice'] = $this->supportmodel->show_limit('b2b_memo_billing',$config["per_page"], $page,'DESC',$condition);   
       $data['user'] = function($id){
         return  $regis = $this->supportmodel->find_col('registration','username,company,wallet',$id);          
       };
       $data['inv_info'] = function($id){
         return $this->supportmodel->find('b2b_billing',$id);          
       };
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username,company','ASC');  
         $this->load->view('admin/b2b_memo_billing',$data);
        $this->load->view('admin/footer');
    } 
    
    public function topay_collection($count=0){
       if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
       if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $this->load->view('admin/header',['page_title'=>'Topay Collection']);
        $config = array();
        $config["base_url"] = base_url()."admin/invoice/topay_collection";  
        $condition = "1=1";
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');
              //-----login --------///
             if(!empty($this->input->post('login_id'))){$login_id = $this->input->post('login_id'); $this->session->set_userdata('login_id',$login_id);}
             else { $login_id= $this->session->userdata('login_id');} 
             if(!empty($login_id) && $login_id!='All'){$condition.= " and login_id='".$login_id."'";}
             
             ///--------- invoice no------------//
             if(!empty($this->input->post('inv'))){
                  $inv = $this->input->post('inv');                 
                  $condition.= " and inv like '%".$inv."%'";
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
                     $condition.= " and date between  '".$order_date1."' and '".$order_date2."'";   
                }
                else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }
         else {
              $date1 = date('Y-m-d');  $date2 = date('Y-m-d',strtotime("-30 days"));
              $this->session->set_userdata('date','30 Days'); 
              $condition= "date between  '".$date2."' and '".$date1."'"; 
              $this->session->unset_userdata('login_id');
              $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
         }
        $config["total_rows"] = $this->supportmodel->getRows('topay_amt',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;      
       
       $this->pagination->initialize($config);        
       $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
       $data["count"] = $count;
       $data["links"] = $this->pagination->create_links();
       $col ='*';
       $data['invoice'] = $this->supportmodel->show_limit_col('topay_amt',$col,$config["per_page"], $page,'DESC',$condition);   
       $data['user'] = function($id){
         return  $regis = $this->supportmodel->find_col('registration','company,username',$id);
          
       };
       $data['total'] = $this->supportmodel->invoice('topay_amt','amount',$condition);         
        $data['key'] = $this->supportmodel->select_rows('registration','id,first,last,username,company','ASC');  
        $data['condition']= $condition;
        $this->load->view('admin/topay_amount',$data);
        $this->load->view('admin/footer');
    } 
      public function delete_topay(){
        $this->supportmodel->delete('topay_amt',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/invoice/topay_collection');  
    }
    public function topay_report(){
       $condition= $this->input->post('condition');
        echo '<table class="table table-bordered" id="report">
               <tr>
                    <th>UserID</th>
                    <th>Company</th>
                    <th>Date</th>  
                    <th>Invoice No </th>                         
                    <th>Amount</th>   
               </tr>'; 
         $res  =   $this->supportmodel->show_condition('topay_amt','DESC',$condition); 
        foreach ($res as $res){
             $regis = $this->supportmodel->find_col('registration','company,username',$res->login_id);
            echo '<tr> 
                    <td>'.$regis->username.'</td>
                    <td>'.str_replace(',',' ',$regis->company).'</td>
                    <td>'.date('d-M-Y',strtotime($res->date)).'</b></td>     
                    <td>'.$res->inv.'</b></td>   
                    <td>'.$res->amount.'</b></td>       
                 </tr>  ';
        }
        echo '</table>';
        $this->csv('GSTR1');       
   } 
   
   
   public function online(){
       if(!in_array("View Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Online Payment']);
        $condition = "method='Razar Pay'";
        $config = array();
        $config["base_url"] = base_url()."admin/invoice/online";
         if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){
             $this->session->set_userdata('apply','apply');    
                       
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
                  else { $condition.= $this->condition($date,'date');}
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }             
         }
         else {
            $this->session->unset_userdata('date');
            $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');
        }
        
        $data['memo'] = $this->supportmodel->show_condition('b2b_memo_billing','DESC',$condition); 
        
        $data['inv'] = function($id){ 
            $res =  $this->supportmodel->find_col('b2b_billing','title,invoice_no,login_id',$id);
            return $res;
        };
        
        $data['user'] = function($id){ 
            $res =  $this->supportmodel->find_col('registration','username',$id)->username;
            return $res;
        };
        $this->load->view('admin/online',$data);
        $this->load->view('admin/footer');
    } 
    public function loadgst() {
        $id = $this->input->post('login_id');
        $user =  $this->supportmodel->find_col('registration','gstpercentage',$id);
        echo $user->gstpercentage;
    } 
} 
 