<?php
    $customer_name = '';
    if(!empty($customer)){
        $first = trim((string)$customer->first);
        $last = trim((string)$customer->last);
        $customer_name = strcasecmp($first, $last) === 0 ? $first : trim($first.' '.$last);
    }
?>
<style>
    .edit-invoice-page{color:#202b38}
    .edit-invoice-head{display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid #1d4e9e;margin-bottom:12px}
    .edit-invoice-head h3{margin:0 0 8px;font-size:21px}
    .edit-invoice-box{background:#fff;border:1px solid #d9e0e8;padding:14px}
    .edit-invoice-layout{display:grid;grid-template-columns:30% 70%;gap:14px}
    .edit-invoice-summary{background:#eaf5ff;padding:14px}
    .edit-invoice-summary-row{display:grid;grid-template-columns:120px 1fr;gap:8px;margin-bottom:14px;font-size:13px}
    .edit-invoice-summary-row label{font-weight:700;text-transform:uppercase;margin:0}
    .edit-invoice-form{display:grid;grid-template-columns:130px 1fr 130px 1fr;gap:12px;align-items:start}
    .edit-invoice-form label{font-size:12px;font-weight:700;text-transform:uppercase;padding-top:8px}
    .edit-invoice-form textarea{height:65px;resize:vertical}
    .edit-invoice-totals{display:flex;gap:35px;margin:14px 0;background:#f6f8fb;border:1px solid #dfe5ed;padding:12px}
    .edit-invoice-totals span{font-size:13px}
    .edit-invoice-totals strong{display:block;font-size:17px}
    .awb-table-wrap{margin-top:14px;overflow-x:auto}
    .awb-table{min-width:1050px;font-size:12px}
    .awb-table th{background:#f3f6fa;text-transform:uppercase;white-space:nowrap}
    .awb-table td,.awb-table th{vertical-align:middle!important}
    .edit-invoice-actions{text-align:right;margin-top:15px}
    .edit-invoice-actions .btn{margin-left:6px}
    .removed-awb{display:none}
    @media(max-width:1000px){
        .edit-invoice-layout{grid-template-columns:1fr}
        .edit-invoice-form{grid-template-columns:130px 1fr}
    }
</style>

<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs edit-invoice-page">
            <div class="edit-invoice-head">
                <h3>EDIT INVOICE - <?= esc($invoice->title.$invoice->invoice_no);?></h3>
                <div>
                    <a href="<?= site_url('admin/invoice_customer/invoice_pdf/'.$invoice->id);?>"
                       target="_blank" class="btn btn-success">View Invoice</a>
                    <button type="submit" form="editB2bInvoiceForm" class="btn btn-primary">
                        Update Invoice
                    </button>
                    <?= form_open('admin/invoice/delete_b2b_invoice_new', array(
                        'onsubmit'=>"return confirm('Are you sure you want to delete this invoice? This action cannot be undone.');",
                        'style'=>'display:inline-block;margin:0'
                    )) ?><?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$invoice->id;?>">
                        <button type="submit" class="btn btn-danger">
                            <i class="fa fa-trash"></i> Delete Invoice
                        </button>
                    <?= form_close();?>
                    <a href="<?= site_url('admin/invoice/b2b');?>" class="btn btn-default">Back</a>
                </div>
            </div>

            <?php
                $error = session()->getFlashdata('error');
                $error_class = session()->getFlashdata('error_class');
                if($error):
            ?>
                <div class="alert <?= $error_class;?>"><strong><?= esc($error);?></strong></div>
            <?php endif;?>

            <div class="edit-invoice-box">
                <?= form_open('admin/invoice/update_b2b_invoice_new', array('id'=>'editB2bInvoiceForm')) ?><?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$invoice->id;?>">

                    <div class="edit-invoice-layout">
                        <div class="edit-invoice-summary">
                            <div class="edit-invoice-summary-row">
                                <label>Invoice Number</label>
                                <span><?= esc($invoice->title.$invoice->invoice_no);?></span>
                            </div>
                            <div class="edit-invoice-summary-row">
                                <label>Customer</label>
                                <span>
                                    <?= $customer_name!==''?esc($customer_name):'NA';?><br>
                                    Customer Code: <?= !empty($customer->code)?esc($customer->code):'NA';?>
                                </span>
                            </div>
                            <div class="edit-invoice-summary-row">
                                <label>Billing Company</label>
                                <span><?= esc($invoice->company);?></span>
                            </div>
                            <div class="edit-invoice-summary-row">
                                <label>From Date</label>
                                <span><?= esc($invoice->start_date);?></span>
                            </div>
                            <div class="edit-invoice-summary-row">
                                <label>Till Date</label>
                                <span><?= esc($invoice->end_date);?></span>
                            </div>
                        </div>

                        <div>
                            <div class="edit-invoice-form">
                                <label>Due Date</label>
                                <input type="date" name="due_date" class="form-control"
                                       value="<?= esc($invoice->due_date);?>">

                                <label>Note For Customer</label>
                                <textarea name="note" class="form-control"><?= esc($invoice->note);?></textarea>
                            </div>

                            <div class="edit-invoice-totals">
                                <span>Invoice Amount<strong>₹<?= number_format((float)$invoice->amount,2);?></strong></span>
                                <span>Paid Amount<strong>₹<?= number_format((float)$invoice->paid,2);?></strong></span>
                                <span>Due Amount<strong>₹<?= number_format((float)$invoice->unpaid,2);?></strong></span>
                                <span>Status<strong><?= esc($invoice->status);?></strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="awb-table-wrap">
                        <strong>TOTAL AWB: <span id="remainingAwbCount"><?= count($orders);?></span></strong>
                        <table class="table table-bordered awb-table">
                            <thead>
                                <tr>
                                    <th>Sr.No.</th>
                                    <th>AWB Number</th>
                                    <th>Booking Date</th>
                                    <th>Destination</th>
                                    <th>Product</th>
                                    <th>Mode</th>
                                    <th>Pcs</th>
                                    <th>FSC</th>
                                    <th>Chargeable Weight</th>
                                    <th>Freight Amount</th>
                                    <th>Grand Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($orders)):?>
                                    <?php foreach($orders as $index=>$order):?>
                                        <tr class="awb-row">
                                            <td class="awb-sr"><?= $index+1;?></td>
                                            <td>
                                                <?= esc($order->lrnum);?>
                                            </td>
                                            <td><?= !empty($order->date)?date('d/m/Y',strtotime($order->date)):'NA';?></td>
                                            <td><?= !empty($order->destination)?esc($order->destination):esc($order->customer_id);?></td>
                                            <td><?= esc($order->description);?></td>
                                            <td><?= esc($order->d_mode);?></td>
                                            <td><?= esc($order->qty);?></td>
                                            <td><?= number_format((float)$order->fsc,2);?></td>
                                            <td><?= number_format((float)$order->cweight,2);?></td>
                                            <td><?= number_format((float)$order->freight,2);?></td>
                                            <td><?= number_format((float)$order->invoice_amount,2);?></td>
                                        </tr>
                                    <?php endforeach;?>
                                <?php else:?>
                                    <tr><td colspan="11" class="text-center">No AWB details found.</td></tr>
                                <?php endif;?>
                            </tbody>
                        </table>
                    </div>

                <?= form_close();?>

            </div>
        </div>
    </div>
</div>

<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
