// DOM Elements
const authModal = document.querySelector('.auth-modal');
const loginLink = document.querySelector('.login-link');
const registerLink = document.querySelector('.register-link');
const forgotPasswordLink = document.querySelector('.forgot-password-link');
const loginBtnModal = document.querySelector('.login-btn-modal');
const closeBtnModal = document.querySelector('.close-btn-modal');
const profileBox = document.querySelector('.profile-box');
const avatarCircle = document.querySelector('.avatar-circle');
const alertBox = document.querySelector('.alert-box');
const logoutBtn = document.querySelector('.logout-btn');

// Auth modal functionality
if (registerLink) {
    registerLink.addEventListener('click', (e) => {
        e.preventDefault();
        authModal.classList.add('slide');
    });
}

if (loginLink) {
    loginLink.addEventListener('click', (e) => {
        e.preventDefault();
        authModal.classList.remove('slide', 'forgot-password-active');
    });
}

if (forgotPasswordLink) {
    forgotPasswordLink.addEventListener('click', (e) => {
        e.preventDefault();
        authModal.classList.add('forgot-password-active');
    });
}

if (loginBtnModal) {
    loginBtnModal.addEventListener('click', () => {
        authModal.classList.add('show');
        document.body.style.overflow = 'hidden';
    });
}

if (closeBtnModal) {
    closeBtnModal.addEventListener('click', () => {
        authModal.classList.remove('show', 'slide', 'forgot-password-active');
        document.body.style.overflow = 'auto';
    });
}

// Profile dropdown functionality
if (avatarCircle) {
    avatarCircle.addEventListener('click', () => {
        profileBox.classList.toggle('show');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!profileBox.contains(e.target)) {
            profileBox.classList.remove('show');
        }
    });
}

// Logout button functionality
if (logoutBtn) {
    logoutBtn.addEventListener('click', (e) => {
        e.preventDefault();
        
        // Show confirmation dialog
        const confirmLogout = confirm('Are you sure you want to logout?');
        
        if (confirmLogout) {
            // Redirect to logout URL
            window.location.href = logoutBtn.getAttribute('href');
        }
    });
}

// Alert box functionality
if (alertBox) {
    setTimeout(() => alertBox.classList.add('show'), 50);

    setTimeout(() => {
        alertBox.classList.remove('show');
        setTimeout(() => {
            if (alertBox.parentNode) {
                alertBox.parentNode.removeChild(alertBox);
            }
        }, 1000);
    }, 6000);
}

// Close alert on click
if (alertBox) {
    alertBox.addEventListener('click', () => {
        alertBox.classList.remove('show');
        setTimeout(() => {
            if (alertBox.parentNode) {
                alertBox.parentNode.removeChild(alertBox);
            }
        }, 300);
    });
}

// Job search functionality
const searchInput = document.querySelector('.search-bar input');
const searchButton = document.querySelector('.search-bar button');

if (searchButton && searchInput) {
    searchButton.addEventListener('click', () => {
        const searchTerm = searchInput.value.toLowerCase();
        const jobCards = document.querySelectorAll('.job-card');
        
        jobCards.forEach(card => {
            const text = card.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Allow Enter key to trigger search
    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            searchButton.click();
        }
    });
}

// View job details functionality
const viewDetailsButtons = document.querySelectorAll('.view-details');
viewDetailsButtons.forEach(button => {
    button.addEventListener('click', function() {
        const jobCard = this.closest('.job-card');
        const description = jobCard.querySelector('.job-description p');
        
        if (description.style.webkitLineClamp) {
            description.style.webkitLineClamp = 'unset';
            this.textContent = 'Show Less';
        } else {
            description.style.webkitLineClamp = '3';
            this.textContent = 'View Details';
        }
    });
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Close modal when clicking outside
document.addEventListener('click', (e) => {
    if (authModal.classList.contains('show') && e.target === authModal) {
        authModal.classList.remove('show', 'slide', 'forgot-password-active');
        document.body.style.overflow = 'auto';
    }
});

// Escape key to close modal
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && authModal.classList.contains('show')) {
        authModal.classList.remove('show', 'slide', 'forgot-password-active');
        document.body.style.overflow = 'auto';
    }
});

