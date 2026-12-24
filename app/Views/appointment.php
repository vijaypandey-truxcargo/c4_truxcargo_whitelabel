<style>
    .rate_form .form-group{
    margin: 10px 0;
}
.rate_form .form_flex {
    display: flex;
    justify-content: space-between;
    gap: 20px;
  
}

</style>
<div class="content-inner hlo container-fluid" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3>Delivery Appointment</h3>
        </div>
        <div>
            <button type="button" class="btn btn-success btn-appoint rounded-pill mt-2" data-bs-toggle="modal" data-bs-target="#address">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="">
                    <path d="M12 4V20" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                    <path d="M20 11.9999H4" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                </svg> Add Appointment
            </button>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="weight_reconcilation_bg" style="padding: 1rem" style="background: linear-gradient(93deg, rgba(17, 35, 165, 0.75) 0%, rgba(121, 57, 204, 0.52) 100%);">
                <?= form_open('appointment/',['class'=>"rate_form"])?>
                    <div class="row">
                        <div class="col-lg-3">
                          <div class="form-group w-100">
                            <input type="text" name="lrnum" placeholder="Search BY LR/AWB"  class="form-control ">
                          </div>
                        </div>
                        <div class="col-lg-3">
                         <div class="form-group w-100">
                           <select class="form-control form-select choose" name="date" id="date" onchange="dateSearch()">
                            <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All Dates</option>
                            <option value="Today" <?php if($this->session->userdata('date')=='Today'){echo 'selected="selected"';}?>>Today</option>
                            <option value="Yesterday" <?php if($this->session->userdata('date')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                            <option value="7 Days" <?php if($this->session->userdata('date')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                            <option value="30 Days" <?php if($this->session->userdata('date')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                            <option value="This Month" <?php if($this->session->userdata('date')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                            <option value="Last Month" <?php if($this->session->userdata('date')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                            <option value="Custom Range" <?php if($this->session->userdata('date')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                           </select>     
                         </div>
                        </div>    
                        <div class="col-lg-3" id="show" style="display:<?php if($this->session->userdata('date1')){echo 'block';} else {echo 'none';}?>">
                            <div class="form-group">
                                <input type="date" name="date1" class="form-control" value="<?= $this->session->userdata('date1');?>">        
                            </div>
                        </div>
                        <div class="col-lg-3" id="show1" style="display:<?php if($this->session->userdata('date2')){echo 'block';} else {echo 'none';}?>">
                            <div class="form-group">
                                <input type="date" name="date2" class="form-control" value="<?= $this->session->userdata('date2');?>">        
                            </div>
                        </div> 
                        <div class="col-lg-1" style="width: 1%"><div class="border-end" style="height: 100%"></div></div>
                        <div class="col-lg-2">
                         <div class="form-group">
                             <input type="submit" name="submit" value="Search" class="btn btn-success btn-green-gradient w-100">   
                          </div>
                        </div>
                        <div class="col-lg-2">
                         <div class="form-group">
                               <input type="submit" name="clear" value="Clear Filter" class="btn btn-light w-100">   
                          </div>
                        </div>
                    </div>
                 <?= form_close();?>   
            </div>
        </div>
        <div class="col-lg-12">
                <?php  $error=$this->session->flashdata('error');  $error_class=$this->session->flashdata('error_class');    if($error):?>
                     <div class="alert alert-dismissible <?= $error_class;?>"><strong><?= $error;?></strong> </div>
                <?php endif;?>    
        </div>
        <div class="col-lg-12 mt-3">
            <div class="card">
                <div class="card-body">

                    <div class="table-responsive border rounded">
                        <table class="table" >
                            <thead>
                                <tr>
                                    <th>LR No. </th> 
                                    <th>Appointment Date </th>  
                                    <th>Slot Time </th>
                                    <th>PO Number</th>
                                    <th>PO Copy</th>
                                    <th>ASN</th>
                                    <th>Appointment ID</th>  
                                    <th>Status</th>
                                    <th>Remark</th>
                                </tr>
                            </thead>
                             <tbody>
                               <?php foreach ($key as $data):?>
                               <tr>
                                   <td><?= $data->lrnum;?></td> 
                                   <td><?= date('d M, Y', strtotime($data->date));?></td>
                                   <td><?= $data->start.'-'.$data->end;?></td>  
                                   <td><?= $data->po;?></td>
                                   <td><?php if(!empty($data->image)){ echo '<a href="'. base_url("uploads/support/{$data->image}").'" target="_blank"><i class="fa fa-paperclip"></i> Attachment</a>';}?></td>
                                   <td><?= $data->asn;?></td>
                                   <td><?= $data->aid;?></td>
                                   <td><?= $data->status;?></td>
                                   <td><?= $data->remark;?></td>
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
        
</div>    
  <!-- Modal appointment -->
    <div class="modal fade" id="address" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-appoitment">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalCenterTitle"><b>Register Your Appointment</b></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>           
            <form autocomplete="off" id="upload_form" name= "myForm" method="post" class="rate_form">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name();?>" value="<?= $this->security->get_csrf_hash();?>" />  
                <div class="modal-body">
                  <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group">
                            <label class="control-label mb-1">LR No <span class="red">*</span></label>
                            <select class="form-control form-select " id="lrnum" data-placeholder="Choose a LR..." name="lrnum">
                                <option value="">Select A LR No.</option>
                                <?php foreach($order as $order){?>
                                <option data-min="<?= date('Y-m-d', strtotime($order->edd."+1 day"));?>" value="<?= $order->lrnum;?>"><?= $order->lrnum;?></option>
                                <?php }?>
                            </select> 
                            <span class='alert-danger' id='error1'></span>
                        </div>
                    </div>
                    <div class="col-lg-12"> 
                          <div class="form-group">
                            <label class="control-label mb-1">Appointment Date <span class="red">*</span></label>
                             <div class="input-group mb-2"> 
                                 <input  name="date" id="datepicker"  type="text" placeholder="Appointment Date" class="form-control">
                                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                            </div>
                            <span class='alert-danger' id='error2'></span>
                        </div>
                    </div>
                    <div class="col-lg-6"> 
                        <div class="form-group">
                            <label class="control-label mb-1"> Start Time <span class="red">*</span></label>
                            <select class="form-control form-select"  id="start" name="start">
                                <option value="">Select Start Time</option>
                                <?php 
                                $start = '0800';
                                $end = '2000';
                                $date_end = date_create($end);
                                for($date = date_create($start);$date <= $date_end; $date->modify('+30 Minutes')){?>
                                <option value="<?= $date->format('h:i A')?>"><?= $date->format('h:i A')?></option>
                                <?php }?>
                            </select>
                            <span class='alert-danger' id='error3'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">End Time <span class="red">*</span></label>
                            <select class="form-control form-select"  id="end" name="end">
                                <option value="">Select End Time</option>
                                <?php 
                                $start = '0830';
                                $end = '2200';
                                $date_end = date_create($end);
                                for($date = date_create($start);$date <= $date_end; $date->modify('+30 Minutes')){?>
                                <option value="<?= $date->format('h:i A')?>"><?= $date->format('h:i A')?></option>
                                <?php }?>
                            </select>
                            <span class='alert-danger' id='error4'></span>
                        </div>
                    </div>                    
                    <div class="col-lg-12">     
                        <div class="form-group">
                            <label class="control-label mb-1">Appointment ID </label>
                            <input  name="aid" id="aid" type="text" autocomplete="off"  placeholder="Appointment ID" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">#PO <span class="red">*</span></label>
                            <input  name="po" id="po" type="text" placeholder="#PO" class="form-control" >
                            <span class='alert-danger' id='error5'></span>                           
                        </div>
                    </div>
                     <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">ASN </label>
                            <input  name="asn" id="asn" type="text" placeholder="ASN" class="form-control" >
                        </div>
                    </div>
                      <div class="col-lg-12">     
                        <div class="form-group">
                            <label class="control-label mb-1">PO Copy</label>
                            <input type="file" name="image" class="form-control" id="image">
                            <small>(Max size: 100KB)</small>
                        </div>
                    </div>
                  </div>    
                </div>
                <div class="modal-footer">
                  <input type="submit" id="submit" value="Add Appointment" class="btn btn-success btn-green-gradient lh-lg w-100">
                </div>                
            </form> 
           </div>
         </div>
        </div>
      
       <div class="modal fade none-border " id="warehouse"style="background: rgb(0 0 0 / 51%);">
          <div class="modal-dialog modal-sm">
           <div class="modal-content">           
              <div class="modal-body text-center">
                <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group mt-4">
                            <h6 class="control-label mt-4 text-bold mb-4" id="msg"></h6>                            
                         </div>
                    </div>
                </div>    
              </div>
              <div class="modal-footer">                
                 <a href="<?= base_url('appointment');?>" class="btn btn-primary" >OK</a>
              </div>
           </div> 
         </div>
        </div>
  <script>
        $(document).ready(function(){ 
            $('#datepicker').datepicker({
                dateFormat: "yy-mm-dd",
                minDate: 0
            });
        });
            
        $('#lrnum').change(function() {
           var $selected = $(this).find('option:selected');
           var minDate = $selected.data('min');   
           if(minDate!== ''){
             $('#datepicker').val("");
             $('#datepicker').datepicker('option', 'minDate', new Date(minDate));
           }
         });
           $('#start').on('change', function () { 
           $.ajax({  
                     url:"<?php echo base_url() ?>index.php/appointment/end_time",   
                      method:"POST",  
                     data:{[csrfName]: csrfHash,start:this.value}, 
                     beforeSend: function() {
                        $('#loader').css('display', 'block');
                      }, 
                     success:function(data){ 
                        $('#loader').css('display', 'none');
                         document.getElementById("end").innerHTML= data;                         
                     }  
                }); 
           });
  
          $(document).ready(function(){  
              $('#upload_form').on('submit', function(e){  
                e.preventDefault();   
                var r1=r2=r3=r4=r5=0;
                var fileName = document.getElementById("image").value;
                var idxDot = fileName.lastIndexOf(".") + 1;
                var extFile = fileName.substr(idxDot, fileName.length).toLowerCase();
                 let image = document.forms['upload_form']['image'];
                if( document.myForm.lrnum.value == "") { document.getElementById("error1").innerHTML= "Please Enter LR No!";} 
                else { r1=1; document.getElementById("error1").innerHTML= "";}
                
                if(document.myForm.date.value == "" ){ document.getElementById("error2").innerHTML= "Please Enter Appointment Time !"; } 
                else { r2=1; document.getElementById("error2").innerHTML= "";}
              
                if(document.myForm.start.value == "" ){ document.getElementById("error3").innerHTML= "Please Enter Start Time !";  } 
                else { r3=1; document.getElementById("error3").innerHTML= "";}
          
                if(document.myForm.end.value == "" ){ document.getElementById("error4").innerHTML= "Please Enter End Time !"; } 
                else { r4=1; document.getElementById("error4").innerHTML= "";}
               
                if(document.myForm.po.value == "" ){ document.getElementById("error5").innerHTML= "Please Enter #PO !";  }
                else { r5=1; document.getElementById("error5").innerHTML= "";
                    if(fileName!==""){
                        let kb = image.files[0].size / 1024; 
                        if ((extFile=="jpg" || extFile=="jpeg" || extFile=="png" ||  extFile=="pdf") && kb<=200){r5=1; document.getElementById("error5").innerHTML= "";}
                        else if(kb>200){ r5=0;document.getElementById("error5").innerHTML= "Size is greater than 100kb";} 
                        else{ r5=0;document.getElementById("error5").innerHTML= "Only jpg/jpeg/png and pdf files are allowed!";}                     
                    }                
                }
                if(r1===1 && r2===1 && r3===1 && r4===1 && r5===1){  
                    $.ajax({  
                        url:"<?php echo base_url()?>index.php/appointment/submit",   
                        method:"POST",  
                        data:new FormData(this),  
                        contentType: false,  
                        cache: false,  
                        processData:false,  
                        beforeSend: function() {
                           $('#address').modal('hide');
                           $('#loader').css('display', 'block');
                        }, 
                        success:function(data){ 
                           $('#loader').css('display', 'none'); 
                           $("#warehouse").modal('show');
                           if(data==='1'){ var msg= "<font style='color:green'>Successfully Added Appointment</font>";  }
                           else { var msg="<font style='color:red'>Failed To Added Appointment</font>"; }
                           document.getElementById("msg").innerHTML= msg;
                        }  
                    });  
                }  
             });
        });  
    </script>   
 
      