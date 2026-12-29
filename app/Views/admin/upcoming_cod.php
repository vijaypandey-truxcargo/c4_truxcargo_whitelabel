<style> #example_paginate {  display: block; }</style> 
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Upcoming COD Remittance</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
              <div class="col-lg-3">
                    <?= form_open('admin/remittance/switch') ?><?= csrf_field() ?><p class="input-group">
                      <select class="form-control" name="status" onchange="this.form.submit()">
                          <option value="Processed">Processed</option>
                          <option value="Processing">Processing</option>
                          <option value="Upcoming" selected="selected">Upcoming</option>                         
                      </select>                     
                  </p>
                    <?= form_close();?>
               </div>
              <?= form_open('admin/remittance/upcoming_cod') ?><?= csrf_field() ?>
              <div class="col-lg-4">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id']??'')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($data as $data){ ?>
                          <option value="<?php echo $data->id;?>" <?php if(($filters['login_id']??'')==$data->id){echo 'selected="selected"';}?>><?php echo $data->first.' '.$data->last.' ('.$data->username.')';?> </option>
                         <?php }?>
                      </select>   
                  </p>
                  </div>
              <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary"> <a class="btn btn-default" href="<?= site_url('admin/remittance/upcoming_cod/all') ?>">Reset</a>        
                  </p>                  
                  </div>
              <?= form_close();?>  
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
                     
                <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example">
                  <thead>
                      <tr>
                          <th>S.No</th>
                          <th> UserId</th> 
                          <th>LR/Waybill</th>
                          <th> Manifested Date</th>
                          <th> Delivered Date</th>                         
                          <th> Payable Amount</th>
                      </tr>
                  </thead>
                  <tbody>
               <?php  
               $count = $amount =0;
               foreach ($order as $order){   $count++; $amount = $amount+$order['amount']; ?>
                      <tr class="">
                          <th><?= $count;?></th>
                          <td><?= $user($order['login_id']);?></td>
                           <td><?= $order['waybill']; ?> </td>
                           <td><?= date('d M, Y', strtotime($order['date']));?></td>
                          <td><?= $order['ddate']; ?> </td>
                           <td><i class="fa fa-inr"></i> <?= number_format($order['amount'],2); ?> </td>
                       </tr>   
               <?php }?>
                  </tbody>
                  <tfoot style="border: 1px solid #ccc;">
                      <tr>
                          <td colspan="4"></td>
                          <td><b>Total</b></td>
                          <td><i class="fa fa-inr"></i> <?= number_format($amount,2); ?></td>
                      </tr>
                  </tfoot>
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
