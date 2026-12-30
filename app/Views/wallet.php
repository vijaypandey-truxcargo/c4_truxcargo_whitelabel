<div class="content-inner container-fluid pb-0" id="page_layout">       
        <?php include 'wallet_top.php';?>
        <div class="card">               
            <div class="card-body">                     
                <div class="custom-tab">                    
                    <div class="tab-content pt-2" id="nav-tabContent">
                         <div class="table-responsive border rounded">
                             <table class="table m-0">
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th> Particulars</th>
                                    <th> Transaction Id</th>
                                    <th> Amount</th>  
                                </tr>
                            </thead>
                            <tbody id="result">
                            <?php foreach ($code as $key): ?>
                                <tr class="active">         
                                    <td width="20%"><i class="fa fa-calendar"></i> &nbsp; <?= date('d M, Y h:i',strtotime($key->date)); ?></td>
                                    <td><?= $key->reason; ?> </td>
                                    <td width="20%"><?php if(!empty($key->transaction)){ echo $key->transaction ;}?></td> 
                                    <td width="15%"> <?php if($key->amount<0){ $cl='red';}else {$cl='green';}?> <span style="color:<?= $cl;?>"><?=  number_format(str_replace('-', '',$key->amount),2); ?></span></td> 
                                </tr>
                           <?php endforeach;?>
                           </tbody>
                          </table>
                        
                        </div>   	
                          <p class="pagination" id="pagination"><?php echo $links; ?></p>
                    </div>
                </div>
            </div>
        </div> 
</div> 


