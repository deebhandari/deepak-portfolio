<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/db.php';
require_post_csrf();

// Honeypot: real visitors never fill this hidden field.
if (!empty($_POST['website'])) json_out(['success' => true, 'message' => 'Thank you!']);
if (!rate_limit('contact', 3, 600)) json_out(['success' => false, 'message' => 'Too many messages. Please try again in a few minutes.'], 429);

$name = clean($_POST['name'] ?? '', 100);
$email = clean($_POST['email'] ?? '', 254);
$msg = clean($_POST['message'] ?? '', 3000);

if (mb_strlen($name) < 2) json_out(['success' => false, 'message' => 'Please enter your name.'], 422);
if (!valid_email($email)) json_out(['success' => false, 'message' => 'Please enter a valid email address.'], 422);
if (mb_strlen($msg) < 10) json_out(['success' => false, 'message' => 'Your message should be at least 10 characters.'], 422);

try {
    $st = pdo()->prepare('INSERT INTO messages (name, email, message, ip_address) VALUES (?, ?, ?, ?)');
    $st->execute([$name, $email, $msg, $_SERVER['REMOTE_ADDR'] ?? '']);
} catch (Throwable $e) {
    error_log('contact: ' . $e->getMessage());
    json_out(['success' => false, 'message' => 'Could not save your message. Please email me directly.'], 500);
}
if (SEND_EMAIL_NOTIFICATION) {
    @mail(OWNER_EMAIL, 'Portfolio message from ' . $name, $msg, "Reply-To: $email\r\nContent-Type: text/plain; charset=utf-8");
}
json_out(['success' => true, 'message' => 'Message sent. I will reply soon.']);
