<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garbage Collection System - Report Collection Problem</title>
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
                    <h2 class="page-header-title text-xl lg:text-2xl tracking-tight uppercase">REPORT COLLECTION PROBLEM</h2>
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

                <div class="w-full bg-white rounded-xl border border-slate-200/80 shadow-sm p-6 lg:p-8">
                    <form action="{{ route('user.report-problem.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf

                        <div class="space-y-1.5">
                            <label class="flex items-center space-x-2 text-xs font-bold text-slate-800">
                                <span class="step-number-bullet bg-[#165F63] text-white w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px]">1</span>
                                <span>Location / Area</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#165F63]">
                                    <i class="fa-solid fa-location-dot text-xs"></i>
                                </div>
                                <select name="location" class="w-full bg-[#F4F8F8] border border-slate-200/80 rounded-xl py-2.5 pl-10 pr-10 text-xs font-medium text-slate-700 appearance-none focus:outline-none focus:border-[#165F63]">
                                    <option value="Area 2 - Zone B">Area 2 - Zone B (Pre-filled)</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="flex items-center space-x-2 text-xs font-bold text-slate-800">
                                <span class="step-number-bullet bg-[#165F63] text-white w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px]">2</span>
                                <span>Expected Collection Date</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#165F63]">
                                    <i class="fa-regular fa-calendar text-xs"></i>
                                </div>
                                <select name="expected_date" class="w-full bg-[#F4F8F8] border border-slate-200/80 rounded-xl py-2.5 pl-10 pr-10 text-xs font-medium text-slate-700 appearance-none focus:outline-none focus:border-[#165F63]">
                                    <option value="Wednesday, Nov 15 (Today)">Wednesday, Nov 15 (Today) (Pre-filled)</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="flex items-center space-x-2 text-xs font-bold text-slate-800">
                                <span class="step-number-bullet bg-[#165F63] text-white w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px]">3</span>
                                <span>Type of Issue</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#165F63]">
                                    <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                                </div>
                                <select name="issue_type" class="w-full bg-[#F4F8F8] border border-slate-200/80 rounded-xl py-2.5 pl-10 pr-10 text-xs font-medium text-slate-700 appearance-none focus:outline-none focus:border-[#165F63] cursor-pointer">
                                    <option value="" disabled selected>Select issue type...</option>
                                    @foreach($issueTypes as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="flex items-center space-x-2 text-xs font-bold text-slate-800">
                                <span class="step-number-bullet bg-[#165F63] text-white w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px]">4</span>
                                <span>Description</span>
                            </label>
                            <textarea name="description" rows="3" placeholder="Provide more details..." class="w-full bg-[#F4F8F8] border border-slate-200/80 rounded-xl p-3 text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:border-[#165F63] transition resize-none"></textarea>
                        </div>

                        <div class="space-y-1.5">
                            <label class="flex items-center space-x-2 text-xs font-bold text-slate-800">
                                <span class="step-number-bullet bg-[#165F63] text-white w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px]">5</span>
                                <span>Photo <span class="text-slate-400 font-normal">(Optional)</span></span>
                            </label>
                            <div class="border-2 border-dashed border-slate-200/80 rounded-xl p-3.5 bg-[#F4F8F8] flex items-center space-x-3">
                                <label class="bg-[#168C87] hover:bg-[#12726D] text-white px-4 py-2 rounded-lg text-xs font-semibold cursor-pointer transition flex items-center space-x-2 shadow-xs">
                                    <i class="fa-solid fa-camera text-xs"></i>
                                    <span>Choose file...</span>
                                    <input type="file" name="photo" class="hidden">
                                </label>
                                <span class="text-xs text-slate-400">Max file size 5MB</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-end space-x-3 pt-3">
                            <a href="{{ route('user.dashboard') }}" class="px-5 py-2.5 rounded-lg border border-slate-200 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                                Cancel
                            </a>
                            <button type="submit" class="bg-[#165F63] hover:bg-[#124D50] text-white text-xs font-semibold px-5 py-2.5 rounded-lg shadow-xs transition">
                                Submit Report
                            </button>
                        </div>

                    </form>
                </div>

            </main>
        </div>

    </div>

    <script src="{{ asset('assets/js/users/report-problem.js') }}"></script>
</body>
</html>