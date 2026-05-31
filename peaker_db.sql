CREATE DATABASE IF NOT EXISTS peaker_db;
USE peaker_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE speakers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  owner_id INT NOT NULL,
  brand_model VARCHAR(150) NOT NULL,
  power_watts INT NOT NULL,
  price_per_night DECIMAL(10,2) NOT NULL,
  location VARCHAR(150) NOT NULL,
  description TEXT,
  image_path VARCHAR(255) DEFAULT 'assets/default_speaker.jpg',
  features VARCHAR(255),
  availability ENUM('all_days','weekends','weekdays','custom') DEFAULT 'all_days',
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  speaker_id INT NOT NULL,
  renter_id INT NOT NULL,
  renter_name VARCHAR(100) NOT NULL,
  renter_phone VARCHAR(20) NOT NULL,
  rental_date DATE NOT NULL,
  duration_nights INT DEFAULT 1,
  delivery_address TEXT NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  status ENUM('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (speaker_id) REFERENCES speakers(id) ON DELETE CASCADE,
  FOREIGN KEY (renter_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample speakers data
INSERT INTO users (full_name, email, password, phone) VALUES
('Demo Owner', 'demo@peaker.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '555-0100');

INSERT INTO speakers (owner_id, brand_model, power_watts, price_per_night, location, description, features, availability) VALUES
(1, 'JBL PartyBox 310', 240, 49.00, 'Brooklyn, NY', 'Perfect party speaker with LED light show.', 'Bluetooth,LED Lights', 'all_days'),
(1, 'Bose S1 Pro System', 150, 65.00, 'Manhattan, NY', 'Professional portable PA system.', 'Bluetooth,Portable,PA System', 'all_days'),
(1, 'QSC K12.2 Pair', 2000, 120.00, 'Queens, NY', 'Pro grade PA system pair for large events.', 'PA System,Pro Grade', 'weekends'),
(1, 'Marshall Woburn II', 130, 45.00, 'Hoboken, NJ', 'Classic vintage look with modern sound.', 'Bluetooth,Vintage', 'all_days'),
(1, 'Sony SRS-XG500', 160, 55.00, 'Jersey City, NJ', '30hr battery, waterproof, party all day.', 'Bluetooth,Waterproof,Battery', 'all_days'),
(1, 'Mackie Thump 15A Pair', 2600, 95.00, 'Bronx, NY', 'DJ ready pair with massive bass.', 'DJ Ready,PA System', 'all_days');
