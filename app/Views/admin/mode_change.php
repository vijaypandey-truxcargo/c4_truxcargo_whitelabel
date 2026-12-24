<style>.Active{background: green} .Expire{background: red}</style>
<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"><?= $page_title;?></h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table">
          <?= form_open('admin/weight/mode_change');?>
                 <div class="col-lg-3"> 
                 <p class="input-group">
                      <input type="text" class="form-control" id="lrn" name="lrn" value="<?= $this->session->userdata('lrn');?>" placeholder="Search by LR/AWB NO.">
                  </p>
                </div>              
                           
               <div class="col-lg-3">
                   <p class="input-group">
                      <select class="form-control" name="plan">
                          <option value="All" <?php if($this->session->userdata('plan')=='All'){echo 'selected="selected"';}?>>All Type </option>
                          <option value="B2B" <?php if($this->session->userdata('plan')=='B2B'){echo 'selected="selected"';}?>>B2B</option>
                          <option value="B2C" <?php if($this->session->userdata('plan')=='B2C'){echo 'selected="selected"';}?>>B2C</option>
                       </select>                     
                  </p>
                </div> 
               
                <div class="col-lg-3">
                  <p class="input-group">  
                      <select class="form-control" name="date" id="date" onchange="dateSearch()">
                          <option value="All" <?php if($this->session->userdata('date')=='All'){echo 'selected="selected"';}?>>All</option>
                          <option value="Today" <?php if($this->session->userdata('date')=='Today'){echo 'selected="selected"';}?>>Today</option>
                          <option value="Yesterday" <?php if($this->session->userdata('date')=='Yesterday'){echo 'selected="selected"';}?>>Yesterday</option>
                          <option value="7 Days" <?php if($this->session->userdata('date')=='7 Days'){echo 'selected="selected"';}?>>Last 7 Days</option>
                          <option value="30 Days" <?php if($this->session->userdata('date')=='30 Days'){echo 'selected="selected"';}?>>Last 30 Days</option>
                          <option value="This Month" <?php if($this->session->userdata('date')=='This Month'){echo 'selected="selected"';}?>>This Month</option>
                          <option value="Last Month" <?php if($this->session->userdata('date')=='Last Month'){echo 'selected="selected"';}?>>Last Month</option>
                          <option value="Custom Range" <?php if($this->session->userdata('date')=='Custom Range'){echo 'selected="selected"';}?>>Custom Range</option>
                      </select>                     
                  </p>
                  </div> 
                      
                   <div class="col-lg-3" id="show" style="display:<?php if($this->session->userdata('date1')){echo 'block';} else {echo 'none';}?>">
                     <p class="input-group">
                      <input type="date" name="date1" class="form-control" value="<?= $this->session->userdata('date1');?>">        
                     </p>
                  </div>
                  <div class="col-lg-3" id="show1" style="display:<?php if($this->session->userdata('date2')){echo 'block';} else {echo 'none';}?>">
                    <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= $this->session->userdata('date2');?>">        
                     </p>
                  </div>
                          
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-primary">        
                  </p>                  
                  </div> 
                <?= form_close();?>
             
                     
                <table class="table table-responsive" style="margin-top: 40px; width: 100%; max-width: 100%"  id="example">
                  <thead>
                      <tr>
                          <th> LR</th>    
                          <th>Date </th>
                          <th>MOP</th>                          
                          <th>TYPE</th>
                          <th>Change By</th>  
                      </tr>
                  </thead>
                  <tbody>
               <?php  
              foreach ($code as $key){ ?>
                <tr>
                     <td><?= $key->lr;?></td> 
                     <td><?= date('d M, Y',strtotime($key->date));?></td>
                    <td><?= $key->mode;?></td>
                     <td><?= $key->type;?></td>
                      <td><?= $key->add_by;?></td>
                </tr>  
               <?php }?>
                  </tbody>
              </table>
               <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>
         
  <script>
 function dateSearch(){
     $('#apply').css('display', 'block');
     var opt = $("#date option:selected").val();
      if(opt==='Custom Range'){$('#show').css('display', 'block'); $('#show1').css('display', 'block');}
      else {$('#show').css('display', 'none'); $('#show1').css('display', 'none');}
 }
 </script>
  