#!/usr/bin/env python3
"""Build a credential-free Hostinger upload archive from the current website."""
from pathlib import Path
import hashlib
import json
import shutil
import subprocess
import zipfile

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "generated-artifacts"
STAGE = OUT / "hostinger-package"
ZIP = OUT / "Dr-Ritu-Aurora-Hostinger-Final.zip"

HTACCESS = """Options -Indexes
DirectoryIndex index.php
RewriteEngine On

# Never expose configuration, database exports or application internals.
RewriteRule ^(?:app|database|scripts|storage|public|attached_assets|generated-artifacts|\\.git|\\.local|\\.agents)(?:/|$) - [F,L,NC]
RewriteRule ^admin/_(?:header|footer|managed-content)\\.php$ - [F,L,NC]
<FilesMatch "^(?:\\..*|.*\\.(?:sql|md|log|bak|ini|conf|json|zip))$">
  Require all denied
</FilesMatch>

# Existing admin endpoints stay at /admin/; all public routes use the same
# source-aware dispatcher as the verified preview, including assets and 404s.
RewriteRule ^admin/?$ admin/login.php [L,QSA]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^ index.php [L,QSA]
"""

GUIDE = """# Hostinger installation — Dr. Ritu Aurora

## Before upload
This is the current PHP website, not a WordPress theme or a static HTML export.
Use PHP 8.2 or newer with PDO MySQL, mbstring, fileinfo and an Apache/LiteSpeed
hosting plan that permits .htaccess rewrite rules. No npm/Composer build is needed.
Back up any existing website and database before replacing anything.

## 1. Upload files
In Hostinger hPanel, open the website's File Manager and public_html folder.
Upload Dr-Ritu-Aurora-Hostinger-Final.zip and extract its CONTENTS directly into
public_html. index.php, .htaccess, public/, app/ and admin/ must be siblings,
not inside an extra ZIP-name folder. Keep the supplied folder structure.
Remove the uploaded ZIP from public_html after extraction.
Do not change the document root to public/; the root dispatcher is required.

## 2. Create a fresh database and import
Create a MySQL/MariaDB database and user in hPanel. Give the user access.
Open phpMyAdmin for that NEW EMPTY database and import database/hostinger.sql.
This SQL contains the CURRENT migrated structure and website content.
It does not create/select a database with a fixed name.
Do NOT additionally import schema.sql or seed.sql or run migrations for this
initial import. The original seed files are deliberately not included.
The export contains no admin accounts/password hashes, audit history,
appointments, appointment notes/history, enquiries, or content revisions.
Create a new administrator separately if you need the admin panel.

## 3. Configure privately
Copy .env.example to .env in public_html using File Manager's hidden-file option.
Replace all placeholders with the actual hPanel database details and your own
HTTPS domain; no quotes around the values. DB_HOST is normally localhost,
but use the hostname supplied by Hostinger.
Never share .env or database passwords in chat. Keep file permissions restricted
to the hosting account (for example 600, or 640 if the host requires it).
Do not use development mode or a blank database password.
Enable the domain's SSL certificate before testing the production URL.

## 4. Optional admin setup using SSH/Terminal
From public_html:
    php scripts/create-admin.php "Clinic Admin" admin@YOUR-DOMAIN
Enter a NEW unique password (12+ characters) when prompted.
The password is not included in the ZIP. Do not put it in the command line.
The login page is /admin/login.php. If your hosting plan has no SSH/Terminal,
ask the hosting administrator to run this command securely; there is no public
web installer or shared default admin password in this package.

## 5. Permissions
Folders: normally 755. Files: normally 644. Never use 777.
storage/uploads must be writable by PHP if admin image uploads are used.
Private upload storage remains blocked from direct web access.

## 6. Final checks on YOUR Hostinger domain
- Homepage: correct latest hero, photo crop, menus, services, treatments and FAQ.
- /about-dr-ritu-aurora/, /patient-guides/, /faq/, /glaucoma-surgery-noida/
  and /contact-dr-ritu-aurora-noida/ load with their supplied document content.
- /gallery/ images and CSS/JS load, mobile menu opens and closes.
- Booking, telephone, WhatsApp and contact links go to the intended destination.
- /robots.txt and /sitemap.xml reflect the intended approved indexing policy.
- Requests to /.env, /database/hostinger.sql and /app/config/config.php
  must be denied (403/404), never reveal file contents.
- Missing paths should return an actual 404.
- Create a test appointment/enquiry only with your own test details and confirm
  it reaches the intended admin workflow. No email delivery service is added.

Existing clinical/legal approval and noindex settings are preserved, not
automatically approved by exporting. Public Word-document pages remain present.
If your domain differs from drrituaurora.com, review the explicit canonical/
robots/sitemap references with your developer before requesting indexing.

## What has and has not been verified
PHP syntax and archive integrity have been checked. The SQL was imported into
a temporary fresh MariaDB database; all 38 DOCX routes returned HTTP 200 with
an H1 using the packaged dispatcher. CSS/JS, clinic photo, gallery, admin login,
missing-page behavior and private-path denial were checked with PHP's test
server. All seven private-data tables were confirmed empty in the import.
This ZIP is NOT already deployed on Hostinger, and the local PHP server test
does not validate Apache/LiteSpeed .htaccess handling.
Hostinger PHP extensions, database credentials, permissions, SSL, rewrite
configuration and real-domain behavior can only be confirmed after upload.

Database exports and this guide are blocked by the included .htaccess, but
remove database/hostinger.sql from the hosting account after successful import
and keep a private backup outside public_html.
"""

