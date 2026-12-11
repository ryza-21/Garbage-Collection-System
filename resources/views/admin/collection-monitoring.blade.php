
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Garbage Collection System - Collection Monitoring</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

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

<!-- =====================================================
     MAIN WRAPPER
===================================================== -->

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
    <!-- =================================================
         MAIN CONTENT
    ================================================== -->

    <main class="content-area">

        <!-- SESSION SUCCESS -->

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        <!-- SESSION ERROR -->

        @if(session('error'))

            <div class="alert alert-danger">
                {{ session('error') }}
            </div>

        @endif

        <!-- VALIDATION ERRORS -->

        @if($errors->any())

            <div class="alert alert-danger">

                <strong>Please check the following:</strong>

                <ul>

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <!-- =================================================
             COLLECTION MONITORING TABLE
        ================================================== -->

        <div id="mainTableView">

            <h2 class="section-header-title">
                Collection Monitoring
            </h2>

            <div class="content-card">

                <div class="card-top-bar">

                    <h3 class="card-title">
                        <i class="fa-solid fa-clipboard-list"></i>
                        Collection Activity List
                    </h3>

                </div>

                <!-- SEARCH AND FILTERS -->

                <div class="toolbar">

                    <div class="toolbar-search">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input type="text"
                               id="searchInput"
                               placeholder="Search activity, route, or worker...">

                    </div>

                    <div class="toolbar-controls">

                        <select class="filter-select"
                                id="statusFilter">

                            <option value="all">All Status</option>
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                            <option value="Delayed">Delayed</option>

                        </select>

                        <select class="filter-select"
                                id="dateFilter">

                            <option value="all">All Dates</option>
                            <option value="today">Today</option>
                            <option value="week">This Week</option>

                        </select>

                    </div>

                </div>

                <!-- TABLE -->

                <div class="table-responsive">

                    <table class="monitoring-table">

                        <thead>

                            <tr>
                                <th>Activity ID</th>
                                <th>Area / Route</th>
                                <th>Assigned Worker</th>
                                <th>Collection Date</th>
                                <th>Shift</th>
                                <th>Collection Status</th>
                                <th>Collection Outcome</th>
                                <th>Remarks</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody id="tableBody">

                            @forelse($monitoringData as $row)

                                @php

                                    $status = $row->collection_status ?: 'Pending';

                                    $outcome = $row->collection_outcome ?: 'Not Started';

                                    // Use the actual scheduled collection date.
                                    // Do not use created_at as a fallback.

                                    $collectionDate = $row->collection_date
                                        ? \Carbon\Carbon::parse($row->collection_date)->format('Y-m-d')
                                        : '';

                                    $displayDate = $row->collection_date
                                        ? \Carbon\Carbon::parse($row->collection_date)->format('M d, Y')
                                        : 'Not specified';

                                    $shift = $row->assignment_details ?: 'Not specified';

                                    $statusClass = match($status) {
                                        'Completed' => 'completed',
                                        'In Progress' => 'in-progress',
                                        'Delayed' => 'delayed',
                                        default => 'pending',
                                    };

                                    $outcomeClass = match($outcome) {
                                        'Fully Collected',
                                        'Successfully Collected' => 'text-outcome-green',

                                        'Partially Collected' => 'text-outcome-orange',

                                        default => 'badge-outcome-red',
                                    };

                                @endphp

                                <tr class="monitoring-row"

                                    data-id="{{ $row->activity_id }}"

                                    data-area="{{ $row->area_route }}"

                                    data-worker="{{ $row->assigned_worker }}"

                                    data-date="{{ $collectionDate }}"

                                    data-shift="{{ $shift }}"

                                    data-status="{{ $status }}"

                                    data-outcome="{{ $outcome }}"

                                    data-remarks="{{ $row->remarks }}"

                                    data-update-url="{{ route('admin.collection-monitoring.update', ['monitoring' => $row->id]) }}">

                                    <td>
                                        <strong>
                                            {{ $row->activity_id }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $row->area_route ?: 'Not specified' }}
                                    </td>

                                    <td>
                                        {{ $row->assigned_worker ?: 'Not assigned' }}
                                    </td>

                                    <td>
                                        {{ $displayDate }}
                                    </td>

                                    <td>
                                        {{ $shift }}
                                    </td>

                                    <td>

                                        <span class="badge-status {{ $statusClass }}">
                                            {{ $status }}
                                        </span>

                                    </td>

                                    <td>

                                        <span class="{{ $outcomeClass }}">
                                            {{ $outcome }}
                                        </span>

                                    </td>

                                    <td>
                                        {{ $row->remarks ?: 'No remarks' }}
                                    </td>

                                    <td>

                                        <button type="button"
                                                class="btn-details">

                                            <i class="fa-regular fa-eye"></i>
                                            Details

                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr id="noMatchingActivities">

                                    <td colspan="9"
                                        class="empty-monitoring-row">

                                        <i class="fa-solid fa-clipboard-list"
                                           style="font-size: 30px; display: block; margin-bottom: 12px; color: #a0aaa7;">
                                        </i>

                                        <strong>No collection activities found.</strong>

                                        <p style="margin-top: 7px;">
                                            Create a Worker Assignment first to automatically generate a monitoring record.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </main>

</div>

<!-- =====================================================
     ENHANCED COLLECTION MONITORING MODAL
===================================================== -->

<div class="modal-container"
     id="detailsModal"
     aria-hidden="true">

    <div class="modal-box monitoring-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalTitle">

        <!-- MODAL HEADER -->

        <div class="monitoring-modal-header">

            <div class="modal-heading">

                <div class="modal-heading-icon">

                    <i class="fa-solid fa-clipboard-check"></i>

                </div>

               <div class="modal-heading-text">

    <h2 id="modalTitle">
        Collection Activity Details
    </h2>

    <p>
        Review assignment information and update collection progress.
    </p>

</div>
            </div>

            <button type="button"
                    id="closeDetailsIcon"
                    class="modal-close-icon"
                    aria-label="Close modal">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

        <!-- DYNAMIC MODAL CONTENT -->

        <div class="monitoring-modal-body"
             id="modalDetailsContent">

        </div>

    </div>

</div>

<!-- JAVASCRIPT -->

<script src="{{ asset('assets/js/admin/collection-monitoring.js') }}" defer></script>

</body>
</html>
