<?php include("Secure.php");
class Ratecalculator extends Secure{
    function __construct() {
        parent::__construct();
     }
     
    public function index(){
        $title ='Rate Calculator';
        $this->upper($title);
        $data = $this->db->get_where('registration', ['id' => $this->session->userdata('login_id')])->row_array();
        $data['userData'] = $data;
        $this->load->view('rate_b2b',$data);
        $this->load->view('footer');
    }

    public function submit()	{
        $origin        = $this->input->post('origin');
        $destination   = $this->input->post('destination');
        $mode          = $this->input->post('mode'); // COD / Prepaid
        //$actual_weight = (float)$this->input->post('weight');
        $invoice_value = (float)$this->input->post('invoice');
        $cod_amount    = (float)$this->input->post('cod_amount');
        $insurance     = strtoupper(trim($this->input->post('insurance'))); // YES / NO
        $width  = $this->input->post('width');
        
        $length = $this->input->post('length');
        $height = $this->input->post('height');
        $actual_weight_arr     = $this->input->post('actual_weight');
        $volumetric_weight_arr = $this->input->post('volumetric_weight');
        $this->load->model('admin/Customer_weight_rates', 'weight_rates');
        $customerSlabs = $this->weight_rates->for_customer($this->session->userdata('login_id'));

        $count  = $this->input->post('count');
        $appointment_base_delhivery  = $this->input->post('abd');
        
        /* ---------- ZONE ---------- */
        echo '<div class="accordion" id="rateAccordion">';
        $zones = $this->supportmodel->getSaleZonesByPincode($origin, $destination);
        if (!$zones) {
            echo '<h5 style="color: #fff;">Pincode not serviceable<h3>';
            return;
        }

        $found_pincodes = array_column($zones, 'pincode');
       
        if (!in_array($origin, $found_pincodes)) {
             echo '<h5 style="color: #fff;">Origin pincode not serviceable<h3>';
            return;
        }

        if (!in_array($destination, $found_pincodes)) {
            echo '<h5 style="color: #fff;">Destination pincode not serviceable<h3>';
            return;
        }

        $origin_edl = 'N';
        $destination_edl = 'N';
        $zone1 = '';
        $zone2 = '';
        $destination_state = '';
        $services = $this->supportmodel->show_condition('service', 'ASC', ['status' => 1]);
        if (!$services) {
            echo '<h5 class="text-center text-danger">Service not found</h5>'; 
            return;
        }
        $bi = 0;
        $shipment_mode = strtoupper(trim($mode));
        $cod_charge = 0;
        $total_actual_weight   = 0;
        $total_charged_weight  = 0;

        for ($i = 0; $i < count($count); $i++) {
            $aw = isset($actual_weight_arr[$i]) ? (float)$actual_weight_arr[$i] : 0;
            $cw = isset($volumetric_weight_arr[$i]) ? (float)$volumetric_weight_arr[$i] : 0;
            if ($aw <= 0 && $cw <= 0) continue;
            $total_actual_weight  += $aw;
            $total_charged_weight += $cw;
        }

        /* FINAL WEIGHT */
        $shipment_weight = max($total_actual_weight, $total_charged_weight);

        $purchaseInput = $this->input->post();
        $purchaseCity = null;
        $purchaseInput['pincode1'] = $origin;
        $purchaseInput['pincode2'] = $destination;
        $purchaseInput['weight'] = $actual_weight_arr;
        foreach ($services as $service) {
            $zone1 = $zone2 = $destination_state = '';
            $origin_edl = $destination_edl = 'N';
            foreach ($zones as $z) {

                // ORIGIN
                if ($z->pincode == $origin && $z->service_id == $service->id) {
                    $zone1 = $z->sale_zone;
                    $origin_state = strtoupper(trim($z->state));

                    if ($z->oda == 1) {
                        $origin_edl = 'Y';
                    }
                }

                // DESTINATION
                if ($z->pincode == $destination && $z->service_id == $service->id) {
                    $zone2 = $z->sale_zone;
                    $destination_state = strtoupper(trim($z->state));

                    if ($z->oda == 1) {
                        $destination_edl = 'Y';
                    }
                }
            }

            $icon = ($service->mode == 'AIR') ? '<i class="fa fa-plane ms-1"></i>' : '<i class="fa fa-truck ms-1"></i>';
            $cs =  $this->supportmodel->customerServiceGet($service->id);
            
            if (!$cs) continue;
            $fuel_percent = (float) $cs->fuel_percent;
     
            /* ---------- DIMENSION ---------- */
    
            $rate = $this->price( $zone1, $zone2, trim(preg_replace('/\s+/', ' ', $service->name)), 'matrix', $this->session->userdata('login_id'));
            if ($rate <= 0) continue;

            $purchaseInput['state'] = $destination_state;
            $serviceQuote = $this->serviceFreightQuote($service, $this->session->userdata('login_id'), $shipment_weight, $rate, $cs, $customerSlabs, $purchaseInput, $purchaseCity);
            $slabs = $serviceQuote['slabs'];
            $charged_weight = $serviceQuote['weight'];
            $freight = $serviceQuote['freight'];
            
            $ras_states = array_map('strtoupper', ['Bihar','Jharkhand','Orissa','Odisha', 'Kerala', 'J&K', 'Jammu & Kashmir', 'Leh', 'Ladakh' ]);

            /* ---------- RATE MODIFIERS ---------- */
            $modifiers = $this->getRateModifierByServiceCustomer($service->id, $this->session->userdata('login_id'));

            $addon_total = 0;
            $gst_base    = $freight;
            $fsc_base    = $freight;
            $handling_applied = false;
            $oda_applied = false;

            $charges_html = '';

            $service_id = $service->id;

            foreach ($modifiers as $m) {  

                if ($m->status != 1) continue;
                if ($m->apply_on_order_creation != 1) continue;

                $charge_name = $m->charge_name;
             
                $allowed_pincodes = ['110020'];
                if (strtoupper(trim($m->charge_name)) == 'REVERSE PICKUP CHARGES' && !in_array(trim($origin), $allowed_pincodes)) {
                    continue;
                }

                if($charge_name == 'APPOINTMENT DELIVERY'){
                    if($appointment_base_delhivery != 'Yes'){
                        continue; // skip if not Yes
                    }
                }

                if ($charge_name === 'ODA') {
                    if ($oda_applied) continue;
                    if ($origin_edl !== 'Y' && $destination_edl !== 'Y') {
                        continue;
                    }
                }

                $mode_based = ['DIA','TDD','CRITICAL ( PASSPORT)','NFO','TBB(TOPAY)','COD','DOD'];

                if (in_array($charge_name, $mode_based)) {

                    if ($charge_name != $shipment_mode) {
                        continue;
                    }
                }
                                
                if ($m->charge_name === 'FOV - OWNERS RISK' && $insurance === 'YES') {
                    continue;
                }
                if ($m->charge_name === 'FOV - CARRIERS RISK' && $insurance === 'NO') {
                    continue;
                }
                
                $charge = 0;
                if ($charge_name === 'REMOTE AREA SURCHARGE (RAS)') {
                    if (!in_array(strtoupper($destination_state), $ras_states)) {
                        continue; // skip RAS if destination not allowed
                    }
                }

                if ($charge_name === 'GREEN TAX' && strtoupper($destination_state) !== 'DELHI') {
                    continue; // skip Green Tax if destination not Delhi
                }
                
                /* ================= FOV LOGIC ================= */

                if ($charge_name === "FOV - CARRIERS RISK" || $charge_name === "FOV - OWNERS RISK") {
                
                    // ---------- APPLY CONDITION ----------
                    
                    // Carrier Risk → only when insurance = YES
                    if ($charge_name === "FOV - CARRIERS RISK" && $insurance === 'NO') {
                        continue;
                    }
                
                    // Owner Risk → only when insurance = NO
                    if ($charge_name === "FOV - OWNERS RISK" && $insurance === 'YES') {
                        continue;
                    }
                
                    /* ---------- CALCULATION ---------- */
                
                    if ($m->percentage_on_freight > 0) {
                
                        // ALWAYS invoice pe %
                        $percent_charge = ($invoice_value * $m->percentage_on_freight) / 100;
                
                        if ($percent_charge > $m->min_amount) {
                            $charge = $percent_charge;
                        } else {
                            $charge = $m->min_amount;
                        }
                
                    } else {
                
                        // FIXED / MIN CASE
                        $charge = $m->min_amount;
                    }
                
                    $charge = round($charge, 2);
                
                    if ($charge <= 0) continue;
                
                    /* ---------- ADD ---------- */
                
                    $addon_total += $charge;
                    
                
                    if ($m->is_fsc_applicable_sales == 1) {
                        $fsc_base += $charge;
                    }
                
                    if ($m->is_gst_applicable == 1) {
                        $gst_base += $charge;
                    }
                
                    $charges_html .= '
                        <tr>
                            <td>'.$m->charge_name.'</td>
                            <td class="text-end">₹'.number_format($charge,2).'</td>
                        </tr>';
                
                    continue;
                }

              
                  /* ---------- HANDLING CHARGES RULE ---------- */
                    if (strpos($m->charge_name, 'HANDLING') !== false) {

                    if ($handling_applied) continue;
                  
                    $charge = 0;
                    $apply_handling = false;

                    foreach ($count as $i => $qty) {

                        // echo $m->charge_name;
                        // echo '<b>';

                        if ($qty <= 0) continue;

                        $aw = isset($actual_weight_arr[$i]) ? (float)$actual_weight_arr[$i] : 0;
                        $vw = isset($volumetric_weight_arr[$i]) ? (float)$volumetric_weight_arr[$i] : 0;

                        if ($aw <= 0 && $vw <= 0) continue;

                        /* ================= PER BOX ================= */
                         $per_box_actual = $aw / $qty;
                    
                         $per_box_vol    = $vw / $qty;
                       
                        $per_box_weight = max($per_box_actual, $per_box_vol);

                        /* ================= DIMENSION CHECK ================= */
                        $min_dim = (float)$m->min_dimension;
                        $max_dim = (float)$m->max_dimension;
                        $min_vol = (float)$m->min_volume_weight;
                        $max_vol = (float)$m->max_volume_weight;

                         $min_per = (float)$m->min_per_box_actual_weight;
                         $max_per = (float)$m->max_per_box_actual_weight;

                         $w = isset($width[$i]) ? (float)$width[$i] : 0;
                       
                         $l = isset($length[$i]) ? (float)$length[$i] : 0;
                       
                        $h = isset($height[$i]) ? (float)$height[$i] : 0;
                       

                        $dimension_match = true;

                        if (!($min_dim == 0 && $max_dim == 0)) {

                          $max_dimension_value = max($w, $l, $h);

                         $dimension_match = ($max_dimension_value >= $min_dim && $max_dimension_value <= $max_dim);
                        
                        }

                  
                // if (!$dimension_match) continue;
                        /* ================= SLAB PRIORITY ================= */

                       $matched = false;


                        /* ================= SELECT WEIGHT ================= */
                        $use_weight = 0;
                        /*

                        // 👉 agar dimension hai → per box
                        if (!($min_dim == 0 && $max_dim == 0)) {

                            $use_weight = $per_box_vol;

                        } else {
                           
                            $use_weight = $per_box_actual;
                        }
                        //echo $use_weight;
                       // echo '<br>';
                       */
                        $matched = false;

                        /* ===== PRIORITY 1: PER BOX ACTUAL ===== */
                        if (!($min_per == 0 && $max_per == 0)) {

                            if ($per_box_weight >= $min_per && $per_box_weight <= $max_per) {
                                $matched = true;
                            } 
                        }

                        /* ===== PRIORITY 2: VOLUME ===== */
                        if (!$matched && !($min_vol == 0 && $max_vol == 0)) {

                            if ($per_box_weight >= $min_vol && $per_box_weight <= $max_vol) {
                                $matched = true;
                            }
                        }

                        /* ===== PRIORITY 3: DIMENSION ONLY (NEW) ===== */
                        if (!$matched && !($min_dim == 0 && $max_dim == 0)) {

                            if ($dimension_match) {
                                $matched = true;
                            }
                        }
                 
                        if (!$matched) continue;

                        /* ================= MATCH ================= */
                        $apply_handling = true;

                            switch ((int)$m->rate_mod) {

                                case 1:
                                    $charge = $m->fixed_amount * $qty;
                                    break;

                                case 2:
                                    $charge = $use_weight * $m->fixed_amount;
                                    break;

                                case 3:
                                    $charge = ceil($use_weight * 2) * $m->fixed_amount;
                                    break;

                                case 6:
                                    $charge = $m->fixed_amount;
                                    break;

                                default:
                                    $charge = $m->fixed_amount * $qty;
                            }

                    }

                    if (!$apply_handling) continue;

                    $charge = round($charge, 2);
                    if ($charge <= 0) continue;

                    $handling_applied = true;
                }


                /* ---------- NORMAL CHARGES ---------- */
                elseif (in_array(strtoupper(trim($charge_name)), ['PSS', 'EFSS'], true) && $m->percentage_on_freight > 0) {
                    $charge = $freight * $m->percentage_on_freight / 100;
                } else {
                   
                        switch ((int)$m->rate_mod) {

                            case 1: // PER PCS
                                $charge = $m->fixed_amount * array_sum($count);
                                break;

                            case 2: // PER KG
                                $charge = $charged_weight * $m->fixed_amount;
                                break;

                            case 3: // PER HALF KG
                                $charge = ceil($charged_weight * 2) * $m->fixed_amount;
                                break;

                            case 6: // PER AWB
                                $charge = $m->fixed_amount;
                                break;

                            default:
                                $charge = $m->fixed_amount;
                        }

                    
                }   
                //echo $charge;
                /* ================= DISTANCE BASED ODA ================= */
                if ($m->min_amount > 0 && $charge < $m->min_amount) {
                    $charge = $m->min_amount;
                }

                $charge = round($charge, 2);
                if ($charge <= 0) continue;
                

                $addon_total += $charge;
                
                // 🔥 ONLY THIS ADD
                if ($charge_name === 'ODA') {
                    $oda_applied = true;
                }

                if ($m->is_fsc_applicable_sales == 1) {
                    $fsc_base += $charge;
                }

                if ($m->is_gst_applicable == 1) {
                    $gst_base += $charge;
                }

                $charges_html .= '
                    <tr>
                        <td>'.$m->charge_name.'</td>
                        <td class="text-end">₹'.number_format($charge,2).'</td>
                    </tr>';
            }
            /* ---------- FUEL SURCHARGE ---------- */
            $fuel_charge = 0;
            if ($fuel_percent > 0) {
                $fuel_charge = round(($fsc_base * $fuel_percent) / 100, 2);
                $gst_base += $fuel_charge;
            }

            /* ---------- GST ---------- */
            // $gst = round(($gst_base * 18) / 100, 2);

            // if ($mode == 'COD' && $cod_amount > 0) {
            //     $cod_charge = $cod_amount;
            // }
            
            $cod_charge = 0;
            if ($mode == 'COD' && $cod_amount > 0) {
                $cod_charge = $cod_amount;
                $gst_base += $cod_charge;
            }

            /* ---------- GST ---------- */
            $gst = round(($gst_base * 18) / 100, 2);

            /* ---------- GRAND TOTAL ---------- */
            $grand_total = round($freight + $addon_total + $fuel_charge + $gst + $cod_charge, 2);

            /* ---------- VIEW  ---------- */
            // <tr><td>Zone</td><td class="text-end">'.$zone1. '→' .$zone2.'</td></tr>
            echo '
                <div class="card mb-3">
                    <div class="card-header" data-bs-toggle="collapse" data-bs-target="#collapse'.$bi.'">
                        <strong>'.$service->name.'</strong> '.$icon.'
                        <span class="float-end">₹'.number_format($grand_total,2).'</span>
                    </div>

                    <div id="collapse'.$bi.'" class="collapse">
                        <div class="card-body">
                            <table class="table table-sm">
                                <tr><td>Charged Weight</td><td class="text-end">'.$charged_weight.' kg</td></tr>
                                '.($slabs ? '' : '<tr><td>Rate</td><td class="text-end">₹'.$rate.'</td></tr>').'
                                <tr><td>Freight</td><td class="text-end">₹'.number_format($freight,2).'</td></tr>
                                '.$charges_html.'
                                <tr><td>Fuel Surcharge</td><td class="text-end">₹'.number_format($fuel_charge,2).'</td></tr>
                                <tr><td>GST</td><td class="text-end">₹'.number_format($gst,2).'</td></tr>
                                <tr class="fw-bold">
                                    <td>Grand Total</td>
                                    <td class="text-end">₹'.number_format($grand_total,2).'</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>';
                $bi++;
            }
        echo '</div>';
    }

    
    public function price_list(){
        $title ='Price List';
        $this->upper($title);
        $data=array(); 

       $data['matrix']= $this->user->matrix;
       $login_id =  $this->session->userdata('login_id');

      $data['matrix_charge']= function($panel){
          return $this->divisor($panel,$this->session->userdata('login_id'));
      };
      $data['price']= function($panel,$table){
         $num = $this->supportmodel->getRows($table,array('login_id'=> $this->session->userdata('login_id'),'panel'=>$panel));
         if($num>0){$condition = "login_id='".$this->session->userdata('login_id')."'  and panel='".$panel."'";}
         else {$condition ="panel='".$panel."' and login_id=''";}
         return $this->supportmodel->show_condition($table,'ASC',$condition);
      };

      $data['dfuel'] = '';
      $data['minimum']= function($panel){
         $min = $this->mincost($panel,$this->session->userdata('login_id'));
         return $min;
      };
      $data['suffix']= $this->suffix($this->session->userdata('login_id'));
      /*----------  B2C      ------------*/
      $data['partner_info'] = function($id){ return $this->supportmodel->find('partner',$id); };
      $data['info'] = function($id){
          $p=  $this->supportmodel->show_condition('zone','ASC',array('partner_id'=>$id,'login_id'=>$this->session->userdata('login_id')));
          if($p){ return $p;}
          else { return $this->supportmodel->show_condition('zone','ASC',array('partner_id'=>$id,'login_id'=>''));}
      };

      $data['b2cfuel'] = function ($partner){
          $b2cfuel = $this->supportmodel->search('b2cfuel',array('login_id'=>$this->session->userdata('login_id'),'partner'=>$partner));
          if(!empty($b2cfuel)){$fuel= $b2cfuel->per;}
          else {$fuel='';}
          return $fuel;
       };
       $data['b2b'] = function ($partner){
          return $this->supportmodel->getRows('b2b-partner',"title like '%".$partner."%'");
       };

        $data['service_list'] =  $this->supportmodel->show_condition('service','ASC',array('status'=>1));

        $road_rows = $this->supportmodel->show_condition('matrix','ASC',array('login_id'=>$this->session->userdata('login_id')));

        if(empty($road_rows)){
              $road_rows = $this->supportmodel->show('matrix','ASC');
        }

        $matrix = [];
        foreach ($road_rows as $r) {
            $matrix[$r->panel][] = $r;  
        }

        $data['matrix_zone'] = $matrix;
    
        $data['overweight_modifiers'] = $this->supportmodel->get_overweight_by_service($login_id);   

        $this->load->view('price_list',$data);
        $this->load->view('footer');
    }
}
