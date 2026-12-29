  <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
             <div style="margin-bottom:15px; width:100%; display:flex; justify-content:space-between; align-items:center;">

            <!-- LEFT TITLE -->
            <h3 style="margin:0;">Add Matrix List</h3> 

            <!-- RIGHT BUTTONS -->
            <div style="display:flex; align-items:center; gap:10px;">

                <!-- Download Sample -->
                <button id="exportSampleBtn" class="btn btn-success">Download Sample</button>
                <?= anchor('admin/matrix/','View Matrix',['class'=>'btn btn-success pull-right']);?>
            </div>
        </div>
		<div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= esc($error_class,'attr');?>">
                      <strong><?= esc($error);?></strong>
                  </div>
                <?php endif;?> 
              </div>
	      <div class="clearfix"></div>
  	    <div class="well1 white">
            <div id="matrixImportResultMessage"></div>
            <?= form_open_multipart('admin/matrix/import_matrix',['class'=>'form-floating','autocomplete'=>'off','id'=>'matrixImportForm'])?><?= csrf_field() ?>
          <fieldset>
            <div class="col-lg-12">
              <div class="alert alert-info">
                  Enter a customer code for customer-specific rates, or ALL for default rates. Each service block requires a service code and a Zone header. Skipped rows appear in the downloaded result report.
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">CSV Price File</label>
                  <input type="file" name="file"  class="form-control"/>
              </div>
              </div>

         <div class="clearfix"></div>
         <div class="col-lg-12">
            <div class="form-group">
               <?= form_submit(['name'=>'importSubmit','value'=>'Import','class'=>'btn btn-primary','id'=>'matrixImportButton'])?>
             </div>
         </div>
          </fieldset>
         <?= form_close();?>
                <div class="col-lg-12 mb-4">
                      <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <tbody>
                               <tr><th>customer_code</th><td>123456789</td><td colspan="14"></td></tr>
                               <tr><th>service_code</th><td>SERVICE_CODE_A</td><td colspan="14"></td></tr>
                               <tr><th>Zone</th><th>N1</th><th>N2</th><th>N3</th><th>N4</th><th>C1</th><th>C2</th><th>W1</th><th>W2</th><th>S1</th><th>S2</th><th>S3</th><th>E1</th><th>E2</th><th>NE1</th><th>NE2</th></tr>
                               <tr><td><b>N1</b></td><td>5</td><td>5.6</td><td>10.6</td><td>7.8</td><td>10.1</td><td>11.5</td><td>11.2</td><td>14.6</td><td>19.6</td><td>7.8</td><td>10.1</td><td>11.5</td><td>11.2</td><td>14.6</td><td>19.6</td></tr>
                               <tr><td><b>N2</b></td><td>5.6</td><td>5.6</td><td>10.6</td><td>9.5</td><td>9.5</td><td>9.5</td><td>11.8</td><td>16.8</td><td>21.8</td><td>9.5</td><td>9.5</td><td>9.5</td><td>11.8</td><td>16.8</td><td>21.8</td></tr>
                               <tr><th>customer_code</th><td>123456789</td><td colspan="14"></td></tr>
                               <tr><th>service_code</th><td>SERVICE_CODE_B</td><td colspan="14"></td></tr>
                               <tr><th>Zone</th><th>N1</th><th>N2</th><th>N3</th><th>N4</th><th>C1</th><th>C2</th><th>W1</th><th>W2</th><th>S1</th><th>S2</th><th>S3</th><th>E1</th><th>E2</th><th>NE1</th><th>NE2</th></tr>
                               <tr><td><b>N1</b></td><td>5</td><td>5.6</td><td>10.6</td><td>7.8</td><td>10.1</td><td>11.5</td><td>11.2</td><td>14.6</td><td>19.6</td><td>7.8</td><td>10.1</td><td>11.5</td><td>11.2</td><td>14.6</td><td>19.6</td></tr>
                               <tr><th>customer_code</th><td>ALL</td><td colspan="14"></td></tr>
                               <tr><th>service_code</th><td>SERVICE_CODE_A</td><td colspan="14"></td></tr>
                               <tr><th>Zone</th><th>N1</th><th>N2</th><th>N3</th><th>N4</th><th>C1</th><th>C2</th><th>W1</th><th>W2</th><th>S1</th><th>S2</th><th>S3</th><th>E1</th><th>E2</th><th>NE1</th><th>NE2</th></tr>
                               <tr><td><b>N1</b></td><td>6</td><td>7</td><td>11</td><td>8</td><td>11</td><td>12</td><td>12</td><td>15</td><td>20</td><td>8</td><td>11</td><td>12</td><td>12</td><td>15</td><td>20</td></tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
      </div>
    </div>

    
    

