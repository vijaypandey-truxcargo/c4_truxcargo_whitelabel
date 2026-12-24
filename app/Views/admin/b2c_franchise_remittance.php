<style>#example_paginate {  display: block; }</style>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">B2C Franchise Remittance</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
                  <?= form_open('admin/remittance/franchise_b2c');?>
                  <div class="col-lg-3">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($data['key'] as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if($this->session->userdata('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>   
                  </p>
                  </div> 
             <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All</option>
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
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
                     
                <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example">
                  <thead>
                      <tr> <th>S.No</th>
                              <th> UserId</th>    
                              <th>Number</th>  
                              <th>Settlement Date</th>
                              <th>Estimated Amount </th>
                              <th>Status</th> 
                              <th>Transaction ID</th>
                              <th>Reports</th>
                               <th>Update By</th>
                                <th>Update Date</th>
                              <th>Action</th>
                          </tr>
                  </thead>
                  <tbody>
               <?php  
               if(empty($data['count'])){ $count =0;} else {$count=$data['count'];}   foreach ($arr as $key){
               $amount = $cod($key->login_id,$key->start_date,$key->due_date);
               if(!empty($amount)){ $count++; ?>
                      <tr class="">
                          <th><?= $count;?></th>
                          <td><?= $user($key->login_id);?></td>
                          <td><a style="color: #007bff;" href="<?= base_url("admin/remittance/info_b2c/{$key->id}")?>" >RR<?= $key->rnumber;?> </a></td>
                          <td><?= date('d M, Y', strtotime("1 days $key->due_date"));?></td>
                          <td><i class="fa fa-inr"></i> <?= number_format($amount,2);?></td>
                          <td><?= $key->status;?></td>
                          <td><?= $key->transaction;?></td>
                          <td><?= $key->user;?></td>
                          <td><?php if(!empty($key->udate)){ echo date('d M, Y h:i a', strtotime("$key->udate")); }?></td>
                          <td><button class="btn btn-default" onclick="remittance(<?= $key->id;?>)"><i class="fa fa-download"></i></button></td> 
                          <td>  <?php if(in_array("Add Remittance", $GLOBALS['permission'])) {?>  <button class="btn btn-primary pull-left" onclick="update(<?= $key->id;?>)" data-toggle="modal" data-target="#reply"> <i class="fa fa-pencil-square"></i> Update</button> <?php }?></td>                     
                      </tr>   
               <?php }}?>
                  </tbody>
              </table>
               
          </div>
        </div>
        <div id="report_order" style="display: none"></div> 
        <div class="modal fade none-border" id="reply">
    <div class="modal-dialog">
        <div class="modal-content" id="reply1"> 
        </div>
    </div>
</div> 
  <script>
 function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
 <script>
    function remittance(id){
      $.ajax({  
        url:"<?php echo base_url() ?>index.php/admin/remittance/report_b2c",   
        method:"POST",  
        data:{[csrfName]: csrfHash,id:id}, 
        beforeSend: function() {
           $('#loader').css('display', 'block');
        },
        success:function(data){  
           $('#loader').css('display', 'none');
           $('#report_order').html(data);                          
        }  
      });   
   }
</script>  
<script type="text/javascript" language="javascript">
  function update(id){
    $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/admin/remittance/update_b2c',
                data: {[csrfName]: csrfHash,id:id},
                success:function(data) {
                    $('#reply1').html(data);	 
                },
                error:function()    {
                    alert('fail');
                }
            });  
 }      
  </script>
 