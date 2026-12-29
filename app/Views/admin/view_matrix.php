<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');
}
</script>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">  Matrix Price</h3>

         <?php if(in_array("Add Matrix", $GLOBALS['permission'])){ echo anchor('admin/matrix/add','Add Matrix',['class'=>'btn btn-danger pull-right ml-1']); echo anchor('admin/matrix/import','Import Matrix',['class'=>'btn btn-warning pull-right']);}?>

            <div class="clearfix"></div>
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert <?= session()->getFlashdata('error_class') ?>">
                    <strong><?= session()->getFlashdata('error') ?></strong>
                </div>
            <?php endif; ?>

        <div class="bs-example4" data-example-id="contextual-table" >
            <?= form_open('admin/matrix/');?><?= csrf_field() ?>
            <div class="col-lg-4">
                    <p class="input-group">
                      <input type="text" class="form-control" name="customer_search" placeholder="Search customer code or name" value="<?= esc($selected_customer_search ?? '') ?>">
                   </p>
                </div>
                <div class="col-lg-4">
                    <p class="input-group">
                      <input type="text" class="form-control" name="service_search" placeholder="Search service name" value="<?= esc($selected_service_search ?? '') ?>">
                   </p>
                </div>

                  <div class="col-lg-2" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">
                  </p>
                  </div>
                  <div class="col-lg-2">
                  <p class="input-group">
                      <button type="submit" name="reset" value="1" class="btn btn-default">Reset</button>
                  </p>
                  </div>
            <?= form_close();?>
              <?php $destinationZones = ['N1', 'N2', 'N3', 'N4', 'C1', 'C2', 'W1', 'W2', 'S1', 'S2', 'S3', 'E1', 'E2', 'NE1', 'NE2']; ?>
              <table class="table table-responsive" id="example12">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Panel</th>
                          <th>UserID</th>
                          <th>Zone</th>
                          <?php foreach ($destinationZones as $zone): ?>
                              <th><?= $zone; ?></th>
                          <?php endforeach; ?>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php if(empty($count)){ $count =0;} else {$count=$count;}
               foreach ($code as $key):   $count++;  ?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $key->panel; ?></td>
                          <td><?php if(!empty($key->login_id)){ echo $user($key->login_id);} else {echo 'All';} ?></td>
                          <td><?= $key->zone; ?></td>
                          <?php foreach ($destinationZones as $zone): ?>
                              <td><?= esc($key->$zone ?? ''); ?></td>
                          <?php endforeach; ?>

                           <td width="15%"><?php if(in_array("Add Matrix", $GLOBALS['permission'])){ echo anchor("admin/matrix/edit/{$key->id}",'<i class="fa fa-pencil"></i>',['class'=>'btn btn-primary pull-left']);
                             echo form_open('admin/matrix/delete',['onsubmit'=>'return validate(this);']),
                                 csrf_field(), form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-left ml-1']),
                           form_close(); }?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <?= $links; ?>
          </div>
        </div>

<script>
$(function(){ if ($.fn.select2) $('select[name="login_id"],select[name="panel"],select[name="vendor_id"]').each(function(){ if(!$(this).hasClass('select2-hidden-accessible')) $(this).select2({width:'100%'}); }); });
</script>
</div></div>