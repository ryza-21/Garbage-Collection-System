
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Garbage Collection System - Worker Assignments</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/all-admin.css') }}">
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

<!-- MAIN WRAPPER -->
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
    <!-- MAIN CONTENT -->
    <main class="content-area">

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div style="background:#D1FAE5;color:#047857;padding:12px 16px;border-radius:8px;margin-bottom:18px;">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERROR MESSAGE -->
        @if(session('error'))
            <div style="background:#FEE2E2;color:#B91C1C;padding:12px 16px;border-radius:8px;margin-bottom:18px;">
                {{ session('error') }}
            </div>
        @endif

        <!-- VALIDATION ERRORS -->
        @if($errors->any())
            <div class="validation-errors"
                 style="background:#FEE2E2;color:#B91C1C;padding:12px 16px;border-radius:8px;margin-bottom:18px;">

                <strong>Please correct the following errors:</strong>

                <ul style="margin:8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <!-- ====================================== -->
        <!-- ASSIGNMENT TABLE VIEW                  -->
        <!-- ====================================== -->

        <div id="mainTableView">

            <h2 class="section-heading">
                Worker Assignments
            </h2>

            <div class="card-container">

                <!-- TOOLBAR -->
                <div class="assignment-toolbar">

                    <div class="assignment-toolbar-left">

                        <!-- SEARCH -->
                        <div class="assignment-search-group">

                            <label for="searchInput"
                                   class="assignment-control-label">

                                <i class="fa-solid fa-magnifying-glass"></i>
                                Search Assignments

                            </label>

                            <div class="assignment-search-wrapper">

                                <i class="fa-solid fa-magnifying-glass assignment-search-icon"></i>

                                <input type="text"
                                       id="searchInput"
                                       placeholder="Search workers and barangays..."
                                       autocomplete="off">

                            </div>

                        </div>

                        <!-- DATE FILTER -->
                        <div class="assignment-filter-group">

                            <label for="dateFilter"
                                   class="assignment-control-label">

                                <i class="fa-regular fa-calendar-days"></i>
                                Collection Date

                            </label>

                            <div class="assignment-select-wrapper">

                                <select id="dateFilter">

                                    <option value="All">
                                        All Dates
                                    </option>

                                    @foreach($assignments->pluck('collection_date')->filter()->unique()->sort() as $date)

                                        <option value="{{ \Carbon\Carbon::parse($date)->format('Y-m-d') }}">
                                            {{ \Carbon\Carbon::parse($date)->format('M d, Y') }}
                                        </option>

                                    @endforeach

                                </select>

                                <i class="fa-solid fa-chevron-down assignment-select-icon"></i>

                            </div>

                        </div>

                        <!-- AREA FILTER -->
                        <div class="assignment-filter-group">

                            <label for="areaFilter"
                                   class="assignment-control-label">

                                <i class="fa-solid fa-map-location-dot"></i>
                                Collection Area

                            </label>

                            <div class="assignment-select-wrapper">

                                <select id="areaFilter">

                                    <option value="all">
                                        All Areas
                                    </option>

                                    @foreach($assignments->pluck('area_route')->filter()->unique()->sort() as $area)

                                        <option value="{{ strtolower($area) }}">
                                            {{ $area }}
                                        </option>

                                    @endforeach

                                </select>

                                <i class="fa-solid fa-chevron-down assignment-select-icon"></i>

                            </div>

                        </div>

                    </div>

                    <!-- ADD ASSIGNMENT BUTTON -->
                    <button type="button"
                            class="btn-assign-worker"
                            id="openAssignFormBtn">

                        <i class="fa-solid fa-plus"></i>
                        <span>Assign Worker</span>

                    </button>

                </div>

                <!-- ASSIGNMENTS TABLE -->
                <div class="table-responsive">

                    <table class="assignments-table">

                        <thead>
                            <tr>
                                <th>Collection Date</th>
                                <th>Barangay</th>
                                <th>Assigned Workers</th>
                                <th>Assignment Details</th>
                                <th>Assignment Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="assignmentsTableBody">

                            @forelse($assignments as $assignment)

                                <tr
                                    data-date="{{ \Carbon\Carbon::parse($assignment->collection_date)->format('Y-m-d') }}"
                                    data-area="{{ $assignment->area_route }}">

                                    <td>
                                        {{ \Carbon\Carbon::parse($assignment->collection_date)->format('M d, Y') }}
                                    </td>

                                    <td>
                                        {{ $assignment->area_route }}
                                    </td>

                                    <td>
                                        {{ $assignment->assigned_workers }}
                                    </td>

                                    <td>
                                        {{ $assignment->assignment_details }}
                                    </td>

                                    <td>

                                        <span class="status-pill {{ strtolower($assignment->status) }}">
                                            {{ $assignment->status }}
                                        </span>

                                    </td>

   <td>
    <div class="action-btns">

        <!-- EDIT BUTTON -->
        <button type="button"
                class="btn-edit-area edit-assignment-btn"
                data-id="{{ $assignment->id }}"
                data-date="{{ \Carbon\Carbon::parse($assignment->collection_date)->format('Y-m-d') }}"
                data-barangay-id="{{ $assignment->barangay_id }}"
                data-workers="{{ $assignment->assigned_workers }}"
                data-details="{{ $assignment->assignment_details }}"
                data-status="{{ $assignment->status }}"
                title="Edit Assignment">

            <i class="fa-solid fa-pen-to-square"></i>
            Edit
        </button>

        <!-- DELETE BUTTON -->
        <button type="button"
                class="btn-delete-area delete-assignment-btn"
                data-form-id="deleteAssignment{{ $assignment->id }}"
                title="Delete Assignment">

            <i class="fa-solid fa-trash"></i>
            Delete
        </button>

        <!-- HIDDEN DELETE FORM -->
        <form id="deleteAssignment{{ $assignment->id }}"
              method="POST"
              action="{{ route('admin.worker-assignments.delete', $assignment->id) }}"
              style="display:none;">

            @csrf
            @method('DELETE')

        </form>

    </div>
