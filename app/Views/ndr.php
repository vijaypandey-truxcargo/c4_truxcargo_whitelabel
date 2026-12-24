<style>.weight-reconciliation-tabs .nav-link {padding:12px 44px;}
    .weight-reconciliation-tabs .nav-link.active { background: linear-gradient(90deg, #7939CC 0%, #4656A3 100%);box-shadow: 0px 4px 4px 0px rgba(121, 57, 204, 0.20);}
    #datatable_wrapper .my-3{ margin-top: 0 !important}
    .active .badge{background-color: #fff !important; color: #000;}
    .badge{ margin-left: 5px;  border-radius: 9px; background-color: #713dc6 !important} 
</style>
<div class="content-inner hlo container-fluid" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $page_title;?></h3>
        </div>    
    </div>
    <div class="row">
        <div class="col-sm-12 col-lg-12 mt-2">
            <ul  class="nav nav-pills mb-3 weight-reconciliation-tabs gap-5" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" href="#pills-open" role="tab" aria-selected="true">Open <span class="badge  bg-secondary"><?= sizeof($open);?></span> </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" href="#pills-pending" role="tab"
                        aria-selected="false">Pending <span class="badge  bg-secondary"><?= sizeof($pending);?></span> </a>
                </li>
            </ul> <div class="card">
                <div class="card-body p-0">
                    <div class="tab-content" id="pills-tabContent-2">
                        <div class="tab-pane fade show active" id="pills-open" role="tabpanel" aria-labelledby="pills-home-tab">
                            <div class="card-body">
                                <div class="w-100 p-1">
                                    <table id="datatable" class="table table-responsive" data-toggle="data-table">
                                        <thead>
                                     <tr> 
                                         <th width="15%">Date</th>
                                          <th>Tracking No</th>
                                          <th width="13%">Last Update</th> 
                                          <th>Reason</th>
                                          <th>Attempts </th> 
                                          <th width="10%">Mode </th> 
                                         <th width="17%"></th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     <?php foreach ($open as $key): ?>
                                     <tr class="">
                                         <td><?= date('d M Y',strtotime($key->date));?></td>    
                                        <td><?= $key->awb;?></td>
                                        <td  width="13%" ><?php $last= explode(')',$key->last); if(sizeof($last)>1){ echo $last[0].')<br>'.$last[1];} else { echo $key->last;}?></td>
                                        <td><?= $key->reason;?></td>
                                        <td style="text-align: center"><?= $key->count;?></td>                                        
                                        <td><?= $key->mode;?></td>
                                        <td><button class="btn btn-primary rounded-pill btn-dispute w-100" onclick="action(<?= $key->id;?>)" data-bs-toggle="modal"  data-bs-target="#reply"> Take action </button> </td>                                        
                                     </tr> 
                                      <?php endforeach;?>
                                 </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-pending" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <div class="card-body">
                                 <div class="w-100 p-1">
                                    <table id="datatable" class="table table-responsive" data-toggle="data-table">
                                    <thead>
                                     <tr> 
                                          <th>Tracking No</th>
                                          <th width="13%">Last Update</th> 
                                          <th>Reason</th>
                                          <th>Attempts </th> 
                                          <th width="10%">NDR Status </th> 
                                         <th width="17%">Remark</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     <?php foreach ($pending as $key): ?>
                                     <tr class="">
                                        <td><?= $key->awb;?></td>
                                         <td  width="13%" ><?php $last= explode(')',$key->last); if(sizeof($last)>1){ echo $last[0].')<br>'.$last[1];} else { echo $key->last;}?></td>
                                       <td><?= $key->reason;?></td>
                                        <td style="text-align: center"><?= $key->count;?></td>                                        
                                        <td><?= $key->comment;?></td>
                                        <td><?= $key->remark;?></td>                                     
                                      </tr> 
                                      <?php endforeach;?>
                                 </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 
    <div class="modal fade none-border " id="success">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header"></div>
            <div class="modal-body"> 
                <div class="row"><div class="col-md-12 text-center" id="success-body" style="color:green">  </div></div>                
            </div>
            <div class="modal-footer my-2">
                    <a href="<?= base_url("ndr")?>" class="btn btn-success m-auto lh-lg w-50 btn-green-gradient">Close</a>
                </div>
          </div>
        </div>
    </div>  
 <!-- Modal Reply -->
    
<div class="modal fade" id="reply" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-appoitment" id="reply1">   </div>
    </div>
</div> 
<script type="text/javascript" language="javascript">
    function action(id){
        $.ajax({
            type: "POST",
            url: '<?php echo base_url() ?>index.php/ndr/reply',
            data: {[csrfName]: csrfHash,id:id},
            success:function(data) { $('#reply1').html(data);	 },
            error:function(){ alert('fail'); }
        });  
    } 
    function submit(id){
        var status = $('#status').val();
        var comment = $('#comment').val(); 
        if(status=='Add Comment' && comment==''){document.getElementById("error").innerHTML= "Please Add Comment!";   }
        else if(status=='Reattempt' && comment==''){document.getElementById("error").innerHTML= "Please Add Consignee Contact No!";   }
         else if(status=='Reattempt' && comment.length!=10){document.getElementById("error").innerHTML= "Invalid Consignee Contact No!";   }
        else {
            $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php//ndr/submit',
                data: {[csrfName]: csrfHash,id:id,status:status,comment:comment},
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
    }
 </script>  
  