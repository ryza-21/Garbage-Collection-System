<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - My Reports</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/all-user.css') }}">
</head>
<body class="antialiased text-slate-800">

    <div class="flex h-screen overflow-hidden">
        <div id="sidebarBackdrop" class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden"></div>

        <aside id="sidebar" class="app-sidebar fixed lg:static inset-y-0 left-0 z-30 text-white flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
            <div class="flex-1 flex flex-col justify-between overflow-y-auto">
                <div>
                
                    <div class="px-5 py-6 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-white/10 p-2.5 rounded-xl text-white flex items-center justify-center w-10 h-10 border border-white/10">
                                <i class="fa-solid fa-trash-can text-lg"></i>
                            </div>
                            <div>
                                <h1 class="font-bold text-sm tracking-tight leading-snug">Garbage Collection</h1>
                                <p class="text-[11px] text-teal-100/70 font-normal">System</p>
                            </div>
                        </div>
                        <button id="closeSidebar" class="lg:hidden text-teal-200 hover:text-white">
                            <i class="fa-solid fa-xmark text-xl"></i>
                        </button>
                    </div>

                    <div class="mx-4 mt-1 p-3 sidebar-card flex items-center space-x-3 border border-white/10">
                        <img src="{{ asset('assets/images/images.jpg') }}" alt="{{ $user['name'] ?? 'Resident' }}" class="w-10 h-10 rounded-full object-cover">
                        <div class="overflow-hidden">
                            <h3 class="font-bold text-xs text-white truncate">{{ $user['name'] ?? 'Resident' }}</h3>
                            <p class="text-[10px] text-teal-100/80 truncate">{{ $user['zone'] ?? 'Zone B-4' }} Resident</p>
                        </div>
                    </div>

                    <div class="mt-7 px-4">
                        <p class="sidebar-nav-title px-3 mb-2 uppercase">NAVIGATION</p>
                        <nav class="space-y-1">
                            <a href="{{ route('user.dashboard') }}" class="sidebar-nav-link flex items-center space-x-3 {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                                <i class="fa-solid fa-house sidebar-icon"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('user.collection') }}" class="sidebar-nav-link flex items-center space-x-3 {{ request()->routeIs('user.collection') ? 'active' : '' }}">
                                <i class="fa-regular fa-calendar sidebar-icon"></i>
                                <span>My Collection</span>
                            </a>
                             <a href="{{ route('user.report-problem') }}"
                           class="sidebar-nav-link flex items-center space-x-3 {{ request()->routeIs('user.report-problem') ? 'active' : '' }}">

                            <i class="fa-solid fa-circle-exclamation sidebar-icon"></i>
                            <span>Report Collection Problem</span>

                        </a>
                            <a href="{{ route('user.reports') }}" class="sidebar-nav-link flex items-center space-x-3 {{ request()->routeIs('user.reports') ? 'active' : '' }}">
                                <i class="fa-regular fa-folder sidebar-icon"></i>
                                <span>My Reports</span>
                            </a>
                        </nav>
                    </div>
                </div>

                <div class="p-4">
                    <div class="p-3 sidebar-card flex items-center justify-between border border-white/10">
                        <div class="flex items-center space-x-3 overflow-hidden">
                            <img src="{{ asset('assets/images/images.jpg') }}" alt="{{ $user['name'] ?? 'Resident' }}" class="w-9 h-9 rounded-full object-cover">
                            <div class="overflow-hidden">
                                <h3 class="font-bold text-xs text-white truncate">{{ $user['name'] ?? 'Resident' }}</h3>
                                <p class="text-[10px] text-teal-100/80 truncate">{{ $user['zone'] ?? 'Zone B-4' }} Resident</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-teal-100 hover:text-white p-1.5 rounded-lg transition" title="Logout">
                                <i class="fa-solid fa-arrow-right-from-bracket text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-y-auto">

            <header class="bg-white border-b border-slate-200 px-6 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <button id="openSidebar" class="lg:hidden text-slate-600 hover:text-slate-900 focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <h2 class="page-header-title text-xl lg:text-2xl tracking-tight uppercase">MY REPORTS</h2>
                </div>

                <div class="flex items-center space-x-4">
                    <a id="notifBtn" href="{{ route('user.collection-alerts') }}" class="relative w-10 h-10 bg-slate-50 border border-slate-200 rounded-full flex items-center justify-center text-slate-600 hover:bg-slate-100 transition focus:outline-none cursor-pointer" title="View Collection Alerts">
                        <i class="fa-regular fa-bell text-base"></i>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full border-2 border-white">1</span>
                    </a>

                    <a href="{{ route('user.accountsettings') }}" class="flex items-center space-x-3 border-l pl-4 border-slate-200" style="text-decoration: none; color: inherit; cursor: pointer;">
                        <img src="{{ asset('assets/images/images.jpg') }}" class="w-9 h-9 rounded-full object-cover" alt="User Avatar">
                        <div class="text-sm hidden sm:block">
                            <span class="font-bold text-slate-800 text-xs block">Welcome, {{ $user['name'] ?? 'Resident' }}</span>
                            <p class="text-[11px] text-slate-400">{{ $user['zone'] ?? 'Zone B-4' }} &bull; Account {{ $user['account'] ?? '#4802' }}</p>
                        </div>
                    </a>
                </div>
            </header>

            <main class="p-6 lg:p-8">

                <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
                    
                    <div class="px-6 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 text-base">All Submitted Reports</h3>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                                </span>
                                <input type="text" id="reportSearch" placeholder="Search reports..." class="bg-slate-100/80 text-xs text-slate-700 pl-8 pr-3 py-2 rounded-lg focus:outline-none focus:ring-1 focus:ring-[#165F63] w-44 md:w-52 border border-slate-200/60">
                            </div>

                            <div class="relative">
                                <select id="statusFilter" class="bg-slate-100/80 border border-slate-200/60 text-xs text-slate-700 font-medium py-2 pl-3 pr-7 rounded-lg focus:outline-none appearance-none cursor-pointer">
                                    <option value="">by Status</option>
                                    <option value="Under Verification">Under Verification</option>
                                    <option value="Resolved">Resolved</option>
                                    <option value="Closed">Closed</option>
                                    <option value="Escalated">Escalated</option>
                                </select<select id="statusFilter" class="bg-slate-100/80 border border-slate-200/60 text-xs text-slate-700 font-medium py-2 pl-3 pr-7 rounded-lg focus:outline-none appearance-none cursor-pointer">
    <option value="">All Statuses</option>
    <option value="New">New</option>
    <option value="Under Review">Under Review</option>
    <option value="Resolved">Resolved</option>
