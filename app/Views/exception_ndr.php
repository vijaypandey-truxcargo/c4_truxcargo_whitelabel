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
</style>

<style>.weight-reconciliation-tabs .nav-link {padding:12px 44px;}
    .weight-reconciliation-tabs .nav-link.active { background: linear-gradient(90deg, #7939CC 0%, #4656A3 100%);box-shadow: 0px 4px 4px 0px rgba(121, 57, 204, 0.20);}
    #datatable_wrapper .my-3{ margin-top: 0 !important}
    .active .badge{background-color: #fff !important; color: #000;}
    .badge{ margin-left: 5px;  border-radius: 9px; background-color: #713dc6 !important} </style>

<div class="content-inner hlo container-fluid" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $page_title;?></h3>
        </div>
        <div>      
            <a href="<?= base_url('ExceptionNdr/export_exception');?>" target="_blank" class="btn btn-warning btn-report ">
                <i class="fa fa-download"></i> Report
            </a>
        </div> 
    </div> 

    <div class="row">
        <div class="col-md-12">
            <div class="weight_reconcilation_bg mb-4" style="padding: 2rem;">

                <?= form_open('ExceptionNdr',['class'=>'rate_form']);?>

                <div class="row">

                    <div class="col-lg-2">                      
                        <div class="form-group">
                            <input type="text"
                                   name="awb"
                                   placeholder="Search BY AWB No"
                                   class="form-control"
                                   value="<?= $filter_awb;?>">                   
                        </div>
                    </div>

                    <div class="col-lg-2">
                        <div class="form-group">
                            <input type="text"
                                   name="event_code"
                                   placeholder="Search BY Event Code"
                                   class="form-control"
                                   value="<?= $filter_event_code;?>">                   
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="form-group">
                            <input type="text"
                                   name="event_desc"
                                   placeholder="Search BY Event Description"
                                   class="form-control"
                                   value="<?= $filter_event_desc;?>">                   
                        </div>
                    </div>

                    <div class="border-end" style="width:1%; height: auto"></div>

                   <div class="col-lg-2" id="apply">
                        <p class="input-group">
                            <button type="submit"
                                    name="apply"
                                    class="btn btn-success btn-green-gradient w-100">

                                <i class="fa fa-search" style="font-size: 12px;"></i>
                                Apply

                            </button>
                        </p>   
                    </div>

                    <div class="col-lg-2">
                        <p class="input-group">
                            <a href="<?= base_url('ExceptionNdr/index/all');?>"
                            class="btn btn-danger w-100">

                                <i class="fa fa-refresh" style="font-size: 12px;"></i>
                                Reset

                            </a>
                        </p>
                    </div>

                </div>

                <?= form_close();?>

            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-lg-12 mt-3">
            <div class="card">

                <div class="card-body">

                    <div class="table-responsive border rounded">

                        <table class="table">

                            <thead>
                                <tr> 
                                    <th>EVENT TYPE</th>    
                                    <th>AWB NO</th>
                                    <th>EVENT CODE</th>                                           
                                    <th>EVENT DESCRIPTION</th>    
                                    <th width="10%">COMMENT</th>            
                                    <th>CREATED DATE</th>
                                    <th>ADD COMMENT</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if(!empty($res)){ ?>

                                    <?php foreach ($res as $row): ?>

                                        <tr>
                                         <?php if($row->entry_type == 'EDD'){ ?>

                                           <td style=" color: crimson; "> <b> EDD </b></td>

                                        <?php }else{ ?>

                                            <span style="color:blue;">
                                            <td style=" color: green; "> <b> NDR</b></td>
                                            </span>

                                        <?php } ?>
                                        
                                            
                                            <td>
                                                <a href="javascript:void(0);" 
                                                onclick="view_awb('<?= $row->awb_no ?>')">
                                                    <?= $row->awb_no; ?>
                                                </a>
                                            </td>

                                            <td><?= $row->event_code;?></td>

                                            <td><?= $row->event_desc;?></td>
                                            <td>
                                                <i class="fa fa-comment view-icon"
                                                    onclick="view_comment(<?= $row->id; ?>)"
                                                    data-toggle="modal"
                                                    data-target="#view-comment">
                                                </i>
                                                <?php if (!empty($unread_counts[$row->id])): ?>
                                                    <button type="button" class="btn btn-danger btn-sm" id="client-ndr-unread-<?= (int)$row->id ?>" onclick="view_comment(<?= (int)$row->id ?>)"><?= (int)$unread_counts[$row->id] ?> New</button>
                                                <?php endif; ?>
                                            </td>
                                           

                                            <td>
                                                <?= date('d-M-Y h:i A',strtotime($row->created_date));?>
                                            </td>

                                            <!-- <td>
                                                <i class="fa fa-edit edit-icon"
                                                    onclick="reply(this,<?= $row->id; ?>)"
                                                    data-awb="<?= $row->awb_no; ?>"
                                                    data-toggle="modal"
                                                    data-target="#reply">
                                                </i>
                                            </td> -->

                                             <td>
                                                <button 
                                                    class="btn btn-primary rounded-pill btn-dispute w-100"
                                                    onclick="action(<?= $row->id; ?>)"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#reply"

                                                    <?= ($row->entry_type != 'NDR') ? 'disabled' : ''; ?>
                                                >
                                                    Take action
                                                </button>
                                            </td>
                                        </tr> 

                                    <?php endforeach;?>

                                <?php } else { ?>

                                    <tr>
                                        <td colspan="4" class="text-center">
                                            No Record Found
                                        </td>
                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                        <p class="pagination">
                            <?php echo $links; ?>
                        </p>

                    </div>

                </div>            

            </div> 
        </div>

    </div>

</div>

<div class="modal fade" id="view-comment">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Comment</h4>

                <button type="button"
                        class="close"
                        data-dismiss="modal">

                    &times;

                </button>
            </div>

            <div class="modal-body" id="comment-body">

            </div>

        </div>
    </div>
</div>

<!-- LOADER -->
<div class="loader" id="loader">
    <img src="<?= base_url('assets/images/loading.gif'); ?>">
</div>

<div class="modal fade" id="awbModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            
            <div class="modal-header">
                <h4 class="modal-title">AWB Details</h4>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="awbModalBody">
                Loading...
            </div>

        </div>
    </div>
</div>

<div id="viewCommentModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="view-comment1">
            <!-- yaha data inject ho raha hai -->
        </div>
    </div>
</div>


<!-- <div id="replyCommentModal" class="modal fade" role="dialog">    
    <div class="modal-dialog">
        <div class="modal-content" id="reply1">
            <!-- yaha data inject ho raha hai -->
        </div>
    </div>
</div> -->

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

   <div id="replyCommentModal" class="modal fade" role="dialog">    
        <div class="modal-dialog">
          <div class="modal-content modal-appoitment" id="reply1">   </div>
        </div>
    </div> 

<script>

    function view_comment(id) {
        $.post('<?= base_url() ?>index.php/ExceptionNdr/view_comment', {
            [csrfName]: csrfHash,
            id: id
        }, function (data) {
            $('#view-comment1').html(data);
            $('#client-ndr-unread-' + id).remove();
            $('#viewCommentModal').modal('show'); 
        });
    }
    
    $(document).on('submit', '#ndr-comment-form', function(e) {
        e.preventDefault();
        var form = this;
        var payload = new FormData(form);
        var file = form.querySelector('input[type=file]').files[0];
        var message = $('#ndr-comment-message');
        if (!form.comment.value.trim() && !file) { message.text('Please add a message or document.'); return; }
        if (file && (!/\.(pdf|png|jpe?g|bmp)$/i.test(file.name) || file.size < 1 || file.size > 20*1024*1024)) {
            message.text('Select an allowed document up to 20 MB.'); return;
        }
        payload.append(csrfName, csrfHash);
        $(form).find('button[type=submit]').prop('disabled', true);
        $.ajax({
            type:'POST', url:<?= json_encode(base_url('ExceptionNdr/add_comment')) ?>,
            data:payload, processData:false, contentType:false, dataType:'json',
            success:function(result) {
                if (result.csrf_hash) csrfHash = result.csrf_hash;
                if (result.success) view_comment(payload.get('id'));
                else message.text(result.message || 'Unable to save comment.');
            },
            error:function(){message.text('Unable to confirm submission. Refresh the history before retrying.');},
            complete:function(){$(form).find('button[type=submit]').prop('disabled', false);}
        });
    });

    $(document).on('click', '.view-awb', function(){
        var awb = $(this).data('awb');
        view_awb(awb);
    });

    function view_awb(awb){
        $.ajax({
            type: "POST",
            url: '<?php echo base_url() ?>index.php/ExceptionNdr/view_awb',
            data: {[csrfName]: csrfHash, awb: awb},
            success:function(data) { 
                $('#awbModalBody').html(data); 
                $('#awbModal').modal('show');
            },
            error:function(){ alert('fail'); }
        });
    }

    function action(id){
        $.ajax({
            type: "POST",
            url: '<?php echo base_url() ?>index.php/ExceptionNdr/reply',
            data: {[csrfName]: csrfHash,id:id},
            success:function(data) { 
                $('#reply1').html(data);
                $('#replyCommentModal').modal('show');
            },
            error:function(){ alert('fail'); }
        });  
    }
    
   function submit(id){
        var status = $('#status').val();
        var comment = $('#comment').val(); 
        var payload = new FormData();
        payload.append(csrfName, csrfHash);
        payload.append('id', id);
        payload.append('status', status);
        payload.append('comment', comment);
        if(status=='DEL_PDF' || status=='BD_PDF' || status=='CS_PDF') {
            var file = $('#invoice_file')[0].files[0];
            if(!file || !/\.(pdf|png|jpe?g|bmp)$/i.test(file.name) || file.size > 20 * 1024 * 1024 || file.size === 0) {
                $('#paperwork-error').text('Select a PDF, PNG, JPG, JPEG or BMP file up to 20 MB.');
                return;
            }
            payload.append('invoice_file', file);
        }
        if((status=='DEL_PHONE' || status=='CS_PHONE') && !/^[6-9][0-9]{9}$/.test(comment.trim())) {
            document.getElementById('error').innerHTML = 'Enter a valid 10-digit mobile number.';
            return;
        }
        if((status=='DEL_ADDRESS' || status=='CS_ADDRESS') && comment.trim()=='') {
            document.getElementById('error').innerHTML = 'Please enter the new address.';
            return;
        }
        if(status=='Add Comment' && comment==''){document.getElementById("error").innerHTML= "Please Add Comment!";   }
        else if(status=='Reattempt' && comment==''){document.getElementById("error").innerHTML= "Please Add Consignee Contact No!";   }
         else if(status=='Reattempt' && comment.length!=10){document.getElementById("error").innerHTML= "Invalid Consignee Contact No!";   }
        else {
            $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/ExceptionNdr/submit',
                data: payload,
                processData: false,
                contentType: false,
                 beforeSend: function() { $('#loader').css('display', 'block'); },
                success:function(data) {
                    $('#replyCommentModal').modal('hide');
                    $('#loader').css('display', 'none');
                    $('#success').modal('toggle');
                    $('#reply').modal('toggle');
                   document.getElementById("success-body").innerHTML= data; 
                },
                error:function(){  alert('fail');  }
            });  
        }
    }  

</script>