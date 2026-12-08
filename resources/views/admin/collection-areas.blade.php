
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Garbage Collection System - Collection Areas</title>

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

                <div class="profile-info" style="display: flex; flex-direction: column; text-align: left;">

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

        <!-- COLLECTION AREAS TABLE VIEW -->

        <div id="mainTableView">

            <h2 class="section-heading">Collection Areas</h2>

            @if(session('success'))
                <div style="background: #D1FAE5; color: #047857; padding: 12px 16px; border-radius: 8px; margin-bottom: 15px;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="filters-bar">

                <div class="filter-group">

                    <span class="filter-label">Search Area</span>

                    <div class="search-area-input">
                        <i class="fa-solid fa-circle-notch"></i>

                        <input type="text"
                               id="searchInput"
                               placeholder="Search zones, roads, routes...">
                    </div>

                </div>

                <div class="filter-dropdowns">

                    <div class="filter-group">

                        <span class="filter-label">Status</span>

                        <div class="select-wrapper">

                            <select id="statusSelect">
                                <option value="All">All Statuses</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>

                            <i class="fa-solid fa-chevron-down"></i>

                        </div>

                    </div>

                    <div class="filter-group">

                        <span class="filter-label">Day</span>

                        <div class="select-wrapper">

                            <select id="daySelect">
                                <option value="All">All Days</option>
                                <option value="Monday">Monday</option>
                                <option value="Tuesday">Tuesday</option>
                                <option value="Wednesday">Wednesday</option>
                                <option value="Thursday">Thursday</option>
                                <option value="Friday">Friday</option>
                            </select>

                            <i class="fa-solid fa-chevron-down"></i>

                        </div>

                    </div>

                    <button class="btn-add-area"
                            id="openAddModalBtn"
                            type="button">

                        <i class="fa-solid fa-plus"></i>
                        <span>Add Area</span>

                    </button>

                </div>

            </div>

            <!-- DATABASE TABLE -->

            <div class="table-card" style="margin-top: 20px;">

                <div class="table-responsive">

                    <table class="area-table">

                        <thead>
                            <tr>
                                <th>Area/Zone</th>
                                <th>Route Description</th>
                                <th>Collection Day</th>
                                <th>Frequency</th>
                                <th>Area Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="areaTableBody">

                            @forelse($areas as $area)

                                <tr>

                                    <td>{{ $area->zone_name }}</td>

                                    <td>{{ $area->route_description }}</td>

                                    <td>{{ $area->collection_day }}</td>

                                    <td>{{ $area->frequency }}</td>

                                    <td>

                                        @if($area->status === 'Active')

                                            <span style="display: inline-block; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; color: #047857; background: #D1FAE5;">
                                                {{ $area->status }}
                                            </span>

                                        @else

                                            <span style="display: inline-block; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; color: #B91C1C; background: #FEE2E2;">
                                                {{ $area->status }}
                                            </span>

                                        @endif

                                    </td>

                                    <td style="white-space: nowrap;">

                                        <!-- EDIT BUTTON -->

                                        <button type="button"
        class="btn-edit-area"
        data-id="{{ $area->id }}"
        data-zone="{{ $area->zone_name }}"
        data-route="{{ $area->route_description }}"
        data-day="{{ $area->collection_day }}"
        data-frequency="{{ $area->frequency }}"
        data-status="{{ $area->status }}"
        style="border: none; cursor: pointer; padding: 7px 10px; border-radius: 6px; background: #FEF3C7; color: #B45309; font-weight: 600;">
    <i class="fa-solid fa-pen-to-square"></i>
    Edit
