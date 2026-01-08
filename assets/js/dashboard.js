/**
 * RTC Dashboard JavaScript
 * This script provides functionality for both student and mentor dashboards
 */
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const hamburger = document.querySelector('.hamburger');
    const menu = document.querySelector('.menu');
    const sidebar = document.querySelector('.dashboard-sidebar');

    if (hamburger) {
        hamburger.addEventListener('click', function() {
            this.classList.toggle('active');
            menu?.classList.toggle('active');
            sidebar?.classList.toggle('active');
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (menu && menu.classList.contains('active') && 
            !e.target.closest('.menu') && 
            !e.target.closest('.hamburger')) {
            menu.classList.remove('active');
            hamburger?.classList.remove('active');
        }
        
        if (sidebar && sidebar.classList.contains('active') && 
            !e.target.closest('.dashboard-sidebar') && 
            !e.target.closest('.hamburger')) {
            sidebar.classList.remove('active');
            hamburger?.classList.remove('active');
        }
    });

    // Header scroll effect
    const header = document.querySelector('.header');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header?.classList.add('scrolled');
        } else {
            header?.classList.remove('scrolled');
        }
    });
    
    // Sidebar menu item active state
    const sidebarItems = document.querySelectorAll('.sidebar-item');
    
    sidebarItems.forEach(item => {
        item.addEventListener('click', function(e) {
            // Only for hash links - keep page navigation working normally
            if (this.getAttribute('href').startsWith('#')) {
                e.preventDefault();
                
                // Remove active class from all items
                sidebarItems.forEach(i => i.classList.remove('active'));
                
                // Add active class to clicked item
                this.classList.add('active');
                
                // If it's a section link, scroll to that section
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    // Scroll to the section with offset for fixed header
                    const headerHeight = document.querySelector('.header')?.offsetHeight || 0;
                    const yOffset = -headerHeight - 20; // 20px extra padding
                    const y = targetElement.getBoundingClientRect().top + window.pageYOffset + yOffset;
                    
                    window.scrollTo({top: y, behavior: 'smooth'});
                }
            }
        });
    });
    
    // Handle "Schedule Meeting" button clicks
    const scheduleButtons = document.querySelectorAll('.btn-schedule');
    
    scheduleButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Show meeting scheduling modal or redirect to scheduling page
            alert('Meeting scheduling functionality will be implemented here.');
            // In a real implementation, you would show a modal or redirect to a scheduling page
        });
    });
    
    // Handle "Join Meeting" button clicks
    const joinButtons = document.querySelectorAll('.btn-outline');
    
    joinButtons.forEach(button => {
        if (button.textContent.trim() === 'Join Meeting') {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                // In a real implementation, you would redirect to the meeting URL or launch a meeting
                alert('Meeting joining functionality will be implemented here.');
            });
        }
    });
    
    // Smooth scrolling for all hash links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            if (this.getAttribute('href') !== '#') {
                e.preventDefault();
                
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    // Scroll to the section with offset for fixed header
                    const headerHeight = document.querySelector('.header')?.offsetHeight || 0;
                    const yOffset = -headerHeight - 20; // 20px extra padding
                    const y = targetElement.getBoundingClientRect().top + window.pageYOffset + yOffset;
                    
                    window.scrollTo({top: y, behavior: 'smooth'});
                }
            }
        });
    });
    
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    if (alerts.length > 0) {
        setTimeout(() => {
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                alert.style.transition = 'all 0.5s ease';
                
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 500);
            });
        }, 5000);
    }
    
    // Form validation for meeting scheduling
    const meetingForm = document.getElementById('scheduleForm');
    if (meetingForm) {
        meetingForm.addEventListener('submit', function(e) {
            const meetingTitle = document.getElementById('meetingTitle');
            const meetingDate = document.getElementById('meetingDate');
            const meetingTime = document.getElementById('meetingTime');
            
            if (!meetingTitle.value.trim()) {
                e.preventDefault();
                meetingTitle.classList.add('error');
            } else {
                meetingTitle.classList.remove('error');
            }
            
            if (!meetingDate.value) {
                e.preventDefault();
                meetingDate.classList.add('error');
            } else {
                meetingDate.classList.remove('error');
            }
            
            if (!meetingTime.value) {
                e.preventDefault();
                meetingTime.classList.add('error');
            } else {
                meetingTime.classList.remove('error');
            }
        });
    }
    
    // Confirmation for ending mentorship relationships
    const endButtons = document.querySelectorAll('.remove-mentor-btn, .btn-remove');
    endButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to end this mentorship relationship? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
    
    // Initialize any charts on the dashboard
    initializeDashboardCharts();
});

/**
 * Initialize dashboard charts using simple canvas drawing
 * This is a fallback for environments where Chart.js is not available
 */
function initializeDashboardCharts() {
    // Simple progress bars are already handled with CSS
    // This function can be expanded to add more charts if needed
    
    // If you have Chart.js or other charting libraries available, you can use them here
    if (typeof Chart !== 'undefined') {
        // Chart.js implementation would go here
        console.log('Chart.js is available for more advanced charts');
    }
}

// Handle modal functionality
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'flex';
        setTimeout(() => {
            modal.classList.add('active');
        }, 10);
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }, 300);
    }
}