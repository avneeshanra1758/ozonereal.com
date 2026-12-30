-- Ozone SaaS Upgrade — Packages, Blog, Pages, Media, Payments
USE ozone_realestate;

CREATE TABLE IF NOT EXISTS packages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  tagline VARCHAR(200) DEFAULT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  compare_price DECIMAL(12,2) DEFAULT NULL,
  duration_days INT UNSIGNED NOT NULL DEFAULT 30,
  listing_limit INT NOT NULL DEFAULT 5,
  featured_limit INT NOT NULL DEFAULT 0,
  urgent_limit INT NOT NULL DEFAULT 0,
  features TEXT DEFAULT NULL,
  badge VARCHAR(40) DEFAULT NULL,
  is_popular TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS subscriptions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  package_id INT UNSIGNED NOT NULL,
  amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  payment_method VARCHAR(60) DEFAULT 'manual',
  payment_ref VARCHAR(120) DEFAULT NULL,
  payment_status ENUM('pending','paid','failed','refunded','cancelled') NOT NULL DEFAULT 'pending',
  starts_at DATETIME DEFAULT NULL,
  ends_at DATETIME DEFAULT NULL,
  notes TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_sub_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_sub_pkg FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE RESTRICT,
  INDEX idx_sub_status (payment_status),
  INDEX idx_sub_dates (starts_at, ends_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  subscription_id INT UNSIGNED DEFAULT NULL,
  user_id INT UNSIGNED DEFAULT NULL,
  amount DECIMAL(12,2) NOT NULL,
  currency VARCHAR(8) NOT NULL DEFAULT 'INR',
  method VARCHAR(60) DEFAULT 'manual',
  reference VARCHAR(160) DEFAULT NULL,
  status ENUM('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  meta TEXT DEFAULT NULL,
  paid_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pay_sub FOREIGN KEY (subscription_id) REFERENCES subscriptions(id) ON DELETE SET NULL,
  CONSTRAINT fk_pay_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS blogs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  author_id INT UNSIGNED DEFAULT NULL,
  title VARCHAR(220) NOT NULL,
  slug VARCHAR(240) NOT NULL UNIQUE,
  excerpt TEXT DEFAULT NULL,
  content LONGTEXT NOT NULL,
  cover_image VARCHAR(255) DEFAULT NULL,
  category VARCHAR(100) DEFAULT 'General',
  tags VARCHAR(255) DEFAULT NULL,
  status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
  views INT UNSIGNED NOT NULL DEFAULT 0,
  published_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_blog_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(220) NOT NULL UNIQUE,
  content LONGTEXT NOT NULL,
  meta_title VARCHAR(200) DEFAULT NULL,
  meta_description VARCHAR(300) DEFAULT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  show_in_footer TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS media (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  filename VARCHAR(255) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  mime VARCHAR(80) DEFAULT NULL,
  size INT UNSIGNED DEFAULT 0,
  alt_text VARCHAR(200) DEFAULT NULL,
  folder VARCHAR(80) DEFAULT 'general',
  uploaded_by INT UNSIGNED DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_media_user FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS hero_slides (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  subtitle VARCHAR(255) DEFAULT NULL,
  image_url VARCHAR(500) NOT NULL,
  button_text VARCHAR(80) DEFAULT NULL,
  button_link VARCHAR(255) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Seed packages
INSERT INTO packages (name, slug, tagline, price, compare_price, duration_days, listing_limit, featured_limit, urgent_limit, features, badge, is_popular, sort_order, status) VALUES
('Starter', 'starter', 'For owners listing a few homes', 999, 1499, 30, 3, 0, 0,
 '3 active listings|Basic analytics|Email support|Standard placement', NULL, 0, 1, 'active'),
('Growth', 'growth', 'Best for active agents', 2499, 3999, 30, 15, 3, 2,
 '15 active listings|3 featured slots|2 urgent boosts|Priority support|Lead dashboard', 'Most Popular', 1, 2, 'active'),
('Pro Agency', 'pro-agency', 'Scale your brokerage', 7999, 11999, 90, 100, 20, 10,
 '100 listings|20 featured|10 urgent|Agency branding|Dedicated manager|API access soon', 'Best Value', 0, 3, 'active');

-- Seed blogs
INSERT INTO blogs (author_id, title, slug, excerpt, content, cover_image, category, tags, status, published_at) VALUES
(1, 'How to Price Your Gurugram Flat in 2026', 'price-gurugram-flat-2026',
 'A practical guide to pricing residential inventory across Golf Course Road and New Gurugram.',
 '<p>Pricing well is the fastest way to attract serious buyers. Start with recent comparable sales in your micro-market, then adjust for floor, view, furnishing, and parking.</p><p>Ozone listings that include clear photos and transparent pricing receive up to 3× more inquiries.</p>',
 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1200&q=80', 'Guides', 'pricing,gurugram', 'published', NOW()),
(1, 'Rent vs Buy: What NCR Families Should Consider', 'rent-vs-buy-ncr',
 'Break-even maths, lifestyle fit, and when renting still wins.',
 '<p>Buying builds equity, but renting preserves liquidity. Map your 5-year plan, EMI comfort, and transferability before you decide.</p>',
 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80', 'Insights', 'rent,buy', 'published', NOW()),
(1, '7 Photo Tips That Sell Homes Faster', 'photo-tips-sell-homes',
 'Light, angles, and staging that make listings convert.',
 '<p>Shoot during golden hour, declutter surfaces, and always include a hero exterior shot plus kitchen and primary bedroom.</p>',
 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1200&q=80', 'Marketing', 'photos,listing', 'published', NOW());

-- Seed CMS pages
INSERT INTO pages (title, slug, content, meta_title, meta_description, status, show_in_footer, sort_order) VALUES
('Terms & Conditions', 'terms',
 '<h2>Terms of Use</h2><p>By using Ozone Real Estate you agree to list accurate property information and respect inquiry privacy.</p><p>Packages are billed as described at checkout. Refunds follow our fair-use policy within 7 days if unused.</p>',
 'Terms — Ozone', 'Terms of use for Ozone Real Estate platform.', 'published', 1, 1),
('Privacy Policy', 'privacy',
 '<h2>Privacy Policy</h2><p>We collect account and inquiry data to operate the marketplace. We do not sell personal data.</p><p>Contact hello@ozonerealestate.com for data requests.</p>',
 'Privacy — Ozone', 'How Ozone handles your data.', 'published', 1, 2),
('FAQ', 'faq',
 '<h2>Frequently Asked Questions</h2><p><strong>How do I list a property?</strong> Register, choose a package if required, then submit from your dashboard.</p><p><strong>When will my listing go live?</strong> After admin approval — usually within 24 hours.</p>',
 'FAQ — Ozone', 'Common questions about Ozone Real Estate.', 'published', 1, 3);

-- Hero slides
INSERT INTO hero_slides (title, subtitle, image_url, button_text, button_link, sort_order, status) VALUES
('Eight Years. Elevated Living.', 'Buy, sell, and rent with NCR''s trusted Ozone advisors — since 2018',
 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1800&q=80', 'Explore Homes', 'properties.php?listing_type=sale', 1, 'active'),
('The Ozone Standard', 'Verified homes, honest pricing, and guidance from shortlist to keys',
 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=1800&q=80', 'View Packages', 'packages.php', 2, 'active');

-- Extra settings
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Ozone Real Estate'),
('currency_symbol', '₹'),
('enable_packages', '1'),
('razorpay_enabled', '0'),
('razorpay_key_id', ''),
('razorpay_key_secret', ''),
('free_listing_limit', '1'),
('commission_note', 'Ozone helps owners and agencies monetize listings through packages and featured boosts — backed by 8 years of NCR trust.'),
('social_facebook', '#'),
('social_instagram', '#'),
('social_linkedin', '#'),
('admin_notify_email', 'admin@ozone.com'),
('site_about', 'Since 2018, Ozone Real Estate has helped buyers, sellers, and tenants move with clarity across NCR — combining neighbourhood expertise with a modern marketplace built for elevated living.'),
('promo_ticker', '🌿 Ozone Real Estate — 8 years trusted across NCR · Est. 2018 | 🔥 Flat 20% OFF on Growth Package — limited seats | 🏠 Free featured boost on your first listing with Ozone | ✅ Verified NCR properties · Zero brokerage on select rentals | 📦 Pro Agency — 90 days + priority leads | 🤝 Advisor-led deals from shortlist to handover')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Sample paid subscription for demo earnings
INSERT INTO subscriptions (user_id, package_id, amount, payment_method, payment_ref, payment_status, starts_at, ends_at, notes) VALUES
(2, 2, 2499, 'upi', 'OZ-DEMO-1001', 'paid', NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), 'Demo Growth plan'),
(3, 1, 999, 'manual', 'OZ-DEMO-1002', 'paid', NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), 'Demo Starter'),
(4, 3, 7999, 'bank', 'OZ-DEMO-1003', 'paid', NOW(), DATE_ADD(NOW(), INTERVAL 90 DAY), 'Demo Pro Agency');

INSERT INTO payments (subscription_id, user_id, amount, method, reference, status, paid_at) VALUES
(1, 2, 2499, 'upi', 'OZ-DEMO-1001', 'completed', NOW()),
(2, 3, 999, 'manual', 'OZ-DEMO-1002', 'completed', NOW()),
(3, 4, 7999, 'bank', 'OZ-DEMO-1003', 'completed', NOW());
