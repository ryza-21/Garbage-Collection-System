
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Garbage Collection System - Report Collection Problem</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet"
          href="{{ asset('assets/css/all-user.css') }}">
</head>

<body class="antialiased text-slate-800">

<div class="flex h-screen overflow-hidden">

    <div id="sidebarBackdrop"
         class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden"></div>

    <aside id="sidebar"
           class="app-sidebar fixed lg:static inset-y-0 left-0 z-30 text-white flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">

        <div class="flex-1 flex flex-col justify-between overflow-y-auto">

            <div>

                <div class="px-5 py-6 flex items-center justify-between">

                    <div class="flex items-center space-x-3">

                        <div class="bg-white/10 p-2.5 rounded-xl text-white flex items-center justify-center w-10 h-10 border border-white/10">
                            <i class="fa-solid fa-trash-can text-lg"></i>
                        </div>

                        <div>
                            <h1 class="font-bold text-sm tracking-tight leading-snug">
                                Garbage Collection
                            </h1>
                            <p class="text-[11px] text-teal-100/70 font-normal">
                                System
                            </p>
                        </div>

                    </div>

                    <button type="button"
                            id="closeSidebar"
                            class="lg:hidden text-teal-200 hover:text-white">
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
                        <p class="text-[10px] text-teal-100/80 truncate">
                            {{ $user['zone'] ?? 'No area assigned' }} Resident
                        </p>
                    </div>

                </div>

                <div class="mt-7 px-4">

                    <p class="sidebar-nav-title px-3 mb-2 uppercase">
                        NAVIGATION
                    </p>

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
                            <i class="fa-solid fa-circle-exclamation sidebar-icon"></i>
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
                            <p class="text-[10px] text-teal-100/80 truncate">
                                {{ $user['zone'] ?? 'No area assigned' }} Resident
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

        <header class="bg-white border-b border-slate-200 px-6 lg:px-8 py-4 flex items-center justify-between">

            <div class="flex items-center space-x-4">

                <button type="button"
                        id="openSidebar"
                        class="lg:hidden text-slate-600 hover:text-slate-900 focus:outline-none">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>

                <h2 class="page-header-title text-xl lg:text-2xl tracking-tight uppercase">
                    REPORT COLLECTION PROBLEM
                </h2>

            </div>

            <div class="flex items-center space-x-4">

                <a id="notifBtn"
                   href="{{ route('user.collection-alerts') }}"
                   class="relative w-10 h-10 bg-slate-50 border border-slate-200 rounded-full flex items-center justify-center text-slate-600 hover:bg-slate-100 transition"
                   title="View Collection Alerts">
                    <i class="fa-regular fa-bell text-base"></i>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full border-2 border-white">
                        1
                    </span>
                </a>

                <a href="{{ route('user.accountsettings') }}"
                   class="flex items-center space-x-3 border-l pl-4 border-slate-200"
                   style="text-decoration:none;color:inherit;cursor:pointer;">

                    <img src="{{ asset('assets/images/images.jpg') }}"
                         class="w-9 h-9 rounded-full object-cover"
                         alt="User Avatar">

                    <div class="text-sm hidden sm:block">
                        <span class="font-bold text-slate-800 text-xs block">
                            Welcome, {{ $user['name'] ?? 'Resident' }}
                        </span>
                        <p class="text-[11px] text-slate-400">
                            {{ $user['zone'] ?? 'No area assigned' }}
                            &bull;
                            Account {{ $user['account'] ?? '' }}
                        </p>
                    </div>

                </a>

            </div>

        </header>

        <main class="p-6 lg:p-8">

            <div class="w-full bg-white rounded-xl border border-slate-200/80 shadow-sm p-6 lg:p-8">

                @if(session('success'))
                    <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 flex items-start space-x-3">
                        <i class="fa-solid fa-circle-check mt-0.5"></i>
                        <p class="text-xs font-medium leading-relaxed">
                            {{ session('success') }}
                        </p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">

                        <div class="flex items-center space-x-2 mb-2">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <p class="text-xs font-bold">
                                Please check the following errors:
                            </p>
                        </div>

                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="text-xs">{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif

                @php
                    $displayAreas = $collectionAreas->unique(function ($area) {
                        return mb_strtolower(trim(
                            ($area->zone_name ?? '') . '|' . ($area->route_description ?? '')
                        ));
                    })->values();
                @endphp

                <form id="reportProblemForm"
                      action="{{ route('user.report-problem.submit') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-5">

                    @csrf

                    <!-- 1. COLLECTION AREA -->

                    <div class="space-y-1.5">

                        <label for="location"
                               class="flex items-center space-x-2 text-xs font-bold text-slate-800">

                            <span class="step-number-bullet bg-[#165F63] text-white w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px]">
                                1
                            </span>

                            <span>Location / Area</span>

                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#165F63]">
                                <i class="fa-solid fa-location-dot text-xs"></i>
                            </div>

                            <select name="location"
                                    id="location"
                                    required
                                    class="w-full bg-[#F4F8F8] border border-slate-200/80 rounded-xl py-2.5 pl-10 pr-10 text-xs font-medium text-slate-700 appearance-none focus:outline-none focus:border-[#165F63]">

                                <option value="">
                                    Select collection area...
                                </option>

                                @forelse($displayAreas as $area)
                                    <option value="{{ $area->id }}"
                                        {{ old('location') == $area->id ? 'selected' : '' }}>
                                        {{ $area->zone_name }} - {{ $area->route_description }}
                                    </option>
                                @empty
                                    <option value="" disabled>
                                        No active collection areas available
                                    </option>
                                @endforelse

                            </select>

                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </div>

                        </div>

                        <p class="text-[11px] text-slate-400">
                            Choose the collection area where the problem occurred.
                        </p>

                        @error('location')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- 2. AUTOMATIC GPS LOCATION -->

                    <div class="space-y-2">

                        <label class="flex items-center space-x-2 text-xs font-bold text-slate-800">

                            <span class="step-number-bullet bg-[#165F63] text-white w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px]">
                                2
                            </span>

                            <span>Exact Report Location (GPS)</span>

                        </label>

                        <div class="bg-[#F4F8F8] border border-slate-200 rounded-xl p-4">

                            <div class="flex items-start gap-3">

                                <div class="w-10 h-10 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-location-crosshairs text-lg"></i>
                                </div>

                                <div class="flex-1 min-w-0">

                                    <p class="text-xs font-bold text-slate-800">
                                        Automatic GPS Detection
                                    </p>

                                    <p id="gpsStatus"
                                       class="text-[11px] text-amber-600 mt-1"
                                       role="status"
                                       aria-live="polite">
                                        Waiting to detect your location...
                                    </p>

                                </div>

                                <button type="button"
                                        id="retryGpsBtn"
                                        class="text-xs font-semibold text-teal-700 hover:text-teal-900 shrink-0">
                                    <i class="fa-solid fa-rotate-right mr-1"></i>
                                    Retry
                                </button>

                            </div>

                            <div class="mt-4 border-t border-slate-200 pt-3">

                                <p id="gpsCoordinates"
                                   class="text-[11px] text-slate-500 break-all">
                                    Latitude: Not detected
                                    <br>
                                    Longitude: Not detected
                                </p>

                                <p id="gpsAccuracy"
                                   class="text-[11px] text-slate-500 mt-2">
                                    GPS accuracy: Not available
                                </p>

                            </div>

                        </div>

                        <input type="hidden"
                               name="latitude"
                               id="latitude"
                               value="{{ old('latitude') }}">

                        <input type="hidden"
                               name="longitude"
                               id="longitude"
                               value="{{ old('longitude') }}">

                        <input type="hidden"
                               name="location_accuracy"
                               id="location_accuracy"
                               value="{{ old('location_accuracy') }}">

                        <p class="text-[11px] text-slate-400">
                            Allow location access in your browser to automatically record where you submitted this report. GPS accuracy depends on your device and available location signals.
                        </p>

                        @error('latitude')
                            <p class="text-[11px] text-red-600">{{ $message }}</p>
                        @enderror

                        @error('longitude')
                            <p class="text-[11px] text-red-600">{{ $message }}</p>
                        @enderror

                        @error('location_accuracy')
                            <p class="text-[11px] text-red-600">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- 3. REPORT DATE -->

                    <div class="space-y-1.5">

                        <label class="flex items-center space-x-2 text-xs font-bold text-slate-800">

                            <span class="step-number-bullet bg-[#165F63] text-white w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px]">
                                3
                            </span>

                            <span>Date of Report</span>

                        </label>

                        <div class="w-full bg-[#F4F8F8] border border-slate-200/80 rounded-xl py-3 px-3.5 flex items-center gap-3 text-xs font-medium text-slate-700">

                            <i class="fa-regular fa-calendar text-[#165F63]"></i>

                            <span>{{ now()->format('F d, Y') }}</span>

                            <span class="ml-auto text-slate-400 text-[11px]">
                                Automatic
                            </span>

                        </div>

                        <p class="text-[11px] text-slate-400">
                            The official report date and submission time are recorded automatically.
                        </p>

                    </div>

                    <!-- 4. ISSUE TYPE -->

                    <div class="space-y-1.5">

                        <label for="issue_type"
                               class="flex items-center space-x-2 text-xs font-bold text-slate-800">

                            <span class="step-number-bullet bg-[#165F63] text-white w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px]">
                                4
                            </span>

                            <span>Type of Issue</span>

                        </label>

                        <div class="relative">

                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#165F63]">
                                <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                            </div>

                            <select name="issue_type"
                                    id="issue_type"
                                    required
                                    class="w-full bg-[#F4F8F8] border border-slate-200/80 rounded-xl py-2.5 pl-10 pr-10 text-xs font-medium text-slate-700 appearance-none focus:outline-none focus:border-[#165F63] cursor-pointer">

                                <option value="" disabled {{ old('issue_type') ? '' : 'selected' }}>
                                    Select issue type...
                                </option>

                                @foreach($issueTypes as $type)
                                    <option value="{{ $type }}"
                                        {{ old('issue_type') == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach

                            </select>

                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </div>

                        </div>

                        @error('issue_type')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- 5. DESCRIPTION -->

                    <div class="space-y-1.5">

                        <label for="description"
                               class="flex items-center space-x-2 text-xs font-bold text-slate-800">

                            <span class="step-number-bullet bg-[#165F63] text-white w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px]">
                                5
                            </span>

                            <span>Description</span>

                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="3"
                                  required
                                  maxlength="5000"
                                  placeholder="Provide more details about the collection problem..."
                                  class="w-full bg-[#F4F8F8] border border-slate-200/80 rounded-xl p-3 text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:border-[#165F63] transition resize-none">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- 6. SUPPORTING PHOTO -->

                    <div class="space-y-1.5">

                        <label for="photo"
                               class="flex items-center space-x-2 text-xs font-bold text-slate-800">

                            <span class="step-number-bullet bg-[#165F63] text-white w-5 h-5 rounded-full inline-flex items-center justify-center text-[11px]">
                                6
                            </span>

                            <span>
                                Supporting Photo
                                <span class="text-slate-400 font-normal">(Optional)</span>
                            </span>

                        </label>

                        <div class="border-2 border-dashed border-slate-200/80 rounded-xl p-3.5 bg-[#F4F8F8] flex flex-wrap items-center gap-3">

                            <label class="bg-[#168C87] hover:bg-[#12726D] text-white px-4 py-2 rounded-lg text-xs font-semibold cursor-pointer transition flex items-center space-x-2 shadow-xs">

                                <i class="fa-solid fa-camera text-xs"></i>

                                <span>Choose file...</span>

                                <input type="file"
                                       name="photo"
                                       id="photo"
                                       accept="image/jpeg,image/png"
                                       class="hidden">

                            </label>

                            <span id="fileName"
                                  class="text-xs text-slate-400">
                                JPG or PNG · Maximum 5MB · Optional
                            </span>

                            <img id="photoPreview"
                                 src=""
                                 alt="Selected photo preview"
                                 class="hidden w-16 h-16 rounded-lg object-cover border border-slate-200 ml-auto">

                        </div>

                        <p class="text-[11px] text-slate-400">
                            Attach a clear photo to help the administrator understand the reported issue. You can submit without a photo.
                        </p>

                        @error('photo')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- BUTTONS -->

                    <div class="flex items-center justify-end space-x-3 pt-3">

                        <a href="{{ route('user.dashboard') }}"
                           class="px-5 py-2.5 rounded-lg border border-slate-200 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                            Cancel
                        </a>

                        <button type="submit"
                                id="submitReportBtn"
                                class="bg-[#165F63] hover:bg-[#124D50] text-white text-xs font-semibold px-5 py-2.5 rounded-lg shadow-xs transition">

                            <i class="fa-solid fa-paper-plane mr-1"></i>
                            Submit Report

                        </button>

                    </div>

                </form>

            </div>

        </main>

    </div>

</div>

<!-- SIDEBAR SCRIPT -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const openButton = document.getElementById('openSidebar');
    const closeButton = document.getElementById('closeSidebar');

    function openSidebar() {
        sidebar?.classList.remove('-translate-x-full');
        backdrop?.classList.remove('hidden');
    }

    function closeSidebar() {
        sidebar?.classList.add('-translate-x-full');
        backdrop?.classList.add('hidden');
    }

    openButton?.addEventListener('click', openSidebar);
    closeButton?.addEventListener('click', closeSidebar);
    backdrop?.addEventListener('click', closeSidebar);

});
</script>

<!-- PHOTO PREVIEW AND GPS SCRIPT -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('reportProblemForm');

    // PHOTO PREVIEW
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');
    const fileName = document.getElementById('fileName');

    let previewUrl = null;

    photoInput?.addEventListener('change', function () {

        const file = this.files?.[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (!file) {
            photoPreview?.classList.add('hidden');

            if (fileName) {
                fileName.textContent = 'JPG or PNG · Maximum 5MB · Optional';
            }

            return;
        }

        const allowedTypes = ['image/jpeg', 'image/png'];

        if (!allowedTypes.includes(file.type)) {
            alert('Please select a JPG or PNG image.');
            this.value = '';
            photoPreview?.classList.add('hidden');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('The selected image exceeds the 5MB limit.');
            this.value = '';
            photoPreview?.classList.add('hidden');
            return;
        }

        previewUrl = URL.createObjectURL(file);

        photoPreview.src = previewUrl;
        photoPreview.classList.remove('hidden');

        if (fileName) {
            fileName.textContent = file.name;
        }

    });

    // GPS ELEMENTS
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const accuracyInput = document.getElementById('location_accuracy');

    const gpsStatus = document.getElementById('gpsStatus');
    const gpsCoordinates = document.getElementById('gpsCoordinates');
    const gpsAccuracy = document.getElementById('gpsAccuracy');

    const retryButton = document.getElementById('retryGpsBtn');
    const submitButton = document.getElementById('submitReportBtn');

    let gpsReady = Boolean(
        latitudeInput?.value &&
        longitudeInput?.value &&
        accuracyInput?.value
    );

    let gpsLoading = false;

    function updateGpsStatus(message, color) {
        if (!gpsStatus) return;

        gpsStatus.textContent = message;

        gpsStatus.className = 'text-[11px] mt-1 ' + color;
    }

    function clearGpsValues() {

        latitudeInput.value = '';
        longitudeInput.value = '';
        accuracyInput.value = '';

        gpsReady = false;

        if (gpsCoordinates) {
            gpsCoordinates.innerHTML =
                'Latitude: Not detected<br>Longitude: Not detected';
        }

        if (gpsAccuracy) {
            gpsAccuracy.textContent = 'GPS accuracy: Not available';
        }

    }

    function getCurrentLocation() {

        if (gpsLoading) return;

        if (!navigator.geolocation) {

            clearGpsValues();

            updateGpsStatus(
                'Your browser does not support GPS location detection.',
                'text-red-600'
            );

            return;
        }

        if (!window.isSecureContext) {

            clearGpsValues();

            updateGpsStatus(
                'GPS requires a secure connection. Use localhost or HTTPS.',
                'text-red-600'
            );

            return;
        }

        gpsLoading = true;
        gpsReady = false;

        clearGpsValues();

        updateGpsStatus(
            'Detecting your current location. Please wait...',
            'text-amber-600'
        );

        if (gpsCoordinates) {
            gpsCoordinates.textContent = 'Getting GPS coordinates...';
        }

        if (gpsAccuracy) {
            gpsAccuracy.textContent = 'Checking location accuracy...';
        }

        if (retryButton) {
            retryButton.disabled = true;
            retryButton.classList.add('opacity-50', 'cursor-not-allowed');
        }

        navigator.geolocation.getCurrentPosition(

            function (position) {

                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                const accuracy = position.coords.accuracy;

                latitudeInput.value = latitude;
                longitudeInput.value = longitude;
                accuracyInput.value = accuracy;

                gpsReady = true;
                gpsLoading = false;

                updateGpsStatus(
                    'Your location was successfully detected.',
                    'text-green-700'
                );

                if (gpsCoordinates) {
                    gpsCoordinates.innerHTML =
                        'Latitude: ' + latitude.toFixed(7) +
                        '<br>Longitude: ' + longitude.toFixed(7);
                }

                if (gpsAccuracy) {
                    gpsAccuracy.textContent =
                        'Estimated GPS accuracy: ±' +
                        Math.round(accuracy) + ' meters';
                }

                if (retryButton) {
                    retryButton.disabled = false;
                    retryButton.classList.remove('opacity-50', 'cursor-not-allowed');
                }

            },

            function (error) {

                gpsLoading = false;
                clearGpsValues();

                let message = 'Unable to detect your location.';

                switch (error.code) {

                    case error.PERMISSION_DENIED:
                        message = 'Location permission denied. Allow location access in your browser settings.';
                        break;

                    case error.POSITION_UNAVAILABLE:
                        message = 'Your device location is currently unavailable.';
                        break;

                    case error.TIMEOUT:
                        message = 'GPS request timed out. Please try again.';
                        break;

                }

                updateGpsStatus(message, 'text-red-600');

                if (retryButton) {
                    retryButton.disabled = false;
                    retryButton.classList.remove('opacity-50', 'cursor-not-allowed');
                }

            },

            {
                enableHighAccuracy: true,
                timeout: 30000,
                maximumAge: 0
            }

        );

    }

    // AUTOMATIC DETECTION
    getCurrentLocation();

    // RETRY GPS
    retryButton?.addEventListener('click', getCurrentLocation);

    // PREVENT SUBMISSION WITHOUT GPS
    form?.addEventListener('submit', function (event) {

        if (!gpsReady ||
            !latitudeInput.value ||
            !longitudeInput.value ||
            !accuracyInput.value) {

            event.preventDefault();

            alert(
                'Your GPS location has not been detected yet. Please allow location access and click Retry.'
            );

            getCurrentLocation();

            return;
        }

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.innerHTML =
                '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Submitting...';
        }

    });

});
</script>

<script src="{{ asset('assets/js/users/report-problem.js') }}" defer></script>

</body>
</html>
