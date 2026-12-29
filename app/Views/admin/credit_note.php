 <style>
     .dropbtn {
     background-color: #ffffff;
    color: #585757;
    padding: 6px;
    font-size: 20px;
    border: none;
    cursor: pointer;
    border-radius: 50%;
    width: 34px;
    height: 34px;
    border: 1px solid #585757;
    line-height: 20px;
}

.dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: 115px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
  right:0;
}

.dropdown-content a, .dropdown-content button {
  color: black;
    padding: 7px 16px;
    text-decoration: none;
    display: block;
    border: 0;
    background: no-repeat;
}

.dropdown-content a:hover {
    background-color: #000000;
    color: #fff;}

.dropdown:hover .dropdown-content {
  display: block;
}

.dropdown:hover .dropbtn {
 background-color: #FFC107;
    color: #fff;
    border-color: #fff;
} 
.mb-2{ margin-bottom: 20px}</style>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
          <h3 class="pull-left"><?= $page_title;?></h3>
             <?php if(in_array("Add Billing", $GLOBALS['permission'])){ echo anchor('admin/cn/create_cn','Create CN',['class'=>'btn btn-danger pull-right']);}?>
	 
	  <div class="clearfix"></div>
            <div class="row">
              <div class="col-xs-12 col-sm-12">
                <div class="card">
                    <div class="card-header"> <strong>Overview</strong> </div>
                    <div class="card-body card-block">
                        <div class="row">
                           <div class="col-lg-3"><p>CN Amount : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($total,2); ?></b></h3></div>
                           <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
               </div>
            </div>
           <div class="bs-example4" data-example-id="contextual-table">              
             <?= form_open('admin/cn/index') ?><?= csrf_field() ?>
              <div class="col-lg-3">
                   <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id']??'')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(($filters['login_id']??'')==$key->id){echo 'selected="selected"';}?>><?php echo $key->company.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>   
                  </p>
                </div>                 
                <div class="col-lg-3"> 
                  <p class="input-group">
                      <input type="text" class="form-control" name="notes" value="<?= set_value('notes');?>" placeholder="Search by Particulars">
                   </p>
                </div> 
               <div class="col-lg-3"> 
                  <p class="input-group">
                      <input type="text" class="form-control" name="inv" value="<?= set_value('inv');?>" placeholder="Search by Invoice No.">
                   </p>
                </div> 
                <div class="col-lg-3"> 
                  <p class="input-group">
                      <input type="text" class="form-control" name="cno" value="<?= set_value('cno');?>" placeholder="Search by CN.">
                   </p>
                </div> 

               <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if(($filters['date']??'')=='All'){echo 'selected="selected"';}?>>All Date</option>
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
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary"> <a class="btn btn-default" href="<?= site_url('admin/cn/index/all') ?>">Reset</a>        
                  </p>                  
                  </div> 
                <?= form_close();?>
               <?= form_open('admin/cn/report',['target'=>'_blank']) ?><?= csrf_field() ?>
                                                                <button class="btn btn-default pull-right" style="margin-bottom: 12px; margin-left: 10px" type="submit"><i class="fa fa-download"></i> All Data</button>
                  <?= form_close();?>
                 
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
                 <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 98%;"  id="example2">
                  <thead>
                      <tr>
                         <th>UserId</th> 
                         <th>Date </th>
                         <th>CN No</th>
                         <th>Particulars</th>
                         <th>Amount</th>
                         <th>Invoice No </th>                          
                         <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
                  <?php if(empty($count)){ $count =0;} else {$count=$count;} 
                    foreach ($memo1 as $invoice){$count++; 
                     $log= $user($invoice->login_id);
                  ?>
                  <tr>
                    <td><?php if(!empty($log)){ echo '<b>'.$log->username.'</b><br>'.$log->company; } else { echo 'NA';}?></td>
                    <td width="12%"><?= date('d M,Y',strtotime($invoice->date));?></td>
                    <td width="14%"><?= $invoice->prefix.$invoice->cno;?></td>  
                    <td width="19%"><?= str_replace(',',', ',$invoice->notes);?></td>
                    <td width="13%"><?= number_format($invoice->amount,2);?></td>
                    <td width="14%"><?= $invoice->title.$invoice->invoice_no;?></td>
                    <td>
                        <div class="dropdown ml-1">
                            <button class="dropbtn"><i class="fa fa-caret-down"></i></button>
                            <div class="dropdown-content">                                
                            <?php                              
                               echo anchor("admin/cn/cn_info/{$invoice->id}/b2c",'<i class="fa fa-eye"></i> View');
                             ?>
                            </div>
                        </div>                    
                     </td>                      
                </tr>  
               <?php }
                   
                    foreach ($memo as $invoice){$count++; 
                     $log= $user($invoice->login_id);
                  ?>
                  <tr>
                    <td><?php if(!empty($log)){ echo '<b>'.$log->username.'</b><br>'.$invoice->company; } else { echo 'NA';}?></td>
                    <td width="12%"><?= date('d M,Y',strtotime($invoice->date));?></td>
                    <td width="14%"><?= $invoice->prefix.$invoice->cno;?></td>  
                    <td width="19%"><?= str_replace(',',', ',$invoice->notes);?></td>
                    <td width="13%"><?= number_format($invoice->amount,2);?></td>
                    <td width="14%"><?= $invoice->title.$invoice->invoice_no;?></td>
                    <td>
                        <div class="dropdown ml-1">
                            <button class="dropbtn"><i class="fa fa-caret-down"></i></button>
                            <div class="dropdown-content">                                
                            <?php                              
                               echo anchor("admin/cn/cn_info/{$invoice->id}/b2b",'<i class="fa fa-eye"></i> View');
                             ?>
                            </div>
                        </div>                    
                     </td>                      
                </tr>  
               <?php }?>
                  </tbody>
              </table>
                <div><?php echo $links; ?></div>
                <button class="btn btn-warning mt-3 pull-right" onclick="goto()">Go To</button>
                <input type="hidden" id="url" value="<?= site_url('admin/cn/index/');?>" > 
                <input type="text" name="count" class="form-control mt-3 pull-right" id="count" placeholder="Enter Page No" style="width:130px">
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
