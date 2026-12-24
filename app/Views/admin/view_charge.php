<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">  B2B Charges</h3>
         <?php if(in_array("Add Matrix", $GLOBALS['permission'])){ echo anchor('admin/matrix/add_charge','Add Charges',['class'=>'btn btn-danger pull-right ml-1']);}?>
 
            <div class="clearfix"></div>
           
   
        <div class="bs-example4" data-example-id="contextual-table" >
             <?= form_open('admin/matrix/charge/');?>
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
                          <th>#</th>
                          <th>Panel</th>
                          <th>UserID</th>
                          <th>Min Weight</th>
                          <th> Docket</th>
                          <th> FSC</th>
                          <th> ROV</th>
                          <th> Insurance</th>
                          <th>ODA</th>
                          <th>Divisor</th>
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
                          <td><?= $key->weight; ?> kg</td>
                          <td><?= $key->docket; ?></td>
                          <td><?= $key->fsc; ?>%</td>
                          <td><?= $key->rov; ?></td>
                          <td><?= $key->insurance; ?>%</td>
                          <td><?= $key->oda; ?></td>
                          <td><?= $key->divisor; ?></td>
                           <td width="15%"><?php if(in_array("Add Matrix", $GLOBALS['permission'])){ echo anchor("admin/matrix/edit_charge/{$key->id}",'<i class="fa fa-pencil"></i>',['class'=>'btn btn-primary pull-left']); 
                             echo form_open('admin/matrix/delete_charge',['onsubmit'=>'return validate(this);']),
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
  