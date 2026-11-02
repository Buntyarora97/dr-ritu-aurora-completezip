# Testing and launch-readiness report

Checked on 2026-11-02 in the Replit development environment.

## Verified

- PHP syntax validation passed for all application PHP files; `scripts/dev.sh` passed `bash -n`.
- The `Start application` workflow started PHP 8.2 and applied migrations through `004_review_safe_public_metadata`.
- Public pages and clean routes returned HTTP 200: home, treatments, eye conditions, diagnostics, patient resources, achievements, blog, appointment, gallery, qualifications, doctor profile, contact, robots.txt and sitemap.
- The admin login page returned HTTP 200. An unauthenticated dashboard request redirected to login.
- Requests for application internals and private routes (`/app`, `/database`, `/scripts`, `/storage`, and admin include files) returned HTTP 404.
- Database checks confirmed imported treatment, condition, blog, FAQ and diagnostic records remain pending medical review; imported clinic locations remain unverified. The public pages do not expose unconfirmed address, hours, contact, procedure, or SEO claims.
- Robots.txt and sitemap returned successfully; sitemap XML parsed and listed 19 public URLs with an absolute canonical origin.
- Appointment form submission was exercised with a pending clinic location, stored as a new request with a null location, then the temporary test record was removed.
- Desktop and mobile public previews and the appointment form rendered. No inline JavaScript event handlers or `javascript:` URLs were found.

## Not verified or still pending

- The signed-in admin dashboard and its save flows were not tested because no administrator account was seeded. Create the first Super Admin from the CLI using `scripts/create-admin.php`.
- Appointment confirmation/contact handling, status changes, and notifications were not exercised end-to-end.
- Clinic review is still required for patient-facing clinical copy, current location and contact details, doctor availability, credentials and all educational media. A Super Admin must verify clinic locations before their details are shown publicly.
- The clinic has not supplied an authorised doctor photograph. The page correctly displays a placeholder.
- No automated test suite exists yet. Before production, test the appointment lifecycle, role permissions, uploads and database backup/restore against clinic-approved data.
