<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - Collection Alerts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#F0F4F4] font-sans antialiased text-slate-800">

    <div class="flex h-screen overflow-hidden">

        <div id="sidebarBackdrop" class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden"></div>

        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-30 w-[270px] bg-[#165F63] text-white flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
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

                    <div class="mx-4 mt-1 p-3 bg-white/15 rounded-xl flex items-center space-x-3 border border-white/10">
                        <img src="{{ asset('assets/images/images.jpg') }}" alt="{{ $user['name'] ?? 'Resident' }}" class="w-10 h-10 rounded-full object-cover">
                        <div class="overflow-hidden">
                            <h3 class="font-bold text-xs text-white truncate">{{ $user['name'] ?? 'Resident' }}</h3>
                            <p class="text-[10px] text-teal-100/80 truncate">{{ $user['zone'] ?? 'Zone B-4' }} Resident</p>
                        </div>
                    </div>

                    <div class="mt-7 px-4">
                        <p class="text-[10px] font-bold text-teal-200/60 uppercase tracking-wider px-3 mb-2">NAVIGATION</p>
                        <nav class="space-y-1.5">
                            <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-white font-bold hover:bg-white/10 text-xs transition">
                                <i class="fa-solid fa-house text-sm w-5"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('user.collection') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-white font-bold hover:bg-white/10 text-xs transition">
                                <i class="fa-regular fa-calendar text-sm w-5"></i>
                                <span>My Collection</span>
                            </a>
                            <a href="{{ route('user.report-problem') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-white font-bold hover:bg-white/10 text-xs transition">
                                <i class="fa-regular fa-circle-exclamation text-sm w-5"></i>
                                <span>Report Collection Problem</span>
                            </a>
                            <a href="{{ route('user.reports') }}" class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl text-white font-bold hover:bg-white/10 text-xs transition">
                                <i class="fa-regular fa-folder text-sm w-5"></i>
                                <span>My Reports</span>
                            </a>
                        </nav>
                    </div>
                </div>

                <div class="p-4">
                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0 w-full">
                        @csrf
                        <button type="submit" class="p-3 bg-[#217B80] hover:bg-[#1D8085] rounded-xl flex items-center justify-between border border-white/10 w-full text-left transition cursor-pointer">
                            <div class="flex items-center space-x-3 overflow-hidden">
                                <img src="{{ asset('assets/images/images.jpg') }}" alt="{{ $user['name'] ?? 'Resident' }}" class="w-9 h-9 rounded-full object-cover">
                                <div class="overflow-hidden">
                                    <h3 class="font-bold text-xs text-white truncate">{{ $user['name'] ?? 'Resident' }}</h3>
                                    <p class="text-[10px] text-teal-100/80 truncate">{{ $user['zone'] ?? 'Zone B-4' }} Resident</p>
                                </div>
                            </div>
                            <div class="text-white text-sm pr-1">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </div>
                        </button>
                    </form>
                </div>

            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-y-auto">

            <header class="bg-white border-b border-slate-200 px-6 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <button id="openSidebar" class="lg:hidden text-slate-600 hover:text-slate-900 focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-xl lg:text-2xl font-bold text-[#165F63] tracking-tight uppercase">COLLECTION ALERTS</h2>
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

            <main class="p-6 lg:p-8 space-y-6">
                <div class="space-y-1">
                    <h3 class="text-xl font-bold text-slate-800 tracking-tight">Collection Alerts</h3>
                    <p class="text-xs text-slate-500">Current updates about collection activity.</p>
                </div>

                <div class="space-y-4">
                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-5 relative">
                        <div class="flex items-start justify-between">
                            <div class="space-y-1">
                                <div class="flex items-center space-x-2 text-amber-600 font-bold text-xs tracking-wide">
                                    <i class="fa-solid fa-bell text-sm"></i>
                                    <span>COLLECTION APPROACHING</span>
                                </div>
                                <h4 class="text-xs font-semibold text-slate-700">Zone 2 - Route B</h4>
                                <p class="text-xs text-slate-600">The collection team is approaching your area.</p>
                                <p class="text-[11px] text-slate-400 pt-1">Today, 8:30 AM</p>
                            </div>
                            <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full absolute top-6 right-6"></span>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-5 relative">
                        <div class="flex items-start justify-between">
                            <div class="space-y-1">
                                <div class="flex items-center space-x-2 text-[#165F63] font-bold text-xs tracking-wide">
                                    <i class="fa-solid fa-truck text-sm"></i>
                                    <span>COLLECTION ONGOING</span>
                                </div>
                                <h4 class="text-xs font-semibold text-slate-700">Zone 1 - Route A</h4>
                                <p class="text-xs text-slate-600">Collection is currently ongoing in your area.</p>
                                <p class="text-[11px] text-slate-400 pt-1">Today, 9:05 AM</p>
                            </div>
                            <span class="w-2.5 h-2.5 bg-slate-300 rounded-full absolute top-6 right-6"></span>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-5 relative">
                        <div class="flex items-start justify-between">
                            <div class="space-y-1">
                                <div class="flex items-center space-x-2 text-emerald-600 font-bold text-xs tracking-wide">
                                    <i class="fa-solid fa-circle-check text-sm"></i>
                                    <span>COLLECTION COMPLETED</span>
                                </div>
                                <h4 class="text-xs font-semibold text-slate-700">Zone 3 - Route C</h4>
                                <p class="text-xs text-slate-600">Collection activity in your area has been completed.</p>
                                <p class="text-[11px] text-slate-400 pt-1">Yesterday, 11:20 AM</p>
                            </div>
                            <span class="w-2.5 h-2.5 bg-slate-300 rounded-full absolute top-6 right-6"></span>
                        </div>
                    </div>
                </div>
            </main>

        </div>
    </div>

    <script src="{{ asset('assets/js/users/collection-alerts.js') }}"></script>
</body>
</html>