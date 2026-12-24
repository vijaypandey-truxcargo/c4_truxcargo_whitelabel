<div class="content-inner container-fluid" id="page_layout">
        <div class="d-flex justify-content-between align-items-center my-5 gap-3">
          <div class="d-flex flex-column">
            <h3>Remittance - <?= $remittance->prefix.$remittance->rnumber;?></h3>
          </div>          
        </div>    
         <div class="card">               
               <div class="card-body">                     
                   <div ></div>
                   <table class="table table-responsive">
                  <thead>
                      <tr>
                          <th>LR/Waybill</th>
                          <th> Status</th>
                          <th> Payment Mode</th>
                          <th> Payable Amount</th>  
                       </tr>
                  </thead>
                  <tbody id="result">
                 <?php  foreach ($order as $key):?>
                      <tr class="active">                          
                          <td><a href="<?= base_url("{$key['page']}/track/{$key['id']}");?>"><?= $key['waybill']; ?></a></td>
                          <td><?= $key['status']; ?> </td>
                          <td><?= $key['mode']; ?> </td>
                          <td><i class="fa fa-inr"></i> <?= number_format($key['amount'],2); ?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>                   
              </table>           
            </div>
        </div>  
    </div>    