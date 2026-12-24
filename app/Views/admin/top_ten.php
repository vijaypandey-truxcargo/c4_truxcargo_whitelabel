<style>
    .agileinfo-grap {margin-bottom: 0em;}
    .circleProgress { width: 100%; margin: auto;} .mb-2{margin-bottom: 20px}
    .circleProgress span{position: absolute; left: 50%; top: 52%;  transform: translate(-50%,-50%);  color: #fff;  font-size: 16px;font-weight: 500;}
    .four-grid{margin-bottom: 28px;} #b2ccontainer svg, #member svg,#b2bcontainer svg{height:300px} .anychart-credits{display: none} .ph4{color: #7e7d7d; font-size: 18px; font-weight: 400;}</style>
<script src="https://cdn.anychart.com/js/8.0.1/anychart-core.min.js"></script>
<script src="https://cdn.anychart.com/js/8.0.1/anychart-pie.min.js"></script>
 
<div id="page-wrapper">
  <div class="graphs">
      <div style=" background: #fff; padding: 16px 0px 0; display: inline-block;  width: 100%;">
      <div class="col-lg-4"> 
          <?= form_open('admin/dashboard/top_ten');?>
          <div class="col-lg-8">
                <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if($this->session->flashdata('date')=='All'){echo 'selected="selected"';}?>>All Dates</option>
                          <option value="Today" <?php if($this->session->flashdata('date')=='Today'){echo 'selected="selected"';}?>>Today</option>
                          <option value="Yesterday" <?php if($this->session->flashdata('date')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                          <option value="7 Days" <?php if($this->session->flashdata('date')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                          <option value="30 Days" <?php if($this->session->flashdata('date')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                          <option value="This Month" <?php if($this->session->flashdata('date')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                          <option value="Last Month" <?php if($this->session->flashdata('date')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                          <option value="Custom Range" <?php if($this->session->flashdata('date')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                      </select>                     
                </p>
          </div> 
          <div class="col-lg-8" id="show" style="display:<?php if($this->session->flashdata('date1')){echo 'block';} else {echo 'none';}?>">
                <p class="input-group"><input type="date" name="date1" class="form-control" value="<?= $this->session->flashdata('date1');?>"> </p>
          </div>
          <div class="col-lg-8" id="show1" style="display:<?php if($this->session->flashdata('date2')){echo 'block';} else {echo 'none';}?>">
                <p class="input-group"><input type="date" name="date2" class="form-control" value="<?= $this->session->flashdata('date2');?>"> </p>
          </div>
          <div class="col-lg-3" id="apply">
                <p class="input-group"><input type="submit" name="submit" value="Apply" class="btn btn-warning"></p> 
          </div> 
          <?= form_close();?>
      </div> 
    </div>  
       <!---------------- Top users---------------------->  
      <?php if(in_array("Top Users", $GLOBALS['permission'])){ ?>
      <div class="agileinfo-grap">
          <div class="row">
              <div class="col-lg-4">
           <div class="card bg-dash"> 
             <div class="card-body">
                <div class="top">
                <h3>Top 10 Sales POC</h3>
                <div class="top5">
                 <?php  $array_size = count($arr);
                 for($i = 0; $i < $array_size; $i ++) {
                     for($j = 0; $j < $array_size; $j ++) { 
                         if($arr[$i]['ton'] <  $arr[$j]['ton']) {
                             $tem = $arr[$i]['ton'];
                             $user1 = $arr[$i]['id'];
                             $arr[$i]['ton']=$arr[$j]['ton'];
                             $arr[$i]['id']=$arr[$j]['id'];
                             $arr[$j]['ton']= $tem;
                             $arr[$j]['id']= $user1;
                         }
                      }
                  }
                  $size = sizeof($arr);
                  $p=0;
                  for($i=$size-1;$i>$size-11;$i--){$p++;
                      if($i<0){break;}?>
                    <div class="tmain">
                        <div class="tcount tc<?=$p;?>"> <?= $p;?></div>
                        <div class="tpb"><b> <?= $poc($arr[$i]['id']);?> </b></div>
                        <div class="tw"><?= number_format($arr[$i]['ton'],2);?> TON</div>
                    </div>
                <?php }?>
                 </div>  </div>
             </div></div>
        </div>
        <div class="col-lg-4">
           <div class="card bg-dash"> 
             <div class="card-body">
                <div class="top">
                <h3>Top 10 Users of B2B</h3>
                <div class="top5">
                 <?php $array_size = count($top);
                 for($i = 0; $i < $array_size; $i ++) {
                     for($j = 0; $j < $array_size; $j ++) { 
                         if($top[$i]['kg'] <  $top[$j]['kg']) {
                             $tem = $top[$i]['kg'];
                             $user1 = $top[$i]['login_id'];
                             $top[$i]['kg']=$top[$j]['kg'];
                             $top[$i]['login_id']=$top[$j]['login_id'];
                             $top[$j]['kg']= $tem;
                             $top[$j]['login_id']= $user1;
                         }
                      }
                  }
                  $size = sizeof($top);
                  $p=0;
                  for($i=$size-1;$i>$size-11;$i--){$p++;
                      if($i<0){break;}?>
                    <div class="tmain">
                        <div class="tcount tc<?=$p;?>"> <?= $p;?></div>
                        <div class="tpb"> <?= $user($top[$i]['login_id']);?> </div>
                        <div class="tw"><?= number_format($top[$i]['kg']/1000,2);?> TON</div>
                    </div>
                <?php }?>
                 </div>  </div>
             </div></div>
        </div>
          
          <div class="col-lg-4">
           <div class="card bg-dash"> 
              <div class="card-body">
                <div class="top" >
                <h3>Top 10 Users of B2C</h3>
                <div class="top5">
                  <?php $p=0; foreach ($topb2c as $topb2c){$p++;?>
                    <div class="tmain">
                        <div class="tcount tc<?=$p;?>"> <?= $p;?></div>
                        <div class="tpb"> <?= $user($topb2c->login_id);?> </div>
                        <div class="tw"><?= $topb2c->waybill;?> </div>
                    </div>
                <?php }?>
                 </div>  </div>
             </div>
           </div></div>
          </div>  </div>
      <?php }?>
