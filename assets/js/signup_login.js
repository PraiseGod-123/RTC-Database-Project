// File: /rtc/assets/js/signup_login.js
document.addEventListener('DOMContentLoaded', function() {
    console.log("Signup/Login script loaded");

    // Get DOM elements
    const container = document.getElementById('container');
    const registerBtn = document.getElementById('register');
    const loginBtn = document.getElementById('login');
    const signupForm = document.getElementById('signupForm');
    const loginForm = document.getElementById('loginForm');
    
    // Toggle between login and signup forms
    if (registerBtn) {
        registerBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log("Register button clicked");
            if (container) {
                container.classList.add("active");
            }
        });
    } else {
        console.log("Register button not found");
    }
    
    if (loginBtn) {
        loginBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log("Login button clicked");
            if (container) {
                container.classList.remove("active");
            }
        });
    } else {
        console.log("Login button not found");
    }
    
    // Handle signup form submission
    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            console.log("Signup form submission attempted");
            
            // Get form values
            const firstName = signupForm.querySelector('input[name="firstName"]').value.trim();
            const lastName = signupForm.querySelector('input[name="lastName"]').value.trim();
            const email = signupForm.querySelector('input[name="email"]').value.trim();
            const password = signupForm.querySelector('input[name="password"]').value;
            const confirmPassword = signupForm.querySelector('input[name="confirmPassword"]').value;
            
            // Basic validation
            if (!firstName || !lastName || !email) {
                e.preventDefault();
                alert("Please fill in all required fields");
                return false;
            }
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert("Passwords don't match");
                return false;
            }
            
            // If validation passes, the form will submit
            console.log("Signup validation passed, submitting form");
            return true;
        });
    } else {
        console.log("Signup form not found");
    }
    
    // Handle login form submission
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            console.log("Login form submission attempted");
            
            // Get form values
            const email = loginForm.querySelector('input[name="email"]').value.trim();
            const password = loginForm.querySelector('input[name="password"]').value.trim();
            
            // Basic validation
            if (!email || !password) {
                e.preventDefault();
                alert("Please enter both email and password");
                return false;
            }
            
            // If validation passes, the form will submit
            console.log("Login validation passed, submitting form");
            return true;
        });
    } else {
        console.log("Login form not found");
    }
    
    // Check if the container should start in active state
    // This can be determined by URL parameters or a class on the container
    if (container && container.classList.contains("active")) {
        console.log("Container is set to active state on load");
    }
    
    // Additional debugging logs
    console.log("Script initialization complete");
});