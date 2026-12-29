<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title;?></h3>
	    <div class="clearfix"></div>
            <div class="col-xs-12 col-sm-12" style="margin-bottom: 15px">
           <?= form_open('admin/invoice/sale') ?><?= csrf_field() ?><?= csrf_field() ?>
                
              <div class="col-lg-4">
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
                      <select class="form-control" name="status" >
                          <option value="All" <?php if(($filters['status']??'')=='All'){echo 'selected="selected"';}?>>All Status</option>
                          <option value="Paid" <?php if(($filters['status']??'')=='Paid'){echo 'selected="selected"';}?>>Paid</option>
                          <option value="Unpaid" <?php if(($filters['status']??'')=='Unpaid'){echo 'selected="selected"';}?>>Unpaid</option>
                    </select>                     
                  </p>
                  </div> 
               <!--<div class="col-lg-2">-->
               <!--   <p class="input-group">  -->
               <!--       <select class="form-control" name="type" >-->
               <!--           <option value="All" <?php if(($filters['type']??'')=='All'){echo 'selected="selected"';}?>>All Type</option>-->
               <!--           <option value="1" <?php if(($filters['type']??'')=='1'){echo 'selected="selected"';}?>>Live</option>-->
               <!--           <option value="3" <?php if(($filters['type']??'')=='3'){echo 'selected="selected"';}?>>Unlive</option>-->
               <!--           <option value="2" <?php if(($filters['type']??'')=='2'){echo 'selected="selected"';}?>>Cancel</option>-->
               <!--     </select>                     -->
               <!--   </p>-->
               <!--   </div>-->
              <div class="col-lg-3">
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
                      
                  <div class="col-lg-3" id="show" style="display:<?php if(($filters['date1']??'')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date1" class="form-control" value="<?= ($filters['date1']??'');?>">        
                  </p>
                  </div>
                  <div class="col-lg-3" id="show1" style="display:<?php if(($filters['date2']??'')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= ($filters['date2']??'');?>">        
                  </p>
                  </div>
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary"> <a class="btn btn-default" href="<?= site_url('admin/invoice/sale/all') ?>">Reset</a>        
                  </p>                  
                  </div> 
                <?= form_close();?>
          </div>
            <?php $paid = $total - $unpaid; ?>
            <div class="row">
                <div class="col-xs-12 col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>B2B Sales</strong> 
                            </div>
                            <div class="card-body card-block">
                                <div class="row">
                                    <div class="col-lg-3"><p>Invoice Amount : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($btotal,2); ?></b></h3></div>
                                    <div class="col-lg-3"><p style="color:#0bb57e">Paid Amount : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($bpaid,2); ?></b></h3></div>
                                    <div class="col-lg-3"><p style="color:#5e35b1">Credit Note : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($cnote,2); ?></b></h3></div>
                                    <div class="col-lg-3"><p style="color:#5e35b1">Debit Note : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($dn_b2b,2); ?></b></h3></div>
                                    <div class="col-lg-12 mt-4"></div>
                                    <div class="col-lg-3"><p style="color:red"> Amount Due: </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($bunpaid,2); ?></b></h3></div>
                                    </div>
                            </div>
                        </div> 
                </div>
                
                <div class="col-xs-12 col-sm-12">
                        <div class="card">
                            <div class="card-header" style="background: #000;color: #fff;">
                                <strong>Overall Sales</strong> 
                            </div>
                            <div class="card-body card-block">
                                <div class="row">
                                    <div class="col-lg-3"><p>Invoice Amount : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($btotal+$total,2); ?></b></h3></div>
                                    <div class="col-lg-3"><p>Subscription Plan : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($sub,2); ?></b></h3></div>
                                    <div class="col-lg-3"><p>Total Sales  : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($btotal+$total+$sub,2); ?></b></h3></div>
                                    <div class="col-lg-3"><p style="color:#0bb57e">Paid Amount : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format(($bpaid+$paid+$sub),2); ?></b></h3></div>
                                     <div class="col-lg-12 mt-4"></div>

                                    <div class="col-lg-3"><p style="color:#5e35b1">Credit Note : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($cnote,2); ?></b></h3></div>
                                    <div class="col-lg-3"><p style="color:#5e35b1">Debit Note : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($dn_b2b+$dn_b2c,2); ?></b></h3></div>
                                    <div class="col-lg-3"><p style="color:red"> Amount Due: </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($bunpaid+$unpaid,2); ?></b></h3></div>
                                     <div class="col-lg-3"><p style="color:red"> Wallet Amount Due: </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($wal_due,2); ?></b></h3></div>
                             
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
  

<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
