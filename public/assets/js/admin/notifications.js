
'use strict';

document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const menuToggleBtn = document.getElementById('menuToggleBtn');

    const notificationsList = document.getElementById('notificationsList');
    const reportModal = document.getElementById('reportModal');

    const closeModalIcon = document.getElementById('closeModalIcon');
    const btnModalClose = document.getElementById('btnModalClose');

    const searchInput = document.getElementById('headerSearchInput');

    // SIDEBAR TOGGLE
    if (menuToggleBtn && sidebar) {
        menuToggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('mobile-open');

            const isOpen = sidebar.classList.contains('mobile-open');

            menuToggleBtn.setAttribute('aria-expanded', isOpen);
            sidebarOverlay?.classList.toggle('active', isOpen);
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function () {
            sidebar?.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
            menuToggleBtn?.setAttribute('aria-expanded', 'false');
        });
    }

    // VIEW REPORT DETAILS
    function viewReportDetails(button) {

        if (!reportModal) return;

        document.getElementById('modalReportId').textContent =
            button.dataset.id || '-';

        document.getElementById('modalReportResident').textContent =
            button.dataset.resident || '-';

        document.getElementById('modalReportSummary').textContent =
            button.dataset.summary || '-';

        document.getElementById('modalReportArea').textContent =
            button.dataset.area || '-';

        document.getElementById('modalReportStatus').textContent =
            button.dataset.status || '-';

        document.getElementById('modalReportNotes').textContent =
            button.dataset.notes || '-';

        const reportDate = button.dataset.date;

        document.getElementById('modalReportTime').textContent =
            reportDate
                ? new Date(reportDate.replace(' ', 'T')).toLocaleString()
                : 'Date unavailable';

        reportModal.classList.add('active');
    }

    // CLICK VIEW REPORT BUTTON
    if (notificationsList) {
        notificationsList.addEventListener('click', function (event) {

            const button = event.target.closest('.btn-view-report');

            if (!button) return;

            viewReportDetails(button);
        });
    }

    // CLOSE MODAL
    function closeReportModal() {
        reportModal?.classList.remove('active');
    }

    closeModalIcon?.addEventListener('click', closeReportModal);

    btnModalClose?.addEventListener('click', closeReportModal);

    reportModal?.addEventListener('click', function (event) {
        if (event.target === reportModal) {
            closeReportModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeReportModal();
        }
    });

    // SEARCH NOTIFICATIONS
    if (searchInput && notificationsList) {

        searchInput.addEventListener('input', function () {

            const searchValue = this.value.toLowerCase().trim();

            const cards = notificationsList.querySelectorAll(
                '.notification-card'
            );

            cards.forEach(function (card) {

                const cardText = card.textContent.toLowerCase();

                card.style.display = cardText.includes(searchValue)
                    ? ''
                    : 'none';

            });

        });

    }

});
