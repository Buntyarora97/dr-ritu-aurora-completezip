# Installation Guide

## 1. Upload
Upload all files to your hosting. Point the domain's **document root to the `public/` folder** (recommended). If your host only serves from the web root, keep the structure as-is — the root `.htaccess` denies access to app files, but a dedicated docroot is safer.

## 2. Database
Create a MySQL database, then import in order:
```
mysql -u USER -p DBNAME < database/schema.sql
mysql -u USER -p DBNAME < database/seed.sql
```
(or use phpMyAdmin → Import)

## 3. Configuration
```
cp .env.example .env
```
Edit `.env`:
```
DB_HOST=localhost
DB_NAME=your_db
DB_USER=your_user
DB_PASS=your_pass
APP_URL=https://www.drrituaurora.in
APP_ENV=production
```

## 4. First admin (never ship a hardcoded password)
```
php scripts/create-admin.php "Clinic Admin" admin@yourdomain.in YourStrongPass123
```

## 5. Go live
- Visit `https://your-domain/` — website
- Visit `https://your-domain/admin/login.php` — admin panel
- Ensure HTTPS is enforced; `secure` session cookies activate automatically on HTTPS.
- Add a cron job for periodic database backups (store outside web root):
```
0 3 * * * mysqldump -u USER -p'PASS' DBNAME > /home/USER/backups/site_$(date +\%F).sql
```

## Post-launch checklist
- [ ] Upload authorised photos of Dr. Ritu Aurora (Admin → Doctor Profile)
- [ ] Confirm & publish verification records (MBBS year, fellowship, registration, FICCI contribution)
- [ ] Update appointment categories, phone numbers and WhatsApp number in Settings
- [ ] Submit sitemap.php to Google Search Console
- [ ] Test appointment flow end-to-end
