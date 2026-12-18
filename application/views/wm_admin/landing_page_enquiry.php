<div class="content-wrapper wm-leads">
    
    <style>
        /* =====================================================================
           WM LEADS — scoped redesign
           Prefix: wm-leads-*  (kept isolated from AdminLTE/Bootstrap globals)
           No JS-referenced id/class was renamed or removed. Only ADDITIVE /
           REPLACEMENT styling on markup that carries no JS behaviour.
           ===================================================================== */

        :root{
            --wm-ink:        #17212b;   /* primary text            */
            --wm-ink-soft:   #5b6b7a;   /* secondary text           */
            --wm-line:       #e2e7ec;   /* hairline borders         */
            --wm-surface:    #ffffff;   /* card surface             */
            --wm-canvas:     #f4f6f8;   /* page canvas / alt row    */
            --wm-blue:       #2454c9;   /* brand accent (primary)   */
            --wm-blue-dark:  #1b3fa0;
            --wm-blue-tint:  #eaf0fd;
            --wm-amber:      #a15c07;
            --wm-amber-tint: #fdf1e0;
            --wm-red:        #b3261e;
            --wm-red-tint:   #fbeae9;
            --wm-green:      #146c43;
            --wm-green-tint: #e8f6ee;
            --wm-radius:     8px;
            --wm-radius-sm:  6px;
        }
        /* modals render outside the .wm-leads wrapper in the DOM, so variables are
           defined on :root (above) rather than scoped to .wm-leads, and modal rules
           below target the unique modal ids directly instead of relying on ancestry. */
        .wm-leads{
            font-family: -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: var(--wm-ink);
        }

        /* ---------- checkbox integrity fix — kept from previous build ---------- */
        #landing_leads_table .row-checkbox,
        #landing_leads_table #select_all_rows {
            position: static !important;
            opacity: 1 !important;
            visibility: visible !important;
            display: inline-block !important;
            -webkit-appearance: checkbox !important;
            -moz-appearance: checkbox !important;
            appearance: checkbox !important;
            width: 16px !important;
            height: 16px !important;
            margin: 0 !important;
            pointer-events: auto !important;
        }
        /* purely cosmetic layer on top of the fix above — same box model */
        .wm-leads #landing_leads_table .row-checkbox,
        .wm-leads #landing_leads_table #select_all_rows{
            accent-color: var(--wm-blue);
            cursor: pointer;
            border-radius: 3px;
        }

        /* ---------------------------- page header ---------------------------- */
        .wm-leads .content-header{ padding: 18px 20px 6px; }
        .wm-leads-title{
            margin: 0 0 4px;
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -0.01em;
            color: var(--wm-ink);
        }
        .wm-leads .breadcrumb.wm-leads-breadcrumb{
            background: transparent;
            padding: 0;
            margin: 0;
            font-size: 12.5px;
            color: var(--wm-ink-soft);
        }
        .wm-leads .breadcrumb.wm-leads-breadcrumb a{ color: var(--wm-ink-soft); }
        .wm-leads .breadcrumb.wm-leads-breadcrumb .active{ color: var(--wm-blue); font-weight: 500; }

        /* ------------------------- outer card / body -------------------------- */
        .wm-leads .box{
            background: var(--wm-surface);
            border: 1px solid var(--wm-line);
            border-radius: var(--wm-radius);
            box-shadow: 0 1px 2px rgba(23,33,43,0.04);
        }
        .wm-leads .box-body{ padding: 18px 20px 8px; }

        /* ------------------------------ filters -------------------------------- */
        .wm-leads-filters{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
            align-items: end;
            padding: 14px 16px;
            background: var(--wm-canvas);
            border: 1px solid var(--wm-line);
            border-radius: var(--wm-radius);
            margin-bottom: 14px;
        }
        .wm-leads-filters .wm-leads-clear-cell{
            grid-column: auto;
            display: flex;
            align-self: end;
        }
        .wm-leads-field label{
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--wm-ink-soft);
            margin-bottom: 5px;
        }
        .wm-leads-field .form-control{
            height: 36px;
            border: 1px solid var(--wm-line);
            border-radius: var(--wm-radius-sm);
            font-size: 13px;
            color: var(--wm-ink);
            box-shadow: none;
            background: var(--wm-surface);
        }
        .wm-leads-field .form-control:focus{
            border-color: var(--wm-blue);
            box-shadow: 0 0 0 3px var(--wm-blue-tint);
            outline: none;
        }
        .wm-leads-clear-btn{
            height: 36px;
            width: 100%;
            border: 1px solid var(--wm-line);
            background: var(--wm-surface);
            border-radius: var(--wm-radius-sm);
            color: var(--wm-ink-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 13px;
            cursor: pointer;
            transition: background .15s, color .15s, border-color .15s;
        }
        .wm-leads-clear-btn:hover{ background: #fff; color: var(--wm-red); border-color: #f2c6c3; }

        /* ------------------------------ toolbar -------------------------------- */
        .wm-leads-toolbar{
            display: flex;
            flex-wrap: nowrap;
            align-items: stretch;
            gap: 10px;
            margin-bottom: 14px;
        }
        /* shared "outline card" shape used by every card in the toolbar row.
           flex-direction:column (not wrap+flex-basis:100%) so each card hugs
           its own content width — no phantom leftover space. */
        .wm-leads-card{
            display: flex;
            flex-direction: column;
            flex: 0 0 auto;
            gap: 8px;
            border-radius: var(--wm-radius);
            padding: 9px 12px;
        }
        .wm-leads-card-title{
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            margin: 0;
            white-space: nowrap;
        }
        .wm-leads-card-title i{ font-size: 12px; }
        .wm-leads-card-body{
            display: flex;
            align-items: flex-end;
            gap: 8px;
        }

        .wm-leads-followup{
            background: var(--wm-blue-tint);
            border: 1px solid #cddcf8;
        }
        .wm-leads-followup .wm-leads-card-title{ color: var(--wm-blue-dark); }
        .wm-leads-followup .wm-leads-field label{ color: var(--wm-blue-dark); }
        .wm-leads-followup .wm-leads-field .form-control{ width: 148px; }

        .wm-leads-export-card{
            background: var(--wm-canvas);
            border: 1px solid var(--wm-line);
        }
        .wm-leads-export-card .wm-leads-card-title{ color: var(--wm-ink-soft); }

        /* Add Lead — single centered icon-over-text tile, no repeated label */
        .wm-leads-add-card{
            background: var(--wm-blue-tint);
            border: 1px solid #cddcf8;
            justify-content: center;
        }
        .wm-leads-tile-btn{
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            background: var(--wm-blue);
            color: #fff;
            border: none;
            border-radius: var(--wm-radius-sm);
            padding: 6px 16px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            transition: background .15s;
        }
        .wm-leads-tile-btn i{ font-size: 18px; }
        .wm-leads-tile-btn:hover:not(:disabled){ background: var(--wm-blue-dark); }
        .wm-leads-tile-btn:disabled{ opacity: .5; cursor: not-allowed; }

        .wm-leads-delete-card{
            background: var(--wm-red-tint);
            border: 1px solid #f2c6c3;
            justify-content: center;
        }
        .wm-leads-tile-btn--danger{
            background: transparent;
            color: var(--wm-red);
            border: 1px solid #f2c6c3;
        }
        .wm-leads-tile-btn--danger:hover:not(:disabled){ background: var(--wm-red); color: #fff; border-color: var(--wm-red); }

        .wm-leads-btn{
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 36px;
            padding: 0 14px;
            border-radius: var(--wm-radius-sm);
            font-size: 13px;
            font-weight: 500;
            border: 1px solid transparent;
            cursor: pointer;
            white-space: nowrap;
            transition: background .15s, border-color .15s, color .15s, opacity .15s;
        }
        .wm-leads-btn i{ font-size: 13px; }
        .wm-leads-btn--primary{ background: var(--wm-blue); color: #fff; }
        .wm-leads-btn--primary:hover{ background: var(--wm-blue-dark); color: #fff; }
        .wm-leads-btn--ghost{ background: #fff; color: var(--wm-blue-dark); border-color: #cddcf8; }
        .wm-leads-btn--ghost:hover{ background: var(--wm-blue-tint); }
        .wm-leads-btn--outline{ background: #fff; color: var(--wm-ink-soft); border-color: var(--wm-line); }
        .wm-leads-btn--outline:hover{ background: var(--wm-canvas); color: var(--wm-ink); }
        .wm-leads-btn--danger{ background: var(--wm-red-tint); color: var(--wm-red); border-color: #f2c6c3; }
        .wm-leads-btn--danger:hover:not(:disabled){ background: var(--wm-red); color: #fff; }
        .wm-leads-btn:disabled{ opacity: .45; cursor: not-allowed; }

        .wm-leads-export-group{ display: flex; gap: 8px; }

        /* -------------------------------- table --------------------------------- */
        .wm-leads-table-wrap{
            overflow-x: auto;
            border: 1px solid var(--wm-line);
            border-radius: var(--wm-radius);
        }
        .wm-leads #landing_leads_table{
            width: 100% !important;
            border-collapse: collapse;
            margin: 0 !important;
            font-size: 13.5px;
        }
        .wm-leads #landing_leads_table thead th{
            background: var(--wm-canvas);
            color: var(--wm-ink-soft);
            font-weight: 600;
            font-size: 12.5px;
            padding: 11px 14px;
            border-bottom: 1px solid var(--wm-line);
            border-top: none;
            white-space: nowrap;
        }
        .wm-leads #landing_leads_table tbody td{
            padding: 11px 14px;
            border-top: 1px solid var(--wm-line);
            border-bottom: none;
            vertical-align: middle;
            color: var(--wm-ink);
        }
        .wm-leads #landing_leads_table tbody tr:hover{ background: var(--wm-canvas); }
        .wm-leads #landing_leads_table tbody tr:first-child td{ border-top: none; }
        .wm-leads #landing_leads_table td:first-child,
        .wm-leads #landing_leads_table th:first-child{ text-align: center; }
        .wm-leads #landing_leads_table strong{ font-weight: 600; color: var(--wm-blue-dark); }

        /* badge / pill system — replaces bare Bootstrap .label look */
        .wm-leads .label{
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            line-height: 1.5;
            text-shadow: none;
        }
        .wm-leads .label-default{ background: var(--wm-canvas); color: var(--wm-ink-soft); border: 1px solid var(--wm-line); }
        .wm-leads .label-warning{ background: var(--wm-amber-tint); color: var(--wm-amber); }
        .wm-leads .label-primary{ background: var(--wm-blue-tint); color: var(--wm-blue-dark); }
        .wm-leads .label-info{ background: #e6f4fb; color: #0c6a92; }
        .wm-leads .label-success{ background: var(--wm-green-tint); color: var(--wm-green); }
        .wm-leads .label-danger{ background: var(--wm-red-tint); color: var(--wm-red); }
        #status-label-0, .wm-leads [id^="status-label-"]{ letter-spacing: .01em; }
        .wm-leads [id^="lead-type-label-"]{ letter-spacing: .01em; }

        /* row action icons */
        .wm-leads #landing_leads_table .actions{
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .wm-leads #landing_leads_table .actions li a{
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 7px;
            color: var(--wm-ink-soft);
            border: 1px solid transparent;
            transition: background .15s, color .15s, border-color .15s;
        }
        .wm-leads #landing_leads_table .actions li a:hover{
            background: var(--wm-blue-tint);
            color: var(--wm-blue-dark);
            border-color: #cddcf8;
        }
        .wm-leads #landing_leads_table .actions li:last-child a:hover{
            background: var(--wm-red-tint);
            color: var(--wm-red);
            border-color: #f2c6c3;
        }

        /* DataTables chrome (length / info / pagination) — standard classes, styled only */
        .wm-leads .dataTables_wrapper .bottom{
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            padding: 12px 2px 4px;
            font-size: 12.5px;
            color: var(--wm-ink-soft);
        }
        .wm-leads .dataTables_length select{
            height: 30px;
            border: 1px solid var(--wm-line);
            border-radius: var(--wm-radius-sm);
            padding: 0 6px;
        }
        .wm-leads .dataTables_paginate .paginate_button{
            padding: 5px 10px;
            margin-left: 3px;
            border-radius: var(--wm-radius-sm);
            border: 1px solid var(--wm-line) !important;
            background: #fff !important;
            color: var(--wm-ink) !important;
        }
        .wm-leads .dataTables_paginate .paginate_button.current{
            background: var(--wm-blue) !important;
            border-color: var(--wm-blue) !important;
            color: #fff !important;
        }
        .wm-leads .dataTables_paginate .paginate_button.disabled{
            color: #b7c0c9 !important;
            background: var(--wm-canvas) !important;
        }

        /* -------------------------------- modals -------------------------------- */
        /* base modal chrome — targeted by id since modals sit outside .wm-leads in the DOM */
        #editLeadModal .modal-content,
        #notesModal .modal-content,
        #addLeadModal .modal-content{ border-radius: var(--wm-radius); border: 1px solid var(--wm-line); }
        #editLeadModal .modal-header,
        #notesModal .modal-header,
        #addLeadModal .modal-header{ border-bottom: 1px solid var(--wm-line); padding: 14px 18px; }
        #editLeadModal .modal-title,
        #notesModal .modal-title,
        #addLeadModal .modal-title{ font-size: 16px; font-weight: 700; color: var(--wm-ink); }
        #editLeadModal .modal-body,
        #notesModal .modal-body{ padding: 18px; }
        #editLeadModal .modal-body label,
        #notesModal .modal-body label{ font-size: 12px; font-weight: 600; color: var(--wm-ink-soft); }
        #editLeadModal .modal-body .form-control,
        #notesModal .modal-body .form-control{ border-radius: var(--wm-radius-sm); border: 1px solid var(--wm-line); }
        #editLeadModal .modal-footer,
        #notesModal .modal-footer,
        #addLeadModal .modal-footer{ border-top: 1px solid var(--wm-line); padding: 12px 18px; }
        #notes-table th{ background: var(--wm-canvas); font-size: 12.5px; color: var(--wm-ink-soft); }

        /* ===================== Add Lead modal — full redesign ===================== */
        #addLeadModal .modal-dialog{ max-width: 720px; }
        #addLeadModal .modal-title{ display: flex; align-items: center; gap: 9px; }
        #addLeadModal .modal-title i{ color: var(--wm-blue); font-size: 15px; }
        #addLeadModal .modal-body{ padding: 20px 24px; }
        #addLeadModal .wm-am-section{ margin-bottom: 20px; }
        #addLeadModal .wm-am-section:last-child{ margin-bottom: 0; }
        #addLeadModal .wm-am-section-title{
            font-size: 12.5px;
            font-weight: 700;
            color: var(--wm-ink-soft);
            margin: 0 0 12px;
            padding-bottom: 7px;
            border-bottom: 1px solid var(--wm-line);
        }
        #addLeadModal .wm-am-grid{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 14px 16px;
        }
        #addLeadModal .wm-am-field{ display: flex; flex-direction: column; }
        #addLeadModal .wm-am-field--full{ grid-column: 1 / -1; }
        #addLeadModal .wm-am-field label{
            font-size: 12px;
            font-weight: 600;
            color: var(--wm-ink-soft);
            margin-bottom: 5px;
        }
        #addLeadModal .wm-am-required{ color: var(--wm-red); margin-left: 2px; }
        #addLeadModal .wm-am-inline-alert{
            display: none;
            color: var(--wm-red);
            font-size: 11.5px;
            font-weight: 600;
            margin-top: 5px;
        }
        #addLeadModal .form-control{
            height: 38px;
            border: 1px solid var(--wm-line);
            border-radius: var(--wm-radius-sm);
            font-size: 13px;
            color: var(--wm-ink);
            box-shadow: none;
        }
        #addLeadModal textarea.form-control{ height: auto; }
        #addLeadModal .form-control:focus{
            border-color: var(--wm-blue);
            box-shadow: 0 0 0 3px var(--wm-blue-tint);
            outline: none;
        }
        #addLeadModal .form-control:disabled{ background: var(--wm-canvas); color: var(--wm-ink-soft); }
        #addLeadModal .btn-default{
            border-radius: var(--wm-radius-sm);
            border: 1px solid var(--wm-line);
            background: #fff;
            color: var(--wm-ink-soft);
        }
        #addLeadModal .btn-primary{
            border-radius: var(--wm-radius-sm);
            background: var(--wm-blue);
            border-color: var(--wm-blue);
            font-weight: 600;
        }
        #addLeadModal .btn-primary:hover{ background: var(--wm-blue-dark); border-color: var(--wm-blue-dark); }

        /* -------------- Edit Lead modal — inline alert + full-row address -------------- */
        #editLeadModal .wm-el-inline-alert{
            display: none;
            color: var(--wm-red);
            font-size: 11.5px;
            font-weight: 600;
            margin-top: 5px;
        }
        #editLeadModal .wm-el-reason-group{ display: none; }

        /* -------------------------------- responsive ----------------------------- */
        @media (max-width: 640px){
            .wm-leads-toolbar{ flex-direction: column; align-items: stretch; }
            .wm-leads-card{ justify-content: flex-start; }
            .wm-leads-export-group{ justify-content: flex-start; flex-wrap: wrap; }
        }
    </style>
  <section class="content-header">
    <h1 class="wm-leads-title">
      Landing Page Enquiry
    </h1>
    <ol class="breadcrumb wm-leads-breadcrumb">
      <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="breadcrumb-item"><i class="fa fa-cog"></i>  Enquiry Management</li>
      <li class="breadcrumb-item active">Landing Page Enquiry</li>
    </ol>
  </section>
  <div class="box">
    <div class="box-body">

    <div class="wm-leads-filters">
      <div class="wm-leads-field">
        <label>Search</label>
        <input type="text" id="filter_search" class="form-control" placeholder="Search name or mobile...">
      </div>
      <div class="wm-leads-field">
        <label>From Date</label>
        <input type="date" id="filter_from_date" class="form-control">
      </div>
      <div class="wm-leads-field">
        <label>To Date</label>
        <input type="date" id="filter_to_date" class="form-control">
      </div>
      <div class="wm-leads-field">
        <label>Source</label>
        <select id="filter_category" class="form-control">
          <option value="">All Sources</option>
          <option value="Website">Website</option>
          <option value="Manual">Manual</option>
        </select>
      </div>
      <div class="wm-leads-field">
        <label>Status</label>
        <select id="filter_status" class="form-control">
          <option value="">All Status</option>
          <option value="New Lead">New Lead</option>
          <option value="Under Follow-up">Under Follow-up</option>
          <option value="Quotation Sent">Quotation Sent</option>
          <option value="Under Negotiation">Under Negotiation</option>
          <option value="Successfully Closed">Successfully Closed</option>
          <option value="Not Converted">Not Converted</option>
        </select>
      </div>
      <div class="wm-leads-field">
        <label>Lead Type</label>
        <select id="filter_lead_type" class="form-control">
          <option value="">All Lead Types</option>
          <option value="Hot">Hot</option>
          <option value="Warm">Warm</option>
          <option value="Cold">Cold</option>
          <option value="Invalid">Invalid</option>
        </select>
      </div>
      <div class="wm-leads-field wm-leads-clear-cell">
        <label>&nbsp;</label>
        <button type="button" class="wm-leads-clear-btn" title="Clear Filters" onclick="clearFilters()">
          <i class="fa fa-times"></i> Clear
        </button>
      </div>
    </div>

    <div class="wm-leads-toolbar">
      <div class="wm-leads-card wm-leads-followup">
        <p class="wm-leads-card-title"><i class="fa fa-calendar-check-o"></i> Check Followup</p>
        <div class="wm-leads-card-body">
          <div class="wm-leads-field">
            <input type="date" id="filter_followup_date" class="form-control" title="Followup Date">
          </div>
          <button type="button" class="wm-leads-btn wm-leads-btn--ghost" onclick="setTodayFollowup()">
            <i class="fa fa-calendar-check-o"></i> Today's Followup
          </button>
        </div>
      </div>

      <div class="wm-leads-card wm-leads-export-card">
        <p class="wm-leads-card-title"><i class="fa fa-download"></i> Export &amp; Print</p>
        <div class="wm-leads-export-group wm-leads-card-body">
          <button type="button" class="wm-leads-btn wm-leads-btn--outline" onclick="exportCSV()" title="Export currently filtered rows as CSV">
            <i class="fa fa-file-text-o"></i> CSV
          </button>
          <button type="button" class="wm-leads-btn wm-leads-btn--outline" onclick="exportExcel()" title="Export currently filtered rows as Excel">
            <i class="fa fa-file-excel-o"></i> Excel
          </button>
          <button type="button" class="wm-leads-btn wm-leads-btn--outline" onclick="printLeadsTable()" title="Print currently filtered rows">
            <i class="fa fa-print"></i> Print
          </button>
        </div>
      </div>

      <div class="wm-leads-card wm-leads-add-card">
        <button type="button" class="wm-leads-tile-btn" onclick="openAddLead()">
          <i class="fa fa-plus-circle"></i>
          <span>Add New Lead</span>
        </button>
      </div>

      <div class="wm-leads-card wm-leads-delete-card">
        <button type="button" class="wm-leads-tile-btn wm-leads-tile-btn--danger" id="btn_bulk_delete" onclick="bulkDeleteRows()" disabled>
          <i class="fa fa-trash"></i>
          <span>Delete Selected (<span id="bulk_delete_count">0</span>)</span>
        </button>
      </div>
    </div>


     <div class="wm-leads-table-wrap">
     <table id="landing_leads_table" class="table table-bordered table-hover display nowrap margin-top-10 table-responsive">
  <thead>
  <tr>
    <th style="width:30px"><input type="checkbox" id="select_all_rows"></th>
    <th>Lead ID</th>
    <th>Date & Time</th>
    <th>Name</th>
    <th>Lead Source</th>
    <th>Form Type</th>
    <th>Next Followup</th>
    <th>Status</th>
    <th>Lead Type</th>
    <th>Action</th>
  </tr>
