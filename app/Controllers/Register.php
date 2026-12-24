 <?php
class Register extends CI_Controller{
    function __construct() {
        parent::__construct();
        $this->load->model('usermodel');  
        $this->load->model('admin/supportmodel');  
        $this->wconfig = $this->supportmodel->find_col('config','oauth2_client_id',1); 
    }
    public function rand_string( $length ) {
        $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        return substr(str_shuffle($chars),0,$length);
    }
    
    public function signup() {
        return redirect('register/'); 
    }

    public function index($code=''){       
        $this->session->userdata('otp');
        if(!empty($code)){ $this->session->set_userdata('code',$code);} 
        $page_title ='Sign Up';
        if($this->session->userdata('login_id')){ return redirect('dashboard'); }
        $this->load->view('head', ['page_title'=>$page_title,'body'=> 'bg-dark']);
        $data['data'] = $this->supportmodel->find_col('config','logo',1);  
        $this->load->view('register',$data);  
        $this->load->view('footer1');   
    }
     
    public function insert(){
        $this->load->helper('email_configuration');
        $post= $this->input->post();  
        $wconfig = $this->supportmodel->find_col('config','website,logo,uprefix,sms_header,sms_key,whatsapp,email,password,company',1);  
        unset($post['submit1']);unset($post['terms']); unset($post['otp']);  
        $post['status']=1;
        $u = $this->usermodel->username()+1; 
        $username = $wconfig->uprefix.$u;
        if($this->session->userdata('code')){
           $cnum = $this->supportmodel->getRows('registration',array('username'=>$this->session->userdata('code')));    
           $post['code']= $this->session->userdata('code');
           if($cum>0){ $post['earn'] = 2; }            
        }   
    
        // Generate Customer Code

        $this->db->select_max('code');
        $query = $this->db->get('registration');
        $row_code = $query->row();

        if(!empty($row_code->code)){
            $new_code = $row_code->code + 1;
        }
        else{
            $new_code = 32987001;
        }
        
        $post['code']= $new_code; 
        
        $post['username']= $username;  
        $post['password']= $password = $this->rand_string(8); 
        $post['date'] = date('Y-m-d h:i:s');
        $email = $this->input->post('email');
        $login_id= $this->usermodel->insert($post);
        if($login_id){             
            $this->session->unset_userdata('code'); 
            $this->session->unset_userdata('otp'); 
            if(array_key_exists("code",$post) && $post['code']=='WLCM'){
                $data = [
                     'login_id' => $login_id,
                     'transaction' => $post['code'],
                     'order_id' => '',
                     'amount' => 100,
                     'reason' => 'Cashback For New Signup',
                     'status' => 'Confirm',
                     'add_by' => 'Self',
                     'date' =>date('Y-m-d H:i:s')
                    ];
                    $this->supportmodel->insert('wallet', $data);  
            }
            
            ///----------sms --------------/// 
            if(!empty($wconfig->sms_key)){         
              $api_key = $wconfig->sms_key;
              $contacts =  $post['phone'];
              $from = $wconfig->sms_header;
              $text = 'Greetings from '.$wconfig->company.'.  Username for your account: '.$username.' and password: '.$password.'. '. base_url();
              $sms_text = urlencode($text);
              $api_url = "http://sms.hitechsms.com/app/smsapi/index.php?key=".$api_key."&campaign=0&routeid=33&type=text&contacts=".$contacts."&senderid=".$from."&msg=".$sms_text."&template_id=1207168777461754708";
              $response = file_get_contents($api_url);
            }
            if(!empty($wconfig->whatsapp)){  
            ////---------------whats notification----------------//              
              $params = array('phone'=> '+91'. $post['phone'],'username'=> $username,'name'=> $post['first']);
              $data_json = json_encode($params); 
              $wurl = $wconfig->whatsapp;
              $output = $this->curl_post($wurl, '', $data_json);
            }  
            ///-------email-----------//
             if(!empty($wconfig->email)){  
              $mailOptions = [];
              $logoPath = FCPATH.'uploads/profile/'.basename((string) $wconfig->logo);
              $mailLogo = base_url('uploads/profile/'.rawurlencode(basename((string) $wconfig->logo)));
              if (is_file($logoPath) && is_readable($logoPath)) {
                  $mailOptions['inline_attachments']['registration_logo'] = $logoPath;
                  $mailLogo = 'cid:registration_logo';
              }
              $this->load->library('registration_login');
              $mailLoginUrl = html_escape($this->registration_login->create_url($login_id, $password));
              $htmlContent = '<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head> 
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="x-apple-disable-message-reformatting">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title></title>  
    <style type="text/css">
      @media only screen and (min-width: 620px) {
  .u-row {
    width: 600px !important;
  }
  .u-row .u-col {
    vertical-align: top;
  }

  .u-row .u-col-100 {
    width: 600px !important;
  }
}

@media (max-width: 620px) {
  .u-row-container {
    max-width: 100% !important;
    padding-left: 0px !important;
    padding-right: 0px !important;
  }
  .u-row .u-col {
    min-width: 320px !important;
    max-width: 100% !important;
    display: block !important;
  }
  .u-row {
    width: calc(100% - 40px) !important;
  }
  .u-col {
    width: 100% !important;
  }
  .u-col > div {
    margin: 0 auto;
  }
}
body {
  margin: 0;
  padding: 0;
}

table,
tr,
td {
  vertical-align: top;
  border-collapse: collapse;
}

p {
  margin: 0;
}

.ie-container table,
.mso-container table {
  table-layout: fixed;
}

* {
  line-height: inherit;
}

a[x-apple-data-detectors="true"] {
  color: inherit !important;
  text-decoration: none !important;
}

@media (max-width: 480px) {
  .hide-mobile {
    max-height: 0px;
    overflow: hidden;
    display: none !important;
  }

}
table, td { color: #000000; } a { color: #0000ee; text-decoration: underline; } @media (max-width: 480px) { #u_content_image_1 .v-src-width { width: auto !important; } #u_content_image_1 .v-src-max-width { max-width: 44% !important; } #u_content_heading_2 .v-container-padding-padding { padding: 50px 22px 10px !important; } #u_content_heading_2 .v-text-align { text-align: left !important; } #u_content_text_2 .v-container-padding-padding { padding: 10px 22px !important; } #u_content_text_3 .v-container-padding-padding { padding: 10px 22px 60px !important; } #u_content_menu_2 .v-padding { padding: 6px 20px !important; } }
    </style>
  
<link href="https://fonts.googleapis.com/css?family=Lato:400,700&display=swap" rel="stylesheet" type="text/css"><link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700&display=swap" rel="stylesheet" type="text/css">
</head>

<body class="clean-body u_body" style="margin: 0;padding: 0;-webkit-text-size-adjust: 100%;background-color: #f1f1f1;color: #000000">
   <table style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;min-width: 320px;Margin: 0 auto;background-color: #f1f1f1;width:100%" cellpadding="0" cellspacing="0">
  <tbody>
  <tr style="vertical-align: top">
    <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top">
   <div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #000000;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
      <div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
  <div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">
  
<table id="u_content_image_1" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 10px 20px 33px;font-family:arial,helvetica,sans-serif;" align="left">
        
<table width="100%" cellpadding="0" cellspacing="0" border="0">
  <tr>
    <td class="v-text-align" style="padding-right: 0px;padding-left: 0px;" align="left">
      <a href="'.$wconfig->website.'" target="_blank">
        <img align="left" border="0" src="'.html_escape($mailLogo).'" alt="Logo" title="Logo" style="outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;clear: both;display: inline-block !important;border: none;height: auto;float: none;width: 31%;max-width: 172.67px;" width="172.67" class="v-src-width v-src-max-width"/>
      </a>
    </td>
  </tr>
</table>
      </td>
    </tr>
  </tbody>
</table></div>
  </div>
</div> 
    </div>
  </div>
</div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #ffffff;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
    
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
<div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">
  
<table id="u_content_heading_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:50px 44px 10px;font-family:arial,helvetica,sans-serif;" align="left">
        
  <h1 class="v-text-align" style="margin: 0px; color: #333333; line-height: 140%; text-align: left; word-wrap: break-word; font-weight: normal; font-family: Lato,sans-serif; font-size: 20px;">
    <strong>Dear '.$post['first'].',</strong>
  </h1>
      </td>
    </tr>
  </tbody>
</table>

<table id="u_content_text_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px 44px;font-family:arial,helvetica,sans-serif;" align="left">
        
  <div class="v-text-align" style="line-height: 170%; text-align: left; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 170%;"><span style="font-family: Lato, sans-serif; font-size: 18px; line-height: 30.6px;">Thank you for joining <strong>'.$wconfig->company.'</strong> and thousands of sellers that have switched to simpler shipping!</span></p>
<p style="font-size: 14px; line-height: 170%;">&nbsp;</p>
<p style="font-size: 14px; line-height: 170%; text-align: center;"><span style="color: #000000; font-size: 22px; line-height: 37.4px; font-family: arial black, avant garde, arial;"><strong><span style="line-height: 37.4px; font-size: 22px;">Your New Account</span></strong></span></p>
<p style="font-size: 14px; line-height: 170%; text-align: center;"><span style="color: #000000; font-size: 18px; line-height: 30.6px; font-family: Lato, sans-serif;"><strong><span style="line-height: 30.6px; font-size: 18px;">UserId : '.$username.'</span></strong></span></p>
<p style="font-size: 14px; line-height: 170%; text-align: center;"><span style="color: #000000; font-size: 18px; line-height: 30.6px; font-family: Lato, sans-serif;"><strong><span style="line-height: 30.6px; font-size: 18px;">Passwor: '.$password.'</span></strong></span></p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
<table style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:arial,helvetica,sans-serif;" align="left">
        
<div class="v-text-align" align="center"> 
    <a href="'.$mailLoginUrl.'" target="_blank" style="box-sizing: border-box;display: inline-block;font-family:arial,helvetica,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #674afe; border-radius: 25px;-webkit-border-radius: 25px; -moz-border-radius: 25px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
      <span class="v-padding" style="display:block;padding:15px 20px;line-height:120%;"><span style="font-size: 14px; line-height: 16.8px;">LOGIN INTO YOUR ACCOUNT</span></span>
    </a>
</div>
      </td>
    </tr>
  </tbody>
</table>
<table id="u_content_text_3" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px 44px 60px;font-family:arial,helvetica,sans-serif;" align="left">
  <div class="v-text-align" style="line-height: 140%; text-align: left; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 140%;"><span style="font-family: Lato, sans-serif; font-size: 18px; line-height: 25.2px;">Ship at the lowest rates, increase your business reach, and also enjoy &nbsp;additional features that make shipping a hassle-free experience.</span></p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #525254;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
      
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
  <div style="padding: 0px;">
<table id="u_content_menu_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 10px;font-family:arial,helvetica,sans-serif;" align="left">
<div class="menu" style="text-align:center">
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    24500+ Pincodes
  </span>  
    <span style="padding:10px 10px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding hide-mobile">
      |
    </span>
  
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    Early COD
  </span>
    <span style="padding:10px 10px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding hide-mobile">
      |
    </span> 
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    Multiple Partners
  </span>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #000000;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
     
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
 <div style="padding: 0px;">
  
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:32px 10px 0px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #ffffff; line-height: 140%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 140%;"><span style="font-size: 18px; line-height: 25.2px;"><strong>'.$wconfig->company.'</strong></span></p>
  </div>
      </td>
    </tr>
  </tbody>
</table>

<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #b0b1b4; line-height: 180%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 180%;">801, 8th Floor KLJ Tower,</p>
<p style="font-size: 14px; line-height: 180%;">Netaji Subhash Palace Pitampura, Delhi 110034</p>
  </div>

      </td>
    </tr>
  </tbody>
</table>
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:0px 10px 13px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #b0b1b4; line-height: 180%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 180%;">&copy; '.date('Y').' All Rights Reserved</p>
  </div>      </td>
    </tr>
  </tbody>
</table>
</div> 
  </div>
</div> 
    </div>
  </div>
</div>

  </td>
  </tr>
  </tbody>
  </table> 
</body>
</html>
';
if (!send_configured_email($email, 'Registration Confirmation ', $htmlContent, $mailOptions)) {
                  log_message('error', 'Registration confirmation email failed for customer ID '.(int) $login_id);
              }   
             }
               echo 1;
           } 
           else { echo 0;  }
   }
  
    public function terms_conditions(){
       $page_title ='Terms and Conditions';        
       $this->load->view('head', ['page_title'=>$page_title,'body'=> '']);
       $data = $this->supportmodel->show_condition('terms','ASC',array('category'=>'Terms and Conditions'));
       $this->load->view('terms', ['data'=>$data]);   
       $this->load->view('footer1');        
    }
      
    public function saveUserData() {
        $postData = json_decode($this->input->post('userData'));        
        $email = $postData->email;
        $login_id = $this->usermodel->checkUser($email);
        if($login_id){
            $this->supportmodel->update('registration',array('oauth_provider'=>'google','oauth_uid'=>$postData->id),$login_id);
            $this->session->set_userdata('login_id',$login_id);    
             echo $login_id;
        }
        else {
            $this->session->set_flashdata('error','Email Id is not register with us');
            $this->session->set_flashdata('error_class','alert-danger');
            echo 0;
        } 
    }
    
    public function saveUserData1() {
        $this->load->helper('email_configuration');
        $email = $this->input->post('email');         
        $login_id = $this->usermodel->checkUser($email);
        $wconfig = $this->supportmodel->find_col('config','website,logo,uprefix,sms_header,sms_key,whatsapp,email,password,company',1);  
       
        if($login_id){
            $this->session->set_userdata('login_id',$login_id);    
             echo 1;
        }
        else {
            $post['oauth_provider'] ='google';
            $post['oauth_uid'] =$this->input->post('oauth_uid');
            $post['email'] = $this->input->post('email');
            $post['first'] = $this->input->post('first');
            $post['last'] = $this->input->post('last');
            $post['type'] = $this->input->post('type');
            $post['status']=1;
            $u = $this->usermodel->username()+1;
            $post['username']= $username = $wconfig->uprefix.$u;
            $post['password']= $password = $this->rand_string(8); 
            $post['date'] = date('Y-m-d h:i:s');
            $login_id= $this->usermodel->insert($post);
           if($login_id){
            if(!empty($wconfig->email)){  
              $mailOptions = [];
              $logoPath = FCPATH.'uploads/profile/'.basename((string) $wconfig->logo);
              $mailLogo = base_url('uploads/profile/'.rawurlencode(basename((string) $wconfig->logo)));
              if (is_file($logoPath) && is_readable($logoPath)) {
                  $mailOptions['inline_attachments']['registration_logo'] = $logoPath;
                  $mailLogo = 'cid:registration_logo';
              }
              $this->load->library('registration_login');
              $mailLoginUrl = html_escape($this->registration_login->create_url($login_id, $password));
              $htmlContent = '<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head> 
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="x-apple-disable-message-reformatting">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title></title>  
    <style type="text/css">
      @media only screen and (min-width: 620px) {
  .u-row {
    width: 600px !important;
  }
  .u-row .u-col {
    vertical-align: top;
  }

  .u-row .u-col-100 {
    width: 600px !important;
  }
}

@media (max-width: 620px) {
  .u-row-container {
    max-width: 100% !important;
    padding-left: 0px !important;
    padding-right: 0px !important;
  }
  .u-row .u-col {
    min-width: 320px !important;
    max-width: 100% !important;
    display: block !important;
  }
  .u-row {
    width: calc(100% - 40px) !important;
  }
  .u-col {
    width: 100% !important;
  }
  .u-col > div {
    margin: 0 auto;
  }
}
body {
  margin: 0;
  padding: 0;
}

table,
tr,
td {
  vertical-align: top;
  border-collapse: collapse;
}

p {
  margin: 0;
}

.ie-container table,
.mso-container table {
  table-layout: fixed;
}

* {
  line-height: inherit;
}

a[x-apple-data-detectors="true"] {
  color: inherit !important;
  text-decoration: none !important;
}

@media (max-width: 480px) {
  .hide-mobile {
    max-height: 0px;
    overflow: hidden;
    display: none !important;
  }

}
table, td { color: #000000; } a { color: #0000ee; text-decoration: underline; } @media (max-width: 480px) { #u_content_image_1 .v-src-width { width: auto !important; } #u_content_image_1 .v-src-max-width { max-width: 44% !important; } #u_content_heading_2 .v-container-padding-padding { padding: 50px 22px 10px !important; } #u_content_heading_2 .v-text-align { text-align: left !important; } #u_content_text_2 .v-container-padding-padding { padding: 10px 22px !important; } #u_content_text_3 .v-container-padding-padding { padding: 10px 22px 60px !important; } #u_content_menu_2 .v-padding { padding: 6px 20px !important; } }
    </style>
  
<link href="https://fonts.googleapis.com/css?family=Lato:400,700&display=swap" rel="stylesheet" type="text/css"><link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700&display=swap" rel="stylesheet" type="text/css">
</head>

<body class="clean-body u_body" style="margin: 0;padding: 0;-webkit-text-size-adjust: 100%;background-color: #f1f1f1;color: #000000">
   <table style="border-collapse: collapse;table-layout: fixed;border-spacing: 0;mso-table-lspace: 0pt;mso-table-rspace: 0pt;vertical-align: top;min-width: 320px;Margin: 0 auto;background-color: #f1f1f1;width:100%" cellpadding="0" cellspacing="0">
  <tbody>
  <tr style="vertical-align: top">
    <td style="word-break: break-word;border-collapse: collapse !important;vertical-align: top">
   <div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #000000;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
      <div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
  <div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">
  
<table id="u_content_image_1" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 10px 20px 33px;font-family:arial,helvetica,sans-serif;" align="left">
        
<table width="100%" cellpadding="0" cellspacing="0" border="0">
  <tr>
    <td class="v-text-align" style="padding-right: 0px;padding-left: 0px;" align="left">
      <a href="'.$wconfig->website.'" target="_blank">
        <img align="left" border="0" src="'.html_escape($mailLogo).'" alt="Logo" title="Logo" style="outline: none;text-decoration: none;-ms-interpolation-mode: bicubic;clear: both;display: inline-block !important;border: none;height: auto;float: none;width: 31%;max-width: 172.67px;" width="172.67" class="v-src-width v-src-max-width"/>
      </a>
    </td>
  </tr>
</table>
      </td>
    </tr>
  </tbody>
</table></div>
  </div>
</div> 
    </div>
  </div>
</div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #ffffff;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
    
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
<div style="padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;">
  
<table id="u_content_heading_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:50px 44px 10px;font-family:arial,helvetica,sans-serif;" align="left">
        
  <h1 class="v-text-align" style="margin: 0px; color: #333333; line-height: 140%; text-align: left; word-wrap: break-word; font-weight: normal; font-family: Lato,sans-serif; font-size: 20px;">
    <strong>Dear '.$post['first'].',</strong>
  </h1>
      </td>
    </tr>
  </tbody>
</table>

<table id="u_content_text_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px 44px;font-family:arial,helvetica,sans-serif;" align="left">
        
  <div class="v-text-align" style="line-height: 170%; text-align: left; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 170%;"><span style="font-family: Lato, sans-serif; font-size: 18px; line-height: 30.6px;">Thank you for joining <strong>'.$wconfig->company.'</strong> and thousands of sellers that have switched to simpler shipping!</span></p>
<p style="font-size: 14px; line-height: 170%;">&nbsp;</p>
<p style="font-size: 14px; line-height: 170%; text-align: center;"><span style="color: #000000; font-size: 22px; line-height: 37.4px; font-family: arial black, avant garde, arial;"><strong><span style="line-height: 37.4px; font-size: 22px;">Your New Account</span></strong></span></p>
<p style="font-size: 14px; line-height: 170%; text-align: center;"><span style="color: #000000; font-size: 18px; line-height: 30.6px; font-family: Lato, sans-serif;"><strong><span style="line-height: 30.6px; font-size: 18px;">UserId : '.$username.'</span></strong></span></p>
<p style="font-size: 14px; line-height: 170%; text-align: center;"><span style="color: #000000; font-size: 18px; line-height: 30.6px; font-family: Lato, sans-serif;"><strong><span style="line-height: 30.6px; font-size: 18px;">Passwor: '.$password.'</span></strong></span></p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
<table style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:arial,helvetica,sans-serif;" align="left">
        
<div class="v-text-align" align="center"> 
    <a href="'.$mailLoginUrl.'" target="_blank" style="box-sizing: border-box;display: inline-block;font-family:arial,helvetica,sans-serif;text-decoration: none;-webkit-text-size-adjust: none;text-align: center;color: #FFFFFF; background-color: #674afe; border-radius: 25px;-webkit-border-radius: 25px; -moz-border-radius: 25px; width:auto; max-width:100%; overflow-wrap: break-word; word-break: break-word; word-wrap:break-word; mso-border-alt: none;">
      <span class="v-padding" style="display:block;padding:15px 20px;line-height:120%;"><span style="font-size: 14px; line-height: 16.8px;">LOGIN INTO YOUR ACCOUNT</span></span>
    </a>
</div>
      </td>
    </tr>
  </tbody>
</table>
<table id="u_content_text_3" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px 44px 60px;font-family:arial,helvetica,sans-serif;" align="left">
  <div class="v-text-align" style="line-height: 140%; text-align: left; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 140%;"><span style="font-family: Lato, sans-serif; font-size: 18px; line-height: 25.2px;">Ship at the lowest rates, increase your business reach, and also enjoy &nbsp;additional features that make shipping a hassle-free experience.</span></p>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #525254;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
      
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
  <div style="padding: 0px;">
<table id="u_content_menu_2" style="font-family:arial,helvetica,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:20px 10px;font-family:arial,helvetica,sans-serif;" align="left">
<div class="menu" style="text-align:center">
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    24500+ Pincodes
  </span>  
    <span style="padding:10px 10px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding hide-mobile">
      |
    </span>
  
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    Early COD
  </span>
    <span style="padding:10px 10px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding hide-mobile">
      |
    </span> 
  <span style="padding:10px 20px;display:inline-block;color:#ffffff;font-family:Open Sans,sans-serif;font-size:17px" class="v-padding">
    Multiple Partners
  </span>
  </div>
      </td>
    </tr>
  </tbody>
</table>
</div>
  </div>
</div>
    </div>
  </div>
</div>
<div class="u-row-container" style="padding: 0px;background-color: transparent">
  <div class="u-row" style="Margin: 0 auto;min-width: 320px;max-width: 600px;overflow-wrap: break-word;word-wrap: break-word;word-break: break-word;background-color: #000000;">
    <div style="border-collapse: collapse;display: table;width: 100%;background-color: transparent;">
     
<div class="u-col u-col-100" style="max-width: 320px;min-width: 600px;display: table-cell;vertical-align: top;">
  <div style="width: 100% !important;">
 <div style="padding: 0px;">
  
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:32px 10px 0px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #ffffff; line-height: 140%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 140%;"><span style="font-size: 18px; line-height: 25.2px;"><strong>'.$wconfig->company.'</strong></span></p>
  </div>
      </td>
    </tr>
  </tbody>
</table>

<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:10px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #b0b1b4; line-height: 180%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 180%;">801, 8th Floor KLJ Tower,</p>
<p style="font-size: 14px; line-height: 180%;">Netaji Subhash Palace Pitampura, Delhi 110034</p>
  </div>

      </td>
    </tr>
  </tbody>
</table>
<table style="font-family:Montserrat,sans-serif;" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
  <tbody>
    <tr>
      <td class="v-container-padding-padding" style="overflow-wrap:break-word;word-break:break-word;padding:0px 10px 13px;font-family:Montserrat,sans-serif;" align="left">
        
  <div style="color: #b0b1b4; line-height: 180%; text-align: center; word-wrap: break-word;">
    <p style="font-size: 14px; line-height: 180%;">&copy; '.date('Y').' All Rights Reserved</p>
  </div>      </td>
    </tr>
  </tbody>
</table>
</div> 
  </div>
</div> 
    </div>
  </div>
</div>

  </td>
  </tr>
  </tbody>
  </table> 
</body>
</html>
';
if (!send_configured_email($email, 'Registration Confirmation ', $htmlContent, $mailOptions)) {
                  log_message('error', 'Registration confirmation email failed for customer ID '.(int) $login_id);
              }   
             }
             $this->session->set_userdata('login_id',$login_id);    
             echo 1; 
           } 
           else {  echo 0; }            
        } 
    }
    
    public function otp() {
        $contacts  = $this->input->post('phone');
        $num = $this->supportmodel->getRows('registration',array('phone'=>$contacts));
        $otp =  mt_rand(100000, 999999);
        $wconfig = $this->supportmodel->find_col('config','sms_header,sms_key,company',1);  
       if($num==0){  
          if(!empty($wconfig->sms_key)){     
          $api_key = $wconfig->sms_key;
          $from = $wconfig->sms_header;
          $text = 'Welcome to '.$wconfig->company.'.  Your verification code is '.$otp;
          $sms_text = urlencode($text);
          $api_url = "http://sms.hitechsms.com/app/smsapi/index.php?key=".$api_key."&campaign=0&routeid=33&type=text&contacts=".$contacts."&senderid=".$from."&msg=".$sms_text."&template_id=1207168777427633100";
          $response = file_get_contents( $api_url);
          }
          $this->session->set_userdata('otp',$otp);           
          echo $otp;
        }
        else { echo 0;}         
    }
      public function otp1() {
        $contacts  = $this->input->post('phone');
        $num = $this->supportmodel->getRows('registration',array('phone'=>$contacts));
         $wconfig = $this->supportmodel->find_col('config','sms_header,sms_key,company',1);  
       
        if($num==0){
          $otp =  mt_rand(100000, 999999);
          if(!empty($wconfig->sms_key)){     
          $api_key = $wconfig->sms_key;
          $from = $wconfig->sms_header;
          $text = 'Welcome to '.$wconfig->company.'.  Your verification code is '.$otp;
          $sms_text = urlencode($text);
          $api_url = "http://sms.hitechsms.com/app/smsapi/index.php?key=".$api_key."&campaign=0&routeid=33&type=text&contacts=".$contacts."&senderid=".$from."&msg=".$sms_text."&template_id=1207168777427633100";
          $response = file_get_contents( $api_url);
          }
          echo $otp;
        }
        else { echo 0;}         
    }
    
    public function otp_check() {
        $otp = $this->input->post('otp');
        $otp1 = $this->session->userdata('otp');  
        if($otp==$otp1){echo 1;}
        else { echo 0;}
    }   
    public function phone() {
        $contacts  = $this->input->post('phone');
        $num = $this->supportmodel->getRows('registration',array('phone'=>$contacts));
        if($num==0){   echo 1; }
        else { echo 0;}         
    }
    public function email() {
        $email  = $this->input->post('email');
        $num = $this->supportmodel->getRows('registration',array('email'=>$email));
        if($num==0){  echo 1; }
        else { echo 0;}         
    }
    public function company() {
        $company  = $this->input->post('company');
        $num = $this->supportmodel->getRows('registration',array('company'=>$company));
        if($num==0){   echo 1; }
        else { echo 0;}         
    }
    
    public function curl_post($url,$accesstoken,$data_json,$htoken='') {
        $header = array();
        $header[] = 'Content-type: application/json';
        $header[] = 'Accept: application/json';
        if(!empty($accesstoken)){ $header[] = 'Authorization:'.$accesstoken; }
         if(!empty($htoken)){ $header[] = $htoken; }  
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,$data_json);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response  = curl_exec($ch);
        return  json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $response), true );         
    }    
}