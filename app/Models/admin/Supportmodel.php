<?php
class Supportmodel extends CI_Model{

    public function show($table,$order='DESC'){
        $q = $this->db->order_by('id',$order)
                  ->get($table) ;
        return $q->result();
    }
     public function insert($table,$post){
       $this->db->insert($table,$post);
      return  $this->db->insert_id();
    }
    public function save_activity_log($post){
      $previousInsertId = $this->db->insert_id();
      $CI =& get_instance();
      $CI->load->library('ActivityLogger');
      return $CI->activitylogger->logLegacy((array)$post, $previousInsertId);
    }  
     public function delete($table,$id){
        return $this->db->delete($table,['id'=>$id]);
    }
    public function find($table,$id){
       $q = $this->db->where('id',$id)
                     ->get($table);
       return $q->row();
    }
     public function find_col($table,$col,$id){
       $q = $this->db->select($col)
                     ->where('id',$id)
                     ->get($table);
       return $q->row();
    }
    public function single($table,$order='ASC'){
        $q = $this->db->order_by('id',$order)
                  ->get($table) ;
        return $q->row();
    }

    public function update($table,$post,$id){
       return $this->db->where('id',$id)
                 ->update($table,$post);
    }
    public function getRows($table,$params = array()){
         $q= $this->db->select('id')
                     ->where($params)
                    ->get($table);
           return $q->num_rows();
    }
    public function distinct_getRows($table,$col , $condition = array()){
          $this->db->select($col);
         $this->db->distinct();
          $this->db->where($condition);
         $q = $this->db->get($table);
        return $q->num_rows();
    }
    public function show_limit_distinct($table,$col,$limit, $start, $order , $condition = array()){
        $id = explode(',',$col);
          $this->db->select($col);
         $this->db->distinct();
         $this->db->order_by($id[0],$order);
         $this->db->limit($limit, $start);
         $this->db->where($condition);
         $q = $this->db->get($table);
         return $q->result();
     }

    public function update_condition($table, $data, $condition = array()) {
        if(!empty($data)){
             $update = $this->db->update($table, $data, $condition);
            return $update?true:false;
        }
        return false;
    }

    public function show_limit($table,$limit, $start, $order , $condition = array()){
        $q = $this->db->where($condition)
                      ->order_by('id',$order)
                      ->limit($limit, $start)
                      ->get($table) ;
        return $q->result();
    }
    public function show_limit_col($table,$col,$limit, $start, $order , $condition = array()){
        $q = $this->db->select($col)
                      ->where($condition)
                      ->order_by('id',$order)
                      ->limit($limit, $start)
                      ->get($table) ;
        return $q->result();
    }
    public function show_limit_col1($table,$col,$limit, $start, $order , $ocol,$condition = array()){
        $q = $this->db->select($col)
                      ->where($condition)
                      ->order_by($ocol,$order)
                      ->limit($limit, $start)
                      ->get($table) ;
        return $q->result();
    }
    public function search($table,$condition = array(),$order='DESC'){
          $q = $this->db->where($condition)
                      ->order_by('id',$order)
                     ->get($table);
       return $q->row();
    }
     public function search_col($table,$col,$condition = array(),$order='DESC'){
          $q = $this->db->select($col)
                      ->where($condition)
                      ->order_by('id',$order)
                     ->get($table);
       return $q->row();
    }
    public function show_condition($table,$order,$condition = array()){
        $q = $this->db->where($condition)
                  ->order_by('id',$order)
                  ->get($table) ;
        return $q->result();
    }
     public function delete_condition($table,$condition = array()){
        return $this->db->delete($table,$condition);
    }

    public function distinct_rows($table,$col , $order , $condition = array()){
         $id = explode(',',$col);
         $this->db->select($col);
         $this->db->distinct();
         $this->db->order_by($id[0],$order);
         $this->db->where($condition);
         $q = $this->db->get($table);
        return $q->result();
    }

    public function select_rows($table,$col , $order , $condition = array()){
         $this->db->select($col);
          $this->db->order_by('id',$order);
         $this->db->where($condition);
     //  $this->db->limit(2);
          $q = $this->db->get($table);
        return $q->result();
    }
    public function select_rows_limit($table,$col , $order ,$limit, $condition = array()){
         $this->db->select($col);
          $this->db->distinct();
          $this->db->order_by('id',$order);
         $this->db->where($condition);
         $this->db->limit($limit);
          $q = $this->db->get($table);
        return $q->result();
    }

    public function rows_notin($table1,$col1 , $table2,$col2, $condition = array()){
        $sql="SELECT ".$col1." FROM ".$table1." a WHERE a.".$col1." NOT IN (SELECT b.".$col2." FROM ".$table2." b) and ".$condition;
        $q= $this->db->query($sql);
        return $q->result();
    }


