<?php

namespace App\Controllers\Admin;

use Config\Database;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class B2BBulkOrder extends B2BShipmentBooking
{
    public function index()
    {
        $data=[
            'login'=>$this->supportmodel->select_rows('registration','id,first,last,username,code','ASC',['status'=>1]),
            'panel'=>'B2B',
            'result_available'=>is_file((string)session()->get('b2b_bulk_result_path')),
        ];
        $this->masterView('admin/header',['page_title'=>'Bulk Order']);
        $this->masterView('admin/bulk_order',$data);
        return $this->masterView('admin/footer');
    }

    public function save_upload_order()
    {
        $file=$this->masterCsvUpload();
        if (!$file) {
            session()->setFlashdata(['error'=>'Please upload a valid CSV file.','error_class'=>'alert-danger']);
            return $this->masterRedirect('admin/order/bulk_lr');
        }
        $handle=fopen($file->getTempName(),'r');
        if (!$handle) {
            session()->setFlashdata(['error'=>'Unable to read CSV file.','error_class'=>'alert-danger']);
            return $this->masterRedirect('admin/order/bulk_lr');
        }
        $header=fgetcsv($handle,0,',','"','');
        if (!$header || count($header)<30) {
            fclose($handle);
            session()->setFlashdata(['error'=>'CSV must include the Origin Pincode and Date columns. Download the updated sample.','error_class'=>'alert-danger']);
            return $this->masterRedirect('admin/order/bulk_lr');
        }

        $selected=$this->masterPost('login_id');
        $login=is_string($selected)&&ctype_digit($selected)?(int)$selected:0;
        $stream=fopen('php://temp','w+');
        $header=array_pad($header,31,'Customer Code');
        fputcsv($stream,array_merge($header,['Import Status','Error Message']));
        $total=$inserted=0;
        $line=1;
        $errors=[];
        while (($raw=fgetcsv($handle,0,',','"',''))!==false) {
            $line++;
            $row=array_map(static fn($v)=>trim((string)$v),$raw);
            if (!array_filter($row,static fn($v)=>$v!=='')) continue;
            $total++;
            $row=array_pad($row,count($header),'');
            try {
                $this->importRow($row,$login);
                $inserted++;
                fputcsv($stream,array_merge($row,['Success','Inserted Successfully']));
            } catch(InvalidArgumentException $e) {
                $errors[]='Row '.$line.': '.$e->getMessage();
                fputcsv($stream,array_merge($row,['Failed',$e->getMessage()]));
            } catch(Throwable $e) {
                log_message('error','Bulk LR row could not be saved.');
                $errors[]='Row '.$line.': Insert failed.';
                fputcsv($stream,array_merge($row,['Failed','Insert failed.']));
            }
        }
        fclose($handle);
        rewind($stream);
        $content=stream_get_contents($stream);
        fclose($stream);
        $previous=session()->get('b2b_bulk_result_path');
        if (is_string($previous) && str_starts_with($previous,WRITEPATH.'bulk_lr_') && is_file($previous)) unlink($previous);
        session()->remove('b2b_bulk_result_path');
        $path=WRITEPATH.'bulk_lr_'.bin2hex(random_bytes(12)).'.csv';
        $saved=file_put_contents($path,$content)!==false;
        if ($saved) session()->set('b2b_bulk_result_path',$path);
        $summary='Total ('.$total.') | Inserted ('.$inserted.') | Failed ('.count($errors).')';
        if (!$saved) $summary.=' Result CSV could not be saved.';
        if ($errors) $summary.=' '.implode(' ',array_slice($errors,0,10));
        session()->setFlashdata(['error'=>$summary,'error_class'=>($errors||!$saved)?'alert-warning':'alert-success','bulk_auto_download'=>$saved]);
        return $this->masterRedirect('admin/order/bulk_lr');
    }

    public function download_result()
    {
        $path=session()->get('b2b_bulk_result_path');
        if (!is_string($path)||!str_starts_with($path,WRITEPATH.'bulk_lr_')||!is_file($path)) return $this->response->setStatusCode(404)->setBody('Import result not available.');
        return $this->response->download('Order_Import_Result_'.date('Ymd_His').'.csv',file_get_contents($path));
    }

    private function importRow(array $row,int $selectedLogin): void
    {
        $lr=$row[0];
        if ($lr===''||$row[1]==='') throw new InvalidArgumentException('LR and master waybill are required.');
        if ($row[4]==='') throw new InvalidArgumentException('Order ID cannot be blank.');
        $user=$selectedLogin?$this->supportmodel->search('registration',['id'=>$selectedLogin,'status'=>1]):$this->supportmodel->search('registration',['code'=>$row[30],'status'=>1]);
        if (!$user || (!$selectedLogin&&$row[30]==='')) throw new InvalidArgumentException('Invalid or missing Customer Code.');
        $login=(int)$user->id;
        $service=$this->supportmodel->search('service',['code'=>strtoupper($row[5]),'status'=>1]);
        $vendor=$this->supportmodel->search('vendor',['code'=>strtoupper($row[6]),'status'=>1]);
        if (!$service) throw new InvalidArgumentException('Service not found.');
        if (!$vendor) throw new InvalidArgumentException('Vendor not found.');
        if (!in_array((int)$vendor->id,array_map('intval',explode(',',(string)$service->vendor)),true)) throw new InvalidArgumentException('Vendor not mapped with service.');
        $db=Database::connect();
        $pickway=$db->table('pickup')->where('login_id',$login)->like('nickname',$row[2])->orderBy('id','DESC')->get(1)->getRow();
        if (!$pickway || $row[2]==='') throw new InvalidArgumentException('Wrong warehouse.');
        if ($this->supportmodel->getRows('order_waybills',['lrnum'=>$lr])) throw new InvalidArgumentException('Duplicate LR.');
        if (!preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/D',$row[29],$dateParts) || !checkdate((int)$dateParts[2],(int)$dateParts[1],(int)$dateParts[3])) throw new InvalidArgumentException('Enter a valid date in DD/MM/YYYY format.');
        $date=sprintf('%04d-%02d-%02d 00:00:00',$dateParts[3],$dateParts[2],$dateParts[1]);
        $pincode1=$row[28]!==''?$row[28]:(string)$pickway->pincode;
        $pincode2=$row[25];
        if (!preg_match('/^\d{6}$/D',$pincode1)||!preg_match('/^\d{6}$/D',$pincode2)) throw new InvalidArgumentException('Enter valid origin and destination pincodes.');
        if (!preg_match('/^\d{10}$/D',$row[23])||$row[22]===''||$row[24]===''||$row[26]===''||$row[27]==='') throw new InvalidArgumentException('Complete consignee name, phone and address.');
        $zones=array_column($this->supportmodel->getSaleZonesByPincode($pincode1,$pincode2,$service->id),null,'pincode');
        $origin=$zones[$pincode1]??null;$destination=$zones[$pincode2]??null;
        if (!$origin||!$destination) throw new InvalidArgumentException('Origin or destination not serviceable.');
        $cs=$this->supportmodel->customerServiceGet($service->id,$login);
        if (!$cs) throw new InvalidArgumentException('Customer service charge is missing.');
        $weight_arr=explode(',',$row[8]);$count_arr=explode(',',$row[9]);$length_arr=explode(',',$row[10]);$width_arr=explode(',',$row[11]);$height_arr=explode(',',$row[12]);
        foreach ([$weight_arr,$length_arr,$width_arr,$height_arr] as $values) if (count($values)!==count($count_arr)) throw new InvalidArgumentException('Package dimensions do not match.');
        foreach (array_merge($weight_arr,$count_arr,$length_arr,$width_arr,$height_arr) as $value) if (!is_numeric($value)||(float)$value<=0||!is_finite((float)$value)) throw new InvalidArgumentException('Enter valid package weights, counts and dimensions.');
        $divisor=(float)$cs->divisor>0?(float)$cs->divisor:5000;
        $volumetric_dim=[];
        foreach ($count_arr as $i=>$qty) $volumetric_dim[]=(float)$length_arr[$i]*(float)$width_arr[$i]*(float)$height_arr[$i]*(float)$qty/$divisor;
        $charged_weight=max(array_sum($weight_arr),array_sum($volumetric_dim));
        $rate=$this->price($origin->sale_zone,$destination->sale_zone,$service->name,'matrix',$login);
        if ($rate<=0) throw new InvalidArgumentException('Rate matrix not configured.');
        $freight=round($charged_weight*$rate,2);
        $n_value_arr=explode(',',$row[17]);
        $invoice_value=array_sum($n_value_arr);
        $shipment_mode=strtoupper($row[13]);
        if (!in_array($shipment_mode,['PREPAID','COD','DIA','TDD','CRITICAL','NFO','TOPAY','DOD'],true)) throw new InvalidArgumentException('Invalid payment mode.');
        $cod_amount=(float)$row[14];
        if ($shipment_mode==='COD'&&(!is_numeric($row[14])||$cod_amount<=0)) throw new InvalidArgumentException('Invalid COD amount.');
        $insurance=strtoupper($row[15]?:'NO');$appointment_base_delhivery='No';
        $origin_state=strtoupper(trim($origin->state));$destination_state=strtoupper(trim($destination->state));
        $origin_edl=$origin->oda==1?'Y':'N';$destination_edl=$destination->oda==1?'Y':'N';
        $fuel_percent=(float)$cs->fuel_percent;
        $addon_total=0;$gst_base=$freight;$fsc_base=$freight;$green_charge=$oda=$risk_charge=$docket=$handling_charge=$rov=0;$handling_applied=false;
        $modifiers=$this->getRateModifierByServiceCustomer($service->id,$login);
        $ras_states=array_map('strtoupper',['Bihar','Jharkhand','Orissa','Odisha','Kerala','J&K','Jammu & Kashmir','Leh','Ladakh']);
        $mode_based=['DIA','TDD','CRITICAL ( PASSPORT)','NFO','TBB(TOPAY)','COD','DOD'];
                    foreach ($modifiers as $m) 
                    {
                        $charge_name = $m->charge_name;
                        $oda_applied = false;                    
                        if ($m->status != 1) continue;
                        if ($m->apply_on_order_creation != 1) continue;
                    
                        $allowed_pincodes = ['110020'];
                        if (strtoupper(trim($m->charge_name)) == 'REVERSE PICKUP CHARGES' && !in_array(trim($pincode1), $allowed_pincodes)) {
                            continue;
                        }
    
                        if($charge_name == 'APPOINTMENT DELIVERY'){
                            if($appointment_base_delhivery != 'Yes'){
                                continue; // skip if not Yes
                            }
                        }
    
                        if ($m->charge_name === 'ODA') {
                            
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
    
                        
                        if ($charge_name === 'REMOTE AREA SURCHARGE (RAS)') {
                                if (!in_array(strtoupper($destination_state), $ras_states)) {
                                    continue;
                                }
                            }
                        if ($charge_name === 'GREEN TAX' && strtoupper($destination_state) !== 'DELHI') {
                            continue; 
                        }
    
                        if ($charge_name === "FOV - CARRIERS RISK" || $charge_name === "FOV - OWNERS RISK") {
                        
                            if ($charge_name === "FOV - CARRIERS RISK" && $insurance === 'NO') {
                                continue;
                            }
                        
                            // Owner Risk  only when insurance = NO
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
                            
                            $risk_charge += $charge; 
                        
                            if ($m->is_fsc_applicable_sales == 1) {
                                $fsc_base += $charge;
                            }
                        
                            if ($m->is_gst_applicable == 1) {
                                $gst_base += $charge;
                            }
                        
                            continue;
                        }
    
                
                        if (strpos($m->charge_name, 'HANDLING') !== false) {
                        if ($handling_applied) continue;
                        
                        $charge = 0;
                        $apply_handling = false;
    
                        foreach ($count_arr as $i => $qty) {
    
                            if ($qty <= 0) continue;
    
                            $aw = isset($weight_arr[$i]) ? (float)$weight_arr[$i] : 0; 
                            $vw = isset($volumetric_dim[$i]) ? (float)$volumetric_dim[$i] : 0;
    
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
    
                                $w = isset($width_arr[$i]) ? (float)$width_arr[$i] : 0;
                            
                                $l = isset($length_arr[$i]) ? (float)$length_arr[$i] : 0;
                            
                                $h = isset($height_arr[$i]) ? (float)$height_arr[$i] : 0;
                            
    
                                $dimension_match = true;
    
                                if (!($min_dim == 0 && $max_dim == 0)) {
    
                                $max_dimension_value = max($w, $l, $h);
    
                                $dimension_match = ($max_dimension_value >= $min_dim && $max_dimension_value <= $max_dim);
                            
                                }
    
                               $matched = false;
    
                                $use_weight = $per_box_weight * $qty;
                            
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
                            $handling_charge += $charge;
                        }
    
    
                        /* ---------- NORMAL CHARGES ---------- */
                        else {
                        
                            switch ((int)$m->rate_mod) {
    
                                case 1: // PER PCS
                                    $charge = $m->fixed_amount * array_sum($count_arr);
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
    
                        if ($m->min_amount > 0 && $charge < $m->min_amount) {
                            $charge = $m->min_amount;
                        }
    
                        $charge = round($charge, 2);
                        if ($charge <= 0) continue;
                
                        if ($charge_name === 'ODA') {
                            $oda_applied = true;
                        }
                        
                        if ($charge_name === "FOV - CARRIERS RISK" || $charge_name === "FOV - OWNERS RISK") {
                            $rov += $charge;
                        }else if ($m->charge_name === 'GREEN TAX') {
                            $green_charge += $charge;
                        
                        } elseif ($m->charge_name === 'AWB FEE (DOCKET CHARGE)') {
                            $docket += $charge;
                        }else if ($m->charge_name === 'ODA') {
                            $oda += $charge;
                        }
    
                        $addon_total += $charge;
    
                        if ($m->is_fsc_applicable_sales == 1){
                            $fsc_base += $charge;
                        }
                        if ($m->is_gst_applicable == 1){
                            $gst_base += $charge;
                        }
                }
        if ($shipment_mode==='COD') {$addon_total+=$cod_amount;$gst_base+=$cod_amount;}
        $fuel_charge=$fuel_percent>0?round($fsc_base*$fuel_percent/100,2):0;
        $gst=round(($gst_base+$fuel_charge)*18/100,2);
        $grand_total=round($freight+$addon_total+$fuel_charge+$gst,2);
        $address=['login_id'=>$login,'company'=>$row[21],'name'=>$row[22],'phone'=>$row[23],'address'=>$row[24],'pincode'=>$pincode2,'city'=>$row[26],'state'=>$row[27]];
        $post=[
            'login_id'=>$login,'lrnum'=>$lr,'waybills'=>$row[1],'pickup'=>$pickway->id,'service_id'=>$service->id,'vendor_id'=>$vendor->id,'panel'=>$vendor->name,
            'description'=>$row[3],'order_id'=>$row[4],'weight'=>array_sum($weight_arr),'weight_slab'=>$row[8],
            'qty'=>array_sum($count_arr),'count'=>$row[9],'length'=>$row[10],'width'=>$row[11],'height'=>$row[12],
            'd_mode'=>$shipment_mode==='COD'?'COD':'Prepaid','amount'=>$shipment_mode==='COD'?$cod_amount:0,'insurance'=>$row[15],
            'ewaybill'=>$row[16],'n_value'=>$row[17],'inv'=>$row[18],'seller_gst_tin'=>$row[19],'consignee_gst_tin'=>$row[20],
            'rate'=>$rate,'freight'=>$freight,'handling'=>$handling_charge,'fsc'=>$fuel_charge,'rov'=>$risk_charge,'docket'=>$docket,'oda'=>$oda,'green'=>$green_charge,'gst'=>$gst,
            'total'=>$grand_total,'lastpay'=>$grand_total,'cweight'=>$charged_weight,'status'=>'Complete','awb_status'=>'Manifested','job_id'=>bin2hex(random_bytes(9)),
            'date'=>$date,'add_by'=>session()->get('admin_user')->userName,
        ];
        $db->transBegin();
        try {
            $db->query('SELECT id FROM registration WHERE id = ? FOR UPDATE',[$login]);
            if ($db->table('order_waybills')->where('lrnum',$lr)->countAllResults()) throw new InvalidArgumentException('Duplicate LR.');
            $existing=$db->table('address')->where($address)->get(1)->getRow();
            if ($existing) $post['customer_id']=$existing->id;
            else {
                if (!$db->table('address')->insert($address)) throw new RuntimeException('Failed to insert consignee.');
                $post['customer_id']=$db->insertID();
            }
            if (!$db->table('order_waybills')->insert($post)) throw new RuntimeException('Order insert failed.');
            if ($user->wallet==='Prepaid' && !$db->table('wallet')->insert([
                'login_id'=>$login,'amount'=>-$grand_total,'reason'=>'Debit For Order Creation LR No : '.$lr,
                'status'=>'Confirm','order_id'=>$post['job_id'],'add_by'=>$post['add_by'],'date'=>date('Y-m-d H:i:s'),
            ])) throw new RuntimeException('Wallet debit failed.');
            if (!$db->transStatus() || !$db->transCommit()) throw new RuntimeException('Order save failed.');
        } catch(Throwable $e) {
            $db->transRollback();$db->resetTransStatus();throw $e;
        }
    }
}