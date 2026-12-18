<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Career Enquiry
    </h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i>  Enquiry Management</li>
      <li class="breadcrumb-item active">Career Enquiry</li>
    </ol>
  </section>
  <div class="box">
    <div class="box-header">
      <h3 class="box-title">Report Data</h3>
      <h6 class="box-subtitle">Export data to Copy, CSV, Excel, PDF & Print (current page only)</h6>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
     <div class="table-rs">
      <table class="table table-bordered table-hover display nowrap margin-top-10 table-responsive" id='career_table'>
        <thead>
          <tr>
            <th>Date & Time</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile Number</th>
            <th>Total Experience</th>
            <th>Current CTC</th>
            <th>Notice Period</th>
            <th>Apply Post</th>
            <th>Resume / CV</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <!-- filled via AJAX -->
        </tbody>
      </table>
    </div>
  </div>
</div>
<!-- /.box-body -->
</div>

<script type="text/javascript">
  document.addEventListener('DOMContentLoaded', function () {

    var baseurl = '<?php echo base_url(); ?>';

    function formatDate(dateStr) {
      if (!dateStr) return '';
      var d = new Date(dateStr.replace(' ', 'T'));
      if (isNaN(d.getTime())) return dateStr;
      var day = ('0' + d.getDate()).slice(-2);
      var month = ('0' + (d.getMonth() + 1)).slice(-2);
      return day + '-' + month + '-' + d.getFullYear();
    }

    function statusLabel(status) {
      switch (String(status)) {
        case '0': return 'Under Review';
        case '1': return 'Short-Listed';
        case '2': return 'Follow-up';
        case '3': return 'Interview Scheduled';
        case '4': return 'Selected';
        case '5': return 'Not Interested';
        case '6': return 'Rejected by us';
        case '7': return 'Fresher';
        default:  return '';
      }
    }

    $('#career_table').DataTable({
      processing: true,
      serverSide: true,
      searching: true,
      order: [[0, 'desc']],
      ajax: {
        url: baseurl + 'Wm_admin/career_enquiry_datatable',
        type: 'POST'
      },
      dom: 'Bfrtip',
      buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
      columns: [
        {
          data: 'created_at',
          render: function (data) { return formatDate(data); }
        },
        { data: 'name' },
        { data: 'email' },
        { data: 'number' },
        {
          data: 'total_experience',
          render: function (data) { return data ? data : 'NA'; }
        },
        {
          data: 'current_ctc',
          render: function (data) { return data ? data : 'NA'; }
        },
        {
          data: 'notice_period',
          render: function (data) { return data ? data : 'NA'; }
        },
        { data: 'apply_for' },
        {
          data: 'resume',
          orderable: false,
          searchable: false,
          render: function (data) {
            if (!data) return '';
            return '<a href="' + baseurl + 'uploads/Resume/' + data + '" download>Download</a>';
          }
        },
        {
          data: 'status',
          render: function (data) { return statusLabel(data); }
        },
        {
          data: 'id',
          orderable: false,
          searchable: false,
          render: function (data, type, row) {
            var statuses = [
              ['', 'Change Status'],
              ['0', 'Under Review'],
              ['1', 'Short-Listed'],
              ['2', 'Follow-up'],
              ['3', 'Interview Scheduled'],
              ['4', 'Selected'],
              ['5', 'Not Interested'],
              ['6', 'Rejected By Us'],
              ['7', 'Fresher']
            ];
            var options = statuses.map(function (s) {
              return '<option value="' + s[0] + '">' + s[1] + '</option>';
            }).join('');
            var html = '<ul class="actions">';
            html += '<li><select name="forma" class="form-control" onchange="change_status(\'' + row.id + '\',this.value)">' + options + '</select></li>';
            html += '<li><a href="#" onclick="dlt_row(\'' + row.id + '\')"><i class="fa fa-trash" aria-hidden="true"></i></a></li>';
            html += '</ul>';
            return html;
          }
        }
      ]
    });

  });

  // These stay OUTSIDE the DOMContentLoaded wrapper because they're called
  // via inline onchange="" / onclick="" attributes in the rendered HTML,
  // so they need to be global (window-level) functions.
  function change_status(row_id, val) {
    var tbl_name = "wm_careers";
    if (row_id != null) {
      $.ajax({
        url: '<?php echo base_url(); ?>' + "Wm_admin/change_status",
        type: "POST",
        data: { "status": val, "id": row_id, "tbl": tbl_name },
        success: function (result) {
          $('#career_table').DataTable().ajax.reload(null, false);
        }
      });
    }
  }

  function dlt_row(row_id) {
    var tbl_name = "wm_careers";
    if (row_id != null) {
      $.ajax({
        url: '<?php echo base_url(); ?>' + "Wm_admin/dlt_row",
        type: "POST",
        data: { "id": row_id, "tbl": tbl_name },
        success: function (result) {
          $('#career_table').DataTable().ajax.reload(null, false);
        }
      });
    }
  }
</script>