
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // ELEMENTS
    // ==========================================

    const tableView = document.getElementById('mainTableView');
    const formView = document.getElementById('formEditView');

    const areaForm = document.getElementById('collectionAreaForm');

    const searchInput = document.getElementById('searchInput');
    const globalSearch = document.getElementById('globalSearch');

    const statusSelect = document.getElementById('statusSelect');
    const daySelect = document.getElementById('daySelect');

    const tableBody = document.getElementById('areaTableBody');

    const openAddButton = document.getElementById('openAddModalBtn');
    const backButton = document.getElementById('backToTableBtn');
    const cancelButton = document.getElementById('cancelFormBtn');

    const barangayInput = document.getElementById('formZoneInput');
    const routeInput = document.getElementById('formRouteInput');
    const dayInput = document.getElementById('formDaySelect');
    const frequencyInput = document.getElementById('formFreqSelect');
    const statusInput = document.getElementById('formStatusSelect');

    const formMethod = document.getElementById('formMethod');
    const areaIdInput = document.getElementById('formAreaId');

    const formTitle = document.getElementById('formTitleHeading');
    const formSubtitle = document.getElementById('formSubHeading');

    const saveButton = document.getElementById('saveAreaBtn');

    const paginationInfo = document.getElementById('paginationInfo');

    // ==========================================
    // CHECK REQUIRED ELEMENTS
    // ==========================================

    if (!areaForm || !tableView || !formView) {
        console.error('Collection Areas: Required page elements were not found.');
        return;
    }

    const storeUrl = areaForm.dataset.storeUrl;
    const updateUrl = areaForm.dataset.updateUrl;

    // ==========================================
    // VIEW MANAGEMENT
    // ==========================================

    function showTableView() {
        tableView.hidden = false;
        formView.hidden = true;
    }

    function showFormView() {
        tableView.hidden = true;
        formView.hidden = false;
    }

    // ==========================================
    // FORM RESET
    // ==========================================

    function resetForm() {

        areaForm.reset();

        areaForm.action = storeUrl;

        formMethod.value = 'POST';
        areaIdInput.value = '';

        barangayInput.value = '';
        routeInput.value = '';

        dayInput.value = 'Monday';
        frequencyInput.value = 'Weekly';
        statusInput.value = 'Active';

        formTitle.textContent = 'Add Barangay Collection Area';

        formSubtitle.textContent =
            'Register a collection schedule for an official barangay.';

        saveButton.innerHTML =
            '<i class="fa-solid fa-floppy-disk"></i> Save Collection Area';
    }

    // ==========================================
    // ADD COLLECTION AREA
    // ==========================================

    function openAddForm() {

        resetForm();

        showFormView();
    }

    // ==========================================
    // EDIT COLLECTION AREA
    // ==========================================

    function openEditForm(button) {

        const id = button.dataset.id;

        const barangay = button.dataset.zone;
        const route = button.dataset.route;
        const day = button.dataset.day;
        const frequency = button.dataset.frequency;
        const status = button.dataset.status;

        if (!id) {
            console.error('Collection Area ID is missing.');
            return;
        }

        barangayInput.value = barangay;
        routeInput.value = route;
        dayInput.value = day;
        frequencyInput.value = frequency;
        statusInput.value = status;

        areaIdInput.value = id;

        formMethod.value = 'PUT';

        areaForm.action = updateUrl.replace('__AREA__', id);

        formTitle.textContent = 'Edit Barangay Collection Area';

        formSubtitle.textContent =
            'Update the barangay collection schedule and route details.';

        saveButton.innerHTML =
            '<i class="fa-solid fa-floppy-disk"></i> Update Collection Area';

        showFormView();
    }

    // ==========================================
    // BARANGAY OVERVIEW
    // ==========================================

    function updateOverview(row) {

        if (!row) {
            return;
        }

        const overviewTitle = document.getElementById('overviewTitle');
        const overviewZone = document.getElementById('overviewZone');
        const overviewRoute = document.getElementById('overviewRoute');
        const overviewDay = document.getElementById('overviewDay');
        const overviewFrequency = document.getElementById('overviewFreq');
        const overviewStatus = document.getElementById('overviewStatus');

        if (overviewTitle) {
            overviewTitle.textContent =
                'Selected Barangay Overview: ' + row.dataset.barangay;
        }

        if (overviewZone) {
            overviewZone.textContent = row.dataset.barangay;
        }

        if (overviewRoute) {
            overviewRoute.textContent = row.dataset.route;
        }

        if (overviewDay) {
            overviewDay.textContent = row.dataset.day;
        }

        if (overviewFrequency) {
            overviewFrequency.textContent = row.dataset.frequency;
        }

        if (overviewStatus) {
            overviewStatus.textContent = row.dataset.status;
        }
    }

    // ==========================================
    // SEARCH AND FILTER
    // ==========================================

    function filterAreas() {

        if (!tableBody) {
            return;
        }

        const keyword = searchInput
            ? searchInput.value.trim().toLowerCase()
            : '';

        const selectedStatus = statusSelect
            ? statusSelect.value.toLowerCase()
            : 'all';

        const selectedDay = daySelect
            ? daySelect.value.toLowerCase()
            : 'all';

        const rows = tableBody.querySelectorAll('.area-row');

        let visibleCount = 0;
        let firstVisibleRow = null;

        rows.forEach(function (row) {

            const barangay = (row.dataset.barangay || '').toLowerCase();
            const route = (row.dataset.route || '').toLowerCase();
            const status = (row.dataset.status || '').toLowerCase();
            const day = (row.dataset.day || '').toLowerCase();

            const matchesSearch =
                barangay.includes(keyword) ||
                route.includes(keyword);

            const matchesStatus =
                selectedStatus === 'all' ||
                status === selectedStatus;

            const matchesDay =
                selectedDay === 'all' ||
                day === selectedDay;

            const isVisible =
                matchesSearch &&
                matchesStatus &&
                matchesDay;

            row.hidden = !isVisible;

            if (isVisible) {

                visibleCount++;

                if (!firstVisibleRow) {
                    firstVisibleRow = row;
                }
            }

        });

        if (paginationInfo) {
            paginationInfo.textContent =
                'Showing ' + visibleCount +
                ' of ' + rows.length +
                ' collection area(s)';
        }

        if (firstVisibleRow) {
            updateOverview(firstVisibleRow);
        } else {
            clearOverview();
        }
    }

    // ==========================================
    // CLEAR OVERVIEW
    // ==========================================

    function clearOverview() {

        const fields = [
            'overviewTitle',
            'overviewZone',
            'overviewRoute',
            'overviewDay',
            'overviewFreq',
            'overviewStatus'
        ];

        fields.forEach(function (id) {

            const element = document.getElementById(id);

            if (element) {
                element.textContent =
                    id === 'overviewTitle'
                        ? 'No matching collection area'
                        : '—';
            }

        });
    }

    // ==========================================
    // DELETE CONFIRMATION
    // ==========================================

    function handleDeleteConfirmation(event) {

        const confirmed = window.confirm(
            'Are you sure you want to delete this collection area? This action cannot be undone.'
        );

        if (!confirmed) {
            event.preventDefault();
        }
    }

    // ==========================================
    // TABLE EVENT DELEGATION
    // ==========================================

    if (tableBody) {

        tableBody.addEventListener('click', function (event) {

            const editButton = event.target.closest('.btn-edit-area');

            if (editButton) {
                event.preventDefault();
                openEditForm(editButton);
                return;
            }

            const deleteForm = event.target.closest('.delete-area-form');

            if (deleteForm) {
                return;
            }

            const selectedRow = event.target.closest('.area-row');

            if (selectedRow) {
                updateOverview(selectedRow);
            }

        });

        tableBody.addEventListener('submit', function (event) {

            const deleteForm = event.target.closest('.delete-area-form');

            if (deleteForm) {
                handleDeleteConfirmation(event);
            }

        });
    }

    // ==========================================
    // BUTTON EVENTS
    // ==========================================

    if (openAddButton) {
        openAddButton.addEventListener('click', openAddForm);
    }

    if (backButton) {
        backButton.addEventListener('click', function () {
            showTableView();
        });
    }

    if (cancelButton) {
        cancelButton.addEventListener('click', function () {
            showTableView();
        });
    }

    // ==========================================
    // FILTER EVENTS
    // ==========================================

    if (searchInput) {
        searchInput.addEventListener('input', filterAreas);
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', filterAreas);
    }

    if (daySelect) {
        daySelect.addEventListener('change', filterAreas);
    }

    // Global header search also searches collection areas.
    if (globalSearch && searchInput) {

        globalSearch.addEventListener('input', function () {

            searchInput.value = globalSearch.value;

            filterAreas();
        });
    }

    // ==========================================
    // VALIDATION ERROR HANDLING
    // ==========================================

    const hasValidationErrors =
        areaForm.dataset.hasErrors === '1';

    if (hasValidationErrors) {
        showFormView();
    }

    // ==========================================
    // INITIAL OVERVIEW
    // ==========================================

    filterAreas();

    // ==========================================
    // SIDEBAR MOBILE TOGGLE
    // ==========================================

    const menuButton = document.getElementById('menuToggleBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (menuButton && sidebar) {

        menuButton.addEventListener('click', function () {

            sidebar.classList.toggle('active');

            if (overlay) {
                overlay.classList.toggle('active');
            }

        });
    }

    if (overlay && sidebar) {

        overlay.addEventListener('click', function () {

            sidebar.classList.remove('active');
            overlay.classList.remove('active');

        });
    }

});
