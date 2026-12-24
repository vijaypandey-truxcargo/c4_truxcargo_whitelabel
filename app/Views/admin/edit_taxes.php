 <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title;?> </h3>
            <?= anchor('admin/fleet/taxes',' Taxes',['class'=>'btn btn-success pull-right']);?>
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
                
            <?= form_open_multipart("admin/fleet/update_taxes/{$data->id}",['class'=>'form-floating'])?>              
            <fieldset>     
               <div class="col-lg-6">
               <div class="form-group">
                  <label class="control-label">Vehicle</label>
                  <select class="form-control" name="vehicle"  required="required">
                      <option value="">Select Any One</option>
                      <?php foreach ($vehicle as $key){ ?>
                       <option value="<?= $key->number;?>" <?php if(set_value('vehicle',$data->vehicle)==$key->number){echo 'selected="selected"';}?>><?php echo $key->name.' ('.$key->number.')';?> </option>
                      <?php }?>
                  </select>  
              </div>
              </div>
                
               <div class="col-lg-6">
                 <div class="form-group">
                    <label class="control-label">Tax Type</label>
                    <select name="type" class="form-control">
                       <option value="Road Tax" <?php if(set_value('type',$data->type)=='Road Tax'){ echo 'selected="selected"';}?>>Road Tax</option>
                       <option value="Pollution" <?php if(set_value('type',$data->type)=='Pollution'){ echo 'selected="selected"';}?>>Pollution</option>
                       <option value="Insurance" <?php if(set_value('type',$data->type)=='Insurance'){ echo 'selected="selected"';}?>>Insurance</option>
                       <option value="Fitness" <?php if(set_value('type',$data->type)=='Fitness'){ echo 'selected="selected"';}?>>Fitness</option>
                     </select>
                  </div>
               </div>
              <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Start Date</label>
              <input type="date" name="start" class="form-control" value="<?= set_value('start',$data->start);?>" required="required">
              </div>
              </div>
              <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">End Date</label>
              <input type="date" name="end" class="form-control" value="<?= set_value('end',$data->end);?>" required="required">            
            </div>
              </div>
                <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">State</label>
              <select class="form-control form-white" id="state" data-placeholder="Choose a State..." name="state">
                    <option value="">Select A  State</option>
                    <?php foreach ($state as $state){?>
                    <option value="<?= $state->states;?>" <?php if($state->states==$data->state){ echo 'selected="selected"';}?>><?= $state->states;?></option>
                    <?php }?>
              </select>            
              </div>
              </div>
              <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Receipt</label>
              <input type="file" name="receipt" class="form-control"> 
              <?php if(!empty($data->receipt)){
                        if(explode('.',$data->receipt)[1]=='pdf'){$rc ='<iframe src="'.base_url("uploads/{$data->receipt}").'" style="width:400px;"></iframe>';}else {$rc = '<img src="'.base_url("uploads/{$data->receipt}").'" width="200">';}
                        echo '<br>'.$rc; 
               }?>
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
     