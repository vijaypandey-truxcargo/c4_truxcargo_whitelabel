<?php

namespace App\Controllers\Admin;

class TermsPolicy extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        $permissions = session()->get('admin_permission') ?? [];
        $method = service('router')->methodName();
        return in_array($method === 'terms' ? 'View Additional Section' : 'Add Additional Section', $permissions, true)
            && in_array('Terms & Policy', $permissions, true);
    }

    public function terms()
    {
        $this->masterView('admin/header', ['page_title'=>'Terms & Policy']);
        $this->masterView('admin/view_terms', ['data'=>$this->supportmodel->show('terms')]);
        return $this->masterView('admin/footer');
    }

    public function add_terms()
    {
        $this->masterView('admin/header', ['page_title'=>'Add Terms & Policy']);
        $this->masterView('admin/add_terms');
        return $this->masterView('admin/footer');
    }

    public function edit_terms($id)
    {
        $data = $this->supportmodel->find('terms', (int)$id);
        if (!$data) {
            return $this->response->setStatusCode(404)->setBody('Terms & Policy record not found.');
        }
        $this->masterView('admin/header', ['page_title'=>'Edit Terms & Policy']);
        $this->masterView('admin/edit_terms', ['data'=>$data]);
        return $this->masterView('admin/footer');
    }

    public function insert_terms()
    {
        return $this->saveTerms();
    }

    public function update_terms($id)
    {
        return $this->saveTerms((int)$id);
    }

    private function saveTerms(?int $id = null)
    {
        if ($id !== null && !$this->supportmodel->find('terms',$id)) {
            return $this->response->setStatusCode(404)->setBody('Terms & Policy record not found.');
        }
        $post = $this->masterFields(['category','title','detail']);
        $valid = in_array($post['category'] ?? '', ['Terms and Conditions','Privacy Policy'], true)
            && is_string($post['title'] ?? null) && trim($post['title']) !== ''
            && is_string($post['detail'] ?? null);
        if (!$valid) {
            session()->setFlashdata(['error'=>'Please provide a valid section and title.','error_class'=>'alert-danger']);
            return $this->masterRedirect($id === null ? 'admin/support/add_terms' : 'admin/support/edit_terms/'.$id);
        }
        $post['title'] = trim($post['title']);
        $saved = $id === null
            ? $this->supportmodel->insert('terms',$post)
            : $this->supportmodel->update('terms',$post,$id);
        session()->setFlashdata([
            'error'=>$saved ? ($id === null ? 'Successfully Added.' : 'Successfully Updated.') : 'Failed to save.',
            'error_class'=>$saved ? 'alert-success' : 'alert-danger',
        ]);
        return $this->masterRedirect($saved ? 'admin/support/terms' : ($id === null ? 'admin/support/add_terms' : 'admin/support/edit_terms/'.$id));
    }

    public function delete_terms()
    {
        $id = (int)$this->masterPost('id');
        $deleted = $id > 0 && $this->supportmodel->find('terms',$id) && $this->supportmodel->delete('terms',$id);
        session()->setFlashdata([
            'error'=>$deleted ? 'Successfully Deleted.' : 'Failed to delete.',
            'error_class'=>$deleted ? 'alert-success' : 'alert-danger',
        ]);
        return $this->masterRedirect('admin/support/terms');
    }
}