    public function show_limit_inner($table1,$table2,$col,$limit, $start, $by,$order , $condition1, $condition = array()){
        $q = $this->db->select($col)
                      ->from($table1)
                      ->join($table2,$condition1)
                      ->where($condition)
                      ->order_by($by,$order)
                      ->limit($limit, $start)
                      ->get() ;
        return $q->result();
    }
    public function gstr1_num($condition){
        $sql = "SELECT T1.login_id, T2.login_id FROM b2b_billing T1 LEFT OUTER JOIN b2c_billing T2 ON T1.login_id = T2.login_id where ".$condition." UNION SELECT T1.login_id, T2.login_id FROM b2b_billing T1 RIGHT OUTER JOIN b2c_billing T2 ON T1.login_id = T2.login_id where ".$condition;
        $q= $this->db->query($sql);
        return $q->num_rows();
    }
    public function gstr1_limit($limit, $start,$condition){
        $sql = "SELECT T1.login_id, T2.login_id FROM b2b_billing T1 LEFT OUTER JOIN b2c_billing T2 ON T1.login_id = T2.login_id where ".$condition." UNION SELECT T1.login_id, T2.login_id FROM b2b_billing T1 RIGHT OUTER JOIN b2c_billing T2 ON T1.login_id = T2.login_id where ".$condition." limit ".$start.", ".$limit;
        $q= $this->db->query($sql);
        return $q->result();
    }
    public function union($table,$table1,$col,$condition,$condition1){
        $sql = "SELECT ".$col." FROM ".$table." where ".$condition." UNION SELECT ".$col." FROM ".$table1."  where ".$condition1;
        $q= $this->db->query($sql);
        return $q->result();
    }


    public function getRows_inner($table1,$table2,$col, $condition1, $condition = array()){
        $q = $this->db->select($col)
                      ->from($table1)
                      ->join($table2,$condition1)
                      ->where($condition)
                      ->get() ;
        return $q->num_rows();
    }
    public function inner_join($table1,$table2,$col, $condition1, $condition = array()){
        $q = $this->db->select($col)
                      ->from($table1)
                      ->join($table2,$condition1)
                      ->where($condition)
                      ->get() ;
        return $q->result();
    }
    public function inner_join_distinct($table1,$table2,$col, $condition1, $condition = array()){
        $q = $this->db->select($col)
                      ->distinct()
                      ->from($table1)
                      ->join($table2,$condition1)
                      ->where($condition)
                      ->get() ;
        return $q->result();
    }
    public function top_order($condition){
        $q = $this->db->select('login_id, COUNT(lrnum) AS lrnum')
                      ->from('order_waybills')
                      ->where($condition)
                      ->group_by('login_id')
                      ->order_by('2','DESC')
                      ->limit(20)
                      ->get() ;
        return $q->result();
    }
     public function top_order_b2c($condition){
        $q = $this->db->select('login_id, COUNT(waybill) AS waybill')
                      ->from('b2c_waybills')
                      ->where($condition)
                      ->group_by('login_id')
                      ->order_by('2','DESC')
                      ->limit(10)
                      ->get() ;
        return $q->result();
    }
    public function b2c_weight($condition){
        $q= $this->db->select('SUM(charged_weight) AS weight')
               ->where($condition)
                     ->get('b2c_waybills');
       return $q->row()->weight;
    }
    public function remittance($condition){
        $q= $this->db->select('SUM(cod_amount) AS amount')
               ->where($condition)
                     ->get('b2c_waybills');
       return $q->row()->amount;
    }
    public function remittance_b2c($condition){
        $q= $this->db->select('SUM(profit) AS amount')
               ->where($condition)
                     ->get('b2c_waybills');
       return $q->row()->amount;
    }
    public function remittanceb2b($condition){
        $q= $this->db->select('SUM(amount) AS amount')
               ->where($condition)
                     ->get('order_waybills');
       return $q->row()->amount;
    }
    public function remittance_franchise($condition){
        $q= $this->db->select('SUM(profit) AS amount')
               ->where($condition)
                     ->get('order_waybills');
       return $q->row()->amount;
    }
   public function inner_join_sum($table1,$table2,$col, $condition1, $condition = array()){
        $q = $this->db->select('SUM('.$col.') AS AMOUNT')
                      ->from($table1)
                      ->join($table2,$condition1)
                      ->where($condition)
                      ->get() ;
        return $q->row()->AMOUNT;
    }

    public function wallet($condition){
        $q= $this->db->select('SUM(AMOUNT) AS AMOUNT')
               ->where($condition)
                     ->get('wallet');
       return $q->row()->AMOUNT;
    }
    public function invoice($table,$col,$condition){
        $q= $this->db->select('SUM('.$col.') AS AMOUNT')
               ->where($condition)
                     ->get($table);
       return $q->row()->AMOUNT;
    }

