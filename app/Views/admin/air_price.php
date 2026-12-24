
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">  16 Matrix Price</h3>
         <?php if(in_array("Add Matrix", $GLOBALS['permission'])){ echo anchor('admin/matrix/air_import','Import Price',['class'=>'btn btn-warning pull-right']);}?>

            <div class="clearfix"></div>
             <?php if($this->session->flashdata('error')): ?>
                <div class="alert <?= $this->session->flashdata('error_class') ?>">
                    <strong><?= $this->session->flashdata('error') ?></strong>
                </div>
            <?php endif; ?>


        <div class="bs-example4" data-example-id="contextual-table" >
            <?= form_open('admin/matrix/air_price');?>
            <div class="col-lg-4">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(set_value('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(set_value('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>
                   </p>
                </div>
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">
                  </p>
                  </div>
            <?= form_close();?>
              <table class="table table-responsive" id="example12">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Panel</th>
                          <th>UserID</th>
                          <th>Zone</th>
                          <th> N1</th>
                          <th> W1</th>
                          <th> S1</th>
                          <th> E1</th>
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
                          <td><?= $key->N1; ?></td>
                          <td><?= $key->W1; ?></td>
                          <td><?= $key->S1; ?></td>
                          <td><?= $key->E1; ?></td>

                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
