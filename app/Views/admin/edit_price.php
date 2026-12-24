  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit Price List</h3>
            <?= anchor('admin/price/','View Price List',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart("admin/price/update/{$data->id}",['class'=>'form-floating'])?>              
           <fieldset> 
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Panel</label>
                  <select name="panel" id="panel" class="form-control">
                      <?php foreach($panel as $panel):?>
                            <option value="<?= $panel->title;?>" <?php if(set_value('panel',$data->panel)==$panel->title){ echo 'selected="selected"';}?>><?= $panel->title;?></option>
                      <?php endforeach;?>                                
                  </select>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">UserID</label>
                  <select class="form-control" name="login_id" >
                          <option value="" <?php if($this->session->userdata('login_id')==''){echo 'selected="selected"';}?>>All</option>
                         <?php foreach ($user as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(set_value('login_id',$data->login_id)==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>  
              </div>
              </div>
                
                
               
              <div class="col-lg-4">               
            <div class="form-group">
              <label class="control-label">Zone</label>
              <select name="zone" required="required" class="form-control">
                  <option value="North" <?php if(set_value('zone',$data->zone)=='North'){ echo 'selected="selected"';}?>>North</option>
                  <option value="West" <?php if(set_value('zone',$data->zone)=='West'){ echo 'selected="selected"';}?>>West</option>
                  <option value="Central" <?php if(set_value('zone',$data->zone)=='Central'){ echo 'selected="selected"';}?>>Central</option>
                   <option value="South" <?php if(set_value('zone',$data->zone)=='South'){ echo 'selected="selected"';}?>>South</option>
                  <option value="East" <?php if(set_value('zone',$data->zone)=='East'){ echo 'selected="selected"';}?>>East</option>
                  <option value="North East" <?php if(set_value('zone',$data->zone)=='North East'){ echo 'selected="selected"';}?>>North East</option>
                   
              </select>  
            </div>
            </div>  
               <div class="col-lg-6">  
           <div class="form-group">
              <label class="control-label">North</label>
              <?= form_input(['name'=>'North', 'class'=>'form-control1', 'value'=>set_value('North',$data->North),'required'=>'required']);?>             
            </div>
             </div>  
               <div class="col-lg-6">   
            <div class="form-group">
              <label class="control-label">West</label>
              <?= form_input(['name'=>'West', 'class'=>'form-control1', 'value'=>set_value('West',$data->West),'required'=>'required']);?>             
            </div>
              </div>  
               <div class="col-lg-6">  
            <div class="form-group">
              <label class="control-label">South</label>
              <?= form_input(['name'=>'South', 'class'=>'form-control1', 'value'=>set_value('South',$data->South),'required'=>'required']);?>             
            </div>
              </div>  
               <div class="col-lg-6">  
           <div class="form-group">
              <label class="control-label">East</label>
              <?= form_input(['name'=>'East', 'class'=>'form-control1', 'value'=>set_value('East',$data->East),'required'=>'required']);?>             
            </div>
             </div>  
               <div class="col-lg-6">  
            <div class="form-group">
              <label class="control-label">North East</label>
              <?= form_input(['name'=>'NorthEast', 'class'=>'form-control1', 'value'=>set_value('NorthEast',$data->NorthEast),'required'=>'required']);?>             
            </div> 
               </div>
              
                <div class="clearfix"></div>
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     