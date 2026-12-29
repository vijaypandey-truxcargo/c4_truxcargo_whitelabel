  <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit Matrix List</h3>
            <?= anchor('admin/matrix/','View Matrix List',['class'=>'btn btn-success pull-right']);?>
		<div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= esc($error_class,'attr');?>">
                      <strong><?= esc($error);?></strong>
                  </div>
                <?php endif;?>
              </div>
	 <div class="clearfix"></div>
  	    <div class="well1 white">
            <?= form_open_multipart("admin/matrix/update/{$data->id}",['class'=>'form-floating'])?><?= csrf_field() ?>
           <fieldset>
               <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">Panel</label>
                  <select name="panel" id="panel" class="form-control">
                      <?php foreach($panel as $panel):?>
                            <option value="<?= $panel->name;?>" <?php if(set_value('panel',$data->panel)==$panel->name){ echo 'selected="selected"';}?>><?= $panel->name;?></option>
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
                  <?php for($i=1;$i<=4;$i++){ $n = 'N'.$i;?>
                  <option value="<?= $n;?>" <?php if(set_value('zone')==$n){ echo 'selected="selected"';}?>><?= $n;?></option>
                  <?php }?>
                  <?php for($i=1;$i<=2;$i++){ $n = 'C'.$i;?>
                  <option value="<?= $n;?>" <?php if(set_value('zone')==$n){ echo 'selected="selected"';}?>><?= $n;?></option>
                  <?php }?>
                  <?php for($i=1;$i<=2;$i++){ $w = 'W'.$i;?>
                  <option value="<?= $w;?>" <?php if(set_value('zone')==$w){ echo 'selected="selected"';}?>><?= $w;?></option>
                  <?php }?>
                  <?php for($i=1;$i<=3;$i++){ $s = 'S'.$i;?>
                  <option value="<?= $s;?>" <?php if(set_value('zone')==$s){ echo 'selected="selected"';}?>><?= $s;?></option>
                  <?php }?>
                  <?php for($i=1;$i<=2;$i++){ $e = 'E'.$i;?>
                  <option value="<?= $e;?>" <?php if(set_value('zone')==$e){ echo 'selected="selected"';}?>><?= $e;?></option>
                  <?php }?>
                  <?php for($i=1;$i<=2;$i++){ $e = 'NE'.$i;?>
                  <option value="<?= $e;?>" <?php if(set_value('zone')==$e){ echo 'selected="selected"';}?>><?= $e;?></option>
                  <?php }?>
               </select>
            </div>
          </div>
          <div class="clearfix"></div>

          <h4>NORTH AREA</h4>
         <?php for($i=1;$i<=4;$i++){ $n = 'N'.$i;?>
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $n;?></label>
              <?= form_input(['name'=>$n, 'class'=>'form-control1', 'value'=>set_value($n,$data->$n),'required'=>'required']);?>
            </div>
          </div>
         <?php }?>
           <div class="clearfix"></div>

          <h4>CENTRAL AREA</h4>
         <?php for($i=1;$i<=2;$i++){ $n = 'C'.$i;?>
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
         <?php for($i=1;$i<=3;$i++){ $s = 'S'.$i;?>
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $s;?></label>
              <?= form_input(['name'=>$s, 'class'=>'form-control1', 'value'=>set_value($s,$data->$s),'required'=>'required']);?>
            </div>
          </div>
         <?php }?>
          <div class="clearfix"></div>
         <h4>EAST AREA</h4>
         <?php for($i=1;$i<=2;$i++){ $e = 'E'.$i;?>
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $e;?></label>
              <?= form_input(['name'=>$e, 'class'=>'form-control1', 'value'=>set_value($e,$data->$e),'required'=>'required']);?>
            </div>
          </div>
         <?php }?>
         <div class="clearfix"></div>

          <h4>SOUTH AREA</h4>
         <?php for($i=1;$i<=2;$i++){ $s = 'NE'.$i;?>
          <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $s;?></label>
              <?= form_input(['name'=>$s, 'class'=>'form-control1', 'value'=>set_value($s,$data->$s),'required'=>'required']);?>
            </div>
          </div>
         <?php }?>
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

<script>
$(function(){ if ($.fn.select2) $('select[name="login_id"],select[name="panel"],select[name="vendor_id"]').each(function(){ if(!$(this).hasClass('select2-hidden-accessible')) $(this).select2({width:'100%'}); }); });
</script>
</div></div>