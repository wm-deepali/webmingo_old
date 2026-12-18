<div class="content-wrapper">
  <section class="content-header">
    <h1>
      Lead Details <small><?php echo 'ECOMM' . str_pad($lead->id, 5, '0', STR_PAD_LEFT); ?></small>
    </h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i> Enquiry Management</li>
      <li class="breadcrumb-item"><a href="<?php echo base_url('wm_admin/landing_page_enquiry'); ?>">Landing Page Enquiry</a></li>
      <li class="breadcrumb-item active">Lead Details</li>
    </ol>
  </section>

  <div class="box">
    <div class="box-header">
      <a href="<?php echo base_url('wm_admin/landing_page_enquiry'); ?>" class="btn btn-default btn-sm">
        <i class="fa fa-arrow-left"></i> Back to List
      </a>
    </div>
    <div class="box-body">
      <table class="table table-bordered">
        <tr>
          <th style="width:20%">Business Name</th><td><?php echo $lead->business_name ?: '—'; ?></td>
          <th style="width:20%">Client Name</th><td><?php echo $lead->full_name ?: '—'; ?></td>
        </tr>
        <tr>
          <th>Email ID</th><td><?php echo $lead->email ?: '—'; ?></td>
          <th>Mobile Number</th><td><?php echo $lead->mobile ?: '—'; ?></td>
        </tr>
        <tr>
          <th>Website</th><td><?php echo $lead->website ?: '—'; ?></td>
          <th>Service</th><td><?php echo $lead->service_id ?: '—'; ?></td>
        </tr>
        <tr>
          <th>Package</th><td><?php echo $lead->package ?: '—'; ?></td>
          <th>Industry</th><td><?php echo $lead->industry ?: '—'; ?></td>
        </tr>
        <tr>
          <th>Address</th><td><?php echo $lead->address ?: '—'; ?></td>
          <th>State</th><td><?php echo $lead->state_name; ?></td>
        </tr>
        <tr>
          <th>City</th><td><?php echo $lead->city_name; ?></td>
          <th>Requirement Details</th><td><?php echo $lead->details ?: '—'; ?></td>
        </tr>
        <tr>
          <th>Lead Source</th><td><?php echo $lead->lead_source ?: '—'; ?></td>
          <th>Form Type</th><td><?php echo $lead->form_type ?: '—'; ?></td>
        </tr>
        <tr>
          <th>Status</th><td><?php echo $lead->status ?: 'New Lead'; ?></td>
          <th>Date & Time</th><td><?php echo $lead->created_at; ?></td>
        </tr>
        <tr>
          <th>Device</th><td><?php echo $lead->device ?: '—'; ?></td>
          <th>Browser</th><td><?php echo $lead->browser ?: '—'; ?></td>
        </tr>
      </table>
    </div>
  </div>

  <!-- ===================== Notes & Followup ===================== -->
  <div class="box">
    <div class="box-header with-border">
      <h3 class="box-title">Notes & Followup</h3>
      <div class="box-tools">
        <button type="button" class="btn btn-success btn-sm" onclick="$('#addNoteModal').modal('show');">
          <i class="fa fa-plus"></i> Add New Note
        </button>
      </div>
    </div>
    <div class="box-body">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th style="width:20%">Date & Time</th>
            <th>Notes</th>
            <th style="width:18%">Next Followup Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($notes)) { ?>
          <tr><td colspan="3" class="text-center">No notes yet</td></tr>
          <?php } else { foreach ($notes as $n) { $n = is_array($n) ? (object)$n : $n; ?>
          <tr>
            <td><?php echo $n->created_at; ?></td>
            <td><?php echo nl2br(htmlspecialchars($n->note)); ?></td>
            <td><?php echo $n->next_followup_date ? $n->next_followup_date : '—'; ?></td>
          </tr>
          <?php } } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ===================== Add New Note Modal ===================== -->
<div class="modal fade" id="addNoteModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Add Note</h4>
      </div>
      <div class="modal-body">
        <input type="hidden" id="notes_enquiry_id" value="<?php echo $lead->id; ?>">
        <div class="row">
          <div class="col-sm-8 form-group">
            <label>Note</label>
            <textarea class="form-control" id="note_text" rows="3" placeholder="What happened on this call / followup..."></textarea>
          </div>
          <div class="col-sm-4 form-group">
            <label>Next Followup Date <small>(optional)</small></label>
            <input type="date" class="form-control" id="note_followup_date">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success" onclick="addNote()">
          <i class="fa fa-plus"></i> Add Note
        </button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function () {

  var baseurl = '<?php echo base_url(); ?>';

  function addNote() {
    var id = $('#notes_enquiry_id').val();
    var note = $('#note_text').val().trim();
    var followup = $('#note_followup_date').val();

    if (!note) {
      alert('Please write a note before saving.');
      return;
    }

    $.ajax({
      url: baseurl + "Wm_admin/add_note",
      type: "POST",
      data: { enquiry_id: id, note: note, next_followup_date: followup },
      dataType: "json",
      success: function (res) {
        if (res.success) {
          location.reload(); // reloads page -> notes table + status stay in sync
        } else {
          alert(res.message || 'Could not add note');
        }
      },
      error: function () {
        alert('Server error while adding note.');
      }
    });
  }

  window.addNote = addNote;

});
</script>