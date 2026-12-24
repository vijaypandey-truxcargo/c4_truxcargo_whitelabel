<!--<?php $awb_status = $output['data']['status']; ?>-->

<style>
.inside_track_order {
    border-radius: 8px;
    border: 1px solid #FFF;
    background: radial-gradient(231% 135.8% at 0.9% 2.98%, rgba(255, 255, 255, 0.40) 0%, rgba(255, 255, 255, 0.00) 100%);
    backdrop-filter: blur(21px);
    padding: 1.5rem;
}
.inside_track_order img {
    width: 150px !important;
}
.shipment_wrapper {
    border-radius: 32px;
    background: rgba(121, 57, 204, 0.1);
    padding: 20px;
    margin: 2rem 0;
}
.inside_shipment {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
        font-size: 15px;
}
.middle-hr {
    border: 1px solid rgba(121, 121, 128, 0.00);
    width: 100%;
    height: 2px;
}

.barcode {
    width: 50px;
    background: #fff;
    padding: 3px;
}

.tracking-details-wrapper {
    margin: 2rem 0;
    overflow: scroll;
    height: 530px;
}

.points-wrapper {
    display: flex;
    gap: 20px;
    margin: 20px 0;
    position: relative;
    min-height: 81px;
        font-size: 15px;    
}
.icon-check {
    background: #fff;
}
.icon-check {
    background: #007736;
    width: 35px;
    height: 35px;
    padding: 11px;
    border-radius: 50px;
    z-index:1;    
}

