-- Ozone Real Estate — Full Database Schema + Seed
-- Import via phpMyAdmin or: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS ozone_realestate CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ozone_realestate;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS favorites;
DROP TABLE IF EXISTS inquiries;
DROP TABLE IF EXISTS property_images;
DROP TABLE IF EXISTS properties;
DROP TABLE IF EXISTS testimonials;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(20) DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','agent','customer') NOT NULL DEFAULT 'customer',
  avatar VARCHAR(255) DEFAULT NULL,
  bio TEXT DEFAULT NULL,
  company VARCHAR(160) DEFAULT NULL,
  status ENUM('active','inactive','pending') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE properties (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(220) NOT NULL UNIQUE,
  description TEXT NOT NULL,
  property_type ENUM('apartment','house','villa','plot','commercial','office','pg') NOT NULL DEFAULT 'apartment',
  listing_type ENUM('sale','rent') NOT NULL DEFAULT 'sale',
  price DECIMAL(15,2) NOT NULL,
  price_period ENUM('total','monthly','yearly') NOT NULL DEFAULT 'total',
  bedrooms INT UNSIGNED DEFAULT 0,
  bathrooms INT UNSIGNED DEFAULT 0,
  area DECIMAL(12,2) DEFAULT 0,
  area_unit ENUM('sqft','sqm','acre','bigha') NOT NULL DEFAULT 'sqft',
  floor_no VARCHAR(20) DEFAULT NULL,
  total_floors VARCHAR(20) DEFAULT NULL,
  furnishing ENUM('unfurnished','semi','fully') DEFAULT 'unfurnished',
  parking INT UNSIGNED DEFAULT 0,
  address VARCHAR(255) NOT NULL,
  city VARCHAR(100) NOT NULL,
  state VARCHAR(100) DEFAULT 'Haryana',
  pincode VARCHAR(12) DEFAULT NULL,
  latitude DECIMAL(10,7) DEFAULT NULL,
  longitude DECIMAL(10,7) DEFAULT NULL,
  amenities TEXT DEFAULT NULL,
  featured TINYINT(1) NOT NULL DEFAULT 0,
  urgent TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('pending','approved','rejected','sold','rented') NOT NULL DEFAULT 'pending',
  views INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_prop_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_listing (listing_type, status),
  INDEX idx_city (city),
  INDEX idx_type (property_type),
  INDEX idx_featured (featured, status)
) ENGINE=InnoDB;

