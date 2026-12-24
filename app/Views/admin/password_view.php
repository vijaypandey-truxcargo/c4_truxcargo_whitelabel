         <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Change Password</h3>
           
		
	 <div class="clearfix"></div>
  	    <div class="well1 white">
                      <?php
          $error=$this->session->flashdata('error');
          $error_class=$this->session->flashdata('error_class');
                  if($error):?>
<div class="alert alert-dismissible <?= $error_class;?>">
    <strong><?= $error;?></strong>
</div>
             <?php endif;?>
            <?= form_open("admin/dashboard/updatepass",['class'=>'form-floating'])?>
          <fieldset>
            <div class="form-group">
              <label class="control-label">Password</label>
             <input type="password" name="password" placeholder="Password" value="<?= set_value('password'); ?>" class="form-control1">
               <?= form_error('password',"<span class='alert-danger'>","</span>") ?>
             </div>
             
              <div class="form-group">
              <label class="control-label">Confirm Password</label>
              <input type="password" name="cpassword" placeholder="Confirm Password" value="<?= set_value('cpassword'); ?>" class="form-control1">
                               <?= form_error('cpassword',"<span class='alert-danger'>","</span>") ?>
            </div> 
              
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Change Password','class'=>'btn btn-primary'])?>
                           </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     