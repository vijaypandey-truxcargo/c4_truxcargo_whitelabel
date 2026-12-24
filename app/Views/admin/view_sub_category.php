<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Support Issue Sub Category</h3>
         <?php if(in_array("Add Support", $GLOBALS['permission'])){ echo anchor('admin/support/add_sub_category','Add Issue Category',['class'=>'btn btn-danger pull-right']);}?>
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
		 
          <div class="bs-example4" data-example-id="contextual-table">
              <table class="table table-responsive">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Category</th>
                          <th>Sub Category</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php 
                 if(empty($count)){ $count =0;} else {$count=$count;} foreach ($key as $key):   $count++;?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $key->category; ?></td> 
                          <td><?= $key->title; ?></td>
                           <td width="18%"><?php if(in_array("Add Support", $GLOBALS['permission'])){ echo anchor("admin/support/edit_sub_category/{$key->id}",'Edit',['class'=>'btn btn-primary col-md-4']);
                             echo form_open('admin/support/delete_sub_category',['onsubmit'=>'return validate(this);']),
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
  