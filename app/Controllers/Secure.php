<?php  include 'Common.php';
class Secure extends Common{
    public function __construct(){
        parent::__construct();
        $this->load->model('usermodel');
        
        if(!$this->session->userdata('login_id')){ return redirect('login');}
        if($this->session->userdata('login_id') && $this->supportmodel->getRows('registration',array('id'=>$this->session->userdata('login_id')))==0){ return redirect('login/logout');  }
        
        if($this->router->fetch_method()!='search'){ $this->session->unset_userdata('lrn');}
        
        $this->user = $this->usermodel->profile($this->session->userdata['login_id']);  
        $this->wallet = $this->usermodel->wallet($this->session->userdata('login_id'));
        if(empty($this->wallet)){$this->wallet=0;}
        $this->fmem =  $this->supportmodel->getRows('registration',array('code'=>$this->user->username)); 
        $d = $this->supportmodel->search_col('buy_plan','plan',array('login_id'=>$this->session->userdata('login_id'),'status'=>'Active'));
        if($d){$this->plan=$d->plan;  }else { $this->plan='';}
        
        $this->wconfig = $this->supportmodel->find('config',1); 
        $this->shadowurl = 'https://dale.shadowfax.in/api/';
        $this->gatiurl = 'https://justi.gati.com/webservices/';
        
        $this->current_url = trim(str_replace('index.php/','',current_url())); 
        
        if( $this->router->fetch_method()!='profile' && $this->router->fetch_method()!='profile_update' && $this->router->fetch_method()!='logout' && $this->user->kyc==1 && (empty($this->user->phone) || empty($this->user->address))){
           $this->session->set_flashdata('error','First complete your profile.');         
           $this->session->set_flashdata('error_class','alert-warning'); 
           return redirect('dashboard/profile');
        }
        
        if(empty($this->user->kyc) && $this->router->fetch_class()!='kyc'  && $this->router->fetch_method()!='logout'){
           return redirect('kyc');
        }
    }
    
    public function upper($title){        
        $this->load->view('head', ['page_title'=>$title,'body'=> '']);    
        $bank = $this->supportmodel->getRows('bank',array('login_id'=>$this->session->userdata('login_id')));
        $this->load->view('menu',['user'=>$this->user]);     
        $this->load->view('header',['user'=>$this->user,'wallet'=>$this->wallet,'bank'=>$bank]);          
    }
    
    public function b2b_address($id){        
        return $this->supportmodel->find('address',$id);       
    }
    
    public function pickhouse($id){        
        return $this->supportmodel->find('pickup',$id);       
    }
    
    public function register_user($id){        
        return $this->supportmodel->find_col('registration','email,first,last,company,gst,address,state,gstpercentage,gst,pincode,aadhar',$id);       
    }
     
    public function upper_new($title){        
        $this->load->view('head', ['page_title'=>$title,'body'=> '']);                 
        $this->load->view('header',['user'=>$this->user,'wallet'=>$this->wallet]); 
         $this->load->view('menu1',['user'=>$this->user]);  
    }
     
