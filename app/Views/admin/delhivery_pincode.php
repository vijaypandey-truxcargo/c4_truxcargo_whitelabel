<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');
}
</script>

<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <div style="margin-bottom:15px; width:100%; display:flex; justify-content:space-between; align-items:center;">
                <h3 class="pull-left"><?= $page_title; ?></h3>
                <div style="display:flex; align-items:center; gap:10px;">
                    <button id="exportBtn" type="button" class="btn btn-success">Export All</button>
                </div>
            </div>

            <div class="clearfix"></div>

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

            <!-- IMPORT FORM -->
            <div class="col-md-12" id="importFrm1" style="margin:20px 0 40px">
                <label>Import Delhivery Pincode</label>

                <div class="col-md-12">
                    <?= form_open_multipart('admin/pincode/import_delhivery_pincode'); ?><?= csrf_field() ?>
                        <div class="col-lg-4">
                            <input type="file" name="file" />
                        </div>
                        <div class="col-lg-8">
                            <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT">
                        </div>
                    <?= form_close(); ?>
                </div>

                <div class="clearfix"></div><div class="clearfix"></div>

                <!-- SAMPLE FORMAT -->
                <div class="form-group">
                    <label class="control-label">Sample Format</label>

                    <table class="table table-bordered pull-right">
                        <thead>
                            <tr>
                                <th>PINCODE</th>
                                <th>ORIGIN</th>
                                <th>DELIVERY</th>
                                <th>CITY</th>
                                <th>CODE</th>
                                <th>STATE</th>
                                <th>GREEN</th>
                                <th>ZONE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>306106</td><td>FALSE</td><td>FALSE</td><td>Pali</td><td>8</td><td>RAJASTHAN</td><td>FALSE</td><td>N3</td></tr>
                            <tr><td>783337</td><td>FALSE</td><td>FALSE</td><td>Kokrajhar</td><td>18</td><td>ASSAM</td><td>FALSE</td><td>NE2</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- SEARCH FORM -->
            <div class="bs-example4" data-example-id="contextual-table" >
                <div class="clearfix"></div>

                <?= form_open('admin/pincode/delhivery_pincode',['method'=>'get']); ?>
                    <div class="col-lg-4">
                        <input type='text' name='pincode' placeholder='Search By Pincode'
                               class='form-control' required="required">
                    </div>
                    <div class="col-lg-4">
                        <input type='submit' name='submit' value='Search' class="btn btn-danger">
                        <a href="<?= site_url('admin/pincode/delhivery_pincode'); ?>" class="btn btn-default">Reset</a> 
                    </div>
                <?= form_close(); ?>

                <!-- MAIN TABLE -->
                <table class="table" id="pincode_table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pincode</th>
                            <th>Origin</th>
                            <th>Delivery</th>
                            <th>City</th>
                            <th>Code</th>
                            <th>State</th>
                            <th>Green</th>
                            <th>Zone</th>
                            <th style="width:80px;">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                            if(empty($count)){ $count =0; }
                            foreach ($code as $key): $count++;
                        ?>
                        <tr class="active">
                            <td><?= $count; ?></td>
                            <td><?= esc($key->pincode); ?></td>
                            <td><?= esc($key->origin); ?></td>
                            <td><?= esc($key->delivery); ?></td>
                            <td><?= esc($key->city); ?></td>
                            <td><?= esc($key->code); ?></td>
                            <td><?= esc($key->state); ?></td>
                            <td><?= esc($key->green); ?></td>
                            <td><?= esc($key->zone); ?></td>

                            <td style="width:80px; text-align:center;">
                                <?php if(in_array("Add Pincode", $GLOBALS['permission'])): ?>
                                    <?= form_open('admin/pincode/delete_delhivery_pincode',['onsubmit'=>'return validate(this);']) ?><?= csrf_field() ?>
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
        window.location.href = "<?= site_url('admin/export/export_delhivery_pincode'); ?>";
    });
</script>
