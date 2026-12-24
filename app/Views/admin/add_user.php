  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add User</h3>
            <?= anchor('admin/user/','View Users',['class'=>'btn btn-success pull-right']);?>
		<div class="col-lg-12">
          <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
	 <div class="clearfix"></div>
  	    <div class="well1 white">
            <?= form_open_multipart('admin/user/insert',['class'=>'form-floating'])?>              
          <fieldset>     
             
              <div class="form-group">
              <label class="control-label">User Name</label>
              <input type="text" name="userName" class="form-control1" required="">
              </div>
              
              <div class="form-group">
              <label class="control-label">Email</label>
              <input type="email" name="userEmail" class="form-control1" required="">
              </div>
              <div class="form-group">
              <label class="control-label">Contact No</label>
              <input type="text" name="userPhone"onkeyup="checkInput(this)" class="form-control1" required="">
              </div>
              
              <div class="form-group">
              <label class="control-label">Password</label>
              <input type="password" name="password" class="form-control1" required="">
              </div>
              
            
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Save','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     