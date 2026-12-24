<?php include 'Secure.php';
class Dashboard extends Secure{
    function __construct() {
        parent::__construct();
        $this->load->model('admin/loginmodel');
    }
    public function index(){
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

        $date = date('Y-m-d');
        $condition2 = $condition1." and (panel REGEXP '[a-zA-Z]' or panel='')";
        $condition3 = $condition1." and panel>0 and panel!=''";

        $data['condition']=$condition;
        $data['con']=$con; 
        $data['condition2']=$condition2;
        $data['condition3']=$condition3;

        //--------------- Ticket -----------------///
        $notify  = $this->supportmodel->getRows('ticket','status="Open" and date like "%'.$date.'%"');
        $this->session->set_userdata('notify',$notify);

        //--------------- Wallet -----------------///
        $data['wallet'] = $this->supportmodel->wallet('reason like "%Wallet Recharge%" and status="Confirm"'.$condition);
        $data['wallet_last'] = $this->supportmodel->wallet('reason like "%Wallet Recharge%" and status="Confirm"'.$con);
        $data['deduction'] = $this->supportmodel->wallet('amount<0 and status="Confirm"'.$condition);
        $data['refund'] = $this->supportmodel->wallet('amount>0 and reason not like "%Wallet Recharge%" and reason not like "%COD%"  and status="Confirm"'.$condition);

        $topay1 = $this->supportmodel->invoice('order_waybills','amount', 'status="Complete" and d_mode="CoD" and topay="Yes" and awb_status!="Not Picked"'.$condition);
        $ftopay1 = $this->supportmodel->invoice('order_waybills','amount', 'status="Complete" and d_mode="CoD" and ftopay="Yes" and awb_status!="Not Picked"'.$condition);
        $pro1 = $this->supportmodel->invoice('order_waybills','profit', 'status="Complete" and d_mode="CoD" and ftopay="Yes" and awb_status!="Not Picked"'.$condition);
        $topay2 = $this->supportmodel->invoice('b2c_waybills','cod_amount', 'status!="Cancel" and status!="Not Picked" and payment_mode="COD" and topay="Yes"'.$condition);
        $ftopay2 = $this->supportmodel->invoice('b2c_waybills','cod_amount', 'status!="Cancel" and status!="Not Picked" and payment_mode="COD" and ftopay="Yes"'.$condition);
        $pro2 = $this->supportmodel->invoice('b2c_waybills','profit', 'status!="Cancel" and status!="Not Picked" and payment_mode="COD" and ftopay="Yes"'.$condition);

        $data['topay_amt'] = round($topay1+$topay2);
        $data['ftopay_amt'] = round($ftopay1+$ftopay2);
        $data['profit'] = round($pro1+$pro2);

        //--------------- B2B load -----------------///
        $data['sum'] = function($table,$col,$con){
              $w1 = $this->supportmodel->invoice($table,$col,$con);
             if(empty($w1)){$w1=0;}
            return $weight = round($w1,2);
        };
        $data['count'] = function($table,$con){
              $num= $this->supportmodel->getRows($table,$con);
               return $num;
        };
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


        $user_type = $this->supportmodel->find('customer_type', 2);
        $data['dead'] = $user_type->dead;
        $data['rare'] = $user_type->rare;
        $data['active'] = $user_type->active;

        $this->load->view('admin/header');
        $this->load->view('admin/dashboard',$data);
        $this->load->view('admin/footer');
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

        $base_url = rtrim(base_url(), '/');
        $track_url = $base_url . "/api/truxapi/tracking/" . trim($lrn);
        
        $ch = curl_init($track_url);
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        
        $response = curl_exec($ch);
        
        curl_close($ch);
        
        $data = json_decode($response, true);
       
        
        $track_history = [];
        if (!empty($data['data']['scaninfo'])) {
            $track_history = $data['data']['scaninfo'];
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
         if($panel=='Smartr'){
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
        else if(stripos($panel, 'Bluedart') !== false){
            $order = $this->supportmodel->search_col( 'order_waybills', 'pod_link', array('lrnum'=>$lrnum) );
            if(!empty($order) && !empty($order->pod_link)){
                $storedPod = trim($order->pod_link);
                $decodedPod = json_decode($storedPod, true);
                $base64 = is_string($decodedPod) ? $decodedPod : $storedPod;
                $base64 = preg_replace('#^data:image/[^;]+;base64,#i', '', trim($base64));
                $imageData = base64_decode($base64, true);

                if($imageData !== false){
                    $safeAwb = preg_replace('/[^A-Za-z0-9_-]/', '', $lrnum);
                    $fileName = 'uploads/epod/bluedart_'.$safeAwb.'.jpg';
                    $absoluteFile = FCPATH.$fileName;

                    if(!is_dir(FCPATH.'uploads/epod')){
                        mkdir(FCPATH.'uploads/epod', 0777, true);
                    }

                    // Reuse the saved POD; rewrite it only when Bluedart sends a changed image.
                    if(!file_exists($absoluteFile) || md5_file($absoluteFile) !== md5($imageData)){
                        file_put_contents($absoluteFile, $imageData);
                    }

                    if(file_exists($absoluteFile)){
                        $link = base_url($fileName);
                        $pd = '<img src="'.$link.'" class="epod" style="max-width:100%;height:auto;">';
                    }
                }
            }
        }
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
        else if(strpos($panel, 'Xpressbees') !== false){
            $order = $this->supportmodel->search_col( 'order_waybills', 'awb_status,pod_link', array('lrnum' => $lrnum) );
            if ( !empty($order->pod_link) && $order->awb_status == 'Delivered' ) {

                $link = trim($order->pod_link);

                $pd = '<a href="'.$link.'" target="_blank" class="btn btn-primary">
                    Download POD
                </a>';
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