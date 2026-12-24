<?php
trait ServiceSalesQuote
{
    protected function serviceSalesQuote($serviceId, $customerId, $freight, $charged_weight, $fuel_percent, $destination_state, $origin_edl, $destination_edl, array $input)
    {
        $origin = $input['origin'];
        $mode = $input['mode'];
        $shipment_mode = strtoupper(trim($mode));
        $invoice_value = (float)$input['invoice'];
        $cod_amount = (float)($input['cod_amount'] ?? 0);
        $insurance = strtoupper(trim($input['insurance'] ?? 'No'));
        $appointment_base_delhivery = $input['abd'] ?? 'No';
        $count = $input['count'];
        $actual_weight_arr = $input['actual_weight'];
        $volumetric_weight_arr = $input['volumetric_weight'];
        $length = $input['length'];
        $width = $input['width'];
        $height = $input['height'];
        $ras_states = array_map('strtoupper', ['Bihar','Jharkhand','Orissa','Odisha', 'Kerala', 'J&K', 'Jammu & Kashmir', 'Leh', 'Ladakh' ]);

        /* ---------- RATE MODIFIERS ---------- */
        $modifiers = $this->getRateModifierByServiceCustomer($serviceId, $customerId);
        // echo '<pre>';
        // print_r($modifiers);
        // die();

        $addon_total = 0;
        $gst_base    = $freight;
        $fsc_base    = $freight;
        $handling_applied = false;
        $oda_applied = false;

        $charges = [];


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
            
                $charges[] = ['label'=>$m->charge_name, 'amount'=>$charge];
            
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

            $charges[] = ['label'=>$m->charge_name, 'amount'=>$charge];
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

        return compact('grand_total', 'fuel_charge', 'gst', 'charges', 'cod_charge', 'freight', 'charged_weight');
    }
}
