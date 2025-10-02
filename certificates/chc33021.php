<?php
$page_title = "CHC33021 - Certificate III in Individual Support";
$page_description = "Validate CHC33021 Certificate III in Individual Support. Professional recognition for individual support services in community and health care.";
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
                            <li class="breadcrumb-item active">CHC33021</li>
                        </ol>
                    </nav>
                    
                    <div class="text-center">
                        <span class="badge badge-custom mb-3">Community & Health Services</span>
                        <h1>Certificate III in Individual Support</h1>
                        <p class="lead">Professional qualification for individual support services</p>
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
                                <p class="text-primary fw-bold">CHC33021</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Category</h5>
                                <p>Community & Health Services</p>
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
                        <p>This qualification reflects the role of workers in the community and/or residential setting who follow an individualised plan to provide person-centred support to people who may require support due to ageing, disability or some other reason.</p>
                        
                        <p>Work involves using discretion and judgement in relation to individual support as well as taking responsibility for own outputs. Workers have a range of factual, technical and procedural knowledge, as well as some theoretical knowledge of the concepts and practices required to provide person-centred support.</p>

                        <h4>Core Units</h4>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item">CHCCOM005 - Communicate and work in health or community services</li>
                            <li class="list-group-item">CHCDIV001 - Work with diverse people</li>
                            <li class="list-group-item">CHCLEG001 - Work legally and ethically</li>
                            <li class="list-group-item">CHCPAL001 - Deliver care services using a palliative approach</li>
                            <li class="list-group-item">CHCPRT001 - Identify and respond to children and young people at risk</li>
                            <li class="list-group-item">CHCSAC023 - Support independence and wellbeing</li>
                            <li class="list-group-item">HLTAAP001 - Recognise healthy body systems</li>
                            <li class="list-group-item">HLTINF006 - Apply basic principles and practices of infection prevention and control</li>
                        </ul>

                        <h4>Career Opportunities</h4>
                        <ul>
                            <li>Individual Support Worker</li>
                            <li>Community Support Worker</li>
                            <li>Disability Support Worker</li>
                            <li>Home Care Assistant</li>
                            <li>Personal Care Worker</li>
                        </ul>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-certificate me-2"></i>Validate This Certificate</h5>
                            </div>
                            <div class="card-body">
                                <form id="validateForm" class="needs-validation" novalidate>
                                    <input type="hidden" name="certificateCode" value="CHC33021">
                                    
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
                            <span class="badge bg-primary mb-2">CHC43015</span>
                            <h5 class="card-title">Certificate IV in Ageing Support</h5>
                            <p class="card-text">Advanced qualification for aged care support services.</p>
                            <a href="chc43015.php" class="btn btn-outline-primary">View Details</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">CHC43121</span>
                            <h5 class="card-title">Certificate IV in Disability Support</h5>
                            <p class="card-text">Professional qualification for disability support services.</p>
                            <a href="chc43121.php" class="btn btn-outline-primary">View Details</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">CHC52021</span>
                            <h5 class="card-title">Diploma of Community Services</h5>
                            <p class="card-text">Higher level qualification for community services leadership.</p>
                            <a href="chc52021.php" class="btn btn-outline-primary">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include '../includes/footer.php'; ?>