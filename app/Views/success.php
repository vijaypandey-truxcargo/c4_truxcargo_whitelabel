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
<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="card mt-5">
             <div class="card-body">  
                   <div class="col-lg-5 text-center" style="margin: auto;display: block">
                    <?php if($num==0){?>   
                       <img src="<?= base_url('assets/images/thankyou.gif');?>" class="w-100">
                   <?php } else {?>
                    <img src="<?= base_url('assets/images/Gift.gif');?>" class="w-100">
                    <a href="<?= base_url('wallet/reward');?>" class="btn btn-primary mt-4">Scratch your card</a>
                   <?php }?>
                   </div>
               </div>
    </div>
</div> 
  