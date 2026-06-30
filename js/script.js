// Main JavaScript for LifeFlow Blood Bank website

document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileNav = document.getElementById('mobile-nav');
    
    if (mobileMenuBtn && mobileNav) {
        mobileMenuBtn.addEventListener('click', function() {
            if (mobileNav.style.display === 'block') {
                mobileNav.style.display = 'none';
            } else {
                mobileNav.style.display = 'block';
            }
        });
    }
    
    // Header scroll effect
    const header = document.querySelector('.header');
    
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 10) {
                header.style.padding = '0.5rem 0';
                header.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
            } else {
                header.style.padding = '1rem 0';
                header.style.boxShadow = '0 2px 4px rgba(0, 0, 0, 0.1)';
            }
        });
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80, // Adjust for header height
                    behavior: 'smooth'
                });
                
                // Close mobile menu if open
                if (mobileNav && mobileNav.style.display === 'block') {
                    mobileNav.style.display = 'none';
                }
            }
        });
    });
    
    // Form validation
    const validateForm = (formId) => {
        const form = document.getElementById(formId);
        
        if (!form) return;
        
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const errorMessages = [];
            
            // Get all required fields
            const requiredFields = form.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                // Clear previous error message
                const errorElement = field.nextElementSibling;
                if (errorElement && errorElement.classList.contains('form-error')) {
                    errorElement.remove();
                }
                
                if (!field.value.trim()) {
                    isValid = false;
                    
                    // Add error message
                    const errorMsg = document.createElement('div');
                    errorMsg.classList.add('form-error');
                    errorMsg.textContent = 'This field is required';
                    field.parentNode.insertBefore(errorMsg, field.nextSibling);
                    
                    errorMessages.push(`${field.name || 'Field'} is required`);
                }
                
                // Email validation
                if (field.type === 'email' && field.value.trim()) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(field.value.trim())) {
                        isValid = false;
                        
                        // Add error message
                        const errorMsg = document.createElement('div');
                        errorMsg.classList.add('form-error');
                        errorMsg.textContent = 'Please enter a valid email address';
                        field.parentNode.insertBefore(errorMsg, field.nextSibling);
                        
                        errorMessages.push('Please enter a valid email address');
                    }
                }
                
                // Phone validation
                if (field.name === 'phone' && field.value.trim()) {
                    const phoneRegex = /^\d{10,15}$/;
                    if (!phoneRegex.test(field.value.replace(/\D/g, ''))) {
                        isValid = false;
                        
                        // Add error message
                        const errorMsg = document.createElement('div');
                        errorMsg.classList.add('form-error');
                        errorMsg.textContent = 'Please enter a valid phone number';
                        field.parentNode.insertBefore(errorMsg, field.nextSibling);
                        
                        errorMessages.push('Please enter a valid phone number');
                    }
                }
            });
            
            // Check for checkboxes (like verify)
            const verifyCheckbox = form.querySelector('input[name="verify"]');
            if (verifyCheckbox && !verifyCheckbox.checked) {
                isValid = false;
                
                // Add error message
                const checkboxParent = verifyCheckbox.closest('.form-check');
                if (checkboxParent) {
                    const errorMsg = document.createElement('div');
                    errorMsg.classList.add('form-error');
                    errorMsg.textContent = 'You must verify this information';
                    checkboxParent.appendChild(errorMsg);
                }
                
                errorMessages.push('Verification is required');
            }
            
            if (!isValid) {
                e.preventDefault();
                
                // Show alert message at the top of the form
                const alertElement = document.createElement('div');
                alertElement.classList.add('alert', 'alert-danger');
                alertElement.textContent = 'Please fix the errors in the form';
                form.prepend(alertElement);
                
                // Scroll to the top of the form
                form.scrollIntoView({behavior: 'smooth'});
                
                // Remove alert after 5 seconds
                setTimeout(() => {
                    alertElement.remove();
                }, 5000);
            }
        });
    };
    
    // Validate forms
    validateForm('appointment-form');
    validateForm('blood-request-form');
    validateForm('contact-form');
    
    // Format date display
    document.querySelectorAll('.format-date').forEach(element => {
        const dateStr = element.textContent.trim();
        if (dateStr) {
            try {
                const date = new Date(dateStr);
                element.textContent = date.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            } catch (e) {
                console.error('Error formatting date:', e);
            }
        }
    });
    
    // Blood Inventory Status Formatting
    document.querySelectorAll('.blood-status').forEach(element => {
        const status = element.textContent.trim().toLowerCase();
        element.classList.remove('bg-red-100', 'bg-yellow-100', 'bg-green-100');
        
        switch (status) {
            case 'low':
                element.classList.add('bg-red-100');
                break;
            case 'moderate':
                element.classList.add('bg-yellow-100');
                break;
            case 'good':
                element.classList.add('bg-green-100');
                break;
            default:
                element.classList.add('bg-gray-100');
        }
    });
});