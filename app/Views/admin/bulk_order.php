  <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Bulk Order</h3>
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
            <?php if($panel=='B2B') { $action='admin/order/save_upload_order';?> 
              <a href="<?= base_url('backend/sample1.csv');?>" class="pull-right btn btn-warning" download>Download Sample</a>
              <?php if (!empty($result_available)): ?>
                  <a href="<?= site_url('admin/order/bulk_lr_result') ?>" class="btn btn-success pull-right" style="margin-right:8px">Download Import Result</a>
                  <?php if (session()->getFlashdata('bulk_auto_download')): ?>
                      <script>$(function(){window.location.href=<?= json_encode(site_url('admin/order/bulk_lr_result')) ?>;});</script>
                  <?php endif; ?>
              <?php endif; ?>
           <?php } else { $action='admin/orderb2c/upload_order';?>
                <a href="<?= base_url('backend/Sample-B2C.csv');?>" class="pull-right btn btn-primary btn-sm" download>Download Sample</a>
           <?php }?>
              <div class="well1 white">
             
            <?= form_open_multipart($action ,['class'=>'form-floating','autocomplete'=>'off'])?><?= csrf_field() ?>              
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
                  <input type="file" name="file" class="form-control" accept=".csv,text/csv" required/>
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
     $(function(){
         $('#login_id').select2({width:'100%'});
         if ($('#pickup_point').length) {
             $('#login_id').on('change',function(){
                 $.post(<?= json_encode(site_url('admin/order/user_warehouse')) ?>,{[csrfName]:csrfHash,login_id:this.value},function(data){
                     $('#pickup_point').html(data);
                 });
             });
         }
     });</script>
             