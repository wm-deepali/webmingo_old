<!DOCTYPE html>
<html lang="zxx">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="author" content="Web Mingo">
  <link rel="icon" href="favicon.ico">
  <title><?php print_r($meta_data[0]->title); ?></title>
  <meta name="keywords" content="<?php print_r($meta_data[0]->keywords); ?>" />
  <meta name="description" content="<?php print_r($meta_data[0]->discription); ?>" />
  <link rel="stylesheet" href="<?php echo base_url();?>front/css/bootstrap.min.css" />
  <link rel="stylesheet" href="<?php echo base_url();?>front/css/style.css" />
  <link rel="stylesheet" href="<?php echo base_url();?>front/css/animate.css" />
  <link rel="stylesheet" href="<?php echo base_url();?>front/owlcarousel/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="<?php echo base_url();?>front/owlcarousel/assets/owl.theme.default.min.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.13/css/all.css">
  <link rel="stylesheet" href="<?php echo base_url();?>front/font/flaticon.css">
  <link rel="stylesheet" href="<?php echo base_url();?>front/css/bootstrap.offcanvas.min.css" />
  <link rel="stylesheet" href="<?php echo base_url();?>front/web-fonts/css/fontawesome-all.min.css" />
  <link rel="stylesheet" href="<?php echo base_url();?>front/css/responsive.css">
  <link rel="stylesheet" href="<?php echo base_url();?>front/css/webmingo_css.css" />
  <link rel="stylesheet" href="<?php echo base_url();?>front/css/bx.css" />
</head>

<body data-spy="scroll" data-offset="80">
  <div class="main-div-grad">
   <div class="top-header-wrap">
    <div class="container clearfix">
      <div class="header-contact">
        <ul class="fa-ul">
         <li class="mail">
          <a href="mailto:business@webmingo.com">
            <i class="fa-li fa fa-envelope-o fa-lg" aria-hidden="true"></i>
            <span class="hidden-xs">business@webmingo.com</span>
          </a>
        </li>
        <li class="contact">
          <a href="tel:+917607770184">
            <span class="hidden-xs"><span itemprop="telephone">+91-7607770184</span></span>
          </a>
        </li>
        <!--<li class="contact pay_now_white">
            <a href="#pay_now" data-target="#pay_now" data-toggle="modal">
              <img src="<?php echo base_url(); ?>front/img/pay.png">
            </a>
          </li>-->
      </ul>
    </div>
  </div>
</div>
<div class="main-header relative">
  <div class="top-header-nav-cs">
    <div class="container">
      <nav class="navbar navbar-expand-lg">
        <div class="overlay"></div>
        <a class="navbar-brand mr-auto logo-header" href="<?php echo base_url();?>"></a>
        <button class="menu-btn-span-bar ml-auto" type="button" id="navbarSideButton"> 
         <span></span> 
         <span></span> 
         <span></span> 
       </button>
       <div class="navbar-side" id="navbarSide">
         <ul class="navbar-nav ml-auto">
          <li class="nav-item"> <a class="nav-link" href="<?php echo base_url();?>">HOME</a> </li>
          <li class="nav-item dropdown"> 
            <a class="nav-link dropdown-toggle" href="#" id="dropdown00" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">COMPANY PROFILE</a>
            <div class="dropdown-menu" aria-labelledby="dropdown00"> 
              <a class="dropdown-item" href="<?php echo base_url();?>about-us">ABOUT US</a> 
              <a class="dropdown-item" href="<?php echo base_url();?>life-at-webmingo">LIFE @ WEBMINGO</a> 
            </div>
          </li>

          <li class="dropdown mega-dropdown nav-item"> 
           <a href="#" class="dropdown-toggle nav-link" id="dropdown02" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown">SERVICES <span class="caret"></span></a>
           <div class="dropdown-menu mega-dropdown-menu" aria-labelledby="dropdown02">
            <h5 class="head-mega-tittle">our <span>services</span></h5>
            <div class="row justify-content-md-center main-mega-a-service"> 
              <a href="<?php echo base_url();?>web-designing"> <i class="fab fa-html5"></i> Web Desigining </a> 
              <a href="<?php echo base_url();?>ecommerce-development"> <i class="flaticon-badge"></i> Ecommerce &amp; CMS </a> 
              <a href="<?php echo base_url();?>digital-marketing"> <i class="fa fa-search"></i> Digital Marketing </a> 
              <a href="<?php echo base_url();?>design-and-branding"> <i class="flaticon-pie-chart"></i> Design &amp; Branding </a> 
              <a href="<?php echo base_url();?>erp-and-crm-softwares"> <i class="flaticon-piggy-bank-1"></i> ERP &amp; CRM Softwares </a> 
              <a href="<?php echo base_url();?>mobile-app-development"> <i class="fab fa-android"></i> Mobile App Developement </a> 
              <a href="<?php echo base_url();?>shopify-and-wordpress-development"> <i class="fa fa-globe"></i> Shopify &amp; Wordpress Development </a> 
            </div>
          </div>
        </li>

        <li class="nav-item"> <a class="nav-link" href="<?php echo base_url();?>our-works">OUR WORKS</a> </li>

        <li class="nav-item dropdown"> 
			<a class="nav-link dropdown-toggle" href="#" id="dropdown00" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">CONTACT</a>
			<div class="dropdown-menu" aria-labelledby="dropdown00"> 
					<a class="dropdown-item" href="<?php echo base_url();?>enquiry">Enquiry</a> 
					<a class="dropdown-item" href="<?php echo base_url();?>contact-us">Contact Us</a> 
			</div>
		</li>
							
		<li class="nav-item header-login-btn"> <a href="<?php echo base_url();?>exclusive-offer"><img src="<?php echo base_url(); ?>front/img/offer.gif" class="img-responsive img-offer"></a>
		</li>
		<li class="nav-item header-regsiter-btn"> <a class="wow fadeInUp" href="#pay_now" data-target="#pay_now" data-toggle="modal">PAY NOW</a> </li>
      </ul>
    </div>
  </nav>
