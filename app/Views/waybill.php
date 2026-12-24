<script>
function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;
     document.body.innerHTML = printContents;
     window.print();
     document.body.innerHTML = originalContents;    
 } 
</script>
<div class=" d-flex align-content-center mt-4">
    <div class="terms " style="min-height: 580px; width: 100%; margin: 0 "> 
    <div class="container" >
           <button class="pull-right btn btn-primary rounded-pill  m-1 mb-3" onclick="printDiv('pscan')" ><i class="fa fa-print"></i> Print</button>
       </div>
          <div class="container" id="pscan">
           <div class="waybill" id="waybill" >
               <div class="wd-50 border-right">
                   <div class="wd-70 border-right pd-3 height-60">
                      
                       <img src="<?= base_url("uploads/profile/{$this->wconfig->logo}");?>" style="height:55px">
                       
                   </div>
                   <div class="wd-30 pd-l height-60"><span class="line-height-60">Date : <?= date('d/m/Y', strtotime($output['date']));?></span></div>
                   <div class="wd-100 border-top pd-l pd-r pd-t border-bottom">
                       <h5 class="pull-left">1. FROM:</h5> 
                       <span class="pull-right">Drop-Off <div class="check"></div></span>
                   </div>
                   <div class="wd-100 pd-3"><span>Shipper's Name: <?= $output['sname'];?></span></div>
                   <div class="wd-100 pd-3 border-top"><span>Shipper's Phone Number: <?= $output['sphone'];?></span></div>
                    <div class="wd-100 pd-3 border-top"><span>Shipper's Company: <?= $output['scompany'];?></span></div>
                   <div class="wd-100 pd-3 border-top height-40 border-bottom"><span>Street Name: <?= $output['saddress'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>City: <?= $output['scity'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>State: <?= $output['sstate'];?></span></div>
                   <div class="wd-33 pd-3"><span>Postal Code: <?= $output['spincode'];?></span></div>
                   <div class="wd-100 pd-3 border-top border-bottom"><span>GST NO.: <?= $output['sgst'];?></span></div>
                   <div class="wd-100 pd-3 border-bottom">
                       <h5 class="pull-left">2. SHIPMENT INFORMATION</h5> 
                    </div>
                   <div class="wd-100 pd-3 border-bottom line-height-22"><span>SHIPPER'S REFERENCE NO. (25 characters): <?= $output['order_id'];?></span></div>
                   <div class="wd-50 pd-3 border-right"><span>INVOICE NO.: <?= $output['inv'];?></span></div>
                   <div class="wd-50 pd-3"><span>EWBN : <?= $output['ewaybill'];?></span></div>
                   
                   <div class="wd-50 pd-3 border-right border-top border-bottom"><span>TOTAL INVOICE VALUE: <?= $output['ivalue'];?></span></div>
                   <div class="wd-50 pd-3 border-top border-bottom"><span>Master Id: <?= $output['waybill'];?></span></div>
                </div>
               
                <!-- Right -->
              <div class="wd-50">
                  <div class="wd-100 pd-3 height-60"> <h4><b> &nbsp; <?= $output['lrnum'];?></b></h4></div>
                    <div class="wd-100 border-top pd-l pd-r pd-t border-bottom">
                       <h5 class="pull-left">1. TO:</h5> 
                       <span class="pull-right">Self Collect <div class="check"></div></span>
                   </div>
                   <div class="wd-100 pd-3"><span>Recipient's Name: <?= $output['cname'];?></span></div>
                   <div class="wd-100 pd-3 border-top"><span>Recipient's Phone Number: <?= $output['cphone'];?></span></div>
                    <div class="wd-100 pd-3 border-top"><span>Recipient's Company: <?= $output['ccompany'];?></span></div>
                    <div class="wd-100 pd-3 border-top height-40 border-bottom"><span>Street Name: <?= $output['caddress'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>City: <?= $output['ccity'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>State: <?= $output['cstate'];?></span></div>
                   <div class="wd-33 pd-3"><span> Postal Code: <?= $output['cpincode'];?></span></div>
                   <div class="wd-100 pd-3 border-top border-bottom"><span>GST NO.: <?= $output['cgst'];?></span></div>
                   <div class="wd-100 pd-3 border-bottom"><span>Client/Store/Address Code: <?= $output['cstore'];?></span></div>
                   
                   <div class="wd-40 pd-3 border-right border-bottom">
                       <h5 class="line-height-15">5. MOT:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> AIR <div class="check"></div></span>
                       <span class=" wd-100"> GROUND <div class="check"></div></span> 
                   </div>
                   
                   <div class="wd-60 pd-3 border-bottom">
                       <h5 class="line-height-15">6. SPECIAL HANDLING:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> FRAGILE <div class="check"></div> &nbsp; HEAVY (>30 KG) <div class="check"></div> &nbsp; DG. <div class="check"></div></span>
                       <span class=" wd-100"> VAL CARGO. <div class="check"></div></span> 
                   </div>
                   
                   <div class="wd-100 pd-3 border-bottom">
                        <span> POD on Invoice <div class="check"></div></span> 
                   </div>
               </div>
                
                <!-- right close --->
                <div class="wd-100">
                    <div class="wd-50">
                        <div class="wd-33  pd-b pd-t border-right height-125">
                            <span class="pd-3 wd-100 border-bottom height-22"># BOXES x DIMENSION (LxWxH) cm</span>
                            <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                     <?php  $weight2=0;for($i=0;$i<sizeof($output['length']);$i++){ $weight2 = $weight2 +$output['count'][$i]*$output['length'][$i]*$output['width'][$i]*$output['height'][$i]/4500; ?> 
                     <span class="border-bottom wd-100 <?php if($i==0){echo 'height-40';} else {echo 'line-height-15';}?>">
                          &nbsp;  <?php echo $output['count'][$i].': '.$output['length'][$i].' x '.$output['width'][$i].' x '.$output['height'][$i];?> 
                          </span><?php }?>
                       <span class="border-bottom wd-100 line-height-18"> &nbsp; </span>
                       <span class="wd-100 line-height-30"> &nbsp; </span>
                        </div>
                   <div class="wd-33  pd-b pd-t  border-right height-125">
                       <span class="pd-3 wd-100 border-bottom height-22">COMMODITY DESCRIPTION </span>
                       <span class="border-bottom wd-100 height-40"> &nbsp; <?= $output['description'];?></span>
                       <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="border-bottom wd-100 line-height-15"> &nbsp; </span> <?php }?>
                       <span class="wd-100 border-bottom line-height-30"> &nbsp; </span>
                       <span class="wd-100 line-height-18"> &nbsp; </span>
                    </div>
                   <div class="wd-33  pd-b pd-t height-125">
                       <span class="pd-3 wd-100 border-bottom height-22">TOTAL WEIGHT</span>
                       <span class="border-bottom wd-100 height-40">  &nbsp; <?php if(!empty($output['cweight'])){echo $weight= $output['cweight'];} else if($weight2>$output['weight']){ echo $weight=ceil($weight2);} else {echo $weight=$output['weight'];}?> kgs</span>
                       <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="border-bottom wd-100 line-height-15"> &nbsp; </span> <?php }?>
                       <span class="wd-100 border-bottom line-height-30"> &nbsp; </span>
                       <span class="wd-100 line-height-18"> &nbsp; </span>
                    </div>
                    </div>
                    <div class="wd-50">
                        <div class="wd-30 pd-3 border-right border-left height-125">
                       <h5 class="height-22 border-bottom-white">7. INSURANCE:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> FOV. <div class="check"></div> &nbsp; MARINE. <div class="check"></div></span>
                       <span class=" wd-100 line-height-15">VALUE: ..............</span> 
                       <span class=" wd-100 height-40 border-bottom-white">&nbsp;</span> 
                       <span class=" wd-100 line-height-30 border-bottom-white">&nbsp;</span> 
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="wd-100 line-height-15 border-bottom-white"> &nbsp; </span> <?php }?>
                    </div>
                   <div class="wd-70 pd-3 height-125">
                       <h5 class="line-height-22 border-bottom-white">8. PAYMENT:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> TRANSPORT: SHIPPER <div class="check"></div> &nbsp; RECIPIENT <div class="check"></div></span>
                        <span class=" wd-100 line-height-15"> DUTIES & TAXES: SHIPPER  <div class="check"></div> &nbsp; RECIPIENT <div class="check"></div></span>
                        <div class="height-40 wd-100 border-bottom-white">
                            <span class="wd-100 line-height-10"></span>
                            <span class=" wd-100 line-height-15">CASH ON DELIVERY  <?php if($output['topay']=='Yes'){ echo 'ToPay';} else if($output['ftopay']=='Yes'){ echo 'Franchise ToPay';} else {echo 'COD';}?>  AMOUNT: <i class="fa fa-inr"></i> <?= $output['cod'];?></span> 
                             <span class=" wd-100">CHEQUE ON DELIVERY <div class="check"></div> </span> 
                        </div>
                         <span class=" wd-100 line-height-30 border-bottom-white">CHEQUE BENEFICIARY'S NAME: ........................</span> 
                         <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="wd-100 line-height-15 border-bottom-white"> &nbsp; </span> <?php }?>
                     </div>
                        
                    </div>
                </div>
                
                <div class="wd-100 border-bottom border-top">
                    <div class="wd-50 border-right pd-3">
                        <span class="line-height-15">TOTAL NUMBER OF BOXES: <?= $output['qty'];?></span><br>
                       <span class="line-height-15">DOCUMENT RECEIVED: INVOICE <div class="check"></div> ()&nbsp; TAX FORMS  <div class="check"></div>() &nbsp; OTHERs  <div class="check"></div> ()..........</span><br>
                       <span class="wd-100 border-bottom pd-3" >No. Of DOCUMENTS:</span>
                        
                       <h5 class="pd-b pd-t">3. REQUIRED SIGNATURE - ORIGIN:</h5> 
                        <span class="pull-left">DELHIVERY EMP ID:.....................</span>
                       <span class="pull-right">SHIPPER'S SIGN:.....................</span>
                       <div class="wd-100  pd-3">
                        <span> &nbsp;</span>
                     </div>
                    </div>
                    <div class="wd-50 pd-3">
                      <h5>9. REQUIRED SIGNATURE - DESTINATION:</h5> 
                       <span class=" wd-100 line-height-22">RECIPIENT'S SIGNATURE AND STAMP:</span>
                       <span class=" wd-100 line-height-15">&nbsp;</span> 
                       <span class=" wd-100 line-height-16">DATE.............. &nbsp;  TIME..............</span>
                        <span class=" wd-100 line-height-30">&nbsp;</span>   
                    </div>
                </div>
                <div class="wd-70 pd-3 border-right">
                    <span class="line-height-15"><?= $this->wconfig->company;?>. REGISTERED OFFICE: <?= $this->wconfig->address;?></span><br>
                    <span class="line-height-15">CONTACT NUMBER: +91 <?= $this->wconfig->phone;?>.   PAN: <?= $this->wconfig->pan;?></span><br>
                    <span class="line-height-15">FOR TERMS & CONDITIONS, VISIT <?= $this->wconfig->website;?></span>
                </div>
                <div class="wd-30 pd-3"> <h3 class=" pull-right"><b> &nbsp; SHIPPER COPY</b></h3></div>
                
            </div>
            
            
            <!---- ORIGIN/ACCOUNTS COPY --->
            
            <div class="waybill" id="waybill" >
               <div class="wd-50 border-right">
                   <div class="wd-70 border-right pd-3 height-60">
                       
                       <img src="<?= base_url("uploads/profile/{$this->wconfig->logo}");?>" style="height:55px"> 
                   </div>
                   <div class="wd-30 pd-l height-60"><span class="line-height-60">Date : <?= date('d/m/Y', strtotime($output['date']));?></span></div>
                   <div class="wd-100 border-top pd-l pd-r pd-t border-bottom">
                       <h5 class="pull-left">1. FROM:</h5> 
                       <span class="pull-right">Drop-Off <div class="check"></div></span>
                   </div>
                   <div class="wd-100 pd-3"><span>Shipper's Name: <?= $output['sname'];?></span></div>
                   <div class="wd-100 pd-3 border-top"><span>Shipper's Phone Number: <?= $output['sphone'];?></span></div>
                    <div class="wd-100 pd-3 border-top"><span>Shipper's Company: <?= $output['scompany'];?></span></div>
                   <div class="wd-100 pd-3 border-top height-40 border-bottom"><span>Street Name: <?= $output['saddress'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>City: <?= $output['scity'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>State: <?= $output['sstate'];?></span></div>
                   <div class="wd-33 pd-3"><span>	Postal Code: <?= $output['spincode'];?></span></div>
                   <div class="wd-100 pd-3 border-top border-bottom"><span>GST NO.: <?= $output['sgst'];?></span></div>
                   <div class="wd-100 pd-3 border-bottom">
                       <h5 class="pull-left">2. SHIPMENT INFORMATION</h5> 
                    </div>
                   <div class="wd-100 pd-3 border-bottom line-height-22"><span>SHIPPER'S REFERENCE NO. (25 characters): <?= $output['order_id'];?></span></div>
                   <div class="wd-50 pd-3 border-right"><span>INVOICE NO.: <?= $output['inv'];?></span></div>
                   <div class="wd-50 pd-3"><span>EWBN : <?= $output['ewaybill'];?></span></div>
                   
                   <div class="wd-50 pd-3 border-right border-top border-bottom"><span>TOTAL INVOICE VALUE: <?= $output['ivalue'];?></span></div>
                   <div class="wd-50 pd-3 border-top border-bottom"><span>Master Id: <?= $output['waybill'];?></span></div>
                </div>
               
                <!-- Right -->
              <div class="wd-50">
                  <div class="wd-100 pd-3 height-60"> <h4><b> &nbsp; <?= $output['lrnum'];?></b></h4></div>
                    <div class="wd-100 border-top pd-l pd-r pd-t border-bottom">
                       <h5 class="pull-left">1. TO:</h5> 
                       <span class="pull-right">Self Collect <div class="check"></div></span>
                   </div>
                   <div class="wd-100 pd-3"><span>Recipient's Name: <?= $output['cname'];?></span></div>
                   <div class="wd-100 pd-3 border-top"><span>Recipient's Phone Number: <?= $output['cphone'];?></span></div>
                    <div class="wd-100 pd-3 border-top"><span>Recipoent's Company: <?= $output['ccompany'];?></span></div>
                    <div class="wd-100 pd-3 border-top height-40 border-bottom"><span>Street Name: <?= $output['caddress'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>City: <?= $output['ccity'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>State: <?= $output['cstate'];?></span></div>
                   <div class="wd-33 pd-3"><span>Postal Code: <?= $output['cpincode'];?></span></div>
                   <div class="wd-100 pd-3 border-top border-bottom"><span>GST NO.: <?= $output['cgst'];?></span></div>
                   <div class="wd-100 pd-3 border-bottom"><span>Client/Store/Address Code: <?= $output['cstore'];?></span></div>
                   
                   <div class="wd-40 pd-3 border-right border-bottom">
                       <h5 class="line-height-15">5. MOT:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> AIR <div class="check"></div></span>
                       <span class=" wd-100"> GROUND <div class="check"></div></span> 
                   </div>
                   
                   <div class="wd-60 pd-3 border-bottom">
                       <h5 class="line-height-15">6. SPECIAL HANDLING:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> FRAGILE <div class="check"></div> &nbsp; HEAVY (>30 KG) <div class="check"></div> &nbsp; DG. <div class="check"></div></span>
                       <span class=" wd-100"> VAL CARGO. <div class="check"></div></span> 
                   </div>
                   
                   <div class="wd-100 pd-3 border-bottom">
                        <span> POD on Invoice <div class="check"></div></span> 
                   </div>
               </div>
                
                <!-- right close --->
                <div class="wd-100">
                    <div class="wd-50">
                        <div class="wd-33  pd-b pd-t border-right height-125">
                            <span class="pd-3 wd-100 border-bottom height-22"># BOXES x DIMENSION (LxWxH) cm</span>
                            <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                     <?php for($i=0;$i<sizeof($output['length']);$i++){ ?> 
                     <span class="border-bottom wd-100 <?php if($i==0){echo 'height-40';} else {echo 'line-height-15';}?>">
                          &nbsp;  <?php echo $output['count'][$i].': '.$output['length'][$i].' x '.$output['width'][$i].' x '.$output['height'][$i];?> 
                          </span><?php }?>
                       <span class="border-bottom wd-100 line-height-18"> &nbsp; </span>
                       <span class="wd-100 line-height-30"> &nbsp; </span>
                        </div>
                   <div class="wd-33  pd-b pd-t  border-right height-125">
                       <span class="pd-3 wd-100 border-bottom height-22">COMMODITY DESCRIPTION </span>
                       <span class="border-bottom wd-100 height-40"> &nbsp; <?= $output['description'];?></span>
                       <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="border-bottom wd-100 line-height-15"> &nbsp; </span> <?php }?>
                       <span class="wd-100 border-bottom line-height-30"> &nbsp; </span>
                       <span class="wd-100 line-height-18"> &nbsp; </span>
                    </div>
                   <div class="wd-33  pd-b pd-t height-125">
                       <span class="pd-3 wd-100 border-bottom height-22">TOTAL WEIGHT</span>
                       <span class="border-bottom wd-100 height-40">  &nbsp; <?= $weight;?> kgs</span>
                       <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="border-bottom wd-100 line-height-15"> &nbsp; </span> <?php }?>
                       <span class="wd-100 border-bottom line-height-30"> &nbsp; </span>
                       <span class="wd-100 line-height-18"> &nbsp; </span>
                    </div>
                   
                   
                    </div>
                    <div class="wd-50">
                        <div class="wd-30 pd-3 border-right border-left height-125">
                       <h5 class="height-22 border-bottom-white">7. INSURANCE:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> FOV. <div class="check"></div> &nbsp; MARINE. <div class="check"></div></span>
                       <span class=" wd-100 line-height-15">VALUE: ..............</span> 
                       <span class=" wd-100 height-40 border-bottom-white">&nbsp;</span> 
                       <span class=" wd-100 line-height-30 border-bottom-white">&nbsp;</span> 
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="wd-100 line-height-15 border-bottom-white"> &nbsp; </span> <?php }?>
                    </div>
                   <div class="wd-70 pd-3 height-125">
                       <h5 class="line-height-22 border-bottom-white">8. PAYMENT:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> TRANSPORT: SHIPPER <div class="check"></div> &nbsp; RECIPIENT <div class="check"></div></span>
                        <span class=" wd-100 line-height-15"> DUTIES & TAXES: SHIPPER  <div class="check"></div> &nbsp; RECIPIENT <div class="check"></div></span>
                        <div class="height-40 wd-100 border-bottom-white">
                            <span class="wd-100 line-height-10"></span>
                             <span class=" wd-100 line-height-15"><?php if($output['topay']=='Yes'){ echo 'ToPay';} else if($output['ftopay']=='Yes'){ echo 'Franchise ToPay';} else {echo 'COD';}?>  AMOUNT: <i class="fa fa-inr"></i> <?= $output['cod'];?></span> 
                             <span class=" wd-100">CHEQUE ON DELIVERY <div class="check"></div> </span> 
                        </div>
                         <span class=" wd-100 line-height-30 border-bottom-white">CHEQUE BENEFICIARY'S NAME: ........................</span> 
                         <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="wd-100 line-height-15 border-bottom-white"> &nbsp; </span> <?php }?>
                     </div>
                        
                    </div>
                </div>
                
                <div class="wd-100 border-bottom border-top">
                    <div class="wd-50 border-right pd-3">
                        <span class="line-height-15">TOTAL NUMBER OF BOXES: <?= $output['qty'];?></span><br>
                       <span class="line-height-15">DOCUMENT RECEIVED: INVOICE <div class="check"></div> ()&nbsp; TAX FORMS  <div class="check"></div>() &nbsp; OTHERs  <div class="check"></div> ()..........</span><br>
                       <span class="wd-100 border-bottom pd-3" >No. Of DOCUMENTS:</span>
                        
                       <h5 class="pd-b pd-t">3. REQUIRED SIGNATURE - ORIGIN:</h5> 
                        <span class="pull-left">DELHIVERY EMP ID:.....................</span>
                       <span class="pull-right">SHIPPER'S SIGN:.....................</span>
                       <div class="wd-100  pd-3">
                        <span> &nbsp;</span>
                     </div>
                    </div>
                    <div class="wd-50 pd-3">
                      <h5>9. REQUIRED SIGNATURE - DESTINATION:</h5> 
                       <span class=" wd-100 line-height-22">RECIPIENT'S SIGNATURE AND STAMP:</span>
                       <span class=" wd-100 line-height-15">&nbsp;</span> 
                       <span class=" wd-100 line-height-16">DATE.............. &nbsp;  TIME..............</span>
                        <span class=" wd-100 line-height-30">&nbsp;</span>   
                    </div>
                </div>
                <div class="wd-70 pd-3 border-right">
                    <span class="line-height-15"><?= $this->wconfig->company;?>. REGISTERED OFFICE: <?= $this->wconfig->address;?></span><br>
                    <span class="line-height-15">CONTACT NUMBER: +91 <?= $this->wconfig->phone;?>.   PAN: <?= $this->wconfig->pan;?></span><br>
                    <span class="line-height-15">FOR TERMS & CONDITIONS, VISIT <?= $this->wconfig->website;?></span>
                </div>
                <div class="wd-30 pd-3"> <h3 class=" pull-right"><b> &nbsp; ORIGIN/ACCOUNTS COPY</b></h3></div>
                
            </div>
            
            
            <!--- REGULATORY COPY--->
          <div class="waybill" id="waybill" >
               <div class="wd-50 border-right">
                   <div class="wd-70 border-right pd-3 height-60">
                        <img src="<?= base_url("uploads/profile/{$this->wconfig->logo}");?>" style="height:55px"> 
                   </div>
                   <div class="wd-30 pd-l height-60"><span class="line-height-60">Date : <?= date('d/m/Y', strtotime($output['date']));?></span></div>
                   <div class="wd-100 border-top pd-l pd-r pd-t border-bottom">
                       <h5 class="pull-left">1. FROM:</h5> 
                       <span class="pull-right">Drop-Off <div class="check"></div></span>
                   </div>
                   <div class="wd-100 pd-3"><span>Shipper's Name: <?= $output['sname'];?></span></div>
                   <div class="wd-100 pd-3 border-top"><span>Shipper's Phone Number: <?= $output['sphone'];?></span></div>
                    <div class="wd-100 pd-3 border-top"><span>Shipper's Company: <?= $output['scompany'];?></span></div>
                   <div class="wd-100 pd-3 border-top height-40 border-bottom"><span>Street Name: <?= $output['saddress'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>City: <?= $output['scity'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>State: <?= $output['sstate'];?></span></div>
                   <div class="wd-33 pd-3"><span>	Postal Code: <?= $output['spincode'];?></span></div>
                   <div class="wd-100 pd-3 border-top border-bottom"><span>GST NO.: <?= $output['sgst'];?></span></div>
                   <div class="wd-100 pd-3 border-bottom">
                       <h5 class="pull-left">2. SHIPMENT INFORMATION</h5> 
                    </div>
                   <div class="wd-100 pd-3 border-bottom line-height-22"><span>SHIPPER'S REFERENCE NO. (25 characters): <?= $output['order_id'];?></span></div>
                   <div class="wd-50 pd-3 border-right"><span>INVOICE NO.: <?= $output['inv'];?></span></div>
                   <div class="wd-50 pd-3"><span>EWBN : <?= $output['ewaybill'];?></span></div>
                   
                   <div class="wd-50 pd-3 border-right border-top border-bottom"><span>TOTAL INVOICE VALUE: <?= $output['ivalue'];?></span></div>
                   <div class="wd-50 pd-3 border-top border-bottom"><span>Master Id: <?= $output['waybill'];?></span></div>
                </div>
               
                <!-- Right -->
              <div class="wd-50">
                  <div class="wd-100 pd-3 height-60"> <h4><b> &nbsp; <?= $output['lrnum'];?></b></h4></div>
                    <div class="wd-100 border-top pd-l pd-r pd-t border-bottom">
                       <h5 class="pull-left">1. TO:</h5> 
                       <span class="pull-right">Self Collect <div class="check"></div></span>
                   </div>
                   <div class="wd-100 pd-3"><span>Recipient's Name: <?= $output['cname'];?></span></div>
                   <div class="wd-100 pd-3 border-top"><span>Recipient's Phone Number: <?= $output['cphone'];?></span></div>
                    <div class="wd-100 pd-3 border-top"><span>Recipient's Company: <?= $output['ccompany'];?></span></div>
                    <div class="wd-100 pd-3 border-top height-40 border-bottom"><span>Street Name: <?= $output['caddress'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>City: <?= $output['ccity'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>State: <?= $output['cstate'];?></span></div>
                   <div class="wd-33 pd-3"><span>	Postal Code: <?= $output['cpincode'];?></span></div>
                   <div class="wd-100 pd-3 border-top border-bottom"><span>GST NO.: <?= $output['cgst'];?></span></div>
                   <div class="wd-100 pd-3 border-bottom"><span>Client/Store/Address Code: <?= $output['cstore'];?></span></div>
                   
                   <div class="wd-40 pd-3 border-right border-bottom">
                       <h5 class="line-height-15">5. MOT:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> AIR <div class="check"></div></span>
                       <span class=" wd-100"> GROUND <div class="check"></div></span> 
                   </div>
                   
                   <div class="wd-60 pd-3 border-bottom">
                       <h5 class="line-height-15">6. SPECIAL HANDLING:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> FRAGILE <div class="check"></div> &nbsp; HEAVY (>30 KG) <div class="check"></div> &nbsp; DG. <div class="check"></div></span>
                       <span class=" wd-100"> VAL CARGO. <div class="check"></div></span> 
                   </div>
                   
                   <div class="wd-100 pd-3 border-bottom">
                        <span> POD on Invoice <div class="check"></div></span> 
                   </div>
               </div>
                
                <!-- right close --->
                <div class="wd-100">
                    <div class="wd-50">
                        <div class="wd-33  pd-b pd-t border-right height-125">
                            <span class="pd-3 wd-100 border-bottom height-22"># BOXES x DIMENSION (LxWxH) cm</span>
                            <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                     <?php for($i=0;$i<sizeof($output['length']);$i++){ ?> 
                     <span class="border-bottom wd-100 <?php if($i==0){echo 'height-40';} else {echo 'line-height-15';}?>">
                          &nbsp;  <?php echo $output['count'][$i].': '.$output['length'][$i].' x '.$output['width'][$i].' x '.$output['height'][$i];?> 
                          </span><?php }?>
                       <span class="border-bottom wd-100 line-height-18"> &nbsp; </span>
                       <span class="wd-100 line-height-30"> &nbsp; </span>
                        </div>
                   <div class="wd-33  pd-b pd-t  border-right height-125">
                       <span class="pd-3 wd-100 border-bottom height-22">COMMODITY DESCRIPTION </span>
                       <span class="border-bottom wd-100 height-40"> &nbsp; <?= $output['description'];?></span>
                       <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="border-bottom wd-100 line-height-15"> &nbsp; </span> <?php }?>
                       <span class="wd-100 border-bottom line-height-30"> &nbsp; </span>
                       <span class="wd-100 line-height-18"> &nbsp; </span>
                    </div>
                   <div class="wd-33  pd-b pd-t height-125">
                       <span class="pd-3 wd-100 border-bottom height-22">TOTAL WEIGHT</span>
                       <span class="border-bottom wd-100 height-40">  &nbsp; <?= $weight;?> kgs</span>
                       <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="border-bottom wd-100 line-height-15"> &nbsp; </span> <?php }?>
                       <span class="wd-100 border-bottom line-height-30"> &nbsp; </span>
                       <span class="wd-100 line-height-18"> &nbsp; </span>
                    </div>
                   
                   
                    </div>
                    <div class="wd-50">
                        <div class="wd-30 pd-3 border-right border-left height-125">
                       <h5 class="height-22 border-bottom-white">7. INSURANCE:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> FOV. <div class="check"></div> &nbsp; MARINE. <div class="check"></div></span>
                       <span class=" wd-100 line-height-15">VALUE: ..............</span> 
                       <span class=" wd-100 height-40 border-bottom-white">&nbsp;</span> 
                       <span class=" wd-100 line-height-30 border-bottom-white">&nbsp;</span> 
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="wd-100 line-height-15 border-bottom-white"> &nbsp; </span> <?php }?>
                    </div>
                   <div class="wd-70 pd-3 height-125">
                       <h5 class="line-height-22 border-bottom-white">8. PAYMENT:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> TRANSPORT: SHIPPER <div class="check"></div> &nbsp; RECIPIENT <div class="check"></div></span>
                        <span class=" wd-100 line-height-15"> DUTIES & TAXES: SHIPPER  <div class="check"></div> &nbsp; RECIPIENT <div class="check"></div></span>
                        <div class="height-40 wd-100 border-bottom-white">
                            <span class="wd-100 line-height-10"></span>
                             <span class=" wd-100 line-height-15"><?php if($output['topay']=='Yes'){ echo 'ToPay';} else if($output['ftopay']=='Yes'){ echo 'Franchise ToPay';} else {echo 'COD';}?>  AMOUNT: <i class="fa fa-inr"></i> <?= $output['cod'];?></span> 
                             <span class=" wd-100">CHEQUE ON DELIVERY <div class="check"></div> </span> 
                        </div>
                         <span class=" wd-100 line-height-30 border-bottom-white">CHEQUE BENEFICIARY'S NAME: ........................</span> 
                         <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="wd-100 line-height-15 border-bottom-white"> &nbsp; </span> <?php }?>
                     </div>
                        
                    </div>
                </div>
                
                <div class="wd-100 border-bottom border-top">
                    <div class="wd-50 border-right pd-3">
                        <span class="line-height-15">TOTAL NUMBER OF BOXES: <?= $output['qty'];?></span><br>
                       <span class="line-height-15">DOCUMENT RECEIVED: INVOICE <div class="check"></div> ()&nbsp; TAX FORMS  <div class="check"></div>() &nbsp; OTHERs  <div class="check"></div> ()..........</span><br>
                       <span class="wd-100 border-bottom pd-3" >No. Of DOCUMENTS:</span>
                        
                       <h5 class="pd-b pd-t">3. REQUIRED SIGNATURE - ORIGIN:</h5> 
                        <span class="pull-left">DELHIVERY EMP ID:.....................</span>
                       <span class="pull-right">SHIPPER'S SIGN:.....................</span>
                       <div class="wd-100  pd-3">
                        <span> &nbsp;</span>
                     </div>
                    </div>
                    <div class="wd-50 pd-3">
                      <h5>9. REQUIRED SIGNATURE - DESTINATION:</h5> 
                       <span class=" wd-100 line-height-22">RECIPIENT'S SIGNATURE AND STAMP:</span>
                       <span class=" wd-100 line-height-15">&nbsp;</span> 
                       <span class=" wd-100 line-height-16">DATE.............. &nbsp;  TIME..............</span>
                        <span class=" wd-100 line-height-30">&nbsp;</span>   
                    </div>
                </div>
                <div class="wd-70 pd-3 border-right">
                    <span class="line-height-15"><?= $this->wconfig->company;?>. REGISTERED OFFICE: <?= $this->wconfig->address;?></span><br>
                    <span class="line-height-15">CONTACT NUMBER: +91 <?= $this->wconfig->phone;?>.   PAN: <?= $this->wconfig->pan;?></span><br>
                    <span class="line-height-15">FOR TERMS & CONDITIONS, VISIT <?= $this->wconfig->website;?></span>
                </div>
                <div class="wd-30 pd-3"> <h3 class=" pull-right"><b> &nbsp; REGULATORY COPY</b></h3></div>
                
            </div>
            <!--- LM POD  --->
           <div class="waybill" id="waybill" >
               <div class="wd-50 border-right">
                   <div class="wd-70 border-right pd-3 height-60">
                        <img src="<?= base_url("uploads/profile/{$this->wconfig->logo}");?>" style="height:55px"> 
                   </div>
                   <div class="wd-30 pd-l height-60"><span class="line-height-60">Date : <?= date('d/m/Y', strtotime($output['date']));?></span></div>
                   <div class="wd-100 border-top pd-l pd-r pd-t border-bottom">
                       <h5 class="pull-left">1. FROM:</h5> 
                       <span class="pull-right">Drop-Off <div class="check"></div></span>
                   </div>
                   <div class="wd-100 pd-3"><span>Shipper's Name: <?= $output['sname'];?></span></div>
                   <div class="wd-100 pd-3 border-top"><span>Shipper's Phone Number: <?= $output['sphone'];?></span></div>
                    <div class="wd-100 pd-3 border-top"><span>Shipper's Company: <?= $output['scompany'];?></span></div>
                   <div class="wd-100 pd-3 border-top height-40 border-bottom"><span>Street Name: <?= $output['saddress'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>City: <?= $output['scity'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>State: <?= $output['sstate'];?></span></div>
                   <div class="wd-33 pd-3"><span>	Postal Code: <?= $output['spincode'];?></span></div>
                   <div class="wd-100 pd-3 border-top border-bottom"><span>GST NO.: <?= $output['sgst'];?></span></div>
                   <div class="wd-100 pd-3 border-bottom">
                       <h5 class="pull-left">2. SHIPMENT INFORMATION</h5> 
                    </div>
                   <div class="wd-100 pd-3 border-bottom line-height-22"><span>SHIPPER'S REFERENCE NO. (25 characters): <?= $output['order_id'];?></span></div>
                   <div class="wd-50 pd-3 border-right"><span>INVOICE NO.: <?= $output['inv'];?></span></div>
                   <div class="wd-50 pd-3"><span>EWBN : <?= $output['ewaybill'];?></span></div>
                   
                   <div class="wd-50 pd-3 border-right border-top border-bottom"><span>TOTAL INVOICE VALUE: <?= $output['ivalue'];?></span></div>
                   <div class="wd-50 pd-3 border-top border-bottom"><span>Master Id: <?= $output['waybill'];?></span></div>
                </div>
               
                <!-- Right -->
              <div class="wd-50">
                  <div class="wd-100 pd-3 height-60"> <h4><b> &nbsp; <?= $output['lrnum'];?></b></h4></div>
                    <div class="wd-100 border-top pd-l pd-r pd-t border-bottom">
                       <h5 class="pull-left">1. TO:</h5> 
                       <span class="pull-right">Self Collect <div class="check"></div></span>
                   </div>
                   <div class="wd-100 pd-3"><span>Recipient's Name: <?= $output['cname'];?></span></div>
                   <div class="wd-100 pd-3 border-top"><span>Recipient's Phone Number: <?= $output['cphone'];?></span></div>
                    <div class="wd-100 pd-3 border-top"><span>Recipient's Company: <?= $output['ccompany'];?></span></div>
                    <div class="wd-100 pd-3 border-top height-40 border-bottom"><span>Street Name: <?= $output['caddress'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>City: <?= $output['ccity'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>State: <?= $output['cstate'];?></span></div>
                   <div class="wd-33 pd-3"><span>	Postal Code: <?= $output['cpincode'];?></span></div>
                   <div class="wd-100 pd-3 border-top border-bottom"><span>GST NO.: <?= $output['cgst'];?></span></div>
                   <div class="wd-100 pd-3 border-bottom"><span>Client/Store/Address Code: <?= $output['cstore'];?></span></div>
                   
                   <div class="wd-40 pd-3 border-right border-bottom">
                       <h5 class="line-height-15">5. MOT:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> AIR <div class="check"></div></span>
                       <span class=" wd-100"> GROUND <div class="check"></div></span> 
                   </div>
                   
                   <div class="wd-60 pd-3 border-bottom">
                       <h5 class="line-height-15">6. SPECIAL HANDLING:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> FRAGILE <div class="check"></div> &nbsp; HEAVY (>30 KG) <div class="check"></div> &nbsp; DG. <div class="check"></div></span>
                       <span class=" wd-100"> VAL CARGO. <div class="check"></div></span> 
                   </div>
                   
                   <div class="wd-100 pd-3 border-bottom">
                        <span> POD on Invoice <div class="check"></div></span> 
                   </div>
               </div>
                
                <!-- right close --->
                <div class="wd-100">
                    <div class="wd-50">
                        <div class="wd-33  pd-b pd-t border-right height-125">
                            <span class="pd-3 wd-100 border-bottom height-22"># BOXES x DIMENSION (LxWxH) cm</span>
                            <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                     <?php for($i=0;$i<sizeof($output['length']);$i++){ ?> 
                     <span class="border-bottom wd-100 <?php if($i==0){echo 'height-40';} else {echo 'line-height-15';}?>">
                          &nbsp;  <?php echo $output['count'][$i].': '.$output['length'][$i].' x '.$output['width'][$i].' x '.$output['height'][$i];?> 
                          </span><?php }?>
                       <span class="border-bottom wd-100 line-height-18"> &nbsp; </span>
                       <span class="wd-100 line-height-30"> &nbsp; </span>
                        </div>
                   <div class="wd-33  pd-b pd-t  border-right height-125">
                       <span class="pd-3 wd-100 border-bottom height-22">COMMODITY DESCRIPTION </span>
                       <span class="border-bottom wd-100 height-40"> &nbsp; <?= $output['description'];?></span>
                       <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="border-bottom wd-100 line-height-15"> &nbsp; </span> <?php }?>
                       <span class="wd-100 border-bottom line-height-30"> &nbsp; </span>
                       <span class="wd-100 line-height-18"> &nbsp; </span>
                    </div>
                   <div class="wd-33  pd-b pd-t height-125">
                       <span class="pd-3 wd-100 border-bottom height-22">TOTAL WEIGHT</span>
                       <span class="border-bottom wd-100 height-40">  &nbsp; <?= $weight;?> kgs</span>
                       <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="border-bottom wd-100 line-height-15"> &nbsp; </span> <?php }?>
                       <span class="wd-100 border-bottom line-height-30"> &nbsp; </span>
                       <span class="wd-100 line-height-18"> &nbsp; </span>
                    </div>
                   
                   
                    </div>
                    <div class="wd-50">
                        <div class="wd-30 pd-3 border-right border-left height-125">
                       <h5 class="height-22 border-bottom-white">7. INSURANCE:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> FOV. <div class="check"></div> &nbsp; MARINE. <div class="check"></div></span>
                       <span class=" wd-100 line-height-15">VALUE: ..............</span> 
                       <span class=" wd-100 height-40 border-bottom-white">&nbsp;</span> 
                       <span class=" wd-100 line-height-30 border-bottom-white">&nbsp;</span> 
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="wd-100 line-height-15 border-bottom-white"> &nbsp; </span> <?php }?>
                    </div>
                   <div class="wd-70 pd-3 height-125">
                       <h5 class="line-height-22 border-bottom-white">8. PAYMENT:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> TRANSPORT: SHIPPER <div class="check"></div> &nbsp; RECIPIENT <div class="check"></div></span>
                        <span class=" wd-100 line-height-15"> DUTIES & TAXES: SHIPPER  <div class="check"></div> &nbsp; RECIPIENT <div class="check"></div></span>
                        <div class="height-40 wd-100 border-bottom-white">
                            <span class="wd-100 line-height-10"></span>
                             <span class=" wd-100 line-height-15"><?php if($output['topay']=='Yes'){ echo 'ToPay';} else if($output['ftopay']=='Yes'){ echo 'Franchise ToPay';} else {echo 'COD';}?>  AMOUNT: <i class="fa fa-inr"></i> <?= $output['cod'];?></span> 
                             <span class=" wd-100">CHEQUE ON DELIVERY <div class="check"></div> </span> 
                        </div>
                         <span class=" wd-100 line-height-30 border-bottom-white">CHEQUE BENEFICIARY'S NAME: ........................</span> 
                         <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="wd-100 line-height-15 border-bottom-white"> &nbsp; </span> <?php }?>
                     </div>
                        
                    </div>
                </div>
                
                <div class="wd-100 border-bottom border-top">
                    <div class="wd-50 border-right pd-3">
                        <span class="line-height-15">TOTAL NUMBER OF BOXES: <?= $output['qty'];?></span><br>
                       <span class="line-height-15">DOCUMENT RECEIVED: INVOICE <div class="check"></div> ()&nbsp; TAX FORMS  <div class="check"></div>() &nbsp; OTHERs  <div class="check"></div> ()..........</span><br>
                       <span class="wd-100 border-bottom pd-3" >No. Of DOCUMENTS:</span>
                        
                       <h5 class="pd-b pd-t">3. REQUIRED SIGNATURE - ORIGIN:</h5> 
                        <span class="pull-left">DELHIVERY EMP ID:.....................</span>
                       <span class="pull-right">SHIPPER'S SIGN:.....................</span>
                       <div class="wd-100  pd-3">
                        <span> &nbsp;</span>
                     </div>
                    </div>
                    <div class="wd-50 pd-3">
                      <h5>9. REQUIRED SIGNATURE - DESTINATION:</h5> 
                       <span class=" wd-100 line-height-22">RECIPIENT'S SIGNATURE AND STAMP:</span>
                       <span class=" wd-100 line-height-15">&nbsp;</span> 
                       <span class=" wd-100 line-height-16">DATE.............. &nbsp;  TIME..............</span>
                        <span class=" wd-100 line-height-30">&nbsp;</span>   
                    </div>
                </div>
                <div class="wd-70 pd-3 border-right">
                    <span class="line-height-15"><?= $this->wconfig->company;?>. REGISTERED OFFICE: <?= $this->wconfig->address;?></span><br>
                    <span class="line-height-15">CONTACT NUMBER: +91 <?= $this->wconfig->phone;?>.   PAN: <?= $this->wconfig->pan;?></span><br>
                    <span class="line-height-15">FOR TERMS & CONDITIONS, VISIT <?= $this->wconfig->website;?></span>
                </div>
                <div class="wd-30 pd-3"> <h3 class=" pull-right"><b> &nbsp; LM POD COPY</b></h3></div>
                
            </div>
            <!--- RECIPIENT COPY -->
            <div class="waybill" id="waybill" >
               <div class="wd-50 border-right">
                   <div class="wd-70 border-right pd-3 height-60">
                        <img src="<?= base_url("uploads/profile/{$this->wconfig->logo}");?>" style="height:55px"> 
                   </div>
                   <div class="wd-30 pd-l height-60"><span class="line-height-60">Date : <?= date('d/m/Y', strtotime($output['date']));?></span></div>
                   <div class="wd-100 border-top pd-l pd-r pd-t border-bottom">
                       <h5 class="pull-left">1. FROM:</h5> 
                       <span class="pull-right">Drop-Off <div class="check"></div></span>
                   </div>
                   <div class="wd-100 pd-3"><span>Shipper's Name: <?= $output['sname'];?></span></div>
                   <div class="wd-100 pd-3 border-top"><span>Shipper's Phone Number: <?= $output['sphone'];?></span></div>
                    <div class="wd-100 pd-3 border-top"><span>Shipper's Company: <?= $output['scompany'];?></span></div>
                   <div class="wd-100 pd-3 border-top height-40 border-bottom"><span>Street Name: <?= $output['saddress'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>City: <?= $output['scity'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>State: <?= $output['sstate'];?></span></div>
                   <div class="wd-33 pd-3"><span>	Postal Code: <?= $output['spincode'];?></span></div>
                   <div class="wd-100 pd-3 border-top border-bottom"><span>GST NO.: <?= $output['sgst'];?></span></div>
                   <div class="wd-100 pd-3 border-bottom">
                       <h5 class="pull-left">2. SHIPMENT INFORMATION</h5> 
                    </div>
                   <div class="wd-100 pd-3 border-bottom line-height-22"><span>SHIPPER'S REFERENCE NO. (25 characters): <?= $output['order_id'];?></span></div>
                   <div class="wd-50 pd-3 border-right"><span>INVOICE NO.: <?= $output['inv'];?></span></div>
                   <div class="wd-50 pd-3"><span>EWBN : <?= $output['ewaybill'];?></span></div>
                   
                   <div class="wd-50 pd-3 border-right border-top border-bottom"><span>TOTAL INVOICE VALUE: <?= $output['ivalue'];?></span></div>
                   <div class="wd-50 pd-3 border-top border-bottom"><span>Master Id: <?= $output['waybill'];?></span></div>
                </div>
               
                <!-- Right -->
              <div class="wd-50">
                  <div class="wd-100 pd-3 height-60"> <h4><b> &nbsp; <?= $output['lrnum'];?></b></h4></div>
                    <div class="wd-100 border-top pd-l pd-r pd-t border-bottom">
                       <h5 class="pull-left">1. TO:</h5> 
                       <span class="pull-right">Self Collect <div class="check"></div></span>
                   </div>
                   <div class="wd-100 pd-3"><span>Recipient's Name: <?= $output['cname'];?></span></div>
                   <div class="wd-100 pd-3 border-top"><span>Recipient's Phone Number: <?= $output['cphone'];?></span></div>
                    <div class="wd-100 pd-3 border-top"><span>Recipient's Company: <?= $output['ccompany'];?></span></div>
                    <div class="wd-100 pd-3 border-top height-40 border-bottom"><span>Street Name: <?= $output['caddress'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>City: <?= $output['ccity'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>State: <?= $output['cstate'];?></span></div>
                   <div class="wd-33 pd-3"><span>	Postal Code: <?= $output['cpincode'];?></span></div>
                   <div class="wd-100 pd-3 border-top border-bottom"><span>GST NO.: <?= $output['cgst'];?></span></div>
                   <div class="wd-100 pd-3 border-bottom"><span>Client/Store/Address Code: <?= $output['cstore'];?></span></div>
                   
                   <div class="wd-40 pd-3 border-right border-bottom">
                       <h5 class="line-height-15">5. MOT:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> AIR <div class="check"></div></span>
                       <span class=" wd-100"> GROUND <div class="check"></div></span> 
                   </div>
                   
                   <div class="wd-60 pd-3 border-bottom">
                       <h5 class="line-height-15">6. SPECIAL HANDLING:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> FRAGILE <div class="check"></div> &nbsp; HEAVY (>30 KG) <div class="check"></div> &nbsp; DG. <div class="check"></div></span>
                       <span class=" wd-100"> VAL CARGO. <div class="check"></div></span> 
                   </div>
                   
                   <div class="wd-100 pd-3 border-bottom">
                        <span> POD on Invoice <div class="check"></div></span> 
                   </div>
               </div>
                
                <!-- right close --->
                <div class="wd-100">
                    <div class="wd-50">
                        <div class="wd-33  pd-b pd-t border-right height-125">
                            <span class="pd-3 wd-100 border-bottom height-22"># BOXES x DIMENSION (LxWxH) cm</span>
                            <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                     <?php for($i=0;$i<sizeof($output['length']);$i++){ ?> 
                     <span class="border-bottom wd-100 <?php if($i==0){echo 'height-40';} else {echo 'line-height-15';}?>">
                          &nbsp;  <?php echo $output['count'][$i].': '.$output['length'][$i].' x '.$output['width'][$i].' x '.$output['height'][$i];?> 
                          </span><?php }?>
                       <span class="border-bottom wd-100 line-height-18"> &nbsp; </span>
                       <span class="wd-100 line-height-30"> &nbsp; </span>
                        </div>
                   <div class="wd-33  pd-b pd-t  border-right height-125">
                       <span class="pd-3 wd-100 border-bottom height-22">COMMODITY DESCRIPTION </span>
                       <span class="border-bottom wd-100 height-40"> &nbsp; <?= $output['description'];?></span>
                       <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="border-bottom wd-100 line-height-15"> &nbsp; </span> <?php }?>
                       <span class="wd-100 border-bottom line-height-30"> &nbsp; </span>
                       <span class="wd-100 line-height-18"> &nbsp; </span>
                    </div>
                   <div class="wd-33  pd-b pd-t height-125">
                       <span class="pd-3 wd-100 border-bottom height-22">TOTAL WEIGHT</span>
                       <span class="border-bottom wd-100 height-40">  &nbsp; <?= $weight;?> kgs</span>
                       <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="border-bottom wd-100 line-height-15"> &nbsp; </span> <?php }?>
                       <span class="wd-100 border-bottom line-height-30"> &nbsp; </span>
                       <span class="wd-100 line-height-18"> &nbsp; </span>
                    </div>
                   
                   
                    </div>
                    <div class="wd-50">
                        <div class="wd-30 pd-3 border-right border-left height-125">
                       <h5 class="height-22 border-bottom-white">7. INSURANCE:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> FOV. <div class="check"></div> &nbsp; MARINE. <div class="check"></div></span>
                       <span class=" wd-100 line-height-15">VALUE: ..............</span> 
                       <span class=" wd-100 height-40 border-bottom-white">&nbsp;</span> 
                       <span class=" wd-100 line-height-30 border-bottom-white">&nbsp;</span> 
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="wd-100 line-height-15 border-bottom-white"> &nbsp; </span> <?php }?>
                    </div>
                   <div class="wd-70 pd-3 height-125">
                       <h5 class="line-height-22 border-bottom-white">8. PAYMENT:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> TRANSPORT: SHIPPER <div class="check"></div> &nbsp; RECIPIENT <div class="check"></div></span>
                        <span class=" wd-100 line-height-15"> DUTIES & TAXES: SHIPPER  <div class="check"></div> &nbsp; RECIPIENT <div class="check"></div></span>
                        <div class="height-40 wd-100 border-bottom-white">
                            <span class="wd-100 line-height-10"></span>
                             <span class=" wd-100 line-height-15"><?php if($output['topay']=='Yes'){ echo 'ToPay';} else if($output['ftopay']=='Yes'){ echo 'Franchise ToPay';} else {echo 'COD';}?>  AMOUNT: <i class="fa fa-inr"></i> <?= $output['cod'];?></span> 
                             <span class=" wd-100">CHEQUE ON DELIVERY <div class="check"></div> </span> 
                        </div>
                         <span class=" wd-100 line-height-30 border-bottom-white">CHEQUE BENEFICIARY'S NAME: ........................</span> 
                         <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="wd-100 line-height-15 border-bottom-white"> &nbsp; </span> <?php }?>
                     </div>
                        
                    </div>
                </div>
                
                <div class="wd-100 border-bottom border-top">
                    <div class="wd-50 border-right pd-3">
                        <span class="line-height-15">TOTAL NUMBER OF BOXES: <?= $output['qty'];?></span><br>
                       <span class="line-height-15">DOCUMENT RECEIVED: INVOICE <div class="check"></div> ()&nbsp; TAX FORMS  <div class="check"></div>() &nbsp; OTHERs  <div class="check"></div> ()..........</span><br>
                       <span class="wd-100 border-bottom pd-3" >No. Of DOCUMENTS:</span>
                        
                       <h5 class="pd-b pd-t">3. REQUIRED SIGNATURE - ORIGIN:</h5> 
                        <span class="pull-left">DELHIVERY EMP ID:.....................</span>
                       <span class="pull-right">SHIPPER'S SIGN:.....................</span>
                       <div class="wd-100  pd-3">
                        <span> &nbsp;</span>
                     </div>
                    </div>
                    <div class="wd-50 pd-3">
                      <h5>9. REQUIRED SIGNATURE - DESTINATION:</h5> 
                       <span class=" wd-100 line-height-22">RECIPIENT'S SIGNATURE AND STAMP:</span>
                       <span class=" wd-100 line-height-15">&nbsp;</span> 
                       <span class=" wd-100 line-height-16">DATE.............. &nbsp;  TIME..............</span>
                        <span class=" wd-100 line-height-30">&nbsp;</span>   
                    </div>
                </div>
                <div class="wd-70 pd-3 border-right">
                    <span class="line-height-15"><?= $this->wconfig->company;?>. REGISTERED OFFICE: <?= $this->wconfig->address;?></span><br>
                    <span class="line-height-15">CONTACT NUMBER: +91 <?= $this->wconfig->phone;?>.   PAN: <?= $this->wconfig->pan;?></span><br>
                    <span class="line-height-15">FOR TERMS & CONDITIONS, VISIT <?= $this->wconfig->website;?></span>
                </div>
                <div class="wd-30 pd-3"> <h3 class=" pull-right"><b> &nbsp; RECIPIENT COPY</b></h3></div>
                
            </div>
            <!---- RTO COPY --->
            
            <div class="waybill" id="waybill" >
               <div class="wd-50 border-right">
                   <div class="wd-70 border-right pd-3 height-60">
                       
                       <img src="<?= base_url("uploads/profile/{$this->wconfig->logo}");?>" style="height:55px"> 
                   </div>
                   <div class="wd-30 pd-l height-60"><span class="line-height-60">Date : <?= date('d/m/Y', strtotime($output['date']));?></span></div>
                   <div class="wd-100 border-top pd-l pd-r pd-t border-bottom">
                       <h5 class="pull-left">1. FROM:</h5> 
                       <span class="pull-right">Drop-Off <div class="check"></div></span>
                   </div>
                   <div class="wd-100 pd-3"><span>Shipper's Name: <?= $output['sname'];?></span></div>
                   <div class="wd-100 pd-3 border-top"><span>Shipper's Phone Number: <?= $output['sphone'];?></span></div>
                    <div class="wd-100 pd-3 border-top"><span>Shipper's Company: <?= $output['scompany'];?></span></div>
                   <div class="wd-100 pd-3 border-top height-40 border-bottom"><span>Street Name: <?= $output['saddress'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>City: <?= $output['scity'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>State: <?= $output['sstate'];?></span></div>
                   <div class="wd-33 pd-3"><span>	Postal Code: <?= $output['spincode'];?></span></div>
                   <div class="wd-100 pd-3 border-top border-bottom"><span>GST NO.: <?= $output['sgst'];?></span></div>
                   <div class="wd-100 pd-3 border-bottom">
                       <h5 class="pull-left">2. SHIPMENT INFORMATION</h5> 
                    </div>
                   <div class="wd-100 pd-3 border-bottom line-height-22"><span>SHIPPER'S REFERENCE NO. (25 characters): <?= $output['order_id'];?></span></div>
                   <div class="wd-50 pd-3 border-right"><span>INVOICE NO.: <?= $output['inv'];?></span></div>
                   <div class="wd-50 pd-3"><span>EWBN : <?= $output['ewaybill'];?></span></div>
                   
                   <div class="wd-50 pd-3 border-right border-top border-bottom"><span>TOTAL INVOICE VALUE: <?= $output['ivalue'];?></span></div>
                   <div class="wd-50 pd-3 border-top border-bottom"><span>Master Id: <?= $output['waybill'];?></span></div>
                </div>
               
                <!-- Right -->
              <div class="wd-50">
                  <div class="wd-100 pd-3 height-60"> <h4><b> &nbsp; <?= $output['lrnum'];?></b></h4></div>
                    <div class="wd-100 border-top pd-l pd-r pd-t border-bottom">
                       <h5 class="pull-left">1. TO:</h5> 
                       <span class="pull-right">Self Collect <div class="check"></div></span>
                   </div>
                   <div class="wd-100 pd-3"><span>Recipient's Name: <?= $output['cname'];?></span></div>
                   <div class="wd-100 pd-3 border-top"><span>Recipient's Phone Number: <?= $output['cphone'];?></span></div>
                    <div class="wd-100 pd-3 border-top"><span>Recipoent's Company: <?= $output['ccompany'];?></span></div>
                    <div class="wd-100 pd-3 border-top height-40 border-bottom"><span>Street Name: <?= $output['caddress'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>City: <?= $output['ccity'];?></span></div>
                   <div class="wd-33 border-right pd-3"><span>State: <?= $output['cstate'];?></span></div>
                   <div class="wd-33 pd-3"><span>Postal Code: <?= $output['cpincode'];?></span></div>
                   <div class="wd-100 pd-3 border-top border-bottom"><span>GST NO.: <?= $output['cgst'];?></span></div>
                   <div class="wd-100 pd-3 border-bottom"><span>Client/Store/Address Code: <?= $output['cstore'];?></span></div>
                   
                   <div class="wd-40 pd-3 border-right border-bottom">
                       <h5 class="line-height-15">5. MOT:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> AIR <div class="check"></div></span>
                       <span class=" wd-100"> GROUND <div class="check"></div></span> 
                   </div>
                   
                   <div class="wd-60 pd-3 border-bottom">
                       <h5 class="line-height-15">6. SPECIAL HANDLING:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> FRAGILE <div class="check"></div> &nbsp; HEAVY (>30 KG) <div class="check"></div> &nbsp; DG. <div class="check"></div></span>
                       <span class=" wd-100"> VAL CARGO. <div class="check"></div></span> 
                   </div>
                   
                   <div class="wd-100 pd-3 border-bottom">
                        <span> POD on Invoice <div class="check"></div></span> 
                   </div>
               </div>
                
                <!-- right close --->
                <div class="wd-100">
                    <div class="wd-50">
                        <div class="wd-33  pd-b pd-t border-right height-125">
                            <span class="pd-3 wd-100 border-bottom height-22"># BOXES x DIMENSION (LxWxH) cm</span>
                            <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                     <?php for($i=0;$i<sizeof($output['length']);$i++){ ?> 
                     <span class="border-bottom wd-100 <?php if($i==0){echo 'height-40';} else {echo 'line-height-15';}?>">
                          &nbsp;  <?php echo $output['count'][$i].': '.$output['length'][$i].' x '.$output['width'][$i].' x '.$output['height'][$i];?> 
                          </span><?php }?>
                       <span class="border-bottom wd-100 line-height-18"> &nbsp; </span>
                       <span class="wd-100 line-height-30"> &nbsp; </span>
                        </div>
                   <div class="wd-33  pd-b pd-t  border-right height-125">
                       <span class="pd-3 wd-100 border-bottom height-22">COMMODITY DESCRIPTION </span>
                       <span class="border-bottom wd-100 height-40"> &nbsp; <?= $output['description'];?></span>
                       <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="border-bottom wd-100 line-height-15"> &nbsp; </span> <?php }?>
                       <span class="wd-100 border-bottom line-height-30"> &nbsp; </span>
                       <span class="wd-100 line-height-18"> &nbsp; </span>
                    </div>
                   <div class="wd-33  pd-b pd-t height-125">
                       <span class="pd-3 wd-100 border-bottom height-22">TOTAL WEIGHT</span>
                       <span class="border-bottom wd-100 height-40">  &nbsp; <?= $weight;?> kgs</span>
                       <span class="border-bottom wd-100 line-height-15"> &nbsp; </span>
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="border-bottom wd-100 line-height-15"> &nbsp; </span> <?php }?>
                       <span class="wd-100 border-bottom line-height-30"> &nbsp; </span>
                       <span class="wd-100 line-height-18"> &nbsp; </span>
                    </div>
                   
                   
                    </div>
                    <div class="wd-50">
                        <div class="wd-30 pd-3 border-right border-left height-125">
                       <h5 class="height-22 border-bottom-white">7. INSURANCE:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> FOV. <div class="check"></div> &nbsp; MARINE. <div class="check"></div></span>
                       <span class=" wd-100 line-height-15">VALUE: ..............</span> 
                       <span class=" wd-100 height-40 border-bottom-white">&nbsp;</span> 
                       <span class=" wd-100 line-height-30 border-bottom-white">&nbsp;</span> 
                       <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="wd-100 line-height-15 border-bottom-white"> &nbsp; </span> <?php }?>
                    </div>
                   <div class="wd-70 pd-3 height-125">
                       <h5 class="line-height-22 border-bottom-white">8. PAYMENT:</h5>
                       <span class=" wd-100 line-height-18 border-bottom-white"> TRANSPORT: SHIPPER <div class="check"></div> &nbsp; RECIPIENT <div class="check"></div></span>
                        <span class=" wd-100 line-height-15"> DUTIES & TAXES: SHIPPER  <div class="check"></div> &nbsp; RECIPIENT <div class="check"></div></span>
                        <div class="height-40 wd-100 border-bottom-white">
                            <span class="wd-100 line-height-10"></span>
                             <span class=" wd-100 line-height-15"><?php if($output['topay']=='Yes'){ echo 'ToPay';} else if($output['ftopay']=='Yes'){ echo 'Franchise ToPay';} else {echo 'COD';}?>  AMOUNT: <i class="fa fa-inr"></i> <?= $output['cod'];?></span> 
                             <span class=" wd-100">CHEQUE ON DELIVERY <div class="check"></div> </span> 
                        </div>
                         <span class=" wd-100 line-height-30 border-bottom-white">CHEQUE BENEFICIARY'S NAME: ........................</span> 
                         <?php for($i=1;$i<sizeof($output['length']);$i++){ ?><span class="wd-100 line-height-15 border-bottom-white"> &nbsp; </span> <?php }?>
                     </div>
                        
                    </div>
                </div>
                
                <div class="wd-100 border-bottom border-top">
                    <div class="wd-50 border-right pd-3">
                        <span class="line-height-15">TOTAL NUMBER OF BOXES: <?= $output['qty'];?></span><br>
                       <span class="line-height-15">DOCUMENT RECEIVED: INVOICE <div class="check"></div> ()&nbsp; TAX FORMS  <div class="check"></div>() &nbsp; OTHERs  <div class="check"></div> ()..........</span><br>
                       <span class="wd-100 border-bottom pd-3" >No. Of DOCUMENTS:</span>
                        
                       <h5 class="pd-b pd-t">3. REQUIRED SIGNATURE - ORIGIN:</h5> 
                        <span class="pull-left">DELHIVERY EMP ID:.....................</span>
                       <span class="pull-right">SHIPPER'S SIGN:.....................</span>
                       <div class="wd-100  pd-3">
                        <span> &nbsp;</span>
                     </div>
                    </div>
                    <div class="wd-50 pd-3">
                      <h5>9. REQUIRED SIGNATURE - DESTINATION:</h5> 
                       <span class=" wd-100 line-height-22">RECIPIENT'S SIGNATURE AND STAMP:</span>
                       <span class=" wd-100 line-height-15">&nbsp;</span> 
                       <span class=" wd-100 line-height-16">DATE.............. &nbsp;  TIME..............</span>
                        <span class=" wd-100 line-height-30">&nbsp;</span>   
                    </div>
                </div>
                <div class="wd-70 pd-3 border-right">
                    <span class="line-height-15"><?= $this->wconfig->company;?>. REGISTERED OFFICE: <?= $this->wconfig->address;?></span><br>
                    <span class="line-height-15">CONTACT NUMBER: +91 <?= $this->wconfig->phone;?>.   PAN: <?= $this->wconfig->pan;?></span><br>
                    <span class="line-height-15">FOR TERMS & CONDITIONS, VISIT <?= $this->wconfig->website;?></span>
                </div>
                <div class="wd-30 pd-3"> <h3 class=" pull-right"><b> &nbsp; RTO COPY</b></h3></div>
                
            </div>
            
        </div>
    </div>
</div>
 