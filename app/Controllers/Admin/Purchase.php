<?php include 'Secure.php';
class Purchase extends Secure{
    function __construct() {
        parent::__construct();
    }
    public function party($count=0){  
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $condition='1=1';
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
            $this->session->set_userdata('apply','apply');
            //-----search --------///
            if(!empty($this->input->post('search'))){$condition.= " and (company like '%".$this->input->post('search')."%' or gst like '%".$this->input->post('search')."%')";}
             
            ///----------- state-------///
            if(!empty($this->input->post('state'))){ $state = $this->input->post('state'); $this->session->set_userdata('state',$state);}
            else { $state = $this->session->userdata('state');}  
            if(!empty($state) && $state != 'All'){$condition.= " and state='".$state."'";}                        
        }         
        else { 
            $this->session->unset_userdata('state');
        }       
        $config = array();
        $config["base_url"] = base_url() . "admin/purchase/party";        
        $config["total_rows"] = $this->supportmodel->getRows('purchase_party',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['res'] = $this->supportmodel->show_limit('purchase_party',$config["per_page"], $page,'desc',$condition);
        $data['state_code'] = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');
        $data['condition']=$condition;
        $this->load->view('admin/header',['page_title'=>'Purchase Party']);
        $this->load->view('admin/purchase_party', $data);
        $this->load->view('admin/footer');
    }
    
    public function add_party(){ 
        $this->load->view('admin/header');
        $data['state_code'] = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');
        $this->load->view('admin/add_party',$data);
        $this->load->view('admin/footer');
    }
    public function insert_party(){
        $post = $this->input->post();
        unset($post['submit']); 
        $num = $this->supportmodel->getRows('purchase_party',array('company'=>$post['company']));        
        if($num==0){ 
            $this->supportmodel->insert('purchase_party',$post);
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/purchase/party');  
        }
        else {
            $this->session->set_flashdata('error','Already Exist Party.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/purchase/add_party');            
        }
    }     
    public function edit_party($id){ 
        $this->load->view('admin/header');
        $data['data'] = $this->supportmodel->find('purchase_party',$id);
        $data['state_code'] = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');        
        $this->load->view('admin/edit_party', $data);
        $this->load->view('admin/footer');
    }    
    public function update_party($id){
        $post = $this->input->post();
        unset($post['submit']);
        if($this->supportmodel->update('purchase_party',$post,$id)){ 
            $this->session->set_flashdata('error','Successfully Updated.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/purchase/party');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/purchase/edit_party/{$id}");            
        }
    }
    
