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
                 <h3>B2B</h3>
                  <?= form_open_multipart('admin/order/import_waybill',['class'=>'form-floating','autocomplete'=>'off'])?>     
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
                 <h3>B2C</h3>
                  <?= form_open_multipart('admin/order/import_awb',['class'=>'form-floating','autocomplete'=>'off'])?>     
              <div class="form-group">
                  <label class="control-label">CSV File</label>
                  <input type="file" name="file"  class="form-control"/>
              </div>
              <div class="form-group">
               <?= form_submit(['name'=>'importSubmit','value'=>'Find','class'=>'btn btn-primary'])?>
             </div>
             <?= form_close();?>
              </div> 
          <div class="clearfix"></div>
           
          </fieldset>
         
             <?php if(!empty($order)){?> 
                <button onclick="exportTableToCSV('lr.csv')" class="btn btn-danger pull-right">Download</button><br>
                <table class="table table-responsive table-bordered mt-3" id="report">
                  <thead>
                      <tr> <th>LR No.</th><th>Waybill</th><th>Mode</th></tr>
                  </thead>
                  <tbody>
               <?php  foreach ($order as $order):?>
                      <tr class="active">
                          <td><?= $order['lr']; ?></td>
                          <td><?= $order['waybill']; ?></td>
                          <td><?= $order['mode']; ?></td>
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