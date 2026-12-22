/**
 * AURA Haute Parfumerie Paris — Admin Control Console Scripts
 * Location: public/js/admin/admin.js
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Sidebar Toggle
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });
    }

    // 2. Product Image Preview Listener (create_product & edit_product)
    const productImageInput = document.getElementById('productImageInput') || document.getElementById('editImageInput');
    const productImagePreview = document.getElementById('productImagePreview') || document.getElementById('editImagePreview');
    if (productImageInput && productImagePreview) {
        productImageInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    productImagePreview.src = e.target.result;
                    productImagePreview.style.display = 'block';
                    productImagePreview.classList.remove('d-none');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    // 3. Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach((alert) => {
        setTimeout(() => {
            if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                const bsAlert = bootstrap.Alert.getInstance(alert) || new bootstrap.Alert(alert);
                if (bsAlert) bsAlert.close();
            }
        }, 5000);
    });
});

/**
 * Global Image Preview Helper for Collections & Media
 */
function previewImage(input, previewId = 'imagePreview', containerId = 'imagePreviewContainer') {
    const preview = document.getElementById(previewId);
    const container = document.getElementById(containerId) || document.getElementById('previewContainer');
    if (!input || !input.files || !input.files[0]) {
        if (container) container.classList.add('d-none');
        return;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
        if (preview) {
            preview.src = e.target.result;
            preview.classList.remove('d-none');
        }
        if (container) {
            container.classList.remove('d-none');
        }
    };
    reader.readAsDataURL(input.files[0]);
}

/**
 * Global Edit Image Preview Helper
 */
function previewEditImage(input, previewId = 'imageEditPreview', containerId = 'imageEditPreviewContainer') {
    const preview = document.getElementById(previewId);
    const container = document.getElementById(containerId) || document.getElementById('imagePreviewContainer');
    if (!input || !input.files || !input.files[0]) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        if (preview) {
            preview.src = e.target.result;
            preview.classList.remove('d-none');
        }
        if (container) {
            container.classList.remove('d-none');
        }
    };
    reader.readAsDataURL(input.files[0]);
}

/**
 * Admin Password Visibility Toggle
 */
function togglePasswordVisibility(inputId = 'adminPassword', iconId = 'toggleIcon') {
    const passInput = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!passInput) return;

    if (passInput.type === 'password') {
        passInput.type = 'text';
        if (icon) icon.className = 'bi bi-eye-slash';
    } else {
        passInput.type = 'password';
        if (icon) icon.className = 'bi bi-eye';
    }
}
