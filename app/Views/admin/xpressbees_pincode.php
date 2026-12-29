<script>
function validate(form) {
    return confirm('Do you really want to delete this Xpressbees Pincode record ?');
}
</script>

<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <div style="margin-bottom:15px; width:100%; display:flex; justify-content:space-between; align-items:center;">
            <h3 class="pull-left"><?= $page_title;?></h3>

            <!-- RIGHT SIDE BUTTONS -->
            <div style="display:flex; align-items:center; gap:10px;">

                    <button id="exportBtn" type="button" class="btn btn-success">
                        Export All
                    </button>
                <?= form_close(); ?>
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
                    <div class="alert alert-dismissible <?= $error_class; ?>">
                        <strong><?= $error; ?></strong>
                    </div>
                <?php endif; ?>
            </div>
        </div>

            <div class="col-md-12" id="importFrm1" style="margin:20px 0 40px">
                <label>Import Xpressbees Pincode</label>

                <div class="col-md-12">
                    <?= form_open_multipart('admin/pincode/import_xpressbees_pincode'); ?><?= csrf_field() ?>
                        <div class="col-lg-4">
                            <input type="file" name="file" />
                        </div>
                        <div class="col-lg-8">
                            <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT">
                        </div>
                    <?= form_close(); ?>
                </div>

                <div class="clearfix"></div><div class="clearfix"></div>

                <div class="form-group">
                    <label class="control-label">Sample Format (Xpressbees Pincode)</label>
                    <table class="table table-bordered pull-right">
                        <thead>
                            <tr>
                            <th>PINCODE</th> <th>STATE</th> <th>ODA</th> <th>SALE_ZONE</th><th>ODA_KM</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>110001</td> <td>DELHI</td> <td>ODA</td> <td>N1</td> <td></td>
                            </tr>
                            <tr>
                              <td>111115</td> <td>HARYANA</td> <td>REGULAR</td> <td>N2</td><td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Search -->
            <div class="bs-example4" data-example-id="contextual-table">
                <div class="clearfix"></div>

                <?= form_open('admin/pincode/xpressbees_pincode',['method'=>'get']); ?>
                    <div class="col-lg-4">
                        <input type="text" name="pincode" value="<?= esc($search ?? ''); ?>" placeholder="Search Xpressbees Pincode" class="form-control" required="required">
                    </div>
                    <div class="col-lg-4">
                        <input type="submit" name="submit" value="Search" class="btn btn-danger">
                        <a href="<?= site_url('admin/pincode/xpressbees_pincode'); ?>" class="btn btn-default">Reset</a> 
                    </div>
                <?= form_close(); ?>

                <!-- List -->
                <table class="table" id="pincode_table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pincode</th>
                            <th>State</th>
                            <th>ODA</th>
                            <th>SALE ZONE</th>
                            <th style="width:80px;">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                            if(empty($count)){ $count = 0; }
                            foreach ($code as $key): $count++;
                           
                        ?>
                    
                        <tr class="active">
                            <td><?= $count; ?></td>
                            <td><?= esc($key->pincode); ?></td>
                            <td><?= esc($key->state); ?></td>
                            <td><?= in_array(strtoupper((string)$key->oda), ['1','Y','YES','ODA'], true) ? 'Yes' : 'No' ?></td>
                            <td><?= esc($key->sale_zone); ?></td>
                            <td style="width:80px; text-align:center;">
                                <?php if(in_array("Add Pincode", $GLOBALS['permission'])): ?>
                                    <?= form_open('admin/pincode/delete_xpressbees_pincode',['onsubmit'=>'return validate(this);']) ?><?= csrf_field() ?>
                                        <?= form_hidden('id',$key->id) ?>
                                        <?= form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger']) ?>
                                    <?= form_close() ?>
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
    document.getElementById('exportBtn').addEventListener('click', function() {
        window.location.href = "<?= site_url('admin/export/export_xpressbees_pincode'); ?>";
    });
</script>
