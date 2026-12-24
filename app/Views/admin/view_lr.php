<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">LR Number</h3>
         <?php if(in_array("Add LR Number", $GLOBALS['permission'])){ echo anchor('admin/lrnumber/add','Add LR Number',['class'=>'btn btn-danger pull-right']);}?>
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
             <?= form_open('admin/lrnumber/');?>
              <div class="col-lg-4">
                      <input type='text' name='lr'  placeholder='Search By LR No' class='form-control' required="required">
                  </div>
                  <div class="col-lg-4">
                      <input type='submit' name='submit' value='Search' class="btn btn-danger">
                  </div>
             <?= form_close();?>
              <table class="table table-responsive" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>LR No.</th>
                           <th>Status</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php 
                 if(empty($count)){ $count =0;} else {$count=$count;} foreach ($code as $key):   $count++;?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                           <td><?= $key->lr; ?></td>
                          <td><?php if($key->status==1){ echo '<span class="Open">Active</span>';} else {echo '<span class="Closed">Used</span>';} ?></td>
                          
                           <td width="18%">
                          <?php if(in_array("Add LR Number", $GLOBALS['permission']) && $key->status==1){ echo anchor("admin/lrnumber/edit/{$key->id}",'Edit',['class'=>'btn btn-primary col-md-4']); 
                            echo form_open('admin/lrnumber/delete',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'Delete','class'=>'btn btn-danger col-md-offset-1 col-md-5']),
                                 form_close(); } ?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table> 
               <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
  