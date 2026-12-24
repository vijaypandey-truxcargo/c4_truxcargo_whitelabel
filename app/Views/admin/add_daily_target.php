    <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add Target </h3>
            <?= anchor('admin/sales/daily_target','Target List',['class'=>'btn btn-success pull-right']);?>
            <div class="col-lg-12">
            <?php $error=$this->session->flashdata('error');
                $error_class=$this->session->flashdata('error_class');
                if($error):?>
                <div class="alert alert-dismissible <?= $error_class;?>"> <strong><?= $error;?></strong> </div>
                <?php endif;?>
            </div>
	    <div class="clearfix"></div>
  	    <div class="well1 white">
            <?= form_open('admin/sales/insert_daily_target',['class'=>'form-floating','autocomplete'=>'off'])?>              
            <fieldset>     
             
            <div class="col-lg-4"> 
              <div class="form-group">
                <label class="control-label">Target (In Ton)</label>
                <input type="text" name="ton" value="<?= set_value('ton')?>" onkeyup="checkInput(this)" class="form-control"> 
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
    
      
     