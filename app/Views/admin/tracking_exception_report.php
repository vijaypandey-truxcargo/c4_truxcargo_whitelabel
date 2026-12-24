    <style>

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
.filter-bar {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: nowrap;
}

.filter-bar input,
.filter-bar select {
    width: 140px;
}

.filter-bar input[name="event_desc"] {
    width: 200px;
}
#example_wrapper{
    margin-top: 24px;
}
.modal-header .close {
    margin-top: -35px;
    width: 21px;
    color: red;
    font-size: 28px;
}
#confirmMailModal .modal-dialog {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) !important;
    margin: 0;
    width: 400px;
}

#confirmMailModal .modal-content{
    border-radius:8px;
}

</style>
<div id="page-wrapper">
	<div class="col-md-12 graphs">
		<div class="xs">
			<h3 class="pull-left"><?= $page_title;?></h3>
			<a href="<?= base_url('admin/TrackingExceptionReport/cs_overview'); ?>" class="btn btn-primary">CS Overview</a>
            <a href="<?= base_url('admin/TrackingExceptionReport/export'); ?>" class="btn btn-success pull-right"><i class="fa fa-download"></i> Export All NDR</a>
			<div class="clearfix"></div>
			<!-- ALERT -->
			<?php if($this->session->flashdata('error')): ?>
				<div class="alert <?= $this->session->flashdata('error_class'); ?>">
					<?= $this->session->flashdata('error'); ?>
				</div>
				<?php endif; ?>
					<div class="bs-example4" style="overflow-x: scroll; width: 100%;">
						<div class="custom-tab">
							<div class="tab-content">
								<div class="tab-pane active">
									<div class="col-lg-12">
                                        <?= form_open('admin/TrackingExceptionReport/index', ['class' => 'form-inline']); ?>

                                       <div class="col-lg-12">

                                            <?= form_open('admin/TrackingExceptionReport/index'); ?>

                                            <div class="filter-bar">

                                                <input type="text" name="awb" class="form-control" 
                                                    value="<?= $this->session->userdata('awb');?>" placeholder="AWB">

                                                <input type="text" name="event_code" class="form-control" 
                                                    value="<?= $this->session->userdata('event_code');?>" placeholder="Event Code">

                                                <input type="text" name="event_desc" class="form-control" 
                                                    value="<?= $this->session->userdata('event_desc');?>" placeholder="Event Desc">

                                                <select class="form-control" name="date" id="date" onchange="dateSearch()">
                                                    <option value="All">All</option>
                                                    <option value="Today" <?=($this->session->userdata('date')=='Today')?'selected':''; ?>>Today</option>
                                                    <option value="Yesterday" <?=($this->session->userdata('date')=='Yesterday')?'selected':''; ?>>Yesterday</option>
                                                    <option value="7 Days" <?=($this->session->userdata('date')=='7 Days')?'selected':''; ?>>Last 7 Days</option>
                                                    <option value="30 Days" <?=($this->session->userdata('date')=='30 Days')?'selected':''; ?>>Last 30 Days</option>
                                                    <option value="This Month" <?=($this->session->userdata('date')=='This Month')?'selected':''; ?>>This Month</option>
                                                    <option value="Last Month" <?=($this->session->userdata('date')=='Last Month')?'selected':''; ?>>Last Month</option>
                                                    <option value="Custom Range" <?=($this->session->userdata('date')=='Custom Range')?'selected':''; ?>>Custom Range</option>
                                                </select>

                                                <input type="date" name="date1" id="show"
                                                    class="form-control"
                                                    value="<?= $this->session->userdata('date1');?>"
                                                    style="display:<?= ($this->session->userdata('date1'))?'block':'none'; ?>;">

                                                <input type="date" name="date2" id="show1"
                                                    class="form-control"
                                                    value="<?= $this->session->userdata('date2');?>"
                                                    style="display:<?= ($this->session->userdata('date2'))?'block':'none'; ?>;">

                                               <button type="submit" name="apply" value="Apply" class="btn btn-primary">Apply</button>
                                               
                                                <a href="<?= base_url('admin/TrackingExceptionReport/index/all'); ?>" 
                                                class="btn btn-default">Reset</a>

                                            </div>

                                            <?= form_close(); ?>

                                            </div>

                                        <?= form_close(); ?>
                                        </div>
                                         <div class="clearfix"></div>
									<!-- TABLE -->
									 <table class="table table-responsive" id="example">
										<thead>
											<tr>
												<th>#</th>
												<th>AWB</th>
												<th>Customer</th>
												<th>Vendor</th>
												<th>Event Code</th>
												<th>Event Desc</th>
												<th>Event Date</th>
												<th>Expected Date</th>
												<th width="10%">Comment</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											<?php if(!empty($res)) { $i=1; foreach($res as $row){ ?>
												<tr>
													<td>
														<?= $i++; ?>
													</td>
													<td>
                                                        <a href="<?= html_escape(base_url('admin/dashboard/summary') . '?lrn=' . rawurlencode((string) $row->awb_no)); ?>" target="_blank" rel="noopener noreferrer">
                                                            <?= html_escape($row->awb_no); ?>
                                                        </a>
                                                    </td>
													<td>
														<?= $row->customer_name; ?>
													</td>
													<td>
														<?= $row->vendor_name; ?>
													</td>
													<td>
														<?= $row->event_code; ?>
													</td>
													<td>
														<?= $row->event_desc; ?>
													</td>
													<td>
													    <?php
													        $date = DateTime::createFromFormat('d/m/Y h:i A', $row->event_datetime);
                                                                echo $date ? $date->format('d M Y h:i A') : '';
													    ?>
													</td>
													<td>
														<?= $row->expected_date; ?>
													</td>
													<td>
														<i class="fa fa-comment view-icon"
															onclick="view_comment(<?= $row->id; ?>)"
															data-toggle="modal"
															data-target="#view-comment">
														</i>
													<?php if (!empty($unread_counts[$row->id])): ?>
                                                        <button type="button" class="btn btn-danger btn-xs ndr-unread-badge" id="ndr-unread-<?= (int)$row->id ?>" onclick="view_comment(<?= (int)$row->id ?>)" data-toggle="modal" data-target="#view-comment"><?= (int)$unread_counts[$row->id] ?> New</button>
                                                    <?php endif; ?>
													</td>
													<td>
														<i class="fa fa-edit edit-icon"
															onclick="reply(this,<?= $row->id; ?>)"
															data-awb="<?= $row->awb_no; ?>"
															data-toggle="modal"
															data-target="#reply">
														</i>
														</i> <i class="fa fa-envelope" onclick="confirmSendMail(this,<?= $row->login_id; ?>)" aria-hidden="true" style="font-size:18px;color:chocolate;cursor:pointer;margin-left:6px;"> </i>
													</td>
												</tr>
												<?php }} else { ?>
													<tr>
														<td colspan="9" align="center">No Data Found</td>
													</tr>
													<?php } ?>
										</tbody>
									</table>
									<p class="pagination">
										<?= $links; ?>
									</p>
								</div>
							</div>
						</div>
					</div>
		</div>
	</div>
