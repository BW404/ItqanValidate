    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5>ItqanValidate</h5>
                    <p class="mb-3">Professional certificate validation and recognition services. We provide reliable verification of qualifications across various industries.</p>
                    <div class="social-links">
                        <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo isset($root_path) ? $root_path : ''; ?>index.php">Home</a></li>
                        <li><a href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/about.php">About Us</a></li>
                        <li><a href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/services.php">Services</a></li>
                        <li><a href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/contact.php">Contact</a></li>
                        <li><a href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/validate.php">Validate Certificate</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Certificate Categories</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/all-certificates.php#community-health">Community & Health Services</a></li>
                        <li><a href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/all-certificates.php#workplace-safety">Workplace Safety</a></li>
                        <li><a href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/all-certificates.php#hospitality">Hospitality & Cookery</a></li>
                        <li><a href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/all-certificates.php#business">Business & Management</a></li>
                        <li><a href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/all-certificates.php#construction">Construction & Trades</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-map-marker-alt me-2"></i>Ingleburn, NSW, Australia</li>
                        <li><i class="fas fa-phone me-2"></i><a href="tel:+61430216070" class="text-decoration-none text-light">+61 430 216 070</a></li>
                        <li><i class="fas fa-envelope me-2"></i>info@itqanvalidate.com.au</li>
                        <li><i class="fas fa-clock me-2"></i>Mon - Fri: 9:00 AM - 5:00 PM</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> ItqanValidate. All rights reserved. | <a href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/privacy.php">Privacy Policy</a> | <a href="<?php echo isset($root_path) ? $root_path : ''; ?>pages/terms.php">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JavaScript -->
    <script src="<?php echo isset($js_path) ? $js_path : 'assets/js/main.js'; ?>"></script>
</body>
</html>