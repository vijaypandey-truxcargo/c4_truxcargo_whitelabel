  <div class="content-inner container-fluid pb-0" id="page_layout">
       
        <div class="card">
            <div class="card-body row">
                <div class="col-lg-12"><h4 class="card-title">Change Password</h4></div>
                <div class="col-lg-12">
                   <?php if($this->session->flashdata('error')):?>
                          <div class="alert alert-dismissible <?= $this->session->flashdata('error_class');?>">
                              <strong><?= $this->session->flashdata('error');?></strong>
                          </div>
                  <?php endif;?>
               </div>
                <div class="col-lg-7 offset-md-1">     
                    <?= form_open('dashboard/password_update',['autocomplete'=>'off'])?>  
                           <input type="hidden" name="username" value="<?= $user->username;?>">
                            <table class="table no-border">
                                <tr><td width="30%"><strong>Current Password :</strong></td>
                                    <td><input type="password" name="pass" value="<?= set_value('pass')?>" class="form-control"/>
                                     <?= form_error('pass',"<span class='alert-danger'>","</span>") ?></td>
                                </tr>
                                <tr><td width=""><strong>New Password:</strong></td>
                                    <td><input type="password" name="password" value="<?= set_value('password')?>" class="form-control"/>
                                     <?= form_error('password',"<span class='alert-danger'>","</span>") ?></td>
                                </tr>
                                <tr><td width=""><strong>Confirm Password :</strong></td>
                                    <td><input type="password" name="cpass" value="<?= set_value('cpass')?>" class="form-control"/>
                                     <?= form_error('cpass',"<span class='alert-danger'>","</span>") ?></td>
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
   