  <div class="content-inner container-fluid pb-0" id="page_layout">
       
        <div class="card">
            <div class="card-body row">
                <div class="col-lg-12"><h4 class="card-title">Change Password</h4></div>
                <div class="col-lg-12">
                   <div class="" id='scl'>  <strong id='success'></strong></div>
               </div>
                <div class="col-lg-7 offset-md-1">     
                    <?= form_open('',['autocomplete'=>'off','id'=>'ship_form','name'=>'shipForm']) ?><?= csrf_field() ?>  
                           <table class="table no-border">                                
                                <tr><td width=""><strong>New Password:</strong></td>
                                    <td><input type="password" name="password" id="password" value="<?= set_value('password')?>" class="form-control" required=""/>
                                        <span class='alert-danger' id="perror"></span>
                                    </td>
                                </tr>
                                <tr><td width=""><strong>Confirm Password :</strong></td>
                                    <td><input type="password" name="cpass" id="cpass" value="<?= set_value('cpass')?>" class="form-control" />
                                     <span class='alert-danger' id="cerror"></span>
                                    </td>
                                </tr>
                                <tr><td width=""></td>
                                    <td><input type="submit" id="submit1" value="Submit" class="btn btn-primary" /></td>
                                </tr>
                            </table>                           
                      <?= form_close(); ?>       
                </div>
            </div>
        </div>  
    </div> 
<script>   
    $(document).ready(function(){    
     $('#ship_form').on('submit', function(e){  
        e.preventDefault(); 
        var r1=r6=0;
       
        if(document.shipForm.password.value === "") { r1=0; document.getElementById("perror").innerHTML= "Empty password!";} 
        else if(document.shipForm.password.value.length<6) { r1=0; document.getElementById("perror").innerHTML= "Password should contain 6 letters!";} 
        else { r1=1; document.getElementById("perror").innerHTML= " ";}
              
        if(document.getElementById("cpass").value === "" ) { r6=0; document.getElementById("cerror").innerHTML= "Empty confirm Password!";} 
        else if(document.getElementById("cpass").value!==document.getElementById("password").value) { r6=0; document.getElementById("cerror").innerHTML= "Mismatch confirm Password!!";} 
         else { r6=1; document.getElementById("cerror").innerHTML= " ";}
        
      if(r1===1 && r6===1) {
            $.ajax({  
                url:"<?= site_url('dashboard/create_update') ?>",   
                method:"POST",  
                data:new FormData(this),  
                contentType: false,  
                cache: false,  
                processData:false,  
                 async: false,
                success:function(data){ 
                    if(data===0){ 
                        document.getElementById("success").innerHTML= "Failed To create password";
                        $("#scl").addClass(" alert alert-danger");
                    }
                    else { 
                        document.getElementById("success").innerHTML= "Successfully Created Password";                        
                       $("#scl").addClass("alert alert-success");
                        document.getElementById("password").value ='';
                        document.getElementById("cpass").value ='';                   
                    } 
                }
            });  
        } 
      });      
    });
</script>
   
<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
