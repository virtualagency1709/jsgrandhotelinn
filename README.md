# JS Grand Inn — Hotel Website & Admin System (PHP 8+ / MySQL)

Complete PHP + MySQL website for **JS Grand Inn (Delhi NCR)** featuring direct booking enquiries, WhatsApp integration, in-room restaurant food ordering, photo gallery, SEO structured data, and a secure admin panel.

---

## 1. Folder Overview

- `admin/` — Secure admin dashboard (`login.php`, `dashboard.php`, `rooms.php`, `bookings.php`, `food-menu.php`, `gallery.php`, `settings.php`, `logout.php`)
- `api/` — AJAX JSON handlers (`submit-booking.php`, `submit-food-order.php`, `submit-contact.php`)
- `assets/` — CSS, minified CSS, JS, minified JS, and placeholder images
- `config/database.php` — PDO MySQL connection, session security, and dynamic base URL detection
- `database/database.sql` — Full MySQL schema (12 tables) + placeholder rooms, food menu, gallery, settings & default admin
- `includes/` — Header, navbar, footer, booking form partial, room card partial, admin layout, and helpers
- `uploads/` — Dynamic image uploads (`rooms/`, `food/`, `gallery/`) with PHP execution disabled via `.htaccess`

---

## 2. Local Installation (XAMPP / Laragon / WAMP / Local PHP)

1. Copy the `js-grand-inn` folder into your web root (e.g., `C:\xampp\htdocs\js-grand-inn`).
2. Start **Apache** and **MySQL**.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create a database named `js_grand_inn` (`utf8mb4_unicode_ci`).
4. Select `js_grand_inn` → **Import** → choose `database/database.sql` → click **Go**.
5. Edit `config/database.php` if your MySQL username/password differs from `root` / empty password.
6. Visit `http://localhost/js-grand-inn/` in your browser.
7. Visit `http://localhost/js-grand-inn/admin/` to sign in:
   - **Username:** `admin`
   - **Password:** `Admin@JSGrand2026`
   - **Important:** Change this password immediately under **Website Settings → Change Admin Password**.

---

## 3. cPanel / Hostinger / GoDaddy Production Deployment Guide

1. **Create MySQL Database & User**
   - In cPanel / Hostinger hPanel → **MySQL Databases**.
   - Create a database (e.g. `u12345_jsgrand`), create a database user with a strong password, and assign **All Privileges**.
2. **Import `database/database.sql`**
   - Open **phpMyAdmin**, select your new database, and import `database/database.sql`.
3. **Upload Project Files**
   - Upload the contents of `js-grand-inn/` directly into `public_html/` (or your addon domain folder) using **File Manager** or SFTP/FTP.
   - Ensure `uploads/rooms/`, `uploads/food/`, and `uploads/gallery/` have writable permissions (`755`).
4. **Update Database Credentials**
   - Edit `config/database.php`:
     - Update `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` to match your hosting database.
     - Keep `JSG_DEBUG` set to `false` in production.
5. **Enable HTTPS & SEO Files**
   - Activate free SSL (Let's Encrypt / AutoSSL) in cPanel/Hostinger.
   - Open `.htaccess` and uncomment the two `RewriteCond %{HTTPS}` / `RewriteRule` lines to enforce HTTPS.
   - Replace `https://your-domain.com` inside `robots.txt` and `sitemap.xml` with your actual domain name.
6. **Configure Verified Hotel Information in Admin Panel**
   - Sign in at `https://yourdomain.com/admin/`.
   - Change the admin password immediately.
   - Go to **Website Settings** and replace all placeholder details:
     - Primary & Secondary Phone numbers
     - Official WhatsApp number (with `91` prefix, digits only)
     - Verified Hotel Street Address, Postal Code & Google Maps Embed URL
     - Admin Notification Email (`admin_notify_email`)
     - Google Analytics 4 Measurement ID (`G-...`) & Google Search Console verification code
   - Go to **Room Management** and **Restaurant & Orders** to update verified room tariffs, room photos, and menu prices.
   - Only add genuine guest reviews to **Verified Guest Testimonials** when available.

---

## 4. Security Checklist

- Prepared PDO statements (`PDO::ATTR_EMULATE_PREPARES => false`) across all database queries.
- CSRF tokens validated on every form and AJAX endpoint.
- Bcrypt password hashing (`password_verify`) and session ID regeneration on login.
- Login attempt rate limiting.
- Strict MIME (`finfo_file`) + file size validation on uploads, plus `.htaccess` blocking script execution inside `uploads/`.
- `.htaccess` blocks direct access to `/config/`, `/includes/`, and `/database/`.
