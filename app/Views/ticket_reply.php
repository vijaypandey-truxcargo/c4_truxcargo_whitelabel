<style>
.support-ticket p {
    width: 150px;
}

p {
    margin-top: 0;
    margin-bottom: 1rem;
}
</style>
<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3>Support Ticket</h3>
        </div>
        <div>
             <a class="btn btn-success pull-right rounded-pill" href="<?= base_url('support/customer_support');?>"><i class="fa fa-reply"></i> Back</a>      
        </div>
    </div>
       <div class="row">
        <div class="col-md-12">
            <div class="card support-ticket">
                <div class="card-body">
                    <h4>Ticket Info</h4>
                    <hr>
                    <div class="row mt-5">
                        <div class="col-md-6">
                            <div class="d-flex gap-4">
                                <p>Created Date :</p>
                                <h6><?= date('d M Y h:i A',strtotime($data->date));?></h6>
                            </div>
                            <div class="d-flex gap-4">
                                <p>Category:</p>
                                <h6><?= $data->category;?></h6>
                            </div>
                             <div class="d-flex gap-4">
                                <p>Sub Category:</p>
                                <h6><?= $data->sub;?></h6>
                            </div> 
                            <div class="d-flex gap-4">
                                <p>Subject:</p>
                                <h6><?= $data->subject;?></h6>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex gap-4">
                                <p>Ticket ID:</p>
                                <h6><?= $data->tno;?></h6>
                            </div>
                                                    
                            <div class="d-flex gap-4">
                                <p>Query:</p>
                                <h6><?= $data->detail;?></h6>
                            </div>
                               <?php if(!empty($data->image)){?>
                            <div class="d-flex gap-4">
                                <p>Attachment:</p>
                                <img src="<?= base_url().'uploads/support/'.$data->image;?>"  data-bs-toggle="modal" data-bs-target="#request">
                            </div>
                             <?php }?>
                            <div class="d-flex gap-4">
                                <p>Status:</p>
                                <button class="status <?= $data->status;?> rounded-pill"><?= $data->status;?></button>
                            </div>
                              <?php if($data->status=='Closed' && !empty($data->rating)){?>
                            <div class="d-flex gap-4">
                                <p>Rating:</p>
                                <img src="<?= base_url().'assets/images/'.$data->rating.'.png'; ?>" width="50">
                            </div>
                              <?php }?>
                        </div>
                    </div>

                </div>
                <div class="card-body">
                    <h4>Ticket Reply</h4>
                    <hr>
                     <?php foreach ($reply as $key){?>
                    <div class="row mb-1">
                        <div class="col-md-8">
                            <h5 style="font-weight: 300"><b><?= $key->user;?> :</b> <span><?= $key->answer;?></span></h5>
                              <?php if(!empty($key->image)){?>
                        <a href="<?= base_url().'uploads/support/'.$key->image;?>" target="_blank"> <img src="<?= base_url().'uploads/support/'.$key->image;?>" style="width: 15%; display: block;"></a> <?php } ?>
                        </div>
                        <div class="col-md-4">
                            <p class="w-100 text-right"><?=  date('d M Y h:i A',strtotime($key->date));?></p>
                        </div>
                    </div>
                     <?php }?>
                    
                    <?php if($data->status!='Closed'){?><hr>
                    <?= form_open_multipart('',['class'=>'rate_form','name'=>'myForm','id'=>'upload_form'])?>
                    <input type="hidden" name="ticket_id" value="<?=$data->id;?>">
                    <input type="hidden" name="user" value="You">
                    <div class="col-lg-6">   
                        <div class="form-group">
                            <label class="control-label mb-1">Reply <span class="red">*</span></label>
                            <textarea  name="answer" class="form-control" required="required" rows="5" style="height: inherit"></textarea>
                            <span class='alert-danger mt-10' id='error1'></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label mt-1">Add Attachment</label>
                            <input type="file" name="image" class="form-control" id="image">
                             <small>(Max size: 100KB)</small>
                        </div>
                        <input type="submit" id="submit" value="Submit" class="btn btn-primary">
                    </div>
                <?= form_close(); ?>
           <?php } else { if(empty($data->rating)){?> 
                 <?= form_open('',['class'=>'rate_form','name'=>'myForm','id'=>'upload_form1'])?>    
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name();?>" value="<?= $this->security->get_csrf_hash();?>" />  
                    <input type="hidden" name="ticket_id" value="<?=$data->id;?>">
                    <div class="col-lg-6">   
                        <div class="form-group">
                            <label class="control-label mb-1">Rating <span class="red">*</span></label>
                            <select name="rating" class="form-control form-select" required="required">
                                <option value="Excellent">Excellent</option>
                                <option value="Good">Good</option>
                                <option value="Okay">Okay</option>
                                <option value="Bad">Bad</option>
                                <option value="Very Bad">Very Bad</option>
                            </select>
                             <span class='alert-danger mt-10' id='error1'></span>
                        </div>
                       <input type="submit" id="submit" value="Submit" class="btn btn-primary">
                    </div>
                </form><?= form_close(); ?>
            <?php } }?>
                </div>
            </div>
        </div>
    </div>  
</div> 
   
   
<div class="clearfix"></div>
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
                          <img src="<?= base_url().'uploads/support/'.$data->image;?>" >
                        </div>
                    </div>                
            </div>
                 
        </div>
    </div>
</div>  
 <div class="clearfix"></div>
<div class="modal fade none-border" id="success" style="background: rgb(0 0 0 / 51%);">
    <div class="modal-dialog modal-sm" id="success-body"></div>
</div>  

<script>  
 $(document).ready(function(){  
      $('#upload_form').on('submit', function(e){  
           e.preventDefault();              
          if( document.myForm.answer.value === " " ) { document.getElementById("error1").innerHTML= "Please Enter Reply!";  return false;  } 
           else {document.getElementById("error1").innerHTML= "";
      
                $.ajax({  
                     url:"<?php echo base_url() ?>index.php/support/submit_reply",   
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
                          $("#success").modal('show');
                         document.getElementById("success-body").innerHTML= data;
                     }  
                });  
           }  
      });  
 });  
 </script>  
 <script>  
 $(document).ready(function(){  
      $('#upload_form1').on('submit', function(e){  
           e.preventDefault();              
          if( document.myForm.rating.value === " " ) { document.getElementById("error1").innerHTML= "Please Enter Rating!";  return false;  } 
           else {document.getElementById("error1").innerHTML= "";
      
                $.ajax({  
                     url:"<?php echo base_url() ?>index.php/support/submit_rating",   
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
                          $("#success").modal('show');
                         document.getElementById("success-body").innerHTML= data;
                     }  
                });  
           }  
      });  
 });  
 </script>  
   
 