
document.addEventListener('DOMContentLoaded', function () {

    const mainTableView = document.getElementById('mainTableView');
    const formView = document.getElementById('formView');

    const assignmentForm = document.getElementById('assignmentFormView');
    const assignmentMethod = document.getElementById('assignmentMethod');
    const editAssignmentId = document.getElementById('editAssignmentId');

    const openAssignFormBtn = document.getElementById('openAssignFormBtn');
    const tableBody = document.getElementById('assignmentsTableBody');

    const searchInput = document.getElementById('searchInput');
    const dateFilter = document.getElementById('dateFilter');
    const areaFilter = document.getElementById('areaFilter');

    const formTitle = document.getElementById('formViewTitle');

    // Open Add Assignment form
    openAssignFormBtn.addEventListener('click', function () {

        assignmentForm.reset();

        assignmentForm.action = assignmentForm.dataset.storeUrl;
        assignmentMethod.value = 'POST';
        editAssignmentId.value = '';

        formTitle.innerText = 'Worker Assignment Form';

        mainTableView.style.display = 'none';
        formView.style.display = 'block';
    });

    // Return to table
    window.backToTableView = function () {

        formView.style.display = 'none';
        mainTableView.style.display = 'block';
    };

    // Open Edit Assignment form
    tableBody.addEventListener('click', function (event) {

        const editButton = event.target.closest('.btn-icon.edit');

        if (!editButton) {
            return;
        }

        const id = editButton.dataset.id;

        assignmentForm.reset();

        document.getElementById('inputDate').value = editButton.dataset.date;
        document.getElementById('inputArea').value = editButton.dataset.area;
        document.getElementById('inputWorkers').value = editButton.dataset.workers;
        document.getElementById('inputDetails').value = editButton.dataset.details;
        document.getElementById('inputStatus').value = editButton.dataset.status;

        editAssignmentId.value = id;
        assignmentMethod.value = 'PUT';

        assignmentForm.action =
            assignmentForm.dataset.updateUrl.replace('__ID__', id);

        formTitle.innerText = 'Edit Worker Assignment';

        mainTableView.style.display = 'none';
        formView.style.display = 'block';
    });

    // Search and filter database records
    function filterAssignments() {

        const searchValue = searchInput.value.toLowerCase().trim();
        const selectedDate = dateFilter.value;
        const selectedArea = areaFilter.value;

        const rows = tableBody.querySelectorAll('tr');

        let visibleCount = 0;

        rows.forEach(function (row) {

            const cells = row.querySelectorAll('td');

            if (cells.length < 6) {
                return;
            }

            const date = cells[0].textContent.trim();
            const area = cells[1].textContent.trim();

            const rowText = row.textContent.toLowerCase();

            const matchesSearch = rowText.includes(searchValue);
            const matchesDate =
                selectedDate === 'All' || date === selectedDate;

            const matchesArea =
                selectedArea === 'All' || area === selectedArea;

            const visible =
                matchesSearch && matchesDate && matchesArea;

            row.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }
        });

        const paginationInfo = document.getElementById('paginationInfo');

        if (paginationInfo) {
            paginationInfo.innerText =
                `Showing ${visibleCount} worker assignment(s)`;
        }
    }

    searchInput.addEventListener('input', filterAssignments);
    dateFilter.addEventListener('change', filterAssignments);
    areaFilter.addEventListener('change', filterAssignments);

    // Reopen form when Laravel returns validation errors
    const hasErrors =
        document.querySelector('#formView .validation-errors') !== null;

    if (hasErrors) {
        mainTableView.style.display = 'none';
        formView.style.display = 'block';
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

    filterAssignments();

});
