 <style>
     .mis-customer-code { white-space: nowrap; }
     .mis-customer-name {
         display: inline-block;
         max-width: 110px;
         overflow: hidden;
         text-overflow: ellipsis;
         vertical-align: bottom;
         white-space: nowrap;
         cursor: pointer;
         color: #1769aa;
         border-bottom: 1px dotted currentColor;
     }
     .mis-customer-name.expanded {
         white-space: normal;
         overflow-wrap: anywhere;
         vertical-align: top;
     }
     .mis-customer-name:hover { color: #0b4778; }
     tr td:first-child{min-width:50px;}
      tr td{min-width:120px;}
      #example2 tbody td { padding: 4px 6px !important; line-height: 1.2; vertical-align: top; white-space: nowrap; }
      .mis-customer-filter { min-width: 0; }
      .mis-customer-filter .input-group {
          display: block;
          width: 100%;
          min-width: 0;
      }
      .mis-customer-filter .select2-container {
          display: block !important;
          width: 100% !important;
          max-width: 100% !important;
      }
      .mis-customer-filter .select2-selection--single { overflow: hidden; }
      .mis-customer-filter .select2-selection__rendered {
          display: block;
          max-width: 100%;
          overflow: hidden;
          text-overflow: ellipsis;
          white-space: nowrap;
          padding-right: 24px;
      }

.generalclass {
 color: #ffffff;
    text-align: center;
    background-color: #000000;
    padding: 10px 17px;
    display: none;
    border-radius: 8px;
    width: 137px;
    text-align: left;
    margin-top: 5px;
}

.button{
background: #3f51b5;
    padding: 4px 11px;
    border-radius: 5px;
    color: #FFFFFF;
    font-size: 13px;
    border: none;
}

.button:hover{
	background: black;    
}
    .mis-report-actions { clear:both; display:flex; justify-content:flex-end; align-items:center; gap:8px; flex-wrap:wrap; padding:0 15px; margin:0 0 12px; } .mis-report-actions .btn { white-space:nowrap; }
</style>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">MIS Report</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
           <?= form_open('admin/order/mis');?><?= csrf_field() ?>
              <div class="col-lg-3 mis-customer-filter">
                   <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id'] ?? '')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $customer){ ?>
                          <option value="<?= (int) $customer->id; ?>" <?= ($filters['login_id'] ?? '') == $customer->id ? 'selected' : ''; ?>><?= esc($customer->code . ' - ' . $customer->first); ?></option>
                         <?php }?>
                      </select>  
                  </p>
                </div> 
              <div class="col-lg-3"> 
                   <p class="input-group">
                      <input type="text" class="form-control" id="lrn" name="lrn" value="<?= esc($filters['lrn'] ?? '', 'attr');?>" placeholder="Search by LR No.">
                   </p>
                </div> 
              
               <div class="col-lg-3">
                 <p class="input-group">
                      <select class="form-control" name="payment">
                          <option value="All" <?php if(($filters['payment'] ?? '')=='All'){echo 'selected="selected"';}?>>All Payments </option>
                          <option value="CoD" <?php if(($filters['payment'] ?? '')=='CoD'){echo 'selected="selected"';}?>>COD</option>
                          <option value="Prepaid" <?php if(($filters['payment'] ?? '')=='Prepaid'){echo 'selected="selected"';}?>>Prepaid</option>
                      </select>                     
                  </p>
                </div> 
               <div class="col-lg-3">
                  <p class="input-group">
                      <select class="form-control" name="status[]" multiple>
                          <option value="All" <?php if(in_array('All', ($filters['status'] ?? ['All']))){echo 'selected="selected"';}?>>All Status</option>
                          <option value="Manifested" <?php if(in_array('Manifested', ($filters['status'] ?? ['All']))){echo 'selected="selected"';}?>>Manifested</option>
                          <option value="In Transit" <?php if(in_array('In Transit', ($filters['status'] ?? ['All']))){echo 'selected="selected"';}?>>In Transit</option>
                          <option value="Pending" <?php if(in_array('Pending', ($filters['status'] ?? ['All']))){echo 'selected="selected"';}?>>Pending</option>
                          <option value="Dispatched" <?php if(in_array('Dispatched', ($filters['status'] ?? ['All']))){echo 'selected="selected"';}?>>Out For Delivery</option>
                          <option value="Delivered" <?php if(in_array('Delivered', ($filters['status'] ?? ['All']))){echo 'selected="selected"';}?>>Delivered</option>
                          <option value="RTO" <?php if(in_array('RTO', ($filters['status'] ?? ['All']))){echo 'selected="selected"';}?>>RTO</option>
                          <option value="LOST" <?php if(in_array('LOST', ($filters['status'] ?? ['All']))){echo 'selected="selected"';}?>>LOST</option> 
                          <option value="Not Picked" <?php if(in_array('Not Picked', ($filters['status'] ?? ['All']))){echo 'selected="selected"';}?>>Not Picked</option>
                      </select>                 
                  </p>
                </div> 
              <div class="col-lg-3">
                  <p class="input-group">
                      <select class="form-control" name="panel[]" multiple>
                          <option value="All" <?php if(in_array('All', ($filters['panel'] ?? ['All']))){echo 'selected="selected"';}?>>All Panel</option>
                          <?php foreach($partner as $partner){?>
                          <option value="<?= esc($partner->title);?>" <?php if(in_array($partner->title, ($filters['panel'] ?? ['All']))){echo 'selected="selected"';}?>><?= esc($partner->title);?></option>
                          <?php }?>
                       </select>                 
                  </p>
                </div>
                <div class="col-lg-3">
                  <p class="input-group">
                      <select class="form-control" name="cutoff">
                          <option value="All" <?php if(($filters['cutoff'] ?? '')=='All'){echo 'selected="selected"';}?>>All Pickup Cut Off</option>
                          <option value="Before" <?php if(($filters['cutoff'] ?? '')=='Before'){echo 'selected="selected"';}?>>Before Cut Off</option>
                          <option value="After" <?php if(($filters['cutoff'] ?? '')=='After'){echo 'selected="selected"';}?>>After Cut Off</option>
                       </select>                 
                  </p>
                </div>
             <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if(($filters['date'] ?? '')=='All'){echo 'selected="selected"';}?>>All</option>
                          <option value="Today" <?php if(($filters['date'] ?? '')=='Today'){echo 'selected="selected"';}?>>Today</option>
                          <option value="Yesterday" <?php if(($filters['date'] ?? '')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                          <option value="7 Days" <?php if(($filters['date'] ?? '')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                          <option value="30 Days" <?php if(($filters['date'] ?? '')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                          <option value="This Month" <?php if(($filters['date'] ?? '')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                          <option value="Last Month" <?php if(($filters['date'] ?? '')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                          <option value="Custom Range" <?php if(($filters['date'] ?? '')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                      </select>                     
                  </p>
                  </div> 
                      
                 <div class="col-lg-3" id="show" style="display:<?php if(($filters['date1'] ?? '')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date1" class="form-control" value="<?= esc($filters['date1'] ?? '', 'attr');?>">        
                  </p>
                  </div>
                  <div class="col-lg-3" id="show1" style="display:<?php if(($filters['date2'] ?? '')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= esc($filters['date2'] ?? '', 'attr');?>">        
                  </p>
                  </div>
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Search" class="btn btn-primary">
                      <a href="<?= site_url('admin/order/mis/all'); ?>" class="btn btn-default" style="margin-left: 8px;">Reset</a>
                  </p>                  
                  </div> 
                 <?= form_close();?>
                  <div class="clearfix"></div>
                  <div class="mis-report-actions">
    <a class="btn btn-default" href="<?= site_url('admin/order/customer_report_all') ?>"><i class="fa fa-download"></i> Customer Mis Report</a>
    <a class="btn btn-default" href="<?= site_url('admin/order/report_all') ?>"><i class="fa fa-download"></i> All Data</a>
</div>
<div class="clearfix"></div>
                <div class="col-lg-12" style="margin-bottom: 30px">  
                    <button class="btn Manifested status">Manifested : <?= $manifested;?></button>
                    <button class="btn Transit status">In Transit : <?= $transit;?></button>
                    <button class="btn Pending status">Pending : <?= $pending;?></button>
                    <button class="btn Dispatched status">OFD : <?= $ofd;?></button>
                    <button class="btn Delivered status">Delivered : <?= $delivered;?></button>
                    <button class="btn RTO status">RTO : <?= $rto;?></button>
                    <button class="btn LOST status">LOST : <?= $lost;?></button>
                    <button class="btn NOT status">Not Picked : <?= $not_picked;?></button>
                </div>
                 <div style="width:100%;overflow-x:auto">  
                     <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%" id="example2">
                  <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Customer Code</th>
                    <th>BOOKING BY</th>
                    <th>LRN</th>
                    <th>Master Waybill</th>
                    <th>Product</th>
                    <th>Order Id</th>
                    <th>No of Boxes</th>
                    <th>Actual Weight</th>
                    <th>Dimension Weight</th>
                    <th>Charged Weight</th>
                    <th>Dimension(cms)</th>
                    <th>Service Name</th>
                    <th>Courier Partner</th>
                    <th>Manifest Date</th>
                    <th>Pickup Date</th>
                    <th>Expected Date</th>
                    <th>Invoice Number</th>
                    <th>Invoice Value</th>  
                    <th>Ewaybill</th>     
                    <th>Insurance</th>     
                    <th>Client Location/warehouse</th>
                    <th>Pickup Address</th>  
                    <th>Pickup Phone</th>  
                    <th>Consignee Name</th>
                    <th>Consignee Phone</th> 
                    <th>Consignee Address</th> 
                    <th>Last Scan Location</th>
                    <th>Last Scan Date</th>
                    <th>Current Status</th>
                    <th>Remarks</th>
                    <th>Delivered Date</th>
                    <th>Payment Type</th>
                    <th>Collectable COD</th>
                    <th>Profit Amount</th>
                    <th>Charged Amount</th>
                    <th>bifurcation</th>
                </tr>
            </thead>
                  <tbody>
          <?php 
               if(empty($count)){ $sno =0;} else {$sno=$count;}   
               foreach ($mis as $mis){  $sno++;
                  $pick = $pickup($mis->pickup);
                  $customer = $consignee($mis->customer_id); 
                  
                  $n_value = explode(',',(string)$mis->n_value);
                  $invoice_value =0;
                  foreach ($n_value as $n_value){ if(is_numeric($n_value)){ $invoice_value = $invoice_value + $n_value;}  }
                  $waybill = explode(',',(string)$mis->waybills)[0];   
                  
                  $info = $divisor($mis->panel,$mis->login_id); 
                  if($info && (float)$info->divisor > 0){$divi = (float)$info->divisor;}else {$divi=4500;}
                  
                  $count = explode(',',(string)$mis->count);
                  $width = explode(',',(string)$mis->width);
                  $height = explode(',',(string)$mis->height);
                  $length = explode(',',(string)$mis->length);
                  $weight1 =  $mis->weight; 
                  $weight2=0;
                  for($i=0;$i<sizeof($width);$i++){
                      $w = (float)$width[$i]*(float)($length[$i]??0) * (float)($height[$i]??0)/$divi;
                     $weight2 = (float)($count[$i]??0)*$w + $weight2;       
                  }
                  $weight = $mis->cweight;
                  if($customer){
            ?>
                <tr>
                    <td><?= $sno;?></td>
                    <td><?= $user($mis->login_id);?></td>
                    <td><?= esc($mis->add_by === 'Self' ? 'API' : $mis->add_by);?></td>
                    <td><?= esc($mis->lrnum ?? ''); ?></td>
                    <td><?= $waybill;?></td>
                    <td><?= esc($mis->description ?? ''); ?></td>
                    <td><?php if($mis->order_id==$mis->lrnum) { echo 'OID_'.$mis->order_id;} else{ echo $mis->order_id;}?></td>                    
                    <td><?= esc($mis->qty ?? ''); ?></td>
                    <td><?= number_format((float)$weight1,2);?></td>
                    <td><?= number_format($weight2,2);?></td>
                    <td><?= number_format((float)$weight,2);?></td>
                    <td><?php for($i=0;$i<sizeof($width);$i++){
                          echo esc(($count[$i]??0).': '.($length[$i]??0).'x'.($width[$i]??0).'x'.($height[$i]??0)).'<br>';   
                       }?></td>
                     <td><?php  echo $mis->service_name; ?></td>   
                    <td><?php  echo $mis->panel;?></td>
                    <td><?= date('d-m-Y h:i A',strtotime($mis->date));?></td>
                    <td><?php if(!empty($mis->pickupDate) && $mis->pickupDate!='01-01-1970'){ echo $date = $mis->pickupDate;} else { $date = $mis->date;}?></td>                    
                    <td><?php if(!empty($mis->edd) && $mis->edd!='01-01-1970'){ echo $mis->edd;} else if($customer->city==$pick->city){  echo $edate= date("d-m-Y", strtotime("+1 days $date"));}  else if($customer->state==$pick->state){  echo $edate= date("d-m-Y", strtotime("+3 days $date"));} else{ echo $edate= date("d-m-Y", strtotime("+6 days $date"));}?></td>
                    <td><?= esc($mis->inv ?? ''); ?></td>
                    <td><?= $invoice_value;?></td> 
                    <td><?= esc($mis->ewaybill ?? ''); ?><?php if(!empty($mis->evalid)){echo '<br><b> Valid From :</b>'.date('d M, Y',strtotime($mis->evalid));}?></td>
                    <td><?= esc($mis->insurance ?? ''); ?></td>
                    <td><?= esc($pick->nickname ?? ''); ?></td>
                    <td><?= esc($pick->address ?? ''); ?>, <?= esc($pick->city ?? ''); ?>, <?= esc($pick->state ?? ''); ?>- <?= esc($pick->pincode ?? ''); ?></td>
                    <td><?= esc($pick->phone ?? ''); ?></td>
                     <td><?= esc($customer->name ?? ''); ?></td>
                    <td><?= esc($customer->phone ?? ''); ?></td>
                    <td><?= esc($customer->address ?? ''); ?>, <?= esc($customer->city ?? ''); ?>, <?= esc($customer->state ?? ''); ?>- <?= esc($customer->pincode ?? ''); ?></td>
                   <td><?= esc($mis->statusLocation ?? ''); ?></td>
                    <td><?= esc($mis->statusDate ?? ''); ?></td>
                    <td><?= esc($mis->awb_status ?? ''); ?></td>
                    <td><?php if($mis->awb_status=='Delivered'){ echo 'Delivered To Consignee';} else{ echo $mis->remark;}?></td>
                    <td><?php if($mis->awb_status=='Delivered'){ echo $mis->statusDate;}  ?></td> 
                    <td> <?php if($mis->topay=='Yes'){ echo 'To-Pay';} else if($mis->ftopay=='Yes'){echo 'Franchise-ToPay';} else { echo $mis->d_mode; }?> </td>
                    <td><?= esc($mis->amount ?? ''); ?></td>
                    <td><?= esc($mis->profit ?? ''); ?></td>   
                    <td><i class="fa fa-inr"></i> <?= number_format((float)$mis->lastpay,2);?></td>   
                    <td>
                        <button class="button" onclick="myFunction('button<?= $sno;?>')">Click To View</button>
                        <div id="button<?= $sno;?>" class="generalclass">
                            <p><?= 'Rate: '.$mis->rate.'/kg<br> Wt charge: '.$mis->freight.'<br> FSC: '.$mis->fsc.',<br>ROV: '.$mis->rov.'<br>Docket: '.$mis->docket.'<br>COD: '.$mis->cod.'<br> ODA: '.$mis->oda.'<br>Handling: '.$mis->handling.'<br>FM: '.$mis->fm.'<br>Appointment: '.$mis->abc.'<br>Green Tax: '.$mis->green.'<br>LM: '.$mis->lm.'<br> Discount : '.$mis->discount.'<br>GST: '.$mis->gst.'<br>';?></p>
                        </div>
                    </td>
                  </tr>  
               <?php }else { echo   $mis->customer_id.' ';} } ?>
                  </tbody>
              </table>
                 </div>
               <?= $links; ?>
          </div>
        </div>
        <div id="report_order" style="display: none"></div>
<script>
$(window).on('load', function() {
    var $customerFilter = $('.mis-customer-filter select[name="login_id"]');
    if ($customerFilter.hasClass('select2-hidden-accessible')) {
        $customerFilter.select2('destroy');
    }
    $customerFilter.select2({ width: '100%' });
    $('select[name="status[]"], select[name="panel[]"]').select2({width:'100%'}).on('select2:select', function(event) {
        var values=$(this).val() || [];
        if(event.params.data.id==='All') $(this).val(['All']).trigger('change');
        else if(values.includes('All')) $(this).val(values.filter(function(value){return value!=='All';})).trigger('change');
    });
});

document.addEventListener('click', function(event) {
    var customerName = event.target.closest('.mis-customer-name');
    if (customerName) {
        customerName.classList.toggle('expanded');
    }
});

document.addEventListener('keydown', function(event) {
    var customerName = event.target.closest('.mis-customer-name');
    if (customerName && (event.key === 'Enter' || event.key === ' ')) {
        event.preventDefault();
        customerName.classList.toggle('expanded');
    }
});

function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
 

<script>
function myFunction(divid) {

  var x = document.getElementById(divid);  
  
  if (getComputedStyle(x).display === "none") 
  {
    x.style.display = "block";
  } 
  else {
    x.style.display = "none";
  }  
}
</script>
