  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add Matrix List</h3>
            <?= anchor('admin/price/','View Price List',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart('admin/price/import_matrix',['class'=>'form-floating','autocomplete'=>'off'])?>              
          <fieldset>     
              <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">Panel</label>
                  <select name="panel" id="panel" class="form-control">
                      <?php foreach($panel as $panel):?>
                            <option value="<?= $panel->title;?>"><?= $panel->title;?></option>
                      <?php endforeach;?>                                
                  </select>
              </div>
              </div>
              <div class="col-lg-6">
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
            <div class="col-lg-5">
              <div class="form-group">
                  <label class="control-label">CSV Price File</label>
                  <input type="file" name="file"  class="form-control"/>
              </div>
              </div>       
            
         <div class="clearfix"></div>
         <div class="col-lg-12">
            <div class="form-group">
               <?= form_submit(['name'=>'importSubmit','value'=>'Import','class'=>'btn btn-primary'])?>
             </div>
         </div>    
          </fieldset>
         <?= form_close();?>
                <div class="col-lg-12 mb-4">
                      <div class="form-group">
                        <label class="control-label">Sample Format</label>
                        <table class="table table-bordered pull-right table-striped">
                          <thead>
                             <tr>
                                 <th>Zone</th>
                                 <th>North</th>
                                 <th>West</th>
                                 <th>South</th>
                                 <th>East</th>
                                 <th>North East</th>
                             </tr>
                          </thead>
                          <tbody>
                               <tr><td><b>North</b></td><td>5</td><td>5.6</td><td>10.6</td><td>7.8</td><td>10.1</td></tr>
                               <tr><td><b>West</b></td><td>5.6</td><td>5.6</td><td>10.6</td> <td>9.5</td><td>12.5</td></tr> 
                          </tbody>
                        </table>
                      </div> 
                    </div> 
      </div>
    </div>
     
      
     