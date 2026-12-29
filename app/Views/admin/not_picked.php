<div class="master-page clearfix">
    <div class="col-md-12 graphs">
        <div class="xs">
  	    <h3 class="pull-left"><?= $page_title;?></h3>
 	    <div class="col-lg-12">
               <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= esc($error_class,'attr');?>">
                      <strong><?= esc($error);?></strong>
                  </div>
                <?php endif;?>
            </div>
	    <div class="clearfix"></div>
  	    <div class="well1 white">
            <?= form_open('admin/order/update_notpicked',['class'=>'form-floating'])?><?= csrf_field() ?>              
          <fieldset>  
             <div class="col-lg-6">  
                 <div class="form-group">
                     <label class="control-label">LR No.</label>
                     <select class="form-control" name="lrnum[]" id="lrnum" multiple="multiple" required="required" data-placeholder="Search LR numbers"  data-ajax-url="<?= site_url('admin/order/not_picked_lr_search');?>">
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

</div>
</div>
<script>
$(function () {
    $('#lrnum').select2({
        width: '100%',
        placeholder: 'Search LR numbers',
        ajax: {
            url: $('#lrnum').data('ajax-url'),
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {q: params.term || '', page: params.page || 1};
            }
        }
    });
});
</script>