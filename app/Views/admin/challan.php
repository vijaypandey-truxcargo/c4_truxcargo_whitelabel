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
            <?= form_open('admin/truxcargo/delivery_challan',['class'=>'form-floating','target'=>'_blank'])?>              
          <fieldset>  
             <div class="col-lg-6">  
                 <div class="form-group">
                     <label class="control-label">LR No.</label>
                     <?= form_input(['name'=>'lrnum', 'class'=>'form-control1', 'value'=>set_value('lrnum'),'required'=>'required', 'onkeyup'=>'checkInput(this)']);?>             
                 </div>
             </div>   
               
              <div class="col-lg-12"> 
                 <div class="form-group">
                  <?= form_submit(['name'=>'submit','value'=>'Find','class'=>'btn btn-primary'])?>
                 </div>
             </div>    
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
   
     