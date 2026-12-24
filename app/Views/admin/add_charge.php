  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add B2B Charges</h3>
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
            <?= form_open('admin/matrix/insert_charge',['class'=>'form-floating','autocomplete'=>'off'])?>
          <fieldset>
              <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Panel</label>
                  <select name="panel" id="panel" class="form-control">
                      <option value=""> Select Any One</option>
                      <?php foreach($panel as $panel):?>
                            <option value="<?= $panel->title;?>"><?= $panel->title;?></option>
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
                          <option value="<?php echo $key->id;?>" <?php if(set_value('login_id')==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>
              </div>
              </div>
              <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Min Weight</label>
                   <?= form_input(['name'=>'weight','id'=>'weight', 'class'=>'form-control1', 'value'=>set_value('weight')]);?>
              </div>
              </div>
                <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Docket Charge</label>
                   <?= form_input(['name'=>'docket','id'=>'docket', 'class'=>'form-control1', 'value'=>set_value('docket')]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">FSC(%)</label>
                   <?= form_input(['name'=>'fsc','id'=>'fsc', 'class'=>'form-control1', 'value'=>set_value('fsc')]);?>
              </div>
              </div>
              <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">ODA</label>
                   <?= form_input(['name'=>'oda','id'=>'oda', 'class'=>'form-control1', 'value'=>set_value('oda')]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Green Tax</label>
                   <?= form_input(['name'=>'green','id'=>'green', 'class'=>'form-control1', 'value'=>set_value('green')]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">COD/ ToPay</label>
                   <?= form_input(['name'=>'topay','id'=>'topay', 'class'=>'form-control1', 'value'=>set_value('topay')]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Insurance(%)</label>
                   <?= form_input(['name'=>'insurance','id'=>'insurance', 'class'=>'form-control1', 'value'=>set_value('insurance')]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">ROV(%)</label>
                   <?= form_input(['name'=>'rov','id'=>'rov', 'class'=>'form-control1', 'value'=>set_value('rov')]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Handling</label>
                   <?= form_input(['name'=>'handling','id'=>'handling', 'class'=>'form-control1', 'value'=>set_value('handling')]);?>
              </div>
              </div>
              <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">FM</label>
                   <?= form_input(['name'=>'fm','id'=>'fm', 'class'=>'form-control1', 'value'=>set_value('fm')]);?>
              </div>
              </div>
               <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Appointment Charge</label>
                   <?= form_input(['name'=>'abc','id'=>'abc', 'class'=>'form-control1', 'value'=>set_value('abc')]);?>
              </div>
              </div>
              <div class="col-lg-4">
              <div class="form-group">
                  <label class="control-label">Divisor</label>
                   <?= form_input(['name'=>'divisor','id'=>'divisor', 'class'=>'form-control1', 'value'=>set_value('divisor')]);?>
              </div>
              </div>
         <div class="clearfix"></div>
          <div class="col-lg-12">
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Add','class'=>'btn btn-primary'])?>
             </div>
          </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
    <script>
     $('#panel').on('change', function () {
          var panel = $('#panel').find(":selected").attr('value');
           $.ajax({
                     url:"<?php echo base_url() ?>index.php/admin/matrix/auto_charge",
                     method:"POST",
                     data:{[csrfName]: csrfHash,panel:this.value},
                     dataType: 'json',
                     beforeSend: function() {
                        $('#loader').css('display', 'block');
                      },
                     success:function(data){
                        $('#loader').css('display', 'none');
                        $('#weight').val(data['weight']);
                         $('#topay').val(data['topay']);
                        $('#oda').val(data['oda']);
                        $('#oda1').val(data['oda1']);
                        $('#rov').val(data['rov']);
                         $('#fsc').val(data['fsc']);
                         $('#divisor').val(data['divisor']);
                        $('#docket').val(data['docket']);
                        $('#handling').val(data['handling']);
                        $('#insurance').val(data['insurance']);
                        $('#abc').val(data['abc']);
                        $('#fm').val(data['fm']);
                     }
                });
     });
     </script>


