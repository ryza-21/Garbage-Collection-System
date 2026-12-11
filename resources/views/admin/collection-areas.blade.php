
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Collection Areas | Garbage Collection System</title>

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
             $admin = Auth::user();
    $selectedArea = $areas->first();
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

<!-- MAIN CONTENT -->
<div class="main-wrapper">

    <!-- HEADER -->
    <header class="top-header">

        <div class="top-header-left">

            <button type="button"
                    class="menu-toggle-btn"
                    id="menuToggleBtn"
                    aria-label="Open navigation menu">

                <i class="fa-solid fa-bars"></i>

            </button>

            <h1 class="page-title-main">
                ADMIN CONTROL CENTER
            </h1>

        </div>

        <div class="top-header-right">

            <!-- GLOBAL SEARCH -->
            <div class="header-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="globalSearch"
                    placeholder="Search reports, routes, personnel..."
                    aria-label="Global search"
                >

            </div>

            <!-- NOTIFICATIONS -->
            <a href="{{ route('admin.notifications') }}"
               class="header-notification"
               aria-label="View notifications">

                <i class="fa-regular fa-bell"></i>

                <span class="header-notification-badge">
                    {{ $stats['today_alerts'] ?? 0 }} New
                </span>

            </a>

            <!-- ADMIN ACCOUNT -->
            <a href="{{ route('admin.account-settings') }}"
               class="header-user">

                <img
                    src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg"
                    alt="Admin Profile"
                >

                <div class="header-user-info">

                    <span class="header-user-name">
                        {{ $admin->name ?? 'Admin System' }}
                    </span>

                    <span class="header-user-role">
                        System Administrator
                    </span>

                </div>

            </a>

        </div>

    </header>

    <!-- PAGE CONTENT -->
    <main class="content-area">

        <!-- COLLECTION AREAS TABLE VIEW -->
        <section id="mainTableView">

            <!-- PAGE HEADING -->
            <div class="page-intro">

                <h2 class="section-heading">
                    Collection Areas
                </h2>

            </div>

            <!-- SESSION MESSAGES -->
            @if(session('success'))
                <div class="success-message" role="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="error-message" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif

            <!-- FILTERS AND ACTIONS -->
            <div class="filters-bar">

                <div class="filter-group">

                    <label class="filter-label" for="searchInput">
                        Search Barangay
                    </label>

                    <div class="search-area-input">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Search barangay or route..."
                        >

                    </div>

                </div>

                <div class="filter-dropdowns">

                    <!-- STATUS FILTER -->
                    <div class="filter-group">

                        <label class="filter-label" for="statusSelect">
                            Status
                        </label>

                        <div class="select-wrapper">

                            <select id="statusSelect">
                                <option value="All">All Statuses</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>

                            <i class="fa-solid fa-chevron-down"></i>

                        </div>

                    </div>

                    <!-- COLLECTION DAY FILTER -->
                    <div class="filter-group">

                        <label class="filter-label" for="daySelect">
                            Collection Day
                        </label>

                        <div class="select-wrapper">

                            <select id="daySelect">

                                <option value="All">All Days</option>

                                @foreach([
                                    'Monday',
                                    'Tuesday',
                                    'Wednesday',
                                    'Thursday',
                                    'Friday',
                                    'Saturday',
                                    'Sunday'
                                ] as $day)

                                    <option value="{{ $day }}">
                                        {{ $day }}
                                    </option>

                                @endforeach

                            </select>

                            <i class="fa-solid fa-chevron-down"></i>

                        </div>

                    </div>

                    <!-- ADD BARANGAY -->
                    <button type="button"
                            class="btn-add-area"
                            id="openAddModalBtn">

                        <i class="fa-solid fa-plus"></i>
                        Add Barangay

                    </button>

                </div>

            </div>

            <!-- COLLECTION AREA TABLE -->
            <div class="table-card">

                <div class="table-responsive">

                    <table class="area-table">

                        <thead>
                            <tr>
                                <th>Barangay</th>
                                <th>Route Description</th>
                                <th>Collection Day</th>
                                <th>Frequency</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="areaTableBody">

                            @forelse($areas as $area)

                                <tr class="area-row"
                                    data-id="{{ $area->id }}"
                                    data-barangay="{{ $area->zone_name }}"
                                    data-route="{{ $area->route_description }}"
                                    data-day="{{ $area->collection_day }}"
                                    data-frequency="{{ $area->frequency }}"
                                    data-status="{{ $area->status }}">

                                    <!-- BARANGAY -->
                                    <td>
                                        <strong>
                                            {{ $area->zone_name }}
                                        </strong>
                                    </td>

                                    <!-- ROUTE -->
                                    <td>
                                        {{ filled($area->route_description)
                                            ? $area->route_description
                                            : 'Not specified' }}
                                    </td>

                                    <!-- COLLECTION DAY -->
                                    <td>
                                        {{ $area->collection_day ?: '—' }}
                                    </td>

                                   <!-- FREQUENCY -->
