<?php
// Certificate data array
$certificates = [
    // Community & Health Services
    [
        'code' => 'CHC43015',
        'title' => 'Certificate IV in Ageing Support',
        'category' => 'Community & Health Services',
        'level' => 'Certificate IV',
        'description' => 'This qualification reflects the role of workers who provide person-centred support to older people living in residential and community aged care settings.',
        'career_opportunities' => ['Aged Care Worker', 'Senior Support Worker', 'Team Leader (Aged Care)', 'Personal Care Assistant'],
        'related' => ['chc33021', 'chc43121', 'chc52021']
    ],
    [
        'code' => 'CHC43121',
        'title' => 'Certificate IV in Disability Support',
        'category' => 'Community & Health Services',
        'level' => 'Certificate IV',
        'description' => 'This qualification reflects the role of disability support workers who provide person-centred support to individuals with disability.',
        'career_opportunities' => ['Disability Support Worker', 'Individual Support Worker', 'Community Support Worker', 'Residential Care Worker'],
        'related' => ['chc33021', 'chc43015', 'chc52021']
    ],
    [
        'code' => 'CHC30121',
        'title' => 'Certificate III in Early Childhood Education and Care',
        'category' => 'Community & Health Services',
        'level' => 'Certificate III',
        'description' => 'This qualification reflects the role of educators who work with children in early childhood education and care services.',
        'career_opportunities' => ['Early Childhood Educator', 'Childcare Worker', 'Family Day Care Educator', 'Outside School Hours Care Worker'],
        'related' => ['chc33021', 'chc52021', 'chc43315']
    ],
    [
        'code' => 'CHC52021',
        'title' => 'Diploma of Community Services',
        'category' => 'Community & Health Services',
        'level' => 'Diploma',
        'description' => 'This qualification reflects the role of workers who provide services to support individuals, families, groups and communities.',
        'career_opportunities' => ['Community Services Worker', 'Case Manager', 'Program Coordinator', 'Team Leader'],
        'related' => ['chc33021', 'chc43015', 'chc43121']
    ],
    [
        'code' => 'CHC43115',
        'title' => 'Certificate IV in Disability',
        'category' => 'Community & Health Services',
        'level' => 'Certificate IV',
        'description' => 'This qualification reflects the role of disability workers who provide person-centred supports and services.',
        'career_opportunities' => ['Disability Worker', 'Support Worker', 'Community Worker', 'Program Assistant'],
        'related' => ['chc43121', 'chc33021', 'chc52021']
    ],
    [
        'code' => 'CHC43315',
        'title' => 'Certificate IV in Mental Health',
        'category' => 'Community & Health Services',
        'level' => 'Certificate IV',
        'description' => 'This qualification reflects the role of workers who provide services to support mental health and wellbeing.',
        'career_opportunities' => ['Mental Health Worker', 'Community Support Worker', 'Peer Support Worker', 'Recovery Worker'],
        'related' => ['chc52021', 'chc43121', 'chc51015']
    ],
    [
        'code' => 'CHC51015',
        'title' => 'Diploma of Counselling',
        'category' => 'Community & Health Services',
        'level' => 'Diploma',
        'description' => 'This qualification reflects the role of workers who provide counselling services to individuals, families and groups.',
        'career_opportunities' => ['Counsellor', 'Family Support Worker', 'Welfare Worker', 'Community Worker'],
        'related' => ['chc43315', 'chc52021', 'chc43121']
    ],
    
    // Workplace Safety
    [
        'code' => 'BSB41419',
        'title' => 'Certificate IV in Work Health and Safety',
        'category' => 'Workplace Safety',
        'level' => 'Certificate IV',
        'description' => 'This qualification reflects the role of workers who coordinate and maintain work health and safety programs.',
        'career_opportunities' => ['WHS Coordinator', 'Safety Officer', 'Risk Management Officer', 'Compliance Officer'],
        'related' => ['cpc40120', 'bsb50120', 'bsb60420']
    ],
    
    // Hospitality & Cookery
    [
        'code' => 'SIT20316',
        'title' => 'Certificate II in Hospitality',
        'category' => 'Hospitality & Cookery',
        'level' => 'Certificate II',
        'description' => 'This qualification provides the skills and knowledge for individuals to be competent in a range of hospitality activities.',
        'career_opportunities' => ['Food and Beverage Attendant', 'Kitchen Hand', 'Front Office Assistant', 'Housekeeper'],
        'related' => ['sit20322', 'sit30821', 'sit40521']
    ],
    [
        'code' => 'SIT20322',
        'title' => 'Certificate II in Hospitality',
        'category' => 'Hospitality & Cookery',
        'level' => 'Certificate II',
        'description' => 'This qualification provides the skills and knowledge for individuals working in hospitality operations.',
        'career_opportunities' => ['Food Service Worker', 'Kitchen Assistant', 'Bar Attendant', 'Room Attendant'],
        'related' => ['sit20316', 'sit30821', 'sit40521']
    ],
    [
        'code' => 'SIT30816',
        'title' => 'Certificate III in Commercial Cookery',
        'category' => 'Hospitality & Cookery',
        'level' => 'Certificate III',
        'description' => 'This qualification reflects the role of commercial cooks who have a supervisory or team leading role.',
        'career_opportunities' => ['Commercial Cook', 'Chef de Partie', 'Kitchen Supervisor', 'Prep Cook'],
        'related' => ['sit30821', 'sit40516', 'sit40521']
    ],
    [
        'code' => 'SIT40516',
        'title' => 'Certificate IV in Commercial Cookery',
        'category' => 'Hospitality & Cookery',
        'level' => 'Certificate IV',
        'description' => 'This qualification reflects the role of chefs and cooks who have a supervisory or team leading role.',
        'career_opportunities' => ['Chef', 'Sous Chef', 'Kitchen Manager', 'Executive Chef (with experience)'],
        'related' => ['sit30821', 'sit40521', 'sit50416']
    ],
    [
        'code' => 'SIT40521',
        'title' => 'Certificate IV in Kitchen Management',
        'category' => 'Hospitality & Cookery',
        'level' => 'Certificate IV',
        'description' => 'This qualification reflects the role of chefs and cooks who use a wide range of well-developed cookery skills.',
        'career_opportunities' => ['Kitchen Manager', 'Head Chef', 'Sous Chef', 'Executive Chef'],
        'related' => ['sit30821', 'sit40516', 'sit50416']
    ],
    [
        'code' => 'SIT50416',
        'title' => 'Diploma of Hospitality Management',
        'category' => 'Hospitality & Cookery',
        'level' => 'Diploma',
        'description' => 'This qualification reflects the role of highly skilled senior operators who use a broad range of hospitality skills.',
        'career_opportunities' => ['Restaurant Manager', 'Hotel Manager', 'Food Service Manager', 'Hospitality Coordinator'],
        'related' => ['sit40521', 'sit40516', 'bsb50120']
    ],
    
    // Business & Management
    [
        'code' => 'BSB50120',
        'title' => 'Diploma of Business',
        'category' => 'Business & Management',
        'level' => 'Diploma',
        'description' => 'This qualification reflects the role of individuals with significant experience in a senior administrative role.',
        'career_opportunities' => ['Business Manager', 'Operations Manager', 'Executive Officer', 'Administration Manager'],
        'related' => ['bsb60420', 'bsb41419', 'sit50416']
    ],
    [
        'code' => 'BSB60420',
        'title' => 'Advanced Diploma of Leadership and Management',
        'category' => 'Business & Management',
        'level' => 'Advanced Diploma',
        'description' => 'This qualification reflects the role of individuals who apply specialised knowledge and skills.',
        'career_opportunities' => ['Senior Manager', 'General Manager', 'Operations Director', 'Business Development Manager'],
        'related' => ['bsb50120', 'bsb41419', 'chc52021']
    ],
    
    // Construction & Trades
    [
        'code' => 'CPC40120',
        'title' => 'Certificate IV in Building and Construction',
        'category' => 'Construction & Trades',
        'level' => 'Certificate IV',
        'description' => 'This qualification reflects the role of individuals working in supervisory roles in building and construction.',
        'career_opportunities' => ['Building Supervisor', 'Construction Manager', 'Site Supervisor', 'Project Coordinator'],
        'related' => ['bsb41419', 'bsb50120', 'bsb60420']
    ]
];

