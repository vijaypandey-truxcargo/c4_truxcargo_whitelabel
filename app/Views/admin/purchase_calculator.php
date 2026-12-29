<style>
.purchase-page {padding:24px}
.purchase-layout {display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:24px;align-items:start}
.purchase-form,.purchase-card {background:white;border-radius:15px;padding:20px}
.purchase-form {border:1px solid #885dda;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.purchase-form label {display:block;margin:0}.purchase-form .form-control {margin-top:5px;border-radius:7px;width:100%}
.purchase-form .wide {grid-column:1/-1}
.purchase-dim {background:linear-gradient(172deg,rgb(219 32 32 / 71%) 0%,#a32616 23.91%,rgb(204 98 57 / 40%) 97.78%);color:#fff;padding:20px;border:1px solid #7939cc;border-radius:16px}
.purchase-form .purchase-dim label {color:#fff}
.purchase-dim h4 {color:white;margin-top:0}
.purchase-box {display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:8px;margin:10px 0}
.purchase-form .purchase-dim input.form-control {background:transparent !important;color:#fff !important;-webkit-text-fill-color:#fff;border-color:#ffffffa0;}
.purchase-box button {grid-column:1/-1;justify-self:end}.purchase-box:only-child button {display:none}
.purchase-form #add-box {justify-self:center;border-radius:18px}
.purchase-results {padding:15px;border-radius:18px;background:linear-gradient(145deg,#9358cb,#484f9f)}
.purchase-card {margin-bottom:12px;overflow-wrap:anywhere}.purchase-card:last-child {margin-bottom:0}
.purchase-card h4 {margin:0 0 12px}.purchase-card table {margin:0}.purchase-card td:last-child {text-align:right;white-space:nowrap}
@media(max-width:1100px){.purchase-layout{grid-template-columns:1fr}}
@media(max-width:640px){.purchase-page,.purchase-form{padding:12px}.purchase-box{grid-template-columns:repeat(2,minmax(0,1fr))}}
.purchase-customer-picker {position:relative}
#purchase-customers {position:absolute;top:100%;left:0;right:0;z-index:20;max-height:230px;overflow-y:auto;background:#fff;border:1px solid #ccc;border-radius:5px;box-shadow:0 4px 12px #0002}
#purchase-customers [role=option] {padding:7px 12px;cursor:pointer}
#purchase-customers [role=option]:hover,#purchase-customers [aria-selected=true] {background:#edf1ff}
#purchase-customers [hidden],#purchase-customers[hidden] {display:none}
.purchase-form .purchase-dim input[data-volume][readonly] {background:transparent !important;color:#fff}
.purchase-card summary {cursor:pointer;padding:5px 0 10px;font-weight:600}
.purchase-card:has(details[name="purchase-service-breakdown"]) {cursor:pointer}
.purchase-card details table {margin-bottom:14px}
</style>
<div class="master-page clearfix"><div class="purchase-page">
<h3>Purchase Rate Calculator</h3><div class="purchase-layout">
<?= form_open('admin/ratecalculator',['class'=>'purchase-form']) ?><?= csrf_field() ?>
<div class="wide purchase-customer-picker">
<label for="purchase-customer">Customer</label>
<input id="purchase-customer" class="form-control" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="purchase-customers" name="customer_label" placeholder="Search customer code or username" autocomplete="off" required value="<?= esc((string)service('request')->getPost('customer_label')) ?>">
<input type="hidden" name="customer" id="purchase-customer-id">
<div id="purchase-customers" role="listbox" aria-label="Customers" hidden>
<?php foreach ($customers as $c): ?><div role="option" data-divisor="<?= (float)$c->divisor ?>" id="purchase-option-<?= (int)$c->id ?>" data-id="<?= (int)$c->id ?>"><?= esc($c->code.' - '.$c->username) ?></div><?php endforeach; ?>
</div></div>
<script>
(function () {
    var field = document.getElementById('purchase-customer');
    var id = document.getElementById('purchase-customer-id');
    var list = document.getElementById('purchase-customers');
    var options = Array.from(list.children);
    var matches = [], active = -1;
    function close() {
        list.hidden = true;
        field.setAttribute('aria-expanded', 'false');
        field.removeAttribute('aria-activedescendant');
    }
    function sync() {
        var exact = options.find(function (o) { return o.textContent === field.value; });
        id.value = exact ? exact.dataset.id : '';
        id.dataset.divisor = exact ? exact.dataset.divisor : '';
        id.dispatchEvent(new Event('change'));
        field.setCustomValidity(field.value && !exact ? 'Select a customer from the list.' : '');
    }
    function open() {
        var term = field.value.trim().toLowerCase();
        matches = options.filter(function (o) {
            o.hidden = !o.textContent.toLowerCase().includes(term);
            o.removeAttribute('aria-selected');
            return !o.hidden;
        });
        active = -1;
        field.removeAttribute('aria-activedescendant');
        list.hidden = !matches.length;
        field.setAttribute('aria-expanded', String(!list.hidden));
        list.scrollTop = 0;
    }
    function choose(o) {
        field.value = o.textContent;
        sync();
        close();
    }
    field.onfocus = field.onclick = open;
    field.oninput = function () { sync(); open(); };
    field.onblur = close;
    list.onmousedown = function (e) { e.preventDefault(); };
    list.onclick = function (e) { if (e.target.dataset.id) choose(e.target); };
    field.onkeydown = function (e) {
        if (e.key === 'Escape') { close(); return; }
        if (e.key === 'Enter' && !list.hidden && active >= 0) { e.preventDefault(); choose(matches[active]); return; }
        if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
        e.preventDefault();
        if (list.hidden) open();
        if (!matches.length) return;
        if (active >= 0) matches[active].removeAttribute('aria-selected');
        active = e.key === 'ArrowDown' ? Math.min(active + 1, matches.length - 1) : Math.max(0, active - 1);
        matches[active].setAttribute('aria-selected', 'true');
        field.setAttribute('aria-activedescendant', matches[active].id);
        matches[active].scrollIntoView({block:'nearest'});
    };
    sync();
})();
</script>
<?php foreach (['pincode1'=>'Origin Pincode','pincode2'=>'Destination Pincode'] as $key=>$label): ?>
<label><?= $label ?><input class="form-control" name="<?= $key ?>" required pattern="[0-9]{6}" inputmode="numeric" maxlength="6" value="<?= esc((string)service('request')->getPost($key)) ?>"></label>
<?php endforeach; ?>
<label>Payment Mode<select class="form-control" name="mode"><?php foreach (['Prepaid','COD','DOD','DIA','TDD','NFO','CRITICAL ( PASSPORT)','TBB(TOPAY)'] as $mode): ?>
<option <?= service('request')->getPost('mode')===$mode?'selected':'' ?>><?= esc($mode) ?></option><?php endforeach; ?></select></label>
<label>Invoice Value (&#8377;)<input class="form-control" name="invoice" type="number" min="0.01" step="0.01" required value="<?= esc((string)service('request')->getPost('invoice')) ?>"></label>
<label id="purchase-cod">COD Amount (&#8377;)<input class="form-control" name="cod_amount" type="number" min="0" step="0.01" value="<?= esc((string)(service('request')->getPost('cod_amount') ?? 0)) ?>"></label>
<section class="wide purchase-dim"><h4>Dimensions in cms</h4><div id="purchase-boxes">
<?php foreach ((array)(service('request')->getPost('count') ?: [1]) as $i=>$qty): ?><div class="purchase-box">
<?php foreach (['weight'=>'Actual Weight','count'=>'Qty','length'=>'Length','height'=>'Height','width'=>'Width'] as $key=>$label): ?>
<label><?= $label ?><input name="<?= $key ?>[]" class="form-control" type="number" min="<?= $key==='count'?'1':'0.001' ?>" step="<?= $key==='count'?'1':'any' ?>" required value="<?= esc((string)(service('request')->getPost($key)[$i] ?? ($key==='count'?1:''))) ?>"></label>
<?php endforeach; ?><label>Est. Vol. Wgt. (kg)<input class="form-control" data-volume readonly></label><button type="button" class="btn btn-default">Remove</button></div><?php endforeach; ?>
</div></section>
<button type="button" id="add-box" class="wide btn btn-danger">+ Add More</button>
<label><input type="checkbox" name="insurance" value="Yes" <?= service('request')->getPost('insurance')==='Yes'?'checked':'' ?>> Insurance</label>
<label><input type="checkbox" name="abd" value="Yes" <?= service('request')->getPost('abd')==='Yes'?'checked':'' ?>> Appointment delivery</label>
<button class="btn btn-success">Calculate</button><a class="btn btn-default" href="<?= site_url('admin/ratecalculator') ?>">Reset</a>
<?= form_close() ?>
<?php if ($submitted): ?><section class="purchase-results" aria-label="Vendor purchase rates">
<?php if (!$results): ?><div class="purchase-card"><?= esc($error ?: 'No assigned service has a sales rate for this route.') ?></div><?php endif; ?>
<?php foreach ($results as $result): ?><article class="purchase-card"><?php if (isset($result['sale'])): $sale=$result['sale']; ?>
<details name="purchase-service-breakdown"><summary><?= esc($result['name']) ?> &mdash; Customer price (incl. GST) &#8377;<?= number_format($sale['grand_total'],2) ?></summary>
<table class="table" aria-label="Customer price breakdown"><tbody>
<tr><td>Service Volumetric Weight (Divisor <?= esc($result['divisor']) ?>)</td><td><?= number_format($result['volumetric_weight'],2) ?> kg</td></tr>
<tr><td>Charged Weight</td><td><?= (float)$sale['charged_weight'] ?> kg</td></tr>
<tr><td>Freight</td><td>&#8377;<?= number_format($sale['freight'],2) ?></td></tr>
<?php foreach ($sale['charges'] as $charge): ?><tr><td><?= esc($charge['label']) ?></td><td>&#8377;<?= number_format($charge['amount'],2) ?></td></tr><?php endforeach; ?>
<tr><td>Fuel Surcharge</td><td>&#8377;<?= number_format($sale['fuel_charge'],2) ?></td></tr>
<?php if ($sale['cod_charge'] > 0): ?><tr><td>COD</td><td>&#8377;<?= number_format($sale['cod_charge'],2) ?></td></tr><?php endif; ?>
<tr><td>GST</td><td>&#8377;<?= number_format($sale['gst'],2) ?></td></tr>
<tr><th>Grand Total</th><td><strong>&#8377;<?= number_format($sale['grand_total'],2) ?></strong></td></tr>
</tbody></table></details>
<?php else: ?><h4><?= esc($result['name']) ?></h4><?php endif; ?>
<?php if (!$result['rows'] && !$result['unpriced']): ?><p><?= esc($result['message']) ?></p><?php else: ?>
<table class="table"><thead><tr><th>Rank</th><th>Vendor account</th><th class="text-right">Purchase cost</th></tr></thead><tbody>
<?php foreach ($result['rows'] as $i=>$row): $v=$row['vendor']; ?>
<tr><td>L<?= $i+1 ?></td><td><?= esc($v->name.' - '.$v->code) ?><?= $row['dtdc']?' (subject to serviceability)':'' ?></td><td>&#8377;<?= number_format($row['cost'],2) ?></td></tr>
<?php endforeach; ?>
<?php foreach ($result['unpriced'] as $entry): $v=$entry['vendor']; ?>
<tr><td>&mdash;</td><td><?= esc($v->name.' - '.$v->code) ?></td><td><?= esc($entry['reason']) ?></td></tr>
<?php endforeach; ?></tbody></table><?php endif; ?></article><?php endforeach; ?></section><?php endif; ?>
</div></div></div>
<script>
(function () {
    var breakdowns = document.querySelectorAll('.purchase-results details[name="purchase-service-breakdown"]');
    breakdowns.forEach(function (current) {
        current.closest('.purchase-card').addEventListener('click', function (event) {
            if (event.target.closest('summary, a, button, input, select, textarea, label')) return;
            var selection = window.getSelection();
            if (selection && !selection.isCollapsed) return;
            current.open = !current.open;
        });
        current.addEventListener('toggle', function () {
            if (!current.open) return;
            breakdowns.forEach(function (other) {
                if (other !== current && other.open) other.open = false;
            });
        });
    });
    var payment = document.querySelector('.purchase-form select[name="mode"]');
    function toggleCod() {
        document.getElementById('purchase-cod').style.display = payment.value === 'COD' ? 'block' : 'none';
    }
    payment.addEventListener('change', toggleCod);
    toggleCod();
    var boxes = document.getElementById('purchase-boxes');
    var customerId = document.getElementById('purchase-customer-id');
    function updateVolumes() {
        var divisor = Number(customerId.dataset.divisor);
        boxes.querySelectorAll('.purchase-box').forEach(function (box) {
            var volume = ['length','width','height','count'].reduce(function (product, key) {
                return product * Math.max(0, Number(box.querySelector('[name="' + key + '[]"]').value));
            }, 1);
            box.querySelector('[data-volume]').value = divisor > 0 && volume > 0 ? (volume / divisor).toFixed(2) : '';
        });
    }
    boxes.addEventListener('input', updateVolumes);
    customerId.addEventListener('change', updateVolumes);
    updateVolumes();
    document.getElementById('add-box').onclick = function () {
        var group = boxes.firstElementChild.cloneNode(true);
        group.querySelectorAll('input').forEach(function (field) { field.value = field.name === 'count[]' ? 1 : ''; });
        boxes.appendChild(group);
    };
    boxes.onclick = function (event) {
        if (event.target.tagName === 'BUTTON' && boxes.children.length > 1) event.target.closest('.purchase-box').remove();
    };
})();
</script>
