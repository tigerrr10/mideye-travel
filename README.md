# MidEye Travel Agency & Cargo Management

PHP + MySQL web application for domestic Somalia travel (bus & flight), international routes to **Addis Ababa** and **Nairobi**, and cargo with tracking. Includes Somali/English UI, simulated mobile money and card payments, WhatsApp handoff via `wa.me`, and an admin panel.

## Requirements

- PHP 8.0+ (with PDO MySQL, `json`, `session`, `password_hash`)
- MySQL 5.7+ or MariaDB 10.3+
- Apache with `mod_rewrite` optional (app uses path-based URLs relative to the project folder)

## Quick start (XAMPP / WAMP)

1. Copy the `mideye-travel` folder into your web root, for example:
   - XAMPP: `C:\xampp\htdocs\mideye-travel`
   - Linux: `/var/www/html/mideye-travel`

2. Create the database and import the schema:

   ```bash
   mysql -u root -p -e "CREATE DATABASE mideye_travel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p mideye_travel < sql/schema.sql
   ```

3. Configure database credentials in `includes/config.php` (or set environment variables `MIDYEYE_DB_HOST`, `MIDYEYE_DB_NAME`, `MIDYEYE_DB_USER`, `MIDYEYE_DB_PASS`).

4. Open in the browser:
   - `http://localhost/mideye-travel/` (adjust host and path to match your install).

The app detects its URL base path from `DOCUMENT_ROOT` vs the project folder. If detection fails (e.g. CLI), set `MIDYEYE_BASE_PATH` in the environment (e.g. `/mideye-travel` or empty string for document root installs).

## Default logins (change in production)

| Role   | Email            | Password  |
|--------|------------------|-----------|
| Admin  | admin@mideye.so  | `password` |
| Demo   | demo@mideye.so   | `password` |

Regenerate password hashes locally:

```bash
php tools/set_passwords.php YourAdminPass YourDemoPass
```

Then update the `users` table accordingly.

## WhatsApp (252907562038)

- Every page includes a **“Chat with MidEye on WhatsApp”** floating button (`wa.me` with prefilled text).
- After a successful (or COD) payment, the payment screen offers links to open WhatsApp to **+252907562038** with booking/cargo details, and a suggested message to the customer/receiver.
- Twilio or other APIs can replace these links later; the data model and UI flows are ready for a real provider.

## Payments (demo)

- **Hormuud EVC Plus**, **Golis**, **Somtel E-Dahab**, **Mastercard/Visa**, and **cash on delivery** (cargo only) are simulated with success/failure (default ~8% random failure via `MIDYEYE_PAYMENT_FAIL_PERCENT` in `includes/config.php`).
- Records are stored in `payments` with a generated `transaction_id`.

## Exchange rate

- `api_exchange.php` returns USD→SOS using [api.exchangerate.host](https://api.exchangerate.host); if the request fails, a mock rate (~571) is used. The home page shows the live rate via `assets/js/app.js`.

## Folder structure

```
mideye-travel/
├── admin/              # Admin dashboard, cities, schedules, bookings, cargo
├── assets/css/         # Global styles (blue / white / gold)
├── assets/js/          # Mobile nav + FX fetch
├── includes/           # bootstrap, config, db, auth, i18n, layout partials
├── sql/schema.sql      # Database schema + seed data
├── tools/set_passwords.php
├── index.php, travel.php, cargo.php, payment.php, …
└── README.md
```

## Security notes

- PDO prepared statements are used for all SQL.
- Passwords are stored with `password_hash`.
- CSRF tokens on forms that change data.
- Output escaped with `htmlspecialchars` via `mideye_h()`.
- For HTTPS production, enable HTTPS in Apache/nginx and consider `session.cookie_secure`.

## License

Provided as sample source for MidEye / educational deployment; adapt terms for your business.
