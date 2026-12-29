<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
  	   
 		<div class="col-lg-12">
                <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
                </div>
	       <div class="clearfix"></div>
  	       <div class="well1 white">
                   <fieldset>   
                       <div class="col-lg-12">
                             <h3 ><?= $page_title;?> <small>Use for Find Charged Weight and Current weight is matched or not and find Delhivery Charged amt.</small>
                      </h3>
                            
                       </div>
                    <div class="col-lg-5">
                          <?= form_open_multipart('admin/weight/import_dispute',['class'=>'form-floating','autocomplete'=>'off']) ?><?= csrf_field() ?>              
                      <div class="form-group">
                        <label class="control-label">CSV File</label>
                        <input type="file" name="file"  class="form-control"/>
                     </div>
                        <div class="form-group">
                         <?= form_submit(['name'=>'importSubmit','value'=>'Find','class'=>'btn btn-primary'])?>
                        </div>
                         <?= form_close();?>      
                    </div>  
                       <div class="col-lg-2"></div>
                    <div class="col-lg-5">
                        <div class="form-group">
                  <label class="control-label">Sample</label>
                  <table class="table table-bordered pull-right table-striped">
                      <thead>
                          <tr>
                              <th>LR No</th>
                              <th>Weight(kg)</th>
                          </tr>
                      </thead>                       
                  </table>
                </div> 
                    </div>    
                   </fieldset>
                   <hr>
                 <fieldset>     
                    <div class="col-lg-12">
                        <h3>Regenerate Weight Reconcilliation  <small>Add Again Weight Dispute</small></h3>
                    </div>
                       <div class="col-lg-5">
                        <?= form_open_multipart('admin/weight/second_weight',['class'=>'form-floating','autocomplete'=>'off']) ?><?= csrf_field() ?>              
                      <div class="form-group">
                        <label class="control-label">CSV File</label>
                        <input type="file" name="file"  class="form-control"/>
                     </div>
                        <div class="form-group">
                         <?= form_submit(['name'=>'importSubmit','value'=>'Import','class'=>'btn btn-primary'])?>
                        </div>
                         <?= form_close();?>      
                    </div>  
                       <div class="col-lg-2"></div>
                    <div class="col-lg-5">
                        <div class="form-group">
                  <label class="control-label">Sample</label>
                  <table class="table table-bordered pull-right table-striped">
                      <thead>
                          <tr>
                              <th>LR No</th>
                              <th>Weight (kg)</th>
                          </tr>
                      </thead>                       
                  </table>
                </div> 
                    </div>    
                   </fieldset>  
         
             <?php if(!empty($data)){?> 
                <button onclick="exportTableToCSV('lr_dispute.csv')" class="btn btn-danger pull-right">Download</button><br>
                <table class="table table-responsive table-bordered mt-3" id="report">
                    <thead>
                      <tr> <th>User ID</th>  <th>LR No.</th>  <th>Delhivery Weight</th> <th>Charged Weight</th> <th>Charged Amt</th> <th>Delhivery Charged Amt</th><th>Dispute Status</th></tr>
                    </thead>
                  <tbody>
                   <?php foreach ($data as $order):  ?>
                      <tr>
                          <td><?= $order['user']; ?></td>
                          <td><?= $order['lr']; ?></td>
                          <td><?= $order['new_wt']; ?></td>
                          <td><?= $order['old_wt']; ?></td>
                          <td><?= $order['old_total']; ?></td>
                          <td><?= $order['delhivery']; ?></td>
                          <td><?= $order['status']; ?></td>
                       </tr>
                    <?php endforeach;?>
                  </tbody>
              </table>   
            <?php }?>   
      </div>
    </div>
     <div id="report_order" style="display: none"></div> 
            <script>
function downloadCSV(csv, filename) {
    var csvFile;
    var downloadLink;
    csvFile = new Blob([csv], {type: "text/csv"});
    downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    document.body.appendChild(downloadLink);
    downloadLink.click();
}
function exportTableToCSV(filename) {
   var table_id ="report";
    var csv = [];
    var rows = document.querySelectorAll("table#" + table_id + " tr");    
    for (var i = 0; i < rows.length; i++) {
        var row = [], cols = rows[i].querySelectorAll("td, th");        
        for (var j = 0; j < cols.length; j++) 
            row.push(cols[j].innerText);        
        csv.push(row.join(","));        
        }
    downloadCSV(csv.join("\n"), filename);
}  
</script> 
      
     