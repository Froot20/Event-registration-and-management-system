// Validation specific JavaScript

function validateRegistrationForm() {
    const form = document.querySelector('#register-form');
    if (!form) return;

    const fields = {
        fullName: form.querySelector('[name="full_name"]'),
        email: form.querySelector('[name="email"]'),
        phone: form.querySelector('[name="phone"]'),
        notes: form.querySelector('[name="notes"]')
    };

    // Real-time validation
    Object.values(fields).forEach(field => {
        if (!field) return;
        
        field.addEventListener('blur', () => {
            validateField(field);
        });

        field.addEventListener('input', () => {
            if (field.hasError) {
                validateField(field);
            }
        });
    });

    // Helper function for individual field validation
    function validateField(field) {
        let isValid = true;
        let errorMessage = '';

        switch(field.name) {
            case 'full_name':
                if (!field.value.trim()) {
                    errorMessage = 'Name is required';
                    isValid = false;
                } else if (field.value.length < 2) {
                    errorMessage = 'Name is too short';
                    isValid = false;
                }
                break;

            case 'email':
                if (!field.value.trim()) {
                    errorMessage = 'Email is required';
                    isValid = false;
                } else if (!validateEmail(field.value)) {
                    errorMessage = 'Please enter a valid email address';
                    isValid = false;
                }
                break;

            case 'phone':
                if (field.value && !validatePhone(field.value)) {
                    errorMessage = 'Please enter a valid phone number';
                    isValid = false;
                }
                break;

            case 'notes':
                if (field.value.length > 500) {
                    errorMessage = 'Notes cannot exceed 500 characters';
                    isValid = false;
                }
                break;
        }

        if (!isValid) {
            showError(field, errorMessage);
            field.hasError = true;
        } else {
            clearError(field);
            field.hasError = false;
        }

        return isValid;
    }

    // Handle form submission
    form.addEventListener('submit', (e) => {
        let isValid = true;

        // Validate all fields
        Object.values(fields).forEach(field => {
            if (!validateField(field)) {
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
            const firstError = form.querySelector('.error-message');
            if (firstError) {
                firstError.previousElementSibling.focus();
            }
        }
    });
}