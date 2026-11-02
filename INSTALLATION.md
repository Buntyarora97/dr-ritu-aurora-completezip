# Installation Guide

## 1. Upload
Upload the project to a PHP 8.2+ host with the PDO MySQL extension. The app has public pages in `public/` and the protected admin panel in the sibling `admin/` directory. For Apache, use the project root as the document root and keep the included root `.htaccess` enabled; it routes public requests to `public/` and denies access to app code, SQL, scripts, uploads, and internal admin include files. For Nginx, configure equivalent routing and deny rules before launch. Do not expose the project root without those protections.

## 2. Database
Create a MySQL 8 database and database user with access to it. Import the schema, then the seed data:
```
mysql -u USER -p < database/schema.sql
mysql -u USER -p dr_ritu_aurora < database/seed.sql
php scripts/migrate.php
```
(The schema creates and selects `dr_ritu_aurora`; adjust the SQL if using a different database name.)
The migration adds the clinical-review gates and does not publish imported medical copy until review metadata is present.

## 3. Configuration
```
cp .env.example .env
```
Edit `.env`:
```
DB_HOST=127.0.0.1
DB_NAME=your_db
DB_USER=your_user
DB_PASS=your_pass
APP_URL=https://your-domain.example
APP_ENV=production
```
Use a non-empty, unique database password. On Replit, put production database credentials and `APP_URL` in Replit Secrets rather than committing `.env`.

## 4. First administrator
```
php scripts/create-admin.php "Clinic Admin" admin@yourdomain.in
```
The script prompts for a password without echoing it. Choose a unique password of at least 12 characters. Never commit credentials or use a shared default password.
The first account is a Super Admin. A Super Admin can create a separate Doctor Admin account for clinical review and publishing; Content Editors can prepare drafts but cannot approve clinical content.

## 5. Go live
- Visit `https://your-domain/` — website
- Visit `https://your-domain/admin/login.php` — admin panel
- Enforce HTTPS; secure session cookies and HSTS activate for HTTPS requests.
- Restrict database access to the application and use a managed backup policy. Store encrypted backups outside the web root and never in the public directory.
```
mysqldump --defaults-extra-file=/secure/path/mysql-client.cnf dr_ritu_aurora > /secure/backups/site_$(date +\%F).sql
```

## Post-launch checklist
- [ ] Upload authorised photos of Dr. Ritu Aurora (Admin → Doctor Profile)
- [ ] Confirm pending credentials, historical roles, memberships, and contributions before publishing
- [ ] Have a Doctor Admin review and publish patient-facing treatments, conditions, FAQs, videos, diagnostic information, and articles
- [ ] Confirm clinic addresses, hours, appointment contact details, and doctor availability
- [ ] Update appointment categories, contact details, and approved brand colours in Settings
- [ ] Submit sitemap.php to Google Search Console
- [ ] Test appointment flow end-to-end
