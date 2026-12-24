<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
          <h3 class="pull-left"><?= $page_title;?></h3>
	  <div class="clearfix"></div>
          <div class="row">
            <div class="col-xs-12 col-sm-12">
                <div class="card">
                    <div class="card-header"> <strong>Overview</strong>  </div>
                    <div class="card-body card-block">
                        <div class="row">
                            <?php if(in_array("Sales Head", $GLOBALS['permission']) && $this->session->userdata('userid')=='All' && $this->session->userdata('login_id')=='All'){?>
                              <div class="col-lg-3"><p>Overall Sale: </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($asales,2);?></b></h3></div>
                               <div class="col-lg-3"><p style="color:#0bb57e">Overall Achieved: </p><h3 class="mb-0 mt-1"><b><?php $total1 = $atotal/1000; echo number_format($total1,2);?> Ton</b></h3></div>
                             <?php }?>
                            <div class="col-lg-3"><p>Mapping Sale: </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($sales,2);?></b></h3></div>
                            <?php if($this->session->userdata('userid')!='All'){?><div class="col-lg-3"><p>Target: </p><h3 class="mb-0 mt-1"><b> <?= number_format($target,2);?> Ton </b><br><small>(<?= date('M Y',strtotime($month));?>)</small></h3></div><?php }?>
                            <div class="col-lg-3"><p style="color:#0bb57e">Mapping Achieved: </p><h3 class="mb-0 mt-1"><b><?php $total1 = $total/1000; echo number_format($total1,2);?> Ton</b></h3></div>
                            <?php if($this->session->userdata('userid')!='All'){?><div class="col-lg-3"><p style="color:red"> Remaining: </p><h3 class="mb-0 mt-1"><b> <?php if($target>$total1){ echo number_format(($target-$total1),2).' Ton'; }?> </b></h3></div><?php }?>
                            
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
          <div class="bs-example4" data-example-id="contextual-table">
           <?= form_open('admin/sales/performance');?>
              <?php  if(in_array("Sales Head", $GLOBALS['permission'])) {?> 
               <div class="col-lg-3">
                    <p class="input-group">
                      <select class="form-control" name="userid">
                          <option value="All" <?php if($this->session->userdata('userid')=='All'){echo 'selected="selected"';}?>>All Emp</option>
                         <?php foreach ($emp as $emp){ ?>
                          <option value="<?= $emp->userid;?>" <?php if($this->session->userdata('userid')==$emp->userid){echo 'selected="selected"';}?>><?php echo $user($emp->userid);?> </option>
                         <?php }?>
                      </select>   
                   </p>
                </div> 
             <?php }?>
              <div class="col-lg-3">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All UserId</option>
                         <?php foreach ($res as $res){ ?>
                          <option value="<?= $res->login_id;?>" <?php if($this->session->userdata('login_id')==$res->login_id){echo 'selected="selected"';}?>><?php $k= $client($res->login_id); echo $k->username;?> </option>
                         <?php }?>
                      </select>   
                   </p>
                </div>  
              <div class="col-lg-3"> 
                  <p class="input-group">
                      <input type="text" class="form-control" id="lrn" name="lrn" value="<?= set_value('lrn');?>" placeholder="Search by LR No.">
                   </p>
                </div>                
              <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All</option>
                          <option value="Today" <?php if($this->session->userdata('date')=='Today'){echo 'selected="selected"';}?>>Today</option>
                          <option value="Yesterday" <?php if($this->session->userdata('date')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                          <option value="7 Days" <?php if($this->session->userdata('date')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                          <option value="30 Days" <?php if($this->session->userdata('date')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                          <option value="This Month" <?php if($this->session->userdata('date')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                          <option value="Last Month" <?php if($this->session->userdata('date')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                          <option value="Custom Range" <?php if($this->session->userdata('date')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                      </select>                     
                  </p>
                  </div> 
                      
                         <div class="col-lg-3" id="show" style="display:<?php if($this->session->userdata('date1')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date1" class="form-control" value="<?= $this->session->userdata('date1');?>">        
                  </p>
                  </div>
                  <div class="col-lg-3" id="show1" style="display:<?php if($this->session->userdata('date2')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= $this->session->userdata('date2');?>">        
                  </p>
                  </div>
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
                <?= form_close();?>
                  
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
                 <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example">
                  <thead>
                      <tr>
                        <th>S.NO</th>
                        <th>User ID</th>
                        <th>LR NO.</th>
                        <th width="15%">Date</th>  
                        <th>Mode</th>
                        <th>Weight</th>
                        <th>Charged Amt</th>
                        <th>Status</th>
                      </tr>
                  </thead>
                  <tbody>
                  <?php foreach($order as $order){  $count++;
                    $p = $client($order->login_id);?>
                    <tr>
                        <td><?= $count;?></td>
                        <td><b><?= $p->username;?></b><br>(<?= $p->first;?> <?= $p->last;?>)</td>
                        <td><?= $order->lrnum;?></td>
                        <td><?= date('d M, Y',strtotime($order->date));?></td>
                         <td><?php if($order->topay=='Yes'){echo 'To-Pay';} else if($order->ftopay=='Yes'){echo 'Franchise ToPay';}else if($order->d_mode=='CoD'){echo 'COD';} else {echo $order->d_mode;}?></td>
                        <td><?= $order->cweight;?> Kg</td>
                        <td><?= round($order->lastpay,2);?></td>
                        <td><span class="status <?= $order->awb_status;?>"><?= $order->awb_status;?></span></td>
                    </tr> 
               <?php }?>
                  </tbody>
              </table>
               <p class="pagination"><?php echo $links; ?></p>
                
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
  