<style>
    .weight-reconciliation-tabs .nav-link.active {
        background: linear-gradient(90deg, #7939CC 0%, #4656A3 100%);
        box-shadow: 0px 4px 4px 0px rgba(121, 57, 204, 0.20);
    }
    thead, tbody, tfoot, tr, td, th {
       white-space: normal;
    }
    .btn{  min-width: fit-content}
    .btn-md{ min-width: fit-content;background: linear-gradient(180deg, #179707 0%, #1aa053 100%); box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.25);}
</style>
<div class="content-inner hlo container-fluid pb-0" id="page_layout">
   <div class="d-flex justify-content-between align-items-center my-5 gap-3">
    <div class="d-flex flex-column">
        <h3><?= $page_title;?></h3>
    </div>  
    
</div>
<div class="row"> 
        <div class="col-sm-12 col-lg-12">
            <div class="card">
        <div class="card-body" style="padding: 0">
        <div class="tab-content" id="pills-tabContent-2">
            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                <div class="card-body">
                    <div class="table-responsive border rounded">
                        <table class="table">
                           <thead>
                           <tr>
                           <th width="8%"><input type="checkbox" name="select-all" id="select-all" /> </th>
                            <th width="13%">AWB NO.</th>
                            <th width="18%">Manifested Date</th>      
                            <th class="text-center">Pickup & Delivery Address</th> 
                            <th>Box</th>
                         </tr>
                       </thead>
                       <tbody>
                       <?php foreach ($b2c as $b2c){?>
                        <tr>
                            <td><input type="checkbox" name="waybill" class="mani" id="waybill" value="<?= $b2c->waybill;?>"></td>
                            <td><?= $b2c->waybill;?></td>
                            <td><?= date('d M, Y',strtotime($b2c->date));?></td>
                            <td class="text-center text-bold">
                                <div><?= $origin($b2c->pickup);?></div>
                                <div><i class="fa fa-road"></i></div>
                                <div> <?= $b2c->name,'<br>'.$b2c->state.'-'.$b2c->pin;?> </div>
                            </td> 
                                 <td>
                                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                                                    <path d="M14.9591 3.95207C14.9591 4.38408 14.7278 4.77608 14.3609 4.97609L12.9732 5.7281L11.7928 6.36011L9.34422 7.68813C9.08103 7.83213 8.7939 7.90414 8.4988 7.90414C8.2037 7.90414 7.91658 7.83213 7.65338 7.68813L2.63668 4.97609C2.2698 4.77608 2.03851 4.38408 2.03851 3.95207C2.03851 3.52006 2.2698 3.12805 2.63668 2.92805L4.20789 2.08004L5.46007 1.40002L7.65338 0.216004C8.17978 -0.0720012 8.81783 -0.0720012 9.34422 0.216004L14.3609 2.92805C14.7278 3.12805 14.9591 3.52006 14.9591 3.95207ZM6.82471 8.63055L2.15894 6.28651C1.80003 6.1025 1.3853 6.12651 1.04235 6.33451C0.699392 6.54251 0.5 6.91052 0.5 7.31053V11.7346C0.5 12.5026 0.922711 13.1906 1.60862 13.5346L6.27439 15.8707C6.4339 15.9507 6.60937 15.9907 6.78483 15.9907C6.9922 15.9907 7.19957 15.9347 7.38301 15.8147C7.72596 15.6067 7.92535 15.2387 7.92535 14.8387V10.4146C7.93333 9.66257 7.51062 8.97456 6.82471 8.63055ZM16.5 7.32013V11.7442C16.5 12.5042 16.0781 13.1922 15.3922 13.5362L10.7264 15.8803C10.5511 15.9676 10.3563 16.0084 10.1608 15.9986C9.9653 15.9888 9.77557 15.9287 9.60981 15.8243C9.27484 15.6163 9.06747 15.2483 9.06747 14.8483V10.4322C9.06747 9.66417 9.49018 8.97615 10.1761 8.63215L11.8909 7.77613L13.0872 7.17612L14.8419 6.29611C15.2008 6.11211 15.6155 6.12811 15.9585 6.34411C16.2934 6.55211 16.5 6.92012 16.5 7.32013Z" fill="url(#paint0_linear_1542_7931)"/>
                                                    <path d="M12.4528 5.92768L11.2724 6.55969L3.6875 2.27962L4.93968 1.59961L12.2613 5.74368C12.3411 5.79168 12.4049 5.85568 12.4528 5.92768ZM12.5636 7.37491V9.19094C12.5636 9.51895 12.2925 9.79095 11.9655 9.79095C11.6384 9.79095 11.3673 9.51895 11.3673 9.19094V7.97492L12.5636 7.37491Z" fill="white"/>
                                                    <defs>
                                                        <linearGradient id="paint0_linear_1542_7931" x1="8.5" y1="0" x2="8.5" y2="16" gradientUnits="userSpaceOnUse">
                                                        <stop stop-color="#7939CC"/>
                                                        <stop offset="1" stop-color="#000088"/>
                                                        </linearGradient>
                                                    </defs>
                                                    </svg> 
                                <?= $b2c->quantity;?></td>
                        </tr> 
                        <?php }?>
                    </tbody>
                </table>
                <p class="pagination"><?php echo $links; ?></p>
            </div> 
                </div>
            </div>
        </div>
        </div>
    </div> 
</div>
</div>
      
      <div class="content-area-footer" id="footer">
            <div class="row">
                <div   class="col-lg-6 text-left">
                    <label  class="checked">
                        <i class="fa fa-minus-square-o red" style="font-size: 18px" onClick="minus(this)"></i>
                    </label>
                </div>
                <div class="col-lg-6">
                     <span class="red" id="al"> &nbsp; All Orders Selected </span>
                    <button class="btn btn-danger rounded-pill mr-1" id="pack" onclick="bulk_slip()"><i class="fa fa-print"></i> Packaging Slip</button> 
                </div> 
            </div>
       </div>
      <div id="slip_bulk" ></div>
     

      <script>
         function bulk_slip(){
             var fav = [];
             $.each($("input[name='waybill']:checked"), function(){  
               fav.push($(this).val());});
               $.ajax({  
                    url:"<?php echo base_url() ?>index.php/all/bulk_slip",     
                     method:"POST",  
                     data:{[csrfName]: csrfHash,waybill:fav}, 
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