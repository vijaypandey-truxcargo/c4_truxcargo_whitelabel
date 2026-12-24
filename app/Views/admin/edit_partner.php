  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs1">
  	    <h3 class="pull-left">Edit B2C Partner</h3>
            <?= anchor('admin/partner/','View B2C Partner',['class'=>'btn btn-success pull-right mb-15']);?>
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
            <?= form_open_multipart("admin/partner/update/{$partner->id}",['class'=>'form-floating'])?>              
          <fieldset>                
            <div class="form-group col-lg-6">
              <label class="control-label"> Partner Name</label>
              <?= form_input(['name'=>'partner', 'class'=>'form-control1', 'value'=>set_value('partner',$partner->partner)]);?>             
            </div>          
              <div class="form-group col-lg-6">
              <label class="control-label"> Partner Logo</label>
              <input type="file" name="image" class="form-control1">
              </div>
              <div class="clearfix"></div>
               
              <div class="form-group  col-lg-6">
              <label class="control-label">Mode</label>
              <select name="mode" required="required" class="form-control1">
                  <option value="Surface" <?php if(set_value('mode',$partner->mode)=='Surface'){ echo 'selected="selected"';}?>>Surface</option>
                  <option value="Air" <?php if(set_value('mode',$partner->mode)=='Air'){ echo 'selected="selected"';}?>>Air</option>
              </select>
             </div>
              <div class="form-group  col-lg-6">
              <label class="control-label">Fuel Charge Percentage(%)</label>
                 <?= form_input(['name'=>'fuel', 'class'=>'form-control1', 'value'=>set_value('fuel',$partner->fuel), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">COD Charge</label>
                 <?= form_input(['name'=>'charge', 'class'=>'form-control1', 'value'=>set_value('charge',$partner->charge), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
               
              <div class="form-group  col-lg-3">
              <label class="control-label">COD Charge Percentage(%)</label>
                 <?= form_input(['name'=>'percentage', 'class'=>'form-control1', 'value'=>set_value('percentage',$partner->percentage), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">Upto Weight (Kg)</label>
                 <?= form_input(['name'=>'kg', 'class'=>'form-control1', 'value'=>set_value('kg',$partner->kg), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">Divisor</label>
                 <?= form_input(['name'=>'divisor', 'class'=>'form-control1', 'value'=>set_value('divisor',$partner->divisor), 'onkeyup'=>'checkInput(this)']);?>             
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
              <label class="control-label">DTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'dto1', 'class'=>'form-control1', 'value'=>set_value('dto1',$zone1->dto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">Estimate Delivery Day</label>
                 <?= form_input(['name'=>'day1', 'class'=>'form-control1', 'value'=>set_value('day1',$zone1->day), 'onkeyup'=>'checkInput(this)']);?>             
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
              <label class="control-label">DTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'dto2', 'class'=>'form-control1', 'value'=>set_value('dto2',$zone2->dto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">Estimate Delivery Day</label>
                 <?= form_input(['name'=>'day2', 'class'=>'form-control1', 'value'=>set_value('day2',$zone2->day), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              
              
              <div class="form-group col-lg-12"><h3 class="mt-20" style="margin-bottom: 0"> &nbsp; Zone C1</h3></div>
               
              <div class="form-group  col-lg-3">
              <label class="control-label">Upto Kg Price</label>
                 <?= form_input(['name'=>'upto3', 'class'=>'form-control1', 'value'=>set_value('upto3',$zone3->upto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">ADDITIONAL 1 KG Price</label>
                 <?= form_input(['name'=>'additional3', 'class'=>'form-control1', 'value'=>set_value('additional3',$zone3->additional), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              
              <div class="form-group  col-lg-3">
              <label class="control-label">DTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'dto3', 'class'=>'form-control1', 'value'=>set_value('dto3',$zone3->dto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">Estimate Delivery Day</label>
                 <?= form_input(['name'=>'day3', 'class'=>'form-control1', 'value'=>set_value('day3',$zone3->day), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <?php if($zone6){?>
              <div class="form-group col-lg-12"><h3 class="mt-20" style="margin-bottom: 0"> &nbsp; Zone C2</h3></div>
               
              <div class="form-group  col-lg-3">
              <label class="control-label">Upto Kg Price</label>
                 <?= form_input(['name'=>'upto6', 'class'=>'form-control1', 'value'=>set_value('upto6',$zone6->upto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">ADDITIONAL 1 KG Price</label>
                 <?= form_input(['name'=>'additional6', 'class'=>'form-control1', 'value'=>set_value('additional6',$zone6->additional),'onkeyup'=>'checkInput(this)']);?>             
             </div>
             
              <div class="form-group  col-lg-3">
              <label class="control-label">DTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'dto6', 'class'=>'form-control1', 'value'=>set_value('dto6',$zone6->dto),'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">Estimate Delivery Day</label>
                 <?= form_input(['name'=>'day6', 'class'=>'form-control1', 'value'=>set_value('day6',$zone6->day), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <?php }?> 
              
              <div class="form-group col-lg-12"><h3 class="mt-20" style="margin-bottom: 0"> &nbsp; Zone D1</h3></div>
              
              <div class="form-group  col-lg-3">
              <label class="control-label">Upto Kg Price</label>
                 <?= form_input(['name'=>'upto4', 'class'=>'form-control1', 'value'=>set_value('upto4',$zone4->upto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">ADDITIONAL 1 KG Price</label>
                 <?= form_input(['name'=>'additional4', 'class'=>'form-control1', 'value'=>set_value('additional4',$zone4->additional), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              
              <div class="form-group  col-lg-3">
              <label class="control-label">DTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'dto4', 'class'=>'form-control1', 'value'=>set_value('dto4',$zone4->dto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">Estimate Delivery Day</label>
                 <?= form_input(['name'=>'day4', 'class'=>'form-control1', 'value'=>set_value('day4',$zone4->day), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <?php if($zone7){?>
              <div class="form-group col-lg-12"><h3 class="mt-20" style="margin-bottom: 0"> &nbsp; Zone D2</h3></div>
              
              <div class="form-group  col-lg-3">
              <label class="control-label">Upto Kg Price</label>
                 <?= form_input(['name'=>'upto7', 'class'=>'form-control1', 'value'=>set_value('upto7',$zone7->upto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">ADDITIONAL 1 KG Price</label>
                 <?= form_input(['name'=>'additional7', 'class'=>'form-control1', 'value'=>set_value('additional7',$zone7->additional), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              
              <div class="form-group  col-lg-3">
              <label class="control-label">DTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'dto7', 'class'=>'form-control1', 'value'=>set_value('dto7',$zone7->dto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">Estimate Delivery Day</label>
                 <?= form_input(['name'=>'day7', 'class'=>'form-control1', 'value'=>set_value('day7',$zone7->day), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <?php }?>
              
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
              <label class="control-label">DTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'dto5', 'class'=>'form-control1', 'value'=>set_value('dto5',$zone5->dto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">Estimate Delivery Day</label>
                 <?= form_input(['name'=>'day5', 'class'=>'form-control1', 'value'=>set_value('day5',$zone5->day), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
             <div class="clearfix"></div>
              <hr>
              
              <div class="form-group col-lg-12"><h3 class="mt-20" style="margin-bottom: 0"> &nbsp; Zone F</h3></div>
              
              <div class="form-group  col-lg-3">
              <label class="control-label">Upto Kg Price</label>
                 <?= form_input(['name'=>'upto8', 'class'=>'form-control1', 'value'=>set_value('upto8',$zone8->upto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">ADDITIONAL 1 KG Price</label>
                 <?= form_input(['name'=>'additional8', 'class'=>'form-control1', 'value'=>set_value('additional8',$zone8->additional), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
             
              <div class="form-group  col-lg-3">
              <label class="control-label">DTO (Every 1 KG)</label>
                 <?= form_input(['name'=>'dto8', 'class'=>'form-control1', 'value'=>set_value('dto8',$zone8->dto), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
              <div class="form-group  col-lg-3">
              <label class="control-label">Estimate Delivery Day</label>
                 <?= form_input(['name'=>'day8', 'class'=>'form-control1', 'value'=>set_value('day8',$zone8->day), 'onkeyup'=>'checkInput(this)']);?>             
             </div>
             <div class="clearfix"></div>
              <hr>
              
               <div class="form-group col-lg-12"><h3 class="mt-20" style="margin-bottom: 0"> &nbsp; Api Information</h3></div>
             
              <div class="form-group  col-lg-6">
              <label class="control-label">Client or accessKey</label>
                 <?= form_input(['name'=>'client', 'class'=>'form-control1', 'value'=>set_value('client',$partner->client)]);?>             
             </div>
 
              <div class="form-group  col-lg-6">
              <label class="control-label">Api Token or secretKey</label>
                 <?= form_input(['name'=>'api', 'class'=>'form-control1', 'value'=>set_value('api',$partner->api)]);?>             
             </div>
                <div class="form-group  col-lg-6">
              <label class="control-label">Username</label>
                 <?= form_input(['name'=>'username', 'class'=>'form-control1', 'value'=>set_value('username',$partner->username)]);?>             
             </div>
               
               <div class="form-group  col-lg-6">
              <label class="control-label">Password</label>
                 <?= form_input(['name'=>'password', 'class'=>'form-control1', 'value'=>set_value('password',$partner->password)]);?>             
             </div>
               
               <div class="form-group  col-lg-6">
              <label class="control-label">Business Name</label>
                 <?= form_input(['name'=>'business', 'class'=>'form-control1', 'value'=>set_value('business',$partner->business)]);?>             
             </div>
              
            <div class="form-group col-lg-12">
               <?= form_submit(['name'=>'submit','value'=>'Update','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     