<div class="content-inner hlo container-fluid" id="page_layout">  
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
                <h3>Checkout</h3>
        </div>
        <div>
                <a href="<?= base_url('shop/')?>">
                    <button class="btn btn-danger rounded-pill mt-2"
                        style="background: linear-gradient(90deg, #BC3C43 0%, #561B1F 100%);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                            <path
                                d="M12 22.5C17.5228 22.5 22 18.0228 22 12.5C22 6.97715 17.5228 2.5 12 2.5C6.47715 2.5 2 6.97715 2 12.5C2 18.0228 6.47715 22.5 12 22.5Z"
                                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M12 8.5L8 12.5L12 16.5" stroke="white" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M16 12.5H8" stroke="white" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        Back </button>
                </a>
            </div>
        </div>
            
        <div class="card">               
               <div class="card-body">  
                   <h3 class="text-right" style="color: #7939CC">Payable Amount : <i class="fa fa-inr"></i>  
                       <?php  if($qty>6){$ship=100;}else{$ship=50;}
                              $amount = $qty*35+$ship; 
                              echo $amount= $amount + $amount*18/100;?></h3>
                         <?php if($error){ echo form_open('shop/pay')?>
                         <h4 class="mt-2 mb-4"><b>Shipping Address</b></h4>
                        <input type="hidden" name="qty" value="<?= $qty;?>">
                        <input type="hidden" name="pay" value="<?= $pay;?>">
                        <div class="row">
                          <div class="col-lg-2"><label class="mt-2">Name : </label></div>
                          <div class="col-lg-4"><input type="text" name="name" id="name" class="form-control" required="required"></div>
                          
                          <div class="col-lg-2"><label class="mt-2">Contact No : </label></div>
                          <div class="col-lg-4"><input type="text" name="phone" id="phone" class="form-control" onkeyup="checkInput(this)" required="required"></div>
                          <div class="col-lg-12 mt-3"></div>
                          
                          <div class="col-lg-2"><label class="mt-2">Address : </label></div>
                          <div class="col-lg-4"><input type="text" name="address" id="address" class="form-control" required="required"></div>
                          
                          <div class="col-lg-2"><label class="mt-2">City : </label></div>
                          <div class="col-lg-4"><input type="text" name="city" id="city" class="form-control" required="required"></div>
                          <div class="col-lg-12 mt-3"></div>
                          
                          <div class="col-lg-2"><label class="mt-2">State : </label></div>
                          <div class="col-lg-4"><input type="text" name="state" id="state" class="form-control" required="required"></div>
                          
                          <div class="col-lg-2"><label class="mt-2">Pincode : </label></div>
                          <div class="col-lg-4"><input type="text" name="pincode" id="pincode" class="form-control"></div>
                          <div class="col-lg-12 mt-3 text-center">  <input type="submit" class="btn btn-primary pull-right w-25" value="Checkout"> </div>
                        </div>
                       
                        <?= form_close(); } else {?>
                        <p class="red">Insufficient Balance</p>
                          <?php }?>
                      </div>                   
               </div>
     </div> 
   
<div class="clearfix"></div> 
 