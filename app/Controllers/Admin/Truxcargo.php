<?php include 'Secure.php';
class Truxcargo extends Secure{
    function __construct() { parent::__construct(); }
    
    public function waybill() {
        $this->load->view('admin/header',['page_title'=>'Waybill Copy']);
        $this->load->view('admin/waybill');
        $this->load->view('admin/footer');
    }
   
    public function waybill_copy(){
        $lrnum = $this->input->post('lrnum');
        $data = $this->supportmodel->search('order_waybills',array('lrnum'=>$lrnum));
      if(!empty($data)){
        $title ='Waybill Copy';
        $this->load->view('head', ['page_title'=>$title,'body'=> '']);
         $ship = $this->supportmodel->find('pickup',$data->pickup);
        $customer = $this->supportmodel->find('address',$data->customer_id);
        $value = explode(',', $data->n_value);
        $ivalue =0;
        foreach ($value as $value){if($value>0){ $ivalue = $ivalue + $value;}}
         if(empty($data->amount)){$cod =0;} else{$cod=$data->amount;}
         $qty = explode(',', $data->count);
         $quantity =0;
        foreach ($qty as $qty){ $quantity = $quantity + $qty;}
          $output['date'] = $data->date;
          $output['sgst'] = $data->seller_gst_tin;
          $output['cgst'] = $data->consignee_gst_tin;
          $output['lrnum'] = $data->lrnum;
          $output['waybill'] = explode(',',$data->waybills)[0];
          $output['sname'] = $ship->name;
          $output['scompany'] = $ship->nickname;
          $output['sphone'] = $ship->phone;
          $output['saddress'] = $ship->address;
          $output['scity'] = $ship->city;
          $output['sstate'] = $ship->state;
          $output['spincode'] = $ship->pincode;
          $output['inv'] = $data->inv;
          $output['ivalue'] = $ivalue;
          $output['ewaybill'] = $data->ewaybill;
          $output['length'] = explode(',',$data->length);
          $output['width'] = explode(',',$data->width);
          $output['height'] = explode(',',$data->height);
          $output['count'] = explode(',',$data->count);
          $output['description'] = $data->description;
          $output['order_id'] = $data->order_id;
          $output['weight'] = $data->weight;
          $output['cweight'] = $data->cweight;
          $output['qty'] = $quantity;
          $output['cname'] = $customer->name;
          $output['ccompany'] = $customer->company;
          $output['cphone'] = $customer->phone;
          $output['caddress'] = $customer->address;
          $output['ccity'] = $customer->city;
          $output['cstate'] = $customer->state;
          $output['cpincode'] = $customer->pincode;
          $output['cstore'] = '';
          $output['topay'] = $data->topay;
          $output['ftopay'] = $data->ftopay;
          $output['cod'] = $cod;        
          $this->load->view('waybill',['output'=>$output]);   
          $this->load->view('footer1'); 
      }
      else {
          $this->session->set_flashdata('error',$lrnum.' This Lr is not exist');
          $this->session->set_flashdata('error_class','alert-danger');
          return redirect('admin/truxcargo/waybill');
      }
    } 
    
     public function challan() {
        $this->load->view('admin/header',['page_title'=>'Delivery Challan']);
        $this->load->view('admin/challan');
        $this->load->view('admin/footer');
    }
    public function delivery_challan(){
        $lrnum = $this->input->post('lrnum');
        $this->load->view('admin/header',['page_title'=>'Delivery Challan']);
        $data['order'] = $this->supportmodel->search_col('order_waybills','lrnum,customer_id,pickup,qty,n_value,description,inv,date,consignee_gst_tin,hsn,cweight,login_id',array('lrnum'=>$lrnum));
        if($data['order']){
          $data['pickup'] = $this->supportmodel->search('pickup',array('id'=>$data['order']->pickup));
          $data['address'] = $this->supportmodel->search('address',array('id'=>$data['order']->customer_id));
          $data['user'] = $this->supportmodel->find_col('registration','company,gst',$data['order']->login_id);
        }
        $this->load->view('admin/delivery_challan',$data);
        $this->load->view('admin/footer'); 
    }
    
     
    
////----------------------------- Documents ----------------------------///  
    public function documents($count=0){  
        $condition='1=1';
        if(!empty($this->input->post('lrnum'))){$lr = $this->input->post('lrnum'); $condition=array('lrnum'=>$lr);}

        $config = array();
        $config["base_url"] = base_url() . "admin/support/documents";
        $config["total_rows"] = $this->supportmodel->getRows('documents',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(4))? $this->uri->segment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data['open'] = $this->supportmodel->show_limit('documents',$config["per_page"], $page,'DESC',$condition);
       
        $this->load->view('admin/header',['page_title'=>'Manage Documents']);
        $this->load->view('admin/manage_documents', $data);
        $this->load->view('admin/footer');
    } 
    public function remark(){
        $id = $this->input->post('id');
         $data = $this->supportmodel->find_col('documents','lrnum',$id); 
                   
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> Add Remark On LR No : #'.$data->lrnum.'</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                   <div class="row">                                        
                        <div class="col-md-12">                          
                         <label class=" mt-20">Status</label>
                          <input class="form-control form-white" name="remark" id="remark" required="required">
                            <span class="alert-danger mt-20" id="error"></span>
                        </div>
                    </div>                
            </div>';
        echo ' <div class="modal-footer">               
                 <input type="button" onclick="submit('.$id.')" value="Submit" class="btn btn-success">
                      <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>';
        
    }
    public function submit_remark(){
       $post['remark'] = $this->input->post('remark');
       $id = $this->input->post('id');        
       $this->supportmodel->update('documents',$post,$id);
       echo 'Successfully Updated.';
    }
    
}   