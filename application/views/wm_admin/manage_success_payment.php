<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Payment Management
    </h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i> Payment Management</li>
      <li class="breadcrumb-item active">All Payment</li>
    </ol>
  </section>

  <div class="box">

    <div class="box-header">

      <h3 class="box-title">Report Data</h3>
      <h6 class="box-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
     <div class="table-rs">
      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
        <thead>
          <tr>
            <th>Date & Time</th>
            <th>Name</th>
            <th>Mob No.</th>
            <th>Email</th>
            <th>Purpose</th>
            <th>Amount</th>
            <th>Order Id</th>
            <th>Transaction Id</th>
            <th>Status</th>
            <!--<th>Action</th>-->
          </tr>
        </thead>
        <tbody>
          <?php foreach($success_payments as $payments) {   ?>
          <tr>
            <td><?php print_r($payments->created_at); ?></td>
            <td><?php print_r($payments->name); ?></td>
            <td><?php print_r($payments->phone); ?></td>
            <td><?php print_r($payments->email); ?></td>
            <td><?php
                      $item_info = $this->Admin_model->getWhere('wm_services',array('id'=>$payments->purpose));
                      print_r($item_info[0]->service_name);
              ?></td>
            <td><?php if($payments->currency=="1") { ?><i class="fa fa-inr"></i> <?php } else { echo "$"; } print_r($payments->amount); ?> </td>
            <?php 
              $country_data = $this->Admin_model->getWhere('wm_countries',array('id'=>$payments->country));
                $country_name = $country_data[0]->name;
                $state_data = $this->Admin_model->getWhere('wm_state',array('state_id'=>$payments->state));
                if(!empty($state_data))
                {
                  $state_name = $state_data[0]->state_name;
                }
                $city_data = $this->Admin_model->getWhere('wm_city',array('city_id'=>$payments->city));
                if(!empty($city_data))
                {
                  $city_name = $city_data[0]->city_name;
                }
              

            ?>
            <td><a onclick="vieworderdetail('<?php print_r(date("d-m-Y",strtotime($payments->created_at))); ?>','<?php print_r($payments->order_id); ?>','<?php echo $country_name; ?>','<?php echo @$state_name; ?>','<?php echo @$city_name; ?>','<?php print_r($payments->name); ?>','<?php print_r($payments->email); ?>','<?php print_r($payments->phone); ?>','<?php print_r($payments->address); ?>','<?php print_r($payments->zipcode); ?>','<?php print_r($item_info[0]->service_name); ?>')" href="#order_detail" data-target="#order_detail" data-toggle="modal"><?php print_r($payments->order_id); ?></a></td>
            <td><a onclick="viewtransactiondetail('<?php print_r(date("d-m-Y",strtotime($payments->created_at))); ?>','<?php print_r($payments->amount); ?>','<?php print_r($payments->transaction_id); ?>','<?php print_r($payments->payment_status); ?>')" href="#payment_detail" data-target="#payment_detail" data-toggle="modal"><?php print_r($payments->transaction_id); ?></a></td>
            <td><?php if($payments->payment_status=="0"){ echo "Pending"; } else if($payments->payment_status=="2") { echo "Cancelled";  } else if ($payments->payment_status=="1") { echo "Success"; } else{ echo "Failed"; } ?></td>
          </tr>
        <?php }  ?>
        </tbody>
        <tfoot>
          
        </tfoot>
      </table>
  </div>

</div>
<!-- /.box-body -->
</div>

</div>
</div>
</div>

<!-- Modal -->
<div id="order_detail" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Order Details</h4>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
        	<table class="table table-bordered">
        		<thead>
              <tr>
                <th>Date &amp; Time</th>
                <td id="date"></td>
                <th>Order Id</th>
                <td id="order_id"></td>
              </tr>
              <tr>
                <th>Purpose</th>
                <td id="purpose"></td>
                <th>Name</th>
                <td id="name"></td>
              </tr>
              <tr>
                <th>Email</th>
                <td id="email"></td>
                <th>Mob No.</th>
                <td id="number"></td>
              </tr>
              <tr>
                <th>Address</th>
                <td colspan="3" id="address"></td>
              </tr>
              <tr>
                <th>Country</th>
                <td id="country"></td>
                <th>State</th>
                <td id="state"></td>
              </tr>
              <tr>
                <th>City</th>
                <td id="city"></td>
                <th>Zipcode</th>
                <td id="zip"></td>
              </tr>
            </thead>
        	</table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>


<div id="payment_detail" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Transaction ID : <span id="transa_id"></span></h4>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Date &amp; Time</th>
                <td id="date_time"></td>
                <th>Status</th>
                <td id="current_status"></td>
              </tr>
              <tr>
                <!-- <th>Payment Mode</th>
                <td>Online</td> -->
                <th>Amount</th>
                <td></i><span id="tot_amount"></span></td>
              </tr>
            </thead>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<script type="text/javascript">
  function vieworderdetail(date,or_id,co_na,sta_na,ci_na,na,em,ph,addr,zip,pur) 
  {
    $('#date').html(date);
    $('#order_id').html(or_id);
    $('#country').html(co_na);
    $('#state').html(sta_na);
    $('#city').html(ci_na);
    $('#name').html(na);
    $('#email').html(em);
    $('#number').html(ph);
    $('#address').html(addr);
    $('#zip').html(zip);
    $('#purpose').html(pur);
  }
  function viewtransactiondetail(date,amount,tran_id,pay_sta) {
    var payment_status="";
    if(pay_sta=="0")
    {
      var payment_status = "Pending";
    }
    else if(pay_sta=="1")
    {
      var payment_status = "Success";
    }
    else if(pay_sta=="2")
    {
      var payment_status = "Cancel";
    }
    else
    {
      var payment_status = "Failed";
    }

    $('#current_status').html(payment_status);
    $('#tot_amount').html(amount);
    $('#date_time').html(date);
    $('#transa_id').html(tran_id);
  }
</script>