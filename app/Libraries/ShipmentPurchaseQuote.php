<?php
namespace App\Libraries;
use RuntimeException;
trait ShipmentPurchaseQuote
{

    protected function serviceFreightQuote($service, $customerId, $shipmentWeight, $salesRate, $cs, $customerSlabs, array $input, &$city)
    {
        $vendors = $this->getVendorsByService($service->id);
        $mode = $service->mode;
        if ($vendors && count(array_filter($vendors, static function ($vendor) {
            return ($vendor->bluedart_product_code ?? null) === 'D';
        })) === count($vendors)) {
            $mode = 'DP';
        }
        $slabs = $this->weight_rates->rows_for_mode($customerSlabs, $mode);
        $minimum = $slabs[0] ?? [];
        $charged = max($shipmentWeight, (float)($minimum['on_addition'] ?? $cs->min_weight));
        $result = ['name'=>$service->name, 'rows'=>[], 'unpriced'=>[], 'message'=>'No vendor purchase rate available.'];
        $actual = array_sum($input['weight']);
        $cube = 0;
        foreach ($input['count'] as $i=>$qty) {
            $cube += (int)$qty * (float)($input['length'][$i] ?? 0) * (float)($input['width'][$i] ?? 0) * (float)($input['height'][$i] ?? 0);
        }
        foreach ($vendors as $vendor) {
            if (stripos($vendor->name,'Xpressbees') !== false && strtoupper(trim($service->mode)) === 'AIR') {
                $result['unpriced'][] = ['vendor'=>$vendor,'reason'=>'Air service unavailable'];
                continue;
            }
            $dtdc = stripos($vendor->name,'DTDC') !== false;
            if ($dtdc) {
                if ($city === null) $city = $this->getState($input['pincode1'])['city'];
                $div = strtoupper($service->mode) === 'AIR' ? $vendor->air_divisor : $vendor->sfc_divisor;
                try {
                    $rate = $this->dtdc_quote($city,$input['pincode2'],$service->mode,max($actual,$cube/($div > 0 ? $div : 5000),(float)$vendor->min_weight));
                } catch (RuntimeException $e) {
                    $result['unpriced'][] = ['vendor'=>$vendor,'reason'=>$e->getMessage()];
                    continue;
                }
                $vendorFreight = max($rate['freight'],(float)$vendor->min_freight);
                $cost = round($vendorFreight*(1+$rate['fuel_percent']/100),2);
            } else {
                $cost = $this->vendorMatrixCost($vendor,$customerId,$charged,$input,$vendorFreight);
            }
            if ($cost !== null) $result['rows'][] = ['vendor'=>$vendor,'cost'=>$cost,'freight'=>$vendorFreight,'dtdc'=>$dtdc];
            else $result['unpriced'][] = ['vendor'=>$vendor,'reason'=>'Purchase rate unavailable'];
        }
        usort($result['rows'],static function ($a,$b) {
            return ($a['cost'] <=> $b['cost']) ?: ($a['vendor']->id <=> $b['vendor']->id);
        });
        $result['weight'] = $charged;
        $result['slabs'] = $slabs;
        $result['freight'] = max(round($charged*$salesRate, 2), (float)($minimum['rate'] ?? 0), (float)($result['rows'][0]['freight'] ?? 0));
        return $result;
    }

