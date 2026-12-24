<div class="content-inner hlo container-fluid pb-0" id="page_layout">       
        <div class="card mt-5">
            <div class="card-body row">
                <div class="col-lg-12"><h4 class="card-title">Verify Remittance Pin</h4></div>
                <div class="col-lg-12">
                   <?php if($this->session->flashdata('error')):?>
                          <div class="alert alert-dismissible <?= $this->session->flashdata('error_class');?>">
                              <strong><?= $this->session->flashdata('error');?></strong>
                          </div>
                  <?php endif;?>
               </div>
                <div class="col-lg-7 offset-md-1">     
                    <?= form_open('remittance/verify_pin',['autocomplete'=>'off'])?>  
                    <input type="hidden" name="method" value="<?= $method;?>">
                            <table class="table no-border">
                                <tr><td width="30%"><strong>Remittance Pin :</strong></td>
                                    <td><input type="text" name="pin" id="pin" value="<?= set_value('pin')?>" maxlength="6" class="form-control" required="required"/>
                                      <span class="alert-danger" id="perror"></span></td>
                                </tr>                                
                            </table>
                           <input type="submit" value="Submit" id="submit1" class="btn btn-primary offset-md-6" />
                      <?= form_close(); ?>       
                </div>
               
                </div>
             </div>         
    </div> 