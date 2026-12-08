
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
            return JSON.parse(element.textContent.trim()) || [];
        } catch (error) {
            console.error(`Invalid JSON in ${id}:`, error);
            return [];
        }
    }

    const historyRecords = readJson('serviceHistoryData');
    const analyticsRecords = readJson('serviceAnalyticsData');

    // =====================================================
    // 2. DOM ELEMENTS
    // =====================================================

    const searchInput = document.getElementById('searchInput');
    const globalSearch = document.getElementById('globalSearch');

    const dateRangeFilter = document.getElementById('dateRangeFilter');
    const recordTypeFilter = document.getElementById('recordTypeFilter');
    const areaFilter = document.getElementById('areaFilter');

    const customDateRow = document.getElementById('customDateRow');
    const customStartDate = document.getElementById('customStartDate');
    const customEndDate = document.getElementById('customEndDate');

    const historyTableBody = document.getElementById('historyTableBody');
    const entriesText = document.getElementById('entriesText');

    const previousPage = document.getElementById('previousPage');
    const nextPage = document.getElementById('nextPage');
    const currentPage = document.getElementById('currentPage');

    const detailsModal = document.getElementById('detailsModal');
    const modalContent = document.getElementById('modalContent');
    const modalTitle = document.getElementById('modalTitle');

    const closeModalBtn = document.getElementById('closeModalBtn');
    const closeModalIcon = document.getElementById('closeModalIcon');

    // =====================================================
    // 3. DASHBOARD STATE
    // =====================================================

    const ITEMS_PER_PAGE = 10;

    let currentPageNumber = 1;
    let filteredRecords = [];
    let chartInstances = {};

    // =====================================================
    // 4. GENERAL HELPERS
    // =====================================================

   function normalize(value) {
    return String(value ?? '')
        .trim()
        .toLowerCase()
        .replace(/[–—−]/g, '-')
        .replace(/\s+/g, ' ');
}

    function safeText(value) {
        return String(value ?? '').trim();
    }

    function escapeHTML(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function parseDate(value) {
        if (!value) {
            return null;
        }

        const date = new Date(value);

        return Number.isNaN(date.getTime()) ? null : date;
    }

    function dateKey(date) {
        if (!date) {
            return '';
        }

        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function formatDate(value) {
        const date = parseDate(value);

        if (!date) {
            return 'Not specified';
        }

        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    function formatNumber(value) {
        return Number(value || 0).toLocaleString();
    }

    function getToday() {
        return dateKey(new Date());
    }

    function getWeekStart() {
        const date = new Date();
        const day = date.getDay();

        // Monday is the first day of the week.
        const difference = day === 0 ? 6 : day - 1;

        date.setDate(date.getDate() - difference);
        date.setHours(0, 0, 0, 0);

        return date;
    }

    function getWeekEnd() {
        const start = getWeekStart();
        const end = new Date(start);

        end.setDate(end.getDate() + 6);
        end.setHours(23, 59, 59, 999);

        return end;
    }

    function isWithinDateRange(value, start, end) {
        const date = parseDate(value);

        if (!date) {
            return false;
        }

        date.setHours(0, 0, 0, 0);

        return date >= start && date <= end;
    }

    function getRecordDate(record) {
        return safeText(record.date || record.activityDate || '');
    }

    function getRecordType(record) {
        return safeText(record.type || record.record_type || '');
    }

    function getRecordArea(record) {
        return safeText(record.area || record.area_route || record.zone || '');
    }

    function getRecordStatus(record) {
        return normalize(record.status || '');
    }

    function getRecordOutcome(record) {
        return normalize(record.outcome || '');
    }

    // =====================================================
    // 5. RECORD CLASSIFICATION
    // =====================================================

    function isCollection(record) {
        return normalize(getRecordType(record)) === 'collection activity';
    }

    function isProblem(record) {
        return normalize(getRecordType(record)) === 'problem report';
    }

    function isCompleted(record) {
        const status = getRecordStatus(record);
        const outcome = getRecordOutcome(record);

        if (
            outcome === 'not collected' ||
            outcome === 'collection issue encountered'
        ) {
            return false;
        }

        return (
            status === 'completed' ||
            outcome === 'successfully collected' ||
            outcome === 'fully collected'
        );
    }

    function isDelayed(record) {
        return getRecordStatus(record) === 'delayed';
    }

    function isInProgress(record) {
        return getRecordStatus(record) === 'in progress';
    }

    function isPending(record) {
        return (
            getRecordStatus(record) === 'pending' ||
            getRecordStatus(record) === '' ||
            getRecordStatus(record) === 'not started'
        );
    }

    function isUnsuccessful(record) {
        const outcome = getRecordOutcome(record);

        return (
            outcome === 'not collected' ||
            outcome === 'collection issue encountered'
        );
    }

    function isResolved(record) {
        return getRecordStatus(record) === 'resolved';
    }

    // =====================================================
    // 6. FILTERING
    // =====================================================

    function getCurrentFilters() {
        return {
            search: normalize(searchInput?.value),
            date: dateRangeFilter?.value || 'all',
            type: recordTypeFilter?.value || 'all',
            area: normalize(areaFilter?.value || 'all'),
            startDate: customStartDate?.value || '',
            endDate: customEndDate?.value || ''
        };
    }

    function matchesDateFilter(record, filters) {
        const dateValue = getRecordDate(record);

        if (filters.date === 'all') {
            return true;
        }

        if (!dateValue) {
            return false;
        }

        const date = parseDate(dateValue);

        if (!date) {
            return false;
        }

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (filters.date === 'today') {
            return dateKey(date) === getToday();
        }

        if (filters.date === 'week') {
            return isWithinDateRange(dateValue, getWeekStart(), getWeekEnd());
        }

        if (filters.date === 'month') {
            return (
                date.getMonth() === today.getMonth() &&
                date.getFullYear() === today.getFullYear()
            );
        }

        if (filters.date === 'year') {
            return date.getFullYear() === today.getFullYear();
        }

        if (filters.date === 'custom') {
            if (!filters.startDate && !filters.endDate) {
                return true;
            }

            const recordDate = dateKey(date);

            if (filters.startDate && recordDate < filters.startDate) {
                return false;
            }

            if (filters.endDate && recordDate > filters.endDate) {
                return false;
            }

            return true;
        }

        return true;
    }

    function matchesSearch(record, search) {
        if (!search) {
            return true;
        }

        const searchable = [
            record.timestamp,
            record.type,
            record.summary,
            record.relatedId,
            record.area,
            record.status,
            record.outcome,
            record.category,
            record.worker,
            record.assignedWorker,
            record.remarks
        ].join(' ').toLowerCase();

        return searchable.includes(search);
    }

    function matchesFilters(record, filters) {
        if (!matchesSearch(record, filters.search)) {
            return false;
        }

        if (
            filters.type !== 'all' &&
            normalize(getRecordType(record)) !== normalize(filters.type)
        ) {
            return false;
        }

        if (
            filters.area !== 'all' &&
            normalize(getRecordArea(record)) !== filters.area
        ) {
            return false;
        }

        return matchesDateFilter(record, filters);
    }

    function getFilteredAnalytics() {
        const filters = getCurrentFilters();

        return analyticsRecords.filter(record =>
            matchesFilters(record, filters)
        );
    }

    // The table is based on service_histories.
    // Area is matched through a related operational record where possible.
    function getFilteredHistory() {
        const filters = getCurrentFilters();

        return historyRecords.filter(record => {
            if (!matchesSearch(record, filters.search)) {
                return false;
            }

            if (
                filters.type !== 'all' &&
                normalize(getRecordType(record)) !== normalize(filters.type)
            ) {
                return false;
            }

            if (!matchesDateFilter(record, filters)) {
                return false;
            }

            if (filters.area !== 'all') {
                const related = analyticsRecords.find(item =>
                    safeText(item.relatedId) === safeText(record.relatedId) &&
                    normalize(getRecordType(item)) === normalize(getRecordType(record))
                );

                if (!related || normalize(getRecordArea(related)) !== filters.area) {
                    return false;
                }
            }

            return true;
        });
    }

    // =====================================================
    // 7. SUMMARY CARDS
    // =====================================================

    function updateSummaryCards(records) {
        const collections = records.filter(isCollection);
        const problems = records.filter(isProblem);

        const completed = collections.filter(isCompleted).length;
        const delayed = collections.filter(isDelayed).length;

        const pending = collections.filter(record =>
            isPending(record) || isInProgress(record)
        ).length;

        const resolved = problems.filter(isResolved).length;

        setText('totalActivities', formatNumber(collections.length));
        setText('completedActivities', formatNumber(completed));
        setText('delayedActivities', formatNumber(delayed));
        setText('pendingActivities', formatNumber(pending));
        setText('totalProblems', formatNumber(problems.length));
        setText('resolvedProblems', formatNumber(resolved));
    }

    function setText(id, value) {
        const element = document.getElementById(id);

        if (element) {
            element.textContent = value;
        }
    }

    // =====================================================
    // 8. CHART HELPERS
    // =====================================================

    function destroyChart(name) {
        if (chartInstances[name]) {
            chartInstances[name].destroy();
            chartInstances[name] = null;
        }
    }

    function chartHasData(values) {
        return values.some(value => Number(value) > 0);
    }

    function toggleChartEmpty(name, hasData) {
        const chartContainer = document.getElementById(`${name}ChartContainer`);
        const emptyContainer = document.getElementById(`${name}ChartEmpty`);

        if (chartContainer) {
            chartContainer.style.display = hasData ? 'block' : 'none';
        }

        if (emptyContainer) {
            emptyContainer.style.display = hasData ? 'none' : 'flex';
        }
    }

    function createChart(name, canvasId, config, hasData) {
        destroyChart(name);
        toggleChartEmpty(name, hasData);

        if (!hasData) {
            return;
        }

        const canvas = document.getElementById(canvasId);

        if (!canvas || typeof Chart === 'undefined') {
            console.error('Chart.js or canvas not found:', canvasId);
            return;
        }

        chartInstances[name] = new Chart(canvas, config);
    }

    const commonLegend = {
        position: 'bottom',
        labels: {
            usePointStyle: true,
            pointStyle: 'circle',
            padding: 17,
            font: {
                family: 'Inter',
                size: 10
            }
        }
    };

    const commonTooltip = {
        backgroundColor: '#183B3B',
        titleFont: {
            family: 'Inter',
            size: 11
        },
        bodyFont: {
            family: 'Inter',
            size: 11
        },
        padding: 10,
        cornerRadius: 7
    };

    // =====================================================
    // 9. COLLECTION PERFORMANCE DOUGHNUT
    // =====================================================

    function updatePerformanceChart(records) {
        const collections = records.filter(isCollection);

        const completed = collections.filter(isCompleted).length;
        const delayed = collections.filter(isDelayed).length;
        const inProgress = collections.filter(isInProgress).length;

        const pending = collections.filter(record =>
            isPending(record) && !isDelayed(record)
        ).length;

        const values = [
            completed,
            inProgress,
            pending,
            delayed
        ];

        createChart('performance', 'performanceChart', {
            type: 'doughnut',

            data: {
                labels: [
                    'Completed',
                    'In Progress',
                    'Pending',
                    'Delayed'
                ],

                datasets: [{
                    data: values,
                    backgroundColor: [
                        '#23945A',
                        '#3675C8',
                        '#AAB5C2',
                        '#D97706'
                    ],
                    borderWidth: 3,
                    borderColor: '#FFFFFF',
                    hoverOffset: 7
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',

                plugins: {
                    legend: commonLegend,
                    tooltip: commonTooltip
                }
            }
        }, chartHasData(values));
    }

    // =====================================================
    // 10. COLLECTION ACTIVITY TREND
    // =====================================================

    function updateTrendChart(records) {
        const collections = records.filter(isCollection);

        const grouped = {};

        const selectedDateRange = dateRangeFilter?.value || 'all';

        const useMonthlyGrouping =
            selectedDateRange === 'year' ||
            selectedDateRange === 'all';

        collections.forEach(record => {
            const date = parseDate(getRecordDate(record));

            if (!date) {
                return;
            }

            const key = useMonthlyGrouping
                ? `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`
                : dateKey(date);

            if (!grouped[key]) {
                grouped[key] = {
                    total: 0,
                    completed: 0,
                    delayed: 0
                };
            }

            grouped[key].total++;

            if (isCompleted(record)) {
                grouped[key].completed++;
            }

            if (isDelayed(record)) {
                grouped[key].delayed++;
            }
        });

        const keys = Object.keys(grouped).sort();

        const labels = keys.map(key => {
            if (useMonthlyGrouping) {
                const [year, month] = key.split('-');

                return new Date(
                    Number(year),
                    Number(month) - 1,
                    1
                ).toLocaleDateString('en-US', {
                    month: 'short',
                    year: 'numeric'
                });
            }

            return formatDate(key);
        });

        const totalValues = keys.map(key => grouped[key].total);
        const completedValues = keys.map(key => grouped[key].completed);
        const delayedValues = keys.map(key => grouped[key].delayed);

        createChart('trend', 'trendChart', {
            type: 'line',

            data: {
                labels,

                datasets: [
                    {
                        label: 'Total Activities',
                        data: totalValues,
                        borderColor: '#217B80',
                        backgroundColor: 'rgba(33,123,128,.10)',
                        fill: true,
                        tension: .35,
                        borderWidth: 2,
                        pointRadius: 3
                    },
                    {
                        label: 'Completed',
                        data: completedValues,
                        borderColor: '#23945A',
                        backgroundColor: 'rgba(35,148,90,.08)',
                        tension: .35,
                        borderWidth: 2,
                        pointRadius: 3
                    },
                    {
                        label: 'Delayed',
                        data: delayedValues,
                        borderColor: '#D97706',
                        backgroundColor: 'rgba(217,119,6,.08)',
                        tension: .35,
                        borderWidth: 2,
                        pointRadius: 3
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {
                    legend: commonLegend,
                    tooltip: commonTooltip
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 9,
                                family: 'Inter'
                            },
                            maxRotation: 45
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            font: {
                                size: 10,
                                family: 'Inter'
                            }
                        }
                    }
                }
            }
        }, totalValues.length > 0 && chartHasData(totalValues));
    }

    // =====================================================
    // 11. PERFORMANCE BY AREA
    // =====================================================

    function updateAreaChart(records) {
        const collections = records.filter(isCollection);

        const grouped = {};

        collections.forEach(record => {
            const area = getRecordArea(record) || 'Unspecified Area';

            if (!grouped[area]) {
                grouped[area] = {
                    total: 0,
                    completed: 0,
                    delayed: 0
                };
            }

            grouped[area].total++;

            if (isCompleted(record)) {
                grouped[area].completed++;
            }

            if (isDelayed(record)) {
                grouped[area].delayed++;
            }
        });

        const areas = Object.keys(grouped).sort();

        const totalValues = areas.map(area => grouped[area].total);
        const completedValues = areas.map(area => grouped[area].completed);
        const delayedValues = areas.map(area => grouped[area].delayed);

        createChart('area', 'areaChart', {
            type: 'bar',

            data: {
                labels: areas,

                datasets: [
                    {
                        label: 'Total Activities',
                        data: totalValues,
                        backgroundColor: '#217B80',
                        borderRadius: 5
                    },
                    {
                        label: 'Completed',
                        data: completedValues,
                        backgroundColor: '#23945A',
                        borderRadius: 5
                    },
                    {
                        label: 'Delayed',
                        data: delayedValues,
                        backgroundColor: '#D97706',
                        borderRadius: 5
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: commonLegend,
                    tooltip: commonTooltip
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 10,
                                family: 'Inter'
                            }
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
        }, areas.length > 0 && chartHasData(totalValues));
    }

    // =====================================================
    // 12. PROBLEM REPORT ANALYTICS
    // =====================================================

    function updateProblemChart(records) {
        const problems = records.filter(isProblem);

        const grouped = {};

        problems.forEach(record => {
            const category = safeText(
                record.category || record.problemType || record.typeOfProblem
            ) || safeText(record.summary) || 'Unspecified';

            grouped[category] = (grouped[category] || 0) + 1;
        });

        const labels = Object.keys(grouped);
        const values = labels.map(label => grouped[label]);

        createChart('problem', 'problemChart', {
            type: 'bar',

            data: {
                labels,

                datasets: [{
                    label: 'Problem Reports',
                    data: values,
                    backgroundColor: [
                        '#D9534F',
                        '#D97706',
                        '#3675C8',
                        '#8055C7',
                        '#23945A'
                    ],
                    borderRadius: 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                indexAxis: 'y',

                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: commonTooltip
                },

                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    },

                    y: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 10,
                                family: 'Inter'
                            }
                        }
                    }
                }
            }
        }, labels.length > 0 && chartHasData(values));
    }

    // =====================================================
    // 13. SERVICE ACTIVITY BREAKDOWN
    // =====================================================

    function updateBreakdownChart(records) {
        const types = [
            'Collection Activity',
            'Worker Assignment',
            'Alert Sent',
            'Problem Report',
            'Action Taken'
        ];

        const values = types.map(type =>
            records.filter(record =>
                normalize(getRecordType(record)) === normalize(type)
            ).length
        );

        createChart('breakdown', 'breakdownChart', {
            type: 'doughnut',

            data: {
                labels: types,

                datasets: [{
                    data: values,
                    backgroundColor: [
                        '#23945A',
                        '#3675C8',
                        '#D97706',
                        '#D9534F',
                        '#8055C7'
                    ],
                    borderWidth: 3,
                    borderColor: '#FFFFFF',
                    hoverOffset: 7
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',

                plugins: {
                    legend: commonLegend,
                    tooltip: commonTooltip
                }
            }
        }, chartHasData(values));
    }

    // =====================================================
    // 14. AUTOMATIC SERVICE INSIGHTS
    // =====================================================

    function updateInsights(records) {
        const container = document.getElementById('insightsList');

        if (!container) {
            return;
        }

        const collections = records.filter(isCollection);
        const problems = records.filter(isProblem);

        if (records.length === 0) {
            container.innerHTML = `
                <div class="insights-empty">
                    No records match the selected filters.
                </div>
            `;
            return;
        }

        const completed = collections.filter(isCompleted).length;
        const delayed = collections.filter(isDelayed).length;

        const pending = collections.filter(record =>
            isPending(record) || isInProgress(record)
        ).length;

        const resolved = problems.filter(isResolved).length;
        const unresolved = problems.length - resolved;

        const insights = [];

        if (collections.length > 0) {
            const completionRate = Math.round(
                (completed / collections.length) * 100
            );

            insights.push({
                icon: 'fa-circle-check',
                className: '',
                text: `${completionRate}% of recorded collection activities are classified as successfully completed (${completed} of ${collections.length}).`
            });

            if (delayed > 0) {
                insights.push({
                    icon: 'fa-clock',
                    className: 'warning',
                    text: `${delayed} collection ${delayed === 1 ? 'activity is' : 'activities are'} currently marked as delayed.`
                });
            } else {
                insights.push({
                    icon: 'fa-thumbs-up',
                    className: '',
                    text: 'No collection activities are currently marked as delayed in the selected records.'
                });
            }

            if (pending > 0) {
                insights.push({
                    icon: 'fa-spinner',
                    className: 'warning',
                    text: `${pending} collection ${pending === 1 ? 'activity is' : 'activities are'} pending or in progress.`
                });
            }
        }

        if (problems.length > 0) {
            insights.push({
                icon: 'fa-clipboard-check',
                className: unresolved > 0 ? 'warning' : '',
                text: `${resolved} of ${problems.length} problem reports are marked as resolved. ${unresolved} ${unresolved === 1 ? 'remains' : 'remain'} unresolved.`
            });

            const categoryCounts = {};

            problems.forEach(record => {
                const category = safeText(
                    record.category || record.problemType || record.typeOfProblem
                ) || safeText(record.summary) || 'Unspecified';

                categoryCounts[category] = (categoryCounts[category] || 0) + 1;
            });

            const highestCategory = Object.entries(categoryCounts)
                .sort((a, b) => b[1] - a[1])[0];

            if (highestCategory) {
                insights.push({
                    icon: 'fa-chart-column',
                    className: '',
                    text: `The most frequently recorded problem category is "${highestCategory[0]}" with ${highestCategory[1]} report(s).`
                });
            }
        }

        if (collections.length === 0 && problems.length === 0) {
            insights.push({
                icon: 'fa-circle-info',
                className: '',
                text: 'The selected records contain service activities, but no collection monitoring or problem report records.'
            });
        }

        container.innerHTML = insights.map(insight => `
            <div class="insight-item ${insight.className}">
                <i class="fa-solid ${insight.icon}"></i>
                <span>${escapeHTML(insight.text)}</span>
            </div>
        `).join('');
    }

    // =====================================================
    // 15. HISTORY TABLE
    // =====================================================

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

    function displayRecords() {
        filteredRecords = getFilteredHistory();

        const totalRecords = filteredRecords.length;
        const totalPages = Math.max(
            1,
            Math.ceil(totalRecords / ITEMS_PER_PAGE)
        );

        if (currentPageNumber > totalPages) {
            currentPageNumber = totalPages;
        }

        const startIndex = (currentPageNumber - 1) * ITEMS_PER_PAGE;

        const pageRecords = filteredRecords.slice(
            startIndex,
            startIndex + ITEMS_PER_PAGE
        );

        if (!historyTableBody) {
            return;
        }

        if (pageRecords.length === 0) {
            historyTableBody.innerHTML = `
                <tr>
                    <td colspan="5" style="text-align:center;padding:35px 15px;">
                        <i class="fa-solid fa-folder-open"
                           style="font-size:25px;color:#CBD5E1;display:block;margin-bottom:10px;"></i>
                        <strong style="color:#64748B;font-size:12px;">
                            No service history records found
                        </strong>
                        <p style="font-size:11px;color:#94A3B8;margin:6px 0 0;">
                            Try changing your search or filters.
                        </p>
                    </td>
                </tr>
            `;
        } else {
            historyTableBody.innerHTML = pageRecords.map((record, index) => {
                const actualIndex = startIndex + index;
                const type = getRecordType(record);

                return `
                    <tr class="table-row-hover">
                        <td>${escapeHTML(safeText(record.timestamp) || 'Not specified')}</td>

                        <td>
                            <span class="record-badge ${getBadgeClass(type)}">
                                ${escapeHTML(type || 'Other')}
                            </span>
                        </td>

                        <td style="max-width:350px;line-height:1.6;">
                            ${escapeHTML(record.summary || 'No description available')}
                        </td>

                        <td>
                            ${escapeHTML(record.relatedId || '—')}
                        </td>

                        <td>
                            <button type="button"
                                    class="btn-view-details"
                                    data-record-index="${actualIndex}">
                                <i class="fa-regular fa-eye"></i>
                                View
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        updatePagination(totalRecords, totalPages, startIndex, pageRecords.length);
    }

    function updatePagination(totalRecords, totalPages, startIndex, visibleCount) {
        if (entriesText) {
            if (totalRecords === 0) {
                entriesText.textContent = 'Showing 0 records';
            } else {
                entriesText.textContent =
                    `Showing ${startIndex + 1}–${startIndex + visibleCount} of ${totalRecords} records`;
            }
        }

        if (currentPage) {
            currentPage.textContent = `${currentPageNumber} / ${totalPages}`;
        }

        if (previousPage) {
            previousPage.disabled = currentPageNumber <= 1;
        }

        if (nextPage) {
            nextPage.disabled = currentPageNumber >= totalPages;
        }
    }

    // =====================================================
    // 16. DETAILS MODAL
    // =====================================================

    function showDetails(index) {
        const record = filteredRecords[index];

        if (!record || !detailsModal || !modalContent) {
            return;
        }

        const relatedRecord = analyticsRecords.find(item =>
            safeText(item.relatedId) === safeText(record.relatedId) &&
            normalize(getRecordType(item)) === normalize(getRecordType(record))
        );

        const details = [
            {
                label: 'Timestamp',
                value: safeText(record.timestamp) || 'Not specified'
            },
            {
                label: 'Record Type',
                value: getRecordType(record) || 'Not specified'
            },
            {
                label: 'Summary / Description',
                value: safeText(record.summary) || 'No description available'
            },
            {
                label: 'Related ID',
                value: safeText(record.relatedId) || 'Not specified'
            },
            {
                label: 'Activity Date',
                value: formatDate(getRecordDate(record))
            },
            {
                label: 'Area / Route',
                value: getRecordArea(relatedRecord || record) || 'Not specified'
            },
            {
                label: 'Status',
                value: safeText(relatedRecord?.status) || 'Not available'
            },
            {
                label: 'Outcome',
                value: safeText(relatedRecord?.outcome) || 'Not available'
            },
            {
                label: 'Category',
                value: safeText(relatedRecord?.category) || 'Not available'
            },
            {
                label: 'Remarks',
                value: safeText(relatedRecord?.remarks) || 'None'
            }
        ];

        if (modalTitle) {
            modalTitle.textContent = 'Service History Details';
        }

        modalContent.innerHTML = details.map(item => `
            <div class="detail-item">
                <strong>${escapeHTML(item.label)}</strong>
                <p>${escapeHTML(item.value)}</p>
            </div>
        `).join('');

        detailsModal.classList.add('active');
    }

    function closeModal() {
        detailsModal?.classList.remove('active');
    }

    historyTableBody?.addEventListener('click', function (event) {
        const button = event.target.closest('.btn-view-details');

        if (!button) {
            return;
        }

        const index = Number(button.dataset.recordIndex);

        if (!Number.isInteger(index)) {
            return;
        }

        showDetails(index);
    });

    closeModalBtn?.addEventListener('click', closeModal);
    closeModalIcon?.addEventListener('click', closeModal);

    detailsModal?.addEventListener('click', function (event) {
        if (event.target === detailsModal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

    // =====================================================
    // 17. UPDATE ALL ANALYTICS
    // =====================================================

    function updatePeriodLabel() {
        const label = document.getElementById('selectedPeriodLabel');

        if (!label) {
            return;
        }

        const value = dateRangeFilter?.value || 'all';

        const labels = {
            all: 'All available records',
            today: 'Today',
            week: 'This week',
            month: 'This month',
            year: 'This year',
            custom: 'Custom date range'
        };

        if (value === 'custom') {
            const start = customStartDate?.value || 'Any start';
            const end = customEndDate?.value || 'Any end';

            label.textContent = `${start} to ${end}`;
            return;
        }

        label.textContent = labels[value] || 'All available records';
    }

    function updateDashboard() {
        const filteredAnalytics = getFilteredAnalytics();

        updateSummaryCards(filteredAnalytics);

        updatePerformanceChart(filteredAnalytics);
        updateTrendChart(filteredAnalytics);
        updateAreaChart(filteredAnalytics);
        updateProblemChart(filteredAnalytics);
        updateBreakdownChart(filteredAnalytics);

        updateInsights(filteredAnalytics);
        displayRecords();
        updatePeriodLabel();
    }

    // =====================================================
    // 18. FILTER EVENT LISTENERS
    // =====================================================

    function resetPaginationAndUpdate() {
        currentPageNumber = 1;
        updateDashboard();
    }

    searchInput?.addEventListener('input', resetPaginationAndUpdate);

    recordTypeFilter?.addEventListener('change', resetPaginationAndUpdate);

    areaFilter?.addEventListener('change', resetPaginationAndUpdate);

    dateRangeFilter?.addEventListener('change', function () {
        if (customDateRow) {
            customDateRow.classList.toggle(
                'active',
                dateRangeFilter.value === 'custom'
            );
        }

        resetPaginationAndUpdate();
    });

    customStartDate?.addEventListener('change', resetPaginationAndUpdate);
    customEndDate?.addEventListener('change', resetPaginationAndUpdate);

    globalSearch?.addEventListener('input', function () {
        if (searchInput) {
            searchInput.value = globalSearch.value;
        }

        resetPaginationAndUpdate();
    });

    // =====================================================
    // 19. PAGINATION
    // =====================================================

    previousPage?.addEventListener('click', function () {
        if (currentPageNumber > 1) {
            currentPageNumber--;
            displayRecords();
        }
    });

    nextPage?.addEventListener('click', function () {
        const totalPages = Math.max(
            1,
            Math.ceil(filteredRecords.length / ITEMS_PER_PAGE)
        );

        if (currentPageNumber < totalPages) {
            currentPageNumber++;
            displayRecords();
        }
    });

    // =====================================================
    // 20. MOBILE SIDEBAR
    // =====================================================

    const menuToggleBtn = document.getElementById('menuToggleBtn');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        sidebar?.classList.toggle('open');
        sidebar?.classList.toggle('sidebar-mobile');
        sidebarOverlay?.classList.toggle('active');
    }

    menuToggleBtn?.addEventListener('click', function () {
        if (sidebar) {
            sidebar.classList.toggle('open');
            sidebar.classList.toggle('sidebar-mobile');
        }

        sidebarOverlay?.classList.toggle('active');
    });

    sidebarOverlay?.addEventListener('click', function () {
        sidebar?.classList.remove('open');
        sidebar?.classList.remove('sidebar-mobile');
        sidebarOverlay.classList.remove('active');
    });

    // =====================================================
    // 21. INITIALIZE DASHBOARD
    // =====================================================

    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded. Check the CDN script.');
    }

    if (!Array.isArray(historyRecords) || !Array.isArray(analyticsRecords)) {
        console.error('Service history or analytics data is not an array.');
        return;
    }

    updateDashboard();

    console.log('Service History Analytics initialized.');
    console.log('History records:', historyRecords.length);
    console.log('Analytics records:', analyticsRecords.length);
});
