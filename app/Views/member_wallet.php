<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $page_title;?></h3>
        </div>
    </div>        
    <div class="row">
        <div class="col-lg-12"> 
         <div class="card">
           <div class="card-body" >
             <div class="table-responsive border rounded"> 
                <table class="table">
                  <thead>
                    <tr>
                        <th>S.No</th>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Recharge</th>                        
                        <th>Deduction</th>
                        <th>Refund</th>
                        <th>Wallet Balance</th>
                    </tr>
                  </thead>
                <tbody>
               <?php  if(empty($count)){ $count =0;} else {$count=$count;} 
               foreach($member as $member){  $count++;?>
                    <tr>
                        <td><?= $count;?></td>
                        <td><b><?= $member->username;?></b></td>
                        <td><?= $member->first;?> <?= $member->last;?></td>
                        <td><?= round($recharge($member->id),2);?></td>
                        <td><?= round($deduction($member->id),2);?></td>
                        <td><?= round($refund($member->id),2);?></td>                        
                        <td><?= round($wallet($member->id),2);?></td>
                    </tr> 
               <?php }?>
                </tbody>
            </table>
             </div>    
             <p class="pagination"><?php echo $links; ?></p>
           </div>
         </div>
        </div> 
    </div>
</div>      