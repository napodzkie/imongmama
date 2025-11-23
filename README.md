# ImongMAMA — Local XAMPP + PHP Backend

This project is a small front-end site with server endpoints (PHP) and a MySQL schema for persistence. It is intended to run under XAMPP (Apache + MySQL/MariaDB) on Windows.

What I added:
- `db.php` — central PDO connection (edit credentials if needed)
- `register.php` — JSON endpoint to create users and start a session
- `login.php` — JSON endpoint to authenticate and start a session
- `logout.php` — endpoint to clear session
- `get_current_user.php` — returns current session user as JSON
- `save_booking.php` — accepts form POST to save bookings
- `place_order.php` — accepts JSON POST to create an order and order items
- `schema.sql` — SQL to create database and tables
- Modified `index.html` to use the server endpoints instead of localStorage for auth/booking

Quick setup
1. Start XAMPP and ensure Apache and MySQL are running.
2. Open phpMyAdmin (usually http://localhost/phpmyadmin) and import `schema.sql`.
   - This will create the `imongmama` database and the required tables.
3. Place the project in `C:\xampp\htdocs\jess\imongmama` (it looks like you already have it there).
4. If your MySQL user/password are different, update `db.php` with appropriate values.
5. Visit the site: http://localhost/jess/imongmama/index.html

Notes & security
- Passwords are hashed using PHP's `password_hash`.
- Endpoints return JSON; the front-end expects these responses.
- This is a minimal example for development on localhost. For production:
  - Use HTTPS, proper input validation, CSRF protection, and rate limiting.
  - Harden session handling and cookie flags.

If you want, I can:
- Swap the front-end to `index.php` (so PHP session access is easier in templates).
- Add server-side pages for admin order/booking lists.
- Add email notifications after booking/order.
