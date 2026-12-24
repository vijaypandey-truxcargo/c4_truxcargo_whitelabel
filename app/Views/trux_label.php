<style> img{margin: auto; display: block}
    @media print {
	img {display: block;page-break-inside: auto;}
    }
</style>
<div class="mt-4 d-flex align-content-center flex-wrap" >
    <div class="slabel "> 
        <div class="container">
              <?php
              if(array_key_exists('message',$output)){ echo '<h3 class="red">Delhivery Server is down try again!</h3>';}
              else{   $break=1;
                $i= 0;foreach ($output as $output):
                 $data = file_get_contents($output); $i++;
                 if(!empty($data)){?>
               <div style="width:100%;margin:auto"class="print1">                
                <img src="<?= $data;?>" style="width:100%;margin:auto">  
             </div>
             <div class="page-break"></div>
             <?php }   endforeach; }?>
            </div>
     </div>
</div>