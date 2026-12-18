<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Manage Subscribers</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i>  Manage Subscribers</li>
      <li class="breadcrumb-item active"> Subscribers</li>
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
            <th>Email</th>
            <th>Status</th>
            <!--<th>Action</th>-->
          </tr>
        </thead>
        <tbody>
          <?php foreach($subscribers as $data) { ?>
          <tr>
            <td><?php print_r(date("d-m-Y",strtotime($data->created_at))); ?></td>
            <td><?php print_r($data->email); ?></td>
            <td>
                <ul class="actions">

                <li><a href="#" onclick="dlt_row('<?php print_r($data->id); ?>')"><i class="fa fa-trash" aria-hidden="true"></i></a></li>
              </ul>
    
            </td>
          </tr>
        <?php } ?>
      </tbody>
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
    var tbl_name = "subscribers";
      if(row_id!=null)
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