<!-- Modal Paytm-->
<div class="modal fade" id="paytm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
             <?= form_open('wallet/pgRedirect') ?><?= csrf_field() ?>
            <div class="modal-body text-center">
                <h3 style="color:#7016d0">Add Money to Wallet</h3>
                <hr>                
                    <input type="hidden" id="ORDER_ID" name="ORDER_ID" value="<?=  "ORDS".rand(10000,99999999)?>">
                    <input type="hidden" id="CUST_ID" name="CUST_ID"  value="<?= session()->get('login_id');?>">
                    <input type="hidden" id="INDUSTRY_TYPE_ID" name="INDUSTRY_TYPE_ID" value="Retail">
                    <input type="hidden" id="CHANNEL_ID" name="CHANNEL_ID" value="WEB">
                      
                <div class="d-flex justify-content-end gap-2">
                    <div style="margin: auto 0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="33" height="32" viewBox="0 0 33 32" fill="none">
                            <g opacity="0.7">
                                <path
                                    d="M27.0333 6C27.4751 6 27.8333 5.66419 27.8333 5.25V2.75C27.8333 2.33581 27.4751 2 27.0333 2H7.3C6.8582 2 6.5 2.33581 6.5 2.75V5.54675C6.5 5.96094 6.8582 6.29675 7.3 6.29675H12.9853C14.8059 6.29675 16.2027 6.91913 17.05 8H7.3C6.8582 8 6.5 8.33581 6.5 8.75V11.25C6.5 11.6642 6.8582 12 7.3 12H17.8838C17.4693 14.2554 15.6864 15.6645 12.9 15.6645H7.3C6.8582 15.6645 6.5 16.0003 6.5 16.4145V19.7278C6.5 19.9371 6.59333 20.1369 6.7574 20.2789L17.7609 29.8011C17.9086 29.929 18.1024 30 18.3035 30H23.8076C24.5359 30 24.8853 29.162 24.3502 28.6989L14.2914 19.9941C19.3913 19.8479 23.0343 16.6569 23.5126 12H27.0333C27.4751 12 27.8333 11.6642 27.8333 11.25V8.75C27.8333 8.33581 27.4751 8 27.0333 8H23.1207C22.8883 7.27869 22.5687 6.60962 22.1705 6H27.0333Z"
                                    fill="#7939CC" />
                            </g>
                        </svg>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="6" height="100" viewBox="0 0 6 130" fill="none">
                        <rect x="0.5" y="0.5" width="5" height="129" rx="2.5" fill="#7939CC" fill-opacity="0.4" />
                    </svg>
                    <div class="money_enter">
                        <input type="number" placeholder="100" min="100" autocomplete="off" id="amt" name="TXN_AMOUNT" class="form-control" required>
                         <span class="red" id="error"></span>
                    </div>
                </div>
                <div class="my-5">
                    <button type="button" class="btn btn-outline-light rounded-pill" onclick="saveamt(1000)" style="border-color: #7939CC ; color:#000"><b>+
                        </b><span>₹</span> 1000</button>
                    <button type="button" class="btn btn-outline-light rounded-pill" onclick="saveamt(3000)" style="border-color: #7939CC ; color:#000"><b>+
                        </b><span>₹</span> 3000</button>
                    <button type="button" class="btn btn-outline-light rounded-pill" onclick="saveamt(5000)" style="border-color: #7939CC ; color:#000"><b>+
                        </b><span>₹</span> 5000</button>
                    <button type="button" class="btn btn-outline-light rounded-pill" onclick="saveamt(10000)" style="border-color: #7939CC ; color:#000"><b>+
                        </b><span>₹</span> 10,000</button>
                </div>
                <div class="apply-coupon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="51" height="30" viewBox="0 0 21 20" fill="none">
                        <path
                            d="M5.5026 6.86523C5.3921 6.86523 5.28612 6.90913 5.20798 6.98727C5.12984 7.06541 5.08594 7.17139 5.08594 7.2819V8.18685C5.08594 8.29736 5.12984 8.40334 5.20798 8.48148C5.28612 8.55962 5.3921 8.60352 5.5026 8.60352C5.61311 8.60352 5.71909 8.55962 5.79723 8.48148C5.87537 8.40334 5.91927 8.29736 5.91927 8.18685V7.2819C5.91927 7.17139 5.87537 7.06541 5.79723 6.98727C5.71909 6.90913 5.61311 6.86523 5.5026 6.86523Z"
                            fill="#7939CC" />
                        <path
                            d="M5.5026 9.12891C5.3921 9.12891 5.28612 9.1728 5.20798 9.25094C5.12984 9.32908 5.08594 9.43507 5.08594 9.54557V10.4505C5.08594 10.561 5.12984 10.667 5.20798 10.7451C5.28612 10.8233 5.3921 10.8672 5.5026 10.8672C5.61311 10.8672 5.71909 10.8233 5.79723 10.7451C5.87537 10.667 5.91927 10.561 5.91927 10.4505V9.54557C5.91927 9.43507 5.87537 9.32908 5.79723 9.25094C5.71909 9.1728 5.61311 9.12891 5.5026 9.12891Z"
                            fill="#7939CC" />
                        <path
                            d="M5.5026 11.3906C5.3921 11.3906 5.28612 11.4345 5.20798 11.5127C5.12984 11.5908 5.08594 11.6968 5.08594 11.8073V12.7122C5.08594 12.8227 5.12984 12.9287 5.20798 13.0069C5.28612 13.085 5.3921 13.1289 5.5026 13.1289C5.61311 13.1289 5.71909 13.085 5.79723 13.0069C5.87537 12.9287 5.91927 12.8227 5.91927 12.7122V11.8073C5.91927 11.6968 5.87537 11.5908 5.79723 11.5127C5.71909 11.4345 5.61311 11.3906 5.5026 11.3906Z"
                            fill="#7939CC" />
                        <path
                            d="M4.19727 2.08398C3.71195 2.12462 3.26981 2.44807 3.1084 2.93604L2.55339 4.61165C1.8767 4.66824 1.33594 5.2365 1.33594 5.92676V7.58447C1.33607 7.76526 1.45276 7.92534 1.62484 7.98079C2.14463 8.14856 2.58576 8.80159 2.58594 9.60107C2.58601 10.4008 2.1448 11.0544 1.62484 11.2222C1.45276 11.2776 1.33607 11.4377 1.33594 11.6185V14.1087C1.33594 14.8359 1.9344 15.4344 2.66162 15.4344H9.23958L16.314 17.8498C16.967 18.0728 17.6816 17.7078 17.8968 17.0571L18.4372 15.4246C19.1207 15.3752 19.6693 14.804 19.6693 14.1087V11.6177C19.6691 11.4369 19.5524 11.2768 19.3804 11.2214C18.8606 11.0536 18.4195 10.4006 18.4193 9.60107C18.4192 8.80134 18.8604 8.1478 19.3804 7.97998C19.5524 7.92453 19.6691 7.76445 19.6693 7.58366V5.92676C19.6693 5.19954 19.0708 4.60107 18.3436 4.60107H11.7673L4.69368 2.14339C4.52992 2.08604 4.35143 2.09329 4.19727 2.08398ZM4.2583 2.91081C4.31233 2.90712 4.3687 2.91423 4.42513 2.93278C6.02565 3.48856 7.62609 4.0449 9.22656 4.60107H3.43473L3.89941 3.19727C3.95541 3.02798 4.0962 2.92186 4.2583 2.91081ZM2.66162 5.43441H5.08594V5.83073C5.08594 6.06085 5.27249 6.2474 5.5026 6.2474C5.73272 6.2474 5.91927 6.06085 5.91927 5.83073V5.43441H18.3436C18.6236 5.43441 18.8359 5.64671 18.8359 5.92676V7.34522C18.0664 7.75064 17.5859 8.62437 17.5859 9.60107C17.5862 10.5775 18.0666 11.4509 18.8359 11.8561V14.1087C18.8359 14.3888 18.6236 14.6011 18.3436 14.6011H5.91846C5.92053 14.4573 5.91927 14.3093 5.91927 14.1641C5.91927 13.9339 5.73272 13.7474 5.5026 13.7474C5.27249 13.7474 5.08594 13.9339 5.08594 14.1641C5.0851 14.3087 5.08629 14.4582 5.08677 14.6011H2.66164C2.38151 14.6011 2.16927 14.3888 2.16927 14.1087V11.8569C2.9388 11.4515 3.41936 10.5778 3.41927 9.60107C3.41905 8.62468 2.93859 7.75129 2.16927 7.34603V5.92676C2.16927 5.64671 2.38157 5.43441 2.66162 5.43441ZM11.8185 15.4344H17.5558L17.1058 16.7951C17.031 17.0211 16.8041 17.1366 16.5833 17.0612L11.8185 15.4344Z"
                            fill="#7939CC" />
                        <path
                            d="M14.1572 10.6504C14.8989 10.6504 15.509 11.2604 15.509 12.0021C15.509 12.7438 14.8989 13.3547 14.1572 13.3547C13.4155 13.3547 12.8047 12.7438 12.8047 12.0021C12.8047 11.2604 13.4155 10.6504 14.1572 10.6504ZM14.1572 11.4837C13.8659 11.4837 13.638 11.7108 13.638 12.0021C13.638 12.2935 13.8659 12.5213 14.1572 12.5213C14.4486 12.5213 14.6756 12.2935 14.6756 12.0021C14.6756 11.7108 14.4486 11.4837 14.1572 11.4837Z"
                            fill="#7939CC" />
                        <path
                            d="M10.1885 6.68164C10.9302 6.68164 11.5402 7.29165 11.5402 8.03337C11.5402 8.77509 10.9302 9.38509 10.1885 9.38509C9.44675 9.38509 8.83594 8.77509 8.83594 8.03337C8.83594 7.29165 9.44676 6.68164 10.1885 6.68164ZM10.1885 7.51497C9.89713 7.51497 9.66927 7.74201 9.66927 8.03337C9.66927 8.32472 9.89713 8.55176 10.1885 8.55176C10.4798 8.55176 10.7069 8.32472 10.7069 8.03337C10.7069 7.74201 10.4798 7.51497 10.1885 7.51497Z"
                            fill="#7939CC" />
                        <path
                            d="M13.8557 7.73866L9.88763 11.7068C9.72496 11.8695 9.72496 12.1332 9.88763 12.2959C10.0503 12.4586 10.3141 12.4586 10.4768 12.2959L14.4449 8.32785C14.6076 8.16514 14.6076 7.90137 14.4449 7.73866C14.2747 7.58733 14.0162 7.57147 13.8557 7.73866Z"
                            fill="#7939CC" />
                    </svg>
                    <input type="text" placeholder="Apply Coupon Code" autocomplete="off" name="coupan" id="coupon1" class="form-control w-100" onkeyup="coupon_check()">
                    <button type="button" class="btn btn-primary" onclick="coupon_check()">Apply</button>
                    <span class="red" id="error3"></span>
                </div>
                <div class="mt-5">
                    <a href="<?= site_url('wallet/coupons');?>">All Coupons <svg fill="none" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            viewBox="0 0 24 24">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M22 12C22 17.52 17.51 22 12 22L11.7202 21.9962C6.32942 21.8478 2 17.4264 2 12C2 6.49 6.48 2 12 2C17.51 2 22 6.49 22 12ZM10.02 8C9.73 8.3 9.73 8.77 10.03 9.06L12.98 12L10.03 14.94C9.73 15.23 9.73 15.71 10.02 16C10.32 16.3 10.79 16.3 11.08 16L14.57 12.53C14.71 12.39 14.79 12.2 14.79 12C14.79 11.8 14.71 11.61 14.57 11.47L11.08 8C10.94 7.85 10.75 7.78 10.56 7.78C10.36 7.78 10.17 7.85 10.02 8Z"
                                fill="currentColor" />
                        </svg>
                    </a>
                </div>
            </div>
            <div class="modal-footer mb-4">
              <button type="submit"  class="btn btn-primary m-auto" style="border-radius: 32px; background: linear-gradient(93deg, #7939CC 0%, #008 100%);box-shadow: 0px 4px 4px 0px rgba(121, 57, 204, 0.40);">Pay Now</button>
            </div>
             <?= form_close();?> 
        </div>
    </div>
