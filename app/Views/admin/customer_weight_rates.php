<div class="clearfix"></div>
<hr>
<h3>Weight Addition Rate Configuration</h3>
<?php
$fields = [
    'on_addition' => 'Weight (kg)',
    'lower_wt_box' => 'Min Weight (kg/box)',
    'upper_wt_box' => 'Max Weight (kg/box)',
    'rate' => 'Min Rate'
];
foreach (Customer_weight_rates::MODES as $mode):
    $rows = $this->weight_rates->rows_for_mode($weight_rates ?? [], $mode);
    $row = $rows[0] ?? [];
?>
<div class="col-md-12">
    <h4><?= $mode === 'DP' ? 'DP' : ucfirst(strtolower($mode)) ?></h4>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead><tr>
                <?php foreach ($fields as $label): ?><th scope="col"><?= $label ?></th><?php endforeach; ?>
            </tr></thead>
            <tbody><tr>
                <?php foreach ($fields as $field => $label): ?>
                <td><input type="number" class="form-control" aria-label="<?= $mode.' '.$label ?>"
                    name="weight_rates[<?= $mode ?>][0][<?= $field ?>]"
                    value="<?= html_escape((string)($row[$field] ?? '')) ?>"
                    step="0.01" min="<?= $field === 'on_addition' ? '0.01' : '0' ?>" max="9999999999.99"></td>
                <?php endforeach; ?>
            </tr></tbody>
        </table>
    </div>
</div>
<?php endforeach; ?>
<input type="hidden" name="weight_rates_complete" value="2">