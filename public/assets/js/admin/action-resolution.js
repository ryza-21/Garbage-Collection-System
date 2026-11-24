'use strict';

const dataElement = document.getElementById('actionData');

const actionData = dataElement
    ? JSON.parse(dataElement.textContent)
    : [];

const listViewSection = document.getElementById('listViewSection');
const formViewSection = document.getElementById('formViewSection');
const actionsTableBody = document.getElementById('actionsTableBody');

const actionForm = document.getElementById('actionForm');

const searchInput = document.getElementById('searchInput');
const statusFilter = document.getElementById('statusFilter');
const dateFilter = document.getElementById('dateFilter');

const recordActionBtn = document.getElementById('recordActionBtn');
const backToListBtn = document.getElementById('backToListBtn');
const clearFormBtn = document.getElementById('clearFormBtn');

const formReportId = document.getElementById('formReportId');
const formProblem = document.getElementById('formProblem');
const formZone = document.getElementById('formZone');
const formReportDate = document.getElementById('formReportDate');
const formAction = document.getElementById('formAction');
const formActionDetails = document.getElementById('formActionDetails');
const formDate = document.getElementById('formDate');
const formStatus = document.getElementById('formStatus');
const formResolutionDetails = document.getElementById('formResolutionDetails');

function showListView() {
    listViewSection.classList.add('active');
    formViewSection.classList.remove('active');
}

function showFormView(item = null) {
    listViewSection.classList.remove('active');
    formViewSection.classList.add('active');

    actionForm.reset();

    if (item) {
        formReportId.value = item.id || '';
        formProblem.value = item.problem || '';
        formZone.value = item.zone || '';
        formReportDate.value = item.reportDateValue || '';
        formAction.value = item.action || '';
        formActionDetails.value = item.actionDetails || '';
        formDate.value = item.dateValue || '';
        formStatus.value = item.status || '';
        formResolutionDetails.value = item.resolutionDetails || '';
    }
}

function renderTable() {
    if (!actionsTableBody) return;

    const searchValue = searchInput.value.trim().toLowerCase();
    const selectedStatus = statusFilter.value;
    const selectedDate = dateFilter.value;

    actionsTableBody.innerHTML = '';

    const filtered = actionData.filter(item => {
        const matchesSearch =
            String(item.id || '').toLowerCase().includes(searchValue) ||
            String(item.problem || '').toLowerCase().includes(searchValue) ||
            String(item.action || '').toLowerCase().includes(searchValue);

        const matchesStatus =
            selectedStatus === 'all' ||
            item.status === selectedStatus;

        const matchesDate =
            selectedDate === 'all' ||
            item.date === selectedDate;

        return matchesSearch && matchesStatus && matchesDate;
    });

    if (filtered.length === 0) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');

        cell.colSpan = 5;
        cell.style.textAlign = 'center';
        cell.style.color = '#94A3B8';
        cell.style.padding = '24px';
        cell.textContent = 'No matching records found.';

        row.appendChild(cell);
        actionsTableBody.appendChild(row);
        return;
    }

    filtered.forEach(item => {
        const row = document.createElement('tr');
        row.style.cursor = 'pointer';

        const values = [
            [item.id, 'report-id'],
            [item.problem, ''],
            [item.action, ''],
            [item.date, '']
        ];

        values.forEach(([value, className]) => {
            const cell = document.createElement('td');
            cell.textContent = value || '';

            if (className) {
                cell.className = className;
            }

            row.appendChild(cell);
        });

        const statusCell = document.createElement('td');
        const statusBadge = document.createElement('span');

        statusBadge.className =
            `badge-status ${item.statusClass || ''}`;

        statusBadge.textContent = item.status || '';

        statusCell.appendChild(statusBadge);
        row.appendChild(statusCell);

        row.addEventListener('click', () => {
            showFormView(item);
        });

        actionsTableBody.appendChild(row);
    });
}

if (recordActionBtn) {
    recordActionBtn.addEventListener('click', () => {
        showFormView();
    });
}

if (backToListBtn) {
    backToListBtn.addEventListener('click', showListView);
}

if (clearFormBtn) {
    clearFormBtn.addEventListener('click', () => {
        actionForm.reset();
    });
}

if (searchInput) {
    searchInput.addEventListener('input', renderTable);
}

if (statusFilter) {
    statusFilter.addEventListener('change', renderTable);
}

if (dateFilter) {
    dateFilter.addEventListener('change', renderTable);
}

// Mobile sidebar
const menuToggleBtn = document.getElementById('menuToggleBtn');
const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');

function openMobileSidebar() {
    if (sidebar) sidebar.classList.add('mobile-open');
    if (sidebarOverlay) sidebarOverlay.classList.add('active');
}

function closeMobileSidebar() {
    if (sidebar) sidebar.classList.remove('mobile-open');
    if (sidebarOverlay) sidebarOverlay.classList.remove('active');
}

if (menuToggleBtn) {
    menuToggleBtn.addEventListener('click', openMobileSidebar);
}

if (sidebarOverlay) {
    sidebarOverlay.addEventListener('click', closeMobileSidebar);
}

document.querySelectorAll('.nav-item').forEach(nav => {
    nav.addEventListener('click', closeMobileSidebar);
});

renderTable();