<?php
namespace App\Controllers\Admin;

class DtdcPrice extends MasterController
{
    protected function hasMasterPermission(): bool
    {
        return in_array('View Matrix',session()->get('admin_permission') ?? [],true);
    }

    public function index()
    {
        $this->masterView('admin/header',['page_title'=>'DTDC Price']);
        $this->masterView('admin/dtdc_price_coming_soon');
        return $this->masterView('admin/footer');
    }
}