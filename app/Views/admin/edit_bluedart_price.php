<div class="master-page clearfix"><div class="col-md-12 graphs"><div class="xs">
    <h3>Edit Blue Dart Price</h3>
    <div class="well1 white">
        <p>Vendor account <strong><?= esc($vendor->name ?? ($row->vendor_id ?? 'NULL')) ?></strong>
            &middot; Mode <strong><?= esc($row->mode ?? $row->panel) ?></strong>
            &middot; User ID <strong><?= esc($row->login_id ?: 'All') ?></strong>
            <!-- &middot; Origin zone <strong><?= esc($row->zone) ?></strong></p> -->
        <?php if ($error): ?><p class="alert alert-danger"><?= esc($error) ?></p><?php endif; ?>
        <?= form_open('admin/price/bluedart_edit/'.(int)$row->id) ?><?= csrf_field() ?>
         <div class="clearfix"></div> <div class="clearfix"></div>  
        <fieldset>
            <!-- <legend>Destination zone rates</legend> -->
            <div class="row">
            <?php foreach ($values as $zone=>$value): ?>
            <div class="col-sm-3 form-group">
                <label for="rate-<?= $zone ?>"><?= $zone ?></label>
                <input class="form-control" type="number" id="rate-<?= $zone ?>" name="<?= $zone ?>" min="0" max="99999999.99" step="0.01" required value="<?= esc($value) ?>">
            </div>
            <?php endforeach; ?>
        </div></fieldset>
        <button class="btn btn-success" type="submit">Save rates</button>
        <?= anchor('admin/price/bluedart','Cancel',['class'=>'btn btn-default']) ?>
        <?= form_close() ?>
    </div>
</div></div></div>
