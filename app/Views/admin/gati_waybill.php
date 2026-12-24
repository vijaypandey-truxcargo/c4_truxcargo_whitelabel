<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title;?></h3>
          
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
  
	 
        <div class="col-md-6" id="importFrm1" style="margin:20px 0 40px">
            <label>Import Series</label>
                <?= form_open_multipart('admin/lrnumber/import_multi');?> 
              <div class="col-lg-7">  <input type="file" name="file" /> 
                  <input type="hidden" name="table" value="truxwaybill"/>
                  <input type="hidden" name="page" value="gati_waybill"/>
              </div>
                <div class="col-lg-5">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
            <?= form_close();?>
        </div>
          <div class="col-md-6" id="importFrm1" style="margin:20px 0 40px">
            <label>Sample Series</label>
            <table class="table table-bordered">
                <thead><tr><th>Waybill</th></tr></thead>
                <tbody><tr><td>528456239</td></tr></tbody>
            </table>
        </div>

        <div class="bs-example4" data-example-id="contextual-table" >
                
              <table class="table table-responsive" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Waybill No</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
          <?php  foreach ($code as $key):   $count++; ?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $key->waybill; ?></td>
                            <td width="18%"> <?php if(in_array("Add LR Number", $GLOBALS['permission'])){ 
                             echo form_open('admin/lrnumber/delete_gatiwaybill',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger']),
                            form_close(); }?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
  