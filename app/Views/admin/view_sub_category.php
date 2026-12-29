<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Support Issue Sub Category</h3>
         <?php if(in_array("Add Support", $GLOBALS['permission'])){ echo anchor('admin/support/add_sub_category','Add Issue Category',['class'=>'btn btn-danger pull-right']);}?>
	  <div class="clearfix"></div>
          <div class="row">
              <div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= esc($error_class,'attr');?>">
                      <strong><?= esc($error);?></strong>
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
                          <td><?= esc($key->category); ?></td> 
                          <td><?= esc($key->title); ?></td>
                           <td width="18%"><?php if(in_array("Add Support", $GLOBALS['permission'])){ echo anchor("admin/support/edit_sub_category/{$key->id}",'Edit',['class'=>'btn btn-primary col-md-4']);
                             echo form_open('admin/support/delete_sub_category',['onsubmit'=>'return validate(this);']),
                                 csrf_field(), form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'Delete','class'=>'btn btn-danger col-md-offset-1 col-md-5']),
                           form_close(); }?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table> 
               <?= $links; ?>
          </div>
        </div>
  
</div></div>