<?php include 'Secure.php';
class Serviceability extends Secure{
    function __construct() {
        parent::__construct();
    }

    public function index(){
        $this->upper('Serviceability');
        $this->load->view('pincodes');
        $this->load->view('footer');
    }
    
    public function search()
    {
        $pincode = $this->input->post('pincode');

        $this->db->select('sp.*, s.name as service_name, v.name as vendor_name');
        $this->db->from('sales_pincode sp');
        $this->db->join('service s', 's.id = sp.service_id', 'left');
        $this->db->join('vendor v', 'v.id = s.vendor', 'left');
        $this->db->where('sp.pincode', $pincode);

        $query = $this->db->get();
        $results = $query->result();

        if (!empty($results)) {

            foreach ($results as $row) {

                // ODA Status
                if ($row->oda == 1) {
                    $oda_icon = 'fa-check-circle';
                    $oda_btn  = 'btn-danger';
                    $name      = 'ODA';
                } else {
                    $oda_icon = '';
                    $oda_btn  = 'btn-success';
                    $name      = 'REGULAR';
                }

                // Default Logo
                $img = '';

                $vendor = strtoupper(trim($row->vendor_name));

                if (strpos($vendor, 'BLUEDART') !== false) {
                    $img = 'assets/images/partner_logo/Bluedart.png';
                } elseif (strpos($vendor, 'CRITICAL') !== false) {
                    $img = 'assets/images/partner_logo/criticalog.png';
                } elseif (strpos($vendor, 'XPRESSBEES') !== false) {
                    $img = 'assets/images/partner_logo/xpessbees.png';
                } elseif (strpos($vendor, 'DELHIVERY') !== false) {
                    $img = 'assets/images/partner_logo/deliverey.png';
                }

                echo '
                <div class="row align-items-center mb-4 p-3 border-bottom">

                    <!-- Service Name -->
                    <div class="col-md-3 col-12 text-center mb-2">
                        <h6 class="mb-0">'.strtoupper($row->service_name).'</h6>
                    </div>

                    <!-- Vendor Logo -->
                    <div class="col-md-2 col-12 text-center mb-2">
                        <img src="'.base_url($img).'"
                            alt="'.$row->vendor_name.'"
                            style="max-height:50px; max-width:120px;">
                    </div>

                    <!-- Vendor Name -->
                    <div class="col-md-3 col-12 text-center mb-2">
                        <h6 class="mb-0">'.strtoupper($row->vendor_name).'</h6>
                    </div>

                    <!-- Serviceability -->
                    <div class="col-md-2 col-6 text-center">
                        <button class="btn btn-success rounded-pill">
                            SERVICEABLE
                            <i class="fa-solid fa-check-circle"></i>
                        </button>
                    </div>

                    <!-- ODA/Regular -->
                    <div class="col-md-2 col-6 text-center">
                        <button class="btn '.$oda_btn.' rounded-pill">
                            '.$name.'
                            '.(!empty($oda_icon) ? '<i class="fa-solid '.$oda_icon.'"></i>' : '').'
                        </button>
                    </div>

                </div>';
            }

        } else {
            echo '<div class="text-center text-danger">Pincode not serviceable</div>';
        }
    }
    
    public function report()
    {
        echo '<table class="table table-bordered" id="report">
                <tr>
                    <th>Pincode</th>
                    <th>State</th>
                    <th>Service</th>
                    <th>ODA</th>
                </tr>';
    
        // JOIN query
        $this->db->select('sp.pincode, sp.state, sp.oda, s.name');
        $this->db->from('sales_pincode sp');
        $this->db->join('service s', 's.id = sp.service_id', 'left');
        $this->db->order_by('sp.pincode', 'ASC');
    
        $query = $this->db->get();
        $results = $query->result();
    
        foreach ($results as $row) {
    
            // ODA logic
            if ($row->oda === '1' || $row->oda == 1) {
                $oda = 'Yes';
            } elseif ($row->oda === '0' || $row->oda == 0) {
                $oda = 'No';
            } else {
                $oda = '';
            }
    
            echo '<tr>
                    <td>'.$row->pincode.'</td>
                    <td>'.$row->state.'</td>
                    <td>'.$row->name.'</td>
                    <td>'.$oda.'</td>
                  </tr>';
        }
    
        echo '</table>';
    
        // CSV export
        $this->csv('sales_pincode_report');
    }


