<style>.On{color: green;} .Off{color: red}</style>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title?></h3>
             <?php echo anchor('admin/purchase/add_bill','Add Purchase',['class'=>'btn btn-primary pull-right']);?>  
 	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
                <?= form_open('admin/purchase/bill');?>
                <div class="col-lg-3">
                   <p class="input-group">
                       <input type="text" class="form-control"  name="bill_no" value="<?= set_value('bill_no');?>"  placeholder="Search by Bill No">
                  </p>                  
                </div>
               <div class="col-lg-3">
                  <p class="input-group">
                    <select class="form-control" name="party_id" id="party_id" >
                      <option value="All">All Party</option>
                      <?php foreach ($party as $key){ ?>
                      <option value="<?= $key->id;?>" <?php if($this->session->userdata('party_id')==$key->id){echo 'selected="selected"';}?>><?= $key->company;?> </option>
                      <?php }?>
                    </select>                                         
                  </p>
                </div> 
                <div class="col-lg-3">
                  <p class="input-group">
                    <select class="form-control" name="sub_id" id="sub_id">
                      <option value="All">All Sub Party</option>
                      <?php foreach ($sub_party as $key){ ?>
                      <option value="<?= $key->id;?>" <?php if($this->session->userdata('sub_id')==$key->id){echo 'selected="selected"';}?>><?= $key->company;?> </option>
                      <?php }?>
                    </select>                                         
                  </p>
                </div>
                <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All Date</option>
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
                <div class="col-lg-2" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                </div> 
              <?= form_close();?>
              <?= form_open('admin/purchase/report_bill',['target'=>'_blank'])?>
                  <input type="hidden" name="condition" value="<?= $condition;?>">
                  <button class="btn btn-default pull-right" style="margin-bottom: 12px" type="submit"><i class="fa fa-download"></i> All Data</button>
              <?= form_close();?> <div class="clearfix"></div>
              <div class="card">
                        <div class="card-header"><strong>Overview</strong> </div>
                        <div class="card-body card-block">
                            <div class="row">
                                <div class="col-lg-4"><p style="color:#5e35b1">Taxable Amt : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($tamt,2); ?></b></h3></div>
                                <div class="col-lg-4"><p style="color:#0bb57e">Tax Amt : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($tax,2); ?></b></h3></div>
                                <div class="col-lg-4"><p> <span style="color:green">Total Amt</span>: </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($total,2); ?></b></h3></div>
                                <div class="col-lg-12 mt-4"></div>
                                <div class="col-lg-4"><p> <span style="color: #07cdae">TDS</span>: </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($tds,2); ?></b></h3></div>
                                <div class="col-lg-4"><p> <span style="color:blueviolet">Paid</span>: </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($paid,2); ?></b></h3></div>
                                <div class="col-lg-4"><p> <span style="color:red">Remaining Balance</span>: </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($total-$paid,2); ?></b></h3></div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
              <table class="table table-responsive" style="margin-top: 40px" id="example">
                  <thead>
                      <tr>
                        <th>Date</th>
                        <th>Bill No</th> 
                        <th>Party Party</th>
                        <th>Sub-Party</th>
                        <th>Particulars</th>
                        <th>Taxable Amt</th> 
                        <th>Tax Amt</th>
                        <th>Total </th>
                        <th>TDS</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>ACTION</th>     
                      </tr>
                  </thead>
                  <tbody>
                 <?php 
                   foreach ($res as $key): ?>
                      <tr class="active">
                          <td><?= date('d-M-Y', strtotime($key->date));?></td> 
                          <td><?= $key->bill_no;?></td>
                          <td><?= $parent($key->party_id);?></td>
                          <td><?= $sub($key->sub_id);?></td>
                          <td><?= $key->particular;?></td>
                          <td><?= $key->subtotal;?></td>
                          <td><?= $key->tax_amt;?></td>
                          <td><?= $key->total;?></td> 
                          <td><?= $key->tds;?></td> 
                          <td><?= $key->paid;?></td> 
                          <td><?= $key->total-$key->paid;?></td> 
                         <td width="10%"><?php if(in_array("Add Billing", $GLOBALS['permission'])){ echo anchor("admin/purchase/edit_bill/{$key->id}",'<i class="fa fa-edit"></i>',['class'=>'btn btn-primary pull-left  btn-sm']);
                             echo form_open('admin/purchase/delete_bill',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger ml-1 btn-sm']),
                           form_close(); }?> </td>
                      </tr>
                   <?php endforeach;?>
                  </tbody>
              </table>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
        <div id="report_order" style="display: none"></div>
        <script>
        $('#party_id').on('change', function () { 
            var sub = $("#sub_id").val();
           $.ajax({  
             url:"<?php echo base_url() ?>index.php/admin/purchase/find_subparty",   
             method:"POST",  
             data:{[csrfName]: csrfHash,party_id:this.value}, 
             beforeSend: function() { $('#loader').css('display', 'block');  }, 
             success:function(data){  $('#loader').css('display', 'none');  document.getElementById("sub_id").innerHTML= data;       }  
           }); 
            
        }); 
        function dateSearch(){
           $('#apply').css('display', 'block');
           var opt = $("#date option:selected").val();
           if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
           else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
        }
        </script>