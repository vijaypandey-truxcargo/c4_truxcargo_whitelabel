<style> tspan{} .four-grid{margin-bottom: 28px;} #b2ccontainer svg, #member svg,#b2bcontainer svg{height:300px} .anychart-credits{display: none} .ph4{color: #7e7d7d; font-size: 18px; font-weight: 400;}</style>
<script src="https://cdn.anychart.com/js/8.0.1/anychart-core.min.js"></script>
<script src="https://cdn.anychart.com/js/8.0.1/anychart-pie.min.js"></script>
<style>
.chart-wrap {
    margin-left: 50px;
    font-family: sans-serif;
       height: 483px;
    width: 466px;
    display: flow-root;
}
.chart .title {
    font-weight: bold;
    font-size: 1.62em;
    padding: 0.5em 0 0.7em 0;
    text-align: center;
    white-space: nowrap;
}
.chart p { margin-bottom: 14px;
    text-transform: capitalize;
}
.chart b {    color: #14b548;width: 23%;
    display: block;
    float: left;}
.chart-wrap.vertical .grid {
      transform: translateY(0px) translateX(-20px) rotate(-90deg);
}
.chart-wrap .grid {
    position: relative;
    padding: 5px 0 5px 0;
    height: 89%;
    width: 89%;
    margin-top:0%;
    border-left: 2px solid #aaa;
    background: repeating-linear-gradient(90deg, transparent, transparent 19.5%, rgba(170, 170, 170, 0.7) 20%);
}
.chart-wrap.vertical .grid::before, .chart-wrap.vertical .grid::after {
    transform: translateX(-0.2em) rotate(90deg);
}
.chart-wrap.vertical .grid .bar::after {
    transform: translateY(-50%) rotate(45deg);
    display: block;
}
.chart-wrap .bar::after {
    content: attr(data-name);
    margin-left: 100%;
    padding: 10px;
        font-size: 13px;
    display: inline-block;
    white-space: nowrap;
}
.chart-wrap .grid::before {
    font-size: 0.8em;
    font-weight: bold;
    content: '0%';
    position: absolute;
    left: -0.5em;
    top: -1.5em;
}
.chart-wrap .bar {
    width: var(--bar-value);
    height: 18px;
    margin: 20px 0;
    background-color: #F16335;
    border-radius: 0 3px 3px 0;
}
 
