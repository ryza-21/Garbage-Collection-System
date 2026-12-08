<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - Admin Control Center</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/all-admin.css') }}">
</head>

<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="sidebar">

        <div>
            <div class="sidebar-logo">
                <div class="sidebar-logo-icon">
                    <i class="fa-solid fa-trash-can"></i>
                </div>

                <div class="sidebar-logo-text">
                    Garbage Collection System
                </div>
            </div>

            <div class="profile-card">
                <img
                    src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg"
                    alt="Admin Profile"
                    class="profile-avatar"
                >

                <div class="profile-info">
                    <span class="profile-name">Admin Panel</span>
                    <span class="profile-role">System Administrator</span>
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
                       class="nav-item {{ request()->routeIs('admin.collection-areas') ? 'active' : '' }}">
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

         <form method="POST"
          action="{{ route('logout') }}"
          style="margin: 0; padding: 0; width: 100%;">

        @csrf

        <button type="submit"
                class="profile-card"
                style="margin-bottom: 0; width: 100%; border: none; background: #217B80; cursor: pointer; display: flex; align-items: center; justify-content: space-between; text-align: left; padding: 12px 14px; border-radius: 12px;">

            <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">

                <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg"
                     alt="Admin Profile"
                     class="profile-avatar">

                <div class="profile-info"
                     style="display: flex; flex-direction: column; text-align: left;">

                    <span class="profile-name"
                          style="color: #FFFFFF; font-size: 13.5px; font-weight: 700;">
                        Admin Panel
                    </span>

                    <span class="profile-role"
                          style="color: rgba(255, 255, 255, 0.75); font-size: 11px;">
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

            <!-- Dashboard Statistics -->

            <div class="stats-grid">

                <!-- Today's Collection Areas -->
                <div class="stat-card stat-green">

                    <div class="stat-card-top">
                        <div class="stat-card-heading">
                            <span class="stat-card-label">Today's Collection Areas</span>
                            <span class="stat-card-description">Active Routes</span>
                        </div>

                        <div class="stat-card-icon">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                    </div>

                    <div class="stat-card-num">
                        {{ $stats['active_routes'] ?? 0 }}
                    </div>

                    <div class="stat-card-bottom">
                        <span>Collection Areas</span>
                        <i class="fa-solid fa-arrow-trend-up"></i>
                    </div>

                </div>

                <!-- Active Collection Activities -->
                <div class="stat-card stat-teal">

                    <div class="stat-card-top">
                        <div class="stat-card-heading">
                            <span class="stat-card-label">Active Collection Activities</span>
                            <span class="stat-card-description">Trucks on Route</span>
                        </div>

                        <div class="stat-card-icon">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                    </div>

                    <div class="stat-card-num">
                        {{ $stats['active_activities'] ?? 0 }}
                    </div>

                    <div class="stat-card-bottom">
                        <span>Ongoing Activities</span>
                        <i class="fa-solid fa-truck"></i>
                    </div>

                </div>

                <!-- New Resident Reports -->
                <div class="stat-card stat-orange">

                    <div class="stat-card-top">
                        <div class="stat-card-heading">
                            <span class="stat-card-label">New Resident Reports</span>
                            <span class="stat-card-description">Require Review</span>
                        </div>

                        <div class="stat-card-icon">
                            <i class="fa-solid fa-file-circle-exclamation"></i>
                        </div>
                    </div>

                    <div class="stat-card-num">
                        {{ $stats['new_reports'] ?? 0 }}
                    </div>

                    <div class="stat-card-bottom">
                        <span>New Submissions</span>
                        <i class="fa-solid fa-file-lines"></i>
                    </div>

                </div>

                <!-- Pending Actions -->
                <div class="stat-card stat-red">

                    <div class="stat-card-top">
                        <div class="stat-card-heading">
                            <span class="stat-card-label">Pending Actions</span>
                            <span class="stat-card-description">Pending Resolutions</span>
                        </div>

                        <div class="stat-card-icon">
                            <i class="fa-solid fa-clipboard-list"></i>
                        </div>
                    </div>

                    <div class="stat-card-num">
                        {{ $stats['pending_actions'] ?? 0 }}
                    </div>

                    <div class="stat-card-bottom">
                        <span>Actions to Review</span>
                        <i class="fa-solid fa-clock"></i>
                    </div>

                </div>

            </div>

            <!-- Dashboard Main Content -->

            <div class="dashboard-grid">

                <!-- Collection Routes -->

                <div class="content-card">

                    <h3 class="card-header-title">
                        Today's Collection List
                    </h3>

                    <div class="table-responsive">

                        <table class="collection-table">

                            <thead>
                                <tr>
                                    <th>Area</th>
                                    <th>Route #</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                    <th>Personnel</th>
                                </tr>
                            </thead>

                            <tbody id="collectionTableBody">

                                @forelse($collectionRoutes as $route)

                                    <tr>
                                        <td>{{ $route->area ?? 'N/A' }}</td>

                                        <td>{{ $route->route_number ?? 'N/A' }}</td>

                                        <td>
                                            <span class="status-badge {{ strtolower($route->status ?? 'pending') }}">
                                                {{ $route->status ?? 'Pending' }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $route->progress ?? 0 }}%
                                        </td>

                                        <td>
                                            {{ $route->team ?? 'Not assigned' }}
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="table-empty-state">
                                            No collection routes found.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- Right Side Dashboard Cards -->

                <div class="right-side-stack">

                    <!-- New Resident Reports -->

                    <div class="content-card">

                        <h3 class="card-header-title">
                            New Resident Reports
                        </h3>

                        @forelse($newReports as $report)

                            <div class="report-item">

                                <div>
                                    <div class="report-title">
                                        Report #{{ $report->report_id ?? $report->id }}
                                    </div>

                                    <div class="report-sub">
                                        {{ $report->problem ?? 'No problem specified' }}
                                        •
                                        {{ $report->zone ?? 'No area specified' }}
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    class="btn-review"
                                    data-report-title="{{ 'Report #' . ($report->report_id ?? $report->id) }}"
                                    data-report-problem="{{ $report->problem ?? 'No problem specified' }}"
                                    data-report-zone="{{ $report->zone ?? 'No area specified' }}"
                                    onclick="openReportModal(
                                        this.dataset.reportTitle,
                                        this.dataset.reportProblem,
                                        this.dataset.reportZone
                                    )"
                                >
                                    Review
                                </button>

                            </div>

                        @empty

                            <p class="dashboard-empty-message">
                                No new resident reports found.
                            </p>

                        @endforelse

                    </div>

                    <!-- Recent Updates -->

                    <div class="content-card">

                        <h3 class="card-header-title">
                            Recent Updates
                        </h3>

                        <div class="updates-list">

                            @forelse($systemActivities as $activity)

                                <div class="update-item">

                                    <div class="update-icon">
                                        <i class="fa-solid fa-truck"></i>
                                    </div>

                                    <div>

                                        <div class="update-text">
                                            {{ $activity->message }}
                                        </div>

                                        <div class="update-time">
                                            {{ $activity->occurred_at
                                                ? \Illuminate\Support\Carbon::parse($activity->occurred_at)->diffForHumans()
                                                : 'Date unavailable' }}
                                        </div>

                                    </div>

                                </div>

                            @empty

                                <p class="dashboard-empty-message">
                                    No recent updates available.
                                </p>

                            @endforelse

                        </div>

                    </div>

                </div>

            </div>

        </main>

    </div>

    <!-- Details Modal -->

    <div class="modal-container"
         id="detailsModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalHeaderTitle">

        <div class="modal-box">

            <div class="modal-header">

                <span id="modalHeaderTitle">
                    Item Details
                </span>

                <button
                    type="button"
                    id="closeModalIcon"
                    class="modal-close-icon"
                    aria-label="Close dialog"
                >
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <div class="modal-body" id="modalBodyContent"></div>

            <div class="modal-footer">

                <button type="button" class="btn-modal-close" id="closeModalBtn">
                    Close
                </button>

            </div>

        </div>

    </div>

    <!-- Database Data for JavaScript -->

    <script type="application/json" id="collectionRoutesData">
        {!! json_encode($collectionRoutes ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
    </script>

    <script>
        window.collectionRoutes = JSON.parse(
            document.getElementById('collectionRoutesData').textContent
        );
    </script>

    <script src="{{ asset('assets/js/admin/dashboard.js') }}"></script>

</body>
</html>