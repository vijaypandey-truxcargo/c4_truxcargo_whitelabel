<script>
function validate(form) {
    return confirm('Do you really want to delete this Sales Pincode record ?');
}
</script>

<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <div style="margin-bottom:15px; width:100%; display:flex; justify-content:space-between; align-items:center;">
            <h3 class="pull-left"><?= $page_title;?></h3>

            <!-- RIGHT SIDE BUTTONS -->
            <div style="display:flex; align-items:center; gap:10px;">

                    <button id="exportBtn" type="button" class="btn btn-success">
                        Export All
                    </button>
                <?= form_close(); ?>
            </div>
        </div>
        <div class="clearfix"></div> 
        <!-- ERROR MESSAGE -->
        <div class="row"> 
            <div class="col-lg-12">
                <?php
                $error = session()->getFlashdata('error');
                $error_class = session()->getFlashdata('error_class');
                if ($error): ?>
                    <div class="alert alert-dismissible <?= $error_class; ?>">
                        <strong><?= $error; ?></strong>
                    </div>
                <?php endif; ?>
            </div>
        </div>

            <!-- Import Sales Pincode -->
            <div class="col-md-12" id="importFrm1" style="margin:20px 0 40px">
                <label>Import Sales Pincode</label>

                <div class="col-md-12">
                    <?= form_open_multipart('admin/pincode/import_sales_pincode', ['id' => 'salesPincodeImportForm']); ?><?= csrf_field() ?>
                        <input type="hidden" name="progress_token" id="salesPincodeProgressToken" value="">
                        <div class="col-lg-4">
                            <input type="file" name="file" />
                        </div>
                        <div class="col-lg-8">
                            <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT">
                        </div>
                    <?= form_close(); ?>
                </div>

                <div id="salesPincodeImportProgress" class="sales-pincode-import-progress" style="display:none; margin:12px 15px; width:calc(100% - 30px);">
                    <div id="salesPincodeImportStatus" style="margin-bottom:5px;">Preparing import...</div>
                    <div class="progress sales-pincode-progress-track" style="margin-bottom:0;">
                        <div id="salesPincodeImportProgressBar" class="progress-bar progress-bar-success progress-bar-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="width:0%;">0%</div>
                    </div>
                </div>

                <div class="clearfix"></div><div class="clearfix"></div>

                <!-- Sales Sample Format -->
                <div class="form-group">
                    <label class="control-label">Sample Format (Sales Pincode)</label>
                    <table class="table table-bordered pull-right">
                        <thead>
                            <tr>
                            <th>PINCODE</th> <th>STATE</th> <th>ODA</th> <th>SALE_ZONE</th>
                            <th>SERVICE_CODE</th> <th>ODA KM</th> <th>ODA_ALLOWED_CUS_CODE</th> <th>ODA_BLOCKED_CUS_CODE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>110001</td> <td>DELHI</td> <td>ODA</td> <td>N1</td> <td>PAFEX_ROAD_TIME_CRITICAL</td><td>170</td><td>32987640,32987639</td><td>32987638</td>
                            </tr>
                            <tr>
                              <td>111115</td> <td>HARYANA</td> <td>REGULAR</td> <td>N2</td> <td>PAFEX_DOCUMENTS_TIME_CRITICAL</td><td></td><td></td><td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Search -->
            <div class="bs-example4" data-example-id="contextual-table">
                <div class="clearfix"></div>

                <?= form_open('admin/pincode/sales_pincode',['method'=>'get']); ?>
                    <div class="col-lg-4">
                        <input type="text" name="pincode" value="<?= esc($search ?? ''); ?>" placeholder="Search Sales Pincode" class="form-control" required="required">
                    </div>
                    <div class="col-lg-4">
                        <input type="submit" name="submit" value="Search" class="btn btn-danger">
                         <a href="<?= site_url('admin/pincode/sales_pincode'); ?>" class="btn btn-default">Reset</a>
                    </div>
                <?= form_close(); ?>

                <!-- List -->
                <table class="table" id="pincode_table">
                    <thead>
                        <tr>
                            <th>#</th><th>Pincode</th><th>State</th><th>ODA</th><th>Sale Zone</th><th>Service Code</th>
                            <th>ODA Allowed</th><th>ODA Blocked</th><th style="min-width:150px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (empty($count)) $count = 0;
                        $serviceMap = [];
                        foreach ($service as $s) $serviceMap[$s->id] = $s->code;
                        $customerMap = [];
                        foreach ($customer_list as $customer) {
                            $customerName = trim($customer->first ?? '') ?: $customer->userName;
                            $customerMap[(string) $customer->id] = trim(($customer->code ? $customer->code . ' - ' : '') . $customerName);
                        }
                        foreach ($code as $key): $count++;
                            $rowAllowedIds = json_decode($key->oda_allowed_customers ?? '[]', true);
                            $rowBlockedIds = json_decode($key->oda_blocked_customers ?? '[]', true);
                            $rowAllowedIds = is_array($rowAllowedIds) ? $rowAllowedIds : [];
                            $rowBlockedIds = is_array($rowBlockedIds) ? $rowBlockedIds : [];
                            $rowAllowedNames = [];
                            foreach ($rowAllowedIds as $customerId) {
                                $rowAllowedNames[] = $customerMap[(string) $customerId] ?? ('Customer ID: ' . $customerId);
                            }
                            $rowBlockedNames = [];
                            foreach ($rowBlockedIds as $customerId) {
                                $rowBlockedNames[] = $customerMap[(string) $customerId] ?? ('Customer ID: ' . $customerId);
                            }
                        ?>
                        <tr class="active">
                            <td><?= $count; ?></td>
                            <td><?= esc($key->pincode); ?></td>
                            <td><?= esc($key->state); ?></td>
                            <td><?= in_array(strtoupper((string)$key->oda), ['1','Y','YES','ODA'], true) ? 'Yes' : 'No'; ?></td>
                            <td><?= esc($key->sale_zone ?? ''); ?></td>
                            <td><?= esc($serviceMap[$key->service_id] ?? ''); ?></td>
                            <td>
                                <button type="button" class="btn btn-info btn-xs view-oda-customers"
                                    data-title="ODA Allowed Customers - <?= esc($key->pincode); ?>"
                                    data-customers="<?= htmlspecialchars(json_encode($rowAllowedNames), ENT_QUOTES, 'UTF-8'); ?>">View</button>
                            </td>
                            <td>
                                <button type="button" class="btn btn-info btn-xs view-oda-customers"
                                    data-title="ODA Blocked Customers - <?= esc($key->pincode); ?>"
                                    data-customers="<?= htmlspecialchars(json_encode($rowBlockedNames), ENT_QUOTES, 'UTF-8'); ?>">View</button>
                            </td>
                            <td>
                                <?php if(in_array('Add Pincode', $GLOBALS['permission'])): ?>
                                    <div class="sales-pincode-actions">
                                        <button type="button" class="btn btn-primary btn-xs edit-oda-customers"
                                            data-id="<?= (int) $key->id; ?>"
                                            data-pincode="<?= esc($key->pincode); ?>"
                                            data-allowed="<?= htmlspecialchars(json_encode(array_map('strval', $rowAllowedIds)), ENT_QUOTES, 'UTF-8'); ?>"
                                            data-blocked="<?= htmlspecialchars(json_encode(array_map('strval', $rowBlockedIds)), ENT_QUOTES, 'UTF-8'); ?>">Edit ODA</button>
                                        <?= form_open('admin/pincode/delete_sales_pincode', ['onsubmit' => 'return validate(this);']); ?><?= csrf_field() ?>
                                            <?= form_hidden('id', $key->id); ?>
                                            <?= form_submit(['name' => 'submit', 'value' => 'X', 'class' => 'btn btn-danger btn-xs']); ?>
                                        <?= form_close(); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?= $links; ?>

                <?php if(in_array('Add Pincode', $GLOBALS['permission'])): ?>
                <div class="modal fade oda-customer-modal" id="odaCustomersModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <?= form_open('admin/pincode/update_sales_pincode_oda'); ?><?= csrf_field() ?>
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title">ODA Customers - <span id="odaModalPincode"></span></h4>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" id="odaModalRecordId" value="">
                                    <div class="form-group">
                                        <label>ODA Allowed Customers</label>
                                        <select name="oda_allowed_customers[]" class="form-control oda-customer-select" multiple>
                                            <option value="all">Select All</option>
                                            <?php foreach ($customer_list as $customer): $customerName = trim($customer->first ?? '') ?: $customer->userName; $label = trim(($customer->code ? $customer->code . ' - ' : '') . $customerName); ?>
                                                <option value="<?= (int) $customer->id; ?>"><?= esc($label); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>ODA Blocked Customers</label>
                                        <select name="oda_blocked_customers[]" class="form-control oda-customer-select" multiple>
                                            <option value="all">Select All</option>
                                            <?php foreach ($customer_list as $customer): $customerName = trim($customer->first ?? '') ?: $customer->userName; $label = trim(($customer->code ? $customer->code . ' - ' : '') . $customerName); ?>
                                                <option value="<?= (int) $customer->id; ?>"><?= esc($label); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            <?= form_close(); ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="modal fade oda-customer-view-modal" id="odaCustomerViewModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <h4 class="modal-title" id="odaCustomerViewTitle"></h4>
                            </div>
                            <div class="modal-body">
                                <div id="odaCustomerViewEmpty">No customer assigned.</div>
                                <input type="search" id="odaCustomerViewSearch" class="form-control" placeholder="Search customer by code or name" style="display:none; margin-bottom:12px;">
                                <div id="odaCustomerViewNoResults" style="display:none;">No matching customer found.</div>
                                <ul id="odaCustomerViewList" style="margin:0; padding-left:20px;"></ul>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('exportBtn').addEventListener('click', function() {
        window.location.href = "<?= site_url('admin/export/export_sales_pincode'); ?>";
    });
