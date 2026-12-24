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

/* Keep a long customer selection compact; scroll within the field. */
#customer_select + .select2-container .select2-selection--multiple {
    position: relative;
    min-height: 38px !important;
    max-height: 72px !important;
    overflow-y: auto;
}
#customer_select + .select2-container.customer-select-empty .select2-selection--multiple::before {
    content: "Select Customers";
    position: absolute;
    left: 5px;
    top: 0;
    z-index: 1;
    color: #777;
    line-height: 36px;
    pointer-events: none;
}
#customer_select + .select2-container .select2-selection--multiple .select2-selection__rendered {
    display: block;
    height: auto;
    max-height: none;
    overflow: visible;
    margin-bottom: 0;
}
#customer_select + .select2-container .select2-selection--multiple .select2-selection__choice {
    max-width: calc(100% - 10px);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
#customer_select + .select2-container .select2-search--inline .select2-search__field {
    height: 24px !important;
    margin: 5px 0 0 !important;
}
#customer_select + .select2-container .select2-search__field::placeholder {
    color: transparent !important;
}

</style>

<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Add Customer Service Charge</h3>
            <?= anchor('admin/CustomerServiceCharge/','View List',['class'=>'btn btn-success pull-right']);?>
            <div class="col-lg-12">
                <?php 
                $error = $this->session->flashdata('error');
                $error_class = $this->session->flashdata('error_class');
                if($error): ?>
                    <div class="alert alert-dismissible <?= $error_class;?>">
                        <strong><?= $error;?></strong>
                    </div>
                <?php endif;?>
            </div>

            <div class="clearfix"></div>

            <div class="well1 white form-container">

                <?= form_open('admin/CustomerServiceCharge/insert') ?>
                <fieldset>

           
                    <div class="form-group">
                        <label>Customer</label>

                        <select name="customer_id[]" id="customer_select" class="form-control" multiple>
                            <option></option>
                            <option value="all">Select All</option>
                            <?php foreach($customers as $c): ?>
                                <option value="<?= $c->id ?>">
                                    <?= $c->code ? $c->code.' - ' : '' ?><?= $c->first ?> <?= $c->last ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- SERVICE -->
                    <div class="form-group">
                        <label>Service <span style="color:red">*</span></label>
                        <select name="service_id" id="service_id" class="form-control" required>
                            <option value="">Select Anyone</option>
                            <?php foreach($services as $c): ?>
                                <option value="<?= $c->id ?>"><?= $c->name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- VENDOR -->
                    <div class="form-group">
                        <label>Vendor</label>
                        <select name="vendor_id" id="vendor_id" class="form-control">
                            <option value="">Select Service First</option>
                        </select>
                    </div>

                    <div class="form-group">
                            <label for="fuel_percent">Fuel Surcharge (%)</label>
                            <input class="form-control" type="number" id="fuel_percent" name="fuel_percent" min="0" max="99999.99" step="0.01" required value="0">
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

                    <!-- BUTTON -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-success btn-save">Save</button>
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

    $('#service_id').on('change', function () {
        var serviceId = $(this).val();
        var $vendor = $('#vendor_id');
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
        }).fail(function () {
            $vendor.html('<option value="">Unable to load vendors</option>');
        });
    });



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
    // The shared admin footer initializes every select once; reinitialize this
    // multiselect with its page-specific placeholder and selection settings.
    if ($('#customer_select').hasClass('select2-hidden-accessible')) {
        $('#customer_select').select2('destroy');
    }
    $('#customer_select').select2({
        placeholder: "Select Customers",
        allowClear: true,
        closeOnSelect: false,
        width: '100%'
    });

    function syncCustomerPlaceholder() {
        var selectedCustomers = $('#customer_select').val() || [];
        $('#customer_select').next('.select2-container').toggleClass('customer-select-empty', selectedCustomers.length === 0);
    }
    $('#customer_select').on('change.customerPlaceholder', syncCustomerPlaceholder);
    syncCustomerPlaceholder();

});
</script> 
