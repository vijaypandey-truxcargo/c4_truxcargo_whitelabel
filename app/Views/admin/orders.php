<style>
    .mis-customer-code { white-space: nowrap; }
    .mis-customer-name {
        display: inline-block;
        max-width: 110px;
        overflow: hidden;
        text-overflow: ellipsis;
        vertical-align: bottom;
        white-space: nowrap;
        cursor: pointer;
        color: #1769aa;
        border-bottom: 1px dotted currentColor;
    }
    .mis-customer-name.expanded {
        white-space: normal;
        overflow-wrap: anywhere;
        vertical-align: top;
    }
    .mis-customer-name:hover { color: #0b4778; }
</style>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">All B2B Order</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
           <?= form_open('admin/order/');?>
              <div class="col-lg-3">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $customer){ ?>
                          <option value="<?= (int) $customer->id; ?>" <?= $this->session->userdata('login_id') == $customer->id ? 'selected' : ''; ?>><?= html_escape($customer->code . ' - ' . $customer->first); ?></option>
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
                      <select class="form-control" name="payment" >
                          <option value="All" <?php if($this->session->userdata('payment')=='All'){echo 'selected="selected"';}?>>All Payments </option>
                          <option value="CoD" <?php if($this->session->userdata('payment')=='CoD'){echo 'selected="selected"';}?>>COD</option>
                          <option value="Prepaid" <?php if($this->session->userdata('payment')=='Prepaid'){echo 'selected="selected"';}?>>Prepaid</option>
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
                         <?php foreach($partner as $partner){?>
                          <option value="<?= $partner->title;?>" <?php if($this->session->userdata('panel')==$partner->title){echo 'selected="selected"';}?>><?= $partner->title;?></option>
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
                      <a href="<?= base_url('admin/order/index/all'); ?>" class="btn btn-default" style="margin-left: 8px;">Reset</a>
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
                  <div style="width:95% ;overflow-x: scroll">       
                <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example2">
                  <thead>
                      <tr>
                          <th><input type="checkbox" name="select-all" id="select-all" /></th>
                      <th>Customer Code</th>
                <th>BOOKING BY</th>
                <th>LR No.</th>
                <th>ORDER ID </th>
                <th>AWB No. </th>
                <th>MANIFESTED DATE</th>
                <th>MANIFESTED AT</th>
                <th>ORIGIN</th>
                <th>Payment Mode</th>
                <th>COD Amount</th>
                <th>Profit Amount</th>
                <th>Panel</th>
                 <th>STATUS</th>   
                        </tr>
                  </thead>
                  <tbody>
          <?php 
               if(empty($count)){ $count =0;} else {$count=$count;}   foreach ($arr as $key){$count++; 
                ?>
                <tr>
                    <td><input type="checkbox" name="lr_no" class="mani" id="lr_no" value="<?= $key['id'];?>"></td>
                    <td><?= $user($key['login_id']);?></td>
                    <td><?= html_escape($key['booking_by']);?></td>
                    <td><a href="<?= html_escape(base_url('admin/dashboard/summary') . '?lrn=' . rawurlencode((string)$key['lrnum'])); ?>" target="_blank" rel="noopener noreferrer" title="View LR summary"><?= html_escape($key['lrnum']); ?></a></td>
                    <td><?= $key['order_id'];?></td>
                     <td><?= substr($key['waybill'],0,15);?></td>
                    <td><?= date('d M, Y',strtotime($key['date']));?></td>
                    <td><?= $key['manifested'];?></td>
                     <td><?= $key['origin'];?></td>
                    <td><?= $key['d_mode'];?></td>
                    <td><?= $key['cod'];?></td>
                     <td><?= $key['profit'];?></td>
                    <td><?= $key['service_name'];?></td>
                    <td><span class="status <?= $key['status'];?>"><?= $key['status'];?></span></td>
                </tr>  
               <?php }?>
                  </tbody>
              </table>
              </div>
               <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
        <div class="loader" id="loader"><img src="<?= base_url('assets/images/loading.gif');?>"></div>
       <div class="content-area-footer" id="footer">
            <div class="row">
                <div   class="col-lg-6 text-left">
                    <label  class="checked">
                        <i class="fa fa-minus-square-o red" style="font-size: 18px" onClick="minus(this)"></i>
                    </label>
                    <span class="red" id="al"> &nbsp; All LR Selected </span>
                </div>
                <div class="col-lg-6">
                   
                    <button class="btn btn-danger" onclick="report()"> <i class="fa fa-download"></i> Download Report</button>                       
                </div> 
            </div>
       </div>  
       <div id="report_order" style="display: none"></div>
  <script>
document.addEventListener('click', function(event) {
    var customerName = event.target.closest('.mis-customer-name');
    if (customerName) {
        customerName.classList.toggle('expanded');
    }
});

document.addEventListener('keydown', function(event) {
    var customerName = event.target.closest('.mis-customer-name');
    if (customerName && (event.key === 'Enter' || event.key === ' ')) {
        event.preventDefault();
        customerName.classList.toggle('expanded');
    }
});

 function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
 <script>
      $('#select-all').click(function(event) {   
        if(this.checked) {
            $('.mani').each(function() { this.checked = true;   $('#footer').css('display', 'block'); });
        }
        else {
            $('.mani').each(function() {this.checked = false; $('#footer').css('display', 'none');  });
        }
       });
       
       $('.mani').click(function(event) { 
           var fav = [];
           $.each($("input[name='lr_no']:checked"), function(){  
            fav.push($(this).val());});
           if(fav.length>0){$('#footer').css('display', 'block'); document.getElementById("al").innerHTML = fav.length+" LR Selected"; }
           else {$('#footer').css('display', 'none');}
       });
       
       function minus(source) {
           checkboxes = document.getElementsByName('lr_no');
           boxes = document.getElementsByName('select-all');
           for(var i=0, n=checkboxes.length;i<n;i++) { checkboxes[i].checked = false;}
           boxes[0].checked =false;
           $('#footer').css('display', 'none');
       }
       
       function report(){
           var fav = [];
           $.each($("input[name='lr_no']:checked"), function(){  fav.push($(this).val());});
           $.ajax({  
                     url:"<?php echo base_url() ?>index.php/admin/order/report",   
                     method:"POST",  
                     data:{[csrfName]: csrfHash,id:fav}, 
                     beforeSend: function() {
                        $('#loader').css('display', 'block');
                      },
                     success:function(data){  
                          $('#loader').css('display', 'none');
                           $('#report_order').html(data);  
                      }  
                });   
      }
  </script>
   
 
