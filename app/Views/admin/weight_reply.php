<style>.mb-1{margin-bottom: 12px !important}</style>
<div class="master-page clearfix">
  <div class="col-md-12 graphs">
      <div class="xs">
        <h3 class="pull-left">Weight Dispute</h3>	
         <a href="<?= site_url('admin/weight/raised')?>" class="btn btn-success pull-right">Back</a>
        <div class="col-lg-12">
            <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                <div class="alert alert-dismissible <?= $error_class;?>"> <strong><?= $error;?></strong> </div>
                <?php endif;?>
            </div>
        <div class="clearfix"></div>
        <div class="row">
          <div class="col-xs-12 col-sm-12">
            <div class="card">
             <div class="card-header"><strong>Dispute Info</strong> </div>
              <div class="card-body card-block">
                <div class="row form-group">
                    <?php  $current = $status($data->awb); $st = $current['st']; $num= $current['num']; $cn= $current['cn']; $cnpro = $current['cnpro'];?>
                  <div class="col-lg-3"><label class=" form-control-label">UserID :</label></div>
                  <div class="col-lg-3 mb-1"><?= $user($data->login_id);?></div>
                   <div class="col-lg-3"><label class=" form-control-label">Created Date :</label></div>
                  <div class="col-lg-3 mb-1"><?= date('d M Y h:i A',strtotime($data->date));?></div>
                  <div class="col-lg-3"><label class=" form-control-label">AWB/LR Number:</label></div>
                  <div class="col-lg-3 mb-1"><?= $data->awb;?></div>
                    <div class="col-lg-3"><label class=" form-control-label">LR Current Status :</label></div>
                  <div class="col-lg-3 mb-1"><?= $st;?></div>
                  <div class="col-lg-3"><label class=" form-control-label">Initial Weight  :</label></div>
                  <div class="col-lg-3 mb-1"><?= $data->weight;?></div>
                  <div class="col-lg-3"><label class=" form-control-label">Charged Weight:</label></div>
                  <div class="col-lg-3 mb-1"><?= $data->charged_weight;?></div>
                  <div class="col-lg-3"><label class=" form-control-label">Initial Amount :</label></div>
                  <div class="col-lg-3 mb-1"><?= $data->pre_amt;?></div>
                  <div class="col-lg-3"><label class=" form-control-label">Charged Amount:</label></div>
                  <div class="col-lg-3 mb-1"><?= $data->amount;?></div>
                  <div class="col-lg-3"><label class=" form-control-label">Dispute Description :</label></div>
                  <div class="col-lg-3 mb-1"><?= esc($data->detail);?></div>
                  <?php if(!empty($data->uimage)){?>
                  <div class="col-lg-3"><label class=" form-control-label">Attachment :</label></div>
                  <div class="col-lg-3 mb-1"><img src="<?= base_url().'uploads/weight/'.$data->uimage;?>"  data-toggle="modal" data-target="#request"></div>
                  <?php }  if(!empty($data->previous)){?>
                  <div class="col-lg-3"><label class=" form-control-label">Previous Info</label></div>
                  <div class="col-lg-3 mb-1"><?= esc($data->previous);?></div>
                  <?php }?>
                
                  <div class="col-lg-3"><label class=" form-control-label">Status :</label></div>
                  <div class="col-lg-3 mb-1"><span class="status <?= $data->status;?>"><?= $data->status;?></span>
                       <br>
                    <?php                    
                    if($data->status!='Close' && in_array('Add Weight',$GLOBALS['permission'])){?>
                        <button class="btn btn-success" onclick="reply(<?= $data->id;?>)" data-toggle="modal" data-target="#reply"> Status</button>
                    <?php } elseif(in_array('Add Weight',$GLOBALS['permission'])) {
                       if($num==0){
                         if($data->reply!='Settle'){?>
                          <button class="btn btn-success"  data-toggle="modal" data-target="#settle"> Settlement</button>
                        <?php  } 
                        else if($data->reply=='Settle'){ 
                           echo form_open('admin/weight/reopen'), csrf_field();?>
                           <input type="hidden" name="id" value="<?= $data->id;?>">
                           <input type="submit" class="btn btn-primary mt-20" value="Reopen">
                        <?php  echo form_close(); 
                         }
                       }
                       else{ if($cn==0 && $cnpro==0 && $data->weight!=$data->charged_weight){?>
                           <button class="btn btn-primary"  data-toggle="modal" data-target="#cn"> Create CN</button>
                        <?php } }}?>
                  </div>
                  <div class="col-lg-3"><label class=" form-control-label">Update By:</label></div>
                  <div class="col-lg-3 mb-1"><?= $data->add_by;?></div>
                </div>
              </div>
            </div>
            <div class="card">
                <div class="card-header"> <strong> Reply</strong> </div>
                <div class="card-body card-block ">
                   <?php foreach ($reply as $key){?>
                    <div class="row form-group mt-1">
                        <div class="col-lg-9">
                            <label class=" form-control-label">
                            <?php if($key->user=='Admin'){ echo $key->user;} else { echo 'User';}?> :</label>
                            <span class="tt"><?= esc($key->answer);?></span>
                            <?php if(!empty($key->image)){?><a href="<?= base_url().'uploads/weight/'.$key->image;?>" target="_blank"> <img src="<?= base_url().'uploads/weight/'.$key->image;?>" style="width: 15%; display: block;"></a> <?php } ?>
                        </div>
                        <div class="col-lg-3 tt text-right"><?=  date('d M Y h:i A',strtotime($key->date));?></div>
                    </div>
                    <?php }?>
                    <hr>
                    <?php if($data->status!='Close'){?>
                    <form action="" method="post" name="myForm" id="upload_form" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="ticket_id" value="<?=$data->id;?>">
                        <input type="hidden" name="user" value="Admin">
                        <div class="col-lg-6">   
                            <div class="form-group">
                               <label class="control-label mb-1">Reply <span class="red">*</span></label>
                               <select name="reply" class="form-control">
                                   <option value="">Select Any One</option>
                                   <option value="Issue has been resolved.">Issue has been resolved.</option>
                                   <option value="Dispute has been settled.">Dispute has been settled.</option>
                                   <option value="We really regret the inconvenience caused but as the shipment has already been delivered, and we are not in the position to clear the particular case.">We really regret the inconvenience caused but as the shipment has already been delivered, and we are not in the position to clear the particular case.</option>
                                   <option value="Regret to inform you that we are unable to settle cases with significant weight differences without any supporting evidence.">Regret to inform you that we are unable to settle cases with significant weight differences without any supporting evidence.</option>
                                   <option value="We sincerely apologize for any inconvenience caused. Unfortunately, we cannot settle the dispute as the shipment has already been delivered.  However, as a token of our regard, We are offering you a few weight discounts.">We sincerely apologize for any inconvenience caused. Unfortunately, we cannot settle the dispute as the shipment has already been delivered.  However, as a token of our regard, We are offering you a few weight discounts.</option>
                               </select>
                            </div>
                             <div class="form-group">
                                 <textarea name="answer" id="answer" class="form-control" rows="5" placeholder="Enter your reply (if dropdown is not selected)"></textarea>
                               <span class='alert-danger mt-10' id='error1'></span>
                               <label class="control-label mt-1">Add Attachment</label>
                               <input type="file" name="image" class="form-control" id="image">
                                <small>(Max size: 100KB)</small>
                            </div>
                            <?php if(in_array("Add Weight", $GLOBALS['permission'])){ ?>
                               <input type="submit" id="submit" value="Submit" class="btn btn-primary">
                            <?php }?>
                        </div>
                    </form>
                    <?php }?>  
                </div>
            </div>
          </div> 
        </div>
      </div>
      <div class="modal fade none-border" id="settle">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong>Settlement</strong></h4>
            </div>
            <div class="modal-body"> 
                <div class="row">                                        
                    <div class="col-md-12">
                    <?= form_open('admin/weight/settlement') ?><?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $data->id;?>">
                        <label>Charge Weight</label>
                        <input type="number" step="0.01" min="0.01" name="weight" class="form-control" required="required">
                        <input type="submit"  class="btn btn-primary mt-20">
                    <?= form_close();?>    
                    </div>
                </div>                
            </div>
          </div>
        </div>
      </div> 
      <!-------------- CN------------------->
      <div class="modal fade none-border" id="cn">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong>Credit Note</strong></h4>
            </div>
            <div class="modal-body"> 
                <div class="row">                                        
                    <div class="col-md-12">
                    <?= form_open('admin/cn/weight_recon') ?><?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $data->id;?>">
                        <label>Charge Weight</label>
                        <input type="number" step="0.01" min="0.01" name="weight" class="form-control" required="required">
                        <input type="submit"  class="btn btn-primary mt-20">
                    <?= form_close();?>    
                    </div>
                </div>                
            </div>
          </div>
        </div>
      </div> 
      <div class="modal fade none-border" id="request">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong>Attachment</strong></h4>
            </div>
            <div class="modal-body"> 
                <div class="row">                                        
                    <div class="col-md-12">   <img src="<?= base_url().'uploads/weight/'.$data->uimage;?>"> </div>
                </div>                
            </div>
          </div>
        </div>
      </div>  
      <div class="clearfix"></div>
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
      <script>  
        $(document).ready(function(){  
            $('#upload_form').on('submit', function(e){  
            e.preventDefault();    
             if(document.myForm.answer.value=== "" && document.myForm.reply.value=== "" ) { r=0; document.getElementById("error1").innerHTML= "Please Enter Reply!";  return false;  } 
             else {document.getElementById("error1").innerHTML= "";
               $.ajax({  
                     url:"<?= site_url('admin/weight/submit_reply') ?>",   
                     method:"POST",  
                     data:new FormData(this),  
                     contentType: false,  
                     cache: false,  
                     processData:false,  
                      beforeSend: function() {
                        $('#loader').css('display', 'block');
                      }, 
                     success:function(data){ 
                         $('#loader').css('display', 'none');
                         alert(data);
                         location.reload();
                     }  
                });  
             }  
           });  
        });  
     </script> 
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
                url: '<?= site_url('admin/weight/reply_status') ?>',
                data: {[csrfName]: csrfHash,id:id},
                success:function(data,status,xhr) {
                    csrfHash=xhr.getResponseHeader('X-CSRF-Token')||csrfHash; $('input[name='+csrfName+']').val(csrfHash);
                    $('#reply1').html(data);	 
                },
                error:function()    {
                    alert('fail');
                }
            });  
    }   
    function submit(id){
       var status = $('#status').val();
       $.ajax({
                type: "POST",
                url: '<?= site_url('admin/weight/submit_status') ?>',
                data: {[csrfName]: csrfHash,id:id,status:status},
                 beforeSend: function() {
                        $('#loader').css('display', 'block');
                      },
                success:function(data) {
                     $('#loader').css('display', 'none');
                     $('#reply').modal('toggle');
                   location.reload();
                },
                error:function()    {
                    alert('fail');
                }
            });  
    } 
 </script>  
 