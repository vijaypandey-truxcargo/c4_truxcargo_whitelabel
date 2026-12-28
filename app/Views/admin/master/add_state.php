<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">

            <h3 class="pull-left">Add State</h3>
            <?= anchor('admin/state','View State',['class'=>'btn btn-success pull-right']);?>

            <div class="clearfix"></div>
            <div class="col-lg-12">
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
                <?= form_open_multipart('admin/state/insert_state', ['class' => 'form-floating']); ?><?= csrf_field() ?>
                <fieldset>
                    <div class="row">
                        <div class="form-group">
                            <label class="control-label">State Name</label>
                            <input type="text" name="name" class="form-control" required="">
                        </div>

                        <div class="form-group">
                            <label class="control-label">State Code</label>
                            <input type="text" name="state_code" class="form-control">
                        </div>


                        <div class="form-group">
                            <label class="control-label">Status</label><br>
                            <label class="radio-inline">
                                <input type="radio" name="status" value="1" checked> Active
                            </label>
                            <label class="radio-inline" style="margin-left:15px;">
                                <input type="radio" name="status" value="0"> Inactive
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <?= form_submit(['name' => 'submit', 'value' => 'Save', 'class' => 'btn btn-primary']); ?>
                    </div>

                </fieldset>
                <?= form_close(); ?>


        </div>
    </div>
</div>
