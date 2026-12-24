<style>#example_filter, #example_paginate, #example2_filter, #example2_paginate { display: block;}</style>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
      <div class="xs">
          <h3 class="pull-left" style="text-transform: capitalize"><?= $type;?> Users</h3>
	<div class="clearfix"></div>
         <div class="bs-example4" data-example-id="contextual-table">
               <table class="table table-responsive" style="margin-top: 40px" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th width="12%"> Joining Date</th>  
                          <th> UserID</th> 
                          <th> Name</th>
                          <th> Company Name</th>
                          <th> Email Id</th>
                          <th> Contact No</th>
                          <th> B2B Orders</th>
                          <th> B2C Orders</th>
                          <th> Current B2B </th>
                          <th> Current B2C </th>
                       </tr>
                  </thead>
                  <tbody>
                  <?php  $count =0; 
                       foreach ($user as $user):   $count++;
                       $key = $info($user['login_id']);?>
                      <tr> 
                          <td><?= $count; ?></td>
                          <td><?= date('d M Y', strtotime($key->date)); ?></td> 
                          <td><b><?= $key->username; ?></b></td>
                          <td><?= $key->first; ?> <?= $key->last; ?></td>                         
                          <td><?= $company_name($key->company); ?></td>
                          <td> <?= $key->email?> </td>
                          <td> <?= $key->phone?> </td>
                          <td><?= $user['b2b'];?></td>
                          <td><?= $user['b2c'];?></td>
                          <td><?= $cb2b($user['login_id']);?></td>
                          <td><?= $cb2c($user['login_id']);?></td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
           </div>
        </div>
          <div id="report_order" style="display: none"></div>
   