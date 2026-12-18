<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Service Category</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i>  Manage Service Category</li>
      <li class="breadcrumb-item active">Service Category</li>
    </ol>
  </section>
  <div class="box">
    <div class="box-header">
      <h3 class="box-title">Report Data</h3>
      <!--<a class="btn btn-primary btn-save pull-right" href="<?= base_url();?>/wm_admin/add_service_category"><i class="fas fa-plus"></i> Add Category</a>-->
      <button class="btn btn-primary btn-save pull-right" data-target="#add-sub-category" data-toggle="modal"> Add Category</button>
      <h6 class="box-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
     <div class="table-rs">
      <table class="table table-bordered table-hover display nowrap margin-top-10 table-responsive" id='example1'>
        <thead>
          <tr>
            <th>Date & Time</th>
            <th>Service Category</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($category as $data) { ?>
          <tr>
            <td><?php print_r(date("d-m-Y",strtotime($data->created_at))); ?></td>
            <td><?php print_r($data->category_name); ?></td>
            <td>
              <ul class="actions">
                <li>
                  <select name="forma" class="form-control" onchange="change_status('<?php print_r($data->id); ?>',this.value)" >
                    <option value="active" <?php if($data->status=="active"){echo"selected";}?>>Active</option>
                    <option value="block" <?php if($data->status=="block"){echo"selected";}?>>Block</option>
                  </select>
                </li>
                </td>
                <td><ul class="actions">
                <li><a href="#sub-category" data-target="#sub-category<?= $data->id;?>" data-toggle="modal"><i class="fa fa-pencil"></i></a></li>
                <li><a href="#" onclick="dlt_row('<?php print_r($data->id); ?>')"><i class="fa fa-trash" aria-hidden="true"></i></a></li>
              </ul>
            </td>
          </tr>
          
            <div class="modal" id="sub-category<?= $data->id?>">
              <div class="modal-dialog">
                <div class="modal-content"> 
                  
                  <!-- Modal Header -->
                  <div class="modal-header">
                    <h4 class="modal-title">Service Category</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                  </div>
                  
                  <!-- Modal body -->
                  <div class="modal-body">
                   <form method="POST" action="<?= base_url(); ?>wm_admin/update_service_category/<?php print_r($data->id);?>">
            		  <div class="form-group row">
            			<div class="col-sm-12">
                      <label class="label-control">Service Category</label>
                      <input type="text" name="service_name" value="<?php print_r($data->category_name);?>" class="form-control">
                        </div>
                      </div>
                      <div class="form-action row">
                        <div class="col-sm-12 text-center">
                          <button class="btn btn-primary btn-save" type="submit">Update</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
        <?php } ?>
      </tbody>
      <tfoot>
        <th>Date & Time</th>
        <th>Service Category</th>
        <th>Status</th>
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
    var tbl_name = "wm_service_category";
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
    var tbl_name = "wm_service_category";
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

