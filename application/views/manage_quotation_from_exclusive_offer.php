<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
        Get a Quote Exclusive Enquiry
        </h1>
	
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a>
			</li>
			<li class="breadcrumb-item"><i class="fa fa-cog"></i> Enquiry Management</li>
			<li class="breadcrumb-item active">Get a Quote Enquiry</li>
		</ol>
	</section>

	<div class="box">
		<div class="box-header">
			<h3 class="box-title">Report Data</h3>
			<h6 class="box-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>
		</div>
		<?php 
        if($this->session->flashdata('status')!='')
        {
          ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo $this->session->flashdata('status'); ?>
            </div><?php
        } 
        
        if($this->session->flashdata('delete')!='')
        { ?>
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo $this->session->flashdata('delete'); ?>
            </div><?php } 
        ?>
		<!-- /.box-header -->
		<div class="box-body">
			<div class="table-rs">
				<table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
					<thead>
						<tr>
							<th>Date & Time</th>
							<th>Name</th>
							<th>Email</th>
							<th>Mob No.</th>
							<th>Website Type</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($get_quotation_special_offer as $quotation) { ?>
						<tr>
							<td><?php print_r(date("d-m-Y h:i A",strtotime($quotation->added_on))); ?></td>
							<td><?php print_r($quotation->customer_name); ?></td>
							<td><?php print_r($quotation->customer_email); ?></td>
							<td><?php print_r($quotation->customer_mobile); ?></td>
							<td><?php print_r($quotation->type); ?></td>
							<td>
								<?php if($quotation->status=="0") { echo "Under Review"; } 
				              else if($quotation->status=="1") { echo "Follow Up"; } 
				              else if($quotation->status=="2") { echo "Not Interested"; } 
				              else if($quotation->status=="3") { echo "Closed/Cancelled"; } 
				              else if($quotation->status=="4") { echo "Confirmed"; } ?>
							</td>
							<td>
								<ul class="actions">
									<li>
										<select name="forma" class="form-control" onchange="change_status('<?php print_r($quotation->id); ?>',this.value)">
											<option value="">Change Status</option>
						                    <option value="0">Under Review</option>
						                    <option value="1">Follow Up</option>
						                    <option value="2">Not Interested</option>
						                    <option value="3">Cancelled / Closed</option>
						                    <option value="4">Confirmed</option>
										</select>
									</li>
									<li><a href="#" data-target="#view_quotation<?=$row->id?>" data-toggle="modal"><i class="fa fa-eye" aria-hidden="true"></i></a></li>
									<li><a href="#" onclick="dlt_row('<?php print_r($quotation->id); ?>')"><i class="fa fa-trash" aria-hidden="true"></i></a></li>
								</ul>
							</td>
						</tr>
<div class="modal" id="view_quotation<?=$row->id?>">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<!-- Modal Header -->
<div class="modal-header">
<h4 class="modal-title">Your Quotation</h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>
<!-- Modal body -->
<div class="modal-body">
<div class="form-group row">
<div class="col-sm-6">
<label>Customer Name</label>
<input type="text" class="form-control" value="<?=$quotation->customer_name?>" readonly>
</div>
<div class="col-sm-6">
<label>Customer Email</label>
<input type="text" class="form-control" value="<?=$quotation->customer_email?>" readonly>
</div>
</div>
<div class="form-group row">
<div class="col-sm-6">
<label>Customer Mobile</label>
<input type="text" class="form-control" value="<?=$quotation->customer_mobile?>" readonly>
</div>
<div class="col-sm-6">
<label>Website Type</label>
<input type="text" class="form-control" value="<?=$quotation->type?>" readonly>
</div>
</div>
<div class="form-group row">
<div class="col-sm-6">
<label>Business Name</label>
<input type="text" class="form-control" name="business_name" value="<?=$quotation->business_name?>" readonly>
</div>
<div class="col-sm-6">
<label>Business Category</label>
<input type="text" class="form-control" name="business_name" value="<?=$quotation->business_category?>" readonly>
</div>
</div>
<div class="form-group row">
<div class="col-sm-6">
<label>Business Sub-Category</label>
<input type="text" class="form-control" name="business_name" value="<?=$quotation->business_sub_category?>" readonly>
</div>
<div class="col-sm-6">
<label>Business Type</label>
<input type="text" class="form-control" name="business_name" value="<?=$quotation->business_type?>" readonly>
</div>
</div>
<div class="form-group row">
<div class="col-sm-6">
<label>Do you have domain name?</label><br>
<input type="text" class="form-control" name="business_name" value="<?=$quotation->domain_yes?>" readonly>
</div>
<div class="col-sm-6 yes_domain">
<label>Domain Name</label>
<input type="text" class="form-control" name="business_name" value="<?=$quotation->domain_name?>" readonly>
</div>
</div>
<div class="form-group row">
<div class="col-sm-6">
<label>Do you have Web hosting?</label><br>
<input type="text" class="form-control" name="business_name" value="<?=$quotation->webhosting?>" readonly>
</div>
<div class="col-sm-6">
<label>Project Delivered in</label>
<input type="text" class="form-control" name="business_name" value="<?=$quotation->business_timeline?>" readonly>
</div>
</div>
<div class="form-group row">
<div class="col-sm-6">
<label>Frontend Skills</label><br>
<input type="text" class="form-control" name="business_name" value="<?=$quotation->front_end_skill?>" readonly>
</div>
<div class="col-sm-6">
<label>Backend Skills</label><br>
<input type="text" class="form-control" name="business_name" value="<?=$quotation->Backend_skill?>" readonly>
</div>
</div>
<div class="form-group row">
<div class="col-sm-12">
<label>Tell us your requirements?</label>
<textarea class="form-control" col="8" rows="4" readonly style="height:auto"><?=$quotation->business_requirements ?>
</textarea>
</div>
</div>
</div>
<!-- Modal footer -->
<div class="modal-footer">
<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
</div>
</form>
</div>
</div>
</div>						
						
						<?php } ?>
					</tbody>
					<tfoot>
					</tfoot>
				</table>
			</div>
		</div>
		<!-- /.box-body -->
	</div>
</div> </div> </div>
<script type="text/javascript">
  function  change_status(row_id,val) {
    var baseurl = '<?php echo base_url(); ?>';
    var tbl_name = "quotation_from_exclusive_offer";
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
    var tbl_name = "quotation_from_exclusive_offer";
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
