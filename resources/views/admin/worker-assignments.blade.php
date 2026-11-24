
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - Worker Assignments</title>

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

    <form method="POST" action="{{ route('logout') }}" style="margin:0;padding:0;width:100%;">
        @csrf

        <button type="submit"
            class="profile-card"
            style="margin-bottom:0;width:100%;border:none;background:#217B80;cursor:pointer;display:flex;align-items:center;justify-content:space-between;text-align:left;padding:12px 14px;border-radius:12px;transition:background 0.2s;"
            onmouseover="this.style.background='#1D8085'"
            onmouseout="this.style.background='#217B80'"
            title="Click to Logout">

            <div style="display:flex;align-items:center;gap:12px;min-width:0;">
                <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg" class="profile-avatar" alt="Admin">

                <div class="profile-info" style="display:flex;flex-direction:column;text-align:left;">
                    <span class="profile-name" style="color:#FFFFFF;font-size:13.5px;font-weight:700;">Admin Panel</span>
                    <span class="profile-role" style="color:rgba(255,255,255,0.75);font-size:11px;">System Administrator</span>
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
            <button type="button" class="menu-toggle-btn" id="menuToggleBtn">
                <i class="fa-solid fa-bars"></i>
            </button>

            <h1 class="page-title-main">ADMIN CONTROL CENTER</h1>
        </div>

        <div class="top-header-right">

            <div class="header-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search reports, routes, personnel...">
            </div>

            @if(Route::has('admin.notifications'))
                <a href="{{ route('admin.notifications') }}" class="header-notification" style="text-decoration:none;color:inherit;cursor:pointer;">
                    <i class="fa-regular fa-bell"></i>
                    <span class="header-notification-badge">5 New</span>
                </a>
            @endif

            @if(Route::has('admin.accountsettings'))
                <a href="{{ route('admin.accountsettings') }}" class="header-user" style="text-decoration:none;color:inherit;cursor:pointer;display:flex;align-items:center;gap:10px;">
                    <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg" alt="Admin System">
                    <div class="header-user-info">
                        <span class="header-user-name">Admin System</span>
                        <span class="header-user-role">ID: #ADM-009 • Root Level</span>
                    </div>
                </a>
            @elseif(Route::has('admin.account-settings'))
                <a href="{{ route('admin.account-settings') }}" class="header-user" style="text-decoration:none;color:inherit;cursor:pointer;display:flex;align-items:center;gap:10px;">
                    <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg" alt="Admin System">
                    <div class="header-user-info">
                        <span class="header-user-name">Admin System</span>
                        <span class="header-user-role">ID: #ADM-009 • Root Level</span>
                    </div>
                </a>
            @else
                <div class="header-user">
                    <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg" alt="Admin System">
                    <div class="header-user-info">
                        <span class="header-user-name">Admin System</span>
                        <span class="header-user-role">ID: #ADM-009 • Root Level</span>
                    </div>
                </div>
            @endif

        </div>
    </header>

    <main class="content-area">

        @if(session('success'))
            <div style="background:#D1FAE5;color:#047857;padding:12px 16px;border-radius:8px;margin-bottom:18px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="validation-errors" style="background:#FEE2E2;color:#B91C1C;padding:12px 16px;border-radius:8px;margin-bottom:18px;">
                <strong>Please correct the following errors:</strong>
                <ul style="margin:8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ASSIGNMENT TABLE -->
        <div id="mainTableView">

            <h2 class="section-heading">Worker Assignments</h2>

            <div class="card-container">

                <div class="controls-toolbar">

                    <div class="toolbar-left">
                        <h3 class="card-title">Assignment List</h3>

                        <div class="search-input-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="searchInput" placeholder="Search">
                        </div>

                        <span class="filter-label-text">Filter</span>

                        <div class="select-filter-box">
                            <select id="dateFilter">
                                <option value="All">Date</option>
                                @foreach($assignments->pluck('collection_date')->unique() as $date)
                                    <option value="{{ $date }}">{{ $date }}</option>
                                @endforeach
                            </select>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>

                        <div class="select-filter-box">
                            <select id="areaFilter">
                                <option value="All">Area</option>
                                @foreach($assignments->pluck('area_route')->unique() as $area)
                                    <option value="{{ $area }}">{{ $area }}</option>
                                @endforeach
                            </select>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </div>

                    <button type="button" class="btn-assign-worker" id="openAssignFormBtn">
                        <i class="fa-solid fa-plus"></i>
                        <span>Assign Worker</span>
                    </button>

                </div>

                <div class="table-responsive">
                    <table class="assignments-table">
                        <thead>
                            <tr>
                                <th>Collection Date</th>
                                <th>Area/Route</th>
                                <th>Assigned Workers</th>
                                <th>Assignment Details</th>
                                <th>Assignment Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="assignmentsTableBody">

                            @forelse($assignments as $assignment)
                                <tr>
                                    <td>{{ $assignment->collection_date }}</td>

                                    <td>{{ $assignment->area_route }}</td>

                                    <td>{{ $assignment->assigned_workers }}</td>

                                    <td>{{ $assignment->assignment_details }}</td>

                                    <td>
                                        <span class="status-pill {{ strtolower($assignment->status) }}">
                                            {{ $assignment->status }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action-btns">

                                            <button
                                                type="button"
                                                class="btn-icon edit edit-assignment-btn"
                                                data-id="{{ $assignment->id }}"
                                                data-date="{{ $assignment->collection_date }}"
                                                data-area="{{ $assignment->area_route }}"
                                                data-workers="{{ $assignment->assigned_workers }}"
                                                data-details="{{ $assignment->assignment_details }}"
                                                data-status="{{ $assignment->status }}"
                                                title="Edit">

                                                <i class="fa-solid fa-pencil"></i>
                                            </button>

                                            <button
                                                type="button"
                                                class="btn-icon delete delete-assignment-btn"
                                                data-form-id="deleteAssignment{{ $assignment->id }}"
                                                title="Delete">

                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>

                                            <form
                                                id="deleteAssignment{{ $assignment->id }}"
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
                                    <td colspan="6" style="text-align:center;padding:24px;">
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

        <!-- ADD / EDIT FORM -->
        <div id="formView" style="display:none;">

            <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">

                <button type="button" onclick="backToTableView()" style="background:#10B981;border:none;border-radius:50%;width:36px;height:36px;color:#FFFFFF;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:16px;">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>

                <h2 class="section-heading" style="margin:0;">Worker Assignments</h2>
            </div>

            <div class="content-card" style="padding:28px;">

                <div style="margin-bottom:20px;">
                    <h3 style="font-size:19px;font-weight:700;color:var(--primary);margin-bottom:4px;" id="formViewTitle">
                        Worker Assignment Form
                    </h3>

                    <p style="font-size:14px;color:var(--text-muted);">
                        Define shift targets and deploy field teams
                    </p>
                </div>

                <form
                    id="assignmentFormView"
                    method="POST"
                    action="{{ route('admin.worker-assignments.store') }}"
                    data-store-url="{{ route('admin.worker-assignments.store') }}"
                    data-update-url="{{ route('admin.worker-assignments.update', ['assignment' => '__ID__']) }}"
                    style="display:flex;flex-direction:column;gap:16px;">

                    @csrf

                    <input type="hidden" name="_method" id="assignmentMethod" value="POST">
                    <input type="hidden" id="editAssignmentId" value="">

                    <div class="form-group" style="display:flex;flex-direction:column;gap:6px;">
                        <label for="inputDate" style="font-size:14px;font-weight:700;color:var(--text-dark);">
                            Collection Date *
                        </label>

                        <input
                            type="text"
                            name="collection_date"
                            id="inputDate"
                            value="{{ old('collection_date') }}"
                            placeholder="e.g. Nov 17, 2023"
                            maxlength="50"
                            required
                            style="padding:10px 12px;border-radius:8px;border:1px solid #CBD5E1;outline:none;background:#F8FAFC;">
                    </div>

                    <div class="form-group" style="display:flex;flex-direction:column;gap:6px;">
                        <label for="inputArea" style="font-size:14px;font-weight:700;color:var(--text-dark);">
                            Area / Route *
                        </label>

                        <select
                            name="area_route"
                            id="inputArea"
                            required
                            style="padding:10px 12px;border-radius:8px;border:1px solid #CBD5E1;outline:none;background:#F8FAFC;">

                            <option value="">Select Area / Route</option>

                            <option value="Area 1-Zone A" {{ old('area_route') == 'Area 1-Zone A' ? 'selected' : '' }}>
                                Area 1-Zone A
                            </option>

                            <option value="Area 2-Zone B" {{ old('area_route') == 'Area 2-Zone B' ? 'selected' : '' }}>
                                Area 2-Zone B
                            </option>

                            <option value="Area 3-Zone C" {{ old('area_route') == 'Area 3-Zone C' ? 'selected' : '' }}>
                                Area 3-Zone C
                            </option>
                        </select>
                    </div>

                    <div class="form-group" style="display:flex;flex-direction:column;gap:6px;">
                        <label for="inputWorkers" style="font-size:14px;font-weight:700;color:var(--text-dark);">
                            Assigned Workers *
                        </label>

                        <input
                            type="text"
                            name="assigned_workers"
                            id="inputWorkers"
                            value="{{ old('assigned_workers') }}"
                            placeholder="e.g. Maria Santos, Juan Cruz"
                            maxlength="1000"
                            required
                            style="padding:10px 12px;border-radius:8px;border:1px solid #CBD5E1;outline:none;background:#F8FAFC;">
                    </div>

                    <div class="form-group" style="display:flex;flex-direction:column;gap:6px;">
                        <label for="inputDetails" style="font-size:14px;font-weight:700;color:var(--text-dark);">
                            Assignment Details *
                        </label>

                        <select
                            name="assignment_details"
                            id="inputDetails"
                            required
                            style="padding:10px 12px;border-radius:8px;border:1px solid #CBD5E1;outline:none;background:#F8FAFC;">

                            <option value="">Select Shift</option>

                            <option value="Morning Shift" {{ old('assignment_details') == 'Morning Shift' ? 'selected' : '' }}>
                                Morning Shift
                            </option>

                            <option value="Afternoon Shift" {{ old('assignment_details') == 'Afternoon Shift' ? 'selected' : '' }}>
                                Afternoon Shift
                            </option>

                            <option value="Night Shift" {{ old('assignment_details') == 'Night Shift' ? 'selected' : '' }}>
                                Night Shift
                            </option>
                        </select>
                    </div>

                    <div class="form-group" style="display:flex;flex-direction:column;gap:6px;">
                        <label for="inputStatus" style="font-size:14px;font-weight:700;color:var(--text-dark);">
                            Assignment Status *
                        </label>

                        <select
                            name="status"
                            id="inputStatus"
                            required
                            style="padding:10px 12px;border-radius:8px;border:1px solid #CBD5E1;outline:none;background:#F8FAFC;">

                            <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>
                                Completed
                            </option>

                            <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>
                                Pending
                            </option>
                        </select>
                    </div>

                    <div style="display:flex;flex-direction:column;gap:10px;margin-top:10px;">

                        <button type="submit" style="background-color:var(--primary);color:#FFFFFF;border:none;padding:11px;border-radius:8px;font-weight:700;cursor:pointer;text-align:center;">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Save Assignment
                        </button>

                        <button type="button" onclick="backToTableView()" style="background-color:#FFFFFF;color:var(--text-dark);border:1px solid #CBD5E1;padding:11px;border-radius:8px;font-weight:600;cursor:pointer;text-align:center;">
                            Cancel
                        </button>

                    </div>

                </form>
            </div>
        </div>

    </main>
</div>

<!-- DELETE CONFIRMATION MODAL -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box" style="max-width:400px;">

        <div class="modal-header">
            <span>Confirm Deletion</span>
            <i class="fa-solid fa-xmark" id="closeDeleteModalIcon" style="cursor:pointer;color:var(--text-muted);"></i>
        </div>

        <p style="font-size:15px;color:var(--text-dark);">
            Are you sure you want to delete this worker assignment entry?
        </p>

        <div class="modal-footer">
            <button type="button" class="btn-cancel" id="cancelDeleteBtn">
                Cancel
            </button>

            <button type="button" class="btn-submit" id="confirmDeleteBtn" style="background-color:#EF4444;">
                Delete
            </button>
        </div>

    </div>
</div>

<script src="{{ asset('assets/js/admin/worker-assignments.js') }}"></script>

</body>
</html>
