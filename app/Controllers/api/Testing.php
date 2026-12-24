<?php
    include("Apic.php");
    use Restserver\Libraries\REST_Controller;

    class Testing extends Common{
        function __construct() {
            parent::__construct();
        }
        
        public function ndr_exception_get(){
            
            $condition = "panel like '%Bluedart%' and status='Complete'";
            $data = $this->supportmodel->select_rows('order_waybills','login_id,lrnum,waybills,panel,d_mode,topay,ftopay','asc' ,$condition);  
             foreach ($data as $order){
                $api =$this->supportmodel->search_col('b2b-partner','username,password,jwt',array('title'=>$order->panel));  
                $url = 'https://api.bluedart.com/servlet/RoutingServlet?handler=tnt&action=custawbquery&loginid=BOM93254&awb=awb&numbers='.$order->lrnum.'&format=json&lickey=urguig2prhposn0tnpqnjjeroortgvn9&verno=1&scan=1';
                $htoken = "JWTToken: ".$api->jwt;
                $fetch = $this->curl_get($url,'',$htoken);
                echo '<pre>';
                print_r($fetch);
                // if(!empty($fetch) && array_key_exists("Shipment",$fetch['ShipmentData'])){
                //     $output = $fetch['ShipmentData']['Shipment'][0];
                    
                    
                    
                // }
            }
            
        }
    
    
    }