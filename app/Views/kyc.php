<style>
    h6{ line-height: 1.3}
    .bt{border-radius: 0 5px 5px 0 !important; padding: 7.8px 15px;text-transform: uppercase;}
    .in{border-radius: 5px 0px 0px 5px;height: 34px;}
</style>
<div class="content-inner container-fluid pb-0" id="page_layout">
       
             <div class="row logis mb-2">
               <div class="col-12 col-xl-8 col-sm-9">
                  <h3 class="font-weight-bold mt-2"><?= $page_title;?></h3>
               </div>  
                 
            </div>
         <div class="card">             
            <div class="card-body row invoice1">                
                <div class="col-lg-6">
                    <h4 class="mb-1 mt-4 mb-2"><b>Complete Your KYC to Start Shipping Seamlessly</b></h4>
                    <p>To identify you as a genuine seller, we need you to complete your KYC verification. You can complete your KYC verification either as an individual or as a company. Go ahead and submit any of the required documents and ID proofs to complete the verification process.</p>
                    
                   
                    <div class="row" id="step1" <?php if(!empty($user->aadhar)){ echo 'style="display:none"';}?>>
                        <div class="col-lg-12"> 
                            <h6 class="mt-4 bold">You need to enter your Aadhaar Number and click to<br> verify button</h6>
                        </div>                             
                        <div class="col-lg-10 d-flex">                           
                            <input type="text" id="aadhar" value="" maxlength="12" placeholder="Aadhaar Number" class="form-control in" onkeyup="checkInput(this);digit()" style="width: 70%">
                            <input type="button" class="btn btn-success btn-sm bt" value="Verify" onclick="aadhar()"> 
                        </div>                             
                        <div class="col-lg-10 d-flex">   
                           <span id="error" style='color:red'></span>
                        </div>                         
                    </div>
                    
                    <div class="row" id="otpg" style="display:none">
                        <div class="col-lg-12">
                            <h6 class="mt-4 bold">You need to enter your OTP received on your contact no and click to  verify button</h6>
                       </div>     
                        <div class="col-lg-10 d-flex">                           
                            <input type="text" id="otp" value="" maxlength="6" placeholder="OTP" class="form-control in" onkeyup="checkInput(this);" style="width: 70%">
                             <input type="button" class="btn btn-success btn-sm bt" value="Verify" onclick="otp()"> 
                            </div>                             
                        <div class="col-lg-10 d-flex">   
                            <span id="error1" style='color:red'></span>
                        </div>                         
                    </div>
                    
                    <div class="row" id="ainfo" style="display:none">
                        <div class="col-lg-12">
                            <h6 class="mt-4 bold green-title">Aadhar Verification is done and click on proceed to complete KYC</h6>
                       </div>     
                        <div class="col-lg-12">                           
                            <div id="adetails"></div>
                        </div> 
                        <div class="col-lg-12">
                            <input type="button" class="btn btn-primary btn-sd mt-4" value="Proceed" onclick="proceed()">   </div> 
                    </div>
                    
                    
                    <!------------- gst ------------------>
                    <div class="row mb-5" id="gst" <?php if(!empty($user->aadhar)){ echo 'style="display:flex"';} else { echo 'style="display:none"';}?>>
                        <div class="col-lg-12">
                            <h6 class="mt-4 bold">Do you have GSTIN ?</h6>
                            <input type="radio" name="tick" value="Yes"> Yes &nbsp;
                            <input type="radio" name="tick" value="No">  No
                       </div> 
                    </div>
                    
                    <div class="row mb-5" id="gst_info" style="display: none">
                        <div class="col-lg-12"> 
                            <h6 class="mt-4 bold">You need to enter your GSTIN and click to<br> verify button</h6>
                        </div>                             
                        <div class="col-lg-10 d-flex">                           
                            <input type="text" id="gstno" value="" maxlength="16" placeholder="GSTIN" class="form-control in" oninput="this.value = this.value.toUpperCase()" style="width: 70%">
                             <input type="button" class="btn btn-success btn-sm bt" value="Verify" onclick="gst()"> 
                            </div>                             
                        <div class="col-lg-10 d-flex">   
                            <span id="error2" style='color:red'></span>
                        </div>                         
                    </div>
                    
                    <!-------------  Pan --------------------->
                    <div class="row  mb-5" id="pan_info" style="display: none">
                        <div class="col-lg-12"> 
                            <h6 class="mt-4 bold">You need to enter your PAN Number and click to<br> verify button</h6>
                        </div>                             
                        <div class="col-lg-10 d-flex">                           
                            <input type="text" id="pan" value="" maxlength="12" placeholder="PAN No" class="form-control in"  oninput="this.value = this.value.toUpperCase()" style="width: 70%">
                            <input type="button" class="btn btn-success btn-sm bt" value="Verify" onclick="pan()"> 
                            </div>                             
                        <div class="col-lg-10 d-flex">   
                            <span id="error3" style='color:red'></span>
                        </div>                        
                    </div>
                    
                     <div class="row" id="success" style="display: none">
                        <div class="col-lg-12"> 
                            <img src="<?= base_url('assets/images/done.png');?>" alt="KYC"/>
                            <h6 class="mt-4 bold green-title">Congrats! KYC is completed for you account</h6>
                        </div>                             
                       
                        <div class="col-lg-12">
                            <a href="<?= site_url('dashboard/')?>" class="btn btn-primary btn-md mt-4"> Go To Dashboard </a>
                        </div> 
                    </div>
                                                         
                </div>
                <div class="col-lg-6 di-none">
                    <img src="<?= base_url('assets/images/kyc.jpg');?>" alt="KYC"/>
                </div> 
                 
            </div>
         </div>
    </div> 
    <script>
      function digit(){
          var aadhar = $("#aadhar").val();   
          if(aadhar.length!==12){ document.getElementById("error").innerHTML= "<font style='color:red'>Invalid Aadhaar No. !</font>"; }
          else { 
              $.ajax({
                type: "POST",
                url: '<?= site_url('kyc/aadhar_check/') ?>',
                data: {[csrfName]: csrfHash,aadhar:aadhar},
                dataType: "json", 
                success:function(data) {  
                    if(data===0){document.getElementById("error").innerHTML= "";}
                    else {document.getElementById("error").innerHTML= "This Aadhar No is already registered with other account.";}
                    },
                error:function() {document.getElementById("error").innerHTML= "Wrong Aadhar No"; }
            });
          }  
      } 
      function aadhar(){
          var aadhar = $("#aadhar").val();   
         if(aadhar.length!==12){ document.getElementById("error").innerHTML= "Invalid Aadhaar No. !"; }
          else { document.getElementById("error").innerHTML= "";
             $.ajax({
                type: "POST",
                url: '<?= site_url('kyc/aadhar/') ?>',
                data: {[csrfName]: csrfHash,aadhar:aadhar},
                dataType: "json", 
                success:function(data) {  
                    if(data===0){document.getElementById("error").innerHTML= "Aadhar No. is already registered with other account..";}
                    else if(data===2){document.getElementById("error").innerHTML= "Invalid Aadhar No.";}
                    else {
                           $('#step1').css('display', 'none');
                           $('#otpg').css('display', 'flex');}
                    },
                error:function() {document.getElementById("error").innerHTML= "Wrong Aadhar No"; }
            }); 
          }  
      }
      function otp(){
          var otp = $("#otp").val();  
          var aadhar = $("#aadhar").val(); 
          if(otp.length!==6){ document.getElementById("error1").innerHTML= "Invalid OTP !"; }
          else { document.getElementById("error1").innerHTML= "";
             $.ajax({
                type: "POST",
                url: '<?= site_url('kyc/aadhar_otp/') ?>',
                data: {[csrfName]: csrfHash,otp:otp,aadhar:aadhar},
                dataType: "json", 
                success:function(result){ 
                     if(result.num===0){document.getElementById("error1").innerHTML= "Wrong OTP";}
                    else {
                         $('#otpg').css('display', 'none');
                         $('#ainfo').css('display', 'flex');
                        document.getElementById("adetails").innerHTML= result.name;
                    }   
                },
                error:function() {document.getElementById("error1").innerHTML= "Wrong OTP"; }
            }); 
          }  
      }
      
      function proceed(){
          $('#ainfo').css('display', 'none');
          $('#gst').css('display', 'flex');
      }
      
       $('input:radio[name="tick"]').change(
          function(){
               $('#gst').css('display', 'none');
              if (this.checked && this.value == 'Yes') {$('#gst_info').css('display', 'flex');}
              else{$('#pan_info').css('display', 'flex');}
      });
      
      function gst(){
          var gst = $("#gstno").val();   
          var gstinformat = new RegExp('^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$');
          if(gst.length!=15 && !gstinformat.test(gst) ) { document.getElementById("error2").innerHTML= "Invlid GST No!";} 
          else {   
             $.ajax({
                type: "POST",
                url: '<?= site_url('kyc/gst/') ?>',
                data: {[csrfName]: csrfHash,gst:gst},
                dataType: "json", 
                success:function(result){ 
                     if(result===0){document.getElementById("error2").innerHTML= "GSTIN is already registered with other account..";}
                     else if(result===2){document.getElementById("error2").innerHTML= "Invalid GSTIN";}
                     else if(result===3 ){document.getElementById("error2").innerHTML= "GSTIN is not active.";}
                     else {
                         $('#gst_info').css('display', 'none');
                         $('#success').css('display', 'flex');
                     }   
                },
                error:function() {document.getElementById("error2").innerHTML= "Invlid GST No"; }
            }); 
          }  
      }
      function pan(){
          var pan = $("#pan").val();  
          var regex = /[A-Z]{5}[0-9]{4}[A-Z]{1}$/;    
          if(pan.length!==10){ document.getElementById("error3").innerHTML= "Invalid PAN No. !"; }
          else if(!regex.test(pan)){  document.getElementById("error3").innerHTML= "Invalid PAN No. !"; }
          else {    
             $.ajax({
                type: "POST",
                url: '<?= site_url('kyc/pan/') ?>',
                data: {[csrfName]: csrfHash,pan:pan},
                dataType: "json", 
                success:function(result){ 
                    if(result===0){document.getElementById("error3 ").innerHTML= "PAN No. is already registered with other account..";}
                    else if(result===2){document.getElementById("error2").innerHTML= "Invalid PAN No.";}
                    else {
                         $('#pan_info').css('display', 'none');
                         $('#success').css('display', 'flex');
                     }   
                },
                error:function() {document.getElementById("error3").innerHTML= "Invlid PAN No"; }
            }); 
          }  
      }
    </script>
    
<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
