<div class="content-inner hlo container-fluid" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3>Magento Integration</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-md-7">
        <div class="card">
            <div class=" card-body">                  
                <?php if($res){ ?>
                    <div class="form-group w-100 d-flex gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none">
                            <path
                                d="M18.1065 10.1294V28.3574L15.9898 29.4529L13.8717 28.3515V10.1435L8.38688 13.0033V28.5915L15.9898 32.5312L23.6573 28.5634V12.9934L18.1065 10.1294ZM15.9898 0.53125L0 8.73546V24.3256L4.15288 26.3975V10.8058L15.9932 4.70883L27.8444 10.7969L27.8932 10.8206L27.888 26.3742L32 24.3256V8.73546L15.9898 0.53125Z"
                                fill="#EC6737" />
                        </svg>
                        <h4 class="mt-2">Magento Channel</h4>
                    </div>
                <div class="table-responsive">
                    <table class="table">
                        <tbody>
                              <tr>
                                  <td><b>Seller ID :</b></td><td><?= $this->user->username;?></td>
                              </tr>
                              <tr>
                                  <td><b>API Token :</b></td><td><?= $api[0]->key;?></td>
                              </tr>
                              <tr>
                                  <td><b>Pickup Point :</b></td><td><?= $point($res->warehouse);?></td>
                              </tr>
                              <tr>
                                  <td><b>Magento Seller Plugin</b></td>
                                  <td><a href="<?= $this->wconfig->magento;?>" class="btn btn-success" download><i class="fa fa-download"></i> Download Zip</a></td>
                              </tr>
                          </tbody>                          
                      </table>
                </div>
                       <?php } else{?>
                         <div class="form-group w-100 d-flex gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none">
                            <path
                                d="M18.1065 10.1294V28.3574L15.9898 29.4529L13.8717 28.3515V10.1435L8.38688 13.0033V28.5915L15.9898 32.5312L23.6573 28.5634V12.9934L18.1065 10.1294ZM15.9898 0.53125L0 8.73546V24.3256L4.15288 26.3975V10.8058L15.9932 4.70883L27.8444 10.7969L27.8932 10.8206L27.888 26.3742L32 24.3256V8.73546L15.9898 0.53125Z"
                                fill="#EC6737" />
                        </svg>
                        <h4 class="mt-2">Add Magento Channel</h4>

                    </div>
                      <?= form_open('',['autocomplete'=>'off','id'=>'ship_form','name'=>'shipForm','onkeydown'=>"return event.key != 'Enter';",'class'=>'rate_form']);?>
                      <input type="hidden" name="channel" value="Magento">
                      <input type="hidden" name="lsp" value="<?= $this->wconfig->company;?>">
                        <div class="col-lg-12">     
                            <div class="form-group">
                              <label class="control-label mb-1">Seller ID <span class="red">*</span></label>
                              <input name="name" type="text" class="form-control" value="<?= $this->user->username;?>" readonly="readonly">
                            </div> 
                        </div>
                        <div class="col-lg-12">     
                            <div class="form-group">
                              <label class="control-label mb-1">Address <span class="red">*</span></label>
                              <input name="address" type="text" class="form-control" value="<?= $this->user->address;?>">
                              <span class="red" id="error1"></span>
                            </div> 
                        </div>
                        <div class="col-lg-12">     
                            <div class="form-group">
                              <label class="control-label mb-1">Pincode <span class="red">*</span></label>
                              <input name="pincode" type="text" class="form-control" value="<?= $this->user->pincode;?>">
                              <span class="red" id="error2"></span>
                            </div> 
                        </div>
                        <div class="col-lg-12">     
                            <div class="form-group">
                              <label class="control-label mb-1">Contact No <span class="red">*</span></label>
                              <input name="phone" type="text" class="form-control" value="<?= $this->user->phone;?>">
                              <span class="red" id="error3"></span>
                            </div> 
                        </div>
                        <div class="col-lg-12">     
                            <div class="form-group">
                                <label class="control-label mb-1">API Key <span class="red">*</span></label>
                               <select name="api_token" class="form-control form-select">
                                  <?php foreach ($api as $api){?>
                                  <option value="<?= $api->key;?>"><?= $api->key;?></option>
                                  <?php }?>
                              </select>
                              <span class="red" id="error4"></span>
                            </div> 
                        </div>
                      <div class="col-lg-12">     
                            <div class="form-group">
                              <label class="control-label mb-1">Default Pickup Point<span class="red">*</span></label>
                              <select name="warehouse" class="form-control form-select">
                                  <option value="">Select Any One</option>
                                  <?php foreach ($pickup as $pickup){?>
                                  <option value="<?= $pickup->id;?>"><?= $pickup->nickname;?> (<?= $pickup->address;?>-<?= $pickup->pincode;?>)</option>
                                  <?php }?>
                              </select>
                              <span class="red" id="error5"></span>
                            </div> 
                        </div>
                      <div class="col-lg-12">
                              <div class="form-group text-center">
                                  <button type="submit" name="submit" class="btn btn-success btn-green-gradient w-100 mt-4 lh-lg">Save Channel</button>
		              </div>
		       </div> 
                      <?= form_close();?> 
                      <?php }?>
                   </div>
                </div>    
            </div>
            <div class="col-lg-5">
                <div class="connect-intregration">
                    <div class="form-group w-100 d-flex gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="33" viewBox="0 0 32 33" fill="none">
                            <path
                                d="M18.1065 10.1294V28.3574L15.9898 29.4529L13.8717 28.3515V10.1435L8.38688 13.0033V28.5915L15.9898 32.5312L23.6573 28.5634V12.9934L18.1065 10.1294ZM15.9898 0.53125L0 8.73546V24.3256L4.15288 26.3975V10.8058L15.9932 4.70883L27.8444 10.7969L27.8932 10.8206L27.888 26.3742L32 24.3256V8.73546L15.9898 0.53125Z"
                                fill="#EC6737" />
                        </svg>
                        <h4 class="mt-2">How To Connect Magento ?</h4>

                    </div>
                    <hr>                    
                    <div>
                        <p><?= $this->wconfig->company;?> Shipping extension for Magento helps to seamlessly integrate <?= $this->wconfig->company;?> Shipping within your Magento store. The extension uses your own Shipping Account and provides a complete <?= $this->wconfig->company;?> Shipping solution for your Magento store. It helps to automatically display <?= $this->wconfig->company;?> Shipping rates at the <?= $this->wconfig->company;?> checkout page, generate <?= $this->wconfig->company;?> Shipping labels directly from the Magento orders page, and track your <?= $this->wconfig->company;?> Shipping in real-time.</p>
                    </div>
                    <div class="intregration-screenshot">
                        <img src="<?= base_url('assets/images/magento.png')?>" alt="" srcset="" class="w-100">
                    </div>
                </div>   
            </div>
        </div>          
    </div>
    
    <div class="modal fade none-border" id="success">
        <div class="modal-dialog modal-sm" id="success-body"></div>
    </div>
     
     <script> 
    $(document).ready(function(){   
      $('#ship_form').on('submit', function(e){  
        e.preventDefault(); 
        var r1=r2=r3=r4=r5=0;         
        if(document.shipForm.address.value === "") { r1=0; document.getElementById("error1").innerHTML= "Please Enter Your Address!";} 
        else { r1=1; document.getElementById("error1").innerHTML= " ";}
        
        if(document.shipForm.pincode.value=== "") { r2=0; document.getElementById("error2").innerHTML= "Please Enter Contact No!";} 
        else { r2=1; document.getElementById("error2").innerHTML= " ";}
        
        if(document.shipForm.phone.value=== "") { r3=0; document.getElementById("error3").innerHTML= "Please Enter Pincode!";} 
        else { r3=1; document.getElementById("error3").innerHTML= " ";}
        
        if(document.shipForm.api_token.value=== "") { r3=0; document.getElementById("error4").innerHTML= "Please Enter API Key!";} 
        else { r4=1; document.getElementById("error4").innerHTML= " ";}
        
        if(document.shipForm.warehouse.value=== "") { r3=0; document.getElementById("error5").innerHTML= "Please Select Pickup Point!";} 
        else { r5=1; document.getElementById("error5").innerHTML= " ";}
                
        if(r1===1 && r2===1 && r3===1 && r4===1 && r5===1) {
            $.ajax({  
                url:"<?php echo base_url() ?>index.php/apidocs/seller",   
                method:"POST",  
                data:new FormData(this),  
                contentType: false,  
                cache: false,  
                processData:false,  
                beforeSend: function(){ $('#loader').css('display', 'block'); }, 
                success:function(data){ 
                         $('#loader').css('display', 'none');
                         $('#success').modal('show');
                         document.getElementById("success-body").innerHTML= data;
                     }   
                });  
        } 
      });     
    }); 
</script> 