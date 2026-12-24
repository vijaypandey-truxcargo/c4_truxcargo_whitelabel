  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title;?></h3>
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
            <?= form_open('admin/facility/save_center',['class'=>'form-floating'])?>              
          <fieldset>  
             <div class="col-lg-6">  
                 <div class="form-group">
                     <label class="control-label">LR No.</label>
                     <?= form_input(['name'=>'lrnum', 'class'=>'form-control1', 'value'=>set_value('lrnum'),'required'=>'required', 'onkeyup'=>'checkInput(this)']);?>             
                 </div>
             </div>   
               
              <div class="col-lg-6">
                  <div class="form-group">
                      <label class="control-label">Deliver Center</label><br>
                      <select name="deliver_center"  class="form-control" required="required">
                           <option>Select Any One</option>
                          <?php foreach ($center as $center){ ?>
                   <option value="<?= $center->center;?>" <?php if(set_value('deliver_center')==$center->center){echo 'selected="selected"';}?>><?= $center->center;?></option>
                  <?php }?>
                       </select>      
                  </div>
              </div>
              <div class="col-lg-12"> 
                 <div class="form-group">
                  <?= form_submit(['name'=>'submit','value'=>'Save','class'=>'btn btn-primary'])?>
                 </div>
             </div>    
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
   
     