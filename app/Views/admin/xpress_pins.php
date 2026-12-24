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
            <label>Import Pickup Pincode</label>
                <?= form_open_multipart('admin/pincode/import_xpress');?> 
            <input type="hidden" name="type" value="fm">
              <div class="col-lg-7">  <input type="file" name="file" /></div>
                <div class="col-lg-5">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
            <?= form_close();?>
        </div>
        
          <div class="col-md-6" id="importFrm1" style="margin:20px 0 40px">
            <label>Import Destination Pincode</label>
                <?= form_open_multipart('admin/pincode/import_xpress');?> 
            <input type="hidden" name="type" value="lm">
              <div class="col-lg-7">  <input type="file" name="file" /></div>
                <div class="col-lg-5">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
            <?= form_close();?>
        </div>
           
        <div class="bs-example4" data-example-id="contextual-table" >
                <?= form_open('admin/pincode/bluedart_b2c');?> 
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
                          <th>City</th>
                         <th> FM</th>
                          <th> LM</th> 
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
                          <td><?= $key->fm; ?></td>
                          <td><?= $key->lm; ?></td>
                            <td width="18%"> <?php if(in_array("Add Pincode", $GLOBALS['permission'])){ 
                             echo form_open('admin/pincode/delete_xpress',['onsubmit'=>'return validate(this);']),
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
  