 <style>
     #example_paginate,#example_filter{display:block;}
</style>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title;?></h3>
 	  <div class="clearfix"></div>
          
          <div class="bs-example4" data-example-id="contextual-table">   
          <div class="col-lg-12 p-0">
           <?= form_open("admin/invoice/online/");?>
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
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
                <?= form_close();?>  
                 </div> 
                  <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 98%;"  id="example">
                  <thead>
                      <tr>
                          <th>S.NO</th>
                         <th> Date </th>
                         <th>Invoice No </th>  
                         <th>UserID </th>  
                         <th>Amount</th>
                         <th>Transaction Id</th> 
                       </tr>
                  </thead>
                  <tbody>
               <?php $count=0;foreach ($memo as $memo){ $count++;
                   $res = $inv($memo->invoice_no);
                   if($res){
                ?>
                <tr>
                    <td width="3%"><?= $count;?></td>
                    <td width="13%"><?= date('d-m-Y',strtotime($memo->date));?></td>
                    <td width="15%"><?= $res->title.$res->invoice_no;?></td>
                     <td width="15%"><?= $user($res->login_id);?></td>
                    <td width="14%"><?= number_format($memo->amount,2);?></td>
                     <td width="13%"><?= str_replace('Transaction Id','',$memo->notes);?></td>
                </tr> 
                 <?php }  else { ?>
                     <td width="3%"><?= $count;?></td>
                    <td width="13%"><?= date('d-m-Y',strtotime($memo->date));?></td>
                    <td width="15%"></td>
                     <td width="15%"></td>
                    <td width="14%"><?= number_format($memo->amount,2);?></td>
                     <td width="13%"><?= str_replace('Transaction Id','',$memo->notes);?></td>
                </tr> 
               <?php } } ?>
                  </tbody>
              </table>
           </div>
        </div> 