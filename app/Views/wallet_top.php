<style>
.modal-body .money_enter input::placeholder {
    color: rgba(121, 57, 204, 0.20);
    font-size: 90px;
    font-style: normal;
    font-weight: 500;
}
.modal-body .money_enter {
    width: 60%;
    margin: auto 0;
}
.modal-body .money_enter input {
    color: rgba(121, 57, 204);
    font-size: 60px;
    font-style: normal;
    font-weight: 500;
    border: none;
    padding: 0;
    font-family: fangsong; 
    
    overflow: hidden
}
.apply-coupon {
    padding: 10px;
    display: flex;
    border-radius: 8px;
    background: #FFF;
    gap: 10px;
    box-shadow: rgba(0, 0, 0, 0.16) 0px 1px 4px;
        margin: 0 auto 27px;
}
</style>
<div class="row mt-5">   
<div class="col-lg-12 col-xl-12"><div class="col"> <h3 class="mb-4"> <?= $page_title;?> </h3> </div></div>
   <div class="col-lg-7 col-xl-7">
        
        <div class="wallet_wrapper"> 
            <div class="row">
                <div class="col-md-6 col-6 border-end border-end-purple" style="display:none;">
                    <div class="line_before">
                       <div class="img">
                            <img src="<?= base_url('assets/images/wallet/paytm.png');?>" style="width:42%; margin-top:10px">
                            <img src="<?= base_url('assets/images/recom3.png');?>" class="mt-2" style="width:57%;">
                        </div>  
                        <button class="btn btn-success btn-green-gradient rounded-pill lh-lg w-100" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#paytm">Recharge Wallet </button>
                    </div>
                </div>
                <div class="col-md-12 col-12">
                    <div>
                        <div class="img">
                            <img src="<?= base_url('assets/images/wallet/razarpay.png');?>" class="mt-5" style=" height: 35px;  object-fit: contain">
                        </div> 
                        <button class="btn btn-success btn-green-gradient rounded-pill lh-lg  w-100" type="button"  class="btn btn-primary" data-bs-toggle="modal"  data-bs-target="#razorpay">Recharge Wallet </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="healthy_wallet">
            <div class="glass">
                <div class="mt-5">
                    <h3 class="text-white">Amount</h3>
                    <h1><span><i class="fa-solid fa-indian-rupee-sign"></i> </span> <?= $bal= round($wallet,2);?></h1>
                </div>
                <div class="border-end"></div>
                <?php if($bal<0){$color="red"; $text='Negative';}else{$color='#00DD64';$text='Healthy';}?>
                <div class="healthy_circle" style="border-color:<?= $color;?>"> Wallet is <?= $text;?></div>
            </div>
        </div>
        <div class="rewards_wrapper mt-3">
            <a href="<?= base_url('wallet/reward')?>" class="w-100">
                <div class="rewards_bg flex-wrap flex-lg-nowrap">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="45" height="44" viewBox="0 0 65 64"
                                    fill="none">
                                    <path
                                        d="M30.7531 14.5414C28.9186 12.5518 25.7201 8.6395 24.6699 4.5625L23.0221 7.034C22.8473 7.29625 22.5043 7.38713 22.2226 7.24638L18.7344 5.50238C19.1942 6.42825 19.9306 7.68175 21.0289 8.96438C23.5374 11.894 26.8022 13.765 30.7531 14.5414Z"
                                        fill="#F5CF49" />
                                    <path
                                        d="M7.5 18.2917V23.8334C7.5 25.0625 8.5 26.0625 9.72925 26.0625H26.875V16.0625H9.72925C8.5 16.0626 7.5 17.0626 7.5 18.2917Z"
                                        fill="#EE4236" />
                                    <path d="M28.125 27.3125H36.875V59.8125H28.125V27.3125Z" fill="#EE4236" />
                                    <path d="M12.5 27.3125H26.875V30.4375H12.5V27.3125Z" fill="#FEBD02" />
                                    <path
                                        d="M7.8125 11.6875C9.36325 11.6875 10.625 10.4259 10.625 8.875C10.625 7.32413 9.36325 6.0625 7.8125 6.0625C6.26175 6.0625 5 7.32413 5 8.875C5 10.4259 6.26175 11.6875 7.8125 11.6875Z"
                                        fill="#F153FF" />
                                    <path d="M28.125 16.0625H36.875V26.0625H28.125V16.0625Z" fill="#FEBD02" />
                                    <path
                                        d="M12.5 46.6875H17.0417C19.0176 46.6875 20.625 48.295 20.625 50.2709V57.4791C20.625 58.3699 20.2976 59.185 19.7577 59.8125H26.875V31.6875H12.5V46.6875Z"
                                        fill="#EE4236" />
                                    <path
                                        d="M17.0417 47.9375H6.70825C5.42175 47.9375 4.375 48.9842 4.375 50.2709V51.0625H16.25C16.5953 51.0625 16.875 51.3422 16.875 51.6875C16.875 52.0328 16.5953 52.3125 16.25 52.3125H4.375V57.4791C4.375 58.7658 5.42175 59.8125 6.70825 59.8125H17.0417C18.3282 59.8125 19.375 58.7658 19.375 57.4791V50.2709C19.375 48.9842 18.3282 47.9375 17.0417 47.9375Z"
                                        fill="#F9C430" />
                                    <path
                                        d="M58.5834 38.5625H52.6666C51.5409 38.5625 50.625 39.4784 50.625 40.6041V42.3125H60.625V40.6041C60.625 39.4784 59.7091 38.5625 58.5834 38.5625Z"
                                        fill="#FF5800" />
                                    <path
                                        d="M57.5 9.1875C58.8785 9.1875 60 8.066 60 6.6875C60 5.309 58.8785 4.1875 57.5 4.1875C56.1215 4.1875 55 5.309 55 6.6875C55 8.066 56.1215 9.1875 57.5 9.1875Z"
                                        fill="#F153FF" />
                                    <path
                                        d="M50.625 52.6787L55.8081 47.4956C56.052 47.2515 56.448 47.2515 56.6919 47.4956C56.936 47.7396 56.936 48.1354 56.6919 48.3794L50.625 54.4463V57.7709C50.625 58.8966 51.5409 59.8125 52.6666 59.8125H58.5834C59.7091 59.8125 60.625 58.8966 60.625 57.7709V49.4463L55.4419 54.6294C55.198 54.8735 54.802 54.8735 54.5581 54.6294C54.314 54.3854 54.314 53.9896 54.5581 53.7456L60.625 47.6787V43.5625H50.625V52.6787Z"
                                        fill="#F5CF49" />
                                    <path d="M38.125 27.3125H52.5V30.4375H38.125V27.3125Z" fill="#FEBD02" />
                                    <path
                                        d="M55.2709 26.0624C56.5 26.0624 57.5 25.0624 57.5 23.8333V18.2916C57.5 17.0625 56.5 16.0625 55.2709 16.0625H38.125V26.0625H53.125H55.2709V26.0624Z"
                                        fill="#EE4236" />
                                    <path
                                        d="M52.5 37.3167V31.6875H38.125V59.8125H50.0875C49.642 59.251 49.375 58.5417 49.375 57.7709V40.6041C49.375 38.845 50.7621 37.4037 52.5 37.3167Z"
                                        fill="#EE4236" />
                                    <path
                                        d="M44.0103 8.92225C45.0937 7.64875 45.8188 6.41412 46.2723 5.50025L42.7816 7.24563C42.4996 7.38637 42.1568 7.2955 41.9821 7.03325L40.3973 4.65625C39.5002 8.98513 36.4042 12.5968 34.4766 14.495C38.3454 13.6886 41.5458 11.8195 44.0103 8.92225Z"
                                        fill="#F5CF49" />
                                    <path
                                        d="M51.5625 11.0625C52.0803 11.0625 52.5 10.6428 52.5 10.125C52.5 9.60723 52.0803 9.1875 51.5625 9.1875C51.0447 9.1875 50.625 9.60723 50.625 10.125C50.625 10.6428 51.0447 11.0625 51.5625 11.0625Z"
                                        fill="#FF00A8" />
                                    <path
                                        d="M59.0625 32.3125C59.5803 32.3125 60 31.8928 60 31.375C60 30.8572 59.5803 30.4375 59.0625 30.4375C58.5447 30.4375 58.125 30.8572 58.125 31.375C58.125 31.8928 58.5447 32.3125 59.0625 32.3125Z"
                                        fill="#FF00A8" />
                                    <path
                                        d="M14.6875 8.5625C15.2053 8.5625 15.625 8.14277 15.625 7.625C15.625 7.10723 15.2053 6.6875 14.6875 6.6875C14.1697 6.6875 13.75 7.10723 13.75 7.625C13.75 8.14277 14.1697 8.5625 14.6875 8.5625Z"
                                        fill="#FF00A8" />
                                    <path
                                        d="M5.3125 31.0625C5.83027 31.0625 6.25 30.6428 6.25 30.125C6.25 29.6072 5.83027 29.1875 5.3125 29.1875C4.79473 29.1875 4.375 29.6072 4.375 30.125C4.375 30.6428 4.79473 31.0625 5.3125 31.0625Z"
                                        fill="#FF00A8" />
                                    <path
                                        d="M8.4375 42.3125C8.95527 42.3125 9.375 41.8928 9.375 41.375C9.375 40.8572 8.95527 40.4375 8.4375 40.4375C7.91973 40.4375 7.5 40.8572 7.5 41.375C7.5 41.8928 7.91973 42.3125 8.4375 42.3125Z"
                                        fill="#EE4236" />
                                </svg>
                            </div>
                            <div class="border-end"></div>
                            <div>
                                <h5>Rewards</h5>

                            </div>
                        </div>
            </a>
            <a href="<?= base_url('resource/refer')?>" class="w-100">
                <div class="rewards_bg">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="45" height="44" viewBox="0 0 65 64"
                                    fill="none">
                                    <path
                                        d="M23.2002 50.7381L15.9656 57.9728C15.7846 58.1616 15.6848 58.4139 15.6876 58.6754C15.6903 58.937 15.7955 59.187 15.9804 59.372C16.1654 59.557 16.4155 59.6621 16.677 59.6649C16.9386 59.6677 17.1908 59.5679 17.3797 59.3869L24.6144 52.1523C24.7958 51.9635 24.896 51.7111 24.8934 51.4493C24.8909 51.1875 24.7857 50.9371 24.6006 50.7519C24.4154 50.5668 24.1651 50.4616 23.9032 50.459C23.6414 50.4564 23.389 50.5566 23.2002 50.7381Z"
                                        fill="#F9C430" />
                                    <path
                                        d="M12.3487 39.8865L5.11394 47.1212C4.93298 47.3101 4.8332 47.5623 4.83599 47.8238C4.83879 48.0854 4.94393 48.3354 5.12889 48.5204C5.31384 48.7053 5.56389 48.8104 5.82544 48.8132C6.08698 48.816 6.33921 48.7162 6.52806 48.5353L13.7627 41.3006C13.9442 41.1119 14.0444 40.8595 14.0418 40.5977C14.0392 40.3359 13.9341 40.0855 13.7489 39.9004C13.5638 39.7152 13.3135 39.6101 13.0516 39.6075C12.7898 39.6049 12.5375 39.705 12.3487 39.8865Z"
                                        fill="#F9C430" />
                                    <path
                                        d="M19.1848 46.7263C19.3662 46.5376 19.4663 46.2852 19.4637 46.0234C19.4611 45.7616 19.356 45.5113 19.1709 45.3262C18.9858 45.141 18.7354 45.0359 18.4737 45.0333C18.2119 45.0306 17.9595 45.1308 17.7707 45.3121L6.91856 56.1642C6.73763 56.3531 6.63787 56.6054 6.64068 56.8669C6.64349 57.1284 6.74864 57.3785 6.9336 57.5634C7.11855 57.7483 7.36859 57.8535 7.63013 57.8563C7.89167 57.859 8.1439 57.7593 8.33275 57.5783L19.1848 46.7263Z"
                                        fill="#F9C430" />
                                    <path
                                        d="M42.4736 8.51953C39.7541 8.52171 37.0987 9.34516 34.8551 10.882C32.6115 12.4189 30.8844 14.5976 29.8999 17.1326C28.9155 19.6677 28.7196 22.441 29.338 25.0892C29.9564 27.7375 31.3601 30.1372 33.3654 31.9742C35.3707 33.8111 37.8841 34.9996 40.5763 35.384C43.2685 35.7684 46.014 35.3307 48.4532 34.1283C50.8925 32.9259 52.9117 31.0149 54.2465 28.6455C55.5812 26.2761 56.1693 23.5588 55.9336 20.8495C55.6304 17.4865 54.0822 14.3578 51.5922 12.077C49.1023 9.79606 45.8503 8.52736 42.4736 8.51953ZM45.6636 17.9095H47.0536C47.3153 17.9148 47.5646 18.0224 47.7479 18.2094C47.9311 18.3964 48.0338 18.6478 48.0338 18.9096C48.0337 19.1714 47.9311 19.4227 47.7478 19.6097C47.5645 19.7967 47.3153 19.9043 47.0535 19.9095H45.7436C45.6365 21.8059 44.4485 24.1512 42.5036 24.1395H41.9736L44.7236 28.8495C44.8575 29.0789 44.8948 29.3522 44.8273 29.6091C44.7598 29.866 44.593 30.0856 44.3636 30.2195C44.1341 30.3535 43.8609 30.3908 43.604 30.3233C43.3471 30.2558 43.1275 30.0889 42.9936 29.8595C42.9429 29.7723 39.4129 23.7313 39.3636 23.6495C39.277 23.4972 39.2314 23.3249 39.2315 23.1496C39.2315 22.9743 39.2772 22.8021 39.3639 22.6498C39.4506 22.4975 39.5755 22.3704 39.7262 22.2809C39.877 22.1914 40.0484 22.1427 40.2236 22.1395H42.5036C43.2687 21.9777 43.6339 20.7365 43.7436 19.9095H37.9536C37.6911 19.9055 37.4407 19.7983 37.2565 19.6112C37.0723 19.4241 36.969 19.1721 36.969 18.9095C36.969 18.6469 37.0723 18.3949 37.2565 18.2078C37.4407 18.0207 37.6911 17.9136 37.9537 17.9095H43.6036C43.3536 16.9395 42.8636 16.3495 42.5036 16.3495H37.9536C37.6884 16.3495 37.434 16.2442 37.2465 16.0566C37.0589 15.8691 36.9536 15.6147 36.9536 15.3495C36.9536 15.0843 37.0589 14.83 37.2465 14.6424C37.434 14.4549 37.6884 14.3495 37.9536 14.3495H47.0536C47.3188 14.3495 47.5731 14.4549 47.7607 14.6424C47.9482 14.83 48.0536 15.0843 48.0536 15.3495C48.0536 15.6147 47.9482 15.8691 47.7607 16.0566C47.5731 16.2442 47.3188 16.3495 47.0536 16.3495H45.1736C45.4066 16.845 45.5714 17.3698 45.6636 17.9095Z"
                                        fill="#F9C430" />
                                    <path
                                        d="M53.7881 4.40347L47.0078 7.20358C49.4367 7.94312 51.6465 9.26845 53.4427 11.0629C55.2389 12.8574 56.5664 15.0659 57.3083 17.4941L60.0985 10.7138C61.8453 6.91318 57.5877 2.65787 53.7881 4.40347Z"
                                        fill="#EE4236" />
                                    <path
                                        d="M28.8473 14.6641L7.47641 23.4745C6.67149 23.8139 5.97305 24.3642 5.45474 25.0673C4.93643 25.7705 4.61744 26.6005 4.53141 27.4698C4.44539 28.3391 4.59551 29.2155 4.96594 30.0067C5.33638 30.7978 5.91341 31.4743 6.6362 31.9649L21.7069 42.0154C22.0145 42.223 22.2794 42.4878 22.487 42.7954L32.5374 57.8659C33.0277 58.5891 33.7041 59.1666 34.4953 59.5374C35.2864 59.9082 36.163 60.0585 37.0325 59.9725C37.9021 59.8865 38.7322 59.5673 39.4354 59.0488C40.1386 58.5302 40.6888 57.8314 41.0279 57.0261L49.8283 35.6551C36.3778 42.9121 21.5894 28.1377 28.8473 14.6641Z"
                                        fill="#EE4236" />
                                </svg>
                            </div>
                            <div class="border-end"></div>
                            <div>
                                <h5>Refer & Earn</h5>

                            </div>
                        </div>
            </a>
        </div>
    </div>
