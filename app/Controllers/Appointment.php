<?php include("Secure.php");
class Appointment extends Secure{
    function __construct() {
        parent::__construct();        
    }    
    public function index($count=0){  
        $this->upper('Delivery Appointment'); 
        $condition= "login_id= '".$this->session->userdata('login_id')."'";   
        if($count==='all'){ $count=0; $this->session->unset_userdata('submit');} 
        if(!empty($this->input->post('clear'))){ 
           $this->session->unset_userdata('lrnum');
           $this->session->unset_userdata('date');
            $this->session->unset_userdata('submit'); 
        }       
        if(!empty($this->input->post('submit')) || !empty($this->session->userdata('submit'))){  
            $this->session->set_userdata('submit','submit');              
             ///----------- lrnum-------///
            if(!empty($this->input->post('lrnum'))){$condition.= " and lrnum='".$this->input->post('lrnum')."'"; }
             //--------- Date----------//
            if(!empty($this->input->post('date'))){$date =$this->input->post('date');  $this->session->set_userdata('date',$date); }
            else { $date = $this->session->userdata('date');  }
            
            if(!empty($date) && $date!='All'){    
               if($date=='Today'){ $order_date = date('Y-m-d');   $condition.= " and date like '%".$order_date."%'"; }
               else if($date=='Yesterday'){$order_date = date('Y-m-d',strtotime("-1 days")); $condition.= " and date like '%".$order_date."%'"; } 
               else if($date=='7 Days'){$order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-7 days"));  }  
               else if($date=='30 Days'){ $order_date2 = date('Y-m-d',strtotime("+1 days")); $order_date1 = date('Y-m-d',strtotime("-30 days"));  } 
               else if($date=='This Month'){ $m=date('m'); $order_date1 = date('Y').'-'.$m.'-01';   $order_date2 = date('Y').'-'.$m.'-31';  }  
               else if($date=='Last Month'){  $order_date1 = date('Y-m-d', strtotime('first day of last month'));  $order_date2 = date('Y-m-d', strtotime('last day of last month'));}       
               else {  
                 $order_date1 = $this->input->post('date1');             
                 $order_date2 = $this->input->post('date2');  
                
                 $this->session->set_userdata('date1',$order_date1);
                 $this->session->set_userdata('date2',$order_date2);
                 $order_date2 = date('Y-m-d',strtotime($order_date2."+1 days"));
               }  
                if(!empty($order_date1) && !empty($order_date2)){
                   $condition.=" and date between  '".$order_date1."' and '".$order_date2."'"; 
                }
                if($date!='Custom Range'){  $this->session->unset_userdata('date1'); $this->session->unset_userdata('date2');}
             }  
        } 
         else {
            $this->session->unset_userdata('lrnum');
            $this->session->unset_userdata('date');
            $this->session->unset_userdata('submit');          
        }         
        $config = array();
        $config["base_url"] = base_url() . "appointment/index";
        $config["total_rows"] = $data['total']=$this->supportmodel->getRows('appointment',$condition);
        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
     
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->pagination->create_links();
        $data["key"] = $this->supportmodel->show_limit('appointment',$config["per_page"], $page,'DESC',$condition); 
        $data['order'] = $this->supportmodel->select_rows('order_waybills','lrnum,edd','ASC',"login_id='".$this->session->userdata('login_id')."' and awb_status='Pending' and panel IN ('Delhivery Lite','Delhivery Cargo','Delhivery Dense')");  
        $this->load->view('appointment',$data);  
        $this->load->view('footer');   
    }
    public function submit(){
        $post = $this->input->post();  
        $post['login_id'] = $this->session->userdata('login_id');
        unset($post['submit']);  
        $config =['upload_path' => './uploads/support', 'max_size'=>'200', 'allowed_types' => 'jpg|jpeg|png|pdf'];
        $this->load->library('upload',$config);
        $upload1='';
        if(!empty($_FILES["image"]["name"])){             
            if($this->upload->do_upload('image')){ $data = $this->upload->data();  $post['image']=$data["file_name"]; }
            else {  $upload1= $this->upload->display_errors();}
        }
        $app= $this->supportmodel->insert('appointment',$post); 
        if($app){echo 1;}else {echo 0;}            
    }
    
    public function end_time() {
        $start = $this->input->post('start');
        $end = '2200';
        $date_end = date_create($end);
        for($date = date_create($start);$date <= $date_end; $date->modify('+30 Minutes')){
            echo '<option value="'.$date->format('h:i A').'">'.$date->format('h:i A').'</option>';
        }
    }   
 }