// Generate certificate pages
foreach ($certificates as $cert) {
    $filename = strtolower($cert['code']) . '.php';
    $code = $cert['code'];
    $title = $cert['title'];
    $category = $cert['category'];
    $level = $cert['level'];
    $description = $cert['description'];
    $career_opportunities = implode('</li><li>', $cert['career_opportunities']);
    
    // Generate related certificates links
    $related_html = '';
    foreach ($cert['related'] as $i => $related_code) {
        if ($i < 3) { // Only show first 3 related certificates
            $related_cert = array_filter($certificates, function($c) use ($related_code) {
                return strtolower($c['code']) === $related_code;
            });
            if ($related_cert) {
                $related_cert = array_values($related_cert)[0];
                $related_html .= "
                <div class=\"col-lg-4 col-md-6 mb-4\">
                    <div class=\"card h-100\">
                        <div class=\"card-body\">
                            <span class=\"badge bg-primary mb-2\">{$related_cert['code']}</span>
                            <h5 class=\"card-title\">{$related_cert['title']}</h5>
                            <p class=\"card-text\">" . substr($related_cert['description'], 0, 80) . "...</p>
                            <a href=\"" . strtolower($related_cert['code']) . ".php\" class=\"btn btn-outline-primary\">View Details</a>
                        </div>
                    </div>
                </div>";
            }
        }
    }
    
    $content = "<?php
\$page_title = \"{$code} - {$title}\";
\$page_description = \"Validate {$code} {$title}. Professional qualification for {$category}.\";
\$root_path = \"../\";
\$css_path = \"../assets/css/style.css\";
\$js_path = \"../assets/js/main.js\";
include '../includes/header.php';
?>

    <!-- Certificate Header -->
    <section class=\"certificate-header\">
        <div class=\"container\">
            <div class=\"row\">
                <div class=\"col-lg-12\">
                    <nav aria-label=\"breadcrumb\">
                        <ol class=\"breadcrumb\">
                            <li class=\"breadcrumb-item\"><a href=\"../index.php\">Home</a></li>
                            <li class=\"breadcrumb-item\"><a href=\"../pages/all-certificates.php\">Certificates</a></li>
                            <li class=\"breadcrumb-item active\">{$code}</li>
                        </ol>
                    </nav>
                    
                    <div class=\"text-center\">
                        <span class=\"badge badge-custom mb-3\">{$category}</span>
                        <h1>{$title}</h1>
                        <p class=\"lead\">Professional qualification in {$category}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Certificate Details -->
    <section class=\"py-5\">
        <div class=\"container\">
            <div class=\"certificate-details\">
                <div class=\"row\">
                    <div class=\"col-lg-8\">
                        <h2>Certificate Information</h2>
                        
                        <div class=\"row mb-4\">
                            <div class=\"col-md-6\">
                                <h5>Certificate Code</h5>
                                <p class=\"text-primary fw-bold\">{$code}</p>
                            </div>
                            <div class=\"col-md-6\">
                                <h5>Category</h5>
                                <p>{$category}</p>
                            </div>
                            <div class=\"col-md-6\">
                                <h5>Level</h5>
                                <p>{$level}</p>
                            </div>
                            <div class=\"col-md-6\">
                                <h5>Package Status</h5>
                                <p><span class=\"badge bg-success\">Current Package</span></p>
                            </div>
                        </div>

                        <h3>About This Qualification</h3>
                        <p>{$description}</p>

                        <h4>Career Opportunities</h4>
                        <ul>
                            <li>{$career_opportunities}</li>
                        </ul>

                        <h4>Industry Recognition</h4>
                        <p>This qualification is nationally recognized and meets Australian industry standards. It provides pathways for career advancement and professional development.</p>
                    </div>
                    
                    <div class=\"col-lg-4\">
                        <div class=\"card\">
                            <div class=\"card-header bg-primary text-white\">
                                <h5 class=\"mb-0\"><i class=\"fas fa-certificate me-2\"></i>Validate This Certificate</h5>
                            </div>
                            <div class=\"card-body\">
                                <form id=\"validateForm\" class=\"needs-validation\" novalidate>
                                    <input type=\"hidden\" name=\"certificateCode\" value=\"{$code}\">
                                    
                                    <div class=\"mb-3\">
                                        <label for=\"certificateNumber\" class=\"form-label\">Certificate Number</label>
                                        <input type=\"text\" class=\"form-control\" id=\"certificateNumber\" name=\"certificateNumber\" required>
                                        <div class=\"invalid-feedback\">
                                            Please provide a valid certificate number.
                                        </div>
                                    </div>
                                    
                                    <div class=\"mb-3\">
                                        <label for=\"studentName\" class=\"form-label\">Student Name</label>
                                        <input type=\"text\" class=\"form-control\" id=\"studentName\" name=\"studentName\" required>
                                        <div class=\"invalid-feedback\">
                                            Please provide the student name.
                                        </div>
                                    </div>
                                    
                                    <div class=\"mb-3\">
                                        <label for=\"dateIssued\" class=\"form-label\">Date Issued (Optional)</label>
                                        <input type=\"date\" class=\"form-control\" id=\"dateIssued\" name=\"dateIssued\">
                                    </div>
                                    
                                    <button type=\"submit\" class=\"btn btn-primary w-100\">
                                        <i class=\"fas fa-search me-2\"></i>Validate Certificate
                                    </button>
                                </form>
                                
                                <div class=\"loading mt-3\">
                                    <div class=\"text-center\">
                                        <div class=\"spinner-border spinner-border-orange\" role=\"status\">
                                            <span class=\"visually-hidden\">Loading...</span>
                                        </div>
                                        <p class=\"mt-2 mb-0\">Validating certificate...</p>
                                    </div>
                                </div>
                                
                                <div id=\"validationResult\" class=\"mt-3\"></div>
                            </div>
                        </div>
                        
                        <div class=\"card mt-4\">
                            <div class=\"card-body\">
                                <h6><i class=\"fas fa-info-circle me-2\"></i>Need Help?</h6>
                                <p class=\"mb-2\">If you're having trouble validating your certificate, please contact us:</p>
                                <a href=\"../pages/contact.php\" class=\"btn btn-outline-primary btn-sm\">Contact Support</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Certificates -->
    <section class=\"py-5 bg-light\">
        <div class=\"container\">
            <h2 class=\"text-center mb-5\">Related Certificates</h2>
            <div class=\"row\">
                {$related_html}
            </div>
        </div>
    </section>

<?php include '../includes/footer.php'; ?>";

    // Write the file
    file_put_contents("../certificates/{$filename}", $content);
    echo "Generated: certificates/{$filename}\n";
}

echo "All certificate pages generated successfully!\n";
?>