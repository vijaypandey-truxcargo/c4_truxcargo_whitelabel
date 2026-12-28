<?php
$modifierRoute = $modifierRoute ?? 'admin/RateModifier';
$modifierTitle = $modifierTitle ?? 'Rate Modifier';
$master = $master ?? false;
?>
<script>
function validate(form) {
    return confirm('Do you really want to delete this record ?');
}
</script>
<style>
.master-customer-scope {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 3px;
    color: #184c79;
    background: #edf5fc;
    font-weight: 700;
}
.action-buttons {
    gap: 8px;
    align-items: center;
}

.action-buttons form.deleteForm {
    display: inline-block;
    margin: 0;
}
.modal-header .close {
    margin-top: -27px;
    width: 20px;
    color: red;
    font-size: 31px;
}

</style>


<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">

        <div style="margin-bottom:15px; width:100%; display:flex; justify-content:space-between; align-items:center;">

            <!-- LEFT TITLE -->
            <h3 style="margin:0;"><?= $modifierTitle ?> List</h3>
            <?php if ($master): ?><span>Applies to all customers</span><?php endif; ?>

            <!-- RIGHT BUTTONS -->
            <div style="display:flex; align-items:center; gap:10px;">
                <?php if (in_array("Add Rate Modifier", $GLOBALS['permission'])): ?>

                    <?= anchor($modifierRoute . '/add', 'New ' . $modifierTitle, ['class'=>'btn btn-danger']); ?>
                <?php endif; ?>

                <?php if (in_array("Import Rate Modifier", $GLOBALS['permission'])): ?>

                <!-- Download Sample -->
                <button id="exportSampleBtn" class="btn btn-success">Download Sample</button>

                <!-- Import File -->
                <?= form_open_multipart($modifierRoute . '/import', ['style'=>'display:flex; align-items:center; gap:10px; margin:0;']); ?><?= csrf_field() ?>

                    <input type="file" name="file" class="form-control" style="max-width:200px;">
                    <input type="submit" name="importSubmit" class="btn btn-success" value="IMPORT">
                    <?php endif; ?>
                    <?php if (in_array("Export Rate Modifier", $GLOBALS['permission'])): ?>
                    <button id="exportBtn" type="button" class="btn btn-success">Export All</button>
                    <?php endif; ?>
                <?= form_close(); ?>
            </div>
        </div>

        <!-- FLASH ERROR -->
        <div class="row">
            <div class="col-lg-12">
                <?php
                $error = session()->getFlashdata('error');
                $error_class = session()->getFlashdata('error_class');
                if ($error): ?>
                    <div class="alert alert-dismissible <?= esc($error_class) ?>">
                        <strong><?= nl2br(esc(strip_tags(str_ireplace(['<br>', '<br/>', '<br />'], "\n", (string) $error)))) ?></strong>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- FILTERS -->
        <div class="bs-example4" data-example-id="contextual-table">

            <?= form_open($modifierRoute . '/index'); ?><?= csrf_field() ?>
            <div class="row" style="margin-bottom:15px;">

                <div class="col-md-2">
                    <label>Service</label>
                    <input type="text" name="service_name" class="form-control" placeholder="Search service name" value="<?= esc($selected_service ?? '') ?>">
                </div>    
                <?php if (!$master): ?>
                <div class="col-md-2">
                    <label>Customer</label>
                    <input type="text" name="customer_name" class="form-control" placeholder="Search customer name" value="<?= esc($selected_customer ?? '') ?>">
                </div>
                <?php endif; ?>
                <!-- CHARGE NAME -->
                <div class="col-md-2">
                    <label>Charge Name</label>
                    <input type="text" name="charge_name" class="form-control" placeholder="Search charge name" value="<?= esc($selected_charge ?? '') ?>">
                </div>

                <!-- BILLING TYPE -->
                <?php if ($master): ?>
                <div class="col-md-2">
                    <label>Billing Type</label>
                    <select name="billing_type" class="form-control">
                        <option value="All">All</option>
                        <option value="SALE"     <?= ($selected_billing=="SALE")?'selected':'' ?>>SALE</option>
                        <option value="PURCHASE" <?= ($selected_billing=="PURCHASE")?'selected':'' ?>>PURCHASE</option>
                    </select>
                </div>
                <?php endif; ?>

                <!-- STATUS -->
                <div class="col-md-2">
                    <label>status</label>
                    <select name="status" class="form-control">
                        <option value="All">All</option>
                        <option value="1" <?= ($selected_status=="1")?'selected':'' ?>>Active</option>
                        <option value="0" <?= ($selected_status=="0")?'selected':'' ?>>Inactive</option>
                    </select>
                </div>


            <!-- APPLY BUTTON -->

                <div class="col-md-2" style=" margin-top: 23px; ">
                    <input type="submit" name="apply" value="Apply" class="btn btn-primary" style="width:100%;">
                </div>
                <div class="col-md-2" style=" margin-top: 23px; ">
                    <button type="submit" name="reset" value="1" class="btn btn-default" style="width:100%;">Reset</button>
                </div>


            <?= form_close(); ?>
                        </div>
        <div class="clearfix"></div> <div class="clearfix"></div>
            <div class="bs-example4" data-example-id="contextual-table">
            <!-- TABLE -->
            <table class="table table-responsive table-bordered" id="example">
                <thead>
                    <tr>
                        <th>Sr.No.</th>
                        <th>Charge Name</th>
                        <th>Billing Type</th>
                        <th>Fixed Amount</th>
                        <th>Min Amount</th>
                        <th>Fuel Surcharge Applicable</th>
                        <th>Service</th>
                        <?php if (!$master): ?><th>Customer</th><?php endif; ?>
                        <th>Status</th>
                        <th>Effective From</th>
                        <th>Effective To</th>
                        <th>Action</th>
                    </tr>
                </thead>
 
                <tbody>
                    <?php if(empty($code)): ?>
                        <tr>
                            <td colspan="<?= $master ? 11 : 12; ?>" class="text-center" style="font-weight:bold; color:#d00;">
                                No Data Found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php if(empty($count)) { $count=0; } ?>
                        <?php foreach($code as $row): $count++; ?>
                            <tr>
                                <td><?= $count; ?></td>
                                <td> <?= isset($charge_map[$row->charge_id]) ? $charge_map[$row->charge_id] : 'N/A'; ?></td>
                                <td><?= esc($row->billing_type) ?></td>
                                <td><?= esc($row->fixed_amount) ?></td>
                                <td><?= esc($row->min_amount) ?></td>
                                <td><?= $row->is_fuel_surcharge_applicable ? 'Yes' : 'No' ?></td>
                                <td>
                                    <?php
                                    if (!empty($row->service_id)) {

                                        $service_ids = explode(',', $row->service_id);
                                        $service_names = [];

                                        foreach ($service_ids as $sid) {
                                            if (isset($service_map[$sid])) {
                                                $service_names[] = $service_map[$sid];
                                            }
                                        }

                                        $total = count($service_names);

                                        if ($total > 2) {

                                            echo implode(', ', array_slice($service_names, 0, 2));

                                            echo '<span class="extra-services d-none">';
                                            echo ', ' . implode(', ', array_slice($service_names, 2));
                                            echo '</span>';

                                            echo ' <a href="javascript:void(0);" class="show-more-service text-primary"> + More</a>';

                                        } else {
                                            echo implode(', ', $service_names);
                                        }

                                    } else {
                                        echo 'N/A';
                                    }
                                    ?>
                                    </td>
                                <?php if (!$master): ?>
                                <td>
                                    <?php
                                    $customerIds = array_unique(array_filter(array_map('intval', explode(',', (string)$row->customer_id))));
                                    $customerNames = array_map(static function ($id) use ($customer_map) {
                                        return $customer_map[$id] ?? ['code' => '', 'username' => 'Customer #' . $id];
                                    }, $customerIds);
                                    ?>
                                    <button type="button" class="btn btn-info btn-sm"
                                            data-toggle="modal" data-target="#modifierCustomersModal"
                                            data-customers="<?= esc(json_encode(array_values($customerNames), JSON_INVALID_UTF8_SUBSTITUTE)); ?>">
                                        View
                                    </button>
                                </td>
                                <?php endif; ?>
                                <td>    
                                    <span class="<?= $row->status==1?'text-success':'text-danger'; ?>">
                                        <?= $row->status==1 ? "Active" : "Inactive"; ?>
                                    </span>
                                </td>

                                <td><?= esc($row->effective_from) ?></td>
                                <td><?= esc($row->effective_to) ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="btn btn-info btn-sm viewBtn" data-id="<?= esc($row->id) ?>">View</button>
                                        <?php if ($master && in_array('Add Rate Modifier', $GLOBALS['permission'])): ?>
                                            <?= anchor($modifierRoute . '/assign/' . $row->id, 'Assign to Customer', ['class' => 'btn btn-success btn-sm']); ?>
                                        <?php endif; ?>
                                        <?php if ($master && in_array("Edit Rate Modifier", $GLOBALS['permission'])): ?>
                                        <?= anchor($modifierRoute . '/edit/'.$row->id,'Edit', ['class'=>'btn btn-primary btn-sm']); ?>
                                        <?php endif; ?>
                                        <?php if (!empty($canDeleteModifier)): ?>
                                        <?= form_open($modifierRoute . '/delete', ['onsubmit'=>'return validate(this);', 'class'=>'deleteForm']); ?><?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= esc($row->id) ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        <?= form_close(); ?>
                                        <?php endif; ?>
                                    </div>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>

            </table>
            <?= $links; ?>
        </div>

        </div>

        </div>
    </div>
 </div>

 <!-- AJAX VIEW MODAL -->
