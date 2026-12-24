  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit Zone City</h3>
            <?= anchor('admin/zone/','View Zone City',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart("admin/zone/update/{$data->id}",['class'=>'form-floating'])?>              
           <fieldset>                
            <div class="form-group">
              <label class="control-label">Zone</label>
              <select name="zone" required="required" class="form-control">
                  <option value="North" <?php if(set_value('zone',$data->zone)=='North'){ echo 'selected="selected"';}?>>North</option>
                  <option value="West" <?php if(set_value('zone',$data->zone)=='West'){ echo 'selected="selected"';}?>>West</option>
                  <option value="South" <?php if(set_value('zone',$data->zone)=='South'){ echo 'selected="selected"';}?>>South</option>
                  <option value="East" <?php if(set_value('zone',$data->zone)=='East'){ echo 'selected="selected"';}?>>East</option>
                  <option value="North East" <?php if(set_value('zone',$data->zone)=='North East'){ echo 'selected="selected"';}?>>North East</option>
                  <option value="Central" <?php if(set_value('zone',$data->zone)=='Central'){ echo 'selected="selected"';}?>>Central</option>
                   
              </select>  
            </div>
          
            <div class="form-group">
              <label class="control-label">City</label>
              <?= form_input(['name'=>'city', 'class'=>'form-control1', 'value'=>set_value('city',$data->city),'required'=>'required']);?>             
            </div>
               
            <div class="form-group">
              <label class="control-label">Partner</label>
              <?= form_input(['name'=>'partner', 'class'=>'form-control1', 'value'=>set_value('partner',$data->partner),'required'=>'required']);?>             
            </div>   
               
                <div class="clearfix"></div>
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     