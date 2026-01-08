/**
 * RTC Events Page JavaScript - FIXED VERSION
 * This script handles event filtering, modal functionality, and direct registration buttons
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('Fixed event.js loaded');
    
    // Event data for static demo events
    const events = {
        event1: {
            title: "Tech Innovation Summit",
            category: "Tech",
            date: "May 15, 2025",
            location: "RTC Main Hall",
            time: "09:00 AM - 05:00 PM",
            price: "$100",
            description: "Join industry leaders for inspiring talks on emerging technologies and innovations that are shaping our future. This summit brings together entrepreneurs, technologists, and innovators to explore cutting-edge developments across AI, blockchain, IoT, and more. Network with peers, participate in hands-on demonstrations, and gain insights from keynote speakers at the forefront of technological advancement."
        },
        event2: {
            title: "UI/UX Design Workshop",
            category: "Workshop",
            date: "May 22, 2025",
            location: "Creative Lab",
            time: "10:00 AM - 03:00 PM",
            price: "$90",
            description: "A hands-on workshop to master user experience design principles with expert guidance and practical exercises. Perfect for designers looking to enhance their skills or developers wanting to understand the fundamentals of creating user-friendly interfaces. Learn about user research, wireframing, prototyping, and usability testing through interactive sessions and real-world projects."
        },
        event3: {
            title: "Annual RTC Conference",
            category: "Conference",
            date: "June 05, 2025",
            location: "RTC Conference Center",
            time: "12:00 PM - 4:00 PM",
            price: "$60",
            description: "RTC (Rewriting The Code) Annual Conference is our flagship event, bringing together members of our community to share knowledge, celebrate achievements, and inspire future innovation. Featuring keynote speakers, panel discussions, and networking opportunities, this conference provides invaluable insights into the latest trends and best practices in coding and technology."
        }
    };
    
    // Mobile menu toggle
    const hamburger = document.querySelector('.hamburger');
    const menu = document.querySelector('.menu');

    if (hamburger && menu) {
        hamburger.addEventListener('click', function() {
            console.log('Hamburger clicked - event.js');
            this.classList.toggle('active');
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

    // Header scroll effect
    const header = document.querySelector('.header');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
    
    // Filter functionality
    const filterTabs = document.querySelectorAll('.filter-tab');
    const eventCards = document.querySelectorAll('.event-card');
    
    // Modal elements
    const eventModal = document.getElementById('eventModal');
    const modalOverlay = document.querySelector('.modal-overlay');
    const modalClose = document.querySelector('.modal-close');
    
    // Filter events when tabs are clicked
    if (filterTabs.length > 0) {
        // For client-side filtering without page reload
        filterTabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                // Only apply for click events, not form submissions
                if (!this.type || this.type !== 'submit') {
                    e.preventDefault();
                    
                    // Remove active class from all buttons
                    filterTabs.forEach(b => b.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Get filter value
                    const filterValue = this.getAttribute('data-filter');
                    
                    // Show/hide events based on filter
                    eventCards.forEach(card => {
                        if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                            card.style.display = 'flex';
                            // Add animation
                            card.classList.add('fade-in');
                            setTimeout(() => {
                                card.classList.remove('fade-in');
                            }, 500);
                        } else {
                            card.style.display = 'none';
                        }
                    });
                }
            });
        });
    }
    
    // Modal functionality
    function openModal(eventId) {
        if (!eventModal) return false;
        
        // Get event data
        const event = events[eventId];
        
        if (!event) {
            // For database events, let the link work normally
            return false;
        }
        
        // Populate modal with event data
        document.getElementById('modalCategory').textContent = event.category;
        document.getElementById('modalCategory').className = 'modal-category ' + event.category.toLowerCase();
        document.getElementById('modalTitle').textContent = event.title;
        document.getElementById('modalDate').textContent = event.date;
        document.getElementById('modalLocation').textContent = event.location;
        document.getElementById('modalTime').textContent = event.time;
        document.getElementById('modalPrice').textContent = event.price;
        document.getElementById('modalDescription').textContent = event.description;
        
        // Set register button link
        const registerBtn = document.getElementById('modalRegisterBtn');
        if (registerBtn) {
            registerBtn.href = `event_registration.php?event=${eventId}`;
        }
        
        // Display modal
        eventModal.style.display = 'flex';
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
        
        // Activate modal with animation
        setTimeout(() => {
            eventModal.classList.add('active');
        }, 10);
        
        return true; // Return true to indicate we handled the event
    }
    
    // Close modal function
    function closeModal() {
        if (!eventModal) return;
        
        eventModal.classList.remove('active');
        
        setTimeout(() => {
            eventModal.style.display = 'none';
            document.body.style.overflow = 'auto'; // Re-enable scrolling
        }, 300);
    }
    
    // Get all detail buttons and set up event handlers
    const detailsBtns = document.querySelectorAll('.details-btn');
    
    if (detailsBtns.length) {
        detailsBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                const eventId = this.getAttribute('data-event-id');
                
                // Check if this is a static demo event (strings that start with "event")
                if (typeof eventId === 'string' && eventId.startsWith('event')) {
                    e.preventDefault();
                    openModal(eventId);
                }
                // All other events (database events with numeric IDs) will work normally
            });
        });
    }
    
    // Close modal with close button
    if (modalClose) {
        modalClose.addEventListener('click', closeModal);
    }
    
    // Close modal when clicking on overlay
    if (modalOverlay) {
        modalOverlay.addEventListener('click', closeModal);
    }
    
    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && eventModal && eventModal.classList.contains('active')) {
            closeModal();
        }
    });
    
    // Add direct register buttons to event cards
    function addDirectRegisterButtons() {
        const eventCards = document.querySelectorAll('.event-card');
        
        eventCards.forEach(card => {
            const cardFooter = card.querySelector('.card-footer');
            const detailsBtn = card.querySelector('.details-btn');
            
            if (cardFooter && detailsBtn && !cardFooter.querySelector('.register-direct-btn')) {
                const eventId = detailsBtn.getAttribute('data-event-id');
                
                // Only add button if it doesn't already exist and user is logged in
                // This check would be better handled in PHP, but we're adding a fallback
                const isLoggedIn = document.body.classList.contains('logged-in');
                
                if (isLoggedIn) {
                    const directRegisterBtn = document.createElement('a');
                    directRegisterBtn.className = 'register-direct-btn';
                    directRegisterBtn.textContent = 'Register';
                    
                    // For static demo events
                    if (eventId && eventId.startsWith('event')) {
                        directRegisterBtn.href = `event_registration.php?event=${eventId}`;
                    } 
                    // For database events
                    else if (eventId) {
                        directRegisterBtn.href = `event_registration.php?id=${eventId}`;
                    }
                    
                    cardFooter.appendChild(directRegisterBtn);
                }
            }
        });
    }
    
    // Call the function to add register buttons
    addDirectRegisterButtons();
    
    // Debug logging to help identify issues
    console.log('Event.js fixed version loaded');
    console.log('Details buttons found:', detailsBtns.length);
    detailsBtns.forEach((btn, index) => {
        console.log(`Button ${index} event ID:`, btn.getAttribute('data-event-id'));
        console.log(`Button ${index} href:`, btn.getAttribute('href'));
    });
});