<?php if (!$master): ?>
<div class="modal fade" id="modifierCustomersModal" tabindex="-1" aria-labelledby="modifierCustomersTitle" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                <h5 class="modal-title" id="modifierCustomersTitle">Assigned Customers</h5>
            </div>
            <div class="modal-body">
                <div class="form-group" id="modifierCustomerSearchGroup">
                    <label for="modifierCustomerSearch">Search customers</label>
                    <input type="search" class="form-control" id="modifierCustomerSearch" placeholder="Code, username, first name or last name">
                </div>
                <div id="modifierCustomersList" style="max-height:50vh;overflow-y:auto;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
$(function () {
    var search = $('#modifierCustomerSearch');
    var container = $('#modifierCustomersList');
    var customers = [];

    function renderCustomers() {
        var query = search.val().trim().toLowerCase();
        container.empty();
        if (!customers.length) {
            container.text('All Customers');
            return;
        }
        var table = $('<table class="table table-bordered table-striped">').appendTo(container);
        table.append('<thead><tr><th scope="col">Customer Code</th><th scope="col">First Name</th></tr></thead>');
        var body = $('<tbody>').appendTo(table);
        customers.forEach(function (customer) {
            var values = [customer.code, customer.username, customer.first, customer.last];
            if (!values.join(' ').toLowerCase().includes(query)) return;
            var row = $('<tr>').appendTo(body);
            $('<td>').text(customer.code || '—').appendTo(row);
            $('<td>').text(customer.first || '—').appendTo(row);
        });
        if (!body.children().length) {
            body.append('<tr><td colspan="2">No matching customers.</td></tr>');
        }
    }

    search.on('input', renderCustomers);
    $('#modifierCustomersModal').on('show.bs.modal', function (event) {
        customers = JSON.parse($(event.relatedTarget).attr('data-customers') || '[]');
        search.val('');
        $('#modifierCustomerSearchGroup').toggle(customers.length > 0);
        renderCustomers();
    });
});
</script>
<?php endif; ?>
<div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" style="color: blue;"><?= $modifierTitle ?> Details</h5>
        <button type="button" class="close" data-dismiss="modal" style="">&times;</button>

      </div>

      <div class="modal-body" id="modalContent">
        Loading...
      </div>

      <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

