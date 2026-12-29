  <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title;?></h3>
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
            <?= form_open_multipart('admin/remittance/save_remit',['class'=>'form-floating','autocomplete'=>'off']) ?><?= csrf_field() ?>              
            <fieldset>     
             <div class="col-lg-5">
                 <h4 class="text-success">For Remittance</h4>
                <div class="form-group">
                  <label class="control-label">CSV File</label>
                  <input type="file" name="file"  class="form-control"/>
                </div>
              </div> 
              <div class="col-lg-3"></div>
              <div class="col-lg-4">
                 <div class="form-group">
                  <label class="control-label">Sample</label>
                  <table class="table table-bordered pull-right table-striped">
                      <thead>
                          <tr>
                              <th>Remittance No.</th>
                              <th>Transaction ID</th>
                          </tr>
                      </thead>
                      <tbody>
                          <tr>
                              <td>TR120309</td>
                              <td>S1444183</td>
                          </tr>
                      </tbody>
                  </table>
                </div> 
              </div>
          <div class="clearfix"></div>
         <div class="col-lg-12">
            <div class="form-group">
               <?= form_submit(['name'=>'importSubmit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
         </div>    
          </fieldset>
         <?= form_close();?>
        <hr>
        <?= form_open_multipart('admin/wallet/import_wallet',['class'=>'form-floating','autocomplete'=>'off']) ?><?= csrf_field() ?>              
            <fieldset>     
             <div class="col-lg-5">
                 <h4 class="text-success">For Wallet</h4>
                <div class="form-group">
                  <label class="control-label">CSV File</label>
                  <input type="file" name="file"  class="form-control"/>
                </div>
                <div class="form-group">
                   <?= form_submit(['name'=>'importSubmit','value'=>'Import','class'=>'btn btn-primary'])?>
                </div>
              </div> 
              <div class="col-lg-2"></div>
              <div class="col-lg-5">
                 <div class="form-group">
                  <label class="control-label">Sample</label>
                  <table class="table table-bordered pull-right table-striped">
                      <thead>
                          <tr>
                              <th>User ID</th>
                              <th>Particulars</th>
                              <th>Transaction ID</th>
                              <th>Amount</th>
                          </tr>
                      </thead>
                      <tbody>
                          <tr>
                              <td>TRUXCARGO1</td>
                              <td>Wallet Recharge</td>
                              <td>pay_jh88ewdh</td>
                              <td>300</td>
                          </tr>
                          <tr>
                              <td>TRUXCARGO1</td>
                              <td>Debit</td>
                              <td>876543</td>
                              <td>-270</td>
                          </tr>
                      </tbody>
                  </table>
                </div> 
              </div>
          <div class="clearfix"></div>        
          </fieldset>
         <?= form_close();?>
         <hr>
            <fieldset>     
             <div class="col-lg-5">
                 <h4 class="text-primary">COD Remittance Notification</h4>                 
                <div class="form-group">
                    <?= form_open('admin/remittance/remittance_notification/remittance') ?><?= csrf_field() ?><button class="btn btn-warning">Send Notification</button><?= form_close() ?>
                </div>
              </div> 
              <div class="col-lg-2"></div>
              <div class="col-lg-5">
                 <h4 class="text-primary">Franchise Remittance  Notification</h4>                 
                <div class="form-group">
                    <?= form_open('admin/remittance/remittance_notification/remittance_franchise') ?><?= csrf_field() ?><button class="btn btn-warning">Send Notification</button><?= form_close() ?>
                </div>
              </div>  
          <div class="clearfix"></div>        
          </fieldset>
      </div>
    </div>
     
     
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
