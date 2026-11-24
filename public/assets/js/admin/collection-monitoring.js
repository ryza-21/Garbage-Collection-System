document.addEventListener('DOMContentLoaded', function () {
    const mainTableView = document.getElementById('mainTableView');
    const formView = document.getElementById('formView');
    const newActivityForm = document.getElementById('newActivityForm');

    const openNewActivityBtn = document.getElementById('openNewActivityBtn');
    const backButtons = document.querySelectorAll('.back-to-table-btn');

    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const dateFilter = document.getElementById('dateFilter');
    const tableBody = document.getElementById('tableBody');

    const detailsModal = document.getElementById('detailsModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalDetailsContent = document.getElementById('modalDetailsContent');

    const closeDetailsBtn = document.getElementById('closeDetailsBtn');
    const closeDetailsIcon = document.getElementById('closeDetailsIcon');

    const menuToggleBtn = document.getElementById('menuToggleBtn');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function showFormView() {
        newActivityForm.reset();

        mainTableView.style.display = 'none';
        formView.style.display = 'block';
    }

    function backToTableView() {
        formView.style.display = 'none';
        mainTableView.style.display = 'block';
        filterTable();
    }

    openNewActivityBtn.addEventListener('click', showFormView);

    backButtons.forEach(function (button) {
        button.addEventListener('click', backToTableView);
    });

    function filterTable() {
        const searchValue = searchInput.value.trim().toLowerCase();
        const selectedStatus = statusFilter.value;
        const selectedDate = dateFilter.value;

        const rows = tableBody.querySelectorAll('.monitoring-row');

        let visibleCount = 0;

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const startOfWeek = new Date(today);
        const day = startOfWeek.getDay();
        const difference = day === 0 ? 6 : day - 1;
        startOfWeek.setDate(startOfWeek.getDate() - difference);

        rows.forEach(function (row) {
            const id = (row.dataset.id || '').toLowerCase();
            const area = (row.dataset.area || '').toLowerCase();
            const worker = (row.dataset.worker || '').toLowerCase();
            const status = row.dataset.status || '';
            const remarks = (row.dataset.remarks || '').toLowerCase();

            const rowDate = row.dataset.date || '';

            const matchesSearch =
                id.includes(searchValue) ||
                area.includes(searchValue) ||
                worker.includes(searchValue) ||
                remarks.includes(searchValue);

            const matchesStatus =
                selectedStatus === 'all' || status === selectedStatus;

            let matchesDate = true;

            if (selectedDate !== 'all' && rowDate) {
                const dateParts = rowDate.split('-').map(Number);
                const activityDate = new Date(
                    dateParts[0],
                    dateParts[1] - 1,
                    dateParts[2]
                );

                activityDate.setHours(0, 0, 0, 0);

                if (selectedDate === 'today') {
                    matchesDate = activityDate.getTime() === today.getTime();
                }

                if (selectedDate === 'week') {
                    matchesDate =
                        activityDate >= startOfWeek &&
                        activityDate <= today;
                }
            } else if (selectedDate !== 'all' && !rowDate) {
                matchesDate = false;
            }

            const shouldShow = matchesSearch && matchesStatus && matchesDate;

            row.style.display = shouldShow ? '' : 'none';

            if (shouldShow) {
                visibleCount++;
            }
        });

        let emptyRow = document.getElementById('noMatchingActivities');

        if (visibleCount === 0) {
            if (!emptyRow) {
                emptyRow = document.createElement('tr');
                emptyRow.id = 'noMatchingActivities';

                const cell = document.createElement('td');
                cell.colSpan = 7;
                cell.textContent = 'No matching activities found.';
                cell.style.textAlign = 'center';
                cell.style.color = 'var(--text-muted)';
                cell.style.padding = '24px';

                emptyRow.appendChild(cell);
                tableBody.appendChild(emptyRow);
            }
        } else if (emptyRow) {
            emptyRow.remove();
        }
    }

    searchInput.addEventListener('input', filterTable);
    statusFilter.addEventListener('change', filterTable);
    dateFilter.addEventListener('change', filterTable);

    function addModalDetail(label, value) {
        const row = document.createElement('div');
        row.className = 'modal-detail-row';

        const detailLabel = document.createElement('span');
        detailLabel.className = 'modal-detail-label';
        detailLabel.textContent = label;

        const detailValue = document.createElement('span');
        detailValue.className = 'modal-detail-val';
        detailValue.textContent = value || 'No remarks';

        row.appendChild(detailLabel);
        row.appendChild(detailValue);

        modalDetailsContent.appendChild(row);
    }

    function openDetailsModal(row) {
        const id = row.dataset.id || '';
        const area = row.dataset.area || '';
        const worker = row.dataset.worker || '';
        const status = row.dataset.status || '';
        const outcome = row.dataset.outcome || '';
        const remarks = row.dataset.remarks || '';

        modalTitle.textContent = 'Activity - ' + id;
        modalDetailsContent.replaceChildren();

        addModalDetail('Activity ID', id);
        addModalDetail('Area / Route', area);
        addModalDetail('Assigned Worker', worker);
        addModalDetail('Collection Status', status);
        addModalDetail('Collection Outcome', outcome);
        addModalDetail('Remarks', remarks);

        detailsModal.classList.add('active');
    }

    tableBody.addEventListener('click', function (event) {
        const detailsButton = event.target.closest('.btn-details');

        if (!detailsButton) {
            return;
        }

        const row = detailsButton.closest('.monitoring-row');

        if (row) {
            openDetailsModal(row);
        }
    });

    function closeDetailsModal() {
        detailsModal.classList.remove('active');
    }

    closeDetailsBtn.addEventListener('click', closeDetailsModal);
    closeDetailsIcon.addEventListener('click', closeDetailsModal);

    detailsModal.addEventListener('click', function (event) {
        if (event.target === detailsModal) {
            closeDetailsModal();
        }
    });

    if (menuToggleBtn && sidebar && sidebarOverlay) {
        menuToggleBtn.addEventListener('click', function () {
            sidebar.classList.add('mobile-open');
            sidebarOverlay.classList.add('active');
        });

        sidebarOverlay.addEventListener('click', function () {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
        });

        document.querySelectorAll('.nav-item').forEach(function (nav) {
            nav.addEventListener('click', function () {
                sidebar.classList.remove('mobile-open');
                sidebarOverlay.classList.remove('active');
            });
        });
    }

    filterTable();
});