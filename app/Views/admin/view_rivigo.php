<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">  <?= $page_title;?></h3>
         <?php if(in_array("Add Matrix", $GLOBALS['permission'])){ echo anchor('admin/rivigo/import','Import Matrix',['class'=>'btn btn-warning pull-right']);}?>

            <div class="clearfix"></div>
   
        <div class="bs-example4" data-example-id="contextual-table" >
            <?= form_open('admin/rivigo/');?>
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
                           <th>UserID</th>
                             <th>Panel</th>
                          <th>Zone</th>
                          <th> N1</th>
                          <th> N2</th>
                          <th> W1</th>
                          <th> S1</th>
                          <th> E</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php if(empty($count)){ $count =0;} else {$count=$count;}
               foreach ($code as $key):   $count++;  ?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                           <td><?php if(!empty($key->login_id)){ echo $user($key->login_id);} else {echo 'All';} ?></td>
                             <td><?= $key->panel; ?></td>
                          <td><?= $key->zone; ?></td>
                         
                          <td><?= $key->N1; ?></td>
                          <td><?= $key->N2; ?></td>
                          <td><?= $key->W1; ?></td>
                          <td><?= $key->S1; ?></td>
                          <td><?= $key->E; ?></td>
                         
                           <td width="15%"><?php if(in_array("Add Matrix", $GLOBALS['permission'])){ echo anchor("admin/rivigo/edit/{$key->id}",'<i class="fa fa-pencil"></i>',['class'=>'btn btn-primary pull-left']); 
                             echo form_open('admin/rivigo/delete',['onsubmit'=>'return validate(this);']),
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
  