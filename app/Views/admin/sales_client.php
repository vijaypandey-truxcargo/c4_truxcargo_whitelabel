<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
function validate1(form) {
        return confirm('Do you really want to approv this client ?');   
}
</script>
<style>
    .Approved{background: green; color: #fff;padding: 4px 9px;
    border-radius: 4px;}
</style>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"> <?= $page_title; ?> </h3>
         <?php  if(!in_array("Sales Head", $GLOBALS['permission'])) { echo anchor('admin/sales/add_client','Add Client',['class'=>'btn btn-primary pull-right']);} ?>
             <div class="clearfix"></div>
   
        <div class="bs-example4" data-example-id="contextual-table" >
            <?= form_open('admin/sales/client') ?><?= csrf_field() ?>
             <?php  if(in_array("Sales Head", $GLOBALS['permission'])) {?> 
               <div class="col-lg-3">
                    <p class="input-group">
                      <select class="form-control" name="userid">
                          <option value="All" <?php if(($filters['userid']??'')=='All'){echo 'selected="selected"';}?>>All Emp</option>
                         <?php foreach ($emp as $emp){ ?>
                          <option value="<?= $emp->userid;?>" <?php if(($filters['userid']??'')==$emp->userid){echo 'selected="selected"';}?>><?php echo $user($emp->userid);?> </option>
                         <?php }?>
                      </select>   
                   </p>
                </div> 
             <?php }?>
               <div class="col-lg-3">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id']??'')=='All'){echo 'selected="selected"';}?>>All UserId</option>
                         <?php foreach ($res as $res){  $k= $client($res->login_id); if (!$k) continue; if($k){?>
                          <option value="<?= $res->login_id;?>" <?php if(($filters['login_id']??'')==$res->login_id){echo 'selected="selected"';}?>><?php echo $k->username;?> </option>
                         <?php } else { echo '<option value="">'.$res->login_id.'</option>';} }?>
                      </select>   
                   </p>
                </div> 
                
                 <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="status" >
                          <option value="All" <?php if(($filters['status']??'')=='All'){echo 'selected="selected"';}?>>All Mapping Status</option>
                          <option value="Pending" <?php if(($filters['status']??'')=='Pending'){echo 'selected="selected"';}?>>Pending</option>
                          <option value="Approved" <?php if(($filters['status']??'')=='Approved'){echo 'selected="selected"';}?>>Approved</option>
                           </select>                     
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
                      <input type="submit" name="apply" value="Apply" class="btn btn-warning"> <a class="btn btn-default" href="<?= site_url('admin/sales/client/all') ?>">Reset</a>        
                  </p>                  
                  </div> 
                <?= form_close();?> 
                 <?= form_open('admin/sales/report_client',['target'=>'_blank']) ?><?= csrf_field() ?>
                     <button class="btn btn-default pull-right" style="margin-bottom: 12px" type="submit"><i class="fa fa-download"></i> All Data</button>
                  <?= form_close();?>
              <table class="table table-responsive" id="example12">
                  <thead>
                      <tr>
                          <th>SNo</th>  
                         <?php if(in_array("Sales Head", $GLOBALS['permission'])) { ?> <th>Emp</th>  <?php }?>
                          <th>Userid</th>
                          <th>Name</th>
                          <th>Phone</th>
                          <th>Email</th>
                           <th>Date</th>
                          <th>status</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
                 <?php  foreach ($code as $key): $count++;
                        $p = $client($key->login_id); if (!$p) continue;?>
                      <tr class="active">
                           <td><?= $count; ?></td>
                        <?php if(in_array("Sales Head", $GLOBALS['permission'])) {?>  <td><?= $user($key->userid); ?></td> <?php }?>
                          <td><?= $p->username; ?></td>
                          <td><?= $p->first.' '.$p->last; ?></td>
                          <td><?= $p->phone; ?></td>
                          <td><?= $p->email; ?></td>
                            <td><?= date('d M Y',strtotime($p->date)); ?></td> 
                           <td><span class="<?= $key->status; ?>"><?= $key->status; ?></span> </td> 
                        
                          <td width="15%"><?php
                             if($key->status=='Pending') { 
                              echo form_open('admin/sales/delete_client',['onsubmit'=>'return validate(this);']), csrf_field(),
                                 form_hidden('id',$key->id),
                                 form_hidden('page',$page),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-left ml-1']),
                             form_close(); 
                              if(in_array("Sales Head", $GLOBALS['permission'])) {
                                echo form_open('admin/sales/client_approve',['onsubmit'=>'return validate1(this);']), csrf_field(),
                                 form_hidden('id',$key->id),
                                 form_hidden('page',$page),       
                                 form_submit(['name'=>'submit','value'=>'Approve','class'=>'btn btn-success ml-1']),
                             form_close();  }
                             }                             
                             else {
                                 $wal= $wallet($key->login_id);
                                 if(!empty($wal)) {echo "<b class='pull-left'>Wallet: ".round($wal).'</b>';}
                                if(in_array("Sales Head", $GLOBALS['permission'])) {
                                   echo form_open('admin/sales/delete_client',['onsubmit'=>'return validate(this);']), csrf_field(),
                                   form_hidden('id',$key->id),
                                   form_hidden('page',$page),
                                   form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-sm btn-danger pull-left ml-1']),
                                   form_close(); 
                                }
                            }    
                            ?> </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <div><?php echo $links; ?></div>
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
