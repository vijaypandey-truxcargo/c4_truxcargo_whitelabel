  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add B2C Fuel Charges</h3>
            <?= anchor('admin/matrix/b2cfuel','View Charges',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open('admin/matrix/insert_b2cfuel',['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>     
               
              <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">UserID</label>
                  <select class="form-control" name="login_id" >
                          <option value="" <?php if($this->session->userdata('login_id')==''){echo 'selected="selected"';}?>>All</option>
                         <?php foreach ($user as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(set_value('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>  
              </div>
              </div>
              
              <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">Partner</label>
                  <select class="form-control" name="partner" required="">
                    <option value="">All</option>
                    <option value="DELHIVERY" <?php if(set_value('partner')=='DELHIVERY'){echo 'selected="selected"';}?>>DELHIVERY</option>
                    <option value="Xpressbees" <?php if(set_value('partner')=='Xpressbees'){echo 'selected="selected"';}?>>Xpressbees</option>
                    <option value="Shadowfax" <?php if(set_value('partner')=='Shadowfax'){echo 'selected="selected"';}?>>Shadowfax</option>
                    <option value="Amazon" <?php if(set_value('partner')=='Amazon'){echo 'selected="selected"';}?>>Amazon</option>
                    <option value="DTDC" <?php if(set_value('partner')=='DTDC'){echo 'selected="selected"';}?>>DTDC</option>
                    <option value="Ecom" <?php if(set_value('partner')=='Ecom'){echo 'selected="selected"';}?>>Ecom</option>
                    <option value="Ekart" <?php if(set_value('partner')=='Ekart'){echo 'selected="selected"';}?>>Ekart</option>
                    <option value="Shree Maruti" <?php if(set_value('partner')=='Shree Maruti'){echo 'selected="selected"';}?>>Shree Maruti</option>
                    <option value="Bluedart" <?php if(set_value('partner')=='Bluedart'){echo 'selected="selected"';}?>>Bluedart</option>
                  </select>  
              </div>
              </div>
               
                <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">Fuel Charge(%)</label>
                   <?= form_input(['name'=>'per', 'class'=>'form-control1', 'value'=>set_value('per')]);?>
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
     
      
     