</select>
                                <span class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none text-slate-500">
                                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse" id="reportsTable">
                            <thead>
                                <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-500 uppercase tracking-wider bg-slate-50/70">
                                    <th class="py-3 px-6">REPORT ID</th>
                                    <th class="py-3 px-4">DATE REPORTED</th>
                                    <th class="py-3 px-4">AREA</th>
                                    <th class="py-3 px-4">REPORT TYPE</th>
                                    <th class="py-3 px-4">CURRENT STATUS</th>
                                    <th class="py-3 px-4">ADMIN REMARKS</th>
                                    <th class="py-3 px-4">FOLLOW-UP ACTION</th>
                                    <th class="py-3 px-6">RESOLUTION DATE</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @foreach($reports as $report)
                                <tr class="report-row hover:bg-slate-50/50 transition">
                                    <td class="py-4 px-6 font-bold text-[#165F63] whitespace-nowrap">{{ $report['id'] }}</td>
                                    <td class="py-4 px-4 text-slate-600 whitespace-nowrap">{{ $report['date_reported'] }}</td>
                                    <td class="py-4 px-4 text-slate-600 whitespace-nowrap">{{ $report['area'] }}</td>
                                    <td class="py-4 px-4 text-slate-800 font-medium whitespace-nowrap">{{ $report['type'] }}</td>
                                    <td class="py-4 px-4 whitespace-nowrap status-cell">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold {{ $report['status_bg'] }}">
                                            {{ $report['status'] }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-slate-600 max-w-xs">{{ $report['admin_remarks'] }}</td>
                                    <td class="py-4 px-4 text-slate-600 max-w-xs">{{ $report['follow_up'] }}</td>
                                    <td class="py-4 px-6 {{ $report['resolution_date'] == '(Pending)' ? 'text-slate-400 italic' : 'text-slate-700 font-medium' }} whitespace-nowrap">
                                        {{ $report['resolution_date'] }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

            </main>
        </div>

    </div>

    <script src="{{ asset('assets/js/users/reports.js') }}"></script>
</body>
</html>