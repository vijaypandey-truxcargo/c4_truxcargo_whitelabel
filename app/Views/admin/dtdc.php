<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
          <h3 class="pull-left">DTDC LRs</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
              <?= form_open('admin/order/dtdc')?>
                <div class="col-lg-3">
                   <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if($this->session->userdata('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>  
                  </p>
                </div>
                <div class="col-lg-3"> 
                   <p class="input-group">
                      <input type="text" class="form-control" name="lr" value="<?= $this->session->userdata('lr');?>" placeholder="Search by LR No.">
                   </p>
                </div> 
                <div class="col-lg-3"> 
                   <p class="input-group">
                      <input type="text" class="form-control" name="dlr" value="<?= $this->session->userdata('dlr');?>" placeholder="Search by DTDC LR No.">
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
                    <input type="submit" name="apply" value="Apply" class="btn btn-warning">        
               </p>                  
            </div> 
          <?= form_close();?>  
              <div class="col-lg-12">
               <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
              <div class="clearfix"></div>
              <table class="table table-responsive" id="example">
                  <thead>
                      <tr>
                        <th> UserId</th>
                        <th>Date & Time</th>  
                        <th>LR</th>
                        <th>DTDC LR</th>                        
                        <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
               <?php foreach ($code as $code){ ?>
                    <tr class="">
                          <td><?= $user($code->login_id);?></td>
                          <td><?= date('d M, Y', strtotime($code->date));?></td>
                          <td><?= $code->lrnum;?></td> 
                          <td><?= $code->waybills;?></td>
                          <td>  <button class="btn btn-primary pull-left" onclick="update(<?= $code->id;?>)" data-toggle="modal" data-target="#reply"> <i class="fa fa-pencil-square"></i> </button> 
                          </td>                     
                      </tr>   
               <?php }?>
                  </tbody>
              </table>
                <p class="pagination"><?php echo $links; ?></p>
                </div>           
        </div>
        <div id="report_order" style="display: none"></div> 
        <div class="modal fade none-border" id="reply">
         <div class="modal-dialog">
            <form autocomplete="off" id="upload_form1" name="myForm1" method="post"> 
             <div class="modal-content" id="reply1"></div>
            </form>
         </div>
        </div> 
    <script> 
        function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
    function update(id){
      $.ajax({
        type: "POST",
        url: '<?php echo base_url() ?>index.php/admin/order/dtdc_update',
        data: {[csrfName]: csrfHash,id:id},
        success:function(data) {$('#reply1').html(data);  },
        error:function(){  alert('fail'); }
      });  
    } 
    
    $(document).ready(function(){  
        var invalidChars = /[&\%#;]/;
        $('#upload_form1').on('submit', function(e){ 
            e.preventDefault();
           $.ajax({  
                url:"<?php echo base_url()?>index.php/admin/order/dtdc_save",   
                method:"POST",  
                data:new FormData(this),  
                contentType: false,  
                cache: false,  
                processData:false,  
                beforeSend: function() { $('#loader').css('display', 'block');}, 
                success:function(data){ 
                    $('#loader').css('display', 'none');                            
                    if(data>0){
                        document.getElementById("reply1").innerHTML= "<p>Successfully Updated</option>";
                        location.reload();
                    }
                    else {document.getElementById("reply1").innerHTML= '<p>Failed</p>';}
                }  
            });  
             
        }); 
    }); 
    </script>   
 