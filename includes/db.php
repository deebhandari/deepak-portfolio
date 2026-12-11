<?php
require_once __DIR__ . '/config.php';

function pdo(): PDO {
    static $pdo = null;
    if (!$pdo) {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function default_projects(): array {
    return [
      ['title'=>'ShopEMart','subtitle'=>'Online shopping system','image'=>'assets/img/shopemart.jpg',
       'description'=>'A modern B2C e-commerce platform with product browsing, search, cart, wishlist, customer accounts and order management. Supports eSewa payment and Cash on Delivery.',
       'tech'=>'HTML,CSS,JavaScript,Bootstrap,PHP,MySQL','github_url'=>'https://github.com/deebhandari/Ecommerce-ShopEmart-online-shopping','live_url'=>''],
      ['title'=>'Organ Donation System','subtitle'=>'College project','image'=>'assets/img/organ-donation.jpg',
       'description'=>'A web platform to manage organ donors, recipients and donation requests, with registration, login and a dashboard.',
       'tech'=>'HTML,CSS,JavaScript,PHP,MySQL','github_url'=>'https://github.com/deebhandari','live_url'=>''],
      ['title'=>'Disaster Management System','subtitle'=>'Alerts and incident tracking','image'=>'assets/img/disaster-management.jpg',
       'description'=>'A web system to report, record and track disasters and responses, with alerts, resources and rescue-team information for Nepal.',
       'tech'=>'HTML,CSS,JavaScript,PHP,MySQL','github_url'=>'https://github.com/deebhandari','live_url'=>''],
    ];
}

// Projects come from MySQL; if the database isn't set up yet, the page still works.
function get_projects(): array {
    try {
        $rows = pdo()->query('SELECT title, subtitle, image, description, tech, github_url, live_url FROM projects WHERE is_visible = 1 ORDER BY sort_order, id')->fetchAll();
        return $rows ?: default_projects();
    } catch (Throwable $e) { return default_projects(); }
}

function default_posts(): array {
    $d = date('Y-m-d');
    return [
      ['category'=>'PHP','title'=>'How a PHP shop can organise products, carts and orders in MySQL','excerpt'=>'A walkthrough of the tables behind a simple online shop: products, customers, cart items, wishlists and orders.','created_at'=>$d],
      ['category'=>'Security','title'=>'Protecting a PHP contact form','excerpt'=>'CSRF tokens, prepared statements, input sanitization and rate limiting: the small checks that stop most form abuse.','created_at'=>$d],
      ['category'=>'AI','title'=>'Starting with AI and machine learning as a BCA student','excerpt'=>'What I learned from a 10-day AI and ML training and how I plan to use it in web projects.','created_at'=>$d],
    ];
}
function get_posts(): array {
    try {
        $rows = pdo()->query('SELECT category, title, excerpt, created_at FROM posts WHERE is_published = 1 ORDER BY created_at DESC, id DESC LIMIT 6')->fetchAll();
        return $rows ?: default_posts();
    } catch (Throwable $e) { return default_posts(); }
}
