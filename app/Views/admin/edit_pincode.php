  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit  Delhivery Pincode</h3>
            <?= anchor('admin/support/pincodes','View Pincode',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open("admin/support/update_pincode/{$data->id}",['class'=>'form-floating'])?>              
           <fieldset>                
            <div class="form-group col-lg-3">
              <label class="control-label">Pincode</label>
              <?= form_input(['name'=>'pincode', 'class'=>'form-control1','onKeyUp'=>'checkInput(this);', 'value'=>set_value('pincode',$data->pincode),'required'=>'required']);?>             
            </div>
          
            <div class="form-group col-lg-3">
              <label class="control-label">City</label>
              <?= form_input(['name'=>'city', 'class'=>'form-control1', 'value'=>set_value('city',$data->city),'required'=>'required']);?>             
            </div>
              <div class="form-group col-lg-3">
              <label class="control-label">State</label>
              <?= form_input(['name'=>'state', 'class'=>'form-control1', 'value'=>set_value('state',$data->state),'required'=>'required']);?>             
            </div>
                <div class="form-group col-lg-3">
              <label class="control-label">Dispatch Center</label>
              <?= form_input(['name'=>'center', 'class'=>'form-control1', 'value'=>set_value('center',$data->center),'required'=>'required']);?>             
            </div>
              
               
             <div class="col-lg-12">
                   <H4>Dense Panel</H4>
             </div> 
              <div class="form-group col-lg-4">
              <label class="control-label">ODA </label>
              <select name="oda10" required="required" class="form-control">
                  <option value="ODA" <?php if(set_value('oda10',$data->oda10)=='ODA'){ echo 'selected="selected"';}?>>Yes</option>
                  <option value="No" <?php if(set_value('oda10',$data->oda10)=='No'){ echo 'selected="selected"';}?>>No</option>
              </select>
             </div>  
             
              <div class="form-group col-lg-4">
              <label class="control-label">Serviceablity</label>
              <select name="status10" required="required" class="form-control">
                  <option value="Yes" <?php if(set_value('status',$data->status10)=='Yes'){ echo 'selected="selected"';}?>>Yes</option>
                  <option value="No" <?php if(set_value('status',$data->status10)=='No'){ echo 'selected="selected"';}?>>No</option>
               </select>
             </div>
               <div class="col-lg-12">
                   <H4>Cargo Panel</H4>
             </div> 
              <div class="form-group col-lg-4">
              <label class="control-label">ODA </label>
              <select name="oda8" required="required" class="form-control">
                  <option value="ODA" <?php if(set_value('oda8',$data->oda8)=='ODA'){ echo 'selected="selected"';}?>>Yes</option>
                  <option value="No" <?php if(set_value('oda8',$data->oda8)=='No'){ echo 'selected="selected"';}?>>No</option>
              </select>
             </div>  
             
              <div class="form-group col-lg-4">
              <label class="control-label">Serviceablity</label>
              <select name="status8" required="required" class="form-control">
                  <option value="Yes" <?php if(set_value('status',$data->status8)=='Yes'){ echo 'selected="selected"';}?>>Yes</option>
                  <option value="No" <?php if(set_value('status',$data->status8)=='No'){ echo 'selected="selected"';}?>>No</option>
               </select>
             </div>
               <div class="col-lg-12">
                   <H4>Lite Panel</H4>
             </div> 
              <div class="form-group col-lg-4">
              <label class="control-label">ODA </label>
              <select name="oda6" required="required" class="form-control">
                  <option value="ODA" <?php if(set_value('oda8',$data->oda6)=='ODA'){ echo 'selected="selected"';}?>>Yes</option>
                  <option value="No" <?php if(set_value('oda8',$data->oda6)=='No'){ echo 'selected="selected"';}?>>No</option>
              </select>
             </div>  
             
              <div class="form-group col-lg-4">
              <label class="control-label">Serviceablity</label>
              <select name="status6" required="required" class="form-control">
                  <option value="Yes" <?php if(set_value('status',$data->status6)=='Yes'){ echo 'selected="selected"';}?>>Yes</option>
                  <option value="No" <?php if(set_value('status',$data->status6)=='No'){ echo 'selected="selected"';}?>>No</option>
               </select>
             </div>
               
               <div class="clearfix"></div>
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     