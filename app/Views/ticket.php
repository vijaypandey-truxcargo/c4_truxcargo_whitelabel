<style>
.weight-reconciliation-tabs .nav-link {
    padding: 14px 44px;
}

.weight-reconciliation-tabs .nav-link.active {
    background: linear-gradient(90deg, #7939CC 0%, #4656A3 100%);
    box-shadow: 0px 4px 4px 0px rgba(121, 57, 204, 0.20);
}
</style>
<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3>Support Ticket</h3>
        </div>
        <div>
           <button class="btn btn-success btn-appoint rounded-pill" type="button" data-bs-toggle="modal" data-bs-target="#request"><i class="fa fa-plus"></i> New Request</button>           
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12 col-lg-12">
            <ul class="nav nav-pills mb-3  weight-reconciliation-tabs gap-5" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" href="#pills-open" role="tab"
                        aria-selected="true">Open  </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" href="#pills-pending" role="tab"
                        aria-selected="false">Pending  </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pills-closed-tab" data-bs-toggle="pill" href="#pills-closed" role="tab"
                        aria-selected="false">Closed </a>
                </li>
            </ul>
            <div class="card">
                <div class="card-body" style="padding: 0" ;>
                    <div class="tab-content" id="pills-tabContent-2">
                        <div class="tab-pane fade show active" id="pills-open" role="tabpanel" aria-labelledby="pills-home-tab">
                            <div class="card-body">
                                <div class="table-responsive border rounded">
                                    <table id="datatable" class="table " data-toggle="data-table">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Ticket ID</th>
                                                <th>Category </th>
                                                <th>Subject</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($open as $data): ?>
                                     <tr class="">
                                         <td><?= date('d M Y h:i A',strtotime($data->date));?></td>
                                        <td><?= $data->tno;?></td>
                                        <td><?= $data->category;?></td>
                                        <td><?= $data->subject;?></td>
                                        <td><a class="btn btn-primary rounded-pill btn-dispute w-100" href="<?= base_url("support/reply/{$data->id}")?>" > <i class="fa fa-eye"></i> View </a></td>                                        
                                      </tr> 
                                      <?php endforeach;?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-pending" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <div class="card-body">
                                <div class="table-responsive border rounded">
                                    <table id="datatable" class="table " data-toggle="data-table">
                                        <thead>
                                            <tr>
                                                <th>DATE</th>
                                                <th>Ticket ID</th>
                                                <th>Category </th>
                                                <th>Subject</th>
                                                <th>Action</th>


                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($pending as $data): ?>
                                     <tr class="">
                                         <td><?= date('d M Y h:i A',strtotime($data->date));?></td>
                                        <td><?= $data->tno;?></td>
                                        <td><?= $data->category;?></td>
                                        <td><?= $data->subject;?></td>
                                        <td><a class="btn btn-primary rounded-pill btn-dispute w-100" href="<?= base_url("support/reply/{$data->id}")?>" > <i class="fa fa-eye"></i> View </a></td>                                        
                                      </tr> 
                                      <?php endforeach;?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-closed" role="tabpanel" aria-labelledby="pills-closed-tab">
                            <div class="card-body">

                                <div class="table-responsive border rounded">
                                    <table id="datatable" class="table " data-toggle="data-table">
                                          <thead>
                                     <tr> 
                                         <th>Date</th>
                                          <th>TICKET ID</th>                                         
                                         <th>CATEGORY</th>
                                         <th>SUBJECT </th>
                                         <th>Rating </th>
                                           <th>ACTION</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     <?php foreach ($closed as $data): ?>
                                     <tr class="">
                                         <td><?= date('d M Y h:i A',strtotime($data->date));?></td>
                                        <td><?= $data->tno;?></td>
                                        <td><?= $data->category;?></td>
                                        <td><?= $data->subject;?></td>
                                        <td><?php if(!empty($data->rating)){?><img src="<?= base_url().'assets/images/'.$data->rating.'.png'; ?>" width="50"><?php }?></td>
                                        <td><a class="btn btn-primary rounded-pill btn-dispute w-100" href="<?= base_url("support/reply/{$data->id}")?>" > <i class="fa fa-eye"></i> View</a></td>                                        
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
  
   <!-- Modal Ticket -->
<div class="modal fade none-border" id="request">

    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-appoitment">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalCenterTitle"><b>Create New Request</b></h4>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
             <?= form_open_multipart('',['autocomplete'=>'off','id'=>'upload_form','name'=>'myForm','class'=>'rate_form'])?>    
                 <div class="modal-body"> 
                    <div class="row">                                        
                      <div class="col-md-12">
                        <div class="form-group">
                            <select class="form-control form-select" name="category" id="category" required="required">
                                <option value="">Select Issue Category</option>
                                <?php foreach ($category as $key):?>
                                <option value="<?= $key->title;?>"><?= $key->title;?></option> 
                                <?php endforeach;?>
                               <option value="Other">Other</option>  
                            </select>
                            <span class='alert-danger' id='error'></span>
                        </div> 
                        <div class="form-group">  
                            <select class="form-control form-select" name="sub" id="sub" required="required">
                                <option value="">Select Issue Sub-Category</option>                               
                            </select>
                        </div>    
                        <div class="form-group">  
                            <input type="text" class="form-control" placeholder="Please Enter Subject" name="subject" id="subject" required="required">
                        </div>
                        <div class="form-group">  
                            <textarea class="form-control" rows="8" style="height: inherit"  placeholder="Please Enter Description" name="detail" id="detail" required="required"></textarea>
                        </div>   
                        <div class="form-group">
                            <input type="file" name="image" class="form-control" id="image">  <small>(Max size: 100KB)</small>
                            <span class='alert-danger mt-10' id='error1'></span>
                        </div>
                      </div>
                    </div> 
                 </div>
            <div class="modal-footer">                
                <input type="submit" id="submit" value="Submit" class="btn btn-success btn-green-gradient lh-lg w-100">
            </div>
           <?= form_close();?> 
        </div>
    </div>
</div>
<div class="modal fade none-border" id="success" style="background: rgb(0 0 0 / 51%);">
    <div class="modal-dialog modal-sm" id="success-body"></div>
</div>  

<script type="text/javascript" language="javascript">
    $(document).ready(function(){
        $("#category").change(function(e){
            e.preventDefault();
            var category = $("#category").val();
            if(category==''){ document.getElementById("error").innerHTML= "Select Issue Category!"; return false;  }
            else {document.getElementById("error").innerHTML= "";                
            $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/support/sub_category',
                data: {[csrfName]: csrfHash,category:category},
                success:function(data) {
                    $('#sub').html(data);	 
                },
                error:function(){ alert('Not Find');  }
            });
            }
        });
    });
 $(document).ready(function(){  
      $('#upload_form').on('submit', function(e){  
           e.preventDefault();              
          if( document.myForm.category.value == "" ) { document.getElementById("error1").innerHTML= "Please Select Issue Category!";  return false;  } 
          else if(document.myForm.sub.value == "" ){ document.getElementById("error1").innerHTML= "Please Select Issue Sub Category !"; return false;  } 
          else if(document.myForm.subject.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter Subject !"; return false;  } 
          else if(document.myForm.detail.value == "" ){ document.getElementById("error1").innerHTML= "Please Enter Description !"; return false;  } 
          else {document.getElementById("error1").innerHTML= "";      
                $.ajax({  
                     url:"<?php echo base_url() ?>index.php/support/submit",   
                     method:"POST",  
                     data:new FormData(this),  
                     contentType: false,  
                     cache: false,  
                     processData:false,  
                     beforeSend: function() {
                         $('#request').modal('hide');
                       $('#loader').css('display', 'block');
                        $('#request').css('display', 'none');
                      }, 
                     success:function(data){ 
                         $('#loader').css('display', 'none');
                         $("#success").modal('show');
                         document.getElementById("success-body").innerHTML= data;
                     }   
                });  
           }  
      });  
 });  
 </script>  
  