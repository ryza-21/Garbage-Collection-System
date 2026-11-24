
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - Service History</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/all-admin.css') }}">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: #EEF2F3;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            color: #334155;
        }

        .badge-activity {
            background-color: #3b8b68;
            color: white;
        }

        .badge-worker {
            background-color: #2b82c5;
            color: white;
        }

        .badge-alert {
            background-color: #d97706;
            color: white;
        }

        .badge-problem {
            background-color: #d9534f;
            color: white;
        }

        .badge-action {
            background-color: #6c757d;
            color: white;
        }

        .table-row-hover:hover {
            background-color: #f8fafc;
        }

        .nav-item {
            text-decoration: none;
        }

        .header-notification,
        .header-user {
            text-decoration: none;
            color: inherit;
            cursor: pointer;
        }

        @media (max-width: 1024px) {
            .sidebar-mobile {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }

            .sidebar-mobile.open {
                transform: translateX(0);
            }
        }
    </style>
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
            <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg"
                 alt="Admin Profile"
                 class="profile-avatar">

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
          style="margin:0; padding:0; width:100%;">

        @csrf

        <button type="submit"
                class="profile-card"
                style="margin-bottom:0; width:100%; border:none; background:#217B80; cursor:pointer; display:flex; align-items:center; justify-content:space-between; text-align:left; padding:12px 14px; border-radius:12px;">

            <div style="display:flex; align-items:center; gap:12px; min-width:0;">

                <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg"
                     alt="Admin Profile"
                     class="profile-avatar">

                <div class="profile-info"
                     style="display:flex; flex-direction:column; text-align:left;">

                    <span class="profile-name"
                          style="color:#FFFFFF; font-size:13.5px; font-weight:700;">
                        Admin Panel
                    </span>

                    <span class="profile-role"
                          style="color:rgba(255,255,255,0.75); font-size:11px;">
                        System Administrator
                    </span>

                </div>
            </div>

            <div style="color:#FFFFFF; font-size:15px; padding-right:4px;">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </div>

        </button>
    </form>

</aside>

<div class="main-wrapper">

    <header class="top-header">

        <div class="top-header-left">

            <button class="menu-toggle-btn"
                    id="menuToggleBtn"
                    type="button"
                    aria-label="Open navigation">
                <i class="fa-solid fa-bars"></i>
            </button>

            <h1 class="page-title-main">
                Garbage Collection System
            </h1>

        </div>

        <div class="top-header-right">

            <div class="header-search">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input type="text"
                       id="globalSearch"
                       placeholder="Search records, routes, personnel...">
            </div>

            <a href="{{ route('admin.notifications') }}"
               class="header-notification">

                <i class="fa-regular fa-bell"></i>

                <span class="header-notification-badge">
                    5 New
                </span>

            </a>

           <a href="{{ route('admin.account-settings') }}"
              class="header-user">

                <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg"
                     alt="Admin System">

                <div class="header-user-info">
                    <span class="header-user-name">
                        Admin System
                    </span>

                    <span class="header-user-role">
                        ID: #ADM-009 • Root Level
                    </span>
                </div>

            </a>

        </div>

    </header>

    <main class="content-area">

        <div class="filter-grid">

            <div class="filter-group">
                <label class="filter-label" for="searchInput">
                    Search
                </label>

                <div class="filter-input-wrapper">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input type="text"
                           id="searchInput"
                           placeholder="Search records or activities...">
                </div>
            </div>

            <div class="filter-group">
                <label class="filter-label" for="dateRangeFilter">
                    Date Range
                </label>

                <div class="filter-select-wrapper">
                    <i class="fa-regular fa-calendar left-icon"></i>

                    <select id="dateRangeFilter">
                        <option value="all">All Records</option>
                        <option value="month">This Month</option>
                        <option value="week">This Week</option>
                    </select>

                    <i class="fa-solid fa-chevron-down right-icon"></i>
                </div>
            </div>

            <div class="filter-group">
                <label class="filter-label" for="recordTypeFilter">
                    Record Type
                </label>

                <div class="filter-select-wrapper">
                    <select id="recordTypeFilter">
                        <option value="all">All Record Types</option>
                        <option value="Collection Activity">Collection Activity</option>
                        <option value="Worker Assignment">Worker Assignment</option>
                        <option value="Alert Sent">Alert Sent</option>
                        <option value="Problem Report">Problem Report</option>
                        <option value="Action Taken">Action Taken</option>
                    </select>

                    <i class="fa-solid fa-chevron-down right-icon"></i>
                </div>
            </div>

            <div class="filter-group">
                <label class="filter-label" for="areaFilter">
                    Area/Route
                </label>

                <div class="filter-select-wrapper">
                    <i class="fa-solid fa-location-dot left-icon"></i>

                    <select id="areaFilter">
                        <option value="all">All Areas</option>
                        <option value="Zone 1-A">Zone 1-A</option>
                        <option value="Zone 2-B">Zone 2-B</option>
                        <option value="Zone 3-C">Zone 3-C</option>
                    </select>

                    <i class="fa-solid fa-chevron-down right-icon"></i>
                </div>
            </div>

        </div>

        <div class="table-card">

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>Record Type</th>
                            <th>Summary/Description</th>
                            <th>Related ID</th>
                            <th>Details</th>
                        </tr>
                    </thead>

                    <tbody id="historyTableBody"></tbody>

                </table>

            </div>

            <div class="table-footer">

                <div class="footer-entries-text" id="entriesText">
                    Showing 0 records
                </div>

                <div class="pagination">

                    <button class="pagination-btn"
                            id="previousPage"
                            type="button"
                            disabled>
                        Previous
                    </button>

                    <button class="pagination-btn active"
                            id="currentPage"
                            type="button">
                        1
                    </button>

                    <button class="pagination-btn"
                            id="nextPage"
                            type="button"
                            disabled>
                        Next
                    </button>

                </div>

            </div>

        </div>

    </main>

</div>

<div class="modal-container"
     id="detailsModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modalTitle">

    <div class="modal-box">

        <div class="modal-header">

            <span id="modalTitle">
                Service History Detail
            </span>

            <button type="button"
                    id="closeModalIcon"
                    aria-label="Close details"
                    style="cursor:pointer; color:#64748B; background:none; border:0; font-size:18px;">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

        <div class="modal-body" id="modalContent"></div>

        <div class="modal-footer">
            <button type="button"
                    class="btn-modal-close"
                    id="closeModalBtn">
                Close
            </button>
        </div>

    </div>

</div>

<script type="application/json" id="serviceHistoryData">
    @json($historyRecords)
</script>
<script type="application/json" id="serviceHistoryData">@json($historyRecords)</script>
<script src="{{ asset('assets/js/admin/service-history.js') }}"></script>
</body>
</html>
