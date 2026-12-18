<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Landing Enquiry</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i>  Manage Landing Enquiry</li>
      <li class="breadcrumb-item active">Landing Enquiry</li>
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
            <th>First Name</th>
            <th>Last Name</th>
            <th>Contact No.</th>
            <th>Email</th>
            <th>Category Name</th>
            <th>Service Name</th>
            <th>Country Name</th>
            <th>Status</th>
            <th>Enquiry Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($enquiry as $data) { ?>
          <tr>
            <td><?php print_r(date("d-m-Y",strtotime($data->created_at))); ?></td>
            <td><?php print_r($data->first_name); ?></td>
            <td><?php print_r($data->last_name); ?></td>
            <td><?php print_r($data->contact); ?></td>
            <td><?php print_r($data->email); ?></td>
            <td><?= categoryName($data->cat_id); ?></td>
            <td><?= serviceName($data->service_id); ?><a href="#" data-target="#service<?= $data->id;?>" data-toggle="modal">...</a></td>
            <td><?php print_r($data->country); ?></td>
            <td><ul class="actions">
              <li>
                  <select name="forma" class="form-control" onchange="change_status('<?php print_r($data->id); ?>',this.value)" >
                    <option value="active" <?php if($data->status=="active"){echo"selected";}?>>Active</option>
                    <option value="block" <?php if($data->status=="block"){echo"selected";}?>>Block</option>
                  </select>
                </li>
            </ul></td>
            <td>
              <ul class="actions">
                <li>
                  <select name="forma" class="form-control" onchange="enquiryStatus('<?php print_r($data->id); ?>',this.value)" >
                    <option value="">Change Status</option>
                    <option value="Under Review" <?php if($data->enquiry_status=="Under Review"){echo"selected";}?>>Under Review</option>
                    <option value="Follow Up" <?php if($data->enquiry_status=="Follow Up"){echo"selected";}?>>Follow Up</option>
                    <option value="Not Interested" <?php if($data->enquiry_status=="Not Interested"){echo"selected";}?>>Not Interested</option>
                    <option value="Cancelled / Closed" <?php if($data->enquiry_status=="Cancelled / Closed"){echo"selected";}?>>Cancelled / Closed</option>
                    <option value="Confirmed" <?php if($data->enquiry_status=="Confirmed"){echo"selected";}?>>Confirmed</option>
                  </select>
                </li>

                </td>
                <td><ul class="actions">
                <!--<li><a href="#sub-category" data-target="#sub-category<?= $data->id;?>" data-toggle="modal"><i class="fa fa-pencil"></i></a></li>-->
                <li>
                    <a href="#" onclick="dlt_row('<?php print_r($data->id); ?>')"><i class="fa fa-trash" aria-hidden="true"></i></a>
                     <a href=<?php print_r("tel:".$data->contact); ?>><i class="fa fa-phone" aria-hidden="true" style="margin:10px"></i></a>
                     <a href=<?php print_r("https://api.whatsapp.com/send?phone=".$data->contact); ?>><i class="fa fa-whatsapp" aria-hidden="true" style="margin:10px"></i></a>
                    </li>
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

            <div class="modal" id="service<?= $data->id;?>">
              <div class="modal-dialog">
                <div class="modal-content"> 
                  
                  <!-- Modal Header -->
                  <div class="modal-header">
                    <h4 class="modal-title">Detail</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                  </div>
                  <!-- Modal body -->
                    <div class="modal-body">
                      <div class="form-group row">
                        <div class="col-sm-12">
                          <p><?= $data->details?></p>
                        </div>
                      </div>
                    </div>
                </div>
              </div>
            </div>

        <?php } ?>
      </tbody>
      <tfoot>
          <th>Date & Time</th>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Contact No.</th>
          <th>Email</th>
          <th>Service Name</th>
          <th>Country Name</th>
          <th>Status</th>
          <th>Enquiry Status</th>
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
    var tbl_name = "landing_enquiry";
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

