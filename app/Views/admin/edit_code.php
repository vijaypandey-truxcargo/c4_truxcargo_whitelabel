  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit Payment Code</h3>
            <?= anchor('admin/payment_code/','View Payment Code',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart("admin/payment_code/update/{$data->id}",['class'=>'form-floating'])?>              
          <fieldset>     
            <div class="form-group">
              <label class="control-label">Payment Code</label>
              <?= form_input(['name'=>'code', 'class'=>'form-control1', 'value'=>set_value('code',$data->code)]);?>             
               <?php echo form_error('code',"<p class='text-danger'>","</p>");?>
            </div>
            
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     