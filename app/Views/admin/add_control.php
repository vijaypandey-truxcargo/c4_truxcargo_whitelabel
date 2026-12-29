<style>
    .green{color:green}
    .well1 span{ font-size: 13px;}
    .well1 .col-lg-4,.well1 .col-lg-8,.well1 .col-lg-6,.well1 .col-lg-3{padding-bottom: 8px;
    }
    .select-all-box{
        background:#f5f5f5;
        padding:12px;
        margin-bottom:15px;
        border:1px solid #ddd;
        border-radius:4px;
    }
</style>  
<div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add Access Control</h3>
            <?= anchor('admin/control/','View Access Control',['class'=>'btn btn-success pull-right']);?>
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
  	    <div class="well1 white ">
            <?= form_open('admin/control/insert',['class'=>'form-floating'])?><?= csrf_field() ?>              
                <fieldset>     
            <div class="form-group col-lg-4">
              <label class="control-label">User Type</label>
              <select name="type" class="form-control" required="required">
                  <?php foreach($user as $user){?>
                  <option value="<?= esc($user->userName); ?>"><?= esc($user->userName); ?></option>
                  <?php }?>
              </select>
            </div>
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
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="config"> <span>Configuration Setting</span></div> 
               <div class="clearfix"></div>
               <hr>
               <h4 class="green">Tech </h4>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Tech"> <span>Tech Module</span></div> 
               <div class="clearfix"></div>
               <hr>              
               
                <h4 class="green">Customer</h4>
               <div class="col-lg-3"><label>Customer</label></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Add Customer"> <span>Add </span></div>
                <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Edit Customer"> <span>Edit </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View Customer"> <span>View </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Delete Customer"> <span>Delete </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Import Customer"> <span>import </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Active Customer"> <span>Active Customer </span></div>
               <div class="clearfix"></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Bank"> <span>Bank</span></div> 
                <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Wallet Info"> <span>Wallet Info</span></div> 
                <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Plan Subscription"> <span>Plan Subscription</span></div> 
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Pincode</h4>
               <div class="col-lg-3"><label>Pincode</label></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Add Pincode"> <span>Add/Update </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View Pincode"> <span>View Only </span></div>
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Pickups & Warehouse</h4>
               <div class="col-lg-3"><label>Warehouse</label></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View Warehouse"> <span>View Only </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Add Warehouse"> <span>Add Only </span></div>  
               <div class="clearfix"></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="B2B Pickup"> <span>B2B Pickup</span></div> 
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="B2C Pickup"> <span> B2C Pickup</span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Add Pickup"> <span> Add Pickup</span></div>
                <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">B2B Order</h4>
               <div class="col-lg-3"><label>LR Number</label></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Add LR Number"> <span>Add/Update </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View LR Number"> <span>View Only </span></div>
               <div class="clearfix"></div>
                <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Add Order"> <span> Add Order</span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]"  class="permission_checkbox" value="B2B Order"> <span>B2B Order</span></div> 
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="B2B MIS"> <span>B2B MIS</span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Payment Mode"> <span>Payment Mode</span></div> 
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Non Listed LRs"> <span> Non Listed LRs</span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="B2B Activity"> <span> B2B Activity </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Weight Correction"> <span> Weight Correction</span></div>   
               <div class="clearfix"></div>
               <hr>

               <h4 class="green">B2C Order</h4>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="B2C Order"> <span>B2C Order</span></div> 
               <!-- <div class="col-lg-3"><input type="checkbox" name="permission[]" value="B2C MIS"> <span>B2C MIS</span></div> -->
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Remittance</h4>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View Remittance"> <span>View Remittance </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Add Remittance"> <span>Add Remittance </span></div>
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Weight Reconcillation</h4>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View Weight"> <span>View Reconcillation </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Add Weight"> <span>Add Reconcillation </span></div>
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Wallet</h4>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View Wallet"> <span>View Wallet </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]"  class="permission_checkbox"value="Add Wallet"> <span>Add Wallet </span></div>
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Support</h4>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View Support"> <span>View Support </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Add Support"> <span>Add Support </span></div>
               <div class="clearfix"></div>
               <hr>
                
               <h4 class="green">Additional Section</h4>               
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Add Additional Section"> <span>Add  Section </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View Additional Section"> <span>View  Section </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Add Payment Code"> <span>Add Payment Code </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View Payment Code"> <span>View Payment Code </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Terms & Policy"> <span>Terms & Policy </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Training"> <span>Training </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Update Training"> <span>Update Training </span></div>
               <div class="clearfix"></div>
               <hr>
                
               <h4 class="green">Sales</h4>  
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Sales Mapping"> <span>Sales Mapping </span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Hierarchy"> <span>View Team Hierarchy</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Hierarchy"> <span>Add Team Hierarchy</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Sales Head"> <span>Sales Head </span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Sales Report"> <span>Sales Report </span></div>
               <div class="clearfix"></div>
               <hr>
                 
               <h4 class="green">Partner</h4>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Partner"> <span>Add Partner </span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Partner"> <span>View Partner </span></div>
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">B2B Matrix</h4>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Matrix"> <span>Add Matrix </span></div> 
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Matrix"> <span>View Matrix </span></div>
               <div class="clearfix"></div>
               <hr>
               
               <h4 class="green">Billing</h4>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Billing"> <span>Add Billing </span></div> 
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Billing"> <span>View Billing </span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Profit & Loss"> <span>Profit & Loss </span></div>
               <div class="clearfix"></div>
               <hr>
               <h4 class="green">Access Control</h4>
                <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Activity Log"> <span> Activity Log </span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Access Control"> <span>Add Access Control </span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Access Control"> <span>View Access Control </span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Access Permission"> <span> Access Permission</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="All Users"> <span> All Users </span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Login User Panel"> <span> Login User Panel </span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Top Users"> <span> Top Users </span></div>
               <div class="clearfix"></div>
               <hr>
               
                <h4 class="green">Software & Productivity Reports</h4>
                <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" name="permission[]" value="View Screen & Login"> <span>View Screen & Login </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" name="permission[]" value="User Login Activity"> <span>User Login Activity</span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" name="permission[]" value="Screen Time Report"> <span>Screen Time Report </span></div>
              
               <div class="clearfix"></div>
               
               <hr>
              <hr>
               <h4 class="green">Master</h4>
               <div class="col-lg-3"><label>Comapny</label></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Company"> <span>Add Company </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View Company"> <span>View Company</span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Edit Company"> <span>Edit Company</span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Import Company"> <span>Import Company</span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Export Company"> <span>Export Company</span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Delete Company"> <span> Delete Company</span></div>
               <div class="clearfix"></div>

               <div class="col-lg-3"><label>All Hub</label></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Add Hub"> <span>Add Hub </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View Hub"> <span>View Hub</span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Edit Hub"> <span>Edit Hub</span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Import Hub"> <span>Import Hub</span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Export Hub"> <span>Export Hub</span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="Delete Hub"> <span> Delete Hub</span></div>
               <div class="clearfix"></div>
                
               <div class="col-lg-3"><label>Role</label></div>
               <div class="col-lg-3"><input  type="checkbox" name="permission[]" class="permission_checkbox" value="Add Role"> <span>Add Role </span></div>
               <div class="col-lg-3"><input class="permission_checkbox" type="checkbox" name="permission[]" value="View Role"> <span>View Role</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Role"> <span>Edit Role</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Role"> <span>Import Role</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Role"> <span>Export Role</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Role"> <span> Delete Role</span></div>
               <div class="clearfix"></div>

               <div class="col-lg-3"><label>All KYC</label></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add KYC"> <span>Add KYC </span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View KYC"> <span>View KYC</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit KYC"> <span>Edit KYC</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import KYC"> <span>Import KYC</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export KYC"> <span>Export KYC</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete KYC"> <span> Delete KYC</span></div>
               <div class="clearfix"></div>

               <div class="col-lg-3"><label>State</label></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add State"> <span>Add State </span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View State"> <span>View State</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit State"> <span>Edit State</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import State"> <span>Import State</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export State"> <span>Export State</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete State"> <span> Delete State</span></div>
               <div class="clearfix"></div>

               <div class="col-lg-3"><label>Vendor</label></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Vendor"> <span>Add Vendor </span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Vendor"> <span>View Vendor</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Vendor"> <span>Edit Vendor</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Vendor"> <span>Import Vendor</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Vendor"> <span>Export Vendor</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Vendor"> <span> Delete Vendor</span></div>
               <div class="clearfix"></div>

               <div class="col-lg-3"><label>Mode</label></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Mode"> <span>Add Mode </span></div>
               <div class="col-lg-3"><input type="checkbox" name="permission[]" class="permission_checkbox" value="View Mode"> <span>View Mode</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Mode"> <span>Edit Mode</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Mode"> <span>Import Mode</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Mode"> <span>Export Mode</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Mode"> <span> Delete Mode</span></div>
               <div class="clearfix"></div>

               <div class="col-lg-3"><label>Service</label></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Service"> <span>Add Service</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Service"> <span>View Service</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Service"> <span>Edit Service</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Service"> <span>Import Service</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Service"> <span>Export Service</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Service"> <span> Delete Service</span></div>
               <div class="clearfix"></div>

               <div class="col-lg-3"><label>Charge</label></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Charge"> <span>Add Charge</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Charge"> <span>View Charge</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Charge"> <span>Edit Charge</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Charge"> <span>Import Charge</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Charge"> <span>Export Charge</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Charge"> <span> Delete Charge</span></div>
               <div class="clearfix"></div>

                <div class="col-lg-3"><label>Rate Modifier</label></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Rate Modifier"> <span>Add Rate Modifier</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Rate Modifier"> <span>View Rate Modifier</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox"  name="permission[]" value="Edit Rate Modifier"> <span>Edit Rate Modifier</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Rate Modifier"> <span>Import Rate Modifier</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Rate Modifier"> <span>Export Rate Modifier</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Rate Modifier"> <span> Delete Rate Modifier</span></div>
               <div class="clearfix"></div>

                <div class="col-lg-3"><label>Customer Service Charge</label></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Customer Service"> <span>Add Customer Service</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Customer Service"> <span>View Customer Service</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Customer Service"> <span>Edit Customer Service</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Customer Service"> <span>Import Customer Service</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Customer Service"> <span>Export Customer Service</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Customer Service"> <span> Delete Customer Service</span></div>
               <div class="clearfix"></div>

               <div class="col-lg-3"><label>Exception Master</label></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Exception Master"> <span>Add Exception Master</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Exception Master"> <span>View Exception Master</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Exception Master"> <span>Edit Exception Master</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Exception Master"> <span>Import Exception Master</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Exception Master"> <span>Export Exception Master</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Exception Master"> <span> Delete Exception Master</span></div>
               <div class="clearfix"></div>

               <hr>

               <div class="col-lg-3"><label>Admin User</label></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Add Admin User"> <span>Add Admin User</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="View Admin User"> <span>View Admin User</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Edit Admin User"> <span>Edit Admin User</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Import Admin User"> <span>Import Admin User</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Export Admin User"> <span>Export Admin User</span></div>
               <div class="col-lg-3"><input type="checkbox" class="permission_checkbox" name="permission[]" value="Delete Admin User"> <span> Delete Admin User</span></div>
               <div class="clearfix"></div>
                
             <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Save','class'=>'btn btn-primary'])?>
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