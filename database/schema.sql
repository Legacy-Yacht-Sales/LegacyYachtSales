-- MySQL schema for Legacy Yacht Sales.
-- This schema is intended as the primary persistence layer (no JSON storage required).

CREATE TABLE listings (
  id VARCHAR(32) PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  year INT NOT NULL,
  make VARCHAR(80) NOT NULL,
  model VARCHAR(120) NOT NULL,
  type VARCHAR(60) NOT NULL,
  `condition` ENUM('New','Used') NOT NULL DEFAULT 'Used',
  price DECIMAL(12,2) NULL,
  status ENUM('available','pending','sold') NOT NULL DEFAULT 'available',
  featured TINYINT(1) NOT NULL DEFAULT 0,
  price_reduced TINYINT(1) NOT NULL DEFAULT 0,
  length_ft DECIMAL(6,1) NOT NULL,
  engine_hours INT NULL,
  engine_type VARCHAR(60) NULL,
  fuel_type VARCHAR(20) NULL,
  location VARCHAR(120) NOT NULL,
  broker_name VARCHAR(120) NULL,
  broker_phone VARCHAR(60) NULL,
  broker_email VARCHAR(190) NULL,
  overview TEXT NULL,
  beam_ft DECIMAL(6,2) NULL,
  draft_ft DECIMAL(6,2) NULL,
  weight_lbs INT NULL,
  fuel_gal INT NULL,
  water_gal INT NULL,
  hull VARCHAR(80) NULL,
  listed_at DATE NULL,
  sold_at DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE listing_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  listing_id VARCHAR(32) NOT NULL,
  url VARCHAR(500) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE
);

CREATE TABLE inquiries (
  id VARCHAR(40) PRIMARY KEY,
  type ENUM('general','listing','valuation') NOT NULL,
  listing_id VARCHAR(32) NULL,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(60) NULL,
  message TEXT NULL,
  status ENUM('new','contacted','closed') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE SET NULL
);

CREATE TABLE testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  location VARCHAR(120) NULL,
  customer_type VARCHAR(30) NULL,
  rating INT NOT NULL DEFAULT 5,
  text TEXT NOT NULL,
  is_visible TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE team (
  id VARCHAR(64) PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  role VARCHAR(120) NOT NULL,
  bio TEXT NULL,
  photo VARCHAR(500) NULL,
  display_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE login_attempts (
  ip VARCHAR(45) PRIMARY KEY,
  attempt_count INT NOT NULL DEFAULT 0,
  first_at INT NOT NULL DEFAULT 0,
  locked_until INT NOT NULL DEFAULT 0,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
