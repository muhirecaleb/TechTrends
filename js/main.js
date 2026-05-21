/**
 * TechTrends Ltd - Frontend Javascript
 * Kigali City, Rwanda
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. Client-Side Contact Form Validation ---
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(event) {
            let isValid = true;
            let errors = [];
            
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const subject = document.getElementById('subject');
            const message = document.getElementById('message');
            
            // Name validation
            if (!name.value.trim()) {
                isValid = false;
                errors.push("Full Name is required.");
                highlightField(name, true);
            } else {
                highlightField(name, false);
            }
            
            // Email validation
            if (!email.value.trim()) {
                isValid = false;
                errors.push("Email address is required.");
                highlightField(email, true);
            } else if (!validateEmail(email.value.trim())) {
                isValid = false;
                errors.push("Please enter a valid email address.");
                highlightField(email, true);
            } else {
                highlightField(email, false);
            }
            
            // Subject validation
            if (!subject.value.trim()) {
                isValid = false;
                errors.push("Subject is required.");
                highlightField(subject, true);
            } else {
                highlightField(subject, false);
            }
            
            // Message validation
            if (!message.value.trim()) {
                isValid = false;
                errors.push("Message body cannot be empty.");
                highlightField(message, true);
            } else if (message.value.trim().length < 10) {
                isValid = false;
                errors.push("Message must be at least 10 characters long.");
                highlightField(message, true);
            } else {
                highlightField(message, false);
            }
            
            if (!isValid) {
                event.preventDefault(); // Stop form submission
                displayValidationErrors(errors);
            }
        });
    }
    
    // --- 2. Admin Login Form Validation ---
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(event) {
            let isValid = true;
            let errors = [];
            
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            
            if (!username.value.trim()) {
                isValid = false;
                errors.push("Username is required.");
                highlightField(username, true);
            } else {
                highlightField(username, false);
            }
            
            if (!password.value) {
                isValid = false;
                errors.push("Password is required.");
                highlightField(password, true);
            } else {
                highlightField(password, false);
            }
            
            if (!isValid) {
                event.preventDefault();
                displayValidationErrors(errors);
            }
        });
    }
    
    // --- Helper functions ---
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    function highlightField(field, isError) {
        if (isError) {
            field.style.borderColor = 'var(--danger)';
            field.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.15)';
        } else {
            field.style.borderColor = 'var(--border-color)';
            field.style.boxShadow = 'none';
        }
    }
    
    function displayValidationErrors(errors) {
        // Check if an error alert already exists
        let alertContainer = document.getElementById('js-alert-container');
        if (!alertContainer) {
            alertContainer = document.createElement('div');
            alertContainer.id = 'js-alert-container';
            const mainContent = document.querySelector('.main-content .container');
            if (mainContent) {
                mainContent.insertBefore(alertContainer, mainContent.firstChild);
            } else {
                const body = document.body;
                body.insertBefore(alertContainer, body.firstChild);
            }
        }
        
        let errorHtml = `<div class="alert alert-danger" role="alert">
            <div><strong>Please correct the following errors:</strong>
            <ul style="margin-left: 20px; margin-top: 10px;">`;
            
        errors.forEach(function(error) {
            errorHtml += `<li>${escapeHtml(error)}</li>`;
        });
        
        errorHtml += `</ul></div>
            <span class="close-alert" onclick="this.parentElement.style.display='none';">&times;</span>
        </div>`;
        
        alertContainer.innerHTML = errorHtml;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    function escapeHtml(string) {
        return String(string).replace(/[&<>"']/g, function (s) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            }[s];
        });
    }
    
    // --- 3. Interactive Map (Leaflet API Initialization for Kigali Heights, Kigali City) ---
    const mapElement = document.getElementById('map');
    if (mapElement) {
        // Check if Leaflet library is loaded
        if (typeof L !== 'undefined') {
            const kigaliCoords = [-1.9441, 30.0889]; // Kigali Heights, Kigali City
            
            // Initialize map
            const map = L.map('map').setView(kigaliCoords, 16);
            
            // Add OpenStreetMap tile layer (beautiful, fast, free, open-source)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Custom Marker
            const marker = L.marker(kigaliCoords).addTo(map);
            marker.bindPopup("<b>TechTrends Ltd</b><br>Kigali Heights, Floor 3<br>Kigali City, Rwanda").openPopup();
        }
    }
});
