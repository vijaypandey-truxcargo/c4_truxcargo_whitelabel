 <div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title;?></h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
             
              <div class="clearfix"></div>               
                <?= form_open('admin/report/gstr1') ?><?= csrf_field() ?>
                <div class="col-lg-3">
                   <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id']??'')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(($filters['login_id']??'')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>   
                  </p>
                </div> 
                <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="year" >
                          <option value="All" <?php if(($filters['year']??'')=='All'){echo 'selected="selected"';}?>>All Financial Year</option>
                           <?php for($i=2022;$i<date('Y')+1;$i++){ $y= $i.'-'.substr(($i+1),2); $tc= 'TC/'.$y.'/'?>
                          <option value="<?= $tc;?>" <?php if(($filters['year']??'')==$tc){echo 'selected="selected"';}?>><?= $y;?></option>
                           <?php }?>
                    </select>                     
                  </p>
               </div>
                <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="quater" >
                          <option value="All" <?php if(($filters['quater']??'')=='All'){echo 'selected="selected"';}?>>All Quarterly</option>
                          <option value="04-06" <?php if(($filters['quater']??'')=='04-06'){echo 'selected="selected"';}?>>Apr-Jun</option>
                          <option value="07-09" <?php if(($filters['quater']??'')=='07-09'){echo 'selected="selected"';}?>>July-Sep</option>
                          <option value="10-12" <?php if(($filters['quater']??'')=='10-12'){echo 'selected="selected"';}?>>Oct-Dec</option>
                          <option value="01-03" <?php if(($filters['quater']??'')=='01-03'){echo 'selected="selected"';}?>>Jan-Mar</option>
                    </select>                     
                  </p>
                  </div>
               
              <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="month">
                          <option value="All">All Month</option>
                          <?php for($i=01;$i<13;$i++){ $m = sprintf("%02d", $i);?>
                          <option value="<?= $m;?>" <?php if(($filters['month']??'')==$m){echo 'selected="selected"';}?>><?= date("F", mktime(0, 0, 0, $m, 10));;?></option>
                          <?php }?>
                      </select>                     
                  </p>
                  </div> 
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary"> <a class="btn btn-default" href="<?= site_url('admin/report/gstr1/all') ?>">Reset</a>        
                  </p>                  
                  </div> 
                <?= form_close();?>
                      <?= form_open('admin/report/report_gstr1',['target'=>'_blank']) ?><?= csrf_field() ?>
                                                               <button class="btn btn-default pull-right" style="margin-bottom: 12px" type="submit"><i class="fa fa-download"></i> All Data</button>
                  <?= form_close();?> 
                <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example2">
                  <thead>
                    <tr>
                       <th> Party Info</th>  
                       <th>Particulars</th>
                       <th>Count </th>
                       <th>Taxable Amt</th>
                       <th>IGST	</th>
                       <th>CGST</th>
                       <th>SGST </th>
                       <th>Tax Amt</th>
                       <th>Inv. Amt</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($invoice as $invoice){ $g = trim($invoice['gst']);?>
                    <tr>
                        <td><a href="<?= site_url("admin/report/gstr1_info/{$g}");?>" target="_blank"><?= $invoice['party'];?><br><?= $invoice['gst'];?></a></td>
                        <td><?= $invoice['particular'];?></td>
                        <td><?= $invoice['count'];?></td>
                        <td><?= $invoice['taxable'];?></td>
                        <td><?= $invoice['igst'];?></td>
                        <td><?= $invoice['cgst']/2;?></td>
                        <td><?= $invoice['cgst']/2;?></td>
                        <td><?= $invoice['igst']+$invoice['cgst'];?></td>
                        <td><?= $invoice['inv_amt'];?></td>
                    </tr>
                    <?php }?>    
                  </tbody>
                   
              </table>
                <div><?php echo $links; ?></div>
           </div>
           
        </div>
        <div id="report_order" style="display: none"></div> 
        <div class="modal fade none-border" id="reply">
    <div class="modal-dialog">
        <div class="modal-content" id="reply1"> 
        </div>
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
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
