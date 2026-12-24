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
            <fieldset> 
              <div class="col-lg-6"> 
                <?= form_open('admin/weight/topay_weight',['class'=>'form-floating'])?>      
                  <div class="form-group">
                      <label class="control-label mb-1">LR No <span class="red">*</span></label>
                      <input  name="lrnum" type="text" onKeyUp="checkInput(this);"  placeholder="Enter Lr No" class="form-control" required="required">
                  </div>
                  <div class="form-group">
                      <label class="control-label">New Payment Mode</label>
                      <select name="d_mode" id="d_mode"  class="form-control">
                          <option value="To-Pay">To-Pay</option> 
                          <option value="Franchise-ToPay">Franchise-ToPay</option> 
                      </select>     
                  </div> 
                  <div class="form-group" id="cod">
                      <label class="control-label"> COD/To-Pay Amount</label>
                      <?= form_input(['name'=>'amount','id'=>'amount', 'class'=>'form-control1', 'value'=>set_value('amount'),'required'=>'required']);?>             
                  </div>
                  <div class="form-group" id="pro">
                       <label class="control-label"> Profit Amount</label>
                       <?= form_input(['name'=>'profit', 'id'=>'profit', 'class'=>'form-control1', 'value'=>set_value('profit')]);?>             
                  </div>
                  <div class="form-group">
                   <?= form_submit(['name'=>'submit','value'=>'Submit','class'=>'btn btn-primary'])?>
                  </div> 
                 <?= form_close();?>  
              </div>
            </fieldset>
               <div class="clearfix"></div>   
               <hr>
                <h3 class="pull-left">B2C Cases</h3>
                 <div class="clearfix"></div>   
              <fieldset> 
              <div class="col-lg-6"> 
                <?= form_open('admin/weight/topay_weight_b2c',['class'=>'form-floating'])?>      
                  <div class="form-group">
                      <label class="control-label mb-1">AWB No <span class="red">*</span></label>
                      <input  name="awb" type="text" onKeyUp="checkInput(this);"  placeholder="Enter AWB No" class="form-control" required="required">
                  </div>
                  <div class="form-group">
                      <label class="control-label">New Payment Mode</label>
                      <select name="d_mode" id="d_mode"  class="form-control">
                          <option value="To-Pay">To-Pay</option> 
                          <option value="Franchise-ToPay">Franchise-ToPay</option> 
                      </select>     
                  </div> 
                  <div class="form-group" id="cod">
                      <label class="control-label"> COD/To-Pay Amount</label>
                      <?= form_input(['name'=>'amount','id'=>'amount', 'class'=>'form-control1', 'value'=>set_value('amount'),'required'=>'required']);?>             
                  </div>
                  <div class="form-group" id="pro">
                       <label class="control-label"> Profit Amount</label>
                       <?= form_input(['name'=>'profit', 'id'=>'profit', 'class'=>'form-control1', 'value'=>set_value('profit')]);?>             
                  </div>
                  <div class="form-group">
                   <?= form_submit(['name'=>'submit','value'=>'Submit','class'=>'btn btn-primary'])?>
                  </div> 
                 <?= form_close();?>  
              </div>
            </fieldset>  
          </div>
    </div>
   <div class="clearfix"></div>          
    