</div>
    
<!-- Modal Razarpay-->
<div class="modal fade" id="razorpay" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h4 class="modal-title " id="staticBackdropLabel"></h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <h3 style="color: #7016d0">Add Money to Wallet</h3>
                <hr>
                <div class="d-flex justify-content-end gap-2">
                    <div style="margin: auto 0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="33" height="32" viewBox="0 0 33 32" fill="none">
                            <g opacity="0.7">
                                <path
                                    d="M27.0333 6C27.4751 6 27.8333 5.66419 27.8333 5.25V2.75C27.8333 2.33581 27.4751 2 27.0333 2H7.3C6.8582 2 6.5 2.33581 6.5 2.75V5.54675C6.5 5.96094 6.8582 6.29675 7.3 6.29675H12.9853C14.8059 6.29675 16.2027 6.91913 17.05 8H7.3C6.8582 8 6.5 8.33581 6.5 8.75V11.25C6.5 11.6642 6.8582 12 7.3 12H17.8838C17.4693 14.2554 15.6864 15.6645 12.9 15.6645H7.3C6.8582 15.6645 6.5 16.0003 6.5 16.4145V19.7278C6.5 19.9371 6.59333 20.1369 6.7574 20.2789L17.7609 29.8011C17.9086 29.929 18.1024 30 18.3035 30H23.8076C24.5359 30 24.8853 29.162 24.3502 28.6989L14.2914 19.9941C19.3913 19.8479 23.0343 16.6569 23.5126 12H27.0333C27.4751 12 27.8333 11.6642 27.8333 11.25V8.75C27.8333 8.33581 27.4751 8 27.0333 8H23.1207C22.8883 7.27869 22.5687 6.60962 22.1705 6H27.0333Z"
                                    fill="#7939CC" />
                            </g>
                        </svg>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="6" height="130" viewBox="0 0 6 130" fill="none">
                        <rect x="0.5" y="0.5" width="5" height="129" rx="2.5" fill="#7939CC" fill-opacity="0.4" />
                    </svg>
                    <div class="money_enter">
                        <input type="number" placeholder="100" autocomplete="off" name="amount" onkeyup="checkInput(this)" id="amount" class="form-control" required>
                        <span class="red" id="error1"></span>
                    </div>
                </div>
                <div class="my-5">
                    <button type="button" onclick="saveamt1(1000)" class="btn btn-outline-light rounded-pill" style="border-color: #7939CC ; color:#000"><b>+
                        </b><span>₹</span> 1000</button>
                    <button type="button" onclick="saveamt1(3000)" class="btn btn-outline-light rounded-pill" style="border-color: #7939CC ; color:#000"><b>+
                        </b><span>₹</span> 3000</button>
                    <button type="button" onclick="saveamt1(5000)" class="btn btn-outline-light rounded-pill" style="border-color: #7939CC ; color:#000"><b>+
                        </b><span>₹</span> 5000</button>
                    <button type="button" onclick="saveamt1(10000)" class="btn btn-outline-light rounded-pill" style="border-color: #7939CC ; color:#000"><b>+
                        </b><span>₹</span> 10,000</button>
                </div>
                <div class="apply-coupon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="51" height="30" viewBox="0 0 21 20" fill="none">
                        <path
                            d="M5.5026 6.86523C5.3921 6.86523 5.28612 6.90913 5.20798 6.98727C5.12984 7.06541 5.08594 7.17139 5.08594 7.2819V8.18685C5.08594 8.29736 5.12984 8.40334 5.20798 8.48148C5.28612 8.55962 5.3921 8.60352 5.5026 8.60352C5.61311 8.60352 5.71909 8.55962 5.79723 8.48148C5.87537 8.40334 5.91927 8.29736 5.91927 8.18685V7.2819C5.91927 7.17139 5.87537 7.06541 5.79723 6.98727C5.71909 6.90913 5.61311 6.86523 5.5026 6.86523Z"
                            fill="#7939CC" />
                        <path
                            d="M5.5026 9.12891C5.3921 9.12891 5.28612 9.1728 5.20798 9.25094C5.12984 9.32908 5.08594 9.43507 5.08594 9.54557V10.4505C5.08594 10.561 5.12984 10.667 5.20798 10.7451C5.28612 10.8233 5.3921 10.8672 5.5026 10.8672C5.61311 10.8672 5.71909 10.8233 5.79723 10.7451C5.87537 10.667 5.91927 10.561 5.91927 10.4505V9.54557C5.91927 9.43507 5.87537 9.32908 5.79723 9.25094C5.71909 9.1728 5.61311 9.12891 5.5026 9.12891Z"
                            fill="#7939CC" />
                        <path
                            d="M5.5026 11.3906C5.3921 11.3906 5.28612 11.4345 5.20798 11.5127C5.12984 11.5908 5.08594 11.6968 5.08594 11.8073V12.7122C5.08594 12.8227 5.12984 12.9287 5.20798 13.0069C5.28612 13.085 5.3921 13.1289 5.5026 13.1289C5.61311 13.1289 5.71909 13.085 5.79723 13.0069C5.87537 12.9287 5.91927 12.8227 5.91927 12.7122V11.8073C5.91927 11.6968 5.87537 11.5908 5.79723 11.5127C5.71909 11.4345 5.61311 11.3906 5.5026 11.3906Z"
                            fill="#7939CC" />
                        <path
                            d="M4.19727 2.08398C3.71195 2.12462 3.26981 2.44807 3.1084 2.93604L2.55339 4.61165C1.8767 4.66824 1.33594 5.2365 1.33594 5.92676V7.58447C1.33607 7.76526 1.45276 7.92534 1.62484 7.98079C2.14463 8.14856 2.58576 8.80159 2.58594 9.60107C2.58601 10.4008 2.1448 11.0544 1.62484 11.2222C1.45276 11.2776 1.33607 11.4377 1.33594 11.6185V14.1087C1.33594 14.8359 1.9344 15.4344 2.66162 15.4344H9.23958L16.314 17.8498C16.967 18.0728 17.6816 17.7078 17.8968 17.0571L18.4372 15.4246C19.1207 15.3752 19.6693 14.804 19.6693 14.1087V11.6177C19.6691 11.4369 19.5524 11.2768 19.3804 11.2214C18.8606 11.0536 18.4195 10.4006 18.4193 9.60107C18.4192 8.80134 18.8604 8.1478 19.3804 7.97998C19.5524 7.92453 19.6691 7.76445 19.6693 7.58366V5.92676C19.6693 5.19954 19.0708 4.60107 18.3436 4.60107H11.7673L4.69368 2.14339C4.52992 2.08604 4.35143 2.09329 4.19727 2.08398ZM4.2583 2.91081C4.31233 2.90712 4.3687 2.91423 4.42513 2.93278C6.02565 3.48856 7.62609 4.0449 9.22656 4.60107H3.43473L3.89941 3.19727C3.95541 3.02798 4.0962 2.92186 4.2583 2.91081ZM2.66162 5.43441H5.08594V5.83073C5.08594 6.06085 5.27249 6.2474 5.5026 6.2474C5.73272 6.2474 5.91927 6.06085 5.91927 5.83073V5.43441H18.3436C18.6236 5.43441 18.8359 5.64671 18.8359 5.92676V7.34522C18.0664 7.75064 17.5859 8.62437 17.5859 9.60107C17.5862 10.5775 18.0666 11.4509 18.8359 11.8561V14.1087C18.8359 14.3888 18.6236 14.6011 18.3436 14.6011H5.91846C5.92053 14.4573 5.91927 14.3093 5.91927 14.1641C5.91927 13.9339 5.73272 13.7474 5.5026 13.7474C5.27249 13.7474 5.08594 13.9339 5.08594 14.1641C5.0851 14.3087 5.08629 14.4582 5.08677 14.6011H2.66164C2.38151 14.6011 2.16927 14.3888 2.16927 14.1087V11.8569C2.9388 11.4515 3.41936 10.5778 3.41927 9.60107C3.41905 8.62468 2.93859 7.75129 2.16927 7.34603V5.92676C2.16927 5.64671 2.38157 5.43441 2.66162 5.43441ZM11.8185 15.4344H17.5558L17.1058 16.7951C17.031 17.0211 16.8041 17.1366 16.5833 17.0612L11.8185 15.4344Z"
                            fill="#7939CC" />
                        <path
                            d="M14.1572 10.6504C14.8989 10.6504 15.509 11.2604 15.509 12.0021C15.509 12.7438 14.8989 13.3547 14.1572 13.3547C13.4155 13.3547 12.8047 12.7438 12.8047 12.0021C12.8047 11.2604 13.4155 10.6504 14.1572 10.6504ZM14.1572 11.4837C13.8659 11.4837 13.638 11.7108 13.638 12.0021C13.638 12.2935 13.8659 12.5213 14.1572 12.5213C14.4486 12.5213 14.6756 12.2935 14.6756 12.0021C14.6756 11.7108 14.4486 11.4837 14.1572 11.4837Z"
                            fill="#7939CC" />
                        <path
                            d="M10.1885 6.68164C10.9302 6.68164 11.5402 7.29165 11.5402 8.03337C11.5402 8.77509 10.9302 9.38509 10.1885 9.38509C9.44675 9.38509 8.83594 8.77509 8.83594 8.03337C8.83594 7.29165 9.44676 6.68164 10.1885 6.68164ZM10.1885 7.51497C9.89713 7.51497 9.66927 7.74201 9.66927 8.03337C9.66927 8.32472 9.89713 8.55176 10.1885 8.55176C10.4798 8.55176 10.7069 8.32472 10.7069 8.03337C10.7069 7.74201 10.4798 7.51497 10.1885 7.51497Z"
                            fill="#7939CC" />
                        <path
                            d="M13.8557 7.73866L9.88763 11.7068C9.72496 11.8695 9.72496 12.1332 9.88763 12.2959C10.0503 12.4586 10.3141 12.4586 10.4768 12.2959L14.4449 8.32785C14.6076 8.16514 14.6076 7.90137 14.4449 7.73866C14.2747 7.58733 14.0162 7.57147 13.8557 7.73866Z"
                            fill="#7939CC" />
                    </svg>
                    <input type="text" placeholder="Apply Coupon Code" autocomplete="off" name="coupan" id="coupan" class="form-control w-100">
                    <button class="btn btn-primary" onclick="coupon_check1()">Apply</button>
                     <span class="red" id="error2"></span>
                </div>
                <div class="mt-5">
                    <a href="<?= site_url('wallet/coupons');?>">All Coupons <svg fill="none" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            viewBox="0 0 24 24">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M22 12C22 17.52 17.51 22 12 22L11.7202 21.9962C6.32942 21.8478 2 17.4264 2 12C2 6.49 6.48 2 12 2C17.51 2 22 6.49 22 12ZM10.02 8C9.73 8.3 9.73 8.77 10.03 9.06L12.98 12L10.03 14.94C9.73 15.23 9.73 15.71 10.02 16C10.32 16.3 10.79 16.3 11.08 16L14.57 12.53C14.71 12.39 14.79 12.2 14.79 12C14.79 11.8 14.71 11.61 14.57 11.47L11.08 8C10.94 7.85 10.75 7.78 10.56 7.78C10.36 7.78 10.17 7.85 10.02 8Z"
                                fill="currentColor" />
                        </svg></a>
                </div>
            </div>
            <div class="modal-footer mb-4">
                <button type="button" class="buy_now btn btn-primary m-auto" style="border-radius: 32px;background: linear-gradient(93deg, #7939CC 0%, #008 100%);box-shadow: 0px 4px 4px 0px rgba(121, 57, 204, 0.40);">Pay Now</button>
            </div>
        </div>
    </div>
