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
        pdf.save("<?= $invoice->title.$invoice->invoice_no;?>.pdf");
     });
}
function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;
     document.body.innerHTML = printContents;
     window.print();
     document.body.innerHTML = originalContents;    
 }
</script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
<div class="content-inner hlo container-fluid" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $page_title;?></h3>
        </div>
        <div>
           <a href="<?= base_url('billing/b2c')?>" class="pull-right btn btn-success  rounded-pill m-2"><i class="fa fa-reply"></i> Back</a>
           <button class="pull-right btn btn-warning  rounded-pill  m-2" onclick="CreatePDFfromHTML()" ><i class="fa fa-download"></i> Download</button> 
           <button class="pull-right btn btn-primary  rounded-pill m-2" onclick="printDiv('invoice')" ><i class="fa fa-print"></i> Print</button>
        </div> 
    </div>
      <div class="card1 mt-4">
        <div class="card-body1"> 
            <div id="invoice" class="invoice">
                  <div class="invoice-body row">
                      <div class="col-lg-4">
                          <div class="invoice-logo">
                              <img src="<?= base_url("uploads/profile/{$this->wconfig->logo}");?>">
                          </div>
                      </div>
                      <div class="col-lg-8">
                          <div class="invoice-header-info">
                              <h3>TAX INVOICE</h3>
                              <span class="status <?= $invoice->status;?>"><?= $invoice->status;?></span>
                           </div>
                      </div>
                      <div class="clearfix"></div>
                      <div class="col-lg-6">
                          <p class="mt-1"><b><?= $this->wconfig->company;?></b><br>
                              <?php if($this->wconfig->cin){ echo 'CIN : '.$this->wconfig->cin.'<br>'; }?>
                              <?php if($this->wconfig->pan){ echo 'PAN : '.$this->wconfig->pan.'<br>'; }?>
                              <?php if($this->wconfig->gst){ echo 'GST : '.$this->wconfig->gst.'<br>'; }?>
                              <?php if($this->wconfig->tan){ echo 'TAN : '.$this->wconfig->tan.'<br>'; }?>
                          ORIGINAL FOR RECIPIENT</p>
                       </div>    
                      <div class="col-lg-6">
                          <p class="mt-1 text-right"><b> Address:</b><br>
                            <?= $this->wconfig->address;?> <br>
                              +91 <?= $this->wconfig->phone;?> </p>
                       </div>   
                      <div class="clearfix"></div>
                      <hr>
                      <div class="col-lg-8">
                        <?php $customer = $user($invoice->login_id);
                        if(!empty($invoice->address)){
                          $company = $invoice->company;
                           $address = $invoice->address;
                          $state = $invoice->state;
                          $gstno = $invoice->gst;
                        }                        
                        else {
                          $company = $customer->company;
                           $address = $customer->address.', '.$customer->state.'- '.$customer->pincode;
                          $state = $customer->state;
                          $gstno = $customer->gst;   
                        }
                       ?>
                          <p><b>Bill To,</b></p>
                          <p style="font-weight: 500"><?= $company;?></p>
                           <p><?= $address;?> </p>
                          <p>GST : <?= $gstno;?> </p>
                       </div>
                      <div class="col-lg-4 text-right">
                          <p><b>Invoice No :</b> &nbsp; &nbsp; <?= $invoice->title.$invoice->invoice_no;?></p>
                          <p><b>Invoice Date : </b> &nbsp; &nbsp; <?= date('d-M-Y', strtotime($invoice->end_date));?></p>
                          <?php if($invoice->unpaid>0){?>
                           <p><b>Amount Due (INR) : </b> &nbsp; &nbsp; <?= number_format(($invoice->unpaid),2); ?></p>
                           <?php }?>
                      </div>
                      
                      <div class="table-responsive mt-1">
                          <table class="table">
                              <tr>
                                  <th>Item</th>
                                  <th>Description</th>
                                   <th>SAC</th>
                                  <th>Unit Cost</th>
                                  <th>Quantity</th>
                                  <th>Line Total</th>
                               </tr>
                               <?php $gstpr =  $customer->gstpercentage + 100;
                               $taxable = $invoice->amount*100/$gstpr; $gst= $invoice->amount- $taxable;?>
                               <tr>
                                   <td>B2C Services</td>
                                   <td>B2C Services for the date from <?= date('d-M-Y', strtotime($invoice->start_date));?> to  <?= date('d-M-Y', strtotime($invoice->end_date));?></td>
                                     <td>996718</td>
                                   <td><?= number_format($taxable,2); ?></td>
                                   <td>1</td>
                                   <td><?= number_format($taxable,2); ?></td>
                               </tr>
                               <tr>
                                   <td colspan="5" class="text-right">Sub Total </td>
                                   <td><?= number_format($taxable,2); ?></td>
                               </tr>
                                   <?php if(trim($state)=='Delhi' || trim($state)=='delhi' || trim($state)=='DELHI'){?>
                               <tr>
                                   <td colspan="5" class="text-right">CGST @<?= $customer->gstpercentage/2;?>% </td>
                                   <td><?= number_format($gst/2,2); ?></td>
                               </tr>
                                <tr>
                                   <td colspan="5" class="text-right">SGST @<?= $customer->gstpercentage/2;?>% </td>
                                   <td><?= number_format($gst/2,2); ?></td>
                               </tr>
                               <?php } else {?>
                                <tr>
                                   <td colspan="5" class="text-right">IGST @<?= $customer->gstpercentage;?>% </td>
                                   <td><?= number_format($gst,2); ?></td>
                               </tr>                               
                               <?php }?>
                               <tr>
                                   <td colspan="5" class="text-right"><b> Total</b> </td>
                                   <td><b><?= number_format(round($invoice->amount),2); ?></b></td>
                               </tr>
                               <?php  if($invoice->unpaid>0){  if($invoice->paid>0){
                                   $paid= $invoice->paid;?>
                               <tr>
                                   <td colspan="5" class="text-right"> Payment was made using wallet</td>
                                   <td><?= number_format($paid,2); ?></td>
                               </tr>
                               <?php }?>
                                
                               <tr>
                                   <td colspan="5" class="text-right"><b> Amount Due (INR)</b> </td>
                                   <td><b><?= number_format(round($invoice->unpaid),2); ?></b></td>
                               </tr>
                               <?php }?>
                          </table>
                      </div>
                      <div class="col-lg-12 mt-4">
                          <p><b>Terms :</b></p>
                         <p>Please make all cheques/DD payable to <?= $this->wconfig->company;?><br>
                              Remittance to be made to the following accounts<br>
                              A/C Holder Name: <?= $this->wconfig->holder_name;?><br>
                              A/C Number: <?= $this->wconfig->bank;?><br>
                              IFSC Code: <?= $this->wconfig->ifsc;?></p> 
                          
                           <p class="mt-4">Please download the charge calculator from given link: <a href="<?= base_url("inv/b2c_report/{$invoice->id}");?>" target="_blank"><b>Invoice Report</b></a> </p>
                      </div> 
                      
                   </div>
              </div>
             </div>
         </div>
    </div> 
   