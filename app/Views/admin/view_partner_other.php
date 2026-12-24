<script>
 function validate(form) {
        return confirm('Do you really want to delete this record ?');    
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">B2B Other Partner</h3>
          <?php if(in_array("Add Additional Section", $GLOBALS['permission'])){ echo  anchor('admin/partnerb2b/add_other','Assign B2B Partner',['class'=>'btn btn-danger pull-right']);}?>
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
              <table class="table" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>UserID</th>
                          <th> Logo</th>
                          <th>Partner</th>
                           <th>Mode</th>
                          <th>Fuel Charge</th>                          
                          <th>COD Charge</th>
                          <th>Upto Weight</th>
                           <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php 
               if(empty($count)){ $count =0;} else {$count=$count;}   foreach ($code as $key):   $count++;?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?php if(!empty($key->login_id)){ echo $user($key->login_id);} else {echo 'All';} ?></td>
                          <td><img src="<?= base_url()?>uploads/<?= $key->partner; ?>.png"  width="50"></td>
                           <td><?= $key->partner; ?></td>
                            <td><?= $key->mode; ?></td>
                          <td><?= $key->fuel; ?>%</td>
                          <td><?= 'Rs. '.$key->charge.' ('.$key->percentage.'%)'; ?></td>
                          <td><?= $key->kg; ?> Kg</td>
                               <td width="18%">  
                                   <?php if(in_array("Add B2c Partner", $GLOBALS['permission'])){ echo  anchor("admin/partnerb2b/edit_other/{$key->id}",'Edit',['class'=>'btn btn-primary pull-left']); 
                             echo form_open('admin/partnerb2b/delete_other',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-left ml-1']),
                                   form_close(); }?>
                             </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
        <div id="report_order" style="display: none"></div>
   