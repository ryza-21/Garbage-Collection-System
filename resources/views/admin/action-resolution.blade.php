
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Garbage Collection System - Report Action & Resolution</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/all-admin.css') }}">

    <style>
        .view-section { display: none !important; }
        .view-section.active { display: block !important; }

        .content-area,
        .reports-card,
        .main-wrapper {
            min-width: 0;
            width: 100%;
        }

        .content-area { overflow-x: hidden; }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        .data-table th,
        .data-table td {
            padding: 13px 14px;
            vertical-align: middle;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .view-details-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 13px;
            border: 0;
            border-radius: 7px;
            background: #165F63;
            color: #fff;
            font: 700 12px Inter, sans-serif;
            cursor: pointer;
        }

        .view-details-btn:hover { background: #124F52; }

        /* EDIT BUTTON */
        .edit-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 13px;
            border: 1px solid #FACC15;
            border-radius: 7px;
            background: #FEF3C7;
            color: #92400E;
            font: 700 12px Inter, sans-serif;
            cursor: pointer;
            transition: background .2s ease, border-color .2s ease;
        }

        .edit-action-btn:hover {
            background: #FDE68A;
            border-color: #F59E0B;
            color: #78350F;
        }

        .edit-action-btn:focus {
            outline: 3px solid rgba(245, 158, 11, .25);
            outline-offset: 2px;
        }

        .edit-action-btn i { font-size: 13px; }

        .resolved,
        .action-taken {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .resolved {
            background: #dcfce7;
            color: #166534;
        }

        .action-taken {
            background: #fef3c7;
            color: #92400e;
        }

        /* MODAL OVERLAYS */
        #formViewSection,
        #detailsViewSection {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(15, 23, 42, .65);
            backdrop-filter: blur(3px);
        }

        #formViewSection { z-index: 9999; }
        #detailsViewSection { z-index: 10000; }

        #formViewSection.active,
        #detailsViewSection.active { display: flex; }

        .action-modal-card {
            width: min(100%, 1000px);
            max-height: calc(100vh - 32px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.22);
        }

        .action-modal-header,
        .details-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 22px;
            border-bottom: 1px solid #e5e7eb;
            flex-shrink: 0;
        }

        .action-modal-heading,
        .details-modal-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .action-modal-icon,
        .details-modal-heading > i {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 11px;
            background: #e8f4f3;
            color: #217b80;
        }

        .action-modal-heading h2,
        .details-modal-heading h2 {
            margin: 0;
            color: #172b3a;
            font-size: 17px;
            font-weight: 800;
        }

        .action-modal-heading p {
            margin: 3px 0 0;
            color: #7b8794;
            font-size: 11px;
        }

        .modal-close-btn {
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border: 0;
            border-radius: 8px;
            background: #f1f5f9;
            color: #64748b;
            cursor: pointer;
        }

        .modal-close-btn:hover {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-modal-body {
            padding: 17px 22px 12px;
            overflow-y: auto;
        }

        .action-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 16px;
        }

        .action-form-grid .form-group {
            min-width: 0;
            margin: 0;
        }

        .action-form-grid .full-width { grid-column: 1 / -1; }

        .action-form-grid label {
            display: block;
            margin-bottom: 5px;
            color: #344054;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .45px;
        }

        .action-form-grid input,
        .action-form-grid select,
        .action-form-grid textarea {
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
            border: 1px solid #dce2e8;
            border-radius: 8px;
            background: #fff;
            color: #253746;
            font: 12px Inter, sans-serif;
            outline: none;
        }

        .action-form-grid input,
        .action-form-grid select {
            height: 37px;
            padding: 0 11px;
        }

        .action-form-grid textarea {
            min-height: 75px;
            padding: 9px 11px;
            resize: vertical;
        }

        .action-form-grid input:focus,
        .action-form-grid select:focus,
        .action-form-grid textarea:focus {
            border-color: #217b80;
            box-shadow: 0 0 0 3px rgba(33,123,128,.1);
        }

        .action-form-grid input[readonly] {
            background: #f5f7f9;
            color: #64748b;
        }

        .action-modal-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 22px 17px;
            border-top: 1px solid #e5e7eb;
            background: #fff;
            flex-shrink: 0;
        }

        .action-footer-note {
            color: #8994a1;
            font-size: 10px;
        }

        .action-modal-buttons {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .action-modal-buttons button {
            min-width: 110px;
            height: 37px;
            padding: 0 15px;
            border-radius: 8px;
            font: 700 12px Inter, sans-serif;
            cursor: pointer;
        }

        #clearFormBtn {
            border: 1px solid #dce2e8;
            background: #fff;
            color: #64748b;
        }

        #saveUpdateBtn {
            border: 1px solid #217b80;
            background: #217b80;
            color: #fff;
        }

        #saveUpdateBtn:hover { background: #19666b; }

        #saveUpdateBtn:disabled {
            opacity: .65;
            cursor: not-allowed;
        }

        .photo-upload-box {
            padding: 13px;
            border: 1px dashed #b8c9ce;
            border-radius: 9px;
            background: #f8fafc;
        }

        .photo-upload-box input[type="file"] {
            height: auto;
            padding: 9px;
            background: #fff;
        }

        .photo-help {
            display: block;
            margin-top: 7px;
            color: #64748b;
            font-size: 10px;
            line-height: 1.5;
        }

        #afterPhotoPreview {
            display: none;
            width: 100%;
            max-width: 240px;
            height: 150px;
            object-fit: contain;
            margin-top: 12px;
            padding: 5px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: #fff;
        }

        /* DETAILS MODAL */
        .details-modal-card {
            width: min(100%, 850px);
            max-height: 90vh;
            overflow-y: auto;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,.22);
        }

        .details-modal-body { padding: 22px; }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .detail-item {
            min-width: 0;
            padding: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: #f8fafc;
        }

        .detail-item.full-width { grid-column: 1 / -1; }

        .detail-label {
            display: block;
            margin-bottom: 7px;
            color: #64748b;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .detail-value {
            display: block;
            color: #1e293b;
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .evidence-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 12px;
        }

        .evidence-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
        }

        .evidence-heading {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 11px;
            background: #f1f5f9;
            color: #334155;
            font-size: 10px;
            font-weight: 800;
        }

        .evidence-heading i { color: #217b80; }

        .evidence-image-wrapper {
            min-height: 190px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            background: #f8fafc;
        }

        .evidence-image-wrapper img {
            display: none;
            width: 100%;
            height: 190px;
            object-fit: contain;
            border-radius: 7px;
            background: #e2e8f0;
        }

        .no-evidence {
            display: flex;
            min-height: 160px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 9px;
            color: #94a3b8;
            font-size: 11px;
            text-align: center;
        }

        .no-evidence i { font-size: 30px; }

        .details-modal-footer {
            display: flex;
            justify-content: flex-end;
            padding: 14px 22px 18px;
            border-top: 1px solid #e5e7eb;
        }

        .details-close-button {
            min-width: 100px;
            padding: 10px 18px;
            border: 0;
            border-radius: 8px;
            background: #217b80;
            color: #fff;
            font: 700 12px Inter, sans-serif;
            cursor: pointer;
        }

        .page-message {
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            font-size: 13px;
        }

        .page-message.success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .page-message.error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .empty-table {
            padding: 25px !important;
            color: #64748b;
            text-align: center !important;
        }

        @media (max-width: 650px) {
            #formViewSection,
            #detailsViewSection { padding: 8px; }

            .action-modal-card {
                max-height: calc(100vh - 16px);
            }

            .action-modal-header,
            .action-modal-body { padding: 14px 15px; }

            .action-form-grid,
            .details-grid,
            .evidence-grid { grid-template-columns: 1fr; }

            .action-form-grid .full-width,
            .detail-item.full-width { grid-column: auto; }

            .action-modal-footer {
                padding: 12px 15px;
                flex-wrap: wrap;
            }

            .action-footer-note { display: none; }

            .action-modal-buttons { width: 100%; }

            .action-modal-buttons button { flex: 1; }

            .details-modal-header,
            .details-modal-body,
            .details-modal-footer {
                padding-left: 15px;
                padding-right: 15px;
            }
        }
    </style>
</head>

<body>

@php
    $admin = auth()->user();

    $adminName = $admin->name
        ?? trim(($admin->first_name ?? '') . ' ' . ($admin->last_name ?? ''))
        ?: 'Admin Panel';

    $adminAvatar = $admin && $admin->avatar_path
        ? asset('storage/' . $admin->avatar_path)
        : asset('assets/images/images.jpg');
@endphp

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-main">

        <div class="sidebar-logo">
            <div class="sidebar-logo-icon">
                <i class="fa-solid fa-trash-can"></i>
            </div>
            <div class="sidebar-logo-text">Garbage Collection System</div>
        </div>

        <div class="profile-card">
            <img src="{{ $adminAvatar }}" alt="Admin Profile" class="profile-avatar">
            <div class="profile-info">
                <span class="profile-name">{{ $adminName }}</span>
            </div>
        </div>

        <div class="nav-label">NAVIGATION</div>

        <ul class="nav-list">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-solid fa-border-all"></i>
                        <span>Dashboard</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.collection-areas') }}"
                   class="nav-item {{ request()->routeIs('admin.collection-areas*') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span>Collection Areas</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.worker-assignments') }}"
                   class="nav-item {{ request()->routeIs('admin.worker-assignments') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-solid fa-user-group"></i>
                        <span>Worker Assignments</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.collection-monitoring') }}"
                   class="nav-item {{ request()->routeIs('admin.collection-monitoring') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-regular fa-eye"></i>
                        <span>Collection Monitoring</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.collection-alerts') }}"
                   class="nav-item {{ request()->routeIs('admin.collection-alerts') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-regular fa-bell"></i>
                        <span>Collection Alerts</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.problem-reports') }}"
                   class="nav-item {{ request()->routeIs('admin.problem-reports') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-regular fa-flag"></i>
                        <span>Collection Problem Reports</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.action-resolution') }}"
                   class="nav-item {{ request()->routeIs('admin.action-resolution') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-regular fa-file-lines"></i>
                        <span>Report Action Resolution</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.service-history') }}"
                   class="nav-item {{ request()->routeIs('admin.service-history') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-solid fa-list-check"></i>
                        <span>Service History</span>
                    </div>
                </a>
            </li>
        </ul>
    </div>

    <form method="POST" action="{{ route('logout') }}" style="margin:0;padding:0;width:100%;">
        @csrf

        <button type="submit"
                class="profile-card"
                style="margin-bottom:0;width:100%;border:none;background:#217B80;cursor:pointer;display:flex;align-items:center;justify-content:space-between;text-align:left;padding:12px 14px;border-radius:12px;"
                title="Click to Logout">

            <div style="display:flex;align-items:center;gap:12px;min-width:0;">
                <img src="{{ $adminAvatar }}" alt="Admin Profile" class="profile-avatar">

                <div class="profile-info" style="display:flex;flex-direction:column;text-align:left;">
                    <span class="profile-name" style="color:#fff;font-size:13.5px;font-weight:700;">
                        Admin Panel
                    </span>
                    <span class="profile-role" style="color:rgba(255,255,255,.75);font-size:11px;">
                        System Administrator
                    </span>
                </div>
            </div>

            <div style="color:#fff;font-size:15px;padding-right:4px;">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </div>
        </button>
    </form>
</aside>

<div class="main-wrapper">

    <header class="top-header">
        <div class="top-header-left">
            <button type="button"
                    class="menu-toggle-btn"
                    id="menuToggleBtn"
                    aria-label="Open navigation menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <h1 class="page-title-main">ADMIN CONTROL CENTER</h1>
        </div>

        <div class="top-header-right">
            <div class="header-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text"
                       id="globalSearch"
                       placeholder="Search reports, routes, personnel..."
                       aria-label="Search collection routes">
            </div>

            <a href="{{ route('admin.notifications') }}" class="header-notification">
                <i class="fa-regular fa-bell"></i>
                <span class="header-notification-badge">
                    {{ $stats['today_alerts'] ?? 0 }} New
                </span>
            </a>

            <a href="{{ route('admin.account-settings') }}" class="header-user">
                <img src="{{ $adminAvatar }}" alt="Admin System">
                <div class="header-user-info">
                    <span class="header-user-name">Admin System</span>
                    <span class="header-user-role">ID: #ADM-009 • Root Level</span>
                </div>
            </a>
        </div>
    </header>

    <main class="content-area">

        @if(session('success'))
            <div class="page-message success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="page-message error">
                <strong>Please check the following:</strong>
                <ul style="margin:7px 0 0 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ACTION LIST -->
        <div id="listViewSection" class="view-section active">

            <h2 class="content-heading">Report Action & Resolution</h2>

            <div class="reports-card">

                <div class="card-toolbar">
                    <div class="card-title">Action & Resolution List</div>

                    <button type="button"
                            class="btn-primary-action"
                            id="recordActionBtn">
                        <i class="fa-solid fa-plus"></i>
                        Record New Action
                    </button>
                </div>

                <div class="filter-row">
                    <div class="search-input-wrapper">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text"
                               id="searchInput"
                               placeholder="Search by report ID or problem...">
                    </div>

                    <div class="filter-controls">
                        <select id="statusFilter" class="select-filter">
                            <option value="all">All Statuses</option>
                            <option value="Resolved">Resolved</option>
                            <option value="Action Taken">Action Taken</option>
                        </select>

                        <select id="dateFilter" class="select-filter">
                            <option value="all">All Dates</option>

                            @foreach($actionData->unique('date') as $item)
                                @if(!empty($item['date']))
                                    <option value="{{ $item['date'] }}">
                                        {{ $item['date'] }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Report ID</th>
                                <th>Reported Problem</th>
                                <th>Action Taken</th>
                                <th>Date of Action</th>
                                <th>Final Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="actionsTableBody">
                            <tr>
                                <td colspan="6" class="empty-table">
                                    Loading action records...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </main>
</div>

<!-- ACTION FORM MODAL -->
<div id="formViewSection"
     role="dialog"
     aria-modal="true"
     aria-labelledby="actionModalTitle">

    <div class="action-modal-card">

        <div class="action-modal-header">
            <div class="action-modal-heading">
                <div class="action-modal-icon">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>

                <div>
                    <h2 id="actionModalTitle">Report Action & Resolution</h2>
                    <p>Record the action taken and outcome of a submitted problem report.</p>
                </div>
            </div>

            <button type="button"
                    class="modal-close-btn"
                    id="backToListBtn"
                    aria-label="Close form">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="actionForm"
              method="POST"
              enctype="multipart/form-data"
              action="{{ route('admin.action-resolution.store') }}"
              data-store-url="{{ route('admin.action-resolution.store') }}"
              data-update-url="{{ route('admin.action-resolution.update', ['resolution' => '__ID__']) }}">

            @csrf

            <input type="hidden" name="_method" id="actionMethod" value="POST">

            <div class="action-modal-body">
                <div class="action-form-grid">

                    <div class="form-group full-width">
                        <label for="formReportId">REPORT REFERENCE *</label>

                        <select id="formReportId" name="report_id" required>
                            <option value="">Select an unresolved report</option>

                            @forelse($problemReports as $report)
                                <option
                                    value="{{ $report->report_id }}"
                                    data-problem="{{ $report->type }}{{ $report->notes ? ' - ' . $report->notes : '' }}"
                                    data-zone="{{ $report->area }}"
                                    data-report-date="{{ $report->report_date ? \Carbon\Carbon::parse($report->report_date)->format('Y-m-d') : '' }}"
                                    {{ old('report_id') == $report->report_id ? 'selected' : '' }}>

                                    {{ $report->report_id }} - {{ $report->type }}
                                </option>
                            @empty
                                <option value="" disabled>No unresolved reports available</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="formProblem">REPORTED PROBLEM</label>
                        <input type="text"
                               id="formProblem"
                               name="problem"
                               value="{{ old('problem') }}"
                               placeholder="Automatically filled from report"
                               readonly
                               required>
                    </div>

                    <div class="form-group">
                        <label for="formZone">BARANGAY / AREA</label>
                        <input type="text"
                               id="formZone"
                               name="zone"
                               value="{{ old('zone') }}"
                               placeholder="Automatically filled from report"
                               readonly
                               required>
                    </div>

                    <div class="form-group">
                        <label for="formReportDate">REPORT DATE</label>
                        <input type="date"
                               id="formReportDate"
                               name="report_date"
                               value="{{ old('report_date') }}"
                               readonly
                               required>
                    </div>

                    <div class="form-group">
                        <label for="formAction">ACTION TAKEN *</label>

                        <select id="formAction" name="action_taken" required>
                            <option value="">Select action taken</option>

                            <option value="Collection team instructed to return"
                                {{ old('action_taken') === 'Collection team instructed to return' ? 'selected' : '' }}>
                                Collection team instructed to return
                            </option>

                            <option value="Remaining waste included in next collection"
                                {{ old('action_taken') === 'Remaining waste included in next collection' ? 'selected' : '' }}>
                                Remaining waste included in next collection
                            </option>

                            <option value="Collection personnel informed"
                                {{ old('action_taken') === 'Collection personnel informed' ? 'selected' : '' }}>
                                Collection personnel informed
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="formDate">DATE OF ACTION *</label>
                        <input type="date"
                               id="formDate"
                               name="action_date"
                               value="{{ old('action_date', now()->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="formStatus">FINAL STATUS *</label>

                        <select id="formStatus" name="final_status" required>
                            <option value="">Select status</option>

                            <option value="Resolved"
                                {{ old('final_status') === 'Resolved' ? 'selected' : '' }}>
                                Resolved
                            </option>

                            <option value="Action Taken"
                                {{ old('final_status') === 'Action Taken' ? 'selected' : '' }}>
                                Action Taken
                            </option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="formActionDetails">ACTION DETAILS</label>

                        <textarea id="formActionDetails"
                                  name="action_details"
                                  rows="3"
                                  maxlength="1000"
                                  placeholder="Describe the action performed...">{{ old('action_details') }}</textarea>
                    </div>

                    <div class="form-group full-width">
                        <label for="formResolutionDetails">RESOLUTION DETAILS</label>

                        <textarea id="formResolutionDetails"
                                  name="resolution_details"
                                  rows="3"
                                  maxlength="1000"
                                  placeholder="Describe the result or final resolution...">{{ old('resolution_details') }}</textarea>
                    </div>

                    <div class="form-group full-width">
                        <label for="afterPhoto">AFTER PHOTO EVIDENCE</label>

                        <div class="photo-upload-box">
                            <input type="file"
                                   id="afterPhoto"
                                   name="after_photo"
                                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                            <small class="photo-help">
                                Upload a photo showing the completed cleanup or action taken.
                                Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 5MB.
                            </small>

                            <img id="afterPhotoPreview"
                                 src=""
                                 alt="After photo preview">
                        </div>
                    </div>

                </div>
            </div>

            <div class="action-modal-footer">
                <span class="action-footer-note">
                    <i class="fa-solid fa-circle-info"></i>
                    Fields marked with * are required.
                </span>

                <div class="action-modal-buttons">
                    <button type="button" id="clearFormBtn">
                        <i class="fa-solid fa-rotate-left"></i>
                        Clear Form
                    </button>

                    <button type="submit" id="saveUpdateBtn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span id="saveUpdateText">Save Update</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- VIEW DETAILS MODAL -->
<div id="detailsViewSection"
     role="dialog"
     aria-modal="true"
     aria-labelledby="detailsModalTitle">

    <div class="details-modal-card">

        <div class="details-modal-header">
            <div class="details-modal-heading">
                <i class="fa-solid fa-file-lines"></i>
                <h2 id="detailsModalTitle">Report Action Details</h2>
            </div>

            <button type="button"
                    class="modal-close-btn"
                    id="closeDetailsModal"
                    aria-label="Close details">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="details-modal-body">
            <div class="details-grid">

                <div class="detail-item">
                    <span class="detail-label">Report ID</span>
                    <span class="detail-value" id="detailReportId">—</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Reported Problem</span>
                    <span class="detail-value" id="detailProblem">—</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Area / Barangay</span>
                    <span class="detail-value" id="detailZone">—</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Report Date</span>
                    <span class="detail-value" id="detailReportDate">—</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Date of Action</span>
                    <span class="detail-value" id="detailActionDate">—</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Final Status</span>
                    <span class="detail-value" id="detailStatus">—</span>
                </div>

                <div class="detail-item full-width">
                    <span class="detail-label">Action Taken</span>
                    <span class="detail-value" id="detailAction">—</span>
                </div>

                <div class="detail-item full-width">
                    <span class="detail-label">Action / Resolution Details</span>
                    <span class="detail-value" id="detailActionDetails">—</span>
                </div>

                <div class="detail-item full-width">
                    <span class="detail-label">Before and After Photo Evidence</span>

                    <div class="evidence-grid">

                        <div class="evidence-card">
                            <div class="evidence-heading">
                                <i class="fa-solid fa-image"></i>
                                <span>BEFORE - RESIDENT REPORT</span>
                            </div>

                            <div class="evidence-image-wrapper">
                                <img id="detailBeforePhoto"
                                     src=""
                                     alt="Resident submitted before photo">

                                <div id="noBeforePhoto" class="no-evidence">
                                    <i class="fa-regular fa-image"></i>
                                    <span>No photo submitted by resident.</span>
                                </div>
                            </div>
                        </div>

                        <div class="evidence-card">
                            <div class="evidence-heading">
                                <i class="fa-solid fa-camera"></i>
                                <span>AFTER - ACTION TAKEN</span>
                            </div>

                            <div class="evidence-image-wrapper">
                                <img id="detailAfterPhoto"
                                     src=""
                                     alt="After action photo evidence">

                                <div id="noAfterPhoto" class="no-evidence">
                                    <i class="fa-regular fa-image"></i>
                                    <span>No after photo uploaded.</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <div class="details-modal-footer">
            <button type="button"
                    class="details-close-button"
                    id="detailsCloseButton">
                Close
            </button>
        </div>
    </div>
</div>

<!-- ACTION DATA FOR JAVASCRIPT -->
<script type="application/json" id="actionData">@json($actionData)</script>

<!-- EXTERNAL JAVASCRIPT -->
<script src="{{ asset('assets/js/admin/action-resolution.js') }}" defer></script>

</body>
</html>
