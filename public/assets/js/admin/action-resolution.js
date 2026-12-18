
document.addEventListener('DOMContentLoaded', function () {

    // =====================================================
    // 1. ELEMENTS
    // =====================================================

    const tableBody = document.getElementById('actionsTableBody');
    const actionDataElement = document.getElementById('actionData');

    const formSection = document.getElementById('formViewSection');
    const detailsSection = document.getElementById('detailsViewSection');

    const recordButton = document.getElementById('recordActionBtn');
    const backButton = document.getElementById('backToListBtn');
    const closeDetailsButton = document.getElementById('closeDetailsModal');
    const detailsCloseButton = document.getElementById('detailsCloseButton');

    const form = document.getElementById('actionForm');
    const storeUrl = form?.dataset.storeUrl || form?.action || '';
    const updateUrlTemplate = form?.dataset.updateUrl || '';

    const methodInput = document.getElementById('actionMethod');
    const saveButton = document.getElementById('saveUpdateBtn');
    const saveText = document.getElementById('saveUpdateText');
    const clearButton = document.getElementById('clearFormBtn');

    const reportSelect = document.getElementById('formReportId');
    const problemInput = document.getElementById('formProblem');
    const zoneInput = document.getElementById('formZone');
    const reportDateInput = document.getElementById('formReportDate');

    const actionSelect = document.getElementById('formAction');
    const actionDateInput = document.getElementById('formDate');
    const statusSelect = document.getElementById('formStatus');
    const actionDetailsInput = document.getElementById('formActionDetails');
    const resolutionDetailsInput = document.getElementById('formResolutionDetails');

    const afterPhotoInput = document.getElementById('afterPhoto');
    const afterPhotoPreview = document.getElementById('afterPhotoPreview');

    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const dateFilter = document.getElementById('dateFilter');

    const detailReportId = document.getElementById('detailReportId');
    const detailProblem = document.getElementById('detailProblem');
    const detailZone = document.getElementById('detailZone');
    const detailReportDate = document.getElementById('detailReportDate');
    const detailActionDate = document.getElementById('detailActionDate');
    const detailAction = document.getElementById('detailAction');
    const detailStatus = document.getElementById('detailStatus');
    const detailActionDetails = document.getElementById('detailActionDetails');

    const beforeImage = document.getElementById('detailBeforePhoto');
    const afterImage = document.getElementById('detailAfterPhoto');
    const noBeforeImage = document.getElementById('noBeforePhoto');
    const noAfterImage = document.getElementById('noAfterPhoto');

    // =====================================================
    // 2. LOAD DATA
    // =====================================================

    let actionData = [];

    try {
        actionData = JSON.parse(actionDataElement?.textContent || '[]');

        if (!Array.isArray(actionData)) {
            actionData = [];
        }
    } catch (error) {
        console.error('Unable to read action data:', error);
        actionData = [];
    }

    // =====================================================
    // 3. HELPERS
    // =====================================================

    function value(item, keys, fallback = '') {
        for (const key of keys) {
            if (
                item &&
                item[key] !== undefined &&
                item[key] !== null &&
                String(item[key]).trim() !== ''
            ) {
                return item[key];
            }
        }

        return fallback;
    }

    function reportId(item) {
        return value(item, ['report_id', 'original_report_id'], 'No Report ID');
    }

    function resolutionId(item) {
        return value(item, ['resolutionId', 'resolution_id'], '');
    }

    function problem(item) {
        return value(item, ['problem', 'reported_problem', 'type'], 'Not specified');
    }

    function zone(item) {
        return value(item, ['zone', 'area', 'barangay'], 'Not specified');
    }

    function reportDate(item) {
        return value(item, ['reportDate', 'report_date'], '—');
    }

    function reportDateValue(item) {
        return value(item, ['reportDateValue', 'report_date'], '');
    }

    function actionDate(item) {
        return value(item, ['date', 'action_date', 'actionDate'], '—');
    }

    function actionDateValue(item) {
        return value(item, ['dateValue', 'action_date'], '');
    }

    function actionTaken(item) {
        return value(item, ['action', 'action_taken', 'actionTaken'], '—');
    }

    function finalStatus(item) {
        return value(item, ['status', 'final_status', 'finalStatus'], '—');
    }

    function actionDetails(item) {
        return value(item, ['actionDetails', 'action_details'], '');
    }

    function resolutionDetails(item) {
        return value(item, ['resolutionDetails', 'resolution_details'], '');
    }

    function beforePhoto(item) {
        return value(
            item,
            ['beforePhotoUrl', 'before_photo_url', 'before_photo', 'photo_url'],
            ''
        );
    }

    function afterPhoto(item) {
        return value(
            item,
            ['afterPhotoUrl', 'after_photo_url'],
            ''
        );
    }

    function localDate() {
        const now = new Date();

        return [
            now.getFullYear(),
            String(now.getMonth() + 1).padStart(2, '0'),
            String(now.getDate()).padStart(2, '0')
        ].join('-');
    }

    function updateBodyScroll() {
        const open =
            formSection?.classList.contains('active') ||
            detailsSection?.classList.contains('active');

        document.body.style.overflow = open ? 'hidden' : '';
    }

    function showForm() {
        formSection?.classList.add('active');
        updateBodyScroll();
    }

    function hideForm() {
        formSection?.classList.remove('active');
        updateBodyScroll();
    }

    function showDetails() {
        detailsSection?.classList.add('active');
        updateBodyScroll();
    }

    function hideDetails() {
        detailsSection?.classList.remove('active');
        updateBodyScroll();
    }

    // =====================================================
    // 4. PHOTO DISPLAY
    // =====================================================

    function displayPhoto(image, placeholder, url) {
        if (!image || !placeholder) return;

        image.style.display = 'none';
        image.removeAttribute('src');

        placeholder.style.display = 'flex';

        if (!url) return;

        image.onload = function () {
            image.style.display = 'block';
            placeholder.style.display = 'none';
        };

        image.onerror = function () {
            image.style.display = 'none';
            image.removeAttribute('src');
            placeholder.style.display = 'flex';
        };

        image.src = url;
    }

    // =====================================================
    // 5. TABLE RENDERING
    // =====================================================

    function createCell(text) {
        const cell = document.createElement('td');
        cell.textContent = text || '—';
        return cell;
    }

    function renderTable(data) {
        if (!tableBody) return;

        tableBody.innerHTML = '';

        if (!data.length) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 6;
            cell.className = 'empty-table';
            cell.textContent = 'No action and resolution records found.';

            row.appendChild(cell);
            tableBody.appendChild(row);

            return;
        }

        data.forEach(function (item) {
            const row = document.createElement('tr');

            row.appendChild(createCell(reportId(item)));
            row.appendChild(createCell(problem(item)));
            row.appendChild(createCell(actionTaken(item)));
            row.appendChild(createCell(actionDate(item)));

            // STATUS
            const statusCell = document.createElement('td');
            const statusBadge = document.createElement('span');

            statusBadge.textContent = finalStatus(item);

            statusBadge.className =
                String(finalStatus(item)).toLowerCase() === 'resolved'
                    ? 'resolved'
                    : 'action-taken';

            statusCell.appendChild(statusBadge);
            row.appendChild(statusCell);

            // ACTION BUTTONS
            const buttonsCell = document.createElement('td');
            const buttonWrapper = document.createElement('div');

            buttonWrapper.className = 'action-buttons';

            // VIEW DETAILS BUTTON
            const viewButton = document.createElement('button');

            viewButton.type = 'button';
            viewButton.className = 'view-details-btn';

            const viewText = document.createElement('span');
            viewText.textContent = 'View Details';

            viewButton.appendChild(viewText);

            viewButton.addEventListener('click', function () {
                openDetails(item);
            });

            // EDIT BUTTON WITH FONT AWESOME ICON
            const editButton = document.createElement('button');

            editButton.type = 'button';
            editButton.className = 'edit-action-btn';
            editButton.setAttribute('aria-label', 'Edit action resolution');

            const editIcon = document.createElement('i');

            editIcon.className = 'fa-solid fa-pen-to-square';
            editIcon.setAttribute('aria-hidden', 'true');

            const editText = document.createElement('span');
            editText.textContent = 'Edit';

            editButton.appendChild(editIcon);
            editButton.appendChild(editText);

            editButton.addEventListener('click', function () {
                openEditForm(item);
            });

            buttonWrapper.appendChild(viewButton);
            buttonWrapper.appendChild(editButton);

            buttonsCell.appendChild(buttonWrapper);
            row.appendChild(buttonsCell);

            tableBody.appendChild(row);
        });
    }

    // =====================================================
    // 6. VIEW DETAILS
    // =====================================================

    function openDetails(item) {
        if (!item) return;

        if (detailReportId) {
            detailReportId.textContent = reportId(item);
        }

        if (detailProblem) {
            detailProblem.textContent = problem(item);
        }

        if (detailZone) {
            detailZone.textContent = zone(item);
        }

        if (detailReportDate) {
            detailReportDate.textContent = reportDate(item);
        }

        if (detailActionDate) {
            detailActionDate.textContent = actionDate(item);
        }

        if (detailAction) {
            detailAction.textContent = actionTaken(item);
        }

        if (detailStatus) {
            detailStatus.textContent = finalStatus(item);
        }

        if (detailActionDetails) {
            const details = [
                actionDetails(item),
                resolutionDetails(item)
            ].filter(Boolean).join('\n\n');

            detailActionDetails.textContent =
                details || 'No additional details provided.';
        }

        displayPhoto(
            beforeImage,
            noBeforeImage,
            beforePhoto(item)
        );

        displayPhoto(
            afterImage,
            noAfterImage,
            afterPhoto(item)
        );

        showDetails();
    }

    closeDetailsButton?.addEventListener('click', hideDetails);
    detailsCloseButton?.addEventListener('click', hideDetails);

    // =====================================================
    // 7. REPORT DROPDOWN HELPERS
    // =====================================================

    function removeTemporaryReportOption() {
        if (!reportSelect) return;

        reportSelect
            .querySelectorAll('option[data-edit-option="true"]')
            .forEach(option => option.remove());
    }

    function addExistingReportOption(item) {
        if (!reportSelect) return;

        removeTemporaryReportOption();

        const id = String(reportId(item));

        let option = Array.from(reportSelect.options)
            .find(option => option.value === id);

        if (!option) {
            option = document.createElement('option');
            option.value = id;
            option.dataset.editOption = 'true';
            option.textContent = `${id} - ${problem(item)}`;

            reportSelect.appendChild(option);
        }

        option.dataset.problem = problem(item);
        option.dataset.zone = zone(item);
        option.dataset.reportDate = reportDateValue(item);

        reportSelect.value = id;
    }

    function fillReportInformation() {
        if (!reportSelect) return;

        const option = reportSelect.options[reportSelect.selectedIndex];

        if (!option || !option.value) {
            if (problemInput) problemInput.value = '';
            if (zoneInput) zoneInput.value = '';
            if (reportDateInput) reportDateInput.value = '';

            return;
        }

        if (problemInput) {
            problemInput.value = option.dataset.problem || '';
        }

        if (zoneInput) {
            zoneInput.value = option.dataset.zone || '';
        }

        if (reportDateInput) {
            reportDateInput.value = option.dataset.reportDate || '';
        }
    }

    reportSelect?.addEventListener('change', fillReportInformation);

    // =====================================================
    // 8. NEW RECORD FORM
    // =====================================================

    function resetToCreateMode() {
        if (!form) return;

        form.reset();

        form.action = storeUrl;

        if (methodInput) {
            methodInput.value = 'POST';
        }

        if (saveText) {
            saveText.textContent = 'Save Update';
        }

        if (saveButton) {
            saveButton.disabled = false;
        }

        removeTemporaryReportOption();

        if (actionDateInput) {
            actionDateInput.value = localDate();
        }

        if (afterPhotoPreview) {
            afterPhotoPreview.removeAttribute('src');
            afterPhotoPreview.style.display = 'none';
        }

        if (afterPhotoInput) {
            afterPhotoInput.value = '';
        }

        fillReportInformation();
    }

    recordButton?.addEventListener('click', function () {
        resetToCreateMode();
        showForm();
    });

    // =====================================================
    // 9. EDIT EXISTING RECORD
    // =====================================================

    function openEditForm(item) {
        if (!form || !item) return;

        const dbId = resolutionId(item);

        if (!dbId) {
            alert(
                'Cannot edit this record because its database resolution ID is missing. Check the resolutionId field in AdminController.'
            );

            return;
        }

        if (
            !updateUrlTemplate ||
            !updateUrlTemplate.includes('__ID__')
        ) {
            alert(
                'The update URL is not configured correctly in the Blade form.'
            );

            return;
        }

        form.reset();

        // UPDATE URL USING THE RESOLUTION DATABASE ID
        form.action = updateUrlTemplate.replace(
            '__ID__',
            encodeURIComponent(dbId)
        );

        if (methodInput) {
            methodInput.value = 'PUT';
        }

        if (saveText) {
            saveText.textContent = 'Save Changes';
        }

        if (saveButton) {
            saveButton.disabled = false;
        }

        // ADD THE CURRENT REPORT TEMPORARILY
        addExistingReportOption(item);
        fillReportInformation();

        // ACTION TAKEN
        if (actionSelect) {
            actionSelect.value =
                actionTaken(item) === '—'
                    ? ''
                    : actionTaken(item);
        }

        // ACTION DATE
        if (actionDateInput) {
            actionDateInput.value = String(
                actionDateValue(item) || ''
            ).substring(0, 10);
        }

        // FINAL STATUS
        if (statusSelect) {
            statusSelect.value =
                finalStatus(item) === '—'
                    ? ''
                    : finalStatus(item);
        }

        // ACTION DETAILS
        if (actionDetailsInput) {
            actionDetailsInput.value = actionDetails(item);
        }

        // RESOLUTION DETAILS
        if (resolutionDetailsInput) {
            resolutionDetailsInput.value = resolutionDetails(item);
        }

        // KEEP THE EXISTING PHOTO UNLESS A NEW ONE IS SELECTED
        if (afterPhotoInput) {
            afterPhotoInput.value = '';
        }

        if (afterPhotoPreview) {
            const currentPhoto = afterPhoto(item);

            if (currentPhoto) {
                afterPhotoPreview.src = currentPhoto;
                afterPhotoPreview.style.display = 'block';
            } else {
                afterPhotoPreview.removeAttribute('src');
                afterPhotoPreview.style.display = 'none';
            }
        }

        showForm();
    }

    // =====================================================
    // 10. CLOSE FORM
    // =====================================================

    backButton?.addEventListener('click', hideForm);

    formSection?.addEventListener('click', function (event) {
        if (event.target === formSection) {
            hideForm();
        }
    });

    detailsSection?.addEventListener('click', function (event) {
        if (event.target === detailsSection) {
            hideDetails();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            hideForm();
            hideDetails();
        }
    });

    // =====================================================
    // 11. AFTER PHOTO PREVIEW
    // =====================================================

    afterPhotoInput?.addEventListener('change', function () {
        const file = this.files?.[0];

        if (!file) {
            if (afterPhotoPreview) {
                afterPhotoPreview.removeAttribute('src');
                afterPhotoPreview.style.display = 'none';
            }

            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Please select a JPG, PNG, or WEBP image.');

            this.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('The image must not exceed 5MB.');

            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            if (afterPhotoPreview) {
                afterPhotoPreview.src = event.target.result;
                afterPhotoPreview.style.display = 'block';
            }
        };

        reader.onerror = function () {
            alert('Unable to preview the selected image.');
        };

        reader.readAsDataURL(file);
    });

    // =====================================================
    // 12. CLEAR FORM
    // =====================================================

    clearButton?.addEventListener('click', function () {
        resetToCreateMode();
    });

    // =====================================================
    // 13. FORM SUBMISSION
    // =====================================================

    form?.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            return;
        }

        if (saveButton) {
            saveButton.disabled = true;
        }

        if (saveText) {
            saveText.textContent =
                methodInput?.value === 'PUT'
                    ? 'Updating...'
                    : 'Saving...';
        }
    });

    // =====================================================
    // 14. SEARCH AND FILTER
    // =====================================================

    function filterTable() {
        const search = searchInput?.value.toLowerCase().trim() || '';
        const selectedStatus = statusFilter?.value || 'all';
        const selectedDate = dateFilter?.value || 'all';

        const filtered = actionData.filter(function (item) {
            const searchable = [
                reportId(item),
                problem(item),
                zone(item),
                actionTaken(item),
                finalStatus(item),
                actionDetails(item),
                resolutionDetails(item)
            ].join(' ').toLowerCase();

            const matchesSearch = searchable.includes(search);

            const matchesStatus =
                selectedStatus === 'all' ||
                String(finalStatus(item)).toLowerCase() ===
                    selectedStatus.toLowerCase();

            const itemDate = String(
                actionDateValue(item) || actionDate(item)
            ).substring(0, 10);

            const matchesDate =
                selectedDate === 'all' ||
                itemDate === selectedDate;

            return matchesSearch && matchesStatus && matchesDate;
        });

        renderTable(filtered);
    }

    searchInput?.addEventListener('input', filterTable);
    statusFilter?.addEventListener('change', filterTable);
    dateFilter?.addEventListener('change', filterTable);

    // =====================================================
    // 15. INITIALIZE
    // =====================================================

    renderTable(actionData);

    if (actionDateInput && !actionDateInput.value) {
        actionDateInput.value = localDate();
    }

    console.log('Action Resolution JavaScript loaded successfully.');

});

