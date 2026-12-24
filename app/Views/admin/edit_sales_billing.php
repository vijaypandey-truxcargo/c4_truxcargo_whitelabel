<?php
$value = function ($field, $default = '') use ($order) {
    return set_value($field, isset($order->$field) ? $order->$field : $default);
};

$chargeField = function ($chargeName) {
    $name = strtoupper(trim($chargeName));

    if (strpos($name, 'AWB FEE') !== FALSE || strpos($name, 'DOCKET') !== FALSE) {
        return 'docket';
    }

    if ($name === 'COD' || strpos($name, 'COD ') !== FALSE || strpos($name, 'COD CHARGE') !== FALSE) {
        return 'cod';
    }

    if ($name === 'ODA' || strpos($name, 'REMOTE AREA') !== FALSE) {
        return 'oda';
    }

    if (strpos($name, 'FOV') !== FALSE) {
        return 'rov';
    }

    if (strpos($name, 'GREEN') !== FALSE) {
        return 'green';
    }

    if (strpos($name, 'HANDLING') !== FALSE) {
        return 'handling';
    }

    if (strpos($name, 'APPOINTMENT') !== FALSE) {
        return 'abc';
    }

    return '';
};

$customerName = 'NA';
if (!empty($order->customer)) {
    $customerName = !empty($order->customer->company)
        ? $order->customer->company
        : trim($order->customer->first . ' ' . $order->customer->last);
    if ($customerName === '') {
        $customerName = $order->customer->username;
    }
}

$origin = !empty($order->pickup_detail)
    ? trim($order->pickup_detail->city . ', ' . $order->pickup_detail->state . ' - ' . $order->pickup_detail->pincode, ', -')
    : 'NA';
$destination = !empty($order->consignee_detail)
    ? trim($order->consignee_detail->city . ', ' . $order->consignee_detail->state . ' - ' . $order->consignee_detail->pincode, ', -')
    : 'NA';
$createdDate = !empty($order->date) ? date('Y-m-d\TH:i', strtotime($order->date)) : '';

?>

<style>
    .sales-edit .sales-section {
        border: 1px solid #e6e9ee;
        background: #fff;
        margin-bottom: 18px;
        padding: 16px 16px 6px;
    }

    .sales-edit .section-title {
        color: #202124;
        font-size: 16px;
        font-weight: 600;
        margin: 0 0 14px;
    }

    .sales-edit .section-title span {
        color: #777;
        font-size: 12px;
        font-weight: 400;
    }

    .sales-edit .form-group label {
        color: #444;
        font-size: 13px;
        font-weight: 600;
    }

    .sales-edit .readonly-field {
        background: #f8f9fb;
        color: #555;
    }

    .sales-edit .rate-modifier-panel {
        background: #f8fbff;
        border-left: 4px solid #337ab7;
        padding: 14px 14px 4px;
    }

    .sales-edit .field-highlight {
        border-color: #337ab7 !important;
        box-shadow: 0 0 0 2px rgba(51, 122, 183, .14);
    }

    .sales-edit .extra-charge-item .form-group {
        position: relative;
    }

    .sales-edit .remove-extra-charge {
        position: absolute;
        right: 0;
        top: 0;
        padding: 0 5px;
        line-height: 18px;
    }
</style>