    public function token($username,$password){        
         $data = array('username'=>$username, 'password'=>$password);
         $token_key = $this->supportmodel->search_col('b2b-partner','jwt',$data);
         $jwt = $token_key->jwt;
         return $jwt;
    }
    public function job_process(){
        $today = date('Y-m-d');
        $cc = 'job_id="" and login_id="'.$this->session->userdata('login_id').'" and date NOT LIKE "%'.$today.'%"';
        $this->supportmodel->delete_condition('order_waybills',$cc);
        $num = $this->supportmodel->getRows('order_waybills',array('login_id'=> $this->session->userdata('login_id'),'status'=>'Processing'));
        if($num>0){  
         $data = $this->supportmodel->select_rows_limit('order_waybills','id,job_id,panel','ASC','3',array('login_id'=> $this->session->userdata('login_id'),'status'=>'Processing'));  
         foreach ($data as $data){  
            $id = $data->id;
            $job_id = $data->job_id;
            $api = $this->supportmodel->search_col('b2b-partner','jwt',array('title'=>$data->panel)); 
            $token = $api->jwt;
            $result = $this->job_status($job_id, $token);      
         
         if($result['status']=='Complete' && array_key_exists("lrnum",$result)){                        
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
    public function job_process1(){
         $num = $this->supportmodel->getRows('order_waybills',array('add_by'=> $this->session->userdata('login_id'),'status'=>'Processing'));
        if($num>0){  
         $data = $this->supportmodel->select_rows_limit('order_waybills','id,job_id,panel','ASC','2',array('login_id'=> $this->session->userdata('login_id'),'status'=>'Processing'));  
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
    
    public function state() {
        $zip = $this->input->post('pincode');
        $url =  base_url("api/apic/state/{$zip}");
        $a = $this->curl_get($url, ''); 
        echo json_encode($a['data']);
    }
    
   
 
    public function lrnum() {
        $lr= $this->input->post('lr');
        echo $num = $this->supportmodel->getRows('lrnumber',array('lr'=>$lr,'status'=>1));
    }
    public function orating($id,$table) {
      $data = $this->supportmodel->find_col($table,'overall',$id);     
      $rate1=$data->overall*10; 
      $rate=round($rate1/10)*10;
      if($rate>4){$one=$two=$three=$four=$five='checked';}
      if($rate>3){$one=$two=$three=$four='checked'; $five='';}
      return $rating = '<div class="progress1">
                        <div><span class="stars-container stars-'.$rate.'">★★★★★</span></div>
                        </div>';
    }
    
    public function percentage($param) {
       $rate = round($param*10);
       if($param>=9){$color='green';}
       else if($param<9 && $param>=5){ $color='orange';}
       else { $color='red';}
       return array('rate'=>$rate,'color'=>$color);
    }
  
    public function warehouse_check() {
        $pincode = $this->input->post('pincode');
        $num = $this->supportmodel->getRows('pickup',array('login_id'=> $this->session->userdata('login_id'),'pincode'=>$pincode,'status'=>'On'));
        if($num>0){echo 1;}
         else{echo 0;}
    } 
   
   public function csv($name=''){
        if(empty($name)){$title ='report';}else {$title = $name.'_report';}      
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
    
    public function multicsv($name=''){
        if(empty($name)){$title ='report';}else {$title = $name.'_report';}      
        echo '<script src="'.base_url('assets/js/multicsv.js').'"></script>';
    } 
    
    public function delhivery_label($lrnum){ 
        $lab= '<a href="'.base_url("order/label/a4/{$lrnum}").'" target="_blank" class="btn"><i class="fa fa-barcode"></i> &nbsp; Shipping Label (A4 Size)</a>
                <a href="'.base_url("order/label/sm/{$lrnum}").'" target="_blank" class="btn"><i class="fa fa-barcode"></i> &nbsp; Shipping Label (4"X2")</a>
                <a href="'.base_url("order/label/md/{$lrnum}").'" target="_blank" class="btn"><i class="fa fa-barcode"></i> &nbsp; Shipping Label (4"X2.5")</a>
                <a href="'.base_url("order/label/std/{$lrnum}").'" target="_blank" class="btn"><i class="fa fa-barcode"></i> &nbsp; Shipping Label (3"X2")</a>
                <!--<a href="'.base_url("order/custom_label/md3/{$lrnum}").'" target="_blank" class="btn"><i class="fa fa-barcode"></i> &nbsp; Custom Label (4"X2.5") </a>
                <a href="'.base_url("order/custom_label/sm3/{$lrnum}").'" target="_blank" class="btn"><i class="fa fa-barcode"></i> &nbsp; Custom Label (4"X2") </a>
                <a href="'.base_url("order/custom_label/a3/{$lrnum}").'" target="_blank" class="btn"><i class="fa fa-barcode"></i> &nbsp; Custom Label (3"X3") </a>-->';
        if(empty($this->user->label)){$label = $lab; }
        else{
          if($this->user->label=='a4'){$label='(A4 Size)';} 
          else if($this->user->label=='sm' || $this->user->label=='sm3'){$label='(4"X2")';}
           else if($this->user->label=='std'){$label='(3"X2")';}
          else if($this->user->label=='md' || $this->user->label=='md3'){$label='(4"X2.5")';} 
          else {$label='(3"X3")';}
          if($this->user->label=='a4' || $this->user->label=='sm' || $this->user->label=='md'  || $this->user->label=='std'){
            $label = '<div id="d1'.$lrnum.'"><a href="'.base_url("order/label/{$this->user->label}/{$lrnum}").'" target="_blank" class="btn"><i class="fa fa-barcode"></i> &nbsp; Shipping Label '.$label.'</a>';   
          }
          else{
           // $label = '<div id="d1'.$lrnum.'"><a href="'.base_url("order/custom_label/{$this->user->label}/{$lrnum}").'" target="_blank" class="btn"><i class="fa fa-barcode"></i> &nbsp; Custom Label '.$label.'</a>';   
          }
          $label.= '<span class="bold" style="cursor: pointer; cursor: pointer; font-size: 13px;text-align: left; display: block; padding: 6px 12px;" id="delhivery_label'.$lrnum.'"><i class="fa fa-chevron-down"></i> &nbsp;  Change Label Size</span></div>';
          $label.= '<div id="d2'.$lrnum.'" style="display:none">'.$lab.'</div>';
          $label.= "<script> $('#delhivery_label".$lrnum."').click(function(event) {   
                       $('#d1".$lrnum."').css('display', 'none');
                       $('#d2".$lrnum."').css('display', 'block');      
                    });</script>";
      }
      return $label;      
    }
    
    public function bluedart_labels($lrnum){
        $sizes = array(
            'a4'  => 'A4 Size',
            'sm'  => '4"X2"',
            'md'  => '4"X2.5"',
            'std' => '3"X2"'
        );
        $label = '';

        foreach ($sizes as $size => $title) {
            $label .= '<a href="'.base_url("order/bluedart_label/{$lrnum}/{$size}").'" target="_blank" class="btn"><i class="fa fa-barcode"></i> &nbsp; Shipping Label ('.$title.')</a>';
        } 

        //$label .= '<a href="'.base_url("order/bluedart_mps/{$lrnum}").'" target="_blank" class="btn"><i class="fa fa-print"></i> &nbsp; MPS Label</a>';
        return $label;
    } 
}