# ZenTrail OTA Tour Package Platform

Production-ready OTA-style tour package booking platform (PHP 8.2+, MySQL, MVC).

## Features
- Modular MVC architecture with REST-ready endpoints.
- Dynamic package search with filters, sorting, and SEO-friendly slugs.
- Package detail page with gallery, itinerary, inclusions/exclusions, map, and booking widget.
- Dynamic front-end pricing engine using ES6 + Fetch API.
- Secure booking flow with CSRF, session handling, output escaping, and PDO prepared statements.
- Admin panel for login, dashboard stats, package management, booking status updates, and CSV export.
- Supplier integration placeholders (import/sync/external booking).
- Performance-focused: DB indexing, lazy image loading, cache path for package caching, minification-ready assets.

## Folder structure
- `travel-ota/app` controllers/models/views/core/helpers
- `travel-ota/config` app + DB config
- `travel-ota/public` front controller/assets
- `travel-ota/admin` admin pages
- `travel-ota/api` internal JSON APIs
- `travel-ota/database/schema.sql` full schema

## Run locally
1. Create DB and tables:
   ```bash
   mysql -u root -p < travel-ota/database/schema.sql
   ```
2. Configure env vars (`DB_HOST`, `DB_NAME`, etc.) if needed.
3. Run:
   ```bash
   php -S 0.0.0.0:8000 -t travel-ota/public
   ```
4. Open `http://localhost:8000`.

## APIs
- `GET /api/packages.php`
- `POST /api/bookings.php`
- `GET /api/destinations.php`

## Security controls
- PDO prepared statements for all DB writes/queries.
- CSRF token generation and validation.
- Input sanitization and output escaping helpers.
- Password hashing (`password_hash`/`password_verify`) in admin auth flow.
- Session regeneration on admin login.

