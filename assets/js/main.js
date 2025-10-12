// Main JavaScript file for Event Registration System

document.addEventListener('DOMContentLoaded', () => {
    // Initialize all components
    initFormValidation();
    initEventFilters();
});

// Form Validation
function initFormValidation() {
    const registerForm = document.querySelector('#register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            if (!validateForm(registerForm)) {
                e.preventDefault();
            }
        });
    }
}

function validateForm(form) {
    const required = form.querySelectorAll('[required]');
    let isValid = true;

    // Reset previous error states
    clearErrors(form);

    required.forEach(field => {
        if (!field.value.trim()) {
            showError(field, 'This field is required');
            isValid = false;
        } else if (field.type === 'email' && !validateEmail(field.value)) {
            showError(field, 'Please enter a valid email address');
            isValid = false;
        } else if (field.name === 'phone' && field.value && !validatePhone(field.value)) {
            showError(field, 'Please enter a valid phone number');
            isValid = false;
        }
    });

    return isValid;
}

function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function validatePhone(phone) {
    return /^[\d\s\-\+\(\)]{10,}$/.test(phone);
}

function showError(field, message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.color = 'red';
    errorDiv.style.fontSize = '0.8em';
    errorDiv.style.marginTop = '4px';
    errorDiv.textContent = message;
    field.parentNode.appendChild(errorDiv);
    field.style.borderColor = 'red';
}

function clearErrors(form) {
    form.querySelectorAll('.error-message').forEach(err => err.remove());
    form.querySelectorAll('input, textarea').forEach(field => {
        field.style.borderColor = '';
    });
}

// Event Filtering
function initEventFilters() {
    const searchInput = document.querySelector('#event-search');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(filterEvents, 300));
    }
}

function filterEvents(e) {
    const searchTerm = e.target.value.toLowerCase();
    const eventList = document.querySelectorAll('.event-item');

    eventList.forEach(event => {
        const title = event.querySelector('h3').textContent.toLowerCase();
        const description = event.querySelector('p').textContent.toLowerCase();
        
        if (title.includes(searchTerm) || description.includes(searchTerm)) {
            event.style.display = '';
        } else {
            event.style.display = 'none';
        }
    });
}

// Utility function for debouncing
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