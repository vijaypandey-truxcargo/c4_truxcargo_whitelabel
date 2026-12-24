<?php
$wd = isset($label_width) ? (float)$label_width : 8.27;
$ht = isset($label_height) ? (float)$label_height : 11.69;
$base_wd = 8;
$base_ht = 5.8;
$side_margin = 0.15;
$scale_x = max(0.1, ($wd - (2 * $side_margin)) / $base_wd);
$scale_y = min($scale_x, $ht / $base_ht);
$style = 'style="min-height:75px;max-height:85px;"';
?>  
<style>
  @media print {
        body {
            margin: 0px auto;
            transform: scale(1);
        }
        .print1 {
    margin: 0;
}
        @page {
            margin: 0;
            size: <?= $wd;?>in <?= $ht;?>in;
        }
        .label-actions { display: none !important; }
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
    border-bottom: 1px solid #000 !important;
}
.stable {
    float: left;
    margin: 0px auto 0;
    width: <?= $base_wd;?>in;
}
    .border-3-sides {
    border-right: 1px solid #000000;
    border-bottom: 1px solid #000000;
    border-left: 1px solid #000000;
}
.sr{    float: right;
    padding: 0px 12px;}
.row-1-column-1 {
    border-right: 1px solid #000000;
}
.sborder {
    border: 1px solid #000000;
}
.border-right {
    border-right: 1px solid #000 !important;
}
.border-left {
    border-left: 1px solid #000 !important;
}
.stable p {
    font-size: 15px;
    color: #000;
        font-weight: 500;
    line-height: 1.3;
    font-family: math;
}
td{ padding: 6px;}
.slabel {
    width: <?= $wd;?>in;
    height: <?= $ht;?>in;
    margin: 0% auto;
    background: #fff;
    overflow: hidden;
}
.label-canvas {
    width: <?= $base_wd;?>in;
    height: <?= $base_ht;?>in;
    margin-left: <?= $side_margin;?>in;
    transform: scale(<?= $scale_x;?>, <?= $scale_y;?>);
    transform-origin: top left;
}
.print1{margin-bottom:30px;}
.label-actions { text-align: right; margin: 8px; }
thead, tbody, tfoot, tr, td, th { white-space: inherit}
</style>

<script>
    async function CreatePDFfromHTML() {
        const label = document.querySelector('.slabel');
        if (!label || typeof html2canvas !== 'function' || typeof jsPDF !== 'function') {
            alert('Label PDF could not be created. Please refresh and try again.');
            return;
        }

        try {
            // Wait for barcode/logo images before taking the label snapshot.
            await Promise.all(Array.from(label.querySelectorAll('img')).map((image) => {
                if (image.complete) {
                    return typeof image.decode === 'function' ? image.decode().catch(() => {}) : Promise.resolve();
                }
                return new Promise((resolve) => {
                    image.onload = resolve;
                    image.onerror = resolve;
                });
            }));

            const canvas = await html2canvas(label, {
                scale: 2,
                backgroundColor: '#ffffff',
                useCORS: true,
                logging: false
            });
            if (!canvas.width || !canvas.height) {
                throw new Error('The label image is empty.');
            }

            const imgData = canvas.toDataURL('image/jpeg', 0.98);
            // jsPDF 1.5 expects custom page dimensions in points; passing inch
            // values here creates a postage-stamp sized PDF page.
            const pageWidth = <?= $wd;?> * 72;
            const pageHeight = <?= $ht;?> * 72;
            const orientation = pageWidth > pageHeight ? 'l' : 'p';
            const pdf = new jsPDF(orientation, 'pt', [pageWidth, pageHeight]);
            pdf.addImage(imgData, 'JPEG', 0, 0, pageWidth, pageHeight);
            pdf.save("<?= $order->lrnum;?>-<?= isset($label_size) ? $label_size : 'a4';?>.pdf");
        } catch (error) {
            console.error('Blue Dart label PDF generation failed:', error);
            alert('Label PDF could not be created. Please refresh and try again.');
        }
    }
</script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

<div class="label-actions">
 <strong>Blue Dart Label: <?= html_escape(isset($label_size_title) ? $label_size_title : 'A4');?></strong>
 <button class="btn btn-primary rounded-pill m-2" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
 <button class="btn btn-warning rounded-pill m-2" onclick="CreatePDFfromHTML()"><i class="fa fa-download"></i> Download</button>
</div>
<?php 
     if($order->panel=='Bluedart'){$mode='ROAD';}
     else if($order->panel=='Bluedart Air'){$mode='EXPRESS';}
     else {$mode='Documents Express'; }
     $inv = explode(',',$order->n_value);
     $val=0;
     foreach ($inv as $inv){
         //$val= $val + $inv; 
         
         $val = !empty($order->n_value) ? array_sum(array_map('floatval', explode(',', $order->n_value))) : 0;
     }
     
