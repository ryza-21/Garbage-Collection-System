
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /*
    |--------------------------------------------------------------------------
    | 1. ELEMENTS
    |--------------------------------------------------------------------------
    */

    const tableBody = document.getElementById('collectionTableBody');
    const globalSearch = document.getElementById('globalSearch');

    const detailsModal = document.getElementById('detailsModal');
    const modalHeaderTitle = document.getElementById('modalHeaderTitle');
    const modalBodyContent = document.getElementById('modalBodyContent');

    const closeModalIcon = document.getElementById('closeModalIcon');
    const closeModalBtn = document.getElementById('closeModalBtn');

    const menuToggleBtn = document.getElementById('menuToggleBtn');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    /*
    |--------------------------------------------------------------------------
    | 2. READ LARAVEL DATA
    |--------------------------------------------------------------------------
    */

    function readCollectionRoutes() {
        const dataElement = document.getElementById('collectionRoutesData');

        if (!dataElement) {
            console.error('Collection routes data element was not found.');
            return [];
        }

        try {
            const data = JSON.parse(dataElement.textContent || '[]');

            return Array.isArray(data) ? data : [];
        } catch (error) {
            console.error('Unable to read collection routes:', error);
            return [];
        }
    }

    const collectionData = readCollectionRoutes().map(function (route) {
        const status = String(route.status || 'Pending');

        const normalizedStatus = status.toLowerCase();

        let statusClass = 'pending';

        if (normalizedStatus === 'completed') {
            statusClass = 'completed';
        } else if (normalizedStatus === 'delayed') {
            statusClass = 'delayed';
        } else if (
            normalizedStatus === 'active' ||
            normalizedStatus === 'in progress'
        ) {
            statusClass = 'active';
        }

        const progress = Number(route.progress ?? 0);

        return {
            id: route.id ?? '',
            recordKey: route.record_key ?? '',
            area: route.area || 'N/A',
            route: route.route_number || 'N/A',
            status: status,
            statusClass: statusClass,
            progress: Math.min(100, Math.max(0, progress)),
            team: route.team || 'Not assigned'
        };
    });

    /*
    |--------------------------------------------------------------------------
    | 3. HTML ESCAPING
    |--------------------------------------------------------------------------
    */

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return entities[character];
        });
    }

    /*
    |--------------------------------------------------------------------------
    | 4. COLLECTION TABLE
    |--------------------------------------------------------------------------
    */

    function renderCollectionTable(data) {
        if (!tableBody) return;

        tableBody.innerHTML = '';

        if (!Array.isArray(data) || data.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="table-empty-state">
                        No collection assignments found for today.
                    </td>
                </tr>
            `;

            return;
        }

        const fragment = document.createDocumentFragment();

        data.forEach(function (route) {
            const row = document.createElement('tr');

            row.classList.add('collection-row');
            row.tabIndex = 0;
            row.setAttribute('role', 'button');
            row.setAttribute(
                'aria-label',
                `View collection details for ${route.area}`
            );

            row.innerHTML = `
                <td>${escapeHTML(route.area)}</td>

                <td>${escapeHTML(route.route)}</td>

                <td>
                    <span class="status-badge ${escapeHTML(route.statusClass)}">
                        ${escapeHTML(route.status)}
                    </span>
                </td>

                <td>
                    <div class="progress-container">
                        <div class="progress-bar">
                            <div
                                class="progress-fill"
                                style="width: ${route.progress}%;">
                            </div>
                        </div>

                        <span>${escapeHTML(route.progress)}%</span>
                    </div>
                </td>

                <td>${escapeHTML(route.team)}</td>
            `;

            row.addEventListener('click', function () {
                openRouteModal(route);
            });

            row.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    openRouteModal(route);
                }
            });

            fragment.appendChild(row);
        });

        tableBody.appendChild(fragment);
    }

    /*
    |--------------------------------------------------------------------------
    | 5. COLLECTION DETAILS MODAL
    |--------------------------------------------------------------------------
    */

    function openRouteModal(route) {
        if (!detailsModal || !modalHeaderTitle || !modalBodyContent) {
            return;
        }

        modalHeaderTitle.textContent = 'Collection Assignment Details';

        modalBodyContent.innerHTML = `
            <div class="modal-detail">

                <p>
                    <strong>Assignment ID:</strong>
                    ${escapeHTML(route.recordKey || route.id)}
                </p>

                <p>
                    <strong>Barangay / Area:</strong>
                    ${escapeHTML(route.area)}
                </p>

                <p>
                    <strong>Route / Activity ID:</strong>
                    ${escapeHTML(route.route)}
                </p>

                <p>
                    <strong>Collection Status:</strong>
                    ${escapeHTML(route.status)}
                </p>

                <p>
                    <strong>Progress:</strong>
                    ${escapeHTML(route.progress)}%
                </p>

                <p>
                    <strong>Assigned Personnel:</strong>
                    ${escapeHTML(route.team)}
                </p>

            </div>
        `;

        showModal();
    }

    /*
    |--------------------------------------------------------------------------
    | 6. RESIDENT REPORT MODAL
    |--------------------------------------------------------------------------
    */

    window.openReportModal = function (title, problem, area, reportDate) {
        if (!detailsModal || !modalHeaderTitle || !modalBodyContent) {
            return;
        }

        modalHeaderTitle.textContent = 'Resident Report Details';

        modalBodyContent.innerHTML = `
            <div class="modal-detail">

                <p>
                    <strong>Report:</strong>
                    ${escapeHTML(title || 'N/A')}
                </p>

                <p>
                    <strong>Problem Type:</strong>
                    ${escapeHTML(problem || 'Not specified')}
                </p>

                <p>
                    <strong>Area:</strong>
                    ${escapeHTML(area || 'Not specified')}
                </p>

                <p>
                    <strong>Report Date:</strong>
                    ${escapeHTML(reportDate || 'Not available')}
                </p>

            </div>
        `;

        showModal();
    };

    /*
    |--------------------------------------------------------------------------
    | 7. MODAL CONTROLS
    |--------------------------------------------------------------------------
    */

    function showModal() {
        if (!detailsModal) return;

        detailsModal.classList.add('active');
    }

    function closeModal() {
        if (!detailsModal) return;

        detailsModal.classList.remove('active');
    }

    if (closeModalIcon) {
        closeModalIcon.addEventListener('click', closeModal);
    }

    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', closeModal);
    }

    if (detailsModal) {
        detailsModal.addEventListener('click', function (event) {
            if (event.target === detailsModal) {
                closeModal();
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal();
            closeSidebar();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | 8. GLOBAL SEARCH
    |--------------------------------------------------------------------------
    */

    function searchCollectionRoutes(searchValue) {
        const keyword = String(searchValue || '')
            .toLowerCase()
            .trim();

        if (!keyword) {
            renderCollectionTable(collectionData);
            return;
        }

        const filteredData = collectionData.filter(function (route) {
            return (
                String(route.area).toLowerCase().includes(keyword) ||
                String(route.route).toLowerCase().includes(keyword) ||
                String(route.status).toLowerCase().includes(keyword) ||
                String(route.team).toLowerCase().includes(keyword) ||
                String(route.recordKey).toLowerCase().includes(keyword)
            );
        });

        renderCollectionTable(filteredData);
    }

    if (globalSearch) {
        globalSearch.addEventListener('input', function () {
            searchCollectionRoutes(this.value);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | 9. SIDEBAR CONTROLS
    |--------------------------------------------------------------------------
    */

    function openSidebar() {
        if (sidebar) {
            sidebar.classList.add('active');
        }

        if (sidebarOverlay) {
            sidebarOverlay.classList.add('active');
        }
    }

    function closeSidebar() {
        if (sidebar) {
            sidebar.classList.remove('active');
        }

        if (sidebarOverlay) {
            sidebarOverlay.classList.remove('active');
        }
    }

    if (menuToggleBtn) {
        menuToggleBtn.addEventListener('click', function () {
            if (sidebar && sidebar.classList.contains('active')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    /*
    |--------------------------------------------------------------------------
    | 10. AUTOMATIC DASHBOARD REFRESH
    |--------------------------------------------------------------------------
    */

    const REFRESH_INTERVAL = 30000;

    setInterval(function () {

        // Do not interrupt the admin while typing.
        const isSearching = globalSearch &&
            document.activeElement === globalSearch;

        // Do not close an open details modal.
        const isModalOpen = detailsModal &&
            detailsModal.classList.contains('active');

        // Do not refresh while the mobile sidebar is open.
        const isSidebarOpen = sidebar &&
            sidebar.classList.contains('active');

        // Do not refresh a hidden browser tab.
        const isPageHidden = document.hidden;

        if (
            !isSearching &&
            !isModalOpen &&
            !isSidebarOpen &&
            !isPageHidden
        ) {
            window.location.reload();
        }

    }, REFRESH_INTERVAL);

    /*
    |--------------------------------------------------------------------------
    | 11. INITIAL DISPLAY
    |--------------------------------------------------------------------------
    */

    renderCollectionTable(collectionData);

});