</div>
<div class="modal fade" id="awbModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            
            <div class="modal-header">
                <h4 class="modal-title">AWB Details</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body" id="awbModalBody">
                Loading...
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="view-comment">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="view-comment1"></div>
    </div>
</div>
<div class="modal fade" id="reply">
    <div class="modal-dialog">
        <div class="modal-content" id="reply1"></div>
    </div>
</div>
<!-- LOADER -->
<div class="loader" id="loader">
    <img src="<?= base_url('assets/images/loading.gif'); ?>">
</div>

<div class="modal fade" id="confirmMailModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Confirmation</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body text-center">
                <p>Are you sure you want to send this mail?</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">
                    Cancel
                </button>

                <button type="button" class="btn btn-success" id="confirmSendBtn">
                    Yes, Send
                </button>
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

<!-- SCRIPT -->
<script>
function dateSearch() {
	var opt = document.getElementById("date").value;
	if(opt === 'Custom Range') {
		document.getElementById("show").style.display = 'block';
		document.getElementById("show1").style.display = 'block';
	} else {
		document.getElementById("show").style.display = 'none';
		document.getElementById("show1").style.display = 'none';
	}
}

$(document).on('click', '.view-awb', function(){
    var awb = $(this).data('awb');
    view_awb(awb);
});

function view_awb(awb){
    // $.ajax({
    //     type: "POST",
    //     url: '<?php echo base_url() ?>index.php/admin/TrackingExceptionReport/view_awb',
    //     data: {[csrfName]: csrfHash, awb: awb},
    //     success:function(data) { 
    //         $('#awbModalBody').html(data); 
    //         $('#awbModal').modal('show');
    //     },
    //     error:function(){ alert('fail'); }
    // });
    window.open(<?= json_encode(base_url('admin/dashboard/summary')); ?> + '?lrn=' + encodeURIComponent(awb), '_blank', 'noopener,noreferrer');
}

function view_comment(id) {
    $.post('<?= base_url() ?>index.php/admin/TicketingNdr/view_comment', {
        [csrfName]: csrfHash,
        id: id
    }, function (data) {
        $('#view-comment1').html(data);
        $('#ndr-unread-' + id).remove();
    }); 
}

function reply(button, id) {
    var awb = $(button).data('awb');

    $.post('<?= base_url() ?>index.php/admin/TicketingNdr/reply', {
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

    $.ajax({
        type: "POST",
        url: '<?= base_url() ?>index.php/admin/TicketingNdr/submit',
        data: {
            [csrfName]: csrfHash,
            id: id,
            comment: comment,
            status: status
        },
        beforeSend: function () {
            $('#loader').show();
        },
        success: function (data) {
            $('#loader').hide();
            $('#success').modal('show');
            $('#reply').modal('hide');
            $('#success-body').html(data);
        }
    });
}


function confirmSendMail(button, login_id) {

    $('#confirmMailModal').modal({
        backdrop: 'static',
        keyboard: false
    });

    $('#confirmMailModal').modal('show');

    $('#confirmSendBtn').off('click').on('click', function () {

        $('#confirmMailModal').modal('hide');

        $.ajax({
            type: "POST",
            url: '<?= base_url() ?>index.php/admin/TrackingExceptionReport/send_mail',
            dataType: 'json',
            data: {
                [csrfName]: csrfHash,
                login_id: login_id
            },
            beforeSend: function () {
                $('#loader').show();
                $(button).css('pointer-events','none');
            },
            success: function (data) {
                $('#loader').hide();

                if (data && data.status === true) {
                    $('#success-body').text(data.message);
                    $('#success').modal('show');
                } else {
                    alert((data && data.message) || 'Mail sending failed.');
                }
            },
            error: function () {
                $('#loader').hide();
                alert('Something went wrong.');
            },
            complete: function () {
                $(button).css('pointer-events','auto');
            }
        });

    });
}

</script>