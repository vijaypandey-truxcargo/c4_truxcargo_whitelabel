  <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title;?></h3>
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
            <div class="col-lg-7">
                  <?= form_open_multipart('admin/remittance/update_cod',['class'=>'form-floating','autocomplete'=>'off']) ?><?= csrf_field() ?>              
          <fieldset>     
            
              <div class="form-group">
                  <label class="control-label">CSV File</label>
                  <input type="file" name="file"  class="form-control"/>
              </div>
                 <div class="form-group">
               <?= form_submit(['name'=>'importSubmit','value'=>'Find','class'=>'btn btn-primary'])?>
             </div>
                 </fieldset>
         <?= form_close();?>
                
              </div> 
              <div class="col-lg-5 mb-4">
                      <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr><th>LR No</th><th>COD Amount</th></tr>
                          </thead>
                          <tbody>
                             <tr><td>253910358</td><td>500</td> </tr>
                          </tbody>
                        </table>
                      </div> 
                    </div> 
          <div class="clearfix"></div>
         
             <?php if(!empty($order)){?> 
                <button onclick="exportTableToCSV('lr.csv')" class="btn btn-danger pull-right">Download</button><br>
                <table class="table table-responsive table-bordered mt-3" id="report">
                  <thead>
                      <tr> <th>#</th> <th>LR No.</th><th>Old COD</th><th>New COD</th><th> Old Profit</th><th> New Profit</th></tr>
                  </thead>
                  <tbody>
               <?php $count =0; foreach ($order as $order):   $count++;?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= $order['lr']; ?></td>
                          <td><?= $order['cod_old']; ?></td>
                          <td><?= $order['cod_new']; ?></td>
                          <td><?= $order['profit_old']; ?></td>
                          <td><?= $order['profit_new']; ?></td>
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
      
     
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
