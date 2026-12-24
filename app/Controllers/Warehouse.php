<?php include("Secure.php");
class Warehouse extends Secure{
    function __construct() {
        parent::__construct();        
    }    
    public function index($count=0){
        $this->upper('Pickup Points');
         $con = "login_id='".$this->session->userdata('login_id')."' and status!='Delete'";
         if(!empty($this->input->post('apply'))){
            $this->session->set_userdata('apply','apply');             
             if(!empty($this->input->post('nickname'))){$nickname = $this->input->post('nickname'); $this->session->set_userdata('nickname',$nickname);}
             else { $nickname= $this->session->userdata('nickname');} 
             if(!empty($nickname)){$con.= " and (nickname like '%".$nickname."%' or pincode like '%".$nickname."%') ";}
         }
         else {
               $this->session->unset_userdata('apply');
               $this->session->unset_userdata('nickname');
          }  
        
        $config = array();
        $config["base_url"] = base_url() . "warehouse/index";
        $config["total_rows"] = $this->supportmodel->getRows('pickup',$con);
        $config["per_page"] = 10;
        $config["uri_segment"] = 3;
     
        $this->pagination->initialize($config);        
        $page = ($this->uri->segment(3))? $this->uri->segment(3) : 0;	
        $key["count"] = $count;
        $key["links"] = $this->pagination->create_links();
        $key['state']= $this->supportmodel->show('state','ASC');
        $key['data'] = $this->supportmodel->show_limit('pickup',$config["per_page"], $page,'DESC',$con);
        $key['gati'] = $this->supportmodel->getRows('b2b-partner',"title like '%Gati%'");
        $this->load->view('pickup',$key);     
        $this->load->view('footer');    
    }
    // public function submit(){
    //     $post = $this->input->post();  
    //     $post['login_id'] = $this->session->userdata('login_id');
    //     unset($post['submit']);  
    //     $param = array(
    //         'pin_code'=> $post['pincode'],
    //         'city'=> $post['city'],
    //         'state'=> $post['state'],
    //         'country'=> 'India',
    //         'address_details'=>array(
    //             'address'=> $post['address'],
    //             'contact_person'=> $post['name'],
    //             'phone_number'=> $post['phone'],
    //         ),
    //         'name'=> $post['nickname'],
    //         'ret_address'=>array(
    //             'address'=> $post['address'],
    //             'pin'=> $post['pincode'],
    //         )
    //     );  
    //     $json = json_encode($param);
    //     $cond = "title LIKE '%Delhivery%'";
    //     $api = $this->supportmodel->select_rows('b2b-partner','title,jwt','ASC',$cond); 
    //     $url='https://ltl-clients-api.delhivery.com/client-warehouse/create/';
    //     foreach ($api as $api){
    //         $token = $api->jwt;
    //         $accesstoken = 'Bearer '.$token;
    //         $b2b = $this->curl_post($url,$accesstoken,$json);
        
    //     }   
      
    //     if($b2b['success']){
    //         echo 1; 
    //         unset($post['email']); 
    //         unset($post['type']); 
    //         $this->supportmodel->insert('pickup',$post); 
    //     }
    //     else{ if(array_key_exists("error",$output) && sizeof($output['error'])>0){  print_r($output['error'][0]); } else{ echo 'Wrong details.';}}
    // }
    
    public function submit(){
        $post = $this->input->post();  
        $post['login_id'] = $this->session->userdata('login_id');
        unset($post['submit']);  
        $param = array(
            'pin_code'=> $post['pincode'],
            'city'=> $post['city'],
            'state'=> $post['state'],
            'country'=> 'India',
            'address_details'=>array(
                'address'=> $post['address'],
                'contact_person'=> $post['name'],
                'phone_number'=> $post['phone'],
            ),
            'name'=> $post['nickname'],
            'ret_address'=>array(
                'address'=> $post['address'],
                'pin'=> $post['pincode'],
            )
        );  
        $json = json_encode($param);
        $cond = "title LIKE '%Delhivery%'";
        $api = $this->supportmodel->select_rows('b2b-partner','title,jwt','ASC',$cond); 
        $url='https://ltl-clients-api.delhivery.com/client-warehouse/create/';
        $b2b = null;
        foreach ($api as $api){
            $token = $api->jwt;
            $accesstoken = 'Bearer '.$token;
            $b2b = $this->curl_post($url,$accesstoken,$json);
        
        }   
      
        if(is_array($b2b) && !empty($b2b['success'])){
            echo 1; 
            unset($post['email']); 
            unset($post['type']); 
            $this->supportmodel->insert('pickup',$post); 
        }
        else{
            $apiMessage = '';
            if (is_array($b2b)) {
                foreach (['message', 'detail', 'error', 'errors'] as $messageKey) {
                    if (!isset($b2b[$messageKey]) || $b2b[$messageKey] === '') continue;
                    $messageValue = $b2b[$messageKey];
                    if (is_array($messageValue)) $messageValue = reset($messageValue);
                    if (is_scalar($messageValue)) {
                        $apiMessage = trim((string) $messageValue);
                        if ($apiMessage !== '') break;
                    }
                }
            }

            // Show the API's explanation without an HTTP status prefix such as "401".
            $apiMessage = preg_replace('/^\s*(?:HTTP(?:\/\S+)?\s*)?\d{3}\s*[:\-]?\s*/i', '', $apiMessage);
            echo html_escape($apiMessage !== '' ? $apiMessage : 'Delhivery B2B API did not return a successful response. Please check the warehouse details and try again.');
        }
    }
     
