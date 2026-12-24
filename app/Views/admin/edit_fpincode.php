  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit  FedEx Pincode</h3>
            <?= anchor('admin/fedex/pincodes','View Pincodes',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart("admin/fedex/update_pincode/{$data->id}",['class'=>'form-floating'])?>              
           <fieldset>                
            <div class="form-group  col-lg-6">
              <label class="control-label">Pincode</label>
              <?= form_input(['name'=>'pincode', 'class'=>'form-control1','onKeyUp'=>'checkInput(this);', 'value'=>set_value('pincode',$data->pincode),'required'=>'required']);?>             
            </div>
          
            <div class="form-group  col-lg-6">
              <label class="control-label">City</label>
              <?= form_input(['name'=>'city', 'class'=>'form-control1', 'value'=>set_value('city',$data->city),'required'=>'required']);?>             
            </div>
              <div class="form-group  col-lg-6">
              <label class="control-label">Payment Mode</label>
              <?= form_input(['name'=>'status', 'class'=>'form-control1', 'value'=>set_value('status',$data->status),'required'=>'required']);?>             
            </div>
              <div class="form-group col-lg-6">
              <label class="control-label">ODA</label>
              <select name="oda" required="required" class="form-control">
                  <option value="ODA" <?php if(set_value('oda',$data->oda)=='ODA'){ echo 'selected="selected"';}?>>ODA</option>
                  <option value="Regular" <?php if(set_value('oda',$data->oda)=='Regular'){ echo 'selected="selected"';}?>>Regular</option>
              </select>
             </div>  
              
               
               <div class="clearfix"></div>
            <div class="form-group  col-lg-6">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     