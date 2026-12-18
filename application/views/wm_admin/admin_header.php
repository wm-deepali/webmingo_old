<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="<?php echo base_url(); ?>images/favicon.ico">
    <title>Webmingo Admin</title>
  <!-- Bootstrap 4.0-->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor_components/bootstrap/dist/css/bootstrap.css">
  <!-- Bootstrap 4.0-->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor_components/bootstrap/dist/css/bootstrap-extend.css">
  <!-- font awesome -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor_components/font-awesome/css/font-awesome.css">
  
  <!-- ionicons -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor_components/Ionicons/css/ionicons.css">
  
  <!-- theme style -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/master_style.css">
  
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/skins/_all-skins.css">
  
  <!-- weather weather -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor_components/weather-icons/weather-icons.css">
  
  <!-- jvectormap -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor_components/jvectormap/jquery-jvectormap.css">
  
  <!-- date picker -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.css">
  
  <!-- daterange picker -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor_components/bootstrap-daterangepicker/daterangepicker.css">
  
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.css">
  
  <!-- google font -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">
<script src="<?php echo base_url(); ?>js/tinymce/tinymce.min.js"></script>
<script type="text/javascript">
tinymce.init({
    selector: "textarea#content",
    theme: "modern",
    plugins: [
        "advlist autolink lists link image charmap print preview hr anchor pagebreak",
        "searchreplace wordcount visualblocks visualchars code fullscreen",
        "insertdatetime media nonbreaking save table contextmenu directionality",
        "emoticons template paste textcolor colorpicker textpattern"
    ],
    toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
    toolbar2: "print preview media | forecolor backcolor emoticons",
    image_advtab: true,
    templates: [
        {title: 'Test template 1', content: 'Test 1'},
        {title: 'Test template 2', content: 'Test 2'}
    ]
});
</script>
     
  </head>

