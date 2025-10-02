<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ItqanValidate' : 'ItqanValidate - Professional Certificate Provider'; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'ItqanValidate - Professional certificate provider offering recognized qualifications across multiple industries. Get certified with confidence.'; ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo isset($css_path) ? $css_path : 'assets/css/style.css'; ?>" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo isset($root_path) ? $root_path : ''; ?>index.php">
                <img src="<?php echo isset($root_path) ? $root_path : ''; ?>ItqanValidate_Logo.png" alt="ItqanValidate" class="img-fluid">
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="<?php echo isset($root_path) ? $root_path : ''; ?>index.php">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="certificatesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Certificates
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="certificatesDropdown">
                            <li><h6 class="dropdown-header">Community & Health Services</h6></li>
                            <li><a class="dropdown-item" href="<?php echo isset($root_path) ? $root_path : ''; ?>certificates/chc33021.php">Certificate III in Individual Support</a></li>
                            <li><a class="dropdown-item" href="<?php echo isset($root_path) ? $root_path : ''; ?>certificates/chc43015.php">Certificate IV in Ageing Support</a></li>
                            <li><a class="dropdown-item" href="<?php echo isset($root_path) ? $root_path : ''; ?>certificates/chc30121.php">Certificate III in Early Childhood Education</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">Hospitality & Cookery</h6></li>
                            <li><a class="dropdown-item" href="<?php echo isset($root_path) ? $root_path : ''; ?>certificates/sit30821.php">Certificate III in Commercial Cookery</a></li>
                            <li><a class="dropdown-item" href="<?php echo isset($root_path) ? $root_path : ''; ?>certificates/sit40521.php">Certificate IV in Kitchen Management</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/all-certificates.php">View All Certificates</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'services.php') ? 'active' : ''; ?>" href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/services.php">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'about.php') ? 'active' : ''; ?>" href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>" href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-2" href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/enroll.php">
                            <i class="fas fa-graduation-cap me-1"></i>Get Certified
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Add padding to account for fixed navbar -->
    <div style="padding-top: 100px;"></div>