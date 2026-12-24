  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit LR Number</h3>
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
            <?= form_open_multipart("admin/lrnumber/update/{$data->id}",['class'=>'form-floating'])?>              
          <fieldset>     
            <div class="form-group">
              <label class="control-label">LR No</label>
              <?= form_input(['name'=>'lr', 'class'=>'form-control1', 'value'=>set_value('lr',$data->lr),'required'=>'required']);?>             
             </div>
            
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     