</thead>
  <tbody>
    <?php foreach ($get_enquiry as $enquiry) { ?>
    <tr>
          <td><input type="checkbox" class="row-checkbox" value="<?php echo $enquiry->id; ?>"></td>

      <td><strong><?php echo 'ECOMM' . str_pad($enquiry->id, 5, '0', STR_PAD_LEFT); ?></strong></td>
      <td><?php echo $enquiry->created_at; ?></td>
    <td>
    <?php echo $enquiry->full_name; ?><br>
    <?php echo $enquiry->mobile; ?>
</td>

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
              if ($ft === 'quick_quote') {
                  echo '<span class="label label-info">Quick Quote</span>';
              } elseif ($ft === 'consultation') {
                  echo '<span class="label label-primary">Consultation Form</span>';
              } else {
                  echo '<span class="label label-default">—</span>';
              }
          } elseif ($src === 'Manual') {
              if ($ft === 'whatsapp') {
                  echo '<span class="label label-success">WhatsApp</span>';
              } elseif ($ft === 'call') {
                  echo '<span class="label label-primary">Call</span>';
              } elseif ($ft === 'email') {
                  echo '<span class="label label-info">Email</span>';
              } else {
                  echo '<span class="label label-default">—</span>';
              }
          } else {
              echo '<span class="label label-default">—</span>';
          }
        ?>
      </td>

      <!-- Next Followup: raw Y-m-d text so the date-picker filter can match it exactly -->
      <td><?php echo !empty($enquiry->next_followup_date) ? $enquiry->next_followup_date : '—'; ?></td>

      <td>
        <?php
          $statusClass = [
            'New Lead'             => 'label-default',
            'Under Follow-up'      => 'label-warning',
            'Quotation Sent'       => 'label-info',
            'Under Negotiation'    => 'label-primary',
            'Successfully Closed'  => 'label-success',
            'Not Converted'        => 'label-danger',
            'Invalid Lead'         => 'label-danger',
          ];
          $st = $enquiry->status ?? 'New Lead';
          $cls = $statusClass[$st] ?? 'label-default';
        ?>
        <span class="label <?php echo $cls; ?>" id="status-label-<?php echo $enquiry->id; ?>">
          <?php echo htmlspecialchars($st); ?>
        </span>
      </td>

      <td>
        <?php
          $leadTypeClass = [
            'Hot'     => 'label-danger',
            'Warm'    => 'label-warning',
            'Cold'    => 'label-info',
            'Invalid' => 'label-default',
          ];
          $lt = $enquiry->lead_type ?? '';
          $ltCls = $leadTypeClass[$lt] ?? 'label-default';
        ?>
        <span class="label <?php echo $ltCls; ?>" id="lead-type-label-<?php echo $enquiry->id; ?>">
          <?php echo $lt !== '' ? htmlspecialchars($lt) : '—'; ?>
        </span>
      </td>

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
          <li>
            <a href="#" title="Notes & Followup" onclick="openNotes('<?php echo $enquiry->id; ?>'); return false;">
              <i class="fa fa-sticky-note" aria-hidden="true"></i>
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
</div>
</div>

