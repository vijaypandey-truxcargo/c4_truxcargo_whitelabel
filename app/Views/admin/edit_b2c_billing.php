<style>#partner{ display: none} .card h4{color: #0076cb} .sflow .row{ width: 110%}  .sflow .row p{ min-height: 22px; font-size: 13px;}.sflow .row .col-lg-2{ width:16%;}  .sflow .row .col-lg-1{ width:10.4%;} </style>
<div id="page-wrapper">
   <div class="col-md-12 graphs">
      <div class="xs">
        <h3 class="pull-left">Edit Invoice : <?= $invoice->title.$invoice->invoice_no;?></h3>  
        <?= anchor('admin/invoice/b2c','Back',['class'=>'btn btn-success pull-right']);?>
        <div class="clearfix"></div>
        <p>From <?= date('d-m-Y',strtotime($invoice->start_date));?> To <?= date('d-m-Y',strtotime($invoice->end_date));?></p>
        <div class="clearfix"></div>       
  	<div class="well1 white mt-3">
          <div class="col-lg-12">
           <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
           <?php endif;?>
          </div>
          <div class="col-lg-12 text-left">
              <?php  if($previous){?> <a href="<?= base_url("admin/invoice/edit_b2c_invoice/{$previous->id}");?>" class="btn btn-warning ">Previous</a>
           <?php  } if($next){ ?> <a href="<?= base_url("admin/invoice/edit_b2c_invoice/{$next->id}");?>" class="btn btn-primary">Next</a><?php }?>
           <a href="<?= base_url("admin/invoice/b2c_invoice_info/{$invoice->id}");?>" class="btn btn-success pull-right" style="margin:0 10px">View Invoice</a>
            <div style="margin:15px 0 10px">
              <p><b>Userid : </b><?= $login->username;?></p>
            </div>
        </div>
          <form autocomplete="off"  action="<?= base_url('admin/invoice/update_b2c_invoice');?>"  method="post">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name();?>" value="<?= $this->security->get_csrf_hash();?>" />
            <input type="hidden" name="invoice_id" value="<?= $invoice->id;?>" />
            <div class="content">
              <div class="animated fadeIn">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="card mt-1">
                      <div class="card-header">  <strong class="card-title">Invoice Info</strong> </div>
                      <div class="card-body">
                        <div class="col-lg-3">  
                          <div class="form-group">
                            <label>Invoice Amount</label><br>
                            <?= round($invoice->amount);?>
                          </div>
                        </div>
                        <div class="col-lg-3">  
                          <div class="form-group">
                            <label>Paid Amount</label><br>
                            <?= round($invoice->amount-$invoice->unpaid);?>
                          </div>
                        </div>
                        <div class="col-lg-3">   
                          <div class="form-group">
                            <label>Due Amount</label><br>
                            <?= round($invoice->unpaid);?>
                          </div>
                        </div>
                        <div class="col-lg-3">   
                          <div class="form-group">
                            <label>Status</label><br>
                            <span class="status <?= $invoice->status;?>"><?= $invoice->status;?></span>
                          </div>
                        </div>
                      </div> 
                    </div>
                  </div> 
                    <?php
                    if(!empty($invoice->address)){
                     $company = $invoice->company;
                     $address = $invoice->address;
                     $state = $invoice->state;
                     $gst = $invoice->gst;
                    }
                    else {
                     $company = $login->company;
                     $address = $login->address.', '.$login->state.'- '.$login->pincode;
                     $state = $login->state;
                     $gst = $login->gst;   
                    }?>
              <div class="card mt-1">
            <div class="card-header">  <strong class="card-title">Party Info</strong> </div>
                <div class="card-body">
                    <div class="col-lg-3">  
                        <div class="form-group">
                            <label>Company Name</label><br>
                            <input type="text" name="company" class="form-control" value="<?= $company;?>">
                        </div>
                    </div>
                   
                    <div class="col-lg-6">   
                        <div class="form-group">
                            <label>Address</label><br>
                            <input type="text" name="address" class="form-control" value="<?= $address;?>">
                        </div>
                    </div>
                    <div class="col-lg-3">   
                        <div class="form-group">
                            <label>State</label><br>
                             <select name="state" class="form-control" required="required">
                                 <option value=""></option>
                                    <?php  foreach($state_code as $state1){ ?>
                                    <option value="<?= $state1->state;?>" <?php if(set_value('state',$state)==$state1->state){ echo 'selected="selected"'; }?>><?= $state1->state;?></option>
                                    <?php }?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3">   
                        <div class="form-group">
                            <label>GST</label><br>
                             <input type="text" name="gst" class="form-control" value="<?= $gst;?>">
                        </div>
                    </div>
                </div>                   
               </div>
            </div> 
                  <div class="card">
                    <div class="card-header"><strong class="card-title">Waybill Details</strong></div>
                    <div class="card-body sflow" style="width: 98%; overflow-x: scroll;">   
                    <div class="row">
                      <div class="col-lg-2">     
                        <div class="form-group"> <label class="control-label mb-1">Waybill <span class="red">*</span></label>  </div>
                      </div>
                      <div class="col-lg-2">     
                         <div class="form-group"><label class="control-label mb-2">Pickup </label> </div>
                      </div>
                      <div class="col-lg-2">     
                         <div class="form-group"> <label class="control-label mb-2">Destination </label> </div>
                      </div>
                      <div class="col-lg-1">  
                         <div class="form-group"> <label class="control-label mb-1">Weight(gms) </label></div>
                      </div> 
                      <div class="col-lg-1">  
                         <div class="form-group"><label class="control-label mb-1">COD AMOUNT </label></div>
                      </div>       
                      <div class="col-lg-1">  
                         <div class="form-group"><label class="control-label mb-1">Status </label></div>
                      </div>
                      <div class="col-lg-1">     
                         <div class="form-group"><label class="control-label mb-1">Chargeble Amount <span class="red">*</span></label></div>
                      </div> 
                      <div class="col-lg-1">     
                          <div class="form-group"><label class="control-label mb-1">Action </label></div>
                      </div>  
                    </div>
                    <div id="box-ship">
                    <?php $awb = explode(',',$invoice->awb);
                      $i=0;  $total=0; $s=0;
                      foreach ($awb as $awb){ $i++;
                         $info = $detail($awb);
                         if(!empty($info)){
                            $total = $total +$info->lastpay;
                    ?> 
                <div class="row" id="row<?= $i;?>">
                  <div class="col-lg-2">     
                    <div class="form-group">
                         <input  name="awb[]" id="awb<?= $i;?>" type="text" placeholder="awb" class="count form-control"  value="<?= $awb;?>" required="required">
                     </div>
                  </div>
                  <div class="col-lg-2">     
                    <div class="form-group">
                        <p> <?= $pickup($info->pickup);?></p> </div>
                  </div>
                  <div class="col-lg-2">     
                    <div class="form-group">
                        <p> <?= $info->pin.','.$info->state;?></p>
                      </div>
                  </div>                  
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <p> <?= $info->charged_weight;?></p>
                      </div>
                  </div>                    
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <p> <?= $info->cod_amount;?></p>
                      </div>
                  </div>
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <p> <?= $info->status;?></p>
                        <p> <?php if($info->topay=='Yes'){echo 'ToPay';} else if($info->ftopay=='Yes'){echo 'Franchise Topay';} else {echo $info->payment_mode;}?></p>
                      </div>
                  </div>
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <?php echo $r= $info->lastpay;
                   $w = $wallet($invoice->login_id,$awb);
                   if(empty($w)){$w=0;}
                      $m =  round($r) -  round($w);
                      if($m>0 && $w==0){ $last=round($r,2);} else if($m==0 && $w==0){ $last=round($r,2);} else {$last=round($w,2);}?>
                        <input  name="lastpay[]" id="lastpay<?= $i;?>" type="text" placeholder="Total"  value="<?= $last;?>" class="form-control" onkeyup="checkInput(this);" required="required">
                        <?php echo round($m); if(round($w,2)!=round($r,2)){ echo '<br> w-'.round($w,2);}?>
                    
                    </div>
                  </div>
                  <div class="col-lg-1">     
                    <div class="form-group">
                         <button class="btn btn-default btn_remove1" style="padding:7px" id="<?= $i;?>" type="button"><i class="fa fa-minus"></i></button>
                     </div>
                  </div>    
               </div>
               <?php } else{  $s++;?>
               <div class="row" id="row<?= $i;?>">
                  <div class="col-lg-2">     
                    <div class="form-group">
                         <input  name="awb[]" id="awb<?= $i;?>" type="text" placeholder="awb" class="count form-control" onkeyup="checkInput(this);" value="<?= $awb;?>" required="required">
                     </div>
                  </div>
               </div>
               <?php } }?>
               <div class="col-lg-12"><b>Total</b> <?= round($total,2);?> </div>
               <script>
                   $(document).ready(function(){
                       var i=<?= $i;?>;
                       $('#add1').click(function(){
                        i++;
                        $('#box-ship').append('<div class="row" id="row'+i+'"><div class="col-lg-2"><div class="form-group"><input name="awb[]" type="text" placeholder="Waybill" class="form-control" id="awb'+i+'" required="required"></div></div><div class="col-lg-1"><div class="form-group"><input  name="lastpay[]" id="lastpay'+i+'" onkeyup="checkInput(this);" type="text" placeholder="Total" class="form-control" required="required"></div></div><div class="col-lg-1"><div class="form-group"><button class="btn btn-default btn_remove1" style="padding:7px" id="'+i+'" ><i class="fa fa-minus"></i></button></div></div></div>');
	               });
                       $(document).on('click', '.btn_remove1', function(){
                           var button_id = $(this).attr("id"); 
                           $('#row'+button_id+'').remove();
 	               });
                  });
               </script>         
               </div>
                <?php  $due= (strtotime(date('Y-m-d')) - strtotime($invoice->end_date))/60/60/24;
                   if($due<90 && $s==0){?>   
                <div class="text-center mt-2">
                   <button  id="add1" type="button" class=" btn btn-danger btn-sm">+ Add More</button> 
                </div> 
                   <?php }?>   
            </div>
        </div> 
    </div> 
      <?php  if($due<90 && $s==0){?>     
     <div class="col-lg-12">
       <div class="form-group mt-4  text-center">
          <input type="submit"  class="btn btn-primary" value="Update" />
       </div>
     </div>
      <?php }?>
       </div>
    </div>
 </form>
<div class="clearfix"></div> 
        </div>
<div class="loader" id="loader"><img src="<?= base_url('assets/images/loading.gif');?>"></div>
 