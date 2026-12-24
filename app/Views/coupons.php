<style>
.coupon-wrapper {
    box-shadow: rgba(0, 0, 0, 0.05) 0px 6px 24px 0px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px;
    padding: 20px;
    border-radius: 10px;
}

.coupon_code {
    border: 1px dashed grey;
    padding: 10px;
}
.btt{
    background: linear-gradient(90deg, #7939CC 0%, #008 100%);  height:max-content; border-color: #7016d0;
}
</style>
<div class="content-inner hlo container-fluid" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3>All Coupons Code</h3>
        </div>
    </div>
        <div class="row my-5">
            <span class="pl-4 green-title" id="myTooltip"></span> 
            <div class="col-lg-4">
                <div class="coupon-wrapper">
                    <h6 class="mb-2"><b>Save FLAT ₹100</b></h6>
                    <h6 style="font-weight: 400">Upon the amount of your first order</h6>

                    <div class="d-flex justify-content-between mt-5">
                        <p class="coupon_code">WELCOMETRX</p>
                        <button class="btn btn-success btt" onclick="myCopy('WELCOMETRX')">Copy</button>
                    </div>
                </div>
            </div>
        </div>
</div>
<script>
  function myCopy(code) {
     var copyText = code;
    
     navigator.clipboard.writeText(copyText);
     var tooltip = document.getElementById("myTooltip");
     tooltip.innerHTML = "Copied";
  } 
</script>