<style>    
thead, tbody, tfoot, tr, td, th { white-space: inherit}
</style>
<div class=" d-flex align-content-center flex-wrap mt-4" >
    <div class="slabel "> 
        <div class="container">            
         <?php if(empty($slip)){
            $waybill = explode(',',$order->waybills);  $master = explode(',',$order->waybills)[0];
             $size = sizeof($waybill);
            $i=0;  
            if($order->panel=='TruxCargo'){
            foreach ($waybill as $waybill){ $i++;?>
            <div  class="print1 wd-50">  
                <table class="stable">
                    <tbody>
                        <tr>
                            <td>
                                <table class="sborder" width="100%">
                                    <tbody>
                                        <tr>
                                            <td class="row-1-column-1" width="50%">
                                                <img  src="<?= base_url('assets/images/logo.png');?>" style="padding:1px; display:inline" width="125">
                                            </td>
                                            <td align="right" class="row-1-column-2" width="50%">
                                                <strong>Order ID : </strong><br><?php if($i==$size){echo 'DOC_'.$order->lrnum;}else{ echo $order->order_id;} ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table cellpadding="5" cellspacing="0" class="border-3-sides" width="100%">
                                    <tbody>
                                        <tr>
                                            <td class="row-1-column-1" width="50%">
                                                <strong> Master :<br> <?= $master;?> </strong>
                                            </td>
                                            <td align="center" class="row-1-column-2" width="50%">
                                                <strong><?php if($i==1){echo 'Master';}else {echo 'child';}?></strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table cellpadding="5" cellspacing="0" class="border-3-sides padding-6" width="100%">
                                    <tbody>
                                        <tr>
                                            <td align="center" width="100%">
                                                <div style="padding: 0px; overflow: auto; width:200px;">
                                                   <?php echo '<img class="" alt="'.$waybill.'" src="'.base_url('barcode.php').'?text='.$waybill.'"/>'; ?>
                                                </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table cellpadding="5" cellspacing="0" class="border-3-sides" width="100%">
                                    <tbody>
                                        <tr>
                                            <td class="border-right padding-6" width="30%">
                                                <strong> <?php  if($i==$size){echo 'Documents';}else{echo 'Box: '.$i.' / '.($size-1);}?></strong>
                                            </td>
                                            <td width="40%" class="border-right" align="center"><b>TruxCargo </b></td>
                                            <td align="center" class="padding-6" width="30%">
                                                <p class="mar-0-lin-9-f-10"><?= $address->pincode;?> <br><?= $order->deliver_center;?></p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table cellpadding="5" cellspacing="0" class="border-3-sides" width="100%">
                                    <tbody>
                                        <tr>
                                            <td class="border-right font-size-12 padding-6" width="70%">
                                                <p class="bold margin-0">Shipping address : </p>
                                                <p class="margin-0 font-10 line-9">
                                                    <?= $address->address;?>, City: <?= $address->city;?>, PIN: <?= $address->pincode;?>,  Phone: <?= $address->phone;?>   </p>
                                            </td>
                                            <td class="font-12 padding-6" width="30%">
                                                <p _ngcontent-c4="" class="mar-0-lin-9-f-10"><?= $order->description;?></p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table cellpadding="5" cellspacing="0" class="border-3-sides" width="100%">
                                    <tbody>
                                        <tr>
                                            <td align="left" class="padding-6" width="100%">
                                                <p class="mar-0-lin-9-f-10 bold">Return address : </p>
                                                <p class="mar-0-lin-9-f-10">
                                                  <?= $pickup->address;?>,<?= $pickup->city;?>,<?= $pickup->state;?>-<?= $pickup->pincode;?>  </p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
              <?php if($i%4==0){echo ' <div class="page-break"></div>';}}
            } }
             else {?>
              <div class="slip" id="slip" style=" display: block; width: 50%;margin: auto;"><?= $slip;?></div>
              <script>
                  packaging();
                  function packaging(){       
                          var el ='slip';
                          var printcontent = $('#' + el).clone();
                         $('body').empty().html(printcontent);                         
                         setTimeout(function () { // wait until all resources loaded 
                          window.print();
                          }, 750);
                     }                             
                 window.onafterprint = function() { window.close(); }
             </script>
             <?php }?>                             
        </div>
    </div>
</div>
 