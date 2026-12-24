<div class="form-group">
    <label for="vendor-air-service">Blue Dart Air Service</label>
    <select id="vendor-air-service" name="air_service" class="form-control">
        <option value="">Select air service</option>
        <?php foreach (['DP', 'APEX'] as $product): ?>
            <option value="<?= $product ?>" <?= ($vendor->air_service ?? '') === $product ? 'selected' : '' ?>><?= $product ?></option>
        <?php endforeach; ?>
    </select>
</div>
<table class="table table-bordered">
    <thead><tr><th scope="col">Service</th><th scope="col">Minimum Weight</th><th scope="col">Min Freight</th></tr></thead>
    <tbody>
    <?php foreach (['surface' => 'Surface', 'dp' => 'DP', 'apex' => 'APEX'] as $prefix => $label): ?>
        <tr>
            <th scope="row"><?= $label ?></th>
            <?php foreach (['min_weight' => 'Minimum Weight', 'min_freight' => 'Min Freight'] as $suffix => $title):
                $field = $prefix . '_' . $suffix; ?>
                <td><input class="form-control" type="number" min="0" step="0.01" name="<?= $field ?>"
                    aria-label="<?= $label . ' ' . $title ?>" value="<?= html_escape($vendor->$field ?? '') ?>"></td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p class="help-block">Enter a minimum weight or freight for at least one service.</p>
