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
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">B2B Invoice : <?= $invoice->title.$invoice->invoice_no;?> <?php if($invoice->live==2){ echo '<span style="color:red">Cancel</span>'; }?> 
             
            </h3> <br> <br>  <h4>UserID : <?php  $login = $user($invoice->login_id);  echo $login->username;?></h4>          
             <?php if($invoice->note=='Third Party'){
                 echo anchor('admin/invoice/third_party','Back',['class'=>'btn btn-success pull-right ml-1']);
             }
                   else{ echo anchor('admin/invoice/b2b','Back',['class'=>'btn btn-success pull-right']);}?>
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
            <div class="row">
                <div class="col-xs-12 col-sm-12">
                    <div class="card">
                        <div class="card-header"> <strong>Get Paid</strong> </div>
                        <div class="card-body card-block">
                            <div class="row form-group">
                                <?php if($invoice->unpaid>0){?>
                                    <div class="col-lg-4"><p><b>Amount due: </b> <i class="fa fa-inr"></i> <?= number_format(($invoice->unpaid),2); ?> </p></div>
                                    <div class="col-lg-4"><p><b>Status:</b> Your invoice is awaiting payment</p></div>
                                    <div class="col-lg-4"><?php  if(in_array("Add Billing", $GLOBALS['permission'])){ ?><button class="btn btn-primary pull-right" data-toggle="modal" data-target="#reply">Record A Payment</button><?php }?></div>   
                                    <div class="clearfix"></div>
                                    <hr>
                                <?php } if($invoice->unpaid<0){?>
                                    <div class="col-lg-4"><p><b>Extra Amount: </b> <i class="fa fa-inr"></i> <?= str_replace('-','',number_format(($invoice->unpaid),2)); ?> </p></div>
                                    <div class="col-lg-4"><p><b>Status:</b> Your invoice has extra payment</p></div>
                                    <div class="col-lg-4"><?php  if(in_array("Add Billing", $GLOBALS['permission'])){ ?><button class="btn btn-primary pull-right" data-toggle="modal" data-target="#transfer">Transfer A Payment</button><?php }?></div>   
                                    <div class="clearfix"></div>
                                    <hr>
                                <?php }?>  
                                <div class="col-lg-12"><p><b>Payments received: </b> </p></div>
                                <?php $memo_amount = 0; foreach ($memo as $memo1){?>
                                    <div class="col-lg-10">
                                        <p class="mt-1"><?= date('d-M-Y', strtotime($memo1->date)); ?> - A payment of <i class="fa fa-inr"></i>  <?= number_format($memo1->amount,2);?> was
                                            <?php  if($memo1->method=='Invoice'){ echo 'adjust to Invoice';}
                                             else { $memo_amount = $memo_amount + $memo1->amount; echo 'made using a '.$memo1->method; if(!empty($memo1->prefix)){ echo ' : '.$memo1->prefix.$memo1->cno;}}?>
                                            </p>
                                              <p><small><?= $memo1->notes;?> </small></p>
                                    </div> 
                                    <div class="col-lg-2">
                                        <?php if(in_array("Add Billing", $GLOBALS['permission'])){  
                                        echo form_open('admin/invoice/delete_memo',['onsubmit'=>'return validate(this);']), csrf_field(),
                                             form_hidden('id',$memo1->id),
                                             form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-right']),
                                             form_close();
                                        }?>
                                    </div>
                                   <?php }  
                                     if($invoice->unpaid<0){$p = str_replace('-','',$invoice->unpaid);}  else {$p=0;}
                                     $paid = $invoice->amount - $memo_amount - $invoice->unpaid; if($paid>0){?>
                                     <div class="col-lg-12">
                                        <p class="mt-1">  A payment for <i class="fa fa-inr"></i> <?= number_format($paid,2);?> was made using a Wallet.</p>
                                     </div> 
                                    <?php }
                                     foreach ($debit as $debit){?>
                                    <div class="col-lg-12">
                                        <p class="mt-1"><?= date('d-M-Y', strtotime($debit->date)); ?> - A payment of <i class="fa fa-inr"></i>  <?= number_format($debit->amount,2);?> was
                                            <?php  echo 'made using a Debit Note :' .$debit->title.$debit->debit_no;?></p>
                                        <p><small><?= $debit->particular;?> </small></p>
                                    </div> 
                                   <?php }  ?>
                             </div>
                        </div>
                    </div>
                </div>
            </div> 
            <div class="bs-example4" data-example-id="contextual-table">
               <?php  if($previous){?> <a href="<?= site_url("admin/invoice/b2b_invoice_info/{$previous->id}");?>" class="btn btn-warning ">Previous</a>
               <?php  } if($next){ ?> <a href="<?= site_url("admin/invoice/b2b_invoice_info/{$next->id}");?>" class="btn btn-primary">Next</a><?php }?>
              <a href="<?= site_url("admin/invoice/edit_b2b_invoice_new/{$invoice->id}");?>" class="btn btn-danger pull-right" style="margin:0 10px">Edit Invoice</a>
              <button class="pull-right ml-1 btn btn-primary" onclick="printDiv('invoice')" ><i class="fa fa-print"></i> Print</button>
              <button onclick="DownloadPdf()"  class="btn btn-success pull-right ml-1"><i class="fa fa-download"></i> Download</button>
              <div class="clearfix"></div>
                <div class="invoice">
                  <div id="invoice" class="invoice-body">
                      <div class="col-lg-4">
                          <div class="invoice-logo"> <img src="<?= base_url("uploads/profile/{$wconfig->logo}");?>" style="max-width: 54%;"></div>
                      </div>
                      <div class="col-lg-8">
                          <div class="invoice-header-info">
                              <h3>TAX INVOICE</h3>
                              <span class="status <?= $invoice->status;?>"><?= $invoice->status;?></span>
                           </div>
                      </div>
                      <div class="clearfix"></div>
                      <div class="col-lg-6">
                            <p class="mt-1"><b><?= $wconfig->company;?></b><br>
                              <?php if($wconfig->cin){ echo 'CIN : '.$wconfig->cin.'<br>'; }?>
                              <?php if($wconfig->pan){ echo 'PAN : '.$wconfig->pan.'<br>'; }?>
                              <?php if($wconfig->gst){ echo 'GST : '.$wconfig->gst.'<br>'; }?>
                              <?php if($wconfig->tan){ echo 'TAN : '.$wconfig->tan.'<br>'; }?>
                          ORIGINAL FOR RECIPIENT</p>
                       </div>    
                      <div class="col-lg-6">
                          <p class="mt-1 text-right"><b> Address:</b><br>
                         <?= $wconfig->address;?>  <br>
                              +91 <?= $wconfig->phone;?> </p>
                       </div>   
                      <div class="clearfix"></div>
                      <hr>
                      <div class="col-lg-7">
                        <?php  
                        if(!empty($invoice->address1)){
                          $company = $invoice->company;
                          $address1 = $invoice->address1;
                          $state = $invoice->state;
                          $gstno = $invoice->gst;
                        }
                        else if(!empty($invoice->address)){
                          $add = $address($invoice->address,1);  
                          if(empty($add->company)){$company = $add->name;}
                          else {$company = $add->company;}
                          $address1 = $add->address.', '.$add->state.'- '.$add->pincode;
                          $state = $add->state;
                         $gstno = $login->gst;   
                        }
                        else { 
                          $company = $login->company;
                          $address1 = $login->address.', '.$login->state.'- '.$login->pincode;
                          $state = $login->state;
                          $gstno = $login->gst;   
                        }
                        if(!empty($invoice->gst)){$gstno=$invoice->gst;}
                        $per = $login->gstpercentage;
                        ?>
                          <p><b>Bill To,</b></p>
                          <?php if(!empty($state)){?>
                          <p style="font-weight: 500"><?= $company;?></p>
                          <p><?= $address1;?> </p>
                          <p><?= $state;?> </p>
                          <p><b>GST :</b> <?= $gstno;?> </p>
                          <?php } else { echo 'NA';}?>
                      </div>
                      <div class="col-lg-5 text-right">
                          <p><b>Invoice Number :</b> &nbsp; &nbsp; <?= $invoice->title.$invoice->invoice_no;?></p>
                          <p><b>Invoice Date : </b> &nbsp; &nbsp; <?= date('d-M-Y', strtotime($invoice->end_date));?></p>
                          <?php if($invoice->unpaid>0){?>
                          <p><b>Amount Due (INR) : </b> &nbsp; &nbsp; <?= number_format(($invoice->unpaid),2); ?></p>
                           <?php }?>
                      </div>                      
                      <div class="col-lg-12 mt-1">
                          <table class="table table-bordered mt-1">
                              <tr>
                                  <?php if(!empty($invoice->lr)){?><th>Item</th> <th>Description</th><?php } else {?>
                                  <th colspan="2">Description</th>   <?php }?>
                                   <th>SAC</th>
                                  <th>Unit Cost</th>                                 
                                  <th>Quantity</th>
                                  <th>Line Total</th>
                               </tr>
                               <?php                               
                               echo $gstpr = $per + 100;
                               $taxable = $invoice->amount*100/$gstpr; $gst= $invoice->amount- $taxable;
                               if(!empty($invoice->lr)){
                                   $lr_num = sizeof(explode(',',$invoice->lr));
                                   if($lr_num==1){$description= 'LR No. '.$invoice->lr;}
                                   else {$description = "the date from ".date('d-M-Y', strtotime($invoice->start_date))." to ".date('d-M-Y', strtotime($invoice->end_date));}?>
                               <tr>
                                   <td>B2B Services</td>
                                   <td>B2B Services for <?= $description;?> </td>
                                   <td>996718</td>
                                   <td><?= number_format($taxable,2); ?></td>
                                   <td>1</td>
                                   <td><?= number_format($taxable,2); ?></td>
                               </tr>
                                   <?php } else {
                               $qty = explode(',', $invoice->qty);
                               $price = explode(',', $invoice->price);
                               $service = explode(',', $invoice->service);
                               for($i=0;$i<sizeof($qty);$i++){?>
                               <tr>
                                   <td colspan="2" width="55%"><?= $service[$i];?></td>
                                    <td>996718</td>
                                    <td><?= number_format($price[$i],2); ?></td>
                                   <td><?= $qty[$i];?></td>
                                   <td><?= number_format($price[$i]*$qty[$i],2); ?></td>
                               </tr>
                               <?php }}?>
                               <tr>
                                   <td colspan="5" class="text-right">Sub Total </td>
                                   <td><?= number_format($taxable,2); ?></td>
                               </tr>
                               <?php if(trim($state)==$wconfig->state){?>
                               <tr>
                                   <td colspan="5" class="text-right">CGST @<?= $per/2;?>% </td>
                                   <td><?= number_format($gst/2,2); ?></td>
                               </tr>
                                <tr>
                                   <td colspan="5" class="text-right">SGST @<?= $per/2;?>% </td>
                                   <td><?= number_format($gst/2,2); ?></td>
                               </tr>
                               <?php } else { ?>
                                <tr>
                                   <td colspan="5" class="text-right">IGST @<?= $per;?>% </td>
                                   <td><?= number_format($gst,2); ?></td>
                               </tr>
                               
                               <?php }?>
                               <tr>
                                   <td colspan="5" class="text-right"><b> Total</b> </td>
                                   <td><b><?= number_format(round($invoice->amount),2); ?></b></td>
                               </tr>
                               <?php  if($invoice->unpaid>0){ if($paid>0){?>
                               <tr>
                                   <td colspan="5" class="text-right"> Payment was made using wallet</td>
                                   <td><?= number_format($paid,2); ?></td>
                               </tr>
                               <?php }?>
                               <?php  foreach ($memo as $key){ ?>
                               <tr>
                                   <td colspan="5" class="text-right"> Payment was made using <?= $key->method;?></td>
                                   <td><?= number_format($key->amount,2); ?></td>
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
                           <p>Please make all cheques/DD payable to <?= $wconfig->company;?><br>
                              Remittance to be made to the following accounts<br>
                              A/C Holder Name: <?= $wconfig->holder_name;?><br>
                              A/C Number: <?= $wconfig->bank;?><br>
                              IFSC Code: <?= $wconfig->ifsc;?></p> 
                           <?php if(!empty($invoice->lr)){?>    <p class="mt-4">Please download the charge calculator from given link: <a href="<?= base_url("inv/b2b_report/{$invoice->id}");?>" target="_blank"><b>Invoice Report</b></a> </p><?php }?>
                      </div>  
                      
                   </div>
              </div>
           </div>
        </div>
    <!-----------Record A Payment --------------->
    <div class="modal fade none-border" id="reply">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title"><strong id="show1"> Invoice : #<?= $invoice->title.$invoice->invoice_no;?></strong></h4>
            </div>
           <?= form_open('admin/invoice/payment') ?><?= csrf_field() ?>
                <div class="modal-body"> 
                   <div class="row">  
                       <input type="hidden" name="invoice_no"  value="<?= $invoice->invoice_no;?>">
                        <input type="hidden" name="id"  value="<?= $invoice->id;?>">
                       <div class="col-md-4"><label>Payment Date</label></div>
                        <div class="col-md-8">
                            <input type="date" class="form-control form-white" name="date" required="required">
                        </div>
                       <div class="mt-20 col-lg-12"></div>
                       <div class="col-md-4"><label>Amount </label></div>
                        <div class="col-md-8">
                            <input type="text" class="form-control form-white" onkeyup="checkInput(this)" value="<?= $invoice->unpaid; ?>" name="amount" required="required">
                        </div>
                       <div class="mt-20 col-lg-12"></div>
                       <div class="col-md-4"><label>Payment Method</label></div>
                        <div class="col-md-8">
                            <select class="form-control form-white" name="method" required="required">                              
                              <option value="Cash">Cash</option>  
                              <option value="Cheque">Cheque</option>  
                              <option value="Wallet">Wallet</option> 
                              <option value="Bank Payment">Bank Payment</option>  
                              <option value="Credit Note">Credit Note</option> 
                              <option value="TDS">TDS</option> 
                            </select>
                         </div>
                        <div class="mt-20 col-lg-12"></div>
                       <div class="col-md-4"><label>Memo/Notes</label></div>
                        <div class="col-md-8">
                            <textarea class="form-control form-white" name="notes" required="required"></textarea>
                          </div>
                    </div>                
                </div>
            <div class="modal-footer">
                 <input type="submit" id="submit" value="Submit" class="btn btn-success">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>                
            </div>
            <?= form_close();?>
        </div>
    </div>
</div>     
     <!-----------Transfer A Payment --------------->
    <div class="modal fade none-border" id="transfer">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title"><strong id="show1"> Invoice : #<?= $invoice->title.$invoice->invoice_no;?></strong></h4>
            </div>
           <?= form_open('admin/invoice/transfer') ?><?= csrf_field() ?>
                <div class="modal-body"> 
                   <div class="row">  
                       <input type="hidden" name="invoice_no"  value="<?= $invoice->invoice_no;?>">
                        <input type="hidden" name="id"  value="<?= $invoice->id;?>">
                       <div class="col-md-4"><label>Payment Date</label></div>
                        <div class="col-md-8">
                            <input type="date" class="form-control form-white" name="date" required="required">
                        </div>
                       <div class="mt-20 col-lg-12"></div>
                       <div class="col-md-4"><label>Amount </label></div>
                        <div class="col-md-8">
                            <input type="text" class="form-control form-white" onkeyup="checkInput(this)" value="<?= str_replace('-','',$invoice->unpaid); ?>" name="amount" required="required">
                        </div>
                       <div class="mt-20 col-lg-12"></div>
                       <div class="col-md-4"><label>Transfer To</label></div>
                        <div class="col-md-8">
                            <select class="form-control form-white" name="method" required="required">
                              <option value="Wallet">Wallet</option>  
                              <option value="Invoice">Invoice</option> 
                             </select>
                         </div>
                       <div class="mt-20 col-lg-12"></div>
                       <div class="col-md-4"><label>Transfer Invoice No</label></div>
                        <div class="col-md-8">
                            <select class="form-control form-white" name="tinv">
                              <option value=""></option> 
                              <?php foreach($unpaid as $unpaid){?>
                              <option value="<?= $unpaid->id;?>"><?= $unpaid->title,$unpaid->invoice_no;?></option> 
                              <?php }?>
                             </select>
                         </div>
                        <div class="mt-20 col-lg-12"></div>
                       <div class="col-md-4"><label> Memo/Notes</label></div>
                        <div class="col-md-8">
                            <textarea class="form-control form-white" name="notes"></textarea>
                        </div>
                    </div>                
                </div>
            <div class="modal-footer">
                  <input type="submit" id="submit" value="Submit" class="btn btn-success">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>               
            </div>
            <?= form_close();?>
        </div>
    </div>
</div>  
      
     <script src="<?= base_url('backend/js/pdf.js');?>"></script>	
<script>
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
        kendo.drawing.pdf.saveAs(group, "<?= $invoice->title.$invoice->invoice_no;?>.pdf");
    });
 }
    </script>
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
