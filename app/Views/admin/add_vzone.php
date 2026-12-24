  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add  Vxpress Zone </h3>            
            <?= anchor('admin/vxpress/zone','View Zone',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open('admin/vxpress/insert_zone',['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>                
            <div class="form-group col-lg-6">
                <label class="control-label">Zone</label><br>
              <select name="zone" required="required" class="form-control" >
                  <?php for($i=1;$i<=3;$i++){ $n = 'N'.$i;?>
                  <option value="<?= $n;?>" <?php if(set_value('zone')==$n){ echo 'selected="selected"';}?>><?= $n;?></option>
                  <?php }?>
                  <?php for($i=1;$i<=3;$i++){ $s = 'G'.$i;?>
                  <option value="<?= $s;?>" <?php if(set_value('zone')==$s){ echo 'selected="selected"';}?>><?= $s;?></option>
                  <?php }?>
                  <?php for($i=1;$i<=2;$i++){ $w = 'M'.$i;?>
                  <option value="<?= $w;?>" <?php if(set_value('zone')==$w){ echo 'selected="selected"';}?>><?= $w;?></option>
                  <?php }?>  
                  <?php for($i=1;$i<=3;$i++){ $w = 'S'.$i;?>
                  <option value="<?= $w;?>" <?php if(set_value('zone')==$w){ echo 'selected="selected"';}?>><?= $w;?></option>
                  <?php }?>  
                  <?php for($i=1;$i<=2;$i++){ $w = 'C'.$i;?>
                  <option value="<?= $w;?>" <?php if(set_value('zone')==$w){ echo 'selected="selected"';}?>><?= $w;?></option>
                  <?php }?>  
                  <?php for($i=1;$i<=2;$i++){ $w = 'E'.$i;?>
                  <option value="<?= $w;?>" <?php if(set_value('zone')==$w){ echo 'selected="selected"';}?>><?= $w;?></option>
                  <?php }?>  
                  <?php for($i=1;$i<=3;$i++){ $e = 'NE'.$i;?>
                  <option value="<?= $e;?>" <?php if(set_value('zone')==$e){ echo 'selected="selected"';}?>><?= $e;?></option>
                  <?php }?>
                 
               </select>  
            </div>
            <div class="form-group col-lg-6">
              <label class="control-label">City</label>
              <?= form_input(['name'=>'city', 'class'=>'form-control1', 'value'=>set_value('city')]);?>             
            </div>
                      
            <div class="form-group col-lg-6">
              <label class="control-label">State</label>
              <?= form_input(['name'=>'state', 'class'=>'form-control1', 'value'=>set_value('state'),'required'=>'required']);?>             
            </div>
                           
             
              <div class="clearfix"></div>
            <div class="form-group col-lg-6">
               <?= form_submit(['name'=>'submit','value'=>'Save','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     
      
     