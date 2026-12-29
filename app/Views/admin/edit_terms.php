<script src="<?= esc(base_url('backend/ckeditor/ckeditor.js'),'attr') ?>"></script>
  <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit Terms & Policy</h3>
            <?= anchor('admin/support/terms','View Terms & Policy',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart("admin/support/update_terms/{$data->id}",['class'=>'form-floating'])?><?= csrf_field() ?>              
          <fieldset>                
            <div class="form-group">
               <label class="control-label">Section</label>
              <select name="category" required="required" class="form-control">
                  <option value="Terms and Conditions" <?php if(set_value('category',$data->category)=='Terms and Conditions'){ echo 'selected="selected"';}?>>Terms and Conditions</option>
                  <option value="Privacy Policy" <?php if(set_value('category',$data->category)=='Privacy Policy'){ echo 'selected="selected"';}?>>Privacy Policy</option>
              </select>  
            </div>
          
            <div class="form-group">
              <label class="control-label">Title</label>
              <?= form_input(['name'=>'title', 'class'=>'form-control1', 'value'=>set_value('title',$data->title),'required'=>'required']);?>             
            </div>
               
              <div class="form-group">
              <label class="control-label">Description</label>
              <textarea name="detail" class="ckeditor form-control" rows="10"><?= set_value('detail',$data->detail);?></textarea>
             </div>


            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     
</div></div>