<style>.social-link a i{font-size: 38px;} 
    .social-link a{ padding: 5px; display: inline;  position: relative;}
    .list li{padding: 5px}
</style>
<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $page_title; ?></h3>
        </div>
    </div>
        <div class="card earn-reward">
            <div class="col-lg-7">
                <div class="card-body">
                    <h5 style="color:#7939CC"><b>Spread the world & Earn Reward </b></h5>
                    <hr>
                    <p>Your Refer Code</p>
                    <input type="text" id="code" value="<?= $this->user->username;?>" readonly="readonly" class="form-control">
                    <span class="pl-4 green-title" id="myTooltip"></span> 
                    <div class="text-center">
                       <button class="btn btn-primary rounded-pill mt-2 m-auto" onclick="myFunction()" style="background: linear-gradient(90deg, #7939CC 0%, #008 100%);">
                       <svg width="17" height="16" viewBox="0 0 17 16"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 0C11.938 0 6 0 6 0C4.94199 0 4.00001 0.970507 4.00001 2.00001L3.422 2.01351C2.3645 2.01351 1.5 2.9705 1.5 4V14C1.5 15.0295 2.442 16 3.50001 16H11C12.058 16 13 15.0295 13 14H13.5C14.558 14 15.5 13.0295 15.5 12V4.01201L12 0ZM11 15H3.50001C2.97501 15 2.50002 14.5095 2.50002 14V4C2.50002 3.49051 2.92752 3.0165 3.45252 3.0165L4.00001 3.00001V12C4.00001 13.0295 4.94199 14 6 14H12C12 14.5095 11.525 15 11 15ZM14.5 12C14.5 12.5095 14.025 13 13.5 13H6C5.475 13 5 12.5095 5 12V2.00001C5 1.49052 5.475 1.00002 6 1.00002H11C10.992 2.15152 11 3.01252 11 3.01252C11 4.05152 11.935 5.00002 13 5.00002C13 5.00002 13.531 5.00002 14.5 5.00002V12ZM13 4C12.4675 4 12 3.03251 12 2.51351C12 2.51351 12 1.9875 12 1.0155V1.0145L14.5 4H13ZM12 7.00902H7.50001C7.22401 7.00902 7.00001 7.23252 7.00001 7.50851C7.00001 7.78451 7.22401 8.00801 7.50001 8.00801H12C12.276 8.00801 12.5 7.78449 12.5 7.50851C12.5 7.23252 12.276 7.00902 12 7.00902ZM12 9.50651H7.50001C7.22401 9.50651 7.00001 9.73001 7.00001 10.006C7.00001 10.282 7.22401 10.5055 7.50001 10.5055H12C12.276 10.5055 12.5 10.282 12.5 10.006C12.5 9.73001 12.276 9.50651 12 9.50651Z"
                                fill="white" />
                        </svg>
                        Copy Code</button>
                   </div>
                    <div class="m-auto my-5">
                        <h5>Earn more by sharing directly from the below social platforms</h5>
                       <div class="m-auto">
                           <div class="d-flex gap-4 text-center mt-2"><?php $web = str_replace(':','%3A',base_url()); $web1 = str_replace('/','%2F',$web); ?>
                           <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $web1;?>register%2Findex%2F<?= $this->user->username;?>" target="_blank">
                           <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="0.25" y="0.25" width="35.5" height="35.5" rx="3.75" stroke="black"
                                    stroke-opacity="0.6" stroke-width="0.5" />
                                <g clip-path="url(#clip0_2482_20332)">
                                    <path
                                        d="M30 18C30 23.9897 25.6116 28.9542 19.875 29.8542V21.4688H22.6711L23.2031 18H19.875V15.7491C19.875 14.7998 20.34 13.875 21.8306 13.875H23.3438V10.9219C23.3438 10.9219 21.9703 10.6875 20.6573 10.6875C17.9166 10.6875 16.125 12.3488 16.125 15.3563V18H13.0781V21.4688H16.125V29.8542C10.3884 28.9542 6 23.9897 6 18C6 11.3728 11.3728 6 18 6C24.6272 6 30 11.3728 30 18Z"
                                        fill="#1877F2" />
                                    <path
                                        d="M22.6711 21.4688L23.2031 18H19.875V15.749C19.875 14.8 20.3399 13.875 21.8306 13.875H23.3438V10.9219C23.3438 10.9219 21.9705 10.6875 20.6576 10.6875C17.9165 10.6875 16.125 12.3488 16.125 15.3563V18H13.0781V21.4688H16.125V29.8542C16.736 29.95 17.3621 30 18 30C18.6379 30 19.264 29.95 19.875 29.8542V21.4688H22.6711Z"
                                        fill="white" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_2482_20332">
                                        <rect width="24" height="24" fill="white" transform="translate(6 6)" />
                                    </clipPath>
                                </defs>
                            </svg>

                           </a>

                           <a href="https://twitter.com/home?status=<?= $web1;?>register%2Findex%2F<?= $this->user->username;?>" target="_blank">
                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="0.25" y="0.25" width="35.5" height="35.5" rx="3.75" stroke="black"
                                    stroke-opacity="0.6" stroke-width="0.5" />
                                <g clip-path="url(#clip0_2482_20337)">
                                    <path
                                        d="M18 6C11.3728 6 6 11.3728 6 18C6 24.6272 11.3728 30 18 30C24.6272 30 30 24.6272 30 18C30 11.3728 24.6272 6 18 6Z"
                                        fill="black" />
                                    <path
                                        d="M19.3139 16.9138L24.451 10.9424H23.2337L18.7732 16.1273L15.2106 10.9424H11.1016L16.4889 18.7829L11.1016 25.0448H12.319L17.0294 19.5694L20.7917 25.0448H24.9007L19.3136 16.9138H19.3139ZM12.7576 11.8588H14.6274L23.2342 24.17H21.3644L12.7576 11.8588Z"
                                        fill="white" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_2482_20337">
                                        <rect width="24" height="24" fill="white" transform="translate(6 6)" />
                                    </clipPath>
                                </defs>
                            </svg>
                            </a>

                            

                            <a href="https://web.whatsapp.com/send?text=Hi there! I have been using <?= $this->wconfig->company;?> for shipping my e-commerce orders and I find it great for my business. Create a FREE account using this unique code and get INR 100 cashback on sign up - <?= $web1;?>register%2Findex%2F<?= $this->user->username;?>" target="_blank">

                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="0.25" y="0.25" width="35.5" height="35.5" rx="3.75" stroke="black"
                                    stroke-opacity="0.6" stroke-width="0.5" />
                                <g clip-path="url(#clip0_2482_20350)">
                                    <path
                                        d="M18 30C24.6274 30 30 24.6274 30 18C30 11.3726 24.6274 6 18 6C11.3726 6 6 11.3726 6 18C6 24.6274 11.3726 30 18 30Z"
                                        fill="#29A71A" />
                                    <path
                                        d="M23.2918 12.7087C22.0433 11.4477 20.3853 10.6744 18.6168 10.5282C16.8484 10.3821 15.0859 10.8727 13.6473 11.9115C12.2087 12.9504 11.1888 14.4691 10.7713 16.1938C10.3539 17.9185 10.5665 19.7356 11.3709 21.3173L10.5813 25.1505C10.5731 25.1886 10.5729 25.2281 10.5806 25.2663C10.5884 25.3045 10.6039 25.3408 10.6263 25.3727C10.6591 25.4212 10.7059 25.4586 10.7605 25.4798C10.8151 25.501 10.8748 25.505 10.9318 25.4914L14.6886 24.6009C16.2659 25.3849 18.0701 25.5838 19.7803 25.1624C21.4905 24.7409 22.9957 23.7264 24.0281 22.2993C25.0605 20.8723 25.5531 19.1252 25.4182 17.369C25.2834 15.6128 24.5299 13.9614 23.2918 12.7087ZM22.1204 22.0577C21.2566 22.9191 20.1442 23.4878 18.9401 23.6835C17.736 23.8792 16.5008 23.6921 15.4086 23.1487L14.885 22.8896L12.5818 23.435L12.5886 23.4064L13.0659 21.0882L12.8095 20.5823C12.2514 19.4863 12.0546 18.2418 12.2471 17.0271C12.4396 15.8123 13.0117 14.6897 13.8813 13.82C14.974 12.7277 16.4558 12.114 18.0009 12.114C19.5459 12.114 21.0277 12.7277 22.1204 13.82C22.1297 13.8307 22.1397 13.8407 22.1504 13.85C23.2295 14.9452 23.832 16.4226 23.8264 17.9601C23.8207 19.4976 23.2075 20.9705 22.1204 22.0577Z"
                                        fill="white" />
                                    <path
                                        d="M21.9132 20.3577C21.6309 20.8022 21.185 21.3463 20.6246 21.4813C19.6427 21.7186 18.1359 21.4895 16.2609 19.7413L16.2377 19.7209C14.5891 18.1923 14.1609 16.92 14.2646 15.9109C14.3218 15.3382 14.7991 14.82 15.2014 14.4818C15.265 14.4275 15.3404 14.3889 15.4216 14.3689C15.5028 14.349 15.5875 14.3484 15.669 14.3671C15.7505 14.3858 15.8265 14.4232 15.891 14.4766C15.9554 14.5299 16.0064 14.5975 16.04 14.6741L16.6468 16.0377C16.6863 16.1261 16.7009 16.2236 16.6891 16.3197C16.6773 16.4158 16.6396 16.5069 16.58 16.5832L16.2732 16.9813C16.2074 17.0636 16.1676 17.1636 16.1591 17.2686C16.1506 17.3736 16.1737 17.4787 16.2255 17.5704C16.3973 17.8718 16.8091 18.315 17.2659 18.7254C17.7787 19.1891 18.3473 19.6132 18.7073 19.7577C18.8036 19.7971 18.9095 19.8067 19.0114 19.7853C19.1132 19.7639 19.2063 19.7125 19.2787 19.6377L19.6346 19.2791C19.7032 19.2113 19.7886 19.1631 19.8821 19.1391C19.9755 19.1151 20.0736 19.1164 20.1664 19.1427L21.6077 19.5518C21.6873 19.5762 21.7601 19.6184 21.8208 19.6753C21.8815 19.7322 21.9284 19.8022 21.9578 19.8799C21.9873 19.9577 21.9986 20.0412 21.9909 20.124C21.9831 20.2068 21.9566 20.2867 21.9132 20.3577Z"
                                        fill="white" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_2482_20350">
                                        <rect width="24" height="24" fill="white" transform="translate(6 6)" />
                                    </clipPath>
                                </defs>
                            </svg>
                            </a>

                        </div>
                       </div>
                    </div>
                     
                    <div>
                        <h4 class="mt-4">Terms &amp; Conditions</h4>
                        <ul class="list">
                            <li>The Refer and Earn program is exclusively applicable to new sign-ups on the <?= $this->wconfig->company;?>
                                website.</li>
                            <li>The phone Number/Email which your Friend/Family will use to sign up shouldn’t have been
                                used earlier.</li>
                            <li>Receive a ₹100 instant cashback in your wallet for each successful referral.</li>
                            <li>The cashback will only be credited to your account once the referred account has
                                completed their KYC process.</li>
                            <li>Cashback earned from Refer &amp; Earn will be credited to <?= $this->wconfig->company;?> Wallet.</li>
                            <li>You will be eligible to receive a 2% commission when your referred account book loads a
                                minimum of 2 tons with us.</li>
                            <li>You will get commission based on the total bookings of your referred account at the end
                                of the month.</li>
                            <li>The commission earned from the Refer &amp; Earn program will also be credited to the
                                <?= $this->wconfig->company;?> Wallet.</li>
                            <li>The cashback/commission you receive from successful referrals can be used for booking
                                orders with <?= $this->wconfig->company;?>.</li>
                            <li>Cashback earned as a result of fraudulent activities will be revoked and deemed invalid.
                            </li>
                            <li>In case the amount is not credited to your <?= $this->wconfig->company;?> Wallet, You can reach out to us at
                                <?= $this->wconfig->email;?></li>
                        </ul>
                    </div>

                </div>   
            </div>
        </div>
</div>
         
    <script>
function myFunction() {
  var copyText = document.getElementById("code");
  copyText.select();
  copyText.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(copyText.value);
  var tooltip = document.getElementById("myTooltip");
  tooltip.innerHTML = "Copied";
} 
</script>
    