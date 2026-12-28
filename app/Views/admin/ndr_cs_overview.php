<?php
$overviewUrl = site_url('admin/TrackingExceptionReport/cs_overview');
$filters = $filters ?? ['customer'=>'', 'service'=>'', 'lr'=>''];
$link = function ($cs, $state = 'All', $offset = 0) use ($overviewUrl, $filters) {
    return esc($overviewUrl.'?'.http_build_query(array_merge($filters, ['cs'=>(int)$cs,'state'=>$state,'offset'=>$offset])));
};
$totals = ['assigned'=>0,'open_count'=>0,'pending_count'=>0,'closed_count'=>0];
foreach ($summary as $row) foreach ($totals as $field=>$value) $totals[$field] += (int)$row->$field;
$cards = ['assigned'=>['Assigned LRs','All'], 'open_count'=>['Open','Open'], 'pending_count'=>['Pending','Pending'], 'closed_count'=>['Closed','Closed']];
?>
<style>
.ndr-cs-cards{display:flex;gap:16px;flex-wrap:wrap;margin:24px 0}.ndr-cs-card{background:#fff;border:1px solid #e5e7eb;border-top:4px solid #7155b4;border-radius:8px;padding:20px;flex:1;min-width:150px}.ndr-cs-card strong{display:block;font-size:30px;color:#26334d;margin-top:8px}.ndr-cs-table{background:#fff;padding:20px;border-radius:8px;margin-bottom:24px}.ndr-cs-table th,.ndr-cs-table td{padding:12px!important}.ndr-cs-caption{color:#64748b}.ndr-cs-number{display:inline-block;min-width:44px;padding:6px 12px;border-radius:6px;background:#f0edfa;font-weight:600}.ndr-cs-pager{display:flex;justify-content:space-between;align-items:center;margin-top:15px;gap:10px}
</style>
<div class="master-page clearfix"><div class="col-md-12 graphs">
    <h3>CS NDR Overview</h3>
    <p class="ndr-cs-caption">Unique NDR LRs assigned through the customer's CS mapping. Delivered shipments are excluded. Latest NDR status is used; blank status is treated as Open.</p>
    <a class="btn btn-default" href="<?= site_url('admin/TrackingExceptionReport') ?>">Back to NDR List</a>
    <div class="ndr-cs-cards">
        <?php foreach ($cards as $field=>$card): ?>
            <div class="ndr-cs-card"><?= $card[0] ?><strong><?= (int)$totals[$field] ?></strong></div> 
        <?php endforeach; ?>
    </div>
    <div class="ndr-cs-table table-responsive">
        <table class="table table-striped"><thead><tr><th>CS Person</th><th>Assigned LRs</th><th>Open</th><th>Pending</th><th>Closed</th><th>Action</th></tr></thead><tbody>
            <?php foreach ($summary as $row): ?><tr>
                <td><?= esc($row->cs_name) ?></td>
                <?php foreach ($cards as $field=>$card): ?><td><a class="ndr-cs-number" href="<?= $link($row->cs_id,$card[1]) ?>"><?= (int)$row->$field ?></a></td><?php endforeach; ?>
                <td><a class="btn btn-primary btn-sm" href="<?= $link($row->cs_id) ?>">View LRs</a></td>
            </tr><?php endforeach; ?>
            <?php if (!$summary): ?><tr><td colspan="6">No assigned NDR LRs found.</td></tr><?php endif; ?>
        </tbody></table>
    </div>
    <?php if ($selected_cs): ?>
    <div class="ndr-cs-table table-responsive" id="ndr-cs-list">
        <h4><?= esc($selected_cs->cs_name) ?> — <?= esc($selected_state) ?> LRs (<?= (int)$total ?>)</h4>
        <p><?php foreach ($cards as $field=>$card): ?><a class="btn btn-default btn-sm" href="<?= $link($selected_cs->cs_id,$card[1]) ?>"><?= $card[0] ?> (<?= (int)$selected_cs->$field ?>)</a> <?php endforeach; ?></p>
        <form method="get" action="<?= esc($overviewUrl) ?>" style="display:flex;gap:12px;flex-wrap:wrap;align-items:end;margin:20px 0">
            <input type="hidden" name="cs" value="<?= (int)$selected_cs->cs_id ?>">
            <input type="hidden" name="state" value="<?= esc($selected_state) ?>">
            <?php foreach (['customer'=>'Customer Name / Code','service'=>'Service','lr'=>'LR / AWB'] as $field=>$label): ?>
                <div style="flex:1;min-width:170px"><label for="cs-search-<?= $field ?>"><?= $label ?></label><input id="cs-search-<?= $field ?>" type="search" name="<?= $field ?>" class="form-control" value="<?= esc($filters[$field]) ?>" placeholder="Search <?= $label ?>"></div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-primary">Search</button>
            <a class="btn btn-default" href="<?= esc($overviewUrl.'?'.http_build_query(['cs'=>(int)$selected_cs->cs_id,'state'=>$selected_state])) ?>">Reset</a>
        </form>
        <table class="table table-striped"><thead><tr><th>#</th><th>LR / AWB</th><th>Customer</th><th>Service</th><th>Status</th><th>Event Date</th><th>Comment</th></tr></thead><tbody>
            <?php foreach ($res as $index=>$row): ?><tr>
                <td><?= $offset+$index+1 ?></td>
                <td><a href="<?= esc(site_url('admin/dashboard/summary').'?lrn='.rawurlencode($row->awb_no)) ?>" target="_blank" rel="noopener noreferrer"><?= esc($row->awb_no) ?></a></td>
                <td><?= esc($row->customer_name) ?><br><small><?= esc($row->customer_code) ?></small></td>
                <td><?= esc($row->service_name ?: 'Not assigned') ?></td><td><?= esc($row->request_status) ?></td><td><?= esc($row->event_datetime) ?></td>
                <td><button class="btn btn-default btn-sm" type="button" onclick="openNdrCsComment(<?= (int)$row->id ?>)"><i class="fa fa-comment"></i> View</button>
                    <?php if (!empty($unread_counts[$row->id])): ?><span class="badge" style="background:#dc3545" id="ndr-cs-new-<?= (int)$row->id ?>"><?= (int)$unread_counts[$row->id] ?> New</span><?php endif; ?>
                </td>
            </tr><?php endforeach; ?>
            <?php if (!$res): ?><tr><td colspan="7">No LRs in this status.</td></tr><?php endif; ?>
        </tbody></table>
        <div class="ndr-cs-pager"><span><?= $total ? $offset+1 : 0 ?>–<?= min($offset+20,$total) ?> of <?= (int)$total ?></span><div>
            <?php if ($offset>0): ?><a class="btn btn-default" href="<?= $link($selected_cs->cs_id,$selected_state,max(0,$offset-20)) ?>">Previous</a><?php endif; ?>
            <?php if ($offset+20<$total): ?><a class="btn btn-default" href="<?= $link($selected_cs->cs_id,$selected_state,$offset+20) ?>">Next</a><?php endif; ?>
        </div></div>
    </div>
    <?php endif; ?>
</div></div>
<div class="modal fade" id="ndrCsCommentModal"><div class="modal-dialog modal-lg"><div class="modal-content" id="ndrCsCommentBody"></div></div></div>
<script>
function openNdrCsComment(id) {
    $.post(<?= json_encode(site_url('admin/TrackingExceptionReport/view_comment')) ?>, {[csrfName]:csrfHash,id:id}, function(html){
        $('#ndrCsCommentBody').html(html);
        $('#ndrCsCommentModal').modal('show');
        $('#ndr-cs-new-'+id).remove();
    }).fail(function(){alert('Unable to load comments.');});
}
</script>

<script>
$(document).ajaxComplete(function(event,xhr){
    var token=xhr.getResponseHeader('X-CSRF-Token');
    if(token){
        csrfHash=token;
        $('input[type="hidden"]').filter(function(){return this.name===csrfName;}).val(token);
    }
});
</script>