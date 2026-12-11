
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - Collection Alerts</title>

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
                <div style="padding: 12px 16px; margin-bottom: 16px; background: #D1FAE5; color: #065F46; border-radius: 8px;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="padding: 12px 16px; margin-bottom: 16px; background: #FEE2E2; color: #991B1B; border-radius: 8px;">
                    {{ session('error') }}
                </div>
            @endif

            {{-- TABLE VIEW --}}
            <div id="mainTableView" @if($errors->any()) style="display: none;" @endif>

                <h2 class="section-heading"
                    style="color: var(--primary); font-size: 26px; font-weight: 800; margin-bottom: 24px;">
                    Collection Alerts
                </h2>

                <div class="card-container"
                     style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">

                    <div class="card-header-bar"
                         style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">

                        <h3 class="card-title"
                            style="color: var(--primary); font-size: 16px; font-weight: 700;">
                            Notification History
                        </h3>

                        <button class="btn-send-alert"
                                id="openSendAlertView"
                                type="button"
                                style="background: var(--primary); color: #FFFFFF; border: none; padding: 8px 16px; border-radius: 6px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-plus"></i>
                            <span>Send New Alert</span>
                        </button>
                    </div>

                    <div class="table-controls-bar"
                         style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px;">

                        <div class="search-history-input" style="position: relative; width: 320px;">
                            <i class="fa-solid fa-magnifying-glass"
                               style="position: absolute; top: 50%; left: 12px; transform: translateY(-50%); color: var(--text-muted); font-size: 13px;"></i>

                            <input type="text"
                                   id="searchInput"
                                   placeholder="Search alert history..."
                                   style="width: 100%; height: 38px; padding: 6px 12px 6px 36px; border: 1px solid var(--border-color); border-radius: 8px; outline: none; font-size: 13px; background: #FFFFFF;">
                        </div>

                        <div class="filter-actions"
                             style="display: flex; align-items: center; gap: 10px;">

                            <div class="select-filter-wrapper" style="position: relative;">
                                <select id="areaFilter"
                                        style="height: 38px; padding: 0 28px 0 14px; border: 1px solid var(--border-color); border-radius: 8px; background: #F8FAFC; color: var(--text-dark); font-size: 13px; outline: none; cursor: pointer; appearance: none;">

                                    <option value="All">All Barangays</option>

                                    @foreach($barangays as $barangay)
                                        <option value="{{ $barangay->barangay_name }}">
                                            {{ $barangay->barangay_name }}
                                        </option>
                                    @endforeach

                                </select>

                                <i class="fa-solid fa-chevron-down"
                                   style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); font-size: 11px; color: var(--text-muted); pointer-events: none;"></i>
                            </div>

                            <div class="select-filter-wrapper" style="position: relative;">
                                <select id="typeFilter"
                                        style="height: 38px; padding: 0 28px 0 14px; border: 1px solid var(--border-color); border-radius: 8px; background: #F8FAFC; color: var(--text-dark); font-size: 13px; outline: none; cursor: pointer; appearance: none;">

                                    <option value="All">All Types</option>
                                    <option value="Approaching">Approaching</option>
                                    <option value="Ongoing">Ongoing</option>
                                    <option value="Completed">Completed</option>
                                    <option value="Delayed">Delayed</option>

                                </select>

                                <i class="fa-solid fa-chevron-down"
                                   style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); font-size: 11px; color: var(--text-muted); pointer-events: none;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="alerts-table"
                               style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">

                            <thead>
                                <tr>
                                    <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">
                                        Timestamp
                                    </th>

                                    <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">
                                        Target Barangay
                                    </th>

                                    <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">
                                        Alert Type
                                    </th>

                                    <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">
                                        Message Preview
                                    </th>

                                    <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">
                                        Status
                                    </th>

                                    <th style="padding: 14px 20px; border-bottom: 1px solid var(--border-color); background: #F8FAFC; color: #475569; font-size: 11.5px; font-weight: 700; text-transform: uppercase;">
                                        Sent By
                                    </th>
                                </tr>
                            </thead>

                            <tbody id="alertsTableBody">

                                @forelse($alertNotifications as $item)
                                    <tr class="alert-row"
                                        data-timestamp="{{ $item->sent_at ? $item->sent_at->format('M d, Y g:i A') : '' }}"
                                        data-area="{{ $item->area }}"
                                        data-type="{{ $item->type }}"
                                        data-message="{{ $item->message }}"
                                        data-sent-by="{{ $item->sent_by }}"
                                        data-search="{{ strtolower($item->area . ' ' . $item->type . ' ' . $item->message . ' ' . $item->sent_by) }}"
                                        style="cursor: pointer;">

                                        <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9; color: #334155;">
                                            {{ $item->sent_at ? $item->sent_at->format('M d, Y g:i A') : 'N/A' }}
                                        </td>

                                        <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9; font-weight: 700; color: #1E293B;">
                                            {{ $item->area }}
                                        </td>

                                        <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9;">
                                            <span class="alert-pill {{ strtolower($item->type) }}"
                                                  style="padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700;">
                                                {{ $item->type }}
                                            </span>
                                        </td>

                                        <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9; color: #64748B;">
                                            {{ $item->message }}
                                        </td>

                                        <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9;">
                                            <span style="color: #10B981; font-size: 16px;">
                                                <i class="fa-regular fa-circle-check"></i>
                                            </span>
                                        </td>

                                        <td style="padding: 16px 20px; border-bottom: 1px solid #F1F5F9; color: #64748B;">
                                            {{ $item->sent_by }}
                                        </td>
                                    </tr>

                                @empty
                                    <tr id="noAlertsRow">
                                        <td colspan="6"
                                            style="text-align: center; color: var(--text-muted); padding: 20px;">
                                            No collection notifications found.
                                        </td>
                                    </tr>
                                @endforelse

                                <tr id="noFilterResults" style="display: none;">
                                    <td colspan="6"
                                        style="text-align: center; color: var(--text-muted); padding: 20px;">
                                        No matching alerts found.
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- SEND ALERT FORM VIEW --}}
            <div id="formView"
                 @if($errors->any()) style="display: block;" @else style="display: none;" @endif>

                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">

                    <button type="button"
                            onclick="backToTableView()"
                            style="background: #10B981; border: none; border-radius: 50%; width: 36px; height: 36px; color: #FFFFFF; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 16px;">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>

                    <h2 class="section-heading"
                        style="margin: 0; color: var(--primary); font-size: 26px; font-weight: 800;">
                        Collection Alerts
                    </h2>
                </div>

                <div class="content-card"
                     style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 12px; padding: 28px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">

                    <div style="margin-bottom: 20px;">
                        <h3 style="font-size: 17px; font-weight: 700; color: var(--primary); margin-bottom: 4px;">
                            Send Collection Alert
                        </h3>

                        <p style="font-size: 12px; color: var(--text-muted);">
                            Send collection notifications to a selected Barangay.
                        </p>
                    </div>

                    <form id="sendAlertForm"
                          method="POST"
                          action="{{ route('admin.collection-alerts.store') }}"
                          style="display: flex; flex-direction: column; gap: 16px;">

                        @csrf

                        @if($errors->any())
                            <div style="padding: 12px; background: #FEE2E2; color: #991B1B; border-radius: 8px;">
                                <ul style="margin: 0; padding-left: 20px;">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group"
                             style="display: flex; flex-direction: column; gap: 6px;">

                            <label for="inputArea"
                                   style="font-size: 12px; font-weight: 700; color: var(--text-dark);">
                                Target Barangay
                            </label>

                            <select id="inputArea"
                                    name="area"
                                    required
                                    style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none; background: #F8FAFC;">

                                <option value="">Select Barangay</option>

                                @foreach($barangays as $barangay)
                                    <option value="{{ $barangay->barangay_name }}"
                                        {{ old('area') == $barangay->barangay_name ? 'selected' : '' }}>
                                        {{ $barangay->barangay_name }}
                                    </option>
                                @endforeach

                            </select>

                            <span style="font-size: 11px; color: var(--text-muted);">
                                Choose the Barangay that will receive this collection alert.
                            </span>
                        </div>

                        <div class="form-group"
                             style="display: flex; flex-direction: column; gap: 6px;">

                            <label for="inputType"
                                   style="font-size: 12px; font-weight: 700; color: var(--text-dark);">
                                Alert Type
                            </label>

                            <select id="inputType"
                                    name="type"
                                    required
                                    style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none; background: #F8FAFC;">

                                <option value="Approaching" {{ old('type', 'Approaching') == 'Approaching' ? 'selected' : '' }}>
                                    Collection Approaching
                                </option>

                                <option value="Ongoing" {{ old('type') == 'Ongoing' ? 'selected' : '' }}>
                                    Collection Ongoing
                                </option>

                                <option value="Completed" {{ old('type') == 'Completed' ? 'selected' : '' }}>
                                    Collection Completed
                                </option>

                                <option value="Delayed" {{ old('type') == 'Delayed' ? 'selected' : '' }}>
                                    Collection Delayed/Interrupted
                                </option>

                            </select>
                        </div>

                        <div class="form-group"
                             style="display: flex; flex-direction: column; gap: 6px;">

                            <label for="inputMessage"
                                   style="font-size: 12px; font-weight: 700; color: var(--text-dark);">
                                Message
                            </label>

                            <textarea id="inputMessage"
                                      name="message"
                                      rows="4"
                                      placeholder="Enter collection alert message..."
                                      required
                                      maxlength="1000"
                                      style="padding: 10px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 13px; outline: none; background: #F8FAFC;">{{ old('message', 'The garbage collection team is currently approaching your Barangay. Please prepare your waste for collection.') }}</textarea>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 10px;">

                            <button type="submit"
                                    style="background-color: var(--primary); color: #FFFFFF; border: none; padding: 12px; border-radius: 8px; font-weight: 700; cursor: pointer; text-align: center;">
                                <i class="fa-regular fa-paper-plane"></i>
                                Send Notification
                            </button>

                            <button type="reset"
                                    style="background-color: #FFFFFF; color: var(--text-dark); border: 1px solid #CBD5E1; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer; text-align: center;">
                                Clear
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </main>
    </div>

    {{-- ALERT DETAILS MODAL --}}
    <div class="modal-overlay" id="detailAlertModal">

        <div class="modal-box"
             style="max-width: 500px; background: #FFFFFF; padding: 24px; border-radius: 12px;">

            <div class="modal-header"
                 style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">

                <span id="detailTitle"
                      style="font-weight: 800; color: var(--primary); font-size: 18px;">
                    Alert Notification Details
                </span>

                <i class="fa-solid fa-xmark"
                   id="closeDetailModalIcon"
                   style="cursor: pointer; color: var(--text-muted);"></i>
            </div>

            <div style="display: flex; flex-direction: column; gap: 12px; font-size: 13.5px; color: var(--text-dark);">

                <div>
                    <strong>Timestamp:</strong>
                    <span id="detailTime"></span>
                </div>

                <div>
                    <strong>Target Barangay:</strong>
                    <span id="detailArea"></span>
                </div>

                <div>
                    <strong>Alert Type:</strong>
                    <span id="detailType"></span>
                </div>

                <div>
                    <strong>Sent By:</strong>
                    <span id="detailSentBy"></span>
                </div>

                <div style="margin-top: 8px;">
                    <strong>Full Message:</strong>

                    <p id="detailMsg"
                       style="margin-top: 4px; padding: 10px; background-color: #F8FAFC; border-radius: 8px; border: 1px solid #E2E8F0;">
                    </p>
                </div>
            </div>

            <div class="modal-footer"
                 style="display: flex; justify-content: flex-end; margin-top: 20px;">

                <button type="button"
                        class="btn-cancel"
                        id="closeDetailBtn"
                        style="background: #E2E8F0; border: none; padding: 8px 16px; border-radius: 6px; font-weight: 600; cursor: pointer;">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const mainTableView = document.getElementById('mainTableView');
            const formView = document.getElementById('formView');
            const openSendAlertView = document.getElementById('openSendAlertView');

            const searchInput = document.getElementById('searchInput');
            const areaFilter = document.getElementById('areaFilter');
            const typeFilter = document.getElementById('typeFilter');

            const detailModal = document.getElementById('detailAlertModal');
            const closeDetailBtn = document.getElementById('closeDetailBtn');
            const closeDetailModalIcon = document.getElementById('closeDetailModalIcon');

            const alertRows = document.querySelectorAll('.alert-row');
            const noFilterResults = document.getElementById('noFilterResults');

            if (openSendAlertView) {
                openSendAlertView.addEventListener('click', function () {
                    mainTableView.style.display = 'none';
                    formView.style.display = 'block';
                });
            }

            window.backToTableView = function () {
                formView.style.display = 'none';
                mainTableView.style.display = 'block';
            };

            function filterAlerts() {
                const searchValue = searchInput ? searchInput.value.toLowerCase().trim() : '';
                const selectedArea = areaFilter ? areaFilter.value : 'All';
                const selectedType = typeFilter ? typeFilter.value : 'All';

                let visibleCount = 0;

                alertRows.forEach(function (row) {
                    const rowArea = row.dataset.area || '';
                    const rowType = row.dataset.type || '';
                    const rowSearch = row.dataset.search || '';

                    const matchesSearch = rowSearch.includes(searchValue);
                    const matchesArea = selectedArea === 'All' || rowArea === selectedArea;
                    const matchesType = selectedType === 'All' || rowType === selectedType;

                    const isVisible = matchesSearch && matchesArea && matchesType;

                    row.style.display = isVisible ? '' : 'none';

                    if (isVisible) {
                        visibleCount++;
                    }
                });

                if (noFilterResults) {
                    noFilterResults.style.display =
                        alertRows.length > 0 && visibleCount === 0 ? '' : 'none';
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterAlerts);
            }

            if (areaFilter) {
                areaFilter.addEventListener('change', filterAlerts);
            }

            if (typeFilter) {
                typeFilter.addEventListener('change', filterAlerts);
            }

            function closeDetailModal() {
                if (detailModal) {
                    detailModal.classList.remove('active');
                }
            }

            alertRows.forEach(function (row) {
                row.addEventListener('click', function () {
                    document.getElementById('detailTime').textContent = row.dataset.timestamp || 'N/A';
                    document.getElementById('detailArea').textContent = row.dataset.area || 'N/A';
                    document.getElementById('detailType').textContent = row.dataset.type || 'N/A';
                    document.getElementById('detailSentBy').textContent = row.dataset.sentBy || 'N/A';
                    document.getElementById('detailMsg').textContent = row.dataset.message || 'No message available.';

                    detailModal.classList.add('active');
                });
            });

            if (closeDetailBtn) {
                closeDetailBtn.addEventListener('click', closeDetailModal);
            }

            if (closeDetailModalIcon) {
                closeDetailModalIcon.addEventListener('click', closeDetailModal);
            }

            if (detailModal) {
                detailModal.addEventListener('click', function (event) {
                    if (event.target === detailModal) {
                        closeDetailModal();
                    }
                });
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeDetailModal();
                }
            });

        });
    </script>

    <script src="{{ asset('assets/js/admin/collection-alerts.js') }}"></script>

</body>
</html>
