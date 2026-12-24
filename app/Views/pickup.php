<div class="content-inner container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3>Pickup Points </h3>
        </div>
        <div>
            <button type="button" class="btn btn-success rounded-pill mb-2 pull-right ml-1"  data-bs-toggle="modal" data-bs-target="#address">
                       <i class="fa fa-plus"></i> Add Pickup Point </button>
               
             <?php if($gati){ echo '<button class="btn btn-primary rounded-pill mb-2 pull-right" type="button" data-bs-toggle="modal" data-bs-target="#gati"><i class="fa fa-plus"></i> Add Gati Pickup Point</button>';}?> 
        </div>
    </div>
       
    <div class="row">
        <div class="col-lg-6 col-xl-6">
            <div class="gradient-point-bg">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 32 33" fill="none">
                    <g clip-path="url(#clip0_925_4873)">
                        <path
                            d="M19.375 12.375C19.03 12.375 18.75 12.655 18.75 13C18.75 13.345 19.03 13.625 19.375 13.625C19.72 13.625 20 13.345 20 13C20 12.655 19.72 12.375 19.375 12.375Z"
                            fill="#7939CC" />
                        <path
                            d="M31.2676 28.2324L22.9251 19.8899C24.2841 17.8428 25 15.4722 25 13C25 6.1075 19.3925 0.5 12.5 0.5C5.6075 0.5 0 6.1075 0 13C0 19.8925 5.6075 25.5 12.5 25.5C14.9722 25.5 17.3429 24.7841 19.3899 23.4251L21.6959 25.7311C21.6962 25.7314 21.6965 25.7317 21.6969 25.7321L27.7324 31.7676C28.2048 32.2399 28.8324 32.5 29.5 32.5C30.1676 32.5 30.7953 32.2399 31.2674 31.7677C31.7398 31.2957 32 30.6679 32 30C32 29.3321 31.7398 28.7043 31.2676 28.2324ZM19.096 22.1079L19.0959 22.1081C17.1667 23.5093 14.8859 24.25 12.5 24.25C6.29675 24.25 1.25 19.2033 1.25 13C1.25 6.79675 6.29675 1.75 12.5 1.75C18.7033 1.75 23.75 6.79675 23.75 13C23.75 15.3859 23.0093 17.6667 21.608 19.5959C20.9069 20.5618 20.0618 21.4069 19.096 22.1079ZM20.4072 22.6746C21.0541 22.1454 21.6454 21.5541 22.1746 20.9072L23.9478 22.6804C23.4085 23.3169 22.8169 23.9086 22.1804 24.4478L20.4072 22.6746ZM30.3837 30.8837C30.1474 31.1199 29.8336 31.25 29.5 31.25C29.1664 31.25 28.8526 31.1199 28.6163 30.8837L23.0666 25.334C23.6996 24.7908 24.2908 24.1996 24.8339 23.5667L30.3838 29.1166C30.6199 29.3524 30.75 29.6661 30.75 30C30.75 30.3339 30.6199 30.6476 30.3837 30.8837Z"
                            fill="#7939CC" />
                        <path
                            d="M12.5 3C6.98594 3 2.5 7.48594 2.5 13C2.5 18.5141 6.98594 23 12.5 23C18.0141 23 22.5 18.5141 22.5 13C22.5 7.48594 18.0141 3 12.5 3ZM12.5 21.75C7.67525 21.75 3.75 17.8247 3.75 13C3.75 8.17525 7.67525 4.25 12.5 4.25C17.3247 4.25 21.25 8.17525 21.25 13C21.25 17.8247 17.3247 21.75 12.5 21.75Z"
                            fill="#7939CC" />
                        <path
                            d="M19.5041 10.3171C18.9659 8.91631 18.0288 7.71869 16.7941 6.85375C15.5299 5.96813 14.0451 5.5 12.5 5.5C12.1549 5.5 11.875 5.77988 11.875 6.125C11.875 6.47012 12.1549 6.75 12.5 6.75C15.0687 6.75 17.4144 8.36362 18.3372 10.7654C18.4327 11.0139 18.6696 11.1664 18.9208 11.1664C18.9953 11.1664 19.0711 11.153 19.1448 11.1247C19.467 11.0009 19.6279 10.6393 19.5041 10.3171Z"
                            fill="#7939CC" />
                    </g>
                    <defs>
                        <clipPath id="clip0_925_4873">
                            <rect width="32" height="32" fill="white" transform="translate(0 0.5)" />
                        </clipPath>
                    </defs>
                </svg>
                 <?= form_open('warehouse/',['class'=>'d-flex  gap-3']);?> 
                    <input type="text" name="nickname" placeholder="Search by Warehouse Name/Pin Code" class="form-control" required>
                     <button type="submit" name="apply" value="apply" class="btn btn-light rounded-pill m-2 btn-apply">Apply</button>
                    <?= form_close();?>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
                      <?php  $error=$this->session->flashdata('error');  $error_class=$this->session->flashdata('error_class');    if($error):?>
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
                                    <th>Partners </th>
                                    <th>Pickup Point </th> 
                                    <th scope="col">Contact Name </th>
                                    <th scope="col">Contact No</th>
                                    <th scope="col">City</th>
                                    <th scope="col">Pincode </th>
                                    <th scope="col">Status</th>
                                    <th scope="col" colspan="3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data as $data):?>
                            <tr>
                                <td><?php if(empty($data->gati)){ echo 'All';} else{ echo 'Gati';}?></td>
                                <td><?= $data->nickname;?></td> 
                                <td><?= $data->name;?></td>
                                <td><?= $data->phone;?></td>  
                                <td><?= $data->city;?></td>
                                <td><?= $data->pincode;?></td>
                                
                                <td width="10%">
                                    <?php echo form_open('warehouse/onoff'); echo  form_hidden('id',$data->id);?>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" name="status" value="On" onchange="this.form.submit()" type="checkbox" id="flexSwitchCheckDefault" <?php if($data->status=='On'){ echo 'checked="checked"';}?>>
                                    </div>
                                    <?= form_close();?></td>
                                <td>                                  
                                    <button type="button" class="btn btn-primary rounded-pill" onclick="show(<?= $data->id;?>)" data-bs-toggle="modal" data-bs-target="#show"  style="min-width:max-content">
                                            <svg fill="none" xmlns="http://www.w3.org/2000/svg" width="24" height="18"
                                                viewBox="0 0 24 24">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M2 11.9993C2 6.48027 6.48 1.99927 12 1.99927C17.53 1.99927 22 6.48027 22 11.9993C22 17.5203 17.53 21.9993 12 21.9993C6.48 21.9993 2 17.5203 2 11.9993ZM11.12 8.20927C11.12 7.73027 11.52 7.32927 12 7.32927C12.48 7.32927 12.87 7.73027 12.87 8.20927V12.6293C12.87 13.1103 12.48 13.4993 12 13.4993C11.52 13.4993 11.12 13.1103 11.12 12.6293V8.20927ZM12.01 16.6803C11.52 16.6803 11.13 16.2803 11.13 15.8003C11.13 15.3203 11.52 14.9303 12 14.9303C12.49 14.9303 12.88 15.3203 12.88 15.8003C12.88 16.2803 12.49 16.6803 12.01 16.6803Z"
                                                    fill="currentColor" />
                                            </svg> Get info</button>
                                </td> 
                                <td><?php if(empty($data->gati)){?>
                                    <button type="button" class="btn btn-warning rounded-pill" onclick="edit(<?= $data->id;?>)" data-bs-toggle="modal" data-bs-target="#show" style="min-width:max-content">
                                            <i class="fa fa-edit"></i> Mobile No. Update</button>  
                                             <?php }?>
                                </td><td>     
                                    
                                     <button type="button" class="btn btn-danger rounded-pill" onclick="remove(<?= $data->id;?>)" data-bs-toggle="modal" data-bs-target="#show" style="min-width:max-content">
                                            <svg fill="none" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M20.2871 5.24297C20.6761 5.24297 21 5.56596 21 5.97696V6.35696C21 6.75795 20.6761 7.09095 20.2871 7.09095H3.71385C3.32386 7.09095 3 6.75795 3 6.35696V5.97696C3 5.56596 3.32386 5.24297 3.71385 5.24297H6.62957C7.22185 5.24297 7.7373 4.82197 7.87054 4.22798L8.02323 3.54598C8.26054 2.61699 9.0415 2 9.93527 2H14.0647C14.9488 2 15.7385 2.61699 15.967 3.49699L16.1304 4.22698C16.2627 4.82197 16.7781 5.24297 17.3714 5.24297H20.2871ZM18.8058 19.134C19.1102 16.2971 19.6432 9.55712 19.6432 9.48913C19.6626 9.28313 19.5955 9.08813 19.4623 8.93113C19.3193 8.78413 19.1384 8.69713 18.9391 8.69713H5.06852C4.86818 8.69713 4.67756 8.78413 4.54529 8.93113C4.41108 9.08813 4.34494 9.28313 4.35467 9.48913C4.35646 9.50162 4.37558 9.73903 4.40755 10.1359C4.54958 11.8992 4.94517 16.8102 5.20079 19.134C5.38168 20.846 6.50498 21.922 8.13206 21.961C9.38763 21.99 10.6811 22 12.0038 22C13.2496 22 14.5149 21.99 15.8094 21.961C17.4929 21.932 18.6152 20.875 18.8058 19.134Z"
                                                    fill="currentColor" />
                                            </svg> Remove</button>  
                                  </td>                                        
                           </tr> 
                            <?php endforeach;?>
                                 
                            </tbody>
                        </table>
                         
                    </div> <p class="pagination"><?php echo $links; ?></p> 
                </div>
            </div>
        </div>
    </div>     
