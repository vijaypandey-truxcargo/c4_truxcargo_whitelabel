<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3>Sales Billing</h3>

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

            <div class="bs-example4" data-example-id="contextual-table">
                <div style="width:100%; overflow-x:auto;">
                    <table class="table table-bordered table-striped table-responsive" style="min-width:2100px;">
                        <thead>
                            <tr>
                                <th>SR. NO.</th>
                                <th>AWB NUMBER</th>
                                <th>BOOKING DATE</th>
                                <th>CUSTOMER</th>
                                <th>AWB STATE</th>
                                <th>PRODUCT</th>
                                <th>SERVICE</th>
                                <th>VENDOR</th>
                                <th>ORIGIN</th>
                                <th>DESTINATION</th>
                                <th>CONSIGNEE</th>
                                <th>SHIPPER</th>
                                <th>PCS</th>
                                <th>CREATED DATE</th>
                                <th>INVOICE RANGE MASTER</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($orders)): ?>
                                <?php $srNo = (int) $count; ?>
                                <?php foreach ($orders as $order): $srNo++; ?>
                                    <?php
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
                                        ? trim($order->pickup_detail->city . ', ' . $order->pickup_detail->state, ', ')
                                        : 'NA';
                                    $destination = !empty($order->consignee_detail)
                                        ? trim($order->consignee_detail->city . ', ' . $order->consignee_detail->state, ', ')
                                        : 'NA';
                                    ?>
                                    <tr>
                                        <td><?= $srNo; ?></td>
                                        <td><?= html_escape($order->lrnum); ?></td>
                                        <td><?= !empty($order->date) ? date('d M Y, h:i A', strtotime($order->date)) : 'NA'; ?></td>
                                        <td><?= html_escape($customerName); ?></td>
                                        <td><?= html_escape($order->awb_status ?: 'NA'); ?></td>
                                        <td><?= html_escape($order->description ?: 'NA'); ?></td>
                                        <td><?= !empty($order->service) ? html_escape($order->service->name) : 'NA'; ?></td>
                                        <td><?= html_escape($order->panel ?: 'NA'); ?></td>
                                        <td><?= html_escape($origin); ?></td>
                                        <td><?= html_escape($destination); ?></td>
                                        <td><?= !empty($order->consignee_detail) ? html_escape($order->consignee_detail->name) : 'NA'; ?></td>
                                        <td><?= !empty($order->pickup_detail) ? html_escape($order->pickup_detail->nickname) : 'NA'; ?></td>
                                        <td><?= html_escape($order->qty ?: 'NA'); ?></td>
                                        <td><?= !empty($order->date) ? date('d M Y, h:i A', strtotime($order->date)) : 'NA'; ?></td>
                                        <td><?= html_escape($order->inv ?: 'NA'); ?></td>
                                        <td>
                                            <a class="btn btn-primary btn-sm"
                                               href="<?= base_url('admin/sales_billing/edit/' . (int) $order->id); ?>">
                                                Edit Sales Billing
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="16" class="text-center">No order record found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <p class="pagination"><?= $links; ?></p>
            </div>
        </div>
    </div>
</div>
