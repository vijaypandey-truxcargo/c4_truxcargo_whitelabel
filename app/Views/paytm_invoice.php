<div class="content-inner hlo container-fluid" id="page_layout">   
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3>Pay Invoice By Paytm : <b>#<?= $data->title.$data->invoice_no;?></h3>
        </div>        
    </div>        
         
    <div class="card">               
               <div class="card-body row"> 
                   <div class="col-sm-4">
                       <?= form_open("billing/{$page}")?>
                       <input type="hidden" id="ORDER_ID" name="ORDER_ID" value="<?php echo  "ORDS" . rand(10000,99999999)?>">
                       <input type="hidden" id="CUST_ID" name="CUST_ID"  value="<?= $this->session->userdata('login_id');?>">
                       <input type="hidden" id="INDUSTRY_TYPE_ID" name="INDUSTRY_TYPE_ID" value="Retail">
                       <input type="hidden" id="CHANNEL_ID" name="CHANNEL_ID" value="WEB">
                       <input type="hidden" id="invoice_id" name="invoice_id" value="<?= $data->id;?>">
                       <div class="form-group">
                           <label>Payable Amount</label>
                           <input type="number" name="TXN_AMOUNT" value="<?= round($data->unpaid);?>" class="form-control" required="required">
                           <span class="red" id="error"></span>
                       </div>
                       <div class="form-group">
                           <button class="buy_now btn btn-primary" type="submit">Pay Now</button>
                       </div>
                       <?= form_close();?>
                   </div>                   
               </div>
             </div>
    </div>  