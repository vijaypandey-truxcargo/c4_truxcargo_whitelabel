<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $page_title;?></h3>
        </div>
    </div>        
    <div class="row">
        <div class="col-lg-12"> 
            <div class="card">
                    <div class="card-body card-block">
                        <?= form_open('management/orders/');?>  
                        <div class="row">                          
                          <div class="col-lg-3">
                            <p class="input-group">  
                              <select class="form-control select" name="member_id">
                                  <option value="All" <?php if($this->session->userdata('member_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                                  <?php foreach ($member as $member){ ?>
                                  <option value="<?= $member->id;?>" <?php if($this->session->userdata('member_id')==$member->id){echo 'selected="selected"';}?>><?= $member->first.' '.$member->last.' ('.$member->username.')';?> </option>
                                  <?php }?>
                              </select>
                            </p>    
                          </div>
                          <div class="col-lg-3">
                              <p class="input-group">
                              <input type="text" class="form-control" id="lrn" name="lrn" value="<?= $this->session->userdata('lrn');?>" placeholder="Search by LR No.">
                              </p>
                          </div>
                            <div class="col-lg-3">
                    <p class="input-group">
                      <select class="form-control  choose" name="payment" >
                          <option value="All" <?php if($this->session->userdata('payment')=='All'){echo 'selected="selected"';}?>>All Payments </option>
                          <option value="CoD" <?php if($this->session->userdata('payment')=='CoD'){echo 'selected="selected"';}?>>COD</option>
                          <option value="Prepaid" <?php if($this->session->userdata('payment')=='Prepaid'){echo 'selected="selected"';}?>>Prepaid</option>
                          <option value="To-Pay" <?php if($this->session->userdata('payment')=='To-Pay'){echo 'selected="selected"';}?>>To-Pay</option>
                          <option value="Franchise-ToPay" <?php if($this->session->userdata('payment')=='Franchise-ToPay'){echo 'selected="selected"';}?>>Franchise ToPay</option>
                      </select>                     
                    </p>
                </div> 
               <div class="col-lg-3">
                  <p class="input-group">
                      <select class="form-control  choose" name="status">
                          <option value="All" <?php if($this->session->userdata('status')=='All'){echo 'selected="selected"';}?>>All Status</option>
                          <option value="Manifested" <?php if($this->session->userdata('status')=='Manifested'){echo 'selected="selected"';}?>>Manifested</option>
                          <option value="In Transit" <?php if($this->session->userdata('status')=='In Transit'){echo 'selected="selected"';}?>>In Transit</option>
                          <option value="Pending" <?php if($this->session->userdata('status')=='Pending'){echo 'selected="selected"';}?>>Pending</option>
                          <option value="Dispatched" <?php if($this->session->userdata('status')=='Dispatched'){echo 'selected="selected"';}?>>Out For Delivery</option>
                           <option value="Delivered" <?php if($this->session->userdata('status')=='Delivered'){echo 'selected="selected"';}?>>Delivered</option>
                           <option value="Not Picked" <?php if($this->session->userdata('status')=='Not Picked'){echo 'selected="selected"';}?>>Not Picked</option>
                           <option value="RTO" <?php if($this->session->userdata('status')=='RTO'){echo 'selected="selected"';}?>>RTO</option>
                      </select>                 
                  </p>
                </div> 
                  <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control form-select" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All Dates</option>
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
                  <p class="input-group"> <input type="submit" name="apply" value="Apply" class="btn btn-primary btn-md">   </p>                  
                </div> 
              </div>
              <?= form_close();?> 
                </div>
              </div>
        
            <div class="card mt-4">
              <div class="card-body card-block">
                  <div class="row logis">
                      <div class="col-lg-4 col-sm-6"><p class="mb-0 mt-1">Today Load : </p><h4 class="mb-0 mt-1"><b style="color: #f0503c;"> <?= number_format($today_weight,2); ?> Kg</b></h4></div>
                      <div class="col-lg-4 col-sm-6"><p class="mb-0 mt-1">Overall Load <small>(Base On Search)</small> :</p><h4 class="mb-0 mt-1"><b style="color: #f0503c;">  <?= number_format($weight,2); ?> Kg</b></h4></div>
                      <div class="clearfix"></div>
                  </div>
              </div>
         </div>
            <div class="card mt-4">
             <div class="card-body">
                <div class="table-responsive border rounded"> 
                 <table class="table">
                  <thead>
                    <tr>
                        <th>S.No</th>
                        <th>User ID</th>
                        <th>LR/AWB NO.</th>
                        <th width="12%">MANIFESTED DATE</th>  
                        <th class="text-center">CONSIGNEE</th> 
                        <th>TYPE</th>
                        <th>Weight</th>
                        <th>Charged Amt</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
               <?php  if(empty($count)){ $count =0;} else {$count=$count;} 
               $cweight=$total=0;
               foreach($order as $order){  $count++;
               if(!empty($order->lastpay)){ $total = $total + $order->lastpay;}
                if(!empty($order->cweight)){$cweight = $cweight + $order->cweight;}?>
                    <tr>
                        <td><?= $count;?></td>
                        <td><b><?= $order->username;?></b><br>(<?= $order->first;?> <?= $order->last;?>)</td>
                        <td><a href="https://truxcargo.com/tracks/<?= explode(',',$order->waybills)[0];?>" target="_blank"><?= $order->lrnum;?></a></td>
                        <td><?php  $d1= date('Y-m-d'); $d2 = date('Y-m-d',strtotime($order->date));
                                   $date1=date_create($d1); $date2=date_create($d2);
                                   $diff=date_diff($date1,$date2); echo $diff->format("%a Days");  ?>  Ago<br><?= date('d M, Y',strtotime($order->date));?></td>
                        <td class="text-center text-bold"><?= $customer($order->customer_id);?> </td> 
                        <td><?php if($order->topay=='Yes'){echo 'To-Pay';} else if($order->ftopay=='Yes'){echo 'Franchise ToPay';}else if($order->d_mode=='CoD'){echo 'COD';} else {echo $order->d_mode;}?></td>
                        <td><?= $order->cweight;?> Kg</td>
                        <td><?= round($order->lastpay,2);?></td>
                        <td><span class="status <?= $order->awb_status;?>"><?= $order->awb_status;?></span></td>
                    </tr> 
               <?php }?>
                </tbody>
                <tfoot>
                    <tr> 
                        <td colspan="6" style="text-align: right"><b> Total</b></td>
                        <td><b><?= $cweight;?> Kg</b></td>
                        <td><b><i class="fa fa-inr"></i> <?= $total;?></b></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
                </div>    
             <p class="pagination"><?php echo $links; ?></p>
            </div>
         </div>
        </div> 
    </div>
</div>