<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">B2C Pickup Request</h3>
 	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
              <?= form_open('admin/orderb2c/pickup');?> 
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
                      <input type="text" class="form-control" id="pick" name="pick" value="<?= $this->session->userdata('pick');?>" placeholder="Search by Request Id">
                  </p>
                </div> 
                     <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option>Select Date</option>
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
              <?= form_open('admin/order/report_pickup',['target'=>'_blank'])?>
                     <input type="hidden" name="condition" value="<?= $condition;?>">
                     <button class="btn btn-default pull-right" style="margin-bottom: 12px" type="submit"><i class="fa fa-download"></i> All Data</button>
                  <?= form_close();?>
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
              <div class="clearfix"></div>
              <table class="table table-responsive" style="margin-top: 40px" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Member Details</th> 
                          <th>Request Date</th> 
                          <th>Request ID</th> 
                          <th>Pickup Point </th>
                          <th>Pickup Date & Time</th> 
                          <th>Package</th> 
                          <th>Center</th>  
                          <th>panel</th>  
                       </tr>
                  </thead>
                  <tbody>
          <?php 
               if(empty($count)){ $count =0;} else {$count=$count;}   foreach ($code as $data):   $count++;?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $detail($data->login_id); ?></td>
                          <td><?= date('d M, Y', strtotime($data->date));?></td>
                          <td><?= $data->pickup_id;?></td>
                          <td width="20%"><b><?= $data->pickup_location;?></b><br> <?= $point($data->pickup_point);?></td>
                          <td><?= date('d M, Y', strtotime($data->pickup_date));?> <br> <?= $data->pickup_time;?></td>
                          <td><?= $data->package_count;?></td>
                          <td><?= $data->incoming_center_name;?></td>
                          <td><?= $panel($data->panel);?></td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
        
         <div class="modal fade none-border" id="show">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="show1"> 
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
 <script>  
$(document).ready(function(){  
      $('#search_pick').on('submit', function(e){  
           e.preventDefault();              
           var pick = $("#pick").val();
      if(pick.length===0){
          document.getElementById("error").innerHTML= "Empty Request Id!";         
          return false;
      }
      else{
          document.getElementById("error").innerHTML= "";
          document.getElementById("search_pick").submit();              
              }  
      });  
 });  
 </script>   
 