</div>
</div>
</div>
<section id="content">
 <!-- Content Row -->
 <section class="content-row content-row-color content-row-clouds">
  <div class="container">
   <header class="content-header content-header-small content-header-uppercase">
    <h1>
    <?php if($paymenInfo[0]->payment_status=="1") { ?> 
    Thank You
     <?php } else if($paymenInfo[0]->payment_status!="1") { ?>
     Oops!
     <?php }?>
   </h1>
   <p>
      <?php if($paymenInfo[0]->payment_status=="1") { ?> 
    You'll received an confirmation on email
     <?php } else if($paymenInfo[0]->payment_status!="1") { ?>
   if you're facing any issue please contact us
     <?php }?>
   </p>
 </header>
</div>
</section>
</section>
</div>
<style type="text/css">
.order-success {
  max-width: 550px;
  margin: 70px auto;
  text-align: center;
}
.order-success i {
  border: 2px solid #0088cc;
  color: #0088cc;
  height: 97px;
  width: 97px;
  border-radius: 50%;
  font-size: 30px;
  line-height: 93px;
}
.order-success h6 {
  font-weight: 600;
  margin-top: 20px;
  font-size: 35px;
}
</style>
<?php if($paymenInfo[0]->payment_status=="1") { ?> 
<section class="g">
  <div class="container"> 
    <div class="order-success"> <i class="fa fa-check"></i>
      <h6>Congratulations! </h6>
      <p><?php print_r($paymenInfo[0]->name); ?> for placing your order for "<?php print_r($item_info[0]->service_name); ?>". <br>Your Transaction id: <b><?php print_r($paymenInfo[0]->transaction_id); ?></b></p>
      <p>Your payment has been successfully completed. You will receive a confirmation email within a few minutes. If you do not receive confirmation please contact us on email : 
        <a href="mailto:support@webmingo.com">support@webmingo.com</a> </p>
      <a href="<?php echo base_url(); ?>" class="btn btn-primary">Back to Home</a> 
    </div>
  </div>
</section>
  <?php } else if($paymenInfo[0]->payment_status!="1") { ?>
  <section class="g">
    <div class="container"> 
      <div class="order-success"> <i class="fa fa-times"></i>
        <h6>Oops! </h6>
        <p><?php print_r($paymenInfo[0]->name); ?> for placing your order for "<?php print_r($item_info[0]->service_name); ?>".<br>Your Order Id: <b><?php print_r($paymenInfo[0]->order_id); ?></b></p>
        <p>Your payment has been failed. If you're facing any issues please contact us on email :
        <a href="mailto:business@webmingo.com">business@webmingo.com</a> </p>
        <a href="<?php echo base_url(); ?>" class="btn btn-primary">Back to Home</a> 
      </div>
    </div>
</section> <?php } ?>