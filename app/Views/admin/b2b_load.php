<style>th{text-align: center}.skills{min-width: 14%;}</style>
<div id="page-wrapper">
  <div class="graphs">
    <div style=" background: #fff; padding: 16px 0px 0; display: inline-block;  width: 100%;">      
      <div class="col-lg-12"> 
          <?= form_open('admin/load/b2b');?>
          <div class="col-lg-3">
                <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if($this->session->flashdata('date')=='All'){echo 'selected="selected"';}?>>All Dates</option>
                          <option value="Today" <?php if($this->session->flashdata('date')=='Today'){echo 'selected="selected"';}?>>Today</option>
                          <option value="Yesterday" <?php if($this->session->flashdata('date')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                          <option value="7 Days" <?php if($this->session->flashdata('date')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                          <option value="30 Days" <?php if($this->session->flashdata('date')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                          <option value="This Month" <?php if($this->session->flashdata('date')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                          <option value="Last Month" <?php if($this->session->flashdata('date')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                          <option value="Custom Range" <?php if($this->session->flashdata('date')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                      </select>                     
                </p>
          </div> 
          <div class="col-lg-3" id="show" style="display:<?php if($this->session->flashdata('date1')){echo 'block';} else {echo 'none';}?>">
                <p class="input-group"><input type="date" name="date1" class="form-control" value="<?= $this->session->flashdata('date1');?>"> </p>
          </div>
          <div class="col-lg-3" id="show1" style="display:<?php if($this->session->flashdata('date2')){echo 'block';} else {echo 'none';}?>">
                <p class="input-group"><input type="date" name="date2" class="form-control" value="<?= $this->session->flashdata('date2');?>"> </p>
          </div>
          <div class="col-lg-3" id="apply">
                <p class="input-group"><input type="submit" name="submit" value="Apply" class="btn btn-primary"></p> 
          </div> 
          <?= form_close();?>
      </div> 
    </div>   
    <div class="four-grids mb-0">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
               <div class="card-body">
               <h3>B2B Tonnage </h3>
               <?php $all = $lrs_weight;
                      if($all>0){
                        $o= round($oxyzen*100/$all,2);
                        $g= round($gati*100/$all,2);
                        $r= round($rivigo*100/$all,2);
                        $dt= round($dtdc*100/$all,2);
                        $sr= round($smartr*100/$all,2);
                        $eb= round($ekart*100/$all,2);
                        $bd= round($bluedart*100/$all,2);
                        $d=  round($delhivery*100/$all,2);
                    } else {$d=$r=$o=$g=$dt=$sr=$eb=$bd=0;}
               
               ?>
                <div class="col-lg-12"> 
                    <table class="table" style="text-align: center">
                       <thead ><tr><th>Shipping Partner</th><th>LR Count</th><th>Kg</th><th>Ton</th><th></th></tr></thead>
                      <tbody>
                          <tr>
                              <td width="15%"><img src="https://truxcargo.com/assets/img/delhivery.png" alt=""> </td>
                              <td width="15%"><?= $del_count;?></td>
                              <td width="15%"><?= round($delhivery,2);?></td>
                              <td width="15%"><?= round($delhivery/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($d<1){echo '10';} else {echo $d;}?>%; height: 23px"><?= $d.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left"> <img src="https://truxcargo.com/assets/img/DTDC.png" style="width:88%"> </td>
                              <td><?= $d_count;?></td>
                              <td><?= round($dtdc,2);?></td>
                              <td><?= round($dtdc/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($dt<1){echo '10';} else {echo $dt;}?>%;background-color: #35c5df; height: 23px;"><?= $dt.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left"> <img src="https://truxcargo.com/assets/img/Bluedart.png" style="width:88%"> </td>
                              <td><?= $b_count;?></td>
                              <td><?= round($bluedart,2);?></td>
                              <td><?= round($bluedart/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($bd<1){echo '10';} else {echo $bd;}?>%;background-color: #35c5df; height: 23px;"><?= $bd.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                           <tr>
                              <td style="text-align: left"> <img src="https://truxcargo.com/assets/img/Smartr.png" style="width:88%"> </td>
                              <td><?= $s_count;?></td>
                              <td><?= round($smartr,2);?></td>
                              <td><?= round($smartr/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($sr<1){echo '10';} else {echo $sr;}?>%;background-color: #35c5df; height: 23px;"><?= $sr.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left"> <img src="https://truxcargo.com/assets/img/gati.png" style="width:88%"> </td>
                              <td><?= $g_count;?></td>
                              <td><?= round($gati,2);?></td>
                              <td><?= round($gati/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($g<1){echo '10';} else {echo $g;}?>%;background-color: #35c5df; height: 23px;"><?= $g.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left"><img src="https://truxcargo.com/assets/img/rivigo.png" style="width:81%"> </td>
                              <td><?= $r_count;?></td>
                              <td><?= round($rivigo,2);?></td>
                              <td><?= round($rivigo/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($r<1){echo '10';} else {echo $r;}?>%;background-color: #df3535; height: 23px;"><?= $r.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left"><img src="https://truxcargo.com/assets/img/Oxygen.png" style="width:88%"> </td>
                              <td><?= $o_count;?></td>
                              <td><?= round($oxyzen,2);?></td>
                              <td><?= round($oxyzen/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($o<1){echo '10';} else {echo $o;}?>%;background-color: #5fc361;  height: 23px;"><?= $o.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left"><img src="https://truxcargo.com/assets/img/ekart.png" style="width:78%"> </td>
                              <td><?= $e_count;?></td>
                              <td><?= round($ekart,2);?></td>
                              <td><?= round($ekart/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($eb<1){echo '10';} else {echo $eb;}?>%;background-color: #5fc361;  height: 23px;"><?= $eb.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                        
                       </tbody>
                      <tfoot style="border-bottom: 1px solid #dedada;border-top: 1px solid #dedada;">
                        <tr>
                            <td><b>Total</b></td>
                            <td><b><?= $lrs_count;?></b></td>
                            <td><b><?= round($lrs_weight,2);?></b></td>
                            <td><b><?= round($lrs_weight/1000,2);?></b></td>
                            <td></td>
                        </tr>
                      </tfoot>
                   </table>  
                </div>
               
                </div>
             </div> 
        </div>
       
        <div class="clearfix"></div>
        </div>
        
        
     
 <script>
 function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
