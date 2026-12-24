<script>
  function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;
     document.body.innerHTML = printContents;
     window.print();
     document.body.innerHTML = originalContents;
  } 
  function validate(form) {  return confirm('Do you really want to delete this record ?'); }
</script>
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
<div id="page-wrapper">
    <div class="col-md-12 graphs">
         <div class="content-wrapper">         
         <div class="col-md-12 mb-2">
              <div class="row">
                <div class="col-12 col-xl-12">
                  <h3 class="font-weight-bold mt-2">Delivery Challan</h3>
                 </div>                 
              </div>
            </div>
        
            <?php 
            if($order){
               $qty= explode(',', $order->qty); $quantity=0;foreach($qty as $qty){$quantity=$quantity+$qty;}
                          $value= explode(',', $order->n_value); $invoice_value=0;foreach($value as $value){$invoice_value=$invoice_value+$value;}?>    
        <div class="card">
             <div class="card-body row"> 
              <div class="col-12 col-xl-12">
               <button class="pull-right btn btn-primary mb-2" onclick="printDiv('invoice1')" ><i class="fa fa-print"></i> Print</button>
              </div> 
               <div class="col-12 col-xl-12">
               <div id="invoice1" class="invoice" style="margin: auto; display:block">
                  <div class="invoice-body">
                       <div class="col-lg-12">
                           <h3 style="text-align: center">TAX INVOICE</h3>
                       </div>
                      <div class="clearfix"></div>
                      <div class="col-lg-7">
                          <p class="mt-1"><b>From</b><br>
                              <?= $user->company;?><br>
                              <?= $pickup->address;?>, <?= $pickup->city;?>, <?= $pickup->state;?> <?= $pickup->pincode;?><br>
                              Contact No :<?= $pickup->phone;?><br>
                              GST No :<?php if(empty($order->seller_gst_tin)){ echo $user->gst;} else { echo $order->seller_gst_tin;}?>
                          </p>
                          <p>
                              <br>
                              <b>Bill To,</b></p>
                          <p><?= $address->name;?><br>
                             <?= $address->address;?>, <?= $address->city;?>  <?= $address->state;?> <?= $address->pincode;?><br>
                             Contact No: <?= $address->phone;?><br>
                              GST No:  <?= $order->consignee_gst_tin;?>
                          </p>
                       </div>    
                      <div class="col-lg-5 text-right mt-1">
                          <p><b>INVOICE NOTE</b></p>
                          <p><b>Invoice Number :</b> &nbsp; &nbsp; <?= explode(',',$order->inv)[0];?></p>
                          <p><b>Invoice Date : </b> &nbsp; &nbsp; <?= date('d-m-Y', strtotime($order->date));?></p>
                          <p><b>Tracking No : </b> &nbsp; &nbsp; <?= $order->lrnum;?></p>
                      </div>  
                      <div class="clearfix"></div>
                       <div class="col-lg-12">
                          <table class="table table-bordered mt-1 table-responsive">
                              <tbody>
                                  <tr>
                                      <th>S.No</th>  
                                   <th> Product Description</th> 
                                  <th>HSN</th> 
                                  <th>Unit Cost</th>
                                  <th>Quantity</th>
                                  <th>Sub Total</th>
                               </tr>
                               <tr>
                                   <td>1</td>
                                   <td><?= $order->description;?></td>
                                   <td><?= $order->hsn;?></td>
                                   <td><?= $invoice_value;?></td>
                                   <td><?= $quantity;?></td>
                                   <td><?= $invoice_value;?></td>
                               </tr>
                               <tr><td>2</td><td></td><td></td> <td></td> <td></td><td></td> </tr>
                               <tr><td>3</td><td></td><td></td> <td></td> <td></td><td></td> </tr>
                               <tr><td>4</td><td></td><td></td> <td></td> <td></td><td></td> </tr>
                               <tr><td>5</td><td></td><td></td> <td></td> <td></td><td></td> </tr>
                               <tr>
                                   <td colspan="5" class="text-right"><b> Total</b> </td>
                                   <td><b><?= number_format($invoice_value,2);?></b></td>
                               </tr>
                               <tr>
                                   <td colspan="6" style="text-transform: capitalize"><b> Amount In Words:</b> <?= getIndianCurrency($invoice_value);?></td>
                               </tr>
                              </tbody>
                          </table>
                      </div>
                      <div class="col-lg-12">
                          <p class="mt-1"><b>Notes :</b></p>
                          <p>This is inform you that, we are sending <?= $quantity;?> Parcel it is containing <?= $order->description;?> items to our center
for shifting purpose. This is containing <?= $order->description;?> and its weight <?= $order->cweight;?> kg. It doesn’t have any commercial value. It’s for family purpose only.</p>
                      </div> 
                      <div class="col-lg-12">
                          <p class="fcopy">This is computer generated invoice</p>

                      </div>
                   </div>
              </div>
                </div> 
             </div>
         </div>
         <?php } else { echo 'This LR is not exist'; }?>
    </div> 
     <script src="<?= base_url('backend/js/pdf.js');?>"></script>	
