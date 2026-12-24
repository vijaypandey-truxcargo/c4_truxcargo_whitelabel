  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit SubParty</h3>
            <?= anchor('admin/purchase/subparty','All Party',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open("admin/purchase/update_subparty/{$data->id}",['class'=>'form-floating'])?>              
           <fieldset>
               <div class="form-group col-lg-6">
                  <label class="control-label">Parent Party</label>
                   <select class="form-control" name="party_id"  required="required">
                    <option value="">Select Any One</option>
                    <?php foreach ($party as $key){ ?>
                    <option value="<?= $key->id;?>" <?php if(set_value('party_id',$data->party_id)==$key->id){echo 'selected="selected"';}?>><?= $key->company;?> </option>
                    <?php }?>
                  </select>  
                </div>
                <div class="form-group col-lg-6">
                 <label class="control-label">Party Name</label>
                 <input type="text" name="company" class="form-control1" value="<?= set_value('company',$data->company);?>" required="">
                </div>
                <div class="form-group col-lg-6">
                  <label class="control-label">State</label>
                   <select class="form-control" name="state"  required="required">
                    <option value="">Select Any One</option>
                    <?php foreach ($state_code as $key){ ?>
                    <option value="<?= $key->state;?>" <?php if(set_value('state',$data->state)==$key->state){echo 'selected="selected"';}?>><?= $key->state;?> </option>
                    <?php }?>
                  </select>  
                </div>
                <div class="form-group col-lg-6">
                  <label class="control-label">Pan No</label>
                  <input type="text" name="pan" class="form-control1" value="<?= set_value('pan',$data->pan);?>" required="">
                </div> 
                <div class="form-group col-lg-6">
                  <label class="control-label">GST No</label>
                  <input type="text" name="gst" class="form-control1" value="<?= set_value('gst',$data->gst);?>" required="">
                </div> 
                <div class="form-group col-lg-6">
                  <label class="control-label">Address</label>
                  <input type="text" name="address" value="<?= set_value('address',$data->address);?>" class="form-control1" required="">
                </div> 
                <div class="form-group col-lg-6">
                  <label class="control-label">Pincode</label>
                  <input type="text" name="pincode" onkeyup="checkInput(this)" value="<?= set_value('pincode',$data->pincode);?>" class="form-control1" required="">
                </div> 
                <div class="form-group col-lg-6">
                  <label class="control-label">Tax Rate(%)</label>
                  <input type="text" name="tax_rate" onkeyup="checkInput(this)" value="<?= set_value('tax_rate',$data->tax_rate);?>" class="form-control1" required="">
                </div>
                <div class="clearfix"></div>
                <div class="form-group col-lg-6">
                  <label class="control-label">Bank</label>
                  <input type="text" name="bank" class="form-control1" value="<?= set_value('bank',$data->bank);?>" required="">
                </div>    
                <div class="form-group col-lg-6">
                  <label class="control-label">Account No</label>
                  <input type="text" name="account" value="<?= set_value('account',$data->account);?>" class="form-control1" required="">
                </div> 
                <div class="form-group col-lg-6">
                  <label class="control-label">Account Holder Name</label>
                  <input type="text" name="holder" value="<?= set_value('holder',$data->holder);?>" class="form-control1" required="">
                </div> 
                <div class="form-group col-lg-6">
                  <label class="control-label">IFSC</label>
                  <input type="text" name="ifsc" value="<?= set_value('ifsc',$data->ifsc);?>" class="form-control1" required="">
                </div> 
                <div class="form-group col-lg-6">
                 <?= form_submit(['name'=>'submit','value'=>'Update ','class'=>'btn btn-primary'])?>
                </div>
               </fieldset>
         <?= form_close();?>
      </div>
    </div>     