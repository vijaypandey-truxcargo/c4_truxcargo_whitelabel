<?php 
require_once(APPPATH."controllers/Common.php");

class Secure extends Common {
    public function __construct(){
        parent::__construct();
        $this->load->library('ActivityLogger'); 
        if(!$this->session->userdata('user_id')){
           return redirect('admin/login');
        }
        $type = $this->session->userdata('admin_user')->userName;
        // $permission = $this->supportmodel->search_col('control','permission',array('type'=>$type))->permission;
        // $GLOBALS['permission'] = explode(',',$permission);
        
        $id = $this->session->userdata('user_id');
        if (!empty($id)) {
            $this->load->model('admin/loginmodel');
            $user = $this->loginmodel->profile($id);  

              // token mismatch => logout
            if ($user->login_token != $this->session->userdata('admin_login_token')) {
                $this->session->sess_destroy();
                redirect('admin/login');
            }

            // update activity time
            $data['last_activity'] = date('Y-m-d H:i:s');
            $this->supportmodel->update('users', $data, $id);
        }
        
        $control = $this->supportmodel->search_col( 'control', 'permission', array('type' => $type) );
 
        if ($control && !empty($control->permission)) { 
            $GLOBALS['permission'] = explode(',', $control->permission);
        } else {
            $GLOBALS['permission'] = [];
        }
        
        $date = date('Y-m-d');
        $notify  = $this->supportmodel->getRows('ticket','status="Open" and date like "%'.$date.'%"'); 
        $notify_cod  = $this->supportmodel->getRows('cod_request'); 
        if(in_array("Update Training", $GLOBALS['permission'])) {
            $training  = $this->supportmodel->getRows('training','status!="Completed" and emp IS Null'); 
        }     
        else {
          $training  = $this->supportmodel->getRows('training','status!="Completed" and emp = "'.$this->session->userdata('admin_user')->userName.'"'); 
         }
        $this->session->set_userdata('notify1',$training);       
        $this->session->set_userdata('notify',$notify);
        $this->session->set_userdata('notify_cod',$notify_cod);
        $this->gatiurl = 'https://justi.gati.com/webservices/';
        $this->wconfig = $this->supportmodel->find('config',1);  
    }
     
    public function token($username,$password){        
        $data = array('username'=>$username, 'password'=>$password); 
        $token_key = $this->supportmodel->search_col('b2b-partner','jwt',$data);
        $jwt = $token_key->jwt;
        return $jwt;
    }
    
    public function lrnum() {
        $lr= $this->input->post('lr');
        echo $num = $this->supportmodel->getRows('lrnumber',array('lr'=>$lr,'status'=>1));
    }
    
    public function state() {
        $zip = $this->input->post('pincode');
        $url = base_url("api/apic/state/{$zip}");
        $a = $this->curl_get($url, ''); 
        echo json_encode($a['data']);
    }
    
    public function pincode_check(){
       $pincode = $this->input->post('pincode');
       $condition = array('pincode' => $pincode);
       $table = 'pincodes';
       $num = $this->supportmodel->getRows($table,$condition);
       if($num>0){
           $data = $this->supportmodel->search_col($table,'status',$condition);
           if($data->status=='No'){ echo 0;} else { echo 1;} 
       }
       else { echo $num;}
    }    
     
