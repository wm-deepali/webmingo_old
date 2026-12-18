<?php
    $category = $this->db->select("*")->from("wm_service_category")->where("status",'active')->get()->result();
    $symbol = $this->db->select("symbol")->from("manage_country")->where(["status"=>'active','country_name'=>$this->uri->segment(1)])->get()->row();

    $active_class = 0;
    $category_name = '';
    $cat_name = '';
    $services = '';    

    foreach($category as $key){
        $current_tab = "";
        if(!$active_class) {
            $active_class = 1;
            $current_tab = 'active';
        }

        $category_name .= '<li class="is-'.$current_tab.'"><a href="#tabs'.$key->id.'" category_id="'.$key->id.'">'.$key->category_name.'</a></li>';

        $cat_name .= '<option value="#tabs'.$key->id.'">'.$key->category_name.'</option>';

        $services .='<div id="tabs'.$key->id.'" class="tab-contents"><div class="row">';
        $query = $this->db->select('*')->from('wm_manage_services')->where(['cat_id'=>$key->id,'status'=>'active','country_id'=>$this->uri->segment(1)])->order_by('id','ASC')->get()->result();
           foreach ($query as $value) 
           {    
            $services .='<div class="col-md-3 mrgn-btm col-sm-6">
                        <div class="product-box">
                           <div class="product-text">
                              <h3 service_id="'.$value->id.'">'.$value->service_name.'</h3>';

            if(strlen($value->short_description) > 50 || $value->details_description !="")
            {
              $services .='<p style="color:#666;line-height:22px;">'.substr($value->short_description,0,27).' <a href="javascript:void(0)" class="detailsLanding" lid='.$value->id.' style=" color:#fff; padding:0; width:19px; height:20px; border-radius:50px; font-size:12px; margin-left:5px;">?</a></p>';
            }
            
            else{
              $services .='<p style="color:#666;line-height:22px;">'.$value->short_description.'</p>';
            }


            $services .='<p>'.$symbol->symbol.' '.$value->offered_price.' <small style="color:#999;"><del>'.$symbol->symbol.' '.$value->mrp.'</del></small><span class="text-dark"> -'.$value->discount.'%</span></p>
                              <a href="javascript:void(0)" class="humburger"><!--<span class="iconify" data-icon="fluent:arrow-import-20-regular" style="font-size: 20px;"></span>--> Get Free Consultation</a>
                           </div>
                        </div>
                     </div>';            
           }             
           $services .='</div></div>';
    }
?>

<!-- Modal -->
<div id="detailsLanding" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"style="display: none;"></div>

<!doctype html>
<html lang="en">
   <head>
      <!-- meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title><?= $seo_tag[0]->meta_title; ?>></title>
        <meta name="description" content="<?= $seo_tag[0]->meta_description; ?>">
        <meta name="keyword" content="<?= $seo_tag[0]->meta_keywords; ?>">
        <link rel="canonical" href="<?= $seo_tag[0]->canonical_link; ?>"/>
        <meta property="article:publisher" content="<?= $seo_tag[0]->publisher; ?>" />
    
        <meta property="og:locale" content="<?= $seo_tag[0]->og_locale; ?>" />
        <meta property="og:type" content="<?= $seo_tag[0]->og_type; ?>" />
        <meta property="og:url" content="<?= $seo_tag[0]->og_url; ?>" />
        <meta property="og:title" content="<?= $seo_tag[0]->og_title; ?>" />
        <meta property="og:description" content="<?= $seo_tag[0]->og_description; ?>" />
        <meta property="og:image" content="<?= $seo_tag[0]->og_img_url; ?>" />
    
        <meta name="twitter:card" content="<?= $seo_tag[0]->twitter_card; ?>" />
        <meta name="twitter:creator" content="<?= $seo_tag[0]->twitter_creator; ?>">
        <meta name="twitter:site" content="<?= $seo_tag[0]->twitter_site; ?>" />
        <meta name="twitter:title" content="<?= $seo_tag[0]->twitter_title; ?>" />
        <meta name="twitter:image" content="<?= $seo_tag[0]->twitter_img_url; ?>" />
        <meta name="twitter:description" content="<?= $seo_tag[0]->twitter_description; ?>" />
        <meta name="twitter:domain" content="<?= $seo_tag[0]->twitter_domain; ?>">
        
      <!-- Bootstrap CSS -->
      <link rel="stylesheet" href="<?= base_url();?>front/landing/css/bootstrap.min.css">
      <link rel="stylesheet" href="<?= base_url();?>front/landing/css/style.css">
      <link href="<?= base_url();?>front/landing/css/owl.carousel.css" rel="stylesheet">
      <link rel="stylesheet" type="text/css" href="<?= base_url();?>front/landing/css/ionicon.min.css">
      <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"/>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
      <script src="https://code.iconify.design/2/2.0.3/iconify.min.js"></script>
      <link href="<?= base_url();?>front/landing/images/favicon.svg" rel="shortcut icon" type="image/x-icon">
     
      <!-- Global site tag (gtag.js) - Google Ads: 10868669389 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-10868669389"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-10868669389');
