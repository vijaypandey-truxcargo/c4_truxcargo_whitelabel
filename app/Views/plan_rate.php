<style>.table{overflow: auto;  display: block;}.table thead th { text-transform:none;} 
    th span{    font-size: 12px; color: #aba5a5; display: block; margin: 12px 0; font-weight: 400;}
    .tb1 th{vertical-align: middle !IMPORTANT;}
    table td img{width: 34px !IMPORTANT; float: left; margin-right: 5px}
    .tb1 td,.tb1 th small{font-size: 11px !IMPORTANT}
</style>
<script>
function CreatePDFfromHTML() {
    var HTML_Width = $(".invoice1").width();
    var HTML_Height = $(".invoice1").height();
    var top_left_margin = 10;
    var PDF_Width = HTML_Width + (top_left_margin * 2);
    var PDF_Height = (PDF_Width * 1.5) + (top_left_margin * 2);
    var canvas_image_width = HTML_Width;
    var canvas_image_height = HTML_Height;

    var totalPDFPages = Math.ceil(HTML_Height / PDF_Height) - 1;

    html2canvas($(".invoice1")[0]).then(function (canvas) {
        var imgData = canvas.toDataURL("image/jpeg", 1.0);
        var pdf = new jsPDF('p', 'pt', [PDF_Width, PDF_Height]);
        pdf.addImage(imgData, 'JPG', top_left_margin, top_left_margin, canvas_image_width, canvas_image_height);
        for (var i = 1; i <= totalPDFPages; i++) { 
            pdf.addPage(PDF_Width, PDF_Height);
            pdf.addImage(imgData, 'JPG', top_left_margin, -(PDF_Height*i)+(top_left_margin*4),canvas_image_width,canvas_image_height);
        }
        pdf.save("rate-list.pdf");
     });
} 
</script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
<div class="content-inner container-fluid pb-0" id="page_layout">
             <div class="row mb-2 mt-5">
               <div class="col-12 col-xl-12 col-sm-6">
                   <h3 class="font-weight-bold mb-2 text-center" style="color: #7939cc;"><?= $plan;?> Price List</h3>
               </div>
            </div>
         <div class="card">             
            <div class="card-body row invoice1">   
                <p id="error"></p>
                <div class="col-lg-3">  
                    <p class="input-group">
                        <select class="form-select" id="partner" onchange="price()">
                          <option value="All">All Shipping Partners </option>
                          <option value="DelhiveryB2B">Delhivery B2B</option>
                          <option value="Gati">Gati</option>
                          <option value="Oxyzen">Oxyzen</option>
                          <option value="Rivigo">Rivigo</option>
                          <option value="Smartr">Smartr</option>
                          <option value="DTDCB2B">DTDC B2B</option>
                          <option value="EkartB2B">Ekart B2B</option>
                        </select>                     
                    </p>
                </div>
                 <div class="col-9 col-xl-9  col-sm-6" >
                    <button class="pull-right btn btn-warning m-2" onclick="CreatePDFfromHTML()" ><i class="fa fa-download"></i> Download</button> 
                  </div>
                    <!------ Delhivery --------> 
                      <?php  if($this->user->delhivery=='Yes'){
                    foreach($cc as $cc){ 
                         $ccp =$cc['panel']." ".$suffix;
                        if($cc['panel']=='Delhivery Lite' && $this->user->id==3566){  $table='matrix'; }
                        else if($cc['panel']=='Delhivery Dense' || $cc['panel']=='Delhivery Cargo' || $cc['panel']=='Delhivery Lite'){
                            $table='air_price';
                        }                       
                        else if($matrix==16){$table='air_price';}
                        else if($matrix==5){$table='price';}
                        else {$table='matrix';}
                        $min = $minimum($ccp);
                        $charge = $matrix_charge($ccp); 
                        $b2b = $price($ccp,$table);
                       if($b2b){ ?>
                      <div class="All DelhiveryB2B Twenty Surface w-100 row m-0">  
                      <div class="col-lg-12">
                        <h3 class="mb-3 mt-4"><b> <img src="<?= base_url('assets/images/Logo_1.png')?>" width="150" style="vertical-align: baseline;"><?= $cc['name'];?> </b></h3>
                        <h4 class="mb-1 mt-4"><b>Overheads</b></h4>                      
                        <table class="table table-responsive table-bordered" style="background: #f0f0f0;">
                         <thead>
                             <tr>
                                <td><b>Min Weight</b></td>
                                <td><b>Docket Charge</b></td>
                                <td><b>Fuel </b></td>
                                <td><b>ROV Charges</b></td>
                                <td><b>Insurance</b></td>
                                <td><b>ODA Charges</b></td>
                                <td><b>COD Charge</b></td>
                                <td><b>Handling Charge</b></td>
                                <td><b>FM Charge</b></td>
                                <td><b>Appointment Charge</b></td>
                                <td><b>Divisor</b></td>
                                <td><b>Min Charge</b></td>

                             </tr>
                         </thead> 
                         <tbody>
                         <tr>                              
                              <td><?= $charge->weight;?> kg</td>
                              <td>Rs. <?= $charge->docket;?></td>
                              <td><?php if(!empty($dfuel)){echo 'Rs. '.$dfuel->amt;} else{ echo $charge->fsc.'%';}?></td>
                              <td><?php $rov = explode(',',$charge->rov); echo $rov[0].'%'; if(sizeof($rov)>1){echo ' or INR '.$rov[1].' Which is Higher';}?></td>   
                              <td><?php $ins = explode(',',$charge->insurance); echo $ins[0].'% or INR '.$ins[1].' Which is Higher';?></td>                         
                              <td><?php $oda = explode(',',$charge->oda); echo 'INR '.$oda[0].'/Kg or '.$oda[1].' Per Docket Which is Higher';?></td>
                              <td><?php echo 'Rs. '.$charge->topay; echo ' or 0.2% of COD Amt Which is Higher';?></td>   
                              <td>if <?php if($cc['name']=='Cargo'){ echo '100kg';} else { echo '250kg';}?>>= <?php $hand = explode(',',$charge->handling); echo 'INR '.$hand[0].'/Kg or '.$hand[1].' Which is Higher';?></td>
                              <td><?php $fm = explode(',',$charge->fm); echo 'INR '.$fm[0].'/Kg or '.$fm[1].' Per Docket Which is Higher';?></td>
                              <td><?php $abc = explode(',',$charge->abc); echo 'INR '.$abc[0].'/Kg or '.$abc[1].' Per Docket Which is Higher';?></td>
                              
                              <td><?= $charge->divisor;?></td>
                              <td><?php   if($min>0){ echo 'Rs. '.$min.' + GST';}else{ echo 'Not Applicable';} ?></td>
                          </tr>
                          </tbody>
                      </table>                      
                            <?php if($table=='price'){?>
                        <table class="table table-responsive table-striped ">
                          <thead>
                              <tr><th>Zone</th><th>North</th><th>West</th><th>South</th><th>East</th><th>North East</th></tr>
                          </thead>
                          <tbody>
                              <?php foreach ($b2b as $b2b){?>
                           <tr>
                               <td><b><?= $b2b->zone;?></b></td>  
                               <td><?= $b2b->North;?></td>
                               <td><?= $b2b->West;?></td>
                               <td><?= $b2b->South;?></td>
                               <td><?= $b2b->East;?></td>
                               <td><?= $b2b->NorthEast;?></td>
                           </tr>
                              <?php }?>
                          </tbody>
                        </table> 
                            <?php }  if($table=='matrix'){?>  
                         <hr>
                         <table class="table table-responsive table-striped mt-4" >
                          <thead>
                              <tr>
                                  <th>Zone</th><th>N1</th><th>N2</th><th>N3</th><th>N4</th><th>N5</th><th>N6</th><th>N7</th><th>N8</th>
                                  <th>W1</th><th>W2</th><th>W3</th><th>W4</th>
                                  <th>S1</th><th>S2</th><th>S3</th><th>S4</th><th>S5</th><th>S6</th>
                                  <th>E1</th><th>E2</th><th>E3</th><th>E4</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php 
                               foreach ($b2b as $b2b){?>
                              <tr><td><b><?=$b2b->zone;?></b></td>
                                  <td><?=$b2b->N1 + $cost;?></td><td><?=$b2b->N2 + $cost;?></td><td><?=$b2b->N3 + $cost;?></td><td><?=$b2b->N4 + $cost;?></td><td><?=$b2b->N5 + $cost;?></td><td><?=$b2b->N6 + $cost;?></td><td><?=$b2b->N7 + $cost;?></td><td><?=$b2b->N8 + $cost;?></td>
                                  <td><?=$b2b->W1 + $cost;?></td><td><?=$b2b->W2 + $cost;?></td><td><?=$b2b->W3 + $cost;?></td><td><?=$b2b->W4 + $cost;?></td>
                                  <td><?=$b2b->S1 + $cost;?></td><td><?=$b2b->S2 + $cost;?></td><td><?=$b2b->S3 + $cost;?></td><td><?=$b2b->S4 + $cost;?></td><td><?=$b2b->S5 + $cost;?></td><td><?=$b2b->S6 + $cost;?></td>
                                  <td><?=$b2b->E1 + $cost;?></td><td><?=$b2b->E2 + $cost;?></td><td><?=$b2b->E3 + $cost;?></td><td><?=$b2b->E4 + $cost;?></td>
                              </tr>
                              <?php }?>
                          </tbody>
                      </table> 
                              <?php } else if($table=='air_price'){?>
                         <hr>
                            <table class="table table-responsive table-striped mt-4" >
                          <thead>
                              <tr>
                                  <th>Zone</th><th>N1</th><th>N2</th><th>N3</th>
                              <?php if($cc['panel']!='Delhivery Lite'){?><th>N4</th><?php }?>
                          <th>C1</th><?php if($cc['panel']!='Delhivery Lite'){?><th>C2</th><?php }?>
                                  <th>W1</th><th>W2</th>
                                  <th>S1</th><th>S2</th><?php if($cc['panel']!='Delhivery Lite'){?><th>S3</th><th>S4</th><?php }?>
                                  <th>E1</th><?php if($cc['panel']!='Delhivery Lite'){?><th>E2</th><?php }?><th>NE1</th><th>NE2</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php 
                               foreach ($b2b as $b2b){?>
                              <tr><td><b><?=$b2b->zone;?></b></td>
                               <td><?=$b2b->N1 + $cost;?></td><td><?=$b2b->N2 + $cost;?></td><td><?=$b2b->N3 + $cost;?></td><?php if($cc['panel']!='Delhivery Lite'){?><td><?=$b2b->N4 + $cost;?></td><?php }?>
                                 <td><?=$b2b->C1 + $cost;?></td><?php if($cc['panel']!='Delhivery Lite'){?><td><?=$b2b->C2 + $cost;?></td><?php }?>
                                  <td><?=$b2b->W1 + $cost;?></td><td><?=$b2b->W2 + $cost;?></td> 
                                  <td><?=$b2b->S1 + $cost;?></td><td><?=$b2b->S2 + $cost;?></td><?php if($cc['panel']!='Delhivery Lite'){?><td><?=$b2b->S3 + $cost;?></td><td><?=$b2b->S4 + $cost;?></td> <?php }?>
                                  <td><?=$b2b->E1 + $cost;?></td><?php if($cc['panel']!='Delhivery Lite'){?><td><?=$b2b->E2 + $cost;?></td><?php }?><td><?=$b2b->NE1 + $cost;?></td><td><?=$b2b->NE2 + $cost;?></td>
                              </tr>
                              <?php }?>
                          </tbody>
                      </table> 
                                              
                      <?php }?></div> </div>  <?php } } ?>                         
                       
                       <!------ DTDC B2B -------->                        
                      <?php }
                              $charge = $matrix_charge('DTDC B2B'." ".$suffix); 
                              $b2b = $price('DTDC B2B'." ".$suffix,'dtdc_price');
                              $min = $minimum('DTDC B2B'." ".$suffix); if($charge){?>
                       <div class="All DTDCB2B Twenty Surface w-100 row m-0">
                      <div class="col-lg-12">
                         <h3 class="mb-3 mt-3"><b> <img src="https://truxcargo.com/assets/img/DTDC.png" width="150" style="vertical-align: baseline;"> B2B</b></h3>
                         <h4 class="mb-1 mt-4"><b>Overheads</b></h4>
                      </div>
                     <div class="col-lg-4">
                     <table class="table table-responsive table-bordered" style="background: #f0f0f0;">
                          <tr>
                              <td><b>Min Billable Weight</b></td>
                              <td><?= $charge->weight;?> kg</td>
                          </tr>
                          <tr>
                              <td><b>Way Bill Charge</b></td>
                              <td>Rs. <?= $charge->docket;?></td>
                          </tr>                          
                          <tr>
                              <td><b>Fuel Surcharge</b></td>
                              <td><?php if(!empty($dfuel)){echo 'Rs. '.$dfuel->amt;} else{ echo $charge->fsc.'%';}?></td>
                          </tr>
                          <tr>
                              <td><b>RoV Surcharge</b></td>
                              <td><?php $rov = explode(',',$charge->rov); echo $rov[0].'%'; if(sizeof($rov)>1){echo ' or INR '.$rov[1].' Which is Higher';}?></td>   
                          </tr>
                          <tr>
                              <td><b>Insurance</b></td>
                              <td><?php $ins = explode(',',$charge->insurance); echo $ins[0].'% or INR '.$ins[1].' Which is Higher';?></td>                         
                          </tr>
                           <tr>
                              <td><b>Handling Charge </b></td>
                              <td> (70-100 Kg, Rs 50), (>100Kg, Rs 250)</td>
                          </tr>
                          <tr>
                              <td><b>COD Charge</b></td>
                              <td><?php echo 'Rs. '.$charge->topay;?></td>                         
                          </tr>
                           <tr>
                              <td><b>Min Charge</b></td>
                              <td><?php   if($min>0){ echo 'Rs. '.$min.' + GST';}else{ echo 'Not Applicable';} ?></td>
                          </tr>
                          
                          <tr>
                              <td><b>Divisor</b></td>
                              <td><?= $charge->divisor;?></td>
                          </tr>
                      </table>
                     </div>
                       <div class="col-lg-8">
                            <h4><b>ODA MATRIX</b></h4>
                            <table class="table table-responsive table-bordered" style="background: #f3f8ff;">
                                <tr>
                                    <td width="19%">Distance</td><td width="13%"> 0 – 100 </td><td width="13%">101-250 </td><td width="13%">251-500</td><td td width="15%"> 501-1000 </td><td width="17%">Above 1000 (Per kg)</td>
                                </tr>
                                <tr>
                                    <td>Upto 75 </td><td>500</td><td> 800</td><td> 1000</td><td> 1200 </td><td>3</td>
                                </tr>
                                <tr>
                                    <td>76 - 150 </td><td>800</td><td> 1000</td><td> 1500</td><td> 1700 </td><td>5</td>
                                </tr>
                                <tr>
                                    <td>151 - 300 </td><td>1000 </td><td>1200 </td><td>2000 </td><td> 2000</td><td> 7</td>
                                </tr>
                            </table>
                            </div> 
                      
                       <div class="col-lg-12">
                             <table class="table table-responsive table-striped">
                          <thead>
                              <tr>
                                  <th>Zone</th><th>N1</th><th>N2</th><th>N3</th>
                                  <th>W1</th><th>W2</th>
                                  <th>C1</th><th>C2</th>
                                  <th>S1</th><th>S2</th><th>S3</th>
                                  <th>E1</th><th>E2</th><th>E3</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php 
                               foreach ($b2b as $b2b){?>
                              <tr><td><b><?=$b2b->zone;?></b></td>
                                  <td><?=$b2b->N1;?></td><td><?=$b2b->N2;?></td><td><?=$b2b->N3;?></td>
                                  <td><?=$b2b->W1;?></td><td><?=$b2b->W2;?></td>
                                  <td><?=$b2b->C1;?></td><td><?=$b2b->C2;?></td>
                                  <td><?=$b2b->S1;?></td><td><?=$b2b->S2;?></td><td><?=$b2b->S3;?></td> 
                                  <td><?=$b2b->E1;?></td><td><?=$b2b->E2;?></td><td><?=$b2b->E3;?></td>  
                              </tr>
                              <?php }?>
                          </tbody>
                      </table> 
                          </div>
                       </div> 
                       <!------ Smartr B2B -------->                        
                              <?php }
                              $charge = $matrix_charge('Smartr'." ".$suffix); 
                              $b2b = $price('Smartr'." ".$suffix,'air_price');
                              $min = $minimum('Smartr'." ".$suffix); if($charge){?>
                       <div class="All Smartr Twenty Surface w-100 row m-0">
                      <div class="col-lg-12">
                         <h3 class="mb-3 mt-3"><img src="https://truxcargo.com/assets/img/Smartr.png" width="150" style="vertical-align: baseline;"></h3>
                         <h4 class="mb-1 mt-4"><b>Overheads</b></h4>
                      </div>
                     <div class="col-lg-4">
                     <table class="table table-responsive table-bordered" style="background: #f0f0f0;">
                          <tr>
                              <td><b>Min Billable Weight</b></td>
                              <td><?= $charge->weight;?> kg</td>
                          </tr>
                          <tr>
                              <td><b>Way Bill Charge</b></td>
                              <td>Rs. <?= $charge->docket;?></td>
                          </tr>                          
                          <tr>
                              <td><b>Fuel Surcharge</b></td>
                              <td><?php if(!empty($dfuel)){echo 'Rs. '.$dfuel->amt;} else{ echo $charge->fsc.'%';}?></td>
                          </tr>
                          <tr>
                              <td><b>RoV Surcharge</b></td>
                              <td><?php $rov = explode(',',$charge->rov); echo $rov[0].'%'; if(sizeof($rov)>1){echo ' or INR '.$rov[1].' Which is Higher';}?></td>   
                          </tr>
                          <tr>
                              <td><b>Insurance</b></td>
                              <td><?php $ins = explode(',',$charge->insurance); echo $ins[0].'% or INR '.$ins[1].' Which is Higher';?></td>                         
                          </tr>
                           <tr>
                              <td><b>Handling Charge </b></td>
                              <td> (71-200 Kg, Rs 100), (>200Kg, Rs 1000)</td>
                          </tr>
                          <tr>
                              <td><b>Pickup Charge </b></td>
                              <td> Rs 1/Kg or Rs. 100</td>
                          </tr>
                          <tr>
                              <td><b>COD Charge</b></td>
                              <td><?php echo 'Rs. '.$charge->topay;?></td>                         
                          </tr>
                           <tr>
                              <td><b>Min Charge</b></td>
                              <td><?php   if($min>0){ echo 'Rs. '.$min.' + GST';}else{ echo 'Not Applicable';} ?></td>
                          </tr>
                          
                          <tr>
                              <td><b>Divisor</b></td>
                              <td><?= $charge->divisor;?></td>
                          </tr>
                      </table>
                     </div>
                        
                      
                       <div class="col-lg-8">
                             <table class="table table-responsive table-striped">
                          <thead>
                              <tr>
                                  <th>Zone</th><th>N1</th><th>N2</th><th>N3</th>
                                  <th>W1</th><th>W2</th>                                 
                                  <th>S1</th><th>S2</th><th>S3</th>
                                  <th>E1</th><th>E2</th>
                                  <th>NE1</th><th>NE2</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php 
                               foreach ($b2b as $b2b){?>
                              <tr><td><b><?=$b2b->zone;?></b></td>
                                  <td><?=$b2b->N1;?></td><td><?=$b2b->N2;?></td><td><?=$b2b->N3;?></td>
                                  <td><?=$b2b->W1;?></td><td><?=$b2b->W2;?></td>                                  
                                  <td><?=$b2b->S1;?></td><td><?=$b2b->S2;?></td><td><?=$b2b->S3;?></td> 
                                  <td><?=$b2b->E1;?></td><td><?=$b2b->E2;?></td>
                                  <td><?=$b2b->NE1;?></td><td><?=$b2b->NE2;?></td>
                              </tr>
                              <?php }?>
                          </tbody>
                      </table> 
                          </div>
                       </div> 
                         <!------ Ekart B2B -------->                        
                              <?php }
                              $charge = $matrix_charge('Ekart B2B'." ".$suffix); 
                              $b2b = $price('Ekart B2B'." ".$suffix,'price');
                              $min = $minimum('Ekart B2B'." ".$suffix); if($charge){?>
                       <div class="All EkartB2B Twenty Surface w-100 row m-0">
                      <div class="col-lg-12">
                         <h3 class="mb-3 mt-3"><b> <img src="https://truxcargo.com/assets/img/ekart.png" width="150" style="vertical-align: baseline;"> B2B</b></h3>
                         <h4 class="mb-1 mt-4"><b>Overheads</b></h4>
                      </div>
                     <div class="col-lg-6">
                     <table class="table table-responsive table-bordered" style="background: #f0f0f0;">
                          <tr>
                              <td width="35%"><b>Min Billable Weight</b></td>
                              <td><?= $charge->weight;?> kg</td>
                          </tr>
                          <tr>
                              <td><b>Way Bill Charge</b></td>
                              <td>Rs. <?= $charge->docket;?></td>
                          </tr>                          
                          <tr>
                              <td><b>Fuel Surcharge</b></td>
                              <td><?php if(!empty($dfuel)){echo 'Rs. '.$dfuel->amt;} else{ echo $charge->fsc.'%';}?></td>
                          </tr>
                          <tr>
                              <td><b>RoV Surcharge</b></td>
                              <td><?php $rov = explode(',',$charge->rov); echo $rov[0].'%'; if(sizeof($rov)>1){echo ' or INR '.$rov[1].' Which is Higher';}?></td>   
                          </tr>
                          <tr>
                              <td><b>Insurance</b></td>
                              <td><?php $ins = explode(',',$charge->insurance); echo $ins[0].'% or INR '.$ins[1].' Which is Higher';?></td>                         
                          </tr>
                           <tr>
                              <td><b>Handling Charge </b></td>
                              <td> (>32-70 Kg, Rs 25), (>70Kg-200, Rs 250) (>200Kg, Rs 2500)</td>
                          </tr>
                          <tr>
                              <td><b>COD Charge</b></td>
                              <td><?php echo 'Rs. '.$charge->topay;?></td>                         
                          </tr>
                           <tr>
                              <td><b>Min Charge</b></td>
                              <td><?php   if($min>0){ echo 'Rs. '.$min.' + GST';}else{ echo 'Not Applicable';} ?></td>
                          </tr>
                          
                          <tr>
                              <td><b>Divisor</b></td>
                              <td><?= $charge->divisor;?></td>
                          </tr>
                      </table>
                     </div>
                       <div class="col-lg-6">
                           <table class="table table-responsive table-striped ">
                          <thead>
                              <tr><th>Zone</th><th>North</th><th>West</th><th>South</th><th>East</th><th>North East</th></tr>
                          </thead>
                          <tbody>
                              <?php foreach ($b2b as $b2b){?>
                           <tr>
                               <td><b><?= $b2b->zone;?></b></td>  
                               <td><?= $b2b->North;?></td>
                               <td><?= $b2b->West;?></td>
                               <td><?= $b2b->South;?></td>
                               <td><?= $b2b->East;?></td>
                               <td><?= $b2b->NorthEast;?></td>
                           </tr>
                              <?php }?>
                          </tbody>
                        </table> 
                          </div>
                       </div> 
                       
                        <!------ Rivigo -------->
                              <?php } if($this->user->fedex=='Yes'){
                              $charge = $matrix_charge('Rivigo'." ".$suffix); 
                              $b2b = $price('Rivigo'." ".$suffix,'rivigo');
                              $min = $minimum('Rivigo'." ".$suffix); if($charge){?>
                      <div class="All Rivigo Twenty Surface w-100 row m-0">  
                      <div class="col-lg-12">
                      <h3 class="mb-3 mt-3"><b> <img src="https://truxcargo.com/assets/img/rivigo.png" width="150" style="vertical-align: baseline;"> </b></h3>
                     <h4 class="mb-1 mt-4"><b>Overheads</b></h4>
                      </div>
                     <div class="col-lg-4">
                     <table class="table table-responsive table-bordered" style="background: #f0f0f0;">
                          <tr>
                              <td><b>Min Billable Weight</b></td>
                              <td><?= $charge->weight;?> kg</td>
                          </tr>
                          <tr>
                              <td><b>Way Bill Charge</b></td>
                              <td>Rs. <?= $charge->docket;?></td>
                          </tr>
                          <tr>
                              <td><b>Minimum chargeable Freight</b></td>
                              <td>Rs. <?= $charge->oda1;?></td>
                          </tr>
                          <tr>
                              <td><b>Fuel Surcharge</b></td>
                              <td><?php if(!empty($dfuel)){echo 'Rs. '.$dfuel->amt;} else{ echo $charge->fsc.'%';}?></td>
                          </tr>
                          <tr>
                              <td><b>RoV Surcharge</b></td>
                              <td><?php $rov = explode(',',$charge->rov); echo $rov[0].'%'; if(sizeof($rov)>1){echo ' or INR '.$rov[1].' Which is Higher';}?></td>   
                          </tr>
                          <tr>
                              <td><b>Insurance</b></td>
                              <td><?php $ins = explode(',',$charge->insurance); echo $ins[0].'% or INR '.$ins[1].' Which is Higher';?></td>                         
                          </tr>
                          <tr>
                               <tr>
                              <td><b>COD Charge</b></td>
                              <td><?php echo 'Rs. '.$charge->topay;?></td>                         
                          </tr>
                              <td><b>Pickup Charges</b></td>
                              <td><?php $oda = explode(',',$charge->oda); echo 'INR '.$oda[0].'/Kg or '.$oda[1].' Per Docket Which is Higher';?></td>
                          </tr>
                          <tr>
                              <td><b>Divisor</b></td>
                              <td><?= $charge->divisor;?></td>
                          </tr>
                           <tr>
                              <td><b>Min Charge</b></td>
                              <td><?php   if($min>0){ echo 'Rs. '.$min.' + GST';}else{ echo 'Not Applicable';} ?></td>
                          </tr>
                          <tr>
                              <td><b>Green Tax</b></td>
                              <td>All deliveries to Delhi NCR to be charged 1/kg, min 150/CN</td>
                          </tr>
                          <tr>
                              <td><b>RTO</b></td>
                              <td>Return to origin shipments to be charged at 100% of contracted rate + Rs. 150 per LR.</td>
                          </tr>
                      </table>
                     </div>
                       <div class="col-lg-8">
                             <table class="table table-responsive table-striped" >
                          <thead>
                              <tr>
                                  <th>Zone</th><th>N1</th><th>N2</th><th>N3</th>
                                  <th>W1</th><th>W2</th><th>W3</th>
                                  <th>S1</th><th>S2</th><th>C</th><th>E</th>
                                  <th>NE1</th><th>NE2</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php 
                               foreach ($b2b as $b2b){?>
                              <tr><td><b><?=$b2b->zone;?></b></td>
                                  <td><?=$b2b->N1 + $cost;?></td><td><?=$b2b->N2 + $cost;?></td><td><?=$b2b->N3 + $cost;?></td>
                                  <td><?=$b2b->W1 + $cost;?></td><td><?=$b2b->W2 + $cost;?></td><td><?=$b2b->W3 + $cost;?></td> 
                                  <td><?=$b2b->S1 + $cost;?></td><td><?=$b2b->S2 + $cost;?></td><td><?=$b2b->C + $cost;?></td><td><?=$b2b->E + $cost;?></td> 
                                  <td><?=$b2b->NE1 + $cost;?></td><td><?=$b2b->NE2 + $cost;?></td> 
                              </tr>
                              <?php }?>
                          </tbody>
                      </table> 
                          </div>
                      </div>
                       <?php } }?>
                        
                        <!------ Gati -------->                        
                         <?php 
                              $charge = $matrix_charge('Gati'." ".$suffix); 
                              $b2b = $price('Gati'." ".$suffix,'gati');
                              $min = $minimum('Gati'." ".$suffix); if($charge){?>
                        <div class="All Gati Twenty Surface w-100 row m-0">
                      <div class="col-lg-12">
                      <h3 class="mb-3 mt-3"><b> <img src="<?= base_url('assets/images/gati.png')?>" width="150" style="vertical-align: baseline;"> </b></h3>
                     <h4 class="mb-1 mt-4"><b>Overheads</b></h4>
                      </div>
                     <div class="col-lg-4">
                     <table class="table table-responsive table-bordered" style="background: #f0f0f0;">
                          <tr>
                              <td><b>Min Billable Weight</b></td>
                              <td><?= $charge->weight;?> kg</td>
                          </tr>
                          <tr>
                              <td><b>Way Bill Charge</b></td>
                              <td>Rs. <?= $charge->docket;?></td>
                          </tr>                          
                          <tr>
                              <td><b>Fuel Surcharge</b></td>
                              <td><?php if(!empty($dfuel)){echo 'Rs. '.$dfuel->amt;} else{ echo $charge->fsc.'%';}?></td>
                          </tr>
                           <tr>
                              <td><b>Handling Charge </b></td>
                              <td> (upto 32 kg – NIL), (32-70 Kg, Rs 10), (71-200Kg, Rs 100), (201-700 Kg, Rs 1000)</td>
                          </tr>
                          <tr>
                              <td><b>COD Charge</b></td>
                              <td><?php echo 'Rs. '.$charge->topay;?></td>                         
                          </tr>
                           <tr>
                              <td><b>Min Charge</b></td>
                              <td><?php   if($min>0){ echo 'Rs. '.$min.' + GST';}else{ echo 'Not Applicable';} ?></td>
                          </tr>
                          <tr>
                              <td><b>Green Tax</b></td>
                              <td>Rs. <?php echo $charge->oda1;?>/- for Delhi Shipment movement only  </td>
                          </tr>
                          <tr>
                              <td><b>State Charge</b></td>
                              <td>Rs. <?php echo $charge->oda1;?>/- For Kerala , J& K & North East Manipur and Nagaland States Charges  </td>
                          </tr>
                          <tr>
                              <td><b>Divisor</b></td>
                              <td><?= $charge->divisor;?></td>
                          </tr>
                      </table>
                     </div>
                      
                       <div class="col-lg-8">
                             <table class="table table-responsive table-striped">
                          <thead>
                              <tr>
                                  <th>Zone</th><th>N1</th><th>N2</th>
                                  <th>W1</th><th>W2</th>
                                  <th>S1</th><th>S2</th><th>E</th>
                                  <th>NE1</th><th>NE2</th>
                                  <th>SXR</th><th>IXZ</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php 
                               foreach ($b2b as $b2b){?>
                              <tr><td><b><?=$b2b->zone;?></b></td>
                                  <td><?=$b2b->N1 + $cost;?></td><td><?=$b2b->N2 + $cost;?></td>
                                  <td><?=$b2b->W1 + $cost;?></td><td><?=$b2b->W2 + $cost;?></td>
                                  <td><?=$b2b->S1 + $cost;?></td><td><?=$b2b->S2 + $cost;?></td><td><?=$b2b->E + $cost;?></td> 
                                  <td><?=$b2b->NE1 + $cost;?></td><td><?=$b2b->NE2 + $cost;?></td> 
                                  <td><?=$b2b->SXR + $cost;?></td><td><?=$b2b->IXZ + $cost;?></td>
                              </tr>
                              <?php }?>
                          </tbody>
                      </table> 
                          </div>
                        
                        <div class="col-lg-12">
                            <h4><b>ROV (Risk on Value)</b> : Owner's risk or Carrier risk</h4>
                            <table class="table table-responsive table-bordered" style="background: #f0f0f0;">
                          <tr>
                              <td width="16%"><b>ROV</b></td>
                              <td width="20%"><b> < Rs 10,000 per kg </b></td>
                              <td  width="25%">><b> >Rs 10000 & < Rs 25000 per kg</b></td>
                              <td><b> >Rs 25000 per kg or single shipment > 50 Lacs value</b></td>
                          </tr>
                          <tr>
                              <td>Carrier Risk</td>
                              <td>0.3 % or Min Rs 150</td>
                              <td>0.75 % or Min Rs 200</td>
                              <td>11% or Mi n Rs 250</td>
                          </tr>
                            </table>
                        </div>
                        <div class="col-lg-9">
                            <h4><b>ODA MATRIX</b></h4>
                            <table class="table table-responsive table-bordered" style="background: #f3f8ff;">
                                <tr>
                                    <td width="19%">Distance</td><td width="13%"> 0 – 50 </td><td width="13%">51-100 </td><td width="13%">101–250</td><td width="13%"> 251 – 500</td><td> 501-1000 </td><td width="13%">1001-2000</td>
                                </tr>
                                <tr>
                                    <td>Up to 25 </td><td>Nil</td><td> Nil</td><td> Nil</td><td> Nil</td><td> Nil</td><td> Nil</td>
                                </tr>
                                <tr>
                                    <td>26 - 100 </td><td>650</td><td> 750</td><td> 1000</td><td> 1150 </td><td>1500</td><td> 1750</td>
                                </tr>
                                <tr>
                                    <td>101 - 150 </td><td>1000</td><td> 1250</td><td> 1500</td><td> 1750 </td><td>2000 </td><td>2500</td>
                                </tr>
                                <tr>
                                    <td>151 - 200 </td><td>1250 </td><td>1500 </td><td>1750 </td><td>2000</td><td> 2250</td><td> 3000</td>
                                </tr>
                                <tr>
                                    <td>201 - 300 </td><td>1500</td><td> 1750</td><td> 2000</td><td> 2500 </td><td>3000</td><td> 3600</td>
                                </tr>
                                </tr>
                            </table>
                            </div> 
                        </div>
                         <!------ Oxygen -------->                        
                              <?php }
                              $charge = $matrix_charge('Oxyzen'." ".$suffix); 
                              $b2b = $price('Oxyzen'." ".$suffix,'oxy');
                              $min = $minimum('Oxyzen'." ".$suffix); if($charge){?>
                        <div class="All Oxyzen Twenty Surface w-100 row m-0"> 
                      <div class="col-lg-12">
                      <h3 class="mb-3 mt-3"><b> <img src="https://truxcargo.com/assets/img/Oxygen.png" width="150" style="vertical-align: baseline;"> </b></h3>
                     <h4 class="mb-1 mt-4"><b>Overheads</b></h4>
                      </div>
                     <div class="col-lg-6">
                     <table class="table table-responsive table-bordered" style="background: #f0f0f0;    display: inline-table;">
                          <tr>
                              <td width="40%"><b>Min Billable Weight</b></td>
                              <td  width="60%"><?= $charge->weight;?> kg</td>
                          </tr>
                          <tr>
                              <td><b>Way Bill Charge</b></td>
                              <td>Rs. <?= $charge->docket;?></td>
                          </tr>                         
                          <tr>
                              <td><b>Fuel Surcharge</b></td>
                              <td><?php if(!empty($dfuel)){echo 'Rs. '.$dfuel->amt;} else{ echo $charge->fsc.'%';}?></td>
                          </tr>
                          <tr>
                              <td><b>RoV Surcharge</b></td>
                              <td><?php $rov = explode(',',$charge->rov); echo $rov[0].'%'; if(sizeof($rov)>1){echo ' or INR '.$rov[1].' Which is Higher';}?></td>   
                          </tr>
                          <tr>
                              <td><b>Insurance</b></td>
                              <td><?php $ins = explode(',',$charge->insurance); echo $ins[0].'% or INR '.$ins[1].' Which is Higher';?></td>                         
                          </tr>
                          <tr>
                              <td><b>COD Charge</b></td>
                              <td><?php echo '1.5% of COD or Rs. '.$charge->topay.' Which is Higher';?></td>                         
                          </tr>
                         
                          <tr>
                              <td><b>Divisor</b></td>
                              <td><?= $charge->divisor;?></td>
                          </tr>
                           <tr>
                              <td><b>Min Charge</b></td>
                              <td><?php   if($min>0){ echo 'Rs. '.$min.' + GST';}else{ echo 'Not Applicable';} ?></td>
                          </tr>
                         
                      </table>
                     </div>
                       <div class="col-lg-6">
                          <table class="table table-responsive table-striped">
                          <thead>
                              <tr>
                                  <th>Zone</th>
                                  <th>N1</th><th>N2</th>
                                  <th>W</th><th>S</th><th>C</th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php 
                               foreach ($b2b as $b2b){?>
                              <tr><td><b><?=$b2b->zone;?></b></td>
                                  <td><?=$b2b->N1 + $cost;?></td><td><?=$b2b->N2 + $cost;?></td>
                                  <td><?=$b2b->W + $cost;?></td><td><?=$b2b->S + $cost;?></td><td><?=$b2b->C + $cost;?></td> 
                              </tr>
                              <?php }?>
                          </tbody>
                      </table> 
                          </div>
                        </div>                       
                       <?php }  ?>
               </div>
          </div>
    </div> 
  <script>
    function price(){
       var partner = $("#partner").val();   
       if(partner=='All'){ 
           $('.All').css('display', 'flex');
           $('.Ekart').css('display', 'table-row');
           $('.Ecom').css('display', 'table-row');
           $('.DTDC').css('display', 'table-row');
           $('.Amazon').css('display', 'table-row');
           $('.DelhiveryB2C').css('display', 'table-row');
           $('.Xpressbees').css('display', 'table-row');
       }
       else if(partner=='Ekart' || partner=='Ecom' || partner=='Amazon' || partner=='DTDC' || partner=='DelhiveryB2C' || partner=='Xpressbees'){  $('.All').css('display', 'none'); $('.'+partner).css('display', 'table-row');  $('.'+partner+'1').css('display', 'flex');}
       else { $('.All').css('display', 'none'); $('.'+partner).css('display', 'flex');}
      }
   </script> 