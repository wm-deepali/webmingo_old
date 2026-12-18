<div class="contact-area pt-100">
  <div class="container">
    <div class="row">
      <div class="col-md-8 col-xs-12">
        <div class="contact-wrap">
          <h3>LET'S DISCUSS HOW WE CAN HELP YOUR BUSINESS.</h3>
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
          <div class="row">
           <div class="col-xs-12 col-sm-6">
            <input type="text" placeholder="Your Name*" value="" name="name" required="">
          </div>
          <div class="col-xs-12  col-sm-6">
            <input type="text" placeholder="Company Name*" value="" name="company_name" required="">
          </div>
          <div class="col-xs-12 col-sm-6">
            <input type="text" placeholder="Your Email*" value="" name="email" required="">
          </div>
          <div class="col-xs-12  col-sm-6">
            <input type="text" placeholder="Your Mobile Number*" name="mobile" data-toggle="tooltip" title="Enter 10 Digit Mobile Number!" required="">
          </div>
          <div class="col-xs-12  col-sm-12">
            <input type="text" placeholder="Current website (if any)" name="current_website">
          </div>
         

          <?php $i="1"; foreach($services_details as $service) {  ?>
             <div class="col-xs-12 col-sm-6">
           <label class="label-check">
            <input type="checkbox" value="<?php print_r($service->service_name); ?>" name="website[]" <?php if($service->service_name=='Static Website') { echo "checked"; } ?> class="checkBox">
            <?php print_r($service->service_name); ?>
          </label></div>
          <?php $i++; } ?>
      
      <div class="col-xs-12 col-sm-12">
        <label class="label label-control">Choose Your Budget</label>
        <div class="row">
         <div class="col-sm-4 col-xs-4">
          <select class="form-control" name="budget_type" required id="budget_select">
           <option value="">Choose Currency</option>
           <option value="1">Rupee (INR)</option>
           <option value="2">Dollar ($)</option>
         </select>
       </div>
       <div class="col-xs-8 col-sm-8" style="display: none;" id="inr_budget">
         <select class="form-control" name="budget[]">
          <option value="">Select Your Budget</option>
          <option value="Below 6,000">Below Rs. 6,000</option>
          <option value="6000-15000">Rs. 6,000 - Rs. 15,000</option>
          <option value="15000-25000">Rs. 15,000 - Rs. 25000</option>
          <option value="25000+">Rs. 25000 +</option>
        </select>
      </div>
      <div class="col-xs-8 col-sm-8" style="display: none;" id="dollar_budget">
       <select class="form-control" name="budget[]" >
        <option value="">Select Your Budget</option>
        <option value="Below 100">Below 100</option>
        <option value="100-250">100 - 250</option>
        <option value="250-400">250 - 400</option>
        <option value="400+">400+ </option>
      </select>
    </div>
  </div>
</div>

<div class="col-xs-12 col-sm-12">
  <textarea class="contact-textarea" placeholder="Please describe your project*" id="about" name="about" required></textarea>
</div>
<div class="col-xs-6 col-sm-6">
  <input type="text" autocomplete="off" name="userCaptcha" class="form-control7" placeholder="Enter captcha Text" value="<?php if(!empty($userCaptcha)){ echo $userCaptcha;} ?>" />
<span class="required-server"><?php echo form_error('userCaptcha','<p style="color:#F83A18">','</p>'); ?></span>
</div>
<div class="col-xs-6 col-sm-6">
<?php echo $captcha['image']; ?>
</div>
<div class="col-xs-12 col-sm-12">
  <button id="submit" class="cont-submit btn-contact" type="submit" name="submit">Submit</button>
</div>
</div>
<?php echo form_close(); ?>
</div>
</div>
<div class="col-md-4 col-sm-6 col-xs-12">
  <div class="service-contact">
    <ul>
      <li>
        <div class="service-contact-icon">
          <i class="fa fa-phone"></i>
        </div>
        <div class="service-contact-info">
          <p>+91-522-4044248 <span>+91-7607770184</span></p>
        </div>
      </li>
      <li>
        <div class="service-contact-icon">
          <i class="fa fa-envelope"></i>
        </div>
        <div class="service-contact-info">
          <p>business@webmingo.com webmingo@gmail.com</p>
        </div>
      </li>

    </ul>
  </div>
</div>
</div>
</div>
</div>

<section class="map">
	<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14236.104758175934!2d80.973313!3d26.870909!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xfb5cc225b2f58aa2!2sWeb+Mingo+IT+Solutions+Pvt.+Ltd!5e0!3m2!1sen!2sin!4v1514115838893" width="100%" height="500px" frameborder="0" style="border:0" allowfullscreen></iframe>
</section>