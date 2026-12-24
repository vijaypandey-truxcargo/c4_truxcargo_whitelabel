<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs">
  	    <h3 class="pull-left"><?= $page_title;?></h3>
 	    <div class="col-lg-12">
               <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
            </div>
	    <div class="clearfix"></div>
  	    <div class="well1 white">
            <?= form_open('admin/orderb2c/update_notpicked',['class'=>'form-floating'])?>              
          <fieldset>  
             <div class="col-lg-6">  
                 <div class="form-group">
                     <label class="control-label">AWB No.</label>
                     <select class="form-control" name="lrnum" id="lrnum" required="required">
                  <option value="">Select Any One</option>
                  <?php foreach ($order as $order){ ?>
                   <option value="<?= $order->waybill;?>" <?php if(set_value('lrnum')==$order->waybill){echo 'selected="selected"';}?>><?= $order->waybill;?></option>
                  <?php }?>                   
              </select>          
                 </div>                
             </div>  
             <div class="col-lg-12"> 
                 <div class="form-group">
                  <?= form_submit(['name'=>'submit','value'=>'Not Picked','class'=>'btn btn-primary'])?>
                 </div>
             </div>    
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
   