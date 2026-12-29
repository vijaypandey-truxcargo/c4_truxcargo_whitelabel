<?php
namespace App\Controllers\Admin;
use RuntimeException;
use Throwable;
require_once APPPATH.'Libraries/ServiceSalesQuote.php';
class PurchaseRateCalculator extends B2BShipmentBooking
{
    use \ServiceSalesQuote;

    protected function hasMasterPermission(): bool
    {
        return in_array('View Matrix',session()->get('admin_permission') ?? [],true);
    }

    public function index()
    {
        if (!in_array('View Matrix', $GLOBALS['permission'])) return $this->masterRedirect('admin/login/dashboard');
        $data = ['results'=>[], 'error'=>'', 'submitted'=>strtolower($this->request->getMethod()) === 'post'];
        $data['customers'] = $this->db->select('id, code, username, divisor')->order_by('username')->get('registration')->getResult();
        if ($data['submitted']) {
            try {
                $data['results'] = $this->quotes((array)$this->masterPost());
            } catch (RuntimeException $e) {
                $data['error'] = $e->getMessage();
            } catch (Throwable $e) {
                log_message('error','Purchase rate calculation failed: {error}',['error'=>$e->getMessage()]);
                $data['error'] = 'Unable to calculate shipment rates.';
            }
        }
        $this->masterView('admin/header', ['page_title'=>'Purchase Rate Calculator']);
        $this->masterView('admin/purchase_calculator', $data);
        return $this->masterView('admin/footer');
    }

    private function quotes(array $input)
    {
        foreach (['pincode1','pincode2'] as $key) {
            if (!preg_match('/^[0-9]{6}$/D', (string)($input[$key] ?? ''))) throw new RuntimeException('Enter both six-digit pincodes.');
        }
        $customer = $this->db->get_where('registration', ['id'=>(int)($input['customer'] ?? 0)])->getRow();
        if (!$customer) throw new RuntimeException('Select a customer.');
        foreach (['count','weight','length','width','height'] as $field) {
            if (empty($input[$field]) || !is_array($input[$field]) || array_keys($input[$field]) !== array_keys($input['count'])) {
                throw new RuntimeException('Complete all box groups.');
            }
        }
        if (!is_numeric($input['invoice'] ?? null) || $input['invoice'] <= 0) throw new RuntimeException('Enter a positive invoice value.');
        if (($input['mode'] ?? '') === 'COD' && (!is_numeric($input['cod_amount'] ?? null) || $input['cod_amount'] < 0)) throw new RuntimeException('Enter a valid COD amount.');
        $input['origin'] = $input['pincode1'];
        $input['actual_weight'] = $input['weight'];
        $input['volumetric_weight'] = [];
        foreach ($input['count'] as $i=>$qty) {
            if (!ctype_digit((string)$qty) || $qty < 1) throw new RuntimeException('Enter a positive whole box quantity.');
            foreach (['length','height','width','weight'] as $field) {
                if (!is_numeric($input[$field][$i]) || $input[$field][$i] <= 0) throw new RuntimeException('Enter positive weights and dimensions.');
            }
            
            
        }
        $actual = array_sum($input['weight']);
        
        
        $customerSlabs = (new \App\Models\CustomerWeightRates())->for_customer($customer->id);
        $zones = [];
        foreach ($this->supportmodel->getSaleZonesByPincode($input['pincode1'],$input['pincode2']) ?: [] as $z) {
            $zones[$z->service_id][$z->pincode] = $z;
        }
        $results = [];
        $city = null;
        foreach ($this->db->get_where('service',['status'=>1])->getResult() as $service) {
            $origin = $zones[$service->id][$input['pincode1']] ?? null;
            $dest = $zones[$service->id][$input['pincode2']] ?? null;
            if (!$origin || !$dest || !$origin->sale_zone || !$dest->sale_zone) continue;
            $cs = $this->supportmodel->customerServiceGet($service->id,(int)$customer->id);
            if (!$cs) continue;
            $salesRate = $this->price($origin->sale_zone,$dest->sale_zone,$service->name,'matrix',$customer->id);
            if ($salesRate <= 0) continue;
            $input['state'] = strtoupper(trim($dest->state));
            $divisor = (float)$cs->divisor > 0 ? (float)$cs->divisor : 5000;
            $input['volumetric_weight'] = [];
            foreach ($input['count'] as $i=>$qty) {
                $input['volumetric_weight'][$i] = (float)$input['length'][$i]*(float)$input['width'][$i]*(float)$input['height'][$i]*(int)$qty/$divisor;
            }
            $weight = max($actual,array_sum($input['volumetric_weight']));
            $result = $this->serviceFreightQuote($service, $customer->id, $weight, $salesRate, $cs, $customerSlabs, $input, $city);
            $charged = $result['weight'];
            $freight = $result['freight'];
            $sale = $this->serviceSalesQuote($service->id, $customer->id, $freight, $charged, (float)$cs->fuel_percent,
                $input['state'], $this->sales_pincode_oda_applies($input['pincode1'],$service->id,$customer->id) ? 'Y' : 'N', $this->sales_pincode_oda_applies($input['pincode2'],$service->id,$customer->id) ? 'Y' : 'N', $input);
            $result['sale'] = $sale;
            $result['volumetric_weight'] = array_sum($input['volumetric_weight']);
            $result['divisor'] = $divisor;
            $results[] = $result;
        }
        return $results;
    }
}
