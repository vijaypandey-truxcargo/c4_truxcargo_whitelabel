<script>
    function validate(form) {
        return confirm('Do you really want to delete this record ?');   
    }
</script>

<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">

            <div style="margin-bottom:15px; width:100%; display:flex; justify-content:space-between; align-items:center;">

                <h3 style="margin:0;">Delhivery Price</h3>

                <div style="display:flex; align-items:center; gap:10px;">

                    <button id="exportSampleBtn" type="button" class="btn btn-success">
                        Download Sample
                    </button>

                    <?= form_open_multipart('admin/price/import_delhivery_price', ['style' => 'display:flex; align-items:center; gap:10px; margin:0;']); ?><?= csrf_field() ?>

                        <input type="file" name="file" class="form-control" style="max-width:200px;">
                        <input type="submit" class="btn btn-success" name="importSubmit" value="IMPORT">

                        <?= form_close(); ?>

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


            <div class="bs-example4" data-example-id="contextual-table">

                <?= form_open('admin/price/delhivery'); ?><?= csrf_field() ?>

                    <div class="row">

                        <div class="col-lg-4">
                            <p class="input-group">
                                <select class="form-control" name="login_id">

                                    <option value="All" <?php if(session()->get('purchase_price_customer')=='All'){echo 'selected';}?>> All Members
                                    </option>

                                    <?php foreach ($key as $member){ ?>

                                        <option value="<?= $member->id;?>" <?php if(session()->get('purchase_price_customer')==$member->id){echo 'selected';}?>>

                                            <?= $member->first.' '.$member->last.' ('.$member->username.')';?>

                                        </option>

                                        <?php } ?>

                                </select>
                            </p>
                        </div>

                        <div class="col-lg-3">
                            <p class="input-group">
                                <input type="submit" name="apply" value="Apply" class="btn btn-primary">
                            </p>
                        </div>

                    </div>

                    <?= form_close(); ?>

                        <br>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped" id="matrix_table">

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Panel</th>
                                        <th>UserID</th>
                                        <th>Zone</th>
                                        <th>N1</th>
                                        <th>N2</th>
                                        <th>E2</th>
                                        <th>NE2</th>
                                        <th>W1</th>
                                        <th>W2</th>
                                        <th>S1</th>
                                        <th>S2</th>
                                        <th>C2</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php 
                                        if(empty($count)){ $count =0; }

                                        foreach ($code as $row):  
                                        $count++; 
                                        ?>

                                        <tr>

                                            <td>
                                                <?= $count; ?>
                                            </td>
                                            <td>
                                                <?= $row->panel; ?>
                                            </td>

                                            <td>
                                                <?php 
                                                    if(!empty($row->login_id)){
                                                    echo $user($row->login_id);
                                                    }else{
                                                    echo 'All';
                                                    }
                                                    ?>
                                            </td>

                                            <td>
                                                <?= $row->zone; ?>
                                            </td>
                                            <td>
                                                <?= $row->N1; ?>
                                            </td>
                                            <td>
                                                <?= $row->N2; ?>
                                            </td>
                                            <td>
                                                <?= $row->E2; ?>
                                            </td>
                                            <td>
                                                <?= $row->NE2; ?>
                                            </td>
                                            <td>
                                                <?= $row->W1; ?>
                                            </td>
                                            <td>
                                                <?= $row->W2; ?>
                                            </td>
                                            <td>
                                                <?= $row->S1; ?>
                                            </td>
                                            <td>
                                                <?= $row->S2; ?>
                                            </td>
                                            <td>
                                                <?= $row->C2; ?>
                                            </td>

                                            <td width="12%">

                                                <?= form_open('admin/price/delhivery_price_delete',['onsubmit'=>'return validate(this);']); ?><?= csrf_field() ?>

                                                    <?= form_hidden('id',$row->id); ?>

                                                        <?= form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger btn-sm']); ?>

                                                            <?= form_close(); ?>

                                            </td>

                                        </tr>

                                        <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                        <?= $links; ?>

            </div>

        </div>
    </div>
</div>


<script>
    document.getElementById('exportSampleBtn').addEventListener('click', function() {
    window.location.href = "<?= site_url('admin/price/export_sample_delhivery'); ?>";
    });
    
    document.getElementById('exportBtn').addEventListener('click', function() {
    window.location.href = "<?= site_url('admin/price/export_delhivery_price'); ?>";
    });
</script>
<script>
$(function(){ if ($.fn.select2) $('select[name="login_id"],select[name="panel"],select[name="vendor_id"]').each(function(){ if(!$(this).hasClass('select2-hidden-accessible')) $(this).select2({width:'100%'}); }); });
</script>