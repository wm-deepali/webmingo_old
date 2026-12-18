<section class="detail-desc">
	<div class="container white-shadow">
		<div class="row">
			<div class="detail-pic"><img src="http://webmingo.com/front/img/mean.png" class="img" alt="Webmingo | Openings for MERN Stack Developer">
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
					<h4>MERN Stack Developer (Exp with NODE Js Preferred)</h4><span class="designation">Job Location: NOIDA / REMOTE</span>
					<h4>When to Start: Immediate Joiner</h4>
					<p>Work with the latest technologies in JavaScript Stack i.e MERN (Mongo db, Express JS, React Js, Node JS) development in a modern, forward thinking environment.</p>
					<ul>
						<li><i class="fa fa-briefcase"></i><span>Full time</span>
						</li>
						<li><i class="fa fa-user"></i><span>1 Vacancy</span>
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
				<li><i class="fas fa-angle-double-right"></i> This is a role for someone who thrives in a dynamic, fast-paced environment and who wants to play a critical role in the development and enhancement of core technology products. Best of the best MERN Stack Developer required for a great, unique opportunity with a global leader in Business Consulting and Web Development.</li>
				<li><i class="fas fa-angle-double-right"></i> The individual is required to : - Strongly influence the direction of a cutting edge web system that provides immediate real-time simulation of data for a variety of technical platforms.</li>
				<li><i class="fas fa-angle-double-right"></i> Work with the latest technologies in JavaScript Stack i.e MERN (Mongo db, Express JS, React JS, Node JS) development in a modern, forward thinking environment.</li>
			</ul>
		</div>
		<div class="row row-bottom">
			<h2 class="detail-title">Eligibility Criteria</h2>
			<ul class="detail-list">
				<li><i class="fas fa-angle-double-right"></i> Experience: Minimum 2+ years experience</li>
				<li><i class="fas fa-angle-double-right"></i> Education: Any Graduate in I.T. Field</li>
				<li><i class="fas fa-angle-double-right"></i> Skills: Mongo db, Express JS, React Js, Node JS (Expertise)</li>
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
              <input type="hidden" name="post" value="MERN Stack Deveoper">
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
