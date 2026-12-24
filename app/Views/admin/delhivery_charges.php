  <div id="page-wrapper">
     <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title;?></h3>
  	     <div class="clearfix"></div>
  	    <div class="well1 white">
             <?= form_open('admin/weight/delhivery_calc',['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>     
             <div class="col-lg-5">
              <div class="form-group">
                  <label class="control-label">LR No.</label>
                  <input type="text" name="lr"  class="form-control" required="required"/>
              </div>
              </div>       
          <div class="clearfix"></div>
         <div class="col-lg-12">
            <div class="form-group">
               <?= form_submit(['name'=>'importSubmit','value'=>'Find','class'=>'btn btn-primary'])?>
             </div>
         </div>    
          </fieldset>
         <?= form_close();?>
          
             <?php  if(!empty($fetch)){
                  if($fetch=='error'){ echo "<h3>Not Found!</h3>";} else { ?> 
                <table class="table table-responsive table-bordered mt-3" id="report">
                  <tbody>
                      <tr><td width="35%"><b>LR No.</b></td><td><?= $lr;?></td></tr>
                      <tr><td><b>Charged Wt.</b></td><td><?= $fetch[$lr]['charged_wt'];?> KG</td></tr>
                      <tr><td><b>Charged Amt.</b></td><td> <i class="fa fa-inr"></i> <?= $fetch[$lr]['total'];?></td></tr>
                      
                      <tr><td><b>base_freight_charge</b></td><td> <?= $fetch[$lr]['fwd_price_breakup']['base_freight_charge'];?></td></tr>
                      <tr><td><b>fuel_surcharge</b></td><td><?= $fetch[$lr]['fwd_price_breakup']['fuel_surcharge'];?></td></tr>
                      <tr><td><b>insurance_rov</b></td><td> <?= $fetch[$lr]['fwd_price_breakup']['insurance_rov'];?></td></tr>
                      <tr><td><b>oda</b></td><td> FM : <?= $fetch[$lr]['fwd_price_breakup']['oda']['fm'];?>  LM : <?= $fetch[$lr]['fwd_price_breakup']['oda']['lm'];?></td></tr>
                      <tr><td><b>fm</b></td><td> <?= $fetch[$lr]['fwd_price_breakup']['fm'];?></td></tr>
                      <tr><td><b>lm</b></td><td><?= $fetch[$lr]['fwd_price_breakup']['lm'];?></td></tr>
                      <tr><td><b>green</b></td><td> <?= $fetch[$lr]['fwd_price_breakup']['green'];?></td></tr>
                      
                      <tr><td><b>pre_tax_freight</b></td><td><?= $fetch[$lr]['fwd_price_breakup']['pre_tax_freight'];?></td></tr>
                      <tr><td><b>gst</b></td><td><?= $fetch[$lr]['fwd_price_breakup']['gst'];?></td></tr>
                      <tr><td><b>other_handling_charges</b></td><td> <?= $fetch[$lr]['fwd_price_breakup']['other_handling_charges'];?></td></tr>
                      <tr><td><b>demurrage</b></td><td> <?= $fetch[$lr]['fwd_price_breakup']['meta_charges']['demurrage'];?></td></tr>
                      <tr><td><b>to_pay</b></td><td> <?= $fetch[$lr]['fwd_price_breakup']['meta_charges']['to_pay'];?></td></tr>
                      <tr><td><b>add_man_pwr</b></td><td> <?= $fetch[$lr]['fwd_price_breakup']['meta_charges']['add_man_pwr'];?></td></tr>
                      <tr><td><b>sp_dlv_area</b></td><td> <?= $fetch[$lr]['fwd_price_breakup']['meta_charges']['sp_dlv_area'];?></td></tr>
                      <tr><td><b>cod</b></td><td> <?= $fetch[$lr]['fwd_price_breakup']['meta_charges']['cod'];?></td></tr>
                  </tbody>
              </table>   
            <?php } }?>   
      </div>
    </div>