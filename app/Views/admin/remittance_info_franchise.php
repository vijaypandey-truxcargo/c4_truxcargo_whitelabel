<style>#example_filter, #example_paginate { display: block; }</style>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Remittance - <?= $remittance->prefix.$remittance->rnumber;?></h3>
              <button onclick="history.go(-1);" class="btn btn-success pull-right">Back</button>
	  <div class="clearfix"></div>
          <div class="row">
              <div class="col-lg-12">
          <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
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
                          <th>LR/Waybill No</th>
                          <th> Status</th>
                          <th> Payment Mode</th>
                          <th> Profit Amount</th>  
                       </tr>
                  </thead>
                  <tbody id="result">
                 <?php   $amount=0;foreach ($order as $key): $amount = $amount + $key['amount'];?>
                      <tr class="active">                          
                          <td><?= $key['waybill']; ?></td>
                          <td><?= $key['status']; ?> </td>
                          <td>Franchise ToPay</td>
                          <td><i class="fa fa-inr"></i> <?= number_format($key['amount'],2); ?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
                  <tfoot>
                      <tr>
                          <td colspan="3"><b>Total</b></td>
                          <td> <b><i class="fa fa-inr"></i> 
                          <?= number_format($amount,2); ?> </b></td>
                      </tr>
                  </tfoot>
              </table> 
              <?php if($this->session->userdata('admin_user')->userName=='kavita'){?>
              <div class="col-lg-12" style=" height: 75px; margin-top: 31px;">
               <?= form_open('admin/remittance/update_amount')?>
                     <input type="hidden" name="amount" value="<?= round($amount,2);?>">
                     <input type="hidden" name="id" value="<?= $remittance->id;?>">
                     <input type="hidden" name="table" value="remittance_franchise">
                     <button class="btn btn-primary pull-right">Update</button>
                  <?= form_close();?>
                </div>  
              <?php }?>      
           </div>
        </div>
  