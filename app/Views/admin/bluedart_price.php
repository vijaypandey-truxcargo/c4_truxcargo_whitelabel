<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Bluedart  Price List</h3>
          <?php if(in_array("Add Matrix", $GLOBALS['permission'])){ echo anchor('admin/price/bluedart_import','Import Matrix',['class'=>'btn btn-warning pull-right ml-1']);
          }?>
	  <div class="clearfix"></div>
          <?php if ($message = session()->getFlashdata('error')): ?>
              <div class="alert <?= esc(session()->getFlashdata('error_class')); ?>" role="alert">
                  <?= esc($message); ?>
              </div>
          <?php endif; ?>
           
   
        <div class="bs-example4" data-example-id="contextual-table" >
            <?= form_open('admin/price/bluedart');?><?= csrf_field() ?> 
            <div class="col-lg-4">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(session()->get('purchase_price_customer')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(session()->get('purchase_price_customer')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>   
                   </p>
                </div> 
                           
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
               <?= form_close();?>
          
                <table class="table table-bordered table-striped" id="matrix_table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Vendor account</th><th>Mode</th>
                            <th>UserID</th>
                            <th>Zone</th>
                            <th>C2</th>
                            <th>E2</th>
                            <th>N2</th>
                            <th>O2</th>
                            <th>S2</th>
                            <th>W2</th>
                            <th>JK</th>
                            <th>ES</th>
                            <th>NE</th>
                            <th>NT</th>
                            <th>ST</th>
                            <th>WS</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            if(empty($count)){ $count =0;}
                            
                            foreach ($code as $row):  
                            $count++;  
                            ?>
                        <tr class="active">
                            <td><?= $count; ?></td>
                            <td><?= $row->vendor_id === null ? 'NULL' : esc($vendors[$row->vendor_id]->name ?? (string)$row->vendor_id) ?></td>
                            <td><?= esc($row->mode ?? $row->panel) ?></td>
                            <td>
                            <?php 
                                if(!empty($row->login_id)){ 
                                echo $user($row->login_id);
                                }else{
                                echo 'All';
                                }
                                ?>
                            </td>
                            <td><?= $row->zone; ?></td>
                           <td><?= ($row->C2 != 0.00 ? '<b>'.$row->C2.'</b>' : $row->C2); ?></td>
                           <td><?= ($row->E2 != 0.00 ? '<b>'.$row->E2.'</b>' : $row->E2); ?></td>
                            <td><?= ($row->N2 != 0.00 ? '<b>'.$row->N2.'</b>' : $row->N2); ?></td>
                            <td><?= ($row->O2 != 0.00 ? '<b>'.$row->O2.'</b>' : $row->O2); ?></td>
                            <td><?= ($row->S2 != 0.00 ? '<b>'.$row->S2.'</b>' : $row->S2); ?></td>
                            <td><?= ($row->W2 != 0.00 ? '<b>'.$row->W2.'</b>' : $row->W2); ?></td>
                            <td><?= ($row->JK != 0.00 ? '<b>'.$row->JK.'</b>' : $row->JK); ?></td>
                            <td><?= ($row->ES != 0.00 ? '<b>'.$row->ES.'</b>' : $row->ES); ?></td>
                            <td><?= ($row->NE != 0.00 ? '<b>'.$row->NE.'</b>' : $row->NE); ?></td>
                            <td><?= ($row->NT != 0.00 ? '<b>'.$row->NT.'</b>' : $row->NT); ?></td>
                            <td><?= ($row->ST != 0.00 ? '<b>'.$row->ST.'</b>' : $row->ST); ?></td>
                            <td><?= ($row->WS != 0.00 ? '<b>'.$row->WS.'</b>' : $row->WS); ?></td>

                            <td width="12%">
                            <?php if (in_array('Add Matrix', $GLOBALS['permission'])): ?>
                                <a class="btn btn-primary btn-sm" href="<?= site_url('admin/price/bluedart_edit/'.(int)$row->id) ?>" title="Edit zone rates" aria-label="Edit zone rates for <?= esc($row->zone) ?>"><i class="fa fa-pencil" aria-hidden="true"></i></a>
                            <?php endif; ?>
                            <?php 
                                echo form_open('admin/price/bluedart_delete',['onsubmit'=>'return validate(this);','style'=>'display:inline-block']),
                                csrf_field(), form_hidden('id',$row->id),
                                form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger btn-sm']),
                                form_close(); 
                                ?>
                            </td>
                        </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>

              <?= $links; ?>
          </div>
        </div>  

<script>
$(function(){ if ($.fn.select2) $('select[name="login_id"],select[name="panel"],select[name="vendor_id"]').each(function(){ if(!$(this).hasClass('select2-hidden-accessible')) $(this).select2({width:'100%'}); }); });
</script>
</div></div>