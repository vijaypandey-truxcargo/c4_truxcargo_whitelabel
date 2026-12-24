<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');
}
</script>
<style>.ml-1{margin-left: 5px}</style>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
      <div class="xs">
        <h3 class="pull-left">All Customer</h3>
         <div class="clearfix"></div>
         <div class="col-lg-12">
            <?php
               $error = $this->session->flashdata('error');
               $error_class = $this->session->flashdata('error_class');
               if($error): ?>
            <div class="alert alert-dismissible <?= $error_class;?>">
               <strong><?= $error;?></strong>
            </div>
            <?php endif;?>
         </div>
      	<div class="clearfix"></div>
         <div class="bs-example4" data-example-id="contextual-table">
            <?= form_open('admin/customer/all'); ?>
              <div class="col-lg-4">
                  <p class="input-group">
                      <input type="text" class="form-control" name="search" value="<?= set_value('search');?>" placeholder='Search By Name/Phone/Username/Customer Code'>
                   </p>
                </div>
                <div class="col-lg-2">
                 <p class="input-group">
                      <select class="form-control" name="type" >
                          <option value="All" <?php if($this->session->userdata('type')=='All'){echo 'selected="selected"';}?>>All User Type</option>
                          <option value="Customer" <?php if($this->session->userdata('type')=='Customer'){echo 'selected="selected"';}?>>Customer</option>
                          <option value="Transporter" <?php if($this->session->userdata('type')=='Transporter'){echo 'selected="selected"';}?>>Transporter</option>
                        </select>
                  </p>
                </div>
                <div class="col-lg-2">
                 <p class="input-group">
                      <select class="form-control" name="wallet" >
                          <option value="All" <?php if($this->session->userdata('wallet')=='All'){echo 'selected="selected"';}?>>All  Wallet Type</option>
                          <option value="Postpaid" <?php if($this->session->userdata('wallet')=='Postpaid'){echo 'selected="selected"';}?>>Postpaid</option>
                          <option value="Prepaid" <?php if($this->session->userdata('wallet')=='Prepaid'){echo 'selected="selected"';}?>>Prepaid</option>
                       </select>
                  </p>
                </div>

             <div class="col-lg-4">
                 <p class="input-group">
                      <select class="form-control" name="gstpre" >
                          <option value="All" <?php if($this->session->userdata('gstpre')=='All'){echo 'selected="selected"';}?>>All  GST Preference</option>
                          <option value="Yes" <?php if($this->session->userdata('gstpre')=='Yes'){echo 'selected="selected"';}?>>Yes</option>
                          <option value="No" <?php if($this->session->userdata('gstpre')=='No'){echo 'selected="selected"';}?>>No</option>
                        </select>
                  </p>
             </div>
             <div class="col-lg-3">
                <div class="form-group">
                    <select class="form-control" name="cod_plan" >
                          <option value="All" <?php if($this->session->userdata('cod_plan')=='All'){echo 'selected="selected"';}?>>All COD Plan</option>
                          <option value="Weekly" <?php if($this->session->userdata('gstpre')=='Weekly'){echo 'selected="selected"';}?>>Weekly</option>
                          <?php foreach ($plan as $plan){?>
                          <option value="<?= $plan->plan?>" <?php if($this->session->userdata('cod_plan')==$plan->plan){echo 'selected="selected"';}?>><?= $plan->plan;?></option>
                          <?php }?>
                    </select>
                </div>
              </div>
              <div class="col-lg-3">
                 <div class="form-group">
                     <select name="vendor_panel" class="form-control" aria-label="Vendor">
                         <option value="">All Vendors</option>
                         <?php foreach ($vendor_list as $vendor): ?>
                             <option value="<?= html_escape($vendor->name); ?>" <?= $selected_vendor_panel === (string) $vendor->name ? 'selected="selected"' : ''; ?>><?= html_escape($vendor->name); ?></option>
                         <?php endforeach; ?>
                      </select>
                 </div>
               </div>
               <div class="col-lg-3">
                 <div class="form-group">
                     <select name="btype" class="form-control">
                          <option value="All" <?php if($this->session->userdata('btype')=='All'){echo 'selected="selected"';}?>>All Business Type</option>
                         <option value="Retailer" <?php if($this->session->userdata('btype')=='Retailer'){ echo 'selected="selected"';}?>>Retailer</option>
                         <option value="Ecommerce" <?php if($this->session->userdata('btype')=='Ecommerce'){ echo 'selected="selected"';}?>>Ecommerce</option>
                         <option value="Franchise" <?php if($this->session->userdata('btype')=='Franchise'){ echo 'selected="selected"';}?>>Franchise</option>
                         <option value="Co-loader" <?php if($this->session->userdata('btype')=='Co-loader'){ echo 'selected="selected"';}?>>Co-loader </option>
                         <option value="Brand" <?php if($this->session->userdata('btype')=='Brand'){ echo 'selected="selected"';}?>>Brand</option>
                         <option value="Enterprise" <?php if($this->session->userdata('btype')=='Enterprise'){ echo 'selected="selected"';}?>>Enterprise</option>
                      </select>
                 </div>
               </div>
               <div class="col-lg-3">
                 <div class="form-group">
                     <select name="morder" class="form-control">
                          <option value="All" <?php if($this->session->userdata('morder')=='All'){echo 'selected="selected"';}?>>All Monthly Orders</option>
                         <option value="0–50" <?php if($this->session->userdata('morder')=='0–50'){ echo 'selected="selected"';}?>>0–50</option>
                         <option value="50-100" <?php if($this->session->userdata('morder')=='50-100'){ echo 'selected="selected"';}?>>50-100</option>
                         <option value="100-500" <?php if($this->session->userdata('morder')=='100-500'){ echo 'selected="selected"';}?>>100-500</option>
                         <option value="Above 500" <?php if($this->session->userdata('morder')=='Above 500'){ echo 'selected="selected"';}?>>Above 500</option>
                      </select>
                 </div>
               </div>
             <div class="col-lg-3">
              <p class="input-group ">
                       <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All Joining Date</option>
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
            <div class="col-lg-4">
                <p class="input-group">
                    <select class="form-control" name="hub">
                        <option value="All">All Hubs</option>
                        <?php foreach($hubList as $h){ ?>
                         <?php
                            $selected = "";
                            if (!empty($code['key']->hub) && $code['key']->hub == $h->id) {
                                $selected = "selected";
                            }
                            elseif (empty($code['key']->hub) && $this->session->userdata('hub') == $h->id) {
                                $selected = "selected";
                            }
                        ?>
                          <option value="<?= $h->id ?>" <?= $selected ?>>
                              <?= $h->name ?>
                          </option>

                      <?php } ?>
                    </select>
                </p>
             </div>

            <div class="col-lg-4">
                <p class="input-group">
                    <select class="form-control" name="status">
                        <option value="All">Status</option>
                        <option value="1" <?= ($this->session->userdata('status') == '1') ? 'selected' : '' ?> >Active</option>
                        <option value="0" <?= ($this->session->userdata('status') == '0') ? 'selected' : '' ?> >Inactive</option>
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
             <div class="col-lg-3">
                <p class="input-group">
                    <input type="submit" name="apply" value="Apply" class="btn btn-primary">
                     <a href="<?= base_url('admin/customer/all/all'); ?>" class="btn btn-default" style="margin-left: 8px;">Reset</a>
                </p>
             </div>
               <?= form_close();?>

                <?=form_open('admin/customer/report',['target'=>'_blank']); ?>
                <input type="hidden" name="con" value="<?= html_escape($condition); ?>">
                <button type="submit" class="btn btn-default pull-right" style="margin-bottom: 12px" ><i class="fa fa-download"></i> All Data</button>
                <?= form_close();?>
              <div class="clearfix"></div>

              <table class="table table-responsive" style="margin-top: 40px" id="example">
                  <thead>
                      <tr>
                          <th> ID</th>
                          <th> Date</th>
                           <th> Username</th>
                           <th> Customer Code</th>
                          <th> Name</th>
                          <th> Type</th>
                          <th> Contact Info</th>
                           <th> Company Name</th>
                           <th>GST & Preference</th>
                           <th>COD Plan</th>
                           <th>CS Person</th>
                           <th>POC</th>
                          <th> Status</th>
                          <th> Action</th>
                       </tr>
                  </thead>
                  <tbody>
          <?php
             foreach ($code as $key): $count++; 
                            $companyMap = [];
                            foreach ($company as $c) {
                                $companyMap[$c->id] = $c->name;
                            }
                        ?>
                      <tr>
                          <td><?= $count;?></td>
                          <td><?= date('d M Y', strtotime($key->date)); ?></td>
                          <td><b><?= $key->username; ?></b> <br>(<?= $key->panel; ?>)</td>
                          <td><?= $key->code; ?></td>
                          <td><?= $key->first; ?> <?= $key->last; ?></td>
                          <td><?= $key->wallet; ?> <br>(<?= $key->type; ?>)</td>
                          <td> <?= $key->phone?> </td>
                          <td><?= $companyMap[$key->company] ?? ''; ?></td>
                           <td><?php if(!empty($key->gst)){echo $key->gst;} else {echo 'NA';} ?><br><b>(<?= $key->gstpre; ?>)</b> </td>
                          <td><?= $key->cod_plan; ?>  </td>
                           <td><?= !empty($key->cs_person) && isset($cs_person_names[$key->cs_person]) ? html_escape($cs_person_names[$key->cs_person]) : ''; ?></td>
                          <td><?= $poc($key->id); ?>  </td>
                          <td><?php if($key->status==1){echo '<span class="gactive">Active</span>';} else {echo '<span class="inactive">Inactive</span>';}?></td>

                          <td width="15%">
                              <?php echo anchor("admin/customer/edit_customer/{$key->id}",'<i class="fa fa-pencil"></i>',['class'=>'btn btn-primary pull-left','title'=>'Edit Profile']);
                                    echo anchor("admin/billing/ledger/{$key->id}",'<i class="fa fa-bookmark"></i>',['class'=>'btn btn-success pull-left  ml-1','title'=>'Ledger','target'=>'_blank']);
                              if(in_array("Add Customer", $GLOBALS['permission'])){
                          /* echo form_open('admin/customer/delete',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-left ml-1','title'=>'Delete']),
                          form_close();*/
                                  }?>
                           <?php if(in_array("Add Order", $GLOBALS['permission'])){
                        //   echo form_open('admin/order/add_order'),
                        //         form_hidden('id',$key->id),
                        //         form_submit(['name'=>'submit','value'=>'+','class'=>'btn btn-warning pull-left ml-1','title'=>'Add Order']),
                        //         form_close();
                                }?>
                             </td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
          <div id="report_order" style="display: none"></div>
  <script>
 function dateSearch(){
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
