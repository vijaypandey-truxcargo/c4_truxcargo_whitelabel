<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title;?></h3>
          <?php if(in_array("Add Pincode", $GLOBALS['permission'])){ echo  anchor('admin/support/add_rivigopin','Add Pincode',['class'=>'btn btn-danger pull-right']);}?>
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
            <label>Import Pincode</label>
            <?=  form_open_multipart('admin/support/import_rivigopin');?>
                <div class="col-lg-3">  <input type="file" name="file" /></div>
                <div class="col-lg-6">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
           <?= form_close();?>
        </div>

        <div class="bs-example4" data-example-id="contextual-table" >
            <?= form_open('admin/support/pincodes_rivigo');?>
            <div class="col-lg-4">
                      <input type='text' name='pincode'  placeholder='Search By Pincode' class='form-control' required="required">
                  </div>
                  <div class="col-lg-4">
                      <input type='submit' name='submit' value='Search' class="btn btn-danger">
                  </div>
             <?= form_close();?>
            <?= form_open('admin/support/report',['target'=>'_blank'])?>
                     <input type="hidden" name="table" value="rivigopin">
                     <button class="btn btn-default pull-right" style="margin-bottom: 12px" type="submit"><i class="fa fa-download"></i> All Data</button>
            <?= form_close();?>
              <table class="table table-responsive" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Pincode</th>
                          <th> Pickup</th>
                          <th> Delivery</th>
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
                          <td><?= $key->pickup; ?></td>
                          <td><?= $key->delivery; ?></td>                          
                     
                            <td width="18%"> <?php if(in_array("Add Pincode", $GLOBALS['permission'])){ echo anchor("admin/support/edit_rivigopin/{$key->id}",'Edit',['class'=>'btn btn-primary pull-left']); 
                             echo form_open('admin/support/delete_rivigopin',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger ml-1']),
                            form_close(); }?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
  