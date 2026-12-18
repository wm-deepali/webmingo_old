<section class="detail-desc">
	<div class="container white-shadow">
		<div class="row">
			<div class="detail-pic"><img src="<?php echo base_url();?>front/img/html.png" class="img" alt="">
			</div>
		</div><?php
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
                </div><?php }  ?>
		<div class="row bottom-mrg">
			<div class="col-md-8 col-sm-8">
				<div class="detail-desc-caption">
					<h4>Frontend Developer (HTML, Bootstratp, CSS, React JS)</h4><span class="designation">Job Location: NOIDA</span>
					<p>1 position available for a Web Designer with strong experience in HTML, Boostrap, CSS along with React.js, & API integration, 
					</p>
					<p>Should be proficient in UI in using React Js, & HTML / Bootstratp, and Should have good experience in Rest API Integrations</p>
					<p>Having Experience with UX is would be plus</p>
					<p>Required with minimum 2 Years of experience with React js, HTML, CSS, Bootstrap, Javascript, 
					JQuery, Figma, Familiar with Photoshop, Figma would be plus</P>
					<p>Strong Hands on 3rd Party API's like Agora, Zoom SDK, CRMs, E-Commerce, Payment Gateway, Live Streaming etc.</p>
				<!--	<p>Front-end Developer</p>
				<p>Minimum 2 years experience in Front-end Development using REACT Js, experience with Designing, Development and API Integrations,
		should have up-to-date knowledge to interpret our clients needs and to design solutions using the UX provided with high visual impact. 
		</p> -> 
					<ul>
						<li><i class="fa fa-briefcase"></i><span>Full time</span>
						</li>
						<li><i class="fa fa-user"></i><span>2 Vacancies</span>
						</li>
					</ul>
				</div>
			</div>
			<div class="col-md-4 col-sm-4">
				<div class="get-touch">
					<h4>Get in Touch</h4>
					<ul>
					<!--	<li><i class="fa fa-map-marker"></i><span>1st Floor, Dayal Chamber, 3-Way Road, Ram Mohan Rai Marg, Hazratganj - 226001, Lucknow, U.P., India</span>
						</li>
						<li><i class="fa fa-phone"></i><span>+91-522-4044248</span> -->
						</li>
						<li><i class="fa fa-envelope"></i><span> hr@webmingo.com</span>
						</li>
						<li><i class="fa fa-mobile"></i><span> +91-7607770184</span>
						</li>
					</ul>
				</div>
			</div>
		</div>
		<div class="row no-padd">
      <div class="col-md-5 col-sm-5">
       <ul class="detail-footer-social">
        <li><a href="https://www.facebook.com/webmingoweb" target="_blank"><i class="fab fa-facebook-f"></i></a>
        </li>
        <li><a href="https://twitter.com/webmingoweb" target="_blank"><i class="fab fa-twitter"></i></a>
        </li>
        <li><a href="https://www.linkedin.com/company/webmingoweb/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
        </li>
        <li><a href="https://www.instagram.com/webmingoweb/" target="_blank"><i class="fab fa-instagram"></i></a>
        </li>
      </ul>
    </div>
    <div class="col-md-7 col-sm-7">
     <div class="detail-pannel-footer-btn pull-right"><a href="#quickapply" data-target="#quickapply" data-toggle="modal" class="footer-btn grn-btn" title="">Quick Apply</a>
     </div>
   </div>
 </div>
</div>
</section>

<section class="full-detail-description full-detail">
	<div class="container">
		<div class="row row-bottom">
			<h2 class="detail-title">Job Description/Responsibilities</h2>
			<ul class="detail-list">
				<li><i class="fas fa-angle-double-right"></i> Designing UI using Figma, or reference provided, REST API & 3rd Party API Integrations
				</li>
				<li><i class="fas fa-angle-double-right"></i>Creating HTML Pages in HTML5/BOOSTRAP, CSS3 and JavaScript/jQuery.</li>
				<li><i class="fas fa-angle-double-right"></i>Maintenance of the sites and updating them.</li>
				<li><i class="fas fa-angle-double-right"></i>Ensuring design colours, fonts, images are in tune with layout.</li>
				<li><i class="fas fa-angle-double-right"></i>Knowledge with Figma / UX would be Plus</li>
			</ul>
		</div>
		<div class="row row-bottom">
			<h2 class="detail-title">Eligibility Criteria</h2>
			<ul class="detail-list">
				<li><i class="fas fa-angle-double-right"></i> Experience: Minimum 3 Years Experience</li>
				<li><i class="fas fa-angle-double-right"></i>Education: Any Graduate</li>
				<li><i class="fas fa-angle-double-right"></i>Key Skills: React Js, HTML5/CSS3,Figma, JavaScript/jQuery, Adobe Photoshop, etc.</li>
			</ul>
		</div>
	</div>
</section>
<div id="quickapply" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Apply Now</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        	<?php 
              $attributes=array('class' => 'form form-horizontal');
              echo form_open_multipart('',$attributes);
            ?>
            <span style="color:red;"> <?php echo validation_errors(); ?></span>
        	<div class="form-group row">
        		<div class="col-sm-12">
        			<label>Your Name</label>
        			<input type="text" class="form-control" placeholder="Enter Your Name*" name="name" pattern="[a-zA-Z\s]+" required="">
        		</div>
         </div>
         <div class="form-group row">
          <div class="col-sm-12">
           <label>Your Email</label>
           <input type="text" class="form-control" placeholder="Enter Your Email*" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,5}$" required="">
           <input type="hidden" name="post" value="Web Designer">
         </div>
       </div>
       <div class="form-group row">
        <div class="col-sm-12">
         <label>Your Mobile Number</label>
         <input type="text" class="form-control" placeholder="Enter Your Number*" name="phone" pattern="[789][0-9]{9}" data-toggle="tooltip" title="Enter 10 Digit Mobile Number!" required="">
       </div>
     </div>
     <div class="form-group row">
      <div class="col-sm-12">
       <label>Upload Your Resume</label>
       <input type="file" class="form-control" name="resume" required=""> 
     </div>
   </div>
 </div>
 <div class="modal-footer">
  <button type="submit" class="btn btn-primary" name="submit">Submit Now</button>
  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
</div>
</div>
<?php echo form_close(); ?>
</div>
</div>
