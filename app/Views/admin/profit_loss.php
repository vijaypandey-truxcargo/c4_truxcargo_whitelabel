<style>
    .tb { font-size:19px !important;}
</style>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
          <h3 class="pull-left"><?= $page_title?></h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
            <div class="row">
              <?= form_open('admin/profit/index') ?><?= csrf_field() ?>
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
                      <select class="form-control" name="panel">
                          <option value="All" <?php if(($filters['panel']??'')=='All'){echo 'selected="selected"';}?>>All Panel</option>
                         <?php foreach($partner as $partner1){?>
                          <option value="<?= $partner1->title;?>" <?php if(($filters['panel']??'')==$partner1->title){echo 'selected="selected"';}?>><?= $partner1->title;?></option>
                          <?php }?>
                       </select>                 
                  </p>
                </div> 
                <div class="col-lg-3">
                 <p class="input-group">
                      <select class="form-control" name="month" >
                          <option value="All" <?php if(($filters['month']??'')=='All'){echo 'selected="selected"';}?>>All Months </option>
                         <?php $m = date('Y-m', strtotime("-32 month"));for($i=0;$i<33;$i++){ $month = date('Y-m', strtotime("+$i month $m"));?>
                          <option value="<?= $month;?>" <?php if(($filters['month']??'')==$month){echo 'selected="selected"';}?>><?= date('M Y',strtotime($month));?></option>
                          <?php }?>
                      </select>                     
                  </p>
                </div> 
                <div class="col-lg-2" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary"> <a class="btn btn-default" href="<?= site_url('admin/profit/index/all') ?>">Reset</a>        
                  </p>                  
                </div> 
               <?= form_close();?>
                <?php $purchase = $amt;
                      $sale=$tamt;
                      $cn = $b2b_cn;
                      $dn = $b2b_dn;
                ?>
                <div class="col-xs-12 col-sm-12">
                    <div class="card">
                        <div class="card-header"><strong>Overview</strong> </div>
                        <div class="card-body card-block">
                            <div class="row">
                                <div class="col-lg-3"><p style="color:#5e35b1">Sale : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($sale,2); ?></b></h3></div>
                                <div class="col-lg-3"><p style="color:#5e35b1">Purchase : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($purchase,2); ?></b></h3></div>
                               <div class="col-lg-3"><p style="color:#5e35b1">CN : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?php if($cn>0){ echo number_format($cn,2); }else { echo 0;}?></b></h3></div>
                                <?php  $p=$sale-$purchase-$cn+$dn; ?> 
                               <div class="col-lg-3"><p style="color:#5e35b1">DN : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?php if($dn>0){ echo number_format($dn,2); }else { echo 0;}?></b></h3></div>
                                <div class="col-lg-12 mt-4"></div>
                                <div class="col-lg-3"><p> <span style="color:green">Gross Margin</span>: </p><h3 class="mb-0 mt-1"><b><i class="fa fa-inr"></i> <?= number_format($p,2); ?></b></h3></div>
                               
                              <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header"><strong>B2B</strong> </div>
                        <div class="card-body card-block">
                            <div class="row">
                                <div class="col-lg-3"><p style="color:#5e35b1">Sale : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?php if($tamt>0){  echo number_format($tamt,2); } else { echo 0;}?></b></h3></div>
                                <div class="col-lg-3"><p style="color:#5e35b1">Purchase : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?php if($amt>0){ echo number_format($amt,2); }else { echo 0;}?></b></h3></div>
                               <div class="col-lg-3"><p style="color:#5e35b1">CN : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?php if($b2b_cn>0){ echo number_format($b2b_cn,2); }else { echo 0;}?></b></h3></div>
                                 <?php $p_b2b=$tamt-$amt-$b2b_cn+$b2b_dn;?>
                               
                               <div class="col-lg-3"><p style="color:#5e35b1">DN : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?php if($b2b_dn>0){ echo number_format($b2b_dn,2); }else { echo 0;}?></b></h3></div>
                              
                                <div class="col-lg-12 mt-4"></div>
                                <div class="col-lg-3"><p> <span style="color:green">Gross Margin</span> : </p><h3 class="mb-0 mt-1"><b>  <i class="fa fa-inr"></i> <?= number_format($p_b2b,2); ?></b></h3></div>
                               
                               <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header"><strong>Shipping Partners Profit/Loss</strong> </div>
                        <div class="card-body card-block">
                            <div class="row">
                                <div class="col-lg-12">
                                    <table class="table table-bordered table-responsive tb">
                                        <thead>
                                            <tr>
                                                <th>Partners</th>
                                                <th>Sale</th>
                                                <th>Purchase</th>
                                                <th>Profit/Loss</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                             <?php foreach($partner as $partner){
                                                $view= $b2b_partner($partner->title,$cond2);
                                                ?>
                                            <tr>
                                                <td><span style="color:#7939cc; "><?= $partner->title; ?></span></td>
                                                <td><?= number_format($view['sale'],2); ?></td>
                                                <td><?= number_format($view['purchase'],2); ?></td>
                                                <td><?php $pl= round($view['sale'],2)-round($view['purchase'],2); if($pl<0){$cl='red';}else{$cl='green';}?>
                                                     <span style="color:<?= $cl;?>; font-weight:600"><?= number_format($pl,2);?></span>
                                                </td>
                                            </tr>
                                              <?php }?>
                                              <?php if(empty($partner)){ ?>
                                              <tr><td colspan="4">No active implemented shipping partners found. Check the Vendor master.</td></tr>
                                              <?php }?>
                                        </tbody>
                                    </table>
                                </div>
                                                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header"><strong>Performance</strong> </div>
                        <div class="card-body card-block">
                            <div class="row">
                                <div class="col-lg-1"> <p>Sales in Lac</p></div>                               
                                <div class="col-lg-8">
                                <?php
                                   $m2 = date('Y-m', strtotime('last day of -1 month'));
                                   $m3 = date('Y-m', strtotime('last day of -2 month'));
                                   $m4 = date('Y-m', strtotime('last day of -3 month'));
                                   $m5 = date('Y-m', strtotime('last day of -4 month'));
                                   $m6 = date('Y-m', strtotime('last day of -5 month')); 
                                    
                                   $t2 = date('M, Y', strtotime('last day of -1 month'));
                                   $t3 = date('M, Y', strtotime('last day of -2 month'));
                                   $t4 = date('M, Y', strtotime('last day of -3 month'));
                                   $t5 = date('M, Y', strtotime('last day of -4 month'));
                                   $t6 = date('M, Y', strtotime('last day of -5 month')); 
                                ?>
                                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

                                <canvas id="myChart" style="width:100%;max-width:600px"></canvas>
                                <script>
                                 const xValues = ['<?= $t6;?>','<?= $t5;?>','<?= $t4;?>','<?= $t3;?>','<?= $t2;?>'];
                                 const yValues = [<?= $pro($m6,'profit',$con);?>,<?= $pro($m5,'profit',$con);?>,<?= $pro($m4,'profit',$con);?>,<?= $pro($m3,'profit',$con);?>,<?= $pro($m2,'profit',$con);?>];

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
                                                 }]
                                        },
                                        options: {
                                            legend: {display: false},
                                            scales: {
                                                yAxes: [{ticks: {min: 0, max:20}}]
                                        }
                                    }});
                                </script>     
                                </div>
                                <div class="col-lg-3">                                    
                                    <p><div style="width: 18px;height: 18px; background: #0004ff;float: left; margin-right: 12px;"></div> B2B P&L</p>
                                </div>
                            </div></div>
                          
                    </div>
                </div>
            </div>
          </div>
        </div>

<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
