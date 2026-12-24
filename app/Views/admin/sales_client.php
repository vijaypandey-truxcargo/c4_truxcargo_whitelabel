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
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"> <?= $page_title; ?> </h3>
         <?php  if(!in_array("Sales Head", $GLOBALS['permission'])) { echo anchor('admin/sales/add_client','Add Client',['class'=>'btn btn-primary pull-right']);} ?>
             <div class="clearfix"></div>
   
        <div class="bs-example4" data-example-id="contextual-table" >
            <?= form_open('admin/sales/client');?>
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
                         <?php foreach ($res as $res){  $k= $client($res->login_id); if($k){?>
                          <option value="<?= $res->login_id;?>" <?php if($this->session->userdata('login_id')==$res->login_id){echo 'selected="selected"';}?>><?php echo $k->username;?> </option>
                         <?php } else { echo '<option value="">'.$res->login_id.'</option>';} }?>
                      </select>   
                   </p>
                </div> 
                
                 <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="status" >
                          <option value="All" <?php if($this->session->userdata('status')=='All'){echo 'selected="selected"';}?>>All Mapping Status</option>
                          <option value="Pending" <?php if($this->session->userdata('status')=='Pending'){echo 'selected="selected"';}?>>Pending</option>
                          <option value="Yesterday" <?php if($this->session->userdata('status')=='Approved'){echo 'selected="selected"';}?>>Approved</option>
                           </select>                     
                  </p>
                  </div> 
                 <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All Date</option>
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
                      <input type="submit" name="apply" value="Apply" class="btn btn-warning">        
                  </p>                  
                  </div> 
                <?= form_close();?> 
                 <?= form_open('admin/sales/report_client',['target'=>'_blank'])?>
                     <input type="hidden" name="condition" value="<?= $condition;?>">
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
                        $p = $client($key->login_id);?>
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
                              echo form_open('admin/sales/delete_client',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_hidden('page',$page),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-left ml-1']),
                             form_close(); 
                              if(in_array("Sales Head", $GLOBALS['permission'])) {
                                echo form_open('admin/sales/client_approve',['onsubmit'=>'return validate1(this);']),
                                 form_hidden('id',$key->id),
                                 form_hidden('page',$page),       
                                 form_submit(['name'=>'submit','value'=>'Approve','class'=>'btn btn-success ml-1']),
                             form_close();  }
                             }                             
                             else {
                                 $wal= $wallet($key->login_id);
                                 if(!empty($wal)) {echo "<b class='pull-left'>Wallet: ".round($wal).'</b>';}
                                if(in_array("Sales Head", $GLOBALS['permission'])) {
                                   echo form_open('admin/sales/delete_client',['onsubmit'=>'return validate(this);']),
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