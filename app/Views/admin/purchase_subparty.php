<style>.On{color: green;} .Off{color: red}</style>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title?></h3>
             <?php echo anchor('admin/purchase/add_subparty','Add Party',['class'=>'btn btn-primary pull-right']);?>  
 	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
                <?= form_open('admin/purchase/subparty');?>
                <div class="col-lg-4">
                   <p class="input-group">
                       <input type="text" class="form-control"  name="search" value="<?= set_value('search');?>"  placeholder="Search by Party Name, GST No">
                  </p>                  
                </div>
               <div class="col-lg-3">
                  <p class="input-group">
                    <select class="form-control" name="party_id">
                      <option value="">All Party</option>
                      <?php foreach ($party as $key){ ?>
                      <option value="<?= $key->id;?>" <?php if($this->session->userdata('party_id')==$key->id){echo 'selected="selected"';}?>><?= $key->company;?> </option>
                      <?php }?>
                    </select>                                         
                  </p>
                </div> 
                <div class="col-lg-3">
                  <p class="input-group">
                    <select class="form-control" name="state">
                      <option value="">All State</option>
                      <?php foreach ($state_code as $key){ ?>
                      <option value="<?= $key->state;?>" <?php if($this->session->userdata('state')==$key->state){echo 'selected="selected"';}?>><?= $key->state;?> </option>
                      <?php }?>
                    </select>                                         
                  </p>
                </div> 
                <div class="col-lg-2" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                </div> 
              <?= form_close();?>
              <?= form_open('admin/purchase/report_party',['target'=>'_blank'])?>
                  <input type="hidden" name="table" value="purchase_subparty">
                  <input type="hidden" name="condition" value="<?= $condition;?>">
                  <button class="btn btn-default pull-right" style="margin-bottom: 12px" type="submit"><i class="fa fa-download"></i> All Data</button>
              <?= form_close();?> <div class="clearfix"></div>
              
              <table class="table table-responsive" style="margin-top: 40px" id="example">
                  <thead>
                      <tr>
                        <th>#</th>
                        <th>Parent Party</th>
                        <th>Party Name</th>
                        <th>PAN</th> 
                        <th>GSTIN</th>
                        <th>State</th> 
                        <th>Address </th>
                        <th>Bank Info</th>
                        <th>ACTION</th>     
                      </tr>
                  </thead>
                  <tbody>
                 <?php 
                 if(empty($count)){ $count =0;} else {$count=$count;}   
                   foreach ($res as $key):   $count++;?>
                      <tr class="active">
                        <td><?= $count; ?></td>
                        <td><?= $parent($key->party_id);?></td>
                        <td><?= $key->company;?></td>
                        <td><?= $key->pan;?></td>
                        <td><?= $key->gst;?></td>
                        <td><?= $key->state;?></td> 
                        <td><?= $key->address;?>-<?= $key->pincode;?></td> 
                        <td><?= $key->holder;?><br><?= $key->bank;?><br>
                             A/c. <?= $key->account;?><br>IFSC : <?= $key->ifsc;?></td> 
                         <td width="15%"><?php if(in_array("Add Billing", $GLOBALS['permission'])){
                             echo anchor("admin/purchase/ledger/{$key->party_id}/{$key->id}",'<i class="fa fa-book"></i>',['class'=>'btn btn-warning btn-sm pull-left','title'=>'Ledger','target'=>'_blank']);
                             echo anchor("admin/purchase/edit_subparty/{$key->id}",'<i class="fa fa-edit"></i>',['class'=>'btn btn-primary btn-sm pull-left ml-1']);
                             echo form_open('admin/purchase/delete_subparty',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger btn-sm  ml-1']),
                           form_close(); }?> </td> 
                         
                      </tr>
                   <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
        <div id="report_order" style="display: none"></div>