<?php include 'Secure.php';
class Pincode_serviceability extends Secure{
    function __construct() {
        parent::__construct();
    }
    
    public function index(){   
        $this->upper('Serviceability');
        $this->load->view('pincodes');
        $this->load->view('footer');
    }
    
    public function search(){
        $pincode = $this->input->post('pincode'); 
        $arr1 = $this->user->panel;
        if($this->user->panel_count==2){ $arr1.=',Cargo'; }
        else if($this->user->panel_count==4){ $arr1.',Dense'; }
        else if($this->user->panel_count==5){ $arr1.=',Cargo,Dense'; } 
        else if($this->user->panel_count==3){$arr1.=',Cargo,Dense';}
        if($this->user->panel!='Delhivery Lite'){ $arr1.=',Lite'; }
        $arr = explode(',', $arr1);        
        $apiurl = base_url("api/truxapi/search/{$pincode}");
        $output = $this->curl_get($apiurl, '');  
       
        if(is_array($output) && array_key_exists("status",$output) && $output['status']){
                foreach ($output['data'] as $key){
                    if($key['oda']=='Yes'){$oda = 'fa-check-circle';}  else { $oda = 'fa-circle-xmark';}
                    echo '
                        <div class="row mb-4 ">
                        <div class="col-md-3">
                            <h6 style="margin-top: 34px;"><b>'.$key['title'].'</b></h6>
                        </div>
                        <div class="col-md-3 my-2">
                            <div class="p-3 rounded" style="border: 1px dashed #000">
                            <h6 class="mb-2" style="color: ">Center</h6>
                            <h5>'.$key['center'].'</h5>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="line-pincode"></div>
                        </div>
                        <div class="col-md-3 col-7">
                            <div class="text-center">
                            <button class="btn btn-success rounded-pill">Serviceability <i class="fa-solid fa-check-circle"></i> </button>
                            </div>
                        </div>  
                        <div class="col-md-2 col-5">
                            <div class="text-center">
                            <button class="btn btn-danger rounded-pill">ODA <i class="fa-solid '.$oda.'"></i> </button>
                            </div>
                        </div>
                        </div>';  
                        }
                 }                           
    }
    public function report(){
        echo '<table class="table table-bordered" id="report">
                <tr><th>Pincode</th>
                    <th>City </th>
                    <th>State</th>
                    <th>Dispatched Center</th>
                    <th>ODA (Delhivery Dense)</th>
                    <th>Serviceablity (Delhivery Dense)</th>
                    <th>ODA (Delhivery Cargo)</th>
                    <th>Serviceablity (Delhivery Cargo)</th>
                    <th>ODA (Delhivery Lite)</th>
                    <th>Serviceablity (Delhivery Lite)</th> 
                </tr>'; 
        $key = $this->supportmodel->show_condition('pincodes','ASC'); 
        foreach ($key as $key){ 
        echo '<tr> 
                    <td>'.$key->pincode.'</td>
                    <td>'.str_replace(',',' ',$key->city).'</td>
                    <td>'.str_replace(',',' ',$key->state).'</td>
                    <td>'.str_replace(',',' ',$key->center).'</td>
                    <td>'.$key->oda10.'</td>
                    <td>'.$key->status10.'</td>  
                    <td>'.$key->oda8.'</td>
                    <td>'.$key->status8.'</td>  
                    <td>'.$key->oda6.'</td>
                    <td>'.$key->status6.'</td>      
                </tr>  ';
        }
         echo '</table>';        
        $this->csv('pincodes_list');       
   }     
}