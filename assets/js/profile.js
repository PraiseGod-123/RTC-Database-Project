document.addEventListener('DOMContentLoaded', function() {
    // Tab navigation
    const navItems = document.querySelectorAll('.nav-item[data-tab]');
    const tabContents = document.querySelectorAll('.profile-tab');

    navItems.forEach(item => {
        item.addEventListener('click', function() {
            // Remove active class from all tabs
            navItems.forEach(tab => tab.classList.remove('active'));
            tabContents.forEach(tab => tab.classList.remove('active'));
            
            // Add active class to clicked tab
            this.classList.add('active');
            const tabId = this.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');
        });
    });

    // Edit toggle switch
    const editToggle = document.getElementById('editToggle');
    const formFields = document.querySelectorAll('#personalInfoForm input, #personalInfoForm textarea');
    const saveBtn = document.getElementById('savePersonalInfo');

    if (editToggle) {
        editToggle.addEventListener('change', function() {
            formFields.forEach(field => {
                field.disabled = !this.checked;
            });
            saveBtn.disabled = !this.checked;
        });
    }

    // Profile image upload
    const profileAvatar = document.querySelector('.profile-avatar');
    const profileImageInput = document.getElementById('profileImageInput');
    
    if (profileAvatar && profileImageInput) {
        profileAvatar.addEventListener('click', function() {
            profileImageInput.click();
        });
        
        profileImageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profilePicture').src = e.target.result;
                    // Add uploading animation class
                    profileAvatar.classList.add('uploading');
                };
                reader.readAsDataURL(this.files[0]);
                
                // Auto-submit form for immediate upload
                document.getElementById('imageUploadForm').submit();
            }
        });
    }

    // Form validation
    const personalInfoForm = document.getElementById('personalInfoForm');
    if (personalInfoForm) {
        personalInfoForm.addEventListener('submit', function(e) {
            const firstName = document.getElementById('firstName').value.trim();
            const lastName = document.getElementById('lastName').value.trim();
            const email = document.getElementById('email').value.trim();
            
            if (!firstName || !lastName || !email) {
                e.preventDefault();
                alert('Please fill in all required fields');
                return false;
            }
            
            // Basic email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address');
                return false;
            }
            
            // Form will submit if validation passes
            return true;
        });
    }
    
    // Password form validation
    const passwordForm = document.getElementById('passwordForm');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (!currentPassword || !newPassword || !confirmPassword) {
                e.preventDefault();
                alert('Please fill in all password fields');
                return false;
            }
            
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                alert('New passwords do not match');
                return false;
            }
            
            if (newPassword.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long');
                return false;
            }
            
            // Check for uppercase, number, and special character
            const uppercaseRegex = /[A-Z]/;
            const numberRegex = /[0-9]/;
            const specialCharRegex = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/;
            
            if (!uppercaseRegex.test(newPassword)) {
                e.preventDefault();
                alert('Password must contain at least one uppercase letter');
                return false;
            }
            
            if (!numberRegex.test(newPassword)) {
                e.preventDefault();
                alert('Password must contain at least one number');
                return false;
            }
            
            if (!specialCharRegex.test(newPassword)) {
                e.preventDefault();
                alert('Password must contain at least one special character');
                return false;
            }
            
            // Form will submit if validation passes
            return true;
        });
    }
    
    // Delete account confirmation
    const deleteAccountForm = document.getElementById('deleteAccountForm');
    if (deleteAccountForm) {
        deleteAccountForm.addEventListener('submit', function(e) {
            const confirmed = confirm('Are you sure you want to delete your account? This action cannot be undone.');
            if (!confirmed) {
                e.preventDefault();
                return false;
            }
            return true;
        });
    }

    // Success Modal
    const successModal = document.getElementById('successModal');
    const closeSuccessBtn = document.getElementById('closeSuccessBtn');
    
    // If there's a success message, show the modal
    if (closeSuccessBtn && successModal) {
        closeSuccessBtn.addEventListener('click', function() {
            successModal.classList.remove('active');
        });
    }
    
    // Close modal when clicking outside
    if (successModal) {
        successModal.addEventListener('click', function(e) {
            if (e.target === successModal) {
                successModal.classList.remove('active');
            }
        });
    }
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && successModal && successModal.classList.contains('active')) {
            successModal.classList.remove('active');
        }
    });
});