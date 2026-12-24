<?php
require_once __DIR__ . '/RateModifier.php';

class RateModifierMaster extends RateModifier
{
    protected $master = true;
    protected $modifierRoute = 'admin/RateModifierMaster';

    public function __construct()
    {
        parent::__construct();
        $actions = [
            'add' => 'Add', 'insert' => 'Add', 'edit' => 'Edit', 'update' => 'Edit',
            'delete' => 'Delete', 'import' => 'Import', 'download_import_report' => 'Import',
            'export_sample_rate' => 'Import', 'assign' => 'Add'
        ];
        $action = $actions[strtolower($this->router->fetch_method())] ?? 'View';
        if (!in_array($action . ' Rate Modifier', $GLOBALS['permission'])) {
            show_error('Access denied', 403);
        }
    }

    public function assign($id)
    {
        $this->assignmentSource = $this->modifierRow($id);
        if ($this->input->method() === 'post') {
            return $this->insert();
        }
        return $this->add();
    }
}
