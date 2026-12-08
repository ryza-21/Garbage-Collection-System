
document.addEventListener('DOMContentLoaded', () => {

    // ==================================================
    // ELEMENTS
    // ==================================================

    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const dateFilter = document.getElementById('dateFilter');

    const detailsModal = document.getElementById('detailsModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalDetailsContent = document.getElementById('modalDetailsContent');

    const closeDetailsIcon = document.getElementById('closeDetailsIcon');

    let selectedRow = null;
    let isSaving = false;

    const STATUS_OPTIONS = [
        'Pending',
        'In Progress',
        'Completed',
        'Delayed'
    ];

    const OUTCOME_OPTIONS = [
        'Not Started',
        'Successfully Collected',
        'Partially Collected',
        'Not Collected',
        'Collection Issue Encountered',
        'Fully Collected'
    ];

    // ==================================================
    // CSRF TOKEN
    // ==================================================

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content
            || '';
    }

    // ==================================================
    // ESCAPE HTML
    // ==================================================

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => {
            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return entities[character];
        });
    }

    // ==================================================
    // TOAST NOTIFICATION
    // ==================================================

    function showToast(message, type = 'success') {

        let container = document.getElementById(
            'monitoringToastContainer'
        );

        if (!container) {
            container = document.createElement('div');
            container.id = 'monitoringToastContainer';

            document.body.appendChild(container);
        }

        const toast = document.createElement('div');

        toast.className = 'monitoring-toast';

        if (type === 'error') {
            toast.classList.add('error');
        }

        const icon = document.createElement('i');

        icon.className = type === 'success'
            ? 'fa-solid fa-circle-check'
            : 'fa-solid fa-circle-exclamation';

        const messageElement = document.createElement('span');
        messageElement.textContent = message;

        toast.append(icon, messageElement);
        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.add('show');
        });

        setTimeout(() => {
            toast.classList.remove('show');

            setTimeout(() => toast.remove(), 300);

        }, 3500);
    }

    // ==================================================
    // CLOSE MODAL
    // ==================================================

    function closeDetailsModal(force = false) {

        if (isSaving && !force) {
            return;
        }

        detailsModal?.classList.remove('active');
        detailsModal?.setAttribute('aria-hidden', 'true');

        if (modalDetailsContent) {
            modalDetailsContent.replaceChildren();
        }

        selectedRow = null;
    }

    closeDetailsIcon?.addEventListener('click', () => {
        closeDetailsModal();
    });

    detailsModal?.addEventListener('click', event => {

        if (event.target === detailsModal) {
            closeDetailsModal();
        }

    });

    document.addEventListener('keydown', event => {

        if (
            event.key === 'Escape' &&
            detailsModal?.classList.contains('active') &&
            !isSaving
        ) {
            closeDetailsModal();
        }

    });

    // ==================================================
    // GENERATE SELECT OPTIONS
    // ==================================================

    function createOptions(options, selectedValue) {

        return options.map(option => `
            <option value="${escapeHTML(option)}"
                ${option === selectedValue ? 'selected' : ''}>
                ${escapeHTML(option)}
            </option>
        `).join('');

    }

    // ==================================================
    // OPEN DETAILS MODAL
    // ==================================================

    function openDetailsModal(row) {

        if (!row || !detailsModal || !modalDetailsContent) {
            return;
        }

        if (isSaving) {
            return;
        }

        selectedRow = row;

        const activityId = row.dataset.id || 'N/A';
        const area = row.dataset.area || 'Not specified';
        const worker = row.dataset.worker || 'Not assigned';
        const collectionDate = row.dataset.date || 'Not specified';
        const shift = row.dataset.shift || 'Not specified';

        const status = row.dataset.status || 'Pending';
        const outcome = row.dataset.outcome || 'Not Started';
        const remarks = row.dataset.remarks || '';

        const safeStatus = STATUS_OPTIONS.includes(status)
            ? status
            : 'Pending';

        const safeOutcome = OUTCOME_OPTIONS.includes(outcome)
            ? outcome
            : 'Not Started';

        modalTitle.textContent = `Activity ${activityId}`;

        modalDetailsContent.innerHTML = `

            <div class="monitoring-details">

                <!-- ASSIGNMENT INFORMATION -->

                <div class="monitoring-info-section">

                    <div class="monitoring-section-heading">

                        <i class="fa-solid fa-circle-info"></i>

                        <h3>Assignment Information</h3>

                        <span>Read-only details</span>

                    </div>

                    <div class="monitoring-info-grid">

                        <div class="monitoring-info-card">
                            <span>Activity ID</span>
                            <strong>${escapeHTML(activityId)}</strong>
                        </div>

                        <div class="monitoring-info-card">
                            <span>Area / Route</span>
                            <strong>${escapeHTML(area)}</strong>
                        </div>

                        <div class="monitoring-info-card">
                            <span>Assigned Worker(s)</span>
                            <strong>${escapeHTML(worker)}</strong>
                        </div>

                        <div class="monitoring-info-card">
                            <span>Collection Date</span>
                            <strong>${escapeHTML(collectionDate)}</strong>
                        </div>

                        <div class="monitoring-info-card">
                            <span>Shift</span>
                            <strong>${escapeHTML(shift)}</strong>
                        </div>

                    </div>

                </div>

                <!-- COLLECTION PROGRESS FORM -->

                <div class="monitoring-form-section">

                    <h3>
                        <i class="fa-solid fa-chart-line"></i>
                        Update Collection Progress
                    </h3>

                    <p>
                        Record the actual collection status, outcome,
                        and any important observations.
                    </p>

                </div>

                <form id="monitoringUpdateForm">

                    <div class="monitoring-form-group">

                        <label for="collection_status">
                            Collection Status
                        </label>

                        <select
                            id="collection_status"
                            name="collection_status"
                            required>

                            ${createOptions(STATUS_OPTIONS, safeStatus)}

                        </select>

                    </div>

                    <div class="monitoring-form-group">

                        <label for="collection_outcome">
                            Collection Outcome
                        </label>

                        <select
                            id="collection_outcome"
                            name="collection_outcome"
                            required>

                            ${createOptions(OUTCOME_OPTIONS, safeOutcome)}

                        </select>

                    </div>

                    <div class="monitoring-form-group">

                        <label for="remarks">
                            Remarks
                            <span style="color:#84918e;font-weight:400;">
                                (Optional)
                            </span>
                        </label>

                        <textarea
                            id="remarks"
                            name="remarks"
                            rows="4"
                            maxlength="1000"
                            placeholder="Enter collection observations, issues, or additional information...">${escapeHTML(remarks)}</textarea>

                    </div>

                    <div class="monitoring-form-actions">

                        <button type="button"
                                id="cancelMonitoringBtn">

                            Cancel

                        </button>

                        <button type="submit"
                                id="saveMonitoringBtn">

                            <i class="fa-solid fa-floppy-disk"></i>

                            Save Changes

                        </button>

                    </div>

                </form>

            </div>

        `;

        document.getElementById('cancelMonitoringBtn')
            ?.addEventListener('click', () => {
                closeDetailsModal();
            });

        document.getElementById('monitoringUpdateForm')
            ?.addEventListener('submit', saveMonitoringChanges);

        detailsModal.classList.add('active');
        detailsModal.setAttribute('aria-hidden', 'false');

    }

    // ==================================================
    // UPDATE TABLE ROW
    // ==================================================

    function updateTableRow(row, values) {

        if (!row) {
            return;
        }

        row.dataset.status = values.collection_status;
        row.dataset.outcome = values.collection_outcome;
        row.dataset.remarks = values.remarks;

        const cells = row.querySelectorAll('td');

        // Collection Status
        if (cells[5]) {

            const statusClass = {
                'Completed': 'completed',
                'In Progress': 'in-progress',
                'Delayed': 'delayed',
                'Pending': 'pending'
            }[values.collection_status] || 'pending';

            cells[5].innerHTML = `
                <span class="badge-status ${statusClass}">
                    ${escapeHTML(values.collection_status)}
                </span>
            `;

        }

        // Collection Outcome
        if (cells[6]) {

            const outcomeClass = {
                'Fully Collected': 'text-outcome-green',
                'Successfully Collected': 'text-outcome-green',
                'Partially Collected': 'text-outcome-orange'
            }[values.collection_outcome] || 'badge-outcome-red';

            cells[6].innerHTML = `
                <span class="${outcomeClass}">
                    ${escapeHTML(values.collection_outcome)}
                </span>
            `;

        }

        // Remarks
        if (cells[7]) {
            cells[7].textContent = values.remarks || 'No remarks';
        }

        applyFilters();

    }

    // ==================================================
    // SAVE MONITORING CHANGES
    // ==================================================

    async function saveMonitoringChanges(event) {

        event.preventDefault();

        if (isSaving || !selectedRow) {
            return;
        }

        const form = event.currentTarget;

        const statusInput = form.querySelector(
            '[name="collection_status"]'
        );

        const outcomeInput = form.querySelector(
            '[name="collection_outcome"]'
        );

        const remarksInput = form.querySelector(
            '[name="remarks"]'
        );

        const saveButton = document.getElementById(
            'saveMonitoringBtn'
        );

        const updateUrl = selectedRow.dataset.updateUrl;
        const csrfToken = getCsrfToken();

        if (!updateUrl) {
            showToast('Monitoring update URL is missing.', 'error');
            return;
        }

        if (!csrfToken) {
            showToast('CSRF token is missing. Please refresh the page.', 'error');
            return;
        }

        const values = {
            collection_status: statusInput.value,
            collection_outcome: outcomeInput.value,
            remarks: remarksInput.value.trim()
        };

        if (!STATUS_OPTIONS.includes(values.collection_status)) {
            showToast('Please select a valid collection status.', 'error');
            return;
        }

        if (!OUTCOME_OPTIONS.includes(values.collection_outcome)) {
            showToast('Please select a valid collection outcome.', 'error');
            return;
        }

        isSaving = true;

        saveButton.disabled = true;

        saveButton.innerHTML = `
            <i class="fa-solid fa-spinner fa-spin"></i>
            Saving...
        `;

        try {

            const response = await fetch(updateUrl, {

                method: 'PUT',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },

                body: JSON.stringify(values)

            });

            const result = await response.json();

            if (!response.ok) {

                const validationMessage = result.errors
                    ? Object.values(result.errors).flat().join(' ')
                    : null;

                throw new Error(
                    validationMessage ||
                    result.message ||
                    'Unable to update collection monitoring.'
                );

            }

            if (!result.success) {

                throw new Error(
                    result.message ||
                    'The monitoring update was unsuccessful.'
                );

            }

            // UPDATE THE TABLE
            updateTableRow(selectedRow, values);

            // CLOSE MODAL BEFORE SHOWING SUCCESS
            isSaving = false;

            closeDetailsModal(true);

            // SHOW SUCCESS MESSAGE AFTER MODAL CLOSES
            showToast(
                result.message ||
                'Collection monitoring updated successfully.',
                'success'
            );

        } catch (error) {

            console.error('Collection monitoring error:', error);

            showToast(
                error.message ||
                'Something went wrong while saving.',
                'error'
            );

        } finally {

            isSaving = false;

            if (saveButton) {

                saveButton.disabled = false;

                saveButton.innerHTML = `
                    <i class="fa-solid fa-floppy-disk"></i>
                    Save Changes
                `;

            }

        }

    }

    // ==================================================
    // SEARCH AND FILTER
    // ==================================================

    function applyFilters() {

        const searchValue = searchInput?.value
            .toLowerCase()
            .trim() || '';

        const selectedStatus = statusFilter?.value || 'all';
        const selectedDate = dateFilter?.value || 'all';

        const rows = document.querySelectorAll('.monitoring-row');

        const today = new Date();

        today.setHours(0, 0, 0, 0);

        const startOfWeek = new Date(today);

        startOfWeek.setDate(
            today.getDate() - today.getDay()
        );

        const endOfWeek = new Date(startOfWeek);

        endOfWeek.setDate(startOfWeek.getDate() + 6);
        endOfWeek.setHours(23, 59, 59, 999);

        rows.forEach(row => {

            const rowText = row.textContent.toLowerCase();

            const matchesSearch = rowText.includes(searchValue);

            const matchesStatus =
                selectedStatus === 'all' ||
                row.dataset.status === selectedStatus;

            let matchesDate = true;

            if (selectedDate !== 'all') {

                if (!row.dataset.date) {

                    matchesDate = false;

                } else {

                    const rowDate = new Date(
                        row.dataset.date + 'T00:00:00'
                    );

                    if (Number.isNaN(rowDate.getTime())) {

                        matchesDate = false;

                    } else if (selectedDate === 'today') {

                        matchesDate =
                            rowDate.getTime() === today.getTime();

                    } else if (selectedDate === 'week') {

                        matchesDate =
                            rowDate >= startOfWeek &&
                            rowDate <= endOfWeek;

                    }

                }

            }

            row.style.display =
                matchesSearch && matchesStatus && matchesDate
                    ? ''
                    : 'none';

        });

    }

    searchInput?.addEventListener('input', applyFilters);

    statusFilter?.addEventListener('change', applyFilters);

    dateFilter?.addEventListener('change', applyFilters);

    // ==================================================
    // DETAILS BUTTON
    // ==================================================

    document.addEventListener('click', event => {

        const detailsButton = event.target.closest('.btn-details');

        if (!detailsButton) {
            return;
        }

        const row = detailsButton.closest('.monitoring-row');

        if (row) {
            openDetailsModal(row);
        }

    });

    // ==================================================
    // INITIALIZE
    // ==================================================

    applyFilters();

});
