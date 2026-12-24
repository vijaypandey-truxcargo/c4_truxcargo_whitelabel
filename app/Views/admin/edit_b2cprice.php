  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs1">
  	    <h3 class="pull-left">Edit B2C Price</h3>
            <?= anchor('admin/partner/pricing','View B2C Price',['class'=>'btn btn-success pull-right mb-15']);?>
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
            <?= form_open('admin/partner/update_pricing',['class'=>'form-floating'])?>              
          <fieldset>      
              <div class="form-group  col-lg-6">
              <label class="control-label">Partner</label>
              <select name="partner_id" required="required" class="form-control1">
                  <?php foreach($key as $key){?>
                  <option value="<?= $key->id;?>" <?php if(set_value('partner_id',$zone1->partner_id)==$key->id){ echo 'selected="selected"';}?>><?= $key->partner;?></option>
                  <?php }?>
              </select>
             </div>
              <div class="form-group  col-lg-6">
              <label class="control-label">UserID</label>
              <select name="login_id" required="required" class="form-control1">
                  <?php foreach($user as $user){?>
                  <option value="<?= $user->id;?>" <?php if(set_value('login_id',$zone1->login_id)==$user->id){ echo 'selected="selected"';}?>><?= $user->first.' '.$user->last.' ('.$user->username.')';?></option>
                  <?php }?>
              </select>
             </div>
               
              <div class="form-group col-lg-6">
                  <h3 class="mt-20"> &nbsp; Zone A</h3>
                  <div class="form-group  col-lg-6">
                    <label class="control-label">Upto Kg Price</label>
                    <?= form_input(['name'=>'upto1', 'class'=>'form-control1', 'value'=>set_value('upto1',$zone1->upto), 'onkeyup'=>'checkInput(this)']);?>             
                  </div>
                  <div class="form-group  col-lg-6">
                  <label class="control-label">ADDITIONAL 1 KG Price</label>
                  <?= form_input(['name'=>'additional1', 'class'=>'form-control1', 'value'=>set_value('additional1',$zone1->additional), 'onkeyup'=>'checkInput(this)']);?>             
                  </div>
              </div>
              
              <div class="form-group col-lg-6">
                  <h3 class="mt-20"> &nbsp; Zone B</h3>
                  <div class="form-group  col-lg-6">
                    <label class="control-label">Upto Kg Price</label>
                    <?= form_input(['name'=>'upto2', 'class'=>'form-control1', 'value'=>set_value('upto2',$zone2->upto), 'onkeyup'=>'checkInput(this)']);?>             
                  </div>
                  <div class="form-group  col-lg-6">
                    <label class="control-label">ADDITIONAL 1 KG Price</label>
                    <?= form_input(['name'=>'additional2', 'class'=>'form-control1', 'value'=>set_value('additional2',$zone2->additional), 'onkeyup'=>'checkInput(this)']);?>             
                  </div>
              </div>
                
              <div class="form-group col-lg-6">
                  <h3 class="mt-20"> &nbsp; Zone C1</h3>
                  <div class="form-group  col-lg-6">
                   <label class="control-label">Upto Kg Price</label>
                   <?= form_input(['name'=>'upto3', 'class'=>'form-control1', 'value'=>set_value('upto3',$zone3->upto), 'onkeyup'=>'checkInput(this)']);?>             
                  </div>
                  <div class="form-group  col-lg-6">
                      <label class="control-label">ADDITIONAL 1 KG Price</label>
                      <?= form_input(['name'=>'additional3', 'class'=>'form-control1', 'value'=>set_value('additional3',$zone3->additional), 'onkeyup'=>'checkInput(this)']);?>             
                 </div>             
              </div>
                
              <div class="form-group col-lg-6">
                  <h3 class="mt-20"> &nbsp; Zone C2</h3>
                  <div class="form-group  col-lg-6">
                   <label class="control-label">Upto Kg Price</label>
                   <?= form_input(['name'=>'upto6', 'class'=>'form-control1', 'value'=>set_value('upto6',$zone6->upto),  'onkeyup'=>'checkInput(this)']);?>             
                  </div>
                  <div class="form-group  col-lg-6">
                    <label class="control-label">ADDITIONAL 1 KG Price</label>
                    <?= form_input(['name'=>'additional6', 'class'=>'form-control1', 'value'=>set_value('additional6',$zone6->additional),   'onkeyup'=>'checkInput(this)']);?>             
                  </div>
              </div>
              
              <div class="form-group col-lg-6">
                  <h3 class="mt-20"> &nbsp; Zone D1</h3>
                  <div class="form-group  col-lg-6">
                    <label class="control-label">Upto Kg Price</label>
                    <?= form_input(['name'=>'upto4', 'class'=>'form-control1', 'value'=>set_value('upto4',$zone4->upto), 'onkeyup'=>'checkInput(this)']);?>             
                  </div>
                  <div class="form-group  col-lg-6">
                    <label class="control-label">ADDITIONAL 1 KG Price</label>
                    <?= form_input(['name'=>'additional4', 'class'=>'form-control1', 'value'=>set_value('additional4',$zone4->additional), 'onkeyup'=>'checkInput(this)']);?>             
                  </div>
              </div>                
              <div class="form-group col-lg-6">
                  <h3 class="mt-20"> &nbsp; Zone D2</h3>
                  <div class="form-group  col-lg-6">
                   <label class="control-label">Upto Kg Price</label>
                   <?= form_input(['name'=>'upto7', 'class'=>'form-control1', 'value'=>set_value('upto7',$zone1->upto),  'onkeyup'=>'checkInput(this)']);?>             
                  </div>
                  <div class="form-group  col-lg-6">
                   <label class="control-label">ADDITIONAL 1 KG Price</label>
                    <?= form_input(['name'=>'additional7', 'class'=>'form-control1', 'value'=>set_value('additional7',$zone7->additional),'onkeyup'=>'checkInput(this)']);?>             
                  </div>              
              </div>
              
              <div class="form-group col-lg-6">
                  <h3 class="mt-20"> &nbsp; Zone E</h3>
                  <div class="form-group  col-lg-6">
                    <label class="control-label">Upto Kg Price</label>
                     <?= form_input(['name'=>'upto5', 'class'=>'form-control1', 'value'=>set_value('upto5',$zone5->upto), 'onkeyup'=>'checkInput(this)']);?>             
                  </div>
                  <div class="form-group  col-lg-6">
                      <label class="control-label">ADDITIONAL 1 KG Price</label>
                      <?= form_input(['name'=>'additional5', 'class'=>'form-control1', 'value'=>set_value('additional5',$zone5->additional), 'onkeyup'=>'checkInput(this)']);?>             
                  </div>
              </div>
                
              <div class="form-group col-lg-6">
                  <h3 class="mt-20"> &nbsp; Zone F</h3>
                  <div class="form-group  col-lg-6">
              <label class="control-label">Upto Kg Price</label>
                 <?= form_input(['name'=>'upto8', 'class'=>'form-control1', 'value'=>set_value('upto8',$zone8->upto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-6">
              <label class="control-label">ADDITIONAL 1 KG Price</label>
                 <?= form_input(['name'=>'additional8', 'class'=>'form-control1', 'value'=>set_value('additional8',$zone8->additional), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              </div>
            <div class="form-group col-lg-12">
               <?= form_submit(['name'=>'submit','value'=>'Save','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     