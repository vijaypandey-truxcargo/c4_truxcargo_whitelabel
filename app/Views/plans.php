<style>
.plan-main-image{
    width: 200px;
}
.plan-Comparison-image {
    width: 50%;
    object-fit: contain;
    height:50px;
}
.button {
    background: linear-gradient(92deg, #4656a3 49.9%, #7939cc 102.93%);
    border-radius: 8px;
    border:1px  solid #fff !important;
    box-shadow: 0 4px 4px 0 rgba(0, 0, 0, .25);
    color: #fff !important;
    font-size: 15px;
    letter-spacing: 0.1px;
    font-family: revert;
    font-weight: 100;
}
.htext {
    font-size: 29px;
    -webkit-background-clip: text;
    background-image: linear-gradient(144deg, #af40ff, #5b42f3 50%, #00ddeb);
    color: transparent;
    font-size: 31px;
    font-weight: 900;
}
.pp1 {
    font-weight: 500;
    color:#fff
}
</style>
<div class="content-inner container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center flex-wrap my-2 gap-3">
        <div class="d-flex flex-column">
            <h2 style="color: #7939CC">Pricing</h2>
        </div>
        <div>
            <a class="btn btn-primary float-right rounded-pill" href="<?= site_url('plans/compare');?>"> <i class="fa fa-calculator"></i> Compare Pricing</a>
        </div>
    </div>
     <div class="col-lg-12">                 
          <?php if(session()->getFlashdata('error')):?>
            <div class="alert alert-dismissible <?= session()->getFlashdata('error_class');?>" style="font-size: 19px">
                <strong><?= session()->getFlashdata('error');?></strong>
            </div>
          <?php endif;?>
     </div>
    <div class="col-lg-12 mt-4">
        <h3 class="text-center bold">
        <span class="htext"> Budget-Friendly Plans for All Businesses </span> </h3>
    </div>
    <div class="col-lg-12 mt-3 text-center">     
        <h4 class="ww">Select a plan that suits best for your business needs</h4>  
    </div> 
    <div class="row justify-content-center mt-5">
        <div class="col-lg-5">
            <div class="pricing-wrapper basic_plan">
                <div>
                    <h3>Basic Plan</h3>
                    <h2>Free</h2>
                    <?php
                    if(empty($plan)){echo '<button class="btn btn-success btn-green-gradient" >Activated </button>';}
                    else{ echo '<button class="btn btn-primary button">Activate</button>'; }?>
                    <div class="pricing_explore">
                        <a href="<?= site_url('plans/view/Free');?>" class="btn btn-light w-75 rounded-pill lh-lg" style="color: #546CFF; box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.25);">
                                Explore <i class="fa-solid fa-arrow-right fa-fade"></i>
                        </a>
                    </div>
                </div>
                <div>
                      <img src="<?= base_url('assets/images/1.png');?>"  class="plan-main-image">
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="pricing-wrapper basic_plan Startup">
                <div>
                    <h3>Startup <img src="<?= base_url('assets/images/medal.png');?>"  style="height:34px;"></h3>
                    <h2> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= $pplan('Startup');?>/Month</h2>
                    <?php
                    if($plan=='Startup'){echo '<button class="btn btn-success btn-green-gradient" >Activated </button>';}
                    else{ echo '<button class="btn btn-primary button" id="conf1" onclick="confirm(`Startup`)">Activate</button>'; }?>
                    <div class="pricing_explore">
                        <?php if($plan=='Startup'){?>
                          <div class="pp1">
                             <p>Active On : <?= date('d-M-Y', strtotime($date));?></p>
                             <p>Expire On : <?= date('d-M-Y', strtotime($expire));?></p>
                          </div>  
                        <?php } else { ?>
                          <a href="<?= site_url('plans/view/Startup');?>" class="btn btn-light w-75 rounded-pill lh-lg" style="color: #632583; box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.25);">
                                Explore <i class="fa-solid fa-arrow-right fa-fade"></i></a>
                        <?php } ?>
                    </div>
                </div>
                <div>
                     <img src="<?= base_url('assets/images/2.png');?>"  class="plan-main-image">
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="pricing-wrapper basic_plan sme">
                <div>
                    <h3>SME <img src="<?= base_url('assets/images/trophy.png');?>"  style="height:34px;"></h3>
                    <h2> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= $pplan('Small Business');?>/Month</h2>
                     <?php
                      if($plan=='Small Business'){echo '<button class="btn btn-success" >Activated </button>';}
                       else{ echo '<button class="btn btn-primary button" id="conf1" onclick="confirm(`Small Business`)">Activate</button>'; }?>
                    <div class="pricing_explore">
                        <?php if($plan=='Small Business'){?>
                            <div class="pp1">
                                <p>Active On : <?= date('d-M-Y', strtotime($date));?></p>
                                <p>Expire On : <?= date('d-M-Y', strtotime($expire));?></p>
                            </div>
                        <?php } else { ?> 
                         <a href="<?= site_url('plans/view/SME');?>" class="btn btn-light w-75 rounded-pill lh-lg" style="color: #4656A3; box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.25);">
                                Explore <i class="fa-solid fa-arrow-right fa-fade"></i>
                         </a>
                        <?php } ?> 
                    </div>
                </div>
                <div>
                     <img src="<?= base_url('assets/images/3.png');?>"  class="plan-main-image">
                </div>

            </div>
        </div>

        <div class="col-lg-5">
            <div class="pricing-wrapper basic_plan enterprise">
                <div>
                    <h3>Enterprise <img src="<?= base_url('assets/images/crown.png');?>"  style="height:34px;"></h3>
                    <h2> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= $pplan('Enterprise');?>/Month</h2>
                     <?php
                       if($plan=='Enterprise'){echo '<button class="btn btn-success" >Activated </button>';}
                       else{ echo '<button class="btn btn-primary button" id="conf1" onclick="confirm(`Enterprise`)">Activate</button>'; }?>

                    <div class="pricing_explore">
                         <?php if($plan=='Enterprise'){?>
                                     <div class="pp1">
                                    <p>Active On : <?= date('d-M-Y', strtotime($date));?></p>
                                    <p>Expire On : <?= date('d-M-Y', strtotime($expire));?></p>
                                     </div>
                                   <?php } else { ?>
                        <a href="<?= site_url('plans/view/Enterprise');?>" class="btn btn-light w-75 rounded-pill lh-lg" style="color: #BC3C43; box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.25);">
                            Explore <i class="fa-solid fa-arrow-right fa-fade"></i>
                        </a>
                         <?php } ?>
                    </div>
                </div>
                <div>
                     <img src="<?= base_url('assets/images/4.png');?>"  class="plan-main-image">
                </div>
            </div>
        </div>
    </div>
    
    <section class="plan_comparision my-5">
                     <div class="glass_plan_comparision">
                         <div class="row">
                             <div class="col-lg-4">
                    <div class="Comparison-all">
                        <div class="plan_header ">
                            <h2>Comprehensive Plan <br> Comparison</h2>
                        </div>
                        <ul class="mt-4">
                            <li>Base Rate</li>
                            <li>Docket Charge</li>
                            <li>Fuel</li>
                            <li>Min Charge</li>
                            <li>ODA</li>
                            <li>Appointment Deliveries</li>
                            <li>Integrations</li>
                            <li>Whatsapp Updates</li>
                            <li>Priority Support</li>
                            <li>Free NDR Call Setup</li>
                            <li>Additional Users</li>
                            <li>Plan Amount will be Refund on</li>
                        </ul>

                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="wrapper_plans">
                        <div class="plan_header standard">
                            <h3>Basic Plan</h3>
                            <div class="text-center">
                                <img src="<?= base_url('assets/images/1.png');?>"  class="plan-Comparison-image">
                            </div>
                        </div>
                        <?php $base = $charge(''); $bmin = $min('');?>
                        <ul>
                            <li class="mt-1 rounded-pill" style="background: #546CFF; color: #fff; border-radius: 5px; padding: 5px; line-height: initial"> Standard</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= ($base->docket??'NA');?></li>
                            <li> <?= ($base->fsc??'NA');?>%</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= ($bmin->amount??'NA')?></li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= (explode(',',(string)($base->oda??''))[0]?:'NA');?>/Kg</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= (explode(',',(string)($base->abc??''))[1]??'NA');?></li>
                            <li><i class="fa-solid fa-circle-xmark"></i></li>
                            <li><i class="fa-solid fa-circle-xmark"></i></li>
                            <li><i class="fa-solid fa-circle-xmark"></i></li>
                            <li><i class="fa-solid fa-circle-xmark"></i></li>
                            <li><i class="fa-solid fa-circle-xmark"></i></li>
                            <li>--</li>
                        </ul>

                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="wrapper_plans">
                        <div class="plan_header standard " style="background: #632583">
                            <h3>Startup</h3>                            
                            <div class="text-center">
                                <img src="<?= base_url('assets/images/medal.png');?>"  class="plan-Comparison-image">
                            </div>
                        </div>
                        <ul> <?php $base = $charge(' Startup'); $bmin = $min(' Startup');?>
                            <li class="mt-1 rounded-pill" style="background: #632583;; color: #fff; border-radius: 5px; padding: 5px; line-height: initial">Upto 20% off</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= ($base->docket??'NA');?></li>
                            <li> <?= ($base->fsc??'NA');?>%</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= ($bmin->amount??'NA')?></li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= (explode(',',(string)($base->oda??''))[0]?:'NA');?>/Kg</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= (explode(',',(string)($base->abc??''))[1]??'NA');?></li>
                            <li>1 Ecommerce Channel</li>
                            <li><i class="fa-solid fa-circle-check"></i></li>
                            <li>Chat & Email Support</li>
                            <li><i class="fa-solid fa-circle-check"></i></li>
                            <li>1</li>
                            <li>5 Ton/Month</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-2">
                    <div class="wrapper_plans">
                        <div class="plan_header standard " style="background: #4656A3">
                            <h3>SME</h3>                            
                            <div class="text-center">
                                <img src="<?= base_url('assets/images/trophy.png');?>"  class="plan-Comparison-image">
                            </div>
                        </div>
                        <?php $base = $charge(' Small Business'); $bmin = $min(' Small Business');?>
                        <ul>
                            <li class="mt-1 rounded-pill" style="background: #4656A3;; color: #fff; border-radius: 5px; padding: 5px; line-height: initial"> Upto 30% off</li>
                           <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= ($base->docket??'NA');?></li>
                            <li> <?= ($base->fsc??'NA');?>%</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= ($bmin->amount??'NA')?></li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= (explode(',',(string)($base->oda??''))[0]?:'NA');?>/Kg</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= (explode(',',(string)($base->abc??''))[1]??'NA');?></li>
                            <li>2-3 Ecomm. Channel</li>
                            <li><i class="fa-solid fa-circle-check"></i></li>
                            <li>Chat & Email Support</li>
                            <li><i class="fa-solid fa-circle-check"></i></li>
                            <li>2-5</li>
                            <li>15 Ton/Month</li>
                        </ul>

                    </div>
                </div>

                <div class="col-lg-2">
                    <div class="wrapper_plans">
                        <div class="plan_header standard " style="background: #BC3C43">
                            <h3>Enterprise</h3>                            
                            <div class="text-center">
                                <img src="<?= base_url('assets/images/crown.png');?>"  class="plan-Comparison-image">
                            </div>
                        </div>
                        <?php $base = $charge(' Enterprise'); $bmin = $min(' Enterprise');?>
                        <ul>
                            <li class="mt-1 rounded-pill" style="background: #BC3C43;; color: #fff; border-radius: 5px; padding: 5px; line-height: initial"> Upto 40% Off</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= ($base->docket??'NA');?></li>
                            <li> <?= ($base->fsc??'NA');?>%</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= ($bmin->amount??'NA')?></li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= (explode(',',(string)($base->oda??''))[0]?:'NA');?>/Kg</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> <?= (explode(',',(string)($base->abc??''))[1]??'NA');?></li>
                            
                            <li>Customized Integrations</li>
                            <li><i class="fa-solid fa-circle-check"></i></li>
                            <li>Dedicated Key Manager</li>
                            <li><i class="fa-solid fa-circle-check"></i></li>
                            <li>Unlimited</li>
                            <li>30 Ton/Month</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
                 </section>
                
    <section class="mobile_version plan_comparision my-5">
                    <div class="glass_plan_comparision">
            <div class="row">
                <div class="col-6">
                    <div class="Comparison-all">
                        <div class="plan_header ">
                            <h2>Comprehensive Plan <br> Comparison</h2>
                        </div>
                        <ul>
                            <li>Base Rate</li>
                            <li>Docket Charge</li>
                            <li>Fuel</li>
                            <li>Min Charge</li>
                            <li>ODA</li>
                            <li>Appointment Deliveries</li>
                            <li>Integrations</li>
                            <li>Whatsapp Updates</li>
                            <li>Priority Support</li>
                            <li>Free NDR Call Setup</li>
                            <li>Additional Users</li>
                            <li>Plan Amount will be Refund on</li>
                        </ul>

                    </div>
                </div>
                <div class="col-6">
                    <div class="wrapper_plans">
                        <div class="plan_header standard">
                            <h3>Basic Plan</h3>
                            <div class="text-center">
                                <img src="<?= base_url('assets/images/1.png');?>"  class="plan-Comparison-image">
                            </div>
                        </div>
                        <ul>
                            <li class="mt-1 rounded-pill" style="background: #546CFF; color: #fff; border-radius: 5px; padding: 5px; line-height: initial"> Standard</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 100</li>
                            <li> 20%</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 350</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 4/Kg</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 700</li>
                            <li><i class="fa-solid fa-circle-xmark"></i></li>
                            <li><i class="fa-solid fa-circle-xmark"></i></li>
                            <li><i class="fa-solid fa-circle-xmark"></i></li>
                            <li><i class="fa-solid fa-circle-xmark"></i></li>
                            <li><i class="fa-solid fa-circle-xmark"></i></li>
                            <li>--</li>
                        </ul>
                    </div>
                </div>
                <div class="col-6">
                    <div class="Comparison-all">
                        <div class="plan_header ">
                            <h2>Comprehensive Plan <br> Comparison</h2>
                        </div>
                        <ul>
                            <li>Base Rate</li>
                            <li>Docket Charge</li>
                            <li>Fuel</li>
                            <li>Min Charge</li>
                            <li>ODA</li>
                            <li>Appointment Deliveries</li>
                            <li>Integrations</li>
                            <li>Whatsapp Updates</li>
                            <li>Priority Support</li>
                            <li>Free NDR Call Setup</li>
                            <li>Additional Users</li>
                            <li>Plan Amount will be Refund on</li>
                        </ul>
                    </div>
                </div>
                <div class="col-6">
                    <div class="wrapper_plans">
                        <div class="plan_header standard " style="background: #632583">
                            <h3>Startup</h3>                            
                            <div class="text-center">
                                <img src="<?= base_url('assets/images/medal.png');?>"  class="plan-Comparison-image">
                            </div>
                        </div>
                        <ul>
                            <li class="mt-1 rounded-pill" style="background: #632583;; color: #fff; border-radius: 5px; padding: 5px; line-height: initial">Upto 20% off</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 70</li>
                            <li> 18%</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 325</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 3.5/Kg</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 650</li>
                            <li>1 Ecommerce Channel</li>
                            <li><i class="fa-solid fa-circle-check"></i></li>
                            <li>Chat &amp; Email Support</li>
                            <li><i class="fa-solid fa-circle-check"></i></li>
                            <li>1</li>
                            <li>5 Ton/Month</li>
                        </ul>
                    </div>
                </div>
                <div class="col-6">
                    <div class="Comparison-all">
                        <div class="plan_header ">
                            <h2>Comprehensive Plan <br> Comparison</h2>
                        </div>
                        <ul>
                            <li>Base Rate</li>
                            <li>Docket Charge</li>
                            <li>Fuel</li>
                            <li>Min Charge</li>
                            <li>ODA</li>
                            <li>Appointment Deliveries</li>
                            <li>Integrations</li>
                            <li>Whatsapp Updates</li>
                            <li>Priority Support</li>
                            <li>Free NDR Call Setup</li>
                            <li>Additional Users</li>
                            <li>Plan Amount will be Refund on </li>
                        </ul>
                    </div>
                </div>
                <div class="col-6">
                    <div class="wrapper_plans">
                        <div class="plan_header standard " style="background: #4656A3">
                            <h3>SME</h3>                            
                            <div class="text-center">
                                <img src="<?= base_url('assets/images/trophy.png');?>"  class="plan-Comparison-image">
                            </div>
                        </div>
                        <ul>
                            <li class="mt-1 rounded-pill" style="background: #4656A3;; color: #fff; border-radius: 5px; padding: 5px; line-height: initial"> Upto 30% off</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 60</li>
                            <li> 15%</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 300</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 3/Kg</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 600</li>
                            <li>2-3 Ecomm. Channel</li>
                            <li><i class="fa-solid fa-circle-check"></i></li>
                            <li>Chat &amp; Email Support</li>
                            <li><i class="fa-solid fa-circle-check"></i></li>
                            <li>2-5</li>
                            <li>15 Ton/Month</li>
                        </ul>
                    </div>
                </div>
                <div class="col-6">
                    <div class="Comparison-all">
                        <div class="plan_header ">
                            <h2>Comprehensive Plan <br> Comparison</h2>
                        </div>
                        <ul>
                            <li>Base Rate</li>
                            <li>Docket Charge</li>
                            <li>Fuel</li>
                            <li>Min Charge</li>
                            <li>ODA</li>
                            <li>Appointment Deliveries</li>
                            <li>Integrations</li>
                            <li>Whatsapp Updates</li>
                            <li>Priority Support</li>
                            <li>Free NDR Call Setup</li>
                            <li>Additional Users</li>
                            <li>Plan Amount will be Refund on </li>
                        </ul>

                    </div>
                </div>
                <div class="col-6">
                    <div class="wrapper_plans">
                        <div class="plan_header standard " style="background: #BC3C43">
                            <h3>Enterprise</h3>                            
                            <div class="text-center">
                                <img src="<?= base_url('assets/images/crown.png');?>"  class="plan-Comparison-image">
                            </div>
                        </div>
                        <ul>
                            <li class="mt-1 rounded-pill" style="background: #BC3C43;; color: #fff; border-radius: 5px; padding: 5px; line-height: initial"> Upto 40% Off</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 50</li>
                            <li> 12%</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 275</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 2.5/Kg</li>
                            <li> <small><i class="fa-solid fa-indian-rupee-sign"></i></small> 500</li>
                            <li>Customized Integrations</li>
                            <li><i class="fa-solid fa-circle-check"></i></li>
                            <li>Dedicated Key Manager</li>
                            <li><i class="fa-solid fa-circle-check"></i></li>
                            <li>Unlimited</li>
                            <li>30 Ton/Month</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
                    
</div> 
    <div class="modal fade none-border" id="plan" style="background: rgb(0 0 0 / 51%);">
          <div class="modal-dialog modal-md">
              <div class="modal-content" id="cmsg">
              </div> 
         </div>
    </div>
    <div class="modal fade none-border show" id="success" style="background: rgb(0 0 0 / 51%);">
        <div class="modal-dialog modal-md" id="success-body">
            <div class="modal-content">
              <div class="modal-header"><h4 class="modal-title"><strong>Status</strong></h4>
              </div>             
               <div class="modal-body">
                 <div class="row">
                    <div class="col-lg-12">     
                        <div class="form-group text-center" id="istatus"></div>
                    </div>                       
                  </div>    
               </div>
               <div class="modal-footer" id="ifstatus"> </div>            
            </div>
        </div>
    </div>
    <script>         
       function confirm(plan){ 
            $.ajax({ 
                url:"<?= site_url('plans/plan_request') ?>", 
                method:"POST",  
                data: {[csrfName]: csrfHash,plan:plan},
                beforeSend: function() { $('#loader').css('display', 'block'); }, 
                success:function(data){
                    $('#loader').css('display', 'none'); 
                    $("#plan").modal('show');
                     document.getElementById("cmsg").innerHTML= data;
                }
            });  
       }
</script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
      var SITEURL = "<?php echo base_url() ?>";
      $('body').on('click', '.buy_now', function(e){          
        var plan = document.getElementById("plan1").value;
        var totalAmount = document.getElementById("amount").value;
        var coupon = document.getElementById("coupon").value;
        var buy = $('input[name=buy]:checked').val();
        if(buy==='Wallet'){
             $.ajax({
                type: "POST",
                url:"<?= site_url('plans/add') ?>",   
                data: {[csrfName]: csrfHash,amount:totalAmount,plan:plan,coupon:coupon},
                async: false,
                beforeSend: function() { $('#loader').css('display', 'block'); }, 
                success:function(data) {
                     $('#loader').css('display', 'none');
                     $("#plan").modal('hide');
                     $('#success').modal('show');                    
                     document.getElementById("istatus").innerHTML= data;                     
                 }               
             });   
        }
        else{
            var amt =  parseFloat(totalAmount) + parseFloat(totalAmount*<?= $user->gstpercentage;?>/100);
            var tAmount = amt;   
            var per = coupon.replace(/[A-Za-z$-%]/g, "");
             
            if(isNumeric(per) && coupon.includes("<?= $wconfig->plan;?>",) && coupon.includes("%") && per<=50){  tAmount = amt-amt*per/100;  }
            $.ajax({ 
               url:"<?= site_url('plans/order_request') ?>",   
               method:"POST",  
               data: {[csrfName]: csrfHash,amount:amt,coupon:coupon}, 
               success:function(data){
               var options = {
                "key": "<?= $wconfig->razar_key;?>",
                "amount": tAmount*100, // 2000 paise = INR 20
                "name": "<?= $wconfig->company;?>",
                "order_id": data,
                "description": " Subscription Of "+plan+" Plan",
                "image": "<?= base_url('uploads/profile/').$wconfig->logo;?>",
                "handler": function (response){
                  $.ajax({
                    url: SITEURL+'plans/pay',
                    type: 'post',
                    dataType: 'json',
                    data: { [csrfName]: csrfHash,razorpay_payment_id: response.razorpay_payment_id , amount : totalAmount ,razorpay_order_id : response.razorpay_order_id,plan:plan,coupon:coupon }, 
                    success: function (data) { 
                       $('#loader').css('display', 'none');
                         $("#plan").modal('hide');
                       $('#success').modal('show');
                       document.getElementById("istatus").innerHTML= data;     
                   }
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
      
      function coupon_check(){
        var coupan = document.getElementById("coupon").value;    
        var totalAmount = document.getElementById("amount").value;
        var per = coupan.replace(/[A-Za-z$-%]/g, "");
        
        if(isNumeric(per) && coupan.includes("<?= $wconfig->plan;?>",) && coupan.includes("%")  && per<=50){
            var newAmt = totalAmount-totalAmount*per/100; 
             document.getElementById("error3").innerHTML= '<font style="color: green;">Coupon Code is successfully Applied</font><p> Plan amount : <span style="text-decoration: line-through;"> <i class="fa fa-inr"></i> '+totalAmount+'</span> <i class="fa fa-inr"></i> '+newAmt+' + GST </p>'; 
        }
        else if(coupan===''){ document.getElementById("error3").innerHTML = "";}
        else { document.getElementById("error3").innerHTML = "Invalid Coupon Code";}
      }
      

function isNumeric(value) {
    return /^\d+$/.test(value);
}
   </script>
<script>$(document).ajaxComplete(function(event,xhr){var token=xhr.getResponseHeader("X-CSRF-Token");if(token){csrfHash=token;$("input[name="+csrfName+"]").val(token);}});</script>
