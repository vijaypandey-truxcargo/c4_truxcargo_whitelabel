<?php include 'Secure.php';
class Dashboard extends Secure{
    function __construct() {
        parent::__construct();
        $this->load->model('admin/loginmodel');
    }
    public function index(){
        $posted_month = $this->input->post('month', true);
        $posted_year = $this->input->post('year', true);

        $current_year = (int)date('Y');
        $valid_month = ctype_digit((string)$posted_month) && (int)$posted_month >= 1 && (int)$posted_month <= 12;
        $year_was_selected = $posted_year !== null && $posted_year !== '';
        $valid_year = !$year_was_selected || (preg_match('/^\d{4}$/', (string)$posted_year) && (int)$posted_year >= ($current_year - 10) && (int)$posted_year <= $current_year);
        $single_month_filter_active = $valid_month && $valid_year;
        $year_filter_active = !$valid_month && $valid_year && $year_was_selected;
        $period_filter_active = $single_month_filter_active || $year_filter_active;
        $selected_month = $valid_month ? (int)$posted_month : '';
        $selected_year = $year_was_selected && $valid_year ? (int)$posted_year : $current_year;

        $posted_customer_id = $this->input->post('customer_id', true);
        if(is_numeric($posted_customer_id) && (int)$posted_customer_id > 0){
            $login_id = (int)$posted_customer_id;
        }else{
            $login_id = '';
        }

        $period_condition = '';
        $months = [];
        if($single_month_filter_active)
        {
            $month_start = sprintf('%04d-%02d-01', $selected_year, $selected_month);
            $period_condition = $this->dashboard_period_condition($selected_year, $selected_month);
            $months[] = date('M Y', strtotime($month_start));
        }
        elseif($year_filter_active)
        {
            $period_condition = $this->dashboard_year_condition($selected_year);

            for($month = 1; $month <= 12; $month++)
            {
                $months[] = date('M Y', mktime(0, 0, 0, $month, 1, $selected_year));
            }
        }

        $status_condition = $period_filter_active ? $period_condition : '1=1';
        if($login_id !== '')
        {
            $status_condition .= " AND login_id = " . $this->db->escape($login_id);
        }

        $shipment_count = [];
        $shipment_weight = [];
 
        $status_data = array(
            'Manifested'  => 0,
            'In Transit'  => 0,
            'Pending'     => 0,
            'Dispatched'  => 0,
            'Delivered'   => 0,
            'RTO'         => 0,
            'Not Picked'  => 0
        );

        $b2b_cod = 0;
        $b2b_prepaid = 0;
        
        // Zone Wise Arrays
        $delivered_zone = [
            'North'=>0,'South'=>0,'East'=>0,'West'=>0,'Central'=>0,'North East'=>0
        ];

        $manifested_zone = [
            'North'=>0,'South'=>0,'East'=>0,'West'=>0,'Central'=>0,'North East'=>0
        ];

        $transit_zone = [
            'North'=>0,'South'=>0,'East'=>0,'West'=>0,'Central'=>0,'North East'=>0
        ];

        $rto_zone = [
            'North'=>0,'South'=>0,'East'=>0,'West'=>0,'Central'=>0,'North East'=>0
        ];

        $status_rows = $this->dashboard_status_summary($status_condition);
        foreach($status_rows as $row)
        {
            if(isset($status_data[$row->awb_status]))
            {
                $status_data[$row->awb_status] = (int)$row->total;
            }
        }

        $payment_rows = $this->dashboard_payment_summary($status_condition);
        foreach($payment_rows as $row)
        {
            if(strtolower(trim((string)$row->payment_mode)) === 'cod')
            {
                $b2b_cod = (int)$row->total;
            }
            elseif(strtolower(trim((string)$row->payment_mode)) === 'prepaid')
            {
                $b2b_prepaid = (int)$row->total;
            }
        }

        $zone_rows = $this->dashboard_zone_summary($status_condition);
        foreach($zone_rows as $row)
        {
            $zone_name = $this->dashboard_zone_name($row->sale_zone);
            if($zone_name === null)
            {
                continue;
            }

            $zone_total = (int)$row->total;
            switch($row->awb_status)
            {
                case 'Delivered':
                    $delivered_zone[$zone_name] += $zone_total;
                    break;

                case 'Manifested':
                    $manifested_zone[$zone_name] += $zone_total;
                    break;

                case 'In Transit':
                    $transit_zone[$zone_name] += $zone_total;
                    break;

                case 'RTO':
                    $rto_zone[$zone_name] += $zone_total;
                    break;
            }
        }
   
   

        $chart_periods = [];
        if($single_month_filter_active)
        {
            $chart_condition = $period_condition;
            if($login_id !== '')
            {
                $chart_condition .= " AND login_id = " . $this->db->escape($login_id);
            }

            $chart_periods[] = [
                'label' => $months[0],
                'condition' => $chart_condition
            ];
        }
        elseif($year_filter_active)
        {
            for($month = 1; $month <= 12; $month++)
            {
                $condition = $this->dashboard_period_condition($selected_year, $month);
                if($login_id !== '')
                {
                    $condition .= " AND login_id = " . $this->db->escape($login_id);
                }

                $chart_periods[] = [
                    'label' => date('M Y', mktime(0, 0, 0, $month, 1, $selected_year)),
                    'condition' => $condition
                ];
            }
        }
        else
        {
            for($i = 2; $i >= 0; $i--)
            {
                $period_date = strtotime("-$i month");
                $month = date('m', $period_date);
                $year = date('Y', $period_date);

                $condition = $this->dashboard_period_condition($year, $month);
                if($login_id !== '')
                {
                    $condition .= " AND login_id = " . $this->db->escape($login_id);
                }

                $chart_periods[] = [
                    'label' => date('M', $period_date),
                    'condition' => $condition
                ];
            }
        }

        foreach($chart_periods as $chart_period)
        {
            if(!$period_filter_active)
            {
                $months[] = $chart_period['label'];
            }

            $summary = $this->dashboard_order_summary($chart_period['condition']);
            $total_shipments = (int)$summary->shipment_count;
            $shipment_count[] = $total_shipments;
            $shipment_weight[] = (float)$summary->total_weight;
            $actual_spend[] = round((float)$summary->actual_spend, 2);

            $delayed = (int)$summary->delayed_count;
            $delayed_percent = ($total_shipments > 0) ? round(($delayed / $total_shipments) * 100, 2) : 0;

            $ontime_percent = 100 - $delayed_percent;

            $ontime_count[]  = $ontime_percent;
            $delayed_count[] = $delayed_percent;
        }

        $data['months'] = $months;
        $data['shipment_count'] = $shipment_count;
        $data['shipment_weight'] = $shipment_weight;
        $data['actual_spend'] = $actual_spend; 
        $data['selected_customer'] = $login_id;
        $data['selected_month'] = $selected_month;
        $data['selected_year'] = $selected_year;
        $data['years'] = $this->dashboard_years($selected_year);
        $data['period_filter_active'] = $period_filter_active;
        $data['year_filter_active'] = $year_filter_active;
        $data['ontime_count']  = $ontime_count;
        $data['delayed_count'] = $delayed_count;
        $data['status_data'] = $status_data;
        $user_type = $this->supportmodel->find('customer_type', 2);
        $data['active'] = $user_type->active;
        $data['count'] = function($table,$con){ $num= $this->supportmodel->getRows($table,$con); return $num; };
        $data['customer'] = $this->supportmodel->select_rows('registration', 'id,code,first,last', 'ASC', ['status'=>1] );
        $data['b2b_cod'] = $b2b_cod;
        $data['b2b_prepaid'] = $b2b_prepaid;
        
        $data['delivered_zone'] = $delivered_zone;
        $data['manifested_zone'] = $manifested_zone;
        $data['transit_zone'] = $transit_zone;
        $data['rto_zone'] = $rto_zone;
        
        $this->load->view('admin/header');
        $this->load->view('admin/dashboard',$data);
        $this->load->view('admin/footer');
    }

