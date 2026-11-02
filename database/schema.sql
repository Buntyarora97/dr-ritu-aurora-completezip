-- ============================================================
-- Dr. Ritu Aurora — Personal Website Database Schema
-- MySQL 8 | InnoDB | utf8mb4
-- ============================================================
CREATE DATABASE IF NOT EXISTS dr_ritu_aurora CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dr_ritu_aurora;

SET FOREIGN_KEY_CHECKS = 0;

-- ---------- Roles & Admin ----------
CREATE TABLE roles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role_name VARCHAR(50) NOT NULL UNIQUE,
  description VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE admin_users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role_id INT UNSIGNED NOT NULL,
  status ENUM('active','disabled') NOT NULL DEFAULT 'active',
  last_login DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE admin_audit_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  action VARCHAR(100) NOT NULL,
  entity VARCHAR(100) NULL,
  entity_id INT UNSIGNED NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_audit_user (user_id), INDEX idx_audit_entity (entity, entity_id)
) ENGINE=InnoDB;

-- ---------- Doctor ----------
CREATE TABLE doctor_profiles (
  id TINYINT UNSIGNED PRIMARY KEY DEFAULT 1,
  full_name VARCHAR(150) NOT NULL,
  designation VARCHAR(200) NOT NULL,
  subtitle VARCHAR(200) NULL,
  short_bio TEXT NULL,
  full_bio TEXT NULL,
  experience_statement VARCHAR(255) NULL,
  clinical_expertise TEXT NULL,
  photo VARCHAR(255) NULL,
  hero_photo VARCHAR(255) NULL,
  registration_council VARCHAR(150) NULL,
  registration_number VARCHAR(50) NULL,
  registration_year SMALLINT NULL,
  phone VARCHAR(30) NULL,
  email VARCHAR(150) NULL,
  meta_title VARCHAR(200) NULL,
  meta_description VARCHAR(300) NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE doctor_qualifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  degree VARCHAR(150) NOT NULL,
  institution VARCHAR(200) NULL,
  year SMALLINT NULL,
  description TEXT NULL,
  certificate_image VARCHAR(255) NULL,
  verification_status ENUM('unverified','verified') DEFAULT 'unverified',
  sort_order INT DEFAULT 0,
  status ENUM('draft','published','archived') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE doctor_fellowships (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  institution VARCHAR(200) NOT NULL,
  year SMALLINT NULL,
  description TEXT NULL,
  certificate_image VARCHAR(255) NULL,
  verification_status ENUM('unverified','verified') DEFAULT 'unverified',
  sort_order INT DEFAULT 0,
  status ENUM('draft','published','archived') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) Engine=InnoDB;

CREATE TABLE doctor_experience (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role VARCHAR(150) NOT NULL,
  organization VARCHAR(200) NOT NULL,
  start_year SMALLINT NULL,
  end_year SMALLINT NULL,
  is_current TINYINT(1) DEFAULT 0,
  description TEXT NULL,
  verification_status ENUM('unverified','verified') DEFAULT 'unverified',
  sort_order INT DEFAULT 0,
  status ENUM('draft','published','archived') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE doctor_memberships (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization VARCHAR(200) NOT NULL,
  membership_type VARCHAR(100) NULL,
  verification_status ENUM('unverified','verified') DEFAULT 'unverified',
  status ENUM('draft','published','archived') DEFAULT 'draft',
  sort_order INT DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE doctor_awards (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  awarding_body VARCHAR(200) NULL,
  year SMALLINT NULL,
  description TEXT NULL,
  category VARCHAR(100) NULL,
  evidence TEXT NULL,
  certificate_image VARCHAR(255) NULL,
  verification_status ENUM('unverified','verified') DEFAULT 'unverified',
  status ENUM('draft','published','archived') DEFAULT 'draft',
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE doctor_contributions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(250) NOT NULL,
  body VARCHAR(200) NULL,
  year SMALLINT NULL,
  description TEXT NULL,
  source_url VARCHAR(255) NULL,
  verification_status ENUM('unverified','verified') DEFAULT 'unverified',
  status ENUM('draft','published','archived') DEFAULT 'draft',
  sort_order INT DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE doctor_publications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(300) NOT NULL,
  journal VARCHAR(200) NULL,
  year SMALLINT NULL,
  co_authors TEXT NULL,
  source_url VARCHAR(255) NULL,
  doi VARCHAR(150) NULL,
  summary TEXT NULL,
  category VARCHAR(100) NULL,
  verification_status ENUM('unverified','verified') DEFAULT 'unverified',
  status ENUM('draft','published','archived') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- Treatments ----------
CREATE TABLE treatment_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(150) NOT NULL UNIQUE,
  sort_order INT DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE treatments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NULL,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  summary TEXT NULL,
  hero_image VARCHAR(255) NULL,
  overview TEXT NULL,
  symptoms TEXT NULL,
  indications TEXT NULL,
  diagnostics TEXT NULL,
  procedure_details TEXT NULL,
  benefits TEXT NULL,
  risks TEXT NULL,
  recovery TEXT NULL,
  cost_notes TEXT NULL,
  provider_type ENUM('doctor','clinic_team','education','pending') DEFAULT 'pending',
  medical_reviewer VARCHAR(150) NULL,
  medical_reviewed_at DATETIME NULL,
  source_references TEXT NULL,
  status ENUM('draft','review','published','archived') DEFAULT 'draft',
  sort_order INT DEFAULT 0,
  meta_title VARCHAR(200) NULL,
  meta_description VARCHAR(300) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES treatment_categories(id) ON DELETE SET NULL,
  INDEX idx_treat_status (status), INDEX idx_treat_cat (category_id)
) ENGINE=InnoDB;

-- ---------- Eye Conditions ----------
CREATE TABLE condition_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(150) NOT NULL UNIQUE,
  sort_order INT DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE eye_conditions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NULL,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  summary TEXT NULL,
  description TEXT NULL,
  symptoms TEXT NULL,
  causes TEXT NULL,
  risk_factors TEXT NULL,
  diagnosis TEXT NULL,
  treatment_options TEXT NULL,
  complications TEXT NULL,
  when_to_seek TEXT NULL,
  prevention TEXT NULL,
  medical_reviewer VARCHAR(150) NULL,
  medical_reviewed_at DATETIME NULL,
  source_references TEXT NULL,
  status ENUM('draft','review','published','archived') DEFAULT 'draft',
  sort_order INT DEFAULT 0,
  meta_title VARCHAR(200) NULL,
  meta_description VARCHAR(300) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES condition_categories(id) ON DELETE SET NULL,
  INDEX idx_cond_status (status)
) ENGINE=InnoDB;

CREATE TABLE treatment_condition_relations (
  treatment_id INT UNSIGNED NOT NULL,
  condition_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (treatment_id, condition_id),
  FOREIGN KEY (treatment_id) REFERENCES treatments(id) ON DELETE CASCADE,
  FOREIGN KEY (condition_id) REFERENCES eye_conditions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE diagnostic_tests (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT NULL,
  image VARCHAR(255) NULL,
  medical_reviewer VARCHAR(150) NULL,
  medical_reviewed_at DATETIME NULL,
  source_references TEXT NULL,
  verification_status ENUM('unverified','verified') DEFAULT 'unverified',
  status ENUM('draft','review','published','archived') DEFAULT 'draft',
  sort_order INT DEFAULT 0
) ENGINE=InnoDB;

-- ---------- Blog ----------
CREATE TABLE blog_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE blog_posts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NULL,
  title VARCHAR(250) NOT NULL,
  slug VARCHAR(250) NOT NULL UNIQUE,
  excerpt TEXT NULL,
  body MEDIUMTEXT NULL,
  featured_image VARCHAR(255) NULL,
  author VARCHAR(120) NULL,
  medical_reviewer VARCHAR(150) NULL,
  medical_reviewed_at DATETIME NULL,
  source_references TEXT NULL,
  status ENUM('draft','review','published','archived') DEFAULT 'draft',
  published_at DATETIME NULL,
  meta_title VARCHAR(200) NULL,
  meta_description VARCHAR(300) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES blog_categories(id) ON DELETE SET NULL,
  INDEX idx_post_status (status)
) ENGINE=InnoDB;

-- ---------- Media / Videos / Gallery ----------
CREATE TABLE media_library (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  file_path VARCHAR(255) NOT NULL,
  file_type VARCHAR(50) NULL,
  caption VARCHAR(255) NULL,
  alt_text VARCHAR(255) NULL,
  uploaded_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE videos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  category VARCHAR(100) NULL,
  description TEXT NULL,
  thumbnail VARCHAR(255) NULL,
  video_url VARCHAR(255) NULL,
  featured TINYINT(1) DEFAULT 0,
  medical_reviewer VARCHAR(150) NULL,
  medical_reviewed_at DATETIME NULL,
  source_references TEXT NULL,
  status ENUM('draft','review','published','archived') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE galleries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  image VARCHAR(255) NULL,
  caption TEXT NULL,
  alt_text VARCHAR(255) NULL,
  consent_verified TINYINT(1) DEFAULT 0,
  category VARCHAR(100) NULL,
  sort_order INT DEFAULT 0,
  status ENUM('draft','published','archived') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- Testimonials & FAQs ----------
CREATE TABLE testimonials (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reviewer_name VARCHAR(120) NOT NULL,
  review_text TEXT NOT NULL,
  source VARCHAR(120) NULL,
  review_date DATE NULL,
  consent_verified TINYINT(1) DEFAULT 0,
  status ENUM('draft','published','archived') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE faqs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  page_type ENUM('homepage','general','treatment','condition','appointment') DEFAULT 'general',
  ref_id INT UNSIGNED NULL,
  question VARCHAR(300) NOT NULL,
  answer TEXT NOT NULL,
  sort_order INT DEFAULT 0,
  medical_reviewer VARCHAR(150) NULL,
  medical_reviewed_at DATETIME NULL,
  source_references TEXT NULL,
  status ENUM('draft','review','published','archived') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_faq_type (page_type, ref_id)
) ENGINE=InnoDB;

-- ---------- Appointments ----------
CREATE TABLE clinic_locations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  address TEXT NOT NULL,
  phone1 VARCHAR(30) NULL,
  phone2 VARCHAR(30) NULL,
  email VARCHAR(150) NULL,
  verification_status ENUM('unverified','verified') DEFAULT 'unverified',
  hours_weekday VARCHAR(150) NULL,
  hours_sunday VARCHAR(150) NULL,
  map_link VARCHAR(255) NULL,
  image VARCHAR(255) NULL,
  doctor_availability_note VARCHAR(255) NULL,
  sort_order INT DEFAULT 0,
  status ENUM('draft','published','archived') DEFAULT 'draft'
) ENGINE=InnoDB;

CREATE TABLE doctor_availability (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  location_id INT UNSIGNED NOT NULL,
  weekday TINYINT NOT NULL COMMENT '0=Sunday..6=Saturday',
  time_from TIME NULL,
  time_to TIME NULL,
  notes VARCHAR(255) NULL,
  FOREIGN KEY (location_id) REFERENCES clinic_locations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE appointments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(30) NOT NULL UNIQUE,
  patient_name VARCHAR(120) NOT NULL,
  mobile VARCHAR(20) NOT NULL,
  email VARCHAR(150) NULL,
  location_id INT UNSIGNED NULL,
  requested_doctor VARCHAR(120) DEFAULT 'Dr. Ritu Aurora',
  category VARCHAR(100) NULL,
  preferred_date DATE NULL,
  preferred_time VARCHAR(50) NULL,
  message TEXT NULL,
  consent_communication TINYINT(1) DEFAULT 0,
  privacy_ack TINYINT(1) DEFAULT 0,
  status ENUM('new','contacted','pending_confirmation','confirmed','rescheduled','completed','cancelled','no_response') DEFAULT 'new',
  assigned_to INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (location_id) REFERENCES clinic_locations(id) ON DELETE SET NULL,
  INDEX idx_appt_status (status), INDEX idx_appt_date (preferred_date)
) ENGINE=InnoDB;

CREATE TABLE appointment_status_history (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  appointment_id BIGINT UNSIGNED NOT NULL,
  old_status VARCHAR(30) NULL,
  new_status VARCHAR(30) NOT NULL,
  changed_by INT UNSIGNED NULL,
  note VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE appointment_notes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  appointment_id BIGINT UNSIGNED NOT NULL,
  note TEXT NOT NULL,
  added_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE contact_enquiries (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NULL,
  phone VARCHAR(30) NULL,
  subject VARCHAR(150) NULL,
  message TEXT NOT NULL,
  status ENUM('new','replied','closed') DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- Site structure ----------
CREATE TABLE navigation_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  menu_area ENUM('header','footer') DEFAULT 'header',
  label VARCHAR(100) NOT NULL,
  url VARCHAR(255) NOT NULL,
  sort_order INT DEFAULT 0,
  status ENUM('published','hidden') DEFAULT 'published'
) ENGINE=InnoDB;

CREATE TABLE website_settings (
  setting_key VARCHAR(100) PRIMARY KEY,
  setting_value TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE seo_metadata (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  page_path VARCHAR(200) NOT NULL UNIQUE,
  meta_title VARCHAR(200) NULL,
  meta_description VARCHAR(300) NULL,
  canonical VARCHAR(255) NULL,
  og_image VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE redirect_rules (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  old_url VARCHAR(255) NOT NULL,
  new_url VARCHAR(255) NOT NULL,
  status_code SMALLINT DEFAULT 301,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  body MEDIUMTEXT NULL,
  status ENUM('draft','published','archived') DEFAULT 'draft',
  meta_title VARCHAR(200) NULL,
  meta_description VARCHAR(300) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE page_sections (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  page_slug VARCHAR(150) NOT NULL,
  section_key VARCHAR(100) NOT NULL,
  title VARCHAR(200) NULL,
  content TEXT NULL,
  sort_order INT DEFAULT 0,
  visible TINYINT(1) DEFAULT 1,
  UNIQUE KEY uq_section (page_slug, section_key)
) ENGINE=InnoDB;

CREATE TABLE content_revisions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  entity_type VARCHAR(60) NOT NULL,
  entity_id INT UNSIGNED NOT NULL,
  revision_data JSON NULL,
  revised_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_rev_entity (entity_type, entity_id)
) ENGINE=InnoDB;

CREATE TABLE verification_records (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  entity_type VARCHAR(60) NOT NULL,
  entity_id INT UNSIGNED NOT NULL,
  item VARCHAR(200) NOT NULL,
  source VARCHAR(200) NULL,
  source_url VARCHAR(255) NULL,
  verified_date DATE NULL,
  confidence ENUM('low','medium','high') DEFAULT 'medium',
  approved_wording TEXT NULL,
  publication_status ENUM('internal','approved') DEFAULT 'internal',
  notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;