<script>

    document.getElementById('exportSampleBtn').onclick = function() {
        window.location.href = "<?= site_url('admin/matrix/export_sample_matrix'); ?>";
    };

    document.getElementById('matrixImportForm').addEventListener('submit', function(event) {
        event.preventDefault();

        var form = this;
        var button = document.getElementById('matrixImportButton');
        var messageBox = document.getElementById('matrixImportResultMessage');
        var originalButtonValue = button.value;

        button.disabled = true;
        button.value = 'Importing...';
        messageBox.innerHTML = '<div class="alert alert-info">Matrix import is processing...</div>';

        var formData = new FormData(form);
        formData.append('importSubmit', 'Import');

        fetch(form.action, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        })
        .then(function(response) {
            var token = response.headers.get('X-CSRF-Token'); if (token) { var csrfInput = form.querySelector('input[name="'+csrfName+'"]'); if (csrfInput) csrfInput.value = token; }
            var disposition = response.headers.get('Content-Disposition') || '';
            var encodedMessage = response.headers.get('X-Matrix-Import-Message');
            var messageClass = response.headers.get('X-Matrix-Import-Class') || 'success';

            if (disposition.toLowerCase().indexOf('attachment') !== -1) {
                return response.blob().then(function(blob) {
                    var fileNameMatch = disposition.match(/filename="?([^";]+)"?/i);
                    var fileName = fileNameMatch ? fileNameMatch[1] : 'matrix-import-result.xlsx';
                    var downloadUrl = window.URL.createObjectURL(blob);
                    var downloadLink = document.createElement('a');
                    downloadLink.href = downloadUrl;
                    downloadLink.download = fileName;
                    document.body.appendChild(downloadLink);
                    downloadLink.click();
                    downloadLink.remove();
                    window.URL.revokeObjectURL(downloadUrl);

                    var message = encodedMessage
                        ? decodeURIComponent(encodedMessage)
                        : 'Matrix import completed and Excel report downloaded.';
                    messageBox.innerHTML = '<div class="alert alert-' + messageClass + '"><strong>' + message + '</strong></div>';
                });
            }

            return response.text().then(function(html) {
                var parsedPage = new DOMParser().parseFromString(html, 'text/html');
                var serverMessage = parsedPage.querySelector('.alert strong');
                var newToken = parsedPage.querySelector('input[name="'+csrfName+'"]'); if (newToken) { var csrfInput = form.querySelector('input[name="'+csrfName+'"]'); if (csrfInput) csrfInput.value = newToken.value; }
                var errorMessage = serverMessage ? serverMessage.textContent : 'Matrix import failed. Please check the file and try again.';
                messageBox.innerHTML = '<div class="alert alert-danger"><strong></strong></div>';
                messageBox.querySelector('strong').textContent = errorMessage;
            });
        })
        .catch(function() {
            messageBox.innerHTML = '<div class="alert alert-danger"><strong>Unable to import matrix. Please try again.</strong></div>';
        })
        .finally(function() {
            button.disabled = false;
            button.value = originalButtonValue;
        });
    });
</script>    


<script>
$(function(){ if ($.fn.select2) $('select[name="login_id"],select[name="panel"],select[name="vendor_id"]').each(function(){ if(!$(this).hasClass('select2-hidden-accessible')) $(this).select2({width:'100%'}); }); });
</script>
</div></div>