
'use strict';

document.addEventListener('DOMContentLoaded', function () {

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
    const viewDetailsBtn = document.getElementById('viewDetailsBtn');

    let reports = [];

    try {
        reports = JSON.parse(dataElement?.textContent || '[]');
    } catch (error) {
        console.error('Unable to load reports:', error);
    }

    let selectedReport = null;

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function getStatusClass(status) {
        const classes = {
            'New': 'background:#DBEAFE;color:#1D4ED8;',
            'Under Review': 'background:#FEF3C7;color:#92400E;',
            'Resolved': 'background:#D1FAE5;color:#065F46;'
        };

        return classes[status] || 'background:#F1F5F9;color:#475569;';
    }

    function renderReports() {

        if (!tableBody) return;

        const keyword = (searchInput?.value || headerSearch?.value || '').toLowerCase();
        const selectedStatus = statusFilter?.value || 'all';
        const selectedArea = areaFilter?.value || 'all';

        const filteredReports = reports.filter(report => {

            const matchesSearch = [
                report.report_id,
                report.resident,
                report.area,
                report.type,
                report.status
            ].some(value => String(value || '').toLowerCase().includes(keyword));

            const matchesStatus =
                selectedStatus === 'all' || report.status === selectedStatus;

            const matchesArea =
                selectedArea === 'all' || report.area === selectedArea;

            return matchesSearch && matchesStatus && matchesArea;
        });

        if (filteredReports.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align:center;padding:30px;color:#64748B;">
                        No collection problem reports found.
                    </td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = filteredReports.map(report => `
            <tr>
                <td>${escapeHTML(report.report_id)}</td>
                <td>${escapeHTML(report.report_date)}</td>
                <td>${escapeHTML(report.resident)}</td>
                <td>${escapeHTML(report.area)}</td>
                <td>${escapeHTML(report.type)}</td>
                <td>
                    <span style="padding:5px 10px;border-radius:20px;font-size:11px;font-weight:600;${getStatusClass(report.status)}">
                        ${escapeHTML(report.status)}
                    </span>
                </td>
                <td>
                    <button
                        type="button"
                        class="view-report-btn"
                        data-report-id="${escapeHTML(report.report_id)}"
                        style="background:#165F63;color:white;border:none;padding:7px 12px;border-radius:6px;cursor:pointer;">
                        View Details
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function openDetails(report) {

        if (!report || !detailsModal || !modalContent) return;

        selectedReport = report;

        modalTitle.textContent = 'Report Details: ' + report.report_id;

        modalContent.innerHTML = `
            <div class="modal-details-grid">

                <div class="modal-detail-row">
                    <strong>Report ID</strong>
                    <span>${escapeHTML(report.report_id)}</span>
                </div>

                <div class="modal-detail-row">
                    <strong>Report Date</strong>
                    <span>${escapeHTML(report.report_date)}</span>
                </div>

                <div class="modal-detail-row">
                    <strong>Resident</strong>
                    <span>${escapeHTML(report.resident)}</span>
                </div>

                <div class="modal-detail-row">
                    <strong>Area</strong>
                    <span>${escapeHTML(report.area)}</span>
                </div>

                <div class="modal-detail-row">
                    <strong>Report Type</strong>
                    <span>${escapeHTML(report.type)}</span>
                </div>

                <div class="modal-detail-row">
                    <strong>Status</strong>
                    <span>${escapeHTML(report.status)}</span>
                </div>

                <div class="modal-detail-row">
                    <strong>Description</strong>
                    <span>${escapeHTML(report.notes || 'No description provided.')}</span>
                </div>

            </div>
        `;

        detailsModal.classList.add('active');
    }

    function closeDetails() {
        detailsModal?.classList.remove('active');
    }

    tableBody?.addEventListener('click', function (event) {

        const button = event.target.closest('.view-report-btn');

        if (!button) return;

        const report = reports.find(item =>
            item.report_id === button.dataset.reportId
        );

        openDetails(report);
    });

    viewDetailsBtn?.addEventListener('click', function () {

        if (selectedReport) {
            openDetails(selectedReport);
        } else {
            alert('Please select a report first by clicking View Details.');
        }

    });

    closeModalIcon?.addEventListener('click', closeDetails);
    closeModalBtn?.addEventListener('click', closeDetails);

    detailsModal?.addEventListener('click', function (event) {
        if (event.target === detailsModal) {
            closeDetails();
        }
    });

    searchInput?.addEventListener('input', renderReports);
    headerSearch?.addEventListener('input', renderReports);
    statusFilter?.addEventListener('change', renderReports);
    areaFilter?.addEventListener('change', renderReports);

    resetFiltersBtn?.addEventListener('click', function () {

        if (searchInput) searchInput.value = '';
        if (headerSearch) headerSearch.value = '';

        if (statusFilter) statusFilter.value = 'all';
        if (areaFilter) areaFilter.value = 'all';

        renderReports();
    });

    renderReports();

});
