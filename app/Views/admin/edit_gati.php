  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit Gati Matrix </h3>
            <?= anchor('admin/gati/','View Matrix',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart("admin/gati/update/{$data->id}",['class'=>'form-floating'])?>              
           <fieldset> 
               <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">Panel</label>
                  <select name="panel" id="panel" class="form-control">
                      <?php foreach($panel as $panel):?>
                            <option value="<?= $panel->title;?>" <?php if(set_value('panel',$data->panel)==$panel->title){ echo 'selected="selected"';}?>><?= $panel->title;?></option>
                      <?php endforeach;?>                                
                  </select>
              </div>
              </div>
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
                  <?php for($i=1;$i<=2;$i++){ $w = 'W'.$i;?>
                  <option value="<?= $w;?>" <?php if(set_value('zone',$data->zone)==$w){ echo 'selected="selected"';}?>><?= $w;?></option>
                  <?php }?>
                  <?php for($i=1;$i<=2;$i++){ $s = 'S'.$i;?>
                  <option value="<?= $s;?>" <?php if(set_value('zone',$data->zone)==$s){ echo 'selected="selected"';}?>><?= $s;?></option>
                  <?php }?>
                  <?php for($i=1;$i<=2;$i++){ $e = 'NE'.$i;?>
                  <option value="<?= $e;?>" <?php if(set_value('zone',$data->zone)==$e){ echo 'selected="selected"';}?>><?= $e;?></option>
                  <?php }?>                  
                  <option value="E" <?php if(set_value('zone',$data->zone)=='E'){ echo 'selected="selected"';}?>>E</option>
                  <option value="SXR" <?php if(set_value('zone',$data->zone)=='SXR'){ echo 'selected="selected"';}?>>SXR</option>
                  <option value="IXZ" <?php if(set_value('zone',$data->zone)=='IXZ'){ echo 'selected="selected"';}?>>IXZ</option>
               </select>  
            </div>
          </div>
          <div class="clearfix"></div> 
           
          <h4>NORTH AREA</h4>
         <?php for($i=1;$i<=2;$i++){ $n = 'N'.$i;?>     
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $n;?></label>
              <?= form_input(['name'=>$n, 'class'=>'form-control1', 'value'=>set_value($n,$data->$n),'required'=>'required']);?>             
            </div>
          </div>
         <?php }?>
           <div class="clearfix"></div>
         
         <h4>WEST AREA</h4>       
         <?php for($i=1;$i<=2;$i++){ $w = 'W'.$i;?>     
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $w;?></label>
              <?= form_input(['name'=>$w, 'class'=>'form-control1', 'value'=>set_value($w,$data->$w),'required'=>'required']);?>             
            </div>
          </div>
         <?php }?>  
           <div class="clearfix"></div> 
        
         <h4>SOUTH AREA</h4>       
         <?php for($i=1;$i<=2;$i++){ $s = 'S'.$i;?>     
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $s;?></label>
              <?= form_input(['name'=>$s, 'class'=>'form-control1', 'value'=>set_value($s,$data->$s),'required'=>'required']);?>             
            </div>
          </div>
         <?php }?> 
         
          <div class="clearfix"></div>
         <h4>NORTH EAST AREA</h4>       
         <?php for($i=1;$i<=2;$i++){ $e = 'NE'.$i;?>     
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $e;?></label>
              <?= form_input(['name'=>$e, 'class'=>'form-control1', 'value'=>set_value($e,$data->$e),'required'=>'required']);?>             
            </div>
          </div>
         <?php }?>
          <div class="clearfix"></div>
         
          <h4> EAST AREA</h4>       
         <?php $e = 'E';?>     
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $e;?></label>
              <?= form_input(['name'=>$e, 'class'=>'form-control1', 'value'=>set_value($e,$data->$e),'required'=>'required']);?>             
            </div>
          </div>
          <div class="clearfix"></div>
          <h4> Srinagar AREA</h4>       
         <?php $c = 'SXR';?>     
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $c;?></label>
              <?= form_input(['name'=>$c, 'class'=>'form-control1', 'value'=>set_value($c,$data->$c),'required'=>'required']);?>             
            </div>
          </div>
          
           <div class="clearfix"></div>
          <h4> Port Blair AREA</h4>       
         <?php $x = 'IXZ';?>     
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $x;?></label>
              <?= form_input(['name'=>$x, 'class'=>'form-control1', 'value'=>set_value($x,$data->$x),'required'=>'required']);?>             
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
     