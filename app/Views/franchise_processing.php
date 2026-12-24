<style>
.weight-reconciliation-tabs .nav-link {
    padding: 14px 45px;
}
.weight-reconciliation-tabs .nav-link.active {
    background: linear-gradient(90deg, #7939CC 0%, #4656A3 100%);
    box-shadow: 0px 4px 4px 0px rgba(121, 57, 204, 0.20);
}
.cod-r-wrapper {
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    width: 100%
}
</style>
<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3>Processing Franchise Remittance</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12 col-lg-9">
            <ul class="nav nav-pills mb-3  weight-reconciliation-tabs gap-5" id="pills-tab" role="tablist">
                 <li class="nav-item">
                     <a class="nav-link" href="<?= base_url('remittance/franchise');?>">Processed</a>               
                </li>
                 <li class="nav-item">
                    <a class="nav-link active" href="<?= base_url('remittance/franchise_processing/');?>">Processing</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="<?= base_url('remittance/franchise_upcoming/');?>">Upcoming</a>
                </li>
            </ul>
        </div>
        <div class="col-sm-12 col-lg-3">
            <div class="form-group text-end ">
                              <?= form_open('remittance/export_report',['target'=>'_blank'])?>
                               <input type="hidden" name="condition" value="<?= $condition;?>">
                               <input type="hidden" name="table" value="remittance_franchise">
                               <button class="btn btn-danger lh-lg">Export <svg xmlns="http://www.w3.org/2000/svg" width="12"
                                    height="12" viewBox="0 0 12 12" fill="none">
                                    <g clip-path="url(#clip0_1250_3772)">
                                        <path
                                            d="M8.9663 5.46975C8.90555 5.3355 8.77205 5.25 8.62505 5.25H7.12505V0.375C7.12505 0.168 6.95705 0 6.75005 0H5.25005C5.04305 0 4.87505 0.168 4.87505 0.375V5.25H3.37505C3.22805 5.25 3.09455 5.33625 3.0338 5.46975C2.9723 5.604 2.9963 5.76075 3.09305 5.87175L5.71805 8.87175C5.7893 8.9535 5.89205 9 6.00005 9C6.10805 9 6.2108 8.95275 6.28205 8.87175L8.90705 5.87175C9.00455 5.7615 9.02705 5.604 8.9663 5.46975Z"
                                            fill="white"></path>
                                        <path
                                            d="M10.125 8.25V10.5H1.875V8.25H0.375V11.25C0.375 11.6648 0.711 12 1.125 12H10.875C11.2898 12 11.625 11.6648 11.625 11.25V8.25H10.125Z"
                                            fill="white"></path>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_1250_3772">
                                            <rect width="12" height="12" fill="white"></rect>
                                        </clipPath>
                                    </defs>
                                </svg> </button>
                             <?= form_close();?> 
                        </div>
        </div>        
         <div class="col-sm-12 col-lg-12">
            <div class="tab-content" id="pills-tabContent-2">
                <div class="tab-pane fade show active" id="pills-open" role="tabpanel" aria-labelledby="pills-home-tab">
                    <div class="card my-5">
                        <div class="card-body">
                            <div class="table-responsive border rounded">
                                <table class="table">
                                    <thead>
                                        <tr> 
                                            <th>Number</th>  
                                            <th>Settlement Date</th>
                                            <th>Estimated Amount </th>
                                            <th>Reports</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                     <?php   foreach ($remittance as $data): 
                                         $amount = $data->amount;
                                         if(!empty($amount)){?>
                                     <tr class="">
                                         <td><a style="color: #007bff;" href="<?= base_url("remittance/fshow/{$data->id}")?>" ><?= $data->prefix.$data->rnumber;?> </a></td>
                                         <td><?= date('d M, Y', strtotime("+1 days $data->due_date"));?></td>
                                         <td><i class="fa fa-inr"></i> <?= number_format($amount,2);?></td>
                                         <td><button class="btn btn-primary btn-sm" onclick="remittance(<?= $data->id;?>)"><i class="fa fa-download"></i></button></td> 
                                     </tr> 
                                         <?php  } endforeach;?>                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>                
            </div>
        </div>
    </div>
</div> 
 <script>
    function remittance(id){
      $.ajax({  
        url:"<?php echo base_url() ?>index.php/remittance/report_franchise",   
        method:"POST",  
        data:{[csrfName]: csrfHash,id:id}, 
        beforeSend: function() {
           $('#loader').css('display', 'block');
        },
        success:function(data){  
           $('#loader').css('display', 'none');
           $('#report_order').html(data);                          
        }  
      });   
   }
</script>    