    private function dashboard_period_condition($year, $month)
    {
        $month_start = sprintf('%04d-%02d-01', $year, $month);
        $next_month_start = date('Y-m-d', strtotime($month_start . ' +1 month'));

        return "date >= " . $this->db->escape($month_start) . " AND date < " . $this->db->escape($next_month_start);
    }

    private function dashboard_year_condition($year)
    {
        $year_start = sprintf('%04d-01-01', $year);
        $next_year_start = sprintf('%04d-01-01', $year + 1);

        return "date >= " . $this->db->escape($year_start) . " AND date < " . $this->db->escape($next_year_start);
    }

    private function dashboard_status_summary($condition)
    {
        return $this->db
            ->select('awb_status, COUNT(*) AS total', false)
            ->from('order_waybills')
            ->where($condition)
            ->group_by('awb_status')
            ->get()
            ->result();
    }

    private function dashboard_payment_summary($condition)
    {
        return $this->db
            ->select('LOWER(TRIM(d_mode)) AS payment_mode, COUNT(*) AS total', false)
            ->from('order_waybills')
            ->where($condition)
            ->group_by('payment_mode')
            ->get()
            ->result();
    }

    private function dashboard_zone_summary($condition)
    {
        $condition = preg_replace('/\bdate\b/i', 'ow.date', $condition);
        $condition = preg_replace('/\blogin_id\b/i', 'ow.login_id', $condition);

        // Count shipments by destination pincode before expanding service-zone rows.
        // This preserves the existing totals, including repeated pincode mappings,
        // without sorting the much larger shipment-by-zone join.
        $counts = $this->db
            ->select('ow.awb_status, a.pincode, COUNT(*) AS total', false)
            ->from('order_waybills AS ow')
            ->join('address AS a', 'a.id = ow.customer_id', 'inner')
            ->where($condition)
            ->group_by(['ow.awb_status', 'a.pincode'])
            ->get_compiled_select();

        return $this->db->query(
            'SELECT counts.awb_status, sp.sale_zone, SUM(counts.total) AS total '
            .'FROM ('.$counts.') AS counts '
            .'STRAIGHT_JOIN sales_pincode AS sp ON sp.pincode = counts.pincode '
            .'GROUP BY counts.awb_status, sp.sale_zone'
        )->result();
    }

