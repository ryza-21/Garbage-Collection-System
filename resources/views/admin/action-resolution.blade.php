
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - Report Action & Resolution</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/all-admin.css') }}">

    <style>
        .view-section {
            display: none !important;
        }

        .view-section.active {
            display: block !important;
        }

        /* ACTION FORM MODAL */

        #formViewSection {
            position: fixed !important;
            inset: 0;
            z-index: 9999;
            display: none !important;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(15, 23, 42, 0.62);
            backdrop-filter: blur(3px);
        }

        #formViewSection.active {
            display: flex !important;
        }

        body:has(#formViewSection.active) {
            overflow: hidden;
        }

        .action-modal-card {
            width: min(100%, 1000px);
            max-height: calc(100dvh - 32px);
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.22);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            animation: modalAppear 0.2s ease-out;
        }

        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: translateY(12px) scale(0.99);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .action-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 22px;
            border-bottom: 1px solid #e5e7eb;
            flex-shrink: 0;
        }

        .action-modal-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .action-modal-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #e8f4f3;
            color: #217b80;
            border-radius: 11px;
            font-size: 17px;
        }

        .action-modal-heading h2 {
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
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 8px;
            background: #f1f5f9;
            color: #64748b;
            cursor: pointer;
            font-size: 15px;
            flex-shrink: 0;
            transition: 0.2s;
        }

        .modal-close-btn:hover {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-modal-body {
            padding: 17px 22px 12px;
            overflow: visible;
        }

        .action-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 16px;
        }

        .action-form-grid .form-group {
            margin: 0;
            min-width: 0;
        }

        .action-form-grid .form-group.full-width {
            grid-column: 1 / -1;
        }

        .action-form-grid label {
            display: block;
            margin-bottom: 5px;
            color: #344054;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.45px;
        }

        .action-form-grid input,
        .action-form-grid select,
        .action-form-grid textarea {
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
            border: 1px solid #dce2e8;
            border-radius: 8px;
            background: #ffffff;
            color: #253746;
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .action-form-grid input,
        .action-form-grid select {
            height: 37px;
            padding: 0 11px;
        }

        .action-form-grid textarea {
            height: 70px;
            min-height: 70px;
            max-height: 70px;
            resize: vertical;
            padding: 9px 11px;
            line-height: 1.5;
        }

        .action-form-grid input:focus,
        .action-form-grid select:focus,
        .action-form-grid textarea:focus {
            border-color: #217b80;
            box-shadow: 0 0 0 3px rgba(33, 123, 128, 0.10);
        }

        .action-form-grid input[readonly] {
            background: #f5f7f9;
            color: #64748b;
            cursor: default;
        }

        .action-modal-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 22px 17px;
            border-top: 1px solid #e5e7eb;
            flex-shrink: 0;
            background: #ffffff;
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
            min-width: 105px;
            height: 37px;
            padding: 0 15px;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        #clearFormBtn {
            border: 1px solid #dce2e8;
            background: #ffffff;
            color: #64748b;
        }

        #clearFormBtn:hover {
            background: #f1f5f9;
        }

        #saveUpdateBtn {
            border: 1px solid #217b80;
            background: #217b80;
            color: #ffffff;
        }

        #saveUpdateBtn:hover {
            background: #19666b;
        }

        /* NOTIFICATIONS */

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

        /* RESPONSIVE */

        @media (max-width: 650px) {
            #formViewSection {
                padding: 8px;
                align-items: center;
            }

            .action-modal-card {
                max-height: calc(100dvh - 16px);
                overflow-y: auto;
            }

            .action-modal-header {
                padding: 13px 15px;
            }

            .action-modal-body {
                padding: 14px 15px;
            }

            .action-form-grid {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .action-form-grid .form-group.full-width {
                grid-column: auto;
            }

            .action-modal-footer {
                padding: 12px 15px;
                flex-wrap: wrap;
            }

            .action-footer-note {
                display: none;
            }

            .action-modal-buttons {
                width: 100%;
            }

            .action-modal-buttons button {
                flex: 1;
            }
        }

        @media (max-height: 680px) and (min-width: 651px) {
            .action-modal-header {
                padding-top: 10px;
                padding-bottom: 10px;
            }

            .action-modal-body {
                padding-top: 10px;
                padding-bottom: 8px;
            }

            .action-form-grid {
                gap: 8px 13px;
            }

            .action-form-grid input,
            .action-form-grid select {
                height: 33px;
            }

            .action-form-grid textarea {
                height: 55px;
                min-height: 55px;
                max-height: 55px;
            }

            .action-modal-footer {
                padding-top: 9px;
                padding-bottom: 10px;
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
<!-- SIDEBAR OVERLAY -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">

    <div class="sidebar-main">

        <!-- LOGO -->
        <div class="sidebar-logo">
            <div class="sidebar-logo-icon">
                <i class="fa-solid fa-trash-can"></i>
            </div>

            <div class="sidebar-logo-text">
                Garbage Collection System
            </div>
        </div>

        <!-- ADMIN PROFILE -->
        <div class="profile-card">
            <img
                src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg"
                alt="Admin Profile"
                class="profile-avatar"
            >

            <div class="profile-info">
                <span class="profile-name">
                    {{ $admin->name ?? 'Admin Panel' }}
                </span>
            </div>
        </div>

        <!-- NAVIGATION -->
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

     <form method="POST" action="{{ route('logout') }}" style="margin: 0; padding: 0; width: 100%;">
            @csrf

            <button type="submit"
                    class="profile-card"
                    style="margin-bottom: 0; width: 100%; border: none; background: #217B80; cursor: pointer; display: flex; align-items: center; justify-content: space-between; text-align: left; padding: 12px 14px; border-radius: 12px; transition: background 0.2s;"
                    onmouseover="this.style.background='#1D8085'"
                    onmouseout="this.style.background='#217B80'"
                    title="Click to Logout">

                <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                    <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg"
                         alt="Admin Profile"
                         class="profile-avatar">

                    <div class="profile-info" style="display: flex; flex-direction: column; text-align: left;">
                        <span class="profile-name" style="color: #FFFFFF; font-size: 13.5px; font-weight: 700;">
                            Admin Panel
                        </span>
                        <span class="profile-role" style="color: rgba(255, 255, 255, 0.75); font-size: 11px;">
                            System Administrator
                        </span>
                    </div>
                </div>

                <div style="color: #FFFFFF; font-size: 15px; padding-right: 4px;">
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

                    <input
                        type="text"
                        id="globalSearch"
                        placeholder="Search reports, routes, personnel..."
                        aria-label="Search collection routes"
                    >
                </div>

                <a href="{{ route('admin.notifications') }}"
                   class="header-notification">

                    <i class="fa-regular fa-bell"></i>

                    <span class="header-notification-badge">
                        {{ $stats['today_alerts'] ?? 0 }} New
                    </span>

                </a>

                <a href="{{ route('admin.account-settings') }}"
                   class="header-user">

                    <img
                        src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg"
                        alt="Admin System"
                    >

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
                <ul style="margin: 7px 0 0 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ACTION LIST -->
        <div id="listViewSection" class="view-section {{ $errors->any() ? '' : 'active' }}">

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
                        <input type="text" id="searchInput" placeholder="Search...">
                    </div>

                    <div class="filter-controls">
                        <select id="statusFilter" class="select-filter">
                            <option value="all">Status</option>
                            <option value="Resolved">Resolved</option>
                            <option value="Action Taken">Action Taken</option>
                        </select>

                        <select id="dateFilter" class="select-filter">
                            <option value="all">Date</option>

                            @foreach($actionData->unique('date') as $item)
                                <option value="{{ $item['date'] }}">
                                    {{ $item['date'] }}
                                </option>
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
                            </tr>
                        </thead>

                        <tbody id="actionsTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

    </main>
</div>

<!-- ACTION FORM MODAL -->

<div id="formViewSection"
     class="view-section {{ $errors->any() ? 'active' : '' }}"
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
                    <p>Record the action taken and outcome of a submitted problem report</p>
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
              action="{{ route('admin.action-resolution.store') }}">

            @csrf

            <div class="action-modal-body">

                <div class="action-form-grid">

                    <!-- REPORT REFERENCE -->
                    <div class="form-group full-width">
                        <label for="formReportId">REPORT REFERENCE *</label>

                        <select id="formReportId" name="report_id" required>
    <option value="">Select an unresolved report</option>

    @foreach($problemReports as $report)
        <option
            value="{{ $report->report_id }}"
            data-problem="{{ $report->type }}{{ $report->notes ? ' - ' . $report->notes : '' }}"
            data-zone="{{ $report->area }}"
            data-report-date="{{ $report->report_date ? \Carbon\Carbon::parse($report->report_date)->format('Y-m-d') : '' }}"
            {{ old('report_id') == $report->report_id ? 'selected' : '' }}>

            {{ $report->report_id }} - {{ $report->type }}
        </option>
    @endforeach
</select>
                    </div>

                    <!-- REPORTED PROBLEM -->
                    <div class="form-group">
                        <label for="formProblem">REPORTED PROBLEM</label>

                        <input
                            type="text"
                            id="formProblem"
                            name="problem"
                            value="{{ old('problem') }}"
                            placeholder="Automatically filled from report"
                            readonly
                            required>
                    </div>

                    <!-- BARANGAY -->
                    <div class="form-group">
                        <label for="formZone">BARANGAY</label>

                        <input
                            type="text"
                            id="formZone"
                            name="zone"
                            value="{{ old('zone') }}"
                            placeholder="Automatically filled from report"
                            readonly
                            required>
                    </div>

                    <!-- REPORT DATE -->
                    <div class="form-group">
                        <label for="formReportDate">REPORT DATE</label>

                        <input
                            type="date"
                            id="formReportDate"
                            name="report_date"
                            value="{{ old('report_date') }}"
                            readonly
                            required>
                    </div>

                    <!-- ACTION TAKEN -->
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

                    <!-- DATE OF ACTION -->
                    <div class="form-group">
                        <label for="formDate">DATE OF ACTION *</label>

                        <input
                            type="date"
                            id="formDate"
                            name="action_date"
                            value="{{ old('action_date', now()->format('Y-m-d')) }}"
                            required>
                    </div>

                    <!-- FINAL STATUS -->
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

                    <!-- COMBINED ACTION AND RESOLUTION DETAILS -->
                    <div class="form-group full-width">
                        <label for="formActionDetails">ACTION / RESOLUTION DETAILS</label>

                        <textarea
                            id="formActionDetails"
                            name="action_details"
                            rows="3"
                            placeholder="Describe the action taken, updates made, and final outcome of the reported problem...">{{ old('action_details') }}</textarea>
                    </div>

                </div>
            </div>

            <!-- MODAL FOOTER -->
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
                        Save Update
                    </button>

                </div>
            </div>

        </form>
    </div>
</div>

<script type="application/json" id="actionData">@json($actionData)</script>

<script src="{{ asset('assets/js/admin/action-resolution.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('formViewSection');
    const openButton = document.getElementById('recordActionBtn');
    const closeButton = document.getElementById('backToListBtn');
    const clearButton = document.getElementById('clearFormBtn');
    const form = document.getElementById('actionForm');

    const reportSelect = document.getElementById('formReportId');
    const problemInput = document.getElementById('formProblem');
    const zoneInput = document.getElementById('formZone');
    const reportDateInput = document.getElementById('formReportDate');
    const actionDateInput = document.getElementById('formDate');

    function openModal() {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (openButton) {
        openButton.addEventListener('click', function () {
            openModal();
        });
    }

    if (closeButton) {
        closeButton.addEventListener('click', function () {
            closeModal();
        });
    }

    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            modal.classList.contains('active')
        ) {
            closeModal();
        }
    });

    function populateReportInformation() {

        const selectedOption =
            reportSelect.options[reportSelect.selectedIndex];

        if (!selectedOption || !selectedOption.value) {
            problemInput.value = '';
            zoneInput.value = '';
            reportDateInput.value = '';
            return;
        }

        problemInput.value =
            selectedOption.dataset.problem || '';

        zoneInput.value =
            selectedOption.dataset.zone || '';

        reportDateInput.value =
            selectedOption.dataset.reportDate || '';
    }

    if (reportSelect) {
        reportSelect.addEventListener(
            'change',
            populateReportInformation
        );

        if (reportSelect.value) {
            populateReportInformation();
        }
    }

    if (clearButton) {
        clearButton.addEventListener('click', function () {

            form.reset();

            problemInput.value = '';
            zoneInput.value = '';
            reportDateInput.value = '';

            const today = new Date();

            const localToday = new Date(
                today.getTime() -
                today.getTimezoneOffset() * 60000
            ).toISOString().split('T')[0];

            actionDateInput.value = localToday;
        });
    }

});
</script>a

</body>
</html>