</script>
<style>
    .sales-pincode-progress-track { height:20px; overflow:hidden; position:relative; background-color:#f1f1f1; }
    .sales-pincode-progress-track:after {
        content:''; position:absolute; top:0; bottom:0; left:-22%; width:22%; pointer-events:none;
        background:linear-gradient(90deg, transparent, rgba(214,106,106,.35), rgba(182,59,59,.85), transparent);
        animation:salesPincodeProgressSweep 1.8s linear infinite;
    }
    @keyframes salesPincodeProgressSweep { from { transform:translateX(0); } to { transform:translateX(560%); } }
    #example .modal { text-align: left; }
    #example_wrapper #example {
        width: 100% !important;
        table-layout: auto !important;
    }
    #example th, #example td { white-space: nowrap; }
    #example th:last-child, #example td:last-child { text-align: right; }
    #example .view-oda-customers { margin: 2px 4px 2px 0; }
    #example .sales-pincode-actions { display: flex; justify-content: flex-end; align-items: center; gap: 6px; }
    #example .sales-pincode-actions form { display: inline-block; margin: 0; }
    .oda-customer-select + .select2-container { width: 100% !important; }
    .oda-customer-modal .modal-dialog { margin: 15px auto; height: calc(100vh - 30px); }
    .oda-customer-modal .modal-content { display: flex; flex-direction: column; max-height: 100%; }
    .oda-customer-modal .modal-body { min-height: 0; overflow-y: auto; }
    .oda-customer-view-modal .modal-dialog { margin: 15px auto; height: calc(100vh - 30px); }
    .oda-customer-view-modal .modal-content { display: flex; flex-direction: column; max-height: 100%; }
    .oda-customer-view-modal .modal-body { min-height: 0; overflow-y: auto; }
    .oda-customer-select + .select2-container .select2-selection--multiple { min-height: 38px; max-height: 145px; overflow-y: auto; }
    .oda-customer-select + .select2-container .select2-selection__rendered { max-height: 135px; overflow-y: auto !important; }
