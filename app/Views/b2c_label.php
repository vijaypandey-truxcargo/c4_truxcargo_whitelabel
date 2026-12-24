
<script>
    function CreatePDFfromHTML() {
    var HTML_Width = $(".shipping-label").width();
    var HTML_Height = $(".shipping-label").height();
    var top_left_margin = 10;
    var PDF_Width = HTML_Width + (top_left_margin * 2);
    var PDF_Height = (PDF_Width * 1.5) + (top_left_margin * 2);
    var canvas_image_width = HTML_Width;
    var canvas_image_height = HTML_Height;

    var totalPDFPages = Math.ceil(HTML_Height / PDF_Height) - 1;

    html2canvas($(".shipping-label")[0]).then(function (canvas) {
        var imgData = canvas.toDataURL("image/jpeg", 1.0);
        var pdf = new jsPDF('p', 'pt', [PDF_Width, PDF_Height]);
        pdf.addImage(imgData, 'JPG', top_left_margin, top_left_margin, canvas_image_width, canvas_image_height);
        for (var i = 1; i <= totalPDFPages; i++) { 
            pdf.addPage(PDF_Width, PDF_Height);
            pdf.addImage(imgData, 'JPG', top_left_margin, -(PDF_Height*i)+(top_left_margin*4),canvas_image_width,canvas_image_height);
        }
        pdf.save("<?= $waybill;?>.pdf");
      
     });
}
</script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

<?php  $mode=$output['data']['mode'];
              if(!empty($output['data']['cod'])){$cod='<br><i class="fa fa-inr code"> </i>'.$output['data']['cod'];} else{$cod='';}?>
<style>
thead, tbody, tfoot, tr, td, th { white-space: inherit}
body{color:#000;}
</style>
 
 <button class="pull-right btn btn-warning  rounded-pill  m-2" onclick="CreatePDFfromHTML()" ><i class="fa fa-download"></i> Download</button>
<div class="align-content-center flex-wrap " >
    <br> <div class="shipping-label ">
      <?php $master = $waybill;
   if(empty($output['data']['mps'])){$mps_count=1;}else{$mps= explode(',',$output['data']['mps']); $mps_count= sizeof($mps);}
      for($i=0;$i<$mps_count;$i++){      ?>
   
    <div style="width: 4in; min-width: 4in;min-height: 6in;max-width: 4in;margin: 0 auto;font-family:Arial Veranda, Helevetica, Avant Garde" class="scaled-wrapper">
        <div class="scaled-content" style="background: white;">
            <table style="width: 100%; border: 2px solid black;">
                <tbody>
                    <tr style="border: 2px solid black;">
                        <td style="border-right: 2px solid black;text-align: center;width:40%">
                            <?php  if(!empty($output['data']['logo'])){echo '<img src="'.$output['data']['logo'].'" style="max-height:80px;margin:auto;display:block;max-width:190px">'; } ?>
                        </td>
                        <td style="text-align: center">
                       <?php echo '<img src="'.$output['data']['pimg'].'" style="max-height:80px;margin:auto;display:block;">';?>
                        </td>
                    </tr>
                    <?php  if($mps_count>1){
                       if($i==0){$mp='Master Package';} else {$mp='Child Package'; $waybill=$mps[$i]; } ?>
                    <tr style="border: 2px solid black;">
                      <td style="border-right: 2px solid black;padding: 1mm;width:30%"> <?=$mp; ?></td>
                      <td style="padding: 1mm;">Master AWB: <?= $master;?></td>
                    </tr><?php }?>
                    <tr>
                        <td align="center" colspan="2" style="padding: 1mm;">
                            <div style="max-height: 18mm;overflow:hidden;width: 3.6in;">
                                <?php echo '<img class="" alt="'.$waybill.'" src="'.base_url('barcode.php').'?text='.$waybill.'"/>';?>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 1mm;"><?= $output['data']['pincode'];?></td>
                        <td align="right" style="font-weight: bold; padding: 1mm;"><?= $output['data']['order_id'];?></td>
                    </tr>
                </tbody>
            </table>
            <table style="width: 100%; border: 2px solid black; border-top: none;">
                <tbody>
                    <tr>
                        <td style="border-right: 2px solid black; padding: 1mm; font-size: 3.5mm;width:65%">
                            <div style="font-weight: bold;">Ship To:</div>
                            <div style="text-transform: uppercase; font-weight: bold; font-size: initial;"><?= $output['data']['consignee_name']?></div>
                            <div><?= $output['data']['address']?></div>
                            <div><?= $output['data']['city']?> </div>
                            <div style="font-weight: bold;">PIN:<?= $output['data']['pincode']?></div>
                        </td>
                        <td style="font-weight: bold; padding: 1mm;" align="center">
                            <div><?= $output['data']['payment_mode'];?></div>
                            <div><?= $mode;?></div>
                            <div style="margin: 3mm;"><?= $cod;?></div>
                             <?php  if($mps_count>1){ echo '<hr>MULTI-PIECE<br>Count:'.$mps_count;}?>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table style="width: 100%; border: 2px solid black; border-top: none; font-size: 3.5mm; border-collapse: collapse;">
                <tbody>
                    <tr>
                        <td style="border-right: 2px solid black; padding: 1mm;width:50%">
                            <?php  if(!empty($output['data']['seller_name'])){ ?>
                            <div><span style="font-weight: bold;">Seller:</span> <?= $output['data']['seller_name'];?></div>
                            <div><span style="font-weight: bold;">Address:</span> <?= $output['data']['seller_address'];?></div>
                            <?php }?>
                        </td>
                        <td style="padding: 1mm;" colspan="2">
                            <div><span style="font-weight: bold;">Invoice No. </span> <?= $output['data']['invoice_no'];?></div>
                        </td>
                    </tr>
                    <tr>
                        <td style="border: 2px solid black; padding: 1mm;">Product</td>
                        <td align="center" style="border: 2px solid black;">Price</td>
                        <td align="center" style="border: 2px solid black;">Total</td>
                    </tr>
                </tbody>
                <tbody>
                    <tr style="border: 2px solid black; height: 0.8in; max-height:0.8in">
                        <td style="border: 2px solid black; padding: 1mm"><?= $output['data']['product'];?></td>
                        <td align="center" style="border: 2px solid black; width: 15%;"><i class="fa fa-inr"></i> <?= $output['data']['total_amount'];?></td>
                        <td align="center" style="border: 2px solid black; width: 15%;"><i class="fa fa-inr"></i> <?= $output['data']['total_amount'];?></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr style="border: 2px solid black;">
                        <td style="padding: 1mm; border: 2px solid black;">Total</td>
                        <td align="center" style="border-right: 2px solid black;"><i class="fa fa-inr"></i> <?= $output['data']['total_amount'];?></td>
                        <td align="center" style="border-right: 2px solid black;"><i class="fa fa-inr"></i> <?= $output['data']['total_amount'];?></td>
                    </tr>
                </tfoot>
            </table>
            <table style="width: 100%; border: 2px solid black; border-top: none;  font-size: 3.5mm;">
                <tbody>
                    <tr>
                        <td style="padding: 1mm;">
                            <?php  if(!empty($output['data']['return_add'])){ echo 'Return Address : '.$output['data']['return_add']; }?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div> 
    </div>
      
      <?php }?>
          </div>
</div>
 