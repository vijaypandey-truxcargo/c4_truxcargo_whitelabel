 <script> function validate(form) { return confirm('Do you really want to cancel this invoice ?'); }  </script>
 <script> function live(form) { return confirm('Do you  want to live this invoice ?'); }  </script>
 <style>
     .dropbtn {
     background-color: #ffffff;
    color: #585757;
    padding: 6px;
    font-size: 20px;
    border: none;
    cursor: pointer;
    border-radius: 50%;
    width: 34px;
    height: 34px;
    border: 1px solid #585757;
    line-height: 20px;
}

.dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: 115px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
  right:0;
}

.dropdown-content a, .dropdown-content button {
  color: black;
    padding: 7px 16px;
    text-decoration: none;
    display: block;
    border: 0;
    background: no-repeat;
}

.dropdown-content a:hover {
    background-color: #000000;
    color: #fff;}

.dropdown:hover .dropdown-content {
  display: block;
}

.dropdown:hover .dropbtn {
 background-color: #FFC107;
    color: #fff;
    border-color: #fff;
} 
.mb-2{ margin-bottom: 20px}</style>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">All B2B Invoice</h3>
            <?php if(in_array("Add Billing", $GLOBALS['permission'])){ echo anchor('admin/invoice/create_invoice','Create Invoice',['class'=>'btn btn-danger pull-right']);}?>
	  <div class="clearfix"></div>
          <div class="row">
              <div class="col-xs-12 col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>Overview</strong> 
                            </div>
                            <div class="card-body card-block">
                                <div class="row">
                                    <div class="col-lg-3"><p>Invoice Amount : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($total,2); ?></b></h3></div>
                                    <div class="col-lg-3"><p style="color:#0bb57e">Paid Amount : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($paid,2); ?></b></h3></div>
                                    <div class="col-lg-2"><p style="color:#5e35b1">TDS : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($tds,2); ?></b></h3></div>
                                    <div class="col-lg-2"><p style="color:#5e35b1">Credit Note : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($cnote,2); ?></b></h3></div>
                                    <div class="col-lg-2"><p style="color:#5e35b1">Debit Note : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($dnote,2); ?></b></h3></div>
                                    <div class="col-lg-12 mt-4"></div>
                                    <div class="col-lg-2"><p style="color:red"> Amount Due: </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($unpaid,2); ?></b></h3></div>
                                    
                                 </div>
                            </div>
                        </div>
              </div>
        </div>
          <div class="bs-example4" data-example-id="contextual-table">
              <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
           <?= form_open('admin/invoice/b2b');?>
              <div class="col-lg-5">
                   <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if($this->session->userdata('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->company.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>   
                  </p>
                </div> 
                 <div class="col-lg-2">
                  <p class="input-group">  
                      <select class="form-control" name="status" >
                          <option value="All" <?php if($this->session->userdata('status')=='All'){echo 'selected="selected"';}?>>All Status</option>
                          <option value="Paid" <?php if($this->session->userdata('status')=='Paid'){echo 'selected="selected"';}?>>Paid</option>
                          <option value="Unpaid" <?php if($this->session->userdata('status')=='Unpaid'){echo 'selected="selected"';}?>>Unpaid</option>
                    </select>                     
                  </p>
                  </div> 
               <div class="col-lg-2">
                  <p class="input-group">  
                      <select class="form-control" name="type" >
                          <option value="All" <?php if($this->session->userdata('type')=='All'){echo 'selected="selected"';}?>>All Type</option>
                          <option value="1" <?php if($this->session->userdata('type')=='1'){echo 'selected="selected"';}?>>Live</option>
                          <option value="3" <?php if($this->session->userdata('type')=='3'){echo 'selected="selected"';}?>>Unlive</option>
                          <option value="2" <?php if($this->session->userdata('type')=='2'){echo 'selected="selected"';}?>>Cancel</option>
                    </select>                     
                  </p>
                  </div> 
               <div class="col-lg-3"> 
                  <p class="input-group">
                      <input type="text" class="form-control" id="lrn" name="lrn" value="<?= set_value('lrn');?>" placeholder="Search by LR No.">
                   </p>
                </div> 
               <div class="col-lg-3"> 
                  <p class="input-group">
                      <input type="text" class="form-control" id="inv" name="inv" value="<?= set_value('inv');?>" placeholder="Search by Invoice No.">
                   </p>
                </div> 
                <div class="col-lg-2">
                  <p class="input-group">  
                      <select class="form-control" name="add_by" >
                          <option value="All" <?php if($this->session->userdata('add_by')=='All'){echo 'selected="selected"';}?>>All Updation Type</option>
                          <option value="Updated" <?php if($this->session->userdata('add_by')=='Updated'){echo 'selected="selected"';}?>>Updated</option>
                          <option value="Auto" <?php if($this->session->userdata('add_by')=='Auto'){echo 'selected="selected"';}?>>Not Updated</option>
                    </select>                     
                  </p>
                </div> 
               
               <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All Date</option>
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
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
                <?= form_close();?>
              <?= form_open('admin/billing/gstreport',['target'=>'_blank'])?>
                     <input type="hidden" name="condition" value="<?= $condition;?>">
                     <input type="hidden" name="table" value="b2b_billing">
                     <button class="btn btn-default pull-right" style="margin-bottom: 12px; margin-left: 10px" type="submit"><i class="fa fa-download"></i> GST Data</button>
                  <?= form_close();?>
                 <?= form_open('admin/billing/report',['target'=>'_blank'])?>
                     <input type="hidden" name="condition" value="<?= $condition;?>">
                     <input type="hidden" name="table" value="b2b_billing">
                     <button class="btn btn-default pull-right" style="margin-bottom: 12px" type="submit"><i class="fa fa-download"></i> All Data</button>
                  <?= form_close();?>   
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
                 <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 98%;"  id="example">
                  <thead>
                      <tr>
                         <th><input type="checkbox" name="select-all" id="select-all" /></th>
                         <th>UserId</th> 
                         <th>Due </th> 
                         <th>Date </th>
                         <th>Invoice No </th>                          
                         <th>Invoice Value</th> 
                         <th>TDS</th> 
                         <th>CN</th> 
                         <th>DN</th> 
                         <th>Paid</th> 
                         <th>Unpaid</th>
                         <th>Status</th>  
                         <th>Type</th>  
                         <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
               <?php 
               foreach ($invoice as $invoice){
               $log= $user($invoice->login_id);
               $cn = $credit($invoice->id);
               $dn = $debit($invoice->id);
               $tx = $tax($invoice->id);
               ?>
                <tr>
                    <td><input type="checkbox" name="inv_no" class="mani" id="inv_no" value="<?= $invoice->id;?>"></td>
                    <td><?php if(!empty($log)){ echo '<b>'.$log->username.'</b><br>'.$log->company.'<br>('.$log->wallet.') '; } else { echo 'NA';}?></td>
                    <td  width="13%"><?php  $due= (strtotime(date('Y-m-d')) - strtotime($invoice->due_date))/60/60/24;
                       if($invoice->status=='Unpaid' && $due>0){ echo '<span class="red" style="font-weight:600">'.$due.' Days Ago</span>';}?></td>
                    <td width="13%"><?= date('d M,Y',strtotime($invoice->end_date));?></td>
                    <td width="15%"><?= $invoice->title.$invoice->invoice_no;?></td>
                    <td width="14%"><?= number_format($invoice->amount,2);?></td>
                    <td width="13%"><?php if($tx){ echo number_format($tx,2); }?></td>
                    <td width="13%"><?php if($cn){ echo number_format($cn,2); }?></td>
                    <td width="13%"><?php if($dn){ echo number_format($dn,2); }?></td>
                    <td width="13%"><?= number_format($invoice->paid,2);?></td>
                    <td width="13%"><?= number_format($invoice->unpaid,2);?></td>
                    <td width="10%"><span class="status <?= $invoice->status;?>"><?= $invoice->status;?></span></td>
                     <td><?php if($invoice->live==0){echo '<span class="Inactive">Unlive</span>';} else if($invoice->live==2){echo '<span class="Inactive">Cancel</span>';}  else {echo '<span class="Active">Live</span>';}?></td>
                    <td>
                        <div class="dropdown ml-1">
                            <button class="dropbtn"><i class="fa fa-caret-down"></i></button>
                            <div class="dropdown-content">                                
                            <?php                              
                               echo anchor("admin/invoice/b2b_invoice_info/{$invoice->id}",'<i class="fa fa-eye"></i> View');
                              if(in_array("Add Billing", $GLOBALS['permission'])){   
                                echo anchor("admin/invoice/edit_invoice/{$invoice->id}",'<i class="fa fa-pencil"></i> Edit');
                                echo form_open('admin/invoice/b2b_delete',['onsubmit'=>'return validate(this);']),
                                form_hidden('id',$invoice->id),
                                form_button(['name'=>'submit','content'=>'&times; Cancel','type'=>'submit']),
                                form_close();
                                if($invoice->status=='Unpaid'){ echo '<a onclick="reminder('.$invoice->id.')" data-toggle="modal" data-target="#reminder" ><i class="fa fa-envelope"></i> Reminder</a>'; }
                             }?>
                            </div>
                        </div>                    
                     </td>                      
                </tr>  
               <?php }?>
                  </tbody>
              </table>
                <p class="pagination"><?php echo $links; ?></p>
                <button class="btn btn-warning mt-3 pull-right" onclick="goto()">Go To</button>
                <input type="hidden" id="url" value="<?= base_url('admin/invoice/b2b/');?>" > 
                <input type="text" name="count" class="form-control mt-3 pull-right" id="count" placeholder="Enter Page No" style="width:130px">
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
                <?php  if(in_array("Add Billing", $GLOBALS['permission'])){ ?>
                    <button class="btn btn-success" onclick="live_all()"> Live All</button> 
                    &nbsp;
                     <button class="btn btn-warning" onclick="update_all()"> Update All</button> 
                <?php }?>
            </div> 
        </div>
    </div>
      <div class="loader" id="loader"><img src="https://b2b.truxcargo.com/assets/images/loading.gif"></div>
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
    <div class="modal fade none-border" id="reminder">
     <div class="modal-dialog modal-md">
         <div class="modal-content" id="reminder1"> 
         </div>
     </div>
    </div> 
    <script type="text/javascript" language="javascript">
      function dateSearch(){
        $('#apply').css('display', 'block');
        var opt = $("#date option:selected").val();
        if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
        else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
      }
   
      function reminder(id){
         $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/admin/invoice/reminder',
                data: {[csrfName]: csrfHash,id:id},
                success:function(data) {
                    $('#reminder1').html(data);	 
                },
                error:function()    {
                    alert('fail');
                }
            });  
      }
      $('#select-all').click(function(event) {   
         if(this.checked) { $('.mani').each(function() { this.checked = true;   $('#footer').css('display', 'block'); }); }
         else { $('.mani').each(function() {this.checked = false; $('#footer').css('display', 'none');  });}
      });
       
      $('.mani').click(function(event) { 
           var fav = [];
           $.each($("input[name='inv_no']:checked"), function(){  
            fav.push($(this).val());});
           if(fav.length>0){$('#footer').css('display', 'block'); document.getElementById("al").innerHTML = fav.length+" Record Selected"; }
           else {$('#footer').css('display', 'none');}
      });
       
      function minus(source) {
           checkboxes = document.getElementsByName('inv_no');
           boxes = document.getElementsByName('select-all');
           for(var i=0, n=checkboxes.length;i<n;i++) { checkboxes[i].checked = false;}
           boxes[0].checked =false;
           $('#footer').css('display', 'none');
      }
       
      function live_all(){
           var fav = [];
           $.each($("input[name='inv_no']:checked"), function(){  fav.push($(this).val());});
           $.ajax({  
                url:"<?php echo base_url() ?>index.php/admin/invoice/live_all",   
                method:"POST",  
                data:{[csrfName]: csrfHash,id:fav}, 
                beforeSend: function() { $('#loader').css('display', 'block');   },
                success:function(data){  
                    $('#loader').css('display', 'none');
                    $('#success').modal({backdrop: 'static',keyboard: true,show: true});
                    $('#success-body').html(data); 
                }  
            });   
      }
      function update_all(){
           var fav = [];
           $.each($("input[name='inv_no']:checked"), function(){  fav.push($(this).val());});
           $.ajax({  
                url:"<?php echo base_url() ?>index.php/admin/invoice/update_all",   
                method:"POST",  
                data:{[csrfName]: csrfHash,id:fav}, 
                beforeSend: function() { $('#loader').css('display', 'block');   },
                success:function(data){  
                    $('#loader').css('display', 'none');
                    $('#success').modal({backdrop: 'static',keyboard: true,show: true});
                    $('#success-body').html(data); 
                }  
            });   
      }
  </script>
  