<!-- ===================== Edit Lead Modal ===================== -->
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
          <div class="col-sm-6 form-group">
            <label>Service Type</label>
            <select class="form-control" id="lead_service_type">
              <option value="">-- Select --</option>
              <option value="Business Website">Business Website</option>
              <option value="Custom Development">Custom Development</option>
              <option value="E-Commerce Website">E-Commerce Website</option>
              <option value="Multivendor E-Commerce">Multivendor E-Commerce</option>
              <option value="Classified Portal">Classified Portal</option>
              <option value="E-Learning & LMS">E-Learning & LMS</option>
              <option value="Mobile Application">Mobile Application</option>
              <option value="SEO Services">SEO Services</option>
              <option value="Social Media Marketing">Social Media Marketing</option>
              <option value="Meta Ads">Meta Ads</option>
              <option value="Google Adwords">Google Adwords</option>
              <option value="Digital Marketing">Digital Marketing</option>
            </select>
          </div>
          <div class="col-sm-6 form-group">
            <label>Client Name</label>
            <input type="text" class="form-control" id="lead_full_name">
          </div>
          <div class="col-sm-6 form-group">
            <label>Business Name</label>
            <input type="text" class="form-control" id="lead_business_name">
          </div>
          <div class="col-sm-6 form-group">
            <label>Business Entity Type <span id="lead_entity_type_required" style="color:#b3261e; display:none;">*</span></label>
            <select class="form-control" id="lead_entity_type">
              <option value="">-- Select --</option>
              <option value="Proprietorship Firm">Proprietorship Firm</option>
              <option value="Partnership Firm">Partnership Firm</option>
              <option value="Limited Liability Partnership (LLP)">Limited Liability Partnership (LLP)</option>
              <option value="Private Limited Company">Private Limited Company</option>
              <option value="Public Limited Company">Public Limited Company</option>
              <option value="One Person Company (OPC)">One Person Company (OPC)</option>
              <option value="Society / NGO">Society / NGO</option>
              <option value="Trust">Trust</option>
              <option value="Government / Public Sector">Government / Public Sector</option>
              <option value="Other">Other</option>
            </select>
            <div class="wm-el-inline-alert" id="lead_entity_type_alert">Please select Entity Type</div>
          </div>
          <div class="col-sm-6 form-group">
            <label>GST Number</label>
            <input type="text" class="form-control" id="lead_gst_number" placeholder="Optional">
          </div>
          <div class="col-sm-6 form-group">
            <label>CIN / Regd. Number</label>
            <input type="text" class="form-control" id="lead_cin_number" placeholder="Optional">
          </div>
          <div class="col-sm-6 form-group">
            <label>Email ID</label>
            <input type="email" class="form-control" id="lead_email">
          </div>
          <div class="col-sm-6 form-group">
            <label>Mobile Number</label>
            <input type="text" class="form-control" id="lead_mobile">
          </div>
          <div class="col-sm-6 form-group">
            <label>Website</label>
            <input type="text" class="form-control" id="lead_website">
          </div>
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
              <option value="Quotation Sent">Quotation Sent</option>
              <option value="Under Negotiation">Under Negotiation</option>
              <option value="Successfully Closed">Successfully Closed</option>
              <option value="Not Converted">Not Converted</option>
              <option value="Invalid Lead">Invalid Lead</option>
            </select>
          </div>
          <div class="col-sm-6 form-group">
            <label>Lead Type</label>
            <select class="form-control" id="lead_lead_type">
              <option value="">-- Select --</option>
              <option value="Hot">Hot</option>
              <option value="Warm">Warm</option>
              <option value="Cold">Cold</option>
              <option value="Invalid">Invalid</option>
            </select>
          </div>
          <div class="col-sm-12 form-group wm-el-reason-group" id="lead_reason_group">
            <label>Reason (Not Converted)</label>
            <textarea class="form-control" id="lead_not_converted_reason" rows="2" placeholder="Why wasn't this lead converted?"></textarea>
          </div>
          <div class="col-sm-12 form-group">
            <label>Address</label>
            <input type="text" class="form-control" id="lead_address">
          </div>
          <div class="col-sm-4 form-group">
  <label>State</label>
  <select class="form-control" id="lead_state">
    <option value="">-- Select State --</option>
  </select>
