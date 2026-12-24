<style>#partner{ display: none} .card h4{color: #0076cb}</style>
<div id="page-wrapper">
  <div class="col-md-12 graphs">
    <div class="xs">
      <h3 class="pull-left"><?= $page_title;?></h3>    
      <div class="clearfix"></div>
      <div class="well1 white mt-3">
       <?= form_open("admin/purchase/save_payment",['name'=>'billform','id'=>'bill_form']);?> 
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
                       <p><b>Amount</b></p>
                       <div class="form-group">
                           <input type="text" name="amount" id="amount" class="form-control">
                            <span id="aerror" class="red"></span>
                       </div>
                       <p><b>Payment Mode</b></p>
                       <div class="form-group">
                           <select name="method" class="form-control">  
                                <option value="Bank">Bank</option>
                                <option value="Cash">Cash</option>
                          </select>
                       </div>
                       <p><b>Transaction Id</b></p>
                       <div class="form-group">
                           <input type="text" name="notes" class="form-control">
                       </div>
                       <p><b>Date</b></p>
                       <div class="form-group">
                           <input type="date" id="datepicker1" name="date"  class="form-control" required="required">
                       </div>
                    </div>
                      
                      <div class="col-lg-7" style="border-left: 1px solid #ccc; min-height: 274px;">
                           <h3><b>Pending Bills</b></h3>
                           <div id="bill"></div>
                           <span id="berror" class="red"></span>
                    </div>  
                    <div class="col-lg-12" style="margin-top:20px">	
                      <input type="submit" class="btn btn-primary"   name="btn-generate"   value="Add">
                    </div>
                  </div>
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
            var sub = $("#sub_id").val();
           $.ajax({  
             url:"<?php echo base_url() ?>index.php/admin/purchase/find_subparty",   
             method:"POST",  
             data:{[csrfName]: csrfHash,party_id:this.value}, 
             beforeSend: function() { $('#loader').css('display', 'block');  }, 
             success:function(data){  $('#loader').css('display', 'none');  document.getElementById("sub_id").innerHTML= data;       }  
           }); 
           $.ajax({  
             url:"<?php echo base_url() ?>index.php/admin/purchase/party_bill",   
             method:"POST",  
             data:{[csrfName]: csrfHash,party_id:this.value,sub_id:sub}, 
             beforeSend: function() { $('#loader').css('display', 'block');  }, 
             success:function(data){  $('#loader').css('display', 'none');  document.getElementById("bill").innerHTML= data;       }  
           }); 
        }); 
         $('#sub_id').on('change', function () { 
            var party_id = $("#party_id").val();          
            $.ajax({  
             url:"<?php echo base_url() ?>index.php/admin/purchase/party_bill",   
             method:"POST",  
             data:{[csrfName]: csrfHash,party_id:party_id,sub_id:this.value}, 
             beforeSend: function() { $('#loader').css('display', 'block');  }, 
             success:function(data){  $('#loader').css('display', 'none');  document.getElementById("bill").innerHTML= data;       }  
           }); 
        }); 
         
         $(document).ready(function(){  
             $('#bill_form').on('submit', function(e){  
                 e.preventDefault(); 
                 var s=s2=s3=0;
                 var bill = [];
                 $.each($("input[name='bill_no[]']:checked"), function(){  bill.push($(this).val());  });
                 if(document.getElementById("party_id").value === "" ){ s=0; document.getElementById("cerror").innerHTML= "Please Select Party!";} 
                 else { s=1; document.getElementById("cerror").innerHTML= " ";}
          
                 if(document.getElementById("amount").value === "" ) { s2=0; document.getElementById("aerror").innerHTML= "Please Enter Amount!";} 
                 else { s2=1; document.getElementById("aerror").innerHTML= " ";}
                 
                 if(bill=="") { s3=0; document.getElementById("berror").innerHTML= "Please Select Bill!";} 
                 else { s3=1; document.getElementById("berror").innerHTML= " ";}
       
               if(s===1 && s2===1 && s3===1) {
                $.ajax({  
                     url:"<?php echo base_url() ?>index.php/admin/purchase/save_payment",   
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
      
     