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
            </div><?php } 
          $attributes=array('class' => 'form form-horizontal');
          echo form_open_multipart('',$attributes);
        ?>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
     <div class="table-rs">
      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
        <thead>
          <tr>
            <th>Date &amp; Time</th>
            <th>Menu Name</th>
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
             <td id="edit_page_<?php echo $i; ?>"><?php print_r($meta->page); ?></td>
             <td id="edit_title_<?php echo $i; ?>"><?php print_r($meta->title); ?></td>
             <td id="view_<?php echo $i; ?>"><a href="#meta_view" data-target="#meta_view" onclick="show_meta('<?php print_r($meta->discription); ?>','<?php print_r($meta->keywords); ?>')" data-toggle="modal">View</a></td>
             
             <td id="edit_twitter_card_<?php echo $i; ?>"><?php print_r($meta->twitter_card); ?></td>
             
             <td id="edit_og_tag_<?php echo $i; ?>"><?php print_r($meta->og_tag); ?></td>
             
             <td id="edit_canonical_url_<?php echo $i; ?>"><?php print_r($meta->canonical_url); ?></td>
             
              <td>
                <input type="hidden" value="<?php print_r($meta->heading); ?>" id="edit_head_<?php echo $i; ?>">
                <input type="hidden" value="<?php print_r($meta->paragraph); ?>" id="edit_para_<?php echo $i; ?>">
                <input type="hidden" value="<?php print_r($meta->discription); ?>" id="edit_disc_<?php echo $i; ?>">
                <input type="hidden" value="<?php print_r($meta->keywords); ?>" id="edit_keyword_<?php echo $i; ?>">
                
                <input type="hidden" value="<?php print_r($meta->twitter_card); ?>" id="edit_twitter_card_<?php echo $i; ?>">
                
                <input type="hidden" value="<?php print_r($meta->og_tag); ?>" id="edit_og_tag_<?php echo $i; ?>">
                
                <input type="hidden" value="<?php print_r($meta->canonical_url); ?>" id="edit_canonical_url_<?php echo $i; ?>">
                
                <input type="hidden" value="<?php print_r($meta->id); ?>" id="edit_id_<?php echo $i; ?>">
                <ul class="actions">
                     <li><a href="#edit_meta_<?php  ?>" onclick="edit_row('<?php echo $i; ?>')" data-target="#edit_meta" data-toggle="modal"><i class="fa fa-pencil" aria-hidden="true"></i></a></li>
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
                <td class="description_data">
                  
                </td>
              </tr>
              <tr>
                <th>Keyword</th>
                <td class="keyword_data">

                </td>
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

<?php 
    $attributes=array('class' => 'form form-horizontal');
    echo form_open_multipart('',$attributes); 
?>
<div id="edit_meta" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <input type="hidden" name="row_id" id="row_id_test">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Edit Meta</h4>
      </div>
      <div class="modal-body">
          <div class="form-group row">
            <div class="col-sm-12">
              <label class="control-label">Heading</label>
              <input type="text" class="form-control" name="page_heading" id="page_heading" placeholder="Enter Heading">
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-12">
              <label class="control-label">Paragraph</label>
              <input type="text" class="form-control" name="page_paragraph" id="page_paragraph" placeholder="Enter Paragraph">
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-12">
              <label class="control-label">Meta Title</label>
              <div id="rem"></div>
              <input type="text" class="form-control" name="meta_title" onkeyup="check_char(this.value)" id="meta_title" placeholder="Enter Meta Title">
            </div>
          </div>
          <div class="form-group row">
          <div class="col-sm-12">
            <label class="control-label">Meta Description</label>
            <div id="rem_desc"></div>
        <textarea class="form-control" rows="4" cols="8" onkeyup="check_description(this.value)" name="description" id="meta_description" placeholder="Description here"></textarea>
          </div>
          </div>
          <div class="form-group row">
          <div class="col-sm-12">
            <label class="control-label">Meta Keywords</label>
        <textarea class="form-control" name="keywords" id="meta_keyword" rows="4" cols="8" placeholder="Description here"></textarea>
          </div>
          </div>
          
          <div class="form-group row">
            <div class="col-sm-12">
              <label class="control-label">Twitter card</label>
              <input type="text" class="form-control" name="twitter_card" id="twitter_card" placeholder="Enter twitter card">
            </div>
          </div>
          
          <div class="form-group row">
            <div class="col-sm-12">
              <label class="control-label">OG Tag</label>
              <input type="text" class="form-control" name="og_tag" id="og_tag" placeholder="Enter OG Tag">
            </div>
          </div>
          
          <div class="form-group row">
            <div class="col-sm-12">
              <label class="control-label">Canonical URL</label>
              <input type="text" class="form-control" name="canonical_url" id="canonical_url" placeholder="Enter canonical url">
            </div>
          </div>
          
          
      </div>
      <div class="modal-footer text-right">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<?php echo form_close(); ?>