    private function dashboard_order_summary($condition)
    {
        return $this->db
            ->select(
                'COUNT(*) AS shipment_count,
                COALESCE(SUM(weight), 0) AS total_weight,
                COALESCE(SUM(total), 0) AS actual_spend,
                COALESCE(SUM(
                    CASE
                        WHEN edd IS NOT NULL
                        AND edd != ""
                        AND edd < CURRENT_DATE()
                        AND awb_status != "Delivered"
                        THEN 1
                        ELSE 0
                    END
                ), 0) AS delayed_count',
                false
            )
            ->from('order_waybills')
            ->where($condition)
            ->get()
            ->row();
    }

    private function dashboard_zone_name($sale_zone)
    {
        $sale_zone = strtoupper(trim((string)$sale_zone));

        if(strpos($sale_zone, 'NE') === 0)
        {
            return 'North East';
        }
        if(strpos($sale_zone, 'N') === 0)
        {
            return 'North';
        }
        if(strpos($sale_zone, 'S') === 0)
        {
            return 'South';
        }
        if(strpos($sale_zone, 'E') === 0)
        {
            return 'East';
        }
        if(strpos($sale_zone, 'W') === 0)
        {
            return 'West';
        }
        if(strpos($sale_zone, 'C') === 0)
        {
            return 'Central';
        }

        return null;
    }

    private function dashboard_years($selected_year)
    {
        $current_year = (int)date('Y');
        $years = range($current_year, max(2000, $current_year - 10));

        if($selected_year !== '' && !in_array($selected_year, $years, true))
        {
            $years[] = $selected_year;
        }

        rsort($years, SORT_NUMERIC);
        return $years;
    }