.icon-check i {
    color:#fff;
}
.icon-check{  
  position: relative;  
}
.arrow-line{
    position: relative;
}
.arrow-line::before{
  content: "";
  width: 3px;
  height: 150px;
  background-color: #222126;
  position: absolute;
  top: 0;
  right: 46%;  
}
.icon-check::after{
    content: "";
    width: 15px;
    height: 100px;
    background: url(<?= base_url('assets/images/Polygon.svg');?>);
    position: absolute;
    top: 36%;
    right: 30%;
    background-position: center;
    background-repeat: no-repeat;
    background-size: contain;    
}
 .horizontal.timeline {
	 display: flex;
	 position: relative;
	 flex-direction: row;
	 justify-content: space-between;
	 align-items: center;
	 width: 100%;
}
 .horizontal.timeline:before {
	 content: '';
	 display: block;
	 position: absolute;
	 width: 100%;
	 height: 0.2em;
	 background-color: #b0a9a9;
}
 .horizontal.timeline .line {
	 display: block;
	 position: absolute;
	 width: 50%;
	 height: 0.2em;
	 background-color: #8897ec;
}
 .horizontal.timeline .steps {
	 display: flex;
	 position: relative;
	 flex-direction: row;
	 justify-content: space-between;
	 align-items: center;
	 width: 100%;
}
 .horizontal.timeline .steps .step {
	 display: block;
	 position: relative;
	 bottom: calc(100% + 1em);
	 padding: 0.33em;
	 margin: 0 2em;
	 box-sizing: content-box;
	 color: #7176c7;
	 background-color: currentColor;
	 border: 0.25em solid white;
	 border-radius: 50%;
	 z-index: 500;
}
 .horizontal.timeline .steps .step:first-child {
	 margin-left: 0;
}
 .horizontal.timeline .steps .step:last-child {
	 margin-right: 0;
	 color: #71cb35;
}
 .horizontal.timeline .steps .step span {
	 position: absolute;
	 top: calc(100% + 1em);
	 left: 50%;
	 transform: translateX(-50%);
	 white-space: nowrap;
	 color: #000;
	 opacity: 0.4;
}
 .horizontal.timeline .steps .step.current:before {
	 content: '';
	 display: block;
	 position: absolute;
	 top: 50%;
	 left: 50%;
	 transform: translate(-50%, -50%);
	 padding: 1em;
	 background-color: currentColor;
	 border-radius: 50%;
	 opacity: 0;
	 z-index: -1;
	 animation-name: animation-timeline-current;
	 animation-duration: 2s;
	 animation-iteration-count: infinite;
	 animation-timing-function: ease-out;
}
 .horizontal.timeline .steps .step.current span {
	 opacity: 0.8;
             background: #6831c2;
    color: #fff;
    padding: 3px 10px;
    border-radius: 9px;
}
 @keyframes animation-timeline-current {
	 from {
		 transform: translate(-50%, -50%) scale(0);
		 opacity: 1;
	}
	 to {
		 transform: translate(-50%, -50%) scale(1);
		 opacity: 0;
	}
} 
</style>
<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3>Track Your Order</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="weight_reconcilation_bg" style="padding: 1rem">
                <div class="inside_track_order">
                    <div class="row">
                        <div class="col-md-9">
                            <h3 class="text-white">LR No: <span> <?= $data1->lrnum;?> </span>
                             <span class="status <?= $awb_status?>"><?= $awb_status?></span>
                            </h3>
                           
                        </div>
                        <div class="col-md-3">
                            <!--<h6><span><img src="<?= $output['data']['image'];?>" class="w-100"><b><?= $output['data']['title']?></b></span></h6>-->
                            <h6><span><b><?= $service_name; ?></b></span></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     <div class="row justify-content-center">
        <div class="col-lg-10 my-5">
          <div class="horizontal timeline">
	    <div class="steps"> 
                <div class="step <?php if($awb_status=='Manifested'){ $per=10; echo 'current';}?>">
			<span>Manifested</span>
		</div>
                <?php if($awb_status!='Not Picked'){?>
                <div class="step <?php if($awb_status=='In Transit'){$per=25; echo 'current';}?>">
			<span>In Transit</span>
		</div>
                <div class="step <?php if($awb_status=='Pending'){ $per=50; echo 'current';}?>">
			<span>Pending</span>
		</div>
                <div class="step <?php if($awb_status=='Dispatched'){ $per=75;  echo 'current';}?>">
			<span>Dispatched</span>
		</div>
               
                <?php if($awb_status=='RTO'){ $per=100; ?>
                <div class="step <?php if($awb_status=='RTO'){  echo 'current';}?>">
			<span>RTO</span>
		</div>
                <?php }  else if($awb_status=='LOST'){ $per=100; ?>
                <div class="step <?php if($awb_status=='LOST'){  echo 'current';}?>">
			<span>LOST</span>
		</div>
                <?php } 
                else{  ?>
                <div class="step <?php if($awb_status=='Delivered'){ $per=100; echo 'current';}?>">
			<span>Delivered</span>
		</div>
                <?php }} else {?>
                 <div class="step <?php if($awb_status=='Not Picked'){ $per=100;  echo 'current';}?>">
			<span>Not Picked</span>
		</div>
                <?php }?>
	    </div>	
              <div class="line" style="width:<?= $per;?>%"></div>
          </div>
        </div>
        <div class="col-lg-12 col-md-12 text-right">                  
                <div class="dropdown mb-2 mt-5">
                    <button class="btn btn-success sp" ><i class="fa fa-print"></i> &nbsp; Print</button>
                    <div class="dropdown-content">
                            
                          <a href="<?= base_url("order/waybill/{$data1->lrnum}");?>" target="_blank" class="btn"><i class="fa fa-file"></i> &nbsp; Waybill Copy</a>  
                            <?php if(strpos($data1->panel, 'Critical')!==false){ ?>
                                    <a href="<?= base_url("order/critical_log_label/{$data1->lrnum}");?>" class="btn"  target="_blank"><i class="fa fa-barcode"></i> &nbsp; Shipping Label</a>
                                    
                          <?php }
                            else if(strpos($data1->panel, 'Xpressbees')!==false){ ?>
                                    <a href="<?= base_url("order/xpressbees_label/{$data1->lrnum}");?>" class="btn"  target="_blank"><i class="fa fa-barcode"></i> &nbsp; Shipping Label</a>
                                    
                          <?php }else if(stripos($data1->panel, 'DTDC')!==false){ ?>
                            <a href="<?= base_url("order/dtdc_label/{$data1->lrnum}/a4"); ?>" class="btn" target="_blank"><i class="fa fa-barcode"></i> &nbsp; Shipping Label A4</a>
                            <a href="<?= base_url("order/dtdc_label/{$data1->lrnum}/a6"); ?>" class="btn" target="_blank"><i class="fa fa-barcode"></i> &nbsp; Shipping Label A6</a>
                            <a href="<?= base_url("order/dtdc_label/{$data1->lrnum}/pod"); ?>" class="btn" target="_blank"><i class="fa fa-barcode"></i> &nbsp; Shipping Label POD</a>
                            <a href="<?= base_url("order/dtdc_label/{$data1->lrnum}/4x6"); ?>" class="btn" target="_blank"><i class="fa fa-barcode"></i> &nbsp; Shipping Label 4x6</a>
                            <a href="<?= base_url("order/dtdc_label/{$data1->lrnum}/route_a4"); ?>" class="btn" target="_blank"><i class="fa fa-barcode"></i> &nbsp; Routing Label A4</a>
                            <a href="<?= base_url("order/dtdc_label/{$data1->lrnum}/route_4x4"); ?>" class="btn" target="_blank"><i class="fa fa-barcode"></i> &nbsp; Routing Label 4x4</a>
                        <?php } else if(strpos($data1->panel, 'Bluedart')!==false){ echo $bluedart_print($data1->lrnum);?>
                          
                          <?php }  else if(strpos($data1->panel, 'Delhivery')!==false) { echo $print($data1->lrnum);} ?>
                          
                          <a href="<?= base_url("order/mps_label/{$data1->lrnum}");?>" target="_blank" class="btn"><i class="fa fa-print"></i> &nbsp; MPS Label</a>
                          <a href="<?= base_url("order/challan/{$data1->lrnum}");?>" target="_blank" class="btn"><i class="fa fa-address-card"></i> &nbsp; Delivery Challan</a>
                    </div>
                </div>                     
            </div>
        <div class="col-md-5">
            <div class="shipment_wrapper">
                <div class="inside_shipment">
                    <div>
                        <label>  Master AWB</label>
                        <h5><?= $output['data']['masterNo']; ?> </h5>
                    </div>
                    <div>
                        <label>Order ID</label>
                        <h5><?= $output['data']['orderId'];?></h5>
                    </div>

                </div>
                <hr>
                <div class="inside_shipment">
                    <div>
                        <label>Payment Mode </label>
                        <h5> <?php echo $output['data']['mode']; 
                                if($output['data']['mode']!='Prepaid'){ echo '<br><small>COD Amt : <i class="fa fa-inr"></i> '.$output['data']['cod_amt'].'</small>';}
                                 if($output['data']['mode']=='Franchise ToPay'){ echo '<br><small>Profit : <i class="fa fa-inr"></i> '.$output['data']['profit'].'</small>';}
                                ?> 
                        </h5>
                    </div>
                    <div>
                        <label>No. of Boxes <span class="badge  bg-primary"><?= $output['data']['boxCount']; ?></span> </label>
                    </div>
                </div>
                <div class="inside_shipment">
                    <div>
                        <label>Charge Weight</label>
                        <h5>
                            <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M19.2651 22.0297H0.734872C0.32966 22.0297 0 21.7818 0 21.4772V19.0738C0 18.7692 0.32966 18.5214 0.734872 18.5214H19.2651C19.6703 18.5214 20 18.7692 20 19.0738V21.4772C20 21.7818 19.6703 22.0297 19.2651 22.0297ZM0.734872 18.8682C0.584051 18.8682 0.461351 18.9604 0.461351 19.0738V21.4772C0.461351 21.5906 0.584051 21.6828 0.734872 21.6828H19.2651C19.4159 21.6828 19.5386 21.5906 19.5386 21.4772V19.0738C19.5386 18.9604 19.4159 18.8682 19.2651 18.8682H0.734872Z"
                                    fill="#7939CC" />
                                <path
                                    d="M17.1384 18.8699H2.86349C2.73609 18.8699 2.63281 18.7923 2.63281 18.6965V10.0213C2.63281 9.71671 2.96247 9.46887 3.36769 9.46887H16.6342C17.0394 9.46887 17.3691 9.71671 17.3691 10.0213V18.6965C17.3691 18.7923 17.2658 18.8699 17.1384 18.8699ZM3.09416 18.5231H16.9078V10.0213C16.9078 9.90795 16.7851 9.81571 16.6342 9.81571H3.36769C3.21687 9.81571 3.09417 9.90795 3.09417 10.0213L3.09416 18.5231Z"
                                    fill="#7939CC" />
                                <path
                                    d="M8.2619 14.3428C8.22491 14.3428 8.18783 14.3361 8.15394 14.3226C8.07846 14.2926 8.03125 14.2336 8.03125 14.1694V9.64229C8.03125 9.54651 8.13453 9.46887 8.26192 9.46887H11.7377C11.8651 9.46887 11.9684 9.54652 11.9684 9.64229V10.7122C11.9684 10.808 11.8651 10.8856 11.7377 10.8856C11.6103 10.8856 11.507 10.808 11.507 10.7122V9.81571H8.4926V13.842L9.87022 13.1388C9.94844 13.0988 10.0512 13.0988 10.1294 13.1388L11.507 13.842V11.6934C11.507 11.5977 11.6103 11.52 11.7377 11.52C11.8651 11.52 11.9684 11.5977 11.9684 11.6934V14.1694C11.9684 14.2336 11.9212 14.2926 11.8457 14.3226C11.7702 14.3527 11.6788 14.3489 11.6081 14.3129L9.9998 13.4919L8.3915 14.3129C8.35256 14.3327 8.30731 14.3428 8.2619 14.3428Z"
                                    fill="#7939CC" />
                                <path
                                    d="M10.9001 9.8169H9.09786C8.97047 9.8169 8.86719 9.73925 8.86719 9.64348V6.93904C8.86719 6.84327 8.97047 6.76562 9.09786 6.76562H10.9001C11.0275 6.76562 11.1308 6.84327 11.1308 6.93904V9.64348C11.1308 9.73926 11.0275 9.8169 10.9001 9.8169ZM9.32854 9.47006H10.6694V7.11246H9.32854V9.47006Z"
                                    fill="#7939CC" />
                                <path
                                    d="M13.7124 7.11047h5.28175C5.87654 7.11047 5.54688 6.86264 5.54688 6.558V3.55247C5.54688 3.24783 5.87654 3 6.28175 3H13.7124C14.1177 3 14.4473 3.24783 14.4473 3.55247V6.558C14.4473 6.86264 14.1177 7.11047 13.7124 7.11047ZM6.28175 3.34684C6.13093 3.34684 6.00823 3.43908 6.00823 3.55247V6.558C6.00823 6.67138 6.13093 6.76363 6.28175 6.76363H13.7124C13.8633 6.76363 13.986 6.67138 13.986 6.558V3.55247C13.986 3.43908 13.8633 3.34684 13.7124 3.34684h5.28175Z"
                                    fill="#7939CC" />
                                <path
                                    d="M12.7462 5.36458H7.25719C7.00337 5.36458 6.79688 5.20934 6.79688 5.01852V4.25621C6.79688 4.06539 7.00336 3.91016 7.25719 3.91016H12.7462C13 3.91016 13.2065 4.06539 13.2065 4.25621V5.01852C13.2065 5.20934 13 5.36458 12.7462 5.36458ZM7.25823 5.01774L12.7451 5.01774L12.7451 4.257L7.25824 4.25699L7.25823 5.01774Z"
                                    fill="#7939CC" />
                                <path
                                    d="M10.0041 18.8685C9.87672 18.8685 9.77344 18.7909 9.77344 18.6951V13.2808C9.77344 13.1851 9.87672 13.1074 10.0041 13.1074C10.1315 13.1074 10.2348 13.1851 10.2348 13.2808V18.6951C10.2348 18.7909 10.1315 18.8685 10.0041 18.8685Z"
                                    fill="#7939CC" />
                                <path
                                    d="M3.87706 22.9991H2.07482C1.57694 22.9991 1.17188 22.6946 1.17188 22.3203V21.8552C1.17188 21.7594 1.27515 21.6818 1.40255 21.6818H4.54933C4.67673 21.6818 4.78 21.7594 4.78 21.8552V22.3203C4.78 22.6946 4.37495 22.9991 3.87706 22.9991ZM1.63323 22.0286V22.3203C1.63323 22.5033 1.83132 22.6522 2.07482 22.6522H3.87706C4.12056 22.6522 4.31865 22.5033 4.31865 22.3203V22.0286H1.63323Z"
                                    fill="#7939CC" />
                                <path
                                    d="M17.9239 22.9991H16.1217C15.6238 22.9991 15.2188 22.6946 15.2188 22.3203V21.8552C15.2188 21.7594 15.322 21.6818 15.4494 21.6818H18.5962C18.7236 21.6818 18.8269 21.7594 18.8269 21.8552V22.3203C18.8269 22.6946 18.4218 22.9991 17.9239 22.9991ZM15.6801 22.0286V22.3203C15.6801 22.5033 15.8782 22.6522 16.1217 22.6522H17.9239C18.1674 22.6522 18.3655 22.5033 18.3655 22.3203V22.0286H15.6801Z"
                                    fill="#7939CC" />
                                <path
                                    d="M19.7663 19.8781H4.19943C4.07202 19.8781 3.96875 19.8004 3.96875 19.7047C3.96875 19.6089 4.07203 19.5312 4.19943 19.5312H19.7663C19.8937 19.5312 19.9969 19.6089 19.9969 19.7047C19.9969 19.8004 19.8937 19.8781 19.7663 19.8781Z"
                                    fill="#7939CC" />
                                <path
                                    d="M2.86253 19.8781H0.230675C0.103278 19.8781 0 19.8004 0 19.7047C0 19.6089 0.103278 19.5312 0.230675 19.5312H2.86253C2.98992 19.5312 3.0932 19.6089 3.0932 19.7047C3.0932 19.8004 2.98993 19.8781 2.86253 19.8781Z"
                                    fill="#7939CC" />
                                <path
                                    d="M8.10902 6.23722H7.02755C6.90015 6.23722 6.79688 6.15958 6.79688 6.0638C6.79688 5.96802 6.90015 5.89038 7.02755 5.89038H8.10902C8.23642 5.89038 8.33969 5.96802 8.33969 6.0638C8.33969 6.15958 8.23642 6.23722 8.10902 6.23722Z"
                                    fill="#7939CC" />
                                <path
                                    d="M12.9762 6.23722H11.8947C11.7673 6.23722 11.6641 6.15958 11.6641 6.0638C11.6641 5.96802 11.7673 5.89038 11.8947 5.89038H12.9762C13.1036 5.89038 13.2069 5.96802 13.2069 6.0638C13.2069 6.15958 13.1036 6.23722 12.9762 6.23722Z"
                                    fill="#7939CC" />
                                <path
                                    d="M10.5387 6.23722H9.45724C9.32984 6.23722 9.22656 6.15958 9.22656 6.0638C9.22656 5.96802 9.32984 5.89038 9.45724 5.89038H10.5387C10.6661 5.89038 10.7694 5.96802 10.7694 6.0638C10.7694 6.15958 10.6661 6.23722 10.5387 6.23722Z"
                                    fill="#7939CC" />
                            </svg>

                           <?= $output['data']['weight']; ?> Kg
                        </h5>
                    </div>
                    <div>
                        <label>Charged Amt</label>
                        <h5> <i class="fa fa-inr"></i>  <?= $output['data']['freight']; ?> </h5>
                    </div>
                </div>
                
                <div class="inside_shipment">
                    <div>
                        <label>Invoice </label>
                        <h5> <?php echo $output['data']['inv'];  ?>  </h5>
                    </div>
                    <div>
                        <label>Ewaybills </label>
                        <h5> <?php echo $output['data']['ewaybill'];  ?> </h5>
                    </div>
                </div>
                <hr class="hr-horizontal">
                <div class="inside_shipment">
                    <div>
                        <label>Insurance</label>
                        <h5><?= $output['data']['insurance']; ?></h5>
                    </div>
                </div>
                <div class="inside_shipment">
                    <div>
                        <label>Manifested Date</label>
                        <h5><svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M16.1386 2.41145H15.3926V1.65625C15.3926 1.22477 15.043 0.875 14.6117 0.875C14.1804 0.875 13.8308 1.22477 13.8308 1.65625V2.41145h5.16913V1.65625C6.16913 1.22477 5.81952 0.875 5.38823 0.875C4.95693 0.875 4.60732 1.22477 4.60732 1.65625V2.41145H3.86137C1.7322 2.41145 0 4.14441 0 6.27449V17.0119C0 19.142 1.7322 20.875 3.86137 20.875H16.1387C18.2678 20.875 20 19.142 20 17.0119V6.27449C20 4.14441 18.2678 2.41145 16.1386 2.41145ZM3.86137 3.97395H4.60732V5.49738C4.60732 5.92887 4.95693 6.27863 5.38823 6.27863C5.81952 6.27863 6.16913 5.92887 6.16913 5.49738V3.97395H13.8309V5.49738C13.8309 5.92887 14.1805 6.27863 14.6118 6.27863C15.0431 6.27863 15.3927 5.92887 15.3927 5.49738V3.97395H16.1387C17.4066 3.97395 18.4382 5.00598 18.4382 6.27449V7.02082H1.5618V6.27449C1.5618 5.00598 2.59338 3.97395 3.86137 3.97395ZM16.1386 19.3125H3.86137C2.59338 19.3125 1.5618 18.2805 1.5618 17.0119V8.58332H18.4382V17.0119C18.4382 18.2805 17.4066 19.3125 16.1386 19.3125ZM6.93703 11.6562C6.93703 12.0877 6.58742 12.4375 6.15613 12.4375H4.62036C4.18907 12.4375 3.83946 12.0877 3.83946 11.6562C3.83946 11.2248 4.18907 10.875 4.62036 10.875h5.15613C6.58738 10.875 6.93703 11.2248 6.93703 11.6562ZM16.1606 11.6562C16.1606 12.0877 15.811 12.4375 15.3797 12.4375H13.8439C13.4126 12.4375 13.063 12.0877 13.063 11.6562C13.063 11.2248 13.4126 10.875 13.8439 10.875H15.3797C15.8109 10.875 16.1606 11.2248 16.1606 11.6562ZM11.5444 11.6562C11.5444 12.0877 11.1947 12.4375 10.7634 12.4375H9.22769C8.79639 12.4375 8.44678 12.0877 8.44678 11.6562C8.44678 11.2248 8.79639 10.875 9.22769 10.875H10.7634C11.1947 10.875 11.5444 11.2248 11.5444 11.6562ZM6.93703 16.2656C6.93703 16.6971 6.58742 17.0469 6.15613 17.0469H4.62036C4.18907 17.0469 3.83946 16.6971 3.83946 16.2656C3.83946 15.8341 4.18907 15.4844 4.62036 15.4844h5.15613C6.58738 15.4844 6.93703 15.8341 6.93703 16.2656ZM16.1606 16.2656C16.1606 16.6971 15.811 17.0469 15.3797 17.0469H13.8439C13.4126 17.0469 13.063 16.6971 13.063 16.2656C13.063 15.8341 13.4126 15.4844 13.8439 15.4844H15.3797C15.8109 15.4844 16.1606 15.8341 16.1606 16.2656ZM11.5444 16.2656C11.5444 16.6971 11.1947 17.0469 10.7634 17.0469H9.22769C8.79639 17.0469 8.44678 16.6971 8.44678 16.2656C8.44678 15.8341 8.79639 15.4844 9.22769 15.4844H10.7634C11.1947 15.4844 11.5444 15.8341 11.5444 16.2656Z"
                                    fill="black" fill-opacity="0.75" />
                            </svg>
                            <?= date('d M, Y h:i A',strtotime($output['data']['manifestDate'])); ?> </h5>
                    </div>
                     <?php if(!empty($output['data']['pickupDate']) && $awb_status!='Not Picked' && $awb_status!='Manifested'){ ?>
                    <div>
                        <label>Pickup Date</label>
                        <h5><svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M16.1386 2.41145H15.3926V1.65625C15.3926 1.22477 15.043 0.875 14.6117 0.875C14.1804 0.875 13.8308 1.22477 13.8308 1.65625V2.41145h5.16913V1.65625C6.16913 1.22477 5.81952 0.875 5.38823 0.875C4.95693 0.875 4.60732 1.22477 4.60732 1.65625V2.41145H3.86137C1.7322 2.41145 0 4.14441 0 6.27449V17.0119C0 19.142 1.7322 20.875 3.86137 20.875H16.1387C18.2678 20.875 20 19.142 20 17.0119V6.27449C20 4.14441 18.2678 2.41145 16.1386 2.41145ZM3.86137 3.97395H4.60732V5.49738C4.60732 5.92887 4.95693 6.27863 5.38823 6.27863C5.81952 6.27863 6.16913 5.92887 6.16913 5.49738V3.97395H13.8309V5.49738C13.8309 5.92887 14.1805 6.27863 14.6118 6.27863C15.0431 6.27863 15.3927 5.92887 15.3927 5.49738V3.97395H16.1387C17.4066 3.97395 18.4382 5.00598 18.4382 6.27449V7.02082H1.5618V6.27449C1.5618 5.00598 2.59338 3.97395 3.86137 3.97395ZM16.1386 19.3125H3.86137C2.59338 19.3125 1.5618 18.2805 1.5618 17.0119V8.58332H18.4382V17.0119C18.4382 18.2805 17.4066 19.3125 16.1386 19.3125ZM6.93703 11.6562C6.93703 12.0877 6.58742 12.4375 6.15613 12.4375H4.62036C4.18907 12.4375 3.83946 12.0877 3.83946 11.6562C3.83946 11.2248 4.18907 10.875 4.62036 10.875h5.15613C6.58738 10.875 6.93703 11.2248 6.93703 11.6562ZM16.1606 11.6562C16.1606 12.0877 15.811 12.4375 15.3797 12.4375H13.8439C13.4126 12.4375 13.063 12.0877 13.063 11.6562C13.063 11.2248 13.4126 10.875 13.8439 10.875H15.3797C15.8109 10.875 16.1606 11.2248 16.1606 11.6562ZM11.5444 11.6562C11.5444 12.0877 11.1947 12.4375 10.7634 12.4375H9.22769C8.79639 12.4375 8.44678 12.0877 8.44678 11.6562C8.44678 11.2248 8.79639 10.875 9.22769 10.875H10.7634C11.1947 10.875 11.5444 11.2248 11.5444 11.6562ZM6.93703 16.2656C6.93703 16.6971 6.58742 17.0469 6.15613 17.0469H4.62036C4.18907 17.0469 3.83946 16.6971 3.83946 16.2656C3.83946 15.8341 4.18907 15.4844 4.62036 15.4844h5.15613C6.58738 15.4844 6.93703 15.8341 6.93703 16.2656ZM16.1606 16.2656C16.1606 16.6971 15.811 17.0469 15.3797 17.0469H13.8439C13.4126 17.0469 13.063 16.6971 13.063 16.2656C13.063 15.8341 13.4126 15.4844 13.8439 15.4844H15.3797C15.8109 15.4844 16.1606 15.8341 16.1606 16.2656ZM11.5444 16.2656C11.5444 16.6971 11.1947 17.0469 10.7634 17.0469H9.22769C8.79639 17.0469 8.44678 16.6971 8.44678 16.2656C8.44678 15.8341 8.79639 15.4844 9.22769 15.4844H10.7634C11.1947 15.4844 11.5444 15.8341 11.5444 16.2656Z"
                                    fill="black" fill-opacity="0.75" />
                            </svg>
                            <?php echo date('d M, Y',strtotime($output['data']['pickupDate']));?> </h5>
                    </div>
                     <?php }?>
                </div>
                <div class="inside_shipment">
                     <?php if($awb_status=='Delivered'){?>
                    <div>
                        <label>Delivered on</label>
                        <h5><svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M16.1386 2.41145H15.3926V1.65625C15.3926 1.22477 15.043 0.875 14.6117 0.875C14.1804 0.875 13.8308 1.22477 13.8308 1.65625V2.41145h5.16913V1.65625C6.16913 1.22477 5.81952 0.875 5.38823 0.875C4.95693 0.875 4.60732 1.22477 4.60732 1.65625V2.41145H3.86137C1.7322 2.41145 0 4.14441 0 6.27449V17.0119C0 19.142 1.7322 20.875 3.86137 20.875H16.1387C18.2678 20.875 20 19.142 20 17.0119V6.27449C20 4.14441 18.2678 2.41145 16.1386 2.41145ZM3.86137 3.97395H4.60732V5.49738C4.60732 5.92887 4.95693 6.27863 5.38823 6.27863C5.81952 6.27863 6.16913 5.92887 6.16913 5.49738V3.97395H13.8309V5.49738C13.8309 5.92887 14.1805 6.27863 14.6118 6.27863C15.0431 6.27863 15.3927 5.92887 15.3927 5.49738V3.97395H16.1387C17.4066 3.97395 18.4382 5.00598 18.4382 6.27449V7.02082H1.5618V6.27449C1.5618 5.00598 2.59338 3.97395 3.86137 3.97395ZM16.1386 19.3125H3.86137C2.59338 19.3125 1.5618 18.2805 1.5618 17.0119V8.58332H18.4382V17.0119C18.4382 18.2805 17.4066 19.3125 16.1386 19.3125ZM6.93703 11.6562C6.93703 12.0877 6.58742 12.4375 6.15613 12.4375H4.62036C4.18907 12.4375 3.83946 12.0877 3.83946 11.6562C3.83946 11.2248 4.18907 10.875 4.62036 10.875h5.15613C6.58738 10.875 6.93703 11.2248 6.93703 11.6562ZM16.1606 11.6562C16.1606 12.0877 15.811 12.4375 15.3797 12.4375H13.8439C13.4126 12.4375 13.063 12.0877 13.063 11.6562C13.063 11.2248 13.4126 10.875 13.8439 10.875H15.3797C15.8109 10.875 16.1606 11.2248 16.1606 11.6562ZM11.5444 11.6562C11.5444 12.0877 11.1947 12.4375 10.7634 12.4375H9.22769C8.79639 12.4375 8.44678 12.0877 8.44678 11.6562C8.44678 11.2248 8.79639 10.875 9.22769 10.875H10.7634C11.1947 10.875 11.5444 11.2248 11.5444 11.6562ZM6.93703 16.2656C6.93703 16.6971 6.58742 17.0469 6.15613 17.0469H4.62036C4.18907 17.0469 3.83946 16.6971 3.83946 16.2656C3.83946 15.8341 4.18907 15.4844 4.62036 15.4844h5.15613C6.58738 15.4844 6.93703 15.8341 6.93703 16.2656ZM16.1606 16.2656C16.1606 16.6971 15.811 17.0469 15.3797 17.0469H13.8439C13.4126 17.0469 13.063 16.6971 13.063 16.2656C13.063 15.8341 13.4126 15.4844 13.8439 15.4844H15.3797C15.8109 15.4844 16.1606 15.8341 16.1606 16.2656ZM11.5444 16.2656C11.5444 16.6971 11.1947 17.0469 10.7634 17.0469H9.22769C8.79639 17.0469 8.44678 16.6971 8.44678 16.2656C8.44678 15.8341 8.79639 15.4844 9.22769 15.4844H10.7634C11.1947 15.4844 11.5444 15.8341 11.5444 16.2656Z"
                                    fill="black" fill-opacity="0.75" />
                            </svg>
                            <?= $output['data']['deliveredDate']; ?> </h5>
                    </div>
                     <?php } else { 
                             if(!empty($output['data']['pickupDate'])){ ?>
                    <div>
                        <label>Estimated Date of Delivery</label>
                        <h5><svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M16.1386 2.41145H15.3926V1.65625C15.3926 1.22477 15.043 0.875 14.6117 0.875C14.1804 0.875 13.8308 1.22477 13.8308 1.65625V2.41145h5.16913V1.65625C6.16913 1.22477 5.81952 0.875 5.38823 0.875C4.95693 0.875 4.60732 1.22477 4.60732 1.65625V2.41145H3.86137C1.7322 2.41145 0 4.14441 0 6.27449V17.0119C0 19.142 1.7322 20.875 3.86137 20.875H16.1387C18.2678 20.875 20 19.142 20 17.0119V6.27449C20 4.14441 18.2678 2.41145 16.1386 2.41145ZM3.86137 3.97395H4.60732V5.49738C4.60732 5.92887 4.95693 6.27863 5.38823 6.27863C5.81952 6.27863 6.16913 5.92887 6.16913 5.49738V3.97395H13.8309V5.49738C13.8309 5.92887 14.1805 6.27863 14.6118 6.27863C15.0431 6.27863 15.3927 5.92887 15.3927 5.49738V3.97395H16.1387C17.4066 3.97395 18.4382 5.00598 18.4382 6.27449V7.02082H1.5618V6.27449C1.5618 5.00598 2.59338 3.97395 3.86137 3.97395ZM16.1386 19.3125H3.86137C2.59338 19.3125 1.5618 18.2805 1.5618 17.0119V8.58332H18.4382V17.0119C18.4382 18.2805 17.4066 19.3125 16.1386 19.3125ZM6.93703 11.6562C6.93703 12.0877 6.58742 12.4375 6.15613 12.4375H4.62036C4.18907 12.4375 3.83946 12.0877 3.83946 11.6562C3.83946 11.2248 4.18907 10.875 4.62036 10.875h5.15613C6.58738 10.875 6.93703 11.2248 6.93703 11.6562ZM16.1606 11.6562C16.1606 12.0877 15.811 12.4375 15.3797 12.4375H13.8439C13.4126 12.4375 13.063 12.0877 13.063 11.6562C13.063 11.2248 13.4126 10.875 13.8439 10.875H15.3797C15.8109 10.875 16.1606 11.2248 16.1606 11.6562ZM11.5444 11.6562C11.5444 12.0877 11.1947 12.4375 10.7634 12.4375H9.22769C8.79639 12.4375 8.44678 12.0877 8.44678 11.6562C8.44678 11.2248 8.79639 10.875 9.22769 10.875H10.7634C11.1947 10.875 11.5444 11.2248 11.5444 11.6562ZM6.93703 16.2656C6.93703 16.6971 6.58742 17.0469 6.15613 17.0469H4.62036C4.18907 17.0469 3.83946 16.6971 3.83946 16.2656C3.83946 15.8341 4.18907 15.4844 4.62036 15.4844h5.15613C6.58738 15.4844 6.93703 15.8341 6.93703 16.2656ZM16.1606 16.2656C16.1606 16.6971 15.811 17.0469 15.3797 17.0469H13.8439C13.4126 17.0469 13.063 16.6971 13.063 16.2656C13.063 15.8341 13.4126 15.4844 13.8439 15.4844H15.3797C15.8109 15.4844 16.1606 15.8341 16.1606 16.2656ZM11.5444 16.2656C11.5444 16.6971 11.1947 17.0469 10.7634 17.0469H9.22769C8.79639 17.0469 8.44678 16.6971 8.44678 16.2656C8.44678 15.8341 8.79639 15.4844 9.22769 15.4844H10.7634C11.1947 15.4844 11.5444 15.8341 11.5444 16.2656Z"
                                    fill="black" fill-opacity="0.75" />
                            </svg>
                            <?= $output['data']['promisedDate'];?></h5>
                    </div> 
                    <?php }}?>  
                </div>
                 <hr>
                
                <div class="inside_shipment">
                    <div>
                        <label>Receiver</label>
                        <h5 style="font-weight: 400">
                          <?= $output['data']['consignee']['name']; ?><br>
                          <?= $output['data']['consignee']['address']; ?> <br>
                          <?= $output['data']['consignee']['city']; ?> <br>
                          <?= $output['data']['consignee']['state']; ?>-<?= $output['data']['consignee']['pincode']; ?><br>
                          <i class="fa fa-phone"></i> <?= $output['data']['consignee']['phone']; ?></h5>
                    </div>
                </div>  
                  <div class="inside_shipment">
                    <?php if($awb_status=='Manifested'){ ?>
                     <div>
                       <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancel">Cancel Order</button>
                    </div>    
                    <?php } if($awb_status=='Delivered'){ ?>
                    <div>
                        <?php if($data1->panel=='Rivigo'){?>   
                                 <a class="btn btn-success mb-2" href="<?= $output['data']['label']['pod'];?>" download="download"><i class="fa fa-download"></i> Download EPOD</a>
                                <?php } else if($data1->panel=='DTDC'){?>
                                 <button class="btn btn-success" onclick='pod(<?= json_encode((string)$data1->lrnum); ?>)'> <i class="fa fa-download"></i> Download EPOD </button>
                                <?php } else {?>  
                              <button class="btn btn-success" onclick="pod(<?= $data1->lrnum?>)"><i class="fa fa-download"></i> Download EPOD</button>
                                <?php } ?> 
                    </div>
                     <?php }  ?>  
                     
                </div>
            </div> 
        </div>
        <div class="col-md-7">
            <div class="card tracking-details-wrapper">
                <div class="card-body">
                    <?php  foreach ($output['data']['scaninfo'] as $key){   ?>
                    <div class="points-wrapper">
                            <div style="width:25%">
                                <p><?= $key['status'];?></p>
                            </div>
                        <div class="arrow-line"><div class="icon-check"><i class="fa-solid fa-check"></i></div></div>
                        <div>
                            <h6><b><?php  if(array_key_exists("remark",$key)){ echo '<span>'.$key['remark'].'</span>';}?></b></h6>
                            <h6 class="my-2">
                                <?php  if(array_key_exists("location",$key)){ echo $key['location'];}?>
                            </h6>
                            <p><?= $key['date'];?></p>
                        </div>
                    </div>                   
                      <?php } ?>                    
                </div>
            </div>
        </div>
        </div>
