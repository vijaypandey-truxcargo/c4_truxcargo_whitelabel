<div class="content-inner container-fluid pb-0" id="page_layout">
    <?php include 'profile_top.php';?>   
    <div class="row mt-5">        
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="tab-content primary_info_profile" id="pills-tabContent-1">
                        <div class="tab-pane fade show active" id="pills-home-fill" role="tabpanel" aria-labelledby="pills-home-tab-fill">
                            <div class="col-lg-12">
                                <div class="">
                                    <div class="card-header" style="border: none" ;>
                                        <div class="header-title">
                                            <h4 class="card-title">Training</h4>
                                        </div>
                                    </div>
                                    <div class="">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class='rate_form training-form'>
                                                        <div class="form-group mb-4">
                                                            <h4>Book Training Slot</h4>
                                                            <hr>
                                                        </div>
                                                        <div class="training-slot">
                                                             <?= form_open('',['autocomplete'=>'off','id'=>'ship_form','name'=>'shipForm','onkeydown'=>"return event.key != 'Enter';"]) ?><?= csrf_field() ?>
                                                            <div class="form-group w-100">
                                                                <label>Training Date <span class="red">*</span> </label>
                                                                  <input name="date" id="datepicker" type="date" placeholder="Date" class="form-control">
                                                                  <span class="red" id="derror"></span>
                                                            </div>
                                                            <div class="form-group w-100">
                                                                <label class="form-label">Training Time <span class="red">*</span></label>
                                                               <select name="time" id="time"  placeholder="Time" class="form-control choose">
                                                                <option value="11:00 AM To 12:00 AM"> 11:00 AM To 12:00 AM </option> 
                                                                <option value="12:00 AM To 01:00 PM"> 12:00 AM To 01:00 PM </option> 
                                                                <option value="03:00 PM To 04:00 PM"> 03:00 PM To 04:00 PM </option>
                                                                <option value="04:00 PM To 05:00 PM"> 04:00 PM To 05:00 PM </option>
                                                                <option value="05:00 PM To 06:00 PM"> 05:00 PM To 06:00 PM </option>
                                                               </select>    
                                                                <span class="red" id="terror"></span>
                                                            </div>
                                                            <div class="form-group w-100">
                                                                <label>Message</label>
                                                                  <textarea rows="5" name="note" id="note" type="text" placeholder="Enter Your Message" class="form-control"></textarea>
                                                            </div>
                                                           <div class="form-group w-100">
                                                                <button type="submit"  class="btn btn-primary btn-bank mt-5  w-100 lh-lg">Book Slot</button>
                                                            </div>
                                                               <?= form_close();?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class=" training-vdo-form">
                                                        <div class="form-group mb-4">
                                                            <h4> Training Videos</h4>
                                                            <hr>
                                                        </div>
                                                        <div class="training-slot ">
                                                            <p style="color: #7939CC">Book a training session to get
                                                                more features of <?= $wconfig->company;?>'s Client Panel i.e. how to
                                                                book shipment, create pickup points and pickup requests,
                                                                and many more features which help you to access the
                                                                dashboard easily and also get training based upon your
                                                                requirements.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                    <hr>
                                    <div class="container">
                                        <h4 class="card-title  mt-5">My Training</h4>
                                        <div class="card shadow mt-3">
                                              <?php if(!empty($data)){?>       
                                            <div class="table-responsive">
                                                    <table class="table table-striped table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Training Date</th>
                                                                <th>Time Slot</th>
                                                                <th>Note</th>
                                                                <th>Remark</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                              <?php foreach ($data as $data){?>
                                        <tr>
                                            <td><?= date('d M, Y', strtotime($data->date));?></td>
                                            <td><?= $data->time;?></td>
                                            <td><?= $data->note;?></td>
                                             <td><?= $data->msg;?></td>
                                            <td><?= $data->status;?></td></tr>
                                        <?php }?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                               <?php } else{?>
                                <img src="<?= base_url('assets/images/training.jpg');?>" style="width: 50%; margin: auto; display: block;"> 
                                <?php }?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                       </div>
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
       $('#ship_form').on('submit', function(e){  
        e.preventDefault(); 
        var r1=r2=0;       
        var date = '<?= date('Y-m-d');?>';
        var time = <?= date('H')?>;
        var time1=0;
        let text =  document.getElementById("time").value;
        const myArray = text.split(":");
        if(myArray[0]<6){time1= parseInt(myArray[0]) + parseInt(12);}else {time1=myArray[0];}
        if(document.shipForm.date.value === "") { r1=0; document.getElementById("derror").innerHTML= "Please Select Date";} 
        else { r1=1; document.getElementById("derror").innerHTML= " ";}
        
        if(document.getElementById("time").value=== "") { r2=0; document.getElementById("terror").innerHTML= "Please Select Time";} 
        else if(date===document.shipForm.date.value && time1<time){ r2=0; document.getElementById("terror").innerHTML= "Please Select Correct Time";} 
        else { r2=1; document.getElementById("terror").innerHTML= " ";}
          
        if(r1===1 && r2===1) {
            $.ajax({  
                url:"<?= site_url('training/book') ?>",   
                method:"POST",  
                data:new FormData(this),  
                contentType: false,  
                cache: false,  
                processData:false,  
                beforeSend: function(){ $('#loader').css('display', 'block'); }, 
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
