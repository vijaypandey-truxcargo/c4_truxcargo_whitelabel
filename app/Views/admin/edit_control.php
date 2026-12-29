<style> 
    .disabled{    background: #f1f1f1;}
    .green{color:green}
    .well1 span{ font-size: 13px;}
    .well1 .col-lg-4,.well1 .col-lg-8,.well1 .col-lg-6,.well1 .col-lg-3{padding-bottom: 8px;}
</style>
<div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit Access Control</h3>
            <?= anchor('admin/control/','View All Users',['class'=>'btn btn-success pull-right']);?>
		<div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= esc($error_class,'attr');?>">
                      <strong><?= esc($error);?></strong>
                  </div>
                <?php endif;?>
              </div>
	    <div class="clearfix"></div>
  	    <div class="well1 white">
             <?= form_open("admin/control/update/{$data->id}",['class'=>'form-floating'])?><?= csrf_field() ?>              
            <fieldset>     
            <div class="form-group col-lg-4">
              <label class="control-label">User Type</label>
              <select name="type" class="form-control" required="required" disabled>
                  <?php foreach($user as $user){?>
                  <option value="<?= esc($user->userName); ?>" <?php if(set_value('type',$data->type)==$user->userName){ echo 'selected="selected"';}?>><?= esc($user->userName); ?></option>
                  <?php }?>
              </select>
            </div>

            <input type="hidden" name="type" value="<?= esc($data->type); ?>">
               <?php $permission = array_map('trim',explode(',',(string)$data->permission));?>
              <div class="clearfix"></div>
              <hr>
               
              <div class="select-all-box">
                  <label style="font-size:16px;">
                      <input type="checkbox" id="select_all"> 
                      <strong>Select All Permissions</strong>
                  </label>
              </div>
              <hr>   
              <h4 class="green">Configuration</h4>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" name="permission[]" value="config" <?php if(in_array("config", $permission)) { echo 'checked="checked"';}?>> <span>Configuration Setting</span></div> 
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Tech </h4>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Tech", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Tech"> <span>Tech Module</span></div> 
               <div class="clearfix"></div>
               <hr>  
               
                <h4 class="green">Customer</h4>
               <div class="col-lg-3"><label>Customer</label></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Customer", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Customer"> <span>Add/Update </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" <?php if(in_array("Edit Customer", $permission)) { echo 'checked="checked"';}?>  value="Edit Customer"> <span>Edit </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" <?php if(in_array("View Customer", $permission)) { echo 'checked="checked"';}?>  value="View Customer"> <span>View </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" <?php if(in_array("Delete Customer", $permission)) { echo 'checked="checked"';}?> value="Delete Customer"> <span>Delete </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" <?php if(in_array("Import Customer", $permission)) { echo 'checked="checked"';}?> value="Import Customer"> <span>Import </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" <?php if(in_array("Active Customer", $permission)) { echo 'checked="checked"';}?> value="Active Customer"> <span>Active Customer </span></div>   
               <div class="clearfix"></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Bank", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Bank"> <span>Bank</span></div> 
                <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Wallet Info", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Wallet Info"> <span>Wallet Info</span></div> 
                   <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" <?php if(in_array("Plan Subscription", $permission)) { echo 'checked="checked"';}?> value="Plan Subscription"> <span>Plan Subscription</span></div> 
                <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Pincode</h4>
               <div class="col-lg-3"><label>Pincode</label></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Pincode", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Pincode"> <span>Add/Update </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Pincode", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Pincode"> <span>View Only </span></div>
             <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Pickups & Warehouse</h4>
               <div class="col-lg-3"><label>Warehouse</label></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Warehouse", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Warehouse"> <span>View Only </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Warehouse", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Warehouse"> <span>Add Only </span></div>  
               <div class="clearfix"></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("B2B Pickup", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="B2B Pickup"> <span>B2B Pickup</span></div> 
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("B2C Pickup", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="B2C Pickup"> <span> B2C Pickup</span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Pickup", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Pickup"> <span> Add Pickup</span></div>
                <div class="clearfix"></div>
               <hr>
                 
               <h4 class="green">B2B Order</h4>
               <div class="col-lg-3"><label>LR Number</label></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add LR Number", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add LR Number"> <span>Add/Update </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View LR Number", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View LR Number"> <span>View Only </span></div>
               <div class="clearfix"></div>
                <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Order", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Order"> <span> Add Order</span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("B2B Order", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="B2B Order"> <span>B2B Order</span></div> 
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("B2B MIS", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="B2B MIS"> <span>B2B MIS</span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Payment Mode", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Payment Mode"> <span>Payment Mode</span></div> 
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Non Listed LRs", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Non Listed LRs"> <span> Non Listed LRsp</span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("B2B Activity", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="B2B Activity"> <span> B2B Activity</span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Weight Correction", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Weight Correction"> <span> Weight Correction</span></div>
               <div class="clearfix"></div>
               <hr>

               <h4 class="green">B2C Order</h4>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("B2C Order", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="B2C Order"> <span>B2C Order</span></div> 
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("B2C MIS", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="B2C MIS"> <span>B2C MIS</span></div>
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Remittance</h4>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Remittance", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Remittance"> <span>View Remittance </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Remittance", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Remittance"> <span>Add Remittance </span></div>
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Weight Reconcillation</h4>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Weight", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Weight"> <span>View Reconcillation </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Weight", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Weight"> <span>Add Reconcillation </span></div>
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Wallet</h4>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Wallet", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Wallet"> <span>View Wallet </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Wallet", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Wallet"> <span>Add Wallet </span></div>
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Support</h4>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Support", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Support"> <span>View Support </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Support", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Support"> <span>Add Support </span></div>
               <div class="clearfix"></div>
               <hr>
                
               <h4 class="green">Additional Section</h4>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Additional Section", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Additional Section"> <span>Add  Section </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Additional Section", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Additional Section"> <span>View  Section </span></div>               
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Payment Code", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Payment Code"> <span>Add Payment Code </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Payment Code", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Payment Code"> <span>View Payment Code </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Terms & Policy", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Terms & Policy"> <span>Terms & Policy </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Training", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Training"> <span>Training </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Update Training", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Update Training"> <span>Update Training </span></div>
                <div class="clearfix"></div>
               <hr>
                
               <h4 class="green">Sales</h4>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Sales Mapping", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Sales Mapping"> <span>Sales Mapping</span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Sales Head", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Sales Head"> <span>Sales Head</span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Sales Report", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Sales Report"> <span>Sales Report</span></div>
               <div class="clearfix"></div>
               <hr>
                 
               <h4 class="green">Partner</h4>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Partner", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Partner"> <span>Add Partner </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Partner", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Partner"> <span>View Partner </span></div>
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">B2B Matrix</h4>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Matrix", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Matrix"> <span>Add Matrix </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Matrix", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Matrix"> <span>View Matrix </span></div>
               <div class="clearfix"></div>
               <hr>
                
               <h4 class="green">Billing</h4> 
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Billing", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Billing"> <span>Add Billing </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Billing", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Billing"> <span>View Billing </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Profit & Loss", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Profit & Loss"> <span>Profit & Loss</span></div>
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Access Control</h4>
               <div class="col-lg-3"><input type="checkbox" <?php if(in_array("Activity Log", $permission)) { echo 'checked="checked"';}?> class="permission_checkbox" name="permission[]" value="Activity Log"> <span> Activity Log </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Access Control", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Access Control"> <span>Add Access Control </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Access Control", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Access Control"> <span>View Access Control </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Access Permission", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Access Permission"> <span> Access Permission</span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("All Users", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="All Users"> <span> All Users </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Login User Panel", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Login User Panel"> <span> Login User Panel </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Top Users", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Top Users"> <span> Top Users </span></div>
               
                <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Hierarchy", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Hierarchy"> <span> View Team Hierarchy </span></div>
                 <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Add Hierarchy", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Add Hierarchy"> <span> Add Team Hierarchy </span></div>
               <div class="clearfix"></div>
               <hr>
               <hr>
                
               <h4 class="green">Software & Productivity Reports</h4>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("View Screen & Login", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="View Screen & Login"> <span>View Screen & Login </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("User Login Activity", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="User Login Activity"> <span>User Login Activity</span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" <?php if(in_array("Screen Time Report", $permission)) { echo 'checked="checked"';}?> name="permission[]" value="Screen Time Report"> <span>Screen Time Report </span></div>

               
               <div class="clearfix"></div>
                 <hr>  <hr>
               
               <h4 class="green">Master</h4>

                <div class="col-lg-3"><label>Company</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Company" <?= in_array('Add Company',$permission)?'checked':''; ?>> <span>Add Company</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Company" <?= in_array('View Company',$permission)?'checked':''; ?>> <span>View Company</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Company" <?= in_array('Edit Company',$permission)?'checked':''; ?>> <span>Edit Company</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Company" <?= in_array('Import Company',$permission)?'checked':''; ?>> <span>Import Company</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Company" <?= in_array('Export Company',$permission)?'checked':''; ?>> <span>Export Company</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Company" <?= in_array('Delete Company',$permission)?'checked':''; ?>> <span>Delete Company</span></div>
                <div class="clearfix"></div>

                <div class="col-lg-3"><label>All Hub</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Hub" <?= in_array('Add Hub',$permission)?'checked':''; ?>> <span>Add Hub</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Hub" <?= in_array('View Hub',$permission)?'checked':''; ?>> <span>View Hub</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Hub" <?= in_array('Edit Hub',$permission)?'checked':''; ?>> <span>Edit Hub</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Hub" <?= in_array('Import Hub',$permission)?'checked':''; ?>> <span>Import Hub</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Hub" <?= in_array('Export Hub',$permission)?'checked':''; ?>> <span>Export Hub</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Hub" <?= in_array('Delete Hub',$permission)?'checked':''; ?>> <span>Delete Hub</span></div>
                <div class="clearfix"></div>

                <div class="col-lg-3"><label>Role</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Role" <?= in_array('Add Role',$permission)?'checked':''; ?>> <span>Add Role</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Role" <?= in_array('View Role',$permission)?'checked':''; ?>> <span>View Role</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Role" <?= in_array('Edit Role',$permission)?'checked':''; ?>> <span>Edit Role</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Role" <?= in_array('Import Role',$permission)?'checked':''; ?>> <span>Import Role</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Role" <?= in_array('Export Role',$permission)?'checked':''; ?>> <span>Export Role</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Role" <?= in_array('Delete Role',$permission)?'checked':''; ?>> <span>Delete Role</span></div>
                <div class="clearfix"></div>

                <div class="col-lg-3"><label>All KYC</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add KYC" <?= in_array('Add KYC',$permission)?'checked':''; ?>> <span>Add KYC</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View KYC" <?= in_array('View KYC',$permission)?'checked':''; ?>> <span>View KYC</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit KYC" <?= in_array('Edit KYC',$permission)?'checked':''; ?>> <span>Edit KYC</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import KYC" <?= in_array('Import KYC',$permission)?'checked':''; ?>> <span>Import KYC</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export KYC" <?= in_array('Export KYC',$permission)?'checked':''; ?>> <span>Export KYC</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete KYC" <?= in_array('Delete KYC',$permission)?'checked':''; ?>> <span>Delete KYC</span></div>
                <div class="clearfix"></div>

                <div class="col-lg-3"><label>State</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add State" <?= in_array('Add State',$permission)?'checked':''; ?>> <span>Add State</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View State" <?= in_array('View State',$permission)?'checked':''; ?>> <span>View State</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit State" <?= in_array('Edit State',$permission)?'checked':''; ?>> <span>Edit State</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import State" <?= in_array('Import State',$permission)?'checked':''; ?>> <span>Import State</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export State" <?= in_array('Export State',$permission)?'checked':''; ?>> <span>Export State</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete State" <?= in_array('Delete State',$permission)?'checked':''; ?>> <span>Delete State</span></div>
                <div class="clearfix"></div>

                <div class="col-lg-3"><label>Vendor</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Vendor" <?= in_array('Add Vendor',$permission)?'checked':''; ?>> <span>Add Vendor</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Vendor" <?= in_array('View Vendor',$permission)?'checked':''; ?>> <span>View Vendor</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Vendor" <?= in_array('Edit Vendor',$permission)?'checked':''; ?>> <span>Edit Vendor</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Vendor" <?= in_array('Import Vendor',$permission)?'checked':''; ?>> <span>Import Vendor</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Vendor" <?= in_array('Export Vendor',$permission)?'checked':''; ?>> <span>Export Vendor</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Vendor" <?= in_array('Delete Vendor',$permission)?'checked':''; ?>> <span>Delete Vendor</span></div>
                <div class="clearfix"></div>

                <div class="col-lg-3"><label>Mode</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Mode" <?= in_array('Add Mode',$permission)?'checked':''; ?>> <span>Add Mode</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Mode" <?= in_array('View Mode',$permission)?'checked':''; ?>> <span>View Mode</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Mode" <?= in_array('Edit Mode',$permission)?'checked':''; ?>> <span>Edit Mode</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Mode" <?= in_array('Import Mode',$permission)?'checked':''; ?>> <span>Import Mode</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Mode" <?= in_array('Export Mode',$permission)?'checked':''; ?>> <span>Export Mode</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Mode" <?= in_array('Delete Mode',$permission)?'checked':''; ?>> <span>Delete Mode</span></div>
                <div class="clearfix"></div>

                <div class="col-lg-3"><label>Service</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Service" <?= in_array('Add Service',$permission)?'checked':''; ?>> <span>Add Service</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Service" <?= in_array('View Service',$permission)?'checked':''; ?>> <span>View Service</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Service" <?= in_array('Edit Service',$permission)?'checked':''; ?>> <span>Edit Service</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Service" <?= in_array('Import Service',$permission)?'checked':''; ?>> <span>Import Service</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Service" <?= in_array('Export Service',$permission)?'checked':''; ?>> <span>Export Service</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Service" <?= in_array('Delete Service',$permission)?'checked':''; ?>> <span>Delete Service</span></div>
                <div class="clearfix"></div>

                <div class="col-lg-3"><label>Charge</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Charge" <?= in_array('Add Charge',$permission)?'checked':''; ?>> <span>Add Charge</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Charge" <?= in_array('View Charge',$permission)?'checked':''; ?>> <span>View Charge</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Charge" <?= in_array('Edit Charge',$permission)?'checked':''; ?>> <span>Edit Charge</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Charge" <?= in_array('Import Charge',$permission)?'checked':''; ?>> <span>Import Charge</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Charge" <?= in_array('Export Charge',$permission)?'checked':''; ?>> <span>Export Charge</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Charge" <?= in_array('Delete Charge',$permission)?'checked':''; ?>> <span>Delete Charge</span></div>
                <div class="clearfix"></div>

                <div class="col-lg-3"><label>Rate Modifier</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Rate Modifier" <?= in_array('Add Rate Modifier',$permission)?'checked':''; ?>> <span>Add Rate Modifier</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Rate Modifier" <?= in_array('View Rate Modifier',$permission)?'checked':''; ?>> <span>View Rate Modifier</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Rate Modifier" <?= in_array('Edit Rate Modifier',$permission)?'checked':''; ?>> <span>Edit Rate Modifier</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Rate Modifier" <?= in_array('Import Rate Modifier',$permission)?'checked':''; ?>> <span>Import Rate Modifier</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Rate Modifier" <?= in_array('Export Rate Modifier',$permission)?'checked':''; ?>> <span>Export Rate Modifier</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Rate Modifier" <?= in_array('Delete Rate Modifier',$permission)?'checked':''; ?>> <span>Delete Rate Modifier</span></div>
                <div class="clearfix"></div>

                <div class="col-lg-3"><label>Customer Service Charge</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Customer Service" <?= in_array('Add Customer Service',$permission)?'checked':''; ?>> <span>Add Customer Service</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Customer Service" <?= in_array('View Customer Service',$permission)?'checked':''; ?>> <span>View Customer Service</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Customer Service" <?= in_array('Edit Customer Service',$permission)?'checked':''; ?>> <span>Edit Customer Service</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Customer Service" <?= in_array('Import Customer Service',$permission)?'checked':''; ?>> <span>Import Customer Service</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Customer Service" <?= in_array('Export Customer Service',$permission)?'checked':''; ?>> <span>Export Customer Service</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Customer Service" <?= in_array('Delete Customer Service',$permission)?'checked':''; ?>> <span>Delete Customer Service</span></div>
                <div class="clearfix"></div>

                <div class="col-lg-3"><label>Exception Master</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Exception Master" <?= in_array('Add Exception Master',$permission)?'checked':''; ?>> <span>Add Exception Master</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Exception Master" <?= in_array('View Exception Master',$permission)?'checked':''; ?>> <span>View Exception Master</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Exception Master" <?= in_array('Edit Exception Master',$permission)?'checked':''; ?>> <span>Edit Exception Master</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Exception Master" <?= in_array('Import Exception Master',$permission)?'checked':''; ?>> <span>Import Exception Master</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Exception Master" <?= in_array('Export Exception Master',$permission)?'checked':''; ?>> <span>Export Exception Master</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Exception Master" <?= in_array('Delete Exception Master',$permission)?'checked':''; ?>> <span>Delete Exception Master</span></div>
                <div class="clearfix"></div>

                <hr>

                <div class="col-lg-3"><label>Admin User</label></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Admin User" <?= in_array('Add Admin User',$permission)?'checked':''; ?>> <span>Add Admin User</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Admin User" <?= in_array('View Admin User',$permission)?'checked':''; ?>> <span>View Admin User</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Admin User" <?= in_array('Edit Admin User',$permission)?'checked':''; ?>> <span>Edit Admin User</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Admin User" <?= in_array('Import Admin User',$permission)?'checked':''; ?>> <span>Import Admin User</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Admin User" <?= in_array('Export Admin User',$permission)?'checked':''; ?>> <span>Export Admin User</span></div>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Admin User" <?= in_array('Delete Admin User',$permission)?'checked':''; ?>> <span>Delete Admin User</span></div>
                <div class="clearfix"></div>
              
               
               <hr>
                
             <div class="form-group">
                           <?php if (!empty($legacy_permissions)): ?>
                <div class="clearfix"></div>
                <hr>
                <h4 class="green">Existing Permissions</h4>
                <?php foreach ($legacy_permissions as $legacy): ?>
                    <div class="col-lg-3"><label><input type="checkbox" class="permission_checkbox" name="permission[]" value="<?= esc($legacy,'attr') ?>" checked> <?= esc($legacy) ?></label></div>
                <?php endforeach; ?>
                <div class="clearfix"></div>
            <?php endif; ?>
<?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>

      <script>

    // SELECT ALL CHECKBOX

    $('#select_all').on('click', function(){

        $('.permission_checkbox').prop('checked', $(this).prop('checked'));

    });


    $('.permission_checkbox').on('click', function(){

        if($('.permission_checkbox:checked').length == $('.permission_checkbox').length){

            $('#select_all').prop('checked', true);

        }else{

            $('#select_all').prop('checked', false);

        }

    });

      // FORM SUBMIT VALIDATION
    $('form.form-floating').on('submit', function (e) {

        if ($('.permission_checkbox:checked').length === 0) {
            e.preventDefault();

            alert('Please select at least one permission.');

            return false;
        }

    });

</script>
     
<script>
$(function(){
    if ($.fn.select2) $('select[name="type"]').select2({width:'100%'});
    $('#select_all').prop('checked', $('.permission_checkbox').length === $('.permission_checkbox:checked').length);
});
</script>
</div></div>