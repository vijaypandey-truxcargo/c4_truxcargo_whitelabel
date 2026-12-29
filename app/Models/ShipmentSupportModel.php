<?php
namespace App\Models;

class ShipmentSupportModel extends MasterSupportModel
{
    public function getSaleZonesByPincode($origin,$destination,$service_id=null)
    {
        $builder=$this->db->table('sales_pincode')->select('pincode,sale_zone,state,oda,oda_distance,service_id')->whereIn('pincode',[$origin,$destination]);
        if ($service_id) $builder->where('service_id',$service_id);
        return $builder->get()->getResult();
    }

    public function customerServiceGet($service_id,$login_id)
    {
        return $this->db->table('customer_service_charge')->where('service_id',$service_id)->where('status',1)
            ->groupStart()->where('FIND_IN_SET('.(int)$login_id.',customer_id) > 0',null,false)->orWhere('customer_id','')->orWhere('customer_id IS NULL',null,false)->groupEnd()
            ->orderBy('id','DESC')->get(1)->getRow();
    }

    public function getVendorRateModifier($vendor_id)
    {
        return $this->db->table('rate_modifier rm')->select('rm.*,c.name AS charge_name,c.rate_type,c.apply_on_order_creation')
            ->join('charge c','c.id=rm.charge_id','left')->where('c.apply_on_order_creation',1)->where('rm.status',1)
            ->where('rm.vendor_id',$vendor_id)->where('rm.billing_type','PURCHASE')->where('rm.effective_from <=',date('Y-m-d'))->get()->getResult();
    }
    public function getBlueDartOdaCharge($distance, $weight, $state)
    {
        $distance = (float)$distance;
        $weight   = (float)$weight;
        $state    = strtoupper(trim($state));
        $oda_amount = 0;

        $jk_ne_states = [ 'JAMMU AND KASHMIR', 'ASSAM', 'MANIPUR', 'MEGHALAYA', 'MIZORAM', 'NAGALAND', 'TRIPURA', 'ARUNACHAL PRADESH', 'SIKKIM' ];

        if (in_array($state, $jk_ne_states)) {
            // ₹15 per kg OR minimum ₹3000
            $oda_amount = max($weight * 15, 3000);
            return round($oda_amount, 2);
        }

        // DISTANCE > 500 KM RULE
        if ($distance > 500) {
            $km_charge = $distance * 14;   // ₹14 per km
            $kg_charge = $weight * 5;      // ₹5 per kg
            $oda_amount = max($km_charge, $kg_charge);
            return round($oda_amount, 2);
        }

       //  MATRIX BASED (51–500 KM)

        if ($distance < 51) {
            return 0; // No ODA under 50 km
        }

        // 🔹 Weight Slab Selection
        if ($weight <= 100) {
            $col = 'kg_0_100';
        } elseif ($weight <= 250) {
            $col = 'kg_101_250';
        } elseif ($weight <= 500) {
            $col = 'kg_251_500';
        } elseif ($weight <= 1000) {
            $col = 'kg_501_1000';
        } else {
            $col = 'kg_1001_1500';
        }

        // 🔹 Fetch All Slabs
        $rows = $this->db->table('oda_rate_matrix')->get()->getResult();

        if (!$rows) {
            return 0;
        }

        foreach ($rows as $row) {

            // distance_range format: "151-200 Kms"
            if (preg_match('/(\d+)-(\d+)/', $row->distance_range, $match)) {

                $min = (int)$match[1];
                $max = (int)$match[2];

                if ($distance >= $min && $distance <= $max) {

                    if (isset($row->$col)) {
                        return round((float)$row->$col, 2);
                    }
                }
            }
        }

        return 0;
    }
    

}