</div>
<div class="col-sm-4 form-group">
  <label>City</label>
  <select class="form-control" id="lead_city">
    <option value="">-- Select City --</option>
  </select>
</div>
<div class="col-sm-4 form-group">
  <label>Pin Code</label>
  <input type="text" class="form-control" id="lead_pincode" maxlength="6" placeholder="Optional">
</div>
          <div class="col-sm-12 form-group">
            <label>Requirement Details</label>
            <textarea class="form-control" id="lead_details" rows="2"></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" onclick="saveLead()">
          <i class="fa fa-save"></i> Save Lead
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ===================== Notes & Followup Modal ===================== -->
<div class="modal fade" id="notesModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Notes & Next Followup <small id="notes-lead-id-label"></small></h4>
      </div>
      <div class="modal-body">
        <input type="hidden" id="notes_enquiry_id">

        <div class="row">
          <div class="col-sm-8 form-group">
            <label>Note</label>
            <textarea class="form-control" id="note_text" rows="2" placeholder="What happened on this call / followup..."></textarea>
          </div>
          <div class="col-sm-4 form-group">
            <label>Next Followup Date <small>(optional)</small></label>
            <input type="date" class="form-control" id="note_followup_date">
          </div>
        </div>
        <button type="button" class="btn btn-success" onclick="addNote()">
          <i class="fa fa-plus"></i> Add Note
        </button>

        <table class="table table-bordered margin-top-10" id="notes-table">
          <thead>
            <tr>
              <th style="width:20%">Date & Time</th>
              <th>Notes</th>
              <th style="width:18%">Next Followup Date</th>
            </tr>
          </thead>
          <tbody id="notes-table-body">
            <!-- filled by JS -->
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- ===================== Add Lead Modal (manual entry) ===================== -->
<div class="modal fade" id="addLeadModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><i class="fa fa-user-plus"></i> Add Lead</h4>
      </div>
      <div class="modal-body">

        <div class="wm-am-section">
          <p class="wm-am-section-title">Lead source</p>
          <div class="wm-am-grid">
            <div class="wm-am-field">
              <label>Lead Source</label>
              <input type="text" class="form-control" value="Manual" disabled>
            </div>
            <div class="wm-am-field">
              <label>Source Type <span class="wm-am-required">*</span></label>
              <select class="form-control" id="add_sub_source">
                <option value="">-- Select --</option>
                <option value="whatsapp">WhatsApp</option>
                <option value="call">Call</option>
                <option value="email">Email</option>
              </select>
            </div>
            <div class="wm-am-field">
              <label>Lead Type</label>
              <select class="form-control" id="add_lead_type">
                <option value="">-- Select --</option>
                <option value="Hot">Hot</option>
                <option value="Warm">Warm</option>
                <option value="Cold">Cold</option>
                <option value="Invalid">Invalid</option>
              </select>
            </div>
            <div class="wm-am-field">
              <label>Service Type</label>
              <select class="form-control" id="add_service_type">
                <option value="">-- Select --</option>
                <option value="Business Website">Business Website</option>
                <option value="Custom Development">Custom Development</option>
                <option value="E-Commerce Website">E-Commerce Website</option>
                <option value="Multivendor E-Commerce">Multivendor E-Commerce</option>
                <option value="Classified Portal">Classified Portal</option>
                <option value="E-Learning & LMS">E-Learning & LMS</option>
                <option value="Mobile Application">Mobile Application</option>
                <option value="SEO Services">SEO Services</option>
                <option value="Social Media Marketing">Social Media Marketing</option>
                <option value="Meta Ads">Meta Ads</option>
                <option value="Google Adwords">Google Adwords</option>
                <option value="Digital Marketing">Digital Marketing</option>
              </select>
            </div>
          </div>
        </div>

        <div class="wm-am-section">
          <p class="wm-am-section-title">Contact details</p>
          <div class="wm-am-grid">
            <div class="wm-am-field">
              <label>Client Name <span class="wm-am-required">*</span></label>
              <input type="text" class="form-control" id="add_full_name">
            </div>
            <div class="wm-am-field">
              <label>Mobile Number <span class="wm-am-required">*</span></label>
              <input type="text" class="form-control" id="add_mobile" maxlength="10">
            </div>
            <div class="wm-am-field">
              <label>Business Name</label>
              <input type="text" class="form-control" id="add_business_name">
            </div>
            <div class="wm-am-field">
              <label>Business Entity Type <span id="add_entity_type_required" class="wm-am-required" style="display:none;">*</span></label>
              <select class="form-control" id="add_entity_type">
                <option value="">-- Select --</option>
                <option value="Proprietorship Firm">Proprietorship Firm</option>
                <option value="Partnership Firm">Partnership Firm</option>
                <option value="Limited Liability Partnership (LLP)">Limited Liability Partnership (LLP)</option>
                <option value="Private Limited Company">Private Limited Company</option>
                <option value="Public Limited Company">Public Limited Company</option>
                <option value="One Person Company (OPC)">One Person Company (OPC)</option>
                <option value="Society / NGO">Society / NGO</option>
                <option value="Trust">Trust</option>
                <option value="Government / Public Sector">Government / Public Sector</option>
                <option value="Other">Other</option>
              </select>
              <div class="wm-am-inline-alert" id="add_entity_type_alert">Please select Entity Type</div>
            </div>
            <div class="wm-am-field">
              <label>GST Number</label>
              <input type="text" class="form-control" id="add_gst_number" placeholder="Optional">
            </div>
            <div class="wm-am-field">
              <label>CIN / Regd. Number</label>
              <input type="text" class="form-control" id="add_cin_number" placeholder="Optional">
            </div>
            <div class="wm-am-field">
              <label>Email ID</label>
              <input type="email" class="form-control" id="add_email">
            </div>
            <div class="wm-am-field">
              <label>Website</label>
              <input type="text" class="form-control" id="add_website">
            </div>
            <div class="wm-am-field">
              <label>Industry</label>
              <select class="form-control" id="add_industry">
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
          </div>
        </div>

        <div class="wm-am-section">
          <p class="wm-am-section-title">Location</p>
          <div class="wm-am-grid">
            <div class="wm-am-field wm-am-field--full">
              <label>Address</label>
              <input type="text" class="form-control" id="add_address">
            </div>
            <div class="wm-am-field">
              <label>State</label>
              <select class="form-control" id="add_state">
                <option value="">-- Select State --</option>
              </select>
            </div>
            <div class="wm-am-field">
              <label>City</label>
              <select class="form-control" id="add_city">
                <option value="">-- Select City --</option>
              </select>
            </div>
            <div class="wm-am-field">
              <label>Pin Code</label>
              <input type="text" class="form-control" id="add_pincode" maxlength="6" placeholder="Optional">
            </div>
          </div>
        </div>

        <div class="wm-am-section">
          <p class="wm-am-section-title">Requirement</p>
          <div class="wm-am-field">
            <label>Requirement Details</label>
            <textarea class="form-control" id="add_details" rows="3"></textarea>
          </div>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" onclick="submitAddLead()">
          <i class="fa fa-save"></i> Add Lead
        </button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function () {

  var baseurl = '<?php echo base_url(); ?>';

  function formatLeadId(id) {
    return 'ECOMM' + String(id).padStart(5, '0');
  }

  // Columns: Checkbox(0), LeadID(1), Date(2), Name+Mobile(3), Lead Source(4), Form Type(5), Next Followup(6), Status(7), Lead Type(8), Action(9)
  if ($.fn.DataTable.isDataTable('#landing_leads_table')) {
    $('#landing_leads_table').DataTable().destroy();
  }
  var leadsTable = $('#landing_leads_table').DataTable({
    retrieve: true,
    dom: 'rt<"bottom"lip>',
    columnDefs: [
      { orderable: false, targets: [0, 9] },
      { className: 'text-center', targets: [0] },
      { width: '30px', targets: [0] }
    ]
  });

  var EXPORT_SKIP_COLUMNS = [0, 9]; // Checkbox + Action columns — not exported

  function getExportRows() {
    var headers = [];
    $('#landing_leads_table thead th').each(function (i) {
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
      return r.map(function (cell) {
        return '"' + String(cell).replace(/"/g, '""') + '"';
      }).join(',');
    }).join('\r\n');
    downloadFile(csv, 'Landing_Page_Enquiry.csv', 'text/csv;charset=utf-8;');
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
    downloadFile(html, 'Landing_Page_Enquiry.xls', 'application/vnd.ms-excel');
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
    win.document.write('<html><head><title>Landing Page Enquiry</title></head><body>' + html + '</body></html>');
    win.document.close();
    win.focus();
    win.print();
  }

  $('#filter_search').on('keyup', function () {
    leadsTable.search(this.value).draw();
  });

  $('#filter_category').on('change', function () {
    var val = this.value;
    leadsTable.column(4).search(val ? val : '').draw();
  });

  $('#filter_status').on('change', function () {
    var val = this.value;
    leadsTable.column(7).search(val ? val : '').draw();
  });

  $('#filter_lead_type').on('change', function () {
    var val = this.value;
    leadsTable.column(8).search(val ? val : '').draw();
  });

  // Date & Time range filter (column 2)
  $.fn.dataTable.ext.search.push(function (settings, data) {
    if (settings.nTable.id !== 'landing_leads_table') return true;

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

  // Check Followup filter (column 6) — exact date match, since both the DB value and the
  // date-picker's value are plain 'YYYY-MM-DD' strings
  $.fn.dataTable.ext.search.push(function (settings, data) {
    if (settings.nTable.id !== 'landing_leads_table') return true;

    var followup = $('#filter_followup_date').val();
    if (!followup) return true;

    var cellVal = (data[6] || '').trim();
    return cellVal === followup;
  });

  $('#filter_from_date, #filter_to_date, #filter_followup_date').on('change', function () {
    leadsTable.draw();
  });

  function setTodayFollowup() {
    var today = new Date();
    var iso = today.getFullYear() + '-' +
      String(today.getMonth() + 1).padStart(2, '0') + '-' +
      String(today.getDate()).padStart(2, '0');
    $('#filter_followup_date').val(iso);
    leadsTable.draw();
  }

  function clearFilters() {
    $('#filter_search').val('');
    $('#filter_from_date').val('');
    $('#filter_to_date').val('');
    $('#filter_category').val('');
    $('#filter_status').val('');
    $('#filter_lead_type').val('');
    $('#filter_followup_date').val('');
    leadsTable.search('').columns().search('').draw();
  }

  function dlt_row(row_id) {
    var tbl_name = "wm_service_web_enquiries";
    if (row_id != null) {
      $.ajax({
        url: baseurl + "Wm_admin/dlt_row",
        type: "POST",
        data: { "id": row_id, "tbl": tbl_name },
        success: function (result) {
          location.reload();
        }
      });
    }
  }

  function updateBulkDeleteButton() {
    var count = $('.row-checkbox:checked').length;
    $('#bulk_delete_count').text(count);
    $('#btn_bulk_delete').prop('disabled', count === 0);
  }

  $('#select_all_rows').on('change', function () {
    var checked = $(this).prop('checked');
    $('#landing_leads_table tbody .row-checkbox').prop('checked', checked);
    updateBulkDeleteButton();
  });

  $('#landing_leads_table').on('change', '.row-checkbox', function () {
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
    var ids = $('.row-checkbox:checked').map(function () {
      return $(this).val();
    }).get();

    if (!ids.length) return;

    if (!confirm('Delete ' + ids.length + ' selected lead(s)? This cannot be undone.')) {
      return;
    }

    $('#btn_bulk_delete').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Deleting...');

    $.ajax({
      url: baseurl + "Wm_admin/bulk_delete_rows",
      type: "POST",
      data: { ids: ids, tbl: "wm_service_web_enquiries" },
      dataType: "json",
      success: function (res) {
        if (res && res.success) {
          location.reload();
        } else {
          alert((res && res.message) || 'Could not delete selected leads.');
          updateBulkDeleteButton();
          $('#btn_bulk_delete').html('<i class="fa fa-trash"></i> Delete Selected (<span id="bulk_delete_count">' + ids.length + '</span>)');
        }
      },
      error: function () {
        alert('Server error while deleting selected leads.');
        updateBulkDeleteButton();
      }
    });
  }

  // -------- Entity Type conditional requirement (shared helper) --------
  // Business Name is optional; but the moment it has a value, Entity Type
  // becomes required and we show a small inline alert until it's picked.
  function wireEntityTypeRequirement(businessNameId, entityTypeId, alertId, requiredMarkId) {
    var $bn = $('#' + businessNameId);
    var $et = $('#' + entityTypeId);
    var $alert = $('#' + alertId);
    var $mark = requiredMarkId ? $('#' + requiredMarkId) : null;

    function check() {
      var needsEntity = $bn.val().trim().length > 0;
      if ($mark) $mark.toggle(needsEntity);
      if (needsEntity && !$et.val()) {
        $alert.show();
        return false;
      }
      $alert.hide();
      return true;
    }

    $bn.on('blur input', check);
    $et.on('change', check);

    return check; // caller can invoke this synchronously before submit
  }

  var checkAddEntityType = wireEntityTypeRequirement('add_business_name', 'add_entity_type', 'add_entity_type_alert', 'add_entity_type_required');
  var checkEditEntityType = wireEntityTypeRequirement('lead_business_name', 'lead_entity_type', 'lead_entity_type_alert', 'lead_entity_type_required');

  // -------- Not Converted reason toggle (Edit Lead modal) --------
  function toggleNotConvertedReason() {
    var isNotConverted = $('#lead_status').val() === 'Not Converted';
    $('#lead_reason_group').toggle(isNotConverted);
  }
  $('#lead_status').on('change', toggleNotConvertedReason);

  function openEdit(id) {
    $('#lead_id').val(id);
    $('#edit-lead-id-label').text(formatLeadId(id));

    $.ajax({
      url: baseurl + "Wm_admin/get_lead",
      type: "POST",
      data: { id: id },
      dataType: "json",
      success: function (res) {
        if (!res.success) {
          alert(res.message || 'Could not load lead');
          return;
        }
        var lead = res.lead;
        $('#lead_service_type').val(lead.service_type || '');
        $('#lead_business_name').val(lead.business_name);
        $('#lead_entity_type').val(lead.entity_type || '');
        $('#lead_gst_number').val(lead.gst_number || '');
        $('#lead_cin_number').val(lead.cin_number || '');
        $('#lead_full_name').val(lead.full_name);
        $('#lead_email').val(lead.email);
        $('#lead_mobile').val(lead.mobile);
        $('#lead_website').val(lead.website);
        $('#lead_industry').val(lead.industry || '');
        $('#lead_status').val(lead.status || 'New Lead');
        $('#lead_lead_type').val(lead.lead_type || '');
        $('#lead_not_converted_reason').val(lead.not_converted_reason || '');
        $('#lead_address').val(lead.address);
        $('#lead_pincode').val(lead.pincode || '');

        populateStates('lead_state', lead.state, function () {
          populateCities('lead_state', 'lead_city', lead.city);
        });

        $('#lead_details').val(lead.details);
        checkEditEntityType();
        toggleNotConvertedReason();
        $('#editLeadModal').modal('show');
      },
      error: function () {
        alert('Server error while loading lead.');
      }
    });
  }

  function saveLead() {
    if (!checkEditEntityType()) {
      $('#lead_entity_type').focus();
      return;
    }

    var payload = {
      id: $('#lead_id').val(),
      service_type: $('#lead_service_type').val(),
      business_name: $('#lead_business_name').val(),
      entity_type: $('#lead_entity_type').val(),
      gst_number: $('#lead_gst_number').val(),
      cin_number: $('#lead_cin_number').val(),
      full_name: $('#lead_full_name').val(),
      email: $('#lead_email').val(),
      mobile: $('#lead_mobile').val(),
      website: $('#lead_website').val(),
      industry: $('#lead_industry').val(),
      status: $('#lead_status').val(),
      lead_type: $('#lead_lead_type').val(),
      not_converted_reason: $('#lead_status').val() === 'Not Converted' ? $('#lead_not_converted_reason').val() : '',
      address: $('#lead_address').val(),
      state: $('#lead_state').val(),
      city: $('#lead_city').val(),
      pincode: $('#lead_pincode').val(),
      details: $('#lead_details').val()
    };
    $.ajax({
      url: baseurl + "Wm_admin/update_lead",
      type: "POST",
      data: payload,
      dataType: "json",
      success: function (res) {
        if (res.success) {
          location.reload(); // if status was set to Invalid Lead, it disappears from this list
        } else {
          alert(res.message || 'Could not save lead');
        }
      },
      error: function () {
        alert('Server error while saving lead.');
      }
    });
  }

  function openNotes(id) {
    $('#notes_enquiry_id').val(id);
    $('#notes-lead-id-label').text(formatLeadId(id));
    $('#note_text').val('');
    $('#note_followup_date').val('');
    loadNotes(id);
    $('#notesModal').modal('show');
  }

  function loadNotes(id) {
    $.ajax({
      url: baseurl + "Wm_admin/get_lead",
      type: "POST",
      data: { id: id },
      dataType: "json",
      success: function (res) {
        if (!res.success) {
          alert(res.message || 'Could not load notes');
          return;
        }
        renderNotes(res.notes || []);
      },
      error: function () {
        alert('Server error while loading notes.');
      }
    });
  }

  function renderNotes(notes) {
    var $body = $('#notes-table-body');
    $body.empty();
    if (!notes.length) {
      $body.append('<tr><td colspan="3" class="text-center">No notes yet</td></tr>');
      return;
    }
    notes.forEach(function (n) {
      var followup = n.next_followup_date ? n.next_followup_date : '—';
      $body.append(
        '<tr><td>' + n.created_at + '</td><td>' + $('<div>').text(n.note).html() + '</td><td>' + followup + '</td></tr>'
      );
    });
  }

  function openAddLead() {
    $('#add_sub_source').val('');
    $('#add_service_type').val('');
    $('#add_business_name').val('');
    $('#add_entity_type').val('');
    $('#add_gst_number').val('');
    $('#add_cin_number').val('');
    $('#add_full_name').val('');
    $('#add_email').val('');
    $('#add_mobile').val('');
    $('#add_website').val('');
    $('#add_industry').val('');
    $('#add_address').val('');
    $('#add_pincode').val('');
    populateStates('add_state');
    $('#add_city').empty().append('<option value="">-- Select City --</option>');
    $('#add_details').val('');
    $('#add_lead_type').val('');
    $('#add_entity_type_alert').hide();
    $('#add_entity_type_required').hide();
    $('#addLeadModal').modal('show');
  }

  function submitAddLead() {
    var sub_source = $('#add_sub_source').val();
    var full_name = $('#add_full_name').val().trim();
    var mobile = $('#add_mobile').val().trim();

    if (!sub_source) {
      alert('Please select WhatsApp, Call or Email.');
      return;
    }
    if (!full_name) {
      alert('Please enter the client name.');
      return;
    }
    if (!/^[6-9]\d{9}$/.test(mobile)) {
      alert('Please enter a valid 10-digit mobile number.');
      return;
    }
    if (!checkAddEntityType()) {
      $('#add_entity_type').focus();
      return;
    }

    var payload = {
      sub_source: sub_source,
      full_name: full_name,
      mobile: mobile,
      lead_type: $('#add_lead_type').val(),
      service_type: $('#add_service_type').val(),
      business_name: $('#add_business_name').val(),
      entity_type: $('#add_entity_type').val(),
      gst_number: $('#add_gst_number').val(),
      cin_number: $('#add_cin_number').val(),
      email: $('#add_email').val(),
      website: $('#add_website').val(),
      industry: $('#add_industry').val(),
      address: $('#add_address').val(),
      state: $('#add_state').val(),
      city: $('#add_city').val(),
      pincode: $('#add_pincode').val(),
      details: $('#add_details').val()
    };

    $.ajax({
      url: baseurl + "Wm_admin/add_lead",
      type: "POST",
      data: payload,
      dataType: "json",
      success: function (res) {
        if (res.success) {
          location.reload();
        } else {
          alert(res.message || 'Could not add lead');
        }
      },
      error: function () {
        alert('Server error while adding lead.');
      }
    });
  }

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
          location.reload(); // simplest way to refresh the Next Followup column too
        } else {
          alert(res.message || 'Could not add note');
        }
      },
      error: function () {
        alert('Server error while adding note.');
      }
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
          res.states.forEach(function (s) {
            $sel.append('<option value="' + s.state_id + '">' + s.state_name + '</option>');
          });
        }
        if (selectedStateId) {
          $sel.val(selectedStateId);
        }
        if (typeof callback === 'function') {
          callback();
        }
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
          res.cities.forEach(function (c) {
            $citySel.append('<option value="' + c.city_id + '">' + c.city_name + '</option>');
          });
        }
        if (selectedCityId) {
          $citySel.val(selectedCityId);
        }
      }
    });
  }

  $('#lead_state').on('change', function () { populateCities('lead_state', 'lead_city'); });
  $('#add_state').on('change', function () { populateCities('add_state', 'add_city'); });

  window.clearFilters = clearFilters;
  window.setTodayFollowup = setTodayFollowup;
  window.openAddLead = openAddLead;
  window.exportCSV = exportCSV;
  window.exportExcel = exportExcel;
  window.printLeadsTable = printLeadsTable;
  window.dlt_row = dlt_row;
  window.bulkDeleteRows = bulkDeleteRows;
  window.openEdit = openEdit;
  window.saveLead = saveLead;
  window.openNotes = openNotes;
  window.addNote = addNote;
  window.submitAddLead = submitAddLead;
  window.populateStates = populateStates;

});
</script>