<meta name="google-signin-client_id" content="<?= $this->wconfig->oauth2_client_id;?>">
<link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet" type="text/css">
<script src="https://apis.google.com/js/api:client.js"></script>
<script>
    var googleUser = {};
    var startApp = function() {
    gapi.load('auth2', function(){
       auth2 = gapi.auth2.init({
        client_id: '<?= $this->wconfig->oauth2_client_id;?>',
        cookiepolicy: 'single_host_origin'
       });
      attachSignin(document.getElementById('customBtn'));
       });
    };
  function attachSignin(element) {
    console.log(element.id);
    auth2.attachClickHandler(element, {},
        function(googleUser) {
          onSuccess();
        }, function(error) {
          onFailure();
        });
  }
  function onSuccess(googleUser) {
     gapi.client.load('oauth2', 'v2', function () {
        var request = gapi.client.oauth2.userinfo.get({
            'userId': 'me'
        });
        request.execute(function (resp) {
            var name = resp.name;
            var name = name.split(" ");
             var profileHTML = '<input type="hidden" name="oauth_provider" value="google"><input type="hidden" name="oauth_uid" value="'+resp.id+'">';
             document.getElementsByClassName("userContent")[0].innerHTML = profileHTML;
               $.post("<?php echo base_url('register/saveUserData1'); ?>", {[csrfName]: csrfHash,oauth_provider:'google', email:resp.email,first:name[0],last:name[1],oauth_uid:resp.id,type:'Customer'}, function(data){location.reload(); });
             // saveData(resp);       
        });
    });
}
function saveData(userData){
  $.post("<?php echo base_url('register/saveUserData1'); ?>", {[csrfName]: csrfHash,oauth_provider:'google', userData: JSON.stringify(userData)}, function(data){ if(data==='1'){location.reload();} });
}
 function onFailure(error) {
    alert(error);
}
</script>
<style>
    .auth{ font-size:15px;color:#444}
 .alert-danger {
    color: #852525;
    background-color: #ffdada;
    border-color: #ffcbcb;
 }
 .alert-success {
       background-color: rgb(229 239 229);
 }
 .registration-spinner{display:inline-block;width:16px;height:16px;margin-right:8px;border:2px solid currentColor;border-right-color:transparent;border-radius:50%;vertical-align:middle;animation:registration-spin .7s linear infinite;}
 @keyframes registration-spin{to{transform:rotate(360deg);}}
 #otpg{display: none} 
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
 input:focus {
    box-shadow: 0px 1px 5px 0px #7939CC !important;
}
.btn-google.btn-social-icon-text {
    padding: 6px 19px;
    background: #fff;
    color: #777a7a;
    border: 1px solid #777;
    font-size: 14px;
    border-radius: 9px;
}
.gimg{    width: 23px;
    margin-right: 10px;
    vertical-align: middle;}
   
.cdiv{ width: 88%; margin: auto}
.list li{line-height: 1.8}
#sectiontwo .list li{line-height: inherit; font-size: 17px}
.newletter{    padding: 48px !important;
    background: rgb(255 255 255 / 29%);
    border: 1px solid #fff;
    border-radius: 14px;
} 

    .mypaddingwrapper{
        padding: 1rem !important;
    }
    .content-wrapper{
        background: #fff; padding: 4rem  0 4rem 4rem; overflow: hidden
    }
    
    @media  (max-width:767px){
        .login-section{
            height: inherit !important;
        }
        #sectiontwo .list li{line-height: 1.5; font-size: 14px}
        .list li{line-height: 1.5; }
        .mypaddingwrapper{
        padding: 0rem !important;
    }
    .content-wrapper{
        padding: 15px; 
    }
    .btn_newletter {
right: inherit;
    position: relative !important;

}
.newsletter_input{
    width: 100%;
}
    }
</style>
<section class="login-section" style="padding: 0">
      <div class=" klogin" style="background: #fff;">
        <div class="row" style="z-index: 1">
             <div class=" col-lg-6 col-12 di-none">
                 <img src="<?= base_url('assets/images/register.svg');?>" alt="" class="w-100">
            </div>            
            <div class="col-lg-6 ">
                <div class="mypaddingwrapper">
              <div class="login_form register_form" >
                   <div class="brand-logo text-center">
                <a href="">
                      <img class="logo-title w-50 mb-4" src="<?= base_url("uploads/profile/{$data->logo}");?>" alt="">
                </a>
              </div>
                  <h3 class="purle"><b>Sign Up</b></h3>  
                <p class="font-weight-light mb-3">Signing up is easy. It only takes a few steps</p>
                <div class="" id='scl'>  <strong id='success'></strong></div>
                <div class="userContent" ></div>
                <?= form_open('',['autocomplete'=>'off','id'=>'ship_form','name'=>'shipForm','onkeydown'=>"return event.key != 'Enter';"]);?>
                   <div class="userContent" ></div>
                      <div class="row">
                        <div class="col-lg-6">
                          <div class="form-group">
                             <i class="fa fa-user"></i>
                             <input type="text" id="first" class="form-control login-input" name="first" value="<?= set_value('first'); ?>" placeholder="First Name">
                             <span class="red" id="ferror"></span>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="form-group">                            
                             <input type="text" id="last" name="last" value="<?= set_value('last'); ?>" class="form-control login-input" placeholder="Last Name" style="padding: 10px 30px;">
                             <span class="red" id="lerror"></span>
                          </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="form-group">
                             <i class="fa fa-envelope"></i>
                             <input type="email" id="email" name="email" value="<?= set_value('email'); ?>" class="form-control login-input" placeholder="Email">
                             <span class="red" id="eerror"></span>
                           </div>
                        </div>
                        <div class="col-lg-12">
                          <div class="form-group">
                             <i class="fa fa-phone"></i>
                             <!-- OTP trigger temporarily disabled: <input type="text" id="phone" onkeyup="checkInput(this);check();" name='phone' value="<?= set_value('phone'); ?>" maxlength="10" class="form-control login-input" placeholder="Contact No"> -->
                             <input type="text" id="phone" onkeyup="checkInput(this);" name='phone' value="<?= set_value('phone'); ?>" maxlength="10" class="form-control login-input" placeholder="Contact No">
                             <span class="red" id="perror"></span>                           
                          </div>
                        </div>
                        <div class="col-lg-12">
                           <div class="form-group">
                             <i class="fa fa-building"></i>
                             <input type="text" class="form-control login-input" placeholder="Company Name" id="company" name="company" value="<?= set_value('company'); ?>">
                             <span class="red" id="cerror"></span>
                           </div>                   
                        </div>  
                        <!-- Registration OTP temporarily disabled
                        <div class="col-lg-12" id="otpg" <?php if(!empty($this->session->userdata('otp')) ){echo 'style="display:block;"';}?>>
                          <div class="form-group">
                             <i class="fa fa-key"></i>
                             <input type="text" class="form-control login-input" placeholder="OTP" value="<?= set_value('otp'); ?>" maxlength="6" name="otp" id="otp" onkeyup="checkInput(this);otpcheck();">
                             <span class="alert-danger" id="oerror"></span>
                          </div>                   
                        </div> 
                        -->
                       <div class="col-lg-12">                         
                          <div class="checkbox">
                            <p>
                             <input type="checkbox" name="terms" id="term"  <?php if(set_value('terms')){ echo 'checked="checked";';} ?>>  I agree to all  <a href="<?= base_url('register/terms_conditions');?>" target="_blank" class="text-primary">Terms & Conditions</a>
                             <br> <span class="red" id="terror"></span>
                            </p>
                          </div>
                          <button type="submit" name="submit1" class="btn btn-primary btn-login lh-lg w-100 mt-2" id="submit1">Create New Account</button>
                      
                          <div style="display: inline-block; width:100%">
                               <h6 class="text-center mt-2">or</h6>
                            <div class="pull-left wd-100 text-center mt-2" id="ghide">
                               <button type="button" id="customBtn"  class="btn btn-outline-light btn-google w-100"><img class="gimg" src="<?= base_url('assets/images/google.png');?>">Signup With Google </button>
                               <script>startApp();</script>
                            </div>
                          </div> 
                          <hr>
                          <div class="text-center mt-2"> 
                              Already have an account ? <a href="<?= base_url('login');?>" class="text-primary text-bold">Login Now</a>
                          </div>
                       </div> 
                      </div>
                <?= form_close();?> 
                   
              </div>
                </div>
            </div>
        </div>
      </div>
</section>      
   
     
<script>   
    $('#company').on('input', function() {
      var c = this.selectionStart,
      r = /[^a-z0-9 ]/gi,
      v = $(this).val();
      if(r.test(v)) {
        $(this).val(v.replace(r, ''));
        c--;
      }
      this.setSelectionRange(c, c);
    });
    
   // Registration OTP sending and verification temporarily disabled.
//    function check() { 
//       var phone = $("#phone").val();
//       var email = $("#email").val();
//       var atposition=email.indexOf("@"); 
//       var dotposition=email.lastIndexOf(".");  
//       if(phone.length!==10){ 
//           document.getElementById("perror").innerHTML= "Invalid Phone No. !";
//           return false;
//       }
//       else if(atposition<1 || dotposition<atposition+2 || dotposition+2>=email.length){  
//           document.getElementById("eerror").innerHTML= "Please enter a valid e-mail id!";
//           return false;
//       }
//       else{     
//           $.ajax({
//                 type: "POST",
//                 url: '<?php echo base_url() ?>index.php/register/otp/',
//                 data: {[csrfName]: csrfHash,phone:phone,email:email},
//                  dataType: "json", 
//                  success:function(data) {
//                     if(data===0){document.getElementById("perror").innerHTML= "Phone No. is already registered!";}
//                     else {
//                            document.getElementById("perror").innerHTML= '<font style="color:green">OTP is sent.</fobt>';            
//                            $('#otpg').css('display', 'block');}
//                     },
//                 error:function() {document.getElementById("perror").innerHTML= "OTP is not sent on this contact no!"; }
//             });  
//        }
//   }
//   function otpcheck() { 
//       var otp = $("#otp").val();       
//       if(otp.length!==6){
//           document.getElementById("oerror").innerHTML= "Invalid OTP !";
//            return false;
//       }
//       else if(otp.length===6){
//            $.ajax({
//                 type: "POST",
//                 url: '<?php echo base_url() ?>index.php/register/otp_check/',
//                 data: {[csrfName]: csrfHash,otp:otp},
//                 dataType: "json", 
//                 success:function(data){ 
//                     if(data===1){ 
//                         document.getElementById("oerror").innerHTML= '<font style="color:green">Success.</font>';
//                          $("#phone").attr("readonly", 'readonly');
//                         document.getElementById("perror").innerHTML= "";
//                     }
//                     else { document.getElementById("oerror").innerHTML= 'Wrong OTP'; }
//                 },
//                 error:function() {
//                     document.getElementById("perror").innerHTML= 'Failed';   
//                 }
//             });
//       }
//       else{ document.getElementById("oerror").innerHTML= "Empty OTP";}
//   }
    $('#news').on('submit', function(e){  
       e.preventDefault(); 
        var email = $("#nemail").val();
        var atposition=email.indexOf("@"); 
        var dotposition=email.lastIndexOf(".");
        document.getElementById("nwe1").innerHTML= ''; 
        if(document.getElementById("nemail").value === "" ) {document.getElementById("nwe").innerHTML= "&nbsp; Email ID is empty ! &nbsp;";} 
        else if(atposition<1 || dotposition<atposition+2 || dotposition+2>=email.length){ document.getElementById("nwe").innerHTML= "&nbsp; Please enter a valid e-mail id ! &nbsp;";  }
        else {             
            $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/register/newsletter/',
                data: {[csrfName]: csrfHash,email:$("#nemail").val()},
                 dataType: "json",
                 async: false,
                success:function(data) {
                   document.getElementById("nwe").innerHTML= '';  
                   document.getElementById("nwe1").innerHTML= "&nbsp;  Thank you for contacting us we will be in touch shortly. &nbsp; ";
                },
                error:function() {
                    document.getElementById("nwe").innerHTML= 'Failed';   
                }
            });
        } 
    });  
    $(document).ready(function(){    
     var registrationPending = false;
     $('#ship_form').on('submit', function(e){  
        e.preventDefault();
        if (registrationPending) return;
        var r1=r2=r3=r4=r5=r6=r7=0;
        var email = $("#email").val();
        var atposition=email.indexOf("@"); 
        var dotposition=email.lastIndexOf(".");
        
        if(document.shipForm.first.value === "") { r1=0; document.getElementById("ferror").innerHTML= "Empty First Name!";} 
        else { r1=1; document.getElementById("ferror").innerHTML= " ";}
        
        if(document.getElementById("last").value === "") { r2=0; document.getElementById("lerror").innerHTML= "Empty Last Name!";} 
        else { r2=1; document.getElementById("lerror").innerHTML= " ";}
        
        if(document.getElementById("phone").value === "" ) { r3=0; document.getElementById("perror").innerHTML= "Empty Contact No!";} 
        else if(document.shipForm.phone.value.length !==10) { r3=0; document.getElementById("perror").innerHTML= "Invalid Contact Number!";} 
        else {             
            $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/register/phone/',
                data: {[csrfName]: csrfHash,phone:$("#phone").val()},
                 dataType: "json", 
                  async: false,
                success:function(data){r3=0;
                    if(data===0){document.getElementById("perror").innerHTML= "Phone No. is already registered!";}
                    else { r3=1; document.getElementById("perror").innerHTML= ''; }
                },
                error:function() {
                    document.getElementById("perror").innerHTML= 'Failed';   
                }
            });
         }
        
        if(document.getElementById("email").value === "" ) { r4=0; document.getElementById("eerror").innerHTML= "Empty Email ID!";} 
        else if(atposition<1 || dotposition<atposition+2 || dotposition+2>=email.length){ r4=0;  document.getElementById("eerror").innerHTML= "Please enter a valid e-mail id!";  }
        else {             
            $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/register/email/',
                data: {[csrfName]: csrfHash,email:$("#email").val()},
                 dataType: "json",
                  async: false,
                success:function(data) {r4=0;
                    if(data===0){document.getElementById("eerror").innerHTML= "Email ID is already registered!";}
                    else { r4=1; document.getElementById("eerror").innerHTML= ''; }
                },
                error:function() {
                    document.getElementById("eerror").innerHTML= 'Failed';   
                }
            });
        }        
        
        if(document.getElementById("company").value === "" ) { r5=0; document.getElementById("cerror").innerHTML= "Empty Company Name!";} 
        else if(document.shipForm.company.value.length <6) { r5=0; document.getElementById("cerror").innerHTML= "Company name should have 6 characters!";} 
        else {             
            $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/register/company/',
                data: {[csrfName]: csrfHash,company:$("#company").val()},
                 dataType: "json", 
                  async: false,
                success:function(data) {r5=0;
                    if(data===0){document.getElementById("cerror").innerHTML= "Company Name is already registered!";}
                    else { r5=1; document.getElementById("cerror").innerHTML= ''; }
                },
                error:function() {
                    document.getElementById("cerror").innerHTML= 'Failed';   
                }
            });
         }        
