<style>
    .ndr-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }
    .ndr-filters > .ndr-field {
        flex: 1 1 180px;
        min-width: 0;
    }
    .ndr-filters > .ndr-field-wide {
        flex-basis: 220px;
    }
    .ndr-filters > .ndr-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .edit-icon {
        font-size: 18px;
        color: #007bff;
        cursor: pointer;
        transition: 0.2s;
    }

    .edit-icon:hover {
        color: #0056b3;
    }

    .view-icon {
        font-size: 20px;
        color: #214322;
        cursor: pointer;
        transition: 0.2s ease-in-out;
    }

    .view-icon:hover {
        color: #0056b3;
        transform: scale(1.1);
    }
    
    .mail-icon {
        font-size: 18px;
        color: #ff9800;
        cursor: pointer;
        transition: 0.2s;
        margin-left: 8px;
    } 

    .edd-action-column {
        min-width: 76px;
        white-space: nowrap;
    }
    .edd-actions {
        display: inline-flex;
        align-items: center;
        flex-wrap: nowrap;
        gap: 10px;
    }
    .edd-actions .mail-icon {
        margin-left: 0;
    }

    .mail-icon:hover {
        color: #e68900;
    }
    
</style>

<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">

            <h3 class="pull-left"><?= $page_title; ?></h3>
            <div class="clearfix"></div>

            <!-- ALERT -->
            <div class="row">
                <div class="col-lg-12">
                    <?php 
                    $error = session()->getFlashdata('error');
                    $error_class = session()->getFlashdata('error_class');
                    if ($error):
                    ?>
                        <div class="alert alert-dismissible <?= $error_class; ?>">
                            <strong><?= $error; ?></strong>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bs-example4" style="overflow-x: scroll; width:96%;">

                <div class="custom-tab">
                    <div class="tab-content">
                        <div class="tab-pane active" id="1">

                            <!-- FILTER FORM -->
                            <div class="col-lg-12">
                                <?= form_open('admin/ticketingNdr/index', ['class' => 'ndr-filters']); ?><?= csrf_field() ?>

                                <!-- USER -->
                                <div class="ndr-field ndr-field-wide">
                                    <select class="form-control" name="login_id">
                                        <option value="All">All Members</option>
                                        <?php foreach ($key as $member): ?>
                                            <option value="<?= $member->id; ?>"
                                                <?= (($filters['login_id'] ?? '') == $member->id) ? 'selected' : ''; ?>>
                                                <?= esc($member->first . ' ' . $member->last . ' (' . $member->code . ')'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- AWB -->
                                <div class="ndr-field ndr-field-wide">
                                    <input type="text"
                                        class="form-control"
                                        name="lrn"
                                        value="<?= esc($filters['lrn'] ?? '', 'attr'); ?>"
                                        placeholder="Search by AWB No.">
                                </div>

                                <!-- STATUS -->
                                <div class="ndr-field">
                                    <select class="form-control" name="status">
                                        <option value="All">Status</option>
                                        <option value="Open" <?= (($filters['status'] ?? '') == 'Open') ? 'selected' : ''; ?>>Open</option>
                                        <option value="Pending" <?= (($filters['status'] ?? '') == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Close" <?= (($filters['status'] ?? '') == 'Close') ? 'selected' : ''; ?>>Close</option>
                                    </select>
                                </div>

                                <!-- DATE FILTER -->
                                <div class="ndr-field">
                                    <select class="form-control" name="date" id="date" onchange="dateSearch()">
                                        <option value="All">All</option>
                                        <option value="Today" <?= (($filters['date'] ?? '') == 'Today') ? 'selected' : ''; ?>>Today</option>
                                        <option value="Yesterday" <?= (($filters['date'] ?? '') == 'Yesterday') ? 'selected' : ''; ?>>Yesterday</option>
                                        <option value="7 Days" <?= (($filters['date'] ?? '') == '7 Days') ? 'selected' : ''; ?>>Last 7 Days</option>
                                        <option value="30 Days" <?= (($filters['date'] ?? '') == '30 Days') ? 'selected' : ''; ?>>Last 30 Days</option>
                                        <option value="This Month" <?= (($filters['date'] ?? '') == 'This Month') ? 'selected' : ''; ?>>This Month</option>
                                        <option value="Last Month" <?= (($filters['date'] ?? '') == 'Last Month') ? 'selected' : ''; ?>>Last Month</option>
                                        <option value="Custom Range" <?= (($filters['date'] ?? '') == 'Custom Range') ? 'selected' : ''; ?>>Custom Range</option>
                                    </select>
                                </div>

                                <!-- DATE RANGE -->
                                <div class="ndr-field" id="show" style="display:<?= ($filters['date'] ?? '') === 'Custom Range' ? 'block' : 'none'; ?>;">
                                    <input type="date" name="date1" class="form-control"
                                        value="<?= esc($filters['date1'] ?? '', 'attr'); ?>">
                                </div>

                                <div class="ndr-field" id="show1" style="display:<?= ($filters['date'] ?? '') === 'Custom Range' ? 'block' : 'none'; ?>;">
                                    <input type="date" name="date2" class="form-control"
                                        value="<?= esc($filters['date2'] ?? '', 'attr'); ?>">
                                </div>

                                <!-- ACTION -->
                                <div class="ndr-actions" id="apply">
                                    <input type="submit" name="apply" value="Apply" class="btn btn-primary">
                                    <a href="<?= site_url('admin/ticketingNdr/index/all'); ?>" class="btn btn-default">Reset</a>
                                    <button id="exportBtn" type="button" class="btn btn-success">
                                        Export All
                                    </button>
                                </div>

                                <?= form_close(); ?>
                            </div>

                            <!-- TABLE -->
                            <table class="table table-responsive" id="example">
                                <thead>
                                    <tr>
                                        <th>Sr.No.</th>
                                        <th width="15%">Date </th>
                                        <th>UserId</th>
                                        <th>Tracking No</th>
                                        <th>EDD</th>
                                        <th width="10%">Panel</th>
                                        <th width="10%">Payment Mode</th>
                                        <th>Status</th>
                                        <th width="10%">Comment</th>
                                        <th class="edd-action-column">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php $count = $count + 1; foreach ($res as $row): ?>
                                        <tr>
                                            <td><?= $count++; ?></td>
                                            <td><?= !empty($row->created_date) ? date('d M Y', strtotime($row->created_date)) : ''; ?></td>
                                            <td><?= $user($row->login_id); ?></td>
                                            <td> <a href="javascript:void(0);" 
                                                class="view-awb" data-awb="<?= esc($row->awb_no, 'attr') ?>">
                                                    <?= esc($row->awb_no ?? '') ?>
                                                </a>
                                            </td>
                                            <td><?= esc($row->expected_date ?? '') ?></td>
                                            <td><?= esc($row->panel ?? '') ?></td>
                                            <td><?= esc($row->mode ?? '') ?></td>
                                            <td><?= esc($row->status ?? '') ?></td>

                                            <td>
                                                <i class="fa fa-comment view-icon"
                                                    onclick="view_comment(<?= $row->id; ?>)"
                                                    data-toggle="modal"
                                                    data-target="#view-comment">
                                                </i>
                                            </td>

                                            <td class="edd-action-column"><span class="edd-actions">
                                                <i class="fa fa-edit edit-icon"
                                                    onclick="reply(this,<?= $row->id; ?>)"
                                                    data-awb="<?= esc($row->awb_no ?? '') ?>"
                                                    data-toggle="modal"
                                                    data-target="#reply">
                                                </i> 
                                                  
                                                <i class="fa fa-envelope mail-icon" onclick="openMailConfirm(this,<?= $row->id; ?>)" data-awb="<?= esc($row->awb_no ?? '') ?>" title="Send Mail"> </i></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <?= $links; ?>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- LOADER -->
<div class="loader" id="loader">
    <img src="<?= base_url('assets/images/loading.gif'); ?>">
</div>

<div class="modal fade" id="mailConfirmModal">
    <div class="modal-dialog modal-sm" style="margin:0 auto;top:50%;transform:translateY(-50%);">
        <div class="modal-content">
            <div class="modal-header" style="display:flex;align-items:center;justify-content:space-between;">
                <h4 class="modal-title" style="margin:0;">Confirm Mail</h4>
                <button type="button" class="close" data-dismiss="modal" style="margin:0;line-height:1;">&times;</button>
            </div>
            <div class="modal-body">
                <p id="mailConfirmText" style="margin-bottom:0;"></p>
                <input type="hidden" id="mailConfirmId">
                <input type="hidden" id="mailConfirmAwb">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" onclick="sendTicketMail()">Send Mail</button>
            </div>
        </div>
    </div>
</div>

<!-- SUCCESS MODAL -->
<div class="modal fade" id="success">
    <div class="modal-dialog modal-sm">
        <div class="modal-content text-center p-3">
            <div class="modal-body">
                <div style="font-size:50px; color:green;">
                    <i class="fa fa-check-circle"></i>
                </div>
                <h4>Success</h4>
                <p id="success-body"></p>
                <button class="btn btn-success btn-sm" onclick="location.reload()">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- MODALS -->
<div class="modal fade" id="reply">
    <div class="modal-dialog">
        <div class="modal-content" id="reply1"></div>
    </div>
</div>

<div class="modal fade" id="view-comment">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="view-comment1"></div>
    </div>
</div>

<div class="modal fade" id="awbModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            
            <div class="modal-header">
                <h4 class="modal-title">AWB Details</h4>
                <button type="button" class="close" data-dismiss="modal" style="margin-top: -31px; font-size: 30px; color: red;">&times;</button>
            </div>

            <div class="modal-body" id="awbModalBody">
                Loading...
            </div>

        </div>
    </div>
</div>

<script>
function reply(button, id) {
    var awb = $(button).data('awb');

    $.post('<?= site_url('admin/ticketingNdr/reply') ?>', {
        [csrfName]: csrfHash,
        id: id,
        awb: awb
    }, function (data) {
        $('#reply1').html(data);
    }).fail(function () {
        alert('fail');
    });
}

function submitComment(id) {
    var comment = $('#comment').val();
    var status = $('#status').val();
    var delay = status === 'Close' ? '' : $('#delay').val();

    $.ajax({
        type: "POST",
        url: '<?= site_url('admin/ticketingNdr/submit') ?>',
        data: {
            [csrfName]: csrfHash,
            id: id,
            comment: comment,
            status: status,
            delay: delay
        },
        beforeSend: function () {
            $('#loader').show();
        },
        success: function (data) {
            $('#success').modal('show');
            $('#reply').modal('hide');
            $('#success-body').html(data);
        },
        error: function (xhr) {
            var message = 'Unable to update ticket.';
            if (xhr.responseText && xhr.responseText.trim() !== '') {
                message = xhr.responseText.replace(/<[^>]*>/g, '').trim();
            }
            alert(message);
        },
        complete: function () {
            $('#loader').hide();
        }
    });
}

$(document).on('change', '#status', function () {
    var isClosed = $(this).val() === 'Close';
    $('#delay-wrapper').toggle(!isClosed);
    if (isClosed) {
        $('#delay').val('');
    }
});

function view_comment(id) {
    $.post('<?= site_url('admin/ticketingNdr/view_comment') ?>', {
        [csrfName]: csrfHash,
        id: id
    }, function (data) {
        $('#view-comment1').html(data);
    });
}

$('#exportBtn').click(function () {
    window.location.href = "<?= site_url('admin/ticketingNdr/export_ticket_ndr'); ?>";
});

function dateSearch() {
    var opt = $("#date").val();

    if (opt === 'Custom Range') {
        $('#show, #show1').show();
    } else {
        $('#show, #show1').hide();
    }
}

$(document).on('click', '.view-awb', function(){
    var awb = $(this).data('awb');
    view_awb(awb);
});

function view_awb(awb){
    $.ajax({
        type: "POST",
        url: '<?= site_url('admin/ticketingNdr/view_awb') ?>',
        data: {[csrfName]: csrfHash, awb: awb},
        success:function(data) { 
            $('#awbModalBody').html(data); 
            $('#awbModal').modal('show');
        },
        error:function(){ alert('fail'); }
    });
}

function openMailConfirm(button, id) {
    var awb = $(button).data('awb');
    var safeAwb = $('<div/>').text(awb).html();

    $('#mailConfirmId').val(id);
    $('#mailConfirmAwb').val(awb);
    $('#mailConfirmText').html('Do you want to send delayed delivery mail for AWB <strong>' + safeAwb + '</strong>?');
    $('#mailConfirmModal').modal('show');
}

function sendTicketMail() {
    var id = $('#mailConfirmId').val();
    var awb = $('#mailConfirmAwb').val();

    $.ajax({
        type: "POST",
        url: '<?= site_url('admin/ticketingNdr/send_ticket_mail') ?>',
        dataType: 'json',
        data: {
            [csrfName]: csrfHash,
            id: id,
            awb: awb
        },
        beforeSend: function () {
            $('#loader').show();
        },
        success: function (res) {
            $('#loader').hide();
            $('#mailConfirmModal').modal('hide');

            if (res && res.status) {
                $('#success-body').html(res.message);
                $('#success').modal('show');
            } else {
                alert((res && res.message) ? res.message : 'Mail send failed.');
            }
        },
        error: function () {
            $('#loader').hide();
            $('#mailConfirmModal').modal('hide');
            alert('fail');
        }
    });
}

</script>
<script>
$(function(){
    $('select[name="login_id"]').select2({width:'100%'});
    $(document).ajaxComplete(function(event,xhr){
        var token=xhr.getResponseHeader('X-CSRF-Token');
        if(token){
            csrfHash=token;
            $('input[type="hidden"]').filter(function(){return this.name===csrfName;}).val(token);
        }
    });
});
</script>