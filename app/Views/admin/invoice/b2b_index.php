<?php
    $total_amount = !empty($totals->total_amount) ? (float)$totals->total_amount : 0;
    $total_paid = !empty($totals->total_paid) ? (float)$totals->total_paid : 0;
    $total_unpaid = !empty($totals->total_unpaid) ? (float)$totals->total_unpaid : 0;
?>
<style>
    .b2b-index{color:#27313f}
    .b2b-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:15px}
    .b2b-head h3{margin:0;font-size:25px}
    .b2b-filter{background:#fff;border:1px solid #dfe5ee;padding:14px;margin-bottom:14px}
    .b2b-filter-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr auto;gap:10px;align-items:end}
    .b2b-filter label{display:block;font-size:12px;text-transform:uppercase;margin-bottom:4px}
    .b2b-filter .form-control{height:35px}
    .b2b-summary{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:14px}
    .b2b-card{background:#fff;border:1px solid #dfe5ee;border-left:4px solid #2764c5;padding:13px}
    .b2b-card small{display:block;color:#667085;text-transform:uppercase}
    .b2b-card strong{font-size:20px}
    .b2b-table-wrap{background:#fff;border:1px solid #dfe5ee;overflow-x:auto}
    .b2b-table{width:100%;min-width:1500px;margin:0;font-size:13px}
    .b2b-table th{background:#f4f7fb;text-transform:uppercase;font-size:11px;white-space:nowrap}
    .b2b-table th,.b2b-table td{padding:9px!important;vertical-align:top!important;border-color:#e8edf4!important}
    .b2b-table .invoice-number{font-weight:700;color:#164ea6}
    .b2b-status{display:inline-block;padding:3px 8px;border-radius:12px;font-weight:700;font-size:11px}
    .b2b-status.Paid{background:#dff5e5;color:#137333}
    .b2b-status.Unpaid{background:#ffe8e8;color:#b42318}
    .b2b-actions{white-space:nowrap}
    .b2b-actions .btn{margin:0 3px 4px 0;padding:5px 8px;font-size:12px}
    .b2b-empty{text-align:center;padding:35px!important;color:#777}
    .pagination{margin:15px 0}
    @media(max-width:1000px){
        .b2b-filter-grid{grid-template-columns:1fr 1fr}
        .b2b-summary{grid-template-columns:1fr 1fr}
    }
</style>

<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs b2b-index">
            <div class="b2b-head">
                <h3>B2B INVOICES</h3>
                <a href="<?= base_url('admin/invoice_customer/customer_single');?>" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Create Invoice
                </a>
            </div>

            <?php
                $error = $this->session->flashdata('error');
                $error_class = $this->session->flashdata('error_class');
                $this->session->unset_userdata(['error', 'error_class']);
                if($error):
            ?>
                <div id="invoiceFlashMessage" class="alert alert-dismissible <?= html_escape($error_class);?>" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <strong><?= html_escape($error);?></strong>
                </div>
            <?php endif;?>

            <form method="get" action="<?= base_url('admin/invoice/b2b');?>" class="b2b-filter">
                <div class="b2b-filter-grid">
                    <div>
                        <label>Search</label>
                        <input type="text" name="search" class="form-control"
                               value="<?= html_escape($filters['search']);?>"
                               placeholder="Invoice, AWB, customer code, name or email">
                    </div>
                    <div>
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">All</option>
                            <option value="Paid" <?= $filters['status']==='Paid'?'selected':'';?>>Paid</option>
                            <option value="Unpaid" <?= $filters['status']==='Unpaid'?'selected':'';?>>Unpaid</option>
                        </select>
                    </div>
                    <!--<div>-->
                    <!--    <label>Type</label>-->
                    <!--    <select name="live" class="form-control">-->
                    <!--        <option value="">All</option>-->
                    <!--        <option value="1" <?= $filters['live']==='1'?'selected':'';?>>Live</option>-->
                    <!--        <option value="0" <?= $filters['live']==='0'?'selected':'';?>>Unlive</option>-->
                    <!--        <option value="2" <?= $filters['live']==='2'?'selected':'';?>>Cancelled</option>-->
                    <!--    </select>-->
                    <!--</div>-->
                    <div>
                        <label>From date</label>
                        <input type="date" name="from_date" class="form-control"
                               value="<?= html_escape($filters['from_date']);?>">
                    </div>
                    <div>
                        <label>To date</label>
                        <input type="date" name="to_date" class="form-control"
                               value="<?= html_escape($filters['to_date']);?>">
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">Apply</button>
                        <a href="<?= base_url('admin/invoice/b2b');?>" class="btn btn-default">Reset</a>
                    </div>
                </div>
            </form>

            <div class="b2b-summary">
                <div class="b2b-card"><small>Total invoices</small><strong><?= (int)$total_rows;?></strong></div>
                <div class="b2b-card"><small>Invoice amount</small><strong>₹<?= number_format($total_amount,2);?></strong></div>
                <div class="b2b-card"><small>Paid amount</small><strong>₹<?= number_format($total_paid,2);?></strong></div>
                <div class="b2b-card"><small>Outstanding</small><strong>₹<?= number_format($total_unpaid,2);?></strong></div>
            </div>

            <div class="b2b-table-wrap">
                <table class="table table-bordered b2b-table">
                    <thead>
                        <tr>
                            <th>SR.NO.</th>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Period / Due</th>
                            <th>Amount</th>
                            <th>Paid</th>
                            <th>Unpaid</th>
                            <th>Status</th>
                            <th>GST / State</th>
                            <th>Created By</th>
                            <th>PDF</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($invoices)):?>
                            <?php foreach($invoices as $invoice_index => $invoice):
                                $customer_first = trim((string)$invoice->customer_first);
                                $customer_last = trim((string)$invoice->customer_last);
                                $customer_name = strcasecmp($customer_first, $customer_last) === 0
                                    ? $customer_first
                                    : trim($customer_first.' '.$customer_last);
                            ?>
                                <tr>
                                    <td><?= (int)$page_start + $invoice_index + 1;?></td>
                                    <td>
                                        <a class="invoice-number"
                                           href="<?= base_url('admin/invoice_customer/invoice_pdf/'.$invoice->id);?>"
                                           target="_blank">
                                            <?= html_escape($invoice->title.$invoice->invoice_no);?>
                                        </a><br>
                                        <small><?= date('d M Y', strtotime($invoice->created_at));?></small>
                                    </td>
                                    <td>
                                        <strong><?= $customer_name!==''?html_escape($customer_name):'NA';?></strong><br>
                                        <small>Customer Code : <?= html_escape($invoice->customer_code);?></small>
                                    </td>
                                    <td>
                                        <?= html_escape($invoice->customer_email);?><br>
                                        <small><?= html_escape($invoice->customer_phone);?></small>
                                    </td>
                                    <td>
                                        <?= html_escape($invoice->start_date);?> to <?= html_escape($invoice->end_date);?><br>
                                        <small>Due: <?= html_escape($invoice->due_date);?></small>
                                    </td>
                                    <td>₹<?= number_format((float)$invoice->amount,2);?></td>
                                    <td>₹<?= number_format((float)$invoice->paid,2);?></td>
                                    <td>₹<?= number_format((float)$invoice->unpaid,2);?></td>
                                    <td><span class="b2b-status <?= html_escape($invoice->status);?>"><?= html_escape($invoice->status);?></span></td>
                                    <td><?= html_escape($invoice->gst);?><br><small><?= html_escape($invoice->state);?></small></td>
                                    <td><?= html_escape($invoice->add_by);?></td>
                                    <td>
                                        <?php if(!empty($invoice->pdf_file)):?>
                                            <a href="<?= base_url($invoice->pdf_file);?>" class="btn btn-success btn-xs" target="_blank">
                                                <i class="fa fa-file-pdf-o"></i> PDF
                                            </a>
                                        <?php else:?>
                                            <span class="text-muted">Not saved</span>
                                        <?php endif;?>
                                    </td>
                                    <td class="b2b-actions">
                                        <a href="<?= base_url('admin/invoice/edit_b2b_invoice_new/'.$invoice->id);?>"
                                           class="btn btn-warning">
                                            <i class="fa fa-pencil"></i> Edit Invoice
                                        </a>
                                        <button type="button" class="btn btn-primary"
                                                onclick="openInvoiceEmail(<?= (int)$invoice->id;?>)">
                                            <i class="fa fa-envelope"></i> Send Email
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach;?>
                        <?php else:?>
                            <tr><td colspan="13" class="b2b-empty">No B2B invoices found.</td></tr>
                        <?php endif;?>
                    </tbody>
                </table>
            </div>

            <div class="pagination"><?= $links;?></div>
        </div>
    </div>
</div>

<div class="modal fade" id="invoiceEmailModal">
    <div class="modal-dialog modal-md">
        <div class="modal-content" id="invoiceEmailContent"></div>
    </div>
</div>

<script>
    function openInvoiceEmail(invoiceId){
        $('#invoiceEmailContent').html('<div class="modal-body">Loading...</div>');
        $('#invoiceEmailModal').modal('show');
        $.ajax({
            type: 'POST',
            url: <?= json_encode(base_url('admin/invoice/reminder')); ?>,
            data: {
                id: invoiceId,
                <?= json_encode($this->security->get_csrf_token_name()); ?>:
                    <?= json_encode($this->security->get_csrf_hash()); ?>
            },
            success: function(html){
                $('#invoiceEmailContent').html(html);
            },
            error: function(){
                $('#invoiceEmailContent').html(
                    '<div class="modal-body text-danger">Unable to load email form.</div>'
                );
            }
        });
    }
</script>
