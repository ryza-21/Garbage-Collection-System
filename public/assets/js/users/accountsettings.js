document.addEventListener('DOMContentLoaded', () => {

    // 1. Mobile Sidebar
    const openSidebarBtn = document.getElementById('openSidebar');
    const closeSidebarBtn = document.getElementById('closeSidebar');
    const sidebar = document.getElementById('sidebar');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');

    if (openSidebarBtn && sidebar && sidebarBackdrop) {
        openSidebarBtn.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            sidebarBackdrop.classList.remove('hidden');
        });
    }

    if (closeSidebarBtn && sidebar && sidebarBackdrop) {
        closeSidebarBtn.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            sidebarBackdrop.classList.add('hidden');
        });

        sidebarBackdrop.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            sidebarBackdrop.classList.add('hidden');
        });
    }

    // 2. Avatar Upload
    const changePhotoBtn = document.getElementById('changePhotoBtn');
    const fileInput = document.getElementById('fileInput');
    const avatarPreview = document.getElementById('avatarPreview');

    if (changePhotoBtn && fileInput) {
        changePhotoBtn.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    if (avatarPreview) {
                        avatarPreview.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // 3. Edit Service Area Modal Logic
    const editBtn = document.getElementById('editServiceAreaBtn');
    const modal = document.getElementById('serviceAreaModal');
    const closeBtn = document.getElementById('closeModalBtn');
    const cancelBtn = document.getElementById('cancelModalBtn');
    const saveBtn = document.getElementById('saveAddressModalBtn');
    const modalInput = document.getElementById('modalAddressInput');
    const addressText = document.getElementById('currentAddressText');

    if (editBtn && modal) {
        editBtn.addEventListener('click', () => {
            if (modalInput && addressText) {
                modalInput.value = addressText.textContent.trim();
            }
            modal.classList.remove('hidden');
        });
    }

    if (closeBtn && modal) {
        closeBtn.addEventListener('click', () => modal.classList.add('hidden'));
    }

    if (cancelBtn && modal) {
        cancelBtn.addEventListener('click', () => modal.classList.add('hidden'));
    }

    if (saveBtn && modal) {
        saveBtn.addEventListener('click', () => {
            const newVal = modalInput.value.trim();
            if (newVal !== '') {
                if (addressText) addressText.textContent = newVal;
                modal.classList.add('hidden');
            } else {
                alert('Please enter a valid address.');
            }
        });
    }

    // 4. Delete Account Modal Logic
    const deleteAccountBtn = document.getElementById('deleteAccountBtn');
    const deleteModal = document.getElementById('deleteAccountModal');
    const closeDeleteModalBtn = document.getElementById('closeDeleteModalBtn');
    const cancelDeleteModalBtn = document.getElementById('cancelDeleteModalBtn');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    if (deleteAccountBtn && deleteModal) {
        deleteAccountBtn.addEventListener('click', () => {
            deleteModal.classList.remove('hidden');
        });
    }

    if (closeDeleteModalBtn && deleteModal) {
        closeDeleteModalBtn.addEventListener('click', () => deleteModal.classList.add('hidden'));
    }

    if (cancelDeleteModalBtn && deleteModal) {
        cancelDeleteModalBtn.addEventListener('click', () => deleteModal.classList.add('hidden'));
    }

    if (confirmDeleteBtn && deleteModal) {
        confirmDeleteBtn.addEventListener('click', () => {
            alert('Account deletion request has been processed.');
            deleteModal.classList.add('hidden');
        });
    }

});