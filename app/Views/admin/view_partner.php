<script>
 function validate(form) {
        return confirm('Do you really want to delete this record ?');    
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">B2C Partner</h3>
          <?php if(in_array("Add Partner", $GLOBALS['permission'])){ echo  anchor('admin/partner/add','Assign B2C Partner',['class'=>'btn btn-danger pull-right']);}?>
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
                <button class="btn btn-default pull-right" onclick="partner('partner')"><i class="fa fa-download"></i> All Data</button>

              <table class="table" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th> Logo</th>
                          <th>  Partner</th>
                          <th>Mode</th>
                          <th> Fuel Charge</th>                          
                          <th> COD Charge</th>
                          <th> Upto Weight</th>
                          <th>Divisor</th>
                           <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php 
               if(empty($count)){ $count =0;} else {$count=$count;}   foreach ($code as $key):   $count++;?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><img src="<?= base_url()?>uploads/<?= $key->image; ?>"  width="50"></td>
                           <td><?= $key->partner; ?></td>
                           <td><?= $key->mode; ?></td>
                          <td><?= $key->fuel; ?>%</td>
                          <td><?= 'Rs. '.$key->charge.' ('.$key->percentage.'%)'; ?></td>
                          <td><?= $key->kg; ?> Kg</td>
                           <td><?= $key->divisor; ?></td>
                               <td width="18%">  
                                   <?php if(in_array("Add Partner", $GLOBALS['permission'])){ echo  anchor("admin/partner/edit/{$key->id}",'Edit',['class'=>'btn btn-primary col-md-4']); 
                             echo form_open('admin/partner/delete',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'Delete','class'=>'btn btn-danger col-md-offset-1 col-md-5']),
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
  <script>
    function partner(table){
      $.ajax({  
        url:"<?php echo base_url() ?>index.php/admin/partner/report",   
        method:"POST",  
        data:{[csrfName]: csrfHash,table:table},      
        success:function(data){  
            $('#report_order').html(data);                          
        }  
      });   
   }
</script> 
