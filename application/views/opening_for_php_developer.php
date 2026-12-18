<section class="detail-desc">
	<div class="container white-shadow">
		<div class="row">
			<div class="detail-pic"><img src="<?php echo base_url();?>front/img/php.png" class="img" alt="Webmingo | Openings for Php Developer">
			</div>
		</div>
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
        ?>
		<div class="row bottom-mrg">
			<div class="col-md-8 col-sm-8">
				<div class="detail-desc-caption">
					<h4>Laravel Developer</h4><span class="designation">Job Location: NOIDA</span>
					<p>Should have minimum 3 years of working experience in Laravel Development & MySql, Good knowledge of HTML, CSS, AJAX, JQuery, JavaScript, JSON is desirable Rich work exposure of APIs & Payment Gateway Integration</p>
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
						
						<li><i class="fa fa-phone"></i><span>+91-522-4044248</span>
						</li> -->
						<li><i class="fa fa-envelope"></i><span>hr@webmingo.com</span>
						</li>
						<li><i class="fa fa-mobile"></i><span>+91-7607770184</span>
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
				<li><i class="fas fa-angle-double-right"></i> Define and recommend the solution/platform/approach for meeting the product owner's expectations.</li>
				<li><i class="fas fa-angle-double-right"></i> Define the roadmap, step by step breakdown for implementation of the finalized solution.Provide estimations for implementation of the solution.</li>
				<li><i class="fas fa-angle-double-right"></i> Work on development of the solution as defined based upon product owners requirements.Work closely with the development team and guide and lead them from the front towards successful and timely completion of the project.</li>
				<li><i class="fas fa-angle-double-right"></i> Understanding of OOPs and MVC concepts.</li>
				<li><i class="fas fa-angle-double-right"></i> Experience with Agile process.Experience with GIT/SVN management and maintenance of code base and deployment using the same.</li>
			</ul>
		</div>
		<div class="row row-bottom">
			<h2 class="detail-title">Eligibility Criteria</h2>
			<ul class="detail-list">
				<li><i class="fas fa-angle-double-right"></i> Experience: Minimum 2 Years Experience</li>
				<li><i class="fas fa-angle-double-right"></i> Education: B-Tech / B.C.A. / M-Tech / M.C.A</li>
				<li><i class="fas fa-angle-double-right"></i> Desired Skills: Php Core | Code Igniter | Wordpress | Magento | Laravel.</li>
				<li><i class="fas fa-angle-double-right"></i> Preference Skills: Code Igniter</li>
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
        	<div class="form-group row">
        		<div class="col-sm-12">
        			<label>Your Name</label>
        			<input type="text" class="form-control" placeholder="Enter Your Name*" name="name" pattern="[a-zA-Z\s]+" required="">
              <input type="hidden" name="post" value="PHP Deveoper">
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-12">
             <label>Your Email</label>
             <input type="text" class="form-control" placeholder="Enter Your Email*" name="email"  pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,5}$" required="">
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
<?php echo form_close(); ?>
</div>
</div>
</div>
