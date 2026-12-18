<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Landing Page Enquiry
    </h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i>  Enquiry Management</li>
      <li class="breadcrumb-item active">Landing Page Enquiry</li>
    </ol>
  </section>

  <div class="box">

    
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
            <th>Service</th>
            <th>Package</th>
            <th>Details</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($get_enquiry as $enquiry) { ?>
          <tr>
            <td><?php print_r($enquiry->created_at); ?></td>
            <td><?php print_r($enquiry->full_name); ?></td>
            <td><?php print_r($enquiry->email); ?></td>
            <td><?php print_r($enquiry->mobile); ?></td>
            <td><?php print_r($enquiry->service_id ); ?></td>
            <td><?php print_r($enquiry->pacakage ?? "" ); ?></td>
            <td><?php print_r($enquiry->detail ); ?></td>
            
            <td>
              <ul class="actions">
                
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
  

  function  dlt_row(row_id) {
    var baseurl = '<?php echo base_url(); ?>';
    var tbl_name = "wm_service_web_enquiries";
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