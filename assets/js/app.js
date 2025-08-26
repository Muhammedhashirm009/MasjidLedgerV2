/**
 * Masjid Financial Management System - Main JavaScript File
 * Handles common functionality across all pages
 */

// Global configuration
const APP_CONFIG = {
    currency: 'USD',
    currencySymbol: '$',
    dateFormat: 'MM/DD/YYYY',
    timeFormat: '12h'
};

// Initialize application when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
    initializeMobileDropdown();
});

/**
 * Initialize the application
 */
function initializeApp() {
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize form validations
    initializeFormValidations();
    
    // Initialize auto-save functionality
    initializeAutoSave();
    
    // Initialize keyboard shortcuts
    initializeKeyboardShortcuts();
    
    // Initialize responsive tables
    initializeResponsiveTables();
    
    // Initialize loading states
    initializeLoadingStates();
    
    console.log('Financial Management System initialized');
}

/**
 * Initialize mobile dropdown functionality
 */
function initializeMobileDropdown() {
    // Handle mobile sub-item clicks to close navbar
    const mobileSubItems = document.querySelectorAll('.mobile-sub-item .nav-link');
    
    mobileSubItems.forEach(function(item) {
        item.addEventListener('click', function() {
            // Close the mobile navbar after selection
            setTimeout(function() {
                const navbarCollapse = document.querySelector('.navbar-collapse');
                const navbarToggler = document.querySelector('.navbar-toggler');
                
                if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                    navbarToggler.click();
                }
            }, 100);
        });
    });
}

/**
 * Initialize Bootstrap tooltips
 */
function initializeTooltips() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

/**
 * Initialize form validations
 */
function initializeFormValidations() {
    // Add real-time validation to amount fields
    const amountFields = document.querySelectorAll('input[type="number"][name="amount"]');
    amountFields.forEach(field => {
        field.addEventListener('input', function() {
            validateAmount(this);
        });
        
        field.addEventListener('blur', function() {
            formatAmount(this);
        });
    });
    
    // Add validation to date fields
    const dateFields = document.querySelectorAll('input[type="date"]');
    dateFields.forEach(field => {
        field.addEventListener('change', function() {
            validateDate(this);
        });
    });
    
    // Add validation to required fields
    const requiredFields = document.querySelectorAll('input[required], select[required], textarea[required]');
    requiredFields.forEach(field => {
        field.addEventListener('blur', function() {
            validateRequired(this);
        });
    });
}

/**
 * Validate amount field
 */
function validateAmount(field) {
    const value = parseFloat(field.value);
    const feedback = field.parentElement.querySelector('.invalid-feedback') || 
                    field.parentElement.parentElement.querySelector('.invalid-feedback');
    
    if (isNaN(value) || value <= 0) {
        field.classList.add('is-invalid');
        field.classList.remove('is-valid');
        if (feedback) {
            feedback.textContent = 'Please enter a valid positive amount';
        }
        return false;
    } else {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
        return true;
    }
}

/**
 * Format amount field
 */
function formatAmount(field) {
    const value = parseFloat(field.value);
    if (!isNaN(value) && value > 0) {
        field.value = value.toFixed(2);
    }
}

/**
 * Validate date field
 */
function validateDate(field) {
    const value = field.value;
    const today = new Date().toISOString().split('T')[0];
    const feedback = field.parentElement.querySelector('.invalid-feedback') || 
                    field.parentElement.parentElement.querySelector('.invalid-feedback');
    
    if (!value) {
        field.classList.add('is-invalid');
        field.classList.remove('is-valid');
        if (feedback) {
            feedback.textContent = 'Please select a date';
        }
        return false;
    } else {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
        return true;
    }
}

/**
 * Validate required field
 */
function validateRequired(field) {
    const value = field.value.trim();
    const feedback = field.parentElement.querySelector('.invalid-feedback') || 
                    field.parentElement.parentElement.querySelector('.invalid-feedback');
    
    if (!value) {
        field.classList.add('is-invalid');
        field.classList.remove('is-valid');
        if (feedback) {
            feedback.textContent = 'This field is required';
        }
        return false;
    } else {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
        return true;
    }
}

/**
 * Initialize auto-save functionality for forms
 */
function initializeAutoSave() {
    const forms = document.querySelectorAll('form[data-autosave]');
    forms.forEach(form => {
        const formId = form.id;
        if (formId) {
            // Load saved data
            loadFormData(form);
            
            // Save data on input
            form.addEventListener('input', debounce(function() {
                saveFormData(form);
            }, 1000));
        }
    });
}

/**
 * Save form data to localStorage
 */
function saveFormData(form) {
    const formData = new FormData(form);
    const data = {};
    
    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }
    
    localStorage.setItem('form_' + form.id, JSON.stringify(data));
}

/**
 * Load form data from localStorage
 */
function loadFormData(form) {
    const savedData = localStorage.getItem('form_' + form.id);
    if (savedData) {
        try {
            const data = JSON.parse(savedData);
            for (let [key, value] of Object.entries(data)) {
                const field = form.querySelector(`[name="${key}"]`);
                if (field && field.type !== 'file') {
                    field.value = value;
                }
            }
        } catch (e) {
            console.warn('Error loading saved form data:', e);
        }
    }
}

