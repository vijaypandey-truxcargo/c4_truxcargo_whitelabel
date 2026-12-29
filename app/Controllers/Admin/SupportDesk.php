<?php

namespace App\Controllers\Admin;

class SupportDesk extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        $method = service('router')->methodName();
        $view = in_array($method,['category','sub_category','ticket','pending','cancel','closed','reply_ticket'],true);
        return in_array($view?'View Support':'Add Support', session()->get('admin_permission') ?? [], true);
    }

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request,$response,$logger);
        $response->setHeader('X-CSRF-Token',csrf_hash());
    }

    public function category($count=0){   
          if(!in_array("View Support", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = site_url('admin/support/category');
        $config["total_rows"] = $this->supportmodel->getRows('category');
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);        
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;	
         $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['key'] = $this->supportmodel->show_limit('category',$config["per_page"], $page,'ASC');
      
      $this->masterView('admin/header',['page_title'=>'Support']);
      $this->masterView('admin/view_category', $data);
      return $this->masterView('admin/footer');
    }
    
     public function add_category(){    
          if(!in_array("Add Support", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
      $this->masterView('admin/header',['page_title'=>'Support']);
      $this->masterView('admin/add_category');
      return $this->masterView('admin/footer');
    }
    public function insert_category(){
        $post = $this->masterFields(['title','category']);
         unset($post['submit']);
         if($this->supportmodel->insert('category',$post)){ 
             session()->setFlashdata('error','Successfully Added.');
             session()->setFlashdata('error_class','alert-success');
             return $this->masterRedirect('admin/support/category');  
         }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/support/add_category');            
        }
    }
    
     public function delete_category(){
        $category = $this->supportmodel->find('category',(int)$this->masterPost('id')); if (!$category) return $this->response->setStatusCode(404)->setBody('Category not found.'); $cat = $category->title;
        $this->supportmodel->delete_condition('subcategory',array('category'=>$cat)); 
        $this->supportmodel->delete('category',$this->masterPost('id')); 
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/support/category');  
    }
     public function edit_category($id){ 
        if(!in_array("Add Support", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'Support']);
        $data = $this->supportmodel->find('category',$id); if (!$data) return $this->response->setStatusCode(404)->setBody('Category not found.');
        $this->masterView('admin/edit_category', compact('data'));
        return $this->masterView('admin/footer');
    }
    
    public function update_category($id){
        $post = $this->masterFields(['title','category']);
        unset($post['submit']);
        if($this->supportmodel->update('category',$post,$id)){ 
             session()->setFlashdata('error','Successfully Updated.');
             session()->setFlashdata('error_class','alert-success');
             return $this->masterRedirect('admin/support/category');  
        }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect("admin/support/edit_category/{$id}");            
        }
    }
    
    ///-------------------- Sub Category ----------------------
    public function sub_category($count=0){   
        if(!in_array("View Support", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $config = array();
        $config["base_url"] = site_url('admin/support/sub_category');
        $config["total_rows"] = $this->supportmodel->getRows('subcategory');
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;

        $this->masterPagination($config);        
        $page = ($this->masterSegment(4))? $this->masterSegment(4) : 0;	
        $data["count"] = $count;
        $data["links"] = $this->masterLinks();
        $data['key'] = $this->supportmodel->show_limit('subcategory',$config["per_page"], $page,'ASC');
      
        $this->masterView('admin/header',['page_title'=>'Support']);
        $this->masterView('admin/view_sub_category', $data);
        return $this->masterView('admin/footer');
    }
    
    public function add_sub_category(){    
        if(!in_array("Add Support", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'Support']);
        $data = $this->supportmodel->show('category','ASC');
        $this->masterView('admin/add_sub_category',['data'=>$data]);
        return $this->masterView('admin/footer');
    }
    
    public function insert_sub_category(){
        $post = $this->masterFields(['title','category']);
        unset($post['submit']);
        if($this->supportmodel->insert('subcategory',$post)){ 
             session()->setFlashdata('error','Successfully Added.');
             session()->setFlashdata('error_class','alert-success');
             return $this->masterRedirect('admin/support/sub_category');  
        }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect('admin/support/add_sub_category');            
        }
    }
    
    public function delete_sub_category(){
        $this->supportmodel->delete('subcategory',$this->masterPost('id')); 
        session()->setFlashdata('error','Successfully Delete.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/support/sub_category');  
    }
    
    public function edit_sub_category($id){ 
          if(!in_array("Add Support", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
          $this->masterView('admin/header',['page_title'=>'Support']);
        $key['data'] = $this->supportmodel->find('subcategory',$id); if (!$key['data']) return $this->response->setStatusCode(404)->setBody('Sub category not found.');
        $key['cat'] = $this->supportmodel->show('category','ASC');
         $this->masterView('admin/edit_sub_category', $key);
         return $this->masterView('admin/footer');
    }
    
    public function update_sub_category($id){
        $post = $this->masterFields(['title','category']);
         unset($post['submit']);
         if($this->supportmodel->update('subcategory',$post,$id)){ 
             session()->setFlashdata('error','Successfully Updated.');
             session()->setFlashdata('error_class','alert-success');
             return $this->masterRedirect('admin/support/sub_category');  
         }
        else {
            session()->setFlashdata('error','Failed To Add.');
            session()->setFlashdata('error_class','alert-danger');
            return $this->masterRedirect("admin/support/edit_sub_category/{$id}");            
        }
    }
    
    ////----------------------------- Ticket ----------------------------///  
    public function ticket($count=0) { return $this->ticketList('ticket', 'Open', 'all_ticket', 'open', $count); }
    public function cancel($count=0) { return $this->ticketList('cancel', 'Cancel', 'ticket_cancel', 'open', $count); }
    public function pending($count=0) { return $this->ticketList('pending', 'Pending', 'ticket_pending', 'pending', $count); }
    public function closed($count=0) { return $this->ticketList('closed', 'Closed', 'ticket_closed', 'closed', $count); }

    private function ticketList(string $action, string $status, string $view, string $key, $count)
    {
        $search = trim((string)($this->request->getGet('search') ?? $this->masterPost('search') ?? ''));
        $builder = \Config\Database::connect()->table('ticket');
        if ($status === 'Cancel') {
            $builder->where('status !=','Closed')->groupStart()->like('subject','Cancel')->orLike('detail','Cancel')->groupEnd();
        } else {
            $builder->where('status',$status);
        }
        if ($search !== '') {
            $builder->where('tno',$search);
        }
        $total = $builder->countAllResults(false);
        $this->masterPagination([
            'base_url'=>site_url('admin/support/'.$action), 'total_rows'=>$total,
            'per_page'=>10, 'uri_segment'=>4, 'query'=>$search !== '' ? ['search'=>$search] : [],
        ]);
        $data = [
            'count'=>(int)$count, 'search'=>$search, 'links'=>$this->masterLinks(),
            $key=>$builder->orderBy('id','DESC')->limit(10,(int)$count)->get()->getResult(),
            'getName'=>function($id){
                $customer=$this->supportmodel->find_col('registration','first,last,username',$id);
                return $customer ? esc($customer->first.' '.$customer->last).'<br><b>'.esc($customer->username).'</b>' : 'NA';
            },
        ];
        $this->masterView('admin/header',['page_title'=>'Support Ticket']);
        $this->masterView('admin/'.$view,$data);
        return $this->masterView('admin/footer');
    }

    public function reply(){
        if(!in_array("Add Support", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $id = (int)$this->masterPost('id');
        $condition = array('id' => $id);
        $data = $this->supportmodel->search('ticket',$condition); if (!$data) return $this->response->setStatusCode(404)->setBody('Ticket not found.'); 
        if($data->status=='Open'){ $se = '<option value="Open">Open</option>  
                                <option value="Pending">Pending</option>  
                                <option value="Closed">Closed</option>  ';}
                   else {$se = '<option value="Pending">Pending</option>  
                                <option value="Closed">Closed</option>  ';}             
        echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong id="show1"> Request ID : #'.esc($data->tno).'</strong></h4>
            </div>';
        echo ' <div class="modal-body"> 
                   <div class="row">                                        
                        <div class="col-md-12">                          
                         <label class=" mt-20">Status</label>
                          <select class="form-control form-white" name="status" id="status" required="required">'.$se.'
                            </select>
                            <span class="alert-danger mt-20" id="error"></span>
                        </div>
                    </div>                
            </div>';
        echo ' <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                 <input type="button" onclick="submit('.$data->id.')" value="Submit" class="btn btn-primary">
            </div>';
        
    }
    
    public function submit(){
       $post['status'] = $this->masterPost('status');
       $id = (int)$this->masterPost('id');        
       if (!in_array($post['status'],['Open','Pending','Closed'],true)) return $this->response->setStatusCode(400)->setBody('Invalid status.'); if (!$this->supportmodel->update('ticket',$post,$id)) return $this->response->setStatusCode(500)->setBody('Update failed.');
       return $this->response->setBody('Successfully Updated.');
    }
    
    public function reopen(){
        $post['status'] = 'Open';
        $id = (int)$this->masterPost('id');
        if (!in_array($post['status'],['Open','Pending','Closed'],true)) return $this->response->setStatusCode(400)->setBody('Invalid status.'); if (!$this->supportmodel->update('ticket',$post,$id)) return $this->response->setStatusCode(500)->setBody('Update failed.');
        session()->setFlashdata('error','Successfully Updated.');
        session()->setFlashdata('error_class','alert-success');
        return $this->masterRedirect('admin/support/closed'); 
    }
    
    public function submit_reply()
    {
        $id = (int)$this->masterPost('ticket_id');
        $answer = $this->masterPost('answer');
        $ticket = $this->supportmodel->find('ticket',$id);
        if (!$ticket || $ticket->status === 'Closed' || !is_string($answer) || trim($answer)==='') {
            return $this->response->setBody('Please enter a reply for an open or pending ticket.');
        }
        $post = ['ticket_id'=>$id,'user'=>'Admin','answer'=>$answer,'date'=>date('Y-m-d H:i:s')];
        $file = $this->request->getFile('image');
        $saved = null;
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid() || $file->getSize()>102400 || !in_array(strtolower($file->getClientExtension()),['jpg','jpeg','png','gif','docx','pdf','csv','xlsx'],true) || !in_array(strtolower($file->guessExtension()),['jpg','jpeg','png','gif','docx','pdf','csv','xlsx','txt','zip'],true)) {
                return $this->response->setBody('Invalid attachment. Maximum size: 100KB.');
            }
            $path = FCPATH.'uploads/support';
            if (!is_dir($path)) {
                mkdir($path,0775,true);
            }
            $name = bin2hex(random_bytes(16)).'.'.strtolower($file->getClientExtension());
            $file->move($path,$name);
            $saved = $path.DIRECTORY_SEPARATOR.$name;
            $post['image'] = $name;
        }
        if (!$this->supportmodel->insert('reply',$post)) {
            if ($saved && is_file($saved)) unlink($saved);
            return $this->response->setBody('Reply could not be saved.');
        }
        return $this->response->setBody('Successfully Submit Reply !');
    }
    public function reply_ticket($id){
        if(!in_array("View Support", $GLOBALS['permission'])){ return $this->masterRedirect("admin/login/dashboard");}
        $this->masterView('admin/header',['page_title'=>'Support']); 
        $key['data'] = $this->supportmodel->search('ticket',array('id'=> $id)); if (!$key['data']) return $this->response->setStatusCode(404)->setBody('Ticket not found.');
        $key['reply'] = $this->supportmodel->show_condition('reply','ASC',array('ticket_id'=> $id));
        $key['getName']=function($id){
           $data =$this->supportmodel->find_col('registration','username',$id);           
           return $data ? '<b>'.esc($data->username).'</b>' : 'NA';
        };
        $this->masterView('admin/ticket_reply',$key);      
        return $this->masterView('admin/footer');      
    }   
    
    public function markall() {
        $ids = (array)$this->masterPost('id');
        $post['status'] = $this->masterPost('status');
        foreach ($ids as $id){if (!in_array($post['status'],['Open','Pending','Closed'],true)) return $this->response->setStatusCode(400)->setBody('Invalid status.'); if (!$this->supportmodel->update('ticket',$post,$id)) return $this->response->setStatusCode(500)->setBody('Update failed.'); }
        return $this->response->setBody('Successfully Updated.');
    }

}