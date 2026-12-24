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
                <h4 class="text-success">For Party</h4>
                <?= form_open_multipart('admin/purchase/import_party',['class'=>'form-floating','autocomplete'=>'off'])?>              
                <div class="form-group">
                  <label class="control-label">CSV File</label>
                  <input type="file" name="file"  class="form-control"/>
                </div>
                <div class="form-group">
                  <?= form_submit(['name'=>'importSubmit','value'=>'Add Party','class'=>'btn btn-primary'])?>
                </div>
                 <?= form_close();?>
              </div> 
                
              <div class="col-lg-3"></div>
              <div class="col-lg-12">
                 <div class="form-group">
                  <label class="control-label">Sample</label>
                  <table class="table table-bordered pull-right table-striped">
                      <thead>
                          <tr>
                              <th>Party</th>
                              <th>State</th>
                              <th>Pan</th>
                              <th>GST</th>
                              <th>Address</th>
                              <th>Pincode</th>
                              <th>Tax Rate</th>
                              <th>Bank</th>
                              <th>Account No</th>
                              <th>Acc Holder Name</th>
                              <th>IFSC</th>
                          </tr>
                      </thead>
                       
                  </table>
                </div> 
              </div>
          <div class="clearfix"></div>           
          </fieldset>        
         <hr>
        <fieldset>     
             <div class="col-lg-5">
                <h4 class="text-primary">For Sub Party</h4>
                <?= form_open_multipart('admin/purchase/import_subparty',['class'=>'form-floating','autocomplete'=>'off'])?>              
                <div class="form-group">
                  <label class="control-label">CSV File</label>
                  <input type="file" name="file"  class="form-control"/>
                </div>
                <div class="form-group">
                  <?= form_submit(['name'=>'importSubmit','value'=>'Add Sub Party','class'=>'btn btn-warning'])?>
                </div>
                 <?= form_close();?>
              </div> 
                
              <div class="col-lg-3"></div>
              <div class="col-lg-12">
                 <div class="form-group">
                  <label class="control-label">Sample</label>
                  <table class="table table-bordered pull-right table-striped">
                      <thead>
                          <tr>
                              <th>Parent Party</th>
                              <th>Party</th>
                              <th>State</th>
                              <th>Pan</th>
                              <th>GST</th>
                              <th>Address</th>
                              <th>Pincode</th>
                              <th>Tax Rate</th>
                              <th>Bank</th>
                              <th>Account No</th>
                              <th>Acc Holder Name</th>
                              <th>IFSC</th>
                          </tr>
                      </thead>
                       
                  </table>
                </div> 
              </div>
          <div class="clearfix"></div>           
          </fieldset>
         <hr>
         <fieldset>     
             <div class="col-lg-5">
                <h4 class="text-danger">For Purchase Bill</h4>
                <?= form_open_multipart('admin/purchase/import_bill',['class'=>'form-floating','autocomplete'=>'off'])?>              
                <div class="form-group">
                  <label class="control-label">CSV File</label>
                  <input type="file" name="file"  class="form-control"/>
                </div>
                <div class="form-group ">
                  <?= form_submit(['name'=>'importSubmit','value'=>'Add Bill','class'=>'btn btn-danger'])?>
                </div>
                 <?= form_close();?>
              </div> 
                
              <div class="col-lg-3"></div>
              <div class="col-lg-12">
                 <div class="form-group">
                  <label class="control-label">Sample</label>
                  <table class="table table-bordered pull-right table-striped">
                      <thead>
                          <tr>
                              <th>Parent Party</th>
                              <th>Sub Party</th>
                              <th>Date</th>
                              <th>Bill No</th>
                              <th>Particular</th>
                              <th>Taxable Amt</th>
                              <th>Tax Rate</th>
                              <th>Sub Total</th>
                              <th>Tax Amount</th>
                              <th>Grand Total</th>
                          </tr>
                      </thead>
                      <tbody>
                          <tr>
                              <td>Delhivery</td>
                              <td></td>
                              <td>2023-08-01</td>
                              <td>Bill1</td>
                              <td>June Month</td>
                              <td>5000</td>
                              <td>12</td>
                              <td>5000</td>
                              <td>600</td>
                              <td>5600</td>
                          </tr>
                          <tr>
                              <td>Delhivery</td>
                              <td>Delhivery B2C</td>
                              <td>2023-08-01</td>
                              <td>Bill3</td>
                              <td>June Month,July Month</td>
                              <td>5000,8000</td>
                              <td>12,18</td>
                              <td>13000</td>
                              <td>2040</td>
                              <td>15040</td>
                          </tr>
                      </tbody>
                       
                  </table>
                </div> 
              </div>
          <div class="clearfix"></div>
           
          </fieldset>
         
      </div>
    </div>
     
     