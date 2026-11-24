document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.getElementById('alertsTableBody');
    const searchInput = document.getElementById('searchInput');
    const areaFilter = document.getElementById('areaFilter');
    const typeFilter = document.getElementById('typeFilter');

    const mainTableView = document.getElementById('mainTableView');
    const formView = document.getElementById('formView');
    const sendAlertForm = document.getElementById('sendAlertForm');
    const openSendAlertView = document.getElementById('openSendAlertView');

    const detailAlertModal = document.getElementById('detailAlertModal');
    const menuToggleBtn = document.getElementById('menuToggleBtn');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function renderAlertsTable() {
        const searchVal = searchInput.value.toLowerCase().trim();
        const areaVal = areaFilter.value;
        const typeVal = typeFilter.value;

        const rows = tbody.querySelectorAll('.alert-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const searchText = row.dataset.search || '';
            const area = row.dataset.area || '';
            const type = row.dataset.type || '';

            const matchesSearch = searchText.includes(searchVal);
            const matchesArea = areaVal === 'All' || area === areaVal;
            const matchesType = typeVal === 'All' || type === typeVal;

            const shouldShow = matchesSearch && matchesArea && matchesType;

            row.style.display = shouldShow ? '' : 'none';

            if (shouldShow) {
                visibleCount++;
            }
        });

        let noResultsRow = document.getElementById('noMatchingAlertsRow');

        if (visibleCount === 0) {
            if (!noResultsRow) {
                noResultsRow = document.createElement('tr');
                noResultsRow.id = 'noMatchingAlertsRow';

                const cell = document.createElement('td');
                cell.colSpan = 6;
                cell.style.textAlign = 'center';
                cell.style.color = 'var(--text-muted)';
                cell.style.padding = '20px';
                cell.textContent = 'No collection notifications found.';

                noResultsRow.appendChild(cell);
                tbody.appendChild(noResultsRow);
            }
        } else if (noResultsRow) {
            noResultsRow.remove();
        }
    }

    function showFormView() {
        mainTableView.style.display = 'none';
        formView.style.display = 'block';
        sendAlertForm.reset();
    }

    function backToTableView() {
        formView.style.display = 'none';
        mainTableView.style.display = 'block';
        renderAlertsTable();
    }

    function showDetailModal(row) {
        document.getElementById('detailTime').textContent = row.dataset.timestamp;
        document.getElementById('detailArea').textContent = row.dataset.area;
        document.getElementById('detailType').textContent = row.dataset.type;
        document.getElementById('detailSentBy').textContent = row.dataset.sentBy;
        document.getElementById('detailMsg').textContent = row.dataset.message;

        detailAlertModal.classList.add('active');
    }

    function closeDetailModal() {
        detailAlertModal.classList.remove('active');
    }

    if (openSendAlertView) {
        openSendAlertView.addEventListener('click', showFormView);
    }

    tbody.addEventListener('click', function (event) {
        const row = event.target.closest('.alert-row');

        if (row) {
            showDetailModal(row);
        }
    });

    document.getElementById('closeDetailModalIcon')
        .addEventListener('click', closeDetailModal);

    document.getElementById('closeDetailBtn')
        .addEventListener('click', closeDetailModal);

    detailAlertModal.addEventListener('click', function (event) {
        if (event.target === detailAlertModal) {
            closeDetailModal();
        }
    });

    searchInput.addEventListener('input', renderAlertsTable);
    areaFilter.addEventListener('change', renderAlertsTable);
    typeFilter.addEventListener('change', renderAlertsTable);

    const backButtons = document.querySelectorAll('[onclick="backToTableView()"]');

    backButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            backToTableView();
        });

        button.removeAttribute('onclick');
    });

    function openSidebar() {
        sidebar.classList.add('mobile-open');
        sidebarOverlay.classList.add('active');
    }

    function closeSidebar() {
        sidebar.classList.remove('mobile-open');
        sidebarOverlay.classList.remove('active');
    }

    if (menuToggleBtn) {
        menuToggleBtn.addEventListener('click', openSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    document.querySelectorAll('.nav-item').forEach(nav => {
        nav.addEventListener('click', closeSidebar);
    });

    renderAlertsTable();
});