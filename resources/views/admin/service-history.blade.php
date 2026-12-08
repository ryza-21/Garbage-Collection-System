
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Garbage Collection System - Service History</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/all-admin.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        body {
            background: #EEF2F3;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            color: #334155;
        }

        .nav-item,
        .header-notification,
        .header-user {
            text-decoration: none;
        }

        .header-notification,
        .header-user {
            color: inherit;
            cursor: pointer;
        }

        /* PAGE INTRO */
        .history-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .history-heading h2 {
            color: #183B3B;
            font-size: 22px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .history-heading p {
            color: #718096;
            font-size: 13px;
            margin: 0;
        }

        .analytics-period {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #64748B;
            font-size: 12px;
            font-weight: 600;
        }

        /* SUMMARY CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: #FFFFFF;
            border: 1px solid #E5EDEF;
            border-radius: 13px;
            padding: 18px;
            min-width: 0;
            box-shadow: 0 3px 12px rgba(15, 55, 55, .035);
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(15, 55, 55, .08);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 13px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            font-size: 17px;
        }

        .stat-icon.teal {
            background: #E2F3F0;
            color: #16806F;
        }

        .stat-icon.green {
            background: #E6F6EC;
            color: #23945A;
        }

        .stat-icon.orange {
            background: #FFF1DE;
            color: #D97706;
        }

        .stat-icon.blue {
            background: #E7F0FF;
            color: #3675C8;
        }

        .stat-icon.red {
            background: #FDEAEA;
            color: #D9534F;
        }

        .stat-icon.purple {
            background: #F1EAFE;
            color: #8055C7;
        }

        .stat-label {
            font-size: 12px;
            color: #718096;
            font-weight: 600;
        }

        .stat-value {
            color: #183B3B;
            font-size: 27px;
            font-weight: 800;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .stat-note {
            font-size: 11px;
            color: #94A3B8;
            margin-top: 7px;
        }

        /* SECTION HEADINGS */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .section-heading h3 {
            margin: 0;
            font-size: 15px;
            color: #183B3B;
            font-weight: 800;
        }

        .section-heading p {
            margin: 4px 0 0;
            font-size: 11px;
            color: #94A3B8;
        }

        .analytics-section {
            margin-bottom: 22px;
        }

        /* CHART LAYOUT */
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .chart-card {
            background: #FFFFFF;
            border: 1px solid #E5EDEF;
            border-radius: 13px;
            padding: 18px;
            min-width: 0;
            box-shadow: 0 3px 12px rgba(15, 55, 55, .035);
        }

        .chart-card.full {
            grid-column: 1 / -1;
        }

        .chart-container {
            width: 100%;
            height: 270px;
            position: relative;
        }

        .chart-container.doughnut {
            height: 260px;
            max-width: 440px;
            margin: 0 auto;
        }

        .chart-empty {
            display: none;
            min-height: 210px;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            color: #94A3B8;
            font-size: 12px;
            gap: 9px;
        }

        .chart-empty i {
            font-size: 30px;
            color: #CBD5E1;
        }

        /* PERFORMANCE SUMMARY */
        .insights-card {
            background: #FFFFFF;
            border: 1px solid #E5EDEF;
            border-radius: 13px;
            padding: 19px;
            margin-bottom: 22px;
        }

        .insights-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
        }

        .insight-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            background: #F8FAFC;
            border: 1px solid #EDF1F3;
            border-radius: 10px;
            padding: 13px;
            min-width: 0;
        }

        .insight-item i {
            margin-top: 2px;
            color: #16806F;
            font-size: 14px;
        }

        .insight-item.warning i {
            color: #D97706;
        }

        .insight-item.danger i {
            color: #D9534F;
        }

        .insight-item span {
            font-size: 12px;
            color: #475569;
            line-height: 1.6;
        }

        .insights-empty {
            color: #94A3B8;
            font-size: 12px;
            padding: 15px 0;
        }

        /* FILTERS */
        .filter-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 13px;
            margin-bottom: 17px;
        }

        .filter-group {
            min-width: 0;
        }

        .filter-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 7px;
        }

        .filter-input-wrapper,
        .filter-select-wrapper {
            position: relative;
        }

        .filter-input-wrapper input,
        .filter-select-wrapper select,
        .filter-select-wrapper input {
            width: 100%;
            height: 42px;
            background: #FFFFFF;
            border: 1px solid #DCE5E8;
            border-radius: 8px;
            padding: 0 12px;
            color: #334155;
            font-size: 12px;
            outline: none;
        }

        .filter-input-wrapper input {
            padding-left: 35px;
        }

        .filter-input-wrapper i,
        .filter-select-wrapper .left-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: 12px;
        }

        .filter-select-wrapper select:focus,
        .filter-input-wrapper input:focus {
            border-color: #217B80;
            box-shadow: 0 0 0 3px rgba(33, 123, 128, .08);
        }

        .custom-date-row {
            display: none;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin: -3px 0 17px;
            background: #FFFFFF;
            padding: 13px;
            border-radius: 9px;
            border: 1px solid #E5EDEF;
        }

        .custom-date-row.active {
            display: grid;
        }

        .custom-date-row label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .custom-date-row input {
            width: 100%;
            height: 38px;
            border: 1px solid #DCE5E8;
            border-radius: 7px;
            padding: 0 9px;
        }

        /* TABLE */
        .table-card {
            background: #FFFFFF;
            border-radius: 13px;
            border: 1px solid #E5EDEF;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(15, 55, 55, .035);
        }

        .table-card-heading {
            padding: 18px 19px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            border-bottom: 1px solid #EDF1F3;
        }

        .table-card-heading h3 {
            font-size: 15px;
            font-weight: 800;
            color: #183B3B;
            margin: 0;
        }

        .table-card-heading p {
            font-size: 11px;
            color: #94A3B8;
            margin: 4px 0 0;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        .data-table th {
            background: #F7FAFA;
            color: #64748B;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .4px;
            font-weight: 800;
            text-align: left;
            padding: 14px 16px;
            white-space: nowrap;
        }

        .data-table td {
            border-top: 1px solid #EDF1F3;
            padding: 14px 16px;
            font-size: 11px;
            color: #475569;
            vertical-align: middle;
        }

        .table-row-hover:hover {
            background: #F8FAFC;
        }

        .record-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-activity {
            background: #E4F5EB;
            color: #278251;
        }

        .badge-worker {
            background: #E7F0FF;
            color: #2B70B7;
        }

        .badge-alert {
            background: #FFF1DE;
            color: #B96A08;
        }

        .badge-problem {
            background: #FDEAEA;
            color: #C74747;
        }

        .badge-action {
            background: #EEF0F2;
            color: #64748B;
        }

        .btn-view-details {
            border: none;
            border-radius: 7px;
            background: #E6F3F1;
            color: #176D68;
            padding: 8px 11px;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-view-details:hover {
            background: #D2EAE6;
        }

        .table-footer {
            padding: 14px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            border-top: 1px solid #EDF1F3;
        }

        .footer-entries-text {
            color: #94A3B8;
            font-size: 11px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .pagination-btn {
            border: 1px solid #DCE5E8;
            background: #FFFFFF;
            border-radius: 6px;
            padding: 7px 11px;
            font-size: 10px;
            color: #64748B;
            cursor: pointer;
        }

        .pagination-btn.active {
            background: #217B80;
            border-color: #217B80;
            color: #FFFFFF;
        }

        .pagination-btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        /* MODAL */
        .modal-container {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(15, 23, 42, .55);
            align-items: center;
            justify-content: center;
            padding: 15px;
        }

        .modal-container.active {
            display: flex;
        }

        .modal-box {
            width: 100%;
            max-width: 560px;
            max-height: calc(100vh - 30px);
            overflow-y: auto;
            background: #FFFFFF;
            border-radius: 13px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 17px 20px;
            border-bottom: 1px solid #EDF1F3;
            color: #183B3B;
            font-size: 15px;
            font-weight: 800;
        }

        .modal-body {
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .detail-item {
            background: #F8FAFC;
            border: 1px solid #EDF1F3;
            padding: 12px;
            border-radius: 8px;
            overflow-wrap: anywhere;
        }

        .detail-item strong {
            color: #64748B;
            font-size: 10px;
            display: block;
            margin-bottom: 6px;
        }

        .detail-item p {
            color: #334155;
            font-size: 12px;
            margin: 0;
            line-height: 1.5;
        }

        .modal-footer {
            padding: 13px 20px;
            display: flex;
            justify-content: flex-end;
            border-top: 1px solid #EDF1F3;
        }

        .btn-modal-close {
            border: none;
            background: #217B80;
            color: #FFFFFF;
            padding: 9px 19px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .chart-grid {
                grid-template-columns: 1fr;
            }

            .chart-card.full {
                grid-column: auto;
            }

            .insights-list {
                grid-template-columns: 1fr;
            }

            .chart-container {
                height: 230px;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 9px;
            }

            .stat-card {
                padding: 12px;
            }

            .stat-value {
                font-size: 22px;
            }

            .stat-label {
                font-size: 10px;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .modal-body {
                grid-template-columns: 1fr;
            }

            .custom-date-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 1024px) {
            .sidebar-mobile {
                transform: translateX(-100%);
                transition: transform .3s ease-in-out;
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
            <div class="sidebar-logo-text">Garbage Collection System</div>
        </div>

        <div class="profile-card">
            <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg"
                 alt="Admin Profile" class="profile-avatar">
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

    <form method="POST" action="{{ route('logout') }}"
          style="margin:0;padding:0;width:100%;">
        @csrf
        <button type="submit" class="profile-card"
                style="margin-bottom:0;width:100%;border:none;background:#217B80;cursor:pointer;display:flex;align-items:center;justify-content:space-between;text-align:left;padding:12px 14px;border-radius:12px;">
            <div style="display:flex;align-items:center;gap:12px;min-width:0;">
                <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg"
                     alt="Admin Profile" class="profile-avatar">
                <div class="profile-info" style="display:flex;flex-direction:column;text-align:left;">
                    <span class="profile-name" style="color:#FFFFFF;font-size:13.5px;font-weight:700;">Admin Panel</span>
                    <span class="profile-role" style="color:rgba(255,255,255,.75);font-size:11px;">System Administrator</span>
                </div>
            </div>
            <div style="color:#FFFFFF;font-size:15px;padding-right:4px;">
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

        <div class="history-heading">
            <div>
                <h2>Service History & Analytics</h2>
                <p>Monitor collection performance, service activities, and reported issues.</p>
            </div>
            <div class="analytics-period">
                <i class="fa-regular fa-calendar"></i>
                <span id="selectedPeriodLabel">All available records</span>
            </div>
        </div>

        <!-- SUMMARY CARDS -->
        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Collection Activities</span>
                    <div class="stat-icon teal"><i class="fa-solid fa-truck"></i></div>
                </div>
                <div class="stat-value" id="totalActivities">0</div>
                <div class="stat-note">Recorded collection monitoring activities</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Successfully Completed</span>
                    <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
                </div>
                <div class="stat-value" id="completedActivities">0</div>
                <div class="stat-note">Successfully collected or fully collected</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Delayed Collections</span>
                    <div class="stat-icon orange"><i class="fa-solid fa-clock"></i></div>
                </div>
                <div class="stat-value" id="delayedActivities">0</div>
                <div class="stat-note">Activities marked as delayed</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Pending / In Progress</span>
                    <div class="stat-icon blue"><i class="fa-solid fa-spinner"></i></div>
                </div>
                <div class="stat-value" id="pendingActivities">0</div>
                <div class="stat-note">Activities not yet completed</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Problem Reports</span>
                    <div class="stat-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div>
                </div>
                <div class="stat-value" id="totalProblems">0</div>
                <div class="stat-note">Submitted collection problem reports</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Resolved Problem Reports</span>
                    <div class="stat-icon purple"><i class="fa-solid fa-clipboard-check"></i></div>
                </div>
                <div class="stat-value" id="resolvedProblems">0</div>
                <div class="stat-note">Reports marked as resolved</div>
            </div>

        </section>

        <!-- CHARTS -->
        <section class="analytics-section">

            <div class="section-heading">
                <div>
                    <h3>Operational Analytics</h3>
                    <p>Charts update automatically when filters change.</p>
                </div>
            </div>

            <div class="chart-grid">

                <div class="chart-card">
                    <div class="section-heading">
                        <div>
                            <h3>Collection Performance Overview</h3>
                            <p>Distribution by monitoring status</p>
                        </div>
                    </div>
                    <div class="chart-container doughnut" id="performanceChartContainer">
                        <canvas id="performanceChart"></canvas>
                    </div>
                    <div class="chart-empty" id="performanceChartEmpty">
                        <i class="fa-solid fa-chart-pie"></i>
                        No collection performance data available.
                    </div>
                </div>

                <div class="chart-card">
                    <div class="section-heading">
                        <div>
                            <h3>Collection Activity Trends</h3>
                            <p>Activities recorded over time</p>
                        </div>
                    </div>
                    <div class="chart-container" id="trendChartContainer">
                        <canvas id="trendChart"></canvas>
                    </div>
                    <div class="chart-empty" id="trendChartEmpty">
                        <i class="fa-solid fa-chart-line"></i>
                        No trend data available.
                    </div>
                </div>

                <div class="chart-card full">
                    <div class="section-heading">
                        <div>
                            <h3>Collection Performance by Area</h3>
                            <p>Compare completed, delayed, and total activities</p>
                        </div>
                    </div>
                    <div class="chart-container" id="areaChartContainer">
                        <canvas id="areaChart"></canvas>
                    </div>
                    <div class="chart-empty" id="areaChartEmpty">
                        <i class="fa-solid fa-chart-column"></i>
                        No area performance data available.
                    </div>
                </div>

                <div class="chart-card">
                    <div class="section-heading">
                        <div>
                            <h3>Problem Reports by Category</h3>
                            <p>Reported collection issues</p>
                        </div>
                    </div>
                    <div class="chart-container" id="problemChartContainer">
                        <canvas id="problemChart"></canvas>
                    </div>
                    <div class="chart-empty" id="problemChartEmpty">
                        <i class="fa-solid fa-chart-bar"></i>
                        No problem report data available.
                    </div>
                </div>

                <div class="chart-card">
                    <div class="section-heading">
                        <div>
                            <h3>Service Activity Breakdown</h3>
                            <p>Historical record distribution</p>
                        </div>
                    </div>
                    <div class="chart-container" id="breakdownChartContainer">
                        <canvas id="breakdownChart"></canvas>
                    </div>
                    <div class="chart-empty" id="breakdownChartEmpty">
                        <i class="fa-solid fa-chart-pie"></i>
                        No service history data available.
                    </div>
                </div>

            </div>
        </section>

        <!-- INSIGHTS -->
        <section class="insights-card">
            <div class="section-heading">
                <div>
                    <h3><i class="fa-solid fa-lightbulb" style="color:#D99A26;margin-right:7px;"></i>Service Performance Summary</h3>
                    <p>Automatically generated from the selected records.</p>
                </div>
            </div>

            <div class="insights-list" id="insightsList">
                <div class="insights-empty">Analytics insights will appear when data is available.</div>
            </div>
        </section>

        <!-- FILTERS -->
        <div class="section-heading">
            <div>
                <h3>Historical Service Records</h3>
                <p>Search, filter, and inspect recorded system activities.</p>
            </div>
        </div>

        <div class="filter-grid">

            <div class="filter-group">
                <label class="filter-label" for="searchInput">Search</label>
                <div class="filter-input-wrapper">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="searchInput"
                           placeholder="Search records or activities...">
                </div>
            </div>

            <div class="filter-group">
                <label class="filter-label" for="dateRangeFilter">Date Range</label>
                <div class="filter-select-wrapper">
                    <select id="dateRangeFilter">
                        <option value="all">All Records</option>
                        <option value="today">Today</option>
                        <option value="week">This Week</option>
                        <option value="month">This Month</option>
                        <option value="year">This Year</option>
                        <option value="custom">Custom Date Range</option>
                    </select>
                </div>
            </div>

            <div class="filter-group">
                <label class="filter-label" for="recordTypeFilter">Record Type</label>
                <div class="filter-select-wrapper">
                    <select id="recordTypeFilter">
                        <option value="all">All Record Types</option>
                        <option value="Collection Activity">Collection Activity</option>
                        <option value="Worker Assignment">Worker Assignment</option>
                        <option value="Alert Sent">Alert Sent</option>
                        <option value="Problem Report">Problem Report</option>
                        <option value="Action Taken">Action Taken</option>
                    </select>
                </div>
            </div>

            <div class="filter-group">
                <label class="filter-label" for="areaFilter">Area / Route</label>
                <div class="filter-select-wrapper">
                    <select id="areaFilter">
                        <option value="all">All Areas</option>
                        @foreach(($areaOptions ?? []) as $area)
                            <option value="{{ $area }}">{{ $area }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

        </div>

        <div class="custom-date-row" id="customDateRow">
            <div>
                <label for="customStartDate">Start Date</label>
                <input type="date" id="customStartDate">
            </div>
            <div>
                <label for="customEndDate">End Date</label>
                <input type="date" id="customEndDate">
            </div>
        </div>

        <!-- HISTORY TABLE -->
        <div class="table-card">

            <div class="table-card-heading">
                <div>
                    <h3>Service History Records</h3>
                    <p>Complete historical activity log</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>Record Type</th>
                            <th>Summary / Description</th>
                            <th>Related ID</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody id="historyTableBody">
                        <tr>
                            <td colspan="5" style="text-align:center;padding:25px;">
                                Loading service history...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="footer-entries-text" id="entriesText">Showing 0 records</div>
                <div class="pagination">
                    <button class="pagination-btn" id="previousPage" type="button" disabled>Previous</button>
                    <button class="pagination-btn active" id="currentPage" type="button">1</button>
                    <button class="pagination-btn" id="nextPage" type="button" disabled>Next</button>
                </div>
            </div>

        </div>

    </main>
</div>

<!-- DETAILS MODAL -->
<div class="modal-container" id="detailsModal"
     role="dialog" aria-modal="true" aria-labelledby="modalTitle">

    <div class="modal-box">

        <div class="modal-header">
            <span id="modalTitle">Service History Detail</span>

            <button type="button" id="closeModalIcon"
                    aria-label="Close details"
                    style="cursor:pointer;color:#64748B;background:none;border:0;font-size:18px;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="modal-body" id="modalContent"></div>

        <div class="modal-footer">
            <button type="button" class="btn-modal-close" id="closeModalBtn">Close</button>
        </div>

    </div>
</div>

<!-- One data element only -->
<script type="application/json" id="serviceHistoryData">
    @json($historyRecords ?? [])
</script>

<script type="application/json" id="serviceAnalyticsData">
    @json($analytics ?? [])
</script>

<script src="{{ asset('assets/js/admin/service-history.js') }}" defer></script>

</body>
</html>
