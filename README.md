# Dr. Ritu Aurora — Personal Website

Core PHP 8.2+ and MySQL 8 personal website for **Dr. Ritu Aurora**, Medical Director and Cataract & Refractive Consultant at Vision Plus Eye Centre, Noida.

## What's included
- Responsive server-rendered public website (HTML5/CSS3, no JavaScript framework)
- Database-driven treatments (12) & eye conditions (12) libraries, held for medical review until approved
- Patient education blog, FAQs, diagnostic tests, resources, videos, gallery and verified professional profile pages
- Full appointment enquiry system (CSRF-protected, unique references, status workflow)
- Custom PHP admin panel: dashboard, appointments, treatments, conditions, blog, FAQs, consent-gated testimonials, videos, doctor profile, verification queue, settings & SEO, users & roles, audit logs
- MySQL schema and seed data with review gates for clinical content
- Security: PDO prepared statements, password hashing, CSRF, role checks, upload validation, form throttling and security headers

## Requirements
PHP 8.2+ with PDO MySQL, MySQL 8, Apache or Nginx. No Composer or npm dependencies.

## Quick start
On Replit, use the **Start application** workflow. It starts a loopback-only MariaDB development database, imports the schema and seed data on first run, and serves `public/` on port 5000. The development database lives in ignored `.dev-data/`.

For another host, see INSTALLATION.md. Configure the web server to route public pages through `public/` while allowing the protected `/admin/` area; deny direct access to project internals. Configure production MySQL credentials and an HTTPS `APP_URL`, import the schema and seed, then run `php scripts/create-admin.php "Name" email@example.com` and enter the password at the hidden prompt.

## Notes
- Doctor photographs remain placeholders until the clinic uploads an authorised original through Admin → Doctor Profile.
- Credentials and history not supported by the official source remain internal in the Verification Records queue. See VERIFICATION_REPORT.md.
- Clinic addresses, hours, and contact details remain hidden until a Super Admin verifies them under Admin → Clinic Locations. Appointment enquiries can be submitted while the location is pending confirmation.
- Imported educational copy is not represented as authored or medically reviewed by Dr. Aurora; the clinic must approve it before production launch. See TESTING_REPORT.md for current verification and limitations.
