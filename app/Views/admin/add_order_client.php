<style>#partner{ display: none} .card h4{color: #0076cb} .customer-booking .card{border:1px solid #8750e8;margin-bottom:2rem} .customer-booking .form-group{margin-bottom:1rem} .customer-booking .card-header{background:transparent} .customer-booking .text-right{text-align:right} .customer-booking .radio-item{display:inline-block;margin-right:2rem} .customer-booking .red{color:#c62828}</style>
<div class="<?= !empty($customerBooking) ? 'content-inner container-fluid customer-booking' : 'master-page' ?> clearfix">
   <div class="col-md-12 graphs">
      <div class="xs">
        <h3 class="pull-left">Add B2B Order</h3>        
        <div class="clearfix"></div>
        
        <div class="clearfix"></div>
  	<div class="well1 white mt-3">
          <form autocomplete="off" id="ship_form" name="shipForm" method="post" enctype="multipart/form-data">
            <input type="hidden" name="<?= csrf_token();?>" value="<?= csrf_hash();?>" />
            
            <div class="content">
              <div class="animated fadeIn">
                 <div class="row">
                   <div class="col-lg-5">
                       <div class="card">
                           <div class="card-header"> <strong class="card-title">Customer Details</strong></div>
                              <div class="card-body">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                         <select class="form-control" name="client_id" id="customer_id" required>
                                            <option value="">Select Client</option>
                                            <?php foreach($customer_list as $cus_details){ ?>
                                                <option value="<?php echo  $cus_details->id; ?>" <?= !empty($customerBooking)?'selected':'' ?>>
                                                    <?= esc($cus_details->first.' '.$cus_details->last.' - '.$cus_details->code) ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <select class="form-control" name="service_id" id="service_id" required>
                                            <option value="">Select Service</option>
                                            <?php foreach ($service as $item):
                                                $names=[];
                                                foreach (explode(',',(string)$item->vendor) as $vendorId) {
                                                    if (isset($vendors[(int)$vendorId])) $names[]=$vendors[(int)$vendorId];
                                                }
                                                $dtdc=stripos(implode(' ',$names),'DTDC')!==false;
                                            ?>
                                                <option value="<?= (int)$item->id ?>" data-dtdc="<?= $dtdc?'1':'0' ?>"><?= esc($item->name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group" id="dtdc-product-field" style="display:none">
                                        <label>DTDC Product Category</label>
                                        <select name="dtdc_commodity_id" id="dtdc_commodity_id" class="form-control">
                                            <option value="">Select Product</option>
                                            <?php foreach ($dtdc_products as $product): ?>
                                                <option value="<?= esc($product->commodity_id,'attr') ?>"><?= esc($product->product_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                     
			                    </div>
                                  <div class="col-lg-12">
                             <label class="control-label mb-1"> Appointment Base Delivery ?</label><br>
                             <div class="radio-item">
                                <input type="radio" name="abd"  id="abd1" value="Yes"/> 
                                <label for="abd1">Yes</label>
                             </div>
                             <div class="radio-item">
                                <input type="radio" name="abd" id="abd2" value="No"   checked="checked"/> 
                                <label for="abd2">No</label>
                             </div>
                          </div>
                              </div>
                       </div> 
                    <!------ Pickup ------>   
            <div class="card">
              <div class="card-header">
                  <strong class="card-title">Pickup Location</strong>
              </div>
               <div class="card-body">                 
                     <div class="card-body">
                         <div class="col-lg-12">     
                           <div class="form-group">
                                <select name="pickup" id="pickup" class="form-control" tabindex="1">
                                                      
                                </select>
                            <span id="perror" class="red"></span>
                        </div>
			        </div>	 
                      </div>                   
               </div>
            </div>  
              <!--- Shipment --->       
      <div class="card">
        <div class="card-header">
           <strong class="card-title">Shipment Details </strong>
        </div>
        <div class="card-body">
            <div class="row"> 
             <div class="col-lg-12">
                    <h4 class="text-right mb-3">Total no. of boxes:  <span id="box">0</span></h4>
                </div>    
            <div class="col-lg-7">
                <div class="form-group">
                    <label class="control-label mb-1">Product Description <span class="red">*</span></label>
                     <input name="description" id="description" placeholder="Product Description" class="form-control">
                <span id="derror" class="red"></span>
                </div>
            </div>
            <!-- <div class="col-lg-4">
                <div class="form-group">
                    <label class="control-label mb-1"> Weight(Kg) <span class="red">*</span></label>
                     <input name="weight" id="weight" placeholder="Weight" onkeyup="checkInput(this);" class="form-control">
                <span id="werror" class="red"></span>
                </div>
            </div> -->
            <div class="col-lg-1"></div>
          </div>  
                <hr>
           <div id="box-ship">
              <div class="row" id="row0">
                  <div class="col-lg-7">     
                    <div class="form-group">
                      <label class="control-label mb-1">Client Reference ID/ Order ID <span class="red">*</span></label>
                      <input  name="order_id[]" id="order_id0" type="text" placeholder="Client Reference ID/ Order ID " class="form-control" >
                      <span id="oerror" class="red"></span> 
                    </div>
                  </div>
                  <div class="col-lg-4">     
                    <div class="form-group">
                        <label class="control-label mb-1">Qty <span class="red">*</span></label>
                      <input  name="qty[]" id="qty0" type="text" placeholder="Qty"  class="qty form-control" onkeyup="checkInput(this);getBoxtotal(0)" >
                     <span id="qerror" class="red"></span> 
                    </div>
                  </div>
              </div>
           

<script>
$(document).ready(function(){
 var i=1;
 $('#add1').click(function(){
 i++;
 $('#box-ship').append('<div class="row" id="row'+i+'"><div class="col-lg-7"><div class="form-group"><input  name="order_id[]" type="text" placeholder="Client Reference ID/Order ID" class="form-control" id="order_id'+i+'" required="required"><span id="oerror'+i+'" class="red"></span> </div></div><div class="col-lg-4"><div class="form-group"><input  name="qty[]" id="qty'+i+'"  onkeyup="checkInput(this);getBoxtotal('+i+')" type="text" placeholder="qty" class="qty form-control" required="required"></div></div><div class="col-lg-1" style="padding:0"><div class="form-group"><button type="button" class="btn btn-default btn_remove1" style="padding:7px" id="'+i+'" ><i class="fa fa-minus"></i></button></div></div></div>');
	});
        $(document).on('click', '.btn_remove1', function(){
		var button_id = $(this).attr("id"); 
		$(this).closest('.row').remove();
                var sum = 0;
                $(".qty").each(function(){ sum += +$(this).val(); });	
         document.getElementById("box").innerHTML = sum;
	});
});
</script>  
          </div>
            <div class="text-center mt-2">
                <button  id="add1" type="button" class=" btn btn-danger btn-sm" style="opacity:0">+ Add More</button> 
           </div>  
            </div>
           
      </div>
                <!--- Dimension --->       
      <div class="card">
        <div class="card-header">
           <strong class="card-title">Dimensions(cm) </strong>
        </div>
        <div class="card-body">            
           <div id="dimension">
              <div class="row" id="row0">
                <div class="col-lg-2">     
                    <div class="form-group">
                      <label class="control-label mb-1">Weight.<span class="red">*</span></label>
                      <input  name="weight[]" id="weight0" type="text" placeholder="Weight" class="form-control" onkeyup="checkInput(this);getCounttotal(0)">
                      <span id="werror" class="red"></span> 
                    </div>
                  </div>
                  <div class="col-lg-2">     
                    <div class="form-group">
                      <label class="control-label mb-1">Qty <span class="red">*</span></label>
                      <input  name="count[]" id="count0" type="text" placeholder="Qty" class="count form-control" onkeyup="checkInput(this);getCounttotal(0)">
                      <span id="cerror" class="red"></span> 
                    </div>
                  </div>
                  <div class="col-lg-2">     
                    <div class="form-group">
                        <label class="control-label mb-1">Length <span class="red">*</span></label>
                      <input  name="length[]" id="length0" type="text" placeholder="Length"  class="form-control" onkeyup="checkInput(this);getCounttotal(0)">
                     <span id="lerror" class="red"></span> 
                    </div>
                  </div>
                  
                  <div class="col-lg-3">     
                    <div class="form-group">
                        <label class="control-label mb-1">Width <span class="red">*</span></label>
                      <input  name="width[]" id="width0" type="text" placeholder="Width"  class="form-control" onkeyup="checkInput(this);getCounttotal(0)">
                      <span id="wierror" class="red"></span>
                    </div>
                  </div>
                  <div class="col-lg-3">     
                    <div class="form-group">
                        <label class="control-label mb-1">Height <span class="red">*</span></label>
                      <input  name="height[]" id="height0" type="text" placeholder="Height"  class="form-control" onkeyup="checkInput(this);getCounttotal(0)">
                      <span id="herror" class="red"></span>
                    </div>
                  </div>
              </div>
           

<script>
$(document).ready(function(){
 var i=1;
 $('#add2').click(function(){
 i++;
 $('#dimension').append('<div class="row" id="row'+i+'"><div class="col-lg-2"><div class="form-group"><input name="weight[]" type="text" placeholder="Weight" class="form-control" id="weight'+i+'" required="required"><span id="wqerror'+i+'" class="red"></span> </div></div><div class="col-lg-2"><div class="form-group"><input onkeyup="checkInput(this);getCounttotal('+i+')"  name="count[]" type="text" placeholder="Qty" class="count form-control" id="count'+i+'" required="required"><span id="cqerror'+i+'" class="red"></span> </div></div><div class="col-lg-2"><div class="form-group"><input  name="length[]" id="length'+i+'"  onkeyup="checkInput(this);" type="text" placeholder="Length" class=" form-control" required="required"></div></div><div class="col-lg-3"><div class="form-group"><input  name="width[]" id="width'+i+'"  onkeyup="checkInput(this);" type="text" placeholder="Width" class=" form-control" required="required"></div></div><div class="col-lg-2"><div class="form-group"><input  name="height[]" id="height'+i+'"  onkeyup="checkInput(this);" type="text" placeholder="Height" class=" form-control" required="required"></div></div><div class="col-lg-1" style="padding:0"><div class="form-group"><button type="button" class="btn btn-default btn_remove2" style="padding:7px" id="'+i+'" ><i class="fa fa-minus"></i></button></div></div></div>');
	});
        $(document).on('click', '.btn_remove2', function(){
		var button_id = $(this).attr("id"); 
		$(this).closest('.row').remove();
                var sum = 0;
                $(".qty").each(function(){ sum += +$(this).val(); });	
         document.getElementById("box").innerHTML = sum;
	});
});
</script>  
          </div>
            <div id="counterror"></div>
            <div class="text-center mt-2">
               <button  id="add2" type="button" class=" btn btn-danger btn-sm" style="opacity:0">+ Add More</button> 
           </div>  
            </div>
      </div> 
          </div> 
          
     <div class="col-lg-7">
               <!------  Invoice     ---->
               <div class="card">
        <div class="card-header">
           <strong class="card-title">Invoice Details</strong>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-3">  <label class="control-label mb-1">Apply Insurance ?</label></div>
                <div class="col-lg-2">
                     <div class="radio-item">
                        <input type="radio" name="insurance"  id="insurance1" value="Yes"/> 
                        <label for="insurance1">Yes</label>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="radio-item">
                        <input type="radio" name="insurance" id="insurance2" value="No"   checked="checked"/> 
                        <label for="insurance2">No</label>
                    </div>
                 </div>  
                <div class="col-lg-12">
                    <h4 class="text-right mb-3">Total invoice amount: <i class="fa fa-inr"></i> <span id="total">0</span></h4>
                </div>
            <div class="col-lg-6">
                 <div class="form-group">
                     <label class="control-label mb-1">Amount collection</label>
                            <select name="d_mode" id="d_mode"  class="form-control" >
                                <option value="Prepaid">Prepaid</option> 
                                <option value="COD">COD</option>
                                <option value="DIA">DIA</option>
                                <option value="TDD">TDD</option>
                                <option value="CRITICAL">Critical</option>
                                <option value="NFO">NFO</option>
                                <option value="TOPAY">TOPAY</option>
                                <option value="DOD">DOD</option>
                            </select>
                     <span id="merror" class="red"></span>
                            </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                      <label class="control-label mb-1"> &nbsp;</label>
                      <input name="amount" id="amount" placeholder="Amount To Collect" onkeyup="checkInput(this)" class="form-control" readonly="readonly">
                <span id="aerror" class="red"></span>
                </div>
            </div>
                <div class="col-lg-6" id="profit" style="display: none;">
                    <div class="form-group">
                      <label class="control-label mb-1"> Profit Amount</label>
                      <input name="profit"  placeholder="Profit Amount" onkeyup="checkInput(this)" class="form-control">
                 </div>
                </div>
            </div>
            <hr>
           <div id="pay-invoice">
              <div class="row" id="row0">
                  <div class="col-lg-4">     
                    <div class="form-group">
                      <label class="control-label mb-1">Ewaybill</label>
                      <input  name="ewaybill[]" id="ewaybill0" type="text" placeholder="ewaybill" class="form-control" >
                      <span id="eerror0" class="red"></span> 
                    </div>
                  </div>
                  <div class="col-lg-3">     
                    <div class="form-group">
                        <label class="control-label mb-1">Amount <span class="red">*</span></label>
                      <input  name="n_value[]" id="n_value0" type="text" placeholder="Amount"  class="amt form-control" onkeyup="checkInput(this);getSubtotal(0)">
                    <span id="nerror0" class="red"></span> 
                    </div>
                  </div>
                  <div class="col-lg-3">     
                    <div class="form-group">
                      <label class="control-label mb-1">Invoice No. <span class="red">*</span></label>
                      <div class="input-group">
                             <input type="text" id="inv0" name="inv[]" placeholder="Invoice No." class="form-control" onkeyup="getSubtotal(0)">
                      <span id="ierror0" class="red"></span>    
                      </div>
                     </div>
                  </div>
              </div>
           

<script>
$(document).ready(function(){
 var i=1;
 $('#add').click(function(){
 i++;
 $('#pay-invoice').append('<div class="row" id="row'+i+'"><div class="col-lg-4"><div class="form-group"><input  name="ewaybill[]" type="text" placeholder="ewaybill" class="form-control" id="ewaybill'+i+'"><span id="eerror'+i+'" class="red"></span> </div></div><div class="col-lg-3"><div class="form-group"><input  name="n_value[]" id="n_value'+i+'"  onkeyup="checkInput(this);getSubtotal('+i+')" type="text" placeholder="Amount" class="amt form-control" required="required"></div></div><div class="col-lg-3"><div class="form-group"><input type="text" name="inv[]" id="inv'+i+'" placeholder="Invoice No." class="form-control" required="required"></div></div><div class="col-lg-2"><div class="form-group"><button type="button" class="btn btn-default btn_remove" id="'+i+'" ><i class="fa fa-minus"></i></button></div></div></div>');
	});
        $(document).on('click', '.btn_remove', function(){
		var button_id = $(this).attr("id"); 
		$(this).closest('.row').remove();
                var sum = 0;
                $(".amt").each(function(){ sum += +$(this).val(); });	
         document.getElementById("total").innerHTML = sum;
	});
});
</script>  
          </div>
            <div class="text-center mt-2">
               <button  id="add" type="button" class=" btn btn-danger btn-sm " style="opacity:0">+ Add More</button> 
           </div>
      </div>
   </div>  
      <!--- GST --->       
      <div class="card">
        <div class="card-header">
           <strong class="card-title">GST Details</strong>
        </div>
        <div class="card-body">
            <div class="row"> 
            <div class="col-lg-6">
                <div class="form-group">
                    <label class="control-label mb-1">Shipper GSTIN </label>
                     <input name="seller_gst_tin" id="seller_gst_tin" placeholder="Shipper GSTIN" class="form-control">
                <span id="serror" class="red"></span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label class="control-label mb-1">Consignee GSTIN </label>
                     <input name="consignee_gst_tin" id="consignee_gst_tin" placeholder="Consignee GSTIN" class="form-control">
                <span id="gerror" class="red"></span>
                </div>
            </div>
                
            </div>
           
      </div>
   </div> 
       <!--- Sent to --->       
      <div class="card">
        <div class="card-header">
           <strong class="card-title">Sent To</strong>
        </div>
        <div class="card-body">
            <div class="row"> 
            <div class="col-lg-3">
                <div class="form-group">
                    <select name="code" id="code" class="form-control">
                        <option value="Pincode">Pincode</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="form-group">
                    <p class="input-group">
                      <input type="text" class="form-control" id="search" name="search" placeholder="Enter Pincode">
                     <span class="input-group-btn">
                         <button type="button" class="addon" onclick="searchAddressClient()">
                           <em class="fa fa-search"></em>
                        </button>
                     </span>
                  </p>
                </div>
            </div>
                <div class="col-lg-4">
                    <!-- <button data-toggle="modal" class="btn btn-danger" data-target="#address" >+ Add New Address</button> -->
                    <button type="button" id="openAddressModal" class="btn btn-danger"> + Add New Address </button>
                </div>  
                <hr>
                <div class="col-lg-12">
                    <span class="red text-center" id="adderror"></span>
                    <div id="store_result" style="max-height: 327px;overflow-y: scroll; overflow-x: hidden;">
                        <img src="<?= base_url('assets/images/store.png')?>" style="max-width:100%; display: block;margin: auto">
                        
                    </div>
                    <span class="red text-center" id="adderror1"></span>
                </div>
                <div class="col-lg-12">
                    <div class="form-group">
                     <span class='alert-danger mt-20' id='ferror'></span>
                      </div>
                                <div class="form-group">
                    <label>Invoice Document <span class="red">*</span></label>
                    <input type="file" name="inv_copy" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                </div>
<div class="form-group mt-4  text-center">
                         <input type="submit"  class="btn btn-primary" value="Add Order" />
		    </div>
                </div>    
            </div>
           
      </div>
   </div> 
           </div>
       </div>
    </div>
  </div>
</form>
<div class="clearfix"></div> 

    <div class="loader" id="loader"><img src="<?= base_url('assets/images/loading.gif');?>"></div>
       <!-- Modal - Success -->
    <div class="modal fade none-border" id="success"style="background: rgb(0 0 0 / 51%);">
        <div class="modal-dialog modal-lg" id="success-body"></div>
    </div>
    
    <!-- Modal - address -->
 <div class="modal fade none-border" id="address">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong>Add New Address</strong></h4>
                
            </div>
            <span id="client_select_error"></span>
                    <form autocomplete="off" id="upload_form" name = "myForm"  method="post">
                        <input type="hidden" value="" name="login_id" id="login_id_chk">
                        <input type="hidden" name="<?= csrf_token();?>" value="<?= csrf_hash();?>" />
                        <div class="modal-body">
                            <div class="row">
                                
                                <div class="col-lg-6">     
                                    <div class="form-group">
                                        <label class="control-label mb-1">Company <span class="red">*</span></label>
                                    <input  name="company" type="text" placeholder="Enter Company Name" class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-6">     
                                    <div class="form-group">
                                        <label class="control-label mb-1">Contact Name <span class="red">*</span></label>
                                    <input  name="name" type="text" placeholder="Enter Contact Name" class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-6">     
                                    <div class="form-group">
                                        <label class="control-label mb-1"> Phone Number<span class="red">*</span></label>
                                        <input  name="phone" type="text" onKeyUp="checkInput(this);" placeholder="Enter Phone Number" class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-6">     
                                    <div class="form-group">
                                        <label class="control-label mb-1">Address   <span class="red">*</span></label>
                                        <input  name="address" type="text" placeholder="Enter Address" class="form-control">
                                    </div>
                                </div>                    
                                <div class="col-lg-4">     
                                    <div class="form-group">
                                        <label class="control-label mb-1">Pincode <span class="red">*</span></label>
                                        <input  name="pincode" id="to" type="text" onKeyUp="checkInput(this);check()" placeholder="Enter Pincode" class="form-control" >
                                    <span class='alert-danger' id='pinerror'></span>
                                    </div>
                                </div>
                                <div class="col-lg-4">     
                                    <div class="form-group">
                                        <label class="control-label mb-1">City <span class="red">*</span></label>
                                        <input  name="city" id="city" type="text" placeholder="Enter City Name" class="form-control" >
                                    </div>
                                </div>
                                <div class="col-lg-4">     
                                    <div class="form-group">
                                        <label class="control-label mb-1">State <span class="red">*</span></label>
                                        <select class="form-control form-white" id="state" data-placeholder="Choose a State..." name="state">
                                            <option value="">Select A  State</option>
                                            <?php foreach ($state as $state){?>
                                            <option value="<?= esc($state->states);?>"><?= esc($state->states);?></option>
                                            <?php }?>
                                        </select>            
                                    </div>
                                </div>
                                
                                <div class="col-lg-12">     
                                    <div class="form-group">
                                <span class='alert-danger mt-10' id='error1'></span>
                                </div>
                                </div>
                            </div>    
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <input type="submit" id="submit" value="Add" class="btn btn-primary">
                        </div>
                    </form> 
            </div>
      </div>
 </div>
    
    <script>
     $('#d_mode').on('change', function () { 
         if (this.value === 'COD'){ $("#amount").removeAttr("readonly");} 
         else { 
              $("#amount").attr("readonly","readonly");
              document.getElementById("amount").value ='';
         }
         
     });
      
        
        function getSubtotal(num){  
         var amt = document.getElementById("n_value"+num).value;
         var eway = document.getElementById("ewaybill"+num).value;
        if(amt>50000 && eway===''){document.getElementById("eerror"+num).innerHTML = "E-Waybill no. is  Mandatory ";} 
        else{document.getElementById("eerror"+num).innerHTML = "";}
        
        var b = document.getElementById("n_value0").value;
        var b1 = document.getElementById("inv0").value;
         if(b!=="" && b1!==""){$('#add').css('opacity', '1');} else{$('#add').css('opacity', '0');}
        
         var sum = 0;
         $(".amt").each(function(){ sum += +$(this).val(); });	
         document.getElementById("total").innerHTML = sum;
     }
      function getBoxtotal(num){  
         var b = document.getElementById("qty0").value;
         if(b>0){$('#add1').css('opacity', '1');} else{$('#add1').css('opacity', '0');}
         var sum = 0;
         $(".qty").each(function(){ sum += +$(this).val(); });	
         document.getElementById("box").innerHTML = sum;
     }
     
     function getCounttotal(num){ 
        var wgt = document.getElementById("weight0").value; 
        var c = document.getElementById("count0").value;
        var l = document.getElementById("length0").value;
        var h = document.getElementById("height0").value;
        var w = document.getElementById("width0").value;
        var count = 0;
         $(".count").each(function(){ count += +$(this).val(); });
         var box = $( "#box" ).html();
         //alert(box);
        var left  = box - count;  
         if(wgt!=="" && c!=="" && l!=="" && h!=="" && w!=="" && count<box){
             $('#add2').css('opacity', '1');} else{$('#add2').css('opacity', '0');}
        
        if(count<box){document.getElementById("counterror").innerHTML = '<font color="blue">'+left+' package(s) left!</font>';}
        else if(count>box){document.getElementById("counterror").innerHTML = '<font color="red">'+left+' package(s) are exceed!</font>';}
        else{document.getElementById("counterror").innerHTML = '';}          
     }

    $(document).ready(function(){  
      $('#upload_form').on('submit', function(e){  
           e.preventDefault();    
           if( document.myForm.company.value == "" ) { document.getElementById("error1").innerHTML= "Please Enter Company Name!";  return false;  } 
          else if(document.myForm.name.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter Contact Name !"; return false;  } 
          else if(document.myForm.phone.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter Phone Number !"; return false;  } 
          else if(document.myForm.phone.value.length != 10 ){ document.getElementById("error1").innerHTML= "Please Enter 10 Digit Phone Number !"; return false;  } 
          else if(document.myForm.address.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter Address !"; return false;  } 
          else if(document.myForm.city.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter City !"; return false;  } 
          else if(document.myForm.state.value == "" ){ document.getElementById("error1").innerHTML= "Please Select State !"; return false;  } 
          else if(document.myForm.pincode.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter Pincode !"; return false;  } 
          else if(document.myForm.pincode.value.length != 6 ){ document.getElementById("error1").innerHTML= "Please Enter 6 Digit Pincode !"; return false;  } 
          else {document.getElementById("error1").innerHTML= "";
      
                $.ajax({  
                     url:"<?= site_url(($bookingPrefix??'admin/order').'/client_add_address') ?>",   
                     method:"POST",  
                     data:new FormData(this),  
                     contentType: false,  
                     cache: false,  
                     processData:false,  
                      beforeSend: function() {
                         $('#address').modal('hide');
                       $('#loader').css('display', 'block');
                      }, 
                     success:function(data){ 
                         $('#loader').css('display', 'none');
                         document.getElementById("store_result").innerHTML= data;
                     },
                     error:function(){
                         $('#error1').text('Unable to save address. Please try again.');
                         $('#address').modal('show');
                     }
                });  
           }  
      });  
 });  

    function searchAddressClient(){
      var code = $('#code').val();
      var search = $('#search').val();
      var login_id  = $('#customer_id option:selected').val();
        if(search===""){
          document.getElementById("adderror").innerHTML= "Plaese Enter "+code;
           return false;
      }
      else{
        $.ajax({  
                url:"<?= site_url(($bookingPrefix??'admin/order').'/client_search_address') ?>",   
                method:"POST",  
                data:{[csrfName]: csrfHash,code:code,search:search,login_id:login_id}, 
                beforeSend: function() {
                $('#loader').css('display', 'block');
                }, 
                success:function(data){ 
                $('#loader').css('display', 'none');
                    document.getElementById("store_result").innerHTML= data;                         
                }  
            });            
      }
    }    

  $(document).ready(function(){  
      $('#ship_form').on('submit', function(e){  
           e.preventDefault(); 
           var s=s1=s2=s3=s4=s5=s6=s7=s8=s9=s10=s11=s12=s13=s14=s15=s16=s17=0;
           var count = 0;
         $(".count").each(function(){ count += +$(this).val(); });
         var box = $( "#box" ).html();
         var left  = box - count;  
         
          var sgst = $('#seller_gst_tin').val();
          var cgst = $('#consignee_gst_tin').val();
          var gstinformat = new RegExp('^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$');
          
          var customer = document.getElementsByName('customer_id');
          var cValue = false;

        for(var i=0; i<customer.length;i++){
            if(customer[i].checked === true){
                cValue = true;    
            }
        }
            
           if(document.shipForm.pickup.value === "") { s=0; document.getElementById("perror").innerHTML= "Please Select Pickup Point!";} 
          else { s=1; document.getElementById("perror").innerHTML= " ";}
          
          if(document.shipForm.description.value === "") { s1=0; document.getElementById("derror").innerHTML= "Please Enter Product Description!";} 
          else { s1=1; document.getElementById("derror").innerHTML= " ";}

         if( document.getElementById("weight0").value === "" ) { s2=0; document.getElementById("werror").innerHTML= "Please Enter Weight!";} 
          else if( document.getElementById("count0").value<=0 ) { s2=0; document.getElementById("werror").innerHTML= "Please Enter Weight!";} 
          else { s2=1; document.getElementById("werror").innerHTML= " ";}
          
          if(document.getElementById("order_id0").value === "") { s3=0; document.getElementById("oerror").innerHTML= "Please Enter Order ID!";} 
          else { s3=1; document.getElementById("oerror").innerHTML= " ";}
          
          if(document.getElementById("qty0").value === "" ) { s4=0; document.getElementById("qerror").innerHTML= "Please Enter Qty!";} 
          else if( document.getElementById("qty0").value <=0 ) { s4=0; document.getElementById("qerror").innerHTML= "Please Enter Valid Qty!";} 
          else { s4=1; document.getElementById("qerror").innerHTML= " ";}
          
          if( document.getElementById("count0").value === "" ) { s5=0; document.getElementById("cerror").innerHTML= "Please Enter Qty!";} 
          else if( document.getElementById("count0").value<=0 ) { s5=0; document.getElementById("cerror").innerHTML= "Please Enter Valid Qty!";} 
          else { s5=1; document.getElementById("cerror").innerHTML= " ";}
          
          if( document.getElementById("length0").value === "" ) { s6=0; document.getElementById("lerror").innerHTML= "Please Enter Length!";} 
          else if( document.getElementById("length0").value <=0 ) { s6=0; document.getElementById("lerror").innerHTML= "Please Enter Valid Length!";} 
          else { s6=1; document.getElementById("lerror").innerHTML= " ";}
          
          if( document.getElementById("height0").value === "" ) { s7=0; document.getElementById("herror").innerHTML= "Please Enter Height!";} 
          else if( document.getElementById("height0").value <=0 ) { s7=0; document.getElementById("herror").innerHTML= "Please Enter Valid Height!";} 
          else { s7=1; document.getElementById("herror").innerHTML= " ";}
          
          if( document.getElementById("width0").value === "" ) { s8=0; document.getElementById("wierror").innerHTML= "Please Enter Width!";} 
          else if( document.getElementById("width0").value <=0 ) { s8=0; document.getElementById("wierror").innerHTML= "Please Enter Valid Width!";} 
          else { s8=1; document.getElementById("wierror").innerHTML= " ";} 
          
        if(count<box){s9=0; document.getElementById("counterror").innerHTML = '<font color="red">'+left+' package(s) left!</font>';}
        else if(count>box){ s9=0;document.getElementById("counterror").innerHTML = '<font color="red">'+left+' package(s) are exceed!</font>';}
        else{s9=1; document.getElementById("counterror").innerHTML = '';}  
        
        if(document.getElementById("d_mode").value === "COD" && document.getElementById("amount").value==="") { s10=0; document.getElementById("aerror").innerHTML= "Please Enter Amount!";} 
        else { s10=1; document.getElementById("aerror").innerHTML= " ";}
        
        if( document.getElementById("n_value0").value === "" ) { s11=0; document.getElementById("nerror0").innerHTML= "Please Enter Amount!";} 
        else if(document.getElementById("n_value0").value <=0 ) { s11=0; document.getElementById("nerror0").innerHTML= "Please Enter Valid Amount!";} 
         else if(document.getElementById("n_value0").value >50000 && document.getElementById("ewaybill0").value==="") { s11=0; document.getElementById("nerror0").innerHTML= "Please Enter Ewaybill Number!";} 
        else { s11=1; document.getElementById("nerror0").innerHTML= " "; document.getElementById("eerror0").innerHTML= " ";}
        
        if(document.getElementById("inv0").value === "" ) { s12=0; document.getElementById("ierror0").innerHTML= "Please Enter Invoice No!";} 
        else { s12=1; document.getElementById("ierror0").innerHTML= " "; }
        
        if(sgst!=="" && !gstinformat.test(sgst) ) { s13=0; document.getElementById("serror").innerHTML= "Please Enter Valid GST No!";} 
        else { s13=1; document.getElementById("serror").innerHTML= " ";} 
        
       if(cgst!=="" && !gstinformat.test(cgst) ) { s14=0; document.getElementById("gerror").innerHTML= "Please Enter Valid GST No!";} 
        else { s14=1; document.getElementById("gerror").innerHTML= " ";} 
       
       if(!cValue){ s15=0; document.getElementById("adderror1").innerHTML= "Please Select Consignee Address!";} 
        else { s15=1; document.getElementById("adderror1").innerHTML= " "; }
       
       if(s===1 && s1===1 && s2===1 && s3===1 && s4===1 && s5===1 && s6===1 && s7===1 && s8===1 && s9===1 && s10===1 && s11===1 && s12===1 && s13===1 && s14===1 && s15===1) {
               
               $.ajax({  
                     url:"<?= site_url(($bookingPrefix??'admin/order').'/client_save_order') ?>",   
                     method:"POST",  
                     data:new FormData(this),  
                     contentType: false,  
                     cache: false,  
                     processData:false,  
                      beforeSend: function() {
                        $('#loader').show();
                        $('#ship_form input[type=submit]').prop('disabled',true);
                      }, 
                     success:function(data){ 
                         $('#loader').css('display', 'none');
                         document.getElementById("success-body").innerHTML= data;
                         $('#success').modal('show');
                     }, error:function(){ alert('Unable to complete booking. Check shipment status before retrying.'); },
                     complete:function(){ $('#loader').hide(); $('#ship_form input[type=submit]').prop('disabled',false); }
                });  
        } 
        
      });  
 });  

    function check(){
      var pin = $("#to").val();
      if(pin.length!==6){
          document.getElementById("pinerror").innerHTML= "Invalid pincode !";
          $('#submit').css('opacity', '0');
          return false;
      }
      else{

         document.getElementById("pinerror").innerHTML= "";
          $.ajax({
                type: "POST",
                url: '<?= site_url(($bookingPrefix??'admin/order').'/add_order_state') ?>',
                data: {[csrfName]: csrfHash,pincode:pin},
                dataType: 'json',
                success:function(data) { 
                    $('#city').val(data.city);	
                    if(data.state!==""){
                       document.getElementById("state").innerHTML= '<option value="'+data.state+'">'+data.state+'</option>';
                    }
                },
                error:function() {  alert('fail');}
            });           
      }
    }
  $('[data-dismiss=modal]').on('click', function (e) {
    var $t = $(this),
        target = $t[0].href || $t.data("target") || $t.parents('.modal') || [];
    
  $(target)
    .find("input:not([type=hidden]),textarea,select")
       .val('')
       .end()
    .find("input[type=checkbox], input[type=radio]")
       .prop("checked", "")
       .end();
});

    $('#customer_id').change(function(){
        var cus_id = $(this).val();
        $('#store_result').empty();
        $('#login_id_chk').val(cus_id);
        if(cus_id != ''){
            $.ajax({
                url: '<?= site_url(($bookingPrefix??'admin/order').'/serach_pickup') ?>',
                type: "POST",
                data: {cus_id: cus_id,[csrfName]: csrfHash},
                success: function(data){
                    $('#pickup').html(data);
                }
            });
        } else {
            $('#pickup').html('<option value="" label="Pickup Point"></option>');
        }
    });

    $('#openAddressModal').click(function(){

        var selectedClient = $('#customer_id option:selected').val(); 

        if(!selectedClient){
            $('#address').modal('show');

            $('#upload_form').hide(); 
            if($('#clientError').length == 0){
                $('#client_select_error').prepend('<div id="clientError" class="alert alert-danger">Please select any client first!</div>');
            }

        } else {
    
            $('#address').modal('show');
            $('#clientError').remove(); 
            $('#upload_form').show();  
            $('#login_id_chk').val(selectedClient);
        }
});

</script>
   
<script>
$(function(){
    if ($.fn.select2) $('#customer_id, #pickup').select2({width:'100%'});
    <?php if(!empty($customerBooking)): ?>
    $(document).on('click', '.customer-booking [data-dismiss="modal"]', function(){
        $(this).closest('.modal').modal('hide');
    });
    $('#customer_id').trigger('change');
    <?php endif; ?>
    $(document).ajaxComplete(function(event,xhr){
        var token=xhr.getResponseHeader('X-CSRF-Token');
        if(token){
            csrfHash=token;
            $('input[type="hidden"]').filter(function(){return this.name===csrfName;}).val(token);
        }
        $('#loader').hide();
    });
});
</script>

<script>
$(function(){
    if($.fn.select2) $('#service_id').select2({width:'100%'});
    $('#service_id').on('change',function(){
        var dtdc=$(this).find(':selected').attr('data-dtdc')==='1';
        $('#dtdc-product-field').toggle(dtdc);
        $('#dtdc_commodity_id').prop('required',dtdc);
        if(!dtdc) $('#dtdc_commodity_id').val('');
    });
});
</script>
