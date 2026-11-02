# Dr. Ritu Aurora — Personal Website

Complete Core PHP 8 + MySQL 8 personal doctor website for **Dr. Ritu Aurora** — Medical Director, Cataract & Refractive Consultant, Vision Plus Eye Centre, Noida.

## What's included
- Premium responsive public website (pure HTML5/CSS3, no JS frameworks)
- Database-driven treatments (12) & eye conditions (12) libraries
- Patient education blog with pagination
- Full appointment enquiry system (CSRF-protected, unique references, status workflow)
- Custom PHP admin panel: dashboard, appointments, treatments/conditions/blog CRUD, FAQs, testimonials approval, doctor profile, settings & SEO, users & roles, audit logs
- MySQL schema (34 tables) + full seed content
- Security: PDO prepared statements, password_hash, CSRF, role-based access, secure uploads

## Requirements
PHP 8.2+, MySQL 8, Apache/Nginx. No Composer, no npm.

## Quick start
See INSTALLATION.md. In short:
1. Point docroot to `public/`
2. Import `database/schema.sql` then `database/seed.sql`
3. Configure `.env`
4. `php scripts/create-admin.php "Name" email pass`

## Notes
- Doctor photographs are placeholders — upload real authorised images via Admin → Doctor Profile.
- Pending clinic verifications are tracked in the `verification_records` table (MBBS year, Iladevi fellowship, registration, FICCI 2009 contribution). Publish only after confirmation.
