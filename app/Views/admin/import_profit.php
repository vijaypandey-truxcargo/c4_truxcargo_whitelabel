<div class="master-page clearfix">
    <div class="col-md-12 graphs">
	<div class="xs">
  	    <h3 class="pull-left"><?= $page_title;?> </h3>
            <?php echo anchor('admin/profit/','Profit & Loss',['class'=>'btn btn-primary pull-right']);?>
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
            <?= form_open_multipart('admin/profit/import_list',['class'=>'form-floating','autocomplete'=>'off']) ?><?= csrf_field() ?>              
             <fieldset>  
                 <h4>B2B P&L</h4>
              <div class="col-lg-5">
                <div class="form-group">
                  <label class="control-label">Month</label>
                  <select name="month" class="form-control" required="">
                      <option value="">Select Any One</option>
                      <?php $m = date('Y-m', strtotime("-5 month"));for($i=0;$i<12;$i++){ $month = date('Y-m', strtotime("+$i month $m"));?>
                      <option value="<?= $month;?>"><?= date('M Y',strtotime($month));?></option>
                      <?php }?>
                  </select>    
              </div>
              </div> 
             <div class="col-lg-5">
              <div class="form-group">
                  <label class="control-label">CSV File</label>
                  <input type="file" name="file"  class="form-control"/>
              </div>
              </div>       
          
         <div class="col-lg-2">
            <div class="form-group mt-4">
               <?= form_submit(['name'=>'importSubmit','value'=>'Import','class'=>'btn btn-primary'])?>
             </div>
         </div>    
          </fieldset>
         <?= form_close();?> 
                
                <div class="col-lg-5 mb-4">
                      <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr><th>LR No</th><th>Weight(Kg)</th><th>Charged Amount</th></tr>
                          </thead>
                          <tbody>
                             <tr><td>253910358</td><td>50</td><td>2840</td> </tr>
                          </tbody>
                        </table>
                      </div> 
                    </div> 
                <div class="clearfix"></div>
                <hr>   
         <?= form_open_multipart('admin/profit/import_b2c',['class'=>'form-floating','autocomplete'=>'off']) ?><?= csrf_field() ?>              
             <fieldset>  
                 <h4>B2C P&L</h4>
              <div class="col-lg-5">
                <div class="form-group">
                  <label class="control-label">Month</label>
                  <select name="month" class="form-control" required="">
                      <option value="">Select Any One</option>
                      <?php $m = date('Y-m', strtotime("-5 month"));for($i=0;$i<12;$i++){ $month = date('Y-m', strtotime("+$i month $m"));?>
                      <option value="<?= $month;?>"><?= date('M Y',strtotime($month));?></option>
                      <?php }?>
                  </select>    
              </div>
              </div> 
             <div class="col-lg-5">
              <div class="form-group">
                  <label class="control-label">CSV File</label>
                  <input type="file" name="file"  class="form-control"/>
              </div>
              </div>       
         <div class="col-lg-2">
            <div class="form-group mt-4">
               <?= form_submit(['name'=>'importSubmit','value'=>'Import','class'=>'btn btn-primary'])?>
             </div>
         </div>    
          </fieldset>
         <?= form_close();?> 
                <div class="col-lg-5 mb-4">
                      <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr><th>AWB No</th><th>Charged Amount</th></tr>
                          </thead>
                          <tbody>
                             <tr><td>4975253910358</td><td>84.6</td> </tr>
                          </tbody>
                        </table>
                      </div> 
                    </div> 
                <div class="clearfix"></div>
          <?php if(!empty($order)){?> 
               
                <table class="table table-responsive table-bordered mt-3" id="report">
                  <thead>
                      <tr> <th>#</th> <th>Tracking No.</th> <th>Info</th></tr>
                  </thead>
                  <tbody>
               <?php $count =0; foreach ($order as $order):   $count++;?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $order['lr']; ?></td>
                          <td><?= $order['reason']; ?></td>
                       </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>   
            <?php }?> 
      </div>
    </div>
         
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
