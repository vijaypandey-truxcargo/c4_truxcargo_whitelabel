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
          <fieldset>  
            <div class="col-lg-5">
                  <?= form_open_multipart('admin/activity/import_penalty',['class'=>'form-floating','autocomplete'=>'off'])?><?= csrf_field() ?>     
              <div class="form-group">
                  <label class="control-label">CSV File</label>
                  <input type="file" name="file"  class="form-control"/>
              </div>
               <div class="form-group">
                 <?= form_submit(['name'=>'importSubmit','value'=>'Import','class'=>'btn btn-primary'])?>
              </div>
               <?= form_close();?>
             </div>       
          
             <div class="col-lg-1"></div>   
             <div class="col-lg-6">
                <label class="control-label">Sample</label>
                <table class="table table-bordered pull-right table-striped">
                      <thead>
                          <tr>
                              <th>UserID</th>  
                              <th>Reason</th> 
                              <th>Transaction Id</th>  
                          </tr>
                      </thead>
                      <tbody>
                          <tr>
                              <td>TRUXCARGO1992</td>
                              <td>Reason of pickup fail</td>
                              <td>awb/lr no/pur</td>
                          </tr>
                      </tbody>
                       
                  </table>
            </div>  
          </fieldset>
        
      </div>
    </div>
     
      
     