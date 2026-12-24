<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">  Oxygen Pincode</h3>
 	  <div class="clearfix"></div>
          <div class="row">
              <div class="col-lg-12">
          <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
          </div>
  
	 
        <div class="col-md-6" id="importFrm1" style="margin:20px 0 40px">
            <label>Import Pincode</label>
             
            <?= form_open_multipart('admin/support/import_oxygen');?>
                <div class="col-lg-6">  <input type="file" name="file" /></div>
                <div class="col-lg-6">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
            <?= form_close();?>
        </div>
          <div class="col-lg-6 mb-4">
                      <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr><th>Pincode</th><th>Zone</th><th>State</th><th>ODA</th></tr>
                          </thead>
                          <tbody>
                             <tr><td>110085</td><td>North</td><td>Delhi</td><td>DIR/No</td> </tr>
                              <tr><td>124132</td><td>North</td><td>Haryana</td><td>ODA</td> </tr>
                          </tbody>
                        </table>
                      </div> 
                    </div> 
          <div class="clearfix"></div>
        <div class="bs-example4" data-example-id="contextual-table" >
            
             <?= form_open('admin/support/oxygen');?>
            <div class="col-lg-4">
                      <input type='text' name='pincode'  placeholder='Search By Pincode' class='form-control' required="required">
                  </div>
                  <div class="col-lg-4">
                      <input type='submit' name='submit' value='Search' class="btn btn-danger">
                  </div>
             <?= form_close();?>
            <?= form_open('admin/support/report',['target'=>'_blank'])?>
                     <input type="hidden" name="table" value="oxygen">
                     <button class="btn btn-default pull-right" style="margin-bottom: 12px" type="submit"><i class="fa fa-download"></i> All Data</button>
            <?= form_close();?>
              <table class="table table-responsive" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Pincode</th>
                          <th> Zone</th>
                          <th> State</th>
                          <th> ODA</th>
                           <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php 
               if(empty($count)){ $count =0;} else {$count=$count;}
               foreach ($code as $key):   $count++;
          ?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $key->pincode; ?></td>
                          <td><?= $key->zone; ?></td>
                          <td><?= $key->state; ?></td>
                          <td><?= $key->oda; ?></td>                          
                     
                            <td width="18%"> <?php if(in_array("Add Pincode", $GLOBALS['permission'])){ 
                             echo form_open('admin/support/delete_oxygen',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger']),
                            form_close(); }?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
  