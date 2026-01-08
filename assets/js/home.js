// Wait for page to load
document.addEventListener('DOMContentLoaded', function() {
    // Get hamburger and menu elements
    const hamburger = document.querySelector('.hamburger');
    const menu = document.querySelector('.menu');
    
    // Add click event to hamburger
    if (hamburger && menu) {
        hamburger.addEventListener('click', function() {
            // Toggle active classes
            console.log('Hamburger clicked - home.js');
            this.classList.toggle('active');
            menu.classList.toggle('active');
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (menu && menu.classList.contains('active') && 
            !e.target.closest('.menu') && 
            !e.target.closest('.hamburger')) {
            menu.classList.remove('active');
            hamburger.classList.remove('active');
        }
    });

    // Create animated dots background for hero section on home page
    const dotsContainer = document.getElementById('dots-container');
    if (dotsContainer) {
        // Create animated background dots
        for (let i = 0; i < 80; i++) {
            const dot = document.createElement('div');
            dot.classList.add('dot');

            // Random position
            const x = Math.floor(Math.random() * 100);
            const y = Math.floor(Math.random() * 100);

            dot.style.left = `${x}%`;
            dot.style.top = `${y}%`;

            // Add random animation
            const animationDuration = 15 + Math.random() * 30;
            dot.style.animation = `pulse ${animationDuration}s infinite alternate`;

            dotsContainer.appendChild(dot);
        }
    }
});

