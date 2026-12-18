<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>WorldCup Leads</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i>  Manage WorldCup Leads</li>
      <li class="breadcrumb-item active">WorldCup Leads</li>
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
      <table class="table table-bordered table-hover display nowrap margin-top-10 table-responsive" id='example1'>
        <thead>
          <tr>
            <th>Date & Time</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile No.</th>
            <th>Mobile Verified</th>
            <th>Match Date</th>
            <th>Match Between</th>
            <th>Winning Country Name</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($enquiry as $data) { ?>
          <tr>
            <td><?php print_r(date("d-m-Y",strtotime($data->created_at))); ?></td>
            <td><?php print_r($data->name); ?></td>
            <td><?php print_r($data->email); ?></td>
            <td><?php print_r($data->mobile); ?></td>
            <td><?php print_r(ucfirst($data->mobile_verified)); ?></td>
            <td><?php print_r($data->match_date ? date('dS-F-Y',strtotime($data->match_date)) : ""); ?></td>
            <td><?php print_r($data->match_between); ?></td>
            <td><?php print_r($data->wining_country); ?></td>
            <td><a href="#" title="delete" onclick="dlt_row('<?php print_r($data->id); ?>')"><i class="fa fa-trash" aria-hidden="true"></i></a>
            <a href=<?php print_r("tel:".$data->mobile); ?>><i class="fa fa-phone" aria-hidden="true" style="margin:10px"></i></a>
            <a href=<?php print_r("https://api.whatsapp.com/send?phone=".$data->mobile); ?>><i class="fa fa-whatsapp" aria-hidden="true" style="margin:10px"></i></a>
            </td>
            
          </tr>

        <?php } ?>
      </tbody>
      <tfoot>
          <th>Date & Time</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile No.</th>
            <th>Mobile Verified</th>
            <th>Match Date</th>
            <th>Match Between</th>
            <th>Winning Country Name</th>
            <th>Action</th>
      </tfoot>
    </table>
  </div>

</div>
<!-- /.box-body -->
</div>

</div>
</div>
</div>

<div class="modal" id="add-sub-category">
  <div class="modal-dialog">
    <div class="modal-content"> 
      
      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Service Category</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      
      <!-- Modal body -->
      <div class="modal-body">
       <form method="POST" action="<?= base_url(); ?>wm_admin/add_service_category">
		  <div class="form-group row">
			<div class="col-sm-12">
          <label class="label-control">Service Category</label>
          <input type="text" name="service_name" class="form-control" id="inputName">
            </div>
          </div>
          <div class="form-action row">
            <div class="col-sm-12 text-center">
              <button class="btn btn-primary btn-save" type="submit">Submit</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  function change_status(row_id,val) {
    var baseurl = '<?php echo base_url(); ?>';
    var tbl_name = "landing_enquiry";
      if(row_id != null)
      {
          $.ajax({
          url: baseurl+"Wm_admin/change_status",
          type: "POST",
          data: {"status":val,"id":row_id,"tbl":tbl_name},
            success: function(result)
            {
              location.reload();
            }
          });
      }
  }

    function enquiryStatus(row_id,val) {
    var baseurl = '<?php echo base_url(); ?>';
    var tbl_name = "landing_enquiry";
      if(row_id != null)
      {
          $.ajax({
          url: baseurl+"Wm_admin/enquiryStatus",
          type: "POST",
          data: {"status":val,"id":row_id,"tbl":tbl_name},
            success: function(result)
            {
              location.reload();
            }
          });
      }
  }
  function  dlt_row(row_id) {
    var baseurl = '<?php echo base_url(); ?>';
    var tbl_name = "manage_worldcup_leads";
      if(row_id != null)
      {
          $.ajax({
          url: baseurl+"Wm_admin/dlt_row",
          type: "POST",
          data: {"id":row_id,"tbl":tbl_name},
            success: function(result)
            {
              location.reload();
            }
          });
      }
  }
</script>

