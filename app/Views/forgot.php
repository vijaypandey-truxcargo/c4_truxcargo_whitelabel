<style>
 .form-control{border: 0;
    padding: 10px 30px 10px 39px;    
    box-shadow: 0px 1px 5px 0px #7939CC;    
    border-radius: 8px;   
    height: 50px;
        font-size: 15px;
 }
 .form-group i{    position: absolute;
    padding: 10px 12px 10px 13px;
     color: #7939CC;
    border-radius: 8px 0px 0px 8px;
     line-height:  32px;
    margin-bottom: 3px;
 }
 #otpg{display: none} 
 .purle{ color:#7939CC}
 input:focus { box-shadow: 0px 1px 5px 0px #7939CC !important;}
 .login-section{height: 100vh}
</style>
 <section class="login-section">     
      <div class="container klogin" style="background: #dfd9eb;">
        <div class="row justify-content-center" style="z-index: 1"> 
             <div class="col-lg-5 step-par  py-5 di-none">
                <div style="padding: 2rem" class="primum-steps">                    
                    <img class="w-100" src="<?= base_url('assets/images/forgot.png');?>">
                 </div>                
            </div>
          <div class="col-lg-5 mt-2">
            <div class="login_form forgot-password" style="padding: 3rem">
                <div class="brand-logo text-center">
                <a href="">
                    <img class="logo-title w-50 mb-4" src="<?= base_url("uploads/profile/{$data->logo}");?>" alt="">
                </a>
              </div>
              <h3 class="purle font-weight-bold">Forgot Password</h3>
              <p>We will send a link to your email address to reset the password.</p>
               <div class="" id='scl'>  <strong id='success'></strong></div>
              <?= form_open('',['autocomplete'=>'off','id'=>'ship_form','name'=>'shipForm','onkeydown'=>"return event.key != 'Enter';"])?> 
                        <div class="form-group">
                               <i class="fa fa-user"></i>
                             <input type="text" name="username" id="username" value="<?= set_value('username'); ?>" onkeyup="check();" class="form-control" placeholder="Enter your username/ Phone No.">
                               <span class="red" id="error"></span>
                        </div>
                  <div class="col-lg-12" id="otpg" <?php if(!empty($this->session->userdata('otp')) ){echo 'style="display:block;"';}?>>
                          <div class="form-group">
                             <i class="fa fa-key"></i>
                             <input type="text" class="form-control login-input" placeholder="OTP" value="<?= set_value('otp'); ?>" maxlength="6" name="otp" id="otp" onkeyup="checkInput(this);otpcheck();">
                             <span class="alert-danger" id="oerror"></span>
                          </div>                   
                        </div> 
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary btn-login lh-lg w-100">Submit</button>
                 </div>
                  <div class="text-left mt-3 font-weight-light" style="margin-bottom: 28.5%">
                 <a href="<?= base_url('login');?>" class="btn btn-outline-dark lh-lg w-100 mb-5">
                     <i class="fa-solid fa-arrow-left"></i> Back to Login </a>
                </div>
              <?= form_close();?>
            </div>
          </div>
        </div>
      </div>
 </section>  
<script>
    function check() { 
      var username = $("#username").val();     
      if(username.length==0){ 
          document.getElementById("error").innerHTML= "Empty UserID/ Phone No. !";
          return false;
      }     
      else{     
          $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/login/otp_forgot/',
                data: {[csrfName]: csrfHash,username:username},
                 dataType: "json", 
                 success:function(data) {
                    if(data===0){document.getElementById("error").innerHTML= "UserId/Phone No. is not registered with us!";}
                    else {
                           document.getElementById("error").innerHTML= '<font style="color:green">OTP is sent.</fobt>';            
                           $('#otpg').css('display', 'block');}
                    },
                error:function() {document.getElementById("error").innerHTML= "OTP is not sent on this contact no!"; }
            });  
       }
  }
  function otpcheck() { 
      var otp = $("#otp").val();       
      if(otp.length!==6){
          document.getElementById("oerror").innerHTML= "Invalid OTP !";
           return false;
      }
      else if(otp.length===6){
           $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/register/otp_check/',
                data: {[csrfName]: csrfHash,otp:otp},
                dataType: "json", 
                success:function(data){ 
                    if(data===1){ 
                        document.getElementById("oerror").innerHTML= '<font style="color:green">Success.</font>';
                         $("#phone").attr("readonly", 'readonly');
                        document.getElementById("perror").innerHTML= "";
                    }
                    else { document.getElementById("oerror").innerHTML= 'Wrong OTP'; }
                },
                error:function() {
                    document.getElementById("perror").innerHTML= 'Failed';   
                }
            });
      }
      else{ document.getElementById("oerror").innerHTML= "Empty OTP";}
  }
   
    $(document).ready(function(){    
     $('#ship_form').on('submit', function(e){  
        e.preventDefault(); 
        var r1=r6=0;
       
        if(document.shipForm.username.value === "") { r1=0; document.getElementById("error").innerHTML= "Empty User Name!";} 
        else { r1=1; document.getElementById("error").innerHTML= " ";}
              
        if(document.getElementById("otp").value === "" ) { r6=0; document.getElementById("oerror").innerHTML= "Empty OTP!";} 
        else if(document.shipForm.otp.value.length!==6) { r6=0; document.getElementById("oerror").innerHTML= "Invalid OTP!";} 
        else{
           $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/register/otp_check/',
                data: {[csrfName]: csrfHash,otp:$("#otp").val()},
                dataType: "json", 
                 async: false,
                success:function(data) {
                    if(data===1){ r6=1;
                        document.getElementById("oerror").innerHTML= '<font style="color:green">Success.</font>';
                         $("#username").attr("readonly", 'readonly');
                        document.getElementById("error").innerHTML= "";
                    }
                    else {r6=0; document.getElementById("oerror").innerHTML= 'Wrong OTP'; }
                },
                error:function() {
                    document.getElementById("oerror").innerHTML= 'Failed';   
                }
            });
      }
        
      if(r1===1 && r6===1) {
            $.ajax({  
                url:"<?php echo base_url() ?>index.php/login/password_send",   
                method:"POST",  
                data:new FormData(this),  
                contentType: false,  
                cache: false,  
                processData:false,  
                 async: false,
                success:function(data){ 
                    if(data===0){ document.getElementById("success").innerHTML= "Failed To Send Details"; $("#scl").addClass(" alert alert-danger");  }
                    else { document.getElementById("success").innerHTML= "Your Account Credentials sent on registered Phone no.";                        
                       $("#scl").addClass("alert alert-success");
                        document.getElementById("username").value ='';
                        document.getElementById("otp").value ='';                   
                    } 
                }
            });  
        } 
      });      
    });      
</script>     