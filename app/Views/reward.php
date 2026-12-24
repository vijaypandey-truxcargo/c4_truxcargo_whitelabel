<style> 
    .won-wrapper {
    border-radius: 32px;
    border: 2px solid rgba(85, 105, 197, 0.00);
    background: linear-gradient(138deg, rgba(242, 189, 20, 0.55) -40.86%, rgba(255, 255, 255, 0.00) 100%);
    backdrop-filter: blur(21px);
    text-align: center;
    padding: 1.5rem;
    margin-bottom: 15px
}

.won-wrapper div {
    margin-bottom: 10px;
}

.prize-money {
    border-radius: 4px;
    background: linear-gradient(96deg, #7939CC 0.45%, #F2BD14 94.59%);
    box-shadow: 0px 4px 4px 0px rgba(255, 255, 255, 0.20);
    padding: 10px;
}

.scratch-wrapper img {
    margin-bottom: 15px
}
.canvas {
  position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
     border-radius: 26px;   
     background:url(<?= base_url('assets/images/sratchcard.png')?>);
         background-position: center;
    background-size: cover;
}
 .form{ padding:3% 15% 7%;}
 
.scratch1 {
    border-radius: 26px;
  background-color: #ffffff;
  font-family: "Poppins", sans-serif;
  height: fit-content;
  width: 100%;
  text-align: center;
  cursor: grabbing;
  align-items: center;
  justify-content: center;
  box-shadow: 0 1.2em 2.5em rgba(16, 2, 96, 0.15);
      position: relative;
    display: block;
} 
.scr{padding: 10% 15%;
    font-family: "Poppins", sans-serif;
    height: fit-content;
    width: 100%;
    text-align: center;}
</style>
<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $page_title;?></h3>
        </div>
        <div>
           <button class="btn btn-primary pull-right "> Reward's Amount : <i class="fa fa-inr"></i> <?= $total;?></button>  
        </div>
    </div>
    <div class="row">
        <?php foreach ($code as $code){?>
        <div class="col-lg-3 mb-3">
            <?php if($code->status){?>
            <div id="js-container" class="scratch1">
                <canvas class="canvas" id="js-canvas" onmouseup="getReward(<?= $code->id;?>)"></canvas>
                    <div class="scr">
                        <?php if($code->amount>0){?>   
                            <img src="<?= base_url('assets/images/won.jpg');?>" style="width:100%">
                            <h3 class="mb-1 mt-1"> <i class="fa fa-inr"></i> <?= $code->amount;?></h3>
                            <?= form_open('wallet/getReward',['class'=>'form'])?>
                                <input type="hidden" name="id" value="<?= $code->id;?>">
                                <input type="submit" value="Get Cashback" class="btn btn-dark">
                            <?= form_close();?>
                            <?php } else {?>
                                <img src="<?= base_url('assets/images/luck.png');?>" style="width:100%">
                                <h4 class="mt-4" style="color: red;line-height: 1.3rem;">SORRY<br>Better Luck Next Time...</h4> 
                            <?php } ?>   
                    </div>  
            </div>  
            <?php } else {?>
                <div class="won-wrapper">
                    <div>
                        <img src="<?= base_url('assets/images/won-reward.svg');?>" alt="" srcset="" class="w-75">
                    </div>
                    <div>
                        <small>You Won</small>
                    </div>
                    <div class="prize-money">
                        <h4><svg width="14" height="17" viewBox="0 0 14 17" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="0.25" y="0.75" width="13.5" height="15.5" rx="0.75" stroke="white" stroke-width="0" />
                                <path
                                    d="M10.7 4.92857C10.8657 4.92857 11 4.80864 11 4.66071V3.76786C11 3.61993 10.8657 3.5 10.7 3.5H3.3C3.13432 3.5 3 3.61993 3 3.76786V4.7667C3 4.91462 3.13432 5.03455 3.3 5.03455H5.432C6.1147 5.03455 6.63853 5.25683 6.95625 5.64286H3.3C3.13432 5.64286 3 5.76279 3 5.91071V6.80357C3 6.9515 3.13432 7.07143 3.3 7.07143H7.26893C7.1135 7.87692 6.4449 8.38018 5.4 8.38018H3.3C3.13432 8.38018 3 8.50011 3 8.64804V9.83134C3 9.90609 3.035 9.97746 3.09653 10.0282L7.22283 13.429C7.27824 13.4746 7.35089 13.5 7.4263 13.5H9.49035C9.76345 13.5 9.8945 13.2007 9.69383 13.0353L5.92178 9.92647C7.83425 9.87424 9.20038 8.73462 9.37973 7.07143H10.7C10.8657 7.07143 11 6.9515 11 6.80357V5.91071C11 5.76279 10.8657 5.64286 10.7 5.64286H9.23275C9.1456 5.38525 9.02575 5.14629 8.87645 4.92857H10.7Z"
                                    fill="white" />
                            </svg>
                            <b class="text-white"> <?= $code->amount;?></b>
                        </h4>
                    </div>
                    <h6><?= date('d M, Y',strtotime($code->date));?></h6>
                </div>
                <?php } ?>
        </div>
        <?php }?>
    </div>
</div>
    
<script>
    (function() {  
  'use strict';  
  var isDrawing, lastPoint;
  var container    = document.getElementById('js-container'),
      canvas       = document.getElementById('js-canvas'),
      canvasWidth  = canvas.width,
      canvasHeight = canvas.height,
      ctx          = canvas.getContext('2d'),
      image        = new Image(),
      brush        = new Image();
      
  // base64 Workaround because Same-Origin-Policy
  image.src = 'data:image/png;base64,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'
  image.onload = function() {
    ctx.drawImage(image, 0, 0);
    // Show the form when Image is loaded.
    document.querySelectorAll('.form')[0].style.visibility = 'visible';
  };
  brush.src = 'data:image/png;base64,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';
  
  canvas.addEventListener('mousedown', handleMouseDown, false);
  canvas.addEventListener('touchstart', handleMouseDown, false);
  canvas.addEventListener('mousemove', handleMouseMove, false);
  canvas.addEventListener('touchmove', handleMouseMove, false);
  canvas.addEventListener('mouseup', handleMouseUp, false);
  canvas.addEventListener('touchend', handleMouseUp, false);
  
  function distanceBetween(point1, point2) {
    return Math.sqrt(Math.pow(point2.x - point1.x, 2) + Math.pow(point2.y - point1.y, 2));
  }
  
  function angleBetween(point1, point2) {
    return Math.atan2( point2.x - point1.x, point2.y - point1.y );
  }
  
  // Only test every `stride` pixel. `stride`x faster,
  // but might lead to inaccuracy
  function getFilledInPixels(stride) {
    if (!stride || stride < 1) { stride = 1; }
    
    var pixels   = ctx.getImageData(0, 0, canvasWidth, canvasHeight),
        pdata    = pixels.data,
        l        = pdata.length,
        total    = (l / stride),
        count    = 0;
    
    // Iterate over all pixels
    for(var i = count = 0; i < l; i += stride) {
      if (parseInt(pdata[i]) === 0) {
        count++;
      }
    }    
    return Math.round((count / total) * 100);
  }
  
  function getMouse(e, canvas) {
    var offsetX = 0, offsetY = 0, mx, my;

    if (canvas.offsetParent !== undefined) {
      do {
        offsetX += canvas.offsetLeft;
        offsetY += canvas.offsetTop;
      } while ((canvas = canvas.offsetParent));
    }

    mx = (e.pageX || e.touches[0].clientX) - offsetX;
    my = (e.pageY || e.touches[0].clientY) - offsetY;

    return {x: mx, y: my};
  }
  
  function handlePercentage(filledInPixels) {
    filledInPixels = filledInPixels || 0;
    console.log(filledInPixels + '%');
    if (filledInPixels > 50) {
      canvas.parentNode.removeChild(canvas);
    }
  }
  
  function handleMouseDown(e) {
    isDrawing = true;
    lastPoint = getMouse(e, canvas);
  }

  function handleMouseMove(e) {
    if (!isDrawing) { return; }
    
    e.preventDefault();

    var currentPoint = getMouse(e, canvas),
        dist = distanceBetween(lastPoint, currentPoint),
        angle = angleBetween(lastPoint, currentPoint),
        x, y;
    
    for (var i = 0; i < dist; i++) {
      x = lastPoint.x + (Math.sin(angle) * i) - 25;
      y = lastPoint.y + (Math.cos(angle) * i) - 25;
      ctx.globalCompositeOperation = 'destination-out';
      ctx.drawImage(brush, x, y);
    }
    
    lastPoint = currentPoint;
    handlePercentage(getFilledInPixels(32));
  }

  function handleMouseUp(e) {
    isDrawing = false;
  }
  
})();

function getReward(id){
     $.ajax({ 
        url:"<?php echo base_url() ?>index.php/wallet/sorry",   
        method:"POST",  
        async: false,
        data:{[csrfName]: csrfHash,id:id },    
        success:function(data){  }  
    });    
}
</script>
  
  