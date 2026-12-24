
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title;?></h3>
             <?php echo anchor('admin/cod/','Back',['class'=>'btn btn-primary pull-right']);?>
  	  <div class="clearfix"></div>
           <div class="bs-example4" data-example-id="contextual-table">  
               <div class="col-lg-12">
                   <p class="text-right"><b><?= $info->username;?></b><br><?= $info->first;?> <?= $info->last;?></p>
              </div>
               <div class="clearfix"></div>
            <?= form_open("admin/cod/cod_info/{$info->id}");?>          
              <div class="col-lg-3">
                   <p class="input-group">
                       <input class="form-control" name="lr" placeholder="Search By LR No" type="text" value="<?= set_value('lr');?>">              
                  </p>
                </div> 
            <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
            <?= form_close()?>
            <div class="clearfix"></div>
            <div style="width:100% ; "> 
              <table class="table table-responsive" id="example" style="margin-top: 40px;width: 100%; max-width: 100%" >
                  <thead>
                      <tr>
                          <th>#</th>
                           <th>Date </th> 
                           <th>Amount</th> 
                           <th>Tracking No</th>
                          <th> Transaction ID</th>
                          <th> Transaction Copy</th>
                          <th>Remark</th>
                           <th>Status</th>
                        <!--   <th>Actual Amount </th>-->
                          <th>Accept By</th>
                        </tr>
                  </thead>
                  <tbody>
                       <?php 
               if(empty($count)){ $count =0;} else {$count=$count;}   foreach ($code as $key):   $count++;
                           ?>
                      <tr class="active">
                          <td><?= $count; ?></td>
                          <td><?= date('d-m-Y',strtotime($key->date));?></td>
                          <td><i class="fa fa-inr"></i> <?= $key->amount;?></td>
                          <td width="25%"><?= str_replace(',',', ',$key->lrnum);?></td>
                          <td><?= $key->transaction;?></td>
                          <td><a href="<?= base_url("uploads/{$key->image}")?>" target="_blank"><img src="<?= base_url("uploads/{$key->image}")?>" height="100"></a></td>
                          <td><?= $key->remark;?></td>
                          <td><span class="status <?= $key->status;?>"><?= $key->status;?></span></td>
                        <!--  <td><?= $amount($key->id);?></td>-->
                          <td><?= $key->add_by;?></td>
                      </tr>
                          <?php endforeach;?>
                  </tbody>
              </table>
               </div>
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
        
        <div id="report_order" style="display: none"></div>        
  <script>
 function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
 <script>
    function report(table){
      $.ajax({  
        url:"<?php echo base_url() ?>index.php/admin/weight/report",   
        method:"POST",  
        data:{[csrfName]: csrfHash,table:table},      
        success:function(data){  
            $('#report_order').html(data);                          
        }  
      });   
   }
</script>   