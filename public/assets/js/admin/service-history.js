
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // =====================================================
    // 1. READ LARAVEL DATA
    // =====================================================

    function readJson(id) {
        const element = document.getElementById(id);

        if (!element) {
            console.error(`Missing JSON element: ${id}`);
            return [];
        }

        try {
            const data = JSON.parse(element.textContent.trim());
            return Array.isArray(data) ? data : [];
        } catch (error) {
            console.error(`Invalid JSON in ${id}:`, error);
            return [];
        }
    }

    const historyRecords = readJson('serviceHistoryData');
    const analyticsRecords = readJson('serviceAnalyticsData');

    // =====================================================
    // 2. ELEMENT REFERENCES
    // =====================================================

    const elements = {
        searchInput: document.getElementById('searchInput'),
        globalSearch: document.getElementById('globalSearch'),

        dateRangeFilter: document.getElementById('dateRangeFilter'),
        recordTypeFilter: document.getElementById('recordTypeFilter'),
        areaFilter: document.getElementById('areaFilter'),

        customDateRow: document.getElementById('customDateRow'),
        customStartDate: document.getElementById('customStartDate'),
        customEndDate: document.getElementById('customEndDate'),

        historyTableBody: document.getElementById('historyTableBody'),
        entriesText: document.getElementById('entriesText'),

        previousPage: document.getElementById('previousPage'),
        currentPage: document.getElementById('currentPage'),
        nextPage: document.getElementById('nextPage'),

        selectedPeriodLabel: document.getElementById('selectedPeriodLabel'),

        detailsModal: document.getElementById('detailsModal'),
        modalTitle: document.getElementById('modalTitle'),
        modalContent: document.getElementById('modalContent'),
        closeModalIcon: document.getElementById('closeModalIcon'),
        closeModalBtn: document.getElementById('closeModalBtn'),

        sidebar: document.getElementById('sidebar'),
        sidebarOverlay: document.getElementById('sidebarOverlay'),
        menuToggleBtn: document.getElementById('menuToggleBtn')
    };

    const statIds = {
        totalActivities: 'totalActivities',
        completedActivities: 'completedActivities',
        delayedActivities: 'delayedActivities',
        pendingActivities: 'pendingActivities',
        totalProblems: 'totalProblems',
        resolvedProblems: 'resolvedProblems'
    };

    const chartInstances = {};
    const PAGE_SIZE = 10;

    let currentPage = 1;
    let filteredHistory = [];

    // =====================================================
    // 3. GENERAL HELPERS
    // =====================================================

    function getElement(id) {
        return document.getElementById(id);
    }

    function setText(id, value) {
        const element = getElement(id);

        if (element) {
            element.textContent = value;
        }
    }

    function normalize(value) {
        return String(value ?? '')
            .trim()
            .toLowerCase()
            .replace(/\s+/g, ' ');
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return entities[char];
        });
    }

    function formatDate(value) {
        if (!value) {
            return '—';
        }

        const date = new Date(String(value).substring(0, 10) + 'T00:00:00');

        if (Number.isNaN(date.getTime())) {
            return value;
        }

        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    function getRecordType(record) {
        return record?.type || record?.record_type || 'Other';
    }

    function getRecordId(record) {
        return String(
            record?.relatedId ??
            record?.related_id ??
            ''
        ).trim();
    }

    function getRecordArea(record) {
        return String(
            record?.area ??
            record?.area_route ??
            record?.zone ??
            ''
        ).trim();
    }

    function getRecordDate(record) {
        return record?.date ||
            record?.activityDate ||
            record?.activity_date ||
            '';
    }

    function getRecordSummary(record) {
        return record?.summary ||
            record?.description ||
            record?.message ||
            'No description available.';
    }

    function getRecordStatus(record) {
        return String(record?.status || '').trim();
    }

    function isSameType(first, second) {
        return normalize(first) === normalize(second);
    }

    // =====================================================
    // 4. MATCH HISTORY WITH OPERATIONAL ANALYTICS
    // =====================================================

    function findAnalyticsRecord(historyRecord) {
        const historyType = getRecordType(historyRecord);
        const historyId = getRecordId(historyRecord);

        if (!historyId) {
            return null;
        }

        return analyticsRecords.find(function (record) {
            return (
                isSameType(getRecordType(record), historyType) &&
                normalize(getRecordId(record)) === normalize(historyId)
            );
        }) || null;
    }

    function getCombinedRecord(historyRecord) {
        const analytics = findAnalyticsRecord(historyRecord);

        return {
            ...historyRecord,
            ...(analytics || {}),

            type: getRecordType(historyRecord),
            relatedId: getRecordId(historyRecord),

            summary: getRecordSummary(historyRecord),

            date: getRecordDate(historyRecord) ||
                getRecordDate(analytics),

            area: getRecordArea(analytics) ||
                getRecordArea(historyRecord),

            status: getRecordStatus(analytics) ||
                getRecordStatus(historyRecord),

            outcome: analytics?.outcome ||
                historyRecord?.outcome ||
                '',

            category: analytics?.category ||
                historyRecord?.category ||
                '',

            worker: analytics?.worker ||
                historyRecord?.worker ||
                '',

            remarks: analytics?.remarks ||
                historyRecord?.remarks ||
                ''
        };
    }

    // =====================================================
    // 5. DATE RANGE FILTERS
    // =====================================================

    function getDateRange() {
        const filter = elements.dateRangeFilter?.value || 'all';
        const today = new Date();

        const start = new Date(
            today.getFullYear(),
            today.getMonth(),
            today.getDate()
        );

        const end = new Date(
            today.getFullYear(),
            today.getMonth(),
            today.getDate()
        );

        if (filter === 'today') {
            return {
                start,
                end,
                label: 'Today'
            };
        }

        if (filter === 'week') {
            const day = start.getDay();
            const difference = day === 0 ? 6 : day - 1;

            start.setDate(start.getDate() - difference);
            end.setTime(start.getTime());
            end.setDate(end.getDate() + 6);

            return {
                start,
                end,
                label: 'This Week'
            };
        }

        if (filter === 'month') {
            return {
                start: new Date(today.getFullYear(), today.getMonth(), 1),
                end: new Date(today.getFullYear(), today.getMonth() + 1, 0),
                label: 'This Month'
            };
        }

        if (filter === 'year') {
            return {
                start: new Date(today.getFullYear(), 0, 1),
                end: new Date(today.getFullYear(), 11, 31),
                label: 'This Year'
            };
        }

        if (filter === 'custom') {
            const startValue = elements.customStartDate?.value;
            const endValue = elements.customEndDate?.value;

            return {
                start: startValue
                    ? new Date(startValue + 'T00:00:00')
                    : null,

                end: endValue
                    ? new Date(endValue + 'T23:59:59')
                    : null,

                label: startValue && endValue
                    ? `${formatDate(startValue)} - ${formatDate(endValue)}`
                    : 'Custom Date Range'
            };
        }

        return {
            start: null,
            end: null,
            label: 'All available records'
        };
    }

    function isWithinDateRange(dateValue, range) {
        if (!range.start && !range.end) {
            return true;
        }

        if (!dateValue) {
            return false;
        }

        const date = new Date(
            String(dateValue).substring(0, 10) + 'T12:00:00'
        );

        if (Number.isNaN(date.getTime())) {
            return false;
        }

        if (range.start && date < range.start) {
            return false;
        }

        if (range.end && date > range.end) {
            return false;
        }

        return true;
    }

    // =====================================================
    // 6. RECORD CLASSIFICATION
    // =====================================================

    function isCollectionActivity(record) {
        return isSameType(getRecordType(record), 'Collection Activity');
    }

    function isProblemReport(record) {
        return isSameType(getRecordType(record), 'Problem Report');
    }

    function isCompleted(record) {
        const status = normalize(record.status);
        const outcome = normalize(record.outcome);

        return (
            status === 'completed' ||
            outcome === 'successfully collected' ||
            outcome === 'fully collected'
        );
    }

    function isDelayed(record) {
        return normalize(record.status) === 'delayed';
    }

    function isPending(record) {
        const status = normalize(record.status);

        return (
            status === 'pending' ||
            status === 'in progress' ||
            status === 'not started'
        );
    }

    function isResolved(record) {
        const status = normalize(record.status);

        return status === 'resolved' || status === 'closed';
    }

    function getBadgeClass(type) {
        const classes = {
            'collection activity': 'badge-activity',
            'worker assignment': 'badge-worker',
            'alert sent': 'badge-alert',
            'problem report': 'badge-problem',
            'action taken': 'badge-action'
        };

        return classes[normalize(type)] || 'badge-action';
    }

    // =====================================================
    // 7. SEARCH AND FILTERING
    // =====================================================

    function matchesSearch(record, searchTerm, globalTerm) {
        const searchableText = [
            record.timestamp,
            getRecordType(record),
            getRecordSummary(record),
            getRecordId(record),
            getRecordArea(record),
            record.status,
            record.outcome,
            record.category,
            record.worker,
            record.remarks
        ].map(normalize).join(' ');

        if (searchTerm && !searchableText.includes(searchTerm)) {
            return false;
        }

        if (globalTerm && !searchableText.includes(globalTerm)) {
            return false;
        }

        return true;
    }

    function matchesFilters(record) {
        const typeFilter = elements.recordTypeFilter?.value || 'all';
        const areaFilter = elements.areaFilter?.value || 'all';
        const dateRange = getDateRange();

        const type = getRecordType(record);
        const area = getRecordArea(record);
        const date = getRecordDate(record);

        if (
            typeFilter !== 'all' &&
            !isSameType(type, typeFilter)
        ) {
            return false;
        }

        if (
            areaFilter !== 'all' &&
            normalize(area) !== normalize(areaFilter)
        ) {
            return false;
        }

        if (!isWithinDateRange(date, dateRange)) {
            return false;
        }

        return true;
    }

    function getFilteredHistory() {
        const searchTerm = normalize(elements.searchInput?.value);
        const globalTerm = normalize(elements.globalSearch?.value);

        return historyRecords
            .map(getCombinedRecord)
            .filter(function (record) {
                return (
                    matchesFilters(record) &&
                    matchesSearch(record, searchTerm, globalTerm)
                );
            });
    }

    function getFilteredAnalytics() {
        const searchTerm = normalize(elements.searchInput?.value);
        const globalTerm = normalize(elements.globalSearch?.value);

        return analyticsRecords.filter(function (record) {
            return (
                matchesFilters(record) &&
                matchesSearch(record, searchTerm, globalTerm)
            );
        });
    }

    // =====================================================
    // 8. SUMMARY CARDS
    // =====================================================

    function updateSummaryCards(records) {
        const activities = records.filter(isCollectionActivity);
        const problems = records.filter(isProblemReport);

        const completed = activities.filter(isCompleted).length;
        const delayed = activities.filter(isDelayed).length;
        const pending = activities.filter(isPending).length;
        const resolved = problems.filter(isResolved).length;

        setText(statIds.totalActivities, activities.length);
        setText(statIds.completedActivities, completed);
        setText(statIds.delayedActivities, delayed);
        setText(statIds.pendingActivities, pending);

        setText(statIds.totalProblems, problems.length);
        setText(statIds.resolvedProblems, resolved);
    }

    // =====================================================
    // 9. CHART HELPERS
    // =====================================================

    function destroyChart(name) {
        if (chartInstances[name]) {
            chartInstances[name].destroy();
            delete chartInstances[name];
        }
    }

    function showChartEmpty(name, isEmpty) {
        const canvas = getElement(name);
        const container = getElement(name + 'Container');
        const empty = getElement(name + 'Empty');

        if (canvas) {
            canvas.style.display = isEmpty ? 'none' : 'block';
        }

        if (container) {
            container.style.display = isEmpty ? 'none' : 'block';
        }

        if (empty) {
            empty.style.display = isEmpty ? 'flex' : 'none';
        }
    }

    function createChart(name, config, hasData) {
        destroyChart(name);

        const canvas = getElement(name);

        if (!canvas || typeof Chart === 'undefined' || !hasData) {
            showChartEmpty(name, true);
            return;
        }

        showChartEmpty(name, false);

        chartInstances[name] = new Chart(canvas, config);
    }

    function chartOptions() {
        return {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom',

                    labels: {
                        usePointStyle: true,
                        padding: 18,

                        font: {
                            family: 'Inter',
                            size: 11
                        }
                    }
                },

                tooltip: {
                    enabled: true
                }
            }
        };
    }

    // =====================================================
    // 10. DOUGHNUT CHART
    // COLLECTION PERFORMANCE BY STATUS
    // =====================================================

    function updatePerformanceChart(records) {
        const activities = records.filter(isCollectionActivity);

        const completed = activities.filter(isCompleted).length;
        const delayed = activities.filter(isDelayed).length;
        const pending = activities.filter(isPending).length;

        const other = Math.max(
            activities.length - completed - delayed - pending,
            0
        );

        const values = [
            completed,
            delayed,
            pending,
            other
        ];

        createChart('performanceChart', {
            type: 'doughnut',

            data: {
                labels: [
                    'Completed',
                    'Delayed',
                    'Pending / In Progress',
                    'Other'
                ],

                datasets: [{
                    data: values,

                    backgroundColor: [
                        '#23945A',
                        '#D97706',
                        '#3675C8',
                        '#94A3B8'
                    ],

                    borderWidth: 2,
                    borderColor: '#FFFFFF',
                    hoverOffset: 6
                }]
            },

            options: {
                ...chartOptions(),
                cutout: '65%'
            }

        }, activities.length > 0);
    }

    // =====================================================
    // 11. LINE CHART
    // SERVICE ACTIVITY TRENDS
    // =====================================================

    function updateTrendChart(records) {
        const activities = records.filter(isCollectionActivity);
        const grouped = {};

        activities.forEach(function (record) {
            const date = getRecordDate(record);

            if (!date) {
                return;
            }

            const key = String(date).substring(0, 7);

            grouped[key] = (grouped[key] || 0) + 1;
        });

        const labels = Object.keys(grouped).sort();

        const displayLabels = labels.map(function (key) {
            const parts = key.split('-');

            const date = new Date(
                Number(parts[0]),
                Number(parts[1]) - 1,
                1
            );

            return date.toLocaleDateString('en-US', {
                month: 'short',
                year: 'numeric'
            });
        });

        createChart('trendChart', {
            type: 'line',

            data: {
                labels: displayLabels,

                datasets: [{
                    label: 'Collection Activities',

                    data: labels.map(function (key) {
                        return grouped[key];
                    }),

                    borderColor: '#217B80',
                    backgroundColor: 'rgba(33, 123, 128, 0.12)',

                    fill: true,
                    tension: 0.35,

                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#217B80',
                    borderWidth: 2
                }]
            },

            options: {
                ...chartOptions(),

                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },

                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        }
                    }
                }
            }

        }, labels.length > 0);
    }

    // =====================================================
    // 12. SERVICE HISTORY TABLE
    // =====================================================

    function renderTable() {
        const body = elements.historyTableBody;

        if (!body) {
            return;
        }

        const totalRecords = filteredHistory.length;

        const totalPages = Math.max(
            1,
            Math.ceil(totalRecords / PAGE_SIZE)
        );

        currentPage = Math.min(currentPage, totalPages);

        const startIndex = (currentPage - 1) * PAGE_SIZE;

        const pageRecords = filteredHistory.slice(
            startIndex,
            startIndex + PAGE_SIZE
        );

        if (!pageRecords.length) {
            body.innerHTML = `
                <tr>
                    <td colspan="5" style="text-align:center;padding:28px;">
                        <i class="fa-regular fa-folder-open"
                           style="font-size:24px;color:#CBD5E1;display:block;margin-bottom:8px;">
                        </i>

                        No service history records found.
                    </td>
                </tr>
            `;
        } else {
            body.innerHTML = pageRecords.map(function (record, index) {
                const type = getRecordType(record);
                const badgeClass = getBadgeClass(type);

                const absoluteIndex = startIndex + index;

                return `
                    <tr class="table-row-hover">

                        <td>
                            ${escapeHtml(record.timestamp || '—')}
                        </td>

                        <td>
                            <span class="record-badge ${badgeClass}">
                                ${escapeHtml(type)}
                            </span>
                        </td>

                        <td>
                            ${escapeHtml(getRecordSummary(record))}
                        </td>

                        <td>
                            ${escapeHtml(getRecordId(record) || '—')}
                        </td>

                        <td>
                            <button
                                type="button"
                                class="btn-view-details"
                                data-record-index="${absoluteIndex}">

                                <i class="fa-regular fa-eye"></i>
                                View Details
                            </button>
                        </td>

                    </tr>
                `;
            }).join('');
        }

        const firstEntry = totalRecords ? startIndex + 1 : 0;

        const lastEntry = Math.min(
            startIndex + PAGE_SIZE,
            totalRecords
        );

        setText(
            'entriesText',
            `Showing ${firstEntry}–${lastEntry} of ${totalRecords} records`
        );

        setText('currentPage', currentPage);

        if (elements.previousPage) {
            elements.previousPage.disabled = currentPage <= 1;
        }

        if (elements.nextPage) {
            elements.nextPage.disabled = currentPage >= totalPages;
        }
    }

    // =====================================================
    // 13. RECORD DETAILS MODAL
    // =====================================================

    function addDetail(label, value) {
        return `
            <div class="detail-item">
                <strong>${escapeHtml(label)}</strong>
                <p>${escapeHtml(value || '—')}</p>
            </div>
        `;
    }

    function openDetails(index) {
        const record = filteredHistory[index];

        if (!record || !elements.detailsModal) {
            return;
        }

        const type = getRecordType(record);

        if (elements.modalTitle) {
            elements.modalTitle.textContent = type + ' Details';
        }

        const details = [
            addDetail('Record Type', type),

            addDetail(
                'Related ID',
                getRecordId(record)
            ),

            addDetail(
                'Date and Time',
                record.timestamp
            ),

            addDetail(
                'Activity Date',
                formatDate(getRecordDate(record))
            ),

            addDetail(
                'Area / Route',
                getRecordArea(record)
            ),

            addDetail(
                'Status',
                getRecordStatus(record)
            ),

            addDetail(
                'Outcome',
                record.outcome
            ),

            addDetail(
                'Category',
                record.category
            ),

            addDetail(
                'Assigned Workers',
                record.worker
            ),

            addDetail(
                'Summary / Description',
                getRecordSummary(record)
            ),

            addDetail(
                'Remarks / Additional Details',
                record.remarks
            )
        ];

        if (elements.modalContent) {
            elements.modalContent.innerHTML = details.join('');
        }

        elements.detailsModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeDetails() {
        if (!elements.detailsModal) {
            return;
        }

        elements.detailsModal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // =====================================================
    // 14. PERIOD LABEL
    // =====================================================

    function updatePeriodLabel() {
        const range = getDateRange();

        if (elements.selectedPeriodLabel) {
            elements.selectedPeriodLabel.textContent = range.label;
        }
    }

    // =====================================================
    // 15. UPDATE DASHBOARD
    // =====================================================

    function updatePage() {
        const filteredAnalytics = getFilteredAnalytics();

        filteredHistory = getFilteredHistory();

        currentPage = 1;

        // Summary cards
        updateSummaryCards(filteredAnalytics);

        // Only two operational charts
        updatePerformanceChart(filteredAnalytics);
        updateTrendChart(filteredAnalytics);

        // Table and date label
        updatePeriodLabel();
        renderTable();
    }

    // =====================================================
    // 16. FILTER EVENT LISTENERS
    // =====================================================

    function addFilterListeners() {
        const filterElements = [
            elements.searchInput,
            elements.globalSearch,
            elements.dateRangeFilter,
            elements.recordTypeFilter,
            elements.areaFilter,
            elements.customStartDate,
            elements.customEndDate
        ];

        filterElements.forEach(function (element) {
            if (!element) {
                return;
            }

            element.addEventListener('input', updatePage);
            element.addEventListener('change', updatePage);
        });

        if (elements.dateRangeFilter) {
            elements.dateRangeFilter.addEventListener('change', function () {
                const isCustom = this.value === 'custom';

                elements.customDateRow?.classList.toggle(
                    'active',
                    isCustom
                );

                updatePage();
            });
        }
    }

    // =====================================================
    // 17. PAGINATION
    // =====================================================

    function initializePagination() {
        if (elements.previousPage) {
            elements.previousPage.addEventListener('click', function () {
                if (currentPage > 1) {
                    currentPage--;
                    renderTable();
                }
            });
        }

        if (elements.nextPage) {
            elements.nextPage.addEventListener('click', function () {
                const totalPages = Math.max(
                    1,
                    Math.ceil(filteredHistory.length / PAGE_SIZE)
                );

                if (currentPage < totalPages) {
                    currentPage++;
                    renderTable();
                }
            });
        }
    }

    // =====================================================
    // 18. MODAL EVENT LISTENERS
    // =====================================================

    function initializeModal() {
        if (elements.historyTableBody) {
            elements.historyTableBody.addEventListener('click', function (event) {
                const button = event.target.closest('[data-record-index]');

                if (!button) {
                    return;
                }

                const index = Number(button.dataset.recordIndex);

                if (Number.isInteger(index)) {
                    openDetails(index);
                }
            });
        }

        elements.closeModalBtn?.addEventListener('click', closeDetails);
        elements.closeModalIcon?.addEventListener('click', closeDetails);

        if (elements.detailsModal) {
            elements.detailsModal.addEventListener('click', function (event) {
                if (event.target === elements.detailsModal) {
                    closeDetails();
                }
            });
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDetails();
                closeSidebar();
            }
        });
    }

    // =====================================================
    // 19. MOBILE SIDEBAR
    // =====================================================

    function openSidebar() {
        elements.sidebar?.classList.add('open');
        elements.sidebarOverlay?.classList.add('active');
    }

    function closeSidebar() {
        elements.sidebar?.classList.remove('open');
        elements.sidebarOverlay?.classList.remove('active');
    }

    function initializeSidebar() {
        elements.menuToggleBtn?.addEventListener('click', openSidebar);
        elements.sidebarOverlay?.addEventListener('click', closeSidebar);
    }

    // =====================================================
    // 20. INITIALIZE SERVICE HISTORY
    // =====================================================

    addFilterListeners();
    initializePagination();
    initializeModal();
    initializeSidebar();

    updatePage();

    console.info('Service History dashboard initialized successfully.');
});
