<script>
function printDiv(divName) {
    
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;
     document.body.innerHTML = printContents;
     window.print();
     document.body.innerHTML = originalContents;    
 }
</script>
<style>
  .bb {
    width: 120px;
    display: inline-block;
    border-bottom: 1px solid #000;
    margin-left: 9px;
  
}
.t1 p{  min-height: 33px;}
 </style>

<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $page_title;?></h3>
        </div>
    </div>       
        
          <div class="card">
             <div class="card-body row"> 
              <div class="col-12 col-xl-12">
               <button class="pull-right btn btn-primary btn-dispute rounded-pill mb-2" onclick="printDiv('invoice1')" ><i class="fa fa-print"></i> Print</button>
              </div> 
               <div class="col-12 col-xl-12">
               <div id="invoice1" class="invoice" style="margin: auto; display:block">
                   <div class="invoice-body row" style="min-height: auto;">
                       <div class="col-lg-5">
                           <img src="<?= base_url('assets/images/logo.png')?>" style="width: 145px">
                       </div>
                       <div class="col-lg-7">
                           <h4 style="text-align: left">Truxcargo Manifest</h4>
                       </div>
                      <div class="clearfix"></div>
                      <div class="col-lg-7 mt-4">
                          <p>Seller : <b>  <?= $this->user->company;?></b><br>
                              Courier :<b> <?= $partner;?> (<?= $kg;?> KG)</b><br>
                              Mode : <b><?= $mode;?> </b><br>
                          </p>
                          <p>
                           
                       </div>    
                      <div class="col-lg-5 text-right mt-4">
                          <p>Generate On : &nbsp; <b><?= date('d-M-Y, h:i A');?></b></p>
                          <p>No of Shipments to dispatch:  &nbsp;<b> <?= sizeof($order);?></b></p>
                      </div>  
                      <div class="clearfix"></div>
                         <div class="table-responsive mt-3">
                             <table class="table">
                              <tbody>
                                  <tr>
                                   <th>S.No</th>  
                                   <th> Order ID</th> 
                                   <th></th> 
                                   <th><?= $title;?> No</th>
                                   <th>Contents</th>
                                   <th>Barcode</th>
                               </tr>  
                               <?php $i=0; foreach($order as $order){ $i++;?>
                                  <tr>
                                      <td><?= $i;?></td>
                                      <td><?= $order['order_id'];?></td>
                                      <td><input type="checkbox"></td>
                                      <td><?= $order['awb'];?></td>
                                      <td><?= $order['product'];?> <?php if(!empty($order['sku'])){ echo '(SKU: '.$order['sku'].')';}?></td>
                                      <td><?php echo '<img class="" alt="'.$order['awb'].'" src="'.base_url('barcode.php').'?text='.$order['awb'].'" style="width:200px"/>';?></td>
                                  </tr>
                               <?php }?>
                              </tbody>
                          </table>
                      </div>
                      <div class="col-lg-12">
                          <h5 class="mt-1 mb-1 text-center" style="border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 10px 2px;"><b>To be filled by <?= $partner;?> (<?= $kg;?> KG) Logistics Executive</b></h5>
                      </div> 
                      <div class="col-lg-1"></div>
                      <div class="col-lg-5 text-right mt-3 t1">
                          <p>Pickup Time : <span class="bb"></span></p>
                          <p>FE Name : <span class="bb"></span></p>
                          <p>FE Signature : <span class="bb"></span></p>
                          <p>FE Phone : <span class="bb"></span></p>
                      </div>
                      <div class="col-lg-5 text-right mt-3 t1">
                          <p>Total Items Picked : <span class="bb"></span></p>
                          <p>Seller Name : <span class="bb"><?= $this->user->company;?></span></p>
                          <p>Seller Signature : <span class="bb"></span></p>
                      </div>
                      
                      <div class="col-lg-12">
                          <p class="text-center mt-3"><?= $pickup->address;?>, <?= $pickup->city;?>, <?= $pickup->state;?>-<?= $pickup->pincode;?>
                              <br><b>Contact :</b> <?= $pickup->phone;?></p>

                      </div>
                      <div class="col-lg-12">
                          <p class="fcopy">This is system generated document.</p>

                      </div>
                   </div>
              </div>
                </div> 
             </div>
         </div>
    </div> 
   