<script>

    $('#exportSampleBtn').on('click', function() {
        window.location.href = "<?= site_url($modifierRoute . '/export_sample_rate'); ?>";
    });
    $('#exportBtn').on('click', function() { 
        window.location.href = "<?= site_url($modifierRoute . '/export_all'); ?>";
    });

    $(document).on("click", ".viewBtn", function () {
        
        let id = $(this).data("id");
        $("#modalContent").html("Loading...");

        $.ajax({
            url: "<?= site_url($modifierRoute . '/view_ajax/') ?>" + id,
            method: "GET",
            success: function(response) {
                $("#modalContent").html(response);
                $("#viewModal").modal("show");
            },
            error: function() {
                $("#modalContent").html("<p class='text-danger'>Failed to load data.</p>");
            }
        });
    });
    $(document).on('click', '.show-more', function () {
        let btn = $(this);
        let target = btn.data('target');
        let items = btn.closest('td').find('.' + target);

        if (items.hasClass('d-none')) {
            items.removeClass('d-none');
            btn.text('Show Less');
        } else {
            items.addClass('d-none');
            btn.text('+ More');
        }
    });

    $(document).on('click', '.show-more-service', function () {

    let btn = $(this);
    let items = btn.closest('td').find('.extra-services');

    if (items.hasClass('d-none')) {
        items.removeClass('d-none');
        btn.text(' Show Less');
    } else {
        items.addClass('d-none');
        btn.text(' + More');
    }
});



</script>
