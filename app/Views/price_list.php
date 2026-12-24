<style>
  .tab-pane{min-height:0!important}
   body { background:#f8f8fb; color:#333; font-family: Arial, sans-serif; }
   .pricing-card { background:#fff; border-radius:12px; padding:18px; box-shadow:0 6px 18px rgba(0,0,0,0.06); margin-bottom:20px; }
   .top-tabs .nav-link { font-weight:600; padding:8px 28px; border-radius:40px; color:#555; background:#EAE6F7; }
   .top-tabs .nav-link.active { background:linear-gradient(99deg,#7939CC,#d46868); color:#fff !important; }
   .pricing-table-wrapper { border:1px solid #c9b6e3; padding:12px; border-radius:6px; background:#fff; }
   .pricing-table { width:100%; border-collapse:collapse; min-width:1400px; }
   .pricing-table th { background:#efe7fa; border:1px solid #d46868; padding:10px; text-align:center; font-weight:700; color:#333; white-space:nowrap; }
   .pricing-table td { border:1px solid #eee; padding:10px; text-align:center; vertical-align:middle; color:#333; font-size:14px; }
   .zone-title { font-size:13px; color:#444; font-weight:700; display:block; }
   .zone-subtitle { font-size:11px; color:#666; display:block; margin-top:4px; }
   .scroll-x { overflow-x:auto; overflow-y:hidden; }
   .service-pills .nav-link { border-radius:50px; padding:10px 30px; font-weight:700; color:#6a1b9a; background:#f7f2ff; margin-right:8px; }
   .service-pills .nav-link.active { background:linear-gradient(99deg,#7939CC,#d46868); color:#fff !important; box-shadow:0 6px 18px rgba(121,57,204,0.14); }
   .section-title { font-size:20px; font-weight:700; color:#6A1B9A; margin:12px 0; }
   .overhead-box { background:#fff; border-radius:10px; padding:12px; box-shadow:0 6px 14px rgba(0,0,0,0.04); margin-bottom:14px; }
   .overhead-box table thead th { background:#EBE4F4; color:#5E3598; font-weight:700; }
   .overhead-box table td { color:#4b2a7a; }
   .table-zone { border-radius:10px; overflow-x:auto; background:#fff; margin-top:8px; box-shadow:0 6px 12px rgba(0,0,0,0.04); padding:8px; }
   .table-zone table { min-width:1200px; border-collapse:collapse; }
   .table-zone thead th { background:linear-gradient(90deg,#d46868); color:#fff; font-size:13px; padding:10px; text-align:center; white-space:nowrap; }
   .table-zone tbody td { border:1px solid #eee; padding:10px; font-size:14px; text-align:center; color:#333; }
   .table-zone tbody tr:nth-child(even) td { background:#FAF6FF; }
   .table-zone td:first-child, .table-zone th:first-child { position:sticky; left:0; background:#d46868!important; color:#fff; z-index:4; min-width:100px; text-align:center; }
   .top-tabs .b2b-clr.active { background:linear-gradient(99deg,#green#4656A3); color:#fff !important; }
   .btb-clr.active {
   color: var(--bs-white)!important;
   background-color: green!important;
   }
</style>
<div class="pricing-card">
<ul class="nav nav-pills top-tabs mb-4">
    <!--<li class="nav-item">-->
    <!--  <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#b2cTab">B2C</button>-->
    <!--</li>-->
    <li class="nav-item">
      <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#b2bTab">B2B</button>
    </li>
</ul>
<div class="tab-content">
       <!-- ================= B2C ================= -->
   <div class="tab-pane fade show " id="b2cTab" role="tabpanel" aria-labelledby="b2c-tab">
      <div class="pricing-table-wrapper">
         <h6 class="mb-3">All Shipping Partners</h6>
         <div class="scroll-x">
            <table class="pricing-table">
               <thead>
                  <tr>
                     <th>Couriers</th>
                     <th>Mode</th>
                     <th>Min. Weight</th>
                     <th>
                        <span class="zone-title">Zone A</span>
                        <span class="zone-subtitle">Within City Upto | Add.</span>
                     </th>
                     <th>
                        <span class="zone-title">Zone B</span>
                        <span class="zone-subtitle">Within State Upto | Add.</span>
                     </th>
                     <th>
                        <span class="zone-title">Zone C1</span>
                        <span class="zone-subtitle">Metro-Metro Upto | Add.</span>
                     </th>
                     <th>
                        <span class="zone-title">Zone C2</span>
                        <span class="zone-subtitle">Metro-Metro Upto | Add.</span>
                     </th>
                     <th>
                        <span class="zone-title">Zone D1</span>
                        <span class="zone-subtitle">Rest of India Upto | Add.</span>
                     </th>
                     <th>
                        <span class="zone-title">Zone D2</span>
                        <span class="zone-subtitle">Rest of India Upto | Add.</span>
                     </th>
                     <th>
                        <span class="zone-title">Zone E</span>
                        <span class="zone-subtitle">NE & Jammu</span>
                     </th>
                     <th>
                        <span class="zone-title">Zone F</span>
                        <span class="zone-subtitle">Remote</span>
                     </th>
                     <th>COD</th>
                     <th>FSC</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     // Use provided closures/functions from controller
                     $ek1 = '';
                     for($j=10;$j<=62;$j++){
                         $partner = $partner_info($j);
                         if(!empty($partner->api)){
                             $zone = $info($partner->id);
                             if(strpos($partner->partner, 'Ekart')!==false && $partner->kg==10){ $ek1='Yes'; }
                     ?>
                  <tr>
                     <td class="text-start">
                        <img src="<?= base_url('uploads/').$partner->image;?>" width="30" style="vertical-align: middle;">
                        <small>
                        <?php $p = explode(' ',$partner->partner); if(sizeof($p)>0){ for($k=1;$k<sizeof($p);$k++){ echo $p[$k].' '; } } ?>
                        </small>
                     </td>
                     <td><?= html_escape($partner->mode); ?></td>
                     <td><?= html_escape($partner->kg); ?> kg</td>
                     <?php
                        // zone entries may vary in number; ensure consistent columns
                        if(!empty($zone)){
                            // print up to 7 zone cols (ZoneA..ZoneD2)
                            $count = 0;
                            foreach ($zone as $upto){
                                echo '<td><i class="fa fa-inr"></i> '.html_escape($upto->upto).' | '.html_escape($upto->additional).'</td>';
                                $count++;
                            }
                            // if less items than expected, fill blanks to keep table width
                            for($k=$count;$k<7;$k++){
                                echo '<td>-</td>';
                            }
                        } else {
                            // fill with blanks
                            for($k=0;$k<7;$k++) echo '<td>-</td>';
                        }
                        ?>
                     <td><i class="fa fa-inr"></i> <?= html_escape($partner->charge); ?> | <?= html_escape($partner->percentage); ?>%</td>
                     <td><?php $fuel = $b2cfuel(explode(' ',$partner->partner)[0]); if(!empty($fuel)){ echo html_escape($fuel);} else{ echo html_escape($partner->fuel);} ?>%</td>
                  </tr>
                  <?php } } ?>
               </tbody>
            </table>
         </div>
         <?php if(!empty($ek1) && $ek1 == 'Yes'): ?>
         <div class="mt-4">
            <div class="overhead-box">
               <h6 class="mb-3">Ekart 10KG Overheads</h6>
               <table class="table mb-0">
                  <thead>
                     <tr>
                        <th>ODA Charge</th>
                        <th>Handling Charge</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>INR 2/Kg or 500 Per Docket Which is Higher</td>
                        <td>(>32-90 Kg, Rs 25),(>90-200 Kg, Rs 250), (>200Kg, Rs 2500)</td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <?php endif; ?>
      </div>
   </div>
   <!-- /B2C -->
   <div class="tab-pane fade show active" id="b2bTab">
      <ul class="nav nav-pills justify-content-center mb-4">
         <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#roadTab">ROAD</button>
         </li>
         <li class="nav-item">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#airTab">AIR</button>
         </li>
      </ul>
      <div class="tab-content">
         <!-- ======================= ROAD ======================= -->
         <div class="tab-pane fade show active" id="roadTab">
            <ul class="nav nav-pills service-pills mb-3">
               <?php $i=0; foreach($service_list as $s): if($s->mode=='ROAD'): ?>
               <li class="nav-item">
                  <button class="nav-link <?=$i==0?'active':''?>" data-bs-toggle="pill" data-bs-target="#road<?=$i?>">
                  <?=$s->name?>
                  </button>
               </li>
               <?php $i++; endif; endforeach; ?>
            </ul>
            <div class="tab-content">
               <?php $i=0; foreach($service_list as $s): if($s->mode=='ROAD'): ?>
               <div class="tab-pane fade <?=$i==0?'show active':''?>" id="road<?=$i?>">
                  <div class="section-title"><?=$s->name?> (ROAD)</div>
                  <!-- MATRIX -->
                  <div class="table-zone">
                     <!-- ================= OVERWEIGHT (ABOVE ZONE) ================= -->
                     <?php if(!empty($overweight_modifiers[$s->name])): ?>
                     <div class="overhead-box mb-4">
                        <h6 class="mb-2">Overweight Charges</h6>
                        <div style="overflow-x:auto;">
                           <table class="table table-bordered">
                              <thead>
                                 <tr>
                                    <th>Charge Name</th>
                                    <th>Fixed</th>
                                    <th>Min</th>
                                    <th>% Freight</th>
                                    <th>% Shipment</th>
                                    <th>Min CW</th>
                                    <th>Max CW</th>
                                    <th>Min AW</th>
                                    <th>Max AW</th>
                                    <th>Effective</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php foreach($overweight_modifiers[$s->name] as $ow): ?>
                                 <tr>
                                    <td><?=html_escape($ow->charge_name)?></td>
                                    <td><?=number_format($ow->fixed_amount,2)?></td>
                                    <td><?=number_format($ow->min_amount,2)?></td>
                                    <td><?=$ow->percentage_on_freight?>%</td>
                                    <td><?=$ow->percentage_on_shipment_value?>%</td>
                                    <td><?=$ow->min_chargeable_weight?></td>
                                    <td><?=$ow->max_chargeable_weight?></td>
                                    <td><?=$ow->min_actual_weight?></td>
                                    <td><?=$ow->max_actual_weight?></td>
                                    <td><?=date('d-m-Y',strtotime($ow->effective_from))?></td>
                                 </tr>
                                 <?php endforeach; ?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                     <?php endif; ?>
                     <table class="table">
                        <thead>
                           <tr>
                              <th>Zone</th>
                              <th>N1</th>
                              <th>N2</th>
                              <th>N3</th>
                              <th>N4</th>
                              <th>C1</th>
                              <th>C2</th>
                              <th>W1</th>
                              <th>W2</th>
                              <th>S1</th>
                              <th>S2</th>
                              <th>S3</th>
                              <th>E1</th>
                              <th>E2</th>
                              <th>NE1</th>
                              <th>NE2</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php if(!empty($matrix_zone[$s->name])): foreach($matrix_zone[$s->name] as $r): ?>
                           <tr>
                              <td><?=$r->zone?></td>
                              <td><?=$r->N1?></td>
                              <td><?=$r->N2?></td>
                              <td><?=$r->N3?></td>
                              <td><?=$r->N4?></td>
                              <td><?=$r->C1?></td>
                              <td><?=$r->C2?></td>
                              <td><?=$r->W1?></td>
                              <td><?=$r->W2?></td>
                              <td><?=$r->S1?></td>
                              <td><?=$r->S2?></td>
                              <td><?=$r->S3?></td>
                              <td><?=$r->E1?></td>
                              <td><?=$r->E2?></td>
                              <td><?=$r->NE1?></td>
                              <td><?=$r->NE2?></td>
                           </tr>
                           <?php endforeach; endif; ?>
                        </tbody>
                     </table>
                  </div>
               </div>
               <?php $i++; endif; endforeach; ?>
            </div>
         </div>
         <!-- ======================= AIR ======================= -->
         <div class="tab-pane fade" id="airTab">
            <ul class="nav nav-pills service-pills mb-3">
               <?php $i=0; foreach($service_list as $s): if($s->mode=='AIR'): ?>
               <li class="nav-item">
                  <button class="nav-link <?=$i==0?'active':''?>" data-bs-toggle="pill" data-bs-target="#air<?=$i?>">
                  <?=$s->name?>
                  </button>
               </li>
               <?php $i++; endif; endforeach; ?>
            </ul>
            <div class="tab-content">
               <?php $i=0; foreach($service_list as $s): if($s->mode=='AIR'): ?>
               <div class="tab-pane fade <?=$i==0?'show active':''?>" id="air<?=$i?>">
                  <div class="section-title"><?=$s->name?> (AIR)</div>
                  <!-- MATRIX -->
                  <div class="table-zone">
                     <!-- ================= OVERWEIGHT (ABOVE ZONE) ================= -->
                     <?php if(!empty($overweight_modifiers[$s->name])): ?>
                     <div class="overhead-box mb-4">
                        <h6 class="mb-2">Overweight Charges</h6>
                        <div style="overflow-x:auto;">
                           <table class="table table-bordered">
                              <thead>
                                 <tr>
                                    <th>Charge Name</th>
                                    <th>Fixed</th>
                                    <th>Min</th>
                                    <th>% Freight</th>
                                    <th>% Shipment</th>
                                    <th>Min CW</th>
                                    <th>Max CW</th>
                                    <th>Min AW</th>
                                    <th>Max AW</th>
                                    <th>Effective</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php foreach($overweight_modifiers[$s->name] as $ow): ?>
                                 <tr>
                                    <td><?=html_escape($ow->charge_name)?></td>
                                    <td><?=number_format($ow->fixed_amount,2)?></td>
                                    <td><?=number_format($ow->min_amount,2)?></td>
                                    <td><?=$ow->percentage_on_freight?>%</td>
                                    <td><?=$ow->percentage_on_shipment_value?>%</td>
                                    <td><?=$ow->min_chargeable_weight?></td>
                                    <td><?=$ow->max_chargeable_weight?></td>
                                    <td><?=$ow->min_actual_weight?></td>
                                    <td><?=$ow->max_actual_weight?></td>
                                    <td><?=date('d-m-Y',strtotime($ow->effective_from))?></td>
                                 </tr>
                                 <?php endforeach; ?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                     <?php endif; ?>
                     <table class="table">
                        <thead>
                           <tr>
                              <th>Zone</th>
                              <th>N1</th>
                              <th>N2</th>
                              <th>N3</th>
                              <th>N4</th>
                              <th>C1</th>
                              <th>C2</th>
                              <th>W1</th>
                              <th>W2</th>
                              <th>S1</th>
                              <th>S2</th>
                              <th>S3</th>
                              <th>E1</th>
                              <th>E2</th>
                              <th>NE1</th>
                              <th>NE2</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php if(!empty($matrix_zone[$s->name])): foreach($matrix_zone[$s->name] as $r): ?>
                           <tr>
                              <td><?=$r->zone?></td>
                              <td><?=$r->N1?></td>
                              <td><?=$r->N2?></td>
                              <td><?=$r->N3?></td>
                              <td><?=$r->N4?></td>
                              <td><?=$r->C1?></td>
                              <td><?=$r->C2?></td>
                              <td><?=$r->W1?></td>
                              <td><?=$r->W2?></td>
                              <td><?=$r->S1?></td>
                              <td><?=$r->S2?></td>
                              <td><?=$r->S3?></td>
                              <td><?=$r->E1?></td>
                              <td><?=$r->E2?></td>
                              <td><?=$r->NE1?></td>
                              <td><?=$r->NE2?></td>
                           </tr>
                           <?php endforeach; endif; ?>
                        </tbody>
                     </table>
                  </div>
               </div>
               <?php $i++; endif; endforeach; ?>
            </div>
         </div>
      </div>
   </div>
</div>