
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Garbage Collection System - Account Settings</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/all-user.css') }}">
</head>

<body class="antialiased text-slate-800">

    @php
        $avatar = $user['avatar'] ?? asset('assets/images/images.jpg');
        $residentName = $user['name'] ?? 'Resident';
        $residentZone = $user['zone'] ?? 'No Barangay selected';
    @endphp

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

                        <button id="closeSidebar" class="lg:hidden text-teal-200 hover:text-white" type="button">
                            <i class="fa-solid fa-xmark text-xl"></i>
                        </button>
                    </div>

                    <div class="mx-4 mt-1 p-3 sidebar-card flex items-center space-x-3 border border-white/10">

                        <img
                            src="{{ $avatar }}"
                            alt="{{ $residentName }}"
                            class="w-10 h-10 rounded-full object-cover avatar-preview-img"
                        >

                        <div class="overflow-hidden">
                            <h3 class="font-bold text-xs text-white truncate">{{ $residentName }}</h3>
                            <p class="text-[10px] text-teal-100/80 truncate">{{ $residentZone }} Resident</p>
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

                            <img
                                src="{{ $avatar }}"
                                alt="{{ $residentName }}"
                                class="w-9 h-9 rounded-full object-cover avatar-preview-img"
                            >

                            <div class="overflow-hidden">
                                <h3 class="font-bold text-xs text-white truncate">{{ $residentName }}</h3>
                                <p class="text-[10px] text-teal-100/80 truncate">{{ $residentZone }} Resident</p>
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

            <header class="bg-white border-b border-slate-200 px-6 lg:px-8 py-4 flex items-center justify-between shadow-xs">

                <div class="flex items-center space-x-4">

                    <button id="openSidebar" class="lg:hidden text-slate-600 hover:text-slate-900 focus:outline-none" type="button">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>

                    <h2 class="page-header-title text-xl lg:text-2xl tracking-tight">Account Settings</h2>

                </div>

                <div class="flex items-center space-x-4">

                    <!-- NOTIFICATION BELL -->
                <a href="{{ route('user.collection-alerts') }}"
                    class="relative w-10 h-10 bg-slate-50 border border-slate-200 rounded-full flex items-center justify-center text-slate-600">

                    <i class="fa-regular fa-bell"></i>

                    <span id="notificationBadge"
                        class="{{ ($notificationCount ?? 0) > 0 ? '' : 'hidden' }} absolute -top-1 -right-1 bg-red-500 text-white text-[9px] font-bold min-w-[18px] text-center px-1.5 py-0.5 rounded-full border-2 border-white">
                        {{ $notificationCount ?? 0 }}
                    </span>
                </a>

                    <a href="{{ route('user.accountsettings') }}" class="flex items-center space-x-3 border-l pl-4 border-slate-200" style="text-decoration: none; color: inherit; cursor: pointer;">

                        <img
                            src="{{ $avatar }}"
                            class="w-9 h-9 rounded-full object-cover avatar-preview-img"
                            alt="User Avatar"
                        >

                        <div class="text-sm hidden sm:block">
                            <span class="font-bold text-slate-800 text-xs block">Welcome, {{ $residentName }}</span>
                            <p class="text-[11px] text-slate-400">{{ $residentZone }} &bull; Account {{ $user['account'] ?? '' }}</p>
                        </div>

                    </a>

                </div>
            </header>

            <main class="content-area p-6 lg:p-8 space-y-8">

                <h1 class="page-title text-2xl font-bold mb-6">Account Settings</h1>

                <!-- 1. PROFILE INFORMATION -->

                <section class="settings-card bg-white rounded-xl p-6 border border-slate-200 shadow-sm mb-6">

                    <h2 class="card-section-title font-bold text-base text-slate-800 mb-4">1. Profile Information</h2>

                    <div class="profile-section-body grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="profile-inputs-col space-y-4">

                            <div class="input-group">

                                <div class="input-label-row flex justify-between items-center mb-1">
                                    <span class="input-label text-xs font-semibold text-slate-600">Full Name</span>

                                    <span class="verified-badge text-emerald-600 text-xs font-medium">
                                        <i class="fa-regular fa-circle-check"></i> Verified
                                    </span>
                                </div>

                                <div class="custom-input-box relative">

                                    <input
                                        type="text"
                                        id="fullNameInput"
                                        value="{{ $residentName }}"
                                        readonly
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-slate-50"
                                    >

                                    <i class="fa-solid fa-lock lock-icon absolute right-3 top-3 text-slate-400"></i>

                                </div>
                            </div>

                            <div class="input-group">

                                <span class="input-label text-xs font-semibold text-slate-600 block mb-1">Phone Number</span>

                                <div class="custom-input-box">

                                    <input
                                        type="text"
                                        id="phoneInput"
                                        value="{{ $user['phone'] ?? '' }}"
                                        placeholder="Enter your phone number"
                                        maxlength="30"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                                    >

                                </div>
                            </div>

                        </div>

                        <div class="avatar-col flex flex-col items-center justify-center border-l border-slate-100 pl-6">

                            <span class="avatar-label text-xs font-semibold text-slate-600 mb-2">Profile Avatar</span>

                            <img
                                src="{{ $avatar }}"
                                alt="Profile Avatar"
                                class="avatar-preview-img w-20 h-20 rounded-full object-cover mb-3 shadow-sm"
                                id="avatarPreview"
                            >

                            <button class="btn-change-photo text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-lg transition cursor-pointer" id="changePhotoBtn" type="button">
                                Change Photo
                            </button>

                            <input
                                type="file"
                                id="fileInput"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                hidden
                            >

                        </div>

                    </div>
                </section>

                <!-- 2. SERVICE AREA DETAILS -->

                <section class="settings-card bg-white rounded-xl p-6 border border-slate-200 shadow-sm mb-6">

                    <div class="flex justify-between items-center mb-4">

                        <h2 class="card-section-title font-bold text-base text-slate-800">2. Service Area Details</h2>

                        <button class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-3 py-1.5 rounded-lg transition flex items-center space-x-1.5 cursor-pointer" id="editServiceAreaBtn" type="button">
                            <i class="fa-regular fa-pen-to-square"></i>
                            <span>Edit Area</span>
                        </button>

                    </div>

                    <div class="service-area-body space-y-4">

                        <div class="resident-area-info flex items-center justify-between p-4 bg-slate-50 rounded-lg border border-slate-100">

                            <span class="pill-tag bg-teal-100 text-teal-800 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase">
                                Resident Area
                            </span>

                            <div class="address-text flex items-center space-x-2 text-sm text-slate-700">
                                <i class="fa-solid fa-location-dot text-slate-400"></i>
                                <span id="currentAddressText">{{ $residentZone }}</span>
                            </div>

                        </div>

                        <div class="schedule-card flex items-start space-x-4 p-4 bg-slate-50 rounded-lg border border-slate-100">

                            <div class="schedule-icon-box text-teal-700 text-lg pt-1">
                                <i class="fa-regular fa-calendar-days"></i>
                            </div>

                            <div class="schedule-details">

                                <span class="schedule-title font-bold text-xs text-slate-800 block mb-1">Waste Collection Schedule</span>

                                <div class="schedule-text text-xs text-slate-600 leading-relaxed">
                                    Your collection schedule will be displayed based on your assigned collection area.
                                </div>

                            </div>
                        </div>

                    </div>
                </section>

                <!-- 3. SECURITY -->

                <section class="settings-card bg-white rounded-xl p-6 border border-slate-200 shadow-sm mb-6">

                    <h2 class="card-section-title font-bold text-base text-slate-800 mb-4">3. Security</h2>

                    <div class="security-grid flex flex-col sm:flex-row justify-between items-center">

                        <div class="security-left flex items-center space-x-3 mb-4 sm:mb-0">

                            <div class="security-label flex items-center space-x-2 text-sm text-slate-700">
                                <i class="fa-solid fa-lock" style="color: var(--text-muted);"></i>
                                <span>Change Password</span>
                            </div>

                            <button class="btn-change-password text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-lg transition ml-4 cursor-pointer" id="openPasswordModalBtn" type="button">
                                Change Password
                            </button>

                        </div>

                        <a href="#" class="login-activity-link text-xs text-teal-700 font-semibold hover:underline" id="loginActivityLink">
                            Login Activity
                        </a>

                    </div>
                </section>

                <!-- 4. PREFERENCES -->

                <section class="settings-card bg-white rounded-xl p-6 border border-slate-200 shadow-sm mb-6">

                    <h2 class="card-section-title font-bold text-base text-slate-800 mb-4">4. Preferences</h2>

                    <div class="preferences-body space-y-4">

                        <div class="pref-row flex flex-col sm:flex-row justify-between items-start sm:items-center">

                            <div class="pref-label flex items-center space-x-2 text-sm text-slate-700 mb-2 sm:mb-0">
                                <i class="fa-regular fa-bell" style="color: var(--text-muted);"></i>
                                <span>Notifications</span>
                            </div>

                            <div class="checkbox-group space-y-2">

                                <label class="checkbox-item flex items-center space-x-2 text-xs text-slate-600 cursor-pointer">

                                    <input
                                        type="checkbox"
                                        id="chkApproaching"
                                        class="rounded border-slate-300 text-teal-600 focus:ring-teal-500"
                                        @checked($user['notify_approaching'] ?? true)
                                    >

                                    <span>Email alerts for collection Approaching</span>

                                </label>

                                <label class="checkbox-item flex items-center space-x-2 text-xs text-slate-600 cursor-pointer">

                                    <input
                                        type="checkbox"
                                        id="chkDelays"
                                        class="rounded border-slate-300 text-teal-600 focus:ring-teal-500"
                                        @checked($user['notify_delays'] ?? true)
                                    >

                                    <span>SMS alerts for collection Delays</span>

                                </label>

                                <label class="checkbox-item flex items-center space-x-2 text-xs text-slate-600 cursor-pointer">

                                    <input
                                        type="checkbox"
                                        id="chkNewsletter"
                                        class="rounded border-slate-300 text-teal-600 focus:ring-teal-500"
                                        @checked($user['newsletter'] ?? false)
                                    >

                                    <span>Newsletter</span>

                                </label>

                            </div>
                        </div>

                        <div class="pref-divider border-t border-slate-100 my-4"></div>

                        <div class="pref-row flex flex-col sm:flex-row justify-between items-start sm:items-center">

                            <div class="pref-label flex items-center space-x-2 text-sm text-slate-700 mb-2 sm:mb-0">
                                <i class="fa-solid fa-globe" style="color: var(--text-muted);"></i>
                                <span>Language</span>
                            </div>

                            <div class="language-select-box relative">

                                <select id="languageSelect" class="border border-slate-300 rounded-lg px-3 py-1.5 text-xs bg-white text-slate-700 pr-8">

                                    <option value="en-US" @selected(($user['language'] ?? 'en-US') === 'en-US')>
                                        English (US)
                                    </option>

                                    <option value="en-UK" @selected(($user['language'] ?? 'en-US') === 'en-UK')>
                                        English (UK)
                                    </option>

                                    <option value="fil-PH" @selected(($user['language'] ?? 'en-US') === 'fil-PH')>
                                        Filipino (PH)
                                    </option>

                                </select>

                            </div>
                        </div>

                    </div>
                </section>

                <!-- FOOTER BUTTONS -->

                <div class="footer-bar flex justify-between items-center pt-4 border-t border-slate-200">

                    <button class="btn-delete-account text-xs bg-red-50 text-red-600 hover:bg-red-100 font-semibold px-4 py-2 rounded-lg transition cursor-pointer" id="deleteAccountBtn" type="button">
                        Delete Account
                    </button>

                    <span class="footer-tech-brand text-[11px] text-slate-400">
                        Powered by UrbanWasteTech
                    </span>

                    <button class="btn-save-changes text-xs bg-[#165F63] hover:bg-[#124F52] text-white font-semibold px-5 py-2 rounded-lg transition cursor-pointer" id="saveChangesBtn" type="button">
                        Save Changes
                    </button>

                </div>

            </main>

        </div>
    </div>

    <!-- SERVICE AREA MODAL -->

    <div id="serviceAreaModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden">

        <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4 shadow-xl">

            <div class="flex justify-between items-center mb-4">

                <h3 class="font-bold text-base text-slate-800">Edit Service Area Address</h3>

                <button id="closeModalBtn" class="text-slate-400 hover:text-slate-600 cursor-pointer" type="button">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>

            </div>

            <div class="space-y-4">

                <div>

                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                        New Resident Address
                    </label>

                    <input
                        type="text"
                        id="modalAddressInput"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#165F63]"
                        value="{{ $residentZone }}"
                    >

                </div>

                <div class="flex justify-end space-x-2 pt-2">

                    <button id="cancelModalBtn" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition cursor-pointer" type="button">
                        Cancel
                    </button>

                    <button id="saveAddressModalBtn" class="px-4 py-2 text-xs font-semibold text-white bg-[#165F63] hover:bg-[#124F52] rounded-lg transition cursor-pointer" type="button">
                        Save Address
                    </button>

                </div>

            </div>
        </div>
    </div>

    <!-- DELETE ACCOUNT MODAL -->

    <div id="deleteAccountModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden">

        <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4 shadow-xl">

            <div class="flex justify-between items-center mb-4">

                <h3 class="font-bold text-base text-red-600 flex items-center space-x-2">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Confirm Account Deletion</span>
                </h3>

                <button id="closeDeleteModalBtn" class="text-slate-400 hover:text-slate-600 cursor-pointer" type="button">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>

            </div>

            <p class="text-xs text-slate-600 leading-relaxed mb-6">
                Are you sure you want to delete your account? This action is permanent and cannot be undone. All your records and history will be removed.
            </p>

            <div class="flex justify-end space-x-2 pt-2">

                <button id="cancelDeleteModalBtn" class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition cursor-pointer" type="button">
                    Cancel
                </button>

                <button id="confirmDeleteBtn" class="px-4 py-2 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg transition cursor-pointer" type="button">
                    Yes, Delete Account
                </button>

            </div>

        </div>
    </div>

    <script src="{{ asset('assets/js/users/accountsettings.js') }}"></script>

</body>
</html>
