<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="">

    <title>Web Mingo Admin - Log in </title>
  
  <!-- Bootstrap 4.0-->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor_components/bootstrap/dist/css/bootstrap.min.css">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor_components/font-awesome/css/font-awesome.min.css">

  <!-- Ionicons -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/master_style.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/skins/_all-skins.css"> 
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">
<style type="text/css">
	.label-control {
    font-size: 14px;
    color: #333;
    padding: 0;
    display: inline-block;
}
	</style>
</head>
<body class="hold-transition">
<div class="login-box">
  <div class="login-logo">
    <img src="<?php echo base_url(); ?>front/img/header/logo-b.png" class="img-responsive">
  </div>
  <!-- /.login-logo -->
  <div class="login-box-body">
    <p class="login-box-msg">Sign in to start your session</p>

    <?php if($this->session->flashdata('success')!='')
            { ?>
                <div class="alert alert-success alert-dismissible">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <?php echo $this->session->flashdata('success'); ?>
                </div><?php } 
            if($this->session->flashdata('error')!='')
            {
              ?>
                <div class="alert alert-danger alert-dismissible">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <?php echo $this->session->flashdata('error'); ?>
                </div><?php
            } 
          $attributes=array('class' => 'form form-horizontal');
          echo form_open_multipart('',$attributes);
      ?>
      <span style="color:red;"> <?php echo validation_errors(); ?></span>
      <div class="form-group has-feedback">
        <input class="form-control" id="email" name="email" placeholder="Email address" type="text" value="" />
        <span class="form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
      <input class="form-control" id="password" name="password" placeholder="Password" type="password" value="" />
      </div>
      <div class="row">
        <div class="col-12 text-center">
          <button type="submit" id="btn_login" name="btn_login" value="Login" class="btn btn-primary btn-block btn-flat">Sign In</button>
          <br>
          <a href="#forgot" data-target="#forgot" data-toggle="modal" class="pull-right">Forgot Password?</a>
        </div>
        <!-- /.col -->
      </div>
      <?php echo form_close(); ?>
  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->
<!-- Modal -->
<div id="forgot" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Forgot Password</h4>
      </div>
      <div class="modal-body">
        <div class="form-group row">
        	<div class="col-sm-12">
        		<label class="label label-control">Registered Email</label>
        		<input type="text" placeholder="Enter Regsitered Email" class="form-control">
        		<span>4 Digit Secure Code will be sent</span>
        	</div>
        </div>
      </div>
      <div class="modal-footer text-right">
        <button type="button" class="btn btn-primary" data-target="#secure" data-toggle="modal"  data-dismiss="modal">Submit</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
  
<div id="secure" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Forgot Password</h4>
      </div>
      <div class="modal-body">
        <div class="form-group row">
        	<div class="col-sm-12">
        		<label class="label label-control">Secure Code</label>
        		<input type="text" placeholder="Enter 4 Digit Code" class="form-control">
        		<span>Password will be sent to your email</span>
        	</div>
        </div>
      </div>
      <div class="modal-footer text-right">
        <button type="submit" class="btn btn-primary">Reset Now</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

  <!-- jQuery 3 -->
  <script src="<?php echo base_url(); ?>assets/vendor_components/jquery/dist/jquery.min.js"></script>
  
  <!-- popper -->
  <script src="<?php echo base_url(); ?>assets/vendor_components/popper/dist/popper.min.js"></script>
  
  <!-- Bootstrap 4.0-->
  <script src="<?php echo base_url(); ?>assets/vendor_components/bootstrap/dist/js/bootstrap.min.js"></script>

</body>
</html>
