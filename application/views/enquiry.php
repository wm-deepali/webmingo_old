<div class="contact-area pt-100">
  <div class="container">
    <div class="row">
      <div class="col-md-8 col-xs-12">
        <div class="contact-wrap">
          <h3>Get in touch with us</h3>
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
            <div class="row">
             <div class="col-xs-12 col-sm-6">
              <input type="text" placeholder="Name*" name="name" pattern="[a-zA-Z\s]+" required="">
              <span class="required-server"><?php echo form_error('name','<p style="color:#F83A18">','</p>'); ?></span>
            </div>
            <div class="col-xs-12  col-sm-6">
              <input type="text" placeholder="Email*" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,5}$" required="">
              <span class="required-server"><?php echo form_error('email','<p style="color:#F83A18">','</p>'); ?></span>
            </div></div>
            <div class="row">
            <div class="col-xs-12 col-sm-6">
              <input type="text" placeholder="Mobile*" name="phone" pattern="[789][0-9]{9}" data-toggle="tooltip" title="Enter 10 Digit Mobile Number!" required="">
              <span class="required-server"><?php echo form_error('phone','<p style="color:#F83A18">','</p>'); ?></span>
            </div>
            <div class="col-xs-12  col-sm-6">
              <select class="form-control" name="subject" required>
               <option value="">Enquiry For *</option>
               <option value="General Enquiry">General Enquiries</option>
               <option value="Feedback/Complaint">Feedback/Complaint</option>
               <option value="Career Opportunity">Career Opportunity</option>
             </select>
             <span class="required-server"><?php echo form_error('subject','<p style="color:#F83A18">','</p>'); ?></span>
           </div></div>
           <div class="row">
           <div class="col-xs-12 col-sm-12">
            <textarea class="contact-textarea" placeholder="Message*" id="msg" name="message" required></textarea>
            <span class="required-server"><?php echo form_error('message','<p style="color:#F83A18">','</p>'); ?></span>
          </div></div>
          <div class="row">
              <div class="col-sm-6">
                   <input type="text" autocomplete="off" name="userCaptcha" class="form-control7" placeholder="Enter captcha Text" value="<?php if(!empty($userCaptcha)){ echo $userCaptcha;} ?>" />
`                   <span class="required-server"><?php echo form_error('userCaptcha','<p style="color:#F83A18">','</p>'); ?></span>
              </div>
              <div class="col-sm-6"><?php echo $captcha['image']; ?></div>
          </div>
          <div class="col-xs-12 col-sm-12">
            <button id="submit" class="cont-submit btn-contact" name="submit">SEND MESSAGE</button>
          </div>
        </div>
        <?php echo form_close(); ?>
    </div>
    <div class="col-md-4 col-sm-6 col-xs-12">
    <div class="service-contact">
        <h1 class="h6">Business Enquiry for Website Designing and Development</h1>
      <ul>
        <li>
          <div class="service-contact-icon">
            <i class="fa fa-phone"></i>
          </div>
          <div class="service-contact-info">
            <p><span>+91-7499366724</span><span>+91-7607770184</span></p>
          </div>
        </li>
        <li>
          <div class="service-contact-icon">
            <i class="fa fa-envelope"></i>
          </div>
          <div class="service-contact-info">
            <p>business [at] webmingo dot com <br> webmingo [at] gmail dot com</p>
          </div>
        </li>
        
      </ul>
    </div>
  </div>
  </div>
  
</div>
</div>
</div>
<section class="map">
	<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14236.104758175934!2d80.973313!3d26.870909!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xfb5cc225b2f58aa2!2sWeb+Mingo+IT+Solutions+Pvt.+Ltd!5e0!3m2!1sen!2sin!4v1514115838893" width="100%" height="500px" frameborder="0" style="border:0" allowfullscreen></iframe>
</section>