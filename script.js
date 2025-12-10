$(document).ready(function() {
    // Form submission handler
    $('#registrationForm').on('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        clearErrors();

        // Validate form
        if (!validateForm()) {
            return;
        }

        // Collect form data
        const formData = {
            firstName: $('#firstName').val(),
            lastName: $('#lastName').val(),
            email: $('#email').val(),
            phone: $('#phone').val(),
            address: $('#address').val(),
            city: $('#city').val(),
            state: $('#state').val(),
            zipcode: $('#zipcode').val(),
            dob: $('#dob').val(),
            gender: $('#gender').val(),
            qualification: $('#qualification').val(),
            experience: $('#experience').val(),
            terms: $('#terms').is(':checked') ? 'Yes' : 'No'
        };

        // Save data to localStorage for persistence
        localStorage.setItem('formSubmission', JSON.stringify(formData));
        localStorage.setItem('submissionTime', new Date().toLocaleString());

        // Display success message immediately (no PHP needed)
        displaySuccessMessage(formData);
    });

    // Validation function
    function validateForm() {
        let isValid = true;

        // First Name validation
        const firstName = $('#firstName').val().trim();
        if (!firstName) {
            showError('firstName', 'First Name is required');
            isValid = false;
        } else if (firstName.length < 2) {
            showError('firstName', 'First Name must be at least 2 characters');
            isValid = false;
        }

        // Last Name validation
        const lastName = $('#lastName').val().trim();
        if (!lastName) {
            showError('lastName', 'Last Name is required');
            isValid = false;
        } else if (lastName.length < 2) {
            showError('lastName', 'Last Name must be at least 2 characters');
            isValid = false;
        }

        // Email validation
        const email = $('#email').val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email) {
            showError('email', 'Email is required');
            isValid = false;
        } else if (!emailRegex.test(email)) {
            showError('email', 'Please enter a valid email address');
            isValid = false;
        }

        // Phone validation
        const phone = $('#phone').val().trim();
        const phoneRegex = /^[\d\s\-\+\(\)]{10,}$/;
        if (!phone) {
            showError('phone', 'Phone number is required');
            isValid = false;
        } else if (!phoneRegex.test(phone)) {
            showError('phone', 'Please enter a valid phone number');
            isValid = false;
        }

        // Address validation
        const address = $('#address').val().trim();
        if (!address) {
            showError('address', 'Address is required');
            isValid = false;
        }

        // City validation
        const city = $('#city').val().trim();
        if (!city) {
            showError('city', 'City is required');
            isValid = false;
        }

        // State validation
        const state = $('#state').val().trim();
        if (!state) {
            showError('state', 'State/Province is required');
            isValid = false;
        }

        // Zipcode validation
        const zipcode = $('#zipcode').val().trim();
        if (!zipcode) {
            showError('zipcode', 'Zip/Postal Code is required');
            isValid = false;
        }

        // Date of Birth validation
        const dob = $('#dob').val();
        if (!dob) {
            showError('dob', 'Date of Birth is required');
            isValid = false;
        } else {
            const birthDate = new Date(dob);
            const age = new Date().getFullYear() - birthDate.getFullYear();
            if (age < 18) {
                showError('dob', 'You must be at least 18 years old');
                isValid = false;
            }
        }

        // Gender validation
        const gender = $('#gender').val();
        if (!gender) {
            showError('gender', 'Gender is required');
            isValid = false;
        }

        // Qualification validation
        const qualification = $('#qualification').val().trim();
        if (!qualification) {
            showError('qualification', 'Qualification is required');
            isValid = false;
        }

        // Experience validation
        const experience = $('#experience').val();
        if (experience === '' || experience === null) {
            showError('experience', 'Years of Experience is required');
            isValid = false;
        } else if (isNaN(experience) || experience < 0 || experience > 60) {
            showError('experience', 'Please enter a valid experience value (0-60)');
            isValid = false;
        }

        // Terms validation
        if (!$('#terms').is(':checked')) {
            showError('terms', 'You must agree to the terms and conditions');
            isValid = false;
        }

        return isValid;
    }

    // Show error message
    function showError(fieldName, message) {
        const fieldId = fieldName.charAt(0).toUpperCase() + fieldName.slice(1);
        $('#' + fieldName).closest('.form-group').addClass('error');
        $('#' + fieldName + 'Error').text(message);
    }

    // Clear all errors
    function clearErrors() {
        $('.form-group').removeClass('error');
        $('.error-msg').text('');
    }

    // Display success message with formatted data
    function displaySuccessMessage(data) {
        let displayHtml = '';

        const fieldLabels = {
            firstName: 'First Name',
            lastName: 'Last Name',
            email: 'Email Address',
            phone: 'Phone Number',
            address: 'Address',
            city: 'City',
            state: 'State/Province',
            zipcode: 'Zip/Postal Code',
            dob: 'Date of Birth',
            gender: 'Gender',
            qualification: 'Qualification',
            experience: 'Years of Experience',
            terms: 'Terms Accepted'
        };

        for (const [key, value] of Object.entries(data)) {
            const label = fieldLabels[key] || key;
            displayHtml += `
                <div class="data-row">
                    <div class="data-label">${label}:</div>
                    <div class="data-value">${escapeHtml(value)}</div>
                </div>
            `;
        }

        $('#displayData').html(displayHtml);
        $('#successMessage').removeClass('hidden');

        // Smooth scroll to success message
        $('html, body').animate({
            scrollTop: $('#successMessage').offset().top - 50
        }, 300);
    }

    // Escape HTML to prevent XSS
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    // Real-time validation feedback
    $('#firstName, #lastName').on('blur', function() {
        if ($(this).val().trim().length < 2) {
            $(this).closest('.form-group').addClass('error');
        } else {
            $(this).closest('.form-group').removeClass('error');
        }
    });

    $('#email').on('blur', function() {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test($(this).val().trim())) {
            $(this).closest('.form-group').addClass('error');
        } else {
            $(this).closest('.form-group').removeClass('error');
        }
    });

    // Clear form button functionality
    $('.reset-btn').on('click', function() {
        clearErrors();
    });
});
