<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
          <h3 class="pull-left">Training Slots</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
              <?= form_open('admin/info/training')?>
            <div class="col-lg-3">
                 <p class="input-group">
                   <select class="form-control" name="emp">
                      <option value="All" <?php if($this->session->userdata('emp')=='All'){echo 'selected="selected"';}?>>All Members</option>
                      <?php foreach ($team as $team){ ?>
                      <option value="<?= $team->userName;?>" <?php if($this->session->userdata('emp')==$team->userName){echo 'selected="selected"';}?>><?php echo $team->userName;?> </option>
                      <?php }?>
                   </select>   
                 </p>
            </div> 
            
               
            <div class="col-lg-3">
                <p class="input-group">  
                    <select class="form-control" name="status" >
                        <option value="All" <?php if($this->session->userdata('status')=='All'){echo 'selected="selected"';}?>>All</option>
                        <option value="Open" <?php if($this->session->userdata('status')=='Open'){echo 'selected="selected"';}?>>Open</option>
                        <option value="Processing" <?php if($this->session->userdata('status')=='Processing'){echo 'selected="selected"';}?>>Processing</option>
                        <option value="Completed" <?php if($this->session->userdata('status')=='Completed'){echo 'selected="selected"';}?>>Completed</option>
                        </select>                     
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
                        <th>Note</th>
                        <th>Msg To Client </th>
                        <th>Remark </th>
                        <th>Status</th> 
                        <th>EMP</th>  
                        <th>Update By</th> 
                        <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
               <?php foreach ($key as $key){ ?>
                    <tr class="">
                          <td><?= $user($key->login_id);?></td>
                          <td><?= date('d M, Y', strtotime($key->date));?><br><?= $key->time;?></td>
                          <td><?= $key->note;?></td> 
                          <td><?= $key->msg;?></td>
                          <td><?= $key->remark;?></td>                           
                          <td><?= $key->status;?></td>  
                          <td><?= $key->emp;?></td>
                           <td><?= $key->add_by;?><br><?= date('d M, Y h:i A', strtotime($key->udate));?></td>
                          <td><?php if($key->status!='Completed' && in_array("Update Training", $GLOBALS['permission'])) {?>  <button class="btn btn-primary pull-left" onclick="update(<?= $key->id;?>)" data-toggle="modal" data-target="#reply"> <i class="fa fa-pencil-square"></i> </button> <?php }?>
                              <?php if($key->status!='Completed' && $key->emp==$this->session->userdata('admin_user')->userName) {?><button class="btn btn-success pull-left ml-1" onclick="reply(<?= $key->id;?>)" data-toggle="modal" data-target="#reply"> <i class="fa fa-eye"></i> </button><?php }?>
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
    function update(id){
      $.ajax({
        type: "POST",
        url: '<?php echo base_url() ?>index.php/admin/info/update',
        data: {[csrfName]: csrfHash,id:id},
        success:function(data) {$('#reply1').html(data);  },
        error:function(){  alert('fail'); }
      });  
    } 
    function reply(id){
      $.ajax({
        type: "POST",
        url: '<?php echo base_url() ?>index.php/admin/info/reply',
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
                url:"<?php echo base_url()?>index.php/admin/info/save",   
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
 