ENV_EXAMPLE = """APP_ENV=production
APP_URL=https://YOUR-DOMAIN
DB_HOST=localhost
DB_NAME=YOUR_HOSTINGER_DATABASE
DB_USER=YOUR_HOSTINGER_DATABASE_USER
DB_PASS=REPLACE_WITH_YOUR_DATABASE_PASSWORD
DB_CHARSET=utf8mb4
"""


def main():
    OUT.mkdir(exist_ok=True)
    if STAGE.exists():
        shutil.rmtree(STAGE)
    STAGE.mkdir()
    for folder in ("app", "admin", "public"):
        shutil.copytree(ROOT / folder, STAGE / folder)
    (STAGE / "scripts").mkdir()
    for name in ("router.php", "create-admin.php"):
        shutil.copy2(ROOT / "scripts" / name, STAGE / "scripts" / name)
    (STAGE / "storage/uploads").mkdir(parents=True)
    (STAGE / "storage/uploads/.gitkeep").touch()
    (STAGE / "database").mkdir()
    (STAGE / ".htaccess").write_text(HTACCESS)
    (STAGE / ".env.example").write_text(ENV_EXAMPLE)
    (STAGE / "HOSTINGER-SETUP.md").write_text(GUIDE)
    (STAGE / "index.php").write_text(
        "<?php\ndeclare(strict_types=1);\nrequire __DIR__ . '/scripts/router.php';\n"
    )

    # Local development DB only. No secret lookup or credentials are read.
    client = ["-h127.0.0.1", "-P3307", "-uroot"]
    db = "dr_ritu_aurora"
    tables = subprocess.check_output(
        ["mariadb", *client, "-N", db, "-e", "SHOW TABLES"], text=True
    ).splitlines()
    private = {
        "admin_users", "admin_audit_logs", "appointments", "appointment_notes",
        "appointment_status_history", "contact_enquiries", "content_revisions",
    }
    public_tables = [t for t in tables if t not in private]
    dump = ["mariadb-dump", *client, "--default-character-set=utf8mb4",
            "--skip-comments", "--skip-add-locks", "--skip-lock-tables",
            "--single-transaction", "--no-tablespaces"]
    schema = subprocess.check_output([*dump, "--no-data", db], text=True)
    data = subprocess.check_output(
        [*dump, "--no-create-info", "--skip-triggers", "--hex-blob", db, *public_tables],
        text=True,
    )
    # The MariaDB CLI sandbox directive is not understood by all import clients.
    schema = "\n".join(line for line in schema.splitlines()
                       if "enable the sandbox mode" not in line)
    data = "\n".join(line for line in data.splitlines()
                     if "enable the sandbox mode" not in line)
    (STAGE / "database/hostinger.sql").write_text(
        "-- Fresh database import; website content only; no login credentials.\n"
        + schema + "\n" + data + "\n"
    )
    files = sorted(p for p in STAGE.rglob("*") if p.is_file())
    manifest = {
        "description": "Hostinger upload package of current website",
        "excluded_private_tables": sorted(private),
        "files": {
            p.relative_to(STAGE).as_posix(): hashlib.sha256(p.read_bytes()).hexdigest()
            for p in files
        },
    }
    (STAGE / "PACKAGE-MANIFEST.json").write_text(json.dumps(manifest, indent=2))
    with zipfile.ZipFile(ZIP, "w", zipfile.ZIP_DEFLATED) as archive:
        for file in sorted(STAGE.rglob("*")):
            if file.is_file():
                archive.write(file, file.relative_to(STAGE).as_posix())
    with zipfile.ZipFile(ZIP) as archive:
        assert archive.testzip() is None
        assert ".env" not in archive.namelist()
        assert "public/assets/js/header-navigation.js" in archive.namelist()
        assert "public/assets/js/home-treatment-carousel.js" in archive.namelist()
    print(f"Created {ZIP.relative_to(ROOT)} ({ZIP.stat().st_size:,} bytes)")
    print(f"Packaged {len(files) + 1} files; {len(public_tables)} content tables.")


if __name__ == "__main__":
    main()
