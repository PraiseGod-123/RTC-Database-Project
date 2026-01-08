/**
 * Common authentication management for header
 */
document.addEventListener('DOMContentLoaded', function() {
    // Get register button and header content
    const registerBtn = document.querySelector('.register-btn');
    const headerContent = document.querySelector('.header-content');
    
    if (!headerContent) return;
    
    // Check if user is logged in
    const currentUser = JSON.parse(localStorage.getItem('rtcCurrentUser'));
    
    if (currentUser) {
        // User is logged in
        
        // Replace register button with profile link if it exists
        if (registerBtn) {
            // Create profile link
            const profileLink = document.createElement('a');
            profileLink.href = 'user-profile.html';
            profileLink.className = 'profile-link';
            
            // Set default profile image
            let imgSrc = '/api/placeholder/32/32';
            
            // Only use stored image if it exists and is not empty
            if (currentUser.profilePicture && currentUser.profilePicture.length > 10) {
                imgSrc = currentUser.profilePicture;
            }
            
            // Build profile link HTML
            profileLink.innerHTML = `
                <img src="${imgSrc}" alt="" class="profile-img" onerror="this.src='/api/placeholder/32/32';">
                <span>Hello ${currentUser.firstName}</span>
            `;
            
            // Replace register button with profile link
            registerBtn.parentNode.replaceChild(profileLink, registerBtn);
        }
    } else {
        // User is not logged in
        if (registerBtn) {
            registerBtn.addEventListener('click', function(e) {
                e.preventDefault();
                window.location.href = 'signUp.html';
            });
        }
    }
});