<style>#partner{ display: none} .card h4{color: #0076cb} .sflow .row{ width: 160%}  .sflow .row p{ min-height: 22px; font-size: 13px;}.sflow .row .col-lg-2{ width:14%;}  .sflow .row .col-lg-1{ width:8%;} </style>
<script> function validate(form) { return confirm('Do you really want to delete this record ?'); }</script> 
<div id="page-wrapper">
   <div class="col-md-12 graphs">
    <div class="xs">
      <h3 class="pull-left">Edit Bill  <?= $bill->bill_no;?></h3>  
      <?= anchor('admin/purchase/bill','Back',['class'=>'btn btn-success pull-right']);?>      
      <div class="clearfix"></div>
      <div class="row">
        <div class="col-xs-12 col-sm-12">
            <div class="card">
                <div class="card-header"> <strong>Get Info</strong> </div>
                    <div class="card-body card-block">
                        <div class="row form-group">
                            <?php  $unpaid= $bill->total-$bill->paid;
                                if($unpaid>0){?>
                                    <div class="col-lg-4"><p><b>Amount due: </b> <i class="fa fa-inr"></i> <?= number_format(($unpaid),2); ?> </p></div>
                                    <div class="col-lg-4"><p><b>Status:</b> Your bill is awaiting payment</p></div>
                                    <div class="col-lg-4"><button class="btn btn-primary pull-right" data-toggle="modal" data-target="#tds">Record A TDS</button></div>   
                                    <div class="clearfix"></div>
                                    <hr>
                                  <?php } if($memo){?>  
                                <div class="col-lg-12"><p><b>Payments received: </b> </p></div>
                                <?php foreach ($memo as $memo1){?>
                                    <div class="col-lg-10">
                                        <p class="mt-1"><?= date('d-M-Y', strtotime($memo1->date)); ?> - A payment of <i class="fa fa-inr"></i>  <?= number_format($memo1->amount,2);?> was
                                            <?php  echo 'made using a '.$memo1->method.' -'. $memo1->notes;?></p>
                                    </div> 
                                    <div class="col-lg-2">
                                        <?php if(in_array("Add Billing", $GLOBALS['permission'])){  
                                        echo form_open('admin/purchase/delete_memo',['onsubmit'=>'return validate(this);']),
                                             form_hidden('id',$memo1->id),
                                             form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-right']),
                                             form_close();
                                        }?>
                                    </div>
                                  <?php } }?>
                             </div>
                        </div>
                    </div>
                </div>
            </div> 
      <div class="well1 white mt-3">           
      <?= form_open("admin/purchase/save_bill",['name'=>'billform','id'=>'bill_form']);?> 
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
                              <option value="<?= $party->id;?>" <?php if($party->id==$bill->party_id){ echo 'selected="selected"';}?>><?= $party->company;?></option>
                              <?php endforeach;?>                                
                          </select>
                          <span id="cerror" class="red"></span>
                       </div>
                       <p><b>Sub-Party Name,</b></p>
                       <div class="form-group">
                           <select name="sub_id" id="sub_id" class="form-control" tabindex="1">  
                               <?php if($bill->sub_id>0){
                                   echo '<option value="'.$bill->sub_id.'">'.$sub($bill->sub_id).'</option>';
                               } else {?>
                                <option value="">Please select</option>
                               <?php }?> 
                          </select>
                       </div>
                   </div>
                   <div class="col-lg-7 text-right">
                       <div class="row"></div>
                       <div class="col-lg-7"><b>Bill Number :</b> </div>
                       <div class="col-lg-5"><input type="text" id="bill_no" name="bill_no" value="<?= $bill->bill_no;?>" class="form-control mb-1" required="required"></div>
                       <div class="col-lg-7"><b>Bill Date : </b> </div>  <div class="col-lg-5"> <input type="date" id="datepicker1" name="date" value="<?= $bill->date;?>" class="form-control mb-1" required="required"></div>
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
                         <?php $tax_rate = explode(',', $bill->tax_rate);
                               $amount = explode(',', $bill->amount);
                               $particular = explode(',', $bill->particular);
                               $sum = $sub=0;
                               for($i=0;$i<sizeof($particular);$i++){ $sub =  $amount[$i] + $amount[$i]*$tax_rate[$i]/100;?>
                          <tr id="row0">
                            <td width="45%"><input  name="particular[]" id="particular<?= $i;?>" type="text" value="<?= $particular[$i];?>" placeholder="Particular" class="form-control"><span id="perror" class="red"></span></td>
                            <td width="20%"><input  name="amount[]" id="amount<?= $i;?>" type="text" value="<?= $amount[$i];?>" placeholder="Taxable Amount" class="form-control amt" onKeyUp="calc(this);"><span id="aerror" class="red"></span></td>
                            <td width="15%"><input  name="tax_rate[]" id="tax_rate<?= $i;?>" type="text" value="<?= $tax_rate[$i];?>" placeholder="GST Rate" class="form-control" onKeyUp="calc(this);"><span id="rerror" class="red"></span></td>
                            <td width="17%"><input  name="sub[]" id="sub<?= $i;?>" type="text" value="<?= $sub;?>" placeholder="Amount" class="form-control sum"></td>
                            <td></td>
                          </tr>
                        <?php } ?>
                        <script>
                          $(document).ready(function(){
                         var i= <?= $i;?>;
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
                       <div class="col-lg-7"><b>Subtotal:</b> </div>  <div class="col-lg-5"><input type="text" id="subtotal" name="subtotal" value="<?= $bill->subtotal;?>" class="form-control mb-1"></div>
                       <div class="col-lg-7"><b>Tax Amount : </b> </div>  <div class="col-lg-5"> <input type="text" id="tax_amt" name="tax_amt" value="<?= $bill->tax_amt;?>" class="form-control mb-1"></div>
                        <div class="col-lg-7"><b>Grand Total : </b> </div>  <div class="col-lg-5"> <input type="text" id="total" name="total" value="<?= $bill->total;?>" class="form-control"></div>
                  </div> 
                  <div class="clearfix"></div>
               </div>
           </div>
            <div class="col-lg-12" style="margin-top:20px">	
             <input type="submit" class="btn btn-primary pull-right" name="btn-generate" value="Update Purchase">
           </div>
        </div>
    </div>
    </div>
  </div>
<?= form_close();?>
<div class="clearfix"></div> 

    <div class="loader" id="loader"><img src="<?= base_url('assets/images/loading.gif');?>"></div>
    <!-----------Record A Payment --------------->
    <div class="modal fade none-border" id="tds">
      <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title"><strong id="show1"> Bill : #<?= $bill->bill_no;?></strong></h4>
            </div>
           <?= form_open('admin/purchase/tds') ?>
                <div class="modal-body"> 
                   <div class="row">  
                       <input type="hidden" name="bill_no"  value="<?= $bill->id;?>">
                       <div class="col-md-4"><label>Payment Date</label></div>
                        <div class="col-md-8">
                            <input type="date" class="form-control form-white" name="date" required="required">
                        </div>
                        <div class="mt-20 col-lg-12"></div>
                       <div class="col-md-4"><label>Taxable Amt </label></div>
                        <div class="col-md-8"><?= $bill->subtotal;?>  </div> 
                       <div class="mt-20 col-lg-12"></div>
                       <div class="col-md-4"><label>Percentage </label></div>
                        <div class="col-md-8">
                            <input type="text" class="form-control form-white" onkeyup="checkInput(this)" id="per" name="per" required="required">
                            <div id="result"></div>
                        </div>                       
                    </div>                
                </div>
                <div class="modal-footer">
                  <input type="submit" id="submit" value="Submit" class="btn btn-success">
                  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>                
                </div>
            <?= form_close();?>
        </div>
      </div>
    </div>   
         <!-- Modal - Success -->
    <div class="modal fade none-border" id="success" style="background: rgb(0 0 0 / 51%);">
        <div class="modal-dialog modal-sm" id="success-body"></div>
    </div>
   
     <script type="text/javascript">
         $('#party_id').on('change', function () { 
           $.ajax({  
             url:"<?php echo base_url() ?>index.php/admin/purchase/find_subparty",   
             method:"POST",  
             data:{[csrfName]: csrfHash,party_id:this.value}, 
             beforeSend: function() { $('#loader').css('display', 'block');  }, 
             success:function(data){  $('#loader').css('display', 'none');  document.getElementById("sub_id").innerHTML= data;       }  
           }); 
        }); 
         
        $(document).ready(function(){
           $("#per").on("input", function(){
               var per= <?= $bill->subtotal;?>*$(this).val()/100;
               $("#result").text("TDS Amt Rs. "+per);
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
                     url:"<?php echo base_url() ?>index.php/admin/purchase/update_bill/<?= $bill->id;?>",   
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
      
     