    public function delhivery_price($state1, $state2,$city1,$city2,$panel,$matrix,$login_id) {
         if($panel=='Delhivery Dense' || $panel=='Delhivery Cargo'  || $panel=='Delhivery Lite'){$matrix=16;}
        
            if($panel=='Delhivery Lite'){ $table_zone='zone_nine';  $table='air_price'; }
            else if($matrix==16 && $panel!='Delhivery Lite'){ $table_zone='air_zone';  $table='air_price'; }
            else{ $table_zone='matrix_zone';  $table='matrix';  }
         
            $data1 = $this->supportmodel->search($table_zone,array('city'=>$city1,'state'=>$state1));
            if($data1){$zone1 = $data1->zone;} else {$data1 = $this->supportmodel->search($table_zone,array('state'=>$state1));$zone1 = $data1->zone;}
          
            $data2 = $this->supportmodel->search($table_zone,array('city'=>$city2,'state'=>$state2));
            if($data2){$zone2 = $data2->zone;} else {$data2 = $this->supportmodel->search($table_zone,array('state'=>$state2));$zone2 = $data2->zone;}
          
            $num = $this->supportmodel->getRows($table,array('login_id'=> $login_id,'panel'=>$panel,'zone'=>$zone1));
            if($num>0){$price = $this->supportmodel->search($table,array('zone'=>$zone1,'panel'=>$panel,'login_id'=>$login_id))->$zone2;}
            else{$price = $this->supportmodel->search($table,array('zone'=>$zone1,'panel'=>$panel,'login_id'=>''))->$zone2;}
          
         return array('price'=>$price,'zone1'=>$zone1,'zone2'=>$zone2);
    }      
    