</td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6"
                                        style="text-align:center;padding:24px;">

                                        No worker assignments found.

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div id="paginationInfo" style="margin-top:15px;">
                    Showing {{ $assignments->count() }} worker assignment(s)
                </div>

            </div>

        </div>

        <!-- ====================================== -->
        <!-- ASSIGNMENT FORM VIEW                   -->
        <!-- ====================================== -->

        <div id="formView" style="display:none;">

            <!-- FORM HEADER -->
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">

                <button type="button"
                        onclick="backToTableView()"
                        style="background:#10B981;border:none;border-radius:50%;width:36px;height:36px;color:white;cursor:pointer;">

                    <i class="fa-solid fa-arrow-left"></i>

                </button>

                <h2 class="section-heading" style="margin:0;">
                    Worker Assignments
                </h2>

            </div>

            <div class="content-card" style="padding:28px;">

                <div style="margin-bottom:20px;">

                    <h3 id="formViewTitle"
                        style="font-size:19px;font-weight:700;color:var(--primary);margin-bottom:4px;">

                        Worker Assignment Form

                    </h3>

                    <p style="font-size:14px;color:var(--text-muted);">
                        Select a Barangay and assign your collection team.
                    </p>

                </div>

                <!-- ASSIGNMENT FORM -->
                <form id="assignmentFormView"
                      method="POST"
                      action="{{ route('admin.worker-assignments.store') }}"
                      data-store-url="{{ route('admin.worker-assignments.store') }}"
                      data-update-url="{{ route('admin.worker-assignments.update', ['assignment' => '__ID__']) }}"
                      style="display:flex;flex-direction:column;gap:16px;">

                    @csrf

                    <!-- METHOD -->
                    <input type="hidden"
                           name="_method"
                           id="assignmentMethod"
                           value="POST">

                    <!-- EDIT ID -->
                    <input type="hidden"
                           id="editAssignmentId">

                    <!-- COLLECTION DATE -->
                    <div class="form-group"
                         style="display:flex;flex-direction:column;gap:6px;">

                        <label for="inputDate"
                               style="font-size:14px;font-weight:700;color:var(--text-dark);">

                            Collection Date *

                        </label>

                        <input type="date"
                               name="collection_date"
                               id="inputDate"
                               value="{{ old('collection_date') }}"
                               required
                               style="padding:10px 12px;border-radius:8px;border:1px solid #CBD5E1;background:#F8FAFC;">

                    </div>

                    <!-- BARANGAY -->
                    <div class="form-group"
                         style="display:flex;flex-direction:column;gap:6px;">

                        <label for="inputBarangay"
                               style="font-size:14px;font-weight:700;color:var(--text-dark);">

                            Barangay *

                        </label>

                        <select name="barangay_id"
                                id="inputBarangay"
                                required
                                style="padding:10px 12px;border-radius:8px;border:1px solid #CBD5E1;background:#F8FAFC;">

                            <option value="">
                                Select Barangay
                            </option>

                            @foreach($barangays as $barangay)

                                <option value="{{ $barangay->id }}"
                                    {{ old('barangay_id') == $barangay->id ? 'selected' : '' }}>

                                    {{ $barangay->barangay_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- ASSIGNED WORKERS -->
                    <div class="form-group"
                         style="display:flex;flex-direction:column;gap:6px;">

                        <label for="inputWorkers"
                               style="font-size:14px;font-weight:700;color:var(--text-dark);">

                            Assigned Workers *

                        </label>

                        <input type="text"
                               name="assigned_workers"
                               id="inputWorkers"
                               value="{{ old('assigned_workers') }}"
                               placeholder="e.g. Maria Santos, Juan Cruz"
                               maxlength="1000"
                               required
                               style="padding:10px 12px;border-radius:8px;border:1px solid #CBD5E1;background:#F8FAFC;">

                    </div>

                    <!-- ASSIGNMENT DETAILS -->
                    <div class="form-group"
                         style="display:flex;flex-direction:column;gap:6px;">

                        <label for="inputDetails"
                               style="font-size:14px;font-weight:700;color:var(--text-dark);">

                            Assignment Details *

                        </label>

                        <select name="assignment_details"
                                id="inputDetails"
                                required
                                style="padding:10px 12px;border-radius:8px;border:1px solid #CBD5E1;background:#F8FAFC;">

                            <option value="">
                                Select Shift
                            </option>

                            <option value="Morning Shift"
                                {{ old('assignment_details') == 'Morning Shift' ? 'selected' : '' }}>

                                Morning Shift

                            </option>

                            <option value="Afternoon Shift"
                                {{ old('assignment_details') == 'Afternoon Shift' ? 'selected' : '' }}>

                                Afternoon Shift

                            </option>

                            <option value="Night Shift"
                                {{ old('assignment_details') == 'Night Shift' ? 'selected' : '' }}>

                                Night Shift

                            </option>

                        </select>

                    </div>

                    <!-- STATUS -->
                    <div class="form-group"
                         style="display:flex;flex-direction:column;gap:6px;">

                        <label for="inputStatus"
                               style="font-size:14px;font-weight:700;color:var(--text-dark);">

                            Assignment Status *

                        </label>

                        <select name="status"
                                id="inputStatus"
                                required
                                style="padding:10px 12px;border-radius:8px;border:1px solid #CBD5E1;background:#F8FAFC;">

                            <option value="Active"
                                {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>

                                Active

                            </option>

                            <option value="Completed"
                                {{ old('status') == 'Completed' ? 'selected' : '' }}>

                                Completed

                            </option>

                            <option value="Pending"
                                {{ old('status') == 'Pending' ? 'selected' : '' }}>

                                Pending

                            </option>

                        </select>

                    </div>

                    <!-- FORM BUTTONS -->
                    <div style="display:flex;flex-direction:column;gap:10px;margin-top:10px;">

                        <button type="submit"
                                style="background-color:var(--primary);color:white;border:none;padding:11px;border-radius:8px;font-weight:700;cursor:pointer;">

                            <i class="fa-solid fa-floppy-disk"></i>
                            Save Assignment

                        </button>

                        <button type="button"
                                onclick="backToTableView()"
                                style="background:white;color:var(--text-dark);border:1px solid #CBD5E1;padding:11px;border-radius:8px;font-weight:600;cursor:pointer;">

                            Cancel

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </main>

</div>

<!-- ====================================== -->
<!-- DELETE CONFIRMATION MODAL              -->
<!-- ====================================== -->

<div class="modal-overlay" id="deleteModal">

    <div class="modal-box" style="max-width:400px;">

        <div class="modal-header">

            <span>Confirm Deletion</span>

            <i class="fa-solid fa-xmark"
               id="closeDeleteModalIcon"
               style="cursor:pointer;color:var(--text-muted);"></i>

        </div>

        <p style="font-size:15px;color:var(--text-dark);">
            Are you sure you want to delete this worker assignment entry?
        </p>

        <div class="modal-footer">

            <button type="button"
                    class="btn-cancel"
                    id="cancelDeleteBtn">

                Cancel

            </button>

            <button type="button"
                    class="btn-submit"
                    id="confirmDeleteBtn"
                    style="background-color:#EF4444;">

                Delete

            </button>

        </div>

    </div>

</div>

<!-- JAVASCRIPT FILE -->
<script src="{{ asset('assets/js/admin/worker-assignments.js') }}"></script>

</body>
</html>
