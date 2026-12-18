 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Dashboard
    </h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item active">Dashboard</li>
    </ol>
  </section>
  <!-- Main content -->
  <section class="content">
    <!-- Small boxes (Stat box) -->
    <div class="row">
      <div class="col-xl-3 col-md-6 col-12">
        <div class="info-box bg-blue">
          <span class="info-box-icon push-bottom"><i class="fa fa-user"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Booking</span>
            <span class="info-box-number"><?php print_r($this->Admin_model->countData('wm_book')); ?></span>
            <div class="progress">
              <div class="progress-bar" style="width: 45%"></div>
            </div>
            <span class="progress-description">
              
            </span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>
      <!-- /.col -->
      <div class="col-xl-3 col-md-6 col-12">
        <div class="info-box bg-green">
          <span class="info-box-icon push-bottom"><i class="ion ion-ios-eye-outline"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Enquiries</span>
            <span class="info-box-number"><?php print_r($this->Admin_model->countData('wm_enquiry')); ?></span>

            <div class="progress">
              <div class="progress-bar" style="width: 40%"></div>
            </div>
            <span class="progress-description">
              
            </span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>
      <!-- /.col -->
      <div class="col-xl-3 col-md-6 col-12">
        <div class="info-box bg-purple">
          <span class="info-box-icon push-bottom"><i class="fa fa-inr"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Careers</span>
            <span class="info-box-number"><?php print_r($this->Admin_model->countData('wm_careers')); ?></span>
            <div class="progress">
              <div class="progress-bar" style="width: 85%"></div>
            </div>
            <span class="progress-description">
             
            </span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>
      <!-- /.col -->
      <div class="col-xl-3 col-md-6 col-12">
        <div class="info-box bg-red">
          <span class="info-box-icon push-bottom"><i class="fa fa-inr"></i></span>

          <div class="info-box-content">
            <span class="info-box-text">Total Success Payments</span>
            <span class="info-box-number"><?php print_r($this->Admin_model->countWhere('wm_payment',array('payment_status'=>'1'))); ?></span>

            <div class="progress">
              <div class="progress-bar" style="width: 50%"></div>
            </div>
            <span class="progress-description">
             
            </span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
    <div class="box">
      <div class="box-header">
        <h3 class="box-title">Enquiry</h3>
        <h6 class="box-subtitle"></h6>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
       <div class="table-rs">
        <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
          <thead>
            <tr>
              <th>Sr. No</th>
              <th>Enquiry For</th>
              <th>Name</th>
              <th>Email</th>
              <th>Mobile Number</th>
              <th>Description</th>
            </tr>
          </thead>
          <tbody>
            <?php $i=1; foreach($get_enquiry as $enquiry) {  ?>
            <tr>
              <td><?php echo $i; ?></td>
              <td><?php print_r($enquiry->enquiry_for); ?></td>
              <td><?php print_r($enquiry->name); ?></td>
              <td><?php print_r($enquiry->email); ?></td>
              <td><?php print_r($enquiry->mobile); ?></td>
              <td><?php print_r($enquiry->msg); ?></td>
            </tr>
          <?php $i++; }  ?>
          </tbody>
          <tfoot>
            <tr>
              <th>Sr. No</th>
              <th>Service Type</th>
              <th>Name</th>
              <th>Email</th>
              <th>Mobile Number</th>
              <th>Description</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
    <!-- /.box-body -->
  </div>
  <div class="box">
    <div class="box-header">
      <h3 class="box-title">Quote's Enquiry</h3>
      <h6 class="box-subtitle"></h6>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
     <div class="table-rs">
      <table id="example1" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
        <thead>
          <tr>
            <th>Sr. No</th>
            <th>Company Name</th>
            <th>Services</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile Number</th>

            <th>Description</th>
          </tr>
        </thead>
        <tbody>
          <?php $j=1; foreach($get_quote as $quote) {  ?>
          <tr>
            <td><?php echo $j; ?></td>
            <td><a href="https://<?php print_r($quote->current_website); ?>"><?php print_r($quote->company_name); ?></a></td>
            <td><?php $service = explode(',',$quote->website); 
                    for($a=0;$a<count($service);$a++)
                    {
                      $service_data = $this->Admin_model->getWhere('wm_services',array('id'=>$service[$a]));
                      print_r($service_data[0]->service_name);
                      echo ", ";
                    }
                ?>
            </td>
            <td><?php print_r($quote->name); ?></td>
            <td><?php print_r($quote->email); ?></td>
            <td><?php print_r($quote->mobile_no); ?></td>
            <td><?php print_r($quote->about); ?></td>
          </tr>
        <?php $j++; } ?>
        </tbody>
        <tfoot>
          <tr>
            <th>Sr. No</th>
            <th>Subject</th>
            <th>Service</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile Number</th>
            <th>Description</th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
  <!-- /.box-body -->
</div>
<div class="box">
  <div class="box-header">
    <h3 class="box-title">Careers</h3>
    <h6 class="box-subtitle"></h6>
  </div>
  <!-- /.box-header -->
  <div class="box-body">
   <div class="table-rs">
    <table id="example2" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
      <thead>
        <tr>
          <th>Sr. No</th>
          <th>Applied for</th>
          <th>Name</th>
          <th>Email</th>
          <th>Mobile Number</th>
          <th>Applied on</th>
        </tr>
      </thead>
      <tbody>
        <?php $l=1; foreach($get_careers as $carrer) { ?>
        <tr>
          <td><?php echo $l; ?></td>
          <td><?php print_r($carrer->apply_for); ?></td>
          <td><?php print_r($carrer->name); ?></td>
          <td><?php print_r($carrer->email); ?></td>
          <td><?php print_r($carrer->number); ?></td>
          <td><?php print_r(date("d-m-Y",strtotime($carrer->created_at))); ?></td>
        </tr>
      <?php $l++; } ?>
      </tbody>
      <tfoot>
        <tr>
          <th>Sr. No</th>
          <th>Applied for</th>
          <th>Name</th>
          <th>Email</th>
          <th>Mobile Number</th>
          <th>Applied on</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
<!-- /.box-body -->
</div>
</section>
<!-- /.content -->
</div>

