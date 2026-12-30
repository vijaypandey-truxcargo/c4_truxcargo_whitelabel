<div class="d-flex justify-content-between align-items-center my-5 gap-3">
    <div class="d-flex flex-column">
        <h3>All Orders</h3>
    </div>  
    <div class="justify-content-end d-flex">
        <a href="<?= site_url('shipment/')?>" class="btn btn-success rounded-pill"><i class="fa fa-plus"></i> Create New Order</a>
        <div class="dropdown ml-1">
            <button class="dropbtn btn btn-primary rounded-pill"><i class="fa fa-download"></i> MIS Report</button>
            <div class="dropdown-content">                                 
                <a href="<?= site_url('dashboard/report_b2b');?>" target="_blank" style="border-bottom: 1px dashed #fff;"><i class="fa fa-truck"></i> ALL LRs Report</a>
                <!--<a href="<?= site_url('dashboard/report_b2c');?>" target="_blank"><i class="fa fa-briefcase"></i> All AWBs Report</a>-->  
            </div>
        </div>
    </div>
</div>
<div class="row"> 
    <div class="col-lg-12">
            <?php $error=session()->getFlashdata('error');  $error_class=session()->getFlashdata('error_class');    if($error):?>
                <div class="alert alert-dismissible <?= $error_class;?>"><strong><?= $error;?></strong> </div>
            <?php endif;?>    
    </div>
    <div class="col-md-12">
        <div class="weight_reconcilation_bg" style="padding: 2rem">
            <?php  $url = site_url('all/index/'.$status);?>
            <?= form_open($url,['class'=>'rate_form']);?>
                <div class="form_flex">
                    <div class="form-group w-100">
                        <input type="text" class="form-control" name="awb" value="<?= esc($filters['awb']??'','attr') ?>" placeholder="Search By order_id or tracking id" style="border-radius: 3px" >
                    </div>
                    <div class="form-group w-100">
                        <select class="form-control form-select" name="payment" style="border-radius: 3px">
                          <option value="All" <?php if(($filters['payment']??'All')=='All'){echo 'selected="selected"';}?>>All Payments </option>
                          <option value="COD" <?php if(($filters['payment']??'All')=='COD'){echo 'selected="selected"';}?>>COD</option>
                          <option value="Prepaid" <?php if(($filters['payment']??'All')=='Prepaid'){echo 'selected="selected"';}?>>Prepaid</option>
                         </select> 
                    </div>
                    <div class="form-group w-100">
                        <select class="form-control  form-select" name="partner">
                           <option value="All" <?php if(($filters['partner']??'All')=='All'){echo 'selected="selected"';}?>>All Shipping Partners </option>
                            <?php foreach($services as $row){ ?>
                                <option value="<?= $row->id ?>"
                                    <?php if(($filters['partner']??'All') == $row->id){ echo 'selected="selected"'; } ?>>
                                    <?= $row->name ?>
                                </option>
                            <?php } ?>
                        </select> 
                    </div>
                    <div class="border-end"></div>
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-success btn-green-gradient w-100">Apply</button><button type="submit" name="reset" value="1" class="btn btn-light mt-2 w-100">Reset</button>
                    </div>
                </div>
                <?= form_close();?>                
            </div>
        </div>
        <div class="col-sm-12 col-lg-12 mt-5">
            <ul  class="nav nav-pills mb-3 nav-fill weight-reconciliation-tabs gap-5" id="pills-tab-1" role="tablist">
                <li class="nav-item "><a class="nav-link <?php if($status=='manifested' || $status==''){echo 'active';}?>" id="custom-nav-Manifested"  href="<?= site_url('all/index/manifested');?>" role="tab" aria-controls="Manifested" aria-selected="true">Booked <span class="badge bg-light text-dark ms-2"><?php if($status=='manifested' || $status==''){echo $total;}?></span></a></li>
                <li class="nav-item "><a class="nav-link <?php if($status=='transit'){echo 'active';}?>" id="custom-nav-Transit"  href="<?= site_url('all/index/transit');?>" role="tab" aria-controls="Transit" aria-selected="false">In-Transit <span class="badge bg-light text-dark ms-2"><?php if($status=='transit'){echo $total;}?></span></a></li>
                <li class="nav-item "><a class="nav-link <?php if($status=='dispatched'){echo 'active';}?>" id="custom-nav-Dispatched"  href="<?= site_url('all/index/dispatched');?>" role="tab" aria-controls="Dispatched" aria-selected="false">Out For Delivery <span class="badge bg-light text-dark ms-2"><?php if($status=='dispatched'){echo $total;}?></span></a></li>
                <li class="nav-item "><a class="nav-link <?php if($status=='pending'){echo 'active';}?>" id="custom-nav-Pending"  href="<?= site_url('all/index/pending');?>" role="tab" aria-controls="Pending" aria-selected="false">Pending <span class="badge bg-light text-dark ms-2"><?php if($status=='pending'){echo $total;}?></span></a></li>                           
                <li class="nav-item "><a class="nav-link <?php if($status=='delivered'){echo 'active';}?>" id="custom-nav-Delivered"  href="<?= site_url('all/index/delivered');?>" role="tab" aria-controls="Delivered" aria-selected="false">Delivered <span class="badge bg-light text-dark ms-2"><?php if($status=='delivered'){echo $total;}?></span></a></li>
                <li class="nav-item "><a class="nav-link <?php if($status=='returned'){echo 'active';}?>" id="custom-nav-Returned"  href="<?= site_url('all/index/returned');?>" role="tab" aria-controls="Returned" aria-selected="false">RTO <span class="badge bg-light text-dark ms-2"><?php if($status=='returned'){echo $total;}?></span></a></li>
                <li class="nav-item "><a class="nav-link <?php if($status=='notpicked'){echo 'active';}?>" id="custom-nav-Not"  href="<?= site_url('all/index/notpicked');?>" role="tab" aria-controls="Not" aria-selected="false">Not Picked <span class="badge bg-light text-dark ms-2"><?php if($status=='notpicked'){echo $total;}?></span></a></li>
                <li class="nav-item "><a class="nav-link <?php if($status=='lost'){echo 'active';}?>" id="custom-nav-Not"  href="<?= site_url('all/index/lost');?>" role="tab" aria-controls="Not" aria-selected="false">Lost <span class="badge bg-light text-dark ms-2"><?php if($status=='lost'){echo $total;}?></span></a></li>
            </ul>
            <hr>