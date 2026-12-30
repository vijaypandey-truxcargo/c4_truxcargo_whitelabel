<style>#partner{ display: none} 
#map-layer {
    max-width: 900px;
    min-height: 290px;
}
.lbl-locations {
    font-weight: bold;
    margin-bottom: 15px;
}
.locations-option {
    display:inline-block;
    margin-right: 15px; 
}
.btn-draw {
    background: green;
    color: #ffffff;
}
.courier {display: none;}
#shipping-partner .card-body:has(> .courier:not(.fshow)) { display: none !important; }
.fshow{display: inline-block;}
.highlight{    border: 1px solid rgb(55 144 50) !important; margin-top: 28px;}
.bottom_tracking button{ border: 0; padding: 0}
.bottom_tracking svg {
    margin-right: 5px;
    width: 20px;
    height: 20px;
}

.progress1 span{font-size:18px;}

.stars-container {
  position: relative;
  display: inline-block;
  color: transparent;
}

.stars-container:before {
  position: absolute;
  top: 0;
  left: 0;
  content: '★★★★★';
  color: lightgray;
}

.stars-container:after {
  position: absolute;
  top: 0;
  left: 0;
  content: '★★★★★';
  color: gold;
  overflow: hidden;
}

.stars-0:after { width: 0%; }
.stars-10:after { width: 10%; }
.stars-20:after { width: 20%; }
.stars-30:after { width: 30%; }
.stars-40:after { width: 40%; }
.stars-50:after { width: 50%; }
.stars-60:after { width: 60%; }
.stars-70:after { width: 70%; }
.stars-80:after { width: 80%; }
.stars-90:after { width: 90%; }
.stars-100:after { width: 100; }
</style>
<div class="content-inner container-fluid" id="page_layout">    
    <?= form_open_multipart('shipment/add_order',['autocomplete'=>'off','id'=>'ship_form','name'=>'shipForm', 'onkeydown'=>"return event.key != 'Enter';"]);?>
          <input type="hidden" name="total" id="total">
          <input type="hidden" name="slab" id="slab">
          <input type="hidden" name="cweight" id="cweight">
          <input type="hidden" name="zone" id="zone">
          <input type="hidden" name="smode" id="smode">
          <input type="hidden" name="rto" id="rto">
          <input type="hidden" name="freight" id="freight">
          <input type="hidden" name="amount" id="amount">
          <input type="hidden" name="gst" id="gst">
          <input type="hidden" name="fsc" id="fsc">
          <input type="hidden" name="cod" id="cod">
          <input type="hidden" name="handling" id="handling">
          <input type="hidden" name="rate" id="rate">
          <input type="hidden" name="rov" id="rov">
          <input type="hidden" name="fm" id="fm">
          <input type="hidden" name="abc" id="abc">
          <input type="hidden" name="green" id="green">
          <input type="hidden" name="docket" id="docket">
          <input type="hidden" name="oda" id="oda">
          <input type="hidden" name="service_id" id="service_id">
          <input type="hidden" name="rate_modifier_charges" id="rate_modifier_charges" value="[]">
          <div id="sinfo">
            <div class="row align-items-center mt-5">
               <div class="col">
                 <nav aria-label="breadcrumb">
                  <ol class="breadcrumb bg-soft-light">
                    <li class="breadcrumb-item active"><a href="#">Create New Order</a></li>
                    <li class="breadcrumb-item" aria-current="page">Choose Shipping Partners</li>
                    <li class="breadcrumb-item" aria-current="page">Create Order Details</li>
                  </ol>
                </nav>
               </div>
            </div>
                <div class="row">
                   <div class="col-lg-8">
                       <div class="rate_form order_create">
                        <div class="row mb-3">
                          <div class="col-lg-12">
                            <div class="form-group">
                              <label class="control-label mb-1" for="eway_bill_number">E-Way Bill Number</label>
                              <div class="input-group">
                                <input name="eway_bill_number" id="eway_bill_number" type="text" class="form-control" placeholder="Enter E-Way Bill Number" maxlength="12" inputmode="numeric" autocomplete="off">
                                <div class="input-group-append" style="margin-left: 10px;">
                                  <button type="button" class="btn btn-primary" id="fetch_eway_bill">Fetch Details</button>
                                </div>
                              </div>
                              <span class="red" id="eway_bill_error" style="display: block; margin-top: 8px;"></span>
                            </div>
                          </div>
                        </div>
                        <h5 class="mb-3">Pickup & Destination Details</h5>
                        <div class=" row"> 
                          <div class="col-lg-6">     
                            <div class="form-group">
                              <label class="control-label mb-1">Pickup Area Pincode <span class="red">*</span></label>
                              <input name="pincode1" id="pincode1" type="text" placeholder="Origin Pincode" <?php if(session()->get('draft')){ echo 'value="'.session()->get('draft')->pincode1.'"'; }?> class="form-control" onkeyup="checkInput(this);check();">
                              <span class="red" id="pinerror1"></span>
                            </div> 
                          </div>
			             <div class="col-lg-6">     
                            <div class="form-group">
                              <label class="control-label mb-1">Deliver Area Pincode <span class="red">*</span></label>
                              <input  name="pincode2" id="pincode2" type="text" placeholder="Destination Pincode" <?php if(session()->get('draft')){ echo 'value="'.session()->get('draft')->pincode2.'"'; }?> class="form-control" onkeyup="checkInput(this);check();">
                              <span class="red" id="pinerror2"></span>
                            </div> 
                          </div>
                          <div class="col-lg-12 mb-3">
                              <hr style="border: 1px dashed ;"/>
                              <h5 class="mb-1 mt-3">Weight & Dimensions(In cm)</h5> 
                              <input type="hidden" id="divisor" value="<?php echo $userData['divisor'] ?>">    
                          </div>
                        </div>
                      <div class="col-lg-12 mb-4">
                          <div class="demission_area  weight_dm">  
                        <div class="card-body row">
                            <div id="dimension">
                                 <?php if(session()->get('draft')){
                                   //print_r(session()->get('draft')->count);
                                     $weight_slab = explode(',',session()->get('draft')->weight_slab);
                                    $count = explode(',',session()->get('draft')->count);
                                     $width = explode(',',session()->get('draft')->width);
                                     $height = explode(',',session()->get('draft')->height);
                                     $length = explode(',',session()->get('draft')->length);
                                     $x= sizeof($length)-1;
                                 } else {$x=0;}?>
                                <div class="row" id="row0">
                                    <div class="col-lg-2"> 
                                        <div class="form-group">
                                            <label class="control-label mb-1">Actual Weight<span class="red">*</span></label>
                                            <input  name="weight_slab[]" id="weight0"  onkeyup="checkInput(this);getCounttotal(0);calculateVolumetric(0)" type="text" placeholder="AW" <?php if(session()->get('draft')){ echo 'value="'.($weight_slab[0]??'').'"'; }?> class="form-control area-dem">
                                            <span class="red" id="weighterror"></span> 
                                        </div>
                                    </div>
                                    <div class="row col-lg-10">
                                        <div class="col-md-2 pr-0"> 
                                            <div class="form-group">
                                                <label class="control-label mb-1">Qty <span class="red">*</span></label>
                                                <input  name="count[]" id="count0" type="text" placeholder="Qty" <?php if(session()->get('draft')){ echo 'value="'.$count[0].'"'; }?>  class="count form-control area-dem" onkeyup="checkInput(this);getCounttotal(0);calculateVolumetric(0)">
                                                <span id="cerror" class="red"></span> 
                                            </div>
                                        </div> 
                                        <div class="col-lg-2 pr-0">   
                                            <div class="form-group">
                                                <label class="control-label mb-1">Length <span class="red">*</span></label>
                                                <input  name="length[]" id="length0" type="text" placeholder="Length" <?php if(session()->get('draft')){ echo 'value="'.$length[0].'"'; }?>  class="form-control area-dem" onkeyup="checkInput(this);getCounttotal(0);calculateVolumetric(0)">
                                                <span id="lerror" class="red"></span> 
                                            </div>
                                        </div>
                                        <div class="col-lg-2 pr-0">   
                                            <div class="form-group">
                                                <label class="control-label mb-1">Width <span class="red">*</span></label>
                                                <input  name="width[]" id="width0" type="text" placeholder="Width" <?php if(session()->get('draft')){ echo 'value="'.$width[0].'"'; }?>  class="form-control area-dem" onkeyup="checkInput(this);getCounttotal(0);calculateVolumetric(0)"> 
                                                <span id="werror" class="red"></span>
                                            </div>  
                                        </div>
                                        <div class="col-lg-2">    
                                            <div class="form-group"> 
                                                <label class="control-label mb-1">Height <span class="red">*</span></label>
                                                <input  name="height[]" id="height0" type="text" placeholder="Height" <?php if(session()->get('draft')){ echo 'value="'.$height[0].'"'; }?> class="form-control area-dem" onkeyup="checkInput(this);getCounttotal(0);calculateVolumetric(0)">
                                                <span id="herror" class="red"></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">    
                                            <div class="form-group"> 
                                                <label class="control-label mb-1">Vol. Wgt. <span class="red">*</span></label>
                                                <input  name="volumetric_weight[]" id="volumetric_weight0" type="text" placeholder="VW" <?php if(session()->get('draft')){ echo 'value="'.$height[0].'"'; }?> class="form-control area-dem" onkeyup="checkInput(this);getCounttotal(0)" readonly>
                                                <span id="herror" class="red"></span>
                                            </div>
                                        </div> 
                                    </div>
                                 <?php  if (session()->get('draft') && sizeof($length)>1){
                                     for($p=1;$p<sizeof($length);$p++){?>
                                        <div class="row" id="row<?= $p;?>">
                                            <div class="col-lg-2"> 
                                                <div class="form-group">
                                                    <input  name="weight_slab[]" id="weight<?= $p;?>"  <?php echo 'value="'.$weight_slab[$p].'"'; ?> onkeyup="checkInput(this);getCounttotal(<?= $p;?>);calculateVolumetric(<?= $p;?>)" type="text" placeholder="AW"  class="form-control area-dem">
                                                    <span class="red" id="weighterror"></span> 
                                                </div>
                                            </div>
                                            <div class="row col-lg-10">
                                                <div class="col-lg-2 pr-0"> 
                                                    <div class="form-group">
                                                        <input  name="count[]" id="count<?= $p;?>" type="text" placeholder="Qty" <?php echo 'value="'.$count[$p].'"'; ?>  class="count form-control" onkeyup="checkInput(this);getCounttotal(<?= $p;?>);calculateVolumetric(<?= $p;?>)">
                                                        <span id="cerror" class="red"></span> 
                                                    </div>
                                                </div> 
                                                <div class="col-lg-2 pr-0">   
                                                    <div class="form-group">
                                                        <input  name="length[]" id="length<?= $p;?>" type="text" placeholder="Length" <?php echo 'value="'.$length[$p].'"'; ?>  class="form-control" onkeyup="checkInput(this);getCounttotal(<?= $p;?>);calculateVolumetric(<?= $p;?>)">
                                                        <span id="lerror" class="red"></span> 
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 pr-0">   
                                                    <div class="form-group">
                                                        <input  name="width[]" id="width<?= $p;?>" type="text" placeholder="Width" <?php echo 'value="'.$width[$p].'"';?>  class="form-control" onkeyup="checkInput(this);getCounttotal(<?= $p;?>);calculateVolumetric(<?= $p;?>)"> 
                                                        <span id="werror" class="red"></span>
                                                    </div>  
                                                </div>
                                                <div class="col-lg-2">    
                                                    <div class="form-group"> 
                                                        <input  name="height[]" id="height<?= $p;?>" type="text" placeholder="Height" <?php  echo 'value="'.$height[$p].'"'; ?> class="form-control area-dem" onkeyup="checkInput(this);getCounttotal(<?= $p;?>);calculateVolumetric(<?= $p;?>)">
                                                        <span id="herror" class="red"></span>
                                                    </div>
                                                </div> 
                                                <div class="col-lg-3">    
                                                    <div class="form-group"> 
                                                        <input  name="volumetric_weight[]" id="volumetric_weight<?= $p;?>" type="text" placeholder="VW" <?php if(session()->get('draft')){ echo 'value="'.$height[0].'"'; }?> class="form-control area-dem" onkeyup="checkInput(this);getCounttotal(0)" readonly>
                                                        <span id="herror" class="red"></span>
                                                    </div>
                                                </div> 
                                                <div class="col-lg-1" style="padding:0"><div class="form-group"><button class="btn btn-light btn_remove2" style="padding:7px" id="<?= $p;?>" ><i class="fa fa-remove"></i></button></div></div>
                                            </div>
                                        </div>
                                     <?php } } ?>
                                    <script>
                                    $(document).ready(function(){
                                        var i=<?= $x;?>;
                                        $('#add2').click(function(){ i++;  $('#dimension').append('<div class="row mt-2" id="row'+i+'"><div class="col-lg-2"><div class="form-group"><input name="weight_slab[]" id="weight'+i+'" type="text" placeholder="AW" class="form-control area-dem" onkeyup="checkInput(this);getCounttotal('+i+');calculateVolumetric('+i+')"></div></div><div class="row col-lg-10"><div class="col-lg-2 pr-0"><div class="form-group"><input name="count[]" id="count'+i+'" type="text" placeholder="Qty" class="form-control area-dem" onkeyup="checkInput(this);getCounttotal('+i+');calculateVolumetric('+i+')"></div></div><div class="col-lg-2 pr-0"><div class="form-group"><input name="length[]" id="length'+i+'" type="text" placeholder="Length" class="form-control area-dem" onkeyup="checkInput(this);getCounttotal('+i+');calculateVolumetric('+i+')"></div></div><div class="col-lg-2 pr-0"><div class="form-group"><input name="width[]" id="width'+i+'" type="text" placeholder="Width" class="form-control area-dem" onkeyup="checkInput(this);getCounttotal('+i+');calculateVolumetric('+i+')"></div></div><div class="col-lg-2"><div class="form-group"><input name="height[]" id="height'+i+'" type="text" placeholder="Height" class="form-control area-dem" onkeyup="checkInput(this);getCounttotal('+i+');calculateVolumetric('+i+')"></div></div><div class="col-lg-3"><div class="form-group"><input type="text" name= "volumetric_weight[]" id="volumetric_weight'+i+'" placeholder="VW" class="form-control area-dem" readonly></div></div><div class="col-lg-1" style="padding:0"><div class="form-group"><button class="btn btn-light btn_remove2" style="padding:7px" id="'+i+'" ><i class="fa fa-remove"></i></button></div></div></div>');});
                                        $(document).on('click', '.btn_remove2', function(){
                                            var button_id = $(this).attr("id"); 
                                            $('#row'+button_id+'').remove();
                                            getCounttotal(button_id-1);
                                        }); 
                                    });
                                </script>  
                             </div>
                            </div>
                             <div class="text-center mt-2">
                                <button  id="add2" type="button" class=" btn btn-success rounded-pill" <?php if(session()->get('draft')){ echo 'style="display: block;margin: auto"'; } else { echo 'style="display: none;margin: auto"';}?>>+ Add More</button>
                             </div> 
                          </div>                            
                        </div>
                          </div>   
                      </div>
                       <hr style="border: 1px dashed;" />

                        <h5 class="mb-3 mt-1">Mode & Invoice Details</h5>
                     <div class="row">                        
                          <div class="col-lg-6">     
                              <div class="form-group">
                                <label class="control-label mb-1">Payment Mode <span class="red">*</span></label>
                                <select name="mode" id="mode"  class="form-select form-control">
                                   <!-- <option value="Prepaid" <?php if(session()->get('draft') && session()->get('draft')->mode=='Prepaid'){ echo 'selected="selected"'; }?>>Prepaid</option>
                                   <option value="COD" <?php if(session()->get('draft') && session()->get('draft')->mode=='COD'){ echo 'selected="selected"'; }?>>COD</option> -->
                                  
                                   <!--<option value="To-Pay" <?php if(session()->get('draft') && session()->get('draft')->mode=='To-Pay'){ echo 'selected="selected"'; }?>>To Pay</option> -->
                                   <!--<option value="Franchise-ToPay" <?php if(session()->get('draft') && session()->get('draft')->mode=='Franchise-ToPay'){ echo 'selected="selected"'; }?>>Franchise ToPay</option> -->

                                    <option value="Prepaid" <?= (session()->get('draft') && session()->get('draft')->mode=='Prepaid') ? 'selected' : '' ?>>Prepaid</option>
                                    <option value="COD" <?= (session()->get('draft') && session()->get('draft')->mode=='COD') ? 'selected' : '' ?>>COD</option>
                                    <option value="DIA" <?= (session()->get('draft') && session()->get('draft')->mode=='DIA') ? 'selected' : '' ?>>DIA</option>
                                    <option value="TDD" <?= (session()->get('draft') && session()->get('draft')->mode=='TDD') ? 'selected' : '' ?>>TDD</option>
                                    <option value="Critical" <?= (session()->get('draft') && session()->get('draft')->mode=='Critical') ? 'selected' : '' ?>>CRITICAL</option>
                                    <option value="NFO" <?= (session()->get('draft') && session()->get('draft')->mode=='NFO') ? 'selected' : '' ?>>NFO</option>
                                    <option value="TOPAY" <?= (session()->get('draft') && session()->get('draft')->mode=='TOPAY') ? 'selected' : '' ?>>TOPAY</option>
                                    <option value="DOD" <?= (session()->get('draft') && session()->get('draft')->mode=='DOD') ? 'selected' : '' ?>>DOD</option>
                                </select>  
                                <span class="red" id="modeerror"></span>
                              </div>
                              
                              <div id="codtype" <?php if(session()->get('draft') && session()->get('draft')->mode=='COD'){ echo 'style="display: block"'; } else { echo 'style="display: none"';}?>>
                                 <div class="form-group">
                                    <label class="control-label mb-1">COD Amount <span class="red">*</span></label>
                                    <input name="cod_amount" id="cod_amount" placeholder="COD Amount" <?php if(session()->get('draft')){ echo 'value="'.session()->get('draft')->cod_amount.'"'; }?> onkeyup="checkInput(this);" class="form-control">
                                    <span id="coderror" class="red"></span>
                                 </div>
                              </div>  
                              <div <?php if(session()->get('draft') && session()->get('draft')->mode=='Franchise-ToPay'){ echo 'style="display: block"'; } else { echo 'style="display: none"';}?> id="ftype">
                                 <div class="form-group">
                                    <label class="control-label mb-1"> Profit Amount <span class="red">*</span></label>
                                    <input type="number" min="0" id="profit" name="profit" <?php if(session()->get('draft')){ echo 'value="'.session()->get('draft')->profit.'"';}else { echo 'value="0"';} ?> placeholder="Profit Amount" class="form-control">
                                 </div>
                              </div>
                           </div>
                          <div class="col-lg-6">     
                             <div class="form-group">
                                <label class="control-label mb-1"> Invoice Value <span class="red">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">  <span class="input-group-text"><div class="input-group-prepend"><i class="fa fa-inr"></i></div></span>   </div>
                                    
                                    <input type="text" id="invoice" name="invoice" placeholder="Enter Invoice Value" <?php if(session()->get('draft')){ echo 'value="'.session()->get('draft')->invoice.'"'; }?> class="form-control" onkeyup="checkInput(this);" style="width:80%"><br>
                                    <span class="red" id="inverror"></span> 
                                </div>
                             </div> 
                              
                          </div>
                         <div class="col-lg-12 mt-3 mb-3">
                             <div class="self-dro-appoitment">
                                <div class="row logis">                                         
                                 <div class="col-sm-4">
                                   <label class="control-label mb-1"> Insurance ?</label><br>
                             <div class="radio-item">
                                <input type="radio" name="insurance"  id="insurance1" value="Yes"/> 
                                <label for="insurance1">Yes</label>
                             </div>
                             <div class="radio-item">
                                <input type="radio" name="insurance" id="insurance2" value="No"   checked="checked"/> 
                                <label for="insurance2">No</label>
                             </div>
                                 </div>
                                 <!--<div class="col-lg-2 col-sm-2"> <h1>|</h1> </div>-->
                                  <input  name="selfdrop" type="hidden"  value="No" >
                               
                                 <div class="col-sm-4">
                                   <label for="">Appointment Base Delivery</label>
                                   <div class="checkbox-wrapper-34">
                                    <input class='tgl tgl-ios' name="abd"  value="Yes"  id="abd1" type='checkbox'>
                                    <label class='tgl-btn' for='abd1'></label>
                                   </div>
                                 </div>
                                 <div class="col-sm-4">
                                    <span class="control-label mb-1" id="shipment-mode-label">Mode <span class="text-danger">*</span></span>
                                    <div role="radiogroup" aria-labelledby="shipment-mode-label">
                                        <div class="radio-item">
                                            <input type="radio" name="shipment_mode" id="shipment_mode_air" value="AIR" checked required>
                                            <label for="shipment_mode_air">Air</label>
                                        </div>
                                        <div class="radio-item">
                                            <input type="radio" name="shipment_mode" id="shipment_mode_surface" value="ROAD" required>
                                            <label for="shipment_mode_surface">Surface</label>
                                        </div>
                                    </div>
                                 </div>
                                </div> 
                             </div> 

                          </div>
                            
                          <div class="col-lg-12">
                              
                        <div class="d-flex flex-lg-nowrap gap-4 flex-wrap justify-content-between mt-3">
                            <button type="button" name="step1" id="step1"  class="btn btn-success btn-green-gradient w-100 lh-lg">Search Courier
                                Partner</button>
                            <button type="reset" class="btn btn-outline-danger w-100 lh-lg">Reset
                            </button>

                        </div>
                             
		          </div>
    
                   </div>    
                   </div>   
                   <div class="col-lg-4 di-none">
                       <img src="<?= base_url('assets/images/create-order.png');?>" class="w-100">
                   </div>
                </div>
          </div>
          <!------------ Shipping Partner------------------>

          <div id="shipping-partner"></div>
         
          <div id="customer"></div>

        <?= form_close();?>
