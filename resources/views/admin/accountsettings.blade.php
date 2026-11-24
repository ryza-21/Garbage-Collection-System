<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - Account Settings</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/header.css') }}">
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

        <form method="POST" action="{{ route('logout') }}" style="margin: 0; padding: 0; width: 100%;">
            @csrf
            <button type="submit" class="profile-card" style="margin-bottom: 0; width: 100%; border: none; background: #217B80; cursor: pointer; display: flex; align-items: center; justify-content: space-between; text-align: left; padding: 12px 14px; border-radius: 12px; transition: background 0.2s;" onmouseover="this.style.background='#1D8085'" onmouseout="this.style.background='#217B80'" title="Click to Logout">
                <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                    <img src="https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg" alt="Admin Profile" class="profile-avatar">
                    <div class="profile-info" style="display: flex; flex-direction: column; text-align: left;">
                        <span class="profile-name" style="color: #FFFFFF; font-size: 13.5px; font-weight: 700;">Admin Panel</span>
                        <span class="profile-role" style="color: rgba(255, 255, 255, 0.75); font-size: 11px;">System Administrator</span>
                    </div>
                </div>
                <div style="color: #FFFFFF; font-size: 15px; padding-right: 4px;">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </div>
            </button>
        </form>
    </aside>

    <div class="main-wrapper">
     <header class="top-header" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 30px; background: #ffffff; border-bottom: 1px solid #e2e8f0; width: 100%; box-sizing: border-box;">
    <!-- Left Section: Toggle & Title -->
    <div class="top-header-left" style="display: flex; align-items: center; gap: 15px;">
        <button class="menu-toggle-btn" id="menuToggleBtn" type="button"
                aria-label="Open navigation menu" aria-controls="sidebar" aria-expanded="false"
                style="background: none; border: none; font-size: 18px; cursor: pointer; color: #334155;">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>
        <h1 class="page-title-main" style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0;">ADMIN CONTROL CENTER</h1>
    </div>

    <!-- Right Section: Search, Notifications, and Profile -->
    <div class="top-header-right" style="display: flex; align-items: center; gap: 20px;">
        <!-- Search Box -->
        <div class="header-search" style="position: relative; display: flex; align-items: center;">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true" style="position: absolute; left: 12px; color: #94a3b8; font-size: 14px;"></i>
            <input type="search" id="headerSearchInput"
                   aria-label="Search reports"
                   placeholder="Search reports, residents, areas..."
                   style="padding: 8px 12px 8px 35px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; outline: none; width: 240px; background: #f8fafc;">
        </div>

        <!-- Notification Bell -->
        <a href="{{ route('admin.notifications') }}" class="header-notification" style="position: relative; text-decoration: none; color: #334155; display: flex; align-items: center; justify-content: center; width: 38px; height: 38px; background: #f1f5f9; border-radius: 50%;">
            <i class="fa-regular fa-bell" style="font-size: 16px;"></i>
            <span class="header-notification-badge" style="position: absolute; top: -4px; right: -4px; background-color: #ef4444; color: white; font-size: 9px; font-weight: 700; padding: 2px 5px; border-radius: 10px; line-height: 1;">5</span>
        </a>

        <!-- Admin Profile Info -->
        <a href="{{ route('admin.account-settings') }}" class="header-user" style="text-decoration: none; color: inherit; cursor: pointer; display: flex; align-items: center; gap: 12px; border-left: 1px solid #e2e8f0; padding-left: 15px;">
            <img src="{{ $user->avatar ?? 'https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg' }}" alt="Admin System" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover;">
            <div class="header-user-info" style="display: flex; flex-direction: column;">
                <span class="header-user-name" style="font-size: 13px; font-weight: 700; color: #1e293b;">{{ $user->name ?? 'Admin System' }}</span>
                <span class="header-user-role" style="font-size: 11px; color: #64748b;">ID: #ADM-{{ $user->id ?? '009' }} &bull; Root Level</span>
            </div>
        </a>
    </div>
