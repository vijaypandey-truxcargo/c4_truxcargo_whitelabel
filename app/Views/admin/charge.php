<script>
function validate(form) {
    return confirm('Do you really want to delete this record ?');
}
</script>

<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">

        <div style="margin-bottom:15px; width:100%; display:flex; justify-content:space-between; align-items:center;">

            <!-- LEFT: TITLE -->
            <h3 style="margin:0;">All Charge List</h3>

            <!-- RIGHT SIDE BUTTONS -->
            <div style="display:flex; align-items:center; gap:10px;">

                <?php if (array_intersect(["Add Charge", "Add Access Control"], $GLOBALS['permission'])): ?>
                    <?= anchor('admin/charge/add', 'New Charge', [
                        'class' => 'btn btn-danger'
                    ]); ?>
                <?php endif; ?>
                <?php if (array_intersect(["Import Charge", "Add Access Control"], $GLOBALS['permission'])): ?>
                <button id="exportSampleBtn" type="button" class="btn btn-success">
                        Download Sample
                    </button>
                <?= form_open_multipart('admin/charge/import', [
                    'style' => 'display:flex; align-items:center; gap:10px; margin:0;'
                ]); ?><?= csrf_field() ?>

                    <input type="file" name="file" class="form-control" style="max-width:200px;">

                    <input type="submit" class="btn btn-success" name="importSubmit" value="IMPORT">

                <?= form_close(); ?>
                <?php endif ?>
                <?php if (array_intersect(["Export Charge", "Add Access Control"], $GLOBALS['permission'])): ?>
                    <button id="exportBtn" type="button" class="btn btn-success">Export All</button>
                <?php endif ?>

            </div>
        </div>
        <div class="clearfix"></div>
        <!-- ERROR MESSAGE -->
        <div class="row">
            <div class="col-lg-12">
                <?php
                $error = session()->getFlashdata('error');
                $error_class = session()->getFlashdata('error_class');
                if ($error): ?>
                    <div class="alert alert-dismissible <?= esc($error_class) ?>">
                        <strong><?= nl2br(esc(strip_tags(str_ireplace(['<br>', '<br/>', '<br />'], "\n", (string) $error)))) ?></strong>
                    </div>
                <?php endif; ?>
            </div>
        </div>

         <div class="bs-example4" data-example-id="contextual-table">

                <?= form_open('admin/charge/index'); ?><?= csrf_field() ?>
                <div class="row" style="margin-bottom:15px;">
                    <div class="col-md-4">
                       <input type="text" name="name" placeholder="name" class="form-control" value="<?= esc($selected_name ?? '', 'attr') ?>">

                    </div>

                     <div class="col-md-4">
                        <select class="form-control" name="status" id="status">
                            <option value="All">Status</option>
                            <option value="Active"   <?= ($selected_status == "Active") ? 'selected' : '' ?>>Active</option>
                            <option value="Inactive" <?= ($selected_status == "Inactive") ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <input type="submit" name="apply" value="Apply" class="btn btn-primary" style="width:100%;">
                    </div>
                </div>

                <?= form_close(); ?>

            <!-- TABLE -->
            <div class="bs-example4" data-example-id="contextual-table">
                <table class="table table-responsive" id="example">
                   <thead>
                        <tr>
                            <th>Sr.No.</th>
                            <th>Name</th>
                            <th>IS GST APPLICABLE</th>
                            <th>IS FSC APPLICABLE - SALES</th>
                            <th>IS FSC APPLICABLE - PURCHASE</th>
                            <th>IS APPLICABLE ON ORDER</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        if (empty($count)) { $count = 0; }
                            foreach ($code as $key): $count++; ?>
                            <tr class="active">
                                <td><?= $count; ?></td>
                                <td><?= esc($key->name) ?></td>
                                <td><?= $key->is_gst_applicable == 1 ? 'Yes' : 'No'; ?></td>
                                <td><?= $key->is_fsc_applicable_sales == 1 ? 'Yes' : 'No'; ?></td>
                                <td><?= $key->is_fsc_applicable_purchase == 1 ? 'Yes' : 'No'; ?></td>
                                <td><?= $key->apply_on_order_creation == 1 ? 'Yes' : 'No'; ?></td>
                                <td>
                                    <span class="<?= $key->status == 1 ? 'text-success' : 'text-danger'; ?>">
                                        <?= $key->status == 1 ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td><?= esc($key->created_at) ?></td>

                                <td width="18%">
                                    <?php if (array_intersect(["Edit Charge", "Add Access Control"], $GLOBALS['permission'])): ?>

                                        <?= anchor("admin/charge/edit_charge/{$key->id}", 'Edit', [
                                            'class' => 'btn btn-primary col-md-4'
                                        ]); ?>

                                    <?php endif; ?>
                                    <?php if (array_intersect(["Delete Charge", "Add Access Control"], $GLOBALS['permission'])): ?>
                                        <?= form_open('admin/charge/delete_charge', [
                                            'onsubmit' => 'return validate(this);'
                                        ]); ?><?= csrf_field() ?>
                                            <?= form_hidden('id', (string) $key->id); ?>
                                            <?= form_submit([
                                                'name' => 'submit',
                                                'value' => 'Delete',
                                                'class' => 'btn btn-danger col-md-offset-1 col-md-5'
                                            ]); ?>
                                        <?= form_close(); ?>

                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>

                <?= $links; ?>

            </div>

        </div>
    </div>
</div>


<script>
document.getElementById('exportSampleBtn')?.addEventListener('click', function() {
    window.location.href = "<?= site_url('admin/charge/export_sample_charge'); ?>";
});

document.getElementById('exportBtn')?.addEventListener('click', function() {
    window.location.href = "<?= site_url('admin/charge/export_all'); ?>";
});
</script>
