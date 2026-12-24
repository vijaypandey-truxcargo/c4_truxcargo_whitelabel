<?php
$wd= 8; $ht =2.5;

$waybills = explode(',', $order->waybills);
$mode = strtoupper($order->d_mode);

// declared value calculate
$inv = explode(',',$order->n_value);
$val=0;
foreach ($inv as $v){ $val += (float)$v; }
?>

<style>
@media print {
    @page {
        margin: 5px 10px;
        size: <?= $wd;?>in <?= $ht;?>in portrait;
    }
}
.stable { width: <?= $wd;?>in; border:1px solid #000; }
td{ padding:6px; font-size:14px; }
.border-bottom{ border-bottom:1px solid #000; }
.border-right{ border-right:1px solid #000; }
.sr{ float:right; }
</style>

<div class="slabel">

<?php foreach($waybills as $awb){ ?>

<table class="stable">
<tbody>

<!-- HEADER -->
<tr>
<td width="40%" class="border-bottom border-right">
    <p><b>Origin : <?= $pickup->pincode;?> (<?= $code->sale_zone ?? '';?>)</b></p>
    <p><b>Destination : <?= $address->pincode;?> (<?= $code->sale_zone ?? '';?>)</b></p>
</td>

<td width="60%" class="border-bottom">
    <div style="display:flex;justify-content:space-between;align-items:center;">
        <h3><?= $mode;?></h3>
       <img src="<?= base_url('assets/images/partner_logo/xpressbees.png');?>" 
     style="height:50px; width:auto;">
    </div>
</td>
</tr>

<!-- ADDRESS -->
<tr>
<td class="border-bottom border-right">
    <p><b>Shipper</b></p>
    <p><?= $pickup->name;?></p> 
    <p><?= $pickup->address.', '.$pickup->city;?></p>
    <p><?= $pickup->pincode;?></p>
    <p>Mob: ******<?= substr($pickup->phone,6);?></p>
</td>

<td class="border-bottom">
    <p><b>To</b></p>
    <p><?= $address->name;?></p>
    <p><?= $address->address.', '.$address->city;?></p>
    <p><?= $address->pincode;?></p>
    <p>Mob: ******<?= substr($address->phone,6);?></p>
</td>
</tr>
 
<!-- BARCODE + DETAILS --> 
<tr>
<td colspan="2" class="border-bottom">
 
<table width="100%">
<tr>

<!-- LEFT -->
<td width="30%" class="border-right">
    <p>Pickup Date :</p> 
    <p>Time :</p>
    <p>Emp# :</p>
    <p>Sign :</p>
</td>
 
<!-- CENTER (AWB) -->
<td width="40%" class="border-right" align="center">
    <img src="<?= base_url('barcode1.php?text='.$order->lrnum) ?>" style=" width: 96%; " />
    <br> 
    <br> 
    <br> 
    <h3><?= $order->lrnum ?></h3>
</td> 

<!-- RIGHT -->
<td width="30%">
    <p>No. Pkg : <span class="sr"><?= $order->qty;?></span></p>
    <p>Weight : <span class="sr"><?= number_format($order->weight,2);?></span></p>
    <p>Dox : <span class="sr"><?= ($order->description=='Documents')?'DOC':'NDOC';?></span></p>
</td>

</tr>

<tr>
<td class="border-right">
    <p>Transaction :</p>
</td>

<td class="border-right">
    <!--<p>Ref #: <?= $order->lrnum;?></p>-->
</td>

<td>
    <p>Value : <span class="sr"><?= number_format($val,2);?></span></p>
    <p>COD : <span class="sr"><?= number_format($order->amount ?? 0,2);?></span></p>
</td>
</tr>

</table>

</td>
</tr>

<!-- COMMODITY -->
<tr>
<td colspan="2" class="border-bottom">
    <p>Commodity : <?= $order->description;?></p>
</td>
</tr>

<!-- DELIVERY -->
<tr>
<td colspan="2">
    <p>Delivery Details :</p>
    <p>Receiver Sign :</p>
</td>
</tr>

</tbody>
</table>

<br>

<?php } ?>

</div>