    public function top_ten(){
       if($this->input->post('date')){
            $date = $this->input->post('date'); $this->session->set_flashdata('date',$date);
            if($date=='All'){$condition= $con=""; $condition1= "1=1";  }
            else if($date!='Custom Range'){ $condition= $this->condition($date,'date'); $con= $this->condition_lastmonth($date,'date'); $condition1=str_replace('and','',$this->condition($date,'pickup_date'));}
            else {
                $date1 = $this->input->post('date1');
                $date2 = $this->input->post('date2');
                $order_date2 = date('Y-m-d',strtotime("+1 days $date2"));
                $condition= " and date between  '".$date1."' and '".$order_date2."'";
                $con= " and date between  '".date('Y-m-d',strtotime("-1 month $date1"))."' and '".date('Y-m-d',strtotime("-1 month $order_date2"))."'";

                $condition1 = "pickup_date between '".$date1."' and '".$order_date2."'";
                $this->session->set_flashdata('date1',$date1); $this->session->set_flashdata('date2',$date2); }
        }
        else {
            $this->session->set_flashdata('date','Today');
            $date1 = date('Y-m-d');
            $condition= " and date like '%".$date1."%'";
            $con= " and date like '%".date('Y-m-d',strtotime("-1 month $date1"))."%'";
            $condition1= "pickup_date like '%".$date1."%'";
        }

        $data['poc'] = function($id){
          $p = $this->supportmodel->find_col('users','userName',$id); if($p){$poc= $p->userName;}else { $poc='NA';}
        return $poc;
        };
        $data['user'] = function($id){
          $show = $this->supportmodel->find_col('registration','username,company',$id);
          if(!empty($show)){
               $k= $this->supportmodel->search_col('sales_client','userid',array('login_id'=>$id));
               if($k){ $p = $this->supportmodel->find_col('users','userName',$k->userid); if($p){$poc= $p->userName;}else { $poc='NA';}   }
               else { $poc='NA';}
              return '<b>'.$show->username.'</b> <br>'.$show->company.'<br><span> POC : '.$poc.'</span>';}
          else { return 'NA';}
        };

        $top = $this->supportmodel->top_order('status="Complete" and awb_status!="Not Picked" '.$condition);
        $topuser = array();
        foreach ($top as $top){
           $login_id = $top->login_id;
           $con = 'status="Complete" and login_id ="'.$login_id.'" and awb_status!="Not Picked"'.$condition;
           $kgt = $this->supportmodel->invoice('order_waybills','cweight',$con);
           array_push($topuser, array('login_id'=>$login_id,'kg'=>$kgt));
        }
        $data['top']=$topuser;
        $data['topb2c'] = $this->supportmodel->top_order_b2c('status!="Not Picked" and status!="Cancel"'.$condition);


        $data["arr"] = [];
        $employ= $this->supportmodel->distinct_rows('sales_client','userid','ASC');
        foreach($employ as $employ){
            $nu= $this->supportmodel->getRows('users',array('id'=>$employ->userid));
            if($nu){
              $res= $this->supportmodel->show_condition('sales_client','ASC',array('userid'=>$employ->userid,'status'=>'Approved'));
              $total1= $sales=0;
              foreach($res as $res){
                $tcon= "login_id='".$res->login_id."' ".$condition;
                $total1 = $total1 + $this->load($tcon);
              }
               $item = array("id"  => $employ->userid,"ton" =>round($total1,2),
 		     );
             array_push($data["arr"], $item);
            }
        }

        $this->load->view('admin/header');
        $this->load->view('admin/top_ten',$data);
        $this->load->view('admin/footer');
    }

    public function load($tcon){
        $b=$c=0;
        $b2b_total = $this->supportmodel->invoice('order_waybills','cweight', $tcon." and awb_status NOT IN ('Not Picked')");
        $b2c_total = $this->supportmodel->invoice('b2c_waybills','charged_weight', $tcon." and status NOT IN ('Not Picked')");
        if($b2b_total){ $b = $b2b_total/1000;}
        if($b2c_total){ $c = $b2c_total/1000000;}
        return round($b+$c,2);
    }

    public function changepassword(){
        if(!$this->session->userdata('user_id')){
           return redirect('admin/login');
        }
        $this->load->view('admin/header');
         $this->load->view('admin/password_view');
         $this->load->view('admin/footer');
    }
    public function updatepass(){
        if($this->form_validation->run('pass_rules')){
          $password =  $this->input->post('password');
           $e =  $this->loginmodel->change($password);
          if($e){
              $this->session->set_flashdata('error','Successfully Change Password');
              $this->session->set_flashdata('error_class','alert-success');
              return redirect('admin/dashboard/changepassword');
          }
           else {
               $this->session->set_flashdata('error','Failed To Change Password');
               $this->session->set_flashdata('error_class','alert-danger');
               return redirect('admin/dashboard/changepassword');
               }
          }
        else {
            $this->load->view('admin/header');
         $this->load->view('admin/password_view');
         $this->load->view('admin/footer');
        }
    }
    
