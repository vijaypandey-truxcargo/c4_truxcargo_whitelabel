<?php include 'Secure.php';
class Load extends Secure{
    function __construct() { parent::__construct(); }
     
    public function b2b(){        
        if($this->input->post('date')){
           $date = $this->input->post('date'); $this->session->set_flashdata('date',$date);
           if($date!='Custom Range'){ $condition = $this->condition($date,'date');}
           else { 
               $order_date1 = $this->input->post('date1');
               $order_date2 = $this->input->post('date2');
                $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));  
               $condition= " and date between  '".$order_date1."' and '".$date2."'";
               $this->session->set_flashdata('date1',$order_date1);
               $this->session->set_flashdata('date2',$order_date2);   }  
        }
        else { $this->session->set_flashdata('date','Today');  $date1 = date('Y-m-d'); $condition= " and date like '%".$date1."%'";}
        $date = date('Y-m-d');
      
        //--------------- B2B load -----------------///
        $data['lrs_count'] = $this->supportmodel->getRows('order_waybills','status="Complete" and  awb_status!="Not Picked"'.$condition); 
        $data['del_count'] = $this->supportmodel->getRows('order_waybills','status="Complete" and panel IN("Delhivery Cargo","Delhivery Lite","Delhivery Dense") and awb_status!="Not Picked"'.$condition); 
        $data['g_count'] = $this->supportmodel->getRows('order_waybills','status="Complete" and panel="Gati" and awb_status!="Not Picked"'.$condition); 
        $data['r_count'] = $this->supportmodel->getRows('order_waybills','status="Complete" and panel="Rivigo" and awb_status!="Not Picked"'.$condition); 
        $data['o_count'] = $this->supportmodel->getRows('order_waybills','status="Complete" and panel="Oxyzen" and awb_status!="Not Picked"'.$condition); 
        $data['d_count'] = $this->supportmodel->getRows('order_waybills','status="Complete" and panel="DTDC B2B" and awb_status!="Not Picked"'.$condition); 
        $data['s_count'] = $this->supportmodel->getRows('order_waybills','status="Complete" and panel="Smartr" and awb_status!="Not Picked"'.$condition); 
        $data['e_count'] = $this->supportmodel->getRows('order_waybills','status="Complete" and panel="Ekart B2B" and awb_status!="Not Picked"'.$condition); 
        $data['b_count'] = $this->supportmodel->getRows('order_waybills','status="Complete" and panel like "%Bluedart%" and awb_status!="Not Picked"'.$condition); 
        
        $data['lrs_weight'] = $this->supportmodel->invoice('order_waybills','cweight','status="Complete" and  awb_status!="Not Picked"'.$condition); 
        $data['delhivery'] =$this->supportmodel->invoice('order_waybills','cweight','status="Complete" and panel IN("Delhivery Cargo","Delhivery Lite","Delhivery Dense") and awb_status!="Not Picked"'.$condition);
        $data['gati'] = $this->supportmodel->invoice('order_waybills','cweight','status="Complete" and panel="Gati" and awb_status!="Not Picked"'.$condition); 
        $data['oxyzen'] = $this->supportmodel->invoice('order_waybills','cweight','status="Complete" and panel="Oxyzen" and awb_status!="Not Picked"'.$condition);
        $data['rivigo'] = $this->supportmodel->invoice('order_waybills','cweight','status="Complete" and panel="Rivigo" and awb_status!="Not Picked"'.$condition);
        $data['dtdc'] = $this->supportmodel->invoice('order_waybills','cweight','status="Complete" and panel="DTDC B2B" and awb_status!="Not Picked"'.$condition);
        $data['smartr'] = $this->supportmodel->invoice('order_waybills','cweight','status="Complete" and panel="Smartr" and awb_status!="Not Picked"'.$condition);
        $data['ekart'] = $this->supportmodel->invoice('order_waybills','cweight','status="Complete" and panel="Ekart B2B" and awb_status!="Not Picked"'.$condition);
        $data['bluedart'] = $this->supportmodel->invoice('order_waybills','cweight','status="Complete" and panel like "%Bluedart%" and awb_status!="Not Picked"'.$condition);
        
        $this->load->view('admin/header');
        $this->load->view('admin/b2b_load',$data);
        $this->load->view('admin/footer');
    }
    public function b2c(){ 
        $condition ="status NOT IN ('Cancel','Not Picked')";
        if($this->input->post('date')){
            $date = $this->input->post('date'); $this->session->set_flashdata('date',$date);
            if($date!='Custom Range'){ $condition.= $this->condition($date,'date');}
            else { 
                $order_date1 = $this->input->post('date1'); 
                $order_date2 = $this->input->post('date2'); 
                $date2 = date('Y-m-d',strtotime("+1 days".$order_date2));  
                $condition.= " and date between  '".$order_date1."' and '".$date2."'";  $this->session->set_flashdata('date1',$order_date1); $this->session->set_flashdata('date2',$order_date2);   }  
        }
        else { $this->session->set_flashdata('date','Today');  $date1 = date('Y-m-d'); $condition.= " and date like '%".$date1."%'";}
        $date = date('Y-m-d');
      
          //--------------- B2C Load/Payment Mode -----------------///
        $data['awb'] = $this->supportmodel->getRows('b2c_waybills', $condition);
        $data['b2c_num']= function($partner,$condition){
            if($partner=='Intargos'){$d = $this->supportmodel->select_rows('partner','id','ASC',"client like '%".$partner."%'");}
            else {$d = $this->supportmodel->select_rows('partner','id','ASC',"partner like '%".$partner."%'");}
            if($d){
              $pan=array();
              foreach ($d as $d){array_push($pan,$d->id);}
              $pann = implode(',',$pan);            
              $num =$this->supportmodel->getRows('b2c_waybills', $condition." and ship_with IN (".$pann.")");
            }else {$num=0;}
            return $num;
        };
        $data['b2c_kg']= function($partner,$condition){
           if($partner=='Intargos'){$d = $this->supportmodel->select_rows('partner','id','ASC',"client like '%".$partner."%'");}
            else {$d = $this->supportmodel->select_rows('partner','id','ASC',"partner like '%".$partner."%'");}
            if($d){
              $pan=array();
              foreach ($d as $d){array_push($pan,$d->id);}
              $pann = implode(',',$pan);            
              $num =$this->supportmodel->b2c_weight($condition." and ship_with IN (".$pann.")")/1000;
            }else {$num=0;}
            return $num;
        };
         
        $data['b2c_weight'] = $this->supportmodel->b2c_weight($condition)/1000;
       
        $data['condition']=$condition;
        $this->load->view('admin/header');
        $this->load->view('admin/b2c_load',$data);
        $this->load->view('admin/footer');
    }
}