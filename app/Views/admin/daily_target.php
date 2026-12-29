
<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"> <?= $page_title; ?> </h3>
         <?php  echo anchor('admin/sales/add_daily_target','Add Target',['class'=>'btn btn-primary pull-right']); ?>
             <div class="clearfix"></div>
   
        <div class="bs-example4" data-example-id="contextual-table" >
              <table class="table table-responsive" id="example12">
                  <thead>
                      <tr>
                           <th>Date</th>
                          <th>Target</th>
                      </tr>
                  </thead>
                  <tbody>
                 <?php  foreach ($code as $key):  ?>
                      <tr class="active">
                          <td><?= date('d M Y',strtotime($key->date)); ?></td> 
                          <td><?= $key->ton; ?> Ton</td>                          
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
              <div><?php echo $links; ?></div>
          </div>
        </div>
  
<script>$(function(){ $('select[name="userid"], select[name="login_id"]').each(function(){ if (!$(this).hasClass('select2-hidden-accessible')) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
