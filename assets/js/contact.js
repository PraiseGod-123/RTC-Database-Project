// Wait for page to fully load
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const hamburger = document.querySelector('.hamburger');
    const menu = document.querySelector('.menu');

    if (hamburger && menu) {
        hamburger.addEventListener('click', function() {
            console.log('Hamburger clicked - contact.js');
            hamburger.classList.toggle('active');
            menu.classList.toggle('active');
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (menu.classList.contains('active') && 
                !e.target.closest('.menu') && 
                !e.target.closest('.hamburger')) {
                menu.classList.remove('active');
                hamburger.classList.remove('active');
            }
        });
    }

    // Form submission
    const contactForm = document.querySelector('.contact-form form');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            // You would normally handle form submission here
            // For demo purposes, show a success message
            const formElements = contactForm.elements;
            for (let i = 0; i < formElements.length; i++) {
                if (formElements[i].type !== 'submit') {
                    formElements[i].value = '';
                }
            }
            alert('Thank you for your message! We will get back to you soon.');
        });
    }
});