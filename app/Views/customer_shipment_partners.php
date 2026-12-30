<style>
#shipping-partner {padding-bottom:75px}
#shipping-partner .rates_shipment {width:100%;border:1px solid #ccc;margin:0;box-sizing:border-box}
#shipping-partner .rates_shipment:not(.fshow) {display:none}
#shipping-partner .rates_shipment.fshow {display:block}
#shipping-partner .rates_shipment:has(input:checked) {border:2px solid #4caf50 !important}
#shipping-partner .partner-card-wrap {margin-bottom:28px}
#shipping-partner .overview_head_additional p {display:flex;justify-content:space-between;gap:12px}
#shipping-partner .overview_head_additional p span {position:static;width:auto;white-space:nowrap;color:inherit}
#shipping-partner .assigned-vendor-logo img {max-width:130px;max-height:55px;object-fit:contain;margin:6px}
#shipping-partner .bottom_tracking {font-size:13px}
#shipping-partner .overview_shipment p {color:#fff;margin-bottom:8px}
#shipping-partner .money_overview p {color:#fff}
#shipping-partner .service-card {margin:0}
</style>
<div class="row align-items-center mb-2">
    <div class="col mt-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-soft-light mb-0">
                <li class="breadcrumb-item">Create New Order</li>
                <li class="breadcrumb-item active" aria-current="page">Choose Shipping Partners</li>
                <li class="breadcrumb-item">Create Order Details</li>
            </ol>
        </nav>
    </div>
</div>
<button type="button" class="btn btn-primary rounded-pill mb-3" onclick="back()"><i class="fa fa-reply"></i> Back To Create Shipment</button>
<div class="overview_shipment mb-4">
    <div class="transparent_shipment">
        <div class="d-flex justify-content-between flex-wrap gap-3">
            <div><p>Pickup From</p><h5><?= esc($input['pincode1'].','.$origin['state']) ?></h5></div>
            <div><p>Deliver To</p><h5><?= esc($input['pincode2'].','.$destination['state']) ?></h5></div>
            <div><p>Order Value</p><h5>&#8377; <?= esc($input['invoice']) ?></h5></div>
            <div><p>Payment Mode</p><h5><?= esc($input['mode']) ?></h5></div>
            <div><p>Dead Weight</p><h6 class="actual_weight"><?= esc(max(array_sum($input['weight']),array_sum($input['volumetric_weight']??[]))) ?> Kg</h6></div>
        </div>
    </div>
