  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Fix Destination Pincode</h3>
            <?= anchor('admin/assign/','View Assign List',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart('admin/truxcargo/fix_save',['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>     
             
              <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">LR No</label>
                  <select class="form-control" name="lrnum" required="required">
                      <option value="">Select Any One</option>
                      <?php foreach ($order as $key){ ?>
                       <option value="<?php echo $key->lrnum;?>" <?php if(set_value('lrnum')==$key->lrnum){echo 'selected="selected"';}?>><?php echo $key->lrnum;?> </option>
                      <?php }?>
                  </select>  
              </div>
              </div>
              
              <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">Pincode</label>
                  <input name="pincode" class="form-control" required="required" onkeyup="checkInput(this)" maxlength="6" minlength="6">
              </div>
              </div>
                
            <div class="clearfix"></div>
         
         
          <div class="col-lg-12">
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Add','class'=>'btn btn-primary'])?>
             </div>
          </div>    
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
        