</div> 
<div id="new_chq" style="display: none">0</div>
 
<div class="modal fade none-border" id="success" data-bs-keyboard="false" data-bs-backdrop="static" style="background: rgb(0 0 0 / 51%);">
    <div class="modal-dialog modal-md" id="success-body"></div>
</div>

<div class="modal fade none-border" id="success1"  style="background: rgb(0 0 0 / 51%);">
    <div class="modal-dialog modal-md" id="success-body1">
        <div class="modal-content">
            <div class="modal-header"><h4 class="modal-title"><strong> Warning</strong></h4> </div>             
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group" style="color:red">COD Amount should not be greater than Invoice Value</div>
                    </div>                       
                </div>    
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button></div>            
        </div>
    </div>
</div>
    
<div class="modal fade none-border" id="gati">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><strong> ADD Warehouse For Gati</strong></h4>
                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <form autocomplete="off" id="upload_form1" name="myForm1"  method="post" autocomplete="off">
                 <input type="hidden" name="<?= csrf_token();?>" value="<?= csrf_hash();?>" /> 
                <div class="modal-body">
                  <div class="row">
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1">Pickup Point  <span class="red">*</span></label>
                            <input  name="nickname1" id="nickname1" type="text" placeholder="Pickup Point" maxlength="15" onKeyUp="checkInput(this);" class="form-control">
                            <span class='alert-danger' id='rror1'></span>
                        </div>
                    </div>
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1">Contact Name <span class="red">*</span></label>
                            <input  name="name1" id="name1"  type="text" placeholder="Enter Contact Name" class="form-control">
                            <span class='alert-danger' id='rror2'></span>
                        </div>
                    </div>
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1"> Contact No <span class="red">*</span></label>
                            <input  name="phone1" type="text" onKeyUp="checkInput(this);" placeholder="Enter Phone Number" class="form-control">
                            <span class='alert-danger' id='rror3'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Address <span class="red">*</span></label>
                            <input  name="address1" id="address1" type="text" placeholder="Enter Address " class="form-control">
                            <span class='alert-danger' id='rror4'></span>
                        </div>
                    </div>   
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Email <span class="red">*</span></label>
                            <input  name="email1" type="email" placeholder="Enter Email Id" class="form-control">
                            <span class='alert-danger' id='rror7'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">GST NO <span class="red">*</span></label>
                            <input  name="gst1" type="text" id="gst1" placeholder="Enter GST NO" value="<?= $user->gst;?>" class="form-control">
                            <span class='alert-danger' id='rror8'></span>
                        </div>
                    </div>
                  </div>    
                </div>
                <div class="modal-footer">
                    <input type="submit" id="gsubmit" value="Add" class="btn btn-success">
                   <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>                   
                </div>
            </form> 
        </div>
    </div>
