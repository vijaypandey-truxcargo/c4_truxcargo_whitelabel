  <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Discount/LM Charges</h3>
            <?= anchor('admin/wallet/ ','View Wallet',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open('admin/wallet/insert_charge',['class'=>'form-floating']) ?><?= csrf_field() ?>              
          <fieldset> 
              <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">LR No</label>
              <input type="text" name="lrnum" required="required" class="form-control">                 
             </div>
             </div>
              <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Charges Type</label>
              <select name="charge" required="required" class="form-control">
                  <option value="">Select Any One</option>
                  <option value="Discount" <?php if(set_value('type')=='Discount'){ echo 'selected="selected"';}?>>Discount</option>
                  <option value="LM" <?php if(set_value('type')=='LM'){ echo 'selected="selected"';}?>>LM</option>
            </select>
             </div>
              </div>
               <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Amount</label>
              <input type="text" name="amount" required="required" class="form-control" onkeyup="checkInput(this)">                 
             </div>
             </div>
              <div class="col-lg-12">
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Apply ','class'=>'btn btn-primary'])?>
             </div>
             </div>
          </fieldset>
         <?= form_close();?>
         <hr>
         <fieldset>  
             <h3>Refund FM Charges</h3>
             <div class="col-lg-5">
                <?= form_open_multipart('admin/wallet/fm_charge',['class'=>'form-floating','autocomplete'=>'off']) ?><?= csrf_field() ?>              
                    <div class="form-group">
                         <label class="control-label">CSV File</label>
                         <input type="file" name="file"  class="form-control"/>
                    </div>
                    
                    <div class="form-group mt-4">
                         <?= form_submit(['name'=>'importSubmit','value'=>'Import','class'=>'btn btn-primary'])?>
                    </div>                
                <?= form_close();?>
            </div>                    
                    <div class="col-lg-5">
                      <div class="form-group float-right">
                        <label class="control-label">Sample</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr><th>LR Number</th></tr>
                          </thead>
                          <tbody>
                             <tr><td>245943319</td> </tr>
                          </tbody>
                        </table>
                      </div> 
                    </div>   
                </fieldset>
      </div>
    </div>
     