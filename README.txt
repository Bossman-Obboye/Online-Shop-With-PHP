===============================================================================
  ShopVault — PHP-Based User Account System for an Online Shop
  Institution: Takoradi Technical University
  Department:  Computer Science
  Project:     Mid-Semester Web-Based Application
===============================================================================

OVERVIEW
--------
ShopVault is a fully functional, secure, and visually stunning PHP-based
user account system for an online shop. It features a modern UI/UX with
light/dark mode, animations, and strict security practices.


REQUIREMENTS
------------
- XAMPP (PHP 8.0+ with MySQL)
- Modern web browser (Chrome, Firefox, Edge)
- Internet connection (for CDN assets: Bootstrap, AOS, FontAwesome)


SETUP INSTRUCTIONS
------------------
1. Place the 'online-shop' folder in your XAMPP htdocs directory:
      C:\xampp\htdocs\online-shop\

2. Start Apache and MySQL in the XAMPP Control Panel.

3. Import the database:
      a. Open: http://localhost/phpmyadmin
      b. Click "New" to create a database (or let SQL handle it).
      c. Click "Import" tab.
      d. Choose: database/online_shop.sql
      e. Click "Go".

4. Open your browser and navigate to:
      http://localhost/online-shop/

5. The database includes 6 demo products already inserted.


PROJECT STRUCTURE
-----------------
online-shop/
│
├── index.php               Landing page (public)
├── register.php            User registration (public)
├── login.php               User login (public)
├── logout.php              Session destruction
├── dashboard.php           User dashboard (protected)
├── products.php            Products listing (protected)
├── profile.php             Profile update (protected)
├── change_password.php     Password change (protected)
│
├── config/
│   └── db.php              Database connection (MySQLi)
│
├── includes/
│   ├── auth.php            Authentication middleware
│   └── header.php          Reusable navbar + head HTML
│
├── database/
│   └── online_shop.sql     Full database schema + seed data
│
├── assets/
│   ├── css/style.css       All custom CSS (light/dark mode)
│   ├── js/script.js        Modular JavaScript
│   └── images/             (placeholder for local images)
│
└── README.txt              This file


SECURITY FEATURES
-----------------
- Passwords hashed with password_hash() (BCRYPT algorithm)
- Passwords verified with password_verify()
- All database queries use MySQLi prepared statements
- All output escaped with htmlspecialchars()
- Session ID regenerated after login (prevents session fixation)
- Protected pages require auth.php middleware
- Flash messages via PHP sessions
- Server-side form validation on all inputs
- Duplicate email prevention on registration


DESIGN & FEATURES
-----------------
- Modern "Tech Blue" theme with light/dark mode toggle
- Dark mode preference stored in localStorage
- Smooth 0.4s transitions between themes
- AOS (Animate On Scroll) animations throughout
- Animated gradient hero section with floating icons
- CSS3 keyframe animations on hero background
- Password strength meter on registration
- Ripple effects on buttons
- Flash message system with auto-dismiss
- Responsive mobile-first design (Bootstrap 5)
- Custom animated navbar (transparent → solid on scroll)
- Loading spinner on page load
- Product card hover overlays with animations


DEMO CREDENTIALS
----------------
Register a new account at: http://localhost/online-shop/register.php
(No admin account is pre-seeded — register your own!)


TECHNOLOGIES USED
-----------------
- Backend:   Pure PHP 8+ (no frameworks)
- Database:  MySQL via MySQLi (prepared statements)
- Frontend:  Bootstrap 5.3 (CDN)
- Icons:     FontAwesome 6.5 (CDN)
- Animation: AOS 2.3 (CDN) + custom CSS3
- JS:        Vanilla JavaScript (no jQuery)
- Fonts:     Google Fonts — Inter


PAGES OVERVIEW
--------------
/index.php          → Landing page with hero, features, products preview, footer
/register.php       → Registration with validation & password strength meter
/login.php          → Login with session management
/dashboard.php      → Stats, quick links, user welcome
/products.php       → 6 demo products in responsive animated grid
/profile.php        → Update name & email with validation
/change_password.php → Secure password change with verification
/logout.php         → Session destruction & redirect


NOTES FOR LECTURERS
-------------------
- All PHP logic is separated from HTML cleanly.
- Prepared statements are used for EVERY database interaction.
- No raw SQL string concatenation anywhere.
- XSS prevention: htmlspecialchars() wraps every output.
- The auth middleware (auth.php) protects all private routes.
- Code is heavily commented for academic clarity.


===============================================================================
  Built with precision & passion | Takoradi Technical University | CompSci Dept
===============================================================================
