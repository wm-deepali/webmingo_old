<section class="welcome-area">

    <div class="welcome-bg" data-bg="<?php echo base_url(); ?>front/img/bg-light.png" style="background-image: url(front/img/bg-light.png);"></div>

    <div class="welcome-content">

        <div class="container-fluid">

            <div class="row">

                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 align-self-center">

                    <div class="welcome-con-left">

                        <br><br><br>

                    <span class="tag-line">Website Design & Development Company | Web Designing Company in Noida</span>

                        <h1>Web Designing Company in Noida</h1>

                        

                        <!--<p>Web Mingo’s research driven approach and proven history of innovation has enabled it to foster strong relationships across all segments of clients. Web Designing, Website Development & Digital Marketing services are provided to wide range of customers along with tailor made software's and web applications</p>

                        --><p>Web Mingo is India&#39;s one of the leading companies having its offices at Noida, Lucknow, Uttar Pradesh, India 

                     providing top-rated Information Technology related services to help businesses grow in a wide range of industries. We provide business-related services,including but not limited to Website Designing, Web Development, Mobile Application Development, Gracphic & Logo Designing, Search Engine Optimisation (SEO), Digital Marketing, eCommerce Website Designing, ERP Softwares,

and Custom Website Development too. In addition, we also provide comprehensive domain registration services and web hosting services.</p>

                        <ul>

                            <li><i class="far fa-check-square"></i><span>Web Designing</span></li>

                            <li><i class="far fa-check-square"></i><span>Mobile Application</span></li>

                            <li><i class="far fa-check-square"></i><span>Digital Marketing</span></li>

                            <li><i class="far fa-check-square"></i><span>Logo & Graphic Design</span></li>

                        </ul>

                        <a href="<?php echo base_url();?>about-us" class="btn btn-quote">View More</a>

                       <!--  <a data-target="#requestCallbackHeader" data-toggle="modal" class="btn btn-quote">Get a Call back</a> -->

                    </div>

                </div>

                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 align-self-center">

                    <div class="welcome-con-right">

                        <img src="<?php echo base_url(); ?>front/img/yuvmedia-venture.png" alt="yuvmedia-venture" title="yuvmedia-venture" class="img-fluid">

                    </div>

                    <div class="apps">

                        <!--<div class="container-fluid">

                            <div class="row">

                                <div class="col-lg-12 col-xs-12 bg_white" id="enquiry-bxx">

                                    <div class="enq-form-head">

                                        <h3>Request a Quote</h3>

                                    </div>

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

                                        <div class="form-group">

                                            <input type="text" class="form-control7"  value="<?php echo set_value('name');?>" name="name" id="name"  placeholder="Enter Your Name*" pattern="[a-zA-Z\s]+" required="required">

                                            <?php echo form_error('name','<p style="color:#F83A18">','</p>'); ?>

                                        </div>

                                        <div class="form-group">

                                            <input type="text" class="form-control7"  value="<?php echo set_value('email');?>" name="email" id="email_id" placeholder="Enter Your Email*" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+.[a-z]{2,5}$"  required="required">

                                            <?php echo form_error('email','<p style="color:#F83A18">','</p>'); ?>

                                        </div>

                                        <div class="form-group">

                                            <input type="text" class="form-control7" value="<?php echo set_value('mobile');?>"  name="mobile" id="mobile"  placeholder="Enter Your Mobile Number*" pattern="[789][0-9]{9}" data-toggle="tooltip" title="Enter 10 Digit Mobile Number!" required="required">

                                            <?php echo form_error('mobile','<p style="color:#F83A18">','</p>'); ?>

                                        </div>

                                        <div class="form-group">

                                            <select class="form-control7" name="website" required="required">

                                                <option value="">Select Services</option>

                                                <?php foreach($services_details as $service) {  ?>

                                                <option value="<?php print_r($service->service_name); ?>"><?php print_r($service->service_name); ?></option>

                                                <?php } ?>

                                            </select>

                                        </div>

                                        <div class="form-group">

                                            <textarea cols="2" rows="3" class="form-control7"  value="<?php echo set_value('about');?>" name="about" placeholder="Describe Your Project*, Web url, Mobile Number is not allowed here!" required="required"></textarea>

                                            <?php echo form_error('about','<p style="color:#F83A18">','</p>'); ?>

                                        </div>

                                        <div class="form-group row">

                                            <div class="col-sm-6">

                                                <input type="text" autocomplete="off" name="userCaptcha" class="form-control7" placeholder="Enter captcha Text" value="<?php if(!empty($userCaptcha)){ echo $userCaptcha;} ?>" />

                                                <span class="required-server"><?php echo form_error('userCaptcha','<p style="color:#F83A18">','</p>'); ?></span> 

                                            </div>

                                            <div class="col-sm-6">

                                                <?php echo $captcha['image']; ?>

                                            </div>

                                        </div>

                                        <div class="submitBtn">

                                            <button type="submit" value="Submit" class="btn btn-primary" name="submit">Get Quote Now</button>

                                        </div>

                                        <?php echo form_close(); ?>

                                    </div>

                                </div>

                            </div>

                        </div>-->

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<div class="content-wrapper services-boxes">

    <div class="container">

        <div class="row pt30 pb30">

            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">

                <div class="services-main">

                    <div class="heading">

                        <h4 class="h1 heading-title" style="color:#333 !important;">What We Do</h4>

                        <div class="heading-line"> <span class="short-line"></span> <span class="long-line"></span> </div>

                        <p class="heading-text">Web Mingo is one of India's leading diversified Information Technology Services, Consulting and Business Solutions provider offering a wide range of Website Designing & Development Services alongwith Search Engine Optimization (SEO), Digital Marketing, E-Commerce, ERP & CRM Development spanning across all industry segments. </p>

                    </div>

                    <a href="<?php echo base_url(); ?>about-us" target="_blank" class="btn btn-primary"> <span class="text">Click For More</span> <span class="semicircle"></span> </a>

                </div>

            </div>

            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">

                <div class="servises-item bg-green-color">

                    <div class="servises-item__thumb"> <img src="<?php echo base_url(); ?>front/img/services1.png" alt="Website Design" title="Website Design"> </div>

                    <div class="servises-item__content">

                        <h4 class="servises-title">Website Design</h4>

                        <p class="servises-text">Stunning and well-furnised design to meet business needs. </p>

                    </div><a href="<?php echo base_url(); ?>web-designing" class="read-more"><i class="fas fa-angle-double-right"></i><i class="fas fa-angle-double-right"></i></a> </div>

                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">

                    <div class="servises-item bg-orange-color">

                        <div class="servises-item__thumb"> <img src="<?php echo base_url(); ?>front/img/services2.png" alt="E-Commerce" title="E-Commerce"> </div>

                        <div class="servises-item__content">

                            <h4 class="servises-title">E-Commerce</h4>

                            <p class="servises-text">We Provide Single Vendor &amp; Multi Vendor </p>

                        </div><a href="<?php echo base_url(); ?>ecommerce-development" class="read-more"><i class="fas fa-angle-double-right"></i><i class="fas fa-angle-double-right"></i></a> </div>

                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">

                        <div class="servises-item bg-blue-color-light">

                            <div class="servises-item__thumb"> <img src="<?php echo base_url(); ?>front/img/services3.png" alt="CRM &amp; ERP" title="CRM &amp; ERP"> </div>

                            <div class="servises-item__content">

                                <h4 class="servises-title">CRM &amp; ERP</h4>

                                <p class="servises-text">Enterprise Resources Planing is use for your business software. </p>

                            </div>

                            <a href="<?php echo base_url(); ?>erp-and-crm-softwares" class="read-more"><i class="fas fa-angle-double-right"></i><i class="fas fa-angle-double-right"></i></a>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">

                        <div class="servises-item bg-greendark-color">

                            <div class="servises-item__thumb"> <img src="<?php echo base_url(); ?>front/img/services5.png" alt="Digital Marketing" title="Digital Marketing">

                            </div>

                            <div class="servises-item__content">

                                <h4 class="servises-title">Digital Marketing</h4>

                                <p class="servises-text">Automate, plan, collaborate &amp; execute business requirements. </p>

                            </div>

                            <a href="<?php echo base_url(); ?>digital-marketing" class="read-more"><i class="fas fa-angle-double-right"></i><i class="fas fa-angle-double-right"></i></a>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">

                        <div class="servises-item bg-yellow-color">

                            <div class="servises-item__thumb"> <img src="<?php echo base_url(); ?>front/img/services4.png" alt="Design &amp; Branding" title="Design &amp; Branding"> </div>

                            <div class="servises-item__content">

                                <h4 class="servises-title">Design &amp; Branding</h4>

                                <p class="servises-text">Creative driven brand identities for your business. </p>

                            </div><a href="<?php echo base_url(); ?>design-and-branding" class="read-more"><i class="fas fa-angle-double-right"></i><i class="fas fa-angle-double-right"></i></a>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <section id="services" class="defineFloat servicSet">

            <div class="container">

                <div class="row">

                    <div class="col-sm-12 col-xs-12 serviceSubHeading subHeadingHorizontal">

                        <h4>SERVICES</h4></div>

                        <div class="col-sm-12 col-xs-12">

                            <div class="defineFloat serviceOuter">

                                <div class="col-sm-12 col-xs-12 sbHeading wow fadeInUp" style="animation-duration: 2.5s;">

                                    <h2 class="">RESULTS DRIVEN DIGITAL SOLUTIONS</h2> <span>From idea to design, development and marketing, we achieve results for our clients and grow your business.</span></div>

                                    <div class="col-sm-12 col-xs-12 noPad serviceBlocks">

                                        <div class=" col-lg-4 col-md-6 col-sm-6 col-xs-6 sbInner wow fadeInUp" style="animation-duration: 2.5s;">

                                            <div class="sbInImage"> <img src="<?php echo base_url();?>front/img/service1.png" class="img-responsive" alt="LOGO &amp; IDENTITY DESIGN" title="LOGO &amp; IDENTITY DESIGN" /></div>

                                            <h3>LOGO &amp; IDENTITY <br>DESIGN</h3>

                                            <p>Our innovative, eye-catching, and fully customized logo and identity designs speak your brand’s voice, increase credibility, and enhance your overall corporate image substantially.</p>

                                        </div>

                                        <div class=" col-lg-4 col-md-6 col-sm-6 col-xs-6 sbInner wow fadeInUp" style="animation-duration: 2.5s;">

                                            <div class="sbInImage"> <img src="<?php echo base_url();?>front/img/service2.png" class="img-responsive" alt="GRAPHIC DESIGN" title="GRAPHIC DESIGN" /></div>

                                            <h3>GRAPHIC<br>DESIGN</h3>

                                            <p>Let us translate your thoughts into creative, high-quality, and versatile graphic designs to create a strong visual impact, reposition your brand, and help you stand out from your competition.</p>

                                        </div>

                                        <div class=" col-lg-4 col-md-6 col-sm-6 col-xs-6 sbInner wow fadeInUp" style="animation-duration: 2.5s;">

                                            <div class="sbInImage"> <img src="<?php echo base_url();?>front/img/service3.png" class="img-responsive" alt="CUSTOM WEB DESIGN" title="CUSTOM WEB DESIGN" /></div>

                                            <h3>CUSTOM<br>WEB DESIGN</h3>

                                            <p>With our tailor-made, mobile-friendly, and aesthetically pleasing websites, you can easily create a compelling and effective online presence while converting visitors into customers.</p>

                                        </div>

                                        <div class=" col-lg-4 col-md-6 col-sm-6 col-xs-6 sbInner wow fadeInUp" style="animation-duration: 2.5s;">

                                            <div class="sbInImage"> <img src="<?php echo base_url();?>front/img/service4.png" class="img-responsive" alt="RESPONSIVE WEB DESIGN" title="RESPONSIVE WEB DESIGN" /></div>

                                            <h3>RESPONSIVE<br>WEB DESIGN</h3>

                                            <p>We build dynamic websites with simple, clean, and device-independent user interfaces to ensure optimal browsing experience, wider outreach, and greater business value.</p>

                                        </div>

                                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 sbInner wow fadeInUp" style="animation-duration: 2.5s;">

                                            <div class="sbInImage"> <img src="<?php echo base_url();?>front/img/service5.png" class="img-responsive" alt="WEB APPLICATION DEVELOPMENT" title="WEB APPLICATION DEVELOPMENT" /></div>

                                            <h3>WEB APPLICATION<br>DEVELOPMENT</h3>

                                            <p>Get data-driven, highly functional, and cross-platform web applications built from scratch to ensure seamless integration, uninterrupted workflow, and maximum user-friendliness.</p>

                                        </div>

                                        <div class=" col-lg-4 col-md-6 col-sm-6 col-xs-6 sbInner wow fadeInUp" style="animation-duration: 2.5s;">

                                            <div class="sbInImage service6"></div>

                                            <div class="sbInImage"> <img src="<?php echo base_url();?>front/img/service6.png" class="img-responsive" alt="PHP DEVELOPMENT" title="PHP DEVELOPMENT" /></div>

                                            <h3>PHP <br>DEVELOPMENT</h3>

                                            <p>Make the most of today’s go-to web programming language i.e. PHP with our goal-oriented solutions that help achieve scalability, robustness, and maximum performance.</p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="col-sm-12 col-xs-12 noPad text-center serviceInterstedOuter">

                                <div class="col-sm-12 col-xs-12 noPad text-center serviceIntersted">

                                    <div class="siInner">

                                        <h2>INTERESTED IN OUR SERVICES?</h2>

                                        <p>Get a <a href="<?php echo base_url(); ?>enquiry" class="hoverColor" title="FREE Proposal">FREE Proposal</a> on how we can help with your next project.</p>

                                    </div>

                                </div><a class="btn btn-default greyButton custonPageBtn wow fadeInLeft" target="_blank" style="animation-duration: 2s;" href="<?php echo base_url();?>get-quote">ENQUIRE NOW</a></div>

                            </div>

                        </div>

                    </section>

                    <div class="clearfix"></div>

                    <section id="Portfolio" class="defineFloat portSet newPortDesign">

                        <div class="container">

                            <div class="row">

                                <div class="col-sm-12 col-xs-12 portHeading">

                                    <h2>OUR LATEST PORTFOLIO</h2></div>

                                    <div class="homePortfolio col-sm-12 col-xs-12">

                                        <ul id="slideshowFirstD">

                                            <li class="contentBox sliderContent counter1 active">

                                                <div class="row contentul">

                                                    <ul class="col-sm-8">

                                                        <li><img src="<?php echo base_url();?>front/img/04.jpg" alt="Webmingo | Our Works | Lamp Lighter" title="Webmingo | Lamp Lighter" class="img-responsive"></li>

                                                    </ul>

                                                    <div class="col-sm-4">

                                                        <div class="innerLeftPart">

                                                            <h4>Lamp Lighter</h4>

                                                            <h5>Career Institute</h5>

                                                            <p>Lamplighter Career Institute was established in 2009 by one of the best teachers of Physics in Lucknow.</p>

                                                            <div class="clientTtile">Type</div>

                                                            <div class="clientName">School & Insitute ERP</div>

                                                            <div class="view-btn"><a href="//lamplighter.in/" target="_blank" class="btn btn-primary">View Project</a></div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </li>

                                            <li class="contentBox sliderContent counter1 active">

                                                <div class="row contentul">

                                                    <ul class="col-sm-8">

                                                        <li><img src="<?php echo base_url();?>front/img/ppearl_screen.jpg" alt="Webmingo | Our Works | PPearl" title="Webmingo | PPearl" class="img-responsive"></li>

                                                    </ul>

                                                    <div class="col-sm-4">

                                                        <div class="innerLeftPart">

                                                            <h4>PPearl</h4>

                                                            <h5>Uncovering The Talent Within</h5>

                                                            <p>For many centuries, humans have gone to extraordinary measures to gather pearls.</p>

                                                            <div class="clientTtile">Type</div>

                                                            <div class="clientName">Consultancy</div>

                                                            <div class="view-btn"><a href="//www.ppearl.com/" target="_blank" class="btn btn-primary">View Project</a></div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </li>

                                            <li class="contentBox sliderContent counter1 active">

                                                <div class="row contentul">

                                                    <ul class="col-sm-8">

                                                        <li><img src="<?php echo base_url();?>front/img/lg18.jpg" alt="Webmingo | Our Works | Nafees Nursery" title="Webmingo | Nafees Nursery" class="img-responsive"></li>

                                                    </ul>

                                                    <div class="col-sm-4">

                                                        <div class="innerLeftPart">

                                                            <h4>Nafees Nursery</h4>

                                                            <h5>Plant Exporter & Supplier</h5>

                                                            <p>Nafees Nursery Exporter & Importer is a plant production center engaged in the nursery plant production fully quality.</p>

                                                            <div class="clientTtile">Type</div>

                                                            <div class="clientName">Designing & Development</div>

                                                            <div class="view-btn"><a href="//nafeesnursery.com/" class="btn btn-primary">View Project</a></div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </li>

                                            <li class="contentBox sliderContent counter1 active">

                                                <div class="row contentul">

                                                    <ul class="col-sm-8">

                                                        <li><img src="<?php echo base_url();?>front/img/06.jpg" alt="Webmingo | Our Works | Textlab" title="Webmingo | Textlab" class="img-responsive"></li>

                                                    </ul>

                                                    <div class="col-sm-4">

                                                        <div class="innerLeftPart">

                                                            <h4>Textlab</h4>

                                                            <h5>SMS Marketing</h5>

                                                            <p>Textlab’s launch in India marks its first such expansion into international markets. Robust technology platform and strong operator relationships.</p>

                                                            <div class="clientTtile">Type</div>

                                                            <div class="clientName">Designing & Development</div>

                                                            <div class="view-btn"><a href="//textlab.in/" target="_blank" class="btn btn-primary">View Project</a></div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </li>

                                            <li class="contentBox sliderContent counter1 active">

                                                <div class="row contentul">

                                                    <ul class="col-sm-8">

                                                        <li><img src="<?php echo base_url();?>front/img/07.jpg" alt="Webmingo | Our Works | Edumeridian Educational Group" alt="Webmingo | Edumeridian Educational Group" class="img-responsive"></li>

                                                    </ul>

                                                    <div class="col-sm-4">

                                                        <div class="innerLeftPart">

                                                            <h4>Edumeridian Group</h4>

                                                            <h5>Education Website</h5>

                                                            <p>Edumeridian Group is a multifaced conglomerate of various organizations with diversified interests in educational, developmental and real estate areas.</p>

                                                            <div class="clientTtile">Type</div>

                                                            <div class="clientName">Designing & Development</div>

                                                            <div class="view-btn"><a href="//www.edumeridian.com/" target="_blank" class="btn btn-primary">View Project</a></div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </li>

                                            <li class="contentBox sliderContent counter1 active">

                                                <div class="row contentul">

                                                    <ul class="col-sm-8">

                                                        <li><img src="<?php echo base_url();?>front/img/08.jpg" alt="Webmingo | Our Works | Geo Nettle Pharma" title="Webmingo | Geo Nettle Pharma" class="img-responsive"></li>

                                                    </ul>

                                                    <div class="col-sm-4">

                                                        <div class="innerLeftPart">

                                                            <h4>Geo Nettle Pharma</h4>

                                                            <h5>Pharma Marketing</h5>

                                                            <p>GEONETTLE PHARMA is promises good health for all by providing best quality medicine at affordable prices.</p>

                                                            <div class="clientTtile">Type</div>

                                                            <div class="clientName">Designing & Development</div>

                                                            <div class="view-btn"><a href="//www.geonettlepharma.com/" target="_blank" class="btn btn-primary">View Project</a></div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </li>

                                            <li class="contentBox sliderContent counter1 active">

                                                <div class="row contentul">

                                                    <ul class="col-sm-8">

                                                        <li><img src="<?php echo base_url();?>front/img/09.jpg" alt="Webmingo | Our Works | Sandhya Halchal" title="Webmingo | Sandhya Halchal" class="img-responsive"></li>

                                                    </ul>

                                                    <div class="col-sm-4">

                                                        <div class="innerLeftPart">

                                                            <h4>Sandhya Halchal</h4>

                                                            <h5>News Portal</h5>

                                                            <p>Sandhya halchal live news services make it easier to stream your media to almost any player, device or platform.</p>

                                                            <div class="clientTtile">Type</div>

                                                            <div class="clientName">News Portal</div>

                                                            <div class="view-btn"><a href="//www.sandhyahalchalnews.com/" target="_blank" class="btn btn-primary">View Project</a></div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </li>

                                            <li class="contentBox sliderContent counter1 active">

                                                <div class="row contentul">

                                                    <ul class="col-sm-8">

                                                        <li><img src="<?php echo base_url();?>front/img/10.jpg" alt="Webmingo | Our Works | CMS LMD" title="Webmingo | CMS LMD" class="img-responsive"></li>

                                                    </ul>

                                                    <div class="col-sm-4">

                                                        <div class="innerLeftPart">

                                                            <h4>CMS LMD</h4>

                                                            <h5>Education Website</h5>

                                                            <p>Classic Montessori High School, part of The Josh Malihabadi Educational Society, is amongst the largest and most dynamic comprehensive schools.</p>

                                                            <div class="clientTtile">Type</div>

                                                            <div class="clientName">School & Institute ERP</div>

                                                            <div class="view-btn"><a href="//www.cmsmld.com/" target="_blank" class="btn btn-primary">View Project</a></div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </li>

                                            <li class="contentBox sliderContent counter1 active">

                                                <div class="row contentul">

                                                    <ul class="col-sm-8">

                                                        <li><img src="<?php echo base_url();?>front/img/03.jpg" alt="Webmingo | Our Works | P-Quick" title="Webmingo | P-Quick" class="img-responsive"></li>

                                                    </ul>

                                                    <div class="col-sm-4">

                                                        <div class="innerLeftPart">

                                                            <h4>P-Quick</h4>

                                                            <h5>Recharge Portal</h5>

                                                            <p>P-Quick is one stop Solution for all your Recharge and Bill Payment needs. Apart from this services.</p>

                                                            <div class="clientTtile">Type</div>

                                                            <div class="clientName">Recharge & Ecommerce Website</div>

                                                            <div class="view-btn"><a href="//www.p-quick.com/" class="btn btn-primary">View Project</a></div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </li>

                                        </ul>

                                    </div>

                                </div>

                            </div>

                        </section>

                        <div class="clearfix"></div>

                        <section class="portfolio">

                            <h5 class="port-head">Our Works</h5>

                            <div class="section-content">

                                <div class="portfolio-carousel owl-carousel">

                                    <div class="item">

                                        <a href="javascript:void(0)">

                                            <img src="<?php echo base_url();?>front/img/project-lamp.jpg" alt="Webmingo | Lamp Lighter" class="img-responsive">

                                            <div class="portfolio-info">

                                                <span>Career Institute</span>

                                                <h3>Lamp Lighter</h3>

                                                <p>Lamplighter Career Institute was established in 2009 by one of the best teachers of Physics in Lucknow.</p>

                                            </div>

                                        </a>

                                    </div>



                                    <div class="item">

                                        <a href="javascript:void(0)">

                                            <img src="<?php echo base_url();?>front/img/project-indianlive.jpg" alt="Webmingo | Indian Live24" title="Webmingo | Indian Live24"  class="img-responsive">

                                            <div class="portfolio-info">

                                                <span>News Portal</span>

                                                <h3>Indian Live24</h3>

                                                <p>Its channels IndianLive24 India (Hindi) and India’s first ever website IndianLive24 Prime.</p>

                                            </div>

                                        </a>

                                    </div>





                                    <div class="item">

                                        <a href="javascript:void(0)">

                                            <img src="<?php echo base_url();?>front/img/project-textlab.jpg" alt="Webmingo | Textlab" title="Webmingo | Textlab" class="img-responsive">

                                            <div class="portfolio-info">

                                                <span>SMS Marketing</span>

                                                <h3>Textlab</h3>

                                                <p>Textlab’s launch in India marks its first such expansion into international markets. Robust technology platform and strong operator relationships.</p>

                                            </div>

                                        </a>

                                    </div>



                                    <div class="item">

                                        <a href="javascript:void(0)">

                                            <img src="<?php echo base_url();?>front/img/project-edumeridian.jpg" alt="Webmingo | Edumeridian Group" title="Webmingo | Edumeridian Group" class="img-responsive">

                                            <div class="portfolio-info">

                                                <span>Educational Group</span>

                                                <h3>Edumeridian Group</h3>

                                                <p>Edumeridian Group is a multifaced conglomerate of various organizations with diversified interests in educational.</p>

                                            </div>

                                        </a>

                                    </div>



                                    <div class="item">

                                        <a href="javascript:void(0)">

                                            <img src="<?php echo base_url();?>front/img/project-geonettle.jpg" alt="Webmingo | GEONETTLE PHARMA" title="Webmingo | GEONETTLE PHARMA" class="img-responsive">

                                            <div class="portfolio-info">

                                                <span>Medical Pharma</span>

                                                <h3>GEO NETTLE PHARMA</h3>

                                                <p>GEO NETTLE PHARMA is promises good health for all by providing best quality medicine at affordable prices</p>

                                            </div>

                                        </a>

                                    </div>



                                    <div class="item">

                                        <a href="javascript:void(0)">

                                            <img src="<?php echo base_url();?>front/img/project-sandhya.jpg" alt="Webmingo | Sandhya Halchal" class="img-responsive" title="Webmingo | Sandhya Halchal">

                                            <div class="portfolio-info">

                                                <span>News Portal</span>

                                                <h3>Sandhya Halchal</h3>

                                                <p>Its channels Sandhya Halchal (Hindi) Prime (Business and Infotainment) continue to raise the standards of journalism with innovative programming and uncompromising integrity.</p>

                                            </div>

                                        </a>

                                    </div>



                                    <div class="item">

                                        <a href="javascript:void(0)">

                                            <img src="<?php echo base_url();?>front/img/project-cms.jpg" alt="Webmingo | CMS LMD" class="img-responsive" title="Webmingo | CMS LMD">

                                            <div class="portfolio-info">

                                                <span>School &amp; Institute ERP</span>

                                                <h3>CMS LMD</h3>

                                                <p>Classic Montessori High School, part of The Josh Malihabadi Educational Society, is amongst the largest and most dynamic comprehensive schools in the Malihabad Town.</p>

                                            </div>

                                        </a>

                                    </div>



                                    <div class="item"><a href="javascript:void(0)">

                                        <img src="<?php echo base_url();?>front/img/project-pquick.jpg" alt="Webmingo | Pay Quick" class="img-responsive" title="ebmingo | Pay Quick">

                                        <div class="portfolio-info">

                                            <span>Recharge &amp; Multivendor</span>

                                            <h3>Pay Quick</h3>

                                            <p>P-Quick is one stop solution for all your shopping needs having India's as well as International Brands at one store.</p>

                                        </div>

                                    </a>

                                </div>

                            </div>

                        </div>

                    </section>

                    <div class="clearfix"></div>

                    <div class="row m0 funfacts_ab">

                        <div class="container">

                            <div class="row">

                                <div class="col-sm-3 fact">

                                    <div class="row">

                                        <h3><span class="counter">98</span>%</h3>

                                        <h5>Client Retention</h5></div>

                                    </div>

                                    <div class="col-sm-3 fact">

                                        <div class="row">

                                            <h3><span class="counter">10</span></h3>

                                            <h5>Years of Service</h5></div>

                                        </div>

                                        <div class="col-sm-3 fact">

                                            <div class="row">

                                                <h3><span class="counter">6000</span>+</h3>

                                                <h5>Services Delivered</h5></div>

                                            </div>

                                            <div class="col-sm-3 fact">

                                                <div class="row">

                                                    <h3><span class="counter">1500</span>+</h3>

                                                    <h5>Satisfied Clients</h5></div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <section class="testimonial-sestion testimonial-slider">

                                        <div class="container">

                                            <!--<h5 class="tittle-head">Client Feedback</h5>-->

                                            <div class="row pb30">

                                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">

                                                    <div class="heading">

                                                        <h4 class="h1 heading-title">Our Happy Clients</h4>

                                                        <div class="heading-line"> <span class="short-line bg-yellow-color"></span> <span class="long-line bg-yellow-color"></span> </div>

                                                        <p class="heading-text c-white">Ours is company providing full spectrum of custom services. Be it mobile app, web app, e-commerce solutions or digital promotions, you have it all. </p>

                                                    </div>

                                                </div>

                                                <div class="col-lg-1"></div>

                                                <div class="col-lg-7 col-md-8 col-sm-12 col-xs-12">

                                                    <div class="testimonial__thumb-img" style="top: -100px; opacity: 1;">

                                                        <img src="<?php echo base_url();?>front/img/testimonial1.png" alt="image"> </div>

                                                        <div class="fadeOut owl-carousel owl-theme owl-testimonial">

                                                            <div class="item testimonial-item testimonial-slider-item">

                                                                <div class="testimonial-content">

                                                                    <p class="text" data-swiper-parallax="-200">Great impressions for our website, they work hard and we achieved our goal, thank you entire team for making our project as web presence. </p>

                                                                    <a href="//mdvtiindia.org" target="_blank" class="author" data-swiper-parallax="-150">MDVTI India</a>

                                                                    <a href="//mdvtiindia.org" target="_blank" class="company" data-swiper-parallax="-150">mdvtiindia.org</a>

                                                                </div>

                        <!--<div class="avatar" data-swiper-parallax="-50">

                            <img src="<?php echo base_url();?>front/img/svgs/farmer.svg" alt="Textlab">

                        </div>-->

                    </div>

                    

                    <div class="item testimonial-item testimonial-slider-item">

                        <div class="testimonial-content">

                            <p class="text" data-swiper-parallax="-200">I have recommended their services to a number of other people and if you are looking for a quality sport website then i recommend Webmingo! </p>

                            <a href="//taekwondofederationofindia.com/" target="_blank" class="author" data-swiper-parallax="-150">TFI India</a>

                            <a href="//taekwondofederationofindia.com/" target="_blank" class="company" data-swiper-parallax="-150">taekwondofederationofindia.com</a>

                        </div>

                        <!--<div class="avatar" data-swiper-parallax="-50">

                            <img src="<?php echo base_url();?>front/img/svgs/farmer.svg" alt="Textlab">

                        </div>-->

                    </div>

                    

                    <div class="item testimonial-item testimonial-slider-item">

                        <div class="testimonial-content">

                            <p class="text" data-swiper-parallax="-200">We love the online sales results, we see higher sales revenue per order through the website, and the advantage of having all products visible for the client. </p>

                            <a href="//delhidabba.com/" target="_blank" class="author" data-swiper-parallax="-150">Delhi Dabba</a>

                            <a href="//delhidabba.com/" target="_blank" class="company" data-swiper-parallax="-150">delhidabba.com</a>

                        </div>

                        <!--<div class="avatar" data-swiper-parallax="-50">

                            <img src="<?php echo base_url();?>front/img/svgs/farmer.svg" alt="Textlab">

                        </div>-->

                    </div>

                    

                    <div class="item testimonial-item testimonial-slider-item">

                        <div class="testimonial-content">

                            <p class="text" data-swiper-parallax="-200">This firm was very active and quick in responding to our want and completed the project Lamplighter as requested. Highly recommended to everyone, Great job guys!! </p>

                            <a href="//lamplighter.in/" target="_blank" class="author" data-swiper-parallax="-150">Lamplighter</a>

                            <a href="//lamplighter.in/" target="_blank" class="company" data-swiper-parallax="-150">lamplighter.in</a>

                        </div>

                        <!--<div class="avatar" data-swiper-parallax="-50">

                            <img src="<?php echo base_url();?>front/img/svgs/farmer.svg" alt="Textlab">

                        </div>-->

                    </div>

                    

                    <div class="item testimonial-item testimonial-slider-item">

                        <div class="testimonial-content">

                            <p class="text" data-swiper-parallax="-200">Digital marketers at Web Mingo implement for clients holistically devised ad meticulously planned, prospect targeted and ROI centric email marketing campaigns. </p>

                            <a href="//sandhyahalchalnews.com/" target="_blank" class="author" data-swiper-parallax="-150">Sandhya Halchal </a>

                            <a href="//sandhyahalchalnews.com/" target="_blank" class="company" data-swiper-parallax="-150">sandhyahalchalnews.com</a>

                        </div>

                        <!--<div class="avatar" data-swiper-parallax="-50">

                            <img src="<?php echo base_url();?>front/img/svgs/welder.svg" alt="avatar">

                        </div>-->

                    </div>

                    <div class="item testimonial-item testimonial-slider-item">

                        <div class="testimonial-content">

                            <p class="text" data-swiper-parallax="-200">Excellent job done by entire team of Web Mingo, really satisifed with the amazing design & development from Web Mingo. </p>

                            <a href="//nafeesnursery.com/" target="_blank" class="author" data-swiper-parallax="-150">Nafees Nursery</a>

                            <a href="//nafeesnursery.com/" target="_blank" class="company" data-swiper-parallax="-150">nafeesnursery.com</a>

                        </div>

                        <!--<div class="avatar" data-swiper-parallax="-50">

                            <img src="<?php echo base_url();?>front/img/svgs/welder.svg" alt="avatar">

                        </div>-->

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="testimonial-img" style="bottom: -50px; opacity: 1;">

        <img src="<?php echo base_url();?>front/img/testimonial2.png" alt="image">

    </div>

</section>

<!--<div id="offer_modal" class="modal fade" role="dialog" style="z-index:99999999999999999999;;">-->

<!--  <div class="modal-dialog offer_dialog">-->

      

<!--    <div class="modal-content">-->

<!--      <div class="modal-body p-0">-->

<!--         <button type="button" class="offer_close" data-dismiss="modal">&times;</button>-->

<!--         <a href="<?php echo base_url(); ?>exclusive-offer">-->

<!--             <img src="<?php echo base_url(); ?>front/img/diwalibanner.gif" class="img-responsive" alt="Happy Diwali Web Designing Offer" title="Happy Diwali Web Designing Offer">-->

<!--         </a>-->

<!--     </div>-->

<!-- </div>-->

<!--</div> -->

<!--</div>-->

<style type="text/css">

    .side-quote {

        display:none;

    }

</style>