</div> 
        <!-- Footer -->
   
  <div class="modal fade none-border" id="cancel">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">                
                <h4 class="modal-title"><strong>Cancel Order</strong></h4>
                <button type="button" class="btn-close" data-bs--dismiss="modal" aria-hidden="true"></button>
            </div>
             
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group">
                            <h4 class="control-label mb-1">Do you want to cancel this order?</h4>
                         </div>
                    </div> 
                      
                 </div>    
            </div>
            <div class="modal-footer">
                 <button type="button"  class="btn btn-primary" onclick="cancel('<?= $data1->lrnum; ?>');">Yes, Cancel</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">No, Don't Cancel</button>               
            </div>
            
        </div>
    </div>
</div>
  
     
 <div class="modal fade none-border" id="success" style="background: rgb(0 0 0 / 51%);">
    <div class="modal-dialog modal-md" id="success-body"></div>
</div>  
   <!---- Modal epod -->
 <div class="modal fade none-border" id="epod">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="epod_order">            
         </div>
    </div>
</div>          
   
  <script>      
     function cancel(lrnum){
        $.ajax({  
            url:"<?php echo base_url() ?>index.php/order/lr_cancel",   
            method:"POST",  
            data:{[csrfName]: csrfHash,lrnum:lrnum},  
            beforeSend: function() {
                $('#cancel').modal('hide');
                $('#loader').css('display', 'block');
            },  
            success:function(data){
                $('#loader').css('display', 'none'); 
                $("#success").modal('show');
                document.getElementById("success-body").innerHTML= data;                                                 
            }
        });
     }      
      
    function pod(lrnum){
          $.ajax({  
                     url:"<?php echo base_url() ?>index.php/order/epod",   
                     method:"POST",  
                     data:{[csrfName]: csrfHash,lrnum:lrnum},  
                     beforeSend: function() {                         
                       $('#loader').css('display', 'block');
                      },  
                     success:function(data){  
                         $('#loader').css('display', 'none');
                         $('#epod').modal('toggle');
                         $('#epod_order').html(data);                                                   
                     }  
                });        
    }    
    </script>
