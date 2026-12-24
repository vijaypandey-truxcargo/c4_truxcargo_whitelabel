<?php include 'Secure.php';
class Ndr extends Secure{
    function __construct() {
        parent::__construct();       
    }
    public function index(){    
        $this->upper('NDR & Exceptions');
        $key['open'] = $this->supportmodel->show_condition('ndr','DESC',array('status'=>'Open','login_id'=> $this->session->userdata('login_id')));
        $key['pending'] = $this->supportmodel->show_condition('ndr','DESC',array('status'=>'Pending','login_id'=> $this->session->userdata('login_id')));
        
        $this->load->view('ndr',$key); 
        $this->load->view('footer');  
    }     
    
    public function reply(){
        $id = $this->input->post('id');
        $data = $this->supportmodel->find('ndr',$id); 
        $num = $this->supportmodel->getRows('order_waybills',array('lrnum'=>$data->awb)); 
        $se='';
        if($num){
            $order = $this->supportmodel->search_col('order_waybills','panel',array('lrnum'=>$data->awb));
            if(strpos($order->panel, 'Bluedart')!==false){
                  $se = '<option value="RTO">RTO</option><option value="DT">Reattempt Delivery</option><option value="ED">Escalation Delivery</option><option value="LM">Landmark Change</option><option value="AM">Alternate Mobile</option>';
            }
            
        }
        if(empty($se)){
            $se = '<option value="Return">Return</option><option value="Reattempt">Reattempt</option><option value="Add Comment">Add Comment</option>';
        }       
        echo '<div class="modal-header">
                <h4 class="modal-title" id="exampleModalCenterTitle"><b>Tracking ID : #'.$data->awb.'</b></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>               
            </div>';
        echo ' <div class="modal-body"> 
                   <div class="row rate_form">                                        
                        <div class="col-md-12">                          
                          <select class="form-select form-control" name="status" id="status" required="required">'.$se.'
                            </select>
                        </div>                       
                        <div class="col-md-12" id="t1" style="display:none"> 
                          <label class=" mt-4" id="c1" style="display:none">Add Comment</label>
                          <label class=" mt-4"  id="p1" style="display:none">Consignee Contact No</label>
                          <input type="text" class="form-control form-white" id="comment" name="comment">  
                          <span id="error" class="red"></span>
                        </div>  
                    </div>                
            </div>';
        echo ' <div class="modal-footer mt-2">                
                 <input type="button" class="btn btn-success btn-green-gradient lh-lg w-100" onclick="submit('.$data->id.')" value="Submit" >
            </div>';
        echo "<script>
            $(document).ready(function(){
                $('#status').change(function(e){
                e.preventDefault();
                var status = $('#status').val();
                document.getElementById('error').innerHTML= '';
                if(status=='Return' || status=='RTO' || status=='DT'  || status=='ED'){ $('#t1').css('display', 'none'); }
                else if(status=='Reattempt' || status=='AM'){
                   $('#t1').css('display', 'block'); $('#c1').css('display', 'none');  $('#p1').css('display', 'block'); 
                    if(status=='AM'){ document.getElementById('p1').innerHTML= 'Mobile No.'; }
                }
                else { $('#t1').css('display', 'block'); $('#p1').css('display', 'none');  $('#c1').css('display', 'block'); if(status=='LM'){ document.getElementById('c1').innerHTML= 'LandMark'; }}
              });
            });
           </script>  ";        
    }
    
     public function submit(){
        $status = $this->input->post('status');
        $post['comment'] = $status."<br>".$this->input->post('comment');
        $id = $this->input->post('id');        
        $post['status'] = 'Pending';       
        $this->supportmodel->update('ndr',$post,$id);
        
        
        $data = $this->supportmodel->find('ndr',$id); 
        $num = $this->supportmodel->getRows('order_waybills',array('lrnum'=>$data->awb)); 
        if($num){
            $order = $this->supportmodel->search_col('order_waybills','panel',array('lrnum'=>$data->awb));
            if(strpos($order->panel, 'Bluedart')!==false){
                $api = $this->supportmodel->search_col('b2b-partner','apikey,username,jwt',array('title'=>$order->panel));  
                $micro_date = microtime();
                $date_array = explode(" ",$micro_date);
                $picktime = $date_array[1]*1000;
                if($status=='AM'){
                    $params= array(
                    'altreq'=>array('AWBNo'=>$data->awb,'AltInstRequestType'=>$status,'PreferDate'=>'/Date('.$picktime.')/','MobileNo'=>$this->input->post('comment')),
                    'Profile'=>array('LoginID'=>$api->username,'LicenceKey'=>$api->apikey,'Api_type'=>'S')
                  );
                }
                else if($status=='LM'){
                    $params= array(
                    'altreq'=>array('AWBNo'=>$data->awb,'AltInstRequestType'=>$status,'PreferDate'=>'/Date('.$picktime.')/','LandMark'=>$this->input->post('comment')),
                    'Profile'=>array('LoginID'=>$api->username,'LicenceKey'=>$api->apikey,'Api_type'=>'S')
                  );
                }
                else {
                  $params= array(
                    'altreq'=>array('AWBNo'=>$data->awb,'AltInstRequestType'=>$status,'PreferDate'=>'/Date('.$picktime.')/'),
                    'Profile'=>array('LoginID'=>$api->username,'LicenceKey'=>$api->apikey,'Api_type'=>'S')
                  );
                } 
                $data_json = json_encode($params); 
                $url= 'https://apigateway.bluedart.com/in/transportation/cust-instruction-update/v1/CustALTInstructionUpdate';
                $htoken = "JWTToken: ".$api->jwt;
                $output = $this->curl_post($url, '', $data_json,$htoken);  
               // print_r($output);           
            }
        }
        
        echo '<img src="'.base_url('assets/images/tick-green.jpg').'"><br>Successfully Updated.';
    }
}