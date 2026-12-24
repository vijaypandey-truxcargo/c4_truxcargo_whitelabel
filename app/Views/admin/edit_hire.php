  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title?></h3>
            <?= anchor('admin/fleet/hire/',' Fleet Booking',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open("admin/fleet/update_hire/{$data->id}",['class'=>'form-floating'])?>              
            <fieldset> 
              <div class="col-lg-6"> 
                <div class="form-group">
                  <label class="control-label">Name</label>
                  <input type="text" class="form-control" name="name"  value="<?= set_value('name',$data->name);?>" required="required">
                </div>
              </div>
                <div class="col-lg-6"> 
                <div class="form-group">
                  <label class="control-label">Mobile No</label>
                  <input type="text" class="form-control" name="phone"  value="<?= set_value('phone',$data->phone);?>" required="required">
                </div>
              </div>
                <div class="col-lg-6"> 
                <div class="form-group">
                  <label class="control-label">Pickup Address</label>
                  <input type="text" class="form-control" name="pickup"  value="<?= set_value('pickup',$data->pickup);?>" required="required">
                </div>
              </div>
                <div class="col-lg-6"> 
                <div class="form-group">
                  <label class="control-label">Dropoff Address</label>
                  <input type="text" class="form-control" name="destination"  value="<?= set_value('destination',$data->destination);?>" required="required">
                </div>
              </div>
                
              <div class="col-lg-6">
                <div class="form-group">
                  <label class="control-label">Driver</label>
                  <select class="form-control" name="driver"  required="required">
                      <option value="">Select Any One</option>
                      <?php foreach ($driver as $driver){ ?>
                       <option value="<?= $driver->id;?>" <?php if(set_value('driver',$data->driver)==$driver->name){echo 'selected="selected"';}?>><?php echo $driver->name;?> </option>
                      <?php }?>
                  </select>  
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label class="control-label">Status</label>
                  <select class="form-control" name="status"  required="required">
                        <option value="Pending" <?php if(set_value('status',$data->status)=='Pending'){echo 'selected="selected"';}?>>Pending</option>
                        <option value="Accepted" <?php if(set_value('status',$data->status)=='Accepted'){echo 'selected="selected"';}?>>Accepted</option>
                  </select>  
                </div>
              </div>  
              <div class="clearfix"></div>  
              <div class="col-lg-12">
                  <div class="form-group">
                     <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
                  </div>
              </div>    
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     