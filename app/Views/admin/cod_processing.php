<style> #example_paginate {  display: block; }</style> 
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">COD Remittance</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
              <div class="col-lg-3">
                    <?= form_open('admin/remittance/switch') ?><?= csrf_field() ?><p class="input-group">
                      <select class="form-control" name="status" onchange="this.form.submit()">
                          <option value="Processed">Processed</option>
                          <option value="Processing" selected="selected">Processing</option>
                          <option value="Upcoming">Upcoming</option>                         
                      </select>                     
                  </p>
                    <?= form_close();?>
               </div> 
              <?= form_open('admin/remittance/cod_processing') ?><?= csrf_field() ?>
              <div class="col-lg-3">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id']??'')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(($filters['login_id']??'')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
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
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary"> <a class="btn btn-default" href="<?= site_url('admin/remittance/cod_processing/all') ?>">Reset</a>        
                  </p>                  
                  </div> 
                   <?= form_close();?>
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
                     
                <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example">
                  <thead>
                      <tr> <th>S.No</th>
                              <th> UserId</th>    
                              <th>Number</th>  
                              <th>Settlement Date</th>
                              <th>Estimated Amount </th>
                              <th>Status</th> 
                               <th>Reports</th>
                             </tr>
                  </thead>
                  <tbody>
               <?php  
               if(empty($count)){ $count =0;} else {$count=$count;}   foreach ($arr as $key){
               $amount = $key->amount;
               if(!empty($amount)){ $count++; ?>
                      <tr class="">
                          <th><?= $count;?></th>
                          <td><?= $user($key->login_id);?></td>
                          <td><a style="color: #007bff;" href="<?= site_url("admin/remittance/info/{$key->id}")?>" ><?= $key->prefix.$key->rnumber;?> </a></td>
                          <td><?= date('d M, Y', strtotime("1 days $key->due_date"));?></td>
                          <td><i class="fa fa-inr"></i> <?= number_format($amount,2);?></td>
                          <td><?= $key->status;?></td>
                           <td><?= form_open('admin/remittance/report',['target'=>'_blank']) ?><?= csrf_field() ?><?= form_hidden('id',$key->id) ?><button class="btn btn-default" type="submit"><i class="fa fa-download"></i></button><?= form_close() ?></td> 
                       </tr>   
               <?php }}?>
                  </tbody>
              </table>
            </div>
           
        </div>
        <div id="report_order" style="display: none"></div> 
        <div class="modal fade none-border" id="reply">
    <div class="modal-dialog">
        <div class="modal-content" id="reply1"> 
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
</script>  
 
 
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