</header>

        <main class="content-area">
            
            <h1 class="page-title">Account Settings</h1>

            <section class="settings-card">
                <h2 class="card-section-title">1. Profile Information</h2>
                <div class="profile-section-body">
                    
                    <div class="profile-inputs-col">
                        <div class="input-group">
                            <div class="input-label-row">
                                <span class="input-label">Full Name</span>
                                <span class="verified-badge">
                                    <i class="fa-regular fa-circle-check"></i> Verified
                                </span>
                            </div>
                            <div class="custom-input-box">
                                <input type="text" id="fullNameInput" value="{{ $user->name ?? 'Admin User' }}">
                                <i class="fa-solid fa-lock lock-icon"></i>
                            </div>
                        </div>

                        <div class="input-group">
                            <span class="input-label">Phone Number</span>
                            <div class="custom-input-box">
                                <input type="text" id="phoneInput" value="{{ $user->phone ?? '+63 917 123 4567' }}">
                            </div>
                        </div>
                    </div>

                    <div class="avatar-col">
                        <span class="avatar-label">Profile Avatar</span>
                        <img src="{{ $user->avatar ?? 'https://d2zp5xs5cp8zlg.cloudfront.net/image-79322-800.jpg' }}" alt="Profile Avatar" class="avatar-preview-img" id="avatarPreview">
                        <button class="btn-change-photo" id="changePhotoBtn">Change Photo</button>
                        <input type="file" id="fileInput" accept="image/*" style="display: none;">
                    </div>

                </div>
            </section>

            <section class="settings-card">
                <h2 class="card-section-title">2. Service Area Details</h2>
                <div class="service-area-body">
                    
                    <div class="resident-area-info">
                        <span class="pill-tag">System Zone</span>
                        <div class="address-text">
                            <i class="fa-solid fa-location-dot"></i>
                            <span>{{ $user->address ?? 'Administrator Headquarters, Metro City' }}</span>
                        </div>
                    </div>

                    <div class="schedule-card">
                        <div class="schedule-icon-box">
                            <i class="fa-regular fa-calendar-days"></i>
                        </div>
                        <div class="schedule-details">
                            <span class="schedule-title">System Operations Schedule</span>
                            <div class="schedule-text">
                                &bull; Full Administrative Access<br>
                                &bull; Real-time Monitoring Active
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <section class="settings-card">
                <h2 class="card-section-title">3. Security</h2>
                <div class="security-grid">
                    
                    <div class="security-left">
                        <div class="security-label">
                            <i class="fa-solid fa-lock" style="color: var(--text-muted);"></i>
                            <span>Change Password</span>
                        </div>
                        <button class="btn-change-password" id="openPasswordModalBtn">Change Password</button>
                    </div>

                    <a href="#" class="login-activity-link" id="loginActivityLink">Login Activity</a>

                </div>
            </section>

            <section class="settings-card">
                <h2 class="card-section-title">4. Preferences</h2>
                <div class="preferences-body">
                    
                    <div class="pref-row">
                        <div class="pref-label">
                            <i class="fa-regular fa-bell" style="color: var(--text-muted);"></i>
                            <span>Notifications</span>
                        </div>
                        <div class="checkbox-group">
                            <label class="checkbox-item">
                                <input type="checkbox" checked id="chkApproaching">
                                <span>Email alerts for system reports</span>
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" checked id="chkDelays">
                                <span>SMS alerts for critical collection issues</span>
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" id="chkNewsletter">
                                <span>Newsletter</span>
                            </label>
                        </div>
                    </div>

                    <div class="pref-divider"></div>

                    <div class="pref-row" style="align-items: center;">
                        <div class="pref-label">
                            <i class="fa-solid fa-globe" style="color: var(--text-muted);"></i>
                            <span>Language</span>
                        </div>
                        <div class="language-select-box">
                            <select id="languageSelect">
                                <option value="en-US">English (US)</option>
                                <option value="en-UK">English (UK)</option>
                                <option value="fil-PH">Filipino (PH)</option>
                            </select>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </div>

                </div>
            </section>

            <div class="footer-bar">
                <button class="btn-delete-account" id="deleteAccountBtn">Delete Account</button>
                <span class="footer-tech-brand">Powered by UrbanWasteTech</span>
                <button class="btn-save-changes" id="saveChangesBtn">Save Changes</button>
            </div>

        </main>
    </div>

    <div class="modal-overlay" id="passwordModal">
        <div class="modal-box">
            <div class="modal-header">
                <span>Change Password</span>
                <i class="fa-solid fa-xmark" id="closePasswordModalIcon" style="cursor: pointer; color: var(--text-muted);"></i>
            </div>
            <form class="modal-form" id="passwordForm">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" id="currPassword" required placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" id="newPassword" required placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" id="confirmPassword" required placeholder="••••••••">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" id="cancelPasswordBtn">Cancel</button>
                    <button type="submit" class="btn-submit">Update Password</button>
                </div>
            </form>
        </div>
    </div>

    <div class="toast-notification" id="toastNotification">
        <i class="fa-solid fa-circle-check"></i>
        <span id="toastMessage">Account Settings saved successfully!</span>
    </div>

   <script src="{{ asset('assets/js/admin/accountsettings.js') }}"></script>
</body>
</html>