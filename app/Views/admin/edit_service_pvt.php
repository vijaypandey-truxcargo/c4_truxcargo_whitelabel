 <style>#partner{ display: none} .card h4{color: #0076cb} .sflow .row{ width: 160%}  .sflow .row p{ min-height: 22px; font-size: 13px;}.sflow .row .col-lg-2{ width:14%;}  .sflow .row .col-lg-1{ width:8%;} </style>
<div id="page-wrapper">
   <div class="col-md-12 graphs">
      <div class="xs">
        <h3 class="pull-left">Edit Invoice  <?= $invoice->title.$invoice->invoice_no;?></h3>  
          <?= anchor('admin/invoice/b2b','Back',['class'=>'btn btn-success pull-right']);?>
        <div class="clearfix"></div>
        
  	<div class="well1 white mt-3">
          <div class="col-lg-12">
           <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?> 
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
           <?php endif;?> 
        </div> 

  <?= form_open("",['name'=>'billform','id'=>'bill_form']);?> 
   <div class="content">
    <div class="animated fadeIn"> 
       <div class="row">
           <div class="invoice"> 
               <div id="invoice" class="invoice-body">
                   <div class="col-lg-5">
                       <div class="invoice-logo">
                           <img src="<?= base_url('uploads/profile/logo.png');?>" style="max-width: 54%;">
                      </div>
                   </div>
                   <div class="col-lg-7">
                       <div class="invoice-header-info">
                           <h3>TAX INVOICE</h3> 
                       </div>
                   </div>
                   <div class="clearfix"></div>
                   <div class="col-lg-6">
                        <p class="mt-1"><b><?= $this->wconfig->company;?></b><br>
                              <?php if($this->wconfig->cin){ echo 'CIN : '.$this->wconfig->cin.'<br>'; }?>
                              <?php if($this->wconfig->pan){ echo 'PAN : '.$this->wconfig->pan.'<br>'; }?>
                              <?php if($this->wconfig->gst){ echo 'GST : '.$this->wconfig->gst.'<br>'; }?>
                              <?php if($this->wconfig->tan){ echo 'TAN : '.$this->wconfig->tan.'<br>'; }?>
                          ORIGINAL FOR RECIPIENT</p>
                   </div> 
                   <div class="col-lg-6">
                        <p class="mt-1 text-right"><b> Address:</b><br>
                         <?= $this->wconfig->address;?>  <br>
                              +91 <?= $this->wconfig->phone;?> </p>
                   </div> 
                   <div class="clearfix"></div>
                   <hr>
                   <div class="col-lg-5">
                       <p><b>Bill To,</b></p>
                       <div class="form-group">
                           <select name="login_id" id="login" class="form-control" tabindex="1">
                              <option value="" label="Customer"> Select Customer</option>
                              <?php foreach($customer as $customer):?>
                              <option value="<?= $customer->id;?>" <?php if($invoice->login_id==$customer->id){ echo 'selected="selected"';}?>><?= $customer->username;?> (<?= $customer->first.' '.$customer->last;?>)</option>
                              <?php endforeach;?>                                
                          </select>
                          <span id="cerror" class="red"></span>
                          <?php      
                        if(!empty($invoice->address1)){
                          $company = $invoice->company;
                           $address1 = $invoice->address1;
                          $state = $invoice->state;
                          $gstno = $invoice->gst;
                        }                        
                        else { 
                          $company = $login->company;
                           $address1 = $login->address.', '.$login->state.'- '.$login->pincode;
                          $state = $login->state;
                          $gstno = $login->gst;   
                        }?>
                          <p style="font-weight: 500" class="mt-1"><input type="text" placeholder="Company Name" name="company" class="form-control" value="<?= $company;?>"></p>
                               <p class="mt-1"><input type="text" placeholder="Address" name="address1" class="form-control" value="<?= $address1;?>"> </p>
                              <p class="mt-1"><input type="text" placeholder="State" name="state" class="form-control" value="<?= $state;?>"></p>
                              <p class="mt-1"><input type="text" placeholder="GST NO" name="gstno" class="form-control" value="<?= $gstno;?>"></p>
                          </div>
                   </div>
                   <div class="col-lg-7 text-right">
                       <div class="row"></div>
                       <div class="col-lg-7"><b>Invoice Number :</b> </div>  <div class="col-lg-5"><input type="text" id="invoice_id" name="invoice_no" value="<?= $invoice->invoice_no;?>" class="form-control mb-1" required="required"></div>
                       <div class="col-lg-7"><b>Invoice Date : </b> </div>  <div class="col-lg-5"> <input type="date" id="end_date" value="<?= $invoice->end_date;?>" name="end_date" class="form-control mb-1" required="required"></div>
                        <div class="col-lg-7"><b>Payment Due : </b> </div>  <div class="col-lg-5"> <input type="date" id="due_date" name="due_date" value="<?= $invoice->due_date;?>" class="form-control" required="required"></div>
                  </div> 
                  <div class="clearfix"></div>
                  <hr>
                  <div class="col-lg-12 mt-1">
                    <table class="table table-responsive mt-1">
                       <thead>
                         <tr>
                            <th>Services</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Amount</th>
                            <th></th>
                         </tr>
                      </thead>
                      <tbody id="item">
                          <?php $qty = explode(',', $invoice->qty);
                               $price = explode(',', $invoice->price);
                               $service = explode(',', $invoice->service);
                               $sum =0;
                               for($i=0;$i<sizeof($service);$i++){ $sum = $sum + $price[$i]*$qty[$i];?>
                          <tr id="row0">
                            <td width="50%"><input  name="service[]" id="service<?= $i;?>" type="text" value="<?= $service[$i];?>" placeholder="Services" class="form-control"><span id="serror" class="red"></span></td>
                            <td width="15%"><input  name="price[]" id="price<?= $i;?>" type="text" value="<?= $price[$i];?>" placeholder="Price" class="form-control" onKeyUp="calc(this);"><span id="perror" class="red"></span></td>
                            <td width="15%"><input  name="qty[]" id="qty<?= $i;?>" type="text" value="<?= $qty[$i];?>" placeholder="Quantity" class="form-control" onKeyUp="calc(this);"><span id="qerror" class="red"></span></td>
                            <td width="17%"><input  name="amount[]" id="amount<?= $i;?>" type="text" value="<?= $price[$i]*$qty[$i];?>" placeholder="Amount" class="form-control sum" onKeyUp="calc(this);"></td>
                            <td></td>
                          </tr>
                               <?php } $gst = $sum*$login->gstpercentage/100; $total= $sum + $gst;?>
                 <script>
                     $(document).ready(function(){
                         var i= <?= $i;?>;
                         $('#add2').click(function(){
                             i++;
                             $('#item').append('<tr id="row'+i+'"><td><input name="service[]" type="text" placeholder="Services" class="form-control" id="service'+i+'" required="required"><span id="serror'+i+'" class="red"></span> </td><td><input  name="price[]" id="price'+i+'" onKeyUp="calc(this);" type="text" placeholder="Price" class=" form-control" required="required"></td><td><input  name="qty[]" id="qty'+i+'" onKeyUp="calc(this);" type="text" placeholder="Quantity" class="form-control" required="required"></td><td><input  name="amount[]" id="amount'+i+'"  onKeyUp="calc(this);" type="text" placeholder="Amount" class="sum form-control" required="required"></td><td><button class="btn btn-default btn_remove2" style="padding:7px" id="'+i+'" ><i class="fa fa-minus"></i></button></td></tr>');
	                 });
                         $(document).on('click', '.btn_remove2', function(){
                             var button_id = $(this).attr("id"); 
                             $('#row'+button_id+'').remove();
                             var sum = 0;
                             $(".sum").each(function(){ sum += +$(this).val(); });
                             document.getElementById("subtotal").value = sum;
                             var gst = sum*<?= $login->gstpercentage;?>/100;
                             var total = sum + gst;
                             document.getElementById("gst").value = gst;
                             document.getElementById("total").value = total;
	                 });
                     });
                 </script> 
                    </tbody>
                    </table>
                      <?php  $due= (strtotime(date('Y-m-d')) - strtotime($invoice->due_date))/60/60/24;
                      if($due<90){?>
                      <div class="text-center mt-2">
                          <button  id="add2" type="button" class=" btn btn-danger btn-sm">+ Add More</button> 
                      </div> 
                      <?php }?>
                  </div>
                  
                  <div class="col-lg-5"></div>
                  <div class="col-lg-7 text-right">
                       <div class="row"></div>
                       <div class="col-lg-7"><b>Subtotal:</b> </div>  <div class="col-lg-5"><input type="text" id="subtotal" name="subtotal" value="<?= $sum;?>" class="form-control mb-1"></div>
                       <div class="col-lg-7"><b>GST (<?= $login->gstpercentage;?>%) : </b> </div>  <div class="col-lg-5"> <input type="text" id="gst" name="gst" value="<?= round($gst,2);?>" class="form-control mb-1"></div>
                        <div class="col-lg-7"><b>Total : </b> </div>  <div class="col-lg-5"> <input type="text" id="total" name="total" value="<?= round($total);?>" class="form-control"></div>
                  </div> 
                  <div class="clearfix"></div>
                  <div class="col-lg-12 mt-1">
                          <p><b>Terms :</b></p>
                          <p>Please make all cheques/DD payable to TRUXCARGO PRIVATE LIMITED<br>
                              Remittance to be made to the following accounts<br>
                              A/C Holder Name: TRUXCARGO PRIVATE LIMITED<br>
                              A/C Number: 50200064974239<br>
                              IFSC Code: HDFC0001562</p>                            
                       </div>  
                      <div class="col-lg-12">
                          <p class="fcopy">This is computer generated invoice and does not require any stamp or signature</p>
                       </div>
               </div>
           </div>
           <?php if($due<90){?>
           <div class="col-lg-12" style="margin-top:20px">	
             <input type="submit" class="btn btn-primary pull-right"   name="btn-generate"   value="Update Invoice">
           </div>
          <?php }?>
       </div>
    </div>
    </div>
  </div>
