<!DOCTYPE HTML>
<html>
<head>
<title>Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
  <link rel="apple-touch-icon" href="<?= base_url('assets/images/favicon.png');?>">
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.png');?>">

 <?= link_tag('backend/css/style.css') ?>
<?= link_tag('backend/css/font-awesome.css') ?>
 <?= link_tag('backend/css/bootstrap.min.css') ?>
 <script src="<?= base_url('backend/js/jquery.min.js')?>"></script>
<!----webfonts--->
<link href='http://fonts.googleapis.com/css?family=Roboto:400,100,300,500,700,900' rel='stylesheet' type='text/css'>
<!---//webfonts--->  
<!-- Bootstrap Core JavaScript -->
<script src="<?= base_url('backend/js/bootstrap.min.js');?>"></script>
<style>
  .app-cam input[type="submit"], .btn-success1 {
    background: linear-gradient(180deg, #12111287 0%, #b63b3b 100%) !important;;
}
</style>
</head>
<body id="login1"> 
<?php $this->load->view('admin/dashboard_loader', ['initially_visible' => false]); ?>
    <div id="login">
  <div class="app-cam" >
      <div class="w-100">
           <div class="login-logo"><img src="<?= base_url("uploads/profile/{$logo}");?>"></div>
          <?php $error=$this->session->flashdata('login_faild');
           if($error):?>
           <div class="alert alert-dismissible alert-success"> <strong><?= $error;?></strong></div>
          <?php endif;?>
      </div>
      <?php if($this->session->flashdata('login_warning')){ ?>

        <div class="alert alert-warning">
            <?= $this->session->flashdata('login_warning'); ?>
        </div>

        <?php } ?>
      <?php if ($this->input->get('form_expired') === '1') { ?>
        <div class="alert alert-warning" role="alert">Your login form expired. Please enter your credentials and log in again.</div>
      <?php } ?>
      <?php echo form_open('admin/login/admin_login');?>
      <?php echo form_input(['name'=>'username','class'=>'text','placeholder'=>'Username','value'=>set_value('username')]);?>
      <?php echo form_error('username',"<p class='text-danger'>","</p>");?>        
      <?php echo form_password(['name'=>'password','class'=>'password','placeholder'=>'Password']);?>  
      <?php echo form_error('password',"<p class='text-danger'>","</p>");?>
       <input type="hidden" name="continue_login" value="<?= $this->session->flashdata('login_warning') ? '1' : ''; ?>">
      <div class="submit">                  
        <?php echo form_submit(['name'=>'submit','value'=>'Login','class'=>'btn btn-primary']);?>                
	    <?php echo form_close();?>
      </div>
  </div> 
</div>         
</body>
</html>
