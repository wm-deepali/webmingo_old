<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Digital Marketting Leads
    </h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i>  Enquiry Management</li>
      <li class="breadcrumb-item active">Marketting Enquiry</li>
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
      <table id="example1" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
        <thead>
          <tr>
            <th>Date & Time</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile Number</th>
            <th>Course</th>
            <th>Form Type</th>
            <th>Page Type</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($get_enquiry as $enquiry) { ?>
          <tr>
            <td><?php print_r($enquiry->created_at); ?></td>
            <td><?php print_r($enquiry->name); ?></td>
            <td><?php print_r($enquiry->email); ?></td>
            <td><?php print_r($enquiry->mobile); ?></td>
            <td><?php print_r($enquiry->course ); ?></td>
            <td><?php print_r($enquiry->form_type ); ?></td>
            <td><?php print_r($enquiry->page_type ); ?></td>
            <td><a href="<?php echo base_url(); ?>wm_admin/delete_digital_leads/<?php echo $enquiry->id; ?>"><i class="fa fa-trash" aria-hidden="true"></i></a></td></li>
             
           
        </tr>
      <?php } ?>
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

<script type="text/javascript">
  function  managquery_status(row_id,val) {
    var baseurl = '<?php echo base_url(); ?>';
    var tbl_name = "wm_enquiry";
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

  function  dlt_row(row_id) {
    var baseurl = '<?php echo base_url(); ?>';
    var tbl_name = "wm_enquiry";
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