</script>
     
     <!-- Event snippet for Page view conversion page -->
<script>
  gtag('event', 'conversion', {'send_to': 'AW-10868669389/BtodCOmmi7wDEM33yr4o'});
</script>

      <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5C3MCVT');</script>
<!-- End Google Tag Manager -->

   </head>
   <body>
       <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5C3MCVT"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
      <div class="humburger-menu">
         <span class="close-sidebar"><i class="fa-solid fa-xmark"></i></span>
         <form id="btn_general_info1" method="post">
            <div class="form-col pdt">
                <h4>Welcome to Web Mingo | Website Designing | Mobile Apps | Digital Marketing</h4>
                <h2>Get in touch with us</h2>
               <div class="form-group">
                  <input type="hidden" name="country" value="<?= $this->uri->segment(1);?>">
                  <input type="text" class="form-control" placeholder="First Name" name="first_name" id="first_name1">
                  <span style="color:red"><?= form_error('first_name');?></span>
               </div>
               <div class="form-group">
                  <input type="text" class="form-control" placeholder="Last Name" name="last_name" id="last_name1">
                  <span style="color:red"><?= form_error('last_name');?></span>
               </div>
               <div class="form-group">
                  <input type="number" class="form-control" placeholder="Contact Number" name="contact" id="contact1">
               </div>
               <div class="form-group">
                  <input type="email" class="form-control" placeholder="Email Id" name="email" id="email1">
               </div>
               <div class="form-group">
                  <select class="form-control" name="category" id='category'>
                     <option value="" selected="">Select Category</option>
                     <?php if(count($category)>0){ foreach($category as $data):?>
                       <option value="<?php print_r($data->id);?>"><?php print_r($data->category_name);?></option>
                     <?php endforeach; } else{ ?>
                      <option value="">No Category Added Yet</option><?php } ?>
                  </select>
               </div>
               <div class="form-group">
                  <select class="form-control" name="service" id='service'>
                     <option value="" selected="">Select Service</option>
                  </select>
               </div>
               <div class="form-group">
                  <textarea class="form-control text" rows="3" name="details" id="details1"></textarea>
               </div>
               <button type="submit" class="main-btn" name="submit" id="member_register_btn1">Send Message</button>
            </div>
         </form>
      </div>
      <div class="overlay"></div>
      <header class="header">
         <div class="top-strip">
            <div class="container-fluid">
               <div class="tp-header">
                  <div class="logo">
                     <a href="#" class="brand"><img src="<?= base_url();?>front/landing/images/logo.svg" alt="Logo"/></a>
                  </div>
                  <div class="tp-social">
                     <div class="call-social d-flex justify-content-md-end justify-content-center">
                        <div class="contact-icon">
                           <ul>
                              <li><a href="tel:+917607770184" class="call"><span class="iconify" data-icon="ph:phone-call-light"></span></a></li>
                              <li><a href="https://wa.me/+917607770184" class="whatsapp"><span class="iconify" data-icon="ph:whatsapp-logo-light"></span></a></li>
                              <li><a href="https://join.skype.com/invite/ynzUmb3KjncZ" class="skype"><span class="iconify" data-icon="uit:skype-alt" ></span></a></li>
                              <li><a href="mailto:business@webmingo.com" class="mail"><span class="iconify" data-icon="ph:envelope-simple-thin"></span></a></li>
                              <li><a href="#" class="home"><span class="iconify" data-icon="mdi-light:home"></span></a></li>
                           </ul>
                        </div>
                        <div class="back-to-home">
                           <a href="https://www.webmingo.com" class="main-btn humburger">Go to Main Website</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </header>
      <div class="banner-bg">
         <div class="container-fluid">
            <div class="row">
               <div class="col-lg-8">
                  <div class="banner-slider">
                     <div class="home_slider owl-carousel owl-theme">
                        <div class="item">
                           <div class="container">
                              <div class="bgHeading">
                                 <h2>We help your Business Shine on the web</h2>
                                 <p>Give your business the power of a creative and highly responsive website. Let our experts help you in building your business better and faster with a great website.</p>
                                 <a href="javascript:void(0)" class="main-btn humburger">Get Started</a>
                              </div>
                           </div>
                        </div>
                        <div class="item">
                           <div class="container">
                              <div class="bgHeading">
                                 <h2>Build the voice of your Brand Digitally</h2>
                                 <p>Enhance engagement and lift your business to new heights with the best digital marketing services. Talk to our experts for more!</p>
                                 <a href="javascript:void(0)" class="main-btn humburger">Get Started</a>
                              </div>
                           </div>
                        </div>
                        <div class="item">
                           <div class="container">
                              <div class="bgHeading">
                                 <h2>Get the Best Mobile Application for your Business</h2>
                                 <p>Get your dream application with Web Mingo’s application designing and development services to help your business gain momentum. We create apps that are compatible with iOS as well as Android.</p>
                                 <a href="javascript:void(0)" class="main-btn humburger">Get Started</a>
                              </div>
                           </div>
                        </div>
                        <div class="item">
                           <div class="container">
                              <div class="bgHeading">
                                 <h2>Let your Graphics speak about your Business</h2>
                                 <p>We can help you with designing graphics that will show and speak about your business. Get professional graphics for your posts by our experts.</p>
                                 <a href="javascript:void(0)" class="main-btn humburger">Get Started</a>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="form-col">
                     <h4>Welcome to Web Mingo</h4>
                     <h2>Get in touch with us</h2>
                     <form id="btn_general_info" method="post">
                        <div class="row">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <input type="hidden" name="country" value="<?= $this->uri->segment(1);?>">
                                 <input type="text" class="form-control" placeholder="First Name" name="first_name" id="first_name">
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <input type="text" class="form-control" placeholder="Last Name" name="last_name" id="last_name">
                              </div>
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <input type="number" class="form-control" placeholder="Contact Number" name="contact" id="contact">
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <input type="email" class="form-control" placeholder="Email Id" name="email" id="email">
                              </div>
                           </div>
                        </div>
                        <div class="form-group">
                          <select class="form-control" name="category" id='category_id'>
                             <option value="" selected="">Select Category</option>
                             <?php if(count($category)>0){ foreach($category as $data):?>
                               <option value="<?php print_r($data->id);?>"><?php print_r($data->category_name);?></option>
                             <?php endforeach; } else{ ?>
                              <option value="">No Category Added Yet</option><?php } ?>
                          </select>
                       </div>
                        
                        <div class="form-group">
                           <select class="form-control" name="service" id="service_id">
                              <?php if(count($service)>0){ foreach($service as $data):?>
                               <option value="<?php print_r($data->id);?>"><?php print_r($data->service_name);?></option>
                             <?php endforeach;  } else{ ?>
                              <option value="">Not Any Select Service Added Yet</option><?php } ?>
                           </select>
                        </div>
                        <div class="form-group">
                           <textarea class="form-control text" rows="3" name="details" id="details_id"></textarea>
                        </div>
                        <button type="submit" class="main-btn" id="member_register_btn">Send Message</button>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="product-col-wrap">
         <div class="container">
            <div class="main-heading">We can be your creative solution provider</div>
            
            <p class="m-auto ws mb-3">We are a one-stop-solution for all your creative needs helping and guiding you in establishing and expanding your business.</p>
            <div class="tabs">
               <div class="tab-button-outer">
                  <ul id="tab-button">
                     <?= $category_name;?>
                  </ul>
               </div>
               <div class="tab-select-outer">
                  <select id="tab-select">
                     <?= $cat_name; ?>
                  </select>
               </div>
               <?= $services; ?>
            </div>
         </div>
      </div>
      <div class="mbl">
      <div class="form-col">
                     <h4>Welcome to Web Mingo</h4>
                     <h2>Get in touch with us</h2>
                     <form id="btn_general_info" method="post">
                        <div class="row">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <input type="hidden" name="country" value="<?= $this->uri->segment(1);?>">
                                 <input type="text" class="form-control" placeholder="First Name" name="first_name" id="first_name">
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <input type="text" class="form-control" placeholder="Last Name" name="last_name" id="last_name">
                              </div>
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <input type="number" class="form-control" placeholder="Contact Number" name="contact" id="contact">
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <input type="email" class="form-control" placeholder="Email Id" name="email" id="email">
                              </div>
                           </div>
                        </div>
                        <div class="form-group">
                          <select class="form-control" name="category" id='category_id'>
                             <option value="" selected="">Select Category</option>
                             <?php if(count($category)>0){ foreach($category as $data):?>
                               <option value="<?php print_r($data->id);?>"><?php print_r($data->category_name);?></option>
                             <?php endforeach; } else{ ?>
                              <option value="">No Category Added Yet</option><?php } ?>
                          </select>
                       </div>
                        
                        <div class="form-group">
                           <select class="form-control" name="service" id="service_id">
                              <?php if(count($service)>0){ foreach($service as $data):?>
                               <option value="<?php print_r($data->id);?>"><?php print_r($data->service_name);?></option>
                             <?php endforeach;  } else{ ?>
                              <option value="">Not Any Select Service Added Yet</option><?php } ?>
                           </select>
                        </div>
                        <div class="form-group">
                           <textarea class="form-control text" rows="3" name="details" id="details_id"></textarea>
                        </div>
                        <button type="submit" class="main-btn" id="member_register_btn">Send Message</button>
                     </form>
                  </div>
      </div>
      <div class="about-sec bg">
         <div class="container">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <div class="abt-img"><img src="<?= base_url();?>front/landing/images/about.jpg" alt="About Image"/></div>
               </div>
               <div class="col-md-6">
                  <div class="abt-cntn">
                     <div class="main-heading">Introduction</div>
                     <p><b style="color: black;">Web Mingo</b> is one of the best and highly result-oriented IT companies offering a range of services. We have experts and experienced team members offering their services to a number of clients. Choosing our services will help you with developing and evolving your business better. Here are a few reasons why you should choose us; we have:
                        <br>
                        <br>• 10+ years of industry experience
                        <br>• Use of latest technologies
                        <br>• Best and affordable package on offer
                        <br>• Complete client Satisfaction
                        <br>• Considerable recurring client ratio</br>
                     </p>
                     <a href="javascript:void(0)" class="main-btn humburger " onclick="openNav()">GET A CALL BACK</a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="about-sec">
         <div class="container">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <div class="abt-cntn">
                     <div class="main-heading">Website Designing & Development</div>
                     <p>Getting a powerful, intuitive, and responsive website can give your business a much needed boost. Don’t forget that your website is going to promote your business 24*7.
                     </p>
                     <a href="javascript:void(0)" class="main-btn  humburger ">GET A CALL BACK</a>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="abt-img"><img src="<?= base_url();?>front/landing/images/website-design-development.jpeg" alt="Website Designing & Development"/></div>
               </div>
            </div>
         </div>
      </div>
      <div class="about-sec pt-0">
         <div class="container">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <div class="abt-img wmt"><img src="<?= base_url();?>front/landing/images/service-2.jpg" alt="Digital Markerting Service"/></div>
                  <div class="abt-cntn mobile">
                     <div class="main-heading">Digital Marketing Services</div>
                     <p>You can now boost your business and sales by increasing the visibility and accessibility of your website with the best digital marketing practices.</p>
                     <a href="javascript:void(0)" class="main-btn  humburger " onclick="openNav()">GET A CALL BACK</a>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="abt-cntn wmt">
                     <div class="main-heading">Digital Marketing Services</div>
                     <p>You can now boost your business and sales by increasing the visibility and accessibility of your website with the best digital marketing practices.</p>
                     <a href="javascript:void(0)" class="main-btn  humburger " onclick="openNav()">GET A CALL BACK</a>
                  </div>
                  <div class="abt-img mobile"><img src="<?= base_url();?>front/landing/images/service-2.jpg" alt="Digital Markerting Service"/></div>
               </div>
            </div>
         </div>
      </div>
       <div class="about-sec pt-0">
         <div class="container">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <div class="abt-cntn">
                     <div class="main-heading">Logo & Graphic Design</div>
                     <p>Your Logo is your brand’s identity so ensure that it justifies your work. Get it aligned with your business and see how your sales see a J-Curve, We have a team of expert graphic designers capable of creating
                        intriguing graphics and images for promotional or advertising materials.</p>
                     <a href="javascript:void(0)" class="main-btn  humburger ">GET A CALL BACK</a>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="abt-img"><img src="<?= base_url();?>front/landing/images/logoandgraphicdesign.jpg" alt="Logo & Graphic Design"/></div>
               </div>
            </div>
         </div>
      </div>
      <div class="about-sec bg">
         <div class="container">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <div class="abt-img"><img src="<?= base_url();?>front/landing/images/Mobileapplication.jpg" alt="Android & iOS Application"/></div>
               </div>
               <div class="col-md-6">
                  <div class="abt-cntn">
                     <div class="main-heading">Android & iOS Application</div>
                     <p>If you want to market your services and products directly to your clients, then there might not be a better way, other than Mobile Applications, We develop data-driven mobile applications to ensure uninterrupted
                        workflow, seamless integration, and optimal user experience. 
                     </p>
                     <a href="javascript:void(0)" class="main-btn humburger " onclick="openNav()">GET A CALL BACK</a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="offredc">
         <div class="container">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <div class="abt-cntn">
                     
                     <div class="main-heading">Choose from our tailored IT services</div>
                     <p>The experts of Web Mingo are well-equipped to cater to all your digital needs that would help in making your business better and bigger.</p>
                     <a href="javascript:void(0)" class="main-btn  humburger ">GET A CALL BACK</a>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="row">
                     <div class="col-md-6 col-sm-6">
                        <div class="offer-box">
                           <div class="offer-icon"><img src="<?= base_url();?>front/landing/images/graphic-design.svg" alt="E Commerce Website"/></div>
                           <h3>E-Commerce Website</h3>
                           <p>Get Single & Multivendor E-Commerce Website at affordable price.</p>
                           <a href="javascript:void(0)" class="humburger"><span class="iconify" data-icon="fluent:arrow-import-20-regular" style="font-size: 20px;"></span></a>
                        </div>
                     </div>
                     <div class="col-md-6 col-sm-6">
                        <div class="offer-box">
                           <div class="offer-icon"><img src="<?= base_url();?>front/landing/images/online-shop.svg" alt="E-Learning System"/></div>
                           <h3>E-Learning System</h3>
                           <p>Start your own online classes & video learning platform</p>
                           <a href="javascript:void(0)" class="humburger"><span class="iconify" data-icon="fluent:arrow-import-20-regular" style="font-size: 20px;"></span></a>
                        </div>
                     </div>
                     <div class="col-md-6 col-sm-6">
                        <div class="offer-box">
                           <div class="offer-icon"><img src="<?= base_url();?>front/landing/images/crm.svg" alt="Business Websit"/></div>
                           <h3>Business Website</h3>
                           <p>Grow your business with custom develop websites as per your needs.</p>
                           <a href="javascript:void(0)" class="humburger"><span class="iconify" data-icon="fluent:arrow-import-20-regular" style="font-size: 20px;"></span></a>
                        </div>
                     </div>
                     <div class="col-md-6 col-sm-6">
                        <div class="offer-box">
                           <div class="offer-icon"><img src="<?= base_url();?>front/landing/images/social-marketing.svg" alt="Test Series & Online Exams"/></div>
                           <h3>Test Series & Online Exams</h3>
                           <p>Conducting online examination is quite easy now, start your own Test Series portal.</p>
                           <a href="javascript:void(0)" class="humburger"><span class="iconify" data-icon="fluent:arrow-import-20-regular" style="font-size: 20px;"></span></a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="about-sec bg-2">
         <div class="container">
            <div class="row">
               <div class="col-md-6  mb-3">
                  <div class="abt-img"><img src="<?= base_url();?>front/landing/images/coffee.jpg" alt="Cup of Coffee Web Mingo"/></div>
               </div>
               <div class="col-md-6">
                  <div class="abt-cntn">
                     <div class="main-heading">Come let’s have a conversation over a coffee in our office</div>
                     <p>Web Mingo IT Solutions Pvt. Ltd. is one of India's fastest growing and diversified Information Technology Services providers.</p>
                     <a href="javascript:void(0)" class="main-btn  humburger ">Let's have a Coffee</a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="choose-us">
         <div class="container">
            <div class="row">
               <div class="col-md-6 mb-3">
                  <div class="abt-cntn">
                     <div class="main-heading">Still worried? No idea how to start?</div>
                     <p class="mb-0">You can let us know about the services you are looking for on a phone call to us. We will listen to your requirements and come up with solutions that we believe will help you outpace your
                                    competitors. Even though our head office is located in Lucknow and a corporate office in Noida, we are able to provide our services to PAN India and worldwide without any hassle.
                     </p>
                     <hr/>
                     <p>We craft digital, graphic and dimensional thinking, to create category leading 
                        brand experiences that have meaning and add a value.
                     </p>
                     <a href="javascript:void(0)" class="main-btn humburger">GET A CALL BACK</a>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="choose-img"><img src="<?= base_url();?>front/landing/images/choose.jpg" alt="No idea how to start"/></div>
               </div>
            </div>
         </div>
      </div>
      <div class="testimonial-sec">
         <div class="container">
            <div class="main-heading">Trusted by 1000+ Customers across India and Abroad</div>
            <p class="m-auto w-75">Every client at Web Mingo is important to us, to keep the business relation go a long way we always try to ensure quality and on-time service delivery.</p>
            <div class="testi owl-carousel owl-theme">
               <div class="item">
                  <div class="test-col">
                     <div class="test-box">
                        <div class="circle">
                           <div class="scrl"><span class="iconify" data-icon="entypo:quote" style=" font-size: 24px;"></span></div>
                        </div>
                        <p>I am a returning customer and a regular client at Web Mingo, I got around 2-3 websites done with them and their quality is amazing, thanks to the professional team at Web Mingo!</p>
                     </div>
                     <div class="profile">
                        <div class="cirl-pro"><img src="<?= base_url();?>front/landing/images/human-icon1.jpeg" alt="Web Minfo Director"/></div>
                        <h4>Ashfaq Khan</h4>
                        <p>Director</p>
                     </div>
                  </div>
               </div>
               <div class="item">
                  <div class="test-col">
                     <div class="test-box">
                        <div class="circle">
                           <div class="scrl"><span class="iconify" data-icon="entypo:quote" style=" font-size: 24px;"></span></div>
                        </div>
                        <p>When you want to spend your hard earned money, it becomes a quite tough job to choose the right company and I am really happy to get by work done from Web Mingo, thank you guys for delivering my projects on time!</p>
                     </div>
                     <div class="profile">
                        <div class="cirl-pro"><img src="<?= base_url();?>front/landing/images/photo girl2.png" alt="Web Mingo Business Owner"/></div>
                        <h4>Kiran Barnwal</h4>
                        <p>Business Owner</p>
                     </div>
                  </div>
               </div>
               <div class="item">
                  <div class="test-col">
                     <div class="test-box">
                        <div class="circle">
                           <div class="scrl"><span class="iconify" data-icon="entypo:quote" style=" font-size: 24px;"></span></div>
                        </div>
                        <p>Web Mingo Team is the best! If you would like to get your website design in a professional way, then this is one the best company I would suggest, Thank you Web Mingo!</p>
                     </div>
                     <div class="profile">
                        <div class="cirl-pro"><img src="<?= base_url();?>front/landing/images/photo 2.png" alt="Web Mingo Project Manager"/></div>
                        <h4>Yogesh Singh</h4>
                        <p>Project Manager</p>
                     </div>
                  </div>
               </div>
               <div class="item">
                  <div class="test-col">
                     <div class="test-box">
                        <div class="circle">
                           <div class="scrl"><span class="iconify" data-icon="entypo:quote" style=" font-size: 24px;"></span></div>
                        </div>
                        <p>I have hired Web Mingo as my Digital Marketing Service provider, and i am very much satisfied with their digital marketing services, now i am ranking among top searches on google search. Thanks to Web Mingo!</p>
                     </div>
                     <div class="profile">
                        <div class="cirl-pro"><img src="<?= base_url();?>front/landing/images/photo1.png" alt="Owner"/></div>
                        <h4>Sumit Bansal</h4>
                        <p>Owner</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="subscribe-sec">
         <div class="container">
            <div class="row">
               <div class="col-md-6">
                  <div class="support-img">
                     <img src="<?= base_url();?>front/landing/images/support.png" alt="Why go with Web Mingo"/>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="main-heading">Why go with Web Mingo</div>
                  <p>Ours is company providing full spectrum of custom services which include Website Designing & Development, Search Engine Optimisation (SEO), Digital Marketing, and Graphic Designing.</p>
                  <p>Call our technical support team at +91-7607770184.</p>
                  <span id="email_msg"></span>
                  <form class="form-horizontal" action="javascript:void(0)" id="subscribers">
                     <div class="input-group news m-auto w-100">
                        <input type="text" placeholder="Email" class="form-control" name="email" id="email">
                        <span class="">
                        <button type="submit" class="btn btn-primary submit_btn"><span class="iconify" data-icon="ep:search" style="font-size: 20px;"></span></button>
                        </span>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <footer class="footer">
         <div class="top-strip">
            <div class="container-fluid">
               <div class="tp-header">
                  <div class="logo">
                     <a href="index.html" class="brand"><img src="<?= base_url();?>front/landing/images/logo.svg" alt="Logo"/></a>
                  </div>
                  <div class="tp-social">
                     <div class="call-social d-flex justify-content-md-end justify-content-center">
                        <div class="contact-icon">
                           <ul>
                              <li><a href="tel:+917607770184" class="call"><span class="iconify" data-icon="ph:phone-call-light"></span></a></li>
                              <li><a href="https://wa.me/+917607770184" class="whatsapp"><span class="iconify" data-icon="ph:whatsapp-logo-light"></span></a></li>
                              <li><a href="https://join.skype.com/invite/ynzUmb3KjncZ" class="skype"><span class="iconify" data-icon="uit:skype-alt" ></span></a></li>
                              <li><a href="mailto:business@webmingo.com" class="mail"><span class="iconify" data-icon="ph:envelope-simple-thin"></span></a></li>
                           </ul>
                        </div>
                        <ul class="socil-icon">
                           <span><a href="https://www.facebook.com/webmingoweb" class="color-facebook" target="_blank"><i class="fab fa-facebook-f"></i></a></span> 
                           <span><a href="https://twitter.com/webmingoweb" class="color-twitter" target="_blank"><i class="fab fa-twitter"></i></a></span> 
                           <span><a href="https://www.linkedin.com/company/webmingo/" class="color-linkedin" target="_blank"><i class="fab fa-linkedin-in"></i></a></span>
                           <span><a href="https://www.instagram.com/webmingoweb/" class="color-instagram" target="_blank"><i class="fab fa-instagram"></i></a></span> 
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </footer>
      <!-- Optional JavaScript -->
      <!-- jQuery first, then Popper.js, then Bootstrap JS -->
      <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
      <script src="<?= base_url();?>front/landing/js/bootstrap.min.js"></script>
      <script src="<?= base_url();?>front/landing/js/owl.carousel.js"></script> 
      <script src="<?= base_url();?>front/landing/js/custom.js"></script>
      <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
      <script>var baseurl = '<?php echo base_url(); ?>';</script>
      <script>
         $(function() {
          var $tabButtonItem = $('#tab-button li'),
              $tabSelect = $('#tab-select'),
              $tabContents = $('.tab-contents'),
              activeClass = 'is-active';
         
          $tabButtonItem.first().addClass(activeClass);
          $tabContents.not(':first').hide();
         
          $tabButtonItem.find('a').on('click', function(e) {
            var target = $(this).attr('href');
         
            $tabButtonItem.removeClass(activeClass);
            $(this).parent().addClass(activeClass);
            $tabSelect.val(target);
            $tabContents.hide();
            $(target).show();
            e.preventDefault();
          });
         
          $tabSelect.on('change', function() {
            var target = $(this).val(),
                targetSelectNum = $(this).prop('selectedIndex');
         
            $tabButtonItem.removeClass(activeClass);
            $tabButtonItem.eq(targetSelectNum).addClass(activeClass);
            $tabContents.hide();
            $(target).show();
          });
         });
      </script>
      <script>
      $('#btn_general_info').on('submit',function(e){
        e.preventDefault();
        var first_name = $('#first_name').val();
        var last_name = $('#last_name').val();
        var email = $('#email').val();
        var contact = $('#contact').val();
        var category = $('#category_id').val(); 
        var service = $('#service_id').val();
        var details = $('#details').val();

        if(first_name==""){
          swal('Please Enter Your First Name.');
        }
        else if(last_name==""){
          swal('Please Enter Your Last Name.');
        }
        else if(email==""){
          swal('Please Enter Your Valid Email.');
        }
        else if(contact==""){
          swal('Please Enter Your Mobile No.');
        }
        else if(category==""){
          swal('Please Select Category Name.');
        }
        else if(service==""){
          swal('Please Select Service Name.');
        }
        else if(details==""){
          swal('Please Enter Details.');
        }
        else{
          $.ajax({
          type:'ajax',
          method:'POST',
            url:'front/send_service_enquiry',
            data:new FormData(this),
            dataType:"json",
            contentType:false,
            cache:false,
            processData:false,
            success:function(data){
               swal({
                text: data.msgText,
                icon: data.status_icon,
                buttons: 'Okay',
              }).then((confirm)=>{
                window.location.reload();
              });
            },
            error:function(){
              alert('General Details Section Error.');
              }
          });
        }
      });

      $('#btn_general_info1').on('submit',function(e){
        e.preventDefault();
        var first_name = $('#first_name1').val();
        var last_name = $('#last_name1').val();
        var email = $('#email1').val();
        var contact = $('#contact1').val();
        var category = $('#category_').val(); 
        var service = $('#service').val();
        var details = $('#details1').val();

        if(first_name==""){
          swal('Please Enter Your First Name.');
        }
        else if(last_name==""){
          swal('Please Enter Your Last Name.');
        }
        else if(email==""){
          swal('Please Enter Your Valid Email.');
        }
        else if(contact==""){
          swal('Please Enter Your Mobile No.');
        }
        else if(category==""){
          swal('Please Select Category Name.');
        }
        else if(service==""){
          swal('Please Select Service Name.');
        }
        else if(details==""){
          swal('Please Enter Details.');
        }
        else{
          $.ajax({
          type:'ajax',
          method:'POST',
            url:'front/send_service_enquiry',
            data:new FormData(this),
            dataType:"json",
            contentType:false,
            cache:false,
            processData:false,
            success:function(data){
               swal({
                text: data.msgText,
                icon: data.status_icon,
                buttons: 'Okay',
              }).then((confirm)=>{
                window.location.reload();
              });
            },
            error:function(){
              alert('General Details Section Error.');
              }
          });
        }
      });

      </script>
      <script>
         $('.humburger').click(function(){
             let service_name = $(this).parent().find('h3').html();
             let service_id = $(this).parent().find('h3').attr('service_id');
             let service_category = $(this).closest('.tabs').find('li.is-active a').html();
             let service_category_id = $(this).closest('.tabs').find('li.is-active a').attr('category_id');
             if(typeof (service_category_id) != 'undefined') {
                 $('#category').val(service_category_id);
                $.ajax({
                    url:baseurl+"Front/getServices",
                    type: "POST",
                    data: {
                        "category": service_category_id,
                        "service": service_id
                    },
                    success: function(result) {
                        $("#service").html(result);
                    }
                })
             }
             $('body').addClass('menu-open');
         })
         $('.close-sidebar,.overlay').click(function(){
             $('body').removeClass('menu-open');
         })
         $('.submemu-icon').click(function(){
             $('body').addClass('submenu-open');
         })
         $('.close-submenu-btn').click(function(){
             $('body').removeClass('submenu-open');
         })
       </script>

      <script type="text/javascript">
      $(document).on("click", ".detailsLanding", function(event) {
        var lid = $(this).attr("lid");
        $.ajax({
          url:baseurl+"Front/getLandingData",
          type: "POST",
          data: {"lid": lid},
          success: function(result) {
            $("#detailsLanding").html(result);
            $("#detailsLanding").modal("show");
          }
        })
      });
      
    $(document).on('change','#category',function(event) {
        let category = $(this).val();
        $.ajax({
            url:baseurl+"Front/getServices",
            type: "POST",
            data: {"category": category},
            success: function(result) {
                $("#service").html(result);
            }
        });
    });
    
    $(document).on("keyup", "#email", function(event) {
       var email = $(this).val();
       $.ajax({
         url:baseurl+"Front/checkEmailExists",
         type: "POST",
         dataType: "json",
         data: {"email": email},
         success: function(result) {
           if (result.msgCode == "succ") {
             $("#email_msg").empty();
             $("#email_msg").empty();
             $(".submit_btn").attr("disabled", false);
           } else if (result.msgCode == "err") {
             $("#email_msg").css("color", "red");
             $("#email_msg").html(result.msgText);
             $(".submit_btn").attr("disabled", true);
           }
         }
       })
     });
     
     $(document).ready(function () {
      $('#subscribers').on('submit', function (e) {
        e.preventDefault();
       var email = $('#email').val();
        $.ajax({
            url:baseurl+"Front/saveSubscribers",
            method: "POST",
            dataType: "json",
            data: {email:email},
            success: function (response) { 
              console.log(response.msgCode);
            if (response.msgCode=="succ") {
             alert(response.msgText);  
               window.location.reload();
            }
            else {
             alert(response.msgText);  
               window.location.reload();
           }
          }
       });
      });
    });

      </script>
   </body>
</html>