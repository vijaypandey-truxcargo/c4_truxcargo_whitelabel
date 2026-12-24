<?php
    $invoice_date = !empty($filters['invoice_date']) ? $filters['invoice_date'] : $today;
    $due_date = !empty($filters['due_date']) ? $filters['due_date'] : $today;
    $from_date = !empty($filters['from_date']) ? $filters['from_date'] : '';
    $till_date = !empty($filters['till_date']) ? $filters['till_date'] : '';
    $note = !empty($filters['note']) ? $filters['note'] : '';
    $selected_customer_type = !empty($filters['customer_type']) ? $filters['customer_type'] : '';
    $selected_company_id = !empty($filters['company_id']) ? $filters['company_id'] : '';
    $selected_service = !empty($filters['service_id']) ? $filters['service_id'] : '';
    $selected_vendor = !empty($filters['vendor_id']) ? $filters['vendor_id'] : '';
    $selected_product = !empty($filters['product']) ? $filters['product'] : '';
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
    .invoice-panel{display:grid;grid-template-columns:340px minmax(0,1fr);gap:14px;background:#fff;border:1px solid #e1e6ef;box-shadow:0 2px 8px rgba(31,45,61,.08);padding:12px;min-height:400px}
    .invoice-sidebar{background:#edf7ff;border:1px solid #d9ebfb;padding:14px 14px 10px}
    .invoice-main{border:1px solid #e3e7ee;background:#fff;padding:12px;overflow-x:auto}
    .invoice-row{display:grid;grid-template-columns:116px minmax(0,1fr);align-items:flex-start;gap:9px;margin-bottom:12px}
    .invoice-row label{font-size:13px;font-weight:600;line-height:18px;margin:0;text-transform:uppercase;color:#27313f}
    .invoice-row .required{color:#e11d2e}
    .invoice-row .split{display:grid;grid-template-columns:96px minmax(0,1fr);gap:3px}
    .invoice-control{height:31px;border:1px solid #b9cbe8;border-radius:2px;padding:4px 8px;width:100%;font-size:14px;background:#fff;color:#26313d}
    .invoice-control:focus{border-color:#4d8dff;box-shadow:0 0 0 2px rgba(77,141,255,.12);outline:0}
    textarea.invoice-control{height:66px;resize:vertical}
    .invoice-control[readonly], .invoice-control:disabled{background:#eef2f6;color:#56616f}
    .invoice-search-btn{float:right;background:#ffc107;border:1px solid #d7a000;color:#111;padding:6px 15px;font-size:15px;font-weight:600}
    .invoice-create-btn{background:#4d8dff;border:1px solid #3f7ee5;color:#fff;padding:7px 13px;font-size:15px;font-weight:600;float:right;margin-top:6px}
    .invoice-meta{display:grid;grid-template-columns:150px minmax(220px,1fr) 100px minmax(220px,1fr);gap:12px 14px;align-items:start}
    .invoice-meta label{font-size:13px;font-weight:600;text-transform:uppercase;margin-top:6px;color:#27313f}
    .invoice-count{display:inline-block;border:1px solid #27313f;padding:4px 7px;font-size:14px;font-weight:600;margin:16px 0 0;background:#fff}
    .invoice-table-wrap{border-top:3px solid #102f9a;margin-top:0;min-width:1200px}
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

<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs invoice-customer-page">
            <?php $this->load->view('admin/invoice/customer_tabs', array('active_tab'=>$active_tab)); ?>

            <?php
                $error = $this->session->flashdata('error');
                $error_class = $this->session->flashdata('error_class');
                if($error):
            ?>
                <div class="alert alert-dismissible <?= $error_class;?>">
                    <strong><?= $error;?></strong>
                </div>
            <?php endif;?>

            <?= form_open('admin/invoice_customer/customer_multiple', array('id'=>'multipleInvoiceForm', 'autocomplete'=>'off'));?>
                <h3 class="invoice-title">ADD INVOICE</h3>
                <div class="invoice-panel">
                    <div class="invoice-sidebar">
                        <div class="invoice-row">
                            <label>BILLING<br>COMPANY <span class="required">*</span></label>
                            <select name="company_id" class="invoice-control" required>
                                <option value="">Select...</option>
                                <?php foreach($companies as $company):?>
                                    <option value="<?= $company->id;?>"
                                        <?= $selected_company_id == $company->id ? 'selected' : '';?>>
                                        <?= html_escape($company->name);?>
                                    </option>
                                <?php endforeach;?>
                            </select>
                        </div>

                        <div class="invoice-row">
                            <label>BANK<br>DETAILS</label>
                            <select name="bank_detail" class="invoice-control">
                                <option value="<?= html_escape($bank_label);?>"><?= html_escape($bank_label);?></option>
                            </select>
                        </div>

                        <div class="invoice-row">
                            <label>CUSTOMER<br>TYPE</label>
                            <select name="customer_type" class="invoice-control">
                                <option value="">Select...</option>
                                <option value="All" <?= $selected_customer_type == 'All' ? 'selected' : '';?>>All</option>
                                <option value="Prepaid" <?= $selected_customer_type == 'Prepaid' ? 'selected' : '';?>>Prepaid</option>
                                <option value="Postpaid" <?= $selected_customer_type == 'Postpaid' ? 'selected' : '';?>>Postpaid</option>
                            </select>
                        </div>

                        <div class="invoice-row">
                            <label>FROM DATE <span class="required">*</span></label>
                            <input type="date" name="from_date" class="invoice-control" value="<?= html_escape($from_date);?>" required>
                        </div>

                        <div class="invoice-row">
                            <label>TILL DATE <span class="required">*</span></label>
                            <input type="date" name="till_date" class="invoice-control" value="<?= html_escape($till_date);?>" required>
                        </div>

                        <div class="invoice-row">
                            <label>SERVICE</label>
                            <div class="split">
                                <select name="service_id" class="invoice-control">
                                    <option value=""></option>
                                    <?php foreach($services as $service):?>
                                        <option value="<?= $service->id;?>" <?= $selected_service == $service->id ? 'selected' : '';?>>
                                            <?= html_escape($service->name);?>
                                        </option>
                                    <?php endforeach;?>
                                </select>
                                <input type="text" class="invoice-control" readonly>
                            </div>
                        </div>

                        <div class="invoice-row">
                            <label>VENDOR</label>
                            <div class="split">
                                <select name="vendor_id" class="invoice-control">
                                    <option value=""></option>
                                    <?php foreach($vendors as $vendor):?>
                                        <option value="<?= $vendor->id;?>" <?= $selected_vendor == $vendor->id ? 'selected' : '';?>>
                                            <?= html_escape($vendor->name);?>
                                        </option>
                                    <?php endforeach;?>
                                </select>
                                <input type="text" class="invoice-control" readonly>
                            </div>
                        </div>

                        <div class="invoice-row">
                            <label>PRODUCT</label>
                            <div class="split">
                                <input type="text" name="product" class="invoice-control" value="<?= html_escape($selected_product);?>">
                                <input type="text" class="invoice-control" readonly>
                            </div>
                        </div>

                        <button type="submit" name="search" value="1" class="invoice-search-btn">SEARCH</button>
                        <div class="clearfix"></div>
                    </div>

                    <div class="invoice-main">
                        <div class="invoice-meta">
                            <label>INVOICE DATE</label>
                            <input type="date" name="invoice_date" class="invoice-control" value="<?= html_escape($invoice_date);?>">

                            <label>DUE DATE</label>
                            <input type="date" name="due_date" class="invoice-control" value="<?= html_escape($due_date);?>">

                            <label>NOTE FOR CUSTOMER</label>
                            <textarea name="note" class="invoice-control"><?= html_escape($note);?></textarea>

                            <span></span>
                            <span></span>
                        </div>

                        <button type="submit" class="invoice-create-btn" formaction="<?= base_url('admin/invoice_customer/create_multiple');?>">CREATE INVOICE</button>
                        <div class="clearfix"></div>

                        <div class="invoice-count">
                            TOTAL NUMBER OF CUSTOMERS: <?= (int)$customers_total;?>
                        </div>

                        <div class="invoice-table-wrap">
                            <table class="table invoice-table">
                                <thead>
                                    <tr>
                                        <th style="width:135px"><input type="checkbox" id="selectAllMultiple"> SELECT ALL</th>
                                        <th>SR.NO.</th>
                                        <th>CUSTOMER<br>NAME</th>
                                        <th>CUSTOMER<br>CODE</th>
                                        <th>AWB<br>COUNT</th>
                                        <th>CHARGEABLE<br>WEIGHT</th>
                                        <th>FREIGHT<br>AMOUNT</th>
                                        <th>FREIGHT ZERO<br>AWB</th>
                                        <th>CGST</th>
                                        <th>SGST</th>
                                        <th>IGST</th>
                                        <th>GRAND<br>TOTAL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($customers_summary)):?>
                                        <?php $sr = (($customers_page - 1) * $customers_per_page); foreach($customers_summary as $login_id => $summary): $sr++; $grand_total += $summary['grand_total']; ?>
                                            <tr>
                                                <td>
                                                    <input type="checkbox" name="customer_id[]" value="<?= $login_id;?>" class="multiple-check">
                                                    <input type="hidden" name="orders[<?= $login_id;?>]" value="<?= implode(',', $summary['order_ids']);?>">
                                                </td>
                                                <td><?= $sr;?></td>
                                                <td>
                                                    <?php
                                                        $customer_name = trim(
                                                            $summary['customer']->first.' '.$summary['customer']->last
                                                        );
                                                        echo $customer_name !== '' ? html_escape($customer_name) : 'NA';
                                                    ?>
                                                </td>
                                                <td><?= !empty($summary['customer']->code) ? html_escape($summary['customer']->code) : 'NA';?></td>
                                                <td><?= $summary['awb_count'];?></td>
                                                <td><?= number_format($summary['weight'], 2);?></td>
                                                <td><?= number_format($summary['freight'], 2);?></td>
                                                <td><?= $summary['zero_awb'];?></td>
                                                <td><?= number_format($summary['cgst'], 2);?></td>
                                                <td><?= number_format($summary['sgst'], 2);?></td>
                                                <td><?= number_format($summary['igst'], 2);?></td>
                                                <td><?= number_format($summary['grand_total'], 2);?></td>
                                            </tr>
                                        <?php endforeach;?>
                                    <?php else:?>
                                        <tr class="invoice-empty"><td colspan="12"></td></tr>
                                    <?php endif;?>
                                    <tr class="invoice-total-row">
                                        <td colspan="10"></td>
                                        <td>TOTAL GRAND TOTAL</td>
                                        <td><?= number_format($grand_total, 2);?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <?php if($customers_pages > 1):?>
                            <div class="text-center" style="margin-top:12px">
                                <?php if($customers_page > 1):?>
                                    <button type="button" class="btn btn-default multiple-page-btn"
                                            data-page="<?= $customers_page-1;?>">Previous</button>
                                <?php endif;?>
                                <?php for($page_no=1; $page_no<=$customers_pages; $page_no++):?>
                                    <button type="button"
                                            class="btn <?= $page_no==$customers_page?'btn-primary':'btn-default';?> multiple-page-btn"
                                            data-page="<?= $page_no;?>"><?= $page_no;?></button>
                                <?php endfor;?>
                                <?php if($customers_page < $customers_pages):?>
                                    <button type="button" class="btn btn-default multiple-page-btn"
                                            data-page="<?= $customers_page+1;?>">Next</button>
                                <?php endif;?>
                            </div>
                        <?php endif;?>
                    </div>
                </div>
            <?= form_close();?>
        </div>
    </div>
</div>

<script>
    $('#selectAllMultiple').on('change', function(){
        $('.multiple-check').prop('checked', this.checked);
    });

    $('.multiple-page-btn').on('click', function(){
        var $form = $('#multipleInvoiceForm');
        $form.find('input[name="result_page"]').remove();
        $form.append('<input type="hidden" name="result_page" value="'+$(this).data('page')+'">');
        $form.append('<input type="hidden" name="search" value="1">');
        $form.attr('action', <?= json_encode(base_url('admin/invoice_customer/customer_multiple')); ?>);
        $form.removeAttr('target').trigger('submit');
    });

</script> 
 