
document.addEventListener('DOMContentLoaded', function () {
    // Views
    const listView = document.getElementById('listViewSection');
    const formView = document.getElementById('formViewSection');

    const recordActionBtn = document.getElementById('recordActionBtn');
    const backToListBtn = document.getElementById('backToListBtn');

    // Table and filters
    const tableBody = document.getElementById('actionsTableBody');
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const dateFilter = document.getElementById('dateFilter');

    // Form fields
    const actionForm = document.getElementById('actionForm');
    const reportSelect = document.getElementById('formReportId');
    const problemInput = document.getElementById('formProblem');
    const zoneInput = document.getElementById('formZone');
    const reportDateInput = document.getElementById('formReportDate');
    const clearFormBtn = document.getElementById('clearFormBtn');
    const actionDateInput = document.getElementById('formDate');

    // Read saved records from Laravel.
    const dataElement = document.getElementById('actionData');
    let actionData = [];

    try {
        actionData = JSON.parse(dataElement?.textContent || '[]');
    } catch (error) {
        console.error('Unable to load action records:', error);
    }

    // Switch between list and form.
    function showList() {
        listView?.classList.add('active');
        formView?.classList.remove('active');
    }

    function showForm() {
        listView?.classList.remove('active');
        formView?.classList.add('active');
    }

    recordActionBtn?.addEventListener('click', function () {
        showForm();
    });

    backToListBtn?.addEventListener('click', function () {
        showList();
    });

    // Safely create table cells.
    function createCell(value) {
        const cell = document.createElement('td');
        cell.textContent = value || '—';
        return cell;
    }

    // Display saved action records.
    function renderTable(records) {
        if (!tableBody) return;

        tableBody.replaceChildren();

        if (!records.length) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 5;
            cell.textContent = 'No action records found. Click "Record New Action" to record an action for a submitted report.';
            cell.style.textAlign = 'center';
            cell.style.padding = '25px';

            row.appendChild(cell);
            tableBody.appendChild(row);
            return;
        }

        records.forEach(function (item) {
            const row = document.createElement('tr');

            row.appendChild(createCell(item.id));
            row.appendChild(createCell(item.problem));
            row.appendChild(createCell(item.action));
            row.appendChild(createCell(item.date));
            row.appendChild(createCell(item.status));

            tableBody.appendChild(row);
        });
    }

    // Search and filter records.
    function filterRecords() {
        const searchTerm = searchInput?.value.toLowerCase().trim() || '';
        const selectedStatus = statusFilter?.value || 'all';
        const selectedDate = dateFilter?.value || 'all';

        const filtered = actionData.filter(function (item) {
            const searchableText = [
                item.id,
                item.problem,
                item.zone,
                item.action,
                item.status,
                item.actionDetails,
                item.resolutionDetails
            ].join(' ').toLowerCase();

            const matchesSearch = searchableText.includes(searchTerm);

            const matchesStatus =
                selectedStatus === 'all' ||
                item.status === selectedStatus;

            const matchesDate =
                selectedDate === 'all' ||
                item.date === selectedDate;

            return matchesSearch && matchesStatus && matchesDate;
        });

        renderTable(filtered);
    }

    searchInput?.addEventListener('input', filterRecords);
    statusFilter?.addEventListener('change', filterRecords);
    dateFilter?.addEventListener('change', filterRecords);

    // Automatically fill report information.
    function fillReportDetails() {
        if (!reportSelect) return;

        const selectedOption =
            reportSelect.options[reportSelect.selectedIndex];

        if (!selectedOption || !selectedOption.value) {
            if (problemInput) problemInput.value = '';
            if (zoneInput) zoneInput.value = '';
            if (reportDateInput) reportDateInput.value = '';
            return;
        }

        if (problemInput) {
            problemInput.value = selectedOption.dataset.problem || '';
        }

        if (zoneInput) {
            zoneInput.value = selectedOption.dataset.zone || '';
        }

        if (reportDateInput) {
            reportDateInput.value =
                selectedOption.dataset.reportDate || '';
        }
    }

    reportSelect?.addEventListener('change', fillReportDetails);

    // Restore selected report after validation errors.
    if (reportSelect?.value) {
        fillReportDetails();
    }

    // Clear form.
    clearFormBtn?.addEventListener('click', function () {
        actionForm?.reset();

        if (reportSelect) reportSelect.value = '';
        if (problemInput) problemInput.value = '';
        if (zoneInput) zoneInput.value = '';
        if (reportDateInput) reportDateInput.value = '';

        if (actionDateInput) {
            actionDateInput.value =
                new Date().toISOString().slice(0, 10);
        }
    });

    // Initial table display.
    renderTable(actionData);
});
