 <style>
     tr td:first-child{min-width:50px;}
      tr td{min-width:120px;}
 </style>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">B2C MIS Report</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
             <?= form_open('admin/orderb2c/mis');?>
              <div class="col-lg-3">
                  <p class="input-group">
                      <select class="form-control" name="login_id" >
                          <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if($this->session->userdata('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>   
                   </p>
                </div> 
              
              <div class="col-lg-3"> 
                 <p class="input-group">
                     <input type="text" class="form-control" id="lrn" name="lrn" value="<?= set_value('lrn');?>" placeholder="Search by AWB No.">
                      </p>
                </div> 
              
               <div class="col-lg-3">
                  <p class="input-group">
                      <select class="form-control" name="payment">
                          <option value="All" <?php if($this->session->userdata('payment')=='All'){echo 'selected="selected"';}?>>All Payments </option>
                          <option value="COD" <?php if($this->session->userdata('payment')=='COD'){echo 'selected="selected"';}?>>COD</option>
                          <option value="Prepaid" <?php if($this->session->userdata('payment')=='Prepaid'){echo 'selected="selected"';}?>>Prepaid</option>
                           <option value="To-Pay" <?php if($this->session->userdata('payment')=='To-Pay'){echo 'selected="selected"';}?>>To-Pay</option>
                          <option value="Franchise-ToPay" <?php if($this->session->userdata('payment')=='Franchise-ToPay'){echo 'selected="selected"';}?>>Franchise-ToPay</option>
                      </select>                
                  </p>
                </div> 
               <div class="col-lg-3">
                    <p class="input-group">
                     <select class="form-control" name="status[]" multiple>
                          <option value="All" <?php if(in_array('All', $this->session->userdata('status'))){echo 'selected="selected"';}?>>All Status</option>
                          <option value="Manifested" <?php if(in_array('Manifested', $this->session->userdata('status'))){echo 'selected="selected"';}?>>Manifested</option>
                          <option value="In Transit" <?php if(in_array('In Transit', $this->session->userdata('status'))){echo 'selected="selected"';}?>>In Transit</option>
                          <option value="Pending" <?php if(in_array('Pending', $this->session->userdata('status'))){echo 'selected="selected"';}?>>Pending</option>
                          <option value="Dispatched" <?php if(in_array('Dispatched', $this->session->userdata('status'))){echo 'selected="selected"';}?>>Out For Delivery</option>
                          <option value="Delivered" <?php if(in_array('Delivered', $this->session->userdata('status'))){echo 'selected="selected"';}?>>Delivered</option>
                          <option value="RTO" <?php if(in_array('RTO', $this->session->userdata('status'))){echo 'selected="selected"';}?>>RTO</option>
                          <option value="LOST" <?php if(in_array('LOST', $this->session->userdata('status'))){echo 'selected="selected"';}?>>LOST</option> 
                          <option value="Not Picked" <?php if(in_array('Not Picked', $this->session->userdata('status'))){echo 'selected="selected"';}?>>Not Picked</option>

                      </select>               
                  </p>
                </div>   
               <div class="col-lg-3">
                   <p class="input-group">
                      <select class="form-control" name="panel[]" multiple>
                          <option value="All" <?php if(in_array('All', $this->session->userdata('panel'))){echo 'selected="selected"';}?>>All Panel</option>
                         <?php foreach ($panel as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(in_array($key->id, $this->session->userdata('panel'))){echo 'selected="selected"';}?>><?php echo $key->partner;?> </option>
                         <?php }?>
                      </select>   
                  </p>
                </div>
                 <div class="col-lg-3">
                  <p class="input-group">
                      <select class="form-control" name="cutoff">
                          <option value="All" <?php if($this->session->userdata('cutoff')=='All'){echo 'selected="selected"';}?>>All Pickup Cut Off</option>
                          <option value="Before" <?php if($this->session->userdata('cutoff')=='Before'){echo 'selected="selected"';}?>>Before Cut Off</option>
                          <option value="After" <?php if($this->session->userdata('cutoff')=='After'){echo 'selected="selected"';}?>>After Cut Off</option>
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
                      <input type="submit" name="apply" value="Search" class="btn btn-primary">        
                    </p>                  
                  </div> 
                  <?= form_close();?>
               <?= form_open('admin/orderb2c/report_all',['target'=>'_blank'])?>
                     <input type="hidden" name="condition" value="<?= $condition;?>">
                     <button class="btn btn-default pull-right" style="margin-bottom: 12px;margin-left:12px" type="submit"><i class="fa fa-download"></i> All Data</button>
                  <?= form_close();?>
                   
                <div class="col-lg-12" style="margin-bottom: 30px">  
                    <button class="btn Manifested status">Manifested : <?= $manifested;?></button>
                    <button class="btn Transit status">In Transit : <?= $transit;?></button>
                    <button class="btn Pending status">Pending : <?= $pending;?></button>
                    <button class="btn Dispatched status">OFD : <?= $ofd;?></button>
                    <button class="btn Delivered status">Delivered : <?= $delivered;?></button>
                    <button class="btn RTO status">RTO : <?= $rto;?></button>
                    <button class="btn LOST status">LOST : <?= $lost;?></button>
                    <button class="btn NOT status">Not Picked : <?= $not_picked;?></button>
                </div>
                 <div style="width:95% ;overflow-x: scroll">
                     <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%" id="example2999">
                   <thead>
                   <tr>
                    <th>S.No.</th>
                    <th>UserId</th>
                    <th>AWB NO</th>
                    <th>Child AWB</th>
                    <th>Order Id</th>
                    <th>No of Boxes</th>
                    <th>Actual Weight (gms)</th>
                    <th>Dimension Weight(gms)</th>
                    <th>Charged Weight (gms)</th>
                    <th>Dimension (cms)</th>
                    <th>Product Description</th>
                    <th>Invoice Value</th>
                     <th>Ewaybill</th>
                    <th>Insurance</th>
                    <th>Shipping Partner</th>
                    <th>Manifest Date</th>
                    <th>Pickup Date</th>
                    <th>Expected Date</th>
                    <th>Client Location/warehouse</th>
                    <th>Pickup Address</th>
                    <th>Pickup Contact No</th>
                    <th>Consignee name</th>
                    <th>Consignee Phone</th>
                    <th>Consignee Address</th>
                    <th>Last Scan Location</th>
                    <th>Last Scan Date</th>
                    <th>Current Status</th>
                    <th>Remarks</th>
                     <th>Payment Type</th>
                    <th>Collectable COD</th>
                    <th>Profit Amount</th>
                    <th>Zone</th>
                    <th>Charged Amt.</th>
                 </tr>
            </thead>
                  <tbody>
          <?php 
               if(empty($count)){ $sno =0;} else {$sno=$count;}   
               foreach ($mis as $mis){ $sno++;
               $shipper = $ship($mis->ship_with);
               $partner = $shipper->partner;
               $divisor=$shipper->divisor/1000;
               
                  $count = explode(',', $mis->count);
                  $width = explode(',', $mis->width);
                  $length = explode(',', $mis->length);
                  $height = explode(',', $mis->height);
                 
                  if(!empty($mis->width) && !empty($mis->height) && !empty($mis->length)){  $weight=0;
                     for($i=0;$i<sizeof($width);$i++){ $weight = $weight + (float)$count[$i]*(float)$width[$i]*(float)$length[$i]*(float)$height[$i]/$divisor; }
                     $dweight = number_format($weight,2);
                   } else {$dweight='';}
                   
                   $pick = $pickup($mis->pickup);
                   $days = $day($mis->ship_with,$mis->zone)+1;
                   $days1 = $day($mis->ship_with,$mis->zone);
            ?>
                <tr>
                    <td><?= $sno;?></td>
                    <td><?= $user($mis->login_id);?></td>
                    <td><?php echo $mis->waybill;  if($mis->img_link=='Maruti'){ echo '<br>cAWB: '.$mis->tracking_id; } ?></td>
                    <td><?= str_replace($mis->waybill.',','',$mis->mps);?></td>
                    <td><?= $mis->order_id;?></td>
                    <td><?= $mis->quantity;?></td>
                    <td><?= number_format($mis->weight,2);?></td>
                    <td><?= $dweight;?></td>
                    <td><?= number_format($mis->charged_weight,2);?></td>
                    <td><?php if(!empty($dweight)){ for($i=0;$i<sizeof($width);$i++){
                          echo $count[$i].': '.$length[$i].'x'.$width[$i].'x'.$height[$i].' ';   
                    }}?></td>
                    <td><?= $mis->products_desc;?></td>
                    <td><?= $mis->total_amount;?></td>
                    <td><?php if($mis->total_amount>=50000){ echo $mis->ewbn; }?></td>
                    <td><?= $mis->insurance;?></td>
                    <td><?= $partner;?></td>
                    <td><?= date('d-m-Y  h:i A',strtotime($mis->date));?></td>
                    <td><?php if(!empty($mis->pickupDate)){ echo $now=$mis->pickupDate;} else {$now=$mis->date;}?></td> 
                    <td> <?php if(!empty($now)){ $d = explode(' ',$now)[0]; echo date("d-m-Y", strtotime("+$days days $d"));}?></td>
                    <td><?= $pick->nickname;?></td>
                    <td><?= $pick->address;?>, <?= $pick->city;?>, <?= $pick->state;?>- <?= $pick->pincode;?></td>
                    <td><?= $pick->phone;?></td>
                    <td><?= $mis->name;?></td>
                    <td><?= $mis->phone;?></td>
                    <td><?= $mis->address;?>, <?= $mis->city;?>, <?= $mis->state;?>- <?= $mis->pin;?></td>
                    <td><?= $mis->statusLocation;?></td>
                    <td><?= $mis->statusDate;?></td>
                    <td><?= $mis->status;?></td>                   
                    <td><?php if($mis->status=='Delivered'){ echo 'Delivered To Consignee';} else{ echo $mis->remark;}?></td>
                    <td><?php if($mis->ftopay=='Yes'){echo 'Franchise-ToPay';}else if($mis->topay=='Yes'){echo 'To-Pay';} else{echo $mis->payment_mode;}?></td>
                    <td><?= $mis->cod_amount;?></td>  
                     <td><?= $mis->profit;?></td>   
                     <td><?= $mis->zone;?></td> 
                     <td><?= $mis->lastpay;?></td> 
                 </tr>  
               <?php  }?>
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
 <script>  
$(document).ready(function(){  
      $('#search_lrn').on('submit', function(e){  
           e.preventDefault();              
           var lrn = $("#lrn").val();
      if(lrn.length==0){
          document.getElementById("error").innerHTML= "Empty LR No!";         
          return false;
      }
      else{
          document.getElementById("error").innerHTML= "";
          document.getElementById("search_lrn").submit();              
              }  
      });  
 });  
 </script>   
 