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
  	    <div class="well1">
                <div class="col-lg-7 mb-4">
             <?= form_open_multipart('admin/remittance/import_profit',['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>     
             <div class="col-lg-12">
              <div class="form-group">
                  <label class="control-label">CSV File</label>
                  <input type="file" name="file"  class="form-control"/>
              </div>
              </div>       
         <div class="col-lg-12">
            <div class="form-group">
               <?= form_submit(['name'=>'importSubmit','value'=>'Find','class'=>'btn btn-primary'])?>
             </div>
         </div>    
          </fieldset>
         <?= form_close();?>
                </div>   
                <div class="col-lg-5 mb-4">
                      <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr><th>LR NO</th></tr>
                          </thead>
                          <tbody>
                             <tr><td>274597990</td> </tr>
                          </tbody>
                        </table>
                      </div> 
                    </div> 
         
         
             <?php if(!empty($order)){?> 
                <div class="col-lg-12 mb-4">
                <button onclick="exportTableToCSV('lr.csv')" class="btn btn-danger pull-right">Download</button><br>
                <table class="table table-responsive table-bordered mt-3" id="report">
                  <thead>
                      <tr> <th>#</th> <th>LR No.</th><th>Profit</th></tr>
                  </thead>
                  <tbody>
               <?php $count =0; foreach ($order as $order):   $count++;?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $order['lr']; ?></td>
                           <td><?= $order['profit']; ?></td>
                       </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>  
                </div>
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
      
     