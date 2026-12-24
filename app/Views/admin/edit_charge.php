  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit B2B Charges</h3>
            <?= anchor('admin/matrix/charge','View B2B Charges',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart("admin/matrix/update_charge/{$data->id}",['class'=>'form-floating'])?>              
           <fieldset> 
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Panel</label>
                  <select name="panel" id="panel" class="form-control">
                      <?php foreach($panel as $panel):?>
                            <option value="<?= $panel->title;?>" <?php if(set_value('panel',$data->panel)==$panel->title){ echo 'selected="selected"';}?>><?= $panel->title;?></option>
                      <?php endforeach;?>                                
                  </select>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">UserID</label>
                  <select class="form-control" name="login_id" >
                         <option value="" <?php if($this->session->userdata('login_id')==''){echo 'selected="selected"';}?>>All</option>
                         <?php foreach ($user as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(set_value('login_id',$data->login_id)==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>  
              </div>
              </div>
              <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Min Weight</label>
                   <?= form_input(['name'=>'weight', 'class'=>'form-control1', 'value'=>set_value('weight',$data->weight)]);?>
              </div>
              </div>
                <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Docket Charge</label>
                   <?= form_input(['name'=>'docket', 'class'=>'form-control1', 'value'=>set_value('docket',$data->docket)]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">FSC(%)</label>
                   <?= form_input(['name'=>'fsc', 'class'=>'form-control1', 'value'=>set_value('fsc',$data->fsc)]);?>
              </div>
              </div>
              <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">ODA</label>
                   <?= form_input(['name'=>'oda', 'class'=>'form-control1', 'value'=>set_value('oda',$data->oda)]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Green Tax</label>
                   <?= form_input(['name'=>'green', 'class'=>'form-control1', 'value'=>set_value('green',$data->green)]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">COD/ ToPay</label>
                   <?= form_input(['name'=>'topay', 'class'=>'form-control1', 'value'=>set_value('topay',$data->topay)]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Insurance(%)</label>
                   <?= form_input(['name'=>'insurance', 'class'=>'form-control1', 'value'=>set_value('insurance',$data->insurance)]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">ROV(%)</label>
                   <?= form_input(['name'=>'rov', 'class'=>'form-control1', 'value'=>set_value('rov',$data->rov)]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Handling</label>
                   <?= form_input(['name'=>'handling', 'class'=>'form-control1', 'value'=>set_value('handling',$data->handling)]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">FM</label>
                   <?= form_input(['name'=>'fm', 'class'=>'form-control1', 'value'=>set_value('fm',$data->fm)]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Appointment Charge</label>
                   <?= form_input(['name'=>'abc', 'class'=>'form-control1', 'value'=>set_value('abc',$data->abc)]);?>
              </div>
              </div>
              <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Divisor</label>
                   <?= form_input(['name'=>'divisor', 'class'=>'form-control1', 'value'=>set_value('divisor',$data->divisor)]);?>
              </div>
              </div>
               
         <div class="clearfix"></div>         
           <div class="col-lg-12">
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
           </div>    
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     