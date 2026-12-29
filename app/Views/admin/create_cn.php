 <style>#partner{ display: none} .card h4{color: #0076cb}</style>
<div class="master-page clearfix">
   <div class="col-md-12 graphs">
      <div class="xs">
        <h3 class="pull-left">New CN</h3>    
         <?= anchor('admin/cn/','Back',['class'=>'btn btn-success pull-right']);?>
        <div class="clearfix"></div>
    	    <div class="well1 white mt-3">
 <?= form_open("admin/cn/save_cn",['name'=>'billform','id'=>'bill_form']) ?><?= csrf_field() ?> 
   <div class="content">
    <div class="animated fadeIn">
       <div class="row">
           <div class="invoice">
               <div id="invoice" class="invoice-body" style="min-height: 670px">
                   <div class="col-lg-3">
                       <div class="invoice-logo">
                           <img src="<?= base_url("uploads/profile/{$wconfig->logo}");?>">
                      </div>
                   </div>
                   <div class="col-lg-9">
                       <div class="invoice-header-info">
                           <h3>CREDIT NOTE</h3> 
                       </div>
                   </div>
                   <div class="clearfix"></div>
                   <div class="col-lg-6">
                       <p><b><?= $wconfig->company;?></b><br>
                                      <?= $wconfig->address;?><br>
                                     GSTIN : <?= $wconfig->gst;?><br>
                                     State Name : <?= $wconfig->state;?>, Code : <?= substr($wconfig->gst,0,2);?><br>
                                     Email : <?= $wconfig->email;?></p>
                   </div> 
                   <div class="col-lg-6">
                         <?php if(date('m')>3){$title = "CN/".date('Y')."-".substr((date('Y')+1),2,3)."/";} 
                               else {  $title = "CN/".(date('Y')-1)."-".substr((date('Y')),2,3)."/";}
                               if($cn && $cn1){if($cn->cno>$cn1->cno){$cno=$cn->cno;}else {$cno=$cn1->cno;}}
                               else if($cn){$cno=$cn->cno;}
                               else if($cn1){$cno=$cn1->cno;}
                               else {$cno=0;}
                               ?>
                       <div class="row"></div>
                       <div class="col-lg-5"><b>Credit Note No:</b> </div> 
                       <div class="col-lg-7">
                           <input type="text" id="prefix" name="prefix" value="<?= $title;?>" class="form-control mb-1" required="required" style="width: 65%; float: left; padding: 6px;">
                           <input type="text" id="cno" name="cno" value="<?= $cno+1;?>" class="form-control mb-1" required="required" style="width: 35%;padding: 6px;">
                       </div>
                       <div class="col-lg-5"><b>CN Date : </b> </div>
                       <div class="col-lg-7"> <input type="date" id="date" value="<?= date('Y-m-d')?>" name="date" class="form-control mb-1" required="required"></div>
                  
                   </div> 
                   <div class="clearfix"></div>
                   <hr>
                   <div class="col-lg-5">
                    <p><b>Bill To(Invoice no),</b></p>
                       <div class="form-group">
                           <select name="tservice" id="tservice" class="form-control" tabindex="1">
                              <option value="b2b">B2B</option>
                              <option value="b2c">B2C</option>
                          </select>
                       </div> 
                       <div class="form-group">
                           <select name="invoice_no" id="invoice_no" class="form-control" tabindex="1">
                              <option value="" label="invoice_no"> Select Invoice No</option>
                              <?php foreach($bill as $bill):?>
                              <option value="<?= $bill->id;?>"><?= $bill->title.$bill->invoice_no;?> (<?= $user($bill->login_id);?>)</option>
                              <?php endforeach;?>                                
                          </select>
                          <span id="cerror" class="red"></span>
                          <div id="info"></div>
                       </div>
                   </div>
                   <div class="col-lg-7 text-right">
                      </div> 
                  <div class="clearfix"></div>
                  <hr>
                  <div class="col-lg-12 mt-1">
                    <table class="table table-responsive mt-1">
                       <thead>
                         <tr>
                            <th>Particulars</th>                        
                            <th>Amount</th>
                            <th></th>
                         </tr>
                      </thead>
                      <tbody id="item">
                          <tr id="row0">
                            <td width="70%"><input  name="service[]" id="service0" type="text" placeholder="Particulars" class="form-control"><span id="serror" class="red"></span></td>
                            <td width="30%"><input  name="amount[]" id="amount0" type="text" placeholder="Amount" class="form-control sum" onKeyUp="calc(this);"><span id="perror" class="red"></span></td>
                            <td></td>
                          </tr>
                 <script>
                     $(document).ready(function(){
                         var i=1;
                         $('#add2').click(function(){
                             i++;
                             $('#item').append('<tr id="row'+i+'"><td><input name="service[]" type="text" placeholder="Particulars" class="form-control" id="service'+i+'" required="required"><span id="serror'+i+'" class="red"></span> </td><td><input  name="amount[]" id="amount'+i+'"  onKeyUp="calc(this);" type="text" placeholder="Amount" class="sum form-control" required="required"></td><td><button class="btn btn-default btn_remove2" style="padding:7px" id="'+i+'" ><i class="fa fa-minus"></i></button></td></tr>');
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
           </div>
           <div class="col-lg-12" style="margin:20px 0">	
             <input type="submit" class="btn btn-primary pull-right"   name="btn-generate"   value="Generate CN">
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
     <script type="text/javascript">
        $('#tservice').on('change', function () { 
            $.ajax({  
                url:"<?= site_url('admin/cn/loadinv') ?>",   
                method:"POST",  
                data:{[csrfName]: csrfHash,service:this.value}, 
                beforeSend: function() { $('#loader').css('display', 'block'); }, 
                success:function(data,status,xhr){
                    csrfHash=xhr.getResponseHeader('X-CSRF-Token')||csrfHash; $('input[name='+csrfName+']').val(csrfHash); 
                    $('#loader').css('display', 'none');
                    document.getElementById("invoice_no").innerHTML= data;                         
                }  
            }); 
        });
        $('#invoice_no').on('change', function () { 
            $.ajax({  
                url:"<?= site_url('admin/cn/loadgst') ?>",   
                method:"POST",  
                data:{[csrfName]: csrfHash,bill:this.value,service:$('#tservice').val()}, 
                beforeSend: function() { $('#loader').css('display', 'block'); }, 
                success:function(data,status,xhr){
                    csrfHash=xhr.getResponseHeader('X-CSRF-Token')||csrfHash; $('input[name='+csrfName+']').val(csrfHash); 
                    $('#loader').css('display', 'none');
                    document.getElementById("gstp").innerHTML= data;                         
                }  
            }); 
        });
    
        function calc(id) {
            var invalidChars = /[^0-9.]/gi;
            var per = $('#gstp').text();

            if(invalidChars.test(id.value)) { id.value = id.value.replace(invalidChars,"");  }
            var sum=0;
            $(".sum").each(function(){ sum += +$(this).val(); });            
            var gst = sum*per/100;
            var total = parseFloat(sum) +  parseFloat(gst);
            $("#subtotal").val(sum.toFixed(2));
            $("#gst").val(gst.toFixed(2));
            $("#total").val(total.toFixed(2));
          }
      
         $(document).ready(function(){  
             $('#bill_form').on('submit', function(e){  
                 e.preventDefault(); 
                 var s=s1=s2=s3=s4=s5=s6=s7=s8=s9=s10=s11=s12=s13=s14=s15=s16=s17=0;
                 if(document.getElementById("invoice_no").value === "" ){ s=0; document.getElementById("cerror").innerHTML= "Please Select Invoice No!";} 
                 else { s=1; document.getElementById("cerror").innerHTML= " ";}
          
                 if(document.getElementById("service0").value === "" ) { s1=0; document.getElementById("serror").innerHTML= "Please Enter Particulars!";} 
                 else { s1=1; document.getElementById("serror").innerHTML= " ";}
          
                 if(document.getElementById("amount0").value === "" ) { s2=0; document.getElementById("perror").innerHTML= "Please Enter Amount!";} 
                 else { s2=1; document.getElementById("perror").innerHTML= " ";}
       
               if(s===1 && s1===1 && s2===1) {
                $.ajax({  
                     url:"<?= site_url('admin/cn/save_cn') ?>",   
                     method:"POST",  
                     data:new FormData(this),  
                     contentType: false,  
                     cache: false,  
                     processData:false,  
                      beforeSend: function() {
                        $('#loader').css('display', 'block');
                      }, 
                     success:function(data,status,xhr){
                    csrfHash=xhr.getResponseHeader('X-CSRF-Token')||csrfHash; $('input[name='+csrfName+']').val(csrfHash); 
                         $('#loader').css('display', 'none');
                         $('#success').modal('toggle');
                         document.getElementById("success-body").innerHTML= data;
                     }  
                });  
              } 
              }); 
           });  
      </script>    
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
