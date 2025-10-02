<?php
$page_title = "Certificate Validation - Verify Your Qualification";
$page_description = "Validate your certificate with ItqanValidate's secure verification system. Get instant results and official confirmation.";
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
                            <li class="breadcrumb-item active">Certificate Validation</li>
                        </ol>
                    </nav>
                    
                    <div class="text-center">
                        <h1><i class="fas fa-certificate me-3"></i>Certificate Validation</h1>
                        <p class="lead">Verify the authenticity of your professional qualification</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Validation Form -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-lg">
                        <div class="card-header bg-primary text-white">
                            <h3 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Secure Certificate Validation</h3>
                        </div>
                        <div class="card-body p-4">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>How to validate your certificate:</strong> Enter your certificate number and personal details below. Our system will instantly verify the authenticity of your qualification.
                            </div>
                            
                            <form id="validateForm" class="needs-validation" novalidate>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="certificateNumber" class="form-label">
                                            <i class="fas fa-hashtag me-1"></i>Certificate Number *
                                        </label>
                                        <input type="text" class="form-control form-control-lg" id="certificateNumber" name="certificateNumber" 
                                               placeholder="e.g., CHC33021-2023-001234" required>
                                        <div class="invalid-feedback">
                                            Please provide a valid certificate number.
                                        </div>
                                        <small class="form-text text-muted">
                                            Found on your certificate document
                                        </small>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="studentName" class="form-label">
                                            <i class="fas fa-user me-1"></i>Full Name *
                                        </label>
                                        <input type="text" class="form-control form-control-lg" id="studentName" name="studentName" 
                                               placeholder="As shown on certificate" required>
                                        <div class="invalid-feedback">
                                            Please provide the full name as shown on the certificate.
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="certificateCode" class="form-label">
                                            <i class="fas fa-tag me-1"></i>Certificate Code (Optional)
                                        </label>
                                        <select class="form-select form-select-lg" id="certificateCode" name="certificateCode">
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
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="dateIssued" class="form-label">
                                            <i class="fas fa-calendar me-1"></i>Date Issued (Optional)
                                        </label>
                                        <input type="date" class="form-control form-control-lg" id="dateIssued" name="dateIssued">
                                        <small class="form-text text-muted">
                                            Helps narrow down search results
                                        </small>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="agreeTerms" name="agreeTerms" required>
                                        <label class="form-check-label" for="agreeTerms">
                                            I agree to the <a href="terms.php" target="_blank">Terms of Service</a> and <a href="privacy.php" target="_blank">Privacy Policy</a> *
                                        </label>
                                        <div class="invalid-feedback">
                                            You must agree to the terms and conditions.
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-search me-2"></i>Validate Certificate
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
                            <h5>Validating Certificate...</h5>
                            <p class="text-muted">Please wait while we verify your certificate details.</p>
                        </div>
                    </div>
                    
                    <div id="validationResult"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2>How Certificate Validation Works</h2>
                <p class="lead">Our secure verification process ensures accurate and reliable results</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="service-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-file-upload"></i>
                        </div>
                        <h5>1. Enter Details</h5>
                        <p>Provide your certificate number and personal information</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="service-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-database"></i>
                        </div>
                        <h5>2. Database Check</h5>
                        <p>Our system searches official certification records</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="service-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h5>3. Security Verification</h5>
                        <p>Advanced security checks ensure authenticity</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="service-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h5>4. Instant Results</h5>
                        <p>Receive immediate verification status and details</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h2 class="text-center mb-5">Frequently Asked Questions</h2>
                    
                    <div class="accordion" id="validationFAQ">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                    Where can I find my certificate number?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#validationFAQ">
                                <div class="accordion-body">
                                    Your certificate number is typically located at the top or bottom of your certificate document. It usually follows a format like "CHC33021-2023-001234" and may include your qualification code and year of issue.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                    How long does validation take?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#validationFAQ">
                                <div class="accordion-body">
                                    Certificate validation is instant! Our system processes your request immediately and provides results within seconds of submission.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                                    What if my certificate isn't found?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#validationFAQ">
                                <div class="accordion-body">
                                    If your certificate isn't found, please double-check the information you entered. If the issue persists, contact our support team who can assist with manual verification or help resolve any database issues.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                                    Is my information secure?
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#validationFAQ">
                                <div class="accordion-body">
                                    Yes, absolutely. We use industry-standard encryption and security measures to protect your personal information. Your data is only used for verification purposes and is not stored or shared with third parties.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Support -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3><i class="fas fa-headset me-2"></i>Need Help with Validation?</h3>
                    <p class="mb-0">Our support team is here to assist you with any certificate validation questions or technical issues.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="contact.php" class="btn btn-light btn-lg">
                        <i class="fas fa-envelope me-2"></i>Contact Support
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php include '../includes/footer.php'; ?>