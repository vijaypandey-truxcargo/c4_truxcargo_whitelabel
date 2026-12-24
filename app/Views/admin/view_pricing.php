<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">B2C  Price List</h3>
          <?php if(in_array("Add Matrix", $GLOBALS['permission'])){   echo anchor('admin/partner/add_price','Add Price List',['class'=>'btn btn-danger pull-right']);}?>
	  <div class="clearfix"></div>
        <div class="bs-example4" data-example-id="contextual-table" >
            <?= form_open('admin/partner/pricing');?> 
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
              <table class="table table-responsive" id="example">
                  <thead>
                      <tr>
                           <th>Panel</th>
                          <th>UserID</th>
                          <th>Zone</th>
                          <th> Upto Price</th>
                          <th> Additional Price</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
                 <?php  foreach ($code as $key):   ?>
                      <tr class="active">
                           <td><?= $panel($key->partner_id); ?></td>
                          <td><?php if(!empty($key->login_id)){ echo $user($key->login_id);} else {echo 'All';} ?></td>
                          <td><?= $key->zone; ?></td>
                          <td><?= $key->upto; ?></td>
                          <td><?= $key->additional; ?></td>
                            <td width="14%"><?php if(in_array("Add Partner", $GLOBALS['permission'])){ echo anchor("admin/partner/edit_price/{$key->id}",'Edit',['class'=>'btn btn-primary pull-left']); 
                             echo form_open('admin/price/delete_price',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->partner_id),
                                 form_hidden('id',$key->login_id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-left ml-1']),
                           form_close(); }?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
  