/**
 * Clear saved form data
 */
function clearFormData(formId) {
    localStorage.removeItem('form_' + formId);
}

/**
 * Initialize keyboard shortcuts
 */
function initializeKeyboardShortcuts() {
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + S to save form
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            const activeForm = document.querySelector('form:focus-within');
            if (activeForm) {
                const submitBtn = activeForm.querySelector('button[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.click();
                }
            }
        }
        
        // Escape to close modals
        if (e.key === 'Escape') {
            const openModals = document.querySelectorAll('.modal.show');
            openModals.forEach(modal => {
                const bsModal = bootstrap.Modal.getInstance(modal);
                if (bsModal) {
                    bsModal.hide();
                }
            });
        }
    });
}

/**
 * Initialize responsive tables
 */
function initializeResponsiveTables() {
    const tables = document.querySelectorAll('.table-responsive table');
    tables.forEach(table => {
        // Add mobile-friendly row click handlers
        if (window.innerWidth < 768) {
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.cursor = 'pointer';
                row.addEventListener('click', function() {
                    const detailBtn = this.querySelector('.btn-outline-info');
                    if (detailBtn) {
                        detailBtn.click();
                    }
                });
            });
        }
    });
}

/**
 * Initialize loading states for buttons
 */
function initializeLoadingStates() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                setButtonLoading(submitBtn, true);
            }
        });
    });
}

/**
 * Set button loading state
 */
function setButtonLoading(button, loading) {
    if (loading) {
        button.disabled = true;
        button.dataset.originalHtml = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
    } else {
        button.disabled = false;
        if (button.dataset.originalHtml) {
            button.innerHTML = button.dataset.originalHtml;
        }
    }
}

/**
 * Utility Functions
 */

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Format currency value
 */
function formatCurrency(amount, showSymbol = true) {
    const formatted = parseFloat(amount).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
    
    return showSymbol ? APP_CONFIG.currencySymbol + formatted : formatted;
}

/**
 * Format date for display
 */
function formatDate(dateString, format = APP_CONFIG.dateFormat) {
    const date = new Date(dateString);
    const options = {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
    };
    
    return date.toLocaleDateString('en-US', options);
}

/**
 * Show toast notification
 */
function showToast(message, type = 'success') {
    // Create toast container if it doesn't exist
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast element
    const toastId = 'toast_' + Date.now();
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    // Initialize and show toast
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: 4000 });
    toast.show();
    
    // Remove toast element after it's hidden
    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}

/**
 * Confirm dialog with Islamic styling
 */
function confirmAction(message, title = 'Confirm Action') {
    return new Promise((resolve) => {
        // Create modal if it doesn't exist
        let confirmModal = document.getElementById('confirmModal');
        if (!confirmModal) {
            const modalHtml = `
                <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Confirm Action</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p id="confirmMessage">Are you sure?</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-danger" id="confirmBtn">Confirm</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            confirmModal = document.getElementById('confirmModal');
        }
        
        // Update modal content
        document.querySelector('#confirmModal .modal-title').textContent = title;
        document.getElementById('confirmMessage').textContent = message;
        
        // Set up event handlers
        const confirmBtn = document.getElementById('confirmBtn');
        const newConfirmBtn = confirmBtn.cloneNode(true);
        confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);
        
        newConfirmBtn.addEventListener('click', function() {
            bootstrap.Modal.getInstance(confirmModal).hide();
            resolve(true);
        });
        
        confirmModal.addEventListener('hidden.bs.modal', function() {
            resolve(false);
        }, { once: true });
        
        // Show modal
        new bootstrap.Modal(confirmModal).show();
    });
}

/**
 * Export table data to CSV
 */
function exportTableToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const rows = table.querySelectorAll('tr');
    const csvContent = [];
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('th, td');
        const rowData = [];
        
        cols.forEach(col => {
            // Clean the text content and escape quotes
            let text = col.textContent.trim().replace(/"/g, '""');
            rowData.push('"' + text + '"');
        });
        
        if (rowData.length > 0) {
            csvContent.push(rowData.join(','));
        }
    });
    
    // Create and download file
    const blob = new Blob([csvContent.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

/**
 * Handle responsive navigation
 */
function handleResponsiveNav() {
    const navbar = document.querySelector('.navbar-collapse');
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 768) {
                bootstrap.Collapse.getInstance(navbar)?.hide();
            }
        });
    });
}

// Initialize responsive nav
document.addEventListener('DOMContentLoaded', handleResponsiveNav);

// Handle window resize
window.addEventListener('resize', debounce(function() {
    initializeResponsiveTables();
}, 300));

// Service Worker registration for offline functionality (optional)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js')
            .then(function(registration) {
                console.log('ServiceWorker registration successful');
            })
            .catch(function(err) {
                console.log('ServiceWorker registration failed');
            });
    });
}

// Export functions for global use
window.MasjidFinance = {
    formatCurrency,
    formatDate,
    showToast,
    confirmAction,
    exportTableToCSV,
    setButtonLoading,
    clearFormData
};
