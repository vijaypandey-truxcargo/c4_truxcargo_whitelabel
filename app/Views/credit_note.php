<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $page_title;?></h3>
        </div>
        <div>      
          <a href="<?= base_url('billing/report_cn');?>" target="_blank" class="btn btn-warning btn-report pull-right ml-1 mb-2"><i class="fa fa-download"></i>  Report</a>
                <a href="<?= base_url('billing/processing_cn');?>" class="btn btn-danger rounded-pill pull-right mr-1">  Processing CN</a>
           
        </div> 
    </div>    
     
    <div class="row">
        <div class="col-md-12">
            <div class="weight_reconcilation_bg" style="padding: 2rem">
             <?= form_open('billing/cn/',['class'=>'rate_form']);?>
            <div class="row">
                <div class="col-lg-3">
                  <p class="form-group">  
                      <select class="form-control form-select" name="type">
                          <option value="All" <?php if($this->session->userdata('type')=='All'){echo 'selected="selected"';}?>>All Type</option>
                          <option value="Today" <?php if($this->session->userdata('type')=='Today'){echo 'selected="selected"';}?>>Weight Reconcillation</option>
                          <option value="Damage" <?php if($this->session->userdata('type')=='Damage'){echo 'selected="selected"';}?>>Damage</option>
                          <option value="Lost" <?php if($this->session->userdata('type')=='Lost'){echo 'selected="selected"';}?>>Lost</option>
                      </select>                     
                  </p>
                  </div> 
                <div class="col-lg-3">                      
                    <p class="form-group">
                        <input type="text" class="form-control" name="notes" value="<?= set_value('notes');?>" placeholder="Particulars">                 
                    </p>
                </div>
                <div class="col-lg-3"> 
                  <p class="form-group">
                      <input type="text" class="form-control" name="inv" value="<?= set_value('inv');?>" placeholder="Invoice No.">
                   </p>
                </div> 
                <div class="col-lg-3"> 
                  <p class="form-group">
                      <input type="text" class="form-control" name="cno" value="<?= set_value('cno');?>" placeholder="CN No">
                   </p>
                </div> 
                <div class="col-lg-3">
                  <p class="form-group">  
                      <select class="form-control form-select" name="date" id="date" onchange="dateSearch()">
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
                  <p class="form-group">
                      <input type="date" name="date1" class="form-control" value="<?= $this->session->userdata('date1');?>">        
                  </p>
                  </div>
                  <div class="col-lg-3" id="show1" style="display:<?php if($this->session->userdata('date2')){echo 'block';} else {echo 'none';}?>">
                  <p class="form-group">
                      <input type="date" name="date2" class="form-control" value="<?= $this->session->userdata('date2');?>">        
                  </p>
                  </div>
                <div class="border-end" style="width: 1%; height: auto"></div>       
                  <div class="col-lg-2" id="apply">
                  <p class="form-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-success btn-green-gradient ">        
                  </p>                  
                  </div> 
            </div>
            <?= form_close();?>
          </div>
        </div>    
        <div class="col-lg-12 mt-3">
           <div class="card">
             <div class="card-body">
                <div class="table-responsive border rounded">
                  <table class="table">
                    <thead>
                        <tr> 
                         <th>Date </th>
                         <th>CN No</th>
                         <th>Particulars</th>
                         <th>Amount</th>
                         <th>Invoice No </th>                          
                         <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>  
                     <?php  foreach ($memo1 as $invoice){  ?>
                  <tr>
                    <td width="13%"><?= date('d M,Y',strtotime($invoice->date));?></td>
                    <td width="15%"><?= $invoice->prefix.$invoice->cno;?></td>  
                    <td width="32%"><?= str_replace(',',', ',$invoice->notes);?></td>
                    <td width="14%"><?= number_format($invoice->amount,2);?></td>
                    <td width="15%"><?= $invoice->title.$invoice->invoice_no;?></td>
                    <td><?php echo anchor("billing/cn_info/{$invoice->id}/b2c",'<i class="fa fa-eye"></i> CN',['class'=>'btn btn-primary btn-dispute rounded-pill']);?>   </td>                      
                </tr>  
               <?php } foreach ($memo as $invoice){  ?>
                  <tr>
                    <td width="13%"><?= date('d M,Y',strtotime($invoice->date));?></td>
                    <td width="15%"><?= $invoice->prefix.$invoice->cno;?></td>  
                    <td><?= str_replace(',',', ',$invoice->notes);?></td>
                    <td width="14%"><?= number_format($invoice->amount,2);?></td>
                    <td width="15%"><?= $invoice->title.$invoice->invoice_no;?></td>
                    <td><?php echo anchor("billing/cn_info/{$invoice->id}/b2b",'<i class="fa fa-eye"></i> CN',['class'=>'btn  btn-primary btn-dispute rounded-pill']);?>   </td>                      
                </tr>  
               <?php }?>
                  </tbody>
                </table>
                  <p class="pagination"><?php echo $links; ?></p>
             </div>
         </div>
    </div> 
        </div>
    </div>
</div>

        
   