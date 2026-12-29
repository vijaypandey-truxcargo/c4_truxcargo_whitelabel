<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"> <?= $page_title; ?> </h3>
             <?= form_open('admin/sales/report_download',['target'=>'_blank']) ?><?= csrf_field() ?>
                  <button class="btn btn-default pull-right" style="margin-bottom: 12px" type="submit"><i class="fa fa-download"></i> All Data</button>
             <?= form_close();?>
             <div class="clearfix"></div>
            
        <div class="bs-example4" data-example-id="contextual-table" >
            <div class="card">
                <div class="card-header"><strong>Performance</strong> </div>
                        <div class="card-body card-block">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h4>(Load in Ton)</h4>
                                <?php
                                   $m2 = date('Y-m', strtotime('last day of -0 month'));
                                   $m3 = date('Y-m', strtotime('last day of -1 month'));
                                   $m4 = date('Y-m', strtotime('last day of -2 month'));
                                    
                                   $t2 = date('M, Y', strtotime('last day of -0 month'));
                                   $t3 = date('M, Y', strtotime('last day of -1 month'));
                                   $t4 = date('M, Y', strtotime('last day of -2 month'));
                                ?>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

                                <canvas id="myChart" style="width:100%;max-width:600px"></canvas>
                                <script>
                                 const xValues = ['<?= $t4;?>','<?= $t3;?>','<?= $t2;?>'];
                                 const yValues = [<?= $load("date like '%".$m4."%'");?>,<?= $load("date like '%".$m3."%'");?>,<?= $load("date like '%".$m2."%'");?>];

                                 new Chart("myChart", {
                                     type: "line",
                                     data: {
                                         labels: xValues,
                                         datasets: [{
                                                 fill: false,
                                                 lineTension: 0,
                                                 backgroundColor: "rgba(0,0,255,1.0)",
                                                 borderColor: "rgba(0,0,255,1.0)",
                                                 data: yValues
                                                 }
                                                 ]
                                        },
                                        options: {
                                            legend: {display: false},
                                            scales: {
                                                yAxes: [{ticks: {min: 0, max:1000}}]
                                        }
                                    }});
                                </script>     
                                </div>
                                <div class="col-lg-6">
                                    <h4>(Revenue In Lakh)</h4>
                               
                                <canvas id="myChart1" style="width:100%;max-width:600px"></canvas>
                                <script>
                                 const xValues1 = ['<?= $t4;?>','<?= $t3;?>','<?= $t2;?>'];
                                 const yValues1 = [<?= round($revenue("date like '%".$m4."%'")/100000,2);?>,<?= round($revenue("date like '%".$m3."%'")/100000,2);?>,<?= round($revenue("date like '%".$m2."%'")/100000,2);?>];

                                 new Chart("myChart1", {
                                     type: "line",
                                     data: {
                                         labels: xValues1,
                                         datasets: [{
                                                 fill: false,
                                                 lineTension: 0,
                                                 backgroundColor: "rgba(255,0,255,1.0)",
                                                 borderColor: "rgba(255,0,255,1.0)",
                                                 data: yValues1
                                                 }
                                                 ]
                                        },
                                        options: {
                                            legend: {display: false},
                                            scales: {
                                                yAxes: [{ticks: {min: 0, max:400}}]
                                        }
                                    }});
                                </script>     
                                </div>
                                
                            </div></div>
                          
                    </div>
            <?= form_open('admin/sales/report') ?><?= csrf_field() ?>
             <?php if(in_array("Sales Head", $GLOBALS['permission'])) { $ui='id';?> 
               <div class="col-lg-3">
                    <p class="input-group">
                      <select class="form-control" name="userid">
                          <option value="All" <?php if(($filters['userid']??'')=='All'){echo 'selected="selected"';}?>>All Emp</option>
                         <?php foreach ($emp as $emp){ $na= $useremp($emp->userid);
                         if($na!='NA'){?>
                          <option value="<?= $emp->userid;?>" <?php if(($filters['userid']??'')==$emp->userid){echo 'selected="selected"';}?>><?= $na ;?> </option>
                         <?php } }?>
                      </select>   
                   </p>
                </div> 
             <?php } else { $ui='login_id';}?>
               <div class="col-lg-3">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id']??'')=='All'){echo 'selected="selected"';}?>>All UserId</option>
                         <?php foreach ($res as $res){ ?>
                          <option value="<?= $res->$ui;?>" <?php if(($filters['login_id']??'')==$res->$ui){echo 'selected="selected"';}?>><?php $k= $client($res->$ui); if (!$k) continue; echo $k->username;?> </option>
                         <?php }?>
                      </select>   
                   </p>
                </div> 
                <div class="col-lg-3">
                 <p class="input-group">
                      <select class="form-control" name="month">
                         <?php $m = date('Y-m', strtotime("-3 month"));for($i=0;$i<4;$i++){ $month = date('Y-m', strtotime("+$i month $m"));?>
                          <option value="<?= $month;?>" <?php if(($filters['month']??'')==$month){echo 'selected="selected"';}?>><?= date('M Y',strtotime($month));?></option>
                          <?php }?>
                      </select>                     
                  </p>
                </div>     
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-warning"> <a class="btn btn-default" href="<?= site_url('admin/sales/report/all') ?>">Reset</a>        
                  </p>                  
                  </div> 
                <?= form_close();?> 
                <?php if(($filters['month']??'')==date('Y-m')){ $tm='this';}else{$tm=  date('M Y',strtotime(($filters['month']??'')));}?>
                <div style="width:95% ;overflow-x: scroll"> 
                    <table class="table table-responsive" id="example12">
                     <thead>
                      <tr>
                         <?php if(in_array("Sales Head", $GLOBALS['permission'])) { ?> <th>Emp</th>  <?php }?>
                          <th>Userid</th>
                          <th>Type</th>
                          <th>Name</th>
                          <th>Contact No</th>
                          <th>Email Id</th>
                          <th>State</th>
                          <th>Joining Date</th>
                          <th>Active Plan</th>
                          <th>Plan Activated On</th>
                          <th>Plan Status</th>
                          <th>First Shipped on	</th>
                          <th>Wallet Balance</th>
                          
                          <th>Yesterdays Revenue</th>
                          <th>Revenue in last 7 days</th>
                          <th>Revenue in <?= $tm;?> month</th>
                          
                          <th>Yesterdays Load (In Ton)</th>
                          <th>Load in last 7 days(In Ton)</th>
                          <th>Load in <?= $tm;?> month(In Ton)</th>
                          <th>Shipments in <?= $tm;?> month</th>
                          
                          <th>Not Picked Load in <?= $tm;?> month(In Ton)</th>
                          <th>Not Picked Revenue in <?= $tm;?> month</th>
                      </tr>
                  </thead>
                  <tbody>
                 <?php 
                    $yesterday= date("Y-m-d", strtotime("yesterday")); 
                     $day= date('d');
                     $mon = "date like '%".date('Y-m')."%'";
                     if($day>7){ $date1 = date('Y-m-d',strtotime("+1 days"));  $date2 = date('Y-m-d',strtotime("-6 days")); 
                       $con7= " date between '".$date2."' and '".$date1."'"; 
                     } else { $con7=$mon;}
                     if(($filters['month']??'')!=date('Y-m')){ $mon = "date like '%".($filters['month']??'')."%'";}
                     foreach ($code as $key):
                         if($table=='registration'){$p = $client($key->id); if (!$p) continue; $log=$key->id;}
                         else { $p = $client($key->login_id); if (!$p) continue; $log=$key->login_id;}
                    $pl = $plan($log);    
                         ?>
                      <tr class="active">
                        <?php if(in_array("Sales Head", $GLOBALS['permission'])) {?>  <td><?= $user($log); ?></td> <?php }?>
                          <td><?= $p->username; ?></td>
                          <td><?= $p->wallet; ?><?php if($p->capping>0){ echo '<br>Capping:'.$p->capping;}?></td>
                          <td><?= $p->first.' '.$p->last; ?></td>
                          <td><?= $p->phone; ?></td>
                          <td><?= $p->email; ?></td>
                          <td><?= $p->state; ?></td>
                          <td><?= date('d M Y',strtotime($p->date)); ?></td> 
                          <td><?= $pl['plan']; ?></td>
                          <td><?= $pl['date']; ?></td>
                          <td><?= $pl['status']; ?></td>
                          <td><?= $first("login_id='".$log."'");?></td> 
                           <td><?= $wallet($log);?></td> 
                           
                          <td><?= $revenue("login_id='".$log."' and date like '%".$yesterday."%'");?></td> 
                          <td><?= $revenue("login_id='".$log."' and ".$con7);?></td> 
                          <td><?= $revenue("login_id='".$log."' and ".$mon);?></td> 
                          
                          <td><?= $load("login_id='".$log."' and date like '%".$yesterday."%'");?></td> 
                          <td><?= $load("login_id='".$log."' and ".$con7);?></td> 
                          <td><?= $load("login_id='".$log."' and ".$mon);?></td>
                          <td><?= $ship("login_id='".$log."' and ".$mon);?></td>
                          
                          <td><?= $nload("login_id='".$log."' and ".$mon);?></td> 
                          <td><?= $nrevenue("login_id='".$log."' and ".$mon);?></td> 
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
                </div>        
              <div><?php echo $links; ?></div>
          </div>
        </div>
<script>$(function(){ $('select[name="userid"], select[name="login_id"]').each(function(){ if (!$(this).hasClass('select2-hidden-accessible')) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
