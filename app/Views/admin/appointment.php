<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
          <style>
              .appointment-toolbar { display:flex; align-items:center; justify-content:space-between; gap:15px; margin-bottom:15px; flex-wrap:wrap; }
              .appointment-toolbar h3 { margin:0; }
              .appointment-csv-controls { display:flex; align-items:center; gap:10px; margin:0; flex-wrap:wrap; }
              .appointment-csv-controls .btn { margin:0; white-space:nowrap; }
              .appointment-csv-controls input[type=file] { width:200px; height:34px; padding:5px 8px; border:1px solid #ccc; border-radius:4px; font-size:12px; }
              #csv_message:empty { display:none; }
              @media (max-width:600px) { .appointment-csv-controls { width:100%; } }
          </style>
          <div class="appointment-toolbar">
              <h3><?= $page_title;?></h3>
              <?= form_open_multipart('admin/info/appointment_csv_preview', array('id'=>'appointment_csv_form','class'=>'appointment-csv-controls')); ?>
                  <a href="<?= site_url('admin/info/appointment_csv_sample');?>" class="btn btn-success">Download Sample</a>
                  <input type="file" name="appointment_csv" id="appointment_csv" accept=".csv" aria-label="Appointment CSV file" title="Up to 25 appointments, CSV up to 256 KB" required>
                  <button type="submit" id="csv_preview_button" class="btn btn-success">IMPORT</button>
              <?= form_close(); ?>
          </div>
          <div>
              <p id="csv_message" role="status"></p>
              <div id="csv_preview" style="display:none">
                  <p>CSV fields match the appointment form. Dates use YYYY-MM-DD or DD/MM/YYYY; times use 12:00 PM format. Quote multiple PO numbers separated by commas. PO Copy must be attached separately through the appointment form. Processing stops at the first failure.</p>
                  <div class="table-responsive"><table class="table table-bordered">
                      <thead><tr><th>LR Number</th><th>Appointment Date</th><th>Start Time</th><th>End Time</th><th>Appointment ID</th><th>PO Numbers</th><th>ASN</th><th>PO Expiry</th><th>Remark</th><th>Result</th></tr></thead>
                      <tbody id="csv_rows"></tbody>
                  </table></div>
                  <button type="button" id="csv_apply_button" class="btn btn-success">Apply Previewed Appointments</button>
                  <button type="button" id="csv_result_button" class="btn btn-default" disabled>Download Results CSV</button>
                  <a href="<?= site_url('admin/info/appointment');?>" class="btn btn-default">Refresh Appointment List</a>
              </div>
          </div>
          <div class="bs-example4" data-example-id="contextual-table">
              <?= form_open('admin/info/appointment')?>
            <div class="col-lg-4">
                 <p class="input-group">
                   <select class="form-control" name="login_id">
                      <option value="All" <?php if(($filters['login_id'] ?? '')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($reg as $reg){ ?>
                          <option value="<?= (int)$reg->id; ?>" <?php if(($filters['login_id'] ?? '')==$reg->id){echo 'selected="selected"';}?>><?= esc($reg->first.' '.$reg->last.' ('.$reg->username.')'); ?> </option>
                         <?php }?>
                      </select>   
                 </p>
            </div> 
              <div class="col-lg-4"> 
                 <p class="input-group">
                      <input type="text" class="form-control" id="lrn" name="lrn" value="<?= esc($filters['lrn'] ?? ''); ?>" placeholder="Search by LR NO.">
                  </p>
                </div> 
            <div class="col-lg-3">
                <p class="input-group">  
                    <select class="form-control" name="status" >
                        <option value="All" <?php if(($filters['status'] ?? '')=='All'){echo 'selected="selected"';}?>>All</option>
                        <option value="Open" <?php if(($filters['status'] ?? '')=='Open'){echo 'selected="selected"';}?>>Open</option>
                        <option value="Applied" <?php if(($filters['status'] ?? '')=='Applied'){echo 'selected="selected"';}?>>Applied</option>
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
                      <input type="date" name="date1" class="form-control" value="<?= esc($filters['date1'] ?? ''); ?>">        
                     </p>
            </div>
            <div class="col-lg-3" id="show1" style="display:<?php if(($filters['date2'] ?? '')){echo 'block';} else {echo 'none';}?>">
                    <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= esc($filters['date2'] ?? ''); ?>">        
                     </p>
            </div>              
            <div class="col-lg-3" id="apply">
                <p class="input-group">
                    <input type="submit" name="apply" value="Apply" class="btn btn-warning"> <a class="btn btn-default" href="<?= site_url('admin/info/appointment/all') ?>">Reset</a>        
               </p>                  
            </div> 
          <?= form_close();?>  
              
              <div class="clearfix"></div>
              <table class="table table-responsive" id="appointment_table">
                  <thead>
                      <tr>
                        <th>Request ID</th>
                        <th> UserId</th>
                        <th> LR No</th>
                        <th>Date </th>  
                        <th>Time Slot</th>
                        <th>#PO </th>
                        <th>#PO Copy</th>
                        <th>Appointment ID </th>
                        <th>ASN</th>  
                        <th>Status</th>                         
                        <th>Remark</th>  
                        <th>Update By</th> 
                        <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
               <?php foreach ($key as $data){ ?>
                    <tr class="">
                          <td><?= (int)$data->id;?></td>
                          <td><?= $user($data->login_id);?></td>
                          <td><?= esc($data->lrnum); ?></td> 
                          <td><?= date('d M, Y', strtotime($data->date));?></td>
                          <td><?= esc($data->start.'-'.$data->end); ?></td>  
                          <td><?= esc($data->po); ?></td>
                           <td><?php if(!empty($data->image)){ echo '<a href="'. esc(base_url("uploads/support/".rawurlencode(basename((string)$data->image))), "attr").'" target="_blank" rel="noopener"><i class="fa fa-paperclip"></i> Attachment</a>';}?></td>
                          <td><?= esc($data->aid); ?></td>
                          <td><?= esc($data->asn); ?></td>                        
                          <td><?= esc($data->status); ?></td>
                          <td><?= esc($data->remark); ?></td>
                           <td><?= esc($data->add_by); ?></td>
                          <td><?php if($data->status!='Applied') {?> 
                              <button class="btn btn-success pull-left ml-1" onclick="reply(<?= (int)$data->id; ?>)" data-toggle="modal" data-target="#reply"> <i class="fa fa-eye"></i> </button><?php }?>
                          </td>                     
                      </tr>   
               <?php }?>
                  </tbody>
              </table>
                <?= $links; ?>
                </div>           
        </div>
        <div class="modal fade none-border" id="reply">
         <div class="modal-dialog">
            <form autocomplete="off" id="upload_form1" name="myForm1" method="post"> 
             <div class="modal-content" id="reply1"></div>
            </form>
         </div>
        </div> 
    </div></div><script>    
    (function(){
        var csvRows = [], csvBusy = false;
        function refreshAppointmentCsrf(xhr) {
            var token = xhr.getResponseHeader('X-CSRF-Token');
            if (token) {
                csrfHash = token;
                $('input[type="hidden"]').filter(function(){ return this.name === csrfName; }).val(token);
            }
        }
        $(document).ajaxComplete(function(event, xhr){ refreshAppointmentCsrf(xhr); });
        $(function(){ if ($.fn.select2) $('select[name="login_id"]').select2({width:'100%'}); });
        function csvMessage(message){ $('#csv_message').text(message); }
        function showCsvRows(){
            var body = $('#csv_rows').empty();
            csvRows.forEach(function(row){
                var tr = $('<tr>');
                ['lrn','date','start_time','end_time','appointment_id','po_number','asn','po_expiry_date','remark','result'].forEach(function(key){ tr.append($('<td>').text(row[key] || '')); });
                body.append(tr);
            });
        }
        $('#appointment_csv_form').on('submit',function(event){
            event.preventDefault(); if(csvBusy) return;
            csvBusy = true; csvRows = [];
            $('#csv_preview').hide(); $('#csv_preview_button').prop('disabled',true);
            $.ajax({url:this.action,method:'POST',data:new FormData(this),contentType:false,processData:false,dataType:'json'})
                .done(function(data, textStatus, xhr){ refreshAppointmentCsrf(xhr);
                    if(!data.success){csvMessage(data.message || 'CSV upload failed.');return;}
                    csvRows = data.rows.map(function(row){row.result='Not processed';return row;});
                    showCsvRows(); $('#csv_preview').show(); $('#csv_apply_button').prop('disabled',false); $('#csv_result_button').prop('disabled',true);
                    csvMessage(csvRows.length+' appointments ready for review. No API calls have been made.');
                }).fail(function(){csvMessage('CSV upload failed. Please check the file and try again.');})
                .always(function(){csvBusy=false;$('#csv_preview_button').prop('disabled',false);});
        });
        $('#csv_apply_button').on('click',function(){
            if(csvBusy || !csvRows.length) return;
            csvBusy=true; $('#csv_apply_button,#csv_preview_button,#csv_result_button').prop('disabled',true);
            function finish(message){csvBusy=false;csvMessage(message);$('#csv_preview_button,#csv_result_button').prop('disabled',false);}
            function applyRow(index){
                if(index===csvRows.length){finish('All '+csvRows.length+' appointments applied. Refresh the list to see updated statuses.');return;}
                var row=csvRows[index], fields={};
                ['lrn','date','start_time','end_time','appointment_id','po_number','asn','po_expiry_date','remark'].forEach(function(key){fields[key]=row[key];});
                fields[csrfName]=csrfHash; row.result='Processing';showCsvRows();csvMessage('Applying '+(index+1)+' of '+csvRows.length+'...');
                $.ajax({url:'<?= site_url('admin/info/appointment_csv_apply');?>',method:'POST',data:fields,dataType:'json',timeout:45000})
                    .done(function(data, textStatus, xhr){ refreshAppointmentCsrf(xhr);
                        row.result=(data.success?'Applied: ':'Failed: ')+(data.message || 'No confirmation');showCsvRows();
                        if(data.success){applyRow(index+1);}else{finish('Processing stopped. Review the failed row and Delhivery confirmation before uploading remaining requests.');}
                    }).fail(function(){row.result='Unconfirmed: check Delhivery and local status before retrying';showCsvRows();finish('No confirmation received. Remaining rows were not processed.');});
            }
            applyRow(0);
        });
        $('#csv_result_button').on('click',function(){
            function cell(value){var text=String(value || '');if(/^[=+@\-\t\r]/.test(text))text="'"+text;return '"'+text.replace(/"/g,'""')+'"';}
            var keys=['lrn','date','start_time','end_time','appointment_id','po_number','asn','po_expiry_date','remark','result'];
            var csv=[keys.join(',')].concat(csvRows.map(function(row){return keys.map(function(key){return cell(row[key]);}).join(',');})).join('\r\n');
            var url=URL.createObjectURL(new Blob(['\uFEFF'+csv],{type:'text/csv;charset=utf-8'}));
            var link=document.createElement('a');link.href=url;link.download='delhivery_appointment_results.csv';document.body.appendChild(link);link.click();link.remove();URL.revokeObjectURL(url);
        });
    })();
     function dateSearch(){
         var custom = $('#date').val() === 'Custom Range';
         $('#show,#show1').toggle(custom);
         $('#show input,#show1 input').prop('required',custom);
     }
     $(dateSearch);
     function reply(id){
       $.ajax({
         type: "POST",
         url: '<?= site_url('admin/info/appointment_status') ?>',
         data: {[csrfName]: csrfHash,id:id},
         success:function(data) {$('#reply1').html(data);  },
         error:function(){  alert('fail'); }
       });  
     }  
  
      $(document).ready(function(){
         var invalidChars = /[&\%#;]/;
        $('#upload_form1').on('submit', function(e){
            e.preventDefault();
           $.ajax({
                url:"<?= site_url('admin/info/appointment_update') ?>",
                method:"POST",
                data:new FormData(this),
                contentType: false,
                cache: false,
                processData:false,
                dataType:'json',
                beforeSend: function() { $('#loader').css('display', 'block');},
                success:function(data){
                    $('#loader').css('display', 'none');
                      $("#reply").modal('show');
                    if(data.success === true){
                        $('#reply1').empty().append($('<p>').text(data.message || 'Successfully Updated'));
                        location.reload();
                    }
                    else { $('#reply1').prepend($('<p class="alert alert-danger">').text(data.message || 'Appointment update failed.')); }
                },
                error:function(){
                    $('#loader').hide();
                    $('#reply1').prepend($('<p class="alert alert-danger">').text('No confirmation received. Check the appointment before retrying.'));
                }
            });
        });
    });
    </script>

