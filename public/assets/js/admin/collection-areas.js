document.addEventListener('DOMContentLoaded', function () {

    const tbody = document.getElementById('areaTableBody');

    const searchInput = document.getElementById('searchInput');
    const statusSelect = document.getElementById('statusSelect');
    const daySelect = document.getElementById('daySelect');

    const mainTableView = document.getElementById('mainTableView');
    const formEditView = document.getElementById('formEditView');

    const collectionAreaForm = document.getElementById('collectionAreaForm');
    const openAddModalBtn = document.getElementById('openAddModalBtn');

    const formTitleHeading = document.getElementById('formTitleHeading');
    const formSubHeading = document.getElementById('formSubHeading');

    const formZoneInput = document.getElementById('formZoneInput');
    const formRouteInput = document.getElementById('formRouteInput');
    const formDaySelect = document.getElementById('formDaySelect');
    const formFreqSelect = document.getElementById('formFreqSelect');
    const formStatusSelect = document.getElementById('formStatusSelect');

    const formMethod = document.getElementById('formMethod');
    const formAreaId = document.getElementById('formAreaId');

    if (
        !tbody ||
        !collectionAreaForm ||
        !openAddModalBtn ||
        !formMethod ||
        !formAreaId
    ) {
        console.error('Collection Areas: Required HTML elements are missing.');
        return;
    }

    const storeUrl = collectionAreaForm.dataset.storeUrl;
    const updateUrl = collectionAreaForm.dataset.updateUrl;

    // Open Add Area form
    openAddModalBtn.addEventListener('click', function () {

        collectionAreaForm.reset();

        collectionAreaForm.action = storeUrl;

        formMethod.value = 'POST';
        formAreaId.value = '';

        formTitleHeading.innerText = 'Add Collection Area';
        formSubHeading.innerText = 'Enter the collection area details below.';

        mainTableView.style.display = 'none';
        formEditView.style.display = 'block';
    });

    // Return to table view
    window.backToTableView = function () {
        formEditView.style.display = 'none';
        mainTableView.style.display = 'block';
    };

    // Open Edit Area form
    tbody.addEventListener('click', function (event) {

        const editButton = event.target.closest('.btn-edit-area');

        if (!editButton) {
            return;
        }

        const id = editButton.dataset.id;

        if (!id || !updateUrl) {
            console.error('Collection Areas: Update URL or area ID is missing.');
            return;
        }

        formZoneInput.value = editButton.dataset.zone;
        formRouteInput.value = editButton.dataset.route;
        formDaySelect.value = editButton.dataset.day;
        formFreqSelect.value = editButton.dataset.frequency;
        formStatusSelect.value = editButton.dataset.status;

        formAreaId.value = id;
        formMethod.value = 'PUT';

        collectionAreaForm.action = updateUrl.replace('__AREA__', id);

        formTitleHeading.innerText = 'Edit Collection Area';
        formSubHeading.innerText = 'Update the collection area details below.';

        mainTableView.style.display = 'none';
        formEditView.style.display = 'block';
    });

    // Filter database records
    function filterTable() {

        if (!searchInput || !statusSelect || !daySelect) {
            return;
        }

        const searchValue = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusSelect.value;
        const selectedDay = daySelect.value;

        const rows = tbody.querySelectorAll('tr');

        let visibleCount = 0;

        rows.forEach(function (row) {

            const cells = row.querySelectorAll('td');

            if (cells.length < 6) {
                return;
            }

            const zone = cells[0].textContent.toLowerCase();
            const route = cells[1].textContent.toLowerCase();
            const day = cells[2].textContent.trim();
            const status = cells[4].textContent.trim();

            const matchesSearch =
                zone.includes(searchValue) ||
                route.includes(searchValue);

            const matchesStatus =
                selectedStatus === 'All' ||
                status === selectedStatus;

            const matchesDay =
                selectedDay === 'All' ||
                day === selectedDay;

            const isVisible =
                matchesSearch && matchesStatus && matchesDay;

            row.style.display = isVisible ? '' : 'none';

            if (isVisible) {
                visibleCount++;
            }
        });

        const paginationInfo = document.getElementById('paginationInfo');

        if (paginationInfo) {
            paginationInfo.innerText =
                `Showing ${visibleCount} registered collection area(s)`;
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterTable);
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', filterTable);
    }

    if (daySelect) {
        daySelect.addEventListener('change', filterTable);
    }

    // Select a row and update the overview
    tbody.addEventListener('click', function (event) {

        if (
            event.target.closest('button') ||
            event.target.closest('form')
        ) {
            return;
        }

        const row = event.target.closest('tr');

        if (!row) {
            return;
        }

        const cells = row.querySelectorAll('td');

        if (cells.length < 6) {
            return;
        }

        tbody.querySelectorAll('tr').forEach(function (item) {
            item.classList.remove('selected-row');
        });

        row.classList.add('selected-row');

        const zone = cells[0].textContent.trim();
        const route = cells[1].textContent.trim();
        const day = cells[2].textContent.trim();
        const frequency = cells[3].textContent.trim();
        const status = cells[4].textContent.trim();

        document.getElementById('overviewTitle').innerText =
            `Selected Area Overview: ${zone}`;

        document.getElementById('overviewZone').innerText = zone;
        document.getElementById('overviewRoute').innerText = route;
        document.getElementById('overviewDay').innerText = day;
        document.getElementById('overviewFreq').innerText = frequency;

        const statusElement = document.getElementById('overviewStatus');

        statusElement.innerText = status;
        statusElement.className =
            `overview-field-value status-${status.toLowerCase()}`;
    });

    // Reopen form after Laravel validation errors
    const hasValidationErrors =
        document.querySelector('#formEditView ul') !== null;

    if (hasValidationErrors) {

        mainTableView.style.display = 'none';
        formEditView.style.display = 'block';

        if (formMethod.value === 'PUT' && formAreaId.value) {

            collectionAreaForm.action =
                updateUrl.replace('__AREA__', formAreaId.value);

            formTitleHeading.innerText = 'Edit Collection Area';
            formSubHeading.innerText =
                'Please correct the information below.';

        } else {

            collectionAreaForm.action = storeUrl;

            formTitleHeading.innerText = 'Add Collection Area';
            formSubHeading.innerText =
                'Please correct the information below.';
        }
    }

    // Mobile sidebar
    const menuToggleBtn = document.getElementById('menuToggleBtn');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (menuToggleBtn && sidebar && sidebarOverlay) {

        menuToggleBtn.addEventListener('click', function () {
            sidebar.classList.add('mobile-open');
            sidebarOverlay.classList.add('active');
        });

        sidebarOverlay.addEventListener('click', function () {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
        });
    }

    filterTable();

});