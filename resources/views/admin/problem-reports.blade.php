
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Garbage Collection System - Collection Problem Reports</title>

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
<div class="sidebar-overlay" id="sidebarOverlay"></div>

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
            <div style="padding:12px 16px; margin-bottom:16px; background:#D1FAE5; color:#065F46; border-radius:8px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="padding:12px 16px; margin-bottom:16px; background:#FEE2E2; color:#991B1B; border-radius:8px;">
                {{ session('error') }}
            </div>
        @endif

        <h2 class="content-heading">Collection Problem Reports</h2>

        <section class="reports-card"
                 aria-labelledby="reportListTitle"
                 style="background:#FFFFFF; border:1px solid var(--border-color); border-radius:12px; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.02);">

            <div class="card-toolbar"
                 style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">

                <h3 class="card-title"
                    id="reportListTitle"
                    style="color:var(--primary); font-size:20px; font-weight:700;">
                    Report List
                </h3>
            </div>

            <div class="filter-row"
                 style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:20px;">

                <div class="search-input-wrapper"
                     style="position:relative; width:320px;">

                    <i class="fa-solid fa-magnifying-glass"
                       style="position:absolute; top:50%; left:12px; transform:translateY(-50%); color:var(--text-muted); font-size:13px;"></i>

                    <input type="search"
                           id="searchInput"
                           aria-label="Search problem reports"
                           placeholder="Search..."
                           style="width:100%; height:38px; padding:6px 12px 6px 36px; border:1px solid var(--border-color); border-radius:8px; outline:none; font-size:13px; background:#FFFFFF;">
                </div>

                <div class="filter-controls"
                     style="display:flex; align-items:center; gap:10px;">

                    <button class="btn-filter-icon"
                            id="resetFiltersBtn"
                            type="button"
                            style="height:38px; padding:0 14px; border:1px solid var(--border-color); border-radius:8px; background:#F8FAFC; color:var(--text-dark); font-size:13px; font-weight:600; display:flex; align-items:center; gap:6px; cursor:pointer;">

                        <i class="fa-solid fa-sliders"></i>
                        Reset Filters
                    </button>

                    <div style="position:relative;">
                        <select id="statusFilter"
                                class="select-filter"
                                aria-label="Filter by status"
                                style="height:38px; padding:0 28px 0 14px; border:1px solid var(--border-color); border-radius:8px; background:#F8FAFC; color:var(--text-dark); font-size:13px; outline:none; cursor:pointer; appearance:none;">

                            <option value="all">All Statuses</option>
                            <option value="New">New</option>
                            <option value="Under Review">Under Review</option>
                            <option value="Under Verification">Under Verification</option>
                            <option value="Resolved">Resolved</option>
                            <option value="Closed">Closed</option>
                            <option value="Escalated">Escalated</option>

                        </select>

                        <i class="fa-solid fa-chevron-down"
                           style="position:absolute; right:10px; top:50%; transform:translateY(-50%); font-size:11px; color:var(--text-muted); pointer-events:none;"></i>
                    </div>

                    {{-- DYNAMIC BARANGAY FILTER --}}
                    <div style="position:relative;">
                        <select id="areaFilter"
                                class="select-filter"
                                aria-label="Filter by Barangay"
                                style="height:38px; padding:0 28px 0 14px; border:1px solid var(--border-color); border-radius:8px; background:#F8FAFC; color:var(--text-dark); font-size:13px; outline:none; cursor:pointer; appearance:none;">

                            <option value="all">All Barangays</option>

                            @foreach($barangays as $barangay)
                                <option value="{{ $barangay->barangay_name }}">
                                    {{ $barangay->barangay_name }}
                                </option>
                            @endforeach

                        </select>

                        <i class="fa-solid fa-chevron-down"
                           style="position:absolute; right:10px; top:50%; transform:translateY(-50%); font-size:11px; color:var(--text-muted); pointer-events:none;"></i>
                    </div>

                </div>
            </div>

            <div class="table-responsive">
                <table class="data-table"
                       style="width:100%; border-collapse:collapse; text-align:left; font-size:13px;">

                    <thead>
                        <tr>
                            <th scope="col">Report ID</th>
                            <th scope="col">Report Date</th>
                            <th scope="col">Resident</th>
                            <th scope="col">Barangay</th>
                            <th scope="col">Report Type</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>

                    <tbody id="reportsTableBody"></tbody>

                </table>
            </div>

            <div id="noReportsMessage"
                 style="display:none; text-align:center; padding:24px; color:var(--text-muted);">
                No problem reports found.
            </div>

        </section>

    </main>
</div>

{{-- REPORT DETAILS MODAL --}}
<div class="modal-container"
     id="detailsModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modalReportTitle">

    <div class="modal-box">

        <div class="modal-header">
            <span id="modalReportTitle">Report Details</span>

            <button type="button"
                    class="modal-close-icon"
                    id="closeModalIcon"
                    aria-label="Close report details">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="modal-body" id="modalReportContent"></div>

        <div class="modal-footer">
            <button type="button" class="btn-cancel" id="closeModalBtn">
                Close
            </button>
        </div>
    </div>
</div>

{{-- DATABASE RECORDS FOR JAVASCRIPT --}}
<script type="application/json" id="problemReportsData">@json($reports)</script>

{{-- DYNAMIC BARANGAY DATA FOR JAVASCRIPT --}}
<script type="application/json" id="barangaysData">@json($barangays->pluck('barangay_name'))</script>

<script src="{{ asset('assets/js/admin/problem-reports.js') }}"></script>

</body>
</html>