//         if(document.getElementById("otp").value === "" ) { r6=0; document.getElementById("oerror").innerHTML= "Empty OTP!";} 
//         else if(document.shipForm.otp.value.length!==6) { r6=0; document.getElementById("oerror").innerHTML= "Invalid OTP!";} 
//         else{
//            $.ajax({
//                 type: "POST",
//                 url: '<?php echo base_url() ?>index.php/register/otp_check/',
//                 data: {[csrfName]: csrfHash,otp:$("#otp").val()},
//                 dataType: "json", 
//                  async: false,
//                 success:function(data) {
//                     if(data===1){ r6=1;
//                         document.getElementById("oerror").innerHTML= '<font style="color:green">Success.</font>';
//                          $("#phone").attr("readonly", 'readonly');
//                         document.getElementById("perror").innerHTML= "";
//                     }
//                     else {r6=0; document.getElementById("oerror").innerHTML= 'Wrong OTP'; }
//                 },
//                 error:function() {
//                     document.getElementById("perror").innerHTML= 'Failed';   
//                 }
//             });
//       }
//         

        r6 = 1; // OTP requirement temporarily disabled.
      if(document.getElementById("term").checked) { r7=1;document.getElementById("terror").innerHTML= " ";} 
      else { r7=0;  document.getElementById("terror").innerHTML= "Please accept T&C!"; }
      if(r1===1 && r2===1 && r3===1 && r4===1 && r5===1 && r6===1 && r7===1) {
            var button = $('#submit1');
            var originalLabel = button.html();
            var registered = false;
            registrationPending = true;
            button.prop('disabled', true).attr('aria-busy', 'true')
                .html('<span class="registration-spinner" aria-hidden="true"></span>Creating account...');
            $('#scl').removeClass('alert alert-danger alert-success');
            $('#success').text('');
            $.ajax({
                url: <?= json_encode(base_url('index.php/register/insert')); ?>,
                method: 'POST',
                data: new FormData(this),
                contentType: false,
                cache: false,
                processData: false,
                dataType: 'text',
                success: function (data) {
                    if (String(data).trim() === '1') {
                        registered = true;
                        $('#scl').addClass('alert alert-success').attr('role', 'status');
                        $('#success').text('Registration successful! Redirecting to login...');
                        button.text('Account created');
                        document.getElementById('scl').scrollIntoView({block: 'center', behavior: 'smooth'});
                        setTimeout(function () {
                            window.location.assign(<?= json_encode(base_url('login')); ?>);
                        }, 1500);
                    } else {
                        $('#scl').addClass('alert alert-danger').attr('role', 'alert');
                        $('#success').text('Registration failed. Please check your details and try again.');
                    }
                },
                error: function () {
                    $('#scl').addClass('alert alert-danger').attr('role', 'alert');
                    $('#success').text('Could not confirm registration. Please check your email or try logging in before submitting again.');
                },
                complete: function () {
                    button.removeAttr('aria-busy');
                    if (!registered) {
                        registrationPending = false;
                        button.prop('disabled', false).html(originalLabel);
                    }
                }
            });  
        } 
      });      
    });  
    
    $(function() {
  $('a[href*=#]').on('click', function(e) {
    e.preventDefault();
    $('html, body').animate({ scrollTop: $($(this).attr('href')).offset().top}, 500, 'linear');
  });
});
   </script>    