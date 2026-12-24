<style>
body {
    background: #f3f6fc;
    font-family: Arial, sans-serif;
}
.shipment-card {
    background: white;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0px 0px 12px rgba(0,0,0,0.12);
    margin-bottom: 20px;
}
.section-title {
    background: #ff9a00;
    color: white;
    padding: 10px;
    font-weight: bold;
    border-radius: 8px 8px 0 0;
}
.no-comments {
    text-align: center;
    padding: 12px;
    color: #888;
}
.text-blue {
    color: #007bff;
    font-weight: bold;
}
.shipment-action-buttons .btn-primary {
    background-color: #007bff;
    border: none;
}

.shipment-action-buttons .btn-secondary {
    background-color: #6c757d;
    border: none;
}

.shipment-action-buttons .btn-info {
    background-color: #17a2b8;
    border: none;
}

.shipment-action-buttons .btn-warning {
    background-color: #ffc107;
    border: none;
}
.shipment-summary-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.shipment-summary-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
    white-space: nowrap;
}
.shipment-summary-actions .btn {
    font-size: 13px;
    padding: 7px 12px;
}
@media (max-width: 600px) {
    .shipment-summary-heading {
        align-items: flex-start;
        flex-direction: column;
    }
    .shipment-summary-actions {
        flex-wrap: wrap;
        white-space: normal;
    }
}
.field-box {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px 20px;
    width: 100%;
}
.field-box > span {
    display: block;
    width: auto;
    min-width: 0;
    margin: 0;
    padding: 9px 10px;
    border: 1px solid #edf0f5;
    border-radius: 6px;
    background: #fbfcfe;
    font-size: 14px;
    line-height: 1.45;
}
.field-box > span b {
    color: #555;
}
.pri-btn {
  background-color: #434388;color: #fff;
}
.textarea-invalid {
  border: 2px solid #dc3545 !important;
  box-shadow: none !important;
  outline: none !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:empty {
    display: none !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button {
    min-width: auto !important;
    width: auto !important;
    background: none !important;
    border: none !important;
    padding: 4px 8px !important;
    margin: 0 2px !important;
}
.error-box {
    color: red;
    padding: 10px 20px;
    border-radius: 4px;
    font-weight: bold;
    display: inline-block; /* or block if you want full width */
    margin: 10px 0;
}
.shipment-mis-details {
    margin-top: 24px;
    padding-top: 18px;
    border-top: 1px solid #e5eaf2;
}
.mis-detail-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px 14px;
}
.mis-detail-item {
    min-width: 0;
    padding: 9px 10px;
    border: 1px solid #edf0f5;
    border-radius: 6px;
    background: #fbfcfe;
}
.mis-detail-item.wide {
    grid-column: span 2;
}
.mis-detail-label {
    display: block;
    color: #666;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 4px;
    text-transform: uppercase;
}
.mis-detail-value {
    color: #222;
    font-size: 14px;
    line-height: 1.45;
    overflow-wrap: anywhere;
}
.mis-charge-breakdown {
    margin-top: 20px;
    overflow-x: auto;
}
.mis-charge-breakdown table {
    min-width: 950px;
    margin-bottom: 0;
}
.mis-charge-breakdown th {
    background: #f2f5fa;
    white-space: nowrap;
}
@media (max-width: 900px) {
    .mis-detail-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    .field-box {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 600px) {
    .mis-detail-grid {
        grid-template-columns: 1fr;
    }
    .field-box {
        grid-template-columns: 1fr;
    }
    .mis-detail-item.wide {
        grid-column: span 1;
    }
}

</style>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<body>
<div id="page-wrapper" style="min-height: 860px;">
  <div class="col-md-12 graphs">
    <?php
        $error = $this->session->flashdata('error');
        $error_class = $this->session->flashdata('error_class');
        if($error): ?>
        <div class="alert alert-dismissible <?= $error_class;?>">
            <strong><?= $error;?></strong>
        </div>
      <?php endif;?>
    <div class="xs">

      <!-- SHIPMENT SUMMARY -->
      <div class="panel panel-default" style="border-radius:15px; box-shadow:0 0 10px rgba(0,0,0,0.08); margin-top:10px;">
        <div class="panel-heading shipment-summary-heading" style="background:#007bff; color:white; font-size:18px; font-weight:600; border-radius:15px 15px 0 0;">
            <span>SHIPMENT SUMMARY</span>
            <div class="shipment-action-buttons shipment-summary-actions">
                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#shipperModal">Shipper Details</button>
                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#ConsigneeModal">Consignee Details</button>
            </div>
        </div>
        <?php
            if(!empty($order)){

            $count = explode(',',trim($order->count));
            $width = explode(',',trim($order->width));
            $height = explode(',',trim($order->height));
            $length = explode(',',trim($order->length));
            $qty=$dweight=0; $dimension='';

            $num1 = $this->supportmodel->getRows('matrix_charge',array('login_id'=> $order->login_id,'panel'=>$order->panel));
            if($num1>0){$mcon = "login_id='".$order->login_id."' and panel='".$order->panel."'";}
            else{$mcon = "panel='".$order->panel."' and login_id=''";}
            $info = $this->supportmodel->search_col('matrix_charge','divisor',$mcon);
            $divisor =  $cus_service[0]->divisor ?  $cus_service[0]->divisor : 5000;

            for($i=0;$i<sizeof($length);$i++){
                if(!empty($count[$i]) && !empty($length[$i]) && !empty($width[$i]) && !empty($height[$i])){
                $qty = $qty + $count[$i];
                $dweight = $dweight + $count[$i]*$length[$i]*$width[$i]*$height[$i]/$divisor;
                $dimension.= $count[$i].':'.$length[$i].'x'.$width[$i].'x'.$height[$i].'-'; }
            }
            if($order->awb_status=='Delivered'){ $ddate= $order->statusDate;}  else {$ddate='';}

            $mis_has_value = function($value){
                return $value !== null && trim((string)$value) !== '';
            };
            $mis_display = function($value) use ($mis_has_value){
                return $mis_has_value($value) ? html_escape($value) : '';
            };
            $mis_field = function($label, $value, $value_class = '') use ($mis_has_value){
                if (!$mis_has_value($value)) {
                    return '';
                }

                $value_html = html_escape($value);
                if ($value_class !== '') {
                    $value_html = '<span class="'.html_escape($value_class).'">'.$value_html.'</span>';
                }

                return '<span><b>'.html_escape($label).':</b> '.$value_html.'</span>';
            };
            $mis_detail = function($label, $value, $wide = false) use ($mis_has_value, $mis_display){
                if (!$mis_has_value($value)) {
                    return '';
                }

                $class = $wide ? 'mis-detail-item wide' : 'mis-detail-item';
                return '<div class="'.$class.'"><span class="mis-detail-label">'.html_escape($label).'</span><div class="mis-detail-value">'.$mis_display($value).'</div></div>';
            };
            $mis_invoice_value = 0;
            $mis_invoice_has_value = false;
            foreach(explode(',', (string)($order->n_value ?? '')) as $invoice_value){
                if(is_numeric(trim($invoice_value))){
                    $mis_invoice_has_value = true;
                    $mis_invoice_value += (float)$invoice_value;
                }
            }
            $mis_invoice_display = $mis_invoice_has_value ? number_format($mis_invoice_value, 2) : '';
            $mis_master_waybill = explode(',', (string)($order->waybills ?? ''))[0];
            $mis_order_id = ($order->order_id == $order->lrnum) ? 'OID_'.$order->order_id : $order->order_id;
            $mis_pickup_date = (!empty($order->pickupDate) && $order->pickupDate != '01-01-1970') ? $order->pickupDate : $order->date;
            if(!empty($order->edd) && $order->edd != '01-01-1970'){
                $mis_expected_date = $order->edd;
            }elseif(($customer_details->city ?? '') == ($pick->city ?? '')){
                $mis_expected_date = date('d-m-Y', strtotime('+1 day '.$mis_pickup_date));
            }elseif(($customer_details->state ?? '') == ($pick->state ?? '')){
                $mis_expected_date = date('d-m-Y', strtotime('+3 days '.$mis_pickup_date));
            }else{
                $mis_expected_date = date('d-m-Y', strtotime('+6 days '.$mis_pickup_date));
            }
            $mis_payment_type = $order->topay == 'Yes' ? 'To-Pay' : ($order->ftopay == 'Yes' ? 'Franchise-ToPay' : ($order->d_mode ?? ''));
            $mis_remark = $order->awb_status == 'Delivered' ? 'Delivered To Consignee' : ($order->remark ?? '');
            $mis_delivered_date = $order->awb_status == 'Delivered' ? ($order->statusDate ?? '') : '';
            $mis_ewaybill = trim((string)($order->ewaybill ?? ''));
            if(!empty($order->evalid)){
                $mis_ewaybill .= ($mis_ewaybill !== '' ? ' | ' : '').'Valid From: '.date('d M, Y', strtotime($order->evalid));
            }
            $mis_dimensions = trim($dimension, '-');

        ?>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-12 field-box">
                    <?= $mis_field('AWB NUMBER', $order->lrnum ?? '', 'text-blue') ?>
                    <?= $mis_field('MASTER WAYBILL', $mis_master_waybill) ?>
                    <?= $mis_field('SERVICE', !empty($cus_service) ? ($cus_service[0]->service_name ?? '') : '') ?>
                    <?= $mis_field('VENDOR', !empty($order->panel) ? strtoupper($order->panel) : '') ?>
                    <?= $mis_field('CUSTOMER NAME', trim(($customer_info->first ?? '') . ' ' . ($customer_info->last ?? ''))) ?>
                    <?= $mis_field('CUSTOMER CODE', $find_user->code ?? '') ?>

                    <?= $mis_field('BOOKING DATE', !empty($order->date) ? date('j M Y', strtotime($order->date)) : '') ?>
                    <?= $mis_field('EDD', $mis_expected_date) ?>

                    <?= $mis_field('ACTUAL WEIGHT', !empty($order->weight) ? round($order->weight, 2) . ' KG' : '') ?>
                    <?= $mis_field('VOL WEIGHT', !empty($dweight) ? round($dweight,2) . ' KG' : '') ?>
                    <?= $mis_field('CHARGEABLE WEIGHT', !empty($order->cweight) ? round($order->cweight,2) . ' KG' : '') ?>

                    <?= $mis_field('DELIVERY DATE', $ddate ?? '') ?>
                    <?= $mis_field('SALES PERSON', $sales_person->username ?? '') ?>
                    <?= $mis_field('CS PERSON', $cs_person->username ?? '') ?>

                    <?= $mis_field('BILLING PERSON', $billing_person->username ?? '') ?>
                </div>

            </div>
            <div class="mis-detail-grid shipment-mis-details">
            <?= $mis_detail('Product', $order->description ?? '', true) ?>
            <?= $mis_detail('Order ID', $mis_order_id) ?>
            <?= $mis_detail('No. of Boxes', $order->qty ?? '') ?>
            <?= $mis_detail('Dimension (CMS)', $mis_dimensions, true) ?>
            <?= $mis_detail('Pickup Date', $mis_pickup_date) ?>
            <?= $mis_detail('Invoice Number', $order->inv ?? '') ?>
            <?= $mis_detail('Invoice Value', $mis_invoice_display) ?>
            <?= $mis_detail('E-waybill', $mis_ewaybill) ?>
            <?= $mis_detail('Insurance', $order->insurance ?? '') ?>
            <?= $mis_detail('Last Scan Location', $order->statusLocation ?? '') ?>
            <?= $mis_detail('Last Scan Date', $order->statusDate ?? '') ?>
            <?= $mis_detail('Current Status', $order->awb_status ?? '') ?>
            <?= $mis_detail('Remarks', $mis_remark, true) ?>
            <?= $mis_detail('Payment Type', $mis_payment_type) ?>
            <?= $mis_detail('Collectable COD', $order->amount ?? '') ?>
            <?= $mis_detail('Charged Amount', !empty($order->lastpay) ? number_format((float)$order->lastpay, 2) : '') ?>
        </div>
        </div>
      </div>

    <!-- COMMENTS SECTION -->
        <div class="shipment-card">
            <div class="table-responsive">
                <table id="commentTable" class="table table-bordered table-striped">
                    <thead>
                        <tr style="background: linear-gradient(to right, yellow, orange); color: white;">
                            <th>DATE</th>
                            <th>TIME</th>
                            <th>COMMENT</th>
                            <th>ATTACHMENT</th>
                            <th>CREATOR</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($comment_list)) { ?>
                            <?php foreach ($comment_list as $data) : ?>
                                <tr>
                                    <td><?= $data->comment_date ?></td>
                                    <td><?= $data->comment_time ?></td>
                                    <td><?= $data->comment_text ?></td>
                                    <td>
                                        <?php if (!empty($data->file_path)) : ?>
                                            <a href="javascript:void(0)" onclick="openFileModal('<?= base_url($data->file_path) ?>')">View</a>
                                        <?php else : ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $data->created_by ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php  } ?>
                    </tbody>
                </table>

            </div>
            <div class="shipment-action-buttons" style="margin-top: 11px;">
                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addCommentModal">Add Comments</button>
            </div>
        </div>


      <!-- INVOICE / EWAY BILL -->
      <!--<div class="shipment-card">-->
      <!--  <div class="section-title">INVOICE AND EWAY BILL DETAILS</div>-->
      <!--  <table class="table table-bordered">-->
      <!--      <thead>-->
      <!--          <tr>-->
      <!--              <th>INVOICE DATE</th>-->
      <!--              <th>INVOICE NUMBER</th>-->
      <!--              <th>INVOICE VALUE</th>-->
      <!--              <th>EWAY BILL NUMBER</th>-->
      <!--              <th>EXPIRY DATE</th>-->
      <!--          </tr>-->
      <!--      </thead>-->
      <!--      <tbody>-->
      <!--          <tr><td colspan="5" class="text-center">No Data</td></tr>-->
      <!--      </tbody>-->
      <!--  </table>-->
      <!--</div>-->

      <!-- SHIPMENT TRACKING STATUS -->
      <div class="section-title">SHIPMENT TRACKING STATUS  
        <?php  if($order->awb_status=='Delivered'){ ?>
        <button class="btn btn-success pull-right" style="margin-top:-6px;" onclick="pod(<?= $order->lrnum?>)">
            <i class="fa fa-download"></i> Download EPOD
        </button>
        <?php } ?>
      </div>
      <div class="shipment-card" style="padding:0;">
        <table class="table table-hover" style="margin:0;">
            <thead>
                <tr>
                    <th>DATE & TIME</th>
                    <th>STATUS</th>
                    <th>LOCATION</th>
                    <th>REMARKS</th>
                    <th>Exception Code</th>
                </tr>
            </thead>
             
            <tbody>
            
                <?php if (!empty($track_history)) { ?>
                 
                    <?php foreach ($track_history as $track) { ?>
                 
                        <?php
                
                        $exception_desc = '';
                        $scan_code = trim((string)($track['scan_code'] ?? ''));
                        $scan_type = trim((string)($track['scan_type'] ?? ''));
                
                       $condition = [
                            'status_code' => $scan_code
                        ]; 
                        
                        if ($scan_type !== '') {
                            $condition['status_type'] = $scan_type;
                        }
                        
                        if ($scan_code !== '') {
                
                            $exception_data = $this->supportmodel->search('exception_master', $condition);
                
                            if (!empty($exception_data)) {
                
                                $exception_desc = $exception_data->desc;
                            }
                        }
                
                        ?>
                
                        <tr>
                
                            <td><?= $track['date'] ?? ''; ?></td>
                
                            <td><?= $track['status'] ?? ''; ?></td>
                
                            <td><?= $track['location'] ?? ''; ?></td>
                
                            <td><?= $track['remark'] ?? ''; ?></td>
                
                            <td> <?= !empty($exception_desc) ? $scan_code.'-'.$exception_desc : $scan_code; ?> </td>
                
                        </tr>
                
                    <?php } ?>
                
                <?php } else { ?>
                
                    <tr>
                
                        <td colspan="5" class="text-center">
                            No History Found
                        </td>
                
                    </tr>
                
                <?php } ?>
                
                </tbody>

        </table>
      </div>


    </div> <!-- .xs -->

  </div> <!-- .graphs -->

</div> <!-- #page-wrapper -->
<?php
     }else{ ?>
              <div class="error-box">Wrong Tracking No.</div>
        <?php }?>
</body>


<!-- SHIPPER DETAILS MODAL START -->

<div id="shipperModal" class="modal fade" role="dialog">
  <div class="modal-dialog modal-lg">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="background-color: #4e8deb; color: #fff;">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Shipper Details</h4>
      </div>

      <div class="modal-body">
        <form>
          <div class="row">
            <!-- Left Column -->
            <div class="col-md-6">
              <div class="form-group">
                <label for="shipperName">Shipper's Name</label>
                <input type="text" class="form-control" id="shipperName" value="<?= $pick->name ?? ''; ?>" readonly>
              </div>
              <div class="form-group">
                <label for="companyName">Shipper's Company Name</label>
                <input type="text" class="form-control" id="companyName" value="" readonly>
              </div>
              <div class="form-group">
                <label for="address">Address</label>
                <input type="text" class="form-control" id="address" value="<?= $pick->address ?? ''; ?>" readonly>
              </div>
              <div class="form-group">
                <label for="pincode">Pincode</label>
                <input type="text" class="form-control" id="pincode" value="<?= $pick->pincode ?? ''; ?>" readonly>
              </div>
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" class="form-control" id="city" value="<?= $pick->city ?? ''; ?>" readonly>
              </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-6">

              <div class="form-group">
                <label for="state">State</label>
                <input type="text" class="form-control" id="state" value="<?= $pick->state ?? ''; ?>" readonly>
              </div>
              <div class="form-group">
                <label for="country">Country</label>
                <input type="text" class="form-control" id="country" value="INDIA" readonly>
              </div>
              <div class="form-group">
                <label for="phone">Phone#</label>
                <input type="text" class="form-control" id="phone" value="<?= $pick->phone ?? ''; ?>" readonly>
              </div>
              <div class="form-group">
                <label for="shipperEmail">Email ID</label>
                <input type="email" class="form-control" id="shipperEmail" value="<?= html_escape((string) ($pick->email ?? '')); ?>" readonly>
              </div>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- SHIPPER DETAILS MODAL END -->

<!-- Consignee DETAILS MODAL START -->

<div id="ConsigneeModal" class="modal fade" role="dialog">
  <div class="modal-dialog modal-lg">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="background-color: #4e8deb; color: #fff;">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Consignee Details</h4>
      </div>

      <div class="modal-body">
        <form>
          <div class="row">
            <!-- Left Column -->
            <div class="col-md-6">
              <div class="form-group">
                <label for="ConsigneeName">Consignee's Name</label>
                <input type="text" class="form-control" id="ConsigneeName" value="<?= $customer_details->name ?? ''; ?>" readonly>
              </div>
              <div class="form-group">
                <label for="ConsigneeCompanyName">Consignee's Company Name</label>
                <input type="text" class="form-control" id="ConsigneeCompanyName" value="<?= $customer_details->company ?? ''; ?>" readonly>
              </div>
              <div class="form-group">
                <label for="ConsigneeAddress">Address</label>
                <input type="text" class="form-control" id="ConsigneeAddress" value="<?= $customer_details->address ?? ''; ?>" readonly>
              </div>
              <div class="form-group">
                <label for="ConsigneePincode">Pincode</label>
                <input type="text" class="form-control" id="ConsigneePincode" value="<?= $customer_details->pincode ?? ''; ?>" readonly>
              </div>
                <div class="form-group">
                    <label for="ConsigneeCity">City</label>
                    <input type="text" class="form-control" id="Consigneecity" value="<?= $customer_details->city ?? ''; ?>" readonly>
              </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-6">

              <div class="form-group">
                <label for="ConsigneeState">State</label>
                <input type="text" class="form-control" id="ConsigneeState" value="<?= $customer_details->state ?? ''; ?>" readonly>
              </div>
              <div class="form-group">
                <label for="ConsigneeCountry">Country</label>
                <input type="text" class="form-control" id="country" value="INDIA" readonly>
              </div>
              <div class="form-group">
                <label for="phone">Phone#</label>
                <input type="text" class="form-control" id="ConsigneePhone" value="<?= $customer_details->phone ?? ''; ?>" readonly>
              </div>
              <div class="form-group">
                <label for="ConsigneeEmail">Email ID</label>
                <input type="email" class="form-control" id="ConsigneeEmail" value="<?= html_escape((string) ($customer_details->email ?? '')); ?>" readonly>
              </div>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- SHIPPER DETAILS MODAL END -->

<!-- ADD NEW COMMENT MODAL START-->
<div id="addCommentModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #f5f5f5; color: #333; border-bottom: 1px solid #ccc;">
               <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h5 class="modal-title" id="addCommentModalLabel" style="margin: 0;">Add New Comment</h5>
                    <button type="button" data-dismiss="modal" aria-label="Close" style="border: none; background: none; font-size: 30px; color: #333;">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
            </div>
           <form enctype="multipart/form-data" method="POST" id="comment_form" action="<?= base_url('admin/dashboard/addComment');?>">

            <input type="hidden" name="<?= $this->security->get_csrf_token_name();?>" value="<?= $this->security->get_csrf_hash();?>" />

                <div class="modal-body" style="padding: 20px;">
                    <table class="table" style="width: 100%; margin-bottom: 20px;">
                        <thead>
                            <tr>
                                <th style="padding: 8px; text-align: left; background-color: #f7f7f7; font-weight: bold;">Date</th>
                                <th style="padding: 8px; text-align: left; background-color: #f7f7f7; font-weight: bold;">Time</th>
                                <th style="padding: 8px; text-align: left; background-color: #f7f7f7; font-weight: bold;">Comment</th>
                                <th style="padding: 8px; text-align: left; background-color: #f7f7f7; font-weight: bold;">File</th>
                                <th style="padding: 8px; text-align: left; background-color: #f7f7f7; font-weight: bold;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="commentContainer">
                            <tr id="comment_row_1" class="comment_fields">
                                <td style="padding: 8px;"><input type="date" class="form-control" name="comment_date[1]" value="<?= date('Y-m-d'); ?>" readonly style="width: 100%;"></td>
                                <td style="padding: 8px;"><input type="time" class="form-control" name="comment_time[1]" value="<?= date('h:i:s'); ?>" readonly style="width: 100%;"></td>
                                <td style="padding: 8px;"><textarea class="form-control" name="description[1]" placeholder="Enter your comment" style="width: 100%; resize: none;"></textarea></td>
                                <td style="padding: 8px;"><input type="file" name="comment_file_1" accept="image/*,.pdf" style="width: 100%;"></td>
                                <td style="padding: 8px;"><a class="btn text-danger" onclick="remove_comment_fields(1);" style="font-size: 18px; color: #dc3545; text-decoration: none;"><i class="fa fa-times-circle" style="margin-right: 5px;"></i></a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="modal-footer" style="border-top: 0; display: flex; justify-content: space-between; align-items: center;">
                   <div style="display: flex; order: 2;">
                        <input  type="hidden" name="customer_id" value="<?= $order->customer_id ?>">
                       <input type="hidden" name="lrn" value="<?= $this->session->flashdata('awb') ?? '' ?>">
                        <button type="button" class="btn btn-secondary" id="addCommentRowBtn" style="background-color: #6c757d; border-color: #6c757d; color: #fff; margin-right: 10px;">Add Comment</button>
                        <button type="submit" class="btn btn-primary" style="background-color: #007bff; border-color: #007bff; color: #fff;">Save Comment</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- ADD NEW COMMENT MODAL END -->

<!-- FILE VIEW MODAL START-->
<div class="modal fade" id="fileViewModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header" style="background:#4e8deb; color:#fff;">
        <h4 class="modal-title">Attachment Preview</h4>
        <button type="button" class="close" data-dismiss="modal" style="margin-top: -24px;font-size: 28px;">&times;</button>
      </div>

      <div class="modal-body" id="filePreview" style="text-align:center; max-height:500px; overflow:auto;">
          <!-- Content loads here -->
      </div>

    </div>
  </div>
</div>

 <div class="modal fade none-border" id="success" style="background: rgb(0 0 0 / 51%);">
    <div class="modal-dialog modal-md" id="success-body"></div>
</div>  
   <!---- Modal epod -->
 <div class="modal fade none-border" id="epod">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="epod_order">            
         </div>
    </div>
</div>  

<!-- FILE VIEW MODAL END-->
<script>
        $(document).ready(function() {
            $('#commentTable').DataTable({
                "pageLength": 10,
                "ordering": true,
                "searching": true,
                "lengthChange": true
            });
        });
   let commentRowCount = 1;
   const currentDate ="<?= date('Y-m-d'); ?>";
   const currentTime = "<?= date('h:i:s'); ?>";

  document.getElementById('addCommentRowBtn').addEventListener('click', function() {
      commentRowCount++;
      const commentContainer = document.getElementById('commentContainer');
      const newRow = document.createElement('tr');
      newRow.classList.add('comment_fields');
      newRow.id = `comment_row_${commentRowCount}`;

      newRow.innerHTML = `
      <td style="padding: 8px;">
          <input type="date" class="form-control" name="comment_date[${commentRowCount}]" value="${currentDate}" readonly style="width: 100%;">
      </td>
      <td style="padding: 8px;">
          <input type="time" class="form-control" name="comment_time[${commentRowCount}]" value="${currentTime}" readonly style="width: 100%;">
      </td>
      <td style="padding: 8px;">
          <textarea class="form-control" name="description[${commentRowCount}]" placeholder="Enter your comment" style="width: 100%; resize: none;"></textarea>
      </td>
      <td style="padding: 8px;">
          <input type="file" name="comment_file_${commentRowCount}" accept="image/*,.pdf" style="width: 100%;">
      </td>
      <td style="padding: 8px;">
          <a class="btn text-danger" onclick="remove_comment_fields(${commentRowCount});" style="font-size: 18px; color: #dc3545; text-decoration: none;">
              <i class="fa fa-times-circle" style="margin-right: 5px;"></i>
          </a>
      </td>`;
      commentContainer.appendChild(newRow);
  });

  function remove_comment_fields(rowId) {
      const row = document.getElementById(`comment_row_${rowId}`);
      if (row) {
          row.remove();
      }
  }

  document.getElementById('comment_form').addEventListener('submit', function (e) {
    let isValid = true;

    // select all textareas for comments (initial + dynamic)
    const comments = Array.from(document.querySelectorAll('textarea[name^="description"]'));

    // remove previous inline error messages
    document.querySelectorAll('.comment-error-msg').forEach(n => n.remove());

    // reset classes
    comments.forEach(field => {
        field.classList.remove('textarea-invalid');
    });

    // validate
    for (let i = 0; i < comments.length; i++) {
        const field = comments[i];
        if (field.value.trim() === "") {
            isValid = false;

            // add class that forces red border
            field.classList.add('textarea-invalid');

            // add inline error message (if not already)
            const err = document.createElement('div');
            err.className = 'comment-error-msg';
            err.style.color = '#dc3545';
            err.style.fontSize = '12px';
            err.style.marginTop = '6px';
            err.innerText = 'Comment is required.';
            // insert after the textarea
            field.parentNode.appendChild(err);

            // scroll to first invalid field
            if (i === 0 || !document.querySelector('.scrolled-to-invalid')) {
                // mark to avoid repeated scrolling
                err.classList.add('scrolled-to-invalid');
                field.scrollIntoView({ behavior: 'smooth', block: 'center' });
                // also focus it (optional)
                field.focus();
            }
        }
    }

    if (!isValid) {
        e.preventDefault();
        // optional toast/alert — minimal UX: one alert
        alert('Please fill all comment fields before submitting.');
    }
});


function openFileModal(url) {

    let html = "";

    if (url.toLowerCase().includes(".pdf")) {
        html = `
            <iframe src="${url}" style="width:100%; height:480px;" frameborder="0"></iframe>
        `;
    } else {
        html = `
            <img src="${url}" style="max-width:100%; max-height:480px;" />
        `;
    }

    document.getElementById("filePreview").innerHTML = html;
    $("#fileViewModal").modal("show");
}

$('#shipperModal').on('show.bs.modal', function () {
    $('#shipperName').val(<?= json_encode($pick->name ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#companyName').val(<?= json_encode($pick->company ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#address').val(<?= json_encode($pick->address ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#pincode').val(<?= json_encode($pick->pincode ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#city').val(<?= json_encode($pick->city ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#state').val(<?= json_encode($pick->state ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#country').val('INDIA');
    $('#phone').val(<?= json_encode($pick->phone ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#shipperEmail').val(<?= json_encode($pick->email ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
});

$('#ConsigneeModal').on('show.bs.modal', function () {
    $('#ConsigneeName').val(<?= json_encode($customer_details->name ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#ConsigneeCompanyName').val(<?= json_encode($customer_details->company ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#ConsigneeAddress').val(<?= json_encode($customer_details->address ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#ConsigneePincode').val(<?= json_encode($customer_details->pincode ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#Consigneecity').val(<?= json_encode($customer_details->city ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#ConsigneeState').val(<?= json_encode($customer_details->state ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#ConsigneeCountry').val('INDIA');
    $('#ConsigneePhone').val(<?= json_encode($customer_details->phone ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
    $('#ConsigneeEmail').val(<?= json_encode($customer_details->email ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>);
});

 function pod(lrnum){
     $.ajax({  
         url:"<?php echo base_url() ?>index.php/admin/dashboard/epod",   
         method:"POST",  
         data:{[csrfName]: csrfHash,lrnum:lrnum},  
         beforeSend: function() {                         
           $('#loader').css('display', 'block');
          },  
         success:function(data){  
             $('#loader').css('display', 'none');
             $('#epod').modal('toggle');
             $('#epod_order').html(data);                                                   
         }  
    });        
} 

$('.close-modal').click(function(){
    $('#myModal').modal('hide');
});


</script>
