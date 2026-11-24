
document.addEventListener('DOMContentLoaded', function () {
    // Get collection routes from Laravel
    const collectionData = (window.collectionRoutes || []).map(route => {
        const status = route.status || 'Pending';

        const statusClasses = {
            Active: 'active',
            Completed: 'completed',
            Delayed: 'delayed',
            Pending: 'pending'
        };

        return {
            id: route.id,
            recordKey: route.record_key,
            area: route.area || 'N/A',
            route: route.route_number || 'N/A',
            status: status,
            statusClass: statusClasses[status] || 'pending',
            progress: Number(route.progress || 0),
            team: route.team || 'Not assigned'
        };
    });

    const tableBody = document.getElementById('collectionTableBody');
    const globalSearch = document.getElementById('globalSearch');

    const detailsModal = document.getElementById('detailsModal');
    const modalHeaderTitle = document.getElementById('modalHeaderTitle');
    const modalBodyContent = document.getElementById('modalBodyContent');

    const closeModalIcon = document.getElementById('closeModalIcon');
    const closeModalBtn = document.getElementById('closeModalBtn');

    // Escape text before placing it into HTML
    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => {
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

    // Display collection routes
    function renderCollectionTable(data) {
        if (!tableBody) return;

        tableBody.innerHTML = '';

        if (data.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" style="text-align:center; padding:25px;">
                        No collection routes found.
                    </td>
                </tr>
            `;
            return;
        }

        data.forEach(route => {
            const row = document.createElement('tr');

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
                            <div class="progress-fill"
                                style="width: ${Math.min(100, Math.max(0, route.progress))}%;">
                            </div>
                        </div>
                        <span>${escapeHTML(route.progress)}%</span>
                    </div>
                </td>

                <td>${escapeHTML(route.team)}</td>
            `;

            row.style.cursor = 'pointer';

            row.addEventListener('click', function () {
                openRouteModal(route);
            });

            tableBody.appendChild(row);
        });
    }

    // Open route details
    function openRouteModal(route) {
        if (!detailsModal || !modalHeaderTitle || !modalBodyContent) return;

        modalHeaderTitle.textContent = 'Collection Route Details';

        modalBodyContent.innerHTML = `
            <div class="modal-detail">
                <p><strong>Record ID:</strong> ${escapeHTML(route.recordKey || route.id)}</p>
                <p><strong>Area:</strong> ${escapeHTML(route.area)}</p>
                <p><strong>Route Number:</strong> ${escapeHTML(route.route)}</p>
                <p><strong>Status:</strong> ${escapeHTML(route.status)}</p>
                <p><strong>Progress:</strong> ${escapeHTML(route.progress)}%</p>
                <p><strong>Personnel:</strong> ${escapeHTML(route.team)}</p>
            </div>
        `;

        detailsModal.classList.add('active');
    }

    // Global report modal function for Blade Review buttons
    window.openReportModal = function (title, problem, zone) {
        if (!detailsModal || !modalHeaderTitle || !modalBodyContent) return;

        modalHeaderTitle.textContent = title || 'Resident Report Details';

        modalBodyContent.innerHTML = `
            <div class="modal-detail">
                <p><strong>Report:</strong> ${escapeHTML(title)}</p>
                <p><strong>Problem:</strong> ${escapeHTML(problem)}</p>
                <p><strong>Area:</strong> ${escapeHTML(zone)}</p>
            </div>
        `;

        detailsModal.classList.add('active');
    };

    // Close modal
    function closeModal() {
        if (detailsModal) {
            detailsModal.classList.remove('active');
        }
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

    // Search collection routes
    if (globalSearch) {
        globalSearch.addEventListener('input', function () {
            const searchValue = this.value.toLowerCase().trim();

            const filteredData = collectionData.filter(route => {
                return (
                    String(route.area).toLowerCase().includes(searchValue) ||
                    String(route.route).toLowerCase().includes(searchValue) ||
                    String(route.status).toLowerCase().includes(searchValue) ||
                    String(route.team).toLowerCase().includes(searchValue) ||
                    String(route.recordKey || '').toLowerCase().includes(searchValue)
                );
            });

            renderCollectionTable(filteredData);
        });
    }

    // Initial table display
    renderCollectionTable(collectionData);
});
