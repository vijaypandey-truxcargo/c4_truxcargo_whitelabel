<div class="content-inner hlo container-fluid" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><img src="<?= base_url('assets/images/easyecom.png');?>" style="width: 200px"> Integration</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-md-7">
        <div class="card">
            <div class=" card-body">                     
                <?php if($res){ ?>
                   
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
                                  <td><b>Integrating <?= $this->wconfig->company;?> Outbound with EasyEcom</b></td>
                                  <td><a href="<?= $this->wconfig->easyecom;?>" class="btn btn-success" target="_blank"> Click Here</a></td>
                              </tr>
                          </tbody>                          
                      </table>
                 </div>
                       <?php } else{?>
                         <div class="form-group w-100 d-flex gap-2">
                        <h4 class="mt-2">Add  Channel</h4>
                         </div>  
                      <?= form_open('',['autocomplete'=>'off','id'=>'ship_form','name'=>'shipForm','onkeydown'=>"return event.key != 'Enter';",'class'=>'rate_form']);?>
                      <input type="hidden" name="channel" value="Easyecom">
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
                      <h4 class="mt-2">How to Connect with Easyecom ?</h4>

                    </div>
                    <hr>                    
                    <div>
                        <p>By following the below-mentioned procedure you can easily integrate <?= $this->wconfig->company;?>-Outbound as a Carrier with EasyEcom. </p>
                        <p><b>STEP 1:</b> In the hamburger menu, navigate to Masters > Carrier Master</p>
                        <p><b>STEP 2:</b> Click on the "Add New" button</p>
                        <p><b>STEP 3:</b> Select <?= $this->wconfig->company;?>-Outbound from the dropdown.</p>

                    </div>

                    <div class="intregration-screenshot">
                        <img src="https://support.easyecom.io/galleryDocuments/edbsn8a19a5daf1d10cae6bf4ec37bb584b39df89f0a46099d13f5e5df692be3e29ea7f1f750ef7b7a3068ebb7da757412b6f?inline=true" alt="" srcset="" class="w-100">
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