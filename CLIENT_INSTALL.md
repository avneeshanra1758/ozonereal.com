# Ozone Real Estate — Client Live Install Guide

Is package mein complete website + **live database dump** + seed data hai. Property photos Unsplash URLs se load hoti hain (internet chahiye). Local `uploads/` folders writable rakho taaki nayi images upload ho saken.

## Requirements

- PHP **8.0+** (8.1/8.2 recommended)
- MySQL **5.7+** / **8.0** or MariaDB
- Apache / Nginx with PHP
- Extensions: `pdo_mysql`, `curl`, `mbstring`, `gd` or `exif` (images), `json`

## Quick install (recommended)

1. **Zip extract** karke saari files hosting pe upload karo  
   - Document root = ye folder (jahan `index.php` hai)  
   - Ya subfolder: `public_html/ozone/`

2. Hosting panel mein **MySQL database + user** banao (full privileges).

3. **phpMyAdmin** → pehle **apna database select** karo (jaise `righ_ozo`) → **Import**  
   File: **`install/database_import.sql`** ← ye use karo (shared hosting ke liye)  
   (`database_full.sql` mat use karo — usme `CREATE DATABASE ozone_realestate` hai jo cPanel pe tables empty chhod sakta hai)

4. Browser mein kholo:  
   `https://yourdomain.com/install.php`  
   - APP URL: `https://yourdomain.com` (subfolder ho to `/ozone` bhi)  
   - DB host/port/name/user/password bharo → Save

5. Site open karo. Admin login:
   - Email: `admin@ozone.com`
   - Password: `admin123`  
   **Pehle password change karo.**

6. Security:
   - `install.php` **delete** kar do
   - `uploads/properties`, `uploads/media`, `uploads/blog` permissions `755` (folders) / writable

## Manual config (without install.php)

1. Copy `config/local.sample.php` → `config/local.php`
2. Values edit karo (`APP_URL`, DB_*)
3. Database import same: `install/database_full.sql`

## After go-live checklist

- [ ] Admin → Settings → phone, email, address
- [ ] Admin → Settings → **Razorpay** Key ID / Secret (Test then Live)
- [ ] Packages prices check
- [ ] Add real property photos from dashboard
- [ ] Change all demo user passwords
- [ ] SSL (HTTPS) on

## Demo logins (change on live)

| Role  | Email            | Password  |
|-------|------------------|-----------|
| Admin | admin@ozone.com  | admin123  |

(Other seeded users agar DB mein hon to Admin → Users se dekh lo.)

## Folder map

```
ozone/
  admin/           SaaS admin console
  dashboard/       Seller / owner console
  api/             Razorpay payment APIs
  assets/          CSS / JS
  config/          app + DB (+ local.php after install)
  includes/        Shared PHP
  install/         database_full.sql
  uploads/         User uploads (keep writable)
  install.php      One-time installer (delete after use)
  CLIENT_INSTALL.md
```

## Common issues

**Blank page / DB error**  
→ `config/local.php` galat credentials, ya SQL import incomplete.

**CSS/JS 404**  
→ `APP_URL` galat (trailing slash mat do; subfolder path sahi likho).

**Razorpay pay button nahi**  
→ Admin → Settings → Enable Razorpay + Key ID + Secret.

**Upload fail**  
→ `uploads/*` writable nahi; PHP `upload_max_filesize` chhota hai.

## Support notes for developer

- Brand site CSS: `assets/css/style.css`
- Seller SaaS UI: `admin/assets/css/admin.css` + `assets/css/dashboard.css`
- Fresh schema (empty): `database.sql` + `database_saas_upgrade.sql`  
  Live demo data: **`install/database_full.sql` only**
