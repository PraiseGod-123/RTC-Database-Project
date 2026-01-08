/**
 * RTC Website Header Menu JavaScript
 * This script handles hamburger menu toggle across all pages
 */
document.addEventListener('DOMContentLoaded', function() {
    // Get hamburger and menu elements
    const hamburger = document.querySelector('.hamburger');
    const menu = document.querySelector('.menu');
    
    // Only proceed if both elements exist
    if (hamburger && menu) {
        // Add click event to hamburger button
        hamburger.addEventListener('click', function(e) {
            // Prevent default behavior
            e.preventDefault();
            
            // Toggle active classes
            hamburger.classList.toggle('active');
            menu.classList.toggle('active');
            
            // Log for debugging
            console.log('Hamburger clicked, menu active:', menu.classList.contains('active'));
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            // Check if menu is active and click is outside menu and hamburger
            if (menu.classList.contains('active') && 
                !e.target.closest('.menu') && 
                !e.target.closest('.hamburger')) {
                
                // Remove active classes
                menu.classList.remove('active');
                hamburger.classList.remove('active');
            }
        });
    } else {
        console.warn('Hamburger menu or navigation menu elements not found');
    }
});