-- MidEye Travel Agency & Cargo Management
-- MySQL 5.7+ / MariaDB 10.3+
-- Charset: utf8mb4 for Somali text
CREATE DATABASE mideye_travel;
USE mideye_travel;
SOURCE /opt/lampp/htdocs/mideye-travel/sql/schema.sql;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS cargo_shipments;
DROP TABLE IF EXISTS schedules;
DROP TABLE IF EXISTS cargo_rates;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS cities;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE cities (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  country VARCHAR(80) NOT NULL DEFAULT 'Somalia',
  PRIMARY KEY (id),
  UNIQUE KEY uq_cities_name_country (name, country)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(160) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(32) NOT NULL,
  city VARCHAR(120) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Trip templates for seat inventory and pricing (used by travel booking)
CREATE TABLE schedules (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  transport_type ENUM('bus','flight') NOT NULL,
  from_city_id INT UNSIGNED NOT NULL,
  to_city_id INT UNSIGNED NOT NULL,
  departure_time TIME NOT NULL,
  price_usd DECIMAL(10,2) NOT NULL,
  total_seats SMALLINT UNSIGNED NOT NULL DEFAULT 40,
  active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY idx_sched_route (from_city_id, to_city_id, transport_type),
  CONSTRAINT fk_sched_from FOREIGN KEY (from_city_id) REFERENCES cities (id),
  CONSTRAINT fk_sched_to FOREIGN KEY (to_city_id) REFERENCES cities (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bookings (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  schedule_id INT UNSIGNED NULL,
  from_city VARCHAR(120) NOT NULL,
  to_city VARCHAR(120) NOT NULL,
  travel_date DATE NOT NULL,
  transport_type ENUM('bus','flight') NOT NULL DEFAULT 'bus',
  seat_no VARCHAR(16) NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  currency CHAR(3) NOT NULL DEFAULT 'USD',
  payment_method VARCHAR(64) NULL,
  payment_status ENUM('pending','paid','failed') NOT NULL DEFAULT 'pending',
  booking_ref VARCHAR(32) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_booking_ref (booking_ref),
  KEY idx_bookings_user (user_id),
  CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_bookings_schedule FOREIGN KEY (schedule_id) REFERENCES schedules (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Per-destination cargo pricing (USD per kg)
CREATE TABLE cargo_rates (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  city_id INT UNSIGNED NOT NULL,
  price_per_kg_usd DECIMAL(10,2) NOT NULL DEFAULT 2.50,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cargo_rates_city (city_id),
  CONSTRAINT fk_cargo_rates_city FOREIGN KEY (city_id) REFERENCES cities (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cargo_shipments (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  from_city VARCHAR(120) NOT NULL,
  to_city VARCHAR(120) NOT NULL,
  sender_name VARCHAR(160) NOT NULL,
  receiver_name VARCHAR(160) NOT NULL,
  receiver_phone VARCHAR(32) NOT NULL,
  weight DECIMAL(10,2) NOT NULL,
  dimensions VARCHAR(120) NULL,
  contents_description VARCHAR(255) NULL,
  price DECIMAL(12,2) NOT NULL,
  currency CHAR(3) NOT NULL DEFAULT 'USD',
  status ENUM('pending','in_transit','arrived','delivered') NOT NULL DEFAULT 'pending',
  tracking_no VARCHAR(32) NOT NULL,
  payment_method VARCHAR(64) NULL,
  payment_status ENUM('pending','paid','failed','cod_pending') NOT NULL DEFAULT 'pending',
  current_location VARCHAR(160) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_tracking (tracking_no),
  KEY idx_cargo_user (user_id),
  CONSTRAINT fk_cargo_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE payments (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  currency CHAR(3) NOT NULL DEFAULT 'USD',
  method VARCHAR(64) NOT NULL,
  transaction_id VARCHAR(64) NOT NULL,
  status ENUM('success','failed','pending') NOT NULL DEFAULT 'pending',
  related_type ENUM('booking','cargo') NULL,
  related_id INT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_payments_user (user_id),
  CONSTRAINT fk_payments_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Seed data: cities ----------
INSERT INTO cities (name, country) VALUES
('Mogadishu','Somalia'),
('Hargeisa','Somalia'),
('Bosaso','Somalia'),
('Kismayo','Somalia'),
('Garowe','Somalia'),
('Baidoa','Somalia'),
('Jowhar','Somalia'),
('Merca','Somalia'),
('Berbera','Somalia'),
('Borama','Somalia'),
('Erigavo','Somalia'),
('Galkayo','Somalia'),
('Dhobley','Somalia'),
('Afmadow','Somalia'),
('Luuq','Somalia'),
('Beledweyne','Somalia'),
('Burao','Somalia'),
('Las Anod','Somalia'),
('Other / Somali city','Somalia'),
('Addis Ababa','Ethiopia'),
('Nairobi','Kenya');

-- Sample schedules (bus + flight), domestic and international
INSERT INTO schedules (transport_type, from_city_id, to_city_id, departure_time, price_usd, total_seats) VALUES
('bus',1,2,'06:30:00',35.00,45),
('bus',1,3,'07:00:00',28.00,40),
('bus',2,1,'06:00:00',35.00,45),
('bus',1,4,'08:00:00',22.00,40),
('flight',1,20,'10:15:00',189.00,72),
('flight',2,20,'14:30:00',165.00,72),
('flight',1,21,'11:00:00',210.00,68),
('flight',3,21,'09:45:00',195.00,68),
('bus',1,16,'05:30:00',18.00,50),
('bus',16,1,'16:00:00',18.00,50),
('flight',4,21,'13:20:00',175.00,60),
('bus',2,3,'09:00:00',32.00,42),
('bus',3,2,'17:30:00',32.00,42),
('flight',1,2,'07:45:00',95.00,78),
('flight',2,21,'12:00:00',205.00,64),
('bus',5,1,'04:30:00',26.00,44);

-- Cargo rates per destination city (USD/kg)
INSERT INTO cargo_rates (city_id, price_per_kg_usd)
SELECT id, CASE
  WHEN country = 'Kenya' THEN 4.20
  WHEN country = 'Ethiopia' THEN 3.80
  ELSE 2.40
END FROM cities;

-- Default admin & demo: password is `password` (change in production).
-- Regenerate: php tools/set_passwords.php
INSERT INTO users (full_name, email, phone, city, password, role) VALUES
('MidEye Admin','admin@mideye.so','252907562038','Mogadishu','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
('Demo Customer','demo@mideye.so','252611111111','Hargeisa','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','user');