    public function active_user($type){
        $user = $this->supportmodel->select_rows('registration', 'id,date','ASC',array('status'=>1) );
        $dead = array(); $rare = array();$active = array();
        foreach($user as $user){
          $b2b = $this->supportmodel->getRows('order_waybills', array('awb_status!='=>'Not Picked','login_id'=>$user->id));
          $b2c = $this->supportmodel->getRows('b2c_waybills', array('status!='=>'Not Picked','login_id'=>$user->id));

          if($b2b<10 && $b2c<10 ){
              $due= (strtotime(date('Y-m-d')) - strtotime($user->date))/60/60/24;
             if($due>15){
                 array_push($dead, array('login_id'=>$user->id,'b2b'=>$b2b,'b2c'=>$b2c));
             }
           }
          else if($b2b>100 || $b2c>100){ array_push($active, array('login_id'=>$user->id,'b2b'=>$b2b,'b2c'=>$b2c));  }
          else { array_push($rare, array('login_id'=>$user->id,'b2b'=>$b2b,'b2c'=>$b2c));}
        }
        if($type=='active'){$data['user']=$active;} else if($type=='rare'){$data['user']=$rare;} else {$data['user']=$dead;}
        $data['type'] = $type;
        $data['info'] = function($id){
           $regis = $this->supportmodel->find('registration',$id);
           if($regis){ return  $regis; } else{ return 'NA';}
        };
        $data['company_name'] = function($company_id){
            if(empty($company_id)){ return 'NA'; }

            $company = $this->supportmodel->find_col('company', 'name', $company_id);
            return !empty($company) && !empty($company->name) ? $company->name : $company_id;
        };
        $data['cb2b'] = function($id){
            $condition = "login_id='".$id."' and awb_status!='Not Picked'";
            $m=date('m');  $order_date1 = date('Y').'-'.$m.'-01'; $order_date2 = date('Y').'-'.$m.'-31';   $condition.= " and date between  '".$order_date1."' and '".$order_date2."'";
            return $this->supportmodel->getRows('order_waybills', $condition);
        };
        $data['cb2c'] = function($id){
            $condition = "login_id='".$id."' and status!='Not Picked'";
            $m=date('m');  $order_date1 = date('Y').'-'.$m.'-01'; $order_date2 = date('Y').'-'.$m.'-31';   $condition.= " and date between  '".$order_date1."' and '".$order_date2."'";
           return $this->supportmodel->getRows('b2c_waybills', $condition);
        };
        $this->load->view('admin/header');
        $this->load->view('admin/active_user', $data);
        $this->load->view('admin/footer');
    }  
    
    public function search() {
        $lrn = $this->input->post('lrn');
        $num = $this->supportmodel->getRows('order_waybills',array('lrnum'=>$lrn));
        $this->session->unset_userdata('login_id');
        $this->session->unset_userdata('date1');
        $this->session->unset_userdata('date2');
        $this->session->set_userdata('lrn',$lrn);
        $this->session->set_userdata('apply','apply');
        if($num>0){ return redirect('admin/order/'); }
        else {return redirect('admin/orderb2c/');}
    }
    public function config(){
        $this->load->view('admin/header');
        $data['data'] = $this->supportmodel->find('config',1);
        $this->load->view('admin/config_setting',$data);
        $this->load->view('admin/footer');
    }
    public function save_config($id){
        $post = $this->input->post();
        unset($post['submit']);
        $upload_error ='';
        $config =['upload_path' => './uploads/profile', 'max_size'=>'550','allowed_types' => 'jpg|jpeg|png'];
        $this->load->library('upload',$config);
        if(!empty($_FILES["logo"]["name"])){
            if($this->upload->do_upload('logo')){ $data = $this->upload->data();  $post['logo']=$data["file_name"]; }
            else {$upload_error = $this->upload->display_errors();
             $this->session->set_flashdata('error',$upload_error);
             $this->session->set_flashdata('error_class','alert-danger');
            }
        }
         if($this->supportmodel->update('config',$post,$id)){
            if(empty($upload_error)){
             $this->session->set_flashdata('error','Successfully Updated.');
             $this->session->set_flashdata('error_class','alert-success');
            }
         }
        else {
            $this->session->set_flashdata('error','Failed To Add.');
            $this->session->set_flashdata('error_class','alert-danger');
        }
        return redirect('admin/dashboard/config');
    }

