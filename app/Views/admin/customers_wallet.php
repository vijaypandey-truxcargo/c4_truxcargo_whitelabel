<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">All Customer Wallet</h3>
	    <div class="clearfix"></div>
            <div class="bs-example4" data-example-id="contextual-table">
                <?= form_open('admin/customer/wallet'); ?><?= csrf_field() ?>
                <div class="col-lg-3">
                   <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id'] ?? '')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(($filters['login_id'] ?? '')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>                      
                   </p>
                </div> 
                 
                <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                </div> 
                <?= form_close();?>
                <button class="btn btn-default pull-right" style="margin-bottom: 12px" onclick="customer('registration')"><i class="fa fa-download"></i> All Data</button>
             
              <table class="table table-responsive" style="margin-top: 40px" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th> Username</th> 
                          <th> Name</th>
                          <th> Company Name</th>
                          <th>Recharge</th>
                          <th>Deduction</th>  
                          <th>New Negative</th>  
                          <th> Refund</th>
                          <th>Balance</th>
                          <th>Action</th>
                       </tr>
                  </thead>
                  <tbody>
          <?php 
               if(empty($count)){ $count =0;} else {$count=$count;}   foreach ($code as $key):   $count++;?>
                      <tr>
                          <td><?= $count; ?></td>
                          <td><b><?= esc($key->username) ?></b> <br>(<?= esc($key->panel) ?>)</td>
                          <td><?= esc($key->first) ?> <?= esc($key->last) ?></td>
                           <td><?= esc(isset($company_map[$key->company]) ? $company_map[$key->company] : $key->company); ?></td>
                          <td><?= number_format($recharge($key->id),2);?></td> 
                          <td><?= number_format($deduction($key->id),2);?></td> 
                          <td><?= number_format($negative($key->id),2);?></td> 
                          <td><?= number_format($refund($key->id),2);?></td> 
                          <td><?= number_format($total($key->id),2);?></td> 
                          <td width="15%">
                              <?php  echo form_open('admin/customer/wallet_detail'), csrf_field(),
                                 form_hidden('login_id',(string)$key->id),
                                 form_submit(['name'=>'apply','value'=>'More Info','class'=>'btn btn-danger']),
                                 form_close(); ?>
                          </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <?= $links; ?>
          </div>
        </div>
        <div id="report_order" style="display: none"></div>
  <script>
 function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
 <script>
    function customer(table){ window.location.href = "<?= site_url('admin/customer/report_wallet') ?>"; }
</script> 
<script>
$(function() {
    $('select[name="login_id"]').select2({width: '100%'});
});
</script>