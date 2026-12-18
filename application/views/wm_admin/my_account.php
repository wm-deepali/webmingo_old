<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      My Account
    </h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i> Setting</li>
      <li class="breadcrumb-item active">Update Profile</li>
    </ol>
  </section>
  <section class="content">
    <div class="row">
      <div class="col-xl-4 col-lg-5">
        <!-- Profile Image -->
        <div class="box box-primary">
          <div class="box-body box-profile">
            <img class="profile-user-img rounded-circle img-fluid mx-auto d-block" src="" alt="profile picture">
            <h3 class="profile-username text-center">Webmingo</h3>
            <p class="text-muted text-center">Admin</p>
            <div class="row">
              <div class="col-12">
                <div class="profile-user-info">
                  <p>Name</p>
                  <h6 class="margin-bottom">Webmingo</h6>
                  <p>Login ID</p>
                  <h6 class="margin-bottom">webmingo@gmail.com</h6> 
                  <p>Mobile Number</p>
                  <h6 class="margin-bottom">900000000</h6> 
                  <p>Address</p>
                  <h6 class="margin-bottom">Lucknow India</h6>
                </div>
              </div>
            </div>
          </div>
          <!-- /.box-body -->
        </div>
        <!-- /.box -->
      </div>
      <!-- /.col -->
      <div class="col-xl-8 col-lg-7">
        <div class="nav-tabs-custom">
          <ul class="nav nav-tabs">
            <li><a href="#updateprofile" class="active" data-toggle="tab">Profile</a></li>
            <li><a href="#accountsec" data-toggle="tab">Account Secuirty</a></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane active" id="updateprofile" >
              <form class="form-horizontal form-element col-12" method="post" action="" enctype="multipart/form-data">
                <div class="form-group">
                  <label for="exampleInputFile">Update Profile</label>
                  <input type="file" name="image" id="exampleInputFile">
                  <p class="help-block text-red">Please Upload 100x100 Size. </p>
                </div>
                <div class="form-group row">
                  <label for="inputName" class="col-sm-2 control-label">Name</label>
                  <div class="col-sm-10">
                    <input type="text" name="name" value="" class="form-control" id="inputName" placeholder="Enter Name" required data-validation-required-message="This field is required">
                  </div>
                </div>
                <div class="form-group row">
                  <label for="inputEmail" class="col-sm-2 control-label">Email</label>
                  <div class="col-sm-10">
                    <input type="email" name="email_public" value="" class="form-control" id="inputEmail" placeholder="Enter Email" required data-validation-required-message="This field is required">
                  </div>
                </div>
                <div class="form-group row">
                  <label for="inputEmail" class="col-sm-2 control-label">Mobile Number</label>
                  <div class="col-sm-10">
                    <input type="text" name="contact" value="" class="form-control" id="inputEmail" placeholder="Enter Mobile Number" required data-validation-required-message="This field is required">
                  </div>
                </div>
                <div class="form-group row">
                  <label for="inputName" class="col-sm-2 control-label">Login ID</label>
                  <div class="col-sm-10">
                    <input type="text" name="email" value="" class="form-control" id="inputName" placeholder="Enter Login ID" required data-validation-required-message="This field is required">
                  </div>
                </div>
                <div class="form-group row">
                  <label for="inputEmail" class="col-sm-2 control-label">Address</label>
                  <div class="col-sm-10">
                    <textarea cols="30" row="6" name="address" class="form-control" required data-validation-required-message="This field is required"></textarea>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="ml-auto col-sm-10">
                    <div class="checkbox">
                      <input type="checkbox" id="basic_checkbox_1" checked="">
                      <label for="basic_checkbox_1"> I agree to the</label>
                      &nbsp;&nbsp;&nbsp;&nbsp;<a href="#">Terms and Conditions</a>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="ml-auto col-sm-10">
                    <button type="submit" class="btn btn-success btn-lg">Update Profile</button>
                  </div>
                </div>
              </form>
            </div>
            <!-- /.tab-pane -->
            <div class="tab-pane" id="accountsec" >
              <form class="form-horizontal form-element col-12" method="post" action="">
                <div class="form-group row">
                  <label for="inputpass" class="col-sm-2 control-label">Current Password</label>
                  <div class="col-sm-10">
                    <input type="password" name="current_password" class="form-control" id="inputpass" placeholder="Enter Current Password" required data-validation-required-message="This field is required">
                  </div>
                </div>
                <div class="form-group row">
                  <label for="inputpass" class="col-sm-2 control-label">New Password</label>
                  <div class="col-sm-10">
                    <input type="password" name="new_password" class="form-control" id="inputpass" placeholder="Enter New Password" required data-validation-required-message="This field is required">
                  </div>
                </div>
                <div class="form-group row">
                  <label for="inputpass" class="col-sm-2 control-label">Confirm Password</label>
                  <div class="col-sm-10">
                    <input type="password" name="confirm_password" class="form-control" id="inputpass" placeholder="Enter Confirm Password" required data-validation-required-message="This field is required">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="ml-auto col-sm-10">
                    <button type="submit" class="btn btn-success btn-lg">Update Security</button>
                  </div>
                </div>
              </form>
            </div>
            <!-- /.tab-pane -->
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