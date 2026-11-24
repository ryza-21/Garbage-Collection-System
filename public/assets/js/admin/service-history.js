
'use strict';

// Get service history records from Laravel database
const historyElement = document.getElementById('serviceHistoryData');

let serviceHistoryData = [];

try {
    serviceHistoryData = historyElement
        ? JSON.parse(historyElement.textContent)
        : [];
} catch (error) {
    console.error('Error reading service history data:', error);
}

console.log('Service History Data:', serviceHistoryData);
console.log('Total Records:', serviceHistoryData.length);

// Get HTML elements
const historyTableBody = document.getElementById('historyTableBody');
const entriesText = document.getElementById('entriesText');

const searchInput = document.getElementById('searchInput');
const globalSearch = document.getElementById('globalSearch');

const dateRangeFilter = document.getElementById('dateRangeFilter');
const recordTypeFilter = document.getElementById('recordTypeFilter');
const areaFilter = document.getElementById('areaFilter');

const previousPage = document.getElementById('previousPage');
const nextPage = document.getElementById('nextPage');
const currentPage = document.getElementById('currentPage');

const detailsModal = document.getElementById('detailsModal');
const modalContent = document.getElementById('modalContent');

const closeModalBtn = document.getElementById('closeModalBtn');
const closeModalIcon = document.getElementById('closeModalIcon');

let filteredRecords = [...serviceHistoryData];

let currentPageNumber = 1;
const recordsPerPage = 10;

// Prevent HTML injection
function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[character]);
}

// Get badge class based on record type
function getBadgeClass(type) {
    const classes = {
        'Collection Activity': 'badge-activity',
        'Worker Assignment': 'badge-worker',
        'Alert Sent': 'badge-alert',
        'Problem Report': 'badge-problem',
        'Action Taken': 'badge-action'
    };

    return classes[type] || 'badge-action';
}

// Display records in the table
function displayRecords() {

    if (!historyTableBody) return;

    historyTableBody.innerHTML = '';

    const totalRecords = filteredRecords.length;

    const totalPages = Math.ceil(totalRecords / recordsPerPage);

    if (totalRecords === 0) {

        historyTableBody.innerHTML = `
            <tr>
                <td colspan="5" style="text-align:center; padding:30px;">
                    No service history records found.
                </td>
            </tr>
        `;

        if (entriesText) {
            entriesText.textContent = 'Showing 0 records';
        }

        updatePagination(0);

        return;
    }

    const startIndex = (currentPageNumber - 1) * recordsPerPage;

    const endIndex = Math.min(
        startIndex + recordsPerPage,
        totalRecords
    );

    const pageRecords = filteredRecords.slice(startIndex, endIndex);

    pageRecords.forEach(record => {

        const row = document.createElement('tr');

        row.classList.add('table-row-hover');

        row.innerHTML = `
            <td>${escapeHTML(record.timestamp)}</td>

            <td>
                <span class="${getBadgeClass(record.type)}">
                    ${escapeHTML(record.type)}
                </span>
            </td>

            <td>${escapeHTML(record.summary)}</td>

            <td>${escapeHTML(record.relatedId)}</td>

            <td>
                <button
                    type="button"
                    class="btn-view-details"
                    data-record-index="${startIndex + pageRecords.indexOf(record)}">
                    View Details
                </button>
            </td>
        `;

        historyTableBody.appendChild(row);
    });

    if (entriesText) {
        entriesText.textContent =
            `Showing ${startIndex + 1}-${endIndex} of ${totalRecords} records`;
    }

    updatePagination(totalPages);
}

// Update pagination buttons
function updatePagination(totalPages) {

    if (currentPage) {
        currentPage.textContent = currentPageNumber;
    }

    if (previousPage) {
        previousPage.disabled = currentPageNumber <= 1;
    }

    if (nextPage) {
        nextPage.disabled = currentPageNumber >= totalPages;
    }
}

