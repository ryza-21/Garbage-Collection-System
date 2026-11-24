
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Garbage Collection System - Dashboard</title>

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

                        <button id="closeSidebar" type="button" class="lg:hidden text-teal-200 hover:text-white">
                            <i class="fa-solid fa-xmark text-xl"></i>
                        </button>
                    </div>

                    <div class="mx-4 mt-1 p-3 sidebar-card flex items-center space-x-3 border border-white/10">
                        <img src="{{ asset('assets/images/images.jpg') }}"
                             alt="{{ $user['name'] ?? 'Resident' }}"
                             class="w-10 h-10 rounded-full object-cover">

                        <div class="overflow-hidden">
                            <h3 class="font-bold text-xs text-white truncate">
                                {{ $user['name'] ?? 'Resident' }}
                            </h3>

                            <p class="text-[10px] text-teal-100/80 truncate" id="sidebarUserZone">
                                {{ $user['zone'] ?? 'No assigned zone' }} Resident
                            </p>
                        </div>
                    </div>

                    <div class="mt-7 px-4">
                        <p class="sidebar-nav-title px-3 mb-2 uppercase">NAVIGATION</p>

                        <nav class="space-y-1">
                            <a href="{{ route('user.dashboard') }}"
                               class="sidebar-nav-link flex items-center space-x-3 {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                                <i class="fa-solid fa-house sidebar-icon"></i>
                                <span>Dashboard</span>
                            </a>

                            <a href="{{ route('user.collection') }}"
                               class="sidebar-nav-link flex items-center space-x-3 {{ request()->routeIs('user.collection') ? 'active' : '' }}">
                                <i class="fa-regular fa-calendar sidebar-icon"></i>
                                <span>My Collection</span>
                            </a>

                            <a href="{{ route('user.report-problem') }}"
                               class="sidebar-nav-link flex items-center space-x-3 {{ request()->routeIs('user.report-problem') ? 'active' : '' }}">
                                <i class="fa-regular fa-circle-exclamation sidebar-icon"></i>
                                <span>Report Collection Problem</span>
                            </a>

                            <a href="{{ route('user.reports') }}"
                               class="sidebar-nav-link flex items-center space-x-3 {{ request()->routeIs('user.reports') ? 'active' : '' }}">
                                <i class="fa-regular fa-folder sidebar-icon"></i>
                                <span>My Reports</span>
                            </a>
                        </nav>
                    </div>
                </div>

                <div class="p-4">
                    <div class="p-3 sidebar-card flex items-center justify-between border border-white/10">

                        <div class="flex items-center space-x-3 overflow-hidden">
                            <img src="{{ asset('assets/images/images.jpg') }}"
                                 alt="{{ $user['name'] ?? 'Resident' }}"
                                 class="w-9 h-9 rounded-full object-cover">

                            <div class="overflow-hidden">
                                <h3 class="font-bold text-xs text-white truncate">
                                    {{ $user['name'] ?? 'Resident' }}
                                </h3>

                                <p class="text-[10px] text-teal-100/80 truncate" id="sidebarFooterZone">
                                    {{ $user['zone'] ?? 'No assigned zone' }} Resident
                                </p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                    class="text-teal-100 hover:text-white p-1.5 rounded-lg transition"
                                    title="Logout">
                                <i class="fa-solid fa-arrow-right-from-bracket text-sm"></i>
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-y-auto">

            <header class="bg-white border-b border-slate-200 px-6 lg:px-8 py-4 flex items-center justify-between shadow-xs">

                <div class="flex items-center space-x-4">
                    <button id="openSidebar" type="button" class="lg:hidden text-slate-600 hover:text-slate-900 focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>

                    <h2 class="page-header-title text-xl lg:text-2xl tracking-tight">
                        Dashboard Overview
                    </h2>
                </div>

                <div class="flex items-center space-x-4">

                    <a id="notifBtn"
                       href="{{ route('user.collection-alerts') }}"
                       class="relative w-10 h-10 bg-slate-50 border border-slate-200 rounded-full flex items-center justify-center text-slate-600 hover:bg-slate-100 transition focus:outline-none cursor-pointer"
                       title="View Collection Alerts">

                        <i class="fa-regular fa-bell text-base"></i>

                        <span id="notificationCount"
                              class="absolute -top-1 -right-1 bg-red-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full border-2 border-white {{ ($notificationCount ?? 0) > 0 ? '' : 'hidden' }}">
                            {{ $notificationCount ?? 0 }}
                        </span>
                    </a>

                    <a href="{{ route('user.accountsettings') }}"
                       class="flex items-center space-x-3 border-l pl-4 border-slate-200"
                       style="text-decoration: none; color: inherit; cursor: pointer;">

                        <img src="{{ asset('assets/images/images.jpg') }}"
                             class="w-9 h-9 rounded-full object-cover"
                             alt="User Avatar">

                        <div class="text-sm hidden sm:block">
                            <span class="font-bold text-slate-800 text-xs block">
                                Welcome, <span id="headerUserName">{{ $user['name'] ?? 'Resident' }}</span>
                            </span>

                            <p class="text-[11px] text-slate-400">
                                <span id="headerUserZone">{{ $user['zone'] ?? 'No assigned zone' }}</span>
                                &bull; Account
                                <span id="headerUserAccount">{{ $user['account'] ?? 'N/A' }}</span>
                            </p>
                        </div>
                    </a>

                </div>
            </header>

            <main class="p-6 lg:p-8 space-y-8">

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- CURRENT COLLECTION -->
                    <div class="bg-white rounded-xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">

                        <div>
                            <div class="flex items-center space-x-2 text-slate-500 text-[11px] font-bold uppercase tracking-wider mb-3">
                                <i class="fa-regular fa-calendar text-sm"></i>
                                <span>Current Collection</span>
                            </div>

                            <h3 id="collectionDate" class="text-2xl font-bold text-slate-900 mb-1 tracking-tight">
                                {{ $currentCollection['date'] ?? 'No schedule available' }}
                            </h3>

                            <p class="text-xs text-slate-500">
                                Time: <span id="collectionTime">{{ $currentCollection['time'] ?? 'Not specified' }}</span>
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center space-x-2">
                            <span id="collectionStatusDot" class="w-2 h-2 rounded-full bg-emerald-500"></span>

                            <span id="collectionStatus" class="text-xs font-semibold text-emerald-700">
                                {{ $currentCollection['status'] ?? 'No schedule assigned' }}
                            </span>
                        </div>

                    </div>

                    <!-- ACTIVE ALERT -->
                    <div class="bg-[#E6F8F2] rounded-xl p-6 border border-[#C5EFE3] shadow-xs flex flex-col justify-between">

                        <div>
                            <div class="flex items-center space-x-2 text-[#165F63] text-[11px] font-bold uppercase tracking-wider mb-3">
                                <i class="fa-solid fa-truck text-sm"></i>
                                <span>Active Alert</span>
                            </div>

                            <div id="activeAlertContent">
                                @if(!empty($activeAlert))
                                    <h3 class="text-xl font-bold text-slate-900 mb-1 tracking-tight">
                                        {{ $activeAlert['title'] ?? 'Collection Alert' }}
                                    </h3>

                                    <p class="text-xs text-slate-600 leading-relaxed">
                                        {{ $activeAlert['message'] ?? 'Please check your collection alerts.' }}
                                    </p>
                                @else
                                    <h3 class="text-xl font-bold text-slate-900 mb-1 tracking-tight">
                                        No Active Alert
                                    </h3>

                                    <p class="text-xs text-slate-600 leading-relaxed">
                                        There are currently no collection alerts for your assigned zone.
                                    </p>
                                @endif
                            </div>
                        </div>

                    </div>

                    <!-- QUICK ACTIONS -->
                    <div class="bg-white rounded-xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between md:col-span-2 lg:col-span-1">

                        <div>
                            <div class="flex items-center space-x-2 text-slate-500 text-[11px] font-bold uppercase tracking-wider mb-4">
                                <i class="fa-solid fa-bolt text-sm"></i>
                                <span>Quick Actions</span>
                            </div>

                            <div class="space-y-2.5">

                                <a href="{{ route('user.report-problem') }}"
                                   class="w-full text-left px-4 py-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold flex items-center space-x-2.5 transition block">
                                    <i class="fa-regular fa-triangle-exclamation text-slate-500"></i>
                                    <span>Report Uncollected Waste</span>
                                </a>

                                <a href="{{ route('user.collection') }}"
                                   class="w-full text-left px-4 py-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold flex items-center space-x-2.5 transition block">
                                    <i class="fa-regular fa-clock-rotate-left text-slate-500"></i>
                                    <span>View Service History</span>
                                </a>

                            </div>
                        </div>

                    </div>

                </div>

                <!-- RECENT COLLECTION ACTIVITY -->
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">

                    <div class="px-6 py-4 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 text-base">
                            Recent Collection Activity &amp; Reports Status
                        </h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[650px]">

                            <thead>
                                <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-500 uppercase tracking-wider bg-slate-50/70">
                                    <th class="py-3 px-6">ACTIVITY / ITEM</th>
                                    <th class="py-3 px-6">SCHEDULE DATE</th>
                                    <th class="py-3 px-6">TYPE</th>
                                    <th class="py-3 px-6">STATUS / UPDATES</th>
                                    <th class="py-3 px-6">RESOLUTION</th>
                                </tr>
                            </thead>

                            <tbody id="activitiesTable" class="divide-y divide-slate-100 text-xs text-slate-700">

                                @forelse($activities ?? [] as $activity)
                                    <tr class="hover:bg-slate-50/50 transition">

                                        <td class="py-4 px-6 font-medium">
                                            <div class="flex items-center space-x-3">
                                                @if(($activity['icon'] ?? '') === 'truck')
                                                    <span class="text-[#165F63] text-sm">
                                                        <i class="fa-solid fa-truck"></i>
                                                    </span>
                                                @else
                                                    <span class="text-amber-500 text-sm">
                                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                                    </span>
                                                @endif

                                                <span class="text-slate-900 font-semibold">
                                                    {{ $activity['item'] ?? 'Activity' }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="py-4 px-6 text-slate-500">
                                            {{ $activity['date'] ?? 'N/A' }}
                                        </td>

                                        <td class="py-4 px-6 text-slate-500">
                                            {{ $activity['type'] ?? 'N/A' }}
                                        </td>

                                        <td class="py-4 px-6">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold {{ $activity['status_color'] ?? 'bg-slate-100 text-slate-600' }}">
                                                {{ $activity['status'] ?? 'Pending' }}
                                            </span>
                                        </td>

                                        <td class="py-4 px-6 text-slate-600">
                                            {{ $activity['resolution'] ?? 'No update yet' }}
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 px-6 text-center text-slate-400">
                                            No collection activities or reports found for your assigned zone.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                </div>

            </main>
        </div>
    </div>

   <script>
    window.dashboardDataUrl = "{{ route('user.dashboard.data') }}";
</script>

<script src="{{ asset('assets/js/users/dashboard.js') }}"></script>
</body>
</html>
