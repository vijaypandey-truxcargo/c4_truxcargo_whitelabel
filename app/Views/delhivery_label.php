<?php
$wd= 8; $ht =2.5; $style = 'style="min-height:75px;max-height:85px;"';
?>  
<style>
  @media print {
        body {
            margin: 0px auto;
            transform: scale(1);
        }
        .print1 {
    margin: 10px;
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
    border-bottom: 1px solid #000 !important;
}
.stable {
    float: left;
    margin: 0px auto 0;
    width: <?= $wd;?>in;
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
    min-height: 580px;
    width: 8in;
    margin: 0% auto;
    background: #fff;
}
.print1{margin-bottom:30px;}
thead, tbody, tfoot, tr, td, th { white-space: inherit}
</style>

<script>
    function CreatePDFfromHTML() {
    var HTML_Width = $(".slabel").width();
    var HTML_Height = $(".slabel").height();
    var top_left_margin = 20;
    var PDF_Width = HTML_Width + (top_left_margin * 2);
    var PDF_Height = (PDF_Width * 1.5) + (top_left_margin * 2);
    var canvas_image_width = HTML_Width;
    var canvas_image_height = HTML_Height;

    var totalPDFPages = Math.ceil(HTML_Height / PDF_Height) - 1;

    html2canvas($(".slabel")[0]).then(function (canvas) {
        var imgData = canvas.toDataURL("image/jpeg", 1.0);
        var pdf = new jsPDF('p', 'pt', [PDF_Width, PDF_Height]);
        pdf.addImage(imgData, 'JPG', top_left_margin, top_left_margin, canvas_image_width, canvas_image_height);
        for (var i = 1; i <= totalPDFPages; i++) { 
            pdf.addPage(PDF_Width, PDF_Height);
            pdf.addImage(imgData, 'JPG', top_left_margin, -(PDF_Height*i)+(top_left_margin*4),canvas_image_width,canvas_image_height);
        }
        pdf.save("<?= $order->lrnum;?>.pdf");
      
     });
}
</script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

 <button class="pull-right btn btn-warning  rounded-pill  m-2" onclick="CreatePDFfromHTML()" ><i class="fa fa-download"></i> Download</button>
<?php 
     if($order->panel=='Bluedart'){$mode='ROAD';}
     else if($order->panel=='Bluedart Air'){$mode='EXPRESS';}
     else {$mode='Documents Express'; }
     $inv = explode(',',$order->n_value);
     $val=0;
     foreach ($inv as $inv){ $val= $val + $inv;}
?>
<div class=" d-flex align-content-center flex-wrap" >
    <div class="slabel "> 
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
                                               
                                                <p class="m-0"><b>LR Number : <?= $order->lrnum;?></b></p>
                                            </td>
                                            <td align="right" class="row-1-column-2  border-bottom" width="60%">
                                              <div class="row">
                                                  <!--<div class="col-lg-3"><h4 style="text-align: left"><?= $mode?></h4></div>-->
                                                <div class="col-lg-9"> <img  src="<?= base_url('assets/images/partner_logo/deliverey.png');?>" style=" display:inline; height: 25px"></div>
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
                                                             <div style="padding: 0px; overflow: auto; width:200px;">
                                                                <?php echo '<img class="" alt="'.$order->lrnum.'" src="'.base_url('barcode.php').'?text='.$order->lrnum.'"/>'; ?>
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
                                                <p class="m-0">Commodity : <?= $order->description;?></p>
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