<script>
function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;
     document.body.innerHTML = printContents;
     window.print();
     document.body.innerHTML = originalContents;
}
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script> 
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"> Invoice: <?= $invoice->title.$invoice->invoice_no;?></h3>
            <br> <br>  <h4>UserID : <?php  $login = $user($invoice->login_id);  echo   $login->username;?></h4>   
             <?= anchor('admin/billing/outstanding','Back',['class'=>'btn btn-success pull-right']);?>
 	    <div class="clearfix"></div>
           
            <div class="bs-example4" data-example-id="contextual-table" >
               <?php  if($previous){?> <a href="<?= site_url("admin/invoice/b2c_invoice_info/{$previous->id}");?>" class="btn btn-warning ">Previous</a>
               <?php  } if($next){ ?> <a href="<?= site_url("admin/invoice/b2c_invoice_info/{$next->id}");?>" class="btn btn-primary">Next</a><?php }?>
              <a href="<?= site_url("admin/invoice/edit_b2c_invoice/{$invoice->id}");?>" class="btn btn-warning pull-right" style="margin:0 10px">Edit Invoice</a>
          
               <button class="pull-right btn btn-primary" onclick="printDiv('invoice')" ><i class="fa fa-print"></i> Print</button>
               <div id="invoice" class="invoice">
                   <div class="invoice-body">
                      <div class="col-lg-4">
                          <div class="invoice-logo">
                              <img src="<?= base_url("uploads/profile/{$wconfig->logo}");?>">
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
                        if(!empty($invoice->address)){
                          $company = $invoice->company;
                          $address = $invoice->address;
                          $state = $invoice->state;
                          $gstno = $invoice->gst;
                        }                        
                        else {
                          $company = $login->company;
                          $address = $login->address.', '.$login->state.'- '.$login->pincode;
                          $state = $login->state;
                          $gstno = $login->gst;   
                        }
                        $per = $login->gstpercentage;
                          ?>
                          <p><b>Bill To,</b></p>
                          <p style="font-weight: 500"><?= $company;?></p>
                          <p><?= $address;?><br><?= $state;?> </p>
                          <p><b>GST :</b> <?= $gstno;?> </p>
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
                                  <th>Item</th>
                                  <th>Description</th>
                                  <th>SAC</th>
                                  <th>Unit Cost</th>
                                  <th>Quantity</th>
                                  <th>Line Total</th>
                               </tr>
                               <?php
                               $val = round($invoice->amount);
                               $gstpr = $per + 100;
                               $taxable = $val*100/$gstpr; $gst= $val- $taxable;?>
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
                               
                               <?php  if($invoice->unpaid>0){  if($invoice->paid>0){?>
                               <tr>
                                   <td colspan="4" class="text-right"> Payment was made using wallet</td>
                                   <td><?= number_format(round($invoice->paid),2); ?></td>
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
                           
                          <p class="mt-4">Please download the charge calculator from given link: <a href="<?= base_url("inv/b2c_report/{$invoice->id}");?>" target="_blank"><b>Invoice Report</b></a> </p>
                      </div>  
                       
                   </div>
              </div>
               
          </div>
          
          
           <div class="row mt-4">
                <div class="col-xs-12 col-sm-12">
                    <div class="card">
                        <div class="card-header"><strong>Get Paid</strong> </div>
                        <div class="card-body card-block">
                            <div class="row form-group">
                                <?php if($invoice->unpaid>0){?>
                                    <div class="col-lg-4"><p><b>Amount due: </b> <i class="fa fa-inr"></i> <?= number_format(($invoice->unpaid),2); ?> </p></div>
                                    <div class="col-lg-4"><p><b>Status:</b> Your invoice is awaiting payment</p></div>
                                    <div class="col-lg-4"><button class="btn btn-primary pull-right" data-toggle="modal" data-target="#reply">Record A Payment</button></div>   
                                    <div class="clearfix"></div>
                                    <hr>
                                <?php }?>
                                    <div class="col-lg-12"><p><b>Payments received: </b> </p></div>
                                    <?php $memo_amount = 0; foreach ($memo as $memo1){ ?>
                                    <div class="col-lg-10">
                                        <p class="mt-1"><?= date('d-M-Y', strtotime($memo1->date)); ?> - A payment of <i class="fa fa-inr"></i>  <?= number_format($memo1->amount,2);?> was
                                            <?php if($memo1->method=='Wallet'){ echo 'transfer to wallet'; }
                                            else if($memo1->method=='Invoice'){ echo 'adjust to Invoice';}
                                            else { $memo_amount = $memo_amount + $memo1->amount; echo 'made using a '.$memo1->method; if(!empty($memo1->prefix)){ echo ' : '.$memo1->prefix.$memo1->cno;}}?>
                                        </p>
                                        <p><small><?= $memo1->notes;?> </small></p>
                                    </div> 
                                    <div class="col-lg-2">
                                        <?php if(in_array("Add Billing", $GLOBALS['permission'])){  
                                        echo form_open('admin/invoice/delete_memob2c',['onsubmit'=>'return validate(this);']), csrf_field(),
                                             form_hidden('id',$memo1->id),
                                             form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-right']),
                                             form_close();
                                        }?>
                                    </div>
                                    <?php }  
                                    $paid = $invoice->amount - $memo_amount - $invoice->unpaid; if($paid>0){?>
                                    <div class="col-lg-12">
                                        <p class="mt-1">  A payment for <i class="fa fa-inr"></i> <?= round($paid);?> was made using a Wallet.</p>
                                    </div> 
                                    <?php }?>
                                     <?php foreach ($debit as $debit){ ?>
                                    <div class="col-lg-12">
                                        <p class="mt-1"><?= date('d-M-Y', strtotime($debit->date)); ?> - A payment of <i class="fa fa-inr"></i>  <?= number_format($debit->amount,2);?> 
                                            <?php echo 'was made using a Debit Note'.' : '.$debit->title.$debit->debit_no;?>
                                        </p>
                                        <p><small><?= $debit->particular;?> </small></p>
                                    </div> 
                                    <?php } ?>
                            </div>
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
           <?= form_open('admin/invoice/payment_record') ?><?= csrf_field() ?>
                <div class="modal-body"> 
                   <div class="row">  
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
                              <option value="Bank Payment">Bank Payment</option>  
                              <option value="Cash">Cash</option>  
                              <option value="Cheque">Cheque</option>  
                              <option value="Wallet">Wallet</option> 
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
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                 <input type="submit" id="submit" value="Submit" class="btn btn-primary">
            </div>
            <?= form_close();?>
        </div>
    </div>
</div> 
  
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
