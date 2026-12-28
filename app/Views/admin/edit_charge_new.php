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
.checkbox_new_apply{
    width: 29px;
    height: 19px;
    align-items: center;
    
}

.checkbox-row input[type="checkbox"] {
    width: 20px;
    height: 20px;
    accent-color: #1E88E5;
    cursor: not-allowed;
}

</style>

<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">

            <h3 class="pull-left">View Charge (Read Only)</h3>
            <?= anchor('admin/charge/','Back to Charge List',['class'=>'btn btn-primary pull-right']);?>

            <div class="clearfix"></div>

            <div class="well1 white form-container">
              <?= form_open_multipart('admin/charge/update_charge/'.$charge->id) ?><?= csrf_field() ?>
                    <fieldset>

                        <!-- NAME -->
                        <div class="form-group">
                            <label>Name</label>
                            <input class="form-control" type="text" value="<?= esc($charge->name) ?>" readonly>
                        </div>

                        <!-- CHECKBOXS GROUP (MATCH Add Page) -->
                        <div class="checkbox-group">

                            <!-- GST -->
                            <div class="form-group checkbox-row">
                                <input type="checkbox"
                                    <?= $charge->is_gst_applicable == 1 ? 'checked' : '' ?>
                                    disabled>
                                <label>IS GST APPLICABLE</label>
                            </div>

                            <!-- FSC SALES -->
                            <div class="form-group checkbox-row">
                                <input type="checkbox"
                                    <?= $charge->is_fsc_applicable_sales == 1 ? 'checked' : '' ?>
                                    disabled>
                                <label>IS FSC APPLICABLE – SALES</label>
                            </div>

                            <!-- FSC PURCHASE -->
                            <div class="form-group checkbox-row">
                                <input type="checkbox"
                                    <?= $charge->is_fsc_applicable_purchase == 1 ? 'checked' : '' ?>
                                    disabled>
                                <label>IS FSC APPLICABLE – PURCHASE</label>
                            </div>

                            <!-- IS Apply on Order Creation -->
                            <div class="form-group">
                                <input type="checkbox"  name="apply_on_order_creation" class="checkbox_new_apply"
                                    <?= $charge->apply_on_order_creation == 1 ? 'checked' : '' ?> >
                                <label>IS Apply on Order Creation</label>
                            </div>

                            <input type="hidden" name="id"  value="<?= esc($charge->id) ?>">

                        </div>

                        <!-- RATE TYPE -->
                        <div class="form-group">
                            <label>Rate Type</label>
                            <select class="form-control" disabled>
                                <option <?= $charge->rate_type == 1 ? 'selected' : '' ?>>Fixed</option>
                                <option <?= $charge->rate_type == 2 ? 'selected' : '' ?>>Rate per KG</option>
                                <option <?= $charge->rate_type == 3 ? 'selected' : '' ?>>Rate per Half KG</option>
                            </select>
                        </div>

                        <!-- STATUS -->
                        <div class="form-group">
                            <label>Status</label>
                            <div>
                                <label class="radio-inline" style="margin-right:20px;">
                                    <input type="radio" <?= $charge->status == 1 ? 'checked' : '' ?> disabled> Active
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" <?= $charge->status == 0 ? 'checked' : '' ?> disabled> Inactive
                                </label>
                            </div>
                        </div>
                        <button type="submit" name="submit" class="btn btn-success">Update Charge</button>

                    </fieldset>
                </form>    

            </div>

        </div>
    </div>
</div>
