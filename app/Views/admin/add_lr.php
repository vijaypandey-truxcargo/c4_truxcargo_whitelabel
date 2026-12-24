  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add LR Number</h3>
            <?= anchor('admin/lrnumber/','View LR Number',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart('admin/lrnumber/insert',['class'=>'form-floating'])?>              
          <fieldset>     
            <div class="form-group">
              <label class="control-label">Starting Number</label>
              <?= form_input(['name'=>'start', 'class'=>'form-control1', 'value'=>set_value('start'),'required'=>'required']);?>             
             </div>
              
             <div class="form-group">
              <label class="control-label">Ending  Number</label>
              <?= form_input(['name'=>'end', 'class'=>'form-control1', 'value'=>set_value('end'),'required'=>'required']);?>             
             </div> 
            
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Save','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     