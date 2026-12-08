
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // ELEMENTS
    // ==========================================

    const mainTableView = document.getElementById('mainTableView');
    const formView = document.getElementById('formView');

    const assignmentForm = document.getElementById('assignmentFormView');
    const assignmentMethod = document.getElementById('assignmentMethod');
    const editAssignmentId = document.getElementById('editAssignmentId');

    const openAssignFormBtn = document.getElementById('openAssignFormBtn');
    const assignmentsTableBody = document.getElementById('assignmentsTableBody');

    const formViewTitle = document.getElementById('formViewTitle');

    const inputDate = document.getElementById('inputDate');
    const inputBarangay = document.getElementById('inputBarangay');
    const inputWorkers = document.getElementById('inputWorkers');
    const inputDetails = document.getElementById('inputDetails');
    const inputStatus = document.getElementById('inputStatus');

    const searchInput = document.getElementById('searchInput');
    const dateFilter = document.getElementById('dateFilter');
    const areaFilter = document.getElementById('areaFilter');
    const paginationInfo = document.getElementById('paginationInfo');

    const deleteModal = document.getElementById('deleteModal');
    const closeDeleteModalIcon = document.getElementById('closeDeleteModalIcon');
    const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    const menuToggleBtn = document.getElementById('menuToggleBtn');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    let selectedDeleteForm = null;

    // ==========================================
    // VIEW FUNCTIONS
    // ==========================================

    function showFormView() {
        if (mainTableView) mainTableView.style.display = 'none';
        if (formView) formView.style.display = 'block';
    }

    function backToTableView() {
        if (formView) formView.style.display = 'none';
        if (mainTableView) mainTableView.style.display = 'block';
    }

    window.backToTableView = backToTableView;

    // ==========================================
    // RESET FORM
    // ==========================================

    function resetAssignmentForm() {

        if (assignmentForm) {
            assignmentForm.reset();
            assignmentForm.action = assignmentForm.dataset.storeUrl;
        }

        if (assignmentMethod) {
            assignmentMethod.value = 'POST';
        }

        if (editAssignmentId) {
            editAssignmentId.value = '';
        }

        if (formViewTitle) {
            formViewTitle.textContent = 'Worker Assignment Form';
        }

        if (inputStatus) {
            inputStatus.value = 'Active';
        }
    }

    // ==========================================
    // ADD ASSIGNMENT
    // ==========================================

    if (openAssignFormBtn) {
        openAssignFormBtn.addEventListener('click', function () {
            resetAssignmentForm();
            showFormView();
        });
    }

    // ==========================================
    // EDIT ASSIGNMENT
    // ==========================================

    if (assignmentsTableBody) {

        assignmentsTableBody.addEventListener('click', function (event) {

            const editButton = event.target.closest('.edit-assignment-btn');

            if (!editButton) return;

            resetAssignmentForm();

            const id = editButton.dataset.id;
            const date = editButton.dataset.date;
            const barangayId = editButton.dataset.barangayId;
            const workers = editButton.dataset.workers;
            const details = editButton.dataset.details;
            const status = editButton.dataset.status;

            if (editAssignmentId) {
                editAssignmentId.value = id;
            }

            if (assignmentMethod) {
                assignmentMethod.value = 'PUT';
            }

            if (assignmentForm) {
                const updateUrl = assignmentForm.dataset.updateUrl;

                if (updateUrl) {
                    assignmentForm.action = updateUrl.replace(
                        '__ID__',
                        encodeURIComponent(id)
                    );
                }
            }

            if (formViewTitle) {
                formViewTitle.textContent = 'Edit Worker Assignment';
            }

            if (inputDate) inputDate.value = date || '';
            if (inputBarangay) inputBarangay.value = barangayId || '';
            if (inputWorkers) inputWorkers.value = workers || '';
            if (inputDetails) inputDetails.value = details || '';
            if (inputStatus) inputStatus.value = status || 'Pending';

            showFormView();
        });
    }

    // ==========================================
    // FORM VALIDATION
    // ==========================================

    if (assignmentForm) {

        assignmentForm.addEventListener('submit', function (event) {

            if (!inputBarangay || !inputBarangay.value) {

                event.preventDefault();

                alert('Please select a Barangay.');

                inputBarangay?.focus();

                return;
            }
        });
    }

    // ==========================================
    // SEARCH AND FILTERS
    // ==========================================

    function filterAssignments() {

        if (!assignmentsTableBody) return;

        const searchValue =
            searchInput?.value.toLowerCase().trim() || '';

        const selectedDate =
            dateFilter?.value || 'All';

        const selectedArea =
            areaFilter?.value.toLowerCase() || 'all';

        const rows =
            assignmentsTableBody.querySelectorAll('tr[data-date]');

        let visibleCount = 0;

        rows.forEach(function (row) {

            const rowText = row.textContent.toLowerCase();
            const rowDate = row.dataset.date || '';
            const rowArea = (row.dataset.area || '').toLowerCase();

            const matchesSearch = rowText.includes(searchValue);

            const matchesDate =
                selectedDate === 'All' ||
                rowDate === selectedDate;

            const matchesArea =
                selectedArea === 'all' ||
                rowArea === selectedArea;

            const visible =
                matchesSearch && matchesDate && matchesArea;

            row.style.display = visible ? '' : 'none';

            if (visible) visibleCount++;
        });

        if (paginationInfo) {
            paginationInfo.textContent =
                `Showing ${visibleCount} worker assignment(s)`;
        }
    }

    searchInput?.addEventListener('input', filterAssignments);
    dateFilter?.addEventListener('change', filterAssignments);
    areaFilter?.addEventListener('change', filterAssignments);

    // ==========================================
    // DELETE MODAL
    // ==========================================

    function closeDeleteModal() {

        selectedDeleteForm = null;

        if (deleteModal) {
            deleteModal.style.display = 'none';
        }
    }

    if (assignmentsTableBody) {

        assignmentsTableBody.addEventListener('click', function (event) {

            const deleteButton = event.target.closest('.delete-assignment-btn');

            if (!deleteButton) return;

            const formId = deleteButton.dataset.formId;

            selectedDeleteForm = document.getElementById(formId);

            if (selectedDeleteForm && deleteModal) {
                deleteModal.style.display = 'flex';
            }
        });
    }

    closeDeleteModalIcon?.addEventListener('click', closeDeleteModal);
    cancelDeleteBtn?.addEventListener('click', closeDeleteModal);

    deleteModal?.addEventListener('click', function (event) {

        if (event.target === deleteModal) {
            closeDeleteModal();
        }
    });

    confirmDeleteBtn?.addEventListener('click', function () {

        if (!selectedDeleteForm) return;

        selectedDeleteForm.submit();
    });

    // ==========================================
    // MOBILE SIDEBAR
    // ==========================================

    function openSidebar() {
        sidebar?.classList.add('active');
        sidebarOverlay?.classList.add('active');
    }

    function closeSidebar() {
        sidebar?.classList.remove('active');
        sidebarOverlay?.classList.remove('active');
    }

    menuToggleBtn?.addEventListener('click', openSidebar);
    sidebarOverlay?.addEventListener('click', closeSidebar);

    // ==========================================
    // VALIDATION ERRORS
    // ==========================================

    const hasValidationErrors =
        document.querySelector('.validation-errors');

    if (hasValidationErrors) {
        showFormView();
    }

});
