    <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add Client </h3>
            <?= anchor('admin/sales/client','Listed Clients',['class'=>'btn btn-success pull-right']);?>
            <div class="col-lg-12">
            <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                <div class="alert alert-dismissible <?= $error_class;?>"> <strong><?= $error;?></strong> </div>
                <?php endif;?>
            </div>
	    <div class="clearfix"></div>
  	    <div class="well1 white">
            <?= form_open('admin/sales/insert_client',['class'=>'form-floating','autocomplete'=>'off']) ?><?= csrf_field() ?>              
            <fieldset>     
            <div class="col-lg-4">
              <div class="form-group">
                <label class="control-label">UserID</label>
                <select class="form-control" name="login_id" required="required">
                    <option value="">Select Any One</option>
                    <?php foreach ($user as $key){ ?>
                      <option value="<?php echo $key->id;?>" <?php if(set_value('login_id')==$key->id){echo 'selected="selected"';}?>><?= $key->first;?> <?= $key->last;?> (<?= $key->username;?>) </option>
                    <?php }?>
                </select>  
              </div>
            </div>
             <div class="clearfix"></div>
             
            <div class="clearfix"></div>
            <div class="col-lg-12">
               <div class="form-group">
                 <?= form_submit(['name'=>'submit','value'=>'Add','class'=>'btn btn-primary'])?>
               </div>
            </div>    
        </fieldset>
        <?= form_close();?>
      </div>
    </div>
    
      
     
<script>$(function(){ $('select[name="userid"], select[name="login_id"]').each(function(){ if (!$(this).hasClass('select2-hidden-accessible')) $(this).select2({width:"100%",minimumResultsForSearch:0}); }); });</script>
