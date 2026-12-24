<div id="page-wrapper">
    <div class="col-md-12 graphs">
        <div class="xs" style="min-height: 500px">
            <h3 class="pull-left">Login User Panel</h3>
	  <div class="clearfix"></div>
          <div class="bs-example4" data-example-id="contextual-table" style="min-height: 300px" >
            <form method='post' action="<?= base_url() ?>admin/control/login" target="_blank" >
              <input type="hidden" name="<?= $this->security->get_csrf_token_name();?>" value="<?= $this->security->get_csrf_hash();?>" />
              <div class="col-lg-5">
                    <p class="input-group">
                      <select class="form-control" name="login_id">
                          <option value="All" <?php if($this->session->userdata('login_id')=='All'){echo 'selected="selected"';}?>>All Members</option>
                         <?php if($table=='registration'){
                          foreach ($data as $key){ ?>
                          <option value="<?= $key->id;?>"><?php echo $key->code.' - '.$key->first;?> </option>
                         <?php }} else { foreach ($data as $key){ ?>
                          <option value="<?= $key->login_id;?>"><?= $user($key->login_id);?> </option>
                         <?php } }?>
                      </select>   
                   </p>
                </div> 
             
              
                  <div class="col-lg-3" id="apply">
                  <p class="input-group">
                      <input type="submit" name="apply" value="Login" class="btn btn-primary">        
                  </p>                  
                  </div> 
                     </form>
                <div class="col-lg-12">   <span class=" alert-danger" id="error"></span></div>
           </div>
        </div>
    