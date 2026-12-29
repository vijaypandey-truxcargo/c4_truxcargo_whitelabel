  <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit Support Issue Sub Category</h3>
            <?= anchor('admin/support/sub_category','View Issue Category',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart("admin/support/update_sub_category/{$data->id}",['class'=>'form-floating'])?><?= csrf_field() ?>              
           <fieldset>  
               <div class="form-group">
              <label class="control-label"> Category</label>
              <select name="category" class="form-control" required="required">
                  <option value=""> Select Any One</option>
                  <?php foreach ($cat as $key):?>
                  <option value="<?= esc($key->title); ?>" <?php if(set_value('category',$data->category)==$key->title){ echo 'selected="selected"';}?>><?= esc($key->title); ?></option>
                  <?php endforeach; ?>
              </select>
             </div>
            <div class="form-group">
              <label class="control-label">Sub Category</label>
              <?= form_input(['name'=>'title', 'class'=>'form-control1', 'value'=>set_value('title',$data->title),'required'=>'required']);?>             
            </div>
           
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     
</div></div>