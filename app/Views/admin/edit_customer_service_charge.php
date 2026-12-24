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
    /* Select2 dropdown scroll */
    .select2-results__options {
        max-height: 220px;
        overflow-y: auto;
    }
    
    /* Selected items area scroll (top box) */
    .select2-selection--multiple {
        max-height: 120px;
        overflow-y: auto;
    }
</style>

<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">

            <h3 class="pull-left">Edit Customer Service Charge</h3>
            <?= anchor('admin/CustomerServiceCharge/','View List',['class'=>'btn btn-success pull-right']);?>

                <div class="clearfix"></div>

                <?php $error = $this->session->flashdata('error'); $error_class = $this->session->flashdata('error_class'); ?>
                <?php if ($error): ?>
                    <div class="alert <?= html_escape($error_class ?: 'alert-danger'); ?>"><strong><?= html_escape($error); ?></strong></div>
                <?php endif; ?>

                <div class="well1 white form-container">

                                        <?= form_open('admin/CustomerServiceCharge/update/'.$customer_charge->id) ?>
                                            <fieldset>

                                                <!-- CUSTOMER -->
                                                <?php 
                    $selectedCustomers = explode(',', $customer_charge->customer_id);
                    ?>

                    <div class="form-group">
                        <label>Customer <span style="color:red">*</span></label>

                        <select name="customer_id[]" 
                                id="customer_select" 
                                class="form-control" 
                                multiple="multiple" 
                                required>

                            <option></option>
                            <option value="all">Select All</option>

                            <?php foreach($customers as $c): ?>
                                <option value="<?= $c->id ?>"
                                    <?= in_array($c->id, $selectedCustomers) ? 'selected' : '' ?>>
                                    
                                    <?= $c->code ? $c->code.' - ' : '' ?>
                                    <?= $c->first ?> <?= $c->last ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>


                            <!-- SERVICE -->
                            <div class="form-group">
                                <label>Service <span style="color:red">*</span></label>
                                <select name="service" id="service_id" class="form-control" required>
                                    <option value="">Select Anyone</option>
                                    <?php foreach($services as $s): ?>
                                        <option value="<?= $s->id ?>" <?=( $customer_charge->service_id == $s->id) ? 'selected' : '' ?>>
                                            <?= $s->name ?>
                                        </option>
                                        <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- VENDOR -->
                            <div class="form-group">
                                <label>Vendor</label>
                                <select name="vendor" id="vendor_id" class="form-control" data-selected-vendor="<?= (int) $customer_charge->vendor_id ?>">
                                    <option value="">Loading vendors...</option>
                                    <?php foreach($vendors as $v): ?>
                                        <option value="<?= $v->id ?>" <?=( $customer_charge->vendor_id == $v->id) ? 'selected' : '' ?>>
                                            <?= $v->name ?>
                                        </option>
                                        <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                            <label for="fuel_percent">Fuel Surcharge (%)</label>
                            <input class="form-control" type="number" id="fuel_percent" name="fuel_percent" min="0" max="99999.99" step="0.01" required value="<?= html_escape($customer_charge->fuel_percent ?? '0') ?>">
                        </div>

                        <!-- STATUS -->
                            <div class="form-group">
                                <label>Status</label>
                                <div>
                                    <label class="radio-inline" style="margin-right:20px;">
                                        <input name="status" type="radio" value="1" <?=( $customer_charge->status == 1) ? 'checked' : '' ?>> Active
                                    </label>

                                    <label class="radio-inline">
                                        <input name="status" type="radio" value="0" <?=( $customer_charge->status == 0) ? 'checked' : '' ?>> Inactive
                                    </label>
                                </div>
                            </div>

                            <!-- BUTTON -->
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>

                        </fieldset>
                        <?= form_close(); ?>

                </div>
        </div>
    </div>
</div>

 
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function(){

    function loadAssignedVendors(selectCurrent) {
        var serviceId = $('#service_id').val();
        var $vendor = $('#vendor_id');
        var selectedVendor = selectCurrent ? String($vendor.data('selected-vendor') || '') : '';
        if (!serviceId) {
            $vendor.html('<option value="">Select Service First</option>');
            return;
        }
        $vendor.html('<option value="">Loading vendors...</option>');
        $.post('<?= base_url('admin/CustomerServiceCharge/vendors_by_service'); ?>', {
            [csrfName]: csrfHash,
            service_id: serviceId
        }, function (options) {
            $vendor.html(options);
            if (selectedVendor && $vendor.find('option[value="' + selectedVendor + '"]').length) {
                $vendor.val(selectedVendor);
            }
        }).fail(function () {
            $vendor.html('<option value="">Unable to load vendors</option>');
        });
    }
    $('#service_id').on('change', function () { loadAssignedVendors(false); });
    loadAssignedVendors(true);


    $('#customer_select').on('select2:select', function (e) { 

        if (e.params.data.id === 'all') {

            let allValues = [];

            $('#customer_select option').each(function() {
                if ($(this).val() !== 'all') {
                    allValues.push($(this).val());
                }
            });

            $('#customer_select').val(allValues).trigger('change');
        }

    });
});
$(window).on('load', function () {
    
    $('#customer_select').select2({
        placeholder: "Select Customers",
        allowClear: true,
        closeOnSelect: false,
        width: '100%'
});

});
</script>
