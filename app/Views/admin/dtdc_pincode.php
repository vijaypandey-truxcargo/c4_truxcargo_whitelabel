<style>
    .dtdc-pincodes .dtdc-heading { display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; }
    .dtdc-pincodes .dtdc-heading h3 { margin:0; }
    .dtdc-pincodes .dtdc-editor { margin-bottom:15px; }
    .dtdc-pincodes .dtdc-editor summary { cursor:pointer; color:#337ab7; font-weight:600; margin-bottom:10px; }
    .dtdc-pincodes .dtdc-editor .form-group { margin-bottom:10px; }
    .dtdc-pincodes .dtdc-panel { background:#fff; padding:18px 12px; }
    .dtdc-pincodes .dtdc-import { margin:0 0 40px; }
    .dtdc-pincodes .dtdc-import-controls { margin:0 0 10px; }
    .dtdc-pincodes .dtdc-import-controls input[type=file] { max-width:100%; }
    .dtdc-pincodes .table { margin-bottom:10px; }
    .dtdc-pincodes .dtdc-search { margin-bottom:15px; }
    .dtdc-pincodes .dtdc-list { padding:0; border:0; margin:0; }
    .dtdc-pincodes .dtdc-sample-link { font-weight:normal; margin-left:12px; }
    .dtdc-pincodes .pagination { margin:10px 0 0; }
</style>
<div id="page-wrapper" class="dtdc-pincodes">
    <div class="col-md-12 graphs"><div class="xs">
        <div class="dtdc-heading">
            <h3>DTDC Pincodes</h3>
            <a class="btn btn-success" href="<?= base_url('admin/DtdcPincode/export'); ?>">Export All</a>
        </div>
        <?php if ($message = $this->session->flashdata('error')): ?>
            <div class="alert <?= html_escape($this->session->flashdata('error_class')); ?>" role="alert"><?= html_escape($message); ?></div>
        <?php endif; ?>
        <div class="dtdc-panel">
        <?php if ($can_write): ?>
            <details class="dtdc-editor" <?= $edit ? 'open' : ''; ?> style="<?= $edit ? '' : 'display:none;'; ?>" id="dtdc-editor">
                <summary><?= $edit ? 'Edit' : '+ Add'; ?> DTDC Pincode</summary>
                <?= form_open('admin/DtdcPincode/save'); ?>
                    <input type="hidden" name="id" value="<?= $edit ? (int)$edit->id : 0; ?>">
                    <div class="row">
                        <?php foreach (['origin_city'=>'Origin City', 'pincode'=>'Dest. Pincode', 'city'=>'Dest. City', 'state'=>'Dest. State', 'zone'=>'Zone'] as $field=>$label): ?>
                            <div class="col-md-2 form-group">
                                <label for="dtdc-<?= $field; ?>"><?= $label; ?></label>
                                <input id="dtdc-<?= $field; ?>" class="form-control" name="<?= $field; ?>" value="<?= html_escape($edit ? $edit->$field : ''); ?>" required maxlength="<?= $field === 'pincode' ? 6 : 100; ?>" <?= $field === 'pincode' ? 'pattern="[0-9]{6}" inputmode="numeric"' : ''; ?>>
                            </div>
                        <?php endforeach; ?>
                        <div class="col-md-2 form-group" style="padding-top:25px"><button class="btn btn-primary" type="submit">Save</button>
                            <?php if ($edit): ?><a href="<?= base_url('admin/DtdcPincode'); ?>" class="btn btn-default">Cancel</a><?php endif; ?>
                        </div>
                    </div>
                <?= form_close(); ?>
            </details>
            <div class="dtdc-import">
                <label>Import DTDC Pincodes</label>
                <?= form_open_multipart('admin/DtdcPincode/import', ['class'=>'dtdc-import-controls']); ?>
                    <div class="row">
                        <div class="col-lg-4"><input type="file" name="file" accept=".csv" required aria-label="DTDC pincode CSV"></div>
                        <div class="col-lg-8"><button type="submit" class="btn btn-primary">IMPORT</button></div>
                    </div>
                <?= form_close(); ?>
                <label>Sample Format (DTDC Pincode)</label><a class="dtdc-sample-link" href="<?= base_url('admin/DtdcPincode/export/sample'); ?>">Download Sample CSV</a>
                <div class="table-responsive"><table class="table table-bordered">
                    <thead><tr><th>ORIGIN CITY</th><th>DEST. PINCODE</th><th>DEST. CITY</th><th>DEST. STATE</th><th>ZONE</th></tr></thead>
                    <tbody><tr><td>DELHI</td><td>110001</td><td>DELHI</td><td>DELHI</td><td>WITHIN CITY</td></tr><tr><td>DELHI</td><td>110002</td><td>DELHI</td><td>DELHI</td><td>WITHIN CITY</td></tr></tbody>
                </table></div>
            </div>
        <?php endif; ?>
        <div class="bs-example4 dtdc-list">
            <form method="get" action="<?= base_url('admin/DtdcPincode'); ?>" class="dtdc-search">
                <div class="row">
                    <div class="col-lg-4"><input class="form-control" name="pincode" value="<?= html_escape($search); ?>" placeholder="Search DTDC Pincode" aria-label="Search destination pincode"></div>
                    <div class="col-lg-4">
                        <button type="submit" class="btn btn-danger">Search</button>
                        <a href="<?= base_url('admin/DtdcPincode'); ?>" class="btn btn-default">Reset</a>
                        <?php if ($can_write): ?><button type="button" class="btn btn-default" onclick="var editor=document.getElementById('dtdc-editor');editor.style.display='';editor.open=true;editor.scrollIntoView({block:'center'});">Add</button><?php endif; ?>
                    </div>
                </div>
            </form>
            <div class="table-responsive"><table class="table" id="example">
                <thead><tr><th>#</th><th>Origin City</th><th>Dest. Pincode</th><th>Dest. City</th><th>Dest. State</th><th>Zone</th><?php if ($can_write): ?><th>Action</th><?php endif; ?></tr></thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr class="active"><td><?= ++$count; ?></td>
                            <?php foreach (['origin_city','pincode','city','state','zone'] as $field): ?><td><?= html_escape($row->$field); ?></td><?php endforeach; ?>
                            <?php if ($can_write): ?><td style="white-space:nowrap">
                                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/DtdcPincode').'?edit='.(int)$row->id; ?>">Edit</a>
                                <?= form_open('admin/DtdcPincode/delete', ['style'=>'display:inline', 'onsubmit'=>"return confirm('Delete this DTDC pincode record?');"]); ?>
                                    <input type="hidden" name="id" value="<?= (int)$row->id; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                <?= form_close(); ?>
                            </td><?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table></div>
            <div class="pagination"><?= $links; ?></div>
        </div>
        </div>
    </div></div>
</div>