<script type="text/javascript">
  function check_char(val)
  {
    var lengthAllowed = 65;
    var charsSoFar = val.length,
    remaining = lengthAllowed - charsSoFar;
    if(remaining>=0)
    {
      $('#rem').text('Characters limit='+remaining);
      $('#rem').css("color", "Green");
    }
    else
    {
      $('#rem').text('Characters limit ='+remaining);
      $('#rem').css("color", "Red");
    }
  }
  function check_description(val)
  {
    var lengthAllowed = 120;
    var charsSoFar = val.length,
    remaining = lengthAllowed - charsSoFar;
    if(remaining>=0)
    {
      $('#rem_desc').text('Characters limit='+remaining);
      $('#rem_desc').css("color", "Green");
    }
    else
    {
      $('#rem_desc').text('Characters limit='+remaining);
      $('#rem_desc').css("color", "Red");
    }
  }
</script>
<!-- <div id="add_meta" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Add Meta</h4>
      </div>
      <div class="modal-body">
          <div class="form-group row">
          <div class="col-sm-12">
            <label class="control-label">Select Page</label>
            <select class="form-control"> 
              <option>Select Page</option> 
              <option>About Us</option>
            </select>
          </div>
      </div>
          <div class="form-group row">
          <div class="col-sm-12">
            <label class="control-label">Meta Title</label>
            <input type="text" class="form-control" placeholder="Enter Meta Title">
          </div>
      </div>
          <div class="form-group row">
          <div class="col-sm-12">
            <label class="control-label">Meta Description</label>
        <textarea class="form-control" rows="4" cols="8" placeholder="Description here"></textarea>
          </div>
          </div>
          <div class="form-group row">
          <div class="col-sm-12">
            <label class="control-label">Meta Keywords</label>
        <textarea class="form-control" rows="4" cols="8" placeholder="Description here"></textarea>
          </div>
          </div>
      </div>
      <div class="modal-footer text-right">
        <button type="submit" class="btn btn-primary">Add New</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div> -->
<script type="text/javascript">

  function show_meta(discription,keywords) 
  { 
    $('.description_data').html(discription);
    $('.keyword_data').html(keywords);
  }
  function edit_row(row_id) 
  {
    // alert(row_id);
    var id = $('#edit_id_'+row_id).val();
    var title = $('#edit_title_'+row_id).html();
    var keywords_data = $('#edit_keyword_'+row_id).val();
    var discription_data = $('#edit_disc_'+row_id).val();
    var heading = $('#edit_head_'+row_id).val();
    var pragraph = $('#edit_para_'+row_id).val();
    
    var twitter_card = $('#edit_twitter_card_'+row_id).html();
    var og_tag = $('#edit_og_tag_'+row_id).html();
    var canonical_url = $('#edit_canonical_url_'+row_id).html();

    $('#meta_keyword').val(keywords_data);
    $('#meta_description').val(discription_data);
    $('#meta_title').val(title);
    $('#row_id_test').val(id);
    $('#page_heading').val(heading);
    $('#page_paragraph').val(pragraph);
    
    $('#twitter_card').val(twitter_card);
    $('#og_tag').val(og_tag);
    $('#canonical_url').val(canonical_url);
    
    $('#rem').html('');
    $('#rem_desc').html('');
    check_char(title);
    check_description(discription_data);
  }

</script>