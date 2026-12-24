<style> img{margin: auto; display: block}</style> 
<?php  $waybill = $order->tracking_id;
 $size = $order->quantity;
        $awb=substr($order->tracking_id,0,4);
        $no = str_replace($awb,'', $waybill)-$size;
        ?>
<style>
  @media print {
        body {
            margin: 0px auto;
            transform: scale(1);
        }
        .print {  margin: 0 auto;  margin-bottom: 30px; width:100%}
         
        .container{ height:<?= $size*380;?>px;}
        .table-container {
            page-break-inside: auto;
            page-break-after: always;
        }
        tr {
            page-break-inside: avoid;
            page-break-after: auto
        }
    } 
    .border-3-sides {
    border-right: 1px solid #000000;
    border-bottom: 1px solid #000000;
    border-left: 1px solid #000000;
}
.row-1-column-1 {
    border-right: 1px solid #000000;
}
.sborder {
   border: 1px solid #000000;
    width: 100%;
    margin: 0
}
.border-right {
    border-right: 1px solid #000 !important;
}
.stable p {
    font-size: 13px;
    color: #333333;
    line-height: 1.3;    margin: 0;
}
.slabel {
    min-height: 580px;
    width: 100%;
    margin: 0% auto;
}
.print{margin: 30px 28px;
    border: 1px solid #000;
    width: 43%;}
thead, tbody, tfoot, tr, td, th { white-space: inherit}
</style>
<div class=" d-flex align-content-center flex-wrap" >
    <div class="slabel "> 
        <div class="container">            
          <?php  
            for($i=1;$i<=$size;$i++){ $no++;?>
            <div  class="print <?= $page;?> slip">  
             <table class="stable sborder">
                        <tr>
                            <td width="100%" class="p-0 border-0">
                                <table width="100%" class="border-bottom">
                                    <tbody>
                                        <tr>
                                            <td width="70%">
                                                <p><strong>DELIVERY ADDRESS</strong></p>
                                                <p>    
                                                  <?= $order->name;?>, <br>  <?= $order->address;?>, <?= $order->city;?>, <?= $order->state;?><br>  PIN: <?= $order->pin;?>,<br>   Phone: <?= $order->phone;?>   </p>
                                            </td>
                                            <td align="right" class="row-1-column-2 mp" width="30%">
                                                <p>Global TID : <?= $order->waybill;?></p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                
                                <table cellpadding="5" cellspacing="0" class="border-bottom" width="100%" style="background: #dbdbdb">
                                    <tbody>
                                        <tr>
                                            <td width="70%">
                                                 <p>Courier Name : EKART_MPS</p>
                                                 <p>ABW No : <?= $abs=$awb.sprintf("%010d", $no);?></p>
                                            </td>
                                            <td width="30%" style="text-align: right">
                                                <strong>Box: <?php  echo $i.' / '.$size;?> </strong> 
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                
                                <table cellpadding="5" cellspacing="0" class="border-bottom" width="100%">
                                    <tbody>
                                        <tr class="border-bottom">                                          
                                            <td align="center" width="100%">
                                                <div style="padding: 0px; overflow: auto; width:300px;">
                                                   <?php echo '<img class="" alt="'.$abs.'" src="'.base_url('barcode.php').'?text='.$abs.'"/>'; ?></div>
                                            </td>
                                        </tr>    
                                        <tr class="border-bottom">                                          
                                                <td align="left" width="100%"><p>GSTIN:<?= $order->seller_tin;?></p></td>
                                        </tr>
                                            <tr style="background: #dbdbdb">                                          
                                                <td align="left" width="100%">
                                                     <strong> <?= $order->payment_mode;?> <?php if($order->payment_mode=='COD'){  echo ' | COD Amount : INR. '.$order->cod_amount;} ?></strong>  
                                                </td>
                                            </tr>                                        
                                    </tbody>
                                </table>
                                 <table cellpadding="5" cellspacing="0" border="1" class="border-bottom" width="100%">
                                     <tr>                     
                                         <th>Product</th>
                                         <th>Qty</th>
                                         <th>Total</th>
                                     </tr>
                                     <tr>
                                         <td><?= $order->products_desc;?><br>HSN : <?= $order->hsn_code;?></td>
                                         <td>1</td>
                                         <td><i class="fa fa-inr"></i><?= $order->total_amount;?></td>
                                     </tr>
                                     <tr>
                                         <td><strong>Total</strong></td>
                                         <td><strong> 1</strong></td>
                                         <td><strong><i class="fa fa-inr"></i> <?= $order->total_amount;?></strong></td>
                                     </tr>
                                 </table>
                                <table cellpadding="5" cellspacing="0" class="border-bottom" width="100%">
                                    <tbody>
                                         
                                        <tr class="border-bottom">                                          
                                                <td align="left" width="100%">
                                                    <p>Invoice No : <?= $order->seller_inv;?></p>
                                                    <p>Order ID : <?= $order->order_id;?></p>
                                                </td>
                                        </tr>
                                                                                  
                                    </tbody>
                                </table>
                                 <table width="100%">
                                    <tbody>
                                        <tr>
                                            <td width="100%">
                                                <p><strong>Return Address</strong></p>
                                                <p>    
                                                  <?= $pickup->name;?>, <br>  <?= $pickup->address;?>, <?= $pickup->city;?>, <?= $pickup->state;?> - <?= $pickup->pincode;?>,<br>   Phone: <?= $pickup->phone;?>   </p>
                                            </td>
                                            
                                        </tr>
                                    </tbody>
                                </table>                               
                            </td>                             
                        </tr>
                </table>
            </div>
            <div class="page-break"></div>
              <?php  } ?>              
        </div>
    </div>
</div>
 