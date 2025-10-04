<?php
$page_title = "All Certificates - Browse Our Qualifications";
$page_description = "Browse all available certificates across Community & Health Services, Hospitality & Cookery, Business & Management, and Construction & Trades.";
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
                            <li class="breadcrumb-item active">All Certificates</li>
                        </ol>
                    </nav>
                    
                    <div class="text-center">
                        <h1>All Certificates</h1>
                        <p class="lead">Browse our comprehensive range of professional qualifications</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search and Filter -->
    <section class="py-4 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="certificateSearch" placeholder="Search certificates by name or code...">
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="text-center">
                        <button class="btn btn-outline-primary me-2 mb-2 filter-btn active" data-filter="all">All Categories</button>
                        <button class="btn btn-outline-primary me-2 mb-2 filter-btn" data-filter="community-health">Community & Health</button>
                        <button class="btn btn-outline-primary me-2 mb-2 filter-btn" data-filter="hospitality">Hospitality & Cookery</button>
                        <button class="btn btn-outline-primary me-2 mb-2 filter-btn" data-filter="business">Business & Management</button>
                        <button class="btn btn-outline-primary me-2 mb-2 filter-btn" data-filter="workplace-safety">Workplace Safety</button>
                        <button class="btn btn-outline-primary me-2 mb-2 filter-btn" data-filter="construction">Construction & Trades</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Certificates Listing -->
    <section class="py-5">
        <div class="container">
            <!-- Community & Health Services -->
            <div class="category-card" data-category="community-health" id="community-health">
                <h2 class="category-title">
                    <i class="fas fa-heart"></i>
                    Community & Health Services
                </h2>
                <div class="row">
                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">CHC33021</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Certificate III in Individual Support</h5>
                                <p class="card-text">Professional qualification for individual support services in community and health care settings.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="CHC33021" data-title="Certificate III in Individual Support">Get Certificate</button>
                                    <small class="text-muted">Certificate III</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">CHC43015</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Certificate IV in Ageing Support</h5>
                                <p class="card-text">Advanced qualification for aged care support services and person-centred care.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="CHC43015" data-title="Certificate IV in Ageing Support">Get Certificate</button>
                                    <small class="text-muted">Certificate IV</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">CHC43121</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Certificate IV in Disability Support</h5>
                                <p class="card-text">Professional qualification for disability support services and individual care planning.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="CHC43121" data-title="Certificate IV in Disability Support">Get Certificate</button>
                                    <small class="text-muted">Certificate IV</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">CHC30121</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Certificate III in Early Childhood Education and Care</h5>
                                <p class="card-text">Foundation qualification for early childhood educators and childcare workers.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="CHC30121" data-title="Certificate III in Early Childhood Education and Care">Get Certificate</button>
                                    <small class="text-muted">Certificate III</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">CHC52021</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Diploma of Community Services</h5>
                                <p class="card-text">Higher level qualification for community services leadership and management roles.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="CHC52021" data-title="Diploma of Community Services">Get Certificate</button>
                                    <small class="text-muted">Diploma</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">CHC43115</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Certificate IV in Disability</h5>
                                <p class="card-text">Comprehensive qualification for disability support and community services.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="CHC43115" data-title="Certificate IV in Disability">Get Certificate</button>
                                    <small class="text-muted">Certificate IV</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">CHC43315</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Certificate IV in Mental Health</h5>
                                <p class="card-text">Specialized qualification for mental health support and community services.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="CHC43315" data-title="Certificate IV in Mental Health">Get Certificate</button>
                                    <small class="text-muted">Certificate IV</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">CHC51015</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Diploma of Counselling</h5>
                                <p class="card-text">Professional qualification for counselling services and therapeutic support.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="CHC51015" data-title="Diploma of Counselling">Get Certificate</button>
                                    <small class="text-muted">Diploma</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Workplace Safety -->
            <div class="category-card mt-5" data-category="workplace-safety" id="workplace-safety">
                <h2 class="category-title">
                    <i class="fas fa-shield-alt"></i>
                    Workplace Safety
                </h2>
                <div class="row">
                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">BSB41419</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Certificate IV in Work Health and Safety</h5>
                                <p class="card-text">Professional qualification for workplace health and safety coordination and compliance.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="BSB41419" data-title="Certificate IV in Work Health and Safety">Get Certificate</button>
                                    <small class="text-muted">Certificate IV</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hospitality & Cookery -->
            <div class="category-card mt-5" data-category="hospitality" id="hospitality">
                <h2 class="category-title">
                    <i class="fas fa-utensils"></i>
                    Hospitality & Cookery
                </h2>
                <div class="row">
                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">SIT20316</span>
                                    <span class="badge bg-warning text-dark">Superseded</span>
                                </div>
                                <h5 class="card-title">Certificate II in Hospitality</h5>
                                <p class="card-text">Entry-level qualification for hospitality services and food preparation.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="SIT20316" data-title="Certificate II in Hospitality">Get Certificate</button>
                                    <small class="text-muted">Certificate II</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">SIT20322</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Certificate II in Hospitality</h5>
                                <p class="card-text">Current entry-level qualification for hospitality operations and customer service.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="SIT20322" data-title="Certificate II in Hospitality">Get Certificate</button>
                                    <small class="text-muted">Certificate II</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">SIT30816</span>
                                    <span class="badge bg-warning text-dark">Superseded</span>
                                </div>
                                <h5 class="card-title">Certificate III in Commercial Cookery</h5>
                                <p class="card-text">Previous version of commercial cookery qualification for professional kitchen roles.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="SIT30816" data-title="Certificate III in Commercial Cookery">Get Certificate</button>
                                    <small class="text-muted">Certificate III</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">SIT30821</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Certificate III in Commercial Cookery</h5>
                                <p class="card-text">Current professional culinary qualification for commercial kitchen operations.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="../certificates/sit30821.php" class="btn btn-primary">View Details</a>
                                    <small class="text-muted">Certificate III</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">SIT40516</span>
                                    <span class="badge bg-warning text-dark">Superseded</span>
                                </div>
                                <h5 class="card-title">Certificate IV in Commercial Cookery</h5>
                                <p class="card-text">Advanced culinary qualification for supervisory kitchen roles and team leadership.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="SIT40516" data-title="Certificate IV in Commercial Cookery">Get Certificate</button>
                                    <small class="text-muted">Certificate IV</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">SIT40521</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Certificate IV in Kitchen Management</h5>
                                <p class="card-text">Current advanced qualification for kitchen management and culinary leadership.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="SIT40521" data-title="Certificate IV in Kitchen Management">Get Certificate</button>
                                    <small class="text-muted">Certificate IV</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">SIT50416</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Diploma of Hospitality Management</h5>
                                <p class="card-text">Higher qualification for hospitality management and operational leadership roles.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="SIT50416" data-title="Diploma of Hospitality Management">Get Certificate</button>
                                    <small class="text-muted">Diploma</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Business & Management -->
            <div class="category-card mt-5" data-category="business" id="business">
                <h2 class="category-title">
                    <i class="fas fa-briefcase"></i>
                    Business & Management
                </h2>
                <div class="row">
                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">BSB50120</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Diploma of Business</h5>
                                <p class="card-text">Comprehensive business qualification for management and leadership roles.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="BSB50120" data-title="Diploma of Business">Get Certificate</button>
                                    <small class="text-muted">Diploma</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">BSB60420</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Advanced Diploma of Leadership and Management</h5>
                                <p class="card-text">Advanced qualification for senior leadership and executive management positions.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="BSB60420" data-title="Advanced Diploma of Leadership and Management">Get Certificate</button>
                                    <small class="text-muted">Advanced Diploma</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Construction & Trades -->
            <div class="category-card mt-5" data-category="construction" id="construction">
                <h2 class="category-title">
                    <i class="fas fa-hard-hat"></i>
                    Construction & Trades
                </h2>
                <div class="row">
                    <div class="col-lg-6 mb-3 certificate-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-primary">CPC40120</span>
                                    <span class="badge bg-success">Current</span>
                                </div>
                                <h5 class="card-title">Certificate IV in Building and Construction</h5>
                                <p class="card-text">Professional qualification for building and construction supervisory roles.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button class="btn btn-primary get-certificate-btn" data-code="CPC40120" data-title="Certificate IV in Building and Construction (Building)">Get Certificate</button>
                                    <small class="text-muted">Certificate IV</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Filter functionality
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');
                
                // Update active button
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                // Filter categories
                ItqanValidate.filterByCategory(filter);
            });
            
            // Handle certificate enrollment buttons
            document.querySelectorAll('.get-certificate-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const certificateCode = this.getAttribute('data-code');
                    const certificateTitle = this.getAttribute('data-title');
                    
                    // Set the selected certificate in the dropdown
                    const certificateSelect = document.getElementById('certificate');
                    if (certificateSelect) {
                        certificateSelect.value = certificateCode;
                    }
                    
                    // Show the modal
                    const enrollmentModal = new bootstrap.Modal(document.getElementById('enrollmentModal'));
                    enrollmentModal.show();
                });
            });
            
            // Handle form submission
            document.getElementById('quickEnrollmentForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Validate form
                if (!this.checkValidity()) {
                    e.stopPropagation();
                    this.classList.add('was-validated');
                    return;
                }
                
                // Collect form data
                const formData = new FormData(this);
                const enrollmentData = {};
                formData.forEach((value, key) => {
                    enrollmentData[key] = value;
                });
                
                // Show loading state
                const submitBtn = document.querySelector('#enrollmentModal .btn-primary');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
                submitBtn.disabled = true;
                
                // Simulate form submission (replace with actual submission logic)
                setTimeout(() => {
                    // Reset button
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                    
                    // Get certificate name for success message
                    const certificateSelect = document.getElementById('certificate');
                    const certificateName = certificateSelect.options[certificateSelect.selectedIndex].text || 'your selected certificate';
                    
                    // Show success message
                    alert(`Thank you! Your certificate request for ${certificateName} has been submitted. Our team will contact you within 24 hours to discuss your requirements and provide detailed information about the qualification.`);
                    
                    // Close modal and reset form
                    bootstrap.Modal.getInstance(document.getElementById('enrollmentModal')).hide();
                    this.reset();
                    this.classList.remove('was-validated');
                }, 2000);
            });
        });
    </script>

    <!-- Certificate Enrollment Modal -->
    <div class="modal fade" id="enrollmentModal" tabindex="-1" aria-labelledby="enrollmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="enrollmentModalLabel">Request Certificate Information</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="quickEnrollmentForm" novalidate>
                        <div class="mb-3">
                            <label for="fullName" class="form-label">
                                <i class="fas fa-user me-1"></i>Full Name *
                            </label>
                            <input type="text" class="form-control" id="fullName" name="fullName" required>
                            <div class="invalid-feedback">Please provide your full name.</div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-1"></i>Email Address *
                                </label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <div class="invalid-feedback">Please provide a valid email address.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    <i class="fas fa-phone me-1"></i>Phone Number *
                                </label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="+61 430 216 070" required>
                                <div class="invalid-feedback">Please provide your phone number.</div>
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
                            <div class="invalid-feedback">Please select the certificate you're interested in.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">
                                <i class="fas fa-comment me-1"></i>Message *
                            </label>
                            <textarea class="form-control" id="message" name="message" rows="4" 
                                placeholder="Please provide details about your certificate request, including any specific requirements, timeline, or questions you have..." required></textarea>
                            <div class="invalid-feedback">Please provide a message about your certificate request.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="quickEnrollmentForm" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Submit Request
                    </button>
                </div>
            </div>
        </div>
    </div>

<?php include '../includes/footer.php'; ?>