  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title;?></h3>
            <?= anchor('admin/support/pincodes_fedex','Rivigo Pincode',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart("admin/support/update_rivigopin/{$data->id}",['class'=>'form-floating'])?>              
           <fieldset>                
            <div class="form-group">
              <label class="control-label">Pincode</label>
              <?= form_input(['name'=>'pincode', 'class'=>'form-control1','onKeyUp'=>'checkInput(this);', 'value'=>set_value('pincode',$data->pincode),'required'=>'required']);?>             
            </div>
          
            <div class="form-group">
              <label class="control-label">Pickup</label>              
              <select name="pickup" class="form-control">
                  <option value="Yes" <?php if(set_value('pickup',$data->pickup)=='Yes'){ echo 'selected="selected"';}?>>Yes</option>
                  <option value="No" <?php if(set_value('pickup',$data->pickup)=='No'){ echo 'selected="selected"';}?>>No</option>
              </select>
            </div>
              <div class="form-group">
              <label class="control-label">Delivery</label>
              <select name="delivery" class="form-control">
                  <option value="Yes" <?php if(set_value('delivery',$data->delivery)=='Yes'){ echo 'selected="selected"';}?>">Yes</option>
                  <option value="No" <?php if(set_value('delivery',$data->delivery)=='No'){ echo 'selected="selected"';}?>>No</option>
              </select>          
            </div>
                
               
               <div class="clearfix"></div>
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     