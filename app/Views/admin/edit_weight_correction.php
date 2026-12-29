<style>
    .weight-edit {width: 100%; max-width: 1600px; min-width: 0; margin: 0 auto; padding: 24px; container-type: inline-size;}
    .weight-edit .wc-workspace {display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 3fr); gap: 18px; align-items: start;}
    .weight-edit .wc-charge-list {max-height: 450px; overflow: auto;}
    .weight-edit .wc-charge-list thead th {position: sticky; top: 0; z-index: 1;}
    .weight-edit .wc-charge-search {margin-bottom: 12px; max-width: 360px;}
    .weight-edit .wc-charge-list tr:has(input[type="checkbox"]:checked) td {background: #edf6ff;}
    .weight-edit .wc-workspace > * {min-width: 0;}
    .weight-edit .wc-fields {display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 165px), 1fr)); gap: 12px;}
    .weight-edit .wc-fields .form-group {min-width: 0; margin: 0;}
    .weight-edit .wc-charge-list td:nth-child(2) {overflow-wrap: anywhere;}
    .weight-edit .wc-charge-list .wc-input-amount {width: 100%; max-width: 120px; min-width: 68px;}
    @media (max-width: 1000px) {.weight-edit .wc-workspace {grid-template-columns: minmax(0, 1fr);}}
    @container (max-width: 850px) {
        .weight-edit .wc-workspace {grid-template-columns: minmax(0, 1fr);}
    }
    @container (max-width: 480px) {
        .weight-edit .wc-card {padding: 12px;}
        .weight-edit .wc-nav a {padding: 5px 7px;}
        .weight-edit .wc-charge-list th, .weight-edit .wc-charge-list td {padding: 5px;}
        .weight-edit .wc-charge-list .wc-check {width: 42px;}
    }
    .weight-edit .wc-header {margin-bottom: 20px;}
    .weight-edit .wc-header h3 {margin: 0 0 8px; font-size: 24px;}
    .weight-edit .wc-meta {margin: 0; color: #526174;}
    .weight-edit .wc-nav {display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 14px;}
    .weight-edit .wc-nav a {padding: 7px 10px;}
    .weight-edit .wc-card {background: #fff; border: 1px solid #dce3eb; border-radius: 9px; padding: 16px; margin: 0 0 14px;}
    .weight-edit .wc-card summary {cursor: pointer; font-size: 15px; font-weight: 600; color: #243549;}
    .weight-edit .wc-details {display: grid; grid-template-columns: repeat(auto-fit, minmax(185px, 1fr)); gap: 14px; margin: 16px 0 0;}
    .weight-edit .wc-details dt {font-size: 12px; color: #526174;}
    .weight-edit .wc-details dd {margin: 3px 0 0; overflow-wrap: anywhere;}
    .weight-edit .wc-card h4 {margin: 0 0 14px; font-size: 17px;}
    .weight-edit .wc-card h4 small {font-size: 12px; color: #526174;}
    .weight-edit .wc-table {overflow-x: auto;}
    .weight-edit .wc-table table {margin-bottom: 0;}
    .weight-edit .wc-table th {background: #f3f6fa;}
    .weight-edit .wc-input-amount {width: 120px; min-width: 90px;}
    .weight-edit .wc-check {width: 70px; text-align: center;}
    .weight-edit .wc-actions {display: flex; gap: 8px; margin-top: 16px;}
    .weight-edit #correction-amounts {margin-top: 14px;}
    .weight-edit #correction-amounts p {margin: 10px 0 0;}
    @media (max-width: 600px) {.weight-edit {padding: 12px;} .weight-edit .wc-card {padding: 12px;}}
</style>
<div class="master-page clearfix">
    <div class="graphs weight-edit">
        <header class="wc-header">
            <h3>Edit Weight Correction</h3>
            <p class="wc-meta">LR <?= esc($order->lrnum); ?> &middot; Destination <?= esc($data['topin'] ?? ''); ?></p>
        </header>
        <?php if ($message = session()->getFlashdata('weight_correction_saved')): ?>
            <div class="alert alert-success"><?= esc($message); ?></div>
        <?php endif; ?>

        <?php
        $bookingSections = [
            'shipment' => ['Shipment Details', [
                'Customer' => trim(($customer->code ?? '') . ' ' . ($customer->first ?? '') . ' ' . ($customer->last ?? '')),
                'Order Reference' => $order->order_id, 'LR' => $order->lrnum, 'Waybills' => $order->waybills,
                'Booking Date' => $order->date, 'AWB Status' => $order->awb_status,
                'Description' => $order->description,
            ]],
            'addresses' => ['Pickup and Destination', [
                'Pickup Location' => $pickup->nickname ?? '', 'Pickup Contact' => $pickup->name ?? '',
                'Pickup Phone' => $pickup->phone ?? '',
                'Pickup Address' => trim(implode(', ', array_filter([$pickup->address ?? '', $pickup->city ?? '', $pickup->state ?? '', $data['oripin']]))),
                'Consignee Company' => $destination->company ?? '', 'Consignee Name' => $destination->name ?? '',
                'Consignee Phone' => $destination->phone ?? '',
                'Delivery Address' => trim(implode(', ', array_filter([$destination->address ?? '', $destination->city ?? '', $destination->state ?? '', $data['topin']]))),
            ]],
            'service' => ['Service and Vendor', [
                'Service' => $service->name ?? '', 'Service Mode' => $service->mode ?? '',
                'Vendor' => $vendor->name ?? $order->panel, 'Carrier Reference' => $order->job_id,
                'Estimated Delivery' => $order->edd,
            ]],
            'invoice' => ['Payment and Invoice', [
                'Payment Mode' => $order->d_mode, 'COD Amount' => $order->amount, 'Insurance' => $order->insurance,
                'Invoice Number' => $order->inv, 'Invoice Value' => $order->n_value, 'E-Way Bill' => $order->ewaybill,
                'HSN' => $order->hsn, 'Seller GSTIN' => $order->seller_gst_tin, 'Consignee GSTIN' => $order->consignee_gst_tin,
            ]],
            'weight' => ['Booked Weight and Pricing', [
                'Actual Weight (kg)' => $order->weight, 'Actual Weight per Group' => $order->weight_slab,
                'Charged Weight (kg)' => $order->cweight, 'Rate' => $order->rate, 'Freight' => $order->freight,
                'Fuel' => $order->fsc, 'Handling' => $order->handling, 'Risk Charge' => $order->rov,
                'Docket' => $order->docket, 'ODA' => $order->oda, 'Green Tax' => $order->green,
                'GST' => $order->gst, 'Total' => $order->total, 'Payable' => $order->lastpay,
            ]],
        ];
        ?>
        <nav aria-label="Correction sections">
            <ul class="nav nav-pills wc-nav">
                <?php foreach ($bookingSections as $section => [$title, $fields]): ?>
                    <li><a href="#booking-<?= $section; ?>"><?= $title; ?></a></li>
                <?php endforeach; ?>
                <li><a href="#booking-charges">Saved Charges</a></li>
                <li><a href="#correction-fields">Edit Correction</a></li>
            </ul>
        </nav>
        <div class="wc-workspace">
        <aside aria-label="Booking details">
        <?php foreach ($bookingSections as $section => [$title, $fields]): ?>
            <details id="booking-<?= $section; ?>" class="wc-card" <?= $section === 'shipment' ? 'open' : ''; ?>>
                <summary><?= $title; ?></summary>
                    <dl class="wc-details">
                        <?php foreach ($fields as $label => $value): ?>
                            <div>
                                <dt><?= esc($label); ?></dt>
                                <dd><?= esc((string) ($value ?? '') !== '' ? (string) $value : 'Unavailable'); ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
            </details>
        <?php endforeach; ?>
        </aside>

        <?= form_open('admin/weight_correction/edit/' . (int) $order->id, ['id' => 'weight-correction-form']); ?><?= csrf_field() ?>
        <?= form_hidden('order_revision', $revision); ?>
        <section class="wc-card" id="booking-charges">
        <h4>Order Charges</h4>
        <label for="correction-charge-search">Search charges</label>
        <input type="search" id="correction-charge-search" class="form-control wc-charge-search">
        <?php $bookingCharges = array_filter($charges, static function ($charge) {
            return ($charge['source'] ?? '') !== 'weight_correction';
        }); ?>
        <?php if (!$bookingCharges): ?>
            <p>Original charge breakup unavailable.</p>
        <?php endif; ?>
        <?php $selectedExtras = array_column(array_filter($extraInputs, 'is_array'), 'amount', 'id'); ?>
            <div class="wc-table wc-charge-list"><table class="table table-bordered">
                <thead><tr><th class="wc-check">Apply</th><th>Charge</th><th>Amount</th><th>Source</th></tr></thead>
                <tbody>
                <?php foreach ($charges as $key => $charge): ?>
                    <tr data-charge-row>
                        <td class="wc-check"><input type="checkbox" name="saved_charge[<?= esc((string) $key); ?>][apply]" value="1"
                                   aria-label="Apply <?= esc($charge['charge_name'] ?? $charge['name'] ?? $key); ?>"
                                   <?= $chargeInputs[$key]['apply'] ? 'checked' : ''; ?>></td>
                        <td><?= esc($charge['charge_name'] ?? $charge['name'] ?? $key); ?></td>
                        <td><input type="number" min="0" step="0.01" class="form-control wc-input-amount"
                                   name="saved_charge[<?= esc((string) $key); ?>][amount]"
                                   aria-label="Charge amount" value="<?= esc((string) $chargeInputs[$key]['amount']); ?>"></td>
                        <td><?= ($charge['source'] ?? '') === 'weight_correction' ? 'Correction' : 'Booking'; ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php foreach ($chargeOptions as $charge): $chargeId = (int) $charge->id; ?>
                    <tr data-charge-row>
                        <td class="wc-check"><input type="checkbox" data-extra-apply
                            name="extra_charge[<?= $chargeId; ?>][id]" value="<?= $chargeId; ?>"
                            aria-label="Apply <?= esc($charge->name); ?>"
                            <?= isset($selectedExtras[$chargeId]) ? 'checked' : ''; ?>></td>
                        <td><?= esc($charge->name); ?></td>
                        <td><input type="number" min="0.01" step="0.01" class="form-control wc-input-amount"
                            name="extra_charge[<?= $chargeId; ?>][amount]" data-extra-amount aria-label="Charge amount"
                            value="<?= esc((string) ($selectedExtras[$chargeId] ?? '')); ?>"
                            <?= isset($selectedExtras[$chargeId]) ? '' : 'disabled'; ?>></td>
                        <td>Available</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        </section>

        <section class="wc-card" id="correction-fields">
        <h4>Edit Correction <small>(Use comma-separated values for quantity and dimensions when there are multiple package groups.)</small></h4>
        <div class="wc-fields">
            <?php foreach ([
                'total_pkgs' => 'Total Packages', 'qty' => 'Quantity per Group',
                'ndiml' => 'Length (cm)', 'ndimb' => 'Width (cm)', 'ndimh' => 'Height (cm)',
                'oripin' => 'Origin Pincode', 'inv_val' => 'Invoice Value'
            ] as $field => $label): ?>
                <div class="form-group">
                    <label for="correction-<?= $field; ?>"><?= $label; ?></label>
                    <input class="form-control" id="correction-<?= $field; ?>" name="<?= $field; ?>"
                           value="<?= esc((string) $data[$field]); ?>">
                </div>
            <?php endforeach; ?>
        </div>
        </section>
        <section class="wc-card">
        <h4>Order Amount</h4>
        <div id="correction-amounts" aria-live="polite">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= esc($error); ?></div>
        <?php endif; ?>
        <?php if ($preview || $error === ''): ?>
            <table class="table table-bordered">
                <thead><tr><th>Order Amount</th><th>Current</th><th>Revised</th></tr></thead>
                <tbody>
                <?php foreach (['cweight' => 'Charged Weight (kg)', 'freight' => 'Freight', 'fsc' => 'Fuel', 'gst' => 'GST', 'lastpay' => 'Payable'] as $key => $label): ?>
                    <?php $current = (float) ($key === 'lastpay' && (float) $order->lastpay === 0.0 ? $order->total : $order->$key); ?>
                    <tr><td><?= $label; ?></td><td><?= number_format($current, 2); ?></td><td><?= number_format($preview[$key] ?? $current, 2); ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
            <?php if ($preview): ?>
            <?php foreach (['charge_difference' => 'Saved and additional charges', 'wallet_difference' => 'Total payable'] as $key => $label): ?>
                <?php $difference = $preview[$key]; ?>
                <p><?= $label; ?> <?= $difference === 0.0
                    ? 'stay the same.'
                    : ($difference < 0 ? 'decrease by ' : 'increase by ') . '&#8377;' . number_format(abs($difference), 2) . '.'; ?></p>
            <?php endforeach; ?>
        <?php endif; ?>
        </div>
        <div class="wc-actions">
        <button type="submit" name="action" value="save" class="btn btn-success">Update</button>
        <?= anchor('admin/weight_correction', 'Back to List', ['class' => 'btn btn-default']); ?>
        </div>
        </section>
        <?= form_close(); ?>
        </div>
    </div>
</div>
<script>
(function () {
    document.querySelectorAll('.wc-nav a').forEach(function (link) {
        link.addEventListener('click', function () {
            const section = document.getElementById(link.hash.slice(1));
            if (section && section.tagName === 'DETAILS') section.open = true;
        });
    });
    const form = document.getElementById('weight-correction-form');
    const amounts = document.getElementById('correction-amounts');
    let previewTimer;
    let previewVersion = 0;
    let previewBusy = false;
    let previewPending = false;
    function refreshAmounts() {
        const version = ++previewVersion;
        clearTimeout(previewTimer);
        previewTimer = setTimeout(async function () {
            if (previewBusy) { previewPending = true; return; }
            previewBusy = true;
            const updateButton = form.querySelector('button[value="save"]');
            if (updateButton) updateButton.disabled = true;
            const data = new FormData(form);
            data.set('action', 'preview');
            try {
                const response = await fetch(form.action, {method: 'POST', body: data});
                const token = response.headers.get('X-CSRF-Token');
                if (token) {
                    csrfHash = token;
                    Array.from(form.elements).filter(function(field){return field.name===csrfName;}).forEach(function(field){field.value=token;});
                }
                if (!response.ok) throw new Error('Preview failed');
                const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                const updated = page.getElementById('correction-amounts');
                if (!updated) throw new Error('Preview unavailable');
                if (version === previewVersion) amounts.replaceChildren(...updated.childNodes);
            } catch (error) {
                if (version === previewVersion) amounts.textContent = 'Could not refresh revised amounts.';
            } finally {
                previewBusy = false;
                if (updateButton) updateButton.disabled = false;
                if (previewPending) { previewPending = false; refreshAmounts(); }
            }
        }, 300);
    }
    form.addEventListener('input', function (event) {
        if (event.target.id !== 'correction-charge-search') refreshAmounts();
    });
    form.addEventListener('change', refreshAmounts);
    form.addEventListener('submit', function () {
        previewVersion++;
        clearTimeout(previewTimer);
    });
    form.addEventListener('change', function (event) {
        if (!event.target.matches('[data-extra-apply]')) return;
        const amount = event.target.closest('tr').querySelector('[data-extra-amount]');
        amount.disabled = !event.target.checked;
        if (event.target.checked) amount.focus();
        refreshAmounts();
    });
    const search = document.getElementById('correction-charge-search');
    search.addEventListener('input', function () {
        const query = search.value.trim().toLowerCase();
        document.querySelectorAll('[data-charge-row]').forEach(function (row) {
            row.hidden = !row.cells[1].textContent.toLowerCase().includes(query);
        });
    });
})();
</script>
