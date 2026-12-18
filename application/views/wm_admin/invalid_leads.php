<div class="content-wrapper">
    <style>
        #invalid_leads_table .row-checkbox,
#invalid_leads_table #select_all_rows {
 position: static !important;
  opacity: 1 !important;
  visibility: visible !important;
  display: inline-block !important;
  width: 16px !important;
  height: 16px !important;
  margin: 0 !important;
}
    </style>
  <section class="content-header">
    <h1>Invalid Leads</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i>  Enquiry Management</li>
      <li class="breadcrumb-item"><a href="<?php echo base_url('wm_admin/landing_page_enquiry'); ?>">Landing Page Enquiry</a></li>
      <li class="breadcrumb-item active">Invalid Leads</li>
    </ol>
  </section>
  <div class="box">
    <div class="box-body">
     <div class="row margin-bottom-10">
       <div class="col-sm-3">
         <input type="text" id="filter_search" class="form-control" placeholder="Search name or mobile...">
       </div>
       <div class="col-sm-2">
         <input type="date" id="filter_from_date" class="form-control" title="From Date">
       </div>
       <div class="col-sm-2">
         <input type="date" id="filter_to_date" class="form-control" title="To Date">
       </div>
       <div class="col-sm-2">
         <select id="filter_category" class="form-control">
           <option value="">All Sources</option>
           <option value="Website">Website</option>
           <option value="Manual">Manual</option>
         </select>
       </div>
       <div class="col-sm-1">
         <button type="button" class="btn btn-default btn-block" title="Clear Filters" onclick="clearFilters()">
           <i class="fa fa-times"></i>
         </button>
       </div>
       <div class="col-sm-2">
         <a href="<?php echo base_url('wm_admin/landing_page_enquiry'); ?>" class="btn btn-default btn-block">
           <i class="fa fa-arrow-left"></i> Back to List
         </a>
       </div>
     </div>
    <div class="row margin-bottom-10">
   <div class="col-sm-12 text-right">
     <div class="btn-group">
       <button type="button" class="btn btn-danger btn-sm" id="btn_bulk_delete" onclick="bulkDeleteRows()" disabled>
         <i class="fa fa-trash"></i> Delete Selected (<span id="bulk_delete_count">0</span>)
       </button>
       <button type="button" class="btn btn-success btn-sm" onclick="exportCSV()">
         <i class="fa fa-file-text-o"></i> CSV
       </button>
       <button type="button" class="btn btn-success btn-sm" onclick="exportExcel()">
         <i class="fa fa-file-excel-o"></i> Excel
       </button>
       <button type="button" class="btn btn-default btn-sm" onclick="printLeadsTable()">
         <i class="fa fa-print"></i> Print
       </button>
     </div>
   </div>
 </div>
     <div class="table-rs">
     <table id="invalid_leads_table" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
  <thead>
  <tr>
    <th style="width:30px"><input type="checkbox" id="select_all_rows"></th>
    <th>Lead ID</th>
    <th>Date & Time</th>
    <th>Name</th>
    <th>Mobile Number</th>
    <th>Lead Source</th>
    <th>Form Type</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