    public function gati(){
        $post = $this->input->post();  
        $post['login_id'] = $this->session->userdata('login_id');
        $post['gati'] = 'Yes';
        unset($post['submit']); 
        
        //----------------- Gati ------------------///
        $gati = $this->supportmodel->search_col('b2b-partner','username',array('title'=>'Gati'));  
        $gurl=$this->gatiurl.'GKEJCustVendDtls.jsp'; 
        $tlen = strlen($post['address']);
        if($tlen<51){$add1 =$post['address']; $add2=$post['address'];$add3=$post['city'];}
        else {
            $add1=substr($post['address'],0,50);
            $add2=substr($post['address'],50,50);
            if($tlen<101){$add3=$post['city'];} else{$add3=substr($post['address'],100,50);}
        }    
        $row = array (  
            'custCode' => $gati->username,
            'details' =>  array(array(
                'custVendorCode' => $post['nickname'],
                'custVendorName' => $post['name'],
                'vendorAdd1' => $add1,
                'vendorAdd2' => $add2,
                'vendorAdd3' => $add3,
                'vendorCity' => $post['city'],
                'vendorPhoneNo' => $post['phone'],
                'vendorPincode' => $post['pincode'],
                'vendorEmail'=> $post['email'],
	        'vendorReceiverFlag' => 'V',
                'vendorTinno'=>'',
                'VendorGSTNO' => $post['gst']
               )) 
        );
  	 $json = json_encode($row);
        $result = $this->curl_post($gurl,'',$json);
      
        if(!empty($result) && array_key_exists("details",$result) && $result['details'][0]['errmsg']=='succes'){
            echo 1; 
            unset($post['email']); 
            unset($post['type']);
            unset($post['gst']);
            $this->supportmodel->insert('pickup',$post); 
        }
        else{print_r($result['details'][0]['errmsg']); }
    }
    public function gati_house(){
        $post['login_id'] = $this->session->userdata('login_id');
        $post['gati'] = 'Yes'; 
        $post['address'] = $this->input->post('address1'); 
        $post['city'] = $this->session->userdata('basic')['city1'];
        $post['state'] = $this->session->userdata('basic')['state1']; 
        $post['pincode'] = $this->session->userdata('basic')['pincode1']; 
        $post['name'] = $this->input->post('name1');
        $post['phone'] = $this->input->post('phone1'); 
        $post['nickname'] = $this->input->post('nickname1'); 
        $email = $this->input->post('email1'); 
        $gst = $this->input->post('gst1');  
        //----------------- Gati ------------------///
        $gati = $this->supportmodel->search_col('b2b-partner','username',array('title'=>'Gati'));  
        $gurl=$this->gatiurl.'GKEJCustVendDtls.jsp'; 
        $tlen = strlen($post['address']);
        if($tlen<51){$add1 =$post['address']; $add2=$post['address'];$add3=$post['city'];}
        else {
            $add1=substr($post['address'],0,50);
            $add2=substr($post['address'],50,50);
            if($tlen<101){$add3=$post['city'];} else{$add3=substr($post['address'],100,50);}
        }    
        $row = array (  
            'custCode' => $gati->username,
            'details' =>  array(array(
                'custVendorCode' => $post['nickname'],
                'custVendorName' => $post['name'],
                'vendorAdd1' => $add1,
                'vendorAdd2' => $add2,
                'vendorAdd3' => $add3,
                'vendorCity' => $post['city'],
                'vendorPhoneNo' => $post['phone'],
                'vendorPincode' => $post['pincode'],
                'vendorEmail'=> $email,
	             'vendorReceiverFlag' => 'V',
                'vendorTinno'=>'',
                'VendorGSTNO' => $gst
               )) 
        );
  	    $json = json_encode($row); 
        $result = $this->curl_post($gurl,'',$json); 
       
        if(array_key_exists("details",$result) && $result['details'][0]['errmsg']=='succes'){
         echo $this->supportmodel->insert('pickup',$post); 
        }
        else{echo 0; }
    }
    
