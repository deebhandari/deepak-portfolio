# Deepak Bhandari – Portfolio

Frontend: HTML, CSS, JavaScript · Backend: PHP · Database: MySQL · Chatbot: AI API (Anthropic)
Security: email validation, input sanitization, CSRF protection, prepared statements, rate limiting, honeypot.

## Run locally (XAMPP)
1. Copy this folder to `C:\xampp\htdocs\deepak-portfolio` and start Apache + MySQL.
2. Open http://localhost/phpmyadmin → Import → choose `database/schema.sql`.
3. If your MySQL has a password, edit `includes/config.php`.
4. Open http://localhost/deepak-portfolio/
5. Chatbot: put your API key in `includes/config.php` (`AI_API_KEY`) or set the `ANTHROPIC_API_KEY` environment variable. Without a key the chatbot answers from built-in replies.

Contact messages are stored in the `messages` table (view them in phpMyAdmin).
Add or edit projects in the `projects` table; the page reads them automatically.
Requires PHP 8.0+ with the PDO MySQL and cURL extensions (both are on in XAMPP).
