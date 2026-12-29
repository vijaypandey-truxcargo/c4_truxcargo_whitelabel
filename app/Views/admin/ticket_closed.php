<script>
function validate(form){ return confirm('Do you really want to Reopen this ticket ?'); }</script>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Customer Support</h3>	  
	  <div class="clearfix"></div>
          <div class="row">
              <div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= esc($error_class,'attr');?>">
                      <strong><?= esc($error);?></strong>
                  </div>
                <?php endif;?>
              </div>
          </div>
          <div class="bs-example4" data-example-id="contextual-table">
              
              <div  class="custom-tab">	
                  <ul class="nav nav-tabs">
                      <li><a  href="<?= site_url('admin/support/ticket');?>" >Open</a></li>
                      <li><a href="<?= site_url('admin/support/pending');?>">Pending</a></li>
                      <li><a href="<?= site_url('admin/support/cancel');?>">Cancel</a></li>
                      <li class="active"><a href="<?= site_url('admin/support/closed');?>">Closed</a></li>
                      
                  </ul>
                  <div class="tab-content ">
                      <div class="tab-pane active" id="1">
                          <div class="col-lg-4"> 
                    <?= form_open('admin/support/closed',['method'=>'get']); ?>
                  <p class="input-group">
                      <input type="text" class="form-control" name="search" value="<?= esc($search ?? ''); ?>" placeholder='Search By Ticket No' required="required">
                     <span class="input-group-btn">
                         <button type="submit" class="addon" name="submit">
                           <em class="fa fa-search"></em>
                        </button>
                     </span>
                  </p>
                  <?= form_close();?>
               </div>
                         <table class="table table-responsive" id="support_table">
                                 <thead>
                                     <tr>  <th>S.NO</th>
                                         <th>Date</th>
                                         <th>Customer</th>
                                          <th>Ticket No</th>
                                          <th>Category</th> 
                                          <th>Subject </th>  
                                         <th>Rating </th>                                           
                                          <th width="15%">Action</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     <?php if(empty($count)){ $count =0;} else {$count=$count;} foreach ($closed as $data): $count++;?>
                                     <tr class="">
                                          <td><?= $count;?></td>  
                                         <td><?= date('d M Y h:i',strtotime($data->date));?></td>  
                                          <td><?= $getName($data->login_id);?></td>
                                        <td><?= esc($data->tno); ?></td>                                       
                                        <td><?= esc($data->category); ?></td>
                                         <td><?= esc($data->subject); ?></td>
                                        <td><?php if(!empty($data->rating)){?><img src="<?= base_url().'assets/images/'.$data->rating.'.png'; ?>" width="50"> <?php }?></td>
                                        <td>
                                            <a class="btn btn-primary" href="<?= site_url("admin/support/reply_ticket/{$data->id}")?>"> View</a>
                                            <?php 
                                            echo  form_open('admin/support/reopen',['onsubmit'=>'return validate(this);','class'=>'pull-right']),
                                                  csrf_field(), form_hidden('id',$data->id),
                                                  form_submit(['name'=>'submit','value'=>'Reopen','class'=>'btn btn-danger']),
                                                  form_close(); 
                                            ?>
                                         </td>  </tr> 
                                      <?php endforeach;?>
                                 </tbody>
                             </table>
                          <?= $links; ?>
                      </div>
                       
                       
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
                url: '<?= site_url('admin/support/reply') ?>',
                data: {[csrfName]: csrfHash,id:id},
                success:function(data) {
                    $('#reply1').html(data);	 
                },
                error:function()    {
                    alert('fail');
                }
            });  
 }      
  </script>        
     
<script>
$(document).ajaxComplete(function(event, xhr){
    var token = xhr.getResponseHeader('X-CSRF-Token');
    if (token) {
        csrfHash = token;
        $('input[type="hidden"]').filter(function(){return this.name === csrfName;}).val(token);
    }
    $('#loader').hide();
});
</script>
</div></div>