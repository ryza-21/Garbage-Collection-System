
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Account Settings | Garbage Collection System</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/header.css') }}">
</head>

<body>

@php
    $admin = auth()->user();
    $user = $admin;

    $adminName = $admin->name
        ?? trim(($admin->first_name ?? '') . ' ' . ($admin->last_name ?? ''))
        ?: 'Admin Panel';

    $adminAvatar = $admin->avatar_path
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
                src="{{ $adminAvatar }}"
                alt="Admin Profile"
                class="profile-avatar"
                id="sidebarAvatarTop"
            >

            <div class="profile-info">
                <span class="profile-name">
                    {{ $adminName }}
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

    <!-- LOGOUT -->
    <form method="POST"
          action="{{ route('logout') }}"
          style="margin: 0; padding: 0; width: 100%;">

        @csrf

        <button type="submit"
                class="profile-card"
                style="margin-bottom: 0; width: 100%; border: none; background: #217B80; cursor: pointer; display: flex; align-items: center; justify-content: space-between; text-align: left; padding: 12px 14px; border-radius: 12px; transition: background 0.2s;"
                onmouseover="this.style.background='#1D8085'"
                onmouseout="this.style.background='#217B80'"
                title="Click to Logout">

            <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">

                <img
                    src="{{ $adminAvatar }}"
                    alt="Admin Profile"
                    class="profile-avatar"
                    id="sidebarAvatarBottom"
                >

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

<!-- MAIN WRAPPER -->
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

        <h1 class="page-title">Account Settings</h1>

        <!-- PROFILE INFORMATION -->
        <section class="settings-card">

            <h2 class="card-section-title">1. Profile Information</h2>

            <div class="profile-section-body">

                <div class="profile-inputs-col">

                    <div class="input-group">

                        <div class="input-label-row">
                            <span class="input-label">Full Name</span>

                            <span class="verified-badge">
                                <i class="fa-regular fa-circle-check"></i>
                                Account
                            </span>
                        </div>

                        <div class="custom-input-box">

                            <input type="text"
                                   id="fullNameInput"
                                   value="{{ $user->name ?? '' }}"
                                   readonly>

                            <i class="fa-solid fa-lock lock-icon"></i>

                        </div>
                    </div>

                    <div class="input-group">

                        <label for="phoneInput" class="input-label">
                            Phone Number
                        </label>

                        <div class="custom-input-box">

                            <input type="text"
                                   id="phoneInput"
                                   value="{{ $user->phone ?? '' }}"
                                   placeholder="No phone number provided"
                                   maxlength="30">

                        </div>
                    </div>

                    <div class="input-group">

                        <label class="input-label" for="emailInput">
                            Email Address
                        </label>

                        <div class="custom-input-box">

                            <input type="email"
                                   id="emailInput"
                                   value="{{ $user->email ?? '' }}"
                                   readonly>

                            <i class="fa-solid fa-lock lock-icon"></i>

                        </div>
                    </div>

                </div>

                <!-- PROFILE AVATAR -->
                <div class="avatar-col">

                    <span class="avatar-label">Profile Avatar</span>

                    <img
                        src="{{ $adminAvatar }}"
                        alt="Admin Profile Avatar"
                        class="avatar-preview-img"
                        id="avatarPreview"
                    >

                    <button type="button"
                            class="btn-change-photo"
                            id="changePhotoBtn">

                        <i class="fa-solid fa-camera"></i>
                        Change Photo

                    </button>

                    <input type="file"
                           id="fileInput"
                           accept="image/png,image/jpeg"
                           hidden>

                </div>

            </div>
        </section>

        <!-- SERVICE AREA DETAILS -->
        <section class="settings-card">

            <h2 class="card-section-title">2. Service Area Details</h2>

            <div class="service-area-body">

                <div class="resident-area-info">

                    <span class="pill-tag">
                        <i class="fa-solid fa-building"></i>
                        Office Location
                    </span>

                    <div class="address-text">

                        <i class="fa-solid fa-location-dot"></i>

                        <div>
                            <strong>Garbage Collection System Office</strong>

                            <p style="margin: 6px 0 0; line-height: 1.7;">
                                Ground Floor, Surigao City Hall,<br>
                                Rizal Street, Surigao City,<br>
                                Surigao del Norte, Philippines.
                            </p>
                        </div>

                    </div>

                </div>

                <div class="schedule-card">

                    <div class="schedule-icon-box">
                        <i class="fa-solid fa-building-shield"></i>
                    </div>

                    <div class="schedule-details">

                        <span class="schedule-title">
                            System Operations
                        </span>

                        <div class="schedule-text">
                            Full Administrative Access<br>
                            Collection System Management
                        </div>

                    </div>

                </div>

            </div>
        </section>

        <!-- SECURITY -->
        <section class="settings-card">

            <h2 class="card-section-title">3. Security</h2>

            <div class="security-grid">

                <div class="security-left">

                    <div class="security-label">
                        <i class="fa-solid fa-lock"></i>
                        <span>Account Password</span>
                    </div>

                    <button type="button"
                            class="btn-change-password"
                            id="openPasswordModalBtn">

                        <i class="fa-solid fa-key"></i>
                        Change Password

                    </button>

                </div>

                <a href="#"
                   class="login-activity-link"
                   id="loginActivityLink">

                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Login Activity

                </a>

            </div>
        </section>

        <!-- PREFERENCES -->
        <section class="settings-card">

            <h2 class="card-section-title">4. Preferences</h2>

            <div class="preferences-body">

                <div class="pref-row">

                    <div class="pref-label">
                        <i class="fa-regular fa-bell"></i>
                        <span>Notifications</span>
                    </div>

                    <div class="checkbox-group">

                        <label class="checkbox-item">

                            <input type="checkbox"
                                   id="chkApproaching"
                                   {{ ($user->notify_approaching ?? true) ? 'checked' : '' }}>

                            <span>Email alerts for system reports</span>

                        </label>

                        <label class="checkbox-item">

                            <input type="checkbox"
                                   id="chkDelays"
                                   {{ ($user->notify_delays ?? true) ? 'checked' : '' }}>

                            <span>SMS alerts for critical collection issues</span>

                        </label>

                        <label class="checkbox-item">

                            <input type="checkbox"
                                   id="chkNewsletter"
                                   {{ ($user->newsletter ?? false) ? 'checked' : '' }}>

                            <span>Newsletter</span>

                        </label>

                    </div>
                </div>

                <div class="pref-divider"></div>

                <div class="pref-row">

                    <div class="pref-label">
                        <i class="fa-solid fa-globe"></i>
                        <span>Language</span>
                    </div>

                    <div class="language-select-box">

                        <select id="languageSelect">

                            <option value="en-US"
                                @selected(($user->language ?? 'en-US') === 'en-US')>
                                English (US)
                            </option>

                            <option value="en-UK"
                                @selected(($user->language ?? 'en-US') === 'en-UK')>
                                English (UK)
                            </option>

                            <option value="fil-PH"
                                @selected(($user->language ?? 'en-US') === 'fil-PH')>
                                Filipino (PH)
                            </option>

                        </select>

                        <i class="fa-solid fa-chevron-down"></i>

                    </div>

                </div>

            </div>
        </section>

        <!-- FOOTER ACTIONS -->
        <div class="footer-bar">

            <button type="button"
                    class="btn-delete-account"
                    id="deleteAccountBtn">

                <i class="fa-solid fa-trash"></i>
                Delete Account

            </button>

            <span class="footer-tech-brand">
                Powered by UrbanWasteTech
            </span>

            <button type="button"
                    class="btn-save-changes"
                    id="saveChangesBtn">

                <i class="fa-solid fa-floppy-disk"></i>
                Save Changes

            </button>

        </div>

    </main>
