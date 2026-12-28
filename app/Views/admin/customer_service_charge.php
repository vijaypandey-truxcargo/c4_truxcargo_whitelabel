<script>
   function validate(form) {
       return confirm('Do you really want to delete this record ?');
   }
</script>
<div class="master-page clearfix">
   <div class="col-md-12 graphs">
      <div class="xs">
         <div style="margin-bottom:15px; width:100%; display:flex; justify-content:space-between; align-items:center;">
            <h3 style="margin:0;">Customer Service Charge List</h3>
            <div style="display:flex; align-items:center; gap:10px;">
               <?php if (in_array("Add Customer Service", $GLOBALS['permission'])): ?>
                  <?= anchor('admin/CustomerServiceCharge/add','New Customer Service Charge',['class'=>'btn btn-danger']); ?>
               <?php endif; ?>
               <?php if (in_array("Import Customer Service", $GLOBALS['permission'])): ?>
               <button id="exportSampleBtn" class="btn btn-success">Download Sample</button>
               <?= form_open_multipart('admin/CustomerServiceCharge/import',['style'=>'display:flex; align-items:center; gap:10px; margin:0;']); ?><?= csrf_field() ?>
               <input type="file" name="file" class="form-control" style="max-width:200px;">
               <input type="submit" name="importSubmit" class="btn btn-success" value="IMPORT">
                 <?php endif; ?>
                  <?php if (in_array("Export Customer Service", $GLOBALS['permission'])): ?>
               <button id="exportBtn" type="button" class="btn btn-success">Export All</button>
                <?php endif; ?>
               <?= form_close(); ?>
            </div>
         </div>
         <div class="col-lg-12">
            <?php 
               $error=session()->getFlashdata('error');
               $error_class=session()->getFlashdata('error_class');
               if($error):?>
            <div class="alert alert-dismissible <?= esc($error_class) ?>">
               <strong><?= nl2br(esc(strip_tags(str_ireplace(['<br>', '<br/>', '<br />'], "\n", (string) $error)))) ?></strong>
            </div>
            <?php endif;?>
         </div>
         <?= form_open('admin/CustomerServiceCharge/index'); ?><?= csrf_field() ?>
         <div class="row" style="margin-bottom:15px;">
            <div class="col-md-2">
               <label>Customer</label>
               <input type="text" name="customer_name" class="form-control" placeholder="Search customer" value="<?= esc($selected_customer ?? '') ?>">
            </div>
            <div class="col-md-2">
               <label>Service</label>
               <input type="text" name="service_name" class="form-control" placeholder="Search service" value="<?= esc($selected_service ?? '') ?>">
            </div>
            <div class="col-md-2">
               <label>Vendor</label>
               <input type="text" name="vendor_name" class="form-control" placeholder="Search vendor" value="<?= esc($selected_vendor ?? '') ?>">
            </div>
            <div class="col-md-2">
               <label>Status</label>
               <select name="status" class="form-control">
                  <option value="All">All</option>
                  <option value="1" <?= ($selected_status=="1")?'selected':'' ?>>Active</option>
                  <option value="0" <?= ($selected_status=="0")?'selected':'' ?>>Inactive</option>
               </select>
            </div>
            <div class="col-md-2" style="margin-top:23px;">
               <input type="submit" name="apply" value="Apply" class="btn btn-primary" style="width:100%;">
            </div>
            <div class="col-md-2" style="margin-top:23px;">
               <button type="submit" name="reset" value="1" class="btn btn-default" style="width:100%;">Reset</button>
            </div>
         </div>
         <?= form_close(); ?>
         <div class="bs-example4">
            <table class="table table-responsive table-bordered" id="example">
               <thead>
                  <tr>
                     <th>Sr.No.</th>
                     <th>Customer</th>
                     <th>Service</th>
                     <th>Vendor</th>
                     <th>Fuel Surcharge (%)</th>
                     <th>Status</th>
                     <th>Created At</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php if(empty($code)): ?>
                  <tr>
                     <td colspan="8" class="text-center text-danger"><b>No Data Found</b></td>
                  </tr>
                  <?php else: ?>
                  <?php if(empty($count)) $count=0; ?>
                  <?php foreach($code as $row): $count++; ?>
                  <tr>
                     <?php
                        $names = [];
                        $i=1;
                        
                        if(!empty($row->customer_id)){
                        
                        $ids = explode(',', $row->customer_id);
                        
                        foreach($ids as $cid){
                        
                        $customer = $supportModel->find('registration',trim($cid));
                        
                        if($customer){
                        $names[]=[
                        'no'=>$i++,
                        'name'=>$customer->first.' '.$customer->last
                        ];
                        }
                        
                        }
                        
                        }
                        
                        if(empty($names)){
                        $names[]=[
                        'no'=>1,
                        'name'=>'<b>Default Customer</b>'
                        ];
                        }
                        
                        $total=count($names);
                        $showNames=array_slice(array_column($names,'name'),0,4);
                        
                        ?>
                     <td><?= $count ?></td>
                     <td>
                        <?= implode(', ',$showNames); ?>
                        <?php if($total>4): ?>
                        <button type="button"
                           class="btn btn-xs btn-info showCustomerBtn"
                           data-customers='<?= esc(json_encode($names)); ?>'>
                        Show More
                        </button>
                        <?php endif; ?>
                     </td>
                     <td><?= esc($row->service_name) ?></td>
                     <td><?= esc($row->vendor_name) ?></td>
                        <td><?= esc($row->fuel_percent) ?></td>
                     <td>
                        <span class="<?= $row->status==1?'text-success':'text-danger' ?>">
                        <?= $row->status==1?'Active':'Inactive' ?>
                        </span>
                     </td>
                     <td><?= esc($row->created_at) ?></td>
                     <td>
                        <?php if (in_array("Edit Customer Service", $GLOBALS['permission'])): ?>
                           <?= anchor("admin/CustomerServiceCharge/edit/".$row->id,'Edit',['class'=>'btn btn-primary btn-sm']); ?>
                        <?php endif; ?>
                        <?php if (in_array("Delete Customer Service", $GLOBALS['permission'])): ?>
                        <?= form_open('admin/CustomerServiceCharge/delete',['onsubmit'=>'return validate(this);','style'=>'display:inline']); ?><?= csrf_field() ?>
                        
                        <input type="hidden" name="id" value="<?= esc($row->id) ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        <?= form_close(); ?>
                        <?php endif; ?>
                     </td>
                  </tr>
                  <?php endforeach; ?>
                  <?php endif; ?>
               </tbody>
            </table>
            <?= $links; ?>
        </div>
      </div>
   </div>
