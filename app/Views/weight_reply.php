<div class="content-inner hlo container-fluid pb-0" id="page_layout">          
    <div class="d-flex justify-content-between align-items-center mb-5 gap-3">
        <div class="d-flex flex-column">
            <h3>Weight Dispute </h3>
        </div>
        <div>
          <button onclick="window.history.back()" class="btn btn-success pull-right"><i class="fa fa-reply"></i> Back</button>    
        </div>
    </div>
    <?php  $day =  (strtotime(date('Y-m-d')) - strtotime($data->date))/60/60/24;
            if(empty($key->status) && $day>7){ $status='Auto Accepted';}
            else if(empty($key->status)){ $status='Open';}
            else {$status = $data->status;}
    ?>
    
        <div class="card mt-5">
            <div class="card-header"><h4 style="color: #7939CC"><strong> Infomation</strong> </h4> </div>
            <div class="card-body card-block">
                <div class="row form-group logis">
                  <div class="col-lg-3 col-sm-6"><label class="form-control-label">Created Date :</label></div>
                  <div class="col-lg-3 col-sm-6"><?= date('d M Y h:i A',strtotime($data->date));?></div>
                  <div class="col-lg-3 col-sm-6"><label class="form-control-label">AWB/LR Number:</label></div>
                  <div class="col-lg-3 col-sm-6"><?= $data->awb;?></div>
                  <div class="col-lg-3 col-sm-6"><label class=" form-control-label">Initial Weight  :</label></div>
                  <div class="col-lg-3 col-sm-6"><?= $data->weight;?> <?php if(empty($data->wallet)){ echo 'gms';} else {echo 'kg';} ?></div>
                  <div class="col-lg-3 col-sm-6"><label class=" form-control-label">Charged Weight:</label></div>
                  <div class="col-lg-3 col-sm-6"><?= $data->charged_weight;?> <?php if(empty($data->wallet)){ echo 'gms';} else {echo 'kg';} ?></div>
                  <div class="col-lg-3 col-sm-6"><label class=" form-control-label">Initial Amount :</label></div>
                  <div class="col-lg-3 col-sm-6"><i class="fa fa-inr"></i> <?= $data->pre_amt;?></div>
                  <div class="col-lg-3 col-sm-6"><label class=" form-control-label">Charged Amount:</label></div>
                  <div class="col-lg-3 col-sm-6"><i class="fa fa-inr"></i> <?= $data->amount;?></div>
                  <div class="col-lg-3 col-sm-6"><label class=" form-control-label">Dispute Description</label></div>
                  <div class="col-lg-3 col-sm-6"><?= $data->detail;?></div>
                  <?php if(!empty($data->uimage)){?>
                  <div class="col-lg-3 col-sm-6"><label class=" form-control-label">Attachment :</label></div>
                  <div class="col-lg-3 col-sm-6"><img src="<?= base_url().'uploads/weight/'.$data->uimage;?>" width="150" style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#request"></div>
                  <?php }?>
                  <div class="col-lg-3 col-sm-6"><label class=" form-control-label">Status :</label></div>
                  <div class="col-lg-3 col-sm-6"><span class="status <?= $data->status;?>"><?= $status;?></span></div>
                </div>
            </div>
        </div>
        <div class="card mt-4">          
            <div class="card-body ">
             <?php
             if(!empty($reply)){ echo '  <h4 class="mb-3" style="color: #7939CC"><strong> Reply</strong> </h4> ';}
             foreach ($reply as $key){?>               
                <div class="row form-group mb-2">
                    <div class="col-lg-9">
                        <label class=" form-control-label"><?= $key->user;?> :</label> <?= $key->answer;?>
                        <?php if(!empty($key->image)){?>
                        <a href="<?= base_url().'uploads/weight/'.$key->image;?>" target="_blank"> <img src="<?= base_url().'uploads/weight/'.$key->image;?>" style="width: 30%; display: block;"></a> <?php } ?>
                    </div>
                    <div class="col-lg-3" style="text-align: right"><?=  date('d M Y h:i A',strtotime($key->date));?></div>
                </div>
             <?php echo ' <hr>';}?>
               
           <?php if($data->status!='Close'){
               echo '<div class="training-form  mt-5 col-lg-6"> <h4 class=" mb-3"><strong> Write your messsage</strong> </h4><hr> ';
               echo form_open_multipart('',['class'=>'rate_form','name'=>'myForm','id'=>'upload_form'])?>
                    <input type="hidden" name="ticket_id" value="<?=$data->id;?>">
                    <input type="hidden" name="user" value="You">
                    <div class="col-lg-12">   
                        <div class="form-group">
                            <label class="control-label mb-1">Message <span class="red">*</span></label>
                            <textarea  name="answer" class="form-control" required="required" rows="5"></textarea>
                            <span class='alert-danger mt-10' id='error1'></span>
                        </div>
                         <div class="form-group">
                            <label class="control-label mt-1"> Attachment</label>
                            <input type="file" name="image" class="form-control" id="image">
                             <small>(Max size: 100KB)</small>
                        </div>
                        <input type="submit" id="submit" value="Submit" class="btn btn-primary">
                    </div>
           <?php echo form_close(); echo '</div>';} ?>
            </div>
        </div>
    </div>
<div class="clearfix"></div>
<div class="modal fade none-border" id="request">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><strong>Attachment</strong></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body"> 
                <div class="row">                                        
                    <div class="col-md-12">                             
                        <img src="<?= base_url().'uploads/weight/'.$data->uimage;?>" style="width: 100%">
                    </div>
                </div>                
            </div>                 
        </div>
    </div>
</div>  
<div class="modal fade none-border show" id="success" style="background: rgb(0 0 0 / 51%);">
        <div class="modal-dialog modal-sm" id="success-body"></div>
</div>     
 
<script>  
 $(document).ready(function(){  
      $('#upload_form').on('submit', function(e){  
           e.preventDefault();              
          if( document.myForm.answer.value === " " ) { document.getElementById("error1").innerHTML= "Please Enter Reply!";  return false;  } 
           else {document.getElementById("error1").innerHTML= "";
      
                $.ajax({  
                     url:"<?= site_url('reconciliation/submit_reply') ?>",   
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
  
<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