</div>
     
<script>

    $(document).ready(function(){
        calculateVolumetric(0);
        <?php 
        if (session()->get('draft') && sizeof($length)>1){
            for($p=1;$p<sizeof($length);$p++){ ?>
                calculateVolumetric(<?= $p;?>);
            <?php }
        } ?>
    });   

    var divisor = $('#divisor').val();
    function calculateVolumetric(index) {
        console.log(index);
        var l = parseFloat($('#length' + index).val()) || 0;
        var w = parseFloat($('#width' + index).val()) || 0;
        var h = parseFloat($('#height' + index).val()) || 0;
        var qty = parseFloat($('#count' + index).val()) || 0;
        var aw = parseFloat($('#weight' + index).val()) || 0;

        if (l > 0 && w > 0 && h > 0 && qty > 0 && divisor > 0) {
            var volumetric = (l * w * h * qty) / divisor;
            volumetric = volumetric.toFixed(2);
        }else{
            volumetric = '0.0';
        }    

        $('#volumetric_weight' + index).val(volumetric);
    }

    function lrcheck(){
       var value = $('input[name=ltype]:checked').val();
       if (value === 'Manual'){ $("#lr").removeAttr("readonly");} 
       else { 
          $("#lr").attr("readonly","readonly");
          document.getElementById("lr").value ='';
       }     
    }

    function count_repeating_digits(num) {
       let count = 0;
       let str_num = num.toString(); 
       for (let i = 0; i < str_num.length; i++) {
         for (let j = i+1; j < str_num.length; j++) {
            if (str_num[i] == str_num[j]) { count++; break;  }
          }
        }
        return count;
    }

    $('#mode').on('change', function () { 
       if (this.value === 'COD'){  $('#codtype').css('display', 'block');} 
       else { $('#codtype').css('display', 'none'); }     
       if (this.value === 'Franchise-ToPay'){  $('#ftype').css('display', 'block');} 
       else { $('#ftype').css('display', 'none'); }
    }); 
  
    function getCounttotal(num){  
       var c = document.getElementById("count"+num).value;
       var l = document.getElementById("length"+num).value;
       var h = document.getElementById("height"+num).value;
       var w = document.getElementById("width"+num).value;
       if(c!=="" && l!=="" && h!=="" && w!==""){  $('#add2').css('display', 'block');}
       else{$('#add2').css('display', 'none');}             
    } 
     
    function check(){
        var pincode1 = $("#pincode1").val();
        var pincode2 = $("#pincode2").val();
        if(pincode1!=='' && pincode1.length!==6){
            document.getElementById("pinerror1").innerHTML= "Invalid pincode !"; 
        }else if(pincode1.length===6){ 
            $.ajax({  
              url:"<?= site_url('shipment/warehouse_check') ?>",   
              method:"GET",  
              data:{pincode:pincode1},    
              success:function(data){ 
                  if ($("#pincode1").val()!==pincode1) return;
                  if(data!=0){ document.getElementById("pinerror1").innerHTML= ""; }
                  else {  document.getElementById("pinerror1").innerHTML= "Add this pincode into your pickup point <a href='<?= base_url('warehouse')?>' class='btn btn-primary btn-sm'>Add Pickup Point</a>";; }
              }  
            });
       }
       
       if(pincode2!=='' && pincode2.length!==6){ document.getElementById("pinerror2").innerHTML= "Invalid pincode !";  }
       else { document.getElementById("pinerror2").innerHTML= "";}
    }

    var fetchedEwayData = null;

    function populateEwayCustomerFields(data){
        if (!data) return;

        var items = Array.isArray(data.itemList) ? data.itemList : [];
        var descriptions = [];
        var hsnCodes = [];
        $.each(items, function(_, item){
            var description = item.productDesc || item.productName || '';
            var hsn = item.hsnCode || '';
            if (description) descriptions.push(String(description));
            if (hsn) hsnCodes.push(String(hsn));
        });

        $('#ewaybill0').val(data.ewbNo || '').prop('readonly', true);
        $('#n_value0').val(data.totInvValue || data.totalValue || '').prop('readonly', true);
        var isBluedart = $('#is_bluedart_vendor').val() === '1';
        $('#inv0')
            .val(data.docNo || '')
            .prop('readonly', !isBluedart)
            .attr('maxlength', isBluedart ? 10 : null);
        $('#hsn, #hsn_code').val(hsnCodes.join(', ')).prop('readonly', true);
        $('#seller_gst_tin').val(data.fromGstin || '').prop('readonly', true);
        $('#consignee_gst_tin').val(data.toGstin || '').prop('readonly', true);
        $('#seller_name').val(data.fromTrdName || '').prop('readonly', true);
        $('#seller_add').val([data.fromAddr1, data.fromAddr2].filter(Boolean).join(', ')).prop('readonly', true);

        if ($('#description').is('select')) {
            $('#description').val('').prop('disabled', false).trigger('change');
        } else {
            $('#description').val(descriptions.join(', ')).prop('readonly', true);
        }

        $('#company').val(data.toTrdName || '').prop('readonly', true);
        $('#name').val(data.toTrdName || '').prop('readonly', true);
        $('#address').val([data.toAddr1, data.toAddr2].filter(Boolean).join(', ')).prop('readonly', true);
        $('#city').val(data.toPlace || '').prop('readonly', true);
        $('#add').hide();
    }
    
    $(document).ready(function(){   
        var invalidChars = /[&\%#;]/;
        $('#fetch_eway_bill').on('click', function(){
            var ewayNo = $.trim($('#eway_bill_number').val());
            $('#eway_bill_error').text('');

            if (!/^\d{12}$/.test(ewayNo)) {
                $('#eway_bill_error').text('Please enter a valid 12 digit E-Way Bill number.');
                return;
            }

            shipmentPost({
                type: 'POST',
                url: '<?= site_url('shipment/fetch_eway_bill') ?>',
                data: {[csrfName]: csrfHash, eway_no: ewayNo},
                dataType: 'json',
                beforeSend: function(){
                    $('#fetch_eway_bill').prop('disabled', true).text('Fetching...');
                },
                success: function(response){
                    fetchedEwayData = response.result;
                    $('#pincode1').val(fetchedEwayData.fromPincode || '').prop('readonly', false);
                    $('#pincode2').val(fetchedEwayData.toPincode || '').prop('readonly', false);
                    $('#invoice').val(fetchedEwayData.totInvValue || fetchedEwayData.totalValue || '').prop('readonly', true);
                    $('#eway_bill_number').prop('readonly', true);
                    $('#fetch_eway_bill').text('Fetched');
                    $('#eway_bill_error').css('color', 'green').text(response.message || 'E-Way Bill fetched successfully.');
                    check();
                },
                error: function(xhr){
                    var response = xhr.responseJSON || {};
                    $('#eway_bill_error').css('color', '').text(response.message || 'Unable to fetch E-Way Bill details.');
                    $('#fetch_eway_bill').prop('disabled', false).text('Fetch Details');
                }
            });
        });

        $('#step1').click(function(){  
            if (!document.getElementById('shipment_mode_air').reportValidity()) return;
          var s=s1=s2=s3=s4=s5=s6=s7=s8=s9=0;
          var pincode1 = $("#pincode1").val(); 
          if(document.shipForm.pincode1.value === "" || pincode1.length!==6) { s=0; document.getElementById("pinerror1").innerHTML= "Invalid Pincode!";} 
          else { s=1; }
         
          if(document.shipForm.pincode2.value === "" || document.shipForm.pincode2.value.length !==6) { s1=0; document.getElementById("pinerror2").innerHTML= "Invalid Pincode!";} 
          else { s1=1; document.getElementById("pinerror2").innerHTML= " ";}
        
        //   if(document.shipForm.weight_slab.value === "") { s3=0; document.getElementById("weighterror").innerHTML= "Empty Weight!"; } 
        //   else if( document.shipForm.weight_slab.value <=0) { s3=0; document.getElementById("weighterror").innerHTML= "Empty Weight!"; } 
        //   else { s3=1; document.getElementById("weighterror").innerHTML= " ";}
          
          if(document.getElementById("count0").value === "" ) { s4=0; document.getElementById("cerror").innerHTML= "Empty Qty!";} 
          else if( document.getElementById("count0").value <=0 ) { s4=0; document.getElementById("cerror").innerHTML= "Invalid Qty!";} 
          else { s4=1; document.getElementById("cerror").innerHTML= " ";}
         
          if(document.shipForm.invoice.value === "") { s5=0; document.getElementById("inverror").innerHTML= "Empty Invoice Value!"; } 
          else if( document.shipForm.invoice.value <=0) { s5=0; document.getElementById("inverror").innerHTML= "Empty invoice Value!"; } 
          else { s5=1; document.getElementById("inverror").innerHTML= " ";}
          
        if(document.getElementById("weight0").value === "") { s3=0; document.getElementById("weighterror").innerHTML= "Empty Weight!"; } 
          else if( document.getElementById("weight0").value <=0) { s3=0; document.getElementById("weighterror").innerHTML= "Empty Weight!"; } 
          else { s3=1; document.getElementById("weighterror").innerHTML= " ";}

          if( document.getElementById("length0").value === "" ) { s6=0; document.getElementById("lerror").innerHTML= "Empty Length!";} 
          else if( document.getElementById("length0").value <=0 ) { s6=0; document.getElementById("lerror").innerHTML= "Invalid Length!";} 
          else { s6=1; document.getElementById("lerror").innerHTML= " ";}
          
          if( document.getElementById("height0").value === "" ) { s7=0; document.getElementById("herror").innerHTML= "Empty Height!";} 
          else if( document.getElementById("height0").value <=0 ) { s7=0; document.getElementById("herror").innerHTML= "invalid Height!";} 
          else { s7=1; document.getElementById("herror").innerHTML= " ";}
          
          if( document.getElementById("width0").value === "" ) { s8=0; document.getElementById("werror").innerHTML= "Empty Width!";} 
          else if( document.getElementById("width0").value <=0 ) { s8=0; document.getElementById("werror").innerHTML= "invalid Width!";} 
          else { s8=1; document.getElementById("werror").innerHTML= " ";} 
          
          if(document.getElementById("mode").value === "COD" && document.getElementById("cod_amount").value==="") { s9=0; document.getElementById("coderror").innerHTML= "Empty COD Amount!";} 
          else { s9=1; document.getElementById("coderror").innerHTML= " ";}
       
          if(s===1 && s1===1 && s3===1 && s4===1 && s5===1 && s6===1 && s7===1 && s8===1 && s9===1) {
            var pincode1 = $("#pincode1").val();
            var pincode2 = $("#pincode2").val();
            var count = $('input[name="count[]"]').map(function(){return this.value;  }).get();
            var width = $('input[name="width[]"]').map(function(){ return this.value;  }).get();            
            var height = $('input[name="height[]"]').map(function(){  return this.value; }).get();
            var length = $('input[name="length[]"]').map(function(){ return this.value;  }).get();
            var weight=  $('input[name="weight_slab[]"]').map(function(){ return this.value;  }).get();
            var volumetric_weight = $('input[name="volumetric_weight[]"]').map(function(){ return this.value;  }).get();
           // var weight = $("#weight").val();
            var invoice = $("#invoice").val();
            var cod_amount = $("#cod_amount").val();
            var profit = $("#profit").val();
            var mode = $("#mode").val();  
            var insurance = $('input[name=insurance]:checked').val();
            var abd = $('input[name=abd]:checked').val();
            var selfdrop = $('input[name=selfdrop]:checked').val();
            var shipmentMode = $('input[name="shipment_mode"]:checked').val() || '';
            shipmentPost({
              type:"POST", 
              url:"<?= site_url('shipment/partner') ?>",  
              data: {[csrfName]: csrfHash,pincode1:pincode1,pincode2:pincode2,weight:weight,invoice:invoice,width:width,height:height,length:length,mode:mode,cod_amount:cod_amount,count:count,insurance:insurance,profit:profit,selfdrop:selfdrop,abd:abd,shipment_mode:shipmentMode,volumetric_weight:volumetric_weight},
              beforeSend: function() { $('#loader').css('display', 'block'); $('#step1').prop('disabled',true); }, 
              success:function(data,status,xhr){ 
                refreshShipmentCsrf(xhr);
                $('#loader').css('display', 'none');
                $('#sinfo').css('display', 'none');
                $('#customer').css('display', 'none');
                $('#shipping-partner').css('display', 'block');
                document.getElementById("shipping-partner").innerHTML= data;
                if (document.getElementById('fmode')) {
                    $('#fmode').val(shipmentMode);
                    filtermode();
                }
             },
             error:function(xhr){
                 $('#pinerror1').text(xhr.status===403 ? 'Session token expired. Refresh this page and try again.' : 'Unable to search courier partners. Please try again.');
             },
             complete:function(){ $('#loader').hide(); $('#step1').prop('disabled',false); }
            });  
          }       
        });
        
        $('#ship_form').on('submit', function(e){  
         e.preventDefault(); 
         var r=r1=r2=r3=r4=r5=r12=0;
         var sgst = $('#seller_gst_tin').val();
         var phone = $('#phone').val();
         var repeating_digits = count_repeating_digits(phone);
       
         var gstinformat = new RegExp('^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$');
         var slab = $('#slab').val();
        
         if(document.shipForm.pickup.value === "") { r1=0; document.getElementById("perror").innerHTML= "Please Select Pickup Point!";} 
         else if(invalidChars.test($( "#pickup option:selected" ).text())) { r1=0; document.getElementById("perror").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed."; }
         else { r1=1; document.getElementById("perror").innerHTML= " ";}
        
         if(document.getElementById("order_id0").value === "") { r12=0; document.getElementById("oerror").innerHTML= "Empty Order ID!";} 
         else if(invalidChars.test($('#order_id0').val())) { r12=0; document.getElementById("oerror").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed."; }
         else { r12=1; document.getElementById("oerror").innerHTML= " ";}
        
         if(document.getElementById("inv0").value === "" ) { r4=0; document.getElementById("ierror0").innerHTML= "Empty Invoice No!";} 
         else if(invalidChars.test($('#inv0').val())) { r4=0; document.getElementById("ierror0").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed."; }
         else if($('#is_bluedart_vendor').val() === '1' && $('#inv0').val().length > 10) { r4=0; document.getElementById("ierror0").innerHTML= "Bluedart invoice number cannot be greater than 10 characters."; }
         else { r4=1; document.getElementById("ierror0").innerHTML= " "; }
        
         if(sgst!=="" && !gstinformat.test(sgst) ) { r5=0; document.getElementById("serror").innerHTML= "Invlid GST No!";} 
         else { r5=1; document.getElementById("serror").innerHTML= " ";} 
        
         if(document.shipForm.name.value === "") { r7=0; document.getElementById("nameerror").innerHTML= "Empty Customer Name!";} 
         else if(invalidChars.test($('#name').val())) { r7=0; document.getElementById("nameerror").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed."; }
         else if(document.shipForm.name.value.length <5) { r7=0; document.getElementById("nameerror").innerHTML= "Name should have 6 characters"; }
         else { r7=1; document.getElementById("nameerror").innerHTML= " ";}
        
         if(document.shipForm.phone.value === "") { r8=0; document.getElementById("phoneerror").innerHTML= "Empty Contact Number!";} 
         else if(document.shipForm.phone.value.length !==10) { r8=0; document.getElementById("phoneerror").innerHTML= "Invalid Contact Number!";} 
         else { r8=1; document.getElementById("phoneerror").innerHTML= " ";}
        
         if(document.shipForm.city.value === "") { r9=0; document.getElementById("cityerror").innerHTML= "Empty City!";} 
         else if(document.shipForm.city.value.length <3) { r9=0; document.getElementById("cityerror").innerHTML= "City  should have 3 characters!";} 
         else { r9=1; document.getElementById("cityerror").innerHTML= " ";}
        
         if(document.shipForm.state.value === "") { r10=0; document.getElementById("stateerror").innerHTML= "Empty State!";} 
         else { r10=1; document.getElementById("stateerror").innerHTML= " ";}
        
         if(document.shipForm.address.value === "") { r11=0; document.getElementById("addresserror").innerHTML= "Empty Address!";} 
         else if(invalidChars.test($('#address').val())) { r11=0; document.getElementById("addresserror").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed."; }
         else { r11=1; document.getElementById("addresserror").innerHTML= " ";}
        
         if(slab==='B2B'){
           var cgst = $('#consignee_gst_tin').val();
           var ltype = $('input[name=ltype]:checked').val();   
           var lr = $('#lr').val();
           if(ltype==='Manual' && document.shipForm.lr.value === "") { r=0; document.getElementById("lrerror").innerHTML= "Empty LR No";} 
           else if(ltype==='Manual'){              
             $.ajax({  
                url:"<?= site_url('shipment/manual_lr') ?>",   
                method:"GET",  
                async: false,
                data:{lr:lr},                       
                success:function(data){ 
                    if(data==='1'){r=1; document.getElementById("lrerror").innerHTML= " ";}  
                    else {r=0; document.getElementById("lrerror").innerHTML= "Please Enter Valid LR No.";}
                }  
            });      
          }
          else {r=1; document.getElementById("lrerror").innerHTML= " ";}        
           
          if(document.shipForm.hsn.value === "") { r10=0; document.getElementById("hserror").innerHTML= "Empty HSN Code!";} 
          else { r10=1; document.getElementById("hserror").innerHTML= " ";}  
          
          if(cgst!=="" && !gstinformat.test(cgst) ) { r6=0; document.getElementById("gerror").innerHTML= "Invalid GST No!";} 
          else { r6=1; document.getElementById("gerror").innerHTML= " ";} 
        
          var sum = 0;
          $(".amt").each(function(){ sum += +$(this).val(); });	
          var invoice = document.getElementById("invoice").value;
          if( document.getElementById("n_value0").value === "" ) { r3=0; document.getElementById("nerror0").innerHTML= "Empty Amount!";} 
          else if(document.getElementById("n_value0").value <=0 ) { r3=0; document.getElementById("nerror0").innerHTML= "Invalid Amount!";} 
          else if(document.getElementById("n_value0").value>=50000 && document.getElementById("ewaybill0").value==="") { r3=0; document.getElementById("eerror0").innerHTML= "Empty Ewaybill Number!";}
          // else if(sum.toFixed(2)!=invoice.toFixed(2)){ r3=0;document.getElementById("nerror0").innerHTML = " Amount is not equal to Total Invoice Amount";} 
          else if(document.getElementById("n_value0").value>=50000 && document.getElementById("ewaybill0").value.length !==12) { r3=0; document.getElementById("eerror0").innerHTML= "Invalid E-Waybill No";} 
          else { r3=1; document.getElementById("nerror0").innerHTML= " "; document.getElementById("eerror0").innerHTML= " ";}
        }
        else {
          if(document.getElementById("invoice").value >=50000 && document.getElementById("ewaybill0").value==="") { r3=0; document.getElementById("eerror0").innerHTML= "Empty Ewaybill Number!";} 
          else if(document.getElementById("invoice").value>500000) { r3=0; document.getElementById("eerror0").innerHTML= "Invoice Value can not exceed 5 Lac!"; } 
          else { r3=1;  document.getElementById("eerror0").innerHTML= " ";}
         
          if(document.shipForm.seller_name.value === "") { r=0; document.getElementById("sellererror").innerHTML= "Empty Seller Name!";} 
          else if(invalidChars.test($('#seller_name').val())) { r0=0; document.getElementById("sellererror").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed."; }
          else { r =1; document.getElementById("sellererror").innerHTML= " ";}
        
          if(document.shipForm.seller_add.value === "") { r6=0; document.getElementById("sadderror").innerHTML= "Empty Seller Address!";} 
          else if(invalidChars.test($('#seller_add').val())) { r6=0; document.getElementById("sadderror").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed."; }
          else { r6=1; document.getElementById("sadderror").innerHTML= " ";}
        }
        
         if(document.shipForm.description.value === "") { r2=0; document.getElementById("deserror").innerHTML= "Empty Product Description!";} 
        else if(!$('#description').is('select[data-dtdc-product]') && invalidChars.test($('#description').val())) { r2=0; document.getElementById("deserror").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed."; }
        else { r2=1; document.getElementById("deserror").innerHTML= " ";}
        
        if(r===1 && r1===1 && r2===1 && r3===1 && r4===1 && r5===1 && r6===1 && r7===1 && r8===1 && r9===1 && r10===1 && r11===1 && r12===1) {
            shipmentPost({  
                url:"<?= site_url('shipment/add_order') ?>",   
                method:"POST",  
                data:new FormData(this),  
                contentType: false,  
                cache: false,  
                processData:false,  
                beforeSend: function() { $('#loader').css('display', 'block'); $('#mainor').prop('disabled',true);}, 
                success:function(data,status,xhr){ 
                    refreshShipmentCsrf(xhr);
                    $('#loader').css('display', 'none');
                    var response = $('<div>').html(data);
                    var ewaybillError = response.find('.ewaybill-order-error').first();

                    if (ewaybillError.length) {
                        // Keep duplicate E-Way Bill validation inline. Do not
                        // leave a modal/backdrop blocking the order form.
                        $('#success').modal('hide').removeClass('show').hide()
                            .attr('aria-hidden', 'true')
                            .removeAttr('aria-modal');
                        $('.modal-backdrop').remove();
                        $('body').removeClass('modal-open')
                            .css({'overflow': '', 'padding-right': ''});

                        $('#eerror0').css({'display': 'block', 'color': 'red'})
                            .text(ewaybillError.text());
                        $('#ewaybill0').focus();
                        return;
                    }
                    document.getElementById("success-body").innerHTML= data;
                    $('#success-body [data-dismiss="modal"]').attr('data-bs-dismiss','modal');
                    $('#success').modal('show');
                },
                error:function(){ alert('Unable to complete booking. Check shipment status before retrying.'); },
                complete:function(){ $('#loader').hide(); $('#mainor').prop('disabled',false); }
            });  
        } 
       });     
    });  
  
    function back(){
        $(".courier").css("border", "0px solid #4CAF50");
        document.getElementById("total").value = '';
        document.getElementById("slab").value =  '';
        document.getElementById("cweight").value =  '';
        document.getElementById("zone").value =  '';
        document.getElementById("smode").value =  '';
        document.getElementById("rto").value =  '';
        document.getElementById("freight").value =  '';
        document.getElementById("amount").value =  '';
        document.getElementById("gst").value =  '';
        document.getElementById("fsc").value =  '';
        document.getElementById("cod").value =  '';
        document.getElementById("handling").value =  '';
        document.getElementById("rate").value =  '';
        document.getElementById("rov").value =  '';
        document.getElementById("fm").value =  '';
        document.getElementById("abc").value =  '';
        document.getElementById("green").value =  '';
        document.getElementById("docket").value =  '';
        document.getElementById("oda").value =  '';
        document.getElementById("with").value = 'Ship With';
        $('#shipping-partner').css('display', 'none');
        $('#sinfo').css('display', 'block');
        $('#customer').css('display', 'none');
    }
    
    function back1(){
        $('#shipping-partner').css('display', 'block');
        $('#sinfo').css('display', 'none');
        $('#customer').css('display', 'none');
    }
 
    function courier(id){
        $('#rate_modifier_charges').val($('#rate_modifier_charges'+id).text() || '[]');
        $("#panel"+id).prop('checked', true);
        $(".courier").css("border", "0px solid #4CAF50");
        $("#courier"+id).css("border", "2px solid #4CAF50");
        document.getElementById("total").value = $("#total"+id).html();
        document.getElementById("slab").value = $("#slab"+id).html();
        document.getElementById("cweight").value = $("#cweight"+id).html();
        document.getElementById("zone").value = $("#zone"+id).html();
        document.getElementById("smode").value = $("#smode"+id).html();
        document.getElementById("rto").value = $("#rto"+id).html();
        document.getElementById("freight").value = $("#freight"+id).html();
        document.getElementById("amount").value = $("#amount"+id).html();
        document.getElementById("gst").value = $("#gst"+id).html();
        document.getElementById("fsc").value = $("#fsc"+id).html();
        document.getElementById("cod").value = $("#cod"+id).html();
        document.getElementById("handling").value = $("#handling"+id).html();
        document.getElementById("rate").value = $("#rate"+id).html();
        document.getElementById("rov").value = $("#rov"+id).html();
        document.getElementById("fm").value = $("#fm"+id).html();
        document.getElementById("abc").value = $("#abc"+id).html();
        document.getElementById("green").value = $("#green"+id).html();
        document.getElementById("docket").value = $("#docket"+id).html();
        document.getElementById("oda").value = $("#oda"+id).html();
        document.getElementById("service_id").value = $("#service_id"+id).html();
        document.getElementById("with").value = 'Ship With '+$("#with"+id).html();
    }
    function border1(id){
        $(".courier").css("border", "0px solid #4CAF50");
        $("#courier"+id).css("border", "2px solid #4CAF50");
        document.getElementById("total").value = $("#total"+id).html();
        document.getElementById("slab").value = $("#slab"+id).html();
        document.getElementById("cweight").value = $("#cweight"+id).html();
        document.getElementById("zone").value = $("#zone"+id).html();
        document.getElementById("smode").value = $("#smode"+id).html();
        document.getElementById("rto").value = $("#rto"+id).html();
        document.getElementById("freight").value = $("#freight"+id).html();
        document.getElementById("amount").value = $("#amount"+id).html();
        document.getElementById("gst").value = $("#gst"+id).html();
        document.getElementById("fsc").value = $("#fsc"+id).html();
        document.getElementById("cod").value = $("#cod"+id).html();
        document.getElementById("handling").value = $("#handling"+id).html();
        document.getElementById("rate").value = $("#rate"+id).html();
        document.getElementById("rov").value = $("#rov"+id).html();
        document.getElementById("fm").value = $("#fm"+id).html();
        document.getElementById("abc").value = $("#abc"+id).html();
        document.getElementById("green").value = $("#green"+id).html();
        document.getElementById("docket").value = $("#docket"+id).html();
        document.getElementById("oda").value = $("#oda"+id).html();
         document.getElementById("service_id").value = $("#service_id"+id).html();
        document.getElementById("with").value = 'Ship With '+$("#with"+id).html();
    }
   
    function partner(){
        var sh=0;
        var total = document.getElementById("total").value;
        var coupan = document.getElementById("coupan").value;
        var panel =$('input[name="panel"]:checked').val();
        var slab = document.getElementById("slab").value;
        var invoice = Math.round($("#invoice").val());
        var cod_amount =  Math.round($("#cod_amount").val());
        if ($("input[name=panel]").is(":checked")) {  $('#error_ship').text('');sh=1;}
        else {  $('#error_ship').text('Select Any Logistic Partner!'); }
        
        if(slab=='B2B' && cod_amount>invoice){ $('#success1').modal('show');  }
        else{
            if(sh===1) { 
               $.ajax({  
                     type: "GET", 
                     url: '<?= site_url('shipment/customer') ?>',
                     data: {panel:panel},
                      beforeSend: function() {
                        $('#loader').css('display', 'block');
                        $('#with').prop('disabled',true);
                      }, 
                     success:function(data,status,xhr){ 
                         refreshShipmentCsrf(xhr);
                         $('#loader').css('display', 'none');
                         $('#sinfo').css('display', 'none');
                         $('#customer').css('display', 'block');
                         $('#shipping-partner').css('display', 'none');
                         document.getElementById("customer").innerHTML= data;
                         $('#new_chq').html('0');
                         if (fetchedEwayData) {
                             populateEwayCustomerFields(fetchedEwayData);
                         }
                     },
                     error:function(xhr){
                         $('#error_ship').text(xhr.status===409?'Search shipping partners again.':'Unable to open order details. Please try again.');
                     },
                     complete:function(){
                         $('#loader').hide();
                         $('#with').prop('disabled',false);
                     }
                });  
            }
        }    
    }
    
    function addbutton(){
       var i = parseInt($('#new_chq').html())+1;
       $('#pay-invoice').append('<div class="row" id="row'+i+'"><div class="col-lg-3"><div class="form-group"><input  name="ewaybill[]" type="text" placeholder="ewaybill" class="form-control" id="ewaybill'+i+'" onkeyup="checkInput(this);getSubtotal('+i+');getEway('+i+')" minlength="12" maxlength="12"><span id="eerror'+i+'" class="red"></span> </div></div><div class="col-lg-3"><div class="form-group"><input  name="n_value[]" id="n_value'+i+'"  onkeyup="checkInput(this);getSubtotal('+i+')" type="text" placeholder="Amount" class="amt form-control" required="required"></div></div><div class="col-lg-3"><div class="form-group"><input type="text" name="inv[]" id="inv'+i+'" placeholder="Invoice No." class="form-control" required="required"></div></div><div class="col-lg-2"><div class="form-group"><button class="btn btn-light btn_remove" id="'+i+'" ><i class="fa fa-remove"></i></button></div></div></div>');
       $('#new_chq').html(i);
    }
    
    $(document).on('click', '.btn_remove', function(){
       var button_id = $(this).attr("id");
       $('#row'+button_id+'').remove();               
    });
 
    function getSubtotal(num){  
        var amt = document.getElementById("n_value"+num).value;
        var eway = document.getElementById("ewaybill"+num).value;
        if(amt>=50000 && eway===''){document.getElementById("eerror"+num).innerHTML = "E-Waybill no. is  Mandatory ";} 
        else if(amt>=50000 && eway.length!==12){document.getElementById("eerror"+num).innerHTML = "Invalid E-Waybill No.";} 
        else{document.getElementById("eerror"+num).innerHTML = "";}
        
        var b = document.getElementById("n_value0").value;
        var b1 = document.getElementById("inv0").value;
        if(b!=="" && b1!==""){$('#add').css('opacity', '1');} else{$('#add').css('opacity', '0');}
        
        var sum = 0;
        $(".amt").each(function(){ sum += +$(this).val(); });	
        var invoice = Number(document.getElementById("invoice").value);
        if(sum>invoice){document.getElementById("nerror0").innerHTML = " Amount is not equal to Total Invoice Amount.";}
        else{document.getElementById("nerror0").innerHTML = "";}
    }
    
    function getEway(num){  
        var amt = document.getElementById("n_value"+num).value;
        var eway = document.getElementById("ewaybill"+num).value;
        if(eway.length!==12){document.getElementById("eerror"+num).innerHTML = "Invalid E-Waybill No.";} 
        else if(amt>=50000 && eway===''){document.getElementById("eerror"+num).innerHTML = "E-Waybill no. is  Mandatory ";} 
        else if(amt>=50000 && eway.length!==12){document.getElementById("eerror"+num).innerHTML = "Invalid E-Waybill No.";} 
        else{document.getElementById("eerror"+num).innerHTML = "";
        var panel =$('input[name="panel"]:checked').val();
        if(panel==='TruxCargo'){
             $.ajax({
                type: "POST",
                url: '<?= site_url('secure/getEwaybill') ?>',
                data: {[csrfName]: csrfHash,eway:eway},
                dataType: 'json',
                success:function(data) {
                    if(data['fgst']!==""){
                       $('#seller_gst_tin').val(data['fgst']); 
                       $('#consignee_gst_tin').val(data['tgst']); 
                        $('#n_value0').val(data['inv']); 
                       $('#inv0').val(data['docno']); 
                       
                       var pincode2 = $("#pincode2").val();
                       var pin2 = data['tpin'];
                       var valid = data['valid'];
                       if(pincode2!=pin2){
                           document.getElementById("eerror"+num).innerHTML = "Destination pincode and Ewaybill To pincode is not match";
                           $("#mainor").attr('disabled','disabled');   
                       }
                       else{document.getElementById("eerror"+num).innerHTML = "";  $("#mainor").removeAttr('disabled');}
                    }
                    else if(data['num']!==""){
                        document.getElementById("eerror"+num).innerHTML = "This Ewaybill is already assign to another docket";
                        $("#mainor").attr('disabled','disabled');  
                    }
                 }
           }); 
         }
         else { $("#mainor").removeAttr('disabled');}
        }
        if(amt<50000 && eway===''){document.getElementById("eerror"+num).innerHTML = " ";  $("#mainor").removeAttr('disabled');} 
        
        var b = document.getElementById("n_value0").value;
        var b1 = document.getElementById("inv0").value;
        if(b!=="" && b1!==""){$('#add').css('opacity', '1');} else{$('#add').css('opacity', '0');}
        
        var sum = 0;
        $(".amt").each(function(){ sum += +$(this).val(); });	
        var invoice = Number(document.getElementById("invoice").value);
        if(sum>invoice){document.getElementById("nerror0").innerHTML = " Amount is not equal toTotal Invoice Amount";}
        else{document.getElementById("nerror0").innerHTML = "";}
    }
 
    function searchAddress(){
        var search = $('#search').val();
        var search1 = $('#search1').val();
        if(search!==""){
           $.ajax({
               url:"<?= site_url('shipment/search_address') ?>",   
               method:"GET",  
               data:{search:search, pincode:search1}, 
               beforeSend: function() { $('#loader').css('display', 'block');}, 
               success:function(data){ 
                  $('#loader').css('display', 'none');
                  document.getElementById("store_result").innerHTML= data;                         
                  }  
           });            
        }
    }  
   
    function add(id){
        $(".courier").css("border", "0px solid #4CAF50");
        $("#add"+id).css("border", "2px solid #4CAF50");
        document.getElementById("company").value = $("#c"+id).html();
        document.getElementById("name").value = $("#n"+id).html();
        document.getElementById("phone").value = $("#p"+id).html();
        document.getElementById("city").value = $("#ct"+id).html();
        document.getElementById("address").value = $("#a"+id).html();
     }
 </script>
 
 <!--------------- Gati Warehouse ------------>
 <script type="text/javascript" language="javascript">
    $(document).ready(function(){  
        var invalidChars = /[&\%#;]/;
        $('#upload_form1').on('submit', function(e){ 
            e.preventDefault();  
            var gstinformat = new RegExp('^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$');
            var r1=r2=r3=r4=r8=r9=0;
            if(document.myForm1.nickname1.value == "") { document.getElementById("rror1").innerHTML= "Please Enter Pickup Point In Numeric!";} 
            else if(document.myForm1.nickname1.value.length<5 ){ document.getElementById("rror1").innerHTML= "Please Enter atleast 6 Digit Number !"; } 
            else if(document.myForm1.nickname1.value !== "" && document.myForm1.nickname1.value.length>4) {
              $.ajax({
                url:"<?= site_url('warehouse/vendor_check') ?>",   
                method:"POST",  
                async: false,
                data:{[csrfName]: csrfHash,nickname:$("#nickname1").val() },    
                success:function(data){  
                    if(data==='1'){ r1=1; document.getElementById("rror1").innerHTML= ""; }
                    else { document.getElementById("rror1").innerHTML= "This Code is already exist. Use unique code";  }
                }  
              });
            }
            else { r1=1; document.getElementById("rror1").innerHTML= "";}
                
            if(document.myForm1.name1.value == "" ){ document.getElementById("rror2").innerHTML= "Empty Contact Name !"; } 
            else if(invalidChars.test($('#name1').val())) {document.getElementById("rror2").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed in name."; }
            else { r2=1; document.getElementById("rror2").innerHTML= "";}
              
                if(document.myForm1.phone1.value == "" ){ document.getElementById("rror3").innerHTML= "Empty Contact Number !";  } 
                else if(document.myForm1.phone1.value.length!= 10 ){ document.getElementById("rror3").innerHTML= "Please Enter 10 Digit Conatct Number !"; } 
                else { r3=1; document.getElementById("rror3").innerHTML= "";}
          
                if(document.myForm1.address1.value == "" ){ document.getElementById("rror4").innerHTML= "Empty Address !"; } 
                else if(invalidChars.test($('#address1').val())) {document.getElementById("rror4").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed in address."; }
                else { r4=1; document.getElementById("rror4").innerHTML= "";}
              
                 
                if(document.myForm1.email1.value == "" ){ document.getElementById("rror7").innerHTML= "Empty Email Id !"; } 
                else { r8=1; document.getElementById("rror7").innerHTML= "";}
                
                if(document.myForm1.gst1.value == "" ){ document.getElementById("rror8").innerHTML= "Empty GST NO !"; } 
                else  if(document.myForm1.gst1.value!=="" && !gstinformat.test(document.myForm1.gst1.value) ) { r9=0; document.getElementById("rror8").innerHTML= "Invalid GST No!";} 
                else { r9=1; document.getElementById("rror8").innerHTML= "";}
         
                if(r1===1 && r2===1 && r3===1 && r4===1 && r8===1  && r9===1){  
                    $.ajax({  
                        url:"<?= site_url('warehouse/gati_house') ?>",   
                        method:"POST",  
                        data:new FormData(this),  
                        contentType: false,  
                        cache: false,  
                        processData:false,  
                        beforeSend: function() {
                           $('#loader').css('display', 'block');
                        }, 
                        success:function(data){ 
                           $('#gati').modal('hide');
                           $('#loader').css('display', 'none');                            
                           if(data>0){
                               document.getElementById("pickup").innerHTML= "<option value='"+data+"'>"+document.myForm1.address1.value+"</option>";
                               $('#gbutton').css('display', 'none');
                               document.getElementById("perror").innerHTML= '<font style="color:green">Successfully Add Warehouse In Gati</font>';
                           }
                           else {document.getElementById("perror").innerHTML= 'Failed To Add Warehouse In Gati';}
                        }  
                    });  
                }  
             }); 
        }); 
    
        function clearfilter() {
            var dropDown = document.getElementById("fmode");
            dropDown.selectedIndex = 0;             
            var dropDown1 = document.getElementById("fpartner");
            dropDown1.selectedIndex = 0;             
            // var dropDown2 = document.getElementById("frating");
            // dropDown2.selectedIndex = 0;
             // Apply the filter
            var items = document.querySelectorAll("#shipping-partner .rates_shipment");
            var item, show;
            for(i = 0; i < items.length; i++) {
                item = items[i];
                show = true;
                item.classList.add("fshow");                 
            }
        }
        function filtermode() {
            var i, j;
            var operation ='intersection';
            var categories = [];  
            var mode = document.getElementById("fmode").value;
            if(mode.length>0){ categories.push(mode);}  
            
            var ship = document.getElementById("fpartner").value;
            if(ship !== ''){  categories.push(ship);} 
            
            // var rate = document.getElementById("frating").value;
            // if(rate !== ''){  categories.push(rate);} 
            // Apply the filter
            var items = document.querySelectorAll("#shipping-partner .rates_shipment");
            var item, show;
            for(i = 0; i < items.length; i++) {
                item = items[i];
                if(categories.length == 0) { show = true; }
                else if(operation == "union") {
                    show = false;
                    for(j = 0; j < categories.length; j++) {
                        if(item.classList.contains(categories[j])) {
                            show = true;
                            break;
                        }
                    }
                }
                else {
                    show = true;
                    for(j = 0; j < categories.length; j++) {
                        if(!item.classList.contains(categories[j])) {
                            show = false;
                            break;
                        }
                    }
                }
                if(show) {item.classList.add("fshow");}
                else {
                    item.classList.remove("fshow");
                    var selected = item.querySelector('input[name="panel"]:checked');
                    if (selected) {
                        selected.checked = false;
                        $('#with').val('Ship With');
                        $('#service_id').val('');
                    }
                }
            }
        }
    function draft(){
        var pincode1 = $("#pincode1").val();
        var pincode2 = $("#pincode2").val();
        var count = $('input[name="count[]"]').map(function(){return this.value;  }).get();
        var width = $('input[name="width[]"]').map(function(){ return this.value;  }).get();            
        var height = $('input[name="height[]"]').map(function(){  return this.value; }).get();
        var length = $('input[name="length[]"]').map(function(){ return this.value;  }).get();
        var weight = $('input[name="weight[]"]').map(function(){ return this.value;  }).get();
        //var weight = $("#weight").val();
        var invoice = $("#invoice").val();
        var cod_amount = $("#cod_amount").val();
        var profit = $("#profit").val();
        var mode = $("#mode").val();  
        var insurance = $('input[name=insurance]:checked').val();  
        var pickup = $("#pickup").val();  
        var description = $('#description').val();
        var order_id = $('#order_id0').val();
        var ewaybill = $('#ewaybill0').val();      
        var seller_gst_tin = $('#seller_gst_tin').val();        
        var inv = hsn = consignee_gst_tin = n_value = seller_add = seller_name = '';
        var slab = $('#slab').val();
        if(slab==='B2B'){            
             inv = $('input[name="inv[]"]').map(function(){ return this.value;  }).get();
             n_value =  $('input[name="n_value[]"]').map(function(){ return this.value;  }).get();
             hsn = $('#hsn').val(); 
            consignee_gst_tin = $('#consignee_gst_tin').val();
        }
        else {
             hsn = $('#hsn_code').val(); 
             inv = $('#inv0').val(); 
             n_value = invoice;
             seller_add = $('#seller_add').val();
             seller_name = $('#seller_name').val(); 
        }
        var company = $("#company").val();
        var name = $("#name").val();
        var phone = $("#phone").val();
        var email = $("#email").val();
        var address = $("#address").val();
        var city = $("#city").val();
        var state = $("#state").val();
        $.ajax({  
            url:"<?= site_url('shipment/draft') ?>",   
            method:"POST",  
            async: false,
            data: {[csrfName]: csrfHash,pincode1:pincode1,pincode2:pincode2,weight:weight,invoice:invoice,width:width,height:height,length:length,mode:mode,cod_amount:cod_amount,count:count,insurance:insurance,profit:profit,pickup:pickup,description:description,order_id:order_id,ewaybill:ewaybill,seller_gst_tin:seller_gst_tin,slab:slab,inv:inv,n_value:n_value,hsn:hsn,consignee_gst_tin:consignee_gst_tin,seller_add:seller_add,seller_name:seller_name,company:company,name:name,phone:phone,email:email,city:city,state:state,address:address},
            beforeSend: function() { $('#loader').css('display', 'block'); }, 
            success:function(data){ 
              $('#loader').css('display', 'none');
              $('#success').modal('show');
              document.getElementById("success-body").innerHTML= data;
            }  
        });  
    }
    </script> 

<script>
function setShipmentCsrf(token){
    if(token){
        csrfHash=token;
        $('input[type="hidden"]').filter(function(){return this.name===csrfName;}).val(token);
    }
}
function refreshShipmentCsrf(xhr){
    setShipmentCsrf(xhr.getResponseHeader('X-CSRF-Token'));
}
function shipmentPost(options){
    if (options.beforeSend) options.beforeSend();
    $.ajax({
        url: '<?= site_url('shipment/csrf') ?>',
        method: 'GET',
        cache: false,
        dataType: 'json'
    }).done(function(token){
        csrfName=token.name;
        setShipmentCsrf(token.hash);
        if(options.data instanceof FormData){
            options.data.set(csrfName,csrfHash);
        } else {
            options.data=options.data||{};
            options.data[csrfName]=csrfHash;
        }
        var originalComplete=options.complete;
        options.beforeSend=null;
        options.complete=function(xhr,status){
            refreshShipmentCsrf(xhr);
            if(originalComplete) originalComplete(xhr,status);
        };
        $.ajax(options);
    }).fail(function(xhr){
        if(options.error) options.error(xhr);
        if(options.complete) options.complete(xhr);
        $('#loader').hide();
    });
}
$(document).ajaxComplete(function(event,xhr,settings){
    if (String(settings.type).toUpperCase() !== 'POST') return;
    refreshShipmentCsrf(xhr);
    $('#loader').hide();
});
</script>
