 <style>#partner{ display: none} .card h4{color: #0076cb} .sflow .row{ width: 170%}  .sflow .row p{ min-height: 22px; font-size: 13px;}.sflow .row .col-lg-2{ width:14%;}  .sflow .row .col-lg-1{ width:7%;} </style>
<div id="page-wrapper">
   <div class="col-md-12 graphs">
      <div class="xs">
        <h3 class="pull-left">Edit Invoice : <?= $invoice->title.$invoice->invoice_no;?></h3>  
           <?php if($invoice->note=='Third Party'){echo anchor('admin/billing/third_party','Back',['class'=>'btn btn-success pull-right']);}
                   else{ echo anchor('admin/billing/b2b','Back',['class'=>'btn btn-success pull-right']);}?>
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
          <div class=" col-lg-12 text-left">  
           <?php  if($previous){?> <a href="<?= base_url("admin/billing/edit_invoice/{$previous->id}");?>" class="btn btn-warning ">Previous</a>
               <?php  } if($next){ ?> <a href="<?= base_url("admin/billing/edit_invoice/{$next->id}");?>" class="btn btn-primary">Next</a><?php }?>
               <a href="<?= base_url("admin/billing/b2b_invoice_info/{$invoice->id}");?>" class="btn btn-success pull-right" style="margin:0 10px">View Invoice</a>
                
          
          <div style="margin:15px 0 10px">
            <?php if( !empty($login)){?>  
            <p><b>Userid : </b><?= $login->username;?> (<?= $login->company;?>)<br>(<?= $login->wallet;?>)</p>           
            <?php } else { echo 'NA';} ?>
            </div>
          </div>
        
 <form autocomplete="off"  action="<?= base_url('admin/billing/update_invoice');?>"  method="post">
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
                             <?= number_format($invoice->amount,2);?>
                        </div>
                    </div>
                    <div class="col-lg-3">  
                        <div class="form-group">
                            <label>Paid Amount</label><br>
                            <?= number_format($invoice->paid,2);?>
                        </div>
                    </div>
                    <div class="col-lg-3">   
                        <div class="form-group">
                            <label>Due Amount</label><br>
                            <?= number_format($invoice->unpaid,2);?>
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
            <?php if(!empty($invoice->address1)){
                     $company = $invoice->company;
                      $address1 = $invoice->address1;
                     $state = $invoice->state;
                     $gst = $invoice->gst;
                  }
                  else if(!empty($invoice->address)){
                     $add = $address($invoice->address,1);  
                     $company = $add->company;
                      $address1 = $add->address.', '.$add->state.'- '.$add->pincode;
                     $state = $add->state;
                     $gst = $invoice->gst;                        
                  }
                  else {
                     $company = $login->company;
                      $address1 = $login->address.', '.$login->state.'- '.$login->pincode;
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
                            <input type="text" name="address1" class="form-control" value="<?= $address1;?>">
                        </div>
                    </div>
                    <div class="col-lg-3">   
                        <div class="form-group">
                            <label>State</label><br>
                             <input type="text" name="state" class="form-control" value="<?= $state;?>">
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
               <div class="card-header"><strong class="card-title">LR Details</strong></div>
               <div class="card-body sflow" style="width: 100%; overflow-x: scroll;">   
                   <div class="row">
                    <div class="col-lg-1" style="width:4%">     
                    <div class="form-group">
                        <label class="control-label mb-1">  </label>
                     </div>
                  </div>      
                  <div class="col-lg-2">     
                    <div class="form-group">
                      <label class="control-label mb-1">LR <span class="red">*</span></label>
                      </div>
                  </div>
                  <div class="col-lg-2">     
                    <div class="form-group">
                        <label class="control-label mb-1">Rate <span class="red">*</span></label>
                     </div>
                  </div>
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <label class="control-label mb-1">Billable Weight <span class="red">*</span></label>
                     </div>
                  </div>
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <label class="control-label mb-1">Freight <span class="red">*</span></label>
                     </div>
                  </div>
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <label class="control-label mb-1">FSC <span class="red">*</span></label>
                     </div>
                  </div>  
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <label class="control-label mb-1">ROV <span class="red">*</span></label>
                     </div>
                  </div> 
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <label class="control-label mb-1">Docket <span class="red">*</span></label>
                     </div>
                  </div>  
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <label class="control-label mb-1">COD Charge <span class="red">*</span></label>
                     </div>
                  </div> 
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <label class="control-label mb-1">ODA <span class="red">*</span></label>
                     </div>
                  </div>
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <label class="control-label mb-1">Handling</label>
                     </div>
                  </div>      
                  <div class="col-lg-1">     
                    <div class="form-group">
                        <label class="control-label mb-1">Total <span class="red">*</span></label>
                     </div>
                  </div> 
                      
              </div>
                   <div id="box-ship">
                <?php $lrs = explode(',',$invoice->lr);
               $i=0; $rtotal=0;
               foreach ($lrs as $lrs){ $i++;
               $info = $detail($lrs);
              
               if(!empty($info)){
                    $inv = explode(',',$info->n_value);
               $value=0; foreach($inv as $inv){$value = $value+$inv;}
               ?>
                <div class="row" id="row<?= $i;?>">
                    <div class="col-lg-1" style="width:4%">     
                    <div class="form-group">
                          <p></p>
                        <button class="btn btn-default btn_remove1" style="padding:7px" id="<?= $i;?>" type="button"><i class="fa fa-minus"></i></button>
                     </div>
                  </div> 
                  <div class="col-lg-2">     
                    <div class="form-group">
                        <p><b>Pickup-</b> <?= $pickup($info->pickup);?></p>
                         <input  name="lr[]" id="lr<?= $i;?>" type="text" placeholder="LR" class="count form-control" onkeyup="checkInput(this);" value="<?= $lrs;?>" >
                     </div>
                  </div>
                  <div class="col-lg-2"> 
                    <div class="form-group">
                        <p><b>Dest.-</b> <?= $address($info->customer_id);?></p>
                       <input  name="rate[]" id="rate<?= $i;?>" type="text" value="<?= $info->rate;?>" placeholder="Rate"  class="form-control" onkeyup="checkInput(this);getCounttotal(<?= $i;?>)" >
                     </div>
                  </div>
                  <div class="col-lg-1">     
                    <div class="form-group">
                         <p></p>
                       <input  name="cweight[]" id="cweight<?= $i;?>" type="text" value="<?= $info->cweight;?>" placeholder="Weight"  class="form-control" onkeyup="checkInput(this);getCounttotal(<?= $i;?>)" >
                     </div>
                  </div>
                  <div class="col-lg-1">     
                    <div class="form-group">
                         <p></p>
                       <input  name="freight[]" id="freight<?= $i;?>" type="text" placeholder="Freight" value="<?= round($info->freight,2);?>"  class="form-control" onkeyup="checkInput(this);getCounttotal(<?= $i;?>)" >
                     </div>
                  </div>
                   <div class="col-lg-1">     
                    <div class="form-group">
                        <p></p>
                       <input  name="fsc[]" id="fsc<?= $i;?>" type="text" placeholder="FSC" value="<?= $info->fsc;?>" class="form-control" onkeyup="checkInput(this);getCounttotal(<?= $i;?>)" >
                     </div>
                  </div>
                   <div class="col-lg-1">     
                    <div class="form-group">
                         <p><b>Inv.-</b> <?= $value;?> <?php if($info->insurance=='Yes'){ echo 'Insurance';};?></p>
                       <input  name="rov[]" id="rov<?= $i;?>" type="text" placeholder="ROV" value="<?= $info->rov;?>" class="form-control" onkeyup="checkInput(this);getCounttotal(<?= $i;?>)" >
                     </div>
                  </div>
                 <div class="col-lg-1">     
                    <div class="form-group">
                          <p></p>
                       <input  name="docket[]" id="docket<?= $i;?>" type="text" placeholder="Docket" value="<?= $info->docket;?>"  class="form-control" onkeyup="checkInput(this);getCounttotal(<?= $i;?>)" >
                     </div>
                  </div> 
                <div class="col-lg-1">     
                    <div class="form-group">
                          <p></p>
                       <input  name="cod[]" id="cod<?= $i;?>" type="text" placeholder="COD Charge" value="<?= $info->cod;?>"  class="form-control" onkeyup="checkInput(this);getCounttotal(<?= $i;?>)" >
                     </div>
                  </div> 
                <div class="col-lg-1">     
                    <div class="form-group">
                          <p></p>
                       <input  name="oda[]" id="oda<?= $i;?>" type="text" placeholder="ODA" value="<?= round($info->oda,2);?>"  class="form-control" onkeyup="checkInput(this);getCounttotal(<?= $i;?>)" >
                     </div>
                  </div>
                <div class="col-lg-1">     
                    <div class="form-group">
                          <p></p>
                       <input  name="handling[]" id="handling<?= $i;?>" type="text" placeholder="Handling" value="<?= round($info->handling,2);?>"  class="form-control" onkeyup="checkInput(this);getCounttotal(<?= $i;?>)" >
                     </div>
                  </div>    
                <div class="col-lg-1">     
                    <div class="form-group">
                        <p><?php if($info->topay=='Yes'){echo 'To-pay';} else if($info->ftopay=='Yes'){echo 'Franchise To-pay';} else {echo $info->d_mode;}?></p>
                        
                        <input  name="lastpay[]" id="lastpay<?= $i;?>" type="text" placeholder="Total"  value="<?= round($info->lastpay,1);?>" class="form-control" onkeyup="checkInput(this);" >
                     
                     <?php if($info->awb_status=='RTO'){$r =round(2*$info->lastpay,1); }else{$r=round($info->lastpay,1);}
                     $rtotal = $rtotal +$r;
                     $m =  $r -  round($wallet($invoice->login_id,$lrs)); echo round($m); 
                     echo '<br>'.$info->awb_status;?>
                     
                     </div>
                  </div>
                  
              </div>
               <?php }  else { ?>
                <div class="row">                    
                  <div class="col-lg-2">     
                    <div class="form-group">
                          <input  name="lr[]" id="lr<?= $i;?>" type="text" placeholder="LR" class="count form-control" onkeyup="checkInput(this);" value="<?= $lrs;?>" >
                     </div>
                  </div>
                </div>    
               <?php } }?>
               <script>
                   $(document).ready(function(){
                       var i=<?= $i;?>;
                       $('#add1').click(function(){
                        i++;
                        $('#box-ship').append('<div class="row" id="row'+i+'"><div class="col-lg-1" style="width:4%"><div class="form-group"><button class="btn btn-default btn_remove1" style="padding:7px" id="'+i+'" ><i class="fa fa-minus"></i></button></div></div><div class="col-lg-2"><div class="form-group"><input name="lr[]" type="text" placeholder="LR" class="form-control" id="lr'+i+'" ></div></div><div class="col-lg-2"><div class="form-group"><input  name="rate[]" id="rate'+i+'"  onkeyup="checkInput(this);getCounttotal('+i+')" type="text" placeholder="Rate" class="form-control" ></div></div><div class="col-lg-1"><div class="form-group"><input  name="cweight[]" id="cweight'+i+'"  onkeyup="checkInput(this);getCounttotal('+i+')" type="text" placeholder="Weight" class="form-control" ></div></div><div class="col-lg-1"><div class="form-group"><input  name="freight[]" id="freight'+i+'"  onkeyup="checkInput(this);getCounttotal('+i+')" type="text" placeholder="Freight" class="form-control" ></div></div><div class="col-lg-1"><div class="form-group"><input  name="fsc[]" id="fsc'+i+'"  onkeyup="checkInput(this);getCounttotal('+i+')" type="text" placeholder="FSC" class="form-control" ></div></div><div class="col-lg-1"><div class="form-group"><input  name="rov[]" id="rov'+i+'"  onkeyup="checkInput(this);getCounttotal('+i+')" type="text" placeholder="ROV" class="form-control" ></div></div><div class="col-lg-1"><div class="form-group"><input  name="docket[]" id="docket'+i+'"  onkeyup="checkInput(this);getCounttotal('+i+')" type="text" placeholder="Docket" class="form-control" ></div></div><div class="col-lg-1"><div class="form-group"><input  name="cod[]" id="cod'+i+'"  onkeyup="checkInput(this);getCounttotal('+i+')" type="text" placeholder="COD Charge" class="form-control" ></div></div><div class="col-lg-1"><div class="form-group"><input  name="oda[]" id="oda'+i+'"  onkeyup="checkInput(this);getCounttotal('+i+')" type="text" placeholder="ODA" class="form-control" ></div></div><div class="col-lg-1"><div class="form-group"><input  name="handling[]" id="handling'+i+'"  onkeyup="checkInput(this);getCounttotal('+i+')" type="text" placeholder="Handling" class="form-control" ></div></div><div class="col-lg-1"><div class="form-group"><input  name="lastpay[]" id="lastpay'+i+'" onkeyup="checkInput(this);getCounttotal('+i+')" type="text" placeholder="Total" class="form-control" ></div></div></div>');
	               });
                       $(document).on('click', '.btn_remove1', function(){
                           var button_id = $(this).attr("id"); 
                           $('#row'+button_id+'').remove();
 	               });
                  });
              </script>         
               </div>
                <?php echo 'amount: '.round($rtotal);  $due= (strtotime(date('Y-m-d')) - strtotime($invoice->due_date))/60/60/24;
                   if($due<60){?> 
                    <div class="text-center mt-2">
                      <button  id="add1" type="button" class=" btn btn-danger btn-sm">+ Add More</button> 
                    </div>
               <?php }?>      
            </div>
        </div> 
    </div> 
          
       <?php if($due<160){?>    
     <div class="col-lg-12">
       <div class="form-group mt-4  text-center">
               <input type="submit"  class="btn btn-primary" value="Update" />
        </div>
     </div> <?php }?>
       </div>
    </div>
 </form>
<div class="clearfix"></div> 
        </div>  </div>
<div class="loader" id="loader"><img src="<?= base_url('assets/images/loading.gif');?>"></div>
 <script>
     function getCounttotal(num){  
        var rate = document.getElementById("rate"+num).value;
        var weight = document.getElementById("cweight"+num).value;
        if(rate!='' && rate!=0){
        var freight = parseFloat(rate) * parseFloat(weight);
         $('#freight'+num).val(freight);} else {  var freight = document.getElementById("freight"+num).value;}
        var fsc = document.getElementById("fsc"+num).value;
        var rov = document.getElementById("rov"+num).value;
        var docket = document.getElementById("docket"+num).value;
        var cod = document.getElementById("cod"+num).value;
        var oda = document.getElementById("oda"+num).value;
        var handling = document.getElementById("handling"+num).value;
        var total = parseFloat(freight) + parseFloat(fsc) + parseFloat(rov) + parseFloat(docket) + parseFloat(cod) + parseFloat(oda) + parseFloat(handling);
        var gst = total*<?= $login->gstpercentage;?>/100;
        var lastpay =  parseFloat(total) + parseFloat(gst);
        
       $('#lastpay'+num).val(lastpay.toFixed(2));
     }
  
    </script>