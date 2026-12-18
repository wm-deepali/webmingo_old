<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Contact Enquiry
    </h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i>  Enquiry Management</li>
      <li class="breadcrumb-item active">Contact Enquiry</li>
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
            <th>Subject</th>
            <th>Message</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($get_enquiry as $enquiry) { ?>
          <tr>
            <td><?php print_r($enquiry->added_on); ?></td>
            <td><?php print_r($enquiry->name); ?></td>
            <td><?php print_r($enquiry->email); ?></td>
            <td><?php print_r($enquiry->mobile); ?></td>
            <td><?php print_r($enquiry->enquiry_for ); ?></td>
            <td><?php print_r($enquiry->msg ); ?></td>
            <td><?php if($enquiry->status=="0") { echo "Under Review"; } 
              else if($enquiry->status=="1") { echo "Follow Up"; } 
              else if($enquiry->status=="2") { echo "Not Interested"; } 
              else if($enquiry->status=="3") { echo "Closed/Cancelled"; } 
              else if($enquiry->status=="4") { echo "Confirmed"; } ?>
            </td>
            <td>
              <ul class="actions">
                <li>
                  <select name="forma" class="form-control" onchange="managquery_status('<?php print_r($enquiry->id); ?>',this.value)">
       					    <option value="">Change Status</option>
       					    <option value="0">Under Review</option>
       					    <option value="1">Follow Up</option>
       					    <option value="2">Not Interested</option>
       					    <option value="3">Cancelled / Closed</option>
       					    <option value="4">Confirmed</option>
  				        </select>
                </li>
                <li><a href="#" onclick="dlt_row('<?php print_r($enquiry->id); ?>')"><i class="fa fa-trash" aria-hidden="true"></i></a></li>
              </ul>
            </td>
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