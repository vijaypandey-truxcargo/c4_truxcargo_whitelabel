<?php include 'Secure.php';
class Notification extends Secure{
    function __construct() {
        parent::__construct();       
    }
    public function index(){   
        $data = $this->supportmodel->search('notification',"login_id='14'",'DESC');
        $webNotificationPayload['title'] = $data->title;
        $webNotificationPayload['body'] = $data->message;
        $webNotificationPayload['icon'] = 'https://truxcargo.com/favicon.ico';
        $webNotificationPayload['image'] = base_url('uploads/notification/').$data->image;
        $webNotificationPayload['url'] = $data->link;
        echo json_encode($webNotificationPayload);
        exit();
    }     
}