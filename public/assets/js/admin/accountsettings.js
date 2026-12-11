
// ELEMENTS
const changePhotoBtn = document.getElementById('changePhotoBtn');
const fileInput = document.getElementById('fileInput');
const avatarPreview = document.getElementById('avatarPreview');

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

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

const accountSettingsUrl = '/admin/account-settings';
const passwordUpdateUrl = '/admin/account-settings/password';

let toastTimer;


// SUCCESS MESSAGE
function showToast(message) {
    let notification = document.getElementById('saveSuccessMessage');

    if (!notification) {
        notification = document.createElement('div');
        notification.id = 'saveSuccessMessage';

        notification.style.cssText = `
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 999999;
            background: #166534;
            color: white;
            padding: 15px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            display: none;
        `;

        document.body.appendChild(notification);
    }

    notification.textContent = '✓ ' + message;
    notification.style.display = 'block';

    clearTimeout(window.saveSuccessTimer);

    window.saveSuccessTimer = setTimeout(() => {
        notification.style.display = 'none';
    }, 4000);
}


// SAVE ACCOUNT SETTINGS
if (saveChangesBtn) {
    saveChangesBtn.addEventListener('click', async function (event) {
        event.preventDefault();

        const button = this;
        const originalText = button.innerHTML;

        const formData = new FormData();

        formData.append('phone', document.getElementById('phoneInput')?.value || '');
        formData.append('language', document.getElementById('languageSelect')?.value || 'en-US');
        formData.append('notify_approaching', document.getElementById('chkApproaching')?.checked ? '1' : '0');
        formData.append('notify_delays', document.getElementById('chkDelays')?.checked ? '1' : '0');
        formData.append('newsletter', document.getElementById('chkNewsletter')?.checked ? '1' : '0');

        if (fileInput?.files[0]) {
            formData.append('avatar', fileInput.files[0]);
        }

        button.disabled = true;

        try {
            const result = await sendRequest(accountSettingsUrl, formData);

            if (result.success) {
                if (result.avatar_url) {
                    [
                        avatarPreview,
                        document.getElementById('sidebarAvatarTop'),
                        document.getElementById('sidebarAvatarBottom'),
                        document.getElementById('headerAvatar')
                    ].filter(Boolean).forEach(img => {
                        img.src = result.avatar_url;
                    });
                }

                if (fileInput) {
                    fileInput.value = '';
                }

                showToast(result.message || 'Account Settings saved successfully!');
            } else {
                showToast('Unable to save account settings.');
            }

        } catch (error) {
            showToast(error.message || 'Something went wrong.');
        } finally {
            button.disabled = false;
            button.innerHTML = originalText;
            button.style.display = '';
            button.style.visibility = 'visible';
            button.style.opacity = '1';
        }
    });
}


// SEND REQUEST
async function sendRequest(url, formData) {
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: formData
    });

    const result = await response.json();

    if (!response.ok) {
        const errors = result.errors
            ? Object.values(result.errors).flat().join('\n')
            : result.message || 'Something went wrong.';

        throw new Error(errors);
    }

    return result;
}

// PROFILE PHOTO PREVIEW
if (changePhotoBtn && fileInput) {
    changePhotoBtn.addEventListener('click', () => {
        fileInput.click();
    });
}

if (fileInput) {
    fileInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            showToast('Please select a JPG or PNG image.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            showToast('Image size must not exceed 2MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            if (avatarPreview) {
                avatarPreview.src = event.target.result;
            }
        };

        reader.readAsDataURL(file);
    });
}

// SAVE ACCOUNT SETTINGS
if (saveChangesBtn) {
    saveChangesBtn.addEventListener('click', async function (event) {
        event.preventDefault();

        formData.append(
            'phone',
            document.getElementById('phoneInput')?.value || ''
        );

        formData.append(
            'language',
            document.getElementById('languageSelect')?.value || 'en-US'
        );

        formData.append(
            'notify_approaching',
            document.getElementById('chkApproaching')?.checked ? '1' : '0'
        );

        formData.append(
            'notify_delays',
            document.getElementById('chkDelays')?.checked ? '1' : '0'
        );

        formData.append(
            'newsletter',
            document.getElementById('chkNewsletter')?.checked ? '1' : '0'
        );

        if (fileInput?.files[0]) {
            formData.append('avatar', fileInput.files[0]);
        }

        saveChangesBtn.disabled = true;

        try {
            const result = await sendRequest(accountSettingsUrl, formData);

            if (result.success) {

                // UPDATE PROFILE PICTURES
                if (result.avatar_url) {
                    const avatarImages = [
                        avatarPreview,
                        document.getElementById('sidebarAvatarTop'),
                        document.getElementById('sidebarAvatarBottom'),
                        document.getElementById('headerAvatar')
                    ];

                    avatarImages
                        .filter(Boolean)
                        .forEach(img => {
                            img.src = result.avatar_url;
                        });
                }

                if (fileInput) {
                    fileInput.value = '';
                }

                showToast(
                    result.message || 'Account Settings saved successfully!'
                );
            }

        } catch (error) {
            showToast(error.message);
        } finally {
            saveChangesBtn.disabled = false;
        }
    });
}

// PASSWORD MODAL
function openPasswordModal() {
    passwordForm?.reset();
    passwordModal?.classList.add('active');
}

function closePasswordModal() {
    passwordModal?.classList.remove('active');
}

openPasswordModalBtn?.addEventListener('click', openPasswordModal);
closePasswordModalIcon?.addEventListener('click', closePasswordModal);
cancelPasswordBtn?.addEventListener('click', closePasswordModal);

// CHANGE PASSWORD
if (passwordForm) {
    passwordForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        const formData = new FormData();

        formData.append(
            'current_password',
            document.getElementById('currPassword')?.value || ''
        );

        formData.append(
            'password',
            document.getElementById('newPassword')?.value || ''
        );

        formData.append(
            'password_confirmation',
            document.getElementById('confirmPassword')?.value || ''
        );

        const submitButton = passwordForm.querySelector(
            'button[type="submit"]'
        );

        if (submitButton) {
            submitButton.disabled = true;
        }

        try {
            const result = await sendRequest(passwordUpdateUrl, formData);

            if (result.success) {
                passwordForm.reset();
                closePasswordModal();

                showToast(
                    result.message || 'Password changed successfully!'
                );
            }

        } catch (error) {
            showToast(error.message);
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
            }
        }
    });
}

// DELETE ACCOUNT
if (deleteAccountBtn) {
    deleteAccountBtn.addEventListener('click', function () {
        showToast('Account deletion is not enabled.');
    });
}

// LOGIN ACTIVITY
document.getElementById('loginActivityLink')?.addEventListener(
    'click',
    function (event) {
        event.preventDefault();
        showToast('Login Activity is not available yet.');
    }
);

// MOBILE SIDEBAR
function openSidebar() {
    sidebar?.classList.add('mobile-open');
    sidebarOverlay?.classList.add('active');
}

function closeSidebar() {
    sidebar?.classList.remove('mobile-open');
    sidebarOverlay?.classList.remove('active');
}

menuToggleBtn?.addEventListener('click', openSidebar);
sidebarOverlay?.addEventListener('click', closeSidebar);

document.querySelectorAll('.nav-item').forEach(nav => {
    nav.addEventListener('click', closeSidebar);
});
