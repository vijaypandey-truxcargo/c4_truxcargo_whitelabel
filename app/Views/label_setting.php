<style>#otpg{display: none} </style>
<div class="content-inner container-fluid pb-0" id="page_layout">
    <?php include 'profile_top.php';?>   
    <div class="row mt-5">
        <div class="col-lg-12">
            <?php if(session()->getFlashdata('error')):?>
                <div class="alert alert-dismissible <?= session()->getFlashdata('error_class');?>">
                    <strong><?= session()->getFlashdata('error');?></strong>
                </div>
            <?php endif;?>
        </div>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="tab-content primary_info_profile" id="pills-tabContent-1">
                        <div class="tab-pane fade show active" id="pills-home-fill" role="tabpanel" aria-labelledby="pills-home-tab-fill">
                            <div class="col-lg-12">
                                <div class="">
                                    <div class="card-header" style="border: none" ;>
                                        <div class=" header-title">
                                            <h4 class="card-title">Label Settings</h4>
                                        </div>
                                    </div>
                                    <div class="card-header">
                                        <div class="training-form rate_form">
                                            <div class="row">
                                                <div class="col-md-6">
                                                   <?= form_open('dashboard/update_setting',['autocomplete'=>'off']) ?><?= csrf_field() ?>  
                                                        <div class="form-group w-100">
                                                            <h6 class="form-label">B2B Label Size</h6>
                                                            <select name="label" class="form-control select" required="required">
                                                                <option value="">Select Label Size</option>
                                                                <option value="a4" <?php if($user->label=='a4'){ echo 'selected="selected"';}?>>Shipping Label (A4 Size)</option>
                                                                <option value='sm' <?php if($user->label=='sm'){ echo 'selected="selected"';}?>>Shipping Label (4"X2")</option>
                                                                <option value="md" <?php if($user->label=='md'){ echo 'selected="selected"';}?>>Shipping Label (4"X2.5")</option>
                                                                <option value="md3" <?php if($user->label=='md3'){ echo 'selected="selected"';}?>>Custom Label (4"X2.5")</option>
                                                                <option value="sm3" <?php if($user->label=='sm3'){ echo 'selected="selected"';}?>>Custom Label (4"X2")</option>
                                                                <option value="a3" <?php if($user->label=='a3'){ echo 'selected="selected"';}?>>Custom Label (3"X3")</option>
                                                            </select>
                                                        </div>
                                                    <div class="mt-4 text-center">
                                                        <button type="submit" class="btn btn-primary">Apply</button>
                                                    </div>
                                                  <?= form_close(); ?> 
                                                </div>
                                                <div class="col-md-6">
                                                    <h6 class="form-label">Remittance Pin</h6>
                                                    <div style="background: #fff; padding: 20px; border-radius: 32px;">
                                                        <?= form_open('',['autocomplete'=>'off','id'=>'ship_form','name'=>'shipForm','onkeydown'=>"return event.key != 'Enter';"]) ?><?= csrf_field() ?>
                                                        <div class="form-group w-100">
                                                            <div class="form-group row">
                                                                <label  class="control-label col-sm-4 align-self-center mb-0">New Pin:</label>
                                                                <div class="col-sm-6">
                                                                    <input type="text" name="pin" id="pin" value="<?= set_value('pin')?>" maxlength="6" class="form-control" onkeyup="checkInput(this);check();"/>
                                                                    <span class="alert-danger" id="perror"></span>
                                                                </div>
                                                            </div>
                                                            <div class="form-group row">
                                                                <label  class="control-label col-sm-4 align-self-center mb-0">Confirm Pin: </label>
                                                                <div class="col-sm-6">
                                                                    <input type="text" name="cpin" id="cpin" value="<?= set_value('cpin')?>" maxlength="6" class="form-control" onkeyup="checkInput(this);check();"/>
                                                                   <span class="alert-danger" id="cerror"></span>
                                                                </div>
                                                            </div>
                                                             <div class="form-group row" id="otpg" <?php if(!empty(($filters['otp']??'')) ){echo 'style="display:flex;"';}?>>
                                                                <label  class="control-label col-sm-4 align-self-center mb-0">OTP:</label>
                                                                <div class="col-sm-6"> 
                                                                    <span style="display: none" id="otp1"><?= ($filters['otp']??'');?></span>
                                                                    <input type="text" class="form-control" placeholder="OTP" value="<?= set_value('otp'); ?>" maxlength="6" name="otp" id="otp" onkeyup="checkInput(this);otpcheck();">
                                                                    <span class="alert-danger" id="oerror"></span>
                                                                </div>
                                                             </div>
                                                              <div class="form-group row">
                                                                <label class="control-label col-sm-4 align-self-center mb-0"></label>
                                                                <div class="col-sm-6">
                                                                     <input type="submit" value="Submit" id="submit1" class="btn btn-primary" /> </div>
                                                            </div>                                                                                                                     
                                                        </div>
                                                     <?= form_close(); ?> 
                                                    </div> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                       </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
 <div class="modal fade none-border show" id="success" style="background: rgb(0 0 0 / 51%);">
        <div class="modal-dialog modal-sm" id="success-body"></div>
    </div> 