</div>

    <!-- Modal Success-->
    <div class="modal fade none-border" id="success" style="background: rgb(0 0 0 / 51%);">
        <div class="modal-dialog modal-sm" id="success-body">
            <div class="modal-content">
              <div class="modal-header"><h4 class="modal-title"><strong> UPI Status</strong></h4> </div>             
               <div class="modal-body">
                 <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group text-center" id="istatus"></div>
                    </div>                       
                  </div>    
               </div>
               <div class="modal-footer" id="ifstatus"></div>            
            </div>
        </div>
    </div>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
      var SITEURL=<?= json_encode(rtrim(site_url(),'/').'/') ?>;
      $('body').on('click', '.buy_now', function(e){
        var r1=r2=0;
        var coupan = document.getElementById("coupan").value;    
        var totalAmount = document.getElementById("amount").value;
        if(coupan===''){r2=1; document.getElementById("error2").innerHTML = "";}
        else if(totalAmount<1000){ document.getElementById("error2").innerHTML = "Amount should be greater than>1000";}
        else {
            $.ajax({  
                type: "POST", 
                async: false,
                url: '<?= site_url('wallet/coupon_check') ?>',
                data: {[csrfName]: csrfHash,coupan:coupan,amount:totalAmount},
                success:function(data){ 
                    if(data==='1'){r2=1;  document.getElementById("error2").innerHTML= '<font style="color: green;">Promo Code is successfully Applied</font>';}
                    else{r2=0;  document.getElementById("error2").innerHTML= 'Invalid Promo Code';}
                }  
            }); 
        }
        if(totalAmount===''){r1=0; document.getElementById("error1").innerHTML = "Please enter amount ";}
        else if(totalAmount<100){r1=0; document.getElementById("error1").innerHTML = "Min Recharge Amount is 100 ";}
        else {r1=1; document.getElementById("error1").innerHTML = "";}
        
        if(r1===1 && r2===1){
          var product_id =  <?= session()->get('login_id');?>; 
          $.ajax({ 
            url:"<?= site_url('wallet/order_request') ?>",   
            method:"POST",  
            data: {[csrfName]: csrfHash,amount:totalAmount}, 
            success:function(data,status,xhr){ var fresh=xhr.getResponseHeader('X-CSRF-Token');if(fresh)csrfHash=fresh;
             var options = {
                "key": "<?= $wconfig->razar_key;?>",
                "amount": totalAmount*100, // 2000 paise = INR 20
                "name": "<?= $wconfig->company;?>",
                "order_id": data,
                "description": "Wallet Recharge",
                "image": "<?= base_url('uploads/profile/').$wconfig->logo;?>",
                "handler": function (response){
                  $.ajax({
                    url: SITEURL+'wallet/pay',
                    type: 'post',
                    dataType: 'json',
                    data: { [csrfName]: csrfHash,razorpay_payment_id: response.razorpay_payment_id , totalAmount : totalAmount ,razorpay_order_id : response.razorpay_order_id, razorpay_signature: response.razorpay_signature,coupan:coupan }, 
                    success: function (msg) { if(msg.success) window.location.href = SITEURL + 'wallet/success'; else alert(msg.message || 'Payment verification failed.'); }, error:function(xhr){alert((xhr.responseJSON||{}).message||'Payment could not be verified.');}
                  });      
                }, 
                "theme": {"color": "#532BFE"}
              };
              var rzp1 = new Razorpay(options);
              rzp1.open();
              e.preventDefault();                        
            }  
         });
        }
      });
      function saveamt(amt){
         document.getElementById("amt").value = amt;
      }
      function saveamt1(amt){
         document.getElementById("amount").value = amt;
      }
      function coupon_check(){
        var coupan = document.getElementById("coupon1").value;    
        var totalAmount = document.getElementById("amt").value;
        if(coupan===''){ document.getElementById("error3").innerHTML = "";}
        else if(totalAmount<1000){ document.getElementById("error3").innerHTML = "Amount should be greater than>1000";}
        else {
            $.ajax({  
                type: "POST", 
                async: false,
                url: '<?= site_url('wallet/coupon_check') ?>',
                data: {[csrfName]: csrfHash,coupan:coupan,amount:totalAmount},
                success:function(data){ 
                    if(data==='1'){ document.getElementById("error3").innerHTML= '<font style="color: green;">Promo Code is successfully Applied</font>';}
                    else{ document.getElementById("error3").innerHTML= 'Invalid Promo Code';}
                }  
            }); 
        }
      }
      function coupon_check1(){
        var coupan = document.getElementById("coupan").value;    
        var totalAmount = document.getElementById("amount").value;
        if(coupan===''){ document.getElementById("error2").innerHTML = "";}
        else if(totalAmount<1000){ document.getElementById("error2").innerHTML = "Amount should be greater than>1000";}
        else {
            $.ajax({  
                type: "POST", 
                async: false,
                url: '<?= site_url('wallet/coupon_check') ?>',
                data: {[csrfName]: csrfHash,coupan:coupan,amount:totalAmount},
                success:function(data){ 
                    if(data==='1'){ document.getElementById("error2").innerHTML= '<font style="color: green;">Promo Code is successfully Applied</font>';}
                    else{ document.getElementById("error2").innerHTML= 'Invalid Promo Code';}
                }  
            }); 
        }
      }
      
   
   </script>
<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
