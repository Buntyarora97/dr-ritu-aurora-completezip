# Replit project notes

## Run locally

- The app uses Core PHP 8.2+ and MySQL-compatible PDO. Do not migrate it to another database or frontend stack.
- The `Start application` workflow runs `bash scripts/dev.sh`, routes public and admin requests on port 5000, and starts MariaDB bound only to `127.0.0.1:3307`.
- On first run, the workflow initializes `.dev-data/mysql` and imports `database/schema.sql` and `database/seed.sql`. `.dev-data/` is ignored and must not be committed.
- The local development database is for preview and testing. Production should use MySQL 8 and production-only credentials configured outside source control.
- To create an administrator locally, run `php scripts/create-admin.php "Name" email@example.com`; the script prompts for the password without echoing it.

## Content and media safeguards

- Keep profile images as placeholders until the clinic uploads an authorised original.
- Do not publish pending credentials, registration details, memberships, historical roles, or contributions without clinic evidence.
- Imported patient-education copy is not attributed to Dr. Aurora as author or medical reviewer. Obtain clinical approval before production launch.
- Uploaded images are stored outside `public/` and served through `public/media.php`, which only allows validated image files.
