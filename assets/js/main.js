// Main JavaScript for ItqanValidate

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all functionality
    initScrollToTop();
    initSmoothScrolling();
    initFormValidation();
    initCertificateSearch();
    initAnimations();
});

// Back to Top Button
function initScrollToTop() {
    const backToTopButton = document.getElementById('backToTop');
    
    if (backToTopButton) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.style.display = 'flex';
            } else {
                backToTopButton.style.display = 'none';
            }
        });

        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}

// Smooth Scrolling for anchor links
function initSmoothScrolling() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                const offsetTop = targetElement.offsetTop - 100; // Account for fixed navbar
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// Form Validation
function initFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Certificate validation form
    const validateForm = document.getElementById('validateForm');
    if (validateForm) {
        validateForm.addEventListener('submit', function(e) {
            e.preventDefault();
            validateCertificate();
        });
    }

    // Contact form
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitContactForm();
        });
    }
}

// Certificate Search Functionality
function initCertificateSearch() {
    const searchInput = document.getElementById('certificateSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterCertificates(this.value);
        });
    }
}

function filterCertificates(searchTerm) {
    const certificates = document.querySelectorAll('.certificate-item');
    const categories = document.querySelectorAll('.category-card');
    
    searchTerm = searchTerm.toLowerCase();
    
    certificates.forEach(cert => {
        const text = cert.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            cert.style.display = 'block';
        } else {
            cert.style.display = 'none';
        }
    });
    
    // Hide categories with no visible certificates
    categories.forEach(category => {
        const visibleCerts = category.querySelectorAll('.certificate-item[style="display: block;"], .certificate-item:not([style])');
        if (searchTerm === '' || visibleCerts.length > 0) {
            category.style.display = 'block';
        } else {
            category.style.display = 'none';
        }
    });
}

// Certificate Validation
function validateCertificate() {
    const form = document.getElementById('validateForm');
    const resultDiv = document.getElementById('validationResult');
    const loadingDiv = document.querySelector('.loading');
    
    if (!form || !resultDiv) return;
    
    const formData = new FormData(form);
    
    // Show loading
    if (loadingDiv) {
        loadingDiv.style.display = 'block';
    }
    resultDiv.innerHTML = '';
    
    // Simulate API call (replace with actual validation logic)
    setTimeout(() => {
        if (loadingDiv) {
            loadingDiv.style.display = 'none';
        }
        
        const certificateNumber = formData.get('certificateNumber');
        const studentName = formData.get('studentName');
        
        if (certificateNumber && studentName) {
            // Mock validation result
            const isValid = Math.random() > 0.3; // 70% chance of being valid for demo
            
            if (isValid) {
                resultDiv.innerHTML = `
                    <div class="alert alert-success fade-in">
                        <h5><i class="fas fa-check-circle me-2"></i>Certificate Validated Successfully</h5>
                        <p><strong>Certificate Number:</strong> ${certificateNumber}</p>
                        <p><strong>Student Name:</strong> ${studentName}</p>
                        <p><strong>Status:</strong> Valid and Verified</p>
                        <p><strong>Issue Date:</strong> ${new Date().toLocaleDateString()}</p>
                    </div>
                `;
            } else {
                resultDiv.innerHTML = `
                    <div class="alert alert-danger fade-in">
                        <h5><i class="fas fa-times-circle me-2"></i>Certificate Not Found</h5>
                        <p>The certificate number <strong>${certificateNumber}</strong> could not be validated.</p>
                        <p>Please check the details and try again, or contact us for assistance.</p>
                    </div>
                `;
            }
        }
    }, 2000);
}

// Certificate Request Form Submission
function submitContactForm() {
    const form = document.getElementById('contactForm');
    const resultDiv = document.getElementById('contactResult');
    
    if (!form || !resultDiv) return;
    
    const formData = new FormData(form);
    const certificateType = document.getElementById('certificateType')?.value || 'the requested certificate';
    
    // Show loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing Request...';
    submitBtn.disabled = true;
    
    // Simulate form submission
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        const successMessage = `
            <div class="alert alert-success fade-in">
                <i class="fas fa-certificate me-2"></i>
                <strong>Certificate Request Submitted Successfully!</strong><br>
                Thank you for your interest in <strong>${certificateType}</strong>. Our admissions team will contact you within 24 hours to discuss your requirements, provide course details, and guide you through the enrollment process.
                <hr class="my-2">
                <small class="d-block">
                    <i class="fas fa-info-circle me-1"></i>
                    You'll receive an email confirmation shortly with next steps and important information about your chosen qualification.
                </small>
            </div>
        `;
        
        resultDiv.innerHTML = successMessage;
        
        // Reset form
        form.reset();
        form.classList.remove('was-validated');
        
        // Scroll to success message
        resultDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }, 2000);
}

// Animations on Scroll
function initAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    const animatedElements = document.querySelectorAll('.service-card, .category-card, .stat-item');
    animatedElements.forEach(el => {
        observer.observe(el);
    });
}

// Stats Counter Animation
function animateStats() {
    const stats = document.querySelectorAll('.stat-number');
    
    stats.forEach(stat => {
        const target = parseInt(stat.getAttribute('data-target'));
        const increment = target / 100;
        let current = 0;
        
        const updateCounter = () => {
            if (current < target) {
                current += increment;
                stat.textContent = Math.ceil(current);
                setTimeout(updateCounter, 20);
            } else {
                stat.textContent = target;
            }
        };
        
        updateCounter();
    });
}

// Certificate Filter by Category
function filterByCategory(category) {
    const allCards = document.querySelectorAll('.category-card');
    
    if (category === 'all') {
        allCards.forEach(card => card.style.display = 'block');
    } else {
        allCards.forEach(card => {
            if (card.getAttribute('data-category') === category) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    // Update active filter button
    const filterButtons = document.querySelectorAll('.filter-btn');
    filterButtons.forEach(btn => btn.classList.remove('active'));
    document.querySelector(`[data-filter="${category}"]`).classList.add('active');
}

// Mobile Menu Handler
function toggleMobileMenu() {
    const navbarCollapse = document.querySelector('.navbar-collapse');
    navbarCollapse.classList.toggle('show');
}

// Utility Functions
function showToast(message, type = 'success') {
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    toast.addEventListener('hidden.bs.toast', () => {
        toast.remove();
    });
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    document.body.appendChild(container);
    return container;
}

// Export functions for use in other scripts
window.ItqanValidate = {
    validateCertificate,
    submitContactForm,
    filterCertificates,
    filterByCategory,
    showToast,
    animateStats
};