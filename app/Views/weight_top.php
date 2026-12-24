<div class="d-flex justify-content-between align-items-center flex-wrap my-5 gap-3">
        <div class="d-flex flex-column"> <h3 class="w-100"><?= $page_title; ?></h3></div>
       <div>
                    <a href="<?= base_url('reconciliation/report')?>" target="_blank" class="btn btn-warning btn-report ">Report
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12"fill="none">
                            <g clip-path="url(#clip0_1250_3772)">
                                <path d="M8.9663 5.46975C8.90555 5.3355 8.77205 5.25 8.62505 5.25H7.12505V0.375C7.12505 0.168 6.95705 0 6.75005 0H5.25005C5.04305 0 4.87505 0.168 4.87505 0.375V5.25H3.37505C3.22805 5.25 3.09455 5.33625 3.0338 5.46975C2.9723 5.604 2.9963 5.76075 3.09305 5.87175L5.71805 8.87175C5.7893 8.9535 5.89205 9 6.00005 9C6.10805 9 6.2108 8.95275 6.28205 8.87175L8.90705 5.87175C9.00455 5.7615 9.02705 5.604 8.9663 5.46975Z"  fill="white" />
                                <path d="M10.125 8.25V10.5H1.875V8.25H0.375V11.25C0.375 11.6648 0.711 12 1.125 12H10.875C11.2898 12 11.625 11.6648 11.625 11.25V8.25H10.125Z" fill="white" />
                            </g>
                            <defs>
                                <clipPath id="clip0_1250_3772">
                                    <rect width="12" height="12" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </a>
                </div>
        </div>
 <div class="row">        
        <div class="col-md-12">
            <div class="weight_reconcilation_bg">
                  <?= form_open('reconciliation/index/'.$this->uri->segment(3),['class'=>'rate_form','id'=>"fsearch"]);?> 
                    <div class="row">
                       <div class="col-lg-3">   
                                <div class="form-group">
                                    <input type="text" name="awb" placeholder="Search BY LR/AWB" class="form-control">
                                </div>
                        </div>   
                        <div class="col-lg-3">         
                                <div class="form-group">
                                    <select class="form-control form-select" name="status" id="status">
                                        <option value="All" <?php if($this->session->userdata('status')=='All'){echo 'selected="selected"';}?>>All Status</option>
                                        <option value="Open" <?php if($this->session->userdata('status')=='Open'){echo 'selected="selected"';}?>>Open</option>
                                        <option value="Pending" <?php if($this->session->userdata('status')=='Pending'){echo 'selected="selected"';}?>>Pending</option>
                                        <option value="Close" <?php if($this->session->userdata('status')=='Close'){echo 'selected="selected"';}?>>Close</option>
                                    </select> 
                                </div>
                        </div>   
                        <div class="col-lg-3">    
                                <div class="form-group">
                                    <select class="form-control form-select" name="date" id="date" onchange="dateSearch()">
                                        <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All Dates</option>
                                        <option value="Today" <?php if($this->session->userdata('date')=='Today'){echo 'selected="selected"';}?>>Today</option>
                                        <option value="Yesterday" <?php if($this->session->userdata('date')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                                        <option value="7 Days" <?php if($this->session->userdata('date')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                                        <option value="30 Days" <?php if($this->session->userdata('date')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                                        <option value="This Month" <?php if($this->session->userdata('date')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                                        <option value="Last Month" <?php if($this->session->userdata('date')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                                        <option value="Custom Range" <?php if($this->session->userdata('date')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                                    </select>  
                                </div>
                        </div>
                        <div class="col-lg-3" id="show" style="display:<?php if($this->session->userdata('date1')){echo 'block';} else {echo 'none';}?>">
                            <div class="form-group">
                              <input type="date" name="date1" class="form-control" value="<?= $this->session->userdata('date1');?>">        
                            </div>>
                        </div>
                        <div class="col-lg-3" id="show1" style="display:<?php if($this->session->userdata('date2')){echo 'block';} else {echo 'none';}?>">
                             <div class="form-group">
                               <input type="date" name="date2" class="form-control" value="<?= $this->session->userdata('date2');?>">        
                             </div>>
                        </div> 
                        <div class="col-lg-3" id="apply"> 
                            <div class="form-group">
                              <input type="submit" name="submit" value="Apply" class="btn btn-success  btn-green-gradient w-50  lh-lg mr-1">       
                             <input type="submit" name="clear" value="Clear" class="btn btn-light  lh-lg">
                            </div>
                        </div>
                    </div>
                <?= form_close();?>   
                <hr>

                <h3 class="text-white mb-5">Overview</h3>             

                 <div class="row">
                    <div class="col-lg-4 col-sm-6 mb-3"><h6 class="text-white">Total Weight Discrepancies : </h6><h3 class="text-white"> <?= $top['total'];?> Kgs</h3></div>
                    <div class="col-lg-4 col-sm-6 mb-3"><h6 class="text-white">Discrepancies Accepted : </h6><h3 class="text-white"><?= $top['acc'];?> Kgs </h3></div>
                    <div class="col-lg-4 col-sm-6 mb-3"><h6 class="text-white">Discrepancies Rejected: </h6><h3 class="text-white"> <?= $top['reject'];?> Kgs </h3></div>
                    <div class="clearfix"></div>
                </div>
                 <hr class="hr-horizontal">
            </div>
        </div>
    </div>
<script>
  $("#status").change(function() {
     var action = $(this).val() == "All" ? "index" : $(this).val();
     $("#fsearch").attr("action", "<?= base_url();?>/reconciliation/index/" + action);
  });
</script>