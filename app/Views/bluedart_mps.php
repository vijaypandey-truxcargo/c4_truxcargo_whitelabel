<?php $this->load->helper('mps');
      if($page=='md3'){ $wd= 4; $ht =2.5; $style = 'style="min-height:75px;max-height:85px;"';}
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
            margin: 00px;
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
    min-height: 440px;
    width: 294px;
    margin: 0% auto;
    background: #fff;
}
.print1{margin-bottom:0px;
    display: flex;
}
thead, tbody, tfoot, tr, td, th { white-space: inherit}
.stable td {
    font-size: 13px;
    vertical-align: middle;
    color: #000;
    padding:5.2px 3px
}
</style>
<script>
    function CreatePDFfromHTML() {
    var HTML_Width = $(".slabel").width();
    var HTML_Height = $(".slabel").height();
    var top_left_margin = 0;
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

<div class=" d-flex align-content-center flex-wrap" >
    <div class="slabel "> 
        <div class="container" style="margin: 1px auto; display: contents;">            
             <?php 
              if($order->panel=='Bluedart' || $order->panel=='Bluedart Surface'){$mode='ROAD';}
              else if($order->panel=='Bluedart Air'){$mode='EXPRESS';}
              else if($order->panel=='Bluedart DP'){$mode='Documents Express'; }
              else {$mode=$order->panel;}
                $waybill = $pieces;
                $size = sizeof($waybill);
                $i=0; 
                foreach ($waybill as $waybill){ $i++;?>
                <div  class="print1 ">  
                  <table class="stable sborder">
                    <tbody>
                        <tr>
                            <td width="85%" class="border-0" style="padding:10px 18px">
                                <table width="100%">
                                    <tbody>
                                        <tr>
                                            <td class=" mp text-right" width="100%" colspan="2">
                                                <p style="font-size: 15px; font-weight: 700;margin: 0"> <?= html_escape($mode); ?></p>
                                            </td>                                            
                                        </tr>
                                         <tr>
                                            <td align="center" colspan="2">
                                                <div style="padding: 0px; overflow: hidden; width:250px;">
                                                   <img alt="<?= html_escape($waybill); ?>" src="<?= mps_barcode_data_uri($waybill); ?>" style="max-width:100%;height:auto;"/>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td  width="30%">
                                                 <strong>MPS :</strong>
                                            </td>
                                            <td align="center" width="70%">
                                                <strong><?= html_escape($waybill); ?></strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td  width="30%">
                                                 <strong>Ref no :</strong>
                                            </td>
                                            <td  align="center" width="70%">
                                                <strong><?= html_escape($order->order_id); ?></strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td  width="30%">
                                                 <strong>PCS :</strong>
                                            </td>
                                            <td  align="center" width="70%">
                                                <strong><?php  echo $i.' OF '.$size;?></strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td  width="30%">
                                                 <strong>Rout :</strong>
                                            </td>
                                            <td  align="center" width="70%">
                                                <strong><?= html_escape(($pickup->city ?? '').' TO '.($address->city ?? '')); ?></strong>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>                                                              
                            </td>                            
                        </tr>
                    </tbody>
                  </table>
                </div>          
            <div style="page-break-inside: avoid">
             <!-- <?php if($size >$i){ echo '<div class="page-break"></div>';}  ?>      -->   
                <?php }?>
        </div>
    </div>
</div>
