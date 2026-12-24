<?php
$selectedCommodity = '';
foreach ($products as $product) {
    if ((string)$selected_desc === (string)$product->product_name) {
        $selectedCommodity = (string)$product->commodity_id;
        break;
    }
}
?>
<select name="description" id="description" class="form-control" required data-dtdc-product="1"
    onchange="document.getElementById('dtdc_commodity_id').value=this.options[this.selectedIndex].getAttribute('data-commodity-id') || '';">
    <option value="">Select Product</option>
    <?php foreach ($products as $product): ?>
        <option value="<?= html_escape($product->product_name); ?>" data-commodity-id="<?= html_escape($product->commodity_id); ?>" <?= (string)$selected_desc === (string)$product->product_name ? 'selected' : ''; ?>><?= html_escape($product->product_name); ?></option>
    <?php endforeach; ?>
</select>
<input type="hidden" name="dtdc_commodity_id" id="dtdc_commodity_id" value="<?= html_escape($selectedCommodity); ?>">
 