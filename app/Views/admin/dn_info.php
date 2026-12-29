<script>
  function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;
     document.body.innerHTML = printContents;
     window.print();
     document.body.innerHTML = originalContents;
  } 
   
</script>
<style>
    .invoice-body .table tr th {
    font-size: 14px;
    background: #e1e2e1;
}
 </style>
 <?php 
 function getIndianCurrency(float $number){
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $hundred = null;
    $digits_length = strlen($no);
    $i = 0;
    $str = array();
    $words = array(0 => '', 1 => 'one', 2 => 'two',
        3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
        7 => 'seven', 8 => 'eight', 9 => 'nine',
        10 => 'ten', 11 => 'eleven', 12 => 'twelve',
        13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
        16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
        19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
        40 => 'forty', 50 => 'fifty', 60 => 'sixty',
        70 => 'seventy', 80 => 'eighty', 90 => 'ninety');
    $digits = array('', 'hundred','thousand','lakh', 'crore');
    while( $i < $digits_length ) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
        } else $str[] = null;
    }
    $Rupees = implode('', array_reverse($str));
    $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
    return ($Rupees ? $Rupees . 'Rupees ' : '') . $paise;
}
 ?>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"> <?= $memo->title.$memo->debit_no;?> </h3>            
             <?php  echo anchor('admin/cn/debit_note','Back',['class'=>'btn btn-success pull-right']);?>
            <div class="col-lg-12">
            <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
            <?php endif;?>
            </div>
 	    <div class="clearfix"></div>
             
            <div class="bs-example4" data-example-id="contextual-table">
               <?php  if($previous){?> <a href="<?= site_url("admin/cn/dn_info/{$previous->id}");?>" class="btn btn-warning ">Previous</a>
               <?php  } if($next){ ?> <a href="<?= site_url("admin/cn/dn_info/{$next->id}");?>" class="btn btn-primary">Next</a><?php }?>
               <button class="pull-right ml-1 btn btn-primary" onclick="printDiv('invoice')" ><i class="fa fa-print"></i> Print</button>
              <button onclick="DownloadPdf()"  class="btn btn-success pull-right ml-1"><i class="fa fa-download"></i> Download</button>
            
              <div class="clearfix"></div>
                <div class="invoice">
                  <div id="invoice" class="cn-body">
                      <div class="w-100">
                        <div class="col-lg-3"><img src="<?= base_url("uploads/profile/{$wconfig->logo}");?>"> </div>
                        <div class="col-lg-9">
                          <div class="invoice-header-info">
                              <h3>DEBIT NOTE</h3>
                            </div>
                        </div>
                      </div> 
                      <table class="table table-bordered">
                          <tr>
                              <td colspan="2" width="50%" rowspan="2">
                                  <p><b><?= $wconfig->company;?></b><br>
                                      <?= $wconfig->address;?><br>
                                     GSTIN : <?= $wconfig->gst;?><br>
                                     State Name : <?= $wconfig->state;?>, Code : <?= substr($wconfig->gst,0,2);?><br>
                                     Email : <?= $wconfig->email;?></p>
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
                          $login = $user($invoice->login_id);      
                          $company = $invoice->company;
                          if($memo->slab=='B2B'){$address1 = $invoice->address1;}else {$address1 = $invoice->address;}
                          $state = $invoice->state;
                          $gstno = $invoice->gst;
                          $per = $login->gstpercentage;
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
                              <td colspan="2"> Dispatch Doc No:<br> </td>
                              <td colspan="2"></td>
                          </tr>
                          
                           <tr>
                               <th>SNO</th> 
                               <th>Particulars</th>
                               <th>HSN/SAC</th>
                               <th>Quantity</th>
                               <th>Rate</th>  
                               <th>Amount</th>
                           </tr>
                           <tr>
                               <?php                               
                                $gstpr = $per + 100;
                                $taxable = $memo->amount*100/$gstpr; $gst= $memo->amount- $taxable;
                                ?>
                               <td>1</td>
                               <td><p id='p1'><?= str_replace(',',', ',$memo->particular);?></p><br>
                                   <div class="pull-right">
                                   <?php if(trim($state)==$wconfig->state){ 
                                       echo '<b>CGST <br> SGST</b>';} else { echo '<b>IGST</b>';}?>
                                   <br><br><br><br><br><br>   
                                  </div> 
                               </td>
                               <td>996719</td>
                               <td></td>
                               <td></td>
                               <td> <div class="pull-right" style="text-align: right;">
                                   <p id="p2"><b><?= number_format($taxable,2); ?></b></p><br><b>
                                    <?php if(trim($state)==$wconfig->state){ 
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
                                      <p>Amount Chargeable ( in words) <br>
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
                                           For <?= $wconfig->company;?><br><br>
                                           Authorised Signatory
                                       </p>
                                   </div>
                                </td>
                           </tr>                           
                      </table>
                          
                      <div class="col-lg-12">
                          <p style="text-align: center; color: #ccc"> This is a computer Generated Document</p>
                      </div>
                   </div>
              </div>
           </div>
        </div>
     
     <script src="<?= base_url('backend/js/pdf.js');?>"></script>	
<script>
$(document).ready(function() {
  var height = $("#p1").outerHeight();
  $("#p2").css("height", height);
});


 function DownloadPdf(){ 
   kendo.drawing.drawDOM("#invoice", { 
        forcePageBreak: ".page-break", 
        paperSize: "A4",
        margin: { top: ".8cm", bottom: ".8cm", left: ".8cm", right: ".8cm" },
        scale: 0.6,
        height: 500, 
        template: $("#page-template").html(),
        keepTogether: ".prevent-split"
    })
        .then(function(group){
        kendo.drawing.pdf.saveAs(group, "<?= $memo->prefix.$memo->cno;?>.pdf");
    });
 } 
    </script>
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