.chart-wrap .grid::after {
    font-size: 0.8em;
    font-weight: bold;
    content: '100%';
    position: absolute;
    right: -1.5em;
    top: -1.5em;
}
</style>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
          <h3 class="pull-left"><?= $page_title;?></h3>
	      <div class="clearfix"></div>
          <div class="bs-example p-2" data-example-id="contextual-table">
           <?= form_open('admin/sales/summary') ?><?= csrf_field() ?>
              <?php  if(in_array("Sales Head", $GLOBALS['permission'])) {?> 
                <div class="col-lg-3 col-sm-6">
                    <p class="input-group">
                      <select class="form-control" name="userid">
                          <option value="All" <?php if(($filters['userid']??'')=='All'){echo 'selected="selected"';}?>>All Emp</option>
                         <?php foreach ($emp as $emp1){ ?>
                          <option value="<?= $emp1->userid;?>" <?php if(($filters['userid']??'')==$emp1->userid){echo 'selected="selected"';}?>><?php echo $user($emp1->userid);?> </option>
                         <?php }?>
                      </select>   
                   </p>
                </div> 
             <?php }?>
               <div class="col-lg-3 col-sm-6">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id']??'')=='All'){echo 'selected="selected"';}?>>All UserId</option>
                         <?php foreach ($res as $res){ ?>
                          <option value="<?= $res->login_id;?>" <?php if(($filters['login_id']??'')==$res->login_id){echo 'selected="selected"';}?>><?php $k= $client($res->login_id); if (!$k) continue; echo $k->username;?> </option>
                         <?php }?>
                      </select>   
                   </p>
                </div>  
                             
               <div class="col-lg-3 col-sm-6">
                   <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if(($filters['date']??'')=='All'){echo 'selected="selected"';}?>>All</option>
                          <option value="Today" <?php if(($filters['date']??'')=='Today'){echo 'selected="selected"';}?>>Today</option>
                          <option value="Yesterday" <?php if(($filters['date']??'')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                          <option value="7 Days" <?php if(($filters['date']??'')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                          <option value="30 Days" <?php if(($filters['date']??'')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                          <option value="This Month" <?php if(($filters['date']??'')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                          <option value="Last Month" <?php if(($filters['date']??'')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                          <option value="Custom Range" <?php if(($filters['date']??'')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                      </select>                     
                    </p>
                </div> 
                      
                <div class="col-lg-3 col-sm-6" id="show" style="display:<?php if(($filters['date1']??'')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date1" class="form-control" value="<?= ($filters['date1']??'');?>">        
                  </p>
                </div>
                <div class="col-lg-3 col-sm-6" id="show1" style="display:<?php if(($filters['date2']??'')){echo 'block';} else {echo 'none';}?>">
                    <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= ($filters['date2']??'');?>">        
                    </p>
                </div>
                <div class="col-lg-3 col-sm-6" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary"> <a class="btn btn-default" href="<?= site_url('admin/sales/summary/all') ?>">Reset</a>        
                  </p>                  
                </div> 
                <?= form_close();?>
                <div class="row">
                  <div class="col-xs-12 col-sm-12">
                      <?php if(in_array("Sales Head", $GLOBALS['permission']) && ($filters['userid']??'')=='All' && ($filters['login_id']??'')=='All'){?>
                       <div class="card">
                      <div class="card-header"> <strong>Overall Summary</strong>  </div>
                        <div class="card-body card-block">
                          <div class="row">
                            <div class="col-lg-3 col-sm-4"><p>Overall Sale : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format(($ab2b_sales+$ab2c_sales),2);?></b></h3></div>
                            <div class="col-lg-3 col-sm-4"><p>B2B Sale : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($ab2b_sales,2);?></b></h3></div>
                            <div class="col-lg-3 col-sm-4"><p>B2C Sale : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($ab2c_sales,2);?></b></h3></div>
                            <div class="col-lg-3 col-sm-4"><p>Wallet Recharge : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($awallet,2);?></b></h3></div>
                            <div class="clearfix"></div>
                            <hr>
                            <div class="col-lg-4"><p style="color:#0bb57e">Achieved: </p><h3 class="mb-0 mt-1"><b><?php  echo number_format($all,2);?> Ton</b></h3></div>
                            <div class="clearfix"></div>
                          </div>
                        </div>
                    </div>
                    <?php }?>
                    <div class="card">
                      <div class="card-header"> <strong> Sales Mapping Summary</strong>  </div>
                        <div class="card-body card-block">
                          <div class="row">
                            <div class="col-lg-3 col-sm-4"><p>Overall Sale : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format(($b2b_sales+$b2c_sales),2);?></b></h3></div>
                            <div class="col-lg-3 col-sm-4"><p>B2B Sale : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($b2b_sales,2);?></b></h3></div>
                            <div class="col-lg-3 col-sm-4"><p>B2C Sale : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($b2c_sales,2);?></b></h3></div>
                            <div class="col-lg-3 col-sm-4"><p>Wallet Recharge : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($wallet,2);?></b></h3></div>
                            <div class="clearfix"></div>
                            <hr>
                           <?php if(($filters['userid']??'')!='All'){?><div class="col-lg-4"><p>Target: </p><h3 class="mb-0 mt-1"><b> <?= number_format($target,2);?> Ton </b><br><small>(<?= date('M Y',strtotime($month));?>)</small></h3></div><?php }?>
                            <div class="col-lg-4 col-sm-4"><p style="color:#0bb57e">Achieved: </p><h3 class="mb-0 mt-1"><b><?php $total1 = $b2c/1000000 + $b2b/1000; echo number_format($total1,2);?> Ton</b></h3></div>
                            <?php if(($filters['userid']??'')!='All'){?><div class="col-lg-4"><p style="color:red"> Remaining: </p><h3 class="mb-0 mt-1"><b> <?php if($target>$total1){ echo number_format(($target-$total1),2).' Ton'; }?> </b></h3></div><?php }?>
                            <div class="clearfix"></div>
                          </div>
                        </div>
                    </div>
                    
                  </div>
                 
                   <div class="col-lg-5 col-xs-12 chart">
                      <div class="card">
                       <div class="card-body" style="display:flex;flex-direction: column-reverse;"> 
                         <h2 class="title">Sales Performance</h2>
                          <?php $ot =0; foreach ($arr as $arr1){ $ot = $ot +  $arr1['gain']; ?>
                         <p style="order: <?= round($arr1['gain']);?>"><b><?= $user($arr1['id']);?> : </b> Sales : <?= $arr1['sales'];?> , Ton : <?= $arr1['gain'];?></p>
                         <?php } $other= $all - $ot;?>
                 
                  <div id="b2bcontainer"></div>
                  <script>
                      anychart.onDocumentReady(function() {
                          var data = [
                                 <?php foreach ($arr as $arr1){ ?>
                              {x: "<?= $user($arr1['id']);?>", value: <?= $arr1['gain'];?>},
                             
                               <?php }?>
                              {x: "Other", value: <?= $other;?>}
                          ]; 
                          var chart = anychart.pie();
                          chart.title("Tonnage Performance");
                          chart.data(data);
                          chart.container('b2bcontainer');
                          chart.draw();
                      });
                  </script>
                  
                         </div>
                        </div> 
                    </div>
                   <div class="col-lg-7 col-xs-12">
                      <div class="card">
                       <div class="card-body">
                        <div class="chart-wrap vertical">
                             <h4 class="mt-3">Target Performance</h4>
                         <div class="grid">
                          <?php foreach ($arr as $arr){
                            if($arr['per']){?>
                            <div class="bar" style="--bar-value:<?= $arr['per'];?>%;" data-name="<?= $user($arr['id']);?>" title="Sales : <?= $arr['sales'];?> , Ton : <?= $arr['gain'];?>"></div>
                           <?php } }?>  
                         </div>
                        </div> 
                       </div>
                      </div> 
                     </div>
                  
                 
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
  
<script>$(function(){ $('select[name="userid"], select[name="login_id"]').each(function(){ if (!$(this).hasClass('select2-hidden-accessible')) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
