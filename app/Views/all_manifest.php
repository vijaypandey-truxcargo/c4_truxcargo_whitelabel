<style>
    .weight-reconciliation-tabs .nav-link.active {
        background: linear-gradient(90deg, #7939CC 0%, #4656A3 100%);
        box-shadow: 0px 4px 4px 0px rgba(121, 57, 204, 0.20);
    }
    thead, tbody, tfoot, tr, td, th {
       white-space: normal;
    }
    .btn{  min-width: fit-content}
    .btn-md{ min-width: fit-content;background: linear-gradient(180deg, #179707 0%, #1aa053 100%); box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.25);}
</style>
<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <?php include 'order_top.php';?>  
    <div class="card">
        <div class="card-body" style="padding: 0">
        <div class="tab-content" id="pills-tabContent-2">
            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                <div class="card-body">
                    <div class="table-responsive border rounded">
                        <table class="table">
                           <thead>
                           <tr>
                           <!-- <?php if($status=='manifested'){?><th><input type="checkbox" name="select-all" id="select-all" /> </th><?php }?>-->
                            <th>LR/AWB NO.</th>
                            <?php if($status=='pending' || $status=='dispatched'){?>
                            <th>EDD <div class="tip"> <i class="fa fa-info-circle"></i><span class="tiptext">Estimated Date of Delivery</span></div></th>
                            <?php } else if($status=='returned'){?>
                            <th>Return On</th>
                            <?php } else {?>
                            <th width="12%">Manifested Date</th>      
                            <?php }?>
                            <th width="25%" class="text-center">Pickup & Delivery Address</th> 
                            <th>Mode</th>
                            <th>Box</th>
                            <?php if($status=='manifested' || $status=='transit'){?><th>Action</th>
                            <?php } else if($status=='delivered'){?><th>Delivered On</th> <th>Action</th>
                            <?php } else if($status!='returned'){?><th>Last Updated </th> <?php }?>
                         </tr>
                       </thead>
                       <tbody>
                       <?php foreach ($b2b as $b2b){?>
                        <tr>
                           <!-- <?php if($status=='manifested' ){?><td><?php if($b2b->panel!='Rivigo' && $b2b->panel!='Rivigo Express' && $b2b->panel!='Oxygen' && $b2b->panel!='Gati' && $b2b->panel!='DTDC B2B' && $b2b->panel!='Ekart B2B' &&  $b2b->panel!='Bluedart Surface' &&  $b2b->panel!='Bluedart Air' &&  $b2b->panel!='DP World' && strpos($b2b->panel, 'Movin')===false){?><input type="checkbox" name="waybill" class="mani" id="waybill" value="<?= esc($b2b->lrnum);?>"><?php }?></td><?php }?>-->
                            <td><a href="<?= site_url("order/track/{$b2b->id}");?>"><?= esc($b2b->lrnum);?></a><br><span><?= esc($b2b->order_id);?></span></td>
                            <?php if($status=='pending' || $status=='dispatched'){?>
                            <td width="12%"><?php  $now = date('M d, Y',strtotime($b2b->pickupDate));  $pdd = date("d-m-Y", strtotime("+2 hours $now"));?>
                            <?php echo date("d-m-Y", strtotime("+24 hours $pdd")); ?></td>
                            <?php } else if($status=='returned'){?>
                            <td><?= date('d M, Y',strtotime($b2b->statusDate));?></td>
                            <?php } else {?>                            
                            <td><?php  $d1= date('Y-m-d'); $d2 = date('Y-m-d',strtotime($b2b->date));
                                $date1=date_create($d1); $date2=date_create($d2);
                                $diff=date_diff($date1,$date2); echo $diff->format("%a Days");  ?>  Ago<br><?= date('d M, Y',strtotime($b2b->date));?></td>
                            <?php }?>
                            <td class="text-center text-bold">
                                <div><?= $origin($b2b->pickup);?></div>
                                <div><i class="fa fa-road"></i></div>
                                <div> <?= $customer($b2b->customer_id);?> </div>
                            </td> 
                            <td><?php if($b2b->topay=='Yes'){echo 'To-Pay';} else if($b2b->ftopay=='Yes'){echo 'Franchise ToPay';}else if($b2b->d_mode=='CoD'){echo 'COD';} else {echo esc($b2b->d_mode);}?></td>
                            <td>
                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                                    <path d="M14.9591 3.95207C14.9591 4.38408 14.7278 4.77608 14.3609 4.97609L12.9732 5.7281L11.7928 6.36011L9.34422 7.68813C9.08103 7.83213 8.7939 7.90414 8.4988 7.90414C8.2037 7.90414 7.91658 7.83213 7.65338 7.68813L2.63668 4.97609C2.2698 4.77608 2.03851 4.38408 2.03851 3.95207C2.03851 3.52006 2.2698 3.12805 2.63668 2.92805L4.20789 2.08004L5.46007 1.40002L7.65338 0.216004C8.17978 -0.0720012 8.81783 -0.0720012 9.34422 0.216004L14.3609 2.92805C14.7278 3.12805 14.9591 3.52006 14.9591 3.95207ZM6.82471 8.63055L2.15894 6.28651C1.80003 6.1025 1.3853 6.12651 1.04235 6.33451C0.699392 6.54251 0.5 6.91052 0.5 7.31053V11.7346C0.5 12.5026 0.922711 13.1906 1.60862 13.5346L6.27439 15.8707C6.4339 15.9507 6.60937 15.9907 6.78483 15.9907C6.9922 15.9907 7.19957 15.9347 7.38301 15.8147C7.72596 15.6067 7.92535 15.2387 7.92535 14.8387V10.4146C7.93333 9.66257 7.51062 8.97456 6.82471 8.63055ZM16.5 7.32013V11.7442C16.5 12.5042 16.0781 13.1922 15.3922 13.5362L10.7264 15.8803C10.5511 15.9676 10.3563 16.0084 10.1608 15.9986C9.9653 15.9888 9.77557 15.9287 9.60981 15.8243C9.27484 15.6163 9.06747 15.2483 9.06747 14.8483V10.4322C9.06747 9.66417 9.49018 8.97615 10.1761 8.63215L11.8909 7.77613L13.0872 7.17612L14.8419 6.29611C15.2008 6.11211 15.6155 6.12811 15.9585 6.34411C16.2934 6.55211 16.5 6.92012 16.5 7.32013Z" fill="url(#paint0_linear_1542_7931)"/>
                                    <path d="M12.4528 5.92768L11.2724 6.55969L3.6875 2.27962L4.93968 1.59961L12.2613 5.74368C12.3411 5.79168 12.4049 5.85568 12.4528 5.92768ZM12.5636 7.37491V9.19094C12.5636 9.51895 12.2925 9.79095 11.9655 9.79095C11.6384 9.79095 11.3673 9.51895 11.3673 9.19094V7.97492L12.5636 7.37491Z" fill="white"/>
                                    <defs>
                                        <linearGradient id="paint0_linear_1542_7931" x1="8.5" y1="0" x2="8.5" y2="16" gradientUnits="userSpaceOnUse">
                                        <stop stop-color="#7939CC"/>
                                        <stop offset="1" stop-color="#000088"/>
                                        </linearGradient>
                                    </defs>
                                    </svg> 
                                <?php $qty= explode(',',$b2b->count); $q=0;foreach($qty as $qty){$q=$q+$qty;} echo $q;?></td>
                            <?php if($status=='manifested' || $status=='transit'){?>
                            <td>      
                                <div class="dropdown">
                                    <button class="btn btn-primary rounded-pill btn-dispute w-100"><i class="fa fa-print"></i> </button>
                                    <div class="dropdown-content">
                                        <a href="<?= site_url("order/waybill/{$b2b->lrnum}");?>" target="_blank" class="btn"><i class="fa fa-file-o"></i> &nbsp; Waybill Copy</a>
                                        <?php  if(strpos($b2b->panel, 'Critical')!==false){?>
                                        <a href="<?= site_url("order/critical_log_label/{$b2b->lrnum}");?>" class="btn"  target="_blank"><i class="fa fa-barcode"></i> &nbsp; Shipping Label</a>
                                         <?php } else if(strpos($b2b->panel, 'Xpressbees')!==false){?>
                                        <a href="<?= site_url("order/xpressbees_label/{$b2b->lrnum}");?>" class="btn"  target="_blank"><i class="fa fa-barcode"></i> &nbsp; Shipping Label</a>  
                                       <?php } else if(stripos($b2b->panel, 'DTDC')!==false){ ?>
                                            <a href="<?= site_url("order/dtdc_label/{$b2b->lrnum}/a4"); ?>" class="btn" target="_blank"><i class="fa fa-barcode"></i> &nbsp; Shipping Label A4</a>
                                            <a href="<?= site_url("order/dtdc_label/{$b2b->lrnum}/a6"); ?>" class="btn" target="_blank"><i class="fa fa-barcode"></i> &nbsp; Shipping Label A6</a>
                                            <a href="<?= site_url("order/dtdc_label/{$b2b->lrnum}/pod"); ?>" class="btn" target="_blank"><i class="fa fa-barcode"></i> &nbsp; Shipping Label POD</a>
                                            <a href="<?= site_url("order/dtdc_label/{$b2b->lrnum}/4x6"); ?>" class="btn" target="_blank"><i class="fa fa-barcode"></i> &nbsp; Shipping Label 4x6</a>
                                            <a href="<?= site_url("order/dtdc_label/{$b2b->lrnum}/route_a4"); ?>" class="btn" target="_blank"><i class="fa fa-barcode"></i> &nbsp; Routing Label A4</a>
                                            <a href="<?= site_url("order/dtdc_label/{$b2b->lrnum}/route_4x4"); ?>" class="btn" target="_blank"><i class="fa fa-barcode"></i> &nbsp; Routing Label 4x4</a>
                                        <?php } else if(strpos($b2b->panel, 'Bluedart')!==false){ echo $bluedart_print($b2b->lrnum);?>
                                        <?php } else if($b2b->panel=='Oxyzen' || $b2b->panel=='Ekart B2B'){} else { echo $print($b2b->lrnum); }?>
                                        <a href="<?= site_url("order/mps_label/{$b2b->lrnum}");?>" target="_blank" class="btn"><i class="fa fa-print"></i> &nbsp; MPS Label</a>
                                        <a href="<?= site_url("order/challan/{$b2b->lrnum}");?>" target="_blank" class="btn"><i class="fa fa-address-card"></i> &nbsp; Delivery Challan</a>
                                    </div>
                                </div>
                                <a href="<?= site_url("all/clone/{$b2b->lrnum}");?>" class="btn btn-success rounded-pill btn-md">Clone</a>
                            </td>
                            <?php } else if($status=='delivered'){?>
                            <td width="12%"><?= date('d M, Y',strtotime($b2b->statusDate));?></td>                            
                            <td>
                                <button onclick="pod(<?= esc(json_encode((string)$b2b->lrnum),'attr') ?>)" class="btn btn-primary rounded-pill btn-dispute"> <i class="fa fa-print"></i>  POD</button>
                            <a href="<?= site_url("all/clone/{$b2b->lrnum}");?>" class="btn btn-success rounded-pill btn-md">Clone</a>
                            </td>
                            <?php } else  if($status!='returned'){?>
                            <td id="tips">
                                <?php if(empty($b2b->statusDate)){$last=$b2b->date;}
                                      else {$last=$b2b->statusDate;}
                                      echo date("d-m-Y", strtotime($last));?>
                                      <br><a href="#">Scan Details <i class="fa fa-caret-down"></i> <span> Remarks <hr>
                                     <small><?php  echo date("M d,Y", strtotime($last)).'<br>'.$b2b->statusLocation.'<br>'.$b2b->remark;?></small></span>  </a>
                            </td>
                            <?php }?>
                        </tr> 
                        <?php }foreach ($b2c as $key){?>
                        <tr> 
                           <!-- <?php if($status=='manifested'){?> <td> <?php if($key->img_link!='DTDC' && $key->img_link!='ithink' && $key->img_link!='Maruti'   && $key->img_link!='intargos' && $key->img_link!='India Post' && strpos($key->img_link, 'smartship')===false  && strpos($key->img_link, 'swift')===false ){?> <input type="checkbox" name="waybill" class="mani" id="waybill" value="<?= esc($key->waybill);?>"><?php }?></td><?php }?>-->
                           <td><a href="<?= site_url("orderb2c/track/{$key->id}");?>"><?= esc($key->waybill);?></a><br><span><?php if(!empty($key->tracking_id)){ echo $key->tracking_id;} else{ echo $key->order_id;}?></span></td>
                            <?php if($status=='pending' || $status=='dispatched'){?>
                            <td width="12%"><?php $eday = $day($key->ship_with,$key->zone)*24; $now = date('M d, Y',strtotime($key->pickupDate));  $pdd = date("d-m-Y", strtotime("+$eday hours $now"));
                             echo date("d-m-Y", strtotime("+24 hours $pdd")); ?></td>
                            <?php } else if($status=='returned'){?>
                            <td><?php $r= $key->statusDate; echo date('d-m-Y',strtotime($r));?></td>

                            <?php } else {?>
                            <td><?php  $d1= date('Y-m-d'); $d2 = date('Y-m-d',strtotime($key->date));
                                       $date1=date_create($d1); $date2=date_create($d2);
                                       $diff=date_diff($date1,$date2); echo $diff->format("%a Days");  ?>  Ago<br><?= date('d M, Y',strtotime($key->date));?></td>
                            <?php }?>
                            <td class="text-center text-bold"> 
                            <div><?= $origin($key->pickup);?></div>
                                <div><i class="fa fa-road"></i></div>
                                <div> <?= esc($key->name);?><br><?= esc($key->state);?>-<?= esc($key->pin);?></div>
                                </td>
                            <td><?php if($key->topay=='Yes'){echo 'To-Pay';} else if($key->ftopay=='Yes'){echo 'Franchise ToPay';} else {echo esc($key->payment_mode);}?></td>
                            <td> <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                                                    <path d="M14.9591 3.95207C14.9591 4.38408 14.7278 4.77608 14.3609 4.97609L12.9732 5.7281L11.7928 6.36011L9.34422 7.68813C9.08103 7.83213 8.7939 7.90414 8.4988 7.90414C8.2037 7.90414 7.91658 7.83213 7.65338 7.68813L2.63668 4.97609C2.2698 4.77608 2.03851 4.38408 2.03851 3.95207C2.03851 3.52006 2.2698 3.12805 2.63668 2.92805L4.20789 2.08004L5.46007 1.40002L7.65338 0.216004C8.17978 -0.0720012 8.81783 -0.0720012 9.34422 0.216004L14.3609 2.92805C14.7278 3.12805 14.9591 3.52006 14.9591 3.95207ZM6.82471 8.63055L2.15894 6.28651C1.80003 6.1025 1.3853 6.12651 1.04235 6.33451C0.699392 6.54251 0.5 6.91052 0.5 7.31053V11.7346C0.5 12.5026 0.922711 13.1906 1.60862 13.5346L6.27439 15.8707C6.4339 15.9507 6.60937 15.9907 6.78483 15.9907C6.9922 15.9907 7.19957 15.9347 7.38301 15.8147C7.72596 15.6067 7.92535 15.2387 7.92535 14.8387V10.4146C7.93333 9.66257 7.51062 8.97456 6.82471 8.63055ZM16.5 7.32013V11.7442C16.5 12.5042 16.0781 13.1922 15.3922 13.5362L10.7264 15.8803C10.5511 15.9676 10.3563 16.0084 10.1608 15.9986C9.9653 15.9888 9.77557 15.9287 9.60981 15.8243C9.27484 15.6163 9.06747 15.2483 9.06747 14.8483V10.4322C9.06747 9.66417 9.49018 8.97615 10.1761 8.63215L11.8909 7.77613L13.0872 7.17612L14.8419 6.29611C15.2008 6.11211 15.6155 6.12811 15.9585 6.34411C16.2934 6.55211 16.5 6.92012 16.5 7.32013Z" fill="url(#paint0_linear_1542_7931)"/>
                                                    <path d="M12.4528 5.92768L11.2724 6.55969L3.6875 2.27962L4.93968 1.59961L12.2613 5.74368C12.3411 5.79168 12.4049 5.85568 12.4528 5.92768ZM12.5636 7.37491V9.19094C12.5636 9.51895 12.2925 9.79095 11.9655 9.79095C11.6384 9.79095 11.3673 9.51895 11.3673 9.19094V7.97492L12.5636 7.37491Z" fill="white"/>
                                                    <defs>
                                                        <linearGradient id="paint0_linear_1542_7931" x1="8.5" y1="0" x2="8.5" y2="16" gradientUnits="userSpaceOnUse">
                                                        <stop stop-color="#7939CC"/>
                                                        <stop offset="1" stop-color="#000088"/>
                                                        </linearGradient>
                                                    </defs>
                                                    </svg> <?php $qty= explode(',',$key->quantity); $q=0;foreach($qty as $qty){$q=$q+$qty;} echo $q;?></td>
                            
                            <?php if($status=='manifested' || $status=='transit'){?>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-primary rounded-pill btn-dispute w-100"><i class="fa fa-print"></i> </button>
                                    <div class="dropdown-content">
                                        <?php if($key->order_pk=='Borzo'){?>
                                        <a class="btn" href="<?= site_url("orderb2c/track/{$key->id}");?>"><i class="fa fa-barcode"></i>  Packaging Slip (Standard)</a>
                                        <?php } else if($key->img_link=='DTDC'){?>
                                        <a class="btn" href="<?= site_url("orderb2c/dtdc_slip/{$key->waybill}/{$key->ship_with}");?>" target="_blank"><i class="fa fa-barcode"></i>  Packaging Slip (Standard)</a>
                                        <?php } else if($key->ship_with== 37){?>
                                        <a href="<?= site_url("orderb2c/ekart_mps/{$key->waybill}");?>" class="btn" target="_blank"> <i class="fa fa-barcode"></i>  Packaging Slip (Standard)</a>
                                        <?php } else if($key->img_link=='Maruti' || $key->img_link=='intargos' || $key->img_link=='India Post' || strpos($key->img_link, 'smartship')!==false ){?>
                                        <a href="<?= site_url("orderb2c/b2cslip/{$key->waybill}");?>" class="btn" target="_blank"> <i class="fa fa-barcode"></i>  Packaging Slip (Standard)</a>
                                        <?php } else if($key->img_link=='swift'){?>
                                        <a href="<?= site_url("orderb2c/swfit_slip/{$key->waybill}");?>" class="btn" target="_blank"> <i class="fa fa-barcode"></i>  Packaging Slip (Standard)</a>
                                         <?php } else {?>  <a class="btn" href="<?= site_url("orderb2c/slip/".rawurlencode($key->waybill)) ?>" target="_blank" id="<?= esc($key->waybill);?>"> <i class="fa fa-barcode"></i>  Packaging Slip(Standard)</a> 
                                         <?php } if($key->img_link!='Maruti' && $key->img_link!='intargos' && $key->img_link!='India Post' && $key->img_link!='swift'){?>
                                        <a class="btn" href="<?= site_url("orderb2c/slip/{$key->waybill}");?>"><i class="fa fa-barcode"></i> Packaging Slip(4'x6')</a>
                                        <?php } ?>
                                    </div>
                                </div>
                                <a href="<?= site_url("all/clone/{$key->waybill}");?>" class="btn btn-success rounded-pill btn-md">Clone</a>
                            </td>
                            <?php } else if($status=='delivered'){?>
                            <td width="12%"><?= date('d M, Y',strtotime($key->statusDate));?></td>
                            <td><a href="<?= site_url("orderb2c/epod/{$key->id}");?>" class="btn btn-primary rounded-pill btn-disput">   <i class="fa fa-print"></i>  POD</a>
                            <a href="<?= site_url("all/clone/{$key->waybill}");?>" class="btn btn-success rounded-pill btn-md">Clone</a></td>
                            <?php } else  if($status!='returned'){?>
                            <td id="tips"><?php if(empty($key->statusDate)){$last=$key->date;} else {$last=$key->statusDate;}  echo date("d-m-Y", strtotime($last));?><br><a href="#">Scan Details <i class="fa fa-caret-down"></i> <span> Remarks <hr> <small><?php  echo date("M d,Y", strtotime($last)).'<br>'.$key->statusLocation.'<br>'.$key->remark;?></small></span>  </a></td>
                            <?php }?>
                        </tr> 
                        <?php }?>
                    </tbody>
                </table>
                <div class="mt-2"><?= $links ?></div>
            </div> 
                </div>
            </div>
        </div>
        </div>
    </div> 
</div>
</div>
      
      <div class="content-area-footer" id="footer">
            <div class="row">
                <div   class="col-lg-6 text-left">
                    <label  class="checked">
                        <i class="fa fa-minus-square-o red" style="font-size: 18px" onClick="minus(this)"></i>
                    </label>
                </div>
                <div class="col-lg-6">
                     <span class="red" id="al"> &nbsp; All Orders Selected </span>
                    <button class="btn btn-danger rounded-pill mr-1" id="pack" onclick="bulk_slip()"><i class="fa fa-print"></i> Packaging Slip</button> 
                    <button class="btn btn-success rounded-pill" onclick="challan()"><i class="fa fa-download"></i> Delivery Challan</button>                       
                </div> 
            </div>
       </div>
      <div id="slip_bulk" ></div>
      <!---- Modal epod -->
      <div class="modal fade none-border show in" id="epod">
          <div class="modal-dialog modal-md">
             <div class="modal-content" id="epod_order"></div>
          </div> 
      </div> 

      <script>
           function pod(lrnum){
               $.ajax({  
                     url:"<?= site_url('order/epod') ?>",   
                     method:"GET",  
                     data:{lrnum:lrnum},  
                     beforeSend: function() {                         
                       $('#loader').css('display', 'block');
                      },  
                     success:function(data){  
                         $('#loader').css('display', 'none');
                         $('#epod').modal('toggle');
                         $('#epod_order').html(data);                                                   
                     }  
                }); 
          }            
          function challan(){
              var fav = [];
              $.each($("input[name='waybill']:checked"), function(){   
                  fav.push($(this).val());});
              $.ajax({  
                     url:"<?= site_url('all/bulk_challan') ?>",   
                     method:"POST",  
                     data:{[csrfName]: csrfHash,waybill:fav}, 
                     beforeSend: function() {
                        $('#loader').css('display', 'block');
                      },
                     success:function(data){  
                          $('#loader').css('display', 'none');
                          $('#footer').css('display', 'none');
                         $('#slip_bulk').html(data);
                         var el ='slip_bulk';
                         var restorepage = $('body').html();
                         var printcontent = $('#' + el).clone();
                         $('body').empty().html(printcontent);
                         setTimeout(function () { // wait until all resources loaded 
                          window.print();
                          $('body').html(restorepage); 
                         }, 750);                          
                     }  
                }); 
           }
           function bulk_slip(){
             var fav = [];
             $.each($("input[name='waybill']:checked"), function(){  
               fav.push($(this).val());});
               $.ajax({  
                     url:"<?= site_url('all/bulk_slip') ?>",   
                     method:"POST",  
                     data:{[csrfName]: csrfHash,waybill:fav}, 
                     beforeSend: function() {
                        $('#loader').css('display', 'block');
                      },
                     success:function(data){  
                         $('#loader').css('display', 'none'); 
                         $('#footer').css('display', 'none');
                         $('#slip_bulk').html(data);
                         var el ='slip_bulk';
                         var restorepage = $('body').html();
                         var printcontent = $('#' + el).clone();
                         $('body').empty().html(printcontent);
                         setTimeout(function () { // wait until all resources loaded 
                          window.print();
                          $('body').html(restorepage); 
                         }, 750);                       
                     }                       
                });   
            } 
           
      </script>
