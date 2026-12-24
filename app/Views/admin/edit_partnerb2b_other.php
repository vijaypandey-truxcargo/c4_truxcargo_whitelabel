  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs1">
  	    <h3 class="pull-left">Edit B2B Partner</h3>
            <?= anchor('admin/partnerb2b/other','View B2B Partner',['class'=>'btn btn-success pull-right mb-15']);?>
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
            <?= form_open_multipart("admin/partnerb2b/update_other/{$partner->id}",['class'=>'form-floating'])?>              
          <fieldset>                
            <div class="form-group col-lg-6">
              <label class="control-label"> Partner Name</label>
              <?= form_input(['name'=>'partner', 'class'=>'form-control1', 'value'=>set_value('partner',$partner->partner)]);?>             
            </div>          
              <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">UserID</label>
                  <select class="form-control" name="login_id" >
                          <option value="">All</option>
                         <?php foreach ($user as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(set_value('login_id',$partner->login_id)==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>  
              </div>
              </div>
              <div class="clearfix"></div>
               
              <div class="form-group  col-lg-4">
              <label class="control-label">Mode</label>
              <select name="mode" required="required" class="form-control1">
                  <option value="Surface" <?php if(set_value('mode',$partner->mode)=='Surface'){ echo 'selected="selected"';}?>>Surface</option>
                  <option value="Air" <?php if(set_value('mode',$partner->mode)=='Air'){ echo 'selected="selected"';}?>>Air</option>
              </select>
             </div>
              <div class="form-group  col-lg-4">
              <label class="control-label">Fuel Charge Percentage(%)</label>
                 <?= form_input(['name'=>'fuel', 'class'=>'form-control1', 'value'=>set_value('fuel',$partner->fuel), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-4">
              <label class="control-label">Divisor</label>
                 <?= form_input(['name'=>'divisor', 'class'=>'form-control1', 'value'=>set_value('divisor',$partner->divisor), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-4">
              <label class="control-label">COD Charge</label>
                 <?= form_input(['name'=>'charge', 'class'=>'form-control1', 'value'=>set_value('charge',$partner->charge), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
               
              <div class="form-group  col-lg-4">
              <label class="control-label">COD Charge Percentage(%)</label>
                 <?= form_input(['name'=>'percentage', 'class'=>'form-control1', 'value'=>set_value('percentage',$partner->percentage), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-4">
              <label class="control-label">Upto Weight (Kg)</label>
                 <?= form_input(['name'=>'kg', 'class'=>'form-control1', 'value'=>set_value('kg',$partner->kg), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              
              <div class="form-group col-lg-12"><h3 class="mt-20" style="margin-bottom: 0"> &nbsp; Zone A</h3></div>
              
              <div class="form-group  col-lg-3">
              <label class="control-label">Upto Kg Price</label>
                 <?= form_input(['name'=>'upto1', 'class'=>'form-control1', 'value'=>set_value('upto1',$zone1->upto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">ADDITIONAL 1 KG Price</label>
                 <?= form_input(['name'=>'additional1', 'class'=>'form-control1', 'value'=>set_value('additional1',$zone1->additional), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">RTO (Every Upto KG)</label>
                 <?= form_input(['name'=>'rto1', 'class'=>'form-control1', 'value'=>set_value('rto1',$zone1->rto),  'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">RTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'rto11', 'class'=>'form-control1', 'value'=>set_value('rto11',$zone1->rto1), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              
              
              
              <div class="form-group col-lg-12"><h3 class="mt-20" style="margin-bottom: 0"> &nbsp; Zone B</h3></div>
              
               <div class="form-group  col-lg-3">
              <label class="control-label">Upto Kg Price</label>
                 <?= form_input(['name'=>'upto2', 'class'=>'form-control1', 'value'=>set_value('upto2',$zone2->upto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">ADDITIONAL 1 KG Price</label>
                 <?= form_input(['name'=>'additional2', 'class'=>'form-control1', 'value'=>set_value('additional2',$zone2->additional), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">RTO (Every Upto KG)</label>
                 <?= form_input(['name'=>'rto2', 'class'=>'form-control1', 'value'=>set_value('rto2',$zone2->rto),  'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">RTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'rto21', 'class'=>'form-control1', 'value'=>set_value('rto21',$zone2->rto1), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
               
              
              
              <div class="form-group col-lg-12"><h3 class="mt-20" style="margin-bottom: 0"> &nbsp; Zone C</h3></div>
               
              <div class="form-group  col-lg-3">
              <label class="control-label">Upto Kg Price</label>
                 <?= form_input(['name'=>'upto3', 'class'=>'form-control1', 'value'=>set_value('upto3',$zone3->upto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">ADDITIONAL 1 KG Price</label>
                 <?= form_input(['name'=>'additional3', 'class'=>'form-control1', 'value'=>set_value('additional3',$zone3->additional), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">RTO (Every Upto KG)</label>
                 <?= form_input(['name'=>'rto3', 'class'=>'form-control1', 'value'=>set_value('rto3',$zone3->rto),  'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">RTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'rto31', 'class'=>'form-control1', 'value'=>set_value('rto31',$zone3->rto1), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
               
              
              <div class="form-group col-lg-12"><h3 class="mt-20" style="margin-bottom: 0"> &nbsp; Zone D</h3></div>
              
              <div class="form-group  col-lg-3">
              <label class="control-label">Upto Kg Price</label>
                 <?= form_input(['name'=>'upto4', 'class'=>'form-control1', 'value'=>set_value('upto4',$zone4->upto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">ADDITIONAL 1 KG Price</label>
                 <?= form_input(['name'=>'additional4', 'class'=>'form-control1', 'value'=>set_value('additional4',$zone4->additional), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">RTO (Every Upto KG)</label>
                 <?= form_input(['name'=>'rto4', 'class'=>'form-control1', 'value'=>set_value('rto4',$zone4->rto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">RTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'rto41', 'class'=>'form-control1', 'value'=>set_value('rto41',$zone4->rto1), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              
              
              <div class="form-group col-lg-12"><h3 class="mt-20" style="margin-bottom: 0"> &nbsp; Zone E</h3></div>
              
              <div class="form-group  col-lg-3">
              <label class="control-label">Upto Kg Price</label>
                 <?= form_input(['name'=>'upto5', 'class'=>'form-control1', 'value'=>set_value('upto5',$zone5->upto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">ADDITIONAL 1 KG Price</label>
                 <?= form_input(['name'=>'additional5', 'class'=>'form-control1', 'value'=>set_value('additional5',$zone5->additional), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">RTO (Every Upto KG)</label>
                 <?= form_input(['name'=>'rto5', 'class'=>'form-control1', 'value'=>set_value('rto5',$zone5->rto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">RTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'rto51', 'class'=>'form-control1', 'value'=>set_value('rto51',$zone5->rto1), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
               
             <div class="clearfix"></div>
              <hr>
               <div class="form-group col-lg-12"><h3 class="mt-20" style="margin-bottom: 0"> &nbsp; Api Information</h3></div>
             
              <div class="form-group  col-lg-6">
              <label class="control-label">Client</label>
                 <?= form_input(['name'=>'client', 'class'=>'form-control1', 'value'=>set_value('client',$partner->client)]);?>             
             </div>
 
              <div class="form-group  col-lg-6">
              <label class="control-label">Api Token</label>
                 <?= form_input(['name'=>'api', 'class'=>'form-control1', 'value'=>set_value('api',$partner->api)]);?>             
             </div>
              
            <div class="form-group col-lg-12">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     