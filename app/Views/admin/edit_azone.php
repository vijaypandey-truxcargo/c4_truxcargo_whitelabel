  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit Air Zone</h3>
            <?= anchor('admin/matrix/air_zone/','View Zone',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart("admin/matrix/update_azone/{$data->id}",['class'=>'form-floating'])?>              
           <fieldset>                
            <div class="form-group">
                <label class="control-label">Zone</label><br>
              <select name="zone" required="required" class="form-control" >
                  <?php for($i=1;$i<=4;$i++){ $n = 'N'.$i;?>
                  <option value="<?= $n;?>" <?php if(set_value('zone',$data->zone)==$n){ echo 'selected="selected"';}?>><?= $n;?></option>
                  <?php } for($i=1;$i<=2;$i++){ $n = 'C'.$i;?>
                  <option value="<?= $n;?>" <?php if(set_value('zone',$data->zone)==$n){ echo 'selected="selected"';}?>><?= $n;?></option>
                  <?php }for($i=1;$i<=2;$i++){ $w = 'W'.$i;?>
                  <option value="<?= $w;?>" <?php if(set_value('zone',$data->zone)==$w){ echo 'selected="selected"';}?>><?= $w;?></option>
                  <?php } for($i=1;$i<=4;$i++){ $s = 'S'.$i;?>
                  <option value="<?= $s;?>" <?php if(set_value('zone',$data->zone)==$s){ echo 'selected="selected"';}?>><?= $s;?></option>
                  <?php } for($i=1;$i<=2;$i++){ $e = 'E'.$i;?>
                  <option value="<?= $e;?>" <?php if(set_value('zone',$data->zone)==$e){ echo 'selected="selected"';}?>><?= $e;?></option>
                  <?php } for($i=1;$i<=2;$i++){ $n = 'NE'.$i;?>
                  <option value="<?= $n;?>" <?php if(set_value('zone',$data->zone)==$n){ echo 'selected="selected"';}?>><?= $n;?></option>
                  <?php }?>
               </select>  
            </div>
          
            <div class="form-group">
              <label class="control-label">City</label>
              <?= form_input(['name'=>'city', 'class'=>'form-control1', 'value'=>set_value('city',$data->city)]);?>             
            </div>
            
             <div class="form-group">
              <label class="control-label">State</label>
              <?= form_input(['name'=>'state', 'class'=>'form-control1', 'value'=>set_value('state',$data->state),'required'=>'required']);?>             
            </div>   
               
                <div class="clearfix"></div>
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     