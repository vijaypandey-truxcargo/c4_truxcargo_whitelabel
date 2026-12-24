<div id="page-wrapper"><div class="col-md-12 graphs"><div class="xs">
    <h3>Edit Blue Dart Price</h3>
    <div class="well1 white">
        <p>Vendor account <strong><?= html_escape($vendor->name ?? ($row->vendor_id ?? 'NULL')) ?></strong>
            &middot; Mode <strong><?= html_escape($row->mode ?? $row->panel) ?></strong>
            &middot; User ID <strong><?= html_escape($row->login_id ?: 'All') ?></strong>
            <!-- &middot; Origin zone <strong><?= html_escape($row->zone) ?></strong></p> -->
        <?php if ($error): ?><p class="alert alert-danger"><?= html_escape($error) ?></p><?php endif; ?>
        <?= form_open('admin/price/bluedart_edit/'.(int)$row->id) ?>
         <div class="clearfix"></div> <div class="clearfix"></div>  
        <fieldset>
            <!-- <legend>Destination zone rates</legend> -->
            <div class="row">
            <?php foreach ($values as $zone=>$value): ?>
            <div class="col-sm-3 form-group">
                <label for="rate-<?= $zone ?>"><?= $zone ?></label>
                <input class="form-control" type="number" id="rate-<?= $zone ?>" name="<?= $zone ?>" min="0" max="99999999.99" step="0.01" required value="<?= html_escape($value) ?>">
            </div>
            <?php endforeach; ?>
        </div></fieldset>
        <button class="btn btn-success" type="submit">Save rates</button>
        <?= anchor('admin/price/bluedart','Cancel',['class'=>'btn btn-default']) ?>
        <?= form_close() ?>
    </div>
</div></div></div>
