<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3>Bulk MPS Generate</h3>
            <div class="well1 white">
                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger" role="alert"><?= html_escape($error); ?></div>
                <?php endif; ?>
                <?= form_open('admin/order/bulk_mps'); ?>
                    <div class="form-group">
                        <label for="lrnums">LR numbers</label>
                        <textarea id="lrnums" name="lrnums" class="form-control" rows="5" required placeholder="58166933403,421863148,421859460" aria-describedby="lrnums-help"><?= html_escape($lrnums); ?></textarea>
                        <p id="lrnums-help" class="help-block">Enter LR numbers separated by commas. Labels will be generated for every box.</p>
                    </div>
                    <button type="submit" class="btn btn-primary">Generate MPS Labels</button>
                <?= form_close(); ?>
            </div>
        </div>
    </div>
</div>