<body class="hold-transition skin-blue sidebar-mini sidebar-collapse">
<div class="wrapper">

  <header class="main-header">
    <!-- Logo -->
    <a href="index.php" class="logo">
      
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">     
          <!-- Messages: style can be found in dropdown.less-->
          <li class="dropdown messages-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-envelope"></i>
              <span class="label label-success">5</span>
            </a>
            <ul class="dropdown-menu scale-up">
              <li class="header">You have 5 messages</li>
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu inner-content-div">
                  <li>
                    <a href="#">
                      <div class="pull-left">
                        <img src="<?php echo base_url(); ?>assets/images/user4-128x128.jpg" class="rounded-circle" alt="User Image">
                      </div>
                      <div class="mail-contnet">
                         <h4>
                          Hello
                          <small><i class="fa fa-clock-o"></i> 2 days</small>
                         </h4>
                         <span> Hello Hello Hello Hello</span>
                      </div>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="footer"><a href="#">See all e-Mails</a></li>
            </ul>
          </li>
          <!-- Notifications: style can be found in dropdown.less -->
          <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-bell"></i>
              <span class="label label-warning">7</span>
            </a>
            <ul class="dropdown-menu scale-up">
              <li class="header">You have 7 notifications</li>
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu inner-content-div">
                  <li>
                    <a href="#">
                      <i class="fa fa-user text-red"></i> Hello Hello Hello Hello 
                    </a>
                  </li>
                </ul>
              </li>
              <li class="footer"><a href="#">View all</a></li>
            </ul>
          </li>
          <!-- Tasks: style can be found in dropdown.less -->
          <li class="dropdown tasks-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-flag"></i>
              <span class="label label-danger">6</span>
            </a>
            <ul class="dropdown-menu scale-up">
              <li class="header">You have 6 tasks</li>
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu inner-content-div">
                  <li><!-- Task item -->
                    <a href="#">
                      <h3>
                       Hello
                        <small class="pull-right">90%</small>
                      </h3>
                      <div class="progress xs">
                        <div class="progress-bar progress-bar-primary" style="width: 90%" role="progressbar"
                             aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">
                          <span class="sr-only">90% Complete</span>
                        </div>
                      </div>
                    </a>
                  </li>
                  <!-- end task item -->
                </ul>
              </li>
              <li class="footer">
                <a href="#">View all tasks</a>
              </li>
            </ul>
          </li>
          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="<?php echo base_url(); ?>assets/images/avatar.png" class="user-image rounded-circle" alt="Image">
            </a>
            <ul class="dropdown-menu scale-up">
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left">
                  <a href="<?php echo base_url(); ?>wm_admin/my_account" class="btn btn-block btn-primary">My Account</a>
                </div>
                <div class="pull-right">
                <a href="<?php echo base_url(); ?>wm_admin/logout" class="btn btn-block btn-danger">Log out</a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>
  <aside class="main-sidebar">
    <section class="sidebar">
      <div class="user-panel">
        <div class="image float-left">
          <img src="<?php echo base_url(); ?>assets/images/avatar.png" class="rounded" alt="Logo">
        </div>
        <div class="info float-left">
          <p>Web Mingo</p>
        </div>
      </div>
      <ul class="sidebar-menu" data-widget="tree">        
        <li class="header">Main Menu</li>
        <li class="active">
          <a href="wm_home">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>
         <li class="treeview">
          <a href="#">
            <i class="fa fa-pencil"></i>
            <span>Form Management</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_enquiry"><i class="fa fa-circle-o"></i>Contact Enquiry </a></li>
          	<li><a href="<?php echo base_url(); ?>wm_admin/manage_career_enquiry"><i class="fa fa-circle-o"></i>Career Enquiry</a></li>
          	<li><a href="<?php echo base_url(); ?>wm_admin/manage_quotation"><i class="fa fa-circle-o"></i>Quotation Enquiry</a></li>
          	<li><a href="<?php echo base_url(); ?>wm_admin/manage_quotation_from_exclusive_offer"><i class="fa fa-circle-o"></i>Quotation From Special Offer</a></li>
          	<li><a href="<?php echo base_url(); ?>wm_admin/digital_marketting_leads"><i class="fa fa-circle-o"></i>Digital Marketting Leads</a></li>
          </ul>
        </li>
         
        <!--<li class="">
          <a href="<?php echo base_url(); ?>wm_admin/easy_mode">
            <i class="fa fa-thumbs-up"></i> <span>Easy Mode</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>-->
        
        <li class="treeview">
          <a href="#">
            <i class="fa fa-list"></i>
            <span>Order Management</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_success_orders"><i class="fa fa-circle-o"></i>Success Orders </a></li>
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_failed_orders"><i class="fa fa-circle-o"></i>Pending Orders </a></li>
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_orders"><i class="fa fa-circle-o"></i>All Orders </a></li>
          </ul>
        </li>
        
        <li class="treeview">
          <a href="#">
            <i class="fa fa-inr"></i>
            <span>Payment Management</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_success_payment"><i class="fa fa-circle-o"></i>Success Payment </a></li>
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_failed_payment"><i class="fa fa-circle-o"></i>Pending Payment </a></li>
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_payment"><i class="fa fa-circle-o"></i>All Payment </a></li>
          </ul>
        </li>
        
        <li class="treeview">
          <a href="#">
            <i class="fa fa-tasks"></i>
            <span>Manage Landing Page</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_country"><i class="fa fa-circle-o"></i>Manage Country</a></li>
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_service_category"><i class="fa fa-circle-o"></i>Manage Service Category</a></li>
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_service_details"><i class="fa fa-circle-o"></i>Manage Service Details</a></li>
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_seo_tags"><i class="fa fa-circle-o"></i>Manage Seo Tags</a></li>
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_landing_enqiry"><i class="fa fa-circle-o"></i>Manage Landing Enquiry</a></li>
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_worldcup_leads"><i class="fa fa-circle-o"></i>Manage WorldCup Leads</a></li>
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_ecommerce_leads"><i class="fa fa-circle-o"></i>Manage E-Commerce Leads</a></li>
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_subscribers"><i class="fa fa-circle-o"></i>Manage Subscribers</a></li>
          </ul>
        </li>
        
        <li class="treeview">
          <a href="#">
            <i class="fa fa-search-plus"></i>
            <span>SEO Management</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?php echo base_url(); ?>wm_admin/manage_meta"><i class="fa fa-circle-o"></i>Manage Meta</a></li>
            <!--<li><a href="<?php echo base_url(); ?>wm_admin/manage_footer_pages"><i class="fa fa-circle-o"></i>Footer Pages</a></li>-->
          </ul>
        </li>
        
        
        
        
        
         <li class="treeview">
          <a href="#">
            <i class="fa fa-address-book"></i>
            <span>E-Commerce Inquiries</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="<?php echo base_url(); ?>wm_admin/landing_page_enquiry"><i class="fa fa-bullhorn"></i>Recent Inquries</a></li>
            <li><a href="<?php echo base_url(); ?>wm_admin/invalid_leads"><i class="fa fa-times"></i>Invalid Leads</a></li>
            <!--<li><a href="<?php echo base_url(); ?>wm_admin/manage_footer_pages"><i class="fa fa-circle-o"></i>Footer Pages</a></li>-->
          </ul>
        </li>
        
        
        
      <!--  <li class="active">
          <a href="<?php echo base_url(); ?>wm_admin/landing_page_enquiry">
            <i class="fa fa-pencil"></i> <span>Landing Page Enquiry</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>
        <li>
            <a href="<?php echo base_url('wm_admin/invalid_leads'); ?>"><i class="fa fa-ban"></i> <span>Invalid Leads</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span></a>
        </li> -->
      </ul>
    </section>
  </aside>
