  <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title?></h3>
            <?= anchor('admin/order/warehouse/all','All Warehouse',['class'=>'btn btn-success pull-right']);?>
		<div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
	 <div class="clearfix"></div>
  	    <div class="well1 white">
            <?= form_open("admin/order/update_warehouse/{$data->id}",['class'=>'form-floating'])?><?= csrf_field() ?>              
           <fieldset> 
              <div class="col-lg-6">
                 <div class="form-group">
                    <label class="control-label">Warehouse Name</label>
                     <?= form_input(['name'=>'nickname', 'class'=>'form-control1 disabled', 'value'=>set_value('nickname',$data->nickname),'readonly'=>'readonly']);?>             
                 </div>
               </div>
               <div class="col-lg-6">
                 <div class="form-group">
                    <label class="control-label"> Name</label>
                     <?= form_input(['name'=>'name', 'class'=>'form-control1', 'value'=>set_value('name',$data->name),'required'=>'required']);?>             
                 </div>
               </div>
               <div class="col-lg-6">
                 <div class="form-group">
                    <label class="control-label"> Phone</label>
                     <?= form_input(['name'=>'phone', 'class'=>'form-control1', 'value'=>set_value('phone',$data->phone),'required'=>'required']);?>             
                 </div>
               </div>
               <div class="col-lg-6">
                 <div class="form-group">
                    <label class="control-label"> Pincode</label>
                     <?= form_input(['name'=>'pincode', 'class'=>'form-control1', 'value'=>set_value('pincode',$data->pincode),'required'=>'required']);?>             
                 </div>
               </div>
               <div class="col-lg-6">
                 <div class="form-group">
                    <label class="control-label"> City</label>
                     <?= form_input(['name'=>'city', 'class'=>'form-control1', 'value'=>set_value('city',$data->city),'required'=>'required']);?>             
                 </div>
               </div>
               <div class="col-lg-6">
                 <div class="form-group">
                    <label class="control-label"> State</label>
                     <?= form_input(['name'=>'state', 'class'=>'form-control1', 'value'=>set_value('state',$data->state),'required'=>'required']);?>             
                 </div>
               </div>
               <div class="col-lg-12">
                 <div class="form-group">
                    <label class="control-label"> Address</label>
                     <?= form_input(['name'=>'address', 'class'=>'form-control1', 'value'=>set_value('name',$data->address),'required'=>'required']);?>             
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
                     url:"<?= site_url('admin/order/user_warehouse') ?>",   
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
     