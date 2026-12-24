  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Bulk Order</h3>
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
            <?php if($panel=='B2B') { $action='admin/order/save_upload_order';?> 
              <a href="<?= base_url('backend/sample1.csv');?>" class="pull-right btn btn-warning" download>Download Sample</a>
           <?php } else { $action='admin/orderb2c/upload_order';?>
                <a href="<?= base_url('backend/Sample-B2C.csv');?>" class="pull-right btn btn-primary btn-sm" download>Download Sample</a>
           <?php }?>
              <div class="well1 white">
             
            <?= form_open_multipart($action ,['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>     
               <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">UserID</label>
                  <select class="form-control" name="login_id" id="login_id">
                        <option value="">Select User</option>
                         <?php foreach ($login as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(set_value('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>   
              </div>
                <?php if($panel=='B2C') {?>
                   <div class="form-group">
                      <label class="control-label mb-1">Pickup Point <span class="red">*</span></label>
                      <select name="pickup_point" id="pickup_point" class="form-control" required="required">
                          <option value="">Please select</option>
                      </select>
                  </div>
              <?php }?>   
                   
              </div>
              
            <div class="col-lg-5">
              <div class="form-group">
                  <label class="control-label">CSV  File</label>
                  <input type="file" name="file"  class="form-control"/>
              </div>
              </div>       
            
         <div class="clearfix"></div>
         <div class="col-lg-12">
            <div class="form-group">
               <?= form_submit(['name'=>'importSubmit','value'=>'Import','class'=>'btn btn-primary'])?>
             </div>
         </div>    
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
            <div class="loader" id="loader"><img src="<?= base_url('assets/images/loading.gif');?>"></div>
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
             