    public function delete_party(){
        $this->supportmodel->delete('purchase_party',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/purchase/party');  
    }
    
    ///-------------- sub party---------------///
    public function subparty($count=0){  
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $condition='1=1';
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
            $this->session->set_userdata('apply','apply');
            //-----search --------///
            if(!empty($this->input->post('search'))){$condition.= " and (company like '%".$this->input->post('search')."%' or gst like '%".$this->input->post('search')."%')";}
             
            ///----------- parent-------///
            if(!empty($this->input->post('party_id'))){ $party_id = $this->input->post('party_id'); $this->session->set_userdata('party_id',$party_id);}
            else { $party_id = $this->session->userdata('party_id');}  
            if(!empty($party_id) && $party_id != 'All'){$condition.= " and party_id='".$party_id."'";} 
            
              ///----------- state-------///
            if(!empty($this->input->post('state'))){ $state = $this->input->post('state'); $this->session->set_userdata('state',$state);}
            else { $state = $this->session->userdata('state');}  
            if(!empty($state) && $state != 'All'){$condition.= " and state='".$state."'";} 
        }         
        else { 
            $this->session->unset_userdata('party_id');
            $this->session->unset_userdata('state');
        }       
        $config = array();
        $config["base_url"] = base_url() . "admin/purchase/subparty";        
        $config["total_rows"] = $this->supportmodel->getRows('purchase_subparty',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['res'] = $this->supportmodel->show_limit('purchase_subparty',$config["per_page"], $page,'desc',$condition);
        $data['state_code'] = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');
        $data['party'] = $this->supportmodel->select_rows('purchase_party','id,company','ASC');  
        $data['condition']=$condition;
        $data['parent'] = function($id){
            return $this->supportmodel->find_col('purchase_party','company',$id)->company;
        };
        $this->load->view('admin/header',['page_title'=>'Purchase Sub-Party']);
        $this->load->view('admin/purchase_subparty', $data);
        $this->load->view('admin/footer');
    }
    
    public function add_subparty(){ 
        $this->load->view('admin/header');
        $data['state_code'] = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');
        $data['party'] = $this->supportmodel->select_rows('purchase_party','id,company','ASC'); 
        $this->load->view('admin/add_subparty',$data);
        $this->load->view('admin/footer');
    }
    public function insert_subparty(){
        $post = $this->input->post();
        unset($post['submit']); 
        $num = $this->supportmodel->getRows('purchase_subparty',array('company'=>$post['company']));        
        if($num==0){ 
            $this->supportmodel->insert('purchase_subparty',$post);
            $this->session->set_flashdata('error','Successfully Added.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/purchase/subparty');  
        }
        else {
            $this->session->set_flashdata('error','Already Exist Party.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect('admin/purchase/add_subparty');            
        }
    }
     
    public function edit_subparty($id){ 
        $this->load->view('admin/header');
        $data['data'] = $this->supportmodel->find('purchase_subparty',$id);
        $data['state_code'] = $this->supportmodel->distinct_rows('state_code','state' , 'Asc');   
        $data['party'] = $this->supportmodel->select_rows('purchase_party','id,company','ASC'); 
        $this->load->view('admin/edit_subparty', $data);
        $this->load->view('admin/footer');
    }    
    public function update_subparty($id){
        $post = $this->input->post();
        unset($post['submit']);
        if($this->supportmodel->update('purchase_subparty',$post,$id)){ 
            $this->session->set_flashdata('error','Successfully Updated.');
            $this->session->set_flashdata('error_class','alert-success');
            return redirect('admin/purchase/subparty');  
        }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
            return redirect("admin/purchase/edit_subparty/{$id}");            
        }
    }
    
    public function delete_subparty(){
        $this->supportmodel->delete('purchase_subparty',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/purchase/subparty');  
    }
    
    ///---------------- bill -----------------///
    public function bill($count=0){  
        if($count==='all'){ $count=0; $this->session->unset_userdata('apply');} 
        $condition='1=1';
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
            $this->session->set_userdata('apply','apply');
            //-----bill_no --------///
            if(!empty($this->input->post('bill_no'))){$condition.= " and (bill_no='".$this->input->post('bill_no')."'";}
             
            ///----------- parent-------///
            if(!empty($this->input->post('party_id'))){ $party_id = $this->input->post('party_id'); $this->session->set_userdata('party_id',$party_id);}
            else { $party_id = $this->session->userdata('party_id');}  
            if(!empty($party_id) && $party_id != 'All'){$condition.= " and party_id='".$party_id."'";} 
            
              ///----------- sub-------///
            if(!empty($this->input->post('sub_id'))){ $sub_id = $this->input->post('sub_id'); $this->session->set_userdata('sub_id',$sub_id);}
            else if(empty($this->input->post('sub_id'))){ $sub_id = $this->input->post('sub_id');$this->session->unset_userdata('sub_id');}
            else { $sub_id = $this->session->userdata('sub_id');}  
            if(!empty($sub_id) && $sub_id != 'All'){$condition.= " and sub_id='".$sub_id."'";} 
           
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
            $this->session->unset_userdata('party_id');
            $this->session->unset_userdata('sub_id');
            $date1 = date('Y-m-d');  $date2 = date('Y-m-d',strtotime("-30 days"));
            $this->session->set_userdata('date','30 Days'); 
            $condition= "date between  '".$date2."' and '".$date1."'"; 
        }       
        $config = array();
        $config["base_url"] = base_url() . "admin/purchase/bill";        
        $config["total_rows"] = $this->supportmodel->getRows('purchase',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['res'] = $this->supportmodel->show_limit('purchase',$config["per_page"], $page,'desc',$condition);
        $data['sub_party'] = $this->supportmodel->select_rows('purchase_subparty','id,company','ASC'); 
        $data['party'] = $this->supportmodel->select_rows('purchase_party','id,company','ASC');  
        $data['condition']=$condition;
        $data['parent'] = function($id){
            return $this->supportmodel->find_col('purchase_party','company',$id)->company;
        };
        $data['sub'] = function($id){
             if($id>0){  return $this->supportmodel->find_col('purchase_subparty','company',$id)->company;}
             else {    return '';}
        };
        $data['tamt'] = $this->supportmodel->invoice('purchase','subtotal',$condition);
        $data['tax'] = $this->supportmodel->invoice('purchase','tax_amt',$condition);
        $data['total'] = $this->supportmodel->invoice('purchase','total',$condition);
        $data['tds'] = $this->supportmodel->invoice('purchase','tds',$condition);
        $data['paid'] = $this->supportmodel->invoice('purchase','paid',$condition);
        $this->load->view('admin/header',['page_title'=>'Purchase Bill']);
        $this->load->view('admin/purchase_bill', $data);
        $this->load->view('admin/footer');
    }
    
    public function add_bill(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Purchase Bill']); 
        $key['party'] = $this->supportmodel->select_rows('purchase_party','id,company','ASC');
        $this->load->view('admin/add_bill', $key);
        $this->load->view('admin/footer');  
    }
    public function find_subparty() {
        $party_id = $this->input->post('party_id');
        $key = $this->supportmodel->select_rows('purchase_subparty','id,company','ASC',array('party_id'=> $party_id));
        echo '<option value=""> Select Any One</option>';
        foreach($key as $key){
            echo '<option value="'.$key->id.'">'.$key->company.'</option>';
        }
    }
    public function save_bill() {
        $post['party_id'] = $this->input->post('party_id');
        $post['sub_id'] = $this->input->post('sub_id');
        $post['bill_no'] = $this->input->post('bill_no');
        $post['date'] = $this->input->post('date');
        $post['year'] = $this->input->post('year');
        $post['particular'] = implode(',',$this->input->post('particular'));
        $post['amount'] = implode(',',$this->input->post('amount'));
        $post['tax_rate'] = implode(',',$this->input->post('tax_rate'));
        
        $post['total'] = round($this->input->post('total'));
        $post['subtotal'] = $this->input->post('subtotal');
        $post['tax_amt'] = $this->input->post('tax_amt');
        
        $post['add_by'] = $this->session->userdata('admin_user')->userName;

        $num = $this->supportmodel->getRows('purchase',array('bill_no'=>$post['bill_no']));
        if($num==0){
           $id= $this->supportmodel->insert('purchase',$post);
           if($id){
              $msg = '<h6 class="text-center mb-3" style="color:red">Successfully Add Purchase</h6>';
              $button = '<a href="'.base_url("admin/purchase/bill/").'" class="btn btn-primary">View Purchase</a>'; 
           }
           else {
              $msg = '<h6 class="text-center mb-3" style="color:red">Failed To Add Purchase</h6>';
              $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
           }
        }
        else {
              $msg = '<h6 class="text-center mb-3" style="color:red">Bill No Already Exist</h6>';
              $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
        }
        echo '<div class="modal-content">
                   <div class="modal-header">
                     <h4 class="modal-title"><strong> Purchase Info</strong></h4>
                   </div>             
                   <div class="modal-body">
                      <div class="row">
                        <div class="col-lg-12"><div class="form-group">'.$msg.'</div></div>                       
                      </div>    
                   </div>
                   <div class="modal-footer">'.$button.'</div> </div>';
    }
    public function edit_bill($id){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Purchase Bill']); 
        $key['bill'] = $this->supportmodel->find('purchase',$id); 
        $key['party'] = $this->supportmodel->select_rows('purchase_party','id,company','ASC');
        $key['sub'] = function($id){
             if($id>0){  return $this->supportmodel->find_col('purchase_subparty','company',$id)->company;}
             else {    return '';}
        };
        $key['memo'] = $this->supportmodel->select_rows('purchase_memo','*','ASC',array('bill_no'=>$id));
        $this->load->view('admin/edit_bill', $key);
        $this->load->view('admin/footer');  
    }
    public function update_bill($id) {
        $post['party_id'] = $this->input->post('party_id');
        $post['sub_id'] = $this->input->post('sub_id');
        $post['bill_no'] = $this->input->post('bill_no');
        $post['date'] = $this->input->post('date');
        $post['particular'] = implode(',',$this->input->post('particular'));
        $post['amount'] = implode(',',$this->input->post('amount'));
        $post['tax_rate'] = implode(',',$this->input->post('tax_rate'));
        
        $post['total'] = round($this->input->post('total'));
        $post['subtotal'] = $this->input->post('subtotal');
        $post['tax_amt'] = $this->input->post('tax_amt');        
        $post['add_by'] = $this->session->userdata('admin_user')->userName;
        $bid=  $this->supportmodel->update('purchase',$post,$id);
        if($bid){
            $msg = '<h6 class="text-center mb-3" style="color:red">Successfully Add Purchase</h6>';
            $button = '<a href="'.base_url("admin/purchase/bill/").'" class="btn btn-primary">View Purchase</a>'; 
        }
        else {
            $msg = '<h6 class="text-center mb-3" style="color:red">Failed To Add Purchase</h6>';
            $button = '<button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>';
        }       
        echo '<div class="modal-content">
                   <div class="modal-header">
                     <h4 class="modal-title"><strong> Purchase Info</strong></h4>
                   </div>             
                   <div class="modal-body">
                      <div class="row">
                        <div class="col-lg-12"><div class="form-group">'.$msg.'</div></div>                       
                      </div>    
                   </div>
                   <div class="modal-footer">'.$button.'</div> </div>';
    }
    public function delete_bill(){
        $this->supportmodel->delete('purchase',$this->input->post('id')); 
        $this->session->set_flashdata('error','Successfully Delete.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/purchase/bill');  
    }
    
    public function tds() {
        $bill = $this->supportmodel->find_col('purchase','subtotal,paid',$this->input->post('bill_no'));
        $per = $this->input->post('per');
        $post['bill_no'] = $this->input->post('bill_no');
        $post['date'] = $this->input->post('date');
        $post['amount'] = $bill->subtotal*$per/100;
        $post['method'] = 'TDS';
        $post['notes'] = $per.'%';
        $paid= $bill->paid+$post['amount'];
        $this->supportmodel->insert('purchase_memo',$post);
        $this->supportmodel->update('purchase',array('tds'=>$post['amount'],'paid'=>$paid),$this->input->post('bill_no'));
        $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect("admin/purchase/edit_bill/{$this->input->post('bill_no')}");  
    }
    public function delete_memo(){
        $id = $this->input->post('id');
        $memo = $this->supportmodel->find_col('purchase_memo','bill_no,amount,method',$id); 
        $bill_no = $memo->bill_no;
        $amount = $memo->amount; 
        $this->supportmodel->delete('purchase_memo',$id); 
         
        $bill = $this->supportmodel->find_col('purchase','paid,tds',$bill_no);
        $data['paid'] = $bill->paid - $amount;    
        if($memo->method=='TDS'){$data['tds'] = $bill->tds - $amount;    }
        $this->supportmodel->update('purchase',$data,$bill_no);
        
        $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect("admin/purchase/edit_bill/{$bill_no}");    
    }
    public function record_payment(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Record Payment']); 
        $key['party'] = $this->supportmodel->select_rows('purchase_party','id,company','ASC');
        $this->load->view('admin/record_payment', $key);
        $this->load->view('admin/footer');  
    }
    public function party_bill() {
        $party_id = $this->input->post('party_id');
        $sub_id = $this->input->post('sub_id');
        if(empty($sub_id)){$con="party_id='".$party_id."'";}
        else {$con="party_id='".$party_id."' and sub_id='".$sub_id."'";}
        $con.=" and total>paid";
        $key = $this->supportmodel->select_rows('purchase','id,bill_no,total,paid','ASC',$con);
        foreach($key as $key){
            echo '<input type="checkbox" name="bill_no[]" value="'.$key->id.'"> <b>'.$key->bill_no.'</b> => Total : '.$key->total.' & Remaining : '.round($key->total-$key->paid).'<br> ';
        }
    }
     public function save_payment() {
        $party_id = $this->input->post('party_id');
        $sub_id = $this->input->post('sub_id');
        $post['method'] = $this->input->post('method');
        $post['notes'] = $this->input->post('notes');
        $post['date'] = $this->input->post('date');
        $bill = $this->input->post('bill_no');             
        $amt =$this->input->post('amount');        
        foreach ($bill as $bill){
            if($amt>0){
               $bill_info = $this->supportmodel->find_col('purchase','total,paid',$bill);
                $post['bill_no'] = $bill; 
                $unpaid= $bill_info->total- $bill_info->paid;
                if($amt>$unpaid){$post['amount'] = $unpaid;}else{$post['amount'] = $amt;}       
                $paid= $bill_info->paid+$post['amount'];
                $amt=$amt-$post['amount'] ;
                $this->supportmodel->insert('purchase_memo',$post);
                $this->supportmodel->update('purchase',array('paid'=>$paid),$bill);         
            }
        }
        $button = '<a href="'.base_url("admin/purchase/ledger/{$party_id}/{$sub_id}").'" class="btn btn-primary">View Purchase</a>'; 
        $msg = '<h6 class="text-center mb-3" style="color:red">Successfully Added Payment</h6>';
        echo '<div class="modal-content">
                   <div class="modal-header">
                     <h4 class="modal-title"><strong> Purchase Info</strong></h4>
                   </div>             
                   <div class="modal-body">
                      <div class="row">
                        <div class="col-lg-12"><div class="form-group">'.$msg.'</div></div>                       
                      </div>    
                   </div>
                   <div class="modal-footer">'.$button.'</div> </div>';
    }
    
    
    public function ledger($party_id,$sub_id=0){  
        if(empty($sub_id)){
            $condition="party_id='".$party_id."'";
            $data['sub_party'] = $this->supportmodel->select_rows('purchase_subparty','id,company','ASC',array('party_id'=>$party_id)); 
        }
        else {$condition="party_id='".$party_id."' and sub_id='".$sub_id."'"; $data['sub_party'] = '';}
        
        if(!empty($this->input->post('apply')) || !empty($this->session->userdata('apply'))){  
            $this->session->set_userdata('apply','apply');
            //-----bill_no --------///
            if(!empty($this->input->post('bill_no'))){$condition.= " and (bill_no='".$this->input->post('bill_no')."'";}
             
              ///----------- sub-------///
            if(!empty($this->input->post('sub_id'))){ $sub_id1 = $this->input->post('sub_id'); $this->session->set_userdata('sub_id',$sub_id1);}
            else { $sub_id1 = $this->session->userdata('sub_id');}  
            if(!empty($sub_id1) && $sub_id1 != 'All'){$condition.= " and sub_id='".$sub_id1."'";} 
            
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
            $this->session->unset_userdata('sub_id');
            $date1 = date('Y-m-d');  $date2 = date('Y-m-d',strtotime("-30 days"));
            $this->session->set_userdata('date','30 Days'); 
            $condition.=" and date between  '".$date2."' and '".$date1."'"; 
        }       
        $config = array();
        $config["base_url"] = base_url() . "admin/purchase/bill";        
        $config["total_rows"] = $this->supportmodel->getRows('purchase',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(6))? $this->uri->segment(6) : 0;	
        $data["links"] = $this->pagination->create_links();
        $data['res'] = $this->supportmodel->show_limit('purchase',$config["per_page"], $page,'desc',$condition);
      
        $data['condition']=$condition;
        $data['parent'] = function($id){
            return $this->supportmodel->find_col('purchase_party','company',$id)->company;
        };
        $data['sub'] = function($id){
             if($id>0){  return $this->supportmodel->find_col('purchase_subparty','company',$id)->company;}
             else {    return '';}
        };
        $data['tamt'] = $this->supportmodel->invoice('purchase','subtotal',$condition);
        $data['tax'] = $this->supportmodel->invoice('purchase','tax_amt',$condition);
        $data['total'] = $this->supportmodel->invoice('purchase','total',$condition);
        $data['tds'] = $this->supportmodel->invoice('purchase','tds',$condition);
        $data['paid'] = $this->supportmodel->invoice('purchase','paid',$condition);
        $data['party_id'] = $party_id;
        $data['sub_id'] = $sub_id;
        $this->load->view('admin/header',['page_title'=>'Purchase Ledger']);
        $this->load->view('admin/purchase_ledger', $data);
        $this->load->view('admin/footer');
    }
    
    public function import_purchase(){
        if(!in_array("Add Billing", $GLOBALS['permission'])){ return redirect("admin/login/dashboard");}
        $this->load->view('admin/header',['page_title'=>'Import Purchase']); 
        $this->load->view('admin/import_purchase');
        $this->load->view('admin/footer');  
    }
    public function import_party(){
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
            $insertCount = $rowCount = $notAddCount = 0; 
            if(is_uploaded_file($_FILES['file']['tmp_name'])){
                $file = $_FILES['file']['tmp_name'];
	        $handle = fopen($file, "r");  
 	        while(($row = fgetcsv($handle, 1000, ",")) !== false){                  
		    if($rowCount<>0 && !empty($row)){
                        $post['company'] = $row[0];
                        $post['state'] = $row[1];
                        $post['pan'] = $row[2];
                        $post['gst'] = $row[3];
                        $post['address'] = $row[4];
                        $post['pincode'] = $row[5];
                        $post['tax_rate'] = $row[6];
                        $post['bank'] = $row[7];
                        $post['account'] = $row[8];
                        $post['holder'] = $row[9];
                        $post['ifsc'] = $row[10];                        
                        $this->supportmodel->insert('purchase_party',$post);
                        $insertCount++;
                        $notAddCount = $rowCount - $insertCount;                       
                        $successMsg = 'Entry imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Not Inserted ('.$notAddCount.')';
                        $this->session->set_flashdata('error', $successMsg);
                        $this->session->set_flashdata('error_class','alert-success');                      
                    }
                    else{
                       $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                       $this->session->set_flashdata('error_class','alert-danger');
                    }
		     $rowCount = $rowCount + 1;
		}
                  redirect('admin/purchase/party/all');
            }
            else{
                $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                $this->session->set_flashdata('error_class','alert-danger');
                redirect('admin/purchase/import_purchase');
            }
        }
        else{
             $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
             $this->session->set_flashdata('error_class','alert-danger');
             redirect('admin/purchase/import_purchase');
        }
    } 
    public function import_subparty(){
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
            $insertCount = $rowCount = $notAddCount = 0; 
            if(is_uploaded_file($_FILES['file']['tmp_name'])){
                $file = $_FILES['file']['tmp_name'];
	        $handle = fopen($file, "r");  
 	        while(($row = fgetcsv($handle, 1000, ",")) !== false){                    
		    if($rowCount<>0 && !empty($row)){ 
                        $parent = $row[0];
                        $party= $this->supportmodel->search_col('purchase_party','id',array('company'=>$parent));
                       if($party){ 
                        $post['party_id'] = $party->id;  
                        $post['company'] = $row[1];
                        $post['state'] = $row[2];
                        $post['pan'] = $row[3];
                        $post['gst'] = $row[4];
                        $post['address'] = $row[5];
                        $post['pincode'] = $row[6];
                        $post['tax_rate'] = $row[7];
                        $post['bank'] = $row[8];
                        $post['account'] = $row[9];
                        $post['holder'] = $row[10];
                        $post['ifsc'] = $row[11];
                        $this->supportmodel->insert('purchase_subparty',$post);
                        $insertCount++;
                       }  
                        $notAddCount = $rowCount - $insertCount;                       
                        $successMsg = 'Entry imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Not Inserted ('.$notAddCount.')';
                        $this->session->set_flashdata('error', $successMsg);
                        $this->session->set_flashdata('error_class','alert-success');                       
                    }
                    else{
                       $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                       $this->session->set_flashdata('error_class','alert-danger');
                    }
		     $rowCount = $rowCount + 1;
		} 
                 redirect('admin/purchase/subparty/all');
            }
            else{
                $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                $this->session->set_flashdata('error_class','alert-danger');
                redirect('admin/purchase/import_purchase');
             }
        }
        else{
             $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
             $this->session->set_flashdata('error_class','alert-danger');
             redirect('admin/purchase/import_purchase');
        }
    }
    public function import_bill(){
        $this->form_validation->set_rules('file', 'CSV file', 'callback_file_check');
        if($this->form_validation->run() == true){
            $insertCount = $rowCount = $notAddCount = 0; 
            if(is_uploaded_file($_FILES['file']['tmp_name'])){
                $file = $_FILES['file']['tmp_name'];
	        $handle = fopen($file, "r");  
 	        while(($row = fgetcsv($handle, 1000, ",")) !== false){                    
		    if($rowCount<>0 && !empty($row)){ 
                        $parent = $row[0]; 
                        $party= $this->supportmodel->search_col('purchase_party','id',array('company'=>$parent));
                        $num= $this->supportmodel->getRows('purchase',array('bill_no'=>$row[3]));
                       if($party && $num==0){ 
                        $post['party_id'] = $party->id;   
                        $sub = $row[1];
                        $sparty= $this->supportmodel->search_col('purchase_subparty','id',array('company'=>$sub));
                        if($sparty){ $post['sub_id'] = $sparty->id;  }
                        $post['date'] = $row[2];
                        $post['bill_no'] = $row[3];
                        $post['particular'] = $row[4];
                        $post['amount'] = $row[5];
                        $post['tax_rate'] = $row[6];
                        $post['subtotal'] = $row[7];
                        $post['tax_amt'] = $row[8];
                        $post['total'] = $row[9];
                        $post['add_by'] = $this->session->userdata('admin_user')->userName;
                         if(date('m')>3){$year = date('Y')."-".substr((date('Y')+1),2,3);}  else {  $year = (date('Y')-1)."-".substr((date('Y')),2,3);}
                        $post['year'] = $year;
                        $this->supportmodel->insert('purchase',$post);
                        $insertCount++;
                       }  
                        $notAddCount = $rowCount - $insertCount;                       
                        $successMsg = 'Entry imported successfully. Total Rows ('.$rowCount.') | Inserted ('.$insertCount.') | Not Inserted ('.$notAddCount.')';
                        $this->session->set_flashdata('error', $successMsg);
                        $this->session->set_flashdata('error_class','alert-success');                       
                    }
                    else{
                       $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                       $this->session->set_flashdata('error_class','alert-danger');
                    }
		     $rowCount = $rowCount + 1;
		} 
                 redirect('admin/purchase/bill/all');
            }
            else{
                $this->session->set_flashdata('error', 'Error on file upload, please try again.');
                $this->session->set_flashdata('error_class','alert-danger');
                redirect('admin/purchase/import_purchase');
             }
        }
        else{
             $this->session->set_flashdata('error', 'Invalid file, please select only CSV file.');
             $this->session->set_flashdata('error_class','alert-danger');
             redirect('admin/purchase/import_purchase');
        }
    }
    public function report_bill(){
       $condition= $this->input->post('condition');
        echo '<table class="table table-bordered" id="report">
               <tr>
                    <th>Date</th>
                    <th>Bill No</th> 
                    <th>Party Party</th>
                    <th>Sub-Party Name</th>
                    <th>Particulars</th>
                    <th>Taxable Amt</th> 
                    <th>Tax Amt</th>
                    <th>Total </th>  
                    <th>TDS </th>  
                    <th>Paid </th>
                    <th>Balance </th>  
               </tr>'; 
        $res = $this->supportmodel->show_condition('purchase','DESC',$condition); 
        foreach ($res as $key){
            $regis = $this->supportmodel->find_col('purchase_party','company',$key->party_id);
            $reg = $this->supportmodel->find_col('purchase_subparty','company',$key->sub_id);
            echo '<tr> 
                    <td>'.date('d-M-Y', strtotime($key->date)).'</td>
                    <td>'.$key->bill_no.'</td>
                    <td>'.$regis->company.'</td> 
                    <td>'.$reg->company.'</td>     
                    <td>'.str_replace(',',':',$key->particular).'</td>
                    <td>'.$key->subtotal.'</td>
                    <td>'.$key->tax_amt.'</td>
                    <td>'.$key->total.'</td> 
                    <td>'.$key->tds.'</td> 
                    <td>'.$key->paid.'</td>     
                    <td>'.round($key->total-$key->paid).'</td>     
                 </tr>  ';
        }
        echo '</table>';
        $this->csv('purchase');       
   } 
   public function report_party(){
       $condition= $this->input->post('condition');
       $table= $this->input->post('table');
        echo '<table class="table table-bordered" id="report">
               <tr>';
              if($table=='purchase_subparty'){ echo '<th>Parent Party</th>';}
               echo'
                   <th>Party Name</th>
                    <th>PAN</th> 
                    <th>GSTIN</th>
                    <th>State</th> 
                    <th>Address </th>
                    <th>Pincode</th>
                    <th>Tax Rate</th>
                    <th>Bank Name</th>
                    <th>Holder Name</th>
                    <th>Account No</th>
                    <th>IFSC</th>
               </tr>'; 
        $res = $this->supportmodel->show_condition($table,'DESC',$condition); 
        foreach ($res as $key){
            if($table=='purchase_subparty'){ $regis = $this->supportmodel->find_col('purchase_party','company',$key->party_id);}
            echo '<tr>'; 
            if($table=='purchase_subparty'){ echo '<td>'.$regis->company.'</td>';}
            echo '<td>'.$key->company.'</td>
                    <td>'.$key->pan.'</td> 
                    <td>'.$key->gst.'</td>  
                    <td>'.$key->state.'</td>     
                    <td>'.str_replace(',',':',$key->address).'</td>
                    <td>'.$key->pincode.'</td>
                    <td>'.$key->tax_rate.'%</td>
                    <td>'.$key->bank.'</td> 
                    <td>'.$key->holder.'</td> 
                    <td>A/c:'.$key->account.'</td> 
                    <td>'.$key->ifsc.'</td>     
                 </tr>  ';
        }
        echo '</table>';
        $this->csv($table);       
   } 
}