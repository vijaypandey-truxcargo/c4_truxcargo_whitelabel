<div class="col-md-12 graphs">
    <div class="xs">
        <h3>Change Password</h3>
        <?php if ($error = session()->getFlashdata('password_error')): ?>
            <div class="alert alert-danger"><?= esc($error) ?></div>
        <?php endif ?>
        <?php if ($success = session()->getFlashdata('password_success')): ?>
            <div class="alert alert-success"><?= esc($success) ?></div>
        <?php endif ?>
        <div class="well1 white">
            <?= form_open('admin/dashboard/updatepass', ['class' => 'form-floating']) ?>
            <?= csrf_field() ?>
            <fieldset>
                <div class="form-group">
                    <label for="new-password">Password</label>
                    <input class="form-control1" id="new-password" type="password" name="password" placeholder="Password" autocomplete="new-password" minlength="6" required>
                </div>
                <div class="form-group">
                    <label for="confirm-password">Confirm Password</label>
                    <input class="form-control1" id="confirm-password" type="password" name="cpassword" placeholder="Confirm Password" autocomplete="new-password" minlength="6" required>
                </div>
                <button type="submit" class="btn btn-primary">Change Password</button>
            </fieldset>
            <?= form_close() ?>
        </div>
    </div>
</div>
