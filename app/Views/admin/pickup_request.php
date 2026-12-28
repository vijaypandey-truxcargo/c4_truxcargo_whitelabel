<style>.pickup-filter-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:10px}.pickup-filter-actions .btn{margin:0!important;white-space:nowrap}</style>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">B2B Pickup Request</h3>
 	  <div class="clearfix"></div>
          <?php if (session()->getFlashdata('branch_mail_message')) { ?>
          <div class="alert <?= session()->getFlashdata('branch_mail_sent') ? 'alert-success' : 'alert-danger'; ?>">
              <?= esc(session()->getFlashdata('branch_mail_message')); ?>
          </div>
          <?php } ?>          <div class="bs-example4" data-example-id="contextual-table">
             <?= form_open('admin/order/pickup');?><?= csrf_field() ?>
              <div class="col-lg-3">
                   <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id'] ?? '')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(($filters['login_id'] ?? '')==$key->id){echo 'selected="selected"';}?>><?= esc($key->first.' '.$key->last.' ('.$key->code.')'); ?> </option>
                         <?php }?>
                      </select>                     
                  </p>
                </div> 
              <div class="col-lg-3"> 
                  <p class="input-group">
                      <input type="text" class="form-control" id="pick" name="pick" value="<?= ($filters['pick'] ?? '');?>" placeholder="Search by Request Id">
                  </p>
                </div> 
            <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="">Select Date</option>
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
                      <input type="date" name="date1" class="form-control" value="<?= ($filters['date1'] ?? '');?>">        
                  </p>
                </div>
                  <div class="col-lg-3" id="show1" style="display:<?php if(($filters['date2'] ?? '')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= ($filters['date2'] ?? '');?>">        
                  </p>
                  </div>
                          
                  <div class="col-lg-3" id="apply">
                  <p class="pickup-filter-actions">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">      
                      <a href="<?= site_url('admin/order/pickup/all'); ?>" class="btn btn-default" style="margin-left: 8px;">Reset</a>
                      <button class="btn btn-default" type="submit" form="pickup-report-pickup"><i class="fa fa-download"></i> All Data</button>
                  </p>
                  </div>        
                <?= form_close();?>
                <?= form_open('admin/order/report_pickup',['target'=>'_blank','id'=>'pickup-report-pickup'])?><?= csrf_field() ?><?= form_close();?>
               <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
              <div class="clearfix"></div>
              <table class="table table-responsive" style="margin-top: 40px" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Member Details</th> 
                          <th>Request Date</th> 
                          <th>Request ID</th> 
                          <th>Pickup Point </th>
                          <th>Pickup Date & Time</th> 
                          <th>Package</th> 
                          <th>Center</th> 
                          <th>Panel</th><th>Branch Mail</th>
                       </tr>
                  </thead>
                  <tbody>
          <?php 
               if(empty($count)){ $count =0;} else {$count=$count;}   foreach ($code as $data):   $count++;?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $detail($data->login_id); ?></td>
                          <td><?= date('d M, Y', strtotime($data->date));?></td>
                          <td><?= $data->pickup_id;?></td>
                          <td width="20%"><b><?= $data->pickup_location;?></b><br> <?= $point($data->pickup_point);?></td>
                          <td><?= date('d M, Y', strtotime($data->pickup_date));?> <br> <?= $data->pickup_time;?></td>
                          <td><?= $data->package_count;?></td>
                          <td><?= $data->incoming_center_name;?></td>
                          <td><?= $data->panel;?></td><td><button type="button" class="btn btn-default" data-toggle="modal" data-target="#branchMailModal" data-id="<?= (int) $data->id; ?>" data-pickup="<?= esc($data->pickup_id); ?>"><i class="fa fa-envelope"></i> Branch Mail</button></td>
                          
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <?= $links; ?>
          </div>
        </div>
        
    <style>
    #branchMailModal .modal-dialog { width: 94%; max-width: 1000px; }
    #branchMailModal .modal-header { background: #f5f7fa; border-bottom: 1px solid #e1e6ec; padding: 18px 24px; }
    #branchMailModal .modal-title { font-size: 19px; font-weight: 600; }
    #branchMailModal .modal-body { padding: 22px 24px; max-height: calc(100vh - 210px); overflow-y: auto; }
    #branchMailModal .branch-mail-summary { padding: 12px 15px; margin-bottom: 18px; background: #f5f7fa; border-left: 3px solid #337ab7; }
    #branchMailModal .branch-mail-summary p { margin: 0; color: #64748b; font-size: 13px; }
    #branchMailModal .branch-mail-summary strong { color: #263238; }
    #branchMailModal label { display: block; margin-bottom: 8px; font-weight: 600; }
    #branchMailModal .branch-mail-readonly { float: right; font-size: 12px; font-weight: normal; color: #64748b; }
    #branchMailPreview { display: block; width: 100%; height: 480px; border: 1px solid #dce2e8; border-radius: 4px; background: #fff; }
    #branchMailModal .modal-footer { padding: 14px 24px; background: #f5f7fa; }
    @media (max-width: 767px) {
        #branchMailModal .modal-dialog { width: auto; margin: 10px; }
        #branchMailModal .modal-body { padding: 15px; }
        #branchMailPreview { height: 380px; }
    }
    </style>
    <div class="modal fade" id="branchMailModal" tabindex="-1" role="dialog" aria-labelledby="branchMailTitle">
        <div class="modal-dialog modal-lg" role="document"><div class="modal-content">
            <?= form_open('admin/order/send_branch_pickup_mail'); ?><?= csrf_field() ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="branchMailTitle">Send Pickup Information to Branch</h4>
            </div>
            <div class="modal-body">
                <div id="branchMailStatus" class="alert" role="alert" aria-live="polite" style="display:none"></div>
                <div class="branch-mail-summary"><p>Pickup Request: <strong id="branchMailPickup"></strong></p>
                <p>Enter the branch email address to send the pickup details shown below.</p></div>
                <input type="hidden" name="pickup_request_id" id="branchMailRequestId">
                <div class="form-group">
                    <label for="branchMailEmail">Branch Email ID</label>
                    <input type="email" class="form-control" name="branch_email" id="branchMailEmail" maxlength="254" required placeholder="branch@example.com">
                </div>
                <div class="form-group">
                    <label>Mail Preview <span class="branch-mail-readonly">Read only</span></label>
                    <iframe id="branchMailPreview" title="Pickup mail preview" sandbox=""></iframe>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Send Mail</button>
            </div>
            <?= form_close(); ?>
        </div></div>
    </div>
    <script>
    $(function () {
        $('#branchMailModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            $('#branchMailRequestId').val(button.attr('data-id'));
            $('#branchMailPickup').text(button.attr('data-pickup'));
            $('#branchMailEmail').val('');
            $('#branchMailStatus').hide().text('');
            $('#branchMailPreview').attr('src', <?= json_encode(site_url('admin/order/branch_pickup_mail_preview/')); ?> + encodeURIComponent(button.attr('data-id')));
            $(this).find('button[type="submit"]').prop('disabled', false);
        }).on('shown.bs.modal', function () { $('#branchMailEmail').focus(); });
        $('#branchMailModal form').on('submit', function (event) {
            event.preventDefault();
            var form = $(this), button = form.find('button[type="submit"]');
            var status = $('#branchMailStatus');
            button.prop('disabled', true).text('Sending...');
            status.removeClass('alert-danger alert-success').addClass('alert-info').text('Sending pickup mail. Please wait...').show();
            $('#branchMailModal .modal-body').scrollTop(0);
            $.ajax({
                url: form.attr('action'), type: 'POST', data: form.serialize(), dataType: 'json'
            }).done(function (response) {
                if (response.csrf_name && response.csrf_hash) {
                    form.find('input[type="hidden"]').filter(function () { return this.name === response.csrf_name; }).val(response.csrf_hash);
                }
                status.removeClass('alert-info alert-danger alert-success')
                    .addClass(response.sent === true ? 'alert-success' : 'alert-danger')
                    .text(response.message || 'Mail could not be sent. Please try again.').show();
            }).fail(function (xhr) {
                var message = xhr.status === 403
                    ? 'Request denied or session expired. Refresh the page and log in again if required.'
                    : 'Mail sending could not be confirmed. Please check your connection or contact support before retrying.';
                status.removeClass('alert-info alert-success').addClass('alert-danger').text(message).show();
            }).always(function () {
                button.prop('disabled', false).text('Send Mail');
            });
        });
    });
    </script>         <div class="modal fade none-border" id="show">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="show1"> 
        </div>
    </div>
</div>      
  <script>
 function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
 <script>  
$(document).ready(function(){  
      $('#search_pick').on('submit', function(e){  
           e.preventDefault();              
           var pick = $("#pick").val();
      if(pick.length===0){
          document.getElementById("error").innerHTML= "Empty Request Id!";         
          return false;
      }
      else{
          document.getElementById("error").innerHTML= "";
          document.getElementById("search_pick").submit();              
              }  
      });  
 });  
 </script>   
 
<script>
$(function() {
    $('select[name="login_id"]').select2({width:'100%'});
    $(document).ajaxComplete(function(event,xhr) {
        var token=xhr.getResponseHeader('X-CSRF-Token');
        if(token) {
            csrfHash=token;
            $('input[type="hidden"]').filter(function(){return this.name===csrfName;}).val(token);
        }
    });
});
</script>