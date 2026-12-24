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
  
	 
        <div class="col-md-12" id="importFrm1" style="margin:20px 0 40px">
            <label>Import  Series</label>
                <?= form_open_multipart('admin/matrix/import_india_post_series');?> 
              <div class="col-lg-4">  <input type="file" name="file" /></div>
                <div class="col-lg-6">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
            <?= form_close();?>
        </div>

        <div class="bs-example4" data-example-id="contextual-table" >
                
              <table class="table table-responsive" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Tracking No.</th>
                          <th>Type </th> 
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
                          <td><?= $key->track; ?></td>
                          <td><?= $key->type; ?></td>
                            <td width="18%"> <?php 
                             echo form_open('admin/pincode/delete_india_post_series',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger']),
                            form_close(); ?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
  