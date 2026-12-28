<style>.pickup-filter-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:10px}.pickup-filter-actions .btn{margin:0!important;white-space:nowrap}</style>
<style>.On{color: green;} .Off{color: red}</style>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
       
            <?php if(in_array("Add Warehouse", $GLOBALS['permission'])){   ?>
            <div style="margin-bottom:15px; width:100%; display:flex; justify-content:space-between; align-items:center;">

            <!-- LEFT: TITLE -->
            <h3 style="margin:0;">All Warehouse</h3>

            <!-- RIGHT SIDE BUTTONS -->
            <div style="display:flex; align-items:center; gap:10px;">

              <button class="btn btn-success mt-1 pull-right" type="button" data-toggle="modal" data-target="#address"><i class="fa fa-plus"></i> Add New Warehouse</button>
            
                <button id="exportSampleBtn" type="button" class="btn btn-success">
                        Download Sample
                    </button>
                <?= form_open_multipart('admin/order/import_warehouse', [
                    'style' => 'display:flex; align-items:center; gap:10px; margin:0;'
                ]); ?><?= csrf_field() ?>

                    <input type="file" name="file" class="form-control" accept=".csv,text/csv" style="max-width:200px;">

                    <input type="submit" class="btn btn-success" name="importSubmit" value="IMPORT">

                <?= form_close(); ?>

            </div>
        </div>
        <?php  }?>      
 	  <div class="clearfix"></div>
 	   <div class="col-lg-12">
                <?php
                    $error = session()->getFlashdata('error');
                    $error_class = session()->getFlashdata('error_class');
                    if ($error):
                ?>
                <div class="alert alert-dismissible <?= $error_class; ?>">
                    <strong><?= $error; ?></strong>
                </div>
                <?php endif; ?>
                <?php if (!empty($import_result_download)): ?>
                    <a class="btn btn-primary" id="downloadWarehouseImportResult" href="<?= site_url('admin/order/download_warehouse_import_result'); ?>">Download Result CSV</a>
                    <script>
                        setTimeout(function () {
                            window.location.href = <?= json_encode(site_url('admin/order/download_warehouse_import_result')); ?>;
                        }, 2500);
                    </script>
                <?php endif; ?>
            </div>

            <div class="clearfix"></div>
            <div class="bs-example4" data-example-id="contextual-table">
                <?= form_open('admin/order/warehouse');?><?= csrf_field() ?>
                <div class="col-lg-3">
                  <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id'] ?? '')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($customer as $key){ ?>
                           <option value="<?php echo $key->id;?>" <?php if(($filters['login_id'] ?? '')==$key->id){echo 'selected="selected"';}?>><?= esc($key->first.' '.$key->last.' ('.$key->code.')'); ?> </option>
                         <?php }?>
                      </select>                     
                  </p>
                </div> 
              <div class="col-lg-4">
                   <p class="input-group">
                      <input type="text" class="form-control" id="customer" name="customer" value="<?= ($filters['customer'] ?? '');?>"  placeholder="Search by Warehouse, Customer Name, Phone no">
                  </p>                  
               </div>
               <div class="col-lg-3" id="apply">
                  <p class="pickup-filter-actions">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">
                      <a href="<?= site_url('admin/order/warehouse/all'); ?>" class="btn btn-default" style="margin-left: 8px;">Reset</a>
                      <button class="btn btn-default" type="submit" form="pickup-report-warehouse"><i class="fa fa-download"></i> All Data</button>
                  </p>                  
                  </div> 
              <?= form_close();?>
              <?= form_open('admin/order/report_warehouse',['target'=>'_blank','id'=>'pickup-report-warehouse'])?><?= csrf_field() ?><?= form_close();?>
              <div class="clearfix"></div>
              
              <table class="table table-responsive" style="margin-top: 40px" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Member Details</th> 
                          <th>Pickup Point</th> 
                          <th>City</th>
                          <th>Contact person </th>
                           <th>Contact No</th> 
                          <th>Status</th> 
                          <th>ACTION</th>     
                       </tr>
                  </thead>
                  <tbody>
          <?php 
               if(empty($count)){ $count =0;} else {$count=$count;}   foreach ($code as $key):   $count++;?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $detail($key->login_id); ?></td>
                         <td><?= $key->nickname;?></td>
                         <td><?= $key->city;?></td>
                         <td><?= $key->name;?></td>
                          <td><?= $key->phone;?></td> 
                         <td><span class="<?= $key->status;?>"><?= $key->status;?></span></td> 
                         <td><button class="btn btn-default" onclick="show(<?= $key->id;?>)" data-toggle="modal" data-target="#show"> <i class="fa fa-eye"></i> DETAILS</button> </td>                                        
                       </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <?= $links; ?>
          </div>
        </div>
        
        
          <!-- Modal pickup -->
