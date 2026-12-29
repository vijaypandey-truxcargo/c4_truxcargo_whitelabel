<style>
     #example_paginate,#example_filter{display:block;}
</style>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"> Outstanding</h3>
      	    <div class="clearfix"></div>
          <div class="bs-example4 "  data-example-id="contextual-table">
               <h3>Billing</h3>
              <?php $array_size = count($postpaid);
                 for($i = 0; $i < $array_size; $i ++) {
                     for($j = 0; $j < $array_size; $j ++) { 
                         if($postpaid[$i]['balance'] <  $postpaid[$j]['balance']) {
                             $tem = $postpaid[$i]['balance'];
                             $user1 = $postpaid[$i]['username'];
                             $postpaid[$i]['balance']=$postpaid[$j]['balance'];
                             $postpaid[$i]['username']=$postpaid[$j]['username'];
                             $postpaid[$j]['balance']= $tem;
                             $postpaid[$j]['username']= $user1;
                         }
                      }
                  }
                ?>
               <table class="table table-responsive" style="margin-top: 40px" id="exam">
                   <thead>
                      <tr>
                          <th>#</th>
                          <th>UserID</th>
                          <th> Name</th>
                          <th>Company</th>
                          <th>Outstanding Amount</th>
                          <th>Ledger</th>
                       </tr>
                    </thead>
                  <tbody>
                    <?php $k=0; $size = sizeof($postpaid);
                    $p=$size;
                       for($i=$size-1;$i>=$size-$p;$i--){ $k++;
                       $info = $user($postpaid[$i]['username']);
                    ?>
                      <tr>
                          <td><?= $k;?></td>
                          <td><?= $postpaid[$i]['username'];?></td>
                          <td><?= $info->first.' '.$info->last;?></td>
                          <td><?= html_escape($companyNames[$info->company] ?? ''); ?></td>
                          <td><?= number_format($postpaid[$i]['balance'],2);?></td>
                          <td><?php  echo anchor("admin/billing/ledger/{$info->id}",'<i class="fa fa-bookmark"></i>',['class'=>'btn btn-success pull-left  ml-1','title'=>'Ledger','target'=>'_blank']);?></td>
                          
                      </tr>
                      <?php }?>
           
                  </tbody>
              </table> 
              <hr>
              <h3 style="margin-top:10%">Wallet</h3>
              <?php $array_size = count($prepaid);
                 for($i = 0; $i < $array_size; $i ++) {
                     for($j = 0; $j < $array_size; $j ++) { 
                         if($prepaid[$i]['balance'] <  $prepaid[$j]['balance']) {
                             $tem = $prepaid[$i]['balance'];
                             $user1 = $prepaid[$i]['username'];
                             $prepaid[$i]['balance']=$prepaid[$j]['balance'];
                             $prepaid[$i]['username']=$prepaid[$j]['username'];
                             $prepaid[$j]['balance']= $tem;
                             $prepaid[$j]['username']= $user1;
                         }
                      }
                  }
                ?>
               <table class="table table-responsive" style="margin-top: 40px" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>UserID</th>
                          <th> Name</th>
                          <th>Company</th>
                          <th>Outstanding Amount</th>
                          <th>Ledger</th>
                       </tr>
                  </thead>
                  <tbody>
                    <?php $k=0; $size = sizeof($prepaid);
                      $p=$size;
                       for($i=$size-1;$i>$size-$p;$i--){$k++;
                       $info = $user($prepaid[$i]['username']);
                    ?>
                      <tr>
                          <td><?= $k;?></td>
                          <td><?= $prepaid[$i]['username'];?></td>
                          <td><?= $info->first.' '.$info->last;?></td>
                          <td><?= html_escape($companyNames[$info->company] ?? ''); ?></td>
                          <td><?= number_format($prepaid[$i]['balance'],2);?></td>
                          <td><?php  echo anchor("admin/billing/ledger/{$info->id}",'<i class="fa fa-bookmark"></i>',['class'=>'btn btn-success pull-left  ml-1','title'=>'Ledger','target'=>'_blank']);?></td>
                          
                      </tr>
                      <?php }?>
           
                  </tbody>
              </table> 
           </div>
        </div>
  
