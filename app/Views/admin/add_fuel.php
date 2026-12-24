  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title?></h3>
            <?= anchor('admin/fleet/vehicle_fuel/',' Vehicle Fuel',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart('admin/fleet/insert_fuel',['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>     
             
              <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">Vehicle</label>
                  <select class="form-control" name="vehicle"  required="required">
                      <option value="">Select Any One</option>
                      <?php foreach ($vehicle as $key){ ?>
                       <option value="<?= $key->number;?>" <?php if(set_value('vehicle')==$key->number){echo 'selected="selected"';}?>><?php echo $key->name.' ('.$key->number.')';?> </option>
                      <?php }?>
                  </select>  
              </div>
              </div>
               <div class="col-lg-6">
                 <div class="form-group">
                    <label class="control-label">Fuel Type</label>
                    <select name="fuel" class="form-control">
                       <option value="CNG" <?php if(set_value('type')=='CNG'){ echo 'selected="selected"';}?>>CNG</option>
                       <option value="Petrol" <?php if(set_value('type')=='Petrol'){ echo 'selected="selected"';}?>>Petrol</option>
                       <option value="Dissel" <?php if(set_value('type')=='Dissel'){ echo 'selected="selected"';}?>>Dissel</option>
                       
                    </select>
                  </div>
               </div>
              <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Payment Mode</label>
              <?= form_input(['name'=>'mode', 'class'=>'form-control1', 'value'=>set_value('mode'),'required'=>'required']);?>             
            </div>
              </div>
              <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Amount</label>
              <?= form_input(['name'=>'amount', 'class'=>'form-control1', 'value'=>set_value('amount'),'required'=>'required']);?>             
            </div>
              </div>
              <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Paid By</label>
              <?= form_input(['name'=>'paid_by', 'class'=>'form-control1', 'value'=>set_value('paid_by')]);?>             
            </div>
              </div>
              <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Receipt</label>
              <input type="file" name="receipt" class="form-control">           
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
            <div class="loader" id="loader"><img src="<?= base_url('assets/images/loading.gif');?>"></div>
      