<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>  
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
          <h3 class="pull-left">All Deliver Order</h3>
	  <div class="clearfix"></div>
           
          <div class="bs-example4" data-example-id="contextual-table">
             <?php if(in_array("Update Facility", $GLOBALS['permission'])){ ?>
              <button onclick="reply()" data-toggle="modal" data-target="#reply" class="btn btn-primary pull-right mb-1">Add LR </button>
              <?php }?>
              <div class="clearfix"></div>
          <?= form_open('admin/truxcargo/deliver')?>
            <div class="col-lg-3">
                 <p class="input-group">
                   <select class="form-control" name="login_id">
                      <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Warehouse</option>
                      <?php foreach ($center as $key){ ?>
                      <option value="<?= $key->login_id;?>" <?php if($this->session->userdata('login_id')==$key->login_id){echo 'selected="selected"';}?>><?php echo $key->city;?> </option>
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
                      <select class="form-control  choose" name="status">
                          <option value="All" <?php if($this->session->userdata('status')=='All'){echo 'selected="selected"';}?>>All Status</option>
                           <option value="In Transit" <?php if($this->session->userdata('status')=='In Transit'){echo 'selected="selected"';}?>>In Transit</option>
                          <option value="Pending" <?php if($this->session->userdata('status')=='Pending'){echo 'selected="selected"';}?>>Pending</option>
                          <option value="Out For Delivery" <?php if($this->session->userdata('status')=='Out For Delivery'){echo 'selected="selected"';}?>>Out For Delivery</option>
                           <option value="Delivered" <?php if($this->session->userdata('status')=='Delivered'){echo 'selected="selected"';}?>>Delivered</option>
                            <option value="Undelivered" <?php if($this->session->userdata('status')=='Undelivered'){echo 'selected="selected"';}?>>Undelivered</option>
                       </select>                 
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
                    <input type="submit" name="apply" value="Apply" class="btn btn-warning">        
               </p>                  
            </div> 
          <?= form_close();?>   
          <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
              <div style="width:95% ;overflow-x: scroll">       
              <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example">
                <thead>
                   <tr>
                      <th>S.NO</th>
                      <th> Deliver Partner</th>
                       <th>LR No.</th>
                       <th>Payment Mode</th>
                      <th>COD Amt</th>
                      <th>Profit Amt</th>
                      <th>Consignee</th>
                      <th> Delivery Address</th> 
                      <th>Status</th>
                      <th>Date</th> 
                      <th>Action</th>
                   </tr>
                </thead>
                <tbody>
                <?php  
                 if(empty($count)){ $count =0;} else {$count=$count;} 
                 foreach ($order as $key){$count++; 
                  $details = $info($key->lrnum);
                   if(!empty($details)){
                              $add = $address($details->customer_id);
                              if($details->topay=='Yes'){$mode= 'To-Pay';} 
                              else  if($details->ftopay=='Yes'){$mode= 'Franchise-ToPay';} 
                              else if($details->d_mode=='Prepaid'){ $mode='Prepaid';} else{$mode='COD';}
                             $cod = $details->amount;
                             $name = $add->name;
                             $phone = $add->phone;
                             $address1 = $add->address;
                             $city = $add->city;
                             $state = $add->state;
                             $pincode = $add->pincode;
                             $profit = $details->profit;
                             $deliver = $details->deliver_center;
                         }
                         else {
                             $res = $b2c($key->lrnum);
                              if($res->topay=='Yes'){$mode= 'To-Pay';} 
                              else if($res->ftopay=='Yes'){$mode= 'Franchise-ToPay';} 
                              else{ $mode = $res->payment_mode;} 
                             $cod = $res->cod_amount;
                             $name = $res->name;
                             $phone = $res->phone;
                             $address1 = $res->address;
                             $city = $res->city;
                             $state = $res->state;
                             $pincode = $res->pin;
                             $profit = $res->profit;
                             $deliver = $res->deliver_center;
                          }
                 ?>
                <tr>
                    <td><?= $count;?></td>
                    <td width="15%"><?= '<b>'.$deliver.'</b><br> '.$user($key->login_id);?></td>
                    <td width="15%"><?= str_replace(',',', ',$key->lrnum);?></td>
                    <td><?= $mode;?></td>
                    <td><?= $cod;?></td>
                    <td><?= $profit;?></td>
                    <td><?= $name;?><br><?= $phone;?></td>
                    <td width="20%"><?= $address1;?>, <?= $city;?> <?= $state;?>-<?= $pincode;?>  </td>
                    <td><span class="status <?= $key->status;?>"><?= $key->status;?></span></td>
                    <td width="10%"><?= date('d M, Y',strtotime($key->date));?></td>
                    <td><?php 
                         $due= (strtotime(date('Y-m-d')) - strtotime($key->date))/60/60/24;
                        if(in_array("Update Facility", $GLOBALS['permission']) && $due<3){  
                            echo form_open('admin/truxcargo/delete_deliver',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger']),
                                 form_close(); } ?> </td>
                </tr>  
               <?php }?>
                  </tbody>
              </table>
              </div>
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
 
 <div class="modal fade none-border" id="reply">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><strong> ADD LR IN TRANSIT</strong></h4>
            </div>
            <?= form_open('admin/truxcargo/add_deliver');?>
             <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group">
                            <label class="control-label mb-1">LR NO <span class="red">*</span></label>
                           <select class="form-control" name="lrnum">
                          <?php foreach ($lr as $lr){ ?>
                          <option value="<?php echo $lr->lrnum;?>"><?php echo $lr->lrnum;?> </option>
                         <?php }?>
                      </select>  
                        </div>
                    </div>
                     <div class="col-lg-12">     
                        <div class="form-group">
                            <label class="control-label mb-1">Warehouse <span class="red">*</span></label>
                           <select class="form-control" name="login_id">
                          <?php foreach ($center as $center){ ?>
                          <option value="<?php echo $center->login_id;?>"><?php echo $center->city;?> </option>
                         <?php }?>
                      </select>  
                        </div>
                    </div> 
                    
                 </div>    
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <input type="submit" id="submit" value="Add" class="btn btn-primary">
            </div>
          <?= form_close();?>
        </div>
    </div>
</div>
   
 