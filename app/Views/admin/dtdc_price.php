<style>
    .dtdc-rates { max-width:1000px; }
    .dtdc-rates .table th, .dtdc-rates .table td { vertical-align:middle; }
    .dtdc-rates .table th { background:#f5f5f5; }
    .dtdc-rates .table { margin-bottom:25px; }
</style>
<div id="page-wrapper"><div class="col-md-12 graphs"><div class="xs">
    <h3>DTDC Price</h3>
    <div class="bs-example4 dtdc-rates">
        <?php foreach ($groups as $service=>$rates): if (!$rates) continue;
            $columns = $service === 'DOX/Parcel' ? ['rate_250gm'=>'250 GM', 'rate_500gm'=>'500 GM', 'additional_500gm'=>'Additional 500 GM', 'above_5kg'=>'Above 5 KG — Per KG'] : ['above_5kg'=>'Above 5 KG — Per KG']; ?>
            <div class="table-responsive"><table class="table table-bordered">
                <thead><tr><th><?= html_escape($service); ?></th><?php foreach ($columns as $label): ?><th><?= html_escape($label); ?></th><?php endforeach; ?></tr></thead>
                <tbody>
                    <?php foreach ($rates as $rate): ?><tr>
                        <td><?= html_escape(ucwords(strtolower($rate->zone))); ?></td>
                        <?php foreach ($columns as $field=>$label): ?><td>
                            <?= html_escape($rate->$field); ?>
                        </td><?php endforeach; ?>
                    </tr><?php endforeach; ?>
                    <?php foreach (['fuel_percent'=>'FS', 'gst_percent'=>'GST'] as $field=>$label): ?><tr>
                        <td><strong><?= $label; ?> (%)</strong></td><td colspan="<?= count($columns); ?>">
                            <?= html_escape($rates[0]->$field); ?> %
                        </td>
                    </tr><?php endforeach; ?>
                </tbody>
            </table></div>
        <?php endforeach; ?>
    </div>
</div></div></div>
