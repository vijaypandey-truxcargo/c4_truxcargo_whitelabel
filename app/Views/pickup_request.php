<?php
$data = is_array($data ?? null) ? $data : array();
$pickup = is_iterable($pickup ?? null) ? $pickup : array();
$services = is_iterable($services ?? null) ? $services : array();
$pickupSlots = is_array($slot ?? null) && is_array($slot['data'] ?? null) ? $slot['data'] : array();
?>
<script>
    $(function(){
    var dtToday = new Date();    
    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();    
    var maxDate = year + '-' + month + '-' + day;
     $('#pickup_date').attr('min', maxDate);
});
    </script>
   <div class="content-inner container-fluid" id="page_layout">
        <div class="d-flex justify-content-between align-items-center my-5 gap-3">
          <div class="d-flex flex-column">
            <h3>Pickup Request </h3>
          </div>
          <div>
            <button type="button" class="btn btn-success btn-point rounded-pill mt-2  pull-right" data-bs-toggle="modal"  data-bs-target="#address">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="">
                    <path d="M12 4V20" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                    <path d="M20 11.9999H4" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                </svg> Add Request </button>
          </div>
        </div>

    <div class="row">
        <div class="col-lg-12 col-xl-12">
            <div class="gradient-bg-pick-request">
                <?= form_open('order/pickup_request',['autocomplete'=>'off']) ?><?= csrf_field() ?> 
                    <div class="row mt-20">
                        <div class="col-lg-4" >
                            <p class="input-group mb-2">
                                <input type="text" name="pur" placeholder="Pickup Request ID" class="form-control lh-lg">        
                            </p>
                        </div>
                        <div class="col-lg-4" >
                            <div class="input-group mb-2">                                
                                <input type="text" name="date" id="datepicker1" placeholder="Pickup Date" class="form-control lh-lg">  
                                <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                            </div>                            
                        </div>
                        <div class="col-lg-3" id="apply">
                              <input type="submit" name="apply" value="Apply" class="btn btn-success  btn-green-gradient w-50  lh-lg mr-1">    
                                <input type="submit" name="clear" value="Clear" class="btn btn-light  lh-lg"> 
                          </div>
                      </div>  
                       <?= form_close();?>
                <hr style="border-bottom-color: #fff">
                
            </div>
        </div>
        
    </div>
    <div class="row">
        <div class="col-lg-12">
            <?php  $error=session()->getFlashdata('error');  $error_class=session()->getFlashdata('error_class');    if($error):?>
                <div class="alert alert-dismissible <?= $error_class;?>"><strong><?= $error;?></strong> </div>
            <?php endif;?>    
        </div>
        <div class="col-sm-12 mt-3">
            <div class="card">
                <div class="card-body">                    
                    <div class="fancy-table table-responsive mt-4 border rounded">
                        <table id="basic-table" class="table table-striped mb-0" role="grid">
                            <thead>
                                <tr>
                                    <th scope="col">Pickup ID </th>
                                    <th scope="col">Pickup Point </th>
                                    <th scope="col">Pickup date & Time</th>
                                    <th scope="col">Package Count</th>
                                    <th scope="col">Center </th>
                                    <th scope="col">Delivery Partner</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($pickup_list_unavailable)){ ?>
                                <tr><td colspan="6">Pickup requests could not be loaded. Please refresh the page or try again shortly.</td></tr>
                                <?php } elseif(empty($data)){ ?>
                                <tr><td colspan="6">No pickup requests found.</td></tr>
                                <?php } ?>
                                <?php foreach ($data as $data):?>
                                <tr> 
                                    <td><p style=" color: #7939CC;  font-size: 14px;"><?= $data['pickup_id'];?> </p><span> <?= $data['date'];?></span></td>
                                    <td><?= $data['location'];?><br> <?= $data['address'];?></td>
                                    <td><?= $data['pickup_date'];?> <br> <?= $data['pickup_time'];?></td>
                                    <td><?= $data['package_count'];?></td>
                                    <td><?= $data['center'];?></td> 
                                    <!--<td class="text-uppercase">-->
                                    <!--    <img src="<?= base_url('assets/images/index/deliverey.png');?>" alt="" srcset="" style="width: 100px">-->
                                    <!--    <span><b><?php $part = str_replace('DELHIVERY','',$data['partner']); echo str_replace('Delhivery','',$part)?></b></span>-->
                                    <!--</td>-->
                                    <td class="text-uppercase">
                                        <?php 
                                        $partner = strtolower($data['partner']);
                                    
                                        if(strpos($partner, 'bluedart') !== false){
                                            $img = 'bluedart_image.png';
                                        } else {
                                            $img = 'deliverey.png';
                                        }
                                        ?>
                                    
                                        <img src="<?= base_url('assets/images/index/'.$img);?>" style="width:100px;">
                                    
                                        <span>
                                            <b>
                                                <?php 
                                                $part = str_replace('DELHIVERY','',$data['partner']); 
                                                echo str_replace('Delhivery','',$part);
                                                ?>
                                            </b>
                                        </span>
                                    </td>
                                </tr> 
                               <?php endforeach;?>                                
                            </tbody>
                        </table>
                    </div>
                     <p class="pagination"><?php echo $links; ?></p>   
                </div>
            </div>
        </div>
    </div>
