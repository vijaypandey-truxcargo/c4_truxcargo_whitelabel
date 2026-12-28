<div class="shipping-plans-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Shipping Plans</h3>
            <div class="col-lg-12">
                <?php if ($error = session()->getFlashdata('plans_error')): ?>
                    <div class="alert alert-danger" role="alert"><?= esc($error) ?></div>
                <?php endif ?>
                <?php if ($success = session()->getFlashdata('plans_success')): ?>
                    <div class="alert alert-success" role="status"><?= esc($success) ?></div>
                <?php endif ?>
            </div>
            <div class="clearfix"></div>
            <div class="well1 white">
                <?= form_open('admin/dashboard/save_plans', ['class' => 'form-floating']) ?>
                <?= csrf_field() ?>
                <fieldset>
                    <?php
                    $titles = [1 => 'Startup', 2 => 'SME', 3 => 'Enterprise'];
                    $periods = [
                        'm' => ['monthly', 'Monthly'],
                        'q' => ['quarterly', 'Quarterly'],
                        's' => ['half', 'Semi-Yearly'],
                        'y' => ['yearly', 'Yearly'],
                    ];
                    ?>
                    <?php foreach ($plans as $plan): ?>
                        <h3><?= esc($titles[$plan->id]) ?></h3>
                        <div class="row">
                            <?php foreach ($periods as $prefix => [$column, $label]): ?>
                                <?php $field = $prefix . $plan->id; ?>
                                <div class="col-lg-3 col-sm-6">
                                    <div class="form-group">
                                        <label class="control-label" for="<?= esc($field, 'attr') ?>"><?= esc($label) ?></label>
                                        <input type="text" class="form-control1" name="<?= esc($field, 'attr') ?>"
                                               id="<?= esc($field, 'attr') ?>" inputmode="numeric" pattern="[0-9]+"
                                               value="<?= esc((string) $plan->$column, 'attr') ?>" required>
                                    </div>
                                </div>
                            <?php endforeach ?>
                        </div>
                        <hr>
                    <?php endforeach ?>
                    <div class="col-lg-12">
                        <div class="form-group">
                            <?= form_submit(['name' => 'submit', 'value' => 'Save', 'class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </fieldset>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>