?>
<div class=" d-flex align-content-center flex-wrap" >
    <div class="slabel "> 
      <div class="label-canvas">
           <div class="container" style="margin: 1px auto;    display: contents;">  
                <div  class="print1">  
                  <table class="stable sborder">
                    <tbody>
                        <tr>
                            <td width="100%" class="p-0 border-0">
                                <table width="100%" class="border-bottom">
                                    <tbody>
                                        <tr>
                                            <td class="row-1-column-1 border-bottom" width="40%">
                                                <p><b>Origin : <?= $code->code.' / '.$code->code1;?></b></p>
                                                <p class="m-0"><b>Destination : <?= $code1->code.' / '.$code1->code1;?></b></p>
                                            </td>
                                            <td align="right" class="row-1-column-2  border-bottom" width="60%">
                                              <div class="row">
                                                  <div class="col-lg-3"><h4 style="text-align: left"><?= $mode?></h4></div>
                                                <div class="col-lg-9"> <img  src="<?= base_url('assets/images/partner_logo/Bluedart.png');?>" style=" display:inline; height: 25px"></div>
                                              </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="row-1-column-1 border-bottom" width="40%">
                                                <p>Shipper </p>
                                                <p>Sender : <?= $pickup->name;?></p>
                                                <p>Address : <?= $pickup->address.','.$pickup->city;?></p>
                                                <p>Pincode : <?= $pickup->pincode;?></p>
                                                <p class="m-0">Tel/Mob:  ******<?= substr($pickup->phone,6);?></p>
                                            </td>
                                            <td class="row-1-column-2 border-bottom" width="60%">
                                               <p>To </p>
                                                <p>Attention : <?= $address->name;?></p>
                                                <p>Address : <?= $address->address.','.$address->city;?></p>
                                                <p>Pincode : <?= $address->pincode;?></p>
                                                <p class="m-0">Tel/Mob:  ******<?= substr($address->phone,6);?></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="border-bottom p-0" width="100%" colspan="2">
                                                <table width="100%">
                                                    <tbody>
                                                        <tr>
                                                          <td class="row-1-column-1 border-bottom" width="30%">
                                                             <p>Pickup Date :</p>
                                                             <p>Time :</p>
                                                             <p>Emp# :</p>
                                                             <p>Sign :</p>
                                                             <p>PUR :</p>
                                                             <p class="m-0">Pack Type :</p>
                                                          </td>
                                                          <td class="row-1-column-1 border-bottom" align="center" width="45%">
                                                            
                                                            <div style="/* padding: 0px; *//* overflow: auto; *//* width:200px; */">
                                                                <?php echo '<img class="" alt="'.$order->lrnum.'" src="'.base_url('barcode1.php').'?text='.$order->lrnum.'" style="width: 94%;margin-bottom: 31px;"/>'; ?>
                                                             </div>
                                                              <br>
                                                              <h3><?= $order->lrnum;?></h3>
                                                          </td>
                                                          <td class="border-bottom"  width="25%">
                                                              <p>Dox/NonDox : <span class="sr"><?= $order->qty;?></span></p>
                                                             <p>No.of Pkg : <span class="sr"><?= $order->qty;?></span></p>
                                                             <p>Act Wt(kg) : <span class="sr"><?= number_format($order->weight,2);?></span></p>
                                                             <p>Dim Wt(kg) :</p>
                                                             <p class="m-0">Chg Wt(kg :</p>
                                                          </td>
                                                        </tr>
                                                        <tr>
                                                          <td class="row-1-column-1 mp" width="30%">
                                                             <p>Transaction Code :</p>
                                                          </td>
                                                          <td class="row-1-column-1 mp"  width="45%">
                                                              <p>Ref # : <?= $order->order_id;?></p>
                                                              <p class="m-0">Spl Inst  : </p>
                                                          </td>
                                                          <td  width="25%">
                                                              <p>Declared Value  : <span class="sr"><?= number_format($val,2);?></span></p>
                                                              <p class="m-0">Collectable Amt : <span class="sr">0.00</span></p>
                                                           
                                                          </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </td>                                           
                                        </tr>
                                        <tr>
                                            <td class=" border-bottom" width="100%" colspan="2">
                                                <p>Commodity : <?= html_escape($order->description);?></p>
                                                <p class="m-0">E-Way Bill : <?= html_escape($order->ewaybill);?></p>
                                            </td>                                           
                                        </tr>
                                        <tr>
                                            <td class=" border-bottom" width="100%" colspan="2">
                                                <p class="m-0">Delivery Details : </p>
                                            </td>                                           
                                        </tr>
                                        <tr>
                                            <td class="" width="100%" colspan="2">
                                                <div class="row">
                                                    <div class="col-lg-4">
                                                        <p>Delivery Date :</p>
                                                        <p>Time :</p>
                                                        <p class="m-0">Name :</p>
                                                    </div>
                                                <div class="col-lg-8"> 
                                                    <p>Consignee Signature :</p>                                                      
                                                </div>
                                              </div>
                                            </td>                                           
                                        </tr>
                                    </tbody>
                                </table>                       
                            </td>                            
                        </tr>
                    </tbody>
                </table>
            </div>            
        </div>
      </div>
    </div>
</div>  
