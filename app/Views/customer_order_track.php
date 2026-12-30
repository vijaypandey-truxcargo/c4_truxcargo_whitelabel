<div class="content-inner container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4"><h3>Order Track</h3><a href="<?= site_url('all') ?>" class="btn btn-primary rounded-pill">Back to All Orders</a></div>
    <div class="card mb-3"><div class="card-body">
        <div class="row g-3">
            <div class="col-md-3"><strong>LR/AWB No.</strong><div><?= esc($type==='b2c'?$order->waybill:$order->lrnum) ?></div></div>
            <div class="col-md-3"><strong>Order ID</strong><div><?= esc($order->order_id) ?></div></div>
            <div class="col-md-3"><strong>Status</strong><div><?= esc($type==='b2c'?$order->status:$order->awb_status) ?></div></div>
            <div class="col-md-3"><strong>Manifested Date</strong><div><?= esc($order->date) ?></div></div>
            <div class="col-md-6"><strong>Pickup Address</strong><div><?= esc(($pickup->nickname??'').' '.($pickup->address??'').' '.($pickup->city??'').' '.($pickup->pincode??'')) ?></div></div>
            <div class="col-md-6"><strong>Destination Address</strong><div><?= esc(($address->name??'').' '.($address->address??'').' '.($address->city??'').' '.($address->pincode??$address->pin??'')) ?></div></div>
        </div>
    </div></div>
    <div class="card"><div class="card-body"><h5>Latest Scan Details</h5><table class="table"><thead><tr><th>Date</th><th>Location</th><th>Remarks</th></tr></thead><tbody><tr><td><?= esc($order->statusDate??'') ?></td><td><?= esc($order->statusLocation??'') ?></td><td><?= esc($order->remark??'') ?></td></tr></tbody></table></div></div>
</div>
