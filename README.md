# Ozone Real Estate

Modern PHP + MySQL property listing platform for buy, sell, and rent — with customer/agent dashboards and a full admin panel.

## Requirements

- MAMP (PHP 8+ & MySQL)
- Apache with `mod_rewrite` optional (not required)

## Setup

1. Place project at `htdocs/ozone` (already there if using this folder).
2. Start **MAMP**. Note Apache port (often `8888`) and MySQL port (often `8889`).
3. Update `config/app.php` → `APP_URL` if your port/path differs.
4. Update `config/database.php` if MySQL user/password/port differ (MAMP default: `root` / `root` / `8889`).
5. Import database:
   - Open **phpMyAdmin** → Import → select `database.sql`
   - Or CLI:
     ```bash
     /Applications/MAMP/Library/bin/mysql -u root -proot < /Applications/MAMP/htdocs/ozone/database.sql
     ```
6. Ensure `uploads/properties/` is writable.
7. Open: `http://localhost:8888/ozone/`

## Demo logins

| Role     | Email            | Password  |
|----------|------------------|-----------|
| Admin    | admin@ozone.com  | admin123  |
| Agent    | priya@ozone.com  | password  |
| Customer | amit@example.com | password  |

## Features

- Public: Home, search/filter listings, property detail + inquiry, agents, packages, blog, CMS pages, about, contact
- Auth: Register as Customer or Agent, login/logout
- User dashboard: Add/edit/delete properties (package limits), inquiries, profile
- **SaaS Admin Console**: earnings, packages, subscriptions, properties, customers, blog, pages, media library, hero slides, testimonials, messages, settings
- Monetization: paid listing packages with listing/featured/urgent limits + payment ledger
- Brand UI: Ozone teal + forest design system, scroll motion, responsive layout

## Extra SQL (already applied if you used this chat)

If upgrading an older install, also import:

```bash
/Applications/MAMP/Library/bin/mysql80/bin/mysql -u root -proot -P 8889 -h 127.0.0.1 < database_saas_upgrade.sql
```

## Notes

- New listings start as **pending** until an admin approves them.
- Seed listings use Unsplash image URLs; uploaded images go to `uploads/properties/`.


Live demo: https://ozonereal.com/
