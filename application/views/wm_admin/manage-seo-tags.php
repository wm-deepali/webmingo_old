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
      <li class="breadcrumb-item active">Manage Meta</li>
    </ol>
  </section>

  <div class="box">
    <div class="box-header">
      <h3 class="box-title">Report Data</h3>
      <h6 class="box-subtitle">Export data to Copy, CSV, Excel, PDF & Print</h6>
      <!-- <button class="pull-right btn btn-primary" data-target="#add_meta" data-toggle="modal">Add Meta Page</button> -->
      <?php 
        if($this->session->flashdata('error')!='')
        {
          ?>
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo $this->session->flashdata('error'); ?>
            </div><?php
        } 
        if($this->session->flashdata('success')!='')
        { ?>
            <div class="alert alert-success">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo $this->session->flashdata('success'); ?>
            </div><?php } ?>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
     <div class="table-rs">
      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
        <thead>
          <tr>
            <th>Date &amp; Time</th>
            <th>Page Name</th>
            <th>Title</th>
            <th>Description &amp; Keyword</th>
            <th>Twitter Card</th>
            <th>OG Tag</th>
            <th>Canonical URL</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $i=1; foreach($all_meta as $meta) { ?>
          <tr>
             <td id="edit_date_<?php echo $i; ?>"><?php print_r(date("d-m-Y h:i A",strtotime($meta->updated_at))); ?></td>
             <td id="edit_page_<?php echo $i; ?>"><?php print_r($meta->page_name); ?></td>
             <td id="edit_title_<?php echo $i; ?>"><?php print_r($meta->meta_title); ?></td>
             <td id="view_<?php echo $i; ?>"><a href="<?= base_url();?>wm_admin/edit_seo_tags/<?= $meta->id; ?>">View</a></td>
             
             <td id="edit_twitter_card_<?php echo $i; ?>"><?php print_r($meta->twitter_card); ?></td>
             
             <td id="edit_og_tag_<?php echo $i; ?>"><?php print_r($meta->og_tag); ?></td>
             
             <td id="edit_canonical_url_<?php echo $i; ?>"><?php print_r($meta->canonical_url); ?></td>
             
              <td>
                <ul class="actions">
                     <li><a href="<?= base_url();?>wm_admin/edit_seo_tags/<?= $meta->id; ?>"><i class="fa fa-pencil" aria-hidden="true"></i></a></li>
                     <li><a href="#"><i class="fa fa-trash" aria-hidden="true"></i></a></li>
                  </ul>
              </td>
          </tr>
        <?php $i++; } ?>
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
