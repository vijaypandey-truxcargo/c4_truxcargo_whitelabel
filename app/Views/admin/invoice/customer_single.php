<?php
    $invoice_date = !empty($filters['invoice_date']) ? $filters['invoice_date'] : $today;
    $due_date = !empty($filters['due_date']) ? $filters['due_date'] : $today;
    $from_date = !empty($filters['from_date']) ? $filters['from_date'] : '';
    $till_date = !empty($filters['till_date']) ? $filters['till_date'] : '';
    $invoice_no = !empty($filters['invoice_no']) ? $filters['invoice_no'] : '';
    $note = !empty($filters['note']) ? $filters['note'] : '';
    $selected_login = !empty($filters['login_id']) ? $filters['login_id'] : '';
    $selected_service = !empty($filters['service_id']) ? $filters['service_id'] : '';
    $selected_vendor = !empty($filters['vendor_id']) ? $filters['vendor_id'] : '';
    $selected_product = !empty($filters['product']) ? $filters['product'] : '';
    $selected_service_code = $selected_service_name = '';
    foreach($services as $service){
        if($selected_service == $service->id){
            $selected_service_code = $service->code;
            $selected_service_name = $service->name;
            break;
        }
    }
    $selected_vendor_code = $selected_vendor_name = '';
    foreach($vendors as $vendor){
        if($selected_vendor == $vendor->id){
            $selected_vendor_code = $vendor->code;
            $selected_vendor_name = $vendor->name;
            break;
        }
    }
    $customer_code = !empty($selected_customer->code) ? $selected_customer->code : '';
    $customer_name = !empty($selected_customer)
        ? trim(
            (isset($selected_customer->first) ? $selected_customer->first : '').' '.
            (isset($selected_customer->last) ? $selected_customer->last : '')
        )
        : '';
    $grand_total = 0;
