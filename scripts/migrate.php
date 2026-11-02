<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/config/db.php';
$pdo = db();
$pdo->exec("CREATE TABLE IF NOT EXISTS schema_migrations (
    version VARCHAR(100) PRIMARY KEY,
    applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

$version = '004_review_safe_public_metadata';
$check = $pdo->prepare('SELECT 1 FROM schema_migrations WHERE version=?');
$check->execute([$version]);
if ($check->fetchColumn()) { echo "Migrations are up to date.\n"; exit; }

$addColumn = static function (PDO $pdo, string $table, string $column, string $definition): void {
    $check = $pdo->prepare("SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=? LIMIT 1");
    $check->execute([$table, $column]);
    if (!$check->fetchColumn()) { $pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition"); }
};

foreach ([
    ['doctor_experience', 'verification_status', "ENUM('unverified','verified') DEFAULT 'unverified'"],
    ['doctor_memberships', 'verification_status', "ENUM('unverified','verified') DEFAULT 'unverified'"],
    ['treatments', 'medical_reviewed_at', 'DATETIME NULL'],
    ['treatments', 'source_references', 'TEXT NULL'],
    ['eye_conditions', 'medical_reviewed_at', 'DATETIME NULL'],
    ['eye_conditions', 'source_references', 'TEXT NULL'],
    ['blog_posts', 'medical_reviewed_at', 'DATETIME NULL'],
    ['blog_posts', 'source_references', 'TEXT NULL'],
    ['diagnostic_tests', 'medical_reviewer', 'VARCHAR(150) NULL'],
    ['diagnostic_tests', 'medical_reviewed_at', 'DATETIME NULL'],
    ['diagnostic_tests', 'source_references', 'TEXT NULL'],
    ['diagnostic_tests', 'verification_status', "ENUM('unverified','verified') DEFAULT 'unverified'"],
    ['faqs', 'medical_reviewer', 'VARCHAR(150) NULL'],
    ['faqs', 'medical_reviewed_at', 'DATETIME NULL'],
    ['faqs', 'source_references', 'TEXT NULL'],
    ['videos', 'medical_reviewer', 'VARCHAR(150) NULL'],
    ['videos', 'medical_reviewed_at', 'DATETIME NULL'],
    ['videos', 'source_references', 'TEXT NULL'],
    ['clinic_locations', 'verification_status', "ENUM('unverified','verified') DEFAULT 'unverified'"],
    ['galleries', 'caption', 'TEXT NULL'],
    ['galleries', 'alt_text', 'VARCHAR(255) NULL'],
    ['galleries', 'consent_verified', 'TINYINT(1) DEFAULT 0'],
] as [$table, $column, $definition]) {
    $addColumn($pdo, $table, $column, $definition);
}

foreach (['treatments', 'eye_conditions', 'blog_posts', 'diagnostic_tests', 'faqs', 'videos'] as $table) {
    $pdo->exec("ALTER TABLE `$table` MODIFY status ENUM('draft','review','published','archived') DEFAULT 'draft'");
}
$pdo->exec("UPDATE treatments SET status='review', medical_reviewer=NULL WHERE status='published' AND (medical_reviewed_at IS NULL OR source_references IS NULL OR source_references='')");
$pdo->exec("UPDATE eye_conditions SET status='review', medical_reviewer=NULL WHERE status='published' AND (medical_reviewed_at IS NULL OR source_references IS NULL OR source_references='')");
$pdo->exec("UPDATE blog_posts SET status='review', author='Vision Plus Eye Centre Patient Education', medical_reviewer=NULL WHERE status='published' AND (medical_reviewed_at IS NULL OR source_references IS NULL OR source_references='')");
$pdo->exec("UPDATE diagnostic_tests SET status='review' WHERE status='published' AND (medical_reviewed_at IS NULL OR source_references IS NULL OR source_references='')");
$pdo->exec("UPDATE faqs SET status='review' WHERE status='published' AND (medical_reviewer IS NULL OR medical_reviewed_at IS NULL OR source_references IS NULL OR source_references='')");
$pdo->exec("UPDATE videos SET status='review' WHERE status='published' AND (medical_reviewer IS NULL OR medical_reviewed_at IS NULL OR source_references IS NULL OR source_references='')");
$pdo->exec("UPDATE website_settings SET setting_value='Eye-care consultation|Other eye concern' WHERE setting_key='appointment_categories' AND setting_value LIKE '%LASIK consultation%'");
$seoCopyUpdates = [
    ['/', 'Dr. Ritu Aurora | Cataract & Refractive Specialist in Noida', 'Dr. Ritu Aurora | Ophthalmologist & Eye Surgeon', 'Dr. Ritu Aurora — Medical Director & Cataract & Refractive Consultant at Vision Plus Eye Centre, Noida. Cataract surgery, LASIK, ICL consultations. Book an appointment.', 'Dr. Ritu Aurora is Medical Director and Cataract & Refractive Consultant at Vision Plus Eye Centre, Noida. Request a consultation through the clinic.'],
    ['/appointment.php', 'Book an Appointment with Dr. Ritu Aurora | Noida', 'Request an Appointment | Dr. Ritu Aurora', 'Request a consultation with Dr. Ritu Aurora at Vision Plus Eye Centre, Sector 51 Noida or Noida Extension. Cataract, LASIK, ICL consultations.', 'Submit a consultation request. The clinic will confirm available locations, timings and appointment details directly.'],
    ['/treatments.php', 'Eye Treatments in Noida | Dr. Ritu Aurora', 'Eye Treatment Information | Dr. Ritu Aurora', 'Explore cataract surgery, IOL options, LASIK, ICL, astigmatism correction and comprehensive eye care with Dr. Ritu Aurora, Noida.', 'Treatment information will be published after clinical review and confirmation by the clinic.'],
    ['/conditions.php', 'Eye Conditions Library | Dr. Ritu Aurora', 'Eye Condition Information | Dr. Ritu Aurora', 'Learn about cataract, myopia, astigmatism, presbyopia, dry eye, keratoconus and other eye conditions — explained by Dr. Ritu Aurora, Noida.', 'Eye-condition information will be published after clinical review. Website information does not replace an individual consultation.'],
    ['/blog.php', 'Eye Health Blog | Dr. Ritu Aurora', 'Patient Education | Dr. Ritu Aurora', 'Patient education articles on cataract surgery, lens options, LASIK, ICL and eye health by Dr. Ritu Aurora, Vision Plus Eye Centre Noida.', 'Patient-education articles will be listed after clinical review and approval by the clinic.'],
    ['/locations.php', 'Clinic Locations — Sector 51 Noida & Noida Extension | Vision Plus', 'Clinic Locations | Vision Plus Eye Centre', 'Vision Plus Eye Centre locations in Sector 51 Noida and Greater Noida West. Addresses, timings and directions.', 'Verified clinic addresses, contact details and opening hours will be published after confirmation.'],
    ['/contact.php', 'Contact Dr. Ritu Aurora | Vision Plus Eye Centre Noida', 'Contact the Clinic | Vision Plus Eye Centre', 'Contact Vision Plus Eye Centre, Noida. Appointment desk: +91 8800313134.', 'Send an enquiry using the website form. Verified clinic contact details will appear after confirmation.'],
    ['/research.php', 'Research & Publications | Dr. Ritu Aurora', 'Professional Contributions | Dr. Ritu Aurora', 'Verified professional publications and research by Dr. Ritu Aurora.', 'Professional contributions and publications will be listed after verification.'],
    ['/videos.php', 'Eye-Care Videos | Vision Plus Eye Centre', 'Educational Videos | Vision Plus Eye Centre', 'Clinic-approved educational videos about eye health and treatment options.', 'Clinic-approved educational videos will be listed here after review.'],
];
$seoUpdate = $pdo->prepare('UPDATE seo_metadata SET meta_title=?, meta_description=? WHERE page_path=? AND meta_title=? AND meta_description=?');
foreach ($seoCopyUpdates as [$path, $oldTitle, $newTitle, $oldDescription, $newDescription]) {
    $seoUpdate->execute([$newTitle, $newDescription, $path, $oldTitle, $oldDescription]);
}
$pdo->exec("UPDATE navigation_items SET status='hidden' WHERE (menu_area='header' AND label='Cataract' AND url='/treatment.php?slug=cataract-surgery-noida') OR (menu_area='header' AND label='Refractive Surgery' AND url='/treatment.php?slug=lasik-surgery-noida') OR (menu_area='footer' AND label='LASIK in Noida' AND url='/treatment.php?slug=lasik-surgery-noida') OR (menu_area='footer' AND label='ICL Surgery' AND url='/treatment.php?slug=icl-surgery-noida')");
$pdo->exec("UPDATE navigation_items SET label='Eye Treatments',url='/treatments.php' WHERE menu_area='footer' AND label='Cataract Surgery' AND url='/treatment.php?slug=cataract-surgery-noida'");
$pdo->exec("UPDATE doctor_experience SET verification_status='verified' WHERE organization='Vision Plus Eye Centre' AND is_current=1 AND status='published'");
$pdo->exec("UPDATE doctor_profiles SET experience_statement='Current practice: Cataract & Refractive Consultant at Vision Plus Eye Centre, Noida.' WHERE id=1 AND (experience_statement IS NULL OR experience_statement LIKE 'Extensive clinical experience%')");
$pdo->exec("INSERT INTO roles (id,role_name,description) VALUES (6,'Doctor Admin','Review and approve clinical content') ON DUPLICATE KEY UPDATE role_name=VALUES(role_name),description=VALUES(description)");
$homeSections = [
    ['hero_claim', 'Hero heading', 'Clarity in Vision. Confidence in Care.', 1],
    ['hero_lead', 'Hero description', 'Explore personalised cataract and refractive eye-care consultations with individualised surgical planning, honest guidance and clear communication at every step.', 2],
    ['treatment_heading', 'Featured treatments heading', 'Cataract & Refractive Eye Care', 3],
    ['appointment_heading', 'Appointment call-to-action', 'Discuss Your Vision with Dr. Ritu Aurora', 4],
];
$sectionInsert = $pdo->prepare("INSERT INTO page_sections (page_slug,section_key,title,content,sort_order,visible) VALUES ('homepage',?,?,?,?,1) ON DUPLICATE KEY UPDATE section_key=VALUES(section_key)");
foreach ($homeSections as [$key, $title, $content, $order]) {
    $sectionInsert->execute([$key, $title, $content, $order]);
}
$pdo->exec("INSERT INTO navigation_items (menu_area,label,url,sort_order,status)
    SELECT 'header','Resources','/patient-resources.php',7,'published'
    WHERE NOT EXISTS (SELECT 1 FROM navigation_items WHERE menu_area='header' AND url='/patient-resources.php')");

$insert = $pdo->prepare('INSERT INTO schema_migrations (version) VALUES (?)');
$insert->execute([$version]);
echo "Applied migration $version.\n";
