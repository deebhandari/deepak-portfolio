<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/db.php';
require_post_csrf();
if (!rate_limit('chat', 20, 300)) json_out(['reply' => 'You are sending messages very fast. Please wait a moment.'], 429);

$in = json_decode(file_get_contents('php://input'), true);
$text = clean($in['message'] ?? '', 500);
if ($text === '') json_out(['reply' => 'Please type a question.'], 422);

const SYSTEM = "You are the assistant on Deepak Bhandari's portfolio website. Answer only about Deepak, briefly and in a friendly tone. Facts: BCA student (2023-2027) at Shahid Smarak College, Kirtipur, Kathmandu; full stack developer (fresher). Skills: HTML, CSS, JavaScript, Bootstrap, PHP, Python, Java, C, C#, MySQL, MongoDB, REST API, Git/GitHub, Photoshop, Canva. Projects: ShopEMart (e-commerce with cart, wishlist, accounts, orders, eSewa and Cash on Delivery), Organ Donation System, Disaster Management System (all PHP + MySQL). Training: Frontend Development (Skill Shikshya), AI & ML 10 days, Graphic Design 15 days, Canva Bootcamp. Contact: deebhandari049@gmail.com, +977-9821608978, Kathmandu, Nepal. He is open to entry-level roles and web/IT collaboration. If asked something unrelated, politely steer back. Never invent facts about Deepak that are not listed here.";

function fallback_reply(string $q): string {
    $q = strtolower($q);
    if (preg_match('/skill|tech|language|stack/', $q)) return 'Deepak works with HTML, CSS, JavaScript, Bootstrap, PHP, Python, Java, MySQL, MongoDB, Git and REST APIs.';
    if (preg_match('/shop|project|work|built/', $q)) return 'His main projects are ShopEMart (e-commerce with eSewa and COD), Organ Donation System and Disaster Management System, all built with PHP and MySQL.';
    if (preg_match('/educat|study|college|bca/', $q)) return 'Deepak is pursuing a BCA (2023-2027) at Shahid Smarak College, Kirtipur, Kathmandu.';
    if (preg_match('/train|cert|course/', $q)) return 'Training: Frontend Development (Skill Shikshya), AI & ML (10 days), Graphic Design (15 days) and a Canva Bootcamp.';
    if (preg_match('/contact|email|phone|hire|reach/', $q)) return 'Email deebhandari049@gmail.com, call +977-9821608978, or use the contact form on this page.';
    return 'I can tell you about Deepak\'s skills, projects, education, training or how to contact him.';
}

if (AI_API_KEY === '') json_out(['reply' => fallback_reply($text)]);

$hist = $_SESSION['chat'] ?? [];
$hist[] = ['role' => 'user', 'content' => $text];
$hist = array_slice($hist, -8);
if ($hist[0]['role'] !== 'user') array_shift($hist);

$ch = curl_init('https://api.anthropic.com/v1/messages');
curl_setopt_array($ch, [
    CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20,
    CURLOPT_HTTPHEADER => ['content-type: application/json', 'x-api-key: ' . AI_API_KEY, 'anthropic-version: 2023-06-01'],
    CURLOPT_POSTFIELDS => json_encode(['model' => AI_MODEL, 'max_tokens' => 300, 'system' => SYSTEM, 'messages' => $hist]),
]);
$res = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
$data = json_decode((string)$res, true);
$reply = $data['content'][0]['text'] ?? null;

if ($code !== 200 || !$reply) { error_log('chatbot API error: ' . $res); json_out(['reply' => fallback_reply($text)]); }
$reply = clean($reply, 1500);
$hist[] = ['role' => 'assistant', 'content' => $reply];
$_SESSION['chat'] = $hist;
try { pdo()->prepare('INSERT INTO chat_logs (question, answer) VALUES (?, ?)')->execute([$text, $reply]); } catch (Throwable $e) {}
json_out(['reply' => $reply]);
