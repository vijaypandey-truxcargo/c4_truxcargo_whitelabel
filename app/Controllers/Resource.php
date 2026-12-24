<?php include 'Secure.php';
class Resource extends Secure{
    function __construct() {
        parent::__construct();
    }

    public function package_guide(){
         $this->upper('Package Guide');
        $this->load->view('package_guide');
        $this->load->view('footer');
    }

    public function prohibited_items(){
        $this->upper('Prohibited Items');
        $this->load->view('prohibited_items');
        $this->load->view('footer');
    }
    public function transporter(){
        $this->upper('Transporter IDs');
        $this->load->view('transporter_ids');
        $this->load->view('footer');
    }

    public function pincode_check(){
        $data= $this->supportmodel->search_col('partner','api',"partner like '%Delhivery%'");
       $pincode = $this->input->post('pincode');
       $key = $data->api;
       $url = 'https://track.delhivery.com/c/api/pin-codes/json/?token='.$key.'&filter_codes='.$pincode;
       $res = file_get_contents($url);
       $characters = json_decode($res);
       if(!empty($characters->delivery_codes)){ echo '1';}
       else { echo 0;}
    }
    public function zone_list(){
      $title ='Zone List';
      $this->upper($title);
      $data['partner'] = function($title){
             return $this->supportmodel->getrows('b2b-partner',"title like '%".$title."%'");
      };
       $data['matrix'] = function($tabel){
             return $this->supportmodel->getrows($tabel,"panel!=''");
      };
      $this->load->view('zone_list',$data);
      $this->load->view('footer');
    }
    public function refer(){
      $title ='Refer & Earn';
      $this->upper($title);
      $this->load->view('refer_earn');
      $this->load->view('footer');
    }

}