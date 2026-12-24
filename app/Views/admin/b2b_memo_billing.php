 <div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">All B2B Memo</h3>
 	  <div class="clearfix"></div>           
          <div class="bs-example4" data-example-id="contextual-table">               
           <?= form_open('admin/invoice/memo');?>
               
                 <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="method" >
                          <option value="All" <?php if($this->session->userdata('method')=='All'){echo 'selected="selected"';}?>>All Method</option>
                          <option value="Cash" <?php if($this->session->userdata('method')=='Cash'){echo 'selected="selected"';}?>>Cash</option>
                          <option value="Cheque" <?php if($this->session->userdata('method')=='Cheque'){echo 'selected="selected"';}?>>Cheque</option>
                          <option value="Wallet" <?php if($this->session->userdata('method')=='Wallet'){echo 'selected="selected"';}?>>Wallet</option>
                          <option value="Bank Payment" <?php if($this->session->userdata('method')=='Bank Payment'){echo 'selected="selected"';}?>>Bank Payment</option>
                          <option value="Credit Note" <?php if($this->session->userdata('method')=='Credit Note'){echo 'selected="selected"';}?>>Credit Note</option>
                          <option value="Razar Pay" <?php if($this->session->userdata('method')=='Razar Pay'){echo 'selected="selected"';}?>>Razar Pay</option>
                          <option value="PayTm" <?php if($this->session->userdata('method')=='PayTm'){echo 'selected="selected"';}?>>PayTm</option>
                     </select>                     
                  </p>
                  </div> 
                
                <div class="col-lg-3"> 
                  <p class="input-group">
                      <input type="text" class="form-control" name="notes" value="<?= set_value('notes');?>" placeholder="Search by Notes">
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
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
                <?= form_close();?>
               
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
                 <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 98%;"  id="example">
                  <thead>
                      <tr>
                         <th>S.NO</th>
                         <th>UserId</th>
                         <th>Invoice No </th>   
                         <th>Amount</th> 
                         <th>Method</th>  
                         <th>Notes</th>  
                         <th>Date </th>
                      </tr>
                  </thead>
                  <tbody>
               <?php    if(empty($count)){ $count =0;} else {$count=$count;} 
               foreach ($invoice as $invoice){$count++;
                 $inv = $inv_info($invoice->invoice_no);
                 $log= $user($inv->login_id);
              
               ?>
                <tr>
                    <td><?= $count;?></td>
                    <td><?php if(!empty($log)){ echo '<b>'.$log->username.'</b><br>'.$log->company.'<br>('.$log->wallet.') '; } else { echo 'NA';}?></td>
                    
                    <td><?= $inv->title.$inv->invoice_no?></td>
                    <td><?= number_format($invoice->amount,2);?></td>
                    <td><?= $invoice->method;?></td>
                    <td width="13%"><?= $invoice->notes;?></td>
                    <td><?= date('d-M-Y',strtotime($invoice->date));?></td>
                </tr>  
               <?php }?>
                  </tbody>
              </table>
                <p class="pagination"><?php echo $links; ?></p>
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
  