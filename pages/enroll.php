<?php
$page_title = "Request Certificate Information - Professional Qualifications";
$page_description = "Request detailed information about professional certificate programs with ItqanValidate. Get recognized qualifications across multiple industries.";
$root_path = "../";
$css_path = "../assets/css/style.css";
$js_path = "../assets/js/main.js";
include '../includes/header.php';
?>

    <!-- Page Header -->
    <section class="certificate-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                            <li class="breadcrumb-item active">Enroll Now</li>
                        </ol>
                    </nav>
                    
                    <div class="text-center">
                        <h1><i class="fas fa-certificate me-3"></i>Request Certificate Information</h1>
                        <p class="lead">Get detailed information about our professional qualifications</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enrollment Form -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-lg">
                        <div class="card-header bg-primary text-white">
                            <h3 class="mb-0"><i class="fas fa-certificate me-2"></i>Certificate Request Form</h3>
                        </div>
                        <div class="card-body p-4">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Interested in a certificate?</strong> Complete the form below and our team will contact you with detailed information about your chosen qualification, including course structure, assessment methods, and enrollment options.
                            </div>
                            
                            <form id="enrollmentForm" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="fullName" class="form-label">
                                        <i class="fas fa-user me-1"></i>Full Name *
                                    </label>
                                    <input type="text" class="form-control form-control-lg" id="fullName" name="fullName" required>
                                    <div class="invalid-feedback">
                                        Please provide your full name.
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope me-1"></i>Email Address *
                                        </label>
                                        <input type="email" class="form-control form-control-lg" id="email" name="email" required>
                                        <div class="invalid-feedback">
                                            Please provide a valid email address.
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">
                                            <i class="fas fa-phone me-1"></i>Phone Number *
                                        </label>
                                        <input type="tel" class="form-control form-control-lg" id="phone" name="phone" 
                                               placeholder="+61 430 216 070" required>
                                        <div class="invalid-feedback">
                                            Please provide your phone number.
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="certificate" class="form-label">
                                        <i class="fas fa-certificate me-1"></i>Certificate *
                                    </label>
                                    <select class="form-select form-select-lg" id="certificate" name="certificate" required>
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
                                    <button type="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-paper-plane me-2"></i>Submit Request
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Loading and Results -->
    <section class="py-3">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="loading">
                        <div class="text-center">
                            <div class="spinner-border spinner-border-orange mb-3" role="status" style="width: 3rem; height: 3rem;">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <h5>Processing Your Application...</h5>
                            <p class="text-muted">Please wait while we process your enrollment request.</p>
                        </div>
                    </div>
                    
                    <div id="enrollmentResult"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Why Choose ItqanValidate?</h2>
                <p class="lead">Recognized qualifications that advance your career</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="service-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-award"></i>
                        </div>
                        <h5>Nationally Recognized</h5>
                        <p>All certificates meet Australian qualification standards</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="service-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-users"></i>
                        </div>
                        <h5>Expert Trainers</h5>
                        <p>Learn from industry professionals with real-world experience</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="service-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h5>Flexible Learning</h5>
                        <p>Study at your own pace with multiple delivery options</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="service-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h5>Job Support</h5>
                        <p>Career guidance and job placement assistance available</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3><i class="fas fa-phone me-2"></i>Need Help Choosing?</h3>
                    <p class="mb-0">Our education consultants are here to help you select the right qualification for your career goals.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="contact.php" class="btn btn-light btn-lg">
                        <i class="fas fa-comments me-2"></i>Talk to an Expert
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Update the JavaScript to handle enrollment instead of validation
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

<?php include '../includes/footer.php'; ?>