// Enhanced logout functionality with loading state
function enhanceLogoutButton() {
    const logoutButtons = document.querySelectorAll('.logout-btn');
    
    logoutButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Create a custom confirmation modal
            const confirmModal = document.createElement('div');
            confirmModal.className = 'custom-modal';
            confirmModal.innerHTML = `
                <div class="modal-content">
                    <h3>Confirm Logout</h3>
                    <p>Are you sure you want to logout?</p>
                    <div class="modal-buttons">
                        <button class="btn-secondary cancel-btn">Cancel</button>
                        <button class="btn-primary confirm-logout-btn">Logout</button>
                    </div>
                </div>
            `;
            
            // Add styles for the modal
            const modalStyles = `
                .custom-modal {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0,0,0,0.5);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    z-index: 1000;
                }
                .custom-modal .modal-content {
                    background: white;
                    padding: 2rem;
                    border-radius: 10px;
                    text-align: center;
                    max-width: 400px;
                    width: 90%;
                }
                .custom-modal h3 {
                    margin-bottom: 1rem;
                    color: var(--dark);
                }
                .custom-modal p {
                    margin-bottom: 2rem;
                    color: var(--secondary);
                }
                .modal-buttons {
                    display: flex;
                    gap: 1rem;
                    justify-content: center;
                }
            `;
            
            // Add styles if not already added
            if (!document.querySelector('#modal-styles')) {
                const styleElement = document.createElement('style');
                styleElement.id = 'modal-styles';
                styleElement.textContent = modalStyles;
                document.head.appendChild(styleElement);
            }
            
            document.body.appendChild(confirmModal);
            
            // Handle button clicks
            confirmModal.querySelector('.cancel-btn').addEventListener('click', () => {
                document.body.removeChild(confirmModal);
            });
            
            confirmModal.querySelector('.confirm-logout-btn').addEventListener('click', () => {
                // Show loading state
                const logoutBtn = confirmModal.querySelector('.confirm-logout-btn');
                logoutBtn.textContent = 'Logging out...';
                logoutBtn.disabled = true;
                
                // Redirect to logout URL
                setTimeout(() => {
                    window.location.href = button.getAttribute('href');
                }, 1000);
            });
            
            // Close modal when clicking outside
            confirmModal.addEventListener('click', (e) => {
                if (e.target === confirmModal) {
                    document.body.removeChild(confirmModal);
                }
            });
        });
    });
}

// Application modal functionality for job applications
function initApplicationModals() {
    const applyButtons = document.querySelectorAll('.apply-btn');
    const cancelButtons = document.querySelectorAll('.cancel-btn');
    
    applyButtons.forEach(button => {
        button.addEventListener('click', function() {
            const jobId = this.getAttribute('data-job-id');
            const modal = document.getElementById(`modal-${jobId}`);
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        });
    });
    
    cancelButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modal = this.closest('.application-modal');
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
    });
    
    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('application-modal')) {
            e.target.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });
}

// Auto-hide dropdown when user interacts with page
document.addEventListener('scroll', () => {
    if (profileBox && profileBox.classList.contains('show')) {
        profileBox.classList.remove('show');
    }
});

// Auto-close modal if user is logged in and modal is open
function checkAndCloseModal() {
    const authModal = document.querySelector('.auth-modal');
    const userAuth = document.querySelector('.user-auth');
    
    // If user is logged in (login button is hidden) and modal is open, close it
    if (authModal && userAuth) {
        const loginButton = userAuth.querySelector('.login-btn-modal');
        if (!loginButton && authModal.classList.contains('show')) {
            authModal.classList.remove('show', 'slide', 'forgot-password-active');
            document.body.style.overflow = 'auto';
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    enhanceLogoutButton();
    initApplicationModals();
    checkAndCloseModal();
    
    // Add active state to current page navigation
    const currentPage = window.location.search.includes('page=') 
        ? new URLSearchParams(window.location.search).get('page')
        : 'home';
    
    const navLinks = document.querySelectorAll('nav a');
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href.includes(`page=${currentPage}`)) {
            link.classList.add('active');
        }
    });
    
    // Also check after a short delay to ensure everything is loaded
    setTimeout(checkAndCloseModal, 100);
});

// Additional safety check: Close modal if user navigates while it's open
window.addEventListener('popstate', function() {
    const authModal = document.querySelector('.auth-modal');
    if (authModal && authModal.classList.contains('show')) {
        authModal.classList.remove('show', 'slide', 'forgot-password-active');
        document.body.style.overflow = 'auto';
    }
});

// Password strength indicator
function initPasswordStrength() {
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    
    passwordInputs.forEach(input => {
        input.addEventListener('input', function() {
            const password = this.value;
            const requirements = document.querySelector('.password-requirements');
            
            if (requirements) {
                const hasUpperCase = /[A-Z]/.test(password);
                const hasLowerCase = /[a-z]/.test(password);
                const hasNumbers = /\d/.test(password);
                const hasSpecialChar = /[@$!%*?&]/.test(password);
                const hasMinLength = password.length >= 8;
                
                const allValid = hasUpperCase && hasLowerCase && hasNumbers && hasSpecialChar && hasMinLength;
                
                if (allValid) {
                    requirements.style.color = '#10b981';
                } else {
                    requirements.style.color = '#ef4444';
                }
            }
        });
    });
}

// Initialize password strength checking
initPasswordStrength();