<script>
function validate(form) {
        return confirm('Do you really want to delete this record ?');   
}
</script>
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left">Weight Reconciliation</h3>
  	  <div class="clearfix"></div>
           
          <div class="bs-example4" data-example-id="contextual-table">  
               <div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
           <?php if(in_array("Add Weight", $GLOBALS['permission'])){ ?>
            <div class="col-md-6" id="importFrm1" style="margin:20px 0 40px">
            <label>B2B Daily CSV File</label>
            <?= form_open_multipart('admin/weight/import_daily') ?><?= csrf_field() ?> 
            <div class="col-lg-8">  <input type="file" name="file" /></div>
                <div class="col-lg-4">  <input type="submit" class="btn btn-primary" name="importSubmit" value="IMPORT"></div>
            <?= form_close();?>
           </div>
              <div class="col-lg-6 mb-4">
                      <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr><th>LR No</th><th>Weight (kg)</th></tr>
                          </thead>
                          <tbody>
                             <tr><td>274839410</td><td>39</td> </tr>
                          </tbody>
                        </table>
                      </div> 
                    </div> 
           <?php }?>
           <div class="clearfix"></div>
           <hr>
         <?= form_open('admin/weight/report',['target'=>'_blank']) ?><?= csrf_field() ?>
            <input type="hidden" name="scope" value="<?= esc($scope) ?>">
            <button type="submit" class="btn btn-default pull-right" style="margin-bottom: 12px" ><i class="fa fa-download"></i> All Data</button>
        <?= form_close();?>  
        <div class="clearfix"></div>
             <?= form_open('admin/weight/index') ?><?= csrf_field() ?>  
                  <div class="col-lg-5">
                   <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if(($filters['login_id']??'')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php foreach ($key as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(($filters['login_id']??'')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>                     
                  </p>
                </div> 
                <div class="col-lg-4"> 
                   <p class="input-group">
                     <input type="text" class="form-control" name="lrn" value="<?= ($filters['lrn']??'');?>" placeholder="Search by AWB/LR No">
                  </p>
                </div> 
                <div class="col-lg-3">
                  <p class="input-group">
                    <select name="panel" id="panel" class="form-control">
                        <option value="All" >All Panel</option>
                      <?php foreach($panel as $panel):?>
                            <option value="<?= $panel->title;?>" <?php if(($filters['panel']??'')==$panel->title){echo 'selected="selected"';}?>><?php $p = str_replace('Truxcargo','DELHIVERY',$panel->title); echo str_replace('TRUXCARGO','DELHIVERY',$p);?></option>
                      <?php endforeach;?>                                
                    </select>
                  </p>
                </div>
                <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option>Select Date</option>
                          <option value="All" <?php if(($filters['date']??'')=='All'){echo 'selected="selected"';}?>>All</option>
                          <option value="Today" <?php if(($filters['date']??'')=='Today'){echo 'selected="selected"';}?>>Today</option>
                          <option value="Yesterday" <?php if(($filters['date']??'')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                          <option value="7 Days" <?php if(($filters['date']??'')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                          <option value="30 Days" <?php if(($filters['date']??'')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                          <option value="This Month" <?php if(($filters['date']??'')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                          <option value="Last Month" <?php if(($filters['date']??'')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                          <option value="Custom Range" <?php if(($filters['date']??'')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                      </select>                     
                  </p>
                  </div> 
                      
                         <div class="col-lg-3" id="show" style="display:<?php if(($filters['date1']??'')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date1" class="form-control" value="<?= ($filters['date1']??'');?>">        
                  </p>
                  </div>
                  <div class="col-lg-3" id="show1" style="display:<?php if(($filters['date2']??'')){echo 'block';} else {echo 'none';}?>">
                  <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= ($filters['date2']??'');?>">        
                  </p>
                  </div>
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary "> <a class="btn btn-default" href="<?= site_url('admin/weight/index/all') ?>">Reset</a>        
                  </p>
                  </div>        
            <?= form_close();?>
              <div class="clearfix"></div>
             
               
               <div style="width:100% ; "> 
              <table class="table table-responsive table-bordered" id="example" style="margin-top: 40px;width: 100%; max-width: 100%" >
                  <thead>
                      <tr> 
                          <th>Member Info</th>
                          <th  width="10%"> Date</th> 
                          <th>Tracking No</th> 
                          <th> Details</th>
                          <th>Entered Wt. & Dim. </th>
                          <th width="14%"> Charged Wt. & Dim.</th>
                          <th width="12%">Status</th> 
                          <th  width="5%">Action</th>
                       </tr>
                  </thead>
                  <tbody>
                      <?php 
                         foreach ($code as $key):  
                         $info = $order($key->awb,$key->wallet); ?>
                         <tr class="active">
                           <td><?= $detail($key->login_id); ?></td>
                           <td><?= date('d-m-Y',strtotime($key->date));?></td>
                           <td><?= $key->awb;?><br>
                               <span><b>Courier : </b><?php $p = str_replace('Truxcargo','DELHIVERY',$info['panel']); echo str_replace('TRUXCARGO','DELHIVERY',$p);?></span>
                           </td>
                           <td><span>Name: <small><?= $info['name'];?></small><br>
                                   <b>Qty :</b> <?= $info['qty'];?></span>
                           </td>
                           <td><span> Weight: <?= round($key->weight,2);?> <?= $info['unit'];?><br>
                             <?php  if(!empty($info['count'])){?>
                                 Dimensions : <small><?php $count = explode(',',$info['count']); $length = explode(',',$info['length']); $width = explode(',',$info['width']); $height = explode(',',$info['height']);
                                 $vol=0;
                                for($i=0;$i<sizeof($count);$i++){
                                    echo '<br>'.$count[$i].':'.($length[$i]??0).'x'.($width[$i]??0).'x'.($height[$i]??0); 
                                    $vol= $vol + $count[$i]*(float)($length[$i]??0)*(float)($width[$i]??0)*(float)($height[$i]??0)/$info['divisor']; 
                                    } ?> cm</small><br>
                                Vol wt: <?= round($vol,2);?>  <?= $info['unit'];?><br>
                                <?php }?>
                                Applied Amt: <?= round($key->pre_amt,2);?> </span>
                           </td>
                           <td><span>Weight: <?= round($key->charged_weight,2);?> <?= $info['unit'];?><br>
                                Charged Amt: <?= round($key->amount,2);?> </span>
                           </td>
                           <td><?= $info['status'];?><br>
                                    <span><b>Mode :</b> <?= $info['mode'];?></span>
                           </td>    
                           <td>                              
                               <?php if(in_array("Add Weight", $GLOBALS['permission'])){
                                  echo '<a class="btn btn-primary btn-sm pull-left"  href="'.site_url("admin/weight/reply/{$key->id}").'"> <i class="fa fa-pencil-square-o"></i></a>'; 
                                   
                                 echo  form_open('admin/weight/delete',['onsubmit'=>'return validate(this);']), csrf_field(),
                                 form_hidden('id',$key->id),
                                 form_submit(['name'=>'submit','value'=>'X','class'=>'btn btn-danger  btn-sm ml-1']),
                                 form_close(); }?>
                           </td>
                      </tr>
                      <?php endforeach;?>
                  </tbody>
              </table>
            </div>
            <div><?php echo $links; ?></div>
          </div>
        </div>        
        <div id="report_order" style="display: none"></div>        
  <script>
 function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
<script>$(function(){ $('select[name="login_id"],select[name="panel"]').each(function(){ if (!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
