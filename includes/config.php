<?php
// Edit these for your server (or set them as environment variables).
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'portfolio_db');
define('DB_USER', getenv('DB_USER') ?: 'root');       // XAMPP default
define('DB_PASS', getenv('DB_PASS') ?: '');           // XAMPP default is empty

// Chatbot: put your Anthropic API key here or in the ANTHROPIC_API_KEY env variable.
// Never commit a real key to GitHub.
define('AI_API_KEY', getenv('ANTHROPIC_API_KEY') ?: '');
define('AI_MODEL', getenv('AI_MODEL') ?: 'claude-sonnet-4-6');

define('OWNER_EMAIL', 'deebhandari049@gmail.com');
define('SEND_EMAIL_NOTIFICATION', false);  // true if your server has mail() configured