</div>
<div class="row mb-3 g-3">
    <div class="col-md-3">
        <select id="fmode" class="form-control choose" onchange="filtermode()">
            <option value="">All Mode</option><option value="AIR">Air</option><option value="ROAD">Surface</option>
        </select>
    </div>
    <div class="col-md-3">
        <select id="fpartner" class="form-control choose" onchange="filtermode()">
            <option value="">All Service List</option>
            <?php foreach($quotes as $id=>$quote): ?>
                <option value="service-<?= (int)$id ?>"><?= esc($quote['panel']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3 offset-md-3"><button type="button" class="btn btn-primary w-100" onclick="clearfilter()">Clear Filter</button></div>
</div>
<?php
    $logoMap=['delhivery'=>'deliverey.png','critical'=>'criticalog.png','bluedart'=>'Bluedart.png','xpressbees'=>'xpessbees.png','dtdc'=>'dtdc.png'];
foreach($quotes as $id=>$quote):
    $id=(int)$id;
    $mode=strtoupper(trim((string)$quote['service_mode']))==='AIR'?'AIR':'ROAD';
    $logos=[];
    foreach($quote['vendors'] as $vendor){
        foreach($logoMap as $keyword=>$file){
            if(stripos($vendor,$keyword)!==false){$logos[$file]=$vendor;break;}
        }
    }
    $estimated=date('d M, Y',strtotime('+'.(isset($quote['delivery_tat'])&&ctype_digit((string)$quote['delivery_tat'])?(int)$quote['delivery_tat']:$deliveryDays).' days'));
?>
<div class="card-body partner-card-wrap px-0">
    <div class="courier fshow rates_shipment <?= esc($mode,'attr') ?> service-<?= $id ?>" id="courier<?= $id ?>" <?= !empty($quote['bookable'])?'onclick="courier('.$id.')"':'aria-disabled="true"' ?>>
        <div class="service-card service-item" data-mode="<?= esc($mode,'attr') ?>" data-partner="<?= esc($quote['panel'],'attr') ?>">
            <div hidden>
                <?php foreach(['total','cweight','freight','gst','fsc','cod','handling','rate','rov','fm','abc','green','docket','oda','service_id','rate_modifier_charges'] as $field): ?>
                    <span id="<?= $field.$id ?>"><?= esc($quote[$field]??'') ?></span>
                <?php endforeach; ?>
                <span id="slab<?= $id ?>">B2B</span><span id="zone<?= $id ?>"></span><span id="smode<?= $id ?>"><?= esc($mode) ?></span><span id="rto<?= $id ?>"></span><span id="amount<?= $id ?>"><?= esc($quote['cod']??0) ?></span>
            </div>
            <div class="row align-items-center g-3">
                <input type="radio" name="panel" id="panel<?= $id ?>" value="<?= $id ?>" <?= empty($quote['bookable'])?'disabled':'' ?>>
                <div class="col-md-3 text-center">
                    <h6 class="fw-bold mb-1"><span id="with<?= $id ?>"><?= esc(ucwords(strtolower($quote['panel']))) ?></span> <i class="fa <?= $mode==='AIR'?'fa-plane':'fa-truck' ?>"></i></h6>
                    <h6 class="fw-bold">B2B</h6>
                    <div class="assigned-vendor-logo">
                        <?php foreach($logos as $file=>$vendor): ?><img src="<?= base_url('assets/images/partner_logo/'.$file) ?>" alt="<?= esc($vendor,'attr') ?>" title="<?= esc($vendor,'attr') ?>"><?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="overview_head_additional">
                        <div class="row g-3">
                            <div class="col-md-6"><strong>Overheads</strong>
                                <p>Freight <span>&#8377; <?= number_format($quote['freight'],2) ?></span></p>
                                <p>Fuel <span>&#8377; <?= number_format($quote['fsc'],2) ?></span></p>
                                <p>Gst <span>&#8377; <?= number_format($quote['gst'],2) ?></span></p>
                            </div>
                            <div class="col-md-6"><h5 class="mb-3">Additional</h5>
                                <?php foreach($quote['charges'] as $name=>$amount): ?><p><?= esc($name) ?> <span>&#8377; <?= number_format($amount,2) ?></span></p><?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="money_overview">
                        <p><i class="fa-solid fa-indian-rupee-sign"></i><span><?= number_format($quote['total'],2) ?></span></p>
                        <p>Min Charge: &#8377; <?= number_format($quote['min_charge'],2) ?> + GST</p>
                        <p>Zone: <i class="fa-solid fa-location-dot"></i> <?= esc($quote['origin_zone']) ?> <i class="fa fa-arrow-right mx-1"></i> <?= esc($quote['destination_zone']) ?></p>
                    </div>
                    <?php if(empty($quote['bookable'])): ?><p class="text-danger mt-2 mb-0"><?= esc($quote['availability_message']??'Purchase rate unavailable. Booking unavailable.') ?></p><?php endif; ?>
                </div>
            </div>
            <hr>
            <div class="bottom_tracking d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex flex-wrap gap-4">
                    <span>Real Time Tracking</span><span>Call Before Delivery : Available</span><span>POD: Instant</span>
                </div>
                <div class="d-flex flex-wrap gap-2"><span>Estimated Delivery : <span style="color:#7016d0"><?= esc($estimated) ?></span></span><span>|</span><span>Pickup : <span style="color:green"><?= esc($pickupDay) ?></span></span></div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php if(!$quotes): ?><div class="alert alert-danger">Destination pincode is not serviceable.</div><?php endif; ?>
<div class="col-lg-12 fix-bottom row m-0">
    <input type="hidden" id="coupan" name="coupan">
    <div class="col-lg-12">
        <input type="button" id="with" class="btn btn-success btn-green-gradient mt-1" onclick="partner()" value="Ship With" <?= !$quotes?'disabled':'' ?>>
        <span id="error_ship" class="text-danger ms-2"></span>
    </div>
</div>
