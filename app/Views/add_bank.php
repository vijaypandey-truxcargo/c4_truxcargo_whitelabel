<style>.hid{display: none}</style>  
<div class="content-inner container-fluid pb-0" id="page_layout">
        <div class="card">
            <div class="card-body row">
                <div class="col-lg-12"><h4 class="card-title">Add Bank Info</h4></div>
                <div class="col-lg-12">
                   <?php if(session()->getFlashdata('error')):?>
                          <div class="alert alert-dismissible <?= session()->getFlashdata('error_class');?>">
                              <strong><?= session()->getFlashdata('error');?></strong>
                          </div>
                  <?php endif;  if($user->status==0){   ?>
                 <div class="alert alert-dismissible alert-warning">
                   <strong><?= $user->remark;?></strong>
                 </div>
                <?php }?>
                </div>
                <div class="col-lg-7 offset-md-1">     
                    <?= form_open_multipart('dashboard/bank_update',['autocomplete'=>'off']) ?><?= csrf_field() ?>    
                        <table class="table no-border">                                        
                            <tr>
                                <td width="50%"><strong>Account No. <span class="red">*</span> :</strong></td>
                                <td colspan="2"><input type="text" name="account" id="account" value="<?= set_value('account');?>" class="form-control" oninput="this.value = this.value.toUpperCase()" onkeyup="checkInput(this);" required="required"/> </td>
                            </tr>
                            <tr>
                                <td width="50%"><strong>IFSC <span class="red">*</span> :</strong></td>
                                <td><input type="text" name="ifsc" id="ifsc" value="<?= set_value('ifsc')?>" class="form-control" oninput="this.value = this.value.toUpperCase()"  required="required"/>  <div class="col-lg-12" id="info"></div></td>
                                <td> <button class="btn btn-primary" onclick="bankverify()" type="button">Verify</button>    </td>
                            </tr>
                           
                            <tr class="hid">
                                <td width="50%"><strong>Account Holder Name <span class="red">*</span> :</strong></td>
                                <td colspan="2"><input type="text" name="holder_name" id="holder_name" value="<?= set_value('holder_name');?>" class="form-control" oninput="this.value = this.value.toUpperCase()" required="required"/></td>
                            </tr>
                            <tr class="hid">
                                <td width="50%"><strong>Bank Name <span class="red">*</span> :</strong></td>
                                <td colspan="2"><input type="text" name="bname" id="bname" value="<?= set_value('bname');?>" class="form-control" oninput="this.value = this.value.toUpperCase()" required="required"/></td>
                            </tr>
                            <tr class="hid">
                                <td width="50%"><strong>Cancelled Cheque:</strong></td>
                                <td colspan="2">
                                    <input type="file" name="cheque"  class="form-control" /> 
                                    <small>(Max size: 100KB)</small>
                                </td>
                            </tr>
                            <tr class="hid"><td width="50%"><strong> </strong></td>
                                <td colspan="2">
                                    <input type="hidden" name="verify" id="verify" />
                                    <input type="submit" value="Add" class="btn btn-primary" />
                                   <a href="<?= site_url('dashboard/bank');?>" class="btn btn-danger" >Cancel </a>
                                </td>
                            </tr>  
                            </div> 
                        </table> 
                    <?= form_close();?>
            </div>
        </div>  
    </div>  
</div>
    <script>
    $('input').bind('input', function() {
  var c = this.selectionStart,
      r = /[^a-z0-9 ]/gi,
      v = $(this).val();
  if(r.test(v)) {
    $(this).val(v.replace(r, ''));
    c--;
  }
  this.setSelectionRange(c, c);
});
</script> 
<script>
        function bankverify() { 
            var account = $("#account").val();
            var ifsc = $("#ifsc").val();
            if(account=="" || ifsc==""){
                document.getElementById("info").innerHTML= "<span style='color:red'>Account No/IFSC Code is empty</span>"; 
            }
            else{    
              $.ajax({  
                url:"<?= site_url('dashboard/bank_verify') ?>",   
                method:"POST",  
                data:{[csrfName]: csrfHash,account:account,ifsc:ifsc}, 
                dataType: 'json',
                beforeSend: function() {
                    $('#loader').css('display', 'block');
                }, 
                success:function(data){
                    $('#loader').css('display', 'none');
                    if(data===2){ document.getElementById("info").innerHTML= "<span style='color:red'>Bank account is not exist.</span>";  }
                    else if(data===3){ document.getElementById("info").innerHTML= "<span style='color:red'>Account No/IFSC is empty.</span>";  }
                    else {
                         $('.hid').css('display', 'table-row');
                         $('#bname').val(data.bank);	
                         $('#holder_name').val(data.holder);	
                         $('#verify').val(1);	
                        document.getElementById("info").innerHTML= "<span style='color:green'>Verified Account.</span>"; 
                    }                      
                },
                error:function() {  alert('fail');}    
              }); 
            }            
        }
     </script>
<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
