
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - Report Action & Resolution</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/all-admin.css') }}">

    <style>
        .view-section { display: none; }
        .view-section.active { display: block; }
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

        <header class="top-header">
            <div class="top-header-left">
                <button class="menu-toggle-btn" id="menuToggleBtn">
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
                <p>{{ session('success') }}</p>
            @endif

            @if($errors->any())
                <div>
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div id="listViewSection" class="view-section active">
                <h2 class="content-heading">Report Action & Resolution</h2>

                <div class="reports-card">
                    <div class="card-toolbar">
                        <div class="card-title">Action & Resolution List</div>
                        <button type="button" class="btn-primary-action" id="recordActionBtn">
                            Record New Action
                        </button>
                    </div>

                    <div class="filter-row">
                        <div class="search-input-wrapper">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="searchInput" placeholder="Search...">
                        </div>

                        <div class="filter-controls">
                            <button type="button" class="btn-filter-icon">
                                Filter
                            </button>

                            <select id="statusFilter" class="select-filter">
                                <option value="all">Status ∨</option>
                                <option value="Resolved">Resolved</option>
                                <option value="Action Taken">Action Taken</option>
                            </select>

                            <select id="dateFilter" class="select-filter">
                                <option value="all">Date ∨</option>
                                @foreach($actionData->unique('date') as $item)
                                    <option value="{{ $item['date'] }}">{{ $item['date'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Report ID</th>
                                    <th>Reported Problem</th>
                                    <th>Action Taken</th>
                                    <th>Date of Action</th>
                                    <th>Final Status</th>
                                </tr>
                            </thead>

                            <tbody id="actionsTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="formViewSection" class="view-section">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                    <button type="button" id="backToListBtn" style="background: #0D9488; border: none; width: 36px; height: 36px; border-radius: 50%; color: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <h2 class="content-heading" style="margin-bottom: 0;">Report Action & Resolution</h2>
                </div>

                <div class="reports-card" style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                    <div class="card-toolbar" style="border-bottom: 1px solid #F1F5F9; padding-bottom: 12px; margin-bottom: 20px;">
                        <div class="card-title" style="color: #0F766E; font-size: 16px; font-weight: 700;">Report Action & Resolution Details</div>
                    </div>

                    <form id="actionForm" method="POST" action="{{ route('admin.action-resolution.store') }}">
                        @csrf

                        <div style="display: flex; flex-direction: column; gap: 16px;">

                            <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Report Reference</label>
                                <input type="text" id="formReportId" name="report_id" placeholder="e.g. R-004" value="{{ old('report_id') }}" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; background: #F8FAFC;" required>
                            </div>

                            <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Reported Problem</label>
                                <input type="text" id="formProblem" name="problem" placeholder="Enter reported problem..." value="{{ old('problem') }}" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; background: #F8FAFC;" required>
                            </div>

                            <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Zone</label>
                                <input type="text" id="formZone" name="zone" placeholder="Enter zone..." value="{{ old('zone') }}" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; background: #F8FAFC;">
                            </div>

                            <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Report Date</label>
                                <input type="date" id="formReportDate" name="report_date" value="{{ old('report_date') }}" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; background: #F8FAFC;">
                            </div>

                            <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Action Taken</label>
                                <select id="formAction" name="action_taken" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; background: #F8FAFC;" required>
                                    <option value="" disabled selected>Select action taken</option>
                                    <option value="Collection team instructed to return">Collection team instructed to return</option>
                                    <option value="Remaining waste included in next collection">Remaining waste included in next collection</option>
                                    <option value="Collection personnel informed">Collection personnel informed</option>
                                </select>
                            </div>

                            <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Action/Update Details</label>
                                <textarea id="formActionDetails" name="action_details" rows="3" placeholder="Describe update details..." style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; background: #F8FAFC; resize: vertical;">{{ old('action_details') }}</textarea>
                            </div>

                            <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Date of Action</label>
                                <input type="date" id="formDate" name="action_date" value="{{ old('action_date') }}" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; background: #F8FAFC;" required>
                            </div>

                            <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Final Status</label>
                                <select id="formStatus" name="final_status" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; background: #F8FAFC;" required>
                                    <option value="" disabled selected>Select status</option>
                                    <option value="Resolved">Resolved</option>
                                    <option value="Action Taken">Action Taken</option>
                                </select>
                            </div>

                            <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Resolution Details</label>
                                <textarea id="formResolutionDetails" name="resolution_details" rows="3" placeholder="Describe resolution details..." style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13px; background: #F8FAFC; resize: vertical;">{{ old('resolution_details') }}</textarea>
                            </div>

                        </div>

                        <div style="display: flex; gap: 12px; margin-top: 24px;">
                            <button type="submit" id="saveUpdateBtn" style="background: #0F766E; color: #FFFFFF; border: none; padding: 10px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; flex: 1; height: 42px;">Save Update</button>

                            <button type="button" id="clearFormBtn" style="background: #FFFFFF; color: #334155; border: 1px solid var(--border-color); padding: 10px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; flex: 1; height: 42px;">Clear Form</button>
                        </div>

                    </form>
                </div>
            </div>

        </main>
    </div>

    <script type="application/json" id="actionData">@json($actionData)</script>
    <script src="{{ asset('assets/js/admin/action-resolution.js') }}"></script>

</body>
</html>
