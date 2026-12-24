<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Customer Rates</title>
<style>
@page { margin: 24px; }
body { font-family: DejaVu Sans, sans-serif; font-size: 8px; color: #25334a; }
h1 { font-size: 18px; color: #172554; margin: 0 0 12px; }
.service { page-break-before: always; }
.service.first { page-break-before: auto; }
table { width: 100%; border-collapse: collapse; table-layout: fixed; }
td { border: 1px solid #d5dce6; padding: 5px 4px; vertical-align: top; word-wrap: break-word; }
tr { page-break-inside: avoid; }
.heading td { background: #172554; color: white; font-weight: bold; }
.matrix td { text-align: center; }
.gap td { border: none; height: 7px; padding: 0; }
</style></head><body>
<?php foreach ($sheets as $sheetIndex => $sheet): ?>
<div class="service <?= $sheetIndex === 0 ? 'first' : '' ?>">
<h1><?= html_escape($sheet['service']->name) ?> — Customer Rates</h1>
<table>
<?php
$mergeMap = [];
foreach ($sheet['merges'] as $merge) {
    if (preg_match('/^([A-Z]+)(\d+):([A-Z]+)(\d+)$/', $merge, $parts) && $parts[2] === $parts[4]) {
        $columnIndex = function ($letters) {
            $number = 0;
            foreach (str_split($letters) as $letter) $number = $number * 26 + ord($letter) - 64;
            return $number - 1;
        };
        $start = $columnIndex($parts[1]);
        $mergeMap[(int)$parts[2]][$start] = $columnIndex($parts[3]) - $start + 1;
    }
}
$inMatrix = false;
foreach ($sheet['rows'] as $rowIndex => $row):
    $first = (string)($row[0] ?? '');
    $heading = in_array($first, ['RATE MATRIX', 'ZONE OVERVIEW', 'ADDITIONAL CHARGES', 'Fuel & Diesel Surcharge Policy', 'Additional Information & Terms'], true);
    if ($heading) $inMatrix = $first === 'RATE MATRIX';
?>
<tr class="<?= !$row ? 'gap' : ($heading ? 'heading' : ($inMatrix ? 'matrix' : '')) ?>">
<?php if (!$row): ?>
<td colspan="16"></td>
<?php elseif (count($row) === 1 || $heading): ?>
<td colspan="16"><?= nl2br(html_escape(implode(' ', array_filter($row, 'strlen')))) ?></td>
<?php elseif ($rowIndex < 2): ?>
<?php foreach ($row as $value): ?><td colspan="4"><?= html_escape($value) ?></td><?php endforeach; ?>
<?php elseif ($first !== '' && count(array_filter(array_slice($row, 2), 'strlen')) === 0): ?>
<td colspan="5"><?= html_escape($first) ?></td><td colspan="11"><?= nl2br(html_escape($row[1] ?? '')) ?></td>
<?php else: ?>
<?php for ($column = 0; $column < 16;): $span = $mergeMap[$rowIndex + 1][$column] ?? 1; ?>
<td colspan="<?= $span ?>"><?= nl2br(html_escape((string)($row[$column] ?? ''))) ?></td>
<?php $column += $span; endfor; ?>
<?php endif; ?>
</tr>
<?php endforeach; ?>
</table></div>
<?php endforeach; ?>
</body></html> 
