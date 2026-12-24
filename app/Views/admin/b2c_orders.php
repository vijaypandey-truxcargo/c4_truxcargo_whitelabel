 
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">All B2C Order</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
          <?= form_open('admin/orderb2c/');?>
              <div class="col-lg-3">
                   <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if($this->session->userdata('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>   
                  </p>
                </div>               
              <div class="col-lg-3"> 
                 <p class="input-group">
                      <input type="text" class="form-control" id="lrn" name="lrn" value="<?= $this->session->userdata('lrn');?>" placeholder="Search by AWB NO.">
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
                      <select class="form-control" name="status">
                          <option value="All" <?php if($this->session->userdata('status')=='All'){echo 'selected="selected"';}?>>All Status</option>
                          <option value="Manifested" <?php if($this->session->userdata('status')=='Manifested'){echo 'selected="selected"';}?>>Manifested</option>
                          <option value="In Transit" <?php if($this->session->userdata('status')=='In Transit'){echo 'selected="selected"';}?>>In Transit</option>
                           <option value="Pending" <?php if($this->session->userdata('status')=='Pending'){echo 'selected="selected"';}?>>Pending</option>
                          <option value="Dispatched" <?php if($this->session->userdata('status')=='Dispatched'){echo 'selected="selected"';}?>>Out For Delivery</option>
                           <option value="Delivered" <?php if($this->session->userdata('status')=='Delivered'){echo 'selected="selected"';}?>>Delivered</option>
                           <option value="RTO" <?php if($this->session->userdata('status')=='RTO'){echo 'selected="selected"';}?>>RTO</option>
                            <option value="LOST" <?php if($this->session->userdata('status')=='LOST'){echo 'selected="selected"';}?>>LOST</option> 
                             <option value="Not Picked" <?php if($this->session->userdata('status')=='Not Picked'){echo 'selected="selected"';}?>>Not Picked</option>
                      </select>                 
                  </p>
                </div>   
               <div class="col-lg-3">
                   <p class="input-group">
                      <select class="form-control" name="panel">
                          <option value="All" <?php if($this->session->userdata('panel')=='All'){echo 'selected="selected"';}?>>All Panel</option>
                         <?php foreach ($panel as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if($this->session->userdata('panel')==$key->id){echo 'selected="selected"';}?>><?php echo $key->partner;?> </option>
                         <?php }?>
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
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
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
                     
                <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example">
                  <thead>
                      <tr>
                           <th> USERID</th>    
                          <th>AWB No. </th>
                           <th>MANIFESTED DATE</th>                          
                          <th>ORIGIN</th>
                          <th>DESTINATION</th>
                          <th>MODE</th>
                          <th>COD AMT</th>
                          <th>PROFIT AMT</th>
                          <th>STATUS</th>  
                      </tr>
                  </thead>
                  <tbody>
               <?php  
              foreach ($arr as $key){ ?>
                <tr>
                     <td><?= $user($key->login_id);?></td>
                    <td><?php echo $key->waybill; if($key->img_link=='Maruti'){ echo '<br>cAWB: '.$key->tracking_id; } ?></td>
                     <td><?= date('d M, Y',strtotime($key->date));?></td>
                    <td><?= $warehouse($key->pickup);?></td>
                    <td><?= $key->city;?>, <?= $key->state;?></td>
                    <td><?php if($key->ftopay=='Yes'){echo 'Franchise-ToPay';}else if($key->topay=='Yes'){echo 'To-Pay';} else{echo $key->payment_mode;}?></td>
                    <td><?= $key->cod_amount;?></td> 
                    <td><?= $key->profit;?></td> 
                    <td><span class="status <?= $key->status;?>"><?= $key->status;?></span></td>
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
  