?>
<style>
    .invoice-customer-page{color:#27313f}
    .invoice-customer-tabs{display:flex;width:640px;max-width:100%;margin:0 0 10px;border:1px solid #cdd4df;background:#fff}
    .invoice-customer-tabs a{flex:1;text-align:center;padding:8px 10px;color:#111;background:#fff;font-size:15px;font-weight:600;line-height:19px;border-right:1px solid #cdd4df;text-decoration:none}
    .invoice-customer-tabs .fa{font-size:14px;margin-right:5px}
    .invoice-customer-tabs a:last-child{border-right:0}
    .invoice-customer-tabs a:hover{background:#f5f7fa;color:#111}
    .invoice-customer-tabs a.active{background:#0b7d0d;color:#fff}
    .invoice-title{font-size:24px;margin:0 0 8px;color:#3f4650;border-bottom:3px solid #102f9a;padding-bottom:5px}
    .invoice-panel{display:grid;grid-template-columns:440px minmax(0,1fr);gap:14px;background:#fff;border:1px solid #e1e6ef;box-shadow:0 2px 8px rgba(31,45,61,.08);padding:12px;min-height:420px}
    .invoice-sidebar{background:#edf7ff;border:1px solid #d9ebfb;padding:14px 14px 10px}
    .invoice-main{border:1px solid #e3e7ee;background:#fff;padding:12px;overflow-x:auto}
    .invoice-row{display:grid;grid-template-columns:116px minmax(0,1fr);align-items:flex-start;gap:9px;margin-bottom:12px}
    .invoice-row label{font-size:13px;font-weight:600;line-height:18px;margin:0;text-transform:uppercase;color:#27313f}
    .invoice-row .required{color:#e11d2e}
    .invoice-row .split{display:grid;grid-template-columns:125px minmax(170px,1fr);gap:6px}
    .invoice-row .customer-split{position:relative}
    .invoice-row .customer-split #singleCustomerName{padding-right:34px}
    .invoice-control{height:31px;border:1px solid #b9cbe8;border-radius:2px;padding:4px 8px;width:100%;font-size:14px;background:#fff;color:#26313d}
    .invoice-control:focus{border-color:#4d8dff;box-shadow:0 0 0 2px rgba(77,141,255,.12);outline:0}
    textarea.invoice-control{height:66px;resize:vertical}
    .invoice-control[readonly], .invoice-control:disabled{background:#eef2f6;color:#56616f}
    .customer-search-wrap{position:relative}
    .customer-suggestions{display:none;position:absolute;z-index:1000;top:100%;left:0;width:310px;max-height:230px;overflow-y:auto;margin:2px 0 0;padding:0;list-style:none;background:#fff;border:1px solid #b9cbe8;box-shadow:0 4px 10px rgba(31,45,61,.16)}
    .customer-suggestions li{padding:7px 9px;cursor:pointer;border-bottom:1px solid #edf1f5;font-size:13px}
    .customer-suggestions li:last-child{border-bottom:0}
    .customer-suggestions li:hover{background:#edf7ff}
    .customer-suggestions .no-result{cursor:default;color:#777}
    .lookup-wrap{position:relative}
    .lookup-suggestions{display:none;position:absolute;z-index:1000;top:100%;left:0;width:310px;max-height:230px;overflow-y:auto;margin:2px 0 0;padding:0;list-style:none;background:#fff;border:1px solid #b9cbe8;box-shadow:0 4px 10px rgba(31,45,61,.16)}
    .lookup-suggestions li{padding:7px 9px;cursor:pointer;border-bottom:1px solid #edf1f5;font-size:13px}
    .lookup-suggestions li:last-child{border-bottom:0}
    .lookup-suggestions li:hover{background:#edf7ff}
    .lookup-suggestions .no-result{cursor:default;color:#777}
    .customer-reset{position:absolute;right:1px;top:0;height:31px;width:32px;padding:0;border:0;background:transparent;color:#1675b9;font-size:20px;line-height:31px;text-align:center;z-index:2}
    .customer-reset:hover,.customer-reset:focus{color:#0b4f80;outline:0}
    .invoice-search-btn{float:right;background:#ffc107;border:1px solid #d7a000;color:#111;padding:6px 15px;font-size:15px;font-weight:600}
    .invoice-create-btn{background:#4d8dff;border:1px solid #3f7ee5;color:#fff;padding:7px 13px;font-size:15px;font-weight:600;float:right;margin-top:6px}
    .invoice-meta{display:grid;grid-template-columns:150px minmax(220px,1fr) 100px minmax(220px,1fr);gap:12px 14px;align-items:start}
    .invoice-meta label{font-size:13px;font-weight:600;text-transform:uppercase;margin-top:6px;color:#27313f}
    .invoice-count{display:inline-block;border:1px solid #27313f;padding:4px 7px;font-size:14px;font-weight:600;margin:16px 0 0;background:#fff}
    .invoice-count.dark{background:#111;color:#fff;border-color:#111;margin-top:8px}
    .invoice-table-wrap{border-top:3px solid #102f9a;margin-top:0;min-width:1050px}
    .invoice-table{width:100%;font-size:14px;margin-bottom:0}
    .invoice-table th{font-size:13px;font-weight:700;text-transform:uppercase;background:#f6f8fb;color:#303946;border-bottom:1px solid #dde3ec!important}
    .invoice-table th,.invoice-table td{padding:8px 9px!important;vertical-align:top!important;border-color:#edf1f5!important}
    .invoice-table tbody tr:hover td{background:#fbfcfe}
    .invoice-table input[type="checkbox"]{width:19px;height:19px;margin:0;vertical-align:middle}
    .invoice-total-row td{border-top:1px solid #dfe5ee!important;font-weight:700;background:#fbfcfe}
    .invoice-empty{height:54px;color:#777}
    @media(max-width:1100px){
        .invoice-panel{grid-template-columns:1fr}
        .invoice-meta{grid-template-columns:145px 1fr}
    }
    @media(max-width:640px){
        .invoice-customer-tabs{width:100%}
        .invoice-customer-tabs a{flex:1;font-size:13px;padding:8px 6px}
        .invoice-title{font-size:22px}
        .invoice-row{grid-template-columns:1fr}
        .invoice-row .split{grid-template-columns:1fr}
        .invoice-meta{grid-template-columns:1fr}
    }
</style>

<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs invoice-customer-page">
            <?php echo view('admin/invoice/customer_tabs',['active_tab'=>$active_tab]); ?>

            <?php
                $error = session()->getFlashdata('error');
                $error_class = session()->getFlashdata('error_class');
                if($error):
            ?>
                <div class="alert alert-dismissible <?= $error_class;?>">
                    <strong><?= $error;?></strong>
                </div>
            <?php endif;?>

            <?= form_open('admin/invoice_customer/customer_single', array('id'=>'singleInvoiceForm', 'autocomplete'=>'off')) ?><?= csrf_field() ?>
                <h3 class="invoice-title">ADD INVOICE</h3>
                <div class="invoice-panel">
                    <div class="invoice-sidebar">
                        <div class="invoice-row">
                            <label>CUSTOMER <span class="required">*</span></label>
                            <div class="split customer-split">
                                <div class="customer-search-wrap">
                                    <input type="text" id="customerSearch" class="invoice-control"
                                           value="<?= esc($customer_code);?>"
                                           placeholder="Type min. 3 characters" autocomplete="off">
                                    <input type="hidden" name="login_id" id="singleCustomer"
                                           value="<?= esc($selected_login);?>">
                                    <ul id="customerSuggestions" class="customer-suggestions"></ul>
                                </div>
                                <input type="text" id="singleCustomerName" class="invoice-control"
                                       value="<?= esc($customer_name);?>" readonly>
                                <button type="button" id="resetSingleCustomer" class="customer-reset"
                                        title="Reset customer" aria-label="Reset customer">
                                    &#8634;
                                </button>
                            </div>
                        </div>

                        <div class="invoice-row">
                            <label>BILLING<br>COMPANY <span class="required">*</span></label>
                            <input type="text" class="invoice-control" value="<?= esc($billing_company);?>" readonly>
                        </div>

                        <div class="invoice-row">
                            <label>BANK<br>DETAILS</label>
                            <select name="bank_detail" class="invoice-control">
                                <option value="<?= esc($bank_label);?>"><?= esc($bank_label);?></option>
                            </select>
                        </div>

                        <?php /*
                        <div class="invoice-row">
                            <label>INVOICE<br>RANGE <span class="required">*</span></label>
                            <select name="title" class="invoice-control">
                                <option value="<?= esc($invoice_title);?>"><?= esc($wconfig->inv);?></option>
                            </select>
                        </div>
                        */ ?>

                        <div class="invoice-row">
                            <label>FROM DATE <span class="required">*</span></label>
                            <input type="date" name="from_date" class="invoice-control" value="<?= esc($from_date);?>" required>
                        </div>

                        <div class="invoice-row">
                            <label>TILL DATE <span class="required">*</span></label>
                            <input type="date" name="till_date" class="invoice-control" value="<?= esc($till_date);?>" required>
                        </div>

                        <div class="invoice-row">
                            <label>SERVICE</label>
                            <div class="split">
                                <div class="lookup-wrap">
                                    <input type="text" id="serviceSearch" class="invoice-control"
                                           value="<?= esc($selected_service_code);?>"
                                           placeholder="Type min. 3 characters" autocomplete="off">
                                    <input type="hidden" name="service_id" id="selectedServiceId"
                                           value="<?= esc($selected_service);?>">
                                    <ul id="serviceSuggestions" class="lookup-suggestions"></ul>
                                </div>
                                <input type="text" id="selectedServiceName" class="invoice-control"
                                       value="<?= esc($selected_service_name);?>" readonly>
                            </div>
                        </div>

                        <div class="invoice-row">
                            <label>VENDOR</label>
                            <div class="split">
                                <div class="lookup-wrap">
                                    <input type="text" id="vendorSearch" class="invoice-control"
                                           value="<?= esc($selected_vendor_code);?>"
                                           placeholder="Type min. 3 characters" autocomplete="off">
                                    <input type="hidden" name="vendor_id" id="selectedVendorId"
                                           value="<?= esc($selected_vendor);?>">
                                    <ul id="vendorSuggestions" class="lookup-suggestions"></ul>
                                </div>
                                <input type="text" id="selectedVendorName" class="invoice-control"
                                       value="<?= esc($selected_vendor_name);?>" readonly>
                            </div>
                        </div>

                        <button type="submit" id="searchSingleOrders" class="invoice-search-btn">SEARCH</button>
                        <div class="clearfix"></div>
                    </div>

                    <div class="invoice-main">
                        <div class="invoice-meta">
                            <label>INVOICE NO.</label>
                            <input type="text" name="invoice_no" class="invoice-control"
                                   value="<?= esc($invoice_no);?>"
                                   placeholder="Enter invoice number" required>
                            <span></span>
                            <span></span>

                            <label>INVOICE DATE</label>
                            <input type="date" name="invoice_date" class="invoice-control" value="<?= esc($invoice_date);?>">

                            <label>NOTE FOR CUSTOMER</label>
                            <textarea name="note" class="invoice-control"><?= esc($note);?></textarea>

                            <label>DUE DATE</label>
                            <input type="date" name="due_date" class="invoice-control" value="<?= esc($due_date);?>">
                            <span></span>
                            <span></span>

                        </div>

                        <button type="submit" id="createSingleInvoice" class="invoice-create-btn"
                                formaction="<?= site_url('admin/invoice_customer/create_single');?>"
                                formtarget="singleInvoicePdfFrame">CREATE INVOICE</button>
                        <div class="clearfix"></div>

                        <div class="invoice-count">TOTAL NO. OF AWB: <?= sizeof($orders);?></div><br>
                        <div class="invoice-count dark">TOTAL AWB: <?= sizeof($orders);?></div>

                        <div class="invoice-table-wrap">
                            <table class="table invoice-table">
                                <thead>
                                    <tr>
                                        <th style="width:130px"><input type="checkbox" id="selectAllSingle"> SELECT ALL</th>
                                        <th>AWB<br>NUMBER</th>
                                        <th>BOOKING<br>DATE</th>
                                        <th>DESTINATION</th>
                                        <th>PRODUCT</th>
                                        <th>PCS</th>
                                        <th>FSC</th>
                                        <th>CHARGEABLE<br>WEIGHT</th>
                                        <th>FREIGHT<br>AMOUNT</th>
                                        <th>GRAND<br>TOTAL</th>
                                    </tr>
                                </thead>
                                <tbody id="singleAwbRows">
                                    <?php if(!empty($orders)):?>
                                        <?php foreach($orders as $order): $grand_total += $order->invoice_amount; ?>
                                            <tr>
                                                <td><input type="checkbox" name="order_id[]" value="<?= $order->id;?>" class="single-check"></td>
                                                <td><?= esc($order->lrnum);?></td>
                                                <td><?= date('d/m/Y', strtotime($order->date));?></td>
                                                <td><?= esc($order->customer_id);?></td>
                                                <td><?= esc($order->description);?></td>
                                                <td><?= esc($order->qty);?></td>
                                                <td><?= number_format($order->fsc, 2);?></td>
                                                <td><?= number_format($order->cweight, 2);?></td>
                                                <td><?= number_format($order->freight, 2);?></td>
                                                <td><?= number_format($order->invoice_amount, 2);?></td>
                                            </tr>
                                        <?php endforeach;?>
                                    <?php else:?>
                                        <tr class="invoice-empty"><td colspan="10"></td></tr>
                                    <?php endif;?>
                                    <tr class="invoice-total-row">
                                        <td colspan="8"></td>
                                        <td>TOTAL GRAND TOTAL</td>
                                        <td><?= number_format($grand_total, 2);?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            <?= form_close();?>
        </div>
    </div>
</div>

<style>
    .single-pdf-modal{display:none;position:fixed;z-index:99999;inset:0;background:rgba(0,0,0,.68);padding:22px}
    .single-pdf-modal.open{display:flex;align-items:center;justify-content:center}
    .single-pdf-dialog{width:95vw;height:94vh;background:#fff;border-radius:4px;box-shadow:0 8px 30px rgba(0,0,0,.4);display:flex;flex-direction:column}
    .single-pdf-head{display:flex;align-items:center;justify-content:space-between;padding:9px 14px;background:#263238;color:#fff}
    .single-pdf-head strong{font-size:15px}
    .single-pdf-close{border:0;background:#d9534f;color:#fff;padding:6px 14px;border-radius:3px;font-weight:700}
    .single-pdf-frame{width:100%;height:100%;border:0;flex:1}
</style>

<div id="singleInvoicePdfModal" class="single-pdf-modal" aria-hidden="true">
    <div class="single-pdf-dialog">
        <div class="single-pdf-head">
            <strong>Invoice PDF</strong>
            <button type="button" id="closeSingleInvoicePdf" class="single-pdf-close">Close</button>
        </div>
        <iframe name="singleInvoicePdfFrame" id="singleInvoicePdfFrame"
                class="single-pdf-frame" title="Invoice PDF"></iframe>
    </div>
</div>

<script>
    var invoiceCustomers = <?= json_encode(array_map(function($customer){
        return array(
            'id' => $customer->id,
            'code' => $customer->code,
            'first' => $customer->first,
            'last' => $customer->last,
            'name' => trim($customer->first.' '.$customer->last)
        );
    }, $customers), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

    $('#customerSearch').on('input', function(){
        var query = $.trim($(this).val()).toLowerCase();
        var $list = $('#customerSuggestions').empty();

        $('#singleCustomer').val('');
        $('#singleCustomerName').val('');

        if(query.length < 3){
            $list.hide();
            return;
        }

        var matches = invoiceCustomers.filter(function(customer){
            return String(customer.code).toLowerCase().indexOf(query) !== -1
                || String(customer.first).toLowerCase().indexOf(query) !== -1
                || String(customer.last).toLowerCase().indexOf(query) !== -1
                || String(customer.name).toLowerCase().indexOf(query) !== -1;
        }).slice(0, 20);

        if(!matches.length){
            $list.append($('<li class="no-result">No customer found</li>')).show();
            return;
        }

        $.each(matches, function(index, customer){
            $('<li></li>')
                .text(customer.code + ' - ' + customer.name)
                .data('customer', customer)
                .appendTo($list);
        });
        $list.show();
    });

    $('#customerSuggestions').on('click', 'li:not(.no-result)', function(){
        var customer = $(this).data('customer');
        $('#customerSearch').val(customer.code);
        $('#singleCustomer').val(customer.id);
        $('#singleCustomerName').val(customer.name);
        $('#customerSuggestions').hide();
    });

    $('#resetSingleCustomer').on('click', function(){
        $('#customerSearch, #singleCustomer, #singleCustomerName').val('');
        $('#singleInvoiceForm [name="from_date"], #singleInvoiceForm [name="till_date"]').val('');
        $('#customerSuggestions').empty().hide();
        $('#customerSearch').focus();
    });

    var invoiceServices = <?= json_encode(array_map(function($service){
        return array('id' => $service->id, 'code' => $service->code, 'name' => $service->name);
    }, $services), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    var invoiceVendors = <?= json_encode(array_map(function($vendor){
        return array('id' => $vendor->id, 'code' => $vendor->code, 'name' => $vendor->name);
    }, $vendors), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

    function setupInvoiceLookup(searchSelector, idSelector, nameSelector, listSelector, records){
        $(searchSelector).on('input', function(){
            var query = $.trim($(this).val()).toLowerCase();
            var $list = $(listSelector).empty();

            $(idSelector).val('');
            $(nameSelector).val('');

            if(query.length < 3){
                $list.hide();
                return;
            }

            var matches = records.filter(function(record){
                return String(record.code || '').toLowerCase().indexOf(query) !== -1
                    || String(record.name || '').toLowerCase().indexOf(query) !== -1;
            }).slice(0, 20);

            if(!matches.length){
                $list.append($('<li class="no-result">No record found</li>')).show();
                return;
            }

            $.each(matches, function(index, record){
                $('<li></li>')
                    .text(record.code + ' - ' + record.name)
                    .data('record', record)
                    .appendTo($list);
            });
            $list.show();
        });

        $(listSelector).on('click', 'li:not(.no-result)', function(){
            var record = $(this).data('record');
            $(searchSelector).val(record.code);
            $(idSelector).val(record.id);
            $(nameSelector).val(record.name);
            $(listSelector).hide();
        });
    }

    setupInvoiceLookup(
        '#serviceSearch',
        '#selectedServiceId',
        '#selectedServiceName',
        '#serviceSuggestions',
        invoiceServices
    );
    setupInvoiceLookup(
        '#vendorSearch',
        '#selectedVendorId',
        '#selectedVendorName',
        '#vendorSuggestions',
        invoiceVendors
    );

    $(document).on('click', function(event){
        if(!$(event.target).closest('.customer-search-wrap, .lookup-wrap').length){
            $('#customerSuggestions').hide();
            $('.lookup-suggestions').hide();
        }
    });

    $('#searchSingleOrders').on('click', function(){
        var searchFields = [
            'login_id',
            'from_date',
            'till_date',
            'invoice_date',
            'service_id',
            'vendor_id',
            <?= json_encode(csrf_token()); ?>
        ];

        $('#singleInvoiceForm').find('[name]').each(function(){
            if(searchFields.indexOf(this.name) === -1){
                $(this).prop('disabled', true);
            }
        });
    });

    $('#singleInvoiceForm').on('submit', function(event){
        if(!$('#singleCustomer').val()){
            event.preventDefault();
            $('#singleInvoiceForm').find(':disabled').prop('disabled', false);
            $('#singleInvoicePdfModal').removeClass('open').attr('aria-hidden', 'true');
            alert('Please select a customer from the suggestion list.');
            $('#customerSearch').focus();
        }
    });

    $('#selectAllSingle').on('change', function(){
        $('.single-check').prop('checked', this.checked);
    });

    $('#createSingleInvoice').on('click', function(event){
        if($('.single-check:checked').length === 0){
            event.preventDefault();
            event.stopImmediatePropagation();
            alert('Please select at least one AWB to create the invoice.');
            return;
        }
        if(!this.form.checkValidity() || !$('#singleCustomer').val()){
            return;
        }
        $('#singleInvoicePdfModal').addClass('open').attr('aria-hidden', 'false');
    });

    $('#closeSingleInvoicePdf').on('click', function(){
        window.location.href = <?= json_encode(site_url('admin/invoice/b2b')); ?>;
    });

    $(document).on('keydown', function(event){
        if(event.key === 'Escape' && $('#singleInvoicePdfModal').hasClass('open')){
            window.location.href = <?= json_encode(site_url('admin/invoice/b2b')); ?>;
        }
    });

</script>

<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
