<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MasterQuery;
use App\Models\MasterSupportModel;
use App\Libraries\MasterCsvReader;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\Exceptions\RedirectException;
use CodeIgniter\HTTP\Files\UploadedFile;
use Config\Database;
use Psr\Log\LoggerInterface;

abstract class MasterController extends BaseController
{
    protected $helpers = ['url', 'form', 'html'];
    protected MasterQuery $db;
    protected MasterSupportModel $supportmodel;
    protected $activitylogger;
    protected $form_validation;
    protected $csvreader;
    protected $dompdf;
    private array $masterViewData = [];
    private string $masterContent = '';
    private array $paginationConfig = [];
    private string $pageTitle = 'Master';

    public function __construct()
    {
        $this->db = new MasterQuery(Database::connect());
        $this->supportmodel = new MasterSupportModel();
        $this->activitylogger = $this->supportmodel;
        $this->form_validation = service('validation');
        $GLOBALS['permission'] = session()->get('admin_permission') ?? [];
    }

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $GLOBALS['permission'] = session()->get('admin_permission') ?? [];
        if (! $this->hasMasterPermission()) {
            throw new RedirectException(redirect()->to(site_url('admin/dashboard'))->with('error', 'Access denied.'));
        }
    }

    protected function hasMasterPermission(): bool
    {
        $module = [
            Company::class => 'Company', Master::class => 'Hub', Role::class => 'Role',
            KycType::class => 'KYC', State::class => 'State', Vendor::class => 'Vendor',
            Mode::class => 'Mode', Service::class => 'Service', Charge::class => 'Charge',
            RateModifier::class => 'Rate Modifier', RateModifierMaster::class => 'Rate Modifier',
            CustomerServiceCharge::class => 'Customer Service', ExceptionMaster::class => 'Exception Master',
            CustomerRateExport::class => 'Matrix',
        ][static::class] ?? '';
        $method = strtolower(service('router')->methodName() ?? 'index');
        $action = match (true) {
            $method === 'assign', str_starts_with($method, 'add'), str_starts_with($method, 'insert') => 'Add',
            str_starts_with($method, 'edit'), str_starts_with($method, 'update') => 'Edit',
            str_starts_with($method, 'delete') => 'Delete',
            str_starts_with($method, 'import'), str_contains($method, 'sample'), $method === 'download_import_report' => 'Import',
            str_starts_with($method, 'export') => 'Export',
            default => 'View',
        };
        if (static::class === CustomerRateExport::class) {
            $action = 'View';
        }
        $permissions = session()->get('admin_permission') ?? [];
        return in_array($action . ' ' . $module, $permissions, true)
            || in_array('Add Access Control', $permissions, true)
            || ($action === 'View' && in_array($module, ['KYC', 'State'], true) && in_array('View Role', $permissions, true))
            || ($action === 'Import' && in_array('Add ' . $module, $permissions, true));
    }

    protected function masterPost($field = null)
    {
        $data = $this->request->getPost($field);
        if ($field === null && is_array($data)) {
            unset($data[csrf_token()]);
        }
        return $data;
    }

    protected function masterFields(array $fields): array
    {
        return array_intersect_key($this->masterPost(), array_flip($fields));
    }

    protected function masterCsvUpload(): ?UploadedFile
    {
        $file = $this->request->getFile('file');
        if (! $file || ! $file->isValid() || strtolower($file->getClientExtension()) !== 'csv'
            || $file->guessExtension() !== 'csv') {
            return null;
        }
        return $file;
    }

    protected function masterRedirect(string $path)
    {
        return redirect()->to(site_url($path))->withCookies();
    }

    protected function masterSegment(int $segment)
    {
        return $this->request->getUri()->getSegments()[$segment - 1] ?? '';
    }

    protected function masterVars(array $data): void
    {
        $this->masterViewData = array_merge($this->masterViewData, $data);
    }

    protected function masterView(string $template, array $data = [], bool $return = false)
    {
        if ($template === 'admin/header') {
            $this->pageTitle = $data['page_title'] ?? (new \ReflectionClass($this))->getShortName();
            $this->masterContent = '';
            $this->masterVars($data);
            return null;
        }

        if ($template === 'admin/footer') {
            $assets = '<link rel="stylesheet" href="' . esc(base_url('backend/css/select2.min.css'), 'attr') . '">'
                . '<script src="' . esc(base_url('backend/js/select2.min.js'), 'attr') . '"></script>'
                . '<script>var csrfName=' . json_encode(csrf_token()) . ',csrfHash=' . json_encode(csrf_hash())
                . ';function checkInput(input){input.value=input.value.replace(/[^0-9.]/g,"");}</script>';
            return $this->response->setHeader('Cache-Control', 'no-store, private')
                ->setBody(view('admin/admin_layout', [
                    'page_title' => $this->pageTitle,
                    'permission' => session()->get('admin_permission') ?? [],
                    'admin_user' => session()->get('admin_user'),
                    'wconfig' => $this->supportmodel->find('config', 1),
                    'content' => $assets . $this->masterContent,
                ]));
        }

        $html = view($template, array_merge($this->masterViewData, [
            'supportModel' => $this->supportmodel,
            'permission' => session()->get('admin_permission') ?? [],
        ], $data));
        if ($return) {
            return $html;
        }
        $this->masterContent .= $html;
        return null;
    }

    protected function masterPagination(array $config): void
    {
        $this->paginationConfig = $config;
    }

    protected function masterLinks(): string
    {
        $config = $this->paginationConfig;
        $perPage = (int) $config['per_page'];
        $total = (int) $config['total_rows'];
        $offset = max(0, (int) $this->masterSegment((int) $config['uri_segment']));
        $first = $offset < $total ? $offset + 1 : 0;
        $last = $first > 0 ? min($offset + $perPage, $total) : 0;
        $html = '<div class="master-pagination"><div class="master-entry-count">'
            . 'Showing ' . $first . ' to ' . $last . ' of ' . $total . ' entries</div>';
        if ($total <= $perPage) {
            return $html . '</div>';
        }

        $pages = (int) ceil($total / $perPage);
        $page = min($pages - 1, (int) floor($offset / $perPage));
        $start = max(0, $page - 2);
        $end = min($pages - 1, $page + 2);
        $base = rtrim($config['base_url'], '/') . '/';
        $query = empty($config['query']) ? '' : '?' . http_build_query($config['query']);
        $html .= '<nav aria-label="Page navigation"><ul class="pagination">';
        if ($page > 0) {
            $html .= '<li><a aria-label="Previous page" href="' . esc($base . (($page - 1) * $perPage) . $query, 'attr') . '">&lt;</a></li>';
        }
        for ($i = $start; $i <= $end; $i++) {
            if ($i === $page) {
                $html .= '<li class="active"><span aria-current="page">' . ($i + 1) . '</span></li>';
            } else {
                $html .= '<li><a href="' . esc($base . ($i * $perPage) . $query, 'attr') . '">' . ($i + 1) . '</a></li>';
            }
        }
        if ($page < $pages - 1) {
            $html .= '<li><a aria-label="Next page" href="' . esc($base . (($page + 1) * $perPage) . $query, 'attr') . '">&gt;</a></li>';
        }
        return $html . '</ul></nav></div>';
    }

    protected function masterLibrary(string $name): void
    {
        switch (strtolower($name)) {
            case 'csvreader':
                $this->csvreader = new MasterCsvReader();
                break;
            case 'form_validation':
                $this->form_validation = service('validation');
                break;
            case 'pdf':
                require_once APPPATH . 'Libraries/dompdf/autoload.inc.php';
                $this->dompdf = new \Dompdf\Dompdf();
                break;
            default:
                throw new \InvalidArgumentException('Unknown master library.');
        }
    }

    protected function masterCsvResponse($stream, string $filename)
    {
        rewind($stream);
        $content = stream_get_contents($stream);
        fclose($stream);
        return $this->response->download($filename, $content)->setContentType('text/csv');
    }

    protected function masterDownload(string $file, $data = null)
    {
        return $this->response->download($file, $data);
    }
}
