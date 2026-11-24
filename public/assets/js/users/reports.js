const sidebar = document.getElementById('sidebar');
const sidebarBackdrop = document.getElementById('sidebarBackdrop');
const openSidebarBtn = document.getElementById('openSidebar');
const closeSidebarBtn = document.getElementById('closeSidebar');

function toggleSidebar() {
    if (!sidebar || !sidebarBackdrop) return;

    sidebar.classList.toggle('-translate-x-full');
    sidebarBackdrop.classList.toggle('hidden');
}

if (openSidebarBtn) {
    openSidebarBtn.addEventListener('click', toggleSidebar);
}

if (closeSidebarBtn) {
    closeSidebarBtn.addEventListener('click', toggleSidebar);
}

if (sidebarBackdrop) {
    sidebarBackdrop.addEventListener('click', toggleSidebar);
}

const searchInput = document.getElementById('reportSearch');
const statusFilter = document.getElementById('statusFilter');
const rows = document.querySelectorAll('.report-row');

function filterTable() {
    const query = searchInput ? searchInput.value.toLowerCase() : '';
    const statusVal = statusFilter ? statusFilter.value.toLowerCase() : '';

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const statusCell = row.querySelector('.status-cell');
        const statusText = statusCell
            ? statusCell.textContent.toLowerCase().trim()
            : '';

        const matchesSearch = text.includes(query);
        const matchesStatus = statusVal === '' || statusText.includes(statusVal);

        row.style.display = matchesSearch && matchesStatus ? '' : 'none';
    });
}

if (searchInput) {
    searchInput.addEventListener('input', filterTable);
}

if (statusFilter) {
    statusFilter.addEventListener('change', filterTable);
}