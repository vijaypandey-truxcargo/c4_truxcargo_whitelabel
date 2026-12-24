
<div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Update Address</h3>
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
                    
          <fieldset> 
              <?= form_open('admin/order/update_address',['class'=>'form-floating'])?>      
             
              <div class="col-lg-6"> 
                  <div class="form-group">
                      <label class="control-label mb-1">LR No <span class="red">*</span></label>
                      <input  name="lrnum" type="text" onKeyUp="checkInput(this);" class="form-control" required="required">
                  </div>
              </div>
              <div class="col-lg-6"> 
                  <div class="form-group">
                      <label class="control-label mb-1">Company</label>
                      <input  name="company" type="text" class="form-control">
                  </div>
              </div>
              <div class="col-lg-6"> 
                  <div class="form-group">
                      <label class="control-label mb-1">Consignee Name <span class="red">*</span></label>
                      <input  name="name" type="text" class="form-control" required="required">
                  </div>
              </div>
              <div class="col-lg-6"> 
                  <div class="form-group">
                      <label class="control-label mb-1">Phone <span class="red">*</span></label>
                      <input  name="phone" type="text" onKeyUp="checkInput(this);" class="form-control" required="required">
                  </div>
              </div>
              <div class="col-lg-6"> 
                  <div class="form-group">
                      <label class="control-label mb-1">Address <span class="red">*</span></label>
                      <input  name="address" type="text" class="form-control" required="required">
                  </div>
              </div>
              <div class="col-lg-6"> 
                  <div class="form-group">
                      <label class="control-label mb-1">Pincode <span class="red">*</span></label>
                      <input  name="pincode" type="text" class="form-control" required="required">
                  </div>
              </div>
              <div class="col-lg-6"> 
                  <div class="form-group">
                      <label class="control-label mb-1">City <span class="red">*</span></label>
                      <input  name="city" type="text" class="form-control" required="required">
                  </div>
              </div>
              <div class="col-lg-6"> 
                  <div class="form-group">
                      <label class="control-label mb-1">State <span class="red">*</span></label>
                      <input  name="state" type="text" class="form-control" required="required">
                  </div>
              </div>
              
              
               <div class="clearfix"></div>
              <div class="col-lg-6">         
                  <div class="form-group">
                   <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary','id'=>'submit'])?>
                  </div>    
             </div>
                <?= form_close();?>
          </fieldset>
                 
      </div>
         
         
    </div>
   <div class="clearfix"></div>          
    
     