    public function sum($table,$condition){
        $q= $this->db->select('SUM(amount) AS amount')
               ->where($condition)
                     ->get($table);
       return $q->row()->amount;
    }
    function getRows_db1($table,$params = array()){
          $otherdb = $this->load->database('otherdb1', TRUE);
         $q= $otherdb->select('id')
                    ->where($params)
                    ->get($table);
           return $q->num_rows();
    }

    public function show_limit_db1($table,$limit, $start, $order , $condition = array()){
     $otherdb = $this->load->database('otherdb1', TRUE);
        $q = $otherdb->where($condition)
                      ->order_by('id',$order)
                      ->limit($limit, $start)
                      ->get($table) ;
        return $q->result();
    }



    public function show_limit_db($table,$limit, $start, $order , $condition = array()){
         $otherdb = $this->load->database('otherdb', TRUE);
        $q = $otherdb->where($condition)
                      ->order_by('id',$order)
                      ->limit($limit, $start)
                      ->get($table) ;
        return $q->result();
    }
    public function delete_db($table,$id){
          $otherdb = $this->load->database('otherdb1', TRUE);
        return $otherdb->delete($table,['id'=>$id]);
    }
     public function find_db($table,$id){
        $otherdb = $this->load->database('otherdb1', TRUE);
       $q = $otherdb->where('id',$id)
                     ->get($table);
       return $q->row();
    }

    public function trux($id){
        $sql = "select state from pickup where login_id='".$id."' group by state order by count(*) desc LIMIT 1";
        $q= $this->db->query($sql);
        return $q->row();
    }

     public function show_db($table,$order,$condition = array()){
        $otherdb = $this->load->database('otherdb1', TRUE);
        $q = $otherdb->where($condition)
                  ->order_by('id',$order)
                  ->get($table) ;
        return $q->result();
    }
    public function update_db($table,$post,$id){
         $otherdb = $this->load->database('otherdb1', TRUE);
        return $otherdb->where('id',$id)
                 ->update($table,$post);
    }
    public function insert_db($table,$post){
         $otherdb = $this->load->database('otherdb1', TRUE);
         $otherdb->insert($table,$post);
         return  $otherdb->insert_id();
    }
    function getRows_db($table,$params = array()){
          $otherdb = $this->load->database('otherdb1', TRUE);
         $q= $otherdb->select('id')
                    ->where($params)
                    ->get($table);
           return $q->num_rows();
    }

