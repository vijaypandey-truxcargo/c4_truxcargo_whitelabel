  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title?></h3>
            <?= anchor('admin/fleet/vehicle_assignment/',' Assignment List',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open("admin/fleet/update_assignment/{$data->id}",['class'=>'form-floating'])?>              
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
                  <label class="control-label">Driver</label>
                  <select class="form-control" name="driver"  required="required">
                      <option value="">Select Any One</option>
                      <?php foreach ($driver as $driver){ ?>
                       <option value="<?= $driver->name;?>" <?php if(set_value('driver',$data->driver)==$driver->name){echo 'selected="selected"';}?>><?php echo $driver->name;?> </option>
                      <?php }?>
                  </select>  
              </div>
              </div>
          <div class="col-lg-6"> 
            <div class="form-group">
              <label class="control-label">Center</label>
              <select class="form-control" name="center" required="required">
                  <option value="">Select Any One</option>
                  <?php foreach ($center as $center){ ?>
                   <option value="<?= $center->center;?>" <?php if(set_value('center',$data->center)==$center->center){echo 'selected="selected"';}?>><?= $center->center;?></option>
                  <?php }?>
              </select>             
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
    <script>
       $('#login_id').on('change', function () { 
           $.ajax({  
                     url:"<?php echo base_url() ?>index.php/admin/order/user_warehouse",   
                      method:"POST",  
                     data:{[csrfName]: csrfHash,login_id:this.value}, 
                     beforeSend: function() {
                        $('#loader').css('display', 'block');
                      }, 
                     success:function(data){ 
                        $('#loader').css('display', 'none');
                         document.getElementById("pickup_point").innerHTML= data;                         
                     }  
                 }); 
        });
    </script>
     