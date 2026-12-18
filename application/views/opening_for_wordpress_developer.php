<section class="detail-desc">
  <div class="container white-shadow">
    <div class="row">
      <div class="detail-pic"><img src="<?php echo base_url();?>front/img/wpdev.png" class="img" alt="">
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
          <h4>Wordpress Developer</h4><span class="designation">Job Location: Lucknow </span>
          <p>We are looking for an experienced Wordpress Developer who wants to become part of our innovative, team-oriented and rapidly growing company. Candidate should have superior development Skills in designing and Should be a Server Interaction expert and to convert briefs into visually engaging layouts.</p>
          <ul>
            <li><i class="fa fa-briefcase"></i><span>Full time</span>
            </li>
            <li><i class="fa fa-user"></i><span>02 Vacancies</span>
            </li>
          </ul>
        </div>
      </div>
      <div class="col-md-4 col-sm-4">
        <div class="get-touch">
         <h4>Get in Touch</h4> 
         <ul>
          <li><i class="fa fa-map-marker"></i><span>1st Floor, Dayal Chamber, 3-Way Road, Ram Mohan Rai Marg, Hazratganj - 226001, Lucknow, U.P., India</span>
          </li>
          <li><i class="fa fa-envelope"></i><span>webmingo@gmail.com</span>
          </li>
          <li><i class="fa fa-phone"></i><span>+91-522-4044248</span>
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
        <li><i class="fas fa-angle-double-right"></i> Design and implement new features and functionality.</li>
        <li><i class="fas fa-angle-double-right"></i> Translate concepts into user flows, wireframes, mockups and prototypes that lead to intuitive user experiences.</li>
        <li><i class="fas fa-angle-double-right"></i> Formulate responsive designs for a wide range of devices and interfaces.</li>
        <li><i class="fas fa-angle-double-right"></i> Identify design problems and devise elegant solutions.</li>
        <li><i class="fas fa-angle-double-right"></i> Make strategic design and development decisions related to core or new functions and features.</li>
        <li><i class="fas fa-angle-double-right"></i> Take a user-centered design approach and rapidly test and iterate your designs.</li>
        <li><i class="fas fa-angle-double-right"></i> Collaborate with other team members and stakeholders.</li>
      </ul>
    </div>
    <div class="row row-bottom">
      <h2 class="detail-title">Eligibility Criteria</h2>
      <ul class="detail-list">
        <li><i class="fas fa-angle-double-right"></i> Experience: 0-6  month experience on CMS Wordpress (Fresher can also apply).</li>
        <li><i class="fas fa-angle-double-right"></i> Education: Minimum 10+2.</li>
        <li><i class="fas fa-angle-double-right"></i> Skills: AJAX, HTML5, PHP, MySQL, JavaScript, Shopify or Magento, WordPress.</li>
        <li><i class="fas fa-angle-double-right"></i> Preference: Good Hands on Wordpress, Shopify & Magento.</li>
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
           <input type="text" class="form-control" name="name" placeholder="Enter Your Name*" pattern="[a-zA-Z\s]+" required="">
           <input type="hidden" name="post" value="WordPress Developer">
         </div>
       </div>
       <div class="form-group row">
        <div class="col-sm-12">
         <label>Your Email</label>
         <input type="text" class="form-control" placeholder="Enter Your Email*" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,5}$" required="">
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