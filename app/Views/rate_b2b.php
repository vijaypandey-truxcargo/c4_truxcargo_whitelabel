<style>
.accordion-button {
    background: #f0e7fa;
}
.accordion-item {
    margin-bottom: 1rem;
}
.accordion-body {
    background: #fff;
}
#displayValues{
position: relative;
}
#displayValues .d-length{
    position: absolute;
    right: 14%;
    font-size: 16px;
    top: -24px;
}
#displayValues .d-width{
    position: absolute;
    right: 3%;
    font-size: 16px;
    top: -27px;
}
#displayValues .d-height{
    position: absolute;
    right: 0%;
    font-size: 16px;
    top: -75px;
}
.form_flex {
    display: flex;
    gap: 12px;
    align-items: center;
}

.form_flex .form-group {
    flex: 1; /* 👈 sab equal width */
}

.form_flex .input-group {
    flex: 0 0 55px; /* delete button fixed size */
}

</style>
<div class="content-inner container-fluid" id="page_layout">
  <div class="row mt-5">
     <div class="col-md-12">
        <div class="col align-items-center mb-2">
            <h4 class="mb-4">Shipping Rate Calculator</h4>
        </div>
     </div>    
     
          <div class="col-lg-7">
            <div class="order_create">
                <form autocomplete="off" id="ship_form" name ="shipForm"  method="post" class="rate_form">
                    <input type="hidden" name="<?= csrf_token();?>" value="<?= csrf_hash();?>" />  
                     <input type="hidden" id="divisor" value="<?php echo $userData['divisor'] ?>">               
                    <div class="row"> 
                        <div class="col-lg-6">
                            <div class="form-group">
                               <label class="control-label mb-1">Origin Pincode <span class="red">*</span></label>
                               <input name="origin" id="origin" placeholder="Origin Pincode" onkeyup="checkInput(this);check1()"  class="form-control">
                               <span id="oerror" class="red"></span>
                            </div>
                        </div> 
                        <div class="col-lg-6">
                              <div class="form-group">
                                  <label class="control-label mb-1">Destination Pincode <span class="red">*</span></label>
                                  <input name="destination" id="destination" placeholder="Destination Pincode" onkeyup="checkInput(this);check()" class="form-control">
                                  <span id="perror" class="red"></span>
                              </div>
                          </div>   
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="control-label mb-1">Payment Mode <span class="red">*</span></label>
                                <select name="mode" id="mode"  class="form-control form-select">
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
                              <!-- <div class="form-group">
                                  <label class="control-label mb-1">Approx Weight(Kg) <span class="red">*</span></label>
                                  <input name="weight" id="weight" placeholder="Weight" onkeyup="checkInput(this);" class="form-control">
                                  <span id="aerror" class="red"></span>
                              </div> -->
                              <div class="form-group">
                                  <label class="control-label mb-1">Invoice Value<span class="red">*</span></label>
                                  <input name="invoice" id="invoice" placeholder="Invoice Value" onkeyup="checkInput(this);" class="form-control">
                                  <span id="ierror" class="red"></span>
                              </div>
                          </div>
                          <div class="col-lg-6" id="cod" style="display: none">
                              <div class="form-group">
                                  <label class="control-label mb-1">COD Amount <span class="red">*</span></label>
                                  <input name="cod_amount" id="cod_amount"  value="0" type="number" min="0" placeholder="COD Amount" onkeyup="checkInput(this);" class="form-control">
                                  <span id="aerror" class="red"></span>
                              </div>
                          </div> 
                          
                      </div>  
                      <div id="dimension" class="demission_area">
                          <h4 class="text-white">Dimensions in cms</h4> 
                          
                            <div class="form_flex mt-3" id="row0">
                                <div class="form-group w-100" >
                                    <label class="control-label mb-1">Actual Wt. <span class="red">*</span></label>
                                     <input  name="actual_weight[]" id="actual_weight0" type="text" placeholder="AW"  class="form-control area-dem" onkeyup="checkInput(this);getCounttotal(0);calculateVolumetric(0)">
                                    <span id="awerror" class="red"></span>
                                </div>                                
                                <div class="form-group w-100">   
                                     <label class="control-label mb-1">Qty <span class="red">*</span></label>
                                    <input  name="count[]" id="count0" type="text" placeholder="Qty" class="count form-control area-dem" onkeyup="checkInput(this);getCounttotal(0);calculateVolumetric(0)">
                                    <span id="cerror" class="red"></span>
                                </div>
                                <div class="form-group w-100">
                                     <label class="control-label mb-1">Length <span class="red">*</span></label>
                                     <input  name="length[]" id="length0" type="text" placeholder="L"  class="form-control area-dem" onkeyup="checkInput(this);getCounttotal(0);calculateVolumetric(0)">
                                    <span id="lerror" class="red"></span>                                    
                                </div>
                                <div class="form-group w-100">
                                     <label class="control-label mb-1">Height <span class="red">*</span></label>
                                     <input  name="height[]" id="height0" type="text" placeholder="H"  class="form-control area-dem" onkeyup="checkInput(this);getCounttotal(0);calculateVolumetric(0)">
                                    <span id="herror" class="red"></span>
                                </div>
                                <div class="form-group w-100">
                                    <label class="control-label mb-1">Width <span class="red">*</span></label>
                                     <input  name="width[]" id="width0" type="text" placeholder="W"  class="form-control area-dem" onkeyup="checkInput(this);getCounttotal(0);calculateVolumetric(0)">
                                    <span id="werror" class="red"></span>
                                </div>
                                 <div class="form-group w-100">
                                    <label class="control-label mb-1">Vol. Wgt.</label>
                                     <input  name="volumetric_weight[]" id="chargeable_weight0" type="text" placeholder="CW" class="form-control area-dem" readonly>
                                    <span id="cwerror" class="red"></span>
                                </div>
                                 
                            </div>
                           <div>
                               <div id="displayValues" class="p-1"></div>
                            </div>
                            <script>
                                $(document).ready(function(){
                                    var i=1;
                                //     $('#add2').click(function(){
                                //         i++;
                                //         $('#dimension').append('<div class="form_flex mt-1" id="row'+i+'"><div class="form-group w-100"><input  name="actual_weight[]" id="actual_weight'+i+'"  onkeyup="checkInput(this);" type="text" placeholder="AW" class=" form-control area-dem" required="required"></div><div class="form-group w-100"><input onkeyup="checkInput(this);getCounttotal('+i+')"  name="count[]" type="text" placeholder="Qty" class="count form-control area-dem" id="count'+i+'" required="required"><span id="cqerror'+i+'" class="red"></span> </div><div class="form-group w-100"><input  name="length[]" id="length'+i+'"  onkeyup="checkInput(this);" type="text" placeholder="L" class=" form-control area-dem" required="required"></div><div class="form-group w-100"><input  name="height[]" id="height'+i+'"  onkeyup="checkInput(this);" type="text" placeholder="H" class=" form-control area-dem" required="required"></div><div class="form-group w-100"><input  name="width[]" id="width'+i+'"  onkeyup="checkInput(this);" type="text" placeholder="W" class=" form-control area-dem" required="required"></div><div class="form_flex mt-1" id="row'+i+'"><div class="form-group w-100"><input  name="chargeable_weight[]" id="chargeable_weight'+i+'"  onkeyup="checkInput(this);" type="text" placeholder="AW" class=" form-control area-dem" required="required"></div><div class="input-group w-100"><button class="btn btn-light btn_remove2" style="padding:7px 12px; height:42px" id="'+i+'" ><i class="fa fa-remove"></i></button></div></div>');
                                // });
                                $('#add2').click(function(){
                                    i++;
                                    $('#dimension').append(
                                    '<div class="form_flex mt-1" id="row'+i+'">'

                                    + '<div class="form-group w-100">'
                                    + '<input name="actual_weight[]" id="actual_weight'+i+'" type="text" placeholder="AW" onkeyup="checkInput(this); calculateVolumetric('+i+')" class="form-control area-dem" required="required">'
                                    + '</div>'

                                    + '<div class="form-group w-100">'
                                    + '<input name="count[]" id="count'+i+'" type="text" placeholder="Qty" onkeyup="checkInput(this); calculateVolumetric('+i+')" class="form-control area-dem" required="required">'
                                    + '</div>'

                                    + '<div class="form-group w-100">'
                                    + '<input name="length[]" id="length'+i+'" type="text" placeholder="L" onkeyup="checkInput(this); calculateVolumetric('+i+')" class="form-control area-dem" required="required">'
                                    + '</div>'

                                    + '<div class="form-group w-100">'
                                    + '<input name="height[]" id="height'+i+'" type="text" placeholder="H" onkeyup="checkInput(this); calculateVolumetric('+i+')" class="form-control area-dem" required="required">'
                                    + '</div>'

                                    + '<div class="form-group w-100">'
                                    + '<input name="width[]" id="width'+i+'" type="text" placeholder="W" onkeyup="checkInput(this); calculateVolumetric('+i+')" class="form-control area-dem" required="required">'
                                    + '</div>'

                                    + '<div class="form-group w-100">'
                                    + '<input name="volumetric_weight[]" id="chargeable_weight'+i+'" onkeyup="checkInput(this); " type="text" placeholder="CW" class="form-control area-dem" readonly>'
                                    + '</div>'

                                    + '<div class="input-group w-100">'
                                    + '<button class="btn btn-light btn_remove2" style="padding:7px 12px; height:42px" id="'+i+'" ><i class="fa fa-remove"></i></button>'
                                    + '</div>'

                                    + '</div>'
                                    );
                                });
                                    $(document).on('click', '.btn_remove2', function(){
                                        var button_id = $(this).attr("id"); 
                                        $('#row'+button_id+'').remove();
                                    });
                                });
                            </script>  
                        </div>
                       <div class="text-center mt-2">
                            <button  id="add2" type="button" class=" btn btn-danger rounded-pill mb-4" style="display:none;margin:auto">+ Add More</button> 
                        </div> 
                     <hr>
                    <div class="row">
                        <div class="col-lg-6">
                             <label class="control-label mb-1 mt-2"> Insurance ?</label><br>
                             <div class="radio-item">
                                <input type="radio" name="insurance"  id="insurance1" value="Yes"/> 
                                <label for="insurance1">Yes</label>
                             </div>
                             <div class="radio-item">
                                <input type="radio" name="insurance" id="insurance2" value="No"   checked="checked"/> 
                                <label for="insurance2">No</label>
                             </div>
                          </div>
                         <div class="col-lg-6">
                              <input  name="selfdrop" type="hidden"  value="No" >
                             <label class="control-label mb-1 mt-2"> Appointment Base Delivery ?</label><br>
                             <div class="radio-item">
                                <input type="radio" name="abd"  id="abd1" value="Yes"/> 
                                <label for="abd1">Yes</label>
                             </div>
                             <div class="radio-item">
                                <input type="radio" name="abd" id="abd2" value="No"   checked="checked"/> 
                                <label for="abd2">No</label>
                             </div>
                          </div>
                        <div class="col-lg-12">
                            <div class="form_flex gap-2 mt-5 ">
                                <button type="submit"  class="btn btn-success btn-calculate w-100 ">Calculate</button>
                                <button type="reset"  class="btn btn-light w-100">Reset</button>
                            </div>
                        </div>
                    </div>  
                    </form>  
                   
            </div>                 
          </div>
          <div class="col-lg-5">
            <div class="shipping-rates mb-5" style="background: linear-gradient(155deg, #4656A4 76.9%, #7939D3 132.93%);border-radius: 35px;padding: 20px;">
                <div class="accordion" id="rate" style="display:flex; flex-direction:column">
                    <img src="<?= base_url('assets/images/courier_partner.png');?>" style="width: 100%;background: #fff;border-radius: 13px;">
                </div>
            </div>
          </div> 
     </div> 
  </div>  
