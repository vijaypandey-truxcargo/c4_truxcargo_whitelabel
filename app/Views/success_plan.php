<style>
    .card:after {
    content: "";
     width: 200px;
    height: 123px;
    background: url("<?= base_url('assets/images/Isolation_Mode.png');?>") no-repeat;
    top: 0;
    right: 0;
    position: absolute;
    display: inline-block;
    background-position: right;
    background-size: contain;
 }
    </style>
   <div class="content-inner container-fluid" id="page_layout">
         <div class="card mt-5">
             <div class="card-body">  
                   <div class="col-lg-5 text-center" style="margin: auto;display: block">
                   <img src="<?= base_url('assets/images/thankyou.gif');?>">
                   
                   <h4>Thank you for <?= $bill->service; ?> </h4>
                   <a href="<?= base_url("billing/b2b_pvt_info/{$bill->id}");?>" class="btn btn-success mt-4"><i class="fa fa-download"></i> Download Invoice</a>
                 
                   </div>
               </div>
         </div>
    </div> 
  