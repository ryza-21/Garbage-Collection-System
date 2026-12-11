
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Garbage Collection System - Notifications</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/notifications.css') }}">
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

        <header class="top-navbar">

            <div class="top-left-section">

                <button class="menu-toggle-btn"
                        id="menuToggleBtn"
                        type="button"
                        aria-label="Open navigation menu"
                        aria-controls="sidebar"
                        aria-expanded="false">

                    <i class="fa-solid fa-bars"></i>

                </button>

                <h1 class="top-nav-title">
                    ADMIN CONTROL CENTER
                </h1>

            </div>

            <div class="top-right-section">

                <div class="global-search-box">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input type="search"
                           id="headerSearchInput"
                           placeholder="Search reports, residents, areas..."
                           aria-label="Search notifications">

                </div>

                   <a href="{{ route('admin.notifications') }}"
                   class="header-notification"
                   style="text-decoration: none; color: inherit; cursor: pointer;">

                    <i class="fa-regular fa-bell"></i>

                    <span class="top-notification-badge">
                        {{ $unreadCount }}
                    </span>

                </a>

                <a href="{{ route('admin.account-settings') }}"
                   class="top-user-profile">

                    <img src="{{ auth()->user()->avatar ?? 'https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg' }}"
                         alt="Admin Profile"
                         class="top-user-avatar">

                    <div class="top-user-info">

                        <span class="top-user-name">
                            Admin System
                        </span>

                        <span class="top-user-id">
                            System Administrator
                        </span>

                    </div>

                </a>

            </div>

        </header>

        <main class="content-area">

            <div class="page-header-group">

                <h1 class="page-title">
                    <span>Notifications</span>
                    <i class="fa-regular fa-bell page-title-bell"></i>
                </h1>

                <p class="page-subtitle">
                    Important updates and collection problem reports requiring attention.
                </p>

            </div>

            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="section-label">
                RESIDENT COLLECTION PROBLEM REPORTS
                ({{ $reports->count() }})
            </div>

            <div class="notifications-list" id="notificationsList">

                @forelse($reports as $report)

                    <div class="notification-card {{ $report->notification_read_at ? 'is-read' : 'is-unread' }}"
                         data-report-id="{{ $report->report_id }}">

                        <div class="status-dot {{ $report->notification_read_at ? 'read' : 'red' }}"></div>

                        <div class="notification-content">

                            <div class="notification-header">

                                <h2 class="notification-title">
                                    New Collection Problem Report
                                </h2>

                                <span class="notification-subhead">
                                    {{ $report->notification_read_at ? 'Previously viewed' : 'New collection problem reported' }}
                                </span>

                            </div>

                            <p class="notification-body">
                                A resident
                                <strong>{{ $report->resident }}</strong>
                                submitted a report about
                                <strong>{{ $report->type }}</strong>
                                in
                                <strong>{{ $report->area }}</strong>.
                            </p>

                            <div class="notification-meta-row">

                                <div class="notification-meta-left">

                                    <span class="notification-meta-item">
                                        Report ID:
                                        <strong>{{ $report->report_id }}</strong>
                                    </span>

                                    <span>|</span>

                                    <span class="notification-meta-item">
                                        Status:
                                        <strong>{{ $report->status }}</strong>
                                    </span>

                                </div>

                                <span class="notification-time">
                                    {{ $report->report_date
                                        ? \Carbon\Carbon::parse($report->report_date)->format('M d, Y')
                                        : 'Date unavailable' }}
                                </span>

                            </div>

                            <div class="notification-buttons">

                                <button type="button"
                                        class="btn-view-report"
                                        data-id="{{ $report->report_id }}"
                                        data-resident="{{ $report->resident }}"
                                        data-summary="{{ $report->type }}"
                                        data-area="{{ $report->area }}"
                                        data-status="{{ $report->status }}"
                                        data-notes="{{ $report->notes }}"
                                        data-date="{{ $report->report_date }}">

                                    <i class="fa-regular fa-eye"></i>
                                    View Report {{ $report->report_id }}

                                </button>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="empty-notifications">

                        <i class="fa-regular fa-bell-slash"></i>

                        <h3>No Notifications Yet</h3>

                        <p>
                            No collection problem reports are currently available in your notification list.
                        </p>

                    </div>

                @endforelse

            </div>

            @if($reports->count() > 0)

                <div class="notification-actions">

                    <form method="POST"
                          action="{{ route('admin.notifications.read-all') }}">
                        @csrf

                        <button type="submit" class="btn-mark-all">
                            <i class="fa-solid fa-check-double"></i>
                            Mark All as Read
                        </button>

                    </form>

                    <form method="POST"
                          action="{{ route('admin.notifications.clear-read') }}"
                          onsubmit="return confirm('Clear all read notifications?')">
                        @csrf

                        <button type="submit" class="btn-clear-all">
                            <i class="fa-regular fa-trash-can"></i>
                            Clear Read Notifications
                        </button>

                    </form>

                </div>

            @endif

        </main>

    </div>

    <div class="modal-overlay"
         id="reportModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalReportTitle">

        <div class="modal-box">

            <div class="modal-header">

                <span id="modalReportTitle">
                    Report Details
                </span>

                <i class="fa-solid fa-xmark"
                   id="closeModalIcon"
                   role="button"
                   tabindex="0"
                   aria-label="Close modal"></i>

            </div>

            <div class="modal-details-grid">

                <div class="modal-detail-row">
                    <span class="modal-detail-label">Report ID</span>
                    <span class="modal-detail-val" id="modalReportId">-</span>
                </div>

                <div class="modal-detail-row">
                    <span class="modal-detail-label">Resident</span>
                    <span class="modal-detail-val" id="modalReportResident">-</span>
                </div>

                <div class="modal-detail-row">
                    <span class="modal-detail-label">Issue Summary</span>
                    <span class="modal-detail-val" id="modalReportSummary">-</span>
                </div>

                <div class="modal-detail-row">
                    <span class="modal-detail-label">Area</span>
                    <span class="modal-detail-val" id="modalReportArea">-</span>
                </div>

                <div class="modal-detail-row">
                    <span class="modal-detail-label">Status</span>
                    <span class="modal-detail-val" id="modalReportStatus">-</span>
                </div>

                <div class="modal-detail-row">
                    <span class="modal-detail-label">Date Reported</span>
                    <span class="modal-detail-val" id="modalReportTime">-</span>
                </div>

                <div class="modal-detail-row">
                    <span class="modal-detail-label">Additional Notes</span>
                    <span class="modal-detail-val" id="modalReportNotes">-</span>
                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn-modal-close"
                        id="btnModalClose">
                    Close
                </button>

            </div>

        </div>

    </div>

    <script src="{{ asset('assets/js/admin/notifications.js') }}"></script>

</body>
</html>