<div class="clearfix"></div>     
    <script> 
        $(document).on('input', '.area-dem', function () {
            checkInput(this);
            var id = $(this).attr('id');  
            var index = id.match(/\d+/)[0];
            calculateVolumetric(index);
        });

        function getCounttotal(num){  
            var c = document.getElementById("count0").value;
            var l = document.getElementById("length0").value;
            var h = document.getElementById("height0").value;
            var w = document.getElementById("width0").value;
            var aw = document.getElementById("actual_weight0").value;
            if(c!=="" && l!=="" && h!=="" && w!=="" && aw!==""){
                $('#add2').css('display', 'block');
            }
            else{
                $('#add2').css('display', 'none');
            }             
        }

        var divisor = $('#divisor').val();
        function calculateVolumetric(index) {
            console.log(index);
            var l = parseFloat($('#length' + index).val()) || 0;
            var w = parseFloat($('#width' + index).val()) || 0;
            var h = parseFloat($('#height' + index).val()) || 0;
            var qty = parseFloat($('#count' + index).val()) || 0;
            var aw = parseFloat($('#actual_weight' + index).val()) || 0;

            if (l > 0 && w > 0 && h > 0 && qty > 0 && divisor > 0) {
                var volumetric = (l * w * h * qty) / divisor;
                // round off (optional)
                volumetric = volumetric.toFixed(2);

                $('#chargeable_weight' + index).val(volumetric);
            }
        }
        
        $(document).ready(function(){  

            $('#ship_form').on('submit', function(e){  
            e.preventDefault(); 
            var s1=s2=s4=s5=s6=s7=s8=s9=s10=0;
                
            if(document.shipForm.destination.value === "") { document.getElementById("perror").innerHTML= "Please Enter Destination Pincode!";} 
            else { s1=1; document.getElementById("perror").innerHTML= " ";}
            
            if(document.shipForm.origin.value === "") { document.getElementById("oerror").innerHTML= "Please Enter Origin Pincode!";} 
            else { s2=1; document.getElementById("oerror").innerHTML= " ";}
            
            if( document.getElementById("invoice").value === "" ) {document.getElementById("ierror").innerHTML= "Please Enter Invoice!";} 
            else if( document.getElementById("invoice").value<=0 ) { document.getElementById("ierror").innerHTML= "Please Enter Valid Invoice!";} 
            else { s9=1; document.getElementById("ierror").innerHTML= " ";}
            
            if( document.getElementById("count0").value === "" ) {document.getElementById("cerror").innerHTML= "Please Enter Qty!";} 
            else if( document.getElementById("count0").value<=0 ) { document.getElementById("cerror").innerHTML= "Please Enter Valid Qty!";} 
            else { s4=1; document.getElementById("cerror").innerHTML= " ";}
            
            if(document.getElementById("mode").value === " ") { s10=0; document.getElementById("Merror").innerHTML= "Please Select Payment Mode!";} 
            else { s5=1; document.getElementById("merror").innerHTML= " ";}
            
            if( document.getElementById("length0").value === "" ) { document.getElementById("lerror").innerHTML= "Please Enter Length!";} 
            else if( document.getElementById("length0").value <=0 ) {document.getElementById("lerror").innerHTML= "Please Enter Valid Length!";} 
            else { s6=1; document.getElementById("lerror").innerHTML= " ";}
            
            if( document.getElementById("height0").value === "" ) { document.getElementById("herror").innerHTML= "Please Enter Height!";} 
            else if( document.getElementById("height0").value <=0 ) { document.getElementById("herror").innerHTML= "Please Enter Valid Height!";} 
            else { s7=1; document.getElementById("herror").innerHTML= " ";}
            
            if( document.getElementById("width0").value === "" ) { document.getElementById("werror").innerHTML= "Please Enter Width!";} 
            else if( document.getElementById("width0").value <=0 ) {document.getElementById("werror").innerHTML= "Please Enter Valid Width!";} 
            else { s8=1; document.getElementById("werror").innerHTML= " ";} 

            if( document.getElementById("actual_weight0").value === "" ) { document.getElementById("awerror").innerHTML= "Please Enter Actual Weight!";} 
            else if( document.getElementById("actual_weight0").value <=0 ) {document.getElementById("awerror").innerHTML= "Please Enter Valid Width!";} 
            else { s10=1; document.getElementById("awerror").innerHTML= " ";}

        if(s1===1 && s2===1 && s4===1 && s5===1 && s6===1 && s7===1 && s8===1 &&  s9===1 && s10===1) {               
                $.ajax({  
                        url:"<?= site_url('ratecalculator/submit') ?>",   
                        method:"POST",  
                        data:new FormData(this),  
                        contentType: false,  
                        cache: false,  
                        processData:false,  
                        beforeSend: function() {
                            $('#loader').css('display', 'block');
                        }, 
                        success:function(data){ 
                            $('#loader').css('display', 'none');
                            $('.rate-container').css('opacity', '1');
                            document.getElementById("rate").innerHTML= data;
                        }  
                    });  
            } 
        });  
    });  

    function check(){
        var pin = $("#destination").val();
        if(pin.length!==6){document.getElementById("perror").innerHTML= "Invalid pincode !";}
        else{ document.getElementById("perror").innerHTML= "";  }
    }
    function check1(){
        var pin = $("#origin").val();
        if(pin.length!==6){document.getElementById("oerror").innerHTML= "Invalid pincode !";}
        else{ document.getElementById("oerror").innerHTML= "";  }
    }
    $('#mode').on('change', function () { 
        if (this.value === 'COD'){  $('#cod').css('display', 'block');} 
        else { $('#cod').css('display', 'none'); }
    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>

<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
