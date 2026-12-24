    <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title;?> </h3>
            <?= anchor('admin/hierarchy/','Team Hierarchy',['class'=>'btn btn-success pull-right']);?>
            <div class="col-lg-12">
            <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                <div class="alert alert-dismissible <?= $error_class;?>"> <strong><?= $error;?></strong> </div>
                <?php endif;?>
            </div>
	    <div class="clearfix"></div>
  	    <div class="well1 white">
            <?= form_open("admin/hierarchy/update/{$data->id}",['class'=>'form-floating','autocomplete'=>'off'])?>              
            <fieldset>     
            <div class="col-lg-4">
              <div class="form-group">
                <label class="control-label">Team Members</label>
                <select class="form-control" name="child" required="required">
                    <option value="">Select Any One</option>
                    <?php foreach ($user as $key){ 
                        ?>
                      <option value="<?php echo $key->userName;?>" <?php if(set_value('child',$data->child)==$key->userName){ echo 'selected="selected"';}?>><?php echo $key->userName;?> </option>
                    <?php }?>
                </select>  
              </div>
            </div>
                
            <div class="col-lg-4"> 
              <div class="form-group">
                <label class="control-label">Parent Team </label>
                <select class="form-control" name="parent">
                  <option value="">Select Any One</option>
                   <?php foreach ($user as $key){ ?>
                      <option value="<?php echo $key->userName;?>" <?php if(set_value('parent',$data->parent)==$key->userName){echo 'selected="selected"';}?>><?php echo $key->userName;?> </option>
                    <?php }?>
                </select>             
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Designation</label>
                  <input type="text" class="form-control" value="<?= set_value('type',$data->type)?>" name="type" id="type" required="required">
                    
              </div>
            </div>
                 <div class="clearfix"></div>
              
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
    