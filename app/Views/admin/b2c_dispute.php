<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
  	    <h3 class="pull-left"><?= $page_title;?></h3>
            <div class="col-lg-12">
                <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
            </div>
	    <div class="clearfix"></div>
  	    <div class="well1 white">
                
                <fieldset>     
                    <div class="col-lg-5">
                        <h4 class="text-primary">Import B2C Weight Reconciliation</h4>
                        <?= form_open_multipart('admin/weight/import_b2c')?>  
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
                              <th>AWB</th>
                              <th>Weight(gms)</th>
                            </tr>
                         </thead>
                         <tbody>
                            <tr>
                              <td>3856210131320</td>
                              <td>1000</td>
                          </tr>                          
                         </tbody>
                        </table>
                      </div> 
                    </div>
                    </fieldset>
                   
                <hr>
                <?= form_open_multipart('admin/weight/import_b2cdispute',['class'=>'form-floating','autocomplete'=>'off'])?>              
                   <fieldset>     
                    <div class="col-lg-5">
                        <h4 class="text-primary">B2C Dispute Settlement</h4>
                      <div class="form-group">
                        <label class="control-label">CSV File</label>
                        <input type="file" name="file"  class="form-control"/>
                      </div>
                      <div class="form-group">
                         <?= form_submit(['name'=>'importSubmit','value'=>'Update','class'=>'btn btn-primary'])?>
                      </div>
                    </div> 
                    <div class="col-lg-2"></div>
                    <div class="col-lg-5">
                      <div class="form-group">
                        <label class="control-label">Sample</label>
                        <table class="table table-bordered pull-right table-striped">
                         <thead>
                            <tr>
                              <th>AWB</th>
                              <th>Weight(gms)</th>
                            </tr>
                         </thead>
                         <tbody>
                            <tr>
                              <td>3856210131320</td>
                              <td>1000</td>
                          </tr>                          
                         </tbody>
                        </table>
                      </div> 
                    </div>
                    </fieldset>
                <?= form_close();?>      
        
                <?php if(!empty($data)){?> 
                  <button onclick="exportTableToCSV('awb_dispute.csv')" class="btn btn-danger pull-right">Download</button><br>
                  <table class="table table-responsive table-bordered mt-3" id="report">
                    <thead>
                      <tr> <th>User ID</th>  <th>AWB No.</th>  <th>Settle Amt</th> <th>Info</th> </tr>
                    </thead>
                    <tbody>
                   <?php foreach ($data as $order):  ?>
                      <tr>
                          <td><?= $order['user']; ?></td>
                          <td><?= $order['awb']; ?></td>
                          <td><?= $order['amt']; ?></td>
                          <td><?= $order['msg']; ?></td>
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
      
     