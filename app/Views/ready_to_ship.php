
<div class="content-inner hlo container-fluid pb-0" id="page_layout">
    <div class="d-flex justify-content-between align-items-center my-5 gap-3">
        <div class="d-flex flex-column">
            <h3><?= $page_title;?></h3>
        </div>
    </div>       
        
        <div class="card">
             <div class="card-body" style="min-height:400px">
             <div class="table-responsive border rounded">
            <table class="table">
                <thead>
                    <tr>
                        <th>Service Name</th>
                        <th>No. of Boxes </th>                       
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                
            
            <?php foreach($b2b as $row){

                    $info = $b2b_info($row->service_id);
                
                    if(strpos($row->panel, 'Delhivery')!==false) {$pp='Delhivery';}
                    else if(strpos($row->panel, 'Bluedart')!==false) {$pp='Bluedart';}
                    else {$pp = $row->panel;}
                ?>
                <tr>
                
                    <td>
                        <b><?= htmlspecialchars(is_object($info['service_name']) ? $info['service_name']->name : $info['service_name']); ?></b>
                    </td>
                
                    <td><?= $info['num']; ?></td>
                
                    <td>
                        <a href="<?= base_url("all/getslip/{$row->panel}");?>" 
                           clt Slip
                        </a>
                
                        <?php // if($pp=='Delhivery'){?>
                            <a class="btn btn-warning rounded-pill mr-1" 
                               href="<?= base_url("order/bulk_slip/{$row->panel}");?>">
                               <i class="fa fa-print"></i> Bulk Label
                            </a> 
                        <?php //} ?>
                      
                    </td>
                
                </tr> 
                <?php } ?>
            
            
                </tbody>
            </table>
             </div>
             </div>
         </div>
    </div> 
     <div id="slip_bulk" ></div>
    <script>
           function bulk_slip(section,ship){
               $.ajax({  
                     url:"<?php echo base_url() ?>index.php/all/bulk_slip_both",   
                     method:"POST",  
                     data:{[csrfName]: csrfHash,section:section,ship:ship}, 
                     beforeSend: function() {
                        $('#loader').css('display', 'block');
                      },
                     success:function(data){  
                         $('#loader').css('display', 'none'); 
                         $('#footer').css('display', 'none');
                         $('#slip_bulk').html(data);
                         var el ='slip_bulk';
                         var restorepage = $('body').html();
                         var printcontent = $('#' + el).clone();
                         $('body').empty().html(printcontent);
                         setTimeout(function () { // wait until all resources loaded 
                          window.print();
                          $('body').html(restorepage); 
                         }, 750);                       
                     }                       
                });   
            }
      </script>
   