</thead>
  <tbody>
    <?php foreach ($get_enquiry as $enquiry) { ?>
    <tr>
      <td><input type="checkbox" class="row-checkbox" value="<?php echo $enquiry->id; ?>"></td>
      <td><strong><?php echo 'ECOMM' . str_pad($enquiry->id, 5, '0', STR_PAD_LEFT); ?></strong></td>
      <td><?php echo $enquiry->created_at; ?></td>
      <td><?php echo $enquiry->full_name; ?></td>
      <td><?php echo $enquiry->mobile; ?></td>
      <td>
        <?php $src = $enquiry->lead_source ?? ''; ?>
        <span class="label <?php echo $src === 'Manual' ? 'label-warning' : 'label-default'; ?>">
          <?php echo $src !== '' ? htmlspecialchars($src) : '—'; ?>
        </span>
      </td>
      <td>
        <?php
          $src = $enquiry->lead_source ?? '';
          $ft = $enquiry->form_type ?? '';
          if ($src === 'Website') {
              echo $ft === 'quick_quote' ? '<span class="label label-info">Quick Quote</span>'
                 : ($ft === 'consultation' ? '<span class="label label-primary">Consultation Form</span>' : '<span class="label label-default">—</span>');
          } elseif ($src === 'Manual') {
              echo $ft === 'whatsapp' ? '<span class="label label-success">WhatsApp</span>'
                 : ($ft === 'call' ? '<span class="label label-primary">Call</span>' : '<span class="label label-default">—</span>');
          } else {
              echo '<span class="label label-default">—</span>';
          }
        ?>
      </td>
      <td><span class="label label-danger"><?php echo htmlspecialchars($enquiry->status); ?></span></td>
      <td>
        <ul class="actions">
          <li>
            <a href="<?php echo base_url('wm_admin/view_lead/' . $enquiry->id); ?>" title="View Details">
              <i class="fa fa-eye" aria-hidden="true"></i>
            </a>
          </li>
          <li>
            <a href="#" title="Edit Lead" onclick="openEdit('<?php echo $enquiry->id; ?>'); return false;">
              <i class="fa fa-pencil" aria-hidden="true"></i>
            </a>
          </li>
          <li><a href="#" onclick="dlt_row('<?php echo $enquiry->id; ?>')"><i class="fa fa-trash" aria-hidden="true"></i></a></li>
        </ul>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
  </div>
</div>
</div>
</div>

<!-- Reuses the SAME Edit Lead Modal markup as landing_page_enquiry.php — copy it here too -->
<div class="modal fade" id="editLeadModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Edit Lead <small id="edit-lead-id-label"></small></h4>
      </div>
      <div class="modal-body">
        <input type="hidden" id="lead_id">
        <div class="row">
          <div class="col-sm-6 form-group"><label>Business Name</label><input type="text" class="form-control" id="lead_business_name"></div>
          <div class="col-sm-6 form-group"><label>Client Name</label><input type="text" class="form-control" id="lead_full_name"></div>
          <div class="col-sm-6 form-group"><label>Email ID</label><input type="email" class="form-control" id="lead_email"></div>
          <div class="col-sm-6 form-group"><label>Mobile Number</label><input type="text" class="form-control" id="lead_mobile"></div>
          <div class="col-sm-6 form-group"><label>Website</label><input type="text" class="form-control" id="lead_website"></div>
          <div class="col-sm-6 form-group">
            <label>Industry</label>
            <select class="form-control" id="lead_industry">
              <option value="">-- Select --</option>
              <option value="Clothing & Fashion">Clothing & Fashion</option>
              <option value="Groceries & Food">Groceries & Food</option>
              <option value="Electronics & Hardware">Electronics & Hardware</option>
              <option value="Jewellery & Luxury">Jewellery & Luxury</option>
              <option value="Manufacturing / Wholesale">Manufacturing / Wholesale</option>
              <option value="Beauty, Cosmetics & Personal Care">Beauty, Cosmetics & Personal Care</option>
              <option value="Footwear & Leather Goods">Footwear & Leather Goods</option>
              <option value="Handicraft">Handicraft</option>
              <option value="Rugs & Carpets">Rugs & Carpets</option>
              <option value="Footwear, Bags & Accessories">Footwear, Bags & Accessories</option>
              <option value="Home Decor & Furniture">Home Decor & Furniture</option>
              <option value="Other Business">Other Business</option>
            </select>
          </div>
          <div class="col-sm-6 form-group">
            <label>Status</label>
            <select class="form-control" id="lead_status">
              <option value="New Lead">New Lead</option>
              <option value="Under Follow-up">Under Follow-up</option>
              <option value="Under Negotiation">Under Negotiation</option>
              <option value="Invalid Lead">Invalid Lead</option>
            </select>
          </div>
          <div class="col-sm-4 form-group"><label>Address</label><input type="text" class="form-control" id="lead_address"></div>
          <div class="col-sm-4 form-group"><label>State</label><select class="form-control" id="lead_state"><option value="">-- Select State --</option></select></div>
          <div class="col-sm-4 form-group"><label>City</label><select class="form-control" id="lead_city"><option value="">-- Select City --</option></select></div>
          <div class="col-sm-12 form-group"><label>Requirement Details</label><textarea class="form-control" id="lead_details" rows="2"></textarea></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" onclick="saveLead()"><i class="fa fa-save"></i> Save Lead</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function () {

  var baseurl = '<?php echo base_url(); ?>';

  if ($.fn.DataTable.isDataTable('#invalid_leads_table')) {
    $('#invalid_leads_table').DataTable().destroy();
  }
  var leadsTable = $('#invalid_leads_table').DataTable({
    retrieve: true,
    dom: 'rt<"bottom"lip>',
    columnDefs: [
      { orderable: false, targets: [0, 8] },
      { className: 'text-center', targets: [0] },
      { width: '30px', targets: [0] }
    ]
  });

  var EXPORT_SKIP_COLUMNS = [0, 8];

  function getExportRows() {
    var headers = [];
    $('#invalid_leads_table thead th').each(function (i) {
      if (EXPORT_SKIP_COLUMNS.indexOf(i) !== -1) return;
      headers.push($(this).text().trim());
    });
    var data = [headers];
    $(leadsTable.rows({ search: 'applied' }).nodes()).each(function () {
      var rowData = [];
      $(this).find('td').each(function (i) {
        if (EXPORT_SKIP_COLUMNS.indexOf(i) !== -1) return;
        rowData.push($(this).text().trim().replace(/\s+/g, ' '));
      });
      data.push(rowData);
    });
    return data;
  }

  function downloadFile(content, filename, mime) {
    var blob = new Blob([content], { type: mime });
    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(link.href);
  }

  function exportCSV() {
    var rows = getExportRows();
    var csv = rows.map(function (r) {
      return r.map(function (cell) { return '"' + String(cell).replace(/"/g, '""') + '"'; }).join(',');
    }).join('\r\n');
    downloadFile(csv, 'Invalid_Leads.csv', 'text/csv;charset=utf-8;');
  }

  function exportExcel() {
    var rows = getExportRows();
    var html = '<table border="1">';
    rows.forEach(function (r, idx) {
      var tag = idx === 0 ? 'th' : 'td';
      html += '<tr>' + r.map(function (cell) {
        var safe = String(cell).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        return '<' + tag + '>' + safe + '</' + tag + '>';
      }).join('') + '</tr>';
    });
    html += '</table>';
    downloadFile(html, 'Invalid_Leads.xls', 'application/vnd.ms-excel');
  }

  function printLeadsTable() {
    var rows = getExportRows();
    var html = '<table border="1" cellspacing="0" cellpadding="6" style="border-collapse:collapse;width:100%;font-family:sans-serif;font-size:13px;">';
    rows.forEach(function (r, idx) {
      var tag = idx === 0 ? 'th' : 'td';
      html += '<tr>' + r.map(function (cell) {
        var safe = String(cell).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        return '<' + tag + '>' + safe + '</' + tag + '>';
      }).join('') + '</tr>';
    });
    html += '</table>';
    var win = window.open('', '_blank');
    win.document.write('<html><head><title>Invalid Leads</title></head><body>' + html + '</body></html>');
    win.document.close();
    win.focus();
    win.print();
  }

  $('#filter_search').on('keyup', function () { leadsTable.search(this.value).draw(); });
  $('#filter_category').on('change', function () { leadsTable.column(5).search(this.value ? this.value : '').draw(); });

  $.fn.dataTable.ext.search.push(function (settings, data) {
    if (settings.nTable.id !== 'invalid_leads_table') return true;
    var from = $('#filter_from_date').val();
    var to = $('#filter_to_date').val();
    if (!from && !to) return true;
    var rowDate = new Date(data[2]);
    if (isNaN(rowDate.getTime())) return true;
    if (from && rowDate < new Date(from)) return false;
    if (to) {
      var toDate = new Date(to);
      toDate.setHours(23, 59, 59, 999);
      if (rowDate > toDate) return false;
    }
    return true;
  });

  $('#filter_from_date, #filter_to_date').on('change', function () { leadsTable.draw(); });

  function clearFilters() {
    $('#filter_search').val('');
    $('#filter_from_date').val('');
    $('#filter_to_date').val('');
    $('#filter_category').val('');
    leadsTable.search('').columns().search('').draw();
  }

  function dlt_row(row_id) {
    if (row_id != null) {
      $.ajax({
        url: baseurl + "Wm_admin/dlt_row",
        type: "POST",
        data: { id: row_id, tbl: "wm_service_web_enquiries" },
        success: function () { location.reload(); }
      });
    }
  }

  function updateBulkDeleteButton() {
    var count = $('.row-checkbox:checked').length;
    $('#bulk_delete_count').text(count);
    $('#btn_bulk_delete').prop('disabled', count === 0);
  }

  $('#select_all_rows').on('change', function () {
    $('#invalid_leads_table tbody .row-checkbox').prop('checked', $(this).prop('checked'));
    updateBulkDeleteButton();
  });

  $('#invalid_leads_table').on('change', '.row-checkbox', function () {
    if (!$(this).prop('checked')) {
      $('#select_all_rows').prop('checked', false);
    } else if ($('.row-checkbox').length === $('.row-checkbox:checked').length) {
      $('#select_all_rows').prop('checked', true);
    }
    updateBulkDeleteButton();
  });

  leadsTable.on('draw', function () {
    $('#select_all_rows').prop('checked', false);
    updateBulkDeleteButton();
  });

  function bulkDeleteRows() {
    var ids = $('.row-checkbox:checked').map(function () { return $(this).val(); }).get();
    if (!ids.length) return;
    if (!confirm('Delete ' + ids.length + ' selected lead(s)? This cannot be undone.')) return;

    $('#btn_bulk_delete').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Deleting...');
    $.ajax({
      url: baseurl + "Wm_admin/bulk_delete_rows",
      type: "POST",
      data: { ids: ids, tbl: "wm_service_web_enquiries" },
      dataType: "json",
      success: function (res) {
        if (res && res.success) { location.reload(); }
        else {
          alert((res && res.message) || 'Could not delete selected leads.');
          updateBulkDeleteButton();
        }
      },
      error: function () {
        alert('Server error while deleting selected leads.');
        updateBulkDeleteButton();
      }
    });
  }

  function openEdit(id) {
    $('#lead_id').val(id);
    $('#edit-lead-id-label').text('ECOMM' + String(id).padStart(5, '0'));
    $.ajax({
      url: baseurl + "Wm_admin/get_lead",
      type: "POST",
      data: { id: id },
      dataType: "json",
      success: function (res) {
        if (!res.success) { alert(res.message || 'Could not load lead'); return; }
        var lead = res.lead;
        $('#lead_business_name').val(lead.business_name);
        $('#lead_full_name').val(lead.full_name);
        $('#lead_email').val(lead.email);
        $('#lead_mobile').val(lead.mobile);
        $('#lead_website').val(lead.website);
        $('#lead_industry').val(lead.industry || '');
        $('#lead_status').val(lead.status || 'New Lead');
        $('#lead_address').val(lead.address);
        populateStates('lead_state', lead.state, function () { populateCities('lead_state', 'lead_city', lead.city); });
        $('#lead_details').val(lead.details);
        $('#editLeadModal').modal('show');
      },
      error: function () { alert('Server error while loading lead.'); }
    });
  }

  function saveLead() {
    var payload = {
      id: $('#lead_id').val(),
      business_name: $('#lead_business_name').val(),
      full_name: $('#lead_full_name').val(),
      email: $('#lead_email').val(),
      mobile: $('#lead_mobile').val(),
      website: $('#lead_website').val(),
      industry: $('#lead_industry').val(),
      status: $('#lead_status').val(),
      address: $('#lead_address').val(),
      state: $('#lead_state').val(),
      city: $('#lead_city').val(),
      details: $('#lead_details').val()
    };
    $.ajax({
      url: baseurl + "Wm_admin/update_lead",
      type: "POST",
      data: payload,
      dataType: "json",
      success: function (res) {
        // if status changed away from Invalid Lead, it disappears from this page and
        // reappears on the main Landing Page Enquiry list
        if (res.success) { location.reload(); }
        else { alert(res.message || 'Could not save lead'); }
      },
      error: function () { alert('Server error while saving lead.'); }
    });
  }

  function populateStates(stateSelectId, selectedStateId, callback) {
    var $sel = $('#' + stateSelectId);
    $.ajax({
      url: baseurl + "Wm_admin/get_states",
      type: "GET",
      dataType: "json",
      success: function (res) {
        $sel.empty().append('<option value="">-- Select State --</option>');
        if (res.success) {
          res.states.forEach(function (s) { $sel.append('<option value="' + s.state_id + '">' + s.state_name + '</option>'); });
        }
        if (selectedStateId) { $sel.val(selectedStateId); }
        if (typeof callback === 'function') { callback(); }
      }
    });
  }

  function populateCities(stateSelectId, citySelectId, selectedCityId) {
    var stateId = $('#' + stateSelectId).val();
    var $citySel = $('#' + citySelectId);
    $citySel.empty().append('<option value="">-- Select City --</option>');
    if (!stateId) return;
    $.ajax({
      url: baseurl + "Wm_admin/get_cities",
      type: "POST",
      data: { state_id: stateId },
      dataType: "json",
      success: function (res) {
        if (res.success) {
          res.cities.forEach(function (c) { $citySel.append('<option value="' + c.city_id + '">' + c.city_name + '</option>'); });
        }
        if (selectedCityId) { $citySel.val(selectedCityId); }
      }
    });
  }

  $('#lead_state').on('change', function () { populateCities('lead_state', 'lead_city'); });

  window.clearFilters = clearFilters;
  window.exportCSV = exportCSV;
  window.exportExcel = exportExcel;
  window.printLeadsTable = printLeadsTable;
  window.dlt_row = dlt_row;
  window.bulkDeleteRows = bulkDeleteRows;
  window.openEdit = openEdit;
  window.saveLead = saveLead;
  window.populateStates = populateStates;

});
</script>