  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Import  Delhivery Pincode</h3>
             <?= anchor('admin/support/pincodes','View  Pincode',['class'=>'btn btn-success pull-right']);?>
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
                <div class="col-lg-12 mb-4">
            <?= form_open_multipart('admin/support/import_oda',['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>                
            <div class="form-group col-lg-4">
              <label class="control-label">CSV File</label>
             <input type="file" name="file" />
            </div>
          
            
              <div class="form-group col-lg-4">
              <label class="control-label">Panel</label>
              <select name="panel"class="form-control">
                  <option value="10" <?php if(set_value('panel')=='10'){ echo 'selected="selected"';}?>>Dense</option>
                  <option value="8" <?php if(set_value('panel')=='8'){ echo 'selected="selected"';}?>>Cargo</option>
                  <option value="6" <?php if(set_value('panel')=='6'){ echo 'selected="selected"';}?>>Lite</option>
              </select>
             </div>  
              
                <div class="form-group col-lg-4">
                <input type="submit" class="btn btn-primary mt-4" name="importSubmit" value="IMPORT">
             </div>
          </fieldset>
         <?= form_close();?>
                </div>
                <div class="col-lg-12 mb-4">
                      <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr><th>Pincode</th><th>City</th><th>Center</th><th>ODA</th></tr>
                          </thead>
                          <tbody>
                             <tr><td>110085</td><td>Delhi</td><td>Delhi_Libaspur_L (Delhi)</td><td>No</td> </tr>
                              <tr><td>382715</td><td>Kadi</td><td>Kadi_Jadavpura_L (Gujarat)</td><td>ODA</td> </tr>
                          </tbody>
                        </table>
                      </div> 
                    </div> 
                <div class="cleafix"></div>
               
                <div class="col-lg-12 mb-4">
                     <hr>
                <h4>Import City & State</h4>
                <?= form_open_multipart('admin/support/import_city',['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>                
            <div class="form-group col-lg-4">
              <label class="control-label">CSV File</label>
             <input type="file" name="file" />
            </div>
            <div class="form-group col-lg-4">
                <input type="submit" class="btn btn-primary mt-4" name="importSubmit" value="IMPORT">
             </div>
          </fieldset>
         <?= form_close();?>
                </div>
                <div class="col-lg-12 mb-4">
                      <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr><th>Pincode</th><th>City</th><th>State</th></tr>
                          </thead>
                          <tbody>
                             <tr><td>110085</td><td>Delhi</td><td>Delhi</td> </tr>
                              <tr><td>382715</td><td>Kadi</td><td>Gujarat</td> </tr>
                          </tbody>
                        </table>
                      </div> 
                    </div> 
      </div>
    </div>
     
<script>
  function check(){
      var pin = $("#pincode").val();
      if(pin.length!=6){
          document.getElementById("error").innerHTML= "Invalid pincode !";
          return false;
      }
      else{
           $.ajax({  
                     url:"<?php echo base_url() ?>index.php/admin/support/pincode_check",   
                      method:"POST",  
                     data:{[csrfName]: csrfHash,pincode:pin},    
                     success:function(data){ 
                         if(data==0){
                             document.getElementById("error").innerHTML= "";
                         }
                         else { document.getElementById("error").innerHTML= 'This pincode is already exist.';
                         }
                         
                     }  
                });  
          
      }
  }
</script>            
     