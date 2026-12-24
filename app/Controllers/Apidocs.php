<?php include("Secure.php");
class Apidocs extends Secure{
    function __construct() {   parent::__construct(); }
    
    public function api(){ 
        $title ='API Integration ';
        $this->upper($title);
        $this->load->view('api');   
        $this->load->view('footer');   
    }    
    
    public function b2c(){ 
        $title ='API Integration Document';
        $this->upper($title);
        $this->load->view('b2c_api');   
        $this->load->view('footer');   
    }
    
    public function b2b(){ 
        $title ='API Integration Document';
        $this->upper($title);
        $this->load->view('b2b_api');   
        $this->load->view('footer');   
    }
    public function truxcargo_api(){ 
        $title ='API Integration Document';
        $this->upper($title);
        $this->load->view('truxcargo_api');   
        $this->load->view('footer');   
    }
    
    public function plugins(){ 
        $title ='Plugins Integration ';
        $this->upper($title);
        $this->load->view('plugins');   
        $this->load->view('footer');   
    }
    public function magento(){ 
        $title ='Magento Integration ';
        $this->upper($title);
        $data['pickup'] = $this->supportmodel->show_condition('pickup','Asc',array('login_id'=>$this->user->id,'status'=>'On'));
        $data['api'] = $this->supportmodel->show_condition('token_key','ASC',array('login_id'=>$this->user->id,'channel'=>'Magento','level'=>'1'));
        $data['res'] = $this->supportmodel->search('plugin',array('login_id'=>$this->user->id,'channel'=>'Magento'));
        $data['point'] = function($id){
           $p= $this->supportmodel->find('pickup',$id);
           return $p->nickname.'<br>'.$p->address.'-'.$p->pincode;
        };
        $this->load->view('magento',$data);   
        $this->load->view('footer');   
    } 
    public function woocommerce(){ 
        $title ='Woocommerce Integration ';
        $this->upper($title);
        $data['pickup'] = $this->supportmodel->show_condition('pickup','Asc',array('login_id'=>$this->user->id,'status'=>'On'));
        $data['api'] = $this->supportmodel->show_condition('token_key','ASC',array('login_id'=>$this->user->id,'level'=>'1','channel'=>'Woocommerce'));
        $data['res'] = $this->supportmodel->search('plugin',array('login_id'=>$this->user->id,'channel'=>'Woocommerce'));
        $data['point'] = function($id){
           $p= $this->supportmodel->find('pickup',$id);
           return $p->nickname.'<br>'.$p->address.'-'.$p->pincode;
        };
        $this->load->view('woocommerce',$data);   
        $this->load->view('footer');   
    } 
    public function easyecom(){ 
        $title ='Easyecom Integration ';
        $this->upper($title);
        $data['pickup'] = $this->supportmodel->show_condition('pickup','Asc',array('login_id'=>$this->user->id,'status'=>'On'));
        $data['api'] = $this->supportmodel->show_condition('token_key','ASC',array('login_id'=>$this->user->id,'level'=>'1','channel'=>'Easyecom'));
         $data['res'] = $this->supportmodel->search('plugin',array('login_id'=>$this->user->id,'channel'=>'Easyecom'));
       
        $data['point'] = function($id){
           $p= $this->supportmodel->find('pickup',$id);
           return $p->nickname.'<br>'.$p->address.'-'.$p->pincode;
        };
        $this->load->view('easyecom',$data);   
        $this->load->view('footer');   
    } 
    public function shopify(){ 
        $title ='Shopify Integration ';
        $this->upper($title);
        $this->load->view('shopify');   
        $this->load->view('footer');   
    } 
    
    public function seller() { 
        $post['login_id'] = $this->session->userdata('login_id');     
        $post['warehouse'] = $this->input->post('warehouse');
        $post['channel'] = $this->input->post('channel'); 
        
        $output['status']=200;
      if($output['status']==200){
                $this->supportmodel->insert('plugin',$post);
                $msg= '<h6 class="text-center mb-3" style="color:green">Successfully Submitted</h6>'; 
                if($post['channel']=='Woocommerce'){ 
                    $msg.='<a href="'.$this->wconfig->woocommerce.'" class="btn btn-success" download><i class="fa fa-download"></i> Download Zip</a>';        
                      $button = '<a href="'.base_url("apidocs/woocommerce").'" class="btn btn-primary">OK</a>'; 
                }
                else if($post['channel']=='Easyecom'){ 
                    $msg.='<a href="'.$this->wconfig->easyecom.'" class="btn btn-success" target="_blank">Connect To Easyecom</a>'; 
                      $button = '<a href="'.base_url("apidocs/easyecom").'" class="btn btn-primary">OK</a>'; 
                }
                else {                     
                    $msg.='<a href="'.$this->wconfig->magento.'" class="btn btn-success" download><i class="fa fa-download"></i> Download Zip</a>';  
                     $button = '<a href="'.base_url("apidocs/magento").'" class="btn btn-primary">OK</a>';
                }
            }
            else{
                 $msg= '<h6 class="text-center mb-3" style="color:red">Something went wrong. Try Later!</h6>';  
            }
            
            echo '<div class="modal-content">
              <div class="modal-header"><h4 class="modal-title"><strong> Channel Info</strong></h4> </div>             
               <div class="modal-body">
                 <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group text-center">'.$msg.'</div>
                    </div>                       
                  </div>    
               </div>
               <div class="modal-footer">'.$button.'</div>            
              </div>'; 
    }
}