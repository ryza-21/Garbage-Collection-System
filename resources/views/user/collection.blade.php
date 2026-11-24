<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - My Collection</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/all-user.css') }}">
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
                            <a href="{{ route('user.report-problem') }}" class="sidebar-nav-link flex items-center space-x-3 {{ request()->routeIs('user.report-problem') ? 'active' : '' }}">
                                <i class="fa-regular fa-circle-exclamation sidebar-icon"></i>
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
                    <h2 class="text-xl lg:text-2xl font-bold text-[#165F63] tracking-tight">My Collection</h2>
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
                
                <h3 class="text-2xl font-bold text-slate-800 tracking-tight">My Collection</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
                        <div class="bg-[#165F63] px-5 py-2.5 text-white text-xs font-semibold tracking-wide">
                            My Collection Area
                        </div>
                        <div class="p-5 flex items-center space-x-4">
                            <div class="bg-[#EAF4F4] text-[#165F63] p-3 rounded-xl flex items-center justify-center w-12 h-12">
                                <i class="fa-solid fa-location-dot text-lg"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-slate-800 leading-tight">{{ $collectionDetails['area'] ?? 'Area 2' }}</h4>
                                <p class="text-xs text-slate-500">{{ $collectionDetails['sector'] ?? 'Downtown Sector' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
                        <div class="bg-[#00B074] px-5 py-2.5 text-white text-xs font-semibold tracking-wide">
                            Collection Day & Time
                        </div>
                        <div class="p-5 flex items-center space-x-4">
                            <div class="bg-[#EAF4F4] text-[#165F63] p-3 rounded-xl flex items-center justify-center w-12 h-12">
                                <i class="fa-regular fa-calendar text-lg"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-slate-800 leading-tight">{{ $collectionDetails['day'] ?? 'Wednesday' }}</h4>
                                <p class="text-xs text-slate-500">{{ $collectionDetails['time'] ?? '7:00 AM - 11:00 AM' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
                        <div class="bg-[#165F63] px-5 py-2.5 text-white text-xs font-semibold tracking-wide">
                            Collection Frequency
                        </div>
                        <div class="p-5 flex items-center space-x-4">
                            <div class="bg-[#EAF4F4] text-[#165F63] p-3 rounded-xl flex items-center justify-center w-12 h-12">
                                <i class="fa-regular fa-calendar-days text-lg"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-slate-800 leading-tight">{{ $collectionDetails['frequency'] ?? 'Weekly' }}</h4>
                                <p class="text-xs text-slate-500">{{ $collectionDetails['frequency_desc'] ?? 'Every Wednesday' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
                        <div class="bg-[#00B074] px-5 py-2.5 text-white text-xs font-semibold tracking-wide">
                            Latest Collection
                        </div>
                        <div class="p-5 flex items-center space-x-4">
                            <div class="bg-emerald-100 text-emerald-600 p-3 rounded-full flex items-center justify-center w-10 h-10">
                                <i class="fa-solid fa-check text-base"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-slate-800 leading-tight">{{ $collectionDetails['latest_status'] ?? 'Collected' }}</h4>
                                <p class="text-xs text-slate-500">{{ $collectionDetails['latest_date'] ?? 'Nov 15, 7:32 AM' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-6 space-y-5">
                    <h3 class="font-bold text-slate-800 text-base">Service Details & Notes</h3>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 pt-1">
                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">COLLECTION INFORMATION</h4>
                            <div class="space-y-2 text-xs text-slate-700">
                                <div class="flex items-center space-x-3 p-3 bg-[#F8FAFA] rounded-lg">
                                    <div class="bg-[#EAF4F4] text-[#165F63] p-2 rounded-lg flex items-center justify-center w-8 h-8">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </div>
                                    <span class="font-bold text-slate-800">Type:</span>
                                    <span class="text-slate-600">{{ $collectionDetails['type'] ?? 'General Waste & Recycling' }}</span>
                                </div>
                                <div class="flex items-center space-x-3 p-3 bg-[#F8FAFA] rounded-lg">
                                    <div class="bg-[#EAF4F4] text-[#165F63] p-2 rounded-lg flex items-center justify-center w-8 h-8">
                                        <i class="fa-solid fa-user-group text-xs"></i>
                                    </div>
                                    <span class="font-bold text-slate-800">Crew:</span>
                                    <span class="text-slate-600">{{ $collectionDetails['crew'] ?? 'Zone 4 Collection Team' }}</span>
                                </div>
                                <div class="flex items-center space-x-3 p-3 bg-[#F8FAFA] rounded-lg">
                                    <div class="bg-[#EAF4F4] text-[#165F63] p-2 rounded-lg flex items-center justify-center w-8 h-8">
                                        <i class="fa-regular fa-file-lines text-xs"></i>
                                    </div>
                                    <span class="font-bold text-slate-800">Service ID:</span>
                                    <span class="text-slate-600">{{ $collectionDetails['service_id'] ?? 'GCS-AR2-W4' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">IMPORTANT INSTRUCTIONS</h4>
                            <div class="bg-[#F0FDF4] border border-[#DCFCE7] rounded-xl p-4 space-y-3">
                                @foreach($instructions as $instruction)
                                <div class="flex items-start space-x-2.5 text-xs text-slate-700">
                                    <span class="text-amber-500 mt-0.5"><i class="fa-solid fa-triangle-exclamation text-xs"></i></span>
                                    <span>{{ $instruction }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script src="{{ asset('assets/js/users/collection.js') }}"></script>
</body>
</html>