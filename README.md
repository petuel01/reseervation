# Baron Stitches - Reservation site (PHP)

Simple starter PHP project for a fashion designer reservation site. Designed to run under XAMPP or any PHP-enabled server.

Structure
- index.php - homepage with hero and gallery preview
- gallery.php - shows uploaded images from `assets/images`
- design.php?id= - detail page for a single design
- reserve.php - reservation form (stores to `data/reservations.json`)
- admin/index.php - simple upload form (no auth) to add images to `assets/images`
- assets/css/style.css - styles
- assets/js/main.js - JS for nav toggle and smooth scroll

Quick start (XAMPP)
1. Copy this folder to your XAMPP `htdocs` (already placed if you used c:/xampp/htdocs/reseervation).
2. Start Apache in XAMPP control panel.
3. Open http://localhost/reseervation/index.php in your browser.

Notes
- The admin upload has no authentication—enable it before using on a public server.
- Reservations are appended as JSON lines to `data/reservations.json`.
- Add images to `assets/images/` (or use `admin/index.php`) and they will appear in the gallery.
