<style>
    #page-wrapper.customer-rate-export-page {
        min-height: 100vh;
        background: #f1f4f9;
    }
    .customer-rate-export {
        max-width: 1320px;
        margin: 22px auto 40px;
    }
    .customer-rate-export__heading {
        margin: 0 0 5px;
        color: #172554;
        font-size: 25px;
        font-weight: 600;
    }
    .customer-rate-export__subheading {
        margin: 0 0 22px;
        color: #64748b;
        font-size: 14px;
    }
    .customer-rate-export__card {
        padding: 25px 28px 28px;
        border: 1px solid #e2e8f0;
        border-top: 3px solid #4f46e5;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .06);
    }
    .customer-rate-export__intro {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 24px;
    }
    .customer-rate-export__icon {
        display: inline-flex;
        flex: 0 0 40px;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 17px;
    }
    .customer-rate-export__intro strong {
        display: block;
        margin: 0 0 4px;
        color: #1e293b;
        font-size: 15px;
    }
    .customer-rate-export__intro span {
        color: #64748b;
        font-size: 13px;
    }
    .customer-rate-export__form {
        display: grid;
        grid-template-columns: minmax(220px, 1fr) minmax(220px, 1fr) 190px;
        align-items: start;
        gap: 18px;
    }
    .customer-rate-export__field label {
        display: block;
        margin-bottom: 7px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }
    .customer-rate-export__field .form-control {
        height: 44px;
        border-color: #cbd5e1;
        border-radius: 7px;
        box-shadow: none;
    }
    .customer-rate-export__field .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
    }
    .customer-rate-export__field .select2-container {
        width: 100% !important;
    }
    .customer-rate-export__field .select2-container .select2-selection--single {
        height: 44px;
        border-color: #cbd5e1;
        border-radius: 7px;
    }
    .customer-rate-export__field .select2-selection--single .select2-selection__rendered {
        line-height: 42px;
        padding-left: 12px;
    }
    .customer-rate-export__field .select2-selection--single .select2-selection__arrow {
        height: 42px;
    }
    .customer-rate-export__field .select2-container .select2-selection--multiple {
        min-height: 44px;
        padding: 3px 6px;
        border-color: #cbd5e1;
        border-radius: 7px;
    }
    .customer-rate-export__field .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
    }
    .customer-rate-export__field .select2-selection--multiple .select2-selection__choice {
        margin-top: 4px;
        border-color: #c7d2fe;
        background: #eef2ff;
        color: #312e81;
    }
    .customer-rate-export__field .select2-selection--multiple .select2-search__field {
        margin-top: 6px;
    }
    .customer-rate-export__hint {
        display: block;
        margin-top: 6px;
        color: #64748b;
        font-size: 12px;
    }
    .customer-rate-export__button {
        width: 100%;
        height: 44px;
        margin-top: 26px;
        border: 0;
        border-radius: 7px;
        background: #16834b;
        color: #fff;
        font-weight: 600;
        transition: background .15s ease, transform .15s ease;
    }
    .customer-rate-export__button:hover,
    .customer-rate-export__button:focus {
        background: #116b3d;
        color: #fff;
        transform: translateY(-1px);
    }
    .customer-rate-export__button i {
        margin-right: 7px;
    }
    @media (max-width: 767px) {
        .customer-rate-export { margin-top: 14px; }
        .customer-rate-export__card { padding: 20px 17px; }
        .customer-rate-export__form { grid-template-columns: 1fr; gap: 14px; }
        .customer-rate-export__button { margin-top: 0; }
    }
</style>

<div class="master-page clearfix customer-rate-export-page">
    <div class="col-md-12 graphs">
        <main class="customer-rate-export">
            <h2 class="customer-rate-export__heading">Customer Rate Export</h2>
            <p class="customer-rate-export__subheading">Choose a customer and one or more services to prepare their rate details.</p>

            <?php $error = session()->getFlashdata('error'); $errorClass = session()->getFlashdata('error_class'); ?>
            <?php if ($error): ?>
                <div class="alert <?= esc($errorClass ?: 'alert-info') ?>" role="alert">
                    <strong><?= esc($error) ?></strong>
                </div>
            <?php endif; ?>

            <section class="customer-rate-export__card" aria-label="Export customer rates">
                <div class="customer-rate-export__intro">
                    <span class="customer-rate-export__icon" aria-hidden="true"><i class="fa fa-file-excel-o"></i></span>
                    <div>
                        <strong>Export customer pricing</strong>
                        <span>Each selected service is exported to its own Excel sheet with its rate matrix and assigned customer charges.</span>
                    </div>
                </div>

                <?= form_open('admin/CustomerRateExport/export', ['class' => 'customer-rate-export__form']); ?><?= csrf_field() ?>
                    <div class="customer-rate-export__field">
                        <label for="rate_export_customer">Customer <span class="text-danger">*</span></label>
                        <select id="rate_export_customer" name="customer_id" class="form-control" required>
                            <option value="">Select customer</option>
                            <?php foreach ($customers as $customer): ?>
                                <?php $name = trim(($customer->first ?? '') . ' ' . ($customer->last ?? '')); ?>
                                <option value="<?= (int) $customer->id ?>" data-username="<?= esc($customer->username ?? '', 'attr') ?>">
                                    <?= esc((!empty($customer->code) ? $customer->code . ' - ' : '') . ($name !== '' ? $name : $customer->username)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="customer-rate-export__field">
                        <label for="rate_export_service">Service(s) <span class="text-danger">*</span></label>
                        <select id="rate_export_service" name="service_id[]" class="form-control" multiple data-placeholder="Select one or more services" required>
                            <?php foreach ($services as $service): ?>
                                <option value="<?= (int) $service->id ?>">
                                    <?= esc($service->name . ' (' . strtoupper($service->mode) . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="customer-rate-export__hint">Select one service for one sheet, or multiple services for one sheet per service.</small>
                    </div>

                    <div>
                    <button type="submit" name="export_format" value="excel" class="customer-rate-export__button">
                        <i class="fa fa-download" aria-hidden="true"></i>Export Excel
                    </button>
                    <button type="submit" name="export_format" value="pdf" class="customer-rate-export__button" style="margin-top:10px;background:#b42318;">
                        <i class="fa fa-file-pdf-o" aria-hidden="true"></i>Export PDF
                    </button>
                    </div>
                <?= form_close(); ?>
            </section>
        </main>
    </div>
</div>

<script>
    $(window).on('load', function () {
        var $customerSelect = $('#rate_export_customer');
        var $serviceSelect = $('#rate_export_service');

        $customerSelect.select2({
            width: '100%',
            placeholder: 'Select customer',
            minimumResultsForSearch: 0,
            matcher: function (params, data) {
                var term = $.trim(params.term || '').toLowerCase();
                if (!term) {
                    return data;
                }
                var text = ((data.text || '') + ' ' + ($(data.element).data('username') || '')).toLowerCase();
                return term.split(/\s+/).every(function (word) {
                    return text.indexOf(word) !== -1;
                }) ? data : null;
            }
        });

        // Re-assert multi-select after the admin footer's generic select initializer.
        $serviceSelect.attr('multiple', 'multiple').prop('multiple', true);
        if ($serviceSelect.hasClass('select2-hidden-accessible')) {
            $serviceSelect.select2('destroy');
        }
        $serviceSelect.select2({
            width: '100%',
            multiple: true,
            closeOnSelect: false,
            placeholder: $serviceSelect.data('placeholder')
        });
    });
</script>
