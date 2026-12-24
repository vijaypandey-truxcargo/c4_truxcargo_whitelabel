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
            <h3>Upcoming COD Remittance</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12 col-lg-6">
            <ul class="nav nav-pills mb-3  weight-reconciliation-tabs gap-5" id="pills-tab" role="tablist">
                <li class="nav-item">
                     <a class="nav-link " href="<?= base_url('remittance/');?>">Processed</a>               
                </li>
                 <?php if($pro>0){ ?>
                 <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('remittance/cod_processing/');?>">Processing</a>
                </li>
                 <?php }?>
                <li class="nav-item">
                    <a class="nav-link active" href="<?= base_url('remittance/cod_upcoming/');?>">Upcoming</a>
                </li>
            </ul>
        </div>
        <div class="col-sm-12 col-lg-6">
            <div class="row justify-content-end">
                    <div class="col-lg-9">                   
                        <div class="form-group text-end ">
                            <button class="btn btn-success lh-lg" type="submit" style="background: linear-gradient(90deg, #10A81B 0%, #06420B 100%);">Collection: <svg
                                    width="17" height="16" viewBox="0 0 17 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect x="0.75" y="0.25" width="15.5" height="15.5" rx="0.75" stroke="white"
                                        stroke-width="0.5" />
                                    <path
                                        d="M11.275 5.5C11.3993 5.5 11.5 5.41605 11.5 5.3125V4.6875C11.5 4.58395 11.3993 4.5 11.275 4.5H5.725C5.60074 4.5 5.5 4.58395 5.5 4.6875V5.38669C5.5 5.49023 5.60074 5.57419 5.725 5.57419H7.324C7.83602 5.57419 8.22889 5.72978 8.46719 6H5.725C5.60074 6 5.5 6.08395 5.5 6.1875V6.8125C5.5 6.91605 5.60074 7 5.725 7H8.70169C8.58513 7.56384 8.08368 7.91613 7.3 7.91613H5.725C5.60074 7.91613 5.5 8.00008 5.5 8.10362V8.93194C5.5 8.98427 5.52625 9.03422 5.57239 9.06972L8.66712 11.4503C8.70868 11.4822 8.76317 11.5 8.81972 11.5H10.3678C10.5726 11.5 10.6709 11.2905 10.5204 11.1747L7.69133 8.99853C9.12569 8.96197 10.1503 8.16423 10.2848 7H11.275C11.3993 7 11.5 6.91605 11.5 6.8125V6.1875C11.5 6.08395 11.3993 6 11.275 6H10.1746C10.1092 5.81967 10.0193 5.65241 9.90734 5.5H11.275Z"
                                        fill="white" />
                                </svg>
                                <span> <?= number_format($total,2);?></span> </button>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group text-end ">
                             <?= form_open('remittance/upcoming_report',['target'=>'_blank'])?>
                               <input type="hidden" name="type" value="cod">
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
                                </svg>
                               </button>
                             <?= form_close();?> 
                        </div>
                    </div>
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
                                             <th>LR/AWB No</th> 
                                             <th>Manifested Date</th>
                                             <th>Delivered Date</th> 
                                             <th>COD Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php  foreach ($order as $key):?>
                                      <tr class="active"> 
                                          <td><a href="<?= base_url("{$key['page']}/track/{$key['id']}");?>"><?= $key['waybill']; ?></a></td>
                                          <td><?= $key['date']; ?> </td>
                                          <td><?= $key['ddate']; ?> </td>
                                           <td><i class="fa fa-inr"></i> <?= number_format($key['amount'],2); ?> </td>
                                      </tr>
                                    <?php endforeach;?>                                       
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