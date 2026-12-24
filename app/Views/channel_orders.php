<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $page_title;?></h3>
        </div>
        <div class="d-flex flex-column">
            <?= form_open('dashboard/report_b2c',['target'=>'_blank'])?>
                <input type="hidden" name="condition" value="<?= $condition;?>">
                <button class="btn btn-warning btn-report pull-right ml-2" type="submit"><i class="fa fa-download"></i> Report</button>
             <?= form_close();?>
                   
        </div>  
    </div> 
    <div class="row">            
          <div class="col-lg-12">
              <div class="weight_reconcilation_bg" style="padding: 2rem">
                  <?= form_open('all/channel',['class'=>'rate_form']);?>
                  <div class="row mt-20">
                      <div class="col-lg-2">                      
                          <div class="form-group">
                           <select class="form-control form-select choose" name="status" >
                            <option value="All" <?php if($this->session->userdata('status')=='All'){echo 'selected="selected"';}?>>All Status</option>
                            <option value="Manifested" <?php if($this->session->userdata('status')=='Manifested'){echo 'selected="selected"';}?>>Manifested</option>
                            <option value="In Transit" <?php if($this->session->userdata('status')=='In Transit'){echo 'selected="selected"';}?>>In Transit</option>
                            <option value="Pending" <?php if($this->session->userdata('status')=='Pending'){echo 'selected="selected"';}?>>Pending</option>
                            <option value="Dispatched" <?php if($this->session->userdata('status')=='Dispatched'){echo 'selected="selected"';}?>>Dispatched</option>
                            <option value="Delivered" <?php if($this->session->userdata('status')=='Delivered'){echo 'selected="selected"';}?>>Delivered</option>
                            <option value="Not Picked" <?php if($this->session->userdata('status')=='Not Picked'){echo 'selected="selected"';}?>>Not Picked</option>
                            <option value="RTO" <?php if($this->session->userdata('status')=='RTO'){echo 'selected="selected"';}?>>RTO</option>
                           </select>                     
                          </div>
                      </div> 
                      <div class="col-lg-2">  
                       <div class="form-group">
                         <select class="form-control choose" name="payment">
                          <option value="All" <?php if($this->session->userdata('payment')=='All'){echo 'selected="selected"';}?>>All Payments </option>
                          <option value="COD" <?php if($this->session->userdata('payment')=='COD'){echo 'selected="selected"';}?>>COD</option>
                          <option value="Prepaid" <?php if($this->session->userdata('payment')=='Prepaid'){echo 'selected="selected"';}?>>Prepaid</option>
                          <option value="To-Pay" <?php if($this->session->userdata('payment')=='To-Pay'){echo 'selected="selected"';}?>>To-Pay</option>
                          <option value="Franchise-ToPay" <?php if($this->session->userdata('payment')=='Franchise-ToPay'){echo 'selected="selected"';}?>>Franchise-ToPay</option>
                         </select>                     
                       </div>
                     </div> 
                      <div class="col-lg-2">                      
                          <div class="form-group">
                           <select class="form-control choose" name="channel" >
                            <option value="All" <?php if($this->session->userdata('channel')=='All'){echo 'selected="selected"';}?>>All Channels</option>
                            <option value="Magento" <?php if($this->session->userdata('channel')=='Magento'){echo 'selected="selected"';}?>>Magento</option>
                            <option value="Shopify" <?php if($this->session->userdata('channel')=='Shopify'){echo 'selected="selected"';}?>>Shopify</option>
                            <option value="Woocommerce" <?php if($this->session->userdata('channel')=='Woocommerce'){echo 'selected="selected"';}?>>Woocommerce</option>
                            <option value="API" <?php if($this->session->userdata('channel')=='API'){echo 'selected="selected"';}?>>REST APIs</option>
                           </select>                     
                          </div>
                      </div> 
                      <div class="col-lg-3">
                           <div class="form-group">  
                            <select class="form-control choose" name="date" id="date" onchange="dateSearch()">
                              <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All Dates</option>
                              <option value="Today" <?php if($this->session->userdata('date')=='Today'){echo 'selected="selected"';}?>>Today</option>
                              <option value="Yesterday" <?php if($this->session->userdata('date')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                              <option value="7 Days" <?php if($this->session->userdata('date')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                              <option value="30 Days" <?php if($this->session->userdata('date')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                              <option value="This Month" <?php if($this->session->userdata('date')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                              <option value="Last Month" <?php if($this->session->userdata('date')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                              <option value="Custom Range" <?php if($this->session->userdata('date')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                            </select>                     
                           </div>
                      </div> 
                      <div class="col-lg-3" id="show" style="display:<?php if($this->session->userdata('date1')){echo 'block';} else {echo 'none';}?>">
                            <div class="form-group">
                              <input type="date" name="date1" class="form-control" value="<?= $this->session->userdata('date1');?>">        
                            </div>
                      </div>
                      <div class="col-lg-3" id="show1" style="display:<?php if($this->session->userdata('date2')){echo 'block';} else {echo 'none';}?>">
                            <div class="form-group">
                               <input type="date" name="date2" class="form-control" value="<?= $this->session->userdata('date2');?>">        
                            </div>
                      </div> 
                      <div class="border-end" style="width:1%; height: auto"></div>
                      <div class="col-lg-2" id="apply">
                              <div class="form-group">
                              <input type="submit" name="submit" value="Apply" class="btn btn-success btn-green-gradient w-100">        
                              </div>                  
                      </div>
                    </div> 
                   <?= form_close();?>
              </div>
          </div> 
          <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
          <div class="col-lg-12 mt-3">
            <div class="card">
            <div class="card-body">
                <div class="table-responsive border rounded">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>AWB No.</th>
                        <th>ORDER ID </th>
                        <th>MANIFESTED DATE</th>
                        <th>LAST SCAN LOCATION	</th>
                        <th>PAYMENT MODE</th>
                        <th>STATUS</th>   
                        <th>ACTION</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php  $i=$count; foreach ($view as $key){$i++; ?>
                    <tr>
                       <td width="3%"><?=$i;?></td>
                       <td><?= $key['lrnum'];?></td>
                       <td><?= $key['order_id'];?></td>
                       <td><?= date('d M, Y',strtotime($key['date']));?></td>
                       <td><?= $key['location'];?></td>
                       <td><?= $key['mode'];?></td>
                       <td><span class="status rounded-pill <?= $key['status'];?>"><?= $key['status'];?></span></td>
                       <td> <a href="<?= base_url("{$key['page']}/track/{$key['id']}");?>" class="btn btn-primary btn-dispute rounded-pill"><i class="fa fa-map-marker"></i> Track</a> </td> </tr> 
                     <?php }?>
                    </tbody>
                  </table> 
                    <p class="pagination"><?php echo $links; ?></p>
                </div>
            </div>
            </div>
          </div>
        </div>
    </div> 