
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
        const closeSidebar = () => {
            sidebar.classList.add('-translate-x-full');
            sidebarBackdrop.classList.add('hidden');
        };

        closeSidebarBtn.addEventListener('click', closeSidebar);
        sidebarBackdrop.addEventListener('click', closeSidebar);
    }

    // 2. Avatar Upload and Preview
    const changePhotoBtn = document.getElementById('changePhotoBtn');
    const fileInput = document.getElementById('fileInput');
    const avatarPreview = document.getElementById('avatarPreview');

    if (changePhotoBtn && fileInput) {
        changePhotoBtn.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', (event) => {
            const file = event.target.files[0];

            if (!file) return;

            const allowedTypes = ['image/jpeg', 'image/png'];

            if (!allowedTypes.includes(file.type)) {
                alert('Please select a JPG or PNG image.');
                fileInput.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Image must not exceed 2MB.');
                fileInput.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = (e) => {
                if (avatarPreview) {
                    avatarPreview.src = e.target.result;
                }
            };

            reader.readAsDataURL(file);
        });
    }

    // 3. Save Account Settings
    const saveChangesBtn = document.getElementById('saveChangesBtn');

    const fullNameInput = document.getElementById('fullNameInput');
    const phoneInput = document.getElementById('phoneInput');

    const approachingCheckbox = document.getElementById('chkApproaching');
    const delaysCheckbox = document.getElementById('chkDelays');
    const newsletterCheckbox = document.getElementById('chkNewsletter');

    const languageSelect = document.getElementById('languageSelect');

    function showNotification(message, type = 'success') {
        let notification = document.getElementById('accountSettingsNotification');

        if (!notification) {
            notification = document.createElement('div');
            notification.id = 'accountSettingsNotification';

            notification.style.cssText = `
                position: fixed;
                top: 25px;
                right: 25px;
                z-index: 999999;
                padding: 14px 20px;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 600;
                max-width: 350px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                display: none;
            `;

            document.body.appendChild(notification);
        }

        notification.textContent = message;

        notification.style.background =
            type === 'success' ? '#166534' : '#B91C1C';

        notification.style.color = '#FFFFFF';
        notification.style.display = 'block';

        clearTimeout(window.accountSettingsNotificationTimer);

        window.accountSettingsNotificationTimer = setTimeout(() => {
            notification.style.display = 'none';
        }, 4000);
    }

    if (saveChangesBtn) {
        saveChangesBtn.addEventListener('click', async () => {

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            if (!csrfToken) {
                showNotification(
                    'CSRF token is missing. Please check your Blade head section.',
                    'error'
                );
                return;
            }

            const formData = new FormData();

            formData.append('phone', phoneInput?.value.trim() || '');

            formData.append(
                'notify_approaching',
                approachingCheckbox?.checked ? '1' : '0'
            );

            formData.append(
                'notify_delays',
                delaysCheckbox?.checked ? '1' : '0'
            );

            formData.append(
                'newsletter',
                newsletterCheckbox?.checked ? '1' : '0'
            );

            formData.append(
                'language',
                languageSelect?.value || 'en-US'
            );

            if (fileInput?.files?.length > 0) {
                formData.append('avatar', fileInput.files[0]);
            }

            const originalText = saveChangesBtn.textContent;

            saveChangesBtn.disabled = true;
            saveChangesBtn.textContent = 'Saving...';

            try {
                const response = await fetch(
                    '/user/account-settings',
                    {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    }
                );

                const result = await response.json();

                if (!response.ok) {
                    if (result.errors) {
                        const firstError = Object.values(result.errors)[0][0];
                        throw new Error(firstError);
                    }

                    throw new Error(
                        result.message || 'Unable to save account settings.'
                    );
                }

                if (!result.success) {
                    throw new Error(
                        result.message || 'Unable to save account settings.'
                    );
                }

                // Update avatar using the saved server URL
                if (result.avatar_url) {
                    document.querySelectorAll(
                        '.avatar-preview-img, #avatarPreview'
                    ).forEach((image) => {
                        image.src = result.avatar_url;
                    });
                }

                showNotification(
                    result.message || 'Account Settings saved successfully!',
                    'success'
                );

                if (fileInput) {
                    fileInput.value = '';
                }

            } catch (error) {
                console.error('Account Settings Error:', error);

                showNotification(
                    error.message || 'Something went wrong while saving.',
                    'error'
                );

            } finally {
                saveChangesBtn.disabled = false;
                saveChangesBtn.textContent = originalText;
            }
        });
    }

    // 4. Edit Service Area Modal Logic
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
        closeBtn.addEventListener('click', () => {
            modal.classList.add('hidden');
        });
    }

    if (cancelBtn && modal) {
        cancelBtn.addEventListener('click', () => {
            modal.classList.add('hidden');
        });
    }

    if (saveBtn && modal) {
        saveBtn.addEventListener('click', () => {
            const newVal = modalInput?.value.trim();

            if (newVal !== '') {
                if (addressText) {
                    addressText.textContent = newVal;
                }

                modal.classList.add('hidden');
            } else {
                alert('Please enter a valid address.');
            }
        });
    }

    // 5. Delete Account Modal Logic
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
        closeDeleteModalBtn.addEventListener('click', () => {
            deleteModal.classList.add('hidden');
        });
    }

    if (cancelDeleteModalBtn && deleteModal) {
        cancelDeleteModalBtn.addEventListener('click', () => {
            deleteModal.classList.add('hidden');
        });
    }

    if (confirmDeleteBtn && deleteModal) {
        confirmDeleteBtn.addEventListener('click', () => {
            alert('Account deletion is not connected to the server yet.');
            deleteModal.classList.add('hidden');
        });
    }

});