</div>
<style>
#customerModal .modal-header .close {
   margin-top: -29px;
   color: red;
   font-size: 32px;
}
</style>
<div id="customerModal" class="modal fade" tabindex="-1">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title">Customer List</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body">
            <div class="form-group">
               <label for="customerModalSearch">Search Customer Name</label>
               <input type="search" id="customerModalSearch" class="form-control" placeholder="Type customer name..." autocomplete="off">
            </div>
            <p id="customerModalCount" class="text-muted" aria-live="polite"></p>
            <div id="customerModalContent" style="max-height:300px; overflow-y:auto;"></div>
         </div>
      </div>
   </div>
</div>
<script>
   document.getElementById('exportSampleBtn')?.addEventListener('click', function(){
   window.location.href="<?= site_url('admin/CustomerServiceCharge/export_sample'); ?>";
   });
   
   document.getElementById('exportBtn')?.addEventListener('click', function(){
   window.location.href="<?= site_url('admin/CustomerServiceCharge/export_all'); ?>";
   });
   
   document.addEventListener("DOMContentLoaded",function(){
   let modalCustomers=[];
   const search=document.getElementById("customerModalSearch");
   const content=document.getElementById("customerModalContent");
   function renderCustomers(){
      const query=search.value.trim().toLowerCase();
      const matches=modalCustomers.filter(function(item){
         return String(item.name).toLowerCase().includes(query);
      });
      const table=document.createElement('table');
      table.className='table table-bordered';
      table.innerHTML='<thead><tr><th>Sr.No.</th><th>Customer Name</th></tr></thead>';
      const body=document.createElement('tbody');
      matches.forEach(function(item,index){
         const row=document.createElement('tr');
         const number=document.createElement('td');
         const name=document.createElement('td');
         number.textContent=index+1;
         name.textContent=item.name;
         row.appendChild(number);
         row.appendChild(name);
         body.appendChild(row);
      });
      if(!matches.length){
         const row=document.createElement('tr');
         const cell=document.createElement('td');
         cell.colSpan=2;
         cell.className='text-center text-muted';
         cell.textContent='No matching customers found.';
         row.appendChild(cell);
         body.appendChild(row);
      }
      table.appendChild(body);
      content.innerHTML='';
      content.appendChild(table);
      content.scrollTop=0;
      document.getElementById('customerModalCount').textContent=matches.length+' of '+modalCustomers.length+' customers';
   }
   search.addEventListener('input',renderCustomers);
   $('#customerModal').on('shown.bs.modal',function(){search.focus();});
   
   document.querySelectorAll(".showCustomerBtn").forEach(function(button){
   
   button.addEventListener("click",function(){
   
   modalCustomers=JSON.parse(this.getAttribute("data-customers"));
   search.value='';
   renderCustomers();
   
   $("#customerModal").modal("show");
   
   });
   
   });
   
   });
   
</script>