<div class="modal fade none-border" id="address">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong> ADD NEW PICKUP POINT</strong></h4>
            </div>
            <form autocomplete="off" id="upload_form" name = "myForm"  method="post"autocomplete="off">
                <input type="hidden" name="<?= csrf_token();?>" value="<?= csrf_hash();?>" />  
            <div class="modal-body">
                <div class="row">
                     <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1">Username <span class="red">*</span></label>
                           <select class="form-control" name="login_id">
                          <?php foreach ($customer as $key){ ?>
                         <option value="<?php echo $key->id;?>"><?php echo $key->first.' '.$key->last ;?> </option>
                         <?php }?>
                      </select>  
                        </div>
                    </div>
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1">Pickup Point Name <span class="red">*</span></label>
                           <input  name="nickname" type="text" placeholder="Pickup Point Name" maxlength="15" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1">Contact Name <span class="red">*</span></label>
                          <input  name="name" type="text" placeholder="Enter Contact Name" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1"> Phone <span class="red">*</span></label>
                            <input  name="phone" type="text" onKeyUp="checkInput(this);" placeholder="Enter Phone Number" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1">Pincode <span class="red">*</span></label>
                            <input  name="pincode" id="pin" type="text" autocomplete="off" onKeyUp="checkInput(this); getState()" placeholder="Enter Pincode" class="form-control" >
                            <span class="red" id="perror"></span>
                        </div>
                    </div>
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1">City <span class="red">*</span></label>
                            <input  name="city" id="city" type="text" placeholder="Enter City Name" class="form-control" >
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Address <span class="red">*</span></label>
                            <input  name="address" type="text" placeholder="Enter Address Line" class="form-control">
                        </div>
                    </div>                    
                    
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">State <span class="red">*</span></label>
                            <select class="form-control form-white" id="state" data-placeholder="Choose a State..." name="state">
                                <option value="">Select A  State</option>
                                <?php foreach ($state as $state){?>
                                <option value="<?= $state->states;?>"><?= $state->states;?></option>
                                <?php }?>
                            </select>            
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Email <span class="red">*</span></label>
                            <input  name="email" type="email" placeholder="Enter Email Id" class="form-control" >
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Address Type <span class="red">*</span></label>
                            <select class="form-control form-white" data-placeholder="Choose a State..." name="type">
                                <option value="Office">Office</option>
                                <option value="Shop">Shop</option>
                                <option value="Home">Home</option>
                            </select>            
                        </div>
                    </div>
                     <div class="col-lg-6">     
                        <div class="form-group">
                     <span class='alert-danger mt-10' id='error1'></span>
                      </div>
                    </div>
                 </div>    
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <input type="submit" id="submit" value="Add" class="btn btn-primary">
            </div>
          </form> 
        </div>
    </div>
</div>
           <div class="modal fade none-border" id="show">
              <div class="modal-dialog modal-md">
                  <div class="modal-content" id="show1"> 
                  </div>
              </div>
        </div>      
        <div id="report_order" style="display: none"></div>
        
   <script type="text/javascript" language="javascript">
 function getState(){
      var pin = $("#pin").val();
      if(pin.length!==6){
          document.getElementById("perror").innerHTML= "Invalid pincode !";
          $('#submit').css('opacity', '0');
          return false;
      }
      else{  $('#submit').css('opacity', '1');  document.getElementById("perror").innerHTML= "";
    $.ajax({
                type: "POST",
                url: '<?= site_url('admin/order/warehouse_state') ?>',
                data: {[csrfName]: csrfHash,pincode:pin},
                dataType: 'json',
                success:function(data) {
                    $('#city').val(data.city);	
                      if(data.state!==""){
                    document.getElementById("state").innerHTML= '<option value="'+data.state+'">'+data.state+'</option>';
                       }
                },
                error:function()    {
                    alert('fail');
                }
            });  
         }
      }      
  </script>
 <script>  
 $(document).ready(function(){
     document.getElementById('exportSampleBtn').addEventListener('click', function() {
        window.location.href = "<?= site_url('admin/order/export_sample_warehouse'); ?>";
    });
     
      $('#upload_form').on('submit', function(e){  
           e.preventDefault();              
          if( document.myForm.nickname.value == "" ) { document.getElementById("error1").innerHTML= "Please Enter Pickup Point Name!";  return false;  } 
          else if(document.myForm.name.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter Contact Name !"; return false;  } 
          else if(document.myForm.phone.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter Phone Number !"; return false;  } 
          else if(document.myForm.phone.value.length != 10 ){ document.getElementById("error1").innerHTML= "Please Enter 10 Digit Phone Number !"; return false;  } 
          else if(document.myForm.address.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter Address !"; return false;  } 
          else if(document.myForm.city.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter City !"; return false;  } 
          else if(document.myForm.state.value == "" ){ document.getElementById("error1").innerHTML= "Please Select State !"; return false;  } 
          else if(document.myForm.pincode.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter Pincode !"; return false;  } 
          else if(document.myForm.pincode.value.length != 6 ){ document.getElementById("error1").innerHTML= "Please Enter 6 Digit Pincode !"; return false;  } 
          else if(document.myForm.email.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter Email Id !"; return false;  } 
          else if(document.myForm.type.value == "" ){ document.getElementById("error1").innerHTML= "Please Select Address Type !"; return false;  } 
          else {document.getElementById("error1").innerHTML= "";
      
                $.ajax({  
                     url:"<?= site_url('admin/order/warehouse_submit') ?>",   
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
                         if(data==='1'){  $("#warehouse").modal('show'); }
                         else { $("#fail").modal('show');}
                     }  
                });  
           }  
      });  
 });  
 </script>       
  <script type="text/javascript" language="javascript">
 function show(id){
    $.ajax({
                type: "POST",
                url: '<?= site_url('admin/order/show_warehouse') ?>',
                data: {[csrfName]: csrfHash,id:id},
                success:function(data) {
                    $('#show1').html(data);	 
                },
                error:function()    {
                    alert('fail');
                }
            });  
      }      
  </script>
    
<script>
$(function() {
    $('select[name="login_id"]').select2({width:'100%'});
    $(document).ajaxComplete(function(event,xhr) {
        var token=xhr.getResponseHeader('X-CSRF-Token');
        if(token) {
            csrfHash=token;
            $('input[type="hidden"]').filter(function(){return this.name===csrfName;}).val(token);
        }
    });
});
</script>