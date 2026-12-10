AESTHELLA BARROWEAR: A Web-Based Dress and Gown Rental System
HTML + CSS + JavaScript + PHP + MySQL (XAMPP)

SETUP
1. Install XAMPP. Start Apache and MySQL in the XAMPP Control Panel.
2. Copy this folder ("aesthella") into C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin > Import > choose sql/aesthella.sql > Go.
4. Open http://localhost/aesthella/

ADMIN LOGIN (created automatically on first run)
  Email: admin@aesthella.com    Password: admin123
  (Change it after the demo.)
CUSTOMER: click Register on the site.

If your DB user/password is not root with no password, edit includes/config.php.
If the folder name is not "aesthella", change BASE in includes/config.php.

FEATURES
User: register, log in, browse, search/filter (type, occasion, size), dress page with dress photo
and worn sample photo, live price total, rental request, my rentals, cancel pending, edit profile, change password.
Admin: dashboard stats, add/edit/hide/delete dresses with 2 photo uploads, review rentals (approve, reject,
picked up, returned), payment status, customer list.
Safety: password hashing, prepared statements, CSRF tokens, role checks, upload type/size checks,
double-booking prevention.
