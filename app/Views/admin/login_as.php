<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs" style="min-height:500px">
            <h3>Login User Panel</h3>
            <?php if ($error=session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc($error) ?></div>
            <?php endif; ?>
            <div class="bs-example4">
                <?= form_open('admin/control/login',['target'=>'_blank','rel'=>'noopener','id'=>'loginUserForm']) ?>
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-lg-5">
                        <select class="form-control" name="login_id" id="loginCustomer" required>
                            <option value="">Select Member</option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?= (int)$customer->id ?>"><?= esc(($customer->code ? $customer->code.' - ' : '').trim($customer->first.' '.$customer->last).' ('.$customer->username.')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-primary">Login</button>
                    </div>
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
<script>
$(function(){
    $('#loginCustomer').select2({width:'100%',placeholder:'Search customer'});
    // Refresh the originating form when returning from the new tab, because the CSRF token rotates.
    var submitted = false;
    $('#loginUserForm').on('submit',function(){ submitted = true; });
    $(window).on('focus',function(){ if (submitted) location.reload(); });
});
</script>