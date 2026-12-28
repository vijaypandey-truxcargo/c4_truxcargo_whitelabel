<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Wallet History: <?= esc($customer->username) ?></h3>
            <?= anchor('admin/customer/wallet/all','Back to Wallet Info',['class'=>'btn btn-success pull-right']) ?>
            <div class="clearfix"></div>
            <p><strong>Balance:</strong> <?= number_format((float)$balance,2) ?></p>
            <div class="bs-example4 table-responsive">
                <table class="table table-bordered">
                    <thead><tr><th>Sr.No.</th><th>Date</th><th>Transaction</th><th>Reason</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach($rows as $row): ?>
                        <tr><td><?= ++$count ?></td><td><?= esc($row->date ?? '') ?></td><td><?= esc($row->transaction ?? '') ?></td>
                            <td><?= esc($row->reason ?? '') ?></td><td><?= number_format((float)$row->amount,2) ?></td><td><?= esc($row->status ?? '') ?></td></tr>
                    <?php endforeach ?>
                    <?php if (!$rows): ?><tr><td colspan="6" class="text-center">No wallet history found.</td></tr><?php endif ?>
                    </tbody>
                </table>
                <?= $links ?>
            </div>
        </div>
    </div>
</div>