</div>
 <div class="card-header d-flex justify-content-between mt-5">
     <div class="header-title">
         <h3 class="card-title">Wallet  Details</h3>
     </div>
     <div class="justify-content-end d-flex"> 
            <?= form_open('wallet/report',['target'=>'_blank'])?>
                <input type="hidden" name="condition" value="<?= $condition;?>">
                <button class="btn btn-primary rounded-pill" type="submit"><i class="fa fa-download"></i> Report</button>
            <?= form_close();?>
        </div>
 </div>
<div class="row mt-5">
    <div class="col-lg-12">
            <?php $error=$this->session->flashdata('error');  $error_class=$this->session->flashdata('error_class');    if($error):?>
                <div class="alert alert-dismissible <?= $error_class;?>"><strong><?= $error;?></strong> </div>
            <?php endif;?>    
    </div>
    <div class="col-md-12">
        <section class="recharge_detail">
            <div class="card" style="border: none; background: none;margin-bottom: 0" >
                <div class="gradient-wallet-recharge">
                    <div class="justify-content-between">
                      <?= form_open('wallet/index/'.$this->uri->segment(3),['class'=>'row','id'=>"fsearch"]);?>
                        <div class="col-lg-3">  
                            <p class="form-group">
                                <input type="text" name="search" value="<?= $this->session->userdata('search');?>" placeholder="Search By Particulars" class="form-control ">                   
                            </p> 
                        </div>
                        <div class="col-lg-3">  
                          <p class="form-group">
                         <select class="form-control form-select" name="type" id="type">
                          <option value="All" <?php if($this->session->userdata('type')=='All'){echo 'selected="selected"';}?>>All Types</option>
                          <option value="deduction" <?php if($this->session->userdata('type')=='index'){echo 'selected="selected"';}?>>Deduction</option>
                          <option value="recharge" <?php if($this->session->userdata('type')=='credit'){echo 'selected="selected"';}?>>Recharge</option>
                          <option value="refund" <?php if($this->session->userdata('type')=='refund'){echo 'selected="selected"';}?>>Refund</option>                          
                          <option value="reconciliation" <?php if($this->session->userdata('type')=='weight_wallet'){echo 'selected="selected"';}?>>Weight Reconciliation</option>
                          <option value="cod" <?php if($this->session->userdata('type')=='cod'){echo 'selected="selected"';}?>>COD Remittance</option>
                          <option value="cashback" <?php if($this->session->userdata('type')=='cashback'){echo 'selected="selected"';}?>>Cashback</option>
                         </select>                      
                         </p>
                        </div> 
                        <div class="col-lg-3">
                         <p class="form-group">  
                            <select class="form-control choose" name="date" id="date" onchange="dateSearch()">
                              <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All Dates</option>
                              <option value="Today" <?php if($this->session->userdata('date')=='Today'){echo 'selected="selected"';}?>>Today</option>
                              <option value="Yesterday" <?php if($this->session->userdata('date')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                              <option value="7 Days" <?php if($this->session->userdata('date')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                              <option value="30 Days" <?php if($this->session->userdata('date')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                              <option value="This Month" <?php if($this->session->userdata('date')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                              <option value="Last Month" <?php if($this->session->userdata('date')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                              <option value="Custom Range" <?php if($this->session->userdata('date')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                            </select>                     
                           </p>
                        </div> 
                        <div class="col-lg-3" id="show" style="display:<?php if($this->session->userdata('date1')){echo 'block';} else {echo 'none';}?>">
                            <p class="form-group">
                              <input type="date" name="date1" class="form-control" value="<?= $this->session->userdata('date1');?>">        
                            </p>
                        </div> 
                        <div class="col-lg-3" id="show1" style="display:<?php if($this->session->userdata('date2')){echo 'block';} else {echo 'none';}?>">
                            <p class="form-group">
                               <input type="date" name="date2" class="form-control" value="<?= $this->session->userdata('date2');?>">        
                            </p>
                        </div> 
                        <div class="col-lg-3" id="apply">
                            <p class="form-group">
                                <input type="submit" name="submit" value="Apply" class="btn btn-primary" style="margin-right: 12px">       
                                <input type="submit" name="clear" value="Clear" class="btn btn-light">       
                           </p>  
                        </div>
                      <?= form_close();?>
                    </div>
                    <hr style="border: 1px dashed #fff" ;>
                    <ul class="nav nav-pills mb-3 nav-fill" id="pills-tab-1" role="tablist">
                         <a class="nav-item nav-link <?php if($mode=='deduction'){ echo 'active';}?>" id="custom-nav-Deduction" href="<?= base_url('wallet/index/deduction');?>" role="tab" aria-controls="Deduction" aria-selected="true">Deduction <br><span class="countt"><?php if($mode=='deduction'){?><i class="fa fa-inr"></i> <?= round($total,2);?><?php }?> </span></a>
			    <a class="nav-item nav-link <?php if($mode=='recharge'){ echo 'active';}?>" id="custom-nav-Recharge" href="<?= base_url('wallet/index/recharge');?>" role="tab" aria-controls="Recharge" aria-selected="false">Recharge<br><span class="countt"> <?php if($mode=='recharge'){?><i class="fa fa-inr"></i> <?= round($total,2);?><?php }?> </span></a>
                            <a class="nav-item nav-link <?php if($mode=='refund'){ echo 'active';}?>" id="custom-nav-Refund" href="<?= base_url('wallet/index/refund');?>" role="tab" aria-controls="Refund" aria-selected="false">Refund <br><span class="countt"> <?php if($mode=='refund'){?><i class="fa fa-inr"></i> <?= round($total,2);?><?php }?> </span></a>
                            <a class="nav-item nav-link <?php if($mode=='reconciliation'){ echo 'active';}?>" id="custom-nav-weight" href="<?= base_url('wallet/index/reconciliation');?>" role="tab" aria-controls="Refund" aria-selected="false">Weight Reconciliation  <br><span class="countt"> <?php if($mode=='reconciliation'){?><i class="fa fa-inr"></i> <?= round($total,2);?><?php }?> </span></a>
                            <a class="nav-item nav-link <?php if($mode=='cod'){ echo 'active';}?>" id="custom-nav-weight" href="<?= base_url('wallet/index/cod');?>" role="tab" aria-controls="COD" aria-selected="false">COD Remittance <br><span class="countt"> <?php if($mode=='cod'){?><i class="fa fa-inr"></i> <?= str_replace('-','',round($total,2));?><?php }?> </span></a>
	                    <a class="nav-item nav-link <?php if($mode=='cashback'){ echo 'active';}?>" id="custom-nav-Refund" href="<?= base_url('wallet/index/cashback');?>" role="tab" aria-controls="Refund" aria-selected="false">Cashback <br><span class="countt"> <?php if($mode=='cashback'){?><i class="fa fa-inr"></i> <?= round($total,2);?><?php }?> </span></a>
                            <a class="nav-item nav-link <?php if($mode=='passbook'){ echo 'active';}?>" id="custom-nav-Refund" href="<?= base_url('wallet/index/passbook');?>" role="tab" aria-controls="Passbook" aria-selected="false">Passbook <br><span class="countt"> <?php if($mode=='passbook'){?><i class="fa fa-inr"></i> <?= round($total,2);?><?php }?> </span></a>
                    </ul>
                </div>
            </div>
        </section>
    </div>
</div>  

<script>
  $("#type").change(function() {
     var action = $(this).val() == "All" ? "index" : $(this).val();
     $("#fsearch").attr("action", "<?= base_url();?>/wallet/index/" + action);
  });
</script>