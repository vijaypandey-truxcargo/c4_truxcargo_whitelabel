
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"> Zone List</h3>

        <div class="bs-example4" data-example-id="contextual-table" >
            <?= form_open('admin/matrix/');?><?= csrf_field() ?>
            <div class="col-lg-4">
                   
                </div>

            <?= form_close();?>
              <table class="table table-responsive" id="example12">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Zone</th>
                          <th>Cities</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php if(empty($count)){ $count =0;} else {$count=$count;}
               foreach ($code as $key):   $count++;  ?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $key->zone; ?></td>
                            <td><?= $key->cities; ?></td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <?= $links; ?>
          </div>
        </div>

</div></div>