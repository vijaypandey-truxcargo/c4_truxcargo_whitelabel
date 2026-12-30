<div class="content-inner container-fluid pb-0" id="page_layout">
    <?php include 'profile_top.php';?>
    <div class="row mt-5">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="primary_info_profile">
                        <div class="card-header" style="border:none;">
                            <div class="header-title">
                                <h4 class="card-title">Bank Info</h4>
                            </div>
                        </div>
                        <?php
                            $account_number = !empty($bank->bank_account_number)
                                ? $bank->bank_account_number
                                : '';
                            $ifsc_code = !empty($bank->bank_ifsc_code)
                                ? $bank->bank_ifsc_code
                                : '';
                        ?>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Bank Account Number :</strong>
                                <span class="ms-3"><?= esc($account_number);?></span>
                            </div>
                            <div class="mb-3">
                                <strong>Bank IFSC Code :</strong>
                                <span class="ms-3"><?= esc($ifsc_code);?></span> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
