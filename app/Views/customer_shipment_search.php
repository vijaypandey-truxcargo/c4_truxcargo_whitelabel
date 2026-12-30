<div class="content-inner container-fluid" id="page_layout">
 <h3 class="my-4">Shipment Search</h3>
 <div class="card"><div class="card-body">
 <p>Tracking Number: <?= esc($lr) ?></p>
 <table class="table"><thead><tr><th>LR/AWB</th><th>Date</th><th>Status</th><th>Amount</th></tr></thead><tbody>
 <?php foreach($b2b as $row): ?><tr><td><?= esc($row->lrnum) ?></td><td><?= esc($row->date) ?></td><td><?= esc($row->awb_status) ?></td><td><?= esc($row->lastpay) ?></td></tr><?php endforeach; ?>
 <?php foreach($b2c as $row): ?><tr><td><?= esc($row->waybill) ?></td><td><?= esc($row->date) ?></td><td><?= esc($row->status) ?></td><td><?= esc($row->lastpay) ?></td></tr><?php endforeach; ?>
 <?php if (!$b2b&&!$b2c): ?><tr><td colspan="4">No shipment found.</td></tr><?php endif; ?>
 </tbody></table>
 </div></div>
</div>