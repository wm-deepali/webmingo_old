<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Update Seo Tags</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i> Setting</li>
      <li class="breadcrumb-item active">Update Profile</li>
    </ol>
  </section>
  <section class="content">
    <div class="row">
      <!-- /.col -->
      <div class="col-xl-12 col-lg-12">
        <div class="nav-tabs-custom">
          <div class="tab-content">
            <div class="tab-pane active" id="updateprofile" >
              <form class="form-horizontal form-element col-12" method="post" action="<?= base_url();?>wm_admin/update_seo_tags/<?= $all_meta[0]->id;?>">
                <div class="form-group row">
                <div class="col-sm-6">
                    <label for="inputName" class="control-label">Page Name</label>
                    <input type="text" disabled class="form-control" value="<?= $all_meta[0]->page_name;?>">
                  </div> 
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control" value="<?= $all_meta[0]->meta_title;?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Meta Keywords</label>
                    <textarea cols="30" row="6" name="meta_keywords" class="form-control"><?= $all_meta[0]->meta_keywords?></textarea>
                  </div>
                
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Meta Description</label>
                    <textarea cols="30" row="6" name="meta_description" class="form-control"><?= $all_meta[0]->meta_description ?></textarea>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Publisher</label>
                    <input type="text" name="publisher" class="form-control" value="<?= $all_meta[0]->publisher?>">
                  </div>

                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Conanical Link</label>
                    <input type="text" name="canonical_link" class="form-control" value="<?= $all_meta[0]->canonical_link?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Og Locale</label>
                    <input type="text" name="og_locale" class="form-control" value="<?= $all_meta[0]->og_locale?>">
                  </div>
               
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Og Type</label>
                    <input type="text" name="og_type" class="form-control" value="<?= $all_meta[0]->og_type?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Og Title</label>
                    <input type="text" name="og_title" class="form-control" value="<?= $all_meta[0]->og_title?>">
                  </div>
                
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Og Site Name</label>
                    <input type="text" name="og_site_name" class="form-control" value="<?= $all_meta[0]->og_site_name?>">
                  </div> 
                </div>
                <div class="form-group row">
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Og Image URL</label>
                    <input type="text" name="og_img_url" class="form-control" value="<?= $all_meta[0]->og_img_url?>">
                  </div>
                
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Og Url</label>
                    <input type="text" name="og_url" class="form-control" value="<?= $all_meta[0]->og_url?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Og Description</label>
                    <textarea name="og_description" cols="6" class="form-control"><?= $all_meta[0]->og_description?></textarea>
                  </div>
                
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Twitter Card</label>
                    <input type="text" name="twitter_card" class="form-control" value="<?= $all_meta[0]->twitter_card?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Twitter Creator</label>
                    <input type="text" name="twitter_creator" class="form-control" value="<?= $all_meta[0]->twitter_creator?>">
                  </div>
                
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Twitter Site</label>
                    <input type="text" name="twitter_site" class="form-control" value="<?= $all_meta[0]->twitter_site?>">
                  </div>
                 </div>
                <div class="form-group row">
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Twitter Title</label>
                    <input type="text" name="twitter_title" class="form-control" value="<?= $all_meta[0]->twitter_title?>">
                  </div>

                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Twitter Image Url</label>
                    <input type="text" name="twitter_img_url" class="form-control" value="<?= $all_meta[0]->twitter_img_url?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Twitter Description</label>
                    <textarea  name="twitter_description" class="form-control"><?= $all_meta[0]->twitter_description?></textarea>
                  </div>
                
                  <div class="col-sm-6">
                    <label for="inputName" class="control-label">Twitter Domain</label>
                    <textarea  name="twitter_domain" class="form-control"><?= $all_meta[0]->twitter_domain?></textarea>
                  </div>
                </div>
                
                <div class="form-group row">
                  <div class="ml-auto col-sm-6">
                    <button type="submit" class="btn btn-success btn-lg">Update </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <!-- /.tab-content -->
        </div>
        <!-- /.nav-tabs-custom -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </section>
</div>