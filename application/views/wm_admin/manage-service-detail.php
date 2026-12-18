<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Service Detail</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i>  Manage Service Detail</li>
      <li class="breadcrumb-item active">Service Detail</li>
    </ol>
  </section>
  <div class="box">
    <div class="box-header">
      <h3 class="box-title">Report Data</h3>
      <!--<a class="btn btn-primary btn-save pull-right" href="<?= base_url();?>/wm_admin/add_service_category"><i class="fas fa-plus"></i> Add Category</a>-->
      <button class="btn btn-primary btn-save pull-right" data-target="#add-sub-category" data-toggle="modal"> Add Service Detail</button>
      <h6 class="box-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
     <div class="table-rs">
      <table class="table table-bordered table-hover display nowrap margin-top-10 table-responsive" id='example1'>
        <thead>
          <tr>
            <th>Date & Time</th>
            <th>Country</th>
            <th>Service Category</th>
            <th>Service Name</th>
            <th>Price</th>
            <th>Discount</th>
            <th>Final</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($service as $data) { ?>
          <tr>
            <td><?php print_r(date("d-m-Y",strtotime($data->created_at))); ?></td>
            <td><?php print_r($data->country_id); ?></td>
            <td><?php print_r(categoryName($data->cat_id)); ?></td>
            <td><?php print_r($data->service_name); ?></td>
            <td><?php print_r($data->mrp); ?></td>
            <td><?php print_r($data->discount); ?></td>
            <td><?php print_r($data->offered_price); ?></td>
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
          
            <div class="modal" id="sub-category<?php print_r($data->id);?>">
              <div class="modal-dialog">
                <div class="modal-content"> 
                  
                  <!-- Modal Header -->
                  <div class="modal-header">
                    <h4 class="modal-title">Service Detail</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                  </div>
                  
                  <!-- Modal body -->
                  <div class="modal-body">
                   <form method="POST" action="<?= base_url(); ?>wm_admin/update_service_details/<?php print_r($data->id);?>">
            		  <div class="form-group row">
            			<div class="col-sm-6">
                            <label class="label-control">Country</label>
                            <select class="form-control" name="country_id">
                                <option value="" selected="">Select Country Name</option>
                                <?php foreach($country as $value):?>
                                    <option value="<?php print_r($value->country_name);?>" <?php if($value->country_name==$data->country_id){echo "selected";}?>><?php print_r($value->country_name);?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                      
            			<div class="col-sm-6">
                            <label class="label-control">Service Category</label>
                            <select class="form-control" name="cat_id">
                                <option value="" selected="">Select Category Name</option>
                                <?php foreach($category as $value):?>
                                    <option value="<?php print_r($value->id);?>" <?php if($value->id==$data->cat_id){echo "selected";}?>><?php print_r($value->category_name);?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                      </div>
                      
                      <div class="form-group row">
            			<div class="col-sm-6">
                            <label class="label-control">Service Name</label>
                            <input type="text" name="service_name" class="form-control" id="inputName" value="<?php print_r($data->service_name);?>">
                        </div>
                      
            			<div class="col-sm-6">
                            <label class="label-control">MRP</label>
                            <input type="text" name="mrp" class="form-control" id="inputName" value="<?php print_r($data->mrp);?>">
                        </div>
                      </div>
                      
                      <div class="form-group row">
            			<div class="col-sm-6">
                            <label class="label-control">Discount(%)</label>
                            <input type="text" name="discount" class="form-control" id="inputName" value="<?php print_r($data->discount);?>">
                        </div>
                      
            			<div class="col-sm-6">
                            <label class="label-control">Final Price</label>
                            <input type="text" name="offered_price" class="form-control" id="inputName" value="<?php print_r($data->offered_price);?>">
                        </div>
                      </div>
                      <div class="form-group row">
                          <div class="col-sm-12">
                              <label class="label-control">Short Description</label>
                              <textarea name="short_description" class="form-control"><?php print_r($data->short_description);?></textarea>
                          </div>
                      </div>
                      <div class="form-group row">
                        <div class="col-sm-12">
                              <label class="label-control">Details Description</label>
                              <textarea name="details_description" class="form-control"><?php print_r($data->details_description);?></textarea>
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
        <?php } ?>
      </tbody>
      <tfoot>
            <th>Date & Time</th>
            <th>Country</th>
            <th>Service Category</th>
            <th>Service Name</th>
            <th>Price</th>
            <th>Discount</th>
            <th>Final</th>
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
        <h4 class="modal-title">Service Detail</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      
      <!-- Modal body -->
      <div class="modal-body">
       <form method="POST" action="<?= base_url(); ?>wm_admin/add_service_details">
		  <div class="form-group row">
			<div class="col-sm-6">
                <label class="label-control">Country</label>
                <select class="form-control" name="country_id">
                    <option value="" selected="">Select Country Name</option>
                    <?php foreach($country as $data):?>
                        <option value="<?= $data->country_name;?>"><?= $data->country_name;?></option>
                    <?php endforeach; ?>
                </select>
            </div>
          
			<div class="col-sm-6">
                <label class="label-control">Service Category</label>
                <select class="form-control" name="cat_id">
                    <?php foreach($category as $data):?>
                        <option value="<?= $data->id;?>"><?= $data->category_name;?></option>
                    <?php endforeach; ?>
                </select>
            </div>
          </div>
          
          <div class="form-group row">
			<div class="col-sm-6">
                <label class="label-control">Service Name</label>
                <input type="text" name="service_name" class="form-control" id="inputName" placeholder="Enter Service Name">
            </div>
          
			<div class="col-sm-6">
                <label class="label-control">MRP</label>
                <input type="text" name="mrp" class="form-control" id="inputName" placeholder="Enter MRP">
            </div>
          </div>
          
          <div class="form-group row">
			<div class="col-sm-6">
                <label class="label-control">Discount(%)</label>
                <input type="text" name="discount" class="form-control" id="inputName" placeholder="Enter Discount">
            </div>
          
			<div class="col-sm-6">
                <label class="label-control">Final Price</label>
                <input type="text" name="offered_price" class="form-control" id="inputName" placeholder="Enter Final Price">
            </div>
          </div>
          
          <div class="form-group row">
            <div class="col-sm-12">
                <label class="label-control">Short Description</label>
                <textarea name="short_description" class="form-control" placeholder="Enter Short Description"></textarea>
            </div>
         </div>
        
        <div class="form-group row">
          <div class="col-sm-12">
                <label class="label-control">Details Description</label>
                <textarea name="details_description" class="form-control" placeholder="Enter Details Description"></textarea>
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
    var tbl_name = "wm_manage_services";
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
    var tbl_name = "wm_manage_services";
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

