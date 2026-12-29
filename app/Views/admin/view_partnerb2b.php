<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">  B2B Partner</h3>
         <?php if((in_array("Add Additional Section", $permission) || in_array("Add Partner", $permission))){ echo anchor('admin/partnerb2b/add','Add B2B Partner',['class'=>'btn btn-danger pull-right']);}?>
	  <div class="clearfix"></div>
           
   
        <?php if ($error = session()->getFlashdata('error')): ?>
<div class="alert <?= esc(session()->getFlashdata('error_class'),'attr') ?>"><?= esc($error) ?></div>
<?php endif; ?>
<div class="bs-example4" data-example-id="contextual-table" >
             
              <table class="table table-responsive" id="partner_table">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Panel Name</th>
                          <th> Username</th>
                          <th> Password</th>
                          <th> API Key</th>
                            <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php if(empty($count)){ $count =0;} else {$count=$count;}
               foreach ($code as $key):   $count++;  ?>
                      <tr class="active" style="    overflow-wrap: anywhere;">
                          <td width="4%"><?= $count; ?></td>
                          <td><?= esc($key->title); ?></td>
                          <td><?= esc($key->username); ?></td>
                          <td><?= esc($key->password); ?></td>
                          <td><?= esc($key->apikey); ?></td>                        
                           <td width="15%"><?php if((in_array("Add Additional Section", $permission) || in_array("Add Partner", $permission))){ echo anchor("admin/partnerb2b/edit/{$key->id}",'Edit',['class'=>'btn btn-primary pull-left']); 
                             echo form_open('admin/partnerb2b/delete',['onsubmit'=>'return validate(this);']),
                                 csrf_field(), form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'Delete','class'=>'btn btn-danger pull-right']),
                           form_close(); }?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <?= $links; ?>
          </div>
        </div>
  
</div></div>