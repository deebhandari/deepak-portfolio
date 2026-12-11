CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  subtitle VARCHAR(150) DEFAULT '',
  image VARCHAR(255) DEFAULT '',
  description TEXT NOT NULL,
  tech VARCHAR(255) NOT NULL COMMENT 'comma separated',
  github_url VARCHAR(255) DEFAULT '',
  live_url VARCHAR(255) DEFAULT '',
  sort_order INT DEFAULT 0,
  is_visible TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(254) NOT NULL,
  message TEXT NOT NULL,
  ip_address VARCHAR(45) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS chat_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(500) NOT NULL,
  answer TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO projects (title, subtitle, image, description, tech, github_url, sort_order) VALUES
('ShopEMart','Online shopping system','assets/img/shopemart.jpg','A modern B2C e-commerce platform with product browsing, search, cart, wishlist, customer accounts and order management. Supports eSewa payment and Cash on Delivery.','HTML,CSS,JavaScript,Bootstrap,PHP,MySQL','https://github.com/deebhandari/Ecommerce-ShopEmart-online-shopping',1),
('Organ Donation System','College project','assets/img/organ-donation.jpg','A web platform to manage organ donors, recipients and donation requests, with registration, login and a dashboard.','HTML,CSS,JavaScript,PHP,MySQL','https://github.com/deebhandari',2),
('Disaster Management System','Alerts and incident tracking','assets/img/disaster-management.jpg','A web system to report, record and track disasters and responses, with alerts, resources and rescue-team information for Nepal.','HTML,CSS,JavaScript,PHP,MySQL','https://github.com/deebhandari',3);

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category VARCHAR(50) DEFAULT 'General',
  title VARCHAR(200) NOT NULL,
  excerpt TEXT NOT NULL,
  is_published TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Starter posts: edit or replace these with your own writing in phpMyAdmin.
INSERT INTO posts (category, title, excerpt) VALUES
('PHP','How a PHP shop can organise products, carts and orders in MySQL','A walkthrough of the tables behind a simple online shop: products, customers, cart items, wishlists and orders.'),
('Security','Protecting a PHP contact form','CSRF tokens, prepared statements, input sanitization and rate limiting: the small checks that stop most form abuse.'),
('AI','Starting with AI and machine learning as a BCA student','What I learned from a 10-day AI and ML training and how I plan to use it in web projects.');
