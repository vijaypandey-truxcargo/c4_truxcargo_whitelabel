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
}
.print1{margin-bottom:30px;}

</style>
<div class=" d-flex align-content-center flex-wrap" >
    <div class="slabel "> 
        <div class="container" style="margin: 90px auto">  
            <div class="col-lg-12">
                <h4 style="text-align: center; color: #cc0000">The shipping label is not required. The <?= $order->panel?> Team will put the shipping label on the package.</h4>
            </div>            
        </div>
    </div>
</div>
 