</div>

<!-- CHANGE PASSWORD MODAL -->
<div class="modal-overlay" id="passwordModal">

    <div class="modal-box">

        <div class="modal-header">

            <span>Change Password</span>

            <button type="button"
                    id="closePasswordModalIcon"
                    aria-label="Close password modal"
                    style="border:0;background:none;cursor:pointer;color:#718096;font-size:18px;">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

        <form class="modal-form" id="passwordForm">

            <div class="form-group">

                <label for="currPassword">Current Password</label>

                <input type="password"
                       id="currPassword"
                       required
                       autocomplete="current-password"
                       placeholder="Enter current password">

            </div>

            <div class="form-group">

                <label for="newPassword">New Password</label>

                <input type="password"
                       id="newPassword"
                       required
                       minlength="8"
                       autocomplete="new-password"
                       placeholder="Enter new password">

            </div>

            <div class="form-group">

                <label for="confirmPassword">Confirm New Password</label>

                <input type="password"
                       id="confirmPassword"
                       required
                       minlength="8"
                       autocomplete="new-password"
                       placeholder="Confirm new password">

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn-cancel"
                        id="cancelPasswordBtn">
                    Cancel
                </button>

                <button type="submit" class="btn-submit">

                    <i class="fa-solid fa-check"></i>
                    Update Password

                </button>

            </div>

        </form>
    </div>
</div>

<!-- TOAST NOTIFICATION -->
<div class="toast-notification" id="toastNotification">

    <i class="fa-solid fa-circle-check"></i>

    <span id="toastMessage">
        Account Settings saved successfully!
    </span>

</div>

<script src="{{ asset('assets/js/admin/accountsettings.js') }}" defer></script>

</body>
</html>
