<div class="content-inner hlo container-fluid pb-0" id="page_layout">    
     <?php include 'weight_top.php';?>
    <div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
    </div>
    <div class="col-sm-12 col-lg-12 mt-5">
        <div class="alert alert-warning">Weight discrepancies are auto accepted after 7 days. <a class="pull-right btn btn-primary btn-sm" href="<?= site_url('reconciliation/sop');?>">SOP Of Weight Reconciliation</a></div>
            <ul class="nav nav-pills mb-3 weight-reconciliation-tabs gap-5" id="pills-tab" role="tablist">
                <li class="nav-item ">
                    <a class="nav-link <?php if(($mode??'')=='Open' || ($mode??'')=='all'){ echo 'active';} ?>" href="<?= site_url('reconciliation/index/Open');?>">Mismatched <span class="badge bg-light text-dark ms-2"><?php if(($mode??'')=='Open' || ($mode??'')=='all'){ echo $total;} ?></span> </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link <?php if(($mode??'')=='Pending'){ echo 'active';} ?>" href="<?= site_url('reconciliation/index/Pending');?>" >Disputes Raised <span class="badge bg-light text-dark ms-2"><?php if(($mode??'')=='Pending'){ echo $total;} ?></span></a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link <?php if(($mode??'')=='Close'){ echo 'active';} ?>" href="<?= site_url('reconciliation/index/Close');?>" >Disputes Settled <span class="badge bg-light text-dark ms-2"><?php if(($mode??'')=='Close'){ echo $total;} ?></span></a>
                </li>
            </ul>
            <div class="card">
                <div class="card-body" style="padding: 0";>
                    <div class="tab-content" id="pills-tabContent-2">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                            <div class="card-body">
                                <div class="table-responsive border rounded">
                                    <table class="table" >
                                        <thead>
                                            <tr>
                                                <th> Date</th>
                                                <th> AWB/LR </th> 
                                                <th> Order Info</th>
                                                <th>  Total Value</th>
                                                <th> Shipping Partner</th>
                                                <th>Entered Weight & Dimensions </th>
                                                <th> Charged  Weight</th>
                                                <th>Status</th>
                                                <th>Action  </th> 
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php  foreach ($key as $key):
                                            $info = $order($key->awb,$key->wallet); 
                                            $day =  (strtotime(date('Y-m-d')) - strtotime($key->date))/60/60/24;?>
                                            <tr class="active">
                                                <td><?= date('d M, Y',strtotime($key->date));?></td>
                                                <td><a href="<?= base_url("{$info['part']}/track/{$info['id']}");?>" target="_blank"><?= $key->awb;?></a></td>
                                                <td>Name: <?= $info['name'];?><br> QTY : <?= $info['qty'];?><br>Order Id : <?= $info['order_id'];?></td>
                                                <td> <i class="fa fa-inr"></i> <?= round($info['order_total'],2);?></td>
                                                <td>  <?php $p = str_replace('Truxcargo','DELHIVERY',$info['panel']); echo str_replace('TRUXCARGO','DELHIVERY',$p);?></td>
                                                <td> Weight: <?= round($key->weight,2);?> <?= $info['unit'];?><br> 
                                                            Dimensions :<?php $count = explode(',',$info['count']); $length = explode(',',$info['length']); $width = explode(',',$info['width']); $height = explode(',',$info['height']);
                                                            $vol=0;
                                                            for($i=0;$i<sizeof($count);$i++){
                                                                if(!empty($width[$i])){
                                                                    echo '<br>'.$count[$i].':'.$length[$i].'x'.$width[$i].'x'.$height[$i]; 
                                                                    $vol= $vol + $count[$i]*$length[$i]*$width[$i]*$height[$i]/$info['divisor']; }
                                                            } if($vol>0){?> cm<br>
                                                           Vol wt: <?= round($vol,2);?>  <?= $info['unit'];?><br> <?php }?>
                                                          Applied Amt: <i class="fa fa-inr"></i> <?= round($key->pre_amt,2);?> 
                                                </td>
                                                <td>Weight: <?= round($key->charged_weight,2);?> <?= $info['unit'];?><br>
                                                    Charged Amt: <i class="fa fa-inr"></i> <?= round($key->amount,2);?> </td>
                                                <td><?= $info['status'];?></td>    
                                                <td>
                                                   <?php if(empty($key->status) && $day<8){?>
                                                    <button class="btn btn-primary rounded-pill btn-dispute " onclick="dispute('<?= $key->id;?>');" > Create Dispute</button>
                                                   <?php } else if(empty($key->status) && $day>7){?>
                                                     <a class="btn btn-primary rounded-pill btn-dispute" href="<?= site_url("reconciliation/reply/{$key->id}")?>">Auto Accepted</a>
                                                   
                                                   <?php } else if($key->status=='Pending' || $key->status=='Open'){?>
                                                    <a class="btn btn-primary rounded-pill btn-dispute" href="<?= site_url("reconciliation/reply/{$key->id}")?>"> Reply</a>
                                                   <?php } else {?>    
                                                     <a class="btn btn-primary rounded-pill btn-dispute" href="<?= site_url("reconciliation/reply/{$key->id}")?>"> Get Info</a>
                                                  <?php }?></td>
                                            </tr>
                                        <?php endforeach;?>

                                        </tbody>
                                    </table>
                                    
                                </div>
                                <p class="pagination"><?php echo $links; ?></p>
                            </div>
                        </div>                        
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="clearfix"></div>
<div class="modal fade none-border" id="dispute" style="background: rgb(0 0 0 / 51%);">
        <div class="modal-dialog modal-md" id="success-body"></div>
</div> 
  <script>
    function dispute(id){
        $.ajax({  
            url:"<?= site_url('reconciliation/dispute') ?>",   
            method:"POST",  
            data:{[csrfName]: csrfHash,id:id},  
            beforeSend: function() {
                 $('#loader').css('display', 'block');
            },  
            success:function(data){                
                $('#loader').css('display', 'none'); 
                $('#dispute').modal('show');
                $('#success-body').html(data);                                                   
            }
        });
     }    
    </script>
<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
