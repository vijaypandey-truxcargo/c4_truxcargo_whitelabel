<style>
#viewCommentModal .modal-dialog{max-width:1180px;width:94%;margin:30px auto}
.ndr-request-header{display:flex;justify-content:space-between;align-items:center;padding:22px 26px;border-bottom:1px solid #e5e7eb}
.ndr-request-header h4{margin:0;font-size:21px;color:#18233b}
.ndr-request-layout{display:grid;grid-template-columns:320px minmax(0,1fr);gap:24px;padding:26px;background:#f7f8fc;max-height:76vh;overflow:auto}
.ndr-request-card{background:white;border:1px solid #e3e7ef;border-radius:12px;padding:20px;align-self:start}
.ndr-request-card h5{font-size:16px;margin:0 0 18px;color:#18233b}
.ndr-request-facts{margin:0}.ndr-request-facts dt{font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:#758096;margin-top:18px}.ndr-request-facts dd{margin:5px 0 0;color:#26344b;overflow-wrap:anywhere}
.ndr-request-badge{display:inline-block;padding:5px 12px;background:#eef2ff;color:#5141aa;border-radius:20px;font-size:12px}
.ndr-request-form textarea{width:100%;min-height:100px;padding:12px;border:1px solid #d4dbe7;border-radius:8px;resize:vertical}
.ndr-request-form label{display:block;margin-bottom:8px;color:#26344b}.ndr-request-form input[type=file]{display:block;margin-top:12px;max-width:100%}
.ndr-request-form small{display:block;color:#758096;margin-top:8px}.ndr-request-form button{margin-top:15px}
.ndr-request-thread{margin-top:22px}.ndr-request-comment{padding:18px 0;border-top:1px solid #edf0f5;overflow-wrap:anywhere}.ndr-request-comment:first-of-type{border-top:0}
.ndr-request-comment header{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:9px}.ndr-request-comment time{font-size:12px;color:#758096}.ndr-request-comment p{margin:0;line-height:1.6}
.ndr-request-file{display:inline-block;margin-top:10px;padding:8px 12px;background:#eef2ff;border-radius:6px}.ndr-request-notice{background:#eef7f1;padding:12px 15px;color:#276647;border-radius:8px;margin-bottom:20px}
@media(max-width:760px){.ndr-request-layout{grid-template-columns:1fr;padding:16px}.ndr-request-header{padding:18px}}
</style>
<div class="ndr-request-header">
    <h4>NDR Request #<?= (int)$record->id ?></h4>
    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal" data-dismiss="modal">Close</button>
</div>
<div class="ndr-request-layout">
    <aside class="ndr-request-card">
        <h5>Request Details</h5>
        <span class="ndr-request-badge"><?= html_escape($record->status ?: 'Open') ?></span>
        <dl class="ndr-request-facts">
            <dt>Request Type</dt><dd><?= html_escape($record->entry_type) ?></dd>
            <dt>Customer</dt><dd><?= html_escape($record->customer_name ?: trim(($customer->first ?? '').' '.($customer->last ?? ''))) ?></dd>
            <dt>Courier</dt><dd><?= html_escape($record->vendor_name) ?></dd>
            <dt>Created By</dt><dd><?= html_escape(trim(($customer->first ?? '').' '.($customer->last ?? ''))) ?></dd>
            <dt>Created Date</dt><dd><?= html_escape($record->created_date) ?></dd>
            <dt>Assigned CS</dt><dd><?= html_escape($cs->userName ?? 'Not assigned') ?></dd>
        </dl>
    </aside>
    <section>
        <div class="ndr-request-card">
            <div class="ndr-request-notice">Your request and updates are recorded here for review by your assigned CS person.</div>
            <form class="ndr-request-form" id="ndr-comment-form" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)$record->id ?>">
                <label for="ndr-new-comment"><strong>New Comment</strong></label>
                <textarea id="ndr-new-comment" name="comment" placeholder="Write your message" maxlength="10000"></textarea>
                <input type="file" name="invoice_file" aria-label="Attach invoice document" accept=".pdf,.png,.jpg,.jpeg,.bmp">
                <small>Optional attachment: PDF, PNG, JPG, JPEG or BMP. Maximum 20 MB.</small>
                <div id="ndr-comment-message" role="status"></div>
                <button type="submit" class="btn btn-success">Submit Comment</button>
            </form>
        </div>
        <div class="ndr-request-card ndr-request-thread">
            <h5><?= count($comments) ?> Comments</h5>
            <?php if (!$comments): ?><p class="text-muted">No comments yet. Add a message above to start the conversation.</p><?php endif; ?>
            <?php foreach ($comments as $comment): ?>
                <?php
                    $displayComment = (string)($comment['comment'] ?? '');
                    $author = trim((string)($comment['updated_by'] ?? ''));
                    $customerNames = array_map('strtolower', array_filter([
                        trim($customer->first ?? ''),
                        trim(($customer->first ?? '').' '.($customer->last ?? '')),
                        trim($customer->username ?? '')
                    ]));
                    $isCustomer = isset($comment['author_type'])
                        ? $comment['author_type'] === 'customer'
                        : in_array(strtolower($author), $customerNames, true);
                    $displayAuthor = $isCustomer ? $author : 'Support Team';
                    // Courier diagnostics remain available to admin/CS only.
                    if (!empty($comment['action']) && $comment['action'] !== 'CS_COMMENT') {
                        $displayComment = preg_replace('/\s*\((?:Courier update not confirmed:|Delhivery accepted the request|Bluedart accepted the request|Assigned CS review only;).*$/s', '', $displayComment);
                    }
                    if (strpos($displayComment, 'Courier update not confirmed:') !== false) {
                        $displayComment = strstr($displayComment, 'Courier update not confirmed:', true);
                        $displayComment = trim($displayComment, " \t\n\r\0\x0B(");
                    }
                    if (trim($displayComment) === '') $displayComment = 'Your request has been submitted for review by your assigned CS person.';
                ?>
                <article class="ndr-request-comment">
                    <header><strong><?= html_escape($displayAuthor) ?></strong><time><?= html_escape($comment['time'] ?? '') ?></time></header>
                    <p><?= nl2br(html_escape(html_entity_decode(strip_tags($displayComment), ENT_QUOTES, 'UTF-8'))) ?></p>
                    <?php if (!empty($comment['attachment']['file'])): ?>
                        <a class="ndr-request-file" href="<?= html_escape(base_url('ExceptionNdr/download_document/'.(int)$record->id.'/'.rawurlencode($comment['attachment']['file']))) ?>">Download <?= html_escape($comment['attachment']['name'] ?? 'document') ?></a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</div>
