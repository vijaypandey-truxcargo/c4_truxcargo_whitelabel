  <div class="master-page clearfix">
        <div class="col-md-12 graphs">
	   <div class="xs">
  	    <h3 class="pull-left">Credit/Debit Wallet</h3>
            <?= anchor('admin/wallet/ ','View Recharge',['class'=>'btn btn-success pull-right']);?>
		<div class="col-lg-12">
          <?php $error=session()->getFlashdata('error');
                $error_class=session()->getFlashdata('error_class');
                if($error):?>
                  <div class="alert alert-dismissible <?= $error_class;?>">
                      <strong><?= $error;?></strong>
                  </div>
                <?php endif;?>
              </div>
	 <div class="clearfix"></div>
  	    <div class="well1 white">
            <?= form_open('admin/wallet/insert_wallet',['class'=>'form-floating']) ?><?= csrf_field() ?>              
          <fieldset>         
              <div class="col-lg-6">
               <div class="form-group">
              <label class="control-label"> Customer</label>
              <select name="login_id" class="form-control" required="required">
                  <option value=""> Select Any One</option>
                  <?php foreach ($data as $key):?>
                  <option value="<?= $key->id;?>" <?php if(set_value('login_id')==$key->id){ echo 'selected="selected"';}?>><?= $key->first;?> <?= $key->last;?> (<?= $key->username;?>)</option>
                  <?php endforeach; ?>
              </select>
             </div>
             </div>
              <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Transaction Type</label>
              <select name="type" required="required" class="form-control">
                  <option value="">Select Any One</option>
                  <option value="Credit" <?php if(set_value('type')=='Credit'){ echo 'selected="selected"';}?>>Credit</option>
                  <option value="Debit" <?php if(set_value('type')=='Debit'){ echo 'selected="selected"';}?>>Debit</option>
            </select>
             </div>
              </div>
               <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Amount</label>
              <input type="text" name="amount" required="required" class="form-control" onkeyup="checkInput(this)">                 
             </div>
             </div>
               <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Description</label>
              <input type="text" name="reason" required="required" class="form-control">                 
             </div>
             </div>
               <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Transaction Id</label>
              <input type="text" name="transaction" class="form-control" >                 
             </div>
             </div>
               <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Order Id</label>
              <input type="text" name="order_id" class="form-control" >                 
             </div>
             </div>
               <div class="col-lg-6">
              <div class="form-group">
              <label class="control-label">Status</label>
              <select name="status"  required="required" class="form-control" >
                  <option value="Confirm" <?php if(set_value('status')=='Confirm'){ echo 'selected="selected"';}?>>Confirm</option>
                  <option value="Cancelled" <?php if(set_value('status')=='Cancelled'){ echo 'selected="selected"';}?>>Cancelled</option>
               </select>
             </div>
             </div>
               <div class="col-lg-12">
            <div class="form-group">
               <?= form_submit(['name'=>'submit','value'=>'Add To Wallet','class'=>'btn btn-primary'])?>
             </div>
             </div>
          </fieldset>
         <?= form_close();?>
      </div>
    </div>
     