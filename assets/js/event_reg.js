document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const hamburger = document.querySelector('.hamburger');
    const menu = document.querySelector('.menu');

    if (hamburger) {
        hamburger.addEventListener('click', function() {
            this.classList.toggle('active');
            menu.classList.toggle('active');
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (menu && menu.classList.contains('active') && !e.target.closest('.menu') && !e.target.closest('.hamburger')) {
            menu.classList.remove('active');
            hamburger.classList.remove('active');
        }
    });

    // Header scroll effect
    const header = document.querySelector('.header');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    // Event data - store all event information
    const events = {
        event1: {
            title: "Tech Innovation Summit",
            category: "tech",
            date: "May 15, 2025",
            location: "RTC Main Hall",
            time: "09:00 AM - 05:00 PM",
            price: "$100",
            description: "Join industry leaders for inspiring talks on emerging technologies and innovations that are shaping our future."
        },
        event2: {
            title: "UI/UX Design Workshop",
            category: "workshop",
            date: "May 22, 2025",
            location: "Creative Lab",
            time: "10:00 AM - 03:00 PM",
            price: "$90",
            description: "A hands-on workshop to master user experience design principles with expert guidance and practical exercises."
        },
        event3: {
            title: "Annual RTC Conference",
            category: "conference",
            date: "June 05, 2025",
            location: "RTC Conference Center",
            time: "12:00 PM - 4:00 PM",
            price: "$60",
            description: "RTC (Rewriting The Code) Annual Conference is our flagship event, bringing together members of our community."
        }
    };

    // Get event ID from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('event')) {
        const eventId = urlParams.get('event');
        if (events[eventId]) {
            populateEventInfo(eventId);
        } else {
            // Redirect to events page if event ID is invalid
            window.location.href = 'event.html';
        }
    } else {
        // Redirect to events page if no event ID is provided
        window.location.href = 'event.html';
    }

    // Populate event information on the page
    function populateEventInfo(eventId) {
        const event = events[eventId];
        
        // Update event badge
        const eventCategory = document.getElementById('eventCategory');
        eventCategory.textContent = event.category.charAt(0).toUpperCase() + event.category.slice(1);
        eventCategory.className = 'event-badge ' + event.category.toLowerCase();
        
        // Update other event details
        document.getElementById('eventTitle').textContent = event.title;
        document.getElementById('eventDate').textContent = event.date;
        document.getElementById('eventLocation').textContent = event.location;
        document.getElementById('eventTime').textContent = event.time;
        document.getElementById('eventPrice').textContent = event.price;
        
        // Set the hidden event ID field
        document.getElementById('eventId').value = eventId;
        
        // Update page title
        document.title = `Register for ${event.title} - RTC`;
    }

    // Show/hide dietary other field based on selection
    const dietarySelect = document.getElementById('dietary');
    const dietaryOtherField = document.querySelector('.dietary-other');
    
    if (dietarySelect && dietaryOtherField) {
        dietarySelect.addEventListener('change', function() {
            if (this.value === 'other') {
                dietaryOtherField.style.display = 'block';
            } else {
                dietaryOtherField.style.display = 'none';
            }
        });
    }

    // Form validation
    const registrationForm = document.getElementById('registrationForm');
    
    if (registrationForm) {
        registrationForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = validateForm();
            
            if (isValid) {
                // Get event ID and event title
                const eventId = document.getElementById('eventId').value;
                const eventTitle = document.getElementById('eventTitle').textContent;
                
                // Show success modal
                document.getElementById('successEventName').textContent = eventTitle;
                const successModal = document.getElementById('successModal');
                successModal.classList.add('active');
                
                // Reset form
                registrationForm.reset();
            }
        });
    }
    
    // Form validation function
    function validateForm() {
        const requiredFields = [
            'firstName', 
            'lastName', 
            'email', 
            'phone',
            'termsConditions'
        ];
        
        let isValid = true;
        
        // Check required fields
        for (const fieldId of requiredFields) {
            const field = document.getElementById(fieldId);
            
            if (!field) continue;
            
            if (fieldId === 'termsConditions') {
                if (!field.checked) {
                    showError(field, 'You must agree to the terms and conditions');
                    isValid = false;
                }
            } else if (!field.value.trim()) {
                showError(field, 'This field is required');
                isValid = false;
            } else {
                clearError(field);
            }
        }
        
        // Validate email format
        const emailField = document.getElementById('email');
        if (emailField && emailField.value.trim() && !isValidEmail(emailField.value)) {
            showError(emailField, 'Please enter a valid email address');
            isValid = false;
        }
        
        // Validate phone format
        const phoneField = document.getElementById('phone');
        if (phoneField && phoneField.value.trim() && !isValidPhone(phoneField.value)) {
            showError(phoneField, 'Please enter a valid phone number');
            isValid = false;
        }
        
        // Check dietary other if 'other' is selected
        const dietarySelect = document.getElementById('dietary');
        const dietaryOtherField = document.getElementById('dietaryOther');
        
        if (dietarySelect && dietaryOtherField && dietarySelect.value === 'other' && !dietaryOtherField.value.trim()) {
            showError(dietaryOtherField, 'Please specify your dietary requirements');
            isValid = false;
        }
        
        return isValid;
    }
    
    // Helper functions for validation
    function showError(field, message) {
        field.classList.add('error');
        
        // Remove any existing error message
        const existingError = field.parentElement.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }
        
        // Create and add error message
        const errorElement = document.createElement('div');
        errorElement.className = 'error-message';
        errorElement.textContent = message;
        
        // Special case for checkbox
        if (field.type === 'checkbox') {
            field.parentElement.appendChild(errorElement);
        } else {
            field.insertAdjacentElement('afterend', errorElement);
        }
    }
    
    function clearError(field) {
        field.classList.remove('error');
        
        // Remove any existing error message
        const existingError = field.parentElement.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }
    }
    
    function isValidEmail(email) {
        const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        return re.test(String(email).toLowerCase());
    }
    
    function isValidPhone(phone) {
        // Basic phone validation - can be adjusted based on your requirements
        const re = /^[+]?[(]?[0-9]{3}[)]?[-\s.]?[0-9]{3}[-\s.]?[0-9]{4,6}$/;
        return re.test(String(phone));
    }
    
    // Close success modal and redirect to events page
    const closeSuccessBtn = document.getElementById('closeSuccessBtn');
    if (closeSuccessBtn) {
        closeSuccessBtn.addEventListener('click', function() {
            window.location.href = 'event.html';
        });
    }
});