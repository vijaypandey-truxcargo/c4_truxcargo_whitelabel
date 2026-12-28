<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Bluedart Pickup </h3>
 	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
            <?= form_open('admin/order/bluedart');?><?= csrf_field() ?>
                 <div class="col-lg-3">
                   <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id'] ?? '')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                            <!--<option value="<?php echo $key->id;?>" <?php if(($filters['login_id'] ?? '')==$key->id){echo 'selected="selected"';}?>><?= esc($key->first.' '.$key->last.' ('.$key->username.' - '.$key->code.')'); ?> </option>-->
                          <option value="<?php echo $key->id;?>" <?php if(($filters['login_id'] ?? '')==$key->id){echo 'selected="selected"';}?>><?= esc($key->first.' '.$key->last.' ('.$key->code.')'); ?> </option>
                         <?php }?>
                      </select>                     
                  </p>
                </div> 
                
              
              <div class="col-lg-3"> 
                  <p class="input-group">
                      <input type="text" class="form-control" id="pick" name="pick" value="<?= ($filters['pick'] ?? '');?>" placeholder="Search by LR No">
                  </p>
                </div> 
            <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option>Select Date</option>
                          <option value="All" <?php if(($filters['date'] ?? '')=='All'){echo 'selected="selected"';}?>>All</option>
                          <option value="Today" <?php if(($filters['date'] ?? '')=='Today'){echo 'selected="selected"';}?>>Today</option>
                          <option value="Yesterday" <?php if(($filters['date'] ?? '')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                          <option value="7 Days" <?php if(($filters['date'] ?? '')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                          <option value="30 Days" <?php if(($filters['date'] ?? '')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                          <option value="This Month" <?php if(($filters['date'] ?? '')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                          <option value="Last Month" <?php if(($filters['date'] ?? '')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                          <option value="Custom Range" <?php if(($filters['date'] ?? '')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                      </select>                     
                  </p>
                  </div> 
                      
                 <div class="col-lg-3" id="show" style="display:<?php if(($filters['date1'] ?? '')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date1" class="form-control" value="<?= ($filters['date1'] ?? '');?>">        
                  </p>
                </div>
                  <div class="col-lg-3" id="show1" style="display:<?php if(($filters['date2'] ?? '')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= ($filters['date2'] ?? '');?>">        
                  </p>
                  </div>
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">
                      <a href="<?= site_url('admin/order/bluedart/all'); ?>" class="btn btn-default" style="margin-left: 8px;">Reset</a>
                  </p>
                  </div>        
               <?= form_close();?>
             
               <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
              <div class="clearfix"></div>
              <table class="table table-responsive" style="margin-top: 40px" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Member Details</th> 
                          <th>LR No</th> 
                          <th>Request Date</th>
                          <th>Contact Info </th>
                          <th>Pickup Address </th>
                          <th>Package</th> 
                          <th>Action</th>
                       </tr>
                  </thead>
                  <tbody>
          <?php foreach ($code as $data):   $count++; $pick = $point($data->pickup);?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                         <td><?= $detail($data->login_id); ?></td>
                         <td><?= $data->lrnum;?></td>
                          <td><?= date('d M, Y', strtotime($data->date));?></td>
                          
                          <td width="20%"><?= $pick->name;?><br><?= $pick->phone;?></td>
                          <td><?= $pick->address;?>-<?= $pick->pincode;?></td>
                          <td><?= $data->qty;?></td>
                          <td> <button class="btn btn-default " onclick="show(<?= $data->id;?>)" data-toggle="modal" data-target="#showw"> <i class="fa fa-pencil"></i> Update</button> 
                             </td> 
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <?= $links; ?>
          </div>
        </div>
        <div class="clearfix"></div>
      <div class="loader" id="loader"><img src="<?= base_url('assets/images/loading.gif');?>"></div>
     <div class="modal fade none-border" id="showw">
         <div class="modal-dialog modal-lg">
             <div class="modal-content" id="show2">   </div>
         </div>
     </div>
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
             
  <script>
 function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
 
 <script type="text/javascript" language="javascript">
    function show(id){
    $.ajax({
                type: "POST",
                url: '<?= site_url('admin/order/show_pickup') ?>',
                data: {[csrfName]: csrfHash,id:id},
                success:function(data) {
                    $('#show2').html(data);	 
                },
                error:function()    {
                    alert('fail');
                }
            });  
      } 
       function check_pick(){
           var status = $('#status').val();
           if (status === 'Picked'){  $('#addmore').css('display', 'block'); } 
           else { $('#addmore').css('display', 'none');}
     
            if (status === 'Not_Picked'){ $('#reason').css('display', 'block');}
            else {$('#reason').css('display', 'none');}
      }  
    
 function submit(id){
     var status = $('#status').val();
     var detail = $('#detail').val();
      var lr = $('#lr').val();
     var s=1; 
     if (status === 'Not_Picked' && detail===''){ s=0;}
     else {s=1;}
     if(s===0){document.getElementById("rerror").innerHTML= "Please enter the reason!";}
     else{ document.getElementById("rerror").innerHTML= "";
        $.ajax({
                type: "POST",
                url: '<?= site_url('admin/order/submit') ?>',
                data: {[csrfName]: csrfHash,id:id,status:status,detail:detail,lr:lr},
                 beforeSend: function() { $('#loader').css('display', 'block');  },
                success:function(data) {
                    $('#loader').css('display', 'none');
                    $('#showw').modal('toggle');
                    $('#success').modal('toggle');
                    $('#success-body').html(data);
                },
                error:function(){ alert('fail');}
            }); 
      }    
 } 
 
  </script>
  
 
<script>
$(function() {
    $('select[name="login_id"]').select2({width:'100%'});
    $(document).ajaxComplete(function(event,xhr) {
        var token=xhr.getResponseHeader('X-CSRF-Token');
        if(token) {
            csrfHash=token;
            $('input[type="hidden"]').filter(function(){return this.name===csrfName;}).val(token);
        }
    });
});
</script>