// Filter records
function filterRecords() {

    const searchValue = (searchInput?.value || '').toLowerCase().trim();

    const globalSearchValue = (globalSearch?.value || '').toLowerCase().trim();

    const search = searchValue || globalSearchValue;

    const selectedType = recordTypeFilter?.value || 'all';

    const selectedArea = areaFilter?.value || 'all';

    const selectedDate = dateRangeFilter?.value || 'all';

    const today = new Date();

    const startOfWeek = new Date(today);

    startOfWeek.setHours(0, 0, 0, 0);

    const day = startOfWeek.getDay();

    startOfWeek.setDate(
        startOfWeek.getDate() - (day === 0 ? 6 : day - 1)
    );

    const startOfMonth = new Date(
        today.getFullYear(),
        today.getMonth(),
        1
    );

    filteredRecords = serviceHistoryData.filter(record => {

        const searchableText = [
            record.timestamp,
            record.type,
            record.summary,
            record.relatedId,
            record.area
        ].join(' ').toLowerCase();

        const matchesSearch =
            !search || searchableText.includes(search);

        const matchesType =
            selectedType === 'all' ||
            record.type === selectedType;

        const matchesArea =
            selectedArea === 'all' ||
            record.area === selectedArea;

        let matchesDate = true;

        if (selectedDate !== 'all' && record.date) {

            const recordDate = new Date(record.date + 'T00:00:00');

            if (!isNaN(recordDate.getTime())) {

                if (selectedDate === 'month') {
                    matchesDate = recordDate >= startOfMonth;
                }

                if (selectedDate === 'week') {
                    matchesDate = recordDate >= startOfWeek;
                }
            }
        }

        return (
            matchesSearch &&
            matchesType &&
            matchesArea &&
            matchesDate
        );
    });

    currentPageNumber = 1;

    displayRecords();
}

// Show record details
function showDetails(index) {

    const record = filteredRecords[index];

    if (!record || !detailsModal || !modalContent) return;

    modalContent.innerHTML = `
        <div class="detail-item">
            <strong>Timestamp:</strong>
            <p>${escapeHTML(record.timestamp)}</p>
        </div>

        <div class="detail-item">
            <strong>Record Type:</strong>
            <p>${escapeHTML(record.type)}</p>
        </div>

        <div class="detail-item">
            <strong>Summary:</strong>
            <p>${escapeHTML(record.summary)}</p>
        </div>

        <div class="detail-item">
            <strong>Related ID:</strong>
            <p>${escapeHTML(record.relatedId)}</p>
        </div>

        <div class="detail-item">
            <strong>Area/Route:</strong>
            <p>${escapeHTML(record.area || 'Not specified')}</p>
        </div>
    `;

    detailsModal.classList.add('active');
}

// Close details modal
function closeDetailsModal() {

    if (detailsModal) {
        detailsModal.classList.remove('active');
    }
}

// Event listeners
searchInput?.addEventListener('input', filterRecords);

globalSearch?.addEventListener('input', filterRecords);

dateRangeFilter?.addEventListener('change', filterRecords);

recordTypeFilter?.addEventListener('change', filterRecords);

areaFilter?.addEventListener('change', filterRecords);

previousPage?.addEventListener('click', () => {

    if (currentPageNumber > 1) {
        currentPageNumber--;
        displayRecords();
    }

});

nextPage?.addEventListener('click', () => {

    const totalPages = Math.ceil(
        filteredRecords.length / recordsPerPage
    );

    if (currentPageNumber < totalPages) {
        currentPageNumber++;
        displayRecords();
    }

});

// Handle View Details buttons
historyTableBody?.addEventListener('click', event => {

    const button = event.target.closest('.btn-view-details');

    if (!button) return;

    const index = Number(button.dataset.recordIndex);

    showDetails(index);
});

closeModalBtn?.addEventListener('click', closeDetailsModal);

closeModalIcon?.addEventListener('click', closeDetailsModal);

detailsModal?.addEventListener('click', event => {

    if (event.target === detailsModal) {
        closeDetailsModal();
    }

});

// Initial display
displayRecords();
