<script>
function validate(form) {
    return confirm('Do you really want to delete this record ?');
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

            <!-- Import Form -->
            <div class="col-md-12" id="importFrm1" style="margin:20px 0 40px">
                <label>Import Bluedart AIR</label>

                <div class="col-md-12">
                    <?= form_open_multipart('admin/pincode/import_bluedart_air'); ?><?= csrf_field() ?>
                        <div class="col-lg-4">
                            <input type="file" name="file" />
                        </div>
                        <div class="col-lg-8">
                            <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT">
                        </div>
                    <?= form_close(); ?>
                </div>

                <div class="clearfix"></div><div class="clearfix"></div>

                <!-- Sample Sheet -->
                <div class="form-group">
                    <label class="control-label">Sample Format</label>
                    <div style="width:100%; overflow-x:auto; border:1px solid #ddd; padding:5px;">
                        <table class="table table-bordered" style="min-width:1800px;">
                            <thead>
                                <tr>
                                   <th>CPINCODE</th> <th>CAREA</th> <th>CAREADESC</th> <th>CBRANCH</th> <th>CSTATE</th>
                                   <th>CSTATECD</th> <th>PURCHASE ZONE</th> <th>CAPESERV</th> <th>APEX_SERV_LOC_INB</th>
                                   <th>APEX_SERV_LOC_OUTB</th> <th>CTCLSERV</th> <th>CAPTDD12</th> <th>APEX TAT</th> <th>EDL_APEX</th>
                                   <th>EDL_APEX_DIST</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>700000</td><td>CCU</td><td>KOLKATA</td><td>ERO</td>
                                    <td>EAST REGIONAL OFFICE</td><td>CCU</td><td>E2</td>
                                    <td>E2</td><td>BOM</td><td>AVN</td><td>ERO</td>
                                    <td>PST</td><td>168</td><td>No</td><td>0</td>
                                </tr>
                                <tr>
                                    <td>700004</td><td>CCU</td><td>KOLKATA</td><td>BTR</td>
                                    <td>B T ROAD SERVICE CENTRE</td><td>CCU</td><td>E2</td>
                                    <td>E2</td><td>DEL</td><td>SGZ</td><td>ERO</td>
                                    <td>PST</td><td>168</td><td>YES</td><td>10</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- Search -->
           <div class="bs-example4" data-example-id="contextual-table">
                <div class="clearfix"></div>

                <?= form_open('admin/pincode/bluedart_air',['method'=>'get']); ?>
                    <div class="col-lg-4">
                        <input type='text' name='pincode' placeholder='Search By Pincode'
                               class='form-control' required="required">
                    </div>
                    <div class="col-lg-4">
                        <input type='submit' name='submit' value='Search' class="btn btn-danger">
                        <a href="<?= site_url('admin/pincode/bluedart_air'); ?>" class="btn btn-default">Reset</a> 
                    </div>
                <?= form_close(); ?>

                <!-- Table -->
                <table class="table" id="pincode_table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>CPINCODE</th>
                            <th>CAREA</th>
                            <th>CAREADESC</th>
                            <th>CBRANCH</th>
                            <th>CSTATE</th>
                            <th>PURCHASE ZONE</th>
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
                                <td><?= $row->branch; ?></td>
                                <td><?= $row->state; ?></td>
                                <td><?= $row->purchase_zone; ?></td>
                                <td style="width:80px; text-align:center;">
                                    <?php
                                        echo form_open('admin/pincode/delete_bluedart_air',['onsubmit'=>'return validate(this);']); echo csrf_field();
                                        echo form_hidden('id',$row->id);
                                        echo form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger']);
                                        echo form_close();
                                    ?>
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
        window.location.href = "<?= site_url('admin/export/export_bluedart_air'); ?>";
    });

</script>
