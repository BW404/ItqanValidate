<?php
$page_title = "SIT30821 - Certificate III in Commercial Cookery";
$page_description = "Validate SIT30821 Certificate III in Commercial Cookery. Professional qualification for commercial cookery and hospitality industry.";
$root_path = "../";
$css_path = "../assets/css/style.css";
$js_path = "../assets/js/main.js";
include '../includes/header.php';
?>

    <!-- Certificate Header -->
    <section class="certificate-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="../pages/all-certificates.php">Certificates</a></li>
                            <li class="breadcrumb-item active">SIT30821</li>
                        </ol>
                    </nav>
                    
                    <div class="text-center">
                        <span class="badge badge-custom mb-3">Hospitality & Cookery</span>
                        <h1>Certificate III in Commercial Cookery</h1>
                        <p class="lead">Professional culinary qualification for the hospitality industry</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Certificate Details -->
    <section class="py-5">
        <div class="container">
            <div class="certificate-details">
                <div class="row">
                    <div class="col-lg-8">
                        <h2>Certificate Information</h2>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Certificate Code</h5>
                                <p class="text-primary fw-bold">SIT30821</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Category</h5>
                                <p>Hospitality & Cookery</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Level</h5>
                                <p>Certificate III</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Package Status</h5>
                                <p><span class="badge bg-success">Current Package</span></p>
                            </div>
                        </div>

                        <h3>About This Qualification</h3>
                        <p>This qualification reflects the role of commercial cooks who use a wide range of well-developed cookery skills and sound knowledge of kitchen operations to prepare food and menu items. Using discretion and judgement, they work with some independence and under limited supervision using plans, policies and procedures to guide work activities.</p>
                        
                        <p>This qualification provides a pathway to work as a commercial cook in organisations such as restaurants, hotels, clubs, pubs, cafés, and coffee shops.</p>

                        <h4>Core Units</h4>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item">BSBSUS211 - Participate in sustainable work practices</li>
                            <li class="list-group-item">SITHCCC023 - Use food preparation equipment</li>
                            <li class="list-group-item">SITHCCC027 - Prepare dishes using basic methods of cookery</li>
                            <li class="list-group-item">SITHCCC028 - Prepare appetisers and salads</li>
                            <li class="list-group-item">SITHCCC029 - Prepare stocks, sauces and soups</li>
                            <li class="list-group-item">SITHCCC030 - Prepare vegetable, fruit, eggs and farinaceous dishes</li>
                            <li class="list-group-item">SITHCCC031 - Prepare vegetarian and vegan dishes</li>
                            <li class="list-group-item">SITHCCC035 - Prepare poultry dishes</li>
                            <li class="list-group-item">SITHCCC036 - Prepare meat dishes</li>
                            <li class="list-group-item">SITHCCC037 - Prepare seafood dishes</li>
                            <li class="list-group-item">SITHCCC041 - Produce cakes, pastries and breads</li>
                            <li class="list-group-item">SITHCCC042 - Prepare food to meet special dietary requirements</li>
                            <li class="list-group-item">SITHKOP009 - Clean kitchen premises and equipment</li>
                            <li class="list-group-item">SITHKOP010 - Plan and cost recipes</li>
                            <li class="list-group-item">SITXFSA005 - Use hygienic practices for food safety</li>
                            <li class="list-group-item">SITXFSA006 - Participate in safe food handling practices</li>
                            <li class="list-group-item">SITXHRM007 - Coach others in job skills</li>
                            <li class="list-group-item">SITXINV006 - Receive, store and maintain stock</li>
                            <li class="list-group-item">SITXWHS005 - Participate in safe work practices</li>
                        </ul>

                        <h4>Career Opportunities</h4>
                        <ul>
                            <li>Commercial Cook</li>
                            <li>Commis Chef</li>
                            <li>Chef de Partie (with experience)</li>
                            <li>Kitchen Hand (senior level)</li>
                            <li>Prep Cook</li>
                            <li>Line Cook</li>
                        </ul>

                        <h4>Industry Recognition</h4>
                        <p>This qualification is nationally recognized and meets industry standards for commercial cookery roles across Australia. Graduates can progress to Certificate IV in Kitchen Management or Diploma of Hospitality Management.</p>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-certificate me-2"></i>Validate This Certificate</h5>
                            </div>
                            <div class="card-body">
                                <form id="validateForm" class="needs-validation" novalidate>
                                    <input type="hidden" name="certificateCode" value="SIT30821">
                                    
                                    <div class="mb-3">
                                        <label for="certificateNumber" class="form-label">Certificate Number</label>
                                        <input type="text" class="form-control" id="certificateNumber" name="certificateNumber" required>
                                        <div class="invalid-feedback">
                                            Please provide a valid certificate number.
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="studentName" class="form-label">Student Name</label>
                                        <input type="text" class="form-control" id="studentName" name="studentName" required>
                                        <div class="invalid-feedback">
                                            Please provide the student name.
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="dateIssued" class="form-label">Date Issued (Optional)</label>
                                        <input type="date" class="form-control" id="dateIssued" name="dateIssued">
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-search me-2"></i>Validate Certificate
                                    </button>
                                </form>
                                
                                <div class="loading mt-3">
                                    <div class="text-center">
                                        <div class="spinner-border spinner-border-orange" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2 mb-0">Validating certificate...</p>
                                    </div>
                                </div>
                                
                                <div id="validationResult" class="mt-3"></div>
                            </div>
                        </div>
                        
                        <div class="card mt-4">
                            <div class="card-body">
                                <h6><i class="fas fa-utensils me-2"></i>Industry Standards</h6>
                                <p class="mb-2">This certificate meets Australian hospitality industry standards and is recognized by:</p>
                                <ul class="list-unstyled mb-0">
                                    <li><i class="fas fa-check text-success me-2"></i>Restaurant & Catering Australia</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Australian Hotels Association</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Major hospitality employers</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="card mt-4">
                            <div class="card-body">
                                <h6><i class="fas fa-info-circle me-2"></i>Need Help?</h6>
                                <p class="mb-2">If you're having trouble validating your certificate, please contact us:</p>
                                <a href="../pages/contact.php" class="btn btn-outline-primary btn-sm">Contact Support</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Certificates -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Related Certificates</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">SIT40521</span>
                            <h5 class="card-title">Certificate IV in Kitchen Management</h5>
                            <p class="card-text">Advanced qualification for kitchen management roles.</p>
                            <a href="sit40521.php" class="btn btn-outline-primary">View Details</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">SIT20322</span>
                            <h5 class="card-title">Certificate II in Hospitality</h5>
                            <p class="card-text">Entry-level qualification for hospitality services.</p>
                            <a href="sit20322.php" class="btn btn-outline-primary">View Details</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">SIT50416</span>
                            <h5 class="card-title">Diploma of Hospitality Management</h5>
                            <p class="card-text">Higher qualification for hospitality management positions.</p>
                            <a href="sit50416.php" class="btn btn-outline-primary">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include '../includes/footer.php'; ?>