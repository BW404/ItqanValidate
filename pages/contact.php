<?php
$page_title = "Certificate Request - Start Your Professional Journey";
$page_description = "Request information about professional certificate programs with ItqanValidate. Get recognized qualifications to advance your career.";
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
                            <li class="breadcrumb-item active">Certificate Request</li>
                        </ol>
                    </nav>
                    
                    <div class="text-center">
                        <h1><i class="fas fa-graduation-cap me-3"></i>Request Your Certificate</h1>
                        <p class="lead">Take the next step in your professional development</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2><i class="fas fa-certificate me-2"></i>Certificate Request</h2>
                    <p class="lead mb-4">Ready to advance your career? Request information about our professional certificate programs and start your journey to success.</p>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>What happens next?</strong> After submitting this form, our admissions team will contact you within 24 hours to discuss your requirements, provide course details, and guide you through the enrollment process.
                    </div>
                    
                    <form id="contactForm" class="needs-validation" novalidate>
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
                                <input type="tel" class="form-control form-control-lg" id="phone" name="phone" placeholder="+61 430 216 070" required>
                                <div class="invalid-feedback">
                                    Please provide your phone number.
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="certificateType" class="form-label">
                                <i class="fas fa-certificate me-1"></i>Certificate Type *
                            </label>
                            <select class="form-select form-select-lg" id="certificateType" name="certificateType" required>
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
                                Please select the certificate type you're requesting.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">
                                <i class="fas fa-comment me-1"></i>Message *
                            </label>
                            <textarea class="form-control" id="message" name="message" rows="5" 
                                      placeholder="Tell us about your goals, timeline, any specific requirements, or questions you have about the certificate..." required></textarea>
                            <div class="invalid-feedback">
                                Please provide a message about your certificate request.
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter">
                                <label class="form-check-label" for="newsletter">
                                    Subscribe to our newsletter for updates and industry insights
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-graduation-cap me-2"></i>Request Certificate Information
                        </button>
                    </form>
                    
                    <div id="contactResult" class="mt-4"></div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Contact Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="contact-info">
                                <div class="mb-4">
                                    <h6><i class="fas fa-envelope text-primary me-2"></i>Email</h6>
                                    <p class="mb-0">info@itqanvalidate.com.au</p>
                                    <small class="text-muted">We respond within 24 hours</small>
                                </div>
                                
                                <div class="mb-4">
                                    <h6><i class="fas fa-phone text-primary me-2"></i>Phone</h6>
                                    <p class="mb-0"><a href="tel:+61430216070" class="text-decoration-none">+61 430 216 070</a></p>
                                    <small class="text-muted">Mon - Fri: 9:00 AM - 5:00 PM (AEST)</small>
                                </div>
                                
                                <div class="mb-4">
                                    <h6><i class="fas fa-map-marker-alt text-primary me-2"></i>Address</h6>
                                    <p class="mb-0">
                                        <a href="https://maps.google.com/maps?q=Unit+1,+29-31+Memorial+Avenue,+Ingleburn,+NSW+2565,+Australia" target="_blank" class="text-decoration-none">
                                            Unit 1, 29-31 Memorial Avenue<br>
                                            Ingleburn, NSW 2565<br>
                                            Australia
                                        </a>
                                    </p>
                                </div>
                                
                                <div class="mb-4">
                                    <h6><i class="fas fa-clock text-primary me-2"></i>Business Hours</h6>
                                    <p class="mb-0">
                                        Monday - Friday: 9:00 AM - 5:00 PM<br>
                                        Saturday - Sunday: Closed
                                    </p>
                                    <small class="text-muted">Australian Eastern Standard Time</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mt-4">
                        <div class="card-body">
                            <h6><i class="fas fa-question-circle me-2"></i>Quick Help</h6>
                            <p class="mb-3">Need immediate assistance? Check out these resources:</p>
                            <div class="d-grid gap-2">
                                <a href="validate.php" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-certificate me-1"></i>Validate Certificate
                                </a>
                                <a href="all-certificates.php" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-list me-1"></i>Browse Certificates
                                </a>
                                <a href="services.php" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-cog me-1"></i>Our Services
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Support Categories -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2>How Can We Help?</h2>
                <p class="lead">Choose the support category that best matches your needs</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body p-4">
                            <div class="service-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <h5>Validation Support</h5>
                            <p>Having trouble validating a certificate? We can help you through the process step by step.</p>
                            <ul class="list-unstyled text-start">
                                <li><i class="fas fa-check text-success me-2"></i>Certificate not found</li>
                                <li><i class="fas fa-check text-success me-2"></i>Technical difficulties</li>
                                <li><i class="fas fa-check text-success me-2"></i>Report questions</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body p-4">
                            <div class="service-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-building"></i>
                            </div>
                            <h5>Business Solutions</h5>
                            <p>Looking for enterprise validation solutions? Let's discuss how we can support your organization.</p>
                            <ul class="list-unstyled text-start">
                                <li><i class="fas fa-check text-success me-2"></i>Bulk validation</li>
                                <li><i class="fas fa-check text-success me-2"></i>API integration</li>
                                <li><i class="fas fa-check text-success me-2"></i>Custom solutions</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body p-4">
                            <div class="service-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <h5>Partnerships</h5>
                            <p>Interested in partnering with us? We'd love to explore opportunities for mutual growth.</p>
                            <ul class="list-unstyled text-start">
                                <li><i class="fas fa-check text-success me-2"></i>Training providers</li>
                                <li><i class="fas fa-check text-success me-2"></i>Educational institutions</li>
                                <li><i class="fas fa-check text-success me-2"></i>Technology partners</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Frequently Asked Questions</h2>
                <p class="lead">Find quick answers to common questions</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="accordion" id="contactFAQ">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                    How quickly do you respond to inquiries?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#contactFAQ">
                                <div class="accordion-body">
                                    We aim to respond to all inquiries within 24 hours during business days. For urgent validation issues, we typically respond within 2-4 hours. Enterprise clients with support agreements receive priority response within 1 hour.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                    What information should I include in my support request?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#contactFAQ">
                                <div class="accordion-body">
                                    Please include: certificate number (if applicable), student name, qualification type, any error messages you're receiving, and a detailed description of the issue. Screenshots can also be very helpful for technical problems.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                                    Do you offer phone support?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#contactFAQ">
                                <div class="accordion-body">
                                    Yes, phone support is available during business hours (9 AM - 5 PM AEST, Monday to Friday). For immediate assistance outside business hours, please email us and we'll respond as quickly as possible.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                                    Can you help with certificates from other countries?
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#contactFAQ">
                                <div class="accordion-body">
                                    Currently, our validation service focuses on Australian qualifications from recognized training providers. However, we're exploring partnerships to expand our coverage. Contact us to discuss your specific requirements.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section (Placeholder) -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-4">
                <h2>Visit Our Office</h2>
                <p class="lead">Located in Ingleburn, Sydney's South-Western region</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card">
                        <div class="card-body p-0">
                            <!-- Placeholder for map - you can integrate Google Maps or similar -->
                            <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 300px;">
                                <div class="text-center text-white">
                                    <i class="fas fa-map-marker-alt fa-3x mb-3"></i>
                                    <h5>Unit 1, 29-31 Memorial Avenue</h5>
                                    <p>Ingleburn, NSW 2565, Australia</p>
                                    <a href="https://maps.google.com/maps?q=Unit+1,+29-31+Memorial+Avenue,+Ingleburn,+NSW+2565,+Australia" target="_blank" class="btn btn-light">
                                        <i class="fas fa-external-link-alt me-2"></i>View on Google Maps
                                    </a>
                                </div>
                            </div>
                        </div>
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
                    <h3><i class="fas fa-comments me-2"></i>Still Have Questions?</h3>
                    <p class="mb-0">Our team is here to help. Don't hesitate to reach out for any assistance you need.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="tel:+61430216070" class="btn btn-light btn-lg me-2">
                        <i class="fas fa-phone me-2"></i>Call Now
                    </a>
                    <a href="mailto:info@itqanvalidate.com.au" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-envelope me-2"></i>Email
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php include '../includes/footer.php'; ?>