<?php if($page=='a3'){ $wd=3; $ht =3;  $style = 'style="min-height:120px;max-height:130px;"';}
      else if($page=='md3'){ $wd= 4; $ht =2.5; $style = 'style="min-height:75px;max-height:85px;"';}
      else if($page=='sm3'){ $wd= 4; $ht =2; $style = 'style="min-height:70px;max-height:70px;"';}
?>  
<style>
  @media print {
        body {
            margin: 0px auto;
            transform: scale(1);
        }
        .print1 {
    margin: 0;
    margin-bottom: 30px;
}
        @page {
            margin: 5px 10px;
            size: <?= $wd;?>in <?= $ht;?>in portrait;
        }
        .table-container {
            page-break-inside: auto;
            page-break-after: always;
        }
        tr {
            page-break-inside: avoid;
            page-break-after: auto
        }
    }
.stable {
    float: left;
    margin: 0px auto 0;
    width: <?= $wd;?>in;
    height: <?= $ht;?>in;
}
    .border-3-sides {
    border-right: 2px solid #000000;
    border-bottom: 2px solid #000000;
    border-left: 2px solid #000000;
}
.row-1-column-1 {
    border-right: 2px solid #000000;
}
.sborder {
    border: 2px solid #000000;
}
.border-right {
    border-right: 2px solid #000 !important;
}
.stable p {
    font-size: 13px;
    color: #333333;
    line-height: 1.3;
}
.slabel {
    min-height: 580px;
    width: 100%;
    margin: 0% auto;
}
.bn{width:200px; overflow:hidden;}
.print1{margin-bottom:30px;background: #fff;}
thead, tbody, tfoot, tr, td, th { white-space: inherit}
</style>
<div class=" d-flex align-content-center flex-wrap" >
    <div class="slabel "> 
        <div class="container">            
             <?php 
              if(!empty($this->user->logo)) { $logo=base_url().'uploads/logo/'.$this->user->logo; }
              else{$logo=base_url('assets/images/logo.png');}
                 if(empty($img)){
                    $waybill = explode(',',$order->waybills); 
                    $size1 = sizeof($waybill);
                    array_push($waybill, ($waybill[$size1-1]+1));
                    $size = $size1 + 1;
                 }
                 else {
                     $waybill = $img;
                     $size = sizeof($waybill);
                 }
                 $master = $waybill[0]; 
                 if($page=='a3'){$width=125;}else {$width=105;}
             
            $i=0;  
            foreach ($waybill as $waybill){ $i++;?>
            <div  class="print1 <?= $page;?>">  
                <table class="stable">
                    <tbody>
                        <tr>
                            <td>
                                <table class="sborder" width="100%">
                                    <tbody>
                                        <tr>
                                            <td class="row-1-column-1 mp" width="50%">
                                                  <img  src="<?= base_url('assets/images/Logo_1.png');?>" style="display:inline" width="<?= $width;?>"> 
                                            </td>
                                            <td align="right" class="row-1-column-2 mp" width="50%">
                                                 <img  src="<?= $logo;?>" style=" display:inline" width="<?= $width;?>">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <?php if($page!='sm3'){?>
                                <table cellpadding="5" cellspacing="0" class="border-3-sides" width="100%">
                                    <tbody>
                                        <tr>
                                            <td class="row-1-column-1" width="50%">
                                                 <strong><?php echo $order->order_id; ?></strong>
                                            </td>
                                            <td align="center" class="row-1-column-2" width="50%">
                                                <strong><?php if($i==1){echo 'MASTER';}else {echo 'CHILD';}?></strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <?php } else {?> 
                                <table cellpadding="5" cellspacing="0" class="border-3-sides" width="100%">
                                    <tbody>
                                        <tr>
                                            <td class="row-1-column-1" width="40%">
                                                 <strong><?php echo $order->order_id; ?></strong>
                                            </td>
                                            <td align="center" class="row-1-column-1" width="30%">
                                                <strong><?php if($i==1){echo 'MASTER';}else {echo 'CHILD';}?></strong>
                                            </td>
                                            
                                            <td class="border-right padding-6" width="30%">
                                                <strong> <?php  if($i==$size){echo 'DOC';}else{echo $i.' / '.($size-1);}?></strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <?php }?>
                                <table cellpadding="5" cellspacing="0" class="border-3-sides padding-6" width="100%">
                                    <tbody>
                                        <tr>
                                            <td width="30%" class="row-1-column-1" >
                                                <strong style="font-size:13px">  LRN : <?php echo $order->lrnum; ?> </strong> 
                                            </td>
                                            <td align="center" width="70%">
                                                <div style="padding: 0px; overflow: auto; width:210px;">
                                                   <?php echo '<img class="bn" alt="'.$waybill.'" src="'.base_url('barcode.php').'?text='.$waybill.'"/>'; ?></div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <?php if($page!='sm3'){?>
                                <table cellpadding="5" cellspacing="0" class="border-3-sides" width="100%">
                                    <tbody>
                                        <tr>
                                            <td class="border-right padding-6" width="40%">
                                                <strong> <?php  if($i==$size){echo 'DOC';}else{echo 'Box: '.$i.' / '.($size-1);}?></strong>
                                            </td>
                                            <td align="center" class="padding-6" width="60%">
                                                <p class="mar-0-lin-9-f-10 bold"><?= $order->description;?></p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <?php }?>
                                <table cellpadding="5" cellspacing="0" class="border-3-sides" width="100%" <?= $style;?>>
                                    <tbody>
                                        <tr>
                                            <td class="border-right font-size-12 padding-6" width="100%">
                                                 <p class="margin-0 font-10 line-9 bold">
                                                  <?= $address->name;?>   <?= $address->address;?>, City: <?= $address->city;?>, PIN: <?= $address->pincode;?>,  Phone: <?= $address->phone;?>   </p>
                                            </td>
                                            
                                        </tr>
                                    </tbody>
                                </table>
                                 
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="page-break"></div>
              <?php  } ?>
              
        </div>
    </div>
</div>
 