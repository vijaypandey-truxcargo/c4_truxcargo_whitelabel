<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title;?></h3>
          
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
            <label>Import Air(Apex) Pincode</label>
                <?= form_open_multipart('admin/pincode/import_bluedart');?> 
              <div class="col-lg-7">  <input type="file" name="file" /></div>
                <div class="col-lg-5">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
            <?= form_close();?>
                <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr><th>Pincode</th><th>State</th><th>ODA</th><th>Code</th><th>Code1</th><th>Distance</th></tr>
                          </thead>
                          <tbody>
                              <tr><td>110085</td><td>Delhi</td><td>NO</td><td>DEL</td><td>DEL</td><td>0</td> </tr>
                             <tr><td>382715</td><td>Gujarat</td><td>EDL</td><td>GUJ</td><td>GUJ</td><td>112</td> </tr>
                          </tbody>
                        </table>
                      </div> 
        </div>
           <div class="col-md-6" id="importFrm1" style="margin:20px 0 40px">
            <label>Import Surface Pincode</label>
                <?= form_open_multipart('admin/pincode/surface_bluedart');?> 
              <div class="col-lg-7">  <input type="file" name="file" /></div>
                <div class="col-lg-5">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
            <?= form_close();?>
                
        </div>

        <div class="bs-example4" data-example-id="contextual-table" >
            <div class="clearfix"></div>
                <?= form_open('admin/pincode/bluedart');?> 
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
                          <th> State</th> 
                          <th> SFC</th> 
                          <th> AIR</th>
                          <th>ODA SFC</th> 
                          <th>ODA AIR</th>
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
                          <td><?= $key->state; ?></td>
                          <td><?= $key->sfc; ?></td>
                          <td><?= $key->air; ?></td>
                          <td><?= $key->oda_sfc; ?></td>
                          <td><?= $key->oda_air; ?></td>
                            <td width="18%"> <?php if(in_array("Add Pincode", $GLOBALS['permission'])){ 
                             echo form_open('admin/pincode/delete_bluedart',['onsubmit'=>'return validate(this);']),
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
  