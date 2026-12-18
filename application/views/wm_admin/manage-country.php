<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Manage Country</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i>  Manage Country</li>
      <li class="breadcrumb-item active"> Country</li>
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
            <th>Symbol</th>
            <th>Country Name</th>
            <th>Status</th>
            <!--<th>Action</th>-->
          </tr>
        </thead>
        <tbody>
          <?php foreach($category as $data) { ?>
          <tr>
            <td><?php print_r(date("d-m-Y",strtotime($data->created_at))); ?></td>
            <td><?php print_r($data->symbol); ?></td>
            <td><?php print_r($data->country_name); ?></td>
            <td>
              <ul class="actions">
                <li>
                  <select name="forma" class="form-control" onchange="change_status('<?php print_r($data->id); ?>',this.value)" >
                    <option value="active" <?php if($data->status=="active"){echo"selected";}?>>Active</option>
                    <option value="block" <?php if($data->status=="block"){echo"selected";}?>>Block</option>
                  </select>
                </li>
                </td>
                <!--<td><ul class="actions">
                <li><a href="#sub-category" data-target="#sub-category<?= $data->id;?>" data-toggle="modal"><i class="fa fa-pencil"></i></a></li>
              </ul>
            </td>-->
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
  function change_status(row_id,val) {
    var baseurl = '<?php echo base_url(); ?>';
    var tbl_name = "wm_country";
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
</script>

