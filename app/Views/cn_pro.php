<div class="content-inner hlo container-fluid pb-0" id="page_layout">
        <div class="row mb-2 logis my-5">
            <div class="col-12 col-xl-8 col-sm-6">
                <h3><?= $page_title;?></h3>
            </div>                 
            <div class="col-12 col-xl-4 col-sm-6">
                <a href="<?= base_url('billing/cn');?>" class="pull-right btn btn-success rounded-pill m-2"><i class="fa fa-reply"></i> Back</a>
            </div> 
        </div> <div class="row">
        <div class="col-md-12">
            <div class="weight_reconcilation_bg" style="padding: 2rem">
             <?= form_open('billing/processing_cn/',['class'=>'rate_form']);?>
               <div class="row">                  
                <div class="col-lg-3">                      
                    <p class="form-group">
                        <input type="text" class="form-control" name="notes" value="<?= set_value('notes');?>" placeholder="Search By LR No">                 
                    </p>
                </div>
                <div class="col-lg-3"> 
                  <p class="form-group">
                      <input type="text" class="form-control" name="inv" value="<?= set_value('inv');?>" placeholder="Invoice No.">
                   </p>
                </div> 
                
                <div class="col-lg-3">
                  <p class="form-group">  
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
                      <input type="submit" name="apply" value="Apply"  class="btn btn-success btn-green-gradient ">        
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
                         <th>Particulars</th>
                         <th>Amount</th>
                         <th>Invoice No </th>                          
                        </tr>
                    </thead>
                    <tbody>  
                     <?php    foreach ($memo as $invoice){  ?>
                  <tr>
                    <td width="13%"><?= date('d M,Y',strtotime($invoice->date));?></td>
                    <td width="32%">Weight Settlement For LR No : <?= str_replace(',',', ',$invoice->lr);?></td>
                    <td width="14%"><?= number_format($invoice->amount,2);?></td>
                    <td width="15%"><?= $invoice->title.$invoice->invoice_no;?></td>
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
            
   