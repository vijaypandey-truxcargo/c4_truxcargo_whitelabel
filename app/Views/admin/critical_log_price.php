    <script>
    function validate(form) {
            return confirm('Do you really want to delete this record ?');   
    }
    </script>
    <div class="master-page clearfix">
        <div class="col-md-12 graphs">
            <div class="xs">
                <h3 class="pull-left">  Price List</h3>
            <?php if(in_array("Add Matrix", $GLOBALS['permission'])){ echo anchor('admin/price/critical_log_import','Import Matrix',['class'=>'btn btn-warning pull-right ml-1']);
            }?>
        <div class="clearfix"></div>
            
    
            <div class="bs-example4" data-example-id="contextual-table" >
                <?= form_open('admin/price/criticalLog');?><?= csrf_field() ?> 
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
                <table class="table table-responsive" id="matrix_table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Panel</th>
                            <th>UserID</th>
                            <th>Zone</th>
                            <th> S1</th>
                            <th> S2</th>
                            <th> W1</th>
                            <th> W2</th>
                            <th> N1</th>
                            <th> N2</th>
                            <th> E1</th>
                            <th> E2</th>
                            <th> NE1</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
            <?php if(empty($count)){ $count =0;} else {$count=$count;}
                foreach ($code as $key):   $count++;  ?>
                        <tr class="active">
                            <td><?= $count; ?></td>
                            <td><?= $key->panel; ?></td>
                            <td><?php if(!empty($key->login_id)){ echo $user($key->login_id);} else {echo 'All';} ?></td>
                            <td><?= $key->zone; ?></td>
                            <td><?= $key->S1; ?></td>   
                            <td><?= $key->S2; ?></td>
                            <td><?= $key->W1; ?></td>
                            <td><?= $key->W2; ?></td>
                            <td><?= $key->N1; ?></td>
                            <td><?= $key->N2; ?></td>
                            <td><?= $key->E1; ?></td>
                            <td><?= $key->E2; ?></td>
                            <td><?= $key->N1; ?></td>
                        
                            <td width="14%"><?php 
                                echo form_open('admin/price/critical_log_delete',['onsubmit'=>'return validate(this);']),
                                    csrf_field(), form_hidden('id',$key->id),
                                    form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger pull-left ml-1']),
                            form_close(); ?> </td>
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