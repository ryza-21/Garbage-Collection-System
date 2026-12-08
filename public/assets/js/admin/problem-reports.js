
'use strict';

document.addEventListener('DOMContentLoaded', function () {

    // ELEMENTS
    const dataElement = document.getElementById('problemReportsData');
    const tableBody = document.getElementById('reportsTableBody');

    const searchInput = document.getElementById('searchInput');
    const headerSearch = document.getElementById('headerSearchInput');

    const statusFilter = document.getElementById('statusFilter');
    const areaFilter = document.getElementById('areaFilter');
    const resetFiltersBtn = document.getElementById('resetFiltersBtn');

    const detailsModal = document.getElementById('detailsModal');
    const modalTitle = document.getElementById('modalReportTitle');
    const modalContent = document.getElementById('modalReportContent');

    const closeModalIcon = document.getElementById('closeModalIcon');
    const closeModalBtn = document.getElementById('closeModalBtn');

    let reports = [];

    // LOAD DATABASE DATA
    try {
        if (dataElement) {
            reports = JSON.parse(dataElement.textContent || '[]');
        }
    } catch (error) {
        console.error('Unable to load problem reports:', error);
        reports = [];
    }

    // ESCAPE HTML
    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    // FORMAT REPORT DATE
    function formatReportDate(value) {
        if (!value) return 'N/A';

        const datePart = String(value).substring(0, 10);
        const parts = datePart.split('-');

        if (parts.length !== 3) return escapeHTML(value);

        const [year, month, day] = parts.map(Number);
        const date = new Date(year, month - 1, day);

        if (Number.isNaN(date.getTime())) return 'N/A';

        return date.toLocaleDateString('en-PH', {
            year: 'numeric',
            month: 'long',
            day: '2-digit'
        });
    }

    // STATUS COLORS
    function getStatusClass(status) {
        const classes = {
            'New': 'background:#DBEAFE;color:#1D4ED8;',
            'Under Review': 'background:#FEF3C7;color:#92400E;',
            'Under Verification': 'background:#FFEDD5;color:#9A3412;',
            'Resolved': 'background:#D1FAE5;color:#065F46;',
            'Closed': 'background:#F1F5F9;color:#475569;',
            'Escalated': 'background:#FEE2E2;color:#B91C1C;'
        };

        return classes[status] || 'background:#F1F5F9;color:#475569;';
    }

    // SEARCH VALUE
    function getSearchValue() {
        const firstSearch = searchInput?.value.trim() || '';
        const secondSearch = headerSearch?.value.trim() || '';

        return (firstSearch || secondSearch).toLowerCase();
    }

    // RENDER REPORTS
    function renderReports() {
        if (!tableBody) return;

        const keyword = getSearchValue();
        const selectedStatus = statusFilter?.value || 'all';
        const selectedArea = areaFilter?.value || 'all';

        const filteredReports = reports.filter(function (report) {
            const searchableFields = [
                report.report_id,
                report.report_date,
                report.resident,
                report.area,
                report.type,
                report.status,
                report.notes
            ];

            const matchesSearch = searchableFields.some(function (value) {
                return String(value || '')
                    .toLowerCase()
                    .includes(keyword);
            });

            const matchesStatus =
                selectedStatus === 'all' ||
                report.status === selectedStatus;

            const matchesArea =
                selectedArea === 'all' ||
                report.area === selectedArea;

            return matchesSearch && matchesStatus && matchesArea;
        });

        if (filteredReports.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7"
                        style="text-align:center;padding:30px;color:#64748B;">
                        No collection problem reports found.
                    </td>
                </tr>
            `;

            updateCount(0);
            return;
        }

        tableBody.innerHTML = filteredReports.map(function (report) {
            return `
                <tr>
                    <td>${escapeHTML(report.report_id)}</td>

                    <td>${escapeHTML(formatReportDate(report.report_date))}</td>

                    <td>${escapeHTML(report.resident)}</td>

                    <td>${escapeHTML(report.area)}</td>

                    <td>${escapeHTML(report.type)}</td>

                    <td>
                        <span style="
                            padding:5px 10px;
                            border-radius:20px;
                            font-size:11px;
                            font-weight:600;
                            ${getStatusClass(report.status)}
                        ">
                            ${escapeHTML(report.status)}
                        </span>
                    </td>

                    <td>
                        <button
                            type="button"
                            class="view-report-btn"
                            data-report-id="${escapeHTML(report.report_id)}"
                            style="
                                background:#165F63;
                                color:white;
                                border:none;
                                padding:7px 12px;
                                border-radius:6px;
                                cursor:pointer;
                            ">
                            View Details
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

        updateCount(filteredReports.length);
    }

    // UPDATE RECORD COUNT
    function updateCount(count) {
        const paginationInfo = document.getElementById('paginationInfo');

        if (paginationInfo) {
            paginationInfo.textContent =
                `Showing ${count} problem report(s)`;
        }
    }

    // GPS LOCATION CONTENT
    function getLocationHTML(report) {
        const latitude = Number(report.latitude);
        const longitude = Number(report.longitude);

        const hasCoordinates =
            report.latitude !== null &&
            report.latitude !== '' &&
            report.longitude !== null &&
            report.longitude !== '' &&
            Number.isFinite(latitude) &&
            Number.isFinite(longitude) &&
            latitude >= -90 &&
            latitude <= 90 &&
            longitude >= -180 &&
            longitude <= 180;

        if (!hasCoordinates) {
            return `
                <div style="
                    padding:14px;
                    background:#F8FAFC;
                    border:1px solid #E2E8F0;
                    border-radius:10px;
                ">
                    <p style="color:#64748B;font-size:13px;">
                        GPS location was not recorded for this report.
                    </p>
                </div>
            `;
        }

        const mapURL =
            `https://www.google.com/maps?q=${latitude},${longitude}`;

        const accuracy = Number(report.location_accuracy);

        return `
            <div style="
                padding:15px;
                background:#F0FDFA;
                border:1px solid #99F6E4;
                border-radius:10px;
            ">
                <div style="
                    display:flex;
                    align-items:center;
                    gap:8px;
                    color:#115E59;
                    font-weight:700;
                    margin-bottom:10px;
                ">
                    <i class="fa-solid fa-location-dot"></i>
                    Automatically Captured GPS Location
                </div>

                <p style="font-size:13px;color:#334155;margin-bottom:6px;">
                    <strong>Latitude:</strong> ${latitude.toFixed(7)}
                </p>

                <p style="font-size:13px;color:#334155;margin-bottom:6px;">
                    <strong>Longitude:</strong> ${longitude.toFixed(7)}
                </p>

                <p style="font-size:12px;color:#64748B;margin-bottom:12px;">
                    <strong>Estimated accuracy:</strong>
                    ${
                        Number.isFinite(accuracy) && accuracy >= 0
                            ? '±' + Math.round(accuracy) + ' meters'
                            : 'Not available'
                    }
                </p>

                <a
                    href="${mapURL}"
                    target="_blank"
                    rel="noopener noreferrer"
                    style="
                        display:inline-flex;
                        align-items:center;
                        gap:7px;
                        background:#165F63;
                        color:white;
                        padding:9px 13px;
                        border-radius:7px;
                        font-size:12px;
                        font-weight:600;
                        text-decoration:none;
                    ">
                    <i class="fa-solid fa-map-location-dot"></i>
                    Open Exact Coordinates in Google Maps
                </a>
            </div>
        `;
    }

    // PHOTO CONTENT
    function getPhotoHTML(report) {
        if (!report.photo_url) {
            return `
                <div style="
                    padding:25px;
                    background:#F8FAFC;
                    border:1px dashed #CBD5E1;
                    border-radius:10px;
                    text-align:center;
                    color:#64748B;
                ">
                    <i class="fa-regular fa-image"
                       style="font-size:28px;margin-bottom:8px;"></i>

                    <p style="font-size:13px;">
                        No photo was attached to this report.
                    </p>
                </div>
            `;
        }

        return `
            <div style="
                border:1px solid #E2E8F0;
                border-radius:10px;
                padding:10px;
                background:#F8FAFC;
            ">
                <img
                    src="${escapeHTML(report.photo_url)}"
                    alt="Uploaded collection problem report photo"
                    style="
                        display:block;
                        width:100%;
                        max-height:350px;
                        object-fit:contain;
                        border-radius:7px;
                        background:#E2E8F0;
                    "
                    onerror="
                        this.style.display='none';
                        this.nextElementSibling.style.display='block';
                    "
                >

                <p style="
                    display:none;
                    color:#B91C1C;
                    font-size:13px;
                    padding:15px;
                ">
                    The uploaded photo could not be loaded.
                </p>

                <a
                    href="${escapeHTML(report.photo_url)}"
                    target="_blank"
                    rel="noopener noreferrer"
                    style="
                        display:inline-block;
                        margin-top:10px;
                        color:#165F63;
                        font-size:12px;
                        font-weight:600;
                        text-decoration:underline;
                    ">
                    View Full Image
                </a>
            </div>
        `;
    }

    // OPEN DETAILS MODAL
    function openDetails(report) {
        if (!report || !detailsModal || !modalContent) return;

        if (modalTitle) {
            modalTitle.textContent =
                'Report Details: ' + report.report_id;
        }

        modalContent.innerHTML = `
            <div class="modal-details-grid">

                <div class="modal-detail-row">
                    <strong>Report ID</strong>
                    <span>${escapeHTML(report.report_id)}</span>
                </div>

                <div class="modal-detail-row">
                    <strong>Report Date</strong>
                    <span>${escapeHTML(formatReportDate(report.report_date))}</span>
                </div>

                <div class="modal-detail-row">
                    <strong>Resident</strong>
                    <span>${escapeHTML(report.resident)}</span>
                </div>

                <div class="modal-detail-row">
                    <strong>Collection Area</strong>
                    <span>${escapeHTML(report.area)}</span>
                </div>

                <div class="modal-detail-row">
                    <strong>Report Type</strong>
                    <span>${escapeHTML(report.type)}</span>
                </div>

                <div class="modal-detail-row">
                    <strong>Status</strong>
                    <span>
                        <span style="
                            display:inline-block;
                            padding:5px 10px;
                            border-radius:20px;
                            font-size:11px;
                            font-weight:600;
                            ${getStatusClass(report.status)}
                        ">
                            ${escapeHTML(report.status)}
                        </span>
                    </span>
                </div>

                <div class="modal-detail-row">
                    <strong>Description</strong>
                    <span style="white-space:pre-wrap;">
                        ${escapeHTML(report.notes || 'No description provided.')}
                    </span>
                </div>

                <div style="grid-column:1/-1;margin-top:12px;">
                    <h4 style="
                        font-size:14px;
                        font-weight:700;
                        color:#0F172A;
                        margin-bottom:10px;
                    ">
                        <i class="fa-solid fa-camera"
                           style="color:#165F63;margin-right:6px;"></i>
                        Uploaded Report Photo
                    </h4>

                    ${getPhotoHTML(report)}
                </div>

                <div style="grid-column:1/-1;margin-top:12px;">
                    <h4 style="
                        font-size:14px;
                        font-weight:700;
                        color:#0F172A;
                        margin-bottom:10px;
                    ">
                        <i class="fa-solid fa-map-location-dot"
                           style="color:#165F63;margin-right:6px;"></i>
                        Report Location
                    </h4>

                    ${getLocationHTML(report)}
                </div>

            </div>
        `;

        detailsModal.classList.add('active');
    }

    // CLOSE MODAL
    function closeDetails() {
        if (detailsModal) {
            detailsModal.classList.remove('active');
        }
    }

    // VIEW DETAILS BUTTON
    if (tableBody) {
        tableBody.addEventListener('click', function (event) {
            const button = event.target.closest('.view-report-btn');

            if (!button) return;

            const report = reports.find(function (item) {
                return String(item.report_id) ===
                    String(button.dataset.reportId);
            });

            openDetails(report);
        });
    }

    // MODAL BUTTONS
    closeModalIcon?.addEventListener('click', closeDetails);
    closeModalBtn?.addEventListener('click', closeDetails);

    detailsModal?.addEventListener('click', function (event) {
        if (event.target === detailsModal) {
            closeDetails();
        }
    });

    // CLOSE WITH ESCAPE KEY
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDetails();
        }
    });

    // SEARCH
    searchInput?.addEventListener('input', function () {
        if (headerSearch) {
            headerSearch.value = this.value;
        }

        renderReports();
    });

    headerSearch?.addEventListener('input', function () {
        if (searchInput) {
            searchInput.value = this.value;
        }

        renderReports();
    });

    // FILTERS
    statusFilter?.addEventListener('change', renderReports);
    areaFilter?.addEventListener('change', renderReports);

    // RESET FILTERS
    resetFiltersBtn?.addEventListener('click', function () {
        if (searchInput) searchInput.value = '';
        if (headerSearch) headerSearch.value = '';

        if (statusFilter) statusFilter.value = 'all';
        if (areaFilter) areaFilter.value = 'all';

        renderReports();
    });

    // INITIAL DISPLAY
    renderReports();
});
