<?php
include 'Secure.php';

class DtdcPrice extends Secure
{
    // public function index()
    // {
    //     if (!in_array('View Matrix', $GLOBALS['permission'])) return redirect('admin/login/dashboard');
    //     if (!in_array($this->input->method(), ['get', 'head'])) {
    //         show_error('This rate card is read-only.', 405);
    //         return;
    //     }
    //     $rows = $this->db->order_by('id', 'ASC')->get('dtdc_rate_card')->result();
    //     $groups = ['DOX/Parcel'=>[], 'SFC'=>[]];
    //     foreach ($rows as $row) $groups[$row->service][] = $row;
    //     $this->load->view('admin/header', ['page_title'=>'DTDC Price']);
    //     $this->load->view('admin/dtdc_price', ['groups'=>$groups]);
    //     $this->load->view('admin/footer');
    // }
    
         public function index()
            {
                if (!in_array('View Matrix', $GLOBALS['permission'])) return redirect('admin/login/dashboard');
                if (!in_array($this->input->method(), ['get', 'head'])) {
                    show_error('This rate card is read-only.', 405);
                    return;
                }
                $this->load->view('admin/header', ['page_title'=>'DTDC Price']);
                $this->load->view('admin/dtdc_price_coming_soon');
                $this->load->view('admin/footer');
            }
}
