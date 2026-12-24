<?php  
include("Common.php");
 class Easyecom extends Common{
     function __construct() {
        parent::__construct(); 
     }
    public function label($tracking_no) {
        if(!empty($tracking_no)){
            $create_url='';
            $b2c = $this->supportmodel->getRows('b2c_waybills',array('waybill'=>$tracking_no));
            if($b2c){
                $b2c_data = $this->supportmodel->search_col('b2c_waybills','ship_with',array('waybill'=>$tracking_no));
                $partner = $this->supportmodel->find_col('partner','partner,client',$b2c_data->ship_with);
                $url=base_url('api/ship/b2cslip'); 
                $data_json = json_encode(array('tracking_id'=>$tracking_no));
                if(strpos($partner->partner, 'Shree Maruti')!==false || strpos($partner->client, 'Intargos')!==false || strpos($partner->partner, 'DTDC')!==false){
                    $output = $this->curl_post($url, '',$data_json); 
                  
                    if(strpos($partner->partner, 'DTDC')!==false){  $file = "data:application/pdf;base64,".$output['data']['data'][0];}
                    else {  $file = $output['data']['data'];}
                  
                    header('Content-Description: File Transfer');
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename='.$tracking_no.'.pdf');
                    header('Content-Transfer-Encoding: binary');
                    header('Expires: 0');
                    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
                    header('Pragma: public');
                    header('Content-Length: ' . filesize($file));
                    ob_clean();
                    flush();
                    readfile($file);
                }
                else{
                   $url =$this->wconfig->website.'/easyecom/label_b2c.php?tracking_id='.$tracking_no;
                    $this->curl_get($url,'');
                    $file = $this->wconfig->website."/easyecom/b2c/".$tracking_no.".pdf";
                    header('Content-Description: File Transfer');
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename='.basename($file));
                    header('Content-Transfer-Encoding: binary');
                    header('Expires: 0');
                    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
                    header('Pragma: public');
                    header('Content-Length: ' . filesize($file));
                    ob_clean();
                    flush();
                    readfile($file); 
                }
            }
            else{
                $b2b = $this->supportmodel->getRows('order_waybills',array('lrnum'=>$tracking_no));
                if($b2b){
                    $url =$this->wconfig->website.'/easyecom/label_b2b.php?tracking_id='.$tracking_no;
                    $this->curl_get($url,'');
                    $file = $this->wconfig->website."/easyecom/b2b/".$tracking_no.".pdf";
                    header('Content-Description: File Transfer');
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename='.basename($file));
                    header('Content-Transfer-Encoding: binary');
                    header('Expires: 0');
                    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
                    header('Pragma: public');
                    header('Content-Length: ' . filesize($file));
                    ob_clean();
                    flush();
                    readfile($file);
                }
                else{ echo 'Wrong Tracking No.';}
            }            
        }
        else { echo 'Wrong Tracking No.';  }       
    }
 }