<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">  Delhivery Pincode</h3>
          <?php if(in_array("Add Pincode", $GLOBALS['permission'])){ 
              echo  anchor('admin/support/add_pincode','Add Pincode',['class'=>'btn btn-danger pull-right ml-1']);
              echo  anchor('admin/support/import_delivery','Import Pincode',['class'=>'btn btn-primary pull-right']);
              
          }?>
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
                <?= form_open('admin/support/pincodes');?> 
                <div class="col-lg-4">
                      <input type='text' name='pincode'  placeholder='Search By Pincode' class='form-control' required="required">
                  </div>
                  <div class="col-lg-4">
                      <input type='submit' name='submit' value='Search' class="btn btn-danger">
                  </div>
            <?= form_close();?>
            <?= form_open('admin/support/report',['target'=>'_blank'])?>
                     <input type="hidden" name="table" value="pincodes">
                     <button class="btn btn-default pull-right" style="margin-bottom: 12px" type="submit"><i class="fa fa-download"></i> All Data</button>
            <?= form_close();?>
              <table class="table table-responsive" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Pincode</th>
                          <th> City</th>
                          <th> State</th>
                          <th> Dispatch Center</th>
                          <th> Dense <small style="display: block">Status | ODA</small></th> 
                           <th> Cargo <small style="display: block">Status | ODA</small></th> 
                            <th> Lite <small style="display: block">Status | ODA</small></th> 
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php 
               if(empty($count)){ $count =0;} else {$count=$count;}
               foreach ($code as $key):   $count++;
               
         ?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $key->pincode; ?></td>
                          <td><?= $key->city; ?></td>
                          <td width="7%"><?= $key->state; ?></td>  
                          <td width="7%"><?= $key->center; ?></td>  
                          <td><?= $key->status10.' | '.$key->oda10;?></td>
                          <td><?= $key->status8.' | '.$key->oda8;?></td>
                          <td><?= $key->status6.' | '.$key->oda6;?></td>
                    
                            <td width="11%"> <?php if(in_array("Add Pincode", $GLOBALS['permission'])){ echo anchor("admin/support/edit_pincode/{$key->id}",'Edit',['class'=>'btn btn-primary col-md-6']); 
                             echo form_open('admin/support/delete_pincode',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger col-md-offset-1 col-md-5']),
                            form_close(); }?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
  