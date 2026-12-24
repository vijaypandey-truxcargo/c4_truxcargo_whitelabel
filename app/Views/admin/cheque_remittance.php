 <script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Cheque Remittance</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
               <?php if(in_array("Add Remittance", $GLOBALS['permission'])){ ?>
             <div class="col-md-6" id="importFrm1" style="margin:20px 0 40px">
               <label> Waybills Import CSV File</label>
               <?= form_open_multipart('admin/remittance/import_cheque');?>
               <div class="col-lg-6">  <input type="file" name="file" /></div>
               <div class="col-lg-6">  <input type="submit" class="btn btn-success" name="importSubmit" value="IMPORT"></div>
               <?= form_close();?>
             </div>
              
              <div class="col-md-6" id="importFrm1" style="margin:20px 0 40px">
               <label> Add LR/AWB No</label>
               <?= form_open('admin/remittance/add_cheque');?>
               <div class="col-lg-6">  <input type="text" name="waybill" class="form-control" onkeyup="checkInput(this)" /></div>
               <div class="col-lg-6">  <input type="submit" class="btn btn-warning"  value="Add"></div>
               <?= form_close();?>
             </div>
             <?php }?>
               <div class="col-lg-12">
          <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
              <div class="clearfix"></div>
               
              <?= form_open('admin/remittance/cheque');?>
                <div class="col-lg-3"> 
                  <p class="input-group">
                      <input type="text" class="form-control" name="waybill"  placeholder="Search by LR/AWB No.">
                   </p>
                </div>
                <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Search" class="btn btn-primary">        
                  </p>                  
                </div> 
              <?= form_close();?>
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
                     
                <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example">
                  <thead>
                      <tr> <th>S.No</th>
                              <th> UserId</th>    
                              <th>LR/AWB No</th>  
                               <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
               <?php  
               if(empty($count)){ $count =0;} else {$count=$count;}   
               foreach ($arr as $key){
                $count++; ?>
                      <tr class="">
                          <th><?= $count;?></th>
                          <td><?= $user($key->waybill);?></td>
                           <td><?= $key->waybill;?></td>
                           <td>  <?php if(in_array("Add Remittance", $GLOBALS['permission'])) {
                                 
                               echo  form_open('admin/remittance/delete_cheque',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger']),
                                 form_close();
                           }?></td>                     
                      </tr>   
               <?php }?>
                  </tbody>
              </table>
                <p class="pagination"><?php echo $links; ?></p>
           </div>
           
        </div>
         