<style>.frm{background: #fff; padding: 10%; border-radius: 32px ;border: 2px dashed #7939CC }</style>
<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3>Manage Documents</h3>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <?php if($this->session->flashdata('error')):?>
                <div class="alert alert-dismissible <?= $this->session->flashdata('error_class');?>">
                    <strong><?= $this->session->flashdata('error');?></strong>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-lg-7">   
             <?= form_open_multipart('all/save_docs',['autocomplete'=>'off','class'=>'frm'])?>   
                <div class="w-100">
                    <div class="form-group row">
                        <label class="control-label col-sm-4 align-self-center mb-0 fw-bold" >LR No. <span class="red">*</span>:</label>
                        <div class="col-sm-8">
                            <div class="form-group w-100">
                              <select name="lrnum" id="lrnum" class="form-select form-control rounded-pill choose" required="required">
                                <option value="">Select Any One</option>
                                <?php foreach($order as $order){?>
                                     <option value="<?= $order->lrnum;?>"> <?= $order->lrnum;?></option>
                                <?php } ?>
                            </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-sm-4 align-self-center mb-0 fw-bold">Documents <span class="red">*</span>:</label>
                        <div class="col-sm-8">
                            <input type="file" class="form-control rounded-pill" name="doc" required="required"/><small>(Max size: 200KB & Format:jpg, png, pdf)</small> 
                        </div>
                    </div>


                    <div class="text-center mt-5">
                        <input type="submit" value="Upload Document" class="btn btn-success btn-green-gradient rounded-pill" />
                    </div>
                </div>           
            <?= form_close();?>
        </div>
        
       <div class="col-lg-12 mt-3">
          <div class="card">
            <div class="card-body">
              <div class="table-responsive border rounded">
                <table class="table">
                    <thead>
                        <tr>
                            <th> Date</th>
                            <th>LR No.</th>
                            <th>Documents</th>
                            <th> Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php  foreach ($b2b as $key){ ?>
                    <tr>
                      <td><?= date('d M, Y',strtotime($key->date));?></td>
                      <td><?= $key->lrnum;?></td>
                      <td><a href="<?= base_url("uploads/docs/{$key->doc}");?>" target="_blank" class="btn btn-success rounded-pill" download=""><i class="fa fa-download"></i> </a></td>
                      <td><?= $key->remark;?></td>
                   </tr>
                   <?php }?>
                 </tbody>
                </table>
                <p class="pagination"><?php echo $links; ?></p>  
              </div>
            </div>
          </div> 
       </div>
    </div>
</div> 
    
    	 