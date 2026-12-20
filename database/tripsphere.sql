
CREATE DATABASE IF NOT EXISTS tripsphere_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE tripsphere_db;


-- 1. USERS TABLE

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- 2. DESTINATIONS TABLE

CREATE TABLE destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    country VARCHAR(100) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    category VARCHAR(80) NOT NULL,
    short_description VARCHAR(255) NOT NULL,
    description TEXT,
    image_url VARCHAR(500) DEFAULT NULL,
    estimated_budget DECIMAL(10,2) DEFAULT NULL,
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- 3. TRIPS TABLE

CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destination_id INT DEFAULT NULL,
    trip_name VARCHAR(150) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    budget DECIMAL(10,2) DEFAULT 0,
    currency CHAR(3) DEFAULT 'INR',
    status ENUM('planned', 'ongoing', 'completed')
        DEFAULT 'planned',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY (destination_id)
        REFERENCES destinations(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;


-- 4. ITINERARY ITEMS TABLE

CREATE TABLE itinerary_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    day_number INT NOT NULL,
    activity_title VARCHAR(180) NOT NULL,
    location VARCHAR(180),
    activity_time TIME DEFAULT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (trip_id)
        REFERENCES trips(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;


-- 5. EXPENSES TABLE

CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    category VARCHAR(80) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency CHAR(3) DEFAULT 'INR',
    expense_date DATE NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (trip_id)
        REFERENCES trips(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;


-- 6. FAVORITES TABLE

CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destination_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_favorite (user_id, destination_id),

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY (destination_id)
        REFERENCES destinations(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;


-- 7. JOURNAL ENTRIES TABLE

CREATE TABLE journal_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    trip_id INT DEFAULT NULL,
    title VARCHAR(180) NOT NULL,
    content TEXT,
    image_path VARCHAR(255) DEFAULT NULL,
    visited_at DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY (trip_id)
        REFERENCES trips(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;


-- SAMPLE DESTINATIONS

INSERT INTO destinations
(name, country, slug, category, short_description, description, estimated_budget, featured)
VALUES
('Bali', 'Indonesia', 'bali-indonesia', 'Beach',
 'Tropical beaches, beautiful temples and island adventures.',
 'Explore the beaches, rice terraces and cultural experiences of Bali.',
 45000, 1),

('Swiss Alps', 'Switzerland', 'swiss-alps', 'Mountains',
 'Snow-covered mountains and breathtaking alpine scenery.',
 'Discover mountain villages, scenic railways and spectacular landscapes.',
 120000, 1),

('Santorini', 'Greece', 'santorini-greece', 'Romantic',
 'White architecture and unforgettable Mediterranean sunsets.',
 'Experience beautiful coastal villages and spectacular sea views.',
 95000, 1),

('Tokyo', 'Japan', 'tokyo-japan', 'City',
 'A futuristic city filled with culture, food and technology.',
 'Explore modern districts, traditional temples and Japanese cuisine.',
 85000, 1),

('Goa', 'India', 'goa-india', 'Beach',
 'Golden beaches, coastal cafés and vibrant local culture.',
 'Enjoy beaches, heritage sites and coastal experiences in Goa.',
 18000, 1),

('Manali', 'India', 'manali-india', 'Mountains',
 'Mountain escapes, scenic valleys and adventure activities.',
 'Discover Himalayan scenery and beautiful mountain experiences.',
 15000, 1);
