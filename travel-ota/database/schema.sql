CREATE DATABASE IF NOT EXISTS travel_ota CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travel_ota;

CREATE TABLE users_admin (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('super_admin','manager','editor') DEFAULT 'manager',
    is_active TINYINT(1) DEFAULT 1,
    last_login_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE destinations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    country VARCHAR(120) NOT NULL,
    description TEXT,
    hero_image VARCHAR(255),
    map_embed_url TEXT,
    popularity_score INT DEFAULT 0,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_destinations_status (status)
) ENGINE=InnoDB;

CREATE TABLE packages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(220) NOT NULL,
    slug VARCHAR(240) NOT NULL UNIQUE,
    destination_id BIGINT UNSIGNED NOT NULL,
    duration_days TINYINT UNSIGNED NOT NULL,
    duration_nights TINYINT UNSIGNED NOT NULL,
    theme VARCHAR(80) DEFAULT 'family',
    adult_price DECIMAL(12,2) NOT NULL,
    child_price DECIMAL(12,2) NOT NULL,
    infant_price DECIMAL(12,2) NOT NULL,
    description LONGTEXT,
    highlights TEXT,
    hotel_details TEXT,
    travel_tips TEXT,
    cancellation_policy TEXT,
    thumbnail VARCHAR(255),
    popularity_score INT DEFAULT 0,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_packages_destination FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE RESTRICT,
    INDEX idx_packages_dest (destination_id),
    INDEX idx_packages_price (adult_price),
    INDEX idx_packages_status (status)
) ENGINE=InnoDB;

CREATE TABLE package_images (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    package_id BIGINT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    alt_text VARCHAR(180),
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_package_images_package FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
    INDEX idx_package_images_package (package_id)
) ENGINE=InnoDB;

CREATE TABLE package_itinerary (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    package_id BIGINT UNSIGNED NOT NULL,
    day_number INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    description TEXT,
    CONSTRAINT fk_itinerary_package FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
    UNIQUE KEY uq_itinerary_day (package_id, day_number)
) ENGINE=InnoDB;

CREATE TABLE package_inclusions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    package_id BIGINT UNSIGNED NOT NULL,
    item_text VARCHAR(255) NOT NULL,
    CONSTRAINT fk_inclusions_package FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
    INDEX idx_inclusions_package (package_id)
) ENGINE=InnoDB;

CREATE TABLE package_exclusions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    package_id BIGINT UNSIGNED NOT NULL,
    item_text VARCHAR(255) NOT NULL,
    CONSTRAINT fk_exclusions_package FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
    INDEX idx_exclusions_package (package_id)
) ENGINE=InnoDB;

CREATE TABLE bookings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_reference VARCHAR(32) NOT NULL UNIQUE,
    package_id BIGINT UNSIGNED NOT NULL,
    travel_date DATE NOT NULL,
    adults INT NOT NULL,
    children INT DEFAULT 0,
    infants INT DEFAULT 0,
    total_price DECIMAL(12,2) NOT NULL,
    customer_name VARCHAR(160) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    special_request TEXT,
    status ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_bookings_package FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE RESTRICT,
    INDEX idx_bookings_date (travel_date),
    INDEX idx_bookings_status (status)
) ENGINE=InnoDB;

CREATE TABLE booking_travelers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id BIGINT UNSIGNED NOT NULL,
    traveler_type ENUM('adult','child','infant') NOT NULL,
    full_name VARCHAR(160) NOT NULL,
    age INT,
    gender VARCHAR(20),
    passport_no VARCHAR(60),
    CONSTRAINT fk_travelers_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    INDEX idx_travelers_booking (booking_id)
) ENGINE=InnoDB;

CREATE TABLE reviews (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    package_id BIGINT UNSIGNED NOT NULL,
    booking_id BIGINT UNSIGNED NULL,
    reviewer_name VARCHAR(120) NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT,
    is_approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reviews_package FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL,
    INDEX idx_reviews_package (package_id)
) ENGINE=InnoDB;

CREATE TABLE supplier_packages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    supplier_name VARCHAR(100) NOT NULL,
    supplier_package_code VARCHAR(100) NOT NULL,
    package_id BIGINT UNSIGNED NULL,
    raw_payload JSON,
    synced_at DATETIME NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    UNIQUE KEY uq_supplier_package (supplier_name, supplier_package_code),
    CONSTRAINT fk_supplier_packages_package FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE supplier_bookings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id BIGINT UNSIGNED NOT NULL,
    supplier_name VARCHAR(100) NOT NULL,
    supplier_booking_reference VARCHAR(120),
    request_payload JSON,
    response_payload JSON,
    status VARCHAR(40) DEFAULT 'initiated',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_supplier_bookings_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    INDEX idx_supplier_bookings_booking (booking_id)
) ENGINE=InnoDB;

CREATE TABLE api_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    endpoint VARCHAR(150) NOT NULL,
    method VARCHAR(10) NOT NULL,
    request_payload JSON,
    response_payload JSON,
    status_code SMALLINT NOT NULL,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_api_logs_endpoint (endpoint, created_at)
) ENGINE=InnoDB;

INSERT INTO users_admin (name, email, password_hash, role) VALUES
('Super Admin', 'admin@zentrail.test', '$2y$10$Y4rX8MCHXijjIFx5Ryxke.D5wFK//jprEioPNT4q1j7D7QcLao35K', 'super_admin');
