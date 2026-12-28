<?php
namespace App\Models;

use Config\Database;
use InvalidArgumentException;

class CustomerWeightRates
{
    const MODES = ['SURFACE', 'AIR', 'DP'];

    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function rows_for_mode($rows, $mode)
    {
        $mode = strtoupper(trim($mode));
        if ($mode === 'ROAD') $mode = 'SURFACE';
        $legacy = [];
        $specific = [];
        foreach ($rows as $row) {
            $stored = $row['rate_mode'] ?? 'ALL';
            if ($stored === 'ALL') $legacy[] = $row;
            if ($stored === $mode) $specific[] = $row;
        }
        return $specific ?: $legacy;
    }

    public function validate_groups($groups)
    {
        if (!is_array($groups) || array_diff(array_keys($groups), self::MODES)) {
            throw new InvalidArgumentException('Invalid weight addition mode.');
        }
        $result = [];
        foreach (self::MODES as $mode) {
            $rows = $groups[$mode] ?? [];
            if (!is_array($rows) || count($rows) > 1) {
                throw new InvalidArgumentException('Only one weight configuration is allowed for '.$mode.'.');
            }
            if (!$rows) continue;
            $input = reset($rows);
            if (is_array($input) && !array_filter($input, static function ($value) { return $value !== ''; })) continue;
            foreach ($this->validate_rows($rows) as $row) {
                $row['rate_mode'] = $mode;
                $result[] = $row;
            }
        }
        return $result;
    }

    public function for_customer($customerId)
    {
        return $this->db->table('customer_weight_addition_rates')->where('customer_id', $customerId)
            ->orderBy('lower_wt_box', 'ASC')->get()->getResultArray();
    }

    public function shipment_quote($weight, $slabs)
    {
        if (!$slabs || $weight <= 0) return null;
        $first = array_shift($slabs);
        $covered = (float) $first['upper_wt_box'];
        $billed = $covered;
        $freight = (float) $first['rate'];
        foreach ($slabs as $slab) {
            if ($weight <= $covered) break;
            $step = (float) $slab['on_addition'];
            if ((float) $slab['lower_wt_box'] !== $covered || $step <= 0) return null;
            $end = min($weight, (float) $slab['upper_wt_box']);
            $units = ceil(round(($end - $covered) / $step, 10));
            $freight += $units * (float) $slab['rate'];
            $billed += $units * $step;
            $covered = $end;
        }
        return $weight <= $covered ? ['weight' => $billed, 'freight' => round($freight, 2)] : null;
    }

    public function validate_rows($rows)
    {
        if (!is_array($rows)) {
            throw new InvalidArgumentException('Invalid weight addition configuration.');
        }

        $result = [];
        foreach (array_values($rows) as $index => $input) {
            $row = [];
            foreach (['on_addition', 'lower_wt_box', 'upper_wt_box', 'rate'] as $field) {
                $value = $input[$field] ?? null;
                if (!is_string($value) || !preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D', trim($value))) {
                    throw new InvalidArgumentException('Enter all four amounts with up to two decimal places in weight addition row ' . ($index + 1) . '.');
                }
                $row[$field] = trim($value);
            }
            if ($row['on_addition'] <= 0 || $row['upper_wt_box'] <= $row['lower_wt_box']) {
                throw new InvalidArgumentException('Check the addition and weight limits in row ' . ($index + 1) . '.');
            }
            $result[] = $row;
        }
        usort($result, function ($a, $b) { return $a['lower_wt_box'] <=> $b['lower_wt_box']; });
        foreach ($result as $index => $row) {
            if ($index && $row['lower_wt_box'] < $result[$index - 1]['upper_wt_box']) {
                throw new InvalidArgumentException('Weight addition ranges must not overlap.');
            }
        }
        return $result;
    }

    // Called inside the customer save transaction, after the parent row is written.
    public function replace_rows($customerId, $rows)
    {
        if (!$this->db->table('customer_weight_addition_rates')->where('customer_id', $customerId)->delete()) {
            return false;
        }
        foreach ($rows as &$row) {
            $row['customer_id'] = $customerId;
        }
        unset($row);
        return !$rows || $this->db->table('customer_weight_addition_rates')->insertBatch($rows) === count($rows);
    }
}
