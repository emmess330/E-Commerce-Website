// Admin Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize admin functionality
    initAdminDashboard();
});

function initAdminDashboard() {
    // Sidebar navigation highlighting
    highlightCurrentPage();
    
    // Initialize tooltips and confirmations
    initConfirmations();
    
    // Initialize search functionality
    initSearch();
    
    // Initialize form validations
    initFormValidations();
}

function highlightCurrentPage() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.sidebar-nav a');
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === currentPath.split('/').pop()) {
            link.classList.add('active');
        }
    });
}

function initConfirmations() {
    // Add confirmation to delete buttons
    document.querySelectorAll('.btn-danger').forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to perform this action? This cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
}

function initSearch() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        // Add debounced search functionality
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                // Auto-submit search form after 500ms of no typing
                this.closest('form').submit();
            }, 500);
        });
    }
}

function initFormValidations() {
    // Product form validation
    const productForm = document.querySelector('form[enctype="multipart/form-data"]');
    if (productForm) {
        productForm.addEventListener('submit', function(e) {
            const name = document.getElementById('name')?.value.trim();
            const category = document.getElementById('category_id')?.value;
            const price = document.getElementById('price')?.value;
            
            if (!name || !category || !price || price <= 0) {
                e.preventDefault();
                showNotification('Please fill in all required fields correctly.', 'error');
            }
        });
    }
}

// Utility functions
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
        <span>${message}</span>
    `;
    
    // Style the notification
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === 'success' ? '#d4edda' : type === 'error' ? '#f8d7da' : '#d1ecf1'};
        color: ${type === 'success' ? '#155724' : type === 'error' ? '#721c24' : '#0c5460'};
        border-radius: 5px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        z-index: 1000;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        animation: slideIn 0.3s ease;
        max-width: 400px;
    `;
    
    document.body.appendChild(notification);
    
    // Remove notification after 5 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            if (document.body.contains(notification)) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, 5000);
}

// Image preview functionality
function initImagePreview() {
    const imageInput = document.getElementById('image');
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Create or update preview
                    let preview = document.getElementById('image-preview');
                    if (!preview) {
                        preview = document.createElement('div');
                        preview.id = 'image-preview';
                        preview.style.cssText = `
                            margin-top: 1rem;
                            text-align: center;
                        `;
                        imageInput.parentNode.appendChild(preview);
                    }
                    
                    preview.innerHTML = `
                        <img src="${e.target.result}" style="max-width: 200px; max-height: 200px; border-radius: 5px;">
                        <p style="margin-top: 0.5rem; color: #7f8c8d; font-size: 0.9rem;">${file.name}</p>
                    `;
                };
                reader.readAsDataURL(file);
            }
        });
    }
}

// Bulk actions functionality
function initBulkActions() {
    const selectAllCheckbox = document.getElementById('select-all');
    const productCheckboxes = document.querySelectorAll('input[name="selected_products[]"]');
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            productCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActionButton();
        });
    }
    
    productCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectAllCheckbox();
            updateBulkActionButton();
        });
    });
}

function updateSelectAllCheckbox() {
    const selectAllCheckbox = document.getElementById('select-all');
    const productCheckboxes = document.querySelectorAll('input[name="selected_products[]"]');
    const checkedCheckboxes = document.querySelectorAll('input[name="selected_products[]"]:checked');
    
    if (selectAllCheckbox) {
        selectAllCheckbox.checked = checkedCheckboxes.length === productCheckboxes.length;
        selectAllCheckbox.indeterminate = checkedCheckboxes.length > 0 && checkedCheckboxes.length < productCheckboxes.length;
    }
}

function updateBulkActionButton() {
    const checkedCheckboxes = document.querySelectorAll('input[name="selected_products[]"]:checked');
    const bulkActionButton = document.querySelector('button[name="bulk_action"]');
    
    if (bulkActionButton) {
        bulkActionButton.disabled = checkedCheckboxes.length === 0;
    }
}

// Initialize all functionality when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initAdminDashboard();
    initImagePreview();
    initBulkActions();
});

// Add CSS animations for notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style); 