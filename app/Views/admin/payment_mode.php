<style>.select2-container{  width: 100% !important;  max-width: 100% !important;}   </style>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
      <div class="xs">
        <h3 class="pull-left">Change Payment Mode</h3>
 	<div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                <div class="alert alert-dismissible <?= esc($error_class,'attr');?>"> <strong><?= esc($error);?></strong> </div>
                <?php endif;?>
        </div>
	<div class="clearfix"></div>
  	  <div class="well1 white">
            <div class="row">
              <div class="col-lg-5">  
                <?= form_open('admin/order/change_payment',['class'=>'form-floating'])?><?= csrf_field() ?>              
                  <fieldset>
                      <div class="form-group">
                          <label class="control-label">LR No.</label>
                          <?= form_input(['name'=>'lr', 'class'=>'form-control1', 'value'=>set_value('lr'),'required'=>'required', 'onkeyup'=>'checkInput(this)']);?>             
                      </div>
                      <div class="form-group">
                          <label class="control-label">New Payment Mode</label>
                          <select name="d_mode" id="d_mode"  class="form-control">
                              <option value="Prepaid">Prepaid</option>  
                              <option value="CoD">COD</option> 
                          </select>     
                      </div> 
                      <div class="form-group" id="cod" style="display: none;">
                          <label class="control-label"> COD</label>
                          <?= form_input(['name'=>'amount','id'=>'amount', 'class'=>'form-control1', 'value'=>set_value('amount'),'type'=>'number','min'=>'0.01','step'=>'0.01']);?>             
                      </div>
                      <div class="form-group">
                          <?= form_submit(['name'=>'submit','value'=>'Save','class'=>'btn btn-primary'])?>
                      </div>
                  </fieldset>
                <?= form_close();?>
              </div>
                <div class="col-md-6 col-lg-offset-1">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title"> Import</strong>
                            <a href="<?= base_url('backend/payment_mode.csv');?>" class="pull-right" download>Download Sample</a>
                        </div>
                         <div class="card-body">
                    <label> Import CSV File</label>
                    <?= form_open_multipart('admin/order/import_mode')?><?= csrf_field() ?> 
                      <div class="form-group">
                          <input type="file" name="file" class="form-control" accept=".csv,text/csv" required />        
                      </div>
                    <div class="form-group">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
                    <?= form_close();?>
                </div></div></div>
            </div>
          </div>
      </div>
 <script>
     $('#d_mode').on('change', function () { 
         if (this.value === 'Prepaid'){$('#cod').css('display', 'none');  $("#amount").removeAttr("required");} 
         else { $('#cod').css('display', 'block'); $("#amount").attr("required","required"); }
     });
 </script>    
     