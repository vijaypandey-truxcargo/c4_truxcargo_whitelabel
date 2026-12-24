<div id="vendor-validation" class="text-danger" role="alert" tabindex="-1" hidden>
    <strong>Please correct the following before saving:</strong>
    <ul></ul>
</div>
<script>
(function () {
    var summary = document.getElementById('vendor-validation');
    var form = summary.closest('form');
    var attempted = false;

    function validate() {
        var messages = [];
        var hasMinimum = false;
        form.querySelectorAll('input[name], select[name], textarea[name]').forEach(function (field) {
            var value = field.value.trim();
            var group = field.closest('.form-group');
            var label = group && group.querySelector('label');
            var name = field.getAttribute('aria-label') || (label && label.textContent.replace('*', '').trim()) || field.name;
            if (field.required && !value) {
                messages.push(name + ' is required.');
            } else if (field.name.endsWith('_divisor') && (field.validity.badInput || (value && !/^\d{4}$/.test(value)))) {
                messages.push(name + ' must be exactly 4 digits.');
            } else if (/_min_(weight|freight)$/.test(field.name)) {
                if (value) hasMinimum = true;
                var format = field.name.endsWith('_weight') ? /^\d{1,8}(?:\.\d{1,2})?$/ : /^\d{1,9}(?:\.\d{1,2})?$/;
                if (field.validity.badInput || (value && !format.test(value))) {
                    messages.push(name + ' must be a non-negative number with up to two decimal places and at most ' +
                        (field.name.endsWith('_weight') ? '8' : '9') + ' digits before the decimal.');
                }
            } else if (!field.validity.valid) {
                messages.push(name + ': ' + field.validationMessage);
            }
        });
        if (!hasMinimum) messages.push('Enter Minimum Weight or Min Freight for at least one service (Surface, DP or APEX).');
        var list = summary.querySelector('ul');
        list.textContent = '';
        messages.forEach(function (message) {
            var item = document.createElement('li');
            item.textContent = message;
            list.appendChild(item);
        });
        summary.hidden = messages.length === 0;
        return summary.hidden;
    }

    form.noValidate = true;
    form.addEventListener('submit', function (event) {
        attempted = true;
        if (!validate()) {
            event.preventDefault();
            summary.focus();
        }
    });
    function refresh() { if (attempted) validate(); }
    form.addEventListener('input', refresh);
    if (window.jQuery) jQuery(form).on('change', refresh);
    else form.addEventListener('change', refresh);
})();
</script>
