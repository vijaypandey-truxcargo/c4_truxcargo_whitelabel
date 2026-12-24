  <script> function validate(form) { return confirm('Do you really want to delete this record ?'); }  </script>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title?></h3>
	  <div class="clearfix"></div>
          <div class="row">
              <div class="col-lg-5 col-sm-12">
                        <div class="card">                          
                            <div class="card-body card-block">
                                <div class="row">
                                    <div class="col-lg-12"><h3 class="mb-1 mt-1">Total Amount : <b> <i class="fa fa-inr"></i> <?= number_format($total,2); ?></b></h3></div>
                                    <div class="clearfix"></div>
                                 </div>
                            </div>
                        </div>
              </div>
              <div class="col-lg-7 col-sm-12">
               <?= form_open('admin/invoice/topay_report',['target'=>'_blank'])?>
                     <input type="hidden" name="condition" value="<?= $condition;?>">
                     <button class="btn btn-default pull-right" style="margin-bottom: 12px; margin-left: 10px" type="submit"><i class="fa fa-download"></i> All Data</button>
                  <?= form_close();?>
               </div>      
        </div>
          <div class="bs-example4" data-example-id="contextual-table">
           <?= form_open('admin/invoice/topay_collection');?>
              <div class="col-lg-3">
                   <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if($this->session->userdata('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->company.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>   
                  </p>
                </div> 
                <div class="col-lg-3"> 
                  <p class="input-group">
                      <input type="text" class="form-control" id="inv" name="inv" value="<?= set_value('inv');?>" placeholder="Search by Invoice No.">
                   </p>
                </div> 
              
              <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All</option>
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
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
                <?= form_close();?>
                 
              
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
                 <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example">
                  <thead>
                      <tr>
                         <th>S.NO</th>
                         <th>UserID</th>  
                         <th>Date</th>  
                         <th>Invoice No </th>                         
                         <th>Amount</th>  
                         <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
               <?php  
               if(empty($count)){ $count =0;} else {$count=$count;} 
               foreach ($invoice as $invoice){$count++; 
                 $log= $user($invoice->login_id);                
               ?>
                <tr>
                    <td><?= $count;?></td>
                    <td><?= '<b>'.$log->username.'</b><br>'.$log->company;?></td>
                    <td width="15%"><?= date('d M,Y',strtotime($invoice->date));?></td>
                    <td width="15%"><?= $invoice->inv;?></td>                    
                    <td><?= round($invoice->amount);?></td>
                     <td width="15%">
                        <?php echo form_open('admin/invoice/delete_topay',['onsubmit'=>'return validate(this);']),
                                 form_hidden('id',$invoice->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger']),
                           form_close(); ?>
                     </td>
                </tr>  
               <?php }?>
                  </tbody>
              </table>
               <p class="pagination"><?php echo $links; ?></p>
               <button class="btn btn-warning mt-3 pull-right" onclick="goto()">Go To</button>
                <input type="hidden" id="url" value="<?= base_url('admin/invoice/topay_collection/');?>" > 
                <input type="text" name="count" class="form-control mt-3 pull-right" id="count" placeholder="Enter Page No" style="width:130px">
          
          </div>
        </div>
         
  <script>
 function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
  