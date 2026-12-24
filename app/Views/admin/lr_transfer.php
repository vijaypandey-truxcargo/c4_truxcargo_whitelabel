<div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title;?></h3>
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
            <?= form_open('admin/activity/lr_transfer',['class'=>'form-floating'])?>              
          <fieldset> 
              <div class="col-lg-6">
                  <div class="form-group">
                      <label class="control-label"> Customer</label>
                      <select name="login_id" id="login_id" class="form-control" required="required">
                          <option value=""> Select Any One</option>
                          <?php foreach ($key as $key):?>
                           <option value="<?= $key->id;?>" <?php if(set_value('login_id')==$key->id){ echo 'selected="selected"';}?>><?= $key->first;?> <?= $key->last;?> (<?= $key->username;?>)</option>
                          <?php endforeach; ?>
                      </select>
                  </div>
               </div> 
              <div class="col-lg-6"> 
                  <div class="form-group">
                      <label class="control-label mb-1">Pickup Point <span class="red">*</span></label>
                      <select name="pickup_point" id="pickup_point" class="form-control" required="required">
                          <option value="">Please select</option>
                      </select>
                  </div>
              </div><div class="clearfix"></div>  
               
              <div class="col-lg-6"> 
                  <div class="form-group">
                      <label class="control-label mb-1">LR No <span class="red">*</span></label>
                      <input  name="lrnum" type="text" onKeyUp="checkInput(this);"  placeholder="Enter Lr No" class="form-control" required="required">
                  </div>
              </div>
               <div class="clearfix"></div>
                <div class="col-lg-6">         
                  <div class="form-group">
                   <?= form_submit(['name'=>'submit','value'=>'Submit','class'=>'btn btn-primary'])?>
                  </div>    
               </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
   <div class="clearfix"></div>          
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
     