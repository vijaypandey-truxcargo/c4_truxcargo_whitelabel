<div class="content-inner container-fluid pb-0" id="page_layout"> 
        <div class="col-md-12 mb-2">
            <div class="row">
                <div class="col-12 col-xl-12"> <h3 class="font-weight-bold mt-2">Recharge Wallet</h3></div>                 
            </div>
        </div>                       
        <div class="card">               
            <div class="card-body row">
                
                <div class="col-sm-5">
                    <h4 style="font-size: 24px; font-weight: 700; align-items: center;display: flex; margin: 10px 0px 17px 0px;"><img src="<?= base_url('assets/images/paytm.png');?>" class="col-lg-6"></h4>
                    <?= form_open('wallet/pgRedirect') ?><?= csrf_field() ?>
                        <input type="hidden" id="ORDER_ID" name="ORDER_ID" value="<?=  "ORDS".rand(10000,99999999)?>">
                        <input type="hidden" id="CUST_ID" name="CUST_ID"  value="<?= session()->get('login_id');?>">
                        <input type="hidden" id="INDUSTRY_TYPE_ID" name="INDUSTRY_TYPE_ID" value="Retail">
                        <input type="hidden" id="CHANNEL_ID" name="CHANNEL_ID" value="WEB">
                        <div class="form-group">
                            <input type="number" min="100" placeholder="Enter Recharge Amount" autocomplete="off" id="amt" name="TXN_AMOUNT" class="form-control" required="required">
                            <span class="red" id="error"></span>
                        </div>
                        <div class="form-group">
                            <input type="text" placeholder="Promo Code" autocomplete="off" name="coupan" id="coupon1" class="form-control" onkeyup="coupon_check()">
                             <span class="red" id="error3"></span>
                        </div>
                        <div class="form-group">
                            <button class="btn btn-primary" type="submit" style="background: #1f2165; border: none;">Pay Now</button>
                        </div>
                    <?= form_close();?>
                </div>
                  <div class="col-sm-2"></div>
                <div class="col-sm-5">
                    <div class="form-group">
                        <h4 style="font-size: 24px; font-weight: 700; align-items: center; display: flex; margin: 5px 0px 17px 0px;"> <img src="<?= base_url('assets/images/razarpay.png');?>" class="col-lg-7"></h4>
                        <input type="text" placeholder="Enter Recharge Amount" autocomplete="off" name="amount" onkeyup="checkInput(this)" id="amount" class="form-control">
                        <span class="red" id="error1"></span>
                    </div>
                    <div class="form-group">
                        <input type="text" placeholder="Promo Code" autocomplete="off" name="coupan" id="coupan" class="form-control">
                        <span class="red" id="error2"></span>
                    </div>
                    <div class="form-group mb-4">
                        <button class="buy_now btn btn-primary mb-4" >Pay Now</button>
                    </div>
                </div>
                 
            </div>
          
        </div>
    </div> 
    <div class="clearfix"></div>
    <div class="modal fade none-border show" id="success" style="background: rgb(0 0 0 / 51%);">
        <div class="modal-dialog modal-sm" id="success-body">
            <div class="modal-content">
              <div class="modal-header"><h4 class="modal-title"><strong> UPI Status</strong></h4> </div>             
               <div class="modal-body">
                 <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group text-center" id="istatus"></div>
                    </div>                       
                  </div>    
               </div>
               <div class="modal-footer" id="ifstatus"></div>            
            </div>
        </div>
    </div>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
      var SITEURL=<?= json_encode(rtrim(site_url(),'/').'/') ?>;
      $('body').on('click', '.buy_now', function(e){
        var r1=r2=0;
        var coupan = document.getElementById("coupan").value;    
        var totalAmount = document.getElementById("amount").value;
        if(coupan===''){r2=1; document.getElementById("error2").innerHTML = "";}
         else if(totalAmount<1000){ document.getElementById("error2").innerHTML = "Amount should be greater than>1000";}
        else {
            $.ajax({  
                type: "POST", 
                async: false,
                url: '<?= site_url('wallet/coupon_check') ?>',
                data: {[csrfName]: csrfHash,coupan:coupan,amount:totalAmount},
                success:function(data){ 
                    if(data==='1'){r2=1;  document.getElementById("error2").innerHTML= '<font style="color: green;">Promo Code is successfully Applied</font>';}
                    else{r2=0;  document.getElementById("error2").innerHTML= 'Invalid Promo Code';}
                }  
            }); 
        }
        if(totalAmount===''){r1=0; document.getElementById("error1").innerHTML = "Please enter amount ";}
        else if(totalAmount<100){r1=0; document.getElementById("error1").innerHTML = "Min Recharge Amount is 100 ";}
        else {r1=1; document.getElementById("error1").innerHTML = "";}
        
        if(r1===1 && r2===1){
          var product_id =  <?= session()->get('login_id');?>; 
          $.ajax({ 
            url:"<?= site_url('wallet/order_request') ?>",   
            method:"POST",  
            data: {[csrfName]: csrfHash,amount:totalAmount}, 
            success:function(data,status,xhr){ var fresh=xhr.getResponseHeader('X-CSRF-Token');if(fresh)csrfHash=fresh;
             var options = {
                "key": "<?= $wconfig->razar_key;?>",
                "amount": totalAmount*100, // 2000 paise = INR 20
                "name": "<?= $wconfig->company;?>",
                "order_id": data,
                "description": "Wallet Recharge",
                "image": "<?= base_url('assets/images/favicon.png');?>",
                "handler": function (response){
                  $.ajax({
                    url: SITEURL+'wallet/pay',
                    type: 'post',
                    dataType: 'json',
                    data: { [csrfName]: csrfHash,razorpay_payment_id: response.razorpay_payment_id , totalAmount : totalAmount ,razorpay_order_id : response.razorpay_order_id, razorpay_signature: response.razorpay_signature,coupan:coupan }, 
                    success: function (msg) { if(msg.success) window.location.href = SITEURL + 'wallet/success'; else alert(msg.message || 'Payment verification failed.'); }, error:function(xhr){alert((xhr.responseJSON||{}).message||'Payment could not be verified.');}
                  });      
                }, 
                "theme": {"color": "#532BFE"}
              };
              var rzp1 = new Razorpay(options);
              rzp1.open();
              e.preventDefault();                        
            }  
         });
        }
      });
      function coupon_check(){
        var coupan = document.getElementById("coupon1").value;    
        var totalAmount = document.getElementById("amt").value;
        if(coupan===''){ document.getElementById("error3").innerHTML = "";}
        else if(totalAmount<1000){ document.getElementById("error3").innerHTML = "Amount should be greater than>1000";}
        else {
            $.ajax({  
                type: "POST", 
                async: false,
                url: '<?= site_url('wallet/coupon_check') ?>',
                data: {[csrfName]: csrfHash,coupan:coupan,amount:totalAmount},
                success:function(data){ 
                    if(data==='1'){ document.getElementById("error3").innerHTML= '<font style="color: green;">Promo Code is successfully Applied</font>';}
                    else{ document.getElementById("error3").innerHTML= 'Invalid Promo Code';}
                }  
            }); 
        }
      }      
   </script>
<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