    public function show(){
        $id = $this->input->post('id');
        $data = $this->supportmodel->find('pickup',$id);
         echo '<div class="modal-header">                
                <h4 class="modal-title"><strong id="show1"> PICKUP POINT DETAILS</strong></h4>
                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>';
        echo '<div class="modal-body pickup-details-modal">
                    <div class="pickup-details-modal-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="15" viewBox="0 0 14 15" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M4.99469 4.693L1.33694 6.363C1.32344 6.36925 1.31069 6.3765 1.29894 6.3845C1.27444 6.39975 1.25219 6.41925 1.23369 6.44275C1.23369 6.44275 0.59644 7.25425 0.16019 7.81C0.0164403 7.99275 -0.0340598 8.23175 0.0229402 8.457C0.0796902 8.68225 0.23794 8.8685 0.45119 8.961L0.45669 8.9635V11.576C0.45669 11.8793 0.63944 12.1528 0.91944 12.269L6.85994 14.731C6.92119 14.7563 6.98994 14.7563 7.05119 14.731C7.05119 14.731 11.7347 12.79 12.9939 12.268C13.2739 12.1517 13.4567 11.8785 13.4567 11.5752V8.95075L13.4622 8.94825C13.6754 8.85575 13.8337 8.6695 13.8904 8.44425C13.9474 8.219 13.8969 7.98 13.7532 7.79725C13.3192 7.24425 12.6872 6.4395 12.6872 6.4395C12.6759 6.42525 12.6634 6.4125 12.6497 6.40125C12.6322 6.386 12.6122 6.373 12.5902 6.363L8.92819 4.691C8.97694 4.615 9.02444 4.539 9.06969 4.463C9.40244 3.9065 9.62969 3.35275 9.62969 2.917C9.62969 1.445 8.43469 0.25 6.96269 0.25C5.49069 0.25 4.29569 1.445 4.29569 2.917C4.29569 3.35225 4.52144 3.90575 4.85194 4.46175C4.89769 4.53875 4.94544 4.616 4.99469 4.693ZM0.95669 9.1805V11.576C0.95669 11.6772 1.01769 11.7683 1.11094 11.807L6.71944 14.1315L6.70744 9.70525L5.87219 10.7222C5.65969 10.9812 5.30119 11.0677 4.99369 10.9342L0.95669 9.1805ZM12.9567 9.16775L8.91269 10.9245C8.60494 11.0583 8.24594 10.9712 8.03344 10.7118L7.20744 9.70225L7.21919 14.12L12.8024 11.806C12.8957 11.7675 12.9567 11.6762 12.9567 11.5752V9.16775ZM9.24119 5.3835C9.38069 5.611 9.45669 5.86225 9.45669 6.12425C9.45669 6.53575 9.27019 6.919 8.94394 7.2275C8.49494 7.65225 7.77244 7.9355 6.95569 7.9355C6.13869 7.9355 5.41644 7.65225 4.96719 7.2275C4.64119 6.919 4.45444 6.53575 4.45444 6.12425C4.45444 5.866 4.52819 5.6185 4.66394 5.3935L2.04244 6.5905L6.95919 8.72575L11.8782 6.5875L9.24119 5.3835ZM5.41094 5.29675C5.13144 5.51975 4.95444 5.80575 4.95444 6.12425C4.95444 6.402 5.09069 6.656 5.31094 6.86425C5.68119 7.21475 6.28169 7.4355 6.95569 7.4355C7.62944 7.4355 8.22994 7.21475 8.60044 6.86425C8.82044 6.656 8.95669 6.402 8.95669 6.12425C8.95669 5.80775 8.78169 5.52325 8.50519 5.301C8.15269 5.77675 7.78569 6.208 7.52019 6.506C7.37869 6.67025 7.17244 6.76475 6.95569 6.76425C6.73869 6.764 6.53294 6.669 6.39169 6.5045C6.12719 6.20575 5.76169 5.7735 5.41094 5.29675ZM6.96269 0.75C8.15869 0.75 9.12969 1.721 9.12969 2.917C9.12969 3.2825 8.91969 3.73975 8.64069 4.20625C8.19044 4.95925 7.54669 5.7245 7.14569 6.1745C7.14444 6.176 7.14344 6.17725 7.14219 6.17875C7.09569 6.23325 7.02794 6.2645 6.95619 6.26425C6.88469 6.26425 6.81694 6.23275 6.77069 6.17825C6.76944 6.17675 6.76844 6.1755 6.76719 6.17425C6.36844 5.72375 5.72894 4.95875 5.28169 4.20625C5.00444 3.73975 4.79569 3.28225 4.79569 2.917C4.79569 1.721 5.76669 0.75 6.96269 0.75ZM6.96269 1.515C6.13494 1.515 5.46269 2.187 5.46269 3.015C5.46269 3.84275 6.13494 4.515 6.96269 4.515C7.79069 4.515 8.46269 3.84275 8.46269 3.015C8.46269 2.187 7.79069 1.515 6.96269 1.515Z"
                                fill="black" fill-opacity="0.75" />
                        </svg>
                        <div>
                            <h5>Pickup Point Name</h5>
                            <p>'.$data->nickname.'</p>
                        </div>
                    </div>
                    <div class="pickup-details-modal-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                            <g clip-path="url(#clip0_905_2700)">
                                <path
                                    d="M7.88501 8.20725C8.94385 8.20725 9.86072 7.82749 10.6099 7.07822C11.359 6.32908 11.7388 5.41246 11.7388 4.3535C11.7388 3.29491 11.359 2.37817 10.6097 1.62878C9.86047 0.879759 8.94373 0.5 7.88501 0.5C6.82605 0.5 5.90942 0.879759 5.16028 1.6289C4.41113 2.37804 4.03125 3.29479 4.03125 4.3535C4.03125 5.41246 4.41113 6.3292 5.1604 7.07834C5.90967 7.82736 6.82642 8.20725 7.88501 8.20725Z"
                                    fill="black" fill-opacity="0.75" />
                                <path
                                    d="M14.629 12.8031C14.6074 12.4913 14.5637 12.1512 14.4994 11.7921C14.4344 11.4303 14.3508 11.0882 14.2507 10.7756C14.1473 10.4525 14.0067 10.1334 13.8329 9.82763C13.6525 9.51025 13.4406 9.23388 13.2028 9.00647C12.9541 8.76855 12.6497 8.57727 12.2976 8.43774C11.9468 8.29895 11.558 8.22864 11.1421 8.22864C10.9788 8.22864 10.8208 8.29565 10.5157 8.49426C10.328 8.6167 10.1084 8.7583 9.86328 8.91491C9.65369 9.04846 9.36975 9.17358 9.01904 9.28686C8.67688 9.39758 8.32947 9.45373 7.98657 9.45373C7.64368 9.45373 7.29639 9.39758 6.95386 9.28686C6.60352 9.1737 6.31958 9.04858 6.11023 8.91504C5.86743 8.75989 5.64771 8.61828 5.45715 8.49414C5.15247 8.29553 4.99438 8.22852 4.83105 8.22852C4.41504 8.22852 4.02637 8.29895 3.67566 8.43787C3.32385 8.57715 3.01929 8.76843 2.77039 9.00659C2.53271 9.23413 2.32068 9.51037 2.1405 9.82763C1.9668 10.1334 1.82617 10.4524 1.72266 10.7757C1.62268 11.0884 1.53906 11.4303 1.47412 11.7921C1.40979 12.1507 1.36609 12.491 1.34448 12.8034C1.32324 13.1096 1.3125 13.4273 1.3125 13.7483C1.3125 14.5835 1.578 15.2596 2.10156 15.7583C2.61865 16.2503 3.30286 16.5 4.13489 16.5H11.839C12.671 16.5 13.355 16.2505 13.8722 15.7583C14.3959 15.26 14.6614 14.5837 14.6614 13.7481C14.6613 13.4258 14.6504 13.1078 14.629 12.8031Z"
                                    fill="black" fill-opacity="0.75" />
                            </g>
                            <defs>
                                <clipPath id="clip0_905_2700">
                                    <rect width="16" height="16" fill="white" transform="translate(0 0.5)" />
                                </clipPath>
                            </defs>
                        </svg>
                        <div>
                            <h5>Contact Name</h5>
                            <p>'.$data->name.'</p>
                        </div>
                    </div>
                    <div class="pickup-details-modal-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewBox="0 0 12 13" fill="none">
                            <path
                                d="M11.0366 9.16774L9.41695 8.03615C9.20516 7.88869 8.95748 7.81068 8.70077 7.81068C8.29256 7.81068 7.90938 8.01076 7.67599 8.34572L7.30001 8.88454C6.67037 8.46242 5.96725 7.87233 5.29659 7.20192C4.62618 6.53126 4.03609 5.82814 3.61397 5.1985L4.15267 4.82252C4.71773 4.42885 4.85665 3.64784 4.46212 3.08119L3.33077 1.46193C3.01217 1.00612 2.40975 0.806167 1.90218 0.994155C1.75362 1.04921 1.61568 1.11635 1.48128 1.20082L1.25765 1.35829C1.20174 1.40175 1.14986 1.44923 1.09981 1.49904C0.826987 1.77211 0.633383 2.11732 0.524252 2.52528C0.058066 4.27296 1.21297 6.9153 3.39803 9.10048C5.23299 10.9354 7.43758 12.0753 9.15121 12.0756H9.15157C9.44479 12.0756 9.72115 12.0414 9.97335 11.9743C10.3812 11.8651 10.7264 11.6715 10.9997 11.3983C11.0493 11.3486 11.0968 11.2968 11.1474 11.2311L11.305 11.0061C11.3822 10.8828 11.4493 10.7449 11.5045 10.5961C11.695 10.0808 11.5026 9.49355 11.0366 9.16774Z"
                                fill="black" fill-opacity="0.75" />
                        </svg>
                        <div>
                            <h5>Phone Number</h5>
                            <p>'.$data->phone.'</p>
                        </div>
                    </div>
                    <div class="pickup-details-modal-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M0 8.5C0 4.0875 3.5875 0.5 8 0.5C12.4125 0.5 16 4.0875 16 8.5C16 12.9125 12.4125 16.5 8 16.5C3.5875 16.5 0 12.9125 0 8.5ZM4.49219 7.31875C4.49219 5.38437 6.06406 3.8125 7.99844 3.8125C9.93281 3.8125 11.5047 5.38437 11.5047 7.31875C11.5047 7.95 11.2078 8.74375 10.6016 9.75C10.1011 10.5699 9.48891 11.3837 8.94597 12.1055L8.91719 12.1438C8.89171 12.1777 8.86636 12.2115 8.84118 12.2451C8.61619 12.5448 8.40488 12.8264 8.23906 13.0625C8.18281 13.1406 8.09531 13.1875 7.99844 13.1875C7.90156 13.1875 7.81406 13.1406 7.75781 13.0625C7.59199 12.8264 7.38067 12.5448 7.15568 12.245C7.1305 12.2115 7.10516 12.1777 7.07969 12.1438C6.52656 11.4156 5.90156 10.5844 5.39531 9.75C4.78906 8.74375 4.49219 7.95 4.49219 7.31875ZM6.37969 7.32188C6.37969 8.21563 7.10469 8.94063 7.99844 8.94063C8.89219 8.94063 9.62031 8.21563 9.62031 7.32188C9.62031 6.42812 8.89219 5.70312 7.99844 5.70312C7.10469 5.70312 6.37969 6.42812 6.37969 7.32188Z"
                                fill="black" fill-opacity="0.75" />
                        </svg>
                        <div>
                            <h5>Address</h5>
                            <p>'.$data->address.'</p>
                        </div>
                    </div>

                    <div class="pickup-details-modal-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                            <g clip-path="url(#clip0_905_2715)">
                                <path
                                    d="M3.2397 7.90661H2.81426C2.64021 7.90661 2.47329 7.83747 2.35022 7.7144C2.22715 7.59133 2.15801 7.42441 2.15801 7.25036C2.15801 7.07631 2.22715 6.90939 2.35022 6.78632C2.47329 6.66325 2.64021 6.59411 2.81426 6.59411H3.2397V6.16867C3.2397 5.99462 3.30884 5.8277 3.43191 5.70463C3.55498 5.58156 3.7219 5.51242 3.89595 5.51242C4.06999 5.51242 4.23692 5.58156 4.35999 5.70463C4.48306 5.8277 4.5522 5.99462 4.5522 6.16867V6.59411H4.97767C5.15171 6.59411 5.31863 6.66325 5.4417 6.78632C5.56477 6.90939 5.63392 7.07631 5.63392 7.25036C5.63392 7.42441 5.56477 7.59133 5.4417 7.7144C5.31863 7.83747 5.15171 7.90661 4.97767 7.90661H4.5522V8.33208C4.5522 8.50613 4.48306 8.67305 4.35999 8.79612C4.23692 8.91919 4.06999 8.98833 3.89595 8.98833C3.7219 8.98833 3.55498 8.91919 3.43191 8.79612C3.30884 8.67305 3.2397 8.50613 3.2397 8.33208V7.90661ZM6.36054 7.90661H6.78601V8.33208C6.78601 8.50613 6.85515 8.67305 6.97822 8.79612C7.10129 8.91919 7.26821 8.98833 7.44226 8.98833C7.61631 8.98833 7.78323 8.91919 7.9063 8.79612C8.02937 8.67305 8.09851 8.50613 8.09851 8.33208V7.90661H8.52395C8.698 7.90661 8.86491 7.83747 8.98799 7.7144C9.11106 7.59133 9.1802 7.42441 9.1802 7.25036C9.1802 7.07631 9.11106 6.90939 8.98799 6.78632C8.86491 6.66325 8.698 6.59411 8.52395 6.59411H8.09851V6.16867C8.09851 5.99462 8.02937 5.8277 7.9063 5.70463C7.78323 5.58156 7.61631 5.51242 7.44226 5.51242C7.26821 5.51242 7.10129 5.58156 6.97822 5.70463C6.85515 5.8277 6.78601 5.99462 6.78601 6.16867V6.59411H6.36054C6.18649 6.59411 6.01957 6.66325 5.8965 6.78632C5.77343 6.90939 5.70429 7.07631 5.70429 7.25036C5.70429 7.42441 5.77343 7.59133 5.8965 7.7144C6.01957 7.83747 6.18649 7.90661 6.36054 7.90661ZM9.90685 7.90661H10.3323V8.33208C10.3323 8.50613 10.4015 8.67305 10.5245 8.79612C10.6476 8.91919 10.8145 8.98833 10.9886 8.98833C11.1626 8.98833 11.3295 8.91919 11.4526 8.79612C11.5757 8.67305 11.6448 8.50613 11.6448 8.33208V7.90661H12.0703C12.2443 7.90661 12.4112 7.83747 12.5343 7.7144C12.6574 7.59133 12.7265 7.42441 12.7265 7.25036C12.7265 7.07631 12.6574 6.90939 12.5343 6.78632C12.4112 6.66325 12.2443 6.59411 12.0703 6.59411H11.6448V6.16867C11.6448 6.08249 11.6278 5.99716 11.5949 5.91754C11.5619 5.83792 11.5135 5.76557 11.4526 5.70463C11.3917 5.64369 11.3193 5.59536 11.2397 5.56238C11.1601 5.5294 11.0748 5.51242 10.9886 5.51242C10.9024 5.51242 10.8171 5.5294 10.7374 5.56238C10.6578 5.59536 10.5855 5.64369 10.5245 5.70463C10.4636 5.76557 10.4153 5.83792 10.3823 5.91754C10.3493 5.99716 10.3323 6.08249 10.3323 6.16867V6.59411H9.90685C9.7328 6.59411 9.56588 6.66325 9.44281 6.78632C9.31974 6.90939 9.2506 7.07631 9.2506 7.25036C9.2506 7.42441 9.31974 7.59133 9.44281 7.7144C9.56588 7.83747 9.7328 7.90661 9.90685 7.90661ZM15.4675 12.6981C15.8093 13.0399 16.0013 13.5035 16.0013 13.9869C16.0013 14.4702 15.8093 14.9338 15.4675 15.2756C15.1257 15.6174 14.6621 15.8094 14.1787 15.8094C13.6954 15.8094 13.2318 15.6174 12.89 15.2756L10.2405 12.6261C8.85945 13.3436 7.25543 13.5025 5.76045 13.0701C4.26547 12.6376 2.994 11.6469 2.20923 10.303C1.56651 10.0915 1.00693 9.6826 0.610248 9.13446C0.21356 8.58633 0 7.92698 0 7.25036C0 6.57374 0.21356 5.91439 0.610248 5.36625C1.00693 4.81812 1.56651 4.40918 2.20923 4.1977C2.47171 3.7484 2.79086 3.3347 3.15882 2.96677C5.52079 0.604828 9.36398 0.604828 11.726 2.96677C12.0939 3.33471 12.4131 3.74842 12.6756 4.19773C13.2934 4.40098 13.835 4.7869 14.2288 5.30451C14.6226 5.82212 14.85 6.44704 14.8811 7.09667C14.9122 7.74631 14.7454 8.39008 14.4028 8.94291C14.0602 9.49573 13.5579 9.93159 12.9623 10.1929L15.4675 12.6981ZM4.08676 3.89502C4.04038 3.94136 3.99542 3.98877 3.9511 4.03695H10.9334C10.8891 3.98889 10.8441 3.94136 10.7978 3.89502C8.94757 2.04461 5.93698 2.04461 4.08676 3.89486V3.89502ZM3.21345 9.15145H11.6711C12.1739 9.14941 12.6555 8.94822 13.0104 8.59192C13.3652 8.23562 13.5645 7.75324 13.5645 7.25037C13.5645 6.74751 13.3652 6.26513 13.0104 5.90883C12.6555 5.55253 12.1739 5.35134 11.6711 5.3493H3.21345C2.96315 5.34828 2.71511 5.39671 2.48357 5.49179C2.25203 5.58687 2.04154 5.72674 1.86419 5.90338C1.68684 6.08001 1.54612 6.28992 1.4501 6.52108C1.35407 6.75223 1.30465 7.00007 1.30465 7.25037C1.30465 7.50068 1.35407 7.74852 1.4501 7.97967C1.54612 8.21083 1.68684 8.42074 1.86419 8.59737C2.04154 8.77401 2.25203 8.91388 2.48357 9.00896C2.71511 9.10404 2.96315 9.15247 3.21345 9.15145ZM7.44226 11.9958C8.06568 11.9975 8.68326 11.8755 9.25923 11.6369C9.8352 11.3984 10.3581 11.0479 10.7978 10.6059C10.8441 10.5595 10.8891 10.5121 10.9334 10.464H3.9511C3.99542 10.512 4.04038 10.5595 4.08673 10.6059C4.52636 11.0479 5.04929 11.3983 5.62527 11.6369C6.20125 11.8755 6.81883 11.9975 7.44226 11.9958ZM14.6874 13.9869C14.6878 13.92 14.6749 13.8536 14.6495 13.7917C14.6241 13.7298 14.5867 13.6736 14.5394 13.6262L12.0709 11.1577C11.9611 11.2874 11.8465 11.4133 11.7258 11.534C11.6051 11.6546 11.4792 11.77 11.3501 11.8794L13.8181 14.3475C13.8893 14.419 13.9801 14.4678 14.079 14.4876C14.1779 14.5074 14.2805 14.4973 14.3737 14.4586C14.4669 14.42 14.5464 14.3545 14.6023 14.2705C14.6581 14.1865 14.6878 14.0877 14.6874 13.9869Z"
                                    fill="black" fill-opacity="0.75" />
                            </g>
                            <defs>
                                <clipPath id="clip0_905_2715">
                                    <rect width="16" height="16" fill="white" transform="translate(0 0.5)" />
                                </clipPath>
                            </defs>
                        </svg>
                        <div>
                            <h5>Pincode</h5>
                            <p>'.$data->pincode.'</p>
                        </div>
                    </div>
                    <div class="pickup-details-modal-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                            <g clip-path="url(#clip0_905_2721)">
                                <path
                                    d="M14.8094 15.5625V10.5616H9.42325V15.5625H8.48575V9.62412H11.6476V4.27744H10.5937V2.18272H9.40106V0.5H8.46356V2.18272H7.27094V4.27744H6.217V15.5625H5.2795V6.37219H1.19059V15.5625H0V16.5H16V15.5625H14.8094ZM9.51091 5.43469H10.4484V6.37219H9.51091V5.43469ZM9.51091 7.52941H10.4484V8.46691H9.51091V7.52941ZM3.68309 15.1948H2.74559V14.2573H3.68309V15.1948ZM3.68309 12.9522H2.74559V12.0147H3.68309V12.9522ZM3.68309 10.7096H2.74559V9.77206H3.68309V10.7096ZM3.68309 8.46691H2.74559V7.52941H3.68309V8.46691ZM8.35369 8.46691H7.41619V7.52941H8.35369V8.46691ZM8.35369 6.37219H7.41619V5.43469H8.35369V6.37219ZM8.46353 3.33994H9.40103V4.27744H8.46353V3.33994ZM11.5312 15.5625H10.5937V11.8H11.5312V15.5625ZM13.639 15.5625H12.7015V11.8H13.639V15.5625Z"
                                    fill="black" fill-opacity="0.75" />
                            </g>
                            <defs>
                                <clipPath id="clip0_905_2721">
                                    <rect width="16" height="16" fill="white" transform="translate(0 0.5)" />
                                </clipPath>
                            </defs>
                        </svg>
                        <div>
                            <h5>City</h5>
                            <p>'.$data->city.'</p>
                        </div>
                    </div>
                    <div class="pickup-details-modal-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                            <g clip-path="url(#clip0_905_2736)">
                                <path
                                    d="M14.4061 6.89875C14.4047 8.29931 13.9837 9.56531 13.0812 10.8842C12.8862 11.1691 12.4973 11.242 12.2124 11.0471C11.9276 10.8521 11.8547 10.4632 12.0496 10.1783C12.8034 9.07678 13.1549 8.03472 13.156 6.89888C13.1528 4.06038 10.8398 1.75 7.99991 1.75C5.16006 1.75 2.847 4.06037 2.84375 6.90019C2.84594 9.16125 4.231 10.6781 5.83472 12.4343C6.57234 13.2421 7.33134 14.0733 7.99991 15.0293C8.66853 14.0733 9.42756 13.2421 10.1652 12.4342L10.2616 12.3287C10.4942 12.0737 10.8896 12.0557 11.1445 12.2884C11.3995 12.5211 11.4175 12.9164 11.1848 13.1713L11.0883 13.2771C10.2587 14.1856 9.40081 15.1251 8.71572 16.209C8.60119 16.3901 8.40175 16.5 8.18741 16.5H7.81241C7.59806 16.5 7.39862 16.3901 7.28409 16.2089C6.59903 15.1251 5.74125 14.1857 4.91166 13.2772C4.06559 12.3507 3.26644 11.4755 2.65128 10.4724C1.94091 9.31406 1.59497 8.14556 1.59375 6.90009C1.59572 5.18916 2.26294 3.58222 3.4725 2.37391C4.68219 1.1655 6.29003 0.5 7.99991 0.5C9.70975 0.5 11.3176 1.1655 12.5273 2.37388C13.7369 3.58219 14.4041 5.18913 14.4061 6.89875ZM10.9389 6V8.1875H11.0014C11.3466 8.1875 11.6264 8.46731 11.6264 8.8125C11.6264 9.15769 11.3466 9.4375 11.0014 9.4375H5.03262C4.68744 9.4375 4.40762 9.15769 4.40762 8.8125C4.40762 8.46731 4.68744 8.1875 5.03262 8.1875V6H4.96253C4.64703 6 4.39128 5.74216 4.39128 5.42413V5.42212C4.39128 5.19791 4.52038 4.99406 4.72219 4.89969L7.39459 3.65016C7.58644 3.56047 7.79325 3.49869 7.99988 3.50003C8.19734 3.50131 8.39463 3.56175 8.5785 3.64625L11.307 4.90013C11.5114 4.99406 11.6422 5.2 11.6413 5.42644C11.64 5.74356 11.3846 6 11.07 6H10.9389ZM6.28263 8.1875H7.34513V6H6.28263V8.1875ZM9.68888 6H8.59513V8.1875H9.68888V6Z"
                                    fill="black" fill-opacity="0.75" />
                            </g>
                            <defs>
                                <clipPath id="clip0_905_2736">
                                    <rect width="16" height="16" fill="white" transform="translate(0 0.5)" />
                                </clipPath>
                            </defs>
                        </svg>
                        <div>
                            <h5>State</h5>
                            <p>'.$data->state.'</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>';
    }
    public function edit(){
        $id = $this->input->post('id');
        $data = $this->supportmodel->find_col('pickup','nickname,phone,name',$id);
         echo form_open("warehouse/update/{$id}").'
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle"><b>MOBILE NUMBER UPDATE</b></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body pickup-details-modal">
                    <div class="pickup-details-modal-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="15" viewBox="0 0 14 15" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M4.99469 4.693L1.33694 6.363C1.32344 6.36925 1.31069 6.3765 1.29894 6.3845C1.27444 6.39975 1.25219 6.41925 1.23369 6.44275C1.23369 6.44275 0.59644 7.25425 0.16019 7.81C0.0164403 7.99275 -0.0340598 8.23175 0.0229402 8.457C0.0796902 8.68225 0.23794 8.8685 0.45119 8.961L0.45669 8.9635V11.576C0.45669 11.8793 0.63944 12.1528 0.91944 12.269L6.85994 14.731C6.92119 14.7563 6.98994 14.7563 7.05119 14.731C7.05119 14.731 11.7347 12.79 12.9939 12.268C13.2739 12.1517 13.4567 11.8785 13.4567 11.5752V8.95075L13.4622 8.94825C13.6754 8.85575 13.8337 8.6695 13.8904 8.44425C13.9474 8.219 13.8969 7.98 13.7532 7.79725C13.3192 7.24425 12.6872 6.4395 12.6872 6.4395C12.6759 6.42525 12.6634 6.4125 12.6497 6.40125C12.6322 6.386 12.6122 6.373 12.5902 6.363L8.92819 4.691C8.97694 4.615 9.02444 4.539 9.06969 4.463C9.40244 3.9065 9.62969 3.35275 9.62969 2.917C9.62969 1.445 8.43469 0.25 6.96269 0.25C5.49069 0.25 4.29569 1.445 4.29569 2.917C4.29569 3.35225 4.52144 3.90575 4.85194 4.46175C4.89769 4.53875 4.94544 4.616 4.99469 4.693ZM0.95669 9.1805V11.576C0.95669 11.6772 1.01769 11.7683 1.11094 11.807L6.71944 14.1315L6.70744 9.70525L5.87219 10.7222C5.65969 10.9812 5.30119 11.0677 4.99369 10.9342L0.95669 9.1805ZM12.9567 9.16775L8.91269 10.9245C8.60494 11.0583 8.24594 10.9712 8.03344 10.7118L7.20744 9.70225L7.21919 14.12L12.8024 11.806C12.8957 11.7675 12.9567 11.6762 12.9567 11.5752V9.16775ZM9.24119 5.3835C9.38069 5.611 9.45669 5.86225 9.45669 6.12425C9.45669 6.53575 9.27019 6.919 8.94394 7.2275C8.49494 7.65225 7.77244 7.9355 6.95569 7.9355C6.13869 7.9355 5.41644 7.65225 4.96719 7.2275C4.64119 6.919 4.45444 6.53575 4.45444 6.12425C4.45444 5.866 4.52819 5.6185 4.66394 5.3935L2.04244 6.5905L6.95919 8.72575L11.8782 6.5875L9.24119 5.3835ZM5.41094 5.29675C5.13144 5.51975 4.95444 5.80575 4.95444 6.12425C4.95444 6.402 5.09069 6.656 5.31094 6.86425C5.68119 7.21475 6.28169 7.4355 6.95569 7.4355C7.62944 7.4355 8.22994 7.21475 8.60044 6.86425C8.82044 6.656 8.95669 6.402 8.95669 6.12425C8.95669 5.80775 8.78169 5.52325 8.50519 5.301C8.15269 5.77675 7.78569 6.208 7.52019 6.506C7.37869 6.67025 7.17244 6.76475 6.95569 6.76425C6.73869 6.764 6.53294 6.669 6.39169 6.5045C6.12719 6.20575 5.76169 5.7735 5.41094 5.29675ZM6.96269 0.75C8.15869 0.75 9.12969 1.721 9.12969 2.917C9.12969 3.2825 8.91969 3.73975 8.64069 4.20625C8.19044 4.95925 7.54669 5.7245 7.14569 6.1745C7.14444 6.176 7.14344 6.17725 7.14219 6.17875C7.09569 6.23325 7.02794 6.2645 6.95619 6.26425C6.88469 6.26425 6.81694 6.23275 6.77069 6.17825C6.76944 6.17675 6.76844 6.1755 6.76719 6.17425C6.36844 5.72375 5.72894 4.95875 5.28169 4.20625C5.00444 3.73975 4.79569 3.28225 4.79569 2.917C4.79569 1.721 5.76669 0.75 6.96269 0.75ZM6.96269 1.515C6.13494 1.515 5.46269 2.187 5.46269 3.015C5.46269 3.84275 6.13494 4.515 6.96269 4.515C7.79069 4.515 8.46269 3.84275 8.46269 3.015C8.46269 2.187 7.79069 1.515 6.96269 1.515Z"
                                fill="black" fill-opacity="0.75" />
                        </svg>
                        <div>
                            <h5>Pickup Point Name</h5>
                            <p>'.$data->nickname.'</p>
                        </div>
                    </div>
                    <div class="pickup-details-modal-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                            <g clip-path="url(#clip0_905_2700)">
                                <path
                                    d="M7.88501 8.20725C8.94385 8.20725 9.86072 7.82749 10.6099 7.07822C11.359 6.32908 11.7388 5.41246 11.7388 4.3535C11.7388 3.29491 11.359 2.37817 10.6097 1.62878C9.86047 0.879759 8.94373 0.5 7.88501 0.5C6.82605 0.5 5.90942 0.879759 5.16028 1.6289C4.41113 2.37804 4.03125 3.29479 4.03125 4.3535C4.03125 5.41246 4.41113 6.3292 5.1604 7.07834C5.90967 7.82736 6.82642 8.20725 7.88501 8.20725Z"
                                    fill="black" fill-opacity="0.75" />
                                <path
                                    d="M14.629 12.8031C14.6074 12.4913 14.5637 12.1512 14.4994 11.7921C14.4344 11.4303 14.3508 11.0882 14.2507 10.7756C14.1473 10.4525 14.0067 10.1334 13.8329 9.82763C13.6525 9.51025 13.4406 9.23388 13.2028 9.00647C12.9541 8.76855 12.6497 8.57727 12.2976 8.43774C11.9468 8.29895 11.558 8.22864 11.1421 8.22864C10.9788 8.22864 10.8208 8.29565 10.5157 8.49426C10.328 8.6167 10.1084 8.7583 9.86328 8.91491C9.65369 9.04846 9.36975 9.17358 9.01904 9.28686C8.67688 9.39758 8.32947 9.45373 7.98657 9.45373C7.64368 9.45373 7.29639 9.39758 6.95386 9.28686C6.60352 9.1737 6.31958 9.04858 6.11023 8.91504C5.86743 8.75989 5.64771 8.61828 5.45715 8.49414C5.15247 8.29553 4.99438 8.22852 4.83105 8.22852C4.41504 8.22852 4.02637 8.29895 3.67566 8.43787C3.32385 8.57715 3.01929 8.76843 2.77039 9.00659C2.53271 9.23413 2.32068 9.51037 2.1405 9.82763C1.9668 10.1334 1.82617 10.4524 1.72266 10.7757C1.62268 11.0884 1.53906 11.4303 1.47412 11.7921C1.40979 12.1507 1.36609 12.491 1.34448 12.8034C1.32324 13.1096 1.3125 13.4273 1.3125 13.7483C1.3125 14.5835 1.578 15.2596 2.10156 15.7583C2.61865 16.2503 3.30286 16.5 4.13489 16.5H11.839C12.671 16.5 13.355 16.2505 13.8722 15.7583C14.3959 15.26 14.6614 14.5837 14.6614 13.7481C14.6613 13.4258 14.6504 13.1078 14.629 12.8031Z"
                                    fill="black" fill-opacity="0.75" />
                            </g>
                            <defs>
                                <clipPath id="clip0_905_2700">
                                    <rect width="16" height="16" fill="white" transform="translate(0 0.5)" />
                                </clipPath>
                            </defs>
                        </svg>
                        <div>
                            <h5>Contact Name</h5>
                            <p>'.$data->name.'</p>
                        </div>
                    </div>

                </div>
                <div class="pickup-details-modal-info px-5">
                    <div>
                        <h5>Phone Number</h5>
                        <input type="tel" placeholder="Enter your mobile number"  name="phone" value="'.$data->phone.'" class="form-control w-100 rounded-pill lh-lg" required>
                    </div>
                </div>
                <div class="modal-footer  mt-2">
                    <button type="submit" class="btn btn-success lh-lg w-100">Update</button>
                
                </div>'.form_close();
    }
    // public function update($id){
    //     $phone = $this->input->post('phone');  
    //     $data = $this->supportmodel->find_col('pickup','nickname,name,pincode',$id);
    //     $data1 = array('phone'=> $phone,'name'=> $data->nickname,'restered_name'=> $data->name,'pin'=> $data->pincode);  
    //     $data_json = json_encode($data1);
  
    //     $apiurl='https://track.delhivery.com/api/backend/clientwarehouse/edit/';
       
    //     $cond = "title IN ('Delhivery Dense','Delhivery Cargo','Delhivery Lite')";
    //     $api = $this->supportmodel->select_rows('b2b-partner','jwt','ASC',$cond);             
    //     foreach ($api as $api){
    //         $token = $api->jwt;
    //         $accesstoken = 'Bearer '.$token;
    //         $b2b = $this->curl_post($apiurl,$accesstoken,$data_json);
    //     }

    //     if($b2b['success']){
    //         $this->session->set_flashdata('error','Successfully Updated.');
    //         $this->session->set_flashdata('error_class','alert-success');        
    //         $this->supportmodel->update('pickup',array('phone'=>$phone),$id); 
    //     }
    //     else{
    //         $this->session->set_flashdata('error',$output['error'][0]);
    //         $this->session->set_flashdata('error_class','alert-success'); 
    //      }
    //     return redirect('warehouse/');  
    // }
    
    public function update($id){
        $phone = trim((string) $this->input->post('phone'));
        $userId = $this->session->userdata('login_id');
        $pickup = $this->db->where('id', (int) $id)
            ->where('login_id', $userId)
            ->where('status !=', 'Delete')
            ->get('pickup')->row();

        if (!$pickup) {
            $this->session->set_flashdata('error', 'Pickup point not found.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('warehouse/');
        }
        if (!preg_match('/^[0-9]{10}$/', $phone)) {
            $this->session->set_flashdata('error', 'Enter a valid 10 digit mobile number.');
            $this->session->set_flashdata('error_class', 'alert-danger');
            return redirect('warehouse/');
        }

        // Delhivery expects the warehouse details in the same field format used
        // when the pickup point is created. Sending only name/pin/phone fails.
        $data_json = json_encode(array(
            'phone' => $phone,
            'city' => $pickup->city,
            'name' => $pickup->nickname,
            'pin' => $pickup->pincode,
            'address' => $pickup->address,
            'country' => 'India',
            'registered_name' => $pickup->nickname,
            'return_address' => $pickup->address,
            'return_pin' => $pickup->pincode,
            'return_city' => $pickup->city,
            'return_state' => $pickup->state,
            'return_country' => 'India'
        ));

        $apiurl = 'https://track.delhivery.com/api/backend/clientwarehouse/edit/';
        $cond = "title IN ('Delhivery Dense','Delhivery Cargo','Delhivery Lite')";
        $partners = $this->supportmodel->select_rows('b2b-partner', 'jwt', 'ASC', $cond);
        $updated = false;
        $apiMessage = 'Delhivery did not confirm the mobile number update.';
        if (is_array($partners) || $partners instanceof Traversable) {
            foreach ($partners as $partner) {
                if (empty($partner->jwt)) continue;
                $response = $this->curl_post($apiurl, 'Bearer '.$partner->jwt, $data_json);
                if (is_array($response) && !empty($response['success'])) {
                    $updated = true;
                    break;
                }
                if (is_array($response)) {
                    foreach (array('message', 'detail', 'error', 'errors') as $key) {
                        if (!isset($response[$key]) || $response[$key] === '') continue;
                        $value = is_array($response[$key]) ? reset($response[$key]) : $response[$key];
                        if (is_scalar($value) && trim((string) $value) !== '') {
                            $apiMessage = trim((string) $value);
                            break;
                        }
                    }
                }
            }
        }

        if ($updated) {
            $this->supportmodel->update('pickup', array('phone' => $phone), $id);
            $this->session->set_flashdata('error', 'Successfully updated mobile number.');
            $this->session->set_flashdata('error_class', 'alert-success');
        } else {
            $this->session->set_flashdata('error', $apiMessage);
            $this->session->set_flashdata('error_class', 'alert-danger');
        }
        return redirect('warehouse/');  
    }  
    
    public function remove(){
        $id = $this->input->post('id');
         echo form_open("warehouse/delete/{$id}").'
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body text-center">
                <h4 class="mb-2">Do you really want to delete this record ?</h4>
                    <svg xmlns="http://www.w3.org/2000/svg" width="150" height="151" viewBox="0 0 132 133" fill="none">
                        <g clip-path="url(#clip0_905_4777)">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M46.5712 5.51449C46.5722 4.152 47.1138 2.84558 48.0771 1.882C49.0403 0.918424 50.3466 0.376434 51.7091 0.375L80.2954 0.375C81.6581 0.376092 82.9647 0.917924 83.9283 1.88153C84.8919 2.84513 85.4338 4.15175 85.4348 5.51449V9.71503H46.5712V5.51449ZM8.1063 12.9606H123.899C125.066 12.962 126.185 13.426 127.011 14.2511C127.836 15.0761 128.301 16.1947 128.303 17.3617V20.8322H3.70312V17.3617C3.70456 16.1946 4.16899 15.0757 4.9945 14.2505C5.82 13.4254 6.93914 12.9615 8.1063 12.9606ZM103.315 127.847C103.165 129.095 102.563 130.245 101.623 131.08C100.683 131.914 99.4693 132.375 98.2123 132.375H33.7924C32.5355 132.375 31.3223 131.914 30.3823 131.079C29.4423 130.245 28.8406 129.095 28.6911 127.847L17.5765 35.1954H114.428L103.315 127.847ZM123.899 31.9493H8.1063C6.93876 31.9483 5.81931 31.4841 4.99375 30.6585C4.16819 29.8329 3.70401 28.7134 3.70312 27.5459V24.0783H128.304V27.5459C128.303 28.7133 127.838 29.8325 127.013 30.6581C126.187 31.4836 125.068 31.9479 123.9 31.9493H123.899ZM84.1883 117.487C84.1488 117.916 84.2808 118.342 84.5555 118.673C84.8301 119.005 85.2249 119.213 85.6532 119.254C85.7037 119.258 85.7544 119.26 85.8051 119.259C86.2096 119.259 86.5995 119.108 86.8983 118.835C87.1971 118.562 87.3832 118.188 87.4203 117.785L93.6609 50.0833C93.6811 49.871 93.6592 49.6568 93.5965 49.4529C93.5339 49.2491 93.4316 49.0596 93.2956 48.8953C93.1596 48.7311 92.9925 48.5953 92.8039 48.4957C92.6153 48.396 92.4089 48.3346 92.1966 48.3149C91.9842 48.2952 91.7701 48.3175 91.5664 48.3807C91.3627 48.4438 91.1734 48.5465 91.0095 48.6829C90.8455 48.8193 90.7101 48.9867 90.6109 49.1755C90.5117 49.3643 90.4508 49.5708 90.4315 49.7832L84.1883 117.487ZM38.3451 50.0831L44.5857 117.785C44.6223 118.187 44.8081 118.562 45.1067 118.835C45.4054 119.108 45.7952 119.259 46.1996 119.259C46.2503 119.26 46.301 119.258 46.3515 119.253C46.78 119.213 47.1752 119.005 47.4501 118.674C47.725 118.342 47.8572 117.916 47.8177 117.487L41.5745 49.783C41.5552 49.5706 41.4943 49.364 41.3951 49.1752C41.2959 48.9864 41.1605 48.819 40.9965 48.6826C40.8326 48.5463 40.6433 48.4435 40.4396 48.3804C40.2359 48.3172 40.0218 48.2949 39.8094 48.3146C39.5971 48.3344 39.3907 48.3958 39.2021 48.4954C39.0135 48.595 38.8464 48.7308 38.7104 48.8951C38.5744 49.0594 38.4721 49.2488 38.4095 49.4527C38.3468 49.6565 38.3249 49.8707 38.3451 50.0831ZM64.3788 117.871C64.3947 118.291 64.5726 118.689 64.8753 118.98C65.1779 119.272 65.5817 119.434 66.0018 119.434C66.422 119.434 66.8258 119.272 67.1284 118.98C67.4311 118.689 67.609 118.291 67.6249 117.871V49.6994C67.6331 49.4811 67.5973 49.2634 67.5194 49.0593C67.4416 48.8552 67.3234 48.6688 67.1718 48.5115C67.0203 48.3541 66.8386 48.2289 66.6376 48.1434C66.4365 48.0579 66.2203 48.0138 66.0018 48.0138C65.7834 48.0138 65.5672 48.0579 65.3661 48.1434C65.1651 48.2289 64.9834 48.3541 64.8318 48.5115C64.6803 48.6688 64.5621 48.8552 64.4842 49.0593C64.4064 49.2634 64.3705 49.4811 64.3788 49.6994V117.871Z"
                                fill="url(#paint0_linear_905_4777)" />
                        </g>
                        <defs>
                            <linearGradient id="paint0_linear_905_4777" x1="66.0035" y1="0.375" x2="66.0035"
                                y2="132.375" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#7939CC" />
                                <stop offset="1" stop-color="#CB181A" />
                            </linearGradient>
                            <clipPath id="clip0_905_4777">
                                <rect width="132" height="132" fill="white" transform="translate(0 0.375)" />
                            </clipPath>
                        </defs>
                    </svg>

                </div>
                <div class="bordertop-delete-modal">

                </div>

                <div class="modal-footer d-block gap-4 text-center m-auto mt-2">
                    <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Confirm</button>
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Cancel</button>
                </div>'.form_close();
    }
    
    public function delete($id) {
        //echo $id; die()
        $post['status'] = 'delete';
        $this->supportmodel->update('pickup',$post,$id);
        $this->session->set_flashdata('error','Successfully Deleted.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('warehouse/'); 
    }
    
    public function onoff() {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $this->supportmodel->update('pickup',array('status'=>$status),$id);
        $this->session->set_flashdata('error','Successfully Updated.');
        $this->session->set_flashdata('error_class','alert-success');
        return redirect('warehouse/');
    } 
    public function vendor_check() {
        $nickname = $this->input->post('nickname');
        $num = $this->supportmodel->getRows('pickup',array('nickname'=>$nickname));
        if($num==0){echo '1';}
        else{echo 0;}
    }
 }