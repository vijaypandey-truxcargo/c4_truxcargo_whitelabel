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
                <label>Import Bluedart Surface</label>

                <div class="col-md-12">
                    <?= form_open_multipart('admin/pincode/import_bluedart_surface'); ?><?= csrf_field() ?>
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
                    <table class="table table-bordered pull-right">
                        <thead>
                            <tr>
                                <th>PINCODE</th> <th>AREA</th> <th>AREADESC</th><th>BRANCH</th>
                                <th>STATE</th> <th>STATE_CODE</th> <th>PURCHASE_ZONE</th> <th>SFC_SERVICE</th>
                                <th>SFC_SERV_LOC_INB</th> <th>SFC_SERV_LOC_OUTB</th> <th>SFC_TAT</th><th>EDL_SFC</th><th>SFC_EDL_DIST</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>700000</td><td>CCU</td> <td>KOLKATA</td><td>CCU</td>  <td>WEST BENGAL</td>
                               <td>WB</td><td>E2</td><td>Both</td><td>ERO</td><td>PST</td><td>168</td><td>True</td><td>10</td>
                            </tr>
                            <tr>
                                <td>700004</td><td>CCU</td> <td>KOLKATA</td> <td>CCU</td><td>WEST BENGAL</td>
                               <td>WB</td><td>E2</td><td>Both</td><td>ERO</td><td>PST</td><td>168</td><td>False</td><td>0</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Search -->
            <div class="bs-example4" data-example-id="contextual-table">
                <div class="clearfix"></div>

                <?= form_open('admin/pincode/bluedart_surface',['method'=>'get']); ?>
                    <div class="col-lg-4">
                        <input type='text' name='pincode' placeholder='Search By Pincode'
                               class='form-control' required="required">
                    </div>
                    <div class="col-lg-4">
                        <input type='submit' name='submit' value='Search' class="btn btn-danger">
                        <a href="<?= site_url('admin/pincode/bluedart_surface'); ?>" class="btn btn-default">Reset</a>
                    </div>
                <?= form_close(); ?>

                <!-- Table -->
               <table class="table" id="pincode_table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pincode</th>
                            <th>Area</th>
                            <th>Area Desc</th>
                            <th>Branch</th>
                            <th>State</th>
                            <th>State Code</th>
                            <th>Purchase Zone</th>
                            <th>EDL SFC</th>
                            <th>SFC EDL DIST</th>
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
                                <td><?= $row->state_code; ?></td>
                                <td><?= $row->purchase_zone; ?></td>
                                <td><?= $row->eld_sfc == 1 ? 'True' : 'False'; ?></td>
                                <td><?= $row->sfc_eld_dist; ?></td>
                                <td style="width:80px; text-align:center;">
                                    <?php
                                    //if(in_array("Delete Bluedart Surface", $GLOBALS['permission'])) {
                                        echo form_open('admin/pincode/delete_bluedart_surface',['onsubmit'=>'return validate(this);']); echo csrf_field();
                                        echo form_hidden('id',$row->id);
                                        echo form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger']);
                                        echo form_close();
                                    // }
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
        window.location.href = "<?= site_url('admin/export/export_bluedart_surface'); ?>";
    });

</script>
