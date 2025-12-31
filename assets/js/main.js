// Modern Rastanman University SMS JavaScript - Simplified
document.addEventListener('DOMContentLoaded', function() {
    // Initialize the application
    initializeApp();
});

function initializeApp() {
    // Demo card functionality
    initializeDemoCards();
    
    // Input label animations
    initializeInputLabels();
    
    // Password toggle
    initializePasswordToggle();
}

// Demo card click handlers
function initializeDemoCards() {
    const demoCards = document.querySelectorAll('.demo-card');
    demoCards.forEach(card => {
        card.addEventListener('click', function() {
            fillDemoCredentials(this);
        });
    });
}

// Fill demo credentials when demo card is clicked
function fillDemoCredentials(card) {
    const username = document.getElementById('username');
    const password = document.getElementById('password');
    const role = document.getElementById('role');
    
    if (card.classList.contains('admin')) {
        username.value = 'admin';
        password.value = 'admin123';
        role.value = 'admin';
    } else if (card.classList.contains('teacher')) {
        username.value = 'teacher';
        password.value = 'teacher123';
        role.value = 'teacher';
    } else if (card.classList.contains('student')) {
        username.value = 'student';
        password.value = 'student123';
        role.value = 'student';
    }
    
    // Add visual feedback
    card.style.transform = 'scale(0.95)';
    setTimeout(() => {
        card.style.transform = '';
    }, 150);
    
    // Update label positions
    updateLabelPositions();
}

// Toggle password visibility
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.querySelector('.toggle-password');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    }
}

// Initialize password toggle
function initializePasswordToggle() {
    const toggleIcon = document.querySelector('.toggle-password');
    if (toggleIcon) {
        toggleIcon.addEventListener('click', togglePassword);
    }
}

// Initialize input label animations
function initializeInputLabels() {
    const inputs = document.querySelectorAll('.input-wrapper input, .input-wrapper select');
    inputs.forEach(input => {
        // Check initial values
        if (input.value && input.value !== '') {
            input.classList.add('has-value');
        }
        
        // Add event listeners
        ['input', 'change', 'blur', 'focus'].forEach(event => {
            input.addEventListener(event, function() {
                if (this.value && this.value !== '') {
                    this.classList.add('has-value');
                } else {
                    this.classList.remove('has-value');
                }
                updateLabelPositions();
            });
        });
    });
    
    // Initial label positioning
    updateLabelPositions();
}

// Update label positions based on input values
function updateLabelPositions() {
    const inputs = document.querySelectorAll('.input-wrapper input, .input-wrapper select');
    inputs.forEach(input => {
        const label = input.nextElementSibling;
        if (label && label.tagName === 'LABEL') {
            if (input.value && input.value !== '' && input.value !== input.getAttribute('placeholder')) {
                label.style.top = '-10px';
                label.style.left = '15px';
                label.style.fontSize = '12px';
                label.style.color = '#667eea';
                label.style.background = '#ffffff';
                label.style.padding = '0 8px';
                label.style.fontWeight = '500';
                label.style.zIndex = '3';
            } else if (!input.matches(':focus')) {
                label.style.top = '50%';
                label.style.left = '55px';
                label.style.fontSize = '16px';
                label.style.color = '#666';
                label.style.background = 'transparent';
                label.style.padding = '0';
                label.style.fontWeight = 'normal';
                label.style.zIndex = '1';
            }
        }
    });
}

// Export functions for global use
window.SMS = {
    togglePassword,
    fillDemoCredentials,
    updateLabelPositions
};