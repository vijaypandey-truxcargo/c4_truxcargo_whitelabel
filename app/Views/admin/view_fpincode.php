<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">  Fedex Pincodes</h3>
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
 	 
        <div class="col-md-12" id="importFrm1" style="margin:20px 0 40px">
            <label>Import Pincodes List</label>
           <?= form_open_multipart('admin/fedex/pincode_import');?>
                <div class="col-lg-3">  <input type="file" name="file" /></div>
                <div class="col-lg-4">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
           <?= form_close();?>
        </div>

        <div class="bs-example4" data-example-id="contextual-table" >
           <?= form_open('admin/fedex/pincodes');?><div class="col-lg-4">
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
                          <th>Payment Mode</th>
                          <th>ODA</th>                          
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php if(empty($count)){ $count =0;} else {$count=$count;}
               foreach ($code as $key):   $count++;    ?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $key->pincode; ?></td>
                          <td><?= $key->city; ?></td>
                          <td><?= $key->status;?></td>
                          <td><?= $key->oda; ?></td>
                    
                           <td width="18%"> <?php if(in_array("Add Pincode", $GLOBALS['permission'])){ echo anchor("admin/fedex/edit_pincode/{$key->id}",'Edit',['class'=>'btn btn-primary col-md-4']); 
                             echo form_open('admin/fedex/delete_pincode',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'Delete','class'=>'btn btn-danger col-md-offset-1 col-md-5']),
                            form_close(); }?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
  