<style>
.checkbox-group {
    margin-left: 12px;
}
.checkbox-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}
.checkbox-row input[type="checkbox"] {
    width: 20px;
    height: 20px;
    accent-color: #1E88E5;
    cursor: pointer;
}

</style>


<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Add Charge</h3>
            <?= anchor('admin/charge/','View Charge List',['class'=>'btn btn-success pull-right']);?>
            <div class="col-lg-12">
                  <?php $error=session()->getFlashdata('error');
                        $error_class=session()->getFlashdata('error_class');
                        if($error):?>
                          <div class="alert alert-dismissible <?= esc($error_class) ?>">
                              <strong><?= nl2br(esc(strip_tags(str_ireplace(['<br>', '<br/>', '<br />'], "\n", (string) $error)))) ?></strong>
                          </div>
                        <?php endif;?>
                      </div>
                  <div class="clearfix"></div>

              <div class="well1 white form-container">

                <?= form_open_multipart('admin/charge/insert_charge') ?><?= csrf_field() ?>
                <fieldset>

                    <div class="form-group">
                      <label>Name <span style="color:red">*</span></label>
                      <input class="form-control" type="text" id="name" name="name" required>
                    </div>

                  <div class="form-group checkbox-row">
                      <input type="checkbox" class="custom-checkbox"  id="is_gst_applicable" name="is_gst_applicable" value="1">
                      <label for="is_gst_applicable">IS GST APPLICABLE</label>
                  </div>

                    <div class="form-group checkbox-row">
                        <input type="checkbox" class="custom-checkbox"  id="is_fsc_applicable_sales" name="is_fsc_applicable_sales" value="1">
                        <label for="is_fsc_applicable_sales">IS FSC APPLICABLE – SALES</label>
                    </div>

                    <div class="form-group checkbox-row">
                        <input type="checkbox" class="custom-checkbox"  id="is_fsc_applicable_purchase" name="is_fsc_applicable_purchase" value="1">
                        <label for="is_fsc_applicable_purchase">IS FSC APPLICABLE – PURCHASE</label>
                    </div>

                    <div class="form-group checkbox-row">
                        <input type="checkbox" class="custom-checkbox"  id="apply_on_order_creation" name="apply_on_order_creation" value="1">
                        <label for="apply_on_order_creation">IS Apply on Order Creation</label>
                    </div>

                    <div class="form-group">
                        <label>Rate Type</label>
                        <select class="form-control" name="rate_type">
                            <option value="1">Fixed</option>
                            <option value="2">Rate per KG</option>
                            <option value="3">Rate per Half KG</option>
                        </select>
                    </div>

                    <!-- STATUS -->
                    <div class="form-group">
                        <label>Status</label>
                        <div>
                            <label class="radio-inline" style="margin-right:20px;">
                                <input name="status" type="radio" value="1" checked> Active
                            </label>

                            <label class="radio-inline">
                                <input name="status" type="radio" value="0"> Inactive
                            </label>
                        </div>
                    </div>

                    <!-- BUTTONS -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-success btn-save">Save</button>
                    </div>

                </fieldset>
                <?= form_close(); ?>

            </div>

        </div>
    </div>
</div>
