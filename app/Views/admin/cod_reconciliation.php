
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title;?></h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">              
              <?php if(in_array("Add Remittance", $GLOBALS['permission'])){ ?>
             <div class="col-md-5" id="importFrm1" style="margin:20px 0 40px">
               <label>Remitted COD</label>
               <?= form_open_multipart('admin/remittance/remitted_cod');?>
               <div class="col-lg-7">  <input type="file" name="file" /></div>
               <div class="col-lg-5">  <input type="submit" class="btn btn-warning" name="importSubmit" value="IMPORT"></div>
               <?= form_close();?>
             </div>
              <div class="col-md-2"></div>
              <div class="col-md-5" id="importFrm1" style="margin:20px 0 40px">
               <label>Received COD</label>
               <?= form_open_multipart('admin/remittance/received_cod');?>
               <div class="col-lg-7">  <input type="file" name="file" /></div>
               <div class="col-lg-5">  <input type="submit" class="btn btn-danger" name="importSubmit" value="IMPORT"></div>
               <?= form_close();?>
             </div>
             <?php }?>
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
              <hr>
              <?= form_open('admin/remittance/reconciliation');?>                
                <div class="col-lg-4"> 
                  <p class="input-group">
                      <input type="text" class="form-control" name="waybill" value="<?= $this->session->userdata('waybill');?>" placeholder="Search by LR No.">
                   </p>
                </div>
                <div class="col-lg-4">
                    <p class="input-group">
                      <select class="form-control" name="status">
                          <option value="All" <?php if($this->session->userdata('status')=='All'){echo 'selected="selected"';}?>>All Status</option>
                          <option value="Remitted" <?php if($this->session->userdata('status')=='Remitted'){echo 'selected="selected"';}?>>Remitted</option>
                          <option value="Received" <?php if($this->session->userdata('status')=='Received'){echo 'selected="selected"';}?>>Received </option>
                      </select>   
                  </p>
                </div>
                <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                </div> 
              <?= form_close();?>   
              <div class="clearfix"></div>
              <hr>
              <div class="clearfix"></div>
                <?= form_open('admin/remittance/recon_report',['target'=>'_blank'])?>
                     <input type="hidden" name="condition" value="<?= $condition;?>">
                     <button class="btn btn-default pull-right" style="margin-bottom: 12px; margin-left: 10px" type="submit"><i class="fa fa-download"></i> All Data</button>
                  <?= form_close();?>
              <div style="width:97% ;overflow-x: scroll">         
                <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%" >
                  <thead>
                      <tr>
                          <th>SNO</th>
                          <th> LR No</th> 
                          <th> Mode</th> 
                          <th>COD Amount</th>  
                          <th>Payable</th>
                          <th>Panel</th>
                          <th>Status</th>
                          <th>Date</th>
                          </tr>
                  </thead>
                  <tbody>
               <?php  foreach ($arr as $key){ $count++;
                     $lr = $info($key->lr);
               ?>
                      <tr class="">
                          <td><?= $count;?></td>
                          <td><?= $key->lr;?></td>
                          <td><?php if($lr->topay=='Yes'){echo 'Topay';}
                                    else if($lr->ftopay=='Yes'){ echo 'Franchise Topay';}
                                    else {echo 'COD';}?>
                          </td>
                          <td><?= $lr->amount;?></td>
                          <td><?php if($lr->topay=='Yes'){echo 0;}
                                    else if($lr->ftopay=='Yes'){ echo $lr->profit;}
                                    else {echo $lr->amount;}?>
                          </td>
                          <td><?= $lr->panel;?></td>
                          <td><?= $key->status;?></td>
                          <td><?= $key->date;?></td>
                         </tr>   
               <?php }?>
                  </tbody>
              </table>
               </div>     
                <p class="pagination"><?php echo $links; ?></p>
                
             </div>           
        </div>
        <div id="report_order" style="display: none"></div> 