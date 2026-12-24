<style>
 .form-control{border: 0;
    padding: 10px 30px 10px 39px;    
    box-shadow: 0px 1px 5px 0px #7939CC;    
    border-radius: 8px;     height: 40px;
        font-size: 14px;
 }
 .form-group i{    position: absolute;
    padding: 10px 12px 10px 13px;
     color: #7939CC;
    border-radius: 8px 0px 0px 8px;
     height: 39px;
    margin-bottom: 3px;
 }
 .purle{ color:#7939CC}
 input:focus { box-shadow: 0px 1px 5px 0px #7939CC !important;}
 .gimg{    width: 23px;
    margin-right: 10px;
    vertical-align: middle;}
 #otpg{display: none} 
</style>
  <section class="login-section">     
      <div class="klogin" style="background: #fff;">
        <div class="row" style="z-index: 1">    
            <div class="col-lg-6 di-none">
                <img class="w-100" src="<?= base_url('assets/images/login.png');?>">
            </div>
            <div class="col-lg-6">
              <div class="login_form">
              <div class="brand-logo text-center">
                <a href="">
                      <img class="logo-title w-50 mb-4" src="<?= base_url("uploads/profile/{$data->logo}");?>" alt="">
                </a>
              </div>
                  <h2 class="main-heading">Sign In</h2>
                    <div class="form-group">
                        <h6>Hello! let's get started</h6>
                     </div>
              <?php $error=$this->session->flashdata('error');
                     $error_class=$this->session->flashdata('error_class');
                    if($error):?>
                   <div class=" <?= $error_class;?>">
                       <strong><?= $error;?></strong>
                   </div>
             <?php endif;?>
                  <div class="userContent" ></div>
               <?= form_open('',['autocomplete'=>'off','id'=>'ship_form','name'=>'shipForm','onkeydown'=>"return event.key != 'Enter';"])?> 
             
              <div class="row">
                <div class="col-lg-12">
                  <div class="form-group mb-4">
                      <i class="fa fa-phone"></i>
                      <input type="text" name="phone" id="phone" value="<?= set_value('phone'); ?>" class="form-control login-input" onkeyup="checkInput(this);check();" maxlength="10" placeholder="Enter Your Mobile No.">
                       <span class="red" id="error"></span>
                  </div>
                </div>
                <div class="col-lg-12" id="otpg" <?php if(!empty($this->session->userdata('otp')) ){echo 'style="display:block;"';}?>>
                    <div class="form-group">
                        <i class="fa fa-key"></i>
                        <input type="text" class="form-control login-input" placeholder="OTP" value="<?= set_value('otp'); ?>" maxlength="6" name="otp" id="otp" onkeyup="checkInput(this);otpcheck();">
                        <span class="alert-danger" id="oerror"></span>
                    </div>                   
                </div>                  
                <div class="col-lg-12 mt-1 mb-3 mt-4">
                    <button type="submit" class="btn btn-primary btn-login lh-lg w-100">Login With OTP</button>
                     <h6 class="text-center mt-2">or</h6>
                 </div>                
               </div>
              <?= form_close();?>
               <div class="mb-2">
                  <div class="row">
                      <div class="text-center col-lg-6">
                        <a href="<?=base_url()?>login/" class="btn btn-outline-primary w-100"><i class="ti-facebook"></i> Login With UserID</a>
                    </div>
                      <div class="text-center col-lg-6">
                          <a href="<?=base_url()?>login/user_authentication">
                              <button type="button" class="btn btn-outline-light btn-google w-100">
                                  <img class="gimg" src="<?= base_url('assets/images/google.png');?>">Sign in Google 
                              </button>
                          </a>
                       </div>                    
                 </div>
                </div>
                <hr>
                <div class="text-center row">
                    <div class="col-lg-12"> Don't have an account? <a href="<?= base_url();?>register/" style="color:#7939CC"><b>Register Now</b></a></div>
                </div>
            </div>
            
          </div>
        </div>
      </div>
    
</section>
  <script>
    function check() { 
      var phone = $("#phone").val();     
      if(phone.length==0){ 
          document.getElementById("error").innerHTML= "Empty Mobile No. !";
          return false;
      } 
      else if(phone.length!=10){ 
          document.getElementById("error").innerHTML= "Invalid Mobile No. !";
          return false;
      } 
      else{     
          $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/login/otp_forgot/',
                data: {[csrfName]: csrfHash,username:phone},
                 dataType: "json", 
                 success:function(data) {
                    if(data===0){document.getElementById("error").innerHTML= "Mobile No. is not registered with us!";}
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
       
        if(document.shipForm.phone.value === "") { r1=0; document.getElementById("error").innerHTML= "Empty Mobile No!";} 
        else if(document.shipForm.phone.value.length!==10) { r1=0; document.getElementById("error").innerHTML= "Invalid Mobile No!";} 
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
                url:"<?php echo base_url() ?>index.php/login/login_otp",   
                method:"POST",  
                data:new FormData(this),  
                contentType: false,  
                cache: false,  
                processData:false,  
                 async: false,
                success:function(data){
                    window.location.href = "<?= base_url('dashboard'); ?>";
                }
            });  
        } 
      });      
    });  
    
</script>    