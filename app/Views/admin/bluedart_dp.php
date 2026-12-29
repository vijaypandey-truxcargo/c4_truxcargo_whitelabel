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

            <!-- IMPORT SECTION -->
            <div class="col-md-12" id="importFrm1" style="margin:20px 0 40px">
                <label>Import Bluedart DP</label>

                <div class="col-md-12">
                    <?= form_open_multipart('admin/pincode/import_bluedart_dp'); ?><?= csrf_field() ?>
                        <div class="col-lg-4">
                            <input type="file" name="file" />
                        </div>
                        <div class="col-lg-8">
                            <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT">
                        </div>
                    <?= form_close(); ?>
                </div>

                <div class="clearfix"></div><div class="clearfix"></div>

                <!-- SAMPLE FORMAT TABLE -->
                <div class="form-group">
                    <label class="control-label">Sample Format</label>

                    <table class="table table-bordered pull-right">
                        <thead>
                            <tr>
                                <th>PINCODE</th>
                                <th>AREA</th>
                                <th>AREA DESCRIPTION</th>
                                <th>LOCATION</th>
                                <th>LOC DESCRIPTION</th>
                                <th>BRANCH</th>
                                <th>STATE</th>
                                <th>STATE CODE</th>
                                <th>PURCHASE ZONE</th>
                                <th>EDL_DP</th>
                                <th>DP SERVICE</th>
                                <th>CODE</th>
                                <th>CODE1</th>
                                <th>TAT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>111123</td> <td>DEL</td> <td>NEW DELHI</td> <td>DRC</td>
                                <td>DELHI CANTT DELIVERY AGENT</td> <td>SJE</td>
                                <td>DELHI</td> <td>DH</td> <td>A</td>
                                <td>No</td> <td>Both</td> <td>DRC</td> <td>DRC</td> <td>24</td>
                            </tr>
                            <tr>
                                <td>121000</td> <td>FAR</td> <td>FARIDABAD</td> <td>FAO</td>
                                <td>FAR SERVICE CENTRE</td> <td>OKH</td>
                                <td>HARYANA</td> <td>HN</td> <td>A</td>
                                <td>No</td> <td>Both</td> <td>FAO</td> <td>FAO</td> <td>24</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- SEARCH + TABLE -->
            <div class="bs-example4" data-example-id="contextual-table">
                <div class="clearfix"></div>

                <?= form_open('admin/pincode/bluedart_dp',['method'=>'get']); ?>
                    <div class="col-lg-4">
                        <input type="text" name="pincode" value="<?= esc($search ?? ''); ?>" placeholder="Search by Pincode" class="form-control" required>
                    </div>
                    <div class="col-lg-4">
                        <input type="submit" name="submit" value="Search" class="btn btn-danger">
                        <a href="<?= site_url('admin/pincode/bluedart_dp'); ?>" class="btn btn-default">Reset</a>
                    </div>
                <?= form_close(); ?>

                <table class="table" id="pincode_table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pincode</th>
                            <th>Area</th>
                            <th>Area Description</th>
                            <th>Location</th>
                            <th>Branch</th>
                            <th>State</th>
                            <th>Purchase Zone</th>
                            <th style="width:80px;">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        if (empty($count)) { $count = 0; }
                        foreach ($code as $row):
                            $count++;
                        ?>
                        <tr class="active">
                            <td><?= $count; ?></td>
                            <td><?= $row->pincode; ?></td>
                            <td><?= $row->area; ?></td>
                            <td><?= $row->area_desc; ?></td>
                            <td><?= $row->location; ?></td>
                            <td><?= $row->branch; ?></td>
                            <td><?= $row->state; ?></td>
                            <td><?= $row->purchase_zone; ?></td>

                            <td style="width:80px; text-align:center;">
                                <?php if (in_array("Add Pincode", $GLOBALS['permission'])): ?>
                                    <?= form_open('admin/pincode/delete_bluedart_dp', ['onsubmit' => 'return validate(this);']) ?><?= csrf_field() ?>
                                        <?= form_hidden('id', $row->id) ?>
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
        window.location.href = "<?= site_url('admin/export/export_bluedart_dp'); ?>";
    });
</script>