    public function job_process(){
        $num = $this->supportmodel->getRows('order_waybills',array('status'=>'Processing'));
        if($num>0){  
         $data = $this->supportmodel->select_rows_limit('order_waybills','id,job_id,panel,login_id','ASC','1',array('status'=>'Processing'));  
         foreach ($data as $data){  
            $id = $data->id;
            $job_id = $data->job_id;
            $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$data->panel)); 
            $token = $api->jwt;
            $result = $this->job_status($job_id, $token);      
         
         if($result['status']=='Complete'){                        
           $post['lrnum'] = $result['lrnum'];
           $post['status'] = $result['status'];
           $post['waybills'] = $result['waybills'];           
           $this->supportmodel->update('order_waybills',$post, $id);
           $reason ='Debit For Order Creation LR No : '.$post['lrnum'];
           $this->supportmodel->update_condition('wallet',array('reason'=>$reason), array('order_id'=>$job_id));
         }
        }
       } 
    }
    
    public function condition($date,$col) {
        $condition='';
        if($date=='Today'){ $date1 = date('Y-m-d');  $condition= " and ".$col." like '%".$date1."%'";  }
        else if($date=='Yesterday'){ $date1 = date('Y-m-d',strtotime("-1 days"));  $condition= " and ".$col." like '%".$date1."%'";  } 
        else if($date=='7 Days'){ $date1 = date('Y-m-d',strtotime("+1 days"));  $date2 = date('Y-m-d',strtotime("-6 days"));  $condition= " and ".$col." between '".$date2."' and '".$date1."'";  }  
        else if($date=='30 Days'){ $date1 =date('Y-m-d',strtotime("+1 days")); $date2 = date('Y-m-d',strtotime("-29 days")); $condition= " and ".$col." between '".$date2."' and '".$date1."'";  } 
        else if($date=='This Month'){ $m=date('m');  $odate = date('Y').'-'.$m;  $condition= " and ".$col." like '%".$odate."%'"; }  
        else if($date=='Last Month'){ $odate =date('Y-m', strtotime("last month"));  $condition= " and ".$col." like '%".$odate."%'"; } 
        return $condition;        
    }
    public function condition_lastmonth($date,$col) {
        $condition='';
        if($date=='Today'){ $date = date('Y-m-d'); $date1 = date('Y-m-d',strtotime("-1 month $date"));   $condition= " and ".$col." like '%".$date1."%'";  }
        else if($date=='Yesterday'){ $date = date('Y-m-d',strtotime("-1 days")); $date1 = date('Y-m-d',strtotime("-1 month $date"));  $condition= " and ".$col." like '%".$date1."%'";  } 
        else if($date=='7 Days'){
            $date = date('Y-m-d',strtotime("+1 days")); $date1 = date('Y-m-d',strtotime("-1 month $date"));
            $datee = date('Y-m-d',strtotime("-6 days")); $date2 = date('Y-m-d',strtotime("-1 month $datee"));
            $condition= " and ".$col." between '".$date2."' and '".$date1."'"; 
        }  
        else if($date=='30 Days'){ 
            $date =date('Y-m-d',strtotime("+1 days")); $date1 = date('Y-m-d',strtotime("-1 month $date"));
            $datee = date('Y-m-d',strtotime("-29 days")); $date2 = date('Y-m-d',strtotime("-1 month $datee"));
            $condition= " and ".$col." between '".$date2."' and '".$date1."'";  } 
        else if($date=='This Month'){
            $odate =date('Y-m', strtotime("last month"));
            $condition= " and ".$col." like '%".$odate."%'"; }  
        else if($date=='Last Month'){ $odate = date('Y-m',strtotime("-2 month")); $condition= " and ".$col." like '%".$odate."%'"; } 
        return $condition;        
    }
     public function condition_rem($date,$col) {
        $condition='';
        if($date=='Today'){ $date1 = date('Y-m-d',strtotime("-1 days"));  $condition= " and ".$col." like '%".$date1."%'";  }
        else if($date=='Yesterday'){ $date1 = date('Y-m-d',strtotime("-2 days"));  $condition= " and ".$col." like '%".$date1."%'";  } 
        else if($date=='7 Days'){ $date1 = date('Y-m-d',strtotime("+0 days"));  $date2 = date('Y-m-d',strtotime("-7 days"));  $condition= " and ".$col." between '".$date2."' and '".$date1."'";  }  
        else if($date=='30 Days'){ $date1 =date('Y-m-d',strtotime("+0 days")); $date2 = date('Y-m-d',strtotime("-30 days")); $condition= " and ".$col." between '".$date2."' and '".$date1."'";  } 
        else if($date=='This Month'){ $m=date('m');  $odate = date('Y').'-'.$m;  $condition= " and ".$col." like '%".$odate."%'"; }  
        else if($date=='Last Month'){ $odate =date('Y-m', strtotime("last month"));  $condition= " and ".$col." like '%".$odate."%'"; } 
        return $condition;        
    }
    public function csv($title=''){
        if(empty($title)){$title='report';}
        echo '<script>
            function downloadCSV(csv, filename) {
                var csvFile;  var downloadLink;
                csvFile = new Blob([csv], {type: "text/csv"});
                downloadLink = document.createElement("a");
                downloadLink.download = filename;
                downloadLink.href = window.URL.createObjectURL(csvFile);
                downloadLink.style.display = "none";
                document.body.appendChild(downloadLink);
                downloadLink.click();
            }
            function exportTableToCSV(filename) {
                var table_id ="report"; var csv = [];
                var rows = document.querySelectorAll("table#" + table_id + " tr");    
                for (var i = 0; i < rows.length; i++) {
                    var row = [], cols = rows[i].querySelectorAll("td, th");  
                    for (var j = 0; j < cols.length; j++) 
                       row.push(cols[j].innerText);        
                    csv.push(row.join(","));        
                }
                downloadCSV(csv.join("\n"), filename);
            }
            exportTableToCSV("'.$title.'.csv"); window.close();
        </script> ';
    }
    public function csv_new($csvData,$title=''){
        if(empty($title)){$title='report';}
        
        header("Pragma: public");
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");
        header("Content-Disposition: attachment;filename=".$title.date('d-m-y').".csv");
        header("Content-Transfer-Encoding: binary");
        $df = fopen("php://output", 'w');
        array_walk($csvData, function($row) use ($df) {
            fputcsv($df, $row);
        });
        fclose($df); 
    }
    public function file_check($str){
        $allowed_mime_types = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
        if(isset($_FILES['file']['name']) && $_FILES['file']['name'] != ""){
            $mime = get_mime_by_extension($_FILES['file']['name']);
            $fileAr = explode('.', $_FILES['file']['name']);
            $ext = end($fileAr);
            if(($ext == 'csv') && in_array($mime, $allowed_mime_types)){
                return true;
            }else{
                $this->form_validation->set_message('file_check', 'Please select only CSV file to upload.');
                return false;
            }
        }else{
            $this->form_validation->set_message('file_check', 'Please select a CSV file to upload.');
            return false;
        }
    }
 }