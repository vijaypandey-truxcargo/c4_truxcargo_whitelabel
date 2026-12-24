<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">  Air Zone List</h3>
         <?php if(in_array("Add Matrix", $GLOBALS['permission'])){ echo  anchor('admin/matrix/add_azone','Add Zone',['class'=>'btn btn-danger pull-right']);}?>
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
    
        <div class="bs-example4" data-example-id="contextual-table" >
            <form method='post' action="<?= base_url() ?>admin/matrix/air_zone" style="display: inline-block;width: 100%" autocomplete="off">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name();?>" value="<?= $this->security->get_csrf_hash();?>" />
                <div class="col-lg-4">
                      <input type='text' name='state'  placeholder='Search By City/State' class='form-control' required="required">
                  </div>
                  <div class="col-lg-4">
                      <input type='submit' name='submit' value='Search' class="btn btn-danger">
                  </div>
              </form>
              <table class="table table-responsive" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Zone</th>
                          <th> City</th>
                          <th> State</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php if(empty($count)){ $count =0;} else {$count=$count;}
               foreach ($code as $key):   $count++;  ?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $key->zone; ?></td>
                          <td><?= $key->city; ?></td>
                          <td><?= $key->state; ?></td>
                          <td width="18%">
                          <?php if(in_array("Add Matrix", $GLOBALS['permission'])){ echo anchor("admin/matrix/edit_azone/{$key->id}",'<i class="fa fa-pencil"></i>',['class'=>'btn btn-primary pull-left']); 
                             echo form_open('admin/matrix/delete_azone',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-left ml-1']),
                          form_close(); }?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
  