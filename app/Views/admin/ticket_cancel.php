
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Customer Support</h3>	  
	  <div class="clearfix"></div>
          <div class="row">
              <div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= esc($error_class,'attr');?>">
                      <strong><?= esc($error);?></strong>
                  </div>
                <?php endif;?>
              </div>
          </div>
          <div class="bs-example4" data-example-id="contextual-table">
              
              <div  class="custom-tab">	
                  <ul class="nav nav-tabs">
                      <li><a  href="<?= site_url('admin/support/ticket');?>" >Open</a></li>
                      <li><a href="<?= site_url('admin/support/pending');?>">Pending</a></li>
                      <li  class="active"><a href="<?= site_url('admin/support/cancel');?>">Cancel</a></li>
                      <li><a href="<?= site_url('admin/support/closed');?>">Closed</a></li>                      
                  </ul>
                  <div class="tab-content ">
                      <div class="tab-pane active" id="1">
                          <div class="col-lg-4"> 
                    <?= form_open('admin/support/cancel',['method'=>'get']); ?>
                  <p class="input-group">
                      <input type="text" class="form-control" name="search" value="<?= esc($search ?? ''); ?>" placeholder='Search By Ticket No' required="required">
                     <span class="input-group-btn">
                         <button type="submit" class="addon" name="submit">
                           <em class="fa fa-search"></em>
                        </button>
                     </span>
                  </p>
                  <?= form_close();?>
               </div> 
                          <table class="table table-responsive" id="support_table">
                                 <thead>
                                     <tr> 
                                          <th><input type="checkbox" name="select-all" id="select-all" /> </th>
                                         <th>Date</th>
                                         <th>Customer</th>
                                          <th>Ticket No</th>
                                          <th>Category</th> 
                                         <th>Sub Category</th>
                                         <th width="20%">Subject </th>  
                                          <th>Status</th>
                                          <th>Action</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     <?php foreach ($open as $data):?>
                                     <tr class="">
                                        <td><input type="checkbox" name="ticket" class="mani" id="ticket" value="<?= $data->id;?>"></td>
                                        <td><?= date('d M Y h:i',strtotime($data->date));?></td> 
                                        <td><?= $getName($data->login_id);?></td>
                                        <td><?= esc($data->tno); ?></td>
                                        <td><?= esc($data->category); ?></td>
                                        <td><?= esc($data->sub); ?></td>
                                        <td><?= esc($data->subject); ?></td>
                                        <td><b><?= esc($data->status); ?></b></td>
                                        <td>
                                            <a class="btn btn-primary"  href="<?= site_url("admin/support/reply_ticket/{$data->id}")?>"> <i class="fa fa-pencil-square-o"></i> Reply</a>
                                        <?php if(in_array("Add Support", $GLOBALS['permission'])){ ?>   <button class="btn btn-success" onclick="reply(<?= $data->id;?>)" data-toggle="modal" data-target="#reply"> Status</button> 
                                        <?php }?>
                                        </td>                                        
                                      </tr> 
                                      <?php endforeach;?>
                                 </tbody>
                             </table>
                          <?= $links; ?>
                      </div>
                       
                       
                  </div>
              </div>
          </div>
        </div>
 <div class="loader" id="loader"><img src="<?= base_url('assets/images/loading.gif');?>"></div>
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
        <div class="modal-content" id="reply1"> 
          
        </div>
    </div>
</div> 
 <div class="content-area-footer" id="footer">
            <div class="row">
                <div   class="col-lg-6 text-left">
                    <label  class="checked">
                        <i class="fa fa-minus-square-o red" style="font-size: 18px" onClick="minus(this)"></i>
                    </label>
                    <span class="red" id="al"> &nbsp; All Tickets Selected </span>
                </div>
                <div class="col-lg-6">
                    <button class="btn btn-default" style="margin-right: 10px;" id="pack" onclick="mark('Pending')"> Pending</button> 
                    <button class="btn btn-danger" onclick="mark('Closed')"> Closed</button>                       
                </div> 
            </div>
       </div> 
<script type="text/javascript" language="javascript">
  function reply(id){
    $.ajax({
                type: "POST",
                url: '<?= site_url('admin/support/reply') ?>',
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
  <script>  
 function submit(id){
     var status = $('#status').val();
    $.ajax({
                type: "POST",
                url: '<?= site_url('admin/support/submit') ?>',
                data: {[csrfName]: csrfHash,id:id,status:status},
                 beforeSend: function() {
                        $('#loader').css('display', 'block');
                      },
                success:function(data) {
                     $('#loader').css('display', 'none');
                   $('#success').modal('toggle');
                    $('#reply').modal('toggle');
                   document.getElementById("success-body").innerHTML= data; 
                },
                error:function()    {
                    alert('fail');
                }
            });  
 } 
 </script>  
 <script>
      $('#select-all').click(function(event) {   
        if(this.checked) {
            $('.mani').each(function() { this.checked = true;   $('#footer').css('display', 'block'); });
        }
        else {
            $('.mani').each(function() {this.checked = false; $('#footer').css('display', 'none');  });
        }
       });
       
       $('.mani').click(function(event) { 
           var fav = [];
           $.each($("input[name='ticket']:checked"), function(){  
               fav.push($(this).val());});
           if(fav.length>0){$('#footer').css('display', 'block'); document.getElementById("al").innerHTML = fav.length+" Ticket Selected"; }
           else {$('#footer').css('display', 'none');}
       });
       
       function minus(source) {
           checkboxes = document.getElementsByName('ticket');
           boxes = document.getElementsByName('select-all');
           for(var i=0, n=checkboxes.length;i<n;i++) { checkboxes[i].checked = false;}
           boxes[0].checked =false;
           $('#footer').css('display', 'none');
       }
       
       function mark(status){
           var fav = [];
           $.each($("input[name='ticket']:checked"), function(){  fav.push($(this).val());});
           $.ajax({  
                     url:"<?= site_url('admin/support/markall') ?>",   
                     method:"POST",  
                     data:{[csrfName]: csrfHash,id:fav,status:status}, 
                     beforeSend: function() {
                        $('#loader').css('display', 'block');
                      },
                     success:function(data){  
                          $('#loader').css('display', 'none');
                           $('#success').modal('toggle');
                          $('#success-body').html(data);                          
                     }  
                });   
      }
  </script>
     
<script>
$(document).ajaxComplete(function(event, xhr){
    var token = xhr.getResponseHeader('X-CSRF-Token');
    if (token) {
        csrfHash = token;
        $('input[type="hidden"]').filter(function(){return this.name === csrfName;}).val(token);
    }
    $('#loader').hide();
});
</script>
</div></div>