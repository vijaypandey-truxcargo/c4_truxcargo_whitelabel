<?php
require_once __DIR__.'/Secure.php';
require_once APPPATH.'libraries/PurchaseQuote.php';

require_once APPPATH.'libraries/ServiceSalesQuote.php';

class Ratecalculator extends Secure
{
    use PurchaseQuote, ServiceSalesQuote;

    public function index()
    {
        if (!in_array('View Matrix', $GLOBALS['permission'])) return redirect('admin/login/dashboard');
        $data = ['results'=>[], 'error'=>'', 'submitted'=>$this->input->method() === 'post'];
        $data['customers'] = $this->db->select('id, code, username, divisor')->order_by('username')->get('registration')->result();
        if ($data['submitted']) {
            try {
                $data['results'] = $this->quotes((array)$this->input->post());
            } catch (RuntimeException $e) {
                $data['error'] = $e->getMessage();
            }
        }
        $this->load->view('admin/header', ['page_title'=>'Purchase Rate Calculator']);
        $this->load->view('admin/purchase_calculator', $data);
        $this->load->view('admin/footer');
    }

    private function quotes(array $input)
    {
        foreach (['pincode1','pincode2'] as $key) {
            if (!preg_match('/^[0-9]{6}$/D', (string)($input[$key] ?? ''))) throw new RuntimeException('Enter both six-digit pincodes.');
        }
        $customer = $this->db->get_where('registration', ['id'=>(int)($input['customer'] ?? 0)])->row();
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
            $volume = $qty*$input['length'][$i]*$input['height'][$i]*$input['width'][$i];
            $input['volumetric_weight'][] = $customer->divisor > 0 ? round($volume/$customer->divisor, 2) : 0;
        }
        $actual = array_sum($input['weight']);
        $weight = max($actual,array_sum($input['volumetric_weight']));
        $this->load->model('admin/Customer_weight_rates','weight_rates');
        $customerSlabs = $this->weight_rates->for_customer($customer->id);
        $zones = [];
        foreach ($this->supportmodel->getSaleZonesByPincode($input['pincode1'],$input['pincode2']) ?: [] as $z) {
            $zones[$z->service_id][$z->pincode] = $z;
        }
        $results = [];
        $city = null;
        foreach ($this->db->get_where('service',['status'=>1])->result() as $service) {
            $origin = $zones[$service->id][$input['pincode1']] ?? null;
            $dest = $zones[$service->id][$input['pincode2']] ?? null;
            if (!$origin || !$dest || !$origin->sale_zone || !$dest->sale_zone) continue;
            $cs = $this->customerServiceGet($service->id,(int)$customer->id);
            if (!$cs) continue;
            $salesRate = $this->price($origin->sale_zone,$dest->sale_zone,$service->name,'matrix',$customer->id);
            if ($salesRate <= 0) continue;
            $input['state'] = strtoupper(trim($dest->state));
            $result = $this->serviceFreightQuote($service, $customer->id, $weight, $salesRate, $cs, $customerSlabs, $input, $city);
            $charged = $result['weight'];
            $freight = $result['freight'];
            $sale = $this->serviceSalesQuote($service->id, $customer->id, $freight, $charged, (float)$cs->fuel_percent,
                $input['state'], $origin->oda == 1 ? 'Y' : 'N', $dest->oda == 1 ? 'Y' : 'N', $input);
            $result['sale'] = $sale;
            $results[] = $result;
        }
        return $results;
    }
}
