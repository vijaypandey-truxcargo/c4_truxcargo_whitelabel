<script>
    function CreatePDFfromHTML() {
    var HTML_Width = $(".invoice").width();
    var HTML_Height = $(".invoice").height();
    var top_left_margin = 10;
    var PDF_Width = HTML_Width + (top_left_margin * 2);
    var PDF_Height = (PDF_Width * 1.5) + (top_left_margin * 2);
    var canvas_image_width = HTML_Width;
    var canvas_image_height = HTML_Height;

    var totalPDFPages = Math.ceil(HTML_Height / PDF_Height) - 1;

    html2canvas($(".invoice")[0]).then(function (canvas) {
        var imgData = canvas.toDataURL("image/jpeg", 1.0);
        var pdf = new jsPDF('p', 'pt', [PDF_Width, PDF_Height]);
        pdf.addImage(imgData, 'JPG', top_left_margin, top_left_margin, canvas_image_width, canvas_image_height);
        for (var i = 1; i <= totalPDFPages; i++) { 
            pdf.addPage(PDF_Width, PDF_Height);
            pdf.addImage(imgData, 'JPG', top_left_margin, -(PDF_Height*i)+(top_left_margin*4),canvas_image_width,canvas_image_height);
        }
        pdf.save("<?= $memo->title.$memo->debit_no;?>.pdf");
     });
}
</script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
<style>
    thead, tbody, tfoot, tr, td, th {
    white-space: normal;
}
</style>
<?php 
 function getIndianCurrency($num)   {
$ones = array(0 =>"zero",1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
        7 => 'seven', 8 => 'eight', 9 => 'nine',
        10 => 'ten', 11 => 'eleven', 12 => 'twelve',
        13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
        16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
        19 => 'nineteen');
$tens = array(0 => "zero",1 => "ten",2 => 'twenty', 3 => 'thirty',
        4 => 'forty', 5 => 'fifty', 6 => 'sixty',
        7 => 'seventy', 8 => 'eighty', 9 => 'ninety'
); 
$hundreds = array( 
"hundred", 
"thousand", 
"lakh", 
"crore", 
"TRILLION", 
"QUARDRILLION" 
); /*limit t quadrillion */
$num = number_format($num,2,".",","); 
$num_arr = explode(".",$num); 
$wholenum = $num_arr[0]; 
$decnum = $num_arr[1]; 
$whole_arr = array_reverse(explode(",",$wholenum)); 
krsort($whole_arr,1); 
$rettxt = ""; 
foreach($whole_arr as $key => $i){
	
while(substr($i,0,1)=="0")
		$i=substr($i,1,5);
if($i < 20){ 
/* echo "getting:".$i; */
$rettxt .= $ones[$i]; 
}elseif($i < 100){ 
if(substr($i,0,1)!="0")  $rettxt .= $tens[substr($i,0,1)]; 
if(substr($i,1,1)!="0") $rettxt .= " ".$ones[substr($i,1,1)]; 
}else{ 
if(substr($i,0,1)!="0") $rettxt .= $ones[substr($i,0,1)]." ".$hundreds[0]; 
if(substr($i,1,1)!="0")$rettxt .= " ".$tens[substr($i,1,1)]; 
if(substr($i,2,1)!="0")$rettxt .= " ".$ones[substr($i,2,1)]; 
} 
if($key > 0){ 
$rettxt .= " ".$hundreds[$key]." "; 
}
} 
if($decnum > 0){
$rettxt .= " and ";
if($decnum < 10){
$rettxt .= $ones[str_replace('0','',$decnum)];
}else if($decnum > 9 && $decnum < 20){
$rettxt .= $ones[$decnum];
}
elseif($decnum < 100){
$rettxt .= $tens[substr($decnum,0,1)];
$rettxt .= " ".$ones[substr($decnum,1,1)].' paise';
}
}
return $rettxt;
}
 ?>
