  <div id="page-wrapper">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Edit Price List</h3>
            <?= anchor('admin/cargo/','View Price List',['class'=>'btn btn-success pull-right']);?>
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
            <?= form_open_multipart("admin/cargo/update/{$data->id}",['class'=>'form-floating'])?>              
           <fieldset> 
                
               <div class="col-lg-6">
              <div class="form-group">
                  <label class="control-label">UserID</label>
                  <select class="form-control" name="login_id" >
                          <option value="">All</option>
                         <?php foreach ($user as $key){ ?>
                          <option value="<?php echo $key->id;?>" <?php if(set_value('login_id',$data->login_id)==$key->id){echo 'selected="selected"';}?>><?php echo $key->first.' '.$key->last.' ('.$key->username.')';?> </option>
                         <?php }?>
                      </select>  
              </div>
              </div>
               <div class="col-lg-6">
            <div class="form-group">
              <label class="control-label">Zone</label>
              <select name="zone" required="required" class="form-control">
                 <?php foreach($city as $city1):?>
                    <option value="<?= $city1->city;?>" <?php if(set_value('zone',$data->zone)==$city1->city){ echo 'selected="selected"';}?>><?= $city1->city;?></option>
                <?php endforeach;?>  
               </select>  
            </div>
          </div>
          <div class="clearfix"></div> 
            <?php foreach ($city as $row){ ?>
           <div class="col-lg-3">
            <div class="form-group">
              <label class="control-label"><?= $r=$row->city;?></label>
              <?= form_input(['name'=>$row->city, 'class'=>'form-control1', 'value'=>set_value($row->city,$data->$r),'required'=>'required']);?>             
            </div>
          </div>
         <?php }?>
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
     