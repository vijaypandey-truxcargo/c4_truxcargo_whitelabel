<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
            <h3 class="pull-left"> <?= $page_title; ?> </h3>
             <?= form_open('admin/sales/datewise_download',['target'=>'_blank'])?>
                  <input type="hidden" name="condition" value="<?= $condition;?>">
                  <input type="hidden" name="date1" value="<?= $this->session->userdata('date1');?>">
                  <input type="hidden" name="date2" value="<?= $this->session->userdata('date2');?>">
                  <button class="btn btn-default pull-right" style="margin-bottom: 12px" type="submit"><i class="fa fa-download"></i> All Data</button>
             <?= form_close();?>
             <div class="clearfix"></div>
            
        <div class="bs-example4" data-example-id="contextual-table" >
            
            <?= form_open('admin/sales/datewise');?>
             <?php if(in_array("Sales Head", $GLOBALS['permission'])) { $ui='id';?> 
               <div class="col-lg-3">
                    <p class="input-group">
                      <select class="form-control" name="userid">
                          <option value="All" <?php if($this->session->userdata('userid')=='All'){echo 'selected="selected"';}?>>All Emp</option>
                         <?php foreach ($emp as $emp){ $na= $user($emp->userid);
                         if($na!='NA'){?>
                          <option value="<?= $emp->userid;?>" <?php if($this->session->userdata('userid')==$emp->userid){echo 'selected="selected"';}?>><?= $na ;?> </option>
                         <?php } }?>
                      </select>   
                   </p>
                </div> 
             <?php }?>
                
                <div class="col-lg-3">
                  <p class="input-group">
                      <input type="date" name="date1" class="form-control" value="<?= $start = $this->session->userdata('date1');?>">        
                  </p>
                </div>
                <div class="col-lg-3">
                  <p class="input-group">
                      <input type="date" name="date2" class="form-control" value="<?= $end = $this->session->userdata('date2');?>">        
                  </p>
                </div>   
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Apply" class="btn btn-warning">        
                  </p>                  
                  </div> 
                <?= form_close();?> 
               
                <div style="width:95% ;overflow-x: scroll"> 
                    <table class="table table-responsive" id="example12">
                     <thead>
                      <tr>
                           <th>Emp</th> 
                           <th>Date</th>
                           <th>Target</th> 
                          <th>Tonnage</th>
                          <th>LR/AWB No</th>                          
                      </tr>
                  </thead>
                  <tbody>
                 <?php  foreach ($code as $key):  ?>
                      <tr>
                       <td><b><?= $user($key->userid); ?></b></td>  
                       <td colspan="4"></td>
                      </tr>
                      <?php $date= date ("Y-m-d", strtotime("-1 day", strtotime($start))); while (strtotime($date) < strtotime($end)) { ?>
                      <tr>
                        <td></td>
                       <td><?= $date = date ("Y-m-d", strtotime("+1 day", strtotime($date))); ?></td>  
                       <td><?= $target($key->userid,$date);?> </td>
                       <td><?= $load($key->userid,$date);?> </td>
                       <td><?= $ship($key->userid,$date);?> </td>
                      </tr>
                      <?php }  endforeach;?>
                  </tbody>
              </table>
                </div>        
              <p class="pagination"><?php echo $links; ?></p>
          </div>
        </div>