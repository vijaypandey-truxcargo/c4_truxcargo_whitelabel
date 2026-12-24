<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">All B2C Warehouse</h3>
 	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
               <form method='post' action="<?= base_url() ?>admin/orderb2c/warehouse">
                       <input type="hidden" name="<?= $this->security->get_csrf_token_name();?>" value="<?= $this->security->get_csrf_hash();?>" />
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
              <div class="col-lg-4">
                <p class="input-group">
                      <input type="text" class="form-control" id="customer" name="customer" value="<?= $this->session->userdata('customer');?>"  placeholder="Search by Warehouse, Customer Name, Phone no">
             </p>
            </div>
                       <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
               </form>
            <button class="btn btn-default" onclick="warehouse('warehouse','b2c')"><i class="fa fa-download"></i> All Data</button>

              <div class="clearfix"></div>
              
              <table class="table table-responsive" style="margin-top: 40px" id="example">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Member Details</th> 
                          <th>Pickup Point</th> 
                          <th>City</th>
                          <th>Contact person </th>
                          <th>Contact email</th> 
                          <th>Contact No</th> 
                          <th>ACTION</th>     
                       </tr>
                  </thead>
                  <tbody>
          <?php 
               if(empty($count)){ $count =0;} else {$count=$count;}   foreach ($code as $key):   $count++;?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $detail($key->login_id); ?></td>
                         <td><?= $key->nickname;?></td>
                         <td><?= $key->city;?></td>
                         <td><?= $key->name;?></td>
                         <td><?= $key->email;?></td> 
                         <td><?= $key->phone;?></td> 
                         <td><button class="btn btn-default" onclick="show(<?= $key->id;?>)" data-toggle="modal" data-target="#show"> <i class="fa fa-eye"></i> DETAILS</button> </td>                                        
                       </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
        
         <div class="modal fade none-border" id="show">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="show1"> 
        </div>
    </div>
</div>    
         <div id="report_order" style="display: none"></div>
  <script type="text/javascript" language="javascript">
 function show(id){
    $.ajax({
                type: "POST",
                url: '<?php echo base_url() ?>index.php/admin/orderb2c/show_warehouse',
                data: {[csrfName]: csrfHash,id:id},
                success:function(data) {
                    $('#show1').html(data);	 
                },
                error:function()    {
                    alert('fail');
                }
            });  
      }      
  </script>
  <script>
    function warehouse(table,panel){
      $.ajax({  
        url:"<?php echo base_url() ?>index.php/admin/order/report_warehouse",   
        method:"POST",  
        data:{[csrfName]: csrfHash,table:table,panel:panel},      
        success:function(data){  
            $('#report_order').html(data);                          
        }  
      });   
   }
</script>    