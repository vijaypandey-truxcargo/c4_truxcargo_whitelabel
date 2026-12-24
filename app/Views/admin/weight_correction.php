<script>
function validate(form) {
    return confirm('Do you really want to delete this record ?');
}
</script>

<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <div style="margin-bottom:15px; width:100%; display:flex; justify-content:space-between; align-items:center;">
                <h3 style="margin:0;">Weight Correction - Manifested Orders</h3>

                <div style="display:flex; align-items:center; gap:10px;">
                    <button id="exportSampleBtn" type="button" class="btn btn-success">
                        Download Sample
                    </button>

                    <?= form_open_multipart('admin/weight_correction/import', [
                        'style' => 'display:flex; align-items:center; gap:10px; margin:0;'
                    ]); ?>
                        <input type="file" name="file" accept=".csv,text/csv"
                               class="form-control" style="max-width:200px;" required>
                        <input type="submit" class="btn btn-success"
                               name="importSubmit" value="IMPORT">
                    <?= form_close(); ?>

                    <button id="exportBtn" type="button" class="btn btn-success">
                        Export Correction History
                    </button>
                </div>
            </div>
            <div class="clearfix"></div>

            <div class="row">
                <div class="col-lg-12">
                    <?php
                    $error = $this->session->flashdata('error');
                    $errorClass = $this->session->flashdata('error_class');
                    if ($error): ?>
                        <div class="alert alert-dismissible <?= html_escape($errorClass); ?>">
                            <strong><?= $error; ?></strong>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bs-example4" data-example-id="contextual-table">
                <?= form_open('admin/weight_correction', [
                    'method' => 'get',
                    'style' => 'display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:15px;'
                ]); ?>
                    <div style="flex:1 1 300px; max-width:500px;">
                        <p class="input-group" style="width:100%; margin:0;">
                            <input type="text" id="awb" name="awb" class="form-control"
                                   value="<?= html_escape($awb); ?>" placeholder="Search by AWB / LR No">
                        </p>
                    </div>
                    <div style="display:flex; align-items:center; gap:5px;">
                        <button type="submit" class="btn btn-primary">Apply</button>
                        <a href="<?= base_url('admin/weight_correction'); ?>" class="btn btn-default">Clear</a>
                    </div>
                <?= form_close(); ?>
                <div class="clearfix"></div>

                <div class="clearfix"></div>

                <table class="table table-responsive" id="example">
                        <thead>
                            <tr>
                                <th>Sr.No.</th>
                                <th>LR No</th>
                                <th>Total PKGS</th>
                                <th>Qty</th>
                                <th>Length (cm)</th>
                                <th>Width (cm)</th>
                                <th>Height (cm)</th>
                                <th>ORIPIN</th>
                                <th>TOPIN</th> 
                                <th>INV VAL</th> 
                                <th>Action</th>
                            </tr>  
                        </thead>
                        <tbody>
                            <?php if (!empty($rows)): ?>
                                <?php $srNo = (int) $this->uri->segment(4); ?>
                                <?php foreach ($rows as $row): $srNo++; ?>
                                    <tr class="active">
                                        <td><?= $srNo; ?></td>
                                        <td><?= html_escape($row->lr_no); ?></td>
                                        <td><?= (int) $row->total_pkgs; ?></td>
                                        <td><?= html_escape($row->qty); ?></td>
                                        <td><?= html_escape(trim((string) $row->ndiml) !== '' ? $row->ndiml : 'Not available'); ?></td>
                                        <td><?= html_escape(trim((string) $row->ndimb) !== '' ? $row->ndimb : 'Not available'); ?></td>
                                        <td><?= html_escape(trim((string) $row->ndimh) !== '' ? $row->ndimh : 'Not available'); ?></td>
                                        <td><?= html_escape(trim((string) $row->oripin) !== '' ? $row->oripin : 'Not available'); ?></td>
                                        <td><?= html_escape($row->topin ?? ''); ?></td>
                                        <td><?= $row->inv_val !== NULL
                                            ? number_format(array_sum(array_map('floatval', explode(',', (string) $row->inv_val))), 2, '.', '')
                                            : ''; ?></td>
                                        <td><?= anchor('admin/weight_correction/edit/' . (int) $row->id, 'Edit', ['class' => 'btn btn-primary btn-sm']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="11" class="text-center">No order found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                </table>
                <p class="pagination"><?= $links; ?></p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('exportSampleBtn').addEventListener('click', function() {
    window.location.href = "<?= base_url('admin/weight_correction/export_sample'); ?>";
});

document.getElementById('exportBtn').addEventListener('click', function() {
    window.location.href = "<?= base_url('admin/weight_correction/export_all'); ?>";
});
</script>
