<style>
    .pod-filters {
        display: flex;
        align-items: flex-end;
        gap: 12px;
        overflow-x: auto;
        padding-bottom: 6px;
        margin-bottom: 15px;
    }
    .pod-filter { flex: 1 0 140px; min-width: 140px; }
    .pod-filter-wide { flex-grow: 1.5; }
    .pod-filter-actions { display: flex; flex: 0 0 auto; gap: 8px; }
    .pod-filters .select2-container { width:100%!important; }
</style>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">

            <div style="margin-bottom:15px; width:100%; display:flex; justify-content:space-between; align-items:center;">

                <h3 style="margin:0;">POD Report</h3>

                <?php // if (in_array("Export POD Report", $GLOBALS['permission'])): ?>
                    <button id="exportBtn" type="button" class="btn btn-success">
                        Export All
                    </button>
                <?php // endif; ?>

            </div>

            <div class="clearfix"></div>

            <div class="bs-example4" data-example-id="contextual-table">

                <?= form_open('admin/order/pod'); ?><?= csrf_field() ?>

                <div class="pod-filters">

                    <div class="pod-filter pod-filter-wide">
                        <label>Customer</label>
                        <select name="login_id" class="form-control">
                            <option value="">All</option>

                            <?php foreach($registration_list as $customer){ ?>

                                <option value="<?= $customer->id; ?>"
                                    <?= ($selected_login_id == $customer->id) ? 'selected' : ''; ?>>

                                    <?= esc($customer->company ?: trim($customer->first.' '. $customer->last)); ?>

                                </option>

                            <?php } ?>
                        </select>
                    </div>

                    <div class="pod-filter">
                        <label>AWB</label>

                        <input type="text"
                               name="awb"
                               class="form-control"
                               value="<?= esc($selected_awb,'attr'); ?>"
                               placeholder="Enter AWB">
                    </div>

                    <div class="pod-filter pod-filter-wide">
                        <label>Service</label>

                        <select name="service_id" class="form-control">

                            <option value="">All</option>

                            <?php foreach($service_list as $service){ ?>

                                <option value="<?= $service->id; ?>"
                                    <?= ($selected_service_id == $service->id) ? 'selected' : ''; ?>>

                                    <?= esc($service->name); ?>

                                </option>

                            <?php } ?>

                        </select>
                    </div>

                    <div class="pod-filter">
                        <label>Date</label>

                        <select name="date_type"
                                id="date_type"
                                class="form-control">

                            <option value="">All</option>

                            <option value="Today"
                                <?= ($selected_date_type == 'Today') ? 'selected' : ''; ?>>
                                Today
                            </option>

                            <option value="Yesterday"
                                <?= ($selected_date_type == 'Yesterday') ? 'selected' : ''; ?>>
                                Yesterday
                            </option>

                            <option value="Custom"
                                <?= ($selected_date_type == 'Custom') ? 'selected' : ''; ?>>
                                Custom Range
                            </option>

                        </select>
                    </div>

                    <div class="pod-filter custom-date"
                         style="<?= ($selected_date_type == 'Custom') ? '' : 'display:none;' ?>">

                        <label>From Date</label>

                        <input type="date"
                               name="from_date"
                               value="<?= esc($selected_from_date,'attr'); ?>"
                               class="form-control">

                    </div>

                    <div class="pod-filter custom-date"
                         style="<?= ($selected_date_type == 'Custom') ? '' : 'display:none;' ?>">

                        <label>To Date</label>

                        <input type="date"
                               name="to_date"
                               value="<?= esc($selected_to_date,'attr'); ?>"
                               class="form-control">

                    </div>

                    <div class="pod-filter-actions">

                        <input type="submit"
                               name="apply"
                               value="Apply"
                               class="btn btn-primary">
                        <a href="<?= site_url('admin/order/pod/all'); ?>" class="btn btn-default">Reset</a>

                    </div>

                </div>

                <?= form_close(); ?>

                <div class="clearfix"></div>
                <br>

                <div style="width:100%; overflow-x:auto;">

                    <table class="table table-responsive" id="example2">

                        <thead>
                            <tr>
                                <th>Sr.No.</th>
                                <th>Customer Name</th>
                                <th>Shipper</th>
                                <th>Consignee</th>
                                <th>AWB</th>
                                <th>Service</th>
                                <th>Vendor</th>
                                <th>Delivery Date</th> 
                                <th>Download POD</th>
                            </tr>
                        </thead>
 
                        <tbody>

                        <?php if(empty($code)){ ?> 

                            <tr>
                                <td colspan="9"
                                    style="text-align:center;color:red;font-weight:bold;">
                                    No Data Found
                                </td>
                            </tr>

                        <?php } else { ?>

                            <?php
                            if(empty($count)){
                                $count = 0;
                            }
                            $i = $count + 1;
                            foreach($code as $row){
                                $count++;
                            ?>

                            <tr>

                                <td><?= $i++; ?></td>

                                <td>
                                    <?= isset($registration_map[$row->login_id])
                                        ? $registration_map[$row->login_id]->company
                                        : 'N/A'; ?>
                                </td>

                                <td>
                                    <?= isset($pickup_map[$row->pickup])
                                        ? $pickup_map[$row->pickup]->nickname
                                        : 'N/A'; ?>
                                </td>

                                <td>
                                    <?= isset($address_map[$row->customer_id])
                                        ? $address_map[$row->customer_id]->name
                                        : 'N/A'; ?>
                                </td>

                                <td><?= esc($row->lrnum); ?></td>

                                <td>
                                    <?= isset($service_map[$row->service_id])
                                        ? $service_map[$row->service_id]->name
                                        : 'N/A'; ?>
                                </td>
                                <td><?= esc($row->panel); ?></td>

                                <td>
                                    <?= !empty($row->delivered)
                                        ? date('d-m-Y', strtotime($row->delivered))
                                        : ''; ?>
                                </td>
                                <td>
                                    <button class="btn btn-success" style="white-space:nowrap;" data-lrnum="<?= esc($row->lrnum,'attr') ?>" onclick="pod(this.dataset.lrnum)">
                                        <i class="fa fa-download"></i> Download
                                    </button>
                                </td>
  
                            </tr>
 
                            <?php } ?>

                        <?php } ?>

                        </tbody>

                    </table>
 
                </div>

                <?= $links; ?>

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

<script>

$('#exportBtn').click(function(){
    window.location.href = "<?= site_url('admin/export/pod_export'); ?>";
});

$('#date_type').change(function(){

    if($(this).val() == 'Custom'){
        $('.custom-date').show();
    }else{
        $('.custom-date').hide();
    }

}); 
 
function pod(lrnum){
     $.ajax({  
         url:"<?= site_url('admin/order/pod_epod') ?>",   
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

$(function(){
    $('select[name="login_id"], select[name="service_id"]').select2({width:'100%'});
    $(document).ajaxComplete(function(event,xhr){
        var token=xhr.getResponseHeader('X-CSRF-Token');
        if(token){
            csrfHash=token;
            $('input[type="hidden"]').filter(function(){return this.name===csrfName;}).val(token);
        }
    });
});
</script>
