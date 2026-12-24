<script>
function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;
     document.body.innerHTML = printContents;
     window.print();
     document.body.innerHTML = originalContents;    
 }
</script>
<div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Bulk Challan</h3>
 		<div class="col-lg-12">
          <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
	 <div class="clearfix"></div>
  	    <div class="well1 white">
                  <a href="<?= base_url('backend/challan.csv');?>" class="pull-right btn btn-warning" download>Download Sample</a>
            <?= form_open_multipart('admin/order/import_challan',['class'=>'form-floating'])?>              
          <fieldset> 
              <div class="col-lg-6">
                  <div class="form-group">
                      <label class="control-label"> Customer</label>
                      <select name="login_id" id="login_id" class="form-control" required="required">
                          <option value=""> Select Any One</option>
                          <?php foreach ($key as $key):?>
                           <option value="<?= $key->id;?>" <?php if(set_value('login_id')==$key->id){ echo 'selected="selected"';}?>><?= $key->first;?> <?= $key->last;?> (<?= $key->username;?>)</option>
                          <?php endforeach; ?>
                      </select>
                  </div>
               </div> 
              <div class="col-lg-6"> 
                  <div class="form-group">
                      <label class="control-label mb-1">Pickup Point <span class="red">*</span></label>
                      <select name="pickup_point" id="pickup_point" class="form-control" required="required">
                          <option value="">Please select</option>
                      </select>
                  </div>
              </div><div class="clearfix"></div>  
               <div class="col-lg-5">
              <div class="form-group">
                  <label class="control-label">CSV File</label>
                  <input type="file" name="file"  class="form-control"/>
              </div>
              </div>
              
               
               <div class="clearfix"></div>
              <div class="col-lg-6">         
                  <div class="form-group">
                   <?= form_submit(['name'=>'submit','value'=>'Submit','class'=>'btn btn-primary'])?>
                  </div>    
             </div>
          </fieldset>
         <?= form_close();?>
                
         <?php if(!empty($order)){   ?> 
                <div class="card">
             <div class="card-body"> 
               <button class="pull-right btn btn-primary" onclick="printDiv('invoice')" ><i class="fa fa-print"></i> Print</button>
                <div id="invoice">
                   <?php  foreach ($order as $order){?>              
               <div class="invoice">
                  <div class="invoice-body" style="min-height: auto; padding: 0">
                      <table class="table table-bordered">
                          <tr><td colspan="6"><h2 class="text-center text-bold">DELIVERY CHALLAN</h2></td></tr>
                          
                           <tr>
                              <td colspan="3" width="50%">Challan No : <?= $order['inv'];?></td>
                              <td colspan="3">Date: <?= date('d-m-Y');?></td>
                          </tr>
                          <tr>
                              <td colspan="3">Consignor :  <?php if(!empty($order['consignor'])){ echo $order['consignor']; } else {echo $user->company;}?></td>
                              <td colspan="3">Consignee: <?= $order['name'];?></td>
                          </tr>
                           <tr>
                              <td colspan="3">Address : <?= $pickup->address;?>, <?= $pickup->city;?>, <?= $pickup->state;?> <?= $pickup->pincode;?></td>
                              <td colspan="3">Address: <?= $order['address'];?>, <?= $order['city'];?>  <?= $order['state'];?> <?= $order['pincode'];?></td>
                          </tr>
                          <tr>
                              <td colspan="3">GST No : <?= $order['sgst']?></td>
                              <td colspan="3">GST No:  <?= $order['cgst'];?> </td>
                          </tr>
                           <tr>
                              <td colspan="3">Contact No : <?= $pickup->phone;?></td>
                              <td colspan="3">Contact No: <?= $order['phone'];?> </td>
                          </tr>
                           
                          <tr><th>Sr. No.</th><th>Description</th><th>Qty</th><th>Rate</th><th>HSN Code</th><th>Amount</th></tr>
                          <tr><td>1.</td><td><?= $order['product'];?></td><td><?= $order['qty'];?></td><td><?= $order['value'];?></td><td><?= $order['hsn'];?></td><td><?= $order['value'];?></td></tr>
                          <tr><td>2.</td><td></td><td></td><td></td><td></td><td></td></tr>
                          <tr><td>3.</td><td></td><td></td><td></td><td></td><td></td></tr>
                          <tr><td>4.</td><td></td><td></td><td></td><td></td><td></td></tr>
                          <tr><td>5.</td><td></td><td></td><td></td><td></td><td></td></tr>
                          <tr><td>6.</td><td></td><td></td><td></td><td></td><td></td></tr>
                          <tr><td></td><td>Total</td><td></td><td></td><td></td><td><?= $order['value'];?></td></tr>
                          <tr><td colspan="6"><h5 class="text-bold">Vehicle No: By Courier</h5></td></tr>
                          <tr><td colspan="6"><p> &nbsp;</p></td></tr>
                          <tr><td colspan="6"><p>This is inform you that, we are sending <?= $order['qty'];?> Parcel it is containing <?= $order['product'];?> items to our center
for shifting purpose. This is containing <?= $order['product'];?> and its weight <?= $order['weight'];?> kg. It doesn’t have any commercial value. It’s for family purpose only.</p></td></tr>
                      
                      </table>
                   </div>    
                  </div>
              
               <?php }?></div>
             </div>
         </div>
         <?php }?>
      </div>
    </div>
   <div class="clearfix"></div>          
   <div class="loader" id="loader"><img src="<?= base_url('assets/images/loading.gif');?>"></div>
    <script>
     $('#login_id').on('change', function () { 
           $.ajax({  
                     url:"<?php echo base_url() ?>index.php/admin/order/user_warehouse",   
                      method:"POST",  
                     data:{[csrfName]: csrfHash,login_id:this.value}, 
                     beforeSend: function() {
                        $('#loader').css('display', 'block');
                      }, 
                     success:function(data){ 
                        $('#loader').css('display', 'none');
                         document.getElementById("pickup_point").innerHTML= data;                         
                     }  
                }); 
     });
     </script>
     