</div>
        <div class="modal fade none-border" id="success" style="background: rgb(0 0 0 / 51%);">
          <div class="modal-dialog modal-sm">
           <div class="modal-content">           
              <div class="modal-body text-center">
                <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group mt-4">
                            <h6 class="control-label mt-4 text-bold mb-4" id="successerror"></h6>
                         </div>
                    </div>
                </div>    
              </div>
              <div class="modal-footer">                
                <a href="<?= site_url('order/pickup_request');?>" class="btn btn-danger" >Close</a>
              </div>
           </div> 
         </div>
        </div>
       
         
     <!-- Modal pickup -->
    <div class="modal fade none-border" id="address">
      <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><strong>New Pickup Request</strong></h4>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?= form_open('',['autocomplete'=>'off','id'=>'ship_form','name'=>'myForm','onkeydown'=>"return event.key != 'Enter';"]) ?><?= csrf_field() ?>
            <div class="modal-body rate_form">
                <div class="row">
                    
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Service<span class="red">*</span></label>
                            <select name="service" id="service" class="form-select form-control">
                                <option value="">Select Service</option>
                                <?php foreach($services as $service): ?>
                                    <option value="<?= $service->id ?>" 
                                        data-vendors='<?= json_encode($service->vendor_array) ?>'>
                                        <?= $service->name ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class='alert-danger' id='error0'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Shipping Partner<span class="red">*</span></label>
                            <select name="panel" id="panel" class="form-select form-control">
                                <option value="">Select Shipping Partner</option>
                            </select>
                             <span class='alert-danger' id='error1'></span>
                        </div>
                    </div>
                    
                    <!--<div class="col-lg-6">     -->
                    <!--    <div class="form-group">-->
                    <!--        <label class="control-label mb-1">Shipping Partner<span class="red">*</span></label>-->
                    <!--        <select name="panel" id="panel" class="form-select form-control choose w-100">-->
                    <!--            <option value="">Please select</option>-->
                    <!--           <?php foreach($waybill['data'] as $waybill):?>-->
                    <!--           <option value="<?= $waybill['panel'];?>"><?= $waybill['name'];?></option>-->
                    <!--            <?php endforeach;?>-->
                    <!--        </select>-->
                    <!--        </select>-->
                    <!--        <span class='alert-danger' id='error1'></span>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Warehouse<span class="red">*</span></label>
                            <select name="pickup_point" class="form-select form-control choose">
                                <option value="">Please select</option>
                                <?php foreach($pickup as $pick):?>
                                <option value="<?= $pick->id;?>"><?= $pick->nickname;?> (<?= $pick->address;?>-<?= $pick->pincode;?>)</option>
                                <?php endforeach;?>
                            </select>
                            <span class='alert-danger' id='error2'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Expected Package Count <span class="red">*</span></label>
                            <input  name="package_count" type="text" onKeyUp="checkInput(this);" maxlength="3"  placeholder="Enter Expected Package Count" class="form-control">
                            <span class='alert-danger' id='error3'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Weight (KG) <span class="red">*</span></label>
                            <input name="weight" id="pickup_weight" type="number" min="0.01" step="0.01" inputmode="decimal" placeholder="Enter Weight (e.g. 5.5)" class="form-control" required>
                            <span class='alert-danger' id='error_weight'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1"> Pickup Date <span class="red">*</span></label>
                            <div class="input-group">
                                <input  name="pickup_date" id="pickup_date" onchange="akk()"  type="text" placeholder="Enter Pickup Date" class="form-control">    
                              <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                            </div>
                            <span class='alert-danger' id='error4'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Pickup Time <span class="red">*</span></label>
                            <select name="pickup_time" id="pickup_time" class="form-select form-control">
                               <?php foreach($slot['data'] as $slot):?>
                               <option value="<?= $slot['value'];?>"><?= $slot['title'];?></option>
                                <?php endforeach; if($user->id==34){?>
                                <option value="20:00">06:00 pm - 08:00 pm</option>
                                <?php }?>
                            </select>
                            <span class='alert-danger' id='error5'></span>
                        </div>
                    </div>                     
                </div>    
            </div>
             <div class="bordertop-delete-modal">

                </div>
            <div class="modal-footer m-auto d-block text-center mt-2">
                    <button type="submit" id="submit" class="btn btn-success lh-lg">Add Pickup Request</button>
                    <button type="button" class="btn btn-outline-danger lh-lg" data-bs-dismiss="modal">Cancel Request</button>
                </div>
            
            <?= form_close();?>
        </div>
      </div>
    </div>
     
    <script>  
    
        $('#service').on('change', function() {
             $('#panel').empty();
            var vendors = $(this).find(':selected').data('vendors');
            
            $('#vendor').html('<option value="">Select Vendor</option>');

            if(vendors){
                vendors.forEach(function(vendor){
                    $('#panel').append(
                        '<option value="'+vendor+'">'+vendor+'</option>'
                    );
                });
            }
        });
    
        function akk(){  
             var time = <?= date('Hi')?>; 
           var today = '<?= date('Y-m-d')?>';
           var date =  $('#pickup_date').val();
           if(date===today && time>=1400){
                $('#submit').css('opacity', '0'); 
                 $('#pickup_time').prop('disabled', true);
                  document.getElementById("error4").innerHTML= "Please Select Next Day Date !";
           }
           else { $('#submit').css('opacity', '1');  
               $('#pickup_time').prop('disabled', false);
                document.getElementById("error4").innerHTML= "";
           }
        }
       
      $('option').each(function() {
        var optionText = this.text;
        var newOption = optionText.substring(0, 60);
        if(optionText.length>60){
           $(this).text(newOption + '...');
        }   
      });
      
    $(document).ready(function(){  
        $('#pickup_weight').on('input', function(){
            var value = this.value.replace(/[^0-9.]/g, '');
            var decimalAt = value.indexOf('.');
            if(decimalAt !== -1){
                value = value.substring(0, decimalAt + 1) + value.substring(decimalAt + 1).replace(/\./g, '');
            }
            this.value = value;
        });

        $('#ship_form').on('submit', function(e){  
           e.preventDefault(); 
            var r0=r1=r2=r3=r4=r5=r6=0;

            // ✅ Service validation
            if(document.getElementById("service").value == ""){
                r0=0;
                document.getElementById("error0").innerHTML= "Please Select Service!";
            }else{
                r0=1;
                document.getElementById("error0").innerHTML= "";
            }

            // Shipping Partner
            if(document.myForm.panel.value == ""){
                r1=0;
                document.getElementById("error1").innerHTML= "Please Select Shipping Partner!";
            }else{
                r1=1;
                document.getElementById("error1").innerHTML= "";
            }

            // Warehouse
            if(document.myForm.pickup_point.value == ""){
                r2=0;
                document.getElementById("error2").innerHTML= "Please Select Warehouse!";
            }else{
                r2=1;
                document.getElementById("error2").innerHTML= "";
            }

            // Package Count
            if(document.myForm.package_count.value == ""){
                r3=0;
                document.getElementById("error3").innerHTML= "Please Enter Expected Package Count!";
            }else{
                r3=1;
                document.getElementById("error3").innerHTML= "";
            }

            var weightInput = document.getElementById("pickup_weight");
            var weightValue = weightInput.value.trim();
            if(weightValue === "" || !/^(?:\d+\.?\d*|\.\d+)$/.test(weightValue) || parseFloat(weightValue) <= 0){
                r6=0;
                document.getElementById("error_weight").innerHTML= "Enter a valid weight, such as 5.5 KG!";
            }else{
                r6=1;
                document.getElementById("error_weight").innerHTML= "";
            }

            // Date
            if(document.myForm.pickup_date.value == ""){
                r4=0;
                document.getElementById("error4").innerHTML= "Please Select Date!";
            }else{
                r4=1;
                document.getElementById("error4").innerHTML= "";
            }

            // Time
            if(document.myForm.pickup_time.value == ""){
                r5=0;
                document.getElementById("error5").innerHTML= "Please Select Time!";
            }else{
                r5=1;
                document.getElementById("error5").innerHTML= "";
            }
           
            if(r0===1 && r1===1 && r2===1 && r3===1 && r4===1 && r5===1 && r6===1){
             $.ajax({  
                url:"<?= site_url('order/send_request_new') ?>",   
                method:"POST",  
                data:new FormData(this),  
                contentType: false,  
                cache: false,  
                processData:false,  
                beforeSend: function() {
                    $('#loader').css('display', 'block');
                    $('#address').modal('hide');
                }, 
                success:function(data){  
                    $('#loader').css('display', 'none'); 
                     $("#success").modal('show'); 
                     document.getElementById("successerror").innerHTML= data;
                }  
             });  
           }  
        });  
      });  
    </script>  
<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
