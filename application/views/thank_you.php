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
<section class="g">
  <div class="container"> 
    <div class="order-success"> <i class="fa fa-check"></i>
      <h6>Congratulation! </h6>
      <p>Thank You for sending your enquiry, one of our executive will contact you soon.</p>
      <a href="<?php echo base_url(); ?>" class="btn btn-primary">Back to Home</a> </div>
    </div>
  </section>
  <script type="text/javascript">
    window.setTimeout(function(){
      window.location.href = "<?php echo base_url(); ?>";

    }, 5000);
  </script>