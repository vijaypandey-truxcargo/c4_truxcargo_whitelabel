<style>th{text-align: center} .skills{min-width: 14%;}</style>
<div id="page-wrapper">
  <div class="graphs">
    <div style=" background: #fff; padding: 16px 0px 0; display: inline-block;  width: 100%;">      
      <div class="col-lg-12"> 
          <?= form_open('admin/load/b2c');?>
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
               <h3>B2C Tonnage </h3>
               <?php $all = $awb;
                      if($all>0){
                        $del = $b2c_num('Delhivery',$condition);
                        $am = $b2c_num('Amazon',$condition);
                        $sh = $b2c_num('Shadowfax',$condition);
                        $xp = $b2c_num('Xpressbees',$condition);
                        $dt = $b2c_num('DTDC',$condition);
                        $ec = $b2c_num('Ecom',$condition);
                        $ek = $b2c_num('Ekart',$condition);
                        $sm = $b2c_num('Shree Maruti',$condition);
                        $intr = $b2c_num('Intargos ',$condition);
                        $ip = $b2c_num('India Post ',$condition);
                        
                        $delhivery = $b2c_kg('Delhivery',$condition);
                        $amazon = $b2c_kg('Amazon',$condition);
                        $shadowfax = $b2c_kg('Shadowfax',$condition);
                        $xpress = $b2c_kg('Xpressbees',$condition);
                        $dtdc = $b2c_kg('DTDC',$condition);
                        $ecom = $b2c_kg('Ecom',$condition);
                        $ekart = $b2c_kg('Ekart',$condition);
                        $shree = $b2c_kg('Shree Maruti',$condition);
                        $intargos = $b2c_kg('Intargos ',$condition);
                        $india = $b2c_kg('India Post ',$condition);                          
                          
                        $a = round($am*100/$all,2);
                        $s = round($sh*100/$all,2);
                        $x = round($xp*100/$all,2);
                        $dtd = round($dt*100/$all,2);
                        $eco = round($ec*100/$all,2);
                        $ekr = round($ek*100/$all,2);
                        $smt = round($sm*100/$all,2);
                        $inta = round($intr*100/$all,2);
                        $ind = round($ip*100/$all,2);
                        $d = round($del*100/$all,2);
                        
                    } else {$a=$s=$x=$dtd=$eco=$ekr=$d=$smt=$intr=$ind=0;}
               ?>
                <div class="col-lg-12"> 
                    <table class="table" style="text-align: center">
                       <thead ><tr><th>Shipping Partner</th><th>AWB Count</th><th>Kg</th><th>Ton</th><th></th></tr></thead>
                      <tbody>
                          <tr>
                              <td width="15%"><img src="https://truxcargo.com/assets/img/delhivery.png" alt=""> </td>
                              <td width="15%"><?= $del;?></td>
                              <td width="15%"><?= round($delhivery,2);?></td>
                              <td width="15%"><?= round($delhivery/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($d<1){echo '10';} else {echo $d;}?>%; height: 23px"><?= $d.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left">  <img src="https://truxcargo.com/assets/img/amazon.png" style="width:83%"> </td>
                              <td><?= $am;?></td>
                              <td><?= round($amazon,2);?></td>
                              <td><?= round($amazon/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($a<1){echo '10';} else {echo $a;}?>%;background-color: #35c5df; height: 23px;"><?= $a.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left">  <img src="https://truxcargo.com/assets/img/Ecom.png" style="width:83%"> </td>
                              <td><?= $ec;?></td>
                              <td><?= round($ecom,2);?></td>
                              <td><?= round($ecom/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($eco<1){echo '10';} else {echo $eco;}?>%;background-color: #35c5df; height: 23px;"><?= $eco.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                           
                          <tr>
                              <td style="text-align: left"><img src="https://truxcargo.com/assets/img/Xpressbees.jpg"> </td>
                              <td><?= $xp;?></td>
                              <td><?= round($xpress,2);?></td>
                              <td><?= round($xpress/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($x<1){echo '10';} else {echo $x;}?>%;background-color: #5fc361;  height: 23px;"><?= $x.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left"><img src="https://truxcargo.com/assets/img/DTDC.png"> </td>
                              <td><?= $dt;?></td>
                              <td><?= round($dtdc,2);?></td>
                              <td><?= round($dtdc/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($dtd<1){echo '10';} else {echo $dtd;}?>%;background-color: #5fc361;  height: 23px;"><?= $dtd.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left"><img src="https://truxcargo.com/assets/img/ekart.png"> </td>
                              <td><?= $ek;?></td>
                              <td><?= round($ekart,2);?></td>
                              <td><?= round($ekart/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($ekr<1){echo '10';} else {echo $ekr;}?>%;background-color: #5fc361;  height: 23px;"><?= $ekr.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left"><img src="https://truxcargo.com/assets/img/shree_maruti.png"> </td>
                              <td><?= $sm;?></td>
                              <td><?= round($shree,2);?></td>
                              <td><?= round($shree/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($smt<1){echo '10';} else {echo $smt;}?>%;background-color: #5fc361;  height: 23px;"><?= $smt.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left"><img src="https://truxcargo.com/assets/img/indiapost.jpg"> </td>
                              <td><?= $ip;?></td>
                              <td><?= round($india,2);?></td>
                              <td><?= round($india/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($ind<1){echo '10';} else {echo $ind;}?>%;background-color: #5fc361;  height: 23px;"><?= $ind.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left"><img src="https://truxcargo.com/assets/img/shadowfax.png"> </td>
                              <td><?= $sh;?></td>
                              <td><?= round($shadowfax,2);?></td>
                              <td><?= round($shadowfax/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($sh<1){echo '10';} else {echo $sh;}?>%;background-color: #5fc361;  height: 23px;"><?= $sh.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                          <tr>
                              <td style="text-align: left"><img src="https://i0.wp.com/intargos.com/wp-content/uploads/2022/05/InTargos-Logo-update-color.png?fit=954%2C277&ssl=1"> </td>
                              <td><?= $intr;?></td>
                              <td><?= round($intargos,2);?></td>
                              <td><?= round($intargos/1000,2);?></td>
                              <td>
                                  <div class="bar">
                                      <div class="skills customer" style="width:<?php if($intr<1){echo '10';} else {echo $intr;}?>%;background-color: #5fc361;  height: 23px;"><?= $intr.'%';?></div>
                                  </div>
                              </td>
                          </tr>
                        
                       </tbody>
                      <tfoot style="border-bottom: 1px solid #dedada;border-top: 1px solid #dedada;">
                        <tr>
                            <td><b>Total</b></td>
                            <td><b><?= $all;?></b></td>
                            <td><b><?= round($b2c_weight,2);?></b></td>
                            <td><b><?= round($b2c_weight/1000,2);?></b></td>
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