<td>
    {{ $area->frequency === 'Twice a Week'
        ? 'Twice a Week'
        : ($area->frequency === 'Weekly'
            ? 'Once a Week'
            : ($area->frequency ?: '—')) }}
</td>
                                    <!-- STATUS -->
                                    <td>
                                        @if($area->status === 'Active')
                                            <span class="status-active">
                                                <i class="fa-solid fa-circle"></i>
                                                Active
                                            </span>
                                        @else
                                            <span class="status-inactive">
                                                <i class="fa-solid fa-circle"></i>
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <!-- ACTIONS -->
                                    <td>

                                        <div class="table-action-group">

                                            <button type="button"
                                                    class="btn-edit-area"
                                                    title="Edit collection area"
                                                    data-id="{{ $area->id }}"
                                                    data-zone="{{ $area->zone_name }}"
                                                    data-route="{{ $area->route_description }}"
                                                    data-day="{{ $area->collection_day }}"
                                                    data-frequency="{{ $area->frequency }}"
                                                    data-status="{{ $area->status }}">

                                                <i class="fa-solid fa-pen-to-square"></i>
                                                Edit

                                            </button>

                                            <form method="POST"
                                                  action="{{ route('admin.collection-areas.delete', $area->id) }}"
                                                  class="delete-area-form">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn-delete-area"
                                                        title="Delete collection area">

                                                    <i class="fa-solid fa-trash"></i>
                                                    Delete

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="empty-table-message">
                                        <i class="fa-regular fa-folder-open"></i>
                                        <p>No barangay collection areas registered yet.</p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- PAGINATION INFORMATION -->
            <div class="pagination-container">

                <span id="paginationInfo">
                    Showing {{ $areas->count() }} collection area(s)
                </span>

            </div>

            <!-- SELECTED BARANGAY OVERVIEW -->
            <div class="overview-card" id="overviewCard">

                <div class="overview-card-header">

                    <h3 class="overview-card-title" id="overviewTitle">
                        Selected Barangay Overview
                    </h3>

                </div>

                <div class="overview-grid">

                    <div>
                        <div class="overview-field-label">
                            Barangay
                        </div>

                        <div class="overview-field-value" id="overviewZone">
                            {{ $selectedArea?->zone_name ?? 'No barangay available' }}
                        </div>
                    </div>

                    <div>
                        <div class="overview-field-label">
                            Collection Day
                        </div>

                        <div class="overview-field-value" id="overviewDay">
                            {{ $selectedArea?->collection_day ?? '—' }}
                        </div>
                    </div>

                    <div>
                        <div class="overview-field-label">
                            Collection Frequency
                        </div>

                        <div class="overview-field-value" id="overviewFreq">
                           {{ $selectedArea?->frequency === 'Twice a Week'
    ? 'Twice a Week'
    : ($selectedArea?->frequency === 'Weekly'
        ? 'Once a Week'
        : ($selectedArea?->frequency ?? '—')) }}
                        </div>
                    </div>

                    <div>
                        <div class="overview-field-label">
                            Status
                        </div>

                        <div class="overview-field-value" id="overviewStatus">
                            {{ $selectedArea?->status ?? '—' }}
                        </div>
                    </div>

                    <div class="overview-route-desc">
                        <div class="overview-field-label">
                            Route Description
                        </div>

                        <div class="overview-field-value" id="overviewRoute">
                            {{ filled($selectedArea?->route_description)
                                ? $selectedArea->route_description
                                : 'Not specified' }}
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- ADD / EDIT FORM VIEW -->
        <section id="formEditView" hidden>

            <!-- FORM PAGE HEADING -->
            <div class="form-page-heading">

                <button type="button"
                        class="back-button"
                        id="backToTableBtn"
                        aria-label="Back to collection areas">

                    <i class="fa-solid fa-arrow-left"></i>

                </button>

                <div>
                    <h2 class="section-heading">
                        Collection Areas
                    </h2>
                </div>

            </div>

            <!-- FORM CARD -->
            <div class="content-card">

                <div class="form-heading">

                    <h3 id="formTitleHeading">
                        Add Barangay Collection Area
                    </h3>

                    <p id="formSubHeading">
                        Register a collection schedule for an official barangay.
                    </p>

                </div>

                <!-- VALIDATION ERRORS -->
                @if($errors->any())

                    <div class="error-message" role="alert">

                        <strong>
                            <i class="fa-solid fa-circle-exclamation"></i>
                            Please correct the following:
                        </strong>

                        <ul>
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
                      data-update-url="{{ route('admin.collection-areas.update', ['area' => '__AREA__']) }}">

                    @csrf

                    <input type="hidden"
                           name="_method"
                           id="formMethod"
                           value="POST">

                    <input type="hidden"
                           name="area_id"
                           id="formAreaId"
                           value="{{ old('area_id', '') }}">

                    <div class="form-grid">

                        <!-- BARANGAY -->
                        <div class="form-group">

                            <label for="formZoneInput">
                                Barangay
                            </label>

                            <select name="zone_name"
                                    id="formZoneInput"
                                    required>

                                <option value="">
                                    Select Barangay
                                </option>

                                @foreach($barangays as $barangay)

                                    <option value="{{ $barangay->barangay_name }}"
                                        {{ old('zone_name') == $barangay->barangay_name ? 'selected' : '' }}>

                                        {{ $barangay->barangay_name }}

                                    </option>

                                @endforeach

                            </select>

                            <small>
                                Select the official barangay covered by this collection schedule.
                            </small>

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
                                   placeholder="Example: Main Road, Riverside Road"
                                   maxlength="191">

                            <small>
                                Optional. Specify a road or route when necessary.
                            </small>

                        </div>

                        <!-- COLLECTION DAY -->
                        <div class="form-group">

                            <label for="formDaySelect">
                                Collection Day
                            </label>

                            <select name="collection_day"
                                    id="formDaySelect"
                                    required>

                                <option value="">
                                    Select Collection Day
                                </option>

                                @foreach([
                                    'Monday',
                                    'Tuesday',
                                    'Wednesday',
                                    'Thursday',
                                    'Friday',
                                    'Saturday',
                                    'Sunday'
                                ] as $day)

                                    <option value="{{ $day }}"
                                        {{ old('collection_day', 'Monday') === $day ? 'selected' : '' }}>

                                        {{ $day }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                       
<!-- FREQUENCY -->
<div class="form-group">

    <label for="formFreqSelect">
        Collection Frequency
    </label>

    <select name="frequency"
            id="formFreqSelect"
            required>

        <option value="">
            Select Collection Frequency
        </option>

        <option value="Weekly"
            {{ old('frequency', 'Weekly') === 'Weekly' ? 'selected' : '' }}>
            Weekly (Once a Week)
        </option>

        <option value="Twice a Week"
            {{ old('frequency') === 'Twice a Week' ? 'selected' : '' }}>
            Twice a Week
        </option>

    </select>

</div>


                        <!-- STATUS -->
                        <div class="form-group">

                            <label for="formStatusSelect">
                                Collection Area Status
                            </label>

                            <select name="status"
                                    id="formStatusSelect"
                                    required>

                                <option value="Active"
                                    {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="Inactive"
                                    {{ old('status') === 'Inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- FORM ACTIONS -->
                    <div class="form-actions">

                        <button type="submit"
                                class="btn-submit"
                                id="saveAreaBtn">

                            <i class="fa-solid fa-floppy-disk"></i>
                            Save Collection Area

                        </button>

                        <button type="button"
                                class="btn-cancel"
                                id="cancelFormBtn">

                            Cancel

                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

<!-- EXTERNAL JAVASCRIPT -->
<script src="{{ asset('assets/js/admin/collection-areas.js') }}" defer></script>

</body>
</html>