    protected function vendorMatrixCost($vendor, $customerId, $charged_weight, array $input, &$vendorFreight = null)
    {
        $pincode1 = $input['pincode1'];
        $pincode2 = $input['pincode2'];
        $count = $input['count'];
        $length = $input['length'];
        $width = $input['width'];
        $height = $input['height'];
        $actual_weight_arr = $input['weight'] ?? $input['weight_slab'] ?? [];
        $volumetric_weight_arr = $input['volumetric_weight'] ?? [];
        $total_boxes = array_sum($count);
        $mode_based = ['DIA','TDD','CRITICAL ( PASSPORT)','NFO','TBB(TOPAY)','COD','DOD'];
        $shipment_mode = strtoupper(trim($input['mode'] ?? ''));
        $insurance = strtoupper(trim($input['insurance'] ?? 'No'));
        $appointment_base_delhivery = $input['abd'] ?? 'No';
        $destination_state = strtoupper(trim($input['state'] ?? ''));
        $origin_edl = $destination_edl = 'N';
        $vendor_rate = 0;

        /* -------- BLUEDART RATE -------- */
        $edl_distance = 0;

        if (strpos(strtoupper($vendor->name), 'BLUEDART') !== false) {

            $vendor_rate = 0;

            if (in_array(strtoupper(trim($vendor->service_mode)), ['ROAD','SURFACE'], true)) {
                $panel = 'bluedart_surface';
            }else{
                $panel = 'bluedart_air';
            }

            $check_origin = $this->supportmodel->search($panel, ['pincode' => $pincode1]);
            $check_dest   = $this->supportmodel->search($panel, ['pincode' =>  $pincode2]);

            if (!$check_origin || !$check_dest) {
                return null;
            }

            if (in_array(strtoupper(trim($vendor->service_mode)), ['ROAD','SURFACE'], true)) {
                $origin_edl      = ($check_origin->eld_sfc == 1) ? 'Y' : 'N';
                $destination_edl = ($check_dest->eld_sfc == 1) ? 'Y' : 'N';
            } else {
                $origin_edl      = ($check_origin->edl_apex == 'EDL') ? 'Y' : 'N';
                $destination_edl = ($check_dest->edl_apex == 'EDL') ? 'Y' : 'N';
            }

            $bd_zone1 = $check_origin->purchase_zone;
            $bd_zone2 = $check_dest->purchase_zone;

             $vendor_rate = $this->bluedartAccountPrice($bd_zone1, $bd_zone2, $vendor, $panel, $customerId);

        }

        /* -------- DELHIVERY RATE -------- */

        if (stripos($vendor->name, 'DELHIVERY') !== false) {
               $vendor_rate = 0;
                $check_origin = $this->supportmodel->search('delhivery_pincode', ['pincode' => $pincode1]);
                $check_dest = $this->supportmodel->search('delhivery_pincode', ['pincode' => $pincode2]);

                if (!$check_origin || !$check_dest) {
                    return null;
                }
                    $bd_zone1 = $check_origin->zone;
                    $bd_zone2 = $check_dest->zone;

            $vendor_rate = $this->price($bd_zone1, $bd_zone2,'Delhivery','delhivery_price',$customerId);
        }
        /* -------- Critical RATE -------- */
        if (stripos($vendor->name, 'CRITICAL') !== false) {
            $vendor_rate = 0;

            $check_origin = $this->supportmodel->search('criticalog_pins', ['pincode' => $pincode1]);
            $check_dest = $this->supportmodel->search('criticalog_pins', ['pincode' => $pincode2]);

            if (!$check_origin || !$check_dest) {
                return null;
            }

            $bd_zone1 = $check_origin->sale_zone;
            $bd_zone2 = $check_dest->sale_zone;

            $vendor_rate = $this->price($bd_zone1, $bd_zone2,'Critical Log','critical_log_price',$customerId);
        }

        if (stripos($vendor->name, 'Xpressbees') !== false) {

            $vendor_rate = 0;

            $check_origin = $this->supportmodel->search('xpressbees_pincode', ['pincode' => $pincode1]);
            $check_dest = $this->supportmodel->search('xpressbees_pincode', ['pincode' => $pincode2]);

            if (!$check_origin || !$check_dest) {
                return null;
            }

            $bd_zone1 = $check_origin->sale_zone;
            $bd_zone2 = $check_dest->sale_zone;

            $vendor_rate = $this->price($bd_zone1, $bd_zone2,'Xpressbees','xpressbees_price',$customerId);
        }

        if ($vendor_rate <= 0) {
            return null; // skip vendor
        }

        $vendor_weight = $charged_weight;

        if ($vendor->min_weight > 0 && $vendor_weight < $vendor->min_weight) {
            $vendor_weight = $vendor->min_weight;
        }

        /* ================= FREIGHT ================= */

         $vendor_freight = round($vendor_weight * $vendor_rate, 2);

        if ($vendor->min_freight > 0 && $vendor_freight < $vendor->min_freight) {
            $vendor_freight = $vendor->min_freight;
        }

        /* ================= VENDOR MODIFIER ================= */

        $vendor_modifiers = $this->supportmodel->getVendorRateModifier($vendor->id);

        $vendor_addon     = 0;
        $handling_applied = false;

        foreach ($vendor_modifiers as $vm) {

            if ($vm->status != 1) continue;
            if (($vm->apply_on_order_creation ?? 0) != 1) continue;

            $charge_name = $vm->charge_name;

            if (in_array($vm->charge_name, $mode_based)) {

                if ($vm->charge_name != $shipment_mode) {
                    continue;
                }
            }
            if($vm->charge_name == 'APPOINTMENT DELIVERY'){
                if($appointment_base_delhivery != 'Yes'){
                    continue; // skip if not Yes
                }
            }
            if ($vm->charge_name === 'FOV - OWNERS RISK' && $insurance === 'YES') {
                continue;
            }
            if ($vm->charge_name === 'FOV - CARRIERS RISK' && $insurance === 'NO') {
                continue;
            }
            $allowed_pincodes = ['110020'];

            if (strtoupper(trim($vm->charge_name)) == 'REVERSE PICKUP CHARGES' && !in_array(trim($pincode1), $allowed_pincodes)) {
                continue;
            }


            $charge = 0;

            /* ================= ODA ================= */

            if (strtoupper($vm->charge_name) === 'ODA') {

                $apply_oda = false;

                if ($vm->is_origin_oda == 1 && $origin_edl === 'Y') {
                    $apply_oda = true;
                }

                if ($vm->is_destination_oda == 1 && $destination_edl === 'Y') {
                    $apply_oda = true;
                }

                if ($apply_oda) {

                    if (strtoupper($vendor->name) === 'BLUEDART') {

                        $charge = $this->supportmodel->getBlueDartOdaCharge($edl_distance,$vendor_weight,$destination_state);

                    } else {
                                switch ((int)$vm->rate_mod) {
                                case 1:
                                    $charge = $vm->fixed_amount * $total_boxes;
                                    break;

                                case 2:
                                    $charge = $charged_weight * $vm->fixed_amount;
                                    break;

                                case 3:
                                    $charge = ceil($charged_weight * 2) * $vm->fixed_amount;
                                    break;

                                case 6:
                                    $charge = $vm->fixed_amount;
                                    break;

                                default:
                                    $charge = $vm->fixed_amount;
                            }
                    }

                    if ($vm->min_amount > 0 && $charge < $vm->min_amount) {
                        $charge = $vm->min_amount;
                    }

                    $charge = round($charge, 2);

                    if ($charge > 0) {
                        $vendor_addon += $charge;
                    }
                }

                continue;
            }



            if (strpos($vm->charge_name, 'HANDLING') !== false) {
                if ($handling_applied) continue;

                $charge = 0;
                $apply_handling = false;

                foreach ($count as $i => $qty) {

                    if ($qty <= 0) continue;

                    $aw = isset($actual_weight_arr[$i]) ? (float)$actual_weight_arr[$i] : 0;
                    $vw = isset($volumetric_weight_arr[$i]) ? (float)$volumetric_weight_arr[$i] : 0;

                    if ($aw <= 0 && $vw <= 0) continue;

                    /* ================= PER BOX ================= */
                     $per_box_actual = $aw / $qty;

                     $per_box_vol    = $vw / $qty;

                    $per_box_weight = max($per_box_actual, $per_box_vol);

                    /* ================= DIMENSION CHECK ================= */
                    $min_dim = (float)$vm->min_dimension;
                    $max_dim = (float)$vm->max_dimension;
                    $min_vol = (float)$vm->min_volume_weight;
                    $max_vol = (float)$vm->max_volume_weight;

                     $min_per = (float)$vm->min_per_box_actual_weight;
                     $max_per = (float)$vm->max_per_box_actual_weight;

                     $w = isset($width[$i]) ? (float)$width[$i] : 0;

                     $l = isset($length[$i]) ? (float)$length[$i] : 0;

                    $h = isset($height[$i]) ? (float)$height[$i] : 0;


                    $dimension_match = true;

                    if (!($min_dim == 0 && $max_dim == 0)) {

                      $max_dimension_value = max($w, $l, $h);

                     $dimension_match = ($max_dimension_value >= $min_dim && $max_dimension_value <= $max_dim);

                    }

                   $matched = false;

                    $use_weight = 0;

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

                        switch ((int)$vm->rate_mod) {

                            case 1:
                                $charge = $vm->fixed_amount * $qty;
                                break;

                            case 2:
                                $charge = $use_weight * $vm->fixed_amount;
                                break;

                            case 3:
                                $charge = ceil($use_weight * 2) * $vm->fixed_amount;
                                break;

                            case 6:
                                $charge = $vm->fixed_amount;
                                break;

                            default:
                                $charge = $vm->fixed_amount * $qty;
                        }

                }

                if (!$apply_handling) continue;

                $charge = round($charge, 2);
                if ($charge <= 0) continue;

                $handling_applied = true;

            }

            /* ================= NORMAL CHARGES ================= */

            else {

                switch ((int)$vm->rate_mod) {

                    case 1:
                    $charge = $vm->fixed_amount * array_sum($count);
                    break;

                    case 2:
                    $charge = $vendor_weight * $vm->fixed_amount;
                    break;

                    case 3:
                    $charge = ceil($vendor_weight * 2) * $vm->fixed_amount;
                    break;

                    case 6:
                    $charge = $vm->fixed_amount;
                    break;

                    default:
                    $charge = $vm->fixed_amount;
                }

                if ($vm->percentage_on_freight > 0) {
                    $charge += ($vendor_freight * $vm->percentage_on_freight) / 100;
                }
            }

            if ($vm->min_amount > 0 && $charge < $vm->min_amount) {
                $charge = $vm->min_amount;
            }

            $charge = round($charge, 2);

            if ($charge <= 0) continue;

            $vendor_addon += $charge;
        }

        /* ================= TOTAL ================= */

        $vendor_total = round($vendor_freight + $vendor_addon, 2);

        $vendorFreight = $vendor_freight;
        return $vendor_total;
    }
    protected static function dtdc_service_type($mode)
    {
        $mode = strtoupper(trim((string)$mode));
        if ($mode === 'AIR') return 'PRIORITY';
        if ($mode === 'ROAD' || $mode === 'SURFACE') return 'GROUND EXPRESS';
        throw new RuntimeException('Unsupported DTDC service mode.');
    }

