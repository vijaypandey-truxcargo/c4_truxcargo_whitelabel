<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
          <h3 class="pull-left"><?= $page_title?></h3>
           <?=form_open('admin/profit/report_b2b',['target'=>'_blank']); ?>
                <input type="hidden" name="con" value="<?= $condition?>">
                <button type="submit" class="btn btn-default pull-right" style="margin-left: 12px" ><i class="fa fa-download"></i> All Data</button>
                <?= form_close();?>  
          <?php echo anchor('admin/profit/add','Import Billing',['class'=>'btn btn-primary pull-right']);?>
	      <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
              <div class="row">
              <div class="col-xs-12 col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>Overview</strong> 
                            </div>
                            <div class="card-body card-block">
                                <div class="row">
                                    <div class="col-lg-3"><p style="color:#0bb57e">Truxcargo Weight<h3 class="mb-0 mt-1"><b> <?= number_format($tweight/1000,2); ?> Ton</b></h3></div>
                                    <div class="col-lg-3"><p>Shipper Weight : </p><h3 class="mb-0 mt-1"><b> <?= number_format($weight/1000,2); ?> Ton</b></h3></div>
                                    <div class="col-lg-3"><p> Weight Diff: </p><h3 class="mb-0 mt-1"><b> <?= number_format(($tweight-$weight)/1000,2); ?> Ton</b></h3></div>
                                    <div class="col-lg-3"><p style="color:#0bb57e">Sale : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($tamt,2); ?></b></h3></div>
                                   
                                   <div class="col-lg-12 mt-4"></div> 
                                    <div class="col-lg-3"><p style="color:#5e35b1">Purchase : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($amt,2); ?></b></h3></div>
                                   
                                    <div class="col-lg-3"><p style="color:#5e35b1">CN : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($cn,2); ?></b></h3></div>
                                    <div class="col-lg-3"><p style="color:#5e35b1">DN : </p><h3 class="mb-0 mt-1"><b> <i class="fa fa-inr"></i> <?= number_format($dn,2); ?></b></h3></div>
                                    
                                       <?php $p=$tamt-$amt-$cn+$dn; ?>
                                    <div class="col-lg-3"><p> <span style="color:green">Gross Margin</span>: </p><h3 class="mb-0 mt-1"><b>  <i class="fa fa-inr"></i> <?= number_format($p,2); ?></b></h3></div>
                                    <div class="clearfix"></div>
                                 </div>
                            </div>
                        </div>
              </div>
        </div>
           <?= form_open('admin/profit/b2b');?>
              <div class="col-lg-3">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if($this->session->userdata('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>   
                   </p>
                </div> 
              
              <div class="col-lg-3"> 
                  <p class="input-group">
                      <input type="text" class="form-control" id="lrn" name="lrn" value="<?= $this->session->userdata('lrn');?>" placeholder="Search by LR No.">
                   </p>
                </div> 
              
               <div class="col-lg-2">
                 <p class="input-group">
                      <select class="form-control" name="month" >
                          <option value="All" <?php if($this->session->userdata('month')=='All'){echo 'selected="selected"';}?>>All Months </option>
                         <?php $m = date('Y-m', strtotime("-32 month"));for($i=0;$i<33;$i++){ $month = date('Y-m', strtotime("+$i month $m"));?>
                          <option value="<?= $month;?>" <?php if($this->session->userdata('month')==$month){echo 'selected="selected"';}?>><?= date('M Y',strtotime($month));?></option>
                          <?php }?>
                      </select>                     
                  </p>
                </div> 
                
               <div class="col-lg-3">
                  <p class="input-group">
                      <select class="form-control" name="panel">
                          <option value="All" <?php if($this->session->userdata('panel')=='All'){echo 'selected="selected"';}?>>All Panel</option>
                         <?php foreach($partner as $partner){?>
                          <option value="<?= $partner->title;?>" <?php if($this->session->userdata('panel')==$partner->title){echo 'selected="selected"';}?>><?= $partner->title;?></option>
                          <?php }?>
                       </select>                 
                  </p>
                </div> 
                  <div class="col-lg-1" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
               <?= form_close();?>
                <div class="col-lg-4">
                  <h3>Top 5 Users As Per Tonnage</h3>
                  <table class="table table-responsive table-bordered" >
                   <thead>
                    <tr><th>UserID</th> <th>Ton</th></tr>
                   </thead>
                   <tbody>
                      <?php  foreach($topwt as $topwt){?>
                     <tr><td><?= $user($topwt['login_id']);?></td><td><?= round($topwt['kg']/1000,2);?></td></tr>
                      <?php } ?>
                   </tbody>
                   </table>          
                </div> 
                <div class="col-lg-4">
                  <h3>Top 5 Users As Per Profit</h3>
                  <table class="table table-responsive table-bordered" >
                   <thead>
                    <tr><th>UserID</th> <th>Amount</th></tr>
                   </thead>
                   <tbody>
                      <?php  foreach($profit as $profit){?>
                     <tr><td><?= $user($profit['login_id']);?></td><td><?= round($profit['amt'],2);?></td></tr>
                      <?php } ?>
                   </tbody>
                   </table>          
                </div> 
                <div class="col-lg-4">
                  <h3>Top 5 Users As Per Loss</h3>
                  <table class="table table-responsive table-bordered" >
                   <thead>
                    <tr><th>UserID</th> <th>Amount</th></tr>
                   </thead>
                   <tbody>
                      <?php  foreach($loss as $loss){?>
                     <tr><td><?= $user($loss['login_id']);?></td><td><?= round($loss['amt'],2);?></td></tr>
                      <?php } ?>
                   </tbody>
                   </table>          
                </div> 
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
                  <div style="width:95% ;overflow-x: scroll">       
                 
                <table class="table table-responsive " style="margin-top: 40px; width: 100%; max-width: 100%"  id="example2">
                  <thead>
                    <tr>
                        <th> UserID</th>    
                        <th>LR No.</th>
                        <th>Panel</th>
                        <th>Delhivery Weight </th>
                        <th>Truxcargo Weight</th>
                        <th>Delhivery Amt </th>
                        <th>Truxcargo Amt</th>
                        <th>Billing Month</th>
                    </tr>
                  </thead>
                  <tbody>
                <?php  foreach ($arr as $key){$count++; ?>
                  <tr>
                    <td><?= $user($key->login_id);?></td>
                    <td><a href="https://truxcargo.com/tracks/<?= $key->lrnum;?>" target="_blank"><?= $key->lrnum;?></a></td>
                    <td><?= $key->panel;?></td>
                    <td><?= $key->weight;?></td>
                    <td><?= $key->tweight;?></td>
                    <td><?= $key->amt;?></td>
                    <td><?= $key->tamt;?></td>
                    <td><?= date('M Y', strtotime($key->month));?></td>
                </tr>  
               <?php }?>
                  </tbody>
              </table>
              </div>
               <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
        
         
 