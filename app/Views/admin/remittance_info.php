<style>#example_filter, #example_paginate { display: block; }</style>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Remittance - <?= $remittance->prefix.$remittance->rnumber;?></h3>
              <button onclick="history.go(-1);" class="btn btn-success pull-right">Back</button>
	  <div class="clearfix"></div>
          <div class="row">
              <div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
          </div>  
		 
          <div class="bs-example4" data-example-id="contextual-table">
              <table class="table table-responsive" id="example">
                 <thead>
                      <tr>
                          <th>LR/Waybill</th>
                          <th> Status</th>
                          <th> Payment Mode</th>
                          <th> Delivered Date</th>
                          <th> Payable Amount</th>  
                       </tr>
                  </thead>
                  <tbody id="result">
                <?php  $amount=0;foreach ($order as $key): 
                    if(!empty($key['amount'])){ $amount = $amount + $key['amount']; }
                ?>
                      <tr class="active">                          
                          <td><?= $key['waybill']; ?></td>
                          <td><?= $key['status']; ?> </td>
                          <td>COD</td>
                          <td><?= $key['date']; ?> </td>
                          <td><i class="fa fa-inr"></i> <?php  if(!empty($key['amount'])){  echo number_format($key['amount'],2); }?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
                  <tfoot>
                      <tr>
                          <td colspan="4"><b>Total</b></td>
                          <td> <b><i class="fa fa-inr"></i> <?php if($remittance->amount!=$amount){
                         // $update($amount,$remittance->id);
                          } ?>
                          <?= number_format($amount,2); ?> </b></td>
                      </tr>
                  </tfoot>
              </table> 
              <?php if((session()->get('admin_user')->userName??'')=='kavita'){?> 
              <div class="col-lg-12" style=" height: 75px; margin-top: 31px;">
               <?= form_open('admin/remittance/update_amount') ?><?= csrf_field() ?>
                     <input type="hidden" name="amount" value="<?= round($amount,2);?>">
                     <input type="hidden" name="id" value="<?= $remittance->id;?>">
                     <input type="hidden" name="table" value="remittance">
                     <button class="btn btn-primary pull-right">Update</button>
                  <?= form_close();?>
                </div>  
              <?php }?>  
           </div>
        </div>
  
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
