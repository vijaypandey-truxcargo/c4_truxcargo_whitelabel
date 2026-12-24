  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit Oxygen Matrix </h3>
            <?= anchor('admin/oxygen/','View Matrix',['class'=>'btn btn-success pull-right']);?>
		<div class="col-rivigo-12">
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
            <?= form_open_multipart("admin/oxygen/update/{$data->id}",['class'=>'form-floating'])?>              
           <fieldset>                
               <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">UserID</label>
                  <select class="form-control" name="login_id" >
                          <option value="">All</option>
                         <?php foreach ($user as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(set_value('login_id',$data->login_id)==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>  
              </div>
              </div>
               <div class="col-lg-6">
            <div class="form-group">
              <label class="control-label">Zone</label>
              <select name="zone" required="required" class="form-control" >
                  <?php for($i=1;$i<=2;$i++){ $n = 'N'.$i;?>
                  <option value="<?= $n;?>" <?php if(set_value('zone',$data->zone)==$n){ echo 'selected="selected"';}?>><?= $n;?></option>
                  <?php }?>
                  <?php $w = 'W';?>
                  <option value="<?= $w;?>" <?php if(set_value('zone',$data->zone)==$w){ echo 'selected="selected"';}?>><?= $w;?></option>
                  <?php $s = 'S';?>
                  <option value="<?= $s;?>" <?php if(set_value('zone',$data->zone)==$s){ echo 'selected="selected"';}?>><?= $s;?></option>
                  <option value="C" <?php if(set_value('zone',$data->zone)=='C'){ echo 'selected="selected"';}?>>C</option>
               </select>  
            </div>
          </div>
          <div class="clearfix"></div> 
            <?php for($i=1;$i<=2;$i++){ $n = 'N'.$i;?>     
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $n;?></label>
              <?= form_input(['name'=>$n, 'class'=>'form-control1', 'value'=>set_value($n,$data->$n),'required'=>'required']);?>             
            </div>
          </div>
         <?php }?>             
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $w='W';?></label>
              <?= form_input(['name'=>$w, 'class'=>'form-control1', 'value'=>set_value($w,$data->$w),'required'=>'required']);?>             
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $s='S';?></label>
              <?= form_input(['name'=>$s, 'class'=>'form-control1', 'value'=>set_value($s,$data->$s),'required'=>'required']);?>             
            </div>
          </div> 
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $c='C';?></label>
              <?= form_input(['name'=>$c, 'class'=>'form-control1', 'value'=>set_value($c,$data->$c),'required'=>'required']);?>             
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
     