<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
          <h3 class="pull-left"><?= $page_title;?></h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
              <?= form_open('admin/remittance/cod_request')?>
            <div class="col-lg-3">
                 <p class="input-group">
                   <select class="form-control" name="login_id">
                      <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                      <?php foreach ($res as $team){ ?>
                      <option value="<?= $team->id;?>" <?php if($this->session->userdata('login_id')==$team->id){echo 'selected="selected"';}?>><?= $team->username;?> </option>
                      <?php }?>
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
                        <th>UserId</th>
                        <th>Date</th>  
                        <th>Previous Plan</th>
                        <th>Requested Plan</th>
                        <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
               <?php foreach ($key as $key){ $u =  $user($key->login_id); ?>
                    <tr class="">
                          <td><?= '<b>'.$u->username.'</b><br>'.$u->first.' '.$u->last;?></td>
                          <td><?= date('d M, Y', strtotime($key->date));?></td>
                          <td><?= $u->cod_plan;?></td> 
                          <td><?= $key->plan;?></td>
                          <td><button class="btn btn-success pull-left ml-1" onclick="reply(<?= $key->id;?>)" data-toggle="modal" data-target="#reply"> <i class="fa fa-eye"></i> </button></td>                     
                      </tr>   
               <?php }?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>           
        </div>
        <div class="modal fade none-border" id="reply">
         <div class="modal-dialog">
            <form autocomplete="off" id="upload_form1" name="myForm1" method="post"> 
             <div class="modal-content" id="reply1"></div>
            </form>
         </div>
        </div> 
        <div class="modal fade none-border" id="warehouse" style="background: rgb(0 0 0 / 51%);">
          <div class="modal-dialog modal-sm">
           <div class="modal-content">           
              <div class="modal-body text-center">
                <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group mt-4">
                            <h6 class="control-label mt-4 text-bold mb-4" id="cmsg"> </h6>                            
                         </div>
                    </div>
                </div>    
              </div>
              <div class="modal-footer">                
                    <a href="<?= base_url('admin/remittance/cod_request');?>" class="btn btn-danger" >OK</a>    
              </div>
           </div> 
         </div>
        </div>
    <script>
    function reply(id){
      $.ajax({
        type: "POST",
        url: '<?php echo base_url() ?>index.php/admin/remittance/cod_status',
        data: {[csrfName]: csrfHash,id:id},
        success:function(data) {$('#reply1').html(data);  },
        error:function(){  alert('fail'); }
      });  
    } 
  
    $(document).ready(function(){  
        $('#upload_form1').on('submit', function(e){ 
           e.preventDefault();
           $.ajax({  
                url:"<?php echo base_url()?>index.php/admin/remittance/update_request",   
                method:"POST",  
                data:new FormData(this),  
                contentType: false,  
                cache: false,  
                processData:false,  
                beforeSend: function() { $('#loader').css('display', 'block');}, 
                success:function(data){ 
                    $('#loader').css('display', 'none'); 
                    $('#reply').css('display', 'none'); 
                    $("#warehouse").modal('show');
                     document.getElementById("cmsg").innerHTML= data;
                }  
            });               
        }); 
    }); 
    </script>   
 