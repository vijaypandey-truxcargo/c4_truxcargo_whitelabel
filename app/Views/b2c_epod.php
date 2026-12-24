<style>.track h3 {font-size: 15px;}</style>
<div class="content-inner container-fluid" id="page_layout">
    <div class="row">
            <div class="col-lg-7 text-left mt-5" style="margin: auto">
                <div class="card">
                   <div class="card-body track">
                       <h4 style="font-size: 20px;"><img class="favicon" src="<?= base_url('assets/images/logo.png');?>"><strong>Proof of delivery (POD)</strong></h4>
                       <hr>
                       <div class="wd-50">
                           <dl>
                               <dd class="gray"> Waybill :</dd>
                               <dd><h3><a href="<?= base_url("orderb2c/track/{$res->id}");?>"> <?= $res->waybill; ?></a></h3></dd>
                           </dl>
                           <dl>
                               <dd class="gray"> Order_id :</dd>
                               <dd><h3> <?= $res->order_id; ?></h3></dd>
                           </dl>
                           <dl>
                               <dd class="gray"> Consignee name :</dd>
                               <dd><h3> <?= $res->name; ?></h3></dd>
                           </dl>
                           <dl>
                               <dd class="gray"> Address :</dd>
                               <dd><h3> <?= $res->address; ?> <?= $res->city; ?>,<?= $res->state; ?>-<?= $res->pin; ?></h3></dd>
                           </dl>
                       </div>
                       
                       <div class="wd-50">
                           <div class="bg-del" style="background-size: contain; background-position: center;">
                           <dl>
                               <dd class="gray"> Delivered On :</dd>
                               <dd><h3> <?= date('d-m-Y h:i A',strtotime($res->statusDate)); ?></h3></dd>
                           </dl>
                           <dl>
                               <dd class="gray"> Collected By :</dd>
                               <dd><h3>  <?= $res->name; ?></h3></dd>
                           </dl>
                           </div>
                           <dl>
                               <dd class="gray"> Final Status :</dd>
                               <dd><h3> Delivered to consignee</h3></dd>
                           </dl>
                       </div>
                       <div class="clearfix"></div>
                       <hr style="margin-top: 0">
                       <h4>Proof of Receipt</h4>
                       <?php if(strpos($partner->partner, 'TRUXCARGO')!==false){?>
                       <div class="wd-100">
                           <dl>
                                <dd>
                                    <?php if(empty($epod)){?>
                                    <img src="<?= base_url('assets/images/not_available.png');?>" style="width: 50%">
                                    <?php } else {?>
                                    <img src="<?= base_url("uploads/$epod->image");?>" style="width: 60%">
                                    <?php }?>
                                </dd>
                           </dl>
                        </div> 
                       <?php  } else {?>
                        <div class="wd-50">
                           <dl>
                               <dd class="gray"> ID Proof :</dd>
                               <dd><img src="<?= base_url('assets/images/not_available.png');?>" style="width: 70%"></dd>
                           </dl>
                        </div>      
                       <div class="wd-50">
                           <dl>
                               <dd class="gray"> Signature </dd> 
                               <dd> <?php if(!empty($epod)){?> <img style="width: 70%" src="data:image/jpeg;base64,<?= $epod->doc?>"> <?php }?> </dd>
                           </dl>
                        </div> 
                       <?php  } ?>
                      <div class="clearfix"></div>
                       <hr style="margin-top: 0">
                       <p class="text-center" style="font-size: 12px;line-height: normal;">
                           <strong>Disclaimer:</strong> This document is proprietary and for internal use only. No part of this document may be disclosed in any manner to a third party without the prior written consent of Truxcargo.</p>
                        <p class="text-center" style="font-size: 12px;line-height: normal;">Copyright @ <?= date('Y');?>, Trux Cargo, All rights reserved.</p>
             
                   </div>
                </div>
                 <div class="clearfix"></div> 
             </div>
         </div>
    </div> 
   