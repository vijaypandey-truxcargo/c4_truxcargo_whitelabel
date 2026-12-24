  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add Oxygen Zone </h3>
            
            <?= anchor('admin/oxygen/zone','View Zone',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart('admin/oxygen/insert_zone',['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>                
            <div class="form-group">
                <label class="control-label">Zone</label><br>
              <select name="zone" required="required" class="form-control" >
                <option value="N1" <?php if(set_value('zone')=='N1'){ echo 'selected="selected"';}?>>N1</option>
                <option value="N2" <?php if(set_value('zone')=='N2'){ echo 'selected="selected"';}?>>N2</option>
                <option value="W" <?php if(set_value('zone')=='W'){ echo 'selected="selected"';}?>>W</option>
                <option value="C" <?php if(set_value('zone')=='C'){ echo 'selected="selected"';}?>>C</option>
                <option value="S" <?php if(set_value('zone')=='S'){ echo 'selected="selected"';}?>>S</option>
               </select>  
            </div>          
            <div class="form-group">
              <label class="control-label">State</label>
              <?= form_input(['name'=>'state', 'class'=>'form-control1', 'value'=>set_value('state'),'required'=>'required']);?>             
            </div>
                           
              <div class="clearfix"></div>
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Save','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     
      
     