</button>
                                        <!-- DELETE FORM -->

                                        <form method="POST"
                                              action="{{ route('admin.collection-areas.delete', $area->id) }}"
                                              style="display: inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this collection area?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    style="border: none; cursor: pointer; padding: 7px 10px; border-radius: 6px; background: #FEE2E2; color: #B91C1C;">

                                                <i class="fa-solid fa-trash"></i>
                                                Delete

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 25px;">
                                        No collection areas registered yet.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- SELECTED AREA OVERVIEW -->

            <div class="overview-card" id="overviewCard" style="margin-top: 20px;">

                @php
                    $selectedArea = $areas->first();
                @endphp

                <div class="overview-card-header">

                    <div class="overview-card-title" id="overviewTitle">

                        @if($selectedArea)
                            Selected Area Overview: {{ $selectedArea->zone_name }}
                        @else
                            Selected Area Overview
                        @endif

                    </div>

                </div>

                <div class="overview-grid">

                    <div>
                        <div class="overview-field-label">Area/Zone</div>

                        <div class="overview-field-value" id="overviewZone">
                            {{ $selectedArea->zone_name ?? 'No area available' }}
                        </div>
                    </div>

                    <div>
                        <div class="overview-field-label">Collection Day</div>

                        <div class="overview-field-value" id="overviewDay">
                            {{ $selectedArea->collection_day ?? '—' }}
                        </div>
                    </div>

                    <div>
                        <div class="overview-field-label">Collection Frequency</div>

                        <div class="overview-field-value" id="overviewFreq">
                            {{ $selectedArea->frequency ?? '—' }}
                        </div>
                    </div>

                    <div>
                        <div class="overview-field-label">Area Status</div>

                        <div class="overview-field-value" id="overviewStatus">
                            {{ $selectedArea->status ?? '—' }}
                        </div>
                    </div>

                    <div class="overview-route-desc">
                        <div class="overview-field-label">Route Description</div>

                        <div class="overview-field-value" id="overviewRoute">
                            {{ $selectedArea->route_description ?? '—' }}
                        </div>
                    </div>

                </div>

            </div>

            <!-- PAGINATION INFORMATION -->

            <div class="pagination-container" style="margin-top: 20px;">

                <span id="paginationInfo">
                    Showing {{ $areas->count() }} registered collection area(s)
                </span>

            </div>

        </div>

        <!-- ADD / EDIT FORM VIEW -->

        <div id="formEditView" style="display: none;">

            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">

                <button type="button"
                        onclick="backToTableView()"
                        style="background: #10B981; border: none; border-radius: 50%; width: 36px; height: 36px; color: #FFFFFF; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 16px;">

                    <i class="fa-solid fa-arrow-left"></i>

                </button>

                <h2 class="section-heading" style="margin: 0;">
                    Collection Areas
                </h2>

            </div>

            <div class="content-card" style="padding: 28px;">

                <div style="margin-bottom: 20px;">

                    <h3 style="font-size: 18px; font-weight: 800; color: var(--primary); margin-bottom: 4px;"
                        id="formTitleHeading">

                        Add Collection Area

                    </h3>

                    <p style="font-size: 13px; color: var(--text-muted);"
                       id="formSubHeading">

                        Enter the collection area details below.

                    </p>

                </div>

                <!-- VALIDATION ERRORS -->

                @if($errors->any())

                    <div style="background: #FEE2E2; color: #B91C1C; padding: 12px 16px; border-radius: 8px; margin-bottom: 15px;">

                        <strong>Please check the following:</strong>

                        <ul style="margin: 8px 0 0 20px;">

                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>

                @endif

                <!-- COLLECTION AREA FORM -->

                <form id="collectionAreaForm"
                      method="POST"
                      action="{{ route('admin.collection-areas.store') }}"
                      data-store-url="{{ route('admin.collection-areas.store') }}"
                      data-update-url="{{ route('admin.collection-areas.update', ['area' => '__AREA__']) }}"
                      style="display: flex; flex-direction: column; gap: 20px;">

                    @csrf

                    <!-- FORM METHOD -->

                    <input type="hidden"
                           name="_method"
                           id="formMethod"
                           value="{{ old('_method', 'POST') }}">

                    <!-- AREA ID FOR EDITING -->

                    <input type="hidden"
                           name="area_id"
                           id="formAreaId"
                           value="{{ old('area_id', '') }}">

                    <!-- AREA / ZONE NAME -->

                    <div class="form-group">

                        <label for="formZoneInput">
                            Area/Zone Name
                        </label>

                        <input type="text"
                               name="zone_name"
                               id="formZoneInput"
                               value="{{ old('zone_name') }}"
                               placeholder="e.g. Zone 5"
                               maxlength="191"
                               required
                               style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none;">

                    </div>

                    <!-- ROUTE DESCRIPTION -->

                    <div class="form-group">

                        <label for="formRouteInput">
                            Route Description
                        </label>

                        <input type="text"
                               name="route_description"
                               id="formRouteInput"
                               value="{{ old('route_description') }}"
                               placeholder="e.g. Main Road -> Riverside -> Block A"
                               maxlength="191"
                               required
                               style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none;">

                    </div>

                    <!-- COLLECTION DAY -->

                    <div class="form-group">

                        <label for="formDaySelect">
                            Collection Day
                        </label>

                        <select name="collection_day"
                                id="formDaySelect"
                                required
                                style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none; background: #FFFFFF;">

                            <option value="Monday" {{ old('collection_day') == 'Monday' ? 'selected' : '' }}>
                                Monday
                            </option>

                            <option value="Tuesday" {{ old('collection_day') == 'Tuesday' ? 'selected' : '' }}>
                                Tuesday
                            </option>

                            <option value="Wednesday" {{ old('collection_day') == 'Wednesday' ? 'selected' : '' }}>
                                Wednesday
                            </option>

                            <option value="Thursday" {{ old('collection_day') == 'Thursday' ? 'selected' : '' }}>
                                Thursday
                            </option>

                            <option value="Friday" {{ old('collection_day') == 'Friday' ? 'selected' : '' }}>
                                Friday
                            </option>

                        </select>

                    </div>

                    <!-- COLLECTION FREQUENCY -->

                    <div class="form-group">

                        <label for="formFreqSelect">
                            Collection Frequency
                        </label>

                        <select name="frequency"
                                id="formFreqSelect"
                                required
                                style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none; background: #FFFFFF;">

                            <option value="Weekly" {{ old('frequency') == 'Weekly' ? 'selected' : '' }}>
                                Weekly
                            </option>

                            <option value="Bi-Weekly" {{ old('frequency') == 'Bi-Weekly' ? 'selected' : '' }}>
                                Bi-Weekly
                            </option>

                        </select>

                    </div>

                    <!-- AREA STATUS -->

                    <div class="form-group">

                        <label for="formStatusSelect">
                            Area Status
                        </label>

                        <select name="status"
                                id="formStatusSelect"
                                required
                                style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none; background: #FFFFFF;">

                            <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <!-- FORM BUTTONS -->

                    <div style="display: flex; gap: 12px; margin-top: 10px;">

                        <button type="submit"
                                class="btn-submit"
                                style="background-color: var(--primary); color: #FFFFFF; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 700; cursor: pointer;">

                            Save Area

                        </button>

                        <button type="button"
                                class="btn-cancel"
                                onclick="backToTableView()"
                                style="background-color: #E2E8F0; color: var(--text-dark); border: none; padding: 10px 24px; border-radius: 8px; font-weight: 600; cursor: pointer;">

                            Cancel

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </main>

</div>

<script src="{{ asset('assets/js/admin/collection-areas.js') }}"></script>

</body>
</html>
