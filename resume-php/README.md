# Saburi Venkat K — PHP Resume Website

This separate copy keeps the existing GitHub Pages resume intact. The pages use PHP, and the contact form saves messages in MySQL using PDO prepared statements.

## Run with XAMPP

1. Copy this folder to `C:\xampp\htdocs\resume-php`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin/` and import `database.sql`.
4. Open `http://localhost/resume-php/`.

The default `config.php` settings match a standard local XAMPP MySQL install (user `root`, blank password). Set `RESUME_DB_HOST`, `RESUME_DB_PORT`, `RESUME_DB_NAME`, `RESUME_DB_USER`, and `RESUME_DB_PASS` if your database credentials differ.

The contact form stores the visitor's name, email, subject, message, and submission time in `saburi_resume.contact_messages`. View submissions in phpMyAdmin. PHP requires the PDO MySQL extension enabled in XAMPP.