    public function getRateModifiers($limit, $start, $condition)
    {
        $this->db->select('rate_modifier.*, charge.name');
        $this->db->from('rate_modifier');
        $this->db->join('charge', 'charge.id = rate_modifier.charge_id', 'left');
        $this->db->where($condition);
        $this->db->limit($limit, $start);
        $this->db->order_by('rate_modifier.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_service_with_vendor()
    {
        $this->db->select('service.*, vendor.name as vendor_name');
        $this->db->from('service');
        $this->db->join('vendor', 'vendor.id = service.vendor', 'left');
        $this->db->where('service.status', 1);
        $this->db->where('vendor.status', 1);
        return $this->db->get()->result();
    }
    public function find_by_pincode($table, $pincode)
    {
        return $this->db ->where('pincode', $pincode) ->get($table) ->row();
    }

    public function select_rows_where($table, $select='*', $order='ASC', $where=[], $limit='', $where_in = [])
    {
        $this->db->select($select);
        $this->db->from($table);
        if (!empty($where)) {
            $this->db->where($where);
        }
        if (!empty($where_in)) {
            $this->db->where_in('id', $where_in);
        }
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->order_by('id', $order)->get()->result();
    }
    
   public function get_rate_modifier_details()
    {
        $customer_id = $this->session->userdata('login_id');
        $sql = "
            SELECT t.*
            FROM (
                    SELECT rm.*, c.name AS charge_name FROM rate_modifier rm LEFT JOIN charge c ON c.id = rm.charge_id WHERE rm.status = 1 AND
                    rm.billing_type = 'SALE' AND ( FIND_IN_SET(?, rm.customer_id) > 0 OR rm.customer_id = '' OR rm.customer_id IS NULL ) ORDER BY rm.customer_id DESC
                ) as t
            GROUP BY t.charge_id";

        return $this->db->query($sql, [$customer_id])->result();
    }


    /* ================= MATRIX ================= */
    public function get_matrix_by_mode($mode, $login_id)
    {
        $this->db->where('panel', $mode);
        $this->db->group_start()
                ->where('login_id', $login_id)
                ->or_where('login_id', '')
                ->group_end();
        $this->db->order_by('panel', 'ASC');

        return $this->db->get('matrix')->result();
    }

    public function get_overweight_modifiers($login_id)
    {
        $sql = "
            SELECT 
                rm.*,
                c.name AS charge_name,
                s.name AS service_name
            FROM rate_modifier rm
            LEFT JOIN charge c ON c.id = rm.charge_id
            INNER JOIN service s ON FIND_IN_SET(s.id, rm.service_id)
            WHERE rm.status = 1
              AND rm.billing_type = 'SALE'
              AND (
                    FIND_IN_SET(?, rm.customer_id) > 0
                    OR rm.customer_id = ''
                    OR rm.customer_id IS NULL
                  )
            ORDER BY rm.customer_id DESC
        ";

        return $this->db->query($sql, [$login_id])->result();
    }

    /**
     * Return overweight grouped by service name
     */
    
    public function get_overweight_by_service($login_id)
    {
        $rows = $this->get_overweight_modifiers($login_id);

        $data = [];
        foreach ($rows as $row) {
            $data[$row->service_name][] = $row;
        }

        return $data;
    }
    
    public function getSaleZonesByPincode($origin, $destination, $service_id = null)
    {
        $this->db
            ->select('pincode, sale_zone, state, oda, oda_distance, service_id')
            ->from('sales_pincode')
            ->where_in('pincode', [$origin, $destination]);

        // SERVICE FILTER
        if (!empty($service_id)) {
            $this->db->where('service_id', $service_id);
        }
        
        $this->db->order_by("FIELD(pincode, '$origin', '$destination')");

        $query = $this->db->get();

        if ($query->num_rows() < 2) {
            return false;
        }

        return $query->result();
    }
    
    // public function getSaleZonesByPincode($origin, $destination)
    // {
    //     $query = $this->db
    //         ->select('pincode,sale_zone,state,oda,oda_distance,service_id')
    //         ->from('sales_pincode')
    //         ->where_in('pincode', [$origin, $destination])
    //         ->get();

    //     if ($query->num_rows() < 2) {
    //         return false; // one or both pincodes not found
    //     }

    //     return $query->result();
    // }

    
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
        $rows = $this->db->get('oda_rate_matrix')->result();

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
    
    public function getCustomerServiceCharge($limit, $start, $condition)
    {
        $this->db->select("
            customer_service_charge.*,
            CONCAT(registration.first, ' ', registration.last) as customer_name,
            service.name as service_name,
            vendor.name as vendor_name
        ");

        $this->db->from('customer_service_charge');

        $this->db->join('registration', 'registration.id = customer_service_charge.customer_id', 'left');
        $this->db->join('service', 'service.id = customer_service_charge.service_id', 'left');
        $this->db->join('vendor', 'vendor.id = customer_service_charge.vendor_id', 'left');

        $this->db->where($condition);
        $this->db->limit($limit, $start);

        return $this->db->get()->result();
    }
    
    public function customerServiceGet($service_id)
    {
        $login_id = $this->session->userdata('login_id');
        $this->db->from('customer_service_charge');
        $this->db->where('service_id', $service_id);
        $this->db->group_start();
            $this->db->where("FIND_IN_SET('$login_id', customer_id) !=", 0);
            $this->db->or_where('customer_id', '');
            $this->db->or_where('customer_id IS NULL', null, false);
        $this->db->group_end();

        $this->db->where('status', 1);
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->row();
    }

    public function getVendorRateModifier($vendor_id)
    {
        $today = date('Y-m-d');

        $this->db->select('rm.*,c.name as charge_name,c.rate_type');
        $this->db->from('rate_modifier rm');
        $this->db->join('charge c','c.id = rm.charge_id','left');

        $this->db->where('c.apply_on_order_creation',1);
        $this->db->where('rm.status',1);
        $this->db->where('rm.vendor_id',$vendor_id);
        $this->db->where('rm.billing_type','PURCHASE');
        $this->db->where('rm.effective_from <=',$today);

        return $this->db->get()->result();
    }
    
    public function get_service_name($service_id)
    {
        return $this->db
            ->select('name')
            ->from('service')
            ->where('id', $service_id)
            ->get()
            ->row();
    }
    
    
     public function get_vendor_details($panel)
    {
        return $this->db
            ->select('service.*, vendor.name as vendor_name')
            ->from('service')
            ->join('vendor', 'FIND_IN_SET(vendor.id, service.vendor)', 'left')
            ->where('service.name', $panel)
            ->where('vendor.status', 1)
            ->get()
            ->result();
    }
    
     
    public function search_all($table,$condition = array(),$order='DESC')
    {
        $q = $this->db->where($condition)
                    ->order_by('id',$order)
                    ->get($table);

        return $q->result();
    }
 }