    protected static function dtdc_freight(array $rate, $weight, $surface)
    {
        if (!is_numeric($weight) || $weight <= 0) throw new RuntimeException('DTDC shipment weight must be positive.');
        if ($surface || $weight > 5) return round($weight * (float)$rate['above_5kg'], 2);
        if ($weight <= .25) return (float)$rate['rate_250gm'];
        return round((float)$rate['rate_500gm'] + max(0, ceil(($weight - .5) / .5)) * (float)$rate['additional_500gm'], 2);
    }

    protected function dtdc_quote($originCity, $destination, $mode, $weight)
    {
        $mapping = $this->db->get_where('dtdc_pincode', ['origin_city'=>strtoupper(trim($originCity)), 'pincode'=>(string)$destination])->getRow();
        if (!$mapping) throw new RuntimeException('DTDC origin-city/destination-pincode zone mapping is missing.');
        $surface = self::dtdc_service_type($mode) === 'GROUND EXPRESS';
        $rate = $this->db->get_where('dtdc_rate_card', ['service'=>$surface ? 'SFC' : 'DOX/Parcel', 'zone'=>$mapping->zone])->getRowArray();
        if (!$rate) throw new RuntimeException('DTDC purchase rate is missing for '.$mapping->zone.'.');
        // Vendor minimum weight is applied by the caller before calculating freight.
        $freight = self::dtdc_freight($rate, $weight, $surface);
        return ['freight'=>$freight, 'fuel_percent'=>(float)$rate['fuel_percent'], 'gst_percent'=>(float)$rate['gst_percent'], 'weight'=>$weight, 'zone'=>$mapping->zone];
    }

}
