<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      SEO Management
    </h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i> SEO Management</li>
      <li class="breadcrumb-item active">Manage Footer Pages</li>
    </ol>
  </section>

  <div class="box">
    <div class="box-header">
      <h3 class="box-title">Report Data</h3>
      <h6 class="box-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>
      <a class="pull-right btn btn-primary" href="<?php echo base_url(); ?>wm_admin/add_footer_page">Add New Page</a>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
     <div class="table-rs">
      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
        <thead>
          <tr>
            <th>Date &amp; Time</th>
            <th>Menu Name</th>
            <th>Meta Title</th>
            <th>Description &amp; Keyword</th>
            <th>Image</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
           <td>10-10-2018 12:00PM</td>
           <td>Website Company In Lucknow</td>
           <td>Webmingo - Website Company In Lucknow</td>
           <td><a href="#meta_view" data-target="#meta_view" data-toggle="modal">View</a></td>
           <td><img src="<?php echo base_url(); ?>front/img/web.png" class="img-responsive img-sm"></td>
            <td>
            	<ul class="actions">
                   <li><a href="<?php echo base_url(); ?>wm_admin/edit_footer_page"><i class="fa fa-pencil" aria-hidden="true"></i></a></li>
                   <li><a href="#"><i class="fa fa-trash" aria-hidden="true"></i></a></li>
                </ul>
            </td>
        </tr>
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

<!-- Modal -->
<div id="meta_view" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Meta Description &amp; Keywords</h4>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
        	<table class="table table-bordered">
        		<thead>
        			<tr>
        				<th>Description</th>
        				<td>Website Designing Company located in Lucknow, We proivide solution to your website & digital marekting services including Website Designing, Dynamic Website, Responsive Website Designing, Graphic Designing, E-Commerce Website Development Company, E-Commerce Designing, Website Agency, School Management ERP Software Developer, GYM & Salon Management ERP Software, Finance ERP Software, Best Website Company in Lucknow, Digital Marketing Company in Lucknow, Social Media Promotion Company in Lucknow, Social Media Optimization, SEO Company in Lucknow, Best SEO Provider in Lucknow, SEO Expert in Lucknow</td>
        			</tr>
        			<tr>
        				<th>Keyword</th>
        				<td>Website Designing Company in Luknow, Best Website Company in Lucknow, Dynamic Website Designing in Indiranagar, Lucknow, E-Commerce Designing Company, E-Commerce Development, Digital Marketing Company in Lucknow,SEO Company in Lucknow, Top Website Companies in India, Website Company in Indiranagar, School Management Software ERP, GYM Management ERP Software, Finance ERP Software, Recharge Portal Development, Travel Portal Development, Yoga Website Designing Company, Institute Website Designing Company, Internation Website Designing Companies in Lucknow</td>
        			</tr>
        		</thead>
        	</table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>