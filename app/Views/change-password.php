  <div class="content-inner container-fluid pb-0" id="page_layout">
       
        <div class="card">
            <div class="card-body row">
                <div class="col-lg-12"><h4 class="card-title">Change Password</h4></div>
                <div class="col-lg-12">
                   <?php if(session()->getFlashdata('error')):?>
                          <div class="alert alert-dismissible <?= session()->getFlashdata('error_class');?>">
                              <strong><?= session()->getFlashdata('error');?></strong>
                          </div>
                  <?php endif;?>
               </div>
                <div class="col-lg-7 offset-md-1">     
                    <?= form_open('dashboard/password_update',['autocomplete'=>'off']) ?><?= csrf_field() ?>  
                           <input type="hidden" name="username" value="<?= $user->username;?>">
                            <table class="table no-border">
                                <tr><td width="30%"><strong>Current Password :</strong></td>
                                    <td><input type="password" name="pass" value="" class="form-control"/>
                                     </td>
                                </tr>
                                <tr><td width=""><strong>New Password:</strong></td>
                                    <td><input type="password" name="password" value="" class="form-control"/>
                                     </td>
                                </tr>
                                <tr><td width=""><strong>Confirm Password :</strong></td>
                                    <td><input type="password" name="cpass" value="" class="form-control"/>
                                     </td>
                                </tr>
                                <tr><td width=""></td>
                                    <td><input type="submit" value="Submit" class="btn btn-primary" /></td>
                                </tr>
                            </table>
                           
                      <?= form_close(); ?>       
                </div>
               
                </div>
             </div>  
    </div> 
   
<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
