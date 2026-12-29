  <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Add Matrix List</h3>
            <?= anchor('admin/price/criticalLog','View Matrix',['class'=>'btn btn-success pull-right']);?>
		<div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= esc($error_class,'attr');?>">
                      <strong><?= esc($error);?></strong>
                  </div>
                <?php endif;?>
              </div>
	 <div class="clearfix"></div>
  	    <div class="well1 white">
            <?= form_open_multipart('admin/price/import_critical_log_save',['class'=>'form-floating','autocomplete'=>'off'])?><?= csrf_field() ?>              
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
                          <option value="" <?php if(session()->get('login_id')==''){echo 'selected="selected"';}?>>All</option>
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
               <?= form_submit(['name'=>'importSubmitCriticalLog','value'=>'Import','class'=>'btn btn-primary'])?>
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
                                 <th> S1</th>
                                <th> S2</th>
                                <th> W1</th>
                                <th> W2</th>
                                <th> N1</th>
                                <th> N2</th>
                                <th> E1</th>
                                <th> E2</th>
                                <th> NE1</th>                                 
                             </tr>
                          </thead>
                          <tbody>
                               <tr><td>N1</td><td>62</td><td>64</td><td>53</td><td>56</td><td>43</td><td>50</td><td>62</td><td>66</td><td>82</td></tr>
                               <tr><td>S2</td><td>44</td><td>50</td><td>62</td><td>67</td><td>68</td><td>72</td><td>72</td><td>80</td><td>94</td></tr>
                          </tbody>
                        </table>
                      </div> 
                    </div> 
      </div>
    </div>
     
      
     
<script>
$(function(){ if ($.fn.select2) $('select[name="login_id"],select[name="panel"],select[name="vendor_id"]').each(function(){ if(!$(this).hasClass('select2-hidden-accessible')) $(this).select2({width:'100%'}); }); });
</script>
</div></div>