<?php if($page=='md3'){ $wd= 4; $ht =2.5; $style = 'style="min-height:75px;max-height:85px;"';}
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
    .border-bottom {
    border-bottom: 2px solid #000 !important;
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
.border-left {
    border-left: 2px solid #000 !important;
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
    background: #fff;
}
.print1{margin-bottom:30px;}
thead, tbody, tfoot, tr, td, th { white-space: inherit}
</style>
<div class=" d-flex align-content-center flex-wrap" >
    <div class="slabel "> 
        <div class="container" style="margin: 10px auto">            
             <?php 
                $waybill = explode(',',$order->waybills); 
                $size = sizeof($waybill);
                $i=0; 
                foreach ($waybill as $waybill){ $i++;?>
                <div  class="print1 <?= $page;?>">  
                  <table class="stable sborder">
                    <tbody>
                        <tr>
                            <td width="85%" class="p-0 border-0">
                                <table width="100%" class="border-bottom">
                                    <tbody>
                                        <tr>
                                            <td class="row-1-column-1 mp" width="50%">
                                                <img  src="<?= base_url('assets/images/gati.png');?>" style="display:inline; height: 30px"> 
                                            </td>
                                            <td align="right" class="row-1-column-2 mp" width="50%">
                                                 <img  src="<?= base_url('assets/images/logo.png');?>" style=" display:inline; height: 30px">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                
                                <table cellpadding="5" cellspacing="0" class="border-bottom" width="100%">
                                    <tbody>
                                        <tr>
                                            <td class="row-1-column-1" width="50%">
                                                 <strong>DKT NO. <?= $order->lrnum; ?></strong>
                                            </td>
                                            <td align="center" class="row-1-column-2" width="50%">
                                                <strong style="text-transform: uppercase"><?= $order->d_mode; ?></strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                
                                <table cellpadding="5" cellspacing="0" class="border-bottom" width="100%">
                                    <tbody>
                                        <tr>
                                            <td width="30%" class="row-1-column-1" >
                                                <strong>Box: <?php  echo $i.' / '.$size;?> </strong> 
                                            </td>
                                            <td align="center" width="70%">
                                                <div style="padding: 0px; overflow: auto; width:200px;">
                                                   <?php echo '<img class="" alt="'.$waybill.'" src="'.base_url('barcode.php').'?text='.$waybill.'"/>'; ?></div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                 <table cellpadding="5" cellspacing="0" class="border-bottom" width="100%">
                                    <tbody>
                                        <tr>
                                            <td class="border-right padding-6" width="50%">
                                                <strong> From : <?= $ou($pickup->pincode); ?></strong>
                                            </td>
                                            <td class="padding-6" width="50%">
                                                 <strong> To : <?= $ou($address->pincode); ?></strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                 <table cellpadding="5" cellspacing="0" width="100%" <?= $style;?>>
                                    <tbody>
                                        <tr>
                                            <td class=" font-size-12 padding-6" width="100%">
                                                 <p class="margin-0 font-10 line-9 bold">
                                                  <?= $address->name;?>,   <?= $address->address;?>, City: <?= $address->city;?>, PIN: <?= $address->pincode;?>,  Phone: <?= $address->phone;?>   </p>
                                            </td>                                            
                                        </tr>
                                    </tbody>
                                </table>                                 
                            </td>
                            <td width="10%" class="border-left">                                
                                <div style="text-align: center"> <?php echo '<img class="" alt="'.$waybill.'" src="'.base_url('barcode.php').'?text='.$waybill.'&trans=Vertical" style=""/>'; ?></div>
                             </td>
                            <td width="5%">                                
                                <div style="text-align: center; writing-mode: vertical-rl;    transform: rotate(180deg);">
                                    <div style=" font-weight: 700"> <?= $waybill;?></div>
                                 </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
              <?php if($size >$i){ echo '<div class="page-break"></div>';} } ?>
              
        </div>
    </div>
</div>
 