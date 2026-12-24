<?php
$modifierRoute = $modifierRoute ?? 'admin/RateModifier';
$modifierTitle = $modifierTitle ?? 'Rate Modifier';
$master = $master ?? false;
$source = $source ?? null;
$editing = $editing ?? false;
$selectedCustomers = explode(',', (string) ($source->customer_id ?? ''));
$assigning = $source && !$editing;
$formAction = $source ? ($editing ? '/update/' : '/assign/') . $source->id : '/insert';
?>
<style>
.assigned-customer-name {
    padding: 5px 10px;
    border-left: 3px solid #3975ad;
    color: #184c79;
    background: #edf5fc;
    font-weight: 700;
    overflow-wrap: anywhere;
}
   .rate-modifier-multiselect + .select2-container .select2-selection--multiple {
      max-height: 110px !important;
      overflow: hidden !important;
   }

   .rate-modifier-multiselect + .select2-container .select2-selection--multiple .select2-selection__rendered {
      display: block !important;
      max-height: 108px !important;
      overflow-x: hidden !important;
      overflow-y: auto !important;
   }

   .select2-container--open .select2-results__options {
      max-height: 250px !important;
      overflow-y: auto !important;
   }
</style>

<div id="page-wrapper">
   <div class="col-md-12 graphs">
      <div class="xs">
         <h3 class="pull-left"><?= $assigning ? 'Assign to Customer' : ($editing ? 'Edit ' : 'Add ') . $modifierTitle ?></h3>
         <?= anchor($modifierRoute,'View ' . $modifierTitle,['class'=>'btn btn-success pull-right']);?>
         <div class="col-lg-12">
            <?php $error=$this->session->flashdata('error');
               $error_class=$this->session->flashdata('error_class');
               if($error):?>
            <div class="alert alert-dismissible <?= $error_class;?>">
               <strong><?= $error;?></strong>
            </div>
            <?php endif;?>
         </div>
         <div class="clearfix"></div>
         <div class="well1 white">
            <?= form_open($modifierRoute . $formAction); ?>
            <div class="row">
               <!-- CHARGE -->
               <div class="col-md-3">
                  <label>Charge<span class="text-danger">*</span></label>
                  <?php if ($assigning): ?><input type="hidden" name="charge_id" value="<?= (int) $source->charge_id ?>"><?php endif; ?>
                  <select <?= $assigning ? 'disabled' : '' ?> name="charge_id" class="form-control" required>
                     <option value="">Select</option>
                     <?php foreach($charge_master as $c): ?>
                        <option value="<?= $c->id ?>" <?= $source && $source->charge_id == $c->id ? 'selected' : '' ?>><?= strtoupper($c->name); ?></option>
                     <?php endforeach; ?>
                  </select>
               </div>
               <!-- BILLING TYPE -->
               <div class="col-md-3">
                  <label>Billing Type<span class="text-danger">*</span></label>
                  <select name="billing_type" class="form-control" required>
                     <option value="">Select</option>
                     <option value="BOTH" <?= $source && $source->billing_type == 'BOTH' ? 'selected' : '' ?>>BOTH</option>
                     <option value="SALE" <?= $source && $source->billing_type == 'SALE' ? 'selected' : '' ?>>SALE</option>
                     <option value="PURCHASE" <?= $source && $source->billing_type == 'PURCHASE' ? 'selected' : '' ?>>PURCHASE</option>
                  </select>
               </div>
               <!-- FIXED AMOUNT -->
               <div class="col-md-3">
                  <label>Fixed Amount</label>
                  <input type="text" name="fixed_amount" value="<?= html_escape($source->fixed_amount ?? '') ?>" class="form-control">
               </div>
               <!-- MIN AMOUNT -->
               <div class="col-md-3">
                  <label>Min Amount</label>
                  <input type="text" name="min_amount" value="<?= html_escape($source->min_amount ?? '') ?>" class="form-control">
               </div>
            </div>
            <div class="row" style="margin-top: 20px;">
               <!-- % Freight -->
               <div class="col-md-3">
                  <label>Percentage on Freight</label>
                  <input type="text" name="percentage_on_freight" value="<?= html_escape($source->percentage_on_freight ?? '') ?>" class="form-control">
               </div>
               <!-- % Shipment Value -->
               <div class="col-md-3">
                  <label>Percentage on Shipment Value</label>
                  <input type="text" name="percentage_on_shipment_value" value="<?= html_escape($source->percentage_on_shipment_value ?? '') ?>" class="form-control">
               </div>
               <!-- Min CW -->
               <div class="col-md-3">
                  <label>Min Chargeable Weight</label>
                  <input type="text" name="min_chargeable_weight" value="<?= html_escape($source->min_chargeable_weight ?? '') ?>" class="form-control">
               </div>
               <!-- Max CW -->
               <div class="col-md-3">
                  <label>Max Chargeable Weight</label>
                  <input type="text" name="max_chargeable_weight" value="<?= html_escape($source->max_chargeable_weight ?? '') ?>" class="form-control">
               </div>
            </div>
            <div class="row" style="margin-top: 20px;">
               <!-- Min Actual -->
               <div class="col-md-3">
                  <label>Min Actual Weight</label>
                  <input type="text" name="min_actual_weight" value="<?= html_escape($source->min_actual_weight ?? '') ?>" class="form-control">
               </div>
               <!-- Max Actual -->
               <div class="col-md-3">
                  <label>Max Actual Weight</label>
                  <input type="text" name="max_actual_weight" value="<?= html_escape($source->max_actual_weight ?? '') ?>" class="form-control">
               </div>
               <!-- Min Volume -->
               <div class="col-md-3">
                  <label>Min Volume Weight</label>
                  <input type="text" name="min_volume_weight" value="<?= html_escape($source->min_volume_weight ?? '') ?>" class="form-control">
               </div>
               <!-- Max Volume -->
               <div class="col-md-3">
                  <label>Max Volume Weight</label>
                  <input type="text" name="max_volume_weight" value="<?= html_escape($source->max_volume_weight ?? '') ?>" class="form-control">
               </div>
            </div>
            <div class="row" style="margin-top: 20px;">
               <!-- Min Boxes -->
               <div class="col-md-3">
                  <label>Min No. of Boxes</label>
                  <input type="text" name="min_no_of_boxes" value="<?= html_escape($source->min_no_of_boxes ?? '') ?>" class="form-control">
               </div>
               <!-- Max Boxes -->
               <div class="col-md-3">
                  <label>Max No. of Boxes</label>
                  <input type="text" name="max_no_of_boxes" value="<?= html_escape($source->max_no_of_boxes ?? '') ?>" class="form-control">
               </div>
               <!-- Min Dimension -->
               <div class="col-md-3">
                  <label>Min Dimension</label>
                  <input type="text" name="min_dimension" value="<?= html_escape($source->min_dimension ?? '') ?>" class="form-control">
               </div>
               <!-- Max Dimension -->
               <div class="col-md-3">
                  <label>Max Dimension</label>
                  <input type="text" name="max_dimension" value="<?= html_escape($source->max_dimension ?? '') ?>" class="form-control">
               </div>
            </div>
            <div class="row" style="margin-top: 20px;">
               <!-- Min per box actual -->
               <div class="col-md-3">
                  <label>Min Per Box Actual Weight</label>
                  <input type="text" name="min_per_box_actual_weight" value="<?= html_escape($source->min_per_box_actual_weight ?? '') ?>" class="form-control">
               </div>
               <!-- Max per box actual -->
               <div class="col-md-3">
                  <label>Max Per Box Actual Weight</label>
                  <input type="text" name="max_per_box_actual_weight" value="<?= html_escape($source->max_per_box_actual_weight ?? '') ?>" class="form-control">
               </div>
               <!-- Rate Per Half KG -->
               <div class="col-md-3">
                  <label for="rate_per_type">Rate Per <span class="text-danger">*</span></label>
                  <select class="form-control" name="rate_mod" id="rate_per_type" required>
                     <option value="" disabled <?= empty($source->rate_mod) ? 'selected' : '' ?>>Select Rate Per</option>
                     <option value="1" <?= $source && $source->rate_mod == '1' ? 'selected' : '' ?>>RATE PER PCS</option>
                     <option value="2" <?= $source && $source->rate_mod == '2' ? 'selected' : '' ?>>RATE PER KG</option>
                     <option value="3" <?= $source && $source->rate_mod == '3' ? 'selected' : '' ?>>RATE PER HALF KG</option>
                     <option value="4" <?= $source && $source->rate_mod == '4' ? 'selected' : '' ?>>RATE MIN PER BOX WEIGHT</option>
                     <option value="5" <?= $source && $source->rate_mod == '5' ? 'selected' : '' ?>>RATE PER UNIT TYPE</option>
                     <option value="6" <?= $source && $source->rate_mod == '6' ? 'selected' : '' ?>>RATE PER TOTAL AWB</option>
                     <option value="7" <?= $source && $source->rate_mod == '7' ? 'selected' : '' ?>>RATE PER TOTAL BAGS</option>
                     <option value="8" <?= $source && $source->rate_mod == '8' ? 'selected' : '' ?>>RATE MONTHLY TOTAL BAGS</option>
                  </select>
               </div>
               <!-- CUSTOMERS -->
               <div class="col-md-3">
                   <?php if ($master && !$assigning): ?>
                    <label>Applies To</label><div>All Customers</div>
                    <?php elseif ($editing): ?>
                    <label>Customer</label>
                    <?php $customerNames = array_column($customers, null, 'id'); ?>
                    <?php foreach ($selectedCustomers as $id): ?>
                        <?php $customer = $customerNames[trim($id)] ?? null; ?>
                        <div class="assigned-customer-name"><?= html_escape($customer ? trim($customer->code . ' - ' . $customer->userName, ' -') : 'Customer #' . $id) ?></div>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <label for="customer_select">Customer<?php if ($source): ?><span class="text-danger" aria-hidden="true">*</span><?php endif; ?></label>
                     <select name="customer_id[]" id="customer_select" <?= $source ? 'required' : '' ?> class="form-control select2 rate-modifier-multiselect" multiple data-placeholder="Select Customer">
                        <option></option>
                        <option value="all">Select All</option>
                        <?php foreach($customers as $c): ?>
                           <option value="<?= $c->id; ?>" <?= in_array($c->id, $selectedCustomers) ? 'selected' : '' ?>>
                                 <?= strtoupper(!empty($c->code) ? $c->code.' - '.$c->userName : $c->userName); ?>
                           </option>
                        <?php endforeach; ?>
                     </select>
                    <?php endif; ?>
                </div>         

            </div>
         

            <div class="row" style="margin-top: 20px;">
               <!-- SERVICE -->
               <div class="col-md-3">
                  <label>Service</label>
                    <select name="service_id[]" id="service_select" class="form-control select2 rate-modifier-multiselect" multiple data-placeholder="Select Service">
                        <option></option>
                        <option value="all">Select All</option>
                        <?php foreach($services as $s): ?>
                           <option value="<?= $s->id; ?>" <?= in_array($s->id, explode(',', $source->service_id ?? '')) ? 'selected' : '' ?>>
                                 <?= strtoupper($s->name); ?>
                           </option>
                        <?php endforeach; ?>
                     </select>
               </div>
               <!-- VENDOR -->
               <div class="col-md-3">
                  <label>Vendor</label>
                  <select name="vendor_id[]" id="vendor_select" class="form-control select2 rate-modifier-multiselect" multiple data-placeholder="Select Vendor">
                     <option></option>
                     <option value="all">Select All</option>
                     <?php foreach($vendors as $v): ?>
                     <option value="<?= $v->id ?>" <?= in_array($v->id, explode(',', $source->vendor_id ?? '')) ? 'selected' : '' ?>><?= $v->name ?></option>
                     <?php endforeach; ?>
                  </select>
               </div>
               <!-- Effective From -->
               <div class="col-md-3">
                  <label>Effective From<span class="text-danger">*</span></label>
                  <input type="date" name="effective_from" value="<?= html_escape($source->effective_from ?? '') ?>" class="form-control" required>
               </div>
               <!-- Effective To -->
               <div class="col-md-3">
                  <label>Effective To</label>
                  <input type="date" name="effective_to" value="<?= html_escape($source->effective_to ?? '') ?>" class="form-control">
               </div>
            </div>
            <div class="row align-items-center" style="margin-top:20px;">
               <div class="col-md-3">
                  <label style="font-weight:600;margin-bottom:0;">ODA CONDITIONS</label>
               </div>

               <div class="col-md-3">
                  <label style="margin-right:25px;">
                        <input type="checkbox" name="is_origin_oda" value="1" <?= !empty($source->is_origin_oda) ? 'checked' : '' ?>>
                        IS ORIGIN ODA
                  </label>

                  <label>
                        <input type="checkbox" name="is_destination_oda" value="1" <?= !empty($source->is_destination_oda) ? 'checked' : '' ?>>
                        IS DESTINATION ODA
                  </label>
               </div>
           
               <!--<div class="col-md-3">-->
               <!--   <label style="font-weight:600;margin-bottom:0;">Apply on Order Creation</label>-->
               <!--</div>-->

               <!--<div class="col-md-3">-->
               <!--   <label style="margin-right:25px;">-->
               <!--         <input type="radio" name="apply_on_order_creation" value="1">-->
               <!--         Yes-->
               <!--   </label>-->

               <!--   <label>-->
               <!--         <input type="radio" name="apply_on_order_creation" value="0">-->
               <!--         No-->
               <!--   </label>-->
               <!--</div>-->
            </div>
            <div class="row" style="margin-top: 15px;" role="group" aria-labelledby="fuel-applicable-label">
               <div class="col-md-3"><strong id="fuel-applicable-label">Is Fuel Surcharge Applicable?</strong></div>
               <div class="col-md-4">
                  <label style="margin-right:20px;"><input type="radio" name="is_fuel_surcharge_applicable" value="1" <?= !empty($source->is_fuel_surcharge_applicable) ? 'checked' : '' ?>> Yes</label>
                  <label><input type="radio" name="is_fuel_surcharge_applicable" value="0" <?= empty($source->is_fuel_surcharge_applicable) ? 'checked' : '' ?>> No</label>
               </div>
            </div>
            
            <div class="row align-items-center" style="margin-top:17px;">
               <div class="col-md-3">
                  <label style="font-weight:600;margin-bottom:0;">PER PC DIMENSION</label>
               </div>
               <!-- CHECKBOXES -->
               <div class="col-md-4">
                  <label style="margin-right:20px;">
                  <input type="checkbox" name="min_dimension_per_pcs" value="1" <?= !empty($source->min_dimension_per_pcs) ? 'checked' : '' ?>>
                  MIN DIMENSION PER PCS
                  </label>
                  <label>
                  <input type="checkbox" name="max_dimension_per_pcs" value="1" <?= !empty($source->max_dimension_per_pcs) ? 'checked' : '' ?>>
                  MAX DIMENSION PER PCS
                  </label>
               </div>
               <!-- STATUS -->
               <div class="col-md-5">
                  <label style="font-weight:600;margin-right:10px;">Status</label>
                  <label style="margin-right:20px;">
                  <input type="radio" name="status" value="1" <?= !$source || $source->status == 1 ? 'checked' : '' ?>> Active
                  </label>
                  <label>
                  <input type="radio" name="status" value="0" <?= $source && $source->status == 0 ? 'checked' : '' ?>> Inactive
                  </label>
               </div>
            </div>
            <br>
            <div class="row">
               <div class="col-md-2">
                  <button class="btn btn-success" type="submit">Save</button>
               </div>
            </div>
            <?= form_close(); ?>
         </div>
      </div>
   </div>
</div>
</div>

 
<script>
   $(document).ready(function(){

    $('.rate-modifier-multiselect').select2({
        allowClear: true,
        closeOnSelect: false
    });

    function handleSelectAll(selector){
        $(selector).on('select2:select', function (e) {

            if (e.params.data.id === 'all') {
                let allValues = [];
                $(selector + ' option').each(function() {
                    if ($(this).val() !== 'all' && $(this).val() !== '') {
                        allValues.push($(this).val());
                    }
                });
                $(selector).val(allValues).trigger('change.select2');
            }
        });
    }

    handleSelectAll('#customer_select');
    handleSelectAll('#service_select');
    handleSelectAll('#vendor_select');

});

 
</script>