<?= form_close();?>
<div class="clearfix"></div> 

    <div class="loader" id="loader"><img src="<?= base_url('assets/images/loading.gif');?>"></div>
         <!-- Modal - Success -->
    <div class="modal fade none-border" id="success"style="background: rgb(0 0 0 / 51%);">
        <div class="modal-dialog modal-sm" id="success-body"></div>
    </div>
   
     <script type="text/javascript">
        function calc(id) {
            var invalidChars = /[^0-9.]/gi;
            if(invalidChars.test(id.value)) { id.value = id.value.replace(invalidChars,"");  }
            var row = id.parentNode.parentNode;
            var price = row.cells[1].getElementsByTagName('input')[0].value;
            var qty = row.cells[2].getElementsByTagName('input')[0].value;
            if(qty===''){ qty=1; row.cells[2].getElementsByTagName('input')[0].value=qty;}
            
            res= parseFloat(qty)* parseFloat(price); 
            row.cells[3].getElementsByTagName('input')[0].value = res.toFixed(2);
            
            var sum=0;
            $(".sum").each(function(){ sum += +$(this).val(); });
            
            var gst = sum*<?= $login->gstpercentage;?>/100;
            var total = parseFloat(sum) +  parseFloat(gst);
            $("#subtotal").val(sum.toFixed(2));
            $("#gst").val(gst.toFixed(2));
            $("#total").val(total.toFixed(2));
          }
      </script>
      
     <script> 
         $(document).ready(function(){  
             $('#bill_form').on('submit', function(e){  
                 e.preventDefault(); 
                 var s=s1=s2=s3=s4=s5=s6=s7=s8=s9=s10=s11=s12=s13=s14=s15=s16=s17=0;
                 if(document.getElementById("login").value === "" ){ s=0; document.getElementById("cerror").innerHTML= "Please Select Customer!";} 
                 else { s=1; document.getElementById("cerror").innerHTML= " ";}
          
                 if(document.getElementById("service0").value === "" ) { s1=0; document.getElementById("serror").innerHTML= "Please Enter Service!";} 
                 else { s1=1; document.getElementById("serror").innerHTML= " ";}
          
                 if(document.getElementById("price0").value === "" ) { s2=0; document.getElementById("perror").innerHTML= "Please Enter Price!";} 
                 else { s2=1; document.getElementById("perror").innerHTML= " ";}
                 
                 if(document.getElementById("qty0").value === "" ) { s3=0; document.getElementById("qerror").innerHTML= "Please Enter Quantity!";} 
                 else { s3=1; document.getElementById("qerror").innerHTML= " ";}
       
               if(s===1 && s1===1 && s2===1 && s3===1) {
                $.ajax({  
                     url:"<?php echo base_url() ?>index.php/admin/invoice/update_service_invoice/<?= $invoice->id;?>",   
                     method:"POST",  
                     data:new FormData(this),  
                     contentType: false,  
                     cache: false,  
                     processData:false,  
                      beforeSend: function() {
                        $('#loader').css('display', 'block');
                      }, 
                     success:function(data){ 
                         $('#loader').css('display', 'none');
                         $('#success').modal('toggle');
                         document.getElementById("success-body").innerHTML= data;
                     }  
                });  
              } 
              }); 
           });  
      </script>    
      
     