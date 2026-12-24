 <style>#partner{ display: none} .card h4{color: #0076cb}</style>
<div id="page-wrapper">
   <div class="col-md-12 graphs">
      <div class="xs">
        <h3 class="pull-left">New invoice</h3>    
         <?= anchor('admin/invoice/b2b','Back',['class'=>'btn btn-success pull-right']);?>
        <div class="clearfix"></div>
    	    <div class="well1 white mt-3">
 <?= form_open("admin/invoice/add_invoice",['name'=>'billform','id'=>'bill_form']);?> 
   <div class="content">
    <div class="animated fadeIn">
       <div class="row">
           <div class="invoice">
               <div id="invoice" class="invoice-body">
                   <div class="col-lg-5">
                       <div class="invoice-logo">
                           <img src="<?= base_url("uploads/profile/{$this->wconfig->logo}");?>" style="max-width: 54%;"> 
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
                              <?= $this->wconfig->address;?> <br>
                              +91 <?= $this->wconfig->phone;?></p>
                   </div> 
                   <div class="clearfix"></div>
                   <hr>
                   <div class="col-lg-5">
                       <p><b>Bill To,</b></p>
                       <div class="form-group">
                           <select name="login_id" id="login" class="form-control" tabindex="1">
                              <option value="" label="Customer"> Select Customer</option>
                              <?php foreach($customer as $customer):?>
                              <option value="<?= $customer->id;?>"><?= $customer->username;?> (<?= $customer->company;?>)</option>
                              <?php endforeach;?>                                
                          </select>
                          <span id="cerror" class="red"></span>
                          <div id="info"></div>
                       </div>
                   </div>
                   <div class="col-lg-7 text-right">
                       <?php if(date('m')>3){$title = $this->wconfig->inv."/".date('Y')."-".substr((date('Y')+1),2,3)."/";} 
                         else {  $title = $this->wconfig->inv."/".(date('Y')-1)."-".substr((date('Y')),2,3)."/";}
                         if($bill){$bill_no=$bill->invoice_no;}else{$bill_no=0;}?>
                       <div class="row"></div>
                       <div class="col-lg-7"><b>Invoice Number :</b> </div>  <div class="col-lg-5"><input type="text" id="title" name="title" value="<?= $title;?>" class="form-control mb-1" required="required" style="width: 65%; float: left; padding: 6px;"><input type="text" id="invoice_id" name="invoice_no" value="<?= $bill_no+1;?>" class="form-control mb-1" required="required" style="width: 35%;padding: 6px;"></div>
                       <div class="col-lg-7"><b>Invoice Date : </b> </div>  <div class="col-lg-5"> <input type="date" id="end_date" value="<?= date('Y-m-d')?>" name="end_date" class="form-control mb-1" required="required"></div>
                        <div class="col-lg-7"><b>Payment Due : </b> </div>  <div class="col-lg-5"> <input type="date" id="due_date" name="due_date" value="<?= date("Y-m-d", strtotime("+15 days"));?>" class="form-control" required="required"></div>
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
                          <tr id="row0">
                            <td width="50%"><input  name="service[]" id="service0" type="text" placeholder="Services" class="form-control"><span id="serror" class="red"></span></td>
                            <td width="15%"><input  name="price[]" id="price0" type="text" placeholder="Price" class="form-control" onKeyUp="calc(this);"><span id="perror" class="red"></span></td>
                            <td width="15%"><input  name="qty[]" id="qty0" type="text" placeholder="Quantity" class="form-control" onKeyUp="calc(this);"><span id="qerror" class="red"></span></td>
                            <td width="17%"><input  name="amount[]" id="amount0" type="text" placeholder="Amount" class="form-control sum" onKeyUp="calc(this);"></td>
                            <td></td>
                          </tr>
                 <script>
                     $(document).ready(function(){
                         var i=1;
                         $('#add2').click(function(){
                             i++;
                             $('#item').append('<tr id="row'+i+'"><td><input name="service[]" type="text" placeholder="Services" class="form-control" id="service'+i+'" required="required"><span id="serror'+i+'" class="red"></span> </td><td><input  name="price[]" id="price'+i+'" onKeyUp="calc(this);" type="text" placeholder="Price" class=" form-control" required="required"></td><td><input  name="qty[]" id="qty'+i+'" onKeyUp="calc(this);" type="text" placeholder="Quantity" class="form-control" required="required"></td><td><input  name="amount[]" id="amount'+i+'"  onKeyUp="calc(this);" type="text" placeholder="Amount" class="sum form-control" required="required"></td><td><button class="btn btn-default btn_remove2" style="padding:7px" id="'+i+'" ><i class="fa fa-minus"></i></button></td></tr>');
	                 });
                         $(document).on('click', '.btn_remove2', function(){
                             var button_id = $(this).attr("id"); 
                             $('#row'+button_id+'').remove();
                             var sum = 0;
                              var per = $('#gstp').text();
                             $(".sum").each(function(){ sum += +$(this).val(); });
                             document.getElementById("subtotal").value = sum;
                             var gst = sum*per/100;
                             var total = sum + gst;
                             document.getElementById("gst").value = gst;
                             document.getElementById("total").value = total;
	                 });
                     });
                 </script> 
                    </tbody>
                    </table>
                      <div class="text-center mt-2">
                          <button  id="add2" type="button" class=" btn btn-danger btn-sm">+ Add More</button> 
                      </div> 
                  </div>
                  
                  <div class="col-lg-5"></div>
                  <div class="col-lg-7 text-right">
                       <div class="row"></div>
                       <div class="col-lg-7"><b>Subtotal:</b> </div>  <div class="col-lg-5"><input type="text" id="subtotal" name="subtotal" class="form-control mb-1"></div>
                       <div class="col-lg-7"><b>GST (<span id="gstp">18</span>%) : </b> </div>  <div class="col-lg-5"> <input type="text" id="gst" name="gst" class="form-control mb-1"></div>
                        <div class="col-lg-7"><b>Total : </b> </div>  <div class="col-lg-5"> <input type="text" id="total" name="total"  class="form-control"></div>
                  </div> 
                  <div class="clearfix"></div>
                  <div class="col-lg-12 mt-1">
                          <p><b>Terms :</b></p>
                          <p>Please make all cheques/DD payable to <?= $this->wconfig->company;?><br>
                              Remittance to be made to the following accounts<br>
                              A/C Holder Name: <?= $this->wconfig->holder_name;?><br>
                              A/C Number: <?= $this->wconfig->bank;?><br>
                              IFSC Code: <?= $this->wconfig->ifsc;?></p> 
                            
                       </div>  
                       
               </div>
           </div>
           <div class="col-lg-12" style="margin-top:20px">	
             <input type="submit" class="btn btn-primary pull-right"   name="btn-generate"   value="Generate Invoice">
           </div>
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
  <script>
     $('#login').on('change', function () {   
       if (this.value !== ''){ 
           $.ajax({  
                     url:"<?php echo base_url() ?>index.php/admin/invoice/bill_to",   
                     method:"POST",  
                     data:{[csrfName]: csrfHash,id:this.value}, 
                     beforeSend: function() {
                        $('#loader').css('display', 'block');
                      }, 
                     success:function(data){ 
                        $('#loader').css('display', 'none');
                          document.getElementById("info").innerHTML= data;                         
                     }  
                }); 
             $.ajax({  
                url:"<?php echo base_url() ?>index.php/admin/invoice/loadgst",   
                method:"POST",  
                data:{[csrfName]: csrfHash,login_id:this.value}, 
                 success:function(data){ 
                     document.getElementById("gstp").innerHTML= data;                         
                }  
            });         
         }
     });
     </script>
     <script type="text/javascript">
        function calc(id) {
            var per = $('#gstp').text();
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
            
            var gst = sum*per/100;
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
                     url:"<?php echo base_url() ?>index.php/admin/invoice/save_invoice",   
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
      
     