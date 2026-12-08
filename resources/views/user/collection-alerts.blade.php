
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Collection Alerts</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-[#F0F4F4] font-sans antialiased text-slate-800">

<div class="flex h-screen overflow-hidden">

    <!-- SIDEBAR BACKDROP -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden"></div>

    <!-- SIDEBAR -->
    <aside id="sidebar"
        class="fixed lg:static inset-y-0 left-0 z-30 w-[270px] bg-[#165F63] text-white flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">

        <div class="flex-1 flex flex-col justify-between overflow-y-auto">

            <div>
                <!-- LOGO -->
                <div class="px-5 py-6 flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white/10 p-2.5 rounded-xl w-10 h-10 flex items-center justify-center">
                            <i class="fa-solid fa-trash-can text-lg"></i>
                        </div>

                        <div>
                            <h1 class="font-bold text-sm">Garbage Collection</h1>
                            <p class="text-[11px] text-teal-100/70">System</p>
                        </div>
                    </div>

                    <button id="closeSidebar" type="button" class="lg:hidden text-teal-200">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <!-- PROFILE -->
                <div class="mx-4 mt-1 p-3 bg-white/15 rounded-xl flex items-center space-x-3">
                    <img src="{{ asset('assets/images/images.jpg') }}"
                        alt="Resident"
                        class="w-10 h-10 rounded-full object-cover">

                    <div class="overflow-hidden">
                        <h3 class="font-bold text-xs truncate">
                            {{ $user['name'] ?? 'Resident' }}
                        </h3>
                        <p class="text-[10px] text-teal-100/80 truncate">
                            {{ $user['zone'] ?? 'No Barangay selected' }} Resident
                        </p>
                    </div>
                </div>

                <!-- NAVIGATION -->
                <div class="mt-7 px-4">
                    <p class="text-[10px] font-bold text-teal-200/60 uppercase px-3 mb-2">
                        NAVIGATION
                    </p>

                    <nav class="space-y-1.5">
                        <a href="{{ route('user.dashboard') }}"
                            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl hover:bg-white/10 text-xs">
                            <i class="fa-solid fa-house w-5"></i>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('user.collection') }}"
                            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl hover:bg-white/10 text-xs">
                            <i class="fa-regular fa-calendar w-5"></i>
                            <span>My Collection</span>
                        </a>

                        <a href="{{ route('user.report-problem') }}"
                            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl hover:bg-white/10 text-xs">
                            <i class="fa-solid fa-circle-exclamation w-5"></i>
                            <span>Report Collection Problem</span>
                        </a>

                        <a href="{{ route('user.reports') }}"
                            class="flex items-center space-x-3 px-3.5 py-2.5 rounded-xl hover:bg-white/10 text-xs">
                            <i class="fa-regular fa-folder w-5"></i>
                            <span>My Reports</span>
                        </a>
                    </nav>
                </div>
            </div>

            <!-- LOGOUT -->
            <div class="p-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="p-3 bg-[#217B80] hover:bg-[#1D8085] rounded-xl flex items-center justify-between w-full text-left">

                        <div class="flex items-center space-x-3 overflow-hidden">
                            <img src="{{ asset('assets/images/images.jpg') }}"
                                alt="Resident"
                                class="w-9 h-9 rounded-full object-cover">

                            <div class="overflow-hidden">
                                <h3 class="font-bold text-xs truncate">
                                    {{ $user['name'] ?? 'Resident' }}
                                </h3>
                                <p class="text-[10px] text-teal-100/80 truncate">
                                    {{ $user['zone'] ?? 'No Barangay selected' }} Resident
                                </p>
                            </div>
                        </div>

                        <i class="fa-solid fa-arrow-right-from-bracket text-sm"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col overflow-y-auto">

        <!-- HEADER -->
        <header class="bg-white border-b border-slate-200 px-6 lg:px-8 py-4 flex items-center justify-between">

            <div class="flex items-center space-x-4">
                <button id="openSidebar" type="button" class="lg:hidden text-slate-600">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>

                <h2 class="text-xl lg:text-2xl font-bold text-[#165F63] uppercase">
                    COLLECTION ALERTS
                </h2>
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

                <!-- ACCOUNT -->
                <a href="{{ route('user.accountsettings') }}"
                    class="flex items-center space-x-3 border-l pl-4 border-slate-200"
                    style="text-decoration:none;color:inherit;">

                    <img src="{{ asset('assets/images/images.jpg') }}"
                        class="w-9 h-9 rounded-full object-cover"
                        alt="User Avatar">

                    <div class="hidden sm:block text-sm">
                        <span class="font-bold text-slate-800 text-xs block">
                            Welcome, {{ $user['name'] ?? 'Resident' }}
                        </span>

                        <p class="text-[11px] text-slate-400">
                            {{ $user['zone'] ?? 'No Barangay selected' }}
                            &bull; Account {{ $user['account'] ?? '' }}
                        </p>
                    </div>
                </a>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="p-6 lg:p-8 space-y-6">

            <!-- TITLE -->
            <div class="space-y-1">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <h3 class="text-xl font-bold text-slate-800">
                        Collection Alerts
                    </h3>

                    <span class="text-[10px] text-emerald-600 font-semibold flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        LIVE UPDATES
                    </span>
                </div>

                <p class="text-xs text-slate-500">
                    Current updates and announcements about collection activity in your Barangay.
                </p>
            </div>

            <!-- NOTIFICATION SUMMARY -->
            <div class="bg-white border border-slate-200 rounded-xl p-4 flex items-center justify-between">

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-teal-50 text-[#165F63] flex items-center justify-center">
                        <i class="fa-regular fa-bell text-lg"></i>
                    </div>

                    <div>
                        <p class="text-xs font-bold text-slate-700">Your Notifications</p>
                        <p class="text-[10px] text-slate-400">
                            Stay updated with your collection schedule.
                        </p>
                    </div>
                </div>

                <div class="text-right">
                    <p id="unreadCount" class="text-lg font-bold text-[#165F63]">
                        {{ $notificationCount ?? 0 }}
                    </p>
                    <p class="text-[9px] text-slate-400 uppercase">Unread</p>
                </div>
            </div>

            <!-- STATUS -->
            <div id="notificationStatus" class="text-[11px] text-slate-400">
                <i class="fa-solid fa-circle-check text-emerald-500 mr-1"></i>
                Notifications are automatically updated.
            </div>

            <!-- NOTIFICATION LIST -->
            <div id="alertsContainer" class="space-y-4">

                @forelse($alerts as $alert)

                    @php
                        $type = strtolower($alert->type ?? 'announcement');

                        $icon = 'fa-bell';
                        $color = 'text-[#165F63]';
                        $background = 'bg-teal-50';

                        if (str_contains($type, 'approach')) {
                            $icon = 'fa-truck-fast';
                            $color = 'text-amber-600';
                            $background = 'bg-amber-50';
                        } elseif (str_contains($type, 'ongoing')) {
                            $icon = 'fa-truck';
                            $color = 'text-blue-600';
                            $background = 'bg-blue-50';
                        } elseif (str_contains($type, 'completed')) {
                            $icon = 'fa-circle-check';
                            $color = 'text-emerald-600';
                            $background = 'bg-emerald-50';
                        } elseif (str_contains($type, 'cancel')) {
                            $icon = 'fa-circle-xmark';
                            $color = 'text-red-600';
                            $background = 'bg-red-50';
                        }
                    @endphp

                    <div data-alert-id="{{ $alert->id }}"
                        class="alert-card bg-white rounded-xl border border-slate-200/80 shadow-sm p-5 transition {{ $alert->is_read ? '' : 'border-l-4 border-l-[#165F63]' }}">

                        <div class="flex items-start justify-between gap-4">

                            <div class="flex items-start gap-3 min-w-0">

                                <div class="w-10 h-10 rounded-xl {{ $background }} {{ $color }} flex items-center justify-center shrink-0">
                                    <i class="fa-solid {{ $icon }} text-base"></i>
                                </div>

                                <div class="space-y-2 min-w-0">

                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="{{ $color }} font-bold text-xs tracking-wide uppercase">
                                            {{ $alert->type ?? 'Collection Update' }}
                                        </span>

                                        @if(!$alert->is_read)
                                            <span class="unread-label text-[9px] font-bold bg-teal-50 text-[#165F63] px-2 py-1 rounded-full">
                                                NEW
                                            </span>
                                        @endif
                                    </div>

                                    <h4 class="text-xs font-semibold text-slate-700">
                                        {{ $alert->area ?? 'Your Barangay' }}
                                    </h4>

                                    <p class="text-xs text-slate-600 leading-relaxed">
                                        {{ $alert->message ?? 'A new collection announcement is available.' }}
                                    </p>

                                    <p class="text-[11px] text-slate-400 pt-1">
                                        <i class="fa-regular fa-clock mr-1"></i>

                                        {{ $alert->sent_at
                                            ? \Illuminate\Support\Carbon::parse($alert->sent_at)->format('M d, Y - h:i A')
                                            : 'Date unavailable' }}
                                    </p>

                                    <p class="text-[10px] text-slate-400">
                                        <i class="fa-solid fa-user-shield mr-1"></i>
                                        Sent by: {{ $alert->sent_by ?? 'Administrator' }}
                                    </p>
                                </div>
                            </div>

                            <div class="shrink-0">

                                @if(!$alert->is_read)

                                    <!-- FIXED: NO INLINE JAVASCRIPT -->
                                    <button type="button"
                                        data-alert-id="{{ $alert->id }}"
                                        class="mark-read-btn text-[10px] font-semibold text-[#165F63] hover:text-teal-800 border border-teal-100 hover:bg-teal-50 px-3 py-2 rounded-lg transition">
                                        Mark as read
                                    </button>

                                @else

                                    <span class="text-[10px] text-slate-400 flex items-center gap-1">
                                        <i class="fa-solid fa-check-double"></i>
                                        Read
                                    </span>

                                @endif
                            </div>
                        </div>
                    </div>

                @empty

                    <div class="bg-white rounded-xl border border-slate-200 border-dashed p-12 text-center">

                        <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mx-auto mb-4">
                            <i class="fa-regular fa-bell-slash text-2xl text-slate-300"></i>
                        </div>

                        <h4 class="text-sm font-bold text-slate-700 mb-1">
                            No Collection Alerts
                        </h4>

                        <p class="text-xs text-slate-400 max-w-sm mx-auto">
                            You don't have any collection announcements yet. New notifications from your Administrator will appear here.
                        </p>
                    </div>

                @endforelse

            </div>
        </main>
    </div>
</div>

<!-- NOTIFICATION CONFIGURATION -->
<div id="notificationConfig"
    data-poll-url="{{ route('user.collection-alerts.poll') }}"
    data-read-url="{{ route('user.collection-alerts.read', ['alertId' => '__ID__']) }}"
    class="hidden">
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | SIDEBAR
    |--------------------------------------------------------------------------
    */

    const sidebar = document.getElementById('sidebar');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');

    const openSidebarBtn = document.getElementById('openSidebar');
    const closeSidebarBtn = document.getElementById('closeSidebar');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        sidebarBackdrop.classList.remove('hidden');
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        sidebarBackdrop.classList.add('hidden');
    }

    openSidebarBtn.addEventListener('click', openSidebar);
    closeSidebarBtn.addEventListener('click', closeSidebar);
    sidebarBackdrop.addEventListener('click', closeSidebar);

    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION
    |--------------------------------------------------------------------------
    */

    const config = document.getElementById('notificationConfig');

    const pollUrl = config.dataset.pollUrl;
    const readUrlTemplate = config.dataset.readUrl;

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    const alertsContainer = document.getElementById('alertsContainer');
    const notificationBadge = document.getElementById('notificationBadge');
    const unreadCount = document.getElementById('unreadCount');
    const notificationStatus = document.getElementById('notificationStatus');

    let isPolling = false;

    /*
    |--------------------------------------------------------------------------
    | ESCAPE HTML
    |--------------------------------------------------------------------------
    */

    function escapeHTML(value) {
        const element = document.createElement('div');
        element.textContent = String(value ?? '');
        return element.innerHTML;
    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT DATE
    |--------------------------------------------------------------------------
    */

    function formatDate(value) {
        if (!value) {
            return 'Date unavailable';
        }

        const date = new Date(String(value).replace(' ', 'T'));

        if (isNaN(date.getTime())) {
            return 'Date unavailable';
        }

        return date.toLocaleString('en-US', {
            month: 'short',
            day: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATION STYLE
    |--------------------------------------------------------------------------
    */

    function getNotificationStyle(type) {
        const normalized = String(type ?? '').toLowerCase();

        if (normalized.includes('approach')) {
            return {
                icon: 'fa-truck-fast',
                color: 'text-amber-600',
                background: 'bg-amber-50'
            };
        }

        if (normalized.includes('ongoing')) {
            return {
                icon: 'fa-truck',
                color: 'text-blue-600',
                background: 'bg-blue-50'
            };
        }

        if (normalized.includes('completed')) {
            return {
                icon: 'fa-circle-check',
                color: 'text-emerald-600',
                background: 'bg-emerald-50'
            };
        }

        if (normalized.includes('cancel')) {
            return {
                icon: 'fa-circle-xmark',
                color: 'text-red-600',
                background: 'bg-red-50'
            };
        }

        return {
            icon: 'fa-bell',
            color: 'text-[#165F63]',
            background: 'bg-teal-50'
        };
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE BADGE
    |--------------------------------------------------------------------------
    */

    function updateBadge(count) {
        const total = Number(count) || 0;

        unreadCount.textContent = total;

        notificationBadge.textContent = total > 99
            ? '99+'
            : total;

        notificationBadge.classList.toggle('hidden', total === 0);
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE NOTIFICATION CARD
    |--------------------------------------------------------------------------
    */

    function createNotificationCard(alert) {
        const style = getNotificationStyle(alert.type);
        const isRead = Boolean(alert.is_read);
        const id = Number(alert.id);

        return `
            <div data-alert-id="${id}"
                class="alert-card bg-white rounded-xl border border-slate-200/80 shadow-sm p-5 transition ${isRead ? '' : 'border-l-4 border-l-[#165F63]'}">

                <div class="flex items-start justify-between gap-4">

                    <div class="flex items-start gap-3 min-w-0">

                        <div class="w-10 h-10 rounded-xl ${style.background} ${style.color} flex items-center justify-center shrink-0">
                            <i class="fa-solid ${style.icon} text-base"></i>
                        </div>

                        <div class="space-y-2 min-w-0">

                            <div class="flex items-center gap-2 flex-wrap">

                                <span class="${style.color} font-bold text-xs tracking-wide uppercase">
                                    ${escapeHTML(alert.type || 'Collection Update')}
                                </span>

                                ${!isRead ? `
                                    <span class="unread-label text-[9px] font-bold bg-teal-50 text-[#165F63] px-2 py-1 rounded-full">
                                        NEW
                                    </span>
                                ` : ''}

                            </div>

                            <h4 class="text-xs font-semibold text-slate-700">
                                ${escapeHTML(alert.area || 'Your Barangay')}
                            </h4>

                            <p class="text-xs text-slate-600 leading-relaxed">
                                ${escapeHTML(alert.message || 'A new collection announcement is available.')}
                            </p>

                            <p class="text-[11px] text-slate-400 pt-1">
                                <i class="fa-regular fa-clock mr-1"></i>
                                ${escapeHTML(formatDate(alert.sent_at))}
                            </p>

                            <p class="text-[10px] text-slate-400">
                                <i class="fa-solid fa-user-shield mr-1"></i>
                                Sent by: ${escapeHTML(alert.sent_by || 'Administrator')}
                            </p>

                        </div>
                    </div>

                    <div class="shrink-0">

                        ${!isRead ? `
                            <button type="button"
                                data-alert-id="${id}"
                                class="mark-read-btn text-[10px] font-semibold text-[#165F63] hover:text-teal-800 border border-teal-100 hover:bg-teal-50 px-3 py-2 rounded-lg transition">
                                Mark as read
                            </button>
                        ` : `
                            <span class="text-[10px] text-slate-400 flex items-center gap-1">
                                <i class="fa-solid fa-check-double"></i>
                                Read
                            </span>
                        `}

                    </div>
                </div>
            </div>
        `;
    }

    /*
    |--------------------------------------------------------------------------
    | DISPLAY NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    function renderAlerts(alerts) {
        if (!alerts || alerts.length === 0) {
            alertsContainer.innerHTML = `
                <div class="bg-white rounded-xl border border-slate-200 border-dashed p-12 text-center">

                    <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mx-auto mb-4">
                        <i class="fa-regular fa-bell-slash text-2xl text-slate-300"></i>
                    </div>

                    <h4 class="text-sm font-bold text-slate-700 mb-1">
                        No Collection Alerts
                    </h4>

                    <p class="text-xs text-slate-400 max-w-sm mx-auto">
                        You don't have any collection announcements yet. New notifications from your Administrator will appear here.
                    </p>

                </div>
            `;

            return;
        }

        alertsContainer.innerHTML = alerts
            .map(alert => createNotificationCard(alert))
            .join('');
    }

    /*
    |--------------------------------------------------------------------------
    | FETCH NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    async function fetchNotifications() {
        if (isPolling) {
            return;
        }

        isPolling = true;

        try {
            const response = await fetch(pollUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            if (!response.ok) {
                throw new Error('Unable to retrieve notifications.');
            }

            const data = await response.json();

            if (!data.success) {
                throw new Error('Notification request failed.');
            }

            renderAlerts(data.alerts);
            updateBadge(data.unread_count);

            notificationStatus.innerHTML = `
                <i class="fa-solid fa-circle-check text-emerald-500 mr-1"></i>
                Notifications are automatically updated.
            `;

        } catch (error) {
            console.error('Notification error:', error);

            notificationStatus.innerHTML = `
                <i class="fa-solid fa-circle-exclamation text-amber-500 mr-1"></i>
                Unable to refresh notifications. Retrying automatically.
            `;

        } finally {
            isPolling = false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MARK AS READ
    |--------------------------------------------------------------------------
    */

    async function markAsRead(alertId, button) {
        const id = Number(alertId);

        if (!Number.isInteger(id) || id <= 0) {
            return;
        }

        if (button) {
            button.disabled = true;
            button.textContent = 'Updating...';
        }

        try {
            const url = readUrlTemplate.replace(
                '__ID__',
                encodeURIComponent(id)
            );

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: JSON.stringify({})
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || 'Unable to mark notification as read.'
                );
            }

            await fetchNotifications();

        } catch (error) {
            console.error('Mark as read error:', error);

            if (button) {
                button.disabled = false;
                button.textContent = 'Mark as read';
            }

            notificationStatus.innerHTML = `
                <i class="fa-solid fa-circle-exclamation text-red-500 mr-1"></i>
                Unable to update notification. Please try again.
            `;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | EVENT DELEGATION
    |--------------------------------------------------------------------------
    | Handles both Blade-rendered and dynamically added buttons.
    |--------------------------------------------------------------------------
    */

    alertsContainer.addEventListener('click', function (event) {
        const button = event.target.closest('.mark-read-btn');

        if (!button) {
            return;
        }

        const alertId = button.dataset.alertId;

        markAsRead(alertId, button);
    });

    /*
    |--------------------------------------------------------------------------
    | INITIAL LOAD AND AUTOMATIC REFRESH
    |--------------------------------------------------------------------------
    */

    fetchNotifications();

    // Refresh every five seconds.
    setInterval(fetchNotifications, 5000);

});
</script>

</body>
</html>
