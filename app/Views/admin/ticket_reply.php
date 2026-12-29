<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Customer Support</h3>	
             <button onclick="window.history.back()" class="btn btn-success pull-right">Back</button>
	  <div class="clearfix"></div>
          <div class="row">
              <div class="col-xs-12 col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>Ticket Info</strong> 
                            </div>
                            <div class="card-body card-block">
                                <div class="row form-group">
                                    <div class="col-lg-3"><label class=" form-control-label">User ID :</label></div>
                                    <div class="col-lg-3"><?= $getName($data->login_id);?></div>
                                    <div class="col-lg-3"><label class=" form-control-label">Created Date :</label></div>
                                    <div class="col-lg-3" style="margin-bottom: 13px;"><?= date('d M Y h:i',strtotime($data->date));?></div>
                                    <div class="col-lg-3"><label class=" form-control-label">Ticket ID :</label></div>
                                    <div class="col-lg-3"><?= esc($data->tno); ?></div>
                                    <div class="clearfix"></div>
                                    <div class="col-lg-3"><label class=" form-control-label">Category :</label></div>
                                    <div class="col-lg-3"><?= esc($data->category); ?></div>
                                    <div class="col-lg-3"><label class=" form-control-label">Sub Category:</label></div>
                                    <div class="col-lg-3"><?= esc($data->sub); ?></div>
                                     <div class="clearfix"></div>
                                    <div class="col-lg-3"><label class=" form-control-label">Subject :</label></div>
                                    <div class="col-lg-3"><?= esc($data->subject); ?></div>
                                    <div class="col-lg-3"><label class=" form-control-label">Query :</label></div>
                                    <div class="col-lg-3"><?= esc($data->detail); ?></div>
                                     <div class="clearfix"></div>
                                    <?php if(!empty($data->image)){?>
                                    <div class="col-lg-3"><label class=" form-control-label">Attachment :</label></div>
                                    <div class="col-lg-3"><img src="<?= esc(base_url('uploads/support/'.rawurlencode(basename((string)$data->image))),'attr');?>"  data-toggle="modal" data-target="#request"></div>
                                    <?php }?>
                                    <div class="col-lg-3"><label class=" form-control-label">Status :</label></div>
                                    <div class="col-lg-3"><span class="<?= esc($data->status); ?>"><?= esc($data->status); ?> </span>
                                         <?php if($data->status!='Closed'){?>
                                        <br>
                                    <button class="btn btn-success" onclick="reply(<?= $data->id;?>)" data-toggle="modal" data-target="#reply"> Status</button>
                                     <?php }?> </div>
                                        <?php if($data->status=='Closed' && !empty($data->rating)){?>
                                    <div class="col-lg-3"><label class=" form-control-label">Rating :</label></div>
                                    <div class="col-lg-3"><img src="<?= base_url().'assets/images/'.$data->rating.'.png'; ?>" width="50">
                                        <?= esc($data->rating); ?></div>
                                        <?php }?>
                                </div>
                                
                            </div>
                        </div>
                 <div class="card">
                            <div class="card-header">
                                <strong>Ticket Reply</strong> 
                            </div>
                            <div class="card-body card-block ">
                                <?php foreach ($reply as $key){?>
                                <div class="row form-group mt-1">
                                    <div class="col-lg-9">
                                        <label class=" form-control-label">
                                            <?php if($key->user=='Admin'){ echo $key->user;}
                                            else { echo 'User';}?> :</label>
                                        <span class="tt"><?= esc($key->answer); ?></span>
                                      <?php if(!empty($key->image)){?>
                                        <a href="<?= esc(base_url('uploads/support/'.rawurlencode(basename((string)$key->image))),'attr');?>" target="_blank"> <img src="<?= esc(base_url('uploads/support/'.rawurlencode(basename((string)$key->image))),'attr');?>" style="width: 15%; display: block;"></a> <?php } ?>
                                    </div>
                                    <div class="col-lg-3 tt text-right"><?=  date('d M Y h:i A',strtotime($key->date));?></div>
                                   
                                </div>
                                <?php }?>
                                <hr>
                                <?php if($data->status!='Closed'){?>
                                <form action="" method="post" name="myForm" id="upload_form" enctype="multipart/form-data">
                                    <input type="hidden" name="<?= csrf_token();?>" value="<?= csrf_hash();?>" />
                                    <input type="hidden" name="ticket_id" value="<?=$data->id;?>">
                                    <input type="hidden" name="user" value="Admin">
                                    <div class="col-lg-6">   
                                        <div class="form-group">
                            <label class="control-label mb-1">Reply <span class="red">*</span></label>
                            <textarea  name="answer" class="form-control" required="required" rows="5"></textarea>
                             <span class='alert-danger mt-10' id='error1'></span>
                              <label class="control-label mt-1">Add Attachment</label>
                            <input type="file" name="image" class="form-control" id="image">
                              <small>(Max size: 100KB)</small>
                        </div>
                                        <?php if(in_array("Add Support", $GLOBALS['permission'])){ ?>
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
        <div class="modal fade none-border" id="request">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong>Attachment</strong></h4>
            </div>
             <div class="modal-body"> 
                    <div class="row">                                        
                        <div class="col-md-12">                             
                          <img src="<?= esc(base_url('uploads/support/'.rawurlencode(basename((string)$data->image))),'attr');?>" >
                        </div>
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
          if( document.myForm.answer.value === " " ) { document.getElementById("error1").innerHTML= "Please Enter Reply!";  return false;  } 
           else {document.getElementById("error1").innerHTML= "";
      
                $.ajax({  
                     url:"<?= site_url('admin/support/submit_reply') ?>",   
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
 function submit(id){
     var status = $('#status').val();
    $.ajax({
                type: "POST",
                url: '<?= site_url('admin/support/submit') ?>',
                data: {[csrfName]: csrfHash,id:id,status:status},
                 beforeSend: function() {
                        $('#loader').css('display', 'block');
                      },
                success:function(data) {
                     $('#loader').css('display', 'none');
                     $('#reply').modal('toggle');
                   window.history.back();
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