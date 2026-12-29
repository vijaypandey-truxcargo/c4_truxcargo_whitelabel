
 <style>
     .dropbtn {
     background-color: #ffffff;
    color: #585757;
    padding: 6px;
    font-size: 20px;
    border: none;
    cursor: pointer;
    border-radius: 50%;
    width: 34px;
    height: 34px;
    border: 1px solid #585757;
    line-height: 20px;
}

.dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: 115px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
  right:0;
}

.dropdown-content a, .dropdown-content button {
  color: black;
    padding: 7px 16px;
    text-decoration: none;
    display: block;
    border: 0;
    background: no-repeat;
}

.dropdown-content a:hover {
    background-color: #000000;
    color: #fff;}

.dropdown:hover .dropdown-content {
  display: block;
}

.dropdown:hover .dropbtn {
 background-color: #FFC107;
    color: #fff;
    border-color: #fff;
} 
.mb-2{ margin-bottom: 20px}</style>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">GSTR1 For <?= $gst;?></h3>          
	  <div class="clearfix"></div>
           <div class="bs-example4" data-example-id="contextual-table">
                <?= form_open('admin/report/report_gstr1_info',['target'=>'_blank']) ?><?= csrf_field() ?>
                     <input type="hidden" name="gst" value="<?= $gst;?>">
                     <button class="btn btn-default pull-right" style="margin-bottom: 12px" type="submit"><i class="fa fa-download"></i> All Data</button>
                  <?= form_close();?>  
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
                 <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 98%;"  id="example2">
                  <thead>
                      <tr>
                         <th>S.NO</th>
                         <th>UserId</th> 
                         <th>Particular</th> 
                         <th>Date </th>
                         <th>Invoice No </th>                          
                         <th>Invoice Value</th> 
                         <th>TDS</th> 
                         <th>CN</th> 
                         <th>DN</th> 
                         <th>Paid</th> 
                         <th>Unpaid</th>
                         <th>Status</th>  
                         <th></th>
                      </tr>
                  </thead>
                  <tbody>
               <?php    if(empty($count)){ $count =0;} else {$count=$count;} 
               foreach ($invoice as $invoice){$count++; 
               $log= $user($invoice->login_id);
               $cn = $credit($invoice->id,'B2B');
               $dn = $debit($invoice->id,'B2B');
               $tx = $tax($invoice->id,'B2B');
               ?>
                <tr>
                    <td><?= $count;?></td>
                    <td><?php if(!empty($log)){ echo '<b>'.$log->username.'</b><br>'.$log->company.'<br>('.$log->wallet.') '; } else { echo 'NA';}?></td>
                     <td width="13%">B2B <?= $invoice->note;?></td>
                     <td width="13%"><?= date('d M,Y',strtotime($invoice->end_date));?></td> 
                    <td width="15%"><?= $invoice->title.$invoice->invoice_no;?></td>
                    <td width="14%"><?= number_format($invoice->amount,2);?></td>
                    <td width="13%"><?= number_format($tx,2);?></td>
                    <td width="13%"><?= number_format($cn,2);?></td>
                    <td width="13%"><?= number_format($dn,2);?></td>
                    <td width="13%"><?= number_format($invoice->paid,2);?></td>
                    <td width="13%"><?= number_format($invoice->unpaid,2);?></td>
                    <td width="10%"><span class="status <?= $invoice->status;?>"><?= $invoice->status;?></span></td>
                    <td><?php echo anchor("admin/invoice/b2b_invoice_info/{$invoice->id}",'<i class="fa fa-eye"></i> ',['class'=>'btn btn-primary']);?> </td>                      
                </tr>  
               <?php }
               foreach ($invoice1 as $invoice1){$count++; 
                 $log= $user($invoice1->login_id);
                   $cn = $credit($invoice1->id,'B2C');
                   $dn = $debit($invoice1->id,'B2C');
                   $tx = $tax($invoice1->id,'B2C');
               ?>
                <tr>
                    <td><?= $count;?></td>
                    <td><?= '<b>'.$log->username.'</b><br>'.$log->company;?></td>
                    <td>B2C</td>
                    <td width="15%"><?= date('d M,Y',strtotime($invoice1->end_date));?></td>
                    <td width="15%"><?= $invoice1->title.$invoice1->invoice_no;?></td>                    
                    <td><?= round($invoice1->amount);?></td>
                     <td width="13%"><?= number_format($tx,2);?></td>
                    <td width="13%"><?= number_format($cn,2);?></td>
                    <td width="13%"><?= number_format($dn,2);?></td>
                    <td><?= round($invoice1->amount-$invoice1->unpaid);?></td>
                    <td><?= round($invoice1->unpaid);?></td>
                    <td><span class="status <?= $invoice1->status;?>"><?= $invoice1->status;?></span></td>
                     <td width="15%">
                         <?php echo anchor("admin/invoice/b2c_invoice_info/{$invoice1->id}",'<i class="fa fa-eye"></i>',['class'=>'btn btn-primary']);?> 
                         
                     </td>
                </tr>  
               <?php }?>
                  </tbody>
              </table>
                <div><?php echo $links; ?></div>
                
          </div>
        </div>
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
