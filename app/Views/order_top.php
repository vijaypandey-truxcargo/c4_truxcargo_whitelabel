<div class="d-flex justify-content-between align-items-center my-5 gap-3">
    <div class="d-flex flex-column">
        <h3>All Orders</h3>
    </div>  
    <div class="justify-content-end d-flex">
        <a href="<?= base_url('shipment/')?>" class="btn btn-success rounded-pill"><i class="fa fa-plus"></i> Create New Order</a>
        <div class="dropdown ml-1">
            <button class="dropbtn btn btn-primary rounded-pill"><i class="fa fa-download"></i> MIS Report</button>
            <div class="dropdown-content">                                 
                <a href="<?= base_url('dashboard/report_b2b');?>" target="_blank" style="border-bottom: 1px dashed #fff;"><i class="fa fa-truck"></i> ALL LRs Report</a>
                <!--<a href="<?= base_url('dashboard/report_b2c');?>" target="_blank"><i class="fa fa-briefcase"></i> All AWBs Report</a>-->  
            </div>
        </div>
    </div>
</div>
<div class="row"> 
    <div class="col-lg-12">
            <?php $error=$this->session->flashdata('error');  $error_class=$this->session->flashdata('error_class');    if($error):?>
                <div class="alert alert-dismissible <?= $error_class;?>"><strong><?= $error;?></strong> </div>
            <?php endif;?>    
    </div>
    <div class="col-md-12">
        <div class="weight_reconcilation_bg" style="padding: 2rem">
            <?php  $url = base_url().$this->router->fetch_class().'/index/'.$this->uri->segment(3);?>
            <?= form_open($url,['class'=>'rate_form']);?>
                <div class="form_flex">
                    <div class="form-group w-100">
                        <input type="text" class="form-control" name="awb" placeholder="Search By order_id or tracking id" style="border-radius: 3px" >
                    </div>
                    <div class="form-group w-100">
                        <select class="form-control form-select" name="payment" style="border-radius: 3px">
                          <option value="All" <?php if($this->session->userdata('payment')=='All'){echo 'selected="selected"';}?>>All Payments </option>
                          <option value="COD" <?php if($this->session->userdata('payment')=='COD'){echo 'selected="selected"';}?>>COD</option>
                          <option value="Prepaid" <?php if($this->session->userdata('payment')=='Prepaid'){echo 'selected="selected"';}?>>Prepaid</option>
                         </select> 
                    </div>
                    <div class="form-group w-100">
                        <select class="form-control  form-select" name="partner">
                           <option value="All" <?php if($this->session->userdata('partner')=='All'){echo 'selected="selected"';}?>>All Shipping Partners </option>
                            <?php foreach($services as $row){ ?>
                                <option value="<?= $row->id ?>"
                                    <?php if($this->session->userdata('partner') == $row->id){ echo 'selected="selected"'; } ?>>
                                    <?= $row->name ?>
                                </option>
                            <?php } ?>
                        </select> 
                    </div>
                    <div class="border-end"></div>
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-success btn-green-gradient w-100">Apply</button>
                    </div>
                </div>
                <?= form_close();?>                
            </div>
        </div>
        <div class="col-sm-12 col-lg-12 mt-5">
            <ul  class="nav nav-pills mb-3 nav-fill weight-reconciliation-tabs gap-5" id="pills-tab-1" role="tablist">
                <li class="nav-item "><a class="nav-link <?php if($this->uri->segment(3)=='manifested' || $this->uri->segment(3)==''){echo 'active';}?>" id="custom-nav-Manifested"  href="<?= base_url('all/index/manifested');?>" role="tab" aria-controls="Manifested" aria-selected="true">Booked <span class="badge bg-light text-dark ms-2"><?php if($this->uri->segment(3)=='manifested' || $this->uri->segment(3)==''){echo $total;}?></span></a></li>
                <li class="nav-item "><a class="nav-link <?php if($this->uri->segment(3)=='transit'){echo 'active';}?>" id="custom-nav-Transit"  href="<?= base_url('all/index/transit');?>" role="tab" aria-controls="Transit" aria-selected="false">In-Transit <span class="badge bg-light text-dark ms-2"><?php if($this->uri->segment(3)=='transit'){echo $total;}?></span></a></li>
                <li class="nav-item "><a class="nav-link <?php if($this->uri->segment(3)=='dispatched'){echo 'active';}?>" id="custom-nav-Dispatched"  href="<?= base_url('all/index/dispatched');?>" role="tab" aria-controls="Dispatched" aria-selected="false">Out For Delivery <span class="badge bg-light text-dark ms-2"><?php if($this->uri->segment(3)=='dispatched'){echo $total;}?></span></a></li>
                <li class="nav-item "><a class="nav-link <?php if($this->uri->segment(3)=='pending'){echo 'active';}?>" id="custom-nav-Pending"  href="<?= base_url('all/index/pending');?>" role="tab" aria-controls="Pending" aria-selected="false">Pending <span class="badge bg-light text-dark ms-2"><?php if($this->uri->segment(3)=='pending'){echo $total;}?></span></a></li>                           
                <li class="nav-item "><a class="nav-link <?php if($this->uri->segment(3)=='delivered'){echo 'active';}?>" id="custom-nav-Delivered"  href="<?= base_url('all/index/delivered');?>" role="tab" aria-controls="Delivered" aria-selected="false">Delivered <span class="badge bg-light text-dark ms-2"><?php if($this->uri->segment(3)=='delivered'){echo $total;}?></span></a></li>
                <li class="nav-item "><a class="nav-link <?php if($this->uri->segment(3)=='returned'){echo 'active';}?>" id="custom-nav-Returned"  href="<?= base_url('all/index/returned');?>" role="tab" aria-controls="Returned" aria-selected="false">RTO <span class="badge bg-light text-dark ms-2"><?php if($this->uri->segment(3)=='returned'){echo $total;}?></span></a></li>
                <li class="nav-item "><a class="nav-link <?php if($this->uri->segment(3)=='notpicked'){echo 'active';}?>" id="custom-nav-Not"  href="<?= base_url('all/index/notpicked');?>" role="tab" aria-controls="Not" aria-selected="false">Not Picked <span class="badge bg-light text-dark ms-2"><?php if($this->uri->segment(3)=='notpicked'){echo $total;}?></span></a></li>
                <li class="nav-item "><a class="nav-link <?php if($this->uri->segment(3)=='lost'){echo 'active';}?>" id="custom-nav-Not"  href="<?= base_url('all/index/lost');?>" role="tab" aria-controls="Not" aria-selected="false">Lost <span class="badge bg-light text-dark ms-2"><?php if($this->uri->segment(3)=='lost'){echo $total;}?></span></a></li>
            </ul>
            <hr>