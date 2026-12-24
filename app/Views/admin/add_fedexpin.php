  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left"><?= $page_title ?></h3>
            <?= anchor('admin/support/pincodes_rivigo',' Rivigo Pincode',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart('admin/support/insert_rivigopin',['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>                
            <div class="form-group">
              <label class="control-label">Pincode</label>
              <?= form_input(['name'=>'pincode', 'id'=>'pincode', 'onKeyUp'=>'checkInput(this);check()', 'class'=>'form-control1', 'value'=>set_value('pincode'),'required'=>'required', 'onkeyup'=>'checkInput(this)']);?>             
            <span class='alert-danger' id='error'></span>
            </div>
          
            <div class="form-group">
              <label class="control-label">Pickup</label>              
              <select name="pickup" class="form-control">
                  <option value="Yes">Yes</option>
                  <option value="No">No</option>
              </select>
            </div>
              <div class="form-group">
              <label class="control-label">Delivery</label>
              <select name="delivery" class="form-control">
                  <option value="Yes">Yes</option>
                  <option value="No">No</option>
              </select>          
            </div>
                
              <div class="clearfix"></div>
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Save','class'=>'btn btn-primary'])?>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     
<script>
  function check(){
      var pin = $("#pincode").val();
      if(pin.length!=6){
          document.getElementById("error").innerHTML= "Invalid pincode !";
          return false;
      }
      else { document.getElementById("error").innerHTML= "";}
   }
</script>            
     