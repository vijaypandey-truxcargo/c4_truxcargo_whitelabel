
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?=  $page_title;?></h3>	  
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
              <div  class="custom-tab">	                  
                  <div class="tab-content ">
                      <div class="tab-pane active" id="1">
                          <div class="col-lg-4"> 
                    <?= form_open('admin/truxcargo/documents/'); ?>
                  <p class="input-group">
                      <input type="text" class="form-control" name="lrnum" value="<?= $this->session->userdata('lrnum');?>" placeholder='Search LR' required="required">
                     <span class="input-group-btn">
                         <button type="submit" class="addon" name="submit">
                           <em class="fa fa-search"></em>
                        </button>
                     </span>
                  </p>
                  <?= form_close();?>
               </div> 
                          <table class="table table-responsive" id="example">
                                 <thead>
                                     <tr>
                                         <th> Date.</th>
                                         <th>LR No.</th>
                                         <th>Documents</th>
                                         <th> Remark</th>                                          
                                         <th>Action</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     <?php foreach ($open as $data):?>
                                     <tr class="">
                                        <td><?= date('d M Y h:i',strtotime($data->date));?></td> 
                                        <td><?= $data->lrnum;?></td>
                                           <td><a href="<?= base_url("uploads/docs/{$data->doc}");?>" target="_blank" class="btn btn-success btn-sm" download=""><i class="fa fa-download"></i> </a></td>
                                        <td><?= $data->remark;?></td>
                                        <td width="15%">
                                             <button class="btn btn-primary" onclick="reply(<?= $data->id;?>)" data-toggle="modal" data-target="#reply"> Add Remark</button> 
                                        </td>                                        
                                      </tr> 
                                      <?php endforeach;?>
                                 </tbody>
                             </table>
                          <p class="pagination"><?php echo $links; ?></p>
                      </div>
                  </div>
              </div>
          </div>
        </div>
 <div class="loader" id="loader"><img src="<?= base_url('assets/images/loading.gif');?>"></div>
        <!-- Modal - Success -->
    <div class="modal fade none-border " id="success">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header"> <button type="button" class="close" onclick="location.reload()">&times;</button><br></div>
            <div class="modal-body"> 
                <div class="row"><div class="col-md-12 text-center" id="success-body" style="color:green">  </div></div>                
            </div>
          </div>
        </div>
    </div>  
 <!-- Modal Reply -->
      <div class="modal fade none-border" id="reply">
    <div class="modal-dialog">
        <div class="modal-content" id="reply1"> 
          
        </div>
    </div>
</div> 
  
<script type="text/javascript" language="javascript">
    function reply(id){
        $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/admin/truxcargo/remark',
                data: {[csrfName]: csrfHash,id:id},
                success:function(data) {
                    $('#reply1').html(data);	 
                },
                error:function()    {
                    alert('fail');
                }
        });  
    }      
 
    function submit(id){
        var remark = $('#remark').val();
        $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/admin/truxcargo/submit_remark',
                data: {[csrfName]: csrfHash,id:id,remark:remark},
                 beforeSend: function() {
                        $('#loader').css('display', 'block');
                      },
                success:function(data) {
                     $('#loader').css('display', 'none');
                   $('#success').modal('toggle');
                    $('#reply').modal('toggle');
                   document.getElementById("success-body").innerHTML= data; 
                },
                error:function()    {
                    alert('fail');
                }
            });  
 } 
 </script>  
  