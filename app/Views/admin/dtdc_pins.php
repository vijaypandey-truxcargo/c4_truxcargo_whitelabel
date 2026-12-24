<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">  DTDC Pincode</h3>
          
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
            <label>Import B2B  Pincode</label>
                <?= form_open_multipart('admin/pincode/import_dtdc');?> 
              <div class="col-lg-6">  <input type="file" name="file" /></div>
                <div class="col-lg-6">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
            <?= form_close();?>
                
                <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr><th>Pincode</th><th>City</th><th>State</th><th>Zone</th><th>ODA</th><th>KM</th><th>TAT</th></tr>
                          </thead>
                          <tbody>
                             <tr><td>110085</td><td>Delhi</td><td>Delhi</td><td>N1</td><td>No</td><td>45</td><td>3</td> </tr>
                          </tbody>
                        </table>
                      </div> 
        </div>
         <div class="col-md-6" id="importFrm1" style="margin:20px 0 40px">
            <label>Import B2C Pincode</label>
                <?= form_open_multipart('admin/pincode/import_dtdc_b2c');?> 
              <div class="col-lg-6">  <input type="file" name="file" /></div>
                <div class="col-lg-6">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
            <?= form_close();?>
                <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr><th>Pincode</th><th>City</th><th>State</th><th>FM</th><th>LM</th></tr>
                          </thead>
                          <tbody>
                             <tr><td>110085</td><td>Delhi</td><td>Delhi</td><td>Yes</td><td>No</td> </tr>
                          </tbody>
                        </table>
                      </div> 
        </div>

        <div class="bs-example4" data-example-id="contextual-table" >
                <?= form_open('admin/pincode/dtdc');?> 
                <div class="col-lg-4">
                      <input type='text' name='pincode'  placeholder='Search By Pincode' class='form-control' required="required">
                  </div>
                  <div class="col-lg-4">
                      <input type='submit' name='submit' value='Search' class="btn btn-danger">
                  </div>
            <?= form_close();?>
              <table class="table table-responsive" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Pincode</th>
                          <th> City</th>
                          <th> State</th>
                          <th>Zone</th>
                          <th> ODA</th> 
                          <th>KM</th>
                          <th>TAT</th>
                          <th>B2C FM</th>
                          <th>B2C LM</th>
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
                          <td><?= $key->city; ?></td>
                          <td><?= $key->state; ?></td>                          
                          <td><?= $key->zone;?></td>
                          <td><?= $key->oda; ?></td>
                          <td><?= $key->km; ?></td>
                          <td><?= $key->tat; ?></td>
                        <td><?= $key->fm; ?></td>
                        <td><?= $key->lm; ?></td>
                            <td width="18%"> <?php if(in_array("Add Pincode", $GLOBALS['permission'])){ 
                             echo form_open('admin/pincode/delete_dtdc',['onsubmit'=>'return validate(this);']),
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
  