 <style>
     #example_paginate,#example_filter{display:block;}
</style>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title;?></h3>
 	  <div class="clearfix"></div>
          <div class="row">
              <div class="col-xs-12 col-sm-12">
                  <div class="card mt-1">
            <div class="card-header">  <strong class="card-title">Party Info</strong> </div>
                <div class="card-body">
                    <div class="col-lg-3">  
                        <div class="form-group">
                            <label>UserID</label><br>
                            <?= $user->username;?>
                        </div>
                    </div>
                    <div class="col-lg-3">  
                        <div class="form-group">
                            <label>Company Name</label><br>
                            <?= $user->company;?>
                        </div>
                    </div>
                    <div class="col-lg-3">  
                        <div class="form-group">
                            <label>Party Name</label><br>
                             <?= $user->first;?> <?= $user->last;?>
                        </div>
                    </div>
                    <div class="col-lg-3">   
                        <div class="form-group">
                            <label>Address</label><br>
                            <?= $user->address;?>
                        </div>
                    </div>
                    <div class="col-lg-3">   
                        <div class="form-group">
                            <label>State</label><br>
                             <?= $user->state;?>
                        </div>
                    </div>
                    <div class="col-lg-3">   
                        <div class="form-group">
                            <label>GST</label><br>
                             <?= $user->gst;?>
                        </div>
                    </div>
                </div>                   
               </div>
                        <div class="card">
                            <div class="card-header">
                                <strong>Overview</strong> 
                            </div>
                            <div class="card-body card-block">
                                <div class="row">
                                    <div class="col-lg-2"><p>Invoice Amount : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format(($total+$b2c_total),2); ?></b></h3></div>
                                    <div class="col-lg-2"><p style="color:#0bb57e">Paid Amount : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format(($paid+$b2c_total),2); ?></b></h3></div>
                                    <div class="col-lg-2"><p style="color:#5e35b1">TDS : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($tds,2); ?></b></h3></div>
                                    <div class="col-lg-2"><p style="color:#5e35b1">Credit Note : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?php if($cnote>0){ echo number_format($cnote,2); } else {echo '0.00';}?></b></h3></div>
                                    <div class="col-lg-2"><p style="color:#5e35b1">Debit Note : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?php if($dnote>0){ echo number_format($dnote,2);}  else {echo '0.00';}?></b></h3></div>
                                    <div class="col-lg-12 mt-4"></div>
                                    <div class="col-lg-2"><p style="color:red"> Amount Due: </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($unpaid,2); ?></b></h3></div>
                                    <div class="col-lg-2"><p class="text-bold"> Wallet Balance: </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?php if($wallet!=0){ echo number_format($wallet,2); }  else { echo $wallet;}?></b></h3></div>
                                    
                                 </div>
                            </div>
                        </div>
              </div>
        </div>
          <div class="bs-example4" data-example-id="contextual-table">  
            <div class="col-lg-12 p-0">
           <?= form_open("admin/billing/ledger/{$id}");?>
               <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="title" >
                          <option value="All" <?php if($this->session->userdata('title')=='All'){echo 'selected="selected"';}?>>All Financial Year</option>
                           <?php for($i=2020;$i<date('Y')+1;$i++){ $y= $i.'-'.substr(($i+1),2); $tc= $this->wconfig->inv.'/'.$y.'/'?>
                          <option value="<?= $tc;?>" <?php if($this->session->userdata('title')==$tc){echo 'selected="selected"';}?>><?= $y;?></option>
                           <?php }?>
                    </select>                     
                  </p>
               </div> 
               <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All Date</option>
                          <option value="Today" <?php if($this->session->userdata('date')=='Today'){echo 'selected="selected"';}?>>Today</option>
                          <option value="Yesterday" <?php if($this->session->userdata('date')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                          <option value="7 Days" <?php if($this->session->userdata('date')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                          <option value="30 Days" <?php if($this->session->userdata('date')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                          <option value="This Month" <?php if($this->session->userdata('date')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                          <option value="Last Month" <?php if($this->session->userdata('date')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                          <option value="Custom Range" <?php if($this->session->userdata('date')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                      </select>                     
                  </p>
                  </div> 
                  <div class="col-lg-3" id="show" style="display:<?php if($this->session->userdata('date1')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date1" class="form-control" value="<?= $this->session->userdata('date1');?>">        
                  </p>
                  </div>
                  <div class="col-lg-3" id="show1" style="display:<?php if($this->session->userdata('date2')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= $this->session->userdata('date2');?>">        
                  </p>
                  </div>
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
                <?= form_close();?>     
                 </div> 
                  <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 98%;"  id="example">
                  <thead>
                      <tr>
                         <th>Invoice Date </th>
                         <th>Invoice No </th>                          
                         <th>Invoice Value</th>
                         <th>TDS</th> 
                         <th>CN</th> 
                         <th>DN</th> 
                         <th>Paid</th> 
                         <th>Unpaid</th>
                         <th>Status</th>  
                         <th>Type</th> 
                         <th>Panel</th>
                       </tr>
                  </thead>
                  <tbody>
               <?php  
               foreach ($b2b_pvt as $invoice){
                $cn = $credit('b2b_memo_billing',$invoice->id);
                $tx = $tax('b2b_memo_billing',$invoice->id);
                $dn = $debit($invoice->id,'B2B');
               ?>
                <tr>
                     <td width="13%"><?= date('Y-m-d',strtotime($invoice->end_date));?></td>
                    <td width="15%"><a href="<?= base_url("admin/invoice/b2b_invoice_info/{$invoice->id}");?>" target="_blank"><?= $invoice->title.$invoice->invoice_no;?></a></td>
                    <td width="14%"><?= number_format($invoice->amount,2);?></td>
                    <td width="13%"><?= number_format($tx,2);?></td>
                    <td width="13%"><?= number_format($cn,2);?></td>
                    <td width="13%"><?= number_format($dn,2);?></td>
                    <td width="13%"><?= number_format($invoice->paid,2);?></td>
                    <td width="13%"><?= number_format($invoice->unpaid,2);?></td>
                    <td width="10%"><span class="status <?= $invoice->status;?>"><?= $invoice->status;?></span></td>
                    <td><?php if($invoice->live==0){echo '<span class="Inactive">Unlive</span>';} else {echo '<span class="Active">Live</span>';}?></td>
                    <td><?=$invoice->note; ?> B2B PVT </td>
                </tr> 
                 <?php }  foreach ($b2c_pvt as $invoice){
                  $cn = $credit('b2c_memo_billing',$invoice->id);
                  $tx = $tax('b2b_memo_billing',$invoice->id);
                  $dn = $debit($invoice->id,'B2C');
                 ?>
                <tr>
                    <td width="15%"><?= date('Y-m-d',strtotime($invoice->end_date));?></td>
                    <td width="15%"><a href="<?= base_url("admin/invoice/b2c_invoice_info/{$invoice->id}");?>" target="_blank"><?= $invoice->title.$invoice->invoice_no;?></a></td>                    
                    <td><?= round($invoice->amount);?></td>
                    <td width="13%"><?= number_format($tx,2);?></td>
                    <td width="13%"><?= number_format($cn,2);?></td>
                    <td width="13%"><?= number_format($dn,2);?></td>
                    <td><?= round($invoice->paid);?></td>
                    <td><?= round($invoice->unpaid);?></td>
                    <td><span class="status <?= $invoice->status;?>"><?= $invoice->status;?></span></td>
                    <td><span class="Active">Live</span></td> 
                    <td>B2C PVT</td>
                </tr>  
              
               <?php } ?>
                  </tbody>
                  <tfoot style="margin-top:40px; border-top:1px solid #ccc">
                    <tr>
                        <td ><p>Invoice Amount : </p><p class="mb-0 mt-1"><b> <?= number_format(($total+$b2c_total),2); ?></b></p></td>
                        <td><p style="color:#0bb57e">Paid Amount : </p><p class="mb-0 mt-1"><b> <?= number_format(($paid+$b2c_total),2); ?></b></p></td>
                        <td><p style="color:#5e35b1">TDS : </p><p class="mb-0 mt-1"><b>  <?= number_format($tds,2); ?></b></p></td>
                        <td><p style="color:#5e35b1">Credit Note : </p><p class="mb-0 mt-1"><b>  <?= number_format($cnote,2); ?></b></p></td>
                        <td><p style="color:#5e35b1">Debit Note : </p><p class="mb-0 mt-1"><b>  <?= number_format($dnote,2); ?></b></p></td>
                        <td  colspan="2"><p style="color:red"> Amount Due: </p><p class="mb-0 mt-1"><b>  <?= number_format($unpaid,2); ?></b></p></td>
                        <td colspan="2"><p class="text-bold"> Wallet Balance: </p><p class="mb-0 mt-1"><b>  <?= number_format($wallet,2); ?></b></p></td>
                    </tr>
                   </tfoot>
              </table>
           </div>
        </div> 
        <script>
 function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
  
  