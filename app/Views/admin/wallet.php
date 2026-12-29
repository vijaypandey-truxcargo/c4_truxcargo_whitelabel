<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Wallet Recharge</h3>
               <?php if(in_array("Add Wallet", $GLOBALS['permission'])){
                   echo anchor('admin/wallet/credit_wallet','Recharge Wallet ',['class'=>'btn btn-danger ml-1 pull-right']);
                   echo anchor('admin/wallet/b2b_charges','Add Discount/LM ',['class'=>'btn btn-primary pull-right']);
               }?>
 	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
              <div class="col-md-12 text-right mb-4">
                  <button type="button" class="btn btn-warning"><i class="fa fa-inr"></i> <?php if($grand>0){ echo round($grand,2);}?></button>
              </div>
             
           <div class="clearfix"></div>        
              <?= form_open('admin/wallet/') ?><?= csrf_field() ?>
              <div class="col-lg-3">                 
                   <p class="input-group">
                      <select class="form-control" name="type">
                          <option value="All" <?php if(($filters['type']??'')=='All'){echo 'selected="selected"';}?>>All</option>
                          <option value="Deduction" <?php if(($filters['type']??'')=='Deduction'){echo 'selected="selected"';}?>>Deduction</option>
                          <option value="Recharge" <?php if(($filters['type']??'')=='Recharge'){echo 'selected="selected"';}?>>Recharge</option>
                          <option value="Refund" <?php if(($filters['type']??'')=='Refund'){echo 'selected="selected"';}?>>Refund</option>
                          <option value="COD" <?php if(($filters['type']??'')=='COD'){echo 'selected="selected"';}?>>COD Remittance</option>
                          <option value="Paytm" <?php if(($filters['type']??'')=='Paytm'){echo 'selected="selected"';}?>>Paytm</option>
                          <option value="Razorpay" <?php if(($filters['type']??'')=='Razorpay'){echo 'selected="selected"';}?>>Razorpay</option>
                          <option value="ICICI" <?php if(($filters['type']??'')=='ICICI'){echo 'selected="selected"';}?>>ICICI</option>
                      </select>                     
                  </p>
                </div> 
                <div class="col-lg-3">
                   <p class="input-group">
                      <select class="form-control" name="login_id" id="walletMember">
                          <option value="All" <?php if(($filters['login_id']??'')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(($filters['login_id']??'')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>                     
                  </p>
                </div> 
                 <div class="col-lg-3"> 
                 <p class="input-group">
                      <input type="text" class="form-control" id="lrn" name="lrn" value="<?= set_value('lrn');?>" placeholder="Search by AWB/LR No">
                      </p>
                </div>
           <div class="col-lg-3"> 
                 <p class="input-group">
                      <input type="text" class="form-control"  name="transaction" value="<?= set_value('transaction');?>" placeholder="Search by Transaction Id">
                      </p>
                </div>
                  <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value=" ">Select Date</option>
                          <option value="All" <?php if(($filters['date']??'')=='All'){echo 'selected="selected"';}?>>All</option>
                          <option value="Today" <?php if(($filters['date']??'')=='Today'){echo 'selected="selected"';}?>>Today</option>
                          <option value="Yesterday" <?php if(($filters['date']??'')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                          <option value="7 Days" <?php if(($filters['date']??'')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                          <option value="30 Days" <?php if(($filters['date']??'')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                          <option value="This Month" <?php if(($filters['date']??'')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                          <option value="Last Month" <?php if(($filters['date']??'')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                          <option value="Custom Range" <?php if(($filters['date']??'')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                      </select>                     
                  </p>
                  </div> 
                      
                  <div class="col-lg-3" id="walletDateStart" style="display:<?php if(($filters['date1']??'')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date1" class="form-control" value="<?= ($filters['date1']??'');?>">        
                  </p>
                  </div>
                  <div class="col-lg-3" id="walletDateEnd" style="display:<?php if(($filters['date2']??'')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= ($filters['date2']??'');?>">        
                  </p>
                  </div>
                          
                  <div class="col-lg-3">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary ">
                      <a href="<?= site_url('admin/wallet/index/all') ?>" class="btn btn-default">Reset</a>        
                  </p>
                  </div>        
              <?= form_close();?>  
                 <?= form_open('admin/wallet/report',['target'=>'_blank']) ?><?= csrf_field() ?>
                                <button type="submit" class="btn btn-default pull-right" style="margin-bottom: 12px" ><i class="fa fa-download"></i> All Data</button>
                <?= form_close();?>  
                
                <div class="clearfix"></div>
              <div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
               
              
              <table class="table table-responsive" style="margin-top: 40px" id="example">
                  <thead>
                      <tr>
                          <th><input type="checkbox" name="select-all" id="select-all" /></th>
                           <th>Member Info</th>
                           <th width="15%"> Date and Time</th> 
                           <th width="18%"> Particulars</th>
                           <th width="13%"> Transaction ID</th>
                           <th  width="8%"> Type</th>
                           <th> Amount</th> 
                           <th> Credit By</th>
                           <th width="12%"> Action</th>
                        </tr>
                  </thead>
                  <tbody>
          <?php $total=0;
               if(empty($count)){ $count =0;} else {$count=$count;}   foreach ($code as $key):   $count++;
               $total = $total + $key->amount;?>
                    <tr class="active" style=" overflow-wrap: anywhere;">
                        <td><input type="checkbox" name="lr_no" class="mani" id="lr_no" value="<?= $key->id;?>"></td>
                        <td><?= $detail($key->login_id); ?></td>
                        <td><i class="fa fa-calendar-o"></i> <?= date('d M Y h:i', strtotime($key->date)); ?></td>
                        <td><?= $key->reason; ?>      </td> 
                        <td><?= $key->transaction ;?></td> 
                        <td><?php if($key->amount>0){echo 'Credit';}else { echo 'Debit';} ?></td>
                        <td><?=  number_format(str_replace('-', '',$key->amount),2); ?></td> 
                        <td><?= $key->add_by;?></td>
                        <td>
                            <?php if((in_array("Add Wallet", $GLOBALS['permission']) && date('Ymd') == date('Ymd',strtotime($key->date))) || in_array("Tech", $GLOBALS['permission'])){ 
                                 echo '<button class="btn btn-primary pull-left" onclick="reply('.$key->id.')" data-toggle="modal" data-target="#reply">Edit</button>';
                                if(in_array("Tech", $GLOBALS['permission']) || (strpos($key->reason, 'recharge') !== false)){
                                 echo  form_open('admin/wallet/delete',['onsubmit'=>'return validate(this);']),
                                 csrf_field(), form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-right']),
                                 form_close(); }}?> </td>
                    </tr>
            <?php endforeach;?>
                  </tbody>
                  <tfoot>
                      <tr>
                          <td colspan="6" style="text-align: right"><b>Total:</b></td>
                          <td colspan="3"><b><?= number_format($total,2);?></b></td>
                     </tr>
                  </tfoot>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
        
    <div class="content-area-footer" id="footer">
        <div class="row">
            <div class="col-lg-6 text-left">
                <label  class="checked">
                        <i class="fa fa-minus-square-o red" style="font-size: 18px" onClick="minus(this)"></i>
                </label>
                <span class="red" id="al"> &nbsp; All Record Selected </span>
            </div>
            <div class="col-lg-6">
                <?php  if(in_array("Add Wallet", $GLOBALS['permission']) && in_array("Tech", $GLOBALS['permission'])){ ?>
                    <button class="btn btn-danger" onclick="delete_all()"> Delete All</button>  
                <?php }?>
            </div> 
        </div>
    </div>
    <div class="modal fade none-border" id="show">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" id="show1"></div>
        </div>            
    </div>      
    <!-- Modal - Success -->
        
    <div class="modal fade none-border " id="success">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header"> <button type="button" class="close" onclick="location.reload()">&times;</button><br></div>
            <div class="modal-body"> 
                <div class="row"><div class="col-md-12 text-center" id="success-body" style="color:green">  </div></div>                
            </div>
          </div>
        </div>
    </div>    
    <!-- Modal Reply -->
    <div class="modal fade none-border" id="reply">
        <div class="modal-dialog">
            <div class="modal-content" id="reply1"></div>
        </div>            
    </div> 
    
    <div id="report_order" style="display: none"></div>  
        
    <script>
      function dateSearch(){ 
          $('#apply').css('display', 'block');
          var opt = $("#date option:selected").val();
          if(opt==='Custom Range'){$('#walletDateStart').css('display', 'block'); $('#walletDateEnd').css('display', 'block');}
         else {$('#walletDateStart').css('display', 'none'); $('#walletDateEnd').css('display', 'none');}
      } 
      function reply(id){
           $.ajax({
                type: "POST",
                url: '<?= site_url('admin/wallet/status') ?>',
                data: {[csrfName]: csrfHash,id:id},
                success:function(data,status,xhr){ csrfHash=xhr.getResponseHeader('X-CSRF-Token')||csrfHash; $('input[name='+csrfName+']').val(csrfHash); $('#reply1').html(data); },
                error:function(){ alert('fail'); }
            });  
      }  
      $('#select-all').click(function(event) {   
        if(this.checked) { $('.mani').each(function() { this.checked = true;   $('#footer').css('display', 'block'); }); }
        else { $('.mani').each(function() {this.checked = false; $('#footer').css('display', 'none');  });}
      });
       
      $('.mani').click(function(event) { 
           var fav = [];
           $.each($("input[name='lr_no']:checked"), function(){  
            fav.push($(this).val());});
           if(fav.length>0){$('#footer').css('display', 'block'); document.getElementById("al").innerHTML = fav.length+" Record Selected"; }
           else {$('#footer').css('display', 'none');}
       });
       
       function minus(source) {
           checkboxes = document.getElementsByName('lr_no');
           boxes = document.getElementsByName('select-all');
           for(var i=0, n=checkboxes.length;i<n;i++) { checkboxes[i].checked = false;}
           boxes[0].checked =false;
           $('#footer').css('display', 'none');
       }
       
       function delete_all(){
           var fav = [];
           $.each($("input[name='lr_no']:checked"), function(){  fav.push($(this).val());});
           $.ajax({  
                     url:"<?= site_url('admin/wallet/all_delete') ?>",   
                     method:"POST",  
                     data:{[csrfName]: csrfHash,id:fav}, 
                     beforeSend: function() {
                        $('#loader').css('display', 'block');
                      },
                     success:function(data){  
                          $('#loader').css('display', 'none');
                            $('#success').modal({backdrop: 'static',keyboard: true,show: true});
                          $('#success-body').html(data); 
                       }  
                });   
       }       
  </script>
<script>
$(function () {
    $('#walletMember').select2({width: '100%', minimumResultsForSearch: 0});
});
</script>