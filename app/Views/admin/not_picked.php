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
            <?= form_open('admin/order/update_notpicked',['class'=>'form-floating'])?>              
          <fieldset>  
             <div class="col-lg-6">  
                 <div class="form-group">
                     <label class="control-label">LR No.</label>
                     <select class="form-control" name="lrnum[]" id="lrnum" multiple="multiple" required="required" data-placeholder="Search LR numbers" data-select2-ajax="1" data-ajax-url="<?= base_url('admin/order/not_picked_lr_search');?>">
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
