<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title;?></h3>	  
	  <div class="clearfix"></div>
          <div class="row">
              <div class="col-lg-12">
          <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
          </div>
          <div class="bs-example4" data-example-id="contextual-table" style="overflow-x: scroll;  width: 96%;">              
              <div  class="custom-tab">	
                  <ul class="nav nav-tabs">
                      <li class="<?php if($this->router->fetch_method()=='index'){echo 'active';}?>"><a  href="<?= base_url('admin/ndr/');?>" >Open</a></li>
                      <li class="<?php if($this->router->fetch_method()=='pending'){echo 'active';}?>"><a href="<?= base_url('admin/ndr/pending');?>">Pending</a></li>                   
                  </ul>
                  <div class="tab-content ">
                      <div class="tab-pane active" id="1">
                          <div class="col-lg-12"> 
                    <?= form_open('admin/ndr/'.$this->router->fetch_method());?>
              <div class="col-lg-3">
                  <p class="input-group">
                      <select class="form-control" name="login_id" >
                          <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if($this->session->userdata('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>   
                   </p>
                </div> 
              
              <div class="col-lg-3"> 
                 <p class="input-group">
                     <input type="text" class="form-control" id="lrn" name="lrn" value="<?= set_value('lrn');?>" placeholder="Search by AWB No.">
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
               </div>
                <table class="table table-responsive" id="example">
                    <thead>
                        <tr> 
                            <th width="15%">Date </th> 
                            <th>UserId</th>
                            <th>Tracking No</th>
                            <th>Last Update</th> 
                            <th>Reason</th>
                            <th width="10%">Attempts </th> 
                            <th width="10%">Panel </th> 
                            <th width="10%">Payment Mode </th> 
                            <th width="10%">Client Action </th> 
                            <th width="10%">Remark </th> 
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($res as $key):?>
                        <tr class="">
                            <td><?= date('d M Y',strtotime($key->date));?></td>     
                             <td><?= $user($key->login_id);?></td>
                             <td><?= $key->awb;?></td>
                             <td width="13%" ><?php $last= explode(')',$key->last); echo $last[0].')<br>'.$last[1]?></td>
                             <td width="15%" ><?= $key->reason;?></td>
                             <td style="text-align: center"><?= $key->count;?></td>
                             <td><?= $key->panel;?></td>
                             <td><?= $key->mode;?></td>
                             <td><?= $key->comment;?></td>  
                             <td><?= $key->remark;?></td>
                             <td width="15%">
                                <button class="btn btn-success" onclick="reply(<?= $key->id;?>)" data-toggle="modal" data-target="#reply"> Update</button> 
                             </td>  
                        </tr> 
                    <?php endforeach;?>
                    </tbody>
                </table>
                <p class="pagination"><?php echo $links; ?></p>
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
          <div class="modal-content" id="reply1">   </div>
        </div>
    </div> 
  
<script type="text/javascript" language="javascript">
    function reply(id){
        $.ajax({
            type: "POST",
            url: '<?php echo base_url() ?>index.php/admin/ndr/reply',
            data: {[csrfName]: csrfHash,id:id},
            success:function(data) { $('#reply1').html(data);	 },
            error:function(){ alert('fail'); }
        });  
    }   
    function submit(id){
        var status = $('#status').val();
        var remark = $('#remark').val(); 
        $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/admin/ndr/submit',
                data: {[csrfName]: csrfHash,id:id,status:status,remark:remark},
                 beforeSend: function() { $('#loader').css('display', 'block'); },
                success:function(data) {
                    $('#loader').css('display', 'none');
                    $('#success').modal('toggle');
                    $('#reply').modal('toggle');
                   document.getElementById("success-body").innerHTML= data; 
                },
                error:function(){  alert('fail');  }
            });  
    }   
 </script>  