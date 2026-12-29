
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">COD Remittance</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
              <div class="col-lg-2" style="margin:20px 0 40px">
                    <?= form_open('admin/remittance/switch') ?><?= csrf_field() ?><p class="input-group">
                        <label>COD Ways</label>
                      <select class="form-control" name="status" onchange="this.form.submit()">
                          <option value="Processed">Processed</option>
                          <option value="Processing">Processing</option>
                          <option value="Upcoming">Upcoming</option>
                      </select>                     
                  </p>
                    <?= form_close();?>
               </div> 
              <?php if(in_array("Add Remittance", $GLOBALS['permission'])){ ?>
             <div class="col-md-5" id="importFrm1" style="margin:20px 0 40px">
               <label>B2C Waybills Import CSV File</label>
               <?= form_open_multipart('admin/remittance/import_csv') ?><?= csrf_field() ?>
               <div class="col-lg-7">  <input type="file" name="file" /></div>
               <div class="col-lg-5">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
               <?= form_close();?>
             </div>
              <div class="col-md-5" id="importFrm1" style="margin:20px 0 40px">
               <label>B2B Waybills Import CSV File</label>
               <?= form_open_multipart('admin/remittance/import_b2b') ?><?= csrf_field() ?>
               <div class="col-lg-7">  <input type="file" name="file" /></div>
               <div class="col-lg-5">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
               <?= form_close();?>
             </div>
             <?php }?>
              <div class="col-lg-12">
              <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
              <div class="clearfix"></div>
              
              <?= form_open('admin/remittance/') ?><?= csrf_field() ?>
                <div class="col-lg-4">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id']??'')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(($filters['login_id']??'')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>   
                  </p>
                  </div>
              <div class="col-lg-4"> 
                  <p class="input-group">
                      <input type="text" class="form-control" name="waybill" value="<?= ($filters['waybill']??'');?>" placeholder="Search by LR/AWB No.">
                   </p>
                </div>
                 <div class="col-lg-4">
                    <p class="input-group">
                      <select class="form-control" name="early">
                          <option value="All" <?php if(($filters['early']??'')=='All'){echo 'selected="selected"';}?>>All COD</option>
                          <option value="Weekly" <?php if(($filters['early']??'')=='Weekly'){echo 'selected="selected"';}?>>Weekly </option>
                          <option value="Early COD" <?php if(($filters['early']??'')=='Early COD'){echo 'selected="selected"';}?>>Early COD </option>
                      </select>   
                  </p>
                  </div>
             <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if(($filters['date']??'')=='All'){echo 'selected="selected"';}?>>All</option>
                          <option value="Today" <?php if(($filters['date']??'')=='Today'){echo 'selected="selected"';}?>>Today</option>
                          <option value="Yesterday" <?php if(($filters['date']??'')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                          <option value="7 Days" <?php if(($filters['date']??'')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                          <option value="30 Days" <?php if(($filters['date']??'')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                          <option value="This Month" <?php if(($filters['date']??'')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                          <option value="Last Month" <?php if(($filters['date']??'')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                          <option value="Custom Range" <?php if(($filters['date']??'')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                      </select>                     
                  </p>
                  </div> 
                      
                   <div class="col-lg-3" id="show" style="display:<?php if(($filters['date1']??'')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date1" class="form-control" value="<?= ($filters['date1']??'');?>">        
                  </p>
                  </div>
                  <div class="col-lg-3" id="show1" style="display:<?php if(($filters['date2']??'')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= ($filters['date2']??'');?>">        
                  </p>
                  </div>
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary"> <a class="btn btn-default" href="<?= site_url('admin/remittance/index/all') ?>">Reset</a>        
                  </p>                  
                  </div> 
                   <?= form_close();?>
                <?= form_open('admin/remittance/remit_report',['target'=>'_blank']) ?><?= csrf_field() ?>
                                          <input type="hidden" name="table" value="remittance">
                     <button class="btn btn-default pull-right" style="margin-bottom: 12px; margin-left: 10px" type="submit"><i class="fa fa-download"></i> All Data</button>
                  <?= form_close();?>
                  
                <div class="col-xs-12 col-sm-12">
                    <div class="card">
                        <div class="card-body card-block">
                            <div class="row">
                                <div class="col-lg-4">
                                   <div class="card bg-gradient-danger card-img-holder mb-1">
                                     <div class="card-body">  
                                       <img src="<?= base_url('backend/images/circle.svg'); ?>" class="card-img-absolute" alt="circle-image" />
                                       <h4 class="font-weight-normal mb-1 text-white">COD Collection </h4>
                                       <h2 class="mb-0"><i class="fa fa-inr white"></i> <?php if(!empty($amount)){ echo number_format($amount,2);} else { echo 0;}?></h2>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-lg-4">
                                   <div class="card bg-gradient-success card-img-holder mb-1">
                                     <div class="card-body">  
                                       <img src="<?= base_url('backend/images/circle.svg'); ?>" class="card-img-absolute" alt="circle-image" />
                                       <h4 class="font-weight-normal mb-1 text-white">Charges + GST </h4>
                                       <h2 class="mb-0"><i class="fa fa-inr white"></i> <?php if(!empty($charges)){ echo number_format($charges,2);} else { echo 0;}?></h2>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-lg-4">
                                   <div class="card bg-gradient-info card-img-holder mb-1">
                                     <div class="card-body">  
                                       <img src="<?= base_url('backend/images/circle.svg'); ?>" class="card-img-absolute" alt="circle-image" />
                                       <h4 class="font-weight-normal mb-1 text-white">COD Payable </h4>
                                       <h2 class="mb-0"><i class="fa fa-inr white"></i> <?php if(!empty($amount)){ echo number_format($amount-$charges,2);} else { echo 0;}?></h2>
                                      </div>
                                   </div>
                                </div>
                            </div>
                        </div>
                    </div>
              </div>
               <div style="width:97% ;overflow-x: scroll">         
                <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example">
                  <thead>
                      <tr>   <th>SNO</th>
                             <th> UserId</th>    
                              <th>Number</th>  
                              <th>Settlement Date</th>
                              <th>Estimated Amt. </th>
                              <th>Charges+Tax Amt. </th>
                              <th>Payable Amt. </th>
                              <th>Status</th> 
                              <th width="10%">Transaction ID</th>                             
                              <th>Updation</th>
                              <th>Reports</th>
                              <th>Action</th>
                          </tr>
                  </thead>
                  <tbody>
               <?php  foreach ($arr as $key){ $count++;   ?>
                      <tr class="">
                          <td><?= $count;?></td>
                          <td><?= $user($key->login_id);?></td>
                          <td><a style="color: #007bff;" href="<?= site_url("admin/remittance/info/{$key->id}")?>" ><?= $key->prefix.$key->rnumber;?> </a></td>
                          <td><?= date('d M, Y', strtotime("1 days $key->due_date"));?></td>
                          <td><i class="fa fa-inr"></i> <?= number_format($key->amount,2);?></td>
                          <td><i class="fa fa-inr"></i> <?= number_format($key->charges,2);?></td>
                           <td><i class="fa fa-inr"></i> <?= number_format($key->amount-$key->charges,2);?></td>
                          <td><?= $key->status;?></td>
                          <td><?= $key->transaction;?></td>
                          <td><?= $key->user;?><br><?php if(!empty($key->udate)){ echo $key->udate; }?></td>
                          <td><?= form_open('admin/remittance/report',['target'=>'_blank']) ?><?= csrf_field() ?><?= form_hidden('id',$key->id) ?><button class="btn btn-default" type="submit"><i class="fa fa-download"></i></button><?= form_close() ?></td> 
                          <td>  <?php if(in_array("Add Remittance", $GLOBALS['permission'])) {?>  <button class="btn btn-primary pull-left" onclick="update(<?= $key->id;?>)" data-toggle="modal" data-target="#reply"> <i class="fa fa-pencil-square"></i> </button> <?php }?></td>                     
                      </tr>   
               <?php }?>
                  </tbody>
              </table>
               </div>     
                <div><?php echo $links; ?></div>
                <button class="btn btn-warning mt-3 pull-right" onclick="goto()">Go To</button>
                <input type="hidden" id="url" value="<?= site_url('admin/remittance/index/');?>" > 
                <input type="text" name="count" class="form-control mt-3 pull-right" id="count" placeholder="Enter Page No" style="width:130px">
             </div>           
        </div>
        <div id="report_order" style="display: none"></div> 
        <div class="modal fade none-border" id="reply">
         <div class="modal-dialog">
            <form autocomplete="off" id="upload_form1" name="myForm1" method="post"> 
             <div class="modal-content" id="reply1"></div>
            </form>
         </div>
        </div> 
  <script>
 function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
    function remittance(id){
      $.ajax({  
        url:"<?= site_url('admin/remittance/report') ?>",   
        method:"POST",  
        data:{[csrfName]: csrfHash,id:id}, 
        beforeSend: function() {
           $('#loader').css('display', 'block');
        },
        success:function(data,status,xhr){
                    csrfHash=xhr.getResponseHeader('X-CSRF-Token')||csrfHash; $('input[name='+csrfName+']').val(csrfHash);  
           $('#loader').css('display', 'none');
           $('#report_order').html(data);                          
        }  
      });   
   }
   
  function update(id){
    $.ajax({
        type: "POST",
        url: '<?= site_url('admin/remittance/update') ?>',
        data: {[csrfName]: csrfHash,id:id},
        success:function(data,status,xhr){
                    csrfHash=xhr.getResponseHeader('X-CSRF-Token')||csrfHash; $('input[name='+csrfName+']').val(csrfHash);$('#reply1').html(data);  },
        error:function(){  alert('fail'); }
    });  
   }      
  
    $(document).ready(function(){  
        var invalidChars = /[&\%#;]/;
        $('#upload_form1').on('submit', function(e){ 
            e.preventDefault();
            if(document.myForm1.transaction.value == "" ){ document.getElementById("rror2").innerHTML= "Please Enter transaction id!"; } 
            else{
                $.ajax({  
                    url:"<?= site_url('admin/remittance/save') ?>",   
                    method:"POST",  
                    data:new FormData(this),  
                    contentType: false,  
                    cache: false,  
                    processData:false,  
                    beforeSend: function() { $('#loader').css('display', 'block');}, 
                    success:function(data,status,xhr){
                    csrfHash=xhr.getResponseHeader('X-CSRF-Token')||csrfHash; $('input[name='+csrfName+']').val(csrfHash); 
                        $('#loader').css('display', 'none');                            
                        if(data>0){
                            document.getElementById("reply1").innerHTML= "<p>Successfully Updated</option>";
                            location.reload();
                        }
                        else {document.getElementById("reply1").innerHTML= '<p>Failed</p>';}
                    }  
                });  
            }  
        }); 
    }); 
    </script>   
 
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