    // public function search(){
    //     $pincode = $this->input->post('pincode');
    //     $arr1 = $this->user->panel;
    //     if($this->user->panel_count==2){ $arr1.=',Cargo'; }
    //     else if($this->user->panel_count==4){ $arr1.',Dense'; }
    //     else if($this->user->panel_count==5){ $arr1.=',Cargo,Dense'; }
    //     else if($this->user->panel_count==3){$arr1.=',Cargo,Dense';}
    //     if($this->user->panel!='Delhivery Lite'){ $arr1.=',Lite'; }
    //     $arr = explode(',', $arr1);
    //     $apiurl = base_url("api/truxapi/pincode/{$pincode}");
    //     $output = $this->curl_get($apiurl, '');

    //     if(is_array($output) && array_key_exists("status",$output) && $output['status']){
    //         foreach ($output['data'] as $key){
    //             if($key['oda']=='Yes'){$oda = 'fa-check-circle';}  else { $oda = 'fa-circle-xmark';}
    //             echo '
    //                 <div class="row mb-4 ">
    //                   <div class="col-md-3">
    //                     <div class="text-center"> <img src="'.$key['image'].'" style="height:50px"> <h6>'.$key['title'].'</h6></div>
    //                   </div>
    //                   <div class="col-md-3 my-2">
    //                     <div class="p-3 rounded" style="border: 1px dashed #000">
    //                       <h6 class="mb-2" style="color: ">Center</h6>
    //                       <h5>'.$key['center'].'</h5>
    //                     </div>
    //                   </div>
    //                   <div class="col-md-1">
    //                      <div class="line-pincode"></div>
    //                   </div>
    //                   <div class="col-md-3 col-7">
    //                     <div class="text-center">
    //                       <button class="btn btn-success rounded-pill">Serviceability <i class="fa-solid fa-check-circle"></i> </button>
    //                     </div>
    //                   </div>
    //                   <div class="col-md-2 col-5">
    //                     <div class="text-center">
    //                      <button class="btn btn-danger rounded-pill">ODA <i class="fa-solid '.$oda.'"></i> </button>
    //                     </div>
    //                   </div>
    //                 </div>';
    //                  }
    //              }
    // }
//     public function report(){
//         echo '<table class="table table-bordered" id="report">
//                 <tr><th>Pincode</th>
//                     <th>City </th>
//                     <th>State</th>
//                     <th>Dispatched Center</th>
//                     <th>ODA (Delhivery Dense)</th>
//                     <th>Serviceablity (Delhivery Dense)</th>
//                     <th>ODA (Delhivery Cargo)</th>
//                     <th>Serviceablity (Delhivery Cargo)</th>
//                     <th>ODA (Delhivery Lite)</th>
//                     <th>Serviceablity (Delhivery Lite)</th>
//                 </tr>';
//         $key = $this->supportmodel->show_condition('pincodes','ASC');
//         foreach ($key as $key){
//         echo '<tr>
//                     <td>'.$key->pincode.'</td>
//                     <td>'.str_replace(',',' ',$key->city).'</td>
//                     <td>'.str_replace(',',' ',$key->state).'</td>
//                     <td>'.str_replace(',',' ',$key->center).'</td>
//                     <td>'.$key->oda10.'</td>
//                     <td>'.$key->status10.'</td>
//                     <td>'.$key->oda8.'</td>
//                     <td>'.$key->status8.'</td>
//                     <td>'.$key->oda6.'</td>
//                     <td>'.$key->status6.'</td>
//                 </tr>  ';
//         }
//          echo '</table>';
//         $this->csv('pincodes_list');
//   }
}