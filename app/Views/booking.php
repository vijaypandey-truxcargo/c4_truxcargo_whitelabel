<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3>Booking</h3>
        </div>
        <div>
            <a href="<?= base_url('shop/')?>">
            <button class="btn btn-success btn-appoint rounded-pill mt-2" >
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path
                        d="M6 2L3 6V20C3 20.5304 3.21071 21.0391 3.58579 21.4142C3.96086 21.7893 4.46957 22 5 22H19C19.5304 22 20.0391 21.7893 20.4142 21.4142C20.7893 21.0391 21 20.5304 21 20V6L18 2H6Z"
                        stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M3 6H21" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                        d="M16 10C16 11.0609 15.5786 12.0783 14.8284 12.8284C14.0783 13.5786 13.0609 14 12 14C10.9391 14 9.92172 13.5786 9.17157 12.8284C8.42143 12.0783 8 11.0609 8 10"
                        stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg> Shop Now</button>
            </a>
        </div>
    </div>
        <div class="card"> 
          <div class="card-body">    
              <div class="table-responsive border rounded"> 
                  <table class="table">
                    <thead>
                      <tr>
                          <th>Date</th>
                          <th> Order</th>
                          <th> Amount</th>
                          <th> Shipping Address</th>
                          <th> Payment Method</th>
                          <th> Status</th> 
                          <th> Tracking ID</th> 
                      </tr>
                    </thead>
                    <tbody id="result">
                    <?php  foreach ($code as $key): ?>
                      <tr class="active">                          
                          <td width="20%"><i class="fa-solid fa-calendar-days"></i>  &nbsp; <?= date('d M, Y',strtotime($key->date)); ?></td>
                          <td><?= $key->qty; ?> Tap Roll</td>
                          <td><?= number_format($key->amount,2);?></td>
                          <td><b><?= $key->name;?></b>, <?= $key->phone;?><br><?= $key->address;?> <?= $key->city;?><br><?= $key->state;?>-<?= $key->pincode;?></td>
                          <td><?= $key->pay;?></td>
                          <td><?= $key->cstatus;?></td>
                          <td><a href="https://truxcargo.com/tracking_details/<?= $key->awb;?>" target="_blank"><?= $key->awb;?></a></td>

                      </tr>
                    <?php endforeach;?>
                    </tbody>
                  </table>
                  <p class="pagination" id="pagination"><?php echo $links; ?></p>
              </div> 
          </div>  
        </div>
       </div>     
   