<div class="content-inner hlo container-fluid" id="page_layout">   
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3>Pay Invoice: <b>#<?= $data->title.$data->invoice_no;?></h3>
        </div>        
    </div>
         <div class="card">               
               <div class="card-body row"> 
                   <div class="col-sm-4">
                       <div class="form-group">
                           <label>Payable Amount</label>
                           <input type="number" value="<?= round($data->unpaid);?>" name="amount" id="amount" class="form-control" required="required">
                           <span class="red" id="error"></span>
                       </div>
                       <div class="form-group">
                           <button class="buy_now btn btn-primary btn-dispute rounded-pill" >Pay Now</button>
                       </div>
                   </div>
                   <div class="col-sm-4"></div>
                   <div class="col-sm-4 text-center" style="display:none;">
                       <a href="<?= base_url("billing/paytm_pvt/{$data->id}");?>"><img src="<?= base_url('assets/images/paytm.jpg');?>" style="width: 100%"></a>
                       <a href="<?= base_url("billing/paytm_pvt/{$data->id}");?>" class="btn btn-primary  rounded-pill" style="background: #1f2165; border: none;">Pay By PayTm</a></div>
               </div> 
             </div> 
    </div> 
   

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
  var SITEURL = "<?php echo base_url() ?>";
  $('body').on('click', '.buy_now', function(e){
    var totalAmount = document.getElementById("amount").value;
    if(totalAmount===''){document.getElementById("error").innerHTML = "Please enter amount ";}
    else if(totalAmount<100){document.getElementById("error").innerHTML = "Min Recharge Amount is 100 ";}
    else { document.getElementById("error").innerHTML = "";
    var product_id =  <?= $this->session->userdata['login_id'];?>; 
     $.ajax({ 
          url:"<?php echo base_url()?>index.php/wallet/order_request",   
          method:"POST",  
          data: {[csrfName]: csrfHash,amount:totalAmount}, 
          success:function(data){
          var options = {
            "key": "<?= $this->wconfig->razar_key;?>",
            "amount": totalAmount*100, // 2000 paise = INR 20
            "name": "<?= $this->wconfig->company;?>",
            "order_id": data,
            "description": "Invoice Pay #<?= $data->title.$data->invoice_no?>",
            "image": "<?= base_url('uploads/profile/').$this->wconfig->logo;?>",
            "handler": function (response){
                 $.ajax({
                     url: SITEURL + 'billing/pay_invoice_pvt',
                     type: 'post',
                     dataType: 'json',
                     data: {
                        [csrfName]: csrfHash,razorpay_payment_id: response.razorpay_payment_id , totalAmount : totalAmount ,razorpay_order_id : response.razorpay_order_id,id:<?= $data->id;?>
                     }, 
                     success: function (msg) {
                     window.location.href = SITEURL + 'wallet/success';
                    }
                });      
            }, 
            "theme": { "color": "#532BFE"    }
         };
          var rzp1 = new Razorpay(options);
          rzp1.open();
          e.preventDefault();
         }  
       }); 
       }
  });
 </script>
 