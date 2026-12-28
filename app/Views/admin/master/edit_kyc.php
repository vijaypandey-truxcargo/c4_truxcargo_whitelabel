<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">

            <h3 class="pull-left">Edit Kyc</h3>
            <?= anchor('admin/kycType','View Kyc',['class'=>'btn btn-success pull-right']);?>

            <div class="clearfix"></div>

            <!-- Alert Message -->
            <div class="col-lg-12" style="margin-top:10px;">
                <?php
                    $error = session()->getFlashdata('error');
                    $error_class = session()->getFlashdata('error_class');
                    if ($error):
                ?>
                    <div class="alert alert-dismissible <?= esc($error_class) ?>">
                        <strong><?= nl2br(esc(strip_tags(str_ireplace(['<br>', '<br/>', '<br />'], "\n", (string) $error)))) ?></strong>
                    </div>
                <?php endif; ?>
            </div>

            <div class="clearfix"></div>

            <div class="well1 white">
                <?= form_open_multipart('admin/kycType/update_kyc/'.$data->id, ['class' => 'form-floating']); ?><?= csrf_field() ?>
                <fieldset>

                    <div class="row">

                        <!-- NAME -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Kyc Name</label>
                                <input type="text" name="name" class="form-control" value="<?= esc($data->name) ?>" required="">
                            </div>
                        </div>

                        <!-- STATUS -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Status</label><br>

                                <label class="radio-inline">
                                    <input type="radio" name="status" value="1" <?= ($data->status == 1 ? 'checked' : ''); ?>> Active
                                </label>

                                <label class="radio-inline" style="margin-left:15px;">
                                    <input type="radio" name="status" value="0" <?= ($data->status == 0 ? 'checked' : ''); ?>> Inactive
                                </label>
                            </div>
                        </div>

                    </div>

                    <!-- SAVE BUTTON -->
                    <div class="form-group">
                        <?= form_submit(['name' => 'submit', 'value' => 'Update', 'class' => 'btn btn-primary']); ?>
                    </div>

                </fieldset>
                <?= form_close(); ?>
            </div>

        </div>
    </div>
</div>