    public function plans(){
        $this->load->view('admin/header');
        $data['data1'] = $this->supportmodel->find('plan',1);
        $data['data2'] = $this->supportmodel->find('plan',2);
        $data['data3'] = $this->supportmodel->find('plan',3);
        $this->load->view('admin/plans',$data);
        $this->load->view('admin/footer');
    }
    public function save_plans(){
        $post1['monthly']= $this->input->post('m1');
        $post1['quarterly']= $this->input->post('q1');
        $post1['half']= $this->input->post('s1');
        $post1['yearly']= $this->input->post('y1');
        $this->supportmodel->update('plan',$post1,1);

        $post2['monthly']= $this->input->post('m2');
        $post2['quarterly']= $this->input->post('q2');
        $post2['half']= $this->input->post('s2');
        $post2['yearly']= $this->input->post('y2');
        $this->supportmodel->update('plan',$post2,2);

        $post3['monthly']= $this->input->post('m3');
        $post3['quarterly']= $this->input->post('q3');
        $post3['half']= $this->input->post('s3');
        $post3['yearly']= $this->input->post('y3');
        $this->supportmodel->update('plan',$post3,3);

        $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('admin/dashboard/plans');
    }
    
    public function summary(){
        if(!$this->session->userdata('user_id')){
           return redirect('admin/login');
        }
        
        $order = null;
        $cus_service = [];
        $find_user = null;
        $address = $customer_details = $user = $sales_person = $cs_person = $billing_person = $customer_info = $pick = $track_history = [];
        
        //$order =  $address =  $customer_details = $user = $sales_person = $cs_person = $billing_person =  $pick = $track_history =  '';
        $lrn = $this->input->post('lrn');
        if (!$lrn) {
            $lrn = $this->input->get('lrn');
        }
        $this->session->set_flashdata('awb', $lrn);
        if ($lrn) {
            $condition = "lrnum LIKE '%" . trim($lrn) . "%'";
            $order = $this->supportmodel->search('order_waybills', $condition);
           
        if (!empty($order)) {
           

            $service_id = $order->service_id;
        
            $chk_condition = [ 'csc.service_id' => $service_id ];
        
            $cus_service = $this->supportmodel->inner_join(
                'customer_service_charge as csc',
                'service as s',
                'csc.*, s.name as service_name, s.code as service_code',
                's.id = csc.service_id',
                $chk_condition
            );
        
            $customer_details = $this->supportmodel->find('address',$order->customer_id);
            $customer_info = $this->supportmodel->find('registration',$order->login_id);
            
        }
            
        }
        $comment_list = [];

        if (!empty($order)) {
           $comment_list = $this->supportmodel->show_condition( 'comments', 'DESC', array( 'customer_id' => $order->customer_id, 'lrnum' => $lrn ) );
        }
        if (!empty($order)) {
            $find_user = $this->supportmodel->find_col( 'registration', 'id,username,email,sales_man,cs_person,billing_person,code', $order->login_id );
            $pick = $this->supportmodel->find('pickup',$order->pickup);

            if (!empty($find_user)) {
                if (!empty($find_user->sales_man)) {
                    $sales_person = $this->supportmodel->find_col('registration', 'id,username,email', $find_user->sales_man);
                }
                if (!empty($find_user->cs_person)) {
                    $cs_person = $this->supportmodel->find_col('registration', 'id,username,email', $find_user->cs_person);
                }
                if (!empty($find_user->billing_person)) {
                    $billing_person = $this->supportmodel->find_col('registration', 'id,username,email', $find_user->billing_person);
                }
            }
        }

        $track_history = [];
        if (!empty($order)) {
        $track_url = site_url('api/truxapi/tracking/'.rawurlencode((string) $order->lrnum));
        
        $ch = curl_init($track_url);
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        
        $response = curl_exec($ch);
        $trackingStatus = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($response === false || $trackingStatus !== 200) {
            log_message('error', 'Admin summary tracking lookup failed or timed out; displaying saved order details.');
        }
        
        curl_close($ch);
        
        $data = json_decode($response, true);
       
        
        $track_history = [];
        if (is_array($data) && !empty($data['data']['scaninfo']) && is_array($data['data']['scaninfo'])) {
            $track_history = $data['data']['scaninfo'];
        }
        }
 

        $this->load->view('admin/header');
        $this->load->view('admin/awb_tracking_summary', compact(
            'order',
            'cus_service',
            'find_user',
            'customer_details',
            'lrn',
            'comment_list',
            'sales_person',
            'cs_person',
            'billing_person',
            'pick',
            'customer_info',
            'track_history'
        ));
        $this->load->view('admin/footer');
    }
    
    
    public function epod() {
        $lrnum = $this->input->post('lrnum');
        
        $result = $this->supportmodel->search_col(
            'order_waybills',
            'panel',
            array('lrnum' => $lrnum)
        );

        $panel = !empty($result) ? $result->panel : '';
        
        $api = $this->supportmodel->search_col('b2b-partner','jwt,apikey',array('title'=>$panel));
        $link='';
        $token = $api->jwt ?? '';

        $accesstoken = 'Bearer '.$token;
        if (stripos($panel, 'DTDC') !== false) {
            if ($result->awb_status === 'Delivered' && !empty($api->apikey)) {
                $this->config->load('dtdc');
                $settings = $this->config->item('dtdc');
                $ch = curl_init($settings['epod_url']);
                curl_setopt_array($ch, [
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => json_encode(['reference_number_list' => [(string)$lrnum]]),
                    CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'api-key: '.$api->apikey],
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CONNECTTIMEOUT => 10,
                    CURLOPT_TIMEOUT => 40,
                    CURLOPT_SSL_VERIFYPEER => true,
                    CURLOPT_SSL_VERIFYHOST => 2
                ]);
                $raw = curl_exec($ch);
                $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                if ($raw !== false && $http === 200 && strncmp($raw, '%PDF-', 5) === 0) {
                    $link = 'data:application/pdf;base64,'.base64_encode($raw);
                    $pd = '<a class="btn btn-primary" href="'.$link.'" download="DTDC-ePOD.pdf">Download ePOD</a>';
                } elseif ($raw !== false && $http === 200) {
                    // Match the customer handler: only a verified PDF is downloadable.
                    $response = json_decode($raw, true);
                    $keys = is_array($response) ? implode(',', array_keys($response)) : 'non-json';
                    log_message('error', 'DTDC ePOD response requires validation; top-level fields: '.$keys);
                }
            }
        }else if($panel=='Smartr'){
            $apiurl='https://api.smartr.in/api/v1/downloadEpod/?awbs='.$lrnum;
            $output = $this->curl_get($apiurl, $accesstoken);
            if($output['success']){
                $link= $output['data'][0]['epod'];
                if(strpos($link, 'pdf')!==false){$pd ='Click on it to download. <br><a type="" class="btn" href="'.$link.'" download><img src="'.base_url('assets/images/pdf.png').'" style="width:32%"></a>';}
                else { $pd= '<img src="'.$link.'" class="epod">';}
            }
        }
        else if($panel=='Vxpress'){
            $url='https://vxpress.vijayant.in/integration/pods/list.json';
	        $accesstoken = 'X-ShipX-API-Key: '.$api->apikey;
            $params = array('lr'=>array('service_provider_code'=>'VX','number'=>$lrnum));
            $data_json = json_encode($params);
            $output = $this->curl_post($url, '', $data_json,$accesstoken);
          //  print_r($output);
            if(sizeof($output['lrs'])>0){
                $link= $output['lrs'][0]['pod_image_url']['scheme']."://".$output['lrs'][0]['pod_image_url']['host'].$output['lrs'][0]['pod_image_url']['path'];
                if(strpos($link, 'pdf')!==false){$pd ='Click on it to download. <br><a type="" class="btn" href="'.$link.'" download><img src="'.base_url('assets/images/pdf.png').'" style="width:32%"></a>';}
                else { $pd= '<img src="'.$link.'" class="epod">';}
            }
        }
        else if($panel=='Ekart B2B' || $panel=='Gati' || $panel=='Oxyzen' || strpos($panel, 'Bluedart')!==false){ }
        else if(strpos($panel, 'Critical Log')!==false){ 
             $url = 'https://www.ecritica.co/eFreightLive/api/tracking.php';
            $api = $api->apikey;
        
            $params = array(
                "Auth" => $api,
                "DocketNo" => $lrnum
            );
        
            $data_json = json_encode($params);
            $output = $this->curl_post($url, '', $data_json, '');
        
            if(
                !empty($output['data']['docketDetails']['pod_base64_encoded'])
                && $output['data']['docketDetails']['pod_base64_encoded'] != 'dfhkdsfshfkjhdkjfhsdh='
            ){
        
                $base64 = $output['data']['docketDetails']['pod_base64_encoded'];
        
                // Save file
                $fileName = 'uploads/epod/'.$lrnum.'.jpg';
        
                if(!is_dir(FCPATH.'uploads/epod')){
                    mkdir(FCPATH.'uploads/epod',0777,true);
                }
        
                file_put_contents(
                    FCPATH.$fileName,
                    base64_decode($base64)
                );
        
                $link = base_url($fileName);
        
                $pd = '<img src="'.$link.'" class="epod">';
            }

        }
        else {
         $apiurl='https://ltl-clients-api.delhivery.com/document/download?lrn='.$lrnum.'&doc_type=LM_POD&audo_download=false&version=latest';
         $output = $this->curl_get($apiurl, $accesstoken);
       //  print_r($output);
         if(array_key_exists("success",$output) && $output['success']){
              $link =$output['data']['files'][0]['url'];
              $pd ='Click on it to download. <br><a type="" class="btn" href="'.$link.'" download><img src="'.base_url('assets/images/pdf.png').'" style="width:32%"></a>';

         }
        }
        if(!empty($link)){
          echo '<div class="modal-header">
                <div class="pull-left">
                  <h4 class="modal-title"><strong>Proof of delivery</strong></h4>
                </div>
                <div class="pull-right">
                  <a type="" class="btn" href="'.$link.'" download><i class="fa fa-download"></i></a>
                </div>
              </div>
              <div class="modal-body">
                <div class="row"> <div class="col-lg-12">'.$pd.'</div> </div>
              </div>';
        }
        else {  echo '<div class="modal-header"> <div class="pull-left"> <h4 class="modal-title"><strong>Proof of delivery is not available..</strong></h4></div></div>';}
        echo '<div class="modal-footer"><button type="button" class="btn btn-danger" data-dismiss="modal">Ok</button></div>';
    }

    public function addComment(){
        $comment_date   = $this->input->post('comment_date');
        $comment_time   = $this->input->post('comment_time');
        $description    = $this->input->post('description');
        $customer_id    = $this->input->post('customer_id');
        $lrn = $this->input->post('lrn');
        if (!empty($comment_date)) {
            foreach ($comment_date as $key => $date_value) {
                if (trim($description[$key]) == "") { continue; }
                $file_input_name = "comment_file_" . $key;
                if (!empty($_FILES[$file_input_name]['name'])) {
                    $config['upload_path']   = './uploads/comments/';
                    $config['allowed_types'] = 'jpg|jpeg|png|pdf';
                    $config['max_size']      = 5000;
                    $config['file_name']     = time() . "_" . $_FILES[$file_input_name]['name'];
                    $this->load->library('upload', $config);
                    if ($this->upload->do_upload($file_input_name)) {
                        $uploadData = $this->upload->data();
                        $file_path  = "uploads/comments/" . $uploadData['file_name'];
                    } else {
                        $error = $this->upload->display_errors();
                        $this->session->set_flashdata('error', $this->upload->display_errors());
                        $this->session->set_flashdata('error_class', 'alert-danger');
                        return redirect("admin/dashboard/summary?lrn=" . urlencode($lrn));
                    }
                }
                $data = [
                    'customer_id'  => $customer_id,
                    'lrnum'        => $lrn,
                    'comment_date' => $comment_date[$key],
                    'comment_time' => $comment_time[$key],
                    'comment_text'  => $description[$key],
                    'file_path'    => $file_path ?? '',
                    'created_by' => $this->session->userdata('admin_user')->userName
                ];
                $this->db->insert("comments", $data);
            }
        }

        $this->session->set_flashdata('error', 'Comments saved successfully!');
         $this->session->set_flashdata("error_class", "alert-success");
        return redirect("admin/dashboard/summary?lrn=" . urlencode($lrn));
    }
}
