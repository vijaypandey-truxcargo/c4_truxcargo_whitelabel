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
                    <?= form_open_multipart('admin/delhivery/import_bill',['class'=>'form-floating','autocomplete'=>'off'])?>              
                     <div class="col-lg-5">
                      <div class="form-group">
                        <label class="control-label">CSV File</label>
                        <input type="file" name="file"  class="form-control"/>
                     </div>
                     <div class="form-group">
                         <?= form_submit(['name'=>'importSubmit','value'=>'Find','class'=>'btn btn-primary'])?>
                        </div>    
                    </div>  
                       <div class="col-lg-2"></div>   
                    <div class="col-lg-5">
                          <label class="control-label">Sample</label>
                  <table class="table table-bordered pull-right table-striped">
                      <thead>
                          <tr>
                              <th>LR Number</th>                              
                          </tr>
                      </thead>
                      <tbody>
                          <tr>
                              <td>245943319</td>
                          </tr>
                      </tbody>
                       
                  </table>
                    </div>    
                    <?= form_close();?>         
                   </fieldset>
                
         
             <?php if(!empty($data)){?> 
                <button onclick="exportTableToCSV('lr_billing.csv')" class="btn btn-danger pull-right">Download</button><br>
                <table class="table table-responsive table-bordered mt-3" id="report">
                    <thead>
                      <tr> <th>LR No.</th> <th>Invoice No</th>  <th>Party Name</th> <th>Freight Amt.</th> </tr>
                    </thead>
                  <tbody>
                   <?php foreach ($data as $order):  ?>
                      <tr>
                          <td width="20%"><?= $order['lr']; ?></td>
                          <td><?= $order['inv']; ?></td>
                          <td><?= $order['party']; ?></td>
                          <td><?= $order['amt']; ?></td>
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
      
     