</style>
<script>
$(document).on('shown.bs.modal', '.modal', function () {
    var $modal = $(this);
    $modal.find('.oda-customer-select').each(function () {
        var $select = $(this);
        if ($select.hasClass('select2-hidden-accessible')) $select.select2('destroy');
        $select.select2({ width: '100%', dropdownParent: $modal });
        $select.off('select2:select.odaSelectAll').on('select2:select.odaSelectAll', function (event) {
            var $otherSelect = $modal.find('.oda-customer-select').not($select);
            if (event.params.data.id !== 'all') {
                var selectedId = String(event.params.data.id);
                var otherValues = ($otherSelect.val() || []).filter(function (value) {
                    return String(value) !== selectedId;
                });
                $otherSelect.val(otherValues).trigger('change.select2');
                return;
            }
            var customerIds = [];
            $select.find('option').each(function () {
                if (this.value && this.value !== 'all') customerIds.push(this.value);
            });
            $otherSelect.val(null).trigger('change.select2');
            $select.val(customerIds).trigger('change.select2');
        });
    });
});
$(document).on('click', '.edit-oda-customers', function () {
    var $button = $(this);
    var $modal = $('#odaCustomersModal');
    $('#odaModalRecordId').val($button.attr('data-id'));
    $('#odaModalPincode').text($button.attr('data-pincode'));
    try {
        $modal.find('[name="oda_allowed_customers[]"]').val(JSON.parse($button.attr('data-allowed') || '[]')).trigger('change');
        $modal.find('[name="oda_blocked_customers[]"]').val(JSON.parse($button.attr('data-blocked') || '[]')).trigger('change');
    } catch (e) {
        $modal.find('.oda-customer-select').val(null).trigger('change');
    }
    $modal.modal('show');
});
$(document).on('click', '.view-oda-customers', function () {
    var $button = $(this);
    var names = [];
    try { names = JSON.parse($button.attr('data-customers') || '[]'); } catch (e) { names = []; }
    var $list = $('#odaCustomerViewList').empty();
    $('#odaCustomerViewTitle').text($button.attr('data-title') || 'ODA Customers');
    $('#odaCustomerViewSearch').val('').toggle(!!names.length);
    $('#odaCustomerViewNoResults').hide();
    if (names.length) {
        $('#odaCustomerViewEmpty').hide();
        $.each(names, function (_, name) { $('<li>').text(name).appendTo($list); });
    } else {
        $('#odaCustomerViewEmpty').show();
    }
    $('#odaCustomerViewModal').modal('show');
});
$(document).on('input', '#odaCustomerViewSearch', function () {
    var query = $(this).val().toLowerCase().trim();
    var visibleCount = 0;
    $('#odaCustomerViewList li').each(function () {
        var matches = $(this).text().toLowerCase().indexOf(query) !== -1;
        $(this).toggle(matches);
        if (matches) visibleCount++;
    });
    $('#odaCustomerViewNoResults').toggle(visibleCount === 0);
});

