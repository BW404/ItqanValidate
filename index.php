<?php
$page_title = "Professional Certificate Provider";
$page_description = "ItqanValidate provides recognized professional certificates and qualifications across Community & Health Services, Hospitality, Business and Construction industries.";
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1>Get <span class="highlight">Certified</span> with Confidence</h1>
                        <p>Advance your career with recognized professional qualifications. ItqanValidate provides accredited certificates across multiple industries including Community Services, Hospitality, Business, and Construction.</p>
                        <div class="hero-buttons">
                            <a href="pages/enroll.php" class="btn btn-primary">
                                <i class="fas fa-graduation-cap me-2"></i>Get Certified
                            </a>
                            <a href="pages/all-certificates.php" class="btn btn-outline-primary">
                                <i class="fas fa-list me-2"></i>Browse Courses
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <img src="assets/images/hero-certificate.svg" alt="Certificate Validation" class="img-fluid" style="max-height: 400px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>Professional training and certification services designed to advance your career</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4>Professional Training</h4>
                        <p>Comprehensive training programs designed to help you gain recognized qualifications across multiple industries.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h4>Recognized Certificates</h4>
                        <p>All our certificates are nationally recognized and meet Australian industry standards for professional qualifications.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Expert Support</h4>
                        <p>Experienced trainers and assessors provide personalized support throughout your certification journey.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Certificate Categories -->
    <section class="categories-section">
        <div class="container">
            <div class="section-title">
                <h2>Certificate Categories</h2>
                <p>Explore our comprehensive range of certified qualifications</p>
            </div>
            
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="category-card" data-category="community-health">
                        <h3 class="category-title">
                            <i class="fas fa-heart"></i>
                            Community & Health Services
                        </h3>
                        <ul class="certificate-list">
                            <li>
                                <button class="certificate-link btn-link get-certificate-btn" data-code="CHC33021" data-title="Certificate III in Individual Support">Certificate III in Individual Support</button>
                                <span class="certificate-code">CHC33021</span>
                            </li>
                            <li>
                                <button class="certificate-link btn-link get-certificate-btn" data-code="CHC43015" data-title="Certificate IV in Ageing Support">Certificate IV in Ageing Support</button>
                                <span class="certificate-code">CHC43015</span>
                            </li>
                            <li>
                                <button class="certificate-link btn-link get-certificate-btn" data-code="CHC43121" data-title="Certificate IV in Disability Support">Certificate IV in Disability Support</button>
                                <span class="certificate-code">CHC43121</span>
                            </li>
                            <li>
                                <button class="certificate-link btn-link get-certificate-btn" data-code="CHC30121" data-title="Certificate III in Early Childhood Education and Care">Certificate III in Early Childhood Education and Care</button>
                                <span class="certificate-code">CHC30121</span>
                            </li>
                            <li>
                                <a href="pages/all-certificates.php#community-health" class="certificate-link text-primary">View all Community & Health certificates →</a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="category-card" data-category="hospitality">
                        <h3 class="category-title">
                            <i class="fas fa-utensils"></i>
                            Hospitality & Cookery
                        </h3>
                        <ul class="certificate-list">
                            <li>
                                <button class="certificate-link btn-link get-certificate-btn" data-code="SIT30821" data-title="Certificate III in Commercial Cookery">Certificate III in Commercial Cookery</button>
                                <span class="certificate-code">SIT30821</span>
                            </li>
                            <li>
                                <button class="certificate-link btn-link get-certificate-btn" data-code="SIT40521" data-title="Certificate IV in Kitchen Management">Certificate IV in Kitchen Management</button>
                                <span class="certificate-code">SIT40521</span>
                            </li>
                            <li>
                                <button class="certificate-link btn-link get-certificate-btn" data-code="SIT20322" data-title="Certificate II in Hospitality">Certificate II in Hospitality</button>
                                <span class="certificate-code">SIT20322</span>
                            </li>
                            <li>
                                <button class="certificate-link btn-link get-certificate-btn" data-code="SIT50416" data-title="Diploma of Hospitality Management">Diploma of Hospitality Management</button>
                                <span class="certificate-code">SIT50416</span>
                            </li>
                            <li>
                                <a href="pages/all-certificates.php#hospitality" class="certificate-link text-primary">View all Hospitality certificates →</a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="category-card" data-category="business">
                        <h3 class="category-title">
                            <i class="fas fa-briefcase"></i>
                            Business & Management
                        </h3>
                        <ul class="certificate-list">
                            <li>
                                <button class="certificate-link btn-link get-certificate-btn" data-code="BSB50120" data-title="Diploma of Business">Diploma of Business</button>
                                <span class="certificate-code">BSB50120</span>
                            </li>
                            <li>
                                <button class="certificate-link btn-link get-certificate-btn" data-code="BSB60420" data-title="Advanced Diploma of Leadership and Management">Advanced Diploma of Leadership and Management</button>
                                <span class="certificate-code">BSB60420</span>
                            </li>
                            <li>
                                <a href="pages/all-certificates.php#business" class="certificate-link text-primary">View all Business certificates →</a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-6 mb-4">
                    <div class="category-card" data-category="construction">
                        <h3 class="category-title">
                            <i class="fas fa-hard-hat"></i>
                            Construction & Safety
                        </h3>
                        <ul class="certificate-list">
                            <li>
                                <button class="certificate-link btn-link get-certificate-btn" data-code="CPC40120" data-title="Certificate IV in Building and Construction">Certificate IV in Building and Construction</button>
                                <span class="certificate-code">CPC40120</span>
                            </li>
                            <li>
                                <button class="certificate-link btn-link get-certificate-btn" data-code="BSB41419" data-title="Certificate IV in Work Health and Safety">Certificate IV in Work Health and Safety</button>
                                <span class="certificate-code">BSB41419</span>
                            </li>
                            <li>
                                <a href="pages/all-certificates.php#construction" class="certificate-link text-primary">View all Construction certificates →</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <span class="stat-number" data-target="1200">0</span>
                        <div class="stat-label">Students Certified</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <span class="stat-number" data-target="20">0</span>
                        <div class="stat-label">Qualification Programs</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <span class="stat-number" data-target="5">0</span>
                        <div class="stat-label">Industry Sectors</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <span class="stat-number" data-target="95">0</span>
                        <div class="stat-label">Success Rate (%)</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Enrollment Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-5">
                        <h2>Request Certificate Information</h2>
                        <p>Get detailed information about our professional qualifications</p>
                    </div>
                    
                    <div class="validation-form">
                        <form id="enrollmentForm" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="fullName" class="form-label">
                                    <i class="fas fa-user me-1"></i>Full Name *
                                </label>
                                <input type="text" class="form-control" id="fullName" name="fullName" required>
                                <div class="invalid-feedback">
                                    Please provide your full name.
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope me-1"></i>Email Address *
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                    <div class="invalid-feedback">
                                        Please provide a valid email address.
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">
                                        <i class="fas fa-phone me-1"></i>Phone Number *
                                    </label>
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="+61 430 216 070" required>
                                    <div class="invalid-feedback">
                                        Please provide your phone number.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="certificate" class="form-label">
                                    <i class="fas fa-certificate me-1"></i>Certificate *
                                </label>
                                <select class="form-select" id="certificate" name="certificate" required>
                                    <option value="">Select certificate type...</option>
                                    <optgroup label="Community & Health Services">
                                        <option value="CHC33021">CHC33021 - Certificate III in Individual Support</option>
                                        <option value="CHC43015">CHC43015 - Certificate IV in Ageing Support</option>
                                        <option value="CHC43121">CHC43121 - Certificate IV in Disability Support</option>
                                        <option value="CHC30121">CHC30121 - Certificate III in Early Childhood Education and Care</option>
                                        <option value="CHC52021">CHC52021 - Diploma of Community Services</option>
                                        <option value="CHC43115">CHC43115 - Certificate IV in Disability</option>
                                        <option value="CHC43315">CHC43315 - Certificate IV in Mental Health</option>
                                        <option value="CHC51015">CHC51015 - Diploma of Counselling</option>
                                    </optgroup>
                                    <optgroup label="Workplace Safety">
                                        <option value="BSB41419">BSB41419 - Certificate IV in Work Health and Safety</option>
                                    </optgroup>
                                    <optgroup label="Hospitality & Cookery">
                                        <option value="SIT20316">SIT20316 - Certificate II in Hospitality</option>
                                        <option value="SIT20322">SIT20322 - Certificate II in Hospitality</option>
                                        <option value="SIT30816">SIT30816 - Certificate III in Commercial Cookery</option>
                                        <option value="SIT30821">SIT30821 - Certificate III in Commercial Cookery</option>
                                        <option value="SIT40516">SIT40516 - Certificate IV in Commercial Cookery</option>
                                        <option value="SIT40521">SIT40521 - Certificate IV in Kitchen Management</option>
                                        <option value="SIT50416">SIT50416 - Diploma of Hospitality Management</option>
                                    </optgroup>
                                    <optgroup label="Business & Management">
                                        <option value="BSB50120">BSB50120 - Diploma of Business</option>
                                        <option value="BSB60420">BSB60420 - Advanced Diploma of Leadership and Management</option>
                                    </optgroup>
                                    <optgroup label="Construction & Trades">
                                        <option value="CPC40120">CPC40120 - Certificate IV in Building and Construction</option>
                                    </optgroup>
                                </select>
                                <div class="invalid-feedback">
                                    Please select the certificate you're interested in.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">
                                    <i class="fas fa-comment me-1"></i>Message *
                                </label>
                                <textarea class="form-control" id="message" name="message" rows="4" 
                                          placeholder="Please provide details about your certificate request, including any specific requirements, timeline, or questions you have..." required></textarea>
                                <div class="invalid-feedback">
                                    Please provide a message about your certificate request.
                                </div>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Submit Request
                                </button>
                            </div>
                        </form>
                        
                        <div class="loading mt-4">
                            <div class="spinner-border spinner-border-orange" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Processing your request...</p>
                        </div>
                        
                        <div id="enrollmentResult" class="mt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Animate stats when section comes into view
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    ItqanValidate.animateStats();
                    statsObserver.unobserve(entry.target);
                }
            });
        });
        
        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }
        
        // Handle certificate selection buttons
        document.querySelectorAll('.get-certificate-btn').forEach(button => {
            button.addEventListener('click', function() {
                const certificateCode = this.getAttribute('data-code');
                const certificateTitle = this.getAttribute('data-title');
                
                // Set the selected certificate in the form
                const certificateSelect = document.getElementById('certificate');
                if (certificateSelect) {
                    certificateSelect.value = certificateCode;
                }
                
                // Scroll to the form
                const formSection = document.querySelector('.validation-form');
                if (formSection) {
                    formSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                
                // Focus on the first empty field or the form
                setTimeout(() => {
                    const fullNameField = document.getElementById('fullName');
                    if (fullNameField && !fullNameField.value) {
                        fullNameField.focus();
                    }
                }, 500);
            });
        });
        
        // Handle form submission
        document.getElementById('enrollmentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const resultDiv = document.getElementById('enrollmentResult');
            const loadingDiv = document.querySelector('.loading');
            
            // Show loading
            if (loadingDiv) {
                loadingDiv.style.display = 'block';
            }
            resultDiv.innerHTML = '';
            
            // Simulate processing
            setTimeout(() => {
                if (loadingDiv) {
                    loadingDiv.style.display = 'none';
                }
                
                const formData = new FormData(form);
                const fullName = formData.get('fullName');
                const certificateSelect = document.getElementById('certificate');
                const certificateName = certificateSelect.options[certificateSelect.selectedIndex].text || 'your selected certificate';
                
                resultDiv.innerHTML = `
                    <div class="alert alert-success fade-in">
                        <h5><i class="fas fa-check-circle me-2"></i>Certificate Request Submitted Successfully!</h5>
                        <p><strong>Thank you ${fullName}!</strong> We've received your certificate request for ${certificateName}.</p>
                        <p>Our team will contact you within 24 hours to discuss:</p>
                        <ul class="mb-3">
                            <li>Course details and structure</li>
                            <li>Assessment requirements</li>
                            <li>Enrollment process and requirements</li>
                            <li>Available start dates and study options</li>
                        </ul>
                        <p><strong>Next Steps:</strong> Check your email for a confirmation message with detailed information about your chosen qualification.</p>
                    </div>
                `;
                
                // Reset form
                form.reset();
                form.classList.remove('was-validated');
            }, 2500);
        });
    </script>

<?php include 'includes/footer.php'; ?>