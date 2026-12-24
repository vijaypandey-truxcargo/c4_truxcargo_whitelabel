  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit  Charges</h3>
            <?= anchor('admin/matrix/minimum','View Charges',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart("admin/matrix/update_minimum/{$data->id}",['class'=>'form-floating'])?>              
           <fieldset> 
               <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">Panel</label>
                  <select name="panel" id="panel" class="form-control">
                      <?php  foreach ($panel as $panel){?>
                      <option value="<?=$panel->title;?>" <?php if(set_value('panel',$data->panel)==$panel->title){ echo 'selected="selected"';}?>><?=$panel->title;?></option>
                      <?php }?>
                    </select>
              </div>
              </div>
               <div class="col-lg-6">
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
              <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">Min Charge</label>
                   <?= form_input(['name'=>'amount', 'class'=>'form-control1', 'value'=>set_value('amount',$data->amount)]);?>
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
     