CREATE TABLE property_images (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  property_id INT UNSIGNED NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  is_primary TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_img_prop FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE inquiries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  property_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED DEFAULT NULL,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  message TEXT NOT NULL,
  status ENUM('new','read','replied','closed') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_inq_prop FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
  CONSTRAINT fk_inq_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE favorites (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  property_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_fav (user_id, property_id),
  CONSTRAINT fk_fav_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_fav_prop FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE testimonials (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  role VARCHAR(120) DEFAULT NULL,
  content TEXT NOT NULL,
  rating TINYINT UNSIGNED DEFAULT 5,
  avatar VARCHAR(255) DEFAULT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  subject VARCHAR(200) DEFAULT NULL,
  message TEXT NOT NULL,
  status ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE settings (
  setting_key VARCHAR(80) PRIMARY KEY,
  setting_value TEXT
) ENGINE=InnoDB;

-- Seed: Admin (password: admin123)
INSERT INTO users (name, email, phone, password, role, bio, company, status) VALUES
('Ozone Admin', 'admin@ozone.com', '9876543210', '$2y$10$iniY77TMDq.wPK6VPNGC9uvzpWFVVyo.ND6BkuDmu1mxT7gvgpt7C', 'admin', 'Platform administrator', 'Ozone Real Estate', 'active');

-- Agents (password: password)
INSERT INTO users (name, email, phone, password, role, bio, company, status) VALUES
('Priya Sharma', 'priya@ozone.com', '9811111111', '$2y$10$JL3ZMgkMgWXWfu02QeZDY.zvzinNXlKpjWDEErx/dWzEgygaJABIy', 'agent', 'Luxury residential specialist. Part of the Ozone family for years — guiding families across Golf Course Road, DLF, and South Delhi.', 'Ozone Premier', 'active'),
('Rahul Mehta', 'rahul@ozone.com', '9822222222', '$2y$10$JL3ZMgkMgWXWfu02QeZDY.zvzinNXlKpjWDEErx/dWzEgygaJABIy', 'agent', 'Commercial & investment properties across Gurugram. Brings Ozone pricing discipline to offices, plots, and portfolio deals.', 'Ozone Capital', 'active'),
('Ananya Verma', 'ananya@ozone.com', '9833333333', '$2y$10$JL3ZMgkMgWXWfu02QeZDY.zvzinNXlKpjWDEErx/dWzEgygaJABIy', 'agent', 'Helping families find their first home with the Ozone standard — clarity, patience, and neighbourhood truth.', 'Ozone Homes', 'active');

-- Customer (password: password)
INSERT INTO users (name, email, phone, password, role, status) VALUES
('Amit Kumar', 'amit@example.com', '9844444444', '$2y$10$JL3ZMgkMgWXWfu02QeZDY.zvzinNXlKpjWDEErx/dWzEgygaJABIy', 'customer', 'active');

-- Properties
INSERT INTO properties (user_id, title, slug, description, property_type, listing_type, price, price_period, bedrooms, bathrooms, area, area_unit, furnishing, parking, address, city, state, pincode, amenities, featured, urgent, status, views) VALUES
(2, 'Skyline Penthouse with Terrace Garden', 'skyline-penthouse-terrace-garden',
 'An elevated penthouse experience with floor-to-ceiling glass, a private terrace garden, and panoramic city views. Premium fittings, smart home ready, and clubhouse access.',
 'apartment', 'sale', 18500000, 'total', 4, 4, 2850, 'sqft', 'fully', 2, 'DLF Phase 5, Golf Course Road', 'Gurugram', 'Haryana', '122009',
 'Swimming Pool,Gym,Clubhouse,Security,Power Backup,Lift,Garden', 1, 0, 'approved', 128),

(2, 'Modern 3BHK in Cyber City', 'modern-3bhk-cyber-city',
 'Bright corner apartment steps from Cyber Hub. Open kitchen, modular wardrobe, and two covered parking slots. Ideal for professionals.',
 'apartment', 'rent', 65000, 'monthly', 3, 3, 1680, 'sqft', 'fully', 2, 'Sector 24, Cyber City', 'Gurugram', 'Haryana', '122002',
 'Gym,Security,Power Backup,Lift,Parking', 1, 1, 'approved', 96),

(3, 'Palm Villa with Private Pool', 'palm-villa-private-pool',
 'Independent villa surrounded by palms. Private pool, landscaped lawn, and double-height living. Perfect for families who want space and calm.',
 'villa', 'sale', 42000000, 'total', 5, 5, 5200, 'sqft', 'fully', 3, 'Sushant Lok Phase 1', 'Gurugram', 'Haryana', '122001',
 'Swimming Pool,Garden,Security,Power Backup,Servant Room', 1, 0, 'approved', 210),

(3, 'Garden Flat near Metro', 'garden-flat-near-metro',
 'Peaceful 2BHK with balcony overlooking landscaped greens. Walking distance to metro. Semi-furnished and move-in ready.',
 'apartment', 'rent', 28000, 'monthly', 2, 2, 1100, 'sqft', 'semi', 1, 'Sector 56', 'Gurugram', 'Haryana', '122011',
 'Park,Security,Lift,Power Backup', 0, 1, 'approved', 74),

(4, 'Luxury Farmhouse Escape', 'luxury-farmhouse-escape',
 'Weekend retreat with orchard views, outdoor kitchen, and guest cottage. Quiet roads, fresh air — true ozone living outside the city rush.',
 'house', 'sale', 35000000, 'total', 6, 5, 8500, 'sqft', 'fully', 4, 'Near Manesar Highway', 'Gurugram', 'Haryana', '122051',
 'Garden,Parking,Security,Servant Room,Power Backup', 1, 0, 'approved', 155),

(4, 'Corner Plot — Premium Sector', 'corner-plot-premium-sector',
 'East-facing corner plot in a gated sector. Clear title, ready for construction. Excellent investment for villa builders.',
 'plot', 'sale', 9800000, 'total', 0, 0, 2250, 'sqft', 'unfurnished', 0, 'Sector 57', 'Gurugram', 'Haryana', '122003',
 'Gated Community,Security', 0, 1, 'approved', 88),

(2, 'Boutique Office Space', 'boutique-office-space',
 'Plug-and-play office with glass cabins, pantry, and meeting room. High footfall commercial belt with ample visitor parking.',
 'office', 'rent', 120000, 'monthly', 0, 2, 2200, 'sqft', 'fully', 4, 'Golf Course Extension Road', 'Gurugram', 'Haryana', '122102',
 'Lift,Power Backup,Security,Parking,AC', 1, 0, 'approved', 63),

(3, 'Sunlit Studio for Professionals', 'sunlit-studio-professionals',
 'Compact studio with full kitchenette and work nook. Ideal for singles or corporate stays. Flexible yearly lease.',
 'apartment', 'rent', 18000, 'monthly', 1, 1, 520, 'sqft', 'fully', 1, 'Sector 45', 'Gurugram', 'Haryana', '122003',
 'Security,Lift,Power Backup,WiFi', 0, 0, 'approved', 41),

(4, 'Heritage Bungalow Renovation', 'heritage-bungalow-renovation',
 'Character bungalow with high ceilings, courtyard, and mature trees. Recently renovated while preserving original charm.',
 'house', 'sale', 27500000, 'total', 4, 3, 4100, 'sqft', 'semi', 2, 'Civil Lines adjacent', 'Delhi', 'Delhi', '110054',
 'Garden,Parking,Security', 1, 0, 'approved', 119);

-- Property images (Unsplash CDN placeholders)
INSERT INTO property_images (property_id, image_path, is_primary, sort_order) VALUES
(1, 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1200&q=80', 1, 0),
(1, 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1200&q=80', 0, 1),
(2, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200&q=80', 1, 0),
(2, 'https://images.unsplash.com/photo-1560448204-e02f11c3be52?w=1200&q=80', 0, 1),
(3, 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=1200&q=80', 1, 0),
(3, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80', 0, 1),
(4, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1200&q=80', 1, 0),
(5, 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=1200&q=80', 1, 0),
(5, 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1200&q=80', 0, 1),
(6, 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1200&q=80', 1, 0),
(7, 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=1200&q=80', 1, 0),
(8, 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=1200&q=80', 1, 0),
(9, 'https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?w=1200&q=80', 1, 0);

INSERT INTO testimonials (name, role, content, rating, status) VALUES
('Sonu Shekhawat', 'Home Buyer · Sector 50', 'We bought our Gurugram home through Ozone after comparing three agencies. Eight years of local knowledge showed — genuine listings and follow-through till handover.', 5, 'active'),
('Sanjay Gupta', 'Investor · Golf Course Road', 'As an investor I need speed and honesty. Ozone has delivered both for years — verified inventory, clear pricing, and advisors who know the micro-market.', 5, 'active'),
('Neha Kapoor', 'Tenant · Sector 49', 'Rented a flat within a week. Transparent pricing, no spam calls, and the same Ozone care my friends recommended years ago.', 5, 'active'),
('Rohit Malhotra', 'Home Buyer · DLF Phase 4', 'Looking on Golf Course Extension felt overwhelming until Ozone shortlisted three genuine options. Closed in under a month with zero drama.', 5, 'active'),
('Priya Arora', 'Seller · Sohna Road', 'Listed my apartment with Ozone and got serious buyers, not tyre-kickers. Photography and pricing advice made a real difference.', 5, 'active'),
('Amit Bansal', 'Investor · Dwarka Expressway', 'Ozone helped me pick a New Gurgaon plot with clear title and honest comps. That local judgment is hard to find online.', 5, 'active'),
('Kavita Sharma', 'Tenant · Sector 82', 'Faridabad rental search was messy until Ozone stepped in. Clean paperwork, fair rent, and an advisor who actually answered calls.', 5, 'active'),
('Vikram Singh', 'Home Buyer · Greater Faridabad', 'First home for our family. Ozone walked us through every document and neighbourhood trade-off. Felt like a partner, not a portal.', 5, 'active'),
('Meera Joshi', 'Seller · Palam Vihar', 'Sold within 45 days. Ozone featured the listing properly and filtered inquiries so we only met serious buyers.', 5, 'active'),
('Ankit Yadav', 'Buyer · Bahadurgarh Sector 9', 'Bahadurgarh options were confusing online. Ozone showed real inventory near Line Par and helped negotiate a fair deal.', 5, 'active'),
('Sonal Mehta', 'Tenant · Cyber City', 'Needed a furnished flat near Cyber Hub fast. Ozone delivered viewings the same week and a clean leave-and-license.', 5, 'active'),
('Rajesh Khanna', 'Investor · Manesar', 'Commercial lease in IMT Manesar — Ozone knew the industrial pocket and saved us from a weak title issue early.', 5, 'active');

INSERT INTO settings (setting_key, setting_value) VALUES
('site_phone', '+91 95404 05011'),
('site_email', 'hello@ozonerealestate.com'),
('site_address', 'Unit No. 31C, Ground Floor, Amrapali Corporate Hub, Sector 2, IMT Manesar'),
('site_about', 'Since 2018, Ozone Real Estate has helped buyers, sellers, and tenants move with clarity across NCR — combining neighbourhood expertise with a modern marketplace built for elevated living.'),
('promo_ticker', '🌿 Ozone Real Estate — 8 years trusted across NCR · Est. 2018 | 🔥 Flat 20% OFF on Growth Package — limited seats | 🏠 Free featured boost on your first listing with Ozone | ✅ Verified NCR properties · Zero brokerage on select rentals | 📦 Pro Agency — 90 days + priority leads | 🤝 Advisor-led deals from shortlist to handover');
