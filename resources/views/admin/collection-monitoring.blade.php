
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - Collection Monitoring</title>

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
            <div class="sidebar-logo-text">Garbage Collection System</div>
        </div>

        <div class="profile-card">
            <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg" alt="Admin Profile" class="profile-avatar">
            <div class="profile-info">
                <span class="profile-name">Admin Panel</span>
                <span class="profile-role">System Administrator</span>
            </div>
        </div>

        <div class="nav-label">NAVIGATION</div>

        <ul class="nav-list">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-solid fa-border-all"></i>
                        <span>Dashboard</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.collection-areas') }}" class="nav-item {{ request()->routeIs('admin.collection-areas') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span>Collection Areas</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.worker-assignments') }}" class="nav-item {{ request()->routeIs('admin.worker-assignments') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-solid fa-user-group"></i>
                        <span>Worker Assignments</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.collection-monitoring') }}" class="nav-item {{ request()->routeIs('admin.collection-monitoring') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-regular fa-eye"></i>
                        <span>Collection Monitoring</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.collection-alerts') }}" class="nav-item {{ request()->routeIs('admin.collection-alerts') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-regular fa-bell"></i>
                        <span>Collection Alerts</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.problem-reports') }}" class="nav-item {{ request()->routeIs('admin.problem-reports') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-regular fa-flag"></i>
                        <span>Collection Problem Reports</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.action-resolution') }}" class="nav-item {{ request()->routeIs('admin.action-resolution') ? 'active' : '' }}">
                    <div class="nav-item-left">
                        <i class="fa-regular fa-file-lines"></i>
                        <span>Report Action Resolution</span>
                    </div>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.service-history') }}" class="nav-item {{ request()->routeIs('admin.service-history') ? 'active' : '' }}">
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

        <button type="submit" class="profile-card"
            style="margin-bottom: 0; width: 100%; border: none; background: #217B80; cursor: pointer; display: flex; align-items: center; justify-content: space-between; text-align: left; padding: 12px 14px; border-radius: 12px; transition: background 0.2s;"
            title="Click to Logout">

            <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg" alt="Admin Profile" class="profile-avatar">

                <div class="profile-info" style="display: flex; flex-direction: column; text-align: left;">
                    <span class="profile-name" style="color: #FFFFFF; font-size: 13.5px; font-weight: 700;">Admin Panel</span>
                    <span class="profile-role" style="color: rgba(255,255,255,0.75); font-size: 11px;">System Administrator</span>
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
            <button class="menu-toggle-btn" id="menuToggleBtn" type="button">
                <i class="fa-solid fa-bars"></i>
            </button>

            <h1 class="page-title-main">ADMIN CONTROL CENTER</h1>
        </div>

        <div class="top-header-right">
            <div class="header-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search reports, routes, personnel...">
            </div>

            <a href="{{ route('admin.notifications') }}" class="header-notification" style="text-decoration: none; color: inherit; cursor: pointer;">
                <i class="fa-regular fa-bell"></i>
                <span class="header-notification-badge">5 New</span>
            </a>

            <a href="{{ route('admin.account-settings') }}" class="header-user" style="text-decoration: none; color: inherit; cursor: pointer; display: flex; align-items: center; gap: 10px;">
                <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg" alt="Admin System">

                <div class="header-user-info">
                    <span class="header-user-name">Admin System</span>
                    <span class="header-user-role">ID: #ADM-009 • Root Level</span>
                </div>
            </a>
        </div>
    </header>

    <main class="content-area">

        @if(session('success'))
            <div style="padding: 12px 16px; margin-bottom: 16px; background: #D1FAE5; color: #065F46; border-radius: 8px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="padding: 12px 16px; margin-bottom: 16px; background: #FEE2E2; color: #991B1B; border-radius: 8px;">
                <strong>Please check the following:</strong>

                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="mainTableView" @if($errors->any()) style="display: none;" @endif>

            <h2 class="section-header-title" style="color: var(--primary); font-size: 26px; font-weight: 800; margin-bottom: 24px;">
                Collection Monitoring
            </h2>

            <div class="content-card">

                <div class="card-top-bar" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                    <h3 class="card-title" style="color: var(--primary); font-size: 16px; font-weight: 700;">
                        Collection Activity List
                    </h3>

                    <button class="btn-add-activity" id="openNewActivityBtn" type="button"
                        style="background: var(--primary); color: #FFFFFF; border: none; padding: 8px 16px; border-radius: 6px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-plus"></i>
                        <span>New Activity</span>
                    </button>
                </div>

                <div class="toolbar" style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px;">

                    <div class="toolbar-search" style="position: relative; width: 320px;">
                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; top: 50%; left: 12px; transform: translateY(-50%); color: var(--text-muted); font-size: 13px;"></i>

                        <input type="text" id="searchInput" placeholder="Search..."
                            style="width: 100%; height: 38px; padding: 6px 12px 6px 36px; border: 1px solid var(--border-color); border-radius: 8px; outline: none; font-size: 13px; background: #FFFFFF;">
                    </div>

                    <div class="toolbar-controls" style="display: flex; align-items: center; gap: 10px;">

                        <select class="filter-select" id="statusFilter"
                            style="height: 38px; padding: 0 14px; border: 1px solid var(--border-color); border-radius: 8px; background: #F8FAFC; color: var(--text-dark); font-size: 13px; outline: none; cursor: pointer;">
                            <option value="all">All Status</option>
                            <option value="Completed">Completed</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Pending">Pending</option>
                        </select>

                        <select class="filter-select" id="dateFilter"
                            style="height: 38px; padding: 0 14px; border: 1px solid var(--border-color); border-radius: 8px; background: #F8FAFC; color: var(--text-dark); font-size: 13px; outline: none; cursor: pointer;">
                            <option value="all">All Dates</option>
                            <option value="today">Today</option>
                            <option value="week">This Week</option>
                        </select>

                    </div>
                </div>

                <div class="table-responsive">
                    <table class="monitoring-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">

                        <thead>
                            <tr>
                                <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Activity ID</th>
                                <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Area/Route</th>
                                <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Assigned Worker</th>
                                <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Collection Status</th>
                                <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Collection Outcome</th>
                                <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Remarks</th>
                                <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">Action</th>
                            </tr>
                        </thead>

                        <tbody id="tableBody">

                            @forelse($monitoringData as $row)

                                @php
                                    $statusClass = match($row->collection_status) {
                                        'Completed' => 'completed',
                                        'In Progress' => 'in-progress',
                                        default => 'pending',
                                    };

                                    $outcomeClass = match($row->collection_outcome) {
                                        'Fully Collected' => 'text-outcome-green',
                                        'Partially Collected' => 'text-outcome-orange',
                                        default => 'badge-outcome-red',
                                    };
                                @endphp

                                <tr class="monitoring-row"
                                    data-id="{{ $row->activity_id }}"
                                    data-area="{{ $row->area_route }}"
                                    data-worker="{{ $row->assigned_worker }}"
                                    data-status="{{ $row->collection_status }}"
                                    data-outcome="{{ $row->collection_outcome }}"
                                    data-remarks="{{ $row->remarks }}"
                                    data-date="{{ $row->created_at?->format('Y-m-d') ?? '' }}">

                                    <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9; font-weight: 700; color: #1E293B;">
                                        {{ $row->activity_id }}
                                    </td>

                                    <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9; color: #334155;">
                                        {{ $row->area_route }}
                                    </td>

                                    <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9; color: #334155;">
                                        {{ $row->assigned_worker }}
                                    </td>

                                    <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9;">
                                        <span class="badge-status {{ $statusClass }}" style="padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700;">
                                            {{ $row->collection_status }}
                                        </span>
                                    </td>

                                    <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9;">
                                        <span class="{{ $outcomeClass }}"
                                            @if($row->collection_outcome === 'Fully Collected')
                                                style="color: #059669; font-weight: 600;"
                                            @elseif($row->collection_outcome === 'Partially Collected')
                                                style="color: #D97706; font-weight: 600;"
                                            @else
                                                style="background: #FEE2E2; color: #991B1B; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;"
                                            @endif>
                                            {{ $row->collection_outcome }}
                                        </span>
                                    </td>

                                    <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9; color: #334155;">
                                        {{ $row->remarks ?: 'No remarks' }}
                                    </td>

                                    <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9;">
                                        <button type="button" class="btn-details"
                                            style="background: none; border: none; color: var(--primary); font-weight: 600; cursor: pointer; text-decoration: underline;">
                                            Details
                                        </button>
                                    </td>

                                </tr>

                            @empty

                                <tr id="noMatchingActivities">
                                    <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 24px;">
                                        No collection activities found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="formView" @if($errors->any()) style="display: block;" @else style="display: none;" @endif>

            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                <button type="button" class="back-to-table-btn"
                    style="background: #10B981; border: none; border-radius: 50%; width: 36px; height: 36px; color: #FFFFFF; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 16px;">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>

                <h2 class="section-heading" style="margin: 0; color: var(--primary); font-size: 26px; font-weight: 800;">
                    Collection Monitoring
                </h2>
            </div>

            <div class="content-card" style="padding: 28px;">

                <div style="margin-bottom: 20px;">
                    <h3 style="font-size: 17px; font-weight: 700; color: var(--primary); margin-bottom: 4px;">
                        Create New Activity
                    </h3>

                    <p style="font-size: 12px; color: var(--text-muted);">
                        Set up monitoring tracking for collection routes
                    </p>
                </div>

                <form id="newActivityForm" method="POST"
                    action="{{ route('admin.collection-monitoring.store') }}"
                    style="display: flex; flex-direction: column; gap: 16px;">

                    @csrf

                    <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                        <label for="newActivityId" style="font-size: 12px; font-weight: 700; color: var(--text-dark);">
                            Activity ID *
                        </label>

                        <input type="text" id="newActivityId" name="activity_id"
                            value="{{ old('activity_id') }}"
                            placeholder="e.g. CA-006" required maxlength="20"
                            style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none; background: #F8FAFC;">
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                        <label for="newAreaRoute" style="font-size: 12px; font-weight: 700; color: var(--text-dark);">
                            Area / Route *
                        </label>

                        <input type="text" id="newAreaRoute" name="area_route"
                            value="{{ old('area_route') }}"
                            placeholder="e.g. Zone 1-Route B" required
                            style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none; background: #F8FAFC;">
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                        <label for="newWorker" style="font-size: 12px; font-weight: 700; color: var(--text-dark);">
                            Assigned Worker *
                        </label>

                        <input type="text" id="newWorker" name="assigned_worker"
                            value="{{ old('assigned_worker') }}"
                            placeholder="e.g. Juan Dela Cruz" required
                            style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none; background: #F8FAFC;">
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                        <label for="newStatus" style="font-size: 12px; font-weight: 700; color: var(--text-dark);">
                            Collection Status
                        </label>

                        <select id="newStatus" name="collection_status" required
                            style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none; background: #F8FAFC;">
                            <option value="Completed" {{ old('collection_status') === 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="In Progress" {{ old('collection_status') === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Pending" {{ old('collection_status', 'Pending') === 'Pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                        <label for="newOutcome" style="font-size: 12px; font-weight: 700; color: var(--text-dark);">
                            Collection Outcome
                        </label>

                        <select id="newOutcome" name="collection_outcome" required
                            style="padding: 10px 12px; border-radius: 8px; font-size: 13px; outline: none; background: #F8FAFC; border: 1px solid #CBD5E1;">
                            <option value="Fully Collected" {{ old('collection_outcome', 'Fully Collected') === 'Fully Collected' ? 'selected' : '' }}>Fully Collected</option>
                            <option value="Partially Collected" {{ old('collection_outcome') === 'Partially Collected' ? 'selected' : '' }}>Partially Collected</option>
                            <option value="Not Started" {{ old('collection_outcome') === 'Not Started' ? 'selected' : '' }}>Not Started</option>
                        </select>
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                        <label for="newRemarks" style="font-size: 12px; font-weight: 700; color: var(--text-dark);">
                            Remarks
                        </label>

                        <input type="text" id="newRemarks" name="remarks"
                            value="{{ old('remarks') }}"
                            placeholder="e.g. Completed on schedule"
                            style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none; background: #F8FAFC;">
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 10px;">
                        <button type="submit"
                            style="background-color: var(--primary); color: #FFFFFF; border: none; padding: 11px; border-radius: 8px; font-weight: 700; cursor: pointer; text-align: center;">
                            Save Activity
                        </button>

                        <button type="button" class="back-to-table-btn"
                            style="background-color: #FFFFFF; color: var(--text-dark); border: 1px solid #CBD5E1; padding: 11px; border-radius: 8px; font-weight: 600; cursor: pointer; text-align: center;">
                            Cancel
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </main>
</div>

<div class="modal-container" id="detailsModal">
    <div class="modal-box">

        <div class="modal-header">
            <span id="modalTitle">Activity Details</span>
            <i class="fa-solid fa-xmark" id="closeDetailsIcon" style="cursor: pointer; color: var(--text-muted);"></i>
        </div>

        <div class="modal-body" id="modalDetailsContent"></div>

        <div class="modal-footer">
            <button type="button" class="btn-modal-close" id="closeDetailsBtn">
                Close
            </button>
        </div>

    </div>
</div>

<script src="{{ asset('assets/js/admin/collection-monitoring.js') }}"></script>

</body>
</html>
