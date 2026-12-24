<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Terms & Policy</h3>
         <?php if(in_array("Add Additional Section", $GLOBALS['permission'])){ echo anchor('admin/support/add_terms','Add Terms & Policy',['class'=>'btn btn-danger pull-right']);}?>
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
                          <th>Section</th>
                          <th>Title</th>
                          <th> Detail</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php $count=0;   foreach ($data as $key):   $count++;?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $key->category; ?></td>
                           <td><?= $key->title; ?></td>
                           <td width="40%"><?= substr($key->detail,0,200); ?></td>
                           <td width="20%"><?php if(in_array("Add Additional Section", $GLOBALS['permission'])){ echo anchor("admin/support/edit_terms/{$key->id}",'Edit',['class'=>'btn btn-primary col-md-4']); 
                             echo form_open('admin/support/delete_terms',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'Delete','class'=>'btn btn-danger col-md-offset-1 col-md-5']),
                           form_close(); }?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
          </div>
        </div>
 