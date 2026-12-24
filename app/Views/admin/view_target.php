<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"> <?= $page_title; ?> </h3>
         <?php  echo anchor('admin/sales/add_target','Add Target',['class'=>'btn btn-primary pull-right']); ?>
             <div class="clearfix"></div>
   
        <div class="bs-example4" data-example-id="contextual-table" >
            <?= form_open('admin/sales/target');?>
             <div class="col-lg-4">
                    <p class="input-group">
                      <select class="form-control" name="userid">
                          <option value="All" <?php if($this->session->userdata('userid')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->userid;?>" <?php if($this->session->userdata('userid')==$key->userid){echo 'selected="selected"';}?>><?php echo $user($key->userid);?> </option>
                         <?php }?>
                      </select>   
                   </p>
                </div> 
                           
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-warning">        
                  </p>                  
                  </div> 
                <?= form_close();?> 
              <table class="table table-responsive" id="example12">
                  <thead>
                      <tr>
                           <th>Emp</th>
                          <th>Target</th>
                          <th>Month</th>
                          <th>Achieved</th>
                          <th>Remaining</th>     
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
                 <?php  foreach ($code as $key):  ?>
                      <tr class="active">
                          <td><?= $user($key->userid); ?></td>
                          <td><?= $key->target; ?> Ton</td>
                          <td><?= date('M Y',strtotime($key->month)); ?></td> 
                          <td><?= $key->achieved; ?></td> 
                          <td><?php if($key->target>$key->achieved && $key->achieved>0){ echo '<b style="color:red">'.($key->target-$key->achieved).'</b>';}?></td> 
                          <td width="15%"><?php
                            if($key->month==date('Y-m')){
                              echo anchor("admin/sales/edit_target/{$key->id}",'<i class="fa fa-pencil"></i>',['class'=>'btn btn-primary pull-left']); 
                             echo form_open('admin/sales/delete_target',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-left ml-1']),
                            form_close(); } ?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
  