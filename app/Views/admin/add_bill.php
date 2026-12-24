<style>#partner{ display: none} .card h4{color: #0076cb}</style>
<div id="page-wrapper">
  <div class="col-md-12 graphs">
    <div class="xs">
      <h3 class="pull-left">Purchase Bill</h3>    
      <?= anchor('admin/purchase/bill','Back',['class'=>'btn btn-success pull-right']);?>
      <div class="clearfix"></div>
      <div class="well1 white mt-3">
       <?= form_open("admin/purchase/save_bill",['name'=>'billform','id'=>'bill_form']);?> 
             <?php if(date('m')>3){$year = date('Y')."-".substr((date('Y')+1),2,3);}  else {  $year = (date('Y')-1)."-".substr((date('Y')),2,3);} ?>
          <input type="hidden" name="year" value="<?= $year;?>">
                     
        <div class="content">
          <div class="animated fadeIn">
            <div class="row">
              <div class="invoice">
                  <div id="invoice" class="invoice-body" style="min-height: auto">                   
                   <div class="col-lg-5">
                       <p><b>Party Name,</b></p>
                       <div class="form-group">
                           <select name="party_id" id="party_id" class="form-control" tabindex="1">
                              <option value="" label="party_id"> Select Party</option>
                              <?php foreach($party as $party):?>
                              <option value="<?= $party->id;?>"><?= $party->company;?></option>
                              <?php endforeach;?>                                
                          </select>
                          <span id="cerror" class="red"></span>
                       </div>
                       <p><b>Sub-Party Name,</b></p>
                       <div class="form-group">
                           <select name="sub_id" id="sub_id" class="form-control" tabindex="1">  
                                <option value="">Please select</option>
                          </select>
                       </div>
                   </div>
                   <div class="col-lg-7 text-right">
                       <div class="row"></div>
                       <div class="col-lg-7"><b>Bill Number :</b> </div>
                       <div class="col-lg-5"><input type="text" id="bill_no" name="bill_no" class="form-control mb-1" required="required"></div>
                       <div class="col-lg-7"><b>Bill Date : </b> </div>  <div class="col-lg-5"> <input type="date" id="datepicker1" name="date" class="form-control mb-1" required="required"></div>
                   </div> 
                   <div class="clearfix"></div>
                   <hr>
                   <div class="col-lg-12 mt-1">
                    <table class="table table-responsive mt-1">
                       <thead>
                         <tr>
                            <th>Particular</th>
                            <th>Taxable Amt</th>
                            <th>Tax Rate(%)</th>
                            <th>Total</th>
                            <th></th>
                         </tr>
                      </thead>
                      <tbody id="item">
                          <tr id="row0">
                            <td width="45%"><input  name="particular[]" id="particular0" type="text" placeholder="Particular" class="form-control"><span id="perror" class="red"></span></td>
                            <td width="20%"><input  name="amount[]" id="amount0" type="text" placeholder="Taxable Amt" class="form-control amt" onKeyUp="calc(this);"><span id="aerror" class="red"></span></td>
                            <td width="15%"><input  name="tax_rate[]" id="tax_rate0" type="text" placeholder="Gst Rate" class="form-control" onKeyUp="calc(this);"><span id="rerror" class="red"></span></td>
                            <td width="17%"><input  name="sub[]" id="sub0" type="text" placeholder="Total" class="form-control sum" onKeyUp="calc(this);"></td>
                            <td></td>
                          </tr>
                      <script>
                       $(document).ready(function(){
                         var i=1;
                         $('#add2').click(function(){
                             i++;
                             $('#item').append('<tr id="row'+i+'"><td><input name="particular[]" type="text" placeholder="Particular" class="form-control" id="particular'+i+'" required="required"><span id="perror'+i+'" class="red"></span> </td><td><input  name="amount[]" id="amount'+i+'" onKeyUp="calc(this);" type="text" placeholder="Taxable Amt" class=" form-control amt" required="required"></td><td><input  name="tax_rate[]" id="tax_rate'+i+'" onKeyUp="calc(this);" type="text" placeholder="GST Rate" class="form-control" required="required"></td><td><input  name="sub[]" id="sub'+i+'"  onKeyUp="calc(this);" type="text" placeholder="Total" class="sum form-control" required="required"></td><td><button class="btn btn-default btn_remove2" style="padding:7px" id="'+i+'" ><i class="fa fa-minus"></i></button></td></tr>');
	                 });
                         $(document).on('click', '.btn_remove2', function(){
                             var button_id = $(this).attr("id"); 
                             $('#row'+button_id+'').remove();
                             var sum=amt=tax_amt=0;
                             $(".sum").each(function(){ sum += +$(this).val(); });
                             $("#total").val(sum.toFixed(2));
                             
                             $(".amt").each(function(){ amt += +$(this).val(); });
                             $("#subtotal").val(amt.toFixed(2));
                 
                             tax_amt = parseFloat(sum) - parseFloat(amt);
                             $("#tax_amt").val(tax_amt.toFixed(2));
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
                       <div class="col-lg-7"><b>Tax Amount : </b> </div>  <div class="col-lg-5"> <input type="text" id="tax_amt" name="tax_amt" class="form-control mb-1"></div>
                        <div class="col-lg-7"><b>Grand Total : </b> </div>  <div class="col-lg-5"> <input type="text" id="total" name="total"  class="form-control"></div>
                    </div> 
                    <div class="clearfix"></div>
                  </div>
                </div>
                <div class="col-lg-12" style="margin-top:20px">	
                  <input type="submit" class="btn btn-primary pull-right"   name="btn-generate"   value="Add Purchase">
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
        $('#party_id').on('change', function () { 
           $.ajax({  
             url:"<?php echo base_url() ?>index.php/admin/purchase/find_subparty",   
             method:"POST",  
             data:{[csrfName]: csrfHash,party_id:this.value}, 
             beforeSend: function() { $('#loader').css('display', 'block');  }, 
             success:function(data){  $('#loader').css('display', 'none');  document.getElementById("sub_id").innerHTML= data;       }  
           }); 
        }); 
        function calc(id) {
            var invalidChars = /[^0-9.]/gi;
            if(invalidChars.test(id.value)) { id.value = id.value.replace(invalidChars,"");  }
            var row = id.parentNode.parentNode;
            var price = row.cells[1].getElementsByTagName('input')[0].value;
            var rate = row.cells[2].getElementsByTagName('input')[0].value;
            if(rate>0 && price>0){
                 tax = parseFloat(rate)* parseFloat(price)/100; 
                 row.cells[3].getElementsByTagName('input')[0].value = parseFloat(price)+ parseFloat(tax);
                 var sum=amt=tax_amt=0;
                 $(".sum").each(function(){ sum += +$(this).val(); });
                 $("#total").val(sum.toFixed(2));
                 
                 $(".amt").each(function(){ amt += +$(this).val(); });
                 $("#subtotal").val(amt.toFixed(2));
                 
                 tax_amt = parseFloat(sum) - parseFloat(amt);
                 $("#tax_amt").val(tax_amt.toFixed(2));
            }
        }
       
         $(document).ready(function(){  
             $('#bill_form').on('submit', function(e){  
                 e.preventDefault(); 
                 var s=s1=s2=s3=0;
                 if(document.getElementById("party_id").value === "" ){ s=0; document.getElementById("cerror").innerHTML= "Please Select Party!";} 
                 else { s=1; document.getElementById("cerror").innerHTML= " ";}
          
                 if(document.getElementById("particular0").value === "" ) { s1=0; document.getElementById("perror").innerHTML= "Please Enter Particular!";} 
                 else { s1=1; document.getElementById("perror").innerHTML= " ";}
          
                 if(document.getElementById("amount0").value === "" ) { s2=0; document.getElementById("aerror").innerHTML= "Please Enter Amount!";} 
                 else { s2=1; document.getElementById("aerror").innerHTML= " ";}
                 
                 if(document.getElementById("tax_rate0").value === "" ) { s3=0; document.getElementById("rerror").innerHTML= "Please Enter Rate!";} 
                 else { s3=1; document.getElementById("rerror").innerHTML= " ";}
       
               if(s===1 && s1===1 && s2===1 && s3===1) {
                $.ajax({  
                     url:"<?php echo base_url() ?>index.php/admin/purchase/save_bill",   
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
      
     