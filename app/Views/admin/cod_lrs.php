<style> #example_paginate {  display: block; }</style> 
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title?></h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">  
                <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example">
                  <thead>
                      <tr>
                          <th>S.No</th>
                          <th> UserId</th> 
                          <th>LR</th>
                          <th> Manifested Date</th>
                          <th> Delivered Date</th>                         
                          <th> Mode</th>
                      </tr>
                  </thead>
                  <tbody>
               <?php  
               $count =0;
               foreach ($order as $order){   $count++; ?>
                      <tr class="">
                          <th><?= $count;?></th>
                          <td><?= $user($order['login_id']);?></td>
                           <td><?= $order['waybill']; ?> </td>
                           <td><?= date('d M, Y', strtotime($order['date']));?></td>
                          <td><?= $order['ddate']; ?> </td>
                           <td><?= $order['mode']; ?> </td>
                       </tr>   
               <?php }?>
                  </tbody>
                  
              </table>
            </div>
           
        </div>
        <div id="report_order" style="display: none"></div> 
        <div class="modal fade none-border" id="reply">
    <div class="modal-dialog">
        <div class="modal-content" id="reply1"> 
        </div>
    </div>
</div> 
   
 
 
<script>$(function(){ if($.fn.select2) $('select[name="login_id"],select[name="userid"]').each(function(){ if(!$(this).hasClass("select2-hidden-accessible")) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