<div class="content-inner hlo container-fluid pb-0" id="page_layout">  
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $memo->title.$memo->debit_no;?></h3>
        </div>
        <div>
            <a href="<?= base_url('billing/dn/all')?>" class="pull-right btn btn-success rounded-pill m-2"><i class="fa fa-reply"></i> Back</a>
            <button class="pull-right btn btn btn-warning  rounded-pill  m-2" onclick="CreatePDFfromHTML()" ><i class="fa fa-download"></i> Download</button>
        </div> 
    </div>
    <div class="card1 mt-4">
             <div class="card-body1"> 
                 <div class="invoice">
                  <div id="invoice" class="cn-body">
                      <div class=" w-100 d-flex">
                          <div class="col-lg-3"><img src="<?= base_url("uploads/profile/{$this->wconfig->logo}");?>" style="width: 100%;padding-left: 10px"> </div>
                        <div class="col-lg-9">
                          <div class="invoice-header-info">
                              <h3 style="padding-right: 10px">DEBIT NOTE</h3>
                            </div>
                        </div>
                      </div> 
                      <div class="table-responsive">
                      <table class="table table-bordered">
                          <tr>
                              <td colspan="2" width="50%" rowspan="2">
                                <p><b><?= $this->wconfig->company;?></b><br>
                                    <?= $this->wconfig->address;?><br>
                                     GSTIN : <?= $this->wconfig->gst;?><br>
                                     State Name : <?= $this->wconfig->state;?>, Code : <?= substr($this->wconfig->gst,0,2);?><br>
                                     Email : <?= $this->wconfig->email;?></p>
                              </td> 
                              <td colspan="2"> Debit Note No:<br><b> <?=$memo->title.$memo->debit_no;?></b></td>
                              <td colspan="2">Dated :<br> <b><?= date('d-M-Y',strtotime($memo->date));?></b></td>                              
                          </tr>
                          <tr>
                              <td colspan="2"> Invoice No:<br><b> <?=$invoice->title.$invoice->invoice_no;?></b></td>
                              <td colspan="2">Invoice Date :<br> <b><?= date('d-M-Y',strtotime($invoice->end_date));?></b></td>
                          </tr>
                          
                          <tr>
                              <td colspan="2" width="50%" rowspan="2">
                                 <?php  
                          $company = $invoice->company;
                          if($memo->slab=='B2B'){$address1 = $invoice->address1;}else {$address1 = $invoice->address;}
                          $state = $invoice->state;
                          $gstno = $invoice->gst;
                          $per = $this->user->gstpercentage;
                        ?>
                          <p>Buyer (Bill To)</p>
                            <p><b><?= $company;?></b><br>
                            <?= $address1;?> <br>
                            GSTIN : <?= $gstno;?><br>
                            State Name : <?= $state;?>, Code : <?= $code($state);?><br></p>
                              </td> 
                              <td colspan="2"> Buyer's Order No:<br> </td>
                              <td colspan="2">Dated :<br>  </td>                              
                          </tr>
                          <tr>
                              <td colspan="2"> Dispatch DOc No:<br> </td>
                              <td colspan="2"></td>
                          </tr>
                          
                           <tr>
                               <th>SNO</th> 
                               <th>Particulars</th>
                               <th>HSN/SAC</th>
                               <th>Quantity</th>
                               <th>Rate</th>  
                               <th style="text-align: right;">Amount</th>
                           </tr>
                           <tr>
                               <?php                               
                                $gstpr = $per + 100;
                                $taxable = $memo->amount*100/$gstpr; $gst= $memo->amount- $taxable;
                                ?>
                               <td width="4%">1</td>
                               <td><p id="p1"><?= str_replace(',',', ',$memo->particular);?></p><br>
                                   <div class="pull-right">
                                   <?php if(trim($state)==$this->wconfig->state){ 
                                       echo '<b>CGST <br> SGST</b>';} else { echo '<b>IGST</b>';}?>
                                   <br><br><br><br><br><br>   
                                  </div> 
                               </td>
                               <td>996719</td>
                               <td>1</td>
                               <td><?= number_format($taxable,2); ?></td>
                               <td> <div class="pull-right" style="text-align: right;">
                                   <p id="p2"><b><?= number_format($taxable,2); ?></b></p><br>
                                   <b>
                                    <?php if(trim($state)==$this->wconfig->state){ 
                                       echo number_format($gst/2,2).'<br>'.number_format($gst/2,2);}
                                       else { echo number_format($gst,2);}?>
                                   </b></div>
                               </td>
                           </tr> 
                           <tr>
                               <td></td>
                               <td style="text-align: right"> Total</td>
                               <td></td>
                               <td></td>
                               <td></td>
                               <td> <div class="pull-right" style=" text-align: right;">
                                       <b><i class="fa fa-inr"></i> <?= number_format($memo->amount,2); ?></b></div>
                               </td>
                           </tr>
                           <tr>
                               <td colspan="6">
                                   <div class="pull-left">
                                      <p>Amount Chargeable ( in words)<br>
                                       <b style="text-transform: capitalize; font-size: 14px"> INR <?= getIndianCurrency($memo->amount);?> only</b></p>
                                   </div>
                                   <div class="pull-right" style=" text-align: right;"><p>E. & O.E</p></div>
                               </td>
                           </tr>
                           <tr style="text-align: center">
                               <td colspan="2" rowspan="2">HSN/SAC</td>
                               <td rowspan="2"> Taxable Value</td>
                               <td colspan="2"> Integrated Tax </td>
                               <td rowspan="2"> Total Tax Amount</td>
                           </tr>
                           <tr style="text-align: center"><td>Rate</td><td>Amount</td></tr>
                           <tr style="text-align: right">
                               <td colspan="2">996719</td>
                               <td><?= number_format($taxable,2); ?></td>
                               <td> <?= $per;?>%</td>
                               <td> <?= number_format($gst,2); ?></td>
                               <td> <?= number_format($gst,2); ?></td>
                           </tr>
                           <tr style="text-align: right">
                               <td colspan="2"><b>Total</b></td>
                               <td><b><?= number_format($taxable,2); ?></b></td>
                               <td></td>
                               <td><b> <?= number_format($gst,2); ?></b></td>
                               <td><b> <?= number_format($gst,2); ?></b></td>
                           </tr>
                            <tr>
                               <td colspan="6">
                                   <div class="w-100">
                                      <p>Tax Amount ( in words) :
                                       <b style="text-transform: capitalize; font-size: 14px">INR <?= getIndianCurrency($gst);?> only</b></p>
                                       <br> <br> <br><br>
                                       <p style="text-align: right">
                                           For <?= $this->wconfig->company;?><br><br>
                                           Authorised Signatory
                                       </p>
                                   </div>
                                </td>
                           </tr>                           
                      </table>
                      </div>     
                      <div class="col-lg-12">
                          <p style="text-align: center; color: #ccc"> This is a computer Generated Document</p>
                      </div>
                   </div>
              </div>
             </div>
         </div>
    </div> 
    <script>
$(document).ready(function() {
  var height = $("#p1").outerHeight();
  $("#p2").css("height", height);
});
 </script>
   