<?php
namespace App\Controllers\Admin;

class RateModifierMaster extends RateModifier
{
    protected $master = true;
    protected $modifierRoute = 'admin/RateModifierMaster';

    public function assign($id)
    {
        $this->assignmentSource = $this->modifierRow($id);
        if (strtolower($this->request->getMethod()) === 'post') {
            return $this->insert();
        }
        return $this->add();
    }
}
