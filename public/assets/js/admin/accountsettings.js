     const changePhotoBtn = document.getElementById('changePhotoBtn');
        const fileInput = document.getElementById('fileInput');
        const avatarPreview = document.getElementById('avatarPreview');
        const sidebarAvatarTop = document.getElementById('sidebarAvatarTop');
        const sidebarAvatarBottom = document.getElementById('sidebarAvatarBottom');

        const openPasswordModalBtn = document.getElementById('openPasswordModalBtn');
        const passwordModal = document.getElementById('passwordModal');
        const closePasswordModalIcon = document.getElementById('closePasswordModalIcon');
        const cancelPasswordBtn = document.getElementById('cancelPasswordBtn');
        const passwordForm = document.getElementById('passwordForm');

        const saveChangesBtn = document.getElementById('saveChangesBtn');
        const deleteAccountBtn = document.getElementById('deleteAccountBtn');
        const toastNotification = document.getElementById('toastNotification');
        const toastMessage = document.getElementById('toastMessage');

        const menuToggleBtn = document.getElementById('menuToggleBtn');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        changePhotoBtn.onclick = () => fileInput.click();
        fileInput.onchange = function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(evt) {
                    avatarPreview.src = evt.target.result;
                    sidebarAvatarTop.src = evt.target.result;
                    sidebarAvatarBottom.src = evt.target.result;
                    showToast('Profile photo updated successfully!');
                };
                reader.readAsDataURL(file);
            }
        };

        function openPasswordModal() {
            passwordForm.reset();
            passwordModal.classList.add('active');
        }

        function closePasswordModal() {
            passwordModal.classList.remove('active');
        }

        openPasswordModalBtn.onclick = openPasswordModal;
        closePasswordModalIcon.onclick = closePasswordModal;
        cancelPasswordBtn.onclick = closePasswordModal;

        passwordForm.onsubmit = function(e) {
            e.preventDefault();
            const curr = document.getElementById('currPassword').value;
            const newP = document.getElementById('newPassword').value;
            const conf = document.getElementById('confirmPassword').value;

            if (newP !== conf) {
                showToast('New passwords do not match!');
                return;
            }

            closePasswordModal();
            showToast('Password changed successfully!');
        };

        saveChangesBtn.onclick = function() {
            const fullName = document.getElementById('fullNameInput').value;
            showToast(`Account settings saved!`);
        };

        deleteAccountBtn.onclick = function() {
            showToast('Account deletion request submitted.');
        };

        document.getElementById('loginActivityLink').onclick = function(e) {
            e.preventDefault();
            showToast('Opening Login Activity Log...');
        };

        function showToast(msg) {
            toastMessage.innerText = msg;
            toastNotification.classList.add('show');
            setTimeout(() => {
                toastNotification.classList.remove('show');
            }, 3000);
        }

        function openSidebar() {
            sidebar.classList.add('mobile-open');
            sidebarOverlay.classList.add('active');
        }

        function closeSidebar() {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
        }

        if (menuToggleBtn) menuToggleBtn.onclick = openSidebar;
        sidebarOverlay.onclick = closeSidebar;

       document.querySelectorAll('.nav-item').forEach(nav => {
    nav.addEventListener('click', function() {
        closeSidebar();

    });
});