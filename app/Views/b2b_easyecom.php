<style> img{margin: auto; display: block}</style>
<?php if($size=='md'){ $wd= 4; $ht =2.5; }
      else if($size=='sm'){ $wd= 4; $ht =2; }
?>  
<style>
  @media print {
        body {
            margin: 0px auto;
            transform: scale(1);
        }      
        .print { margin: 0; margin-bottom: 30px;}
        <?php if($size!='a4'){?>          
        @page {
            margin: 5px 10px;
            size: <?= $wd;?>in <?= $ht;?>in portrait;
        }
        <?php } else {?>
         .container{ height:<?= $qty*380;?>px;}
        <?php }?>
    }
.slabel {
    min-height: 580px;
    width: 100%;
    margin: 0% auto;
}
.print{margin-bottom:30px;}
#loading{display:none;}

</style>   
  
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
        pdf.save("<?= $lrnum;?>.pdf");
         $(".shipping-label").hide();
       
     });
}
</script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>     
<div class=" d-flex align-content-center flex-wrap" >
    
    <div class="slabel"> 
        <div class="container" style="display:block">
            <?php if($this->router->fetch_class()!='order'){?>
             <script> window.onload = function() {  CreatePDFfromHTML(); window.close();}  </script> 
 <?php }?>
            <div class="shipping-label" style=" margin-top:12px;position:absolute">
              <?php 
              if(array_key_exists('message',$output)){ echo '<h3 style="color:red">Delhivery Server is down try again!</h3>';}
              else{   
             if($size=='sm'){$break=1; } 
               else if($size=='md'){$break=1;} 
               else {if($this->session->userdata('login_id')=='1081'){$break=1; $size="wd-50";} else{$break=4; }}
               $i= 0;foreach ($output as $output):
                  
                      $data = file_get_contents($output); 
                      if(!empty($data)){ $i++; ?>
                      <div  class="print <?= $size;?>"> <img src="<?= $data;?>" style="width:auto">  </div>
             <?php if($i%$break==0){echo '<div class="page-break"></div>';}}  endforeach; }?>
            </div></div>
     </div>
</div>
 