$(function () {
    var $form = $('#salesPincodeImportForm');
    if (!$form.length) return;
    $form.on('submit', function (event) {
        event.preventDefault();
        var form = this;
        var fileInput = form.querySelector('input[type="file"]');
        if (!fileInput || !fileInput.files.length) {
            alert('Please choose a CSV file first.');
            return;
        }

        var token = '';
        if (window.crypto && window.crypto.getRandomValues) {
            var bytes = new Uint8Array(16);
            window.crypto.getRandomValues(bytes);
            token = Array.prototype.map.call(bytes, function (b) { return ('0' + b.toString(16)).slice(-2); }).join('');
        } else {
            token = (Date.now().toString(16) + Math.random().toString(16).slice(2)).padEnd(32, '0').slice(0, 32);
        }
        $('#salesPincodeProgressToken').val(token);
        $('#salesPincodeImportProgress').show();
        $('#salesPincodeImportStatus').text('Uploading CSV...');
        $('#salesPincodeImportProgressBar').css('width', '0%').text('0%');
        $(form).find(':submit').prop('disabled', true);

        var xhr = new XMLHttpRequest();
        var formData = new FormData(form);
        // FormData(form) does not include the clicked submit button, but the
        // controller uses this field to start the import.
        formData.append('importSubmit', '1');
        var completed = false;
        var progressUrl = "<?= site_url('admin/pincode/sales_pincode_import_progress'); ?>/" + token;

        function pollProgress() {
            if (completed) return;
            $.ajax({ url: progressUrl, dataType: 'json', cache: false }).done(function (progress) {
                if (progress && progress.status === 'processing') {
                    var percent = Math.max(0, Math.min(100, parseInt(progress.percent, 10) || 0));
                    $('#salesPincodeImportStatus').text('Importing rows: ' + progress.processed + ' / ' + progress.total);
                    $('#salesPincodeImportProgressBar').css('width', percent + '%').text(percent + '%');
                } else if (progress && progress.status === 'complete') {
                    $('#salesPincodeImportStatus').text('Import complete. Refreshing results...');
                    $('#salesPincodeImportProgressBar').css('width', '100%').text('100%');
                }
            }).always(function () {
                if (!completed) window.setTimeout(pollProgress, 1000);
            });
        }

        xhr.upload.addEventListener('progress', function (e) {
            if (!e.lengthComputable) return;
            var percent = Math.round((e.loaded / e.total) * 100);
            $('#salesPincodeImportStatus').text('Uploading CSV: ' + percent + '%');
            $('#salesPincodeImportProgressBar').css('width', percent + '%').text(percent + '%');
        });
        xhr.upload.addEventListener('load', function () {
            $('#salesPincodeImportStatus').text('File uploaded. Waiting for import progress...');
            $('#salesPincodeImportProgressBar').css('width', '0%').text('Waiting...');
            pollProgress();
        });
        xhr.addEventListener('load', function () {
            completed = true;
            if (xhr.status >= 200 && xhr.status < 400 && xhr.responseText) {
                $('#salesPincodeImportStatus').text('Import finished. Loading results...');
                $('#salesPincodeImportProgressBar').css('width', '100%').text('100%');
                window.setTimeout(function () {
                    document.open();
                    document.write(xhr.responseText);
                    document.close();
                }, 700);
            } else {
                $('#salesPincodeImportStatus').text('Import request failed. Please try again.');
                $(form).find(':submit').prop('disabled', false);
            }
        });
        xhr.addEventListener('error', function () {
            completed = true;
            $('#salesPincodeImportStatus').text('Network error while importing. Please try again.');
            $(form).find(':submit').prop('disabled', false);
        });
        xhr.open('POST', form.action, true);
        xhr.send(formData);
    });
});
</script>