<script>        
     $(document).ready(function(){   
       $('#ship_form').on('submit', function(e){  
        e.preventDefault(); 
        var r1=r2=r3=0;       
        var pin= $("#pin").val();
        var cpin = $("#cpin").val();
        var otp = $("#otp").val(); 
        var otp1 = $('#otp1').text(); 
        if(otp1===''){otp1 = '<?= ($filters['otp']??''); ?>';  }
        
        if(pin.length===0){r1=0;document.getElementById("perror").innerHTML= "Empty Pin"; }
        else { r1=1; document.getElementById("perror").innerHTML= " ";}
        
        if(cpin!==pin){r2=0; document.getElementById("cerror").innerHTML= "Confirm Pin is not match With Pin";}
        else { r2=1; document.getElementById("cerror").innerHTML= " ";}
        
        if(otp.length!==6){ r3=0;  document.getElementById("oerror").innerHTML= "Invalid OTP !";}
        else if(otp===otp1){r3=1; document.getElementById("oerror").innerHTML= '<font style="color:green">Success.</font>';$("#submit1").attr("disabled", false);}
        else{r3=0;  document.getElementById("oerror").innerHTML= "Invalid OTP";}
          
        if(r1===1 && r2===1  && r3===1) {
            $.ajax({  
                url:"<?= site_url('dashboard/update_pin') ?>",   
                method:"POST",  
                data:new FormData(this),  
                contentType: false,  
                cache: false,  
                processData:false,  
                beforeSend: function(){ $('#loader').css('display', 'block'); }, 
                success:function(data){ 
                    $('#loader').css('display', 'none');
                   $("#success").modal('show');
                    document.getElementById("success-body").innerHTML= data;
                }   
            });  
        } 
      });     
    });  
   function check() { 
      $("#submit1").attr("disabled", true);
      var pin= $("#pin").val();
      var cpin = $("#cpin").val();
      if(pin.length===0){
          document.getElementById("perror").innerHTML= "Empty Pin";
          return false;
      }
      else if(cpin.length===0){
          document.getElementById("cerror").innerHTML= "Empty Confirm Pin";
          return false;
      }
      else if(cpin!==pin){
          document.getElementById("cerror").innerHTML= "Confirm Pin is not match With Pin";
          return false;
      }
      else{  
          document.getElementById("perror").innerHTML= ""; 
          document.getElementById("cerror").innerHTML= "";
          $.ajax({
                type: "POST",
                url: '<?= site_url('dashboard/otp/') ?>',
                data: {[csrfName]: csrfHash},
                 dataType: "json", 
                 success:function(data) { 
                    document.getElementById("oerror").innerHTML= '<font style="color:green">OTP is sent to <?='xxxxxx'.substr($user->phone,6,4);?>.</font>';            
                    document.getElementById("otp1").innerHTML= data;
                    $('#otpg').css('display', 'flex');
                 },
                error:function() {
                    alert('fail');
                }
            });  
       }
  }
  
  function otpcheck() { 
      var otp = $("#otp").val(); 
      var otp1 = $('#otp1').text();    
      if(otp1===''){otp1 = '<?= ($filters['otp']??''); ?>';  }
      
      if(otp.length!==6){
          document.getElementById("oerror").innerHTML= "Invalid OTP !";
           return false;
      }
      else if(otp===otp1){
          document.getElementById("oerror").innerHTML= '<font style="color:green">Success.</fobt>';
          $("#submit1").attr("disabled", false);
      }
      else{  document.getElementById("oerror").innerHTML= "Invalid OTP";}
  } 
   </script>    
   
 
<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
