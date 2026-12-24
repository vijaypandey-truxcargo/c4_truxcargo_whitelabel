<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $page_title;?></h3>
        </div>
    </div> 
    <div class="row">
        <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
         <div class="table-responsive border rounded">
            <table class="table">
           <thead>
              <tr>
                <th>Drafted Date.</th>
                <th>Product</th>
                <th>Box</th>
                <th> Mode</th>
                <th width="20%">Pickup Point</th>
                <th width="20%">Destination</th>
                <th>Status</th>
              </tr>
             </thead>
             <tbody>
                 <?php  foreach ($order as $key){
                     $qty =0; $count = explode(',',$key->count);
                     foreach ($count as $count){$qty = $qty + $count;}
                     $point = $pickup($key->pickup); 
                if($point){     ?>
                <tr>
                    <td><?= date('d M, Y',strtotime($key->date));?></td>
                    <td><?= $key->description;?></td>
                    <td><?= $qty;?></td>
                    <td><?= $key->mode;?></td>
                    <td><?= $point->nickname;?><br> <?= $point->address;?>- <?= $point->pincode;?> </td>
                    <td><?= $key->address;?>- <?= $key->pincode2;?> </td>
                    <td><a href="<?= base_url("shipment/index/{$key->id}");?>" class="btn btn-primary btn-dispute rounded-pill">Ship Now</a></td>
                </tr>
                 <?php } }?>
             </tbody>
           </table>
         </div>    
        <p class="pagination"><?php echo $links; ?></p>      
            </div>
         </div>
        </div>
      </div>  
    </div> 
    	 