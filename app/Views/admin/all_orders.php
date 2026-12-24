<style> #example_paginate {   display:block !important;     margin: 20px 0;}
.paginate_button{padding: 7px 14px;
    background: #00c887;
    color: #fff;
    margin: 1px; cursor: pointer;
    font-size: 12px;} 
.current{    background: #3f51b5;}
.dt-buttons{display: none}
</style>
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<script type="text/javascript">
      function ExportExcel(type, fn, dl) {
         var elt = document.getElementById('exportable_table');
         var wb = XLSX.utils.table_to_book(elt, {sheet:"Sheet JS"});
         return dl ?
            XLSX.write(wb, {bookType:type, bookSST:true, type: 'base64'}) :
            XLSX.writeFile(wb, fn || ('All-orders.' + (type || 'xlsx')));
      }
      function exportTableToExcel(tableID, filename = ''){
    var downloadLink;
    var dataType = 'application/vnd.ms-excel';
    var tableSelect = document.getElementById(tableID);
    var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');
    // Specify file name
    filename = filename?filename+'.xls':'excel_data.xls';    
    // Create download link element
    downloadLink = document.createElement("a");    
    document.body.appendChild(downloadLink);    
    if(navigator.msSaveOrOpenBlob){
        var blob = new Blob(['\ufeff', tableHTML], {
            type: dataType
        });
        navigator.msSaveOrOpenBlob( blob, filename);
    }else{        // Create a link to the file
        downloadLink.href = 'data:' + dataType + ', ' + tableHTML;    
        // Setting the file name
        downloadLink.download = filename;        
        //triggering the function
        downloadLink.click();    }
}
   </script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">All Order</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
              <div class="col-lg-3">
                   <form method='post' action="<?= base_url() ?>admin/order/">
                  <p class="input-group">
                      <select class="form-control" name="login_id" onchange="this.form.submit()">
                          <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($data['key'] as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if($this->session->userdata('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->email.')'.' (ID- '.sprintf('%06d',$key->id).')';?> </option>
                         <?php }?>
                      </select>    
                      
                  </p>
                   </form>
               </div> 
              
              <div class="col-lg-3"> 
                   <form method='post' action="<?= base_url() ?>admin/order/" id="search_awb">
                  <p class="input-group">
                      <input type="text" class="form-control" id="awb" name="awb" value="<?= $this->session->userdata('awb');?>" placeholder="Search by Order id or AWB No.">
                     <span class="input-group-btn">
                         <button type="submit" class="addon">
                           <em class="fa fa-search"></em>
                        </button>
                     </span>
                  </p>
                   </form>
               </div> 
              <div class="col-lg-4">
                    <form method='post' action="<?= base_url() ?>admin/order/" id="search_customer">
                  <p class="input-group">
                      <input type="text" class="form-control" id="customer" name="customer" value="<?= $this->session->userdata('customer');?>"  placeholder="Search by Customer Phone no and Email">
                     <span class="input-group-btn">
                         <button type="submit" class="addon">
                           <em class="fa fa-search"></em>
                        </button>
                     </span>
                  </p>
                    </form>
               </div>
               <div class="col-lg-2">
                   <form method='post' action="<?= base_url() ?>admin/order/">
                  <p class="input-group">
                      <select class="form-control" name="payment" onchange="this.form.submit()">
                          <option value="All" <?php if($this->session->userdata('payment')=='All'){echo 'selected="selected"';}?>>All Payments </option>
                          <option value="COD" <?php if($this->session->userdata('payment')=='COD'){echo 'selected="selected"';}?>>COD</option>
                          <option value="Prepaid" <?php if($this->session->userdata('payment')=='Prepaid'){echo 'selected="selected"';}?>>Prepaid</option>
                      </select>                     
                  </p>
                   </form>
               </div> 
               <div class="col-lg-3">
                   <form method='post' action="<?= base_url() ?>admin/order/orders/">
                  <p class="input-group">
                      <select class="form-control" name="status" onchange="this.form.submit()">
                          <option value="All" <?php if($this->session->userdata('status')=='All'){echo 'selected="selected"';}?>>All Status</option>
                          <option value="Manifested" <?php if($this->session->userdata('status')=='Manifested'){echo 'selected="selected"';}?>>Manifested</option>
                          <option value="In Transit" <?php if($this->session->userdata('status')=='In Transit'){echo 'selected="selected"';}?>>In Transit</option>
                          <option value="Dispatched" <?php if($this->session->userdata('status')=='Dispatched'){echo 'selected="selected"';}?>>Out For Delivery</option>
                          <option value="Delivered" <?php if($this->session->userdata('status')=='Delivered'){echo 'selected="selected"';}?>>Delivered</option>
                          <option value="RTO" <?php if($this->session->userdata('status')=='RTO'){echo 'selected="selected"';}?>>Returned</option>
                          <option value="Not Picked" <?php if($this->session->userdata('status')=='Not Picked'){echo 'selected="selected"';}?>>Not Picked</option>
                      </select>                     
                  </p>
                   </form>
               </div>   
               
              <form method='post' action="<?= base_url() ?>admin/order/" class="row" style="width: 100%; margin: 0">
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
                          
                  <div class="col-lg-3" id="apply" style="display:none">
                  <p class="input-group">
                      <input type="submit" name="submit" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
                     </form>
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
                <div style="overflow-x: scroll;  width: 100%;">
                    
       <button onclick="exportTableToExcel('exportable_table', 'all-orders')" class="btn btn-primary"><i class="fa fa-download"></i> Export</button>
       
              <table class="table table-bordered table-responsive" style="margin-top: 40px; width: 130%; max-width: 130%" id="example" >
                  <thead>
                      <tr>
                          <th>S.NO</th>
                      <th> CREATED BY</th>    
                <th>ORDER DATE</th>
                <th>ORDER ID </th>
                <th>PRODUCT DETAILS</th>
                <th>PAYMENT	</th>
                <th>CUSTOMER DETAILS</th>
                <th>DIMENSION & WEIGHT </th>
                <th>SHIPPING DETAILS</th>
                <th>STATUS</th>   
                       </tr>
                  </thead>
                  <tbody>
          <?php 
               if(empty($data['count'])){ $count =0;} else {$count=$data['count'];}   foreach ($arr['data'] as $key){$count++; ?>
                <tr>
                    <td><?= $count;?></td>
                     <td><div style="width: 130px">
                            <div class="tooltip1"><?php if(strlen($key['created_by'])>15){ echo substr($key['created_by'],0,15).'...';} else{echo $key['created_by'];}?>  <span class="tooltiptext1"><?= $key['created_by'];?></span></div><br>
                            <div class="tooltip1"><?php if(strlen($key['cr_email'])>15){ echo substr($key['cr_email'],0,15).'...';} else{echo $key['cr_email'];}?>  <span class="tooltiptext1"><?= $key['cr_email'];?></span></div><br>
                            <div class="tooltip1"><?php if(strlen($key['cr_phone'])>15){ echo substr($key['cr_phone'],0,15).'...';} else{echo $key['cr_phone'];}?>  <span class="tooltiptext1"><?= $key['cr_phone'];?></span></div><br>
                            <b>ID- </b> <?= sprintf('%06d',$key['cr_id']);?>
                        </div>
                    </td>
                    <td width="8%"><?= date('d M Y, h:i A',strtotime($key['order_date']));?></td>
                    <td width="10%"><a href="#"><?= $key['order_no'];?></a></td>
                    <td> <div class="tooltip1">Name : <?php if(strlen($key['package'])>10){ echo substr($key['package'],0,10).'...';} else{echo $key['package'];}?>  <span class="tooltiptext"><?= $key['package'];?></span></div>
                           <br> Qty : <?= $key['qty'];?></td>
                    <td width="9%"> <?= $key['payment'];?> <br><span class="pay"><?= $key['payment_mode'];?></span> 
                        <?php if($key['payment_mode']=='COD'){?>
                         COD AMT - <?php echo $key['cod']; }?></td>
                    <td><div style="width: 110px">
                            <div class="tooltip1"><?php if(strlen($key['name'])>15){ echo substr($key['name'],0,15).'...';} else{echo $key['name'];}?>  <span class="tooltiptext"><?= $key['name'];?></span></div><br>
                            <div class="tooltip1"><?php if(strlen($key['email'])>15){ echo substr($key['email'],0,15).'...';} else{echo $key['email'];}?>  <span class="tooltiptext"><?= $key['email'];?></span></div><br>
                            <div class="tooltip1"><?php if(strlen($key['city'])>15){ echo substr($key['city'],0,15).'...';} else{echo $key['city'];}?>  <span class="tooltiptext"><?= $key['city'];?></span></div><br>
                            <?= $key['phone'];?>
                        </div>
                    </td>
                   <td  width="15%"> 
                            <?= $key['diemension'];?> <br> Volumetric: : <b><?= $key['weight'];?> Kg</b><br>
                            Entered : <b><?= $key['weight1'];?> Kg</b></td>
                   <td>Courier : <?= $key['courier'];?> <br> AWB : <?= $key['waybill'];?> <br> Pickup : <?= $key['pickup'];?></td>
                   <td width="10%"><span class="status <?= $key['status'];?> "> <?= $key['status'];?> </span></td>
                </tr>  
               <?php }?>
                  </tbody>
              </table>
                </div>
               
          </div>
        </div>
        <table id="exportable_table" class="table table-striped table-bordered" style="display:none">
            <thead>
               <tr><th>S.NO</th>
                   <th>CREATED BY</th>
                   <th>COMPANY EMAIL </th>
                   <th>COMPANY PHONE </th>
                   <th>COMPANY ID </th>
                   <th><b>ORDER DATE</b></th>
                <th>ORDER ID </th>
                <th>PRODUCT NAME</th>
                <th>PRODUCT QTY</th>
                <th>PAYMENT	</th>
                 <th>PAYMENT MODE	</th>
                 <th>COD AMOUNT</th>
                <th>CUSTOMER NAME</th>
                <th>CUSTOMER EMAIL</th>
                <th>CUSTOMER PHONE</th>
                <th>CUSTOMER CITY</th>
                <th>DIMENSION </th> 
                <th>VOLUMETRIC WEIGHT </th> 
                <th>ENTERED WEIGHT </th> 
                <th>SHIPPING PARTNER</th>
                <th>WAYBILL NO.</th>
                <th>PICKUP POINT</th>
                <th>STATUS</th>                
              </tr>
             </thead>
             <tbody>
                 <?php  $i=0;  foreach ($arr['data'] as $key){$i++; ?>
                <tr>
                    <td> <?=$i;?></td>
                    <td> <?= $key['created_by'];?> </td>
                    <td> <?= $key['cr_email'];?> </td>
                    <td> <?= $key['cr_phone'];?> </td>
                    <td> <?= sprintf('%06d',$key['cr_id']);?> </td>
                    <td> <?= date('d M Y, h:i A',strtotime($key['order_date']));?></td>
                    <td><a href="<?= base_url("order/track/{$key['id']}");?>"><?= $key['order_no'];?></a></td>
                    <td> <?= $key['package'];?> </td>
                    <td> <?= $key['qty'];?></td>
                    <td> <?= $key['payment'];?> </td>
                    <td> <?= $key['payment_mode'];?></td>
                    <td> <?= $key['cod'];?></td>
                    <td> <?= $key['name'];?> </td>
                    <td>  <?= $key['email'];?> </td>
                    <td> <?= $key['phone'];?></td>
                    <td> <?= $key['city'];?></td>
                    <td> <?= $key['diemension'];?> </td> 
                    <td> <?= $key['weight'];?> kg</td> 
                    <td> <?= $key['weight1'];?> kg</td>
                    <td> <?= $key['courier'];?> </td> 
                    <td> <?= $key['waybill'];?> </td> 
                    <td> <?= $key['pickup'];?></td>
                    <td> <?= $key['status'];?></td>
                </tr> 
                 <?php }?>
             </tbody>
        </table>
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
      $('#search_awb').on('submit', function(e){  
           e.preventDefault();              
           var awb = $("#awb").val();
      if(awb.length==0){
          document.getElementById("error").innerHTML= "Empty Order Id or AWB No!";         
          return false;
      }
      else{
          document.getElementById("error").innerHTML= "";
          document.getElementById("search_awb").submit();              
              }  
      });  
 });  
 </script>   
<script>  
$(document).ready(function(){  
      $('#search_customer').on('submit', function(e){  
           e.preventDefault();              
           var customer = $("#customer").val();
      if(customer.length==0){
          document.getElementById("error").innerHTML= "Empty customer phone or email id!";         
          return false;
      }
      else{
          document.getElementById("error").innerHTML= "";
          document.getElementById("search_customer").submit();              
              }  
      });  
 });  
 </script>