<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs sales-edit">
            <h3 class="pull-left">Edit Sales Billing</h3>
            <?= anchor('admin/sales_billing', 'Back', ['class' => 'btn btn-success pull-right']); ?>
            <div class="clearfix"></div>

            <div class="col-lg-12">
                <?php
                $error = $this->session->flashdata('error');
                $error_class = $this->session->flashdata('error_class');
                if ($error): ?>
                    <div class="alert alert-dismissible <?= $error_class; ?>">
                        <strong><?= $error; ?></strong>
                    </div>
                <?php endif; ?>
            </div>
            <div class="clearfix"></div>

            <div class="well1 white">
                <?= form_open("admin/sales_billing/update/{$order->id}", ['class' => 'form-floating']); ?>
                <?= form_hidden('lastpay', $value('lastpay')); ?>

                <div class="sales-section">
                    <h4 class="section-title">Shipment Details</h4>

                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>AWB Number</label>
                                <?= form_input(['name' => 'lrnum', 'class' => 'form-control readonly-field', 'value' => $value('lrnum'), 'disabled' => 'disabled']); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Created Date</label>
                                <input type="datetime-local" name="date" class="form-control readonly-field" value="<?= set_value('date', $createdDate); ?>" disabled="disabled">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Customer</label>
                                <input type="text" class="form-control readonly-field" value="<?= html_escape($customerName); ?>" readonly disabled="disabled">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>AWB Status</label>
                                <?= form_input(['name' => 'awb_status', 'class' => 'form-control readonly-field', 'value' => $value('awb_status'), 'disabled' => 'disabled']); ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Product</label>
                                <?= form_input(['name' => 'description', 'class' => 'form-control readonly-field', 'value' => $value('description'), 'disabled' => 'disabled']); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Service</label>
                                <select name="service_id" class="form-control readonly-field" disabled="disabled">
                                    <option value="">Select Service</option>
                                    <?php foreach ($services as $service): ?>
                                        <option value="<?= (int) $service->id; ?>" <?= (string) $value('service_id') === (string) $service->id ? 'selected="selected"' : ''; ?>>
                                            <?= html_escape($service->name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Vendor</label>
                                <?= form_input(['name' => 'panel', 'class' => 'form-control readonly-field', 'value' => $value('panel'), 'disabled' => 'disabled']); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>PCS</label>
                                <?= form_input(['name' => 'qty', 'class' => 'form-control readonly-field', 'value' => $value('qty'), 'disabled' => 'disabled']); ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Origin</label>
                                <input type="text" class="form-control readonly-field" value="<?= html_escape($origin); ?>" readonly disabled="disabled">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Destination</label>
                                <input type="text" class="form-control readonly-field" value="<?= html_escape($destination); ?>" readonly disabled="disabled">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Consignee</label>
                                <input type="text" class="form-control readonly-field" value="<?= !empty($order->consignee_detail) ? html_escape($order->consignee_detail->name) : 'NA'; ?>" readonly disabled="disabled">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Shipper</label>
                                <input type="text" class="form-control readonly-field" value="<?= !empty($order->pickup_detail) ? html_escape($order->pickup_detail->nickname) : 'NA'; ?>" readonly disabled="disabled">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sales-section">
                    <h4 class="section-title">Rate Modifier <span id="rateModifierStatus"></span></h4>

                    <div class="rate-modifier-panel">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Charge Name</label>
                                    <select id="rateModifierCharge" class="form-control">
                                        <option value="" data-field="" data-current="">Select Charge</option>
                                        <?php foreach (!empty($charge_master) ? $charge_master : [] as $charge): ?>
                                            <?php
                                            $field = $chargeField($charge->name);
                                            $currentAmount = $field !== '' ? $value($field) : '';
                                            ?>
                                            <option value="<?= (int) $charge->id; ?>"
                                                    data-field="<?= html_escape($field); ?>"
                                                    data-current="<?= html_escape($currentAmount); ?>">
                                                <?= html_escape($charge->name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>Amount</label>
                                    <input type="text" id="rateModifierAmount" class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="button" id="applyRateModifier" class="btn btn-primary btn-block">Apply</button>
                                </div>
                            </div>
                        </div>
                        <div id="rateModifierMessage" class="text-danger"></div>
                    </div>
                </div>

                <div class="sales-section">
                    <h4 class="section-title">Billing Details</h4>

                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Invoice Range Master</label>
                                <?= form_input(['name' => 'inv', 'class' => 'form-control', 'value' => $value('inv')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Rate</label>
                                <?= form_input(['name' => 'rate', 'class' => 'form-control billing-calc', 'value' => $value('rate')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Billable Weight</label>
                                <?= form_input(['name' => 'cweight', 'class' => 'form-control billing-calc', 'value' => $value('cweight')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Freight</label>
                                <?= form_input(['name' => 'freight', 'class' => 'form-control billing-calc', 'value' => $value('freight')]); ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>FSC</label>
                                <?= form_input(['name' => 'fsc', 'class' => 'form-control billing-calc', 'value' => $value('fsc')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>ROV</label>
                                <?= form_input(['name' => 'rov', 'class' => 'form-control billing-calc', 'value' => $value('rov')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Docket</label>
                                <?= form_input(['name' => 'docket', 'class' => 'form-control billing-calc', 'value' => $value('docket')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>COD Charge</label>
                                <?= form_input(['name' => 'cod', 'class' => 'form-control billing-calc', 'value' => $value('cod')]); ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>ODA</label>
                                <?= form_input(['name' => 'oda', 'class' => 'form-control billing-calc', 'value' => $value('oda')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Handling</label>
                                <?= form_input(['name' => 'handling', 'class' => 'form-control billing-calc', 'value' => $value('handling')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>FM</label>
                                <?= form_input(['name' => 'fm', 'class' => 'form-control billing-calc', 'value' => $value('fm')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Appointment Delivery</label>
                                <?= form_input(['name' => 'abc', 'class' => 'form-control billing-calc', 'value' => $value('abc')]); ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Green Tax</label>
                                <?= form_input(['name' => 'green', 'class' => 'form-control billing-calc', 'value' => $value('green')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>LM</label>
                                <?= form_input(['name' => 'lm', 'class' => 'form-control billing-calc', 'value' => $value('lm')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Discount</label>
                                <?= form_input(['name' => 'discount', 'class' => 'form-control billing-calc', 'value' => $value('discount')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>GST</label>
                                <?= form_input(['name' => 'gst', 'class' => 'form-control billing-calc', 'value' => $value('gst')]); ?>
                            </div>
                        </div>
                    </div>

                    <div id="extraChargesBox" style="<?= empty($extra_charges) ? 'display:none;' : ''; ?>">
                        <h4 class="section-title">Additional Charges</h4>
                        <div class="row" id="extraChargesRows">
                            <?php foreach (!empty($extra_charges) ? $extra_charges : [] as $extraCharge): ?>
                                <div class="col-lg-3 extra-charge-item" data-extra-charge-id="<?= (int) $extraCharge->charge_id; ?>">
                                    <div class="form-group">
                                        <label>
                                            <?= html_escape($extraCharge->charge_name); ?>
                                            <button type="button" class="btn btn-danger btn-xs remove-extra-charge">x</button>
                                        </label>
                                        <input type="hidden" name="extra_charge_id[]" value="<?= (int) $extraCharge->charge_id; ?>">
                                        <input type="hidden" name="extra_charge_name[]" value="<?= html_escape($extraCharge->charge_name); ?>">
                                        <input type="text" name="extra_charge_amount[]" class="form-control extra-charge-amount" value="<?= html_escape($extraCharge->amount); ?>">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="sales-section">
                    <h4 class="section-title">Totals</h4>

                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Total</label>
                                <?= form_input(['name' => 'total', 'class' => 'form-control', 'value' => $value('total')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Amount</label>
                                <?= form_input(['name' => 'amount', 'class' => 'form-control', 'value' => $value('amount')]); ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Profit</label>
                                <?= form_input(['name' => 'profit', 'class' => 'form-control', 'value' => $value('profit')]); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group text-center">
                    <?= form_submit(['name' => 'submit', 'value' => 'Update Sales Billing', 'class' => 'btn btn-primary']); ?>
                </div>

                <?= form_close(); ?>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var chargeSelect = document.getElementById('rateModifierCharge');
    var amountInput = document.getElementById('rateModifierAmount');
    var applyButton = document.getElementById('applyRateModifier');
    var message = document.getElementById('rateModifierMessage');
    var statusText = document.getElementById('rateModifierStatus');
    var extraBox = document.getElementById('extraChargesBox');
    var extraRows = document.getElementById('extraChargesRows');

    if (!chargeSelect || !amountInput || !applyButton) {
        return;
    }

    function selectedOption() {
        return chargeSelect.options[chargeSelect.selectedIndex];
    }

    function billingInput(field) {
        return document.querySelector('[name="' + field + '"]');
    }

    function amountValue(value) {
        value = (value || '').toString().replace(/,/g, '');
        var number = parseFloat(value);
        return isNaN(number) ? 0 : number;
    }

    function fieldAmount(field) {
        var input = billingInput(field);
        return input ? amountValue(input.value) : 0;
    }

    function extraChargesTotal() {
        var inputs = document.querySelectorAll('.extra-charge-amount');
        var total = 0;
        for (var i = 0; i < inputs.length; i++) {
            total += amountValue(inputs[i].value);
        }
        return total;
    }

    function formatAmount(value) {
        return (Math.round(value * 100) / 100).toFixed(2);
    }

    function recalculateTotals() {
        var total =
            fieldAmount('freight') +
            fieldAmount('fsc') +
            fieldAmount('rov') +
            fieldAmount('docket') +
            fieldAmount('cod') +
            fieldAmount('oda') +
            fieldAmount('handling') +
            fieldAmount('fm') +
            fieldAmount('abc') +
            fieldAmount('green') +
            fieldAmount('lm') +
            extraChargesTotal() +
            fieldAmount('gst') -
            fieldAmount('discount');

        if (total < 0) {
            total = 0;
        }

        var formattedTotal = formatAmount(total);
        var totalInput = billingInput('total');
        var amountInput = billingInput('amount');
        var lastpayInput = billingInput('lastpay');

        if (totalInput) {
            totalInput.value = formattedTotal;
        }
        if (amountInput) {
            amountInput.value = formattedTotal;
        }
        if (lastpayInput) {
            lastpayInput.value = formattedTotal;
        }
    }

    function selectedChargeId() {
        return chargeSelect.value;
    }

    function selectedChargeName() {
        var option = selectedOption();
        return option ? option.text.replace(/^\s+|\s+$/g, '') : '';
    }

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }

    function extraChargeInput(chargeId) {
        var item = document.querySelector('[data-extra-charge-id="' + chargeId + '"]');
        return item ? item.querySelector('.extra-charge-amount') : null;
    }

    function addExtraCharge(chargeId, chargeName, amount, highlight) {
        if (!extraBox || !extraRows || !chargeId) {
            return null;
        }

        var existingInput = extraChargeInput(chargeId);
        if (existingInput) {
            if (amount !== null && amount !== undefined) {
                existingInput.value = amount;
            }
            if (highlight) {
                highlightElement(existingInput);
            }
            return existingInput;
        }

        extraBox.style.display = 'block';

        var item = document.createElement('div');
        item.className = 'col-lg-3 extra-charge-item';
        item.setAttribute('data-extra-charge-id', chargeId);
        item.innerHTML =
            '<div class="form-group">' +
                '<label>' + escapeHtml(chargeName) +
                    ' <button type="button" class="btn btn-danger btn-xs remove-extra-charge">x</button>' +
                '</label>' +
                '<input type="hidden" name="extra_charge_id[]" value="' + escapeHtml(chargeId) + '">' +
                '<input type="hidden" name="extra_charge_name[]" value="' + escapeHtml(chargeName) + '">' +
                '<input type="text" name="extra_charge_amount[]" class="form-control extra-charge-amount" value="' + escapeHtml(amount || '') + '">' +
            '</div>';
        extraRows.appendChild(item);

        var input = item.querySelector('.extra-charge-amount');
        if (highlight) {
            highlightElement(input);
        }
        return input;
    }

    function highlightElement(element) {
        clearHighlight();
        element.className += ' field-highlight';
        window.setTimeout(function () {
            element.className = element.className.replace(' field-highlight', '');
        }, 1200);
    }

    function currentField() {
        var option = selectedOption();
        var mappedField = option ? option.getAttribute('data-field') : '';
        if (mappedField && billingInput(mappedField)) {
            return mappedField;
        }
        return '';
    }

    function clearHighlight() {
        var highlighted = document.querySelectorAll('.field-highlight');
        for (var i = 0; i < highlighted.length; i++) {
            highlighted[i].className = highlighted[i].className.replace(' field-highlight', '');
        }
    }

    function syncAmount(highlight) {
        var field = currentField();
        var target = field ? billingInput(field) : null;

        if (target) {
            target.value = amountInput.value;
            recalculateTotals();

            var option = selectedOption();
            if (option) {
                option.setAttribute('data-current', amountInput.value);
            }

            if (highlight) {
                highlightElement(target);
            }

            if (statusText) {
                statusText.innerHTML = 'Amount updated';
            }
            return;
        }

        if (!selectedChargeId()) {
            return;
        }

        var extraInput = addExtraCharge(selectedChargeId(), selectedChargeName(), amountInput.value, highlight);
        recalculateTotals();
        if (statusText) {
            statusText.innerHTML = extraInput ? 'Charge added in Billing Details' : '';
        }
        if (message) {
            message.innerHTML = '';
        }
    }

    function updateFromSelection() {
        var option = selectedOption();
        var field = option ? option.getAttribute('data-field') : '';
        var target = field ? billingInput(field) : null;

        if (message) {
            message.innerHTML = '';
        }
        if (statusText) {
            statusText.innerHTML = '';
        }

        if (!chargeSelect.value) {
            amountInput.value = '';
            return;
        }

        if (field && target) {
            amountInput.value = target.value || option.getAttribute('data-current') || '';
            return;
        }

        var extraInput = addExtraCharge(chargeSelect.value, selectedChargeName(), '', true);
        amountInput.value = extraInput ? extraInput.value : '';
        if (message) {
            message.innerHTML = '';
        }
        if (statusText) {
            statusText.innerHTML = 'Charge added in Billing Details';
        }
    }

    chargeSelect.addEventListener('change', updateFromSelection);

    amountInput.addEventListener('input', function () {
        syncAmount(false);
    });

    var billingInputs = document.querySelectorAll('.billing-calc');
    for (var i = 0; i < billingInputs.length; i++) {
        billingInputs[i].addEventListener('input', recalculateTotals);
    }

    applyButton.addEventListener('click', function () {
        syncAmount(true);
        amountInput.focus();
    });

    if (extraRows) {
        extraRows.addEventListener('input', function (event) {
            var target = event.target || event.srcElement;
            if (!target || target.className.indexOf('extra-charge-amount') === -1) {
                return;
            }

            var item = target;
            while (item && item.getAttribute('data-extra-charge-id') === null) {
                item = item.parentNode;
            }

            if (item && item.getAttribute('data-extra-charge-id') === selectedChargeId()) {
                amountInput.value = target.value;
            }
            recalculateTotals();
        });

        extraRows.addEventListener('click', function (event) {
            var target = event.target || event.srcElement;
            if (!target || target.className.indexOf('remove-extra-charge') === -1) {
                return;
            }

            var item = target;
            while (item && item.getAttribute('data-extra-charge-id') === null) {
                item = item.parentNode;
            }

            if (item) {
                if (item.getAttribute('data-extra-charge-id') === selectedChargeId()) {
                    amountInput.value = '';
                }
                item.parentNode.removeChild(item);
            }

            if (extraRows.children.length === 0 && extraBox) {
                extraBox.style.display = 'none';
            }
            recalculateTotals();
        });
    }

})();
</script>