</div>


<!-- Modal pickup -->
       <div class="modal fade none-border" id="address" tabindex="-1" role="dialog" aria-labelledby="addressTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
           <div class="modal-content">
            <div class="modal-header">
                 <h5 class="modal-title"> Add New Pickup Point </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
            <form autocomplete="off" id="upload_form" name = "myForm"  method="post"autocomplete="off">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name();?>" value="<?= $this->security->get_csrf_hash();?>" />  
                <div class="modal-body rate_form">
                  <div class="row">
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1">Pickup Point Name <span class="red">*</span></label>
                            <input  name="nickname" id="nickname" type="text" placeholder="Pickup Point Name" class="form-control">
                            <span class='alert-danger' id='error1'></span>
                        </div>
                    </div>
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1">Contact Name <span class="red">*</span></label>
                            <input  name="name" id="name"  type="text" placeholder="Enter Contact Name" class="form-control">
                            <span class='alert-danger' id='error2'></span>
                        </div>
                    </div>
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1"> Contact No <span class="red">*</span></label>
                            <input  name="phone" type="text" onKeyUp="checkInput(this);" placeholder="Enter Phone Number" class="form-control">
                            <span class='alert-danger' id='error3'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Address <span class="red">*</span></label>
                            <input  name="address" id="address1" type="text" placeholder="Enter Address " class="form-control">
                            <span class='alert-danger' id='error4'></span>
                        </div>
                    </div>                    
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Pincode <span class="red">*</span></label>
                            <input  name="pincode" id="pin" type="text" autocomplete="off" onKeyUp="checkInput(this); getState(this)" placeholder="Enter Pincode" class="form-control">
                            <span class="red" id="perror"></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">City <span class="red">*</span></label>
                            <input  name="city" id="city" type="text" placeholder="Enter City Name" class="form-control" >
                            <span class='alert-danger' id='error5'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">State <span class="red">*</span></label>
                            <select class="form-control form-select " id="state" data-placeholder="Choose a State..." name="state">
                                <option value="">Select A  State</option>
                                <?php foreach ($state as $state1){?>
                                <option value="<?= $state1->states;?>"><?= $state1->states;?></option>
                                <?php }?>
                            </select> 
                            <span class='alert-danger' id='error6'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Email <span class="red">*</span></label>
                            <input  name="email" type="email" placeholder="Enter Email Id" class="form-control">
                            <span class='alert-danger' id='error7'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Address Type <span class="red">*</span></label>                            
                            <select class="form-control form-select "  name="type">
                                <option value="Office">Office</option>
                                <option value="Shop">Shop</option>
                                <option value="Home">Home</option>
                            </select>            
                        </div>
                    </div>
                  </div>    
                </div>
                <div class="bordertop-delete-modal">

                </div>

                <div class="modal-footer m-auto d-block text-center mt-2">
                    <button type="submit" id="submit" value="Add" class="btn btn-success lh-lg">Add Pickup Point</button>
                    <button type="button" class="btn btn-outline-danger lh-lg" data-bs-dismiss="modal">Close</button>
                </div>
                
            </form> 
           </div>
         </div>
        </div>
     <!-- Gati warehouse -->
       <div class="modal fade none-border" id="gati"  tabindex="-1" role="dialog" aria-labelledby="addressTitle" aria-hidden="true">
         <div class="modal-dialog modal-lg">
           <div class="modal-content">
            <div class="modal-header">
                 <h5 class="modal-title"><strong> Add Pickup Point For Gati</strong></h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               
            </div>
            <form autocomplete="off" id="upload_form1" name="myForm1"  method="post" autocomplete="off">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name();?>" value="<?= $this->security->get_csrf_hash();?>" />  
                <div class="modal-body rate_form">
                  <div class="row">
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1">Pickup Point  <span class="red">*</span></label>
                            <input  name="nickname" id="nickname1" type="text" placeholder="Pickup Point" maxlength="15" onKeyUp="checkInput(this);" class="form-control">
                            <span class='alert-danger' id='rror1'></span>
                        </div>
                    </div>
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1">Contact Name <span class="red">*</span></label>
                            <input  name="name" id="name"  type="text" placeholder="Enter Contact Name" class="form-control">
                            <span class='alert-danger' id='rror2'></span>
                        </div>
                    </div>
                    <div class="col-lg-4">     
                        <div class="form-group">
                            <label class="control-label mb-1"> Contact No <span class="red">*</span></label>
                            <input  name="phone" type="text" onKeyUp="checkInput(this);" placeholder="Enter Phone Number" class="form-control">
                            <span class='alert-danger' id='rror3'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Address <span class="red">*</span></label>
                            <input  name="address" id="address2" type="text" placeholder="Enter Address " class="form-control">
                            <span class='alert-danger' id='rror4'></span>
                        </div>
                    </div>                    
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Pincode <span class="red">*</span></label>
                            <input  name="pincode" id="pin" type="text" autocomplete="off" onKeyUp="checkInput(this); getState(this)" placeholder="Enter Pincode" class="form-control">
                            <span class="red" id="rror"></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">City <span class="red">*</span></label>
                            <input  name="city" id="city1" type="text" placeholder="Enter City Name" class="form-control" >
                            <span class='alert-danger' id='rror5'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">State <span class="red">*</span></label>
                            <select class="form-control form-select" id="state1" data-placeholder="Choose a State..." name="state">
                                <option value="">Select A  State</option>
                                <?php foreach ($state as $state){?>
                                <option value="<?= $state->states;?>"><?= $state->states;?></option>
                                <?php }?>
                            </select> 
                            <span class='alert-danger' id='rror6'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">Email <span class="red">*</span></label>
                            <input  name="email" type="email" placeholder="Enter Email Id" class="form-control">
                            <span class='alert-danger' id='rror7'></span>
                        </div>
                    </div>
                    <div class="col-lg-6">     
                        <div class="form-group">
                            <label class="control-label mb-1">GST NO <span class="red">*</span></label>
                            <input  name="gst" type="text" id="gst" placeholder="Enter GST NO" value="<?= $this->user->gst;?>" class="form-control">
                            <span class='alert-danger' id='rror8'></span>
                        </div>
                    </div>
                  </div>    
                </div>
                 <div class="bordertop-delete-modal">

                </div>

                <div class="modal-footer m-auto d-block text-center mt-2">
                    <button type="submit" id="submit" value="Add" class="btn btn-success lh-lg">Add Pickup Point</button>
                    <button type="button" class="btn btn-outline-danger lh-lg" data-bs-dismiss="modal">Close</button>
                </div>
            </form> 
           </div>
         </div>
        </div>
        <!-- Modal Detail -->
        <div class="modal fade none-border" id="show">
            <div class="modal-dialog modal-md">
                <div class="modal-content" id="show1"></div>
            </div>                
        </div>  
        <div class="modal fade none-border" id="warehouse" style="background: rgb(0 0 0 / 51%);">
          <div class="modal-dialog modal-sm">
           <div class="modal-content">           
              <div class="modal-body text-center">
                <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group mt-4">
                            <h6 class="control-label mt-4 text-bold mb-4" style="color:#009926">Successfully Create Pickup Point! </h6>
                            <img src="<?= base_url('assets/images/pickup.png');?>">
                            <h6 class="control-label mt-4 text-bold">Now You are ready to manifest your order. </h6>
                         </div>
                    </div>
                </div>    
              </div>
              <div class="modal-footer">                
                <a href="<?= base_url('shipment');?>" class="btn btn-primary">Go</a>
                <a href="<?= base_url('warehouse');?>" class="btn btn-danger" >Close</a>
              </div>
           </div> 
         </div>
        </div>
        <div class="modal fade none-border" id="fail" style="background: rgb(0 0 0 / 51%);">
           <div class="modal-dialog modal-sm">
              <div class="modal-content">           
                <div class="modal-body text-center">
                  <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group mt-4">
                            <h6 class="control-label mt-4 text-bold red mb-4" id="failerror">Failed To Create Pickup Point! </h6>
                            <img src="<?= base_url('assets/images/pickup1.png');?>">
                         </div>
                    </div>
                  </div>    
                </div>
                <div class="modal-footer"> 
                  <button class="btn btn-success" onclick="pickup()"><i class="fa fa-plus"></i> Add New Pickup</button>           
                  <button class="btn btn-danger" onclick="close1()">Close</button>
                </div>
              </div> 
           </div>
        </div>
        <script type="text/javascript" language="javascript">
            function getState(ob){
                var pin = ob.value;
                if(pin.length!==6){
                    document.getElementById("perror").innerHTML= "Invalid pincode !";
                     document.getElementById("rror").innerHTML= "Invalid pincode !";
                    $('#submit').css('opacity', '0');
                    return false;
                }
                else{
                    $('#submit').css('opacity', '1');
                    document.getElementById("perror").innerHTML= "";
                     document.getElementById("rror").innerHTML= "";
                    $.ajax({
                        type: "POST",
                        url: '<?php echo base_url() ?>index.php/secure/state',
                        data: {[csrfName]: csrfHash,pincode:pin},
                        dataType: 'json',
                        success:function(data) {
                           $('#city').val(data.city);
                           $('#city1').val(data.city);
                           if(data.state!==""){
                               document.getElementById("state").innerHTML= '<option value="'+data.state+'">'+data.state+'</option>';
                               document.getElementById("state1").innerHTML= '<option value="'+data.state+'">'+data.state+'</option>';
                           }
                        },
                        error:function(){alert('fail'); }
                    });
                }
            }      
   
            $(document).ready(function(){  
              var invalidChars = /[&\%#;]/;
              $('#upload_form').on('submit', function(e){  
                e.preventDefault();   
                var r1=r2=r3=r4=r5=r6=r7=r8=0;
                if( document.myForm.nickname.value == "") { document.getElementById("error1").innerHTML= "Please Enter Pickup Point!";} 
                else if(invalidChars.test($('#nickname').val())) {document.getElementById("error1").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed in Pickup Point."; }
                else if(document.myForm.nickname.value !== "") {
                    $.ajax({  
                    url:"<?php echo base_url() ?>index.php/warehouse/vendor_check",   
                    method:"POST",  
                    async: false,
                    data:{[csrfName]: csrfHash,nickname:$("#nickname").val() },    
                    success:function(data){  
                      if(data==='1'){   r1=1; document.getElementById("error1").innerHTML= ""; }
                      else { document.getElementById("error1").innerHTML= "Add unique pickup point";  }
                    }  
                   });
                }
                else { r1=1; document.getElementById("error1").innerHTML= "";}
                
                if(document.myForm.name.value == "" ){ document.getElementById("error2").innerHTML= "Please Enter Contact Name !"; } 
                else if(invalidChars.test($('#name').val())) {document.getElementById("error2").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed in name."; }
                else { r2=1; document.getElementById("error2").innerHTML= "";}
              
                if(document.myForm.phone.value == "" ){ document.getElementById("error3").innerHTML= "Please Enter Contact Number !";  } 
                else if(document.myForm.phone.value.length != 10 ){ document.getElementById("error3").innerHTML= "Please Enter 10 Digit Conatct Number !"; } 
                else { r3=1; document.getElementById("error3").innerHTML= "";}
          
                if(document.myForm.address.value == "" ){ document.getElementById("error4").innerHTML= "Please Enter Address !"; } 
                else if(invalidChars.test($('#address').val())) {document.getElementById("error4").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed in address."; }
                else { r4=1; document.getElementById("error4").innerHTML= "";}
              
                if(document.myForm.pincode.value == "" ){ document.getElementById("perror").innerHTML= "Please Enter Pincode !"; } 
                else if(document.myForm.pincode.value.length != 6 ){ document.getElementById("perror").innerHTML= "Please Enter 6 Digit Pincode !"; } 
                else { r5=1; document.getElementById("perror").innerHTML= "";}
              
                if(document.myForm.city.value == "" ){ document.getElementById("error5").innerHTML= "Please Enter City !";  }
                else { r6=1; document.getElementById("error5").innerHTML= "";}
              
                if(document.myForm.state.value == "" ){ document.getElementById("error6").innerHTML= "Please Select State !"; } 
                else { r7=1; document.getElementById("error6").innerHTML= "";}
              
                if(document.myForm.email.value == "" ){ document.getElementById("error7").innerHTML= "Please Enter Email Id !"; } 
                else { r8=1; document.getElementById("error7").innerHTML= "";}
         
                if(r1===1 && r2===1 && r3===1 && r4===1 && r5===1 && r6===1 && r7===1 && r8===1){  
                    $.ajax({  
                        url:"<?php echo base_url()?>index.php/warehouse/submit",   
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
                           else { $("#fail").modal('show');  document.getElementById("failerror").innerHTML= data;}
                        }  
                    });  
                }  
             }); 
             
             $('#upload_form1').on('submit', function(e){  
                e.preventDefault();   
                 var gstinformat = new RegExp('^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$');
                var r1=r2=r3=r4=r5=r6=r7=r8=r9=0;
                if(document.myForm1.nickname.value == "") { document.getElementById("rror1").innerHTML= "Please Enter Pickup Point In Numeric!";} 
                else if(document.myForm1.nickname.value.length<5 ){ document.getElementById("rror1").innerHTML= "Please Enter atleast 6 Digit Number !"; } 
                else if(document.myForm1.nickname.value !== "" && document.myForm1.nickname.value.length>4) {
                    $.ajax({  
                    url:"<?php echo base_url() ?>index.php/warehouse/vendor_check",   
                    method:"POST",  
                    async: false,
                    data:{[csrfName]: csrfHash,nickname:$("#nickname1").val() },    
                    success:function(data){  
                      if(data==='1'){ r1=1; document.getElementById("rror1").innerHTML= ""; }
                      else { document.getElementById("rror1").innerHTML= "This Code is already exist. Use unique code";  }
                    }  
                   });
                }
                else { r1=1; document.getElementById("rror1").innerHTML= "";}
                
                if(document.myForm1.name.value == "" ){ document.getElementById("rror2").innerHTML= "Please Enter Contact Name !"; } 
                else if(invalidChars.test($('#name').val())) {document.getElementById("rror2").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed in name."; }
                else { r2=1; document.getElementById("rror2").innerHTML= "";}
              
                if(document.myForm1.phone.value == "" ){ document.getElementById("rror3").innerHTML= "Please Enter Contact Number !";  } 
                else if(document.myForm1.phone.value.length!= 10 ){ document.getElementById("rror3").innerHTML= "Please Enter 10 Digit Conatct Number !"; } 
                else { r3=1; document.getElementById("rror3").innerHTML= "";}
          
                if(document.myForm1.address.value == "" ){ document.getElementById("rror4").innerHTML= "Please Enter Address !"; } 
                else if(invalidChars.test($('#address').val())) {document.getElementById("rror4").innerHTML= "These 5 special characters(& '/' % # ;) are not allowed in address."; }
                else { r4=1; document.getElementById("rror4").innerHTML= "";}
              
                if(document.myForm1.pincode.value == "" ){ document.getElementById("rror").innerHTML= "Please Enter Pincode !"; } 
                else if(document.myForm1.pincode.value.length != 6 ){ document.getElementById("rror").innerHTML= "Please Enter 6 Digit Pincode !"; } 
                else { r5=1; document.getElementById("rror").innerHTML= "";}
              
                if(document.myForm1.city.value == "" ){ document.getElementById("rror5").innerHTML= "Please Enter City !";  }
                else { r6=1; document.getElementById("rror5").innerHTML= "";}
              
                if(document.myForm1.state.value == "" ){ document.getElementById("rror6").innerHTML= "Please Select State !"; } 
                else { r7=1; document.getElementById("rror6").innerHTML= "";}
              
                if(document.myForm1.email.value == "" ){ document.getElementById("rror7").innerHTML= "Please Enter Email Id !"; } 
                else { r8=1; document.getElementById("rror7").innerHTML= "";}
                
                if(document.myForm1.gst.value == "" ){ document.getElementById("rror8").innerHTML= "Please Enter GST NO !"; } 
                else  if(document.myForm1.gst.value!=="" && !gstinformat.test(document.myForm1.gst.value) ) { r9=0; document.getElementById("rror8").innerHTML= "Please Enter Valid GST No!";} 
                else { r9=1; document.getElementById("rror8").innerHTML= "";}
         
                if(r1===1 && r2===1 && r3===1 && r4===1 && r5===1 && r6===1 && r7===1 && r8===1  && r9===1){  
                    $.ajax({  
                        url:"<?php echo base_url()?>index.php/warehouse/gati",   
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
                           else { $("#fail").modal('show');  document.getElementById("failerror").innerHTML= data;}
                        }  
                    });  
                }  
             }); 
        });  
        function show(id){
            $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/warehouse/show',
                data: {[csrfName]: csrfHash,id:id},
                success:function(data) { $('#show1').html(data); },
                error:function() {alert('fail'); }
            });  
        }  
        function edit(id){
            $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/warehouse/edit',
                data: {[csrfName]: csrfHash,id:id},
                success:function(data) { $('#show1').html(data); },
                error:function() {alert('fail'); }
            });  
        }  
        function remove(id){
            $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/warehouse/remove',
                data: {[csrfName]: csrfHash,id:id},
                success:function(data) { $('#show1').html(data); },
                error:function() {alert('fail'); }
            });  
        }  
        function pickup(){
           $("#fail").modal('hide');
           $("#address").modal('show');
        }     
    </script>  