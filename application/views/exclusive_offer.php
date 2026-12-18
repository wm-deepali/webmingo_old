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
	<link rel="stylesheet" href="//use.fontawesome.com/releases/v5.0.13/css/all.css">
	<link rel="stylesheet" href="<?php echo base_url();?>front/font/flaticon.css">
	<link rel="stylesheet" href="<?php echo base_url();?>front/css/bootstrap.offcanvas.min.css" />
	<link rel="stylesheet" href="<?php echo base_url();?>front/web-fonts/css/fontawesome-all.min.css" />
	<link rel="stylesheet" href="<?php echo base_url();?>front/css/responsive.css">
	<link rel="stylesheet" href="<?php echo base_url();?>front/css/webmingo_css.css" />
	<link rel="stylesheet" href="<?php echo base_url();?>front/css/bx.css" />
	<style type="text/css">
	.a-white{color: #fff;text-decoration:underline;}
	.a-white:hover, .a-white:focus {color: #fff;}
</style>
</head>
<body data-spy="scroll" data-offset="80">
	<div class="main-div-offer" style="background: url(<?php echo base_url(); ?>front/img/offer_bg.jpg);">
		<div class="top-header-wrap">
			<div class="container clearfix">
				<div class="header-contact">
					<ul class="fa-ul">
						<li class="mail">
							<a href="mailto:business@webmingo.com">
								<i class="fa-li fa fa-envelope-o fa-lg" aria-hidden="true"></i>
								<span class="hidden-xs">business [at] webmingo dot com</span>
							</a>
						</li>
						<li class="contact">
							<a href="tel:+917607770184">
								<span class="hidden-xs"><span>+91-7607770184</span></span>
							</a>
						</li>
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
									<a class="nav-link dropdown-toggle" href="javascript:void(0)" id="dropdown00" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">COMPANY PROFILE</a>
									<div class="dropdown-menu" aria-labelledby="dropdown00"> 
										<a class="dropdown-item" href="<?php echo base_url();?>about-us">ABOUT US</a> 
										<a class="dropdown-item" href="<?php echo base_url();?>life-at-webmingo">LIFE @ WEBMINGO</a> 
									</div>
								</li>

								<li class="dropdown mega-dropdown nav-item"> 
									<a href="javascript:void(0)" class="dropdown-toggle nav-link" id="dropdown02" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown">SERVICES <span class="caret"></span></a>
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
									<a class="nav-link dropdown-toggle" href="javascript:void(0)" id="dropdown00" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">CONTACT</a>
									<div class="dropdown-menu" aria-labelledby="dropdown00"> 
										<a class="dropdown-item" href="<?php echo base_url();?>enquiry">Enquiry</a> 
										<a class="dropdown-item" href="<?php echo base_url();?>contact-us">Contact Us</a> 
									</div>
								</li>
								
								<li class="nav-item header-login-btn"> <a href="<?php echo base_url();?>exclusive-offer"><img src="<?php echo base_url(); ?>front/img/offer.gif" alt="Webmingo Special Offer" class="img-responsive img-offer"></a>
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
			<section class="content-row content-row-color">
				<div class="container">
					<header class="content-header content-header-small content-header-uppercase">
						<h1>
							Exclusive <br>Offer
						</h1>
						<p>
						</p>
					</header>
				</div>
			</section>
		</section>
	</div>

	<div class="clearfix"></div>
	<section class="offer-section">
		<div class="container">
			<div class="row">
				<div class="col-sm-12">
					<h3 class="h3-offer">Get Dynamic Website <span>@ <i class="fas fa-rupee-sign"></i>2000/-</span> on purchase of <br>Web Hosting &amp; Domain <span>@ <i class="fas fa-rupee-sign"></i>1000/-</span> for one year <a href="#hosting_info" data-target="#hosting_info" data-toggle="modal"><i class="fa fa-question-circle"></i></a>.</h3>
				</div>
				<div class="col-md-7">
					<div class="offer-demo">
						<h5>Check Demo :-</h5>
						<a href="//webmingo.com/demo/administrator/" target="_blank">Admin Demo</a>
						<a href="//webmingo.com/demo/frontend/" target="_blank">Front Demo</a>
					</div>
					<div class="left-offer">
						<h5>Offer Details:</h5>
						<ul class="offer-ul">
							<li><span><i class="fa fa-check" aria-hidden="true"></i></span> 100% Full Dynamic Onepage Website <a href="#website_features" data-target="#website_features" data-toggle="modal"><span class="flag-get">What you get <i class="fa fa-question-circle"></i></span></a></li>
							<li><span><i class="fa fa-check" aria-hidden="true"></i></span>Responsive Mobile Version (Optimized to work on Smart-Phones and Tablets)</li>
							<li><span><i class="fa fa-check" aria-hidden="true"></i></span>User Friendly Admin Panel to Manage All Content, Images, Contact information etc</li>
							<li><span><i class="fa fa-check" aria-hidden="true"></i></span>Free One Year Maintenance</li>
							<li><span><i class="fa fa-check" aria-hidden="true"></i></span>Customization Charges Extra</li>
						</ul>
						
						<p class="under-line">
							<i>* For any query, please reach us at <a href="mailto:business@webmingo.com"><b>business [at] webmingo dot com</b></a>. Or you can call us at <a href="tel:+917607770184"><b>+91-7607770184</b></a> or leave a message on Whatsapp <a href="//wa.me/918009512345"><b>+91-8009512345</b></a></i>
						</p>
					</div>
					
				</div>
				<div class="col-md-5">
					<div class="booking-form">
						<div class="container">
							<div class="row">
								<div class="col-lg-12 col-xs-12 bg_offer">
									<div class="enq-form-head">
										<h3>Book Now</h3></div>
										<div class="registrationForm">
											<?php 
											if($this->session->flashdata('error')!='')
											{
												?>
												<div class="alert alert-danger">
													<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
													<?php echo $this->session->flashdata('error'); ?>
												</div><?php
											} 
											if($this->session->flashdata('success')!='')
											{ ?>
												<div class="alert alert-success">
													<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
													<?php echo $this->session->flashdata('success'); ?>
												</div><?php } 
												$attributes=array('class' => 'form form-horizontal');
												echo form_open_multipart('',$attributes);
												?>
												<span style="color:red;"> <?php echo validation_errors(); ?></span>
												<div class="form-group row">
													<div class="col-sm-6">
														<input type="text" class="form-control7" name="name" required placeholder="Full Name*">
													</div>
													<div class="col-sm-6">
														<input type="text" class="form-control7" name="email" placeholder="Email Address*">
													</div>
												</div>
												
												<div class="form-group row">
													<div class="col-sm-6">
														<input type="text" class="form-control7" name="business_entity" required placeholder="Business Entity Name*">
													</div>
													<div class="col-sm-6">
														<input type="text" class="form-control7" name="business_cat" placeholder="Business Category">
													</div>
												</div>
												
												<div class="form-group">
													<textarea cols="3" rows="2" class="form-control7" name="addr" placeholder="Address*" required=""></textarea>
												</div>
												
												<div class="form-group row">
													<div class="col-sm-6">
														<select class="form-control7" id="country" name="country">
															<option>Select Country</option>
															<?php foreach($countries as $country) { ?> 
															<option value="<?php print_r($country->id) ?>"><?php print_r($country->name) ?></option>
															<?php } ?>
														</select>
													</div>
													<div class="col-sm-6">
														<select class="form-control7" id="state" name="state">
															<option value="">Select State</option>
														</select>
													</div>
												</div>
												
												<div class="form-group row">
													<div class="col-sm-6">
														<select class="form-control7" name="city" id="city">
															<option value="">Select City</option>
														</select>
													</div>
													<div class="col-sm-6">
														<input type="text" class="form-control7" name="zipcode" placeholder="Zipcode">
													</div>
												</div>
												<input type="hidden" name="amount" value="3000">
												<div class="form-group">
													<input type="text" class="form-control7" name="describe" placeholder="Describe Your Poject">
												</div>
												<div class="form-group row">
													<div class="col-sm-12 text-white">
														<input type="checkbox" name="" required=""> I Agree to the <a href="<?php echo base_url(); ?>offer_terms" target="_blank" class="a-white">Terms &amp; Conditions</a>
													</div>
												</div>
												<div class="submitBtn">
													<button type="submit" class="btn btn-offer2" name="submit">Place Your Order</button>
												</div>
												<?php echo form_close(); ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<div class="clearfix"></div>
			<div id="hosting_info" class="modal fade" role="dialog" style="z-index: 99999999;">
				<div class="modal-dialog">

					<!-- Modal content-->
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h4 class="modal-title">Hosting Details</h4>
						</div>
						<div class="modal-body">
							<div class="left-offer">
								<ul class="offer-ul">
									<li><span><i class="fa fa-check" aria-hidden="true"></i></span>Single Domain (Extension: .com. .in, .co.in only)</a></li>
									<li><span><i class="fa fa-check" aria-hidden="true"></i></span>Unlimited Web Storage</li>
									<li><span><i class="fa fa-check" aria-hidden="true"></i></span>Upto 10 Email Accounts</li>
									<li><span><i class="fa fa-check" aria-hidden="true"></i></span>Free Maintenance &amp; Support</li>
								</ul>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
					</div>

				</div>
			</div>


			<div id="website_features" class="modal fade" role="dialog" style="z-index: 99999999;">
				<div class="modal-dialog">

					<!-- Modal content-->
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<h4 class="modal-title">Website Features</h4>
						</div>
						<div class="modal-body">
							<div class="left-offer">
								<ul class="offer-ul">
									<li><span><i class="fa fa-check" aria-hidden="true"></i></span>100% Dynamic Onepage Website</a></li>
									<li><span><i class="fa fa-check" aria-hidden="true"></i></span>Image &amp; Video Gallery</li>
									<li><span><i class="fa fa-check" aria-hidden="true"></i></span>Fully Mobile Responsive</li>
									<li><span><i class="fa fa-check" aria-hidden="true"></i></span>Client Testimonials</li>
									<li><span><i class="fa fa-check" aria-hidden="true"></i></span>Social Media Integration</li>
									<li><span><i class="fa fa-check" aria-hidden="true"></i></span>Contact Form (Manage from Admin Panel)</li>
								</ul>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
					</div>

				</div>
			</div>

			<script type="text/javascript">
				var baseurl = '<?php echo base_url(); ?>';
				$("#country").on('change',function(){
					country_id = $('#country :selected').val();
  // alert(country_id);
  $.ajax({
  	url: baseurl+"Front/fetch_state_by_country_id",
  	type: "POST",
  	data: {"country_id":country_id},
  	success: function(result)
  	{
  		$("#state").html(result);
  	}
  })
});
				$("#state").change(function(){
					var state_id = $('#state :selected').val();
					$.ajax({
						url: baseurl+"Front/fetch_city_by_state_id",
						type: "POST",
						data: {"state_id":state_id},
						success: function(result)
						{
							$("#city").html(result);
						}
					})
				});
			</script>