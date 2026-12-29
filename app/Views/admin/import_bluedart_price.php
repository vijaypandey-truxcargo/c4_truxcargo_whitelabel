  <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add Matrix List</h3>
            <?= anchor('admin/price/bluedart','View Matrix',['class'=>'btn btn-success pull-right']);?>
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
            <div class="well1 white">
                <?= form_open_multipart('admin/price/import_save',['class'=>'form-floating','autocomplete'=>'off'])?><?= csrf_field() ?>              
              <fieldset>     
                  <div class="col-lg-6">
                  <div class="form-group">
                      <label class="control-label" for="bd-vendor">Vendor account</label>
                      <select name="vendor_id" id="bd-vendor" class="form-control" required>
                          <option value="">Select vendor account</option>
                          <?php foreach ($vendors as $vendor): ?>
                          <option value="<?= (int)$vendor->id ?>"><?= esc($vendor->name.' - '.$vendor->code) ?></option>
                          <?php endforeach; ?>
                      </select>
                  </div></div><div class="col-lg-6"><div class="form-group">
                      <label class="control-label" for="bd-mode">Mode</label>
                      <select name="mode" id="bd-mode" class="form-control" required>
                          <option value="">Select mode</option>
                          <option value="SURFACE">Surface</option>
                          <option value="APEX">APEX</option>
                          <option value="DP">DP</option>
                      </select>
                  </div>
                  </div>
                  <div class="col-lg-6">
                  <div class="form-group">
                      <label class="control-label">UserID</label>
                      <select class="form-control" name="login_id" >
                              <option value="" <?php if(session()->get('login_id')==''){echo 'selected="selected"';}?>>All</option>
                            <?php foreach ($user as $key){ ?>
                              <option value="<?php echo $key->id;?>" <?php if(set_value('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                            <?php }?>
                          </select>  
                  </div>
                  </div>
                <div class="col-lg-5">
                  <div class="form-group">
                      <label class="control-label">CSV Price File</label>
                      <input type="file" name="file"  class="form-control"/>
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
                    
              <div class="col-lg-12 mb-4">
                    <div class="form-group">
                      <label class="control-label">Sample Format</label>
                      <table class="table table-bordered pull-right table-striped">
                        <thead>
                            <tr>
                              <th>Zone</th>
                              <th>C2</th>
                              <th>E2</th>
                              <th>N2</th>
                              <th>O2</th>
                              <th>S2</th>
                              <th>W2</th>
                              <th>JK</th>
                              <th>ES</th>
                              <th>NE</th>
                              <th>NT</th>
                              <th>ST</th>
                              <th>WS</th>                              
                            </tr>
                        </thead>
                        <tbody>
                              <tr><td><b>C2</b></td><td>5.6</td><td>5.6</td><td>10.1</td><td>11.5</td><td>14.6</td><td>19.6</td><td>0.0</td><td>0.0</td><td>0.0</td><td>0.0</td>0.0<td>0.0</td>0.0<td>0.0</td></tr>
                              <tr><td><b>JK</b><td>0.0</td><td>0.0</td><td>0.0</td><td>0.0</td><td>0.0</td><td>0.0</td></td>0.0<td>5.6</td><td>5.6</td><td>9.5</td><td>9.5</td><td>11.8</td><td>16.8</td></tr> 
                        </tbody>
                      </table>
                    </div> 
                  </div> 
            </div>
    </div>
     
      
     
<script>
$(function(){ if ($.fn.select2) $('select[name="login_id"],select[name="panel"],select[name="vendor_id"]').each(function(){ if(!$(this).hasClass('select2-hidden-accessible')) $(this).select2({width:'100%'}); }); });
</script>
</div></div>